<?php
session_start();
require 'db.php';

// Fetch all published government policies
$policies = [];
$topics = [];
$res = $conn->query("SELECT * FROM gov_policies WHERE status = 'published' ORDER BY updated_at DESC");
while ($row = $res->fetch_assoc()) {
    $policies[] = $row;
    if (!in_array($row['topic'], $topics)) {
        $topics[] = $row['topic'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Government Budget & Policy Insights - Monifyy</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Dedicated Insights Card Styling matching Monifyy PDF */
        .insights-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
            gap: 22px;
        }
        .gov-policy-card {
            background: #ffffff;
            border: 1.5px solid #cde6d6;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .gov-policy-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(16, 156, 61, 0.14);
            border-color: #109c3d;
        }
        .gov-card-banner {
            width: 100%;
            height: 165px;
            object-fit: cover;
            background: #e9f9ee;
        }
        .gov-card-body {
            padding: 18px;
            display: flex;
            flex-direction: column;
            flex: 1;
            justify-content: space-between;
        }
        .gov-card-body h3 {
            font-size: 18px;
            color: #132a1c;
            margin: 6px 0 8px;
            line-height: 1.35;
        }
        .gov-card-body p {
            font-size: 13.5px;
            color: #4f6658;
            margin-bottom: 16px;
        }
        .read-more-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: #109c3d;
            color: #ffffff;
            text-decoration: none;
            font-weight: 700;
            font-size: 13.5px;
            padding: 10px 16px;
            border-radius: 10px;
            transition: background 0.2s;
        }
        .read-more-btn:hover {
            background: #0c7e30;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="gov_insights.php" class="brand">Monifyy</a>
    <div class="nav-links">
        <a href="articles.php">ARTICLES</a>
        <a href="gov_insights.php" class="active">GOV INSIGHTS</a>

        <?php if (!empty($_SESSION['is_admin'])): ?>
            <a href="gov_admin.php" class="btn-outline">Manage Policies</a>
        <?php endif; ?>

        <?php if (!empty($_SESSION['user_name'])): ?>
            <span style="font-weight:700; color:#109c3d;">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <a href="logout.php" class="btn-outline">Log Out</a>
        <?php else: ?>
            <a href="login.php" class="btn-outline">LOG IN</a>
            <a href="signup.php" class="btn-green">SIGN UP</a>
        <?php endif; ?>
    </div>
</nav>

<section class="hero">
    <h1>Government Budget &amp; Policy Insights</h1>
    <p>Explore Union budgets, tax transparency, welfare schemes, and civic financial literacy.</p>
</section>

<div class="container">
    <!-- Left Sidebar: Government Topics Only -->
    <aside>
        <div class="sidebar-card">
            <div class="sidebar-header">Government Topics</div>
            <ul class="category-list">
                <li>
                    <a href="#" class="gov-topic-filter active-cat" data-topic="ALL">
                        <span>All Insights</span> <span>&rsaquo;</span>
                    </a>
                </li>
                <?php foreach ($topics as $topic): ?>
                    <li>
                        <a href="#" class="gov-topic-filter" data-topic="<?= htmlspecialchars($topic) ?>">
                            <span><?= htmlspecialchars($topic) ?></span> <span>&rsaquo;</span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="promo-box">
            <h3>Smarter Budget.<br>Brighter Futures.</h3>
            <p style="font-size:12.5px; color:#2f523c; margin-bottom:12px;">Track public policies alongside your personal savings.</p>
            <a href="articles.php" class="btn-green" style="display:inline-block;">Finance Guides &rarr;</a>
        </div>
    </aside>

    <!-- Right Content: Policy Insight Cards -->
    <main>
        <div class="top-bar">
            <h2 id="govSectionHeading">All Government Insights &amp; Policies</h2>
            <div class="search-form">
                <input type="text" id="govSearchInput" placeholder="Search tax, budget, health...">
                <button type="button">&#128269;</button>
            </div>
        </div>

        <div class="insights-grid">
            <?php foreach ($policies as $p): ?>
                <div class="gov-policy-card"
                     data-topic="<?= htmlspecialchars($p['topic']) ?>"
                     data-title="<?= htmlspecialchars($p['title']) ?>"
                     data-summary="<?= htmlspecialchars($p['summary']) ?>">
                    <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" class="gov-card-banner">
                    <div class="gov-card-body">
                        <div>
                            <span class="badge"><?= htmlspecialchars($p['ministry_tag']) ?></span>
                            <h3><?= htmlspecialchars($p['title']) ?></h3>
                            <p><?= htmlspecialchars($p['summary']) ?></p>
                        </div>
                        <a href="view_policy.php?id=<?= $p['policy_id'] ?>" class="read-more-btn">
                            Read More &rsaquo;
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <p id="govEmptyMsg" style="display:none; background:#fff; padding:25px; border-radius:12px; border:1px solid #cde6d6; margin-top:15px;">
            No government policies found matching your selection.
        </p>
    </main>
</div>

<script src="gov_script.js"></script>
</body>
</html>