<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

function getPrediction($conn, $sid) {
    if (!$sid) return ['label'=>'No Data','color'=>'gray','avg_score'=>0];

    $res = mysqli_fetch_assoc(mysqli_query($conn,"SELECT IFNULL(AVG(score/total*100),-1) avg_score, COUNT(*) quiz_count, IFNULL(MIN(score/total*100),0) min_score, IFNULL(MAX(score/total*100),0) max_score FROM quiz_results WHERE student_id=$sid AND total>0"));

    $avg        = round($res['avg_score'] ?? -1);
    $quiz_count = (int)$res['quiz_count'];
    $trend      = '';

    if ($quiz_count >= 2) {
        $rc = mysqli_query($conn,"SELECT score/total*100 pct FROM quiz_results WHERE student_id=$sid AND total>0 ORDER BY taken_at DESC LIMIT 3");
        $rsc=[];
        while($r=mysqli_fetch_assoc($rc)) $rsc[]=$r['pct'];
        if(count($rsc)>=2 && $rsc[0]>$rsc[1]) $trend='Improving';
        elseif(count($rsc)>=2 && $rsc[0]<$rsc[1]) $trend='Declining';
        else $trend='Stable';
    }

    if ($avg < 0) { $label='No Data';$color='gray';$message='Take your first quiz to get a prediction!'; }
    elseif ($avg >= 80) { $label='Excellent';$color='green';$message='Outstanding! You are mastering the material.'; }
    elseif ($avg >= 70) { $label='On Track';$color='green';$message='Good performance! Keep studying and you will excel.'; }
    elseif ($avg >= 60) { $label='Needs Improvement';$color='yellow';$message='Review missed topics and retake quizzes.'; }
    elseif ($avg >= 50) { $label='At Risk';$color='orange';$message='Focus more on studying. Review course materials.'; }
    else { $label='Critical';$color='red';$message='Immediate attention needed. Contact your teacher.'; }

    return [
        'student_id' => $sid,
        'avg_score'  => max(0,$avg),
        'quiz_count' => $quiz_count,
        'min_score'  => round($res['min_score']),
        'max_score'  => round($res['max_score']),
        'label'      => $label,
        'color'      => $color,
        'message'    => $message,
        'trend'      => $trend
    ];
}

// Support for direct HTTP call
if (basename($_SERVER['PHP_SELF']) === 'predict.php') {
    header('Content-Type: application/json');
    $sid = (int)($_GET['student_id'] ?? ($_SESSION['user_id'] ?? 0));
    echo json_encode(getPrediction($conn, $sid));
}
