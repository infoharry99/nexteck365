@extends('layouts.business')

@section('title', 'Contacts Database')
@section('page_title', 'Contacts & Leads Management')

@section('content')
<!-- Metric Summary Cards Row (Matching Screenshot) -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">TOTAL REGISTERED</div>
                    <div class="stat-value text-dark">{{ $totalCount ?? $contacts->total() }}</div>
                    <small class="text-muted">Registered B2B leads</small>
                </div>
                <div class="stat-icon-wrapper" style="background-color: rgba(15, 23, 42, 0.06); color: #0f172a;">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">HOT QUALIFIED</div>
                    <div class="stat-value text-danger">{{ $hotCount ?? 0 }}</div>
                    <small class="text-danger fw-semibold"><i class="bi bi-fire"></i> Score 80-100 Match</small>
                </div>
                <div class="stat-icon-wrapper" style="background-color: rgba(220, 38, 38, 0.08); color: #dc2626;">
                    <i class="bi bi-lightning-charge-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">WARM LEADS</div>
                    <div class="stat-value text-primary">{{ $warmCount ?? 0 }}</div>
                    <small class="text-muted">Score 60-79 Qualified</small>
                </div>
                <div class="stat-icon-wrapper" style="background-color: rgba(29, 78, 216, 0.08); color: #1d4ed8;">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">PENDING SCORING</div>
                    <div class="stat-value" style="color: #7c3aed;">{{ $pendingCount ?? 0 }}</div>
                    <small class="text-muted">Ready for AI Engine</small>
                </div>
                <div class="stat-icon-wrapper" style="background-color: rgba(124, 58, 237, 0.08); color: #7c3aed;">
                    <i class="bi bi-magic"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters Card (Exact look of Screenshot with labels above inputs) -->
