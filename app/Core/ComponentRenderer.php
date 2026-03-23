<?php
/**
 * MicroLend | Premium Component Renderer
 * Feature: High-Fidelity 'Pricing-Style' Loan Products Grid.
 */

class ComponentRenderer {
    
    public static function renderBlocks($blocks, $tenant) {
        $html = '';
        foreach ($blocks as $block) {
            $html .= self::renderBlock($block, $tenant);
        }
        return $html;
    }

    private static function renderBlock($block, $tenant) {
        $type = $block['type'] ?? 'unknown';
        
        switch ($type) {
            case 'hero':
                return self::renderHero($block, $tenant);
            case 'trust_bar':
                return self::renderTrustBar($block, $tenant);
            case 'loan_cards':
                return self::renderLoanCards($block, $tenant);
            case 'calculator':
                return self::renderCalculator($block, $tenant);
            case 'cta':
                return self::renderCTA($block, $tenant);
            default:
                return "<!-- Unknown block type: $type -->";
        }
    }

    private static function renderHero($data, $tenant) {
        $title = $data['title'] ?? 'The Operating System for Finance';
        $desc = $data['description'] ?? 'Fast and transparent solutions.';
        $bg_img = 'assets/img/hero-bg.png';
        
        return "
        <section class='tenant-hero-wrapper' style=\"
            background: linear-gradient(rgba(15, 23, 42, 0.75), rgba(15, 23, 42, 0.6)), url('$bg_img') no-repeat center center / cover;
            min-height: 85vh;
            display: flex;
            align-items: center;
            color: white;
            padding: 120px 0;
            position: relative;
        \">
            <div class='container animate-fade-in'>
                <div style='max-width: 800px;'>
                    <span style='background:rgba(255,255,255,0.1); color:white; padding: 0.5rem 1rem; border-radius: 100px; font-weight:700; font-size:0.85rem; margin-bottom:1.5rem; display:inline-block; backdrop-filter:blur(10px);'>📍 Baliuag City Branch</span>
                    <h1 style='font-size:4.5rem; color:white !important; margin-bottom:1rem; line-height:1.15; letter-spacing:-0.04em;'>$title</h1>
                    <p style='font-size:1.4rem; color:rgba(255,255,255,0.8) !important; margin-bottom:40px; line-height:1.6;'>$desc</p>
                    <div class='flex' style='gap:20px;'>
                        <a href='auth/register.php' class='btn btn-primary' style='padding: 20px 48px; font-size:1.15rem; background:#10B981; border:none;'>Start Registration</a>
                        <a href='#products' class='btn btn-outline' style='padding: 20px 48px; font-size:1.15rem; color:white !important; border-color:rgba(255,255,255,0.3); background:rgba(255,255,255,0.05); backdrop-filter:blur(10px);'>View Products</a>
                    </div>
                </div>
            </div>
            <div style='position:absolute; bottom:0; left:0; right:0; height:150px; background:linear-gradient(to top, #FFFFFF, transparent); z-index:1;'></div>
        </section>";
    }

    private static function renderTrustBar($data, $tenant) {
        return "
        <section class='trust-bar' style='position:relative; z-index:2; margin-top:-60px;'>
            <div class='container'>
                <div style='background:white; padding:40px; border-radius:32px; box-shadow:var(--shadow-lg); display:flex; justify-content:space-around; opacity:0.95; border:1px solid #F1F5F9;'>
                    <div style='font-weight:800; color:var(--muted); font-size:0.85rem;'>🛡️ SEC REGISTERED</div>
                    <div style='font-weight:800; color:var(--muted); font-size:0.85rem;'>🏦 BSP LICENSED</div>
                    <div style='font-weight:800; color:var(--muted); font-size:0.85rem;'>📜 DTI COMPLIANT</div>
                </div>
            </div>
        </section>";
    }

