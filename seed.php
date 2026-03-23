<?php
/**
 * Platform Seed Script
 * Run this to create the initial Super Admin account for testing.
 */
require_once 'config.php';

$name = "Super Admin";
$email = "admin@microlend.test";
$password = "password123"; // INSECURE - FOR INITIAL SETUP ONLY
$role = "admin";

$db = get_db_connection();
$password_hash = password_hash($password, PASSWORD_BCRYPT);

try {
    $stmt = $db->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $password_hash, $role]);
    
    echo "✅ Success: Admin account created!<br>";
    echo "📧 Email: $email<br>";
    echo "🔑 Password: $password<br>";
    echo "⚠️ PLEASE DELETE THIS FILE AFTER USE FOR SECURITY.";
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo "❌ User already exists. Seed protocol aborted.";
    } else {
        echo "❌ Error: " . $e->getMessage();
    }
}
?>
