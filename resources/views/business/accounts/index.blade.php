@extends('layouts.business')

@section('title', 'Email Sending Accounts')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Email Sending Infrastructure</h4>
        <p class="text-secondary small mb-0">Connect multiple sending accounts (SMTP, Amazon SES, SendGrid) with domain warm-up and rate limiting.</p>
    </div>
    <a href="{{ route('business.accounts.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Connect Sending Account
    </a>
</div>

<div class="row g-4">
    @forelse($accounts as $acc)
        <div class="col-md-6 col-xl-4">
            <div class="card h-100 shadow-sm border-start border-4 border-{{ $acc->status === 'active' ? 'success' : 'warning' }}">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="badge bg-dark mb-1 text-uppercase">{{ $acc->provider }}</span>
                            <h5 class="fw-bold text-dark mb-0">{{ $acc->name }}</h5>
                            <small class="text-secondary">{{ $acc->sending_email }}</small>
                        </div>
                        <span class="badge bg-{{ $acc->status === 'active' ? 'success' : 'secondary' }} text-capitalize">
                            {{ $acc->status }}
                        </span>
                    </div>

                    <!-- Sending Limits & Counters -->
                    <div class="p-3 bg-light rounded-3 mb-3 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-secondary">Sent Today:</span>
                            <strong>{{ $acc->sent_today }} / {{ $acc->warmup_enabled ? $acc->warmup_daily_limit : $acc->daily_limit }}</strong>
                        </div>
                        <div class="progress mb-2" style="height: 6px;">
                            @php
                                $maxToday = max(1, $acc->warmup_enabled ? $acc->warmup_daily_limit : $acc->daily_limit);
                                $pct = min(100, round(($acc->sent_today / $maxToday) * 100));
                            @endphp
                            <div class="progress-bar bg-primary" style="width: {{ $pct }}%;"></div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">Sent This Hour:</span>
                            <strong>{{ $acc->sent_this_hour }} / {{ $acc->hourly_limit }}</strong>
                        </div>
                    </div>

                    <!-- Domain Warmup & DNS Authentication -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-semibold text-secondary">Domain Warm-up:</span>
                            @if($acc->warmup_enabled)
                                <span class="badge bg-warning-subtle text-warning">Day {{ $acc->warmup_day }} (Active)</span>
                            @else
                                <span class="badge bg-light text-muted border">Standard</span>
                            @endif
                        </div>

                        <div class="d-flex gap-1 justify-content-start small">
                            <span class="badge bg-success-subtle text-success border border-success-subtle">SPF: {{ strtoupper($acc->spf_status) }}</span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">DKIM: {{ strtoupper($acc->dkim_status) }}</span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">DMARC: {{ strtoupper($acc->dmarc_status) }}</span>
                        </div>
                    </div>

                    <div class="border-top pt-3 d-flex justify-content-between align-items-center">
                        <small class="text-muted">{{ $acc->email_logs_count }} emails sent</small>
                        <div class="btn-group">
                            <a href="{{ route('business.accounts.edit', $acc->id) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('business.accounts.destroy', $acc->id) }}" method="POST" onsubmit="return confirm('Remove this email account?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card p-5 text-center text-muted">
                <i class="bi bi-envelope-at fs-1 text-primary mb-2"></i>
                <h5 class="fw-bold text-dark">No Sending Accounts Connected</h5>
                <p class="small text-secondary mb-3">Connect an SMTP server, Amazon SES, or SendGrid account to start sending campaign sequences.</p>
                <div>
                    <a href="{{ route('business.accounts.create') }}" class="btn btn-primary btn-sm">Connect Sending Account</a>
                </div>
            </div>
        </div>
    @endforelse
</div>
@endsection
