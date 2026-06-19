<?php
require_once 'includes/config.php';
http_response_code(403);
$pageTitle  = 'Akses Ditolak';
$activePage = '';
?>
<?php require_once 'includes/header.php'; ?>
<section style="min-height:65vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:60px 20px">
    <div>
        <div style="font-size:8rem;font-weight:900;color:var(--gray-200);line-height:1;font-family:'Merriweather',serif">403</div>
        <div style="width:60px;height:4px;background:linear-gradient(90deg,var(--primary),var(--accent));border-radius:2px;margin:10px auto 24px"></div>
        <h1 style="font-family:'Merriweather',serif;font-size:1.8rem;color:var(--primary-dark);margin-bottom:14px">Akses Ditolak</h1>
        <p style="color:var(--text-muted);max-width:400px;margin:0 auto 32px">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
        <a href="<?= BASE_URL ?>" class="btn btn-primary"><i class="fas fa-home"></i> Kembali ke Beranda</a>
    </div>
</section>
<button class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></button>
<?php require_once 'includes/footer.php'; ?>
