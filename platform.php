<?php
/**
 * MicroLend SaaS Platform - Main Entry Point
 * Implements modern multi-tenancy in PHP.
 */

// 1. Detect Hostname & Tenant
$hostname = $_SERVER['HTTP_HOST'] ?? 'localhost';
$subdomain = explode('.', $hostname)[0];

// 2. Routing Logic
// If it's the main landing page or local host
$is_platform = ($subdomain === 'localhost' || $subdomain === 'microlend' || $subdomain === 'www');

if (!$is_platform) {
    // If it's a tenant e.g. "cebu-micro.localhost"
    // In a real app, we'd fetch tenant config from DB here.
    require_once 'views/tenant_site.php';
    exit;
}

// 3. Render SaaS Landing Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MicroLend | Next-Gen Multi-Tenant Platform for Finance</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .nav { position: fixed; top: 0; left: 0; right: 0; height: 72px; z-index: 50; border-bottom: 1px solid var(--border); }
        .logo { display:flex; align-items: center; border:0; }
        .logo-text { font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 1.5rem; letter-spacing: -0.02em; }
        .nav-links { display: flex; align-items: center; gap: 2rem; }
        .nav-links a { font-weight: 500; font-size: 0.95rem; color: var(--muted); }
        .nav-links a:hover { color: var(--primary); }
        .hero { padding-top: 160px; padding-bottom: 120px; background: radial-gradient(circle at 10% 40%, rgba(37, 99, 235, 0.05) 0%, transparent 40%), radial-gradient(circle at 90% 80%, rgba(99, 102, 241, 0.05) 0%, transparent 40%); }
        .hero-content { display: grid; grid-template-columns: 1fr 1.2fr; align-items: center; gap: 4rem; }
        .hero-title { font-size: 3.5rem; font-weight: 800; margin-bottom: 1.5rem; letter-spacing: -0.04em; }
        .hero-description { font-size: 1.25rem; color: var(--muted); margin-bottom: 2.5rem; max-width: 90%; }
        .hero-image { border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow-lg); border: 1px solid var(--border); }
        .features { padding: 120px 0; background-color: var(--muted-light); }
        .section-header { text-align: center; margin-bottom: 80px; max-width: 700px; margin-left: auto; margin-right: auto; }
        .section-title { font-size: 2.5rem; font-weight: 700; margin-bottom: 1.5rem; }
        .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; }
        .feature-card { padding: 2.5rem; border-radius: var(--radius); background-color: var(--background); transition: all 0.3s ease; border: 1px solid var(--border); }
        .feature-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-lg); }
        .pricing-section { padding: 120px 0; background-color: var(--background); }
        .pricing-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 60px; }
        .pricing-card { padding: 50px 40px; border-radius: 24px; border: 1px solid var(--border); transition: all 0.3s ease; position: relative; overflow: hidden; }
        .pricing-card.popular { border-color: var(--primary); box-shadow: var(--shadow-lg); }
        .pricing-card.popular::before { content: "MOST POPULAR"; position: absolute; top: 20px; right: -35px; background: var(--primary); color: white; padding: 5px 40px; transform: rotate(45deg); font-size: 0.7rem; font-weight: 800; }
        .price { font-size: 3rem; font-weight: 800; margin: 20px 0; }
        .price span { font-size: 1rem; color: var(--muted); font-weight: 500; }
        .feature-list { list-style: none; margin: 30px 0; padding: 0; }
        .feature-list li { margin-bottom: 15px; display: flex; align-items: center; gap: 10px; font-size: 0.95rem; }
        .footer { padding: 80px 0 40px; background-color: var(--brand-black); color: white; }
    </style>
