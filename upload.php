<?php
// ==========================================
// 1. KONEKSI DATABASE, LOGIKA PHP & KAMUS
// ==========================================
include 'koneksi.php'; // Menghubungkan ke database

$status = "";
$motif = "";
$confidence = "";
$pesan_error = "";

// Kamus Data Asal dan Filosofi Batik
$info_batik = [
    'bali' => [
        'asal' => 'Bali',
        'filosofi' => 'Memadukan corak tradisional dan motif alam (seperti bunga sepatu, burung bangau) serta makhluk mitologi. Melambangkan kebebasan, keindahan alam, dan spiritualitas masyarakat Bali.'
    ],
    'betawi' => [
        'asal' => 'DKI Jakarta',
        'filosofi' => 'Identik dengan warna cerah dan ikon kota Jakarta (Ondel-ondel, Monas, Pucuk Rebung). Melambangkan keseimbangan alam dan keceriaan masyarakat pesisir.'
    ],
    'cendrawasih' => [
        'asal' => 'Papua',
        'filosofi' => 'Menampilkan burung Cendrawasih dengan warna-warna tegas. Melambangkan kekayaan alam, keanggunan, dan kebanggaan masyarakat Papua.'
    ],
    'ceplok' => [
        'asal' => 'Yogyakarta & Surakarta',
        'filosofi' => 'Memiliki pola geometris berulang seperti bunga mawar atau bintang. Melambangkan keteraturan hidup, keseimbangan, dan kesempurnaan.'
    ],
    'dayak' => [
        'asal' => 'Kalimantan',
        'filosofi' => 'Didominasi motif alam, akar pohon, dan burung enggang. Melambangkan keberanian, spiritualitas, dan ikatan kuat suku Dayak dengan alam semesta.'
    ],
    'garutan' => [
        'asal' => 'Garut, Jawa Barat',
        'filosofi' => 'Cenderung berwarna cerah dan ceria dengan motif flora/fauna. Melambangkan kehidupan yang harmonis, kesederhanaan, dan keindahan alam Sunda.'
    ],
    'gentongan' => [
        'asal' => 'Madura, Jawa Timur',
        'filosofi' => 'Proses pewarnaannya direndam di dalam gentong. Motifnya tegas dengan warna mencolok (merah, hijau, kuning), melambangkan karakter masyarakat Madura yang kuat dan berani.'
    ],
    'jumputan' => [
        'asal' => 'Jawa (Yogyakarta, Solo) & Palembang',
        'filosofi' => 'Dibuat dengan teknik ikat celup, menghasilkan gradasi warna dan motif bulatan. Melambangkan ikatan yang kuat dan keindahan yang tercipta dari proses kesabaran.'
    ],
    'kawung' => [
        'asal' => 'Yogyakarta',
        'filosofi' => 'Berbentuk seperti buah aren (kolang-kaling) yang dibelah empat. Melambangkan kesucian, umur panjang, dan pengendalian diri yang sempurna.'
    ],
    'megamendung' => [
        'asal' => 'Cirebon, Jawa Barat',
        'filosofi' => 'Motif awan bergradasi tujuh warna. Melambangkan kesabaran yang berlapis-lapis dan manusia yang harus bisa meredam amarah (teduh seperti awan).'
    ],
    'nitik' => [
        'asal' => 'Yogyakarta',
        'filosofi' => 'Terdiri dari susunan titik-titik yang membentuk pola menyerupai kain tenun. Melambangkan kebijaksanaan, ketelitian, dan kehati-hatian dalam bertindak.'
    ],
    'parang' => [
        'asal' => 'Yogyakarta & Surakarta',
        'filosofi' => 'Motif berbentuk susunan huruf S miring yang menyerupai ombak lautan/lereng. Melambangkan semangat yang pantang menyerah dan kesinambungan kehidupan.'
    ],
    'sasirangan' => [
        'asal' => 'Kalimantan Selatan',
        'filosofi' => 'Berasal dari kata "sirang" (dijelujur). Awalnya digunakan sebagai kain pengobatan. Melambangkan perlindungan dari roh jahat dan penyembuhan.'
    ],
    'sekar' => [
        'asal' => 'Yogyakarta & Surakarta (Sekar Jagad)',
        'filosofi' => 'Berasal dari kata "Kar" (peta) dan "Jagad" (dunia). Kumpulan berbagai motif indah yang melambangkan keanekaragaman dan keindahan seluruh dunia.'
    ],
    'sidoluhur' => [
        'asal' => 'Yogyakarta & Surakarta',
        'filosofi' => 'Sido (menjadi) dan Luhur (mulia). Merupakan bentuk doa agar pemakainya senantiasa memiliki hati yang bersih, berbudi pekerti luhur, dan dihormati masyarakat.'
    ],
    'sidomukti' => [
        'asal' => 'Yogyakarta & Surakarta',
        'filosofi' => 'Sido (menjadi) dan Mukti (makmur/sejahtera). Sering dipakai oleh pengantin dengan harapan kehidupan rumah tangganya penuh rezeki dan kebahagiaan.'
    ],
    'sogan' => [
        'asal' => 'Surakarta & Yogyakarta',
        'filosofi' => 'Identik dengan warna cokelat klasik yang berasal dari pewarna alami kayu soga. Melambangkan kerendahan hati, kebersahajaan, dan sifat membumi.'
    ],
    'tambal' => [
        'asal' => 'Yogyakarta',
        'filosofi' => 'Motif yang menggabungkan berbagai potongan motif lain (tambal sulam). Melambangkan usaha manusia untuk terus memperbaiki diri dan hal-hal yang rusak.'
    ]
];

