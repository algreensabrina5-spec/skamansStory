<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit();
}

$galleryFolder = 'galeriData/';
$message = '';
$messageType = '';

// ======================
// PROSES UPLOAD FOTO
// ======================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'upload') {
    $category = $_POST['category'] ?? '';
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $maxFileSize = 10 * 1024 * 1024; // 10 MB

    if (!$category || !is_dir($galleryFolder . $category)) {
        $message = 'Kategori tidak valid.';
        $messageType = 'error';
    } else {
        $uploaded = 0;
        $errors = [];

        foreach ($_FILES['images']['tmp_name'] as $index => $tmpName) {
            if ($tmpName) {
                $fileName = $_FILES['images']['name'][$index];
                $fileTmp = $_FILES['images']['tmp_name'][$index];
                $fileSize = $_FILES['images']['size'][$index];
                $fileError = $_FILES['images']['error'][$index];
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                if ($fileError !== UPLOAD_ERR_OK) {
                    $errors[] = "Error pada file: $fileName";
                    continue;
                }

                if (!in_array($fileExt, $allowedTypes)) {
                    $errors[] = "Format tidak didukung: $fileName";
                    continue;
                }

                if ($fileSize > $maxFileSize) {
                    $errors[] = "File terlalu besar: $fileName (maks 10 MB)";
                    continue;
                }

                $newFileName = uniqid('smk_', true) . '.' . $fileExt;
                $destination = $galleryFolder . $category . '/' . $newFileName;

                if (move_uploaded_file($fileTmp, $destination)) {
                    $uploaded++;
                } else {
                    $errors[] = "Gagal mengunggah: $fileName";
                }
            }
        }

        if ($uploaded > 0) {
            $message = "Berhasil mengunggah $uploaded foto ke kategori '$category'.";
            $messageType = 'success';
        }
        if (!empty($errors)) {
            $message .= ($message ? ' Namun ada error: ' : 'Error: ') . implode(', ', $errors);
            $messageType = 'error';
        }
    }
}

// ======================
// PROSES MANAJEMEN KATEGORI
// ======================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && in_array($_POST['aksi'], ['tambah_kategori', 'ubah_kategori', 'hapus_kategori'])) {
    // Fungsi sanitasi
    function sanitizeFolderName($name) {
        $name = preg_replace('/[^a-zA-Z0-9\s]/', '', $name);
        $name = trim($name);
        $name = strtolower(str_replace(' ', '_', $name));
        return $name ?: 'kategori_baru';
    }

    try {
        if ($_POST['aksi'] === 'tambah_kategori') {
            $nama = $_POST['nama_kategori'] ?? '';
            if (empty($nama)) throw new Exception('Nama kategori tidak boleh kosong.');
            $folderName = sanitizeFolderName($nama);
            $path = $galleryFolder . $folderName;
            if (!is_dir($galleryFolder)) mkdir($galleryFolder, 0755, true);
            if (is_dir($path)) throw new Exception('Kategori sudah ada.');
            if (mkdir($path, 0755)) {
                $message = 'Kategori "' . htmlspecialchars($nama) . '" berhasil ditambahkan.';
                $messageType = 'success';
            } else {
                throw new Exception('Gagal membuat folder. Periksa izin folder.');
            }
        }

        elseif ($_POST['aksi'] === 'ubah_kategori') {
            $lama = $_POST['kategori_lama'] ?? '';
            $baru = $_POST['nama_baru'] ?? '';
            if (empty($lama) || empty($baru)) throw new Exception('Nama tidak valid.');
            $folderLama = $galleryFolder . $lama;
            $folderBaru = $galleryFolder . sanitizeFolderName($baru);
            if (!is_dir($folderLama)) throw new Exception('Kategori lama tidak ditemukan.');
            if (is_dir($folderBaru) && $folderLama !== $folderBaru) throw new Exception('Nama baru sudah digunakan.');
            if (rename($folderLama, $folderBaru)) {
                $message = 'Kategori berhasil diubah menjadi "' . htmlspecialchars($baru) . '".';
                $messageType = 'success';
            } else {
                throw new Exception('Gagal mengubah nama folder.');
            }
        }

        elseif ($_POST['aksi'] === 'hapus_kategori') {
            $hapus = $_POST['kategori_hapus'] ?? '';
            if (empty($hapus)) throw new Exception('Kategori tidak valid.');
            $folderHapus = $galleryFolder . $hapus;
            if (!is_dir($folderHapus)) throw new Exception('Kategori tidak ditemukan.');

            // Hapus semua file
            $files = glob($folderHapus . '/*');
            foreach ($files as $file) {
                if (is_file($file)) unlink($file);
            }

            if (rmdir($folderHapus)) {
                $message = 'Kategori "' . htmlspecialchars(ucwords(str_replace('_', ' ', $hapus))) . '" berhasil dihapus.';
                $messageType = 'success';
            } else {
                throw new Exception('Gagal menghapus folder.');
            }
        }
    } catch (Exception $e) {
        $message = $e->getMessage();
        $messageType = 'error';
    }
}

