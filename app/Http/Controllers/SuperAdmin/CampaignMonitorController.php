<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Campaign;
use App\Models\EmailAccount;
use App\Models\EmailLog;
use Illuminate\Http\Request;

class CampaignMonitorController extends Controller
{
    public function index(Request $request)
    {
        $campaignsQuery = Campaign::with(['business', 'emailAccount'])
            ->withCount(['campaignContacts', 'emailLogs', 'emailReplies']);

        if ($request->filled('business_id')) {
            $campaignsQuery->where('business_id', $request->business_id);
        }

        if ($request->filled('status')) {
            $campaignsQuery->where('status', $request->status);
        }

        $campaigns = $campaignsQuery->latest()->paginate(15)->withQueryString();

        $businesses = Business::orderBy('name')->get();
        $emailAccounts = EmailAccount::with('business')->get();

        $recentLogs = EmailLog::with(['business', 'campaign', 'contact'])
            ->latest()
            ->take(15)
            ->get();

        return view('superadmin.campaigns.index', compact('campaigns', 'businesses', 'emailAccounts', 'recentLogs'));
    }
}
