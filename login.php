<?php
ob_start(); // FIXES blank page - buffers all output
require 'db.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "⚠ Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            ob_end_clean();
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "⚠ Invalid username or password.";
        }
    }
}
ob_end_flush();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — BlogSphere</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-wrap">

    <div class="auth-left">
        <a href="index.php" class="auth-brand">Blog<span>Sphere</span></a>
        <p class="auth-tagline">Welcome back. Your readers have been waiting for your next great post.</p>
        <div class="auth-features">
            <div class="auth-feature">
                <div class="auth-feature-icon">🚀</div>
                Publish a new post in under a minute
            </div>
            <div class="auth-feature">
                <div class="auth-feature-icon">📖</div>
                See all community posts on the homepage
            </div>
            <div class="auth-feature">
                <div class="auth-feature-icon">📊</div>
                Track all your published posts in your dashboard
            </div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-form-box">
            <h2>Welcome Back</h2>
            <p class="sub">Sign in to your BlogSphere account.</p>

            <?php if ($error): ?>
                <div class="alert error"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Your username"
                        value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Your password" required>
                </div>
                <button type="submit" class="btn-full">Sign In →</button>
            </form>

            <p class="form-footer">Don't have an account? <a href="signup.php">Sign Up Free</a></p>
            <p class="form-footer" style="margin-top:8px">
                <a href="index.php" style="color:var(--muted)">← Back to Home</a>
            </p>
        </div>
    </div>

</div>
</body>
</html>