<?php
session_start();
include 'koneksi.php';

// Proteksi Admin: Tendang jika belum login
if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] !== true) {
    header("Location: login.php");
    exit;
}

$pesan = "";

// ==========================================
// 1. LOGIKA TAMBAH DATA GALERI
// ==========================================
if (isset($_POST['tambah'])) {
    $nama_motif = mysqli_real_escape_string($conn, $_POST['nama_motif']);
    $asal_daerah = mysqli_real_escape_string($conn, $_POST['asal_daerah']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $file_name = $_FILES['gambar']['name'];
    $file_tmp = $_FILES['gambar']['tmp_name'];
    
    $nama_file_baru = time() . "_galeri_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $file_name);
    $folder_tujuan = "uploads/" . $nama_file_baru;

    if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }

    if (move_uploaded_file($file_tmp, $folder_tujuan)) {
        $query_insert = "INSERT INTO galeri (nama_motif, asal_daerah, deskripsi, nama_file) 
                         VALUES ('$nama_motif', '$asal_daerah', '$deskripsi', '$nama_file_baru')";
        if (mysqli_query($conn, $query_insert)) {
            $pesan = "<div class='alert success'>Berhasil menambahkan motif batik ke galeri!</div>";
        } else {
            $pesan = "<div class='alert error'>Gagal menyimpan data ke database.</div>";
        }
    } else {
        $pesan = "<div class='alert error'>Gagal mengunggah file gambar.</div>";
    }
}

// ==========================================
// 2. LOGIKA HAPUS DATA GALERI
// ==========================================
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $query_file = mysqli_query($conn, "SELECT nama_file FROM galeri WHERE id='$id_hapus'");
    if (mysqli_num_rows($query_file) > 0) {
        $data_file = mysqli_fetch_assoc($query_file);
        $path_file = "uploads/" . $data_file['nama_file'];
        
        if (file_exists($path_file)) { unlink($path_file); }
        mysqli_query($conn, "DELETE FROM galeri WHERE id='$id_hapus'");
        header("Location: admin_galeri.php?pesan=hapus_sukses"); 
        exit;
    }
}

// ==========================================
// 3. LOGIKA EDIT DATA GALERI
// ==========================================
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama_motif = mysqli_real_escape_string($conn, $_POST['nama_motif']);
    $asal_daerah = mysqli_real_escape_string($conn, $_POST['asal_daerah']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $gambar_lama = $_POST['gambar_lama'];
    
    $nama_file_baru = $gambar_lama; // Default jika gambar tidak diganti

    // Jika admin mengupload gambar baru saat diedit
    if ($_FILES['gambar']['name'] != '') {
        $file_name = $_FILES['gambar']['name'];
        $file_tmp = $_FILES['gambar']['tmp_name'];
        $nama_file_baru = time() . "_galeri_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $file_name);
        
        if (move_uploaded_file($file_tmp, "uploads/" . $nama_file_baru)) {
            // Hapus gambar yang lama agar server tidak penuh
            if (file_exists("uploads/" . $gambar_lama)) { unlink("uploads/" . $gambar_lama); }
        }
    }

    $query_update = "UPDATE galeri SET nama_motif='$nama_motif', asal_daerah='$asal_daerah', deskripsi='$deskripsi', nama_file='$nama_file_baru' WHERE id='$id'";
    if (mysqli_query($conn, $query_update)) {
        header("Location: admin_galeri.php?pesan=update_sukses");
        exit;
    } else {
        $pesan = "<div class='alert error'>Gagal memperbarui data.</div>";
    }
}

// Cek Notifikasi dari URL
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 'hapus_sukses') $pesan = "<div class='alert success'>Data berhasil dihapus!</div>";
    if ($_GET['pesan'] == 'update_sukses') $pesan = "<div class='alert success'>Data motif berhasil diperbarui!</div>";
}

// Cek apakah sedang dalam mode Edit
$is_edit = false;
$edit_id = $edit_nama = $edit_asal = $edit_deskripsi = $edit_gambar = "";

if (isset($_GET['edit'])) {
    $is_edit = true;
    $id_edit = $_GET['edit'];
    $query_edit = mysqli_query($conn, "SELECT * FROM galeri WHERE id='$id_edit'");
    if(mysqli_num_rows($query_edit) > 0) {
        $data_edit = mysqli_fetch_assoc($query_edit);
        $edit_id = $data_edit['id'];
        $edit_nama = $data_edit['nama_motif'];
        $edit_asal = $data_edit['asal_daerah'];
        $edit_deskripsi = $data_edit['deskripsi'];
        $edit_gambar = $data_edit['nama_file'];
    }
}

