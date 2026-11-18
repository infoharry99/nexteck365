@extends('layouts.business')

@section('title', '4-Touch Sequence Builder - ' . $campaign->name)

@section('content')
<!-- Header & Back Navigation -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('business.campaigns.show', $campaign->id) }}" class="btn btn-light btn-sm border">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 class="fw-bold mb-0">Automated 4-Touch Sequence Builder</h4>
            <span class="text-secondary small">Campaign: <strong>{{ $campaign->name }}</strong></span>
        </div>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#testEmailModal">
            <i class="bi bi-send me-1"></i> Send Test Email
        </button>
        <form action="{{ route('business.campaigns.status', $campaign->id) }}" method="POST" class="d-inline">
            @csrf
            @method('PATCH')
            @if($campaign->status === 'active')
                <input type="hidden" name="status" value="paused">
                <button type="submit" class="btn btn-warning btn-sm text-dark fw-semibold">
                    <i class="bi bi-pause-circle me-1"></i> Pause Campaign
                </button>
            @else
                <input type="hidden" name="status" value="active">
                <button type="submit" class="btn btn-success btn-sm text-white fw-semibold shadow-sm">
                    <i class="bi bi-play-circle me-1"></i> Activate & Launch Sequence
                </button>
            @endif
        </form>
    </div>
</div>

<!-- Token Helper Bar -->
<div class="alert alert-light border p-3 mb-4 d-flex align-items-center justify-content-between">
    <div class="small text-secondary">
        <strong>Personalization Tokens:</strong>
        <span class="badge bg-light text-dark border ms-1">{first_name}</span>
        <span class="badge bg-light text-dark border ms-1">{company}</span>
        <span class="badge bg-light text-dark border ms-1">{industry}</span>
        <span class="badge bg-light text-dark border ms-1">{sender_name}</span>
        <span class="badge bg-light text-dark border ms-1">{unsubscribe_url}</span>
    </div>
    <small class="text-muted"><i class="bi bi-robot text-primary me-1"></i> AI generates customized copy per touchpoint</small>
</div>

<!-- Sequence Form -->
<form action="{{ route('business.campaigns.sequence.update', $campaign->id) }}" method="POST">
    @csrf

    <div class="row g-4">
        @foreach($campaign->sequenceSteps as $index => $step)
            <div class="col-12">
                <div class="card shadow-sm border-start border-4 border-{{ $step->step_number == 1 ? 'primary' : ($step->step_number == 2 ? 'info' : ($step->step_number == 3 ? 'warning' : 'secondary')) }}">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-dark rounded-pill px-3 py-2">Touchpoint #{{ $step->step_number }}</span>
                            <h6 class="fw-bold mb-0 text-dark">{{ $step->step_title }}</h6>
                            <span class="text-secondary small">
                                @if($step->step_number == 1)
                                    (Day 1 &bull; Immediate Introduction)
                                @elseif($step->step_number == 2)
                                    (Day 5 &bull; First Value Follow-up)
                                @elseif($step->step_number == 3)
                                    (Day 9 &bull; Value Proposition Teardown)
                                @elseif($step->step_number == 4)
                                    (Day 14 &bull; Polite Final Check-in)
                                @endif
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm py-1" onclick="generateAiEmailCopy({{ $step->step_number }})">
                                <i class="bi bi-magic me-1"></i> Generate with OpenAI
                            </button>
                            <div class="form-check form-switch mb-0 ms-2">
                                <input class="form-check-input" type="checkbox" name="steps[{{ $index }}][is_active]" value="1" {{ $step->is_active ? 'checked' : '' }}>
                                <label class="form-check-label small">Active</label>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <input type="hidden" name="steps[{{ $index }}][step_number]" value="{{ $step->step_number }}">
                        <input type="hidden" name="steps[{{ $index }}][step_title]" value="{{ $step->step_title }}">

                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Sending Delay (Days after previous)</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" name="steps[{{ $index }}][delay_days]" class="form-control" value="{{ $step->delay_days }}" min="0" max="60" required>
                                    <span class="input-group-text">days</span>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <label class="form-label small fw-semibold">Email Subject Line <span class="text-danger">*</span></label>
                                <input type="text" id="subject_step_{{ $step->step_number }}" name="steps[{{ $index }}][subject]" class="form-control form-control-sm" value="{{ $step->subject }}" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Email Body Template <span class="text-danger">*</span></label>
                                <textarea id="body_step_{{ $step->step_number }}" name="steps[{{ $index }}][body_template]" class="form-control form-control-sm" rows="6" required>{{ $step->body_template }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Save Sequence Changes -->
    <div class="d-flex justify-content-end my-4">
        <button type="submit" class="btn btn-primary px-5 py-2 fw-semibold shadow-sm">
            <i class="bi bi-save me-1"></i> Save All Sequence Steps
        </button>
    </div>
</form>

<!-- Modal: Send Test Email -->
<div class="modal fade" id="testEmailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('business.campaigns.test_email', $campaign->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-send text-primary me-2"></i>Send Test Email Touchpoint</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Destination Email <span class="text-danger">*</span></label>
                    <input type="email" name="test_email" class="form-control" placeholder="your-email@example.com" value="{{ Auth::user()->email }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Select Sequence Touchpoint to Test</label>
                    <select name="step_number" class="form-select">
                        <option value="1">Step 1: Initial Introduction (Day 1)</option>
                        <option value="2">Step 2: First Follow-up (Day 5)</option>
                        <option value="3">Step 3: Value Proposition (Day 9)</option>
                        <option value="4">Step 4: Final Follow-up (Day 14)</option>
                    </select>
                </div>
                <div class="alert alert-light border small text-secondary">
                    Personalization tokens like <code>{first_name}</code>, <code>{company}</code>, and unsubscribe links will automatically be previewed.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Send Test Now</button>
            </div>
        </form>
    </div>
</div>

<script>
function generateAiEmailCopy(stepNumber) {
    const btn = event.currentTarget;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Generating...';
    btn.disabled = true;

    fetch("{{ route('business.campaigns.generate_ai', $campaign->id) }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ step_number: stepNumber })
    })
    .then(res => res.json())
    .then(data => {
        btn.innerHTML = originalText;
        btn.disabled = false;
        if (data.success) {
            document.getElementById('subject_step_' + stepNumber).value = data.subject;
            document.getElementById('body_step_' + stepNumber).value = data.body;
        } else {
            alert(data.error || 'Failed to generate email copy.');
        }
    })
    .catch(err => {
        btn.innerHTML = originalText;
        btn.disabled = false;
        alert('Request error generating AI copy.');
    });
}
</script>
@endsection
