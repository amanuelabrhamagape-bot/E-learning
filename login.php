<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/' . $_SESSION['role'] . '/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email && $password) {
        $stmt = mysqli_prepare($conn, "SELECT user_id, name, role, password_hash FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user   = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['email']   = $email;
            header('Location: ' . BASE_URL . '/' . $user['role'] . '/dashboard.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}

// Demo auto-login
if (isset($_GET['demo'])) {
    $stmt = mysqli_prepare($conn, "SELECT user_id, name, role, email FROM users WHERE role='student' LIMIT 1");
    mysqli_stmt_execute($stmt);
    $r = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($r) {
        $_SESSION['user_id'] = $r['user_id'];
        $_SESSION['name']    = $r['name'];
        $_SESSION['role']    = $r['role'];
        $_SESSION['email']   = $r['email'];
        header('Location: ' . BASE_URL . '/student/dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Login — EduAI</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<style>body{font-family:'Inter',sans-serif;}
.auth-bg{background:linear-gradient(135deg,#0f172a 0%,#1e1b4b 60%,#0f172a 100%);}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
.float-anim{animation:float 5s ease-in-out infinite;}
</style>
</head>
<body class="auth-bg min-h-screen flex items-center justify-center p-4">
<div class="absolute inset-0 overflow-hidden pointer-events-none">
  <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-indigo-600/15 rounded-full blur-3xl float-anim"></div>
  <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-purple-600/10 rounded-full blur-3xl float-anim" style="animation-delay:2s"></div>
</div>
<div class="w-full max-w-md relative z-10">
  <div class="text-center mb-8">
    <a href="index.php" class="inline-flex items-center gap-2 mb-6">
      <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center font-bold">AI</div>
      <span class="font-bold text-2xl text-white">Edu<span class="text-indigo-400">AI</span></span>
    </a>
    <h1 class="text-2xl font-bold text-white mb-1">Welcome back</h1>
    <p class="text-gray-400 text-sm">Sign in to continue your learning journey</p>
  </div>
  <div class="bg-gray-900/80 backdrop-blur-xl border border-white/10 rounded-2xl p-8 shadow-2xl">
    <?php if ($error): ?>
    <div class="mb-4 p-3 bg-red-500/20 border border-red-500/30 text-red-300 rounded-xl text-sm flex items-center gap-2">
      <span>⚠️</span><?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>
    <form method="POST" class="space-y-5">
      <div>
        <label class="block text-sm font-medium text-gray-300 mb-1.5">Email Address</label>
        <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email']??'') ?>"
          class="w-full px-4 py-3 bg-gray-800 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition"
          placeholder="your@email.com"/>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-300 mb-1.5">Password</label>
        <div class="relative">
          <input type="password" name="password" id="pwd" required
            class="w-full px-4 py-3 bg-gray-800 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition pr-12"
            placeholder="••••••••"/>
          <button type="button" onclick="togglePwd()" class="absolute right-4 top-3.5 text-gray-400 hover:text-white text-sm">👁</button>
        </div>
      </div>
      <button type="submit"
        class="w-full py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold rounded-xl transition shadow-lg shadow-indigo-500/25">
        Sign In →
      </button>
    </form>
    <!-- Demo Accounts -->
    <div class="mt-6 p-4 bg-gray-800/50 rounded-xl border border-white/5">
      <p class="text-xs text-gray-400 font-medium mb-3">🔑 Demo Accounts (password: <code class="text-indigo-400">password</code>)</p>
      <div class="grid grid-cols-2 gap-2 text-xs">
        <button onclick="fillDemo('teacher1@elearn.com')" class="px-3 py-2 bg-indigo-600/30 hover:bg-indigo-600/50 border border-indigo-500/30 text-indigo-300 rounded-lg transition text-left">
          👨‍🏫 Dr. Abebe (Teacher)
        </button>
        <button onclick="fillDemo('student1@elearn.com')" class="px-3 py-2 bg-emerald-600/30 hover:bg-emerald-600/50 border border-emerald-500/30 text-emerald-300 rounded-lg transition text-left">
          🎓 Amanuel (Student)
        </button>
      </div>
    </div>
    <p class="text-center text-sm text-gray-400 mt-6">
      Don't have an account? <a href="register.php" class="text-indigo-400 hover:text-indigo-300 font-medium">Sign up</a>
    </p>
  </div>
</div>
<script>
function togglePwd(){const p=document.getElementById('pwd');p.type=p.type==='password'?'text':'password';}
function fillDemo(email){document.querySelector('[name=email]').value=email;document.querySelector('[name=password]').value='password';}
</script>
</body>
</html>
