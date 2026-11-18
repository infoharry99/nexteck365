<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AiAnalysisLog;
use App\Models\Business;
use App\Models\Campaign;
use App\Models\Contact;
use App\Models\EmailLog;
use App\Models\EmailReply;
use App\Models\LeadScore;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBusinesses = Business::count();
        $activeBusinesses = Business::where('status', 'active')->count();
        $inactiveBusinesses = Business::where('status', '!=', 'active')->count();
        $totalBusinessAdmins = User::where('role', 'business_admin')->count();

        $totalContacts = Contact::count();
        $totalAiScoringRequests = LeadScore::count();
        $totalCampaigns = Campaign::count();
        $totalEmailsSent = EmailLog::where('status', 'sent')->count();
        $totalReplies = EmailReply::count();

        // OpenAI API usage stats
        $totalPromptTokens = AiAnalysisLog::sum('tokens_prompt');
        $totalCompletionTokens = AiAnalysisLog::sum('tokens_completion');
        $estimatedCost = round(($totalPromptTokens * 0.00000015) + ($totalCompletionTokens * 0.0000006), 4);

        // Recent businesses with contact and campaign counts
        $recentBusinesses = Business::withCount(['contacts', 'campaigns', 'emailLogs'])
            ->latest()
            ->take(8)
            ->get();

        // Platform recent activity
        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('superadmin.dashboard', compact(
            'totalBusinesses',
            'activeBusinesses',
            'inactiveBusinesses',
            'totalBusinessAdmins',
            'totalContacts',
            'totalAiScoringRequests',
            'totalCampaigns',
            'totalEmailsSent',
            'totalReplies',
            'totalPromptTokens',
            'totalCompletionTokens',
            'estimatedCost',
            'recentBusinesses',
            'recentActivities'
        ));
    }
}
