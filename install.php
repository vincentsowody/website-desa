<?php
/**
 * INSTALL.PHP - Setup awal Website Desa
 * Jalankan sekali: http://localhost/website-desa/install.php
 * HAPUS file ini setelah instalasi selesai!
 */

// Cegah akses jika sudah ada file lock
if (file_exists(__DIR__ . '/.installed')) {
    die('<div style="font-family:sans-serif;padding:30px;max-width:500px;margin:40px auto;background:#f0fdf4;border:1px solid #86efac;border-radius:12px;text-align:center">
        <div style="font-size:2.5rem;margin-bottom:12px">✅</div>
        <h2 style="color:#166534;margin-bottom:8px">Sudah Terinstal</h2>
        <p style="color:#15803d">Website sudah diinstal sebelumnya.</p>
        <a href="index.php" style="display:inline-block;margin-top:16px;padding:10px 24px;background:#16a34a;color:white;border-radius:8px;text-decoration:none;font-weight:600">Buka Website →</a>
    </div>');
}

$step   = (int)($_GET['step'] ?? 1);
$errors = [];
$ok     = [];

// Fungsi helper
function testConn($host, $user, $pass, $name) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 5,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        return $e->getMessage();
    }
}

function reqCheck($ext) {
    return extension_loaded($ext) ? '<span style="color:#16a34a">✅ Aktif</span>' : '<span style="color:#dc2626">❌ Tidak aktif</span>';
}

