<?php
session_start();
require 'db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT * FROM gov_policies WHERE policy_id = ? AND status = 'published'");
$stmt->bind_param("i", $id);
$stmt->execute();
$policy = $stmt->get_result()->fetch_assoc();

if (!$policy) {
    header("Location: gov_insights.php");
    exit;
}

// Fetch related policies for quick navigation at bottom
$other_res = $conn->query("SELECT policy_id, title, topic FROM gov_policies WHERE policy_id != $id AND status = 'published' LIMIT 3");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($policy['title']) ?> - Monifyy Insights</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div id="readingProgress" style="position:fixed; top:0; left:0; height:4px; background:#109c3d; width:0%; z-index:999;"></div>

<nav class="navbar">
    <a href="gov_insights.php" class="brand">Monifyy</a>
    <div class="nav-links">
        <a href="gov_insights.php">&larr; Back to Government Insights</a>
        <?php if (!empty($_SESSION['is_admin'])): ?>
            <a href="gov_admin.php?edit=<?= $policy['policy_id'] ?>" class="btn-outline">Edit This Policy</a>
        <?php endif; ?>
    </div>
</nav>

<article class="reader-box">
    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <span class="badge"><?= htmlspecialchars($policy['topic']) ?></span>
        <span style="font-size:12.5px; color:#556b5d; font-weight:600;"><?= htmlspecialchars($policy['ministry_tag']) ?></span>
    </div>

    <h1 style="font-size:30px; margin:10px 0; color:#132a1c;"><?= htmlspecialchars($policy['title']) ?></h1>
    <div class="article-meta">
        <span>&#128197; Last Updated: <?= date("M d, Y", strtotime($policy['updated_at'])) ?></span>
    </div>

    <img src="<?= htmlspecialchars($policy['image']) ?>" alt="<?= htmlspecialchars($policy['title']) ?>">

    <p style="font-size:16.5px; font-weight:600; color:#0e4f23; background:#eaf8ef; padding:15px; border-radius:10px; margin-bottom:20px;">
        <?= htmlspecialchars($policy['summary']) ?>
    </p>

    <div class="reader-content"><?= htmlspecialchars($policy['content']) ?></div>

    <hr style="margin:35px 0; border:none; border-top:1px solid #dceee2;">

    <h3 style="margin-bottom:14px; color:#132a1c;">Explore More Government Insights</h3>
    <div style="display:flex; gap:12px; flex-wrap:wrap;">
        <?php while ($other = $other_res->fetch_assoc()): ?>
            <a href="view_policy.php?id=<?= $other['policy_id'] ?>" class="btn-outline" style="border-radius:10px;">
                <?= htmlspecialchars($other['title']) ?> &rsaquo;
            </a>
        <?php endwhile; ?>
    </div>
</article>

<script src="gov_script.js"></script>
</body>
</html>