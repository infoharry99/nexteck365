@extends('layouts.business')

@section('title', 'Email Campaigns')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Email Campaigns</h4>
        <p class="text-secondary small mb-0">Automated 4-touch outreach sequences powered by AI qualification.</p>
    </div>
    <a href="{{ route('business.campaigns.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-rocket-takeoff me-1"></i> Create Campaign
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Campaign & Objective</th>
                    <th>Sending Account</th>
                    <th>Target Score</th>
                    <th>Enrolled</th>
                    <th>Sent</th>
                    <th>Replies</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($campaigns as $camp)
                    <tr>
                        <td>
                            <a href="{{ route('business.campaigns.show', $camp->id) }}" class="fw-bold text-dark text-decoration-none">
                                {{ $camp->name }}
                            </a>
                            <div class="text-secondary small">{{ Str::limit($camp->objective, 50) }}</div>
                        </td>
                        <td>
                            @if($camp->emailAccount)
                                <div class="small fw-semibold">{{ $camp->emailAccount->name }}</div>
                                <small class="text-muted">{{ $camp->emailAccount->sending_email }}</small>
                            @else
                                <span class="badge bg-warning-subtle text-warning">None Assigned</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $camp->min_lead_score }} - {{ $camp->max_lead_score }}</span>
                        </td>
                        <td><span class="badge bg-secondary-subtle text-secondary fs-6">{{ $camp->campaign_contacts_count }}</span></td>
                        <td><span class="badge bg-success-subtle text-success fs-6">{{ $camp->email_logs_count }}</span></td>
                        <td><span class="badge bg-info-subtle text-info fs-6">{{ $camp->email_replies_count }}</span></td>
                        <td>
                            <form action="{{ route('business.campaigns.status', $camp->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 115px;">
                                    <option value="draft" {{ $camp->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="active" {{ $camp->status === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="paused" {{ $camp->status === 'paused' ? 'selected' : '' }}>Paused</option>
                                    <option value="completed" {{ $camp->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </form>
                        </td>
                        <td class="text-end">
                            <div class="btn-group">
                                <a href="{{ route('business.campaigns.show', $camp->id) }}" class="btn btn-sm btn-outline-primary" title="View Campaign Stats">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('business.campaigns.sequence', $camp->id) }}" class="btn btn-sm btn-outline-secondary" title="Sequence Builder">
                                    <i class="bi bi-diagram-3"></i> Sequence
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-rocket-takeoff fs-1 d-block mb-2 text-secondary opacity-50"></i>
                            No email campaigns configured yet.
                            <div class="mt-2">
                                <a href="{{ route('business.campaigns.create') }}" class="btn btn-sm btn-primary">Create Your First Campaign</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($campaigns->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $campaigns->links() }}
        </div>
    @endif
</div>
@endsection
