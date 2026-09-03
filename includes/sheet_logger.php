<?php
/**
 * Digital Road - Google Sheets Mirror Logger Helper
 * Logs Leads, Orders, Partner Applications, and Users to Google Sheets backup.
 */

if (!function_exists('logToSheet')) {
    function logToSheet($sheetName, array $rowData) {
        $url = "https://script.google.com/macros/s/AKfycbxs91ImF0YxUCCO4Ifb4H5Lb91XeoICoFGt_X2UIebq9AC2ZgL_omKNcTAD6_mx_it/exec";
        $payload = json_encode([
            'sheet_name' => $sheetName,
            'row' => $rowData
        ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        @curl_exec($ch);
        @curl_close($ch);
        // Fail silently — this is a mirror log, never block the primary flow.
    }
}
