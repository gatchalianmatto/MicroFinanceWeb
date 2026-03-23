<?php
/**
 * Authentication Handler | Security Layer
 * Processes shared login and redirects based on RBAC.
 */
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = "Direct credentials required to bypass node protocols.";
        header('Location: login.php');
        exit;
    }

    $db = get_db_connection();
    
    // Check for user in the 'users' table
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND status = 'active' LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        // 🔒 Secure Session Protocol
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['tenant_id'] = $user['tenant_id'];

        // Update Last Login
        $update = $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $update->execute([$user['id']]);

        // 🚀 RBAC Redirection
        if ($user['role'] === 'admin') {
            header('Location: admin/index.php');
        } else {
            // Check if tenant dashboard exists, otherwise use a default
            header('Location: tenant/index.php'); 
        }
        exit;
    } else {
        $_SESSION['login_error'] = "Invalid credentials. Unauthorized access denied.";
        header('Location: login.php');
        exit;
    }
} else {
    header('Location: login.php');
    exit;
}
