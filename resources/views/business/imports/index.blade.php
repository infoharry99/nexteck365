@extends('layouts.business')

@section('title', 'Contact Imports')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Contact Imports</h4>
        <p class="text-secondary small mb-0">Import contacts from CSV or Excel (.xlsx) files with intelligent column mapping and duplicate detection.</p>
    </div>
    <a href="{{ route('business.imports.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-cloud-arrow-up-fill me-1"></i> New Import
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Filename</th>
                    <th>Total Records</th>
                    <th>Imported</th>
                    <th>Duplicates</th>
                    <th>Invalid</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($imports as $import)
                    <tr>
                        <td>
                            <div class="fw-bold text-dark"><i class="bi bi-file-earmark-spreadsheet text-success me-2"></i>{{ $import->filename }}</div>
                            <small class="text-muted">Import #{{ $import->id }}</small>
                        </td>
                        <td><span class="badge bg-secondary-subtle text-secondary fs-6">{{ $import->total_rows }}</span></td>
                        <td><span class="badge bg-success-subtle text-success fs-6">{{ $import->imported_rows }}</span></td>
                        <td><span class="badge bg-warning-subtle text-warning fs-6">{{ $import->duplicate_rows }}</span></td>
                        <td><span class="badge bg-danger-subtle text-danger fs-6">{{ $import->invalid_rows }}</span></td>
                        <td>
                            <span class="badge bg-{{ $import->status === 'completed' ? 'success' : ($import->status === 'processing' ? 'info' : 'danger') }} text-capitalize">
                                {{ $import->status }}
                            </span>
                        </td>
                        <td class="text-secondary small">
                            {{ $import->created_at->format('M d, Y H:i') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-file-earmark-spreadsheet fs-1 d-block mb-2 text-secondary opacity-50"></i>
                            No contact imports processed yet.
                            <div class="mt-2">
                                <a href="{{ route('business.imports.create') }}" class="btn btn-sm btn-primary">Start Your First Import</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($imports->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $imports->links() }}
        </div>
    @endif
</div>
@endsection
