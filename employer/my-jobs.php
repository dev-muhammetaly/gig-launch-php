<?php
// employer/my-jobs.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('employer');
require_once __DIR__ . '/../includes/header.php';

$uid = $_SESSION['user_id'];

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $del = $conn->prepare("DELETE FROM jobs WHERE id = ? AND employer_id = ?");
    $del->bind_param('ii', $del_id, $uid);
    $del->execute();
    $del->close();
    header('Location: ' . BASE_URL . 'employer/my-jobs.php?deleted=1');
    exit;
}

$stmt = $conn->prepare("
    SELECT j.*,
           (SELECT COUNT(*) FROM applications WHERE job_id = j.id) AS app_count
    FROM jobs j
    WHERE j.employer_id = ?
    ORDER BY j.created_at DESC
");
$stmt->bind_param('i', $uid);
$stmt->execute();
$jobs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pageTitle = 'My Jobs';
?>

<div class="container">
    <div class="page-header">
        <div>
            <h2>My Posted Jobs</h2>
            <p class="page-subtitle"><?= count($jobs) ?> job<?= count($jobs) !== 1 ? 's' : '' ?> posted</p>
        </div>
        <a href="<?= BASE_URL ?>employer/post-job.php" class="btn btn-primary">+ Post New Job</a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">✓ Job deleted successfully.</div>
    <?php endif; ?>

    <?php if (empty($jobs)): ?>
        <div class="empty-state">
            <div class="icon">📝</div>
            <h3>No jobs posted yet</h3>
            <p>Create your first job listing to start receiving applications.</p>
            <a href="<?= BASE_URL ?>employer/post-job.php" class="btn btn-primary mt-2">Post a Job</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Job Title</th>
                        <th>Location</th>
                        <th>Salary</th>
                        <th>Applications</th>
                        <th>Posted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jobs as $i => $job): ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($job['title']) ?></td>
                        <td>📍 <?= htmlspecialchars($job['location']) ?></td>
                        <td>RM <?= number_format($job['salary'], 2) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>employer/applications.php?job_id=<?= $job['id'] ?>" class="badge badge-pending" style="text-decoration:none;">
                                <?= $job['app_count'] ?> applicant<?= $job['app_count'] != 1 ? 's' : '' ?>
                            </a>
                        </td>
                        <td class="text-muted"><?= date('d M Y', strtotime($job['created_at'])) ?></td>
                        <td>
                            <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
                                <a href="<?= BASE_URL ?>employer/applications.php?job_id=<?= $job['id'] ?>" class="btn btn-outline btn-sm">Applications</a>
                                <a href="<?= BASE_URL ?>employer/my-jobs.php?delete=<?= $job['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   data-confirm="Delete this job and all its applications?">Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
