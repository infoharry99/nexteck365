<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $businessId = Auth::user()->business_id;

        $query = Task::where('business_id', $businessId)->with(['contact', 'assignee']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $tasks = $query->orderBy('due_date')->paginate(20)->withQueryString();
        $contacts = Contact::where('business_id', $businessId)->orderBy('name')->get();

        return view('business.tasks.index', compact('tasks', 'contacts'));
    }

    public function store(Request $request)
    {
        $businessId = Auth::user()->business_id;

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'contact_id' => 'nullable|exists:contacts,id',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:low,medium,high',
        ]);

        $validated['business_id'] = $businessId;
        $validated['assigned_to'] = Auth::id();
        $validated['status'] = 'pending';

        Task::create($validated);

        return back()->with('success', 'Task added successfully.');
    }

    public function toggle($id)
    {
        $businessId = Auth::user()->business_id;
        $task = Task::where('business_id', $businessId)->findOrFail($id);

        $newStatus = $task->status === 'completed' ? 'pending' : 'completed';
        $task->update(['status' => $newStatus]);

        return back()->with('success', "Task marked as {$newStatus}.");
    }

    public function destroy($id)
    {
        $businessId = Auth::user()->business_id;
        $task = Task::where('business_id', $businessId)->findOrFail($id);
        $task->delete();

        return back()->with('success', 'Task deleted.');
    }
}
