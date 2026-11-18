@extends('layouts.superadmin')

@section('title', 'Register New Business')
@section('page-title', 'Register New Business')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <form action="{{ route('superadmin.businesses.store') }}" method="POST">
            @csrf

            <!-- Card 1: Core Business Information -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-building me-2"></i>1. Core Business Information</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Business Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Acme Cloud Corp" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Website URL</label>
                            <input type="url" name="website" class="form-control" placeholder="https://acmecloud.com" value="{{ old('website') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Business Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="contact@acmecloud.com" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Contact Phone</label>
                            <input type="text" name="phone" class="form-control" placeholder="+1 (555) 000-0000" value="{{ old('phone') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Industry <span class="text-danger">*</span></label>
                            <input type="text" name="industry" class="form-control" placeholder="e.g. Cloud Infrastructure, FinTech" value="{{ old('industry') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Business Type</label>
                            <input type="text" name="business_type" class="form-control" placeholder="e.g. B2B SaaS, Agency, IT Services" value="{{ old('business_type') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Business Category</label>
                            <input type="text" name="business_category" class="form-control" placeholder="e.g. Software, Financial Services" value="{{ old('business_category') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Company Address</label>
                            <textarea name="address" class="form-control" rows="2" placeholder="Street Address, City, State, Country">{{ old('address') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: AI Lead Scoring Reference Profile -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-robot me-2"></i>2. Business Profile (Reference for AI Lead Scoring)</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Business Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Provide a detailed summary of what the business does and value delivered...">{{ old('description') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Products and Services</label>
                            <textarea name="products_services" class="form-control" rows="2" placeholder="List core offerings (e.g. Cloud Audits, Managed Kubernetes, 24/7 SRE)">{{ old('products_services') }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Audience</label>
                            <textarea name="target_audience" class="form-control" rows="2" placeholder="e.g. CTOs, VP Engineering, DevOps Leads, Heads of IT">{{ old('target_audience') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Ideal Customer Profile (ICP)</label>
                            <textarea name="ideal_customer_profile" class="form-control" rows="2" placeholder="e.g. Series B-D companies spending $20k+/mo on AWS needing cost optimization">{{ old('ideal_customer_profile') }}</textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Target Industries (Comma-separated)</label>
                            <input type="text" name="target_industries" class="form-control" placeholder="FinTech, HealthTech, E-commerce" value="{{ old('target_industries') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Target Company Size (Comma-separated)</label>
                            <input type="text" name="target_company_size" class="form-control" placeholder="50-200, 201-500, 500-1000" value="{{ old('target_company_size') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Target Countries (Comma-separated)</label>
                            <input type="text" name="target_countries" class="form-control" placeholder="United States, Canada, UK" value="{{ old('target_countries') }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Business Administrator Account -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-person-badge me-2"></i>3. Business Administrator Account</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Admin Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="admin_name" class="form-control" placeholder="Jane Doe" value="{{ old('admin_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Admin Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="admin_email" class="form-control" placeholder="jane@acmecloud.com" value="{{ old('admin_email') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Admin Mobile Number</label>
                            <input type="text" name="admin_phone" class="form-control" placeholder="+1 (555) 123-4567" value="{{ old('admin_phone') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Initial Password <span class="text-danger">*</span></label>
                            <input type="password" name="admin_password" class="form-control" placeholder="Minimum 8 characters" value="password123" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="d-flex justify-content-between align-items-center mb-5">
                <a href="{{ route('superadmin.businesses.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back to Business List
                </a>
                <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">
                    <i class="bi bi-check2-circle me-1"></i> Register Business & Provision Tenant
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
