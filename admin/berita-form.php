<?php
require_once '../includes/config.php';
requireAdmin(); // BUG 3 FIX: requireAdmin eksplisit sebelum apapun

$db = getDB();

$id     = (int)($_GET['id'] ?? 0);
$isEdit = false;

// BUG 4 FIX: whitelist kategori dan status
$allowedKat    = ['berita', 'pengumuman', 'agenda', 'artikel'];
$allowedStatus = ['draft', 'publish'];

$data = [
    'judul'    => '',
    'slug'     => '',
    'konten'   => '',
    'kategori' => 'berita',
    'status'   => 'draft',
    'penulis'  => $_SESSION['admin_name'] ?? 'Admin Desa',
    'gambar'   => '',
];

if ($id > 0) {
    $stmt = $db->prepare("SELECT * FROM berita WHERE id=?");
    $stmt->execute([$id]);
    $row  = $stmt->fetch();
    if ($row) { $data = $row; $isEdit = true; }
    else { redirect(ADMIN_PATH . 'berita.php'); }
}

$adminTitle = $isEdit ? 'Edit Berita' : 'Tambah Berita';
$adminIcon  = 'newspaper';
$adminPage  = 'berita';
$errors     = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $judul     = trim($_POST['judul']   ?? '');
    $konten    = sanitizeHtml($_POST['konten'] ?? '');
    $slugInput = trim($_POST['slug']    ?? '');
    $penulis   = trim($_POST['penulis'] ?? 'Admin Desa');

    // BUG 4 FIX: whitelist kategori & status
    $kategori  = in_array($_POST['kategori'] ?? '', $allowedKat, true)    ? $_POST['kategori'] : 'berita';
    $status    = in_array($_POST['status']   ?? '', $allowedStatus, true)  ? $_POST['status']   : 'draft';

    // Validasi
    if (!$judul)  $errors[] = 'Judul berita wajib diisi.';
    if (!$konten) $errors[] = 'Konten berita wajib diisi.';
    if (mb_strlen($judul) > 255) $errors[] = 'Judul terlalu panjang (maks 255 karakter).';

    if (empty($errors)) {
        // Buat slug
        $slugFinal = $slugInput ? slug($slugInput) : slug($judul);
        if (!$slugFinal) $slugFinal = 'berita-' . time();

        // Pastikan slug unik
        $chkSlug = $db->prepare("SELECT id FROM berita WHERE slug=? AND id!=?");
        $chkSlug->execute([$slugFinal, $id]);
        if ($chkSlug->fetch()) {
            $slugFinal = $slugFinal . '-' . substr(uniqid(), -5);
        }

        // Upload gambar baru (opsional)
        $gambarFinal = $data['gambar'];
        if (!empty($_FILES['gambar']['name']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $up = uploadFile($_FILES['gambar'], 'berita', ['jpg','jpeg','png','gif','webp']);
            if ($up) {
                if ($isEdit && $gambarFinal) deleteFile($gambarFinal, 'berita');
                $gambarFinal = $up;
            } else {
                $errors[] = 'Gambar gagal diupload. Pastikan format JPG/PNG/GIF/WEBP dan ukuran maks 5MB.';
            }
        }
    }

    if (empty($errors)) {
        // BUG 5 FIX: simpan isEdit sebelum diubah
        $wasEdit = $isEdit;
        if ($isEdit) {
            $stmt = $db->prepare("UPDATE berita SET judul=?,slug=?,konten=?,kategori=?,status=?,penulis=?,gambar=?,updated_at=NOW() WHERE id=?");
            $stmt->execute([$judul, $slugFinal, $konten, $kategori, $status, $penulis, $gambarFinal, $id]);
            $flashMsg = 'Berita berhasil diperbarui.';
        } else {
            $stmt = $db->prepare("INSERT INTO berita (judul,slug,konten,kategori,status,penulis,gambar) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$judul, $slugFinal, $konten, $kategori, $status, $penulis, $gambarFinal]);
            $flashMsg = 'Berita baru berhasil ditambahkan.';
        }
        $_SESSION['flash'] = ['type' => 'success', 'msg' => $flashMsg];
        redirect(ADMIN_PATH . 'berita.php');
    }
}

require_once 'includes/admin-header.php';
?>

<!-- Breadcrumb -->
<div class="admin-breadcrumb">
    <a href="dashboard.php">Dashboard</a>
    <i class="fas fa-chevron-right"></i>
    <a href="berita.php">Berita</a>
    <i class="fas fa-chevron-right"></i>
    <span><?= $isEdit ? 'Edit: ' . clean(mb_substr($data['judul'], 0, 40)) . (mb_strlen($data['judul']) > 40 ? '...' : '') : 'Tambah Berita Baru' ?></span>
</div>

<?php if ($errors): ?>
<div class="alert alert-danger" data-dismiss="false">
    <i class="fas fa-exclamation-circle"></i>
    <ul style="margin:0;padding-left:16px">
        <?php foreach ($errors as $e): ?>
            <li><?= clean($e) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<!-- BUG 10 FIX: tambah class untuk responsive -->
<form method="POST" enctype="multipart/form-data" id="beritaForm">
    <?= csrfField() ?>
    <div class="berita-form-grid">

        <!-- KOLOM KIRI: KONTEN -->
        <div style="display:flex;flex-direction:column;gap:20px">

            <!-- Judul & Slug -->
            <div class="admin-card">
                <div class="admin-card-header"><h3>Informasi Berita</h3></div>
                <div class="admin-card-body">
                    <div class="form-group">
                        <label class="form-label">Judul Berita *</label>
                        <input type="text" name="judul" id="judulInput" class="form-control"
                               value="<?= clean($data['judul']) ?>"
                               placeholder="Tulis judul berita yang jelas dan menarik..."
                               maxlength="255" required>
                        <div style="font-size:.73rem;color:#94a3b8;margin-top:4px;text-align:right">
                            <span id="judulCount">0</span>/255 karakter
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Slug URL
                            <span style="font-weight:400;color:#94a3b8;font-size:.78rem">(opsional)</span>
                        </label>
                        <div style="display:flex;gap:8px">
                            <input type="text" name="slug" id="slugInput" class="form-control"
                                   value="<?= clean($data['slug']) ?>"
                                   placeholder="otomatis-dari-judul">
                            <button type="button" id="btnResetSlug" class="btn btn-outline btn-sm" title="Reset slug">
                                <i class="fas fa-redo"></i>
                            </button>
                        </div>
                        <div class="form-hint">
                            Biarkan kosong untuk dibuat otomatis.
                            <?php if ($isEdit && $data['slug']): ?>
                            URL: <code><?= clean(BASE_URL) ?>berita-detail.php?slug=<?= clean($data['slug']) ?></code>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Konten -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h3>Isi Konten Berita *</h3>
                    <div style="display:flex;gap:6px">
                        <button type="button" class="btn btn-outline btn-xs fmt-btn" data-tag="p" title="Paragraf">P</button>
                        <button type="button" class="btn btn-outline btn-xs fmt-btn" data-tag="b" title="Tebal"><b>B</b></button>
                        <button type="button" class="btn btn-outline btn-xs fmt-btn" data-tag="i" title="Miring"><i>I</i></button>
                        <button type="button" class="btn btn-outline btn-xs fmt-btn" data-tag="h2" title="Judul">H2</button>
                        <button type="button" class="btn btn-outline btn-xs fmt-btn" data-tag="ul-li" title="Daftar">☰</button>
                    </div>
                </div>
                <div class="admin-card-body" style="padding:0">
                    <textarea name="konten" id="konten" class="form-control"
                              style="min-height:380px;border:none;border-radius:0;resize:vertical;padding:16px;font-size:.88rem;line-height:1.7"
                              placeholder="Tulis konten berita di sini. Mendukung HTML dasar seperti &lt;p&gt;, &lt;strong&gt;, &lt;h2&gt;, &lt;ul&gt;, dll."><?= htmlspecialchars($data['konten']) ?></textarea>
                    <div style="padding:8px 14px;background:var(--gray-50);border-top:1px solid var(--gray-200);font-size:.75rem;color:#94a3b8;display:flex;justify-content:space-between">
                        <span>Tag yang diizinkan: &lt;p&gt; &lt;strong&gt; &lt;em&gt; &lt;h2&gt; &lt;h3&gt; &lt;ul&gt; &lt;ol&gt; &lt;li&gt; &lt;a&gt; &lt;img&gt; &lt;blockquote&gt;</span>
                        <span id="kontenCount">0 karakter</span>
                    </div>
                </div>
            </div>

        </div><!-- /kolom kiri -->

        <!-- KOLOM KANAN: SIDEBAR -->
        <div style="display:flex;flex-direction:column;gap:20px">

            <!-- Aksi Simpan -->
            <div class="admin-card">
                <div class="admin-card-header"><h3>Publikasi</h3></div>
                <div class="admin-card-body">
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="draft"   <?= $data['status']==='draft'   ? 'selected':'' ?>>⏸ Draft (Tidak Tampil)</option>
                            <option value="publish" <?= $data['status']==='publish' ? 'selected':'' ?>>▶ Publish (Tampil di Website)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-control">
                            <option value="berita"      <?= $data['kategori']==='berita'      ? 'selected':'' ?>>📰 Berita</option>
                            <option value="pengumuman"  <?= $data['kategori']==='pengumuman'  ? 'selected':'' ?>>📢 Pengumuman</option>
                            <option value="agenda"      <?= $data['kategori']==='agenda'      ? 'selected':'' ?>>📅 Agenda</option>
                            <option value="artikel"     <?= $data['kategori']==='artikel'     ? 'selected':'' ?>>📝 Artikel</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Penulis</label>
                        <input type="text" name="penulis" class="form-control"
                               value="<?= clean($data['penulis']) ?>"
                               placeholder="Nama penulis">
                    </div>
                    <div style="display:flex;gap:8px;flex-direction:column">
                        <button type="submit" name="status_submit" value="publish" class="btn btn-primary" style="width:100%">
                            <i class="fas fa-upload"></i> Publish Sekarang
                        </button>
                        <button type="submit" name="status_submit" value="draft" class="btn btn-outline" style="width:100%;justify-content:center">
                            <i class="fas fa-save"></i> Simpan Draft
                        </button>
                        <a href="berita.php" class="btn" style="background:var(--gray-100);color:var(--gray-600);width:100%;justify-content:center">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                    <?php if ($isEdit): ?>
                    <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--gray-200)">
                        <div style="font-size:.75rem;color:#94a3b8;line-height:1.8">
                            <div><strong>Dibuat:</strong> <?= formatTanggal($data['created_at'], true) ?></div>
                            <?php if ($data['updated_at'] !== $data['created_at']): ?>
                            <div><strong>Diperbarui:</strong> <?= formatTanggal($data['updated_at'], true) ?></div>
                            <?php endif; ?>
                            <div><strong>Views:</strong> <?= number_format($data['views']) ?> tayangan</div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Gambar Berita -->
            <div class="admin-card">
                <div class="admin-card-header"><h3>Gambar Berita</h3></div>
                <div class="admin-card-body">
                    <!-- Preview area -->
                    <div id="previewWrap" style="margin-bottom:12px;border-radius:8px;overflow:hidden;background:var(--gray-50);min-height:120px;display:flex;align-items:center;justify-content:center">
                        <?php if (!empty($data['gambar']) && file_exists(UPLOAD_PATH . 'berita/' . $data['gambar'])): ?>
                            <img id="previewGambar"
                                 src="<?= UPLOAD_URL ?>berita/<?= clean($data['gambar']) ?>"
                                 alt="Gambar berita"
                                 style="width:100%;display:block;border-radius:8px">
                        <?php else: ?>
                            <div id="previewPlaceholder" style="text-align:center;color:#94a3b8;padding:20px">
                                <i class="fas fa-image" style="font-size:2rem;display:block;margin-bottom:6px"></i>
                                <span style="font-size:.78rem">Preview gambar</span>
                            </div>
                            <img id="previewGambar" src="" alt="" style="width:100%;display:none;border-radius:8px">
                        <?php endif; ?>
                    </div>

                    <!-- Upload input -->
                    <div id="dropZone" style="border:2px dashed var(--gray-200);border-radius:8px;padding:14px;text-align:center;cursor:pointer;transition:.2s;margin-bottom:10px">
                        <input type="file" name="gambar" id="inputGambar" accept="image/*"
                               style="display:none">
                        <label for="inputGambar" style="cursor:pointer;font-size:.83rem;color:#94a3b8;display:block">
                            <i class="fas fa-cloud-upload-alt" style="font-size:1.3rem;display:block;margin-bottom:6px"></i>
                            Klik untuk upload gambar<br>
                            <span style="font-size:.75rem">atau seret & lepas di sini</span>
                        </label>
                    </div>
                    <div class="form-hint">Format: JPG, PNG, GIF, WEBP. Maks 5MB.</div>

                    <?php if (!empty($data['gambar'])): ?>
                    <div style="margin-top:10px;padding:8px 10px;background:var(--gray-50);border-radius:6px;font-size:.75rem;color:#94a3b8;display:flex;align-items:center;justify-content:space-between">
                        <span><i class="fas fa-image"></i> <?= clean(basename($data['gambar'])) ?></span>
                        <label style="cursor:pointer;color:var(--primary);font-weight:600" for="inputGambar">Ganti</label>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Preview Link -->
            <?php if ($isEdit && $data['status'] === 'publish'): ?>
            <div class="admin-card">
                <div class="admin-card-body" style="padding:14px">
                    <a href="<?= BASE_URL ?>berita-detail.php?slug=<?= clean($data['slug']) ?>"
                       target="_blank" class="btn btn-outline" style="width:100%;justify-content:center">
                        <i class="fas fa-external-link-alt"></i> Lihat di Website
                    </a>
                </div>
            </div>
            <?php endif; ?>

        </div><!-- /kolom kanan -->

    </div><!-- /grid -->
