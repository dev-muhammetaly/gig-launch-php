<?php
// login.php

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();

redirectIfLoggedIn();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $error = 'Please enter your email and password.';
    } else {
        $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];

            if ($user['role'] === 'admin')    { header('Location: ' . BASE_URL . 'admin/dashboard.php');    exit; }
            if ($user['role'] === 'employer') { header('Location: ' . BASE_URL . 'employer/dashboard.php'); exit; }
            header('Location: ' . BASE_URL . 'worker/dashboard.php'); exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

if (isset($_GET['error']) && $_GET['error'] === 'unauthorized') {
    $error = 'You do not have permission to access that page.';
}

$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container-sm">
    <div style="text-align:center;margin-bottom:2rem;">
        <h1>Welcome Back</h1>
        <p class="text-muted">Log in to your GigLaunch account</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       placeholder="you@example.com" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Your password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">Log In</button>
        </form>
    </div>

    <div class="form-footer">
        Don't have an account? <a href="<?= BASE_URL ?>register.php">Register now</a>
    </div>

    <!-- Demo credentials hint -->
    <div class="alert alert-info mt-3" style="font-size:.82rem;">
        <strong>Demo accounts</strong> (password: <code>password</code>)<br>
        Worker: worker@demo.com &nbsp;|&nbsp; Employer: employer@demo.com &nbsp;|&nbsp; Admin: admin@giglaunch.com
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
