<?php
require_once '../../includes/config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('users.php');

$user_id = (int)($_POST['user_id'] ?? 0);

$del = $conn->prepare("DELETE FROM users WHERE id=? AND role='user'");
$del->bind_param("i", $user_id);
$del->execute();
$del->close();

set_flash('success', 'User deleted successfully.');
redirect('users.php');
