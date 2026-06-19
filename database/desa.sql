-- ============================================
-- DATABASE: Website Desa
-- Versi: 1.0
-- Dibuat: 2024
-- ============================================

CREATE DATABASE IF NOT EXISTS `db_desa` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_desa`;

-- ----------------------------------------
-- Tabel: admin
-- ----------------------------------------
CREATE TABLE `admin` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `admin` (`username`, `password`, `nama_lengkap`, `email`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@desa.go.id');
-- Password default: password

-- ----------------------------------------
-- Tabel: profil_desa
-- ----------------------------------------
CREATE TABLE `profil_desa` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_desa` VARCHAR(100) NOT NULL,
  `kecamatan` VARCHAR(100),
  `kabupaten` VARCHAR(100),
  `provinsi` VARCHAR(100),
  `kode_pos` VARCHAR(10),
  `alamat` TEXT,
  `telepon` VARCHAR(20),
  `email` VARCHAR(100),
  `website` VARCHAR(100),
  `visi` TEXT,
  `misi` TEXT,
  `sejarah` TEXT,
  `luas_wilayah` VARCHAR(50),
  `jumlah_penduduk` VARCHAR(50),
  `jumlah_kk` VARCHAR(50),
  `logo` VARCHAR(255),
  `foto_balai` VARCHAR(255),
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `profil_desa` (
  `nama_desa`, `kecamatan`, `kabupaten`, `provinsi`, `kode_pos`,
  `alamat`, `telepon`, `email`, `website`,
  `visi`, `misi`, `sejarah`,
  `luas_wilayah`, `jumlah_penduduk`, `jumlah_kk`
) VALUES (
  'Desa Maju Sejahtera',
  'Kecamatan Bahagia',
  'Kabupaten Makmur',
  'Jawa Tengah',
  '12345',
  'Jl. Raya Desa No. 1, RT 01/RW 01',
  '(0xxx) 123456',
  'info@desamajusejahtera.go.id',
  'www.desamajusejahtera.go.id',
  'Terwujudnya Desa Maju Sejahtera yang Mandiri, Maju, dan Berdaya Saing Berbasis Kearifan Lokal.',
  '1. Meningkatkan kualitas sumber daya manusia melalui pendidikan dan kesehatan.\n2. Mengembangkan potensi ekonomi lokal berbasis pertanian dan UMKM.\n3. Membangun infrastruktur desa yang berkualitas dan merata.\n4. Menciptakan pemerintahan desa yang bersih, transparan, dan akuntabel.\n5. Melestarikan budaya dan lingkungan hidup.',
  'Desa Maju Sejahtera berdiri sejak tahun 1945. Desa ini memiliki sejarah panjang yang erat kaitannya dengan perjuangan kemerdekaan bangsa Indonesia. Para leluhur desa ini dikenal sebagai masyarakat yang gigih, gotong royong, dan menjunjung tinggi nilai-nilai kebersamaan.',
  '450 Ha',
  '5.280 Jiwa',
  '1.320 KK'
);

-- ----------------------------------------
-- Tabel: berita
-- ----------------------------------------
CREATE TABLE `berita` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `konten` LONGTEXT NOT NULL,
  `gambar` VARCHAR(255),
  `kategori` ENUM('berita','pengumuman','agenda','artikel') DEFAULT 'berita',
  `status` ENUM('publish','draft') DEFAULT 'draft',
  `penulis` VARCHAR(100),
  `views` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `berita` (`judul`, `slug`, `konten`, `kategori`, `status`, `penulis`) VALUES
(
  'Pembangunan Jalan Desa Selesai Tepat Waktu',
  'pembangunan-jalan-desa-selesai-tepat-waktu',
  '<p>Proyek pembangunan jalan desa sepanjang 2 km yang menghubungkan Dusun A dan Dusun B telah selesai dilaksanakan tepat waktu. Pembangunan ini menggunakan dana desa tahun anggaran 2024 sebesar Rp 500 juta.</p><p>Kepala Desa menyampaikan rasa syukur atas selesainya pembangunan infrastruktur ini. "Dengan selesainya pembangunan jalan ini, akses warga ke pusat desa menjadi lebih mudah dan cepat," ujarnya.</p>',
  'berita', 'publish', 'Admin Desa'
),
(
  'Pengumuman Bantuan Sosial Tahap II 2024',
  'pengumuman-bantuan-sosial-tahap-ii-2024',
  '<p>Pemerintah Desa Maju Sejahtera mengumumkan penyaluran Bantuan Sosial Tahap II Tahun 2024. Warga yang berhak menerima bantuan dimohon untuk hadir pada:</p><p><strong>Hari/Tanggal:</strong> Senin, 20 Januari 2024<br><strong>Waktu:</strong> 08.00 - 12.00 WIB<br><strong>Tempat:</strong> Balai Desa Maju Sejahtera</p>',
  'pengumuman', 'publish', 'Admin Desa'
),
(
  'Musyawarah Desa Pembahasan APBDes 2025',
  'musyawarah-desa-pembahasan-apbdes-2025',
  '<p>Dalam rangka penyusunan Anggaran Pendapatan dan Belanja Desa (APBDes) Tahun 2025, Pemerintah Desa Maju Sejahtera akan menyelenggarakan Musyawarah Desa. Seluruh elemen masyarakat diundang untuk hadir dan berpartisipasi aktif.</p>',
  'agenda', 'publish', 'Admin Desa'
);

