<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: home.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$error = '';

// Get user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$edit_user = $result->fetch_assoc();

if (!$edit_user) {
    header("Location: admin.php?section=users");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $role = $_POST['role'] ?? 'user';
    
    if (!empty($name) && !empty($email)) {
        // Check if email already exists (excluding current user)
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check->bind_param("si", $email, $id);
        $check->execute();
        $check_result = $check->get_result();
        
        if ($check_result->num_rows > 0) {
            $error = 'Email already exists.';
        } else {
            $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=?, address=?, role=? WHERE id=?");
            $stmt->bind_param("sssssi", $name, $email, $phone, $address, $role, $id);
            
            if ($stmt->execute()) {
                header("Location: admin.php?section=users&success=updated");
                exit;
            } else {
                $error = 'Failed to update user.';
            }
            $stmt->close();
        }
    } else {
        $error = 'Name and email are required.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - TechStore Admin</title>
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
            padding: 2rem;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .page-header {
            margin-bottom: 3rem;
        }
        
        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 400;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
        }
        
        .page-header p {
            color: #666;
        }
        
        .back-btn {
            display: inline-block;
            margin-bottom: 2rem;
            color: #fff;
            text-decoration: none;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }
        
        .back-btn:hover {
            color: #666;
        }
        
        .card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 3rem;
        }
        
        .form-group {
            margin-bottom: 2rem;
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
        .form-group select {
            width: 100%;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            padding: 1rem;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.3);
        }
        
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        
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
            font-weight: 500;
        }
        
        .btn:hover {
            background: #fff;
            color: #000;
        }
        
        .alert {
            padding: 1rem;
            margin-bottom: 2rem;
            border-radius: 4px;
        }
        
        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
        }
        
        .info-text {
            font-size: 0.85rem;
            color: #666;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="admin.php?section=users" class="back-btn">← Back to Users</a>
        
        <div class="page-header">
            <h1>Edit User</h1>
            <p>Update user information and permissions</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="card">
            <form method="POST">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($edit_user['name']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($edit_user['email']); ?>" required>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" value="<?= htmlspecialchars($edit_user['phone'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>User Role *</label>
                        <select name="role" required>
                            <option value="user" <?= $edit_user['role'] === 'user' ? 'selected' : ''; ?>>User</option>
                            <option value="admin" <?= $edit_user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="address" value="<?= htmlspecialchars($edit_user['address'] ?? ''); ?>">
                </div>

                <div class="info-text">
                    * User ID: <?= $edit_user['id']; ?> | Registered: <?= date('M d, Y', strtotime($edit_user['created_at'])); ?>
                </div>

                <br><br>
                <button type="submit" class="btn">Update User</button>
            </form>
        </div>
    </div>
</body>
</html>