// Variabel untuk menampung data yang terpilih
$asal_daerah = "";
$filosofi_batik = "";
$gambar_upload = ""; // Tambahan variabel untuk path gambar upload
$gambar_referensi = ""; // Tambahan variabel untuk path gambar referensi AI

if(isset($_FILES['gambar']['name']) && $_FILES['gambar']['name'] != '') {
    $file_tmp = $_FILES['gambar']['tmp_name'];
    $file_name = $_FILES['gambar']['name'];
    $file_type = $_FILES['gambar']['type'];

    // Siapkan file untuk dikirim via cURL ke Flask
    if(function_exists('curl_file_create')) {
        $cfile = curl_file_create($file_tmp, $file_type, $file_name);
    } else {
        $cfile = '@' . realpath($file_tmp);
    }

    $post_data = array('file' => $cfile);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "http://localhost:5000/predict");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    $hasil = json_decode($response, true);

    if($hasil && isset($hasil['status']) && $hasil['status'] == 'success') {
        $status = "success";
        
        // Ambil nama motif dari AI
        $motif_key = strtolower($hasil['motif_batik']); 
        $motif = strtoupper($hasil['motif_batik']);
        $confidence = $hasil['confidence'];
        
        // Cek apakah motif ada di kamus
        if(array_key_exists($motif_key, $info_batik)) {
            $asal_daerah = $info_batik[$motif_key]['asal'];
            $filosofi_batik = $info_batik[$motif_key]['filosofi'];
        } else {
            $asal_daerah = "Tidak diketahui";
            $filosofi_batik = "Informasi filosofi belum tersedia untuk motif ini.";
        }

        // FITUR SIMPAN RIWAYAT KE DATABASE & FOLDER
        // 1. Buat nama file unik
        $nama_file_baru = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $file_name);
        $folder_tujuan = "uploads/" . $nama_file_baru;

        // --- TAMBAHAN LOGIKA GAMBAR PERBANDINGAN ---
        $gambar_upload = $folder_tujuan;
        $gambar_referensi = "referensi/" . $motif_key . ".jpg";
        // ------------------------------------------

        // 2. Pastikan folder uploads ada, lalu pindahkan gambar dan simpan ke DB
        if(!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }
        
        if(move_uploaded_file($file_tmp, $folder_tujuan)) {
            $query_simpan = "INSERT INTO riwayat_klasifikasi (nama_file, motif_prediksi, confidence) 
                             VALUES ('$nama_file_baru', '$motif', '$confidence')";
            mysqli_query($conn, $query_simpan);
        }

    } else if ($hasil && isset($hasil['status']) && $hasil['status'] == 'error') {
        // Menangkap pesan penolakan dari API Python MobileNet 
        $status = "error";
        $pesan_error = isset($hasil['message']) ? $hasil['message'] : "Terjadi kesalahan pada prediksi AI.";
    } else {
        $status = "error";
        $pesan_error = "Sistem AI gagal memprediksi gambar. Pastikan server Flask sudah menyala.";
    }
} else {
    $status = "error";
    $pesan_error = "Tidak ada gambar batik yang diunggah.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Klasifikasi - Margi Batik</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            background-color: #FDFBF7;
            font-family: 'Poppins', sans-serif;
            color: #4A3C31;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .result-wrapper {
            background-color: #FFFFFF;
            max-width: 500px;
            width: 90%;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(92, 64, 51, 0.08);
            text-align: center;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: #5C4033;
            margin-top: 0;
            margin-bottom: 30px;
        }

        .motif-box {
            background-color: #F0E6D2;
            border: 2px solid #C4B4A4;
            border-radius: 12px;
            padding: 30px 20px;
            margin-bottom: 30px;
        }

        /* --- TAMBAHAN CSS UNTUK PERBANDINGAN GAMBAR --- */
        .image-comparison-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .img-preview-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 48%;
        }

        .img-preview-box img {
            width: 100%;
            height: 140px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #8B5A2B; /* Warna disesuaikan dengan tema */
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .img-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #5C4033;
            margin-bottom: 8px;
            text-align: center;
            background-color: #FFFFFF;
            padding: 2px 10px;
            border-radius: 12px;
            border: 1px solid #C4B4A4;
        }
        /* ---------------------------------------------- */

        .motif-title {
            font-size: 1.8rem;
            font-weight: 600;
            color: #8B5A2B;
            margin: 0 0 10px 0;
            letter-spacing: 1px;
        }

        .confidence-text {
            font-size: 1rem;
            color: #7A6A5E;
            margin: 0;
        }

        .confidence-score {
            font-weight: 600;
            color: #5C4033;
            font-size: 1.2rem;
        }

        .error-box {
            background-color: #FDE8E8;
            border: 1px solid #F0B4B4;
            color: #C81E1E;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            font-weight: 500;
        }

        .btn-kembali {
            display: inline-block;
            background-color: #5C4033;
            color: #FFFFFF;
            text-decoration: none;
            padding: 14px 30px;
            font-size: 1.1rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            width: 100%;
            box-sizing: border-box;
        }

        .btn-kembali:hover {
            background-color: #3E2B22;
            transform: translateY(-2px);
        }

        .btn-sekunder {
            display: inline-block;
            background-color: transparent;
            color: #7A6A5E;
            border: 2px solid #C4B4A4;
            text-decoration: none;
            padding: 12px 30px;
            font-size: 1rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            width: 100%;
            box-sizing: border-box;
            margin-top: 15px;
        }

        .btn-sekunder:hover {
            background-color: #F0E6D2;
            color: #5C4033;
            border-color: #8B5A2B;
        }
    </style>
