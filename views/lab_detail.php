<?php
$title = (string)$lab['title'] . ' - Laboratuvar';
$cat = (string)$lab['category'];
$backEndpoint = $cat === 'red_team' ? 'red_team' : ($cat === 'blue_team' ? 'blue_team' : 'purple_team');
$backLabel = $cat === 'red_team' ? 'Red Team' : ($cat === 'blue_team' ? 'Blue Team' : 'Purple Team');
$catPillCls = $cat === 'red_team'
    ? 'bg-red-950 text-red-400 border border-red-800'
    : ($cat === 'purple_team' ? 'bg-purple-950 text-purple-400 border border-purple-800' : 'bg-cyan-950 text-cyan-400 border border-cyan-800');
$hint1Unlocked = !empty($progress['hint1_unlocked']);
$hint2Unlocked = !empty($progress['hint2_unlocked']);
$labId = (int)$lab['id'];
$labSlug = (string)$lab['slug'];
$labType = (string)($lab['lab_type'] ?? 'standard');
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <a href="<?= e(url_for($backEndpoint)) ?>" class="text-xs font-mono text-slate-400 hover:text-white flex items-center">
            <i class="fa-solid fa-arrow-left mr-2"></i><?= e($backLabel) ?> Lablarına Dön
        </a>

        <div class="flex flex-col sm:flex-row items-end sm:items-center gap-3">
            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-950/70 border border-amber-600/70 text-amber-300 text-xs font-mono shadow-sm" title="Ne kadar hızlı çözerseniz o kadar çok ekstra hız bonusu kazanırsınız!">
                <i class="fa-solid fa-bolt text-amber-400 animate-pulse"></i>
                <span>Hız Bonusu: <strong>+<?= (int)((int)$lab['points'] * 0.5) ?> Puan'a</strong> kadar</span>
            </div>
            <div class="flex items-center space-x-3 bg-slate-900 border border-slate-700 px-4 py-2 rounded-xl">
                <i class="fa-solid fa-stopwatch text-cyan-400"></i>
                <span class="text-xs font-mono text-slate-400 uppercase">Kalan Süre:</span>
                <input type="hidden" id="lab-time-limit" value="<?= (int)$lab['time_limit_sec'] ?>">
                <span id="lab-timer-display" class="font-mono text-lg font-bold text-cyan-400 tracking-wider">--:--</span>
            </div>
        </div>
    </div>

    <div id="lab-timeout-banner" class="hidden mb-6 p-4 rounded-xl bg-red-950/90 border border-red-500 text-red-200 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <i class="fa-solid fa-triangle-exclamation text-2xl text-red-400 animate-pulse"></i>
            <div>
                <h4 class="font-bold text-white">SÜRE DOLDU!</h4>
                <p class="text-xs text-red-300">Bu laboratuvarın süresi tamamlandı ve kilitlendi. Yeniden denemek için sayfayı yenileyebilirsiniz.</p>
            </div>
        </div>
        <button onclick="window.location.reload()" class="px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-500 text-white text-xs font-mono font-bold">
            <i class="fa-solid fa-rotate-right mr-1"></i>Yeniden Başlat
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 space-y-6">

            <div class="cyber-card p-6 border-slate-800">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="text-xs font-mono px-2.5 py-0.5 rounded-full <?= $catPillCls ?>"><?= e($lab['sub_category'] ?? '') ?></span>
                    <span class="text-xs font-mono text-slate-400 bg-slate-900 px-2 py-0.5 rounded border border-slate-800">Zorluk: <?= e($lab['difficulty']) ?></span>
                    <span class="text-xs font-mono text-amber-400 bg-amber-950/60 px-2 py-0.5 rounded border border-amber-800 font-bold">+<?= (int)$lab['points'] ?> Puan</span>
                    <?php if (!empty($first_blood_user)): ?>
                    <span class="text-xs font-mono text-rose-300 bg-rose-950/90 px-2.5 py-0.5 rounded border border-rose-700 font-bold flex items-center shadow-sm" title="Bu laboratuvarı platformda ilk çözen ajan">
                        <i class="fa-solid fa-droplet text-red-500 mr-1 animate-pulse"></i>İlk Kan: <?= e($first_blood_user) ?>
                    </span>
                    <?php else: ?>
                    <span class="text-xs font-mono text-amber-300 bg-amber-950/70 px-2 py-0.5 rounded border border-amber-600 font-semibold flex items-center" title="İlk çözen ajana +50 bonus puan!">
                        <i class="fa-solid fa-trophy text-amber-400 mr-1"></i>İlk Kan Boşta (+50 P Bonus)
                    </span>
                    <?php endif; ?>
                    <?php if ($is_solved): ?>
                    <span class="text-xs font-mono text-emerald-400 bg-emerald-950/80 px-2 py-0.5 rounded border border-emerald-700 font-bold ml-auto flex items-center">
                        <i class="fa-solid fa-circle-check mr-1"></i>ÇÖZÜLDÜ
                    </span>
                    <?php endif; ?>
                </div>

                <h1 class="text-2xl font-bold text-white mb-3"><?= e($lab['title']) ?></h1>
                <p class="text-sm text-slate-300 leading-relaxed mb-4"><?= e($lab['description']) ?></p>

                <div class="p-4 rounded-xl bg-slate-950/80 border border-slate-800 text-xs space-y-3 font-mono">
                    <div>
                        <span class="text-cyan-400 font-bold uppercase block mb-1"><i class="fa-solid fa-bullseye mr-1.5"></i>Senaryo:</span>
                        <p class="text-slate-300"><?= e($lab['scenario']) ?></p>
                    </div>
                    <div>
                        <span class="text-emerald-400 font-bold uppercase block mb-1"><i class="fa-solid fa-list-check mr-1.5"></i>Görev Talimatları:</span>
                        <p class="text-slate-300"><?= e($lab['instructions']) ?></p>
                    </div>
                </div>
            </div>

            <div id="lab-interactive-area" class="cyber-card p-6 border-slate-800">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-800">
                    <h3 class="text-base font-bold text-white flex items-center font-mono">
                        <i class="fa-solid fa-desktop text-cyan-400 mr-2"></i>İnteraktif Laboratuvar Simülatörü
                    </h3>
                    <span class="text-xs font-mono text-emerald-400 flex items-center">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping mr-1.5"></span>Canlı Sandbox
                    </span>
                </div>

                <?php if ($labType === 'sqli'): ?>
                <div class="space-y-4">
                    <p class="text-xs text-slate-400">Hedef veritabanındaki zafiyetli arama çubuğunu test edin. İpucu: SQL mantık filtrelerini manipüle edin.</p>
                    <div class="flex gap-2">
                        <input type="text" id="sim_sqli_input" placeholder="Ürün adı ara (Örn: ' OR '1'='1)"
                            class="flex-grow px-3 py-2 bg-slate-950 border border-slate-700 rounded-lg text-sm text-white font-mono focus:outline-none focus:border-red-500">
                        <button onclick="runSqliSim()" class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white font-mono text-xs font-bold rounded-lg transition-colors">
                            <i class="fa-solid fa-magnifying-glass mr-1.5"></i>Sorgula
                        </button>
                    </div>
                    <div id="sqli_output" class="terminal-window p-4 text-xs font-mono text-slate-300 min-h-[140px] overflow-auto">
                        <span class="text-slate-500">// SQL sorgu sonuçları burada listelenecektir...</span>
                    </div>
                </div>
                <?php elseif ($labType === 'xss'): ?>
                <div class="space-y-4">
                    <p class="text-xs text-slate-400">Geri bildirim formuna XSS payload'ı yerleştirerek simüle edilmiş oturum çerezini yakalayın.</p>
                    <div class="space-y-2">
                        <textarea id="sim_xss_input" rows="3" placeholder="<script>alert(document.cookie)</script>"
                            class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-lg text-sm text-white font-mono focus:outline-none focus:border-red-500"></textarea>
                        <button onclick="runXssSim()" class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white font-mono text-xs font-bold rounded-lg transition-colors">
                            <i class="fa-solid fa-bug mr-1.5"></i>DOM'a Enjekte Et
                        </button>
                    </div>
                    <div id="xss_output" class="terminal-window p-4 text-xs font-mono text-slate-300 min-h-[120px]">
                        <span class="text-slate-500">// Enjeksiyon çıktısı burada görüntülenecektir...</span>
                    </div>
                </div>
                <?php elseif ($labType === 'phishing'): ?>
                <div class="space-y-4">
                    <div class="p-4 rounded-xl bg-slate-950 border border-slate-800 text-xs font-mono space-y-2">
                        <div class="flex justify-between items-center pb-2 border-b border-slate-800">
                            <span class="text-red-400 font-bold"><i class="fa-solid fa-envelope mr-1.5"></i>Gelen Şüpheli E-Posta</span>
                            <button onclick="inspectPhishingHeaders()" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-cyan-400 text-xs">
                                <i class="fa-solid fa-code mr-1"></i>Header Analizi Yap
                            </button>
                        </div>
                        <div class="text-slate-300"><span class="text-slate-500">Kimden:</span> security-alert@micr0s0ft-security-auth.net</div>
                        <div class="text-slate-300"><span class="text-slate-500">Konu:</span> ACIL: Şifreniz Askıya Alınacak!</div>
                        <div class="mt-3 p-3 bg-slate-900/60 rounded text-slate-300">
                            "Sayın Kullanıcı, Microsoft kurumsal parolanızın süresi 2 saat içerisinde dolacaktır. Lütfen aşağıdaki bağlantıya tıklayarak şifrenizi yenileyin: <span class="text-red-400 underline">http://login.micr0s0ft-security-auth.net/verify</span>"
                        </div>
                    </div>
                    <div id="phishing_output" class="terminal-window p-4 text-xs font-mono text-slate-300 min-h-[120px] hidden"></div>
                </div>
                <?php elseif ($labType === 'log_analysis'): ?>
                <div class="space-y-4">
                    <p class="text-xs text-slate-400">Sunucu erişim loglarında filtreleme yapın (Örn: HTTP durum kodları, dizin isimleri, dosya uzantıları).</p>
                    <div class="flex gap-2">
                        <input type="text" id="sim_log_filter" placeholder="Loglarda filtrele (Örn: zip, 404, admin, 45.33)"
                            class="flex-grow px-3 py-2 bg-slate-950 border border-slate-700 rounded-lg text-sm text-white font-mono focus:outline-none focus:border-cyan-500">
                        <button onclick="runLogFilter()" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white font-mono text-xs font-bold rounded-lg transition-colors">
                            <i class="fa-solid fa-filter mr-1.5"></i>Filtrele
                        </button>
                    </div>
                    <div id="log_output" class="terminal-window p-4 text-xs font-mono text-slate-300 min-h-[160px] overflow-auto max-h-[300px]">
                        <span class="text-slate-500">// Filtreleme butonuna tıklayarak logları inceleyin...</span>
                    </div>
                </div>
                <?php elseif ($labType === 'forensics'): ?>
                <div class="space-y-4">
                    <p class="text-xs text-slate-400">Bellek dökümündeki silinmiş dosya parçalarını ve Hex değerlerini inceleyin.</p>
                    <button onclick="runForensicsDump()" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white font-mono text-xs font-bold rounded-lg transition-colors">
                        <i class="fa-solid fa-microchip mr-1.5"></i>Hex Dökümünü Getir (Carve File)
                    </button>
                    <div id="forensics_output" class="terminal-window p-4 text-xs font-mono text-cyan-300 min-h-[160px] overflow-auto max-h-[300px]">
                        <span class="text-slate-500">// Hex verisi yüklenmeyi bekliyor...</span>
                    </div>
                </div>
                <?php elseif ($labType === 'firewall'): ?>
                <div class="space-y-4">
                    <p class="text-xs text-slate-400">Sunucuya gelen saldırı trafiğini engellemek için doğru iptables kuralını yazın.</p>
                    <div class="flex gap-2">
                        <input type="text" id="sim_firewall_input" placeholder="Örn: iptables -A INPUT -s 45.33.32.156 -j DROP"
                            class="flex-grow px-3 py-2 bg-slate-950 border border-slate-700 rounded-lg text-sm text-white font-mono focus:outline-none focus:border-cyan-500">
                        <button onclick="runFirewallRule()" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white font-mono text-xs font-bold rounded-lg transition-colors">
                            <i class="fa-solid fa-shield-virus mr-1.5"></i>Kuralı Uygula
                        </button>
                    </div>
                    <div id="firewall_output" class="terminal-window p-4 text-xs font-mono text-slate-300 min-h-[120px]">
                        <span class="text-slate-500">// Güvenlik duvarı konsolu hazır...</span>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Writeups -->
            <div class="cyber-card p-6 border-slate-800">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-800">
                    <h3 class="text-base font-bold text-white flex items-center font-mono">
                        <i class="fa-solid fa-book-skull text-purple-400 mr-2"></i>Topluluk Çözüm Raporları (Writeups)
                        <span class="ml-2 text-xs font-normal text-slate-400" id="writeup-count-badge">(<?= (int)$writeup_count ?>)</span>
                    </h3>
                    <?php if ($is_solved): ?>
                    <button onclick="document.getElementById('writeupFormContainer').classList.toggle('hidden')" class="px-3 py-1.5 rounded-lg bg-purple-900/70 hover:bg-purple-800 border border-purple-600 text-purple-200 text-xs font-mono flex items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-pen-nib"></i>
                        <span>Writeup Yaz</span>
                    </button>
                    <?php endif; ?>
                </div>

                <?php if ($is_solved): ?>
                <div id="writeupFormContainer" class="hidden mb-6 p-4 rounded-xl bg-slate-950 border border-purple-800/60 shadow-inner">
                    <h4 class="text-xs font-mono font-bold text-purple-300 uppercase mb-3 flex items-center gap-1.5">
                        <i class="fa-solid fa-feather"></i> Çözüm Raporunu Toplulukla Paylaş
                    </h4>
                    <form id="writeup-form" class="space-y-3 font-mono text-xs">
                        <div>
                            <label class="block text-slate-400 mb-1">Rapor Başlığı *</label>
                            <input type="text" id="writeup-title" required placeholder="Örn: SQL Injection Boolean-Based Filtre Atlatma Rehberi" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-purple-500">
                        </div>
                        <div>
                            <label class="block text-slate-400 mb-1">Çözüm Adımları &amp; Mantığı *</label>
                            <textarea id="writeup-content" rows="4" required placeholder="1. Adım: Arama kutusuna payload denendi...&#10;2. Adım: Dönen hata analiz edildi...&#10;3. Adım: Flag şu yöntemle sızdırıldı..." class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-purple-500"></textarea>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="document.getElementById('writeupFormContainer').classList.add('hidden')" class="px-3 py-1.5 rounded bg-slate-800 text-slate-400 hover:text-white">İptal</button>
                            <button type="submit" id="writeup-submit-btn" class="px-4 py-1.5 rounded bg-purple-600 hover:bg-purple-500 text-white font-bold transition-all shadow-md">Raporu Yayınla</button>
                        </div>
                    </form>
                </div>

                <div id="writeups-list" class="space-y-3">
                    <div class="text-center py-4 text-slate-500 font-mono text-xs">
                        <i class="fa-solid fa-spinner fa-spin mr-1"></i> Çözüm raporları yükleniyor...
                    </div>
                </div>
                <?php else: ?>
                <div class="p-6 rounded-xl bg-slate-950/80 border border-slate-800 text-center font-mono">
                    <div class="w-10 h-10 mx-auto rounded-lg bg-slate-900 border border-slate-700 text-slate-500 flex items-center justify-center text-lg mb-2">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <h4 class="text-sm font-bold text-slate-300">Spoiler Koruması Aktif</h4>
                    <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto leading-relaxed">
                        Topluluktaki diğer ajanların paylaştığı çözüm adımlarını (Writeups) okuyabilmek için öncelikle bu laboratuvarı kendiniz tamamlayıp bayrağı (Flag) teslim etmelisiniz.
                    </p>
                </div>
                <?php endif; ?>
            </div>

        </div>

        <!-- Right 1 Col -->
        <?php
            $labCat = (string)($lab['category'] ?? 'red_team');
            $isBlueCat = $labCat === 'blue_team';
            $isPurpleCat = $labCat === 'purple_team';
            $flagPanelIcon = $isBlueCat ? 'fa-solid fa-shield-halved text-sky-400' : ($isPurpleCat ? 'fa-solid fa-bolt text-purple-400' : 'fa-solid fa-flag text-red-500');
            $flagPanelTitle = $isBlueCat ? 'Kanıt & Bayrak Teslimi' : ($isPurpleCat ? 'Bayrak Doğrulama' : 'Bayrak Avı (Flag Hunting)');
            $flagCodeClass = $isBlueCat ? 'text-sky-400' : ($isPurpleCat ? 'text-purple-400' : 'text-red-400');
            $flagBtnClass = $isBlueCat
                ? 'from-sky-600 to-blue-600 hover:from-sky-500 hover:to-blue-500 shadow-sky-900/30'
                : ($isPurpleCat
                    ? 'from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 shadow-purple-900/30'
                    : 'from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 shadow-red-900/30');
            $flagBtnLabel = $isBlueCat ? 'Kanıtı / Bayrağı Doğrula' : 'Bayrağı Gönder';
        ?>
        <div class="space-y-6">
            <div class="cyber-card p-6 border-slate-700 sticky top-20">
                <div class="flex items-center space-x-2 text-white font-bold mb-4 font-mono">
                    <i class="<?= $flagPanelIcon ?> text-lg"></i>
                    <h3 class="text-base"><?= e($flagPanelTitle) ?></h3>
                </div>

                <p class="text-xs text-slate-400 mb-4 leading-relaxed">
                    Laboratuvarı çözdükten sonra elde ettiğiniz <span class="<?= $flagCodeClass ?> font-mono">FLAG{...}</span> formatındaki bayrağı buraya giriniz.
                </p>

                <div id="flag-feedback" class="hidden p-3.5 rounded-lg border text-xs font-mono mb-4"></div>

                <form id="flag-form" class="space-y-3">
                    <input type="hidden" id="lab-id" value="<?= $labId ?>">
                    <div>
                        <label class="block text-[11px] font-mono text-slate-400 uppercase mb-1">Elde Edilen Flag</label>
                        <input type="text" id="flag-input" placeholder="FLAG{...}" required
                            class="w-full px-3 py-2.5 bg-slate-950 border border-slate-700 rounded-lg text-sm text-white font-mono focus:outline-none focus:border-cyan-500 transition-colors">
                    </div>

                    <button type="submit" id="flag-submit-btn" class="w-full py-2.5 rounded-lg bg-gradient-to-r <?= $flagBtnClass ?> text-white font-mono font-bold text-xs shadow-md transition-all cursor-pointer">
                        <i class="fa-solid fa-paper-plane mr-2"></i><?= e($flagBtnLabel) ?>
                    </button>
                </form>

                <!-- Hints -->
                <div class="mt-6 pt-5 border-t border-slate-800 space-y-3 font-mono text-xs">
                    <div class="flex items-center justify-between text-slate-400 font-bold">
                        <span><i class="fa-solid fa-lightbulb text-amber-400 mr-1.5"></i>Kademeli İpucu Sistemi</span>
                    </div>

                    <div class="p-3 rounded-lg bg-slate-900/80 border border-slate-800">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-300">İpucu 1 (Temel)</span>
                            <span class="text-[10px] text-emerald-400 bg-emerald-950/80 px-1.5 py-0.5 rounded border border-emerald-800">Ücretsiz</span>
                        </div>
                        <div id="hint1-content" class="mt-2 text-slate-300 leading-relaxed <?= $hint1Unlocked ? '' : 'hidden' ?>">
                            <?= e(LabModel::getHint1($lab)) ?>
                        </div>
                        <?php if (!$hint1Unlocked): ?>
                        <button id="hint1-btn" onclick="unlockHint(1)" class="mt-2 w-full py-1.5 rounded bg-slate-800 hover:bg-slate-700 text-amber-300 text-xs transition-colors flex items-center justify-center gap-1">
                            <i class="fa-solid fa-eye text-[11px]"></i>
                            <span>İpucu 1'i Göster</span>
                        </button>
                        <?php endif; ?>
                    </div>

                    <div class="p-3 rounded-lg bg-slate-900/80 border border-slate-800">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-300">İpucu 2 (Kritik Çözüm)</span>
                            <span class="text-[10px] text-rose-400 bg-rose-950/80 px-1.5 py-0.5 rounded border border-rose-800">-10 Puan</span>
                        </div>
                        <div id="hint2-content" class="mt-2 text-amber-200/90 leading-relaxed <?= $hint2Unlocked ? '' : 'hidden' ?>">
                            <?= e(LabModel::getHint2($lab)) ?>
                        </div>
                        <?php if (!$hint2Unlocked): ?>
                        <button id="hint2-btn" onclick="unlockHint(2)" class="mt-2 w-full py-1.5 rounded bg-rose-950/60 hover:bg-rose-900 border border-rose-800 text-rose-300 text-xs transition-colors flex items-center justify-center gap-1">
                            <i class="fa-solid fa-lock-open text-[11px]"></i>
                            <span>İpucu 2'yi Aç (-10 Puan)</span>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<?php ob_start(); ?>