    private static function renderLoanCards($data, $tenant) {
        return "
        <section id='products' class='py-120' style='background:rgba(0, 56, 255, 0.02);'>
            <div class='container'>
                <header class='text-center mb-64'>
                    <h2 style='font-size:3.5rem; color:var(--foreground) !important; letter-spacing:-0.03em;'>Scale Your Regional Dreams</h2>
                    <p style='color:var(--muted); max-width:600px; margin:0 auto;'>Choose the financing duration that fits your enterprise or family growth goals perfectly.</p>
                </header>

                <div style='display:grid; grid-template-columns:repeat(3, 1fr); gap:30px; align-items: stretch;'>
                    
                    <!-- Card 1: 1 Month -->
                    <div style='background:white; padding:60px 40px; border-radius:40px; border:1px solid #E2E8F0; box-shadow:var(--shadow-sm); display:flex; flex-direction:column;'>
                        <h4 style='font-size:1.1rem; color:var(--muted); margin-bottom:10px;'>Nano-SME Support</h4>
                        <div style='margin-bottom:24px;'>
                           <span style='font-size:3rem; font-weight:800;'>1 Month</span>
                           <span style='color:var(--muted); font-size:0.85rem;'> / term</span>
                        </div>
                        <p style='font-size:0.9rem; color:var(--muted); margin-bottom:40px;'>Perfect for high-turnover inventory and bridging capital for local vendors.</p>
                        
                        <ul style='list-style:none; padding:0; margin:0 0 40px 0; flex-grow:1;'>
                           <li style='margin-bottom:16px; font-size:0.9rem; display:flex; gap:10px;'><span style='color:#10B981;'>✓</span> Up to ₱15,000 Amount</li>
                           <li style='margin-bottom:16px; font-size:0.9rem; display:flex; gap:10px;'><span style='color:#10B981;'>✓</span> Instant Verification</li>
                           <li style='margin-bottom:16px; font-size:0.9rem; display:flex; gap:10px;'><span style='color:#10B981;'>✓</span> Low Interest Rate</li>
                           <li style='margin-bottom:16px; font-size:0.9rem; display:flex; gap:10px;'><span style='color:#10B981;'>✓</span> Daily Repayment Logic</li>
                        </ul>

                        <a href='auth/register.php' class='btn btn-outline w-full' style='padding:18px; border-radius:14px; font-size:0.9rem; background:#F8FAFC;'>Register to Borrow</a>
                    </div>

                    <!-- Card 2: 6 Months (MOST POPULAR) -->
                    <div style='background:white; padding:60px 40px; border-radius:40px; border:2px solid var(--primary); box-shadow:var(--shadow-lg); position:relative; display:flex; flex-direction:column;'>
                        <span style='position:absolute; top:-20px; left:50%; transform:translateX(-50%); background:var(--primary); color:white; padding:8px 20px; border-radius:100px; font-size:0.75rem; font-weight:800; text-transform:uppercase;'>Most Popular</span>
                        <h4 style='font-size:1.1rem; color:var(--muted); margin-bottom:10px;'>Growth Accelerator</h4>
                        <div style='margin-bottom:24px;'>
                           <span style='font-size:3rem; font-weight:800;'>6 Months</span>
                           <span style='color:var(--muted); font-size:0.85rem;'> / term</span>
                        </div>
                        <p style='font-size:0.9rem; color:var(--muted); margin-bottom:40px;'>Ideal for regional cooperatives and expansion-stage agricultural nodes.</p>
                        
                        <ul style='list-style:none; padding:0; margin:0 0 40px 0; flex-grow:1;'>
                           <li style='margin-bottom:16px; font-size:0.9rem; display:flex; gap:10px;'><span style='color:#10B981;'>✓</span> Up to ₱100,000 Amount</li>
                           <li style='margin-bottom:16px; font-size:0.9rem; display:flex; gap:10px;'><span style='color:#10B981;'>✓</span> Flexible Semi-Monthly</li>
                           <li style='margin-bottom:16px; font-size:0.9rem; display:flex; gap:10px;'><span style='color:#10B981;'>✓</span> Priority Support (Mobile)</li>
                           <li style='margin-bottom:16px; font-size:0.9rem; display:flex; gap:10px;'><span style='color:#10B981;'>✓</span> Digital Record Keeping</li>
                        </ul>

                        <a href='auth/register.php' class='btn btn-primary w-full' style='padding:20px;'>Apply for Funding</a>
                    </div>

                    <!-- Card 3: Annual -->
                    <div style='background:white; padding:60px 40px; border-radius:40px; border:1px solid #E2E8F0; box-shadow:var(--shadow-sm); display:flex; flex-direction:column;'>
                        <h4 style='font-size:1.1rem; color:var(--muted); margin-bottom:10px;'>Structural Support</h4>
                        <div style='margin-bottom:24px;'>
                           <span style='font-size:3rem; font-weight:800;'>Annual</span>
                           <span style='color:var(--muted); font-size:0.85rem;'> / term</span>
                        </div>
                        <p style='font-size:0.9rem; color:var(--muted); margin-bottom:40px;'>Long-term structural funding for education, property, and machine resets.</p>
                        
                        <ul style='list-style:none; padding:0; margin:0 0 40px 0; flex-grow:1;'>
                           <li style='margin-bottom:16px; font-size:0.9rem; display:flex; gap:10px;'><span style='color:#10B981;'>✓</span> Unlimited Scaling Potential</li>
                           <li style='margin-bottom:16px; font-size:0.9rem; display:flex; gap:10px;'><span style='color:#10B981;'>✓</span> Monthly Amortization</li>
                           <li style='margin-bottom:16px; font-size:0.9rem; display:flex; gap:10px;'><span style='color:#10B981;'>✓</span> Group-Lending Support</li>
                           <li style='margin-bottom:16px; font-size:0.9rem; display:flex; gap:10px;'><span style='color:#10B981;'>✓</span> 1-on-1 Portfolio Management</li>
                        </ul>

                        <a href='auth/register.php' class='btn btn-outline w-full' style='padding:18px; border-radius:14px; font-size:0.9rem; background:#F8FAFC;'>Enroll Now</a>
                    </div>

                </div>
            </div>
        </section>";
    }

    private static function renderCalculator($data, $tenant) {
        return ""; // Mobile Only according to latest strategy
    }

    private static function renderCTA($data, $tenant) {
        $text = $data['text'] ?? 'Ready to grow with us?';
        return "
        <section class='py-120 text-center' style='background:var(--primary); color:white;'>
            <div class='container'>
                <h2 style='font-size:3rem; margin-bottom:20px; color:white !important; letter-spacing:-0.03em;'>$text</h2>
                <p style='margin-bottom:40px; color:rgba(255,255,255,0.7);'>Initialize your regional membership to access mobile micro-credit nodes.</p>
                <a href='auth/register.php' class='btn' style='background:white; color:var(--primary); font-weight:800; padding: 20px 60px; font-size:1.1rem;'>Commence Enrollment</a>
            </div>
        </section>";
    }
}
