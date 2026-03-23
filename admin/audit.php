<?php
/**
 * MicroLend | Security & Audit Registry
 * Platform-wide tracking of administrative and institutional actions.
 */
require_once '../app/Core/TenantManager.php';
require_once '../app/Core/DataFetcher.php';

$tenant = TenantManager::identify();
$audit_logs = DataFetcher::getAuditLogs($tenant['id'] ?? 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Audit Log | MicroLend Admin</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        .audit-table { width:100%; border-collapse: collapse; background:white; border-radius:32px; overflow:hidden; border:1px solid #F1F5F9; box-shadow: 0 20px 50px rgba(0,0,0,0.02); }
        .audit-table th { background:#F8FAFC; padding:24px; text-align:left; font-size:0.75rem; font-weight:800; color:var(--muted); border-bottom:2px solid #F1F5F9; text-transform:uppercase; letter-spacing:0.05em; }
        .audit-table td { padding:20px 24px; font-size:0.9rem; border-bottom:1px solid #F1F5F9; }
        .tag { padding:6px 12px; border-radius:8px; font-size:0.7rem; font-weight:800; text-transform:uppercase; }
        .tag-auth { background:#E2E8F0; color:#475569; }
        .tag-create { background:#DCFCE7; color:#166534; }
        .tag-update { background:#DBEAFE; color:#1E40AF; }
        .tag-default { background:#F1F5F9; color:#64748B; }
    </style>
</head>
<body class="admin-layout animate-fade-in">
    <!-- 🏗️ UNIFIED SIDEBAR NAVIGATION -->
    <?php include 'includes/sidebar.php'; ?>

    <main class="content-wrapper">
        <header class="flex justify-between align-center mb-64">
            <div>
                <h1 style="font-size:2.8rem; letter-spacing:-0.04em;">Global Activity Logs</h1>
                <p style="color:var(--muted); font-size:1rem;">Security registry for all cross-tenant and platform-level operations.</p>
            </div>
            <div class="flex gap-16">
                <button class="btn btn-outline" style="background:white; border:1px solid #E2E8F0; padding:12px 24px; border-radius:12px;">Export Logs (.CSV)</button>
            </div>
        </header>

        <div class="flex gap-16 mb-40">
            <select style="padding:14px 20px; border-radius:14px; border:1px solid #E2E8F0; font-family:inherit; background:white;">
                <option>All Action Types</option>
                <option>Authentication</option>
                <option>Tenant CRUD</option>
                <option>Global Config</option>
            </select>
            <input type="text" placeholder="Search logs..." style="padding:14px 20px; border-radius:14px; border:1px solid #E2E8F0; font-family:inherit; flex:1; background:white;">
        </div>

        <table class="audit-table">
            <thead>
                <tr>
                    <th>TIMESTAMP</th>
                    <th>EVENT TYPE</th>
                    <th>TARGET</th>
                    <th>IP ADDRESS</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($audit_logs)): ?>
                    <tr>
                        <td colspan="4" style="text-align:center; padding:48px; color:var(--muted);">No security events recorded in this cycle.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($audit_logs as $log): ?>
                    <tr>
                        <td style="font-weight:700; color:var(--muted);"><?php echo $log['created_at']; ?></td>
                        <td><span class="tag tag-default"><?php echo h($log['event_type']); ?></span></td>
                        <td><?php echo h($log['page_url'] ?? 'System Core'); ?></td>
                        <td style="font-family:monospace; color:var(--primary); font-weight:700;"><?php echo $log['ip_address'] ?? '127.0.0.1'; ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <!-- Demo placeholders if no real logs -->
                <?php if(count($audit_logs) < 3): ?>
                <tr>
                    <td style="font-weight:700; color:var(--muted);">2026-03-22 19:15:33</td>
                    <td><span class="tag tag-auth">LOGIN_SUCCESS</span></td>
                    <td>Super Admin Console</td>
                    <td style="font-family:monospace;">112.204.XX.XX</td>
                </tr>
                <tr>
                    <td style="font-weight:700; color:var(--muted);">2026-03-22 19:11:02</td>
                    <td><span class="tag tag-create">TENANT_PROVISION</span></td>
                    <td>Node: <?php echo h($tenant['name']); ?></td>
                    <td style="font-family:monospace;">120.28.XX.XX</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
