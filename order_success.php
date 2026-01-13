<?php
session_start();
include 'koneksi.php';

if (!isset($_GET['order']) || !isset($_SESSION['login'])) {
    header("Location: products.php");
    exit;
}

$order_number = mysqli_real_escape_string($conn, $_GET['order']);
$user_id = $_SESSION['user']['id'];

// Ambil data order
$order_query = mysqli_query($conn, "SELECT * FROM orders WHERE order_number = '$order_number' AND user_id = $user_id");
$order = mysqli_fetch_assoc($order_query);

if (!$order) {
    header("Location: products.php");
    exit;
}

$cart_items = json_decode($order['cart_items'], true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful - TechStore</title>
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: url('https://images.unsplash.com/photo-1606961580234-c3e5d0b7dc6f?q=80&w=2070') center/cover;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.85);
        }

        .success-container {
            max-width: 800px;
            width: 100%;
            margin: 2rem;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 4rem 3rem;
            text-align: center;
            position: relative;
            z-index: 2;
            animation: slideUp 0.6s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success-icon {
            width: 100px;
            height: 100px;
            background: rgba(34, 197, 94, 0.2);
            border: 3px solid #22c55e;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            font-size: 3rem;
            animation: scaleIn 0.5s ease 0.3s both;
        }

        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 400;
            letter-spacing: 2px;
            margin-bottom: 1rem;
        }

        .success-message {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
            margin-bottom: 3rem;
            line-height: 1.6;
        }

        .order-details {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 2rem;
            margin-bottom: 3rem;
            text-align: left;
        }

        .order-details h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 400;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
        }

        .detail-value {
            font-weight: 600;
        }

        .order-number {
            font-size: 1.2rem;
            color: #22c55e;
            font-weight: 700;
        }

        .order-items {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .order-item {
            display: flex;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            margin-bottom: 0.3rem;
        }

        .item-quantity {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .item-price {
            font-weight: 600;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 1rem 2.5rem;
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

        .next-steps {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .next-steps h3 {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            font-weight: 500;
        }

        .next-steps ul {
            list-style: none;
            text-align: left;
            max-width: 500px;
            margin: 0 auto;
        }

        .next-steps li {
            padding: 0.8rem 0;
            padding-left: 2rem;
            position: relative;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.5;
        }

        .next-steps li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #22c55e;
            font-weight: 700;
        }

        @media (max-width: 768px) {
            .success-container {
                padding: 3rem 2rem;
            }

            h1 {
                font-size: 2rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="success-container">
        <div class="success-icon">✓</div>
        
        <h1>Order Successful!</h1>
        <p class="success-message">
            Thank you for your purchase. Your order has been received and is being processed.
            We'll send you an email confirmation shortly.
        </p>

        <div class="order-details">
            <h2>Order Details</h2>
            
            <div class="detail-row">
                <span class="detail-label">Order Number</span>
                <span class="detail-value order-number"><?= htmlspecialchars($order['order_number']); ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Order Date</span>
                <span class="detail-value"><?= date('F d, Y - H:i', strtotime($order['created_at'])); ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Payment Method</span>
                <span class="detail-value"><?= ucwords(str_replace('_', ' ', $order['payment_method'])); ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Total Amount</span>
                <span class="detail-value">Rp <?= number_format($order['total'], 0, ',', '.'); ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Shipping Address</span>
                <span class="detail-value"><?= htmlspecialchars($order['address'] . ', ' . $order['city'] . ' ' . $order['postal_code']); ?></span>
            </div>

            <!-- ORDER ITEMS -->
            <div class="order-items">
                <h3 style="margin-bottom: 1rem; font-size: 1.1rem;">Ordered Items</h3>
                <?php foreach ($cart_items as $item): ?>
                <div class="order-item">
                    <img src="<?= htmlspecialchars($item['image']); ?>" 
                         alt="<?= htmlspecialchars($item['name']); ?>" 
                         class="item-image"
                         onerror="this.src='https://via.placeholder.com/60/111/fff?text=No+Image'">
                    <div class="item-details">
                        <div class="item-name"><?= htmlspecialchars($item['name']); ?></div>
                        <div class="item-quantity">Quantity: <?= $item['quantity']; ?></div>
                    </div>
                    <div class="item-price">
                        Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="action-buttons">
            <a href="products.php" class="btn btn-primary">Continue Shopping</a>
            <a href="profile.php" class="btn btn-secondary">View My Orders</a>
        </div>

        <div class="next-steps">
            <h3>What's Next?</h3>
            <ul>
                <li>You'll receive an email confirmation at <?= htmlspecialchars($order['email']); ?></li>
                <li>We'll notify you when your order is shipped</li>
                <li>Track your order status in your profile</li>
                <li>Expected delivery: 3-5 business days</li>
            </ul>
        </div>
    </div>

</body>
</html>