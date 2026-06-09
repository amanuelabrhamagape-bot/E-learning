<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
requireRole('teacher');
$user = getCurrentUser(); $tid = $user['id'];
$msg = $err = '';

if (isset($_GET['delete'])) {
    mysqli_query($conn,"DELETE FROM courses WHERE course_id=".(int)$_GET['delete']." AND teacher_id=$tid");
    $msg='Course deleted.';
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title=sanitize($conn,$_POST['title']??'');$desc=sanitize($conn,$_POST['description']??'');
    $dept=sanitize($conn,$_POST['department']??'Information Systems');$cat=sanitize($conn,$_POST['category']??'');
    $meet=sanitize($conn,$_POST['meeting_link']??'');$status=in_array($_POST['status']??'',['active','inactive'])?$_POST['status']:'active';
    $edit_id=(int)($_POST['edit_id']??0);
    if(!$title){$err='Title required.';}
    else{
        if($edit_id) mysqli_query($conn,"UPDATE courses SET title='$title',description='$desc',department='$dept',category='$cat',meeting_link='$meet',status='$status' WHERE course_id=$edit_id AND teacher_id=$tid");
        else mysqli_query($conn,"INSERT INTO courses (teacher_id,title,description,department,category,meeting_link,status) VALUES ($tid,'$title','$desc','$dept','$cat','$meet','$status')");
        $msg=$edit_id?'Course updated!':'Course created!';
    }
}

