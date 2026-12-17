# Wellbeing finishing patch

Patch ini berisi hanya file yang berubah/ditambahkan dibanding project sumber `techomfest-develop` yang diberikan.

## Fitur yang diselesaikan pada patch

1. Employee dapat melihat program wellbeing milik organisasinya, mencari/filter program, melihat detail, mendaftar, membatalkan pendaftaran sebelum program dimulai, melihat status keikutsertaan, dan mengirim/memperbarui evaluasi setelah HR menandai kehadiran sebagai `attended`.
2. HR dapat membuka detail program, melihat daftar peserta, memperbarui status peserta (`registered`, `attended`, `cancelled`), dan melihat statistik agregat. Rating rata-rata hanya ditampilkan setelah minimal 10 evaluasi. Komentar evaluasi individual tidak ditampilkan kepada HR.
3. Organization Admin dapat mengirim undangan email, melihat riwayat undangan, mengirim ulang, membatalkan, dan menerima undangan melalui tautan. Token disimpan sebagai SHA-256 hash dan berlaku 7 hari.
4. Login Wellbeing meneruskan pengguna yang membuka tautan undangan ke proses penerimaan undangan.

## Prasyarat database

Patch mengasumsikan tiga migration dari paket sebelumnya sudah disalin:
- `2026_12_17_205201_create_organization_invitations_table.php`
- `2026_12_17_205202_create_wellbeing_program_participants_table.php`
- `2026_12_17_205203_create_wellbeing_program_evaluations_table.php`

Jika belum ada, salin ketiganya dari paket `techomfest-wellbeing-finished-update.zip` sebelumnya ke `database/migrations/wellbeing/` sebelum menjalankan migration.

## Pemasangan

1. Backup project dan database.
2. Ekstrak ZIP patch ini.
3. Salin isi folder `techomfest-develop/` ke root project Laravel, izinkan overwrite file yang sama.
4. Pastikan tiga migration prasyarat di atas ada.
5. Jalankan:

```bash
php artisan migrate --path=database/migrations/wellbeing
php artisan optimize:clear
php artisan route:list --name=wellbeing
```

6. Konfigurasikan SMTP pada `.env` agar undangan email terkirim (`MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_ENCRYPTION`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME`).

## Catatan alur undangan

Penerima undangan harus sudah memiliki akun pada tabel `users`, lalu login menggunakan alamat email yang sama dengan email undangan. Pendaftaran akun baru dari tautan undangan belum termasuk patch ini karena aplikasi sumber belum menyediakan alur registrasi Wellbeing yang terhubung dengan invitation.

## Verifikasi

Pemeriksaan `php -l` berhasil untuk seluruh file PHP yang diubah/ditambahkan. Pengujian Laravel end-to-end, Blade runtime, SMTP, dan database tidak dapat dijalankan di lingkungan pembuatan patch karena dependensi `vendor` dan konfigurasi database aplikasi tidak tersedia. Jalankan checklist manual setelah pemasangan.
