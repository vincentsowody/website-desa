<?php
require_once '../includes/config.php';
$db         = getDB();
$adminTitle = 'Kelola Galeri';
$adminIcon  = 'images';
$adminPage  = 'galeri';

// ── Hapus satu foto ──────────────────────────────────────────────
if (isset($_GET['delete'])) {
    $id  = (int)$_GET['delete'];
    $row = $db->prepare("SELECT foto FROM galeri WHERE id=?");
    $row->execute([$id]);
    $data = $row->fetch();
    if ($data) {
        deleteFile($data['foto'], 'galeri');
        $db->prepare("DELETE FROM galeri WHERE id=?")->execute([$id]);
    }
    adminLog('HAPUS_FOTO', 'ID: ' . $id);
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Foto berhasil dihapus.'];
    redirect(ADMIN_PATH . 'galeri.php');
}

// ── Edit data foto (judul / deskripsi / kategori) ────────────────
$editId   = (int)($_GET['edit'] ?? 0);
$editData = ['judul'=>'','deskripsi'=>'','kategori'=>'Umum','foto'=>''];
if ($editId) {
    $stmt = $db->prepare("SELECT * FROM galeri WHERE id=?");
    $stmt->execute([$editId]);
    $row  = $stmt->fetch();
    if ($row) $editData = $row;
}

// ── Handle POST ───────────────────────────────────────────────────
$errors  = [];
$success = 0;   // jumlah foto berhasil diupload (multi-upload)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $judul     = trim($_POST['judul']     ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $kategori  = trim($_POST['kategori']  ?? 'Umum');
    $pid       = (int)($_POST['id']       ?? 0);

    /* ─── MODE EDIT ─── */
    if ($pid) {
        if (!$judul) $errors[] = 'Judul foto wajib diisi.';

        if (empty($errors)) {
            $fotoFinal = $editData['foto'];
            if (!empty($_FILES['foto']['name'])) {
                $up = uploadFile($_FILES['foto'], 'galeri', ['jpg','jpeg','png','gif','webp']);
                if ($up) {
                    deleteFile($fotoFinal, 'galeri');
                    $fotoFinal = $up;
                } else { $errors[] = 'Gagal upload foto baru.'; }
            }
            if (empty($errors)) {
                $db->prepare("UPDATE galeri SET judul=?,deskripsi=?,kategori=?,foto=? WHERE id=?")
                   ->execute([$judul,$deskripsi,$kategori,$fotoFinal,$pid]);
                $_SESSION['flash'] = ['type'=>'success','msg'=>'Data foto berhasil diperbarui.'];
                redirect(ADMIN_PATH . 'galeri.php');
            }
        }

    /* ─── MODE MULTI-UPLOAD ─── */
    } else {
        $files = $_FILES['fotos'] ?? [];

        // Reformat array $_FILES multi-file menjadi array per-file
        $fileList = [];
        if (!empty($files['name']) && is_array($files['name'])) {
            $count = count($files['name']);
            for ($i = 0; $i < $count; $i++) {
                if ($files['error'][$i] === UPLOAD_ERR_OK && $files['size'][$i] > 0) {
                    $fileList[] = [
                        'name'     => $files['name'][$i],
                        'type'     => $files['type'][$i],
                        'tmp_name' => $files['tmp_name'][$i],
                        'error'    => $files['error'][$i],
                        'size'     => $files['size'][$i],
                    ];
                }
            }
        }

        if (empty($fileList)) {
            $errors[] = 'Pilih minimal satu foto untuk diupload.';
        }

        if (empty($errors)) {
            $judulBase = $judul ?: 'Foto Galeri';
            foreach ($fileList as $idx => $file) {
                $up = uploadFile($file, 'galeri', ['jpg','jpeg','png','gif','webp']);
                if ($up) {
                    // Jika lebih dari 1 foto, beri nomor urut pada judul
                    $judulFinal = count($fileList) > 1
                        ? $judulBase . ' ' . ($idx + 1)
                        : $judulBase;
                    $db->prepare("INSERT INTO galeri (judul,deskripsi,foto,kategori) VALUES (?,?,?,?)")
                       ->execute([$judulFinal, $deskripsi, $up, $kategori]);
                    $success++;
                } else {
                    $errors[] = 'Gagal upload: ' . htmlspecialchars($file['name']) . ' (format/ukuran tidak valid)';
                }
            }
            if ($success > 0) {
                adminLog('UPLOAD_FOTO', "Multi-upload: $success foto berhasil");
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'msg'  => "$success foto berhasil diupload." . (!empty($errors) ? ' (' . count($errors) . ' gagal)' : '')
                ];
                redirect(ADMIN_PATH . 'galeri.php');
            }
        }
    }
}

