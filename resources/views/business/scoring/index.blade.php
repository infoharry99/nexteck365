@extends('layouts.business')

@section('title', 'AI Lead Scoring Engine')

@section('content')
<!-- Header & Action Row -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-robot text-primary me-2"></i>AI Lead Scoring Engine</h4>
        <p class="text-secondary small mb-0">OpenAI evaluates prospect compatibility against your business profile and ICP.</p>
    </div>
    <div class="d-flex gap-2">
        <form action="{{ route('business.scoring.pending') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-warning text-dark fw-semibold shadow-sm">
                <i class="bi bi-magic me-1"></i> Score All Pending Contacts ({{ $pendingCount }})
            </button>
        </form>
    </div>
</div>

<!-- Category Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-3">
        <div class="card p-3 stat-card border-start border-4 border-danger">
            <span class="text-secondary small fw-semibold">Hot Leads (80-100)</span>
            <h3 class="fw-bold text-danger my-1">{{ $hotCount }}</h3>
            <small class="text-muted">High Purchase Intent & Fit</small>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card p-3 stat-card border-start border-4 border-warning">
            <span class="text-secondary small fw-semibold">Warm Leads (60-79)</span>
            <h3 class="fw-bold text-warning my-1">{{ $warmCount }}</h3>
            <small class="text-muted">Good Compatibility</small>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card p-3 stat-card border-start border-4 border-info">
            <span class="text-secondary small fw-semibold">Medium Leads (40-59)</span>
            <h3 class="fw-bold text-info my-1">{{ $mediumCount }}</h3>
            <small class="text-muted">Moderate Alignment</small>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card p-3 stat-card border-start border-4 border-secondary">
            <span class="text-secondary small fw-semibold">Low Leads (0-39)</span>
            <h3 class="fw-bold text-secondary my-1">{{ $lowCount }}</h3>
            <small class="text-muted">Low / Out of ICP</small>
        </div>
    </div>
</div>

<!-- Filters Bar -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('business.scoring.index') }}" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search contact name, company..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select form-select-sm">
                    <option value="">All Scoring Categories</option>
                    <option value="Hot" {{ request('category') === 'Hot' ? 'selected' : '' }}>🔥 Hot Leads (80-100)</option>
                    <option value="Warm" {{ request('category') === 'Warm' ? 'selected' : '' }}>⚡ Warm Leads (60-79)</option>
                    <option value="Medium" {{ request('category') === 'Medium' ? 'selected' : '' }}>💡 Medium Leads (40-59)</option>
                    <option value="Low" {{ request('category') === 'Low' ? 'selected' : '' }}>Low Leads (0-39)</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="min_score" class="form-control form-control-sm" placeholder="Min Score (0-100)" min="0" max="100" value="{{ request('min_score') }}">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('business.scoring.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Scoring Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Lead / Prospect</th>
                    <th>Score & Category</th>
                    <th>Sub-Score Breakdown</th>
                    <th>Identified Opportunity</th>
                    <th>Recommended Next Step</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leadScores as $item)
                    <tr>
                        <td>
                            <a href="{{ route('business.contacts.show', $item->contact_id) }}" class="fw-bold text-dark text-decoration-none">
                                {{ $item->contact->name ?? 'Unknown' }}
                            </a>
                            <div class="text-secondary small">{{ $item->contact->company_name ?? '' }} &bull; {{ $item->contact->industry ?? '' }}</div>
                        </td>
                        <td>
                            @if($item->category === 'Hot')
                                <span class="badge badge-hot fw-bold px-3 py-1 fs-6">🔥 {{ $item->score }}/100</span>
                            @elseif($item->category === 'Warm')
                                <span class="badge badge-warm fw-bold px-3 py-1 fs-6">⚡ {{ $item->score }}/100</span>
                            @elseif($item->category === 'Medium')
                                <span class="badge badge-medium fw-bold px-3 py-1 fs-6">💡 {{ $item->score }}/100</span>
                            @else
                                <span class="badge badge-low fw-bold px-3 py-1 fs-6">{{ $item->score }}/100</span>
                            @endif
                            <div class="text-muted small mt-1">Compatibility: <strong>{{ $item->business_compatibility }}</strong></div>
                        </td>
                        <td>
                            <div class="small">
                                <div>Industry Match: <strong>{{ $item->industry_match }}%</strong></div>
                                <div>Service Fit: <strong>{{ $item->service_relevance }}%</strong></div>
                                <div>Audience Persona: <strong>{{ $item->target_audience_match }}%</strong></div>
                            </div>
                        </td>
                        <td>
                            <div class="small text-dark" style="max-width: 280px;">
                                {{ is_array($item->opportunities) ? ($item->opportunities[0] ?? 'High relevance match') : $item->opportunities }}
                            </div>
                        </td>
                        <td>
                            <div class="small text-primary fw-semibold" style="max-width: 240px;">
                                {{ Str::limit($item->recommendation, 80) }}
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="btn-group">
                                <a href="{{ route('business.contacts.show', $item->contact_id) }}" class="btn btn-sm btn-outline-primary" title="View Full Profile">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('business.scoring.history', $item->contact_id) }}" class="btn btn-sm btn-outline-secondary" title="View Scoring History">
                                    <i class="bi bi-clock-history"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-magic fs-1 d-block mb-2 text-warning opacity-75"></i>
                            No lead scores found matching criteria.
                            @if($pendingCount > 0)
                                <div class="mt-2">
                                    <form action="{{ route('business.scoring.pending') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-warning">Score {{ $pendingCount }} Pending Contacts</button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($leadScores->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $leadScores->links() }}
        </div>
    @endif
</div>
@endsection
