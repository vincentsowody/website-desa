<?php
require_once '../includes/config.php';

// FIX 9: Session timeout - 2 jam tidak aktif akan logout otomatis
$sessionTimeout = 7200; // 2 jam
if (isAdmin()) {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $sessionTimeout) {
        session_unset();
        session_destroy();
        session_start();
    } else {
        $_SESSION['last_activity'] = time();
        redirect(ADMIN_PATH . 'dashboard.php');
    }
}

// FIX 2: Brute force protection - simpan attempt di session
$maxAttempts  = 5;
$lockDuration = 300; // 5 menit

if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
if (!isset($_SESSION['login_locked_until'])) $_SESSION['login_locked_until'] = 0;

$isLocked     = time() < $_SESSION['login_locked_until'];
$remaining    = max(0, $_SESSION['login_locked_until'] - time());
$error        = '';
$attemptLeft  = $maxAttempts - $_SESSION['login_attempts'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$isLocked) {
    // Verifikasi CSRF token
    $csrfOk = isset($_POST['csrf_token']) && hash_equals(csrfToken(), $_POST['csrf_token']);
    if (!$csrfOk) {
        $error = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $db       = getDB();
        $stmt     = $db->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $admin    = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            // Login berhasil
            $_SESSION['login_attempts']    = 0;
            $_SESSION['login_locked_until'] = 0;

            // FIX 5: Regenerate session ID untuk cegah session fixation
            session_regenerate_id(true);

            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_name']     = $admin['nama_lengkap'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['last_activity']  = time();
            $_SESSION['login_ip']       = $_SERVER['REMOTE_ADDR'] ?? '';

            redirect(ADMIN_PATH . 'dashboard.php');
        } else {
            // Login gagal
            $_SESSION['login_attempts']++;
            $attemptLeft = $maxAttempts - $_SESSION['login_attempts'];

            if ($_SESSION['login_attempts'] >= $maxAttempts) {
                $_SESSION['login_locked_until'] = time() + $lockDuration;
                $isLocked  = true;
                $remaining = $lockDuration;
                $error     = "Terlalu banyak percobaan login. Akun dikunci selama 5 menit.";
            } else {
                $error = "Username atau password salah. Sisa percobaan: <strong>$attemptLeft</strong>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Website Desa</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Lato',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#1b5e20 0%,#2e7d32 50%,#388e3c 100%);padding:20px}
        body::before{content:'';position:fixed;inset:0;background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.035'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E")}
        .card{background:white;border-radius:18px;padding:44px 40px;width:100%;max-width:400px;box-shadow:0 28px 64px rgba(0,0,0,.28);position:relative;z-index:1}
        .logo{text-align:center;margin-bottom:30px}
        .logo-icon{width:68px;height:68px;background:linear-gradient(135deg,#1b5e20,#388e3c);border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:1.8rem;color:white;box-shadow:0 8px 22px rgba(27,94,32,.38)}
        .logo-title{font-size:1.3rem;font-weight:900;color:#1b5e20;margin-bottom:4px}
        .logo-sub{font-size:.81rem;color:#6b7568}
        .form-group{margin-bottom:16px}
        .form-label{display:block;font-size:.82rem;font-weight:700;color:#1a2018;margin-bottom:6px}
        .input-wrap{position:relative}
        .input-icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#9aa396;font-size:.82rem}
        .form-control{width:100%;padding:11px 13px 11px 38px;border:1.5px solid #e2e5de;border-radius:8px;font-family:'Lato',sans-serif;font-size:.88rem;transition:.2s;background:white;color:#1a2018}
        .form-control:focus{outline:none;border-color:#2e7d32;box-shadow:0 0 0 3px rgba(27,94,32,.1)}
        .form-control:disabled{background:#f3f4f0;color:#9aa396;cursor:not-allowed}
        .toggle-pass{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#9aa396;font-size:.82rem;padding:2px}
        .btn-login{width:100%;padding:12px;background:linear-gradient(135deg,#1b5e20,#2e7d32);color:white;border:none;border-radius:8px;font-family:'Lato',sans-serif;font-size:.92rem;font-weight:700;cursor:pointer;transition:.25s;display:flex;align-items:center;justify-content:center;gap:8px}
        .btn-login:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 8px 24px rgba(27,94,32,.38)}
        .btn-login:disabled{opacity:.6;cursor:not-allowed;transform:none}
        .alert{padding:12px 14px;border-radius:8px;font-size:.84rem;margin-bottom:16px;display:flex;align-items:flex-start;gap:8px}
        .alert-danger{background:rgba(220,38,38,.07);color:#b71c1c;border:1px solid rgba(220,38,38,.18)}
        .alert-warning{background:rgba(245,127,23,.07);color:#e65100;border:1px solid rgba(245,127,23,.22)}
        .attempt-bar{height:3px;border-radius:2px;background:#e2e5de;margin-top:8px;overflow:hidden}
        .attempt-fill{height:100%;border-radius:2px;background:#c62828;transition:.3s}
        .back-link{text-align:center;margin-top:20px;font-size:.81rem;color:#6b7568}
        .back-link a{color:#1b5e20;font-weight:700}
        .countdown{font-weight:700;font-size:1.1rem;color:#c62828}
    </style>
</head>
<body>
<div class="card">
    <div class="logo">
        <div class="logo-icon"><i class="fas fa-shield-halved"></i></div>
        <div class="logo-title">Panel Admin</div>
        <div class="logo-sub">Masuk ke dashboard administrasi desa</div>
    </div>

    <?php if ($isLocked): ?>
    <div class="alert alert-danger">
        <i class="fas fa-lock"></i>
        <div>
            Akun dikunci sementara karena terlalu banyak percobaan login.<br>
            Coba lagi dalam: <span class="countdown" id="countdown"><?= $remaining ?></span> detik
        </div>
    </div>
    <?php elseif ($error): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle" style="margin-top:1px;flex-shrink:0"></i>
        <div><?= $error ?></div>
    </div>
    <?php if ($attemptLeft > 0 && $attemptLeft < $maxAttempts): ?>
    <div class="attempt-bar" style="margin-bottom:14px">
        <div class="attempt-fill" style="width:<?= ($maxAttempts - $attemptLeft) / $maxAttempts * 100 ?>%"></div>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <form method="POST" id="loginForm">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="form-group">
            <label class="form-label">Username</label>
            <div class="input-wrap">
                <i class="fas fa-user input-icon"></i>
                <input type="text" name="username" class="form-control"
                       placeholder="Masukkan username"
                       value="<?= clean($_POST['username'] ?? '') ?>"
                       <?= $isLocked ? 'disabled' : '' ?>
                       autocomplete="username" required autofocus>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-wrap">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" name="password" id="passInput" class="form-control"
                       placeholder="Masukkan password"
                       <?= $isLocked ? 'disabled' : '' ?>
                       autocomplete="current-password" required>
                <button type="button" class="toggle-pass" id="togglePass">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>
        <button type="submit" class="btn-login" <?= $isLocked ? 'disabled' : '' ?>>
            <i class="fas fa-sign-in-alt"></i> Masuk ke Dashboard
        </button>
    </form>

    <div class="back-link">
        <a href="<?= BASE_URL ?>"><i class="fas fa-arrow-left"></i> Kembali ke Website</a>
    </div>
</div>

<script>
// Toggle password visibility
document.getElementById('togglePass')?.addEventListener('click', function () {
    const input = document.getElementById('passInput');
    const icon  = this.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fas fa-eye';
    }
});

// Countdown timer jika locked
const countdownEl = document.getElementById('countdown');
if (countdownEl) {
    let sec = parseInt(countdownEl.textContent, 10);
    const timer = setInterval(() => {
        sec--;
        if (sec <= 0) {
            clearInterval(timer);
            location.reload();
        } else {
            countdownEl.textContent = sec;
        }
    }, 1000);
}

// Disable form submit jika sedang loading
document.getElementById('loginForm')?.addEventListener('submit', function () {
    const btn = this.querySelector('button[type="submit"]');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memverifikasi...';
    btn.disabled  = true;
});
</script>
</body>
</html>
