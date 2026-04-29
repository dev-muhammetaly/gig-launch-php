<?php
// worker/jobs.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('worker');
require_once __DIR__ . '/../includes/header.php';

$search   = trim($_GET['q'] ?? '');
$whereSql = '';
$params   = [];
$types    = '';

if ($search) {
    $whereSql = "WHERE j.title LIKE ? OR j.location LIKE ? OR j.description LIKE ?";
    $like = "%$search%";
    $params = [$like, $like, $like];
    $types  = 'sss';
}

$stmt = $conn->prepare("
    SELECT j.*, u.name AS employer_name
    FROM jobs j JOIN users u ON u.id = j.employer_id
    $whereSql
    ORDER BY j.created_at DESC
");

if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$jobs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pageTitle = 'Browse Jobs';
?>

<div class="container">
    <div class="page-header">
        <div>
            <h2>Browse Jobs</h2>
            <p class="page-subtitle"><?= count($jobs) ?> job<?= count($jobs) !== 1 ? 's' : '' ?> available</p>
        </div>
    </div>

    <!-- Search -->
    <form method="GET" style="margin-bottom:2rem;display:flex;gap:.75rem;flex-wrap:wrap;">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>"
               placeholder="Search jobs, locations…" style="flex:1;min-width:200px;">
        <button type="submit" class="btn btn-primary">Search</button>
        <?php if ($search): ?>
            <a href="<?= BASE_URL ?>worker/jobs.php" class="btn btn-outline">Clear</a>
        <?php endif; ?>
    </form>

    <?php if (empty($jobs)): ?>
        <div class="empty-state">
            <div class="icon">🔍</div>
            <h3>No jobs found</h3>
            <p>Try adjusting your search terms.</p>
        </div>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach ($jobs as $job): ?>
            <div class="card">
                <div class="card-title"><?= htmlspecialchars($job['title']) ?></div>
                <div class="card-meta">
                    <span>🏢 <?= htmlspecialchars($job['employer_name']) ?></span>
                    <span>📍 <?= htmlspecialchars($job['location']) ?></span>
                    <span>🗓 <?= date('d M Y', strtotime($job['created_at'])) ?></span>
                </div>
                <p class="text-muted" style="font-size:.88rem;margin-bottom:1rem;">
                    <?= htmlspecialchars(mb_substr($job['description'], 0, 110)) ?>…
                </p>
                <div class="d-flex justify-between align-center">
                    <span class="salary-badge" style="font-size:.85rem;">RM <?= number_format($job['salary'],2) ?></span>
                    <a href="<?= BASE_URL ?>worker/job-details.php?id=<?= $job['id'] ?>" class="btn btn-primary btn-sm">View &amp; Apply</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
