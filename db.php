<?php
if (defined('DB_INCLUDED')) return;
define('DB_INCLUDED', true);

$host     = 'localhost';
$dbname   = 'blog_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("<div style='font-family:sans-serif;padding:40px;color:#ff6b6b;background:#0a0a0f;'>
        <h2>⚠️ Database Connection Failed</h2>
        <p style='color:#888;margin-top:8px'>" . $e->getMessage() . "</p>
        <p style='color:#555;margin-top:16px;font-size:13px'>Make sure XAMPP MySQL is running and blog_db exists.</p>
    </div>");
}
?>