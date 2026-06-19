<?php
require_once 'includes/config.php';
$db = getDB();
$profil = getProfil();
$pageTitle = 'Beranda';
$activePage = 'beranda';

// Ambil berita terbaru
$berita = $db->query("SELECT * FROM berita WHERE status='publish' ORDER BY created_at DESC LIMIT 3")->fetchAll();
// Ambil pengumuman
$pengumuman = $db->query("SELECT * FROM berita WHERE status='publish' AND kategori='pengumuman' ORDER BY created_at DESC LIMIT 4")->fetchAll();
// Ambil galeri terbaru
$galeri = $db->query("SELECT * FROM galeri ORDER BY created_at DESC LIMIT 8")->fetchAll();
// Statistik
$totalBerita = $db->query("SELECT COUNT(*) FROM berita WHERE status='publish'")->fetchColumn();
$totalDokumen = $db->query("SELECT COUNT(*) FROM dokumen")->fetchColumn();
?>
<?php require_once 'includes/header.php'; ?>

<!-- HERO -->
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-content">
            <div class="hero-badge"><i class="fas fa-star"></i> Portal Resmi Pemerintah Desa</div>
            <h1 class="hero-title">
                Selamat Datang di<br>
                <span>Desa <?= clean($profil['nama_desa'] ?? 'Maju Sejahtera') ?></span>
            </h1>
            <p class="hero-desc">
                <?= truncate($profil['visi'] ?? 'Terwujudnya desa yang mandiri, maju, dan berdaya saing berbasis kearifan lokal.', 160) ?>
            </p>
            <div class="hero-actions">
                <a href="profil.php" class="btn btn-hero-primary"><i class="fas fa-info-circle"></i> Profil Desa</a>
                <a href="berita.php" class="btn btn-hero-outline"><i class="fas fa-newspaper"></i> Berita Terkini</a>
            </div>
        </div>
        <div class="hero-cards">
            <a href="berita.php" class="hero-card">
                <div class="hero-card-icon"><i class="fas fa-newspaper"></i></div>
                <div class="hero-card-text">
                    <strong>Berita & Pengumuman</strong>
                    <span>Informasi terkini dari desa</span>
                </div>
            </a>
            <a href="dokumen.php" class="hero-card">
                <div class="hero-card-icon"><i class="fas fa-file-pdf"></i></div>
                <div class="hero-card-text">
                    <strong>Download Dokumen</strong>
                    <span>APBDes, RPJMDes, dan lainnya</span>
                </div>
            </a>
            <a href="kontak.php" class="hero-card">
                <div class="hero-card-icon"><i class="fas fa-headset"></i></div>
                <div class="hero-card-text">
                    <strong>Layanan Warga</strong>
                    <span>Sampaikan aspirasi Anda</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- STATISTIK -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-box">
                <i class="fas fa-users"></i>
                <span class="num"><?= clean($profil['jumlah_penduduk'] ?? '0') ?></span>
                <span class="label">Jumlah Penduduk</span>
            </div>
            <div class="stat-box">
                <i class="fas fa-home"></i>
                <span class="num"><?= clean($profil['jumlah_kk'] ?? '0') ?></span>
                <span class="label">Kepala Keluarga</span>
            </div>
            <div class="stat-box">
                <i class="fas fa-newspaper"></i>
                <span class="num"><?= $totalBerita ?></span>
                <span class="label">Berita & Artikel</span>
            </div>
            <div class="stat-box">
                <i class="fas fa-file-download"></i>
                <span class="num"><?= $totalDokumen ?></span>
                <span class="label">Dokumen Publik</span>
            </div>
        </div>
    </div>
</section>

