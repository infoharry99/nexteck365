<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Contact;
use App\Models\ContactCallAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TelecallerController extends Controller
{
    public function index(Request $request)
    {
        $businessId = Auth::user()->business_id;
        $selectedDate = $request->input('date', now()->toDateString());
        $telecallerFilter = $request->input('telecaller_id');
        $statusFilter = $request->input('call_status');

        $telecallers = User::where('business_id', $businessId)
            ->where('role', 'telecaller')
            ->withCount([
                'callAssignments as total_assigned_count',
                'callAssignments as completed_calls_count' => fn($q) => $q->where('call_status', '!=', 'pending'),
                'callAssignments as pending_calls_count' => fn($q) => $q->where('call_status', 'pending'),
                'callAssignments as interested_calls_count' => fn($q) => $q->where('call_status', 'interested'),
                'callAssignments as today_assigned_count' => fn($q) => $q->whereDate('assigned_date', $selectedDate),
                'callAssignments as today_completed_count' => fn($q) => $q->whereDate('assigned_date', $selectedDate)->where('call_status', '!=', 'pending'),
            ])
            ->latest()
            ->get();

        $assignmentsQuery = ContactCallAssignment::where('business_id', $businessId)
            ->with(['contact', 'telecaller', 'assignedBy']);

        if ($request->filled('date') && $request->date !== 'all') {
            $assignmentsQuery->whereDate('assigned_date', $request->date);
        } elseif (!$request->has('date')) {
            $assignmentsQuery->whereDate('assigned_date', $selectedDate);
        }

        if ($telecallerFilter) {
            $assignmentsQuery->where('telecaller_id', $telecallerFilter);
        }

        if ($statusFilter) {
            $assignmentsQuery->where('call_status', $statusFilter);
        }

        $assignments = $assignmentsQuery->latest('assigned_date')->latest('id')->paginate(25)->withQueryString();

        // Contacts available for daily assignment (only loaded for Business Admin)
        $contacts = Auth::user()->isBusinessAdmin()
            ? Contact::where('business_id', $businessId)->orderBy('name')->get(['id', 'name', 'company_name', 'phone', 'industry'])
            : collect();

        return view('business.telecallers.index', compact(
            'telecallers',
            'assignments',
            'contacts',
            'selectedDate',
            'telecallerFilter',
            'statusFilter'
        ));
    }

    public function store(Request $request)
    {
        $businessId = Auth::user()->business_id;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|max:255',
            'phone' => 'nullable|string|max:50',
            'password' => 'required|string|min:6',
        ]);

        $telecaller = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => 'telecaller',
            'business_id' => $businessId,
            'status' => 'active',
            'first_login_completed' => true,
            'password' => Hash::make($validated['password']),
        ]);

        ActivityLog::log("Created Telecaller account: {$telecaller->name} ({$telecaller->email})", User::class, $telecaller->id);

        return back()->with('success', "Telecaller '{$telecaller->name}' created successfully.");
    }

    public function toggleStatus($id)
    {
        $businessId = Auth::user()->business_id;
        $telecaller = User::where('business_id', $businessId)->where('role', 'telecaller')->findOrFail($id);

        $telecaller->status = $telecaller->status === 'active' ? 'inactive' : 'active';
        $telecaller->save();

        ActivityLog::log("Updated Telecaller {$telecaller->name} status to {$telecaller->status}", User::class, $telecaller->id);

        return back()->with('success', "Telecaller '{$telecaller->name}' is now {$telecaller->status}.");
    }

    public function assignContacts(Request $request)
    {
        $businessId = Auth::user()->business_id;

        $validated = $request->validate([
            'telecaller_id' => 'required|exists:users,id',
            'assigned_date' => 'required|date',
            'contact_ids' => 'required|array|min:1',
            'contact_ids.*' => 'exists:contacts,id',
        ]);

        $telecaller = User::where('business_id', $businessId)
            ->where('role', 'telecaller')
            ->findOrFail($validated['telecaller_id']);

        $validContactIds = Contact::where('business_id', $businessId)
            ->whereIn('id', $validated['contact_ids'])
            ->pluck('id');

        $assignedCount = 0;
        foreach ($validContactIds as $contactId) {
            $assignment = ContactCallAssignment::firstOrCreate([
                'business_id' => $businessId,
                'contact_id' => $contactId,
                'telecaller_id' => $telecaller->id,
                'assigned_date' => $validated['assigned_date'],
            ], [
                'assigned_by' => Auth::id(),
                'call_status' => 'pending',
            ]);

            if ($assignment->wasRecentlyCreated) {
                $assignedCount++;
            }
        }

        ActivityLog::log("Assigned {$assignedCount} contact(s) to telecaller {$telecaller->name} for {$validated['assigned_date']}", User::class, $telecaller->id);

        return back()->with('success', "{$assignedCount} contact(s) assigned to {$telecaller->name} for {$validated['assigned_date']}.");
    }
}
