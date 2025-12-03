document.addEventListener('DOMContentLoaded', () => {
    
    // --- REGISTER: ROLE TOGGLE LOGIC ---
    const roleSelect = document.getElementById('roleSelect');
    const sellerFields = document.getElementById('sellerFields');

    if (roleSelect && sellerFields) {
        
        // Function to toggle visibility
        const updateSellerFields = () => {
            if (roleSelect.value === 'seller') {
                sellerFields.classList.add('active');
                // Make inputs required
                sellerFields.querySelectorAll('input').forEach(input => input.required = true);
            } else {
                sellerFields.classList.remove('active');
                // Remove required
                sellerFields.querySelectorAll('input').forEach(input => input.required = false);
            }
        };

        // Listen for changes
        roleSelect.addEventListener('change', updateSellerFields);

        // Run immediately on load (Fixes default state issue)
        updateSellerFields();
    }

    // --- REGISTER FORM SUBMIT ---
    // (This part is often handled by PHP/Laravel directly now, 
    // but kept here if you are using the JS simulation)
    const registerForm = document.getElementById('registerForm');
    /* if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            // Remove this block if you want the real PHP form to submit!
            // e.preventDefault(); 
            // ...
        });
    } 
    */
});