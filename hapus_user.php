<?php
require 'config.php';
if ($_SESSION['role'] !== 'super admin') exit;

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    header("Location: dashboard_super_admin.php?status=deleted");
}
?>