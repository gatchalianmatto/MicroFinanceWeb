<?php
/**
 * MicroLend | Institutional Partner Acquisition
 * SaaS Onboarding for new Branch/Tenant Nodes.
 */
require_once '../app/Core/TenantManager.php';
// We use a blank tenant context for SaaS-level signup
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Launch Your Branch | MicroLend SaaS</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        .signup-header { text-align: center; margin-bottom: 64px; }
        .input-group label { display: block; font-weight: 800; font-size: 0.85rem; color: #64748B; margin-bottom: 12px; }
        .input-group input { width: 100%; padding: 20px; border-radius: 16px; border: 1.5px solid #F1F5F9; background: #F8FAFC; font-size: 1rem; }
        .input-group input:focus { outline: none; border-color: var(--primary); background: white; }
    </style>
</head>
<body class="auth-page-wrapper">
    <!-- 🎨 Professional Mesh Atmospheric -->
    <div class="auth-mesh" style="background: radial-gradient(at 0% 0%, rgba(16, 185, 129, 0.15) 0, transparent 50%), radial-gradient(at 100% 100%, rgba(0, 56, 255, 0.15) 0, transparent 50%);"></div>

    <div class="auth-card auth-card-glass animate-fade-in" style="max-width: 600px; padding: 80px; border-radius: 48px;">
        <div class="signup-header">
            <span style="font-size: 3.5rem;">🏗️</span>
            <h1 style="font-size: 2.5rem; margin-top: 20px; letter-spacing:-0.04em;">Scale Your Lending</h1>
            <p style="color:var(--muted); font-size:1rem;">Digitize your microfinance branch in minutes with MicroLend.</p>
        </div>

        <form action="../admin/index.php" method="POST">
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:24px;">
                <div class="input-group">
                    <label>Branch / Institution Name</label>
                    <input type="text" placeholder="e.g. Pulilan Micro-Coop" required>
                </div>
                <div class="input-group">
                    <label>Regional Location</label>
                    <input type="text" placeholder="Bulacan, PH" required>
                </div>
            </div>

            <div class="input-group" style="margin-top:24px;">
                <label>Admin Corporate Email</label>
                <input type="email" placeholder="manager@branch.com" required>
            </div>

            <div class="input-group">
                <label>Access Password</label>
                <input type="password" placeholder="••••••••" required>
            </div>

            <div style="background:rgba(0, 56, 255, 0.04); padding:24px; border-radius:20px; border:1px solid rgba(0, 56, 255, 0.1); margin-bottom:40px;">
                <p style="font-size:0.8rem; color:var(--muted);">By clicking Launch, you agree to the <strong>Multi-Tenant Data Ethics Agreement</strong> and regional DTI/SEC compliance standards.</p>
            </div>

            <button type="submit" class="btn btn-primary w-full" style="padding:22px; font-size:1.1rem; border-radius:18px;">Launch Institutional Node</button>
        </form>

        <div class="text-center mt-32">
            <p style="font-size:0.85rem; color:var(--muted);">Already a partner? <a href="login.php" style="color:var(--primary); font-weight:800;">Institutional Login</a></p>
        </div>
    </div>
</body>
</html>
