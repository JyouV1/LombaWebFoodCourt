@extends('layouts.app')

@section('title', 'Checkout - FoodCourt')

@push('styles')
<style>
    body {
        background: #FDFEFD;
        padding-top: 64px;
    }

    .checkout-title {
        color: var(--color-primary);
        font-size: 30px;
        font-weight: 700;
        margin: 1rem 0 0;
        text-align: center;
    }

    .float-actions {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 12px;
    }

    .back-float {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0.75rem 1.25rem;
        border-radius: var(--radius-full);
        background: var(--color-primary);
        color: white;
        font-size: 14px;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        transition: background var(--transition-fast), transform var(--transition-fast);
    }

    .back-float:hover {
        background: var(--color-primary-medium);
        transform: scale(1.04);
    }

    .checkout-container {
        display: grid;
        grid-template-columns: 1fr 400px;
        align-items: start;
        gap: 2rem;
        margin: 2rem 0;
    }

    .form-section {
        background: var(--surface-white);
        padding: 2rem;
        border-radius: var(--radius-xl);
        border: 1px solid var(--border-primary);
        box-shadow: var(--shadow-sm);
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: var(--primary-dark);
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid var(--border-primary);
        border-radius: var(--radius-md);
        font-size: 1rem;
        transition: all var(--transition-fast);
        background: var(--surface-white);
        color: var(--text-primary);
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: var(--accent-cta);
        box-shadow: 0 0 0 3px #E0F4F9;
    }

    .cart-summary {
        background: var(--surface-white);
        padding: 2rem;
        border-radius: var(--radius-xl);
        border: 1px solid var(--border-primary);
        box-shadow: var(--shadow-sm);
        height: fit-content;
        position: sticky;
        top: 100px;
    }

    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid var(--border-light);
    }

    .cart-item-info {
        flex: 1;
    }

    .cart-item-name {
        font-weight: 600;
        color: var(--primary-dark);
        margin-bottom: 0.25rem;
    }

    .cart-item-price {
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    .cart-item-qty {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .cart-toolbar {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--border-light);
        font-size: 0.9rem;
    }

    .cart-toolbar label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        color: var(--primary-dark);
        font-weight: 600;
    }

    .delete-selected-btn {
        margin-left: auto;
        background: var(--color-error);
        color: var(--text-on-accent);
        border: none;
        padding: 0.35rem 0.75rem;
        border-radius: var(--radius-md);
        cursor: pointer;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .delete-selected-btn:disabled {
        background: var(--border-primary);
        color: var(--text-muted);
        cursor: not-allowed;
    }

    .qty-btn {
        background: var(--bg-main);
        border: 1px solid var(--border-primary);
        width: 30px;
        height: 30px;
        border-radius: var(--radius-full);
        cursor: pointer;
        font-weight: bold;
        color: var(--primary-dark);
        transition: all var(--transition-fast);
    }

    .qty-btn:hover {
        background: var(--primary-medium);
        color: white;
        border-color: var(--primary-medium);
    }

    .total-section {
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 2px solid var(--primary-dark);
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        font-size: 1.5rem;
        font-weight: bold;
        color: var(--primary-dark);
    }

    .checkout-btn {
        width: 100%;
        margin-top: 1.5rem;
        padding: 16px;
        font-size: 1.1rem;
        font-weight: 700;
    }

    .empty-cart {
        text-align: center;
        padding: 3rem;
        color: var(--text-muted);
    }

    .alert {
        padding: 1rem 1.5rem;
        border-radius: var(--radius-lg);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .alert-error {
        background: #FEF2F2;
        color: #991B1B;
        border: 1px solid #FECACA;
    }

    @media (max-width: 968px) {
        .checkout-container {
            grid-template-columns: 1fr;
        }
        
        .cart-summary {
            position: static;
        }
    }

    @media (max-width: 600px) {
        body {
            padding-top: 56px;
        }

        .float-actions {
            bottom: 1.25rem;
            right: 1.25rem;
        }

        .checkout-title {
            font-size: 24px;
        }

        .form-section,
        .cart-summary {
            padding: 1.25rem;
        }

        .cart-toolbar {
            flex-wrap: wrap;
        }
    }
</style>
@endpush

@section('content')
@include('partials.landing-navbar', ['solid' => true])

<div class="container">
    <h1 class="checkout-title">Checkout</h1>
    @if($errors->any())
    <div class="alert alert-error">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        <ul style="margin: 0; padding-left: 1.5rem;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="checkout-container">
        <div class="form-section">
            <h2 style="color: var(--primary-dark); margin-bottom: 1.5rem;">Customer Information</h2>
            
            <form id="checkoutForm" method="POST" action="{{ route('customer.checkout.process') }}">
                @csrf
                <input type="hidden" name="foodcourt_id" value="{{ $foodcourt->id }}">
                <input type="hidden" name="cart" id="cartData">
                
                <div class="form-group">
                    <label for="customer_name">Name *</label>
                    <input type="text" id="customer_name" name="customer_name" required>
                </div>
                
                <div class="form-group">
                    <label for="table_number">Table Number *</label>
                    @if($foodcourt->total_tables > 0)
                    <select id="table_number" name="table_number" required>
                        <option value="" disabled selected>Select table</option>
                        @for($table = 1; $table <= $foodcourt->total_tables; $table++)
                            <option value="{{ $table }}">Table {{ $table }}</option>
                        @endfor
                    </select>
                    @else
                    <input type="text" id="table_number" name="table_number" required>
                    @endif
                </div>
                
                <div class="form-group">
                    <label for="phone_number">Phone Number *</label>
                    <input type="tel" id="phone_number" name="phone_number" required>
                </div>
                
                <button type="submit" class="btn btn-primary checkout-btn" id="submitBtn">
                    Proceed to Payment
                </button>
            </form>
        </div>

        <div class="cart-summary">
            <h2 style="color: var(--primary-dark); margin-bottom: 1.5rem;">Order Summary</h2>
            
            <div id="cartItems"></div>

            <div id="cartWarning" class="alert alert-error" style="display: none; margin: 1rem 0 0;"></div>
            
            <div class="total-section">
                <div class="total-row">
                    <span>Total:</span>
                    <span id="totalAmount">Rp 0</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="float-actions">
    <a href="{{ route('customer.foodcourt', $foodcourt->id) }}" class="back-float">
        <img src="{{ asset('icons/Back-Button.svg') }}" alt="" width="18" height="18" aria-hidden="true">
        Kembali
    </a>
</div>

@push('scripts')
<script>
    const foodcourtId = {{ $foodcourt->id }};
    const soldOutIds = new Set(@json($unavailableMenuIds).map(String));

    function getCart() {
        return JSON.parse(localStorage.getItem('cart_' + foodcourtId) || '[]');
    }

    function saveCart(cart) {
        localStorage.setItem('cart_' + foodcourtId, JSON.stringify(cart));
        displayCart();
    }

    function updateQuantity(itemId, change) {
        let cart = getCart();
        const item = cart.find(i => i.id === itemId);
        
        if (item) {
            item.quantity += change;
            if (item.quantity <= 0) {
                cart = cart.filter(i => i.id !== itemId);
                selectedIds.delete(String(itemId));
            }
        }
        
        saveCart(cart);
    }

    const selectedIds = new Set();

    function toggleSelection(itemId, checked) {
        if (checked) {
            selectedIds.add(String(itemId));
        } else {
            selectedIds.delete(String(itemId));
        }
        syncSelectionUI();
    }

    function toggleSelectAll(checked) {
        selectedIds.clear();
        if (checked) {
            getCart().forEach(item => selectedIds.add(String(item.id)));
        }
        displayCart();
    }

    function deleteSelected() {
        const cart = getCart().filter(i => !selectedIds.has(String(i.id)));
        selectedIds.clear();
        saveCart(cart);
    }

    function syncSelectionUI() {
        document.querySelectorAll('.cart-item-check').forEach(box => {
            box.checked = selectedIds.has(box.dataset.id);
        });
        updateToolbar();
    }

    function updateToolbar() {
        const cart = getCart();
        const allBox = document.getElementById('selectAllItems');
        const deleteBtn = document.getElementById('deleteSelectedBtn');

        if (!allBox || !deleteBtn) {
            return;
        }

        allBox.checked = cart.length > 0 && selectedIds.size === cart.length;
        deleteBtn.disabled = selectedIds.size === 0;
        deleteBtn.textContent = selectedIds.size > 0
            ? `Delete selected (${selectedIds.size})`
            : 'Delete selected';
    }

    function displayCart() {
        const cart = getCart();
        const cartItemsDiv = document.getElementById('cartItems');
        const totalAmountSpan = document.getElementById('totalAmount');
        const submitBtn = document.getElementById('submitBtn');
        const warning = document.getElementById('cartWarning');
        const soldOutItems = cart.filter(item => soldOutIds.has(String(item.id)));

        warning.style.display = soldOutItems.length > 0 ? 'flex' : 'none';
        warning.textContent = soldOutItems.length > 0
            ? 'Menu berikut sudah habis: ' + soldOutItems.map(item => item.name).join(', ') + ' silahkan pilih menu lain. Hapus dari keranjang untuk melanjutkan.'
            : '';

        if (cart.length === 0) {
            selectedIds.clear();
            cartItemsDiv.innerHTML = '<div class="empty-cart">Your cart is empty</div>';
            totalAmountSpan.textContent = 'Rp 0';
            submitBtn.disabled = true;
            return;
        }

        submitBtn.disabled = soldOutItems.length > 0;
        let total = 0;
        let html = `
            <div class="cart-toolbar">
                <label>
                    <input type="checkbox" id="selectAllItems" onchange="toggleSelectAll(this.checked)">
                    Select all
                </label>
                <button type="button" class="delete-selected-btn" id="deleteSelectedBtn" onclick="deleteSelected()">
                    Delete selected
                </button>
            </div>
        `;
        
        cart.forEach(item => {
            const soldOut = soldOutIds.has(String(item.id));
            const subtotal = item.price * item.quantity;
            if (!soldOut) {
                total += subtotal;
            }
            
            html += `
                <div class="cart-item">
                    <input type="checkbox" class="cart-item-check" data-id="${item.id}"
                        onchange="toggleSelection(${item.id}, this.checked)"
                        ${selectedIds.has(String(item.id)) ? 'checked' : ''}>
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.name}${soldOut ? ' <span style="color: var(--color-error); font-weight: 600;">(Habis)</span>' : ''}</div>
                        <div class="cart-item-price">Rp ${item.price.toLocaleString('id-ID')}</div>
                    </div>
                    <div class="cart-item-qty">
                        <button type="button" class="qty-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                        <span>${item.quantity}</span>
                        <button type="button" class="qty-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                    </div>
                </div>
            `;
        });
        
        cartItemsDiv.innerHTML = html;
        totalAmountSpan.textContent = 'Rp ' + total.toLocaleString('id-ID');
        updateToolbar();
    }

    // Handle form submission
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        const cart = getCart();
        document.getElementById('cartData').value = JSON.stringify(cart);
    });

    // Initial display
    displayCart();
</script>
@endpush
@endsection