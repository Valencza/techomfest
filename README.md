# Wellbeing — Employee Wellbeing Assistant

Aplikasi **Employee Wellbeing Assistant** untuk membantu karyawan melakukan check-in wellbeing, memahami kondisi kesehariannya melalui self-assessment, memperoleh rekomendasi aktivitas, serta mengikuti program wellbeing yang disediakan organisasi.

Aplikasi juga menyediakan dashboard dan insight untuk HR serta pengelolaan organisasi oleh Organization Admin. Modul analisis ekspresi wajah merupakan fitur pendukung berbasis kamera dan model klasifikasi; hasilnya bukan diagnosis medis maupun penilaian kinerja karyawan.

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Role Pengguna](#role-pengguna)
- [Teknologi](#teknologi)
- [Persyaratan](#persyaratan)
- [Instalasi](#instalasi)
- [Konfigurasi Environment](#konfigurasi-environment)
- [Database dan Seeder](#database-dan-seeder)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Face Analysis](#face-analysis)
- [Struktur Modul](#struktur-modul)
- [Catatan Privasi dan Penggunaan](#catatan-privasi-dan-penggunaan)
- [Troubleshooting](#troubleshooting)

## Fitur Utama

### Employee

- Dashboard wellbeing pribadi.
- Check-in wellbeing.
- Self-assessment.
- Face analysis menggunakan kamera (opsional, bergantung pada ketersediaan model dan izin kamera).
- Rekomendasi wellbeing berdasarkan data check-in dan assessment.
- Feedback terhadap rekomendasi.
- Riwayat check-in dan detail hasil.
- Melihat, mendaftar, membatalkan pendaftaran, dan memberikan evaluasi program wellbeing.

### HR

- Dashboard dan insight wellbeing organisasi.
- Melihat ringkasan data wellbeing secara agregat.
- Membuat dan mengelola program wellbeing.
- Mengelola kehadiran peserta program.
- Membuat, melihat, dan mengekspor laporan wellbeing ke PDF.

### Organization Admin

- Dashboard organisasi.
- Mengelola informasi organisasi.
- Mengelola departemen.
- Mengelola anggota dan role organisasi.
- Mengirim, mengirim ulang, dan membatalkan undangan anggota.
- Mengelola pengaturan organisasi.

## Role Pengguna

| Role | Tanggung jawab utama |
|---|---|
| `employee` | Mengisi check-in dan assessment, melihat rekomendasi dan riwayat, serta mengikuti program. |
| `hr` | Memantau insight agregat dan mengelola program serta laporan wellbeing. |
| `admin` | Mengelola organisasi, departemen, anggota, undangan, dan pengaturan organisasi. |

Akses modul dibatasi melalui middleware keanggotaan organisasi (`wellbeing.member:<role>`).

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP, Laravel 8 |
| Frontend | Blade, JavaScript, Laravel Mix |
| Styling | Tailwind CSS dan aset CSS proyek |
| Database | PostgreSQL (konfigurasi koneksi melalui Laravel; sesuaikan driver dan ekstensi PHP) |
| Face detection | face-api.js — TinyFaceDetector dan FaceLandmark68Net |
| Face classification | TensorFlow.js dengan model VGG19 custom |
| Export laporan | Laravel DomPDF |

> `composer.json` pada basis kode menggunakan Laravel `^8.75`. Pastikan versi PHP dan ekstensi yang terpasang kompatibel dengan dependency proyek. `package.json` menggunakan Laravel Mix 6.

## Persyaratan

- PHP yang kompatibel dengan dependency Laravel proyek.
- Composer.
- Node.js dan npm.
- PostgreSQL atau database lain yang memang dikonfigurasi dan didukung oleh instalasi proyek.
- Ekstensi PHP yang dibutuhkan Laravel dan driver database, misalnya `pdo_pgsql` untuk PostgreSQL.
- Git (opsional, untuk clone repository).

## Instalasi

### 1. Clone repository

```bash
git clone -b develop <URL_REPOSITORY>
cd techomfest-develop
```

Ganti `<URL_REPOSITORY>` dengan URL repository yang digunakan tim.

### 2. Install dependency backend

```bash
composer install
```

### 3. Install dependency frontend

```bash
npm install
```

### 4. Siapkan file environment

Linux/macOS/WSL:

```bash
cp .env.example .env
```

Windows Command Prompt:

```bat
copy .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### 5. Atur koneksi database

Edit `.env` dan sesuaikan konfigurasi database lokal. Contoh untuk PostgreSQL:

```dotenv
APP_NAME="Wellbeing Assistant"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=wellbeing
DB_USERNAME=postgres
DB_PASSWORD=your_database_password
```

Pastikan database `wellbeing` sudah dibuat dan ekstensi PHP `pdo_pgsql` aktif. Jangan menggunakan contoh kredensial di atas sebagai kredensial server produksi.

> File `.env.example` pada repository dapat berisi konfigurasi lama. Gunakan konfigurasi database yang sesuai dengan environment pengembangan tim; jangan menyalin konfigurasi MySQL lama jika database yang digunakan adalah PostgreSQL.

### 6. Jalankan migration

Untuk database pengembangan baru yang memang masih kosong:

```bash
php artisan migrate
```

Jangan menjalankan `migrate:fresh` pada database yang sudah berisi data penting karena perintah tersebut menghapus seluruh tabel sebelum migration dijalankan ulang.

### 7. Build asset frontend

Untuk development:

```bash
npm run development
```

Atau gunakan watcher:

```bash
npm run watch
```

Untuk build production:

```bash
npm run production
```

## Konfigurasi Environment

Variabel penting yang perlu diperiksa di `.env`:

| Variabel | Kegunaan |
|---|---|
| `APP_NAME` | Nama aplikasi. |
| `APP_ENV` | Environment aplikasi (`local`, `staging`, atau `production`). |
| `APP_KEY` | Kunci enkripsi Laravel; buat dengan `php artisan key:generate`. |
| `APP_DEBUG` | Aktifkan hanya untuk pengembangan lokal. Matikan di production. |
| `APP_URL` | URL aplikasi. |
| `DB_CONNECTION` | Driver database, misalnya `pgsql`. |
| `DB_HOST` | Host database. |
| `DB_PORT` | Port database, PostgreSQL umumnya `5432`. |
| `DB_DATABASE` | Nama database. |
| `DB_USERNAME` | Username database. |
| `DB_PASSWORD` | Password database. |
| `WELLBEING_SEED_PASSWORD` | Opsional: password awal untuk akun demo baru yang dibuat oleh seeder. Default `password123`. |

Jangan commit file `.env`, token, API key, password database, atau kredensial layanan eksternal ke repository.

## Database dan Seeder

Migration modul wellbeing berada di:

```text
database/migrations/wellbeing/
```

Seeder role awal:

```bash
php artisan db:seed --class=WellbeingRoleSeeder
```

Seeder data demo tambahan (jika file `database/seeders/WellbeingDemoSeeder.php` sudah tersedia di branch lokal):

```bash
php artisan db:seed --class=WellbeingDemoSeeder
```

Seeder demo menyiapkan organisasi, departemen, akun anggota, kategori dan rekomendasi, check-in, self-assessment, program, serta data pendukung untuk pengujian modul. Seeder dirancang menggunakan pendekatan `firstOrCreate` pada sebagian besar data agar dapat diperiksa/dijalankan kembali tanpa membuat duplikasi untuk record yang sama.

**Catatan:** data face analysis yang dibuat oleh seeder demo diberi `model_version` `demo-synthetic-not-real-inference`. Data tersebut adalah data simulasi untuk kebutuhan tampilan/pengujian, bukan hasil inferensi kamera sungguhan.

Setelah menjalankan seeder, lihat [CREDENTIAL.md](CREDENTIAL.md) untuk akun demo. Akun yang sudah ada tidak otomatis diubah password-nya oleh `firstOrCreate`; password `password123` berlaku untuk akun baru yang dibuat seeder, kecuali `WELLBEING_SEED_PASSWORD` diatur.

## Menjalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Buka:

```text
http://127.0.0.1:8000
```

Root aplikasi diarahkan ke halaman login Wellbeing. Halaman login tersedia di:

```text
/wellbeing/login
```

## Face Analysis

Modul face analysis pada aplikasi Wellbeing menggunakan pendekatan berikut:

1. Browser meminta izin akses kamera melalui `getUserMedia`.
2. face-api.js menggunakan TinyFaceDetector untuk mendeteksi area wajah.
3. Area wajah diproses menjadi input model.
4. Model VGG19 custom yang dijalankan melalui TensorFlow.js menghasilkan skor untuk tujuh kelas ekspresi: `angry`, `disgust`, `fear`, `happy`, `neutral`, `sad`, dan `surprise`.
5. Hasil yang memenuhi ambang confidence dapat dikirim dan disimpan sebagai data analisis.

Komponen JavaScript berada di:

```text
public/assets/js/face/
```

Model browser diharapkan tersedia di bawah:

```text
public/models/
```

Contoh struktur model:

```text
public/models/
├── tiny_face_detector_model-weights_manifest.json
├── tiny_face_detector_model-shard1
├── face_landmark_68_model-weights_manifest.json
├── face_landmark_68_model-shard1
└── vgg/
    ├── model.json
    └── group1-shard*.bin
```

Pastikan seluruh file shard yang dirujuk `model.json` ikut tersedia. Kamera browser umumnya hanya dapat diakses melalui HTTPS atau `localhost`/`127.0.0.1`. Pengguna harus memberikan izin kamera.

Untuk detail pipeline, konfigurasi, dan troubleshooting model, lihat [README_face_detection.md](README_face_detection.md). Dokumentasi tersebut juga memuat konteks implementasi modul kamera dari basis kode sebelumnya; sesuaikan endpoint dan konteksnya dengan modul Wellbeing yang sedang digunakan.

## Struktur Modul

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Employee/             # Fitur karyawan
│   │   ├── HR/                   # Dashboard, insight, report, program
│   │   ├── OrganizationAdmin/    # Pengelolaan organisasi
│   │   └── Wellbeing/Auth/       # Autentikasi Wellbeing
│   └── Middleware/Wellbeing/     # Pemeriksaan role/keanggotaan
└── Models/Wellbeing/             # Model domain Wellbeing

database/
├── migrations/wellbeing/         # Migration modul Wellbeing
└── seeders/                      # Seeder data awal/demo

resources/views/wellbeing/
├── employee/
├── hr/
├── organization-admin/
├── auth/
└── components/

routes/wellbeing.php              # Route modul Wellbeing
public/assets/js/face/             # Pipeline deteksi/analisis wajah
public/models/                     # File model machine learning browser
```

## Catatan Privasi dan Penggunaan

- Face analysis merupakan fitur pendukung dan tidak boleh diperlakukan sebagai diagnosis kesehatan mental atau diagnosis medis.
- Hasil ekspresi wajah memiliki keterbatasan dan dapat dipengaruhi pencahayaan, posisi wajah, kualitas kamera, serta karakteristik data/model.
- Jangan menggunakan hasil face analysis atau self-assessment untuk menghukum, memberi peringkat, atau mengevaluasi performa kerja individu.
- Dashboard HR sebaiknya digunakan untuk memahami pola wellbeing secara agregat, bukan membuka informasi sensitif individu.
- Jelaskan tujuan pengumpulan data dan minta persetujuan pengguna sebelum mengakses kamera.
- Data simulasi dari seeder harus dibedakan dengan data hasil penggunaan aplikasi yang sebenarnya.

## Troubleshooting

| Masalah | Hal yang perlu diperiksa |
|---|---|
| Database connection refused | Pastikan PostgreSQL aktif, host/port benar, database tersedia, dan `pdo_pgsql` aktif. |
| `could not find driver` | Instal/aktifkan ekstensi PHP sesuai driver database, misalnya `pdo_pgsql`. |
| Perubahan `.env` tidak terbaca | Jalankan `php artisan config:clear`. |
| Class seeder tidak ditemukan | Pastikan file seeder ada di `database/seeders/`, namespace `Database\Seeders`, lalu jalankan `composer dump-autoload`. |
| Asset tidak berubah | Jalankan `npm run development` atau `npm run watch`. |
| Kamera tidak dapat dibuka | Periksa izin kamera dan gunakan HTTPS atau localhost. |
| Model face analysis gagal dimuat | Periksa URL model, file manifest, seluruh shard, dan kecocokan versi TensorFlow.js. |
| Ekspresi sering `neutral` atau confidence rendah | Periksa kualitas data/model, pencahayaan, ukuran crop, dan ambang confidence. Jangan menganggap hasil model sebagai kebenaran kondisi emosional pengguna. |

## Kontribusi

1. Buat branch fitur atau perbaikan dari branch pengembangan tim.
2. Lakukan perubahan dan pengujian lokal.
3. Pastikan tidak ada file `.env`, password, token, atau data pribadi yang ikut di-commit.
4. Buat commit dengan pesan yang menjelaskan perubahan.
5. Ajukan Pull Request ke branch target sesuai alur kerja tim.

## Lisensi

Periksa ketentuan lisensi repository dan dependency pihak ketiga sebelum mendistribusikan aplikasi. Laravel menggunakan lisensi MIT; lisensi framework tidak otomatis menentukan lisensi seluruh kode dan aset proyek ini.
