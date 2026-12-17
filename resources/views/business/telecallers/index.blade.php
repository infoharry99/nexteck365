@extends('layouts.business')

@section('title', 'Telecallers & Daily Calls')
@section('page_title', 'Telecallers & Daily Call Tracking')

@section('content')
<!-- Top Action Header -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <p class="text-secondary small mb-0">Manage telecaller accounts, assign daily calling lists, and monitor call statuses & remarks.</p>
    </div>
    @unless(Auth::user()->isBusinessViewer())
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-light-outline btn-sm px-3" data-bs-toggle="modal" data-bs-target="#addTelecallerModal">
            <i class="bi bi-person-plus-fill me-1"></i> Add Telecaller
        </button>
        <button type="button" class="btn btn-navy-cta btn-sm px-3" data-bs-toggle="modal" data-bs-target="#assignContactsModal">
            <i class="bi bi-telephone-plus-fill me-1"></i> Assign Contacts (Daily)
        </button>
    </div>
    @endunless
</div>

<!-- Telecaller Performance Summary -->
<div class="card mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-headset text-primary me-2"></i>Telecaller Team & Call Counts</h6>
        <span class="badge bg-light text-dark border">{{ $telecallers->count() }} Telecallers</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Telecaller Name</th>
                    <th>Email</th>
                    <th>Today Assigned ({{ \Carbon\Carbon::parse($selectedDate)->format('M d') }})</th>
                    <th>Today Calls Done</th>
                    <th>Total Assigned</th>
                    <th>Total Calls Done</th>
                    <th>Interested</th>
                    <th>Status</th>
                    @unless(Auth::user()->isBusinessViewer())
                    <th class="text-end pe-3">Action</th>
                    @endunless
                </tr>
            </thead>
            <tbody>
                @forelse($telecallers as $tc)
                    <tr>
                        <td class="fw-bold text-dark">{{ $tc->name }}</td>
                        <td class="small text-secondary">{{ $tc->email }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $tc->today_assigned_count }}</span></td>
                        <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $tc->today_completed_count }}</span></td>
                        <td class="fw-semibold">{{ $tc->total_assigned_count }}</td>
                        <td class="fw-semibold text-primary">{{ $tc->completed_calls_count }}</td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle">{{ $tc->interested_calls_count }}</span></td>
                        <td>
                            <span class="badge bg-{{ $tc->status === 'active' ? 'success' : 'secondary' }}-subtle text-{{ $tc->status === 'active' ? 'success' : 'secondary' }} text-capitalize border">
                                {{ $tc->status }}
                            </span>
                        </td>
                        @unless(Auth::user()->isBusinessViewer())
                        <td class="text-end pe-3">
                            <form action="{{ route('business.telecallers.toggle', $tc->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-light-outline">
                                    {{ $tc->status === 'active' ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                        </td>
                        @endunless
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            No telecallers created yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Filters for Call Log -->
<div class="card p-3 mb-4">
    <form action="{{ route('business.telecallers.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-bold text-secondary mb-1">Date</label>
            <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') === 'all' ? '' : $selectedDate }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold text-secondary mb-1">Telecaller</label>
            <select name="telecaller_id" class="form-select form-select-sm">
                <option value="">All Telecallers</option>
                @foreach($telecallers as $tc)
                    <option value="{{ $tc->id }}" {{ (string)$telecallerFilter === (string)$tc->id ? 'selected' : '' }}>{{ $tc->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold text-secondary mb-1">Call Status</label>
            <select name="call_status" class="form-select form-select-sm">
                <option value="">All Call Statuses</option>
                @foreach(\App\Models\ContactCallAssignment::STATUSES as $key => $label)
                    <option value="{{ $key }}" {{ $statusFilter === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-navy-cta btn-sm px-3">Filter</button>
            <a href="{{ route('business.telecallers.index', ['date' => 'all']) }}" class="btn btn-light-outline btn-sm">View All Dates</a>
        </div>
    </form>
</div>

<!-- Daily Call Assignments & Remarks Table -->
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-telephone-inbound text-primary me-2"></i>Contact Call Status & Remarks</h6>
        <span class="badge bg-light text-dark border">{{ $assignments->total() }} Records</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Contact</th>
                    <th>Telecaller</th>
                    <th>Assigned Date</th>
                    <th>Call Status</th>
                    <th>Remark</th>
                    <th>Updated At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assignments as $assignment)
                    <tr>
                        <td>
                            @if($assignment->contact)
                                <a href="{{ route('business.contacts.show', $assignment->contact->id) }}" class="fw-bold text-dark text-decoration-none">
                                    {{ $assignment->contact->name }}
                                </a>
                                <div class="small text-secondary">{{ $assignment->contact->company_name ?? 'N/A' }}</div>
                            @else
                                <span class="text-muted">Deleted Contact</span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-semibold text-dark">{{ $assignment->telecaller->name ?? 'N/A' }}</span>
                        </td>
                        <td class="small">{{ $assignment->assigned_date->format('M d, Y') }}</td>
                        <td>
                            <span class="badge border {{ $assignment->statusBadgeClass() }}">
                                {{ $assignment->statusLabel() }}
                            </span>
                        </td>
                        <td style="max-width: 300px;">
                            <span class="small text-secondary">{{ $assignment->remark ?: '—' }}</span>
                        </td>
                        <td class="small text-muted">
                            {{ $assignment->called_at ? $assignment->called_at->format('M d, H:i') : 'Not called yet' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            No call assignments found for the selected filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($assignments->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $assignments->links() }}
        </div>
    @endif
</div>

@unless(Auth::user()->isBusinessViewer())
<!-- Modal: Add Telecaller -->
<div class="modal fade" id="addTelecallerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('business.telecallers.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h6 class="modal-title fw-bold"><i class="bi bi-person-plus-fill text-primary me-2"></i>Create Telecaller Account</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Rahul Sharma" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="telecaller@company.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Phone Number</label>
                    <input type="text" name="phone" class="form-control" placeholder="+91 98765 43210">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-navy-cta btn-sm px-4">Create Telecaller</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Assign Daily Contacts -->
<div class="modal fade" id="assignContactsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('business.telecallers.assign') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h6 class="modal-title fw-bold"><i class="bi bi-telephone-plus-fill text-primary me-2"></i>Assign Contacts to Telecaller (Daily Basis)</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Select Telecaller <span class="text-danger">*</span></label>
                        <select name="telecaller_id" class="form-select" required>
                            <option value="">-- Choose Telecaller --</option>
                            @foreach($telecallers->where('status', 'active') as $tc)
                                <option value="{{ $tc->id }}">{{ $tc->name }} ({{ $tc->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Assigned Date <span class="text-danger">*</span></label>
                        <input type="date" name="assigned_date" class="form-control" value="{{ now()->toDateString() }}" required>
                    </div>
                </div>
                <div class="mb-2 d-flex justify-content-between align-items-center">
                    <label class="form-label small fw-bold mb-0">Select Contacts to Assign <span class="text-danger">*</span></label>
                    <small class="text-muted">Tip: You can also bulk-assign from Contacts Database</small>
                </div>
                <div class="border rounded p-2" style="max-height: 280px; overflow-y: auto;">
                    @forelse($contacts as $c)
                        <label class="d-flex align-items-center gap-2 p-2 border-bottom small mb-0" style="cursor: pointer;">
                            <input type="checkbox" name="contact_ids[]" value="{{ $c->id }}" class="form-check-input mt-0">
                            <span class="fw-bold text-dark">{{ $c->name }}</span>
                            <span class="text-secondary">{{ $c->company_name ?? 'No Company' }}</span>
                            @if($c->phone)
                                <span class="badge bg-light text-dark border ms-auto">{{ $c->phone }}</span>
                            @endif
                        </label>
                    @empty
                        <div class="text-center py-4 text-muted small">No contacts available to assign.</div>
                    @endforelse
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-navy-cta btn-sm px-4">Assign Selected Contacts</button>
            </div>
        </form>
    </div>
</div>
@endunless
@endsection
