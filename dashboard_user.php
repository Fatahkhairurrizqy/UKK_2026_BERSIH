<?php
require 'config.php';

// Cek Login Umum
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// Ambil Statistik
$query_total = "SELECT COUNT(*) as total FROM alumni";
$result_total = mysqli_query($conn, $query_total);
$total_alumni = mysqli_fetch_assoc($result_total)['total'];

// Ambil Data (Sama seperti admin, tapi tanpa hak edit)
$query_alumni = "SELECT * FROM alumni ORDER BY id DESC";
$result_alumni = mysqli_query($conn, $query_alumni);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Alumni - Telkom School</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard">
        <nav class="navbar">
            <div class="logo-section">
                <img src="oip.jpg" alt="Logo">
                <div><h2>Telkom School</h2><p>Portal Alumni</p></div>
            </div>
            <div class="user-info">
                <span><?= htmlspecialchars($_SESSION['nama']) ?> (User)</span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </nav>

        <div class="container">
            <div class="stats-grid">
                <div class="stat-card only-alumni">
                    <h3><?= $total_alumni ?></h3>
                    <p>Total Alumni</p>
                </div>
            </div>

            <div class="data-section">
                <h3>Daftar Alumni</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jurusan</th>
                            <th>Tahun Lulus</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($result_alumni)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['jurusan']) ?></td>
                            <td><?= htmlspecialchars($row['tahun_lulus']) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <div style="margin-top: 20px; color: #666; font-size: 0.9em; text-align: center;">
                    <p><i>Ingin memperbarui data Anda? Silakan hubungi bagian Admin Sekolah.</i></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>