@extends('layouts.superadmin')

@section('title', 'AI & Global Settings')
@section('page-title', 'Platform Settings & AI Configuration')

@section('content')
<div class="row g-4">
    <!-- Left Column: Settings Form -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-robot me-2"></i>OpenAI & Platform Parameters</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('superadmin.settings.update') }}" method="POST">
                    @csrf

                    <!-- OpenAI Key -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">OpenAI API Key</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-key-fill text-warning"></i></span>
                            <input type="password" name="openai_api_key" class="form-control" placeholder="sk-..." value="{{ $openaiKey ? '••••••••••••••••••••••••' : '' }}">
                        </div>
                        <small class="text-muted d-block mt-1">
                            Stored securely via Laravel encryption. If blank, intelligent local simulation is used.
                        </small>
                    </div>

                    <!-- Model Selection -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Default OpenAI Model</label>
                        <select name="openai_model" class="form-select">
                            <option value="gpt-4o-mini" {{ $openaiModel === 'gpt-4o-mini' ? 'selected' : '' }}>gpt-4o-mini (Recommended - Fast & Cost-Effective)</option>
                            <option value="gpt-4o" {{ $openaiModel === 'gpt-4o' ? 'selected' : '' }}>gpt-4o (High Precision Intelligence)</option>
                            <option value="gpt-4-turbo" {{ $openaiModel === 'gpt-4-turbo' ? 'selected' : '' }}>gpt-4-turbo</option>
                        </select>
                    </div>

                    <!-- Platform Title -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Application Title</label>
                        <input type="text" name="app_title" class="form-control" value="{{ $appTitle }}" required>
                    </div>

                    <!-- Default Daily Limits -->
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Default Daily Email Limit per Account</label>
                        <input type="number" name="default_daily_limit" class="form-control" value="{{ $defaultDailyLimit }}" min="10" max="10000" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check2-circle me-1"></i> Save Platform Settings
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Audit Logs -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-shield-check me-2"></i>Global Platform Audit Logs</h6>
                <span class="badge bg-secondary-subtle text-secondary">{{ $activityLogs->total() }} Total Events</span>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Time</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activityLogs as $log)
                            <tr>
                                <td class="text-secondary small">{{ $log->created_at->format('M d, H:i') }}</td>
                                <td class="small fw-semibold">{{ $log->user->name ?? 'System' }}</td>
                                <td class="small">{{ $log->action }}</td>
                                <td class="small text-muted">{{ $log->ip_address ?? '127.0.0.1' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No audit logs recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($activityLogs->hasPages())
                <div class="card-footer bg-white py-2">
                    {{ $activityLogs->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