</form>

<!-- BUG 10 FIX: CSS responsive untuk form layout -->
<style>
.berita-form-grid {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 20px;
    align-items: start;
}
@media (max-width: 768px) {
    .berita-form-grid {
        grid-template-columns: 1fr;
    }
}
#dropZone:hover { border-color: var(--primary); background: rgba(26,74,122,.03); }
</style>

<script>
// BUG 5 FIX: override status dari tombol yang diklik
document.querySelectorAll('[name="status_submit"]').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelector('[name="status"]').value = this.value;
    });
});

// Judul counter & auto-slug
const judulInput  = document.getElementById('judulInput');
const slugInput   = document.getElementById('slugInput');
const judulCount  = document.getElementById('judulCount');

if (judulInput) {
    judulInput.addEventListener('input', function () {
        const len = this.value.length;
        judulCount.textContent = len;
        judulCount.style.color = len > 200 ? '#dc2626' : '#94a3b8';
        if (!slugInput.dataset.manual) {
            slugInput.value = this.value.toLowerCase()
                .replace(/[àáâãäåæ]/g, 'a').replace(/[èéêë]/g, 'e')
                .replace(/[ìíîï]/g, 'i').replace(/[òóôõöø]/g, 'o')
                .replace(/[ùúûü]/g, 'u').replace(/[ñ]/g, 'n')
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-').replace(/-+/g, '-')
                .replace(/^-|-$/g, '');
        }
    });
    // Trigger on load untuk counter
    judulInput.dispatchEvent(new Event('input'));
}

