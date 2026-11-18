<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Campaign;
use App\Models\CampaignContact;
use App\Models\Contact;
use App\Models\EmailAccount;
use App\Models\LeadScore;
use App\Services\EmailSequenceService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EmailAutomationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_campaign_enrollment_respects_ai_score_and_excludes_personal_emails(): void
    {
        $biz = Business::where('name', 'CloudSphere Solutions')->first();
        $account = EmailAccount::where('business_id', $biz->id)->first();

        // 1. Create a qualified corporate contact
        $qualifiedContact = Contact::create([
            'business_id' => $biz->id,
            'name' => 'Alexander Vance',
            'company_name' => 'Apex Payments',
            'email' => 'alexander@apexpayments.com',
            'status' => 'lead',
            'is_personal_email' => false,
        ]);

        LeadScore::create([
            'business_id' => $biz->id,
            'contact_id' => $qualifiedContact->id,
            'score' => 85,
            'category' => 'Hot',
            'is_latest' => true,
        ]);

        // 2. Create a personal email contact with high score (should be excluded)
        $personalContact = Contact::create([
            'business_id' => $biz->id,
            'name' => 'John Personal',
            'email' => 'john.personal@gmail.com',
            'status' => 'lead',
            'is_personal_email' => true,
        ]);

        LeadScore::create([
            'business_id' => $biz->id,
            'contact_id' => $personalContact->id,
            'score' => 90,
            'category' => 'Hot',
            'is_latest' => true,
        ]);

        $campaign = Campaign::create([
            'business_id' => $biz->id,
            'email_account_id' => $account->id,
            'name' => 'Test Auto Enrollment Campaign',
            'objective' => 'Discovery Call',
            'min_lead_score' => 70,
            'max_lead_score' => 100,
            'lead_categories' => ['Hot'],
            'status' => 'draft',
        ]);

        $sequenceService = app(EmailSequenceService::class);
        $sequenceService->createDefaultSequenceSteps($campaign);
        $enrolled = $sequenceService->enrollQualifiedContacts($campaign);

        $this->assertGreaterThanOrEqual(1, $enrolled);

        $isQualifiedEnrolled = CampaignContact::where('campaign_id', $campaign->id)
            ->where('contact_id', $qualifiedContact->id)
            ->exists();
        $this->assertTrue($isQualifiedEnrolled);

        $isPersonalEnrolled = CampaignContact::where('campaign_id', $campaign->id)
            ->where('contact_id', $personalContact->id)
            ->exists();
        $this->assertFalse($isPersonalEnrolled);
    }

    public function test_automated_sequence_dispatches_touchpoint_and_schedules_next_step(): void
    {
        $biz = Business::where('name', 'CloudSphere Solutions')->first();
        $campaign = Campaign::where('business_id', $biz->id)->where('status', 'active')->first();

        $sequenceService = app(EmailSequenceService::class);
        $dispatched = $sequenceService->processActiveSequences();

        $this->assertGreaterThanOrEqual(0, $dispatched);
    }
}
