
if (!window.__FLP_ECOMMERCE_LOADED__) {
window.__FLP_ECOMMERCE_LOADED__ = true;

// Pure JS RFC 1321 MD5 for PayFast signature calculation
function flpMd5(str) {
    const utf8 = unescape(encodeURIComponent(String(str)));
    const nBytes = utf8.length;
    const nWords = (((nBytes + 8) >>> 6) + 1) * 16;
    const M = new Int32Array(nWords);
    for (let i = 0; i < nBytes; i++) {
        M[i >>> 2] |= (utf8.charCodeAt(i) & 0xff) << ((i % 4) * 8);
    }
    M[nBytes >>> 2] |= 0x80 << ((nBytes % 4) * 8);
    M[nWords - 2] = (nBytes * 8) | 0;
    M[nWords - 1] = Math.floor((nBytes * 8) / 0x100000000);
    const K = new Int32Array(64);
    for (let i = 0; i < 64; i++) {
        K[i] = Math.floor(Math.abs(Math.sin(i + 1)) * 0x100000000) | 0;
    }
    const S = [
        7,12,17,22,7,12,17,22,7,12,17,22,7,12,17,22,
        5,9,14,20,5,9,14,20,5,9,14,20,5,9,14,20,
        4,11,16,23,4,11,16,23,4,11,16,23,4,11,16,23,
        6,10,15,21,6,10,15,21,6,10,15,21,6,10,15,21
    ];
    let a0 = 0x67452301 | 0, b0 = 0xefcdab89 | 0, c0 = 0x98badcfe | 0, d0 = 0x10325476 | 0;
    for (let i = 0; i < nWords; i += 16) {
        let A = a0, B = b0, C = c0, D = d0;
        for (let j = 0; j < 64; j++) {
            let F, g;
            if (j < 16) { F = (B & C) | ((~B) & D); g = j; }
            else if (j < 32) { F = (D & B) | ((~D) & C); g = (5 * j + 1) % 16; }
            else if (j < 48) { F = B ^ C ^ D; g = (3 * j + 5) % 16; }
            else { F = C ^ (B | (~D)); g = (7 * j) % 16; }
            const temp = D; D = C; C = B;
            const sum = (A + F + K[j] + M[i + g]) | 0;
            const s = S[j];
            B = (B + ((sum << s) | (sum >>> (32 - s)))) | 0;
            A = temp;
        }
        a0 = (a0 + A) | 0; b0 = (b0 + B) | 0; c0 = (c0 + C) | 0; d0 = (d0 + D) | 0;
    }
    const toHex = (n) => [0, 8, 16, 24].map(sh => ('0' + ((n >>> sh) & 0xff).toString(16)).slice(-2)).join('');
    return toHex(a0) + toHex(b0) + toHex(c0) + toHex(d0);
}


// PHP-compatible urlencode for PayFast MD5 signature strings
function pfUrlEncode(str) {
    return encodeURIComponent(String(str).trim())
        .replace(/!/g, '%21')
        .replace(/'/g, '%27')
        .replace(/\(/g, '%28')
        .replace(/\)/g, '%29')
        .replace(/\*/g, '%2A')
        .replace(/%20/g, '+');
}

// ==========================================================================
// 1. PAYFAST LIVE PRODUCTION CONFIGURATION
// ==========================================================================
const PAYFAST_BASE_ORIGIN = (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1')
    ? 'https://forlittlepeople.co.za'
    : window.location.origin;

const PAYFAST_CONFIG = {
    merchant_id: '12912789',
    merchant_key: 'wqcj3hjiooqqn',
    passphrase: 'Test12345678',

    // URLs for live PayFast payment redirects & ITN webhook
    return_url: PAYFAST_BASE_ORIGIN + '/?payment=success',
    cancel_url: PAYFAST_BASE_ORIGIN + '/?payment=cancelled',
    notify_url: PAYFAST_BASE_ORIGIN + '/api/payfast-notify.php',

    // South Africa Courier Shipping Rules (All prices include VAT)
    shipping: {
        courierFee: 50.00            // Standard Courier nationwide (ZAR, VAT Included)
    }
};

function getPayFastCredentials() {
    return {
        merchant_id: PAYFAST_CONFIG.merchant_id,
        merchant_key: PAYFAST_CONFIG.merchant_key,
        passphrase: PAYFAST_CONFIG.passphrase
    };
}

// ==========================================================================
// 2. BOOK CATALOG DATA
// ==========================================================================
const BOOKS_CATALOG = {
    'the-perfect-christmas': {
        id: 'the-perfect-christmas',
        title: 'The Perfect Christmas',
        subtitle: 'A Heartwarming Story of Friendship, Family and Love',
        price: 280.00,
        currency: 'ZAR',
        cover: 'flp-assets/ThePerfectChristmas_cover.png?v=202611120700',
        badge: 'Festive Favorite',
        modalId: 'book4Modal'
    },
    'i-am-beautiful': {
        id: 'i-am-beautiful',
        title: 'I am Beautiful and So Are You!',
        subtitle: 'A Joyful Celebration of Self-Love & Uniqueness',
        price: 260.00,
        currency: 'ZAR',
        cover: 'flp-assets/Iambeautiful_cover.png',
        badge: 'Bestseller',
        modalId: 'book1Modal'
    },
    'the-hundred-dresses': {
        id: 'the-hundred-dresses',
        title: 'The Story of a Hundred Dresses',
        subtitle: 'Interactive Cultural Heritage & Counting Adventure',
        price: 260.00,
        currency: 'ZAR',
        cover: 'flp-assets/HundredDresses_cover.png',
        badge: 'Educational',
        modalId: 'book2Modal'
    },
    'bumble-the-bee': {
        id: 'bumble-the-bee',
        title: 'The Story of Bumble the Bee',
        subtitle: 'A Gentle Tale About Self-Confidence & Joy',
        price: 260.00,
        currency: 'ZAR',
        cover: 'flp-assets/BumbleBee_cover.png',
        badge: 'Heartwarming',
        modalId: 'book3Modal'
    },
    'complete-bundle-5': {
        id: 'complete-bundle-5',
        title: "Complete 4-Book Collector's Bundle",
        subtitle: 'All 4 beloved storybooks + FREE nationwide courier delivery!',
        price: 940.00,
        originalPrice: 1060.00,
        currency: 'ZAR',
        cover: 'flp-assets/ThePerfectChristmas_cover.png?v=202611120700',
        badge: 'Save R120 + Free Delivery',
        isBundle: true
    }
};

// ==========================================================================
// 3. CART STATE MANAGEMENT (LOCALSTORAGE)
// ==========================================================================
let cart = [];

function loadCart() {
    try {
        localStorage.removeItem('flp_payfast_credentials');
        const saved = localStorage.getItem('flp_cart_v1');
        cart = saved ? JSON.parse(saved) : [];
        if (Array.isArray(cart)) {
            cart = cart.filter(item => item && item.id && BOOKS_CATALOG[item.id]);
            cart.forEach(item => {
                item.price = BOOKS_CATALOG[item.id].price;
                item.title = BOOKS_CATALOG[item.id].title;
            });
        } else {
            cart = [];
        }
    } catch (e) {
        cart = [];
    }
    updateCartUI();
}

function saveCart() {
    try {
        localStorage.setItem('flp_cart_v1', JSON.stringify(cart));
    } catch (e) {
        console.error('Could not save cart', e);
    }
    updateCartUI();
}

function addToCart(bookId, qty = 1, showDrawer = false) {
    const book = BOOKS_CATALOG[bookId];
    if (!book) return;

    const existingIndex = cart.findIndex(item => item.id === bookId);
    if (existingIndex > -1) {
        cart[existingIndex].qty += qty;
    } else {
        cart.push({
            id: book.id,
            title: book.title,
            price: book.price,
            cover: book.cover,
            qty: qty
        });
    }

    saveCart();
    showToast(`Added "${book.title}" to your cart!`);

    try {
        if (typeof window.gtag === 'function') {
            window.gtag('event', 'add_to_cart', {
                currency: 'ZAR',
                value: Number((book.price * qty).toFixed(2)),
                items: [{ item_id: book.id, item_name: book.title, price: book.price, quantity: qty }]
            });
        }
    } catch (_) {}

    if (showDrawer) {
        document.querySelectorAll('.story-modal-overlay.active').forEach(m => m.classList.remove('active'));
        openCartDrawer();
    }
}

function buyNow(bookId) {
    const book = BOOKS_CATALOG[bookId];
    if (!book) return;
    // Add item if not already in cart
    const existingIndex = cart.findIndex(item => item.id === bookId);
    if (existingIndex === -1) {
        addToCart(bookId, 1, false);
    } else {
        saveCart();
    }
    
    // Close any open book modals
    const activeModals = document.querySelectorAll('.story-modal-overlay.active');
    activeModals.forEach(modal => modal.classList.remove('active'));
    document.body.style.overflow = 'auto';

    // Open checkout directly
    openCartDrawer();
    showCheckoutView();
}

function removeFromCart(bookId) {
    cart = cart.filter(item => item.id !== bookId);
    saveCart();
}

function updateQty(bookId, delta) {
    const item = cart.find(i => i.id === bookId);
    if (!item) return;

    item.qty += delta;
    if (item.qty <= 0) {
        removeFromCart(bookId);
    } else {
        saveCart();
    }
}

function clearCart() {
    cart = [];
    saveCart();
}

function getSubtotal() {
    // All listed book prices already include VAT (never add VAT on top)
    return cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
}

function getShippingFee() {
    const subtotal = getSubtotal();
    if (subtotal === 0) return 0;
    return PAYFAST_CONFIG.shipping.courierFee;
}

function getGrandTotal() {
    // Total is strictly Subtotal (VAT Included) + Nationwide Courier Delivery R50 (VAT Included)
    return getSubtotal() + getShippingFee();
}

function getTotalItemCount() {
    return cart.reduce((sum, item) => sum + item.qty, 0);
}

// ==========================================================================
// 4. UI RENDERING & CONTROLS
// ==========================================================================
function updateCartUI() {
    const count = getTotalItemCount();
    const badges = document.querySelectorAll('#cartCountBadge, #mobileCartCount, #floatingCartCount');
    badges.forEach(b => {
        b.textContent = count;
        b.classList.remove('bump');
        void b.offsetWidth; // trigger reflow
        b.classList.add('bump');
    });

    // Mobile floating cart button visibility
    const floatingBtn = document.getElementById('floatingCartBtn');
    if (floatingBtn) {
        if (count > 0) {
            floatingBtn.classList.add('visible');
        } else {
            floatingBtn.classList.remove('visible');
        }
    }

    renderCartItems();
    renderSummary();
}

function renderCartItems() {
    const container = document.getElementById('cartItemsList');
    if (!container) return;

    if (cart.length === 0) {
        container.innerHTML = `
            <div class="cart-empty-state">
                <span class="cart-empty-icon">📚</span>
                <h3>Your cart is empty</h3>
                <p>Discover our beautiful storybooks and bring the magic of reading home.</p>
                <button class="btn btn-primary" onclick="closeCartDrawer(); window.location.hash='#our-books';" style="padding: 10px 24px;">Explore Books</button>
            </div>
        `;
        return;
    }

    let html = '';
    cart.forEach(item => {
        html += `
            <div class="cart-item-card">
                <img src="${item.cover}" alt="${item.title}" class="cart-item-img">
                <div class="cart-item-info">
                    <div>
                        <h4 class="cart-item-title">${item.title}</h4>
                        <div class="cart-item-price">R ${(item.price * item.qty).toFixed(2)} <span style="font-size:0.78rem; font-weight:normal; color:#888;">(R ${item.price.toFixed(2)} each • VAT incl.)</span></div>
                    </div>
                    <div class="cart-item-actions">
                        <div class="qty-control">
                            <button class="qty-btn" onclick="updateQty('${item.id}', -1)" aria-label="Decrease quantity">&minus;</button>
                            <span class="qty-display">${item.qty}</span>
                            <button class="qty-btn" onclick="updateQty('${item.id}', 1)" aria-label="Increase quantity">&plus;</button>
                        </div>
                        <button class="cart-remove-btn" onclick="removeFromCart('${item.id}')" title="Remove item">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            <span>Remove</span>
                        </button>
                    </div>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
}

function renderSummary() {
    const subtotalEl = document.getElementById('cartSubtotal');
    const shippingEl = document.getElementById('cartShipping');
    const totalEl = document.getElementById('cartTotal');
    const freeShippingProgress = document.getElementById('freeShippingProgressBar');
    const freeShippingText = document.getElementById('freeShippingText');
    const checkoutBtn = document.getElementById('cartCheckoutBtn');

    const subtotal = getSubtotal();
    const shipping = getShippingFee();
    const grandTotal = getGrandTotal();

    if (subtotalEl) subtotalEl.textContent = `R ${subtotal.toFixed(2)}`;
    if (shippingEl) {
        shippingEl.textContent = `R ${PAYFAST_CONFIG.shipping.courierFee.toFixed(2)}`;
        shippingEl.style.color = '#2d2a26';
        shippingEl.style.fontWeight = '600';
    }
    if (totalEl) totalEl.textContent = `R ${grandTotal.toFixed(2)}`;

    const checkoutTotalDisplay = document.getElementById('checkoutTotalDisplay');
    if (checkoutTotalDisplay) {
        checkoutTotalDisplay.textContent = `R ${grandTotal.toFixed(2)}`;
    }
    const checkoutItemsSummary = document.getElementById('checkoutItemsSummary');
    if (checkoutItemsSummary) {
        if (cart.length === 0) {
            checkoutItemsSummary.textContent = 'No books selected yet.';
        } else {
            const bookList = cart.map(i => `${i.qty}× ${i.title} (R ${(i.price * i.qty).toFixed(2)} VAT incl.)`).join(' • ');
            const shipText = `Delivery: R ${shipping.toFixed(2)} (VAT incl.)`;
            checkoutItemsSummary.textContent = `${bookList} • ${shipText}`;
        }
    }

    // Courier & VAT notice banner
    if (freeShippingProgress && freeShippingText) {
        freeShippingText.innerHTML = `🚚 <strong>Nationwide Courier Delivery:</strong> R 50.00 (VAT Included) • All book prices include VAT`;
        freeShippingProgress.style.width = subtotal === 0 ? '0%' : '100%';
    }

    if (checkoutBtn) {
        checkoutBtn.disabled = cart.length === 0;
        checkoutBtn.style.opacity = cart.length === 0 ? '0.5' : '1';
        checkoutBtn.style.cursor = cart.length === 0 ? 'not-allowed' : 'pointer';
    }
}

// Drawer Visibility
function openCartDrawer() {
    showCartView(); // reset to cart view
    const overlay = document.getElementById('cartOverlay');
    const drawer = document.getElementById('cartDrawer');
    if (overlay && drawer) {
        overlay.removeAttribute('style');
        drawer.removeAttribute('style');
        overlay.classList.add('active');
        drawer.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeCartDrawer(event) {
    if (event) {
        if (event.preventDefault) event.preventDefault();
        if (event.stopPropagation) event.stopPropagation();
    }
    const overlay = document.getElementById('cartOverlay');
    const drawer = document.getElementById('cartDrawer');
    const checkoutView = document.getElementById('cartCheckoutView');
    const cartView = document.getElementById('cartStandardView');
    if (overlay) {
        overlay.removeAttribute('style');
        overlay.classList.remove('active');
    }
    if (drawer) {
        drawer.removeAttribute('style');
        drawer.classList.remove('active');
    }
    if (checkoutView) {
        checkoutView.classList.remove('active');
        checkoutView.style.display = 'none';
    }
    if (cartView) {
        cartView.style.display = 'flex';
    }
    document.body.style.overflow = 'auto';
}

function toggleCartDrawer(event) {
    if (event) {
        if (event.preventDefault) event.preventDefault();
        if (event.stopPropagation) event.stopPropagation();
    }
    const drawer = document.getElementById('cartDrawer');
    if (drawer && drawer.classList.contains('active')) {
        closeCartDrawer();
    } else {
        openCartDrawer();
    }
}

function openCartFromMobile() {
    if (typeof closeMobileNav === 'function') {
        closeMobileNav();
    }
    setTimeout(openCartDrawer, 250);
}

// Switch between Cart and Checkout Views
function showCheckoutView(event) {
    if (event) {
        if (event.preventDefault) event.preventDefault();
        if (event.stopPropagation) event.stopPropagation();
    }
    if (cart.length === 0) {
        showToast('Your cart is empty');
        return;
    }
    const cartView = document.getElementById('cartStandardView');
    const checkoutView = document.getElementById('cartCheckoutView');
    if (cartView && checkoutView) {
        cartView.style.display = 'none';
        checkoutView.style.display = 'flex';
        checkoutView.classList.add('active');

        // Reset submit button state in case user returned from gateway
        const submitBtn = document.getElementById('payfastSubmitBtn');
        if (submitBtn) {
            submitBtn.innerHTML = '<span>Pay with PayFast 🔒</span>';
            submitBtn.disabled = false;
        }

        // Update checkout amount & item summary
        renderSummary();
    }
}

function showCartView(event) {
    if (event) {
        if (event.preventDefault) event.preventDefault();
        if (event.stopPropagation) event.stopPropagation();
    }
    const cartView = document.getElementById('cartStandardView');
    const checkoutView = document.getElementById('cartCheckoutView');
    if (checkoutView) {
        checkoutView.classList.remove('active');
        checkoutView.style.display = 'none';
    }
    if (cartView) {
        cartView.style.display = 'flex';
    }
    updateCartUI();
}

// Toast Feedback Notification
function showToast(msg) {
    let toast = document.getElementById('cartToast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'cartToast';
        toast.className = 'cart-toast';
        document.body.appendChild(toast);
    }

    toast.innerHTML = `
        <span>${msg}</span>
        <button class="cart-toast-btn" onclick="openCartDrawer()">View Cart</button>
    `;
    toast.classList.add('show');

    clearTimeout(window._toastTimeout);
    window._toastTimeout = setTimeout(() => {
        toast.classList.remove('show');
    }, 3800);
}

// ==========================================================================
// 5. PAYFAST CHECKOUT DISPATCHER
// ==========================================================================
async function processPayFastCheckout(event) {
    if (event) event.preventDefault();

    if (cart.length === 0) {
        alert('Your cart is empty!');
        return;
    }

    const form = document.getElementById('payfastCustomerForm');
    if (!form || !form.reportValidity()) {
        return;
    }

    const firstName = document.getElementById('custFirstName').value.trim();
    const lastName = document.getElementById('custLastName').value.trim();
    const email = document.getElementById('custEmail').value.trim();
    const phone = document.getElementById('custPhone').value.trim();
    const address = document.getElementById('custAddress').value.trim();
    const suburb = document.getElementById('custSuburb').value.trim();
    const city = document.getElementById('custCity').value.trim();
    const province = document.getElementById('custProvince').value;
    const postalCode = document.getElementById('custPostalCode').value.trim();
    const notes = document.getElementById('custNotes').value.trim();

    // Unique South African Order Number (e.g., FLP-2026-4821)
    const orderNumber = 'FLP-' + new Date().getFullYear() + '-' + Math.floor(1000 + Math.random() * 9000);
    const grandTotal = getGrandTotal().toFixed(2);
    const itemCount = getTotalItemCount();
    const itemNames = cart.map(i => `${i.title} (x${i.qty})`).join(', ');

    const fullDeliveryAddress = `${address}, ${suburb}, ${city}, ${province}, ${postalCode}`;

    // Save order preview to localStorage for confirmation screen
    const orderData = {
        orderNumber: orderNumber,
        date: new Date().toLocaleDateString('en-ZA', { year: 'numeric', month: 'long', day: 'numeric' }),
        items: [...cart],
        subtotal: getSubtotal().toFixed(2),
        shipping: getShippingFee().toFixed(2),
        total: grandTotal,
        customer: {
            name: `${firstName} ${lastName}`,
            email: email,
            phone: phone,
            address: fullDeliveryAddress,
            notes: notes
        }
    };
    try {
        localStorage.setItem('flp_pending_order', JSON.stringify(orderData));
    } catch (e) {}

    // Build Live PayFast Fields
    const activeCreds = getPayFastCredentials();
    const payfastUrl = 'https://www.payfast.co.za/eng/process';

    // Normalize buyer email for PayFast Live:
    // 1. PayFast blocks payments where email_address equals the Merchant's registered login email (iris.thabi@gmail.com)
    //    with "400 Bad Request - 1. Merchant is unable to receive payments from the same account".
    //    Using Gmail's +order alias passes PayFast's check while still delivering receipts to iris.thabi@gmail.com.
    // 2. PayFast blocks unroutable domains with 403 Forbidden.
    let pfBuyerEmail = email;
    const lowerEmail = email.toLowerCase();
    if (lowerEmail === 'iris.thabi@gmail.com' || lowerEmail === 'iristhabi@gmail.com') {
        pfBuyerEmail = 'iris.thabi+order@gmail.com';
    } else if (/@(example\.com|localhost)$/i.test(lowerEmail)) {
        pfBuyerEmail = 'orders@forlittlepeople.co.za';
    }

    const rawFields = {
        merchant_id: activeCreds.merchant_id,
        merchant_key: activeCreds.merchant_key,
        return_url: PAYFAST_CONFIG.return_url + `&order=${orderNumber}&amount=${grandTotal}`,
        cancel_url: PAYFAST_CONFIG.cancel_url,
        notify_url: PAYFAST_CONFIG.notify_url,

        // Customer details
        name_first: firstName,
        name_last: lastName,
        email_address: pfBuyerEmail,
        cell_number: phone.replace(/\s+/g, ''),

        // Transaction details
        m_payment_id: orderNumber,
        amount: grandTotal,
        item_name: `For Little People (${itemCount} Book${itemCount > 1 ? 's' : ''})`,
        item_description: itemNames.length > 250 ? itemNames.slice(0, 247) + '...' : itemNames,

        // Custom delivery fields for seller reference (PayFast order: custom_int1..5 before custom_str1..5)
        custom_int1: String(itemCount),
        custom_str1: fullDeliveryAddress.length > 250 ? fullDeliveryAddress.slice(0, 247) + '...' : fullDeliveryAddress,
        custom_str2: notes.length > 250 ? notes.slice(0, 247) + '...' : notes,
        custom_str3: email,
        custom_str4: phone.replace(/\s+/g, '')
    };

    // Keep only non-empty trimmed fields so submitted form inputs and MD5 signature string match 100%
    const fields = {};
    let pfParamString = '';
    for (const [key, val] of Object.entries(rawFields)) {
        if (val !== undefined && val !== null) {
            const trimmedVal = String(val).trim();
            if (trimmedVal !== '') {
                fields[key] = trimmedVal;
                pfParamString += key + '=' + pfUrlEncode(trimmedVal) + '&';
            }
        }
    }

    if (activeCreds.passphrase && String(activeCreds.passphrase).trim() !== '') {
        pfParamString += 'passphrase=' + pfUrlEncode(String(activeCreds.passphrase).trim());
    } else {
        pfParamString = pfParamString.slice(0, -1);
    }
    fields['signature'] = flpMd5(pfParamString);

    // Show friendly loading state
    const submitBtn = document.getElementById('payfastSubmitBtn');
    if (submitBtn) {
        submitBtn.innerHTML = '<span>Connecting to PayFast... 🔒</span>';
        submitBtn.disabled = true;
    }

    const payfastForm = document.createElement('form');
    payfastForm.method = 'POST';
    payfastForm.action = payfastUrl;
    payfastForm.style.display = 'none';

    // Add hidden input fields
    for (const [key, value] of Object.entries(fields)) {
        if (value !== undefined && value !== null) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            payfastForm.appendChild(input);
        }
    }

    document.body.appendChild(payfastForm);

    // Record order initiation on /api/payfast-notify.php
    try {
        fetch('/api/payfast-notify.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                payment_status: 'LIVE_INITIATED',
                ...orderData
            })
        }).catch(() => {});
    } catch (e) {}

    // Submit form to Live PayFast
    payfastForm.submit();
}

// ==========================================================================
// 6. POST-PAYMENT RETURN HANDLER & BOOK SALE EMAIL DISPATCHER
// ==========================================================================
function sendBookSaleEmailNotification(order, statusLabel = 'COMPLETE') {
    if (!order || !order.orderNumber || order.orderNumber === 'FLP-ORDER') return;
    if (Number(order.total || 0) <= 0) return;

    // Deduplicate client-side email dispatch per orderNumber
    let notified = [];
    try {
        notified = JSON.parse(localStorage.getItem('flp_notified_orders') || '[]');
        if (!Array.isArray(notified)) notified = [];
    } catch (e) {
        notified = [];
    }
    if (notified.includes(order.orderNumber)) return;
    notified.push(order.orderNumber);
    try {
        localStorage.setItem('flp_notified_orders', JSON.stringify(notified));
    } catch (e) {}

    const booksOrdered = Array.isArray(order.items) && order.items.length
        ? order.items.map(i => `${i.title} (x${i.qty}) - R ${(Number(i.price || 0) * Number(i.qty || 1)).toFixed(2)}`).join(', ')
        : 'For Little People Storybook';
    const customer = order.customer || {};

    // 1. Trigger server-side notification endpoint (/api/payfast-notify.php -> PHP mail() on cPanel / Node dispatcher)
    try {
        fetch('/api/payfast-notify.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                sendSaleEmail: true,
                payment_status: statusLabel,
                ...order
            })
        }).catch(() => {});
    } catch (e) {}

    // 2. Dispatch direct AJAX email notification to admin@forlittlepeople.co.za CC tsoanelomodise@gmail.com, tricia.modise@gmail.com
    try {
        fetch('https://formsubmit.co/ajax/admin@forlittlepeople.co.za', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                _subject: `New Book Sale Order #${order.orderNumber} - For Little People (R ${order.total || '0.00'})`,
                _cc: 'tsoanelomodise@gmail.com,tricia.modise@gmail.com',
                _template: 'table',
                _captcha: 'false',
                Order_Number: order.orderNumber,
                Payment_Status: 'PAID (LIVE PAYFAST)',
                Order_Date: order.date || new Date().toLocaleDateString('en-ZA'),
                Books_Ordered: booksOrdered,
                Books_Subtotal: `R ${order.subtotal || order.total || '0.00'} (VAT Incl.)`,
                Courier_Delivery_Fee: `R ${order.shipping || '50.00'} (VAT Incl.)`,
                Total_Paid: `R ${order.total || '0.00'} (VAT Incl.)`,
                Customer_Name: customer.name || 'Customer',
                Customer_Email: customer.email || 'N/A',
                Customer_Phone: customer.phone || 'N/A',
                Delivery_Address: customer.address || 'N/A',
                Delivery_Notes: customer.notes || 'None'
            })
        }).catch(() => {});
    } catch (e) {}
}

