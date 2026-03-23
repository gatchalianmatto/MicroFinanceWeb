<?php
// 1. DYNAMIC DEMO DATA
$tenant_id = $_GET['tenant_id'] ?? 'default';

$demos = [
    'coop' => [
        'name' => 'Agri-Green Rural Coop',
        'color' => '#059669', // Deep Green
        'logo' => '🌿',
        'tagline' => 'Cultivating Growth, Together.',
        'description' => 'Supporting our local farmers with sustainable credit for seed, equipment, and livestock.',
        'font' => "'Lora', serif",
        'phone' => '+63 912 345 6789',
        'address' => 'Poblacion Road, Brgy. San Isidro, Leyte',
        'loanProducts' => [
            ['name' => 'Crop Cycle Support', 'min' => 20000, 'max' => 100000],
            ['name' => 'Livestock Purchase', 'min' => 15000, 'max' => 60000],
            ['name' => 'Farm Equipment Lease', 'min' => 50000, 'max' => 250000]
        ]
    ],
    'sme' => [
        'name' => 'SwiftCap SMEs',
        'color' => '#2563eb', // Royal Blue
        'logo' => '⚡',
        'tagline' => 'Fueling Your Business Momentum.',
        'description' => 'Fast-track your SME growth with 24-hour approval and flexible repayment schedules.',
        'font' => "'Inter', sans-serif",
        'phone' => '+63 2 888 7777',
        'address' => '15th Floor, Sky Plaza, Makati City',
        'loanProducts' => [
            ['name' => 'Swift Capital Boost', 'min' => 50000, 'max' => 500000],
            ['name' => 'Inventory Advance', 'min' => 30000, 'max' => 200000],
            ['name' => 'Store Expansion', 'min' => 100000, 'max' => 1000000]
        ]
    ],
    'community' => [
        'name' => 'PeopleFirst S&L',
        'color' => '#6366f1', // Indigo/Purple
        'logo' => '🤝',
        'tagline' => 'Your Partner in Every Life Stage.',
        'description' => 'From emergency funds to tuition fees, we provide a safety net for your family.',
        'font' => "'Outfit', sans-serif",
        'phone' => '+63 32 411 2222',
        'address' => 'People Center, Fuente Osmeña, Baliuag City',
        'loanProducts' => [
            ['name' => 'Family Emergency', 'min' => 5000, 'max' => 25000],
            ['name' => 'Scholarship Loan', 'min' => 10000, 'max' => 50000],
            ['name' => 'Personal Thrift', 'min' => 2000, 'max' => 20000]
        ]
    ],
    'default' => [
         'name' => 'Baliuag City Microfinance',
         'color' => '#10b981',
         'logo' => '🏦',
         'tagline' => 'Empowering Local Entrepreneurs',
         'description' => 'Your trusted partner for micro-credit.',
         'font' => "'Inter', sans-serif",
         'phone' => '+63 32 123 4567',
         'address' => 'Business Blvd, Baliuag City',
         'loanProducts' => [
            ['name' => 'Business Loan', 'min' => 10000, 'max' => 50000]
         ]
    ]
];

