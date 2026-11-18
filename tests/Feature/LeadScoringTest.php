<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Contact;
use App\Models\LeadScore;
use App\Models\User;
use App\Services\LeadScoringService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LeadScoringTest extends TestCase
{
    use DatabaseTransactions;

    public function test_ai_lead_scoring_generates_calibrated_score_and_breakdown(): void
    {
        $biz = Business::where('name', 'CloudSphere Solutions')->first();
        $admin = User::where('business_id', $biz->id)->first();

        $contact = Contact::create([
            'business_id' => $biz->id,
            'name' => 'Jennifer Wu',
            'company_name' => 'Fintech Payments Labs',
            'email' => 'jennifer.wu@fintechpayments.io',
            'job_title' => 'VP Technology & Infrastructure',
            'industry' => 'FinTech',
            'company_size' => '201-500 employees',
            'country' => 'United States',
            'website' => 'https://fintechpayments.io',
            'status' => 'lead',
        ]);

        $scoringService = app(LeadScoringService::class);
        $score = $scoringService->scoreContact($contact);

        $this->assertNotNull($score);
        $this->assertGreaterThanOrEqual(60, $score->score);
        $this->assertContains($score->category, ['Hot', 'Warm']);
        $this->assertNotEmpty($score->opportunities);
        $this->assertNotEmpty($score->reasons);
        $this->assertTrue($score->is_latest);

        // Verify history tracking on re-score
        $score2 = $scoringService->scoreContact($contact);
        $this->assertTrue($score2->is_latest);

        $score->refresh();
        $this->assertFalse($score->is_latest);

        $totalScoresForContact = LeadScore::where('contact_id', $contact->id)->count();
        $this->assertEquals(2, $totalScoresForContact);
    }
}
