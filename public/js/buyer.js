document.addEventListener('DOMContentLoaded', () => {
    
    // ============================================================
    // 1. PROFILE TAB SWITCHER (For Settings/Profile Page)
    // ============================================================
    const profileTabs = document.querySelectorAll('.profile-nav-item');
    const tabContents = document.querySelectorAll('.tab-content');

    if (profileTabs.length > 0) {
        profileTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                // Get target ID from data attribute (e.g. data-tab="orders")
                const targetId = this.getAttribute('data-tab');
                
                // 1. Hide all tab contents
                tabContents.forEach(content => {
                    content.classList.remove('active');
                    content.style.display = 'none'; // Fallback ensuring hide
                });

                // 2. Deactivate all nav items
                profileTabs.forEach(nav => nav.classList.remove('active'));

                // 3. Show target content
                const targetContent = document.getElementById(targetId);
                if (targetContent) {
                    targetContent.classList.add('active');
                    targetContent.style.display = 'block';
                }

                // 4. Activate clicked nav item
                this.classList.add('active');
            });
        });
    }

    // ============================================================
    // 2. CHECKOUT PAYMENT SELECTION
    // ============================================================
    // This adds a visual 'selected' class to the parent box of the radio button
    const paymentOptions = document.querySelectorAll('.payment-option');

    if (paymentOptions.length > 0) {
        paymentOptions.forEach(option => {
            option.addEventListener('click', function() {
                // Remove 'selected' style from all options
                paymentOptions.forEach(opt => opt.classList.remove('selected'));
                
                // Add 'selected' style to the clicked one
                this.classList.add('selected');
                
                // Ensure the radio button inside is actually checked
                const radio = this.querySelector('input[type="radio"]');
                if(radio) radio.checked = true;
            });
        });
    }

    // ============================================================
    // 3. FAQ ACCORDION (Support Page)
    // ============================================================
    const faqQuestions = document.querySelectorAll('.faq-question');
    
    if (faqQuestions.length > 0) {
        faqQuestions.forEach(q => {
            q.addEventListener('click', () => {
                const parent = q.parentElement;
                
                // Optional: Close others when opening one
                // document.querySelectorAll('.faq-item').forEach(item => {
                //     if(item !== parent) item.classList.remove('open');
                // });

                parent.classList.toggle('open');
            });
        });
    }

    // ============================================================
    // 4. UTILITIES (Toast Notifications)
    // ============================================================
    // This looks for a Laravel session flash message if you add one to your layout
    const flashMessage = document.querySelector('.alert-success');
    if(flashMessage) {
        setTimeout(() => {
            flashMessage.style.transition = "opacity 0.5s";
            flashMessage.style.opacity = "0";
            setTimeout(() => flashMessage.remove(), 500);
        }, 4000); // Auto-dismiss after 4 seconds
    }

    // Helper for manual toasts (if needed for AJAX later)
    window.showToast = (msg) => {
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.innerText = msg;
        document.body.appendChild(toast);
        
        // Trigger animation
        setTimeout(() => toast.classList.add('show'), 100);
        
        // Remove after 3 seconds
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    };
});