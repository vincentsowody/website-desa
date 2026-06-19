# 🏡 Website Desa - Panduan Instalasi Lengkap

Website desa modern berbasis PHP & MySQL dengan fitur lengkap untuk publik dan panel admin.

---

## 📁 Struktur Folder Project

```
website-desa/
│
├── 📄 index.php                  ← Halaman Beranda
├── 📄 berita.php                 ← Daftar Berita
├── 📄 berita-detail.php          ← Detail Berita
├── 📄 profil.php                 ← Profil Desa
├── 📄 galeri.php                 ← Galeri Foto
├── 📄 struktur.php               ← Struktur Organisasi
├── 📄 dokumen.php                ← Download Dokumen
├── 📄 kontak.php                 ← Kontak / Form Pesan
├── 📄 404.php                    ← Halaman Error 404
├── 📄 .htaccess                  ← Konfigurasi Apache
│
├── 📂 includes/                  ← File Template & Konfigurasi
│   ├── config.php                ← ⚠️  KONFIGURASI DATABASE & URL
│   ├── header.php                ← Template Header & Navbar
│   └── footer.php                ← Template Footer
│
├── 📂 admin/                     ← Panel Administrasi
│   ├── index.php                 ← Redirect ke login/dashboard
│   ├── login.php                 ← Halaman Login Admin
│   ├── logout.php                ← Proses Logout
│   ├── dashboard.php             ← Dashboard Utama
│   ├── berita.php                ← Kelola Berita (list)
│   ├── berita-form.php           ← Form Tambah/Edit Berita
│   ├── galeri.php                ← Kelola Galeri Foto
│   ├── dokumen.php               ← Kelola Dokumen
│   ├── profil.php                ← Edit Profil Desa
│   ├── struktur.php              ← Kelola Struktur Organisasi
│   ├── pesan.php                 ← Baca Pesan Masuk
│   └── includes/
│       ├── admin-header.php      ← Template Header Admin
│       └── admin-footer.php      ← Template Footer Admin
│
├── 📂 assets/
│   ├── css/
│   │   ├── style.css             ← CSS Utama Website
│   │   └── admin.css             ← CSS Admin Panel
│   ├── js/
│   │   └── main.js               ← JavaScript Utama
│   ├── images/                   ← Gambar statis (logo default, dll)
│   └── uploads/                  ← ⚠️  FOLDER UPLOAD (harus writable)
│       ├── berita/               ← Upload foto berita
│       ├── galeri/               ← Upload foto galeri
│       ├── dokumen/              ← Upload file dokumen PDF
│       ├── profil/               ← Upload logo & foto balai desa
│       └── struktur/             ← Upload foto perangkat desa
│
└── 📂 database/
    └── desa.sql                  ← ⚠️  FILE SQL DATABASE
```

---

## ⚙️ Cara Instalasi di Localhost (XAMPP/Laragon)

### 1. Persiapan
- Install **XAMPP** (https://apachefriends.org) atau **Laragon** (https://laragon.org)
- Pastikan modul **Apache** dan **MySQL** aktif

### 2. Copy Project
```bash
# Salin folder website-desa ke:
# XAMPP  → C:\xampp\htdocs\website-desa\
# Laragon → C:\laragon\www\website-desa\
```

### 3. Buat Database
1. Buka browser, akses **http://localhost/phpmyadmin**
2. Klik **"New"** / Buat Database Baru
3. Nama database: `db_desa`  |  Charset: `utf8mb4_unicode_ci`
4. Klik **"Create"**
5. Pilih database `db_desa` → klik tab **"Import"**
6. Klik **"Choose File"** → pilih file `database/desa.sql`
7. Klik **"Go"** / Import

### 4. Konfigurasi Database
Edit file `includes/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Username MySQL Anda
define('DB_PASS', '');            // Password MySQL (kosong jika default)
define('DB_NAME', 'db_desa');

define('BASE_URL', 'http://localhost/website-desa/');
```

### 5. Set Permission Folder Upload
Di Windows biasanya otomatis. Di Linux/Mac:
```bash
chmod -R 755 assets/uploads/
# atau
chmod -R 777 assets/uploads/
```

### 6. Akses Website
- **Website**  : http://localhost/website-desa/
- **Admin**    : http://localhost/website-desa/admin/

### 7. Login Admin
| Username | Password  |
|----------|-----------|
| `admin`  | `password`|

> ⚠️ **WAJIB** ganti password setelah pertama login!

---

## 🌐 Cara Deploy ke Hosting

### 1. Upload File
- Gunakan **cPanel File Manager** atau **FTP** (FileZilla)
- Upload isi folder `website-desa/` ke `public_html/` atau subdirectory misal `public_html/desa/`

### 2. Buat Database di cPanel
1. Login cPanel → **MySQL Databases**
2. Buat database baru, misal: `namacpanel_desa`
3. Buat user MySQL baru dan assign ke database tersebut
4. Import file `database/desa.sql` via **phpMyAdmin** di cPanel

### 3. Update Konfigurasi
Edit `includes/config.php` sesuai hosting:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'namacpanel_dbuser');  // User database cPanel
define('DB_PASS', 'password_database');  // Password database
define('DB_NAME', 'namacpanel_desa');    // Nama database

