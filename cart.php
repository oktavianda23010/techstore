<?php
session_start();
include 'koneksi.php';

// Inisialisasi cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Update Quantity
if (isset($_POST['update_quantity'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['quantity'] = $quantity;
            break;
        }
    }
    header("Location: cart.php");
    exit;
}

// Handle Remove Item
if (isset($_GET['remove'])) {
    $product_id = intval($_GET['remove']);
    $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($product_id) {
        return $item['id'] != $product_id;
    });
    $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index array
    header("Location: cart.php");
    exit;
}

// Handle Clear Cart
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header("Location: cart.php");
    exit;
}

// Calculate totals
$subtotal = 0;
$cart_count = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
    $cart_count += $item['quantity'];
}

$tax = $subtotal * 0.1; // 10% tax
$shipping = $subtotal > 0 ? 50000 : 0; // Flat shipping 50k
$total = $subtotal + $tax + $shipping;

$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - TechStore</title>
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
            transition: all 0.3s ease;
        }

        .nav-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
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
            text-decoration: none;
        }

        .nav-btn:hover {
            background: #fff;
            color: #000;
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

        /* PAGE HEADER */
        .page-header {
            margin-bottom: 3rem;
            text-align: center;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 400;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 1rem;
        }

        /* CART LAYOUT */
        .cart-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        /* CART ITEMS */
        .cart-items {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 2rem;
        }

        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .cart-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 400;
        }

        .clear-cart-btn {
            background: transparent;
            border: 1px solid rgba(239, 68, 68, 0.5);
            color: #ef4444;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .clear-cart-btn:hover {
            background: rgba(239, 68, 68, 0.2);
        }

        .cart-item {
            display: grid;
            grid-template-columns: 120px 1fr auto;
            gap: 1.5rem;
            padding: 1.5rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .item-image {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
        }

        .item-details {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .item-name {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .item-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.9);
        }

        .item-actions {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: flex-end;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .qty-btn {
            width: 30px;
            height: 30px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            cursor: pointer;
            border-radius: 4px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .qty-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .qty-input {
            width: 50px;
            height: 30px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            text-align: center;
            border-radius: 4px;
        }

        .remove-btn {
            background: transparent;
            border: none;
            color: #ef4444;
            cursor: pointer;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .remove-btn:hover {
            text-decoration: underline;
        }

        .item-total {
            font-size: 1.3rem;
            font-weight: 700;
        }

        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-cart h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            margin-bottom: 1rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .empty-cart p {
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 2rem;
        }

        .btn-primary {
            padding: 1rem 2rem;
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
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary:hover {
            background: rgba(255, 255, 255, 0.9);
            transform: translateY(-2px);
        }

        /* ORDER SUMMARY */
        .order-summary {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 2rem;
            height: fit-content;
            position: sticky;
            top: 7rem;
        }

        .order-summary h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 400;
            margin-bottom: 2rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .summary-row:last-child {
            border-bottom: none;
            padding-top: 1.5rem;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .summary-label {
            color: rgba(255, 255, 255, 0.7);
        }

        .summary-value {
            font-weight: 600;
        }

        .checkout-btn {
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
            margin-top: 2rem;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .checkout-btn:hover {
            background: rgba(255, 255, 255, 0.9);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .cart-layout {
                grid-template-columns: 1fr;
            }

            .cart-item {
                grid-template-columns: 80px 1fr;
                gap: 1rem;
            }

            .item-actions {
                grid-column: 1 / -1;
                flex-direction: row;
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>

    <header>
        <nav>
            <div class="logo" onclick="location.href='index.php'">TECHSTORE</div>
            <ul>
                <li><a href="index.php">HOME</a></li>
                <li><a href="products.php">PRODUCTS</a></li>
                <li><a href="about.html">ABOUT</a></li>
                <li><a href="contact.php">CONTACT</a></li>
            </ul>
            <div class="nav-actions">
                <?php if ($user): ?>
                    <a href="profile.php" class="nav-btn">PROFILE</a>
                    <a href="logout.php" class="nav-btn">LOGOUT</a>
                <?php else: ?>
                    <a href="login.php" class="nav-btn">LOGIN</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <main>
        <div class="container">
            <div class="page-header">
                <h1>Shopping Cart</h1>
                <p><?= $cart_count; ?> item<?= $cart_count != 1 ? 's' : ''; ?> in your cart</p>
            </div>

            <?php if (count($_SESSION['cart']) > 0): ?>
            <div class="cart-layout">
                <!-- CART ITEMS -->
                <div class="cart-items">
                    <div class="cart-header">
                        <h2>Cart Items</h2>
                        <a href="cart.php?clear=1" class="clear-cart-btn" onclick="return confirm('Clear all items from cart?')">Clear Cart</a>
                    </div>

                    <?php foreach ($_SESSION['cart'] as $item): ?>
                    <div class="cart-item">
                        <img src="<?= htmlspecialchars($item['image']); ?>" 
                             alt="<?= htmlspecialchars($item['name']); ?>" 
                             class="item-image"
                             onerror="this.src='https://via.placeholder.com/120/111/fff?text=No+Image'">
                        
                        <div class="item-details">
                            <div>
                                <div class="item-name"><?= htmlspecialchars($item['name']); ?></div>
                                <div class="item-price">Rp <?= number_format($item['price'], 0, ',', '.'); ?></div>
                            </div>
                        </div>

                        <div class="item-actions">
                            <div class="quantity-control">
                                <form method="POST" style="display: flex; align-items: center; gap: 0.5rem;">
                                    <input type="hidden" name="product_id" value="<?= $item['id']; ?>">
                                    <button type="submit" name="update_quantity" class="qty-btn" 
                                            onclick="this.form.quantity.value = Math.max(1, parseInt(this.form.quantity.value) - 1)">-</button>
                                    <input type="number" name="quantity" value="<?= $item['quantity']; ?>" min="1" class="qty-input" readonly>
                                    <button type="submit" name="update_quantity" class="qty-btn"
                                            onclick="this.form.quantity.value = parseInt(this.form.quantity.value) + 1">+</button>
                                </form>
                            </div>
                            <a href="cart.php?remove=<?= $item['id']; ?>" class="remove-btn" 
                               onclick="return confirm('Remove this item?')">Remove</a>
                            <div class="item-total">Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- ORDER SUMMARY -->
                <div class="order-summary">
                    <h2>Order Summary</h2>
                    
                    <div class="summary-row">
                        <span class="summary-label">Subtotal</span>
                        <span class="summary-value">Rp <?= number_format($subtotal, 0, ',', '.'); ?></span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Tax (10%)</span>
                        <span class="summary-value">Rp <?= number_format($tax, 0, ',', '.'); ?></span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Shipping</span>
                        <span class="summary-value">Rp <?= number_format($shipping, 0, ',', '.'); ?></span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Total</span>
                        <span class="summary-value">Rp <?= number_format($total, 0, ',', '.'); ?></span>
                    </div>

                    <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
                    <a href="products.php" class="btn-primary" style="margin-top: 1rem; text-align: center;">Continue Shopping</a>
                </div>
            </div>
            <?php else: ?>
            <div class="cart-items">
                <div class="empty-cart">
                    <h2>Your cart is empty</h2>
                    <p>Start shopping to add items to your cart</p>
                    <a href="products.php" class="btn-primary">Browse Products</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>