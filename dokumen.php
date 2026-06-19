<?php
require_once 'includes/config.php';
$db     = getDB();
$profil = getProfil();
$pageTitle  = 'Download Dokumen';
$activePage = 'dokumen';
$dokumen    = $db->query("SELECT * FROM dokumen ORDER BY created_at DESC")->fetchAll();

// Handle download - aman dari path traversal
if (isset($_GET['download'])) {
    $id   = (int)$_GET['download'];
    $stmt = $db->prepare("SELECT * FROM dokumen WHERE id = ?");
    $stmt->execute([$id]);
    $doc = $stmt->fetch();

    if ($doc) {
        // Sanitasi nama file - hanya basename, cegah path traversal
        $safeFile = basename($doc['file']);
        $filePath = UPLOAD_PATH . 'dokumen/' . $safeFile;

        if (file_exists($filePath) && is_file($filePath)) {
            // Tambah counter download
            $db->prepare("UPDATE dokumen SET downloads = downloads + 1 WHERE id = ?")->execute([$id]);

            // Deteksi MIME type
            $mime = mime_content_type($filePath) ?: 'application/octet-stream';

            // Nama unduhan yang aman
            $downloadName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $doc['nama']) . '.' . pathinfo($safeFile, PATHINFO_EXTENSION);

            header('Content-Type: ' . $mime);
            header('Content-Disposition: attachment; filename="' . $downloadName . '"');
            header('Content-Length: ' . filesize($filePath));
            header('Cache-Control: no-cache, must-revalidate');
            header('Pragma: no-cache');
            ob_clean();
            flush();
            readfile($filePath);
            exit;
        } else {
            $_SESSION['flash'] = ['type'=>'danger','msg'=>'File tidak ditemukan di server.'];
        }
    }
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container">
        <h1 class="page-hero-title">Download Dokumen</h1>
        <div class="breadcrumb">
            <a href="index.php">Beranda</a>
            <i class="fas fa-chevron-right"></i>
            <span>Dokumen</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-badge"><i class="fas fa-folder-open"></i> Transparansi</div>
            <h2 class="section-title">Dokumen Publik</h2>
            <p class="section-desc">Dokumen resmi pemerintah desa yang tersedia untuk diunduh masyarakat</p>
            <div class="divider"></div>
        </div>

        <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] ?>" style="margin-bottom:24px">
            <i class="fas fa-exclamation-circle"></i> <?= clean($flash['msg']) ?>
        </div>
        <?php endif; ?>

        <?php if (empty($dokumen)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Belum ada dokumen yang tersedia.
        </div>
        <?php else: ?>

        <!-- Filter Kategori -->
        <?php
        $kategoriList = array_unique(array_column($dokumen, 'kategori'));
        sort($kategoriList);
        ?>
        <?php if (count($kategoriList) > 1): ?>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:28px">
            <button class="btn btn-sm btn-primary dok-filter-btn" data-cat="all">Semua</button>
            <?php foreach ($kategoriList as $kat): ?>
            <button class="btn btn-sm btn-outline dok-filter-btn" data-cat="<?= clean($kat) ?>">
                <?= clean($kat) ?>
            </button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="dokumen-grid">
            <?php foreach ($dokumen as $doc):
                $ext   = strtolower(pathinfo($doc['file'], PATHINFO_EXTENSION));
                $icons = ['pdf'=>'fa-file-pdf','doc'=>'fa-file-word','docx'=>'fa-file-word',
                          'xls'=>'fa-file-excel','xlsx'=>'fa-file-excel','ppt'=>'fa-file-powerpoint','pptx'=>'fa-file-powerpoint'];
                $colors= ['pdf'=>'#dc2626','doc'=>'#2563a8','docx'=>'#2563a8',
                          'xls'=>'#16a34a','xlsx'=>'#16a34a','ppt'=>'#ea580c','pptx'=>'#ea580c'];
                $icon  = $icons[$ext] ?? 'fa-file';
                $color = $colors[$ext] ?? '#475569';
                $fileExist = file_exists(UPLOAD_PATH . 'dokumen/' . basename($doc['file']));
            ?>
            <div class="dokumen-item dok-filter-item" data-cat="<?= clean($doc['kategori']) ?>">
                <div class="dokumen-icon" style="background:<?= $color ?>1a;color:<?= $color ?>">
                    <i class="fas <?= $icon ?>"></i>
                </div>
                <div class="dokumen-info">
                    <div class="dokumen-name"><?= clean($doc['nama']) ?></div>
                    <div class="dokumen-meta">
                        <span><i class="fas fa-tag"></i> <?= clean($doc['kategori']) ?></span>
                        <?php if ($doc['ukuran']): ?>
                        <span><i class="fas fa-hdd"></i> <?= clean($doc['ukuran']) ?></span>
                        <?php endif; ?>
                        <span><i class="fas fa-download"></i> <?= number_format($doc['downloads']) ?> unduhan</span>
                        <span><i class="fas fa-calendar"></i> <?= formatTanggal($doc['created_at']) ?></span>
                    </div>
                    <?php if ($doc['deskripsi']): ?>
                    <div style="font-size:.8rem;color:var(--text-muted);margin-top:5px">
                        <?= clean($doc['deskripsi']) ?>
                    </div>
                    <?php endif; ?>
                    <?php if (!$fileExist): ?>
                    <div style="font-size:.75rem;color:#dc2626;margin-top:4px">
                        <i class="fas fa-exclamation-triangle"></i> File belum diupload
                    </div>
                    <?php endif; ?>
                </div>
                <div class="dokumen-download">
                    <?php if ($fileExist): ?>
                    <a href="?download=<?= $doc['id'] ?>" class="btn btn-accent btn-sm">
                        <i class="fas fa-download"></i> Unduh
                    </a>
                    <?php else: ?>
                    <button class="btn btn-sm" style="background:var(--gray-200);color:var(--gray-400);cursor:not-allowed" disabled>
                        <i class="fas fa-times"></i> Tidak Tersedia
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<button class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></button>

<script>
// Filter dokumen
document.querySelectorAll('.dok-filter-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.dok-filter-btn').forEach(b => {
            b.classList.remove('btn-primary');
            b.classList.add('btn-outline');
        });
        this.classList.add('btn-primary');
        this.classList.remove('btn-outline');
        const cat = this.dataset.cat;
        document.querySelectorAll('.dok-filter-item').forEach(item => {
            item.style.display = (cat === 'all' || item.dataset.cat === cat) ? 'flex' : 'none';
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
