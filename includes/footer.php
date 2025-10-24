<?php
$is_admin = strpos($_SERVER['REQUEST_URI'], '/admin/') !== false;
if ($is_admin) {
    // Tidak tampilkan footer di halaman admin
    echo '</body></html>';
    return;
}
?>

<style>
.footer {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    color: #cbd5e1;
    padding: 60px 0 40px;
    margin-top: 80px;
}

.footer a {
    color: #94a3b8;
    text-decoration: none;
    transition: color 0.25s;
}

.footer a:hover {
    color: #c7d2fe;
}

.footer-title {
    font-weight: 700;
    font-size: 1.25rem;
    margin-bottom: 24px;
    color: white;
    position: relative;
    padding-bottom: 8px;
}

.footer-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 40px;
    height: 2px;
    background: linear-gradient(90deg, #6366f1, #8b5cf6);
    border-radius: 1px;
}

.footer-links li {
    margin-bottom: 10px;
    list-style: none;
}

.footer-links a {
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    gap: 8px;
}

.social-icons {
    display: flex;
    gap: 14px;
    margin-top: 16px;
}

.social-icons a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: rgba(255,255,255,0.08);
    color: white;
    font-size: 1.1rem;
    transition: all 0.3s;
}

.social-icons a:hover {
    background: #6366f1;
    transform: translateY(-3px);
}

.contact-info p {
    margin: 8px 0;
    font-size: 0.95rem;
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.contact-info i {
    color: #6366f1;
    font-size: 1.1rem;
    margin-top: 4px;
}

.copyright {
    border-top: 1px solid rgba(255,255,255,0.1);
    padding-top: 24px;
    margin-top: 40px;
    text-align: center;
    font-size: 0.9rem;
    color: #94a3b8;
}

@media (max-width: 768px) {
    .footer .col-md-3 {
        margin-bottom: 30px;
        text-align: center;
    }
    .social-icons {
        justify-content: center;
    }
    .contact-info p {
        justify-content: center;
    }
}
</style>

<footer class="footer">
    <div class="container">
        <div class="row">
            <!-- Tentang -->
            <div class="col-12 col-md-4">
                <h5 class="footer-title">Pariwisata Tapsel</h5>
                <p class="text-muted">
                    Memperkenalkan keindahan alam, budaya, dan kuliner Kabupaten Tapanuli Selatan.
                </p>
                <div class="social-icons">
                    <a href="https://instagram.com/tapsel_wisata" target="_blank" aria-label="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="https://facebook.com/dinpar.tapsel" target="_blank" aria-label="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://youtube.com/@tapselwisata" target="_blank" aria-label="YouTube">
                        <i class="bi bi-youtube"></i>
                    </a>
                    <a href="https://twitter.com/tapsel_wisata" target="_blank" aria-label="Twitter">
                        <i class="bi bi-twitter-x"></i>
                    </a>
                </div>
            </div>

            <!-- Navigasi -->
            <div class="col-12 col-md-2">
                <h5 class="footer-title">Navigasi</h5>
                <ul class="footer-links list-unstyled">
                    <li><a href="index.php"><i class="bi bi-house-door"></i> Beranda</a></li>
                    <li><a href="wisata.php"><i class="bi bi-map"></i> Destinasi</a></li>
                    <li><a href="#"><i class="bi bi-images"></i> Galeri</a></li>
                    <li><a href="#"><i class="bi bi-envelope"></i> Kontak</a></li>
                </ul>
            </div>

            <!-- Kontak -->
            <div class="col-12 col-md-3">
                <h5 class="footer-title">Kontak</h5>
                <div class="contact-info">
                    <p>
                        <i class="bi bi-geo-alt"></i>
                        <span>Jl. Sisingamangaraja No. 123<br>Padangsidimpuan, Tapsel</span>
                    </p>
                    <p>
                        <i class="bi bi-telephone"></i>
                        <span>(0634) 123456</span>
                    </p>
                    <p>
                        <i class="bi bi-envelope"></i>
                        <span>pariwisata@tapselkab.go.id</span>
                    </p>
                </div>
            </div>

            <!-- Info Tambahan -->
            <div class="col-12 col-md-3">
                <h5 class="footer-title">Lainnya</h5>
                <ul class="footer-links list-unstyled">
                    <li><a href="#"><i class="bi bi-shield-check"></i> Protokol Wisata</a></li>
                    <li><a href="#"><i class="bi bi-question-circle"></i> FAQ</a></li>
                    <li><a href="#"><i class="bi bi-file-earmark-text"></i> Panduan</a></li>
                    <li><a href="admin/login.php"><i class="bi bi-person-gear"></i> Login Admin</a></li>
                </ul>
            </div>
        </div>

        <div class="copyright">
            &copy; <?= date('Y') ?> Dinas Pariwisata Kabupaten Tapanuli Selatan
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php if (isset($map_script)): ?>
<script><?= $map_script ?></script>
<?php endif; ?>

</body>
</html>