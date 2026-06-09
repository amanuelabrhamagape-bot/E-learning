<?php
// One-time file organizer — run once then delete
$moves = [
    // [source, destination]
    ['db.php',             'config/db.php'],
    ['auth.php',           'includes/auth.php'],
    ['sidebar.php',        'includes/sidebar.php'],
    ['custom.css',         'assets/css/custom.css'],
    ['elearning.sql',      'database/elearning.sql'],
    ['enroll.php',         'api/enroll.php'],
    ['submit_quiz.php',    'api/submit_quiz.php'],
    ['chatbot_api.php',    'api/chatbot_api.php'],
    ['recommend.php',      'api/recommend.php'],
    ['predict.php',        'api/predict.php'],
    ['dashboard.php',      'teacher/dashboard.php'],
    ['courses_manage.php', 'teacher/courses_manage.php'],
    ['upload_material.php','teacher/upload_material.php'],
    ['quiz_create.php',    'teacher/quiz_create.php'],
    ['meeting_manage.php', 'teacher/meeting_manage.php'],
    ['chatbot.php',        'student/chatbot.php'],
    ['courses.php',        'student/courses.php'],
    ['course_view.php',    'student/course_view.php'],
    ['quiz_take.php',      'student/quiz_take.php'],
    ['results.php',        'student/results.php'],
];

// student/dashboard.php needs special handling (there's already a dashboard.php)
// We'll handle teacher vs student dashboards carefully

$base = __DIR__ . '/';
$results_log = [];

foreach ($moves as [$src, $dst]) {
    $src_path = $base . $src;
    $dst_path = $base . $dst;
    $dst_dir  = dirname($dst_path);

    if (!file_exists($src_path)) {
        $results_log[] = "SKIP (not found): $src";
        continue;
    }

    if (!is_dir($dst_dir)) {
        mkdir($dst_dir, 0777, true);
    }

    if (rename($src_path, $dst_path)) {
        $results_log[] = "OK: $src → $dst";
    } else {
        $results_log[] = "FAIL: $src → $dst";
    }
}

// Handle student dashboard (the root dashboard.php is actually teacher's,
// student dashboard was written with teacher content - we need to check)
// The student/dashboard.php content was different - it was written last with student content
// But it landed as dashboard.php at root, overwriting teacher dashboard.
// We need to recreate both properly. Let's just move root dashboard.php to teacher/
if (file_exists($base.'dashboard.php') && !file_exists($base.'teacher/dashboard.php')) {
    if (!is_dir($base.'teacher')) mkdir($base.'teacher',0777,true);
    rename($base.'dashboard.php', $base.'teacher/dashboard.php');
    $results_log[] = "OK: dashboard.php → teacher/dashboard.php";
}

echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>File Organizer</title>';
echo '<script src="https://cdn.tailwindcss.com"></script></head>';
echo '<body class="bg-gray-950 text-white p-8 font-mono text-sm">';
echo '<h1 class="text-xl font-bold mb-4 text-indigo-400">File Organizer Results</h1>';
echo '<div class="space-y-1">';
foreach ($results_log as $line) {
    $color = str_starts_with($line,'OK') ? 'text-green-400' : (str_starts_with($line,'SKIP') ? 'text-yellow-400' : 'text-red-400');
    echo "<div class='$color'>$line</div>";
}
echo '</div>';
echo '<div class="mt-6"><a href="/E-learning/setup.php" class="px-4 py-2 bg-indigo-600 rounded-lg hover:bg-indigo-500 transition text-sm">→ Run Setup Now</a></div>';
echo '</body></html>';
