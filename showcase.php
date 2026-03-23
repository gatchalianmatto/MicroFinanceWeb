<?php
/**
 * MicroLend Platform Showcase
 * Demonstration of the 3 distinct sample tenants.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Platform Showcase | MicroLend SaaS</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .showcase-header { padding: 100px 0 60px; text-align: center; background: radial-gradient(circle at 10% 20%, rgba(37, 99, 235, 0.05) 0%, transparent 40%); }
        .showcase-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 50px; }
        .tenant-card { background: white; border-radius: 24px; border: 1px solid var(--border); overflow: hidden; transition: all 0.3s ease; }
        .tenant-card:hover { transform: translateY(-10px); box-shadow: var(--shadow-lg); border-color: var(--primary); }
        .tenant-preview { height: 200px; position: relative; display: flex; align-items: center; justify-content: center; font-size: 4rem; overflow: hidden; }
        .tenant-details { padding: 30px; }
        .tenant-meta { display: flex; align-items: center; gap: 10px; margin-bottom: 15px; }
        .color-dot { width: 12px; height: 12px; border-radius: 50%; }
        .btn-full { width: 100%; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>
    <header class="showcase-header">
        <div class="container">
            <span style="background:var(--primary-light); color:var(--primary); padding:6px 16px; border-radius:100px; font-weight:700; font-size:0.85rem; margin-bottom:15px; display:inline-block;">Integrated Multi-Tenant Proof of Concept</span>
            <h1 style="font-size:3.5rem; font-weight:800;">One Platform. <span class="text-gradient">Infinite Possibilities.</span></h1>
            <p style="color:var(--muted); font-size:1.25rem; max-width:700px; margin: 20px auto;">Observe how a single core engine powers three completely different financial institutions with isolated branding, products, and management.</p>
        </div>
    </header>

    <main class="container mb-80">
        <div class="showcase-grid">
            <!-- Rural Coop -->
            <div class="tenant-card animate-fade-in">
                <div class="tenant-preview" style="background-color: #ecfdf5;">
                    🌿
                    <div style="position:absolute; bottom:15px; left:15px; font-size:0.7rem; font-weight:800; color:#059669; background:white; padding:4px 10px; border-radius:100px;">RURAL COOPERATIVE</div>
                </div>
                <div class="tenant-details">
                    <div class="tenant-meta">
                        <div class="color-dot" style="background:#059669;"></div>
                        <h3 style="margin:0;">Agri-Green Coop</h3>
                    </div>
                    <p style="color:var(--muted); font-size:0.9rem; height:60px;">Specialized in agricultural credit, crop cycles, and livestock financing for Leyte farmers.</p>
                    <a href="views/tenant_site.php?tenant_id=coop" target="_blank" class="btn btn-primary btn-full" style="background:#059669;">Launch Public Site</a>
                    <a href="admin/editor.php?tenant_id=coop" class="btn btn-outline btn-full">Open Admin Editor</a>
                </div>
            </div>

            <!-- SME Lender -->
            <div class="tenant-card animate-fade-in" style="animation-delay:0.1s;">
                <div class="tenant-preview" style="background-color: #eff6ff;">
                    ⚡
                    <div style="position:absolute; bottom:15px; left:15px; font-size:0.7rem; font-weight:800; color:#2563eb; background:white; padding:4px 10px; border-radius:100px;">BUSINESS LENDING</div>
                </div>
                <div class="tenant-details">
                    <div class="tenant-meta">
                        <div class="color-dot" style="background:#2563eb;"></div>
                        <h3 style="margin:0;">SwiftCap SMEs</h3>
                    </div>
                    <p style="color:var(--muted); font-size:0.9rem; height:60px;">High-speed working capital and inventory loans for urban small businesses in Makati.</p>
                    <a href="views/tenant_site.php?tenant_id=sme" target="_blank" class="btn btn-primary btn-full" style="background:#2563eb;">Launch Public Site</a>
                    <a href="admin/editor.php?tenant_id=sme" class="btn btn-outline btn-full">Open Admin Editor</a>
                </div>
            </div>

            <!-- Community S&L -->
            <div class="tenant-card animate-fade-in" style="animation-delay:0.2s;">
                <div class="tenant-preview" style="background-color: #f5f3ff;">
                    🤝
                    <div style="position:absolute; bottom:15px; left:15px; font-size:0.7rem; font-weight:800; color:#6366f1; background:white; padding:4px 10px; border-radius:100px;">COMMUNITY SAVINGS</div>
                </div>
                <div class="tenant-details">
                    <div class="tenant-meta">
                        <div class="color-dot" style="background:#6366f1;"></div>
                        <h3 style="margin:0;">PeopleFirst S&L</h3>
                    </div>
                    <p style="color:var(--muted); font-size:0.9rem; height:60px;">Focusing on personal thrift, education loans, and emergency family assistance in Cebu.</p>
                    <a href="views/tenant_site.php?tenant_id=community" target="_blank" class="btn btn-primary btn-full" style="background:#6366f1;">Launch Public Site</a>
                    <a href="admin/editor.php?tenant_id=community" class="btn btn-outline btn-full">Open Admin Editor</a>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer" style="background-color:var(--brand-black); padding:40px 0; color:white; text-align:center;">
        <p>&copy; 2026 MicroLend SaaS Ecosystem. Replicated Micro-Service Architecture Demo.</p>
    </footer>
</body>
</html>
