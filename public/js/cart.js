document.addEventListener('DOMContentLoaded', function () {
    // Sidebar elements
    const cartSidebar = document.getElementById('cart-sidebar');
    const cartItems = document.getElementById('cart-items-sidebar');
    const cartTotal = document.getElementById('cart-total');
    const cartCount = document.getElementById('cart-count');
    const closeBtn = document.getElementById('close-cart');

    // Modal elements
    const dishModalEl = document.getElementById('dishModal');
    const dishModal = dishModalEl ? new bootstrap.Modal(dishModalEl) : null;
    const modalTitle = document.getElementById('dishModalTitle');
    const modalImg = document.getElementById('dishModalImg');
    const modalSlogan = document.getElementById('dishModalSlogan');
    const modalPrice = document.getElementById('dishModalPrice');
    const modalAdd = document.getElementById('dishModalAdd');

    let currentDishId = null;

    // cart in sidebar + navbar count
    function renderCart(cart) {
    if (!cart) cart = {};
    const itemIds = Object.keys(cart);
    const itemCount = itemIds.reduce((sum, id) => sum + cart[id].quantity, 0);
    cartCount.textContent = itemCount;

    cartItems.innerHTML = '';
    let total = 0;

    // 🛒 If empty
    if (itemIds.length === 0) {
        cartItems.innerHTML = `
            <div class="text-center mt-4 mb-4" style="margin-top:100px;">
                <div class="text-center mb-3" style="margin-top:100px;">
  <svg xmlns="http://www.w3.org/2000/svg"
       viewBox="0 0 640 640"
       fill="#af8461"
       width="50"
       height="50"
       class="mb-3">
    <path d="M24 48C10.7 48 0 58.7 0 72C0 85.3 10.7 96 24 96L69.3 96C73.2 96 76.5 98.8 77.2 102.6L129.3 388.9C135.5 423.1 165.3 448 200.1 448L456 448C469.3 448 480 437.3 480 424C480 410.7 469.3 400 456 400L200.1 400C188.5 400 178.6 391.7 176.5 380.3L171.4 352L475 352C505.8 352 532.2 330.1 537.9 299.8L568.9 133.9C572.6 114.2 557.5 96 537.4 96L124.7 96L124.3 94C119.5 67.4 96.3 48 69.2 48L24 48zM208 576C234.5 576 256 554.5 256 528C256 501.5 234.5 480 208 480C181.5 480 160 501.5 160 528C160 554.5 181.5 576 208 576zM432 576C458.5 576 480 554.5 480 528C480 501.5 458.5 480 432 480C405.5 480 384 501.5 384 528C384 554.5 405.5 576 432 576z"/>
  </svg>
</div>

                <p class=" fw-semibold" style="color:#a07e51ff;">Your cart is empty</p>
                <p style="font-size: 0.9rem; color: #643f0dff;">Add something delicious to get started!</p>
            </div>
        `;
        cartTotal.textContent = "0.00";
        return;
    }

    // 🧾 Otherwise, list items
    itemIds.forEach(id => {
        const item = cart[id];
        const price = parseFloat(item.price);
        const line = price * item.quantity;
        total += line;

        cartItems.innerHTML += `
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center" style="min-width: 0;">
                    <img src="${item.img || '/customer_css/images/pizza.jpg'}" alt="${item.title}" 
                         style="width:40px;height:40px;object-fit:cover;border-radius:6px;margin-right:8px;">
                    <div style="min-width:0;">
                        <strong class="d-block text-truncate" style="width:50px;">${item.title}</strong>
                        <small class="d-block text-truncate" style="max-width:100px;">₱ ${price.toFixed(2)}</small>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <button class="btn btn-sm btn-outline-secondary update-qty" data-id="${id}" data-action="decrease">-</button>
                    <input type="number" class="form-control form-control-sm mx-1 text-center qty-input" 
                           data-id="${id}" value="${item.quantity}" min="1" style="width: 50px;">
                    <button class="btn btn-sm btn-outline-secondary update-qty" data-id="${id}" data-action="increase">+</button>
                </div>
                <div class="text-end">
                    <span class="d-block">₱ ${line.toFixed(2)}</span>
                    <button data-id="${id}" class="remove-item" style="width:20px; background-color:transparent; border:none;">
                        <i class="trash">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" fill="#b02a37">
                                <path d="M232.7 69.9L224 96L128 96C110.3 96 96 110.3 96 128C96 145.7 110.3 160 128 160L512 160C529.7 160 544 145.7 544 128C544 110.3 529.7 96 512 96L416 96L407.3 69.9C402.9 56.8 390.7 48 376.9 48L263.1 48C249.3 48 237.1 56.8 232.7 69.9zM512 208L128 208L149.1 531.1C150.7 556.4 171.7 576 197 576L443 576C468.3 576 489.3 556.4 490.9 531.1L512 208z"/>
                            </svg>
                        </i>
                    </button>
                </div>
            </li>
        `;
    });

    cartTotal.textContent = total.toFixed(2);
}


    // ✅ Load cart from backend on page load (persistent)
    async function loadCart() {
        try {
            const res = await fetch('/cart/items', { headers: { 'Accept': 'application/json' } });
            if (res.ok) {
                const data = await res.json();
                renderCart(data.cart || {});
            }
        } catch (err) {
            console.error('Failed to load cart:', err);
        }
    }

    loadCart(); // load on page start

    // ✅ Add item to cart
    async function addToCart(id) {
        try {
            const res = await fetch(`/cart/add/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            if (!res.ok) throw new Error('Add to cart failed');
            const data = await res.json();
            renderCart(data.cart);
            cartSidebar.classList.add('open');
        } catch (err) {
            console.error('Add to cart error:', err);
            alert('Network error. Please try again.');
        }
    }

    // ✅ Update quantity (+/- or manual)
    async function updateQuantity(id, actionOrQty) {
        let body;
        if (typeof actionOrQty === 'string') body = JSON.stringify({ action: actionOrQty });
        else body = JSON.stringify({ action: 'set', quantity: actionOrQty });

        try {
            const res = await fetch(`/cart/update/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body
            });
            if (!res.ok) throw new Error('Update failed');
            const data = await res.json();
            renderCart(data.cart);
        } catch (err) {
            console.error('Update quantity error:', err);
        }
    }

    // ✅ Remove item completely
    async function removeItem(id) {
        try {
            const res = await fetch(`/cart/remove/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });
            if (!res.ok) throw new Error('Remove failed');
            const data = await res.json();
            renderCart(data.cart);
        } catch (err) {
            console.error('Remove item error:', err);
        }
    }

    // Event handlers
    document.body.addEventListener('click', async function (e) {
        // --- Modal open ---
        const viewBtn = e.target.closest('.view-dish');
        if (viewBtn) {
            e.preventDefault();
            currentDishId = viewBtn.dataset.id;
            if (dishModal) {
                modalTitle.textContent = viewBtn.dataset.title;
                modalImg.src = viewBtn.dataset.img;
                modalImg.alt = viewBtn.dataset.title;
                modalSlogan.textContent = viewBtn.dataset.slogan || '';
                modalPrice.textContent = parseFloat(viewBtn.dataset.price).toFixed(2);
                dishModal.show();
            }
            return;
        }

        // --- Add directly ---
        const addBtn = e.target.closest('.add-to-cart');
        if (addBtn) {
            e.preventDefault();
            await addToCart(addBtn.dataset.id);
            return;
        }

        // --- Update (+ / -) ---
        const qtyBtn = e.target.closest('.update-qty');
        if (qtyBtn) {
            e.preventDefault();
            await updateQuantity(qtyBtn.dataset.id, qtyBtn.dataset.action);
            return;
        }

        // --- Remove ---
        const removeBtn = e.target.closest('.remove-item');
        if (removeBtn) {
            e.preventDefault();
            await removeItem(removeBtn.dataset.id);
            return;
        }

        // --- Toggle sidebar ---
        if (e.target.closest('.cart-toggle')) {
            cartSidebar.classList.add('open');
        }
    });

    // Modal "Add to Cart"
    if (modalAdd) {
        modalAdd.addEventListener('click', async function () {
            if (!currentDishId) return;
            await addToCart(currentDishId);
            dishModal.hide();
        });
    }

    // Manual qty input
    document.body.addEventListener('change', function (e) {
        const qtyInput = e.target.closest('.qty-input');
        if (qtyInput) {
            const id = qtyInput.dataset.id;
            const newQty = parseInt(qtyInput.value, 10);
            if (newQty > 0) updateQuantity(id, newQty);
        }
    });

    // Close sidebar
    if (closeBtn) {
        closeBtn.addEventListener('click', () => cartSidebar.classList.remove('open'));
    }
});
