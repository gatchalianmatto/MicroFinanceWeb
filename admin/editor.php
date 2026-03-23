<?php
/**
 * MicroLend SaaS Platform - Website Editor
 * Real-time, block-based editor for microfinance branches.
 */

// Mock Tenant Data
$tenant = [
    'name' => 'Baliuag City Microfinance',
    'id' => 'T-501',
    'subdomain' => 'cebu-city'
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editor | MicroLend Platform</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/editor.css">
    <!-- Lucide Icons (CDN for convenience in mockup) -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="editor-shell">
        <!-- TOP NAVIGATION BAR -->
        <nav class="editor-top-nav glass">
            <div class="nav-left">
                <a href="index.php" class="back-btn"><i data-lucide="chevron-left"></i></a>
                <div class="tenant-switcher">
                    <span class="tenant-icon">🏦</span>
                    <div class="tenant-info">
                        <span class="tenant-name"><?php echo $tenant['name']; ?></span>
                        <span class="tenant-id">Member #<?php echo $tenant['id']; ?></span>
                    </div>
                    <i data-lucide="chevrons-up-down" class="switcher-icon"></i>
                </div>
            </div>

            <div class="nav-center">
                <div class="page-indicator">
                    <span>Editing:</span>
                    <strong>Home Page</strong>
                    <i data-lucide="chevron-down"></i>
                </div>
            </div>

            <div class="nav-right">
                <div class="editor-actions">
                    <button class="action-btn" title="Save Draft"><i data-lucide="save"></i> Save</button>
                    <button class="action-btn" title="Undo"><i data-lucide="undo-2"></i></button>
                    <div class="divider"></div>
                    <button class="btn btn-outline preview-btn">Preview</button>
                    <button class="btn btn-primary publish-btn">Publish Site</button>
                    <a href="../index.php" target="_blank" class="live-link" title="View Live"><i data-lucide="external-link"></i></a>
                </div>
            </div>
        </nav>

        <div class="editor-main">
            <!-- LEFT SIDEBAR: Pages & Sections -->
            <aside class="editor-sidebar">
                <div class="sidebar-tabs">
                    <button class="tab-btn active" data-tab="sections"><i data-lucide="layout-grid"></i></button>
                    <button class="tab-btn" data-tab="pages"><i data-lucide="file-text"></i></button>
                    <button class="tab-btn" data-tab="settings"><i data-lucide="settings-2"></i></button>
                    <button class="tab-btn" data-tab="brand"><i data-lucide="palette"></i></button>
                </div>

                <div class="sidebar-content">
                    <div id="tab-sections" class="tab-pane active">
                        <div class="sidebar-header">
                            <h3>Page Sections</h3>
                            <button class="add-section-btn"><i data-lucide="plus"></i> Add</button>
                        </div>
                        
                        <div class="section-list" id="section-list">
                            <div class="section-item draggable" data-section="hero">
                                <i data-lucide="grip-vertical" class="drag-handle"></i>
                                <span class="section-icon">🏙️</span>
                                <span class="section-name">Hero Banner</span>
                                <i data-lucide="eye" class="toggle-visibility"></i>
                            </div>
                            <div class="section-item draggable" data-section="trust">
                                <i data-lucide="grip-vertical" class="drag-handle"></i>
                                <span class="section-icon">🛡️</span>
                                <span class="section-name">Trust Indicators</span>
                                <i data-lucide="eye" class="toggle-visibility"></i>
                            </div>
                            <div class="section-item draggable active" data-section="loans">
                                <i data-lucide="grip-vertical" class="drag-handle"></i>
                                <span class="section-icon">💰</span>
                                <span class="section-name">Loan Products</span>
                                <i data-lucide="eye" class="toggle-visibility"></i>
                            </div>
                            <div class="section-item draggable" data-section="testimonials">
                                <i data-lucide="grip-vertical" class="drag-handle"></i>
                                <span class="section-icon">💬</span>
                                <span class="section-name">Testimonials</span>
                                <i data-lucide="eye" class="toggle-visibility"></i>
                            </div>
                            <div class="section-item draggable" data-section="cta">
                                <i data-lucide="grip-vertical" class="drag-handle"></i>
                                <span class="section-icon">🎯</span>
                                <span class="section-name">Call to Action</span>
                                <i data-lucide="eye" class="toggle-visibility"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- CENTER: Content Controls -->
            <section class="editor-controls">
                <div class="controls-header">
                    <div class="breadcrumbs">Page > Home > <strong>Loan Products</strong></div>
                    <h2>Section Settings</h2>
                </div>

                <div class="controls-scrollable">
                    <!-- HERO CONTROLS -->
                    <div id="controls-hero" class="section-controls">
                        <div class="control-group">
                            <label>Hero Tagline</label>
                            <input type="text" id="hero-tagline" class="editor-input" value="Empowering Cebuano Entrepreneurs since 1998" placeholder="Enter tagline...">
                        </div>
                        <div class="control-group">
                            <label>Hero Description</label>
                            <textarea id="hero-desc" class="editor-input" rows="3">We provide financial solutions tailored to your small business needs. Micro-loans, savings, and local support.</textarea>
                        </div>
                    </div>

                    <!-- LOAN CONTROLS -->
                    <div id="controls-loans" class="section-controls active">
                        <div class="control-group">
                            <label>Section Title</label>
                            <input type="text" id="loan-title" class="editor-input" value="Tailored Lending Solutions" placeholder="Enter title...">
                        </div>

                        <div class="control-group">
                            <label>Introduction Text</label>
                            <textarea id="loan-desc" class="editor-input" rows="3">Discover our range of financial products designed to help you grow your small business or secure your family's future.</textarea>
                        </div>

                        <div class="control-group">
                            <label>Grid Layout</label>
                            <div class="toggle-group">
                                <button class="toggle-btn active">3 Columns</button>
                                <button class="toggle-btn">2 Columns</button>
                                <button class="toggle-btn">Slider</button>
                            </div>
                        </div>

                        <div class="control-group">
                            <div class="flex justify-between align-center mb-10">
                                <label>Loan Products</label>
                                <button class="btn btn-outline btn-sm">+ Add Product</button>
                            </div>
                            <div class="product-item">
                                <div class="product-summary">
                                    <span>Micro-Business Loan</span>
                                    <i data-lucide="edit-3"></i>
                                </div>
                            </div>
                            <div class="product-item">
                                <div class="product-summary">
                                    <span>Emergency Cash Fund</span>
                                    <i data-lucide="edit-3"></i>
                                </div>
                            </div>
                            <div class="product-item">
                                <div class="product-summary">
                                    <span>Agricultural Support</span>
                                    <i data-lucide="edit-3"></i>
                                </div>
                            </div>
                        </div>

                        <div class="control-group">
                            <label>Card Style</label>
                            <div class="style-select">
                                <div class="style-option active" style="--c: var(--primary);">Elevated</div>
                                <div class="style-option" style="--c: #64748b;">Flat</div>
                                <div class="style-option" style="--c: #10b981;">Glassmorphic</div>
                            </div>
                        </div>

                        <div class="control-group">
                            <label>Show Interest Rates</label>
                            <div class="switch-container">
                                <input type="checkbox" id="show-rates" checked>
                                <label for="show-rates" class="switch"></label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="controls-footer">
                   <button class="btn btn-primary" id="btn-sync" style="width:100%;">Sync Changes</button>
                </div>
            </section>

            <!-- RIGHT: Live Preview -->
            <section class="editor-preview">
                <div class="preview-toolbar">
                    <div class="device-selectors">
                        <button class="device-btn active" data-device="desktop"><i data-lucide="monitor"></i></button>
                        <button class="device-btn" data-device="tablet"><i data-lucide="tablet"></i></button>
                        <button class="device-btn" data-device="mobile"><i data-lucide="smartphone"></i></button>
                    </div>
                    
                    <div class="preview-address-bar">
                        <span>https://cebu-city.microlend.test/</span>
                    </div>

                    <div class="preview-actions">
                        <button class="tool-btn" title="Visitor View"><i data-lucide="user"></i></button>
                        <button class="tool-btn" title="Refresh Preview"><i data-lucide="rotate-ccw"></i></button>
                        <button class="tool-btn" title="Full Screen"><i data-lucide="maximize"></i></button>
                    </div>
                </div>

                <div class="preview-frame-container" id="preview-container">
                    <!-- The actual preview iframe -->
                    <iframe 
                        id="preview-iframe" 
                        src="../views/tenant_site.php?preview=true" 
                        class="preview-iframe desktop"
                    ></iframe>
                </div>
            </section>
        </div>
    </div>

    <script>
        // Initialize Icons
        lucide.createIcons();

        // Basic Editor Simulation
        const previewIframe = document.getElementById('preview-iframe');
        const loanTitleInput = document.getElementById('loan-title');
        const loanDescInput = document.getElementById('loan-desc');
        const deviceBtns = document.querySelectorAll('.device-btn');
        const previewFrame = document.getElementById('preview-iframe');

        // 1. Real-time Message Sync (Mock)
        function updatePreview() {
            const data = {
                type: 'update_content',
                section: 'loans',
                payload: {
                    title: loanTitleInput.value,
                    description: loanDescInput.value
        const heroTaglineInput = document.getElementById('hero-tagline');
        const heroDescInput = document.getElementById('hero-desc');
        
        // Messaging function
        function sendToPreview(section, payload) {
            if (previewIframe.contentWindow) {
                previewIframe.contentWindow.postMessage({
                    type: 'update_content',
                    section: section,
                    payload: payload
                }, '*');
            }
        }

        // Event Listeners for Hero
        heroTaglineInput.addEventListener('input', () => {
             sendToPreview('hero', { tagline: heroTaglineInput.value });
        });
        heroDescInput.addEventListener('input', () => {
             sendToPreview('hero', { description: heroDescInput.value });
        });

        // Event Listeners for Loans
        loanTitleInput.addEventListener('input', () => {
             sendToPreview('loans', { title: loanTitleInput.value });
        });

        // Tab Switching for Sidebar Sections
        const sectionItems = document.querySelectorAll('.section-item');
        const allControlSections = document.querySelectorAll('.section-controls');
        
        sectionItems.forEach(item => {
            item.addEventListener('click', () => {
                sectionItems.forEach(i => i.classList.remove('active'));
                item.classList.add('active');
                
                const section = item.dataset.section;
                const panel = document.getElementById('controls-' + section);
                
                // Hide all panels, show the selected one
                allControlSections.forEach(p => p.style.display = 'none');
                if (panel) panel.style.display = 'block';
            });
        });

        // Device Switching
        const deviceBtns = document.querySelectorAll('.device-btn');
        deviceBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                deviceBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                previewIframe.className = 'preview-iframe ' + btn.dataset.device;
            });
        });

        // Initial setup for panels
        allControlSections.forEach(p => p.style.display = 'none');
        document.getElementById('controls-loans').style.display = 'block';
    </script>
</body>
</html>
