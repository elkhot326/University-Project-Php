<?php
// auth.php - Included at the top of protected pages
// Usage:
//   require_once 'auth.php'; -> requires any logged-in user
//   $require_role = 'admin'; require_once 'auth.php';  -> requires admin
//   $require_role = 'student'; require_once 'auth.php'; -> requires student

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If user is not logged in, redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit;
}

// If a specific role is required, check it
if (isset($require_role) && $_SESSION['user_role'] !== $require_role) {
    // Redirect to their own dashboard if wrong role
    if ($_SESSION['user_role'] === 'admin') {
        header("Location: /admin/dashboard.php");
    } else {
        header("Location: /student/dashboard.php");
    }
    exit;
}
