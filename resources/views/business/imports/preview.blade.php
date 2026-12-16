@extends('layouts.business')

@section('title', 'Map Import Columns')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Column Mapping & Preview</h4>
                <p class="text-secondary small mb-0">File: <strong>{{ $fileName }}</strong> ({{ $totalRows }} rows detected)</p>
            </div>
            <a href="{{ route('business.imports.create') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-x-lg me-1"></i> Cancel
            </a>
        </div>

        <form action="{{ route('business.imports.process') }}" method="POST">
            @csrf
            <input type="hidden" name="temp_path" value="{{ $filePath }}">
            <input type="hidden" name="file_name" value="{{ $fileName }}">

            <!-- Column Mapping Card -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-diagram-3 me-2"></i>Map Spreadsheet Columns to CRM Contact Fields</h6>
                </div>
                <div class="card-body">
                    <p class="text-secondary small mb-3">Confirm which columns in your file match the corresponding fields in the CRM database.</p>
                    <div class="row g-3">
                        @php
                            $crmFields = [
                                'name' => ['label' => 'Full Name', 'required' => true],
                                'email' => ['label' => 'Email Address', 'required' => true],
                                'company_name' => ['label' => 'Company Name', 'required' => false],
                                'job_title' => ['label' => 'Job Title', 'required' => false],
                                'industry' => ['label' => 'Industry', 'required' => false],
                                'company_size' => ['label' => 'Company Size', 'required' => false],
                                'website' => ['label' => 'Website URL', 'required' => false],
                                'phone' => ['label' => 'Phone Number', 'required' => false],
                                'country' => ['label' => 'Country', 'required' => false],
                                'state' => ['label' => 'State / Region', 'required' => false],
                                'city' => ['label' => 'City', 'required' => false],
                                'description' => ['label' => 'Description / Overview', 'required' => false],
                                'linkedin_url' => ['label' => 'LinkedIn Profile URL', 'required' => false],
                                'social_media_url' => ['label' => 'Social Media Account URL', 'required' => false],
                                'instagram_url' => ['label' => 'Instagram URL', 'required' => false],
                                'facebook_url' => ['label' => 'Facebook URL', 'required' => false],
                                'tiktok_url' => ['label' => 'TikTok URL', 'required' => false],
                            ];
                        @endphp

                        @foreach($crmFields as $fieldKey => $f)
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded border">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label small fw-bold mb-0">
                                            {{ $f['label'] }}
                                            @if($f['required'])
                                                <span class="text-danger">*</span>
                                            @endif
                                        </label>
                                        <span class="badge bg-secondary-subtle text-secondary" style="font-size: 0.65rem;">CRM Field</span>
                                    </div>
                                    <select name="mapping[{{ $fieldKey }}]" class="form-select form-select-sm" {{ $f['required'] ? 'required' : '' }}>
                                        <option value="">-- Do Not Import / Skip --</option>
                                        @foreach($headers as $header)
                                            @php
                                                $selected = (
                                                    strtolower($header) === strtolower($fieldKey) ||
                                                    strtolower($header) === strtolower($f['label']) ||
                                                    (str_contains(strtolower($header), 'name') && $fieldKey === 'name') ||
                                                    (str_contains(strtolower($header), 'email') && $fieldKey === 'email') ||
                                                    (str_contains(strtolower($header), 'company') && $fieldKey === 'company_name') ||
                                                    (str_contains(strtolower($header), 'title') && $fieldKey === 'job_title') ||
                                                    (str_contains(strtolower($header), 'site') && $fieldKey === 'website') ||
                                                    (str_contains(strtolower($header), 'industr') && $fieldKey === 'industry') ||
                                                    ((str_contains(strtolower($header), 'phone') || str_contains(strtolower($header), 'mobile')) && $fieldKey === 'phone') ||
                                                    (str_contains(strtolower($header), 'linkedin') && $fieldKey === 'linkedin_url') ||
                                                    (str_contains(strtolower($header), 'social') && $fieldKey === 'social_media_url') ||
                                                    (str_contains(strtolower($header), 'insta') && $fieldKey === 'instagram_url') ||
                                                    ((str_contains(strtolower($header), 'facebook') || strtolower($header) === 'fb') && $fieldKey === 'facebook_url') ||
                                                    ((str_contains(strtolower($header), 'tiktok') || str_contains(strtolower($header), 'ticktok')) && $fieldKey === 'tiktok_url')
                                                );
                                            @endphp
                                            <option value="{{ $header }}" {{ $selected ? 'selected' : '' }}>
                                                {{ $header }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Preview Data Sample Table -->
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-eye me-2"></i>First 5 Sample Rows from Uploaded File</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0 small">
                        <thead class="table-light">
                            <tr>
                                @foreach($headers as $h)
                                    <th>{{ $h }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $r)
                                <tr>
                                    @foreach($r as $cell)
                                        <td>{{ $cell }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="d-flex justify-content-end mb-5">
                <button type="submit" class="btn btn-primary px-5 py-2 fw-semibold">
                    <i class="bi bi-check2-all me-1"></i> Start Import Process
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
