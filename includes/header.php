<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();

$currentRole = $_SESSION['role'] ?? '';
$currentName = $_SESSION['name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — GigLaunch' : 'GigLaunch' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="<?= BASE_URL ?>index.php" class="nav-brand">
            <span class="brand-icon">⚡</span> GigLaunch
        </a>

        <div class="nav-links">
            <?php if (!isLoggedIn()): ?>
                <a href="<?= BASE_URL ?>index.php" class="nav-link">Jobs</a>
                <a href="<?= BASE_URL ?>login.php" class="nav-link">Login</a>
                <a href="<?= BASE_URL ?>register.php" class="btn btn-primary btn-sm">Register</a>

            <?php elseif ($currentRole === 'worker'): ?>
                <a href="<?= BASE_URL ?>worker/dashboard.php" class="nav-link">Dashboard</a>
                <a href="<?= BASE_URL ?>worker/jobs.php" class="nav-link">Browse Jobs</a>
                <a href="<?= BASE_URL ?>worker/my-applications.php" class="nav-link">My Applications</a>
                <span class="nav-user">👋 <?= htmlspecialchars($currentName) ?></span>
                <a href="<?= BASE_URL ?>logout.php" class="btn btn-outline btn-sm">Logout</a>

            <?php elseif ($currentRole === 'employer'): ?>
                <a href="<?= BASE_URL ?>employer/dashboard.php" class="nav-link">Dashboard</a>
                <a href="<?= BASE_URL ?>employer/post-job.php" class="nav-link">Post Job</a>
                <a href="<?= BASE_URL ?>employer/my-jobs.php" class="nav-link">My Jobs</a>
                <a href="<?= BASE_URL ?>employer/applications.php" class="nav-link">Applications</a>
                <span class="nav-user">👋 <?= htmlspecialchars($currentName) ?></span>
                <a href="<?= BASE_URL ?>logout.php" class="btn btn-outline btn-sm">Logout</a>

            <?php elseif ($currentRole === 'admin'): ?>
                <a href="<?= BASE_URL ?>admin/dashboard.php" class="nav-link">Dashboard</a>
                <a href="<?= BASE_URL ?>admin/manage-users.php" class="nav-link">Users</a>
                <a href="<?= BASE_URL ?>admin/manage-jobs.php" class="nav-link">Jobs</a>
                <a href="<?= BASE_URL ?>admin/manage-applications.php" class="nav-link">Applications</a>
                <span class="nav-user nav-admin">🛡 Admin</span>
                <a href="<?= BASE_URL ?>logout.php" class="btn btn-danger btn-sm">Logout</a>
            <?php endif; ?>
        </div>

        <button class="nav-toggle" onclick="document.querySelector('.nav-links').classList.toggle('open')">☰</button>
    </div>
</nav>

<main class="main-content">
