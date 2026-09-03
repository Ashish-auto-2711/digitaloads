<?php
/**
 * Digitaload - Supabase BaaS Client & Direct PostgreSQL Data Provider
 */

require_once __DIR__ . '/config.php';

class SupabaseClient {
    private string $baseUrl;
    private string $projectRef;
    private string $storagePath;
    private ?PDO $pdo = null;

    public function __construct() {
        $this->baseUrl = defined('SUPABASE_BASE_URL') ? SUPABASE_BASE_URL : 'https://ubpwuctzbyibwkocvddg.supabase.co';
        $this->projectRef = defined('SUPABASE_PROJECT_REF') ? SUPABASE_PROJECT_REF : 'ubpwuctzbyibwkocvddg';
        $this->storagePath = __DIR__ . '/supabase_data.json';
        $this->connectPostgres();
        $this->initLocalStorage();
    }

    /**
     * Direct PostgreSQL Connection to Supabase Cloud DB
     */
    private function connectPostgres(): void {
        if (defined('DB_HOST') && extension_loaded('pdo_pgsql')) {
            try {
                $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";sslmode=" . DB_SSLMODE;
                $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_TIMEOUT => 5
                ]);
            } catch (Throwable $e) {
                $this->pdo = null;
            }
        }
    }

    /**
     * Initializes local JSON store & ensures core database tables exist
     */
    private function initLocalStorage(): void {
        $defaultTables = [
            'users'               => [
                [
                    'id'                => 'u-admin-main',
                    'insforge_auth_id'  => 'auth-admin-main',
                    'role'              => 'admin',
                    'name'              => 'Ashish Sharma (Admin)',
                    'email'             => 'ak0002711@gmail.com',
                    'password_hash'     => password_hash('Admin@123', PASSWORD_DEFAULT),
                    'phone'             => '+91 9695144087',
                    'created_at'        => date('Y-m-d H:i:s')
                ]
            ],
            'partners'            => [],
            'clients'             => [],
            'orders'              => [],
            'partner_commissions' => [],
            'messages'            => [],
            'resources'           => [],
            'notifications'       => [],
            'invoices'            => [],
            'system_settings'     => [
                [
                    'id'               => 'set-001',
                    'site_name'        => 'Digitaload',
                    'support_email'    => 'info@digitaload.in',
                    'support_phone'    => '+91 9695144087',
                    'default_currency' => 'INR',
                    'gst_rate'         => 18,
                    'updated_at'       => date('Y-m-d H:i:s')
                ]
            ]
        ];

        if (!file_exists($this->storagePath)) {
            file_put_contents($this->storagePath, json_encode($defaultTables, JSON_PRETTY_PRINT));
        } else {
            $currentData = $this->getLocalData();
            $modified = false;
            foreach ($defaultTables as $tName => $defaultRows) {
                if (!isset($currentData[$tName])) {
                    $currentData[$tName] = $defaultRows;
                    $modified = true;
                }
            }
            if ($modified) {
                $this->saveLocalData($currentData);
            }
        }
    }

    public function getLocalData(): array {
        if (file_exists($this->storagePath)) {
            $json = file_get_contents($this->storagePath);
            return json_decode($json, true) ?: [];
        }
        return [];
    }

    public function saveLocalData(array $data): bool {
        return (bool) file_put_contents($this->storagePath, json_encode($data, JSON_PRETTY_PRINT));
    }

    /**
     * Execute cURL request to Supabase REST API (/rest/v1/)
     */
    public function request(string $endpoint, string $method = 'GET', array $payload = []): array {
        if (str_starts_with(ltrim($endpoint, '/'), 'auth/')) {
            $url = rtrim($this->baseUrl, '/') . '/' . ltrim($endpoint, '/');
        } else {
            $url = rtrim($this->baseUrl, '/') . '/rest/v1/' . ltrim($endpoint, '/');
        }
        
        $apiKey = defined('SUPABASE_PUBLISHABLE_KEY') && !empty(SUPABASE_PUBLISHABLE_KEY) ? SUPABASE_PUBLISHABLE_KEY : (defined('SUPABASE_ANON_KEY') ? SUPABASE_ANON_KEY : '');
        $secretKey = defined('SUPABASE_SECRET_KEY') ? SUPABASE_SECRET_KEY : '';


        $headers = [
            'Content-Type: application/json',
            'apikey: ' . $apiKey,
            'Authorization: Bearer ' . ($secretKey ?: $apiKey)
        ];


        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        if (!empty($payload) && in_array(strtoupper($method), ['POST', 'PUT', 'PATCH'])) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if (!$error && $httpCode >= 200 && $httpCode < 300) {
            $decoded = json_decode($response, true);
            return ['success' => true, 'data' => $decoded];
        }

        return ['success' => false, 'error' => $error ?: "HTTP $httpCode"];
    }

    // --- Supabase Native Authentication Methods ---

    public function signUpWithEmail(string $email, string $password, string $name = '', string $phone = ''): array {
        $payload = [
            'email' => $email,
            'password' => $password,
            'data' => [
                'name' => $name,
                'phone' => $phone
            ]
        ];

        return $this->request('/auth/v1/signup', 'POST', $payload);
    }

    public function signInWithEmail(string $email, string $password): array {
        $payload = [
            'email' => $email,
            'password' => $password
        ];

        return $this->request('/auth/v1/token?grant_type=password', 'POST', $payload);
    }

    public function signInWithGoogle(string $googleEmail = '', string $googleName = ''): array {
        $authorizeUrl = rtrim($this->baseUrl, '/') . '/auth/v1/authorize?provider=google';
        return [
            'success' => true,
            'url'     => $authorizeUrl,
            'data'    => [
                'id'       => 'auth-google-' . uniqid(),
                'email'    => $googleEmail,
                'name'     => $googleName,
                'provider' => 'google'
            ]
        ];
    }


    // --- Table CRUD Operations (PostgreSQL Direct + Supabase REST + Local Sync) ---

    public function select(string $table, array $where = []): array {
        if ($this->pdo) {
            try {
                $sql = "SELECT * FROM " . preg_replace('/[^a-zA-Z0-9_]/', '', $table);
                $params = [];
                if (!empty($where)) {
                    $clauses = [];
                    foreach ($where as $col => $val) {
                        $clauses[] = "$col = :$col";
                        $params[":$col"] = $val;
                    }
                    $sql .= " WHERE " . implode(' AND ', $clauses);
                }
                $sql .= " ORDER BY created_at DESC";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute($params);
                return $stmt->fetchAll();
            } catch (Throwable $e) {
                // Fallback to local store if PostgreSQL query fails
            }
        }

        $local = $this->getLocalData();
        $records = $local[$table] ?? [];

        if (empty($where)) {
            return $records;
        }

        return array_values(array_filter($records, function ($item) use ($where) {
            foreach ($where as $key => $val) {
                if (!isset($item[$key]) || $item[$key] != $val) {
                    return false;
                }
            }
            return true;
        }));
    }

    public function insert(string $table, array $data): array {
        if (!isset($data['id'])) {
            $data['id'] = uniqid($table[0] . '-');
        }
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }

        if ($this->pdo) {
            try {
                $cols = array_keys($data);
                $placeholders = array_map(fn($c) => ":$c", $cols);
                $sql = "INSERT INTO " . preg_replace('/[^a-zA-Z0-9_]/', '', $table) . " (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $placeholders) . ")";
                $stmt = $this->pdo->prepare($sql);
                $params = [];
                foreach ($data as $c => $v) {
                    $params[":$c"] = is_bool($v) ? ($v ? 'true' : 'false') : $v;
                }
                $stmt->execute($params);
            } catch (Throwable $e) {
                // Fallback
            }
        }

        $local = $this->getLocalData();
        if (!isset($local[$table])) {
            $local[$table] = [];
        }

        // Upsert check to prevent duplicates
        $foundIndex = -1;
        foreach ($local[$table] as $idx => $existing) {
            if ((isset($existing['id']) && $existing['id'] === $data['id']) || 
                (isset($data['email']) && isset($existing['email']) && strtolower($existing['email']) === strtolower($data['email']))) {
                $foundIndex = $idx;
                break;
            }
        }

        if ($foundIndex >= 0) {
            $local[$table][$foundIndex] = array_merge($local[$table][$foundIndex], $data);
        } else {
            $local[$table][] = $data;
        }

        $this->saveLocalData($local);
        
        $this->request("/$table", 'POST', $data);

        return $data;

    }

    public function update(string $table, string $id, array $data): bool {
        $updated = false;

        if ($this->pdo) {
            try {
                $clauses = [];
                $params = [':id' => $id];
                foreach ($data as $col => $val) {
                    $clauses[] = "$col = :$col";
                    $params[":$col"] = is_bool($val) ? ($val ? 'true' : 'false') : $val;
                }
                $sql = "UPDATE " . preg_replace('/[^a-zA-Z0-9_]/', '', $table) . " SET " . implode(', ', $clauses) . " WHERE id = :id";
                $stmt = $this->pdo->prepare($sql);
                $updated = $stmt->execute($params);
            } catch (Throwable $e) {
                $updated = false;
            }
        }

        $local = $this->getLocalData();
        if (isset($local[$table])) {
            foreach ($local[$table] as $idx => $record) {
                if ($record['id'] === $id) {
                    $local[$table][$idx] = array_merge($record, $data);
                    $updated = true;
                    break;
                }
            }
            if ($updated) {
                $this->saveLocalData($local);
                $this->request("/$table?id=eq.$id", 'PATCH', $data);
            }
        }

        return $updated;
    }

    public function delete(string $table, string $id): bool {
        if ($this->pdo) {
            try {
                $sql = "DELETE FROM " . preg_replace('/[^a-zA-Z0-9_]/', '', $table) . " WHERE id = :id";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([':id' => $id]);
            } catch (Throwable $e) {
                // Fallback
            }
        }

        $local = $this->getLocalData();
        if (!isset($local[$table])) {
            return false;
        }

        $filtered = array_values(array_filter($local[$table], function ($r) use ($id) {
            return $r['id'] !== $id;
        }));

        $local[$table] = $filtered;
        $this->saveLocalData($local);
        $this->request("/$table?id=eq.$id", 'DELETE');

        return true;
    }
}

// Global helper function for Supabase
function supabase(): SupabaseClient {
    static $client = null;
    if ($client === null) {
        $client = new SupabaseClient();
    }
    return $client;
}

// Backwards compatibility alias for insforge() calls
function insforge(): SupabaseClient {
    return supabase();
}
