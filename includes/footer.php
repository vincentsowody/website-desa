<?php // includes/footer.php
$profil = getProfil();
?>
<footer class="footer">
    <div class="footer-top">
        <div class="container footer-grid">
            <div class="footer-col footer-brand-col">
                <div class="footer-brand">
                    <div class="footer-brand-icon"><i class="fas fa-landmark"></i></div>
                    <div>
                        <h3>Desa <?= clean($profil['nama_desa'] ?? 'Maju Sejahtera') ?></h3>
                        <p><?= clean($profil['kecamatan'] ?? '') ?>, <?= clean($profil['kabupaten'] ?? '') ?></p>
                    </div>
                </div>
                <p class="footer-desc"><?= truncate($profil['visi'] ?? 'Portal resmi pemerintah desa.', 120) ?></p>
                <div class="footer-social">
                    <a href="<?= getSetting('facebook_url') ?: '#' ?>"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?= getSetting('instagram_url') ?: '#' ?>"><i class="fab fa-instagram"></i></a>
                    <a href="<?= getSetting('youtube_url') ?: '#' ?>"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h4>Menu Cepat</h4>
                <ul class="footer-links">
                    <li><a href="<?= BASE_URL ?>"><i class="fas fa-chevron-right"></i> Beranda</a></li>
                    <li><a href="<?= BASE_URL ?>profil.php"><i class="fas fa-chevron-right"></i> Profil Desa</a></li>
                    <li><a href="<?= BASE_URL ?>berita.php"><i class="fas fa-chevron-right"></i> Berita & Pengumuman</a></li>
                    <li><a href="<?= BASE_URL ?>galeri.php"><i class="fas fa-chevron-right"></i> Galeri Foto</a></li>
                    <li><a href="<?= BASE_URL ?>dokumen.php"><i class="fas fa-chevron-right"></i> Download Dokumen</a></li>
                    <li><a href="<?= BASE_URL ?>kontak.php"><i class="fas fa-chevron-right"></i> Kontak Kami</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Kontak Desa</h4>
                <ul class="footer-contact">
                    <li><i class="fas fa-map-marker-alt"></i> <span><?= clean($profil['alamat'] ?? 'Alamat Desa') ?></span></li>
                    <li><i class="fas fa-phone"></i> <span><?= clean($profil['telepon'] ?? '-') ?></span></li>
                    <li><i class="fas fa-envelope"></i> <span><?= clean($profil['email'] ?? '-') ?></span></li>
                    <li><i class="fas fa-clock"></i> <span>Senin – Jumat: 08.00 – 15.00 WIB</span></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Statistik Desa</h4>
                <div class="footer-stats">
                    <div class="stat-item">
                        <span class="stat-num"><?= clean($profil['jumlah_penduduk'] ?? '0') ?></span>
                        <span class="stat-label">Jumlah Penduduk</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-num"><?= clean($profil['jumlah_kk'] ?? '0') ?></span>
                        <span class="stat-label">Kepala Keluarga</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-num"><?= clean($profil['luas_wilayah'] ?? '0') ?></span>
                        <span class="stat-label">Luas Wilayah</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <p>&copy; <?= date('Y') ?> Pemerintah Desa <?= clean($profil['nama_desa'] ?? 'Maju Sejahtera') ?>. Hak cipta dilindungi.</p>
            <p>Dibuat dengan <i class="fas fa-heart" style="color:#e74c3c"></i> untuk kemajuan desa</p>
        </div>
    </div>
</footer>

<script src="<?= BASE_URL ?>assets/js/main.js"></script>
<?= $extraJS ?? '' ?>
</body>
</html>
