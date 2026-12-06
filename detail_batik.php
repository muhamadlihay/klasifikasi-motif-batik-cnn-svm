<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Batik | Margi Batik</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">MARGI<span>BATIK</span></div>
    <div class="menu">
        <a href="index.php">Home</a>
        <a href="galeri.php">Galeri</a>
        <a href="klasifikasi.php">Klasifikasi</a>
    </div>
</nav>

<main class="container detail-container">
    <?php
    include "koneksi.php";

    // Menangkap ID dari URL
    if(isset($_GET['id'])) {
        $id = $_GET['id'];
        $query = mysqli_query($conn, "SELECT * FROM batik WHERE id = '$id'");
        $row = mysqli_fetch_array($query);

        if($row) {
    ?>
            <div class="detail-wrapper">
                <div class="detail-image">
                    <img src="uploads/<?php echo $row['gambar']; ?>" alt="<?php echo $row['nama_batik']; ?>">
                </div>
                
                <div class="detail-info">
                    <span class="detail-city"><?php echo $row['kota_asal']; ?></span>
                    <h1 class="detail-title"><?php echo $row['nama_batik']; ?></h1>
                    
                    <div class="divider"></div>
                    
                    <div class="detail-description">
                        <h3>Filosofi & Deskripsi</h3>
                        <p><?php echo nl2br($row['deskripsi']); ?></p>
                    </div>

                    <div class="detail-action">
                        <a href="galeri.php" class="btn-back">&larr; Kembali ke Galeri</a>
                        <a href="klasifikasi.php" class="btn-primary">Cuba Klasifikasi</a>
                    </div>
                </div>
            </div>
    <?php 
        } else {
            echo "<p>Data batik tidak ditemukan.</p>";
        }
    } else {
        echo "<p>ID tidak valid.</p>";
    }
    ?>
</main>

<footer>
    <p>&copy; 2026 Margi Batik - Menjaga Warisan dengan Teknologi</p>
</footer>

</body>
</html>