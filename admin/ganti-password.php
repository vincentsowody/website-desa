<?php
require_once '../includes/config.php';
$adminTitle = 'Ganti Password';
$adminIcon  = 'key';
$adminPage  = 'profil';

$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $db           = getDB();
    $passwordLama = $_POST['password_lama']   ?? '';
    $passwordBaru = $_POST['password_baru']   ?? '';
    $konfirmasi   = $_POST['konfirmasi']       ?? '';

    // Ambil data admin saat ini
    $stmt = $db->prepare("SELECT * FROM admin WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $admin = $stmt->fetch();

    if (!password_verify($passwordLama, $admin['password'])) {
        $errors[] = 'Password lama tidak sesuai.';
    }
    if (strlen($passwordBaru) < 8) {
        $errors[] = 'Password baru minimal 8 karakter.';
    }
    if ($passwordBaru !== $konfirmasi) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }

    if (empty($errors)) {
        $hash = password_hash($passwordBaru, PASSWORD_DEFAULT);
        $db->prepare("UPDATE admin SET password = ? WHERE id = ?")->execute([$hash, $_SESSION['admin_id']]);
        $success = 'Password berhasil diperbarui. Silakan login kembali.';
        // Logout paksa agar login ulang dengan password baru
        session_destroy();
        header("refresh:2;url=" . ADMIN_PATH . "login.php");
    }
}

require_once 'includes/admin-header.php';
?>

<div class="admin-breadcrumb">
    <a href="dashboard.php">Dashboard</a>
    <i class="fas fa-chevron-right"></i>
    <span>Ganti Password</span>
</div>

<div style="max-width: 520px;">

    <?php if ($success): ?>
    <div class="alert alert-success" data-dismiss="false">
        <i class="fas fa-check-circle"></i> <?= clean($success) ?>
        <span style="font-size:.8rem;margin-left:8px;opacity:.8">Mengalihkan ke halaman login...</span>
    </div>
    <?php endif; ?>

    <?php if ($errors): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        <div><?= implode('<br>', array_map('clean', $errors)) ?></div>
    </div>
    <?php endif; ?>

    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="fas fa-key" style="color:var(--gold);margin-right:8px"></i> Ubah Password Admin</h3>
        </div>
        <div class="admin-card-body">
            <div style="background:rgba(26,74,122,.06);border-radius:8px;padding:14px 16px;margin-bottom:20px;font-size:.84rem;color:var(--primary-dark)">
                <i class="fas fa-info-circle" style="margin-right:6px;color:var(--primary)"></i>
                Login sebagai: <strong><?= clean($_SESSION['admin_name'] ?? '') ?></strong>
                (<?= clean($_SESSION['admin_username'] ?? '') ?>)
            </div>

            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Password Lama *</label>
                    <div style="position:relative">
                        <input type="password" name="password_lama" id="passLama" class="form-control"
                               placeholder="Masukkan password saat ini" required style="padding-right:44px">
                        <button type="button" class="toggle-pass" data-target="passLama"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;font-size:.85rem">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Password Baru *</label>
                    <div style="position:relative">
                        <input type="password" name="password_baru" id="passBaru" class="form-control"
                               placeholder="Minimal 8 karakter" required style="padding-right:44px">
                        <button type="button" class="toggle-pass" data-target="passBaru"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;font-size:.85rem">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <!-- Strength bar -->
                    <div style="margin-top:8px">
                        <div id="strengthBar" style="height:4px;background:var(--gray-200);border-radius:2px;overflow:hidden">
                            <div id="strengthFill" style="height:100%;width:0;border-radius:2px;transition:.3s"></div>
                        </div>
                        <div id="strengthLabel" style="font-size:.72rem;margin-top:4px;color:#94a3b8"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password Baru *</label>
                    <div style="position:relative">
                        <input type="password" name="konfirmasi" id="passKonfirmasi" class="form-control"
                               placeholder="Ulangi password baru" required style="padding-right:44px">
                        <button type="button" class="toggle-pass" data-target="passKonfirmasi"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;font-size:.85rem">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div id="matchMsg" style="font-size:.75rem;margin-top:4px"></div>
                </div>

                <div style="display:flex;gap:10px;margin-top:24px">
                    <button type="submit" class="btn btn-primary" style="flex:1">
                        <i class="fas fa-save"></i> Simpan Password Baru
                    </button>
                    <a href="dashboard.php" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <div style="background:rgba(220,38,38,.06);border:1px solid rgba(220,38,38,.15);border-radius:10px;padding:16px;margin-top:16px">
        <div style="font-size:.82rem;font-weight:700;color:#dc2626;margin-bottom:8px"><i class="fas fa-shield-alt"></i> Tips Keamanan Password</div>
        <ul style="font-size:.8rem;color:var(--gray-600);padding-left:18px;line-height:2">
            <li>Gunakan minimal 8 karakter</li>
            <li>Kombinasikan huruf besar, huruf kecil, angka, dan simbol</li>
            <li>Jangan gunakan informasi pribadi yang mudah ditebak</li>
            <li>Ganti password secara berkala</li>
        </ul>
    </div>
</div>

<script>
// Toggle show/hide password
document.querySelectorAll('.toggle-pass').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        const icon  = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'fas fa-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'fas fa-eye';
        }
    });
});

// Password strength meter
const passBaru       = document.getElementById('passBaru');
const passKonfirmasi = document.getElementById('passKonfirmasi');
const strengthFill   = document.getElementById('strengthFill');
const strengthLabel  = document.getElementById('strengthLabel');
const matchMsg       = document.getElementById('matchMsg');

if (passBaru) {
    passBaru.addEventListener('input', () => {
        const val = passBaru.value;
        let score = 0;
        if (val.length >= 8)  score++;
        if (val.length >= 12) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        const levels = [
            { pct:'20%', color:'#dc2626', label:'Sangat Lemah' },
            { pct:'40%', color:'#ea580c', label:'Lemah' },
            { pct:'60%', color:'#d97706', label:'Cukup' },
            { pct:'80%', color:'#16a34a', label:'Kuat' },
            { pct:'100%',color:'#15803d', label:'Sangat Kuat' },
        ];
        const lvl = levels[Math.min(score, 4)];
        strengthFill.style.width      = lvl.pct;
        strengthFill.style.background = lvl.color;
        strengthLabel.textContent     = 'Kekuatan: ' + lvl.label;
        strengthLabel.style.color     = lvl.color;
    });
}

if (passKonfirmasi) {
    passKonfirmasi.addEventListener('input', () => {
        if (passKonfirmasi.value === '') { matchMsg.textContent = ''; return; }
        if (passKonfirmasi.value === passBaru.value) {
            matchMsg.textContent = '✓ Password cocok';
            matchMsg.style.color = '#16a34a';
        } else {
            matchMsg.textContent = '✗ Password tidak cocok';
            matchMsg.style.color = '#dc2626';
        }
    });
}
</script>

<?php require_once 'includes/admin-footer.php'; ?>
