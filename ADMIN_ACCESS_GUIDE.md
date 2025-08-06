# Panduan Akses Admin Panel

## 🚀 Cara Akses Admin Panel

### **3 Cara Akses Admin:**

#### **1. Melalui Menu Website (Recommended)**
- Buka website: `your-domain.com/index.html` atau `your-domain.com/index.php`
- Klik menu **"Admin"** di navigation bar (warna emas)
- Akan redirect ke halaman login admin

#### **2. Akses Langsung ke Login**
- URL: `your-domain.com/admin/login.php`
- Login dengan:
  - **Username:** `admin`
  - **Password:** `admin123`

#### **3. Akses Langsung ke Dashboard** (Jika sudah login)
- URL: `your-domain.com/admin/dashboard.php`
- Hanya bisa jika sudah login, jika belum akan redirect ke login

## 📁 Perbedaan File Website

### **index.html (Static)**
- ✅ Website static dengan konten tetap
- ✅ Sudah ada menu Admin (baru ditambahkan)
- ✅ Tidak perlu database
- ✅ Cocok untuk hosting simple

### **index.php (Dynamic)**
- ✅ Website dynamic dengan konten dari database
- ✅ Konten berita dan galeri otomatis update
- ✅ Informasi kampung bisa diubah dari admin
- ✅ Perlu database MySQL

## 🎯 Rekomendasi Penggunaan

### **Untuk Production (Website Live):**
Gunakan **`index.php`** sebagai homepage utama:

1. **Rename file:**
   ```
   index.html → index-backup.html
   index.php → index.php (tetap)
   ```

2. **Setting di hosting:**
   - Set `index.php` sebagai default homepage
   - Atau buat `.htaccess`:
   ```apache
   DirectoryIndex index.php index.html
   ```

### **Untuk Testing/Backup:**
Tetap simpan `index.html` sebagai backup static

## 🔧 Setup Lengkap untuk Admin Panel

### **1. Upload Files ke Hosting:**
```
public_html/
├── index.php              ← Homepage dynamic (UTAMA)
├── index.html             ← Backup static
├── contact.php
├── config.php
├── database.sql
├── css/
├── js/
├── admin/                 ← Folder admin panel
│   ├── login.php         ← Halaman login
│   ├── dashboard.php     ← Dashboard utama
│   ├── news.php
│   ├── news-add.php
│   ├── settings.php
│   └── admin-style.css
└── uploads/              ← Auto-created untuk gambar
```

### **2. Setup Database:**
1. Buat database di cPanel: `kampung_db`
2. Import file `database.sql`
3. Edit `config.php` sesuai setting hosting

### **3. Test Admin Panel:**
1. Buka: `your-domain.com/admin/login.php`
2. Login: `admin` / `admin123`
3. Ganti password default di dashboard

## 🎨 Cara Kerja Admin Panel

### **Flow Penggunaan:**
```
Website (index.php) 
    ↓ Klik menu "Admin"
Login Page (admin/login.php)
    ↓ Input username/password
Dashboard (admin/dashboard.php)
    ↓ Pilih menu
Kelola Konten (news.php, gallery.php, settings.php)
    ↓ Update konten
Website Otomatis Update!
```

### **Fitur yang Bisa Dikelola:**
- ✅ **Berita:** Tambah, edit, hapus dengan rich editor
- ✅ **Galeri:** Upload foto dengan deskripsi
- ✅ **Pengaturan:** Nama kampung, kontak, hero text
- ✅ **Pesan:** Lihat pesan dari form kontak

## 🔒 Keamanan Admin

### **Default Login:**
- Username: `admin`
- Password: `admin123`

### **⚠️ PENTING - Ganti Password:**
1. Login ke admin panel
2. Akan ada opsi ganti password
3. Atau edit langsung di database table `admin_users`

### **Tips Keamanan:**
- Ganti password default segera
- Jangan share kredensial login
- Backup database secara rutin
- Gunakan HTTPS jika tersedia

## 🆘 Troubleshooting

### **Menu Admin Tidak Muncul:**
- Pastikan menggunakan file yang sudah diupdate
- Clear browser cache
- Check file `index.html` sudah ada menu admin

### **Dashboard.php Bisa Diakses Langsung:**
- Normal jika sudah pernah login (session masih aktif)
- Jika belum login, akan redirect ke login page

### **Database Error:**
- Check setting di `config.php`
- Pastikan database sudah dibuat dan di-import
- Test koneksi database

---

**Sekarang Anda bisa akses admin panel melalui menu "Admin" di website! 🎉**