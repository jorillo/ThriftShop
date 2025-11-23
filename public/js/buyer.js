document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. PRODUCT DATABASE ---
    const products = [
        { id: 1, name: "Wide-leg Trousers", price: 150, img: "image1.png", cat: "bottoms" },
        { id: 2, name: "Urban Graphic Tee", price: 300, img: "image2.png", cat: "tops" },
        { id: 3, name: "Navy Wrap Dress", price: 550, img: "image3.png", cat: "dresses" },
        { id: 4, name: "Classic Blue Jeans", price: 400, img: "image4.png", cat: "bottoms" },
        { id: 5, name: "Basic Tee Bundle", price: 800, img: "image5.png", cat: "tops" },
        { id: 6, name: "Fuchsia Blouse", price: 350, img: "image6.png", cat: "tops" },
        { id: 7, name: "Red Evening Gown", price: 1200, img: "image7.png", cat: "dresses" },
        { id: 8, name: "Brown Tailored Pants", price: 450, img: "image8.png", cat: "bottoms" },
        { id: 9, name: "Olive Button Down", price: 320, img: "image9.png", cat: "tops" },
        { id: 10, name: "Rock Band Tee", price: 280, img: "image10.png", cat: "tops" },
        { id: 11, name: "Panda Graphic Tee", price: 250, img: "image11.png", cat: "tops" },
        { id: 12, name: "Green Peace Tee", price: 260, img: "image12.png", cat: "tops" }
    ];

    // --- 2. CART SYSTEM ---
    const getCart = () => JSON.parse(localStorage.getItem('thriftCart')) || [];
    const saveCart = (cart) => localStorage.setItem('thriftCart', JSON.stringify(cart));

    const updateBadge = () => {
        const cart = getCart();
        const count = cart.reduce((sum, item) => sum + item.qty, 0);
        const badges = document.querySelectorAll('.cart-badge');
        badges.forEach(b => {
            b.innerText = count;
            b.style.display = count > 0 ? 'block' : 'none';
        });
    };

    const showToast = (msg) => {
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.innerText = msg;
        document.body.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 100);
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    };

    // EXPOSED GLOBALLY: Add to Cart Function
    window.addToCart = (id, redirect = false) => {
        const product = products.find(p => p.id == id);
        
        if(!product) {
            console.error("Product not found for ID:", id);
            return;
        }

        let cart = getCart();
        const existing = cart.find(item => item.id == id);
        
        if(existing) {
            existing.qty++;
        } else {
            cart.push({ ...product, qty: 1 });
        }
        
        saveCart(cart);
        updateBadge();

        if (redirect) {
            window.location.href = '/checkout';
        } else {
            showToast(`${product.name} added to cart!`);
        }
    };

    // EXPOSED GLOBALLY: Change Quantity (for Cart Page)
    window.changeQty = (index, delta) => {
        let cart = getCart();
        cart[index].qty += delta;
        if(cart[index].qty <= 0) cart.splice(index, 1);
        saveCart(cart);
        updateBadge();
        const cartTableBody = document.getElementById('cartTableBody');
        if(cartTableBody) renderCartTable();
    };

    // Init Badge on Load
    updateBadge();


    // --- 3. PAGE SPECIFIC LOGIC ---

    // A. HOME PAGE (Grid)
    const productGrid = document.getElementById('productGrid');
    if(productGrid) {
        const renderProducts = (filter = 'all', search = '') => {
            productGrid.innerHTML = '';
            const filtered = products.filter(p => {
                const matchesCat = filter === 'all' || p.cat === filter;
                const matchesSearch = p.name.toLowerCase().includes(search.toLowerCase());
                return matchesCat && matchesSearch;
            });

            if(filtered.length === 0) {
                productGrid.innerHTML = '<div class="text-muted text-center w-full" style="grid-column:1/-1;">No products found.</div>';
                return;
            }

            filtered.forEach(p => {
                productGrid.innerHTML += `
                    <a href="product?id=${p.id}" class="product-card">
                        <img src="/assets/${p.img}" class="p-img">
                        <span class="p-title">${p.name}</span>
                        <span class="p-price">₱${p.price}.00</span>
                    </a>
                `;
            });
        };

        renderProducts(); 
        const searchInput = document.getElementById('searchInput');
        if(searchInput) searchInput.addEventListener('keyup', (e) => renderProducts('all', e.target.value));

        document.querySelectorAll('.pill').forEach(pill => {
            pill.addEventListener('click', function() {
                document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
                this.classList.add('active');
                renderProducts(this.getAttribute('data-cat'), searchInput ? searchInput.value : '');
            });
        });
    }

    // B. PRODUCT DETAILS PAGE
    const detailContainer = document.getElementById('productDetail');
    if(detailContainer) {
        const params = new URLSearchParams(window.location.search);
        const id = params.get('id') || 1; 
        const product = products.find(p => p.id == id);

        if(product) {
            document.getElementById('pMainImg').src = `/assets/${product.img}`;
            document.getElementById('pTitle').innerText = product.name;
            document.getElementById('pPrice').innerText = `₱${product.price}.00`;
            
            const btnAdd = document.getElementById('btnAddToCart');
            const btnBuy = document.getElementById('btnBuyNow');

            if(btnAdd) btnAdd.addEventListener('click', () => window.addToCart(product.id, false));
            if(btnBuy) btnBuy.addEventListener('click', () => window.addToCart(product.id, true));
        }
    }

    // C. CART PAGE RENDERER
    const cartTableBody = document.getElementById('cartTableBody');
    const renderCartTable = () => {
        if(!cartTableBody) return;
        
        const cart = getCart();
        cartTableBody.innerHTML = '';
        let total = 0;

        if(cart.length === 0) {
            cartTableBody.innerHTML = '<tr><td colspan="4" class="text-center" style="padding:40px;">Your cart is empty.</td></tr>';
        } else {
            cart.forEach((item, index) => {
                const itemTotal = item.price * item.qty;
                total += itemTotal;
                cartTableBody.innerHTML += `
                    <tr>
                        <td>
                            <div class="cart-item-info">
                                <img src="/assets/${item.img}" class="cart-img">
                                <div>
                                    <div style="font-weight:700;">${item.name}</div>
                                </div>
                            </div>
                        </td>
                        <td>₱${item.price}</td>
                        <td>
                            <button class="qty-btn" onclick="changeQty(${index}, -1)">-</button>
                            <span style="margin:0 10px;">${item.qty}</span>
                            <button class="qty-btn" onclick="changeQty(${index}, 1)">+</button>
                        </td>
                        <td style="font-weight:700;">₱${itemTotal}</td>
                    </tr>
                `;
            });
        }
        const totalEl = document.getElementById('cartTotal');
        if(totalEl) totalEl.innerText = `₱${total}.00`;
    };
    if(cartTableBody) renderCartTable();


    // D. CHECKOUT PAGE
    const checkoutItems = document.getElementById('checkoutItems');
    if(checkoutItems) {
        const cart = getCart();
        
        if(cart.length === 0) {
            window.location.href = '/cart';
        }

        let subtotal = 0;
        checkoutItems.innerHTML = '';
        
        cart.forEach(item => {
            subtotal += item.price * item.qty;
            checkoutItems.innerHTML += `
                <div class="checkout-item">
                    <div class="checkout-item-left">
                        <img src="/assets/${item.img}" class="checkout-thumb">
                        <div>
                            <div class="checkout-name">${item.name}</div>
                            <div class="checkout-qty">Qty: ${item.qty}</div>
                        </div>
                    </div>
                    <div class="checkout-price">₱${item.price * item.qty}.00</div>
                </div>
            `;
        });

        document.getElementById('checkoutSubtotal').innerText = `₱${subtotal}.00`;
        document.getElementById('checkoutTotal').innerText = `₱${subtotal + 50}.00`;

        document.querySelectorAll('.payment-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.payment-option').forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
                document.getElementById('paymentMethod').value = this.getAttribute('data-value');
            });
        });

        const checkoutForm = document.getElementById('checkoutForm');
        if(checkoutForm) {
            checkoutForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const payment = document.getElementById('paymentMethod').value;
                if(!payment) {
                    alert("Please select a payment method.");
                    return;
                }
                const btn = checkoutForm.querySelector('button[type="submit"]');
                btn.innerText = "Processing...";
                btn.disabled = true;
                setTimeout(() => {
                    localStorage.removeItem('thriftCart');
                    window.location.href = '/success';
                }, 1500);
            });
        }
    }

    // E. SUCCESS PAGE ORDER ID
    const orderIDDisplay = document.getElementById('orderID');
    if(orderIDDisplay) {
        orderIDDisplay.innerText = '#TS-' + Math.floor(1000 + Math.random() * 9000);
    }

    // F. PROFILE & LOGOUT
    const logoutBtn = document.getElementById('btnLogout');
    if(logoutBtn) {
        logoutBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if(confirm("Log out?")) window.location.href = '/login';
        });
    }
    
    window.switchProfileTab = (tabId, element) => {
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        document.getElementById(tabId).classList.add('active');
        document.querySelectorAll('.profile-nav-item').forEach(n => n.classList.remove('active'));
        element.classList.add('active');
    };
    
    const saveProfileBtn = document.querySelector('.btn-save-profile');
    if(saveProfileBtn) {
        saveProfileBtn.addEventListener('click', function() {
            const original = this.innerText;
            this.innerText = "Saving...";
            this.disabled = true;
            setTimeout(() => {
                this.innerText = original;
                this.disabled = false;
                showToast("Profile updated!");
            }, 800);
        });
    }

    // --- 4. FAQ ACCORDION (Added for FAQ Blade Template) ---
    document.querySelectorAll('.faq-question').forEach(q => {
        q.addEventListener('click', () => {
            q.parentElement.classList.toggle('open');
        });
    });
});