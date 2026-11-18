<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\EmailReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InterestedLeadsController extends Controller
{
    public function index()
    {
        $businessId = Auth::user()->business_id;

        // Leads that replied positively
        $repliedLeads = EmailReply::where('business_id', $businessId)
            ->whereIn('ai_classification', ['Interested', 'Meeting Requested'])
            ->with(['contact.latestLeadScore', 'campaign'])
            ->latest('received_at')
            ->get();

        // Hot AI scored contacts
        $hotScoredContacts = Contact::where('business_id', $businessId)
            ->whereHas('latestLeadScore', function ($q) {
                $q->where('category', 'Hot');
            })
            ->with(['latestLeadScore', 'tasks', 'emailReplies'])
            ->latest()
            ->paginate(15);

        return view('business.interested.index', compact('repliedLeads', 'hotScoredContacts'));
    }

    public function markCustomer($contactId)
    {
        $businessId = Auth::user()->business_id;
        $contact = Contact::where('business_id', $businessId)->findOrFail($contactId);

        $contact->update(['status' => 'customer']);

        return back()->with('success', "Lead {$contact->name} converted to Customer!");
    }
}
