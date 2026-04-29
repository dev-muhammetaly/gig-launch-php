<?php
// admin/manage-jobs.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $del = $conn->prepare("DELETE FROM jobs WHERE id = ?");
    $del->bind_param('i', $del_id);
    $del->execute();
    $del->close();
    header('Location: ' . BASE_URL . 'admin/manage-jobs.php?deleted=1');
    exit;
}

// Search
$search   = trim($_GET['q'] ?? '');
$whereSql = '';
$params   = [];
$types    = '';

if ($search) {
    $whereSql = "WHERE j.title LIKE ? OR j.location LIKE ? OR u.name LIKE ?";
    $like     = "%$search%";
    $params   = [$like, $like, $like];
    $types    = 'sss';
}

$stmt = $conn->prepare("
    SELECT j.*, u.name AS employer_name,
           (SELECT COUNT(*) FROM applications WHERE job_id = j.id) AS app_count
    FROM jobs j JOIN users u ON u.id = j.employer_id
    $whereSql
    ORDER BY j.created_at DESC
");
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$jobs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pageTitle = 'Manage Jobs';
?>

<div class="container">
    <div class="page-header">
        <div>
            <h2>💼 Manage Jobs</h2>
            <p class="page-subtitle"><?= count($jobs) ?> job<?= count($jobs) !== 1 ? 's' : '' ?> in the system</p>
        </div>
        <a href="<?= BASE_URL ?>admin/dashboard.php" class="btn btn-outline">← Dashboard</a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">✓ Job deleted successfully.</div>
    <?php endif; ?>

    <!-- Search -->
    <form method="GET" style="display:flex;gap:.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>"
               placeholder="Search by title, location or employer…" style="flex:1;min-width:200px;">
        <button type="submit" class="btn btn-primary">Search</button>
        <?php if ($search): ?>
            <a href="<?= BASE_URL ?>admin/manage-jobs.php" class="btn btn-outline">Clear</a>
        <?php endif; ?>
    </form>

    <?php if (empty($jobs)): ?>
        <div class="empty-state"><div class="icon">💼</div><h3>No jobs found</h3></div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Employer</th>
                        <th>Location</th>
                        <th>Salary</th>
                        <th>Applications</th>
                        <th>Posted</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jobs as $job): ?>
                    <tr>
                        <td class="text-muted"><?= $job['id'] ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($job['title']) ?></td>
                        <td><?= htmlspecialchars($job['employer_name']) ?></td>
                        <td>📍 <?= htmlspecialchars($job['location']) ?></td>
                        <td>RM <?= number_format($job['salary'], 2) ?></td>
                        <td><span class="badge badge-pending"><?= $job['app_count'] ?></span></td>
                        <td class="text-muted"><?= date('d M Y', strtotime($job['created_at'])) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>admin/manage-jobs.php?delete=<?= $job['id'] ?>"
                               class="btn btn-danger btn-sm"
                               data-confirm="Delete job '<?= htmlspecialchars(addslashes($job['title'])) ?>' and all its applications?">
                                Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