<script>
const labSlug = <?= json_encode($labSlug) ?>;
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

function escapeHtml(unsafe) {
    return (unsafe || '').replace(/[&<>"']/g, function(m) {
        switch (m) {
            case '&': return '&amp;';
            case '<': return '&lt;';
            case '>': return '&gt;';
            case '"': return '&quot;';
            case "'": return '&#039;';
            default: return m;
        }
    });
}

async function runSqliSim() {
    const input = document.getElementById('sim_sqli_input').value;
    const output = document.getElementById('sqli_output');
    output.innerHTML = '<span class="text-cyan-400">Sorgu çalıştırılıyor...</span>';

    const res = await fetch(`/api/lab-action/${labSlug}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRFToken': csrfToken },
        body: JSON.stringify({ payload: input })
    });
    const data = await res.json();
    if (data.success) {
        let rows = data.output.map(item => `
            <div class="py-1 border-b border-slate-800 flex justify-between">
                <span>[ID: ${item.id}] ${escapeHtml(item.name)}</span>
                <span class="${item.price.includes('FLAG') ? 'text-emerald-400 font-bold bg-emerald-950 px-2 py-0.5 rounded' : 'text-slate-400'}">${escapeHtml(item.price)}</span>
            </div>
        `).join('');
        output.innerHTML = `<div class="text-amber-400 text-[11px] mb-2">${escapeHtml(data.log)}</div><div class="space-y-1">${rows}</div>`;
    }
}

async function runXssSim() {
    const input = document.getElementById('sim_xss_input').value;
    const output = document.getElementById('xss_output');
    const res = await fetch(`/api/lab-action/${labSlug}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRFToken': csrfToken },
        body: JSON.stringify({ payload: input })
    });
    const data = await res.json();
    if (data.triggered) {
        output.innerHTML = `<div class="p-3 bg-red-950/80 border border-red-500 rounded text-red-200"><div class="font-bold mb-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>${escapeHtml(data.alert_message)}</div><div class="text-[11px] text-slate-400">Ham DOM Render: &lt;${escapeHtml(data.raw_render)}&gt;</div></div>`;
    } else {
        output.innerHTML = `<div class="text-slate-400">${escapeHtml(data.message)}</div>`;
    }
}

