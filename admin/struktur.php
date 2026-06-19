<?php
require_once '../includes/config.php';
$db = getDB();
$adminTitle = 'Struktur Organisasi';
$adminIcon  = 'sitemap';
$adminPage  = 'struktur';

// Hapus
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $row = $db->prepare("SELECT foto FROM struktur_organisasi WHERE id=?");
    $row->execute([$id]); $data = $row->fetch();
    if ($data && $data['foto']) deleteFile($data['foto'], 'struktur');
    $db->prepare("DELETE FROM struktur_organisasi WHERE id=?")->execute([$id]);
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Data perangkat berhasil dihapus.'];
    redirect(ADMIN_PATH.'struktur.php');
}

// Edit / Tambah
$editId = (int)($_GET['edit'] ?? 0);
$editData = ['nama'=>'','jabatan'=>'','nip'=>'','urutan'=>0,'foto'=>''];
if ($editId) {
    $stmt = $db->prepare("SELECT * FROM struktur_organisasi WHERE id=?");
    $stmt->execute([$editId]); $row = $stmt->fetch();
    if ($row) $editData = $row;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $nama     = trim($_POST['nama'] ?? '');
    $jabatan  = trim($_POST['jabatan'] ?? '');
    $nip      = trim($_POST['nip'] ?? '');
    $urutan   = (int)($_POST['urutan'] ?? 0);
    $pid      = (int)($_POST['id'] ?? 0);

    if (!$nama)    $errors[] = 'Nama wajib diisi.';
    if (!$jabatan) $errors[] = 'Jabatan wajib diisi.';

    $fotoFinal = $pid ? ($db->prepare("SELECT foto FROM struktur_organisasi WHERE id=?") ?: '') : '';
    if ($pid) {
        $tmp = $db->prepare("SELECT foto FROM struktur_organisasi WHERE id=?"); $tmp->execute([$pid]);
        $fotoFinal = ($tmp->fetch())['foto'] ?? '';
    }

    if (!empty($_FILES['foto']['name'])) {
        $up = uploadFile($_FILES['foto'], 'struktur', ['jpg','jpeg','png','gif','webp']);
        if ($up) { if ($fotoFinal) deleteFile($fotoFinal,'struktur'); $fotoFinal = $up; }
        else $errors[] = 'Gagal upload foto.';
    }

    if (empty($errors)) {
        if ($pid) {
            $db->prepare("UPDATE struktur_organisasi SET nama=?,jabatan=?,nip=?,urutan=?,foto=? WHERE id=?")->execute([$nama,$jabatan,$nip,$urutan,$fotoFinal,$pid]);
        } else {
            $db->prepare("INSERT INTO struktur_organisasi (nama,jabatan,nip,urutan,foto) VALUES (?,?,?,?,?)")->execute([$nama,$jabatan,$nip,$urutan,$fotoFinal]);
        }
        $_SESSION['flash'] = ['type'=>'success','msg'=>'Data perangkat berhasil disimpan.'];
        redirect(ADMIN_PATH.'struktur.php');
    }
}

