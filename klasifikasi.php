<!-- Tambahkan link font ini di dalam tag <head> kamu jika belum ada -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500&display=swap" rel="stylesheet">

<style>
    /* Styling khusus halaman klasifikasi */
    body {
        background-color: #FDFBF7; /* Warna latar krem sama seperti galeri */
        font-family: 'Poppins', sans-serif;
        color: #4A3C31;
    }

    .klasifikasi-wrapper {
        max-width: 600px;
        margin: 80px auto;
        padding: 20px;
        text-align: center;
    }

    .klasifikasi-wrapper h2 {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        color: #5C4033; /* Cokelat tua khas batik */
        margin-bottom: 10px;
    }

    .klasifikasi-wrapper p {
        color: #7A6A5E;
        margin-bottom: 40px;
        font-size: 1rem;
    }

    .upload-card {
        background-color: #FFFFFF;
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(92, 64, 51, 0.08); /* Bayangan lembut */
    }

    .file-drop-area {
        border: 2px dashed #C4B4A4;
        border-radius: 12px;
        padding: 40px 20px;
        margin-bottom: 25px;
        background-color: #FCFAFA;
        transition: all 0.3s ease;
    }

    .file-drop-area:hover {
        border-color: #8B5A2B;
        background-color: #FDFBF7;
    }

    input[type="file"] {
        display: block;
        margin: 0 auto;
        color: #4A3C31;
        font-family: 'Poppins', sans-serif;
    }

    /* Mempercantik tombol "Choose File" bawaan browser */
    input[type="file"]::file-selector-button {
        background-color: #F0E6D2;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        color: #5C4033;
        cursor: pointer;
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
        margin-right: 15px;
        transition: background 0.3s;
    }

    input[type="file"]::file-selector-button:hover {
        background-color: #E2D4BB;
    }

    .btn-klasifikasi {
        background-color: #5C4033;
        color: #FFFFFF;
        border: none;
        padding: 14px 30px;
        font-size: 1.1rem;
        border-radius: 8px;
        cursor: pointer;
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
        width: 100%;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-klasifikasi:hover {
        background-color: #3E2B22;
        transform: translateY(-2px); /* Efek melayang sedikit saat di-hover */
    }

    /* Tombol Kembali ke Halaman Utama */
    .btn-sekunder {
        display: inline-block;
        background-color: transparent;
        color: #7A6A5E;
        border: 1px solid #C4B4A4;
        padding: 12px 25px;
        font-size: 1rem;
        border-radius: 8px;
        text-decoration: none;
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
        margin-top: 25px; /* Memberi jarak dari kotak upload */
        transition: all 0.3s ease;
    }

    .btn-sekunder:hover {
        background-color: #F0E6D2;
        color: #5C4033;
        border-color: #8B5A2B;
    }
</style>

<!-- Konten Utama Klasifikasi -->
<!-- Konten Utama Klasifikasi -->
<div class="klasifikasi-wrapper">
    <h2>Klasifikasi Batik</h2>
    <p>Unggah gambar motif batik Anda untuk mengenali jenis dan asalnya menggunakan teknologi AI Margi Batik.</p>
    
    <div class="upload-card">
        <form action="upload.php" method="POST" enctype="multipart/form-data">
            <div class="file-drop-area">
                <input type="file" name="gambar" accept="image/*" required>
            </div>
            <button type="submit" class="btn-klasifikasi">Mulai Klasifikasi</button>
        </form>
    </div>

    <!-- INI TOMBOL KEMBALINYA -->
    <a href="galeri.php" class="btn-sekunder">← Kembali ke Halaman Utama</a>

</div>