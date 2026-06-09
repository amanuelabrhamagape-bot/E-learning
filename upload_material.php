<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
requireRole('teacher');
$user = getCurrentUser(); $tid = $user['id'];
$msg = $err = '';
$dirs = ['../uploads/materials/','../uploads/videos/','../uploads/exams/'];
foreach($dirs as $d) if(!is_dir($d)) mkdir($d,0777,true);

if (isset($_GET['delete'])) {
    $mid=(int)$_GET['delete'];
    $r=mysqli_fetch_assoc(mysqli_query($conn,"SELECT file_path,type FROM materials WHERE material_id=$mid"));
    if($r&&$r['file_path']){$dir=$r['type']==='video'?$dirs[1]:($r['type']==='exam'?$dirs[2]:$dirs[0]);@unlink($dir.$r['file_path']);}
    mysqli_query($conn,"DELETE FROM materials WHERE material_id=$mid");$msg='Material deleted.';
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    $course_id=(int)($_POST['course_id']??0);$title=sanitize($conn,$_POST['title']??'');
    $type=$_POST['type']??'pdf';$desc=sanitize($conn,$_POST['description']??'');$ext_url=sanitize($conn,$_POST['external_url']??'');
    if(!$course_id||!$title){$err='Course and title required.';}
    else{
        $file_path='';
        if(in_array($type,['pdf','exam','video'])&&isset($_FILES['file'])&&$_FILES['file']['error']===0){
            $ext=strtolower(pathinfo($_FILES['file']['name'],PATHINFO_EXTENSION));
            $safe=uniqid().'_'.preg_replace('/[^a-zA-Z0-9._-]/','',$_FILES['file']['name']);
            $dest=$type==='video'?$dirs[1]:($type==='exam'?$dirs[2]:$dirs[0]);
            $allowed=$type==='video'?['mp4','webm','ogg','mov']:['pdf','doc','docx','ppt','pptx'];
            if(!in_array($ext,$allowed)){$err="Invalid file type for $type.";}
            elseif($_FILES['file']['size']>200*1024*1024){$err='File exceeds 200MB.';}
            else{move_uploaded_file($_FILES['file']['tmp_name'],$dest.$safe);$file_path=$safe;}
        }
        if(!$err){
            $stmt=mysqli_prepare($conn,"INSERT INTO materials (course_id,title,type,file_path,external_url,description) VALUES (?,?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt,'isssss',$course_id,$title,$type,$file_path,$ext_url,$desc);
            mysqli_stmt_execute($stmt);mysqli_stmt_close($stmt);$msg="'$title' uploaded!";
        }
    }
}

$sel_course=(int)($_GET['course_id']??0);
$courses_arr=[];$cr=mysqli_query($conn,"SELECT course_id,title FROM courses WHERE teacher_id=$tid ORDER BY title");
while($c=mysqli_fetch_assoc($cr))$courses_arr[]=$c;
$materials=$sel_course?mysqli_query($conn,"SELECT * FROM materials WHERE course_id=$sel_course ORDER BY created_at DESC"):mysqli_query($conn,"SELECT m.*,c.title course_title FROM materials m JOIN courses c ON m.course_id=c.course_id WHERE c.teacher_id=$tid ORDER BY m.created_at DESC LIMIT 20");
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Upload Materials — EduAI</title><script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<style>body{font-family:'Inter',sans-serif;background:#0f172a;color:white;}</style></head>
<body><?php include '../includes/sidebar.php'; ?>
<?php include '../includes/header.php'; ?>
<div class="md:ml-64 min-h-screen p-6 pt-20">
  <div class="mb-6"><h1 class="text-2xl font-bold">📤 Upload Materials</h1><p class="text-gray-400 mt-1">Upload PDFs, videos, past exams, or add links.</p></div>
  <?php if($msg):?><div class="mb-4 p-3 bg-green-500/20 border border-green-500/30 text-green-300 rounded-xl text-sm">✅ <?=$msg?></div><?php endif;?>
  <?php if($err):?><div class="mb-4 p-3 bg-red-500/20 border border-red-500/30 text-red-300 rounded-xl text-sm">⚠️ <?=$err?></div><?php endif;?>
  <div class="grid md:grid-cols-2 gap-6">
    <div class="bg-gray-900 border border-white/10 rounded-2xl p-6">
      <h2 class="font-semibold mb-5">➕ Add New Material</h2>
      <form method="POST" enctype="multipart/form-data" class="space-y-4">
        <div><label class="block text-sm text-gray-300 mb-1">Select Course *</label>
          <select name="course_id" required class="w-full px-3 py-2.5 bg-gray-800 border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
            <option value="">-- Choose Course --</option>
            <?php foreach($courses_arr as $c):?><option value="<?=$c['course_id']?>" <?=$sel_course==$c['course_id']?'selected':''?>><?=htmlspecialchars($c['title'])?></option><?php endforeach;?>
          </select></div>
        <div><label class="block text-sm text-gray-300 mb-1">Title *</label>
          <input type="text" name="title" required class="w-full px-4 py-2.5 bg-gray-800 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500" placeholder="e.g. Chapter 3 Notes"/></div>
        <div><label class="block text-sm text-gray-300 mb-1">Type *</label>
          <select name="type" id="typeSelect" onchange="updateInput()" class="w-full px-3 py-2.5 bg-gray-800 border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
            <option value="pdf">📄 PDF / Notes / Document</option>
            <option value="video">🎬 Video Lesson</option>
            <option value="exam">📋 Past Exam</option>
            <option value="link">🔗 External Link</option>
          </select></div>
        <div id="fileDiv"><label class="block text-sm text-gray-300 mb-1">Upload File</label>
          <input type="file" name="file" class="w-full px-4 py-2 bg-gray-800 border border-white/10 rounded-xl text-gray-300 text-sm file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-indigo-600 file:text-white"/>
          <p id="hint" class="text-xs text-gray-500 mt-1">PDF, DOC, DOCX, PPT (max 200MB)</p></div>
        <div id="linkDiv" class="hidden"><label class="block text-sm text-gray-300 mb-1">External URL</label>
          <input type="url" name="external_url" class="w-full px-4 py-2.5 bg-gray-800 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500" placeholder="https://..."/></div>
        <div><label class="block text-sm text-gray-300 mb-1">Description (optional)</label>
          <textarea name="description" rows="2" class="w-full px-4 py-2.5 bg-gray-800 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 resize-none" placeholder="Brief description..."></textarea></div>
        <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-500 rounded-xl font-medium transition">📤 Upload</button>
      </form>
    </div>
    <div class="bg-gray-900 border border-white/10 rounded-2xl p-6">
      <div class="flex items-center justify-between mb-5">
        <h2 class="font-semibold">📋 Uploaded Materials</h2>
        <select onchange="location='?course_id='+this.value" class="px-3 py-1.5 bg-gray-800 border border-white/10 rounded-lg text-sm text-white focus:outline-none">
          <option value="0">All Courses</option>
          <?php foreach($courses_arr as $c):?><option value="<?=$c['course_id']?>" <?=$sel_course==$c['course_id']?'selected':''?>><?=htmlspecialchars($c['title'])?></option><?php endforeach;?>
        </select>
      </div>
      <div class="space-y-3 max-h-[520px] overflow-y-auto pr-1">
        <?php $icons=['pdf'=>'📄','video'=>'🎬','exam'=>'📋','link'=>'🔗'];$colors=['pdf'=>'indigo','video'=>'purple','exam'=>'amber','link'=>'teal'];
        while($m=mysqli_fetch_assoc($materials)):$ic=$icons[$m['type']]??'📎';$tc=$colors[$m['type']]??'gray';?>
        <div class="flex items-start gap-3 p-3 bg-gray-800/50 border border-white/5 rounded-xl hover:border-white/10 transition">
          <div class="w-9 h-9 rounded-lg bg-<?=$tc?>-500/20 flex items-center justify-center text-lg flex-shrink-0"><?=$ic?></div>
          <div class="flex-1 min-w-0">
            <div class="text-sm font-medium truncate"><?=htmlspecialchars($m['title'])?></div>
            <?php if(isset($m['course_title'])):?><div class="text-xs text-gray-400 truncate"><?=htmlspecialchars($m['course_title'])?></div><?php endif;?>
            <div class="flex items-center gap-2 mt-1">
              <span class="text-xs px-2 py-0.5 bg-<?=$tc?>-500/20 text-<?=$tc?>-400 rounded-full capitalize"><?=$m['type']?></span>
              <?php if($m['external_url']):?><a href="<?=htmlspecialchars($m['external_url'])?>" target="_blank" class="text-xs text-indigo-400">🔗 Open</a><?php endif;?>
            </div>
          </div>
          <a href="?delete=<?=$m['material_id']?><?=$sel_course?"&course_id=$sel_course":''?>" onclick="return confirm('Delete?')" class="text-red-400 hover:text-red-300 text-lg">🗑</a>
        </div>
        <?php endwhile;?>
      </div>
    </div>
  </div>
</div>
<script>
function updateInput(){
  const t=document.getElementById('typeSelect').value;
  const fd=document.getElementById('fileDiv'),ld=document.getElementById('linkDiv'),h=document.getElementById('hint');
  if(t==='link'){fd.classList.add('hidden');ld.classList.remove('hidden');}
  else{fd.classList.remove('hidden');ld.classList.add('hidden');h.textContent=t==='video'?'MP4,WEBM,OGG,MOV (max 200MB)':'PDF,DOC,DOCX,PPT (max 200MB)';}
}
</script>
</body></html>
