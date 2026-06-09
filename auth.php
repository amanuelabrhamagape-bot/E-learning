<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

function requireRole($role) {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        header('Location: ' . BASE_URL . '/login.php?error=unauthorized');
        exit;
    }
}

function isLoggedIn() { return isset($_SESSION['user_id']); }

function getCurrentUser() {
    return [
        'id'    => $_SESSION['user_id'] ?? null,
        'name'  => $_SESSION['name']    ?? 'User',
        'role'  => $_SESSION['role']    ?? null,
        'email' => $_SESSION['email']   ?? null,
    ];
}

function logActivity($conn, $student_id, $course_id, $action) {
    $stmt = mysqli_prepare($conn, "INSERT INTO activity_log (student_id, course_id, action) VALUES (?,?,?)");
    mysqli_stmt_bind_param($stmt, 'iis', $student_id, $course_id, $action);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function sanitize($conn, $val) {
    return mysqli_real_escape_string($conn, trim((string)$val));
}
