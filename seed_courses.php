<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

// Ensure we have a teacher to assign these to
$teacher_res = mysqli_query($conn, "SELECT user_id FROM users WHERE role='teacher' LIMIT 1");
$teacher = mysqli_fetch_assoc($teacher_res);
$tid = $teacher['user_id'] ?? 1;

$courses = [
    [
        'title' => 'Computer Networking and Communication',
        'category' => 'Networking',
        'desc' => 'Comprehensive guide to OSI models, TCP/IP, routing, switching, and network security.',
        'dept' => 'Information Systems',
        'quizzes' => [
            ['title' => 'Introduction to OSI Model', 'questions' => [
                ['q' => 'Which layer is responsible for routing?', 'a' => 'Network Layer', 'b' => 'Data Link Layer', 'c' => 'Transport Layer', 'd' => 'Physical Layer', 'ans' => 'a'],
                ['q' => 'What does HTTP stand for?', 'a' => 'Hyper Transfer Text Protocol', 'b' => 'Hypertext Transfer Protocol', 'c' => 'High Text Transfer Protocol', 'd' => 'Hypertext Total Protocol', 'ans' => 'b']
            ]]
        ]
    ],
    [
        'title' => 'Operating System',
        'category' => 'Software Engineering',
        'desc' => 'Learn about process management, memory allocation, file systems, and concurrency.',
        'dept' => 'Information Systems',
        'quizzes' => [
            ['title' => 'Process Management Basics', 'questions' => [
                ['q' => 'What is a process?', 'a' => 'A program in execution', 'b' => 'A stored file', 'c' => 'A hardware component', 'd' => 'A user command', 'ans' => 'a'],
                ['q' => 'What is deadlock?', 'a' => 'A fast execution', 'b' => 'A state where processes are waiting for each other', 'c' => 'A system shutdown', 'd' => 'A disk error', 'ans' => 'b']
            ]]
        ]
    ],
    [
        'title' => 'System Administration',
        'category' => 'IT Management',
        'desc' => 'Managing server infrastructure, user permissions, backup strategies, and automation.',
        'dept' => 'Information Systems',
        'quizzes' => [
            ['title' => 'Linux User Management', 'questions' => [
                ['q' => 'Which command is used to add a user?', 'a' => 'newuser', 'b' => 'useradd', 'c' => 'addusercmd', 'd' => 'makeuser', 'ans' => 'b'],
                ['q' => 'What is the root user ID?', 'a' => '1000', 'b' => '0', 'c' => '1', 'd' => '500', 'ans' => 'b']
            ]]
        ]
    ],
    [
        'title' => 'Mobile App Development',
        'category' => 'Software Engineering',
        'desc' => 'Building cross-platform apps using modern frameworks and mobile UI design principles.',
        'dept' => 'Information Systems',
        'quizzes' => [
            ['title' => 'Introduction to Mobile Apps', 'questions' => [
                ['q' => 'What is a native app?', 'a' => 'An app that runs on web', 'b' => 'An app built for a specific platform', 'c' => 'A cross-platform app', 'd' => 'A cloud app', 'ans' => 'b']
            ]]
        ]
    ]
];

foreach ($courses as $c) {
    // Check if course already exists
    $check = mysqli_query($conn, "SELECT course_id FROM courses WHERE title='".mysqli_real_escape_string($conn, $c['title'])."'");
    if (mysqli_num_rows($check) > 0) continue;

    $stmt = mysqli_prepare($conn, "INSERT INTO courses (teacher_id, title, description, department, category, status) VALUES (?,?,?,?,?, 'active')");
    mysqli_stmt_bind_param($stmt, 'issss', $tid, $c['title'], $c['desc'], $c['dept'], $c['category']);
    mysqli_stmt_execute($stmt);
    $cid = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    foreach ($c['quizzes'] as $q) {
        mysqli_query($conn, "INSERT INTO quizzes (course_id, title, duration_minutes) VALUES ($cid, '".mysqli_real_escape_string($conn, $q['title'])."', 20)");
        $qid = mysqli_insert_id($conn);
        foreach ($q['questions'] as $qs) {
            $qst = mysqli_prepare($conn, "INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?,?,?,?,?,?,?)");
            mysqli_stmt_bind_param($qst, 'issssss', $qid, $qs['q'], $qs['a'], $qs['b'], $qs['c'], $qs['d'], $qs['ans']);
            mysqli_stmt_execute($qst);
            mysqli_stmt_close($qst);
        }
    }
}

echo "Successfully seeded " . count($courses) . " courses and their quizzes.";
?>
