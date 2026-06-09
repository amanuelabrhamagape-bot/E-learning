<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
header('Content-Type: application/json');

if (!isLoggedIn() || $_SESSION['role'] !== 'student') {
    echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit;
}

$data       = json_decode(file_get_contents('php://input'), true);
$course_id  = (int)($data['course_id']??0);
$student_id = (int)$_SESSION['user_id'];

if (!$course_id) { echo json_encode(['success'=>false,'message'=>'Invalid course']); exit; }

$cr = mysqli_query($conn,"SELECT course_id FROM courses WHERE course_id=$course_id AND status='active'");
if (!mysqli_fetch_assoc($cr)) { echo json_encode(['success'=>false,'message'=>'Course not found']); exit; }

$er = mysqli_query($conn,"SELECT enrollment_id FROM enrollments WHERE student_id=$student_id AND course_id=$course_id");
if (mysqli_fetch_assoc($er)) { echo json_encode(['success'=>true,'message'=>'Already enrolled']); exit; }

$stmt = mysqli_prepare($conn,"INSERT INTO enrollments (student_id,course_id) VALUES (?,?)");
mysqli_stmt_bind_param($stmt,'ii',$student_id,$course_id);
if (mysqli_stmt_execute($stmt)) {
    logActivity($conn,$student_id,$course_id,'enroll');
    echo json_encode(['success'=>true,'message'=>'Enrolled successfully!']);
} else {
    echo json_encode(['success'=>false,'message'=>'Enrollment failed.']);
}
mysqli_stmt_close($stmt);
