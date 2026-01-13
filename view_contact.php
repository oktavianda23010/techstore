<?php
session_start();
include 'koneksi.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['login']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: home.php");
    exit;
}

$contact_id = $_GET['id'] ?? 0;

// Get contact data
$query = mysqli_query($conn, "SELECT * FROM contacts WHERE id = $contact_id");
$contact = mysqli_fetch_assoc($query);

if (!$contact) {
    header("Location: admin.php?section=contacts");
    exit;
}

// Mark as read
if ($contact['status'] === 'new') {
    mysqli_query($conn, "UPDATE contacts SET status = 'read' WHERE id = $contact_id");
    $contact['status'] = 'read';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Message - TechStore Admin</title>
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
        }

        header {
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1.5rem 2rem;
        }

        nav {
            max-width: 1600px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 2px;
            font-family: 'Playfair Display', serif;
        }

        .nav-btn {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            padding: 0.6rem 1.5rem;
            text-decoration: none;
            font-size: 0.85rem;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .nav-btn:hover {
            background: #fff;
            color: #000;
        }

        .container {
            max-width: 900px;
            margin: 3rem auto;
            padding: 0 2rem;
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

        .card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 3rem;
        }

        .message-header {
            padding-bottom: 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 2rem;
        }

        .message-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .meta-item label {
            display: block;
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 0.5rem;
        }

        .meta-item value {
            font-size: 1rem;
            color: #fff;
        }

        .badge {
            display: inline-block;
            padding: 0.4rem 1rem;
            font-size: 0.7rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            border-radius: 2px;
            font-weight: 600;
        }

        .badge-new {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
        }

        .badge-read {
            background: rgba(156, 163, 175, 0.2);
            color: #9ca3af;
        }

        .message-body {
            margin-top: 2rem;
        }

        .message-body h3 {
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 1rem;
        }

        .message-body p {
            line-height: 1.8;
            color: #fff;
            font-size: 1rem;
        }

        .actions {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            gap: 1rem;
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
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: #fff;
            color: #000;
        }

        .btn-danger {
            border-color: #ef4444;
            color: #ef4444;
        }

        .btn-danger:hover {
            background: #ef4444;
            color: #fff;
        }
    </style>
</head>

<body>

    <header>
        <nav>
            <div class="logo">TECHSTORE ADMIN</div>
            <a href="admin.php?section=contacts" class="nav-btn">← Back to Messages</a>
        </nav>
    </header>

    <div class="container">
        <div class="page-header">
            <h1>Contact Message</h1>
            <p>Message details</p>
        </div>

        <div class="card">
            <div class="message-header">
                <div class="message-meta">
                    <div class="meta-item">
                        <label>From</label>
                        <value><?= htmlspecialchars($contact['name']); ?></value>
                    </div>
                    <div class="meta-item">
                        <label>Email</label>
                        <value><a href="mailto:<?= htmlspecialchars($contact['email']); ?>" style="color: #3b82f6;"><?= htmlspecialchars($contact['email']); ?></a></value>
                    </div>
                    <div class="meta-item">
                        <label>Phone</label>
                        <value><?= htmlspecialchars($contact['phone'] ?? '-'); ?></value>
                    </div>
                    <div class="meta-item">
                        <label>Date</label>
                        <value><?= date('M d, Y H:i', strtotime($contact['created_at'])); ?></value>
                    </div>
                </div>
                
                <div class="meta-item">
                    <label>Subject</label>
                    <h2 style="font-size: 1.5rem; margin-top: 0.5rem; margin-bottom: 1rem;"><?= htmlspecialchars($contact['subject']); ?></h2>
                    <span class="badge badge-<?= $contact['status']; ?>">
                        <?= strtoupper($contact['status']); ?>
                    </span>
                </div>
            </div>

            <div class="message-body">
                <h3>Message</h3>
                <p><?= nl2br(htmlspecialchars($contact['message'])); ?></p>
            </div>

            <div class="actions">
                <a href="admin.php?section=contacts" class="btn">Back to List</a>
                <a href="delete_contact.php?id=<?= $contact['id']; ?>" 
                   class="btn btn-danger" 
                   onclick="return confirm('Delete this message?')">Delete Message</a>
            </div>
        </div>
    </div>

</body>

</html>