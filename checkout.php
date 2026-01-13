<?php
session_start();
include 'koneksi.php';

// Redirect jika belum login
if (!isset($_SESSION['login'])) {
    header("Location: login.php?redirect=checkout.php");
    exit;
}

// Redirect jika cart kosong
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: cart.php");
    exit;
}

$user = $_SESSION['user'];
$error = '';
$success = '';

// Calculate totals
$subtotal = 0;
$cart_count = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
    $cart_count += $item['quantity'];
}

$tax = $subtotal * 0.1;
$shipping = 50000;
$total = $subtotal + $tax + $shipping;

// Handle Checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $postal_code = mysqli_real_escape_string($conn, $_POST['postal_code']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    
    // Generate order number
    $order_number = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    
    // Insert order
    $user_id = $user['id'];
    $cart_items = json_encode($_SESSION['cart']);
    
    $query = "INSERT INTO orders (order_number, user_id, full_name, email, phone, address, city, postal_code, 
              payment_method, notes, subtotal, tax, shipping, total, cart_items, status, created_at) 
              VALUES ('$order_number', $user_id, '$full_name', '$email', '$phone', '$address', '$city', 
              '$postal_code', '$payment_method', '$notes', $subtotal, $tax, $shipping, $total, '$cart_items', 
              'pending', NOW())";
    
    if (mysqli_query($conn, $query)) {
        // Clear cart
        $_SESSION['cart'] = [];
        
        // Redirect to order success
        header("Location: order_success.php?order=$order_number");
        exit;
    } else {
        $error = 'Failed to place order. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - TechStore</title>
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

        .checkout-steps {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .step.active {
            color: #fff;
            font-weight: 600;
        }

        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }

        .step.active .step-number {
            background: #fff;
            color: #000;
            border-color: #fff;
        }

        /* CHECKOUT LAYOUT */
        .checkout-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        /* CHECKOUT FORM */
        .checkout-form {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 3rem;
        }

        .form-section {
            margin-bottom: 3rem;
        }

        .form-section:last-child {
            margin-bottom: 0;
        }

        .form-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 400;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 0.5rem;
        }

        .form-group label span {
            color: #ef4444;
        }

        .form-control {
            width: 100%;
            padding: 1rem;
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
            min-height: 100px;
            resize: vertical;
        }

        .payment-options {
            display: grid;
            gap: 1rem;
        }

        .payment-option {
            display: flex;
            align-items: center;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .payment-option:hover {
            background: rgba(255, 255, 255, 0.08);
        }

        .payment-option input[type="radio"] {
            margin-right: 1rem;
            width: 20px;
            height: 20px;
        }

        .payment-option.selected {
            border-color: rgba(255, 255, 255, 0.4);
            background: rgba(255, 255, 255, 0.1);
        }

        .alert-error {
            padding: 1rem;
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
            border-radius: 8px;
            margin-bottom: 2rem;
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
            font-size: 1.6rem;
            font-weight: 400;
            margin-bottom: 1.5rem;
        }

        .order-item {
            display: flex;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .order-item-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
        }

        .order-item-details {
            flex: 1;
        }

        .order-item-name {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 0.3rem;
        }

        .order-item-quantity {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .order-item-price {
            font-weight: 600;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .summary-row:last-of-type {
            border-bottom: none;
            padding-top: 1.5rem;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .summary-label {
            color: rgba(255, 255, 255, 0.7);
        }

        .place-order-btn {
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
        }

        .place-order-btn:hover {
            background: rgba(255, 255, 255, 0.9);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .checkout-steps {
                flex-direction: column;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>

    <header>
        <nav>
            <div class="logo" onclick="location.href='home.php'">TECHSTORE</div>
        </nav>
    </header>

    <main>
        <div class="container">
            <div class="page-header">
                <h1>Checkout</h1>
                <div class="checkout-steps">
                    <div class="step">
                        <span class="step-number">✓</span>
                        <span>Cart</span>
                    </div>
                    <div class="step active">
                        <span class="step-number">2</span>
                        <span>Checkout</span>
                    </div>
                    <div class="step">
                        <span class="step-number">3</span>
                        <span>Complete</span>
                    </div>
                </div>
            </div>

            <div class="checkout-layout">
                <!-- CHECKOUT FORM -->
                <div class="checkout-form">
                    <?php if ($error): ?>
                        <div class="alert-error">❌ <?= $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <!-- SHIPPING INFORMATION -->
                        <div class="form-section">
                            <h2>Shipping Information</h2>
                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Full Name <span>*</span></label>
                                    <input type="text" name="full_name" class="form-control" 
                                           value="<?= htmlspecialchars($user['name']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Email <span>*</span></label>
                                    <input type="email" name="email" class="form-control" 
                                           value="<?= htmlspecialchars($user['email']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Phone Number <span>*</span></label>
                                    <input type="tel" name="phone" class="form-control" 
                                           placeholder="+62 XXX XXXX XXXX" required>
                                </div>
                                <div class="form-group">
                                    <label>City <span>*</span></label>
                                    <input type="text" name="city" class="form-control" required>
                                </div>
                                <div class="form-group full-width">
                                    <label>Address <span>*</span></label>
                                    <textarea name="address" class="form-control" 
                                              placeholder="Street address, apartment, suite, etc." required></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Postal Code <span>*</span></label>
                                    <input type="text" name="postal_code" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <!-- PAYMENT METHOD -->
                        <div class="form-section">
                            <h2>Payment Method</h2>
                            <div class="payment-options">
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="bank_transfer" required>
                                    <div>
                                        <div style="font-weight: 600; margin-bottom: 0.3rem;">Bank Transfer</div>
                                        <div style="font-size: 0.8rem; color: rgba(255,255,255,0.6);">Transfer to our bank account</div>
                                    </div>
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="e_wallet" required>
                                    <div>
                                        <div style="font-weight: 600; margin-bottom: 0.3rem;">E-Wallet</div>
                                        <div style="font-size: 0.8rem; color: rgba(255,255,255,0.6);">GoPay, OVO, Dana, etc.</div>
                                    </div>
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="cod" required>
                                    <div>
                                        <div style="font-weight: 600; margin-bottom: 0.3rem;">Cash on Delivery</div>
                                        <div style="font-size: 0.8rem; color: rgba(255,255,255,0.6);">Pay when you receive the product</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- ORDER NOTES -->
                        <div class="form-section">
                            <h2>Order Notes (Optional)</h2>
                            <div class="form-group">
                                <textarea name="notes" class="form-control" 
                                          placeholder="Any special instructions for your order..."></textarea>
                            </div>
                        </div>

                        <button type="submit" name="place_order" class="place-order-btn">
                            Place Order - Rp <?= number_format($total, 0, ',', '.'); ?>
                        </button>
                    </form>
                </div>

                <!-- ORDER SUMMARY -->
                <div class="order-summary">
                    <h2>Order Summary</h2>
                    
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                    <div class="order-item">
                        <img src="<?= htmlspecialchars($item['image']); ?>" 
                             alt="<?= htmlspecialchars($item['name']); ?>" 
                             class="order-item-image"
                             onerror="this.src='https://via.placeholder.com/60/111/fff?text=No+Image'">
                        <div class="order-item-details">
                            <div class="order-item-name"><?= htmlspecialchars($item['name']); ?></div>
                            <div class="order-item-quantity">Qty: <?= $item['quantity']; ?></div>
                        </div>
                        <div class="order-item-price">
                            Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <div class="summary-row">
                        <span class="summary-label">Subtotal</span>
                        <span>Rp <?= number_format($subtotal, 0, ',', '.'); ?></span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Tax (10%)</span>
                        <span>Rp <?= number_format($tax, 0, ',', '.'); ?></span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Shipping</span>
                        <span>Rp <?= number_format($shipping, 0, ',', '.'); ?></span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Total</span>
                        <span>Rp <?= number_format($total, 0, ',', '.'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Payment option selection visual feedback
        document.querySelectorAll('.payment-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.payment-option').forEach(opt => {
                    opt.classList.remove('selected');
                });
                this.classList.add('selected');
            });
        });
    </script>

</body>
</html>