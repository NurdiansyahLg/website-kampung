# Website Kampung

Website resmi kampung yang modern, responsif, dan mudah di-hosting.

## 🚀 Teknologi yang Digunakan

- **HTML5** - Struktur website
- **CSS3** - Styling dan responsive design
- **JavaScript** - Interaktivitas dan animasi
- **PHP** - Backend untuk form kontak (opsional)
- **Font Awesome** - Icons
- **Google Fonts** - Typography

## 📁 Struktur Project

```
website kampung/
├── index.html          # Halaman utama
├── contact.php         # Halaman kontak dengan PHP handler
├── css/
│   └── style.css      # File CSS utama
├── js/
│   └── script.js      # File JavaScript utama
├── images/            # Folder untuk gambar (perlu ditambahkan)
├── README.md          # Dokumentasi project
└── forge.yaml         # Konfigurasi Forge
```

## 🎨 Fitur Website

### ✅ Fitur yang Sudah Ada:
- **Responsive Design** - Tampil sempurna di semua device
- **Navigation Menu** - Menu navigasi yang smooth dengan mobile toggle
- **Hero Section** - Banner utama yang menarik
- **About Section** - Informasi tentang kampung dengan statistik
- **News Section** - Berita terkini kampung
- **Gallery** - Galeri foto dengan modal popup
- **Contact Form** - Form kontak dengan validasi
- **Footer** - Footer lengkap dengan informasi kontak
- **Smooth Scrolling** - Navigasi yang halus antar section
- **Loading Animations** - Animasi saat scroll
- **Back to Top Button** - Tombol kembali ke atas
- **Mobile Friendly** - Optimized untuk mobile device

### 🎯 Fitur Khusus:
- **Easy to Host** - Compatible dengan shared hosting
- **SEO Friendly** - Structure yang baik untuk SEO
- **Fast Loading** - Optimized untuk kecepatan
- **Cross Browser** - Compatible dengan semua browser modern

## 🚀 Cara Hosting

### 1. Hosting Shared (Recommended untuk Pemula)

**Penyedia hosting yang direkomendasikan:**
- **Hostinger** - Murah dan reliable
- **Niagahoster** - Support Indonesia yang baik
- **DomaiNesia** - Hosting lokal Indonesia
- **Rumahweb** - Hosting Indonesia terpercaya

**Langkah hosting:**
1. Beli paket hosting + domain
2. Upload semua file ke folder `public_html`
3. Pastikan file `index.html` ada di root folder
4. Website siap diakses!

### 2. Hosting Gratis (Untuk Testing)

**Platform gratis:**
- **Netlify** - Untuk static website (HTML/CSS/JS)
- **Vercel** - Untuk static dan dynamic website
- **GitHub Pages** - Untuk static website
- **000webhost** - Hosting gratis dengan PHP support

### 3. VPS/Cloud Hosting (Advanced)

**Penyedia:**
- **DigitalOcean**
- **Vultr**
- **AWS**
- **Google Cloud**

## 📝 Cara Setup

### 1. Download/Clone Project
```bash
# Jika menggunakan Git
git clone [repository-url]

# Atau download ZIP dan extract
```

### 2. Tambahkan Gambar
Buat folder `images/` dan tambahkan gambar:
```
images/
├── news1.jpg          # Gambar berita 1
├── news2.jpg          # Gambar berita 2
├── news3.jpg          # Gambar berita 3
├── gallery1.jpg       # Gambar galeri 1-6
├── gallery2.jpg
├── gallery3.jpg
├── gallery4.jpg
├── gallery5.jpg
└── gallery6.jpg
```

### 3. Kustomisasi Konten
Edit file `index.html` untuk:
- Ganti nama kampung
- Update informasi kontak
- Ubah berita dan konten
- Sesuaikan warna dan styling di `css/style.css`

### 4. Setup Contact Form (Opsional)
Jika menggunakan PHP hosting:
1. Edit `contact.php`
2. Ganti email admin di line 31
3. Konfigurasi email server jika diperlukan

## 🎨 Kustomisasi

### Mengubah Warna
Edit file `css/style.css`, cari variabel warna:
```css
/* Warna utama kampung */
--primary-color: #2c5530;    /* Hijau tua */
--secondary-color: #4a7c59;  /* Hijau muda */
--accent-color: #ffd700;     /* Emas */
```

### Mengubah Font
Tambahkan Google Fonts di `index.html`:
```html
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
```

### Menambah Section Baru
Copy struktur section yang ada dan sesuaikan konten.

## 📱 Browser Support

- ✅ Chrome (Latest)
- ✅ Firefox (Latest)
- ✅ Safari (Latest)
- ✅ Edge (Latest)
- ✅ Mobile Browsers

## 🔧 Troubleshooting

### Gambar Tidak Muncul
- Pastikan folder `images/` ada
- Check nama file gambar sesuai dengan yang di HTML
- Pastikan format gambar supported (jpg, png, gif, webp)

### Contact Form Tidak Berfungsi
- Pastikan hosting support PHP
- Check konfigurasi email di `contact.php`
- Test dengan hosting yang support mail() function

### Website Lambat
- Compress gambar sebelum upload
- Gunakan format WebP untuk gambar
- Enable GZIP compression di hosting

## 📞 Support

Jika ada pertanyaan atau butuh bantuan:
1. Baca dokumentasi ini dulu
2. Check troubleshooting section
3. Hubungi developer

## 📄 License

Project ini bebas digunakan untuk keperluan kampung/desa.

## 🔄 Update Log

### Version 1.0 (Current)
- ✅ Initial release
- ✅ Responsive design
- ✅ Contact form with PHP
- ✅ Gallery with modal
- ✅ News section
- ✅ Mobile navigation

### Planned Features
- 📅 Admin panel untuk update konten
- 📅 Database integration
- 📅 User registration/login
- 📅 Event calendar
- 📅 Online payment integration

---

**Dibuat dengan ❤️ untuk kemajuan kampung Indonesia**