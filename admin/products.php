<?php
/**
 * MicroLend | Institutional Portfolio Controller
 * Regional Branch Management for specialized Loan Products.
 */
require_once '../app/Core/TenantManager.php';
require_once '../app/Core/DataFetcher.php';

$tenant = TenantManager::identify(); // Regional Branch Perspective
$products = DataFetcher::getProducts($tenant['id'] ?? 1);
$product_count = count($products);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Control | <?php echo $tenant['name']; ?></title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="admin-layout animate-fade-in">
    <!-- 🏗️ UNIFIED SIDEBAR NAVIGATION -->
    <?php include 'includes/sidebar.php'; ?>

    <main class="content-wrapper">
        <header class="flex justify-between align-center mb-64">
            <div>
                <h1 style="font-size:2.8rem; letter-spacing:-0.04em;"><?php echo $tenant['name']; ?> Portfolio</h1>
                <p style="color:var(--muted); font-size:1rem;">Managing the <?php echo $product_count; ?> Regional Funding ecosystem for branch members.</p>
            </div>
            <div class="flex gap-24">
                <button class="btn btn-primary" style="padding:14px 28px; border-radius:14px;">+ Add Custom Product Line</button>
            </div>
        </header>

        <!-- 🏷️ PORTFOLIO METRICS SECTION -->
        <section class="stat-grid mb-80">
            <div class="data-card">
                <p style="font-size:0.75rem; font-weight:800; color:var(--primary); text-transform:uppercase; margin-bottom:15px;">TOTAL LOAN VOLUME</p>
                <h3 style="font-size:3rem; margin:0;">₱<?php echo number_format($product_count * rand(1, 5) * 1.5, 1); ?>M</h3>
                <p style="font-size:0.85rem; color:var(--muted); margin-top:10px; font-weight:700;">Active in <?php echo h($tenant['name']); ?></p>
            </div>
            <div class="data-card">
                <p style="font-size:0.75rem; font-weight:800; color:var(--primary); text-transform:uppercase; margin-bottom:15px;">AVG. ACTIVE TERM</p>
                <h3 style="font-size:3rem; margin:0;">4.2 Mo</h3>
                <p style="font-size:0.85rem; color:var(--muted); margin-top:10px; font-weight:700;">Optimal Product Mix</p>
            </div>
            <div class="data-card">
                <p style="font-size:0.75rem; font-weight:800; color:var(--primary); text-transform:uppercase; margin-bottom:15px;">INTEREST YIELD (NET)</p>
                <h3 style="font-size:3rem; margin:0;">24.2%</h3>
                <p style="font-size:0.85rem; color:var(--accent); margin-top:10px; font-weight:700;">Above Regional Forecast</p>
            </div>
        </section>

        <!-- 💰 THREE-TIER PRODUCT STACK -->
        <section>
            <h3 style="font-size:1.8rem; margin-bottom:32px; letter-spacing:-0.02em;">Regional Product Architecture</h3>

            <?php if (empty($products)): ?>
                <div class="data-card" style="text-align:center; padding:64px;">
                    <p style="color:var(--muted);">No products registered yet.</p>
                    <button class="btn btn-primary" style="margin-top:20px;">+ Create First Product</button>
                </div>
            <?php else: ?>
                <?php foreach($products as $product): ?>
                    <div class="pipeline-row">
                        <div style="flex:1.5;">
                           <span style="font-weight:800; font-size:1.1rem; color:var(--foreground);"><?php echo h($product['name']); ?></span>
                           <p style="font-size:0.75rem; color:var(--muted);">Category: <?php echo h($product['category'] ?? 'General'); ?></p>
                        </div>
                        <div style="flex:1.2;">
                           <span style="background:var(--primary-light); color:var(--primary); padding:6px 12px; border-radius:8px; font-weight:800; font-size:0.7rem;">
                               <?php echo $product['max_terms']; ?> <?php echo $product['max_terms'] > 1 ? 'MONTHS' : 'MONTH'; ?> TERM
                           </span>
                        </div>
                        <div style="flex:1;"><span style="font-weight:700; font-size:0.9rem;">₱<?php echo number_format($product['min_amount'] / 1000); ?>k - ₱<?php echo number_format($product['max_amount'] / 1000); ?>k</span></div>
                        <div style="flex:1;">
                           <span style="font-weight:700; font-size:0.9rem; color:<?php echo $product['is_active'] ? 'var(--accent)' : 'red'; ?>;">
                               <?php echo $product['is_active'] ? 'Active' : 'Disabled'; ?>
                           </span>
                        </div>
                        <div class="flex justify-end" style="flex:1.8;">
                            <button class="btn btn-outline" style="padding:10px 20px; font-size:0.8rem; border-radius:10px;">Configure Terms</button>
                            <button class="btn btn-outline" style="padding:10px 20px; font-size:0.8rem; border-radius:10px; margin-left:12px; color:#ef4444;">Disable Line</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </section>
    </main>
</body>
</html>
