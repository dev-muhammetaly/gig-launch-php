<?php
// employer/dashboard.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('employer');
require_once __DIR__ . '/../includes/header.php';

$uid = $_SESSION['user_id'];

$totalJobs = $conn->query("SELECT COUNT(*) FROM jobs WHERE employer_id = $uid")->fetch_row()[0];
$totalApps = $conn->query("
    SELECT COUNT(*) FROM applications a
    JOIN jobs j ON j.id = a.job_id WHERE j.employer_id = $uid
")->fetch_row()[0];
$pending   = $conn->query("
    SELECT COUNT(*) FROM applications a
    JOIN jobs j ON j.id = a.job_id WHERE j.employer_id = $uid AND a.status = 'pending'
")->fetch_row()[0];

// Recent jobs
$recentJobs = $conn->query("
    SELECT j.*, (SELECT COUNT(*) FROM applications WHERE job_id = j.id) AS app_count
    FROM jobs j WHERE j.employer_id = $uid
    ORDER BY j.created_at DESC LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Employer Dashboard';
?>

<div class="container">
    <div class="page-header">
        <div>
            <h2>👋 Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h2>
            <p class="page-subtitle">Employer Dashboard — manage your job listings</p>
        </div>
        <a href="<?= BASE_URL ?>employer/post-job.php" class="btn btn-primary">+ Post New Job</a>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-number"><?= $totalJobs ?></div>
            <div class="stat-label">Jobs Posted</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $totalApps ?></div>
            <div class="stat-label">Total Applications</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $pending ?></div>
            <div class="stat-label">Pending Review</div>
        </div>
    </div>

    <h2 class="section-title">My Recent Jobs</h2>

    <?php if (empty($recentJobs)): ?>
        <div class="empty-state">
            <div class="icon">📝</div>
            <h3>No jobs posted yet</h3>
            <a href="<?= BASE_URL ?>employer/post-job.php" class="btn btn-primary mt-2">Post Your First Job</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Title</th><th>Location</th><th>Salary</th><th>Applications</th><th>Posted</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($recentJobs as $j): ?>
                    <tr>
                        <td class="fw-bold"><?= htmlspecialchars($j['title']) ?></td>
                        <td>📍 <?= htmlspecialchars($j['location']) ?></td>
                        <td>RM <?= number_format($j['salary'],2) ?></td>
                        <td><span class="badge badge-pending"><?= $j['app_count'] ?> applicant<?= $j['app_count'] != 1 ? 's' : '' ?></span></td>
                        <td class="text-muted"><?= date('d M Y', strtotime($j['created_at'])) ?></td>
                        <td><a href="<?= BASE_URL ?>employer/applications.php?job_id=<?= $j['id'] ?>" class="btn btn-outline btn-sm">View Apps</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
