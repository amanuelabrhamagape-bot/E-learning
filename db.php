<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'elearning_db');
define('BASE_URL', 'http://localhost/E-learning');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$conn) {
    die('<div style="font-family:sans-serif;padding:40px;background:#fee2e2;color:#991b1b;border-radius:8px;margin:20px;">
        <h2>&#9888; Database Connection Error</h2>
        <p>Could not connect to MySQL. Ensure XAMPP is running and database <strong>elearning_db</strong> exists.</p>
        <p>Error: ' . mysqli_connect_error() . '</p>
        <p>Run <a href="/E-learning/setup.php">setup.php</a> first.</p>
    </div>');
}
mysqli_set_charset($conn, 'utf8mb4');
