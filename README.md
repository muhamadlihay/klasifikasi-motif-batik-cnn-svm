# Klasifikasi Motif Batik Indonesia Menggunakan MobileNetV2-SVM Berbasis Web

## Deskripsi Proyek

Margibatik merupakan aplikasi berbasis web yang dikembangkan untuk melakukan klasifikasi motif batik Indonesia menggunakan teknologi Deep Learning dan Machine Learning.

Sistem ini menggunakan arsitektur MobileNetV2 sebagai feature extractor dan Support Vector Machine (SVM) sebagai classifier. Aplikasi dikembangkan dengan mengintegrasikan PHP sebagai frontend dan Flask sebagai backend untuk memproses prediksi gambar batik.

## Tujuan

Mengimplementasikan model klasifikasi motif batik ke dalam aplikasi berbasis web sehingga pengguna dapat mengunggah gambar dan memperoleh hasil prediksi berupa nama motif batik beserta tingkat confidence.

## Teknologi yang Digunakan

- Python
- TensorFlow dan Keras
- MobileNetV2
- Support Vector Machine (SVM)
- Scikit-learn
- Flask
- PHP
- HTML dan CSS
- JavaScript

## Metode Sistem

Tahapan proses klasifikasi meliputi:

1. Pengguna mengunggah gambar motif batik melalui aplikasi web.
2. Gambar diproses melalui preprocessing, meliputi konversi RGB, resize 224 × 224, dan normalisasi.
3. MobileNetV2 digunakan untuk mengekstraksi fitur gambar.
4. Fitur hasil ekstraksi dinormalisasi menggunakan StandardScaler.
5. Model SVM melakukan klasifikasi berdasarkan fitur yang diperoleh.
6. Sistem menampilkan hasil prediksi berupa nama motif batik dan confidence.

## Kelas Motif Batik

Sistem mendukung 18 kelas motif batik:

1. Bali
2. Betawi
3. Cendrawasih
4. Ceplok
5. Dayak
6. Garutan
7. Gentongan
8. Jumputan
9. Kawung
10. Megamendung
11. Nitik
12. Parang
13. Sasirangan
14. Sekar
15. Sidoluhur
16. Sidomukti
17. Sogan
18. Tambal

## Struktur Proyek

```text
margibatik/
├── app.py
├── train.py
├── test.py
├── requirements.txt
├── .gitignore
├── models/
│   ├── best_cnn_checkpoint.keras
│   ├── feature_extractor.keras
│   ├── svm_model.pkl
│   ├── scaler.pkl
│   ├── confusion_matrix.png
│   └── evaluasi_lengkap.csv
├── referensi/
├── templates/
└── static/
```

## Instalasi dan Menjalankan Aplikasi

### 1. Clone Repository

```bash
git clone https://github.com/muhamadlihay/klasifikasi-motif-batik-cnn-svm.git
```

### 2. Masuk ke Folder Proyek

```bash
cd klasifikasi-motif-batik-cnn-svm
```

### 3. Instalasi Library Python

```bash
pip install -r requirements.txt
```

### 4. Menjalankan Backend Flask

```bash
python app.py
```

Backend Flask berjalan pada:

```text
http://localhost:5000
```

### 5. Menjalankan Frontend PHP

Tempatkan proyek pada direktori web server PHP, kemudian jalankan Apache melalui Laragon.

Buka aplikasi melalui browser sesuai konfigurasi lokal server.

## Model yang Digunakan

File model yang digunakan dalam proses prediksi:

- `feature_extractor.keras`: model ekstraksi fitur MobileNetV2.
- `svm_model.pkl`: model klasifikasi Support Vector Machine.
- `scaler.pkl`: model normalisasi fitur.

## Repository

GitHub: https://github.com/muhamadlihay/klasifikasi-motif-batik-cnn-svm

---

**Catatan:** Proyek ini merupakan implementasi aplikasi dari penelitian klasifikasi motif batik Indonesia berbasis Deep Learning dan Machine Learning.