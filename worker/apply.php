<?php
// worker/apply.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('worker');

$job_id = (int)($_GET['job_id'] ?? $_POST['job_id'] ?? 0);
if (!$job_id) { header('Location: ' . BASE_URL . 'worker/jobs.php'); exit; }

// Fetch job
$stmt = $conn->prepare("SELECT id, title FROM jobs WHERE id = ?");
$stmt->bind_param('i', $job_id);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$job) { header('Location: ' . BASE_URL . 'worker/jobs.php'); exit; }

$uid   = $_SESSION['user_id'];
$error = $success = '';

// Check already applied
$chk = $conn->prepare("SELECT id FROM applications WHERE job_id = ? AND worker_id = ?");
$chk->bind_param('ii', $job_id, $uid);
$chk->execute();
$chk->store_result();
if ($chk->num_rows > 0) {
    header('Location: ' . BASE_URL . 'worker/my-applications.php');
    exit;
}
$chk->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message'] ?? '');
    if (!$message) {
        $error = 'Please write a cover message.';
    } else {
        $ins = $conn->prepare("INSERT INTO applications (job_id, worker_id, message) VALUES (?, ?, ?)");
        $ins->bind_param('iis', $job_id, $uid, $message);
        if ($ins->execute()) {
            $success = 'Application submitted successfully!';
        } else {
            $error = 'Failed to submit application. Please try again.';
        }
        $ins->close();
    }
}

$pageTitle = 'Apply — ' . htmlspecialchars($job['title']);
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container-sm">
    <a href="<?= BASE_URL ?>worker/job-details.php?id=<?= $job_id ?>" class="btn btn-outline btn-sm mb-3">← Back to Job</a>

    <div style="margin-bottom:1.5rem;">
        <h2>Apply for Job</h2>
        <p class="text-muted"><?= htmlspecialchars($job['title']) ?></p>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success">✓ <?= htmlspecialchars($success) ?></div>
        <a href="<?= BASE_URL ?>worker/my-applications.php" class="btn btn-primary">View My Applications</a>
    <?php else: ?>
        <?php if ($error): ?>
            <div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <div class="form-card">
            <form method="POST">
                <input type="hidden" name="job_id" value="<?= $job_id ?>">
                <div class="form-group">
                    <label for="message">Cover Message</label>
                    <textarea id="message" name="message" rows="7"
                              placeholder="Introduce yourself and explain why you're a great fit for this role…" required
                    ><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg">Submit Application</button>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
