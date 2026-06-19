<?php
require_once '../includes/config.php';
$db = getDB();
$adminTitle = 'Edit Profil Desa';
$adminIcon  = 'building';
$adminPage  = 'profil';

$profil = getProfil();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $fields = ['nama_desa','kecamatan','kabupaten','provinsi','kode_pos','alamat','telepon','email','website','visi','misi','sejarah','luas_wilayah','jumlah_penduduk','jumlah_kk'];
    $values = [];
    foreach ($fields as $f) $values[$f] = trim($_POST[$f] ?? '');

    if (!$values['nama_desa']) $errors[] = 'Nama desa wajib diisi.';

    // Upload logo
    if (!empty($_FILES['logo']['name'])) {
        $up = uploadFile($_FILES['logo'], 'profil', ['jpg','jpeg','png','gif','webp']);
        if ($up) {
            if (!empty($profil['logo'])) deleteFile($profil['logo'], 'profil');
            $values['logo'] = $up;
        } else { $errors[] = 'Gagal upload logo. Format JPG/PNG, maks 5MB.'; }
    } else {
        $values['logo'] = $profil['logo'] ?? '';
    }

    // Upload foto balai
    if (!empty($_FILES['foto_balai']['name'])) {
        $up = uploadFile($_FILES['foto_balai'], 'profil', ['jpg','jpeg','png','gif','webp']);
        if ($up) {
            if (!empty($profil['foto_balai'])) deleteFile($profil['foto_balai'], 'profil');
            $values['foto_balai'] = $up;
        } else { $errors[] = 'Gagal upload foto balai desa.'; }
    } else {
        $values['foto_balai'] = $profil['foto_balai'] ?? '';
    }

    if (empty($errors)) {
        $sql = "UPDATE profil_desa SET nama_desa=?,kecamatan=?,kabupaten=?,provinsi=?,kode_pos=?,alamat=?,telepon=?,email=?,website=?,visi=?,misi=?,sejarah=?,luas_wilayah=?,jumlah_penduduk=?,jumlah_kk=?,logo=?,foto_balai=? WHERE id=?";
        $db->prepare($sql)->execute([
            $values['nama_desa'],$values['kecamatan'],$values['kabupaten'],$values['provinsi'],
            $values['kode_pos'],$values['alamat'],$values['telepon'],$values['email'],
            $values['website'],$values['visi'],$values['misi'],$values['sejarah'],
            $values['luas_wilayah'],$values['jumlah_penduduk'],$values['jumlah_kk'],
            $values['logo'],$values['foto_balai'], $profil['id']
        ]);

        // Simpan pengaturan tambahan
        $settings = ['google_maps_embed','facebook_url','instagram_url','youtube_url','site_title','site_description'];
        foreach ($settings as $key) {
            $val = trim($_POST[$key] ?? '');
            $db->prepare("INSERT INTO pengaturan (kunci,nilai) VALUES (?,?) ON DUPLICATE KEY UPDATE nilai=?")->execute([$key,$val,$val]);
        }

        $_SESSION['flash'] = ['type'=>'success','msg'=>'Profil desa berhasil diperbarui.'];
        redirect(ADMIN_PATH.'profil.php');
    }
}

