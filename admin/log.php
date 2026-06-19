<?php
require_once '../includes/config.php';
requireAdmin();

$adminTitle = 'Log Aktivitas';
$adminIcon  = 'shield-alt';
$adminPage  = 'log';

$db = getDB();

// ── Handle POST (hapus log) — HARUS sebelum output HTML ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'clear_log') {
    verifyCsrf();
    $db->query("DELETE FROM admin_log");
    adminLog('CLEAR_LOG', 'Semua log dihapus');
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Semua log berhasil dihapus.'];
    redirect(ADMIN_PATH . 'log.php');
}

// Hapus log lama (> 30 hari) secara otomatis
$db->query("DELETE FROM admin_log WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)");

$page       = max(1, (int)($_GET['page'] ?? 1));
$perPage    = 30;
$offset     = ($page - 1) * $perPage;
$total      = $db->query("SELECT COUNT(*) FROM admin_log")->fetchColumn();
$totalPages = (int)ceil($total / $perPage);
$logs       = $db->query("SELECT * FROM admin_log ORDER BY created_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();

$actionIcons = [
    'LOGIN'            => ['icon'=>'sign-in-alt',   'color'=>'#16a34a'],
    'LOGOUT'           => ['icon'=>'sign-out-alt',  'color'=>'#64748b'],
    'TAMBAH_BERITA'    => ['icon'=>'plus-circle',   'color'=>'#2563a8'],
    'EDIT_BERITA'      => ['icon'=>'edit',           'color'=>'#d97706'],
    'HAPUS_BERITA'     => ['icon'=>'trash',          'color'=>'#dc2626'],
    'UPLOAD_FOTO'      => ['icon'=>'image',          'color'=>'#7c3aed'],
    'HAPUS_FOTO'       => ['icon'=>'times-circle',  'color'=>'#dc2626'],
    'UPLOAD_DOKUMEN'   => ['icon'=>'file-upload',   'color'=>'#0891b2'],
    'HAPUS_DOKUMEN'    => ['icon'=>'times-circle',  'color'=>'#dc2626'],
    'EDIT_PROFIL'      => ['icon'=>'building',       'color'=>'#059669'],
    'GANTI_PASSWORD'   => ['icon'=>'key',            'color'=>'#dc2626'],
    'CLEAR_LOG'        => ['icon'=>'trash-alt',      'color'=>'#dc2626'],
];

$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);

require_once 'includes/admin-header.php';
?>

<div class="admin-breadcrumb">
    <a href="dashboard.php">Dashboard</a>
    <i class="fas fa-chevron-right"></i>
    <span>Log Aktivitas</span>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h3><i class="fas fa-shield-alt" style="color:var(--primary);margin-right:8px"></i>
            Audit Trail Admin
            <span style="font-size:.8rem;font-weight:400;color:#94a3b8">(<?= number_format($total) ?> entri, 30 hari terakhir)</span>
        </h3>
        <div style="display:flex;gap:8px">
            <form method="POST" onsubmit="return confirm('Hapus semua log? Tindakan ini tidak bisa dibatalkan.')">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="clear_log">
                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus Semua Log</button>
            </form>
        </div>
    </div>
    <?php if ($flash): ?>
    <div style="padding:12px 20px">
        <div class="alert alert-<?= $flash['type'] ?>"><i class="fas fa-check-circle"></i> <?= clean($flash['msg']) ?></div>
    </div>
    <?php endif; ?>
    <div style="overflow-x:auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Admin</th>
                    <th>Aksi</th>
                    <th>Detail</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($logs)): ?>
                <tr><td colspan="5" style="text-align:center;padding:48px;color:#94a3b8">
                    <i class="fas fa-shield-alt" style="font-size:2.5rem;display:block;margin-bottom:12px;opacity:.3"></i>
                    Belum ada log aktivitas.
                </td></tr>
            <?php else: ?>
                <?php foreach ($logs as $log):
                    $ai = $actionIcons[$log['action']] ?? ['icon'=>'circle','color'=>'#94a3b8'];
                ?>
                <tr>
                    <td style="white-space:nowrap;font-size:.78rem;color:#94a3b8">
                        <div><?= date('d/m/Y', strtotime($log['created_at'])) ?></div>
                        <div><?= date('H:i:s', strtotime($log['created_at'])) ?></div>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div style="width:28px;height:28px;background:rgba(26,74,122,.1);border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                <i class="fas fa-user" style="font-size:.7rem;color:var(--primary)"></i>
                            </div>
                            <span style="font-size:.84rem;font-weight:600"><?= clean($log['admin_name'] ?? '-') ?></span>
                        </div>
                    </td>
                    <td>
                        <div style="display:inline-flex;align-items:center;gap:6px;background:<?= $ai['color'] ?>1a;color:<?= $ai['color'] ?>;padding:4px 10px;border-radius:50px;font-size:.75rem;font-weight:700">
                            <i class="fas fa-<?= $ai['icon'] ?>" style="font-size:.7rem"></i>
                            <?= clean($log['action']) ?>
                        </div>
                    </td>
                    <td style="font-size:.82rem;color:#64748b;max-width:280px">
                        <?= clean($log['detail'] ?? '-') ?>
                    </td>
                    <td>
                        <code style="font-size:.75rem;background:var(--gray-100);padding:2px 7px;border-radius:4px">
                            <?= clean($log['ip_address'] ?? '-') ?>
                        </code>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($totalPages > 1): ?>
    <div style="padding:14px 20px;border-top:1px solid var(--gray-200);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
        <span style="font-size:.8rem;color:#94a3b8">Halaman <?= $page ?> dari <?= $totalPages ?></span>
        <div class="pagination" style="margin:0">
            <?php if ($page > 1): ?><a href="?page=<?= $page-1 ?>" class="page-btn"><i class="fas fa-chevron-left"></i></a><?php endif; ?>
            <?php for ($i = max(1,$page-2); $i <= min($totalPages,$page+2); $i++): ?>
                <a href="?page=<?= $i ?>" class="page-btn <?= $i===$page?'active':'' ?>"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?><a href="?page=<?= $page+1 ?>" class="page-btn"><i class="fas fa-chevron-right"></i></a><?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/admin-footer.php'; ?>
