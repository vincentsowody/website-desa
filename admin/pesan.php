<?php
require_once '../includes/config.php';
$db = getDB();
$adminTitle = 'Pesan Masuk';
$adminIcon  = 'envelope';
$adminPage  = 'pesan';

// Hapus
if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM pesan_kontak WHERE id=?")->execute([(int)$_GET['delete']]);
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Pesan berhasil dihapus.'];
    redirect(ADMIN_PATH.'pesan.php');
}

// Tandai dibaca
if (isset($_GET['baca'])) {
    $db->prepare("UPDATE pesan_kontak SET status='dibaca' WHERE id=?")->execute([(int)$_GET['baca']]);
}

// Detail pesan
$detail = null;
if (isset($_GET['id'])) {
    $stmt = $db->prepare("SELECT * FROM pesan_kontak WHERE id=?");
    $stmt->execute([(int)$_GET['id']]);
    $detail = $stmt->fetch();
    if ($detail && $detail['status'] === 'baru') {
        $db->prepare("UPDATE pesan_kontak SET status='dibaca' WHERE id=?")->execute([$detail['id']]);
        $detail['status'] = 'dibaca';
    }
}

$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$page = max(1,(int)($_GET['page']??1)); $perPage=20; $offset=($page-1)*$perPage;
$total = $db->query("SELECT COUNT(*) FROM pesan_kontak")->fetchColumn();
$totalPages = ceil($total/$perPage);
$pesan = $db->query("SELECT * FROM pesan_kontak ORDER BY created_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();
require_once 'includes/admin-header.php';
?>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><i class="fas fa-check-circle"></i> <?= clean($flash['msg']) ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:<?= $detail ? '1fr 400px' : '1fr' ?>;gap:24px;align-items:start">

    <!-- DAFTAR PESAN -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Pesan dari Warga</h3>
            <span style="font-size:.82rem;color:#94a3b8"><?= $total ?> total pesan</span>
        </div>
        <div style="overflow-x:auto">
            <table class="admin-table">
                <thead><tr><th>Pengirim</th><th>Kontak</th><th>Subjek / Pesan</th><th>Status</th><th>Waktu</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php if (empty($pesan)): ?>
                    <tr><td colspan="6" style="text-align:center;padding:40px;color:#94a3b8"><i class="fas fa-inbox" style="font-size:2rem;display:block;margin-bottom:10px"></i>Belum ada pesan masuk</td></tr>
                <?php else: ?>
                    <?php foreach ($pesan as $p): ?>
                    <tr style="<?= $p['status']==='baru'?'background:rgba(26,74,122,.03);font-weight:600':'' ?>">
                        <td>
                            <div style="display:flex;align-items:center;gap:10px">
                                <div style="width:36px;height:36px;background:<?= $p['status']==='baru'?'var(--primary)':'var(--gray-200)' ?>;border-radius:8px;display:flex;align-items:center;justify-content:center;color:<?= $p['status']==='baru'?'white':'var(--gray-600)' ?>;font-size:.8rem;flex-shrink:0">
                                    <i class="fas fa-user"></i>
                                </div>
                                <span style="font-size:.88rem"><?= clean($p['nama']) ?></span>
                            </div>
                        </td>
                        <td style="font-size:.78rem;color:#94a3b8">
                            <?php if ($p['email']): ?><div><i class="fas fa-envelope" style="width:12px"></i> <?= clean($p['email']) ?></div><?php endif; ?>
                            <?php if ($p['telepon']): ?><div><i class="fas fa-phone" style="width:12px"></i> <?= clean($p['telepon']) ?></div><?php endif; ?>
                        </td>
                        <td style="max-width:250px">
                            <?php if ($p['subjek']): ?><div style="font-size:.85rem;font-weight:600"><?= clean($p['subjek']) ?></div><?php endif; ?>
                            <div style="font-size:.78rem;color:#94a3b8;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= clean(substr($p['pesan'],0,70)) ?></div>
                        </td>
                        <td>
                            <span class="badge <?= $p['status']==='baru'?'badge-danger':($p['status']==='dibaca'?'badge-info':'badge-success') ?>">
                                <?= ucfirst($p['status']) ?>
                            </span>
                        </td>
                        <td style="font-size:.78rem;color:#94a3b8;white-space:nowrap"><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
                        <td>
                            <div style="display:flex;gap:6px">
                                <a href="?id=<?= $p['id'] ?>" class="btn btn-outline btn-xs" title="Lihat Detail"><i class="fas fa-eye"></i></a>
                                <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger btn-xs" data-confirm="Hapus pesan ini?" title="Hapus"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if ($totalPages > 1): ?>
        <div style="padding:14px 20px;border-top:1px solid var(--gray-200)">
            <div class="pagination">
                <?php for ($i=1;$i<=$totalPages;$i++): ?>
                    <a href="?page=<?= $i ?><?= $detail?'&id='.$detail['id']:'' ?>" class="page-btn <?= $i==$page?'active':'' ?>"><?= $i ?></a>
                <?php endfor; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- DETAIL PESAN -->
    <?php if ($detail): ?>
    <div class="admin-card" style="position:sticky;top:80px">
        <div class="admin-card-header">
            <h3>Detail Pesan</h3>
            <a href="pesan.php" class="btn btn-outline btn-sm"><i class="fas fa-times"></i></a>
        </div>
        <div class="admin-card-body">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:20px;border-bottom:1px solid var(--gray-200)">
                <div style="width:48px;height:48px;background:var(--primary);border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;font-size:1.2rem"><i class="fas fa-user"></i></div>
                <div>
                    <div style="font-weight:700;font-size:.95rem"><?= clean($detail['nama']) ?></div>
                    <div style="font-size:.8rem;color:#94a3b8"><?= formatTanggal($detail['created_at']) ?></div>
                </div>
            </div>

            <?php if ($detail['email'] || $detail['telepon']): ?>
            <div style="background:var(--gray-50);border-radius:8px;padding:14px;margin-bottom:16px;font-size:.84rem;display:flex;flex-direction:column;gap:8px">
                <?php if ($detail['email']): ?><div><i class="fas fa-envelope" style="color:var(--primary);width:16px"></i> <?= clean($detail['email']) ?></div><?php endif; ?>
                <?php if ($detail['telepon']): ?><div><i class="fas fa-phone" style="color:var(--accent);width:16px"></i> <?= clean($detail['telepon']) ?></div><?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ($detail['subjek']): ?>
            <div style="margin-bottom:12px">
                <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:4px">Subjek</div>
                <div style="font-weight:700;color:var(--primary-dark)"><?= clean($detail['subjek']) ?></div>
            </div>
            <?php endif; ?>

            <div>
                <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:8px">Pesan</div>
                <div style="background:var(--gray-50);border-radius:8px;padding:16px;font-size:.88rem;line-height:1.7;color:var(--text);white-space:pre-wrap"><?= clean($detail['pesan']) ?></div>
            </div>

            <div style="margin-top:20px;display:flex;gap:10px;flex-wrap:wrap">
                <?php if ($detail['email']): ?>
                <a href="mailto:<?= clean($detail['email']) ?>" class="btn btn-primary btn-sm"><i class="fas fa-reply"></i> Balas via Email</a>
                <?php endif; ?>
                <?php if ($detail['telepon']): ?>
                <a href="tel:<?= clean($detail['telepon']) ?>" class="btn btn-accent btn-sm"><i class="fas fa-phone"></i> Hubungi</a>
                <?php endif; ?>
                <a href="?delete=<?= $detail['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Hapus pesan ini?"><i class="fas fa-trash"></i> Hapus</a>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>

<?php require_once 'includes/admin-footer.php'; ?>