$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
// Reload profil terbaru
$profil = $db->query("SELECT * FROM profil_desa LIMIT 1")->fetch();
require_once 'includes/admin-header.php';
?>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><i class="fas fa-check-circle"></i> <?= clean($flash['msg']) ?></div>
<?php endif; ?>
<?php if ($errors): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= implode('<br>', array_map('clean', $errors)) ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
<?= csrfField() ?>
<div style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start">

    <!-- KIRI: TAB KONTEN -->
    <div>
        <!-- NAV TAB -->
        <div style="display:flex;gap:4px;margin-bottom:20px;background:white;padding:6px;border-radius:10px;box-shadow:var(--shadow);border:1px solid var(--gray-200)">
            <?php $tabs = ['identitas'=>'Identitas Desa','visi-misi'=>'Visi & Misi','sejarah'=>'Sejarah','statistik'=>'Statistik']; ?>
            <?php foreach ($tabs as $tid => $tlabel): ?>
            <button type="button" class="tab-btn <?= $tid==='identitas'?'active':'' ?>" data-tab="<?= $tid ?>" style="flex:1;padding:8px 10px;border-radius:7px;border:none;font-family:inherit;font-size:.82rem;font-weight:600;cursor:pointer;transition:.2s;background:transparent;color:var(--gray-600)"><?= $tlabel ?></button>
            <?php endforeach; ?>
        </div>

        <!-- TAB: IDENTITAS -->
        <div class="tab-content active" id="tab-identitas">
            <div class="admin-card">
                <div class="admin-card-header"><h3>Identitas & Kontak Desa</h3></div>
                <div class="admin-card-body">
                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label">Nama Desa *</label>
                            <input type="text" name="nama_desa" class="form-control" value="<?= clean($profil['nama_desa']??'') ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kecamatan</label>
                            <input type="text" name="kecamatan" class="form-control" value="<?= clean($profil['kecamatan']??'') ?>">
                        </div>
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label">Kabupaten/Kota</label>
                            <input type="text" name="kabupaten" class="form-control" value="<?= clean($profil['kabupaten']??'') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Provinsi</label>
                            <input type="text" name="provinsi" class="form-control" value="<?= clean($profil['provinsi']??'') ?>">
                        </div>
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label">Kode Pos</label>
                            <input type="text" name="kode_pos" class="form-control" value="<?= clean($profil['kode_pos']??'') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" name="telepon" class="form-control" value="<?= clean($profil['telepon']??'') ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="2"><?= clean($profil['alamat']??'') ?></textarea>
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label">Email Desa</label>
                            <input type="email" name="email" class="form-control" value="<?= clean($profil['email']??'') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Website</label>
                            <input type="text" name="website" class="form-control" value="<?= clean($profil['website']??'') ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB: VISI MISI -->
        <div class="tab-content" id="tab-visi-misi" style="display:none">
            <div class="admin-card">
                <div class="admin-card-header"><h3>Visi & Misi Desa</h3></div>
                <div class="admin-card-body">
                    <div class="form-group">
                        <label class="form-label">Visi Desa</label>
                        <textarea name="visi" class="form-control" rows="3" placeholder="Tulis visi desa..."><?= clean($profil['visi']??'') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Misi Desa</label>
                        <textarea name="misi" class="form-control" rows="8" placeholder="Tulis misi desa, satu per baris. Contoh:&#10;1. Meningkatkan kualitas SDM&#10;2. Membangun infrastruktur..."><?= clean($profil['misi']??'') ?></textarea>
                        <div class="form-hint">Tulis setiap poin misi pada baris baru. Nomor akan otomatis ditampilkan.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB: SEJARAH -->
        <div class="tab-content" id="tab-sejarah" style="display:none">
            <div class="admin-card">
                <div class="admin-card-header"><h3>Sejarah Desa</h3></div>
                <div class="admin-card-body">
                    <div class="form-group">
                        <label class="form-label">Narasi Sejarah</label>
                        <textarea name="sejarah" class="form-control" rows="12" placeholder="Tulis sejarah desa secara lengkap..."><?= clean($profil['sejarah']??'') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB: STATISTIK -->
        <div class="tab-content" id="tab-statistik" style="display:none">
            <div class="admin-card">
                <div class="admin-card-header"><h3>Data Statistik Desa</h3></div>
                <div class="admin-card-body">
                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label">Jumlah Penduduk</label>
                            <input type="text" name="jumlah_penduduk" class="form-control" value="<?= clean($profil['jumlah_penduduk']??'') ?>" placeholder="Contoh: 5.280 Jiwa">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Jumlah KK</label>
                            <input type="text" name="jumlah_kk" class="form-control" value="<?= clean($profil['jumlah_kk']??'') ?>" placeholder="Contoh: 1.320 KK">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Luas Wilayah</label>
                        <input type="text" name="luas_wilayah" class="form-control" value="<?= clean($profil['luas_wilayah']??'') ?>" placeholder="Contoh: 450 Ha">
                    </div>
                </div>
            </div>

            <div class="admin-card" style="margin-top:20px">
                <div class="admin-card-header"><h3>Media Sosial & Pengaturan</h3></div>
                <div class="admin-card-body">
                    <div class="form-group">
                        <label class="form-label">Judul Website</label>
                        <input type="text" name="site_title" class="form-control" value="<?= clean(getSetting('site_title')) ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi Website</label>
                        <input type="text" name="site_description" class="form-control" value="<?= clean(getSetting('site_description')) ?>">
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label"><i class="fab fa-facebook" style="color:#1877f2"></i> Facebook URL</label>
                            <input type="url" name="facebook_url" class="form-control" value="<?= clean(getSetting('facebook_url')) ?>" placeholder="https://facebook.com/...">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fab fa-instagram" style="color:#e1306c"></i> Instagram URL</label>
                            <input type="url" name="instagram_url" class="form-control" value="<?= clean(getSetting('instagram_url')) ?>" placeholder="https://instagram.com/...">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="fab fa-youtube" style="color:#ff0000"></i> YouTube URL</label>
                        <input type="url" name="youtube_url" class="form-control" value="<?= clean(getSetting('youtube_url')) ?>" placeholder="https://youtube.com/...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Google Maps Embed</label>
                        <textarea name="google_maps_embed" class="form-control" rows="3" placeholder='&lt;iframe src="https://maps.google.com/..." ...&gt;&lt;/iframe&gt;'><?= htmlspecialchars(getSetting('google_maps_embed')) ?></textarea>
                        <div class="form-hint">Paste kode embed iframe dari Google Maps.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KANAN: FOTO & AKSI -->
    <div style="display:flex;flex-direction:column;gap:20px">

        <!-- SIMPAN -->
        <div class="admin-card">
            <div class="admin-card-header"><h3>Simpan Perubahan</h3></div>
            <div class="admin-card-body">
                <button type="submit" class="btn btn-primary" style="width:100%"><i class="fas fa-save"></i> Simpan Semua Perubahan</button>
                <a href="dashboard.php" class="btn btn-outline" style="width:100%;margin-top:10px;justify-content:center"><i class="fas fa-times"></i> Batal</a>
            </div>
        </div>

        <!-- LOGO DESA -->
        <div class="admin-card">
            <div class="admin-card-header"><h3>Logo Desa</h3></div>
            <div class="admin-card-body">
                <div style="text-align:center;margin-bottom:14px">
                    <?php if (!empty($profil['logo']) && file_exists(UPLOAD_PATH.'profil/'.$profil['logo'])): ?>
                        <img id="previewLogo" src="<?= UPLOAD_URL ?>profil/<?= clean($profil['logo']) ?>" alt="Logo" style="width:100px;height:100px;object-fit:contain;border-radius:10px;border:2px solid var(--gray-200)">
                    <?php else: ?>
                        <div id="previewLogoPlaceholder" style="width:100px;height:100px;background:var(--gray-100);border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto;color:#94a3b8">
                            <i class="fas fa-image" style="font-size:2rem"></i>
                        </div>
                        <img id="previewLogo" src="" alt="" style="display:none;width:100px;height:100px;object-fit:contain;border-radius:10px;margin:0 auto">
                    <?php endif; ?>
                </div>
                <input type="file" name="logo" class="form-control" accept="image/*" data-preview="previewLogo">
                <div class="form-hint">Rekomendasi: PNG transparan, 200×200px</div>
            </div>
        </div>

        <!-- FOTO BALAI DESA -->
        <div class="admin-card">
            <div class="admin-card-header"><h3>Foto Balai Desa</h3></div>
            <div class="admin-card-body">
                <?php if (!empty($profil['foto_balai']) && file_exists(UPLOAD_PATH.'profil/'.$profil['foto_balai'])): ?>
                    <img id="previewBalai" src="<?= UPLOAD_URL ?>profil/<?= clean($profil['foto_balai']) ?>" alt="" style="width:100%;border-radius:8px;margin-bottom:12px;aspect-ratio:4/3;object-fit:cover">
                <?php else: ?>
                    <div style="aspect-ratio:4/3;background:var(--gray-50);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#94a3b8;margin-bottom:12px;flex-direction:column;gap:8px">
                        <img id="previewBalai" src="" alt="" style="display:none;width:100%;border-radius:8px">
                        <i class="fas fa-building" style="font-size:2rem"></i>
                        <span style="font-size:.75rem">Foto Balai Desa</span>
                    </div>
                <?php endif; ?>
                <input type="file" name="foto_balai" class="form-control" accept="image/*" data-preview="previewBalai">
                <div class="form-hint">Foto tampak depan balai desa</div>
            </div>
        </div>
    </div>

</div>
</form>

<style>
.tab-btn.active { background: var(--primary) !important; color: white !important; }
.tab-btn:hover:not(.active) { background: var(--gray-100) !important; }
</style>

<script>
// Tab switching
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.style.display = 'none');
        btn.classList.add('active');
        document.getElementById('tab-' + btn.dataset.tab).style.display = 'block';
    });
});
</script>

<?php require_once 'includes/admin-footer.php'; ?>
