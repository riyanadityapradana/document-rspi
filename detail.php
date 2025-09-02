<?php
session_start();
require_once 'config/db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}
$id = intval($_GET['id']);
$sql = "SELECT d.*, u.username FROM documents d LEFT JOIN users u ON d.uploaded_by = u.id WHERE d.id=$id";
$result = mysqli_query($conn, $sql);
if (!$row = mysqli_fetch_assoc($result)) {
    echo 'Dokumen tidak ditemukan.';
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Dokumen</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { background: #232a31; margin: 0; font-family: 'Segoe UI', Arial, sans-serif; }
        .detail-card {
            max-width: 700px;
            margin: 40px auto;
            background: #2c3440;
            border-radius: 18px;
            box-shadow: 0 2px 16px rgba(33,150,243,0.10);
            padding: 36px 32px 32px 32px;
            color: #fff;
        }
        .detail-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 18px;
            letter-spacing: 1px;
        }
        .detail-meta {
            margin-bottom: 18px;
        }
        .detail-meta strong {
            width: 140px;
            display: inline-block;
            color: #2196f3;
        }
        .detail-actions {
            margin-bottom: 18px;
        }
        .detail-actions a {
            background: #2196f3;
            color: #fff;
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            margin-right: 10px;
            transition: background 0.2s;
        }
        .detail-actions a:hover {
            background: #1976d2;
        }
        .preview-title {
            margin-top: 24px;
            margin-bottom: 10px;
            font-weight: 600;
            color: #2196f3;
        }
        .preview-box {
            background: #232a31;
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 2px 8px rgba(33,150,243,0.10);
        }
    </style>
</head>
<body>
    <div class="detail-card">
        <div class="detail-title">Detail Dokumen</div>
        <div class="detail-meta">
            <div><strong>Judul:</strong> <?php echo htmlspecialchars($row['title']); ?></div>
            <div><strong>Deskripsi:</strong> <?php echo nl2br(htmlspecialchars($row['description'])); ?></div>
            <div><strong>Kategori:</strong> <?php echo htmlspecialchars($row['category']); ?></div>
            <div><strong>Tanggal Upload:</strong> <?php echo htmlspecialchars($row['created_at']); ?></div>
            <div><strong>Uploader:</strong> <?php echo htmlspecialchars($row['username']); ?></div>
        </div>
        <div class="detail-actions">
            <a href="<?php echo $row['file_path']; ?>" download>Download File</a>
            <a href="index.php">Kembali</a>
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Hapus dokumen?')">Hapus</a>
            <?php endif; ?>
        </div>
        <?php 
        $ext = strtolower(pathinfo($row['file_path'], PATHINFO_EXTENSION));
        if (in_array($ext, ['pdf','jpg','png'])) {
            echo '<div class="preview-title">Preview:</div>';
            echo '<div class="preview-box">';
            if ($ext == 'pdf') {
                echo '<iframe src="'.$row['file_path'].'" width="100%" height="500" style="border:none;border-radius:8px;background:#fff;"></iframe>';
            } else {
                echo '<img src="'.$row['file_path'].'" style="max-width:100%;height:auto;border-radius:8px;background:#fff;">';
            }
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>