<div class="card filter-card mb-4">
    <form method="GET" action="{{ route('business.contacts.index') }}" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label-filter">SEARCH CONTACT</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Name, email, company, title..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-2">
            <label class="form-label-filter">AI LEAD CATEGORY</label>
            <select name="lead_category" class="form-select form-select-sm">
                <option value="">All Categories</option>
                <option value="Hot" {{ request('lead_category') === 'Hot' ? 'selected' : '' }}>🔥 Hot (80-100)</option>
                <option value="Warm" {{ request('lead_category') === 'Warm' ? 'selected' : '' }}>⚡ Warm (60-79)</option>
                <option value="Medium" {{ request('lead_category') === 'Medium' ? 'selected' : '' }}>💡 Medium (40-59)</option>
                <option value="Low" {{ request('lead_category') === 'Low' ? 'selected' : '' }}>Low (0-39)</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label-filter">INDUSTRY</label>
            <select name="industry" class="form-select form-select-sm">
                <option value="">All Industries</option>
                @foreach($industries as $ind)
                    <option value="{{ $ind }}" {{ request('industry') === $ind ? 'selected' : '' }}>{{ $ind }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label-filter">COUNTRY</label>
            <select name="country" class="form-select form-select-sm">
                <option value="">All Countries</option>
                @foreach($countries as $cnt)
                    <option value="{{ $cnt }}" {{ request('country') === $cnt ? 'selected' : '' }}>{{ $cnt }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1">
            <label class="form-label-filter">STATUS</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All</option>
                <option value="lead" {{ request('status') === 'lead' ? 'selected' : '' }}>Lead</option>
                <option value="prospect" {{ request('status') === 'prospect' ? 'selected' : '' }}>Prospect</option>
                <option value="customer" {{ request('status') === 'customer' ? 'selected' : '' }}>Customer</option>
                <option value="unsubscribed" {{ request('status') === 'unsubscribed' ? 'selected' : '' }}>Opt-out</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1 fw-semibold">
                Apply Filters
            </button>
            @if(request()->hasAny(['search', 'lead_category', 'industry', 'country', 'status']))
                <a href="{{ route('business.contacts.index') }}" class="btn btn-light-outline btn-sm text-secondary" title="Reset">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Bulk Actions Toolbar & Table Card -->
<form action="{{ route('business.contacts.bulk') }}" method="POST" id="bulkForm">
    @csrf
    <div class="card mb-3 p-2 bg-light border d-flex flex-row justify-content-between align-items-center">
        @unless(Auth::user()->isBusinessViewer())
        <div class="d-flex align-items-center gap-2">
            <span class="small fw-semibold text-secondary">Bulk Actions:</span>
            <select name="action" class="form-select form-select-sm d-inline-block w-auto" id="bulkActionSelect" onchange="toggleBulkActionOptions(this.value)">
                <option value="">Select Action</option>
                <option value="assign_telecaller">📞 Assign to Telecaller</option>
                <option value="score_ai">🤖 Run AI Lead Scoring</option>
                <option value="update_status">Update Status</option>
                <option value="delete">Delete Contacts</option>
            </select>

            <select name="telecaller_id" class="form-select form-select-sm d-none w-auto" id="telecallerSelect">
                <option value="">Select Telecaller</option>
                @foreach($telecallers ?? [] as $tc)
                    <option value="{{ $tc->id }}">{{ $tc->name }}</option>
                @endforeach
            </select>

            <input type="date" name="assigned_date" class="form-control form-control-sm d-none w-auto" id="assignedDateInput" value="{{ now()->toDateString() }}">

            <select name="new_status" class="form-select form-select-sm d-none w-auto" id="newStatusSelect">
                <option value="lead">Lead</option>
                <option value="prospect">Prospect</option>
                <option value="customer">Customer</option>
                <option value="unsubscribed">Unsubscribed</option>
            </select>

            <button type="submit" class="btn btn-navy-cta btn-sm py-1 px-3" onclick="return confirmBulkAction()">Apply</button>
        </div>
        @else
        <div></div>
        @endunless
        <div class="text-secondary small">
            Showing {{ $contacts->firstItem() ?? 0 }} - {{ $contacts->lastItem() ?? 0 }} of {{ $contacts->total() }} contacts
        </div>
    </div>

    <!-- Contacts Table Card -->
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        @unless(Auth::user()->isBusinessViewer())
                        <th width="40"><input type="checkbox" id="selectAll" class="form-check-input" onclick="toggleSelectAll(this)"></th>
                        @endunless
                        <th>Contact Name & Title</th>
                        <th>Company & Website</th>
                        <th>Industry & Location</th>
                        <th>AI Lead Score</th>
                        <th>Call Status</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $contact)
                        <tr>
                            @unless(Auth::user()->isBusinessViewer())
                            <td>
                                <input type="checkbox" name="contact_ids[]" value="{{ $contact->id }}" class="form-check-input contact-checkbox">
                            </td>
                            @endunless
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-initial" style="background-color: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe;">
                                        {{ strtoupper(substr($contact->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('business.contacts.show', $contact->id) }}" class="fw-bold text-dark text-decoration-none">
                                            {{ $contact->name }}
                                        </a>
                                        @unless(Auth::user()->isBusinessViewer())
                                        <div class="text-secondary small">{{ $contact->email }}</div>
                                        @endunless
                                        @if($contact->job_title)
                                            <small class="text-muted"><i class="bi bi-briefcase"></i> {{ $contact->job_title }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $contact->company_name ?? 'N/A' }}</div>
                                @if($contact->website)
                                    <a href="{{ $contact->website }}" target="_blank" class="small text-muted text-decoration-none">
                                        <i class="bi bi-globe"></i> {{ parse_url($contact->website, PHP_URL_HOST) ?? $contact->website }}
                                    </a>
                                @endif
                            </td>
                            <td>
                                <div><span class="badge bg-light text-dark border">{{ $contact->industry ?? 'N/A' }}</span></div>
                                <small class="text-secondary">{{ $contact->city }}{{ $contact->country ? ', ' . $contact->country : '' }}</small>
                            </td>
                            <td>
                                @if($contact->latestLeadScore)
                                    @php $score = $contact->latestLeadScore; @endphp
                                    <div class="d-flex align-items-center gap-2">
                                        @if($score->category === 'Hot')
                                            <span class="badge badge-hot fw-bold px-2 py-1">🔥 {{ $score->score }}/100</span>
                                        @elseif($score->category === 'Warm')
                                            <span class="badge badge-warm fw-bold px-2 py-1">⚡ {{ $score->score }}/100</span>
                                        @elseif($score->category === 'Medium')
                                            <span class="badge badge-medium fw-bold px-2 py-1">💡 {{ $score->score }}/100</span>
                                        @else
                                            <span class="badge badge-low fw-bold px-2 py-1">{{ $score->score }}/100</span>
                                        @endif
                                        <small class="text-muted">{{ $score->category }}</small>
                                    </div>
                                @else
                                    <span class="badge bg-light text-muted border">Unscored</span>
                                @endif
                            </td>
                            <td>
                                @if($contact->latestCallAssignment)
                                    @php $call = $contact->latestCallAssignment; @endphp
                                    <span class="badge border {{ $call->statusBadgeClass() }}">{{ $call->statusLabel() }}</span>
                                    <div class="text-muted" style="font-size: 0.72rem;">
                                        {{ $call->telecaller->name ?? 'Telecaller' }}
                                        @if($call->remark)
                                            &bull; {{ Str::limit($call->remark, 30) }}
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted small">Not assigned</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-pill-soft bg-{{ $contact->status === 'customer' ? 'success' : ($contact->status === 'prospect' ? 'primary' : ($contact->status === 'unsubscribed' ? 'danger' : 'secondary')) }}-subtle text-{{ $contact->status === 'customer' ? 'success' : ($contact->status === 'prospect' ? 'primary' : ($contact->status === 'unsubscribed' ? 'danger' : 'secondary')) }} text-capitalize border">
                                    {{ $contact->status }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <div class="btn-group btn-group-sm">
                                    @unless(Auth::user()->isBusinessViewer())
                                    <form action="{{ route('business.contacts.score', $contact->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-light-outline" title="Run AI Scoring">
                                            <i class="bi bi-magic text-warning"></i>
                                        </button>
                                    </form>
                                    @endunless
                                    <a href="{{ route('business.contacts.show', $contact->id) }}" class="btn btn-light-outline" title="View CRM Profile">
                                        <i class="bi bi-eye text-primary"></i>
                                    </a>
                                    @unless(Auth::user()->isBusinessViewer())
                                    <a href="{{ route('business.contacts.edit', $contact->id) }}" class="btn btn-light-outline" title="Edit">
                                        <i class="bi bi-pencil text-secondary"></i>
                                    </a>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-1 d-block mb-2 text-secondary"></i>
                                <h6 class="fw-bold">No contacts found</h6>
                                <p class="small mb-3">Add contacts manually or import your lead lists via CSV or Excel.</p>
                                <a href="{{ route('business.contacts.create') }}" class="btn btn-primary btn-sm">Add Contact</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($contacts->hasPages())
            <div class="p-3 border-top">
                {{ $contacts->links() }}
            </div>
        @endif
    </div>
</form>

<script>
function toggleSelectAll(master) {
    document.querySelectorAll('.contact-checkbox').forEach(cb => cb.checked = master.checked);
}

function toggleBulkActionOptions(action) {
    const statusSelect = document.getElementById('newStatusSelect');
    const telecallerSelect = document.getElementById('telecallerSelect');
    const assignedDateInput = document.getElementById('assignedDateInput');

    statusSelect.classList.toggle('d-none', action !== 'update_status');
    telecallerSelect.classList.toggle('d-none', action !== 'assign_telecaller');
    assignedDateInput.classList.toggle('d-none', action !== 'assign_telecaller');
}

function confirmBulkAction() {
    const selected = document.querySelectorAll('.contact-checkbox:checked').length;
    if (selected === 0) {
        alert('Please select at least one contact to perform bulk actions.');
        return false;
    }
    const action = document.getElementById('bulkActionSelect').value;
    if (!action) {
        alert('Please choose an action to perform.');
        return false;
    }
    if (action === 'delete') {
        return confirm(`Are you sure you want to delete ${selected} selected contacts?`);
    }
    return true;
}
</script>
@endsection