$css = '
body{font-family:"Segoe UI",sans-serif;background:#f8fafc;margin:0;padding:20px}
.wrap{max-width:640px;margin:0 auto}
.card{background:white;border-radius:14px;padding:32px;box-shadow:0 2px 20px rgba(0,0,0,.08);margin-bottom:20px}
h1{font-size:1.5rem;font-weight:800;color:#0f2d4e;margin-bottom:4px}
h2{font-size:1.1rem;font-weight:700;color:#1a4a7a;margin:0 0 16px}
.step-bar{display:flex;gap:0;margin-bottom:24px;background:#f1f5f9;border-radius:50px;padding:4px;overflow:hidden}
.step-dot{flex:1;padding:8px;text-align:center;border-radius:50px;font-size:.78rem;font-weight:600;color:#94a3b8;transition:.2s}
.step-dot.active{background:#1a4a7a;color:white}
.step-dot.done{background:#16a34a;color:white}
.form-group{margin-bottom:14px}
.form-label{display:block;font-size:.82rem;font-weight:600;color:#374151;margin-bottom:5px}
.form-control{width:100%;padding:10px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.88rem;font-family:inherit;box-sizing:border-box}
.form-control:focus{outline:none;border-color:#1a4a7a;box-shadow:0 0 0 3px rgba(26,74,122,.1)}
.btn{display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:8px;font-size:.88rem;font-weight:700;cursor:pointer;border:none;font-family:inherit;transition:.2s;text-decoration:none}
.btn-primary{background:#1a4a7a;color:white;width:100%;justify-content:center}
.btn-primary:hover{background:#0f2d4e}
.alert{padding:12px 14px;border-radius:8px;margin-bottom:14px;font-size:.84rem;display:flex;gap:8px}
.alert-ok{background:#f0fdf4;color:#166534;border:1px solid #86efac}
.alert-err{background:#fef2f2;color:#991b1b;border:1px solid #fca5a5}
.alert-warn{background:#fffbeb;color:#92400e;border:1px solid #fde68a}
table{width:100%;border-collapse:collapse;font-size:.84rem}
td{padding:8px 12px;border-bottom:1px solid #f1f5f9}
td:first-child{font-weight:600;color:#374151;width:45%}
.req-ok{color:#16a34a}
.req-err{color:#dc2626}
';

$step1Done = ($step > 1);
$step2Done = ($step > 2);
$step3Done = ($step > 3);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Instalasi Website Desa</title>
    <meta name="robots" content="noindex,nofollow">
    <style><?= $css ?></style>
</head>
<body>
<div class="wrap">
    <div style="text-align:center;margin-bottom:24px">
        <div style="width:56px;height:56px;background:linear-gradient(135deg,#1a4a7a,#2563a8);border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:1.6rem;color:white">🏛️</div>
        <h1>Instalasi Website Desa</h1>
        <p style="color:#64748b;font-size:.88rem">Wizard setup otomatis — ikuti langkah berikut</p>
    </div>

    <div class="step-bar">
        <div class="step-dot <?= $step==1?'active':($step>1?'done':'') ?>">1. Persyaratan</div>
        <div class="step-dot <?= $step==2?'active':($step>2?'done':'') ?>">2. Database</div>
        <div class="step-dot <?= $step==3?'active':($step>3?'done':'') ?>">3. Admin</div>
        <div class="step-dot <?= $step==4?'active':'' ?>">4. Selesai</div>
    </div>

<?php if ($step === 1): ?>
    <!-- STEP 1: Cek persyaratan server -->
    <div class="card">
        <h2>Persyaratan Server</h2>
        <?php
        $phpOk      = version_compare(PHP_VERSION, '7.4.0', '>=');
        $pdoOk      = extension_loaded('pdo_mysql');
        $gdOk       = extension_loaded('gd');
        $mbOk       = extension_loaded('mbstring');
        $fileOk     = extension_loaded('fileinfo');
        $uploadOk   = is_writable(__DIR__ . '/assets/uploads/');
        $allOk = $phpOk && $pdoOk && $gdOk && $mbOk && $uploadOk;
        ?>
        <table>
            <tr><td>PHP Version</td><td><?= PHP_VERSION ?> <?= $phpOk?'<span class="req-ok">✅ OK (≥7.4)</span>':'<span class="req-err">❌ Butuh ≥7.4</span>' ?></td></tr>
            <tr><td>PDO MySQL</td><td><?= $pdoOk?'<span class="req-ok">✅ Aktif</span>':'<span class="req-err">❌ Tidak aktif</span>' ?></td></tr>
            <tr><td>GD Library</td><td><?= $gdOk?'<span class="req-ok">✅ Aktif</span>':'<span class="req-err">❌ Tidak aktif</span>' ?></td></tr>
            <tr><td>MBString</td><td><?= $mbOk?'<span class="req-ok">✅ Aktif</span>':'<span class="req-err">❌ Tidak aktif</span>' ?></td></tr>
            <tr><td>FileInfo</td><td><?= $fileOk?'<span class="req-ok">✅ Aktif</span>':'<span class="req-err">⚠️ Tidak aktif (opsional)</span>' ?></td></tr>
            <tr><td>Folder uploads/ writable</td><td><?= $uploadOk?'<span class="req-ok">✅ OK</span>':'<span class="req-err">❌ Tidak bisa ditulis — chmod 755 assets/uploads/</span>' ?></td></tr>
            <tr><td>Upload Max Size</td><td><?= ini_get('upload_max_filesize') ?></td></tr>
            <tr><td>Post Max Size</td><td><?= ini_get('post_max_size') ?></td></tr>
        </table>
        <?php if ($allOk): ?>
        <div class="alert alert-ok" style="margin-top:16px">✅ Semua persyaratan wajib terpenuhi. Lanjutkan instalasi.</div>
        <a href="?step=2" class="btn btn-primary" style="margin-top:12px">Lanjut ke Konfigurasi Database →</a>
        <?php else: ?>
        <div class="alert alert-err" style="margin-top:16px">❌ Beberapa persyaratan belum terpenuhi. Perbaiki terlebih dahulu.</div>
        <?php endif; ?>
    </div>

<?php elseif ($step === 2): ?>
    <!-- STEP 2: Konfigurasi database -->
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $dbHost = trim($_POST['db_host'] ?? 'localhost');
        $dbUser = trim($_POST['db_user'] ?? 'root');
        $dbPass = $_POST['db_pass'] ?? '';
        $dbName = trim($_POST['db_name'] ?? 'db_desa');

        $conn = testConn($dbHost, $dbUser, $dbPass, $dbName);
        if ($conn instanceof PDO) {
            // Import SQL
            $sql = file_get_contents(__DIR__ . '/database/desa.sql');
            try {
                $conn->exec($sql);

                // Update config.php dengan kredensial baru
                $configPath    = __DIR__ . '/includes/config.php';
                $configContent = file_get_contents($configPath);
                $configContent = preg_replace("/define\('DB_HOST',\s*'[^']*'\)/", "define('DB_HOST', '$dbHost')", $configContent);
                $configContent = preg_replace("/define\('DB_USER',\s*'[^']*'\)/", "define('DB_USER', '$dbUser')", $configContent);
                $configContent = preg_replace("/define\('DB_PASS',\s*'[^']*'\)/", "define('DB_PASS', '$dbPass')", $configContent);
                $configContent = preg_replace("/define\('DB_NAME',\s*'[^']*'\)/", "define('DB_NAME', '$dbName')", $configContent);
                file_put_contents($configPath, $configContent);

                // Simpan ke session lanjut ke step 3
                session_start();
                $_SESSION['install_db'] = ['host'=>$dbHost,'user'=>$dbUser,'pass'=>$dbPass,'name'=>$dbName];
                header('Location: ?step=3');
                exit;
            } catch (PDOException $e) {
                $errors[] = 'Gagal import SQL: ' . $e->getMessage();
            }
        } else {
            $errors[] = 'Koneksi database gagal: ' . $conn;
        }
    }
    ?>
    <div class="card">
        <h2>Konfigurasi Database MySQL</h2>
        <?php foreach ($errors as $e): ?>
        <div class="alert alert-err">❌ <?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
        <div class="alert alert-warn">⚠️ Pastikan database sudah dibuat di phpMyAdmin sebelum melanjutkan.</div>
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Host Database</label>
                <input type="text" name="db_host" class="form-control" value="localhost" required>
            </div>
            <div class="form-group">
                <label class="form-label">Username Database</label>
                <input type="text" name="db_user" class="form-control" value="root" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password Database</label>
                <input type="password" name="db_pass" class="form-control" placeholder="(kosongkan jika tidak ada password)">
            </div>
            <div class="form-group">
                <label class="form-label">Nama Database</label>
                <input type="text" name="db_name" class="form-control" value="db_desa" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan &amp; Import Database →</button>
        </form>
    </div>

<?php elseif ($step === 3): ?>
    <!-- STEP 3: Set password admin baru -->
    <?php
    session_start();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $newPass   = $_POST['password']  ?? '';
        $confPass  = $_POST['konfirmasi'] ?? '';
        $adminName = trim($_POST['admin_name'] ?? 'Administrator');

        if (strlen($newPass) < 8) {
            $errors[] = 'Password minimal 8 karakter.';
        } elseif ($newPass !== $confPass) {
            $errors[] = 'Konfirmasi password tidak cocok.';
        }

        if (empty($errors)) {
            $db   = $_SESSION['install_db'] ?? [];
            $conn = testConn($db['host']??'localhost', $db['user']??'root', $db['pass']??'', $db['name']??'db_desa');
            if ($conn instanceof PDO) {
                $hash = password_hash($newPass, PASSWORD_DEFAULT);
                $conn->prepare("UPDATE admin SET password=?, nama_lengkap=? WHERE username='admin'")->execute([$hash, $adminName]);
                // Buat lock file
                file_put_contents(__DIR__ . '/.installed', date('Y-m-d H:i:s'));
                header('Location: ?step=4');
                exit;
            } else {
                $errors[] = 'Koneksi database gagal.';
            }
        }
    }
    ?>
    <div class="card">
        <h2>Buat Password Admin</h2>
        <?php foreach ($errors as $e): ?>
        <div class="alert alert-err">❌ <?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Nama Admin</label>
                <input type="text" name="admin_name" class="form-control" value="Administrator" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password Baru *</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Password *</label>
                <input type="password" name="konfirmasi" class="form-control" placeholder="Ulangi password" required>
            </div>
            <button type="submit" class="btn btn-primary">Selesaikan Instalasi →</button>
        </form>
    </div>

<?php elseif ($step === 4): ?>
    <!-- STEP 4: Selesai -->
    <div class="card" style="text-align:center">
        <div style="font-size:4rem;margin-bottom:16px">🎉</div>
        <h2 style="color:#16a34a;font-size:1.4rem">Instalasi Berhasil!</h2>
        <p style="color:#64748b;margin-bottom:24px">Website desa Anda siap digunakan. Login ke admin panel dan mulai isi konten.</p>
        <div class="alert alert-err" style="text-align:left">
            <strong>⚠️ PENTING:</strong> Hapus file <code>install.php</code> dari server setelah ini untuk keamanan!
        </div>
        <div style="display:flex;gap:12px;justify-content:center;margin-top:20px;flex-wrap:wrap">
            <a href="index.php" class="btn btn-primary" style="width:auto">🌐 Buka Website</a>
            <a href="admin/" class="btn" style="background:#16a34a;color:white;width:auto">🔑 Login Admin</a>
        </div>
    </div>
<?php endif; ?>

</div>
</body>
</html>
