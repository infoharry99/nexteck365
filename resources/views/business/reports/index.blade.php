@extends('layouts.business')

@section('title', 'Campaign Reports & Analytics')

@section('content')
<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-bar-chart-line-fill text-primary me-2"></i>Campaign Analytics & Performance</h4>
        <p class="text-secondary small mb-0">Delivery metrics, open tracking, click-through rates, and reply conversion statistics.</p>
    </div>
</div>

<!-- Primary Funnel Metrics Row -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-2">
        <div class="card p-3 stat-card text-center border-start border-4 border-secondary">
            <span class="text-secondary small fw-semibold">Enrolled</span>
            <h3 class="fw-bold my-1 text-dark">{{ $totalEnrolled }}</h3>
            <small class="text-muted">In Sequences</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-2">
        <div class="card p-3 stat-card text-center border-start border-4 border-primary">
            <span class="text-secondary small fw-semibold">Emails Sent</span>
            <h3 class="fw-bold my-1 text-primary">{{ $emailsSent }}</h3>
            <small class="text-success">{{ $deliveryRate }}% Delivered</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-2">
        <div class="card p-3 stat-card text-center border-start border-4 border-info">
            <span class="text-secondary small fw-semibold">Opens</span>
            <h3 class="fw-bold my-1 text-info">{{ $opened }}</h3>
            <small class="text-info fw-semibold">{{ $openRate }}% Open Rate</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-2">
        <div class="card p-3 stat-card text-center border-start border-4 border-dark">
            <span class="text-secondary small fw-semibold">Clicks</span>
            <h3 class="fw-bold my-1 text-dark">{{ $clicked }}</h3>
            <small class="text-muted">{{ $clickRate }}% Click Rate</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-2">
        <div class="card p-3 stat-card text-center border-start border-4 border-warning">
            <span class="text-secondary small fw-semibold">Total Replies</span>
            <h3 class="fw-bold my-1 text-warning">{{ $replies }}</h3>
            <small class="text-warning fw-semibold">{{ $replyRate }}% Reply Rate</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-2">
        <div class="card p-3 stat-card text-center border-start border-4 border-danger">
            <span class="text-secondary small fw-semibold">🔥 Positive Intent</span>
            <h3 class="fw-bold my-1 text-danger">{{ $interestedReplies }}</h3>
            <small class="text-danger fw-semibold">{{ $positiveRate }}% Conversion</small>
        </div>
    </div>
</div>

<!-- Step-by-Step Performance Chart -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart text-primary me-2"></i>Performance by Sequence Touchpoint</h6>
                <span class="badge bg-light text-secondary border">Sent vs Opens vs Clicks</span>
            </div>
            <div style="height: 250px; position: relative;">
                <canvas id="stepChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100 p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-shield-check text-success me-2"></i>Deliverability & Health</h6>
            <div class="list-group list-group-flush small">
                <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                    <span class="text-secondary">Delivery Success Rate:</span>
                    <span class="fw-bold text-success">{{ $deliveryRate }}%</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                    <span class="text-secondary">Open Rate (Pixel Tracked):</span>
                    <span class="fw-bold text-info">{{ $openRate }}%</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                    <span class="text-secondary">Inbound Reply Rate:</span>
                    <span class="fw-bold text-warning">{{ $replyRate }}%</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                    <span class="text-secondary">Positive Intent Rate:</span>
                    <span class="fw-bold text-danger">{{ $positiveRate }}%</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                    <span class="text-secondary">Opt-outs / Unsubscribes:</span>
                    <span class="fw-bold text-secondary">{{ $unsubscribed }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Campaign-Wise Breakdown Table -->
<div class="card mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-table text-primary me-2"></i>Campaign-Wise Analytics</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Campaign</th>
                    <th>Enrolled</th>
                    <th>Emails Sent</th>
                    <th>Replies</th>
                    <th>Status</th>
                    <th class="text-end">Manage</th>
                </tr>
            </thead>
            <tbody>
                @forelse($campaigns as $camp)
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $camp->name }}</div>
                            <small class="text-muted">{{ $camp->objective }}</small>
                        </td>
                        <td><span class="badge bg-secondary-subtle text-secondary fs-6">{{ $camp->campaign_contacts_count }}</span></td>
                        <td><span class="badge bg-success-subtle text-success fs-6">{{ $camp->email_logs_count }}</span></td>
                        <td><span class="badge bg-info-subtle text-info fs-6">{{ $camp->email_replies_count }}</span></td>
                        <td>
                            <span class="badge bg-{{ $camp->status === 'active' ? 'success' : 'secondary' }} text-capitalize">
                                {{ $camp->status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('business.campaigns.show', $camp->id) }}" class="btn btn-sm btn-outline-primary">
                                Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No campaigns created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const stepCtx = document.getElementById('stepChart').getContext('2d');
    new Chart(stepCtx, {
        type: 'bar',
        data: {
            labels: ['Step 1: Intro', 'Step 2: Follow-up', 'Step 3: Value Prop', 'Step 4: Final'],
            datasets: [
                {
                    label: 'Emails Sent',
                    data: [{{ $emailsSent }}, {{ max(0, $emailsSent - 1) }}, 0, 0],
                    backgroundColor: '#4f46e5',
                    borderRadius: 4
                },
                {
                    label: 'Opened',
                    data: [{{ $opened }}, {{ max(0, $opened - 1) }}, 0, 0],
                    backgroundColor: '#06b6d4',
                    borderRadius: 4
                },
                {
                    label: 'Clicked',
                    data: [{{ $clicked }}, 0, 0, 0],
                    backgroundColor: '#10b981',
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>
@endsection
