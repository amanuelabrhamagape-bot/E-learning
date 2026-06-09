<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

function getRecommendations($conn, $sid) {
    if (!$sid) return [];

    $act_res = mysqli_query($conn,"
      SELECT c.category, COUNT(*) weight
      FROM activity_log al JOIN courses c ON al.course_id=c.course_id
      WHERE al.student_id=$sid GROUP BY c.category ORDER BY weight DESC LIMIT 3");

    $fav = [];
    while($a=mysqli_fetch_assoc($act_res)) $fav[]="'".mysqli_real_escape_string($conn,$a['category'])."'";

    $enr_res = mysqli_query($conn,"SELECT DISTINCT c.category FROM enrollments e JOIN courses c ON e.course_id=c.course_id WHERE e.student_id=$sid");
    while($a=mysqli_fetch_assoc($enr_res)){
        $esc="'".mysqli_real_escape_string($conn,$a['category'])."'";
        if(!in_array($esc,$fav)) $fav[]=$esc;
    }

    if (!empty($fav)) {
        $cat_list=implode(',',$fav);
        $courses=mysqli_query($conn,"SELECT c.course_id,c.title,c.category,c.description,u.name teacher_name FROM courses c JOIN users u ON c.teacher_id=u.user_id WHERE c.status='active' AND c.category IN ($cat_list) AND c.course_id NOT IN (SELECT course_id FROM enrollments WHERE student_id=$sid) LIMIT 3");
    } else {
        $courses=mysqli_query($conn,"SELECT c.course_id,c.title,c.category,c.description,u.name teacher_name FROM courses c JOIN users u ON c.teacher_id=u.user_id WHERE c.status='active' AND c.course_id NOT IN (SELECT course_id FROM enrollments WHERE student_id=$sid) ORDER BY (SELECT COUNT(*) FROM enrollments WHERE course_id=c.course_id) DESC LIMIT 3");
    }

    $result=[];
    while($c=mysqli_fetch_assoc($courses)) $result[]=$c;
    return $result;
}

// Support for direct HTTP call
if (basename($_SERVER['PHP_SELF']) === 'recommend.php') {
    header('Content-Type: application/json');
    $sid = (int)($_GET['student_id'] ?? ($_SESSION['user_id'] ?? 0));
    echo json_encode(['courses' => getRecommendations($conn, $sid)]);
}
