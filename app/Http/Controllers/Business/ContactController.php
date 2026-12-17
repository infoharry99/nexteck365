<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Jobs\ScoreContactsJob;
use App\Models\ActivityLog;
use App\Models\Contact;
use App\Models\ContactTag;
use App\Models\Note;
use App\Models\Task;
use App\Services\LeadScoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $businessId = Auth::user()->business_id;

        $query = Contact::where('business_id', $businessId)
            ->with(['latestLeadScore', 'tags', 'latestCallAssignment.telecaller']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('job_title', 'like', "%{$search}%");
            });
        }

        // Filters
        if ($request->filled('industry')) {
            $query->where('industry', $request->industry);
        }

        if ($request->filled('company_size')) {
            $query->where('company_size', $request->company_size);
        }

        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('lead_category')) {
            $query->whereHas('latestLeadScore', function ($q) use ($request) {
                $q->where('category', $request->lead_category);
            });
        }

        if ($request->filled('min_score')) {
            $query->whereHas('latestLeadScore', function ($q) use ($request) {
                $q->where('score', '>=', (int) $request->min_score);
            });
        }

        $contacts = $query->latest()->paginate(20)->withQueryString();

        // Summary Metric Stats
        $base = Contact::where('business_id', $businessId);
        $totalCount = (clone $base)->count();
        $hotCount = (clone $base)->whereHas('latestLeadScore', fn($q) => $q->where('category', 'Hot'))->count();
        $warmCount = (clone $base)->whereHas('latestLeadScore', fn($q) => $q->where('category', 'Warm'))->count();
        $pendingCount = (clone $base)->whereDoesntHave('latestLeadScore')->count();

        // Filter options for dropdowns
        $industries = Contact::where('business_id', $businessId)->whereNotNull('industry')->distinct()->pluck('industry');
        $countries = Contact::where('business_id', $businessId)->whereNotNull('country')->distinct()->pluck('country');
        $companySizes = Contact::where('business_id', $businessId)->whereNotNull('company_size')->distinct()->pluck('company_size');
        $tags = ContactTag::where('business_id', $businessId)->get();
        $telecallers = \App\Models\User::where('business_id', $businessId)
            ->where('role', 'telecaller')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('business.contacts.index', compact(
            'contacts',
            'industries',
            'countries',
            'companySizes',
            'tags',
            'telecallers',
            'totalCount',
            'hotCount',
            'warmCount',
            'pendingCount'
        ));
    }

    public function create()
    {
        $tags = ContactTag::where('business_id', Auth::user()->business_id)->get();
        return view('business.contacts.create', compact('tags'));
    }

    public function store(Request $request)
    {
        $businessId = Auth::user()->business_id;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:contacts,email,NULL,id,business_id,' . $businessId,
            'phone' => 'nullable|string|max:50',
            'website' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'industry' => 'nullable|string|max:100',
            'company_size' => 'nullable|string|max:50',
            'country' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'linkedin_url' => 'nullable|url|max:255',
            'social_media_url' => 'nullable|string|max:255',
            'instagram_url' => 'nullable|string|max:255',
            'facebook_url' => 'nullable|string|max:255',
            'tiktok_url' => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:100',
            'additional_info' => 'nullable|string',
            'status' => 'required|in:active,lead,prospect,customer,unsubscribed,bounced',
            'tags' => 'nullable|array',
        ]);

        $domain = substr(strrchr($validated['email'], "@"), 1);
        $personalDomains = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 'icloud.com'];
        $validated['is_personal_email'] = in_array(strtolower($domain), $personalDomains);
        $validated['business_id'] = $businessId;

        $tags = $validated['tags'] ?? [];
        unset($validated['tags']);

        $contact = Contact::create($validated);

        if (!empty($tags)) {
            $contact->tags()->sync($tags);
        }

        ActivityLog::log("Added contact {$contact->name} ({$contact->email})", Contact::class, $contact->id);

        return redirect()->route('business.contacts.show', $contact->id)->with('success', 'Contact created successfully.');
    }

    public function show($id)
    {
        $businessId = Auth::user()->business_id;
        $contact = Contact::where('business_id', $businessId)
            ->with(['latestLeadScore', 'leadScores', 'tags', 'notes.author', 'tasks', 'emailLogs.campaign', 'emailReplies', 'callAssignments.telecaller'])
            ->findOrFail($id);

        return view('business.contacts.show', compact('contact'));
    }

    public function edit($id)
    {
        $businessId = Auth::user()->business_id;
        $contact = Contact::where('business_id', $businessId)->with('tags')->findOrFail($id);
        $tags = ContactTag::where('business_id', $businessId)->get();

        return view('business.contacts.edit', compact('contact', 'tags'));
    }

    public function update(Request $request, $id)
    {
        $businessId = Auth::user()->business_id;
        $contact = Contact::where('business_id', $businessId)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => "required|email|max:255|unique:contacts,email,{$contact->id},id,business_id,{$businessId}",
            'phone' => 'nullable|string|max:50',
            'website' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'industry' => 'nullable|string|max:100',
            'company_size' => 'nullable|string|max:50',
            'country' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'linkedin_url' => 'nullable|url|max:255',
            'social_media_url' => 'nullable|string|max:255',
            'instagram_url' => 'nullable|string|max:255',
            'facebook_url' => 'nullable|string|max:255',
            'tiktok_url' => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:100',
            'additional_info' => 'nullable|string',
            'status' => 'required|in:active,lead,prospect,customer,unsubscribed,bounced',
            'tags' => 'nullable|array',
        ]);

        $tags = $validated['tags'] ?? [];
        unset($validated['tags']);

        $contact->update($validated);
        $contact->tags()->sync($tags);

        ActivityLog::log("Updated contact {$contact->name}", Contact::class, $contact->id);

        return redirect()->route('business.contacts.show', $contact->id)->with('success', 'Contact updated successfully.');
    }

    public function destroy($id)
    {
        $businessId = Auth::user()->business_id;
        $contact = Contact::where('business_id', $businessId)->findOrFail($id);
        $name = $contact->name;
        $contact->delete();

        ActivityLog::log("Deleted contact {$name}", Contact::class, $id);

        return redirect()->route('business.contacts.index')->with('success', "Contact {$name} removed.");
    }

    public function scoreNow(LeadScoringService $scoringService, $id)
    {
        $businessId = Auth::user()->business_id;
        $contact = Contact::where('business_id', $businessId)->findOrFail($id);

        $score = $scoringService->scoreContact($contact);

        if ($score) {
            return back()->with('success', "AI Lead Scoring completed! Score: {$score->score}/100 ({$score->category} Lead).");
        }

        return back()->with('error', 'Unable to score contact. Please check your business profile.');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,update_status,score_ai,assign_telecaller',
            'contact_ids' => 'required|array',
            'contact_ids.*' => 'exists:contacts,id',
            'new_status' => 'nullable|in:active,lead,prospect,customer,unsubscribed,bounced',
            'telecaller_id' => 'nullable|exists:users,id',
            'assigned_date' => 'nullable|date',
        ]);

        $businessId = Auth::user()->business_id;
        $ids = $request->contact_ids;

        if ($request->action === 'delete') {
            Contact::where('business_id', $businessId)->whereIn('id', $ids)->delete();
            return back()->with('success', count($ids) . ' contacts deleted successfully.');
        }

        if ($request->action === 'update_status') {
            Contact::where('business_id', $businessId)->whereIn('id', $ids)->update(['status' => $request->new_status]);
            return back()->with('success', count($ids) . " contacts updated to '{$request->new_status}'.");
        }

        if ($request->action === 'score_ai') {
            ScoreContactsJob::dispatch($ids);
            return back()->with('success', count($ids) . ' contacts dispatched to background queue for AI scoring.');
        }

        if ($request->action === 'assign_telecaller') {
            if (!$request->filled('telecaller_id')) {
                return back()->with('error', 'Please select a telecaller to assign contacts.');
            }
            $telecaller = \App\Models\User::where('business_id', $businessId)
                ->where('role', 'telecaller')
                ->findOrFail($request->telecaller_id);
            $date = $request->input('assigned_date', now()->toDateString());
            $validIds = Contact::where('business_id', $businessId)->whereIn('id', $ids)->pluck('id');
            $assigned = 0;
            foreach ($validIds as $cId) {
                $row = \App\Models\ContactCallAssignment::firstOrCreate([
                    'business_id' => $businessId,
                    'contact_id' => $cId,
                    'telecaller_id' => $telecaller->id,
                    'assigned_date' => $date,
                ], [
                    'assigned_by' => Auth::id(),
                    'call_status' => 'pending',
                ]);
                if ($row->wasRecentlyCreated) {
                    $assigned++;
                }
            }
            return back()->with('success', "{$assigned} contact(s) assigned to {$telecaller->name} for {$date}.");
        }

        return back();
    }

    public function addNote(Request $request, $id)
    {
        $request->validate(['content' => 'required|string']);
        $businessId = Auth::user()->business_id;
        $contact = Contact::where('business_id', $businessId)->findOrFail($id);

        Note::create([
            'business_id' => $businessId,
            'contact_id' => $contact->id,
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        return back()->with('success', 'Note added successfully.');
    }

    public function addTask(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:low,medium,high',
        ]);

        $businessId = Auth::user()->business_id;
        $contact = Contact::where('business_id', $businessId)->findOrFail($id);

        Task::create([
            'business_id' => $businessId,
            'contact_id' => $contact->id,
            'assigned_to' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
            'priority' => $validated['priority'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Follow-up task created.');
    }
}
