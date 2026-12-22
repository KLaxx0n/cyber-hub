<?php
require_once dirname(__DIR__) . '/partials/guide_macros.php';
$labCount = count($labs);
$remCols = 3 - ($labCount % 3);
$remClass = $remCols === 2 ? 'lg:col-span-2' : ($remCols === 3 ? 'lg:col-span-3' : '');
$isUnregisteredUser = !empty($current_user) && UserModel::isUnregistered($current_user);
$isSuperadminUser = !empty($current_user) && UserModel::isSuperadmin($current_user);
$currentPagePath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
?>
<div class="relative min-h-[460px]">
    <?php require __DIR__ . '/_unregistered_lab_overlay.php'; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 <?= $isUnregisteredUser ? 'unregistered-locked-grid' : '' ?>" <?= $isUnregisteredUser ? 'aria-hidden="true"' : '' ?>>
    <?php foreach ($labs as $lab): ?>
    <?php
        $labId = (int)$lab['id'];
        $slug = (string)$lab['slug'];
        $isDone = in_array($labId, $user_completed_ids, true);
        $prog = $user_progress_map[$labId] ?? null;
        $totalTasks = $task_counts[$slug] ?? 0;
        $difficulty = (string)($lab['difficulty'] ?? '');
        $warning = $lab_warnings[$slug] ?? null;
        $guide = $lab_guides[$slug] ?? null;
        $video = $lab_videos[$slug] ?? null;
        $fbUser = $lab['first_blood_username'] ?? null;
        $isPublished = !empty($lab['is_published']);
    ?>
    <div class="cyber-card <?= e($teamTheme['card_class']) ?> p-6 flex flex-col justify-between border-l-4 <?= !$isPublished ? 'border-l-amber-500 opacity-75 ring-1 ring-amber-500/40' : ($isDone ? 'border-l-emerald-500' : e($teamTheme['border_l'])) ?> shadow-md relative">
        <div>
            <!-- Top Badges -->
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <div class="flex items-center gap-1.5 flex-wrap">
                    <?php if ($isSuperadminUser): ?>
                    <details class="relative lab-admin-menu">
                        <summary class="list-none w-7 h-7 rounded-md bg-slate-900/90 hover:bg-slate-800 border border-slate-700/80 hover:border-amber-500/70 text-slate-300 hover:text-amber-300 flex items-center justify-center cursor-pointer transition-colors select-none"
                                 title="Lab Yönetimi (Root)">
                            <i class="fa-solid fa-ellipsis-vertical text-xs"></i>
                        </summary>
                        <div class="absolute left-0 top-8 w-48 rounded-lg bg-slate-950/95 backdrop-blur-md border border-slate-700/90 shadow-2xl py-1.5 z-30 font-mono text-xs">
                            <form action="<?= e(url_for('admin_toggle_publish_lab', ['lab_id' => $labId])) ?>" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="redirect_to" value="<?= e($currentPagePath) ?>">
                                <button type="submit" class="w-full text-left px-3 py-2 flex items-center gap-2 transition-colors cursor-pointer <?= $isPublished ? 'text-amber-300 hover:bg-amber-950/60' : 'text-emerald-300 hover:bg-emerald-950/60' ?>">
                                    <?php if ($isPublished): ?>
                                        <i class="fa-solid fa-eye-slash w-4 text-center"></i>
                                        <span>Labı Gizle</span>
                                    <?php else: ?>
                                        <i class="fa-solid fa-eye w-4 text-center"></i>
                                        <span>Labı Göster</span>
                                    <?php endif; ?>
                                </button>
                            </form>
                            <div class="my-1 border-t border-slate-800"></div>
                            <form action="<?= e(url_for('admin_delete_lab', ['lab_id' => $labId])) ?>" method="POST"
                                  onsubmit="return confirm('«<?= e(addslashes((string)$lab['title'])) ?>» laboratuvarını kalıcı olarak kaldırmak istediğinize emin misiniz?');">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="redirect_to" value="<?= e($currentPagePath) ?>">
                                <button type="submit" class="w-full text-left px-3 py-2 flex items-center gap-2 text-rose-400 hover:bg-rose-950/60 transition-colors cursor-pointer">
                                    <i class="fa-solid fa-trash-can w-4 text-center"></i>
                                    <span>Labı Kaldır</span>
                                </button>
                            </form>
                        </div>
                    </details>
                    <?php endif; ?>

                    <?php if ($difficulty === 'Kolay' || $difficulty === 'Başlangıç'): ?>
                        <span class="text-[11px] font-mono px-2.5 py-0.5 rounded-full bg-emerald-950/90 text-emerald-300 border border-emerald-700/80 font-semibold">
                            <i class="fa-solid fa-signal mr-1"></i><?= e($difficulty) ?>
                        </span>
                    <?php elseif ($difficulty === 'Orta'): ?>
                        <span class="text-[11px] font-mono px-2.5 py-0.5 rounded-full bg-amber-950/90 text-amber-300 border border-amber-700/80 font-semibold">
                            <i class="fa-solid fa-signal mr-1"></i><?= e($difficulty) ?>
                        </span>
                    <?php else: ?>
                        <span class="text-[11px] font-mono px-2.5 py-0.5 rounded-full bg-rose-950/90 text-rose-300 border border-rose-700/80 font-semibold">
                            <i class="fa-solid fa-signal mr-1"></i><?= e($difficulty) ?>
                        </span>
                    <?php endif; ?>

                    <?php if (!$isPublished): ?>
                        <span class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-amber-950/90 text-amber-300 border border-amber-600/80 font-bold uppercase tracking-wider">
                            <i class="fa-solid fa-eye-slash mr-1"></i>Gizli
                        </span>
                    <?php endif; ?>
                </div>

                <span class="text-xs font-mono font-bold text-amber-300 bg-amber-950/70 px-2.5 py-0.5 rounded border border-amber-700/80">
                    +<?= (int)$lab['points'] ?> Puan
                </span>
            </div>

            <!-- Sub-category -->
            <div class="text-[11px] font-mono <?= e($teamTheme['sub_text']) ?> mb-1.5 flex items-center gap-1.5">
                <i class="<?= e($teamTheme['sub_icon']) ?> text-[10px]"></i>
                <span><?= e(!empty($lab['sub_category']) ? $lab['sub_category'] : $teamTheme['sub_fallback']) ?></span>
            </div>

            <!-- Title & Description -->
            <h2 class="text-lg font-bold text-white mb-2 leading-snug">
                <?= e($lab['title']) ?>
            </h2>
            <p class="text-xs text-slate-300 leading-relaxed mb-4">
                <?= e($lab['description']) ?>
            </p>

            <?php if ($warning): ?>
            <div class="mb-4 p-2.5 rounded-lg bg-amber-950/50 border border-amber-600/60 text-amber-200 text-[11px] font-mono leading-relaxed flex items-start gap-2">
                <i class="fa-solid fa-triangle-exclamation text-amber-400 mt-0.5 shrink-0"></i>
                <div>
                    <span class="font-bold text-amber-300"><?= e($warning['title']) ?>:</span>
                    <span><?= e($warning['text']) ?></span>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="pt-4 border-t border-white/10 space-y-3 font-mono text-xs">
            <!-- Lab Meta Info -->
            <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-400">
                <div class="flex items-center gap-3">
                    <span><i class="fa-regular fa-clock text-slate-500 mr-1"></i><?= intdiv((int)$lab['time_limit_sec'], 60) ?> Dakika</span>
                    <?php if (($lab['lab_type'] ?? '') === 'multi_task' && $totalTasks > 0): ?>
                    <span><i class="fa-solid fa-bullseye <?= e($teamTheme['task_icon_color']) ?> mr-1"></i><?= (int)$totalTasks ?> Görev</span>
                    <?php endif; ?>
                </div>

                <?php if ($isDone): ?>
                    <span class="text-emerald-400 font-bold flex items-center gap-1">
                        <i class="fa-solid fa-circle-check"></i>ÇÖZÜLDÜ
                    </span>
                <?php elseif ($prog && ($prog['solved_count'] ?? 0) > 0 && $totalTasks > 0): ?>
                    <span class="text-amber-300 font-bold flex items-center gap-1">
                        <i class="fa-solid fa-spinner"></i><?= (int)$prog['solved_count'] ?>/<?= (int)$totalTasks ?> Görev
                    </span>
                <?php else: ?>
                    <span class="text-slate-300 flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>HAZIR
                    </span>
                <?php endif; ?>
            </div>

            <!-- First Blood Pill -->
            <div class="text-[11px]">
                <?php if ($fbUser): ?>
                    <div class="px-2.5 py-1 rounded <?= e($teamTheme['fb_box']) ?> flex items-center gap-1.5">
                        <i class="fa-solid fa-droplet <?= e($teamTheme['fb_icon']) ?>"></i>
                        <span>İlk Kan: <strong class="text-white"><?= e($fbUser) ?></strong></span>
                    </div>
                <?php else: ?>
                    <div class="px-2.5 py-1 rounded bg-amber-950/40 border border-amber-700/50 text-amber-300 flex items-center gap-1.5">
                        <i class="fa-solid fa-trophy text-amber-400"></i>
                        <span>İlk Kan Boşta (+50 Puan Bonus)</span>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!$isUnregisteredUser && ($guide || $video)): ?>
                <?= render_prep_guide_button(
                    $guide,
                    $video,
                    $teamTheme['guide_btn_class'],
                    ($guide ? $guide['label'] : $video['label']),
                    $teamTheme['guide_icon_class'],
                    true
                ) ?>
            <?php endif; ?>

            <!-- Action Button -->
            <?php if ($isUnregisteredUser): ?>
            <div class="w-full py-2.5 px-4 rounded-lg font-bold text-xs flex items-center justify-center gap-2 transition-all bg-orange-950/70 text-orange-300 border border-orange-700/80 cursor-not-allowed select-none"
                 title="Laboratuvarlara erişmek için yönetici tarafından Öğrenci rolüne onaylanmalısınız.">
                <i class="fa-solid fa-lock"></i>
                <span>Kayıt Onay Bekliyor</span>
            </div>
            <?php else: ?>
            <a href="<?= e(url_for('lab_detail', ['slug' => $slug])) ?>"
               class="w-full py-2.5 px-4 rounded-lg font-bold text-xs flex items-center justify-center gap-2 transition-all shadow-md <?= $isDone ? 'bg-emerald-700/80 hover:bg-emerald-600 text-white border border-emerald-500/60' : e($teamTheme['start_btn']) ?>">
                <?php if ($isDone): ?>
                    <i class="fa-solid fa-rotate-right"></i>
                    <span>Laboratuvarı İncele / Tekrar Et</span>
                <?php elseif ($prog && ($prog['solved_count'] ?? 0) > 0): ?>
                    <i class="fa-solid fa-play"></i>
                    <span>Laboratuvara Devam Et &rarr;</span>
                <?php else: ?>
                    <i class="<?= e($teamTheme['start_icon']) ?>"></i>
                    <span>Laboratuvara Başla &rarr;</span>
                <?php endif; ?>
            </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- Diğer Laboratuvarlar Yakında Açılacak Kartı -->
    <div class="cyber-card p-8 text-center shadow-md flex flex-col items-center justify-center border-dashed <?= $remClass ?>">
        <div class="max-w-md mx-auto">
            <div class="w-12 h-12 mx-auto mb-4 rounded-lg <?= e($teamTheme['soon_icon_box']) ?> flex items-center justify-center text-xl">
                <i class="<?= e($teamTheme['soon_icon']) ?>"></i>
            </div>

            <div class="inline-block px-3 py-1 mb-3 rounded-md bg-slate-800/90 text-slate-300 font-mono text-xs">
                Geliştirme Aşamasında
            </div>

            <h2 class="text-xl font-bold text-white mb-2">
                Yeni Laboratuvarlar Yakında Açılacak
            </h2>

            <p class="text-slate-400 text-xs leading-relaxed mb-5">
                <?= e($teamTheme['soon_desc']) ?>
            </p>

            <div class="inline-flex items-center space-x-2 text-xs font-mono text-slate-400 bg-slate-950/90 px-3.5 py-1.5 rounded-md border border-slate-800">
                <i class="fa-regular fa-clock <?= e($teamTheme['soon_clock_color']) ?>"></i>
                <span>Durum: Hazırlanıyor</span>
            </div>
        </div>
    </div>
    </div>
</div>
<?php if ($isSuperadminUser): ?>
<style>
    .lab-admin-menu > summary::-webkit-details-marker { display: none; }
</style>
<script>
document.addEventListener('click', function (ev) {
    document.querySelectorAll('details.lab-admin-menu[open]').forEach(function (el) {
        if (!el.contains(ev.target)) el.removeAttribute('open');
    });
});
</script>
<?php endif; ?>
