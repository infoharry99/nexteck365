@extends('layouts.business')

@section('title', 'Create Outreach Campaign')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Create Outreach Campaign</h4>
                <p class="text-secondary small mb-0">Set up a high-converting automated 4-touch sequence for AI-qualified leads.</p>
            </div>
            <a href="{{ route('business.campaigns.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Cancel
            </a>
        </div>

        <form action="{{ route('business.campaigns.store') }}" method="POST">
            @csrf

            <!-- Campaign Identity -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-flag me-2"></i>Campaign Objective & Sender</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Campaign Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Q1 FinTech Cloud Optimization" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Sending Email Account <span class="text-danger">*</span></label>
                            <select name="email_account_id" class="form-select" required>
                                <option value="">-- Select Connected Sending Account --</option>
                                @foreach($emailAccounts as $acc)
                                    <option value="{{ $acc->id }}" {{ old('email_account_id') == $acc->id ? 'selected' : '' }}>
                                        {{ $acc->name }} ({{ $acc->sending_email }})
                                    </option>
                                @endforeach
                            </select>
                            @if($emailAccounts->isEmpty())
                                <small class="text-danger d-block mt-1">
                                    No email account found. <a href="{{ route('business.accounts.create') }}">Connect an SMTP/SES account</a> first.
                                </small>
                            @endif
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Campaign Objective <span class="text-danger">*</span></label>
                            <input type="text" name="objective" class="form-control" placeholder="e.g. Book 15-minute introductory discovery calls for cloud cost reduction audit" value="{{ old('objective') }}" required>
                            <small class="text-muted">Used by OpenAI to tailor personalized email copy.</small>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Internal Notes / Description</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Optional background notes for this campaign...">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lead Qualification Criteria -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-funnel me-2"></i>Contact Enrollment & AI Qualification Filters</h6>
                </div>
                <div class="card-body">
                    <p class="text-secondary small mb-3">
                        Contacts matching these filters will automatically be enrolled into the automated 4-touch sequence. Personal emails and suppressed recipients are automatically excluded.
                    </p>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Minimum AI Lead Score (0 - 100)</label>
                            <input type="number" name="min_lead_score" class="form-control" min="0" max="100" value="{{ old('min_lead_score', 60) }}" required>
                            <small class="text-muted">Recommended: 60+ (Warm & Hot leads only)</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Maximum AI Lead Score</label>
                            <input type="number" name="max_lead_score" class="form-control" min="0" max="100" value="{{ old('max_lead_score', 100) }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold d-block">Target AI Lead Categories</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="lead_categories[]" value="Hot" id="catHot" checked>
                                <label class="form-check-label small" for="catHot">🔥 Hot Leads (80-100)</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="lead_categories[]" value="Warm" id="catWarm" checked>
                                <label class="form-check-label small" for="catWarm">⚡ Warm Leads (60-79)</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="lead_categories[]" value="Medium" id="catMed">
                                <label class="form-check-label small" for="catMed">💡 Medium Leads (40-59)</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Industries (Optional)</label>
                            <select name="target_industries[]" class="form-select form-select-sm" multiple size="4">
                                @foreach($industries as $ind)
                                    <option value="{{ $ind }}">{{ $ind }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Hold Ctrl/Cmd to select multiple. Leave blank for all.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Countries (Optional)</label>
                            <select name="target_countries[]" class="form-select form-select-sm" multiple size="4">
                                @foreach($countries as $cnt)
                                    <option value="{{ $cnt }}">{{ $cnt }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Leave blank for all countries.</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="d-flex justify-content-end mb-5">
                <button type="submit" class="btn btn-primary px-5 py-2 fw-semibold shadow-sm">
                    Create Campaign & Proceed to Sequence Builder <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
