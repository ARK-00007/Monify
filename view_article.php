<?php
session_start();
require 'db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT * FROM articles WHERE article_id = ? AND status = 'published'");
$stmt->bind_param("i", $id);
$stmt->execute();
$article = $stmt->get_result()->fetch_assoc();

if (!$article) {
    header("Location: articles.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['title']) ?> - Monifyy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Green Reading Progress Bar at Top -->
<div id="readingProgress" style="position:fixed; top:0; left:0; height:4px; background:#109c3d; width:0%; z-index:999;"></div>

<?php include 'header.php'; ?>

<article class="reader-box">
    <span class="badge"><?= htmlspecialchars($article['category']) ?></span>
    <h1 style="font-size:30px; margin:8px 0; color:#132a1c;"><?= htmlspecialchars($article['title']) ?></h1>
    <div class="article-meta">
        <span>&#128197; Published on <?= date("M d, Y", strtotime($article['created_at'])) ?></span>
        <span>&#9201; <?= htmlspecialchars($article['read_time']) ?></span>
    </div>

    <img src="<?= htmlspecialchars($article['image']) ?>" alt="<?= htmlspecialchars($article['title']) ?>">

    <div class="reader-content"><?= htmlspecialchars($article['content']) ?></div>
</article>

<script src="script.js"></script>
</body>
</html>