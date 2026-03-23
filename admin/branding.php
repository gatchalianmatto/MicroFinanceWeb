<?php
/**
 * Tenant Branding Settings
 * Customizing identity for the regional branch.
 */
require_once '../app/Core/TenantManager.php';
$tenant = TenantManager::identify();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branding & Identity | <?php echo $tenant['name']; ?></title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
        .card { padding: 40px; background: white; border-radius: 32px; border: 1px solid #F1F5F9; }
        .form-group { margin-bottom: 32px; }
        .form-group label { display: block; font-size: 0.8rem; font-weight: 800; color: var(--muted); margin-bottom: 12px; text-transform: uppercase; }
        .color-preview { width: 48px; height: 48px; border-radius: 14px; border: 4px solid white; box-shadow: 0 0 0 1px #E2E8F0; margin-right: 15px; }
        .input { width: 100%; padding: 16px; border: 1px solid #F1F5F9; border-radius: 14px; font-size: 0.95rem; background: #F8FAFC; }
        
        /* Preview Area */
        .preview-container { border-radius: 32px; border: 1px solid #F1F5F9; background: white; padding: 24px; position: sticky; top: 40px; overflow: hidden; height: fit-content; }
        .mock-browser { border-radius: 14px; border: 1px solid #F1F5F9; background: #FFF; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.05); }
        .mock-nav { height: 48px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; padding: 0 15px; }
        .mock-hero { padding: 40px 20px; text-align: center; background: #F8FAFC; border-radius: 12px; margin: 15px; }
    </style>
</head>
<body class="admin-layout animate-fade-in">
    <!-- 🏗️ UNIFIED SIDEBAR NAVIGATION -->
    <?php include 'includes/sidebar.php'; ?>

    <main class="content-wrapper">
        <header style="display:flex; justify-content:space-between; align-items:center; margin-bottom:64px;">
            <div>
                <h1 style="font-size:2.8rem; letter-spacing:-0.04em;">Branding & Identity</h1>
                <p style="color:var(--muted); font-size:1rem;">Manage how the **<?php echo h($tenant['name']); ?>** node appears to the public.</p>
            </div>
            <div class="flex" style="gap:1rem;">
                <button class="btn btn-outline" style="border-radius:14px; padding:14px 28px;">Discard</button>
                <button class="btn btn-primary" style="border-radius:14px; padding:14px 28px;">Save Final Brand</button>
            </div>
        </header>

        <div class="grid">
            <div class="flex flex-col gap-32">
                <div class="card">
                    <h3 style="margin-top:0; margin-bottom:24px;">Global Style Node</h3>
                    
                    <div class="form-group">
                        <label>Institutional Primary Color</label>
                        <div class="flex align-center">
                           <div id="colorPreview" class="color-preview" style="background-color:<?php echo $tenant['color']; ?>;"></div>
                           <input type="text" class="input" value="<?php echo $tenant['color']; ?>" oninput="updateColor(this.value)">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Institutional Logo Icon</label>
                        <div class="flex align-center" style="gap:15px;">
                           <div style="width:64px; height:64px; background:#F8FAFC; border-radius:16px; display:flex; align-items:center; justify-content:center; border:2px dashed #E2E8F0; font-size:2rem;"><?php echo $tenant['logo']; ?></div>
                           <button class="btn btn-outline" style="font-size:0.8rem; padding:10px 20px; border-radius:10px;">Replace Glyph</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Typography Network</label>
                        <select class="input">
                            <option>Outfit (Modern / Fintech)</option>
                            <option>Inter (Industrial / Clean)</option>
                            <option>Plus Jakarta (Global / Bold)</option>
                        </select>
                    </div>
                </div>

                <div class="card">
                    <h3 style="margin-top:0; margin-bottom:24px;">Regional SEO Meta</h3>
                    <div class="form-group">
                        <label>Search Listing Title</label>
                        <input type="text" class="input" placeholder="e.g. Loans for local entrepreneurs">
                    </div>
                    <div class="form-group">
                        <label>Listing Snippet</label>
                        <textarea class="input" style="height:100px; resize:none;" placeholder="Describe your branch mission..."></textarea>
                    </div>
                </div>
            </div>

            <div class="preview-container">
                <div style="margin-bottom:20px; display:flex; align-items:center; gap:10px;">
                    <div style="width:10px; height:10px; border-radius:50%; background:#10B981; animation: pulse 2s infinite;"></div>
                    <span style="font-size:0.75rem; font-weight:800; color:var(--muted); text-transform:uppercase; letter-spacing:0.05em;">Live Node Preview</span>
                </div>

                <div class="mock-browser">
                    <div class="mock-nav">
                       <div style="font-size:0.8rem; font-weight:900;"><?php echo $tenant['logo']; ?> <?php echo explode(' ', h($tenant['name']))[0]; ?></div>
                       <div class="btn btn-primary" style="border-radius:6px; font-size:0.65rem; padding:6px 14px; background:<?php echo $tenant['color']; ?>; border:none;">Portal Login</div>
                    </div>
                    <div class="mock-hero">
                       <h2 id="previewHeading" style="font-size:1.4rem; font-weight:900; line-height:1.1; margin-bottom:10px; color:<?php echo $tenant['color']; ?>;">Fueling Growth in <?php echo h($tenant['name']); ?></h2>
                       <p style="font-size:0.75rem; color:var(--muted); margin: 0 auto; max-width:90%;">Custom financial solutions for the regional ecosystem.</p>
                       <div class="btn btn-primary" style="background:<?php echo $tenant['color']; ?>; padding: 10px 20px; font-size:0.7rem; margin-top:15px; border-radius:8px; border:none;">Explore Products</div>
                    </div>
                    <div style="padding:0 15px 15px;">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                           <div style="padding:15px; background:#F8FAFC; border-radius:12px; border:1px solid #F1F5F9;">
                              <p style="font-size:0.6rem; font-weight:800; color:var(--muted);">Personal</p>
                              <p style="font-size:0.9rem; font-weight:900; color:<?php echo $tenant['color']; ?>;">₱10k</p>
                           </div>
                           <div style="padding:15px; background:#F8FAFC; border-radius:12px; border:1px solid #F1F5F9;">
                              <p style="font-size:0.6rem; font-weight:800; color:var(--muted);">SME</p>
                              <p style="font-size:0.9rem; font-weight:900; color:<?php echo $tenant['color']; ?>;">₱100k</p>
                           </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function updateColor(val) {
            document.getElementById('colorPreview').style.backgroundColor = val;
            const buttons = document.querySelectorAll('.mock-browser .btn-primary');
            buttons.forEach(btn => btn.style.backgroundColor = val);
            document.getElementById('previewHeading').style.color = val;
            const prices = document.querySelectorAll('.mock-browser p[style*="font-weight:900"]');
            prices.forEach(p => p.style.color = val);
        }
    </script>
</body>
</html>
