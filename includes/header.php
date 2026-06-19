<?php
// includes/header.php
$profil   = getProfil();
$siteName = $profil['nama_desa'] ?? 'Desa';
$siteDesc = $profil['visi']      ?? 'Portal Resmi Pemerintah Desa';

// FIX 10: SITE_NAME dari database, bukan hardcoded
$fullSiteName = 'Desa ' . $siteName;

// Canonical URL
$currentUrl = BASE_URL . ltrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');

// OG Image: gunakan foto balai atau placeholder
$ogImage = BASE_URL . 'assets/images/placeholder.svg';
if (!empty($profil['foto_balai']) && file_exists(UPLOAD_PATH . 'profil/' . $profil['foto_balai'])) {
    $ogImage = UPLOAD_URL . 'profil/' . $profil['foto_balai'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary Meta -->
    <title><?= clean($pageTitle ?? $fullSiteName) ?> | <?= clean($fullSiteName) ?></title>
    <meta name="description" content="<?= clean(truncate($siteDesc, 160)) ?>">
    <meta name="keywords" content="<?= clean($siteName) ?>, <?= clean($profil['kecamatan']??'') ?>, <?= clean($profil['kabupaten']??'') ?>, pemerintah desa, berita desa">
    <meta name="author" content="Pemerintah <?= clean($fullSiteName) ?>">
    <meta name="robots" content="index, follow">

    <!-- FIX 7: Canonical URL -->
    <link rel="canonical" href="<?= clean($currentUrl) ?>">

    <!-- FIX 8: Open Graph (Facebook, WhatsApp) -->
    <meta property="og:type"        content="website">
    <meta property="og:title"       content="<?= clean($pageTitle ?? $fullSiteName) ?>">
    <meta property="og:description" content="<?= clean(truncate($siteDesc, 160)) ?>">
    <meta property="og:url"         content="<?= clean($currentUrl) ?>">
    <meta property="og:image"       content="<?= clean($ogImage) ?>">
    <meta property="og:site_name"   content="<?= clean($fullSiteName) ?>">
    <meta property="og:locale"      content="id_ID">

    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="<?= clean($pageTitle ?? $fullSiteName) ?>">
    <meta name="twitter:description" content="<?= clean(truncate($siteDesc, 160)) ?>">
    <meta name="twitter:image"       content="<?= clean($ogImage) ?>">

    <!-- FIX 6: Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>favicon.svg">
    <link rel="shortcut icon"           href="<?= BASE_URL ?>favicon.svg">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,300;0,400;0,700;0,900;1,400&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    <?= $extraCSS ?? '' ?>
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
    <div class="container topbar-inner">
        <div class="topbar-left">
            <span><i class="fas fa-map-marker-alt"></i> <?= clean($profil['kabupaten'] ?? 'Kabupaten') ?>, <?= clean($profil['provinsi'] ?? 'Provinsi') ?></span>
            <span class="topbar-hide-mobile"><i class="fas fa-phone"></i> <?= clean($profil['telepon'] ?? '') ?></span>
        </div>
        <div class="topbar-right">
            <span class="topbar-hide-mobile"><i class="fas fa-clock"></i> Senin–Jumat: 08.00–15.00 WIB</span>
            <a href="<?= BASE_URL ?>admin/" title="Admin Panel"><i class="fas fa-user-shield"></i> Login</a>
        </div>
    </div>
</div>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
    <div class="container navbar-inner">

        <!-- BRAND -->
        <a href="<?= BASE_URL ?>" class="navbar-brand">
            <?php if (!empty($profil['logo']) && file_exists(UPLOAD_PATH . 'profil/' . $profil['logo'])): ?>
                <img src="<?= UPLOAD_URL ?>profil/<?= clean($profil['logo']) ?>" alt="Logo <?= clean($siteName) ?>" class="brand-logo">
            <?php else: ?>
                <div class="brand-icon"><i class="fas fa-landmark"></i></div>
            <?php endif; ?>
            <div class="brand-text">
                <span class="brand-name"><?= clean($fullSiteName) ?></span>
                <span class="brand-sub"><?= clean($profil['kecamatan'] ?? '') ?> &middot; <?= clean($profil['kabupaten'] ?? '') ?></span>
            </div>
        </a>

        <!-- SEARCH (desktop) -->
        <form action="<?= BASE_URL ?>search.php" method="GET" class="navbar-search" role="search">
            <input type="text" name="q" class="navbar-search-input"
                   placeholder="Cari berita, dokumen..."
                   value="<?= clean($_GET['q'] ?? '') ?>"
                   aria-label="Cari">
            <button type="submit" class="navbar-search-btn" aria-label="Cari">
                <i class="fas fa-search"></i>
            </button>
        </form>

        <!-- TOGGLE (mobile) -->
        <div class="navbar-actions">
            <button class="navbar-search-toggle" id="searchToggle" aria-label="Buka pencarian">
                <i class="fas fa-search"></i>
            </button>
            <button class="navbar-toggle" id="navToggle" aria-label="Buka menu">
                <span></span><span></span><span></span>
            </button>
        </div>

        <!-- MENU -->
        <ul class="navbar-menu" id="navMenu" role="navigation">
            <li>
                <a href="<?= BASE_URL ?>" class="nav-link <?= ($activePage ?? '') === 'beranda' ? 'active' : '' ?>">
                    <i class="fas fa-home nav-icon-mobile"></i> Beranda
                </a>
            </li>
            <li class="has-dropdown">
                <a href="<?= BASE_URL ?>profil.php" class="nav-link <?= ($activePage ?? '') === 'profil' ? 'active' : '' ?>">
                    <i class="fas fa-building nav-icon-mobile"></i> Profil
                    <i class="fas fa-chevron-down dropdown-arrow"></i>
                </a>
                <ul class="dropdown">
                    <li><a href="<?= BASE_URL ?>profil.php#sejarah"><i class="fas fa-history"></i> Sejarah Desa</a></li>
                    <li><a href="<?= BASE_URL ?>profil.php#visi-misi"><i class="fas fa-bullseye"></i> Visi &amp; Misi</a></li>
                    <li><a href="<?= BASE_URL ?>struktur.php"><i class="fas fa-sitemap"></i> Struktur Organisasi</a></li>
                </ul>
            </li>
            <li>
                <a href="<?= BASE_URL ?>berita.php" class="nav-link <?= ($activePage ?? '') === 'berita' ? 'active' : '' ?>">
                    <i class="fas fa-newspaper nav-icon-mobile"></i> Berita
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>galeri.php" class="nav-link <?= ($activePage ?? '') === 'galeri' ? 'active' : '' ?>">
                    <i class="fas fa-images nav-icon-mobile"></i> Galeri
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>dokumen.php" class="nav-link <?= ($activePage ?? '') === 'dokumen' ? 'active' : '' ?>">
                    <i class="fas fa-file-alt nav-icon-mobile"></i> Dokumen
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>kontak.php" class="nav-link <?= ($activePage ?? '') === 'kontak' ? 'active' : '' ?>">
                    <i class="fas fa-envelope nav-icon-mobile"></i> Kontak
                </a>
            </li>
            <!-- Search row (mobile) -->
            <li class="navbar-search-mobile" id="searchMobileRow" style="display:none">
                <form action="<?= BASE_URL ?>search.php" method="GET" style="padding:8px 12px">
                    <div style="display:flex;border:1.5px solid var(--gray-200);border-radius:8px;overflow:hidden">
                        <input type="text" name="q" placeholder="Cari..."
                               style="flex:1;padding:9px 12px;border:none;font-family:inherit;font-size:.85rem;outline:none">
                        <button type="submit" style="padding:9px 14px;background:var(--primary);color:white;border:none;cursor:pointer">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </li>
        </ul>
    </div>
</nav>
