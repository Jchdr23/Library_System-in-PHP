<?php
// logout.php
require_once 'includes/config.php';
session_destroy();
set_flash('info', 'You have been logged out.');
// Re-start session to carry the flash message
session_start();
$_SESSION['flash'] = ['type' => 'info', 'msg' => 'You have been logged out.'];
redirect('index.php');
