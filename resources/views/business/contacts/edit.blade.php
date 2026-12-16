@extends('layouts.business')

@section('title', 'Edit ' . $contact->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Edit Contact: {{ $contact->name }}</h4>
                <p class="text-secondary small mb-0">Update contact and firmographic details.</p>
            </div>
            <a href="{{ route('business.contacts.show', $contact->id) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Cancel
            </a>
        </div>

        <form action="{{ route('business.contacts.update', $contact->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Contact Basic Info -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-person me-2"></i>Contact Details</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Contact Person Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $contact->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $contact->email) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Job Title</label>
                            <input type="text" name="job_title" class="form-control" value="{{ old('job_title', $contact->job_title) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $contact->phone) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">LinkedIn Profile URL</label>
                            <input type="url" name="linkedin_url" class="form-control" value="{{ old('linkedin_url', $contact->linkedin_url) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Social Media Account URL</label>
                            <input type="url" name="social_media_url" class="form-control" value="{{ old('social_media_url', $contact->social_media_url) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Instagram URL</label>
                            <input type="url" name="instagram_url" class="form-control" value="{{ old('instagram_url', $contact->instagram_url) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Facebook URL</label>
                            <input type="url" name="facebook_url" class="form-control" value="{{ old('facebook_url', $contact->facebook_url) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">TikTok URL</label>
                            <input type="url" name="tiktok_url" class="form-control" value="{{ old('tiktok_url', $contact->tiktok_url) }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Company & Firmographic Info -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-building me-2"></i>Company & Firmographics</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Company Name</label>
                            <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $contact->company_name) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Business Website URL</label>
                            <input type="url" name="website" class="form-control" value="{{ old('website', $contact->website) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Industry</label>
                            <input type="text" name="industry" class="form-control" value="{{ old('industry', $contact->industry) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Company Size</label>
                            <select name="company_size" class="form-select">
                                <option value="">Select Company Size</option>
                                <option value="1-10 employees" {{ old('company_size', $contact->company_size) === '1-10 employees' ? 'selected' : '' }}>1-10 employees</option>
                                <option value="11-50 employees" {{ old('company_size', $contact->company_size) === '11-50 employees' ? 'selected' : '' }}>11-50 employees</option>
                                <option value="51-200 employees" {{ old('company_size', $contact->company_size) === '51-200 employees' ? 'selected' : '' }}>51-200 employees</option>
                                <option value="201-500 employees" {{ old('company_size', $contact->company_size) === '201-500 employees' ? 'selected' : '' }}>201-500 employees</option>
                                <option value="501-1000 employees" {{ old('company_size', $contact->company_size) === '501-1000 employees' ? 'selected' : '' }}>501-1000 employees</option>
                                <option value="1000+ employees" {{ old('company_size', $contact->company_size) === '1000+ employees' ? 'selected' : '' }}>1000+ employees</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Contact Status</label>
                            <select name="status" class="form-select" required>
                                <option value="lead" {{ old('status', $contact->status) === 'lead' ? 'selected' : '' }}>Lead</option>
                                <option value="prospect" {{ old('status', $contact->status) === 'prospect' ? 'selected' : '' }}>Prospect</option>
                                <option value="customer" {{ old('status', $contact->status) === 'customer' ? 'selected' : '' }}>Customer</option>
                                <option value="unsubscribed" {{ old('status', $contact->status) === 'unsubscribed' ? 'selected' : '' }}>Unsubscribed</option>
                                <option value="bounced" {{ old('status', $contact->status) === 'bounced' ? 'selected' : '' }}>Bounced</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Country</label>
                            <input type="text" name="country" class="form-control" value="{{ old('country', $contact->country) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">State / Region</label>
                            <input type="text" name="state" class="form-control" value="{{ old('state', $contact->state) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">City</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $contact->city) }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Company Description</label>
                            <textarea name="description" class="form-control" rows="2">{{ old('description', $contact->description) }}</textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Additional Information</label>
                            <textarea name="additional_info" class="form-control" rows="2">{{ old('additional_info', $contact->additional_info) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="d-flex justify-content-end mb-5">
                <button type="submit" class="btn btn-primary px-5 py-2 fw-semibold">
                    <i class="bi bi-save me-1"></i> Update Contact
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
