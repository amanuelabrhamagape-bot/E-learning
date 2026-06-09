<?php
// Auto-create upload directories and import database
// Run this once at: http://localhost/E-learning/setup.php
if (file_exists(__DIR__ . '/config/db.php')) {
    require_once __DIR__ . '/config/db.php';
} else {
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'elearning_db');
    define('BASE_URL', 'http://localhost/E-learning');
}

echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>EduAI Setup</title>';
echo '<script src="https://cdn.tailwindcss.com"></script>';
echo '<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">';
echo '</head><body class="bg-gray-950 text-white font-sans p-8">';
echo '<div class="max-w-2xl mx-auto">';
echo '<div class="flex items-center gap-3 mb-8">';
echo '<div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center font-bold">AI</div>';
echo '<h1 class="text-2xl font-bold">EduAI — Setup Wizard</h1></div>';
echo '<div class="space-y-4">';

// Step 1: Directories
$dirs = [
    __DIR__.'/uploads/materials',
    __DIR__.'/uploads/videos',
    __DIR__.'/uploads/exams',
    __DIR__.'/assets/css',
    __DIR__.'/assets/js',
];
$all_dirs_ok = true;
foreach($dirs as $dir){
    if(!is_dir($dir)){
        mkdir($dir, 0777, true);
    }
    $ok=is_dir($dir)&&is_writable($dir);
    if(!$ok) $all_dirs_ok=false;
    echo '<div class="flex items-center gap-3 p-3 '.($ok?'bg-green-500/10 border border-green-500/20':'bg-red-500/10 border border-red-500/20').' rounded-xl">';
    echo '<span>'.($ok?'✅':'❌').'</span>';
    echo '<span class="text-sm">'.basename($dir).' directory: '.($ok?'<span class="text-green-400">Ready & Writable</span>':'<span class="text-red-400">Not writable</span>').'</span>';
    echo '</div>';
}

// Step 2: Database
$conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS);
if(!$conn){
    echo '<div class="p-4 bg-red-500/10 border border-red-500/30 rounded-xl">';
    echo '<p class="text-red-300">❌ <strong>Cannot connect to MySQL.</strong> Make sure XAMPP MySQL is running.</p>';
    echo '<p class="text-sm text-gray-400 mt-1">Error: '.mysqli_connect_error().'</p></div>';
} else {
    // Create database
    mysqli_query($conn,"CREATE DATABASE IF NOT EXISTS `".DB_NAME."` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo '<div class="p-3 bg-green-500/10 border border-green-500/20 rounded-xl">';
    echo '<span class="text-sm">✅ Database <strong>'.DB_NAME.'</strong>: <span class="text-green-400">Created / Exists</span></span></div>';

    mysqli_select_db($conn, DB_NAME);

    // Check if already imported
    $r=mysqli_query($conn,"SHOW TABLES LIKE 'users'");
    $already = mysqli_num_rows($r) > 0;

    if(!$already){
        // Import SQL
        $sql_file = __DIR__.'/database/elearning.sql';
        if(file_exists($sql_file)){
            $sql = file_get_contents($sql_file);
            // Execute statements
            mysqli_multi_query($conn,$sql);
            do { if($res=mysqli_store_result($conn)) mysqli_free_result($res); } while(mysqli_more_results($conn)&&mysqli_next_result($conn));
            echo '<div class="p-3 bg-green-500/10 border border-green-500/20 rounded-xl">';
            echo '<span class="text-sm">✅ Database schema & seed data: <span class="text-green-400">Imported successfully!</span></span></div>';
        } else {
            echo '<div class="p-3 bg-red-500/10 border border-red-500/20 rounded-xl">';
            echo '<span class="text-sm text-red-300">❌ SQL file not found at database/elearning.sql</span></div>';
        }
    } else {
        $count=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM users"))['c'];
        echo '<div class="p-3 bg-blue-500/10 border border-blue-500/20 rounded-xl">';
        echo '<span class="text-sm">ℹ️ Database already has data ('.$count.' users). <span class="text-blue-400">Skipping import.</span></span></div>';
    }
}

// Summary
echo '<div class="mt-6 p-5 bg-indigo-500/10 border border-indigo-500/30 rounded-2xl">';
echo '<h2 class="font-semibold mb-3">🎉 Setup Complete!</h2>';
echo '<p class="text-sm text-gray-300 mb-4">Your EduAI platform is ready. Use these demo accounts:</p>';
echo '<div class="space-y-2 text-sm mb-4">';
echo '<div class="flex gap-3"><span class="text-indigo-300">👨‍🏫 Teacher:</span><code class="text-gray-300">teacher1@elearn.com</code><span class="text-gray-500">/ password: <code class="text-gray-300">password</code></span></div>';
echo '<div class="flex gap-3"><span class="text-emerald-300">🎓 Student:</span><code class="text-gray-300">student1@elearn.com</code><span class="text-gray-500">/ password: <code class="text-gray-300">password</code></span></div>';
echo '</div>';
echo '<div class="flex gap-3">';
echo '<a href="'.BASE_URL.'/login.php" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 rounded-xl text-sm font-medium transition">→ Go to Login</a>';
echo '<a href="'.BASE_URL.'/" class="px-5 py-2.5 border border-white/10 rounded-xl text-sm hover:bg-white/5 transition">→ Homepage</a>';
echo '</div></div>';
echo '</div></div></body></html>';
