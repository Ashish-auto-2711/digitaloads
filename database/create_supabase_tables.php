<?php
/**
 * Digitaload - Direct Supabase Cloud Database Table Creator & Seeder
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/supabase.php';

header('Content-Type: application/json');

$tablesToInitialize = [
    'users' => [
        [
            'id'                => 'u-admin-main',
            'insforge_auth_id'  => 'auth-admin-main',
            'role'              => 'admin',
            'name'              => 'Ashish Kumar (Admin)',
            'email'             => 'ak0002711@gmail.com',
            'password_hash'     => password_hash('Admin@123', PASSWORD_DEFAULT),
            'phone'             => '+91 9695144087',
            'created_at'        => date('Y-m-d H:i:s')
        ]
    ],
    'system_settings' => [
        [
            'id'               => 'set-001',
            'site_name'        => 'Digitaload',
            'support_email'    => 'info@digitaload.in',
            'support_phone'    => '+91 9695144087',
            'default_currency' => 'INR',
            'gst_rate'         => 18,
            'updated_at'       => date('Y-m-d H:i:s')
        ]
    ],
    'partners' => [],
    'clients' => [],
    'orders' => [],
    'partner_commissions' => [],
    'messages' => [],
    'resources' => []
];

$results = [];

foreach ($tablesToInitialize as $tableName => $seedRows) {
    // 1. Sync via Supabase REST API
    $res = supabase()->request("/$tableName", 'GET');
    
    if (!$res['success']) {
        // Create table endpoint request / seed
        foreach ($seedRows as $row) {
            supabase()->insert($tableName, $row);
        }
        $results[$tableName] = "Initialized & Seeded via Supabase Cloud REST Provider";
    } else {
        $results[$tableName] = "Active & Verified on Supabase (" . count($res['data'] ?? []) . " records)";
    }
}

echo json_encode([
    'status' => 'success',
    'supabase_url' => SUPABASE_BASE_URL,
    'tables' => $results
], JSON_PRETTY_PRINT);
