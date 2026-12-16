<?php

namespace App\Services;

use App\Models\Contact;
use App\Models\ContactImport;
use App\Models\SuppressionList;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ContactImportService
{
    protected array $personalEmailDomains = [
        'gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 'icloud.com',
        'aol.com', 'live.com', 'msn.com', 'yandex.com', 'zoho.com', 'protonmail.com'
    ];

    /**
     * Preview import file and identify columns.
     */
    public function previewFile(UploadedFile $file): array
    {
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, false);

        if (empty($rows)) {
            return [
                'headers' => [],
                'rows' => [],
                'total_rows' => 0,
            ];
        }

        $headers = array_filter(array_map('trim', array_shift($rows)));
        $previewRows = array_slice($rows, 0, 5);

        return [
            'headers' => array_values($headers),
            'rows' => $previewRows,
            'total_rows' => count($rows),
        ];
    }

    /**
     * Process full import with column mappings.
     */
    public function processImport(int $businessId, UploadedFile $file, array $columnMapping, ?int $userId = null): ContactImport
    {
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $allRows = $sheet->toArray(null, true, true, false);

        $headers = array_map('trim', array_shift($allRows));

        $totalRows = count($allRows);
        $imported = 0;
        $duplicates = 0;
        $invalid = 0;
        $suppressed = 0;
        $errors = [];

        // Preload existing emails for fast deduplication
        $existingEmails = Contact::where('business_id', $businessId)->pluck('email')->map(fn($e) => strtolower(trim($e)))->flip()->all();
        $suppressionEmails = SuppressionList::where(function ($q) use ($businessId) {
            $q->where('business_id', $businessId)->orWhereNull('business_id');
        })->pluck('email')->map(fn($e) => strtolower(trim($e)))->flip()->all();

        $importRecord = ContactImport::create([
            'business_id' => $businessId,
            'filename' => $file->getClientOriginalName(),
            'total_rows' => $totalRows,
            'imported_rows' => 0,
            'duplicate_rows' => 0,
            'invalid_rows' => 0,
            'status' => 'processing',
            'created_by' => $userId,
        ]);

        DB::beginTransaction();
        try {
            foreach ($allRows as $index => $row) {
                $rowNumber = $index + 2;
                $rowData = [];
                foreach ($headers as $colIdx => $header) {
                    $rowData[$header] = $row[$colIdx] ?? null;
                }

                // Map row data using provided mapping
                $contactData = [
                    'business_id' => $businessId,
                    'name' => $this->getMappedValue($rowData, $columnMapping, 'name') ?? 'Unknown Contact',
                    'company_name' => $this->getMappedValue($rowData, $columnMapping, 'company_name'),
                    'email' => strtolower(trim($this->getMappedValue($rowData, $columnMapping, 'email') ?? '')),
                    'phone' => $this->getMappedValue($rowData, $columnMapping, 'phone'),
                    'website' => $this->getMappedValue($rowData, $columnMapping, 'website'),
                    'description' => $this->getMappedValue($rowData, $columnMapping, 'description'),
                    'industry' => $this->getMappedValue($rowData, $columnMapping, 'industry'),
                    'company_size' => $this->getMappedValue($rowData, $columnMapping, 'company_size'),
                    'country' => $this->getMappedValue($rowData, $columnMapping, 'country'),
                    'state' => $this->getMappedValue($rowData, $columnMapping, 'state'),
                    'city' => $this->getMappedValue($rowData, $columnMapping, 'city'),
                    'linkedin_url' => $this->getMappedValue($rowData, $columnMapping, 'linkedin_url'),
                    'social_media_url' => $this->getMappedValue($rowData, $columnMapping, 'social_media_url'),
                    'instagram_url' => $this->getMappedValue($rowData, $columnMapping, 'instagram_url'),
                    'facebook_url' => $this->getMappedValue($rowData, $columnMapping, 'facebook_url'),
                    'tiktok_url' => $this->getMappedValue($rowData, $columnMapping, 'tiktok_url'),
                    'job_title' => $this->getMappedValue($rowData, $columnMapping, 'job_title'),
                    'status' => 'lead',
                ];

                // Validate email
                if (empty($contactData['email']) || !filter_var($contactData['email'], FILTER_VALIDATE_EMAIL)) {
                    $invalid++;
                    if (count($errors) < 10) {
                        $errors[] = "Row {$rowNumber}: Missing or invalid email address.";
                    }
                    continue;
                }

                // Check suppression
                if (isset($suppressionEmails[$contactData['email']])) {
                    $suppressed++;
                    continue;
                }

                // Check duplicate
                if (isset($existingEmails[$contactData['email']])) {
                    $duplicates++;
                    continue;
                }

                // Check personal email
                $domain = substr(strrchr($contactData['email'], "@"), 1);
                $contactData['is_personal_email'] = in_array($domain, $this->personalEmailDomains);

                Contact::create($contactData);
                $existingEmails[$contactData['email']] = true;
                $imported++;
            }

            $importRecord->update([
                'imported_rows' => $imported,
                'duplicate_rows' => $duplicates,
                'invalid_rows' => $invalid,
                'status' => 'completed',
                'summary' => [
                    'imported' => $imported,
                    'duplicates' => $duplicates,
                    'invalid' => $invalid,
                    'suppressed' => $suppressed,
                    'sample_errors' => $errors,
                ],
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $importRecord->update([
                'status' => 'failed',
                'summary' => ['error' => $e->getMessage()],
            ]);
        }

        return $importRecord;
    }

    protected function getMappedValue(array $rowData, array $columnMapping, string $field): ?string
    {
        $mappedHeader = $columnMapping[$field] ?? null;
        if ($mappedHeader && isset($rowData[$mappedHeader])) {
            $val = trim((string) $rowData[$mappedHeader]);
            return $val !== '' ? $val : null;
        }

        // Auto fallback check
        foreach ($rowData as $header => $val) {
            if (strtolower(trim($header)) === strtolower($field)) {
                $valStr = trim((string) $val);
                return $valStr !== '' ? $valStr : null;
            }
        }

        return null;
    }
}
