@extends('layouts.app')

@section('title', 'FoodCourt - Pesan Makanan Online')

@push('styles')
<style>
    /* Hero Section */
    .hero {
        position: relative;
        padding: 80px 0 100px;
        overflow: hidden;
    }

    .hero-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 48px;
        align-items: center;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: #ECFDF5;
        color: var(--color-success);
        font-size: 13px;
        font-weight: 600;
        border-radius: var(--radius-full);
        margin-bottom: 20px;
    }

    .hero-title {
        font-size: 48px;
        font-weight: 800;
        line-height: 1.15;
        color: var(--color-text-primary);
        margin-bottom: 20px;
    }

    .hero-title .highlight {
        background: linear-gradient(135deg, var(--color-primary-medium) 0%, var(--color-primary-light) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-description {
        font-size: 17px;
        line-height: 1.7;
        color: var(--color-text-secondary);
        margin-bottom: 32px;
        max-width: 520px;
    }

    .hero-actions {
        display: flex;
        gap: 16px;
        margin-bottom: 40px;
        flex-wrap: wrap;
    }

    .hero-stats {
        display: flex;
        gap: 32px;
        flex-wrap: wrap;
    }

    .stat {
        display: flex;
        flex-direction: column;
    }

    .stat-number {
        font-size: 24px;
        font-weight: 700;
        color: var(--color-primary);
        line-height: 1.2;
    }

    .stat-label {
        font-size: 13px;
        color: var(--color-text-muted);
    }

    /* Hero Visual - Phone Mockup */
    .hero-visual {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .phone-mockup {
        position: relative;
        z-index: 2;
    }

    .phone-frame {
        width: 320px;
        border-radius: 36px;
        background: linear-gradient(145deg, #1A1A2E 0%, #0D0D1A 100%);
        padding: 8px;
        box-shadow: 
            0 25px 50px rgba(0, 0, 0, 0.25),
            0 0 0 1px rgba(255, 255, 255, 0.05),
            inset 0 1px 0 rgba(255, 255, 255, 0.1);
    }

    .phone-screen {
        border-radius: 28px;
        background: var(--color-bg-secondary);
        overflow: hidden;
    }

    .app-preview {
        height: 640px;
        display: flex;
        flex-direction: column;
        background: var(--color-bg-primary);
    }

    .app-header {
        padding: 16px 20px;
        background: var(--color-bg-secondary);
        border-bottom: 1px solid var(--color-border-light);
    }

    .app-logo {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        font-size: 17px;
        color: var(--color-primary);
    }

    .app-logo svg {
        color: var(--color-primary-light);
    }

    .app-content {
        flex: 1;
        overflow-y: auto;
        padding: 16px;
    }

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
        color: var(--color-text-muted);
        border-radius: var(--radius-full);
        white-space: nowrap;
        transition: all var(--transition-fast);
    }

    .tab.active {
        background: var(--color-primary-medium);
        color: var(--color-text-on-primary);
    }

    .menu-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .menu-card {
        background: var(--color-bg-secondary);
        border-radius: var(--radius-lg);
        overflow: hidden;
        border: 1px solid var(--color-border-light);
        transition: all var(--transition-fast);
    }

    .menu-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .menu-img {
        height: 80px;
        background: linear-gradient(135deg, #E0F4F9 0%, var(--color-secondary) 100%);
    }

    .menu-info {
        padding: 12px;
    }

    .menu-info h4 {
        font-size: 13px;
        font-weight: 600;
        color: var(--color-text-primary);
        margin-bottom: 4px;
    }

    .menu-info p {
        font-size: 13px;
        font-weight: 700;
        color: var(--color-primary-medium);
    }

    .app-bottom-nav {
        display: flex;
        justify-content: space-around;
        padding: 12px 0;
        background: var(--color-bg-secondary);
        border-top: 1px solid var(--color-border-light);
    }

    .nav-item {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        color: var(--color-text-muted);
        border-radius: var(--radius-md);
        transition: all var(--transition-fast);
    }

    .nav-item.active {
        color: var(--color-primary-medium);
        background: #E0F4F9;
    }

    .nav-item:hover {
        background: var(--color-bg-tertiary);
    }

    .phone-shadow {
        position: absolute;
        bottom: -20px;
        left: 50%;
        transform: translateX(-50%);
        width: 200px;
        height: 30px;
        background: radial-gradient(ellipse, rgba(0, 0, 0, 0.15) 0%, transparent 70%);
        border-radius: 50%;
        filter: blur(10px);
        z-index: 1;
    }

    /* Floating Cards */
    .floating-card {
        position: absolute;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 20px;
        background: var(--color-bg-secondary);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--color-border-light);
        font-weight: 500;
        font-size: 13px;
        color: var(--color-text-primary);
        animation: float 4s ease-in-out infinite;
    }

    .floating-card svg {
        color: var(--color-primary-medium);
        flex-shrink: 0;
    }

    .card-1 {
        top: 10%;
        right: -15%;
        animation-delay: 0s;
    }

    .card-2 {
        top: 50%;
        left: -20%;
        animation-delay: 1.3s;
    }

    .card-3 {
        bottom: 15%;
        right: -10%;
        animation-delay: 2.6s;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-12px); }
    }

    /* Features Section */
    .features {
        padding: 80px 0;
        background: var(--color-bg-secondary);
    }

    .section-header {
        text-align: center;
        margin-bottom: 48px;
    }

    .section-title {
        font-size: 30px;
        font-weight: 700;
        color: var(--color-text-primary);
        margin-bottom: 12px;
    }

    .section-subtitle {
        font-size: 17px;
        color: var(--color-text-secondary);
        max-width: 600px;
        margin: 0 auto;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .feature-card {
        padding: 32px;
        background: var(--color-bg-primary);
        border: 1px solid var(--color-border-light);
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
        color: var(--color-primary-medium);
        border-radius: var(--radius-lg);
        margin-bottom: 16px;
    }

    .feature-title {
        font-size: 17px;
        font-weight: 600;
        color: var(--color-text-primary);
        margin-bottom: 8px;
    }

    .feature-description {
        font-size: 13px;
        line-height: 1.6;
        color: var(--color-text-secondary);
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
        color: var(--color-primary-medium);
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
        background: var(--color-bg-primary);
        color: var(--color-primary-medium);
        border-radius: var(--radius-xl);
        border: 2px solid #E0F4F9;
        margin-bottom: 16px;
    }

    .step-title {
        font-size: 17px;
        font-weight: 600;
        color: var(--color-text-primary);
        margin-bottom: 8px;
    }

    .step-description {
        font-size: 13px;
        color: var(--color-text-secondary);
        line-height: 1.6;
    }

    .step-line {
        flex: 1;
        height: 2px;
        background: linear-gradient(90deg, #E0F4F9 0%, var(--color-secondary) 100%);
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
        background: var(--color-primary-medium);
        border: 3px solid var(--color-bg-primary);
        border-radius: 50%;
        transform: translateX(-50%);
    }

    /* Testimonials */
    .testimonials {
        padding: 80px 0;
        background: var(--color-bg-secondary);
    }

    .testimonials-slider {
        position: relative;
        max-width: 900px;
        margin: 0 auto;
    }

    .testimonial-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .testimonial-card {
        padding: 32px;
        background: var(--color-bg-primary);
        border: 1px solid var(--color-border-light);
        border-radius: var(--radius-xl);
        transition: all var(--transition-base);
    }

    .testimonial-card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-4px);
    }

    .testimonial-rating {
        display: flex;
        gap: 4px;
        margin-bottom: 16px;
        color: var(--color-warning);
        font-size: 17px;
    }

    .testimonial-text {
        font-size: 15px;
        line-height: 1.7;
        color: var(--color-text-secondary);
        margin-bottom: 24px;
    }

    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .author-avatar {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--color-primary-medium) 0%, var(--color-primary-light) 100%);
        color: white;
        font-weight: 700;
        font-size: 13px;
        border-radius: var(--radius-full);
    }

    .author-name {
        font-size: 15px;
        font-weight: 600;
        color: var(--color-text-primary);
    }

    .author-role {
        font-size: 13px;
        color: var(--color-text-muted);
    }

    .slider-dots {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 32px;
    }

    .dot {
        width: 10px;
        height: 10px;
        border-radius: var(--radius-full);
        background: var(--color-border);
        border: none;
        padding: 0;
        transition: all var(--transition-fast);
    }

    .dot.active {
        background: var(--color-primary-medium);
        transform: scale(1.2);
    }

    .dot:hover {
        background: var(--color-secondary);
    }

    /* CTA Section */
    .cta {
        padding: 80px 0;
    }

    .cta-content {
        text-align: center;
        max-width: 640px;
        margin: 0 auto;
        padding: 48px;
        background: linear-gradient(135deg, var(--color-primary-medium) 0%, var(--color-primary) 100%);
        border-radius: var(--radius-xl);
        color: white;
    }

    .cta-title {
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .cta-description {
        font-size: 17px;
        opacity: 0.9;
        margin-bottom: 32px;
        line-height: 1.6;
    }

    .cta-btn {
        background: white;
        color: var(--color-primary-medium);
    }

    .cta-btn:hover {
        background: var(--color-bg-tertiary);
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    /* Discover/Banner Section */
    .discover-banner {
        position: relative;
        min-height: 400px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin: 40px 0;
        border-radius: var(--radius-xl);
        overflow: hidden;
        box-shadow: var(--shadow-xl);
    }

    .discover-banner::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(180deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.6) 100%);
        z-index: 1;
    }

    .discover-content {
        position: relative;
        z-index: 2;
        text-align: center;
        padding: 40px;
        max-width: 800px;
    }

    .discover-title {
        font-size: 60px;
        font-weight: 800;
        margin-bottom: 16px;
        text-shadow: 0 4px 20px rgba(0,0,0,0.5);
        letter-spacing: 1px;
    }

    .discover-subtitle {
        font-size: 20px;
        margin-bottom: 32px;
        opacity: 0.95;
        line-height: 1.5;
    }

    .discover-btn {
        padding: 16px 32px;
        font-size: 15px;
        background: white;
        color: var(--color-primary-medium);
        border: none;
        border-radius: var(--radius-full);
        font-weight: 600;
        transition: all var(--transition-fast);
    }

    .discover-btn:hover {
        background: var(--color-bg-tertiary);
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .discover-dots {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin-top: 24px;
    }

    .discover-dot {
        width: 12px;
        height: 12px;
        border-radius: var(--radius-full);
        background: rgba(255,255,255,0.5);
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
        border-color: var(--color-primary-light);
        box-shadow: 0 0 10px rgba(255,255,255,0.5);
    }

    /* Food Court List */
    .foodcourt-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 24px;
        margin: 40px 0 60px;
    }

    .foodcourt-card {
        background: var(--color-bg-secondary);
        border: 1px solid var(--color-border-light);
        border-radius: var(--radius-xl);
        padding: 24px;
        display: flex;
        flex-direction: column;
        transition: all var(--transition-base);
        text-decoration: none;
        box-shadow: var(--shadow-sm);
    }

    .foodcourt-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: #E0F4F9;
    }

    .foodcourt-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 16px;
    }

    .foodcourt-info {
        flex: 1;
    }

    .foodcourt-name {
        font-size: 20px;
        font-weight: 700;
        color: var(--color-text-primary);
        margin-bottom: 8px;
    }

    .foodcourt-location {
        font-size: 13px;
        color: var(--color-text-muted);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .foodcourt-desc {
        font-size: 14px;
        color: var(--color-text-secondary);
        line-height: 1.6;
        margin-bottom: 16px;
        flex: 1;
    }

    .foodcourt-stats {
        display: flex;
        gap: 24px;
        padding-top: 16px;
        border-top: 1px solid var(--color-border-light);
    }

    .foodcourt-stat {
        display: flex;
        flex-direction: column;
    }

    .foodcourt-stat-value {
        font-size: 18px;
        font-weight: 700;
        color: var(--color-primary-medium);
        font-family: 'JetBrains Mono', monospace;
    }

    .foodcourt-stat-label {
        font-size: 11px;
        color: var(--color-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    @media (max-width: 1024px) {
        .hero-container {
            grid-template-columns: 1fr;
            text-align: center;
        }
        .hero-content {
            order: 2;
        }
        .hero-visual {
            order: 1;
        }
        .hero-actions {
            justify-content: center;
        }
        .hero-stats {
            justify-content: center;
        }
        .floating-card {
            display: none;
        }
        .features-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .testimonial-cards {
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
            background: linear-gradient(180deg, #E0F4F9 0%, var(--color-secondary) 100%);
        }
        .footer-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .hero {
            padding: 60px 0 80px;
        }
        .hero-title {
            font-size: 36px;
        }
        .hero-description {
            font-size: 15px;
        }
        .hero-stats {
            gap: 16px;
        }
        .stat-number {
            font-size: 20px;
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
        .cta-content {
            padding: 32px 24px;
        }
        .cta-title {
            font-size: 24px;
        }
        .discover-banner {
            min-height: 300px;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero" aria-labelledby="hero-title">
    <div class="container hero-container">
        <div class="hero-content">
            <span class="hero-badge">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="M12 6v6l4 2"/></svg>
                Baru! Pesan dari meja tanpa antri
            </span>
            <h1 id="hero-title" class="hero-title">Pesan Makanan Food Court <span class="highlight">Lebih Cepat & Mudah</span></h1>
            <p class="hero-description">Pesan dari tempat duduk Anda, bayar digital, dan makanan diantarkan ke meja. Nikmati pengalaman makan tanpa antre dan repot.</p>
            <div class="hero-actions">
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 21l18 0"/><path d="M6 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/><path d="M5 21l0 -10.15"/><path d="M19 21l0 -10.15"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/></svg>
                    Mulai Pesan Sekarang
                </a>
                <a href="#how-it-works" class="btn btn-outline btn-lg">Cara Kerja</a>
            </div>
            <div class="hero-stats">
                <div class="stat">
                    <span class="stat-number">{{ $foodcourts->count() }}+</span>
                    <span class="stat-label">Food Court</span>
                </div>
                <div class="stat">
                    <span class="stat-number">{{ $foodcourts->sum(fn($fc) => $fc->merchants->count()) }}+</span>
                    <span class="stat-label">Restoran</span>
                </div>
                <div class="stat">
                    <span class="stat-number">10K+</span>
                    <span class="stat-label">Pengguna</span>
                </div>
                <div class="stat">
                    <span class="stat-number">4.8★</span>
                    <span class="stat-label">Rating</span>
                </div>
            </div>
        </div>
        
        <div class="hero-visual" aria-hidden="true">
            <div class="phone-mockup">
                <div class="phone-frame">
                    <div class="phone-screen">
                        <div class="app-preview">
                            <div class="app-header">
                                <div class="app-logo">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/><path d="M5 21l0 -10.15"/><path d="M19 21l0 -10.15"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/></svg>
                                    <span>FoodCourt</span>
                                </div>
                            </div>
                            <div class="app-content">
                                <div class="category-tabs">
                                    <span class="tab active">Semua</span>
                                    <span class="tab">Nusantara</span>
                                    <span class="tab">Western</span>
                                    <span class="tab">Minuman</span>
                                </div>
                                <div class="menu-grid">
                                    <div class="menu-card">
                                        <div class="menu-img"></div>
                                        <div class="menu-info">
                                            <h4>Ayam Geprek Sambal</h4>
                                            <p>Rp 18.000</p>
                                        </div>
                                    </div>
                                    <div class="menu-card">
                                        <div class="menu-img"></div>
                                        <div class="menu-info">
                                            <h4>Nasi Goreng Spesial</h4>
                                            <p>Rp 22.000</p>
                                        </div>
                                    </div>
                                    <div class="menu-card">
                                        <div class="menu-img"></div>
                                        <div class="menu-info">
                                            <h4>Es Teh Manis</h4>
                                            <p>Rp 5.000</p>
                                        </div>
                                    </div>
                                    <div class="menu-card">
                                        <div class="menu-img"></div>
                                        <div class="menu-info">
                                            <h4>Chicken Katsu</h4>
                                            <p>Rp 28.000</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="app-bottom-nav">
                                <a href="#" class="nav-item active">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/></svg>
                                </a>
                                <a href="#" class="nav-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 5a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2l0 -14"/><path d="M9 7l6 0"/><path d="M9 11l6 0"/><path d="M9 15l4 0"/></svg>
                                </a>
                                <a href="#" class="nav-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 9h8"/><path d="M8 13h6"/><path d="M15 18h-2l-5 3v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v5.5"/><path d="M19 16v3"/><path d="M19 22v.01"/></svg>
                                </a>
                                <a href="#" class="nav-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M9 10a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="phone-shadow"></div>
            </div>
            
            <div class="floating-card card-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 7l2 9m-10 -9l-2 9m-1 -9h14m2 5h-18"/></svg>
                <span>Pesan di Meja</span>
            </div>
            <div class="floating-card card-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 15h-3a1 1 0 0 1 -1 -1v-8a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v3"/><path d="M12 19h-4a1 1 0 0 1 -1 -1v-8a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v2.5"/><path d="M12 14a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M16 19h6"/><path d="M19 16v6"/></svg>
                <span>Bayar Digital</span>
            </div>
            <div class="floating-card card-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M21 12.3a9 9 0 1 0 -8.683 8.694"/><path d="M12 7v5l2 2"/><path d="M16 19a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/></svg>
                <span>Antar Cepat</span>
            </div>
        </div>
    </div>
</section>

<!-- Discover Banner Section -->
<section class="discover-banner" aria-labelledby="discover-title" id="discoverBanner">
    <div class="discover-content">
        <h2 id="discover-title" class="discover-title">Discover</h2>
        <p class="discover-subtitle">Jelajahi food court terdekat dan temukan makanan favorit Anda</p>
        <a href="#foodcourt-list" class="discover-btn">Lihat Semua Food Court</a>
        <div class="discover-dots" id="discoverDots"></div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="features" aria-labelledby="features-title">
    <div class="container">
        <header class="section-header">
            <h2 id="features-title" class="section-title">Mengapa Memilih FoodCourt?</h2>
            <p class="section-subtitle">Fitur-fitur unggulan untuk pengalaman berbelanja makanan terbaik</p>
        </header>
        
        <div class="features-grid">
            <article class="feature-card">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/><path d="M5 21l0 -10.15"/><path d="M19 21l0 -10.15"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/></svg>
                </div>
                <h3 class="feature-title">Berbagai Pilihan Restoran</h3>
                <p class="feature-description">50+ restoran dan warung makanan dalam satu platform. Dari masakan Nusantara, Western, hingga minuman segar.</p>
            </article>
            
            <article class="feature-card">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 7l2 9m-10 -9l-2 9m-1 -9h14m2 5h-18"/></svg>
                </div>
                <h3 class="feature-title">Pesan dari Meja (QR Code)</h3>
                <p class="feature-description">Scan QR code di meja, pilih menu, dan pesan langsung dari smartphone. Tidak perlu antri di kasir.</p>
            </article>
            
            <article class="feature-card">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 15h-3a1 1 0 0 1 -1 -1v-8a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v3"/><path d="M12 19h-4a1 1 0 0 1 -1 -1v-8a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v2.5"/><path d="M12 14a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M16 19h6"/><path d="M19 16v6"/></svg>
                </div>
                <h3 class="feature-title">Pembayaran Digital Aman</h3>
                <p class="feature-description">Bayar dengan e-wallet, transfer bank, atau kartu kredit. Transaksi terenkripsi dan aman 100%.</p>
            </article>
            
            <article class="feature-card">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M21 12.3a9 9 0 1 0 -8.683 8.694"/><path d="M12 7v5l2 2"/><path d="M16 19a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/></svg>
                </div>
                <h3 class="feature-title">Pengiriman Cepat ke Meja</h3>
                <p class="feature-description">Makanan diantarkan langsung ke nomor meja Anda dalam hitungan menit. Fresh dan hangat saat sampai.</p>
            </article>
            
            <article class="feature-card">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 5a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2l0 -14"/><path d="M9 7l6 0"/><path d="M9 11l6 0"/><path d="M9 15l4 0"/></svg>
                </div>
                <h3 class="feature-title">Riwayat & Pesan Ulang</h3>
                <p class="feature-description">Lihat riwayat pesanan dan pesan ulang menu favorit dengan satu sentuhan. Hemat waktu untuk pesanan rutin.</p>
            </article>
            
            <article class="feature-card">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M9 10a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855"/></svg>
                </div>
                <h3 class="feature-title">Program Loyalitas & Poin</h3>
                <p class="feature-description">Kumpulkan poin setiap transaksi dan tukarkan dengan diskon atau menu gratis. Semakin sering makin untung.</p>
            </article>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section id="how-it-works" class="how-it-works" aria-labelledby="how-title">
    <div class="container">
        <header class="section-header">
            <h2 id="how-title" class="section-title">Cara Kerja FoodCourt</h2>
            <p class="section-subtitle">Hanya 4 langkah mudah untuk menikmati makanan favorit</p>
        </header>
        
        <div class="steps-container">
            <div class="step">
                <div class="step-number">01</div>
                <div class="step-content">
                    <div class="step-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 18.5l-3 -1.5l-6 3v-13l6 -3l6 3l6 -3v7.5"/><path d="M9 4v13"/><path d="M15 7v5.5"/><path d="M21.121 20.121a3 3 0 1 0 -4.242 0c.418 .419 1.125 1.045 2.121 1.879c1.051 -.89 1.759 -1.516 2.121 -1.879"/><path d="M19 18v.01"/></svg>
                    </div>
                    <h3 class="step-title">Pilih Lokasi & Meja</h3>
                    <p class="step-description">Masuk ke food court, pilih meja kosong, dan scan QR code yang tersedia di meja untuk membuka menu digital.</p>
                </div>
            </div>
            
            <div class="step-line"></div>
            
            <div class="step">
                <div class="step-number">02</div>
                <div class="step-content">
                    <div class="step-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 5a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2l0 -14"/><path d="M9 7l6 0"/><path d="M9 11l6 0"/><path d="M9 15l4 0"/></svg>
                    </div>
                    <h3 class="step-title">Jelajahi & Pilih Menu</h3>
                    <p class="step-description">Telusuri menu dari berbagai restoran, lihat foto, deskripsi, harga, dan ulasan. Tambahkan ke keranjang.</p>
                </div>
            </div>
            
            <div class="step-line"></div>
            
            <div class="step">
                <div class="step-number">03</div>
                <div class="step-content">
                    <div class="step-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 15h-3a1 1 0 0 1 -1 -1v-8a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v3"/><path d="M12 19h-4a1 1 0 0 1 -1 -1v-8a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v2.5"/><path d="M12 14a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M16 19h6"/><path d="M19 16v6"/></svg>
                    </div>
                    <h3 class="step-title">Bayar & Konfirmasi</h3>
                    <p class="step-description">Pilih metode pembayaran favorit (e-wallet, transfer, kartu). Pesanan dikonfirmasi otomatis ke dapur.</p>
                </div>
            </div>
            
            <div class="step-line"></div>
            
            <div class="step">
                <div class="step-number">04</div>
                <div class="step-content">
                    <div class="step-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 7l2 9m-10 -9l-2 9m-1 -9h14m2 5h-18"/></svg>
                    </div>
                    <h3 class="step-title">Makanan Diantar ke Meja</h3>
                    <p class="step-description">Tenang menunggu di meja. Tim kami mengantarkan pesanan langsung ke nomor meja Anda. Selamat menikmati!</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section id="testimonials" class="testimonials" aria-labelledby="testimonials-title">
    <div class="container">
        <header class="section-header">
            <h2 id="testimonials-title" class="section-title">Apa Kata Pelanggan Kami?</h2>
            <p class="section-subtitle">Ribuan pelanggan puas telah menggunakannya</p>
        </header>
        
        <div class="testimonials-slider" role="region" aria-label="Testimoni pelanggan">
            <div class="testimonial-cards">
                <article class="testimonial-card">
                    <div class="testimonial-rating">
                        <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                    </div>
                    <p class="testimonial-text">"Sangat membantu saat makan siang di jam sibuk. Tidak perlu antri panjang, cukup scan QR dan makanan datang ke meja. Harganya juga sama seperti beli langsung!"</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">AR</div>
                        <div class="author-info">
                            <h4 class="author-name">Andi Rahmat</h4>
                            <p class="author-role">Karyawan Swasta</p>
                        </div>
                    </div>
                </article>
                
                <article class="testimonial-card">
                    <div class="testimonial-rating">
                        <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                    </div>
                    <p class="testimonial-text">"Fitur pesan ulang favorit favoritku! Cukup buka riwayat, klik pesan lagi, dan bayar. Cocok banget buat yang tiap hari makan di tempat yang sama."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">SD</div>
                        <div class="author-info">
                            <h4 class="author-name">Siti Dewi</h4>
                            <p class="author-role">Mahasiswi</p>
                        </div>
                    </div>
                </article>
                
                <article class="testimonial-card">
                    <div class="testimonial-rating">
                        <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                    </div>
                    <p class="testimonial-text">"Pilihan restorannya banyak banget, dari yang murah meriah sampai premium. Pembayaran pakai e-wallet lancar jaya. Recommended buat yang males antri!"</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">BP</div>
                        <div class="author-info">
                            <h4 class="author-name">Budi Prasetyo</h4>
                            <p class="author-role">Freelancer</p>
                        </div>
                    </div>
                </article>
            </div>
            <div class="slider-dots" aria-label="Navigasi testimoni">
                <button class="dot active" aria-label="Testimoni 1"></button>
                <button class="dot" aria-label="Testimoni 2"></button>
                <button class="dot" aria-label="Testimoni 3"></button>
            </div>
        </div>
    </div>
</section>

<!-- Food Court List Section -->
<section id="foodcourt-list" aria-labelledby="foodcourt-list-title">
    <div class="container">
        <header class="section-header">
            <h2 id="foodcourt-list-title" class="section-title">Pilih Food Court</h2>
            <p class="section-subtitle">Temukan food court favorit Anda dan mulai pesan makanan</p>
        </header>
        
        <div class="foodcourt-list">
            @forelse($foodcourts as $foodcourt)
            <a href="{{ route('customer.foodcourt', $foodcourt->id) }}" class="foodcourt-card">
                <div class="foodcourt-header">
                    <div class="foodcourt-info">
                        <div class="foodcourt-name">{{ $foodcourt->name }}</div>
                        <div class="foodcourt-location">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 18.5l-3 -1.5l-6 3v-13l6 -3l6 3l6 -3v7.5"/><path d="M9 4v13"/><path d="M15 7v5.5"/><path d="M21.121 20.121a3 3 0 1 0 -4.242 0c.418 .419 1.125 1.045 2.121 1.879c1.051 -.89 1.759 -1.516 2.121 -1.879"/><path d="M19 18v.01"/></svg>
                            <span>{{ $foodcourt->location }}</span>
                        </div>
                    </div>
                </div>
                @if($foodcourt->description)
                <div class="foodcourt-desc">{{ $foodcourt->description }}</div>
                @endif
                <div class="foodcourt-stats">
                    <div class="foodcourt-stat">
                        <span class="foodcourt-stat-value">{{ $foodcourt->merchants->count() }}</span>
                        <span class="foodcourt-stat-label">Restoran</span>
                    </div>
                    <div class="foodcourt-stat">
                        <span class="foodcourt-stat-value">{{ $foodcourt->merchants->sum(fn($m) => $m->menuItems->count()) }}</span>
                        <span class="foodcourt-stat-label">Menu</span>
                    </div>
                </div>
            </a>
            @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px; background: var(--color-bg-secondary); border-radius: var(--radius-xl); border: 1px solid var(--color-border-light);">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto 16px; color: var(--color-secondary);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/><path d="M5 21l0 -10.15"/><path d="M19 21l0 -10.15"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/></svg>
                <p style="font-size: 16px; color: var(--color-text-secondary);">Belum ada food court yang tersedia saat ini.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta" aria-labelledby="cta-title">
    <div class="container">
        <div class="cta-content">
            <h2 id="cta-title" class="cta-title">Siap Makan Tanpa Antri?</h2>
            <p class="cta-description">Bergabung dengan 10.000+ pengguna yang sudah menikmati kemudahan memesan makanan di food court favorit mereka.</p>
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg cta-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 21l18 0"/><path d="M6 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/><path d="M5 21l0 -10.15"/><path d="M19 21l0 -10.15"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/></svg>
                Login / Daftar Sekarang
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer" role="contentinfo">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="#" class="logo" aria-label="FoodCourt Beranda">
                    <svg class="logo-icon" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/><path d="M5 21l0 -10.15"/><path d="M19 21l0 -10.15"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/></svg>
                    <span class="logo-text">FoodCourt</span>
                </a>
                <p class="footer-tagline">Platform pemesanan makanan online untuk food court modern. Cepat, aman, dan tanpa antri.</p>
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="Instagram"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg></a>
                    <a href="#" class="social-link" aria-label="Twitter"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg></a>
                    <a href="#" class="social-link" aria-label="Facebook"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
                    <a href="#" class="social-link" aria-label="LinkedIn"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg></a>
                </div>
            </div>
            
            <nav class="footer-nav" aria-label="Navigasi footer">
                <div class="footer-nav-col">
                    <h4 class="footer-nav-title">Produk</h4>
                    <ul>
                        <li><a href="#features">Fitur</a></li>
                        <li><a href="#how-it-works">Cara Kerja</a></li>
                        <li><a href="#">Harga</a></li>
                        <li><a href="#">API Docs</a></li>
                        <li><a href="#">Integrasi</a></li>
                    </ul>
                </div>
                <div class="footer-nav-col">
                    <h4 class="footer-nav-title">Perusahaan</h4>
                    <ul>
                        <li><a href="#">Tentang Kami</a></li>
                        <li><a href="#">Karir</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Pers</a></li>
                        <li><a href="#">Kemitraan</a></li>
                    </ul>
                </div>
                <div class="footer-nav-col">
                    <h4 class="footer-nav-title">Dukungan</h4>
                    <ul>
                        <li><a href="#">Bantuan</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Kontak</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                        <li><a href="#">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                <div class="footer-nav-col">
                    <h4 class="footer-nav-title">Restoran</h4>
                    <ul>
                        <li><a href="{{ route('login') }}">Login Admin</a></li>
                        <li><a href="#">Daftar Restoran</a></li>
                        <li><a href="#">Panduan Mitra</a></li>
                        <li><a href="#">Komisi & Biaya</a></li>
                        <li><a href="#">Dashboard Mitra</a></li>
                    </ul>
                </div>
            </nav>
        </div>
        
        <div class="footer-bottom">
            <p class="copyright">&copy; 2025 FoodCourt. Semua hak cipta dilindungi.</p>
            <div class="footer-legal">
                <a href="#">Kebijakan Privasi</a>
                <a href="#">Syarat Layanan</a>
                <a href="#">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>

@push('scripts')
<script>
    // Discover Banner Carousel
    const foodcourts = @json($foodcourts);
    const discoverBanner = document.getElementById('discoverBanner');
    const dotsContainer = document.getElementById('discoverDots');
    let currentIndex = 0;

    if (foodcourts.length > 0) {
        // Create dots
        foodcourts.forEach((_, index) => {
            const dot = document.createElement('div');
            dot.className = 'discover-dot' + (index === 0 ? ' active' : '');
            dot.onclick = () => changeSlide(index);
            dotsContainer.appendChild(dot);
        });

        // Update background
        function updateBackground() {
            const foodcourt = foodcourts[currentIndex];
            if (foodcourt.banner_image) {
                discoverBanner.style.backgroundImage = `url(/storage/${foodcourt.banner_image})`;
            } else {
                // Default gradient if no banner image
                discoverBanner.style.background = 'linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-light) 100%)';
            }
        }

        function changeSlide(index) {
            currentIndex = index;
            updateBackground();
            
            // Update dots
            const dots = dotsContainer.querySelectorAll('.discover-dot');
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });
        }

        // Auto slide
        setInterval(() => {
            currentIndex = (currentIndex + 1) % foodcourts.length;
            changeSlide(currentIndex);
        }, 5000);

        updateBackground();
    }

    // Testimonial slider
    const testimonialDots = document.querySelectorAll('.slider-dots .dot');
    const testimonialCards = document.querySelectorAll('.testimonial-cards .testimonial-card');
    
    if (testimonialDots.length && testimonialCards.length) {
        let currentSlide = 0;
        const slideCount = testimonialCards.length;
        
        const showSlide = (index) => {
            currentSlide = (index + slideCount) % slideCount;
            testimonialCards.forEach((card, i) => {
                card.style.display = i === currentSlide ? 'block' : 'none';
            });
            testimonialDots.forEach((dot, i) => {
                dot.classList.toggle('active', i === currentSlide);
            });
        };
        
        testimonialDots.forEach((dot, i) => {
            dot.addEventListener('click', () => showSlide(i));
        });
        
        let slideInterval = setInterval(() => showSlide(currentSlide + 1), 5000);
        
        const slider = document.querySelector('.testimonials-slider');
        if (slider) {
            slider.addEventListener('mouseenter', () => clearInterval(slideInterval));
            slider.addEventListener('mouseleave', () => {
                slideInterval = setInterval(() => showSlide(currentSlide + 1), 5000);
            });
        }
        
        showSlide(0);
    }
</script>
@endpush
@endsection