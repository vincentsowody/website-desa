<?php
// ============================================
// KONFIGURASI DATABASE & APLIKASI
// File: includes/config.php
// ============================================

// --- Database ---
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_desa');

// --- URL & Path (otomatis, tidak perlu diubah manual) ---
// Deteksi subfolder otomatis agar tidak hardcoded 'website-desa'
$scriptDir  = str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'])));
$scriptDir  = ($scriptDir === '/' || $scriptDir === '\\') ? '' : rtrim($scriptDir, '/');
$folderName = basename(dirname(__DIR__)); // nama folder project, misal 'website-desa'
$baseFolder = '';

// Bangun BASE_URL dinamis dari document root + nama folder project
$protocol   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host       = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Cari posisi folder ini relatif terhadap document root
$docRoot    = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
$selfDir    = str_replace('\\', '/', realpath(dirname(__DIR__)));
$relative   = str_replace($docRoot, '', $selfDir);
$relative   = str_replace('\\', '/', $relative);
$baseUrl    = $protocol . '://' . $host . $relative . '/';

define('BASE_URL',   $baseUrl);
define('SITE_NAME', 'Website Desa'); // Diambil dari tabel profil_desa
define('ADMIN_PATH', BASE_URL . 'admin/');

// --- Upload ---
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5 MB
$uploadPath = str_replace('\\', '/', realpath(dirname(__DIR__))) . '/assets/uploads/';
define('UPLOAD_PATH', $uploadPath);
define('UPLOAD_URL',  BASE_URL . 'assets/uploads/');

// --- Session (safe: hanya start jika belum aktif) ---
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// ============================================
// KONEKSI DATABASE
// ============================================
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;padding:30px;max-width:600px;margin:40px auto;background:#fff3f3;border:1px solid #ffb3b3;border-radius:10px">
                <h3 style="color:#c00;margin-bottom:10px">⚠️ Koneksi Database Gagal</h3>
                <p style="color:#666;margin-bottom:6px">Periksa konfigurasi di <code>includes/config.php</code>:</p>
                <ul style="color:#555;line-height:2">
                  <li><strong>DB_HOST</strong> – biasanya <code>localhost</code></li>
                  <li><strong>DB_USER</strong> – username MySQL Anda</li>
                  <li><strong>DB_PASS</strong> – password MySQL Anda</li>
                  <li><strong>DB_NAME</strong> – pastikan database sudah dibuat & SQL sudah di-import</li>
                </ul>
                <p style="color:#999;font-size:.85rem;margin-top:10px">Error: ' . htmlspecialchars($e->getMessage()) . '</p>
            </div>');
        }
    }
    return $pdo;
}

// ============================================
// CSRF PROTECTION
// ============================================
function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

function verifyCsrf() {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        die('<div style="font-family:sans-serif;padding:30px;text-align:center">
            <h2>⛔ Akses Ditolak</h2>
            <p>Token keamanan tidak valid. Silakan kembali dan coba lagi.</p>
            <a href="javascript:history.back()">← Kembali</a>
        </div>');
    }
}

// ============================================
// HELPER FUNCTIONS
// ============================================

function slug($str) {
    // Transliterasi karakter Indonesia
    $from = ['á','à','â','ä','ã','å','é','è','ê','ë','í','ì','î','ï','ó','ò','ô','ö','õ','ú','ù','û','ü','ý','ñ','ç'];
    $to   = ['a','a','a','a','a','a','e','e','e','e','i','i','i','i','o','o','o','o','o','u','u','u','u','y','n','c'];
    $str  = str_replace($from, $to, strtolower(trim($str)));
    $str  = preg_replace('/[^a-z0-9\s-]/', '', $str);
    $str  = preg_replace('/[\s-]+/', '-', $str);
    return trim($str, '-');
}

