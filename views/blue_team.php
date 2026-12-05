<?php
$title = 'Blue Team Modülü - NÖHÜ Siber Güvenlik Platformu';
$teamTheme = [
    'card_class' => 'cyber-card-blue',
    'border_l' => 'border-l-sky-500',
    'sub_text' => 'text-sky-400/90',
    'sub_icon' => 'fa-solid fa-shield-halved',
    'sub_fallback' => 'Blue Team SOC',
    'task_icon_color' => 'text-sky-400',
    'fb_box' => 'bg-sky-950/60 border border-sky-800/70 text-sky-300',
    'fb_icon' => 'text-sky-400',
    'guide_btn_class' => 'w-full py-2 px-3 rounded-lg font-semibold text-[11px] flex items-center justify-center gap-2 transition-all bg-slate-900/90 hover:bg-slate-800 border border-sky-800/60 hover:border-sky-500/70 text-sky-200 cursor-pointer',
    'guide_icon_class' => 'fa-solid fa-file-pdf text-sky-400',
    'start_btn' => 'bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-500 hover:to-blue-500 text-white shadow-sky-950/50',
    'start_icon' => 'fa-solid fa-shield-halved',
    'soon_icon_box' => 'bg-blue-950/80 border border-blue-800/80 text-sky-400',
    'soon_icon' => 'fa-solid fa-shield-halved',
    'soon_desc' => 'Diğer dijital adli bilişim (DFIR), PCAP ağ trafiği analizi ve güvenlik duvarı savunma laboratuvarları şu anda modül liderleri tarafından hazırlanmaktadır.',
    'soon_clock_color' => 'text-sky-400',
];
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Blue Team Header -->
    <div class="cyber-card p-8 mb-8 shadow-sm">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-md bg-blue-950/80 border border-blue-800/80 text-blue-300 text-xs font-mono mb-3">
                    <i class="fa-solid fa-shield-halved mr-1"></i>
                    <span>DEFANSİF GÜVENLİK &amp; KRİMİNALİSTİKA</span>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-white tracking-tight">Blue Team Laboratuvarları</h1>
                <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
                    SOC olay müdahalesi, sunucu erişim ve güvenlik log analizi, tehdit avcılığı ve savunma operasyonları görevleri.
                </p>
            </div>
            <div class="p-4 rounded-lg bg-slate-950/60 backdrop-blur-sm border border-slate-800 text-xs font-mono text-slate-300 shrink-0">
                <div class="text-blue-400 font-semibold mb-1"><i class="fa-solid fa-user-shield mr-1"></i>Modül Sorumluları:</div>
                <div>Halil İbrahim Çevik (SOC &amp; Log Analizi)</div>
                <div>Murat Saraç (Adli Bilişim &amp; Ağ Savunması)</div>
            </div>
        </div>
    </div>

    <?php require __DIR__ . '/_unregistered_banner.php'; ?>

    <div class="flex flex-wrap items-center justify-between gap-3 mb-5 pb-3 border-b border-white/10 font-mono text-xs">
        <div class="flex items-center space-x-2 text-white font-bold uppercase tracking-wider">
            <i class="fa-solid fa-shield-halved text-sky-400"></i>
            <span>AKTİF BLUE TEAM LABORATUVARLARI (<?= count($labs) ?>)</span>
        </div>
        <span class="text-slate-400 bg-slate-950/70 px-3 py-1 rounded-md border border-slate-800">
            <i class="fa-solid fa-magnifying-glass-chart text-sky-400 mr-1.5"></i>SOC &amp; Olay Müdahalesi
        </span>
    </div>

    <?php require __DIR__ . '/partials/team_labs_grid.php'; ?>

</div>
