<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: /techstore/login.php");
    exit;
}

include 'koneksi.php';

$username = $_SESSION['user']['name'];
$email    = $_SESSION['user']['email'];
$role     = $_SESSION['user']['role'] ?? 'user';
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

/* ==========================
   CEK LOGIN
========================== */
$isLogin = isset($_SESSION['login']);

$username = '';
$email = '';
$role = 'user';

if ($isLogin && isset($_SESSION['user'])) {
    $username = $_SESSION['user']['name'] ?? '';
    $email    = $_SESSION['user']['email'] ?? '';
    $role     = $_SESSION['user']['role'] ?? 'user';
}

/* ==========================
   QUERY DATABASE
========================== */
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 3");
if (!$products) {
    die("Query Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore - Premium Camera Excellence</title>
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
            scroll-behavior: smooth;
        }

        /* HEADER */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        header.scrolled {
            background: rgba(0, 0, 0, 0.95);
            padding: 0.5rem 0;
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
            color: #fff;
            font-weight: 500;
            font-size: 0.9rem;
            margin-right: 1rem;
        }

        button {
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
        }

        button:hover {
            background: #fff;
            color: #000;
            border-color: #fff;
        }

        .login-btn {
            background: #fff;
            color: #000;
        }

        .login-btn:hover {
            background: transparent;
            color: #fff;
        }

        /* SECTIONS */
        section {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            scroll-snap-align: start;
        }

        main {
            scroll-snap-type: y mandatory;
            overflow-y: scroll;
            height: 100vh;
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.6)), 
                        url('https://images.unsplash.com/photo-1606980720616-e33a33e89e4a?w=1920') center/cover;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at center, transparent 0%, rgba(0,0,0,0.5) 100%);
        }

        .hero-content {
            text-align: center;
            z-index: 2;
            max-width: 900px;
            padding: 2rem;
            animation: fadeInUp 1s ease;
        }

        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 5rem;
            font-weight: 400;
            margin-bottom: 1.5rem;
            letter-spacing: 3px;
            line-height: 1.2;
        }

        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 3rem;
            font-weight: 300;
            letter-spacing: 2px;
            opacity: 0.9;
        }

        .btn {
            display: inline-block;
            padding: 1rem 3rem;
            background: transparent;
            color: #fff;
            text-decoration: none;
            border: 1px solid #fff;
            letter-spacing: 2px;
            font-size: 0.85rem;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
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

        .scroll-indicator {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 2s infinite;
        }

        .scroll-indicator span {
            display: block;
            width: 20px;
            height: 30px;
            border: 2px solid #fff;
            border-radius: 20px;
            position: relative;
        }

        .scroll-indicator span::before {
            content: '';
            position: absolute;
            top: 5px;
            left: 50%;
            transform: translateX(-50%);
            width: 4px;
            height: 8px;
            background: #fff;
            border-radius: 2px;
            animation: scroll 2s infinite;
        }

        /* CRAFTSMANSHIP SECTION */
        .craftsmanship {
            background: #0a0a0a;
            padding: 0 4rem;
        }

        .craft-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6rem;
            max-width: 1400px;
            align-items: center;
        }

        .craft-image {
            position: relative;
            overflow: hidden;
            border-radius: 4px;
        }

        .craft-image img {
            width: 100%;
            height: 600px;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .craft-image:hover img {
            transform: scale(1.05);
        }

        .craft-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            margin-bottom: 2rem;
            font-weight: 400;
            letter-spacing: 2px;
        }

        .craft-content p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #999;
            margin-bottom: 1.5rem;
            font-weight: 300;
        }

        .craft-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 3rem;
        }

        .feature-item {
            padding: 1.5rem;
            border: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }

        .feature-item:hover {
            border-color: rgba(255,255,255,0.3);
            background: rgba(255,255,255,0.02);
        }

        .feature-item h3 {
            font-size: 1rem;
            margin-bottom: 0.5rem;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .feature-item p {
            font-size: 0.9rem;
            color: #666;
        }

        /* PRODUCTS SECTION */
        .products-section {
            background: #000;
            padding: 0 4rem;
        }

        .products-container {
            max-width: 1400px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 400;
            letter-spacing: 2px;
            margin-bottom: 1rem;
        }

        .section-title p {
            color: #666;
            font-size: 1rem;
            letter-spacing: 1px;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .product-card {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.05);
            overflow: hidden;
            transition: all 0.5s ease;
            position: relative;
            cursor: pointer;
        }

        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.05), transparent);
            transition: left 0.6s ease;
        }

        .product-card:hover::before {
            left: 100%;
        }

        .product-card:hover {
            transform: translateY(-10px);
            border-color: rgba(255,255,255,0.15);
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
        }

        .product-image {
            position: relative;
            overflow: hidden;
            height: 350px;
            background: #0a0a0a;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
        }

        .product-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255,255,255,0.95);
            color: #000;
            padding: 0.4rem 1rem;
            font-size: 0.75rem;
            letter-spacing: 1px;
            font-weight: 600;
            z-index: 2;
        }

        .product-info {
            padding: 2rem;
        }

        .product-info h3 {
            font-size: 1.3rem;
            margin-bottom: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .product-info p {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            min-height: 60px;
        }

        .product-price {
            font-size: 1.4rem;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .view-all {
            text-align: center;
            margin-top: 4rem;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateX(-50%) translateY(0);
            }
            40% {
                transform: translateX(-50%) translateY(-10px);
            }
            60% {
                transform: translateX(-50%) translateY(-5px);
            }
        }

        @keyframes scroll {
            0% {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
            100% {
                opacity: 0;
                transform: translateX(-50%) translateY(15px);
            }
        }

        /* FOOTER */
        footer {
            background: #000;
            padding: 2rem;
            text-align: center;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        footer p {
            color: #666;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }
    </style>
</head>

<body>

<header id="header">
    <nav>
        <div class="logo">TECHSTORE</div>
        <ul>
            <li><a href="index.php">HOME</a></li>
            <li><a href="products.php">PRODUCTS</a></li>
            <li><a href="about.html">ABOUT</a></li>
            <li><a href="contact.php">CONTACT</a></li>
        </ul>

        <div class="nav-actions">
            <?php if (!$isLogin): ?>
                <button class="login-btn" onclick="location.href='login.php'">LOGIN</button>
            <?php else: ?>
                <span class="user-info">Hi, <?= htmlspecialchars($username); ?></span>
                <button onclick="location.href='profile.php'">PROFILE</button>
                <?php if ($role === 'admin'): ?>
                    <button onclick="location.href='admin.php'">ADMIN</button>
                <?php endif; ?>
                <button onclick="location.href='logout.php'">LOGOUT</button>
            <?php endif; ?>
        </div>
    </nav>
</header>

<main>
    <!-- SECTION 1: HERO -->
    <section class="hero">
        <div class="hero-content">
            <h1>The Art of Vision</h1>
            <p>PRECISION ENGINEERED CAMERA SYSTEMS</p>
            <a href="products.php" class="btn">DISCOVER COLLECTION</a>
        </div>
        <div class="scroll-indicator">
            <span></span>
        </div>
    </section>

    <!-- SECTION 2: CRAFTSMANSHIP -->
    <section class="craftsmanship">
        <div class="craft-container">
            <div class="craft-image">
                <img src="foto/Leica_Q3-43.jpg" alt="Craftsmanship">
            </div>
            <div class="craft-content">
                <h2>Timeless Craftsmanship</h2>
                <p>Each camera is a masterpiece of engineering excellence, combining decades of optical innovation with modern digital precision.</p>
                <p>Our commitment to perfection ensures every detail is meticulously crafted for photographers who demand the absolute best.</p>
                
                <div class="craft-features">
                    <div class="feature-item">
                        <h3>PRECISION OPTICS</h3>
                        <p>Legendary lens quality</p>
                    </div>
                    <div class="feature-item">
                        <h3>HERITAGE</h3>
                        <p>100+ years of excellence</p>
                    </div>
                    <div class="feature-item">
                        <h3>INNOVATION</h3>
                        <p>Cutting-edge technology</p>
                    </div>
                    <div class="feature-item">
                        <h3>EXCLUSIVITY</h3>
                        <p>Limited production</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: FEATURED PRODUCTS -->
    <section class="products-section">
        <div class="products-container">
            <div class="section-title">
                <h2>Featured Collection</h2>
                <p>EXCEPTIONAL INSTRUMENTS FOR VISUAL ARTISTRY</p>
            </div>

            <?php if (mysqli_num_rows($products) == 0): ?>
                <p style="text-align:center;color:#666;">No products available at the moment.</p>
            <?php else: ?>
                <div class="products-grid">
                    <?php while ($p = mysqli_fetch_assoc($products)): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <?php if (!empty($p['badge'])): ?>
                                    <div class="product-badge"><?= htmlspecialchars($p['badge']); ?></div>
                                <?php endif; ?>
                                <img src="<?= htmlspecialchars($p['image']); ?>" alt="<?= htmlspecialchars($p['name']); ?>">
                            </div>
                            <div class="product-info">
                                <h3><?= htmlspecialchars($p['name']); ?></h3>
                                <p><?= htmlspecialchars($p['description']); ?></p>
                                <div class="product-price">Rp <?= number_format($p['price'], 0, ',', '.'); ?></div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>

            <div class="view-all">
                <a href="products.php" class="btn">VIEW ALL PRODUCTS</a>
            </div>
        </div>
    </section>
</main>

<footer>
    <p>&copy; 2025 TECHSTORE. ALL RIGHTS RESERVED.</p>
</footer>

<script>
    // Header scroll effect
    window.addEventListener('scroll', function() {
        const header = document.getElementById('header');
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
</script>

</body>
</html>