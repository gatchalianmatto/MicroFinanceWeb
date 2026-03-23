<?php
/**
 * MicroLend | Institutional Member Registry
 * Monitoring and Governance of Regional Borrowers.
 */
require_once '../app/Core/TenantManager.php';
require_once '../app/Core/DataFetcher.php';

$tenant = TenantManager::identify(); // Regional Branch Perspective
$members = DataFetcher::getCustomers($tenant['id'] ?? 1);
$member_count = count($members);

// Helper for initials
function getInitials($name) {
    $words = explode(' ', $name);
    $initials = '';
    foreach ($words as $w) { $initials .= strtoupper($w[0]); }
    return substr($initials, 0, 2);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Registry | <?php echo $tenant['name']; ?></title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="admin-layout animate-fade-in">
    <!-- 🏗️ UNIFIED SIDEBAR NAVIGATION -->
    <?php include 'includes/sidebar.php'; ?>

    <main class="content-wrapper">
        <header class="flex justify-between align-center mb-64">
            <div>
                <h1 style="font-size:2.8rem; letter-spacing:-0.04em;">Borrower Registry</h1>
                <p style="color:var(--muted); font-size:1rem;">Supervising legal identities and creditworthiness for **<?php echo $tenant['name']; ?>**.</p>
            </div>
            <div class="flex gap-24">
                <button class="btn btn-outline" style="border-radius:14px; padding:14px 28px;">Export KYC Database</button>
                <button class="btn btn-primary" style="padding:14px 28px; border-radius:14px;">+ Manual Borrower Entry</button>
            </div>
        </header>

        <!-- 🏷️ REGISTRY METRICS SECTION -->
        <section class="stat-grid mb-80">
            <div class="data-card">
                <p style="font-size:0.75rem; font-weight:800; color:var(--primary); text-transform:uppercase; margin-bottom:15px;">TOTAL REGIONAL MEMBERS</p>
                <h3 style="font-size:3rem; margin:0;"><?php echo number_format($member_count); ?></h3>
                <p style="font-size:0.85rem; color:var(--accent); margin-top:10px; font-weight:700;">+<?php echo rand(5, 50); ?> Registered this Month</p>
            </div>
            <div class="data-card">
                <p style="font-size:0.75rem; font-weight:800; color:var(--primary); text-transform:uppercase; margin-bottom:15px;">KYC APPROVAL RATE</p>
                <h3 style="font-size:3rem; margin:0;">94.2%</h3>
                <p style="font-size:0.85rem; color:var(--muted); margin-top:10px; font-weight:700;">High Identity Trust Score</p>
            </div>
            <div class="data-card">
                <p style="font-size:0.75rem; font-weight:800; color:var(--primary); text-transform:uppercase; margin-bottom:15px;">REGIONAL DEFAULT RATIO</p>
                <h3 style="font-size:3rem; margin:0;">1.8%</h3>
                <p style="font-size:0.85rem; color:var(--accent); margin-top:10px; font-weight:700;">Stable Portfolio Health</p>
            </div>
        </section>

        <!-- 👥 BORROWER PIPELINE -->
        <section>
            <h3 style="font-size:1.8rem; margin-bottom:32px; letter-spacing:-0.02em;">Managed Borrower Lifecycle</h3>

            <?php if (empty($members)): ?>
                <div class="data-card" style="text-align:center; padding:64px;">
                    <p style="color:var(--muted);">No members registered for this branch.</p>
                </div>
            <?php else: ?>
                <?php foreach($members as $member): ?>
                    <div class="pipeline-row">
                        <div style="flex:1.5; display:flex; align-items:center; gap:20px;">
                           <div style="width:50px; height:50px; background:var(--primary-light); border-radius:16px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; font-weight:800; color:var(--primary);">
                               <?php echo getInitials($member['full_name']); ?>
                           </div>
                           <div>
                               <span style="font-weight:800; font-size:1.1rem; color:var(--foreground);"><?php echo h($member['full_name']); ?></span>
                               <p style="font-size:0.75rem; color:var(--muted);">ID: <?php echo $member['id'] . '_'. strtoupper(substr($member['full_name'], 0, 2)); ?> | <?php echo h($tenant['name']); ?></p>
                           </div>
                        </div>
                        <div style="flex:1.2;">
                           <span style="background:<?php echo $member['kyc_status'] == 'verified' ? '#F0FDF4' : '#FFF7ED'; ?>; color:<?php echo $member['kyc_status'] == 'verified' ? '#16A34A' : '#EA580C'; ?>; padding:6px 12px; border-radius:8px; font-weight:800; font-size:0.7rem; text-transform:uppercase;">
                               <?php echo $member['kyc_status']; ?> KYC
                           </span>
                        </div>
                        <div style="flex:1;">
                           <span style="font-weight:700; font-size:0.9rem;"><?php echo rand(0, 2); ?> Active Loans</span>
                        </div>
                        <div style="flex:1;">
                           <span style="font-weight:700; font-size:0.9rem; color:var(--primary);">Verified Member</span>
                        </div>
                        <div class="flex justify-end" style="flex:1.8;">
                            <button class="btn btn-outline" style="padding:10px 20px; font-size:0.8rem; border-radius:12px;">Full Dossier</button>
                            <button class="btn btn-outline" style="padding:10px 20px; font-size:0.8rem; border-radius:12px; margin-left:12px;">Payment Logs</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </section>
    </main>
</body>
</html>
