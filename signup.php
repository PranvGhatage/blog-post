<?php
require 'db.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if (empty($username) || empty($password) || empty($confirm)) {
        $error = "⚠ All fields are required.";
    } elseif (strlen($username) < 3) {
        $error = "⚠ Username must be at least 3 characters.";
    } elseif (strlen($password) < 6) {
        $error = "⚠ Password must be at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "⚠ Passwords do not match.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = "⚠ Username already taken. Try another.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $hashed]);
            $success = "✓ Account created! Redirecting to login...";
            header("refresh:2;url=login.php");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up — BlogSphere</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-wrap">

    <!-- LEFT PANEL -->
    <div class="auth-left">
        <a href="index.php" class="auth-brand">Blog<span>Sphere</span></a>
        <p class="auth-tagline">Join a growing community of writers and thinkers sharing ideas every day.</p>
        <div class="auth-features">
            <div class="auth-feature">
                <div class="auth-feature-icon">✍️</div>
                Publish posts instantly — no approval needed
            </div>
            <div class="auth-feature">
                <div class="auth-feature-icon">👥</div>
                Read stories from writers around you
            </div>
            <div class="auth-feature">
                <div class="auth-feature-icon">🆓</div>
                100% free, always — no hidden fees
            </div>
            <div class="auth-feature">
                <div class="auth-feature-icon">🔒</div>
                Your password is securely hashed
            </div>
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="auth-right">
        <div class="auth-form-box">
            <h2>Create Account</h2>
            <p class="sub">Start your writing journey today.</p>

            <?php if ($error): ?>
                <div class="alert error"><?= $error ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert success"><?= $success ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="e.g. johndoe" value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Min. 6 characters" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm" placeholder="Repeat your password" required>
                </div>
                <button type="submit" class="btn-full">Create My Account →</button>
            </form>

            <p class="form-footer">Already have an account? <a href="login.php">Sign In</a></p>
            <p class="form-footer" style="margin-top:8px"><a href="index.php" style="color:var(--muted)">← Back to Home</a></p>
        </div>
    </div>

</div>
</body>
</html>