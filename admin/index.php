<?php
/**
 * MicroLend | Platform Owner (Developer) Command Center
 * Central Console for Multi-Tenant Institutional Governance.
 */
require_once '../app/Core/TenantManager.php';
$tenants = TenantManager::getAllTenants();
$total_tenants = count($tenants);

// Calculate some mock/dynamic stats
$active_nodes = 0;
foreach($tenants as $t) { if($t['status'] == 'active') $active_nodes++; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Console | MicroLend Platform</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="admin-layout animate-fade-in">
    <!-- 🏗️ UNIFIED SIDEBAR NAVIGATION -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- 📊 PRIMARY WORKSPACE -->
    <main class="content-wrapper">
        <header class="flex justify-between align-center mb-64">
            <div>
                <h1 style="font-size:2.8rem; letter-spacing:-0.04em;">Platform Command Center</h1>
                <p style="color:var(--muted); font-size:1rem;">Supervising institutional growth and regional node health.</p>
            </div>
            <div class="flex gap-24">
                <button class="btn btn-outline" style="border-radius:14px; padding:14px 28px;">Generate Platform Audit</button>
                <button onclick="openModal()" class="btn btn-primary" style="padding:14px 28px; border-radius:14px;">+ Launch New Node</button>
            </div>
        </header>

        <!-- 🏷️ GLOBAL ANALYTICS STACK -->
        <section class="stat-grid mb-80">
            <div class="data-card">
                <p style="font-size:0.75rem; font-weight:800; color:var(--primary); text-transform:uppercase; margin-bottom:15px;">TOTAL INSTITUTIONS</p>
                <h3 style="font-size:3rem; margin:0;"><?php echo $total_tenants; ?></h3>
                <p style="font-size:0.85rem; color:var(--accent); margin-top:10px; font-weight:700;">+<?php echo rand(1,5); ?> Regional Nodes Today</p>
            </div>
            <div class="data-card">
                <p style="font-size:0.75rem; font-weight:800; color:var(--primary); text-transform:uppercase; margin-bottom:15px;">ACTIVE NODES</p>
                <h3 style="font-size:3rem; margin:0;"><?php echo $active_nodes; ?></h3>
                <p style="font-size:0.85rem; color:var(--muted); margin-top:10px; font-weight:700;">Global Network Health</p>
            </div>
            <div class="data-card">
                <p style="font-size:0.75rem; font-weight:800; color:var(--primary); text-transform:uppercase; margin-bottom:15px;">PLATFORM REVENUE (MRR)</p>
                <h3 style="font-size:3rem; margin:0;">₱<?php echo number_format($total_tenants * 15000, 0); ?></h3>
                <p style="font-size:0.85rem; color:var(--accent); margin-top:10px; font-weight:700;">+₱45k from Trial Switches</p>
            </div>
        </section>

        <!-- 🏗️ ACTIVE INSTITUTIONAL REGISTRY -->
        <section>
            <div class="flex justify-between align-center mb-32">
                <h3 style="margin:0; font-size:1.8rem; letter-spacing:-0.02em;">Regional Institution Registry</h3>
                <a href="#" style="font-size:0.85rem; color:var(--primary); font-weight:800;">View All Tenants →</a>
            </div>

            <?php if (empty($tenants)): ?>
                <div class="data-card" style="text-align:center; padding:64px;">
                    <p style="color:var(--muted);">No institutional nodes discovered yet.</p>
                    <button onclick="openModal()" class="btn btn-primary" style="margin-top:20px;">Provision First Node</button>
                </div>
            <?php else: ?>
                <?php foreach($tenants as $tenant): ?>
                    <div class="pipeline-row">
                        <div style="flex:2;">
                           <span style="font-weight:800; font-size:0.95rem; color:var(--foreground);"><?php echo h($tenant['name']); ?></span>
                           <p style="font-size:0.75rem; color:var(--muted);">Slug: <?php echo h($tenant['slug']); ?></p>
                        </div>
                        <div style="flex:1;">
                            <span style="background:<?php echo $tenant['status'] == 'active' ? '#F0FDF4' : '#FFF7ED'; ?>; color:<?php echo $tenant['status'] == 'active' ? '#16A34A' : '#C2410C'; ?>; padding:6px 12px; border-radius:8px; font-weight:800; font-size:0.7rem; text-transform:uppercase;">
                                <?php echo $tenant['status']; ?> MODE
                            </span>
                        </div>
                        <div style="flex:1;"><span style="font-weight:700; font-size:0.9rem;"><?php echo rand(100, 5000); ?> Clients</span></div>
                        <div style="flex:1;"><span style="font-weight:700; font-size:0.9rem;"><?php echo rand(2, 10); ?> Product Lines</span></div>
                        <div class="flex justify-end" style="flex:2;">
                            <a href="audit.php?id=<?php echo $tenant['id']; ?>" class="btn btn-outline" style="padding:10px 20px; font-size:0.8rem; border-radius:10px; text-decoration:none;">Audit Node</a>
                            <a href="../tenant/index.php?slug=<?php echo $tenant['slug']; ?>" target="_blank" class="btn btn-outline" style="padding:10px 20px; font-size:0.8rem; border-radius:10px; margin-left:12px; text-decoration:none;">Switch View</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>

    <!-- 🏷️ MODAL: LAUNCH NEW INSTITUTION -->
    <div id="launchModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(15,23,42,0.6); z-index:1000; align-items:center; justify-content:center; backdrop-filter:blur(8px);">
        <div class="data-card animate-fade-in" style="width:600px; padding:64px; border-radius:40px;">
            <h2 style="font-size:2.25rem; margin-bottom:20px; letter-spacing:-0.03em;">Provision New Regional Node</h2>
            <p style="color:var(--muted); margin-bottom:40px; font-size:0.95rem;">Authorize a new microfinance branch to access the multi-tenant digital ecosystem.</p>
            
            <form id="formNewNode" action="api/tenant_actions.php" method="POST" style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                <input type="hidden" name="action" value="create">
                
                <!-- Institutional Info -->
                <div class="input-group" style="grid-column: span 2;">
                    <label style="display:block; font-weight:800; font-size:0.8rem; color:var(--muted); margin-bottom:10px;">Corporate Identity Name</label>
                    <input type="text" name="name" required placeholder="e.g. Baliuag Regional" style="width:100%; padding:15px; border-radius:12px; border:1px solid #E2E8F0; background:#F8FAFC;">
                </div>

                <!-- Manager Info (For Users Table) -->
                <div class="input-group">
                    <label style="display:block; font-weight:800; font-size:0.8rem; color:var(--muted); margin-bottom:10px;">Lead Manager Full Name</label>
                    <input type="text" name="manager_name" required placeholder="Full Name" style="width:100%; padding:15px; border-radius:12px; border:1px solid #E2E8F0; background:#F8FAFC;">
                </div>
                <div class="input-group">
                    <label style="display:block; font-weight:800; font-size:0.8rem; color:var(--muted); margin-bottom:10px;">Manager Email (Login)</label>
                    <input type="email" name="manager_email" required placeholder="manager@node.com" style="width:100%; padding:15px; border-radius:12px; border:1px solid #E2E8F0; background:#F8FAFC;">
                </div>
                <div class="input-group">
                    <label style="display:block; font-weight:800; font-size:0.8rem; color:var(--muted); margin-bottom:10px;">Portal Access Password</label>
                    <input type="password" name="manager_password" required placeholder="Secure Password" style="width:100%; padding:15px; border-radius:12px; border:1px solid #E2E8F0; background:#F8FAFC;">
                </div>

                <!-- Unit Details -->
                <div class="input-group">
                    <label style="display:block; font-weight:800; font-size:0.8rem; color:var(--muted); margin-bottom:10px;">Unit / Branch ID</label>
                    <input type="text" name="unit_number" placeholder="Unit #101" style="width:100%; padding:15px; border-radius:12px; border:1px solid #E2E8F0; background:#F8FAFC;">
                </div>
                <div class="input-group">
                    <label style="display:block; font-weight:800; font-size:0.8rem; color:var(--muted); margin-bottom:10px;">Lease / Start Date</label>
                    <input type="date" name="lease_start" style="width:100%; padding:15px; border-radius:12px; border:1px solid #E2E8F0; background:#F8FAFC;">
                </div>

                <div class="flex gap-16" style="grid-column: span 2; margin-top:20px;">
                    <button type="button" class="btn btn-outline" style="flex:1; padding:20px; border-radius:16px;" onclick="toggleModal('modalNode', false)">Abort</button>
                    <button type="submit" class="btn btn-primary" style="flex:2; padding:20px; border-radius:16px;">Deploy Node</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() { document.getElementById('launchModal').style.display = 'flex'; }
        function closeModal() { document.getElementById('launchModal').style.display = 'none'; }

        document.getElementById('provisionForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            try {
                const response = await fetch('api/tenant_actions.php?action=create', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                if (result.success) {
                    alert(result.message);
                    location.reload();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (err) {
                console.error(err);
                alert('Connection failure.');
            }
        });
    </script>
</body>
</html>
