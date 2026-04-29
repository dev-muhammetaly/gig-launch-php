<?php
// index.php — Public landing page with latest jobs

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/header.php';

// Fetch latest 6 jobs
$result = $conn->query("
    SELECT j.*, u.name AS employer_name
    FROM jobs j
    JOIN users u ON u.id = j.employer_id
    ORDER BY j.created_at DESC
    LIMIT 6
");
$jobs = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<!-- HERO -->
<section class="hero">
    <div class="hero-eyebrow">✦ Find work. Hire talent.</div>
    <h1>Launch Your Next <span>Opportunity</span></h1>
    <p>GigLaunch connects skilled workers with employers who need them — fast, simple, and secure.</p>
    <div class="hero-actions">
        <?php if (!isLoggedIn()): ?>
            <a href="<?= BASE_URL ?>register.php?role=worker" class="btn btn-primary btn-lg">Find Work</a>
            <a href="<?= BASE_URL ?>register.php?role=employer" class="btn btn-outline btn-lg">Hire Talent</a>
        <?php else: ?>
            <?php if (currentRole() === 'worker'): ?>
                <a href="<?= BASE_URL ?>worker/jobs.php" class="btn btn-primary btn-lg">Browse Jobs</a>
            <?php elseif (currentRole() === 'employer'): ?>
                <a href="<?= BASE_URL ?>employer/post-job.php" class="btn btn-primary btn-lg">Post a Job</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<!-- LATEST JOBS -->
<div class="container">
    <h2 class="section-title">Latest Jobs</h2>

    <?php if (empty($jobs)): ?>
        <div class="empty-state">
            <div class="icon">💼</div>
            <h3>No jobs posted yet</h3>
            <p>Be the first employer to post an opportunity!</p>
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
                <p class="text-muted" style="font-size:.9rem;margin-bottom:1rem;">
                    <?= htmlspecialchars(mb_substr($job['description'], 0, 110)) ?>…
                </p>
                <div class="d-flex justify-between align-center">
                    <span class="salary-badge" style="font-size:.9rem;padding:.25rem .75rem;">
                        RM <?= number_format($job['salary'], 2) ?>
                    </span>
                    <?php if (isLoggedIn() && currentRole() === 'worker'): ?>
                        <a href="<?= BASE_URL ?>worker/job-details.php?id=<?= $job['id'] ?>" class="btn btn-primary btn-sm">View &amp; Apply</a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>login.php" class="btn btn-outline btn-sm">Login to Apply</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center;margin-top:2.5rem;">
            <?php if (isLoggedIn() && currentRole() === 'worker'): ?>
                <a href="<?= BASE_URL ?>worker/jobs.php" class="btn btn-outline">View All Jobs →</a>
            <?php elseif (!isLoggedIn()): ?>
                <a href="<?= BASE_URL ?>register.php" class="btn btn-outline">Register to See All →</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
