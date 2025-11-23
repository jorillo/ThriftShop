document.addEventListener('DOMContentLoaded', () => {
    
    // --- REGISTER: ROLE TOGGLE LOGIC ---
    const roleSelect = document.getElementById('roleSelect');
    const sellerFields = document.getElementById('sellerFields');

    if (roleSelect && sellerFields) {
        roleSelect.addEventListener('change', function() {
            if (this.value === 'seller') {
                sellerFields.classList.add('active');
                // Add 'required' attribute to inputs inside seller fields
                sellerFields.querySelectorAll('input').forEach(input => input.required = true);
            } else {
                sellerFields.classList.remove('active');
                // Remove 'required' attribute
                sellerFields.querySelectorAll('input').forEach(input => input.required = false);
            }
        });
    }

    // --- REGISTER FORM SUBMIT ---
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const btn = registerForm.querySelector('button');
            const role = document.getElementById('roleSelect').value;
            
            btn.innerText = 'Creating Account...';
            btn.disabled = true;

            setTimeout(() => {
                if (role === 'seller') {
                    alert("Application Submitted! Please wait for Admin approval.");
                } else {
                    alert("Account created! Redirecting to login...");
                }
                // Updated to Laravel Route
                window.location.href = '/login';
            }, 1000);
        });
    }

    // --- LOGIN FORM ---
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const email = document.getElementById('email').value.toLowerCase();
            const password = document.getElementById('password').value;
            const btn = loginForm.querySelector('button');
            const errorMsg = document.getElementById('errorMsg');

            // Reset UI
            if(errorMsg) errorMsg.style.display = 'none';
            const originalText = btn.innerText;
            btn.innerText = 'Signing In...';
            btn.disabled = true;

            // Simulate Network Request
            setTimeout(() => {
                if (email && password) {
                    // Mock Routing Logic - Updated to Laravel Routes
                    if (email.includes('admin')) {
                        window.location.href = '/admin/dashboard';
                    } else if (email.includes('seller')) {
                        window.location.href = '/seller/dashboard';
                    } else {
                        // Default Buyer
                        window.location.href = '/shop';
                    }
                } else {
                    // Show Error
                    btn.innerText = originalText;
                    btn.disabled = false;
                    if(errorMsg) {
                        errorMsg.style.display = 'block';
                        errorMsg.innerText = 'Invalid credentials. Please try again.';
                    }
                }
            }, 800);
        });
    }

    // --- FORGOT PASSWORD FORM ---
    const forgotForm = document.getElementById('forgotForm');
    if (forgotForm) {
        forgotForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const btn = forgotForm.querySelector('button');
            btn.innerText = 'Sending...';
            btn.disabled = true;

            setTimeout(() => {
                alert("Reset link sent to your email!");
                // Updated to Laravel Route
                window.location.href = '/login';
            }, 1000);
        });
    }
});