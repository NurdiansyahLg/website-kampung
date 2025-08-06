# Setup Database untuk Website Kampung

## 🗄️ Panduan Setup Database

### 1. Buat Database di Hosting/Local

#### **Di cPanel (Hosting):**
1. Login ke cPanel hosting Anda
2. Cari menu "MySQL Databases"
3. Buat database baru: `kampung_db`
4. Buat user database dengan password
5. Assign user ke database dengan full privileges

#### **Di XAMPP/Local:**
1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Klik "New" untuk buat database baru
3. Nama database: `kampung_db`
4. Klik "Create"

### 2. Import Database Schema

1. **Buka phpMyAdmin**
2. **Pilih database `kampung_db`**
3. **Klik tab "SQL"**
4. **Copy-paste isi file `database.sql`**
5. **Klik "Go" untuk execute**

### 3. Konfigurasi Database

Edit file `config.php` sesuai setting Anda:

```php
// Database configuration
define('DB_HOST', 'localhost');        // Host database
define('DB_USER', 'username_db');      // Username database
define('DB_PASS', 'password_db');      // Password database
define('DB_NAME', 'kampung_db');       // Nama database
```

### 4. Login Admin Default

Setelah database di-import, Anda bisa login dengan:
- **URL:** `your-domain.com/admin/login.php`
- **Username:** `admin`
- **Password:** `admin123`

⚠️ **PENTING:** Ganti password default setelah login pertama!

## 📁 Struktur Database

### Tabel `admin_users`
- Menyimpan data admin yang bisa login
- Default: username `admin`, password `admin123`

### Tabel `news`
- Menyimpan semua berita kampung
- Status: `draft` atau `published`
- Support upload gambar

### Tabel `gallery`
- Menyimpan foto-foto galeri
- Status: `active` atau `inactive`
- Urutan bisa diatur dengan `sort_order`

### Tabel `site_settings`
- Menyimpan pengaturan website
- Nama kampung, kontak, konten hero, dll.

### Tabel `contact_messages`
- Menyimpan pesan dari form kontak
- Status: `unread`, `read`, `replied`

## 🔧 Fitur Admin Panel

### ✅ Yang Sudah Tersedia:
- **Login/Logout Admin** - Sistem autentikasi aman
- **Dashboard** - Overview statistik dan aktivitas
- **Kelola Berita** - CRUD berita dengan rich text editor
- **Kelola Galeri** - Upload dan organize foto
- **Pesan Kontak** - Lihat dan kelola pesan masuk
- **Pengaturan** - Edit konten website secara real-time

### 🎯 Cara Menggunakan:

#### **Menambah Berita:**
1. Login ke admin panel
2. Klik "Kelola Berita" → "Tambah Berita"
3. Isi judul, konten (dengan rich text editor)
4. Upload gambar (opsional)
5. Pilih status: Draft atau Publikasi
6. Klik "Simpan"

#### **Upload Foto Galeri:**
1. Klik "Kelola Galeri" → "Tambah Foto"
2. Upload gambar dengan deskripsi
3. Atur urutan tampilan
4. Simpan

#### **Edit Konten Website:**
1. Klik "Pengaturan"
2. Edit nama kampung, alamat, kontak
3. Ubah teks hero section dan about
4. Simpan - perubahan langsung terlihat di website

## 🚀 Cara Deploy dengan Admin Panel

### **Langkah Deploy:**

1. **Upload semua file** ke hosting
2. **Buat database** di cPanel
3. **Import `database.sql`** via phpMyAdmin
4. **Edit `config.php`** sesuai setting hosting
5. **Test login admin** di `your-domain.com/admin/`
6. **Ganti password default**
7. **Mulai kelola konten!**

### **File yang Perlu Diupload:**
```
public_html/
├── index.php              ← Halaman utama (dynamic)
├── index.html             ← Backup static
├── contact.php            ← Form kontak
├── config.php             ← Konfigurasi database
├── database.sql           ← Schema database
├── css/style.css          ← Styling
├── js/script.js           ← JavaScript
├── admin/                 ← Folder admin panel
│   ├── login.php
│   ├── dashboard.php
│   ├── news.php
│   ├── news-add.php
│   ├── settings.php
│   ├── admin-style.css
│   └── logout.php
└── uploads/               ← Folder upload (auto-created)
    ├── news/
    └── gallery/
```

## 🔒 Keamanan

### **Tips Keamanan:**
1. **Ganti password default** admin
2. **Backup database** secara rutin
3. **Update PHP** ke versi terbaru
4. **Gunakan HTTPS** (SSL certificate)
5. **Batasi akses folder admin** via .htaccess

### **Backup Database:**
```sql
-- Export via phpMyAdmin atau command line
mysqldump -u username -p kampung_db > backup_kampung.sql
```

## 🆘 Troubleshooting

### **Database Connection Error:**
- Check username/password di `config.php`
- Pastikan database sudah dibuat
- Cek host database (biasanya `localhost`)

### **Admin Login Gagal:**
- Username: `admin`
- Password: `admin123`
- Clear browser cache
- Check database table `admin_users`

### **Upload Gambar Gagal:**
- Check folder permissions (775 atau 755)
- Pastikan folder `uploads/` exists
- Check file size limit di hosting

### **Website Tidak Update:**
- Pastikan menggunakan `index.php` bukan `index.html`
- Check database connection
- Clear browser cache

---

**Selamat! Website kampung Anda sekarang memiliki admin panel yang powerful! 🎉**