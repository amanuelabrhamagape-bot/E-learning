<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
requireRole('student');
$user = getCurrentUser();
$sid  = $user['id'];

$enrolled     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM enrollments WHERE student_id=$sid"))['c'];
$quizzes_done = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM quiz_results WHERE student_id=$sid"))['c'];
$avg_res      = mysqli_fetch_assoc(mysqli_query($conn,"SELECT IFNULL(AVG(score/total*100),0) avg FROM quiz_results WHERE student_id=$sid AND total>0"));
$avg_score    = round($avg_res['avg']);

$my_courses = mysqli_query($conn,"SELECT c.*,u.name teacher_name,
  (SELECT COUNT(*) FROM materials WHERE course_id=c.course_id) mat_count,
  (SELECT COUNT(*) FROM quizzes WHERE course_id=c.course_id) quiz_count
  FROM courses c JOIN enrollments e ON c.course_id=e.course_id
  JOIN users u ON c.teacher_id=u.user_id
  WHERE e.student_id=$sid ORDER BY e.enrolled_at DESC LIMIT 6");

$recent_results = mysqli_query($conn,"SELECT qz.title quiz_title, qr.score, qr.total, qr.taken_at FROM quiz_results qr JOIN quizzes qz ON qr.quiz_id=qz.quiz_id WHERE qr.student_id=$sid ORDER BY qr.taken_at DESC LIMIT 5");

// AI Recommendation via internal call
require_once '../api/recommend.php';
$recommendations = getRecommendations($conn, $sid);

// Score flash after quiz
$new_score = isset($_GET['new_score']) ? (int)$_GET['new_score'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Dashboard — EduAI</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
<style>body{font-family:'Inter',sans-serif;background:#0f172a;color:white;}
.line-clamp-2{overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;}
</style>
</head>
<body>
<?php include '../includes/sidebar.php'; ?>
<?php include '../includes/header.php'; ?>
<div class="md:ml-64 min-h-screen p-6 pt-20">

  <?php if ($new_score !== null): ?>
  <div id="scoreAlert" class="mb-4 p-4 rounded-2xl flex items-center gap-4 <?= $new_score>=70?'bg-green-500/20 border border-green-500/30':'bg-amber-500/20 border border-amber-500/30' ?>">
    <div class="text-3xl"><?= $new_score>=70?'🎉':'💪' ?></div>
    <div>
      <div class="font-semibold"><?= $new_score>=70?'Great job!':'Keep it up!' ?></div>
      <div class="text-sm opacity-80">You scored <strong><?= $new_score ?>%</strong> on your last quiz. <?= $new_score>=70?'Excellent work!':'Review the materials and try again.' ?></div>
    </div>
    <button onclick="document.getElementById('scoreAlert').remove()" class="ml-auto text-white/40 hover:text-white text-xl">×</button>
  </div>
  <?php endif; ?>

  <div class="mb-8">
    <h1 class="text-2xl font-bold">Hello, <?= htmlspecialchars($user['name']) ?>! 👋</h1>
    <p class="text-gray-400 mt-1">Continue where you left off. Keep learning!</p>
  </div>

  <!-- Stats -->
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <?php $stats=[
      ['📚','Enrolled Courses',$enrolled,'from-indigo-600 to-indigo-800'],
      ['📝','Quizzes Taken',$quizzes_done,'from-purple-600 to-purple-800'],
      ['📊','Average Score',$avg_score.'%','from-emerald-600 to-teal-700'],
      ['🏆','Streak','🔥 Active','from-amber-600 to-orange-700'],
    ];
    foreach($stats as $s): ?>
    <div class="rounded-2xl bg-gradient-to-br <?=$s[3]?> p-5 shadow-lg">
      <div class="text-2xl mb-2"><?=$s[0]?></div>
      <div class="text-2xl font-extrabold"><?=$s[2]?></div>
      <div class="text-sm opacity-80 mt-1"><?=$s[1]?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="grid md:grid-cols-3 gap-6 mb-8">
    <!-- My Courses -->
    <div class="md:col-span-2 bg-gray-900 border border-white/10 rounded-2xl p-5">
      <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold">📚 My Enrolled Courses</h2>
        <a href="courses.php" class="text-sm text-indigo-400 hover:text-indigo-300">Browse All →</a>
      </div>
      <?php if ($enrolled == 0): ?>
      <div class="text-center py-10 text-gray-400">
        <div class="text-4xl mb-3">📚</div>
        <p class="text-sm">You haven't enrolled in any courses yet.</p>
        <a href="courses.php" class="mt-3 inline-block px-5 py-2 bg-indigo-600 hover:bg-indigo-500 rounded-xl text-sm text-white transition">Browse Courses →</a>
      </div>
      <?php else: ?>
      <div class="grid md:grid-cols-2 gap-3">
        <?php while($c=mysqli_fetch_assoc($my_courses)):
          $cats=['Database'=>'indigo','Web Development'=>'blue','Software Engineering'=>'purple','default'=>'gray'];
          $cc=$cats[$c['category']]??'gray'; ?>
        <a href="course_view.php?id=<?=$c['course_id']?>" class="block p-4 bg-gray-800/60 border border-white/5 rounded-xl hover:border-indigo-500/40 transition group">
          <div class="mb-2"><span class="text-xs px-2 py-0.5 bg-<?=$cc?>-500/20 text-<?=$cc?>-400 rounded-full"><?=htmlspecialchars($c['category'])?></span></div>
          <h3 class="text-sm font-semibold mb-1 group-hover:text-indigo-300 transition line-clamp-2"><?=htmlspecialchars($c['title'])?></h3>
          <p class="text-xs text-gray-400 mb-3"><?=htmlspecialchars($c['teacher_name'])?></p>
          <div class="flex items-center gap-3 text-xs text-gray-500">
            <span>📄 <?=$c['mat_count']?> materials</span>
            <span>📝 <?=$c['quiz_count']?> quizzes</span>
          </div>
        </a>
        <?php endwhile; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- Right column -->
    <div class="space-y-5">
      <div class="bg-gray-900 border border-white/10 rounded-2xl p-5">
        <h2 class="font-semibold mb-4">📊 My Performance</h2>
        <div class="relative w-32 h-32 mx-auto mb-3">
          <canvas id="scoreChart"></canvas>
          <div class="absolute inset-0 flex items-center justify-center">
            <div class="text-center">
              <div class="text-2xl font-bold text-indigo-400"><?=$avg_score?>%</div>
              <div class="text-xs text-gray-400">Avg Score</div>
            </div>
          </div>
        </div>
        <?php $pred=$avg_score>=70?['On Track','green','🌟']:($avg_score>=50?['Needs Work','yellow','⚡']:['At Risk','red','⚠️']); ?>
        <div class="text-center text-sm text-<?=$pred[1]?>-400 font-medium"><?=$pred[2]?> <?=$pred[0]?></div>
      </div>

      <div class="bg-gray-900 border border-white/10 rounded-2xl p-5">
        <h2 class="font-semibold mb-3 text-sm">🕐 Recent Quizzes</h2>
        <div class="space-y-2">
          <?php $has_results=false; while($r=mysqli_fetch_assoc($recent_results)): $has_results=true;
            $p=$r['total']>0?round($r['score']/$r['total']*100):0; $c=$p>=70?'green':($p>=50?'yellow':'red'); ?>
          <div class="flex items-center justify-between text-xs py-1.5 border-b border-white/5">
            <span class="text-gray-300 truncate flex-1"><?=htmlspecialchars($r['quiz_title'])?></span>
            <span class="text-<?=$c?>-400 font-bold ml-2"><?=$p?>%</span>
          </div>
          <?php endwhile; ?>
          <?php if (!$has_results): ?><p class="text-xs text-gray-500 italic">No quizzes taken yet.</p><?php endif; ?>
          <a href="results.php" class="block text-center text-indigo-400 text-xs hover:text-indigo-300 pt-1">View All →</a>
        </div>
      </div>
    </div>
  </div>

  <!-- AI Recommendations -->
  <?php if (!empty($recommendations)): ?>
  <div class="bg-gray-900 border border-white/10 rounded-2xl p-5">
    <div class="flex items-center gap-2 mb-4">
      <span class="text-xl">🤖</span>
      <h2 class="font-semibold">AI Recommended for You</h2>
      <span class="text-xs text-gray-400">(based on your activity)</span>
    </div>
    <div class="grid md:grid-cols-3 gap-3">
      <?php foreach($recommendations as $r): ?>
      <a href="course_view.php?id=<?=$r['course_id']?>" class="block p-4 bg-indigo-500/10 border border-indigo-500/20 rounded-xl hover:border-indigo-500/40 transition">
        <div class="text-sm font-medium mb-1"><?=htmlspecialchars($r['title'])?></div>
        <div class="text-xs text-gray-400"><?=htmlspecialchars($r['category']??'')?></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- Floating Chatbot -->
<div class="fixed bottom-6 right-6 z-50">
  <button onclick="document.getElementById('chatbotBox').classList.toggle('hidden')"
    class="w-14 h-14 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-full flex items-center justify-center text-2xl shadow-lg shadow-indigo-500/40 hover:scale-110 transition-transform">🤖</button>
</div>
<div id="chatbotBox" class="hidden fixed bottom-24 right-6 z-50 w-80 bg-gray-900 border border-white/10 rounded-2xl shadow-2xl flex flex-col overflow-hidden" style="height:420px">
  <div class="p-4 bg-gradient-to-r from-indigo-700 to-purple-700 flex items-center gap-3">
    <span class="text-xl">🤖</span><div><div class="font-semibold text-sm">EduAI Assistant</div><div class="text-xs text-indigo-200">Ask me anything!</div></div>
    <button onclick="document.getElementById('chatbotBox').classList.add('hidden')" class="ml-auto text-white/60 hover:text-white text-lg leading-none">×</button>
  </div>
  <div id="chatMessages" class="flex-1 overflow-y-auto p-3 space-y-2">
    <div class="bg-indigo-500/20 rounded-xl p-3 text-indigo-200 text-xs">Hi <?=htmlspecialchars($user['name'])?>! 👋 Ask me about courses, study tips, or platform help!</div>
  </div>
  <div class="p-3 border-t border-white/10 flex gap-2">
    <input id="chatInput" type="text" placeholder="Ask a question..." class="flex-1 px-3 py-2 bg-gray-800 border border-white/10 rounded-xl text-white text-xs placeholder-gray-500 focus:outline-none focus:border-indigo-500" onkeypress="if(event.key==='Enter')sendChat()"/>
    <button onclick="sendChat()" class="px-3 py-2 bg-indigo-600 rounded-xl text-xs hover:bg-indigo-500 transition">→</button>
  </div>
</div>

<script>
new Chart(document.getElementById('scoreChart'),{
  type:'doughnut',
  data:{labels:['Score','Remaining'],datasets:[{data:[<?=$avg_score?>,<?=100-$avg_score?>],backgroundColor:['#6366f1','#1e293b'],borderWidth:0}]},
  options:{cutout:'80%',plugins:{legend:{display:false}}}
});
function sendChat(){
  const inp=document.getElementById('chatInput'), msg=inp.value.trim();
  if(!msg) return; inp.value='';
  const box=document.getElementById('chatMessages');
  box.innerHTML+=`<div class="flex justify-end"><div class="bg-indigo-600 rounded-xl p-2 text-xs max-w-xs">${msg}</div></div>`;
  box.scrollTop=box.scrollHeight;
  fetch('<?=BASE_URL?>/api/chatbot_api.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({message:msg,student_id:<?=$sid?>})})
    .then(r=>r.json()).then(d=>{
      box.innerHTML+=`<div class="bg-gray-800 rounded-xl p-2 text-xs max-w-xs text-gray-200">${d.reply||'Sorry, try again.'}</div>`;
      box.scrollTop=box.scrollHeight;
    });
}
</script>
</body></html>
