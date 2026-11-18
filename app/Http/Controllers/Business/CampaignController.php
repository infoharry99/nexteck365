<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Campaign;
use App\Models\CampaignContact;
use App\Models\Contact;
use App\Models\ContactTag;
use App\Models\EmailAccount;
use App\Models\EmailSequenceStep;
use App\Services\EmailSendingService;
use App\Services\EmailSequenceService;
use App\Services\OpenAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CampaignController extends Controller
{
    protected EmailSequenceService $sequenceService;
    protected OpenAIService $openAIService;
    protected EmailSendingService $sendingService;

    public function __construct(
        EmailSequenceService $sequenceService,
        OpenAIService $openAIService,
        EmailSendingService $sendingService
    ) {
        $this->sequenceService = $sequenceService;
        $this->openAIService = $openAIService;
        $this->sendingService = $sendingService;
    }

    public function index()
    {
        $businessId = Auth::user()->business_id;

        $campaigns = Campaign::where('business_id', $businessId)
            ->with(['emailAccount', 'sequenceSteps'])
            ->withCount(['campaignContacts', 'emailLogs', 'emailReplies'])
            ->latest()
            ->paginate(15);

        return view('business.campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        $businessId = Auth::user()->business_id;
        $emailAccounts = EmailAccount::where('business_id', $businessId)->where('status', 'active')->get();
        $industries = Contact::where('business_id', $businessId)->whereNotNull('industry')->distinct()->pluck('industry');
        $countries = Contact::where('business_id', $businessId)->whereNotNull('country')->distinct()->pluck('country');
        $tags = ContactTag::where('business_id', $businessId)->get();

        return view('business.campaigns.create', compact('emailAccounts', 'industries', 'countries', 'tags'));
    }

    public function store(Request $request)
    {
        $businessId = Auth::user()->business_id;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'objective' => 'required|string|max:255',
            'email_account_id' => 'required|exists:email_accounts,id',
            'min_lead_score' => 'required|integer|min:0|max:100',
            'max_lead_score' => 'required|integer|min:0|max:100',
            'target_industries' => 'nullable|array',
            'target_countries' => 'nullable|array',
            'lead_categories' => 'nullable|array',
            'scheduled_at' => 'nullable|date',
        ]);

        $validated['business_id'] = $businessId;
        $validated['status'] = 'draft';

        $campaign = Campaign::create($validated);

        // Auto create default 4-touch sequence steps
        $this->sequenceService->createDefaultSequenceSteps($campaign);

        // Auto enroll qualified contacts
        $enrolledCount = $this->sequenceService->enrollQualifiedContacts($campaign);

        ActivityLog::log("Created campaign {$campaign->name} with {$enrolledCount} contacts enrolled", Campaign::class, $campaign->id);

        return redirect()->route('business.campaigns.sequence', $campaign->id)
            ->with('success', "Campaign created! {$enrolledCount} qualified contacts enrolled. Now customize your 4-touch sequence.");
    }

    public function show($id)
    {
        $businessId = Auth::user()->business_id;
        $campaign = Campaign::where('business_id', $businessId)
            ->with(['emailAccount', 'sequenceSteps'])
            ->withCount(['campaignContacts', 'emailLogs', 'emailReplies'])
            ->findOrFail($id);

        $contacts = CampaignContact::where('campaign_id', $campaign->id)
            ->with(['contact.latestLeadScore'])
            ->paginate(20);

        $sentCount = $campaign->emailLogs()->where('status', 'sent')->count();
        $openedCount = $campaign->emailLogs()->whereNotNull('opened_at')->count();
        $clickedCount = $campaign->emailLogs()->whereNotNull('clicked_at')->count();
        $repliedCount = $campaign->emailReplies()->count();
        $interestedCount = $campaign->emailReplies()->whereIn('ai_classification', ['Interested', 'Meeting Requested'])->count();

        return view('business.campaigns.show', compact(
            'campaign',
            'contacts',
            'sentCount',
            'openedCount',
            'clickedCount',
            'repliedCount',
            'interestedCount'
        ));
    }

    public function sequence($id)
    {
        $businessId = Auth::user()->business_id;
        $campaign = Campaign::where('business_id', $businessId)
            ->with('sequenceSteps')
            ->findOrFail($id);

        return view('business.campaigns.sequence', compact('campaign'));
    }

    public function updateSequence(Request $request, $id)
    {
        $businessId = Auth::user()->business_id;
        $campaign = Campaign::where('business_id', $businessId)->findOrFail($id);

        $request->validate([
            'steps' => 'required|array',
            'steps.*.step_number' => 'required|integer',
            'steps.*.step_title' => 'required|string',
            'steps.*.delay_days' => 'required|integer|min:0',
            'steps.*.subject' => 'required|string',
            'steps.*.body_template' => 'required|string',
        ]);

        foreach ($request->steps as $stepData) {
            EmailSequenceStep::updateOrCreate(
                [
                    'campaign_id' => $campaign->id,
                    'step_number' => $stepData['step_number'],
                ],
                [
                    'step_title' => $stepData['step_title'],
                    'delay_days' => $stepData['delay_days'],
                    'delay_hours' => $stepData['delay_hours'] ?? 0,
                    'subject' => $stepData['subject'],
                    'body_template' => $stepData['body_template'],
                    'is_active' => isset($stepData['is_active']) ? (bool) $stepData['is_active'] : true,
                ]
            );
        }

        return back()->with('success', 'Sequence touchpoints updated successfully.');
    }

    public function generateAiEmail(Request $request, $id)
    {
        $request->validate([
            'step_number' => 'required|integer|between:1,4',
        ]);

        $businessId = Auth::user()->business_id;
        $campaign = Campaign::where('business_id', $businessId)->findOrFail($id);
        $business = Auth::user()->business;
        $profile = $business->profile;

        // Pick sample contact from campaign or business
        $sampleContact = Contact::where('business_id', $businessId)
            ->with('latestLeadScore')
            ->first();

        if (!$sampleContact) {
            return response()->json(['error' => 'Please add at least one contact to preview personalized email generation.'], 422);
        }

        $generated = $this->openAIService->generateEmail(
            $business,
            $profile,
            $sampleContact,
            $sampleContact->latestLeadScore,
            $campaign->objective ?? 'Start a conversation',
            (int) $request->step_number
        );

        return response()->json([
            'success' => true,
            'subject' => $generated['subject'] ?? '',
            'body' => $generated['body'] ?? '',
        ]);
    }

    public function toggleStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:active,paused,completed']);
        $businessId = Auth::user()->business_id;
        $campaign = Campaign::where('business_id', $businessId)->findOrFail($id);

        $campaign->update(['status' => $request->status]);

        // If activating, trigger processing
        if ($request->status === 'active') {
            $this->sequenceService->processActiveSequences();
        }

        ActivityLog::log("Updated campaign {$campaign->name} status to {$request->status}", Campaign::class, $campaign->id);

        return back()->with('success', "Campaign status changed to {$request->status}.");
    }

    public function sendTestEmail(Request $request, $id)
    {
        $request->validate([
            'test_email' => 'required|email',
            'step_number' => 'required|integer|between:1,4',
        ]);

        $businessId = Auth::user()->business_id;
        $campaign = Campaign::where('business_id', $businessId)->with(['emailAccount', 'sequenceSteps'])->findOrFail($id);

        if (!$campaign->emailAccount) {
            return back()->with('error', 'Campaign does not have an active sending account assigned.');
        }

        $step = $campaign->sequenceSteps->firstWhere('step_number', (int) $request->step_number);
        if (!$step) {
            return back()->with('error', 'Sequence step not found.');
        }

        // Create temporary contact object for preview test
        $tempContact = new Contact([
            'business_id' => $businessId,
            'name' => 'Test Recipient',
            'company_name' => 'Test Company',
            'email' => $request->test_email,
            'job_title' => 'Director',
            'industry' => 'Technology',
        ]);

        $res = $this->sendingService->sendEmail(
            $campaign->emailAccount,
            $tempContact,
            "[TEST STEP {$step->step_number}] " . $step->subject,
            $step->body_template,
            $campaign->id,
            null,
            $step->step_number
        );

        if ($res['success']) {
            return back()->with('success', "Test email sent to {$request->test_email} successfully.");
        }

        return back()->with('error', 'Test email failed: ' . ($res['message'] ?? 'Unknown error'));
    }
}
