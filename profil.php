<?php
require_once 'includes/config.php';
$db = getDB();
$profil = getProfil();
$pageTitle = 'Profil Desa';
$activePage = 'profil';
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container">
        <h1 class="page-hero-title">Profil Desa <?= clean($profil['nama_desa'] ?? '') ?></h1>
        <div class="breadcrumb">
            <a href="index.php">Beranda</a>
            <i class="fas fa-chevron-right"></i>
            <span>Profil Desa</span>
        </div>
    </div>
</div>

<!-- ══ HERO IDENTITAS ════════════════════════════════════════════ -->
<section class="section" style="padding-top:56px;padding-bottom:0">
    <div class="container">
        <div class="profil-hero-card">

            <!-- Logo + nama -->
            <div class="profil-hero-left">
                <!-- Logo bulat -->
                <div class="profil-logo-wrap" onclick="openLightbox('<?= !empty($profil['logo']) ? UPLOAD_URL.'profil/'.clean($profil['logo']) : '' ?>','Logo Desa <?= clean($profil['nama_desa']??'') ?>')"
                     title="Klik untuk memperbesar logo">
                    <?php if (!empty($profil['logo']) && file_exists(UPLOAD_PATH.'profil/'.$profil['logo'])): ?>
                        <img src="<?= UPLOAD_URL ?>profil/<?= clean($profil['logo']) ?>"
                             alt="Logo <?= clean($profil['nama_desa']??'') ?>"
                             class="profil-logo-img">
                        <div class="profil-logo-zoom"><i class="fas fa-search-plus"></i></div>
                    <?php else: ?>
                        <div class="profil-logo-placeholder">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="profil-hero-name">
                    <span class="profil-label">Pemerintah Desa</span>
                    <h2><?= clean($profil['nama_desa'] ?? 'Nama Desa') ?></h2>
                    <p>Kec. <?= clean($profil['kecamatan']??'-') ?> &bull;
                       Kab. <?= clean($profil['kabupaten']??'-') ?> &bull;
                       <?= clean($profil['provinsi']??'-') ?>
                    </p>
                </div>
            </div>

            <!-- Statistik cepat -->
            <div class="profil-hero-stats">
                <?php foreach ([
                    ['fas fa-users','Penduduk',$profil['jumlah_penduduk']??'-'],
                    ['fas fa-home','KK',$profil['jumlah_kk']??'-'],
                    ['fas fa-map','Luas Wilayah',$profil['luas_wilayah']??'-'],
                ] as [$ico,$lbl,$val]): ?>
                <div class="profil-stat">
                    <i class="<?= $ico ?>"></i>
                    <div>
                        <strong><?= clean($val) ?></strong>
                        <span><?= $lbl ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ══ FOTO KANTOR DESA (Full-width showcase) ═══════════════════ -->
<?php
$hasBalai = !empty($profil['foto_balai']) && file_exists(UPLOAD_PATH.'profil/'.$profil['foto_balai']);
?>
<section style="padding:40px 0 0">
    <div class="container">
        <div class="section-badge" style="justify-content:center"><i class="fas fa-landmark"></i> Kantor/Balai Desa</div>
        <h2 class="section-title" style="text-align:center;margin-bottom:24px">
            Kantor Desa <?= clean($profil['nama_desa'] ?? '') ?>
        </h2>

        <div class="balai-showcase"
             onclick="openLightbox('<?= $hasBalai ? UPLOAD_URL.'profil/'.clean($profil['foto_balai']) : '' ?>','Kantor/Balai Desa <?= clean($profil['nama_desa']??'') ?>')"
             title="Klik untuk memperbesar foto">
            <?php if ($hasBalai): ?>
                <img src="<?= UPLOAD_URL ?>profil/<?= clean($profil['foto_balai']) ?>"
                     alt="Kantor Desa <?= clean($profil['nama_desa']??'') ?>"
                     class="balai-img">
                <div class="balai-overlay">
                    <div class="balai-overlay-content">
                        <i class="fas fa-expand-alt" style="font-size:1.6rem;margin-bottom:8px"></i>
                        <p style="font-size:.9rem;font-weight:600">Lihat Foto Penuh</p>
                    </div>
                </div>
                <div class="balai-badge">
                    <i class="fas fa-landmark"></i>
                    Kantor Desa <?= clean($profil['nama_desa'] ?? '') ?>
                </div>
            <?php else: ?>
                <div class="balai-placeholder">
                    <i class="fas fa-landmark"></i>
                    <p>Foto Kantor/Balai Desa belum tersedia</p>
                    <span>Administrator dapat mengunggah foto melalui panel admin</span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ══ IDENTITAS + TABEL ════════════════════════════════════════ -->
