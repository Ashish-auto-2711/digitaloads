<?php
/**
 * Shared Leads Management Helper
 * CSV Importer & Database Helper for Shared Pool Leads
 */

require_once __DIR__ . '/../config/insforge.php';
require_once __DIR__ . '/helpers.php';

/**
 * CSV Lead Importer Function
 * Parses CSV files and inserts rows into InsForge shared_leads table
 */
function importLeadsFromCsv(string $tmpFilePath, string $importedByName): array {
    if (!file_exists($tmpFilePath) || !is_readable($tmpFilePath)) {
        return ['success' => false, 'message' => 'Uploaded CSV file could not be read.'];
    }

    $handle = fopen($tmpFilePath, 'r');
    if (!$handle) {
        return ['success' => false, 'message' => 'Failed to open CSV file stream.'];
    }

    // Strip UTF-8 BOM if present
    $bom = fread($handle, 3);
    if ($bom !== "\xEF\xBB\xBF") {
        rewind($handle);
    }

    // Read header row
    $headerRow = fgetcsv($handle, 2048, ',');
    if (!$headerRow || empty($headerRow)) {
        fclose($handle);
        return ['success' => false, 'message' => 'CSV file is empty or missing a header row.'];
    }

    // Normalize headers to lowercase trimmed strings
    $headers = array_map(function($h) {
        return strtolower(trim(preg_replace('/[^a-zA-Z0-9_]/', '', $h)));
    }, $headerRow);

    // Map column indexes
    $colMap = [
        'name'     => findHeaderIndex($headers, ['name', 'fullname', 'full_name', 'contactname', 'clientname']),
        'email'    => findHeaderIndex($headers, ['email', 'emailaddress', 'mail', 'e_mail']),
        'phone'    => findHeaderIndex($headers, ['phone', 'mobile', 'phonenumber', 'whatsapp', 'contact', 'tel']),
        'location' => findHeaderIndex($headers, ['location', 'city', 'address', 'state', 'place', 'area']),
        'niche'    => findHeaderIndex($headers, ['niche', 'category', 'industry', 'service', 'business', 'domain'])
    ];

    $importedCount = 0;
    $skippedCount = 0;

    while (($row = fgetcsv($handle, 2048, ',')) !== false) {
        // Skip empty rows
        if (empty(array_filter($row))) {
            continue;
        }

        $name     = sanitize(getColValue($row, $colMap['name']));
        $email    = sanitize(getColValue($row, $colMap['email']));
        $phone    = sanitize(getColValue($row, $colMap['phone']));
        $location = sanitize(getColValue($row, $colMap['location']));
        $niche    = sanitize(getColValue($row, $colMap['niche']));

        if (empty($name) && empty($email) && empty($phone)) {
            $skippedCount++;
            continue;
        }

        $leadRecord = [
            'id'                    => generateUuidV4(),
            'name'                  => !empty($name) ? $name : ($email ?: 'Lead Candidate'),
            'email'                 => $email,
            'phone'                 => $phone,
            'location'              => !empty($location) ? $location : 'Not Specified',
            'niche'                 => !empty($niche) ? $niche : 'General Inquiry',
            'status'                => 'pending',
            'assigned_partner_id'   => null,
            'assigned_partner_name' => null,
            'imported_by_name'      => $importedByName,
            'notes'                 => 'Imported via CSV',
            'created_at'            => date('Y-m-d H:i:s')
        ];

        $res = insforge()->insert('shared_leads', [$leadRecord]);
        $importedCount++;
    }

    fclose($handle);

    return [
        'success'        => true,
        'imported_count' => $importedCount,
        'skipped_count'  => $skippedCount,
        'message'        => "Successfully imported {$importedCount} leads into the shared pool!"
    ];
}

/**
 * Helper to match header column variations
 */
function findHeaderIndex(array $headers, array $candidates): int {
    foreach ($candidates as $cand) {
        $idx = array_search($cand, $headers);
        if ($idx !== false) {
            return $idx;
        }
    }
    // Fallback partial matching
    foreach ($headers as $i => $h) {
        foreach ($candidates as $cand) {
            if (strpos($h, $cand) !== false) {
                return $i;
            }
        }
    }
    return -1;
}

/**
 * Safely get CSV column value
 */
function getColValue(array $row, int $idx): string {
    return ($idx >= 0 && isset($row[$idx])) ? trim($row[$idx]) : '';
}

/**
 * Render Status Badge HTML
 */
function renderLeadStatusBadge(string $status): string {
    $st = strtolower(trim($status));
    switch ($st) {
        case 'contacted':
            return '<span style="background:#d0e1fd; color:#1d4ed8; padding:3px 10px; border-radius:20px; font-size:0.78rem; font-weight:700;">📞 Contacted</span>';
        case 'in_progress':
            return '<span style="background:#ede9fe; color:#6d28d9; padding:3px 10px; border-radius:20px; font-size:0.78rem; font-weight:700;">⚡ Under Progress</span>';
        case 'converted':
            return '<span style="background:#d1e7dd; color:#0f5132; padding:3px 10px; border-radius:20px; font-size:0.78rem; font-weight:700;">🎉 Converted</span>';
        case 'failed':
            return '<span style="background:#f8d7da; color:#721c24; padding:3px 10px; border-radius:20px; font-size:0.78rem; font-weight:700;">❌ Failed</span>';
        case 'no_pickup':
            return '<span style="background:#ffedd5; color:#c2410c; padding:3px 10px; border-radius:20px; font-size:0.78rem; font-weight:700;">📵 No Pickup / Reply</span>';
        case 'pending':
        default:
            return '<span style="background:#fff3cd; color:#856404; padding:3px 10px; border-radius:20px; font-size:0.78rem; font-weight:700;">⏳ Pending</span>';
    }
}
