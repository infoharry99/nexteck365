@extends('layouts.superadmin')

@section('title', $business->name . ' - Business Overview')
@section('page-title', 'Business Details: ' . $business->name)

@section('content')
<div class="row g-4">
    <!-- Left Column: Business Profile & Admins -->
    <div class="col-lg-4">
        <!-- Business Card -->
        <div class="card mb-4">
            <div class="card-body text-center p-4">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-inline-flex mb-3">
                    <i class="bi bi-buildings fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1">{{ $business->name }}</h5>
                <p class="text-secondary small mb-2">{{ $business->email }} &bull; {{ $business->phone ?? 'No phone' }}</p>

                <div class="mb-3">
                    @if($business->status === 'active')
                        <span class="badge bg-success px-3 py-2">Status: Active</span>
                    @elseif($business->status === 'inactive')
                        <span class="badge bg-secondary px-3 py-2">Status: Inactive</span>
                    @else
                        <span class="badge bg-danger px-3 py-2">Status: Suspended</span>
                    @endif
                </div>

                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('superadmin.businesses.edit', $business->id) }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil me-1"></i> Edit Business
                    </a>
                </div>
            </div>

            <div class="border-top p-3 bg-light">
                <div class="small mb-2"><strong>UUID:</strong> <code class="text-secondary">{{ $business->uuid }}</code></div>
                <div class="small mb-2"><strong>Website:</strong> <a href="{{ $business->website }}" target="_blank">{{ $business->website ?? 'N/A' }}</a></div>
                <div class="small mb-2"><strong>Industry:</strong> {{ $business->industry ?? 'N/A' }}</div>
                <div class="small"><strong>Address:</strong> {{ $business->address ?? 'Not specified' }}</div>
            </div>
        </div>

        <!-- Admins List Card -->
        <div class="card mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-people me-2"></i>Business Admins</h6>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createAdminModal">
                    <i class="bi bi-plus-lg"></i> Add
                </button>
            </div>
            <div class="list-group list-group-flush">
                @forelse($business->admins as $admin)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <div>
                            <div class="fw-semibold text-dark">{{ $admin->name }}</div>
                            <small class="text-muted">{{ $admin->email }}</small>
                        </div>
                        @if($admin->isBusinessViewer())
                            <span class="badge bg-info-subtle text-info border border-info-subtle">Read-Only Viewer</span>
                        @else
                            <span class="badge bg-light text-dark border">Admin</span>
                        @endif
                    </div>
                @empty
                    <div class="list-group-item text-center py-3 text-muted">No admin accounts found.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right Column: AI Scoring & Campaigns -->
    <div class="col-lg-8">
        <!-- AI Scoring Stats Row -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-md-3">
                <div class="card p-3 stat-card text-center border-start border-4 border-danger">
                    <span class="text-secondary small fw-semibold">Hot Leads (80-100)</span>
                    <h3 class="fw-bold text-danger my-1">{{ $hotLeads }}</h3>
                    <small class="text-muted">High Priority</small>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card p-3 stat-card text-center border-start border-4 border-warning">
                    <span class="text-secondary small fw-semibold">Warm Leads (60-79)</span>
                    <h3 class="fw-bold text-warning my-1">{{ $warmLeads }}</h3>
                    <small class="text-muted">High Alignment</small>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card p-3 stat-card text-center border-start border-4 border-info">
                    <span class="text-secondary small fw-semibold">Medium Leads</span>
                    <h3 class="fw-bold text-info my-1">{{ $mediumLeads }}</h3>
                    <small class="text-muted">Moderate Fit</small>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card p-3 stat-card text-center border-start border-4 border-secondary">
                    <span class="text-secondary small fw-semibold">Total Contacts</span>
                    <h3 class="fw-bold text-dark my-1">{{ $business->contacts_count }}</h3>
                    <small class="text-muted">{{ $business->lead_scores_count }} Scored</small>
                </div>
            </div>
        </div>

        <!-- AI ICP Profile Reference -->
        <div class="card mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-robot me-2"></i>AI Scoring Reference & ICP Profile</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-secondary small fw-bold text-uppercase">Description</label>
                    <p class="mb-0 text-dark">{{ $business->profile->description ?? 'No description specified.' }}</p>
                </div>
                <div class="mb-3">
                    <label class="text-secondary small fw-bold text-uppercase">Products & Services</label>
                    <p class="mb-0 text-dark">{{ $business->profile->products_services ?? 'None listed' }}</p>
                </div>
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="text-secondary small fw-bold text-uppercase">Target Audience</label>
                        <p class="mb-0 text-dark small">{{ $business->profile->target_audience ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-secondary small fw-bold text-uppercase">Ideal Customer Profile (ICP)</label>
                        <p class="mb-0 text-dark small">{{ $business->profile->ideal_customer_profile ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Campaigns Table -->
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-send-check me-2"></i>Outreach Campaigns</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Campaign Name</th>
                            <th>Min/Max Score</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($business->campaigns as $camp)
                            <tr>
                                <td class="fw-semibold text-dark">{{ $camp->name }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $camp->min_lead_score }} - {{ $camp->max_lead_score }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $camp->status === 'active' ? 'success' : 'secondary' }} text-capitalize">
                                        {{ $camp->status }}
                                    </span>
                                </td>
                                <td class="text-secondary small">{{ $camp->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No campaigns launched yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add New Business Admin -->
<div class="modal fade" id="createAdminModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('superadmin.businesses.admins.create', $business->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-plus-fill me-2 text-primary"></i>Add Business Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Admin Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="admin@{{ parse_url($business->website ?? 'domain.com', PHP_URL_HOST) ?? 'domain.com' }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Phone Number</label>
                    <input type="text" name="phone" class="form-control" placeholder="+1 (555) 000-0000">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Role / Access Level <span class="text-danger">*</span></label>
                    <select name="role" class="form-select" required>
                        <option value="business_admin">Business Admin (Full Access)</option>
                        <option value="business_viewer">Business Viewer (Read-Only / View Only)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Min 8 characters" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Create Admin Account</button>
            </div>
        </form>
    </div>
</div>
@endsection
