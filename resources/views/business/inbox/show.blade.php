@extends('layouts.business')

@section('title', 'Reply: ' . $reply->subject)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('business.inbox.index') }}" class="btn btn-light btn-sm border">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h4 class="fw-bold mb-0">{{ $reply->subject }}</h4>
                    <span class="text-secondary small">From: {{ $reply->sender_email }} &bull; {{ $reply->received_at->format('M d, Y H:i') }}</span>
                </div>
            </div>
            @if($reply->contact)
                <a href="{{ route('business.contacts.show', $reply->contact_id) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-person me-1"></i> Open Contact CRM Page
                </a>
            @endif
        </div>

        <!-- AI Classification Banner -->
        <div class="card mb-4 border-primary shadow-sm">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-bold text-uppercase d-block mb-1">
                        <i class="bi bi-magic text-warning me-1"></i> OpenAI Intent Classification
                    </span>
                    <h4 class="fw-bold text-dark mb-1">
                        {{ $reply->manual_classification ?? $reply->ai_classification }}
                    </h4>
                    <small class="text-muted">
                        AI Model Confidence: <strong>{{ $reply->confidence }}%</strong> &bull; Sequence automation for this recipient has been paused.
                    </small>
                </div>
                <div>
                    <!-- Reclassify Form -->
                    <form action="{{ route('business.inbox.reclassify', $reply->id) }}" method="POST" class="d-flex align-items-center gap-2">
                        @csrf
                        <select name="classification" class="form-select form-select-sm" style="width: 200px;">
                            <option value="Interested" {{ ($reply->manual_classification ?? $reply->ai_classification) === 'Interested' ? 'selected' : '' }}>🔥 Interested</option>
                            <option value="Meeting Requested" {{ ($reply->manual_classification ?? $reply->ai_classification) === 'Meeting Requested' ? 'selected' : '' }}>📅 Meeting Requested</option>
                            <option value="Need More Information" {{ ($reply->manual_classification ?? $reply->ai_classification) === 'Need More Information' ? 'selected' : '' }}>ℹ️ Need More Info</option>
                            <option value="Follow Up Later" {{ ($reply->manual_classification ?? $reply->ai_classification) === 'Follow Up Later' ? 'selected' : '' }}>⏳ Follow Up Later</option>
                            <option value="Out of Office" {{ ($reply->manual_classification ?? $reply->ai_classification) === 'Out of Office' ? 'selected' : '' }}>✈️ Out of Office</option>
                            <option value="Not Interested" {{ ($reply->manual_classification ?? $reply->ai_classification) === 'Not Interested' ? 'selected' : '' }}>❌ Not Interested</option>
                            <option value="Unsubscribe" {{ ($reply->manual_classification ?? $reply->ai_classification) === 'Unsubscribe' ? 'selected' : '' }}>🚫 Unsubscribe</option>
                        </select>
                        <button type="submit" class="btn btn-secondary btn-sm">Override</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Email Message Body -->
        <div class="card mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $reply->contact->name ?? $reply->sender_email }}</strong>
                    <span class="text-muted small">&lt;{{ $reply->sender_email }}&gt;</span>
                </div>
                <span class="text-secondary small">{{ $reply->received_at->diffForHumans() }}</span>
            </div>
            <div class="card-body p-4">
                <div class="p-3 bg-light rounded border text-dark" style="white-space: pre-wrap; font-family: inherit;">
{{ $reply->body }}
                </div>
            </div>
        </div>

        @if($reply->emailLog)
            <!-- Original Email Dispatched -->
            <div class="card">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-secondary"><i class="bi bi-arrow-return-left me-2"></i>Original Outreach Message Sent (Touch #{{ $reply->emailLog->step_number }})</h6>
                </div>
                <div class="card-body small text-secondary">
                    <div class="mb-2"><strong>Subject:</strong> {{ $reply->emailLog->subject }}</div>
                    <div class="p-3 bg-light rounded border" style="white-space: pre-wrap;">
{{ strip_tags($reply->emailLog->body) }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
