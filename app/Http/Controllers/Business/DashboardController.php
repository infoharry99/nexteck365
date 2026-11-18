<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Campaign;
use App\Models\CampaignContact;
use App\Models\Contact;
use App\Models\EmailLog;
use App\Models\EmailReply;
use App\Models\LeadScore;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $businessId = Auth::user()->business_id;
        $business = Auth::user()->business;

        $totalContacts = Contact::where('business_id', $businessId)->count();
        $scoredContacts = LeadScore::where('business_id', $businessId)->where('is_latest', true)->count();
        $pendingScoring = max(0, $totalContacts - $scoredContacts);

        $hotLeads = LeadScore::where('business_id', $businessId)->where('category', 'Hot')->where('is_latest', true)->count();
        $warmLeads = LeadScore::where('business_id', $businessId)->where('category', 'Warm')->where('is_latest', true)->count();
        $mediumLeads = LeadScore::where('business_id', $businessId)->where('category', 'Medium')->where('is_latest', true)->count();
        $lowLeads = LeadScore::where('business_id', $businessId)->where('category', 'Low')->where('is_latest', true)->count();

        $activeCampaigns = Campaign::where('business_id', $businessId)->where('status', 'active')->count();
        $totalEmailsSent = EmailLog::where('business_id', $businessId)->where('status', 'sent')->count();
        $totalReplies = EmailReply::where('business_id', $businessId)->count();
        $interestedLeads = EmailReply::where('business_id', $businessId)
            ->whereIn('ai_classification', ['Interested', 'Meeting Requested'])
            ->count();

        // Recent high-potential contacts
        $recentHotLeads = Contact::where('business_id', $businessId)
            ->whereHas('latestLeadScore', function ($q) {
                $q->whereIn('category', ['Hot', 'Warm']);
            })
            ->with('latestLeadScore')
            ->latest()
            ->take(6)
            ->get();

        // Upcoming scheduled sequence touchpoints
        $upcomingSends = CampaignContact::whereHas('campaign', function ($q) use ($businessId) {
                $q->where('business_id', $businessId);
            })
            ->where('status', 'in_progress')
            ->whereNotNull('next_send_at')
            ->with(['contact', 'campaign'])
            ->orderBy('next_send_at')
            ->take(5)
            ->get();

        // Tasks pending
        $pendingTasks = Task::where('business_id', $businessId)
            ->where('status', 'pending')
            ->with('contact')
            ->orderBy('due_date')
            ->take(5)
            ->get();

        // Industry breakdown for Chart.js
        $industryStats = Contact::where('business_id', $businessId)
            ->selectRaw('industry, count(*) as count')
            ->whereNotNull('industry')
            ->groupBy('industry')
            ->orderByDesc('count')
            ->limit(5)
            ->pluck('count', 'industry');

        return view('business.dashboard', compact(
            'business',
            'totalContacts',
            'scoredContacts',
            'pendingScoring',
            'hotLeads',
            'warmLeads',
            'mediumLeads',
            'lowLeads',
            'activeCampaigns',
            'totalEmailsSent',
            'totalReplies',
            'interestedLeads',
            'recentHotLeads',
            'upcomingSends',
            'pendingTasks',
            'industryStats'
        ));
    }
}
