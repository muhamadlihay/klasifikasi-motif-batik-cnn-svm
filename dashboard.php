<?php
session_start();
include 'koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] !== true) {
    header("Location: login.php");
    exit;
}

$pesan = "";

// ==========================================
// 1. LOGIKA HAPUS RIWAYAT (DATA SAMPAH)
// ==========================================
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $query_file = mysqli_query($conn, "SELECT nama_file FROM riwayat_klasifikasi WHERE id='$id_hapus'");
    if (mysqli_num_rows($query_file) > 0) {
        $data_file = mysqli_fetch_assoc($query_file);
        $path_file = "uploads/" . $data_file['nama_file'];
        if (file_exists($path_file)) { unlink($path_file); }
        mysqli_query($conn, "DELETE FROM riwayat_klasifikasi WHERE id='$id_hapus'");
        header("Location: dashboard.php?pesan=hapus_sukses"); 
        exit;
    }
}

// ==========================================
// 2. LOGIKA VALIDASI BENAR (AI TEPAT)
// ==========================================
if (isset($_GET['valid'])) {
    $id_valid = $_GET['valid'];
    // Ambil prediksi AI untuk dijadikan label permanen
    $query_get = mysqli_query($conn, "SELECT motif_prediksi FROM riwayat_klasifikasi WHERE id='$id_valid'");
    $data = mysqli_fetch_assoc($query_get);
    $label = $data['motif_prediksi'];
    
    mysqli_query($conn, "UPDATE riwayat_klasifikasi SET status_validasi='valid', label_koreksi='$label' WHERE id='$id_valid'");
    header("Location: dashboard.php?pesan=valid_sukses");
    exit;
}

// ==========================================
// 3. LOGIKA SIMPAN KOREKSI LABEL (AI SALAH)
// ==========================================
if (isset($_POST['simpan_koreksi'])) {
    $id_koreksi = $_POST['id'];
    $label_baru = strtoupper(mysqli_real_escape_string($conn, $_POST['label_baru']));
    
    mysqli_query($conn, "UPDATE riwayat_klasifikasi SET status_validasi='koreksi', label_koreksi='$label_baru' WHERE id='$id_koreksi'");
    header("Location: dashboard.php?pesan=koreksi_sukses");
    exit;
}

// Notifikasi
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 'hapus_sukses') $pesan = "<div class='alert success'>Data riwayat berhasil dihapus!</div>";
    if ($_GET['pesan'] == 'valid_sukses') $pesan = "<div class='alert success'>Data berhasil divalidasi sebagai Benar!</div>";
    if ($_GET['pesan'] == 'koreksi_sukses') $pesan = "<div class='alert success'>Label prediksi berhasil dikoreksi!</div>";
}

// Cek apakah Admin sedang menekan tombol Koreksi
$is_koreksi = false;
$koreksi_id = $koreksi_prediksi = $koreksi_gambar = "";
if (isset($_GET['koreksi'])) {
    $is_koreksi = true;
    $id = $_GET['koreksi'];
    $query_koreksi = mysqli_query($conn, "SELECT * FROM riwayat_klasifikasi WHERE id='$id'");
    if ($row = mysqli_fetch_assoc($query_koreksi)) {
        $koreksi_id = $row['id'];
        $koreksi_prediksi = $row['motif_prediksi'];
        $koreksi_gambar = $row['nama_file'];
    }
}

