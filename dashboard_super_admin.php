<?php
require 'config.php';

// 1. PROTEKSI KETAT
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'super admin') {
    header("Location: dashboard_admin.php");
    exit;
}

// 2. AMBIL DATA STATISTIK
$total_alumni = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM alumni"))['total'];
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];

// 3. AMBIL DATA PENGGUNA (Bukan Super Admin)
$query_users = "SELECT * FROM users WHERE role != 'super admin' ORDER BY id DESC";
$result_users = mysqli_query($conn, $query_users);

// 4. AMBIL DATA ALUMNI TERBARU
$query_alumni = "SELECT * FROM alumni ORDER BY id DESC LIMIT 5";
$result_alumni = mysqli_query($conn, $query_alumni);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Super Admin Control Panel</title>
    <link rel="stylesheet" href="dasboard_super_admin.css"> <!-- Pastikan nama file CSS benar -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <nav class="navbar">
        <div class="logo-section">
            <img src="oip.jpg" alt="Logo">
            <div class="brand-text">
                <h1>Super Admin</h1>
                <p>Full System Control</p>
            </div>
        </div>
        <div class="user-profile">
            <div class="user-info">
                <h4><?= htmlspecialchars($_SESSION['nama']) ?></h4>
            </div>
            <a href="logout.php" class="logout-btn">Keluar</a>
        </div>
    </nav>

    <div class="super-container">
        <!-- Statistik -->
        <div class="grid-stats">
            <div class="card-stat">
                <h2><?= $total_alumni ?></h2>
                <p>Total Alumni</p>
            </div>
            <div class="card-stat" style="border-left-color: #1976d2;">
                <h2><?= $total_users ?></h2>
                <p>Total Pengguna Sistem</p>
            </div>
        </div>

        <!-- KELOLA PENGGUNA -->
        <div class="main-card">
            <div class="section-header">
                <h3>Kelola Pengguna (Admin & User)</h3>
                <a href="tambah_alumni.php" class="btn-create">+ Buat Akun Baru</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = mysqli_fetch_assoc($result_users)): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= htmlspecialchars($user['nama_lengkap']) ?></td>
                        <td><span class="badge <?= $user['role'] == 'admin' ? 'badge-admin' : 'badge-user' ?>"><?= $user['role'] ?></span></td>
                        <td>
                            <?php if(isset($user['is_blocked']) && $user['is_blocked'] == 1): ?>
                                <span class="badge badge-blocked">Terblokir</span>
                            <?php else: ?>
                                <span style="color: green;">● Aktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <!-- Perbaikan: Mengarah ke edit_user.php bukan edit_alumni.php -->
                            <a href="edit_user.php?id=<?= $user['id'] ?>" class="btn-action btn-edit">Edit</a>
                            
                            <a href="kontrol_user.php?action=<?= (isset($user['is_blocked']) && $user['is_blocked'] == 1) ? 'unblock' : 'block' ?>&id=<?= $user['id'] ?>" 
                               class="btn-action btn-block swal-action" 
                               data-type="<?= (isset($user['is_blocked']) && $user['is_blocked'] == 1) ? 'mengaktifkan' : 'memblokir' ?>">
                               <?= (isset($user['is_blocked']) && $user['is_blocked'] == 1) ? 'Buka Blokir' : 'Blokir' ?>
                            </a>
                            
                            <!-- Perbaikan: Pastikan file hapus_user.php ada -->
                            <a href="hapus_user.php?id=<?= $user['id'] ?>" class="btn-action btn-delete swal-action" data-type="menghapus">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- DATA ALUMNI TERBARU -->
        <div class="main-card">
            <div class="section-header">
                <h3>Data Alumni Terbaru</h3>
                <a href="data_alumni.php" style="color: #dc3545;">Lihat Semua Alumni →</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Tahun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($alumni = mysqli_fetch_assoc($result_alumni)): ?>
                    <tr>
                        <td><?= htmlspecialchars($alumni['nama']) ?></td>
                        <td><?= $alumni['jurusan'] ?></td>
                        <td><?= $alumni['tahun_lulus'] ?></td>
                        <td>
                            <a href="edit_alumni.php?id=<?= $alumni['id'] ?>" class="btn-action btn-edit">Edit</a>
                            <a href="delete.php?id=<?= $alumni['id'] ?>" class="btn-action btn-delete swal-action" data-type="menghapus">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    document.querySelectorAll('.swal-action').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('href');
            const type = this.getAttribute('data-type');
            
            Swal.fire({
                title: 'Konfirmasi Tindakan',
                text: "Apakah Anda yakin ingin " + type + " data ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Ya, Lanjutkan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) { window.location.href = url; }
            });
        });
    });
    </script>
</body>
</html>