<section class="section" style="padding-top:56px">
    <div class="container">
        <div style="display:grid;grid-template-columns:2fr 1fr;gap:48px;align-items:start">
            <div>
                <div class="section-badge"><i class="fas fa-map-marker-alt"></i> Identitas Desa</div>
                <h2 class="section-title" style="text-align:left;margin-top:10px">
                    Desa <?= clean($profil['nama_desa'] ?? '') ?>
                </h2>
                <table style="width:100%;border-collapse:collapse;margin-top:20px;font-size:.9rem">
                    <?php $rows = [
                        ['Nama Desa', $profil['nama_desa']],
                        ['Kecamatan', $profil['kecamatan']],
                        ['Kabupaten/Kota', $profil['kabupaten']],
                        ['Provinsi', $profil['provinsi']],
                        ['Kode Pos', $profil['kode_pos']],
                        ['Alamat', $profil['alamat']],
                        ['Telepon', $profil['telepon']],
                        ['Email', $profil['email']],
                        ['Luas Wilayah', $profil['luas_wilayah']],
                        ['Jumlah Penduduk', $profil['jumlah_penduduk']],
                        ['Jumlah KK', $profil['jumlah_kk']],
                    ]; ?>
                    <?php foreach ($rows as $i => [$label, $value]): ?>
                    <tr style="border-bottom:1px solid var(--gray-200)">
                        <td style="padding:10px 0;width:40%;font-weight:600;color:var(--primary-dark)"><?= $label ?></td>
                        <td style="color:var(--text-muted)"><?= clean($value ?? '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>

            <!-- Kartu kepala desa (opsional placeholder) -->
            <div style="background:var(--gray-50);border-radius:var(--radius-xl);padding:28px;text-align:center;border:1px solid var(--gray-200)">
                <div style="width:80px;height:80px;border-radius:50%;background:var(--primary);
                            display:flex;align-items:center;justify-content:center;
                            margin:0 auto 14px;color:white;font-size:2rem">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;
                            letter-spacing:.06em;color:var(--secondary);margin-bottom:4px">
                    Kepala Desa
                </div>
                <h3 style="font-family:var(--font-heading);font-size:1.05rem;color:var(--primary-dark);margin-bottom:8px">
                    <?= clean($profil['nama_kepala_desa'] ?? 'Kepala Desa') ?>
                </h3>
                <div style="width:40px;height:2px;background:var(--secondary);margin:0 auto 12px;border-radius:2px"></div>
                <p style="font-size:.8rem;color:var(--text-muted);line-height:1.6">
                    Memimpin desa dengan penuh amanah dan dedikasi untuk kemajuan masyarakat.
                </p>
            </div>
        </div>

        <!-- SEJARAH -->
        <div id="sejarah" style="margin-top:64px;margin-bottom:64px;scroll-margin-top:80px">
            <div class="section-header" style="text-align:left">
                <div class="section-badge"><i class="fas fa-history"></i> Historis</div>
                <h2 class="section-title" style="text-align:left">Sejarah Desa</h2>
            </div>
            <div class="post-content"
                 style="background:var(--gray-50);padding:32px;border-radius:var(--radius-lg);border-left:4px solid var(--primary)">
                <p><?= nl2br(clean($profil['sejarah'] ?? 'Sejarah desa belum tersedia.')) ?></p>
            </div>
        </div>

        <!-- VISI MISI -->
        <div id="visi-misi" style="scroll-margin-top:80px;margin-bottom:56px">
            <div class="section-header" style="text-align:left">
                <div class="section-badge"><i class="fas fa-bullseye"></i> Arah Pembangunan</div>
                <h2 class="section-title" style="text-align:left">Visi & Misi</h2>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1.5fr;gap:28px;margin-top:20px">
                <div style="background:linear-gradient(135deg,var(--primary-dark),var(--primary));
                            border-radius:var(--radius-lg);padding:32px;color:white">
                    <div style="font-size:.78rem;font-weight:700;text-transform:uppercase;
                                letter-spacing:1.5px;color:rgba(255,255,255,.7);margin-bottom:16px">
                        <i class="fas fa-eye"></i> Visi
                    </div>
                    <p style="font-family:'Merriweather',serif;font-size:1rem;line-height:1.7;font-style:italic">
                        "<?= clean($profil['visi'] ?? '') ?>"
                    </p>
                </div>
                <div style="background:var(--gray-50);border-radius:var(--radius-lg);padding:32px">
                    <div style="font-size:.78rem;font-weight:700;text-transform:uppercase;
                                letter-spacing:1.5px;color:var(--accent);margin-bottom:16px">
                        <i class="fas fa-tasks"></i> Misi
                    </div>
                    <?php $misiLines = array_filter(explode("\n", $profil['misi'] ?? '')); ?>
                    <ol style="padding-left:20px;display:flex;flex-direction:column;gap:10px">
                        <?php foreach ($misiLines as $m): ?>
                        <?php $m = ltrim(trim($m), '0123456789. '); if (!$m) continue; ?>
                        <li style="font-size:.88rem;color:var(--text-muted);line-height:1.6">
                            <?= clean($m) ?>
                        </li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══ LIGHTBOX MODAL ═══════════════════════════════════════════ -->
<div id="profilLightbox"
     style="display:none;position:fixed;inset:0;z-index:9999;
            background:rgba(0,0,0,.92);backdrop-filter:blur(8px);
            align-items:center;justify-content:center;flex-direction:column;gap:16px;
            cursor:zoom-out"
     onclick="closeLightbox()">
    <button style="position:fixed;top:20px;right:20px;width:44px;height:44px;border-radius:50%;
                   background:rgba(255,255,255,.15);border:none;color:white;font-size:1.2rem;
                   cursor:pointer;display:flex;align-items:center;justify-content:center;z-index:10001">
        <i class="fas fa-times"></i>
    </button>
    <img id="lightboxImg" src="" alt=""
         style="max-width:92vw;max-height:85vh;border-radius:12px;
                box-shadow:0 24px 80px rgba(0,0,0,.6);object-fit:contain;cursor:default"
         onclick="event.stopPropagation()">
    <div id="lightboxCaption"
         style="color:rgba(255,255,255,.85);font-size:.9rem;font-weight:600;
                background:rgba(0,0,0,.45);padding:8px 24px;border-radius:999px"></div>
</div>

<!-- ══ CSS lokal ═════════════════════════════════════════════════ -->
<style>
/* Hero card profil */
.profil-hero-card {
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
    border-radius: var(--radius-xl);
    padding: 32px 36px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
    box-shadow: var(--shadow-lg);
}
.profil-hero-left { display:flex; align-items:center; gap:20px; }
.profil-logo-wrap {
    position:relative;
    width:96px; height:96px;
    border-radius:50%;
    cursor:pointer;
    flex-shrink:0;
}
.profil-logo-img {
    width:100%; height:100%;
    border-radius:50%;
    object-fit:contain;
    background:white;
    padding:8px;
    border:3px solid rgba(255,255,255,.4);
    box-shadow:0 4px 16px rgba(0,0,0,.3);
    transition:transform .25s,box-shadow .25s;
}
.profil-logo-wrap:hover .profil-logo-img {
    transform:scale(1.06);
    box-shadow:0 8px 28px rgba(0,0,0,.4);
}
.profil-logo-zoom {
    position:absolute; bottom:0; right:0;
    width:28px; height:28px; border-radius:50%;
    background:var(--secondary);
    display:flex;align-items:center;justify-content:center;
    color:white; font-size:.65rem;
    box-shadow:0 2px 8px rgba(0,0,0,.3);
    pointer-events:none;
}
.profil-logo-placeholder {
    width:100%; height:100%; border-radius:50%;
    background:rgba(255,255,255,.15);
    display:flex;align-items:center;justify-content:center;
    color:rgba(255,255,255,.5); font-size:2.5rem;
    border:3px dashed rgba(255,255,255,.3);
}
.profil-hero-name .profil-label {
    display:block;font-size:.7rem;font-weight:700;
    text-transform:uppercase;letter-spacing:.08em;
    color:rgba(255,255,255,.6); margin-bottom:4px;
}
.profil-hero-name h2 {
    font-family:var(--font-heading);
    font-size:clamp(1.2rem,2.5vw,1.7rem);
    color:white; line-height:1.2; margin-bottom:6px;
}
.profil-hero-name p { font-size:.82rem; color:rgba(255,255,255,.65); }
.profil-hero-stats { display:flex; gap:20px; flex-wrap:wrap; }
.profil-stat {
    display:flex; align-items:center; gap:12px;
    background:rgba(255,255,255,.1);
    border:1px solid rgba(255,255,255,.15);
    border-radius:var(--radius);
    padding:12px 16px;
}
.profil-stat i { color:var(--secondary); font-size:1.2rem; }
.profil-stat strong { display:block;font-size:1rem;color:white;font-weight:700; }
.profil-stat span  { font-size:.7rem;color:rgba(255,255,255,.6);text-transform:uppercase;letter-spacing:.04em; }

/* Balai showcase */
.balai-showcase {
    position:relative;
    border-radius:var(--radius-xl);
    overflow:hidden;
    aspect-ratio:21/8;
    cursor:zoom-in;
    background:var(--gray-200);
    box-shadow:var(--shadow-lg);
    margin-bottom:8px;
}
.balai-img {
    width:100%; height:100%; object-fit:cover;
    transition:transform .5s ease;
}
.balai-showcase:hover .balai-img { transform:scale(1.03); }
.balai-overlay {
    position:absolute;inset:0;
    background:rgba(15,46,71,.45);
    display:flex;align-items:center;justify-content:center;
    opacity:0;transition:opacity .25s;
}
.balai-showcase:hover .balai-overlay { opacity:1; }
.balai-overlay-content { color:white; text-align:center; }
.balai-badge {
    position:absolute;bottom:16px;left:16px;
    background:rgba(0,0,0,.55);backdrop-filter:blur(6px);
    color:white;padding:8px 16px;border-radius:999px;
    font-size:.8rem;font-weight:600;
    display:flex;align-items:center;gap:8px;
}
.balai-badge i { color:var(--secondary); }
.balai-placeholder {
    width:100%;height:100%;
    display:flex;flex-direction:column;align-items:center;justify-content:center;
    gap:12px;color:#94a3b8;
    background:linear-gradient(135deg,var(--gray-100),var(--gray-200));
}
.balai-placeholder i { font-size:4rem;opacity:.35; }
.balai-placeholder p { font-size:.95rem;font-weight:600; }
.balai-placeholder span { font-size:.78rem;opacity:.7;text-align:center;max-width:320px; }

/* Lightbox */
#profilLightbox.open { display:flex !important; }

@media (max-width:768px) {
    .profil-hero-card { padding:20px; flex-direction:column; align-items:flex-start; }
    .profil-hero-stats { gap:10px; }
    .profil-stat { padding:10px 12px; }
    .balai-showcase { aspect-ratio:4/3; }
}
</style>

<script>
function openLightbox(src, caption) {
    if (!src) return;
    document.getElementById('lightboxImg').src = src;
    document.getElementById('lightboxCaption').textContent = caption || '';
    const lb = document.getElementById('profilLightbox');
    lb.classList.add('open');
    lb.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    const lb = document.getElementById('profilLightbox');
    lb.classList.remove('open');
    lb.style.display = 'none';
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
</script>

<button class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></button>
<?php require_once 'includes/footer.php'; ?>
