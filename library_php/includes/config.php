<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       
define('DB_PASS', '');            
define('DB_NAME', 'library_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:2rem;color:red;">
        <h2>Database Connection Failed</h2>
        <p>' . $conn->connect_error . '</p>
        <p>Check your credentials in <strong>includes/config.php</strong></p>
    </div>');
}

$conn->set_charset('utf8mb4');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function require_login() {
    if (!is_logged_in()) {
        $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'Please log in to continue.'];
        redirect('../index.php');
    }
}

function require_admin() {
    require_login();
    if (!is_admin()) {
        $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Access denied. Admins only.'];
        redirect('../pages/student/dashboard.php');
    }
}

function set_flash($type, $msg) {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
