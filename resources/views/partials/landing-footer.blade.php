<!-- Footer -->
<footer class="footer" id="kontak" role="contentinfo">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="#" class="logo footer-logo" aria-label="FlavorLand - Beranda">
                    <span class="footer-logo-flavor">flavor</span><span class="footer-logo-land">Land</span>
                </a>
                <p class="footer-tagline">Platform pemesanan makanan online untuk food court modern. Cepat, aman, dan tanpa antri.</p>
            </div>
                <div class="footer-nav-col">
                    <h4 class="footer-nav-title">Bantuan</h4>
                    <ul>
                        <li><a href="{{ route('customer.about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('customer.faq') }}">FAQ</a></li>
                        <li><a href="{{ route('customer.contact') }}">Kontak</a></li>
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
