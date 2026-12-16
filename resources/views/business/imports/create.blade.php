@extends('layouts.business')

@section('title', 'Import Contacts File')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Import Contacts File</h4>
                <p class="text-secondary small mb-0">Upload a CSV or Excel (.xlsx, .xls) file containing your B2B contacts.</p>
            </div>
            <a href="{{ route('business.imports.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> View Imports History
            </a>
        </div>

        <div class="card mb-4">
            <div class="card-body p-4">
                <form action="{{ route('business.imports.preview') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4 text-center border-2 border-dashed p-5 rounded-3 bg-light">
                        <i class="bi bi-cloud-arrow-up display-3 text-primary mb-3 d-block"></i>
                        <h5 class="fw-bold mb-1">Select CSV or Excel Spreadsheet</h5>
                        <p class="text-secondary small mb-3">Supported formats: .csv, .xlsx, .xls (Up to 10MB)</p>

                        <div class="col-md-6 mx-auto">
                            <input type="file" name="file" class="form-control" accept=".csv,.xlsx,.xls" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-secondary small">
                            <i class="bi bi-info-circle me-1"></i> You will be able to review column mappings on the next screen.
                        </div>
                        <button type="submit" class="btn btn-primary px-4 py-2">
                            Next: Preview & Map Columns <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sample CSV Format Guide -->
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-table me-2"></i>Recommended Column Headers</h6>
            </div>
            <div class="card-body">
                <p class="text-secondary small mb-3">Our intelligent importer will automatically recognize common variations of these column names:</p>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm small text-secondary">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Company</th>
                                <th>Job Title</th>
                                <th>Industry</th>
                                <th>Website</th>
                                <th>Country</th>
                                <th>Social Media URL</th>
                                <th>Instagram</th>
                                <th>Facebook</th>
                                <th>TikTok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Marcus Vance</td>
                                <td>marcus@payflow.com</td>
                                <td>+1 555-0192</td>
                                <td>PayFlow Global</td>
                                <td>VP Engineering</td>
                                <td>FinTech</td>
                                <td>https://payflow.com</td>
                                <td>United States</td>
                                <td>https://x.com/payflow</td>
                                <td>https://instagram.com/payflow</td>
                                <td>https://facebook.com/payflow</td>
                                <td>https://tiktok.com/@payflow</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
