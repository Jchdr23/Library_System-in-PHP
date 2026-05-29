<?php
require_once 'includes/config.php';

if (is_logged_in()) {
    redirect(is_admin() ? 'pages/admin/dashboard.php' : 'pages/student/dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name             = trim($_POST['name'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    if (!$name)                         $errors[] = 'Full name is required.';
    if (!$email)                        $errors[] = 'Email is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 6)          $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm_password) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = 'This email is already registered. Please login.';
        } else {
            // Hash password and insert
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt2  = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
            $stmt2->bind_param("sss", $name, $email, $hashed);
            $stmt2->execute();
            $stmt2->close();

            set_flash('success', 'Registration successful! Please log in.');
            redirect('index.php');
        }
        $stmt->close();
    }
}

$root       = '';
$page_title = 'Register — LibraryMS';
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
    <div class="auth-left">
        <div class="auth-brand">
            <i class="bi bi-book-half"></i>
            <h1>LibraryMS</h1>
            <p>Join your school's digital library. Register to start borrowing books today.</p>
        </div>
        <div class="auth-decoration">
            <div class="deco-circle c1"></div>
            <div class="deco-circle c2"></div>
            <div class="deco-circle c3"></div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-card">
            <h2>Create Account</h2>
            <p class="auth-subtitle">Register as a student</p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="register.php" id="registerForm">
                <div class="form-group mb-3">
                    <label class="form-label">Full Name</label>
                    <div class="input-with-icon">
                        <i class="bi bi-person"></i>
                        <input type="text" name="name" class="form-control"
                               value="<?= e($_POST['name'] ?? '') ?>" placeholder="Juan dela Cruz" required>
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Email Address</label>
                    <div class="input-with-icon">
                        <i class="bi bi-envelope"></i>
                        <input type="email" name="email" class="form-control"
                               value="<?= e($_POST['email'] ?? '') ?>" placeholder="you@school.edu" required>
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-with-icon">
                        <i class="bi bi-lock"></i>
                        <input type="password" name="password" id="password"
                               class="form-control" placeholder="At least 6 characters" required>
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">Confirm Password</label>
                    <div class="input-with-icon">
                        <i class="bi bi-lock-fill"></i>
                        <input type="password" name="confirm_password" id="confirm_password"
                               class="form-control" placeholder="Repeat your password" required>
                    </div>
                    <small id="password-msg" class="text-danger d-none">Passwords do not match.</small>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-lg">
                    <i class="bi bi-person-plus me-2"></i>Create Account
                </button>
            </form>

            <div class="auth-footer">
                <p>Already have an account? <a href="index.php">Sign in</a></p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const pw  = document.getElementById('password');
    const cpw = document.getElementById('confirm_password');
    const msg = document.getElementById('password-msg');
    cpw.addEventListener('input', () => {
        msg.classList.toggle('d-none', pw.value === cpw.value);
    });
    document.getElementById('registerForm').addEventListener('submit', e => {
        if (pw.value !== cpw.value) { e.preventDefault(); msg.classList.remove('d-none'); }
    });
</script>
</body>
</html>
