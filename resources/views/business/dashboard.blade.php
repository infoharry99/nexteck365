@extends('layouts.business')

@section('title', 'Dashboard')

@section('content')
<!-- Metric Cards Row 1 -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">Total Contacts</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalContacts }}</h3>
                    <small class="text-muted">{{ $scoredContacts }} Scored by AI</small>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3">
                    <i class="bi bi-people-fill fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">Hot Qualified Leads</span>
                    <h3 class="fw-bold mb-0 text-danger">{{ $hotLeads }}</h3>
                    <small class="text-danger fw-semibold"><i class="bi bi-fire"></i> 80-100 Score Match</small>
                </div>
                <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-3">
                    <i class="bi bi-lightning-charge-fill fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">Active Campaigns</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $activeCampaigns }}</h3>
                    <small class="text-success"><i class="bi bi-send-check"></i> Outbound Active</small>
                </div>
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-3">
                    <i class="bi bi-rocket-takeoff-fill fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold">Interested Replies</span>
                    <h3 class="fw-bold mb-0 text-primary">{{ $interestedLeads }}</h3>
                    <small class="text-primary fw-semibold"><i class="bi bi-check2-all"></i> Conversion Pipeline</small>
                </div>
                <div class="bg-info bg-opacity-10 text-info p-3 rounded-3">
                    <i class="bi bi-chat-heart-fill fs-3"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- AI Lead Scoring Breakdown Sub-Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-danger">
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-danger">🔥 Hot Leads</span>
                <span class="fs-5 fw-bold">{{ $hotLeads }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-warning">
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-warning">⚡ Warm Leads</span>
                <span class="fs-5 fw-bold">{{ $warmLeads }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-info">
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-info">💡 Medium Leads</span>
                <span class="fs-5 fw-bold">{{ $mediumLeads }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-secondary">
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-secondary">⏳ Pending AI Scoring</span>
                <span class="fs-5 fw-bold">{{ $pendingScoring }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row: Lead Score Distribution & Industry Breakdown -->
<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart text-primary me-2"></i>AI Lead Score Distribution</h6>
                <a href="{{ route('business.scoring.index') }}" class="btn btn-outline-primary btn-sm py-0 px-2" style="font-size: 0.75rem;">Explore All</a>
            </div>
            <div style="height: 240px; position: relative;">
                <canvas id="scoreDistChart"></canvas>
            </div>
            <div class="row g-2 mt-2 text-center text-secondary small">
                <div class="col-3"><span class="badge badge-hot w-100">Hot ({{ $hotLeads }})</span></div>
                <div class="col-3"><span class="badge badge-warm w-100">Warm ({{ $warmLeads }})</span></div>
                <div class="col-3"><span class="badge badge-medium w-100">Med ({{ $mediumLeads }})</span></div>
                <div class="col-3"><span class="badge badge-low w-100">Low ({{ $lowLeads }})</span></div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart text-primary me-2"></i>Top Target Industries</h6>
                <span class="badge bg-light text-secondary border">Contacts Breakdown</span>
            </div>
            <div style="height: 240px; position: relative;">
                <canvas id="industryBarChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Row: Recent Qualified Hot Leads & Upcoming Automation -->
<div class="row g-4">
    <!-- Hot Leads -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-fire text-danger me-2"></i>Top AI-Scored Qualified Leads</h6>
                <a href="{{ route('business.contacts.index', ['lead_category' => 'Hot']) }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Prospect & Company</th>
                            <th>Industry</th>
                            <th>AI Score</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentHotLeads as $lead)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $lead->name }}</div>
                                    <small class="text-secondary">{{ $lead->company_name }} &bull; {{ $lead->job_title }}</small>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $lead->industry ?? 'N/A' }}</span></td>
                                <td>
                                    <span class="badge badge-hot fw-bold px-2 py-1">
                                        {{ $lead->latestLeadScore->score ?? 0 }}/100 🔥
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('business.contacts.show', $lead->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No hot leads scored yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Scheduled Automation & Tasks -->
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Upcoming Sequence Touches</h6>
                <span class="badge bg-primary-subtle text-primary">{{ count($upcomingSends) }} Queued</span>
            </div>
            <div class="list-group list-group-flush">
                @forelse($upcomingSends as $touch)
                    <div class="list-group-item py-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-semibold text-dark">{{ $touch->contact->name ?? 'Contact' }}</div>
                                <small class="text-secondary">{{ $touch->campaign->name ?? 'Campaign' }} &bull; Step {{ $touch->current_step + 1 }}</small>
                            </div>
                            <span class="badge bg-info-subtle text-info small">
                                <i class="bi bi-calendar-event me-1"></i>{{ $touch->next_send_at?->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="list-group-item text-center py-4 text-muted">No touches queued currently.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Lead Score Doughnut Chart
    const distCtx = document.getElementById('scoreDistChart').getContext('2d');
    new Chart(distCtx, {
        type: 'doughnut',
        data: {
            labels: ['Hot (80-100)', 'Warm (60-79)', 'Medium (40-59)', 'Low (0-39)'],
            datasets: [{
                data: [{{ $hotLeads }}, {{ $warmLeads }}, {{ $mediumLeads }}, {{ $lowLeads }}],
                backgroundColor: ['#ef4444', '#f59e0b', '#0ea5e9', '#94a3b8'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
            },
            cutout: '70%'
        }
    });

    // Industry Bar Chart
    const indCtx = document.getElementById('industryBarChart').getContext('2d');
    const indLabels = {!! json_encode(array_keys($industryStats->toArray())) !!};
    const indData = {!! json_encode(array_values($industryStats->toArray())) !!};

    new Chart(indCtx, {
        type: 'bar',
        data: {
            labels: indLabels.length ? indLabels : ['Technology', 'Finance', 'Healthcare', 'Retail'],
            datasets: [{
                label: 'Contacts',
                data: indData.length ? indData : [4, 3, 2, 1],
                backgroundColor: '#4f46e5',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>
@endsection
