<?php
/**
 * MicroLend | Fast-Access Admin Login Gateway
 * Pre-filled with institutional credentials for the Baliuag City region.
 */
require_once dirname(__DIR__) . '/app/Core/TenantManager.php';
$tenant = TenantManager::identify();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institutional Login | MicroLend Admin</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        .auth-container { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #F8FAFC; padding: 20px; }
        .auth-card { background: white; width: 100%; max-width: 460px; padding: 60px; border-radius: 32px; box-shadow: var(--shadow-lg); border: 1px solid #E2E8F0; }
        .input-group { margin-bottom: 24px; }
        .input-group label { display: block; font-weight: 700; margin-bottom: 8px; font-size: 0.85rem; color: #64748B; }
        .input-group input { width: 100%; padding: 16px; border-radius: 12px; border: 1px solid #E2E8F0; font-family: inherit; font-size: 1rem; }
        .input-group input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(0, 56, 255, 0.1); }
        .quick-access-box { background: #F0F5FF; padding: 15px; border-radius: 12px; margin-bottom: 30px; border: 1px solid #D0E1FF; }
    </style>
</head>
<body>
    <div class="auth-page-wrapper">
        <!-- 🎨 FinTech Mesh Background (Finesse Audit) -->
        <div class="auth-mesh"></div>
        
        <div class="auth-card auth-card-glass animate-fade-in" style="max-width:480px; padding:60px; border-radius:40px;">
            <div class="text-center mb-40">
                <span style="font-size: 3rem;"><?php echo $tenant['logo']; ?></span>
                <h1 style="font-size: 2rem; margin-top: 15px;">Admin Gateway</h1>
                <p style="color: var(--muted); font-size:0.9rem;">Management access for <strong><?php echo $tenant['name']; ?></strong>.</p>
            </div>

            <!-- ⚡ QUICK ACCESS CREDENTIALS BOX -->
            <div class="quick-access-box" style="background:rgba(0, 56, 255, 0.04); border-radius:20px; border:1px solid rgba(0, 56, 255, 0.1); padding:24px; margin-bottom:32px;">
                <p style="font-size:0.75rem; font-weight:800; color:var(--primary); text-transform:uppercase; margin-bottom:12px;">Institutional Test Account:</p>
                <div class="flex justify-between align-center" style="font-size:0.85rem;">
                    <span>Email: <strong>admin@baliuag-micro.com</strong></span>
                </div>
                <div style="font-size:0.85rem; margin-top:8px;">
                    <span>Pass: <strong>admin123</strong></span>
                </div>
            </div>

            <form action="../admin/index.php" method="GET">
                <div class="input-group">
                    <label>Corporate Identity (Email)</label>
                    <input type="email" value="admin@baliuag-micro.com" name="email" required>
                </div>
                
                <div class="input-group">
                    <label>Security Pin (Password)</label>
                    <input type="password" value="admin123" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary w-full" style="padding:20px; font-size:1.1rem; border-radius:16px;">Log In to Hub</button>
            </form>

            <div class="text-center mt-32">
                <a href="../index.php" style="font-size:0.85rem; color:var(--muted); font-weight:700;">← Back to Branch Portal</a>
            </div>
        </div>
    </div>
</body>
</html>
