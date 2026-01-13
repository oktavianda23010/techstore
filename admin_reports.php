<?php
session_start();
include 'koneksi.php';

// Cek login dan role admin
if (!isset($_SESSION['login']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Get date range filter
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Sales statistics
$sales_query = "SELECT 
    COUNT(*) as total_orders,
    SUM(total_price) as total_revenue,
    AVG(total_price) as avg_order_value
    FROM orders 
    WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'
    AND status != 'cancelled'";
$sales_stats = mysqli_fetch_assoc(mysqli_query($conn, $sales_query));

// Orders by status
$status_query = "SELECT status, COUNT(*) as count FROM orders 
    WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'
    GROUP BY status";
$status_data = mysqli_query($conn, $status_query);

// Top selling products
$top_products = mysqli_query($conn, "SELECT p.name, p.price, COUNT(o.id) as order_count, SUM(o.quantity) as total_sold
    FROM orders o
    JOIN products p ON o.product_id = p.id
    WHERE DATE(o.created_at) BETWEEN '$start_date' AND '$end_date'
    GROUP BY o.product_id
    ORDER BY total_sold DESC
    LIMIT 5");

// User statistics
$user_stats_query = "SELECT 
    COUNT(*) as total_users,
    SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admin_count,
    SUM(CASE WHEN role = 'user' THEN 1 ELSE 0 END) as user_count,
    SUM(CASE WHEN DATE(created_at) BETWEEN '$start_date' AND '$end_date' THEN 1 ELSE 0 END) as new_users
    FROM users";
$user_stats = mysqli_fetch_assoc(mysqli_query($conn, $user_stats_query));

// Recent activity
$recent_activity = mysqli_query($conn, "
    SELECT 'order' as type, o.order_number as reference, u.name as user_name, o.created_at
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE DATE(o.created_at) BETWEEN '$start_date' AND '$end_date'
    UNION ALL
    SELECT 'user' as type, u.email as reference, u.name as user_name, u.created_at
    FROM users u
    WHERE DATE(u.created_at) BETWEEN '$start_date' AND '$end_date'
    UNION ALL
    SELECT 'contact' as type, c.subject as reference, c.name as user_name, c.created_at
    FROM contacts c
    WHERE DATE(c.created_at) BETWEEN '$start_date' AND '$end_date'
    ORDER BY created_at DESC
    LIMIT 10
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - TechStore Admin</title>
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
            background: url('https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=2070') center/cover;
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

        /* DATE FILTER */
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

        /* REPORT SECTIONS */
        .report-section {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
        }

        .section-header {
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 400;
            letter-spacing: 1px;
        }

        .export-btn {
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
            text-decoration: none;
            display: inline-block;
        }

        .export-btn:hover {
            background: #fff;
            color: #000;
            border-color: #fff;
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

        .badge-order {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .badge-user {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .badge-contact {
            background: rgba(168, 85, 247, 0.2);
            color: #a855f7;
            border: 1px solid rgba(168, 85, 247, 0.3);
        }

        .chart-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .chart-box {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 2rem;
            border-radius: 12px;
        }

        .chart-box h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            letter-spacing: 1px;
        }

        .status-list {
            list-style: none;
        }

        .status-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .status-item:last-child {
            border-bottom: none;
        }

        .status-name {
            font-size: 0.9rem;
            text-transform: capitalize;
        }

        .status-count {
            font-weight: 700;
            font-size: 1.2rem;
            font-family: 'Playfair Display', serif;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .dashboard-container {
                grid-template-columns: 280px 1fr;
            }

            .stats-grid,
            .chart-container {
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

            .stats-grid,
            .chart-container {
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
                        <li><a href="admin_orders.php"><span>🛒</span> Orders</a></li>
                        <li><a href="admin_reports.php" class="active"><span>📈</span> Reports</a></li>
                        <li><a href="admin_settings.php"><span>⚙️</span> Settings</a></li>
                    </ul>
                </div>
            </aside>

            <!-- RIGHT CONTENT -->
            <div class="dashboard-content">
                <div class="content-wrapper">
                    
                    <!-- PAGE HEADER -->
                    <div class="page-header">
                        <h1>Reports & Analytics</h1>
                        <p>COMPREHENSIVE BUSINESS INSIGHTS</p>
                    </div>

                    <!-- DATE FILTER -->
                    <form class="filter-section" method="GET">
                        <div class="filter-group">
                            <label>From:</label>
                            <input type="date" name="start_date" class="filter-input" value="<?= $start_date; ?>">
                        </div>

                        <div class="filter-group">
                            <label>To:</label>
                            <input type="date" name="end_date" class="filter-input" value="<?= $end_date; ?>">
                        </div>

                        <button type="submit" class="filter-btn">Generate Report</button>
                        <button type="button" class="filter-btn" onclick="window.print()">📄 Export PDF</button>
                    </form>

                    <!-- SALES STATISTICS -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">💰</div>
                            <div class="stat-value">Rp <?= number_format($sales_stats['total_revenue'] ?? 0, 0, ',', '.'); ?></div>
                            <div class="stat-label">Total Revenue</div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">📦</div>
                            <div class="stat-value"><?= $sales_stats['total_orders'] ?? 0; ?></div>
                            <div class="stat-label">Total Orders</div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">📊</div>
                            <div class="stat-value">Rp <?= number_format($sales_stats['avg_order_value'] ?? 0, 0, ',', '.'); ?></div>
                            <div class="stat-label">Avg Order Value</div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">👥</div>
                            <div class="stat-value"><?= $user_stats['new_users']; ?></div>
                            <div class="stat-label">New Users</div>
                        </div>
                    </div>

                    <!-- CHARTS -->
                    <div class="chart-container">
                        <!-- Orders by Status -->
                        <div class="chart-box">
                            <h3>Orders by Status</h3>
                            <ul class="status-list">
                                <?php while($status = mysqli_fetch_assoc($status_data)): ?>
                                <li class="status-item">
                                    <span class="status-name"><?= ucfirst($status['status']); ?></span>
                                    <span class="status-count"><?= $status['count']; ?></span>
                                </li>
                                <?php endwhile; ?>
                            </ul>
                        </div>

                        <!-- User Statistics -->
                        <div class="chart-box">
                            <h3>User Statistics</h3>
                            <ul class="status-list">
                                <li class="status-item">
                                    <span class="status-name">Total Users</span>
                                    <span class="status-count"><?= $user_stats['total_users']; ?></span>
                                </li>
                                <li class="status-item">
                                    <span class="status-name">Administrators</span>
                                    <span class="status-count"><?= $user_stats['admin_count']; ?></span>
                                </li>
                                <li class="status-item">
                                    <span class="status-name">Regular Users</span>
                                    <span class="status-count"><?= $user_stats['user_count']; ?></span>
                                </li>
                                <li class="status-item">
                                    <span class="status-name">New This Period</span>
                                    <span class="status-count"><?= $user_stats['new_users']; ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- TOP PRODUCTS -->
                    <div class="report-section">
                        <div class="section-header">
                            <h2>Top Selling Products</h2>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Product Name</th>
                                    <th>Price</th>
                                    <th>Orders</th>
                                    <th>Total Sold</th>
                                    <th>Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $rank = 1;
                                if (mysqli_num_rows($top_products) > 0):
                                    while($product = mysqli_fetch_assoc($top_products)): 
                                ?>
                                <tr>
                                    <td><?= $rank++; ?></td>
                                    <td><?= htmlspecialchars($product['name']); ?></td>
                                    <td>Rp <?= number_format($product['price'], 0, ',', '.'); ?></td>
                                    <td><?= $product['order_count']; ?></td>
                                    <td><?= $product['total_sold']; ?> units</td>
                                    <td>Rp <?= number_format($product['price'] * $product['total_sold'], 0, ',', '.'); ?></td>
                                </tr>
                                <?php 
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 2rem; color: rgba(255,255,255,0.5);">
                                        No sales data available for this period
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- RECENT ACTIVITY -->
                    <div class="report-section">
                        <div class="section-header">
                            <h2>Recent Activity</h2>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>User</th>
                                    <th>Reference</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($recent_activity) > 0): ?>
                                    <?php while($activity = mysqli_fetch_assoc($recent_activity)): ?>
                                    <tr>
                                        <td>
                                            <span class="badge badge-<?= $activity['type']; ?>">
                                                <?= strtoupper($activity['type']); ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($activity['user_name']); ?></td>
                                        <td><?= htmlspecialchars($activity['reference']); ?></td>
                                        <td><?= date('d M Y H:i', strtotime($activity['created_at'])); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" style="text-align: center; padding: 2rem; color: rgba(255,255,255,0.5);">
                                            No recent activity in this period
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

</body>
</html>