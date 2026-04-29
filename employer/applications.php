<?php
// employer/applications.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('employer');
require_once __DIR__ . '/../includes/header.php';

$uid    = $_SESSION['user_id'];
$job_id = (int)($_GET['job_id'] ?? 0);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'], $_POST['status'])) {
    $app_id    = (int)$_POST['app_id'];
    $newStatus = $_POST['status'];
    $allowed   = ['pending', 'reviewed', 'accepted', 'rejected'];
    if (in_array($newStatus, $allowed)) {
        // Only update if the application belongs to this employer's job
        $upd = $conn->prepare("
            UPDATE applications a
            JOIN jobs j ON j.id = a.job_id
            SET a.status = ?
            WHERE a.id = ? AND j.employer_id = ?
        ");
        $upd->bind_param('sii', $newStatus, $app_id, $uid);
        $upd->execute();
        $upd->close();
    }
    $redirect = BASE_URL . 'employer/applications.php' . ($job_id ? "?job_id=$job_id" : '');
    header("Location: $redirect");
    exit;
}

// Build query
if ($job_id) {
    // Verify job belongs to this employer
    $chk = $conn->prepare("SELECT id, title FROM jobs WHERE id = ? AND employer_id = ?");
    $chk->bind_param('ii', $job_id, $uid);
    $chk->execute();
    $currentJob = $chk->get_result()->fetch_assoc();
    $chk->close();
    if (!$currentJob) { header('Location: ' . BASE_URL . 'employer/my-jobs.php'); exit; }

    $stmt = $conn->prepare("
        SELECT a.*, u.name AS worker_name, u.email AS worker_email,
               j.title AS job_title
        FROM applications a
        JOIN users u ON u.id = a.worker_id
        JOIN jobs  j ON j.id = a.job_id
        WHERE a.job_id = ?
        ORDER BY a.created_at DESC
    ");
    $stmt->bind_param('i', $job_id);
} else {
    $stmt = $conn->prepare("
        SELECT a.*, u.name AS worker_name, u.email AS worker_email,
               j.title AS job_title
        FROM applications a
        JOIN users u ON u.id = a.worker_id
        JOIN jobs  j ON j.id = a.job_id
        WHERE j.employer_id = ?
        ORDER BY a.created_at DESC
    ");
    $stmt->bind_param('i', $uid);
    $currentJob = null;
}

$stmt->execute();
$apps = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pageTitle = 'Applications';
?>

<div class="container">
    <div class="page-header">
        <div>
            <h2><?= $currentJob ? 'Applications for: ' . htmlspecialchars($currentJob['title']) : 'All Applications' ?></h2>
            <p class="page-subtitle"><?= count($apps) ?> application<?= count($apps) !== 1 ? 's' : '' ?></p>
        </div>
        <a href="<?= BASE_URL ?>employer/my-jobs.php" class="btn btn-outline">← My Jobs</a>
    </div>

    <?php if (empty($apps)): ?>
        <div class="empty-state">
            <div class="icon">📬</div>
            <h3>No applications yet</h3>
            <p>Applications will appear here once workers apply for your jobs.</p>
        </div>
    <?php else: ?>
        <div style="display:flex;flex-direction:column;gap:1.25rem;">
            <?php foreach ($apps as $app): ?>
            <div class="card">
                <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:.75rem;">
                    <div>
                        <div class="card-title" style="margin-bottom:.25rem;">
                            <?= htmlspecialchars($app['worker_name']) ?>
                            <span class="text-muted fw-bold" style="font-size:.9rem;"> — applied for </span>
                            <span class="text-accent"><?= htmlspecialchars($app['job_title']) ?></span>
                        </div>
                        <div class="card-meta">
                            <span>✉ <?= htmlspecialchars($app['worker_email']) ?></span>
                            <span>🗓 <?= date('d M Y', strtotime($app['created_at'])) ?></span>
                        </div>
                    </div>
                    <span class="badge badge-<?= $app['status'] ?>" style="height:fit-content;"><?= ucfirst($app['status']) ?></span>
                </div>

                <div style="background:var(--surface2);border-radius:var(--radius);padding:1rem;margin-bottom:1rem;font-size:.9rem;line-height:1.7;color:var(--text-muted);">
                    <strong style="color:var(--text);">Cover Message:</strong><br>
                    <?= nl2br(htmlspecialchars($app['message'])) ?>
                </div>

                <!-- Status update form -->
                <form method="POST" style="display:flex;gap:.75rem;align-items:center;flex-wrap:wrap;">
                    <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                    <label style="font-size:.82rem;text-transform:none;letter-spacing:0;color:var(--text-muted);">Update Status:</label>
                    <select name="status" style="width:auto;padding:.4rem .8rem;font-size:.85rem;">
                        <?php foreach (['pending','reviewed','accepted','rejected'] as $s): ?>
                            <option value="<?= $s ?>" <?= $app['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm">Update</button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
