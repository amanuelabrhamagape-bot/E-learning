<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
requireRole('teacher');
$user = getCurrentUser(); $tid = $user['id'];
$msg = $err = '';

if(isset($_GET['delete_quiz'])){mysqli_query($conn,"DELETE FROM quizzes WHERE quiz_id=".(int)$_GET['delete_quiz']);$msg='Quiz deleted.';}

if($_SERVER['REQUEST_METHOD']==='POST'){
    $course_id=(int)($_POST['course_id']??0);$qtitle=sanitize($conn,$_POST['quiz_title']??'');
    $duration=(int)($_POST['duration']??30);$questions=$_POST['questions']??[];
    if(!$course_id||!$qtitle){$err='Course and title required.';}
    elseif(count($questions)<1){$err='Add at least one question.';}
    else{
        $edit_qid=(int)($_POST['edit_qid']??0);
        if($edit_qid){mysqli_query($conn,"UPDATE quizzes SET title='$qtitle',duration_minutes=$duration WHERE quiz_id=$edit_qid");mysqli_query($conn,"DELETE FROM questions WHERE quiz_id=$edit_qid");$quiz_id=$edit_qid;}
        else{mysqli_query($conn,"INSERT INTO quizzes (course_id,title,duration_minutes) VALUES ($course_id,'$qtitle',$duration)");$quiz_id=mysqli_insert_id($conn);}
        $stmt=mysqli_prepare($conn,"INSERT INTO questions (quiz_id,question_text,option_a,option_b,option_c,option_d,correct_option,explanation) VALUES (?,?,?,?,?,?,?,?)");
        foreach($questions as $q){
            $qt=sanitize($conn,$q['text']??'');$a=sanitize($conn,$q['a']??'');$b=sanitize($conn,$q['b']??'');$c=sanitize($conn,$q['c']??'');$d=sanitize($conn,$q['d']??'');$co=in_array($q['correct']??'',['a','b','c','d'])?$q['correct']:'a';
            $exp=sanitize($conn,$q['explanation']??'');
            if($qt&&$a&&$b&&$c&&$d){mysqli_stmt_bind_param($stmt,'isssssss',$quiz_id,$qt,$a,$b,$c,$d,$co,$exp);mysqli_stmt_execute($stmt);}
        }
        mysqli_stmt_close($stmt);$msg='Quiz saved!';
    }
}
$courses=mysqli_query($conn,"SELECT course_id,title FROM courses WHERE teacher_id=$tid ORDER BY title");
$all_quiz=mysqli_query($conn,"SELECT q.*,c.title course_title,(SELECT COUNT(*) FROM questions WHERE quiz_id=q.quiz_id) q_count FROM quizzes q JOIN courses c ON q.course_id=c.course_id WHERE c.teacher_id=$tid ORDER BY q.created_at DESC");
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Create Quiz — EduAI</title><script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<style>body{font-family:'Inter',sans-serif;background:#0f172a;color:white;}</style></head>
<body><?php include '../includes/sidebar.php'; ?>
<div class="md:ml-64 min-h-screen p-6">
  <div class="mb-6"><h1 class="text-2xl font-bold">📝 Create Quiz</h1><p class="text-gray-400 mt-1">Build MCQ quizzes with dynamic questions.</p></div>
  <?php if($msg):?><div class="mb-4 p-3 bg-green-500/20 border border-green-500/30 text-green-300 rounded-xl text-sm">✅ <?=$msg?></div><?php endif;?>
  <?php if($err):?><div class="mb-4 p-3 bg-red-500/20 border border-red-500/30 text-red-300 rounded-xl text-sm">⚠️ <?=$err?></div><?php endif;?>
  <div class="grid md:grid-cols-3 gap-6">
    <div class="md:col-span-2 bg-gray-900 border border-white/10 rounded-2xl p-6">
      <h2 class="font-semibold mb-5">🛠 Quiz Builder</h2>
      <form method="POST" id="quizForm" class="space-y-5">
        <input type="hidden" name="edit_qid" value="0"/>
        <div class="grid md:grid-cols-3 gap-3">
          <div class="md:col-span-2"><label class="block text-sm text-gray-300 mb-1">Quiz Title *</label>
            <input type="text" name="quiz_title" required class="w-full px-4 py-2.5 bg-gray-800 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500" placeholder="e.g. Chapter 2 Quiz"/></div>
          <div><label class="block text-sm text-gray-300 mb-1">Duration (min)</label>
            <input type="number" name="duration" value="30" min="5" max="180" class="w-full px-4 py-2.5 bg-gray-800 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500"/></div>
        </div>
        <div><label class="block text-sm text-gray-300 mb-1">Course *</label>
          <select name="course_id" required class="w-full px-3 py-2.5 bg-gray-800 border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
            <option value="">-- Select Course --</option>
            <?php while($c=mysqli_fetch_assoc($courses)):?><option value="<?=$c['course_id']?>"><?=htmlspecialchars($c['title'])?></option><?php endwhile;?>
          </select></div>
        <div id="questionsContainer" class="space-y-4"></div>
        <button type="button" onclick="addQuestion()" class="flex items-center gap-2 px-4 py-2.5 bg-indigo-600/20 border border-indigo-500/30 text-indigo-300 rounded-xl hover:bg-indigo-600/30 transition text-sm">➕ Add Question</button>
        <div class="flex gap-3 pt-2 border-t border-white/10">
          <button type="button" onclick="resetForm()" class="px-4 py-2.5 border border-white/10 rounded-xl text-gray-300 hover:bg-white/5 transition text-sm">Reset</button>
          <button type="submit" class="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-500 rounded-xl text-white font-medium text-sm transition">💾 Save Quiz</button>
        </div>
      </form>
    </div>
    <div class="bg-gray-900 border border-white/10 rounded-2xl p-5">
      <h2 class="font-semibold mb-4">📋 My Quizzes</h2>
      <div class="space-y-3 max-h-[600px] overflow-y-auto pr-1">
        <?php while($q=mysqli_fetch_assoc($all_quiz)):?>
        <div class="p-3 bg-gray-800/60 border border-white/5 rounded-xl hover:border-white/10 transition">
          <div class="text-sm font-medium mb-1"><?=htmlspecialchars($q['title'])?></div>
          <div class="text-xs text-gray-400 mb-2"><?=htmlspecialchars($q['course_title'])?></div>
          <div class="flex gap-3 text-xs text-gray-500 mb-3"><span>❓ <?=$q['q_count']?> questions</span><span>⏱ <?=$q['duration_minutes']?>min</span></div>
          <a href="?delete_quiz=<?=$q['quiz_id']?>" onclick="return confirm('Delete quiz?')" class="block text-center py-1 bg-red-500/20 text-red-400 rounded-lg text-xs hover:bg-red-500/30 transition">Delete</a>
        </div>
        <?php endwhile;?>
      </div>
    </div>
  </div>
</div>
<script>
let qCount=0;
function addQuestion(){
  qCount++;
  const div=document.createElement('div');
  div.className='question-block bg-gray-800/60 border border-white/10 rounded-xl p-4';
  div.innerHTML=`<div class="flex items-center justify-between mb-3"><span class="text-sm font-medium text-indigo-300">Question #${qCount}</span><button type="button" onclick="this.closest('.question-block').remove()" class="text-red-400 hover:text-red-300 text-sm">✕ Remove</button></div>
    <input type="text" name="questions[${qCount}][text]" required placeholder="Enter question..." class="w-full px-3 py-2 bg-gray-700 border border-white/10 rounded-lg text-white text-sm placeholder-gray-500 focus:outline-none focus:border-indigo-500 mb-3"/>
    <div class="grid grid-cols-2 gap-2 mb-3">
      ${['a','b','c','d'].map(o=>`<div class="flex items-center gap-2"><span class="w-5 h-5 rounded bg-gray-600 text-center text-xs flex items-center justify-center font-bold">${o.toUpperCase()}</span><input type="text" name="questions[${qCount}][${o}]" required placeholder="Option ${o.toUpperCase()}" class="flex-1 px-2 py-1.5 bg-gray-700 border border-white/10 rounded-lg text-white text-xs placeholder-gray-500 focus:outline-none focus:border-indigo-500"/></div>`).join('')}
    </div>
    <div class="flex items-center gap-4"><div class="flex items-center gap-2"><label class="text-xs text-gray-400">Correct answer:</label>
      <select name="questions[${qCount}][correct]" class="px-2 py-1 bg-gray-700 border border-white/10 rounded-lg text-white text-xs focus:outline-none">
        <option value="a">A</option><option value="b">B</option><option value="c">C</option><option value="d">D</option>
      </select></div>
      <div class="flex-1"><input type="text" name="questions[${qCount}][explanation]" placeholder="Explanation for correct answer (optional)" class="w-full px-3 py-1 bg-gray-700 border border-white/10 rounded-lg text-white text-xs placeholder-gray-500 focus:outline-none focus:border-indigo-500"/></div>
    </div>`;
  document.getElementById('questionsContainer').appendChild(div);
}
function resetForm(){document.getElementById('questionsContainer').innerHTML='';qCount=0;}
addQuestion();
</script>
</body></html>
