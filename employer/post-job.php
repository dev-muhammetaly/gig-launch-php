<?php
// employer/post-job.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('employer');
require_once __DIR__ . '/../includes/header.php';

$uid     = $_SESSION['user_id'];
$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']       ?? '');
    $description = trim($_POST['description'] ?? '');
    $location    = trim($_POST['location']    ?? '');
    $salary      = trim($_POST['salary']      ?? '');

    if (!$title || !$description || !$location || $salary === '') {
        $error = 'All fields are required.';
    } elseif (!is_numeric($salary) || $salary < 0) {
        $error = 'Please enter a valid salary amount.';
    } else {
        $salary = (float)$salary;
        $stmt = $conn->prepare("INSERT INTO jobs (title, description, location, salary, employer_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssdi', $title, $description, $location, $salary, $uid);
        if ($stmt->execute()) {
            $success = 'Job posted successfully!';
        } else {
            $error = 'Failed to post job. Please try again.';
        }
        $stmt->close();
    }
}

$pageTitle = 'Post a Job';
?>

<div class="container" style="max-width:720px;">
    <div class="page-header">
        <div>
            <h2>Post a New Job</h2>
            <p class="page-subtitle">Fill in the details to attract the right candidates</p>
        </div>
        <a href="<?= BASE_URL ?>employer/my-jobs.php" class="btn btn-outline">My Jobs</a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success">✓ <?= htmlspecialchars($success) ?></div>
        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
            <a href="<?= BASE_URL ?>employer/my-jobs.php" class="btn btn-primary">View My Jobs</a>
            <a href="<?= BASE_URL ?>employer/post-job.php" class="btn btn-outline">Post Another</a>
        </div>
    <?php else: ?>
        <?php if ($error): ?>
            <div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="form-card">
            <form method="POST">
                <div class="form-group">
                    <label for="title">Job Title</label>
                    <input type="text" id="title" name="title"
                           value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
                           placeholder="e.g. Senior PHP Developer" required>
                </div>

                <div class="form-group">
                    <label for="description">Job Description</label>
                    <textarea id="description" name="description" rows="8"
                              placeholder="Describe the role, responsibilities, requirements and benefits…" required
                    ><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div class="form-group">
                        <label for="location">Location</label>
                        <input type="text" id="location" name="location"
                               value="<?= htmlspecialchars($_POST['location'] ?? '') ?>"
                               placeholder="e.g. Kuala Lumpur / Remote" required>
                    </div>
                    <div class="form-group">
                        <label for="salary">Monthly Salary (RM)</label>
                        <input type="number" id="salary" name="salary" min="0" step="100"
                               value="<?= htmlspecialchars($_POST['salary'] ?? '') ?>"
                               placeholder="e.g. 5000" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">Publish Job</button>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
