# 🔍 Konversi QR Code ke Teks (QR to Text Converter)

Aplikasi web modern, instan, dan elegan berbasis **Minimalist UI** untuk mengekstrak dan mendekode isi teks, tautan URL, atau string payload QRIS dari gambar QR Code.

---

## ✨ Fitur Utama

- ⚡ **Instant Client-Side Decoding**: Proses decoding berjalan 100% instan di browser menggunakan engine Canvas + jsQR tanpa delay upload ke server.
- 📋 **Dukungan Clipboard Paste (`Ctrl + V`)**: Langsung tempel screenshot QR Code dari clipboard ke halaman tanpa perlu menyimpan file terlebih dahulu.
- 📂 **Drag & Drop Upload**: Mendukung berbagai format gambar (`PNG`, `JPG`, `JPEG`, `WEBP`, `GIF`, `SVG`).
- 📷 **Live Camera Scanner**: Pemindaian langsung menggunakan kamera webcam/HP secara *real-time*.
- 🏷️ **Smart QRIS & URL Detector**: Otomatis mendeteksi payload QRIS (EMVCo) beserta rincian nama merchant, serta mendeteksi tautan URL aktif.
- 📋 **One-Click Copy**: Tombol salin teks ke clipboard dengan notifikasi toast yang halus.
- 🌓 **Minimalist UI & Dual-Mode Theme**: Dukungan tema Dark/Light otomatis yang tersimpan di `localStorage` dan menyesuaikan preferensi perangkat (*zero-FOUC*).

---

## 🚀 Cara Instalasi & Menjalankan

### 1. Clone Repositori
```bash
git clone https://github.com/fajsenug/konversi-qrcode-ke-teks.git
```

### 2. Buka di Browser
Buka direktori ini di browser web melalui server lokal XAMPP:
```text
http://localhost/fajsenug/konversi-qrcode-ke-teks/
```

---

## 🌐 Ekosistem & Repositori Terkait

Koleksi proyek open-source pendukung dari **DAWN WEBDEV** untuk pemrosesan QRIS, QR Code, dan Barcode:

| No | Repositori | Deskripsi | Tautan GitHub |
|:---:|---|---|---|
| 1 | **`php-qris-statis-ke-dinamis`** | Generator & library konversi QRIS statis ke dinamis (Endroid PNG/SVG/WebP) | [fajsenug/php-qris-statis-ke-dinamis](https://github.com/fajsenug/php-qris-statis-ke-dinamis) |
| 2 | **`konversi-qris-ke-teks`** | Scanner gambar QRIS, pembaca payload mentah, dan EMVCo TLV Inspector | [fajsenug/konversi-qris-ke-teks](https://github.com/fajsenug/konversi-qris-ke-teks) |
| 3 | **`konversi-qrcode-ke-teks`** | Universal QR Code Scanner & Inspector (Wi-Fi, vCard, WhatsApp, URL, Teks) | [fajsenug/konversi-qrcode-ke-teks](https://github.com/fajsenug/konversi-qrcode-ke-teks) |
| 4 | **`konversi-barcode-ke-teks`** | Multi-Format 1D & 2D Barcode Decoder (EAN-13, Code 128, UPC, Code 39) | [fajsenug/konversi-barcode-ke-teks](https://github.com/fajsenug/konversi-barcode-ke-teks) |

---

## 📄 Lisensi

Proyek ini dirilis di bawah lisensi [MIT License](LICENSE) &copy; 2026 **DAWN WEBDEV**.
