<?php
ob_start();
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
// ... rest of your dashboard code
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch user's posts
$stmt = $pdo->prepare("
    SELECT id, title, content, created_at
    FROM posts
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$myPosts = $stmt->fetchAll();

$postCount = count($myPosts);
$wordCount = array_sum(array_map(fn($p) => str_word_count($p['content']), $myPosts));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — BlogSphere</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="index.php" class="logo">Blog<span>Sphere</span></a>
    <div class="nav-links">
        <a href="index.php">All Posts</a>
        <a href="create_post.php" class="btn-nav">+ Write Post</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<!-- DASHBOARD HEADER -->
<div class="dash-header">
    <div class="dash-header-inner">
        <div>
            <div class="dash-greeting">Welcome back,</div>
            <div class="dash-name">@<?= htmlspecialchars($_SESSION['username']) ?> 👋</div>
        </div>
        <div class="dash-stats">
            <div class="dash-stat">
                <div class="dash-stat-num"><?= $postCount ?></div>
                <div class="dash-stat-label">Posts Written</div>
            </div>
            <div class="dash-stat">
                <div class="dash-stat-num"><?= number_format($wordCount) ?></div>
                <div class="dash-stat-label">Words Published</div>
            </div>
            <div class="dash-stat">
                <div class="dash-stat-num"><?= $postCount > 0 ? date('M', strtotime($myPosts[0]['created_at'])) : '—' ?></div>
                <div class="dash-stat-label">Latest Month</div>
            </div>
        </div>
    </div>
</div>

<!-- POSTS -->
<div class="container">
    <div class="section-header">
        <div>
            <h2 class="section-title">My Posts</h2>
            <p class="section-sub"><?= $postCount ?> post<?= $postCount !== 1 ? 's' : '' ?> published</p>
        </div>
        <a href="create_post.php" class="btn-primary">+ New Post</a>
    </div>

    <?php if (empty($myPosts)): ?>
        <div class="empty-state">
            <div class="empty-icon">✍️</div>
            <h3>No posts yet</h3>
            <p>You haven't written anything yet. Start sharing your ideas!</p>
            <a href="create_post.php" class="btn-primary">Write Your First Post</a>
        </div>
    <?php else: ?>
        <div class="blog-grid">
            <?php foreach ($myPosts as $i => $post):
                $words = str_word_count($post['content']);
                $readTime = max(1, ceil($words / 200));
                $initials = strtoupper(substr($_SESSION['username'], 0, 2));
                $emojis = ['📝','💡','🌟','🔥','💫','🎯','🚀','✨'];
                $emoji = $emojis[$i % 8];
            ?>
            <div class="blog-card">
                <?php if ($i === 0): ?>
                    <div class="card-accent"><?= $emoji ?></div>
                    <div class="card-body">
                        <div class="card-category">✦ Latest Post</div>
                        <h3><?= htmlspecialchars($post['title']) ?></h3>
                        <p><?= htmlspecialchars(substr($post['content'], 0, 180)) ?>...</p>
                        <div class="card-footer">
                            <div class="author-info">
                                <div class="author-avatar"><?= $initials ?></div>
                                <div>
                                    <div class="author-name"><?= htmlspecialchars($_SESSION['username']) ?></div>
                                    <div class="post-date"><?= date('M d, Y', strtotime($post['created_at'])) ?></div>
                                </div>
                            </div>
                            <span class="read-time"><?= $readTime ?> min read</span>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card-accent"></div>
                    <div class="card-body">
                        <div class="card-category">✦ Post</div>
                        <h3><?= htmlspecialchars($post['title']) ?></h3>
                        <p><?= htmlspecialchars(substr($post['content'], 0, 120)) ?>...</p>
                        <div class="card-footer">
                            <div class="author-info">
                                <div class="author-avatar"><?= $initials ?></div>
                                <div>
                                    <div class="author-name"><?= htmlspecialchars($_SESSION['username']) ?></div>
                                    <div class="post-date"><?= date('M d, Y', strtotime($post['created_at'])) ?></div>
                                </div>
                            </div>
                            <span class="read-time"><?= $readTime ?> min read</span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<footer class="footer">
    <div class="footer-logo">Blog<span>Sphere</span></div>
    <p>© 2025 BlogSphere &nbsp;·&nbsp; Made with ❤️</p>
</footer>

</body>
</html>