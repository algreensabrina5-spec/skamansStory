<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi Murid - SMK Al Manshurin</title>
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
            overflow-x: hidden;
        }
        /* Splash Screen */
        .splash-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1a2a3a 0%, #2c3e50 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.8s ease, visibility 0.8s ease;
        }
        .splash-screen.hidden {
            opacity: 0;
            visibility: hidden;
        }
        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-icon {
            font-size: 6rem;
            color: var(--secondary);
            margin-bottom: 20px;
            animation: pulse 2s infinite, rotate 3s ease-in-out infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            25% { transform: rotate(5deg); }
            75% { transform: rotate(-5deg); }
            100% { transform: rotate(0deg); }
        }
        .school-name {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(to right, var(--secondary), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 20px rgba(46, 204, 113, 0.3);
        }
        .school-motto {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.7);
            max-width: 500px;
            text-align: center;
            margin-bottom: 40px;
        }
        .loading-bar {
            width: 300px;
            height: 6px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        .loading-progress {
            height: 100%;
            width: 0%;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            border-radius: 10px;
            transition: width 3s ease;
        }
        .loading-text {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.7);
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }
        .container.visible {
            opacity: 1;
            transform: translateY(0);
        }
        header {
            text-align: center;
            padding: 40px 20px;
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            margin-bottom: 40px;
            box-shadow: var(--shadow);
            height: 450px;
            display: flex;
            flex-direction: column;
            justify-content: end;
            align-items: center;
        }
        .header-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('1000034184.jpg') center/cover;
            z-index: -2;
            border-radius: 20px;
        }
        .header-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            border-radius: 20px;
        }
        .blur-container {
            position: relative;
            background: rgba(0, 0, 0, 0);
            backdrop-filter: blur(15px);
            border-radius: 15px;
            padding: 10px 40px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            max-width: 700px;
            width: auto;
            display: inline-block;
        }
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }
        .logo-icon-small {
            font-size: 3.5rem;
            margin-right: 20px;
            color: white;
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.5);
        }
        h1 {
            font-size: 3rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
            color: white;
        }
        .subtitle {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
            color: white;
            font-weight: 300;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.5);
            line-height: 1.5;
        }
        .categories-section {
            margin: 60px 0;
        }
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 40px;
            position: relative;
        }
        .section-title:after {
            content: '';
            display: block;
            width: 100px;
            height: 5px;
            background: var(--secondary);
            margin: 15px auto;
            border-radius: 5px;
        }
        .categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        .category {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            cursor: pointer;
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .category:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            background: rgba(255, 255, 255, 0.15);
        }
        .category-icon {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .category-info {
            padding: 25px;
            text-align: center;
        }
        .category-title {
            font-size: 1.6rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .category-count {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1rem;
        }
        .category-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--accent);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .all-media-section {
            margin: 80px 0 40px 0;
        }
        .all-media-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 40px;
            position: relative;
            color: var(--secondary);
            text-shadow: 0 0 10px rgba(46, 204, 113, 0.3);
        }
        .all-media-title:after {
            content: '';
            display: block;
            width: 150px;
            height: 5px;
            background: var(--secondary);
            margin: 15px auto;
            border-radius: 5px;
        }
        .all-media-count {
            text-align: center;
            font-size: 1.2rem;
            margin-bottom: 30px;
            color: rgba(255, 255, 255, 0.7);
        }
        .gallery {
            display: none;
            padding: 30px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: var(--shadow);
        }
        .gallery.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .all-media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .photo {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            aspect-ratio: 1 / 1;
            cursor: pointer;
        }
        .photo:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
        }
        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        /* Tombol Unduh */
        .download-btn {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(0, 0, 0, 0.6);
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            opacity: 0;
            transition: opacity 0.3s, transform 0.3s;
            z-index: 10;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }
        .photo:hover .download-btn {
            opacity: 1;
        }
        .download-btn:hover {
            background: var(--primary);
            transform: scale(1.1);
        }
        .empty-gallery {
            text-align: center;
            padding: 60px 20px;
            color: rgba(255, 255, 255, 0.6);
            grid-column: 1 / -1;
        }
        .empty-gallery-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            color: rgba(255, 255, 255, 0.3);
        }
        .empty-gallery-text {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }
        .empty-gallery-subtext {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.4);
        }
        .back-button {
            display: inline-flex;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px 30px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            font-size: 1.1rem;
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        .back-button:hover {
            background: #2980b9;
            transform: translateX(-5px);
            box-shadow: 0 8px 20px rgba(52, 152, 219, 0.6);
        }
        .back-button i {
            margin-right: 10px;
        }
        .gallery-title {
            font-size: 2.2rem;
            margin-bottom: 25px;
            text-align: center;
            color: var(--secondary);
            text-shadow: 0 0 10px rgba(46, 204, 113, 0.3);
        }
        /* Lightbox */
        .lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .lightbox.active {
            display: flex;
            animation: fadeIn 0.3s ease;
        }
        .lightbox-content {
            max-width: 90%;
            max-height: 90%;
            position: relative;
        }
        .lightbox-img {
            max-width: 100%;
            max-height: 90vh;
            border-radius: 10px;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.5);
        }
        .lightbox-close {
            position: absolute;
            top: -40px;
            right: 0;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            font-size: 1.5rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }
        .lightbox-close:hover {
            background: #c0392b;
            transform: scale(1.1);
        }
        /* Tombol Unduh di Lightbox */
        .lightbox-download {
            position: absolute;
            top: -40px;
            left: 0;
            background: var(--secondary);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 1.2rem;
            transition: var(--transition);
        }
        .lightbox-download:hover {
            background: #27ae60;
            transform: scale(1.1);
        }
        .lightbox-nav {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            transform: translateY(-50%);
            padding: 0 20px;
        }
        .lightbox-prev,
        .lightbox-next {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            font-size: 1.5rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            backdrop-filter: blur(10px);
        }
        .lightbox-prev:hover,
        .lightbox-next:hover {
            background: var(--primary);
            transform: scale(1.1);
        }
        /* Slide Controls */
        .slide-controls {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
        }
        .slide-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
        }
        .slide-btn:hover {
            background: #2980b9;
            transform: scale(1.05);
        }
        .slide-counter {
            color: white;
            font-weight: bold;
            font-size: 1.1rem;
        }
        footer {
            margin-top: 60px;
            padding: 30px;
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 15px;
            flex-wrap: wrap;
        }
        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: var(--transition);
            padding: 5px 10px;
            border-radius: 8px;
        }
        .footer-links a:hover {
            color: var(--secondary);
        }
        /* Tombol Upload & Hapus di Footer */
        .upload-btn {
            background: var(--secondary);
            color: #2c3e50;
            padding: 10px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
            margin-top: 10px;
            box-shadow: 0 4px 12px rgba(46, 204, 113, 0.3);
        }
        .upload-btn:hover {
            background: #27ae60;
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(46, 204, 113, 0.5);
        }
        .delete-btn {
            background: var(--accent);
            color: white;
            margin-left: 10px;
        }
        .delete-btn:hover {
            background: #c0392b;
        }
        /* Modal Login */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
        }
        .modal-content {
            background: linear-gradient(135deg, #2c3e50, #1a2a3a);
            margin: 10% auto;
            padding: 30px;
            width: 90%;
            max-width: 400px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            border: 1px solid rgba(255,255,255,0.1);
            position: relative;
        }
        .modal-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .modal-header i {
            font-size: 2.5rem;
            color: var(--secondary);
            margin-bottom: 10px;
        }
        .modal-header h3 {
            font-size: 1.5rem;
            color: white;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: rgba(255,255,255,0.8);
            font-weight: 500;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(0,0,0,0.3);
            color: white;
            font-size: 1rem;
            outline: none;
        }
        .form-group input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(52,152,219,0.3);
        }
        .modal-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .btn-modal {
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            font-size: 1rem;
            border: none;
        }
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        .btn-secondary {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .btn-primary:hover {
            background: #2980b9;
        }
        .btn-secondary:hover {
            background: rgba(255,255,255,0.2);
        }
        .floating-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        .floating-element {
            position: absolute;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            animation: float 20s infinite linear;
        }
        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(-1000px) rotate(720deg); }
        }
        @media (max-width: 992px) {
            .all-media-grid { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); }
        }
        @media (max-width: 768px) {
            .all-media-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 480px) {
            .all-media-grid { grid-template-columns: 1fr; padding: 0; }
            .footer-links { flex-direction: column; align-items: center; }
        }
    </style>
