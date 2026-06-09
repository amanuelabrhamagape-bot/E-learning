<header class="fixed top-0 right-0 left-0 md:left-64 h-16 bg-gray-900/80 backdrop-blur-xl border-b border-white/10 z-30 px-6 flex items-center justify-between shadow-lg">
    <!-- Title Area -->
    <div class="flex items-center gap-4">
        <h2 class="text-sm font-bold text-white hidden sm:block tracking-wide uppercase">
            <?= htmlspecialchars(ucfirst(str_replace(['_', 'dashboard'], [' ', 'Home'], basename($_SERVER['PHP_SELF'], '.php')))) ?>
        </h2>
    </div>

    <!-- Actions Area -->
    <div class="flex items-center gap-3 sm:gap-6">
        <!-- Search form -->
        <form action="<?= BASE_URL ?>/student/courses.php" method="GET" class="relative hidden lg:block group">
            <span class="absolute left-3 top-2.5 text-gray-500 text-sm group-focus-within:text-indigo-400 transition-colors">🔍</span>
            <input type="text" name="search" placeholder="Search for courses..." 
                class="bg-white/5 border border-white/10 rounded-full py-2.5 pl-10 pr-4 text-xs text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 w-64 xl:w-80 transition-all">
        </form>

        <div class="flex items-center gap-2">
            <!-- Notifications -->
            <div class="relative group">
                <button class="p-2.5 text-gray-400 hover:text-white hover:bg-white/5 rounded-xl transition-all">
                    <span class="text-xl">🔔</span>
                    <span class="absolute top-2 right-2 w-2.5 h-2.5 bg-indigo-500 rounded-full border-2 border-gray-900 animate-pulse"></span>
                </button>
                <div class="absolute right-0 mt-2 w-72 bg-gray-900 border border-white/10 rounded-2xl shadow-2xl overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                    <div class="p-3 border-b border-white/10 bg-white/5 text-xs font-bold text-gray-400 uppercase tracking-wider">Notifications</div>
                    <div class="p-4 text-center">
                        <div class="text-2xl mb-2">🎉</div>
                        <div class="text-xs text-gray-300">Welcome to EduAI! Explore your new dashboard.</div>
                    </div>
                </div>
            </div>

            <!-- Profile Dropdown -->
            <div class="relative group pl-4 border-l border-white/10 ml-2">
                <button class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-bold text-white"><?= htmlspecialchars($user['name']) ?></div>
                        <div class="text-[10px] text-gray-500 uppercase tracking-tighter"><?= $user['role'] ?></div>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-sm font-black text-white shadow-lg shadow-indigo-500/20 group-hover:scale-105 transition-transform">
                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                    </div>
                </button>
                <div class="absolute right-0 mt-2 w-48 bg-gray-900 border border-white/10 rounded-2xl shadow-2xl overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                    <div class="p-2">
                        <a href="<?= BASE_URL ?>/logout.php" class="flex items-center gap-3 px-3 py-2 text-xs text-red-400 hover:bg-red-500/10 rounded-xl transition">
                            <span>🚪</span> Sign Out
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