// Ambil daftar kategori
$categories = [];
if (is_dir($galleryFolder)) {
    $folders = array_filter(glob($galleryFolder . '*'), 'is_dir');
    foreach ($folders as $folder) {
        $catName = basename($folder);
        $categories[] = [
            'id' => $catName,
            'name' => ucwords(str_replace('_', ' ', $catName)),
            'count' => count(glob($folder . '/*.{jpg,jpeg,png,gif,webp,JPG}', GLOB_BRACE))
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload & Kelola Kategori - SMK Al Manshurin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #3498db;
            --secondary: #2ecc71;
            --accent: #e74c3c;
            --dark: #2c3e50;
            --light: #ecf0f1;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #1a2a3a 0%, #2c3e50 100%);
            color: white;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header i {
            font-size: 2.8rem;
            color: var(--secondary);
            margin-bottom: 12px;
            display: block;
        }

        .header h1 {
            font-size: 2rem;
            margin-bottom: 8px;
            background: linear-gradient(to right, var(--secondary), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Tab Navigation */
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            border-bottom: 2px solid rgba(255,255,255,0.1);
            padding-bottom: 10px;
        }

        .tab-btn {
            padding: 10px 20px;
            background: rgba(255,255,255,0.1);
            border: none;
            color: rgba(255,255,255,0.7);
            border-radius: 10px 10px 0 0;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
        }

        .tab-btn.active {
            background: var(--primary);
            color: white;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Upload Section */
        .upload-area {
            border: 2px dashed rgba(255, 255, 255, 0.3);
            border-radius: 16px;
            padding: 40px 20px;
            text-align: center;
            margin: 20px 0;
            transition: var(--transition);
            cursor: pointer;
            background: rgba(0, 0, 0, 0.1);
        }

        .upload-area:hover, .upload-area.dragover {
            border-color: var(--primary);
            background: rgba(52, 152, 219, 0.1);
        }

        .upload-area i {
            font-size: 3.5rem;
            color: var(--primary);
            margin-bottom: 15px;
            display: block;
        }

        #fileInput { display: none; }

        .preview-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 12px;
            margin-top: 20px;
            max-height: 200px;
            overflow-y: auto;
            padding: 10px;
            border-radius: 12px;
            background: rgba(0, 0, 0, 0.15);
        }

        .preview-item {
            position: relative;
            height: 120px;
            border-radius: 10px;
            overflow: hidden;
        }

        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Kategori Section */
        .category-list {
            margin-top: 20px;
        }

        .category-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .category-info h3 {
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        .category-info p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }

        .category-actions {
            display: flex;
            gap: 8px;
        }

        /* Shared Styles */
        .form-group {
            margin: 20px 0;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: white;
        }

        input, select {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(0, 0, 0, 0.2);
            color: white;
            font-size: 1rem;
            outline: none;
        }

        input:focus, select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.3);
        }

        .btn {
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            transition: var(--transition);
        }

        .btn-primary { background: var(--primary); color: white; }
        .btn-success { background: var(--secondary); color: #2c3e50; }
        .btn-danger { background: var(--accent); color: white; }

        .btn:hover { transform: translateY(-3px); }
        .btn-primary:hover { background: #2980b9; }
        .btn-success:hover { background: #27ae60; }
        .btn-danger:hover { background: #c0392b; }

        .message {
            padding: 15px;
            border-radius: 12px;
            margin: 20px 0;
            text-align: center;
            font-weight: 600;
        }

        .message.success {
            background: rgba(46, 204, 113, 0.2);
            color: #2ecc71;
            border: 1px solid rgba(46, 204, 113, 0.4);
        }

        .message.error {
            background: rgba(231, 76, 60, 0.2);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.4);
        }

        .back-link {
            display: inline-block;
            color: var(--secondary);
            text-decoration: none;
            margin-top: 20px;
            font-weight: 600;
        }

        .back-link:hover {
            color: #27ae60;
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .container { padding: 20px; }
            .tabs { flex-wrap: wrap; }
            .category-actions { flex-direction: column; }
            .btn { width: 100%; margin-bottom: 5px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <i class="fas fa-cloud-upload-alt"></i>
            <h1>Upload & Kelola Kategori</h1>
        </div>

        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- Tab Navigation -->
        <div class="tabs">
            <button class="tab-btn active" data-tab="upload">Upload Foto</button>
            <button class="tab-btn" data-tab="kategori">Kelola Kategori</button>
        </div>

        <!-- Tab 1: Upload Foto -->
        <div id="upload" class="tab-content active">
            <form id="uploadForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="aksi" value="upload">
                <div class="form-group">
                    <label for="category"><i class="fas fa-folder"></i> Pilih Kategori</label>
                    <select name="category" id="category" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="upload-area" id="dropArea">
                    <i class="fas fa-images"></i>
                    <h3>Drag & Drop Foto di Sini</h3>
                    <p>atau klik untuk memilih file (JPG, PNG, GIF, WebP)</p>
                    <input type="file" id="fileInput" name="images[]" multiple accept="image/*">
                </div>

                <div class="preview-container" id="previewContainer"></div>

                <button type="submit" class="btn btn-primary" id="uploadBtn">
                    <i class="fas fa-paper-plane"></i> Upload Foto
                </button>
            </form>
        </div>

        <!-- Tab 2: Kelola Kategori -->
        <div id="kategori" class="tab-content">
            <form method="POST">
                <input type="hidden" name="aksi" value="tambah_kategori">
                <div class="form-group">
                    <label for="nama_kategori">Nama Kategori Baru</label>
                    <input type="text" id="nama_kategori" name="nama_kategori" 
                           placeholder="Contoh: Ekstrakurikuler, Lomba, dll" required>
                </div>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-plus"></i> Tambah Kategori
                </button>
            </form>

            <div class="category-list">
                <h2 style="margin: 25px 0 15px; color: var(--secondary); font-size: 1.4rem;">Daftar Kategori</h2>
                <?php if (empty($categories)): ?>
                    <p style="text-align: center; color: rgba(255,255,255,0.6);">Belum ada kategori.</p>
                <?php else: ?>
                    <?php foreach ($categories as $cat): ?>
                        <div class="category-item">
                            <div class="category-info">
                                <h3><?php echo $cat['name']; ?></h3>
                                <p><?php echo $cat['count']; ?> foto</p>
                            </div>
                            <div class="category-actions">
                                <!-- Form Ubah -->
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="aksi" value="ubah_kategori">
                                    <input type="hidden" name="kategori_lama" value="<?php echo $cat['id']; ?>">
                                    <input type="text" name="nama_baru" 
                                           value="<?php echo $cat['name']; ?>" 
                                           style="width:110px; padding:8px; font-size:0.85rem;">
                                    <button type="submit" class="btn btn-primary" style="padding:7px 10px; font-size:0.85rem;">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </form>

                                <!-- Tombol Hapus -->
                                <form method="POST" 
                                      onsubmit="return confirmHapus('<?php echo $cat['name']; ?>');" 
                                      style="display:inline;">
                                    <input type="hidden" name="aksi" value="hapus_kategori">
                                    <input type="hidden" name="kategori_hapus" value="<?php echo $cat['id']; ?>">
                                    <button type="submit" class="btn btn-danger" style="padding:7px 10px; font-size:0.85rem;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <a href="index.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Halaman Utama
        </a>
    </div>

    <script>
        // Tab Switching
        document.querySelectorAll('.tab-btn').forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                
                // Add active class
                button.classList.add('active');
                const tabId = button.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });

        // Upload Preview
        const dropArea = document.getElementById('dropArea');
        const fileInput = document.getElementById('fileInput');
        const previewContainer = document.getElementById('previewContainer');

        dropArea.addEventListener('click', () => fileInput.click());

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, e => {
                e.preventDefault();
                e.stopPropagation();
            });
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.add('dragover'));
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.remove('dragover'));
        });

        dropArea.addEventListener('drop', e => {
            const files = e.dataTransfer.files;
            handleFiles(files);
        });

        fileInput.addEventListener('change', () => {
            handleFiles(fileInput.files);
        });

        function handleFiles(files) {
            previewContainer.innerHTML = '';
            [...files].filter(file => file.type.startsWith('image/'))
                .forEach(file => {
                    const reader = new FileReader();
                    reader.onload = e => {
                        const div = document.createElement('div');
                        div.className = 'preview-item';
                        div.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                        previewContainer.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                });
        }

        // Confirm Delete
        function confirmHapus(nama) {
            return confirm(`Apakah Anda yakin ingin menghapus kategori "${nama}"?\n\nSemua foto di dalam kategori ini akan TERHAPUS PERMANEN!`);
        }

        // Form Validation
        document.querySelector('form[action$="upload"]').addEventListener('submit', e => {
            const category = document.getElementById('category').value;
            const files = fileInput.files;
            if (!category) {
                e.preventDefault();
                alert('Silakan pilih kategori.');
                return;
            }
            if (files.length === 0) {
                e.preventDefault();
                alert('Silakan pilih minimal satu foto.');
                return;
            }
        });
    </script>
</body>
</html>