<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
requireRole('student');
$user = getCurrentUser();
$sid  = $user['id'];
$qid  = (int)($_GET['id']??0);
if (!$qid) { header('Location: courses.php'); exit; }

$qr   = mysqli_query($conn,"SELECT q.*,c.title course_title FROM quizzes q JOIN courses c ON q.course_id=c.course_id WHERE q.quiz_id=$qid");
$quiz = mysqli_fetch_assoc($qr);
if (!$quiz) { header('Location: courses.php'); exit; }

// Check enrollment
$enrolled = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM enrollments WHERE student_id=$sid AND course_id={$quiz['course_id']}"))['c'];
if (!$enrolled) { header('Location: courses.php'); exit; }

$questions = [];
$qres = mysqli_query($conn,"SELECT * FROM questions WHERE quiz_id=$qid ORDER BY question_id");
while($q=mysqli_fetch_assoc($qres)) $questions[]=$q;

logActivity($conn,$sid,$quiz['course_id'],'quiz');
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title><?=htmlspecialchars($quiz['title'])?> — EduAI</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<style>body{font-family:'Inter',sans-serif;background:#0f172a;color:white;}
.option-btn{transition:all .15s;}
.option-btn.selected{background:rgba(99,102,241,.3);border-color:#6366f1;}
.option-btn:hover:not(.selected){background:rgba(255,255,255,.05);}
</style>
</head>
<body>
<?php include '../includes/sidebar.php'; ?>
<div class="md:ml-64 min-h-screen p-6">
  <div class="max-w-3xl mx-auto">
    <!-- Quiz Header -->
    <div class="bg-gradient-to-br from-indigo-900/60 to-purple-900/40 border border-indigo-500/20 rounded-2xl p-5 mb-6">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm text-indigo-300 mb-1"><?=htmlspecialchars($quiz['course_title'])?></div>
          <h1 class="text-xl font-bold"><?=htmlspecialchars($quiz['title'])?></h1>
          <div class="text-sm text-gray-400 mt-1">📝 <?=count($questions)?> questions &nbsp;|&nbsp; ⏱ <?=$quiz['duration_minutes']?> minutes</div>
        </div>
        <div class="text-center">
          <div id="timer" class="text-3xl font-mono font-bold text-amber-400"></div>
          <div class="text-xs text-gray-400">remaining</div>
        </div>
      </div>
    </div>

    <!-- Progress Bar -->
    <div class="flex items-center gap-2 mb-6">
      <?php for($i=0;$i<count($questions);$i++): ?>
      <div id="dot_<?=$i?>" class="w-3 h-3 rounded-full bg-gray-700 transition-colors duration-300 cursor-pointer" onclick="goToQuestion(<?=$i?>)"></div>
      <?php endfor;?>
      <div class="ml-auto text-xs text-gray-400"><span id="currentQ">1</span> / <?=count($questions)?></div>
    </div>

    <!-- Questions (one at a time) -->
    <form id="quizForm" action="<?=BASE_URL?>/api/submit_quiz.php" method="POST">
      <input type="hidden" name="quiz_id" value="<?=$qid?>"/>
      <?php foreach($questions as $i=>$q): ?>
      <div class="question-slide <?=$i>0?'hidden':''?>" id="slide_<?=$i?>">
        <div class="bg-gray-900 border border-white/10 rounded-2xl p-6 mb-4">
          <div class="text-sm text-indigo-300 mb-3">Question <?=$i+1?> of <?=count($questions)?></div>
          <p class="text-lg font-medium mb-5"><?=htmlspecialchars($q['question_text'])?></p>
          <div class="space-y-3">
            <?php foreach(['a','b','c','d'] as $opt): ?>
            <label class="option-btn flex items-center gap-4 p-4 border border-white/10 rounded-xl cursor-pointer">
              <input type="radio" name="answer_<?=$q['question_id']?>" value="<?=$opt?>" class="sr-only option-radio"/>
              <div class="w-8 h-8 rounded-full border-2 border-gray-600 flex items-center justify-center text-sm font-bold flex-shrink-0 opt-circle"><?=strtoupper($opt)?></div>
              <span class="text-sm"><?=htmlspecialchars($q['option_'.$opt])?></span>
            </label>
            <?php endforeach;?>
          </div>
        </div>
        <div class="flex justify-between gap-3">
          <?php if($i>0): ?><button type="button" onclick="goToQuestion(<?=$i-1?>)" class="px-5 py-2.5 border border-white/10 rounded-xl text-sm hover:bg-white/5 transition">← Previous</button><?php else: ?><div></div><?php endif;?>
          <?php if($i<count($questions)-1): ?>
          <button type="button" onclick="goToQuestion(<?=$i+1?>)" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 rounded-xl text-sm font-medium transition">Next →</button>
          <?php else: ?>
          <button type="submit" id="submitBtn" class="px-6 py-2.5 bg-green-600 hover:bg-green-500 rounded-xl text-sm font-medium transition">✓ Submit Quiz</button>
          <?php endif;?>
        </div>
      </div>
      <?php endforeach;?>
    </form>
  </div>
</div>
<script>
let currentSlide=0;
const total=<?=count($questions)?>;
const duration=<?=$quiz['duration_minutes']?>;
let timeLeft=duration*60;

// Timer
const timerEl=document.getElementById('timer');
const timerInterval=setInterval(()=>{
  timeLeft--;
  if(timeLeft<=0){clearInterval(timerInterval);document.getElementById('quizForm').submit();}
  const m=Math.floor(timeLeft/60);const s=timeLeft%60;
  timerEl.textContent=`${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
  if(timeLeft<=60) timerEl.classList.add('text-red-400');
},1000);
timerEl.textContent=`${duration.toString().padStart(2,'0')}:00`;

function goToQuestion(idx){
  document.querySelectorAll('.question-slide').forEach(el=>el.classList.add('hidden'));
  document.getElementById('slide_'+idx).classList.remove('hidden');
  currentSlide=idx;
  document.getElementById('currentQ').textContent=idx+1;
  updateDots();
}

function updateDots(){
  for(let i=0;i<total;i++){
    const dot=document.getElementById('dot_'+i);
    const answered=document.querySelector(`input[name^="answer_"]:nth-of-type(${i+1}):checked`);
    if(i===currentSlide) dot.className='w-3 h-3 rounded-full bg-indigo-500 transition-colors cursor-pointer';
    else dot.className='w-3 h-3 rounded-full bg-gray-700 transition-colors cursor-pointer';
  }
}

// Highlight selected option
document.querySelectorAll('.option-radio').forEach(radio=>{
  radio.addEventListener('change',()=>{
    const parent=radio.closest('.question-slide');
    parent.querySelectorAll('.option-btn').forEach(btn=>{
      btn.classList.remove('selected');
      btn.querySelector('.opt-circle').className='w-8 h-8 rounded-full border-2 border-gray-600 flex items-center justify-center text-sm font-bold flex-shrink-0 opt-circle';
    });
    radio.closest('.option-btn').classList.add('selected');
    radio.closest('.option-btn').querySelector('.opt-circle').className='w-8 h-8 rounded-full border-2 border-indigo-500 bg-indigo-600 flex items-center justify-center text-sm font-bold flex-shrink-0 opt-circle';
  });
});

// Submit guard
document.getElementById('quizForm').addEventListener('submit',e=>{
  const btn=document.getElementById('submitBtn');
  if(btn){btn.disabled=true;btn.textContent='Submitting...';}
});

updateDots();
</script>
</body></html>
