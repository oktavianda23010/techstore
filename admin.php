<?php
session_start();
include 'koneksi.php';

// Cek login dan role admin
if (!isset($_SESSION['login']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Statistik Dashboard
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products"))['total'];
$total_contacts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM contacts"))['total'];
$new_contacts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM contacts WHERE status='new'"))['total'];

// Ambil data users terbaru
$recent_users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC LIMIT 5");

// Ambil pesan kontak terbaru
$recent_contacts = mysqli_query($conn, "SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TechStore</title>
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

        /* LEFT SIDEBAR - NAVIGATION */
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

        /* RIGHT CONTENT AREA */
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
            max-width: 1200px;
        }

        /* STATS CARDS */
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

        /* WELCOME SECTION */
        .welcome-section {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 3rem;
            border-radius: 12px;
            margin-bottom: 3rem;
            text-align: center;
        }

        .welcome-section h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 400;
            letter-spacing: 2px;
            margin-bottom: 1rem;
        }

        .welcome-section p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
            letter-spacing: 0.5px;
        }

        /* TABLES */
        .table-section {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .table-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 400;
            letter-spacing: 1px;
        }

        .btn-action {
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

        .btn-action:hover {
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

        .badge-admin {
            background: rgba(255, 215, 0, 0.2);
            color: #ffd700;
            border: 1px solid rgba(255, 215, 0, 0.3);
        }

        .badge-user {
            background: rgba(100, 149, 237, 0.2);
            color: #6495ed;
            border: 1px solid rgba(100, 149, 237, 0.3);
        }

        .badge-new {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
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

            nav ul {
                display: none;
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

            .welcome-section h1 {
                font-size: 2rem;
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
                        <li><a href="#" class="active"><span>📊</span> Overview</a></li>
                        <li><a href="admin_users.php"><span>👥</span> Users</a></li>
                        <li><a href="admin_products.php"><span>📦</span> Products</a></li>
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
                    <!-- WELCOME SECTION -->
                    <div class="welcome-section">
                        <h1>Admin Dashboard</h1>
                        <p>MANAGE YOUR TECHSTORE PLATFORM</p>
                    </div>

                    <!-- STATISTICS -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">👥</div>
                            <div class="stat-value"><?= $total_users; ?></div>
                            <div class="stat-label">Total Users</div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">📦</div>
                            <div class="stat-value"><?= $total_products; ?></div>
                            <div class="stat-label">Products</div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">✉️</div>
                            <div class="stat-value"><?= $total_contacts; ?></div>
                            <div class="stat-label">Messages</div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">🔔</div>
                            <div class="stat-value"><?= $new_contacts; ?></div>
                            <div class="stat-label">New Messages</div>
                        </div>
                    </div>

                    <!-- RECENT USERS TABLE -->
                    <div class="table-section">
                        <div class="table-header">
                            <h2>Recent Users</h2>
                            <a href="admin_users.php" class="btn-action">View All</a>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($recent_users)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['name']); ?></td>
                                    <td><?= htmlspecialchars($row['email']); ?></td>
                                    <td>
                                        <span class="badge <?= $row['role'] === 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                                            <?= strtoupper($row['role']); ?>
                                        </span>
                                    </td>
                                    <td><?= date('d M Y', strtotime($row['created_at'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- RECENT CONTACTS TABLE -->
                    <div class="table-section">
                        <div class="table-header">
                            <h2>Recent Messages</h2>
                            <a href="admin_contacts.php" class="btn-action">View All</a>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($recent_contacts)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['name']); ?></td>
                                    <td><?= htmlspecialchars($row['email']); ?></td>
                                    <td><?= htmlspecialchars($row['subject']); ?></td>
                                    <td>
                                        <span class="badge <?= $row['status'] === 'new' ? 'badge-new' : 'badge-user'; ?>">
                                            <?= strtoupper($row['status']); ?>
                                        </span>
                                    </td>
                                    <td><?= date('d M Y', strtotime($row['created_at'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>

</html>