<?php
/**
 * Bhromon Sathi - MAIN CONFIG (Login + Register chooser section)
 *
 * Database username / password only here.
 * Every other section's config.php loads this file and then adds its own settings.
 */
if (!defined('BS_CONFIG_LOADED')) {
    define('BS_CONFIG_LOADED', true);

    // ---- Database settings (XAMPP/WAMP default values) ----
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'bhromon_sathi');

    // ---- App settings ----
    // Leave empty to auto-detect the folder (e.g. /Final web pro PHP).
    // If auto-detect fails, set it manually, e.g. define('APP_BASE', '/bhromon');
    define('APP_BASE', '');

    // Login lock: 3 wrong attempts => locked for 60 seconds
    define('MAX_LOGIN_ATTEMPTS', 3);
    define('LOCK_SECONDS', 60);

    date_default_timezone_set('Asia/Dhaka');

    // ---- Session ----
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
        session_start();
    }

    // ---- Database connection (mysqli) ----
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $conn->set_charset('utf8mb4');
        $conn->query("SET time_zone = '+06:00'");
    } catch (mysqli_sql_exception $ex) {
        http_response_code(500);
        die('Database connection failed. Check config.php and import database.sql first.');
    }

    require_once __DIR__ . '/includes/functions.php';
}