$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);

// Pagination
$page       = max(1, (int)($_GET['page'] ?? 1));
$perPage    = 18;
$offset     = ($page - 1) * $perPage;
$total      = $db->query("SELECT COUNT(*) FROM galeri")->fetchColumn();
$totalPages = (int)ceil($total / $perPage);
$galeri     = $db->query("SELECT * FROM galeri ORDER BY created_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();

require_once 'includes/admin-header.php';
?>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>">
    <i class="fas fa-check-circle"></i> <?= clean($flash['msg']) ?>
</div>
<?php endif; ?>
<?php if ($errors): ?>
<div class="alert alert-danger">
    <i class="fas fa-exclamation-circle"></i> <?= implode('<br>', array_map('clean', $errors)) ?>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:340px 1fr;gap:24px;align-items:start">

    <!-- ══ PANEL KIRI: FORM UPLOAD / EDIT ══════════════════════════ -->
    <div style="position:sticky;top:80px;display:flex;flex-direction:column;gap:16px">

        <!-- Judul panel -->
        <div class="admin-card">
            <div class="admin-card-header" style="display:flex;align-items:center;justify-content:space-between">
                <h3>
                    <i class="fas fa-<?= $editId ? 'edit' : 'cloud-upload-alt' ?>"
                       style="color:var(--accent);margin-right:8px"></i>
                    <?= $editId ? 'Edit Data Foto' : 'Upload Foto' ?>
                </h3>
                <?php if ($editId): ?>
                <a href="galeri.php" class="btn btn-outline btn-sm">
                    <i class="fas fa-plus"></i> Tambah Baru
                </a>
                <?php endif; ?>
            </div>

            <div class="admin-card-body">
                <form method="POST" enctype="multipart/form-data" id="formGaleri">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= $editId ?>">

                    <?php if ($editId): ?>
                    <!-- ── MODE EDIT: satu foto, preview langsung ── -->
                    <div id="editPreviewWrap" style="margin-bottom:16px;border-radius:10px;overflow:hidden;aspect-ratio:4/3;background:var(--gray-100);position:relative">
                        <?php if (!empty($editData['foto'])): ?>
                        <img id="previewSingle"
                             src="<?= UPLOAD_URL ?>galeri/<?= clean($editData['foto']) ?>"
                             style="width:100%;height:100%;object-fit:cover">
                        <?php else: ?>
                        <img id="previewSingle" src="" style="width:100%;height:100%;object-fit:cover;display:none">
                        <div id="previewPlaceholderSingle"
                             style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;color:#94a3b8">
                            <i class="fas fa-image" style="font-size:2.5rem"></i>
                            <span style="font-size:.78rem">Preview Foto</span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ganti Foto <small>(opsional)</small></label>
                        <input type="file" name="foto" id="inputSingle" class="form-control" accept="image/*">
                        <div class="form-hint">Biarkan kosong jika tidak ingin ganti foto.</div>
                    </div>

                    <?php else: ?>
                    <!-- ── MODE MULTI-UPLOAD: drop zone ── -->
                    <div id="dropZone"
                         style="border:2px dashed #cbd5e1;border-radius:12px;padding:28px 16px;text-align:center;
                                cursor:pointer;margin-bottom:16px;transition:.2s;background:var(--gray-50);position:relative"
                         onclick="document.getElementById('inputMulti').click()">
                        <i class="fas fa-cloud-upload-alt"
                           style="font-size:2.4rem;color:#94a3b8;display:block;margin-bottom:10px"></i>
                        <p style="font-size:.88rem;font-weight:600;color:#475569;margin-bottom:4px">
                            Klik atau seret foto ke sini
                        </p>
                        <p style="font-size:.75rem;color:#94a3b8">
                            JPG, PNG, GIF, WEBP &bull; Maks 5 MB/foto &bull; Bisa pilih banyak sekaligus
                        </p>
                        <input type="file" name="fotos[]" id="inputMulti" multiple accept="image/*"
                               style="position:absolute;inset:0;opacity:0;cursor:pointer">
                    </div>

                    <!-- Preview thumbnail multi -->
                    <div id="multiPreviewGrid"
                         style="display:none;grid-template-columns:repeat(3,1fr);gap:6px;margin-bottom:14px"></div>

                    <!-- Counter -->
                    <div id="fileCounter"
                         style="display:none;font-size:.8rem;font-weight:600;color:var(--primary);
                                background:var(--accent);border-radius:6px;padding:6px 10px;
                                margin-bottom:14px;display:flex;align-items:center;gap:6px">
                        <i class="fas fa-images"></i>
                        <span id="fileCountText">0 foto dipilih</span>
                        <button type="button" id="clearFiles"
                                style="margin-left:auto;background:none;border:none;color:#dc2626;cursor:pointer;font-size:.75rem;font-weight:700">
                            <i class="fas fa-times"></i> Hapus
                        </button>
                    </div>
                    <?php endif; ?>

                    <!-- Field judul, kategori, deskripsi (sama untuk edit & tambah) -->
                    <div class="form-group">
                        <label class="form-label">
                            <?= $editId ? 'Judul Foto *' : 'Judul / Nama Sesi *' ?>
                        </label>
                        <input type="text" name="judul" class="form-control"
                               value="<?= clean($editData['judul']) ?>"
                               placeholder="<?= $editId ? 'Keterangan foto...' : 'Contoh: Kegiatan Agustusan 2025' ?>"
                               required>
                        <?php if (!$editId): ?>
                        <div class="form-hint">
                            Jika upload banyak foto, judul otomatis diberi nomor urut.
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control"
                               value="<?= clean($editData['kategori']) ?>"
                               list="kategoriSuggestions"
                               placeholder="Umum, Kegiatan, Infrastruktur...">
                        <datalist id="kategoriSuggestions">
                            <option value="Umum">
                            <option value="Kegiatan">
                            <option value="Infrastruktur">
                            <option value="Sosial">
                            <option value="Pendidikan">
                            <option value="Budaya">
                            <option value="Pemerintahan">
                        </datalist>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi <small>(opsional)</small></label>
                        <textarea name="deskripsi" class="form-control" rows="2"
                                  placeholder="Keterangan singkat..."><?= clean($editData['deskripsi']) ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-accent" style="width:100%" id="submitBtn">
                        <i class="fas fa-<?= $editId ? 'save' : 'upload' ?>"></i>
                        <?= $editId ? 'Simpan Perubahan' : 'Upload Foto' ?>
                    </button>
                </form>
            </div>
        </div>
        <!-- Tip info -->
        <?php if (!$editId): ?>
        <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:14px 16px;font-size:.8rem;color:#1e40af">
            <i class="fas fa-lightbulb" style="margin-right:6px;color:#f59e0b"></i>
            <strong>Tips Multi-Upload:</strong> Pilih semua foto sekaligus dengan menahan
            <kbd>Ctrl</kbd> (Windows) atau <kbd>⌘ Cmd</kbd> (Mac) saat memilih file,
            atau seret beberapa file ke drop zone di atas.
        </div>
        <?php endif; ?>
    </div><!-- end panel kiri -->

    <!-- ══ PANEL KANAN: DAFTAR GALERI ══════════════════════════════ -->
    <div class="admin-card">
        <div class="admin-card-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
            <h3>Daftar Foto Galeri
                <span style="font-size:.8rem;font-weight:400;color:#94a3b8">(<?= $total ?> foto)</span>
            </h3>
        </div>

        <?php if (empty($galeri)): ?>
        <div style="padding:60px 40px;text-align:center;color:#94a3b8">
            <i class="fas fa-images" style="font-size:3rem;margin-bottom:12px;display:block"></i>
            <p>Belum ada foto. Upload foto pertama sekarang!</p>
        </div>
        <?php else: ?>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;padding:18px">
            <?php foreach ($galeri as $item): ?>
            <div style="position:relative;border-radius:10px;overflow:hidden;aspect-ratio:1;
                        background:var(--gray-100);border:1px solid var(--gray-200)">
                <img src="<?= UPLOAD_URL ?>galeri/<?= clean($item['foto']) ?>"
                     alt="<?= clean($item['judul']) ?>"
                     style="width:100%;height:100%;object-fit:cover" loading="lazy">
                <!-- Overlay aksi -->
                <div class="galeri-card-overlay"
                     style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.78),rgba(0,0,0,.1));
                            opacity:0;transition:.25s;display:flex;flex-direction:column;justify-content:flex-end;padding:10px">
                    <div style="font-size:.73rem;font-weight:700;color:white;line-height:1.3;
                                margin-bottom:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        <?= clean($item['judul']) ?>
                    </div>
                    <div style="font-size:.66rem;color:rgba(255,255,255,.7);margin-bottom:8px">
                        <?= clean($item['kategori']) ?>
                    </div>
                    <div style="display:flex;gap:5px">
                        <a href="?edit=<?= $item['id'] ?>"
                           style="flex:1;display:flex;align-items:center;justify-content:center;gap:4px;
                                  padding:5px;background:rgba(255,255,255,.2);border-radius:5px;
                                  color:white;font-size:.72rem;font-weight:600;transition:.2s"
                           onmouseover="this.style.background='rgba(255,255,255,.35)'"
                           onmouseout="this.style.background='rgba(255,255,255,.2)'">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="?delete=<?= $item['id'] ?>"
                           data-confirm="Hapus foto '<?= clean($item['judul']) ?>'?"
                           style="flex:1;display:flex;align-items:center;justify-content:center;gap:4px;
                                  padding:5px;background:rgba(220,38,38,.7);border-radius:5px;
                                  color:white;font-size:.72rem;font-weight:600;transition:.2s"
                           onmouseover="this.style.background='rgba(220,38,38,.9)'"
                           onmouseout="this.style.background='rgba(220,38,38,.7)'">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
        <div style="padding:14px 18px;border-top:1px solid var(--gray-200);
                    display:flex;align-items:center;justify-content:space-between">
            <span style="font-size:.8rem;color:#94a3b8">
                Halaman <?= $page ?> dari <?= $totalPages ?>
            </span>
            <div class="pagination">
                <?php if ($page > 1): ?>
                <a href="?page=<?= $page-1 ?>" class="page-btn"><i class="fas fa-chevron-left"></i></a>
                <?php endif; ?>
                <?php for ($i = max(1,$page-2); $i <= min($totalPages,$page+2); $i++): ?>
                <a href="?page=<?= $i ?>" class="page-btn <?= $i==$page?'active':'' ?>"><?= $i ?></a>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page+1 ?>" class="page-btn"><i class="fas fa-chevron-right"></i></a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ══ CSS ══════════════════════════════════════════════════════════ -->
