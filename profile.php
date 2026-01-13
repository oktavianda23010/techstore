<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - TechStore</title>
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
        
        /* MAIN CONTENT */
        main {
            padding-top: 5rem;
            min-height: 100vh;
        }
        
        /* PROFILE HERO */
        .profile-hero {
            padding: 4rem 4rem 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .profile-hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 400;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
        }
        
        .profile-hero p {
            color: #666;
            font-size: 0.95rem;
            letter-spacing: 1px;
        }
        
        /* CONTAINER */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 4rem 4rem;
        }
        
        .profile-grid {
            display: grid;
            grid-template-columns: 400px 1fr;
            gap: 3rem;
        }
        
        /* CARD */
        .card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 3rem;
            margin-bottom: 2rem;
        }
        
        .card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 400;
            letter-spacing: 1px;
            margin-bottom: 2rem;
        }
        
        /* PROFILE CARD */
        .profile-card {
            text-align: center;
            position: sticky;
            top: 100px;
        }
        
        .profile-image-container {
            margin-bottom: 2rem;
            position: relative;
        }
        
        .profile-image {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(255, 255, 255, 0.2);
            margin: 0 auto 2rem;
            display: block;
        }
        
        .profile-card h2 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        
        .profile-card .email {
            color: #666;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            margin-bottom: 2rem;
        }
        
        .profile-card .role-badge {
            display: inline-block;
            padding: 0.5rem 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 2rem;
        }
        
        /* FORM */
        .form-section {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
            font-weight: 500;
        }
        
        .form-group input,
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
        .form-group textarea:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.05);
        }
        
        .form-group input[type="file"] {
            padding: 0.8rem;
            cursor: pointer;
        }
        
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        
        /* BUTTONS */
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
            position: relative;
            overflow: hidden;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: #fff;
            transition: left 0.4s ease;
            z-index: -1;
        }
        
        .btn:hover::before {
            left: 0;
        }
        
        .btn:hover {
            color: #000;
        }
        
        .btn-danger {
            border-color: #dc3545;
            color: #dc3545;
        }
        
        .btn-danger::before {
            background: #dc3545;
        }
        
        .btn-danger:hover {
            color: #fff;
        }
        
        .btn-full {
            width: 100%;
        }
        
        /* DIVIDER */
        .divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 3rem 0;
        }
        
        /* FOOTER */
        footer {
            background: #000;
            padding: 3rem 2rem;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        footer p {
            color: #666;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }
        
        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
            
            .profile-card {
                position: relative;
                top: 0;
            }
        }
        
        @media (max-width: 768px) {
            nav {
                padding: 1rem 2rem;
            }
            
            nav ul {
                gap: 1.5rem;
            }
            
            .container,
            .profile-hero {
                padding-left: 2rem;
                padding-right: 2rem;
            }
            
            .card {
                padding: 2rem;
            }
            
            .grid-2 {
                grid-template-columns: 1fr;
            }
            
            .profile-hero h1 {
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
                <?php if ($user['role'] === 'admin'): ?>
                <a href="admin.php" class="nav-btn">ADMIN</a>
                <?php endif; ?>
                <a href="logout.php" class="nav-btn">LOGOUT</a>
            </div>
        </nav>
    </header>

    <main>
        <div class="profile-hero">
            <h1>My Profile</h1>
            <p>MANAGE YOUR ACCOUNT SETTINGS</p>
        </div>

        <div class="container">
            <div class="profile-grid">
                <!-- LEFT SIDEBAR - PROFILE CARD -->
                <div>
                    <div class="card profile-card">
                        <div class="profile-image-container">
                            <img src="uploads/profile/<?= htmlspecialchars($user['photo']); ?>" alt="Profile" class="profile-image">
                        </div>
                        <h2><?= htmlspecialchars($user['name']); ?></h2>
                        <p class="email"><?= htmlspecialchars($user['email']); ?></p>
                        <div class="role-badge"><?= strtoupper(htmlspecialchars($user['role'])); ?></div>
                        
                        <div class="divider"></div>
                        
                        <form action="update_photo.php" method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label>Update Profile Photo</label>
                                <input type="file" name="photo" accept="image/*" required>
                            </div>
                            <button type="submit" class="btn btn-full">Update Photo</button>
                        </form>
                    </div>
                </div>

                <!-- RIGHT CONTENT - FORMS -->
                <div class="form-section">
                    <!-- PROFILE INFORMATION -->
                    <div class="card">
                        <h2>Profile Information</h2>
                        <form action="update_profile.php" method="POST">
                            <div class="grid-2">
                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="Enter phone number">
                                </div>
                                <div class="form-group">
                                    <label>Address</label>
                                    <input type="text" name="address" value="<?= htmlspecialchars($user['address'] ?? ''); ?>" placeholder="Enter address">
                                </div>
                            </div>
                            <button type="submit" class="btn">Save Changes</button>
                        </form>
                    </div>

                    <!-- CHANGE PASSWORD -->
                    <div class="card">
                        <h2>Change Password</h2>
                        <form action="change_password.php" method="POST">
                            <div class="form-group">
                                <label>Current Password</label>
                                <input type="password" name="old_password" required placeholder="Enter current password">
                            </div>
                            
                            <div class="grid-2">
                                <div class="form-group">
                                    <label>New Password</label>
                                    <input type="password" name="new_password" required placeholder="Enter new password">
                                </div>
                                <div class="form-group">
                                    <label>Confirm Password</label>
                                    <input type="password" name="confirm_password" required placeholder="Confirm new password">
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-danger">Change Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 TECHSTORE. ALL RIGHTS RESERVED.</p>
    </footer>

</body>

</html>