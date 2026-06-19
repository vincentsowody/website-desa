<?php
require_once '../includes/config.php';
$adminTitle = 'Dashboard';
$adminIcon = 'tachometer-alt';
$adminPage = 'dashboard';
require_once 'includes/admin-header.php';

$db = getDB();
$totalBerita   = $db->query("SELECT COUNT(*) FROM berita WHERE status='publish'")->fetchColumn();
$totalGaleri   = $db->query("SELECT COUNT(*) FROM galeri")->fetchColumn();
$totalDokumen  = $db->query("SELECT COUNT(*) FROM dokumen")->fetchColumn();
$totalPesan    = $db->query("SELECT COUNT(*) FROM pesan_kontak WHERE status='baru'")->fetchColumn();
$latestBerita  = $db->query("SELECT * FROM berita ORDER BY created_at DESC LIMIT 5")->fetchAll();
$latestPesan   = $db->query("SELECT * FROM pesan_kontak ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<div class="stat-cards">
    <div class="stat-card">
        <div class="stat-card-icon" style="background:rgba(26,74,122,.1)"><i class="fas fa-newspaper" style="color:var(--primary)"></i></div>
        <div><div class="stat-card-num"><?= $totalBerita ?></div><div class="stat-card-label">Berita Terpublish</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon" style="background:rgba(22,163,74,.1)"><i class="fas fa-images" style="color:var(--accent)"></i></div>
        <div><div class="stat-card-num"><?= $totalGaleri ?></div><div class="stat-card-label">Foto Galeri</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon" style="background:rgba(220,38,38,.1)"><i class="fas fa-file-pdf" style="color:#dc2626"></i></div>
        <div><div class="stat-card-num"><?= $totalDokumen ?></div><div class="stat-card-label">Dokumen Publik</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon" style="background:rgba(214,160,23,.1)"><i class="fas fa-envelope" style="color:var(--gold)"></i></div>
        <div><div class="stat-card-num"><?= $totalPesan ?></div><div class="stat-card-label">Pesan Baru</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1.5fr 1fr;gap:24px">
    <!-- BERITA TERBARU -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="fas fa-newspaper" style="color:var(--primary);margin-right:8px"></i> Berita Terbaru</h3>
            <a href="berita.php" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>
        <div style="overflow-x:auto">
            <table class="admin-table">
                <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($latestBerita as $b): ?>
                    <tr>
                        <td style="max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-weight:500"><?= clean($b['judul']) ?></td>
                        <td><span class="badge badge-info"><?= clean($b['kategori']) ?></span></td>
                        <td><span class="badge <?= $b['status']==='publish'?'badge-success':'badge-warning' ?>"><?= $b['status'] ?></span></td>
                        <td><?= date('d/m/Y', strtotime($b['created_at'])) ?></td>
                        <td><a href="berita-form.php?id=<?= $b['id'] ?>" class="btn btn-outline btn-xs"><i class="fas fa-edit"></i></a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- PESAN MASUK -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="fas fa-envelope" style="color:var(--gold);margin-right:8px"></i> Pesan Masuk</h3>
            <a href="pesan.php" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:0">
            <?php if (empty($latestPesan)): ?>
            <div style="padding:24px;text-align:center;color:#94a3b8;font-size:.85rem">Belum ada pesan</div>
            <?php else: ?>
            <?php foreach ($latestPesan as $p): ?>
            <div style="padding:14px 20px;border-bottom:1px solid var(--gray-200);display:flex;align-items:flex-start;gap:12px">
                <div style="width:36px;height:36px;background:var(--gray-100);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--gray-600);flex-shrink:0"><i class="fas fa-user" style="font-size:.8rem"></i></div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:.84rem;font-weight:600;color:var(--text)"><?= clean($p['nama']) ?></div>
                    <div style="font-size:.78rem;color:#94a3b8;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= clean($p['subjek'] ?: $p['pesan']) ?></div>
                </div>
                <span class="badge <?= $p['status']==='baru'?'badge-danger':'badge-success' ?>"><?= $p['status'] ?></span>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- QUICK ACTIONS -->
<div style="margin-top:24px">
    <h3 style="font-size:.85rem;font-weight:700;color:var(--gray-600);text-transform:uppercase;letter-spacing:1px;margin-bottom:14px">Aksi Cepat</h3>
    <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a href="berita-form.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Berita</a>
        <a href="galeri.php" class="btn btn-accent"><i class="fas fa-upload"></i> Upload Foto</a>
        <a href="dokumen.php" class="btn" style="background:#dc2626;color:white"><i class="fas fa-file-upload"></i> Upload Dokumen</a>
        <a href="profil.php" class="btn btn-outline"><i class="fas fa-edit"></i> Edit Profil Desa</a>
        <a href="pesan.php" class="btn btn-outline"><i class="fas fa-envelope"></i> Pesan Masuk <?= $totalPesan > 0 ? "($totalPesan)" : '' ?></a>
    </div>
</div>

<?php require_once 'includes/admin-footer.php'; ?>
