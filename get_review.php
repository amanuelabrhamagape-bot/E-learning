<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
header('Content-Type: application/json');

if (!isLoggedIn()) { echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit; }

$result_id = (int)($_GET['result_id']??0);
$student_id = (int)$_SESSION['user_id'];

// Check if this result belongs to the student
$res_check = mysqli_query($conn, "SELECT result_id FROM quiz_results WHERE result_id=$result_id AND student_id=$student_id");
if (mysqli_num_rows($res_check) === 0) { echo json_encode(['success'=>false,'message'=>'Result not found']); exit; }

$query = "
    SELECT qa.*, q.question_text, q.option_a, q.option_b, q.option_c, q.option_d, q.correct_option, q.explanation
    FROM quiz_answers qa
    JOIN questions q ON qa.question_id = q.question_id
    WHERE qa.result_id = $result_id
    ORDER BY qa.answer_id ASC
";
$data = mysqli_query($conn, $query);
$answers = [];

while ($row = mysqli_fetch_assoc($data)) {
    // Map choice to text
    $choices = ['a' => $row['option_a'], 'b' => $row['option_b'], 'c' => $row['option_c'], 'd' => $row['option_d']];
    $row['user_answer_text'] = $choices[$row['user_answer']] ?? null;
    $row['correct_answer_text'] = $choices[$row['correct_option']] ?? null;
    $answers[] = $row;
}

echo json_encode(['success'=>true, 'answers'=>$answers]);
?>
