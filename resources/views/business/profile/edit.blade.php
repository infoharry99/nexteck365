@extends('layouts.business')

@section('title', 'Business Profile')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card mb-4 border-primary border-opacity-25 bg-primary bg-opacity-10">
            <div class="card-body p-4 d-flex align-items-center gap-3">
                <div class="bg-primary text-white p-3 rounded-circle">
                    <i class="bi bi-robot fs-2"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-1">AI Lead Scoring Ground Truth Profile</h5>
                    <p class="text-secondary small mb-0">
                        This profile is directly referenced by the OpenAI intelligence engine to evaluate and score every contact in your database. Keep it detailed and accurate to maximize qualification quality.
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('business.profile.update') }}" method="POST">
            @csrf

            <!-- Card 1: Business Identity -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-building me-2"></i>Business Identity</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Business Name <span class="text-danger">*</span></label>
                            <input type="text" name="business_name" class="form-control" value="{{ old('business_name', $business->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Website URL</label>
                            <input type="url" name="website" class="form-control" value="{{ old('website', $business->website) }}" placeholder="https://yourcompany.com">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Primary Industry <span class="text-danger">*</span></label>
                            <input type="text" name="industry" class="form-control" value="{{ old('industry', $profile->industry ?? $business->industry) }}" placeholder="e.g. Cloud Infrastructure, FinTech" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Business Model / Type</label>
                            <input type="text" name="business_type" class="form-control" value="{{ old('business_type', $profile->business_type ?? $business->business_type) }}" placeholder="e.g. B2B SaaS, Agency, Managed Services">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Category</label>
                            <input type="text" name="category" class="form-control" value="{{ old('category', $profile->category ?? $business->business_category) }}" placeholder="e.g. Technology, Marketing">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Core Offerings & Value Proposition -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-box-seam me-2"></i>Offerings & Value Proposition</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Business Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Describe what your business does, your unique edge, and the problems you solve..." required>{{ old('description', $profile->description) }}</textarea>
                            <small class="text-muted">Used by AI to understand your mission and differentiation.</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Products and Services <span class="text-danger">*</span></label>
                            <textarea name="products_services" class="form-control" rows="2" placeholder="List your key products and deliverable services (e.g. Cloud Cost Audit, 24/7 SRE, Outbound Infrastructure)..." required>{{ old('products_services', $profile->products_services) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Target Audience & ICP -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-bullseye me-2"></i>Target Audience & Ideal Customer Profile (ICP)</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Audience & Buyer Personas <span class="text-danger">*</span></label>
                            <textarea name="target_audience" class="form-control" rows="3" placeholder="Who buys from you? (e.g. CTOs, VP of Engineering, Heads of Infrastructure, Chief Revenue Officers)" required>{{ old('target_audience', $profile->target_audience) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Ideal Customer Profile (ICP) Definition <span class="text-danger">*</span></label>
                            <textarea name="ideal_customer_profile" class="form-control" rows="3" placeholder="What companies are your sweet spot? (e.g. B2B SaaS companies with 50-500 employees spending $20k+/mo on cloud hosting)" required>{{ old('ideal_customer_profile', $profile->ideal_customer_profile) }}</textarea>
                        </div>

                        @php
                            $targetInd = is_array($profile->target_industries) ? implode(', ', $profile->target_industries) : ($profile->target_industries ?? '');
                            $targetSiz = is_array($profile->target_company_size) ? implode(', ', $profile->target_company_size) : ($profile->target_company_size ?? '');
                            $targetCou = is_array($profile->target_countries) ? implode(', ', $profile->target_countries) : ($profile->target_countries ?? '');
                            $targetLoc = is_array($profile->target_locations) ? implode(', ', $profile->target_locations) : ($profile->target_locations ?? '');
                        @endphp

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Industries (Comma-separated)</label>
                            <input type="text" name="target_industries" class="form-control" value="{{ old('target_industries', $targetInd) }}" placeholder="FinTech, HealthTech, E-commerce, SaaS">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Company Size (Comma-separated)</label>
                            <input type="text" name="target_company_size" class="form-control" value="{{ old('target_company_size', $targetSiz) }}" placeholder="11-50, 51-200, 201-500">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Countries (Comma-separated)</label>
                            <input type="text" name="target_countries" class="form-control" value="{{ old('target_countries', $targetCou) }}" placeholder="United States, Canada, United Kingdom">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Locations / States / Cities</label>
                            <input type="text" name="target_locations" class="form-control" value="{{ old('target_locations', $targetLoc) }}" placeholder="California, New York, Texas, London">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            @unless(Auth::user()->isBusinessViewer())
            <div class="d-flex justify-content-end mb-5">
                <button type="submit" class="btn btn-primary px-5 py-2 fw-semibold shadow-sm">
                    <i class="bi bi-check-circle-fill me-2"></i> Save Business Profile & Update AI Engine
                </button>
            </div>
            @endunless
        </form>
    </div>
</div>
@endsection
