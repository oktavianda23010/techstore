<?php
include 'koneksi.php';
$success = $error = "";

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Debug: cek koneksi database
    if (!$conn) {
        $error = "Koneksi database gagal: " . mysqli_connect_error();
    } else {
        // Cek apakah email sudah terdaftar
        $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        
        if (mysqli_num_rows($cek) > 0) {
            $error = "Email sudah terdaftar. Silakan gunakan email lain.";
        } else {
            // Insert data ke database dengan error handling
            $query = "INSERT INTO users (name, email, password, created_at) VALUES ('$name', '$email', '$password', NOW())";
            $result = mysqli_query($conn, $query);
            
            if ($result) {
                $success = "Registrasi berhasil! Silakan login untuk melanjutkan.";
            } else {
                $error = "Gagal menyimpan data: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | TechStore Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background Particles */
        body::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveBackground 60s linear infinite;
        }

        @keyframes moveBackground {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .auth-container {
            display: flex;
            width: 1100px;
            height: 700px;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 
                0 50px 100px rgba(0, 0, 0, 0.3),
                0 20px 60px rgba(0, 0, 0, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            position: relative;
            animation: containerEntrance 1.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes containerEntrance {
            from {
                opacity: 0;
                transform: translateY(40px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* LEFT SECTION - FORM */
        .auth-left {
            flex: 1;
            padding: 60px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
            position: relative;
            z-index: 2;
        }

        .logo-small {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 40px;
            background: linear-gradient(135deg, #000 0%, #333 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-text h2 {
            font-size: 36px;
            font-weight: 700;
            color: #0a0a0a;
            letter-spacing: -1.5px;
            margin-bottom: 12px;
            line-height: 1.2;
        }

        .header-text p {
            color: #6b6b6b;
            font-size: 15px;
            font-weight: 400;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        /* INPUT STYLING */
        .input-group {
            margin-bottom: 22px;
            position: relative;
        }

        .input-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #2a2a2a;
            margin-bottom: 10px;
            letter-spacing: 0.3px;
        }

        .input-group input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e8e8e8;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            background: #fafafa;
            color: #0a0a0a;
        }

        .input-group input:focus {
            outline: none;
            border-color: #0a0a0a;
            background: #ffffff;
            box-shadow: 
                0 0 0 4px rgba(0, 0, 0, 0.06),
                0 10px 30px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        .input-group input::placeholder {
            color: #b0b0b0;
        }

        /* PASSWORD STRENGTH INDICATOR */
        .password-strength {
            height: 4px;
            background: #e8e8e8;
            border-radius: 2px;
            margin-top: 8px;
            overflow: hidden;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .password-strength.active {
            opacity: 1;
        }

        .strength-bar {
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, #ff4757, #ffa502, #2ed573);
            transition: width 0.3s ease;
        }

        /* BUTTON */
        .btn-register {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #0a0a0a 0%, #2a2a2a 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            margin-top: 12px;
            position: relative;
            overflow: hidden;
            letter-spacing: 0.5px;
        }

        .btn-register::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s;
        }

        .btn-register:hover::before {
            left: 100%;
        }

        .btn-register:hover {
            background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
            transform: translateY(-3px);
            box-shadow: 
                0 15px 35px rgba(0, 0, 0, 0.25),
                0 5px 15px rgba(0, 0, 0, 0.15);
        }

        .btn-register:active {
            transform: translateY(-1px);
        }

        /* SUCCESS MESSAGE */
        .success-msg {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            color: #15803d;
            padding: 16px 20px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 30px;
            border-left: 4px solid #15803d;
            animation: successSlide 0.6s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 15px rgba(21, 128, 61, 0.1);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn-goto-login {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #15803d 0%, #166534 100%);
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            margin-top: 8px;
        }

        .btn-goto-login:hover {
            background: linear-gradient(135deg, #166534 0%, #14532d 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(21, 128, 61, 0.3);
        }

        @keyframes successSlide {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ERROR MESSAGE */
        .error-msg {
            background: linear-gradient(135deg, #fff5f5 0%, #ffe8e8 100%);
            color: #c92a2a;
            padding: 16px 20px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 30px;
            border-left: 4px solid #c92a2a;
            animation: errorShake 0.5s cubic-bezier(0.36, 0.07, 0.19, 0.97);
            box-shadow: 0 4px 15px rgba(201, 42, 42, 0.1);
        }

        @keyframes errorShake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-8px); }
            20%, 40%, 60%, 80% { transform: translateX(8px); }
        }

        .footer-text {
            margin-top: 30px;
            font-size: 14px;
            text-align: center;
            color: #888;
        }

        .footer-text a {
            color: #0a0a0a;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
        }

        .footer-text a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #0a0a0a;
            transition: width 0.3s ease;
        }

        .footer-text a:hover::after {
            width: 100%;
        }

        /* RIGHT SECTION - VISUAL */
        .auth-right {
            flex: 1.3;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .bg-image {
            position: absolute;
            top: -10%;
            left: -10%;
            width: 120%;
            height: 120%;
            background-image: url('https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            filter: blur(3px) brightness(0.5);
            transform: scale(1.1);
            transition: all 1.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .auth-right:hover .bg-image {
            filter: blur(1px) brightness(0.4);
            transform: scale(1.05) rotate(-1deg);
        }

        /* Gradient Overlay */
        .auth-right::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(
                135deg,
                rgba(0, 0, 0, 0.7) 0%,
                rgba(0, 0, 0, 0.4) 50%,
                rgba(0, 0, 0, 0.7) 100%
            );
            z-index: 1;
        }

        /* Animated Light Effect */
        .auth-right::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(
                circle,
                rgba(255, 255, 255, 0.1) 0%,
                transparent 60%
            );
            animation: rotateLight 20s linear infinite;
            z-index: 1;
        }

        @keyframes rotateLight {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .overlay-content {
            position: relative;
            z-index: 2;
            color: #fff;
            padding: 50px;
            text-align: center;
            animation: contentFadeIn 1.5s ease-out 0.3s backwards;
        }

        @keyframes contentFadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-brand {
            font-size: 56px;
            font-weight: 800;
            letter-spacing: -3px;
            margin-bottom: 20px;
            text-transform: uppercase;
            background: linear-gradient(135deg, #ffffff 0%, #cccccc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            filter: drop-shadow(0 5px 15px rgba(255, 255, 255, 0.2));
        }

        .brand-subtitle {
            font-size: 14px;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 50px;
            font-weight: 300;
        }

        .benefits-list {
            list-style: none;
            text-align: left;
            display: inline-block;
            margin-top: 40px;
        }

        .benefits-list li {
            font-size: 16px;
            margin-bottom: 20px;
            font-weight: 400;
            display: flex;
            align-items: flex-start;
            opacity: 0;
            animation: featureSlideIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            letter-spacing: 0.5px;
            color: rgba(255, 255, 255, 0.95);
        }

        .benefits-list li:nth-child(1) { animation-delay: 0.8s; }
        .benefits-list li:nth-child(2) { animation-delay: 1.0s; }
        .benefits-list li:nth-child(3) { animation-delay: 1.2s; }
        .benefits-list li:nth-child(4) { animation-delay: 1.4s; }

        @keyframes featureSlideIn {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .benefits-list li .icon {
            width: 24px;
            height: 24px;
            margin-right: 14px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
        }

        /* Decorative Elements */
        .deco-circle {
            position: absolute;
            width: 400px;
            height: 400px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1;
            animation: pulse 4s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.3; }
            50% { transform: translate(-50%, -50%) scale(1.1); opacity: 0.1; }
        }

        /* RESPONSIVE */
        @media (max-width: 950px) {
            .auth-container {
                width: 95%;
                height: auto;
                flex-direction: column;
            }
            .auth-right {
                display: none;
            }
            .auth-left {
                padding: 50px 35px;
            }
            .header-text h2 {
                font-size: 30px;
            }
        }

        @media (max-width: 480px) {
            .auth-left {
                padding: 40px 25px;
            }
            .header-text h2 {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="auth-left">
        <div class="logo-small">TECHSTORE</div>
        
        <div class="header-text">
            <h2>Create Account</h2>
            <p>Join our exclusive community and experience premium quality.</p>
        </div>

        <?php if ($success): ?>
            <div class="success-msg">
                <?= $success ?>
                <a href="login.php" class="btn-goto-login">Go to Login</a>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error-msg"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" style="<?= $success ? 'display:none;' : '' ?>">
            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="John Doe" required>
            </div>
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="john@example.com" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" id="password" placeholder="Create a strong password" required minlength="6">
                <div class="password-strength" id="strengthBar">
                    <div class="strength-bar"></div>
                </div>
            </div>
            <button type="submit" name="register" class="btn-register">Create Account</button>
        </form>

        <p class="footer-text" style="<?= $success ? 'display:none;' : '' ?>">
            Already have an account? <a href="login.php">Sign in</a>
        </p>
    </div>

    <div class="auth-right">
        <div class="bg-image"></div>
        <div class="deco-circle"></div>
        <div class="overlay-content">
            <h1 class="logo-brand">TechStore</h1>
            <p class="brand-subtitle">Join The Premium</p>
            <ul class="benefits-list">
                <li>
                    <span class="icon">✓</span>
                    <span>Exclusive access to premium products</span>
                </li>
                <li>
                    <span class="icon">✓</span>
                    <span>Priority customer support 24/7</span>
                </li>
                <li>
                    <span class="icon">✓</span>
                    <span>Special member-only discounts</span>
                </li>
                <li>
                    <span class="icon">✓</span>
                    <span>Free shipping on all orders</span>
                </li>
            </ul>
        </div>
    </div>
</div>

<script>
// Password Strength Indicator
const passwordInput = document.getElementById('password');
const strengthBar = document.getElementById('strengthBar');

if (passwordInput) {
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        const bar = strengthBar.querySelector('.strength-bar');
        
        if (password.length === 0) {
            strengthBar.classList.remove('active');
            bar.style.width = '0%';
            return;
        }
        
        strengthBar.classList.add('active');
        
        let strength = 0;
        if (password.length >= 6) strength += 25;
        if (password.length >= 10) strength += 25;
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 25;
        if (/[0-9]/.test(password) && /[^a-zA-Z0-9]/.test(password)) strength += 25;
        
        bar.style.width = strength + '%';
    });
}
</script>

</body>
</html>