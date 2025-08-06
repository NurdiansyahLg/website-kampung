# Panduan Hosting Website Kampung

## 🎯 Pilihan Hosting Terbaik untuk Website Kampung

### 1. HOSTING SHARED (PALING MUDAH & MURAH)

#### **Hostinger (Recommended) 💰**
- **Harga:** Rp 15.000-30.000/bulan
- **Fitur:** PHP, MySQL, SSL gratis, cPanel
- **Cocok untuk:** Pemula, budget terbatas
- **Link:** hostinger.co.id

#### **Niagahoster 🇮🇩**
- **Harga:** Rp 20.000-40.000/bulan  
- **Fitur:** Support 24/7 Indonesia, PHP, MySQL
- **Cocok untuk:** Yang butuh support lokal
- **Link:** niagahoster.co.id

#### **DomaiNesia 🇮🇩**
- **Harga:** Rp 25.000-50.000/bulan
- **Fitur:** Server Indonesia, fast loading
- **Cocok untuk:** Website lokal Indonesia
- **Link:** domainesia.com

### 2. HOSTING GRATIS (UNTUK TESTING)

#### **Netlify (Static Only)**
- **Harga:** GRATIS
- **Fitur:** Auto deploy dari Git, SSL gratis
- **Cocok untuk:** Website tanpa PHP
- **Cara:** Upload folder ke netlify.com

#### **000webhost**
- **Harga:** GRATIS
- **Fitur:** PHP, MySQL, 1GB storage
- **Cocok untuk:** Testing dengan PHP
- **Link:** 000webhost.com

## 📋 LANGKAH-LANGKAH HOSTING

### A. PERSIAPAN FILE

1. **Download/Siapkan File Website**
   ```
   website kampung/
   ├── index.html
   ├── contact.php
   ├── css/style.css
   ├── js/script.js
   └── images/ (tambahkan gambar)
   ```

2. **Tambahkan Gambar**
   - Buat folder `images`
   - Upload gambar: news1.jpg, news2.jpg, news3.jpg
   - Upload gambar galeri: gallery1.jpg sampai gallery6.jpg
   - Ukuran optimal: 800x600px, format JPG/PNG

3. **Edit Konten**
   - Buka `index.html`
   - Ganti "Kampung Kita" dengan nama kampung Anda
   - Update alamat, telepon, email di bagian kontak
   - Sesuaikan berita dan informasi

### B. HOSTING DI SHARED HOSTING

#### **Langkah 1: Beli Hosting + Domain**
1. Pilih penyedia hosting (Hostinger/Niagahoster/dll)
2. Pilih paket hosting (yang termurah sudah cukup)
3. Beli domain (misal: kampungbahagia.com)
4. Lakukan pembayaran

#### **Langkah 2: Setup Hosting**
1. Login ke control panel (cPanel/hPanel)
2. Cari menu "File Manager"
3. Masuk ke folder `public_html`
4. Upload semua file website ke folder ini

#### **Langkah 3: Upload File**
```
public_html/
├── index.html          ← File utama
├── contact.php
├── css/
│   └── style.css
├── js/
│   └── script.js
└── images/
    ├── news1.jpg
    ├── gallery1.jpg
    └── ...
```

#### **Langkah 4: Test Website**
- Buka domain Anda di browser
- Check semua halaman berfungsi
- Test contact form

### C. HOSTING GRATIS DI NETLIFY

#### **Untuk Website Tanpa PHP (HTML/CSS/JS saja)**

1. **Persiapan:**
   - Hapus file `contact.php` 
   - Edit `index.html`, ganti action form ke `#`

2. **Upload ke Netlify:**
   - Buka netlify.com
   - Drag & drop folder website
   - Dapatkan URL gratis (misal: kampung123.netlify.app)

3. **Custom Domain (Opsional):**
   - Beli domain di Namecheap/Cloudflare
   - Setting DNS ke Netlify

### D. HOSTING DI VPS (ADVANCED)

#### **Untuk yang sudah berpengalaman:**

1. **Beli VPS** (DigitalOcean, Vultr, dll)
2. **Install Web Server:**
   ```bash
   # Install Apache + PHP + MySQL
   sudo apt update
   sudo apt install apache2 php mysql-server
   ```
3. **Upload file ke `/var/www/html/`**
4. **Setup domain dan SSL**

## ⚙️ KONFIGURASI TAMBAHAN

### Setup Contact Form (PHP)

1. **Edit contact.php:**
   ```php
   // Line 31: Ganti email admin
   $to = "admin@kampunganda.com";
   ```

2. **Test Email:**
   - Kirim test message
   - Check apakah email masuk
   - Jika tidak, hubungi support hosting

### Setup SSL Certificate

1. **Di cPanel/hPanel:**
   - Cari menu "SSL/TLS"
   - Enable "Let's Encrypt SSL"
   - Tunggu 5-10 menit

2. **Redirect HTTP ke HTTPS:**
   ```apache
   # Tambahkan di .htaccess
   RewriteEngine On
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

## 🔧 TROUBLESHOOTING

### Website Tidak Bisa Diakses
- **Check DNS:** Tunggu 24 jam propagasi domain
- **Check file:** Pastikan `index.html` ada di root
- **Check hosting:** Login cPanel, check status

### Gambar Tidak Muncul
- **Check path:** Pastikan folder `images/` ada
- **Check nama file:** Sesuaikan dengan yang di HTML
- **Check format:** Gunakan JPG/PNG

### Contact Form Error
- **Check PHP:** Pastikan hosting support PHP
- **Check email:** Test dengan email lain
- **Check spam:** Cek folder spam

### Website Lambat
- **Compress gambar:** Gunakan TinyPNG.com
- **Enable caching:** Aktifkan di cPanel
- **CDN:** Gunakan Cloudflare (gratis)

## 💡 TIPS OPTIMASI

### 1. SEO Optimization
```html
<!-- Tambahkan di <head> -->
<meta name="description" content="Website resmi Kampung [Nama], informasi terkini dan pelayanan warga">
<meta name="keywords" content="kampung, desa, [nama kampung], berita, pelayanan">
```

### 2. Performance
- Compress gambar sebelum upload
- Gunakan format WebP untuk gambar modern
- Minify CSS/JS untuk website lebih cepat

### 3. Security
- Update password hosting secara berkala
- Backup website rutin
- Install SSL certificate

### 4. Maintenance
- Update konten berita secara rutin
- Check broken links bulanan
- Monitor website speed

## 📞 BANTUAN LEBIH LANJUT

### Support Hosting:
- **Hostinger:** Live chat 24/7
- **Niagahoster:** WhatsApp support
- **DomaiNesia:** Ticket system

### Tutorial Video:
- YouTube: "Cara hosting website di cPanel"
- YouTube: "Upload website ke hosting"

### Community:
- Facebook Group: "Web Developer Indonesia"
- Forum: kaskus.co.id/forum/internet

---

**Selamat mencoba! Website kampung Anda akan segera online! 🚀**