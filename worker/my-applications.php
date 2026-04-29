<?php
// worker/my-applications.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('worker');
require_once __DIR__ . '/../includes/header.php';

$uid  = $_SESSION['user_id'];
$stmt = $conn->prepare("
    SELECT a.*, j.title AS job_title, j.location, j.salary, u.name AS employer_name
    FROM applications a
    JOIN jobs j ON j.id = a.job_id
    JOIN users u ON u.id = j.employer_id
    WHERE a.worker_id = ?
    ORDER BY a.created_at DESC
");
$stmt->bind_param('i', $uid);
$stmt->execute();
$apps = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pageTitle = 'My Applications';
?>

<div class="container">
    <div class="page-header">
        <div>
            <h2>My Applications</h2>
            <p class="page-subtitle">Track the status of your job applications</p>
        </div>
        <a href="<?= BASE_URL ?>worker/jobs.php" class="btn btn-primary">Browse More Jobs</a>
    </div>

    <?php if (empty($apps)): ?>
        <div class="empty-state">
            <div class="icon">📋</div>
            <h3>No applications yet</h3>
            <p>Start browsing and applying for jobs!</p>
            <a href="<?= BASE_URL ?>worker/jobs.php" class="btn btn-primary mt-2">Browse Jobs</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Job Title</th>
                        <th>Employer</th>
                        <th>Location</th>
                        <th>Salary</th>
                        <th>Status</th>
                        <th>Applied</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($apps as $i => $a): ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>worker/job-details.php?id=<?= $a['job_id'] ?>" class="text-accent fw-bold">
                                <?= htmlspecialchars($a['job_title']) ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($a['employer_name']) ?></td>
                        <td>📍 <?= htmlspecialchars($a['location']) ?></td>
                        <td>RM <?= number_format($a['salary'], 2) ?></td>
                        <td><span class="badge badge-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
                        <td class="text-muted"><?= date('d M Y', strtotime($a['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
