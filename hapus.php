<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit();
}

$galleryFolder = 'galeriData/';
$allImages = [];

if (is_dir($galleryFolder)) {
    $folders = array_filter(glob($galleryFolder . '*'), 'is_dir');
    foreach ($folders as $folder) {
        $folderName = basename($folder);
        $images = glob($folder . '/*.{jpg,jpeg,png,gif,webp,JPG}', GLOB_BRACE);
        foreach ($images as $img) {
            $allImages[] = [
                'path' => $img,
                'category' => $folderName,
                'name' => basename($img)
            ];
        }
    }
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_foto'])) {
    $foto = $_POST['hapus_foto'];
    if (strpos($foto, $galleryFolder) === 0 && file_exists($foto)) {
        if (unlink($foto)) {
            $message = "Foto berhasil dihapus.";
            $messageType = "success";
            // Refresh list
            $allImages = array_filter($allImages, function($item) use ($foto) {
                return $item['path'] !== $foto;
            });
        } else {
            $message = "Gagal menghapus foto.";
            $messageType = "error";
        }
    } else {
        $message = "Foto tidak valid.";
        $messageType = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Foto - SMK Al Manshurin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #3498db;
            --secondary: #2ecc71;
            --accent: #e74c3c;
            --dark: #2c3e50;
            --light: #ecf0f1;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        * {
            margin: 0; padding: 0; box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #1a2a3a 0%, #2c3e50 100%);
            color: white;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 40px auto;
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--shadow);
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
        }
        .header i { font-size: 2.8rem; color: var(--accent); margin-bottom: 12px; display: block; }
        .header h1 { font-size: 2rem; margin-bottom: 8px; color: white; }
        .message {
            padding: 15px; border-radius: 12px; margin: 20px 0; text-align: center; font-weight: 600;
        }
        .message.success { background: rgba(46,204,113,0.2); color: #2ecc71; }
        .message.error { background: rgba(231,76,60,0.2); color: #e74c3c; }
        .photos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .photo-item {
            background: rgba(0,0,0,0.2);
            border-radius: 12px;
            overflow: hidden;
            position: relative;
        }
        .photo-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            display: block;
        }
        .photo-info {
            padding: 12px;
        }
        .photo-info .category {
            font-size: 0.85rem;
            color: var(--secondary);
            margin-bottom: 5px;
        }
        .photo-info .name {
            font-size: 0.95rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .delete-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--accent);
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }
        .delete-btn:hover {
            background: #c0392b;
            transform: scale(1.1);
        }
        .back-link {
            display: inline-block;
            color: var(--secondary);
            text-decoration: none;
            margin-top: 25px;
            font-weight: 600;
        }
        .back-link:hover { text-decoration: underline; }
        .empty {
            text-align: center;
            padding: 40px;
            color: rgba(255,255,255,0.6);
            grid-column: 1 / -1;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <i class="fas fa-trash-alt"></i>
            <h1>Hapus Foto Dokumentasi</h1>
            <p>Pilih foto yang ingin dihapus secara permanen</p>
        </div>

        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="photos-grid">
            <?php if (empty($allImages)): ?>
                <div class="empty">
                    <i class="fas fa-images" style="font-size: 3rem; margin-bottom: 15px;"></i>
                    <p>Tidak ada foto untuk dihapus.</p>
                </div>
            <?php else: ?>
                <?php foreach ($allImages as $img): ?>
                    <div class="photo-item">
                        <img src="<?php echo $img['path']; ?>" alt="<?php echo $img['name']; ?>">
                        <form method="POST" style="display:inline;" 
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?')">
                            <input type="hidden" name="hapus_foto" value="<?php echo $img['path']; ?>">
                            <button type="submit" class="delete-btn" title="Hapus foto">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                        <div class="photo-info">
                            <div class="category"><?php echo ucwords(str_replace('_', ' ', $img['category'])); ?></div>
                            <div class="name"><?php echo $img['name']; ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <a href="index.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Halaman Utama
        </a>
    </div>
</body>
</html>