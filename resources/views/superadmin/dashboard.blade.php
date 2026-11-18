@extends('layouts.superadmin')

@section('title', 'Global Platform Dashboard')
@section('page-title', 'Global Platform Dashboard')

@section('content')
<!-- KPI Cards Row -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">Total Businesses</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalBusinesses }}</h3>
                    <small class="text-success"><i class="bi bi-check-circle-fill"></i> {{ $activeBusinesses }} Active</small>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3">
                    <i class="bi bi-buildings fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">Global Contacts</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalContacts }}</h3>
                    <small class="text-primary"><i class="bi bi-people"></i> Across all tenants</small>
                </div>
                <div class="bg-info bg-opacity-10 text-info p-3 rounded-3">
                    <i class="bi bi-person-lines-fill fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">AI Lead Scoring Operations</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalAiScoringRequests }}</h3>
                    <small class="text-success"><i class="bi bi-cpu"></i> OpenAI Pipeline</small>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3">
                    <i class="bi bi-magic fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">Outbound Emails Sent</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalEmailsSent }}</h3>
                    <small class="text-info"><i class="bi bi-reply"></i> {{ $totalReplies }} Replies</small>
                </div>
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-3">
                    <i class="bi bi-send-check-fill fs-3"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Secondary Row: OpenAI Usage & Recent Businesses -->
<div class="row g-4 mb-4">
    <!-- OpenAI Usage & Cost Estimation -->
    <div class="col-lg-4">
        <div class="card h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-robot text-primary me-2"></i>OpenAI API Usage</h6>
                <span class="badge bg-primary-subtle text-primary">Platform Wide</span>
            </div>
            <div class="p-3 bg-light rounded-3 mb-3">
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-secondary">Prompt Tokens:</span>
                    <span class="fw-bold">{{ number_format($totalPromptTokens) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-secondary">Completion Tokens:</span>
                    <span class="fw-bold">{{ number_format($totalCompletionTokens) }}</span>
                </div>
                <div class="d-flex justify-content-between small border-top pt-2">
                    <span class="text-secondary">Total Tokens Processed:</span>
                    <span class="fw-bold text-dark">{{ number_format($totalPromptTokens + $totalCompletionTokens) }}</span>
                </div>
            </div>
            <div class="p-3 border rounded-3 text-center">
                <span class="text-secondary small">Estimated Cumulative AI Cost</span>
                <h3 class="fw-bold text-primary mt-1 mb-0">${{ number_format($estimatedCost, 4) }}</h3>
                <small class="text-muted" style="font-size: 0.75rem;">Based on OpenAI gpt-4o-mini pricing tiers</small>
            </div>
            <div class="mt-3 text-center">
                <a href="{{ route('superadmin.settings.index') }}" class="btn btn-outline-primary btn-sm w-100">
                    <i class="bi bi-sliders me-1"></i> Configure OpenAI Key & Models
                </a>
            </div>
        </div>
    </div>

    <!-- Registered Businesses Overview -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-buildings text-primary me-2"></i>Registered Businesses</h6>
                <a href="{{ route('superadmin.businesses.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Register New Business
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Business Name</th>
                            <th>Industry</th>
                            <th>Contacts</th>
                            <th>Campaigns</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBusinesses as $biz)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $biz->name }}</div>
                                    <small class="text-muted">{{ $biz->email }}</small>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $biz->industry ?? 'N/A' }}</span></td>
                                <td><span class="badge bg-secondary-subtle text-secondary">{{ $biz->contacts_count }}</span></td>
                                <td><span class="badge bg-info-subtle text-info">{{ $biz->campaigns_count }}</span></td>
                                <td>
                                    @if($biz->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($biz->status === 'inactive')
                                        <span class="badge bg-secondary">Inactive</span>
                                    @else
                                        <span class="badge bg-danger">Suspended</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('superadmin.businesses.show', $biz->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Manage
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No businesses registered yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Recent Platform Activity Logs -->
<div class="card">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Recent Platform Audit Activity</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Timestamp</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentActivities as $log)
                    <tr>
                        <td class="text-secondary small">{{ $log->created_at->format('M d, Y H:i:s') }}</td>
                        <td>
                            <span class="fw-semibold">{{ $log->user->name ?? 'System' }}</span>
                            <small class="text-muted">({{ $log->user->email ?? 'Automated' }})</small>
                        </td>
                        <td>{{ $log->action }}</td>
                        <td class="text-muted small">{{ $log->ip_address ?? '127.0.0.1' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-3 text-muted">No activity records yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
