@extends('layouts.business')

@section('title', 'Edit ' . $account->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Edit Sending Account: {{ $account->name }}</h4>
                <p class="text-secondary small mb-0">Update credentials and sending limits.</p>
            </div>
            <a href="{{ route('business.accounts.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Accounts
            </a>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('business.accounts.update', $account->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Account Display Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $account->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Sending Provider <span class="text-danger">*</span></label>
                            <select name="provider" class="form-select" required>
                                <option value="smtp" {{ old('provider', $account->provider) === 'smtp' ? 'selected' : '' }}>Custom SMTP</option>
                                <option value="ses" {{ old('provider', $account->provider) === 'ses' ? 'selected' : '' }}>Amazon SES</option>
                                <option value="sendgrid" {{ old('provider', $account->provider) === 'sendgrid' ? 'selected' : '' }}>SendGrid</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">From Sending Name <span class="text-danger">*</span></label>
                            <input type="text" name="sending_name" class="form-control" value="{{ old('sending_name', $account->sending_name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">From Sending Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="sending_email" class="form-control" value="{{ old('sending_email', $account->sending_email) }}" required>
                        </div>
                    </div>

                    <div class="p-3 bg-light rounded-3 mb-4 border">
                        <h6 class="fw-bold mb-3 small text-uppercase text-secondary">Server Credentials</h6>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label small fw-semibold">SMTP Host</label>
                                <input type="text" name="smtp_host" class="form-control" value="{{ old('smtp_host', $account->smtp_host) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">SMTP Port</label>
                                <input type="number" name="smtp_port" class="form-control" value="{{ old('smtp_port', $account->smtp_port) }}">
                            </div>

                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">SMTP Username</label>
                                <input type="text" name="smtp_username" class="form-control" value="{{ old('smtp_username', $account->smtp_username) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">New Password (leave blank to keep)</label>
                                <input type="password" name="smtp_password" class="form-control" placeholder="••••••••">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Encryption</label>
                                <select name="encryption" class="form-select">
                                    <option value="tls" {{ old('encryption', $account->encryption) === 'tls' ? 'selected' : '' }}>TLS</option>
                                    <option value="ssl" {{ old('encryption', $account->encryption) === 'ssl' ? 'selected' : '' }}>SSL</option>
                                    <option value="none" {{ old('encryption', $account->encryption) === 'none' ? 'selected' : '' }}>None</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Daily Limit</label>
                            <input type="number" name="daily_limit" class="form-control" value="{{ old('daily_limit', $account->daily_limit) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Hourly Limit</label>
                            <input type="number" name="hourly_limit" class="form-control" value="{{ old('hourly_limit', $account->hourly_limit) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="active" {{ old('status', $account->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="paused" {{ old('status', $account->status) === 'paused' ? 'selected' : '' }}>Paused</option>
                                <option value="error" {{ old('status', $account->status) === 'error' ? 'selected' : '' }}>Error</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch p-3 border rounded bg-white">
                                <input class="form-check-input ms-0 me-3" type="checkbox" name="warmup_enabled" value="1" id="warmupToggle" {{ $account->warmup_enabled ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="warmupToggle">
                                    Domain Warm-up Pacing Enabled
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-5 py-2 fw-semibold">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
