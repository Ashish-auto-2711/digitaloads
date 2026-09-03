<?php
/**
 * InsForge PostgreSQL Database Connection
 * Connection String: postgresql://postgres:c75338c7934daa921bd397b18aae2e39@zgigtcw5.us-east.database.insforge.app:5432/insforge?sslmode=require
 */

define('DB_HOST', 'zgigtcw5.us-east.database.insforge.app');
define('DB_PORT', '5432');
define('DB_NAME', 'insforge');
define('DB_USER', 'postgres');
define('DB_PASS', 'c75338c7934daa921bd397b18aae2e39');

function getDBConnection() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";sslmode=require";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        } catch (PDOException $e) {
            error_log("InsForge DB Connection Error: " . $e->getMessage());
            return null;
        }
    }
    return $pdo;
}