if (slugInput) {
    slugInput.addEventListener('input', () => { slugInput.dataset.manual = '1'; });
}

document.getElementById('btnResetSlug')?.addEventListener('click', () => {
    slugInput.removeAttribute('data-manual');
    judulInput.dispatchEvent(new Event('input'));
});

// Konten counter
const konten      = document.getElementById('konten');
const kontenCount = document.getElementById('kontenCount');
if (konten) {
    konten.addEventListener('input', function () {
        kontenCount.textContent = this.value.length.toLocaleString('id-ID') + ' karakter';
    });
    konten.dispatchEvent(new Event('input'));
}

// Format toolbar
document.querySelectorAll('.fmt-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const tag  = this.dataset.tag;
        const area = document.getElementById('konten');
        const start = area.selectionStart;
        const end   = area.selectionEnd;
        const sel   = area.value.substring(start, end);
        let inserted = '';
        if (tag === 'ul-li') {
            inserted = '\n<ul>\n  <li>' + (sel || 'Item 1') + '</li>\n  <li>Item 2</li>\n</ul>\n';
        } else if (tag === 'p') {
            inserted = '\n<p>' + (sel || 'Paragraf baru') + '</p>\n';
        } else {
            inserted = '<' + tag + '>' + (sel || 'Teks') + '</' + tag + '>';
        }
        area.value = area.value.substring(0, start) + inserted + area.value.substring(end);
        area.focus();
        area.dispatchEvent(new Event('input'));
    });
});

// Image preview + drag & drop
const inputGambar   = document.getElementById('inputGambar');
const previewGambar = document.getElementById('previewGambar');
const previewPH     = document.getElementById('previewPlaceholder');
const dropZone      = document.getElementById('dropZone');

function showPreview(file) {
    if (!file || !file.type.startsWith('image/')) return;
    const reader = new FileReader();
    reader.onload = e => {
        previewGambar.src     = e.target.result;
        previewGambar.style.display = 'block';
        if (previewPH) previewPH.style.display = 'none';
    };
    reader.readAsDataURL(file);
}

if (inputGambar) {
    inputGambar.addEventListener('change', () => showPreview(inputGambar.files[0]));
}
if (dropZone) {
    dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.style.borderColor = 'var(--primary)'; });
    dropZone.addEventListener('dragleave', () => { dropZone.style.borderColor = 'var(--gray-200)'; });
    dropZone.addEventListener('drop', e => {
        e.preventDefault();
        dropZone.style.borderColor = 'var(--gray-200)';
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            const dt = new DataTransfer();
            dt.items.add(file);
            inputGambar.files = dt.files;
            showPreview(file);
        }
    });
}
</script>

<?php require_once 'includes/admin-footer.php'; ?>
