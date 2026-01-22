<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class OCRService
{
    /**
     * Extract data from invoice image
     * 
     * This is a placeholder implementation.
     * In production, integrate with OCR service like:
     * - Google Cloud Vision API
     * - AWS Textract
     * - Tesseract OCR
     * - OCR.space API
     */
    public function extractInvoiceData(UploadedFile $file): array
    {
        // Save file temporarily
        $path = $file->store('temp/invoices', 'local');
        $fullPath = Storage::path($path);

        try {
            Log::info("OCR processing: {$fullPath}");

            // Check if OCR is enabled and which provider to use
            $ocrProvider = config('services.ocr.provider', 'none');
            $ocrEnabled = config('services.ocr.enabled', false);

            if (!$ocrEnabled || $ocrProvider === 'none') {
                Log::warning("OCR is disabled or not configured. Returning empty structure.");
                return $this->getEmptyExtractedStructure();
            }

            // Route to appropriate OCR provider
            $extracted = match($ocrProvider) {
                'google_vision' => $this->extractWithGoogleVision($fullPath),
                'aws_textract' => $this->extractWithAWSTextract($fullPath),
                'tesseract' => $this->extractWithTesseract($fullPath),
                'ocr_space' => $this->extractWithOCRSpace($fullPath),
                default => $this->getEmptyExtractedStructure(),
            };

            // Cleanup
            Storage::delete($path);

            return $extracted;

        } catch (\Exception $e) {
            Log::error("OCR Error: " . $e->getMessage());
            Storage::delete($path);
            throw $e;
        }
    }

    /**
     * Validate extracted invoice data
     * Note: OCR is not 100% accurate, so validation is lenient
     */
    public function validateExtractedData(array $data): array
    {
        $errors = [];
        $warnings = [];

        // These are warnings, not errors - OCR data can still be useful even if incomplete
        if (empty($data['invoice_number'])) {
            $warnings[] = 'Invoice number not found';
        }

        if (empty($data['total_amount'])) {
            $warnings[] = 'Total amount not found';
        }

        if (empty($data['date'])) {
            $warnings[] = 'Invoice date not found';
        }

        // Only return errors if we got absolutely nothing useful
        if (empty($data['raw_text']) || strlen($data['raw_text']) < 10) {
            $errors[] = 'No text extracted from image';
        }

        return [
            'valid' => empty($errors), // Valid if we got some text, even if incomplete
            'errors' => $errors,
            'warnings' => $warnings,
        ];
    }

    /**
     * Match extracted supplier name with database
     */
    public function matchSupplier(string $supplierName): ?\App\Models\Supplier
    {
        if (empty($supplierName) || strlen($supplierName) < 3) {
            return null;
        }

        // Clean supplier name
        $supplierName = trim($supplierName);
        
        // Try exact match first
        $supplier = \App\Models\Supplier::where('name', $supplierName)
            ->where('is_active', true)
            ->first();

        if ($supplier) {
            return $supplier;
        }

        // Try case-insensitive match
        $supplier = \App\Models\Supplier::whereRaw('LOWER(name) = ?', [strtolower($supplierName)])
            ->where('is_active', true)
            ->first();

        if ($supplier) {
            return $supplier;
        }

        // Try partial match (at least 50% of name matches)
        $suppliers = \App\Models\Supplier::where('is_active', true)->get();
        foreach ($suppliers as $s) {
            similar_text(strtolower($supplierName), strtolower($s->name), $percent);
            if ($percent >= 70) { // 70% similarity threshold
                return $s;
            }
        }

        // Try LIKE match as last resort
        $supplier = \App\Models\Supplier::where('name', 'LIKE', "%{$supplierName}%")
            ->where('is_active', true)
            ->first();

        return $supplier;
    }

    /**
     * Process invoice with OCR
     */
    public function processInvoice(UploadedFile $file, ?int $supplierId = null): array
    {
        // Extract data
        $extracted = $this->extractInvoiceData($file);
        
        // Validate (lenient - OCR doesn't need to be perfect)
        $validation = $this->validateExtractedData($extracted);
        
        // Even if validation has warnings, we still return success if we got some text
        // User can manually correct any missing data
        $hasUsefulData = !empty($extracted['raw_text']) && strlen($extracted['raw_text']) > 10;
        
        if (!$validation['valid'] && !$hasUsefulData) {
            return [
                'success' => false,
                'errors' => $validation['errors'],
                'warnings' => $validation['warnings'] ?? [],
                'data' => $extracted,
            ];
        }

        // Match supplier if not provided
        if (!$supplierId && !empty($extracted['supplier_name'])) {
            $supplier = $this->matchSupplier($extracted['supplier_name']);
            if ($supplier) {
                $supplierId = $supplier->id;
            }
        }

        return [
            'success' => true,
            'data' => $extracted,
            'supplier_id' => $supplierId,
            'warnings' => $validation['warnings'] ?? [],
        ];
    }

    /**
     * Get empty extracted structure
     */
    private function getEmptyExtractedStructure(): array
    {
        return [
            'invoice_number' => null,
            'supplier_name' => null,
            'date' => null,
            'due_date' => null,
            'total_amount' => null,
            'items' => [],
            'raw_text' => '',
        ];
    }

    /**
     * Extract with Google Cloud Vision API
     */
    private function extractWithGoogleVision(string $filePath): array
    {
        // TODO: Implement Google Cloud Vision API integration
        Log::info("Google Vision OCR not yet implemented");
        return $this->getEmptyExtractedStructure();
    }

    /**
     * Extract with AWS Textract
     */
    private function extractWithAWSTextract(string $filePath): array
    {
        // TODO: Implement AWS Textract integration
        Log::info("AWS Textract OCR not yet implemented");
        return $this->getEmptyExtractedStructure();
    }

    /**
     * Extract with Tesseract OCR
     */
    private function extractWithTesseract(string $filePath): array
    {
        // TODO: Implement Tesseract OCR integration
        Log::info("Tesseract OCR not yet implemented");
        return $this->getEmptyExtractedStructure();
    }

    /**
     * Extract with OCR.space API
     */
    private function extractWithOCRSpace(string $filePath): array
    {
        try {
            $apiKey = config('services.ocr.ocr_space.api_key');
            $apiUrl = config('services.ocr.ocr_space.api_url', 'https://api.ocr.space/parse/image');
            
            if (empty($apiKey)) {
                Log::warning("OCR.space API key not configured");
                return $this->getEmptyExtractedStructure();
            }

            // Check if file exists
            if (!file_exists($filePath)) {
                Log::error("OCR file not found: {$filePath}");
                return $this->getEmptyExtractedStructure();
            }

            // Prepare file for upload
            $fileContent = file_get_contents($filePath);
            $base64Image = base64_encode($fileContent);
            $fileName = basename($filePath);

            // Make API request
            $response = Http::asForm()->post($apiUrl, [
                'apikey' => $apiKey,
                'base64Image' => 'data:image/jpeg;base64,' . $base64Image,
                'language' => 'ind', // Indonesian
                'isOverlayRequired' => false,
                'detectOrientation' => true,
                'scale' => true,
                'OCREngine' => 2, // Use OCR Engine 2 for better accuracy
            ]);

            if (!$response->successful()) {
                Log::error("OCR.space API error: " . $response->body());
                return $this->getEmptyExtractedStructure();
            }

            $result = $response->json();
            
            if (!isset($result['ParsedResults']) || empty($result['ParsedResults'])) {
                Log::warning("OCR.space returned no parsed results");
                return $this->getEmptyExtractedStructure();
            }

            // Get extracted text
            $parsedText = $result['ParsedResults'][0]['ParsedText'] ?? '';
            
            if (empty($parsedText)) {
                Log::warning("OCR.space returned empty text");
                return $this->getEmptyExtractedStructure();
            }

            Log::info("OCR.space extracted text length: " . strlen($parsedText));

            // Parse the extracted text to find invoice data
            return $this->parseInvoiceText($parsedText);

        } catch (\Exception $e) {
            Log::error("OCR.space error: " . $e->getMessage());
            return $this->getEmptyExtractedStructure();
        }
    }

    /**
     * Parse extracted text to find invoice data
     */
    private function parseInvoiceText(string $text): array
    {
        $extracted = $this->getEmptyExtractedStructure();
        $extracted['raw_text'] = $text;

        // Normalize text - remove extra whitespace
        $text = preg_replace('/\s+/', ' ', $text);
        $text = trim($text);

        // Extract invoice number (patterns: INV-xxx, No: xxx, Nomor: xxx, etc.)
        $invoiceNumberPatterns = [
            '/invoice\s*[#:]?\s*([A-Z0-9\-]+)/i',
            '/no\s*[#:]?\s*([A-Z0-9\-]+)/i',
            '/nomor\s*[#:]?\s*([A-Z0-9\-]+)/i',
            '/inv[\.\s]*([A-Z0-9\-]+)/i',
            '/([A-Z]{2,}\d{4,}[A-Z0-9\-]*)/', // Pattern like INV20240122001
        ];

        foreach ($invoiceNumberPatterns as $pattern) {
            if (preg_match($pattern, $text, $matches)) {
                $extracted['invoice_number'] = trim($matches[1]);
                break;
            }
        }

        // Extract supplier name (usually at the top of invoice)
        $lines = explode("\n", $text);
        if (count($lines) > 0) {
            // First few lines often contain supplier name
            for ($i = 0; $i < min(5, count($lines)); $i++) {
                $line = trim($lines[$i]);
                // Skip if line looks like address, phone, or other metadata
                if (strlen($line) > 5 && 
                    !preg_match('/\d{4,}/', $line) && // Not a long number
                    !preg_match('/@/', $line) && // Not email
                    !preg_match('/\d{2}[\/\-]\d{2}[\/\-]\d{4}/', $line) // Not date
                ) {
                    $extracted['supplier_name'] = $line;
                    break;
                }
            }
        }

        // Extract dates (Indonesian date formats)
        $datePatterns = [
            '/tanggal\s*[:\s]*\s*(\d{2}[\/\-]\d{2}[\/\-]\d{4})/i', // "Tanggal: DD/MM/YYYY"
            '/tgl\s*[:\s]*\s*(\d{2}[\/\-]\d{2}[\/\-]\d{4})/i', // "Tgl: DD/MM/YYYY"
            '/date\s*[:\s]*\s*(\d{2}[\/\-]\d{2}[\/\-]\d{4})/i', // "Date: DD/MM/YYYY"
            '/(\d{2}[\/\-]\d{2}[\/\-]\d{4})/', // DD/MM/YYYY or DD-MM-YYYY
            '/(\d{4}[\/\-]\d{2}[\/\-]\d{2})/', // YYYY/MM/DD or YYYY-MM-DD
            '/(\d{1,2}\s+(januari|februari|maret|april|mei|juni|juli|agustus|september|oktober|november|desember)\s+\d{4})/i',
        ];

        $dates = [];
        foreach ($datePatterns as $pattern) {
            if (preg_match_all($pattern, $text, $matches)) {
                foreach ($matches[1] as $dateStr) {
                    try {
                        // Try to parse as DD/MM/YYYY first (Indonesian format)
                        if (preg_match('/^(\d{2})[\/\-](\d{2})[\/\-](\d{4})$/', $dateStr, $dateParts)) {
                            $day = (int) $dateParts[1];
                            $month = (int) $dateParts[2];
                            $year = (int) $dateParts[3];
                            
                            // Validate date
                            if ($day >= 1 && $day <= 31 && $month >= 1 && $month <= 12 && $year >= 2000 && $year <= 2100) {
                                $date = Carbon::createFromDate($year, $month, $day);
                                $dates[] = $date;
                            }
                        } else {
                            $date = Carbon::parse($dateStr);
                            $dates[] = $date;
                        }
                    } catch (\Exception $e) {
                        // Skip invalid dates
                    }
                }
            }
        }

        // Remove duplicates and sort
        $dates = array_unique(array_map(fn($d) => $d->format('Y-m-d'), $dates));
        $dates = array_map(fn($d) => Carbon::parse($d), $dates);
        usort($dates, fn($a, $b) => $a->timestamp <=> $b->timestamp);

        if (!empty($dates)) {
            // First date is usually invoice date
            $extracted['date'] = $dates[0]->format('Y-m-d');
            
            // Second date might be due date (if it's after invoice date)
            if (count($dates) > 1 && $dates[1]->gt($dates[0])) {
                $extracted['due_date'] = $dates[1]->format('Y-m-d');
            }
        }

        // Extract total amount (patterns: Total, Jumlah, Rp, etc.)
        $amountPatterns = [
            '/total\s*(?:bayar|pembayaran)?\s*[:\s]*\s*rp\s*[\.\s]*(\d{1,3}(?:[\.\s]\d{3})*(?:[,\s]\d{2})?)/i',
            '/jumlah\s*(?:total)?\s*[:\s]*\s*rp\s*[\.\s]*(\d{1,3}(?:[\.\s]\d{3})*(?:[,\s]\d{2})?)/i',
            '/grand\s*total\s*[:\s]*\s*rp\s*[\.\s]*(\d{1,3}(?:[\.\s]\d{3})*(?:[,\s]\d{2})?)/i',
            '/rp\s*[\.\s]*(\d{1,3}(?:[\.\s]\d{3})*(?:[,\s]\d{2})?)\s*(?:total|jumlah)?\s*$/i',
            '/total\s*[:\s]*\s*(\d{1,3}(?:[\.\s]\d{3})*(?:[,\s]\d{2})?)/i',
        ];

        $amounts = [];
        foreach ($amountPatterns as $pattern) {
            if (preg_match_all($pattern, $text, $matches)) {
                foreach ($matches[1] as $amountStr) {
                    // Clean amount string
                    $cleanAmount = preg_replace('/[\.\s]/', '', $amountStr);
                    $cleanAmount = str_replace(',', '.', $cleanAmount);
                    $amount = (float) $cleanAmount;
                    
                    // Only consider reasonable amounts (more than 1000)
                    if ($amount > 1000) {
                        $amounts[] = $amount;
                    }
                }
            }
        }

        // Use the largest amount found (usually the total)
        if (!empty($amounts)) {
            $extracted['total_amount'] = max($amounts);
        }

        // Try to extract items (lines that look like item descriptions with prices)
        $items = [];
        $lines = explode("\n", $text);
        foreach ($lines as $line) {
            $line = trim($line);
            // Look for lines with product name and price
            if (preg_match('/(.+?)\s+rp\s*[\.\s]*(\d{1,3}(?:[\.\s]\d{3})*(?:[,\s]\d{2})?)/i', $line, $matches)) {
                $itemName = trim($matches[1]);
                $priceStr = preg_replace('/[\.\s]/', '', $matches[2]);
                $priceStr = str_replace(',', '.', $priceStr);
                $price = (float) $priceStr;
                
                if (strlen($itemName) > 2 && $price > 0) {
                    $items[] = [
                        'name' => $itemName,
                        'price' => $price,
                    ];
                }
            }
        }

        if (!empty($items)) {
            $extracted['items'] = $items;
        }

        return $extracted;
    }
}
