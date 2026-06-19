<?php
require_once 'includes/config.php';
$db = getDB();
$profil = getProfil();
$pageTitle = 'Struktur Organisasi';
$activePage = 'profil';
$struktur = $db->query("SELECT * FROM struktur_organisasi ORDER BY urutan ASC")->fetchAll();
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container">
        <h1 class="page-hero-title">Struktur Organisasi</h1>
        <div class="breadcrumb"><a href="index.php">Beranda</a> <i class="fas fa-chevron-right"></i> <a href="profil.php">Profil</a> <i class="fas fa-chevron-right"></i> <span>Struktur Organisasi</span></div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-badge"><i class="fas fa-sitemap"></i> Pemerintahan</div>
            <h2 class="section-title">Perangkat Desa <?= clean($profil['nama_desa'] ?? '') ?></h2>
            <p class="section-desc">Susunan perangkat pemerintah desa yang bertugas melayani masyarakat</p>
            <div class="divider"></div>
        </div>
        <?php if (empty($struktur)): ?>
        <div class="alert alert-info"><i class="fas fa-info-circle"></i> Data struktur organisasi belum tersedia.</div>
        <?php else: ?>
        <div class="org-grid">
            <?php foreach ($struktur as $org): ?>
            <div class="org-card">
                <div class="org-photo">
                    <?php if (!empty($org['foto']) && file_exists(UPLOAD_PATH . 'struktur/' . $org['foto'])): ?>
                        <img src="<?= UPLOAD_URL ?>struktur/<?= clean($org['foto']) ?>" alt="<?= clean($org['nama']) ?>">
                    <?php else: ?>
                        <div class="org-photo-placeholder"><i class="fas fa-user"></i></div>
                    <?php endif; ?>
                </div>
                <div class="org-info">
                    <div class="org-name"><?= clean($org['nama']) ?></div>
                    <span class="org-position"><?= clean($org['jabatan']) ?></span>
                    <?php if (!empty($org['nip'])): ?>
                    <div style="font-size:.75rem;color:var(--text-muted);margin-top:6px">NIP: <?= clean($org['nip']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<button class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></button>
<?php require_once 'includes/footer.php'; ?>
