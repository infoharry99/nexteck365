@extends('layouts.business')

@section('title', 'Contacts Database')

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Contacts Database</h4>
        <p class="text-secondary small mb-0">Manage prospects, leads, and AI qualification scoring.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('business.imports.create') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Import CSV/Excel
        </a>
        <a href="{{ route('business.contacts.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus-fill me-1"></i> Add Contact
        </a>
    </div>
</div>

<!-- Filters Card -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('business.contacts.index') }}" class="row g-2">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search name, email, company..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="lead_category" class="form-select form-select-sm">
                    <option value="">All AI Categories</option>
                    <option value="Hot" {{ request('lead_category') === 'Hot' ? 'selected' : '' }}>🔥 Hot (80-100)</option>
                    <option value="Warm" {{ request('lead_category') === 'Warm' ? 'selected' : '' }}>⚡ Warm (60-79)</option>
                    <option value="Medium" {{ request('lead_category') === 'Medium' ? 'selected' : '' }}>💡 Medium (40-59)</option>
                    <option value="Low" {{ request('lead_category') === 'Low' ? 'selected' : '' }}>Low (0-39)</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="industry" class="form-select form-select-sm">
                    <option value="">All Industries</option>
                    @foreach($industries as $ind)
                        <option value="{{ $ind }}" {{ request('industry') === $ind ? 'selected' : '' }}>{{ $ind }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="country" class="form-select form-select-sm">
                    <option value="">All Countries</option>
                    @foreach($countries as $cnt)
                        <option value="{{ $cnt }}" {{ request('country') === $cnt ? 'selected' : '' }}>{{ $cnt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Status</option>
                    <option value="lead" {{ request('status') === 'lead' ? 'selected' : '' }}>Lead</option>
                    <option value="prospect" {{ request('status') === 'prospect' ? 'selected' : '' }}>Prospect</option>
                    <option value="customer" {{ request('status') === 'customer' ? 'selected' : '' }}>Customer</option>
                    <option value="unsubscribed" {{ request('status') === 'unsubscribed' ? 'selected' : '' }}>Opt-out</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('business.contacts.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
            </div>
        </form>
    </div>
</div>

<!-- Bulk Actions Toolbar -->
<form action="{{ route('business.contacts.bulk') }}" method="POST" id="bulkForm">
    @csrf
    <div class="card mb-3 p-2 bg-light border d-flex flex-row justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <span class="small fw-semibold text-secondary">Bulk Actions:</span>
            <select name="action" class="form-select form-select-sm d-inline-block w-auto" id="bulkActionSelect" onchange="toggleBulkActionOptions(this.value)">
                <option value="">Select Action</option>
                <option value="score_ai">🤖 Run AI Lead Scoring</option>
                <option value="update_status">Update Status</option>
                <option value="delete">Delete Contacts</option>
            </select>

            <select name="new_status" class="form-select form-select-sm d-none w-auto" id="newStatusSelect">
                <option value="lead">Lead</option>
                <option value="prospect">Prospect</option>
                <option value="customer">Customer</option>
                <option value="unsubscribed">Unsubscribed</option>
            </select>

            <button type="submit" class="btn btn-secondary btn-sm" onclick="return confirmBulkAction()">Apply</button>
        </div>
        <div class="text-secondary small">
            Showing {{ $contacts->firstItem() ?? 0 }} - {{ $contacts->lastItem() ?? 0 }} of {{ $contacts->total() }} contacts
        </div>
    </div>

    <!-- Contacts Table -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="40"><input type="checkbox" id="selectAll" class="form-check-input" onclick="toggleSelectAll(this)"></th>
                        <th>Contact Name & Title</th>
                        <th>Company & Website</th>
                        <th>Industry & Location</th>
                        <th>AI Lead Score</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $contact)
                        <tr>
                            <td>
                                <input type="checkbox" name="contact_ids[]" value="{{ $contact->id }}" class="form-check-input contact-checkbox">
                            </td>
                            <td>
                                <a href="{{ route('business.contacts.show', $contact->id) }}" class="fw-bold text-dark text-decoration-none">
                                    {{ $contact->name }}
                                </a>
                                <div class="text-secondary small">{{ $contact->email }}</div>
                                @if($contact->job_title)
                                    <small class="text-muted"><i class="bi bi-briefcase"></i> {{ $contact->job_title }}</small>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $contact->company_name ?? 'N/A' }}</div>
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
                                <span class="badge bg-{{ $contact->status === 'customer' ? 'success' : ($contact->status === 'prospect' ? 'primary' : ($contact->status === 'unsubscribed' ? 'danger' : 'secondary')) }} text-capitalize">
                                    {{ $contact->status }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <form action="{{ route('business.contacts.score', $contact->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Run AI Scoring">
                                            <i class="bi bi-magic"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('business.contacts.show', $contact->id) }}" class="btn btn-sm btn-outline-primary" title="View CRM Profile">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('business.contacts.edit', $contact->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                No contacts found in your database.
                                <div class="mt-2">
                                    <a href="{{ route('business.contacts.create') }}" class="btn btn-sm btn-primary">Add Your First Contact</a>
                                    <a href="{{ route('business.imports.create') }}" class="btn btn-sm btn-outline-primary">Import CSV</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($contacts->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $contacts->links() }}
            </div>
        @endif
    </div>
</form>

<script>
function toggleSelectAll(master) {
    const checkboxes = document.querySelectorAll('.contact-checkbox');
    checkboxes.forEach(cb => cb.checked = master.checked);
}

function toggleBulkActionOptions(action) {
    const statusSelect = document.getElementById('newStatusSelect');
    if (action === 'update_status') {
        statusSelect.classList.remove('d-none');
    } else {
        statusSelect.classList.add('d-none');
    }
}

function confirmBulkAction() {
    const checked = document.querySelectorAll('.contact-checkbox:checked').length;
    if (checked === 0) {
        alert('Please select at least one contact.');
        return false;
    }
    const action = document.getElementById('bulkActionSelect').value;
    if (!action) {
        alert('Please choose an action to execute.');
        return false;
    }
    if (action === 'delete') {
        return confirm('Are you sure you want to permanently delete ' + checked + ' contacts?');
    }
    return true;
}
</script>
@endsection
