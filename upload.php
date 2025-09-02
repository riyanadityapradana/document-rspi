<?php
session_start();
require_once 'config/db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$error = '';
$success = '';
if (isset($_POST['upload'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $date = date('Y-m-d H:i:s');
    $uploader = $_SESSION['user_id'];
    $allowed = ['pdf','docx','xlsx','jpg','png'];
    $maxsize = 10*1024*1024; // 10 MB
    if ($_FILES['file']['error'] == 0) {
        $filename = $_FILES['file']['name'];
        $filesize = $_FILES['file']['size'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $error = 'Format file tidak didukung!';
        } elseif ($filesize > $maxsize) {
            $error = 'Ukuran file maksimal 10 MB!';
        } else {
            $newname = uniqid().'.'.$ext;
            $target = 'uploads/'.$newname;
            if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
                $sql = "INSERT INTO documents (title, description, category, file_path, uploaded_by, created_at) VALUES ('$title', '$desc', '$category', '$target', '$uploader', '$date')";
                if (mysqli_query($conn, $sql)) {
                    $success = 'Dokumen berhasil diupload!';
                } else {
                    $error = 'Gagal simpan ke database!';
                }
            } else {
                $error = 'Gagal upload file!';
            }
        }
    } else {
        $error = 'File belum dipilih!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Dokumen</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h2>Upload Dokumen</h2>
        <?php if ($error) echo '<p class="error">'.$error.'</p>'; ?>
        <?php if ($success) echo '<p style="color:green;">'.$success.'</p>'; ?>
        <form method="post" enctype="multipart/form-data">
            <label>Judul</label>
            <input type="text" name="title" required>
            <label>Deskripsi</label>
            <textarea name="description" required></textarea>
            <label>Kategori</label>
            <input type="text" name="category" required>
            <label>File (PDF, DOCX, XLSX, JPG, PNG, max 10MB)</label>
            <input type="file" name="file" required>
            <button type="submit" name="upload">Upload</button>
            <a href="index.php">Kembali</a>
        </form>
    </div>
</body>
</html>
