<?php
require_once '../includes/config.php';
requireAdmin(); // BUG 1 FIX: pastikan cek login sebelum admin-header

$adminTitle = 'Kelola Berita';
$adminIcon  = 'newspaper';
$adminPage  = 'berita';

$db = getDB();

// BUG 2 & 9 FIX: Hapus via POST + token agar tidak bisa dihapus via link external
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    verifyCsrf();
    $id  = (int)($_POST['delete_id'] ?? 0);
    if ($id > 0) {
        $row = $db->prepare("SELECT gambar FROM berita WHERE id=?");
        $row->execute([$id]);
        $data = $row->fetch();
        if ($data) {
            if ($data['gambar']) deleteFile($data['gambar'], 'berita');
            $db->prepare("DELETE FROM berita WHERE id=?")->execute([$id]);
            $_SESSION['flash'] = ['type'=>'success','msg'=>'Berita berhasil dihapus.'];
        }
    }
    redirect(ADMIN_PATH . 'berita.php');
}

require_once 'includes/admin-header.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$page       = max(1, (int)($_GET['page'] ?? 1));
$perPage    = 15;
$offset     = ($page - 1) * $perPage;
$total      = $db->query("SELECT COUNT(*) FROM berita")->fetchColumn();
$totalPages = (int)ceil($total / $perPage);
$berita     = $db->query("SELECT * FROM berita ORDER BY created_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();

// CSRF token untuk form hapus
$token = csrfToken();
?>

<?php if ($flash): ?>
<div class="alert alert-<?= clean($flash['type']) ?>">
    <i class="fas fa-check-circle"></i> <?= clean($flash['msg']) ?>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header">
        <h3>Daftar Berita &amp; Artikel
            <span style="font-size:.8rem;font-weight:400;color:#94a3b8">(<?= $total ?> total)</span>
        </h3>
        <a href="berita-form.php" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Berita
        </a>
    </div>
    <div style="overflow-x:auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:40px">#</th>
                    <th style="width:60px">Foto</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Views</th>
                    <th>Tanggal</th>
                    <th style="width:130px">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($berita)): ?>
                <tr>
                    <td colspan="8" style="text-align:center;padding:48px;color:#94a3b8">
                        <i class="fas fa-newspaper" style="font-size:2.5rem;display:block;margin-bottom:12px;opacity:.4"></i>
                        Belum ada berita.
                        <a href="berita-form.php" style="color:var(--primary);font-weight:600">Tambah sekarang →</a>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($berita as $i => $b): ?>
                <tr>
                    <td style="color:#94a3b8;font-size:.82rem"><?= $offset + $i + 1 ?></td>
                    <td>
                        <?php if (!empty($b['gambar']) && file_exists(UPLOAD_PATH . 'berita/' . $b['gambar'])): ?>
                            <img src="<?= UPLOAD_URL ?>berita/<?= clean($b['gambar']) ?>" class="thumb" alt="">
                        <?php else: ?>
                            <div class="thumb-placeholder"><i class="fas fa-image"></i></div>
                        <?php endif; ?>
                    </td>
                    <td style="max-width:260px">
                        <div style="font-weight:600;color:var(--text);overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                            <?= clean($b['judul']) ?>
                        </div>
                        <div style="font-size:.75rem;color:#94a3b8">
                            <i class="fas fa-user" style="font-size:.65rem"></i> <?= clean($b['penulis']) ?>
                        </div>
                    </td>
                    <td>
                        <?php
                        $katColors = ['berita'=>'badge-info','pengumuman'=>'badge-warning','agenda'=>'badge-success','artikel'=>'badge-info'];
                        $katClass  = $katColors[$b['kategori']] ?? 'badge-info';
                        ?>
                        <span class="badge <?= $katClass ?>"><?= ucfirst(clean($b['kategori'])) ?></span>
                    </td>
                    <td>
                        <span class="badge <?= $b['status'] === 'publish' ? 'badge-success' : 'badge-warning' ?>">
                            <?= $b['status'] === 'publish' ? '● Publish' : '○ Draft' ?>
                        </span>
                    </td>
                    <td>
                        <span style="font-size:.82rem;color:#94a3b8">
                            <i class="fas fa-eye" style="font-size:.7rem"></i> <?= number_format($b['views']) ?>
                        </span>
                    </td>
                    <td style="font-size:.78rem;color:#94a3b8;white-space:nowrap">
                        <?= date('d/m/Y', strtotime($b['created_at'])) ?>
                        <br><span style="font-size:.7rem"><?= date('H:i', strtotime($b['created_at'])) ?></span>
                    </td>
                    <td>
                        <div style="display:flex;gap:5px;align-items:center">
                            <!-- Edit -->
                            <a href="berita-form.php?id=<?= $b['id'] ?>"
                               class="btn btn-outline btn-xs" title="Edit Berita">
                                <i class="fas fa-edit"></i>
                            </a>
                            <!-- Preview di website -->
                            <a href="<?= BASE_URL ?>berita-detail.php?slug=<?= clean($b['slug']) ?>"
                               class="btn btn-xs" style="background:var(--gray-100);color:var(--gray-600)"
                               target="_blank" title="Lihat di Website">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                            <!-- BUG 2 FIX: Hapus via POST form, bukan link GET -->
                            <form method="POST" style="display:inline"
                                  onsubmit="return confirm('Yakin ingin menghapus berita \'<?= clean(addslashes($b['judul'])) ?>\'?')">
                                <input type="hidden" name="csrf_token" value="<?= $token ?>">
                                <input type="hidden" name="action"    value="delete">
                                <input type="hidden" name="delete_id" value="<?= $b['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-xs" title="Hapus Berita">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div style="padding:14px 20px;border-top:1px solid var(--gray-200);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
        <span style="font-size:.8rem;color:#94a3b8">
            Menampilkan <?= $offset + 1 ?>–<?= min($offset + $perPage, $total) ?> dari <?= $total ?> berita
        </span>
        <div class="pagination" style="margin:0">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>" class="page-btn"><i class="fas fa-chevron-left"></i></a>
            <?php endif; ?>
            <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                <a href="?page=<?= $i ?>" class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>" class="page-btn"><i class="fas fa-chevron-right"></i></a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/admin-footer.php'; ?>
