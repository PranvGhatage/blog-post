<?php
require 'db.php';
session_start();

// Fetch all posts with author info
$stmt = $pdo->query("
    SELECT posts.id, posts.title, posts.content, posts.created_at, users.username
    FROM posts
    JOIN users ON posts.user_id = users.id
    ORDER BY posts.created_at DESC
");
$posts = $stmt->fetchAll();

// Count stats
$totalPosts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlogSphere — Where Ideas Live</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="index.php" class="logo">Blog<span>Sphere</span></a>
    <div class="nav-links">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="create_post.php" class="btn-nav">+ Write Post</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Sign In</a>
            <a href="signup.php" class="btn-nav">Get Started</a>
        <?php endif; ?>
    </div>
</nav>

<!-- MARQUEE TICKER -->
<div class="marquee-wrap">
    <div class="marquee-inner">
        ✦ SHARE YOUR STORY &nbsp;&nbsp;&nbsp; ✦ READ OTHERS' STORIES &nbsp;&nbsp;&nbsp; ✦ INSPIRE THE WORLD &nbsp;&nbsp;&nbsp; ✦ BUILD YOUR VOICE &nbsp;&nbsp;&nbsp; ✦ SHARE YOUR STORY &nbsp;&nbsp;&nbsp; ✦ READ OTHERS' STORIES &nbsp;&nbsp;&nbsp; ✦ INSPIRE THE WORLD &nbsp;&nbsp;&nbsp; ✦ BUILD YOUR VOICE &nbsp;&nbsp;&nbsp; ✦ SHARE YOUR STORY &nbsp;&nbsp;&nbsp; ✦ READ OTHERS' STORIES &nbsp;&nbsp;&nbsp;
    </div>
</div>

<!-- HERO -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-inner">
        <div class="hero-text">
            <div class="hero-tag">✦ Open Publishing Platform</div>
            <h1>Where <em>Great</em><br>Ideas Come<br>to Life</h1>
            <p>A community of thinkers, writers, and storytellers. Read fascinating posts or share your own perspective with the world.</p>
            <div class="hero-actions">
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="signup.php" class="btn-primary">Start Writing Free</a>
                    <a href="#posts" class="btn-ghost">Browse Posts ↓</a>
                <?php else: ?>
                    <a href="create_post.php" class="btn-primary">+ Write New Post</a>
                    <a href="dashboard.php" class="btn-ghost">My Dashboard</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="hero-stats">
            <div class="stat-card">
                <div class="stat-num"><?= $totalPosts ?>+</div>
                <div class="stat-label">Posts Published</div>
            </div>
            <div class="stat-card">
                <div class="stat-num"><?= $totalUsers ?>+</div>
                <div class="stat-label">Writers Joined</div>
            </div>
            <div class="stat-card">
                <div class="stat-num">∞</div>
                <div class="stat-label">Ideas to Discover</div>
            </div>
        </div>
    </div>
</section>

<!-- POSTS SECTION -->
<div class="container" id="posts">
    <div class="section-header">
        <div>
            <h2 class="section-title">Latest Posts</h2>
            <p class="section-sub">Fresh stories from our community of writers</p>
        </div>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="create_post.php" class="btn-primary">+ Write Post</a>
        <?php else: ?>
            <a href="signup.php" class="btn-primary">Join & Write</a>
        <?php endif; ?>
    </div>

    <?php if (empty($posts)): ?>
        <div class="no-posts">
            <div style="font-size:3rem;margin-bottom:16px">✍️</div>
            <p>No posts yet — be the first to share your story!</p>
            <br>
            <a href="signup.php" class="btn-primary" style="margin-top:8px">Get Started</a>
        </div>
    <?php else: ?>
        <div class="blog-grid">
            <?php foreach ($posts as $i => $post):
                $initials = strtoupper(substr($post['username'], 0, 2));
                $excerpt = htmlspecialchars(substr($post['content'], 0, 180));
                $words = str_word_count($post['content']);
                $readTime = max(1, ceil($words / 200));
                $emoji = ['📝','💡','🌟','🔥','💫','🎯','🚀','✨'][$i % 8];
            ?>
            <div class="blog-card">
                <?php if ($i === 0): ?>
                    <div class="card-accent"><?= $emoji ?></div>
                    <div class="card-body">
                        <div class="card-category">✦ Featured Post</div>
                        <h3><?= htmlspecialchars($post['title']) ?></h3>
                        <p><?= $excerpt ?>...</p>
                        <div class="card-footer">
                            <div class="author-info">
                                <div class="author-avatar"><?= $initials ?></div>
                                <div>
                                    <div class="author-name"><?= htmlspecialchars($post['username']) ?></div>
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
                                    <div class="author-name"><?= htmlspecialchars($post['username']) ?></div>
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

<!-- CTA BANNER (only for guests) -->
<?php if (!isset($_SESSION['user_id'])): ?>
<div style="background:var(--surface);border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:60px 48px;text-align:center;margin-top:20px;">
    <h2 style="font-family:'Playfair Display',serif;font-size:2rem;margin-bottom:12px;">Ready to share your story?</h2>
    <p style="color:var(--muted);margin-bottom:28px;font-size:0.95rem;">Join our community. It's free, always.</p>
    <a href="signup.php" class="btn-primary" style="font-size:1rem;padding:16px 36px;">Create Free Account →</a>
</div>
<?php endif; ?>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-logo">Blog<span>Sphere</span></div>
    <p>© 2025 BlogSphere &nbsp;·&nbsp; Built for college &nbsp;·&nbsp; Made with ❤️</p>
</footer>

</body>
</html>