<?php
require 'config.php';

// 1. PROTEKSI: Cek login dan pastikan hanya Admin/Super Admin yang bisa masuk
if (!isset($_SESSION['logged_in']) || !in_array($_SESSION['role'], ['admin', 'super admin'])) {
    header("Location: index.php");
    exit;
}

// Tentukan halaman tujuan berdasarkan role pengguna
$redirect_page = ($_SESSION['role'] === 'super admin') ? 'dashboard_super_admin.php' : 'dashboard_admin.php';

// 2. Cek apakah ID ada di URL
if (!isset($_GET['id'])) {
    header("Location: $redirect_page");
    exit;
}

$id = intval($_GET['id']);

// 3. Ambil data alumni menggunakan Prepared Statement
$query = "SELECT * FROM alumni WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='$redirect_page';</script>";
    exit;
}

// 4. Proses Update jika tombol ditekan
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jurusan = $_POST['jurusan'];
    $tahun = $_POST['tahun'];

    // Update query
    $update_query = "UPDATE alumni SET nama=?, jurusan=?, tahun_lulus=? WHERE id=?";
    $stmt_update = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($stmt_update, "ssii", $nama, $jurusan, $tahun, $id);
    
    if (mysqli_stmt_execute($stmt_update)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='$redirect_page';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alumni - Telkom School</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        .container-edit {
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .logo-edit { width: 80px; margin-bottom: 15px; }
        .form-group { text-align: left; margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
        }
        .btn-save {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 12px 20px;
            width: 100%;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        .btn-save:hover { background-color: #c82333; }
        .link-back {
            display: inline-block;
            margin-top: 15px;
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }
        .link-back:hover { text-decoration: underline; }
        input::placeholder { color: rgba(0, 0, 0, 0.3); font-style: italic; }
    </style>
</head>
<body>
    <div class="container-edit">
        <img src="oip.jpg" alt="Logo" class="logo-edit">
        <h2>Telkom School</h2>
        <p style="color: #666; margin-bottom: 20px;">Edit Data Alumni</p>

        <form method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" 
                       value="<?= htmlspecialchars($data['nama']) ?>" 
                       placeholder="Contoh: Fatah Khairurrizqy" required>
            </div>

            <div class="form-group">
                <label>Jurusan</label>
                <select name="jurusan">
                    <option value="RPL" <?= $data['jurusan'] == 'RPL' ? 'selected' : '' ?>>RPL</option>
                    <option value="TKJ" <?= $data['jurusan'] == 'TKJ' ? 'selected' : '' ?>>TKJ</option>
                    <option value="TJAT" <?= $data['jurusan'] == 'TJAT' ? 'selected' : '' ?>>TJAT</option>
                    <option value="ANIMASI" <?= $data['jurusan'] == 'ANIMASI' ? 'selected' : '' ?>>ANIMASI</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tahun Lulus</label>
                <input type="number" name="tahun" value="<?= htmlspecialchars($data['tahun_lulus']) ?>" required>
            </div>

            <button type="submit" name="update" class="btn-save">Simpan Perubahan</button>
            <!-- PERBAIKAN: Link kembali menggunakan variabel $redirect_page -->
            <a href="<?= $redirect_page ?>" class="link-back">Batal dan Kembali</a>
        </form>
    </div>
</body>
</html>