@extends('layouts.business')

@section('title', 'Interested Leads Pipeline')

@section('content')
<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-fire text-danger me-2"></i>Interested Leads & Positive Intent Pipeline</h4>
        <p class="text-secondary small mb-0">High-conversion opportunities identified by AI classification and top lead scores.</p>
    </div>
</div>

<!-- Positive Inbound Replies Section -->
<div class="card mb-4 border-success">
    <div class="card-header bg-success bg-opacity-10 py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-success"><i class="bi bi-chat-heart-fill me-2"></i>Positive Inbound Replies (Interested & Meetings Requested)</h6>
        <span class="badge bg-success">{{ count($repliedLeads) }} Opportunities</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Prospect & Company</th>
                    <th>Classification</th>
                    <th>Reply Subject & Snippet</th>
                    <th>Received</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($repliedLeads as $reply)
                    <tr>
                        <td>
                            <a href="{{ route('business.contacts.show', $reply->contact_id) }}" class="fw-bold text-dark text-decoration-none">
                                {{ $reply->contact->name ?? 'Contact' }}
                            </a>
                            <div class="text-secondary small">
                                {{ $reply->contact->company_name ?? '' }}
                                @unless(Auth::user()->isBusinessViewer())
                                    &bull; {{ $reply->sender_email }}
                                @endunless
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-success px-3 py-1">
                                {{ $reply->manual_classification ?? $reply->ai_classification }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark small">{{ $reply->subject }}</div>
                            <div class="text-secondary small text-truncate" style="max-width: 320px;">
                                {{ Str::limit(strip_tags($reply->body), 80) }}
                            </div>
                        </td>
                        <td class="text-secondary small">{{ $reply->received_at->diffForHumans() }}</td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('business.inbox.show', $reply->id) }}" class="btn btn-sm btn-outline-primary">
                                    Read
                                </a>
                                @if($reply->contact && $reply->contact->status !== 'customer')
                                    <form action="{{ route('business.interested.customer', $reply->contact_id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-check-lg"></i> Mark Customer
                                        </button>
                                    </form>
                                @else
                                    <span class="badge bg-success-subtle text-success">Customer</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No positive replies recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Hot AI Scored Leads Section -->
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Hot AI-Scored Prospects (80-100 Compatibility)</h6>
        <span class="badge bg-secondary-subtle text-secondary">{{ $hotScoredContacts->total() }} Hot Leads</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Prospect & Company</th>
                    <th>Industry</th>
                    <th>AI Score</th>
                    <th>Identified Opportunity</th>
                    <th>Status</th>
                    <th class="text-end">CRM</th>
                </tr>
            </thead>
            <tbody>
                @forelse($hotScoredContacts as $contact)
                    <tr>
                        <td>
                            <a href="{{ route('business.contacts.show', $contact->id) }}" class="fw-bold text-dark text-decoration-none">
                                {{ $contact->name }}
                            </a>
                            <div class="text-secondary small">{{ $contact->company_name }} &bull; {{ $contact->job_title }}</div>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $contact->industry ?? 'N/A' }}</span></td>
                        <td>
                            <span class="badge badge-hot fw-bold px-2 py-1">
                                🔥 {{ $contact->latestLeadScore->score ?? 0 }}/100
                            </span>
                        </td>
                        <td>
                            <div class="small text-secondary" style="max-width: 300px;">
                                {{ is_array($contact->latestLeadScore?->opportunities) ? ($contact->latestLeadScore->opportunities[0] ?? '') : '' }}
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-{{ $contact->status === 'customer' ? 'success' : 'primary' }} text-capitalize">
                                {{ $contact->status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('business.contacts.show', $contact->id) }}" class="btn btn-sm btn-outline-primary">
                                View Lead <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No hot leads found yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($hotScoredContacts->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $hotScoredContacts->links() }}
        </div>
    @endif
</div>
@endsection
