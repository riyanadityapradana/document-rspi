<?php
session_start();
require_once 'config/db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Modal tambah folder
$folder_error = '';
if (isset($_POST['add_folder'])) {
    $folder_name = mysqli_real_escape_string($conn, $_POST['folder_name']);
    if (empty($folder_name)) {
        $folder_error = 'Nama folder wajib diisi!';
    } else {
        $date = date('Y-m-d H:i:s');
        $user = $_SESSION['user_id'];
        $sql = "INSERT INTO folders (name, created_at, created_by) VALUES ('$folder_name', '$date', '$user')";
        if (mysqli_query($conn, $sql)) {
            // Buat folder fisik di uploads
            $folder_path = 'uploads/' . $folder_name;
            if (!is_dir($folder_path)) {
                mkdir($folder_path, 0777, true);
            }
            header('Location: index.php');
            exit;
        } else {
            $folder_error = 'Gagal membuat folder!';
        }
    }
}

// Query folder
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$sql = "SELECT f.*, u.username FROM folders f LEFT JOIN users u ON f.created_by = u.id WHERE f.deleted_at IS NULL";
if ($search) {
    $sql .= " AND f.name LIKE '%$search%'";
}
$sql .= " ORDER BY f.created_at DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Dokumen</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            background: #232a31;
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 32px 0 32px;
        }
        .searchbar {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .searchbar {
            background: #262e36;
            border-radius: 12px;
            padding: 10px 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.10);
            width: 100%;
            max-width: 600px;
        }
        .searchbar input[type="text"] {
            width: 80%;
            max-width: 100%;
            padding: 12px 18px;
            border-radius: 8px;
            border: none;
            background: #f3f6fa;
            color: #232a31;
            font-size: 16px;
            margin-right: 10px;
            box-sizing: border-box;
        }
        .searchbar input[type="text"]::placeholder {
            color: #888;
        }
        .searchbar button {
            padding: 12px 28px;
            border-radius: 8px;
            border: none;
            background: #2196f3;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 2px 8px rgba(33,150,243,0.10);
        }
        .topbar .actions {
            display: flex;
            gap: 12px;
        }
        .topbar .actions a {
            background: #313841;
            color: #fff;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.2s;
        }
        .topbar .actions a:hover {
            background: #2196f3;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            padding: 32px;
        }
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
        .card .icon {
            margin-bottom: 12px;
        }
        .card .icon svg {
            width: 48px;
            height: 48px;
        }
        .card .title {
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 90%;
        }
        .card .meta {
            font-size: 13px;
            color: #b0b8c1;
            margin-bottom: 8px;
        }
        .card .actions {
            margin-top: 10px;
        }
        .card .actions a {
            color: #2196f3;
            text-decoration: none;
            margin-right: 12px;
            font-size: 14px;
        }
        .card .actions a:hover {
            text-decoration: underline;
        }
        @media (max-width: 700px) {
            .grid {
                grid-template-columns: 1fr;
                padding: 16px;
            }
            .topbar {
                flex-direction: column;
                gap: 12px;
                padding: 18px 12px 0 12px;
            }
        }
    </style>
</head>
<body>
    <div class="topbar">
        <form class="searchbar" method="get">
            <input type="text" name="search" placeholder="Search folder..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
        <div class="actions">
            <button onclick="document.getElementById('modal-folder').style.display='block'" style="background:#2196f3;color:#fff;border:none;padding:10px 18px;border-radius:8px;cursor:pointer;">+ Add Folder</button>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    <div class="grid">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="card folder-card" ondblclick="window.location='folder.php?id=<?php echo $row['id']; ?>'" style="cursor:pointer;">
            <div class="icon">
                <!-- Folder SVG -->
                <svg viewBox="0 0 64 64" fill="none">
                    <rect x="8" y="20" width="48" height="32" rx="6" fill="#2196f3" stroke="#222" stroke-width="4"/>
                    <rect x="16" y="12" width="20" height="16" rx="4" fill="#313841" stroke="#222" stroke-width="4"/>
                </svg>
            </div>
            <div class="title" title="<?php echo htmlspecialchars($row['name']); ?>">
                <?php echo htmlspecialchars($row['name']); ?>
            </div>
            <div class="meta">
                Dibuat oleh: <?php echo htmlspecialchars($row['username']); ?> <br>
                <?php echo htmlspecialchars($row['created_at']); ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <!-- Modal tambah folder -->
    <div id="modal-folder" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.5);z-index:99;">
        <div style="background:#232a31;padding:32px 24px;border-radius:16px;max-width:350px;margin:80px auto;box-shadow:0 2px 12px #000;position:relative;">
            <h3 style="color:#fff;margin-top:0;">Tambah Folder</h3>
            <?php if ($folder_error) echo '<div class="error">'.$folder_error.'</div>'; ?>
            <form method="post" style="margin-bottom:0;display:flex;flex-direction:column;gap:14px;">
                <input type="text" name="folder_name" placeholder="Nama folder" style="width:100%;padding:12px 14px;border-radius:8px;border:none;background:#313841;color:#fff;font-size:15px;box-sizing:border-box;">
                <button type="submit" name="add_folder" style="width:100%;padding:12px 0;background:#2196f3;color:#fff;border:none;border-radius:8px;font-weight:600;font-size:16px;">Buat Folder</button>
            </form>
            <button onclick="document.getElementById('modal-folder').style.display='none'" style="position:absolute;top:12px;right:12px;background:none;border:none;color:#fff;font-size:22px;cursor:pointer;">&times;</button>
        </div>
    </div>
</body>
</html>
