<?php
// worker/dashboard.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('worker');
require_once __DIR__ . '/../includes/header.php';

$uid = $_SESSION['user_id'];

// Stats
$totalJobs = $conn->query("SELECT COUNT(*) FROM jobs")->fetch_row()[0];
$myApps    = $conn->query("SELECT COUNT(*) FROM applications WHERE worker_id = $uid")->fetch_row()[0];
$accepted  = $conn->query("SELECT COUNT(*) FROM applications WHERE worker_id = $uid AND status = 'accepted'")->fetch_row()[0];

// Recent jobs
$recent = $conn->query("
    SELECT j.*, u.name AS employer_name
    FROM jobs j JOIN users u ON u.id = j.employer_id
    ORDER BY j.created_at DESC LIMIT 4
")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Worker Dashboard';
?>

<div class="container">
    <div class="page-header">
        <div>
            <h2>👋 Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h2>
            <p class="page-subtitle">Worker Dashboard — find and apply for jobs</p>
        </div>
        <a href="<?= BASE_URL ?>worker/jobs.php" class="btn btn-primary">Browse All Jobs</a>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-number"><?= $totalJobs ?></div>
            <div class="stat-label">Jobs Available</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $myApps ?></div>
            <div class="stat-label">My Applications</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $accepted ?></div>
            <div class="stat-label">Accepted</div>
        </div>
    </div>

    <h2 class="section-title">Latest Opportunities</h2>
    <?php if (empty($recent)): ?>
        <div class="empty-state"><div class="icon">💼</div><h3>No jobs yet</h3></div>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach ($recent as $job): ?>
            <div class="card">
                <div class="card-title"><?= htmlspecialchars($job['title']) ?></div>
                <div class="card-meta">
                    <span>🏢 <?= htmlspecialchars($job['employer_name']) ?></span>
                    <span>📍 <?= htmlspecialchars($job['location']) ?></span>
                </div>
                <p class="text-muted" style="font-size:.88rem;margin-bottom:1rem;">
                    <?= htmlspecialchars(mb_substr($job['description'], 0, 100)) ?>…
                </p>
                <div class="d-flex justify-between align-center">
                    <span class="salary-badge" style="font-size:.85rem;">RM <?= number_format($job['salary'],2) ?></span>
                    <a href="<?= BASE_URL ?>worker/job-details.php?id=<?= $job['id'] ?>" class="btn btn-primary btn-sm">View</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