async function inspectPhishingHeaders() {
    const output = document.getElementById('phishing_output');
    output.classList.remove('hidden');
    output.innerHTML = '<span class="text-cyan-400">Header bilgileri analiz ediliyor...</span>';
    const res = await fetch(`/api/lab-action/${labSlug}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRFToken': csrfToken },
        body: JSON.stringify({})
    });
    const data = await res.json();
    if (data.headers) {
        output.innerHTML = Object.entries(data.headers).map(([k, v]) => `
            <div class="py-1 border-b border-slate-800">
                <span class="text-cyan-400 font-bold">${escapeHtml(k)}:</span>
                <span class="${v.includes('FLAG') ? 'text-emerald-400 font-bold bg-emerald-950 px-1 rounded' : 'text-slate-300'}">${escapeHtml(v)}</span>
            </div>
        `).join('');
    }
}

async function runLogFilter() {
    const filter = document.getElementById('sim_log_filter').value;
    const output = document.getElementById('log_output');
    const res = await fetch(`/api/lab-action/${labSlug}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRFToken': csrfToken },
        body: JSON.stringify({ payload: filter })
    });
    const data = await res.json();
    if (data.logs) {
        let lines = data.logs.map(line => `<div class="py-0.5 ${line.includes('FLAG') ? 'text-emerald-400 font-bold bg-emerald-950/60 p-1 rounded' : 'text-slate-300'}">${escapeHtml(line)}</div>`).join('');
        output.innerHTML = lines || '<span class="text-slate-500">Eşleşen log kaydı bulunamadı.</span>';
    }
}

