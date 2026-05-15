<?php
require 'config.php';

// 1. Proteksi: Hanya Super Admin yang bisa akses
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'super admin') {
    header("Location: dashboard_admin.php");
    exit;
}

// 2. Ambil data user yang akan diedit
if (!isset($_GET['id'])) {
    header("Location: dashboard_super_admin.php");
    exit;
}

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
$user = mysqli_fetch_assoc($query);

// Jika user tidak ditemukan
if (!$user) {
    echo "<script>alert('Pengguna tidak ditemukan!'); window.location='dashboard_super_admin.php';</script>";
    exit;
}

// 3. Proses Update Data
if (isset($_POST['update'])) {
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $role = $_POST['role'];
    $password_baru = $_POST['password'];

    // Jika password diisi, maka update password (dienkripsi). Jika kosong, gunakan password lama.
    if (!empty($password_baru)) {
        $password_fix = password_hash($password_baru, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET nama_lengkap='$nama_lengkap', username='$username', role='$role', password='$password_fix' WHERE id=$id";
    } else {
        $sql = "UPDATE users SET nama_lengkap='$nama_lengkap', username='$username', role='$role' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Data berhasil diperbarui!');
                window.location='dashboard_super_admin.php';
              </script>";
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
    <title>Edit Pengguna - Super Admin</title>
    <link rel="stylesheet" href="dasboard_super_admin.css">
    <style>
        .form-container {
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .btn-save {
            background: #dc3545;
            color: #fff;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-save:hover { background: #c82333; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; }
    </style>
</head>
<body>

<div class="form-container">
    <h2 style="text-align: center; color: #dc3545;">Edit Pengguna</h2>
    <p style="text-align: center; font-size: 13px; color: #666;">Mengubah data akun: <strong><?= htmlspecialchars($user['username']) ?></strong></p>
    <hr>

    <form action="" method="POST">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>

        <div class="form-group">
            <label>Role / Hak Akses</label>
            <select name="role">
                <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>User (Alumni)</option>
                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin (Petugas)</option>
            </select>
        </div>

        <div class="form-group">
            <label>Password Baru (Kosongkan jika tidak ingin diganti)</label>
            <input type="password" name="password" placeholder="Masukkan password baru">
        </div>

        <button type="submit" name="update" class="btn-save">Simpan Perubahan</button>
        <a href="dashboard_super_admin.php" class="back-link">← Kembali ke Dashboard</a>
    </form>
</div>

</body>
</html>