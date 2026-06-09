<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/' . $_SESSION['role'] . '/dashboard.php'); exit;
}

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'student';
    if (!in_array($role, ['teacher','student'])) $role = 'student';

    if (!$name || !$email || !$password) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $check = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email=?");
        mysqli_stmt_bind_param($check,'s',$email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);
        if (mysqli_stmt_num_rows($check) > 0) {
            $error = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)");
            mysqli_stmt_bind_param($stmt,'ssss',$name,$email,$hash,$role);
            if (mysqli_stmt_execute($stmt)) {
                $success = 'Account created! You can now log in.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
            mysqli_stmt_close($stmt);
        }
        mysqli_stmt_close($check);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Register — EduAI</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<style>body{font-family:'Inter',sans-serif;}
.auth-bg{background:linear-gradient(135deg,#0f172a 0%,#1e1b4b 60%,#0f172a 100%);}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
.float-anim{animation:float 5s ease-in-out infinite;}
.role-card{cursor:pointer;transition:all .2s;}
.role-card.selected{border-color:#6366f1;background:rgba(99,102,241,.15);}
</style>
</head>
<body class="auth-bg min-h-screen flex items-center justify-center p-4">
<div class="absolute inset-0 overflow-hidden pointer-events-none">
  <div class="absolute top-1/3 left-1/3 w-72 h-72 bg-indigo-600/15 rounded-full blur-3xl float-anim"></div>
  <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-purple-600/10 rounded-full blur-3xl float-anim" style="animation-delay:2.5s"></div>
</div>
<div class="w-full max-w-md relative z-10">
  <div class="text-center mb-8">
    <a href="index.php" class="inline-flex items-center gap-2 mb-6">
      <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center font-bold">AI</div>
      <span class="font-bold text-2xl text-white">Edu<span class="text-indigo-400">AI</span></span>
    </a>
    <h1 class="text-2xl font-bold text-white mb-1">Create your account</h1>
    <p class="text-gray-400 text-sm">Join thousands of learners today</p>
  </div>
  <div class="bg-gray-900/80 backdrop-blur-xl border border-white/10 rounded-2xl p-8 shadow-2xl">
    <?php if ($error): ?>
    <div class="mb-4 p-3 bg-red-500/20 border border-red-500/30 text-red-300 rounded-xl text-sm">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php elseif ($success): ?>
    <div class="mb-4 p-3 bg-green-500/20 border border-green-500/30 text-green-300 rounded-xl text-sm">✅ <?= $success ?> <a href="login.php" class="underline">Login here</a></div>
    <?php endif; ?>
    <form method="POST" class="space-y-5">
      <!-- Role selector -->
      <div>
        <label class="block text-sm font-medium text-gray-300 mb-2">I am a...</label>
        <div class="grid grid-cols-2 gap-3">
          <label class="role-card border border-white/10 rounded-xl p-4 text-center <?= (($_POST['role']??'student')==='student')?'selected':'' ?>">
            <input type="radio" name="role" value="student" class="sr-only" <?= (($_POST['role']??'student')==='student')?'checked':'' ?>>
            <div class="text-2xl mb-1">🎓</div>
            <div class="text-sm font-medium text-white">Student</div>
            <div class="text-xs text-gray-400">Learn & Grow</div>
          </label>
          <label class="role-card border border-white/10 rounded-xl p-4 text-center <?= (($_POST['role']??'')==='teacher')?'selected':'' ?>">
            <input type="radio" name="role" value="teacher" class="sr-only" <?= (($_POST['role']??'')==='teacher')?'checked':'' ?>>
            <div class="text-2xl mb-1">👨‍🏫</div>
            <div class="text-sm font-medium text-white">Teacher</div>
            <div class="text-xs text-gray-400">Teach & Inspire</div>
          </label>
        </div>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-300 mb-1.5">Full Name</label>
        <input type="text" name="name" required value="<?= htmlspecialchars($_POST['name']??'') ?>"
          class="w-full px-4 py-3 bg-gray-800 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 transition"
          placeholder="Your full name"/>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-300 mb-1.5">Email Address</label>
        <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email']??'') ?>"
          class="w-full px-4 py-3 bg-gray-800 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 transition"
          placeholder="your@email.com"/>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-300 mb-1.5">Password</label>
        <input type="password" name="password"  required
          class="w-full px-4 py-3 bg-gray-800 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 transition"
          placeholder="Min. 6 characters"/>
      </div>
      <button type="submit"
        class="w-full py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold rounded-xl transition shadow-lg shadow-indigo-500/25">
        Create Account →
      </button>
    </form>
    <p class="text-center text-sm text-gray-400 mt-6">
      Already have an account? <a href="login.php" class="text-indigo-400 hover:text-indigo-300 font-medium">Sign in</a>
    </p>
  </div>
</div>
<script>
document.querySelectorAll('.role-card').forEach(card => {
  card.addEventListener('click', () => {
    document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
    card.classList.add('selected');
    card.querySelector('input').checked = true;
  });
});
</script>
</body>
</html>
