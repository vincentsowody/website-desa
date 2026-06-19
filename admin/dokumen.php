<?php
require_once '../includes/config.php';
$db = getDB();
$adminTitle = 'Kelola Dokumen';
$adminIcon  = 'file-pdf';
$adminPage  = 'dokumen';

// Hapus dokumen
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $row = $db->prepare("SELECT file FROM dokumen WHERE id=?");
    $row->execute([$id]); $data = $row->fetch();
    if ($data) { deleteFile($data['file'], 'dokumen'); $db->prepare("DELETE FROM dokumen WHERE id=?")->execute([$id]); }
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Dokumen berhasil dihapus.'];
    redirect(ADMIN_PATH.'dokumen.php');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $nama      = trim($_POST['nama'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $kategori  = trim($_POST['kategori'] ?? 'Umum');
    if (!$nama)              $errors[] = 'Nama dokumen wajib diisi.';
    if (empty($_FILES['file']['name'])) $errors[] = 'File dokumen wajib dipilih.';

    if (empty($errors)) {
        $up = uploadFile($_FILES['file'], 'dokumen', ['pdf','doc','docx','xls','xlsx','ppt','pptx']);
        if ($up) {
            $ukuran = round($_FILES['file']['size'] / 1024, 0) >= 1024
                ? round($_FILES['file']['size'] / 1048576, 1) . ' MB'
                : round($_FILES['file']['size'] / 1024, 0) . ' KB';
            $db->prepare("INSERT INTO dokumen (nama,deskripsi,file,kategori,ukuran) VALUES (?,?,?,?,?)")->execute([$nama,$deskripsi,$up,$kategori,$ukuran]);
            $_SESSION['flash'] = ['type'=>'success','msg'=>'Dokumen berhasil diupload.'];
            redirect(ADMIN_PATH.'dokumen.php');
        } else { $errors[] = 'Gagal upload. Format: PDF/DOC/XLS/PPT, maks 5MB.'; }
    }
}

$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$dokumen = $db->query("SELECT * FROM dokumen ORDER BY created_at DESC")->fetchAll();
require_once 'includes/admin-header.php';
?>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><i class="fas fa-check-circle"></i> <?= clean($flash['msg']) ?></div>
<?php endif; ?>
<?php if ($errors): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= implode('<br>', array_map('clean', $errors)) ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:340px 1fr;gap:24px;align-items:start">

    <!-- FORM UPLOAD -->
    <div class="admin-card">
        <div class="admin-card-header"><h3><i class="fas fa-upload" style="color:#dc2626;margin-right:8px"></i>Upload Dokumen</h3></div>
        <div class="admin-card-body">
            <form method="POST" enctype="multipart/form-data">
                <?= csrfField() ?>
                <div class="form-group">
                    <label class="form-label">Nama Dokumen *</label>
                    <input type="text" name="nama" class="form-control" placeholder="Contoh: APBDes 2024" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-control">
                        <option>Keuangan</option>
                        <option>Perencanaan</option>
                        <option>Regulasi</option>
                        <option>Laporan</option>
                        <option>Umum</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi singkat dokumen..."></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">File Dokumen *</label>
                    <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" required>
                    <div class="form-hint">Format: PDF, DOC, XLS, PPT. Maks 5MB.</div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;background:#dc2626"><i class="fas fa-upload"></i> Upload Dokumen</button>
            </form>
        </div>
    </div>

    <!-- DAFTAR DOKUMEN -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Daftar Dokumen Publik</h3>
            <span style="font-size:.82rem;color:#94a3b8"><?= count($dokumen) ?> dokumen</span>
        </div>
        <div style="overflow-x:auto">
            <table class="admin-table">
                <thead>
                    <tr><th>Nama Dokumen</th><th>Kategori</th><th>Ukuran</th><th>Unduhan</th><th>Tgl Upload</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                <?php if (empty($dokumen)): ?>
                    <tr><td colspan="6" style="text-align:center;padding:40px;color:#94a3b8">Belum ada dokumen. Upload sekarang!</td></tr>
                <?php else: ?>
                    <?php foreach ($dokumen as $doc): ?>
                    <?php
                        $ext = strtolower(pathinfo($doc['file'], PATHINFO_EXTENSION));
                        $icons = ['pdf'=>'fa-file-pdf','doc'=>'fa-file-word','docx'=>'fa-file-word','xls'=>'fa-file-excel','xlsx'=>'fa-file-excel','ppt'=>'fa-file-powerpoint','pptx'=>'fa-file-powerpoint'];
                        $colors = ['pdf'=>'#dc2626','doc'=>'#2563a8','docx'=>'#2563a8','xls'=>'#16a34a','xlsx'=>'#16a34a','ppt'=>'#ea580c','pptx'=>'#ea580c'];
                        $icon  = $icons[$ext] ?? 'fa-file';
                        $color = $colors[$ext] ?? '#475569';
                    ?>
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px">
                                <div style="width:36px;height:36px;background:<?= $color ?>1a;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <i class="fas <?= $icon ?>" style="color:<?= $color ?>"></i>
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:.85rem"><?= clean($doc['nama']) ?></div>
                                    <?php if ($doc['deskripsi']): ?>
                                    <div style="font-size:.75rem;color:#94a3b8"><?= truncate($doc['deskripsi'], 60) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge badge-info"><?= clean($doc['kategori']) ?></span></td>
                        <td style="font-size:.82rem;color:#94a3b8"><?= clean($doc['ukuran'] ?? '-') ?></td>
                        <td><i class="fas fa-download" style="color:#94a3b8;font-size:.75rem"></i> <?= $doc['downloads'] ?></td>
                        <td style="font-size:.78rem;color:#94a3b8"><?= date('d/m/Y', strtotime($doc['created_at'])) ?></td>
                        <td>
                            <div style="display:flex;gap:6px">
                                <a href="<?= BASE_URL ?>dokumen.php?download=<?= $doc['id'] ?>" class="btn btn-xs" style="background:var(--gray-100);color:var(--gray-600)" title="Download"><i class="fas fa-download"></i></a>
                                <a href="?delete=<?= $doc['id'] ?>" class="btn btn-danger btn-xs" data-confirm="Hapus dokumen ini?" title="Hapus"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/admin-footer.php'; ?>
