<?php
// admin/manage-users.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';

$adminId = $_SESSION['user_id'];

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    if ($del_id === $adminId) {
        header('Location: ' . BASE_URL . 'admin/manage-users.php?error=self');
        exit;
    }
    $del = $conn->prepare("DELETE FROM users WHERE id = ?");
    $del->bind_param('i', $del_id);
    $del->execute();
    $del->close();
    header('Location: ' . BASE_URL . 'admin/manage-users.php?deleted=1');
    exit;
}

// Search
$search   = trim($_GET['q'] ?? '');
$whereSql = '';
$params   = [];
$types    = '';

if ($search) {
    $whereSql = "WHERE name LIKE ? OR email LIKE ? OR role LIKE ?";
    $like     = "%$search%";
    $params   = [$like, $like, $like];
    $types    = 'sss';
}

$stmt = $conn->prepare("SELECT id, name, email, role, created_at FROM users $whereSql ORDER BY created_at DESC");
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pageTitle = 'Manage Users';
?>

<div class="container">
    <div class="page-header">
        <div>
            <h2>👥 Manage Users</h2>
            <p class="page-subtitle"><?= count($users) ?> user<?= count($users) !== 1 ? 's' : '' ?> registered</p>
        </div>
        <a href="<?= BASE_URL ?>admin/dashboard.php" class="btn btn-outline">← Dashboard</a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">✓ User deleted successfully.</div>
    <?php endif; ?>
    <?php if (isset($_GET['error']) && $_GET['error'] === 'self'): ?>
        <div class="alert alert-error">⚠ You cannot delete your own admin account.</div>
    <?php endif; ?>

    <!-- Search -->
    <form method="GET" style="display:flex;gap:.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>"
               placeholder="Search by name, email or role…" style="flex:1;min-width:200px;">
        <button type="submit" class="btn btn-primary">Search</button>
        <?php if ($search): ?>
            <a href="<?= BASE_URL ?>admin/manage-users.php" class="btn btn-outline">Clear</a>
        <?php endif; ?>
    </form>

    <?php if (empty($users)): ?>
        <div class="empty-state"><div class="icon">👥</div><h3>No users found</h3></div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Registered</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="text-muted"><?= $u['id'] ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($u['name']) ?></td>
                        <td class="text-muted"><?= htmlspecialchars($u['email']) ?></td>
                        <td><span class="badge badge-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
                        <td class="text-muted"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                        <td>
                            <?php if ($u['id'] !== $adminId): ?>
                                <a href="<?= BASE_URL ?>admin/manage-users.php?delete=<?= $u['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   data-confirm="Delete user '<?= htmlspecialchars(addslashes($u['name'])) ?>'? This will also delete all their jobs and applications.">
                                    Delete
                                </a>
                            <?php else: ?>
                                <span class="text-muted" style="font-size:.8rem;">You</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
