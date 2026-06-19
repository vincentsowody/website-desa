<?php
require_once 'includes/config.php';
$db = getDB();
$profil = getProfil();
$pageTitle = 'Galeri Foto';
$activePage = 'galeri';

$kategori = $db->query("SELECT DISTINCT kategori FROM galeri ORDER BY kategori")->fetchAll(PDO::FETCH_COLUMN);
$galeri = $db->query("SELECT * FROM galeri ORDER BY urutan ASC, created_at DESC")->fetchAll();
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container">
        <h1 class="page-hero-title">Galeri Foto</h1>
        <div class="breadcrumb"><a href="index.php">Beranda</a> <i class="fas fa-chevron-right"></i> <span>Galeri</span></div>
    </div>
</div>

<section class="section">
    <div class="container">
        <?php if (!empty($kategori)): ?>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:32px;justify-content:center">
            <button class="btn btn-sm btn-primary galeri-filter-btn" data-cat="all">Semua</button>
            <?php foreach ($kategori as $k): ?>
            <button class="btn btn-sm btn-outline galeri-filter-btn" data-cat="<?= clean($k) ?>"><?= clean($k) ?></button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (empty($galeri)): ?>
        <div class="alert alert-info"><i class="fas fa-info-circle"></i> Belum ada foto yang tersedia.</div>
        <?php else: ?>
        <div class="galeri-grid">
            <?php foreach ($galeri as $item): ?>
            <div class="galeri-item galeri-lightbox galeri-filter-item" data-cat="<?= clean($item['kategori']) ?>"
                 data-src="<?= UPLOAD_URL ?>galeri/<?= clean($item['foto']) ?>"
                 data-caption="<?= clean($item['judul']) ?>">
                <img src="<?= UPLOAD_URL ?>galeri/<?= clean($item['foto']) ?>" alt="<?= clean($item['judul']) ?>" loading="lazy">
                <div class="galeri-overlay"><span><?= clean($item['judul']) ?></span></div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<div class="lightbox-overlay" id="lightboxOverlay">
    <button class="lightbox-close" id="lightboxClose"><i class="fas fa-times"></i></button>
    <button class="lightbox-nav lightbox-prev" id="lightboxPrev"><i class="fas fa-chevron-left"></i></button>
    <img class="lightbox-img" id="lightboxImg" src="" alt="">
    <button class="lightbox-nav lightbox-next" id="lightboxNext"><i class="fas fa-chevron-right"></i></button>
    <div class="lightbox-caption" id="lightboxCaption"></div>
</div>
<button class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></button>
<?php require_once 'includes/footer.php'; ?>
