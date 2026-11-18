<?php

namespace App\Services;

use App\Models\BusinessProfile;
use App\Models\Contact;
use App\Models\LeadScore;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LeadScoringService
{
    protected OpenAIService $openAIService;
    protected WebsiteAnalysisService $websiteService;

    public function __construct(OpenAIService $openAIService, WebsiteAnalysisService $websiteService)
    {
        $this->openAIService = $openAIService;
        $this->websiteService = $websiteService;
    }

    /**
     * Score a single contact.
     */
    public function scoreContact(Contact $contact): ?LeadScore
    {
        $business = $contact->business;
        if (!$business || !$business->profile) {
            Log::warning("Cannot score contact #{$contact->id}: Missing business profile.");
            return null;
        }

        $profile = $business->profile;

        // Extract website data if available
        $websiteData = null;
        if (!empty($contact->website)) {
            $websiteData = $this->websiteService->analyze($contact->website);
        }

        $result = $this->openAIService->scoreLead($profile, $contact, $websiteData);
        if (!$result['success']) {
            return null;
        }

        $data = $result['data'];

        return DB::transaction(function () use ($contact, $data, $result) {
            // Mark older scores for this contact as not latest
            LeadScore::where('contact_id', $contact->id)->update(['is_latest' => false]);

            $leadScore = LeadScore::create([
                'business_id' => $contact->business_id,
                'contact_id' => $contact->id,
                'score' => $data['lead_score'],
                'category' => $data['category'],
                'industry_match' => $data['industry_match'],
                'service_relevance' => $data['service_relevance'],
                'target_audience_match' => $data['target_audience_match'],
                'company_size_match' => $data['company_size_match'],
                'business_compatibility' => $data['business_compatibility'],
                'summary' => $data['summary'],
                'opportunities' => $data['opportunities'],
                'reasons' => $data['reasons'],
                'recommendation' => $data['recommendation'],
                'missing_information' => $data['missing_information'],
                'confidence' => $data['confidence'],
                'tokens_used' => $result['tokens'],
                'cost_estimate' => $result['cost'],
                'is_latest' => true,
            ]);

            // Update contact status if appropriate
            if ($data['category'] === 'Hot' && $contact->status === 'lead') {
                $contact->update(['status' => 'prospect']);
            }

            return $leadScore;
        });
    }

    /**
     * Score all pending contacts for a business.
     */
    public function scorePendingContacts(int $businessId): int
    {
        $scoredCount = 0;
        $contacts = Contact::where('business_id', $businessId)
            ->whereDoesntHave('latestLeadScore')
            ->limit(50)
            ->get();

        foreach ($contacts as $contact) {
            if ($this->scoreContact($contact)) {
                $scoredCount++;
            }
        }

        return $scoredCount;
    }
}
