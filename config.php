<?php
/**
 * MicroLend SaaS Platform Configuration
 * Core settings for DB and Multi-tenancy.
 */

// 🛡️ Error Diagnostic Tool (DEBUG ONLY)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 🌐 NEW InfinityFree Remote Database Configuration
define('DB_HOST', 'sql309.infinityfree.com');
define('DB_USER', 'if0_41448040');
define('DB_PASS', 'Sherwinox12'); // <-- Ensure this is your account password
define('DB_NAME', 'if0_41448040_microfinance');

// 🔗 Platform Configuration
define('BASE_URL', 'http://micro.xo.je'); 
define('PLATFORM_DOMAIN', 'micro.xo.je');

// Security Functions
function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Connect to MariaDB/MySQL
 */
function get_db_connection()
{
    try {
        $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    }
    catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}

/**
 * Multi-Tenancy Helper
 * Extracts the current tenant subdomain from the hostname.
 */
function get_current_tenant()
{
    $hostname = $_SERVER['HTTP_HOST'];
    $domain_parts = explode('.', $hostname);

    if (count($domain_parts) > 2) {
        return $domain_parts[0];
    }

    return null;
}
?>
