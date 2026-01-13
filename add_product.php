<?php
session_start();
include 'koneksi.php';

// Cek login dan role admin
if (!isset($_SESSION['login']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$error = '';
$success = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Remove dots from price format (e.g., "150.000.000" becomes "150000000")
    $price = str_replace('.', '', $_POST['price']);
    $price = mysqli_real_escape_string($conn, $price);
    
    $stock = intval($_POST['stock']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    
    // Handle Image Upload
    $image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $file_type = $_FILES['image']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            $upload_dir = 'uploads/products/';
            
            // Buat folder jika belum ada
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $file_name = 'product_' . time() . '_' . uniqid() . '.' . $file_extension;
            $image_path = $upload_dir . $file_name;
            
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
                $error = 'Failed to upload image';
                $image_path = null;
            }
        } else {
            $error = 'Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.';
        }
    }
    
    // Insert ke database jika tidak ada error
    if (empty($error)) {
        $query = "INSERT INTO products (name, description, price, stock, category, image, created_at) 
                  VALUES ('$name', '$description', $price, $stock, '$category', " . 
                  ($image_path ? "'$image_path'" : "NULL") . ", NOW())";
        
        if (mysqli_query($conn, $query)) {
            $success = 'Product added successfully!';
            // Redirect setelah 2 detik
            header("refresh:2;url=admin_products.php");
        } else {
            $error = 'Database error: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product - TechStore</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #000;
            color: #fff;
            overflow-x: hidden;
        }

        /* HEADER */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        nav {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1.5rem 4rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 2px;
            color: #fff;
            font-family: 'Playfair Display', serif;
            cursor: pointer;
        }

        nav ul {
            display: flex;
            gap: 3rem;
            list-style: none;
        }

        nav ul li a {
            color: #fff;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 400;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .user-badge {
            padding: 0.5rem 1rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .nav-btn {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            padding: 0.6rem 1.5rem;
            border-radius: 2px;
            cursor: pointer;
            font-size: 0.85rem;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
        }

        .nav-btn:hover {
            background: #fff;
            color: #000;
        }

        /* MAIN LAYOUT */
        main {
            padding-top: 5rem;
            min-height: 100vh;
        }

        .dashboard-container {
            display: grid;
            grid-template-columns: 280px 1fr;
            height: calc(100vh - 5rem);
        }

        /* LEFT SIDEBAR */
        .dashboard-sidebar {
            background: rgba(255, 255, 255, 0.02);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            padding: 3rem 2rem;
            overflow-y: auto;
        }

        .sidebar-section {
            margin-bottom: 3rem;
        }

        .sidebar-title {
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }

        .sidebar-menu a span {
            margin-right: 1rem;
            font-size: 1.2rem;
        }

        /* RIGHT CONTENT */
        .dashboard-content {
            padding: 3rem;
            overflow-y: auto;
            background: url('https://images.unsplash.com/photo-1606961580234-c3e5d0b7dc6f?q=80&w=2070') center/cover;
            position: relative;
        }

        .dashboard-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(10px);
        }

        .content-wrapper {
            position: relative;
            z-index: 2;
            max-width: 900px;
        }

        /* PAGE HEADER */
        .page-header {
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 400;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
        }

        .breadcrumb {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.5);
            letter-spacing: 0.5px;
        }

        .breadcrumb a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .breadcrumb a:hover {
            color: #fff;
        }

        /* FORM CONTAINER */
        .form-container {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 3rem;
            border-radius: 12px;
        }

        /* ALERTS */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.2);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #22c55e;
        }

        /* FORM STYLES */
        .form-group {
            margin-bottom: 2rem;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 0.8rem;
            font-weight: 500;
        }

        .form-group label span {
            color: #ef4444;
        }

        .form-control {
            width: 100%;
            padding: 1rem 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: #fff;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.3);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-input-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
        }

        .file-input-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            padding: 3rem;
            background: rgba(255, 255, 255, 0.05);
            border: 2px dashed rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }

        .file-input-label:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .file-name {
            margin-top: 0.5rem;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .image-preview {
            margin-top: 1rem;
            border-radius: 8px;
            overflow: hidden;
            display: none;
        }

        .image-preview img {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
        }

        /* FORM ACTIONS */
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn {
            padding: 1rem 2.5rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            text-align: center;
        }

        .btn-primary {
            background: #fff;
            color: #000;
        }

        .btn-primary:hover {
            background: rgba(255, 255, 255, 0.9);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: transparent;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        @media (max-width: 768px) {
            nav ul {
                display: none;
            }

            .dashboard-container {
                grid-template-columns: 1fr;
            }

            .dashboard-sidebar {
                display: none;
            }

            .form-container {
                padding: 2rem;
            }

            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

    <header>
        <nav>
            <div class="logo" onclick="location.href='home.php'">TECHSTORE</div>
            <ul>
                <li><a href="home.php">HOME</a></li>
                <li><a href="products.php">PRODUCTS</a></li>
                <li><a href="about.php">ABOUT</a></li>
                <li><a href="contact.php">CONTACT</a></li>
            </ul>
            <div class="nav-actions">
                <span class="user-badge">👤 <?= htmlspecialchars($user['name']); ?></span>
                <a href="profile.php" class="nav-btn">PROFILE</a>
                <a href="logout.php" class="nav-btn">LOGOUT</a>
            </div>
        </nav>
    </header>

    <main>
        <div class="dashboard-container">
            <!-- LEFT SIDEBAR -->
            <aside class="dashboard-sidebar">
                <div class="sidebar-section">
                    <h3 class="sidebar-title">Dashboard</h3>
                    <ul class="sidebar-menu">
                        <li><a href="admin_dashboard.php"><span>📊</span> Overview</a></li>
                        <li><a href="admin_users.php"><span>👥</span> Users</a></li>
                        <li><a href="admin_products.php" class="active"><span>📦</span> Products</a></li>
                        <li><a href="admin_contacts.php"><span>✉️</span> Messages</a></li>
                    </ul>
                </div>

                <div class="sidebar-section">
                    <h3 class="sidebar-title">Management</h3>
                    <ul class="sidebar-menu">
                        <li><a href="admin_orders.php"><span>🛒</span> Orders</a></li>
                        <li><a href="admin_reports.php"><span>📈</span> Reports</a></li>
                        <li><a href="admin_settings.php"><span>⚙️</span> Settings</a></li>
                    </ul>
                </div>
            </aside>

            <!-- RIGHT CONTENT -->
            <div class="dashboard-content">
                <div class="content-wrapper">
                    <!-- PAGE HEADER -->
                    <div class="page-header">
                        <h1>Add New Product</h1>
                        <div class="breadcrumb">
                            <a href="admin_dashboard.php">Dashboard</a> / 
                            <a href="admin_products.php">Products</a> / 
                            Add New
                        </div>
                    </div>

                    <!-- FORM CONTAINER -->
                    <div class="form-container">
                        <?php if ($error): ?>
                            <div class="alert alert-error">
                                ❌ <?= $error; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                ✅ <?= $success; ?> Redirecting...
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="name">Product Name <span>*</span></label>
                                <input type="text" id="name" name="name" class="form-control" 
                                       placeholder="Enter product name" required>
                            </div>

                            <div class="form-group">
                                <label for="category">Category <span>*</span></label>
                                <input type="text" id="category" name="category" class="form-control" 
                                       placeholder="e.g., Camera, Lens, Accessory, Film" required>
                            </div>

                            <div class="form-group">
                                <label for="price">Price (Rp) <span>*</span></label>
                                <input type="text" id="price" name="price" class="form-control" 
                                       placeholder="150.000.000" required>
                                <div style="font-size: 0.75rem; color: rgba(255,255,255,0.5); margin-top: 0.5rem;">
                                    Format: 150.000.000 (gunakan titik sebagai pemisah ribuan)
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="stock">Stock Quantity <span>*</span></label>
                                <input type="number" id="stock" name="stock" class="form-control" 
                                       placeholder="0" min="0" required>
                            </div>

                            <div class="form-group">
                                <label for="description">Description <span>*</span></label>
                                <textarea id="description" name="description" class="form-control" 
                                          placeholder="Enter product description" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="image">Product Image</label>
                                <div class="file-input-wrapper">
                                    <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(event)">
                                    <label for="image" class="file-input-label">
                                        <span style="font-size: 2rem;">📷</span>
                                        <div>
                                            <div style="font-weight: 600;">Click to upload image</div>
                                            <div style="font-size: 0.8rem; color: rgba(255,255,255,0.5); margin-top: 0.5rem;">
                                                JPG, PNG, or GIF (Max 5MB)
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                <div class="file-name" id="fileName"></div>
                                <div class="image-preview" id="imagePreview">
                                    <img id="preview" src="" alt="Preview">
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">Add Product</button>
                                <a href="admin_products.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Format number with thousand separators (dots)
        function formatRupiah(angka) {
            var number_string = angka.replace(/[^,\d]/g, '').toString();
            var split = number_string.split(',');
            var sisa = split[0].length % 3;
            var rupiah = split[0].substr(0, sisa);
            var ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                var separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            return rupiah;
        }

        // Apply formatting on price input
        var priceInput = document.getElementById('price');
        
        priceInput.addEventListener('keyup', function(e) {
            priceInput.value = formatRupiah(this.value);
        });

        function previewImage(event) {
            const file = event.target.files[0];
            const fileName = document.getElementById('fileName');
            const preview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('preview');

            if (file) {
                fileName.textContent = `Selected: ${file.name}`;
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                fileName.textContent = '';
                preview.style.display = 'none';
            }
        }
    </script>

</body>
</html>