$edit_course=null;
if(isset($_GET['edit'])){$r=mysqli_query($conn,"SELECT * FROM courses WHERE course_id=".(int)$_GET['edit']." AND teacher_id=$tid");$edit_course=mysqli_fetch_assoc($r);}
$courses=mysqli_query($conn,"SELECT c.*,(SELECT COUNT(*) FROM enrollments WHERE course_id=c.course_id) enroll_count,(SELECT COUNT(*) FROM materials WHERE course_id=c.course_id) mat_count FROM courses c WHERE c.teacher_id=$tid ORDER BY c.created_at DESC");
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Manage Courses — EduAI</title><script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<style>body{font-family:'Inter',sans-serif;background:#0f172a;color:white;}</style></head>
<body><?php include '../includes/sidebar.php'; ?>
<?php include '../includes/header.php'; ?>
<div class="md:ml-64 min-h-screen p-6 pt-20">
  <div class="flex items-center justify-between mb-6">
    <div><h1 class="text-2xl font-bold">📚 Manage Courses</h1><p class="text-gray-400 mt-1">Create, edit and manage your courses.</p></div>
    <button onclick="document.getElementById('courseModal').classList.remove('hidden')" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 rounded-xl text-sm font-medium transition">+ New Course</button>
  </div>
  <?php if($msg):?><div class="mb-4 p-3 bg-green-500/20 border border-green-500/30 text-green-300 rounded-xl text-sm">✅ <?=$msg?></div><?php endif;?>
  <?php if($err):?><div class="mb-4 p-3 bg-red-500/20 border border-red-500/30 text-red-300 rounded-xl text-sm">⚠️ <?=$err?></div><?php endif;?>
  <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-5">
    <?php while($c=mysqli_fetch_assoc($courses)):$cc=['Database'=>'indigo','Web Development'=>'blue','Software Engineering'=>'purple'][$c['category']]??'gray';?>
    <div class="bg-gray-900 border border-white/10 rounded-2xl p-5 hover:border-indigo-500/40 transition">
      <div class="flex items-start justify-between mb-3">
        <span class="px-3 py-1 text-xs rounded-full bg-<?=$cc?>-500/20 text-<?=$cc?>-400 border border-<?=$cc?>-500/30"><?=htmlspecialchars($c['category'])?></span>
        <span class="text-xs px-2 py-1 rounded-full <?=$c['status']==='active'?'bg-green-500/20 text-green-400':'bg-gray-500/20 text-gray-400'?>"><?=ucfirst($c['status'])?></span>
      </div>
      <h3 class="font-semibold mb-2"><?=htmlspecialchars($c['title'])?></h3>
      <p class="text-gray-400 text-sm mb-4 line-clamp-2"><?=htmlspecialchars($c['description'])?></p>
      <div class="flex gap-3 text-xs text-gray-400 mb-4"><span>🎓 <?=$c['enroll_count']?> students</span><span>📄 <?=$c['mat_count']?> materials</span></div>
      <?php if($c['meeting_link']):?><a href="<?=htmlspecialchars($c['meeting_link'])?>" target="_blank" class="text-xs text-teal-400 hover:text-teal-300 block mb-3 truncate">🎥 Meeting Link</a><?php endif;?>
      <div class="flex gap-2 border-t border-white/5 pt-4">
        <a href="?edit=<?=$c['course_id']?>" class="flex-1 text-center py-1.5 bg-amber-600/20 text-amber-400 border border-amber-500/30 rounded-lg text-xs hover:bg-amber-600/30 transition">Edit</a>
        <a href="upload_material.php?course_id=<?=$c['course_id']?>" class="flex-1 text-center py-1.5 bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 rounded-lg text-xs hover:bg-indigo-600/30 transition">Materials</a>
        <a href="?delete=<?=$c['course_id']?>" onclick="return confirm('Delete?')" class="px-3 py-1.5 bg-red-600/20 text-red-400 border border-red-500/30 rounded-lg text-xs hover:bg-red-600/30 transition">🗑</a>
      </div>
    </div>
    <?php endwhile;?>
  </div>
</div>
<div id="courseModal" class="<?=($edit_course||isset($_GET['action']))?'':'hidden'?> fixed inset-0 bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
  <div class="bg-gray-900 border border-white/10 rounded-2xl p-6 w-full max-w-lg shadow-2xl">
    <div class="flex items-center justify-between mb-5">
      <h2 class="font-semibold text-lg"><?=$edit_course?'✏️ Edit Course':'➕ New Course'?></h2>
      <button onclick="document.getElementById('courseModal').classList.add('hidden')" class="text-gray-400 hover:text-white text-2xl">×</button>
    </div>
    <form method="POST" class="space-y-4">
      <?php if($edit_course):?><input type="hidden" name="edit_id" value="<?=$edit_course['course_id']?>"><?php endif;?>
      <div><label class="block text-sm text-gray-300 mb-1">Course Title *</label>
        <input type="text" name="title" required value="<?=htmlspecialchars($edit_course['title']??'')?>" class="w-full px-4 py-2.5 bg-gray-800 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 transition" placeholder="e.g. Introduction to Database Systems"/></div>
      <div><label class="block text-sm text-gray-300 mb-1">Description</label>
        <textarea name="description" rows="3" class="w-full px-4 py-2.5 bg-gray-800 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 transition resize-none"><?=htmlspecialchars($edit_course['description']??'')?></textarea></div>
      <div class="grid grid-cols-2 gap-3">
        <div><label class="block text-sm text-gray-300 mb-1">Department</label>
          <input type="text" name="department" value="<?=htmlspecialchars($edit_course['department']??'Information Systems')?>" class="w-full px-3 py-2.5 bg-gray-800 border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500 transition"/></div>
        <div><label class="block text-sm text-gray-300 mb-1">Category</label>
          <select name="category" class="w-full px-3 py-2.5 bg-gray-800 border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500 transition">
            <?php foreach(['Database','Web Development','Software Engineering','Networking','AI & ML','Other'] as $opt):?>
            <option value="<?=$opt?>" <?=($edit_course['category']??'')===$opt?'selected':''?>><?=$opt?></option>
            <?php endforeach;?></select></div>
      </div>
      <div><label class="block text-sm text-gray-300 mb-1">🎥 Meeting Link</label>
        <input type="url" name="meeting_link" value="<?=htmlspecialchars($edit_course['meeting_link']??'')?>" class="w-full px-4 py-2.5 bg-gray-800 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 transition" placeholder="https://zoom.us/j/..."/></div>
      <div><label class="block text-sm text-gray-300 mb-1">Status</label>
        <select name="status" class="w-full px-3 py-2.5 bg-gray-800 border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500 transition">
          <option value="active" <?=($edit_course['status']??'active')==='active'?'selected':''?>>Active</option>
          <option value="inactive" <?=($edit_course['status']??'')==='inactive'?'selected':''?>>Inactive</option></select></div>
      <div class="flex gap-3 pt-2">
        <button type="button" onclick="document.getElementById('courseModal').classList.add('hidden')" class="flex-1 py-2.5 border border-white/10 rounded-xl text-gray-300 hover:bg-white/5 transition text-sm">Cancel</button>
        <button type="submit" class="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-500 rounded-xl text-white font-medium text-sm transition"><?=$edit_course?'Update Course':'Create Course'?></button>
      </div>
    </form>
  </div>
</div>
<script>
window.addEventListener('click',e=>{if(e.target.id==='courseModal')document.getElementById('courseModal').classList.add('hidden');});
document.querySelector('a[href*="action=new"]')?.addEventListener('click',e=>{e.preventDefault();document.getElementById('courseModal').classList.remove('hidden');});
</script>
</body></html>
