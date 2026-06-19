<?php
// admin/includes/admin-header.php
requireAdmin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= clean($adminTitle ?? 'Dashboard') ?> | Admin Desa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root{
          --primary:#1b5e20;--primary-dark:#0a3d0e;--primary-light:#2e7d32;
          --accent:#f57f17;--gold:#ffb300;
          --sidebar-w:260px;--topbar-h:64px;
          --radius:10px;--shadow:0 2px 12px rgba(27,94,32,.1);
          --gray-50:#fafaf7;--gray-100:#f3f4f0;--gray-200:#e2e5de;
          --gray-400:#9aa396;--gray-600:#4a5e46;--text:#1a2018;
        }
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Lato',sans-serif;background:var(--gray-50);color:var(--text);display:flex;min-height:100vh;overflow-x:hidden}
        a{text-decoration:none;color:inherit}
        img{max-width:100%}

        /* ─── SIDEBAR ─── */
        .sidebar{
          width:var(--sidebar-w);background:var(--primary-dark);
          min-height:100vh;position:fixed;left:0;top:0;bottom:0;
          z-index:200;display:flex;flex-direction:column;
          overflow-y:auto;transition:transform .3s ease;
        }
        .sidebar-brand{
          padding:20px 20px 16px;border-bottom:1px solid rgba(255,255,255,.08);
          display:flex;align-items:center;gap:12px;
        }
        .sidebar-icon{
          width:42px;height:42px;background:rgba(255,255,255,.1);border-radius:10px;
          display:flex;align-items:center;justify-content:center;color:white;font-size:1.1rem;flex-shrink:0;
        }
        .sidebar-brand-text .name{display:block;font-weight:800;font-size:.9rem;color:white;line-height:1.2}
        .sidebar-brand-text .sub{display:block;font-size:.7rem;color:rgba(255,255,255,.5)}
        .sidebar-nav{padding:16px 12px;flex:1}
        .nav-group-label{
          font-size:.65rem;font-weight:700;text-transform:uppercase;
          letter-spacing:1.5px;color:rgba(255,255,255,.35);
          padding:10px 12px 4px;display:block;
        }
        .nav-item{
          display:flex;align-items:center;gap:10px;padding:10px 12px;
          border-radius:8px;color:rgba(255,255,255,.7);font-size:.84rem;
          font-weight:500;transition:.2s;margin-bottom:2px;cursor:pointer;
        }
        .nav-item:hover{background:rgba(255,255,255,.08);color:white}
        .nav-item.active{background:rgba(255,255,255,.14);color:white;font-weight:700}
        .nav-item i{width:18px;text-align:center;font-size:.85rem;flex-shrink:0}
        .nav-badge{
          margin-left:auto;background:rgba(220,38,38,.85);color:white;
          font-size:.65rem;padding:2px 7px;border-radius:50px;font-weight:700;
        }
        .sidebar-divider{height:1px;background:rgba(255,255,255,.07);margin:8px 12px}
        .sidebar-user{
          padding:16px 20px;border-top:1px solid rgba(255,255,255,.08);
          display:flex;align-items:center;gap:10px;
        }
        .user-avatar{
          width:36px;height:36px;border-radius:10px;
          background:rgba(255,255,255,.12);display:flex;align-items:center;
          justify-content:center;color:white;font-size:.9rem;flex-shrink:0;
        }
        .user-name{font-size:.82rem;font-weight:700;color:white;display:block;line-height:1.2}
        .user-role{font-size:.7rem;color:rgba(255,255,255,.5)}
        .user-logout{margin-left:auto;color:rgba(255,255,255,.4);font-size:.85rem;transition:.2s}
        .user-logout:hover{color:#ff6b6b}

        /* ─── MAIN ─── */
        .main-content{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;min-height:100vh;transition:margin-left .3s}
        .admin-topbar{
          height:var(--topbar-h);background:white;border-bottom:1px solid var(--gray-200);
          display:flex;align-items:center;padding:0 24px;gap:14px;
          position:sticky;top:0;z-index:100;box-shadow:var(--shadow);
        }
        .sidebar-mobile-toggle{
          display:none;background:none;border:none;cursor:pointer;
          padding:8px;color:var(--text);font-size:1.1rem;border-radius:8px;
          transition:.2s;flex-shrink:0;
        }
        .sidebar-mobile-toggle:hover{background:var(--gray-100)}
        .admin-topbar h1{font-size:1.05rem;font-weight:700;color:var(--primary-dark);white-space:nowrap}
        .topbar-actions{margin-left:auto;display:flex;align-items:center;gap:10px}
        .admin-page-content{padding:24px;flex:1}

        /* ─── STAT CARDS ─── */
        .stat-cards{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:24px}
        .stat-card{
          background:white;border-radius:var(--radius);padding:20px;
          box-shadow:var(--shadow);border:1px solid var(--gray-200);
          display:flex;align-items:center;gap:16px;transition:.2s;
        }
        .stat-card:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,0,0,.1)}
        .stat-card-icon{width:52px;height:52px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0}
        .stat-card-num{font-size:1.55rem;font-weight:800;color:var(--primary-dark);line-height:1;margin-bottom:3px}
        .stat-card-label{font-size:.77rem;color:var(--gray-600);font-weight:500}

        /* ─── CARD ─── */
        .admin-card{background:white;border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;border:1px solid var(--gray-200)}
        .admin-card-header{
          padding:16px 20px;border-bottom:1px solid var(--gray-200);
          display:flex;align-items:center;justify-content:space-between;gap:10px;
        }
        .admin-card-header h3{font-size:.93rem;font-weight:700;color:var(--primary-dark)}
        .admin-card-body{padding:20px}

        /* ─── TABLE ─── */
        .admin-table{width:100%;border-collapse:collapse;font-size:.85rem}
        .admin-table th{
          padding:11px 14px;background:var(--gray-50);border-bottom:2px solid var(--gray-200);
          font-weight:700;color:var(--primary-dark);text-align:left;
          font-size:.76rem;text-transform:uppercase;letter-spacing:.5px;white-space:nowrap;
        }
        .admin-table td{padding:11px 14px;border-bottom:1px solid var(--gray-200);color:var(--gray-600);vertical-align:middle}
        .admin-table tr:last-child td{border-bottom:none}
        .admin-table tr:hover td{background:var(--gray-50)}

        /* ─── FORM ─── */
        .form-group{margin-bottom:16px}
        .form-label{display:block;font-size:.83rem;font-weight:600;color:var(--text);margin-bottom:5px}
        .form-control{
          width:100%;padding:10px 13px;border:1.5px solid var(--gray-200);
          border-radius:8px;font-family:'Lato',sans-serif;
          font-size:.87rem;color:var(--text);transition:.2s;background:white;
        }
        .form-control:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(26,74,122,.08)}
        textarea.form-control{resize:vertical;min-height:130px}
        select.form-control{cursor:pointer}
        .form-row-2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        .form-hint{font-size:.74rem;color:var(--gray-400);margin-top:4px}

        /* ─── BUTTONS ─── */
        .btn{display:inline-flex;align-items:center;gap:7px;padding:9px 17px;border-radius:8px;font-size:.83rem;font-weight:600;cursor:pointer;border:none;transition:.2s;font-family:'Lato',sans-serif;white-space:nowrap}
        .btn-primary{background:var(--primary);color:white}
        .btn-primary:hover{background:var(--primary-dark)}
        .btn-accent{background:var(--accent);color:white}
        .btn-accent:hover{background:#15803d}
        .btn-danger{background:#dc2626;color:white}
        .btn-danger:hover{background:#b91c1c}
        .btn-outline{background:transparent;color:var(--primary);border:1.5px solid var(--primary)}
        .btn-outline:hover{background:var(--primary);color:white}
        .btn-sm{padding:7px 13px;font-size:.8rem}
        .btn-xs{padding:4px 9px;font-size:.72rem;border-radius:6px}

        /* ─── BADGES ─── */
        .badge{display:inline-block;padding:3px 10px;border-radius:50px;font-size:.71rem;font-weight:700;text-transform:uppercase;letter-spacing:.3px}
        .badge-success{background:rgba(22,163,74,.12);color:#16a34a}
        .badge-warning{background:rgba(214,160,23,.15);color:#b57c00}
        .badge-danger{background:rgba(220,38,38,.1);color:#dc2626}
        .badge-info{background:rgba(26,74,122,.1);color:var(--primary)}

        /* ─── ALERT ─── */
        .alert{padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:.85rem;display:flex;align-items:center;gap:9px}
        .alert-success{background:rgba(22,163,74,.1);color:#16a34a;border:1px solid rgba(22,163,74,.2)}
        .alert-danger{background:rgba(220,38,38,.1);color:#dc2626;border:1px solid rgba(220,38,38,.2)}
        .alert-info{background:rgba(26,74,122,.08);color:var(--primary);border:1px solid rgba(26,74,122,.15)}

        /* ─── BREADCRUMB ─── */
        .admin-breadcrumb{display:flex;align-items:center;gap:8px;font-size:.77rem;color:var(--gray-600);margin-bottom:18px;flex-wrap:wrap}
        .admin-breadcrumb a{color:var(--primary)}
        .admin-breadcrumb i{font-size:.6rem}

        /* ─── PAGINATION ─── */
        .pagination{display:flex;gap:5px;flex-wrap:wrap}
        .page-btn{display:flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:7px;border:1.5px solid var(--gray-200);font-size:.8rem;font-weight:600;cursor:pointer;color:var(--gray-600);transition:.2s;background:white}
        .page-btn:hover,.page-btn.active{background:var(--primary);color:white;border-color:var(--primary)}

        /* ─── THUMBNAIL ─── */
        .thumb{width:54px;height:40px;object-fit:cover;border-radius:6px}
        .thumb-placeholder{width:54px;height:40px;background:var(--gray-100);border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--gray-400);font-size:.75rem}

        /* ─── SIDEBAR OVERLAY (mobile) ─── */
        .sidebar-overlay{
          display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);
          z-index:150;opacity:0;transition:opacity .3s;
        }
        .sidebar-overlay.active{display:block;opacity:1}

        /* ─── RESPONSIVE ADMIN ─── */
        @media(max-width:900px){
          .stat-cards{grid-template-columns:1fr 1fr}
        }
        @media(max-width:768px){
          .sidebar{transform:translateX(-100%)}
          .sidebar.open{transform:translateX(0)}
          .main-content{margin-left:0}
          .sidebar-mobile-toggle{display:flex;align-items:center;justify-content:center}
          .stat-cards{grid-template-columns:1fr 1fr}
          .form-row-2{grid-template-columns:1fr}
          .admin-page-content{padding:16px}
          .admin-topbar{padding:0 16px}
          .topbar-actions .btn span{display:none}/* hide text on small screens */
        }
        @media(max-width:480px){
          .stat-cards{grid-template-columns:1fr}
          .admin-table{font-size:.78rem}
          .admin-table th,.admin-table td{padding:8px 10px}
        }
    </style>
</head>
<body>

<!-- SIDEBAR OVERLAY (mobile backdrop) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <div class="sidebar-icon"><i class="fas fa-landmark"></i></div>
        <div class="sidebar-brand-text">
            <span class="name">Admin Desa</span>
            <span class="sub">Panel Administrasi</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <span class="nav-group-label">Utama</span>
        <a href="<?= ADMIN_PATH ?>dashboard.php" class="nav-item <?= ($adminPage??'')==='dashboard'?'active':'' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>

        <span class="nav-group-label">Kelola Konten</span>
        <a href="<?= ADMIN_PATH ?>berita.php" class="nav-item <?= ($adminPage??'')==='berita'?'active':'' ?>">
            <i class="fas fa-newspaper"></i> Berita &amp; Artikel
        </a>
        <a href="<?= ADMIN_PATH ?>galeri.php" class="nav-item <?= ($adminPage??'')==='galeri'?'active':'' ?>">
            <i class="fas fa-images"></i> Galeri Foto
        </a>
        <a href="<?= ADMIN_PATH ?>dokumen.php" class="nav-item <?= ($adminPage??'')==='dokumen'?'active':'' ?>">
            <i class="fas fa-file-pdf"></i> Dokumen PDF
        </a>

        <span class="nav-group-label">Profil Desa</span>
        <a href="<?= ADMIN_PATH ?>profil.php" class="nav-item <?= ($adminPage??'')==='profil'?'active':'' ?>">
            <i class="fas fa-building"></i> Edit Profil Desa
        </a>
        <a href="<?= ADMIN_PATH ?>struktur.php" class="nav-item <?= ($adminPage??'')==='struktur'?'active':'' ?>">
            <i class="fas fa-sitemap"></i> Struktur Organisasi
        </a>

        <span class="nav-group-label">Komunikasi</span>
        <a href="<?= ADMIN_PATH ?>pesan.php" class="nav-item <?= ($adminPage??'')==='pesan'?'active':'' ?>">
            <i class="fas fa-envelope"></i> Pesan Masuk
            <?php
              try {
                $pc = getDB()->query("SELECT COUNT(*) FROM pesan_kontak WHERE status='baru'")->fetchColumn();
                if ($pc > 0) echo "<span class='nav-badge'>$pc</span>";
              } catch(Exception $e) {}
            ?>
        </a>

        <div class="sidebar-divider"></div>

        <span class="nav-group-label">Akun</span>
        <a href="<?= ADMIN_PATH ?>ganti-password.php" class="nav-item <?= ($adminPage??'')==='ganti-password'?'active':'' ?>">
            <i class="fas fa-key"></i> Ganti Password
        </a>
        <a href="<?= BASE_URL ?>" class="nav-item" target="_blank">
            <i class="fas fa-external-link-alt"></i> Lihat Website
        </a>
        <a href="<?= ADMIN_PATH ?>logout.php" class="nav-item" style="color:rgba(255,120,120,.8)">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </a>
    </nav>

    <div class="sidebar-user">
        <div class="user-avatar"><i class="fas fa-user-shield"></i></div>
        <div>
            <span class="user-name"><?= clean($_SESSION['admin_name'] ?? 'Admin') ?></span>
            <span class="user-role">Administrator</span>
        </div>
        <a href="<?= ADMIN_PATH ?>logout.php" class="user-logout" title="Keluar">
            <i class="fas fa-power-off"></i>
        </a>
    </div>
</aside>

<!-- MAIN CONTENT -->
<div class="main-content" id="mainContent">

    <!-- TOP BAR -->
    <div class="admin-topbar">
        <button class="sidebar-mobile-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <h1>
            <i class="fas fa-<?= $adminIcon ?? 'circle' ?>" style="color:var(--primary);margin-right:8px;font-size:.95rem"></i>
            <?= clean($adminTitle ?? 'Dashboard') ?>
        </h1>
        <div class="topbar-actions">
            <a href="<?= ADMIN_PATH ?>berita-form.php" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> <span>Tambah Berita</span>
            </a>
            <a href="<?= BASE_URL ?>" target="_blank" class="btn btn-outline btn-sm">
                <i class="fas fa-globe"></i> <span>Website</span>
            </a>
        </div>
    </div>

    <!-- PAGE CONTENT -->
    <div class="admin-page-content">
