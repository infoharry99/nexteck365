@extends('layouts.telecaller')

@section('title', 'My Daily Calls')
@section('page_title', 'Daily Calling Queue & Remarks')

@section('content')
<!-- Summary Metrics -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="text-muted small fw-bold text-uppercase">Today's Assigned</div>
            <h3 class="fw-bold text-dark my-1">{{ $todayAssigned }}</h3>
            <small class="text-secondary">Scheduled for {{ now()->format('M d, Y') }}</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="text-muted small fw-bold text-uppercase">Pending Calls</div>
            <h3 class="fw-bold text-warning my-1">{{ $todayPending }}</h3>
            <small class="text-secondary">Yet to be called today</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="text-muted small fw-bold text-uppercase">Completed Today</div>
            <h3 class="fw-bold text-primary my-1">{{ $todayCompleted }}</h3>
            <small class="text-secondary">Status updated today</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="text-muted small fw-bold text-uppercase">Interested Leads</div>
            <h3 class="fw-bold text-success my-1">{{ $totalInterested }}</h3>
            <small class="text-secondary">Positive call outcomes</small>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card p-3 mb-4">
    <form action="{{ route('telecaller.dashboard') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-bold text-secondary mb-1">Search Contact</label>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Name, company, or phone..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold text-secondary mb-1">Assigned Date</label>
            <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') === 'all' ? '' : $selectedDate }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold text-secondary mb-1">Call Status</label>
            <select name="call_status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                @foreach(\App\Models\ContactCallAssignment::STATUSES as $key => $label)
                    <option value="{{ $key }}" {{ request('call_status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-navy-cta btn-sm px-3">Filter</button>
            <a href="{{ route('telecaller.dashboard', ['date' => 'all']) }}" class="btn btn-outline-secondary btn-sm">View All</a>
        </div>
    </form>
</div>

<!-- Assigned Contacts Table -->
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-list-check text-primary me-2"></i>Assigned Contacts List</h6>
        <span class="badge bg-light text-dark border">{{ $assignments->total() }} Records</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Contact & Company</th>
                    <th>Phone Number</th>
                    <th>Assigned Date</th>
                    <th>Call Status</th>
                    <th>Remark</th>
                    <th class="text-end pe-3">Update Call</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assignments as $assignment)
                    @php $contact = $assignment->contact; @endphp
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $contact->name ?? 'N/A' }}</div>
                            <div class="small text-secondary">{{ $contact->company_name ?? 'No Company' }}</div>
                            @if($contact && ($contact->city || $contact->country))
                                <small class="text-muted">{{ $contact->city }}{{ $contact->country ? ', ' . $contact->country : '' }}</small>
                            @endif
                        </td>
                        <td>
                            @if($contact && $contact->phone)
                                <a href="tel:{{ $contact->phone }}" class="fw-semibold text-primary text-decoration-none">
                                    <i class="bi bi-telephone-fill me-1"></i>{{ $contact->phone }}
                                </a>
                            @else
                                <span class="text-muted small">No phone</span>
                            @endif
                        </td>
                        <td>
                            <span class="small fw-semibold">{{ $assignment->assigned_date->format('M d, Y') }}</span>
                            @if($assignment->called_at)
                                <div class="text-muted" style="font-size: 0.72rem;">Called {{ $assignment->called_at->diffForHumans() }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge border {{ $assignment->statusBadgeClass() }}">
                                {{ $assignment->statusLabel() }}
                            </span>
                        </td>
                        <td style="max-width: 260px;">
                            <span class="small text-secondary">{{ $assignment->remark ?: '—' }}</span>
                        </td>
                        <td class="text-end pe-3">
                            <button type="button"
                                class="btn btn-sm btn-outline-primary fw-semibold"
                                data-bs-toggle="modal"
                                data-bs-target="#updateCallModal{{ $assignment->id }}">
                                <i class="bi bi-pencil-square me-1"></i> Update
                            </button>
                        </td>
                    </tr>

                    <!-- Modal for updating status & remark -->
                    <div class="modal fade" id="updateCallModal{{ $assignment->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <form action="{{ route('telecaller.assignments.update', $assignment->id) }}" method="POST" class="modal-content">
                                @csrf
                                @method('PATCH')
                                <div class="modal-header">
                                    <h6 class="modal-title fw-bold">
                                        Update Call: {{ $contact->name ?? 'Contact' }}
                                    </h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3 p-2 bg-light rounded border small">
                                        <div><strong>Company:</strong> {{ $contact->company_name ?? 'N/A' }}</div>
                                        <div><strong>Phone:</strong> {{ $contact->phone ?? 'Not provided' }}</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Call Status <span class="text-danger">*</span></label>
                                        <select name="call_status" class="form-select" required>
                                            @foreach(\App\Models\ContactCallAssignment::STATUSES as $key => $label)
                                                <option value="{{ $key }}" {{ $assignment->call_status === $key ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Call Remark / Notes</label>
                                        <textarea name="remark" class="form-control" rows="3" placeholder="Enter call summary, customer feedback, or callback time...">{{ $assignment->remark }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-navy-cta btn-sm px-4">Save Status & Remark</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-telephone-x fs-1 d-block mb-2"></i>
                            <h6 class="fw-bold">No calls assigned for this filter</h6>
                            <p class="small mb-0">Check back later or switch to "View All" to see other dates.</p>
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
@endsection
