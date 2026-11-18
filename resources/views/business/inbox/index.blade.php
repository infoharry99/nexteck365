@extends('layouts.business')

@section('title', 'Reply Inbox & AI Classification')

@section('content')
<!-- Header Bar -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Reply Inbox & AI Intent Classification</h4>
        <p class="text-secondary small mb-0">Incoming prospect responses are automatically classified and sequence touchpoints are safely halted.</p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#simulateReplyModal">
            <i class="bi bi-envelope-plus me-1"></i> Simulate Inbound Reply
        </button>
    </div>
</div>

<!-- Filters Bar -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('business.inbox.index') }}" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by email, subject, keyword..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="classification" class="form-select form-select-sm">
                    <option value="">All Intent Categories</option>
                    <option value="Interested" {{ request('classification') === 'Interested' ? 'selected' : '' }}>🔥 Interested</option>
                    <option value="Meeting Requested" {{ request('classification') === 'Meeting Requested' ? 'selected' : '' }}>📅 Meeting Requested</option>
                    <option value="Need More Information" {{ request('classification') === 'Need More Information' ? 'selected' : '' }}>ℹ️ Need More Information</option>
                    <option value="Follow Up Later" {{ request('classification') === 'Follow Up Later' ? 'selected' : '' }}>⏳ Follow Up Later</option>
                    <option value="Out of Office" {{ request('classification') === 'Out of Office' ? 'selected' : '' }}>✈️ Out of Office</option>
                    <option value="Not Interested" {{ request('classification') === 'Not Interested' ? 'selected' : '' }}>❌ Not Interested</option>
                    <option value="Unsubscribe" {{ request('classification') === 'Unsubscribe' ? 'selected' : '' }}>🚫 Unsubscribe Request</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('business.inbox.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Inbox List -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Sender & Contact</th>
                    <th>Subject & Snippet</th>
                    <th>AI Intent Classification</th>
                    <th>Confidence</th>
                    <th>Received</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($replies as $reply)
                    <tr class="{{ !$reply->is_read ? 'table-light fw-semibold' : '' }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if(!$reply->is_read)
                                    <span class="p-1 bg-primary rounded-circle" title="Unread"></span>
                                @endif
                                <div>
                                    <a href="{{ route('business.inbox.show', $reply->id) }}" class="text-dark text-decoration-none">
                                        {{ $reply->contact->name ?? $reply->sender_email }}
                                    </a>
                                    <div class="text-secondary small font-monospace">{{ $reply->sender_email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="{{ route('business.inbox.show', $reply->id) }}" class="text-dark text-decoration-none fw-semibold">
                                {{ $reply->subject }}
                            </a>
                            <div class="text-secondary small text-truncate" style="max-width: 380px;">
                                {{ Str::limit(strip_tags($reply->body), 80) }}
                            </div>
                        </td>
                        <td>
                            @php
                                $classVal = $reply->manual_classification ?? $reply->ai_classification;
                            @endphp
                            @if(in_array($classVal, ['Interested', 'Meeting Requested']))
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-6">
                                    {{ $classVal === 'Meeting Requested' ? '📅 Meeting Requested' : '🔥 Interested' }}
                                </span>
                            @elseif($classVal === 'Need More Information')
                                <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">
                                    ℹ️ Need Info
                                </span>
                            @elseif($classVal === 'Follow Up Later')
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">
                                    ⏳ Follow Up Later
                                </span>
                            @elseif($classVal === 'Out of Office')
                                <span class="badge bg-secondary-subtle text-secondary px-2 py-1">
                                    ✈️ Out of Office
                                </span>
                            @elseif($classVal === 'Unsubscribe')
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                    🚫 Unsubscribe
                                </span>
                            @else
                                <span class="badge bg-light text-dark border px-2 py-1">
                                    {{ $classVal }}
                                </span>
                            @endif

                            @if($reply->manual_classification)
                                <small class="text-muted d-block" style="font-size: 0.68rem;">(Manual Override)</small>
                            @endif
                        </td>
                        <td>
                            <span class="small fw-bold text-secondary">{{ $reply->confidence }}%</span>
                        </td>
                        <td class="text-secondary small">
                            {{ $reply->received_at->diffForHumans() }}
                        </td>
                        <td class="text-end">
                            <a href="{{ route('business.inbox.show', $reply->id) }}" class="btn btn-sm btn-outline-primary">
                                View Reply <i class="bi bi-chevron-right ms-1"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                            Your reply inbox is currently clear.
                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#simulateReplyModal">
                                    Simulate Incoming Reply for Testing
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($replies->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $replies->links() }}
        </div>
    @endif
</div>

<!-- Modal: Simulate Incoming Reply -->
<div class="modal fade" id="simulateReplyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('business.inbox.simulate') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-envelope-plus text-primary me-2"></i>Simulate Inbound Reply</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-secondary small mb-3">
                    Submit a sample email response to see OpenAI classify intent in real time and automatically halt remaining campaign steps.
                </p>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Sender Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="sender_email" class="form-control" placeholder="prospect@company.com" value="marcus.vance@payflowglobal.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Subject Line <span class="text-danger">*</span></label>
                    <input type="text" name="subject" class="form-control" value="Re: Quick question regarding PayFlow Global architecture" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Reply Body Message <span class="text-danger">*</span></label>
                    <textarea name="body" class="form-control" rows="4" required>Hi! We are definitely interested in reducing our cloud costs. Let's schedule a Zoom call for next Wednesday afternoon to discuss.</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Process Incoming Reply</button>
            </div>
        </form>
    </div>
</div>
@endsection