// Ambil semua data untuk tabel
$query_galeri = mysqli_query($conn, "SELECT * FROM galeri ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Galeri - Margi Batik</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { background-color: #FDFBF7; font-family: 'Poppins', sans-serif; color: #4A3C31; margin: 0; padding-bottom: 50px; }
        .navbar { background-color: #5C4033; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .navbar h1 { margin: 0; font-family: 'Playfair Display', serif; font-size: 1.5rem; }
        .nav-links a { color: white; text-decoration: none; margin-left: 20px; font-weight: 500; }
        .nav-links a.logout { color: #F0B4B4; }
        
        .container { padding: 40px; max-width: 1000px; margin: 0 auto; }
        h2 { font-family: 'Playfair Display', serif; color: #5C4033; border-bottom: 2px solid #E2D4BB; padding-bottom: 10px;}
        
        .form-card { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 40px; border-left: <?php echo $is_edit ? "5px solid #E28F27" : "5px solid #5C4033"; ?>;}
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; color: #7A6A5E; margin-bottom: 8px; font-size: 0.95rem; font-weight: 500; }
        .input-group input[type="text"], .input-group textarea { width: 100%; padding: 12px; border: 1px solid #C4B4A4; border-radius: 8px; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        .input-group textarea { resize: vertical; height: 100px; }
        .input-group input[type="file"] { background-color: #FCFAFA; padding: 10px; border: 1px dashed #C4B4A4; border-radius: 8px; width: 100%; box-sizing: border-box; }
        
        .btn-submit { background-color: <?php echo $is_edit ? "#E28F27" : "#5C4033"; ?>; color: #fff; border: none; padding: 12px 25px; border-radius: 8px; font-size: 1rem; cursor: pointer; transition: 0.3s; font-family: 'Poppins', sans-serif; font-weight: 500;}
        .btn-submit:hover { background-color: <?php echo $is_edit ? "#B5711C" : "#3E2B22"; ?>; }
        
        .btn-batal { display: inline-block; background: transparent; border: 1px solid #7A6A5E; color: #7A6A5E; padding: 11px 20px; border-radius: 8px; text-decoration: none; margin-left: 10px; transition: 0.3s; }
        .btn-batal:hover { background: #F0E6D2; }

        table { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-radius: 8px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #E2D4BB; }
        th { background-color: #F0E6D2; color: #5C4033; font-weight: 600; }
        tr:hover { background-color: #FCFAFA; }
        .img-preview { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #E2D4BB; }
        
        .action-buttons { display: flex; gap: 8px; }
        .btn-edit { background-color: #E28F27; color: white; text-decoration: none; padding: 8px 12px; border-radius: 5px; font-size: 0.85rem; font-weight: 500; transition: 0.3s;}
        .btn-edit:hover { background-color: #B5711C; }
        .btn-hapus { background-color: #C81E1E; color: white; text-decoration: none; padding: 8px 12px; border-radius: 5px; font-size: 0.85rem; font-weight: 500; transition: 0.3s;}
        .btn-hapus:hover { background-color: #A01818; }

        .alert { padding: 15px; margin-bottom: 20px; border-radius: 8px; font-weight: 500; }
        .alert.success { background-color: #E8F5E9; color: #2E7D32; border: 1px solid #C8E6C9; }
        .alert.error { background-color: #FFEBEE; color: #C62828; border: 1px solid #FFCDD2; }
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

    <div class="form-card" id="form-area">
        <h2><?php echo $is_edit ? "Edit Data Motif: " . $edit_nama : "Tambah Motif ke Galeri"; ?></h2>
        
        <form action="" method="POST" enctype="multipart/form-data">
            <?php if($is_edit): ?>
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                <input type="hidden" name="gambar_lama" value="<?php echo $edit_gambar; ?>">
            <?php endif; ?>

            <div class="input-group">
                <label>Nama Motif Batik</label>
                <input type="text" name="nama_motif" value="<?php echo $edit_nama; ?>" placeholder="Contoh: Batik Parang" required>
            </div>
            <div class="input-group">
                <label>Asal Daerah</label>
                <input type="text" name="asal_daerah" value="<?php echo $edit_asal; ?>" placeholder="Contoh: Yogyakarta" required>
            </div>
            <div class="input-group">
                <label>Deskripsi / Filosofi Singkat</label>
                <textarea name="deskripsi" placeholder="Tulis deskripsi atau filosofi batik di sini..." required><?php echo $edit_deskripsi; ?></textarea>
            </div>
            
            <div class="input-group">
                <label>Unggah Gambar Batik <?php echo $is_edit ? "(Biarkan kosong jika tidak ingin mengganti gambar)" : ""; ?></label>
                <input type="file" name="gambar" accept="image/*" <?php echo $is_edit ? "" : "required"; ?>>
                <?php if($is_edit): ?>
                    <p style="font-size: 0.85rem; color: #7A6A5E; margin-top: 5px;">Gambar saat ini: <?php echo $edit_gambar; ?></p>
                <?php endif; ?>
            </div>

            <?php if($is_edit): ?>
                <button type="submit" name="update" class="btn-submit">Simpan Perubahan</button>
                <a href="admin_galeri.php" class="btn-batal">Batal</a>
            <?php else: ?>
                <button type="submit" name="tambah" class="btn-submit">+ Simpan ke Galeri</button>
            <?php endif; ?>
        </form>
    </div>

    <h2>Daftar Koleksi Galeri Saat Ini</h2>
    <table>
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Motif</th>
                <th>Asal Daerah</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(mysqli_num_rows($query_galeri) > 0) {
                while($row = mysqli_fetch_assoc($query_galeri)) { 
            ?>
                <tr>
                    <td>
                        <img src="uploads/<?php echo $row['nama_file']; ?>" class="img-preview" alt="<?php echo $row['nama_motif']; ?>">
                    </td>
                    <td><strong><?php echo $row['nama_motif']; ?></strong></td>
                    <td><?php echo $row['asal_daerah']; ?></td>
                    <td style="max-width: 300px; font-size: 0.9rem; color: #7A6A5E;"><?php echo substr($row['deskripsi'], 0, 80) . '...'; ?></td>
                    <td class="action-buttons">
                        <a href="?edit=<?php echo $row['id']; ?>#form-area" class="btn-edit">Edit</a>
                        <a href="?hapus=<?php echo $row['id']; ?>" class="btn-hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus batik ini dari galeri?');">Hapus</a>
                    </td>
                </tr>
            <?php 
                } 
            } else {
                echo "<tr><td colspan='5' style='text-align:center; padding: 30px; color: #7A6A5E;'>Belum ada data di galeri. Silakan tambah data baru di atas.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>