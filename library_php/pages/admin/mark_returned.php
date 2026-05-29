<?php
require_once '../../includes/config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('borrows.php');

$record_id = (int)($_POST['record_id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM borrow_records WHERE id=? AND status='borrowed'");
$stmt->bind_param("i", $record_id);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$record) {
    set_flash('danger', 'Record not found or already returned.');
    redirect('borrows.php');
}

$today = date('Y-m-d');

$u1 = $conn->prepare("UPDATE borrow_records SET status='returned', return_date=? WHERE id=?");
$u1->bind_param("si", $today, $record_id);
$u1->execute(); $u1->close();

$u2 = $conn->prepare("UPDATE books SET available_quantity = available_quantity + 1 WHERE id=?");
$u2->bind_param("i", $record['book_id']);
$u2->execute(); $u2->close();

set_flash('success', 'Book marked as returned.');
redirect('borrows.php');
