@extends('layouts.app')

@section('title', 'FoodCourt - Pesan Makanan Online')

@push('styles')
<style>
    /* Landing page token aliases (these names were never defined in layouts/app) */
    :root {
        --color-bg-primary: #ffffff;
        --primary-dark: var(--color-primary);
        --primary-medium: var(--color-primary-medium);
        --surface-white: var(--color-bg-secondary);
        --bg-main: var(--color-bg-primary);
        --text-secondary: var(--color-text-secondary);
        --text-muted: var(--color-text-muted);
        --text-on-primary: var(--color-text-on-primary);
        --text-on-accent: var(--color-text-on-primary);
        --border-primary: var(--color-border);
        --border-light: var(--color-border-light);
        --neutral-slate: var(--color-secondary);
        --accent-cta: var(--color-primary-light);
        --bg-overlay-dark: linear-gradient(90deg, rgba(0, 32, 45, 0.78) 0%, rgba(0, 32, 45, 0.42) 100%);
    }

    /* Landing page specific styles using design system variables */
    .category-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 16px;
        overflow-x: auto;
        padding-bottom: 8px;
    }

    .tab {
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 500;
        color: var(--primary-dark);
        background: var(--bg-main);
        border: 1px solid var(--border-primary);
        border-radius: var(--radius-full);
        white-space: nowrap;
        transition: all var(--transition-fast);
    }

    .tab:hover {
        border-color: var(--primary-medium);
        background: #E0F4F9;
    }

    .tab.active {
        background: var(--primary-medium);
        color: var(--text-on-primary);
        border-color: var(--primary-medium);
    }

    .menu-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .menu-card {
        background: var(--surface-white);
        border-radius: var(--radius-lg);
        overflow: hidden;
        border: 1px solid var(--border-light);
        transition: all var(--transition-fast);
    }

    .menu-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    /* Shared section rhythm: same top/bottom padding and header spacing everywhere */
    .features {
        padding: 6px 0;
        background: var(--surface-white);
    }

    .foodcourt-section {
        /* Tighter top gap: sits right under the "Cara Menggunakan" section */
        padding: 48px 0 80px;
        background: #FDFEFD;
    }

    /* Tentang Kami is a long text block: needs real breathing room before the next section */
    #tentang-kami {
        padding-bottom: 56px;
    }

    .section-header {
        text-align: center;
        margin: 0 auto 48px;
    }

    .section-title {
        font-size: 32px;
        font-weight: 700;
        color: var(--primary-dark);
        margin-bottom: 12px;
    }

    .section-subtitle {
        font-size: 17px;
        color: var(--text-secondary);
        max-width: 600px;
        margin: 0 auto;
    }

    .about-content {
        max-width: 760px;
        margin: 0 auto;
        text-align: left;
        font-size: 17px;
        line-height: 1.7;
        color: var(--text-secondary);
    }

    .about-content p {
        margin-bottom: 20px;
    }

    .about-content h3 {
        font-size: 20px;
        font-weight: 600;
        color: var(--primary-dark);
        margin: 32px 0 12px;
    }

    .about-content ul {
        margin: 0 0 8px;
        padding-left: 20px;
    }

    .about-content li {
        margin-bottom: 10px;
    }

    .about-content strong {
        color: var(--primary-dark);
    }

    .about-content > :last-child {
        margin-bottom: 0;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .feature-card {
        padding: 32px;
        background: var(--bg-main);
        border: 1px solid var(--border-light);
        border-radius: var(--radius-xl);
        transition: all var(--transition-base);
    }

    .feature-card:hover {
        border-color: #E0F4F9;
        box-shadow: var(--shadow-lg);
        transform: translateY(-4px);
    }

    .feature-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        background: #E0F4F9;
        color: var(--primary-medium);
        border-radius: var(--radius-lg);
        margin-bottom: 16px;
    }

    .feature-title {
        font-size: 17px;
        font-weight: 600;
        color: var(--primary-dark);
        margin-bottom: 8px;
    }

    .feature-description {
        font-size: 13px;
        line-height: 1.6;
        color: var(--text-secondary);
    }

    /* How It Works */
    .how-it-works {
        padding: 80px 0;
    }

    .steps-container {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
    }

    .step {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 24px;
        position: relative;
        z-index: 2;
    }

    .step-number {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: 700;
        color: var(--primary-medium);
        background: #E0F4F9;
        border-radius: var(--radius-full);
        margin-bottom: 16px;
    }

    .step-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        background: var(--bg-main);
        color: var(--primary-medium);
        border-radius: var(--radius-xl);
        border: 2px solid #E0F4F9;
        margin-bottom: 16px;
    }

    .step-icon-dark {
        filter: brightness(0);
    }

    .step-title {
        font-size: 17px;
        font-weight: 600;
        color: var(--primary-dark);
        margin-bottom: 8px;
    }

    .step-description {
        font-size: 13px;
        color: var(--text-secondary);
        line-height: 1.6;
    }

    .step-line {
        flex: 1;
        height: 2px;
        background: #E0F4F9;
        margin-top: 22px;
        position: relative;
    }

    .step-line::before {
        content: '';
        position: absolute;
        top: -4px;
        left: 50%;
        width: 10px;
        height: 10px;
        background: var(--primary-medium);
        border: 3px solid var(--bg-main);
        border-radius: 50%;
        transform: translateX(-50%);
    }

    /* Discover/Banner Section */
    .discover-banner {
        position: relative;
        z-index: 1;
        min-height: 620px;
        overflow: hidden;
        box-shadow: var(--shadow-xl);
    }

    .discover-track {
        display: flex;
        height: 100%;
        min-height: 620px;
        transition: transform 600ms cubic-bezier(0.4, 0, 0.2, 1);
        will-change: transform;
    }

    .discover-slide {
        flex: 0 0 100%;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        min-height: 620px;
        background: var(--primary-dark);
        background-size: cover;
        background-position: center;
    }

    .discover-slide::before {
        content: '';
        position: absolute;
        inset: 0;
        background: var(--bg-overlay-dark);
    }

    .discover-content {
        position: relative;
        z-index: 2;
        text-align: left;
        padding: 60px;
        padding-left: 140px ;
        max-width: 640px;
        color: var(--text-on-primary);
    }

    .discover-title {
        font-size: 60px;
        font-weight: 800;
        margin-left: 
        margin-bottom: 16px;
        text-shadow: 0 4px 20px rgba(0,0,0,0.5);
        letter-spacing: 1px;
        line-height: 1.1;
        color: #FFFFFF
    }

    .discover-subtitle {
        font-size: 20px;
        margin-bottom: 32px;
        opacity: 0.95;
        line-height: 1.5;
        color: #FFFFFF
    }

    .discover-btn {
        display: inline-block;
        padding: 16px 32px;
        font-size: 15px;
        background: #FFFFFF;
        color: var(--primary-dark);
        border: none;
        border-radius: var(--radius-full);
        font-weight: 700;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.22);
        transition: all var(--transition-fast);
    }

    .discover-btn:hover {
        background: var(--primary-dark);
        color: #FFFFFF;
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .discover-dots {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin-top: 28px;
    }

    .discover-dot {
        width: 12px;
        height: 12px;
        border-radius: var(--radius-full);
        background: rgba(255,255,255,0.45);
        cursor: pointer;
        transition: all var(--transition-fast);
        border: 2px solid transparent;
    }

    .discover-dot:hover {
        background: rgba(255,255,255,0.8);
    }

    .discover-dot.active {
        background: white;
        transform: scale(1.3);
    }

    /* Food Court List */
    .foodcourt-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }

    .foodcourt-card {
        position: relative;
        background: #FFFFFF;
        border: 1px solid var(--border-light);
        border-radius: var(--radius-xl);
        padding: 24px;
        display: flex;
        gap: 24px;
        transition: all var(--transition-base);
        box-shadow: var(--shadow-md);
    }

    .foodcourt-card-link {
        position: absolute;
        inset: 0;
        z-index: 1;
        border-radius: inherit;
    }

    .foodcourt-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: var(--border-primary);
    }

    .foodcourt-media {
        flex: 0 0 200px;
        align-self: flex-start;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        border-radius: var(--radius-md);
        background: #F4F1EA;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .foodcourt-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .foodcourt-media img.foodcourt-media-icon {
        width: 64px;
        height: 64px;
        object-fit: contain;
        opacity: 0.35;
    }

    .foodcourt-info {
        flex: 1;
        min-width: 0;
        position: relative;
        padding-bottom: 48px;
    }

    .foodcourt-name {
        font-size: 24px;
        font-weight: 700;
        line-height: 1.3;
        margin-bottom: 8px;
        color: var(--primary-dark);
    }

    .foodcourt-desc {
        font-size: 14px;
        color: var(--text-secondary);
        line-height: 1.6;
        margin-bottom: 12px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .foodcourt-maps {
        position: relative;
        z-index: 2;
        font-size: 14px;
        color: var(--primary-dark);
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .foodcourt-maps:hover {
        color: var(--primary-medium);
    }

    .foodcourt-go {
        position: absolute;
        right: 0;
        bottom: 0;
        width: 36px;
        height: 36px;
        border-radius: var(--radius-full);
        border: 1px solid var(--border-primary);
        background: #FFFFFF;
        color: var(--primary-dark);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all var(--transition-fast);
    }

    .foodcourt-card:hover .foodcourt-go {
        background: var(--primary-medium);
        border-color: var(--primary-medium);
        color: var(--text-on-primary);
    }

    /* Scroll reveal (only armed when JS is present, so content is never stuck hidden) */
    .js-reveal .reveal {
        opacity: 0;
    }

    .js-reveal .reveal.is-visible {
        animation: reveal-in 600ms ease both;
        animation-delay: var(--reveal-delay, 0ms);
    }

    @keyframes reveal-in {
        from {
            opacity: 0;
            translate: 0 24px;
        }
        to {
            opacity: 1;
            translate: 0 0;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .js-reveal .reveal {
            opacity: 1;
            animation: none !important;
        }
    }

    @media (max-width: 1024px) {
        .features-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .foodcourt-list {
            grid-template-columns: 1fr;
        }
        .steps-container {
            flex-direction: column;
            gap: 32px;
        }
        .step-line {
            display: none;
        }
        .steps-container .step:not(:last-child)::after {
            content: '';
            position: absolute;
            bottom: -40px;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 32px;
            background: #E0F4F9;
        }
    }

    @media (max-width: 768px) {
        .features {
            padding: 56px 0;
        }
        .foodcourt-section {
            padding: 32px 0 56px;
        }
        .section-header {
            margin-bottom: 32px;
        }
        .about-content {
            font-size: 16px;
        }
        .features-grid {
            grid-template-columns: 1fr;
        }
        .discover-title {
            font-size: 40px;
        }
        .discover-subtitle {
            font-size: 17px;
        }
        .discover-banner,
        .discover-track,
        .discover-slide {
            min-height: 350px;
        }
        .discover-banner {
            margin: 24px -16px;
        }
        .discover-content {
            padding: 40px 28px 56px;
        }
        .foodcourt-media {
            flex-basis: 140px;
        }
        .foodcourt-name {
            font-size: 20px;
        }
        .menu-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Footer reveal: content scrolls over a fixed footer */
    .page-content {
        position: relative;
        z-index: 1;
        background: var(--bg-main);
        margin-bottom: var(--footer-height, 0px);
        padding-top: 36px;
    }

    /* Anchor targets clear the fixed navbar when jumped to */
    #tentang-kami,
    #cara-memesan,
    #foodcourt-list {
        scroll-margin-top: 88px;
    }

    .footer {
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 0;
        margin-top: 0;
        background: #EAEBED;
    }

</style>
@endpush

@section('content')
@include('partials.landing-navbar')

<!-- Discover Banner Section (full bleed, behind navbar/gradient) -->
    <section class="discover-banner" aria-labelledby="discover-title" id="discoverBanner">
        <div class="discover-track" id="discoverTrack"></div>
        <div class="discover-dots" id="discoverDots" style="position: absolute; bottom: 28px; left: 50%; transform: translateX(-50%); z-index: 10;"></div>
    </section>

<div class="page-content">


<!-- Tentang Kami Section -->
<section id="tentang-kami" class="features" aria-labelledby="tentang-kami-title">
    <div class="container">
        <header class="section-header reveal">
            <h2 id="tentang-kami-title" class="section-title">Tentang Kami</h2>
        </header>
        <div class="about-content reveal">
            <p>Flavorland adalah platform yang memudahkan pemesanan makanan dari berbagai gerai foodcourt dalam satu kali pesan. Kami hadir menjadi solusi dari permasalahan yang sering terjadi saat memesan banyak makanan gerai yang berbeda-beda, hal tersebut sangat memakan waktu dan tidak efisien. Tetapi dengan Flavorland, kini semuanya bisa dipesan dengan cepat dan mudah melalui satu device.</p>

            <h3>Cerita kami</h3>
            <p>Berawal dari pengalaman kami pribadi yang mengalami kesulitan saat ingin memesan makanan di foodcourt, kami harus mengantri, menunggu, dan datang ke setiap gerai makanan satu persatu. Hal tersebut menginspirasi kami untuk membuat akses yang dapat memudahkan pemesanan makanan.</p>

            <h3>Misi kami</h3>
            <ul>
                <li><strong>Kemudahan bagi pelanggan foodcourt:</strong> melakukan pemesanan dari berbagai gerai makanan dalam satu keranjang dan satu kali pembayaran.</li>
                <li><strong>Dukungan bagi UMKM kuliner:</strong> membantu pelaku usaha makanan dan minuman lokal menjangkau lebih banyak pelanggan dengan sistem yang efisien.</li>
            </ul>

            <h3>Kenapa memesan di Flavorland?</h3>
            <ul>
                <li><strong>Pesan lintas gerai:</strong> bebas memesan menu dari berbagai gerai di foodcourt dalam satu transaksi.</li>
                <li><strong>Tanpa antre:</strong> pesan langsung dari meja menggunakan website tanpa harus menunggu di setiap gerai.</li>
                <li><strong>Pembayaran praktis:</strong> mendukung berbagai metode pembayaran untuk setiap transaksi.</li>
            </ul>

            <h3>Siap menjelajahi rasa baru?</h3>
            <p>Lihat daftar gerai dan menu favorit Anda hari ini, dan nikmati kemudahan memesan makanan.</p>
        </div>
    </div>
</section>

<section id="cara-memesan" class="features" aria-labelledby="features-title">
    <div class="container">
        <header class="section-header reveal">
            <h2 id="how-it-works-title" class="section-title">Cara Menggunakan FlavorLand</h2>
            <p class="section-subtitle">Pesan makanan favorit Anda hanya dalam 5 langkah mudah</p>
        </header>
        <div class="steps-container">
            <article class="step reveal">
                <div class="step-number">1</div>
                <div class="step-icon">
                    <img src="{{ asset('icons/Food-Court.svg') }}" alt="Pilih Food Court" width="32" height="32">
                </div>
                <h3 class="step-title">Pilih Food Court atau Scan Kode QR</h3>
                <p class="step-description">Temukan food court terdekat dari daftar atau scan kode QR di meja untuk langsung memulai pemesanan.</p>
            </article>
            <article class="step reveal">
                <div class="step-number">2</div>
                <div class="step-icon">
                    <img class="step-icon-dark" src="{{ asset('icons/Restaurant.svg') }}" alt="Pilih Restoran" width="32" height="32">
                </div>
                <h3 class="step-title">Lihat dan Pilih Restoran</h3>
                <p class="step-description">Jelajahi berbagai restoran yang tersedia, lihat menu unggulan, dan pilih tempat makan favorit Anda.</p>
            </article>

            <article class="step reveal">
                <div class="step-number">3</div>
                <div class="step-icon">
                    <img class="step-icon-dark" src="{{ asset('icons/Menu-List.svg') }}" alt="Pilih Menu" width="32" height="32">
                </div>
                <h3 class="step-title">Pilih Menu dan Masukkan ke Keranjang</h3>
                <p class="step-description">Pilih menu yang diinginkan, tentukan jumlah, dan tambahkan ke keranjang belanja. Bisa memesan dari banyak restoran sekaligus.</p>
            </article>

            <article class="step reveal">
                <div class="step-number">4</div>
                <div class="step-icon">
                    <img class="step-icon-dark" src="{{ asset('icons/User-Account.svg') }}" alt="Isi Identitas dan Bayar" width="32" height="32">
                </div>
                <h3 class="step-title">Isi Identitas dan Lakukan Pembayaran</h3>
                <p class="step-description">Masukkan nama, nomor telpon, dan nomor meja, lalu bayar dengan QRIS, e-wallet, kartu, atau tunai. Transaksi aman dan terenkripsi.</p>
            </article>

            <article class="step reveal">
                <div class="step-number">5</div>
                <div class="step-icon">
                    <img src="{{ asset('icons/Time.svg') }}" alt="Tunggu Pesanan" width="32" height="32">
                </div>
                <h3 class="step-title">Tunggu Hingga Pesanan Diantarkan</h3>
                <p class="step-description">Duduk santai di meja Anda. Pesanan akan diantar langsung ke meja oleh tim food court. Nikmati makanan Anda!</p>
            </article>
        </div>
    </div>
</section>

<!-- How It Works Section -->

<!-- Food Court List Section -->
<section id="foodcourt-list" class="foodcourt-section" aria-labelledby="foodcourt-list-title">
    <div class="container">
        <header class="section-header reveal">
            <h2 id="foodcourt-list-title" class="section-title">Pilih Food Court</h2>
            <p class="section-subtitle">Temukan food court Anda saat ini dan mulai pesan makanan</p>
        </header>
        
        <div class="foodcourt-list">
            @forelse($foodcourts as $foodcourt)
            <div class="foodcourt-card reveal">
                <a href="{{ route('customer.foodcourt', $foodcourt->id) }}" class="foodcourt-card-link" aria-label="Buka {{ $foodcourt->name }}"></a>
                <div class="foodcourt-media">
                    @if($foodcourt->banner_image)
                        <img src="{{ asset('storage/' . $foodcourt->banner_image) }}" alt="{{ $foodcourt->name }}">
                    @else
                        <img src="{{ asset('icons/Food-Court.svg') }}" alt="" class="foodcourt-media-icon">
                    @endif
                </div>
                <div class="foodcourt-info">
                    <h3 class="foodcourt-name">{{ $foodcourt->name }}</h3>
                    @if($foodcourt->description)
                        <p class="foodcourt-desc">{{ $foodcourt->description }}</p>
                    @endif
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode(trim($foodcourt->name . ' ' . $foodcourt->address)) }}"
                       class="foodcourt-maps" target="_blank" rel="noopener">Lihat di Google Maps &rarr;</a>
                    <span class="foodcourt-go" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l14 0"/><path d="M13 6l6 6l-6 6"/></svg>
                    </span>
                </div>
            </div>
            @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px; background: var(--surface-white); border-radius: var(--radius-xl); border: 1px solid var(--border-light);">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto 16px; color: var(--neutral-slate);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/><path d="M5 21l0 -10.15"/><path d="M19 21l0 -10.15"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/></svg>
                <p style="font-size: 16px; color: var(--text-secondary);">Belum ada food court yang tersedia saat ini.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

</div>

@include('partials.landing-footer')

@push('scripts')
<script>
    // Discover Banner Carousel
    const foodcourts = @json($foodcourts);
    const track = document.getElementById('discoverTrack');
    const dotsContainer = document.getElementById('discoverDots');

    const gradients = [
        'linear-gradient(135deg, var(--primary-dark) 0%, var(--accent-cta) 100%)',
        'linear-gradient(135deg, #1a4a6b 0%, var(--primary-dark) 100%)',
        'linear-gradient(135deg, var(--accent-cta) 0%, var(--neutral-slate) 100%)',
        'linear-gradient(135deg, #004d6e 0%, var(--accent-cta) 60%, var(--neutral-slate) 100%)',
    ];

    const slides = foodcourts.length > 0 ? foodcourts : [{ name: null, description: null, banner_image: null }];
    let currentIndex = 0;
    let autoTimer = null;

    // Build slides
    slides.forEach((fc, i) => {
        const slide = document.createElement('div');
        slide.className = 'discover-slide';
        if (fc.banner_image) {
            slide.style.backgroundImage = `url(/storage/${fc.banner_image})`;
            slide.style.backgroundSize = 'cover';
            slide.style.backgroundPosition = 'center';
        } else {
            slide.style.background = gradients[i % gradients.length];
        }

        const name = 'Discover';
        const desc = fc.description || 'Jelajahi food court terdekat dan temukan makanan favorit Anda';

        slide.innerHTML = `
            <div class="discover-content">
                <h2 class="discover-title">${name}</h2>
                <p class="discover-subtitle">${desc}</p>
                <a href="#foodcourt-list" class="discover-btn">Lihat Semua Food Court</a>
            </div>`;
        track.appendChild(slide);
    });

    // Build dots
    slides.forEach((_, i) => {
        const dot = document.createElement('div');
        dot.className = 'discover-dot' + (i === 0 ? ' active' : '');
        dot.setAttribute('role', 'button');
        dot.setAttribute('aria-label', `Slide ${i + 1}`);
        dot.addEventListener('click', () => goTo(i));
        dotsContainer.appendChild(dot);
    });

    function goTo(index) {
        currentIndex = (index + slides.length) % slides.length;
        track.style.transform = `translateX(-${currentIndex * 100}%)`;
        dotsContainer.querySelectorAll('.discover-dot').forEach((d, i) => {
            d.classList.toggle('active', i === currentIndex);
        });
    }

    function startAuto() {
        autoTimer = setInterval(() => goTo(currentIndex + 1), 5000);
    }

    function stopAuto() {
        clearInterval(autoTimer);
    }

    // Pause on hover
    track.addEventListener('mouseenter', stopAuto);
    track.addEventListener('mouseleave', startAuto);

    // Touch swipe
    let touchStartX = 0;
    track.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
    track.addEventListener('touchend', e => {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) {
            stopAuto();
            goTo(diff > 0 ? currentIndex + 1 : currentIndex - 1);
            startAuto();
        }
    });

    goTo(0);
    startAuto();

    // Scroll reveal for the feature and food court sections
    document.documentElement.classList.add('js-reveal');
    const revealItems = document.querySelectorAll('.reveal');
    const groupCounts = new Map();

    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                revealObserver.unobserve(entry.target);
            });
        }, { threshold: 0.15, rootMargin: '0px' });

        revealItems.forEach(el => {
            const parent = el.parentElement;
            const index = groupCounts.get(parent) ?? 0;
            groupCounts.set(parent, index + 1);
            el.style.setProperty('--reveal-delay', `${Math.min(index, 2) * 100}ms`);
            revealObserver.observe(el);
        });
    } else {
        revealItems.forEach(el => el.classList.add('is-visible'));
    }

    // Category tabs filter
    const tabs = document.querySelectorAll('.category-tabs .tab');
    const menuGrid = document.getElementById('menuGrid');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => {
                t.classList.remove('active');
                t.setAttribute('aria-selected', 'false');
            });
            tab.classList.add('active');
            tab.setAttribute('aria-selected', 'true');
            // Filter logic would go here
        });
    });
    // Footer reveal: keep the spacer sized to the fixed footer
    const footer = document.querySelector('.footer');
    if (footer) {
        const syncFooterHeight = () => {
            document.documentElement.style.setProperty('--footer-height', `${footer.offsetHeight}px`);
        };
        syncFooterHeight();
        if ('ResizeObserver' in window) {
            new ResizeObserver(syncFooterHeight).observe(footer);
        } else {
            window.addEventListener('resize', syncFooterHeight);
        }
    }
</script>
@endpush
@endsection