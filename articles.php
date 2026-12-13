<?php
session_start();
require 'db.php';

$sql = "SELECT * FROM articles WHERE status = 'published' ORDER BY created_at DESC";
$result = $conn->query($sql);

$categories = ['Personal Loans', 'Investing', 'Government Budget', 'Taxes', 'Travel', 'Student Loans'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles - Monifyy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <a href="articles.php" class="brand">Monifyy</a>
    <div class="nav-links">
        <a href="#">RESEARCH</a>
        <a href="articles.php" class="active">INSIGHTS</a>
        <a href="#">EVENTS</a>

        <!-- Only visible when an Admin is logged in -->
        <?php if (!empty($_SESSION['is_admin'])): ?>
            <a href="admin.php" class="btn-outline">Admin Panel</a>
        <?php endif; ?>

        <!-- Normal User Authentication Links -->
        <?php if (!empty($_SESSION['user_name'])): ?>
            <span style="font-weight:700; color:#109c3d;">
                Hi, <?= htmlspecialchars($_SESSION['user_name']) ?>
            </span>
            <a href="logout.php" class="btn-outline">Log Out</a>
        <?php else: ?>
            <a href="login.php" class="btn-outline">LOG IN</a>
            <a href="signup.php" class="btn-green">SIGN UP</a>
        <?php endif; ?>
    </div>
</nav>

<section class="hero">
    <h1>Articles</h1>
    <p>Explore expert tips, guides and insights to make smarter financial decisions.</p>
</section>

<div class="container">
    <aside>
        <div class="sidebar-card">
            <div class="sidebar-header">Categories</div>
            <ul class="category-list">
                <li>
                    <a href="#" class="category-filter active-cat" data-cat="ALL">
                        <span>All Articles</span> <span>&rsaquo;</span>
                    </a>
                </li>
                <?php foreach ($categories as $cat): ?>
                    <li>
                        <a href="#" class="category-filter" data-cat="<?= htmlspecialchars($cat) ?>">
                            <span><?= htmlspecialchars($cat) ?></span> <span>&rsaquo;</span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="promo-box">
            <h3>Plan Better.<br>Live Smarter.</h3>
            <a href="#" class="btn-green" style="display:inline-block;">Join Now &rarr;</a>
        </div>
    </aside>

    <main>
        <div class="top-bar">
            <h2 id="sectionHeading">Latest Articles</h2>
            <div class="search-form">
                <input type="text" id="liveSearchInput" placeholder="Type to search instantly...">
                <button type="button">&#128269;</button>
            </div>
        </div>

        <div class="articles-grid" id="articlesGrid">
            <?php while ($row = $result->fetch_assoc()): ?>
                <a href="view_article.php?id=<?= $row['article_id'] ?>"
                   class="article-card"
                   data-category="<?= htmlspecialchars($row['category']) ?>"
                   data-title="<?= htmlspecialchars($row['title']) ?>"
                   data-content="<?= htmlspecialchars($row['content']) ?>">
                    <img src="<?= htmlspecialchars($row['image']) ?>" alt="Article Thumbnail" class="article-thumb">
                    <div class="article-info">
                        <div>
                            <span class="badge"><?= htmlspecialchars($row['category']) ?></span>
                            <h3><?= htmlspecialchars($row['title']) ?></h3>
                            <p class="article-excerpt">
                                <?= htmlspecialchars(mb_strimwidth($row['content'], 0, 75, '...')) ?>
                            </p>
                        </div>
                        <div class="article-meta">
                            <span>&#128197; <?= date("M d, Y", strtotime($row['created_at'])) ?></span>
                            <span>&#9201; <?= htmlspecialchars($row['read_time']) ?></span>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>

        <p id="noResultsMsg" style="display:none; background:#fff; padding:25px; border-radius:12px; border:1px solid #cde6d6; margin-top:15px;">
            No articles found matching your filter.
        </p>
    </main>
</div>

<script src="script.js"></script>
</body>
</html>