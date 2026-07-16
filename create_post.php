<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {
        $error = "⚠ Both title and content are required.";
    } elseif (strlen($title) < 5) {
        $error = "⚠ Title must be at least 5 characters.";
    } elseif (strlen($content) < 20) {
        $error = "⚠ Content must be at least 20 characters.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, user_id) VALUES (?, ?, ?)");
        $stmt->execute([$title, $content, $_SESSION['user_id']]);
        $success = "✓ Post published successfully!";
        header("refresh:2;url=index.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write Post — BlogSphere</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Live word count */
        .word-count {
            font-size: 0.78rem;
            color: var(--muted);
            text-align: right;
            margin-top: 6px;
        }
        .writing-tips {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px 24px;
            margin-top: 28px;
        }
        .writing-tips h4 {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--accent);
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .writing-tips ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .writing-tips li {
            font-size: 0.83rem;
            color: var(--muted);
            display: flex;
            gap: 8px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="index.php" class="logo">Blog<span>Sphere</span></a>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="index.php">All Posts</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="create-wrap">
    <h2>Write a New Post</h2>
    <p class="sub">Share your ideas with the world. Your post will be public instantly.</p>

    <?php if ($error): ?>
        <div class="alert error"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert success"><?= $success ?> Redirecting to home...</div>
    <?php endif; ?>

    <div class="create-card">
        <form method="POST" id="postForm">
            <div class="form-group">
                <label>Post Title</label>
                <input type="text" name="title" id="titleInput" placeholder="Give your post a great title..." value="<?= isset($_POST['title']) ? htmlspecialchars($_POST['title']) : '' ?>" required>
            </div>
            <div class="form-group">
                <label>Content</label>
                <textarea name="content" id="contentInput" rows="12" placeholder="Start writing your post here...

Share your thoughts, experiences, knowledge, or stories. The more detailed and engaging, the better!" required><?= isset($_POST['content']) ? htmlspecialchars($_POST['content']) : '' ?></textarea>
                <div class="word-count" id="wordCount">0 words</div>
            </div>
            <div class="form-actions">
                <a href="dashboard.php" class="btn-cancel">Cancel</a>
                <button type="submit" class="btn-submit">Publish Post 🚀</button>
            </div>
        </form>
    </div>

    <!-- Writing tips -->
    <div class="writing-tips">
        <h4>✦ Writing Tips</h4>
        <ul>
            <li><span>📌</span> Use a clear, specific title — it's the first thing readers see.</li>
            <li><span>📖</span> Start with a hook — a question, story, or bold statement.</li>
            <li><span>💡</span> Break ideas into paragraphs for easier reading.</li>
            <li><span>✅</span> End with a conclusion or call to action.</li>
        </ul>
    </div>
</div>

<footer class="footer">
    <div class="footer-logo">Blog<span>Sphere</span></div>
    <p>© 2025 BlogSphere &nbsp;·&nbsp; Made with ❤️</p>
</footer>

<script>
    const textarea = document.getElementById('contentInput');
    const counter  = document.getElementById('wordCount');

    function updateCount() {
        const text  = textarea.value.trim();
        const words = text ? text.split(/\s+/).length : 0;
        const mins  = Math.max(1, Math.ceil(words / 200));
        counter.textContent = `${words} word${words !== 1 ? 's' : ''} · ~${mins} min read`;
    }

    textarea.addEventListener('input', updateCount);
    updateCount();
</script>

</body>
</html>