<?php
session_start();
include 'koneksi.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['login']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: home.php");
    exit;
}

$error = "";
$success = "";
$product_id = $_GET['id'] ?? 0;

// Get product data
$query = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id");
$product = mysqli_fetch_assoc($query);

if (!$product) {
    header("Location: admin.php?section=products");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    
    // Remove dots from price format (e.g., "150.000.000" becomes "150000000")
    $price = str_replace('.', '', $_POST['price']);
    $price = mysqli_real_escape_string($conn, $price);
    
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Handle file upload
    $image = $product['image']; // Keep old image by default
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $newname = uniqid() . '.' . $ext;
            $upload_path = 'uploads/products/';
            
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path . $newname)) {
                // Delete old image
                if (file_exists($upload_path . $product['image'])) {
                    unlink($upload_path . $product['image']);
                }
                $image = $newname;
            }
        }
    }
    
    $query = "UPDATE products SET 
              name = '$name',
              category = '$category',
              price = '$price',
              stock = '$stock',
              description = '$description',
              image = '$image'
              WHERE id = $product_id";
    
    if (mysqli_query($conn, $query)) {
        $success = "Product updated successfully!";
        // Refresh product data
        $query = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id");
        $product = mysqli_fetch_assoc($query);
    } else {
        $error = "Database error: " . mysqli_error($conn);
    }
}

// Format price for display (add thousand separators)
$formatted_price = number_format($product['price'], 0, ',', '.');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - TechStore Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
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
        }

        header {
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1.5rem 2rem;
        }

        nav {
            max-width: 1600px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 2px;
            font-family: 'Playfair Display', serif;
        }

        .nav-btn {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            padding: 0.6rem 1.5rem;
            text-decoration: none;
            font-size: 0.85rem;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .nav-btn:hover {
            background: #fff;
            color: #000;
        }

        .container {
            max-width: 1000px;
            margin: 3rem auto;
            padding: 0 2rem;
        }

        .page-header {
            margin-bottom: 3rem;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 400;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: #666;
        }

        .card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 3rem;
        }

        .alert {
            padding: 1rem;
            margin-bottom: 2rem;
            border-radius: 4px;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #22c55e;
        }

        .current-image {
            margin-bottom: 1rem;
        }

        .current-image img {
            max-width: 200px;
            height: auto;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .current-image p {
            font-size: 0.85rem;
            color: #666;
            margin-top: 0.5rem;
        }

        .form-group {
            margin-bottom: 2rem;
        }

        .form-group label {
            display: block;
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 0.8rem;
            font-weight: 600;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            padding: 1rem;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.05);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .btn {
            padding: 1rem 2.5rem;
            background: transparent;
            color: #fff;
            border: 1px solid #fff;
            font-size: 0.8rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.4s ease;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: #fff;
            color: #000;
        }

        .btn-success {
            border-color: #22c55e;
            color: #22c55e;
        }

        .btn-success:hover {
            background: #22c55e;
            color: #fff;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <header>
        <nav>
            <div class="logo">TECHSTORE ADMIN</div>
            <a href="admin.php?section=products" class="nav-btn">← Back to Products</a>
        </nav>
    </header>

    <div class="container">
        <div class="page-header">
            <h1>Edit Product</h1>
            <p>Update product information</p>
        </div>

        <div class="card">
            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success; ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" name="name" required value="<?= htmlspecialchars($product['name']); ?>">
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category" required>
                            <option value="Camera" <?= $product['category'] === 'Camera' ? 'selected' : ''; ?>>Camera</option>
                            <option value="Lens" <?= $product['category'] === 'Lens' ? 'selected' : ''; ?>>Lens</option>
                            <option value="Accessory" <?= $product['category'] === 'Accessory' ? 'selected' : ''; ?>>Accessory</option>
                            <option value="Film" <?= $product['category'] === 'Film' ? 'selected' : ''; ?>>Film</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Price (Rp) *</label>
                        <input type="text" name="price" id="price" required value="<?= $formatted_price; ?>" placeholder="150.000.000">
                    </div>
                </div>

                <div class="form-group">
                    <label>Stock Quantity *</label>
                    <input type="number" name="stock" required value="<?= $product['stock']; ?>">
                </div>

                <div class="form-group">
                    <label>Product Image</label>
                    <div class="current-image">
                        <img src="uploads/products/<?= htmlspecialchars($product['image']); ?>" alt="Current Image">
                        <p>Current image (upload new to replace)</p>
                    </div>
                    <input type="file" name="image" accept="image/*">
                </div>

                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="description" required><?= htmlspecialchars($product['description']); ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success">Update Product</button>
                    <a href="admin.php?section=products" class="btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>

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

        // Format on page load
        priceInput.value = formatRupiah(priceInput.value);
    </script>

</body>

</html>