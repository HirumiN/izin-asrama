# 🚪 Sistem Izin Keluar-Masuk Asrama (E-Asrama)

Sistem Informasi Manajemen Izin Keluar-Masuk Asrama adalah platform berbasis web untuk mendigitalisasi proses pengajuan, persetujuan, dan pencatatan izin mahasiswa asrama secara real-time. Dilengkapi absensi shalat, absensi kegiatan, serta rekap/ekspor CSV.

---

## 🌟 Fitur Utama

### 1. 🧑‍🎓 Dashboard Mahasiswa
- **Form Pengajuan Izin**:
  - **Pesiar**: keluar dan kembali pada hari yang sama; batas kembali mengikuti konfigurasi (default **22:00 WIB**).
  - **Bermalam Biasa**: batas kembali otomatis hari **Senin pukul 06:30 WIB**. Nilai final dihitung saat pengelola menyetujui, sehingga tidak langsung dianggap telat bila persetujuan baru diberikan setelah hari Senin.
  - **Bermalam Urgensi**: tanggal kembali dipilih mahasiswa dengan batas jam **06:30 WIB**.
- **Lapor Kembali**: selfie via kamera + validasi GPS (geofence) + pencatatan otomatis durasi keterlambatan.
- **Riwayat Izin Personal** dan status pengajuan aktif.
- **Absen Shalat** 5 waktu dan **absen kegiatan mandiri** sesuai jadwal buka/tutup yang diatur pengelola.
- **Notifikasi in-app** saat pengelola membuat kegiatan baru, lengkap dengan badge belum dibaca dan halaman daftar notifikasi.
- **Ganti Password**.

### 2. 🛡️ Dashboard Pengelola (Admin)
- Tab terpisah **Izin Pesiar** & **Izin Bermalam** untuk pengajuan pending maupun izin aktif.
- **Bulk Action**: setujui/tolak/hapus beberapa pengajuan sekaligus.
- **Persetujuan dengan jam/tanggal kembali kustom** (didukung untuk pesiar maupun bermalam).
- **Konfirmasi Lapor Kembali** dengan perhitungan keterlambatan otomatis.
- **Filter & riwayat menyeluruh** berdasarkan Nama/NIM, tanggal keluar, dan status.
- **Manajemen Mahasiswa**: tambah akun, suspend/cabut suspend, reset password ke NIM, hapus permanen.
- **Monitoring Shalat & Kegiatan** beserta statistik kehadiran.
- **Kontrol penuh absensi kegiatan**: atur jadwal buka/tutup, auto-close, buka/tutup manual, dan edit jadwal kegiatan.
- **Export CSV** untuk seluruh data utama.
- **Lihat bukti foto kepulangan** melalui route terautentikasi (foto tidak dapat diakses publik).

### 3. 🌐 Halaman Publik
- Cek status izin & absensi kegiatan berdasarkan NIM.
- Dibatasi rate limit dan **tidak menampilkan tujuan maupun jam keberangkatan/kepulangan** yang bersifat sensitif.

---

## 🛠️ Tech Stack

| Komponen | Versi |
|---|---|
| Backend | Laravel 13.x |
| PHP | ^8.3 (diuji pada 8.4) |
| Frontend | Blade + Vanilla JS + Tailwind CSS 4 |
| Asset Bundler | Vite 8 |
| Database | SQLite (default) / MySQL |
| Export | `maatwebsite/excel` 4 (CSV) |
| Testing | PHPUnit 12 |

---

## ⚙️ Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # jika memakai SQLite
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Akun demo hasil seeder:

| Peran | Email | Password |
|---|---|---|
| Pengelola | `admin@asrama.com` | `password` |
| Pembina | `pembina@asrama.com` | `password` |
| Mahasiswa | gunakan NIM yang di-seed | `password` |

> Seeder tidak idempotent. Jalankan ulang dengan `php artisan migrate:fresh --seed`.

---

## 🔐 Konfigurasi Keamanan & Operasional

Konfigurasi terpusat ada di `config/asrama.php` dan dapat dioverride lewat `.env`:

| Variabel | Default | Keterangan |
|---|---|---|
| `ASRAMA_LATITUDE` | `-8.0967762` | Latitude pusat geofence |
| `ASRAMA_LONGITUDE` | `112.1791154` | Longitude pusat geofence |
| `ASRAMA_RADIUS_METERS` | `200` | Radius toleransi lapor kembali |
| `PESIAR_MAX_RETURN_TIME` | `22:00` | Batas kembali izin pesiar |
| `BERMALAM_RETURN_TIME` | `06:30` | Batas jam kembali izin bermalam |
| `RETURN_PHOTO_DISK` | `local` | Disk privat penyimpanan bukti foto |
| `RETURN_PHOTO_MAX_BASE64_LENGTH` | `7000000` | Batas panjang string base64 |
| `RETURN_PHOTO_MAX_BYTES` | `5242880` | Batas ukuran biner foto (5 MB) |

Catatan:
- Bukti foto divalidasi tipe (JPG/PNG/WEBP) dan ukurannya, lalu disimpan pada disk privat.
- Akses foto hanya melalui `admin/permits/{permit}/return-photo` dengan middleware `auth` + `role:pengelola`.
- Route publik `/info-mahasiswa` dibatasi `throttle:30,1`.
- Login dibatasi `throttle:10,1`.

---

## 🧪 Pengujian & Kualitas Kode

```bash
php artisan test          # 78+ test (feature + unit)
./vendor/bin/pint --test  # cek format kode
./vendor/bin/pint         # perbaiki format otomatis
```

CI GitHub Actions (`.github/workflows/ci.yml`) menjalankan test suite dan pengecekan format pada setiap push/PR.

---

## 📂 Struktur File Utama

```
app/
├── Exports/                     # Export CSV (izin, mahasiswa, shalat, kegiatan)
├── Http/Controllers/
│   ├── Admin/                   # Permit, Student, Activity, PrayerMonitoring, Profile
│   ├── Student/                 # Permit, Prayer, Password
│   ├── AuthController.php
│   └── PublicInfoController.php
├── Http/Middleware/RoleMiddleware.php
└── Models/                      # User, Student, Permit, PrayerAttendance, Activity, ActivityAttendance

config/asrama.php                # Geofence, jam operasional, validasi foto
resources/views/
├── admin/dashboard.blade.php    # + partials/ (pending, active, history, modal, script)
├── student/dashboard.blade.php  # + partials/ (panel izin, sidebar, riwayat, modal, script)
├── partials/flash.blade.php
└── public/student-info.blade.php

routes/web.php                   # Route + middleware role & throttle
.github/workflows/ci.yml         # CI: test + Pint
```
