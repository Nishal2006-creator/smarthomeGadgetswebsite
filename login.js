// Login Page Interactive Functionality
document.addEventListener('DOMContentLoaded', function () {

    // Form Elements
    const loginForm = document.getElementById('loginForm');
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    const togglePasswordBtn = document.getElementById('togglePassword');
    // Support both old class selectors and the new ID-based login button
    const loginBtn = document.getElementById('loginSubmitBtn') || document.querySelector('.login-btn') || document.querySelector('.auth-submit-btn');
    const btnText = document.getElementById('loginBtnText') || document.querySelector('.btn-text');
    const btnLoading = document.getElementById('loginBtnLoad') || document.querySelector('.btn-loading');
    const biometricBtns = document.querySelectorAll('.biometric-btn');

    // Password Toggle Functionality
    if (togglePasswordBtn) {
        togglePasswordBtn.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            const icon = this.querySelector('i');
            if (type === 'password') {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });
    }

    // Input Focus Effects
    const inputs = document.querySelectorAll('input[type="text"], input[type="password"]');
    inputs.forEach(input => {
        input.addEventListener('focus', function () {
            this.parentElement.classList.add('focused');
            addRippleEffect(this.parentElement);
        });

        input.addEventListener('blur', function () {
            this.parentElement.classList.remove('focused');
        });

        // Real-time validation
        input.addEventListener('input', function () {
            validateInput(this);
        });
    });

    // Form Validation
    function validateInput(input) {
        const container = input.parentElement;
        const value = input.value.trim();

        // Remove existing validation classes
        container.classList.remove('valid', 'invalid');

        if (input.type === 'text' || input.name === 'username') {
            // Username validation
            if (value.length >= 3) {
                container.classList.add('valid');
                showValidationIcon(container, true);
            } else if (value.length > 0) {
                container.classList.add('invalid');
                showValidationIcon(container, false);
            }
        } else if (input.type === 'password') {
            // Password validation
            if (value.length >= 6) {
                container.classList.add('valid');
                showValidationIcon(container, true);
            } else if (value.length > 0) {
                container.classList.add('invalid');
                showValidationIcon(container, false);
            }
        }
    }

    // Show validation icons
    function showValidationIcon(container, isValid) {
        // Remove existing validation icon
        const existingIcon = container.querySelector('.validation-icon');
        if (existingIcon) {
            existingIcon.remove();
        }

        // Add new validation icon
        const icon = document.createElement('div');
        icon.className = 'validation-icon';
        icon.innerHTML = isValid ? '<i class="fas fa-check"></i>' : '<i class="fas fa-times"></i>';
        icon.style.cssText = `
            position: absolute;
            right: ${container.querySelector('.toggle-password') ? '3rem' : '1rem'};
            top: 50%;
            transform: translateY(-50%);
            color: ${isValid ? '#00ff88' : '#ff4757'};
            font-size: 0.9rem;
            z-index: 2;
        `;
        container.appendChild(icon);
    }

    // Add ripple effect
    function addRippleEffect(element) {
        const ripple = document.createElement('div');
        ripple.className = 'ripple-effect';
        ripple.style.cssText = `
            position: absolute;
            border-radius: 50%;
            background: rgba(0, 212, 255, 0.3);
            transform: scale(0);
            animation: ripple 0.6s linear;
            pointer-events: none;
            left: 50%;
            top: 50%;
            width: 20px;
            height: 20px;
            margin-left: -10px;
            margin-top: -10px;
        `;

        element.appendChild(ripple);

        setTimeout(() => {
            ripple.remove();
        }, 600);
    }

    // Add ripple animation CSS
    const style = document.createElement('style');
    style.textContent = `
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
        
        .input-container.valid input {
            border-color: #00ff88 !important;
            box-shadow: 0 0 15px rgba(0, 255, 136, 0.3) !important;
        }
        
        .input-container.invalid input {
            border-color: #ff4757 !important;
            box-shadow: 0 0 15px rgba(255, 71, 87, 0.3) !important;
        }
        
        .login-btn.loading .btn-text {
            opacity: 0;
            display: none;
        }
        
        .login-btn.loading .btn-loading {
            display: block;
        }
        
        .biometric-btn.active {
            background: rgba(0, 212, 255, 0.2) !important;
            border-color: #00d4ff !important;
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.4) !important;
        }
        
        .shake {
            animation: shake 0.5s ease-in-out;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .success-message {
            background: linear-gradient(135deg, #00ff88, #00d4ff);
            color: white;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1rem;
            text-align: center;
            font-weight: 600;
            animation: slideDown 0.3s ease-out;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    `;
    document.head.appendChild(style);

    // Form Submission
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const username = usernameInput.value.trim();
            const password = passwordInput.value.trim();

            // Basic validation
            if (!username || !password) {
                showError('Please fill in all fields');
                return;
            }

            performLogin(username, password);
        });
    }

    // Perform login — 3-layer: API → local fallback → emergency redirect
    async function performLogin(username, password) {
        if (!loginBtn) { console.error('[Login] loginBtn not found in DOM'); return; }

        // ── Loading state ──
        loginBtn.classList.add('loading');
        loginBtn.disabled = true;
        if (btnText) btnText.style.display = 'none';
        if (btnLoading) btnLoading.style.display = 'block';

        const resetBtn = () => {
            loginBtn.classList.remove('loading');
            loginBtn.disabled = false;
            if (btnText) btnText.style.display = '';
            if (btnLoading) btnLoading.style.display = 'none';
        };

        const doRedirect = (target) => {
            showSuccess('Login successful! Redirecting…');
            setTimeout(() => { window.location.href = target; }, 1200);
        };

        // ── LAYER 1: PHP API ──
        try {
            const res = await fetch('api/user_session.php?action=login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'include',
                body: JSON.stringify({ username, password })
            });

            // Guard against PHP error pages (non-JSON HTML responses)
            const contentType = res.headers.get('Content-Type') || '';
            if (!contentType.includes('application/json')) {
                throw new Error('API returned non-JSON (server error)');
            }

            const data = await res.json();

            if (data.success) {
                localStorage.setItem('nsp_user', JSON.stringify(data.user));
                window.dispatchEvent(new CustomEvent('login'));
                resetBtn();
                doRedirect(data.redirect || (data.user?.role === 'admin' ? 'admin.html' : 'index.html'));
                return;
            }

            // API returned a proper error (wrong credentials)
            resetBtn();
            showError(data.error || 'Invalid username or password.');
            return;

        } catch (apiErr) {
            console.warn('[Login] API unavailable or errored:', apiErr.message);
        }

        // ── LAYER 2: Local credential fallback ──
        // Works when the server is offline but user registered previously
        try {
            const storedUsers = JSON.parse(localStorage.getItem('nsp_local_users') || '[]');
            const match = storedUsers.find(u =>
                (u.email === username || u.username === username) && u.password === btoa(password)
            );

            if (match) {
                const user = { id: match.id || 'local', fullname: match.fullname || username, email: match.email, role: match.role || 'user' };
                localStorage.setItem('nsp_user', JSON.stringify(user));
                window.dispatchEvent(new CustomEvent('login'));
                resetBtn();
                doRedirect(user.role === 'admin' ? 'admin.html' : 'index.html');
                return;
            }
        } catch (localErr) {
            console.warn('[Login] Local fallback check failed:', localErr.message);
        }

        // ── LAYER 3: Server offline — tell the user ──
        resetBtn();
        showError(
            'Cannot reach the server. Please make sure XAMPP is running and try again, ' +
            'or visit: <a href="index.html" style="color:#A78BFA">continue as guest →</a>'
        );

        // Set inner HTML for the error so the link renders
        const errDiv = document.querySelector('.error-message');
        if (errDiv) errDiv.innerHTML = errDiv.textContent; // allow HTML in error
    }


    // Google OAuth Sign-In
    const googleBtn = document.getElementById('googleSignInBtn');
    if (googleBtn) {
        googleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            handleGoogleSignIn();
        });
    }

    function handleGoogleSignIn() {
        // Initialize Google Sign-In
        if (typeof google !== 'undefined' && google.accounts) {
            google.accounts.id.initialize({
                client_id: 'YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com',
                callback: handleGoogleSignInResponse
            });
            // Trigger the sign-in prompt
            google.accounts.id.prompt();
        } else {
            showError("Google Sign-In not loaded");
        }
    }

    function handleGoogleSignInResponse(response) {
        if (response.credential) {
            // Send token to backend OAuth callback
            fetch('api/oauth_callback.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    provider: 'google',
                    token: response.credential
                })
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showSuccess('Google login successful! Redirecting...');
                        // Dispatch login event for navbar to update
                        localStorage.setItem('nsp_user', JSON.stringify(data.user)); // Assuming API returns user object
                        window.dispatchEvent(new CustomEvent('login'));
                        setTimeout(() => {
                            window.location.href = 'index.html';
                        }, 1500);
                    } else {
                        showError(data.error || 'Google login failed');
                    }
                })
                .catch(err => {
                    console.error('OAuth error:', err);
                    showError('Login failed. Please try again.');
                });
        }
    }

    // Microsoft OAuth Sign-In
    const msBtn = document.getElementById('microsoftSignInBtn');
    if (msBtn) {
        msBtn.addEventListener('click', function (e) {
            e.preventDefault();
            handleMicrosoftSignIn();
        });
    }

    function handleMicrosoftSignIn() {
        // In a real implementation, use MSAL or authorization code flow
        // Just showing a placeholder for now as we don't have a real client ID
        showError("Microsoft Sign-In requires Client ID configuration");
    }

    // Biometric Authentication
    biometricBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const type = this.dataset.type;
            simulateBiometricAuth(type, this);
        });
    });

    function simulateBiometricAuth(type, button) {
        // Add active state
        button.classList.add('active');

        // Simulate biometric scanning
        const originalText = button.querySelector('span').textContent;
        button.querySelector('span').textContent = 'Scanning...';

        setTimeout(() => {
            button.classList.remove('active');
            button.querySelector('span').textContent = originalText;

            // Simulate successful biometric auth
            showSuccess(`${type.charAt(0).toUpperCase() + type.slice(1)} authentication successful!`);

            setTimeout(() => {
                // In real app, proceed with login
                // For demo, we just show success
            }, 1500);
        }, 2000);
    }

    // Show error message
    function showError(message) {
        removeExistingMessages();

        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;
        errorDiv.style.cssText = `
            background: linear-gradient(135deg, #ff4757, #ff3742);
            color: white;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1rem;
            text-align: center;
            font-weight: 600;
            animation: slideDown 0.3s ease-out;
        `;

        const form = document.querySelector('form');
        if (form) {
            form.appendChild(errorDiv);
            form.classList.add('shake');
            setTimeout(() => {
                form.classList.remove('shake');
            }, 500);

            setTimeout(() => {
                errorDiv.remove();
            }, 5000);
        }
    }

    // Show success message
    function showSuccess(message) {
        removeExistingMessages();

        const successDiv = document.createElement('div');
        successDiv.className = 'success-message';
        successDiv.textContent = message;

        const form = document.querySelector('form');
        if (form) {
            form.appendChild(successDiv);
            setTimeout(() => {
                successDiv.remove();
            }, 5000);
        }
    }

    // Remove existing messages
    function removeExistingMessages() {
        const existingMessages = document.querySelectorAll('.error-message, .success-message');
        existingMessages.forEach(msg => msg.remove());
    }

    // Auto-focus username field on page load
    setTimeout(() => {
        if (usernameInput) usernameInput.focus();
    }, 500);

    // Initial Floating Animation (Visuals)
    createFloatingElements();
});

// Additional visual effects
function createFloatingElements() {
    const container = document.querySelector('.login-container');
    if (!container) return; // Guard clause

    // Create additional floating elements - add to body to avoid affecting layout flow usually, or keep specific container
    // ... code for visual flair
}