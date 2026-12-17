<?php

namespace App\Http\Controllers\Telecaller;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactCallAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $businessId = $user->business_id;
        $selectedDate = $request->input('date', now()->toDateString());

        $query = ContactCallAssignment::where('business_id', $businessId)
            ->where('telecaller_id', $user->id)
            ->with('contact');

        if ($request->filled('date') && $request->date !== 'all') {
            $query->whereDate('assigned_date', $request->date);
        } elseif (!$request->has('date')) {
            $query->whereDate('assigned_date', $selectedDate);
        }

        if ($request->filled('call_status')) {
            $query->where('call_status', $request->call_status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('contact', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $assignments = $query->latest('assigned_date')->latest('id')->paginate(25)->withQueryString();

        // Stats for this telecaller
        $baseStats = ContactCallAssignment::where('business_id', $businessId)->where('telecaller_id', $user->id);
        $todayAssigned = (clone $baseStats)->whereDate('assigned_date', now()->toDateString())->count();
        $todayPending = (clone $baseStats)->whereDate('assigned_date', now()->toDateString())->where('call_status', 'pending')->count();
        $todayCompleted = (clone $baseStats)->whereDate('assigned_date', now()->toDateString())->where('call_status', '!=', 'pending')->count();
        $totalInterested = (clone $baseStats)->where('call_status', 'interested')->count();

        return view('telecaller.dashboard', compact(
            'assignments',
            'selectedDate',
            'todayAssigned',
            'todayPending',
            'todayCompleted',
            'totalInterested'
        ));
    }

    public function updateCall(Request $request, $id)
    {
        $user = Auth::user();
        $assignment = ContactCallAssignment::where('business_id', $user->business_id)
            ->where('telecaller_id', $user->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'call_status' => 'required|in:' . implode(',', array_keys(ContactCallAssignment::STATUSES)),
            'remark' => 'nullable|string|max:2000',
        ]);

        $assignment->update([
            'call_status' => $validated['call_status'],
            'remark' => $validated['remark'] ?? null,
            'called_at' => $validated['call_status'] === 'pending' ? null : now(),
        ]);

        ActivityLog::log(
            "Telecaller {$user->name} updated call status for {$assignment->contact->name} to '{$validated['call_status']}'",
            ContactCallAssignment::class,
            $assignment->id
        );

        return back()->with('success', "Call status and remark updated for {$assignment->contact->name}.");
    }
}