function clean($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function sanitizeHtml($html) {
    // Tag HTML yang diperbolehkan untuk konten berita
    $allowed = '<p><br><strong><b><em><i><u><s><h2><h3><h4><ul><ol><li><blockquote><a><img><table><thead><tbody><tr><th><td><hr><span><div>';
    $html = strip_tags($html, $allowed);
    // Hapus atribut berbahaya (onclick, onerror, javascript:, dll)
    $html = preg_replace('/\bon\w+\s*=\s*["\'][^"\']*["\']/i', '', $html);
    $html = preg_replace('/javascript\s*:/i', '', $html);
    return $html;
}

function formatTanggal($date, $withTime = false) {
    $bulan = ['','Januari','Februari','Maret','April','Mei','Juni',
              'Juli','Agustus','September','Oktober','November','Desember'];
    $ts = strtotime($date);
    $d  = date('j', $ts);
    $m  = (int)date('n', $ts);
    $y  = date('Y', $ts);
    $result = "$d {$bulan[$m]} $y";
    if ($withTime) $result .= ' &bull; ' . date('H:i', $ts) . ' WIB';
    return $result;
}

function truncate($text, $length = 150) {
    $text = strip_tags((string)$text);
    if (mb_strlen($text) <= $length) return $text;
    return mb_substr($text, 0, $length) . '...';
}

function isAdmin() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ' . ADMIN_PATH . 'login.php');
        exit;
    }
    // FIX 9: Session timeout 2 jam
    $timeout = 7200;
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout) {
        session_unset();
        session_destroy();
        session_start();
        header('Location: ' . ADMIN_PATH . 'login.php?timeout=1');
        exit;
    }
    $_SESSION['last_activity'] = time();
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function uploadFile($file, $folder = 'galeri', $allowed = ['jpg','jpeg','png','gif','webp']) {
    if (!isset($file['name']) || $file['error'] !== UPLOAD_ERR_OK) return false;

    // Validasi ekstensi & MIME
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) return false;

    // Validasi ukuran
    if ($file['size'] > MAX_FILE_SIZE) return false;

    // Validasi MIME type untuk gambar
    $imgExts = ['jpg','jpeg','png','gif','webp'];
    if (in_array($ext, $imgExts)) {
        $mime = mime_content_type($file['tmp_name']);
        $validMimes = ['image/jpeg','image/png','image/gif','image/webp'];
        if (!in_array($mime, $validMimes, true)) {
            return false; // Tolak file gambar dengan MIME tidak valid
        }
    }

    // Generate nama file unik & aman
    $safeName = bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;
    $dir      = UPLOAD_PATH . $folder . '/';

    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    if (move_uploaded_file($file['tmp_name'], $dir . $safeName)) {
        return $safeName;
    }
    return false;
}

function deleteFile($filename, $folder) {
    if (empty($filename)) return;
    // Amankan: pastikan tidak ada path traversal
    $filename = basename($filename);
    $path     = UPLOAD_PATH . $folder . '/' . $filename;
    if (file_exists($path) && is_file($path)) {
        unlink($path);
    }
}

function getProfil() {
    static $profil = null;
    if ($profil === null) {
        $db     = getDB();
        $stmt   = $db->query("SELECT * FROM profil_desa LIMIT 1");
        $profil = $stmt->fetch();
    }
    return $profil;
}

function getSetting($key) {
    static $cache = [];
    if (isset($cache[$key])) return $cache[$key];
    $db   = getDB();
    $stmt = $db->prepare("SELECT nilai FROM pengaturan WHERE kunci = ?");
    $stmt->execute([$key]);
    $row  = $stmt->fetch();
    $cache[$key] = $row ? $row['nilai'] : '';
    return $cache[$key];
}

// ============================================
// ADMIN ACTIVITY LOG
// ============================================
function adminLog($action, $detail = '') {
    try {
        $db   = getDB();
        $name = $_SESSION['admin_name'] ?? 'System';
        $ip   = $_SERVER['REMOTE_ADDR'] ?? '';
        $db->prepare("INSERT INTO admin_log (admin_name, action, detail, ip_address) VALUES (?,?,?,?)")
           ->execute([$name, $action, $detail, $ip]);
    } catch (Exception $e) {
        // Gagal log tidak boleh menghentikan aplikasi
    }
}

function getImageUrl($filename, $folder) {
    if (empty($filename)) return BASE_URL . 'assets/images/placeholder.svg';
    $path = UPLOAD_PATH . $folder . '/' . basename($filename);
    if (file_exists($path)) return UPLOAD_URL . $folder . '/' . clean($filename);
    return BASE_URL . 'assets/images/placeholder.svg';
}
