<?php
require_once 'config/db.php';

echo "<h1>Database Health Check</h1>";

$tables = ['users', 'courses', 'enrollments', 'materials', 'quizzes', 'questions', 'quiz_results', 'activity_log'];
foreach ($tables as $table) {
    $res = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($res) > 0) {
        $count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM $table"))['c'];
        echo "<p>✅ Table <strong>$table</strong> exists ($count records).</p>";
    } else {
        echo "<p>❌ Table <strong>$table</strong> MISSING!</p>";
    }
}

// Check for total=0 in quiz_results
$res = mysqli_query($conn, "SELECT COUNT(*) c FROM quiz_results WHERE total=0");
$zero_total = mysqli_fetch_assoc($res)['c'];
if ($zero_total > 0) {
    echo "<p>⚠️ Found $zero_total records in quiz_results with total=0. This may cause division by zero errors.</p>";
} else {
    echo "<p>✅ No division by zero risks found in quiz_results.</p>";
}

// Check for orphaned records
$orphans = mysqli_query($conn, "SELECT COUNT(*) c FROM enrollments WHERE student_id NOT IN (SELECT user_id FROM users)");
$orphan_count = mysqli_fetch_assoc($orphans)['c'];
if ($orphan_count > 0) {
    echo "<p>⚠️ Found $orphan_count orphaned enrollments (pointing to non-existent users).</p>";
} else {
    echo "<p>✅ Foreign key integrity looks good.</p>";
}

echo "<hr><p><a href='setup.php'>Run Setup Wizard</a> | <a href='index.php'>Go to Home</a></p>";
?>
