<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
requireRole('student');
$user = getCurrentUser();
$sid  = $user['id'];

$search   = sanitize($conn, $_GET['q']??'');
$category = sanitize($conn, $_GET['cat']??'');

$where = "c.status='active'";
if ($search)   $where .= " AND (c.title LIKE '%$search%' OR c.description LIKE '%$search%')";
if ($category) $where .= " AND c.category='$category'";

$courses = mysqli_query($conn,"
  SELECT c.*, u.name teacher_name,
    (SELECT COUNT(*) FROM enrollments WHERE course_id=c.course_id) enroll_count,
    (SELECT COUNT(*) FROM materials WHERE course_id=c.course_id) mat_count,
    (SELECT COUNT(*) FROM quizzes WHERE course_id=c.course_id) quiz_count,
    (SELECT COUNT(*) FROM enrollments WHERE course_id=c.course_id AND student_id=$sid) is_enrolled
  FROM courses c JOIN users u ON c.teacher_id=u.user_id
  WHERE $where ORDER BY c.created_at DESC");

$categories = mysqli_query($conn,"SELECT DISTINCT category FROM courses WHERE status='active' ORDER BY category");
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Browse Courses — EduAI</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<style>body{font-family:'Inter',sans-serif;background:#0f172a;color:white;}</style>
</head>
<body>
<?php include '../includes/sidebar.php'; ?>
<?php include '../includes/header.php'; ?>
<div class="md:ml-64 min-h-screen p-6 pt-20">
  <div class="mb-6"><h1 class="text-2xl font-bold">📚 Browse Courses</h1><p class="text-gray-400 mt-1">Discover and enroll in courses to start learning.</p></div>

  <!-- Search & Filter -->
  <form method="GET" class="flex flex-wrap gap-3 mb-6">
    <div class="flex-1 min-w-64 relative">
      <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">🔍</span>
      <input type="text" name="q" value="<?=htmlspecialchars($search ?: ($_GET['search']??''))?>" placeholder="Search courses..."
        class="w-full pl-9 pr-4 py-2.5 bg-gray-900 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 transition text-sm"/>
    </div>
    <select name="cat" class="px-3 py-2.5 bg-gray-900 border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500 transition">
      <option value="">All Categories</option>
      <?php while($cat=mysqli_fetch_assoc($categories)): ?><option value="<?=$cat['category']?>" <?=$category===$cat['category']?'selected':''?>><?=$cat['category']?></option><?php endwhile;?>
    </select>
    <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 rounded-xl text-sm font-medium transition">Filter</button>
    <?php if($search||$category): ?><a href="courses.php" class="px-4 py-2.5 border border-white/10 rounded-xl text-sm text-gray-300 hover:bg-white/5 transition">Clear</a><?php endif;?>
  </form>

  <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-5">
    <?php while($c=mysqli_fetch_assoc($courses)):
      $cats=['Database'=>'indigo','Web Development'=>'blue','Software Engineering'=>'purple','Networking'=>'teal','AI & ML'=>'pink','Other'=>'gray'];
      $cc=$cats[$c['category']]??'gray';
      $enrolled=$c['is_enrolled']>0;
    ?>
    <div class="bg-gray-900 border border-white/10 rounded-2xl p-5 flex flex-col hover:border-indigo-500/40 transition">
      <div class="flex items-start justify-between mb-3">
        <span class="px-3 py-1 text-xs rounded-full bg-<?=$cc?>-500/20 text-<?=$cc?>-400 border border-<?=$cc?>-500/30"><?=htmlspecialchars($c['category'])?></span>
        <?php if($enrolled): ?><span class="text-xs px-2 py-1 bg-green-500/20 text-green-400 rounded-full">✓ Enrolled</span><?php endif;?>
      </div>
      <h3 class="font-semibold mb-2 flex-1"><?=htmlspecialchars($c['title'])?></h3>
      <p class="text-gray-400 text-sm mb-3 line-clamp-2"><?=htmlspecialchars($c['description'])?></p>
      <div class="text-xs text-gray-400 mb-1">👨‍🏫 <?=htmlspecialchars($c['teacher_name'])?> &nbsp;|&nbsp; 🏛 <?=htmlspecialchars($c['department'])?></div>
      <div class="flex items-center gap-4 text-xs text-gray-500 mb-4">
        <span>🎓 <?=$c['enroll_count']?> enrolled</span>
        <span>📄 <?=$c['mat_count']?> materials</span>
        <span>📝 <?=$c['quiz_count']?> quizzes</span>
      </div>
      <div class="flex gap-2 mt-auto border-t border-white/5 pt-4">
        <?php if($enrolled): ?>
        <a href="course_view.php?id=<?=$c['course_id']?>" class="flex-1 text-center py-2 bg-indigo-600 hover:bg-indigo-500 rounded-xl text-sm font-medium transition">Continue →</a>
        <?php else: ?>
        <a href="course_view.php?id=<?=$c['course_id']?>" class="flex-1 text-center py-2 border border-white/10 rounded-xl text-sm text-gray-300 hover:bg-white/5 transition">Preview</a>
        <button onclick="enrollCourse(<?=$c['course_id']?>,this)"
          class="flex-1 py-2 bg-indigo-600 hover:bg-indigo-500 rounded-xl text-sm font-medium transition">Enroll</button>
        <?php endif;?>
      </div>
    </div>
    <?php endwhile;?>
  </div>
</div>
<script>
function enrollCourse(id, btn) {
  btn.disabled=true; btn.textContent='Enrolling...';
  fetch('<?=BASE_URL?>/api/enroll.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({course_id:id})})
    .then(r=>r.json()).then(d=>{
      if(d.success){btn.textContent='✓ Enrolled';btn.className=btn.className.replace('bg-indigo-600','bg-green-600');location.reload();}
      else{btn.textContent='Enroll';btn.disabled=false;alert(d.message||'Error enrolling');}
    });
}
</script>
</body></html>
