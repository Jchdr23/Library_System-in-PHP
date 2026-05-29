<?php
require_once '../../includes/config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('dashboard.php');

$record_id = (int)($_POST['record_id'] ?? 0);
$user_id   = $_SESSION['user_id'];

// Verify record belongs to this user and is borrowed
$stmt = $conn->prepare("SELECT * FROM borrow_records WHERE id=? AND user_id=? AND status='borrowed'");
$stmt->bind_param("ii", $record_id, $user_id);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$record) {
    set_flash('danger', 'Borrow record not found.');
    redirect('dashboard.php');
}

$today = date('Y-m-d');

// Mark as returned
$stmt2 = $conn->prepare("UPDATE borrow_records SET status='returned', return_date=? WHERE id=?");
$stmt2->bind_param("si", $today, $record_id);
$stmt2->execute();
$stmt2->close();

// Increase available quantity
$stmt3 = $conn->prepare("UPDATE books SET available_quantity = available_quantity + 1 WHERE id=?");
$stmt3->bind_param("i", $record['book_id']);
$stmt3->execute();
$stmt3->close();

set_flash('success', 'Book returned successfully!');
redirect('dashboard.php');
