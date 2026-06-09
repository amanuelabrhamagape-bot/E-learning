<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
// Redirect logged-in users to dashboard
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/' . $_SESSION['role'] . '/dashboard.php');
    exit;
}
?>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>EduAI — AI-Based E-Learning Platform</title>
<meta name="description" content="A modern AI-powered e-learning platform for university students and teachers with course management, quizzes, and progress tracking."/>
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: { extend: { colors: {
    primary:  { 50:'#eef2ff',100:'#e0e7ff',200:'#c7d2fe',500:'#6366f1',600:'#4f46e5',700:'#4338ca',900:'#312e81' },
    accent:   { 400:'#34d399',500:'#10b981',600:'#059669' },
    dark:     { 800:'#1e293b',900:'#0f172a' }
  }}}
}
</script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
<style>
  body { font-family:'Inter',sans-serif; }
  .hero-gradient { background: linear-gradient(135deg,#0f172a 0%,#1e1b4b 50%,#0f172a 100%); }
  .card-hover { transition: transform .3s ease, box-shadow .3s ease; }
  .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(99,102,241,.25); }
  .glow { box-shadow: 0 0 30px rgba(99,102,241,.4); }
  @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }
  .float-anim { animation: float 4s ease-in-out infinite; }
  @keyframes fadeUp { from{opacity:0;transform:translateY(30px)} to{opacity:1;transform:translateY(0)} }
  .fade-up { animation: fadeUp .7s ease forwards; }
  .blob { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
</style>
</head>
<body class="bg-gray-950 text-white">

<!-- Navigation -->
<nav class="fixed top-0 w-full z-50 bg-gray-950/80 backdrop-blur-xl border-b border-white/10">
  <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
    <div class="flex items-center gap-3">
      <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center font-bold text-sm">AI</div>
      <span class="font-bold text-xl">Edu<span class="text-indigo-400">AI</span></span>
    </div>
    <div class="hidden md:flex items-center gap-8 text-sm text-gray-300">
      <a href="#features" class="hover:text-white transition">Features</a>
      <a href="#courses" class="hover:text-white transition">Courses</a>
      <a href="#department" class="hover:text-white transition">Department</a>
    </div>
    <div class="flex gap-3">
      <a href="login.php" class="px-4 py-2 text-sm text-gray-300 hover:text-white border border-white/20 rounded-lg hover:border-white/40 transition">Login</a>
      <a href="register.php" class="px-4 py-2 text-sm bg-indigo-600 hover:bg-indigo-500 rounded-lg font-medium transition">Get Started</a>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="hero-gradient min-h-screen flex items-center relative overflow-hidden pt-20">
  <div class="absolute inset-0 overflow-hidden pointer-events-none">
    <div class="absolute top-20 left-10 w-72 h-72 bg-indigo-600/20 blob float-anim"></div>
    <div class="absolute bottom-20 right-10 w-96 h-96 bg-purple-600/15 blob float-anim" style="animation-delay:2s"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-indigo-900/10 rounded-full blur-3xl"></div>
  </div>
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center relative z-10">
    <div class="fade-up">
      <div class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-500/20 border border-indigo-500/30 rounded-full text-indigo-300 text-sm mb-6">
        <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
        AI-Powered Learning Platform
      </div>
      <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mb-6">
        Learn Smarter<br/>with <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">AI-Powered</span><br/>Education
      </h1>
      <p class="text-gray-400 text-lg leading-relaxed mb-8">
        An intelligent e-learning platform that adapts to your learning style, tracks your progress, and connects you with world-class course materials.
      </p>
      <div class="flex flex-wrap gap-4">
        <a href="register.php" class="px-7 py-3.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 rounded-xl font-semibold text-white transition glow">
          Start Learning Free →
        </a>
        <a href="login.php?demo=1" class="px-7 py-3.5 border border-white/20 hover:border-white/40 rounded-xl font-medium text-gray-300 hover:text-white transition">
          View Demo
        </a>
      </div>
      <div class="mt-10 flex items-center gap-8 text-sm text-gray-400">
        <div class="flex items-center gap-2"><span class="text-green-400 font-bold text-lg">500+</span> Students</div>
        <div class="flex items-center gap-2"><span class="text-indigo-400 font-bold text-lg">50+</span> Courses</div>
        <div class="flex items-center gap-2"><span class="text-purple-400 font-bold text-lg">98%</span> Satisfaction</div>
      </div>
    </div>
    <div class="hidden md:block relative fade-up" style="animation-delay:.3s">
      <div class="relative">
        <div class="w-full aspect-square max-w-md mx-auto relative">
          <!-- Dashboard preview card -->
          <div class="bg-gray-900 border border-white/10 rounded-2xl p-5 shadow-2xl">
            <div class="flex items-center gap-3 mb-5">
              <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-lg">🎓</div>
              <div><div class="font-semibold text-sm">Student Dashboard</div><div class="text-gray-400 text-xs">Amanuel Agape</div></div>
            </div>
            <div class="space-y-3">
              <div class="bg-indigo-500/10 border border-indigo-500/20 rounded-xl p-3">
                <div class="flex justify-between items-center mb-2 text-xs">
                  <span class="text-gray-300">Database Systems</span><span class="text-indigo-400 font-bold">85%</span>
                </div>
                <div class="h-2 bg-gray-700 rounded-full"><div class="h-2 bg-indigo-500 rounded-full" style="width:85%"></div></div>
              </div>
              <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-xl p-3">
                <div class="flex justify-between items-center mb-2 text-xs">
                  <span class="text-gray-300">Web Development</span><span class="text-emerald-400 font-bold">72%</span>
                </div>
                <div class="h-2 bg-gray-700 rounded-full"><div class="h-2 bg-emerald-500 rounded-full" style="width:72%"></div></div>
              </div>
              <div class="bg-purple-500/10 border border-purple-500/20 rounded-xl p-3">
                <div class="flex justify-between items-center mb-2 text-xs">
                  <span class="text-gray-300">Software Engineering</span><span class="text-purple-400 font-bold">91%</span>
                </div>
                <div class="h-2 bg-gray-700 rounded-full"><div class="h-2 bg-purple-500 rounded-full" style="width:91%"></div></div>
              </div>
            </div>
            <div class="mt-4 p-3 bg-gray-800 rounded-xl flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-green-400 to-teal-500 flex items-center justify-center text-xs">🤖</div>
              <div class="text-xs text-gray-300">AI Chatbot: <span class="text-green-400">"Great progress! Try Web Dev next."</span></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Courses Section -->
<section id="courses" class="py-24 bg-gray-900/30">
  <div class="max-w-7xl mx-auto px-6">
    <div class="flex items-center justify-between mb-12">
      <div>
        <h2 class="text-4xl font-bold mb-4">Featured <span class="text-indigo-400">Courses</span></h2>
        <p class="text-gray-400">Master modern technologies with our specialized curriculum.</p>
      </div>
      <a href="login.php" class="text-indigo-400 hover:text-indigo-300 font-medium">View Catalog →</a>
    </div>
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php
      $courses_res = mysqli_query($conn, "SELECT c.*, u.name as teacher FROM courses c JOIN users u ON c.teacher_id=u.user_id WHERE status='active' LIMIT 4");
      while($c = mysqli_fetch_assoc($courses_res)):
      ?>
      <div class="bg-gray-900 border border-white/10 rounded-2xl p-5 card-hover flex flex-col">
        <div class="mb-4">
          <span class="px-2 py-1 bg-indigo-500/20 text-indigo-300 text-[10px] font-bold rounded-lg uppercase tracking-wider"><?= htmlspecialchars($c['category']) ?></span>
        </div>
        <h3 class="text-sm font-bold text-white mb-2 line-clamp-2"><?= htmlspecialchars($c['title']) ?></h3>
        <p class="text-xs text-gray-400 mb-4 flex-1 line-clamp-2"><?= htmlspecialchars($c['description']) ?></p>
        <div class="flex items-center justify-between pt-4 border-t border-white/5">
          <div class="text-[10px] text-gray-500">By <?= htmlspecialchars($c['teacher']) ?></div>
          <a href="register.php" class="text-[10px] font-bold text-indigo-400 hover:text-indigo-300 transition">ENROLL →</a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<!-- Features -->
<section id="features" class="py-24 bg-gray-950">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-16">
      <h2 class="text-4xl font-bold mb-4">Everything You Need to <span class="text-indigo-400">Succeed</span></h2>
      <p class="text-gray-400 max-w-2xl mx-auto">A complete ecosystem for learning, teaching, and growing — powered by intelligent AI.</p>
    </div>
    <div class="grid md:grid-cols-3 gap-8">
      <?php
      $features = [
        ['🤖','AI Chatbot Assistant','Get instant answers to your questions 24/7 with our intelligent AI chatbot trained on course content.','indigo'],
        ['📊','Progress Analytics','Visual dashboards and charts track your performance across all courses and quizzes in real-time.','purple'],
        ['🎯','Smart Recommendations','Our AI analyzes your learning patterns and recommends the most relevant courses for your goals.','blue'],
        ['📹','Video Lessons','Watch HD video lessons and join live classes via Zoom integration directly from the platform.','green'],
        ['📝','Interactive Quizzes','Timed MCQ quizzes with instant scoring and detailed performance feedback after each attempt.','yellow'],
        ['📚','Rich Learning Materials','Access PDFs, past exams, notes, and video resources organized by course and topic.','pink'],
      ];
      $colors = ['indigo'=>'from-indigo-600/20 to-indigo-600/5 border-indigo-500/30','purple'=>'from-purple-600/20 to-purple-600/5 border-purple-500/30','blue'=>'from-blue-600/20 to-blue-600/5 border-blue-500/30','green'=>'from-green-600/20 to-green-600/5 border-green-500/30','yellow'=>'from-yellow-600/20 to-yellow-600/5 border-yellow-500/30','pink'=>'from-pink-600/20 to-pink-600/5 border-pink-500/30'];
      foreach($features as $f): ?>
      <div class="card-hover p-6 bg-gradient-to-br <?= $colors[$f[3]] ?> border rounded-2xl">
        <div class="text-4xl mb-4"><?= $f[0] ?></div>
        <h3 class="text-lg font-semibold mb-2"><?= $f[1] ?></h3>
        <p class="text-gray-400 text-sm leading-relaxed"><?= $f[2] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Department Info -->
<section id="department" class="py-24 bg-gray-900/50">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid md:grid-cols-2 gap-16 items-center">
      <div>
        <div class="inline-block px-4 py-2 bg-indigo-500/20 text-indigo-300 rounded-full text-sm mb-4">Department Info</div>
        <h2 class="text-4xl font-bold mb-6">Department of <span class="text-indigo-400">Information Systems</span></h2>
        <p class="text-gray-400 leading-relaxed mb-6">The Department of Information Systems offers cutting-edge programs that blend technology, business, and data science. Our curriculum is designed to prepare students for the rapidly evolving digital landscape.</p>
        <div class="space-y-3">
          <?php $items = ['Undergraduate &amp; Postgraduate programs in IS','Specialized tracks: Databases, Web Dev, Software Engineering','Industry partnerships and internship programs','Research in AI, Big Data and Cloud Computing'];
          foreach($items as $i): ?>
          <div class="flex items-center gap-3 text-gray-300 text-sm">
            <span class="w-5 h-5 rounded-full bg-indigo-500 flex items-center justify-center text-xs">✓</span>
            <?= $i ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <?php $stats = [['50+','Courses Available','📚'],['500+','Active Students','🎓'],['20+','Expert Teachers','👨‍🏫'],['95%','Graduate Employment','💼']];
        foreach($stats as $s): ?>
        <div class="bg-gray-900 border border-white/10 rounded-2xl p-6 text-center card-hover">
          <div class="text-3xl mb-2"><?= $s[2] ?></div>
          <div class="text-2xl font-bold text-indigo-400 mb-1"><?= $s[0] ?></div>
          <div class="text-gray-400 text-sm"><?= $s[1] ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-24 bg-gradient-to-r from-indigo-900 to-purple-900">
  <div class="max-w-4xl mx-auto px-6 text-center">
    <h2 class="text-4xl font-bold mb-4">Ready to Transform Your Learning?</h2>
    <p class="text-indigo-200 mb-8 text-lg">Join thousands of students already learning smarter with EduAI.</p>
    <a href="register.php" class="inline-block px-10 py-4 bg-white text-indigo-700 font-bold rounded-xl hover:bg-indigo-50 transition text-lg">
      Create Free Account →
    </a>
  </div>
</section>

<!-- Footer -->
<footer class="bg-gray-950 border-t border-white/10 py-12">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-8">
    <div>
      <div class="flex items-center gap-3 mb-4">
        <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center font-bold text-sm">AI</div>
        <span class="font-bold text-xl">Edu<span class="text-indigo-400">AI</span></span>
      </div>
      <p class="text-gray-400 text-sm">An AI-powered e-learning platform for modern education.</p>
    </div>
    <div>
      <h4 class="font-semibold mb-4">Quick Links</h4>
      <div class="space-y-2 text-sm text-gray-400">
        <div><a href="login.php" class="hover:text-white transition">Login</a></div>
        <div><a href="register.php" class="hover:text-white transition">Register</a></div>
      </div>
    </div>
    <div>
      <h4 class="font-semibold mb-4">Contact</h4>
      <p class="text-gray-400 text-sm">Department of Information Systems<br/>Email: info@elearn.edu.et</p>
    </div>
  </div>
  <div class="text-center mt-8 text-gray-500 text-sm border-t border-white/10 pt-8">
    © 2025 EduAI. AI-Based E-Learning Platform. All rights reserved.
  </div>
</footer>

<script>
// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    e.preventDefault();
    document.querySelector(a.getAttribute('href'))?.scrollIntoView({ behavior:'smooth' });
  });
});
// Intersection fade
const observer = new IntersectionObserver(entries => {
  entries.forEach(e => { if(e.isIntersecting) e.target.classList.add('opacity-100','translate-y-0'); });
}, { threshold: 0.1 });
document.querySelectorAll('.card-hover').forEach(el => {
  el.classList.add('opacity-0','translate-y-4','transition-all','duration-700');
  observer.observe(el);
});
</script>
</body>
</html>
