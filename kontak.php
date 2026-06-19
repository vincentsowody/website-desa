<?php
require_once 'includes/config.php';
$db = getDB();
$profil = getProfil();
$pageTitle = 'Kontak';
$activePage = 'kontak';

// AJAX handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {
    header('Content-Type: application/json');

    // Verifikasi CSRF
    $csrfOk = hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '');
    if (!$csrfOk) {
        echo json_encode(['success' => false, 'message' => 'Token keamanan tidak valid.']);
        exit;
    }

    $nama    = trim($_POST['nama'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $subjek  = trim($_POST['subjek'] ?? '');
    $pesan   = trim($_POST['pesan'] ?? '');

    // Validasi
    if (!$nama || !$pesan) {
        echo json_encode(['success' => false, 'message' => 'Nama dan pesan wajib diisi.']);
        exit;
    }
    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Format email tidak valid.']);
        exit;
    }
    if (mb_strlen($pesan) > 2000) {
        echo json_encode(['success' => false, 'message' => 'Pesan terlalu panjang (maks 2000 karakter).']);
        exit;
    }

    try {
        $stmt = $db->prepare("INSERT INTO pesan_kontak (nama, email, telepon, subjek, pesan) VALUES (?,?,?,?,?)");
        $stmt->execute([$nama, $email, $telepon, $subjek, $pesan]);
        echo json_encode(['success' => true, 'message' => 'Pesan Anda berhasil dikirim. Kami akan segera menghubungi Anda.']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Gagal mengirim pesan. Silakan coba lagi.']);
    }
    exit;
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container">
        <h1 class="page-hero-title">Hubungi Kami</h1>
        <div class="breadcrumb"><a href="index.php">Beranda</a> <i class="fas fa-chevron-right"></i> <span>Kontak</span></div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="kontak-grid">
            <!-- INFO KONTAK -->
            <div>
                <div class="section-badge"><i class="fas fa-headset"></i> Layanan</div>
                <h2 class="section-title" style="text-align:left;margin:12px 0 24px">Informasi Kontak</h2>
                <div class="kontak-info-list">
                    <div class="kontak-info-item">
                        <div class="kontak-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="kontak-info-text">
                            <strong>Alamat Kantor</strong>
                            <span><?= clean($profil['alamat'] ?? '-') ?></span>
                        </div>
                    </div>
                    <div class="kontak-info-item">
                        <div class="kontak-info-icon"><i class="fas fa-phone"></i></div>
                        <div class="kontak-info-text">
                            <strong>Telepon</strong>
                            <span><?= clean($profil['telepon'] ?? '-') ?></span>
                        </div>
                    </div>
                    <div class="kontak-info-item">
                        <div class="kontak-info-icon"><i class="fas fa-envelope"></i></div>
                        <div class="kontak-info-text">
                            <strong>Email</strong>
                            <span><?= clean($profil['email'] ?? '-') ?></span>
                        </div>
                    </div>
                    <div class="kontak-info-item">
                        <div class="kontak-info-icon"><i class="fas fa-clock"></i></div>
                        <div class="kontak-info-text">
                            <strong>Jam Pelayanan</strong>
                            <span>Senin – Jumat: 08.00 – 15.00 WIB<br>Sabtu – Minggu: Libur</span>
                        </div>
                    </div>
                </div>

                <?php $maps = getSetting('google_maps_embed'); if ($maps): ?>
                <div style="margin-top:32px;border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow)">
                    <?= $maps ?>
                </div>
                <?php else: ?>
                <div style="margin-top:32px;background:var(--gray-100);border-radius:var(--radius-lg);padding:40px;text-align:center;color:var(--text-muted)">
                    <i class="fas fa-map" style="font-size:2.5rem;margin-bottom:12px;color:var(--gray-400)"></i>
                    <p style="font-size:.88rem">Embed Google Maps dapat dikonfigurasi melalui halaman admin.</p>
                </div>
                <?php endif; ?>
            </div>

            <!-- FORM KONTAK -->
            <div class="card" style="padding:36px">
                <h3 style="font-family:'Merriweather',serif;font-size:1.2rem;color:var(--primary-dark);margin-bottom:24px">Kirim Pesan</h3>
                <div id="formAlert" class="alert" style="display:none"></div>
                <form id="kontakForm" action="kontak.php" method="POST">
                    <input type="hidden" name="ajax" value="1">
                    <?= csrfField() ?>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap *</label>
                            <input type="text" name="nama" class="form-control" placeholder="Nama Anda" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="tel" name="telepon" class="form-control" placeholder="08xx-xxxx-xxxx">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="email@domain.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subjek</label>
                        <input type="text" name="subjek" class="form-control" placeholder="Topik pesan">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pesan *</label>
                        <textarea name="pesan" class="form-control" rows="5" placeholder="Tuliskan pesan, pertanyaan, atau aspirasi Anda..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%"><i class="fas fa-paper-plane"></i> Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</section>

<button class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></button>
<?php require_once 'includes/footer.php'; ?>
