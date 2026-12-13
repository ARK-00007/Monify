<?php
session_start();
require 'db.php';

$ADMIN_PASSWORD = "monifyy123";
$message = "";

if (isset($_POST['login'])) {
    if ($_POST['password'] === $ADMIN_PASSWORD) {
        $_SESSION['is_admin'] = true;
    } else {
        $message = "Incorrect admin password!";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: articles.php");
    exit;
}

if (isset($_POST['add_article']) && !empty($_SESSION['is_admin'])) {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $read_time = trim($_POST['read_time']);
    $content = trim($_POST['content']);
    $image_path = trim($_POST['image_url']);

    if (!empty($_FILES['image_file']['name'])) {
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }
        $file_name = time() . "_" . basename($_FILES['image_file']['name']);
        $target_file = "uploads/" . $file_name;
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file)) {
            $image_path = $target_file;
        }
    }

    if ($image_path === "") {
        $image_path = "https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?w=600&q=80";
    }

    $stmt = $conn->prepare("INSERT INTO articles (user_id, title, category, read_time, content, image, status) VALUES (1, ?, ?, ?, ?, ?, 'published')");
    $stmt->bind_param("sssss", $title, $category, $read_time, $content, $image_path);

    if ($stmt->execute()) {
        $message = "Article published successfully! It is now live on the Articles page.";
    } else {
        $message = "Error saving article: " . $conn->error;
    }
}

if (isset($_GET['delete']) && !empty($_SESSION['is_admin'])) {
    $del_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM articles WHERE article_id = ?");
    $stmt->bind_param("i", $del_id);
    if ($stmt->execute()) {
        $message = "Article removed permanently.";
    }
}

$all_articles = $conn->query("SELECT * FROM articles ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Monifyy Articles</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <a href="articles.php" class="brand">Monifyy <span style="font-size:14px; color:#556b5d;">Admin</span></a>
    <div class="nav-links">
        <a href="articles.php">View Live Articles Page</a>
        <?php if (!empty($_SESSION['is_admin'])): ?>
            <a href="admin.php?logout=1" class="btn-danger">Logout (Hide Admin)</a>
        <?php endif; ?>
    </div>
</nav>

<div class="admin-container">
    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if (empty($_SESSION['is_admin'])): ?>
        <div class="admin-card" style="max-width:420px; margin:60px auto;">
            <h2>Monifyy Admin Login</h2>
            <p style="font-size:13.5px; color:#556b5d; margin-bottom:15px;">
                Log in to add or remove articles without coding.
            </p>
            <form method="POST">
                <div class="form-group">
                    <label>Admin Password (Default: monifyy123)</label>
                    <input type="password" name="password" required placeholder="Enter password">
                </div>
                <button type="submit" name="login" class="btn-green" style="width:100%;">Access Dashboard</button>
            </form>
        </div>
    <?php else: ?>
        <div class="admin-card">
            <h2>+ Publish a New Article</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Article Title *</label>
                        <input type="text" name="title" required placeholder="e.g., Best SIP Plans for Beginners">
                    </div>

                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category" required>
                            <option value="Personal Loans">Personal Loans</option>
                            <option value="Investing">Investing</option>
                            <option value="Government Budget">Government Budget</option>
                            <option value="Taxes">Taxes</option>
                            <option value="Travel">Travel</option>
                            <option value="Student Loans">Student Loans</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Upload Thumbnail Image (from PC)</label>
                        <input type="file" name="image_file" accept="image/*">
                    </div>

                    <div class="form-group">
                        <label>OR Paste Image URL (Optional)</label>
                        <input type="text" name="image_url" placeholder="https://example.com/image.jpg">
                    </div>

                    <div class="form-group">
                        <label>Estimated Read Time</label>
                        <input type="text" name="read_time" value="5 min read" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Full Article Content *</label>
                    <textarea name="content" required placeholder="Write your full article here..."></textarea>
                </div>

                <button type="submit" name="add_article" class="btn-green">Publish Article Now</button>
            </form>
        </div>

        <div class="admin-card">
            <h2>Manage Existing Articles (<?= $all_articles->num_rows ?>)</h2>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Published Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $all_articles->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $row['article_id'] ?></td>
                            <td><strong><?= htmlspecialchars($row['title']) ?></strong></td>
                            <td><span class="badge"><?= htmlspecialchars($row['category']) ?></span></td>
                            <td><?= date("M d, Y", strtotime($row['created_at'])) ?></td>
                            <td>
                                <a href="admin.php?delete=<?= $row['article_id'] ?>"
                                   class="btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this article?');">
                                   Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

</body>
</html>