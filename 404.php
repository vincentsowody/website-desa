<?php
require_once 'includes/config.php';
http_response_code(404);
$pageTitle  = 'Halaman Tidak Ditemukan';
$activePage = '';
?>
<?php require_once 'includes/header.php'; ?>

<section style="min-height:65vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:60px 20px">
    <div>
        <div style="font-size:8rem;font-weight:900;color:var(--gray-200);line-height:1;margin-bottom:10px;font-family:'Merriweather',serif;
                    text-shadow:0 4px 12px rgba(0,0,0,.06)">404</div>
        <div style="width:60px;height:4px;background:linear-gradient(90deg,var(--primary),var(--accent));border-radius:2px;margin:0 auto 24px"></div>
        <h1 style="font-family:'Merriweather',serif;font-size:1.8rem;color:var(--primary-dark);margin-bottom:14px">
            Halaman Tidak Ditemukan
        </h1>
        <p style="color:var(--text-muted);max-width:420px;margin:0 auto 32px;line-height:1.7">
            Halaman yang Anda cari tidak ada, telah dipindahkan, atau URL yang dimasukkan salah.
        </p>
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a href="<?= BASE_URL ?>" class="btn btn-primary">
                <i class="fas fa-home"></i> Kembali ke Beranda
            </a>
            <a href="<?= BASE_URL ?>berita.php" class="btn btn-outline">
                <i class="fas fa-newspaper"></i> Lihat Berita
            </a>
            <a href="<?= BASE_URL ?>kontak.php" class="btn btn-outline">
                <i class="fas fa-envelope"></i> Hubungi Kami
            </a>
        </div>
    </div>
</section>

<button class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></button>
<?php require_once 'includes/footer.php'; ?>
