<?php
$title = 'Ana Sayfa - NÖHÜ Siber Güvenlik Laboratuvarı';
ob_start();
?>
<!-- 3D Globe Library & Cyber Attack Map -->
<script src="<?= e(url_for('static', ['filename' => 'js/globe.gl.min.js'])) ?>"></script>
<script src="<?= e(url_for('static', ['filename' => 'js/cyber_globe.js'])) ?>"></script>
<?php
$extra_scripts = (string)ob_get_clean();
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Hero Section -->
    <div class="cyber-card p-6 md:p-8 lg:p-10 shadow-xl mb-10 relative overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

            <!-- Sol Sütun: Başlık, Açıklama ve Modül Butonları -->
            <div class="lg:col-span-7 z-10">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-md bg-blue-950/80 border border-blue-800 text-blue-300 text-xs font-mono mb-4">
                    <i class="fa-solid fa-graduation-cap mr-1"></i>
                    <span>NÖHÜ BİLGİ TEKNOLOJİLERİ GÜVENLİĞİ BÖLÜMÜ PROJESİ</span>
                </div>

                <h1 class="text-3xl md:text-5xl font-bold tracking-tight text-white leading-tight">
                    Siber Güvenlik Eğitim &amp; Laboratuvar Portalı
                </h1>

                <p class="mt-4 text-base text-slate-300 leading-relaxed max-w-2xl">
                    Bu platform, ofansif (Red Team) ve defansif (Blue Team) siber güvenlik konularında öğrencilerin pratik beceriler kazanması, zafiyet analizleri yapması ve güvenlik kurallarını uygulamalı olarak öğrenmesi amacıyla geliştirilmiştir.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="<?= e(url_for('red_team')) ?>" class="px-5 py-2.5 rounded-lg bg-red-700 hover:bg-red-600 text-white font-medium text-sm flex items-center space-x-2 shadow-sm transition-colors">
                        <i class="fa-solid fa-crosshairs"></i>
                        <span>Red Team Modülü</span>
                    </a>
                    <a href="<?= e(url_for('blue_team')) ?>" class="px-5 py-2.5 rounded-lg bg-sky-700 hover:bg-sky-600 text-white font-medium text-sm flex items-center space-x-2 shadow-sm transition-colors">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Blue Team Modülü</span>
                    </a>
                    <a href="<?= e(url_for('purple_team')) ?>" class="px-5 py-2.5 rounded-lg bg-purple-700 hover:bg-purple-600 text-white font-medium text-sm flex items-center space-x-2 shadow-sm transition-colors">
                        <i class="fa-solid fa-bolt"></i>
                        <span>Purple Team Modülü</span>
                    </a>
                    <a href="<?= e(url_for('leaderboard')) ?>" class="px-5 py-2.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 font-medium text-sm flex items-center space-x-2 transition-colors">
                        <i class="fa-solid fa-list-ol text-slate-400"></i>
                        <span>Sıralama Tablosu</span>
                    </a>
                    <a href="<?= e(url_for('biz_kimiz')) ?>" class="px-5 py-2.5 rounded-lg bg-cyan-900/50 hover:bg-cyan-800/60 text-cyan-200 border border-cyan-500/50 font-medium text-sm flex items-center space-x-2 transition-colors">
                        <i class="fa-solid fa-users text-cyan-400"></i>
                        <span>Biz Kimiz?</span>
                    </a>
                    <a href="#hakkimizda" class="px-5 py-2.5 rounded-lg bg-slate-800/80 hover:bg-slate-700/80 text-slate-200 border border-slate-700 font-medium text-sm flex items-center space-x-2 transition-colors">
                        <i class="fa-solid fa-circle-info text-slate-400"></i>
                        <span>Hakkımızda</span>
                    </a>
                </div>
            </div>

            <!-- Sağ Sütun: Sadece 3D Siber Küre -->
            <div class="lg:col-span-5 relative w-full flex items-center justify-center">
                <div id="cyber-globe-viz" class="w-full h-[360px] sm:h-[420px] lg:h-[460px] cursor-grab active:cursor-grabbing select-none flex items-center justify-center"></div>
            </div>

        </div>
    </div>

    <!-- Platform Metrics Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-10">
        <div class="cyber-card p-5 text-center">
            <div class="text-2xl font-bold font-mono text-white mb-1"><?= (int)$total_users ?></div>
            <div class="text-xs text-slate-400 font-medium">Kayıtlı Öğrenci</div>
        </div>
        <div class="cyber-card p-5 text-center">
            <div class="text-2xl font-bold font-mono text-white mb-1"><?= (int)$total_labs ?></div>
            <div class="text-xs text-slate-400 font-medium">Toplam Laboratuvar</div>
        </div>
        <div class="cyber-card p-5 text-center border-l-4 border-red-700">
            <div class="text-2xl font-bold font-mono text-red-400 mb-1"><?= (int)$red_labs ?></div>
            <div class="text-xs text-slate-400 font-medium">Red Team Labı</div>
        </div>
        <div class="cyber-card p-5 text-center border-l-4 border-blue-700">
            <div class="text-2xl font-bold font-mono text-blue-400 mb-1"><?= (int)$blue_labs ?></div>
            <div class="text-xs text-slate-400 font-medium">Blue Team Labı</div>
        </div>
        <div class="cyber-card p-5 text-center border-l-4 border-purple-700 col-span-2 sm:col-span-1">
            <div class="text-2xl font-bold font-mono text-purple-400 mb-1"><?= (int)$purple_labs ?></div>
            <div class="text-xs text-slate-400 font-medium">Purple Team Labı</div>
        </div>
    </div>

    <!-- Team Comparison (Red, Blue, Purple) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
        <!-- Red Team Card -->
        <div class="cyber-card cyber-card-red p-7">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-red-950 border border-red-800/80 flex items-center justify-center text-red-400 text-lg">
                    <i class="fa-solid fa-crosshairs"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Red Team (Saldırı Güvenliği)</h2>
                    <p class="text-xs text-slate-400">Zafiyet Tespiti &amp; Bayrak Avı (CTF)</p>
                </div>
            </div>

            <p class="text-slate-300 text-xs leading-relaxed mb-5">
                Web uygulamalarındaki yaygın zafiyetleri tespit etme, sömürme ve güvenlik testleri gerçekleştirme becerileri kazandırır.
            </p>

            <ul class="space-y-2.5 text-xs text-slate-300 mb-6">
                <li class="flex items-center space-x-2">
                    <i class="fa-solid fa-check text-red-400 text-xs"></i>
                    <span>OWASP Top 10 Web Zafiyetleri (SQL Injection, XSS)</span>
                </li>
                <li class="flex items-center space-x-2">
                    <i class="fa-solid fa-check text-red-400 text-xs"></i>
                    <span>Sosyal Mühendislik &amp; Oltalama (Phishing) Simülasyonu</span>
                </li>
                <li class="flex items-center space-x-2">
                    <i class="fa-solid fa-check text-red-400 text-xs"></i>
                    <span>Bayrak Avı (Flag Hunting) Puanlama Sistemi</span>
                </li>
            </ul>

            <a href="<?= e(url_for('red_team')) ?>" class="inline-flex items-center text-xs font-semibold text-red-400 hover:text-red-300">
                Red Team Bölümüne Git <i class="fa-solid fa-arrow-right ml-1.5 text-[10px]"></i>
            </a>
        </div>

        <!-- Blue Team Card -->
        <div class="cyber-card cyber-card-blue p-7">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-blue-950 border border-blue-800/80 flex items-center justify-center text-blue-400 text-lg">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Blue Team (Savunma Güvenliği)</h2>
                    <p class="text-xs text-slate-400">Log Analizi &amp; Dijital Adli Bilişim</p>
                </div>
            </div>

            <p class="text-slate-300 text-xs leading-relaxed mb-5">
                Sistemleri izleme, şüpheli hareketleri ve saldırı izlerini tespit etme, adli bilişim incelemeleri yapma yetenekleri kazandırır.
            </p>

            <ul class="space-y-2.5 text-xs text-slate-300 mb-6">
                <li class="flex items-center space-x-2">
                    <i class="fa-solid fa-check text-blue-400 text-xs"></i>
                    <span>Sunucu Erişim Log Analizi &amp; Anomali Tespiti</span>
                </li>
                <li class="flex items-center space-x-2">
                    <i class="fa-solid fa-check text-blue-400 text-xs"></i>
                    <span>Digital Forensics: Silinmiş Dosya &amp; Hex Analizi</span>
                </li>
                <li class="flex items-center space-x-2">
                    <i class="fa-solid fa-check text-blue-400 text-xs"></i>
                    <span>Güvenlik Duvarı (Firewall) &amp; Kural Yapılandırması</span>
                </li>
            </ul>

            <a href="<?= e(url_for('blue_team')) ?>" class="inline-flex items-center text-xs font-semibold text-blue-400 hover:text-blue-300">
                Blue Team Bölümüne Git <i class="fa-solid fa-arrow-right ml-1.5 text-[10px]"></i>
            </a>
        </div>

        <!-- Purple Team Card -->
        <div class="cyber-card cyber-card-purple p-7">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-purple-950 border border-purple-800/80 flex items-center justify-center text-purple-400 text-lg">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Purple Team (Hibrit Güvenlik)</h2>
                    <p class="text-xs text-slate-400">Zararlı Yazılım &amp; Tehdit Emülasyonu</p>
                </div>
            </div>

            <p class="text-slate-300 text-xs leading-relaxed mb-5">
                Saldırı ve savunma ekiplerinin güçlerini birleştirerek gerçek dünya tehdit aktörlerini emüle ettiği ve güvenlik mekanizmalarını test ettiği modül.
            </p>

            <ul class="space-y-2.5 text-xs text-slate-300 mb-6">
                <li class="flex items-center space-x-2">
                    <i class="fa-solid fa-check text-purple-400 text-xs"></i>
                    <span>Zararlı Yazılım (Malware) Statik &amp; Tersine Mühendislik</span>
                </li>
                <li class="flex items-center space-x-2">
                    <i class="fa-solid fa-check text-purple-400 text-xs"></i>
                    <span>Atomic Red Team Tehdit Emülasyonu &amp; Testi</span>
                </li>
                <li class="flex items-center space-x-2">
                    <i class="fa-solid fa-check text-purple-400 text-xs"></i>
                    <span>MITRE ATT&amp;CK Taktik Eşleştirme &amp; SIEM Doğrulama</span>
                </li>
            </ul>

            <a href="<?= e(url_for('purple_team')) ?>" class="inline-flex items-center text-xs font-semibold text-purple-400 hover:text-purple-300">
                Purple Team Bölümüne Git <i class="fa-solid fa-arrow-right ml-1.5 text-[10px]"></i>
            </a>
        </div>
    </div>

    <!-- HAKKIMIZDA BÖLÜMÜ -->
    <section id="hakkimizda" class="cyber-card p-8 md:p-12 mb-10 scroll-mt-24 border-slate-800/80">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

            <div class="lg:col-span-6 space-y-6">
                <div>
                    <span class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-cyan-950/80 border border-cyan-500/40 text-cyan-300 text-xs font-semibold tracking-widest uppercase mb-4">
                        <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse mr-1"></span>
                        HAKKIMIZDA
                    </span>
                    <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-white tracking-tight leading-tight">
                        Öğrenmeyi pratiğe dönüştüren siber güvenlik platformu
                    </h2>
                </div>

                <p class="text-slate-300 text-sm md:text-base leading-relaxed">
                    NÖHÜ Bilgi Teknolojileri Güvenliği Siber Güvenlik Portalı, öğrencilerin ofansif (Red Team) ve defansif (Blue Team) alanlarda uygulamalı deneyim kazanması için tasarlanmıştır. Gerçek zafiyet simülasyonları, adli bilişim incelemeleri ve bayrak avı görevleriyle teoriyi pratiğe döküyoruz.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="p-4 rounded-xl bg-slate-950/60 border border-white/10 mv-item-mission">
                        <h4 class="text-white font-bold text-sm md:text-base mb-1.5 flex items-center">
                            <i class="fa-solid fa-bullseye text-cyan-400 mr-2 text-xs"></i>
                            Misyonumuz
                        </h4>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Öğrencilere siber saldırı ve savunma senaryolarını izole ortamda uygulayarak öğrenebilecekleri dinamik bir altyapı sunmak.
                        </p>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-950/60 border border-white/10 mv-item-vision">
                        <h4 class="text-white font-bold text-sm md:text-base mb-1.5 flex items-center">
                            <i class="fa-solid fa-compass text-indigo-400 mr-2 text-xs"></i>
                            Vizyonumuz
                        </h4>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Bölgenin ve üniversitemizin en donanımlı, etik ve yetkin siber güvenlik uzmanlarını yetiştiren öncü platform olmak.
                        </p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-6 rounded-2xl bg-slate-950/50 border border-white/10 about-feature-card group">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-red-500/20 to-orange-500/20 border border-red-500/30 text-red-400 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-crosshairs"></i>
                    </div>
                    <h3 class="text-base font-bold text-white mb-1.5">Red Team (Saldırı)</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        OWASP Top 10 web zafiyetleri (SQLi, XSS) ve Sosyal Mühendislik / Phishing simülasyonları.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-slate-950/50 border border-white/10 about-feature-card group">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-sky-500/20 to-blue-500/20 border border-sky-500/30 text-sky-400 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="text-base font-bold text-white mb-1.5">Blue Team (Savunma)</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Sunucu log analizi, Digital Forensics (Hex dosya kurtarma) ve aktif Firewall yapılandırması.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-slate-950/50 border border-white/10 about-feature-card group">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-500/20 to-yellow-500/20 border border-amber-500/30 text-amber-400 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-trophy"></i>
                    </div>
                    <h3 class="text-base font-bold text-white mb-1.5">Bayrak Avı &amp; Sıralama</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Zaman kısıtlı sayaç eşliğinde bayrak (Flag) yakalama ve canlı öğrenci başarı liderlik tablosu.
                    </p>
                </div>

                <a href="<?= e(url_for('purple_team')) ?>" class="p-6 rounded-2xl bg-slate-950/50 border border-purple-500/30 hover:border-purple-500/70 about-feature-card group block transition-all">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500/20 to-indigo-500/20 border border-purple-500/30 text-purple-400 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <div class="flex items-center justify-between mb-1.5">
                        <h3 class="text-base font-bold text-white">Purple Team &amp; Malware</h3>
                        <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-purple-950 text-purple-300 border border-purple-800">Yakında Gelecek</span>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed mb-3">
                        Zararlı yazılım analizi, tersine mühendislik, Atomic Red Team emülasyonları ve savunma optimizasyonu.
                    </p>
                    <span class="text-xs font-semibold text-purple-400 group-hover:text-purple-300 flex items-center">
                        Purple Team Modülüne Git <i class="fa-solid fa-arrow-right ml-1.5 text-[10px]"></i>
                    </span>
                </a>
            </div>

        </div>
    </section>

    <!-- BİZ KİMİZ? EKİP VİTRİNİ -->
    <section id="biz-kimiz" class="cyber-card p-7 md:p-10 mb-10 scroll-mt-24 border border-cyan-500/20 relative overflow-hidden">
        <div class="absolute -top-20 right-0 w-64 h-64 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-7 relative z-10">
            <div>
                <span class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-cyan-950/85 border border-cyan-500/40 text-cyan-300 text-xs font-mono tracking-wider uppercase mb-3">
                    <i class="fa-solid fa-users text-cyan-400"></i>
                    <span>BİZ KİMİZ?</span>
                </span>
                <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight">
                    NÖHÜ Bilgi Teknolojileri Güvenliği Ekibimiz
                </h2>
                <p class="text-xs sm:text-sm text-slate-300 mt-1.5 max-w-2xl leading-relaxed">
                    <?= e($team_ctx['academic']['university']) ?> &bull; <?= e($team_ctx['academic']['faculty']) ?> &bull; <span class="text-cyan-300 font-medium"><?= e($team_ctx['academic']['department']) ?></span> öğrencileri olarak projemizi geliştiriyor ve birlikte neler üzerinde çalışıyoruz?
                </p>
            </div>
            <a href="<?= e(url_for('biz_kimiz')) ?>" class="px-4 py-2.5 rounded-lg bg-cyan-600 hover:bg-cyan-500 text-white text-xs sm:text-sm font-medium inline-flex items-center gap-2 transition-colors shrink-0 shadow-sm">
                <span>Tüm Ekibi &amp; Detayları Gör</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <?php
        $homeAccent = [
            'cyan' => 'border-cyan-500/35 text-cyan-300 bg-cyan-950/80',
            'gold' => 'border-yellow-400/60 text-yellow-300 bg-amber-950/90',
            'indigo' => 'border-indigo-500/40 text-indigo-300 bg-indigo-950/80',
            'red' => 'border-red-500/35 text-red-300 bg-red-950/80',
            'sky' => 'border-sky-500/35 text-sky-300 bg-sky-950/80',
            'purple' => 'border-purple-500/35 text-purple-300 bg-purple-950/80',
        ];
        ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 relative z-10">
            <?php foreach ($team_ctx['team_members'] as $member): ?>
            <?php $badgeCls = $homeAccent[$member['accent']] ?? $homeAccent['cyan']; ?>
            <?php $homeCardCls = ($member['accent'] ?? '') === 'gold' ? 'team-card team-card-gold' : 'team-card'; ?>
            <a href="<?= e(url_for('biz_kimiz')) ?>#ekibimiz" class="<?= $homeCardCls ?> p-5 flex flex-col justify-between gap-4 group">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl overflow-hidden border <?= e($badgeCls) ?> flex items-center justify-center font-bold font-mono text-sm shrink-0">
                            <?php if (!empty($member['photo_url'])): ?>
                                <img src="<?= e(url_for('static', ['filename' => $member['photo_url']])) ?>" alt="<?= e($member['name']) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <span><?= e($member['initials']) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-base font-bold text-white group-hover:text-cyan-300 transition-colors truncate"><?= e($member['name']) ?></h3>
                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-mono border <?= e($badgeCls) ?>">
                                <?= e($member['badge']) ?>
                            </span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-300 leading-relaxed line-clamp-3">
                        <?= e($member['role']) ?> — <?= e($member['working_on'][0]) ?>
                    </p>
                </div>
                <div class="text-[11px] font-mono text-slate-400 border-t border-white/10 pt-2.5 truncate">
                    <i class="fa-solid fa-graduation-cap text-cyan-400 mr-1.5"></i><?= e($member['study']) ?>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Features Overview -->
    <div class="cyber-card p-6 rounded-xl border border-slate-800/80 mb-8">
        <h3 class="text-sm font-semibold text-white mb-4 uppercase tracking-wider font-mono text-slate-400">Proje Özellikleri ve Güvenlik Altyapısı</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-xs">
            <div class="p-4 rounded-lg bg-slate-950/50 backdrop-blur-sm border border-slate-800/80">
                <i class="fa-solid fa-lock text-blue-400 text-lg mb-2 block"></i>
                <h4 class="font-semibold text-white mb-1">Güçlü Kimlik Doğrulama</h4>
                <p class="text-slate-400">Şifre kuralları (harf + rakam zorunluluğu) ve e-posta onay kodu süreci.</p>
            </div>
            <div class="p-4 rounded-lg bg-slate-950/50 backdrop-blur-sm border border-slate-800/80">
                <i class="fa-solid fa-stopwatch text-amber-400 text-lg mb-2 block"></i>
                <h4 class="font-semibold text-white mb-1">Zamanlayıcı (Timer)</h4>
                <p class="text-slate-400">Her laboratuvar için süre kısıtı ve otomatik kilitlenme mekanizması.</p>
            </div>
            <div class="p-4 rounded-lg bg-slate-950/50 backdrop-blur-sm border border-slate-800/80">
                <i class="fa-solid fa-flag text-red-400 text-lg mb-2 block"></i>
                <h4 class="font-semibold text-white mb-1">Bayrak Avı (CTF)</h4>
                <p class="text-slate-400">Görevleri başarıyla tamamlayan kullanıcılara dinamik puan kazanımı.</p>
            </div>
            <div class="p-4 rounded-lg bg-slate-950/50 backdrop-blur-sm border border-slate-800/80">
                <i class="fa-solid fa-chart-simple text-emerald-400 text-lg mb-2 block"></i>
                <h4 class="font-semibold text-white mb-1">Başarı Sıralaması</h4>
                <p class="text-slate-400">Öğrencilerin çözdüğü labları ve anlık puan durumunu gösteren liste.</p>
            </div>
        </div>
    </div>

    <!-- Geri Bildirim & İletişim Section -->
    <?php
        $supportEmail = $support_email ?? FeedbackModel::SUPPORT_EMAIL;
        $fbCount = (int)($feedback_count ?? 0);
        $isCurSuper = !empty($current_user) && UserModel::isSuperadmin($current_user);
    ?>
    <section id="geri-bildirim" class="cyber-card p-5 sm:p-8 rounded-2xl border border-cyan-500/30 mb-8 space-y-5">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-cyan-950/80 border border-cyan-500/40 text-cyan-300 text-xs font-mono mb-2">
                    <i class="fa-solid fa-envelope-open-text"></i>
                    <span>GERİ BİLDİRİM &amp; İLETİŞİM</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold text-white">Geri Dönüşünüz Bizim İçin Değerli</h2>
                <p class="text-xs sm:text-sm text-slate-300 mt-1 max-w-2xl leading-relaxed">
                    Öneri, hata bildirimi veya yeni laboratuvar isteklerinizi doğrudan
                    <a href="mailto:<?= e($supportEmail) ?>?subject=N%C3%96H%C3%9C%20CyberHub%20Geri%20Bildirim" class="text-cyan-300 hover:underline font-mono font-semibold break-all"><?= e($supportEmail) ?></a>
                    adresimize gönderebilir ya da formdan yazarak sitede paylaşabilirsiniz.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-2.5 w-full lg:w-auto shrink-0">
                <a href="mailto:<?= e($supportEmail) ?>?subject=N%C3%96H%C3%9C%20CyberHub%20Geri%20Bildirim"
                   class="justify-center px-4 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 border border-slate-700 text-slate-200 text-xs sm:text-sm font-mono inline-flex items-center gap-2 transition-colors">
                    <i class="fa-regular fa-envelope text-cyan-400"></i>
                    <span>E-Posta Gönder</span>
                </a>
                <a href="<?= e(url_for('feedback_page')) ?>"
                   class="justify-center px-4 py-2.5 rounded-lg bg-cyan-600 hover:bg-cyan-500 text-white text-xs sm:text-sm font-medium inline-flex items-center gap-2 transition-colors shadow-sm">
                    <i class="fa-solid fa-comment-dots"></i>
                    <span>Geri Bildirim Yaz (<?= $fbCount ?>)</span>
                </a>
            </div>
        </div>

        <?php if (!empty($recent_feedbacks)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 pt-2 border-t border-white/10">
            <?php foreach ($recent_feedbacks as $fb): ?>
            <?php
                $fbCatBadge = FeedbackModel::categoryBadge((string)($fb['category'] ?? 'Genel'));
                $fbRating = ((int)($fb['rating'] ?? 5)) ?: 5;
            ?>
            <div class="p-4 rounded-xl bg-slate-950/75 border border-slate-800/90 space-y-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="text-xs sm:text-sm font-bold text-white truncate"><?= e((string)$fb['sender_name']) ?></span>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-mono border <?= e($fbCatBadge['class']) ?>">
                            <?= e((string)($fb['category'] ?? 'Genel')) ?>
                        </span>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="text-[11px] text-amber-400 whitespace-nowrap">
                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                <i class="fa-solid fa-star <?= $s <= $fbRating ? 'text-amber-400' : 'text-slate-700' ?>"></i>
                            <?php endfor; ?>
                        </span>
                        <?php if ($isCurSuper): ?>
                        <form action="<?= e(url_for('admin_delete_feedback', ['feedback_id' => (int)$fb['id']])) ?>" method="POST" class="inline" onsubmit="return confirm('Bu geri bildirim mesajını kalıcı olarak silmek istiyor musunuz?');">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="return_to" value="index">
                            <button type="submit" class="px-1.5 py-0.5 rounded bg-red-950/90 hover:bg-red-900 border border-red-800 text-red-300 text-[10px] font-mono inline-flex items-center gap-1 transition-colors" title="Root Yetkisiyle Sil">
                                <i class="fa-solid fa-trash-can"></i>
                                <span>Sil</span>
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
                <p class="text-xs text-slate-300 leading-relaxed break-words line-clamp-3"><?= e((string)$fb['message']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="p-4 rounded-xl bg-slate-950/60 border border-dashed border-slate-800 text-xs text-slate-400 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <span>Henüz sitede paylaşılmış bir geri dönüş yok — ilk yorumu siz bırakabilirsiniz.</span>
            <a href="<?= e(url_for('feedback_page')) ?>" class="text-cyan-400 hover:text-cyan-300 font-mono font-semibold shrink-0">Hemen Yaz &rarr;</a>
        </div>
        <?php endif; ?>
    </section>

</div>
