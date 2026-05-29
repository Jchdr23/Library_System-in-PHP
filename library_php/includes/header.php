<?php?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? 'LibraryMS') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= $root ?>static/css/style.css">
</head>
<body>

<?php if (is_logged_in()): ?>
<!--NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= is_admin() ? $root.'pages/admin/dashboard.php' : $root.'pages/student/dashboard.php' ?>">
            <i class="bi bi-book-half me-2"></i>LibraryMS
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <?php if (is_admin()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_page ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= $root ?>pages/admin/dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_page ?? '') === 'books' ? 'active' : '' ?>" href="<?= $root ?>pages/admin/books.php">
                            <i class="bi bi-journals me-1"></i>Books
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_page ?? '') === 'borrows' ? 'active' : '' ?>" href="<?= $root ?>pages/admin/borrows.php">
                            <i class="bi bi-arrow-left-right me-1"></i>Borrows
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_page ?? '') === 'users' ? 'active' : '' ?>" href="<?= $root ?>pages/admin/users.php">
                            <i class="bi bi-people me-1"></i>Users
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_page ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= $root ?>pages/student/dashboard.php">
                            <i class="bi bi-house me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_page ?? '') === 'books' ? 'active' : '' ?>" href="<?= $root ?>pages/student/books.php">
                            <i class="bi bi-search me-1"></i>Browse Books
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_page ?? '') === 'history' ? 'active' : '' ?>" href="<?= $root ?>pages/student/history.php">
                            <i class="bi bi-clock-history me-1"></i>History
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                        <span class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?></span>
                        <?= e($_SESSION['user_name']) ?>
                        <?php if (is_admin()): ?>
                            <span class="badge bg-warning text-dark ms-1">Admin</span>
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item text-danger" href="<?= $root ?>logout.php">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<?php endif; ?>

<!-- Flash Message -->
<div class="container mt-3">
<?php $flash = get_flash(); if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
        <?= e($flash['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
</div>

<main class="main-content">
