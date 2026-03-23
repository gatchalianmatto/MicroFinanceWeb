<?php
/**
 * MicroLend | OTP Security Controller
 * Handles Generation, Hashing, and Verification of OTPs.
 */
header('Content-Type: application/json');
require_once '../../app/Core/TenantManager.php';

// 🏗️ Step 1: Secure Context
$tenant = TenantManager::identify();
$action = $_GET['action'] ?? 'send'; // 'send' or 'verify'

// 🔒 Simulation Check: In a real app, this would use a real SMTP server.
function simulateEmail($email, $otp) {
    // Logic to store the OTP for developer visibility during development.
    error_log("[OTP_SIMULATOR] Sent OTP $otp to $email (Institutional Context: " . $GLOBALS['tenant']['name'] . ")");
    return true;
}

// -----------------------------------
// 🚀 Action: SEND OTP
// -----------------------------------
if ($action === 'send') {
    $email = $_POST['email'] ?? '';
    // 1. Basic Format Validation (WIDE OPEN for Temp Emails)
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address format.']);
        exit;
    }

    // 🔒 NOTE: We explicitly ALLOW temporary/disposable emails for mobility testing.

    // 1. Generate 6-digit OTP
    $otp = sprintf("%06d", mt_rand(1, 999999));
    $otp_hash = password_hash($otp, PASSWORD_DEFAULT);
    $expires_at = date('Y-m-d H:i:s', strtotime('+5 minutes'));

    // 2. Store in Database (Simulation for turning)
    // Real logic: INSERT INTO otp_verifications (tenant_id, email, otp_hash, expires_at) VALUES (...)
    
    // We store the session-level simulation for current step
    session_start();
    $_SESSION['otp_active'] = [
        'email' => $email,
        'hash' => $otp_hash,
        'expires' => strtotime($expires_at),
        'attempts' => 0
    ];

    simulateEmail($email, $otp); // Log the OTP for developer use
    
    echo json_encode([
        'success' => true, 
        'message' => 'Verification code sent to ' . $email,
        'DEBUG_CODE' => $otp // REMORE THIS FOR PRODUCTION
    ]);
    exit;
}

// -----------------------------------
// 🔑 Action: VERIFY OTP
// -----------------------------------
if ($action === 'verify') {
    session_start();
    $user_otp = $_POST['otp'] ?? '';
    $user_email = $_POST['email'] ?? '';
    $active = $_SESSION['otp_active'] ?? null;

    if (!$active || $active['email'] !== $user_email) {
        echo json_encode(['success' => false, 'message' => 'No active verification session.']);
        exit;
    }

    if (time() > $active['expires']) {
        echo json_encode(['success' => false, 'message' => 'OTP has expired. Please resend.']);
        unset($_SESSION['otp_active']);
        exit;
    }

    if ($active['attempts'] >= 3) {
        echo json_encode(['success' => false, 'message' => 'Too many failed attempts. Locked.']);
        exit;
    }

    if (password_verify($user_otp, $active['hash'])) {
        $_SESSION['otp_verified'] = $user_email;
        echo json_encode(['success' => true, 'message' => 'Email verified successfully.']);
        exit;
    } else {
        $_SESSION['otp_active']['attempts']++;
        echo json_encode(['success' => false, 'message' => 'Incorrect code. Attempts remaining: ' . (3 - $_SESSION['otp_active']['attempts'])]);
        exit;
    }
}
