<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
requireRole('student');
$user = getCurrentUser();
$sid  = $user['id'];

$results = mysqli_query($conn,"
  SELECT qr.*, qz.title quiz_title, qz.duration_minutes, c.title course_title, c.course_id,
    ROUND(qr.score/qr.total*100) pct
  FROM quiz_results qr
  JOIN quizzes qz ON qr.quiz_id=qz.quiz_id
  JOIN courses c ON qz.course_id=c.course_id
  WHERE qr.student_id=$sid ORDER BY qr.taken_at DESC");

$overall = mysqli_fetch_assoc(mysqli_query($conn,"SELECT IFNULL(AVG(score/total*100),0) avg, COUNT(*) total FROM quiz_results WHERE student_id=$sid AND total>0"));
$avg = round($overall['avg']);

// Fetch AI prediction
require_once '../api/predict.php';
$pred = getPrediction($conn, $sid);

$rows = []; // collect for chart
$tmp  = mysqli_query($conn,"SELECT qz.title, ROUND(qr.score/qr.total*100) pct FROM quiz_results qr JOIN quizzes qz ON qr.quiz_id=qz.quiz_id WHERE qr.student_id=$sid ORDER BY qr.taken_at ASC LIMIT 10");
while($r=mysqli_fetch_assoc($tmp)) $rows[]=$r;
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>My Results — EduAI</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<style>body{font-family:'Inter',sans-serif;background:#0f172a;color:white;}</style>
</head>
<body>
<?php include '../includes/sidebar.php'; ?>
<?php include '../includes/header.php'; ?>
<div class="md:ml-64 min-h-screen p-6 pt-20">
  <div class="mb-6"><h1 class="text-2xl font-bold">📊 My Results & Progress</h1><p class="text-gray-400 mt-1">Track your learning journey and performance.</p></div>

  <!-- Summary Cards -->
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-2xl p-5 text-center">
      <div class="text-3xl font-extrabold"><?=$overall['total']?></div>
      <div class="text-sm opacity-80 mt-1">Quizzes Taken</div>
    </div>
    <div class="bg-gradient-to-br from-emerald-600 to-teal-800 rounded-2xl p-5 text-center">
      <div class="text-3xl font-extrabold"><?=$avg?>%</div>
      <div class="text-sm opacity-80 mt-1">Average Score</div>
    </div>
    <?php
    $best=mysqli_fetch_assoc(mysqli_query($conn,"SELECT ROUND(MAX(score/total*100)) bst FROM quiz_results WHERE student_id=$sid AND total>0"));
    $best_score=$best['bst']??0;
    ?>
    <div class="bg-gradient-to-br from-purple-600 to-purple-800 rounded-2xl p-5 text-center">
      <div class="text-3xl font-extrabold"><?=$best_score?>%</div>
      <div class="text-sm opacity-80 mt-1">Best Score</div>
    </div>
    <div class="bg-gradient-to-br from-<?= $pred['color']??'gray' ?>-600 to-<?= $pred['color']??'gray' ?>-800 rounded-2xl p-5 text-center">
      <div class="text-xl font-bold"><?=$pred['label']??'N/A'?></div>
      <div class="text-sm opacity-80 mt-1">AI Prediction</div>
    </div>
  </div>

  <!-- Achievements & Certificates -->
  <div class="mb-8 bg-gradient-to-br from-indigo-900/40 to-purple-900/40 border border-indigo-500/20 rounded-2xl p-6">
    <div class="flex items-center gap-3 mb-6">
      <div class="text-3xl">🏆</div>
      <div>
        <h2 class="text-xl font-bold">Achievement Center</h2>
        <p class="text-gray-400 text-sm">Earn certificates by completing all course quizzes with 70% or higher.</p>
      </div>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <?php
      $completed_courses = mysqli_query($conn, "SELECT c.title, c.course_id FROM courses c JOIN enrollments e ON c.course_id=e.course_id WHERE e.student_id=$sid");
      $has_cert = false;
      while($cc = mysqli_fetch_assoc($completed_courses)):
          $qid_res = mysqli_query($conn, "SELECT quiz_id FROM quizzes WHERE course_id=".$cc['course_id']);
          $all_done = true; $count=0;
          while($qr = mysqli_fetch_assoc($qid_res)){
              $count++;
              $done = mysqli_query($conn, "SELECT result_id FROM quiz_results WHERE quiz_id=".$qr['quiz_id']." AND student_id=$sid AND score/total*100 >= 70");
              if(mysqli_num_rows($done) == 0) { $all_done = false; break; }
          }
          if($all_done && $count > 0): $has_cert = true; ?>
          <div class="bg-white/5 border border-white/10 rounded-xl p-4 flex flex-col items-center text-center group hover:border-indigo-500/50 transition">
            <div class="w-12 h-12 bg-indigo-500 rounded-full flex items-center justify-center text-xl mb-3 shadow-lg shadow-indigo-500/20">🎓</div>
            <div class="text-sm font-bold mb-1"><?= htmlspecialchars($cc['title']) ?></div>
            <div class="text-[10px] text-indigo-400 font-bold uppercase tracking-widest mb-3">CERTIFIED GRADUATE</div>
            <button class="w-full py-2 bg-indigo-600 hover:bg-indigo-500 rounded-lg text-[10px] font-bold transition">VIEW CERTIFICATE</button>
          </div>
          <?php endif; ?>
      <?php endwhile; ?>
      <?php if(!$has_cert): ?>
      <div class="sm:col-span-2 lg:col-span-3 py-10 text-center border-2 border-dashed border-white/5 rounded-2xl">
        <div class="text-4xl mb-3 opacity-20">📜</div>
        <p class="text-sm text-gray-500">No certificates earned yet. Keep studying!</p>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="grid lg:grid-cols-3 gap-6 mb-6">
    <!-- Chart -->
    <div class="md:col-span-2 bg-gray-900 border border-white/10 rounded-2xl p-5">
      <h2 class="font-semibold mb-4">📈 Score Trend</h2>
      <canvas id="trendChart" height="120"></canvas>
    </div>
    <!-- AI Insight -->
    <div class="bg-gray-900 border border-white/10 rounded-2xl p-5">
      <div class="flex items-center gap-2 mb-4"><span class="text-xl">🤖</span><h2 class="font-semibold">AI Insight</h2></div>
      <?php
      $insight='';
      if($avg>=70) $insight='Excellent work! You are on track and performing well. Keep it up and try more advanced courses!';
      elseif($avg>=50) $insight='You\'re making progress! Review the materials for topics you missed and retake the quizzes to improve your score.';
      else $insight='You need more practice. Focus on the study materials, watch the video lessons, and revisit quizzes. You can do it!';
      ?>
      <div class="p-4 bg-indigo-500/10 border border-indigo-500/20 rounded-xl text-sm text-gray-300 leading-relaxed mb-4">
        <?=$insight?>
      </div>
      <!-- Donut -->
      <div class="relative w-28 h-28 mx-auto">
        <canvas id="donutChart"></canvas>
        <div class="absolute inset-0 flex items-center justify-center">
          <div class="text-center"><div class="text-xl font-bold text-indigo-400"><?=$avg?>%</div><div class="text-xs text-gray-400">Overall</div></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Results Table -->
  <div class="bg-gray-900 border border-white/10 rounded-2xl p-5">
    <h2 class="font-semibold mb-4">📋 All Quiz Results</h2>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead><tr class="text-gray-400 border-b border-white/10">
          <th class="text-left py-2">Quiz</th><th class="text-left py-2">Course</th>
          <th class="text-center py-2">Score</th><th class="text-center py-2">Percentage</th>
          <th class="text-center py-2">Status</th><th class="text-left py-2">Date</th>
          <th class="text-left py-2">Action</th>
        </tr></thead>
        <tbody>
          <?php
          mysqli_data_seek($results,0);
          while($r=mysqli_fetch_assoc($results)):
            $p=$r['pct'];
            $status=$p>=70?['Pass','green']:['Fail','red'];
          ?>
          <tr class="border-b border-white/5 hover:bg-white/5 transition">
            <td class="py-3"><?=htmlspecialchars($r['quiz_title'])?></td>
            <td class="py-3 text-gray-400 text-xs"><?=htmlspecialchars($r['course_title'])?></td>
            <td class="py-3 text-center font-medium"><?=$r['score']?>/<?=$r['total']?></td>
            <td class="py-3 text-center">
              <div class="flex items-center justify-center gap-2">
                <div class="w-16 h-2 bg-gray-700 rounded-full"><div class="h-2 bg-<?=$status[1]?>-500 rounded-full" style="width:<?=$p?>%"></div></div>
                <span class="text-<?=$status[1]?>-400 font-bold text-xs"><?=$p?>%</span>
              </div>
            </td>
            <td class="py-3 text-center"><span class="px-3 py-0.5 rounded-full text-xs bg-<?=$status[1]?>-500/20 text-<?=$status[1]?>-400"><?=$status[0]?></span></td>
            <td class="py-3 text-xs text-gray-400"><?=date('M d, Y', strtotime($r['taken_at']))?></td>
            <td class="py-3">
              <div class="flex gap-3">
                <a href="quiz_take.php?id=<?=$r['quiz_id']?>" class="text-indigo-400 hover:text-indigo-300 text-xs">Retake</a>
                <button onclick="reviewQuiz(<?=$r['result_id']?>)" class="text-emerald-400 hover:text-emerald-300 text-xs">Review</button>
              </div>
            </td>
          </tr>
          <?php endwhile;?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Review Modal -->
<div id="reviewModal" class="fixed inset-0 bg-black/80 backdrop-blur-md z-50 hidden flex items-center justify-center p-4">
  <div class="bg-gray-900 border border-white/10 rounded-2xl w-full max-w-2xl max-h-[85vh] flex flex-col shadow-2xl">
    <div class="p-6 border-b border-white/10 flex items-center justify-between">
      <h2 class="text-xl font-bold">Quiz Review</h2>
      <button onclick="document.getElementById('reviewModal').classList.add('hidden')" class="text-2xl text-gray-400 hover:text-white">&times;</button>
    </div>
    <div id="reviewContent" class="flex-1 overflow-y-auto p-6 space-y-6">
      <div class="animate-pulse flex flex-col gap-4">
        <div class="h-4 bg-white/5 rounded w-3/4"></div>
        <div class="h-20 bg-white/5 rounded"></div>
      </div>
    </div>
  </div>
</div>

<script>
function reviewQuiz(resultId) {
  const modal = document.getElementById('reviewModal');
  const content = document.getElementById('reviewContent');
  modal.classList.remove('hidden');
  content.innerHTML = '<div class="text-center py-10"><div class="animate-spin text-3xl mb-3">🔄</div><p class="text-gray-400">Loading your review...</p></div>';

  fetch(`<?=BASE_URL?>/api/get_review.php?result_id=${resultId}`)
    .then(r => r.json())
    .then(data => {
      if (!data.success) {
        content.innerHTML = `<p class="text-red-400 text-center">${data.message}</p>`;
        return;
      }
      content.innerHTML = data.answers.map((a, i) => `
        <div class="bg-white/5 border border-white/10 rounded-xl p-5">
          <div class="flex items-start justify-between gap-4 mb-4">
            <div class="flex-1">
              <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Question ${i + 1}</span>
              <p class="text-white mt-1 font-medium">${a.question_text}</p>
            </div>
            <div class="text-2xl">${a.is_correct ? '✅' : '❌'}</div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            <div class="p-3 rounded-lg ${a.is_correct ? 'bg-green-500/10 border border-green-500/20 text-green-400' : 'bg-red-500/10 border border-red-500/20 text-red-400'}">
              <span class="text-[10px] uppercase font-bold opacity-60 block">Your Answer</span>
              ${a.user_answer_text || '(No Answer)'}
            </div>
            ${!a.is_correct ? `
            <div class="p-3 rounded-lg bg-indigo-500/10 border border-indigo-500/20 text-indigo-400">
              <span class="text-[10px] uppercase font-bold opacity-60 block">Correct Answer</span>
              ${a.correct_answer_text}
            </div>` : ''}
          </div>
          ${a.explanation ? `
          <div class="mt-4 p-4 bg-indigo-600/10 border-l-4 border-indigo-500 rounded-r-xl">
             <div class="flex items-center gap-2 mb-1 text-indigo-300">
               <span class="text-sm">💡</span>
               <span class="text-xs font-bold uppercase">Explanation</span>
             </div>
             <p class="text-sm text-gray-300 italic">${a.explanation}</p>
          </div>` : ''}
        </div>
      `).join('');
    });
}

// Check for result_id in URL to auto-open
const urlParams = new URLSearchParams(window.location.search);
const autoReviewId = urlParams.get('result_id');
if (autoReviewId) {
  setTimeout(() => reviewQuiz(autoReviewId), 500);
}

<script>
// Trend chart
const labels=[<?=implode(',',array_map(fn($r)=>"'".addslashes(substr($r['title'],0,15))."'",$rows))?>];
const scores=[<?=implode(',',array_map(fn($r)=>$r['pct'],$rows))?>];
new Chart(document.getElementById('trendChart'),{
  type:'line',
  data:{labels,datasets:[{label:'Score %',data:scores,borderColor:'#6366f1',backgroundColor:'rgba(99,102,241,0.1)',tension:.4,fill:true,pointBackgroundColor:'#6366f1',pointRadius:5}]},
  options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,max:100,ticks:{color:'#9ca3af'},grid:{color:'rgba(255,255,255,0.05)'}},x:{ticks:{color:'#9ca3af'},grid:{display:false}}}}
});
// Donut
new Chart(document.getElementById('donutChart'),{
  type:'doughnut',
  data:{datasets:[{data:[<?=$avg?>,<?=100-$avg?>],backgroundColor:['#6366f1','#1e293b'],borderWidth:0}]},
  options:{cutout:'78%',plugins:{legend:{display:false}}}
});
</script>
</body></html>