async function runForensicsDump() {
    const output = document.getElementById('forensics_output');
    const res = await fetch(`/api/lab-action/${labSlug}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRFToken': csrfToken },
        body: JSON.stringify({})
    });
    const data = await res.json();
    if (data.hex_view) {
        output.innerHTML = `<div class="text-amber-400 text-xs mb-2">// ${escapeHtml(data.note)}</div><pre class="font-mono text-xs text-slate-300 leading-relaxed">${escapeHtml(data.hex_view.join('\n'))}</pre>`;
    }
}

async function runFirewallRule() {
    const input = document.getElementById('sim_firewall_input').value;
    const output = document.getElementById('firewall_output');
    const res = await fetch(`/api/lab-action/${labSlug}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRFToken': csrfToken },
        body: JSON.stringify({ payload: input })
    });
    const data = await res.json();
    output.innerHTML = data.blocked
        ? `<div class="p-3 bg-emerald-950 border border-emerald-500 text-emerald-300 rounded font-bold">${escapeHtml(data.message)}</div>`
        : `<div class="p-3 bg-red-950 border border-red-500 text-red-300 rounded">${escapeHtml(data.message)}</div>`;
}

async function unlockHint(hintNum) {
    if (hintNum === 2 && !confirm("İpucu 2'yi açmak mevcut puanınızdan 10 PUAN düşürecektir. Devam etmek istiyor musunuz?")) return;
    try {
        const res = await fetch('/api/unlock-hint', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRFToken': csrfToken },
            body: JSON.stringify({ lab_id: <?= $labId ?>, hint_num: hintNum })
        });
        const data = await res.json();
        if (data.success) {
            const el = document.getElementById(`hint${hintNum}-content`);
            el.textContent = data.hint_text;
            el.classList.remove('hidden');
            document.getElementById(`hint${hintNum}-btn`)?.remove();
        } else {
            alert(data.message || 'İpucu açılamadı.');
        }
    } catch (e) {
        console.error(e);
        alert('İpucu servisiyle iletişim kurulamadı.');
    }
}

<?php if ($is_solved): ?>
async function loadWriteups() {
    const list = document.getElementById('writeups-list');
    if (!list) return;
    try {
        const res = await fetch('/api/lab-writeups/<?= $labId ?>');
        const data = await res.json();
        if (data.success && data.writeups.length > 0) {
            list.innerHTML = data.writeups.map(w => `
                <div class="p-4 rounded-xl bg-slate-950/80 border border-slate-800 text-xs font-mono space-y-2">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-800/80">
                        <span class="font-bold text-purple-300 text-sm">${escapeHtml(w.title)}</span>
                        <span class="text-slate-500 text-[11px]"><i class="fa-solid fa-user-secret mr-1"></i>${escapeHtml(w.author)} &bull; ${w.created_at}</span>
                    </div>
                    <div class="text-slate-300 whitespace-pre-wrap leading-relaxed">${escapeHtml(w.content)}</div>
                </div>
            `).join('');
        } else {
            list.innerHTML = `<div class="p-6 text-center text-slate-500 font-mono text-xs"><i class="fa-regular fa-folder-open text-2xl mb-2 block"></i>Bu laboratuvar için henüz bir çözüm raporu (writeup) yazılmamış. İlk yazan sen ol!</div>`;
        }
    } catch (e) {
        console.error(e);
        list.innerHTML = '<div class="text-red-400 text-xs font-mono">Writeup listesi yüklenemedi.</div>';
    }
}

document.getElementById('writeup-form')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const title = document.getElementById('writeup-title').value.trim();
    const content = document.getElementById('writeup-content').value.trim();
    const submitBtn = document.getElementById('writeup-submit-btn');
    if (!title || !content) return;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Gönderiliyor...';
    try {
        const res = await fetch('/api/submit-writeup', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRFToken': csrfToken },
            body: JSON.stringify({ lab_id: <?= $labId ?>, title: title, content: content })
        });
        const data = await res.json();
        if (data.success) {
            alert(data.message);
            document.getElementById('writeup-form').reset();
            document.getElementById('writeupFormContainer').classList.add('hidden');
            loadWriteups();
        } else {
            alert(data.message || 'Writeup gönderilemedi.');
        }
    } catch (err) {
        console.error(err);
        alert('Sunucu iletişim hatası.');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Raporu Yayınla';
    }
});

loadWriteups();
<?php endif; ?>
</script>
<?php $extra_scripts = (string)ob_get_clean(); ?>