$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$struktur = $db->query("SELECT * FROM struktur_organisasi ORDER BY urutan ASC, id ASC")->fetchAll();
require_once 'includes/admin-header.php';
?>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><i class="fas fa-check-circle"></i> <?= clean($flash['msg']) ?></div>
<?php endif; ?>
<?php if ($errors): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= implode('<br>', array_map('clean',$errors)) ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:340px 1fr;gap:24px;align-items:start">

    <!-- FORM -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><?= $editId ? 'Edit Perangkat' : 'Tambah Perangkat' ?></h3>
            <?php if ($editId): ?><a href="struktur.php" class="btn btn-outline btn-sm"><i class="fas fa-plus"></i> Tambah Baru</a><?php endif; ?>
        </div>
        <div class="admin-card-body">
            <form method="POST" enctype="multipart/form-data">
                <?= csrfField() ?>
                <input type="hidden" name="id" value="<?= $editId ?>">

                <!-- Preview foto -->
                <div style="text-align:center;margin-bottom:16px">
                    <?php if (!empty($editData['foto']) && file_exists(UPLOAD_PATH.'struktur/'.$editData['foto'])): ?>
                        <img id="previewFoto" src="<?= UPLOAD_URL ?>struktur/<?= clean($editData['foto']) ?>" alt="" style="width:90px;height:90px;object-fit:cover;border-radius:50%;border:3px solid var(--gray-200)">
                    <?php else: ?>
                        <div style="width:90px;height:90px;border-radius:50%;background:var(--gray-100);display:flex;align-items:center;justify-content:center;margin:0 auto;color:#94a3b8;font-size:2rem" id="photoPlaceholder">
                            <i class="fas fa-user"></i>
                        </div>
                        <img id="previewFoto" src="" style="display:none;width:90px;height:90px;object-fit:cover;border-radius:50%;border:3px solid var(--gray-200);margin:0 auto">
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="nama" class="form-control" value="<?= clean($editData['nama']) ?>" required placeholder="Nama perangkat desa">
                </div>
                <div class="form-group">
                    <label class="form-label">Jabatan *</label>
                    <input type="text" name="jabatan" class="form-control" value="<?= clean($editData['jabatan']) ?>" required placeholder="Kepala Desa, Sekretaris Desa, ...">
                </div>
                <div class="form-group">
                    <label class="form-label">NIP (Opsional)</label>
                    <input type="text" name="nip" class="form-control" value="<?= clean($editData['nip']) ?>" placeholder="Nomor Induk Pegawai">
                </div>
                <div class="form-group">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="urutan" class="form-control" value="<?= (int)$editData['urutan'] ?>" min="0" placeholder="1, 2, 3, ...">
                    <div class="form-hint">Angka lebih kecil tampil lebih awal.</div>
                </div>
                <div class="form-group">
                    <label class="form-label">Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*" data-preview="previewFoto">
                    <div class="form-hint">Format JPG/PNG. Maks 5MB.</div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%">
                    <i class="fas fa-save"></i> <?= $editId ? 'Perbarui Data' : 'Tambah Perangkat' ?>
                </button>
            </form>
        </div>
    </div>

    <!-- DAFTAR -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Daftar Perangkat Desa</h3>
            <span style="font-size:.82rem;color:#94a3b8"><?= count($struktur) ?> perangkat</span>
        </div>
        <div style="overflow-x:auto">
            <table class="admin-table">
                <thead>
                    <tr><th>#</th><th>Foto</th><th>Nama</th><th>Jabatan</th><th>NIP</th><th>Urutan</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                <?php if (empty($struktur)): ?>
                    <tr><td colspan="7" style="text-align:center;padding:40px;color:#94a3b8">Belum ada data perangkat. Tambahkan sekarang!</td></tr>
                <?php else: ?>
                    <?php foreach ($struktur as $i => $org): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td>
                            <?php if (!empty($org['foto']) && file_exists(UPLOAD_PATH.'struktur/'.$org['foto'])): ?>
                                <img src="<?= UPLOAD_URL ?>struktur/<?= clean($org['foto']) ?>" style="width:42px;height:42px;object-fit:cover;border-radius:50%;border:2px solid var(--gray-200)" alt="">
                            <?php else: ?>
                                <div style="width:42px;height:42px;background:var(--gray-100);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#94a3b8"><i class="fas fa-user" style="font-size:.85rem"></i></div>
                            <?php endif; ?>
                        </td>
                        <td style="font-weight:600"><?= clean($org['nama']) ?></td>
                        <td>
                            <span class="badge badge-info"><?= clean($org['jabatan']) ?></span>
                        </td>
                        <td style="font-size:.8rem;color:#94a3b8"><?= clean($org['nip'] ?: '-') ?></td>
                        <td style="text-align:center"><?= $org['urutan'] ?></td>
                        <td>
                            <div style="display:flex;gap:6px">
                                <a href="?edit=<?= $org['id'] ?>" class="btn btn-outline btn-xs"><i class="fas fa-edit"></i></a>
                                <a href="?delete=<?= $org['id'] ?>" class="btn btn-danger btn-xs" data-confirm="Hapus data perangkat ini?"><i class="fas fa-trash"></i></a>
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
