@extends('layouts.superadmin')

@section('title', 'Platform Campaign Monitor')
@section('page-title', 'Global Campaign & Email Monitor')

@section('content')
<!-- Filter bar -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('superadmin.campaigns.index') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-secondary">Filter by Tenant Business</label>
                <select name="business_id" class="form-select">
                    <option value="">All Businesses</option>
                    @foreach($businesses as $b)
                        <option value="{{ $b->id }}" {{ request('business_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-secondary">Campaign Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="paused" {{ request('status') === 'paused' ? 'selected' : '' }}>Paused</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i> Filter</button>
                <a href="{{ route('superadmin.campaigns.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- All Tenant Campaigns -->
<div class="card mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-send-check text-primary me-2"></i>Active & Scheduled Tenant Campaigns</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Business</th>
                    <th>Campaign Name & Objective</th>
                    <th>Sender Account</th>
                    <th>Enrolled</th>
                    <th>Sent</th>
                    <th>Replies</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($campaigns as $camp)
                    <tr>
                        <td>
                            <a href="{{ route('superadmin.businesses.show', $camp->business_id) }}" class="fw-semibold text-dark text-decoration-none">
                                {{ $camp->business->name ?? 'Unknown' }}
                            </a>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $camp->name }}</div>
                            <small class="text-secondary">{{ Str::limit($camp->objective, 60) }}</small>
                        </td>
                        <td>
                            @if($camp->emailAccount)
                                <div class="small fw-semibold">{{ $camp->emailAccount->name }}</div>
                                <small class="text-muted">{{ $camp->emailAccount->sending_email }} ({{ strtoupper($camp->emailAccount->provider) }})</small>
                            @else
                                <span class="badge bg-warning-subtle text-warning">No Account</span>
                            @endif
                        </td>
                        <td><span class="badge bg-secondary-subtle text-secondary fs-6">{{ $camp->campaign_contacts_count }}</span></td>
                        <td><span class="badge bg-success-subtle text-success fs-6">{{ $camp->email_logs_count }}</span></td>
                        <td><span class="badge bg-info-subtle text-info fs-6">{{ $camp->email_replies_count }}</span></td>
                        <td>
                            <span class="badge bg-{{ $camp->status === 'active' ? 'success' : ($camp->status === 'paused' ? 'warning' : 'secondary') }} text-capitalize">
                                {{ $camp->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No campaigns found.</td>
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

<!-- Live Outbound Email Stream -->
<div class="card">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-activity text-primary me-2"></i>Recent Outbound Activity Stream</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Timestamp</th>
                    <th>Tenant</th>
                    <th>Recipient</th>
                    <th>Step</th>
                    <th>Subject</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentLogs as $log)
                    <tr>
                        <td class="text-secondary small">{{ $log->created_at->format('M d, H:i:s') }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $log->business->name ?? 'N/A' }}</span></td>
                        <td>
                            <div class="fw-semibold small">{{ $log->recipient_email }}</div>
                            <small class="text-muted">{{ $log->contact->name ?? '' }}</small>
                        </td>
                        <td><span class="badge bg-secondary">Touch #{{ $log->step_number }}</span></td>
                        <td class="small">{{ Str::limit($log->subject, 45) }}</td>
                        <td>
                            <span class="badge bg-{{ $log->status === 'sent' || $log->status === 'opened' || $log->status === 'replied' ? 'success' : 'secondary' }} text-capitalize">
                                {{ $log->status }}
                            </span>
                            @if($log->opened_at)
                                <i class="bi bi-eye text-primary ms-1" title="Opened: {{ $log->opened_at }}"></i>
                            @endif
                            @if($log->clicked_at)
                                <i class="bi bi-cursor-fill text-info ms-1" title="Clicked: {{ $log->clicked_at }}"></i>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No emails dispatched yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
