@extends('layouts.superadmin')

@section('title', 'Edit ' . $business->name)
@section('page-title', 'Edit Business: ' . $business->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <form action="{{ route('superadmin.businesses.update', $business->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Business Details -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-building me-2"></i>Business Information</h6>
                    <span class="badge bg-secondary-subtle text-secondary">{{ $business->uuid }}</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Business Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $business->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Website URL</label>
                            <input type="url" name="website" class="form-control" value="{{ old('website', $business->website) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Business Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $business->email) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Contact Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $business->phone) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Account Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active" {{ old('status', $business->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $business->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="suspended" {{ old('status', $business->status) === 'suspended' ? 'selected' : '' }}>Suspended</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Industry</label>
                            <input type="text" name="industry" class="form-control" value="{{ old('industry', $business->industry) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Business Type</label>
                            <input type="text" name="business_type" class="form-control" value="{{ old('business_type', $business->business_type) }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Address</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address', $business->address) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile & AI Targeting Reference -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-robot me-2"></i>AI Scoring Reference & ICP Profile</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Business Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $business->profile->description ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Products and Services</label>
                            <textarea name="products_services" class="form-control" rows="2">{{ old('products_services', $business->profile->products_services ?? '') }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Audience</label>
                            <textarea name="target_audience" class="form-control" rows="2">{{ old('target_audience', $business->profile->target_audience ?? '') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Ideal Customer Profile (ICP)</label>
                            <textarea name="ideal_customer_profile" class="form-control" rows="2">{{ old('ideal_customer_profile', $business->profile->ideal_customer_profile ?? '') }}</textarea>
                        </div>

                        @php
                            $targetInd = is_array($business->profile?->target_industries) ? implode(', ', $business->profile->target_industries) : ($business->profile?->target_industries ?? '');
                            $targetSiz = is_array($business->profile?->target_company_size) ? implode(', ', $business->profile->target_company_size) : ($business->profile?->target_company_size ?? '');
                            $targetCou = is_array($business->profile?->target_countries) ? implode(', ', $business->profile->target_countries) : ($business->profile?->target_countries ?? '');
                        @endphp

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Target Industries (Comma-separated)</label>
                            <input type="text" name="target_industries" class="form-control" value="{{ old('target_industries', $targetInd) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Target Company Size (Comma-separated)</label>
                            <input type="text" name="target_company_size" class="form-control" value="{{ old('target_company_size', $targetSiz) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Target Countries (Comma-separated)</label>
                            <input type="text" name="target_countries" class="form-control" value="{{ old('target_countries', $targetCou) }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-5">
                <a href="{{ route('superadmin.businesses.show', $business->id) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">
                    <i class="bi bi-save me-1"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
