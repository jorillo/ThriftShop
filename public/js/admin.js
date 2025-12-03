document.addEventListener('DOMContentLoaded', () => {
    
    // --- MODAL ELEMENTS ---
    const modalOverlay = document.querySelector('.modal-overlay');
    const closeButtons = document.querySelectorAll('.close-modal, .close-modal-btn');
    
    // specific elements for Registrations Page
    const togglePermitBtn = document.getElementById('btn-toggle-permit');
    const permitImgContainer = document.getElementById('permit-img-container');
    const permitSection = document.getElementById('modal-permit-section');
    const permitImg = document.getElementById('modal-permit-img');

    // generic element for Orders Page
    const genericModalBody = document.getElementById('modalDetails');

    // --- 1. VIEW DETAILS CLICK (Open Modal) ---
    document.querySelectorAll('.btn-view').forEach(btn => {
        btn.addEventListener('click', function() {
            // Get Data from the button attribute
            const data = JSON.parse(this.getAttribute('data-details'));
            
            // MODE A: Dynamic List (For Orders, Reports, etc.)
            if (genericModalBody) {
                let html = '<ul class="modal-list">';
                for (const [key, value] of Object.entries(data)) {
                    // Skip internal IDs or long descriptions if needed
                    html += `<li class="modal-list-item">
                                <span class="detail-label">${key}:</span> 
                                <span class="detail-value">${value}</span>
                             </li>`;
                }
                html += '</ul>';
                genericModalBody.innerHTML = html;
            }

            // MODE B: Specific Fields (For Registrations/Sellers)
            if(document.getElementById('modal-applicant')) {
                if(data.Applicant) document.getElementById('modal-applicant').textContent = data.Applicant;
                if(data["Shop Name"]) document.getElementById('modal-shop').textContent = data["Shop Name"];
                if(data.Email) document.getElementById('modal-email').textContent = data.Email;
                if(data.Phone) document.getElementById('modal-phone').textContent = data.Phone;
                if(data["Date Joined"]) document.getElementById('modal-date').textContent = data["Date Joined"];
            }

            // Handle Image Logic (Only runs if a Permit URL exists)
            if (data["Business Permit"] && permitSection && permitImg) {
                permitSection.style.display = 'block';
                permitImg.src = data["Business Permit"];
                
                // Reset toggle state
                if(permitImgContainer) permitImgContainer.style.display = 'none';
                if(togglePermitBtn) togglePermitBtn.innerHTML = '<i class="fas fa-eye"></i> View Document';
            } else if (permitSection) {
                permitSection.style.display = 'none';
            }

            // Show Modal
            if(modalOverlay) {
                modalOverlay.style.display = 'flex';
                // Add a small animation class if supported
                modalOverlay.querySelector('.modal').style.animation = 'fadeIn 0.3s ease';
            }
        });
    });

    // --- 2. TOGGLE IMAGE VISIBILITY (Only for Registrations) ---
    if (togglePermitBtn && permitImgContainer) {
        togglePermitBtn.addEventListener('click', function() {
            if (permitImgContainer.style.display === 'none') {
                permitImgContainer.style.display = 'block';
                this.innerHTML = '<i class="fas fa-eye-slash"></i> Hide Document';
            } else {
                permitImgContainer.style.display = 'none';
                this.innerHTML = '<i class="fas fa-eye"></i> View Document';
            }
        });
    }

    // --- 3. CLOSE MODAL LOGIC ---
    function closeModal() {
        if(modalOverlay) modalOverlay.style.display = 'none';
    }

    closeButtons.forEach(btn => btn.addEventListener('click', closeModal));

    if (modalOverlay) {
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) closeModal();
        });
    }
});