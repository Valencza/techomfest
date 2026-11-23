# 📸 Camera & Expression Monitoring — Scratch-Toulmin

## 📌 Ringkasan

Sistem ini menggunakan kamera untuk memantau ekspresi wajah peserta selama sesi ujian/latihan. Deteksi wajah menggunakan **face-api.js** (TinyFaceDetector + FaceLandmark68Net), sedangkan klasifikasi ekspresi menggunakan **model VGG19 custom** — bukan `faceExpressionNet` bawaan face-api.js.

Sistem **tidak merekam video**. Hanya hasil klasifikasi (label ekspresi + confidence score) yang dikirim dan disimpan ke database.

---

## 🧩 Arsitektur

| File | Peran |
|---|---|
| `FaceExpressionManager.js` | Orchestrator utama — atur interval deteksi, panggil loader/camera/detector |
| `core/FaceLoader.js` | Load model `tinyFaceDetector` & `faceLandmark68Net` dari face-api.js |
| `core/FaceCamera.js` | Handle `getUserMedia`, start/stop video stream |
| `core/FaceExpressionDetector.js` | Load model VGG19 (`tf.loadLayersModel`), crop wajah ke 48×48, klasifikasi 7 label ekspresi |
| `expression-logger.js` (`ExpressionLogger`) | Kirim hasil deteksi ke server via AJAX, dengan debounce & lock biar gak dobel request |

**Alur singkat:**
```
FaceExpressionManager.init()
  → FaceLoader.load()          (load TinyFaceDetector + FaceLandmark68)
  → FaceExpressionDetector.loadModel()  (load VGG19 model.json)
  → FaceCamera.start()         (buka kamera)

FaceExpressionManager.start()  → setInterval tiap `intervalMs`:
  → detector.detect(video)
      1. TinyFaceDetector cari wajah di frame video
      2. Wajah di-crop ke kanvas 48×48
      3. Kanvas diklasifikasi oleh model VGG19 → 7 skor ekspresi
      4. Kalau confidence tertinggi < min_confidence → rejected (gak disimpan)
  → onResult(res) → handleExpression() di view
      → kalau lolos & sesuai aturan interval simpan → ExpressionLogger.save()
```

---

## 🧠 Setup Model VGG19

Model asli dalam format `.h5` (Keras) **wajib dikonversi dulu** ke format TensorFlow.js sebelum bisa dipakai di browser:

1. Convert `.h5` → TensorFlow.js pakai `tensorflowjs_converter`. Hasilnya berupa satu file `model.json` + beberapa file shard `group1-shard*.bin`.
2. Taruh **semua file itu dalam satu folder yang sama** (model.json gak akan jalan kalau file shard-nya kepisah/hilang), contoh:
   ```
   public/models/vgg/model.json
   public/models/vgg/group1-shard1of3.bin
   public/models/vgg/group1-shard2of3.bin
   public/models/vgg/group1-shard3of3.bin
   ```
   Path lokal contoh: `E:\laragon\www\Scratch-Toulmin\public\models\vgg\model.json`
3. Pastikan versi `@tensorflow/tfjs` yang di-load di browser **kompatibel dengan versi converter** yang dipakai waktu proses convert. Project ini pakai:
   ```html
   <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@4.22.0/dist/tf.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>
   ```
   (versi lama `@tensorflow/tfjs@2.4.0` + `face-api.js@0.22.2` sudah tidak dipakai — di-comment di view sebagai riwayat saja)

Selain model VGG19, project ini juga butuh 2 model bawaan face-api.js untuk deteksi wajah & landmark, ditaruh di folder default (**bukan** di dalam `vgg/`):
```
public/models/tiny_face_detector_model-*
public/models/face_landmark_68_model-*
```

---

## ⚙️ Requirements

- PHP 8+
- Composer
- Laravel
- MySQL / database
- Browser dengan akses kamera (HTTPS atau localhost — `getUserMedia` gak jalan di HTTP biasa)
- Model face-api.js (`tiny_face_detector`, `face_landmark_68`) di `public/models`
- Model VGG19 hasil convert (`model.json` + shard `.bin`) di `public/models/vgg/`

---

## 📦 Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Edit `.env` untuk database:
```
DB_DATABASE=your_db
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate
php artisan serve
```

Buka di browser: `http://127.0.0.1:8000`

---

## 🎛️ Konfigurasi Kamera

Konfigurasi **tidak di-hardcode** di JS — diambil dari tabel `camera_configs` lewat variabel `$cameraConfig` yang di-inject ke view (`@json($cameraConfig)`):

| Key | Label di Admin Panel | Catatan (Admin Panel) | Default fallback |
|---|---|---|---|
| `interval_ms` | Interval Detection | Jeda waktu sistem mendeteksi wajah | 1000 |
| `score_threshold` | Score Threshold | Ambang skor minimum untuk deteksi wajah | 0.5 |
| `min_confidence` | Min Confidence | Ambang confidence untuk ekspresi | 0.3 |
| `save_interval_ms` | Save Interval | Jeda waktu penyimpanan ekspresi | 1000 |
| `save_on_change_only` | Save on Change | Lebih hemat penyimpanan | true |
| `max_retry` | Max Retry | Maksimal jumlah percobaan ulang kamera | 3 |
| `model_path` | — | Path folder model face-api.js | `/models` |
| `expression_model_path` | — | Path `model.json` VGG19 | `/models/vgg/model.json` |
| `input_size` | — | Ukuran input TinyFaceDetector | 320 |

Field-field ini juga bisa diubah langsung lewat halaman **Admin → Camera → Edit Camera Configuration**.

---

## 🔌 Endpoint Penyimpanan Log

```
POST {baseUrl}peserta/ujian/saveLogExpression
```

Payload:
```json
{
  "idUjianPeserta": 1,
  "idSoal": 12,
  "idBacaan": 3,
  "expression": "happy",
  "confidence": 0.87,
  "timer": "00:02:15",
  "argumen": 1,
  "session": 1
}
```

`ExpressionLogger` punya proteksi sendiri di sisi client:
- **Debounce**: skip kirim kalau ekspresi sama dengan sebelumnya dan belum lewat `minIntervalMs`
- **Lock**: `saveLock` mencegah dua request nembak bersamaan sebelum request sebelumnya selesai

---

## 🎚️ Toggle Kamera

User bisa nyalain/matiin kamera manual lewat switch di UI. Status kepilih tersimpan di `localStorage` key `useCamera` (`"1"` / `"0"`). Kalau kamera dimatikan, `window.timerBlocked` di-set `false` sehingga sesi ujian tetap bisa lanjut tanpa kamera.

---

## ⚠️ Catatan Penting

- Izinkan akses kamera di browser saat diminta
- Pastikan wajah terlihat jelas dan cukup cahaya di frame kamera
- **Tidak ada video yang direkam atau disimpan** — hanya label ekspresi + confidence score + timestamp

---

## 🛠️ Troubleshooting

| Masalah | Kemungkinan Penyebab |
|---|---|
| `Model ekspresi gagal dimuat` | Path `model.json` salah, atau file shard `.bin` tidak lengkap/tidak satu folder |
| Error kompatibilitas tfjs saat load model | Versi `@tensorflow/tfjs` di browser tidak cocok dengan versi converter saat proses convert `.h5` → `model.json` |
| Kamera tidak muncul / alert "Camera Access Needed" | Izin browser ditolak, atau diakses lewat HTTP (bukan HTTPS/localhost) |
| Wajah terdeteksi tapi ekspresi selalu `rejected` | `min_confidence` di config katerlalu tinggi dibanding output model |