<?php
$title = 'Red Team Modülü - NÖHÜ Siber Güvenlik Platformu';
$teamTheme = [
    'card_class' => 'cyber-card-red',
    'border_l' => 'border-l-red-600',
    'sub_text' => 'text-red-400/90',
    'sub_icon' => 'fa-solid fa-crosshairs',
    'sub_fallback' => 'Red Team CTF',
    'task_icon_color' => 'text-red-400',
    'fb_box' => 'bg-rose-950/60 border border-rose-800/70 text-rose-300',
    'fb_icon' => 'text-red-500',
    'guide_btn_class' => 'w-full py-2 px-3 rounded-lg font-semibold text-[11px] flex items-center justify-center gap-2 transition-all bg-slate-900/90 hover:bg-slate-800 border border-red-800/60 hover:border-red-500/70 text-red-200 cursor-pointer',
    'guide_icon_class' => 'fa-solid fa-book-open text-red-400 shrink-0',
    'start_btn' => 'bg-gradient-to-r from-red-700 to-rose-700 hover:from-red-600 hover:to-rose-600 text-white shadow-red-950/50',
    'start_icon' => 'fa-solid fa-terminal',
    'soon_icon_box' => 'bg-red-950/80 border border-red-800/80 text-red-400',
    'soon_icon' => 'fa-solid fa-lock',
    'soon_desc' => 'Diğer ofansif güvenlik simülasyonları ve yeni Red Team laboratuvarları şu anda modül liderleri tarafından hazırlanmaktadır. Tamamlandığında bu alana eklenecektir.',
    'soon_clock_color' => 'text-red-400',
];
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Red Team Header -->
    <div class="cyber-card p-8 mb-8 shadow-sm">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-md bg-red-950/80 border border-red-800/80 text-red-300 text-xs font-mono mb-3">
                    <i class="fa-solid fa-crosshairs mr-1"></i>
                    <span>OFANSİF GÜVENLİK &amp; SALDIRI SİMÜLASYONU</span>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-white tracking-tight">Red Team Laboratuvarları</h1>
                <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
                    Web sızma testi, kaynak kod analizi, OWASP Top 10 zafiyetleri ve Sosyal Mühendislik simülasyonları ile bayrak avı (CTF) görevleri.
                </p>
            </div>
            <div class="p-4 rounded-lg bg-slate-950/60 backdrop-blur-sm border border-slate-800 text-xs font-mono text-slate-300 shrink-0">
                <div class="text-red-400 font-semibold mb-1"><i class="fa-solid fa-user-secret mr-1"></i>Modül Sorumluları:</div>
                <div>Aziz Mahmudlu (Ekip Koordinatörü • OWASP &amp; Flag Hunting)</div>
                <div>Sefa Gümüş (Platform &amp; Ekip Koordinatörü)</div>
            </div>
        </div>
    </div>

    <?php require __DIR__ . '/_unregistered_banner.php'; ?>

    <div class="flex flex-wrap items-center justify-between gap-3 mb-5 pb-3 border-b border-white/10 font-mono text-xs">
        <div class="flex items-center space-x-2 text-white font-bold uppercase tracking-wider">
            <i class="fa-solid fa-terminal text-red-400"></i>
            <span>AKTİF RED TEAM LABORATUVARLARI (<?= count($labs) ?>)</span>
        </div>
        <span class="text-slate-400 bg-slate-950/70 px-3 py-1 rounded-md border border-slate-800">
            <i class="fa-solid fa-flag text-red-400 mr-1.5"></i>Bayrak Avı &amp; Sızma Testi
        </span>
    </div>

    <?php require __DIR__ . '/partials/team_labs_grid.php'; ?>

</div>