<!-- BERITA TERBARU -->
<?php if (!empty($berita)): ?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-badge"><i class="fas fa-newspaper"></i> Informasi</div>
            <h2 class="section-title">Berita Terkini</h2>
            <p class="section-desc">Informasi terbaru seputar kegiatan dan pembangunan Desa <?= clean($profil['nama_desa'] ?? '') ?></p>
            <div class="divider"></div>
        </div>
        <div class="news-grid">
            <?php foreach ($berita as $item): ?>
            <article class="card">
                <div class="card-img">
                    <?php if (!empty($item['gambar']) && file_exists(UPLOAD_PATH . 'berita/' . $item['gambar'])): ?>
                        <img src="<?= UPLOAD_URL ?>berita/<?= clean($item['gambar']) ?>" alt="<?= clean($item['judul']) ?>" loading="lazy">
                    <?php else: ?>
                        <div style="background:linear-gradient(135deg,var(--primary),var(--primary-light));height:100%;display:flex;align-items:center;justify-content:center;"><i class="fas fa-newspaper" style="font-size:2.5rem;color:rgba(255,255,255,.3)"></i></div>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="card-meta">
                        <span class="badge badge-<?= $item['kategori'] ?>"><?= ucfirst($item['kategori']) ?></span>
                        <span class="date"><i class="fas fa-calendar"></i> <?= formatTanggal($item['created_at']) ?></span>
                    </div>
                    <h3 class="card-title"><a href="berita-detail.php?slug=<?= clean($item['slug']) ?>"><?= clean($item['judul']) ?></a></h3>
                    <p class="card-excerpt"><?= truncate($item['konten'], 120) ?></p>
                </div>
                <div class="card-footer">
                    <a href="berita-detail.php?slug=<?= clean($item['slug']) ?>" class="read-more">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    <span class="card-views"><i class="fas fa-eye"></i> <?= number_format($item['views']) ?></span>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:36px">
            <a href="berita.php" class="btn btn-outline"><i class="fas fa-th-list"></i> Lihat Semua Berita</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- PENGUMUMAN -->
<?php if (!empty($pengumuman)): ?>
<section class="section pengumuman-section">
    <div class="container">
        <div class="section-header">
            <div class="section-badge"><i class="fas fa-bullhorn"></i> Pengumuman</div>
            <h2 class="section-title">Pengumuman Desa</h2>
            <div class="divider"></div>
        </div>
        <div class="pengumuman-list">
            <?php foreach ($pengumuman as $item): ?>
            <div class="pengumuman-item">
                <div class="pengumuman-date">
                    <span class="day"><?= date('d', strtotime($item['created_at'])) ?></span>
                    <span class="month"><?= date('M', strtotime($item['created_at'])) ?></span>
                </div>
                <div>
                    <div class="pengumuman-title"><a href="berita-detail.php?slug=<?= clean($item['slug']) ?>"><?= clean($item['judul']) ?></a></div>
                    <div class="pengumuman-excerpt"><?= truncate($item['konten'], 130) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- GALERI -->
<?php if (!empty($galeri)): ?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-badge"><i class="fas fa-images"></i> Galeri</div>
            <h2 class="section-title">Galeri Foto Desa</h2>
            <p class="section-desc">Dokumentasi kegiatan dan keindahan Desa <?= clean($profil['nama_desa'] ?? '') ?></p>
            <div class="divider"></div>
        </div>
        <div class="galeri-grid">
            <?php foreach ($galeri as $item): ?>
            <div class="galeri-item galeri-lightbox" data-src="<?= UPLOAD_URL ?>galeri/<?= clean($item['foto']) ?>" data-caption="<?= clean($item['judul']) ?>">
                <img src="<?= UPLOAD_URL ?>galeri/<?= clean($item['foto']) ?>" alt="<?= clean($item['judul']) ?>" loading="lazy">
                <div class="galeri-overlay"><span><?= clean($item['judul']) ?></span></div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:36px">
            <a href="galeri.php" class="btn btn-outline"><i class="fas fa-images"></i> Lihat Semua Galeri</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- VISI MISI SINGKAT -->
<section class="section" style="background:linear-gradient(135deg,var(--primary-dark),var(--primary))">
    <div class="container" style="text-align:center">
        <div class="section-badge" style="background:rgba(255,255,255,.15);color:white"><i class="fas fa-bullseye"></i> Visi Desa</div>
        <h2 style="font-family:'Merriweather',serif;font-size:clamp(1.4rem,2.5vw,2rem);color:white;margin:16px auto 28px;max-width:700px;line-height:1.4"><?= clean($profil['visi'] ?? '') ?></h2>
        <a href="profil.php#visi-misi" class="btn" style="background:white;color:var(--primary);font-weight:700"><i class="fas fa-info-circle"></i> Selengkapnya</a>
    </div>
</section>

<!-- LIGHTBOX -->
<div class="lightbox-overlay" id="lightboxOverlay">
    <button class="lightbox-close" id="lightboxClose"><i class="fas fa-times"></i></button>
    <button class="lightbox-nav lightbox-prev" id="lightboxPrev"><i class="fas fa-chevron-left"></i></button>
    <img class="lightbox-img" id="lightboxImg" src="" alt="">
    <button class="lightbox-nav lightbox-next" id="lightboxNext"><i class="fas fa-chevron-right"></i></button>
    <div class="lightbox-caption" id="lightboxCaption"></div>
</div>

<button class="back-to-top" id="backToTop" title="Ke Atas"><i class="fas fa-arrow-up"></i></button>

<?php require_once 'includes/footer.php'; ?>
