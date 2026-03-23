<?php
/**
 * MicroLend | Primary Institutional Gateway (Baliuag Region)
 * Powered by the Multi-Tenant JSON Rendering Engine.
 */
require_once 'app/Core/TenantManager.php';
require_once 'app/Core/ComponentRenderer.php';

// 🏗️ Step 1: Identify the institutional context (Defaults to Baliuag - 1)
$tenant = TenantManager::identify();
$blocks = TenantManager::getBlocksForPage('home');

// 🏢 Step 2: Render Institutional Meta & Header
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $tenant['name']; ?> | Institutional Home</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        /* 🛡️ Institutional Fixes for Root Alignment */
        .register-btn { padding: 12px 24px; border-radius: 12px; font-size: 0.85rem; font-weight: 800 !important; background: var(--primary); color: white !important; }
        .login-btn { padding: 12px 24px; border-radius: 12px; font-size: 0.85rem; font-weight: 800 !important; border: 2px solid var(--primary); color: var(--primary) !important; margin-right: 12px; }
    </style>
</head>
<body class="tenant-portal">
    
    <!-- 🏗️ TOP BAR: Institutional Trust Indicators (Full-Width Maximized) -->
    <header class="top-bar" style="background:#0F172A; color:white; padding:12px 0; border-bottom:1px solid rgba(255,255,255,0.05);">
        <div class="flex justify-between align-center" style="font-size:0.75rem; font-weight:800; padding: 0 60px; width: 100%;">
            <div class="flex gap-20">
                <span>📞 <?php echo $tenant['phone']; ?></span>
                <span>📍 <?php echo $tenant['address']; ?></span>
            </div>
            <div class="flex gap-20">
                <span style="opacity:0.6;">System Status: <span style="color:#10B981;">● Live</span></span>
                <span style="opacity:0.6;">DTI | BSP | SEC Compliant</span>
            </div>
        </div>
    </header>

    <!-- 🏷️ MAIN NAV: Dual-Action Alignment -->
    <nav class="nav glass">
        <div class="container flex justify-between align-center">
            <div class="logo">
                <a href="index.php" class="flex align-center gap-12">
                    <span style="font-size:2.4rem;"><?php echo $tenant['logo']; ?></span>
                    <span style="font-family:'Outfit'; font-weight:800; font-size:1.5rem; letter-spacing:-0.03em;"><?php echo $tenant['name']; ?></span>
                </a>
            </div>
            
            <div class="nav-links flex align-center gap-40">
                <a href="#">Branch Home</a>
                <a href="#products">Loan Products ▾</a>
                <a href="saas.php" style="color:var(--muted); font-size:0.8rem;">About SaaS</a>
                
                <div class="flex" style="margin-left:20px; padding-left:20px; border-left:1px solid #F1F5F9;">
                    <a href="auth/login.php" class="login-btn">Institutional Login</a>
                    <a href="auth/register.php" class="register-btn">Borrower Registration</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="animate-fade-in">
        <!-- 🧩 100% POWERED BY COMPONENT RENDERER -->
        <?php echo ComponentRenderer::renderBlocks($blocks, $tenant); ?>
    </div>

</body>
</html>
