<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\AiAnalysisLog;
use App\Models\Contact;
use App\Models\LeadScore;
use App\Services\LeadScoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadScoringController extends Controller
{
    protected LeadScoringService $scoringService;

    public function __construct(LeadScoringService $scoringService)
    {
        $this->scoringService = $scoringService;
    }

    public function index(Request $request)
    {
        $businessId = Auth::user()->business_id;

        $query = LeadScore::where('business_id', $businessId)
            ->where('is_latest', true)
            ->with('contact');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('min_score')) {
            $query->where('score', '>=', (int) $request->min_score);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('contact', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $leadScores = $query->orderByDesc('score')->paginate(20)->withQueryString();

        $hotCount = LeadScore::where('business_id', $businessId)->where('category', 'Hot')->where('is_latest', true)->count();
        $warmCount = LeadScore::where('business_id', $businessId)->where('category', 'Warm')->where('is_latest', true)->count();
        $mediumCount = LeadScore::where('business_id', $businessId)->where('category', 'Medium')->where('is_latest', true)->count();
        $lowCount = LeadScore::where('business_id', $businessId)->where('category', 'Low')->where('is_latest', true)->count();

        $pendingCount = Contact::where('business_id', $businessId)
            ->whereDoesntHave('latestLeadScore')
            ->count();

        $totalTokens = AiAnalysisLog::where('business_id', $businessId)->sum('tokens_prompt') + AiAnalysisLog::where('business_id', $businessId)->sum('tokens_completion');

        return view('business.scoring.index', compact(
            'leadScores',
            'hotCount',
            'warmCount',
            'mediumCount',
            'lowCount',
            'pendingCount',
            'totalTokens'
        ));
    }

    public function scorePending()
    {
        $businessId = Auth::user()->business_id;
        $count = $this->scoringService->scorePendingContacts($businessId);

        if ($count > 0) {
            return back()->with('success', "Successfully analyzed and scored {$count} pending contacts using AI.");
        }

        return back()->with('info', 'No pending unscored contacts found.');
    }

    public function history($contactId)
    {
        $businessId = Auth::user()->business_id;
        $contact = Contact::where('business_id', $businessId)->findOrFail($contactId);
        $scores = LeadScore::where('contact_id', $contactId)->latest()->get();
        $logs = AiAnalysisLog::where('contact_id', $contactId)->latest()->get();

        return view('business.scoring.history', compact('contact', 'scores', 'logs'));
    }
}
