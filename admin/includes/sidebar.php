<?php
/**
 * MicroLend | Unified Administrative Navigator
 * Shared Sidebar for all Institutional Dashboards.
 */
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar-nav">
    <!-- 🏗️ INSTITUTIONAL BRANDING (DYNAMIC) -->
    <div class="mb-64" style="padding: 0 10px;">
        <span style="font-size:3rem; display:block; margin-bottom:15px;"><?php echo isset($tenant['logo']) ? $tenant['logo'] : '🏦'; ?></span>
        <h2 style="font-family:'Outfit'; font-size:1.4rem; color:white; margin:0;"><?php echo isset($tenant['name']) ? $tenant['name'] : 'MicroLend Admin'; ?></h2>
        <div style="margin-top:10px; opacity:0.6; font-size:0.7rem; font-weight:800; text-transform:uppercase; letter-spacing:0.05em;">
            Status: <span style="color:var(--accent);">● ONLINE</span>
        </div>
    </div>

    <!-- 🏷️ CONTROL NODES -->
    <nav class="flex flex-col" style="gap:8px;" id="sidebar-links">
        <a href="index.php" class="sidebar-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" data-nav>
            <span style="margin-right:12px;">📊</span> Operational Console
        </a>
        <a href="products.php" class="sidebar-link <?php echo $current_page == 'products.php' ? 'active' : ''; ?>" data-nav>
            <span style="margin-right:12px;">💰</span> Portfolio Control
        </a>
        <a href="members.php" class="sidebar-link <?php echo $current_page == 'members.php' ? 'active' : ''; ?>" data-nav>
            <span style="margin-right:12px;">👥</span> Member Registry
        </a>
        <a href="audit.php" class="sidebar-link <?php echo $current_page == 'audit.php' ? 'active' : ''; ?>" data-nav>
            <span style="margin-right:12px;">🕵️</span> Security & Audit
        </a>
        <a href="branding.php" class="sidebar-link <?php echo $current_page == 'branding.php' ? 'active' : ''; ?>" data-nav>
            <span style="margin-right:12px;">🎨</span> Branch Customizer
        </a>
    </nav>

    <!-- 🔚 EXIT & SWITCHER -->
    <div style="margin-top:auto; padding-top:40px; border-top:1px solid rgba(255,255,255,0.05);">
        <a href="../index.php" class="sidebar-link" style="color:#FF4B2B; opacity:1 !important;">
            <span style="margin-right:12px;">↩</span> Return to Hub
        </a>
    </div>
</aside>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const mainContent = document.querySelector('.content-wrapper');
    const links = document.querySelectorAll('[data-nav]');

    links.forEach(link => {
        link.addEventListener('click', async (e) => {
            e.preventDefault();
            const href = link.getAttribute('href');
            
            // Update active state
            links.forEach(l => l.classList.remove('active'));
            link.classList.add('active');

            // Fetch new content
            try {
                const response = await fetch(href);
                const html = await response.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContent = doc.querySelector('.content-wrapper').innerHTML;
                
                // Animate out
                mainContent.style.opacity = '0';
                mainContent.style.transform = 'translateY(10px)';
                
                setTimeout(() => {
                    mainContent.innerHTML = newContent;
                    mainContent.style.opacity = '1';
                    mainContent.style.transform = 'translateY(0)';
                    
                    // Update URL without reload
                    window.history.pushState({}, '', href);
                    
                    // Re-initialize any scripts in the new content if necessary
                    const scripts = mainContent.querySelectorAll('script');
                    scripts.forEach(oldScript => {
                        const newScript = document.createElement('script');
                        Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
                        newScript.appendChild(document.createTextNode(oldScript.innerHTML));
                        oldScript.parentNode.replaceChild(newScript, oldScript);
                    });
                }, 300);

            } catch (error) {
                console.error('Navigation failed:', error);
            }
        });
    });

    // Handle back/forward browser buttons
    window.addEventListener('popstate', () => {
        const page = window.location.pathname.split('/').pop() || 'index.php';
        const targetLink = document.querySelector(`[href="${page}"]`);
        if (targetLink) targetLink.click();
    });
});
</script>

<style>
    .sidebar-link {
        padding: 16px 20px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.9rem;
        color: rgba(255,255,255,0.5);
        display: flex;
        align-items: center;
        transition: all 0.3s;
        text-decoration: none;
    }
    .sidebar-link:hover {
        background: rgba(255,255,255,0.03);
        color: white !important;
    }
    .sidebar-link.active {
        background: var(--primary);
        color: white !important;
        box-shadow: 0 10px 20px -5px rgba(0, 56, 255, 0.4);
    }
    .content-wrapper {
        transition: opacity 0.3s, transform 0.3s;
    }
</style>
