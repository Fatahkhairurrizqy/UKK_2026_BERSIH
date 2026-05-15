<?php
require 'config.php';
if ($_SESSION['role'] !== 'super admin') exit;

$id = intval($_GET['id']);
$action = $_GET['action'];

if ($action == 'block') {
    mysqli_query($conn, "UPDATE users SET is_blocked = 1 WHERE id = $id");
} else {
    mysqli_query($conn, "UPDATE users SET is_blocked = 0 WHERE id = $id");
}
header("Location: dashboard_super_admin.php");
?>