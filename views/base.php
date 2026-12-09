<!DOCTYPE html>
<html lang="tr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Siber Güvenlik Eğitim Platformu') ?> - Red &amp; Blue Team Hub</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        slate: {
                            850: '#151e2e',
                            950: '#0b0f17',
                        }
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CSRF Token Meta -->
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <!-- Favicon & Sekme Simgeleri -->
    <link rel="icon" href="<?= e(url_for('static', ['filename' => 'img/favicon.svg'])) ?>" type="image/svg+xml">
    <link rel="icon" href="<?= e(url_for('static', ['filename' => 'img/favicon-32.png'])) ?>" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="<?= e(url_for('static', ['filename' => 'img/apple-touch-icon.png'])) ?>">

    <!-- Custom Cyber CSS -->
    <link rel="stylesheet" href="<?= e(url_for('static', ['filename' => 'css/cyber.css'])) ?>?v=lock_blur_v2">
    <?= $extra_head ?? '' ?>
</head>
<body class="flex flex-col min-h-screen text-slate-200">

    <!-- Interactive Background -->
    <?php if (!empty($use_aurora_bg)): ?>
        <canvas id="aurora-bg-canvas" aria-hidden="true"></canvas>
        <canvas id="aurora-fx-canvas" aria-hidden="true"></canvas>
        <div id="aurora-vig" aria-hidden="true"></div>
    <?php else: ?>
        <div id="bg-container">
            <canvas id="cyber-bg-canvas"></canvas>
        </div>
        <div class="cyber-overlay"></div>
    <?php endif; ?>

    <!-- Top Navigation Bar -->
    <nav class="border-b border-white/10 bg-[#06090f]/85 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-[1600px] mx-auto px-2 sm:px-4 lg:px-6">
            <div class="flex items-center justify-between h-14 sm:h-16 gap-2">
                <!-- Brand / Logo -->
                <div class="flex items-center space-x-2 min-w-0">
                    <a href="<?= e(url_for('index')) ?>" class="flex items-center space-x-2 group min-w-0">
                        <img src="<?= e(url_for('static', ['filename' => 'img/logo.png'])) ?>" alt="NÖHÜ Siber Güvenlik Logo" class="w-8 h-8 sm:w-9 sm:h-9 object-contain drop-shadow-[0_0_8px_rgba(34,211,238,0.35)] group-hover:scale-105 transition-all duration-300 shrink-0">
                        <div class="leading-tight min-w-0">
                            <div class="font-bold text-white text-xs sm:text-sm tracking-tight group-hover:text-cyan-300 transition-colors truncate">NÖHÜ Siber Güvenlik</div>
                            <div class="text-[9px] text-slate-400 font-mono leading-none mt-0.5 hidden sm:block whitespace-nowrap">Eğitim &amp; Lab Platformu</div>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden xl:flex items-center space-x-1 text-xs font-medium shrink-0">
                    <a href="<?= e(url_for('index')) ?>" class="text-slate-300 hover:text-white hover:bg-slate-800/60 px-2 py-1.5 rounded-md transition-colors whitespace-nowrap">
                        Ana Sayfa
                    </a>
                    <a href="<?= e(url_for('red_team')) ?>" class="text-slate-300 hover:text-red-400 hover:bg-slate-800/60 px-2 py-1.5 rounded-md transition-colors flex items-center whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1.5 shrink-0"></span>Red Team
                    </a>
                    <a href="<?= e(url_for('blue_team')) ?>" class="text-slate-300 hover:text-blue-400 hover:bg-slate-800/60 px-2 py-1.5 rounded-md transition-colors flex items-center whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-1.5 shrink-0"></span>Blue Team
                    </a>
                    <a href="<?= e(url_for('purple_team')) ?>" class="text-slate-300 hover:text-purple-400 hover:bg-slate-800/60 px-2 py-1.5 rounded-md transition-colors flex items-center whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full bg-purple-500 mr-1.5 shrink-0"></span>Purple Team
                    </a>
                    <a href="<?= e(url_for('leaderboard')) ?>" class="text-slate-300 hover:text-amber-400 hover:bg-slate-800/60 px-2 py-1.5 rounded-md transition-colors whitespace-nowrap">
                        Sıralama
                    </a>
                    <a href="<?= e(url_for('events_page')) ?>" class="text-slate-300 hover:text-emerald-400 hover:bg-slate-800/60 px-2 py-1.5 rounded-md transition-colors flex items-center whitespace-nowrap">
                        <i class="fa-regular fa-calendar-days text-emerald-400 mr-1.5 text-xs shrink-0"></i>Etkinlikler
                    </a>
                    <?php $currentNavPath = rtrim((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'), '/') ?: '/'; ?>
                    <a href="<?= e(url_for('biz_kimiz')) ?>" class="<?= $currentNavPath === '/biz-kimiz' ? 'text-cyan-300 bg-cyan-950/60 border border-cyan-500/40' : 'text-slate-300 hover:text-cyan-400 hover:bg-slate-800/60' ?> px-2 py-1.5 rounded-md transition-colors flex items-center whitespace-nowrap">
                        <i class="fa-solid fa-users text-cyan-400 mr-1.5 text-xs shrink-0"></i>Biz Kimiz?
                    </a>
                    <a href="<?= e(url_for('feedback_page')) ?>" class="<?= $currentNavPath === '/geri-bildirim' ? 'text-cyan-300 bg-cyan-950/60 border border-cyan-500/40' : 'text-slate-300 hover:text-cyan-400 hover:bg-slate-800/60' ?> px-2 py-1.5 rounded-md transition-colors flex items-center whitespace-nowrap">
                        <i class="fa-solid fa-comment-dots text-cyan-400 mr-1.5 text-xs shrink-0"></i>Geri Bildirim
                    </a>
                    <?php if (!empty($current_user) && UserModel::isTeamLeader($current_user)): ?>
                    <a href="<?= e(url_for('admin_panel')) ?>" class="<?= UserModel::isSuperadmin($current_user) ? 'text-amber-300 hover:text-amber-200 bg-amber-950/40 hover:bg-amber-950/70 border-amber-500/40' : 'text-sky-300 hover:text-sky-200 bg-sky-950/40 hover:bg-sky-950/70 border-sky-500/40' ?> px-2 py-1.5 rounded-md transition-colors flex items-center border text-xs font-mono shadow-sm whitespace-nowrap shrink-0">
                        <?php if (UserModel::isSuperadmin($current_user)): ?>
                            <i class="fa-solid fa-crown mr-1.5 text-amber-400 text-xs shrink-0"></i><span>Yönetim</span>
                        <?php else: ?>
                            <i class="fa-solid fa-user-shield mr-1.5 text-sky-400 text-xs shrink-0"></i><span>Lider</span>
                        <?php endif; ?>
                    </a>
                    <?php endif; ?>
                </div>

                <!-- Auth Buttons / User Profile -->
                <div class="flex items-center space-x-1.5 shrink-0">
                    <?php if (!empty($current_user)): ?>
                        <a href="<?= e(url_for('dashboard')) ?>" class="flex items-center space-x-1.5 px-2 py-1.5 rounded-lg bg-slate-800/80 border border-slate-700 hover:border-blue-500 transition-all text-xs font-mono whitespace-nowrap shrink-0">
                            <i class="fa-solid fa-user text-blue-400 text-xs shrink-0"></i>
                            <span class="text-slate-200 font-semibold truncate max-w-[72px] sm:max-w-[110px] whitespace-nowrap"><?= e($current_user['username']) ?></span>
                            <?php if (UserModel::isSuperadmin($current_user)): ?>
                                <span class="hidden sm:inline-flex bg-amber-950/90 text-amber-300 border border-amber-600 text-[10px] px-1.5 py-0.5 rounded font-bold font-mono whitespace-nowrap shrink-0 items-center gap-1">👑 Root</span>
                            <?php elseif (UserModel::isTeamLeader($current_user)): ?>
                                <span class="hidden sm:inline-flex bg-sky-950/90 text-sky-300 border border-sky-600 text-[10px] px-1.5 py-0.5 rounded font-semibold font-mono whitespace-nowrap shrink-0 items-center gap-1">🛡️ Lider</span>
                            <?php elseif (UserModel::isUnregistered($current_user)): ?>
                                <span class="hidden sm:inline-flex bg-orange-950/90 text-orange-300 border border-orange-600 text-[10px] px-1.5 py-0.5 rounded font-semibold font-mono whitespace-nowrap shrink-0 items-center gap-1">⏳ Kayıtsız</span>
                            <?php endif; ?>
                            <?php if (($current_user['assigned_team'] ?? '') === 'red_team'): ?>
                                <span class="hidden xl:inline-flex bg-red-950 text-red-400 border border-red-800 text-[10px] px-1.5 py-0.5 rounded font-semibold whitespace-nowrap shrink-0">Red</span>
                            <?php elseif (($current_user['assigned_team'] ?? '') === 'blue_team'): ?>
                                <span class="hidden xl:inline-flex bg-blue-950 text-blue-400 border border-blue-800 text-[10px] px-1.5 py-0.5 rounded font-semibold whitespace-nowrap shrink-0">Blue</span>
                            <?php elseif (($current_user['assigned_team'] ?? '') === 'purple_team'): ?>
                                <span class="hidden xl:inline-flex bg-purple-950 text-purple-400 border border-purple-800 text-[10px] px-1.5 py-0.5 rounded font-semibold whitespace-nowrap shrink-0">Purple</span>
                            <?php endif; ?>
                            <span id="navbar-user-score" class="hidden 2xl:inline-flex bg-blue-900/60 text-blue-300 text-[10px] px-1.5 py-0.5 rounded font-semibold whitespace-nowrap shrink-0"><?= (int)$current_user['score'] ?> P</span>
                        </a>
                        <a href="<?= e(url_for('logout')) ?>" title="Çıkış Yap" class="p-1.5 rounded-lg bg-slate-800/80 border border-slate-700 text-slate-400 hover:text-red-400 hover:border-red-500/50 transition-colors shrink-0 flex items-center justify-center">
                            <i class="fa-solid fa-right-from-bracket text-xs"></i>
                        </a>
                    <?php else: ?>
                        <a href="<?= e(url_for('login')) ?>" class="text-xs sm:text-sm font-medium text-slate-300 hover:text-white px-2.5 py-1.5 transition-colors whitespace-nowrap shrink-0">
                            Giriş Yap
                        </a>
                        <a href="<?= e(url_for('register')) ?>" class="text-xs sm:text-sm font-medium px-3 sm:px-4 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition-colors whitespace-nowrap shrink-0">
                            Kayıt Ol
                        </a>
                    <?php endif; ?>
                    <!-- Mobile Menu Toggle -->
                    <button type="button" id="mobile-nav-toggle" aria-label="Menüyü Aç/Kapat" class="xl:hidden p-1.5 rounded-lg bg-slate-800/80 border border-slate-700 text-slate-300 hover:text-white hover:border-cyan-500/50 transition-colors shrink-0 flex items-center justify-center">
                        <i class="fa-solid fa-bars text-sm"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Dropdown Navigation -->
            <div id="mobile-nav-menu" class="hidden xl:hidden pb-3 pt-2 border-t border-white/10 space-y-1 text-xs font-medium">
                <a href="<?= e(url_for('index')) ?>" class="block px-3 py-2 rounded-md text-slate-300 hover:text-white hover:bg-slate-800/60">Ana Sayfa</a>
                <a href="<?= e(url_for('red_team')) ?>" class="flex items-center px-3 py-2 rounded-md text-slate-300 hover:text-red-400 hover:bg-slate-800/60">
                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-2"></span>Red Team
                </a>
                <a href="<?= e(url_for('blue_team')) ?>" class="flex items-center px-3 py-2 rounded-md text-slate-300 hover:text-blue-400 hover:bg-slate-800/60">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-2"></span>Blue Team
                </a>
                <a href="<?= e(url_for('purple_team')) ?>" class="flex items-center px-3 py-2 rounded-md text-slate-300 hover:text-purple-400 hover:bg-slate-800/60">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-500 mr-2"></span>Purple Team
                </a>
                <a href="<?= e(url_for('leaderboard')) ?>" class="block px-3 py-2 rounded-md text-slate-300 hover:text-amber-400 hover:bg-slate-800/60">Sıralama</a>
                <a href="<?= e(url_for('events_page')) ?>" class="flex items-center px-3 py-2 rounded-md text-slate-300 hover:text-emerald-400 hover:bg-slate-800/60">
                    <i class="fa-regular fa-calendar-days text-emerald-400 mr-2"></i>Etkinlikler
                </a>
                <a href="<?= e(url_for('biz_kimiz')) ?>" class="flex items-center px-3 py-2 rounded-md <?= $currentNavPath === '/biz-kimiz' ? 'text-cyan-300 bg-cyan-950/60 border border-cyan-500/40' : 'text-slate-300 hover:text-cyan-400 hover:bg-slate-800/60' ?>">
                    <i class="fa-solid fa-users text-cyan-400 mr-2"></i>Biz Kimiz?
                </a>
                <a href="<?= e(url_for('feedback_page')) ?>" class="flex items-center px-3 py-2 rounded-md <?= $currentNavPath === '/geri-bildirim' ? 'text-cyan-300 bg-cyan-950/60 border border-cyan-500/40' : 'text-slate-300 hover:text-cyan-400 hover:bg-slate-800/60' ?>">
                    <i class="fa-solid fa-comment-dots text-cyan-400 mr-2"></i>Geri Bildirim &amp; İletişim
                </a>
                <?php if (!empty($current_user) && UserModel::isTeamLeader($current_user)): ?>
                <a href="<?= e(url_for('admin_panel')) ?>" class="flex items-center px-3 py-2 rounded-md text-sky-300 hover:bg-slate-800/60 font-mono">
                    <i class="fa-solid fa-user-shield mr-2"></i>Yönetim Paneli
                </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Flash Messages Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full relative z-10">
        <?php foreach (get_flashed_messages() as $flashItem): ?>
            <?php
            $cat = (string)($flashItem['category'] ?? 'info');
            $alertColor = 'border-cyan-500/50 bg-cyan-950/60 text-cyan-200';
            if ($cat === 'danger') {
                $alertColor = 'border-red-500/50 bg-red-950/60 text-red-200';
            } elseif ($cat === 'warning') {
                $alertColor = 'border-amber-500/50 bg-amber-950/60 text-amber-200';
            } elseif ($cat === 'success') {
                $alertColor = 'border-emerald-500/50 bg-emerald-950/60 text-emerald-200';
            }
            ?>
            <div class="flex items-center justify-between p-4 mb-3 border rounded-lg backdrop-blur-sm <?= $alertColor ?>">
                <div class="flex items-center space-x-3 text-sm">
                    <i class="fa-solid fa-circle-info text-base"></i>
                    <span><?= e((string)($flashItem['message'] ?? '')) ?></span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-slate-400 hover:text-white">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Main Content Block -->
    <main class="flex-grow relative z-10">
        <?= $content ?>
    </main>

    <!-- Footer -->
    <footer class="border-t border-white/10 bg-[#06090f]/50 backdrop-blur-md py-6 text-xs text-slate-400 mt-12 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-3">
            <div class="flex items-center space-x-3">
                <img src="<?= e(url_for('static', ['filename' => 'img/logo.png'])) ?>" alt="NÖHÜ Siber Güvenlik Logo" class="w-8 h-8 object-contain drop-shadow-[0_0_6px_rgba(34,211,238,0.3)]">
                <div>
                    <p class="font-medium text-slate-300">Niğde Ömer Halisdemir Üniversitesi &bull; Bilgisayar ve Bilişim Bilimleri Fakültesi</p>
                    <p class="text-slate-500 mt-0.5">Bilgi Teknolojileri Güvenliği Bölümü - Siber Güvenlik Dönem Projesi</p>
                </div>
            </div>
            <div class="text-center md:text-right">
                <p class="text-slate-400">
                    Proje Ekibi: Sefa Gümüş, Aziz Mahmudlu, Halil İbrahim Çevik, Murat Saraç &bull;
                    <a href="<?= e(url_for('biz_kimiz')) ?>" class="text-cyan-400 hover:text-cyan-300 underline-offset-2 hover:underline font-medium">Biz Kimiz?</a>
                    &bull;
                    <a href="<?= e(url_for('feedback_page')) ?>" class="text-cyan-400 hover:text-cyan-300 underline-offset-2 hover:underline font-medium">Geri Bildirim</a>
                </p>
                <p class="text-slate-400 mt-1 font-mono text-[11px]">
                    <i class="fa-regular fa-envelope text-cyan-400 mr-1"></i>İletişim &amp; Destek:
                    <a href="mailto:<?= e(FeedbackModel::SUPPORT_EMAIL) ?>?subject=N%C3%96H%C3%9C%20CyberHub%20Geri%20Bildirim" class="text-cyan-300 hover:text-white underline-offset-2 hover:underline break-all"><?= e(FeedbackModel::SUPPORT_EMAIL) ?></a>
                </p>
                <p class="text-slate-500 mt-0.5">&copy; 2026 NÖHÜ Siber Lab</p>
            </div>
        </div>
    </footer>

    <?php require __DIR__ . '/partials/pdf_guide_modal.php'; ?>
    <?php require __DIR__ . '/partials/video_guide_modal.php'; ?>

    <!-- Main JS & Cyber Network JS -->
    <script src="<?= e(url_for('static', ['filename' => 'js/main.js'])) ?>?v=register_fix_php_v1"></script>
    <?php if (empty($use_aurora_bg)): ?>
    <script src="<?= e(url_for('static', ['filename' => 'js/cyber_bg.js'])) ?>?v=glass_fixed_v1"></script>
    <?php endif; ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('mobile-nav-toggle');
            const mobileMenu = document.getElementById('mobile-nav-menu');
            if (toggleBtn && mobileMenu) {
                toggleBtn.addEventListener('click', function () {
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
    </script>
    <?= $extra_scripts ?? '' ?>
</body>
</html>
