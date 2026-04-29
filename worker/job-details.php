<?php
// worker/job-details.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('worker');

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: ' . BASE_URL . 'worker/jobs.php'); exit; }

$stmt = $conn->prepare("
    SELECT j.*, u.name AS employer_name
    FROM jobs j JOIN users u ON u.id = j.employer_id
    WHERE j.id = ?
");
$stmt->bind_param('i', $id);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$job) { header('Location: ' . BASE_URL . 'worker/jobs.php'); exit; }

// Check if already applied
$uid = $_SESSION['user_id'];
$chk = $conn->prepare("SELECT id, status FROM applications WHERE job_id = ? AND worker_id = ?");
$chk->bind_param('ii', $id, $uid);
$chk->execute();
$existing = $chk->get_result()->fetch_assoc();
$chk->close();

$pageTitle = htmlspecialchars($job['title']);
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container" style="max-width:860px;">
    <a href="<?= BASE_URL ?>worker/jobs.php" class="btn btn-outline btn-sm mb-3">← Back to Jobs</a>

    <div class="job-detail-header">
        <h1><?= htmlspecialchars($job['title']) ?></h1>
        <div class="card-meta mt-1">
            <span>🏢 <?= htmlspecialchars($job['employer_name']) ?></span>
            <span>📍 <?= htmlspecialchars($job['location']) ?></span>
            <span>🗓 Posted <?= date('d M Y', strtotime($job['created_at'])) ?></span>
        </div>
        <div class="salary-badge">💰 RM <?= number_format($job['salary'], 2) ?> / month</div>
    </div>

    <div class="card mb-3">
        <h3 class="mb-2">Job Description</h3>
        <p style="line-height:1.8;white-space:pre-wrap;"><?= htmlspecialchars($job['description']) ?></p>
    </div>

    <?php if ($existing): ?>
        <div class="alert alert-info">
            ✓ You have already applied for this job.
            Status: <span class="badge badge-<?= $existing['status'] ?>"><?= ucfirst($existing['status']) ?></span>
        </div>
        <a href="<?= BASE_URL ?>worker/my-applications.php" class="btn btn-outline">View My Applications</a>
    <?php else: ?>
        <div class="card">
            <h3 class="mb-3">Apply for this Job</h3>
            <a href="<?= BASE_URL ?>worker/apply.php?job_id=<?= $job['id'] ?>" class="btn btn-primary btn-lg">
                Apply Now →
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
