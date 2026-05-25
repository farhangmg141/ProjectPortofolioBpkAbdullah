<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="brand-name">H. Abdullah M.Pd.</div>
                <p class="brand-desc">Mewujudkan pendidikan berkarakter, inklusif, dan berdaya saing.</p>
            </div>
            
            <div class="footer-links">
                <div class="link-title">Navigasi</div>
                <ul class="link-list">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('tentang') }}">Tentang</a></li>
                    <li><a href="{{ route('berita') }}">Berita</a></li>
                    <li><a href="{{ route('galeri') }}">Galeri</a></li>
                    <li><a href="{{ route('kontak') }}">Kontak</a></li>
                </ul>
            </div>

            <div class="footer-social">
                <div class="link-title">Ikuti Kami</div>
                <div class="social-list">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="copy">&copy; {{ date('Y') }} H. Abdullah M.Pd. Semua hak dilindungi.</div>
        </div>
    </div>

    <style>
        .site-footer{background:#0F1115;color:#D1D5DB;margin-top:40px}
        .footer-container{max-width:1180px;margin:0 auto;padding:28px 22px}
        .footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr;gap:22px;align-items:start}
        .brand-name{font-weight:800;color:#fff;font-size:1.25rem}
        .brand-desc{margin:.35rem 0 0;color:#9CA3AF;line-height:1.6}
        .link-title{font-weight:700;color:#fff;margin-bottom:.6rem}
        .link-list{list-style:none;padding:0;margin:0;display:grid;gap:.45rem}
        .link-list a{color:#D1D5DB;text-decoration:none}
        .link-list a:hover{color:#F58220}
        .social-list{display:flex;gap:12px}
        .social-list a{color:#D1D5DB;font-size:1.1rem}
        .social-list a:hover{color:#F58220}
        .footer-bottom{border-top:1px solid rgba(255,255,255,.08);margin-top:18px;padding-top:14px;display:flex;justify-content:space-between;align-items:center;gap:12px}
        .copy{font-size:.95rem;color:#9CA3AF}
        @media (max-width: 768px){.footer-grid{grid-template-columns:1fr;}.footer-bottom{flex-direction:column;align-items:flex-start}}
    </style>
</footer>