// Jika website di root domain:
define('BASE_URL', 'https://www.namadomain.com/');

// Jika website di subfolder /desa/:
define('BASE_URL', 'https://www.namadomain.com/desa/');
```

### 4. Chmod Folder Upload
Di cPanel File Manager:
- Pilih folder `assets/uploads/`
- Klik **Permissions** → set ke **755** atau **777**

### 5. Aktifkan HTTPS
Edit `.htaccess`, uncomment baris berikut:
```apache
RewriteCond %{HTTPS} off
RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

---

## 🔐 Keamanan

### Ganti Password Admin
1. Login ke admin panel
2. Atau langsung via phpMyAdmin, jalankan SQL:
```sql
UPDATE admin 
SET password = '$2y$10$HASH_BARU' 
WHERE username = 'admin';
```
Untuk generate hash baru di PHP:
```php
echo password_hash('password_baru_anda', PASSWORD_DEFAULT);
```

### Tips Keamanan Tambahan
- Ganti username `admin` dengan username unik
- Gunakan password kuat (min. 12 karakter, kombinasi huruf, angka, simbol)
- Aktifkan HTTPS/SSL (gratis via Let's Encrypt)
- Backup database secara berkala
- Jangan expose folder `includes/` ke publik (sudah diproteksi via .htaccess)

---

## 🔧 Kustomisasi

### Ganti Warna Tema
Edit `assets/css/style.css`, bagian `:root`:
```css
:root {
    --primary:       #1a4a7a;   /* Biru tua - warna utama */
    --primary-dark:  #0f2d4e;   /* Biru lebih gelap */
    --primary-light: #2563a8;   /* Biru lebih terang */
    --accent:        #16a34a;   /* Hijau - warna aksen */
    --gold:          #d4a017;   /* Emas - warna highlight */
}
```

### Tambah Halaman Baru
1. Buat file PHP baru, misal `layanan.php`
2. Include config dan template:
```php
<?php
require_once 'includes/config.php';
$pageTitle = 'Layanan';
$activePage = 'layanan';
?>
<?php require_once 'includes/header.php'; ?>

<!-- Konten halaman di sini -->

<?php require_once 'includes/footer.php'; ?>
```
3. Tambahkan link di `includes/header.php` pada navbar

### Tambah Menu Admin
1. Tambahkan link di `admin/includes/admin-header.php` bagian sidebar nav
2. Buat file admin baru dengan include admin-header & admin-footer

---

## 📦 Fitur Lengkap

### Website Publik
| Fitur | Keterangan |
|-------|-----------|
| Beranda | Hero, statistik desa, berita terbaru, pengumuman, galeri |
| Profil Desa | Identitas, sejarah, visi & misi |
| Berita & Artikel | Filter kategori, pagination, views counter |
| Detail Berita | Berita terkait, sidebar kategori |
| Galeri Foto | Grid foto, lightbox, filter kategori |
| Struktur Organisasi | Grid kartu perangkat desa |
| Dokumen | Download PDF/DOC/XLS, counter unduhan |
| Kontak | Form AJAX, informasi kontak, Google Maps embed |

### Panel Admin
| Fitur | Keterangan |
|-------|-----------|
| Dashboard | Statistik ringkas, berita terbaru, pesan baru |
| Kelola Berita | CRUD berita, upload gambar, status publish/draft |
| Kelola Galeri | Upload multi-foto, filter kategori, hapus foto |
| Kelola Dokumen | Upload PDF/DOC, counter unduhan, kategori |
| Edit Profil Desa | Identitas, visi misi, sejarah, media sosial, Google Maps |
| Struktur Organisasi | CRUD perangkat desa, upload foto, atur urutan |
| Pesan Masuk | Baca pesan warga, status baru/dibaca, balas via email |

---

## 🛠️ Teknologi

- **Backend**: PHP 7.4+ / PHP 8.x
- **Database**: MySQL 5.7+ / MariaDB 10+
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Font**: Google Fonts (Plus Jakarta Sans + Merriweather)
- **Icons**: Font Awesome 6.5
- **Server**: Apache (XAMPP / cPanel Hosting)

---

## ❓ Troubleshooting

| Masalah | Solusi |
|---------|--------|
| Koneksi database gagal | Periksa `DB_USER`, `DB_PASS`, `DB_NAME` di `config.php` |
| Gambar tidak tampil | Pastikan folder `assets/uploads/` writable (chmod 755) |
| URL tidak bekerja | Pastikan `BASE_URL` di `config.php` sudah benar |
| Login admin gagal | Pastikan import SQL berhasil. Password default: `password` |
| Upload gagal | Cek `upload_max_filesize` di `php.ini`, min. 5M |
| Halaman 404 | Pastikan `mod_rewrite` Apache aktif |

---

## 📞 Dukungan

Jika mengalami kendala instalasi:
1. Periksa kembali panduan di atas step by step
2. Pastikan versi PHP minimal 7.4
3. Pastikan ekstensi PHP aktif: `pdo`, `pdo_mysql`, `gd`, `fileinfo`

---

*Website Desa - Dibuat untuk kemajuan dan transparansi pemerintahan desa Indonesia* 🇮🇩
