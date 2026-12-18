# Demo Credentials — Wellbeing

Dokumen ini berisi akun demo untuk pengujian lokal modul Wellbeing. Akun dibuat/diperiksa melalui `WellbeingRoleSeeder` dan `WellbeingDemoSeeder`.

> **Penting:** kredensial berikut hanya untuk development/demo. Jangan gunakan password ini di production, jangan gunakan akun demo untuk data nyata, dan jangan membagikan dokumen ini ke publik jika akun tersebut masih aktif pada server yang dapat diakses umum.

## Akun Demo Utama

| Role | Nama | Email | Password |
|---|---|---|---|
| Employee | Employee Demo | `employee@wellbeing.test` | Password yang sudah tersimpan pada akun; seeder tidak mengganti password akun yang telah ada. |
| HR | HR Demo | `hr@wellbeing.test` | Password yang sudah tersimpan pada akun; seeder tidak mengganti password akun yang telah ada. |
| Organization Admin | Admin Demo | `admin@wellbeing.test` | Password yang sudah tersimpan pada akun; seeder tidak mengganti password akun yang telah ada. |

## Akun Employee Tambahan

Akun berikut dibuat oleh seeder demo apabila belum tersedia:

| Nama | Email | Password awal |
|---|---|---|
| Alya | `alya@wellbeing.test` | `password123` |
| Bima | `bima@wellbeing.test` | `password123` |
| Citra | `citra@wellbeing.test` | `password123` |
| Dimas | `dimas@wellbeing.test` | `password123` |
| Eka | `eka@wellbeing.test` | `password123` |
| Farhan | `farhan@wellbeing.test` | `password123` |
| Gita | `gita@wellbeing.test` | `password123` |
| Hadi | `hadi@wellbeing.test` | `password123` |
| Intan | `intan@wellbeing.test` | `password123` |

Jika variabel `WELLBEING_SEED_PASSWORD` ditentukan di `.env` ketika akun baru dibuat, nilai tersebut digunakan sebagai password awal menggantikan `password123`.

Contoh:

```dotenv
WELLBEING_SEED_PASSWORD="change-this-local-demo-password"
```

## Menjalankan Seeder

Dari root project Laravel:

```bash
php artisan db:seed --class=WellbeingDemoSeeder
```

Seeder demo akan menjalankan `WellbeingRoleSeeder` terlebih dahulu. Jalankan perintah tersebut hanya pada database pengembangan/demo yang memang ingin diisi data contoh.

## Catatan Akun

- `firstOrCreate` hanya membuat akun jika email belum ada. Password akun yang sudah ada tidak akan di-reset oleh proses seeding.
- Jika tidak bisa login menggunakan password awal, akun mungkin sudah dibuat sebelumnya dengan password berbeda. Gunakan mekanisme reset password yang tersedia atau atur ulang password melalui proses administrasi lokal yang aman.
- Akun demo merupakan anggota organisasi `Techomfest Demo` (`techomfest-demo`).
- Role yang digunakan: `employee`, `hr`, dan `admin`.
- Data face analysis demo ditandai `model_version = demo-synthetic-not-real-inference`; data tersebut adalah simulasi, bukan hasil inferensi kamera.

## Keamanan

- Jangan commit password produksi, API key, token, atau isi `.env`.
- Ubah password akun demo sebelum aplikasi dipasang pada server yang dapat diakses pihak lain.
- Hapus atau nonaktifkan akun demo setelah pengujian selesai pada environment staging/production.
- Jangan memasukkan data pribadi atau data kesehatan nyata ke akun demo.
