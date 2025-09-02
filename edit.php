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
$sql = "SELECT * FROM documents WHERE id=$id";
$result = mysqli_query($conn, $sql);
if (!$row = mysqli_fetch_assoc($result)) {
    echo 'Dokumen tidak ditemukan.';
    exit;
}
$error = '';
$success = '';
if (isset($_POST['update'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $date = date('Y-m-d H:i:s');
    $update_file = false;
    $file_path = $row['file_path'];
    $allowed = ['pdf','docx','xlsx','jpg','png'];
    $maxsize = 10*1024*1024;
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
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
                $file_path = $target;
                $update_file = true;
            } else {
                $error = 'Gagal upload file baru!';
            }
        }
    }
    if (!$error) {
        $sql = "UPDATE documents SET title='$title', description='$desc', category='$category', file_path='$file_path', updated_at='$date' WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            $success = 'Dokumen berhasil diupdate!';
            if ($update_file && file_exists($row['file_path'])) {
                unlink($row['file_path']); // Hapus file lama
            }
        } else {
            $error = 'Gagal update dokumen!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Dokumen</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Dokumen</h2>
        <?php if ($error) echo '<p class="error">'.$error.'</p>'; ?>
        <?php if ($success) echo '<p style="color:green;">'.$success.'</p>'; ?>
        <form method="post" enctype="multipart/form-data">
            <label>Judul</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>
            <label>Deskripsi</label>
            <textarea name="description" required><?php echo htmlspecialchars($row['description']); ?></textarea>
            <label>Kategori</label>
            <input type="text" name="category" value="<?php echo htmlspecialchars($row['category']); ?>" required>
            <label>Ganti File (opsional)</label>
            <input type="file" name="file">
            <button type="submit" name="update">Update</button>
            <a href="detail.php?id=<?php echo $row['id']; ?>">Kembali</a>
        </form>
    </div>
</body>
</html>
