document.addEventListener('DOMContentLoaded', () => {
    
    // --- GLOBAL: Logout ---
    const logoutBtn = document.querySelector('.logout');
    if(logoutBtn) {
        logoutBtn.addEventListener('click', (e) => {
            if(!confirm("Are you sure you want to log out?")) e.preventDefault();
        });
    }

    // --- GLOBAL: Modal System ---
    const overlay = document.querySelector('.modal-overlay');
    const modals = document.querySelectorAll('.modal');
    
    const openModal = (modalId) => {
        if(overlay) overlay.style.display = 'flex';
        modals.forEach(m => m.style.display = 'none'); 
        const target = document.getElementById(modalId);
        if(target) target.style.display = 'block';
    };

    const closeModal = () => {
        if(overlay) overlay.style.display = 'none';
        modals.forEach(m => m.style.display = 'none');
    };

    if(overlay) overlay.addEventListener('click', (e) => { if(e.target === overlay) closeModal(); });
    document.querySelectorAll('.close-modal, .close-modal-btn').forEach(btn => btn.addEventListener('click', closeModal));


    // ============================================================
    // 1. DASHBOARD & PRODUCTS LOGIC
    // ============================================================
    
    const tableSearch = document.querySelector('.search-input');
    if(tableSearch) {
        tableSearch.addEventListener('keyup', function() {
            const term = this.value.toLowerCase();
            document.querySelectorAll('tbody tr').forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(term) ? '' : 'none';
            });
        });
    }

    const btnAddProduct = document.getElementById('btnAddProduct');
    if(btnAddProduct) {
        btnAddProduct.addEventListener('click', () => {
            document.querySelector('#addProductModal .modal-title').innerText = "Add New Product";
            document.getElementById('productForm').reset();
            openModal('addProductModal');
        });
    }

    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            const name = row.querySelector('.p-name').innerText.trim();
            const price = row.querySelector('.p-price').innerText.replace('₱','').trim();
            const stock = row.querySelector('.p-stock').innerText.trim();

            document.querySelector('#addProductModal .modal-title').innerText = "Edit Product";
            document.querySelector('input[name="p_name"]').value = name;
            document.querySelector('input[name="p_price"]').value = price;
            document.querySelector('input[name="p_stock"]').value = stock;
            
            openModal('addProductModal');
        });
    });

    const btnSaveProduct = document.getElementById('btnSaveProduct');
    if(btnSaveProduct) {
        btnSaveProduct.addEventListener('click', (e) => {
            e.preventDefault();
            const originalText = btnSaveProduct.innerText;
            btnSaveProduct.innerText = "Saving...";
            setTimeout(() => {
                alert("Product Saved Successfully!");
                btnSaveProduct.innerText = originalText;
                closeModal();
            }, 500);
        });
    }

    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function() {
            if(confirm("Are you sure you want to delete this product?")) this.closest('tr').remove();
        });
    });


    // ============================================================
    // 2. ORDERS PAGE LOGIC
    // ============================================================

    const filterTabs = document.querySelectorAll('.filter-tab');
    if(filterTabs.length > 0) {
        filterTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                filterTabs.forEach(t => {
                    t.classList.remove('active');
                    t.style.background = ''; 
                    t.style.color = '';
                    t.style.borderColor = '';
                });
                this.classList.add('active');
                this.style.background = 'var(--primary)';
                this.style.color = '#fff';
                this.style.borderColor = 'var(--primary)';

                const status = this.getAttribute('data-status').toLowerCase();
                document.querySelectorAll('tbody tr').forEach(row => {
                    const badge = row.querySelector('.badge');
                    const rowStatus = badge ? badge.innerText.toLowerCase() : '';
                    
                    if(status === 'all' || rowStatus.includes(status)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
    }

    document.querySelectorAll('.btn-view-order').forEach(btn => {
        btn.addEventListener('click', function() {
            const dataStr = this.getAttribute('data-order');
            if(!dataStr) return;
            
            const data = JSON.parse(dataStr);
            
            document.getElementById('modalTitle').innerText = `Order ${data.id}`;
            document.getElementById('modalCustomer').innerText = data.customer;
            document.getElementById('modalAddress').innerText = data.address;
            document.getElementById('modalDate').innerText = data.date;
            document.getElementById('modalTracking').innerText = data.tracking;
            document.getElementById('modalPaymentStatus').innerText = data.payment;

            const payBanner = document.getElementById('modalPaymentBanner');
            if(data.payment.toLowerCase().includes('unpaid')) {
                payBanner.style.background = '#fff7ed';
                payBanner.style.color = '#9a3412';
                payBanner.style.borderColor = '#fed7aa';
            } else {
                payBanner.style.background = '#f0fdf4';
                payBanner.style.color = '#166534';
                payBanner.style.borderColor = '#bbf7d0';
            }

            for(let i=1; i<=4; i++) {
                const step = document.getElementById(`step${i}`);
                step.className = 't-step'; 
                if (i < data.step) step.classList.add('completed');
                if (i === data.step) step.classList.add('active');
            }

            const itemsContainer = document.getElementById('modalItems');
            itemsContainer.innerHTML = '';
            data.items.forEach(item => {
                itemsContainer.innerHTML += `
                    <div style="padding:10px; border-bottom:1px solid #eee; background:#f9fafb;" class="flex align-center">
                        <div style="width:40px; height:40px; background:#eee; border-radius:6px;"></div> 
                        <div style="flex:1; margin-left:10px;">
                            <div class="font-bold text-sm">${item.name}</div>
                            <div class="text-xs text-muted">Qty: ${item.qty}</div>
                        </div>
                        <div class="font-bold text-sm">${item.price}</div>
                    </div>
                `;
            });

            openModal('viewOrderModal');
        });
    });

    document.querySelectorAll('.btn-ship').forEach(btn => {
        btn.addEventListener('click', function() {
            if(confirm("Mark order as Shipped?")) {
                const row = this.closest('tr');
                const badges = row.querySelectorAll('.badge');
                if(badges.length > 1) {
                    badges[1].className = 'badge';
                    badges[1].style.background = '#bfdbfe';
                    badges[1].style.color = '#1e40af';
                    badges[1].innerText = 'Shipped';
                }
                this.remove();
                alert("Order status updated to Shipped.");
            }
        });
    });

    const checkAll = document.getElementById('checkAll');
    const orderChecks = document.querySelectorAll('.order-check');
    const bulkBtn = document.getElementById('btnBulkShip');

    const toggleBulkBtn = () => {
        const anyChecked = Array.from(orderChecks).some(c => c.checked);
        if(bulkBtn) bulkBtn.style.display = anyChecked ? 'block' : 'none';
    };

    if(checkAll) {
        checkAll.addEventListener('change', function() {
            orderChecks.forEach(c => c.checked = this.checked);
            toggleBulkBtn();
        });
    }
    orderChecks.forEach(c => c.addEventListener('change', toggleBulkBtn));

    if(bulkBtn) {
        bulkBtn.addEventListener('click', () => {
            const count = Array.from(orderChecks).filter(c => c.checked).length;
            if(confirm(`Ship ${count} selected orders?`)) {
                alert("Batch shipping started! Labels generated.");
                orderChecks.forEach(c => {
                    if(c.checked) {
                        const row = c.closest('tr');
                        const badges = row.querySelectorAll('.badge');
                        if(badges.length > 1) {
                            badges[1].className = 'badge';
                            badges[1].style.background = '#bfdbfe';
                            badges[1].style.color = '#1e40af';
                            badges[1].innerText = 'Shipped';
                        }
                        c.checked = false;
                    }
                });
                if(checkAll) checkAll.checked = false;
                toggleBulkBtn();
            }
        });
    }

    const btnPrint = document.querySelector('.btn-print-invoice');
    if(btnPrint) {
        btnPrint.addEventListener('click', () => {
            alert("Sending invoice to printer...");
        });
    }


    // ============================================================
    // 3. SETTINGS LOGIC
    // ============================================================
    window.switchTab = (tabId, element) => {
        document.querySelectorAll('.tab-content').forEach(c => c.style.display = 'none');
        document.getElementById(tabId).style.display = 'block';
        document.querySelectorAll('.settings-nav-item').forEach(n => n.classList.remove('active'));
        element.classList.add('active');
    };

    document.querySelectorAll('.btn-save-settings').forEach(btn => {
        btn.addEventListener('click', () => {
            const original = btn.innerText;
            btn.innerText = "Saving...";
            setTimeout(() => {
                btn.innerText = original;
                alert("Settings updated successfully!");
            }, 500);
        });
    });

    document.querySelectorAll('.upload-box').forEach(box => {
        box.addEventListener('click', () => {
            alert("Opening File Picker...");
        });
    });

    const vacationToggle = document.getElementById('vacationToggle');
    if(vacationToggle) {
        vacationToggle.addEventListener('change', function() {
            if(this.checked) alert("Vacation Mode ENABLED. Your items are now hidden.");
            else alert("Vacation Mode DISABLED. Your store is live.");
        });
    }

    const btnDeleteAccount = document.getElementById('btnDeleteAccount');
    if(btnDeleteAccount) {
        btnDeleteAccount.addEventListener('click', () => {
            if(confirm("WARNING: This will permanently delete your shop. Continue?")) {
                alert("Account deletion request sent to Admin.");
            }
        });
    }


    // ============================================================
    // 4. MESSAGES LOGIC
    // ============================================================
    const chatList = document.querySelectorAll('.chat-item');
    const btnSendMsg = document.querySelector('.btn-send-msg');
    const chatInput = document.querySelector('.chat-input-field');
    const chatArea = document.querySelector('.chat-msgs');

    if(chatList.length > 0) {
        chatList.forEach(item => {
            item.addEventListener('click', function() {
                chatList.forEach(i => i.classList.remove('active'));
                this.classList.add('active');
                
                const userName = this.querySelector('div').innerText; 
                if(chatArea) {
                    chatArea.innerHTML = `
                        <div style="text-align:center; font-size:12px; color:#aaa; margin-bottom:20px;">Conversation with ${userName} started</div>
                        <div class="msg msg-in">Hello! Is the item still available?</div>
                    `;
                }
            });
        });
    }

    if(btnSendMsg && chatInput) {
        const sendMessage = () => {
            const text = chatInput.value.trim();
            if(text) {
                chatArea.insertAdjacentHTML('beforeend', `<div class="msg msg-out">${text}</div>`);
                chatInput.value = '';
                chatArea.scrollTop = chatArea.scrollHeight;
            }
        };
        btnSendMsg.addEventListener('click', sendMessage);
        chatInput.addEventListener('keypress', (e) => {
            if(e.key === 'Enter') sendMessage();
        });
    }
});