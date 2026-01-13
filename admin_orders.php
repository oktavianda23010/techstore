<?php
session_start();
include 'koneksi.php';

// Cek login dan role admin
if (!isset($_SESSION['login']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Handle status update
if (isset($_POST['update_status'])) {
    $order_id = mysqli_real_escape_string($conn, $_POST['order_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $update = mysqli_query($conn, "UPDATE orders SET status='$new_status' WHERE id='$order_id'");
    
    if ($update) {
        $success_msg = "Order status updated successfully!";
    } else {
        $error_msg = "Failed to update order status!";
    }
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Build query
$query = "SELECT o.*, u.name as customer_name, u.email as customer_email, p.name as product_name, p.price 
          FROM orders o 
          LEFT JOIN users u ON o.user_id = u.id 
          LEFT JOIN products p ON o.product_id = p.id 
          WHERE 1=1";

if ($status_filter !== 'all') {
    $query .= " AND o.status = '$status_filter'";
}

if ($search !== '') {
    $query .= " AND (u.name LIKE '%$search%' OR o.order_number LIKE '%$search%' OR p.name LIKE '%$search%')";
}

$query .= " ORDER BY o.created_at DESC";

// Check if orders table exists, if not create it
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'orders'");
if(mysqli_num_rows($check_table) == 0) {
    // Create orders table
    mysqli_query($conn, "CREATE TABLE orders (
        id INT PRIMARY KEY AUTO_INCREMENT,
        order_number VARCHAR(50) UNIQUE,
        user_id INT,
        product_id INT,
        quantity INT DEFAULT 1,
        total_price DECIMAL(10,2),
        status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
        shipping_address TEXT,
        phone VARCHAR(20),
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )");
}

$orders = mysqli_query($conn, $query);

// Get statistics
$total_orders_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders");
$total_orders = $total_orders_result ? mysqli_fetch_assoc($total_orders_result)['total'] : 0;

$pending_orders_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='pending'");
$pending_orders = $pending_orders_result ? mysqli_fetch_assoc($pending_orders_result)['total'] : 0;

$processing_orders_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='processing'");
$processing_orders = $processing_orders_result ? mysqli_fetch_assoc($processing_orders_result)['total'] : 0;

$completed_orders_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='completed'");
$completed_orders = $completed_orders_result ? mysqli_fetch_assoc($completed_orders_result)['total'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management - TechStore Admin</title>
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
            border-color: #fff;
        }

        /* MAIN LAYOUT */
        main {
            padding-top: 5rem;
            min-height: 100vh;
        }

        .dashboard-container {
            display: grid;
            grid-template-columns: 350px 1fr;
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
            max-width: 1400px;
        }

        /* PAGE HEADER */
        .page-header {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 3rem;
            border-radius: 12px;
            margin-bottom: 3rem;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 400;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
            letter-spacing: 0.5px;
        }

        /* STATS GRID */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 2rem;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-5px);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            opacity: 0.8;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            font-family: 'Playfair Display', serif;
        }

        .stat-label {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* FILTER SECTION */
        .filter-section {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            display: flex;
            gap: 2rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .filter-group label {
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.7);
        }

        .filter-select,
        .filter-input {
            padding: 0.8rem 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 4px;
            color: #fff;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            outline: none;
            transition: all 0.3s ease;
        }

        .filter-select:focus,
        .filter-input:focus {
            border-color: rgba(255, 255, 255, 0.5);
            background: rgba(255, 255, 255, 0.08);
        }

        .filter-btn {
            padding: 0.8rem 2rem;
            background: transparent;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.3s ease;
        }

        .filter-btn:hover {
            background: #fff;
            color: #000;
            border-color: #fff;
        }

        /* ORDERS TABLE */
        .orders-section {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 2rem;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        th {
            padding: 1rem;
            text-align: left;
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.5);
            font-weight: 600;
        }

        td {
            padding: 1.2rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 0.9rem;
        }

        tbody tr {
            transition: all 0.2s ease;
        }

        tbody tr:hover {
            background: rgba(255, 255, 255, 0.03);
        }

        .badge {
            padding: 0.3rem 0.8rem;
            border-radius: 12px;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            font-weight: 500;
            display: inline-block;
        }

        .badge-pending {
            background: rgba(251, 191, 36, 0.2);
            color: #fbbf24;
            border: 1px solid rgba(251, 191, 36, 0.3);
        }

        .badge-processing {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .badge-completed {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .badge-cancelled {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .action-btn {
            padding: 0.5rem 1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 4px;
            color: #fff;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .action-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.4);
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: #000;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 3rem;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            margin-bottom: 2rem;
        }

        .modal-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .modal-body {
            margin-bottom: 2rem;
        }

        .detail-row {
            display: flex;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .detail-label {
            font-weight: 600;
            color: rgba(255, 255, 255, 0.7);
            width: 150px;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        .detail-value {
            flex: 1;
            font-size: 0.9rem;
        }

        .modal-footer {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.2);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #22c55e;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .dashboard-container {
                grid-template-columns: 280px 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            nav {
                padding: 1rem 2rem;
            }

            .dashboard-container {
                grid-template-columns: 1fr;
            }

            .dashboard-sidebar {
                display: none;
            }

            .dashboard-content {
                padding: 2rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 2rem;
            }

            .filter-section {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>

    <header>
        <nav>
            <div class="logo" onclick="location.href='home.php'">TECHSTORE</div>
            <div class="nav-actions">
                <span class="user-badge">👤 <?= htmlspecialchars($user['name']); ?></span>
                <a href="admin.php" class="nav-btn">DASHBOARD</a>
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
                        <li><a href="admin.php"><span>📊</span> Overview</a></li>
                        <li><a href="admin_users.php"><span>👥</span> Users</a></li>
                        <li><a href="admin_products.php"><span>📦</span> Products</a></li>
                        <li><a href="admin_contacts.php"><span>✉️</span> Messages</a></li>
                    </ul>
                </div>

                <div class="sidebar-section">
                    <h3 class="sidebar-title">Management</h3>
                    <ul class="sidebar-menu">
                        <li><a href="admin_orders.php" class="active"><span>🛒</span> Orders</a></li>
                        <li><a href="admin_reports.php"><span>📈</span> Reports</a></li>
                        <li><a href="admin_settings.php"><span>⚙️</span> Settings</a></li>
                    </ul>
                </div>
            </aside>

            <!-- RIGHT CONTENT -->
            <div class="dashboard-content">
                <div class="content-wrapper">
                    
                    <?php if (isset($success_msg)): ?>
                    <div class="alert alert-success">✓ <?= $success_msg; ?></div>
                    <?php endif; ?>

                    <?php if (isset($error_msg)): ?>
                    <div class="alert alert-error">✕ <?= $error_msg; ?></div>
                    <?php endif; ?>

                    <!-- PAGE HEADER -->
                    <div class="page-header">
                        <h1>Order Management</h1>
                        <p>MANAGE AND TRACK CUSTOMER ORDERS</p>
                    </div>

                    <!-- STATISTICS -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">📦</div>
                            <div class="stat-value"><?= $total_orders; ?></div>
                            <div class="stat-label">Total Orders</div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">⏳</div>
                            <div class="stat-value"><?= $pending_orders; ?></div>
                            <div class="stat-label">Pending</div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">🔄</div>
                            <div class="stat-value"><?= $processing_orders; ?></div>
                            <div class="stat-label">Processing</div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">✅</div>
                            <div class="stat-value"><?= $completed_orders; ?></div>
                            <div class="stat-label">Completed</div>
                        </div>
                    </div>

                    <!-- FILTER SECTION -->
                    <form class="filter-section" method="GET">
                        <div class="filter-group">
                            <label>Status:</label>
                            <select name="status" class="filter-select">
                                <option value="all" <?= $status_filter === 'all' ? 'selected' : ''; ?>>All Orders</option>
                                <option value="pending" <?= $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="processing" <?= $status_filter === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                <option value="completed" <?= $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?= $status_filter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>

                        <div class="filter-group">
                            <input type="text" name="search" class="filter-input" placeholder="Search orders..." value="<?= htmlspecialchars($search); ?>">
                        </div>

                        <button type="submit" class="filter-btn">Apply Filter</button>
                    </form>

                    <!-- ORDERS TABLE -->
                    <div class="orders-section">
                        <table>
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($orders && mysqli_num_rows($orders) > 0): ?>
                                    <?php while($order = mysqli_fetch_assoc($orders)): ?>
                                    <tr>
                                        <td>#<?= htmlspecialchars($order['order_number']); ?></td>
                                        <td><?= htmlspecialchars($order['customer_name']); ?></td>
                                        <td><?= htmlspecialchars($order['product_name']); ?></td>
                                        <td>Rp <?= number_format($order['price'], 0, ',', '.'); ?></td>
                                        <td><?= $order['quantity']; ?></td>
                                        <td>Rp <?= number_format($order['total_price'], 0, ',', '.'); ?></td>
                                        <td>
                                            <span class="badge badge-<?= $order['status']; ?>">
                                                <?= strtoupper($order['status']); ?>
                                            </span>
                                        </td>
                                        <td><?= date('d M Y', strtotime($order['created_at'])); ?></td>
                                        <td>
                                            <button class="action-btn" onclick="viewOrder(<?= $order['id']; ?>)">View Details</button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" style="text-align: center; padding: 2rem; color: rgba(255,255,255,0.5);">
                                            No orders found
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- ORDER DETAIL MODAL -->
    <div class="modal" id="orderModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Order Details</h2>
            </div>
            <div class="modal-body" id="orderDetails">
                <!-- Details will be loaded via JavaScript -->
            </div>
            <div class="modal-footer">
                <button class="nav-btn" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>

    <script>
        function viewOrder(orderId) {
            // In a real application, you would fetch order details via AJAX
            // For now, we'll show the modal with a message
            document.getElementById('orderModal').classList.add('active');
            
            // You can implement AJAX call here to fetch full order details
            document.getElementById('orderDetails').innerHTML = `
                <div class="detail-row">
                    <div class="detail-label">Order ID:</div>
                    <div class="detail-value">#${orderId}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Status:</div>
                    <div class="detail-value">
                        <form method="POST" style="display: flex; gap: 1rem; align-items: center;">
                            <input type="hidden" name="order_id" value="${orderId}">
                            <select name="status" class="filter-select" style="width: auto;">
                                <option value="pending">Pending</option>
                                <option value="processing">Processing</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            <button type="submit" name="update_status" class="action-btn">Update</button>
                        </form>
                    </div>
                </div>
                <p style="margin-top: 2rem; color: rgba(255,255,255,0.6); font-size: 0.85rem;">
                    To view full order details including shipping address, implement AJAX functionality.
                </p>
            `;
        }

        function closeModal() {
            document.getElementById('orderModal').classList.remove('active');
        }

        // Close modal when clicking outside
        document.getElementById('orderModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>

</body>
</html>