<style>
div:hover > .galeri-card-overlay { opacity:1 !important; }
#dropZone.drag-over {
    border-color: var(--primary) !important;
    background: var(--accent) !important;
}
#dropZone.drag-over i { color: var(--primary) !important; }
.multi-thumb {
    aspect-ratio:1;
    border-radius:6px;
    overflow:hidden;
    position:relative;
    background:var(--gray-100);
}
.multi-thumb img { width:100%;height:100%;object-fit:cover; }
.multi-thumb .rm-btn {
    position:absolute;top:3px;right:3px;width:18px;height:18px;
    background:rgba(220,38,38,.85);border-radius:50%;border:none;
    color:white;font-size:.6rem;cursor:pointer;display:flex;
    align-items:center;justify-content:center;
}
</style>

<!-- ══ JS ══════════════════════════════════════════════════════════ -->
<script>
/* ── Preview edit (mode edit, 1 foto) ── */
const inputSingle = document.getElementById('inputSingle');
if (inputSingle) {
    inputSingle.addEventListener('change', function () {
        if (!this.files[0]) return;
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('previewSingle');
            const ph  = document.getElementById('previewPlaceholderSingle');
            img.src = e.target.result;
            img.style.display = 'block';
            if (ph) ph.style.display = 'none';
        };
        reader.readAsDataURL(this.files[0]);
    });
}

