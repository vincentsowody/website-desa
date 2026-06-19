<?php
require_once 'includes/config.php';
$db = getDB();
$slug = $_GET['slug'] ?? '';
if (!$slug) { header('Location: berita.php'); exit; }

$stmt = $db->prepare("SELECT * FROM berita WHERE slug=? AND status='publish'");
$stmt->execute([$slug]);
$item = $stmt->fetch();
if (!$item) { header('Location: berita.php'); exit; }

// Update views
$db->prepare("UPDATE berita SET views = views + 1 WHERE id=?")->execute([$item['id']]);

$profil = getProfil();
$pageTitle = $item['judul'];
$activePage = 'berita';

// Berita terkait
$terkait = $db->prepare("SELECT * FROM berita WHERE status='publish' AND id!=? AND kategori=? ORDER BY created_at DESC LIMIT 3");
$terkait->execute([$item['id'], $item['kategori']]);
$related = $terkait->fetchAll();
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container">
        <h1 class="page-hero-title" style="font-size:1.4rem;max-width:700px"><?= clean($item['judul']) ?></h1>
        <div class="breadcrumb">
            <a href="index.php">Beranda</a> <i class="fas fa-chevron-right"></i>
            <a href="berita.php">Berita</a> <i class="fas fa-chevron-right"></i>
            <span><?= clean(substr($item['judul'],0,40)) ?>...</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="post-layout" style="display:grid;grid-template-columns:1fr 300px;gap:40px;align-items:start">
            <!-- KONTEN UTAMA -->
            <article>
                <div style="margin-bottom:20px;display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                    <span class="badge badge-<?= $item['kategori'] ?>"><?= ucfirst($item['kategori']) ?></span>
                    <span style="font-size:.82rem;color:var(--text-muted)"><i class="fas fa-calendar"></i> <?= formatTanggal($item['created_at']) ?></span>
                    <span style="font-size:.82rem;color:var(--text-muted)"><i class="fas fa-user"></i> <?= clean($item['penulis']) ?></span>
                    <span style="font-size:.82rem;color:var(--text-muted)"><i class="fas fa-eye"></i> <?= number_format($item['views']) ?> tayangan</span>
                </div>

                <?php if (!empty($item['gambar']) && file_exists(UPLOAD_PATH . 'berita/' . $item['gambar'])): ?>
                <div style="margin-bottom:28px;border-radius:var(--radius-lg);overflow:hidden">
                    <img src="<?= UPLOAD_URL ?>berita/<?= clean($item['gambar']) ?>" alt="<?= clean($item['judul']) ?>" style="width:100%;max-height:420px;object-fit:cover">
                </div>
                <?php endif; ?>

                <div class="post-content">
                    <?= $item['konten'] ?>
                </div>

                <div style="margin-top:32px;padding-top:24px;border-top:1px solid var(--gray-200);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
                    <a href="berita.php" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali ke Berita</a>
                    <div style="display:flex;gap:8px;align-items:center">
                        <span style="font-size:.78rem;color:var(--text-muted)">Bagikan:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(BASE_URL . 'berita-detail.php?slug=' . $item['slug']) ?>" target="_blank" class="btn btn-sm" style="background:#1877f2;color:white;padding:7px 12px" title="Bagikan ke Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com/intent/tweet?url=<?= urlencode(BASE_URL . 'berita-detail.php?slug=' . $item['slug']) ?>&text=<?= urlencode($item['judul']) ?>" target="_blank" class="btn btn-sm" style="background:#1da1f2;color:white;padding:7px 12px" title="Bagikan ke Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="https://wa.me/?text=<?= urlencode($item['judul'] . ' - ' . BASE_URL . 'berita-detail.php?slug=' . $item['slug']) ?>" target="_blank" class="btn btn-sm" style="background:#25d366;color:white;padding:7px 12px" title="Bagikan via WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        <button onclick="window.print()" class="btn btn-sm btn-outline" title="Cetak halaman ini"><i class="fas fa-print"></i></button>
                    </div>
                </div>
            </article>

            <!-- SIDEBAR -->
            <aside>
                <?php if (!empty($related)): ?>
                <div class="card" style="padding:20px;margin-bottom:20px">
                    <h4 style="font-size:.9rem;font-weight:700;color:var(--primary-dark);margin-bottom:16px;padding-bottom:10px;border-bottom:2px solid var(--gray-200)">Berita Terkait</h4>
                    <div style="display:flex;flex-direction:column;gap:14px">
                        <?php foreach ($related as $r): ?>
                        <div style="display:flex;gap:12px;align-items:flex-start">
                            <div style="width:60px;height:60px;border-radius:8px;overflow:hidden;flex-shrink:0;background:var(--gray-100)">
                                <?php if (!empty($r['gambar'])): ?>
                                    <img src="<?= UPLOAD_URL ?>berita/<?= clean($r['gambar']) ?>" alt="" style="width:100%;height:100%;object-fit:cover">
                                <?php else: ?>
                                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center"><i class="fas fa-newspaper" style="color:var(--gray-400)"></i></div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <a href="berita-detail.php?slug=<?= clean($r['slug']) ?>" style="font-size:.82rem;font-weight:600;color:var(--text);line-height:1.4;display:block;margin-bottom:4px"><?= clean($r['judul']) ?></a>
                                <span style="font-size:.75rem;color:var(--text-muted)"><?= formatTanggal($r['created_at']) ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="card" style="padding:20px">
                    <h4 style="font-size:.9rem;font-weight:700;color:var(--primary-dark);margin-bottom:14px">Kategori</h4>
                    <div style="display:flex;flex-direction:column;gap:8px">
                        <?php foreach (['berita','pengumuman','agenda','artikel'] as $k): ?>
                        <a href="berita.php?kategori=<?= $k ?>" style="display:flex;justify-content:space-between;align-items:center;padding:8px 12px;border-radius:8px;font-size:.84rem;color:var(--text-muted);background:var(--gray-50);transition:.2s" onmouseover="this.style.background='var(--gray-100)'" onmouseout="this.style.background='var(--gray-50)'"><?= ucfirst($k) ?> <i class="fas fa-arrow-right" style="font-size:.7rem"></i></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<button class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></button>
<?php require_once 'includes/footer.php'; ?>
