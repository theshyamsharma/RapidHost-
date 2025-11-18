<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RapidHost - Smart Web Hosting</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<script>
    // Check for saved theme preference or default to dark mode
    const currentTheme = localStorage.getItem('theme') || 'dark';
    if (currentTheme === 'light') {
        document.body.classList.add('light-mode');
    }

    // Theme toggle function
    function toggleTheme() {
        const body = document.body;
        const themeToggle = document.getElementById('theme-toggle');
        if (body.classList.contains('light-mode')) {
            body.classList.remove('light-mode');
            localStorage.setItem('theme', 'dark');
            themeToggle.textContent = '🌙';
        } else {
            body.classList.add('light-mode');
            localStorage.setItem('theme', 'light');
            themeToggle.textContent = '☀️';
        }
    }

    // Add event listener after DOM loads
    document.addEventListener('DOMContentLoaded', function() {
        const themeToggle = document.getElementById('theme-toggle');
        themeToggle.addEventListener('click', toggleTheme);
        // Set initial icon
        if (document.body.classList.contains('light-mode')) {
            themeToggle.textContent = '☀️';
        } else {
            themeToggle.textContent = '🌙';
        }
    });
</script>
<header class="topbar">
    <div class="logo">Rapid<span>Host</span></div>
    <nav class="nav">
        <a href="index.php">Home</a>
        <a href="hosting.php">Hosting</a>
        <a href="#">Domains</a>
        <a href="#">Contact</a>
        <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] === 'customer'): ?>
            <a href="client-dashboard.php">Dashboard</a>
            <a href="logout.php" class="btn-small">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn-small">Login</a>
        <?php endif; ?>
        <button class="theme-toggle" id="theme-toggle" title="Toggle Theme">🌙</button>
    </nav>
</header>
<main class="content">
