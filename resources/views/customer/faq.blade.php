@extends('layouts.app')

@section('title', 'FAQ - FlavorLand')

@php
    $questions = [
        [
            'q' => 'Apa itu FlavorLand?',
            'a' => 'FlavorLand adalah platform pemesanan makanan online untuk food court. Kamu bisa melihat menu dari beberapa merchant di satu food court, memesan dari meja, lalu mengambil pesanan tanpa mengantri di kasir.',
        ],
        [
            'q' => 'Apakah saya perlu membuat akun untuk memesan?',
            'a' => 'Tidak. Saat checkout kamu cukup mengisi nama, nomor meja, dan nomor telepon. Nomor pesanan dibuat otomatis setelah checkout selesai.',
        ],
        [
            'q' => 'Siapa yang bisa saya hubungi jika ada kendala pesanan?',
            'a' => 'Hubungi tim FlavorLand lewat halaman Kontak. Sertakan nomor pesananmu agar pengecekan bisa dilakukan lebih cepat.',
        ],
        [
            'q' => 'Bagaimana cara memesan di FlavorLand?',
            'a' => 'Pilih food court dari beranda, lalu pilih merchant yang ingin dipesan. Tambahkan menu ke keranjang, isi nama, nomor meja, dan nomor telepon, kemudian selesaikan checkout.',
        ],
        [
            'q' => 'Bisakah saya memesan dari beberapa merchant sekaligus?',
            'a' => 'Bisa, selama merchant berada di food court yang sama. Keranjang disimpan per food court, jadi semua menu dari food court itu masuk ke satu pesanan.',
        ],
        [
            'q' => 'Bagaimana cara memantau status pesanan?',
            'a' => 'Setelah checkout, kamu diarahkan ke halaman pelacakan pesanan. Simpan nomor pesanan supaya halaman tersebut bisa dibuka lagi kapan saja.',
        ],
        [
            'q' => 'Apakah pesanan bisa diubah setelah checkout?',
            'a' => 'Tidak. Pesanan langsung diteruskan ke merchant, jadi periksa kembali keranjang sebelum menyelesaikan checkout.',
        ],
        [
            'q' => 'Bagaimana pembayaran dilakukan?',
            'a' => 'Pembayaran dilakukan satu kali saat checkout. Pada versi demo ini pembayaran disimulasikan berhasil, sehingga pesanan langsung masuk ke merchant.',
        ],
        [
            'q' => 'Apakah harga yang tampil sudah final?',
            'a' => 'Total di checkout dihitung dari harga menu dikali jumlah porsi. Pastikan jumlah porsi sudah benar sebelum menyelesaikan pesanan.',
        ],
        [
            'q' => 'Apakah saya menerima bukti pembayaran?',
            'a' => 'Konfirmasi tampil di halaman pelacakan pesanan setelah checkout, lengkap dengan nomor pesanan dan rincian menu.',
        ],
        [
            'q' => 'Di mana pesanan saya diambil?',
            'a' => 'Pesanan diambil di masing-masing merchant di dalam food court yang dipilih. Jika memesan dari beberapa merchant, ambil setiap item di merchant pembuatnya dan tunjukkan nomor pesanan.',
        ],
        [
            'q' => 'Berapa lama pesanan saya disiapkan?',
            'a' => 'Waktu penyiapan berbeda di tiap merchant. Pantau status pesanan di halaman pelacakan untuk melihat apakah pesanan masih diproses atau sudah siap.',
        ],
        [
            'q' => 'Apakah saya bisa memesan untuk dibawa pulang?',
            'a' => 'Bisa. Pesanan diambil langsung di merchant, jadi kamu bebas membawanya pulang atau memakannya di area food court.',
        ],
        [
            'q' => 'Data apa saja yang saya isi saat checkout?',
            'a' => 'Nama, nomor meja, dan nomor telepon. Data ini dipakai merchant untuk mencocokkan pesanan dengan meja dan menghubungimu jika ada kendala.',
        ],
        [
            'q' => 'Apakah nomor telepon saya disimpan?',
            'a' => 'Nomor telepon tercatat pada pesanan agar merchant bisa menghubungi kamu bila ada kendala dengan pesanan.',
        ],
        [
            'q' => 'Bagaimana cara membuka pesanan lama?',
            'a' => 'Buka halaman pelacakan pesanan dengan nomor pesanan yang kamu simpan. Tanpa nomor pesanan, pesanan tidak dapat dicari.',
        ],
    ];
@endphp

