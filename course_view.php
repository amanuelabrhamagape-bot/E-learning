<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
if ($_SESSION['role'] === 'student') {
    header('Location: ' . BASE_URL . '/student/course_view.php?' . $_SERVER['QUERY_STRING']);
} else {
    header('Location: ' . BASE_URL . '/teacher/courses_manage.php');
}
exit;
