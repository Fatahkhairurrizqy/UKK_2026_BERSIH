<?php
require 'config.php';

// Pastikan hanya admin/super admin yang bisa akses
if (!isset($_SESSION['logged_in']) || !in_array($_SESSION['role'], ['admin', 'super admin'])) {
    header("Location: index.php");
    exit;
}

// Tentukan halaman tujuan berdasarkan role pengguna yang sedang login
$redirect_page = ($_SESSION['role'] === 'super admin') ? 'dashboard_super_admin.php' : 'dashboard_admin.php';

if (isset($_GET['id'])) {
    // Gunakan intval untuk keamanan agar hanya angka yang diproses
    $id = intval($_GET['id']);

    // Query hapus
    $query = "DELETE FROM alumni WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result) {
        // Menggunakan variabel $redirect_page agar kembali ke halaman yang tepat
        echo "<script>
                alert('Data alumni berhasil dihapus!');
                window.location.href = '$redirect_page'; 
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // Jika akses tanpa ID, arahkan kembali sesuai role
    header("Location: $redirect_page");
}
?>