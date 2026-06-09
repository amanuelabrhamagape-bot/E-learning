<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
requireRole('teacher');
$user = getCurrentUser(); $tid = $user['id'];
$msg=$err='';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $course_id=(int)($_POST['course_id']??0);$link=sanitize($conn,$_POST['meeting_link']??'');
    if($course_id&&$link){mysqli_query($conn,"UPDATE courses SET meeting_link='$link' WHERE course_id=$course_id AND teacher_id=$tid");$msg='Meeting link updated!';}
    else $err='Please fill all fields.';
}

$courses=mysqli_query($conn,"SELECT course_id,title,meeting_link FROM courses WHERE teacher_id=$tid ORDER BY title");
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Meetings — EduAI</title><script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<style>body{font-family:'Inter',sans-serif;background:#0f172a;color:white;}</style></head>
<body><?php include '../includes/sidebar.php'; ?>
<div class="md:ml-64 min-h-screen p-6">
  <div class="mb-6"><h1 class="text-2xl font-bold">🎥 Meeting Links</h1><p class="text-gray-400 mt-1">Set Zoom, Google Meet, or Teams links for your courses.</p></div>
  <?php if($msg):?><div class="mb-4 p-3 bg-green-500/20 border border-green-500/30 text-green-300 rounded-xl text-sm">✅ <?=$msg?></div><?php endif;?>
  <?php if($err):?><div class="mb-4 p-3 bg-red-500/20 border border-red-500/30 text-red-300 rounded-xl text-sm">⚠️ <?=$err?></div><?php endif;?>
  <div class="grid md:grid-cols-2 gap-6">
    <div class="bg-gray-900 border border-white/10 rounded-2xl p-6">
      <h2 class="font-semibold mb-4">Update Meeting Link</h2>
      <form method="POST" class="space-y-4">
        <div><label class="block text-sm text-gray-300 mb-1">Select Course</label>
          <select name="course_id" required class="w-full px-3 py-2.5 bg-gray-800 border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
            <option value="">-- Select Course --</option>
            <?php $cr2=mysqli_query($conn,"SELECT course_id,title FROM courses WHERE teacher_id=$tid ORDER BY title");while($c=mysqli_fetch_assoc($cr2)):?><option value="<?=$c['course_id']?>"><?=htmlspecialchars($c['title'])?></option><?php endwhile;?>
          </select></div>
        <div><label class="block text-sm text-gray-300 mb-1">Meeting Link (Zoom/Meet/Teams)</label>
          <input type="url" name="meeting_link" required placeholder="https://zoom.us/j/..." class="w-full px-4 py-2.5 bg-gray-800 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500"/></div>
        <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-500 rounded-xl font-medium text-sm transition">💾 Save Link</button>
      </form>
      <div class="mt-5 p-4 bg-blue-500/10 border border-blue-500/20 rounded-xl text-sm text-blue-300">
        <p class="font-medium mb-2">📋 How to get your link:</p>
        <ul class="text-xs text-gray-400 space-y-1">
          <li>• <strong>Zoom:</strong> Schedule meeting → copy Join URL</li>
          <li>• <strong>Google Meet:</strong> Create meeting → copy link</li>
          <li>• <strong>Teams:</strong> New meeting → copy join link</li>
        </ul>
      </div>
    </div>
    <div class="bg-gray-900 border border-white/10 rounded-2xl p-6">
      <h2 class="font-semibold mb-4">📋 Current Links</h2>
      <div class="space-y-3 max-h-96 overflow-y-auto">
        <?php while($c=mysqli_fetch_assoc($courses)):?>
        <div class="p-4 bg-gray-800/50 border border-white/5 rounded-xl">
          <div class="font-medium text-sm mb-1"><?=htmlspecialchars($c['title'])?></div>
          <?php if($c['meeting_link']):?>
          <div class="flex items-center gap-2">
            <a href="<?=htmlspecialchars($c['meeting_link'])?>" target="_blank" class="text-xs text-teal-400 hover:text-teal-300 truncate flex-1">🔗 <?=htmlspecialchars($c['meeting_link'])?></a>
            <a href="<?=htmlspecialchars($c['meeting_link'])?>" target="_blank" class="px-3 py-1 bg-teal-600/20 border border-teal-500/30 text-teal-300 rounded-lg text-xs hover:bg-teal-600/30 transition flex-shrink-0">Join</a>
          </div>
          <?php else:?><div class="text-xs text-gray-500 italic">No link set</div><?php endif;?>
        </div>
        <?php endwhile;?>
      </div>
    </div>
  </div>
</div>
</body></html>
