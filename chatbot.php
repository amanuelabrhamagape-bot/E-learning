<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireRole('student');
header('Location: ' . BASE_URL . '/student/chatbot.php');
exit;
