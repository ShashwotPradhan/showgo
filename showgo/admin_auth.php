<?php
// Ensure session started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Standardize admin session checks:
// Accept any of the common session keys used across the app:
// - admin_id / admin_logged_in
// - admins_id / admins_logged_in
// - role === 'admin'
$admin_ok = false;

if (!empty($_SESSION['admin_id']) && !empty($_SESSION['admin_logged_in'])) {
    $admin_ok = true;
} elseif (!empty($_SESSION['admins_id']) && !empty($_SESSION['admins_logged_in'])) {
    // normalize to admin_id for other code expecting that key
    $_SESSION['admin_id'] = $_SESSION['admins_id'];
    $_SESSION['admin_logged_in'] = $_SESSION['admins_logged_in'];
    $admin_ok = true;
} elseif (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin' && !empty($_SESSION['user_id']) === false) {
    // role-based session without explicit admin_id — allow but keep minimal
    $admin_ok = true;
}

if (!$admin_ok) {
    // Prevent caching of protected pages and redirect to login
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Location: admin-login.php');
    exit();
}

// Optional: rotate session id for extra safety if newly authenticated recently
// if (!isset($_SESSION['admin_session_rotated'])) {
//     session_regenerate_id(true);
//     $_SESSION['admin_session_rotated'] = time();
//}
?>
