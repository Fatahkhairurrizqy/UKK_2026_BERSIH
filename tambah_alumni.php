<?php
require 'config.php';

// 1. PROTEKSI: Hanya Admin dan Super Admin yang bisa menambah data
if (!isset($_SESSION['logged_in']) || !in_array($_SESSION['role'], ['admin', 'super admin'])) {
    header("Location: dashboard_user.php");
    exit;
}

// Tentukan halaman tujuan berdasarkan role pengguna yang sedang login
$redirect_page = ($_SESSION['role'] === 'super admin') ? 'dashboard_super_admin.php' : 'dashboard_admin.php';

// 2. Proses Insert Data jika tombol Simpan ditekan
if (isset($_POST['submit'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jurusan = $_POST['jurusan'];
    $tahun = $_POST['tahun'];
    
    // Opsional: Ambil user_id dari session jika tabel alumni membutuhkan relasi ke siapa yang menginput
    $user_id = $_SESSION['user_id'];

    // Menggunakan Prepared Statement agar aman dari SQL Injection
    $query = "INSERT INTO alumni (nama, jurusan, tahun_lulus, user_id) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssii", $nama, $jurusan, $tahun, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
                alert('Data alumni berhasil ditambahkan!'); 
                window.location='$redirect_page';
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
    <title>Tambah Alumni - Telkom School</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container-tambah {
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .logo-tambah { width: 80px; margin-bottom: 15px; }
        .form-group { text-align: left; margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; }
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 14px;
        }
        .form-group input:focus {
            border-color: #dc3545;
            outline: none;
            box-shadow: 0 0 5px rgba(220, 53, 69, 0.2);
        }
        .btn-submit {
            background-color: #eb3636;
            color: white;
            border: none;
            padding: 12px 20px;
            width: 100%;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
        }
        .btn-submit:hover { background-color: #df2814; }
        .link-back {
            display: inline-block;
            margin-top: 15px;
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }
        .link-back:hover { color: #dc3545; text-decoration: underline; }
        input::placeholder { color: #ccc; font-style: italic; }
    </style>
</head>
<body>
    <div class="container-tambah">
        <img src="oip.jpg" alt="Logo Telkom School" class="logo-tambah">
        <h2 style="margin: 0;">Telkom School</h2>
        <p style="color: #666; margin-bottom: 25px;">Tambah Data Alumni Baru</p>

        <form method="POST" action="">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap..." required autofocus>
            </div>

            <div class="form-group">
                <label>Jurusan</label>
                <select name="jurusan" required>
                    <option value="" disabled selected>- Pilih Jurusan -</option>
                    <option value="RPL">Rekayasa Perangkat Lunak (RPL)</option>
                    <option value="TKJ">Teknik Komputer & Jaringan (TKJ)</option>
                    <option value="TJAT">Teknik Jaringan Akses Telekomunikasi (TJAT)</option>
                    <option value="ANIMASI">Animasi</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tahun Lulus</label>
                <input type="number" name="tahun" placeholder="Contoh: 2024" min="1990" max="2030" required>
            </div>

            <button type="submit" name="submit" class="btn-submit">Simpan Data</button>
            <!-- PERBAIKAN: Menggunakan variabel $redirect_page agar kembali ke halaman yang sesuai -->
            <a href="<?= $redirect_page ?>" class="link-back">Kembali ke Dashboard</a>
        </form>
    </div>
</body>
</html>