<?php
// 1. Koneksi ke Database (Sesuaikan dengan nama database Anda)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "margibatik"; // Ganti dengan nama database Anda
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek apakah ada parameter 'id' di URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 2. Mengambil data spesifik berdasarkan ID (Sesuaikan 'nama_tabel' dan kolom id Anda)
    $query = "SELECT * FROM galeri WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    // Jika data tidak ditemukan di database, kembalikan ke halaman galeri
    if (!$data) {
        header("Location: galeri.php");
        exit;
    }
} else {
    // Jika tidak ada ID sama sekali di URL, paksa kembali ke galeri
    header("Location: galeri.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail <?php echo $data['nama_motif']; ?> - Margi Batik</title>
    <style>
        /* Desain dasar halaman agar rapi (jika belum diatur) */
        body {
            font-family: Arial, sans-serif;
            background-color: #fcfcfc;
            margin: 0;
            padding: 0;
        }

        /* =========================================
           STYLING KHUSUS HALAMAN DETAIL MOTIF
        ========================================= */
        .detail-container {
            display: flex;
            flex-wrap: wrap;
            max-width: 1000px;
            margin: 50px auto;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .detail-img-container {
            flex: 1 1 400px; 
        }

        .detail-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover; 
            display: block;
        }

        .detail-content {
            flex: 1 1 400px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .detail-content .badge-asal {
            background-color: #5C4033; 
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: bold;
            align-self: flex-start;
            margin-bottom: 20px;
        }

        .detail-title {
            font-size: 2.5em;
            color: #333333;
            margin-bottom: 15px;
            margin-top: 0;
            font-family: serif; 
        }

        .detail-desc {
            font-size: 1.1em;
            line-height: 1.7;
            color: #555555;
            margin-bottom: 30px;
        }

        .btn-kembali {
            display: inline-block;
            padding: 10px 20px;
            background-color: #f5f5f5;
            color: #333333;
            text-decoration: none;
            border-radius: 8px;
            border: 1px solid #dddddd;
            font-weight: bold;
            transition: all 0.3s ease;
            align-self: flex-start;
        }

        .btn-kembali:hover {
            background-color: #5C4033;
            color: white;
            border-color: #5C4033;
        }

        /* Responsif untuk layar HP */
        @media (max-width: 768px) {
            .detail-container {
                margin: 20px;
                flex-direction: column;
            }
            
            .detail-content {
                padding: 25px;
            }
            
            .detail-title {
                font-size: 2em;
            }
        }
    </style>
</head>
<body>

    <div class="detail-container">
        
        <div class="detail-img-container">
            <img src="uploads/<?php echo $data['nama_file']; ?>" alt="<?php echo $data['nama_motif']; ?>" style="max-width: 100%;">
        </div>

        <div class="detail-content">
            <span class="badge-asal"><?php echo $data['asal_daerah']; ?></span>
            
            <h1 class="detail-title"><?php echo $data['nama_motif']; ?></h1>
            
            <div class="detail-desc">
                <p><?php echo nl2br($data['deskripsi']); ?></p> 
            </div>

            <br>
            <a href="galeri.php" class="btn-kembali">← Kembali ke Galeri</a>
        </div>

    </div>

</body>
</html>