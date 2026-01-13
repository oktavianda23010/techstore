<?php
session_start();
include 'koneksi.php';

// Cek login dan role admin
if (!isset($_SESSION['login']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$success_msg = '';
$error_msg = '';

// Handle profile update
if (isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $user_id = $user['id'];
    
    // Check if email already exists for other users
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' AND id!='$user_id'");
    if (mysqli_num_rows($check) > 0) {
        $error_msg = "Email already exists!";
    } else {
        $update = mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE id='$user_id'");
        if ($update) {
            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['email'] = $email;
            $user = $_SESSION['user'];
            $success_msg = "Profile updated successfully!";
        } else {
            $error_msg = "Failed to update profile!";
        }
    }
}

// Handle password change
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $user_id = $user['id'];
    
    // Verify current password
    $check_user = mysqli_query($conn, "SELECT password FROM users WHERE id='$user_id'");
    $user_data = mysqli_fetch_assoc($check_user);
    
    if (!password_verify($current_password, $user_data['password'])) {
        $error_msg = "Current password is incorrect!";
    } elseif ($new_password !== $confirm_password) {
        $error_msg = "New passwords do not match!";
    } elseif (strlen($new_password) < 6) {
        $error_msg = "Password must be at least 6 characters!";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update = mysqli_query($conn, "UPDATE users SET password='$hashed_password' WHERE id='$user_id'");
        if ($update) {
            $success_msg = "Password changed successfully!";
        } else {
            $error_msg = "Failed to change password!";
        }
    }
}

// Handle site settings (you can expand this)
if (isset($_POST['update_site_settings'])) {
    // Add your site settings logic here
    $success_msg = "Site settings updated successfully!";
}

// Get system statistics
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products"))['total'];

// Check if orders table exists
$check_orders = mysqli_query($conn, "SHOW TABLES LIKE 'orders'");
$total_orders = 0;
if (mysqli_num_rows($check_orders) > 0) {
    $orders_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders");
    $total_orders = $orders_result ? mysqli_fetch_assoc($orders_result)['total'] : 0;
}

// Check if contacts table exists
$check_contacts = mysqli_query($conn, "SHOW TABLES LIKE 'contacts'");
$total_contacts = 0;
if (mysqli_num_rows($check_contacts) > 0) {
    $contacts_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM contacts");
    $total_contacts = $contacts_result ? mysqli_fetch_assoc($contacts_result)['total'] : 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - TechStore Admin</title>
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
            background: url('https://images.unsplash.com/photo-1519389950473-47ba0277781c?q=80&w=2070') center/cover;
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

        /* ALERTS */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        /* SETTINGS GRID */
        .settings-grid {
            display: grid;
            gap: 2rem;
        }

        .settings-section {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 2.5rem;
            border-radius: 12px;
        }

        .section-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .section-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 400;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .section-header p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            letter-spacing: 0.5px;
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

        .form-input {
            width: 100%;
            padding: 1rem 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 6px;
            color: #fff;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            outline: none;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }

        .form-input:focus {
            border-color: rgba(255, 255, 255, 0.5);
            background: rgba(255, 255, 255, 0.08);
        }

        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
        }

        .btn-primary {
            padding: 1rem 3rem;
            background: #fff;
            color: #000;
            border: 1px solid #fff;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
        }

        .btn-primary:hover {
            background: transparent;
            color: #fff;
        }

        .btn-secondary {
            padding: 1rem 3rem;
            background: transparent;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            text-decoration: none;
            display: inline-block;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .btn-danger {
            padding: 1rem 3rem;
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
        }

        .btn-danger:hover {
            background: rgba(239, 68, 68, 0.3);
            border-color: rgba(239, 68, 68, 0.5);
        }

        /* SYSTEM INFO */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .info-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
        }

        .info-value {
            font-size: 2rem;
            font-weight: 700;
            font-family: 'Playfair Display', serif;
            margin-bottom: 0.5rem;
        }

        .info-label {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .dashboard-container {
                grid-template-columns: 280px 1fr;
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

            .page-header h1 {
                font-size: 2rem;
            }

            .form-row,
            .info-grid {
                grid-template-columns: 1fr;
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
                        <li><a href="admin_reports.php"><span>📈</span> Reports</a></li>
                        <li><a href="admin_settings.php" class="active"><span>⚙️</span> Settings</a></li>
                    </ul>
                </div>
            </aside>

            <!-- RIGHT CONTENT -->
            <div class="dashboard-content">
                <div class="content-wrapper">
                    
                    <?php if ($success_msg): ?>
                    <div class="alert alert-success">✓ <?= $success_msg; ?></div>
                    <?php endif; ?>

                    <?php if ($error_msg): ?>
                    <div class="alert alert-error">✕ <?= $error_msg; ?></div>
                    <?php endif; ?>

                    <!-- PAGE HEADER -->
                    <div class="page-header">
                        <h1>Settings</h1>
                        <p>MANAGE YOUR ACCOUNT AND SYSTEM PREFERENCES</p>
                    </div>

                    <div class="settings-grid">
                        
                        <!-- PROFILE SETTINGS -->
                        <div class="settings-section">
                            <div class="section-header">
                                <h2>Profile Information</h2>
                                <p>Update your account profile information</p>
                            </div>
                            
                            <form method="POST">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input type="text" name="name" class="form-input" value="<?= htmlspecialchars($user['name']); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Email Address</label>
                                        <input type="email" name="email" class="form-input" value="<?= htmlspecialchars($user['email']); ?>" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Role</label>
                                    <input type="text" class="form-input" value="<?= strtoupper($user['role']); ?>" disabled>
                                </div>

                                <button type="submit" name="update_profile" class="btn-primary">Update Profile</button>
                            </form>
                        </div>

                        <!-- PASSWORD SETTINGS -->
                        <div class="settings-section">
                            <div class="section-header">
                                <h2>Change Password</h2>
                                <p>Ensure your account is using a strong password</p>
                            </div>
                            
                            <form method="POST">
                                <div class="form-group">
                                    <label>Current Password</label>
                                    <input type="password" name="current_password" class="form-input" placeholder="Enter current password" required>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label>New Password</label>
                                        <input type="password" name="new_password" class="form-input" placeholder="Enter new password" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Confirm New Password</label>
                                        <input type="password" name="confirm_password" class="form-input" placeholder="Confirm new password" required>
                                    </div>
                                </div>

                                <button type="submit" name="change_password" class="btn-primary">Change Password</button>
                            </form>
                        </div>

                        <!-- SYSTEM INFORMATION -->
                        <div class="settings-section">
                            <div class="section-header">
                                <h2>System Information</h2>
                                <p>Overview of your TechStore platform</p>
                            </div>
                            
                            <div class="info-grid">
                                <div class="info-card">
                                    <div class="info-value"><?= $total_users; ?></div>
                                    <div class="info-label">Total Users</div>
                                </div>

                                <div class="info-card">
                                    <div class="info-value"><?= $total_products; ?></div>
                                    <div class="info-label">Products</div>
                                </div>

                                <div class="info-card">
                                    <div class="info-value"><?= $total_orders; ?></div>
                                    <div class="info-label">Orders</div>
                                </div>

                                <div class="info-card">
                                    <div class="info-value"><?= $total_contacts; ?></div>
                                    <div class="info-label">Messages</div>
                                </div>
                            </div>
                        </div>

                        <!-- DANGER ZONE -->
                        <div class="settings-section">
                            <div class="section-header">
                                <h2>Danger Zone</h2>
                                <p>Irreversible and destructive actions</p>
                            </div>
                            
                            <div class="form-group">
                                <label>Clear All System Cache</label>
                                <p style="color: rgba(255,255,255,0.5); font-size: 0.85rem; margin: 0.5rem 0 1rem 0;">
                                    This will clear all cached data and may temporarily slow down the system.
                                </p>
                                <button type="button" class="btn-secondary" onclick="alert('Cache clearing functionality can be implemented here')">
                                    Clear Cache
                                </button>
                            </div>

                            <div class="form-group">
                                <label>Export System Data</label>
                                <p style="color: rgba(255,255,255,0.5); font-size: 0.85rem; margin: 0.5rem 0 1rem 0;">
                                    Download a complete backup of your system data.
                                </p>
                                <button type="button" class="btn-secondary" onclick="alert('Data export functionality can be implemented here')">
                                    Export Data
                                </button>
                            </div>

                            <div class="form-group">
                                <label>Delete Test Data</label>
                                <p style="color: rgba(255,255,255,0.5); font-size: 0.85rem; margin: 0.5rem 0 1rem 0;">
                                    Remove all test orders, users, and products. This action cannot be undone.
                                </p>
                                <button type="button" class="btn-danger" onclick="if(confirm('Are you sure? This action cannot be undone!')) alert('Delete functionality can be implemented here')">
                                    Delete Test Data
                                </button>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </main>

</body>
</html>