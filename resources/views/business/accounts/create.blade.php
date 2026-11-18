@extends('layouts.business')

@section('title', 'Connect Email Sending Account')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Connect Email Account</h4>
                <p class="text-secondary small mb-0">Configure your SMTP, Amazon SES, or SendGrid credentials.</p>
            </div>
            <a href="{{ route('business.accounts.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Accounts
            </a>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('business.accounts.store') }}" method="POST">
                    @csrf

                    <!-- Provider & Name -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Account Display Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Outreach Google Workspace" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Sending Provider <span class="text-danger">*</span></label>
                            <select name="provider" class="form-select" id="providerSelect" onchange="handleProviderChange(this.value)" required>
                                <option value="smtp" {{ old('provider') === 'smtp' ? 'selected' : '' }}>Custom SMTP (Gmail, Outlook, Private SMTP)</option>
                                <option value="ses" {{ old('provider') === 'ses' ? 'selected' : '' }}>Amazon SES (Simple Email Service)</option>
                                <option value="sendgrid" {{ old('provider') === 'sendgrid' ? 'selected' : '' }}>SendGrid SMTP API</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">From Sending Name <span class="text-danger">*</span></label>
                            <input type="text" name="sending_name" class="form-control" placeholder="Sarah Jenkins" value="{{ old('sending_name', Auth::user()->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">From Sending Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="sending_email" class="form-control" placeholder="sarah@yourdomain.com" value="{{ old('sending_email') }}" required>
                        </div>
                    </div>

                    <!-- SMTP Credentials -->
                    <div class="p-3 bg-light rounded-3 mb-4 border" id="smtpConfigSection">
                        <h6 class="fw-bold mb-3 small text-uppercase text-secondary"><i class="bi bi-server me-2"></i>Server Credentials</h6>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label small fw-semibold">SMTP Host / Server</label>
                                <input type="text" name="smtp_host" id="smtpHostInput" class="form-control" placeholder="smtp.gmail.com" value="{{ old('smtp_host', 'smtp.gmail.com') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">SMTP Port</label>
                                <input type="number" name="smtp_port" id="smtpPortInput" class="form-control" placeholder="587" value="{{ old('smtp_port', 587) }}">
                            </div>

                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">SMTP Username / API Key</label>
                                <input type="text" name="smtp_username" class="form-control" placeholder="username@domain.com" value="{{ old('smtp_username') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">SMTP Password / App Secret</label>
                                <input type="password" name="smtp_password" class="form-control" placeholder="••••••••">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Encryption</label>
                                <select name="encryption" class="form-select">
                                    <option value="tls">TLS</option>
                                    <option value="ssl">SSL</option>
                                    <option value="none">None</option>
                                </select>
                            </div>
                        </div>
                        <small class="text-muted d-block mt-2">
                            <i class="bi bi-shield-lock me-1"></i> Passwords are encrypted with AES-256 before saving to MySQL and never shown in plain text.
                        </small>
                    </div>

                    <!-- Sending Limits & Warmup -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Daily Sending Limit</label>
                            <input type="number" name="daily_limit" class="form-control" value="{{ old('daily_limit', 500) }}" min="1" max="10000" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Hourly Sending Limit</label>
                            <input type="number" name="hourly_limit" class="form-control" value="{{ old('hourly_limit', 50) }}" min="1" max="1000" required>
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch p-3 border rounded bg-white">
                                <input class="form-check-input ms-0 me-3" type="checkbox" name="warmup_enabled" value="1" id="warmupToggle" checked onchange="document.getElementById('warmupLimitGroup').classList.toggle('d-none', !this.checked)">
                                <label class="form-check-label fw-semibold" for="warmupToggle">
                                    Enable Automated Domain Warm-up Pacing
                                </label>
                                <p class="text-secondary small mb-0 ms-5">
                                    Gradually paces outreach to build high sender reputation and prevent spam folder placement.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6" id="warmupLimitGroup">
                            <label class="form-label small fw-semibold">Initial Warmup Daily Limit</label>
                            <input type="number" name="warmup_daily_limit" class="form-control" value="{{ old('warmup_daily_limit', 20) }}" min="5" max="200">
                            <small class="text-muted">Will safely increase by 10 emails each day.</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-5 py-2 fw-semibold">
                            <i class="bi bi-check2-circle me-1"></i> Save Sending Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function handleProviderChange(val) {
    const hostInput = document.getElementById('smtpHostInput');
    const portInput = document.getElementById('smtpPortInput');
    if (val === 'sendgrid') {
        hostInput.value = 'smtp.sendgrid.net';
        portInput.value = 587;
    } else if (val === 'ses') {
        hostInput.value = 'email-smtp.us-east-1.amazonaws.com';
        portInput.value = 587;
    } else {
        hostInput.value = 'smtp.gmail.com';
        portInput.value = 587;
    }
}
</script>
@endsection
