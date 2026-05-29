<?php
require_once 'includes/config.php';

if (is_logged_in()) {
    if (is_admin()) {
        redirect('pages/admin/dashboard.php');
    } else {
        redirect('pages/student/dashboard.php');
    }
}

$root = '';
$page_title = 'Login — LibraryMS';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="static/css/style.css">
</head>
<body class="auth-page">

<div class="auth-container">
    <!-- Left decorative panel -->
    <div class="auth-left">
        <div class="auth-brand">
            <i class="bi bi-book-half"></i>
            <h1>LibraryMS</h1>
            <p>Your school's digital library portal. Discover, borrow, and manage books with ease.</p>
        </div>
        <div class="auth-decoration">
            <div class="deco-circle c1"></div>
            <div class="deco-circle c2"></div>
            <div class="deco-circle c3"></div>
        </div>
    </div>

    <!-- Login form -->
    <div class="auth-right">
        <div class="auth-card">
            <h2>Welcome back</h2>
            <p class="auth-subtitle">Sign in to your account</p>

            <?php $flash = get_flash(); if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show">
                    <?= e($flash['msg']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group mb-3">
                    <label class="form-label">Email Address</label>
                    <div class="input-with-icon">
                        <i class="bi bi-envelope"></i>
                        <input type="email" name="email" class="form-control" placeholder="you@school.edu" required autofocus>
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-with-icon">
                        <i class="bi bi-lock"></i>
                        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-lg">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                </button>
            </form>

            <div class="auth-footer">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
            </div>

            <div class="demo-hint">
                <small><strong>Demo Admin:</strong> admin@library.com / admin123</small>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
