@extends('layouts.app')

@section('title', $foodcourt->name . ' - Court Order')

@push('styles')
<style>
    .header-bar {
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-medium) 100%);
        color: white;
        padding: 1.5rem 0;
    }

    .header-bar .container {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-title {
        font-size: 1.75rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
        color: white;
    }

    .back-btn {
        background: rgba(255,255,255,0.18);
        color: white;
        padding: 0.5rem 1.25rem;
        border-radius: var(--radius-md);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 500;
        transition: background var(--transition-fast);
    }

    .back-btn:hover {
        background: rgba(255,255,255,0.3);
    }

    .restaurant-section {
        margin: 3rem 0 4rem;
    }

    .section-title {
        color: var(--color-primary);
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 2rem;
        text-align: center;
    }

    /* ── Restaurant Grid ──────────────────── */
    .merchants-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    /* ── Restaurant Card ──────────────────── */
    .merchant-card {
        background: var(--color-bg-secondary);
        border-radius: var(--radius-md);
        padding: 8px;
        display: flex;
        flex-direction: column;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        transition: box-shadow var(--transition-fast), transform var(--transition-fast);
        position: relative;
        text-decoration: none;
        color: inherit;
    }

    .merchant-card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-2px);
    }

    .merchant-card:focus-visible {
        outline: 3px solid var(--color-primary-light);
        outline-offset: 2px;
    }

    /* cover photo with logo badge */
    .merchant-cover {
        position: relative;
        height: 190px;
        border-radius: var(--radius-sm);
        background: var(--color-bg-tertiary);
    }

    .merchant-cover > img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: var(--radius-sm);
    }

    .merchant-cover-placeholder {
        width: 100%;
        height: 100%;
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #E0F4F9 0%, var(--color-secondary) 100%);
    }

    .merchant-badge {
        position: absolute;
        right: 12px;
        bottom: -22px;
        width: 56px;
        height: 56px;
        border-radius: var(--radius-full);
        border: 3px solid var(--color-bg-secondary);
        overflow: hidden;
        background: var(--color-bg-secondary);
        box-shadow: var(--shadow-sm);
    }

    .merchant-badge img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* card text */
    .merchant-card-body {
        padding: 26px 8px 6px;
        min-width: 0;
    }

    .merchant-name {
        font-size: 18px;
        font-weight: 600;
        color: var(--color-text-primary);
        margin-bottom: 6px;
        line-height: 1.3;
    }

    .merchant-desc {
        font-size: 14px;
        color: var(--color-text-muted);
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* ── Floating Cart ────────────────────── */
    .cart-float {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        background: var(--color-primary-medium);
        color: white;
        padding: 0.875rem 1.75rem;
        border-radius: var(--radius-full);
        box-shadow: 0 4px 16px rgba(0,105,137,0.35);
        cursor: pointer;
        transition: background var(--transition-fast), transform var(--transition-fast);
        z-index: 1000;
        display: none;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        align-items: center;
        gap: 8px;
    }

    .cart-float:hover {
        background: var(--color-primary);
        transform: scale(1.04);
    }

    .cart-count {
        background: white;
        color: var(--color-primary-medium);
        border-radius: var(--radius-full);
        padding: 1px 8px;
        font-size: 13px;
        font-weight: 700;
    }

    @media (max-width: 1024px) {
        .merchants-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .merchants-grid {
            grid-template-columns: 1fr;
        }

        .merchant-cover {
            height: 170px;
        }

        .cart-float {
            bottom: 1.25rem;
            right: 1.25rem;
            padding: 0.75rem 1.25rem;
        }
    }
</style>
@endpush

@section('content')
<div class="header-bar">
    <div class="container">
        <h1 class="header-title">{{ $foodcourt->name }}</h1>
        <a href="{{ route('home') }}" class="back-btn">
            <img src="{{ asset('icons/Back-Button.svg') }}" class="btn-back" alt="" width="18" height="18" aria-hidden="true">
            Kembali
        </a>
    </div>
</div>

<div class="container">
    <div class="restaurant-section">
        <h2 class="section-title">Pilih Restoranmu</h2>

        <div class="merchants-grid">
            @forelse($foodcourt->merchants as $merchant)
            @php($cover = $merchant->menuItems->whereNotNull('image')->first()?->image)
            <a href="{{ route('customer.merchant', [$foodcourt->id, $merchant->id]) }}" class="merchant-card">
                <div class="merchant-cover">
                    @if($cover)
                        <img src="{{ asset('storage/' . $cover) }}" alt="" loading="lazy">
                    @else
                        <div class="merchant-cover-placeholder" aria-hidden="true">
                            <img src="{{ asset('icons/Restaurant.svg') }}" alt="" width="48" height="48" style="opacity:0.45;">
                        </div>
                    @endif

                    @if($merchant->logo)
                        <span class="merchant-badge">
                            <img src="{{ asset('storage/' . $merchant->logo) }}" alt="{{ $merchant->name }} logo" loading="lazy">
                        </span>
                    @endif
                </div>

                <div class="merchant-card-body">
                    <div class="merchant-name">{{ $merchant->name }}</div>
                    @if($merchant->description)
                        <div class="merchant-desc">{{ Str::limit($merchant->description, 80) }}</div>
                    @endif
                </div>
            </a>
            @empty
                <p style="color: var(--color-text-muted); padding: 2rem 0;">No restaurants available in this food court yet.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="cart-float" id="cartFloat" onclick="goToCheckout()">
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
    Lihat Keranjang
    <span class="cart-count" id="cartCount" aria-live="polite">0</span>
</div>

@push('scripts')
<script>
    const foodcourtId = {{ $foodcourt->id }};

    function updateCartDisplay() {
        const cart = JSON.parse(localStorage.getItem('cart_' + foodcourtId) || '[]');
        const cartFloat = document.getElementById('cartFloat');
        const cartCount = document.getElementById('cartCount');

        if (cart.length > 0) {
            cartFloat.style.display = 'flex';
            cartCount.textContent = cart.reduce((sum, item) => sum + item.quantity, 0);
        } else {
            cartFloat.style.display = 'none';
        }
    }

    function goToCheckout() {
        window.location.href = '{{ route("customer.checkout") }}?foodcourt_id=' + foodcourtId;
    }

    // Update cart display on page load
    updateCartDisplay();
</script>
@endpush
@endsection