</head>
<body>

    <div class="result-wrapper">
        <h2>Hasil Analisis AI</h2>

        <?php if($status == "success"): ?>
            <div class="motif-box">
                
                <div class="image-comparison-container">
                    <div class="img-preview-box">
                        <span class="img-label">Gambar Unggahan</span>
                        <img src="<?php echo $gambar_upload; ?>" alt="Gambar Upload">
                    </div>
                    
                    <div class="img-preview-box">
                        <span class="img-label">Referensi AI</span>
                        <img src="<?php echo $gambar_referensi; ?>" alt="Referensi <?php echo $motif; ?>" onerror="this.src='assets/referensi/default.jpg'">
                    </div>
                </div>
                <p class="motif-title"><?php echo $motif; ?></p>
                <p class="confidence-text">
                    Tingkat Keyakinan: <span class="confidence-score"><?php echo $confidence; ?>%</span>
                </p>
                
                <hr style="border: 0; border-top: 1px dashed #C4B4A4; margin: 20px 0;">
                
                <div style="text-align: left;">
                    <p style="margin: 0 0 5px 0; color: #5C4033;"><strong>Asal Daerah:</strong></p>
                    <p style="margin: 0 0 15px 0; color: #7A6A5E;"><?php echo $asal_daerah; ?></p>
                    
                    <p style="margin: 0 0 5px 0; color: #5C4033;"><strong>Filosofi & Makna:</strong></p>
                    <p style="margin: 0; color: #7A6A5E; font-style: italic; line-height: 1.6; font-size: 0.95rem;">
                        "<?php echo $filosofi_batik; ?>"
                    </p>
                </div>
            </div>
        <?php else: ?>
            <div class="error-box">
                <?php echo $pesan_error; ?>
            </div>
        <?php endif; ?>

        <div style="margin-top: 20px;">
            <a href="klasifikasi.php" class="btn-kembali">Coba Gambar Lain</a>
            <a href="galeri.php" class="btn-sekunder">← Kembali ke Halaman Utama</a>
        </div>
    </div> 

</body>
</html>