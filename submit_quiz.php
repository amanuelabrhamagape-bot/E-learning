<?php
require_once '../config/db.php';
require_once '../includes/auth.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'student') {
    header('Location: '.BASE_URL.'/login.php'); exit;
}

$quiz_id    = (int)($_POST['quiz_id']??0);
$student_id = (int)$_SESSION['user_id'];
if (!$quiz_id) { header('Location: '.BASE_URL.'/student/courses.php'); exit; }

$qres = mysqli_query($conn,"SELECT * FROM questions WHERE quiz_id=$quiz_id");
$questions = [];
while($q=mysqli_fetch_assoc($qres)) $questions[$q['question_id']] = $q;

$score = 0; $total = count($questions);
foreach($questions as $qid => $q) {
    $ans = $_POST['answer_'.$qid]??'';
    if ($ans === $q['correct_option']) $score++;
}

$stmt = mysqli_prepare($conn,"INSERT INTO quiz_results (student_id,quiz_id,score,total) VALUES (?,?,?,?)");
mysqli_stmt_bind_param($stmt,'iiii',$student_id,$quiz_id,$score,$total);
mysqli_stmt_execute($stmt);
$result_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

// Save individual answers for review
foreach($questions as $qid => $q) {
    $ans = $_POST['answer_'.$qid]??null;
    $is_corr = ($ans === $q['correct_option']) ? 1 : 0;
    $ans_stmt = mysqli_prepare($conn, "INSERT INTO quiz_answers (result_id, question_id, user_answer, is_correct) VALUES (?,?,?,?)");
    mysqli_stmt_bind_param($ans_stmt, 'iisi', $result_id, $qid, $ans, $is_corr);
    mysqli_stmt_execute($ans_stmt);
    mysqli_stmt_close($ans_stmt);
}

$pct = $total > 0 ? round($score/$total*100) : 0;
header("Location: ".BASE_URL."/student/results.php?result_id={$result_id}&new_score={$pct}");
exit;
