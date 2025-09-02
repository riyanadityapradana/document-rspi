<?php
session_start();
require_once 'config/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}
$id = intval($_GET['id']);
// Ambil file_path
$sql_get = "SELECT file_path FROM documents WHERE id=$id";
$res_get = mysqli_query($conn, $sql_get);
$row = mysqli_fetch_assoc($res_get);
$file_path = $row ? $row['file_path'] : '';
// Soft delete: update deleted_at
$date = date('Y-m-d H:i:s');
$sql = "UPDATE documents SET deleted_at='$date' WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    // Hapus file fisik
    if ($file_path && file_exists($file_path)) {
        unlink($file_path);
    }
    header('Location: index.php');
    exit;
} else {
    echo 'Gagal menghapus dokumen.';
}
?>
