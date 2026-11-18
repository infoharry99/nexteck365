@extends('layouts.business')

@section('title', $campaign->name . ' - Campaign Dashboard')

@section('content')
<!-- Header & Actions -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('business.campaigns.index') }}" class="btn btn-light btn-sm border">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 class="fw-bold mb-0 text-dark">{{ $campaign->name }}</h4>
            <span class="text-secondary small">{{ $campaign->objective }}</span>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('business.campaigns.sequence', $campaign->id) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-diagram-3 me-1"></i> Edit 4-Touch Sequence
        </a>
        <form action="{{ route('business.campaigns.status', $campaign->id) }}" method="POST" class="d-inline">
            @csrf
            @method('PATCH')
            @if($campaign->status === 'active')
                <input type="hidden" name="status" value="paused">
                <button type="submit" class="btn btn-warning btn-sm text-dark fw-semibold">
                    <i class="bi bi-pause-circle me-1"></i> Pause
                </button>
            @else
                <input type="hidden" name="status" value="active">
                <button type="submit" class="btn btn-success btn-sm text-white fw-semibold">
                    <i class="bi bi-play-circle me-1"></i> Activate
                </button>
            @endif
        </form>
    </div>
</div>

<!-- Performance Funnel Metrics -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-2">
        <div class="card p-3 stat-card text-center border-start border-4 border-secondary">
            <span class="text-secondary small fw-semibold">Enrolled</span>
            <h3 class="fw-bold my-1 text-dark">{{ $campaign->campaign_contacts_count }}</h3>
            <small class="text-muted">Qualified Contacts</small>
        </div>
    </div>
    <div class="col-sm-6 col-md-2">
        <div class="card p-3 stat-card text-center border-start border-4 border-primary">
            <span class="text-secondary small fw-semibold">Emails Sent</span>
            <h3 class="fw-bold my-1 text-primary">{{ $sentCount }}</h3>
            <small class="text-muted">Touchpoints</small>
        </div>
    </div>
    <div class="col-sm-6 col-md-2">
        <div class="card p-3 stat-card text-center border-start border-4 border-info">
            <span class="text-secondary small fw-semibold">Opened</span>
            <h3 class="fw-bold my-1 text-info">{{ $openedCount }}</h3>
            <small class="text-muted">{{ $sentCount > 0 ? round(($openedCount / $sentCount) * 100, 1) : 0 }}% Open Rate</small>
        </div>
    </div>
    <div class="col-sm-6 col-md-2">
        <div class="card p-3 stat-card text-center border-start border-4 border-dark">
            <span class="text-secondary small fw-semibold">Clicked</span>
            <h3 class="fw-bold my-1 text-dark">{{ $clickedCount }}</h3>
            <small class="text-muted">{{ $sentCount > 0 ? round(($clickedCount / $sentCount) * 100, 1) : 0 }}% Click Rate</small>
        </div>
    </div>
    <div class="col-sm-6 col-md-2">
        <div class="card p-3 stat-card text-center border-start border-4 border-warning">
            <span class="text-secondary small fw-semibold">Total Replies</span>
            <h3 class="fw-bold my-1 text-warning">{{ $repliedCount }}</h3>
            <small class="text-muted">{{ $sentCount > 0 ? round(($repliedCount / $sentCount) * 100, 1) : 0 }}% Reply Rate</small>
        </div>
    </div>
    <div class="col-sm-6 col-md-2">
        <div class="card p-3 stat-card text-center border-start border-4 border-danger">
            <span class="text-secondary small fw-semibold">🔥 Interested</span>
            <h3 class="fw-bold my-1 text-danger">{{ $interestedCount }}</h3>
            <small class="text-danger fw-semibold">Positive Intent</small>
        </div>
    </div>
</div>

<!-- Enrolled Contacts Progress Table -->
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-people me-2 text-primary"></i>Enrolled Prospects & Sequence Progress</h6>
        <span class="badge bg-secondary-subtle text-secondary">{{ $contacts->total() }} Prospects Enrolled</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Prospect</th>
                    <th>Company & Title</th>
                    <th>AI Lead Score</th>
                    <th>Current Step</th>
                    <th>Next Touchpoint</th>
                    <th>Status</th>
                    <th class="text-end">CRM</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contacts as $item)
                    @php $c = $item->contact; @endphp
                    <tr>
                        <td>
                            <a href="{{ route('business.contacts.show', $c->id) }}" class="fw-bold text-dark text-decoration-none">
                                {{ $c->name }}
                            </a>
                            <div class="text-secondary small">{{ $c->email }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $c->company_name ?? 'N/A' }}</div>
                            <small class="text-muted">{{ $c->job_title ?? '' }}</small>
                        </td>
                        <td>
                            @if($c->latestLeadScore)
                                <span class="badge badge-{{ strtolower($c->latestLeadScore->category) }} fw-bold">
                                    {{ $c->latestLeadScore->score }}/100 ({{ $c->latestLeadScore->category }})
                                </span>
                            @else
                                <span class="badge bg-light text-muted border">Unscored</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-dark">Touch #{{ $item->current_step }} of 4</span>
                        </td>
                        <td>
                            @if($item->next_send_at && $item->status === 'in_progress')
                                <span class="text-primary small fw-semibold">
                                    <i class="bi bi-clock me-1"></i>{{ $item->next_send_at->diffForHumans() }}
                                </span>
                            @elseif($item->status === 'replied')
                                <span class="badge bg-info-subtle text-info">Replied (Sequence Halted)</span>
                            @elseif($item->status === 'completed')
                                <span class="badge bg-success-subtle text-success">Finished All 4 Touches</span>
                            @else
                                <span class="text-muted small">N/A</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $item->status === 'replied' ? 'info' : ($item->status === 'completed' ? 'success' : ($item->status === 'unsubscribed' ? 'danger' : 'primary')) }} text-capitalize">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('business.contacts.show', $c->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No contacts enrolled in this campaign yet.</td>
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
@endsection
