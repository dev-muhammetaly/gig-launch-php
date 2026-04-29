<?php
// admin/manage-applications.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $del = $conn->prepare("DELETE FROM applications WHERE id = ?");
    $del->bind_param('i', $del_id);
    $del->execute();
    $del->close();
    header('Location: ' . BASE_URL . 'admin/manage-applications.php?deleted=1');
    exit;
}

// Filter by status
$filterStatus = $_GET['status'] ?? '';
$whereSql     = '';
$params       = [];
$types        = '';
$allowed      = ['pending', 'reviewed', 'accepted', 'rejected'];

if ($filterStatus && in_array($filterStatus, $allowed)) {
    $whereSql = "WHERE a.status = ?";
    $params   = [$filterStatus];
    $types    = 's';
}

$stmt = $conn->prepare("
    SELECT a.*,
           u.name  AS worker_name,
           u.email AS worker_email,
           j.title AS job_title,
           e.name  AS employer_name
    FROM applications a
    JOIN users u ON u.id = a.worker_id
    JOIN jobs  j ON j.id = a.job_id
    JOIN users e ON e.id = j.employer_id
    $whereSql
    ORDER BY a.created_at DESC
");
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$apps = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pageTitle = 'Manage Applications';
?>

<div class="container">
    <div class="page-header">
        <div>
            <h2>📋 Manage Applications</h2>
            <p class="page-subtitle"><?= count($apps) ?> application<?= count($apps) !== 1 ? 's' : '' ?></p>
        </div>
        <a href="<?= BASE_URL ?>admin/dashboard.php" class="btn btn-outline">← Dashboard</a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">✓ Application deleted.</div>
    <?php endif; ?>

    <!-- Filter by status -->
    <div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1.5rem;align-items:center;">
        <span class="text-muted" style="font-size:.85rem;">Filter:</span>
        <a href="<?= BASE_URL ?>admin/manage-applications.php"
           class="btn btn-sm <?= !$filterStatus ? 'btn-primary' : 'btn-outline' ?>">All</a>
        <?php foreach ($allowed as $s): ?>
            <a href="?status=<?= $s ?>"
               class="btn btn-sm <?= $filterStatus === $s ? 'btn-primary' : 'btn-outline' ?>">
                <?= ucfirst($s) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($apps)): ?>
        <div class="empty-state"><div class="icon">📋</div><h3>No applications found</h3></div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Worker</th>
                        <th>Job</th>
                        <th>Employer</th>
                        <th>Status</th>
                        <th>Applied</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($apps as $a): ?>
                    <tr>
                        <td class="text-muted"><?= $a['id'] ?></td>
                        <td>
                            <div class="fw-bold"><?= htmlspecialchars($a['worker_name']) ?></div>
                            <div class="text-muted" style="font-size:.78rem;"><?= htmlspecialchars($a['worker_email']) ?></div>
                        </td>
                        <td><?= htmlspecialchars($a['job_title']) ?></td>
                        <td class="text-muted"><?= htmlspecialchars($a['employer_name']) ?></td>
                        <td><span class="badge badge-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
                        <td class="text-muted"><?= date('d M Y', strtotime($a['created_at'])) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>admin/manage-applications.php?delete=<?= $a['id'] ?>"
                               class="btn btn-danger btn-sm"
                               data-confirm="Delete this application permanently?">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
