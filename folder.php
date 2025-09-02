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
$folder_id = intval($_GET['id']);
// Ambil info folder
$sql_folder = "SELECT * FROM folders WHERE id=$folder_id AND deleted_at IS NULL";
$res_folder = mysqli_query($conn, $sql_folder);
if (!$folder = mysqli_fetch_assoc($res_folder)) {
    echo 'Folder tidak ditemukan.';
    exit;
}
// Ambil dokumen di folder
$sql_docs = "SELECT d.*, u.username FROM documents d LEFT JOIN users u ON d.uploaded_by = u.id WHERE d.folder_id=$folder_id AND d.deleted_at IS NULL ORDER BY d.created_at DESC";
$res_docs = mysqli_query($conn, $sql_docs);
$error = '';
$success = '';
// Modal upload dokumen
if (isset($_POST['upload'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $date = date('Y-m-d H:i:s');
    $uploader = $_SESSION['user_id'];
    $allowed = ['pdf','docx','xlsx','jpg','png'];
    $maxsize = 10*1024*1024;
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
            $target = 'uploads/'. $folder['name'] . '/' . $newname;
            if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
                $sql = "INSERT INTO documents (folder_id, title, description, category, file_path, uploaded_by, created_at) VALUES ('$folder_id', '$title', '$desc', '$category', '$target', '$uploader', '$date')";
                if (mysqli_query($conn, $sql)) {
                    $success = 'Dokumen berhasil diupload!';
                    header('Location: folder.php?id='.$folder_id);
                    exit;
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
    <title>Folder: <?php echo htmlspecialchars($folder['name']); ?></title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { background: #232a31; margin: 0; font-family: 'Segoe UI', Arial, sans-serif; }
        .topbar { display: flex; align-items: center; justify-content: space-between; padding: 18px 32px 0 32px; }
        .topbar .actions { display: flex; gap: 12px; }
        .topbar .actions a, .topbar .actions button { background: #313841; color: #fff; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 500; border: none; cursor: pointer; }
        .topbar .actions a:hover, .topbar .actions button:hover { background: #2196f3; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px; padding: 32px; }
        .card {
            background: #2c3440;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(33,150,243,0.10);
            padding: 24px 18px 18px 18px;
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            position: relative;
            transition: box-shadow 0.2s, background 0.2s;
        }
        .card:hover {
            background: #3a4250;
            box-shadow: 0 4px 18px rgba(33,150,243,0.18);
        }
        .card .icon { margin-bottom: 12px; }
        .card .icon svg { width: 48px; height: 48px; }
        .card .title { font-size: 17px; font-weight: 600; margin-bottom: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 90%; }
        .card .meta { font-size: 13px; color: #b0b8c1; margin-bottom: 8px; }
        .card .actions { margin-top: 10px; }
        .card .actions a { color: #2196f3; text-decoration: none; margin-right: 12px; font-size: 14px; }
        .card .actions a:hover { text-decoration: underline; }
        @media (max-width: 700px) { .grid { grid-template-columns: 1fr; padding: 16px; } .topbar { flex-direction: column; gap: 12px; padding: 18px 12px 0 12px; } }
    </style>
</head>
<body>
    <div class="topbar">
        <h2 style="color:#fff;">Folder: <?php echo htmlspecialchars($folder['name']); ?></h2>
        <div class="actions">
            <button onclick="document.getElementById('modal-upload').style.display='block'">+ Add Document</button>
            <a href="index.php">Back</a>
        </div>
    </div>
    <div class="grid">
        <?php while ($row = mysqli_fetch_assoc($res_docs)): ?>
        <div class="card">
                        <div class="icon">
                                <!-- File SVG mirip referensi: pojok lipat, garis horizontal -->
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                                    <rect x="8" y="8" width="32" height="40" rx="6" fill="#f3f6fa" stroke="#2196f3" stroke-width="3"/>
                                    <polyline points="8,8 32,8 32,20 40,20 40,48 8,48 8,8" fill="#fff" stroke="#2196f3" stroke-width="0"/>
                                    <polyline points="32,8 40,20 32,20" fill="#e3e7ed" stroke="#2196f3" stroke-width="0"/>
                                    <rect x="14" y="26" width="20" height="2.5" rx="1" fill="#b0b8c1" />
                                    <rect x="14" y="32" width="14" height="2.5" rx="1" fill="#b0b8c1" />
                                    <rect x="14" y="38" width="10" height="2.5" rx="1" fill="#b0b8c1" />
                                    <rect x="14" y="14" width="10" height="2.5" rx="1" fill="#b0b8c1" />
                                </svg>
                        </div>
            <div class="title" title="<?php echo htmlspecialchars($row['title']); ?>">
                <?php echo htmlspecialchars($row['title']); ?>
            </div>
            <div class="meta">
                <?php echo htmlspecialchars($row['category']); ?> &bull; <?php echo htmlspecialchars($row['username']); ?> <br>
                <?php echo htmlspecialchars($row['created_at']); ?>
            </div>
            <div class="actions">
                <a href="detail.php?id=<?php echo $row['id']; ?>">Detail</a>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Hapus dokumen?')">Delete</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <!-- Modal upload dokumen -->
    <div id="modal-upload" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.5);z-index:99;">
        <div style="background:#232a31;padding:32px 24px;border-radius:16px;max-width:350px;margin:80px auto;box-shadow:0 2px 12px #000;position:relative;">
            <h3 style="color:#fff;margin-top:0;">Upload Dokumen</h3>
            <?php if ($error) echo '<div class="error">'.$error.'</div>'; ?>
            <form method="post" enctype="multipart/form-data" style="margin-bottom:0;display:flex;flex-direction:column;gap:14px;">
                <input type="text" name="title" placeholder="Judul" style="width:100%;padding:12px 14px;border-radius:8px;border:none;background:#313841;color:#fff;font-size:15px;box-sizing:border-box;" required>
                <textarea name="description" placeholder="Deskripsi" style="width:100%;padding:12px 14px;border-radius:8px;border:none;background:#313841;color:#fff;font-size:15px;box-sizing:border-box;" required></textarea>
                <input type="text" name="category" placeholder="Kategori" style="width:100%;padding:12px 14px;border-radius:8px;border:none;background:#313841;color:#fff;font-size:15px;box-sizing:border-box;" required>
                <input type="file" name="file" style="width:100%;box-sizing:border-box;" required>
                <button type="submit" name="upload" style="width:100%;padding:12px 0;background:#2196f3;color:#fff;border:none;border-radius:8px;font-weight:600;font-size:16px;">Upload</button>
            </form>
            <button onclick="document.getElementById('modal-upload').style.display='none'" style="position:absolute;top:12px;right:12px;background:none;border:none;color:#fff;font-size:22px;cursor:pointer;">&times;</button>
        </div>
    </div>
</body>
</html>
