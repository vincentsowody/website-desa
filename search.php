<?php
require_once 'includes/config.php';
$db = getDB();
$profil = getProfil();

$q = trim($_GET['q'] ?? '');
$pageTitle = $q ? "Hasil Pencarian: $q" : 'Pencarian';
$activePage = '';

$results = [];
$totalResults = 0;

if ($q && strlen($q) >= 2) {
    $keyword = '%' . $q . '%';

    // Cari di berita
    $stmt = $db->prepare("
        SELECT id, judul, slug, konten, kategori, gambar, created_at, 'berita' AS tipe
        FROM berita
        WHERE status = 'publish'
          AND (judul LIKE ? OR konten LIKE ?)
        ORDER BY created_at DESC
        LIMIT 20
    ");
    $stmt->execute([$keyword, $keyword]);
    $results = $stmt->fetchAll();
    $totalResults = count($results);

    // Cari di dokumen
    $stmt2 = $db->prepare("
        SELECT id, nama AS judul, '' AS slug, deskripsi AS konten, kategori, '' AS gambar, created_at, 'dokumen' AS tipe
        FROM dokumen
        WHERE nama LIKE ? OR deskripsi LIKE ?
        ORDER BY created_at DESC
        LIMIT 10
    ");
    $stmt2->execute([$keyword, $keyword]);
    $dokResults = $stmt2->fetchAll();
    $results = array_merge($results, $dokResults);
    $totalResults = count($results);
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container">
        <h1 class="page-hero-title">Pencarian</h1>
        <div class="breadcrumb">
            <a href="index.php">Beranda</a>
            <i class="fas fa-chevron-right"></i>
            <span>Pencarian<?= $q ? ': "' . clean($q) . '"' : '' ?></span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">

        <!-- FORM PENCARIAN -->
        <div style="max-width:600px;margin:0 auto 48px">
            <form method="GET" action="search.php">
                <div style="display:flex;gap:0;box-shadow:var(--shadow);border-radius:var(--radius);overflow:hidden;border:1.5px solid var(--gray-200)">
                    <input type="text" name="q" value="<?= clean($q) ?>"
                           placeholder="Cari berita, dokumen, informasi desa..."
                           style="flex:1;padding:14px 18px;border:none;font-family:'Plus Jakarta Sans',sans-serif;font-size:.95rem;outline:none">
                    <button type="submit"
                            style="padding:14px 24px;background:var(--primary);color:white;border:none;cursor:pointer;font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;transition:.2s;white-space:nowrap">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </form>
        </div>

        <?php if ($q): ?>
        <!-- HASIL PENCARIAN -->
        <div style="margin-bottom:24px">
            <?php if ($totalResults > 0): ?>
                <p style="color:var(--text-muted);font-size:.9rem">
                    Ditemukan <strong style="color:var(--primary-dark)"><?= $totalResults ?> hasil</strong>
                    untuk kata kunci <strong>"<?= clean($q) ?>"</strong>
                </p>
            <?php else: ?>
                <div style="text-align:center;padding:60px 20px;color:#94a3b8">
                    <i class="fas fa-search" style="font-size:3rem;margin-bottom:16px;display:block;opacity:.4"></i>
                    <h3 style="font-size:1.2rem;margin-bottom:8px;color:var(--gray-600)">Tidak ada hasil ditemukan</h3>
                    <p style="font-size:.9rem">Coba kata kunci lain atau periksa ejaan Anda.</p>
                    <div style="margin-top:24px;display:flex;justify-content:center;gap:12px;flex-wrap:wrap">
                        <a href="berita.php" class="btn btn-outline btn-sm"><i class="fas fa-newspaper"></i> Lihat Semua Berita</a>
                        <a href="dokumen.php" class="btn btn-outline btn-sm"><i class="fas fa-file"></i> Lihat Dokumen</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($results)): ?>
        <div style="display:flex;flex-direction:column;gap:16px">
            <?php foreach ($results as $item): ?>
            <?php
                $url = $item['tipe'] === 'berita'
                    ? 'berita-detail.php?slug=' . clean($item['slug'])
                    : 'dokumen.php';
                $icon = $item['tipe'] === 'berita' ? 'fa-newspaper' : 'fa-file-pdf';
                $color = $item['tipe'] === 'berita' ? 'var(--primary)' : '#dc2626';
                // Highlight keyword
                $judulHighlight = preg_replace('/(' . preg_quote($q, '/') . ')/i', '<mark style="background:#fef08a;padding:0 2px;border-radius:2px">$1</mark>', clean($item['judul']));
                $kontenExcerpt  = truncate(strip_tags($item['konten']), 180);
                $kontenHighlight= preg_replace('/(' . preg_quote($q, '/') . ')/i', '<mark style="background:#fef08a;padding:0 2px;border-radius:2px">$1</mark>', clean($kontenExcerpt));
            ?>
            <div style="background:white;border:1px solid var(--gray-200);border-radius:var(--radius);padding:20px 24px;display:flex;gap:16px;align-items:flex-start;transition:.2s"
                 onmouseover="this.style.boxShadow='var(--shadow)';this.style.borderColor='var(--primary)'"
                 onmouseout="this.style.boxShadow='none';this.style.borderColor='var(--gray-200)'">
                <!-- Icon -->
                <div style="width:44px;height:44px;background:<?= $color ?>1a;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="fas <?= $icon ?>" style="color:<?= $color ?>"></i>
                </div>
                <!-- Konten -->
                <div style="flex:1;min-width:0">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;flex-wrap:wrap">
                        <span style="font-size:.72rem;background:<?= $color ?>1a;color:<?= $color ?>;padding:2px 10px;border-radius:50px;font-weight:700;text-transform:uppercase">
                            <?= ucfirst($item['tipe']) ?>
                        </span>
                        <?php if (!empty($item['kategori'])): ?>
                        <span style="font-size:.72rem;color:#94a3b8"><?= clean($item['kategori']) ?></span>
                        <?php endif; ?>
                        <span style="font-size:.72rem;color:#94a3b8;margin-left:auto"><?= formatTanggal($item['created_at']) ?></span>
                    </div>
                    <h3 style="font-size:.95rem;font-weight:700;color:var(--primary-dark);margin-bottom:6px;line-height:1.4">
                        <a href="<?= $url ?>" style="color:inherit"><?= $judulHighlight ?></a>
                    </h3>
                    <?php if ($kontenExcerpt): ?>
                    <p style="font-size:.84rem;color:var(--text-muted);line-height:1.6"><?= $kontenHighlight ?></p>
                    <?php endif; ?>
                </div>
                <!-- Thumbnail -->
                <?php if (!empty($item['gambar']) && file_exists(UPLOAD_PATH . 'berita/' . $item['gambar'])): ?>
                <div style="width:80px;height:60px;border-radius:8px;overflow:hidden;flex-shrink:0">
                    <img src="<?= UPLOAD_URL ?>berita/<?= clean($item['gambar']) ?>" alt="" style="width:100%;height:100%;object-fit:cover">
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php elseif (isset($_GET['q']) && strlen($q) < 2): ?>
        <div class="alert alert-info" style="max-width:600px;margin:0 auto">
            <i class="fas fa-info-circle"></i> Kata kunci terlalu pendek. Masukkan minimal 2 karakter.
        </div>
        <?php else: ?>
        <!-- BELUM ADA PENCARIAN: tampilkan suggest -->
        <div style="text-align:center;padding:20px 0 40px">
            <p style="color:var(--text-muted);margin-bottom:28px">Coba cari berita, pengumuman, atau dokumen desa.</p>
            <div style="display:flex;justify-content:center;gap:10px;flex-wrap:wrap">
                <?php
                $suggestions = ['Berita', 'Pengumuman', 'APBDes', 'Dana Desa', 'Pembangunan', 'Agenda'];
                foreach ($suggestions as $s):
                ?>
                <a href="?q=<?= urlencode($s) ?>" class="btn btn-outline btn-sm"><?= $s ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</section>

<button class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></button>
<?php require_once 'includes/footer.php'; ?>