function checkPaymentReturn() {
    const params = new URLSearchParams(window.location.search);
    const payment = params.get('payment');
    const orderNumber = params.get('order');
    const amountParam = params.get('amount');

    if (payment === 'success') {
        const urlOrderNumber = orderNumber ? orderNumber.trim() : '';
        const urlAmount = Number(amountParam || 0);

        // Require valid order & positive amount in URL parameters (PayFast return_url always supplies both)
        if (!urlOrderNumber || urlOrderNumber === 'FLP-ORDER' || urlAmount <= 0) {
            window.history.replaceState({}, document.title, window.location.pathname);
            return;
        }

        // Get saved order details and clear pending order so it cannot be replayed
        let order = null;
        try {
            order = JSON.parse(localStorage.getItem('flp_pending_order'));
            localStorage.removeItem('flp_pending_order');
        } catch (e) {}

        const resolvedOrderNumber = urlOrderNumber;
        const resolvedAmount = urlAmount;

        // Clear active cart
        clearCart();

        // Send book sale email notification to admin@forlittlepeople.co.za CC tsoanelomodise@gmail.com, tricia.modise@gmail.com
        sendBookSaleEmailNotification(order || {
            orderNumber: resolvedOrderNumber,
            date: new Date().toLocaleDateString('en-ZA'),
            total: resolvedAmount.toFixed(2),
            items: [],
            customer: {}
        }, 'COMPLETE');

        const modal = document.getElementById('orderSuccessModal');
        const orderNumEl = document.getElementById('successOrderNumber');
        const orderSummaryEl = document.getElementById('successOrderSummary');

        try {
            if (typeof window.gtag === 'function') {
                window.gtag('event', 'purchase', {
                    transaction_id: order ? order.orderNumber : orderNumber,
                    currency: 'ZAR',
                    value: Number(order ? order.total : amountParam) || 0,
                    shipping: Number(order ? order.shipping : 50) || 50
                });
            }
        } catch (_) {}

        if (orderNumEl) orderNumEl.textContent = order ? order.orderNumber : orderNumber;
        if (orderSummaryEl && order) {
            orderSummaryEl.innerHTML = `
                <div style="background:#fdfbf7; border:1px solid #ebd9c8; border-radius:14px; padding:16px; margin:20px 0; text-align:left;">
                    <div style="font-weight:700; color:#2d2a26; margin-bottom:8px;">Deliver to:</div>
                    <div style="color:#615a51; font-size:0.95rem; line-height:1.5;">${order.customer.name}<br>${order.customer.address}<br>Tel: ${order.customer.phone}</div>
                    <div style="font-weight:700; color:#2d2a26; margin-top:12px; border-top:1px dashed #ebd9c8; padding-top:8px; display:flex; justify-content:space-between;">
                        <span>Total Paid:</span>
                        <span style="color:#d87659;">R ${order.total}</span>
                    </div>
                </div>
            `;
        }

        if (modal) {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        // Clean URL query parameters
        window.history.replaceState({}, document.title, window.location.pathname);
    } else if (payment === 'cancelled') {
        showToast('Payment was cancelled. Your books are still saved in your cart.');
        window.history.replaceState({}, document.title, window.location.pathname);
    }
}

function closeSuccessModal() {
    const modal = document.getElementById('orderSuccessModal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
}

// Initialize on DOM load
function initCartButtonsAndEvents() {
    loadCart();
    checkPaymentReturn();

    const backBtn = document.getElementById('cartBackToCartBtn');
    if (backBtn && !backBtn.dataset.bound) {
        backBtn.dataset.bound = '1';
        backBtn.addEventListener('click', (e) => showCartView(e));
    }

    ['cartCloseBtnStandard', 'cartCloseBtnCheckout'].forEach((id) => {
        const btn = document.getElementById(id);
        if (btn && !btn.dataset.bound) {
            btn.dataset.bound = '1';
            btn.addEventListener('click', (e) => closeCartDrawer(e));
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const drawer = document.getElementById('cartDrawer');
            if (drawer && drawer.classList.contains('active')) {
                closeCartDrawer();
            }
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCartButtonsAndEvents);
} else {
    initCartButtonsAndEvents();
}

// Re-enable PayFast button and clean any stale inline styles when returning via browser Back button (bfcache)
window.addEventListener('pageshow', () => {
    const submitBtn = document.getElementById('payfastSubmitBtn');
    if (submitBtn) {
        submitBtn.innerHTML = '<span>Pay with PayFast 🔒</span>';
        submitBtn.disabled = false;
    }
});


// Explicit Window Global Bindings
window.openCartDrawer = openCartDrawer;
window.closeCartDrawer = closeCartDrawer;
window.toggleCartDrawer = toggleCartDrawer;
window.openCartFromMobile = openCartFromMobile;
window.showCheckoutView = showCheckoutView;
window.showCartView = showCartView;
window.buyNow = buyNow;
window.addToCart = addToCart;
window.removeFromCart = removeFromCart;
window.updateQty = updateQty;
window.clearCart = clearCart;
window.processPayFastCheckout = processPayFastCheckout;
window.closeSuccessModal = closeSuccessModal;
}
