<?php
require_once 'includes/config.php';
$db = getDB();
$profil = getProfil();
$pageTitle = 'Berita & Informasi';
$activePage = 'berita';

$kategori     = $_GET['kategori'] ?? 'semua';
$allowedKat   = ['semua', 'berita', 'pengumuman', 'agenda', 'artikel'];
if (!in_array($kategori, $allowedKat, true)) $kategori = 'semua';

$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;
$offset  = ($page - 1) * $perPage;

$whereSQL  = "WHERE status='publish'";
$whereArgs = [];
if ($kategori !== 'semua') {
    $whereSQL .= " AND kategori=?";
    $whereArgs[] = $kategori;
}

$stmtTotal = $db->prepare("SELECT COUNT(*) FROM berita $whereSQL");
$stmtTotal->execute($whereArgs);
$total = $stmtTotal->fetchColumn();

$totalPages = ceil($total / $perPage);
$stmtBerita = $db->prepare("SELECT * FROM berita $whereSQL ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
$stmtBerita->execute($whereArgs);
$berita = $stmtBerita->fetchAll();
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container">
        <h1 class="page-hero-title">Berita & Informasi</h1>
        <div class="breadcrumb">
            <a href="index.php">Beranda</a> <i class="fas fa-chevron-right"></i> <span>Berita</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <!-- FILTER KATEGORI -->
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:36px">
            <?php foreach (['semua'=>'Semua','berita'=>'Berita','pengumuman'=>'Pengumuman','agenda'=>'Agenda','artikel'=>'Artikel'] as $k=>$v): ?>
            <a href="?kategori=<?= $k ?>" class="btn btn-sm <?= $kategori==$k ? 'btn-primary' : 'btn-outline' ?>"><?= $v ?></a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($berita)): ?>
        <div class="alert alert-info"><i class="fas fa-info-circle"></i> Belum ada berita yang tersedia.</div>
        <?php else: ?>
        <div class="news-grid">
            <?php foreach ($berita as $item): ?>
            <article class="card">
                <div class="card-img">
                    <?php if (!empty($item['gambar']) && file_exists(UPLOAD_PATH . 'berita/' . $item['gambar'])): ?>
                        <img src="<?= UPLOAD_URL ?>berita/<?= clean($item['gambar']) ?>" alt="<?= clean($item['judul']) ?>" loading="lazy">
                    <?php else: ?>
                        <div style="background:linear-gradient(135deg,var(--primary),var(--primary-light));height:100%;display:flex;align-items:center;justify-content:center;min-height:180px"><i class="fas fa-newspaper" style="font-size:2.5rem;color:rgba(255,255,255,.3)"></i></div>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="card-meta">
                        <span class="badge badge-<?= $item['kategori'] ?>"><?= ucfirst($item['kategori']) ?></span>
                        <span class="date"><i class="fas fa-calendar"></i> <?= formatTanggal($item['created_at']) ?></span>
                    </div>
                    <h3 class="card-title"><a href="berita-detail.php?slug=<?= clean($item['slug']) ?>"><?= clean($item['judul']) ?></a></h3>
                    <p class="card-excerpt"><?= truncate($item['konten'], 110) ?></p>
                </div>
                <div class="card-footer">
                    <a href="berita-detail.php?slug=<?= clean($item['slug']) ?>" class="read-more">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    <span class="card-views"><i class="fas fa-eye"></i> <?= number_format($item['views']) ?></span>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <!-- PAGINATION -->
        <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?kategori=<?= $kategori ?>&page=<?= $page-1 ?>" class="page-btn"><i class="fas fa-chevron-left"></i></a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?kategori=<?= $kategori ?>&page=<?= $i ?>" class="page-btn <?= $i==$page?'active':'' ?>"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="?kategori=<?= $kategori ?>&page=<?= $page+1 ?>" class="page-btn"><i class="fas fa-chevron-right"></i></a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<button class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></button>
<?php require_once 'includes/footer.php'; ?>
