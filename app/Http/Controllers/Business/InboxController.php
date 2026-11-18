<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\EmailReply;
use App\Services\EmailReplyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InboxController extends Controller
{
    protected EmailReplyService $replyService;

    public function __construct(EmailReplyService $replyService)
    {
        $this->replyService = $replyService;
    }

    public function index(Request $request)
    {
        $businessId = Auth::user()->business_id;

        $query = EmailReply::where('business_id', $businessId)
            ->with(['contact', 'campaign']);

        if ($request->filled('classification')) {
            $query->where(function ($q) use ($request) {
                $q->where('ai_classification', $request->classification)
                  ->orWhere('manual_classification', $request->classification);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('sender_email', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('body', 'like', "%{$search}%");
            });
        }

        $replies = $query->latest('received_at')->paginate(20)->withQueryString();

        $unreadCount = EmailReply::where('business_id', $businessId)->where('is_read', false)->count();
        $interestedCount = EmailReply::where('business_id', $businessId)->whereIn('ai_classification', ['Interested', 'Meeting Requested'])->count();

        return view('business.inbox.index', compact('replies', 'unreadCount', 'interestedCount'));
    }

    public function show($id)
    {
        $businessId = Auth::user()->business_id;
        $reply = EmailReply::where('business_id', $businessId)->with(['contact', 'campaign', 'emailLog'])->findOrFail($id);

        if (!$reply->is_read) {
            $reply->update(['is_read' => true]);
        }

        return view('business.inbox.show', compact('reply'));
    }

    public function reclassify(Request $request, $id)
    {
        $request->validate([
            'classification' => 'required|in:Interested,Not Interested,Need More Information,Meeting Requested,Follow Up Later,Out of Office,Unsubscribe',
        ]);

        $businessId = Auth::user()->business_id;
        $reply = EmailReply::where('business_id', $businessId)->findOrFail($id);

        $reply->update([
            'manual_classification' => $request->classification,
        ]);

        return back()->with('success', "Classification updated to '{$request->classification}'.");
    }

    public function simulate(Request $request)
    {
        $request->validate([
            'sender_email' => 'required|email',
            'subject' => 'required|string',
            'body' => 'required|string',
        ]);

        $businessId = Auth::user()->business_id;

        $reply = $this->replyService->handleIncomingReply(
            $request->sender_email,
            $request->subject,
            $request->body,
            null,
            $businessId
        );

        return redirect()->route('business.inbox.show', $reply->id)
            ->with('success', "New reply received and categorized as '{$reply->ai_classification}' by AI!");
    }
}
