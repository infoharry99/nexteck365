@extends('layouts.business')

@section('title', 'Tasks & Follow-ups')

@section('content')
<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-check2-square text-primary me-2"></i>Tasks & Follow-ups</h4>
        <p class="text-secondary small mb-0">Track prospect follow-ups, outreach reminders, and sales activities.</p>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createTaskModal">
        <i class="bi bi-plus-lg me-1"></i> New Task
    </button>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('business.tasks.index') }}" class="row g-2">
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            <div class="col-md-4">
                <select name="priority" class="form-select form-select-sm">
                    <option value="">All Priorities</option>
                    <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High Priority</option>
                    <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium Priority</option>
                    <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low Priority</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('business.tasks.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Tasks Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="40">Status</th>
                    <th>Task Title & Description</th>
                    <th>Linked Contact</th>
                    <th>Due Date</th>
                    <th>Priority</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                    <tr class="{{ $task->status === 'completed' ? 'table-light' : '' }}">
                        <td>
                            <form action="{{ route('business.tasks.toggle', $task->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="checkbox" onchange="this.form.submit()" class="form-check-input" {{ $task->status === 'completed' ? 'checked' : '' }}>
                            </form>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark {{ $task->status === 'completed' ? 'text-decoration-line-through text-muted' : '' }}">
                                {{ $task->title }}
                            </div>
                            @if($task->description)
                                <small class="text-secondary">{{ $task->description }}</small>
                            @endif
                        </td>
                        <td>
                            @if($task->contact)
                                <a href="{{ route('business.contacts.show', $task->contact_id) }}" class="small fw-semibold text-primary text-decoration-none">
                                    {{ $task->contact->name }}
                                </a>
                                <div class="text-secondary small">{{ $task->contact->company_name ?? '' }}</div>
                            @else
                                <span class="text-muted small">General Task</span>
                            @endif
                        </td>
                        <td>
                            @if($task->due_date)
                                <span class="small {{ $task->due_date->isPast() && $task->status === 'pending' ? 'text-danger fw-bold' : 'text-secondary' }}">
                                    {{ $task->due_date->format('M d, Y') }}
                                </span>
                            @else
                                <span class="text-muted small">No date</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'secondary') }}-subtle text-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'secondary') }} text-capitalize">
                                {{ $task->priority }}
                            </span>
                        </td>
                        <td class="text-end">
                            <form action="{{ route('business.tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-check2-square fs-1 d-block mb-2 text-secondary opacity-50"></i>
                            No tasks found matching criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($tasks->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $tasks->links() }}
        </div>
    @endif
</div>

<!-- Modal: Create Task -->
<div class="modal fade" id="createTaskModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('business.tasks.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle text-primary me-2"></i>Create New Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Task Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Follow up on proposal email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Link to Contact (Optional)</label>
                    <select name="contact_id" class="form-select">
                        <option value="">-- General Task / No Contact --</option>
                        @foreach($contacts as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->company_name ?? $c->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Due Date</label>
                    <input type="date" name="due_date" class="form-control" value="{{ date('Y-m-d', strtotime('+1 day')) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Priority</label>
                    <select name="priority" class="form-select">
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                        <option value="low">Low</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Description / Notes</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Details..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Create Task</button>
            </div>
        </form>
    </div>
</div>
@endsection
