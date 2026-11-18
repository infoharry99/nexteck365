<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\CampaignContact;
use App\Models\Contact;
use App\Models\EmailAccount;
use App\Models\EmailLog;
use App\Models\EmailReply;
use App\Models\LeadScore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $businessId = Auth::user()->business_id;

        $totalContacts = Contact::where('business_id', $businessId)->count();
        $totalEnrolled = CampaignContact::whereHas('campaign', function ($q) use ($businessId) {
            $q->where('business_id', $businessId);
        })->count();

        $emailsSent = EmailLog::where('business_id', $businessId)->where('status', 'sent')->count();
        $delivered = $emailsSent; // Or based on webhook confirmations
        $opened = EmailLog::where('business_id', $businessId)->whereNotNull('opened_at')->count();
        $clicked = EmailLog::where('business_id', $businessId)->whereNotNull('clicked_at')->count();
        $replies = EmailReply::where('business_id', $businessId)->count();
        $interestedReplies = EmailReply::where('business_id', $businessId)->whereIn('ai_classification', ['Interested', 'Meeting Requested'])->count();
        $bounced = EmailLog::where('business_id', $businessId)->whereNotNull('bounced_at')->count();
        $unsubscribed = Contact::where('business_id', $businessId)->where('status', 'unsubscribed')->count();

        // Calculate rates
        $deliveryRate = $emailsSent > 0 ? round(($delivered / $emailsSent) * 100, 1) : 100;
        $openRate = $delivered > 0 ? round(($opened / $delivered) * 100, 1) : 0;
        $clickRate = $delivered > 0 ? round(($clicked / $delivered) * 100, 1) : 0;
        $replyRate = $delivered > 0 ? round(($replies / $delivered) * 100, 1) : 0;
        $positiveRate = $replies > 0 ? round(($interestedReplies / $replies) * 100, 1) : 0;

        // Step-wise performance breakdown
        $stepStats = EmailLog::where('business_id', $businessId)
            ->selectRaw('step_number, count(*) as sent, count(opened_at) as opened, count(clicked_at) as clicked')
            ->groupBy('step_number')
            ->orderBy('step_number')
            ->get();

        // Campaign-wise performance breakdown
        $campaigns = Campaign::where('business_id', $businessId)
            ->withCount(['campaignContacts', 'emailLogs', 'emailReplies'])
            ->get();

        // Email account stats
        $accounts = EmailAccount::where('business_id', $businessId)->get();

        return view('business.reports.index', compact(
            'totalContacts',
            'totalEnrolled',
            'emailsSent',
            'delivered',
            'opened',
            'clicked',
            'replies',
            'interestedReplies',
            'bounced',
            'unsubscribed',
            'deliveryRate',
            'openRate',
            'clickRate',
            'replyRate',
            'positiveRate',
            'stepStats',
            'campaigns',
            'accounts'
        ));
    }
}