@push('styles')
<style>
    :root {
        --faq-bg: var(--color-bg-secondary);
        --faq-ink: var(--color-text-primary);
        --faq-muted: var(--color-text-secondary);
        --faq-accent: var(--color-primary);
        --faq-line: var(--color-border);
    }

    body {
        background: var(--faq-bg);
        padding-top: 64px;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .faq-page {
        flex: 1;
        width: 100%;
        max-width: 1280px;
        margin: 0 auto;
        padding: 56px 24px 96px;
    }

    .faq-eyebrow {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--faq-accent);
        margin-bottom: 24px;
    }

    .faq-eyebrow::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--faq-accent);
    }

    .faq-title {
        font-weight: 700;
        font-size: 42px;
        line-height: 1.15;
        letter-spacing: -0.02em;
        color: var(--faq-ink);
        max-width: 900px;
        margin-bottom: 20px;
    }

    .faq-title em {
        color: var(--faq-accent);
    }


    .faq-list {
        max-width: 960px;
        border-top: 1px solid var(--faq-line);
    }

    .faq-item {
        border-bottom: 1px solid var(--faq-line);
    }

    .faq-question {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 24px;
        width: 100%;
        padding: 24px 0;
        text-align: left;
        cursor: pointer;
    }

    .faq-question__text {
        font-size: 16px;
        font-weight: 600;
        line-height: 1.5;
        color: var(--faq-ink);
        transition: color var(--transition-fast);
    }

    .faq-question:hover .faq-question__text {
        color: var(--faq-accent);
    }

    .faq-question:focus-visible {
        outline: 2px solid var(--faq-accent);
        outline-offset: 4px;
    }

    .faq-toggle {
        position: relative;
        flex-shrink: 0;
        width: 20px;
        height: 20px;
        margin-top: 2px;
        transition: transform var(--transition-base);
    }

    .faq-toggle::before,
    .faq-toggle::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        background: var(--faq-accent);
    }

    .faq-toggle::before {
        width: 16px;
        height: 1.5px;
        transform: translate(-50%, -50%);
    }

    .faq-toggle::after {
        width: 1.5px;
        height: 16px;
        transform: translate(-50%, -50%);
    }

    .faq-item.is-open .faq-toggle {
        transform: rotate(45deg);
    }

    .faq-answer {
        display: grid;
        grid-template-rows: 0fr;
        transition: grid-template-rows var(--transition-base);
    }

    .faq-item.is-open .faq-answer {
        grid-template-rows: 1fr;
    }

    .faq-answer__inner {
        overflow: hidden;
        visibility: hidden;
        transition: visibility var(--transition-base);
    }

    .faq-item.is-open .faq-answer__inner {
        visibility: visible;
    }

    .faq-answer p {
        max-width: 68ch;
        padding-bottom: 26px;
        font-size: 15px;
        line-height: 1.75;
        color: var(--faq-muted);
    }

    .footer {
        background: var(--color-bg-primary);
    }

    @media (max-width: 768px) {
        body {
            padding-top: 56px;
        }

        .faq-page {
            padding: 40px 16px 64px;
        }

        .faq-subtitle {
            margin-bottom: 40px;
        }

        .faq-question {
            gap: 16px;
            padding: 20px 0;
        }

        .faq-question__text {
            font-size: 15px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .faq-toggle,
        .faq-answer,
        .faq-answer__inner {
            transition: none;
        }
    }
</style>
@endpush

@section('content')
@include('partials.landing-navbar', ['solid' => true])

<div class="page-content">
<main class="faq-page">
    <h1 class="faq-title">Ada yang bisa <em>kami bantu?</em></h1>

    <div class="faq-list">
        @foreach ($questions as $index => $item)
            <div class="faq-item">
                <button
                    type="button"
                    class="faq-question"
                    aria-expanded="false"
                    aria-controls="faq-answer-{{ $index }}"
                >
                    <span class="faq-question__text">{{ $item['q'] }}</span>
                    <span class="faq-toggle" aria-hidden="true"></span>
                </button>
                <div class="faq-answer" id="faq-answer-{{ $index }}">
                    <div class="faq-answer__inner">
                        <p>{{ $item['a'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</main>
</div>

@include('partials.landing-footer')
@include('partials.footer-reveal')

@push('scripts')
<script>
    (function () {
        'use strict';

        document.querySelectorAll('.faq-question').forEach(function (button) {
            button.addEventListener('click', function () {
                const item = button.closest('.faq-item');
                const wasOpen = item.classList.contains('is-open');

                item.parentElement.querySelectorAll('.faq-item.is-open').forEach(function (openItem) {
                    openItem.classList.remove('is-open');
                    openItem.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
                });

                if (! wasOpen) {
                    item.classList.add('is-open');
                    button.setAttribute('aria-expanded', 'true');
                }
            });
        });
    })();
</script>
@endpush
@endsection
