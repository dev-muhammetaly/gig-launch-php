<?php
// register.php

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();

redirectIfLoggedIn();

$error   = '';
$success = '';
$preRole = in_array($_GET['role'] ?? '', ['worker', 'employer']) ? $_GET['role'] : 'worker';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $role     = $_POST['role']          ?? 'worker';

    // Validation
    if (!$name || !$email || !$password || !in_array($role, ['worker','employer'])) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        // Check duplicate email
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'That email is already registered.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $ins->bind_param('ssss', $name, $email, $hashed, $role);
            if ($ins->execute()) {
                $success = 'Account created! You can now log in.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
            $ins->close();
        }
        $stmt->close();
    }
}

$pageTitle = 'Register';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container-sm">
    <div style="text-align:center;margin-bottom:2rem;">
        <h1>Create Account</h1>
        <p class="text-muted">Join GigLaunch and start your journey</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success">✓ <?= htmlspecialchars($success) ?>
            <a href="<?= BASE_URL ?>login.php">Login here →</a>
        </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name"
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                       placeholder="Your full name" required>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Minimum 6 characters" required>
            </div>
            <div class="form-group">
                <label for="role">I am a…</label>
                <select id="role" name="role" required>
                    <option value="worker"   <?= ($preRole==='worker'  ||($_POST['role']??'')=='worker')   ? 'selected' : '' ?>>👷 Worker — Looking for jobs</option>
                    <option value="employer" <?= ($preRole==='employer'||($_POST['role']??'')=='employer') ? 'selected' : '' ?>>🏢 Employer — Hiring talent</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">Create Account</button>
        </form>
    </div>

    <div class="form-footer">
        Already have an account? <a href="<?= BASE_URL ?>login.php">Log in</a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
