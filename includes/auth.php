<?php
// includes/auth.php — Session protection and role-based access

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Require the user to be logged in.
 * Redirects to login page if not authenticated.
 */
function requireLogin() {
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . 'login.php');
        exit;
    }
}

/**
 * Require a specific role.
 * Redirects to login if not authenticated or wrong role.
 */
function requireRole(string $role) {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        header('Location: ' . BASE_URL . 'login.php?error=unauthorized');
        exit;
    }
}

/**
 * Redirect authenticated users to their dashboard.
 */
function redirectIfLoggedIn() {
    if (!empty($_SESSION['user_id'])) {
        $role = $_SESSION['role'];
        if ($role === 'admin')    { header('Location: ' . BASE_URL . 'admin/dashboard.php');    exit; }
        if ($role === 'employer') { header('Location: ' . BASE_URL . 'employer/dashboard.php'); exit; }
        if ($role === 'worker')   { header('Location: ' . BASE_URL . 'worker/dashboard.php');   exit; }
    }
}

/**
 * Check if user is logged in (boolean).
 */
function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']);
}

/**
 * Get current user's role.
 */
function currentRole(): string {
    return $_SESSION['role'] ?? '';
}
