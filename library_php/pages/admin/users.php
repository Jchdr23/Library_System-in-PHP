<?php
require_once '../../includes/config.php';
require_admin();

$users = $conn->query("
    SELECT u.id, u.name, u.email, u.created_at,
           COUNT(br.id)                                          AS total_borrows,
           SUM(br.status = 'borrowed')                          AS active_borrows
    FROM users u
    LEFT JOIN borrow_records br ON u.id = br.user_id
    WHERE u.role = 'user'
    GROUP BY u.id
    ORDER BY u.name
")->fetch_all(MYSQLI_ASSOC);

$root        = '../../';
$page_title  = 'Manage Users — LibraryMS';
$active_page = 'users';
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="page-header mb-4">
        <h2><i class="bi bi-people me-2"></i>Manage Users</h2>
        <p class="text-muted">All registered students</p>
    </div>

    <div class="section-card">
        <?php if (!empty($users)): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>#</th><th>Name</th><th>Email</th><th>Registered</th><th>Total Borrows</th><th>Currently Borrowing</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $i => $u): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <span class="user-avatar-sm"><?= strtoupper(substr($u['name'],0,1)) ?></span>
                            <strong class="ms-1"><?= e($u['name']) ?></strong>
                        </td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= $u['created_at'] ? date('M d, Y', strtotime($u['created_at'])) : '—' ?></td>
                        <td><?= (int)$u['total_borrows'] ?></td>
                        <td>
                            <?php if ((int)$u['active_borrows'] > 0): ?>
                                <span class="status-badge status-borrowed"><?= (int)$u['active_borrows'] ?> book(s)</span>
                            <?php else: ?>
                                <span class="text-muted">None</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST" action="delete_user.php"
                                  onsubmit="return confirm('Delete user <?= e(addslashes($u['name'])) ?>? This also removes their borrow records.')">
                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-2 text-muted"><small>Total students: <?= count($users) ?></small></div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-people"></i><p>No students registered yet.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
