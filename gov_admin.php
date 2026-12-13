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
    header("Location: gov_insights.php");
    exit;
}

// Handle Add or Update Policy
if (isset($_POST['save_policy']) && !empty($_SESSION['is_admin'])) {
    $policy_id = intval($_POST['policy_id']);
    $topic = trim($_POST['topic']);
    $ministry_tag = trim($_POST['ministry_tag']);
    $title = trim($_POST['title']);
    $summary = trim($_POST['summary']);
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
        $image_path = "https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=700&q=80";
    }

    if ($policy_id > 0) {
        // Update existing policy
        $stmt = $conn->prepare("UPDATE gov_policies SET topic=?, ministry_tag=?, title=?, summary=?, content=?, image=? WHERE policy_id=?");
        $stmt->bind_param("ssssssi", $topic, $ministry_tag, $title, $summary, $content, $image_path, $policy_id);
        $stmt->execute();
        $message = "Policy updated successfully!";
    } else {
        // Insert new policy
        $stmt = $conn->prepare("INSERT INTO gov_policies (topic, ministry_tag, title, summary, content, image, status) VALUES (?, ?, ?, ?, ?, ?, 'published')");
        $stmt->bind_param("ssssss", $topic, $ministry_tag, $title, $summary, $content, $image_path);
        $stmt->execute();
        $message = "New Government Policy published successfully!";
    }
}

// Handle Delete Policy
if (isset($_GET['delete']) && !empty($_SESSION['is_admin'])) {
    $del_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM gov_policies WHERE policy_id = ?");
    $stmt->bind_param("i", $del_id);
    if ($stmt->execute()) {
        $message = "Policy removed permanently.";
    }
}

// Load policy for editing if ?edit=ID is clicked
$edit_data = null;
if (isset($_GET['edit']) && !empty($_SESSION['is_admin'])) {
    $edit_id = intval($_GET['edit']);
    $res_edit = $conn->query("SELECT * FROM gov_policies WHERE policy_id = $edit_id");
    $edit_data = $res_edit->fetch_assoc();
}

$all_policies = $conn->query("SELECT * FROM gov_policies ORDER BY updated_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Government Policy Admin - Monifyy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <a href="gov_insights.php" class="brand">Monifyy <span style="font-size:14px; color:#556b5d;">Gov Admin</span></a>
    <div class="nav-links">
        <a href="gov_insights.php">View Live Insights Page</a>
        <a href="admin.php">Articles Admin</a>
        <?php if (!empty($_SESSION['is_admin'])): ?>
            <a href="gov_admin.php?logout=1" class="btn-danger">Logout</a>
        <?php endif; ?>
    </div>
</nav>

<div class="admin-container">
    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if (empty($_SESSION['is_admin'])): ?>
        <div class="admin-card" style="max-width:420px; margin:60px auto;">
            <h2>Gov Insights Admin Login</h2>
            <p style="font-size:13.5px; color:#556b5d; margin-bottom:15px;">
                Log in to add, edit, or remove government budget &amp; policy insights.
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
        <!-- Add / Edit Form -->
        <div class="admin-card">
            <h2><?= $edit_data ? 'Edit Government Policy #' . $edit_data['policy_id'] : '+ Add New Government Policy Insight' ?></h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="policy_id" value="<?= $edit_data ? $edit_data['policy_id'] : 0 ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label>Policy / Insight Title *</label>
                        <input type="text" name="title" required
                               value="<?= $edit_data ? htmlspecialchars($edit_data['title']) : '' ?>"
                               placeholder="e.g., Tax Policy and Financial Transparency">
                    </div>

                    <div class="form-group">
                        <label>Sidebar Topic Group *</label>
                        <input type="text" name="topic" list="topicSuggestions" required
                               value="<?= $edit_data ? htmlspecialchars($edit_data['topic']) : '' ?>"
                               placeholder="Choose or type a new topic">
                        <datalist id="topicSuggestions">
                            <option value="Tax Policy & Transparency">
                            <option value="Budget Accountability">
                            <option value="Health & Nutrition">
                            <option value="Union & Sector Budgets">
                            <option value="Welfare & Subsidies">
                        </datalist>
                    </div>

                    <div class="form-group">
                        <label>Ministry / Department Badge *</label>
                        <input type="text" name="ministry_tag" required
                               value="<?= $edit_data ? htmlspecialchars($edit_data['ministry_tag']) : 'Ministry of Finance' ?>">
                    </div>

                    <div class="form-group">
                        <label>Upload Banner Image (from PC)</label>
                        <input type="file" id="govImageFile" name="image_file" accept="image/*">
                    </div>

                    <div class="form-group">
                        <label>OR Image URL</label>
                        <input type="text" id="govImageUrl" name="image_url"
                               value="<?= $edit_data ? htmlspecialchars($edit_data['image']) : '' ?>"
                               placeholder="https://example.com/banner.jpg">
                    </div>

                    <div class="form-group">
                        <label>Live Banner Preview</label>
                        <img id="govImagePreview"
                             src="<?= $edit_data ? htmlspecialchars($edit_data['image']) : '' ?>"
                             style="<?= $edit_data ? 'display:block;' : 'display:none;' ?> width:140px; height:80px; object-fit:cover; border-radius:8px; border:1px solid #cde6d6;">
                    </div>
                </div>

                <div class="form-group">
                    <label>Short Card Summary (Shown before clicking Read More) *</label>
                    <input type="text" name="summary" maxlength="250" required
                           value="<?= $edit_data ? htmlspecialchars($edit_data['summary']) : '' ?>"
                           placeholder="1-2 sentence overview shown on the insight card...">
                </div>

                <div class="form-group">
                    <label>Full Policy Details (Shown on the separate Read More page) *</label>
                    <textarea name="content" required placeholder="Write the full policy details, schemes, and citizen benefits..."><?= $edit_data ? htmlspecialchars($edit_data['content']) : '' ?></textarea>
                </div>

                <div style="display:flex; gap:12px;">
                    <button type="submit" name="save_policy" class="btn-green">
                        <?= $edit_data ? 'Update Policy' : 'Publish Policy Insight' ?>
                    </button>
                    <?php if ($edit_data): ?>
                        <a href="gov_admin.php" class="btn-outline">Cancel Edit</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Manage All Policies -->
        <div class="admin-card">
            <h2>Manage Government Policies (<?= $all_policies->num_rows ?>)</h2>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Sidebar Topic</th>
                        <th>Ministry</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $all_policies->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $row['policy_id'] ?></td>
                            <td><strong><?= htmlspecialchars($row['title']) ?></strong></td>
                            <td><span class="badge"><?= htmlspecialchars($row['topic']) ?></span></td>
                            <td><?= htmlspecialchars($row['ministry_tag']) ?></td>
                            <td style="display:flex; gap:8px;">
                                <a href="gov_admin.php?edit=<?= $row['policy_id'] ?>" class="btn-outline" style="padding:5px 10px; border-radius:6px; font-size:12.5px;">Edit</a>
                                <a href="gov_admin.php?delete=<?= $row['policy_id'] ?>"
                                   class="btn-danger"
                                   onclick="return confirm('Delete this policy permanently?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script src="gov_script.js"></script>
</body>
</html>