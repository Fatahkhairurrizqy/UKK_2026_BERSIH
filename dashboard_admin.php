<?php
require 'config.php';

// Proteksi Ketat: Hanya Admin dan Super Admin
if (!isset($_SESSION['logged_in']) || !in_array($_SESSION['role'], ['admin', 'super admin'])) {
    header("Location: dashboard_user.php"); 
    exit;
}

// Ambil Statistik
$query_total = "SELECT COUNT(*) as total FROM alumni";
$result_total = mysqli_query($conn, $query_total);
$total_alumni = mysqli_fetch_assoc($result_total)['total'];

// Ambil Data Lengkap
$query_alumni = "SELECT * FROM alumni ORDER BY id DESC";
$result_alumni = mysqli_query($conn, $query_alumni);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Telkom School</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .btn-edit { background-color: #ffc107; color: #000; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 12px; margin-right: 5px; display: inline-block; }
        .btn-delete { background-color: #dc3545; color: #fff; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 12px; display: inline-block; cursor: pointer; border: none; }
        .btn-add { background-color: #e63333; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="dashboard">
        <nav class="navbar">
            <div class="logo-section">
                <img src="oip.jpg" alt="Logo">
                <div><h2>Telkom School</h2><p>Admin Panel</p></div>
            </div>
            <div class="user-info">
                <span><strong><?= htmlspecialchars($_SESSION['nama']) ?></strong> (<?= htmlspecialchars($_SESSION['role']) ?>)</span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </nav>

        <div class="container">
            <div class="stats-grid">
                <div class="stat-card only-alumni">
                    <h3><?= $total_alumni ?></h3>
                    <p>Total Alumni Terdaftar</p>
                </div>
            </div>

            <div class="data-section">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3>Manajemen Data Alumni</h3>
                    <a href="tambah_alumni.php" class="btn-add">+ Tambah Alumni</a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jurusan</th>
                            <th>Tahun</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($result_alumni)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['jurusan']) ?></td>
                            <td><?= htmlspecialchars($row['tahun_lulus']) ?></td>
                            <td style="text-align: center;">
                                <a href="edit_alumni.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                                <a href="delete.php?id=<?= $row['id'] ?>" class="btn-delete swal-confirm" data-nama="<?= htmlspecialchars($row['nama']) ?>">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    document.querySelectorAll('.swal-confirm').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('href');
            const nama = this.getAttribute('data-nama');
            Swal.fire({
                title: 'Hapus Data?',
                text: "Anda akan menghapus data " + nama,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) window.location.href = url;
            });
        });
    });
    </script>
</body>
</html>