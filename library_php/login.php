<?php
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    set_flash('danger', 'Email and password are required.');
    redirect('index.php');
}

// Look up user by email
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Verify password
if ($user && password_verify($password, $user['password'])) {
    // Store user info in session
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['role']      = $user['role'];

    set_flash('success', 'Welcome back, ' . $user['name'] . '!');

    // Redirect based on role
    if ($user['role'] === 'admin') {
        redirect('pages/admin/dashboard.php');
    } else {
        redirect('pages/student/dashboard.php');
    }
} else {
    set_flash('danger', 'Invalid email or password.');
    redirect('index.php');
}