$tenant = $demos[$tenant_id] ?? $demos['default'];
$tenant['branchInfo'] = ['address' => $tenant['address'], 'phone' => $tenant['phone'], 'email' => 'contact@'.strtolower($tenant_id).'-micro.ph'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $tenant['name']; ?> | Powered by MicroLend</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        :root { --tenant-primary: <?php echo $tenant['color']; ?>; }
        body { font-family: <?php echo $tenant['font']; ?>; }
        .tenant-hero { padding: 160px 0 100px; background-color: var(--muted-light); text-align: center; border-bottom: 1px solid var(--border); }
        .tenant-hero h1 { font-size: 3rem; font-weight: 800; margin-bottom: 1.5rem; color: #0f172a; }
        .tenant-hero p { font-size: 1.25rem; color: #64748b; margin-bottom: 2rem; max-width: 800px; margin-inline: auto; }
        .btn-apply { background-color: var(--tenant-primary); color: white; padding: 0.75rem 1.50rem; border-radius: var(--radius); font-weight: 700; }
        .btn-apply:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2); }
        .loan-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem; padding: 80px 0; }
        .loan-card { padding: 2.5rem; border-radius: var(--radius); background-color: white; border: 1px solid var(--border); transition: all 0.3s ease; }
        .loan-card:hover { border-color: var(--tenant-primary); transform: translateY(-8px); box-shadow: var(--shadow-lg); }
        .loan-badge { background-color: var(--muted-light); color: var(--tenant-primary); padding: 0.5rem 1rem; border-radius: 100px; font-weight: 700; font-size: 0.85rem; display: inline-block; margin-bottom: 1rem; }
        .tenant-footer { padding: 60px 0; background-color: #f8fafc; border-top: 1px solid var(--border); }
    </style>
</head>
<body>
    <nav class="tenant-nav glass">
        <div class="container flex justify-between align-center h-full">
            <div class="flex align-center" style="gap:1rem;">
                <span style="font-size:1.5rem;"><?php echo $tenant['logo']; ?></span>
                <span class="logo-text" style="font-weight:700;"><?php echo $tenant['name']; ?></span>
            </div>
            <div class="flex align-center" style="gap:2rem;">
                <a href="#about" style="font-weight:600; font-size:0.9rem;">About Us</a>
                <a href="#loans" style="font-weight:600; font-size:0.9rem;">Loan Products</a>
                <a href="../tenant/register.php?tenant_id=<?php echo $tenant_id; ?>" class="btn-apply text-white">Get Loans Now</a>
            </div>
        </div>
    </nav>

    <main>
        <section class="tenant-hero">
            <div class="container">
                <div class="animate-fade-in">
                    <h1 id="preview-hero-tagline"><?php echo $tenant['tagline']; ?></h1>
                    <p id="preview-hero-desc"><?php echo $tenant['description']; ?></p>
                    <div class="flex" style="gap:1rem; justify-content:center;">
                        <a href="#loans" class="btn btn-primary" style="background-color: var(--tenant-primary); color:white;">View All Loans</a>
                        <a href="../tenant/how-it-works.php" class="btn btn-outline">How it Works</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="container">
            <h2 id="preview-loan-title" style="text-align:center; margin-top:80px; font-size:2rem; font-weight:800; display:none;">Loan Products</h2>
            <div class="loan-grid" id="preview-loan-grid">
                <?php foreach ($tenant['loanProducts'] as $loan): ?>
                <div class="loan-card animate-fade-in">
                    <span class="loan-badge">₱<?php echo number_format($loan['min']); ?> - ₱<?php echo number_format($loan['max']); ?></span>
                    <h3><?php echo $loan['name']; ?></h3>
                    <p style="color:var(--muted); margin: 1rem 0;">Short term loan for immediate growth. Approval in 24h.</p>
                    <a href="../tenant/register.php?tenant_id=<?php echo $tenant_id; ?>" class="btn" style="width:100%; border:1px solid var(--tenant-primary); color:var(--tenant-primary); text-align:center;">Register to Apply</a>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <footer class="tenant-footer">
        <div class="container">
            <div class="flex justify-between">
                <div>
                   <h4 style="margin-bottom:1rem;"><?php echo $tenant['name']; ?></h4>
                   <p style="color:var(--muted);"><?php echo $tenant['branchInfo']['address']; ?></p>
                </div>
                <div>
                   <h4 style="margin-bottom:1rem;">Contact Us</h4>
                   <p style="color:var(--muted);">Phone: <?php echo $tenant['branchInfo']['phone']; ?></p>
                   <p style="color:var(--muted);">Email: <?php echo $tenant['branchInfo']['email']; ?></p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // LIVE PREVIEW SYNC LOGIC
        window.addEventListener('message', function(event) {
            const data = event.data;
            if (data.type === 'update_content') {
                if (data.section === 'loans') {
                    const titleEl = document.getElementById('preview-loan-title');
                    const gridEl = document.getElementById('preview-loan-grid');
                    
                    if (data.payload.title) {
                        titleEl.innerText = data.payload.title;
                        titleEl.style.display = 'block';
                    }
                    if (data.payload.description) {
                        // We could add a description element here too
                    }
                }
                
                if (data.section === 'hero') {
                    const taglineEl = document.getElementById('preview-hero-tagline');
                    const descEl = document.getElementById('preview-hero-desc');
                    if (data.payload.tagline) taglineEl.innerText = data.payload.tagline;
                    if (data.payload.description) descEl.innerText = data.payload.description;
                }
            }
        });

        // Notify parent that we are ready
        window.parent.postMessage({ type: 'preview_ready' }, '*');
    </script>
</body>
</html>
