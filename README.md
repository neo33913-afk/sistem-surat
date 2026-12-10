# Sistem Informasi Pengajuan Surat (E-Surat)

Aplikasi web untuk mengelola proses pengajuan surat menyurat secara digital—mulai dari pengisian permohonan oleh siswa, verifikasi berkas oleh bagian Tata Usaha (TU), persetujuan oleh pejabat/kepala sekolah, pembuatan nomor surat otomatis, hingga pembuatan dokumen surat dalam format PDF.

## Fitur Utama

* **Autentikasi Multi-Peran:** Hak akses terpisah untuk **Siswa**, **Tata Usaha (TU)**, **Kepala Sekolah**, dan **Admin**.
* **Pengajuan Surat oleh Siswa:** Memilih jenis surat, mengisi formulir keperluan, serta mengunggah berkas persyaratan.
* **Verifikasi & Penerusan Berkas (TU):** Memeriksa kelengkapan data/berkas; dapat mengembalikan pengajuan jika belum lengkap atau meneruskannya ke pejabat jika sudah lengkap.
* **Persetujuan Pejabat:** Meninjau surat yang telah diverifikasi TU untuk disetujui atau ditolak.
* **Penomoran Otomatis & Export PDF:** Menghasilkan nomor surat otomatis dan dokumen `.pdf` untuk surat yang telah disetujui.
* **Pemantauan Status & Unduh:** Siswa dapat memantau status pengajuan secara *real-time* dan mengunduh surat yang sudah selesai.

## Akun Demo

Gunakan kredensial berikut untuk menguji masing-masing peran pada aplikasi:

| Peran | Username / NIS | Password |
| :--- | :--- | :--- |
| **Siswa** | `1001` | `password` |
| **Tata Usaha (TU)** | `tu` | `password` |
| **Kepala Sekolah** | `kepsek` | `password` |
| **Admin** | `admin` | `password` |

> **Catatan:** Akun di atas ditujukan untuk keperluan demonstrasi/pengujian lokal. Ganti password jika aplikasi digunakan di lingkungan produksi.

## Teknologi yang Digunakan

* **Frontend:** HTML5, CSS3, JavaScript *(sesuaikan jika memakai Bootstrap/Tailwind)*
* **Backend:** *(isi sesuai proyek, misal: PHP / Laravel / Node.js)*
* **Database:** MySQL / MariaDB *(file `.sql` disertakan pada repository/folder pengumpulan)*
* **Library / Fitur Tambahan:** *(isi library generate PDF yang dipakai, misal: DomPDF / FPDF / TCPDF)*

## Instalasi & Menjalankan Aplikasi

1. **Siapkan Folder Proyek**
   Salin folder *source code* ke direktori server lokal (misalnya `htdocs` pada XAMPP atau folder proyek pilihanmu).
2. **Import Database**
   * Buat database baru di MySQL / phpMyAdmin (contoh: `db_surat`).
   * Import file `.sql` yang tersedia ke dalam database tersebut.
3. **Konfigurasi Koneksi Database**
   Sesuaikan nama database, *host*, *username*, dan *password* pada file konfigurasi koneksi aplikasi.
4. **Jalankan di Browser**
   Akses URL aplikasi melalui browser lokal(http://localhost/sistem-surat/landingPages.html), lalu masuk menggunakan salah satu **Akun Demo** di atas.

## Alur Singkat Penggunaan

1. **Siswa** login, memilih jenis surat, mengisi formulir, dan mengunggah persyaratan.
2. Sistem menyimpan pengajuan dengan status **Menunggu Verifikasi TU**.
3. **TU** memeriksa data dan berkas:
   * Jika **belum lengkap**, pengajuan dikembalikan ke siswa untuk diperbaiki.
   * Jika **lengkap**, pengajuan diteruskan ke pejabat.
4. **Pejabat** memberikan **persetujuan** atau **penolakan**.
5. Jika **disetujui**, sistem membuat nomor surat otomatis dan menghasilkan dokumen surat **PDF**.
6. **Siswa** melihat status terbaru dan mengunduh surat yang sudah selesai.

## Struktur Folder *(Sesuaikan dengan Proyekmu)*

```text
├── config/          # Konfigurasi database & pengaturan aplikasi
├── controllers/     # Logika proses (auth, pengajuan, verifikasi, cetak PDF)
├── views/           # Tampilan halaman (login, dashboard, form, verifikasi)
├── assets/          # File CSS, JS, gambar, dan berkas unggahan/PDF
└── database.sql     # File struktur & data awal database
