<?php
$title = 'Biz Kimiz? - NÖHÜ Siber Güvenlik Platformu';
ob_start();
?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('.team-filter-btn');
    const cards = document.querySelectorAll('#core-team-grid article, #extended-team-grid article');
    const extendedSection = document.getElementById('extended-team-section');

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filter = btn.dataset.filter;
            let visibleExtended = 0;

            cards.forEach(card => {
                const cat = card.dataset.category;
                const tier = card.dataset.tier;
                let show = false;

                if (filter === 'all') {
                    show = true;
                } else if (filter === 'core') {
                    show = cat === 'core';
                } else if (filter === 'red') {
                    show = cat === 'red';
                } else if (filter === 'blue') {
                    show = cat === 'blue';
                }

                card.classList.toggle('hidden', !show);
                if (show && tier === 'extended') {
                    visibleExtended++;
                }
            });

            if (extendedSection) {
                extendedSection.classList.toggle('hidden', visibleExtended === 0);
            }
        });
    });
});
</script>
<?php
$extra_scripts = (string)ob_get_clean();

$accent_map = [
    'cyan' => [
        'card_cls' => 'team-card',
        'glow' => 'from-cyan-500/20 via-sky-500/10 to-transparent',
        'ring' => 'border-cyan-400/50 bg-cyan-950/70 text-cyan-300 shadow-[0_0_25px_rgba(34,211,238,0.22)]',
        'badge' => 'bg-cyan-950/90 text-cyan-300 border-cyan-500/40',
        'role' => 'text-cyan-300',
        'bullet' => 'text-cyan-400',
        'pill' => 'hover:border-cyan-500/50 hover:text-cyan-300',
    ],
    'indigo' => [
        'card_cls' => 'team-card',
        'glow' => 'from-indigo-500/25 via-purple-500/15 to-transparent',
        'ring' => 'border-indigo-400/60 bg-indigo-950/80 text-indigo-300 shadow-[0_0_28px_rgba(99,102,241,0.3)]',
        'badge' => 'bg-indigo-950/90 text-indigo-300 border-indigo-500/45',
        'role' => 'text-indigo-300',
        'bullet' => 'text-indigo-400',
        'pill' => 'hover:border-indigo-500/50 hover:text-indigo-300',
    ],
    'red' => [
        'card_cls' => 'team-card team-card-red',
        'glow' => 'from-red-500/20 via-rose-500/10 to-transparent',
        'ring' => 'border-red-400/50 bg-red-950/75 text-red-300 shadow-[0_0_25px_rgba(239,68,68,0.22)]',
        'badge' => 'bg-red-950/90 text-red-300 border-red-500/40',
        'role' => 'text-red-300',
        'bullet' => 'text-red-400',
        'pill' => 'hover:border-red-500/50 hover:text-red-300',
    ],
    'sky' => [
        'card_cls' => 'team-card team-card-sky',
        'glow' => 'from-sky-500/20 via-blue-500/10 to-transparent',
        'ring' => 'border-sky-400/50 bg-sky-950/75 text-sky-300 shadow-[0_0_25px_rgba(56,189,248,0.22)]',
        'badge' => 'bg-sky-950/90 text-sky-300 border-sky-500/40',
        'role' => 'text-sky-300',
        'bullet' => 'text-sky-400',
        'pill' => 'hover:border-sky-500/50 hover:text-sky-300',
    ],
    'purple' => [
        'card_cls' => 'team-card team-card-purple',
        'glow' => 'from-purple-500/20 via-fuchsia-500/10 to-transparent',
        'ring' => 'border-purple-400/50 bg-purple-950/75 text-purple-300 shadow-[0_0_25px_rgba(168,85,247,0.22)]',
        'badge' => 'bg-purple-950/90 text-purple-300 border-purple-500/40',
        'role' => 'text-purple-300',
        'bullet' => 'text-purple-400',
        'pill' => 'hover:border-purple-500/50 hover:text-purple-300',
    ],
    'amber' => [
        'card_cls' => 'team-card',
        'glow' => 'from-amber-500/20 via-orange-500/10 to-transparent',
        'ring' => 'border-amber-400/50 bg-amber-950/75 text-amber-300',
        'badge' => 'bg-amber-950/90 text-amber-300 border-amber-500/40',
        'role' => 'text-amber-300',
        'bullet' => 'text-amber-400',
        'pill' => 'hover:border-amber-500/50 hover:text-amber-300',
    ],
    'gold' => [
        'card_cls' => 'team-card team-card-gold',
        'glow' => 'from-yellow-400/20 via-amber-500/10 to-transparent',
        'ring' => 'border-yellow-400/70 bg-amber-950/75 text-yellow-300 shadow-[0_0_24px_rgba(250,204,21,0.25)]',
        'badge' => 'bg-amber-950/90 text-yellow-300 border-yellow-400/60',
        'role' => 'text-yellow-300',
        'bullet' => 'text-yellow-400',
        'pill' => 'hover:border-yellow-400/60 hover:text-yellow-300',
    ],
    'emerald' => [
        'card_cls' => 'team-card',
        'glow' => 'from-emerald-500/20 via-teal-500/10 to-transparent',
        'ring' => 'border-emerald-400/50 bg-emerald-950/75 text-emerald-300',
        'badge' => 'bg-emerald-950/90 text-emerald-300 border-emerald-500/40',
        'role' => 'text-emerald-300',
        'bullet' => 'text-emerald-400',
        'pill' => 'hover:border-emerald-500/50 hover:text-emerald-300',
    ],
];
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">

    <!-- 1. HERO BANNER -->
    <section class="cyber-card p-7 sm:p-10 lg:p-12 relative overflow-hidden border border-cyan-500/25">
        <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-cyan-500/10 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-indigo-500/10 blur-3xl pointer-events-none"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
            <div class="lg:col-span-8 space-y-5">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-cyan-950/85 border border-cyan-500/40 text-cyan-300 text-xs font-mono tracking-wider uppercase">
                    <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                    <span>NÖHÜ BİLGİ TEKNOLOJİLERİ GÜVENLİĞİ // BİZ KİMİZ?</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white tracking-tight leading-tight">
                    Kodun, Güvenliğin ve Merakın
                    <span class="bg-gradient-to-r from-cyan-300 via-sky-400 to-indigo-400 bg-clip-text text-transparent">
                        Buluştuğu Ekip
                    </span>
                </h1>

                <p class="text-slate-300 text-sm sm:text-base leading-relaxed max-w-2xl">
                    <?= e($academic['university']) ?> <span class="text-white font-medium"><?= e($academic['faculty']) ?></span>,
                    <span class="text-cyan-300 font-medium"><?= e($academic['department']) ?></span> öğrencileri olarak;
                    ofansif ve defansif siber güvenlik becerilerini gerçekçi laboratuvarlarda öğreten canlı bir platform geliştiriyoruz.
                </p>

                <div class="flex flex-wrap gap-2.5 pt-2">
                    <a href="#ekibimiz" class="px-4 py-2 rounded-lg bg-cyan-600 hover:bg-cyan-500 text-white text-xs sm:text-sm font-medium inline-flex items-center gap-2 transition-colors shadow-sm">
                        <i class="fa-solid fa-users"></i>
                        <span>Ekibimizi Tanı</span>
                    </a>
                    <a href="#akademik-profil" class="px-4 py-2 rounded-lg bg-slate-800/80 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs sm:text-sm font-medium inline-flex items-center gap-2 transition-colors">
                        <i class="fa-solid fa-graduation-cap text-cyan-400"></i>
                        <span>Ne Okuyoruz?</span>
                    </a>
                    <a href="#calismalarimiz" class="px-4 py-2 rounded-lg bg-slate-800/80 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs sm:text-sm font-medium inline-flex items-center gap-2 transition-colors">
                        <i class="fa-solid fa-laptop-code text-indigo-400"></i>
                        <span>Neler Üzerinde Çalışıyoruz?</span>
                    </a>
                    <a href="#galeri" class="px-4 py-2 rounded-lg bg-slate-800/80 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs sm:text-sm font-medium inline-flex items-center gap-2 transition-colors">
                        <i class="fa-regular fa-images text-emerald-400"></i>
                        <span>Fotoğraf Alanları</span>
                    </a>
                </div>
            </div>

            <!-- Sağ Telemetry Kartı -->
            <div class="lg:col-span-4">
                <div class="p-5 rounded-2xl bg-slate-950/75 border border-white/10 space-y-4 shadow-xl">
                    <div class="flex items-center justify-between border-b border-white/10 pb-3">
                        <div class="flex items-center gap-2.5">
                            <img src="<?= e(url_for('static', ['filename' => 'img/logo.png'])) ?>" alt="NÖHÜ Logo" class="w-9 h-9 object-contain drop-shadow-[0_0_8px_rgba(34,211,238,0.35)]">
                            <div>
                                <div class="text-xs font-bold text-white">NÖHÜ Siber Hub</div>
                                <div class="text-[10px] font-mono text-slate-400">Bilgi Teknolojileri Güvenliği</div>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded bg-emerald-950/90 border border-emerald-600/50 text-emerald-300 text-[10px] font-mono">
                            Aktif Proje
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 font-mono">
                        <div class="p-3 rounded-xl bg-slate-900/80 border border-white/5">
                            <div class="text-[10px] text-slate-400">Laboratuvar</div>
                            <div class="text-lg font-bold text-white mt-0.5"><?= (int)$total_labs ?> Modül</div>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-900/80 border border-white/5">
                            <div class="text-[10px] text-slate-400">Kayıtlı Öğrenci</div>
                            <div class="text-lg font-bold text-cyan-300 mt-0.5"><?= (int)$total_users ?></div>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-900/80 border border-white/5">
                            <div class="text-[10px] text-slate-400">Fakülte / Bölüm</div>
                            <div class="text-[11px] font-bold text-indigo-300 mt-1 leading-tight">Bilgi Teknolojileri Güvenliği</div>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-900/80 border border-white/5">
                            <div class="text-[10px] text-slate-400">Odak Alanı</div>
                            <div class="text-xs font-bold text-red-300 mt-1">Red / Blue / Purple</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. EKİBİMİZ & GELİŞTİRİCİLER -->
    <section id="ekibimiz" class="scroll-mt-24 space-y-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <div class="text-xs font-mono uppercase tracking-widest text-cyan-400 mb-1">
                    <i class="fa-solid fa-id-badge mr-1.5"></i>EKİBİMİZ &amp; ROLLERİMİZ
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">
                    Projeyi Hayata Geçiren İsimler
                </h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-1 max-w-2xl">
                    Platformu geliştiren kurucu ekibimiz ve takım modüllerimizde görev alan arkadaşlarımız.
                </p>
            </div>

            <!-- İnteraktif Filtre Çipleri -->
            <div class="flex flex-wrap gap-2 text-xs font-mono">
                <button type="button" data-filter="all" class="team-filter-btn active px-3 py-1.5 rounded-lg bg-slate-900/80 border border-white/10 text-slate-300 hover:text-white">
                    Tümü (<?= count($team_members) ?>)
                </button>
                <button type="button" data-filter="core" class="team-filter-btn px-3 py-1.5 rounded-lg bg-slate-900/80 border border-white/10 text-slate-300 hover:text-white">
                    Full-Stack &amp; Mimari
                </button>
                <button type="button" data-filter="red" class="team-filter-btn px-3 py-1.5 rounded-lg bg-slate-900/80 border border-white/10 text-slate-300 hover:text-white">
                    Red Team
                </button>
                <button type="button" data-filter="blue" class="team-filter-btn px-3 py-1.5 rounded-lg bg-slate-900/80 border border-white/10 text-slate-300 hover:text-white">
                    Blue Team
                </button>
            </div>
        </div>

        <!-- Ekip Kartları (2x2 Grid) -->
        <div id="core-team-grid" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($core_members as $member): ?>
            <?php $st = $accent_map[$member['accent']] ?? $accent_map['cyan']; ?>
            <article class="<?= e($st['card_cls']) ?> overflow-hidden flex flex-col justify-between group"
                     data-category="<?= e($member['team_category']) ?>"
                     data-tier="<?= e($member['tier']) ?>">
                <div>
                    <!-- Fotoğraf / Avatar Üst Alanı -->
                    <div class="relative h-52 w-full overflow-hidden border-b border-white/10 bg-slate-950/90">
                        <?php if (!empty($member['photo_url'])): ?>
                            <img src="<?= e(url_for('static', ['filename' => $member['photo_url']])) ?>"
                                 alt="<?= e($member['name']) ?>"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#090e1a] via-transparent to-black/30"></div>
                        <?php else: ?>
                            <div class="absolute inset-0 cyber-grid-pattern opacity-70"></div>
                            <div class="absolute inset-0 bg-gradient-to-br <?= e($st['glow']) ?>"></div>
                            <div class="relative z-10 h-full flex flex-col items-center justify-center p-4">
                                <div class="w-20 h-20 rounded-2xl border-2 <?= e($st['ring']) ?> flex items-center justify-center text-2xl font-bold font-mono group-hover:scale-105 transition-transform duration-300">
                                    <span><?= e($member['initials']) ?></span>
                                </div>
                                <span class="mt-3 text-[11px] font-mono text-slate-400 bg-slate-950/75 border border-white/10 px-2.5 py-0.5 rounded-full flex items-center gap-1.5">
                                    <i class="fa-regular fa-image text-[10px]"></i>
                                    Fotoğraf Alanı Hazır
                                </span>
                            </div>
                        <?php endif; ?>

                        <!-- Sol Üst Rozet -->
                        <div class="absolute top-3 left-3 z-20">
                            <span class="px-2.5 py-1 rounded-md text-[11px] font-mono font-semibold border backdrop-blur-md <?= e($st['badge']) ?>">
                                <i class="<?= e($member['avatar_icon']) ?> mr-1"></i><?= e($member['badge']) ?>
                            </span>
                        </div>
                    </div>

                    <!-- Kart İçeriği -->
                    <div class="p-6 space-y-4">
                        <div>
                            <h3 class="text-xl font-bold text-white tracking-tight"><?= e($member['name']) ?></h3>
                            <p class="text-xs font-medium <?= e($st['role']) ?> mt-0.5"><?= e($member['role']) ?></p>
                        </div>

                        <div class="flex items-start gap-2 text-[11px] text-slate-300 bg-slate-950/65 border border-white/10 rounded-lg px-3 py-2">
                            <i class="fa-solid fa-graduation-cap <?= e($st['bullet']) ?> mt-0.5 shrink-0"></i>
                            <span class="leading-snug"><?= e($member['study']) ?></span>
                        </div>

                        <p class="text-xs text-slate-300 leading-relaxed">
                            <?= e($member['bio']) ?>
                        </p>

                        <!-- Neler Üzerinde Çalışıyor? -->
                        <div class="pt-2 border-t border-white/10">
                            <div class="text-[11px] font-mono uppercase tracking-wider text-slate-400 mb-2">
                                Neler Üzerinde Çalışıyor?
                            </div>
                            <ul class="space-y-1.5 text-xs text-slate-300">
                                <?php foreach ($member['working_on'] as $item): ?>
                                <li class="flex items-start gap-2">
                                    <i class="fa-solid fa-angle-right <?= e($st['bullet']) ?> mt-1 text-[10px] shrink-0"></i>
                                    <span class="leading-relaxed"><?= e($item) ?></span>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Alt Etiketler -->
                <div class="px-6 pb-5 pt-2 flex flex-wrap gap-1.5">
                    <?php foreach ($member['skills'] as $skill): ?>
                    <span class="px-2 py-0.5 rounded bg-slate-900/90 border border-white/10 text-[10px] font-mono text-slate-300 transition-colors <?= e($st['pill']) ?>">
                        <?= e($skill) ?>
                    </span>
                    <?php endforeach; ?>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($extended_members)): ?>
        <div id="extended-team-section" class="pt-4 space-y-4">
            <div id="extended-team-grid" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php foreach ($extended_members as $member): ?>
                <?php $st = $accent_map[$member['accent']] ?? $accent_map['sky']; ?>
                <article class="<?= e($st['card_cls']) ?> p-6 flex flex-col sm:flex-row gap-5 items-start group"
                         data-category="<?= e($member['team_category']) ?>"
                         data-tier="<?= e($member['tier']) ?>">
                    <div class="flex-1 space-y-2.5">
                        <h4 class="text-lg font-bold text-white"><?= e($member['name']) ?></h4>
                        <p class="text-xs font-medium <?= e($st['role']) ?>"><?= e($member['role']) ?></p>
                        <p class="text-xs text-slate-300 leading-relaxed"><?= e($member['bio']) ?></p>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </section>

    <!-- 3. NE OKUYORUZ? (AKADEMİK PROFİL) -->
    <section id="akademik-profil" class="cyber-card p-7 sm:p-10 scroll-mt-24 border border-white/10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-5 space-y-5">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-blue-950/85 border border-blue-500/40 text-blue-300 text-xs font-mono">
                    <i class="fa-solid fa-university"></i>
                    <span>NE OKUYORUZ?</span>
                </div>

                <h2 class="text-2xl sm:text-3xl font-bold text-white tracking-tight leading-snug">
                    <?= e($academic['university']) ?>
                </h2>

                <div class="p-4 rounded-xl bg-slate-950/70 border border-white/10 space-y-2">
                    <div class="flex items-center gap-3">
                        <img src="<?= e(url_for('static', ['filename' => 'img/logo.png'])) ?>" alt="NÖHÜ" class="w-11 h-11 object-contain shrink-0">
                        <div>
                            <div class="text-xs text-slate-400 font-mono">Fakülte</div>
                            <div class="text-sm font-semibold text-white"><?= e($academic['faculty']) ?></div>
                        </div>
                    </div>
                    <div class="pt-2 border-t border-white/10 flex items-center justify-between text-xs gap-2">
                        <span class="text-slate-400 font-mono">Bölümümüz:</span>
                        <span class="font-semibold text-cyan-300 text-right"><?= e($academic['department']) ?></span>
                    </div>
                </div>

                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                    <?= e($academic['tagline']) ?> Derslerde öğrendiğimiz ağ, sistem, yazılım ve bilgi teknolojileri güvenliği kavramlarını yalnızca slaytlarda bırakmayıp, öğrenci arkadaşlarımızın birebir deneyebileceği canlı laboratuvarlara dönüştürüyoruz.
                </p>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php foreach ($academic['pillars'] as $pillar): ?>
                <?php $st = $accent_map[$pillar['accent']] ?? $accent_map['cyan']; ?>
                <div class="p-5 rounded-2xl bg-slate-950/60 border border-white/10 about-feature-card">
                    <div class="w-11 h-11 rounded-xl border <?= e($st['ring']) ?> flex items-center justify-center text-lg mb-3.5">
                        <i class="<?= e($pillar['icon']) ?>"></i>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-white mb-1.5"><?= e($pillar['title']) ?></h3>
                    <p class="text-xs text-slate-400 leading-relaxed"><?= e($pillar['desc']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 4. NELER ÜZERİNDE ÇALIŞIYORUZ? -->
    <section id="calismalarimiz" class="scroll-mt-24 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
            <div>
                <div class="text-xs font-mono uppercase tracking-widest text-indigo-400 mb-1">
                    <i class="fa-solid fa-diagram-project mr-1.5"></i>AKTİF GELİŞTİRME &amp; YOL HARİTASI
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">
                    Neler Üzerinde Çalışıyoruz?
                </h2>
            </div>
            <a href="<?= e(url_for('leaderboard')) ?>" class="text-xs font-mono text-cyan-300 hover:text-cyan-200 inline-flex items-center gap-1.5">
                <i class="fa-solid fa-trophy text-amber-400"></i>
                <span>Canlı Skor &amp; Sıralama Tablosunu Gör</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <?php foreach ($current_work as $work): ?>
            <?php
            $st = $accent_map[$work['accent']] ?? $accent_map['cyan'];
            $status_st = $accent_map[$work['status_color']] ?? $accent_map['emerald'];
            ?>
            <div class="cyber-card p-6 flex flex-col justify-between gap-4 border border-white/10">
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl border <?= e($st['ring']) ?> flex items-center justify-center text-base shrink-0">
                                <i class="<?= e($work['icon']) ?>"></i>
                            </div>
                            <h3 class="text-base font-bold text-white"><?= e($work['title']) ?></h3>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono border shrink-0 <?= e($status_st['badge']) ?>">
                            <?= e($work['status']) ?>
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        <?= e($work['desc']) ?>
                    </p>
                </div>
                <div class="pt-2 border-t border-white/10">
                    <a href="<?= e(url_for($work['endpoint'])) ?>" class="text-xs font-semibold <?= e($st['role']) ?> hover:underline inline-flex items-center gap-1.5">
                        <span><?= e($work['link_text']) ?></span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 5. EKİP & ÇALIŞMA ORTAMI FOTOĞRAF GALERİSİ -->
    <section id="galeri" class="scroll-mt-24 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
            <div>
                <div class="text-xs font-mono uppercase tracking-widest text-emerald-400 mb-1">
                    <i class="fa-solid fa-camera-retro mr-1.5"></i>FOTOĞRAF VİTRİNİ
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">
                    Ekip &amp; Çalışma Ortamı Kareleri
                </h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">
                    Kampüs, laboratuvar ve geliştirme sürecimizden fotoğraflar eklendikçe bu alanda otomatik olarak sergilenecektir.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach ($gallery_slots as $slot): ?>
            <?php $st = $accent_map[$slot['accent']] ?? $accent_map['cyan']; ?>
            <div class="cyber-card overflow-hidden flex flex-col border border-white/10 group">
                <div class="aspect-video w-full relative overflow-hidden bg-slate-950/90 border-b border-white/10">
                    <?php if (!empty($slot['photo_url'])): ?>
                        <img src="<?= e(url_for('static', ['filename' => $slot['photo_url']])) ?>"
                             alt="<?= e($slot['title']) ?>"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <?php else: ?>
                        <div class="absolute inset-0 cyber-grid-pattern opacity-70"></div>
                        <div class="absolute inset-0 bg-gradient-to-br <?= e($st['glow']) ?>"></div>
                        <div class="relative z-10 h-full w-full p-4 flex items-center justify-center">
                            <div class="w-full h-full rounded-xl border border-dashed border-white/20 flex flex-col items-center justify-center text-center px-4">
                                <div class="w-12 h-12 rounded-xl border <?= e($st['ring']) ?> flex items-center justify-center text-lg mb-2.5">
                                    <i class="<?= e($slot['icon']) ?>"></i>
                                </div>
                                <span class="text-xs font-mono text-slate-300">Fotoğraf Alanı</span>
                                <span class="text-[10px] font-mono text-slate-500 mt-0.5">Yakında eklenecek</span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="p-5 space-y-1.5">
                    <h3 class="text-sm font-bold text-white"><?= e($slot['title']) ?></h3>
                    <p class="text-xs text-slate-400 leading-relaxed"><?= e($slot['caption']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($current_user) && UserModel::isTeamLeader($current_user)): ?>
        <div class="p-4 rounded-xl bg-slate-950/80 border border-cyan-500/30 text-xs font-mono text-slate-300 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="space-y-1">
                <div class="text-cyan-300 font-bold flex items-center gap-2">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                    <span>Yönetici İpucu: Fotoğraf &amp; İsim Güncelleme</span>
                </div>
                <p class="text-slate-400 leading-relaxed">
                    Fotoğrafları <code class="text-cyan-200 bg-slate-900 px-1.5 py-0.5 rounded">static/img/team/</code> klasörüne
                    (<code class="text-slate-200">sefa.jpg</code>, <code class="text-slate-200">aziz.jpg</code>, <code class="text-slate-200">halil_ibrahim.jpg</code>, <code class="text-slate-200">murat.jpg</code>, <code class="text-slate-200">gallery_1.jpg..3.jpg</code>)
                    koyduğunuzda sayfa otomatik algılar. İsim ve metinler için <code class="text-cyan-200 bg-slate-900 px-1.5 py-0.5 rounded">app/TeamConfig.php</code> dosyasını düzenleyebilirsiniz.
                </p>
            </div>
        </div>
        <?php endif; ?>
    </section>

</div>
