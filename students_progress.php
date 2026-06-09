<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireRole('teacher');
header('Location: ' . BASE_URL . '/teacher/students_progress.php?' . $_SERVER['QUERY_STRING']);
exit;