// Ambil data untuk tabel
$query_riwayat = mysqli_query($conn, "SELECT * FROM riwayat_klasifikasi ORDER BY waktu_prediksi DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Margi Batik</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { background-color: #FDFBF7; font-family: 'Poppins', sans-serif; color: #4A3C31; margin: 0; padding-bottom: 50px; }
        .navbar { background-color: #5C4033; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .navbar h1 { margin: 0; font-family: 'Playfair Display', serif; font-size: 1.5rem; }
        .nav-links a { color: white; text-decoration: none; margin-left: 20px; font-weight: 500; }
        .nav-links a.logout { color: #F0B4B4; }
        
        .container { padding: 40px; max-width: 1100px; margin: 0 auto; }
        h2 { font-family: 'Playfair Display', serif; color: #5C4033; border-bottom: 2px solid #E2D4BB; padding-bottom: 10px; margin-bottom: 30px;}
        
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 8px; font-weight: 500; }
        .alert.success { background-color: #E8F5E9; color: #2E7D32; border: 1px solid #C8E6C9; }
        
        /* Form Koreksi */
        .koreksi-card { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; border-left: 5px solid #E28F27; display: flex; align-items: center; gap: 20px;}
        .koreksi-img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; border: 1px solid #C4B4A4; }
        .koreksi-form { flex: 1; }
        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; color: #7A6A5E; font-size: 0.9rem; margin-bottom: 5px; }
        .input-group input { width: 100%; padding: 10px; border: 1px solid #C4B4A4; border-radius: 6px; font-family: 'Poppins'; }
        .btn-submit { background-color: #E28F27; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-family: 'Poppins'; transition: 0.3s; }
        .btn-submit:hover { background-color: #B5711C; }
        .btn-batal { color: #7A6A5E; text-decoration: none; margin-left: 15px; font-size: 0.9rem; }

        /* Tabel */
        table { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #E2D4BB; font-size: 0.95rem; }
        th { background-color: #F0E6D2; color: #5C4033; font-weight: 600; }
        tr:hover { background-color: #FCFAFA; }
        .img-preview { width: 70px; height: 70px; object-fit: cover; border-radius: 6px; border: 1px solid #E2D4BB; }
        
        /* Badges */
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 500; display: inline-block; }
        .badge.belum { background-color: #F1F5F9; color: #475569; border: 1px solid #CBD5E1; }
        .badge.valid { background-color: #DCFCE7; color: #166534; border: 1px solid #86EFAC; }
        .badge.koreksi { background-color: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; }

        /* Buttons */
        .action-buttons { display: flex; gap: 6px; flex-wrap: wrap; }
        .btn-sm { padding: 6px 10px; border-radius: 4px; color: white; text-decoration: none; font-size: 0.8rem; transition: 0.3s; }
        .btn-benar { background-color: #22C55E; } .btn-benar:hover { background-color: #16A34A; }
        .btn-edit { background-color: #E28F27; } .btn-edit:hover { background-color: #B5711C; }
        .btn-hapus { background-color: #EF4444; } .btn-hapus:hover { background-color: #DC2626; }
    </style>
</head>
<body>

<div class="navbar">
    <h1>Admin Panel</h1>
    <div class="nav-links">
        <a href="dashboard.php">Riwayat Prediksi</a>
        <a href="admin_galeri.php">Kelola Galeri</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

<div class="container">
    <?php echo $pesan; ?>

    <?php if ($is_koreksi): ?>
    <div class="koreksi-card" id="form-koreksi">
        <img src="uploads/<?php echo $koreksi_gambar; ?>" class="koreksi-img" alt="Batik">
        <div class="koreksi-form">
            <h3 style="margin-top: 0; color: #5C4033; font-family: 'Playfair Display';">Koreksi Label Motif</h3>
            <p style="margin: 0 0 15px 0; font-size: 0.9rem; color: #7A6A5E;">Prediksi AI sebelumnya: <strong><?php echo $koreksi_prediksi; ?></strong></p>
            <form action="" method="POST">
                <input type="hidden" name="id" value="<?php echo $koreksi_id; ?>">
                <div class="input-group">
                    <label>Masukkan Label Motif yang Benar</label>
                    <input type="text" name="label_baru" placeholder="Contoh: MEGAMENDUNG" required autofocus>
                </div>
                <button type="submit" name="simpan_koreksi" class="btn-submit">Simpan Koreksi</button>
                <a href="dashboard.php" class="btn-batal">Batal</a>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <h2>Validasi Data Klasifikasi (Dataset)</h2>
    <table>
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Prediksi AI</th>
                <th>Confidence</th>
                <th>Waktu</th>
                <th>Status Validasi</th>
                <th>Label Akhir</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(mysqli_num_rows($query_riwayat) > 0) {
                while($row = mysqli_fetch_assoc($query_riwayat)) { 
            ?>
                <tr>
                    <td><img src="uploads/<?php echo $row['nama_file']; ?>" class="img-preview" alt="Batik"></td>
                    <td><?php echo $row['motif_prediksi']; ?></td>
                    <td><?php echo $row['confidence']; ?>%</td>
                    <td style="font-size: 0.85rem; color:#7A6A5E;"><?php echo date('d M Y H:i', strtotime($row['waktu_prediksi'])); ?></td>
                    
                    <td>
                        <?php if($row['status_validasi'] == 'belum'): ?>
                            <span class="badge belum">Belum Divalidasi</span>
                        <?php elseif($row['status_validasi'] == 'valid'): ?>
                            <span class="badge valid">Tepat / Valid</span>
                        <?php else: ?>
                            <span class="badge koreksi">Telah Dikoreksi</span>
                        <?php endif; ?>
                    </td>
                    
                    <td><strong><?php echo $row['label_koreksi'] ? $row['label_koreksi'] : '-'; ?></strong></td>
                    
                    <td class="action-buttons">
                        <?php if($row['status_validasi'] == 'belum'): ?>
                            <a href="?valid=<?php echo $row['id']; ?>" class="btn-sm btn-benar" title="Tebakan AI Sudah Benar">✔️ Benar</a>
                            <a href="?koreksi=<?php echo $row['id']; ?>#form-koreksi" class="btn-sm btn-edit" title="Perbaiki Tebakan AI">✏️ Koreksi</a>
                        <?php endif; ?>
                        <a href="?hapus=<?php echo $row['id']; ?>" class="btn-sm btn-hapus" onclick="return confirm('Hapus gambar ini dari riwayat?');" title="Hapus Gambar">🗑️ Hapus</a>
                    </td>
                </tr>
            <?php 
                } 
            } else {
                echo "<tr><td colspan='7' style='text-align:center; padding: 20px; color:#7A6A5E;'>Belum ada riwayat klasifikasi.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>