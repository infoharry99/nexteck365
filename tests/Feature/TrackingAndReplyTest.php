<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Campaign;
use App\Models\CampaignContact;
use App\Models\Contact;
use App\Models\EmailLog;
use App\Models\SuppressionList;
use App\Models\Task;
use App\Services\EmailReplyService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TrackingAndReplyTest extends TestCase
{
    use DatabaseTransactions;

    public function test_tracking_pixel_records_open_event(): void
    {
        $log = EmailLog::first();
        $this->assertNotNull($log);

        $response = $this->get(route('tracking.open', $log->tracking_token));
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'image/gif');

        $log->refresh();
        $this->assertNotNull($log->opened_at);
    }

    public function test_tracking_unsubscribe_endpoint(): void
    {
        $biz = Business::first();
        $contact = Contact::create([
            'business_id' => $biz->id,
            'name' => 'Opt Out User',
            'email' => 'optout.test@example.com',
            'status' => 'lead',
        ]);

        $log = EmailLog::create([
            'business_id' => $biz->id,
            'contact_id' => $contact->id,
            'tracking_token' => 'optout-token-12345',
            'recipient_email' => $contact->email,
            'subject' => 'Test email',
            'body' => 'Body text',
            'status' => 'sent',
        ]);

        $response = $this->get(route('tracking.unsubscribe', 'optout-token-12345'));
        $response->assertStatus(200);
        $response->assertSee('You Have Been Unsubscribed');

        $contact->refresh();
        $this->assertEquals('unsubscribed', $contact->status);

        $isSuppressed = SuppressionList::where('email', $contact->email)->exists();
        $this->assertTrue($isSuppressed);
    }

    public function test_incoming_reply_halts_sequence_and_creates_follow_up_task(): void
    {
        $biz = Business::where('name', 'CloudSphere Solutions')->first();
        $campaign = Campaign::where('business_id', $biz->id)->first();

        $contact = Contact::create([
            'business_id' => $biz->id,
            'name' => 'Prospect Daniel',
            'email' => 'daniel.prospect@cloudtest.com',
            'company_name' => 'Daniel Cloud Corp',
            'status' => 'lead',
        ]);

        $campContact = CampaignContact::create([
            'campaign_id' => $campaign->id,
            'contact_id' => $contact->id,
            'current_step' => 1,
            'status' => 'in_progress',
            'next_send_at' => now()->addDays(4),
        ]);

        $replyService = app(EmailReplyService::class);
        $reply = $replyService->handleIncomingReply(
            $contact->email,
            'Re: Cloud Cost Audit Question',
            'Hi, this looks great! Can we jump on a call next Tuesday at 2pm? Send a calendar invite.',
            null,
            $biz->id
        );

        $this->assertNotNull($reply);
        $this->assertContains($reply->ai_classification, ['Meeting Requested', 'Interested']);

        // Verify sequence halted
        $campContact->refresh();
        $this->assertEquals('replied', $campContact->status);
        $this->assertNull($campContact->next_send_at);

        // Verify follow up task was generated
        $taskExists = Task::where('business_id', $biz->id)
            ->where('contact_id', $contact->id)
            ->where('priority', 'high')
            ->exists();
        $this->assertTrue($taskExists);
    }
}
