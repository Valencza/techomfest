# Cara Membaca Dashboard Analitik

## Tab Analitik

### 1. Participant Category (Kiri)
Menampilkan kategori peserta berdasarkan jumlah langkah argumentasi 
dan rata-rata waktu pengerjaan, dibagi menjadi 4 kategori:

| Kategori   | Kriteria                        | Keterangan                          |
|------------|---------------------------------|-------------------------------------|
| 🟢 Ideal      | ≤ 4 step & avg waktu ≤ 58s   | Peserta dengan performa terbaik     |
| ⚪ Normal     | ≤ 5 step & avg waktu ≤ 81s   | Peserta dengan performa cukup       |
| 🟡 Gaming     | ≤ 5 step & avg waktu ≤ 80s   | Peserta yang cenderung terburu-buru |
| 🔴 Struggling | ≤ 4 step & avg waktu ≤ 90s   | Peserta yang membutuhkan perhatian  |

Diagram donat menampilkan proporsi masing-masing kategori secara visual 
beserta jumlah dan persentase peserta.

---

### 2. Average Score per Class (Kanan)
Menampilkan rata-rata skor peserta per kelas dalam bentuk bar chart, 
dibandingkan antara:
- 🟢 **Pre** → Skor sebelum pembelajaran
- 🔵 **Post** → Skor setelah pembelajaran

Sumbu Y menunjukkan skor (skala 0–20), sumbu X menunjukkan nama kelas.

Di bawah chart terdapat tabel detail yang menampilkan nilai Pre dan Post 
per kelas. Tanda **—** berarti data tidak tersedia untuk kelas tersebut.

### 3. K-Means Clustering (Kiri)
Menampilkan hasil pengelompokan peserta menggunakan algoritma K-Means 
berdasarkan Total Step dan Sum Poin (bisa memilih value lain melalui dropdown).

**Metrik utama:**
| Metrik | Keterangan |
|--------|-----------|
| **Total Students** | Jumlah peserta yang dianalisis |
| **Silhouette** | Kualitas clustering (semakin mendekati 1 semakin baik) |
| **Inertia** | Jarak antar data dalam cluster (semakin kecil semakin baik) |

**Pilihan K (jumlah cluster):** K=2, K=3, K=4, K=5  
Pengguna dapat memilih jumlah cluster yang diinginkan untuk melihat 
perbedaan hasil pengelompokan.

**Scatter Plot:** Menampilkan sebaran peserta per cluster beserta 
posisi centroid masing-masing cluster.

**Tabel Cluster:** Menampilkan ringkasan per cluster:
- **JML** → Jumlah peserta dalam cluster
- **AVG STEP** → Rata-rata langkah argumentasi
- **AVG WAKTU** → Rata-rata waktu pengerjaan (detik)
- **AVG POIN** → Rata-rata poin argumentasi
- **AVG PRE** → Rata-rata skor pre-test
- **AVG POST** → Rata-rata skor post-test

---

### 4. Regresi Linear (Kanan)
Menampilkan analisis hubungan antara Total Steps dan Sum Poin 
menggunakan model regresi linear.

**Metrik model:**
| Metrik | Keterangan |
|--------|-----------|
| **R² Score** | Seberapa baik model menjelaskan data (0–1) |
| **Accuracy** | Akurasi prediksi model |
| **MAE** | Mean Absolute Error, rata-rata selisih prediksi vs aktual |
| **Equation** | Persamaan garis regresi |

**Scatter Plot:** Titik biru menunjukkan data aktual, 
garis merah menunjukkan garis regresi.

**Filter:** Pengguna dapat memfilter berdasarkan Step, Time, 
atau menampilkan semua data (All).

**Simulated Predicted Sum Point:**  
Slider interaktif untuk mensimulasikan prediksi Sum Poin 
berdasarkan jumlah Total Steps yang diinputkan secara manual.

## Tab Alur Aktivitas

### 5. Participant Activity Flow (Sankey Diagram)
Menampilkan alur aktivitas peserta secara interaktif menggunakan 
Sankey Diagram. Setiap pita (band) menghubungkan rentang aktivitas 
di sisi kiri ke nilai akhir di sisi kanan.

**Tab yang tersedia:**
| Tab | Keterangan |
|-----|-----------|
| **Step → Post Test** | Hubungan jumlah langkah ke nilai post-test |
| **Waktu → Post Test** | Hubungan waktu pengerjaan ke nilai post-test |
| **Step → Waktu → Post Test** | Alur langkah, waktu, hingga nilai post-test |
| **Pre → Behavior → Post** | Hubungan pre-test, perilaku, ke post-test |
| **Pre → Sum Poin → Post** | Hubungan pre-test, sum poin, ke post-test |

**Warna Node (Kiri):**
| Warna | Rentang Step |
|-------|-------------|
| 🟣 Ungu | 1–10 step |
| 🟢 Hijau | 11–50 step |
| 🟡 Kuning | 51–100 step |
| 🔴 Merah | 100+ step |

**Warna Skor Post Test (Kanan):**
| Warna | Rentang Nilai | Kategori |
|-------|--------------|---------|
| 🔴 Merah | 1–5 | Low |
| 🟡 Kuning | 6–10 | Middle |
| 🟢 Hijau muda | 11–15 | Good |
| 🔵 Biru | 16–20 | High |

**Cara Membaca:**
- Semakin tebal pita, semakin banyak peserta dalam segmen tersebut
- Klik salah satu pita untuk melihat daftar peserta dalam segmen tersebut