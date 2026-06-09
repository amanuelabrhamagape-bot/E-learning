<?php
$user = getCurrentUser();
$base = BASE_URL;
?>
<aside id="sidebar" class="fixed left-0 top-0 h-full w-64 bg-gray-900 border-r border-white/10 z-40 flex flex-col transition-transform duration-300">
  <div class="p-5 border-b border-white/10">
    <a href="<?= $base ?>/index.php" class="flex items-center gap-3">
      <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center font-bold text-sm text-white">AI</div>
      <span class="font-bold text-xl text-white">Edu<span class="text-indigo-400">AI</span></span>
    </a>
  </div>
  <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
    <?php if ($user['role'] === 'teacher'): ?>
    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-3 mb-2 mt-2">Teacher Panel</p>
    <?php $links = [
      ['href'=>"$base/teacher/dashboard.php",         'icon'=>'🏠','label'=>'Dashboard'],
      ['href'=>"$base/teacher/courses_manage.php",     'icon'=>'📚','label'=>'My Courses'],
      ['href'=>"$base/teacher/upload_material.php",    'icon'=>'📤','label'=>'Upload Materials'],
      ['href'=>"$base/teacher/quiz_create.php",        'icon'=>'📝','label'=>'Create Quiz'],
      ['href'=>"$base/teacher/students_progress.php",  'icon'=>'📊','label'=>'Student Progress'],
      ['href'=>"$base/teacher/meeting_manage.php",     'icon'=>'🎥','label'=>'Meetings'],
    ];
    foreach($links as $l): ?>
    <a href="<?= $l['href'] ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition <?= (basename($_SERVER['PHP_SELF'])==basename($l['href']))?'bg-indigo-600/20 text-indigo-300':'' ?>">
      <span class="text-lg"><?= $l['icon'] ?></span>
      <span class="text-sm font-medium"><?= $l['label'] ?></span>
    </a>
    <?php endforeach; ?>
    <?php else: ?>
    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-3 mb-2 mt-2">Student Panel</p>
    <?php $links = [
      ['href'=>"$base/student/dashboard.php",  'icon'=>'🏠','label'=>'Dashboard'],
      ['href'=>"$base/student/courses.php",     'icon'=>'📚','label'=>'Browse Courses'],
      ['href'=>"$base/student/results.php",     'icon'=>'📊','label'=>'My Progress'],
      ['href'=>"$base/student/chatbot.php",     'icon'=>'🤖','label'=>'AI Chatbot'],
    ];
    foreach($links as $l): ?>
    <a href="<?= $l['href'] ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition <?= (basename($_SERVER['PHP_SELF'])==basename($l['href']))?'bg-indigo-600/20 text-indigo-300':'' ?>">
      <span class="text-lg"><?= $l['icon'] ?></span>
      <span class="text-sm font-medium"><?= $l['label'] ?></span>
    </a>
    <?php endforeach; ?>
    <?php endif; ?>
  </nav>
  <div class="p-4 border-t border-white/10">
    <div class="flex items-center gap-3 mb-3">
      <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-sm font-bold text-white">
        <?= strtoupper(substr($user['name'],0,1)) ?>
      </div>
      <div class="flex-1 min-w-0">
        <div class="text-sm font-medium text-white truncate"><?= htmlspecialchars($user['name']) ?></div>
        <div class="text-xs text-gray-400 capitalize"><?= $user['role'] ?></div>
      </div>
    </div>
    <a href="<?= $base ?>/logout.php" class="flex items-center gap-2 px-3 py-2 text-sm text-red-400 hover:text-red-300 hover:bg-red-500/10 rounded-xl transition">
      <span>🚪</span> Logout
    </a>
  </div>
</aside>
<div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-30 hidden" onclick="toggleSidebar()"></div>
<button onclick="toggleSidebar()" class="fixed top-4 left-4 z-50 md:hidden w-10 h-10 bg-gray-900 border border-white/10 rounded-xl flex items-center justify-center text-white">☰</button>
<script>
function toggleSidebar(){
  const s=document.getElementById('sidebar');const o=document.getElementById('sidebarOverlay');
  s.classList.toggle('-translate-x-full');o.classList.toggle('hidden');
}
</script>
