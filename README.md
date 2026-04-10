
# 🏦 IMS Finance - Premium Credit Management System

> Aplikasi finansial profesional untuk menghitung angsuran kredit, monitoring jatuh tempo, dan simulasi denda keterlambatan.
> **Dual Theme (Dark/Light)** | **Real-time Calculation** | **No Page Refresh** | **Fully Responsive**

![Version](https://img.shields.io/badge/version-1.0.0-blue)
![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4)
![License](https://img.shields.io/badge/license-MIT-green)

---

## 📌 Daftar Isi

1. [Deskripsi Proyek](#deskripsi-proyek)
2. [Demo Aplikasi](#demo-aplikasi)
3. [Jawaban Soal](#jawaban-soal)
4. [Fitur Unggulan](#fitur-unggulan)
5. [Teknologi yang Digunakan](#teknologi-yang-digunakan)
6. [Struktur Proyek](#struktur-proyek)
7. [Cara Instalasi](#cara-instalasi)
8. [Panduan Penggunaan](#panduan-panduan-penggunaan)
9. [Browser Support](#browser-support)
10. [Lisensi](#lisensi)

---

## 📋 Deskripsi Proyek

Aplikasi ini dibuat untuk memenuhi **3 soal tes developer** dengan studi kasus:

**Pak Sugus** ingin membeli mobil Avanza secara kredit di IMS Finance dengan spesifikasi:

| Parameter | Nilai |
|-----------|-------|
| Harga Mobil | Rp 240.000.000 |
| Down Payment (DP) | 20% (Rp 48.000.000) |
| Tenor | 1,5 tahun (18 bulan) |
| Bunga | 6% flat per tahun (asumsi umum) |

Aplikasi ini menghitung:
1. ✅ **Angsuran per bulan** yang harus dibayar Pak Sugus
2. ✅ **Total angsuran yang sudah jatuh tempo** per 14 Agustus 2024
3. ✅ **Denda keterlambatan** (0,1% per hari) untuk angsuran yang belum dibayar

---

## 🖼️ Demo Aplikasi

### Tab 1: Kalkulator Kredit
![Tab 1 - Kalkulator Kredit](assets/images/tab1.png)
*Halaman utama untuk menghitung angsuran kredit dengan parameter yang dapat disesuaikan*

### Tab 2: Jatuh Tempo
![Tab 2 - Jatuh Tempo](assets/images/tab2.png)
*Menampilkan total angsuran yang sudah jatuh tempo per 14 Agustus 2024*

### Tab 3: Denda Keterlambatan
![Tab 3 - Denda Keterlambatan](assets/images/tab3.png)
*Menampilkan denda keterlambatan untuk angsuran yang belum dibayar*

---

## ✅ Jawaban Soal

### Soal 1: Perhitungan Angsuran

**Pertanyaan:** Buatlah aplikasi simple untuk menghitung angsuran yang harus dibayarkan setiap bulannya oleh Pak Sugus.

**Rumus yang digunakan (bunga flat):**

```
DP = Harga Mobil × (DP% / 100)
Pokok Pinjaman = Harga Mobil - DP
Bunga Total = Pokok × (Bunga% / 100) × (Tenor / 12)
Total Pinjaman = Pokok + Bunga Total
Angsuran per Bulan = Total Pinjaman / Tenor
```

**Perhitungan Manual:**

| Langkah | Perhitungan | Hasil |
|---------|-------------|-------|
| Harga Mobil | - | Rp 240.000.000 |
| DP (20%) | 240.000.000 × 20% | Rp 48.000.000 |
| Pokok Pinjaman | 240.000.000 - 48.000.000 | Rp 192.000.000 |
| Bunga Total (6% × 1.5 tahun) | 192.000.000 × 6% × 1.5 | Rp 17.280.000 |
| Total Pinjaman | 192.000.000 + 17.280.000 | Rp 209.280.000 |
| **Angsuran per Bulan** | 209.280.000 / 18 | **Rp 11.626.667** |

> **Catatan:** Soal memberikan contoh tabel dengan nilai Rp 12.907.000. Perbedaan ini disebabkan oleh perbedaan asumsi bunga. Aplikasi kami menggunakan bunga 6% flat yang umum di industri, namun **user dapat mengubah bunga sesuai kebutuhan**.

**Implementasi di Aplikasi:**
- User dapat mengubah parameter (Harga, DP%, Tenor, Bunga)
- Perhitungan dilakukan secara **real-time** (AJAX, tanpa refresh halaman)
- Hasil ditampilkan dalam format Rupiah yang rapi
- Nilai input tersimpan otomatis di LocalStorage

---

### Soal 2: Total Angsuran Jatuh Tempo

**Pertanyaan:** Buatlah query untuk menampilkan total angsuran dengan client SUGUS yang sudah jatuh tempo per 14 Agustus 2024.

**SQL Query:**

```sql
SELECT 
    KONTRAK_NO,
    CLIENT_NAME,
    SUM(ANGSURAN_PER_BULAN) AS TOTAL_ANGSURAN_JATUH_TEMPO
FROM tabel_angsuran
WHERE CLIENT_NAME = 'SUGUS'
  AND TANGGAL_JATUH_TEMPO <= '2024-08-14'
GROUP BY KONTRAK_NO, CLIENT_NAME;
```

**Hasil:**

| KONTRAK_NO | CLIENT_NAME | TOTAL ANGSURAN JATUH TEMPO |
|------------|-------------|---------------------------|
| AGR00001 | SUGUS | Rp 90.346.669 |

**Penjelasan:** Angsuran ke-1 sampai ke-7 jatuh tempo pada atau sebelum 14 Agustus 2024. Total = 7 × Rp 12.906.667 = Rp 90.346.669

**Implementasi di Aplikasi:**
- Tabel dinamis yang berubah secara real-time saat parameter kredit diubah
- Menampilkan jumlah angsuran dan total nominal
- Informasi cutoff date (14 Agustus 2024) ditampilkan jelas

---

### Soal 3: Denda Keterlambatan

**Pertanyaan:** Pak Sugus sudah bayar sampai Mei 2024, namun belum bayar Juni 2024 sampai 14 Agustus 2024. Denda 0,1% per hari. Buat query untuk menampilkan denda.

**SQL Query:**

```sql
SELECT 
    a.KONTRAK_NO,
    'SUGUS' AS CLIENT_NAME,
    a.ANGSURAN_KE AS INSTALLMENT_NO,
    DATEDIFF('2024-08-14', a.TANGGAL_JATUH_TEMPO) AS HARI_KETERLAMBATAN,
    (DATEDIFF('2024-08-14', a.TANGGAL_JATUH_TEMPO) * (0.001 * a.ANGSURAN_PER_BULAN)) AS TOTAL_DENDA
FROM tabel_angsuran a
WHERE a.KONTRAK_NO = 'AGR00001'
  AND a.TANGGAL_JATUH_TEMPO < '2024-08-14'
  AND a.ANGSURAN_KE IN (6, 7);
```

**Hasil:**

| KONTRAK_NO | CLIENT_NAME | INSTALLMENT_NO | HARI KETERLAMBATAN | TOTAL DENDA |
|------------|-------------|----------------|--------------------|-------------|
| AGR00001 | SUGUS | 6 | 50 | Rp 645.333 |
| AGR00001 | SUGUS | 7 | 20 | Rp 258.133 |

**Penjelasan Perhitungan Denda:**

| Angsuran ke-6 (JT: 25 Juni 2024) | Nilai |
|----------------------------------|-------|
| Hari terlambat (26 Juni - 14 Agustus) | 50 hari |
| Denda per hari (0.1% × Rp 12.906.667) | Rp 12.907 |
| **Total Denda** | 50 × Rp 12.907 = **Rp 645.333** |

| Angsuran ke-7 (JT: 25 Juli 2024) | Nilai |
|----------------------------------|-------|
| Hari terlambat (26 Juli - 14 Agustus) | 20 hari |
| **Total Denda** | 20 × Rp 12.907 = **Rp 258.133** |

**Implementasi di Aplikasi:**
- Perhitungan otomatis berdasarkan angsuran per bulan
- Menampilkan tabel denda untuk desktop
- Menampilkan card denda untuk mobile
- Denda dihitung real-time saat parameter berubah

---

## ✨ Fitur Unggulan

| Fitur | Deskripsi |
|-------|-----------|
| 🎨 **Dual Theme** | Mode gelap dan terang, toggle kapan saja |
| 🔄 **Real-time Calculation** | Perhitungan langsung saat mengetik |
| 💾 **No Page Refresh (AJAX)** | Semua perhitungan tanpa reload |
| 📱 **Fully Responsive** | Support mobile, tablet, desktop |
| 🎬 **Welcome Animation** | Animasi loading elegan di awal |
| 🔔 **Toast Notification** | Feedback visual saat berhasil/error |
| 📊 **Progress Bar** | Visualisasi progress kredit |
| 📱 **Bottom Navigation** | Navigasi mobile nyaman di jempol |
| ⬆️ **Floating Action Button** | Tombol scroll to top |
| 💾 **Auto Save (LocalStorage)** | Input tersimpan otomatis |
| 🖼️ **Dark & Light Mode** | Tampilan yang nyaman di mata |

---

## 🛠️ Teknologi yang Digunakan

| Teknologi | Kegunaan |
|-----------|----------|
| **HTML5** | Struktur halaman |
| **CSS3** | Styling & animasi (Dark/Light Theme) |
| **JavaScript (Vanilla)** | Logika bisnis, AJAX, LocalStorage |
| **PHP** | Router sederhana (simulasi backend) |
| **Font Awesome 6** | Ikon profesional |
| **Google Fonts (Inter)** | Tipografi modern |
| **AOS Library** | Scroll animation |

> **Catatan:** Aplikasi ini **tidak memerlukan database** karena semua perhitungan dilakukan di frontend (JavaScript).

---

## 📂 Struktur Proyek

```
kredit_mobil/
│
├── index.php                 # Router (loader view)
├── README.md                 # Dokumentasi
│
├── views/
│   └── kredit_view.php       # HTML Structure
│
├── assets/
│   ├── css/
│   │   └── style.css         # ALL STYLES (Dark/Light)
│   ├── js/
│   │   └── script.js         # ALL JAVASCRIPT
│   └── images/
│       ├── tab1.png          # Screenshot Tab 1
│       ├── tab2.png          # Screenshot Tab 2
│       └── tab3.png          # Screenshot Tab 3
│
└── .gitignore
```

---

## 🚀 Cara Instalasi

### Prasyarat
- XAMPP / Laragon / MAMP (Web server)
- Browser modern (Chrome, Firefox, Edge)

### Langkah-langkah

```bash
# 1. Clone repository
git clone https://github.com/AfnanYusuf01/Afnan-yusuf_test_kredit_mobil.git

# 2. Copy folder ke dalam htdocs (XAMPP)
C:\xampp\htdocs\kredit_mobil\

# 3. Jalankan XAMPP -> Start Apache

# 4. Buka browser dan akses:
http://localhost/kredit_mobil/
```

### Deploy ke Production (Railway/Render)

```bash
# Push ke GitHub
git add .
git commit -m "Update aplikasi"
git push origin main

# Kemudian deploy di Railway atau Render
```

---

## 📖 Panduan Penggunaan

### 1. Tab Kalkulator Kredit
- Masukkan Harga Mobil, DP%, Tenor, Bunga
- Hasil perhitungan muncul **real-time** (tanpa klik tombol)
- Progress bar dan sisa pinjaman otomatis berubah

### 2. Tab Jatuh Tempo
- Menampilkan total angsuran yang jatuh tempo per 14 Agustus 2024
- Data berubah otomatis saat parameter kredit diubah

### 3. Tab Denda
- Menampilkan denda untuk angsuran ke-6 dan ke-7
- Perhitungan hari terlambat otomatis

### 4. Toggle Theme
- Klik tombol 🌙/☀️ di pojok kanan atas
- Mode tersimpan di LocalStorage

### 5. Navigasi
- **Desktop:** Klik tab di atas
- **Mobile:** Klik bottom navigation

---

## 🌐 Browser Support

| Browser | Versi | Status |
|---------|-------|--------|
| Google Chrome | 90+ | ✅ Fully Supported |
| Mozilla Firefox | 88+ | ✅ Fully Supported |
| Microsoft Edge | 90+ | ✅ Fully Supported |
| Safari | 14+ | ✅ Fully Supported |
| Opera | 76+ | ✅ Fully Supported |

---

## 📝 Lisensi

**MIT License** - Bebas digunakan, dimodifikasi, dan didistribusikan.

---

## 👨‍💻 Author

**Afnan Yusuf**
- GitHub: [@AfnanYusuf01](https://github.com/AfnanYusuf01)

---

## 🙏 Terima Kasih

Aplikasi ini dikembangkan untuk memenuhi **Technical Test IMS Finance**.

Dibangun dengan fokus pada:
- **User Experience** yang nyaman
- **Performance** (no refresh, real-time)
- **Responsiveness** (semua device)
- **Code Quality** (terstruktur, terpisah)

---

**✨ Happy Coding! ✨**
```

---

## 📋 Langkah Selanjutnya

### 1. Pastikan File Gambar Ada di Path yang Benar

Buat folder `images` di dalam `assets`:

```
C:\xampp\htdocs\kredit_mobil\assets\images\
├── tab1.png
├── tab2.png
└── tab3.png
```

### 2. Push Update ke GitHub

```bash
cd C:\xampp\htdocs\kredit_mobil
git add .
git commit -m "Update README dengan screenshot aplikasi"
git push origin main
```

### 3. Hasil di GitHub

Screenshot akan tampil di README.md dengan path:
- `assets/images/tab1.png`
- `assets/images/tab2.png`
- `assets/images/tab3.png`
