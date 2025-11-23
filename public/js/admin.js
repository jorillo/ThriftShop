document.addEventListener('DOMContentLoaded', () => {
    // 1. Sidebar Active State
    const path = window.location.pathname.split('/').pop();
    document.querySelectorAll('.nav-item').forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === path) link.classList.add('active');
    });

    // --- BUTTON FUNCTIONALITY ---

    // 2. Approve Registration
    document.querySelectorAll('.btn-approve').forEach(btn => {
        btn.addEventListener('click', function() {
            if(confirm("Approve this seller?")) {
                const row = this.closest('tr');
                const badge = row.querySelector('.badge');
                const actions = row.querySelector('.text-right');
                
                badge.className = 'badge success';
                badge.innerText = 'Approved';
                
                // Remove buttons and show Text
                actions.innerHTML = '<span style="color:#166534; font-weight:bold; font-size:12px;">✓ Approved</span>';
            }
        });
    });

    // 3. Reject Registration
    document.querySelectorAll('.btn-reject').forEach(btn => {
        btn.addEventListener('click', function() {
            if(confirm("Reject this application?")) {
                const row = this.closest('tr');
                row.style.opacity = '0.5';
                row.style.background = '#fef2f2';
                this.parentElement.innerHTML = '<span style="color:#991b1b; font-weight:bold; font-size:12px;">✕ Rejected</span>';
            }
        });
    });

    // 4. Suspend/Activate Seller
    document.querySelectorAll('.btn-toggle-status').forEach(btn => {
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            const badge = row.querySelector('.badge');
            const isSuspendAction = this.innerText.trim() === 'Suspend';

            if (isSuspendAction) {
                if(confirm("Suspend this shop?")) {
                    badge.className = 'badge danger';
                    badge.innerText = 'Suspended';
                    this.innerText = 'Activate';
                    this.style.color = '#166534';
                    this.style.borderColor = '#166534';
                }
            } else {
                if(confirm("Activate this shop?")) {
                    badge.className = 'badge success';
                    badge.innerText = 'Active';
                    this.innerText = 'Suspend';
                    this.style.color = '#991b1b';
                    this.style.borderColor = '#991b1b';
                }
            }
        });
    });

    // --- MODAL FUNCTIONALITY ---
    
    const modal = document.querySelector('.modal-overlay');
    const closeBtn = document.querySelector('.close-modal');
    const modalContent = document.getElementById('modalDetails');

    // 5. Open Modal
    document.querySelectorAll('.btn-view').forEach(btn => {
        btn.addEventListener('click', function() {
            // Get data from data-attributes
            const data = JSON.parse(this.getAttribute('data-details'));
            
            // Build HTML
            let html = '';
            for (const [key, value] of Object.entries(data)) {
                // Check if the key is "Business Permit" to render the toggle button
                if (key === 'Business Permit') {
                    html += `
                        <div style="margin-top:15px; border-top:1px dashed #eee; padding-top:10px;">
                            <div class="detail-label" style="margin-bottom:8px;">${key}</div>
                            <button type="button" class="btn-sm btn-toggle-permit" style="width:100%; text-align:center; display:flex; align-items:center; justify-content:center; gap:8px;">
                                <i class="fas fa-eye"></i> View Document
                            </button>
                            <div class="permit-img-container" style="display:none; margin-top:10px; text-align:center;">
                                <img src="${value}" style="max-width:100%; border-radius:8px; border:1px solid #ddd; padding:5px; background:#fafafa;">
                            </div>
                        </div>
                    `;
                } else {
                    html += `
                        <div class="detail-row">
                            <span class="detail-label">${key}</span>
                            <span class="detail-value">${value}</span>
                        </div>
                    `;
                }
            }
            
            if(modalContent) {
                modalContent.innerHTML = html;
                
                // Add Event Listener to the newly created toggle button
                const toggleBtn = modalContent.querySelector('.btn-toggle-permit');
                if(toggleBtn) {
                    toggleBtn.addEventListener('click', function() {
                        const imgContainer = this.nextElementSibling;
                        if (imgContainer.style.display === 'none') {
                            imgContainer.style.display = 'block';
                            this.innerHTML = '<i class="fas fa-eye-slash"></i> Hide Document';
                        } else {
                            imgContainer.style.display = 'none';
                            this.innerHTML = '<i class="fas fa-eye"></i> View Document';
                        }
                    });
                }
            }

            if(modal) modal.style.display = 'flex';
        });
    });

    // 6. Close Modal
    if(closeBtn) {
        closeBtn.addEventListener('click', () => {
            modal.style.display = 'none';
        });
    }

    // Close on outside click
    if(modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.style.display = 'none';
        });
    }
});