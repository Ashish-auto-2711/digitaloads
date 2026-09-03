<?php
/**
 * InsForge BaaS Backend Client Configuration
 * Project: Digitaload (zgigtcw5.us-east.insforge.app)
 */

// Helper to parse .env file if getenv isn't populated by webserver
if (!function_exists('loadEnvFile')) {
    function loadEnvFile($envPath) {
        if (!file_exists($envPath)) return;
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line) || strpos($line, '#') === 0) continue;
            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value, "\"' \t");
            if (!getenv($name)) {
                putenv("$name=$value");
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
    }
}

loadEnvFile(__DIR__ . '/../.env');

if (!defined('INSFORGE_URL'))        define('INSFORGE_URL',        getenv('INSFORGE_URL')        ?: 'https://zgigtcw5.us-east.insforge.app');
if (!defined('INSFORGE_API_KEY'))    define('INSFORGE_API_KEY',    getenv('INSFORGE_API_KEY')    ?: 'ik_6430e3355d330a66b898c8985966192c');
if (!defined('INSFORGE_ANON_KEY'))   define('INSFORGE_ANON_KEY',   getenv('INSFORGE_ANON_KEY')   ?: 'anon_a3bd9471dba0d0221150f6b990ce889d84ac8f8ea7b0783666f50e1ebb26302f');
if (!defined('INSFORGE_PROJECT_ID')) define('INSFORGE_PROJECT_ID', getenv('INSFORGE_PROJECT_ID') ?: '9b10b005-33e4-4de2-95f0-be2a41e4c0d8');

class InsForgeClient {
    private $baseUrl;
    private $apiKey;

    public function __construct($baseUrl = null, $apiKey = null) {
        $this->baseUrl = rtrim($baseUrl ?: INSFORGE_URL, '/');
        $this->apiKey = $apiKey ?: INSFORGE_API_KEY;
    }

    private function request($endpoint, $method = 'GET', $data = null) {
        $url = $this->baseUrl . $endpoint;
        $ch = curl_init();
        
        $headers = [
            'x-api-key: ' . $this->apiKey,
            'Content-Type: application/json',
            'Prefer: return=representation'
        ];

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, is_string($data) ? $data : json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return ['error' => true, 'message' => $error, 'http_code' => $httpCode];
        }

        $decoded = json_decode($response, true);
        return $decoded !== null ? $decoded : $response;
    }

    public function select($table, $filters = [], $select = '*') {
        $queryParts = [];
        if (!empty($filters)) {
            foreach ($filters as $key => $value) {
                $queryParts[] = urlencode($key) . '=eq.' . urlencode($value);
            }
        }
        $endpoint = '/api/database/records/' . urlencode($table);
        if (!empty($queryParts)) {
            $endpoint .= '?' . implode('&', $queryParts);
        }

        $res = $this->request($endpoint, 'GET');
        if (!is_array($res)) {
            error_log('[InsForge SELECT] Table: ' . $table . ' Non-array response: ' . print_r($res, true));
            return [];
        }
        // Some API wrappers return { "data": [...] } — unwrap if needed
        if (isset($res['data']) && is_array($res['data'])) {
            return $res['data'];
        }
        return $res;
    }

    public function insert($table, $data) {
        $endpoint = '/api/database/records/' . urlencode($table);
        // Normalise: if caller passes [$row] (single-element indexed array), unwrap to $row
        // InsForge REST API expects a single JSON object {} for single-row inserts
        if (is_array($data) && isset($data[0]) && is_array($data[0]) && count($data) === 1) {
            $data = $data[0];
        }
        $result = $this->request($endpoint, 'POST', $data);
        // Log silent errors for debugging
        if (is_array($result) && !empty($result['error'])) {
            error_log('[InsForge INSERT] Table: ' . $table . ' Error: ' . json_encode($result));
        } elseif (is_array($result) && isset($result['message'])) {
            error_log('[InsForge INSERT] Table: ' . $table . ' Response: ' . json_encode($result));
        }
        return $result;
    }

    public function update($table, $id, $data) {
        $endpoint = '/api/database/records/' . urlencode($table) . '?id=eq.' . urlencode($id);
        $result = $this->request($endpoint, 'PATCH', $data);
        if (is_array($result) && !empty($result['error'])) {
            error_log('[InsForge UPDATE] Table: ' . $table . ' ID: ' . $id . ' Error: ' . json_encode($result));
        }
        return $result;
    }

    public function delete($table, $id) {
        $endpoint = '/api/database/records/' . urlencode($table) . '?id=eq.' . urlencode($id);
        return $this->request($endpoint, 'DELETE');
    }

    public function upsert($table, $data, $onConflictKey = 'email') {
        // Check if record exists
        if (isset($data[$onConflictKey])) {
            $existing = $this->select($table, [$onConflictKey => $data[$onConflictKey]]);
            if (!empty($existing) && isset($existing[0]['id'])) {
                return $this->update($table, $existing[0]['id'], $data);
            }
        }
        return $this->insert($table, $data);
    }

    public function ping() {
        $res = $this->select('users', [], 'id');
        return is_array($res);
    }
}

function insforge() {
    static $client = null;
    if ($client === null) {
        $client = new InsForgeClient();
    }
    return $client;
}

function insforge_test_connection() {
    try {
        return insforge()->ping();
    } catch (Exception $e) {
        return false;
    }
}
