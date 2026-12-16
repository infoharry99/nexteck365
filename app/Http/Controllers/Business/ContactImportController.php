<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\ContactImport;
use App\Services\ContactImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ContactImportController extends Controller
{
    protected ContactImportService $importService;

    public function __construct(ContactImportService $importService)
    {
        $this->importService = $importService;
    }

    public function index()
    {
        $businessId = Auth::user()->business_id;
        $imports = ContactImport::where('business_id', $businessId)->latest()->paginate(15);

        return view('business.imports.index', compact('imports'));
    }

    public function create()
    {
        return view('business.imports.create');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls|max:10240',
        ]);

        $file = $request->file('file');
        $storedPath = $file->store('temp_imports');

        $previewData = $this->importService->previewFile($file);

        return view('business.imports.preview', [
            'filePath' => $storedPath,
            'fileName' => $file->getClientOriginalName(),
            'headers' => $previewData['headers'],
            'rows' => $previewData['rows'],
            'totalRows' => $previewData['total_rows'],
        ]);
    }

    public function process(Request $request)
    {
        $request->validate([
            'temp_path' => 'required|string',
            'file_name' => 'required|string',
            'mapping' => 'required|array',
        ]);

        $filePath = Storage::path($request->temp_path);
        if (!file_exists($filePath)) {
            $filePath = storage_path('app/' . $request->temp_path);
        }
        if (!file_exists($filePath)) {
            $filePath = storage_path('app/private/' . $request->temp_path);
        }

        if (!file_exists($filePath)) {
            return redirect()->route('business.imports.create')->with('error', 'Uploaded import file session expired. Please re-upload.');
        }

        $uploadedFile = new \Illuminate\Http\UploadedFile(
            $filePath,
            $request->file_name,
            mime_content_type($filePath),
            null,
            true
        );

        $businessId = Auth::user()->business_id;
        $importRecord = $this->importService->processImport(
            $businessId,
            $uploadedFile,
            $request->mapping,
            Auth::id()
        );

        // Delete temporary file
        @unlink($filePath);

        return redirect()->route('business.imports.index')->with(
            'success',
            "Import finished! {$importRecord->imported_rows} contacts imported, {$importRecord->duplicate_rows} duplicates skipped, {$importRecord->invalid_rows} invalid rows."
        );
    }
}
