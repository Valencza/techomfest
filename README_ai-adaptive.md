# Tutorial Menjalankan Adaptive AI

Dokumen ini khusus berisi langkah runtut agar fitur AI adaptive benar-benar aktif dan bisa dipakai peserta.

## 1. Login Sebagai Asesor

1. Masuk ke panel asesor.
2. Pastikan menu pengelolaan prompt dan ujian bisa diakses.

## 2. Siapkan Prompt Profile AI

Langkah ini wajib, karena ujian AI mengambil prompt dari profile.

Catatan penting struktur prompt:

1. Wajib ada **Prompt Master** (baseline global).
2. Wajib ada **Prompt Subject** (sesuai topik/materi ujian).
3. Di form ujian, asesor memilih **Prompt Subject**.
4. **Prompt Master tidak perlu dipilih manual**, karena otomatis digabung oleh sistem dari kode backend.

5. Buka menu konfigurasi prompt chatbot (Prompt Configuration).
6. Klik tambah prompt baru.
7. Isi data berikut:
    - `nameProfile`
    - `modelAI`
    - `prompt`
8. Simpan.
9. Buat minimal dua profile: satu untuk Master dan satu untuk Subject.
10. Ulangi jika ingin punya beberapa subject prompt.

Catatan:

- Profile prompt ini nanti dipilih saat membuat atau mengedit ujian.

## 3. Buat Atau Edit Ujian

1. Buka menu Ujian (Asesor).
2. Klik Tambah Ujian atau Edit ujian yang sudah ada.
3. Isi data umum ujian seperti biasa.

## 4. Aktifkan Opsi AI Di Form Ujian

Pada form ujian, pastikan opsi ini diset:

1. `Chatbot` = aktif (Yes).
2. `Adaptive Learning` = aktif (Yes / 1).
3. `Adaptive Chatbot` = aktif (Activated / 1).
4. Pilih `Prompt Profile` yang sudah dibuat.

Lalu simpan ujian.

## 5. Pastikan Soal Terkait Ke Ujian

1. Tambahkan materi/soal ke ujian sesuai alur aplikasi.
2. Pastikan peserta memang mengerjakan ujian yang sama (id ujian benar).

## 6. Jalankan Dari Sisi Peserta

1. Login sebagai peserta.
2. Buka ujian tipe VIAT Map.
3. Kerjakan soal (drag/remove/confirm) agar metrik interaksi terbentuk.
4. Buka chat AI dan kirim pertanyaan.

## 7. Cek Adaptive Berjalan

Buka DevTools browser peserta, lalu cek:

1. Ada request `POST /peserta/ujian/getAdaptiveOptions`.
2. Ada request `POST /chat-ai` saat kirim chat.
3. Response adaptive berisi `opsiJawaban.hasil_kategori`.

Jika ini muncul, Adaptive AI sudah aktif.

## 8. Acuan Deteksi Gaming

Kategori Gaming terdeteksi jika memenuhi rule kategori pada data:

1. `steps >= step Gaming`
2. `time <= waktu Gaming`

Contoh umum:

1. `step Gaming = 5`
2. `waktu Gaming = 80 detik`

## 9. Checklist Asesor (Wajib Lolos)

1. Prompt profile ada dan valid.
2. Ujian: `Chatbot = 1`.
3. Ujian: `adaptive_learning = 1`.
4. Ujian: `adaptive_chatbot = 1`.
5. Ujian: `profile_llm_id` terisi.
6. Endpoint adaptive dan chat berhasil dipanggil dari halaman peserta.

## 10. Jika AI Tidak Jalan

Periksa urutan ini:

1. Cek lagi setting ujian (chatbot, adaptive learning, adaptive chatbot, prompt profile).
2. Cek peserta masuk ke ujian yang benar.
3. Cek request `getAdaptiveOptions` dan `chat-ai` di Network.
4. Cek rule kategori (`kategori_peserta`) terutama step/waktu Gaming.