/* ── Multi-upload logic ── */
const inputMulti = document.getElementById('inputMulti');
if (inputMulti) {
    const dropZone    = document.getElementById('dropZone');
    const previewGrid = document.getElementById('multiPreviewGrid');
    const counter     = document.getElementById('fileCounter');
    const countText   = document.getElementById('fileCountText');
    const clearBtn    = document.getElementById('clearFiles');
    const submitBtn   = document.getElementById('submitBtn');

    let selectedFiles = []; // DataTransfer-based file list

    function updateUI() {
        const count = selectedFiles.length;
        countText.textContent = count + ' foto dipilih';
        counter.style.display  = count > 0 ? 'flex' : 'none';
        previewGrid.style.display = count > 0 ? 'grid' : 'none';

        // Rebuild preview grid
        previewGrid.innerHTML = '';
        selectedFiles.slice(0, 9).forEach((file, i) => {
            const thumb = document.createElement('div');
            thumb.className = 'multi-thumb';
            const img = document.createElement('img');
            const reader = new FileReader();
            reader.onload = e => img.src = e.target.result;
            reader.readAsDataURL(file);
            thumb.appendChild(img);
            // tombol hapus per-thumbnail
            const rm = document.createElement('button');
            rm.className = 'rm-btn';
            rm.type = 'button';
            rm.innerHTML = '<i class="fas fa-times"></i>';
            rm.addEventListener('click', () => {
                selectedFiles.splice(i, 1);
                syncInput();
                updateUI();
            });
            thumb.appendChild(rm);
            previewGrid.appendChild(thumb);
        });
        // "+N lebih" chip jika >9
        if (count > 9) {
            const more = document.createElement('div');
            more.className = 'multi-thumb';
            more.style.background = 'var(--primary)';
            more.innerHTML = `<div style="display:flex;align-items:center;justify-content:center;height:100%;color:white;font-weight:700;font-size:.9rem">+${count-9}</div>`;
            previewGrid.appendChild(more);
        }

        submitBtn.innerHTML = count > 1
            ? `<i class="fas fa-upload"></i> Upload ${count} Foto`
            : `<i class="fas fa-upload"></i> Upload Foto`;
    }

    function syncInput() {
        // Sinkronkan selectedFiles ke input[type=file] via DataTransfer
        const dt = new DataTransfer();
        selectedFiles.forEach(f => dt.items.add(f));
        inputMulti.files = dt.files;
    }

    function addFiles(newFiles) {
        Array.from(newFiles).forEach(f => {
            // Hindari duplikat berdasarkan nama+ukuran
            const dup = selectedFiles.some(x => x.name === f.name && x.size === f.size);
            if (!dup) selectedFiles.push(f);
        });
        syncInput();
        updateUI();
    }

    inputMulti.addEventListener('change', () => addFiles(inputMulti.files));

    // Drag & drop
    dropZone.addEventListener('dragover',  e => { e.preventDefault(); dropZone.classList.add('drag-over'); });
    dropZone.addEventListener('dragleave', ()  => dropZone.classList.remove('drag-over'));
    dropZone.addEventListener('drop', e => {
        e.preventDefault();
        dropZone.classList.remove('drag-over');
        addFiles(e.dataTransfer.files);
    });

    // Clear all
    clearBtn.addEventListener('click', () => {
        selectedFiles = [];
        syncInput();
        updateUI();
    });
}
</script>

<?php require_once 'includes/admin-footer.php'; ?>
