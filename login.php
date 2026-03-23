<?php
/**
 * Shared Login Portal | MicroLend Admin & Tenant Access
 * Unified Gateway for all platform roles.
 */
session_start();
require_once 'config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: admin/index.php');
    } else {
        header('Location: tenant/dashboard.php');
    }
    exit;
}

$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gateway Portal | MicroLend</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        :root {
            --glass: rgba(255, 255, 255, 0.75);
            --blur: blur(20px);
        }

        body { 
            margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
            background: radial-gradient(circle at 10% 20%, #E2E8F0 0%, #F8FAFC 90%), 
                        radial-gradient(circle at 90% 80%, #DBEAFE 0%, #F1F5F9 100%);
            font-family: 'Outfit', sans-serif; overflow: hidden;
        }

        .mesh-bg { position: fixed; inset: 0; z-index: -1; filter: blur(100px); opacity: 0.6; }
        .mesh-1 { width: 50vw; height: 50vw; background: #0038FF; border-radius: 50%; opacity: 0.1; position: absolute; top: -10vw; right: -10vw; animation: drift 20s infinite alternate; }
        .mesh-2 { width: 40vw; height: 40vw; background: #10B981; border-radius: 50%; opacity: 0.1; position: absolute; bottom: -10vw; left: -10vw; animation: drift 25s infinite alternate-reverse; }

        @keyframes drift { from { transform: translate(0, 0) scale(1); } to { transform: translate(10vw, 10vw) scale(1.2); } }

        .login-card { 
            width: 100%; max-width: 440px; background: var(--glass); backdrop-filter: var(--blur);
            border-radius: 32px; padding: 60px; border: 1px solid rgba(255,255,255,0.4);
            box-shadow: 0 40px 100px -30px rgba(0,0,0,0.1);
            position: relative; overflow: hidden;
        }

        .login-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 6px;
            background: linear-gradient(90deg, #0038FF, #10B981);
        }

        .brand-icon { width: 64px; height: 64px; background: white; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin-bottom: 32px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        h1 { font-size: 2rem; letter-spacing: -0.04em; margin-bottom: 12px; font-weight: 800; color: #0F172A; }
        p { color: #64748B; margin-bottom: 40px; font-size: 1rem; }

        .form-group { margin-bottom: 24px; }
        .form-group label { display: block; font-size: 0.75rem; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 10px; letter-spacing: 0.05em; }
        .form-group input { 
            width: 100%; padding: 16px 20px; border-radius: 14px; border: 1px solid #E2E8F0; 
            background: white; font-family: inherit; font-size: 1rem; transition: all 0.3s ease; box-sizing: border-box;
        }
        .form-group input:focus { border-color: #0038FF; outline: none; box-shadow: 0 0 0 4px rgba(0, 56, 255, 0.1); }

        .btn-login { 
            width: 100%; padding: 18px; border-radius: 14px; background: #0038FF; color: white;
            border: none; font-size: 1rem; font-weight: 800; cursor: pointer; transition: all 0.3s ease;
            box-shadow: 0 15px 30px rgba(0, 56, 255, 0.2); margin-top: 10px;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 20px 40px rgba(0, 56, 255, 0.3); }
        .btn-login:active { transform: scale(0.98); }

        .error-toast { background: #FEF2F2; color: #991B1B; padding: 12px 18px; border-radius: 12px; font-size: 0.85rem; margin-bottom: 24px; border: 1px solid #FEE2E2; }
        
        .footer { text-align: center; margin-top: 32px; font-size: 0.85rem; color: #94A3B8; }
        .footer a { color: #0038FF; text-decoration: none; font-weight: 700; }
    </style>
</head>
<body class="animate-fade-in">
    <div class="mesh-bg">
        <div class="mesh-1"></div>
        <div class="mesh-2"></div>
    </div>

    <div class="login-card">
        <div class="brand-icon">🏦</div>
        <h1>Shared Gateway</h1>
        <p>Managed access for platform nodes & staff.</p>

        <?php if ($error): ?>
            <div class="error-toast"><?php echo h($error); ?></div>
        <?php endif; ?>

        <form action="auth_handler.php" method="POST">
            <div class="form-group">
                <label>Institutional Email</label>
                <input type="email" name="email" required placeholder="name@company.com">
            </div>
            
            <div class="form-group">
                <label>Secure Password</label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>

            <button type="submit" class="btn-login">Sign into Portal</button>
        </form>

        <div class="footer">
            Admin access managed by <a href="#">Security Protocol</a>.
        </div>
    </div>
</body>
</html>
