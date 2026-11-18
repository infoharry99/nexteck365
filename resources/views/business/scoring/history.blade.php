@extends('layouts.business')

@section('title', 'Scoring History - ' . $contact->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('business.contacts.show', $contact->id) }}" class="btn btn-light btn-sm border">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h4 class="fw-bold mb-0">AI Scoring History: {{ $contact->name }}</h4>
                    <span class="text-secondary small">{{ $contact->company_name }} &bull; {{ $contact->email }}</span>
                </div>
            </div>
            <form action="{{ route('business.contacts.score', $contact->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-warning btn-sm text-dark fw-semibold">
                    <i class="bi bi-arrow-repeat me-1"></i> Re-Score with AI
                </button>
            </form>
        </div>

        <!-- History Timeline -->
        <div class="card mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Historical Scoring Evaluations</h6>
            </div>
            <div class="card-body">
                @forelse($scores as $s)
                    <div class="p-3 mb-3 border rounded {{ $s->is_latest ? 'bg-light border-primary' : 'bg-white' }}">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-{{ $s->category === 'Hot' ? 'danger' : ($s->category === 'Warm' ? 'warning' : 'info') }} fs-6 px-3 py-1">
                                    {{ $s->score }}/100 ({{ $s->category }})
                                </span>
                                @if($s->is_latest)
                                    <span class="badge bg-primary">Current Active Score</span>
                                @else
                                    <span class="badge bg-secondary">Historical</span>
                                @endif
                            </div>
                            <span class="text-secondary small">{{ $s->created_at->format('M d, Y H:i:s') }}</span>
                        </div>

                        <div class="row g-2 mb-2 small">
                            <div class="col-3">Industry Match: <strong>{{ $s->industry_match }}%</strong></div>
                            <div class="col-3">Service Relevance: <strong>{{ $s->service_relevance }}%</strong></div>
                            <div class="col-3">Target Audience: <strong>{{ $s->target_audience_match }}%</strong></div>
                            <div class="col-3">Company Size: <strong>{{ $s->company_size_match }}%</strong></div>
                        </div>

                        <p class="mb-2 small text-dark"><strong>Summary:</strong> {{ $s->summary }}</p>
                        <div class="alert alert-light border py-1 px-2 mb-0 small">
                            <strong>Recommendation:</strong> {{ $s->recommendation }}
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">No historical scoring runs logged.</div>
                @endforelse
            </div>
        </div>

        <!-- AI Prompt/Response Inspection Logs -->
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-terminal me-2 text-primary"></i>Raw AI Pipeline Logs</h6>
            </div>
            <div class="card-body">
                @forelse($logs as $log)
                    <div class="mb-3 border rounded p-3 bg-light small">
                        <div class="d-flex justify-content-between text-secondary mb-2">
                            <span>Model: <strong>{{ $log->model }}</strong> &bull; Tokens: {{ $log->tokens_prompt + $log->tokens_completion }}</span>
                            <span>{{ $log->created_at->format('M d, Y H:i:s') }}</span>
                        </div>
                        <div class="mb-2">
                            <span class="fw-bold text-dark d-block mb-1">Prompt Sent to AI:</span>
                            <pre class="bg-dark text-light p-2 rounded" style="max-height: 140px; font-size: 0.75rem;">{{ $log->prompt }}</pre>
                        </div>
                        <div>
                            <span class="fw-bold text-dark d-block mb-1">AI Structured JSON Response:</span>
                            <pre class="bg-dark text-success p-2 rounded" style="max-height: 140px; font-size: 0.75rem;">{{ $log->raw_response }}</pre>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-3 text-muted small">No raw AI API logs available.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
