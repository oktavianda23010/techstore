<?php
session_start();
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
   HANDLE FORM SUBMISSION
========================== */
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $contact_email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';
    
    // Validasi
    if (empty($name) || empty($contact_email) || empty($subject) || empty($message)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Insert ke database
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, phone, subject, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssss", $name, $contact_email, $phone, $subject, $message);
        
        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = 'Failed to send message. Please try again.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore - Contact Us</title>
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
        
        nav ul li a.active {
            font-weight: 500;
        }
        
        nav ul li a.active::after {
            width: 100%;
        }
        
        /* MAIN CONTENT */
        main {
            padding-top: 0;
        }
        
        /* HERO SECTION */
        .contact-hero {
            height: 60vh;
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1423666639041-f56000c27a9a?w=1920') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
        }
        
        .contact-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at center, transparent 0%, rgba(0, 0, 0, 0.6) 100%);
        }
        
        .hero-content {
            z-index: 2;
            max-width: 800px;
            padding: 2rem;
            animation: fadeInUp 1s ease;
        }
        
        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            font-weight: 400;
            margin-bottom: 1rem;
            letter-spacing: 3px;
            line-height: 1.2;
        }
        
        .hero-content p {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.85);
            letter-spacing: 2px;
            font-weight: 300;
            line-height: 1.8;
        }
        
        /* CONTACT SECTION */
        .contact-section {
            max-width: 1400px;
            margin: 0 auto;
            padding: 8rem 4rem;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 6rem;
            align-items: start;
        }
        
        /* CONTACT INFO */
        .contact-info h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            margin-bottom: 1.5rem;
            font-weight: 400;
            letter-spacing: 2px;
        }
        
        .contact-info > p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #999;
            margin-bottom: 3rem;
        }
        
        .contact-details {
            display: flex;
            flex-direction: column;
            gap: 2.5rem;
        }
        
        .contact-item {
            padding-bottom: 2.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .contact-item:last-child {
            border-bottom: none;
        }
        
        .contact-item h3 {
            font-size: 1rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 0.8rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.6);
        }
        
        .contact-item p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #fff;
            font-weight: 300;
        }
        
        /* CONTACT FORM */
        .contact-form-container {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 3rem;
        }
        
        .form-group {
            margin-bottom: 2rem;
        }
        
        .form-group label {
            display: block;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
        }
        
        .form-group input,
        .form-group select,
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
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.05);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 150px;
        }
        
        .form-group select {
            cursor: pointer;
        }
        
        .btn {
            width: 100%;
            padding: 1.2rem;
            background: transparent;
            color: #fff;
            border: 1px solid #fff;
            font-size: 0.85rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            font-weight: 500;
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
        
        /* ALERT MESSAGES */
        .alert {
            padding: 1.2rem;
            margin-bottom: 2rem;
            border-radius: 4px;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
        }
        
        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #22c55e;
        }
        
        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
        }
        
        /* MAP SECTION */
        .map-section {
            background: #0a0a0a;
            padding: 0;
        }
        
        .map-container {
            width: 100%;
            height: 500px;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 1.1rem;
            letter-spacing: 1px;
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
        
        /* ANIMATIONS */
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
        
        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .contact-section {
                grid-template-columns: 1fr;
                gap: 4rem;
            }
            
            .hero-content h1 {
                font-size: 3rem;
            }
        }
        
        @media (max-width: 768px) {
            nav {
                padding: 1rem 2rem;
            }
            
            nav ul {
                gap: 1.5rem;
            }
            
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .contact-section {
                padding: 4rem 2rem;
            }
            
            .contact-form-container {
                padding: 2rem;
            }
            
            .contact-info h2 {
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
                <li><a href="about.html">ABOUT</a></li>
                <li><a href="contact.php" class="active">CONTACT</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- HERO SECTION -->
        <section class="contact-hero">
            <div class="hero-content">
                <h1>Get In Touch</h1>
                <p>WE'RE HERE TO HELP YOU CAPTURE YOUR VISION</p>
            </div>
        </section>

        <!-- CONTACT SECTION -->
        <section class="contact-section">
            <!-- CONTACT INFO -->
            <div class="contact-info">
                <h2>Contact Us</h2>
                <p>Have questions about our cameras or need expert advice? Our team is ready to assist you.</p>
                
                <div class="contact-details">
                    <div class="contact-item">
                        <h3>Visit Our Store</h3>
                        <p>Jl. Photography Excellence No. 123<br>Jakarta, Indonesia 12345</p>
                    </div>
                    
                    <div class="contact-item">
                        <h3>Call Us</h3>
                        <p>+62 21 1234 5678</p>
                    </div>
                    
                    <div class="contact-item">
                        <h3>Email Us</h3>
                        <p>info@techstore.id<br>support@techstore.id</p>
                    </div>
                    
                    <div class="contact-item">
                        <h3>Business Hours</h3>
                        <p>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM<br>Sunday: Closed</p>
                    </div>
                </div>
            </div>

            <!-- CONTACT FORM -->
            <div class="contact-form-container">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        Thank you for your message! We'll get back to you within 24 hours.
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <?= htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Your Name *</label>
                        <input type="text" name="name" required value="<?= $isLogin ? htmlspecialchars($username) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Your Email *</label>
                        <input type="email" name="email" required value="<?= $isLogin ? htmlspecialchars($email) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone">
                    </div>
                    
                    <div class="form-group">
                        <label>Subject *</label>
                        <select name="subject" required>
                            <option value="">Select a subject</option>
                            <option value="Product Inquiry">Product Inquiry</option>
                            <option value="Technical Support">Technical Support</option>
                            <option value="Camera Service">Camera Service</option>
                            <option value="Purchase Consultation">Purchase Consultation</option>
                            <option value="Partnership">Partnership</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Your Message *</label>
                        <textarea name="message" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn">Send Message</button>
                </form>
            </div>
        </section>

        <!-- MAP SECTION -->
        <section class="map-section">
            <div class="map-container">
                <p>[ Map Location ]</p>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 TECHSTORE. ALL RIGHTS RESERVED.</p>
    </footer>

</body>

</html>