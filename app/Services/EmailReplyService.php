<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Campaign;
use App\Models\CampaignContact;
use App\Models\Contact;
use App\Models\EmailLog;
use App\Models\EmailReply;
use App\Models\SuppressionList;
use App\Models\Task;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmailReplyService
{
    protected OpenAIService $openAIService;

    public function __construct(OpenAIService $openAIService)
    {
        $this->openAIService = $openAIService;
    }

    /**
     * Process an incoming email reply.
     */
    public function handleIncomingReply(string $senderEmail, string $subject, string $body, ?string $trackingToken = null, ?int $businessId = null): ?EmailReply
    {
        $senderEmail = strtolower(trim($senderEmail));

        // Find email log by tracking token if supplied
        $emailLog = null;
        if (!empty($trackingToken)) {
            $emailLog = EmailLog::where('tracking_token', $trackingToken)->first();
        }

        // If not found by token, look up recent email log for this email
        if (!$emailLog) {
            $emailLogQuery = EmailLog::where('recipient_email', $senderEmail)->latest();
            if ($businessId) {
                $emailLogQuery->where('business_id', $businessId);
            }
            $emailLog = $emailLogQuery->first();
        }

        $businessId = $businessId ?? ($emailLog ? $emailLog->business_id : null);

        // Find contact
        $contactQuery = Contact::where('email', $senderEmail);
        if ($businessId) {
            $contactQuery->where('business_id', $businessId);
        }
        $contact = $contactQuery->first();

        if (!$contact && !$businessId) {
            Log::warning("Incoming reply from unknown sender {$senderEmail} without business context.");
            return null;
        }

        if (!$contact) {
            // Auto create contact if not existing
            $contact = Contact::create([
                'business_id' => $businessId,
                'name' => explode('@', $senderEmail)[0],
                'email' => $senderEmail,
                'status' => 'lead',
            ]);
        }

        $campaignId = $emailLog ? $emailLog->campaign_id : null;
        if (!$campaignId) {
            $activeCampContact = CampaignContact::where('contact_id', $contact->id)
                ->whereIn('status', ['enrolled', 'in_progress'])
                ->latest()
                ->first();
            if ($activeCampContact) {
                $campaignId = $activeCampContact->campaign_id;
            }
        }

        // Classify reply with AI
        $classification = $this->openAIService->classifyReply($body, $subject);

        return DB::transaction(function () use ($contact, $campaignId, $emailLog, $senderEmail, $subject, $body, $classification) {
            $reply = EmailReply::create([
                'business_id' => $contact->business_id,
                'campaign_id' => $campaignId,
                'contact_id' => $contact->id,
                'email_log_id' => $emailLog?->id,
                'sender_email' => $senderEmail,
                'subject' => $subject,
                'body' => $body,
                'ai_classification' => $classification['category'],
                'confidence' => $classification['confidence'],
                'received_at' => now(),
            ]);

            // Update email log status to replied
            if ($emailLog) {
                $emailLog->update(['status' => 'replied']);
            }

            // STOP remaining sequence steps for this contact in the campaign
            if ($campaignId) {
                CampaignContact::where('campaign_id', $campaignId)
                    ->where('contact_id', $contact->id)
                    ->update([
                        'status' => 'replied',
                        'next_send_at' => null,
                    ]);
            }

            // Handle specific AI classifications
            if ($classification['category'] === 'Unsubscribe') {
                $contact->update(['status' => 'unsubscribed']);
                SuppressionList::firstOrCreate([
                    'business_id' => $contact->business_id,
                    'email' => $contact->email,
                ], [
                    'reason' => 'unsubscribe',
                ]);
            } elseif (in_array($classification['category'], ['Interested', 'Meeting Requested'])) {
                $contact->update(['status' => 'prospect']);

                // Create follow up task for business admin
                Task::create([
                    'business_id' => $contact->business_id,
                    'contact_id' => $contact->id,
                    'title' => "Follow up with interested lead: {$contact->name} ({$contact->company_name})",
                    'description' => "Prospect replied with '{$classification['category']}': \"{$subject}\"",
                    'due_date' => now()->addDay(),
                    'priority' => 'high',
                    'status' => 'pending',
                ]);
            }

            ActivityLog::log(
                "Received email reply from {$contact->name} ({$classification['category']})",
                EmailReply::class,
                $reply->id,
                ['category' => $classification['category'], 'confidence' => $classification['confidence']],
                $contact->business_id
            );

            return $reply;
        });
    }
}
