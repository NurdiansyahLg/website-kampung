-- Database Schema untuk Website Kampung
-- Jalankan script ini di phpMyAdmin atau MySQL

CREATE DATABASE IF NOT EXISTS kampung_db;
USE kampung_db;

-- Tabel untuk admin users
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

-- Tabel untuk berita
CREATE TABLE news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    excerpt TEXT,
    image VARCHAR(255),
    author_id INT,
    status ENUM('draft', 'published') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES admin_users(id)
);

-- Tabel untuk galeri
CREATE TABLE gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image VARCHAR(255) NOT NULL,
    alt_text VARCHAR(255),
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel untuk pengaturan website
CREATE TABLE site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    description VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel untuk pesan kontak
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (username: admin, password: admin123)
INSERT INTO admin_users (username, password, email, full_name) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@kampungkita.id', 'Administrator');

-- Insert default site settings
INSERT INTO site_settings (setting_key, setting_value, description) VALUES
('site_name', 'Kampung Kita', 'Nama website kampung'),
('site_description', 'Website resmi kampung yang menghubungkan seluruh warga dalam satu platform digital.', 'Deskripsi website'),
('contact_address', 'Jl. Kampung Damai No. 123, Desa Sejahtera, Kec. Harmoni, Kab. Tenteram 12345', 'Alamat kampung'),
('contact_phone', '(021) 1234-5678', 'Nomor telepon'),
('contact_email', 'info@kampungkita.id', 'Email kontak'),
('hero_title', 'Selamat Datang di Kampung Kita', 'Judul hero section'),
('hero_subtitle', 'Kampung yang damai, sejahtera, dan penuh kebersamaan', 'Subjudul hero section'),
('about_title', 'Tentang Kampung Kita', 'Judul section tentang'),
('about_content', 'Kampung ini telah berdiri sejak tahun 1800-an dan memiliki sejarah yang panjang. Dengan penduduk yang ramah dan gotong royong yang masih kental, kampung ini menjadi contoh kehidupan masyarakat yang harmonis.', 'Konten section tentang');

-- Insert sample news
INSERT INTO news (title, content, excerpt, image, author_id, status) VALUES
('Gotong Royong Pembersihan Kampung', 'Seluruh warga bergotong royong membersihkan lingkungan kampung untuk menyambut hari kemerdekaan. Kegiatan ini diikuti oleh lebih dari 200 warga dari berbagai RT dan RW. Dengan semangat kebersamaan, warga membersihkan saluran air, memungut sampah, dan menata taman kampung agar lebih indah dan asri.', 'Seluruh warga bergotong royong membersihkan lingkungan kampung untuk menyambut hari kemerdekaan.', 'news1.jpg', 1, 'published'),
('Pelatihan Kewirausahaan untuk Ibu-Ibu PKK', 'Kegiatan pelatihan membuat kerajinan tangan untuk meningkatkan ekonomi keluarga. Pelatihan ini menghadirkan narasumber dari Dinas Koperasi dan UKM kabupaten. Para ibu-ibu dilatih membuat berbagai kerajinan dari bahan daur ulang seperti tas dari plastik bekas, hiasan dari botol plastik, dan berbagai produk kreatif lainnya.', 'Kegiatan pelatihan membuat kerajinan tangan untuk meningkatkan ekonomi keluarga.', 'news2.jpg', 1, 'published'),
('Pembangunan Taman Bermain Anak', 'Pembangunan taman bermain untuk anak-anak telah dimulai dan diharapkan selesai bulan depan. Taman bermain ini dilengkapi dengan berbagai permainan anak seperti ayunan, perosotan, jungkat-jungkit, dan area bermain pasir. Pembangunan ini merupakan hasil swadaya masyarakat dan bantuan dari pemerintah daerah.', 'Pembangunan taman bermain untuk anak-anak telah dimulai dan diharapkan selesai bulan depan.', 'news3.jpg', 1, 'published');

-- Insert sample gallery
INSERT INTO gallery (title, description, image, alt_text, sort_order) VALUES
('Kegiatan Gotong Royong', 'Dokumentasi kegiatan gotong royong warga kampung', 'gallery1.jpg', 'Warga bergotong royong membersihkan kampung', 1),
('Pelatihan PKK', 'Kegiatan pelatihan kewirausahaan ibu-ibu PKK', 'gallery2.jpg', 'Ibu-ibu PKK mengikuti pelatihan kerajinan', 2),
('Taman Bermain', 'Proses pembangunan taman bermain anak', 'gallery3.jpg', 'Pembangunan taman bermain untuk anak-anak', 3),
('Rapat RT/RW', 'Rapat koordinasi RT/RW membahas program kampung', 'gallery4.jpg', 'Rapat koordinasi pengurus RT/RW', 4),
('Festival Kampung', 'Perayaan festival tahunan kampung', 'gallery5.jpg', 'Warga merayakan festival tahunan kampung', 5),
('Posyandu', 'Kegiatan posyandu untuk balita dan lansia', 'gallery6.jpg', 'Kegiatan posyandu bulanan kampung', 6);