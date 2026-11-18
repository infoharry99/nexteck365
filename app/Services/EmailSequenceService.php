<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\CampaignContact;
use App\Models\Contact;
use App\Models\EmailSequenceStep;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmailSequenceService
{
    protected EmailSendingService $sendingService;

    public function __construct(EmailSendingService $sendingService)
    {
        $this->sendingService = $sendingService;
    }

    /**
     * Create default 4-touch sequence steps for a campaign if none exist.
     */
    public function createDefaultSequenceSteps(Campaign $campaign): void
    {
        $steps = [
            [
                'step_number' => 1,
                'step_title' => 'Initial Introduction',
                'delay_days' => 0,
                'delay_hours' => 0,
                'subject' => "Quick question regarding {company}'s strategic initiatives",
                'body_template' => "Hi {first_name},\n\nI noticed {company}'s work in the {industry} space and wanted to reach out.\n\nWe specialize in assisting organizations with targeted operational solutions. Would you be open to a 10-minute introductory call next week?\n\nBest regards,\n{sender_name}\n\nTo opt-out: {unsubscribe_url}",
            ],
            [
                'step_number' => 2,
                'step_title' => 'First Follow-up',
                'delay_days' => 4, // Day 5
                'delay_hours' => 0,
                'subject' => "Following up: Idea for {company}",
                'body_template' => "Hi {first_name},\n\nFollowing up on my previous note. Many {industry} leaders we collaborate with face bottlenecks around scaling efficiently while managing overhead.\n\nWe recently helped a peer team achieve strong positive results within 60 days.\n\nWould you be open to reviewing a brief summary?\n\nWarm regards,\n{sender_name}\n\nUnsubscribe: {unsubscribe_url}",
            ],
            [
                'step_number' => 3,
                'step_title' => 'Value Proposition',
                'delay_days' => 4, // Day 9
                'delay_hours' => 0,
                'subject' => "Resource for {company}: Value proposition overview",
                'body_template' => "Hi {first_name},\n\nI know you're busy steering priorities at {company}. Here is a quick snapshot of how we deliver measurable value:\n- Rapid onboarding with zero disruption\n- Custom tailored workflows for {industry}\n- Dedicated high-touch support\n\nWould Wednesday or Thursday afternoon work for a brief discussion?\n\nBest regards,\n{sender_name}\n\nOpt-out: {unsubscribe_url}",
            ],
            [
                'step_number' => 4,
                'step_title' => 'Final Follow-up',
                'delay_days' => 5, // Day 14
                'delay_hours' => 0,
                'subject' => "Closing the loop for {company}",
                'body_template' => "Hi {first_name},\n\nI haven't heard back, so I assume this is either not a priority right now or the timing isn't right.\n\nEither way, I don't want to clutter your inbox. If things evolve down the road, please feel free to reach back out.\n\nWishing you and {company} the very best!\n\nBest regards,\n{sender_name}\n\nUnsubscribe: {unsubscribe_url}",
            ],
        ];

        foreach ($steps as $stepData) {
            EmailSequenceStep::updateOrCreate(
                ['campaign_id' => $campaign->id, 'step_number' => $stepData['step_number']],
                $stepData
            );
        }
    }

    /**
     * Enroll qualified contacts into campaign based on AI score & filters.
     */
    public function enrollQualifiedContacts(Campaign $campaign): int
    {
        $query = Contact::where('business_id', $campaign->business_id)
            ->where('status', '!=', 'unsubscribed')
            ->where('status', '!=', 'bounced')
            ->where('is_personal_email', false); // Exclude personal email addresses

        // Filter by Lead Score range if configured
        if ($campaign->min_lead_score > 0 || $campaign->max_lead_score < 100 || !empty($campaign->lead_categories)) {
            $query->whereHas('latestLeadScore', function ($q) use ($campaign) {
                if ($campaign->min_lead_score > 0) {
                    $q->where('score', '>=', $campaign->min_lead_score);
                }
                if ($campaign->max_lead_score < 100) {
                    $q->where('score', '<=', $campaign->max_lead_score);
                }
                if (!empty($campaign->lead_categories)) {
                    $q->whereIn('category', $campaign->lead_categories);
                }
            });
        }

        // Filter by Industry if configured
        if (!empty($campaign->target_industries)) {
            $query->whereIn('industry', $campaign->target_industries);
        }

        // Filter by Country if configured
        if (!empty($campaign->target_countries)) {
            $query->whereIn('country', $campaign->target_countries);
        }

        $contacts = $query->get();
        $enrolledCount = 0;

        foreach ($contacts as $contact) {
            // Check if already in campaign
            $exists = CampaignContact::where('campaign_id', $campaign->id)
                ->where('contact_id', $contact->id)
                ->exists();

            if (!$exists) {
                CampaignContact::create([
                    'campaign_id' => $campaign->id,
                    'contact_id' => $contact->id,
                    'current_step' => 0,
                    'status' => 'enrolled',
                    'next_send_at' => now(),
                    'enrolled_at' => now(),
                ]);
                $enrolledCount++;
            }
        }

        return $enrolledCount;
    }

    /**
     * Process due sequence touchpoints for active campaigns.
     */
    public function processActiveSequences(): int
    {
        $dispatched = 0;

        $campaigns = Campaign::where('status', 'active')
            ->with(['emailAccount', 'sequenceSteps'])
            ->get();

        foreach ($campaigns as $campaign) {
            if (!$campaign->emailAccount) {
                continue;
            }

            $dueContacts = CampaignContact::where('campaign_id', $campaign->id)
                ->whereIn('status', ['enrolled', 'in_progress'])
                ->where('next_send_at', '<=', now())
                ->with('contact')
                ->limit(20)
                ->get();

            foreach ($dueContacts as $campContact) {
                $contact = $campContact->contact;
                if (!$contact || $contact->status === 'unsubscribed') {
                    $campContact->update(['status' => 'unsubscribed']);
                    continue;
                }

                $nextStepNumber = $campContact->current_step + 1;
                $step = $campaign->sequenceSteps->firstWhere('step_number', $nextStepNumber);

                if (!$step || !$step->is_active) {
                    // Sequence reached completion
                    $campContact->update([
                        'status' => 'completed',
                        'completed_at' => now(),
                        'next_send_at' => null,
                    ]);
                    continue;
                }

                // Send email
                $sendResult = $this->sendingService->sendEmail(
                    $campaign->emailAccount,
                    $contact,
                    $step->subject,
                    $step->body_template,
                    $campaign->id,
                    $campContact->id,
                    $step->step_number
                );

                if ($sendResult['success']) {
                    $dispatched++;
                    // Check next step
                    $followingStepNumber = $nextStepNumber + 1;
                    $followingStep = $campaign->sequenceSteps->firstWhere('step_number', $followingStepNumber);

                    if ($followingStep && $followingStep->is_active) {
                        $nextSendDate = Carbon::now()->addDays($followingStep->delay_days)->addHours($followingStep->delay_hours);
                        $campContact->update([
                            'current_step' => $nextStepNumber,
                            'status' => 'in_progress',
                            'next_send_at' => $nextSendDate,
                        ]);
                    } else {
                        $campContact->update([
                            'current_step' => $nextStepNumber,
                            'status' => 'completed',
                            'completed_at' => now(),
                            'next_send_at' => null,
                        ]);
                    }
                } elseif ($sendResult['status'] === 'suppressed') {
                    $campContact->update([
                        'status' => 'unsubscribed',
                        'next_send_at' => null,
                    ]);
                }
            }
        }

        return $dispatched;
    }
}