</head>
<body>
    <nav class="nav glass">
        <div class="container flex justify-between align-center h-full">
            <div class="logo">
                <span class="logo-text">Micro<span class="text-gradient">Lend</span></span>
            </div>
            <div class="nav-links">
                <a href="#features" style="font-weight:700;">Features</a>
                <a href="#pricing" style="font-weight:700;">Pricing</a>
                <a href="auth/login.php" class="btn btn-outline" style="border:2px solid var(--primary); color:var(--primary); padding:10px 24px; border-radius:12px;">Admin Portal Login</a>
                <a href="auth/register.php" class="btn btn-primary" style="padding:10px 24px; border-radius:12px;">Start Free Trial</a>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <div class="animate-fade-in">
                        <span style="background:var(--primary-light); color:var(--primary); padding: 0.5rem 1rem; border-radius: 100px; font-weight:600; font-size:0.85rem; margin-bottom:1.5rem; display:inline-block;">Next-Gen Microfinance OS</span>
                        <h1 class="hero-title">The Operating System for <span class="text-gradient">Financial Inclusion</span></h1>
                        <p class="hero-description">Build, manage, and scale your microfinance institution with a modern, multi-tenant website platform. Launch in minutes.</p>
                        <div class="flex align-center" style="gap: 1.5rem;">
                            <a href="auth/register.php" class="btn btn-primary">Get Started Now</a>
                            <a href="showcase.php" class="btn btn-outline">View Demo Tenants</a>
                            <span style="opacity:0.3;">|</span>
                            <a href="auth/login.php" style="color:var(--primary); font-weight:800; font-size:0.9rem;">Existing Admin Login →</a>
                        </div>
                    </div>
                    <div class="hero-image animate-fade-in" style="animation-delay: 0.2s;">
                        <img src="assets/img/hero-dashboard.png" alt="MicroLend Modern Dashboard" style="width:100%; height:auto; display:block; border-radius:24px; box-shadow:var(--shadow-lg);">
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="features">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Everything You Need to Scale</h2>
                    <p style="color:var(--muted); font-size:1.125rem;">Enterprise-grade tools for cooperatives and lending companies.</p>
                </div>

                <div class="feature-grid">
                    <div class="feature-card">
                        <div style="font-size:2rem; margin-bottom:1rem;">🌐</div>
                        <h3>Multi-Tenant Engine</h3>
                        <p style="color:var(--muted);">Fully isolated workspaces for each branch with independent data and settings.</p>
                    </div>
                    <div class="feature-card">
                        <div style="font-size:2rem; margin-bottom:1rem;">🎨</div>
                        <h3>Brand Identity</h3>
                        <p style="color:var(--muted);">Customize colors, logos, and fonts in seconds. No coding required.</p>
                    </div>
                    <div class="feature-card">
                        <div style="font-size:2rem; margin-bottom:1rem;">📱</div>
                        <h3>Modern Templates</h3>
                        <p style="color:var(--muted);">Convert visitors into applicants with high-trust, responsive landing pages.</p>
                    </div>
                    <div class="feature-card">
                        <div style="font-size:2rem; margin-bottom:1rem;">📈</div>
                        <h3>Branch Analytics</h3>
                        <p style="color:var(--muted);">Consolidated data across all branches with real-time reporting dashboards.</p>
                    </div>
                </div>
            </div>
        <section id="pricing" class="pricing-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Transparent <span class="text-gradient">Pricing</span></h2>
                    <p style="color:var(--muted); font-size:1.125rem;">Choose the perfect plan for your institution's digital growth.</p>
                </div>

                <div class="pricing-grid">
                    <!-- SEED PLAN -->
                    <div class="pricing-card">
                        <span style="font-weight:700; color:var(--muted);">SEED</span>
                        <div class="price">₱999 <span>/mo</span></div>
                        <ul class="feature-list">
                            <li>✅ 1 Branch Account</li>
                            <li>✅ Mobile-Responsive Website</li>
                            <li>✅ 500 Client Capacity</li>
                            <li>✅ Email Support</li>
                        </ul>
                        <a href="auth/register.php?plan=seed" class="btn btn-outline" style="width:100%; text-align:center;">Join Seed</a>
                    </div>

                    <!-- GROWTH PLAN -->
                    <div class="pricing-card popular">
                        <span style="font-weight:700; color:var(--primary);">GROWTH</span>
                        <div class="price">₱2,499 <span>/mo</span></div>
                        <ul class="feature-list">
                            <li>✅ 5 Branch Accounts</li>
                            <li>✅ **Branded Android App**</li>
                            <li>✅ Unlimited Clients</li>
                            <li>✅ Priority Support</li>
                        </ul>
                        <a href="auth/register.php?plan=growth" class="btn btn-primary" style="width:100%; text-align:center;">Join Growth</a>
                    </div>

                    <!-- ENTERPRISE PLAN -->
                    <div class="pricing-card">
                        <span style="font-weight:700; color:var(--muted);">ENTERPRISE</span>
                        <div class="price">Custom</div>
                        <ul class="feature-list">
                            <li>✅ Unlimited Branch Accounts</li>
                            <li>✅ Custom Source Code</li>
                            <li>✅ Dedicate Account Manager</li>
                            <li>✅ Advanced AI Analytics</li>
                        </ul>
                        <a href="auth/register.php?plan=enterprise" class="btn btn-outline" style="width:100%; text-align:center;">Contact Sales</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="flex justify-between" style="border-top:1px solid rgba(255,255,255,0.1); padding-top:40px;">
                <p style="color:var(--muted);">&copy; 2026 MicroLend SaaS Platform. Empowering Global Inclusion.</p>
                <div class="flex" style="gap:2rem;">
                    <a href="#" style="color:white;">Privacy</a>
                    <a href="#" style="color:white;">Terms</a>
                    <a href="#" style="color:white;">Status</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
