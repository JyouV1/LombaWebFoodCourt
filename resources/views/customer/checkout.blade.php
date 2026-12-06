@extends('layouts.app')

@section('title', 'Checkout - Court Order')

@push('styles')
<style>
    .header-bar {
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
        color: var(--color-white);
        padding: 1.5rem 0;
    }

    .header-title {
        color: #ffffff;
    }
    .header-bar .container {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .checkout-container {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 2rem;
        margin: 2rem 0;
    }

    .form-section {
        background: var(--color-white);
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: var(--color-primary);
    }

    .form-group input {
        width: 100%;
        padding: 0.75rem;
        border: 2px solid var(--color-tertiary);
        border-radius: 8px;
        font-size: 1rem;
        transition: border-color 0.3s;
    }

    .form-group input:focus {
        outline: none;
        border-color: var(--color-secondary);
    }

    .cart-summary {
        background: var(--color-white);
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        height: fit-content;
        position: sticky;
        top: 2rem;
    }

    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid var(--color-light);
    }

    .cart-item-info {
        flex: 1;
    }

    .cart-item-name {
        font-weight: 600;
        color: var(--color-primary);
        margin-bottom: 0.25rem;
    }

    .cart-item-price {
        color: #666;
        font-size: 0.9rem;
    }

    .cart-item-qty {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .cart-item-check {
        margin-right: 0.75rem;
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: var(--color-primary);
    }

    .cart-toolbar {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--color-light);
        font-size: 0.9rem;
    }

    .cart-toolbar label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        color: var(--color-primary);
        font-weight: 600;
    }

    .delete-selected-btn {
        margin-left: auto;
        background: var(--color-danger);
        color: var(--color-white);
        border: none;
        padding: 0.35rem 0.75rem;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.85rem;
    }

    .delete-selected-btn:disabled {
        background: var(--color-light);
        color: #999;
        cursor: not-allowed;
    }

    .qty-btn {
        background: var(--color-tertiary);
        border: none;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        cursor: pointer;
        font-weight: bold;
        transition: all 0.3s;
    }

    .qty-btn:hover {
        background: var(--color-secondary);
        color: var(--color-white);
    }

    .total-section {
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 2px solid var(--color-primary);
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        font-size: 1.5rem;
        font-weight: bold;
        color: var(--color-primary);
    }

    .checkout-btn {
        width: 100%;
        margin-top: 1.5rem;
        padding: 1rem;
        font-size: 1.1rem;
        font-weight: bold;
    }

    .empty-cart {
        text-align: center;
        padding: 3rem;
        color: #666;
    }

    @media (max-width: 968px) {
        .checkout-container {
            grid-template-columns: 1fr;
        }
        
        .cart-summary {
            position: static;
        }
    }
</style>
@endpush

@section('content')
<div class="header-bar">
    <div class="container">
        <h1 class="header-title">Checkout</h1>
        <a href="{{ route('customer.foodcourt', $foodcourt->id) }}" class="back-btn">← Back</a>
    </div>
</div>

<div class="container">
    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin: 0; padding-left: 1.5rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="checkout-container">
        <div class="form-section">
            <h2 style="color: var(--color-primary); margin-bottom: 1.5rem;">Customer Information</h2>
            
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
                    <input type="text" id="table_number" name="table_number" required>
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
            <h2 style="color: var(--color-primary); margin-bottom: 1.5rem;">Order Summary</h2>
            
            <div id="cartItems"></div>
            
            <div class="total-section">
                <div class="total-row">
                    <span>Total:</span>
                    <span id="totalAmount">Rp 0</span>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const foodcourtId = {{ $foodcourt->id }};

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

    function removeItem(itemId) {
        let cart = getCart().filter(i => i.id !== itemId);
        selectedIds.delete(String(itemId));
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
        
        if (cart.length === 0) {
            selectedIds.clear();
            cartItemsDiv.innerHTML = '<div class="empty-cart">Your cart is empty</div>';
            totalAmountSpan.textContent = 'Rp 0';
            submitBtn.disabled = true;
            return;
        }
        
        submitBtn.disabled = false;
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
            const subtotal = item.price * item.quantity;
            total += subtotal;
            
            html += `
                <div class="cart-item">
                    <input type="checkbox" class="cart-item-check" data-id="${item.id}"
                        onchange="toggleSelection(${item.id}, this.checked)"
                        ${selectedIds.has(String(item.id)) ? 'checked' : ''}>
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.name}</div>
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
