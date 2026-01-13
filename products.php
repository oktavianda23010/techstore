<?php
session_start();
include 'koneksi.php';

// Inisialisasi cart jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    
    // Ambil data produk
    $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id"));
    
    if ($product) {
        // Cek apakah produk sudah ada di cart
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product_id) {
                $item['quantity'] += $quantity;
                $found = true;
                break;
            }
        }
        
        // Jika belum ada, tambahkan baru
        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => $quantity
            ];
        }
    }
    
    header("Location: products.php");
    exit;
}

// Sorting
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$order_by = "created_at DESC";

switch($sort) {
    case 'oldest':
        $order_by = "created_at ASC";
        break;
    case 'price_low':
        $order_by = "price ASC";
        break;
    case 'price_high':
        $order_by = "price DESC";
        break;
    case 'name_az':
        $order_by = "name ASC";
        break;
    case 'name_za':
        $order_by = "name DESC";
        break;
}

// Ambil semua products
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY $order_by");
$total_products = mysqli_num_rows($products);

// Hitung total item di cart
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}

$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - TechStore</title>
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

        nav ul li a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 1px;
            background: #fff;
            transition: width 0.3s ease;
        }

        nav ul li a:hover::after {
            width: 100%;
        }

        .nav-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .user-info {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.85rem;
        }

        .nav-btn, .cart-btn {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            padding: 0.6rem 1.5rem;
            border-radius: 2px;
            cursor: pointer;
            font-size: 0.85rem;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            position: relative;
        }

        .nav-btn:hover, .cart-btn:hover {
            background: #fff;
            color: #000;
        }

        .cart-btn {
            position: relative;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ef4444;
            color: #fff;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 600;
        }

        /* MAIN */
        main {
            padding-top: 5rem;
            min-height: 100vh;
            background: url('https://images.unsplash.com/photo-1606961580234-c3e5d0b7dc6f?q=80&w=2070') center/cover;
            position: relative;
        }

        main::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.85);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 4rem;
            position: relative;
            z-index: 2;
        }

        /* PRODUCTS HEADER */
        .products-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .products-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 400;
            letter-spacing: 2px;
        }

        .products-controls {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .product-count {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        .sort-control {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .sort-control label {
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.7);
        }

        .sort-control select {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 0.7rem 1.5rem;
            border-radius: 4px;
            font-size: 0.9rem;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
        }

        .sort-control select:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.4);
        }

        /* PRODUCTS GRID */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
        }

        .product-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-10px);
            border-color: rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.05);
        }

        .product-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            background: rgba(255, 255, 255, 0.05);
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-category {
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 0.5rem;
        }

        .product-name {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.8rem;
            font-family: 'Playfair Display', serif;
        }

        .product-description {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 1rem;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-price {
            font-size: 1.8rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 1rem;
        }

        .btn-add-cart {
            width: 100%;
            padding: 1rem;
            background: #fff;
            color: #000;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-add-cart:hover {
            background: rgba(255, 255, 255, 0.9);
            transform: translateY(-2px);
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 2000;
            padding: 2rem;
            overflow-y: auto;
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: rgba(0, 0, 0, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            max-width: 900px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            padding: 3rem;
            position: relative;
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-close {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            background: transparent;
            border: none;
            color: #fff;
            font-size: 2rem;
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .modal-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 8px;
        }

        .modal-details {
            display: flex;
            flex-direction: column;
        }

        .modal-category {
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 0.5rem;
        }

        .modal-name {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 1rem;
            font-family: 'Playfair Display', serif;
        }

        .modal-description {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.7;
            margin-bottom: 2rem;
        }

        .modal-price {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 2rem;
        }

        .modal-stock {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 2rem;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .quantity-selector label {
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.7);
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .quantity-btn {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            font-size: 1.2rem;
            cursor: pointer;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .quantity-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .quantity-input {
            width: 60px;
            height: 40px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            text-align: center;
            font-size: 1rem;
            border-radius: 4px;
        }

        .modal-add-cart {
            width: 100%;
            padding: 1.2rem;
            background: #fff;
            color: #000;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .modal-add-cart:hover {
            background: rgba(255, 255, 255, 0.9);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            nav ul {
                display: none;
            }

            .products-header {
                flex-direction: column;
                gap: 1rem;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .modal-content {
                grid-template-columns: 1fr;
                padding: 2rem;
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
                <li><a href="about.html">ABOUT</a></li>
                <li><a href="contact.php">CONTACT</a></li>
            </ul>
            <div class="nav-actions">
                <?php if ($user): ?>
                    <span class="user-info">Hi, <?= htmlspecialchars($user['name']); ?></span>
                    <a href="profile.php" class="nav-btn">PROFILE</a>
                    <?php if ($user['role'] === 'admin'): ?>
                        <a href="admin.php" class="nav-btn">ADMIN</a>
                    <?php endif; ?>
                    <a href="cart.php" class="cart-btn">
                        🛒 CART
                        <?php if ($cart_count > 0): ?>
                            <span class="cart-count"><?= $cart_count; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="logout.php" class="nav-btn">LOGOUT</a>
                <?php else: ?>
                    <a href="login.php" class="nav-btn">LOGIN</a>
                    <a href="register.php" class="nav-btn">REGISTER</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <main>
        <div class="container">
            <!-- PRODUCTS HEADER -->
            <div class="products-header">
                <h1>Our Products</h1>
                <div class="products-controls">
                    <span class="product-count"><?= $total_products; ?> Product<?= $total_products != 1 ? 's' : ''; ?></span>
                    <div class="sort-control">
                        <label>SORT BY:</label>
                        <select onchange="location.href='products.php?sort='+this.value">
                            <option value="newest" <?= $sort == 'newest' ? 'selected' : ''; ?>>Newest First</option>
                            <option value="oldest" <?= $sort == 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
                            <option value="price_low" <?= $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?= $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="name_az" <?= $sort == 'name_az' ? 'selected' : ''; ?>>Name: A-Z</option>
                            <option value="name_za" <?= $sort == 'name_za' ? 'selected' : ''; ?>>Name: Z-A</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- PRODUCTS GRID -->
            <div class="products-grid">
                <?php while($product = mysqli_fetch_assoc($products)): ?>
                <div class="product-card" onclick="openModal(<?= $product['id']; ?>)">
                    <img src="<?= $product['image'] ? htmlspecialchars($product['image']) : 'https://via.placeholder.com/400x300/111/fff?text=No+Image'; ?>" 
                         alt="<?= htmlspecialchars($product['name']); ?>" 
                         class="product-image"
                         onerror="this.src='https://via.placeholder.com/400x300/111/fff?text=No+Image'">
                    <div class="product-info">
                        <div class="product-category"><?= htmlspecialchars($product['category'] ?? 'PRODUCT'); ?></div>
                        <h3 class="product-name"><?= htmlspecialchars($product['name']); ?></h3>
                        <p class="product-description"><?= htmlspecialchars($product['description']); ?></p>
                        <div class="product-price">Rp <?= number_format($product['price'], 0, ',', '.'); ?></div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </main>

    <!-- MODAL -->
    <div class="modal" id="productModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModal()">×</button>
            <div>
                <img id="modalImage" src="" alt="" class="modal-image">
            </div>
            <div class="modal-details">
                <div class="modal-category" id="modalCategory"></div>
                <h2 class="modal-name" id="modalName"></h2>
                <p class="modal-description" id="modalDescription"></p>
                <div class="modal-price" id="modalPrice"></div>
                <div class="modal-stock" id="modalStock"></div>
                
                <form method="POST" onsubmit="return addToCart(event)">
                    <input type="hidden" name="product_id" id="modalProductId">
                    <div class="quantity-selector">
                        <label>QUANTITY:</label>
                        <div class="quantity-controls">
                            <button type="button" class="quantity-btn" onclick="decreaseQuantity()">-</button>
                            <input type="number" name="quantity" id="quantityInput" value="1" min="1" class="quantity-input" readonly>
                            <button type="button" class="quantity-btn" onclick="increaseQuantity()">+</button>
                        </div>
                    </div>
                    <button type="submit" name="add_to_cart" class="modal-add-cart">ADD TO CART</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const products = <?= json_encode(mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM products"), MYSQLI_ASSOC)); ?>;

        // Function to format number to Rupiah format
        function formatRupiah(angka) {
            return parseInt(angka).toLocaleString('id-ID');
        }

        function openModal(productId) {
            const product = products.find(p => p.id == productId);
            if (!product) return;

            document.getElementById('modalImage').src = product.image || 'https://via.placeholder.com/400x300/111/fff?text=No+Image';
            document.getElementById('modalCategory').textContent = product.category || 'PRODUCT';
            document.getElementById('modalName').textContent = product.name;
            document.getElementById('modalDescription').textContent = product.description;
            document.getElementById('modalPrice').textContent = 'Rp ' + formatRupiah(product.price);
            document.getElementById('modalStock').textContent = 'Stock: ' + product.stock + ' units';
            document.getElementById('modalProductId').value = product.id;
            document.getElementById('quantityInput').value = 1;
            document.getElementById('quantityInput').max = product.stock;

            document.getElementById('productModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('productModal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        function increaseQuantity() {
            const input = document.getElementById('quantityInput');
            const max = parseInt(input.max);
            if (parseInt(input.value) < max) {
                input.value = parseInt(input.value) + 1;
            }
        }

        function decreaseQuantity() {
            const input = document.getElementById('quantityInput');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        }

        function addToCart(event) {
            // Form akan disubmit secara normal
            closeModal();
            return true;
        }

        // Close modal when clicking outside
        document.getElementById('productModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Close modal with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
    </script>

</body>
</html>