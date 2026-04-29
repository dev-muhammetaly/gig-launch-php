<?php
// admin/dashboard.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';

// System stats
$totalUsers     = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$totalWorkers   = $conn->query("SELECT COUNT(*) FROM users WHERE role='worker'")->fetch_row()[0];
$totalEmployers = $conn->query("SELECT COUNT(*) FROM users WHERE role='employer'")->fetch_row()[0];
$totalJobs      = $conn->query("SELECT COUNT(*) FROM jobs")->fetch_row()[0];
$totalApps      = $conn->query("SELECT COUNT(*) FROM applications")->fetch_row()[0];
$pendingApps    = $conn->query("SELECT COUNT(*) FROM applications WHERE status='pending'")->fetch_row()[0];

// Recent users
$recentUsers = $conn->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

// Recent jobs
$recentJobs = $conn->query("
    SELECT j.id, j.title, j.location, j.salary, j.created_at, u.name AS employer_name
    FROM jobs j JOIN users u ON u.id = j.employer_id
    ORDER BY j.created_at DESC LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Admin Dashboard';
?>

<div class="container">
    <div class="page-header">
        <div>
            <h2>🛡 Admin Dashboard</h2>
            <p class="page-subtitle">System overview and management controls</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="stat-grid" style="grid-template-columns:repeat(auto-fill,minmax(160px,1fr));">
        <div class="stat-card">
            <div class="stat-number"><?= $totalUsers ?></div>
            <div class="stat-label">Total Users</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $totalWorkers ?></div>
            <div class="stat-label">Workers</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $totalEmployers ?></div>
            <div class="stat-label">Employers</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $totalJobs ?></div>
            <div class="stat-label">Jobs</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $totalApps ?></div>
            <div class="stat-label">Applications</div>
        </div>
        <div class="stat-card">
            <div class="stat-number text-accent"><?= $pendingApps ?></div>
            <div class="stat-label">Pending Apps</div>
        </div>
    </div>

    <!-- Quick Links -->
    <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-bottom:2.5rem;">
        <a href="<?= BASE_URL ?>admin/manage-users.php"        class="btn btn-outline">👥 Manage Users</a>
        <a href="<?= BASE_URL ?>admin/manage-jobs.php"         class="btn btn-outline">💼 Manage Jobs</a>
        <a href="<?= BASE_URL ?>admin/manage-applications.php" class="btn btn-outline">📋 Manage Applications</a>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;flex-wrap:wrap;">
        <!-- Recent Users -->
        <div>
            <h2 class="section-title">Recent Users</h2>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Name</th><th>Role</th><th>Joined</th></tr></thead>
                    <tbody>
                        <?php foreach ($recentUsers as $u): ?>
                        <tr>
                            <td>
                                <div class="fw-bold"><?= htmlspecialchars($u['name']) ?></div>
                                <div class="text-muted" style="font-size:.8rem;"><?= htmlspecialchars($u['email']) ?></div>
                            </td>
                            <td><span class="badge badge-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
                            <td class="text-muted"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Jobs -->
        <div>
            <h2 class="section-title">Recent Jobs</h2>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Title</th><th>Employer</th><th>Salary</th></tr></thead>
                    <tbody>
                        <?php foreach ($recentJobs as $j): ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($j['title']) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($j['employer_name']) ?></td>
                            <td>RM <?= number_format($j['salary'],2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
