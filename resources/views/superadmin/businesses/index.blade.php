@extends('layouts.superadmin')

@section('title', 'Registered Businesses')
@section('page-title', 'Registered Businesses')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('superadmin.businesses.index') }}" class="row g-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Search by name, email, industry..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i> Filter</button>
                <a href="{{ route('superadmin.businesses.index') }}" class="btn btn-outline-secondary">Reset</a>
                <a href="{{ route('superadmin.businesses.create') }}" class="btn btn-success ms-auto">
                    <i class="bi bi-plus-lg me-1"></i> Register Business
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Business Info</th>
                    <th>Industry / Category</th>
                    <th>Contacts</th>
                    <th>Campaigns</th>
                    <th>Status</th>
                    <th>Registered On</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($businesses as $biz)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-2">
                                    <i class="bi bi-building"></i>
                                </div>
                                <div>
                                    <a href="{{ route('superadmin.businesses.show', $biz->id) }}" class="fw-bold text-dark text-decoration-none">
                                        {{ $biz->name }}
                                    </a>
                                    <div class="text-secondary small">{{ $biz->email }}</div>
                                    @if($biz->website)
                                        <a href="{{ $biz->website }}" target="_blank" class="small text-muted text-decoration-none">
                                            <i class="bi bi-link-45deg"></i> {{ $biz->website }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $biz->industry ?? 'Not specified' }}</div>
                            <small class="text-muted">{{ $biz->business_type ?? '' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-secondary-subtle text-secondary fs-6">{{ $biz->contacts_count }}</span>
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-info fs-6">{{ $biz->campaigns_count }}</span>
                        </td>
                        <td>
                            <form action="{{ route('superadmin.businesses.status', $biz->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 120px;">
                                    <option value="active" {{ $biz->status === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ $biz->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="suspended" {{ $biz->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                                </select>
                            </form>
                        </td>
                        <td class="text-secondary small">
                            {{ $biz->created_at->format('M d, Y') }}
                        </td>
                        <td class="text-end">
                            <div class="btn-group">
                                <a href="{{ route('superadmin.businesses.show', $biz->id) }}" class="btn btn-sm btn-outline-primary" title="View Business Overview">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('superadmin.businesses.edit', $biz->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit Business">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $biz->id }}" title="Delete Business">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal{{ $biz->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Delete Business</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body text-start">
                                            <p>Are you sure you want to delete <strong>{{ $biz->name }}</strong>?</p>
                                            <p class="text-secondary small">This will soft-delete the business, its administrators, contacts, and outreach campaigns.</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                            <form action="{{ route('superadmin.businesses.destroy', $biz->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Confirm Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-buildings fs-1 d-block mb-2 text-secondary opacity-50"></i>
                            No registered businesses found matching your criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($businesses->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $businesses->links() }}
        </div>
    @endif
</div>
@endsection
