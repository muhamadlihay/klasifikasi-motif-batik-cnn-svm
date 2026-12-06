<?php
include 'koneksi.php';

// Menarik data dari database tabel galeri
$query_galeri = mysqli_query($conn, "SELECT * FROM galeri ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Koleksi - Margi Batik</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #FDFBF7;
            font-family: 'Poppins', sans-serif;
            color: #4A3C31;
            margin: 0;
            padding-bottom: 50px;
        }
        
        /* Navbar (Sesuaikan dengan navbar website utama kamu) */
        .navbar { background-color: #5C4033; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .navbar a { color: white; text-decoration: none; margin-left: 20px; font-weight: 500; }
        
        .header-title {
            text-align: center;
            margin-top: 50px;
            margin-bottom: 40px;
        }
        .header-title h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            color: #5C4033;
            margin-bottom: 10px;
        }
        .header-title p {
            color: #7A6A5E;
            font-size: 1.1rem;
        }

        /* Grid Galeri */
        .gallery-container {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            padding: 0 20px;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(92, 64, 51, 0.08);
            transition: transform 0.3s ease;
            border: 1px solid #E2D4BB;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(92, 64, 51, 0.15);
        }

        .card-img-container {
            position: relative;
            height: 200px;
            overflow: hidden;
        }
        .card-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .badge-asal {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background-color: rgba(92, 64, 51, 0.85);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .card-body {
            padding: 20px;
        }
        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: #5C4033;
            margin: 0 0 10px 0;
        }
        .card-desc {
            color: #7A6A5E;
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .btn-selengkapnya {
            display: inline-block;
            color: #8B5A2B;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid transparent;
            transition: 0.3s;
        }
        .btn-selengkapnya:hover {
            border-bottom: 1px solid #8B5A2B;
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 50px;
            color: #7A6A5E;
            font-style: italic;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <div style="font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: bold;">Margi Batik</div>
        <div>
            <a href="klasifikasi.php">Klasifikasi</a>
            <a href="galeri.php">Galeri</a>
        </div>
    </div>

    <div class="header-title">
        <h1>Koleksi Margi Batik</h1>
        <p>Eksplorasi keindahan motif dan makna di balik setiap helai kain.</p>
    </div>

    <div class="gallery-container">
        <?php 
        if(mysqli_num_rows($query_galeri) > 0) {
            // Looping data dari database
            while($row = mysqli_fetch_assoc($query_galeri)) { 
        ?>
            <div class="card">
                <div class="card-img-container">
                    <img src="uploads/<?php echo $row['nama_file']; ?>" alt="<?php echo $row['nama_motif']; ?>">
                    <span class="badge-asal"><?php echo $row['asal_daerah']; ?></span>
                </div>
                <div class="card-body">
                    <h3 class="card-title"><?php echo $row['nama_motif']; ?></h3>
                    <p class="card-desc">
                        <?php echo substr($row['deskripsi'], 0, 100) . '...'; ?>
                    </p>
                    
                    <a href="detail_motif.php?id=<?php echo $row['id']; ?>" class="btn-selengkapnya">Selengkapnya →</a>
                    
                </div>
            </div>
        <?php 
            } 
        } else {
            // Pesan jika admin belum menambahkan data sama sekali
            echo "<div class='empty-state'>Belum ada koleksi motif batik yang ditambahkan oleh Admin.</div>";
        }
        ?>
    </div>

</body>
</html>