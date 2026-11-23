# Setup Google Drive — Simpan Gambar Ekspresi Wajah

Fitur ini menyimpan gambar wajah hasil deteksi ekspresi ke Google Drive, dikelompokkan per folder berdasarkan jenis ekspresi (happy, sad, angry, dst). Semua kredensial disimpan di **database** (tabel `camera_storage_settings`), bisa diatur lewat halaman admin — **bukan** lagi lewat file `.env`.

Halaman admin: `Camera > Storage Setting` (route: `admin.camera.storage.index`)

---

## Kalau kamu user baru / belum pernah setup sama sekali

Sebelum gambar bisa tersimpan ke Drive, ada 3 hal yang **harus** disiapkan dulu:

1. Kredensial OAuth dari Google Cloud Console (Client ID & Secret)
2. Folder tujuan di Google Drive (per ekspresi)
3. Klik "Hubungkan ke Google Drive" di halaman admin, sampai statusnya "Terhubung"

Kalau salah satu dari 3 ini belum selesai, upload gambar akan **gagal diam-diam** — request dari frontend tetap sukses (karena upload jalan di background lewat queue job), tapi kolom `image_url` di database akan tetap `null` selamanya dan job akan masuk ke tabel `failed_jobs`.

---

## Langkah 1 — Bikin OAuth Client di Google Cloud Console

1. Buka [console.cloud.google.com](https://console.cloud.google.com), login pakai akun Google yang mau dipakai buat nyimpen file (folder Drive-nya bakal kepake dari akun ini).
2. Bikin project baru, atau pakai project yang sudah ada.
3. Buka **APIs & Services > Library**, cari **Google Drive API**, klik **Enable**.
4. Buka **APIs & Services > OAuth consent screen**:
   - User Type: pilih **External** (kecuali pakai Google Workspace organisasi)
   - Isi App name, email support, dst (asal-asalan juga gapapa untuk testing)
   - Di bagian **Test users**, tambahkan email akun Google yang bakal dipakai connect (kalau app masih status "Testing", cuma email yang didaftarkan di sini yang bisa connect)
5. Buka **APIs & Services > Credentials > Create Credentials > OAuth client ID**:
   - Application type: **Web application**
   - Authorized redirect URIs: isi persis sama seperti yang nanti diisi di field "Redirect URI" di halaman admin (lihat Langkah 3). Contoh:
     ```
     http://127.0.0.1:8000/google/callback (lokal)
     https://staging-viat.poltekad-elektro.my.id/google/callback (staging)
     https://vmap.let.polinema.ac.id/google/callback (production)
     ```
6. Setelah dibuat, copy **Client ID** dan **Client Secret** — dua nilai ini yang nanti diisi ke halaman admin.

> **Catatan:** kalau muncul error `Error 401: invalid_client` saat connect, cek ulang apakah Client ID/Secret ke-copy dengan benar (tanpa spasi tersisa) dan project Google Cloud-nya benar.

---

## Langkah 2 — Siapkan folder tujuan di Google Drive

1. Buka [drive.google.com](https://drive.google.com) dengan akun yang sama seperti Langkah 1.
2. Bikin folder (bisa 1 folder besar dengan subfolder per ekspresi, atau folder terpisah-terpisah) — misal:
   - `Ekspresi/Happy`
   - `Ekspresi/Sad`
   - `Ekspresi/Angry`
   - `Ekspresi/Fear`
   - `Ekspresi/Surprise`
   - `Ekspresi/Disgust`
   - `Ekspresi/Neutral`
   - `Ekspresi/Default` (fallback kalau ekspresi tidak dikenali)
3. Buka tiap folder, lihat URL di address bar:
   ```
   https://drive.google.com/drive/folders/1AbCxYz1234567890
                                            ^^^^^^^^^^^^^^^^^^^
                                            ini Folder ID-nya
   ```
4. Catat Folder ID masing-masing folder — ini yang diisi ke field `Folder Happy`, `Folder Sad`, dst di halaman admin.

> Kalau folder untuk ekspresi tertentu tidak diisi, sistem otomatis pakai **Folder Default**. Jadi minimal isi Folder Default supaya tidak ada upload yang gagal karena folder tidak ditemukan.

---

## Langkah 3 — Isi & hubungkan di halaman admin

1. Buka menu **Camera > Storage Setting**.
2. Isi:
   - **Client ID** dan **Client Secret** dari Langkah 1
   - **Redirect URI** — samakan persis dengan yang didaftarkan di Google Cloud Console (Langkah 1 poin 5)
   - **Folder ID** per ekspresi dari Langkah 2
3. Klik **Simpan** dulu (data harus tersimpan sebelum connect).
4. Klik **Hubungkan ke Google Drive** — akan diarahkan ke halaman login/consent Google, pilih akun yang sama seperti Langkah 1–2, izinkan akses.
5. Setelah berhasil, akan diarahkan balik ke halaman admin dan status berubah menjadi **Terhubung**.

---

## Langkah 4 — Pastikan queue worker jalan

Upload ke Drive diproses di **background** lewat queue job (biar server tidak berat/lambat saat banyak deteksi wajah masuk bersamaan). Job ini **tidak akan pernah jalan** kalau worker-nya tidak dinyalakan.

Untuk testing lokal:
```bash
php artisan queue:work
```
Biarkan terminal ini tetap terbuka selama testing. Kalau kode job (`app/Jobs/UploadExpressionImageToDrive.php`) diubah, **worker harus di-restart** (`Ctrl+C` lalu jalankan ulang) supaya membaca kode terbaru.

Untuk production, worker ini harus dijalankan terus-menerus lewat process manager seperti Supervisor (lihat bagian Troubleshooting kalau butuh contoh konfigurasinya).

---

## Cara cek kalau ada yang gagal

Cek job yang gagal:
```bash
php artisan tinker
```
```php
DB::table('failed_jobs')->latest('failed_at')->first()
```
Lihat isi kolom `exception` untuk detail errornya.

Retry semua job yang gagal (setelah masalahnya diperbaiki):
```bash
php artisan queue:retry all
```

Cek status koneksi & data setting langsung dari database:
```php
App\Models\CameraStorageSetting::current()
```

---

## Troubleshooting singkat

| Gejala | Kemungkinan sebab |
|---|---|
| `image_url` tetap `null` terus, tidak ada error | `queue:work` belum dijalankan |
| `Error 401: invalid_client` saat connect | Client ID/Secret salah atau ke-copy dengan spasi |
| Status tetap "Belum terhubung" setelah connect | `redirect_uri` di halaman admin tidak sama dengan yang didaftarkan di Google Cloud Console |
| Job gagal terus meski sudah connect | Folder ID kosong/salah, atau folder tidak accessible oleh akun yang connect |
| Perubahan kode job tidak berpengaruh | `queue:work` belum di-restart setelah kode diubah |

---

## Kalau mau nonaktifkan penyimpanan gambar (tanpa uninstall apapun)

Setiap konfigurasi kamera (`Camera Setup`) punya toggle terpisah **"Save Expression Image"**. Kalau dimatikan, sistem tetap mencatat log ekspresi seperti biasa, tapi gambar wajah tidak diupload ke Drive sama sekali untuk konfigurasi tersebut.
