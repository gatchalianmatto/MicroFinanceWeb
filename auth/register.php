<?php
/**
 * MicroLend | Secure Multi-Step Registration Wizard
 * Regional Borrower Onboarding for Baliuag City Branch.
 */
require_once '../app/Core/TenantManager.php';
$tenant = TenantManager::identify();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrower Registration | <?php echo $tenant['name']; ?></title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        .register-page { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #F8FAFC; padding: 40px; }
        .wizard-card { background: white; width: 100%; max-width: 580px; padding: 60px; border-radius: 40px; box-shadow: var(--shadow-lg); border: 1px solid #E2E8F0; }
        .step-indicator { display: flex; gap: 8px; margin-bottom: 40px; }
        .step-dot { flex: 1; height: 6px; background: #E2E8F0; border-radius: 10px; transition: 0.3s; }
        .step-dot.active { background: var(--primary); }
        .step-dot.complete { background: var(--accent); }
        
        /* 🪄 Wizard Step Animation */
        .wizard-step { display: none; }
        .wizard-step.active { display: block; animation: slideIn 0.4s ease-out; }
        @keyframes slideIn { from { opacity:0; transform: translateY(10px); } to { opacity:1; transform: translateY(0); } }

        .input-group { margin-bottom: 24px; }
        .input-group label { display: block; font-weight: 700; font-size: 0.85rem; color: #64748B; margin-bottom: 8px; }
        .input-group input { width: 100%; padding: 18px; border-radius: 16px; border: 1.5px solid #F1F5F9; background: #F8FAFC; font-size: 1rem; }
        .input-group input:focus { outline: none; border-color: var(--primary); background: white; box-shadow: 0 0 0 4px rgba(0, 56, 255, 0.05); }
        
        #otp-feedback, #password-feedback { font-size: 0.8rem; margin-top: 8px; font-weight: 600; }
        .error-text { color: #ef4444; }
        .success-text { color: #10B981; }

        .dev-badge { background: #0F172A; color: white; padding: 12px 20px; border-radius: 12px; font-size:0.75rem; margin-top:40px; display:none; }
    </style>
</head>
<body>
    <div class="auth-page-wrapper">
        <!-- 🎨 FinTech Mesh Background (Finesse Audit) -->
        <div class="auth-mesh"></div>

        <div class="wizard-card auth-card-glass animate-fade-in" style="max-width:640px; padding:60px; border-radius:40px;">
            <header class="text-center mb-40">
                <span style="font-size: 3rem;"><?php echo $tenant['logo']; ?></span>
                <h1 style="font-size: 2.25rem; margin-top: 15px;">Become a Member</h1>
                <p style="color:var(--muted); font-size:0.95rem;">Onboarding to the <strong><?php echo $tenant['name']; ?></strong> Ecosystem.</p>
            </header>

            <!-- 📊 Progress Indicator -->
            <div class="step-indicator">
                <div class="step-dot active" id="dot-1"></div>
                <div class="step-dot" id="dot-2"></div>
                <div class="step-dot" id="dot-3"></div>
                <div class="step-dot" id="dot-4"></div>
                <div class="step-dot" id="dot-5"></div>
            </div>

            <form id="registrationWizard" onsubmit="return false;">
                
                <!-- 🛡️ STEP 1: EMAIL OTP -->
                <div class="wizard-step active" id="step-1">
                    <h3>Verify Your Identity</h3>
                    <p class="mb-24" style="font-size:0.9rem; color:var(--muted);">We'll send a 6-digit security code to your email.</p>
                    
                    <div class="input-group">
                        <label>Business / Personal Email</label>
                        <input type="email" id="reg-email" placeholder="maria@baliuag.com" required>
                    </div>

                    <div id="otp-entry" style="display:none;">
                       <div class="input-group">
                          <label>Enter 6-Digit OTP</label>
                          <input type="text" id="reg-otp" maxlength="6" placeholder="000000" style="letter-spacing:10px; text-align:center; font-weight:800;">
                       </div>
                       <div id="otp-feedback"></div>
                    </div>

                    <button type="button" id="btn-send-otp" class="btn btn-primary w-full py-16" style="border:none;">Send Verification Code</button>
                    <button type="button" id="btn-verify-otp" class="btn btn-primary w-full py-16" style="display:none; border:none;">Verify Code</button>
                </div>

                <!-- 👤 STEP 2: PERSONAL INFO -->
                <div class="wizard-step" id="step-2">
                    <h3>Account Profile</h3>
                    <div class="input-group">
                        <label>Full Legal Name</label>
                        <input type="text" id="reg-name" placeholder="Maria Clara" required>
                    </div>
                    <div class="input-group">
                        <label>Desired Username</label>
                        <input type="text" id="reg-username" placeholder="mariaclara_22" required>
                    </div>
                    <button type="button" onclick="nextStep(3)" id="btn-next-2" class="btn btn-primary w-full py-16" style="border:none;">Continue Setup</button>
                </div>

                <!-- 🔑 STEP 3: SECURITY -->
                <div class="wizard-step" id="step-3">
                    <h3>Secure Your Account</h3>
                    <div class="input-group">
                        <label>Password (Min 8 Chars, Upper/Lower/Num)</label>
                        <input type="password" id="reg-pass" required>
                    </div>
                    <div class="input-group">
                        <label>Confirm Password</label>
                        <input type="password" id="reg-confirm" required>
                    </div>
                    <div id="password-feedback"></div>
                    <button type="button" id="btn-next-3" onclick="nextStep(4)" class="btn btn-primary w-full py-16" style="border:none;" disabled>Continue Security</button>
                </div>

                <!-- 🏠 STEP 4: ADDITIONAL INFO -->
                <div class="wizard-step" id="step-4">
                    <h3>Contact & Residency</h3>
                    <div class="input-group">
                        <label>Mobile Number (+63)</label>
                        <input type="text" id="reg-phone" placeholder="912 345 6789" required>
                    </div>
                    <div class="input-group">
                        <label>Full Residential Address</label>
                        <input type="text" id="reg-address" placeholder="Brgy. Paitan, Baliuag, Bulacan" required>
                    </div>
                    <button type="button" onclick="nextStep(5)" class="btn btn-primary w-full py-16" style="border:none;">Final Review</button>
                </div>

                <!-- ✅ STEP 5: REVIEW -->
                <div class="wizard-step" id="step-5">
                    <h3>Final Membership Review</h3>
                    <div style="background:#F8FAFC; padding:30px; border-radius:20px; border:1px solid #F1F5F9;" class="mb-40">
                       <p style="font-size:0.85rem;"><strong>Email:</strong> <span id="rev-email"></span></p>
                       <p style="font-size:0.85rem;"><strong>Name:</strong> <span id="rev-name"></span></p>
                       <p style="font-size:0.85rem;"><strong>Phone:</strong> <span id="rev-phone"></span></p>
                       <p style="font-size:0.85rem;"><strong>Institution:</strong> <?php echo $tenant['name']; ?></p>
                    </div>
                    <p style="font-size:0.8rem; color:var(--muted);" class="mb-24">By clicking Complete, you certify that all information is legal and correct for the Baliuag City institution.</p>
                    <button type="button" onclick="finalizeRegistration()" class="btn btn-primary w-full py-16" style="border:none;">Complete Registration</button>
                </div>

            </form>

            <div id="dev-sync" class="dev-badge">
               💻 DEV SYNC: OTP Code is <strong id="dev-otp">...</strong> (Checking Logs)
            </div>

            <div class="text-center mt-32" style="display:none;">
                <p style="font-size:0.85rem;">Already a partner? <a href="login.php" style="color:var(--primary); font-weight:700;">Sign In</a></p>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 1;

        // --- 🛡️ OTP LOGIC ---
        document.getElementById('btn-send-otp').onclick = async function() {
            const email = document.getElementById('reg-email').value;
            if(!email) return alert('Email required');
            
            const res = await fetch(`../api/auth/otp.php?action=send`, {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `email=${encodeURIComponent(email)}`
            });
            const data = await res.json();
            
            if(data.success) {
                document.getElementById('otp-entry').style.display = 'block';
                document.getElementById('btn-send-otp').style.display = 'none';
                document.getElementById('btn-verify-otp').style.display = 'block';
                document.getElementById('reg-email').disabled = true;
                
                // Show in dev badge for testing
                document.getElementById('dev-sync').style.display = 'block';
                document.getElementById('dev-otp').innerText = data.DEBUG_CODE;
                
                alert('Verification code sent! (Check Dev Console/Badge)');
            }
        };

        document.getElementById('btn-verify-otp').onclick = async function() {
            const otp = document.getElementById('reg-otp').value;
            const email = document.getElementById('reg-email').value;
            
            const res = await fetch(`../api/auth/otp.php?action=verify`, {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `otp=${otp}&email=${encodeURIComponent(email)}`
            });
            const data = await res.json();
            
            if(data.success) {
                document.getElementById('otp-feedback').innerHTML = '<span class="success-text">Email Verified!</span>';
                document.getElementById('dot-1').classList.add('complete');
                setTimeout(() => nextStep(2), 500);
            } else {
                document.getElementById('otp-feedback').innerHTML = `<span class="error-text">${data.message}</span>`;
            }
        };

        // --- 🪄 NAVIGATION ---
        function nextStep(step) {
            document.querySelectorAll('.wizard-step').forEach(s => s.classList.remove('active'));
            document.getElementById(`step-${step}`).classList.add('active');
            
            document.getElementById(`dot-${step}`).classList.add('active');
            if(step > 1) document.getElementById(`dot-${step-1}`).classList.add('complete');
            
            currentStep = step;
            if(step === 5) populateReview();
        }

        function populateReview() {
            document.getElementById('rev-email').innerText = document.getElementById('reg-email').value;
            document.getElementById('rev-name').innerText = document.getElementById('reg-name').value;
            document.getElementById('rev-phone').innerText = document.getElementById('reg-phone').value;
        }

        // --- 🔐 VALIDATION ---
        document.getElementById('reg-pass').onkeyup = validatePassword;
        document.getElementById('reg-confirm').onkeyup = validatePassword;

        function validatePassword() {
            const p = document.getElementById('reg-pass').value;
            const c = document.getElementById('reg-confirm').value;
            const feedback = document.getElementById('password-feedback');
            const btn = document.getElementById('btn-next-3');

            const hasUpper = /[A-Z]/.test(p);
            const hasLower = /[a-z]/.test(p);
            const hasNum = /[0-9]/.test(p);
            const isLong = p.length >= 8;
            const match = p === c && p !== '';

            if(isLong && hasUpper && hasLower && hasNum && match) {
                feedback.innerHTML = '<span class="success-text">Security Standard Met ✓</span>';
                btn.disabled = false;
            } else {
                feedback.innerHTML = '<span class="error-text">Requirement: 8+ chars, Upper, Lower, Number. Match Required.</span>';
                btn.disabled = true;
            }
        }

        async function finalizeRegistration() {
            // 🚀 SUCCESS STATE: Show Download APK UI
            document.getElementById('registrationWizard').style.display = 'none';
            document.querySelector('.step-indicator').style.display = 'none';
            
            const successHTML = `
                <div class="text-center animate-fade-in" style="padding:40px 0;">
                    <div style="font-size:4rem; margin-bottom:24px;">🎉</div>
                    <h2 style="font-size:2rem; margin-bottom:12px;">Account Secured!</h2>
                    <p style="color:var(--muted); margin-bottom:40px;">You are now an official member of the <strong>${document.getElementById('rev-name').innerText}</strong> regional node. Download the mobile app to start your loan application.</p>
                    
                    <div style="background:#F0F5FF; padding:32px; border-radius:24px; border:1px solid #D0E1FF; margin-bottom:40px;">
                        <p style="font-size:0.85rem; font-weight:800; color:var(--primary); margin-bottom:16px; text-transform:uppercase;">Institutional Mobile Node:</p>
                        <a href="#" class="btn btn-primary w-full" style="padding:24px; font-size:1.1rem; text-decoration:none; display:block; opacity:0.8; cursor:not-allowed;">📥 Download APK (COMING SOON)</a>
                        <p style="font-size:0.75rem; color:var(--muted); margin-top:20px;">Verification ID: **SEC_REG_${Math.random().toString(36).substr(2, 9).toUpperCase()}**</p>
                    </div>

                    <a href="../index.php" style="color:var(--primary); font-weight:700; font-size:0.9rem;">Return to Branch Home</a>
                </div>
            `;
            
            document.querySelector('.wizard-card').innerHTML = successHTML;
        }
    </script>
</body>
</html>