-- ----------------------------------------
-- Tabel: galeri
-- ----------------------------------------
CREATE TABLE `galeri` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `deskripsi` TEXT,
  `foto` VARCHAR(255) NOT NULL,
  `kategori` VARCHAR(100) DEFAULT 'Umum',
  `urutan` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------
-- Tabel: struktur_organisasi
-- ----------------------------------------
CREATE TABLE `struktur_organisasi` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `jabatan` VARCHAR(100) NOT NULL,
  `nip` VARCHAR(50),
  `foto` VARCHAR(255),
  `urutan` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `struktur_organisasi` (`nama`, `jabatan`, `urutan`) VALUES
('H. Budi Santoso, S.Pd', 'Kepala Desa', 1),
('Siti Rahayu, S.H', 'Sekretaris Desa', 2),
('Ahmad Fauzi', 'Kaur Keuangan', 3),
('Dewi Lestari', 'Kaur Perencanaan', 4),
('Hendra Gunawan', 'Kasi Pemerintahan', 5),
('Sri Wahyuni', 'Kasi Kesejahteraan', 6),
('Muhamad Iqbal', 'Kasi Pelayanan', 7),
('Agus Prasetyo', 'Kepala Dusun I', 8);

-- ----------------------------------------
-- Tabel: dokumen
-- ----------------------------------------
CREATE TABLE `dokumen` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(255) NOT NULL,
  `deskripsi` TEXT,
  `file` VARCHAR(255) NOT NULL,
  `kategori` VARCHAR(100) DEFAULT 'Umum',
  `ukuran` VARCHAR(50),
  `downloads` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `dokumen` (`nama`, `deskripsi`, `file`, `kategori`, `ukuran`) VALUES
('APBDes Tahun 2024', 'Anggaran Pendapatan dan Belanja Desa Tahun 2024', 'apbdes-2024.pdf', 'Keuangan', '1.2 MB'),
('RPJMDes 2020-2026', 'Rencana Pembangunan Jangka Menengah Desa', 'rpjmdes-2020-2026.pdf', 'Perencanaan', '2.5 MB'),
('Peraturan Desa No. 1/2024', 'Peraturan Desa tentang Tata Kelola Administrasi', 'perdes-1-2024.pdf', 'Regulasi', '800 KB');

-- ----------------------------------------
-- Tabel: pesan_kontak
-- ----------------------------------------
CREATE TABLE `pesan_kontak` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100),
  `telepon` VARCHAR(20),
  `subjek` VARCHAR(255),
  `pesan` TEXT NOT NULL,
  `status` ENUM('baru','dibaca','dibalas') DEFAULT 'baru',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------
-- Tabel: pengaturan
-- ----------------------------------------
CREATE TABLE `pengaturan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kunci` VARCHAR(100) NOT NULL UNIQUE,
  `nilai` TEXT,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `pengaturan` (`kunci`, `nilai`) VALUES
('site_title', 'Website Desa Maju Sejahtera'),
('site_description', 'Portal Resmi Pemerintah Desa Maju Sejahtera'),
('google_maps_embed', ''),
('facebook_url', ''),
('instagram_url', ''),
('youtube_url', '');

-- ----------------------------------------
-- Tabel: admin_log
-- ----------------------------------------
CREATE TABLE `admin_log` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `admin_name` VARCHAR(100),
  `action` VARCHAR(100) NOT NULL,
  `detail` TEXT,
  `ip_address` VARCHAR(45),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------
-- INDEX untuk performa query
-- ----------------------------------------
ALTER TABLE `berita`
    ADD INDEX `idx_status`           (`status`),
    ADD INDEX `idx_kategori`         (`kategori`),
    ADD INDEX `idx_status_kategori`  (`status`, `kategori`),
    ADD INDEX `idx_created_at`       (`created_at`);

ALTER TABLE `galeri`
    ADD INDEX `idx_kategori`  (`kategori`),
    ADD INDEX `idx_urutan`    (`urutan`);

ALTER TABLE `dokumen`
    ADD INDEX `idx_kategori`  (`kategori`),
    ADD INDEX `idx_created_at`(`created_at`);

ALTER TABLE `pesan_kontak`
    ADD INDEX `idx_status`     (`status`),
    ADD INDEX `idx_created_at` (`created_at`);

ALTER TABLE `pengaturan`
    ADD INDEX `idx_kunci` (`kunci`);