</head>
<body>
    <!-- Splash Screen -->
    <div class="splash-screen" id="splashScreen">
        <div class="logo-container">
            <i class="fas fa-graduation-cap logo-icon"></i>
            <h1 class="school-name">SMK AL MANSHURIN</h1>
            <p class="school-motto">Terwujudnya Peserta Didik yang Berkarakter Pancasila, Berprestasi, dan Profesional</p>
        </div>
        <div class="loading-bar">
            <div class="loading-progress" id="loadingProgress"></div>
        </div>
        <p class="loading-text">Memuat Dokumentasi...</p>
    </div>
    <!-- Lightbox -->
    <div class="lightbox" id="lightbox">
        <div class="lightbox-content">
            <img class="lightbox-img" id="lightboxImg" src="" alt="">
            <a id="lightboxDownload" class="lightbox-download" title="Unduh gambar">
                <i class="fas fa-download"></i>
            </a>
            <button class="lightbox-close" id="lightboxClose">
                <i class="fas fa-times"></i>
            </button>
            <div class="lightbox-nav">
                <button class="lightbox-prev" id="lightboxPrev">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="lightbox-next" id="lightboxNext">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
    <!-- Modal Login Upload -->
    <div id="uploadModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <i class="fas fa-lock"></i>
                <h3>Akses Upload Admin</h3>
                <p>Masukkan kredensial admin untuk melanjutkan</p>
            </div>
            <form id="loginForm">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal btn-secondary" id="cancelLogin">Batal</button>
                    <button type="submit" class="btn-modal btn-primary">Login</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal Login Hapus -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <i class="fas fa-lock"></i>
                <h3>Akses Hapus Foto</h3>
                <p>Masukkan kredensial admin untuk melanjutkan</p>
            </div>
            <form id="deleteLoginForm">
                <div class="form-group">
                    <label for="del_username">Username</label>
                    <input type="text" id="del_username" name="username" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label for="del_password">Password</label>
                    <input type="password" id="del_password" name="password" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal btn-secondary" id="cancelDelete">Batal</button>
                    <button type="submit" class="btn-modal btn-primary">Login</button>
                </div>
            </form>
        </div>
    </div>
    <div class="floating-elements" id="floatingElements"></div>
    <div class="container" id="mainApp">
        <header>
            <div class="header-bg"></div>
            <div class="header-overlay"></div>
            <div class="blur-container">
                <div class="logo">
                    <i class="fas fa-graduation-cap logo-icon-small"></i>
                    <div>
                        <h1>StorySkamans</h1>
                        <p class="subtitle">"Kenangan adalah akar sebuah komunitas. StorySkamans berperan sebagai Jembatan yang menghubungkan Anda kembali dengan nostalgia masa sekolah dan cerita tak terlupakan."</p>
                    </div>
                </div>
            </div>
        </header>
        <section class="categories-section">
            <h2 class="section-title">Kategori Dokumentasi</h2>
            <div class="categories" id="categoriesContainer">
                <?php
                $galleryFolder = 'galeriData/';
                $categoryInfo = [
                    'praktikum' => ['name' => 'Praktikum', 'icon' => 'fas fa-flask', 'color' => 'linear-gradient(135deg, #e74c3c, #c0392b)'],
                    'table_manner' => ['name' => 'Table Manner', 'icon' => 'fas fa-utensils', 'color' => 'linear-gradient(135deg, #2ecc71, #27ae60)'],
                    'kunjungan_industri' => ['name' => 'Kunjungan Industri', 'icon' => 'fas fa-industry', 'color' => 'linear-gradient(135deg, #3498db, #2980b9)'],
                    'upacara' => ['name' => 'Upacara', 'icon' => 'fas fa-flag', 'color' => 'linear-gradient(135deg, #9b59b6, #8e44ad)']
                ];
                $defaultCategoryInfo = ['icon' => 'fas fa-folder', 'color' => 'linear-gradient(135deg, #95a5a6, #7f8c8d)'];
                if (is_dir($galleryFolder)) {
                    $folders = array_filter(glob($galleryFolder . '*'), 'is_dir');
                    $index = 0;
                    foreach ($folders as $folder) {
                        $folderName = basename($folder);
                        $categoryName = ucwords(str_replace('_', ' ', $folderName));
                        $category = $categoryInfo[strtolower($folderName)] ?? [
                            'name' => $categoryName,
                            'icon' => $defaultCategoryInfo['icon'],
                            'color' => $defaultCategoryInfo['color']
                        ];
                        $images = glob($folder . '/*.{jpg,jpeg,png,gif,webp,JPG}', GLOB_BRACE);
                        $imageCount = count($images);
                        echo '<div class="category" data-category="' . $folderName . '">';
                        if ($index === 0) echo '<div class="category-badge">Terbaru</div>';
                        else if ($index === 2) echo '<div class="category-badge">Populer</div>';
                        echo '<div class="category-icon" style="background: ' . $category['color'] . '"><i class="' . $category['icon'] . '"></i></div>';
                        echo '<div class="category-info"><h3 class="category-title">' . $category['name'] . '</h3><p class="category-count">' . $imageCount . ' Foto</p></div>';
                        echo '</div>';
                        $index++;
                    }
                } else {
                    echo '<p style="text-align:center;grid-column:1/-1;">Folder galeriData tidak ditemukan.</p>';
                }
                ?>
            </div>
        </section>
        <!-- All Media Section -->
        <section class="all-media-section">
            <h2 class="all-media-title">All Media</h2>
            <?php
            $allImages = [];
            if (is_dir($galleryFolder)) {
                $folders = array_filter(glob($galleryFolder . '*'), 'is_dir');
                foreach ($folders as $folder) {
                    $folderName = basename($folder);
                    $images = glob($folder . '/*.{jpg,jpeg,png,gif,webp,JPG}', GLOB_BRACE);
                    foreach ($images as $img) {
                        $allImages[] = ['path' => $img, 'category' => $folderName, 'name' => basename($img)];
                    }
                }
            }
            ?>
            <div class="all-media-count">Total <?php echo count($allImages); ?> Foto dari Semua Kategori</div>
            <div class="all-media-slides" id="allMediaSlides">
                <?php
                $allImagesChunked = array_chunk($allImages, 10);
                foreach ($allImagesChunked as $slideIndex => $chunk): ?>
                    <div class="slide" data-slide="<?php echo $slideIndex; ?>" <?php if ($slideIndex !== 0) echo 'style="display:none;"'; ?>>
                        <div class="all-media-grid">
                            <?php foreach ($chunk as $imageIndex => $imgData): ?>
                                <div class="photo" data-category="all-media" data-slide="<?php echo $slideIndex; ?>" data-index="<?php echo $imageIndex; ?>" data-global-index="<?php echo $slideIndex * 10 + $imageIndex; ?>">
                                    <img src="<?php echo $imgData['path']; ?>" alt="<?php echo $imgData['category']; ?> - <?php echo $imgData['name']; ?>">
                                    <a href="<?php echo $imgData['path']; ?>" download="<?php echo $imgData['name']; ?>" class="download-btn" title="Unduh gambar">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if (count($allImagesChunked) > 1): ?>
                <div class="slide-controls">
                    <button class="slide-btn prev-btn" data-target="allMediaSlides">&laquo; Sebelumnya</button>
                    <span class="slide-counter" id="allSlideCounter">1 / <?php echo count($allImagesChunked); ?></span>
                    <button class="slide-btn next-btn" data-target="allMediaSlides">Berikutnya &raquo;</button>
                </div>
            <?php endif; ?>
        </section>
        <!-- Individual Galleries -->
        <div id="galleriesContainer">
            <?php
            if (is_dir($galleryFolder)) {
                $folders = array_filter(glob($galleryFolder . '*'), 'is_dir');
                foreach ($folders as $folder) {
                    $folderName = basename($folder);
                    $categoryName = ucwords(str_replace('_', ' ', $folderName));
                    $category = $categoryInfo[strtolower($folderName)] ?? [
                        'name' => $categoryName,
                        'icon' => $defaultCategoryInfo['icon'],
                        'color' => $defaultCategoryInfo['color']
                    ];
                    $images = glob($folder . '/*.{jpg,jpeg,png,gif,webp,JPG}', GLOB_BRACE);
                    $chunks = array_chunk($images, 10);
                    echo '<div id="' . $folderName . '" class="gallery">';
                    echo '<button class="back-button"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</button>';
                    echo '<h2 class="gallery-title">' . $category['name'] . '</h2>';
                    if (count($images) > 0) {
                        echo '<div class="category-slides" id="slides-' . $folderName . '">';
                        foreach ($chunks as $slideIndex => $chunk) {
                            echo '<div class="slide" data-slide="' . $slideIndex . '" ' . ($slideIndex !== 0 ? 'style="display:none;"' : '') . '>';
                            echo '<div class="all-media-grid">';
                            foreach ($chunk as $imageIndex => $img) {
                                $name = basename($img);
                                echo '<div class="photo" data-category="' . $folderName . '" data-slide="' . $slideIndex . '" data-index="' . $imageIndex . '" data-global-index="' . ($slideIndex * 10 + $imageIndex) . '">';
                                echo '<img src="' . $img . '" alt="' . $category['name'] . ' - ' . $name . '">';
                                echo '<a href="' . $img . '" download="' . $name . '" class="download-btn" title="Unduh gambar">';
                                echo '<i class="fas fa-download"></i>';
                                echo '</a>';
                                echo '</div>';
                            }
                            echo '</div></div>';
                        }
                        echo '</div>';
                        if (count($chunks) > 1) {
                            echo '<div class="slide-controls">';
                            echo '<button class="slide-btn prev-btn" data-target="slides-' . $folderName . '">&laquo; Sebelumnya</button>';
                            echo '<span class="slide-counter" id="counter-' . $folderName . '">1 / ' . count($chunks) . '</span>';
                            echo '<button class="slide-btn next-btn" data-target="slides-' . $folderName . '">Berikutnya &raquo;</button>';
                            echo '</div>';
                        }
                    } else {
                        echo '<div class="empty-gallery">';
                        echo '<i class="fas fa-images empty-gallery-icon"></i>';
                        echo '<h3 class="empty-gallery-text">Belum ada foto yang diunggah</h3>';
                        echo '<p class="empty-gallery-subtext">Silakan tambahkan foto ke folder ' . $categoryName . '</p>';
                        echo '</div>';
                    }
                    echo '</div>';
                }
            }
            ?>
        </div>
    </div>
    <footer>
        <p>© 2025 SMK Al Manshurin - Sistem Dokumentasi Kegiatan Siswa</p>
        <h3>Created by Algreen Sabrina Samsa Angeliq & Khanza Meizuyin Isyabila Putri</h3>
        <div class="footer-links">
            <a href="#">Tentang Sekolah</a>
            <a href="#">Kontak</a>
            <a href="#">Kebijakan Privasi</a>
            <a href="#" id="openUploadModal" class="upload-btn">
                <i class="fas fa-cloud-upload-alt"></i> Upload Foto
            </a>
            <a href="#" id="openDeleteModal" class="upload-btn delete-btn">
                <i class="fas fa-trash-alt"></i> Hapus Foto
            </a>
        </div>
    </footer>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const splashScreen = document.getElementById('splashScreen');
            const mainApp = document.getElementById('mainApp');
            const loadingProgress = document.getElementById('loadingProgress');
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightboxImg');
            const lightboxClose = document.getElementById('lightboxClose');
            const lightboxPrev = document.getElementById('lightboxPrev');
            const lightboxNext = document.getElementById('lightboxNext');
            const lightboxDownload = document.getElementById('lightboxDownload');
            let currentImages = [];
            let currentIndex = 0;
            // Loading simulation
            let progress = 0;
            const interval = setInterval(() => {
                progress += Math.random() * 15;
                if (progress >= 100) {
                    progress = 100;
                    clearInterval(interval);
                    setTimeout(() => {
                        splashScreen.classList.add('hidden');
                        mainApp.classList.add('visible');
                    }, 500);
                }
                loadingProgress.style.width = `${progress}%`;
            }, 200);
            // Floating elements
            const floatingContainer = document.getElementById('floatingElements');
            for (let i = 0; i < 15; i++) {
                const el = document.createElement('div');
                el.classList.add('floating-element');
                el.style.width = `${Math.random() * 100 + 20}px`;
                el.style.height = el.style.width;
                el.style.left = `${Math.random() * 100}%`;
                el.style.animationDuration = `${Math.random() * 30 + 20}s`;
                el.style.animationDelay = `${Math.random() * 10}s`;
                floatingContainer.appendChild(el);
            }
            // Category click
            document.querySelectorAll('.category').forEach(cat => {
                cat.addEventListener('click', () => {
                    const id = cat.dataset.category;
                    document.querySelectorAll('.gallery').forEach(g => g.classList.remove('active'));
                    const gallery = document.getElementById(id);
                    if (gallery) {
                        gallery.classList.add('active');
                        gallery.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            });
            // Back buttons
            document.querySelectorAll('.back-button').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.gallery').forEach(g => g.classList.remove('active'));
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            });
            // Slide navigation
            function showSlide(containerId, dir) {
                const container = document.getElementById(containerId);
                if (!container) return;
                const slides = Array.from(container.querySelectorAll('.slide'));
                let current = slides.findIndex(s => s.style.display !== 'none');
                let next = dir === 'next' ? (current + 1) % slides.length : (current - 1 + slides.length) % slides.length;
                slides.forEach(s => s.style.display = 'none');
                slides[next].style.display = 'block';
                const counterId = containerId.startsWith('slides-') ? 'counter-' + containerId.replace('slides-', '') : 'allSlideCounter';
                const counter = document.getElementById(counterId);
                if (counter) counter.textContent = (next + 1) + ' / ' + slides.length;
            }
            document.querySelectorAll('.slide-btn').forEach(btn => {
                btn.addEventListener('click', e => {
                    const target = btn.dataset.target;
                    const dir = btn.classList.contains('next-btn') ? 'next' : 'prev';
                    showSlide(target, dir);
                });
            });
            // Open lightbox
            function openLightbox(category, slideIndex, imageIndex) {
                let photos;
                if (category === 'all-media') {
                    photos = Array.from(document.querySelectorAll('#allMediaSlides .photo'));
                } else {
                    const gallery = document.getElementById(category);
                    if (!gallery) return;
                    photos = Array.from(gallery.querySelectorAll('.photo'));
                }
                currentImages = photos.map(p => p.querySelector('img').src);
                const globalIdx = parseInt(photos.find(p => 
                    p.dataset.slide == slideIndex && p.dataset.index == imageIndex
                )?.dataset.globalIndex || 0);
                currentIndex = globalIdx;
                lightboxImg.src = currentImages[currentIndex];
                // Set download link in lightbox
                if (lightboxDownload) {
                    lightboxDownload.href = currentImages[currentIndex];
                    const url = currentImages[currentIndex];
                    const filename = url.split('/').pop() || 'foto_smk_almanshurin.jpg';
                    lightboxDownload.download = filename;
                }
                lightbox.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
            // Handle clicks: prevent lightbox on download button
            document.addEventListener('click', e => {
                if (e.target.closest('.download-btn')) {
                    return;
                }
                if (e.target.closest('.photo')) {
                    const p = e.target.closest('.photo');
                    openLightbox(p.dataset.category, p.dataset.slide, p.dataset.index);
                }
            });
            // Lightbox controls
            lightboxClose.addEventListener('click', () => {
                lightbox.classList.remove('active');
                document.body.style.overflow = 'auto';
            });
            lightbox.addEventListener('click', e => {
                if (e.target === lightbox) {
                    lightbox.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            });
            lightboxPrev.addEventListener('click', () => {
                currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
                lightboxImg.src = currentImages[currentIndex];
                if (lightboxDownload) {
                    lightboxDownload.href = currentImages[currentIndex];
                    const filename = currentImages[currentIndex].split('/').pop() || 'foto.jpg';
                    lightboxDownload.download = filename;
                }
            });
            lightboxNext.addEventListener('click', () => {
                currentIndex = (currentIndex + 1) % currentImages.length;
                lightboxImg.src = currentImages[currentIndex];
                if (lightboxDownload) {
                    lightboxDownload.href = currentImages[currentIndex];
                    const filename = currentImages[currentIndex].split('/').pop() || 'foto.jpg';
                    lightboxDownload.download = filename;
                }
            });
            // Keyboard support
            document.addEventListener('keydown', e => {
                if (!lightbox.classList.contains('active')) return;
                if (e.key === 'Escape') {
                    lightbox.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
                if (e.key === 'ArrowLeft') lightboxPrev.click();
                if (e.key === 'ArrowRight') lightboxNext.click();
            });
            // === Modal Upload ===
            const uploadModal = document.getElementById('uploadModal');
            const openUploadBtn = document.getElementById('openUploadModal');
            const cancelLogin = document.getElementById('cancelLogin');
            openUploadBtn.addEventListener('click', (e) => {
                e.preventDefault();
                uploadModal.style.display = 'flex';
            });
            cancelLogin.addEventListener('click', () => {
                uploadModal.style.display = 'none';
            });
            uploadModal.addEventListener('click', (e) => {
                if (e.target === uploadModal) {
                    uploadModal.style.display = 'none';
                }
            });
            document.getElementById('loginForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                const username = document.getElementById('username').value;
                const password = document.getElementById('password').value;
                const response = await fetch('auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ username, password })
                });
                const result = await response.json();
                if (result.success) {
                    uploadModal.style.display = 'none';
                    window.location.href = 'upload.php';
                } else {
                    alert('Username atau password salah!');
                    document.getElementById('password').value = '';
                }
            });
            // === Modal Hapus ===
            const deleteModal = document.getElementById('deleteModal');
            const openDeleteBtn = document.getElementById('openDeleteModal');
            const cancelDelete = document.getElementById('cancelDelete');
            openDeleteBtn.addEventListener('click', (e) => {
                e.preventDefault();
                deleteModal.style.display = 'flex';
            });
            cancelDelete.addEventListener('click', () => {
                deleteModal.style.display = 'none';
            });
            deleteModal.addEventListener('click', (e) => {
                if (e.target === deleteModal) {
                    deleteModal.style.display = 'none';
                }
            });
            document.getElementById('deleteLoginForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                const username = document.getElementById('del_username').value;
                const password = document.getElementById('del_password').value;
                const response = await fetch('auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ username, password })
                });
                const result = await response.json();
                if (result.success) {
                    deleteModal.style.display = 'none';
                    window.location.href = 'hapus.php';
                } else {
                    alert('Username atau password salah!');
                    document.getElementById('del_password').value = '';
                }
            });
        });
    </script>
</body>
</html>