<!DOCTYPE html>
<html lang="tr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOC Olay İnceleme Konsolu | Case #01 - srv-web-01</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap');
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #060a12;
            color: #e2e8f0;
        }
        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }
        .log-scroll::-webkit-scrollbar { width: 8px; height: 8px; }
        .log-scroll::-webkit-scrollbar-track { background: #05080f; }
        .log-scroll::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 4px; }
        .log-scroll::-webkit-scrollbar-thumb:hover { background: #334155; }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- Top SOC Header -->
    <header class="border-b border-sky-900/50 bg-[#080d18]/95 backdrop-blur-md sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-sky-950 border border-sky-700/80 flex items-center justify-center text-sky-400 text-lg shadow-sm">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <div class="text-[11px] font-mono text-sky-400 tracking-wider uppercase font-semibold">
                        NØHÜ BLUE TEAM // SOC CASE #01
                    </div>
                    <h1 class="text-base sm:text-lg font-bold text-white leading-tight">
                        Olay Müdahale &amp; Log Korelasyon Konsolu
                    </h1>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 font-mono text-xs">
                <span class="px-2.5 py-1 rounded-md bg-slate-900 border border-slate-700 text-slate-300">
                    <i class="fa-solid fa-server text-sky-400 mr-1.5"></i>Host: srv-web-01
                </span>
                <span class="px-2.5 py-1 rounded-md bg-slate-900 border border-slate-700 text-slate-300">
                    <i class="fa-regular fa-clock text-amber-400 mr-1.5"></i>18 Nov 2026 (UTC)
                </span>
                <a href="<?= e(url_for('blue_soc_olay_1_download', ['filename' => 'access.log'])) ?>"
                   class="px-3 py-1.5 rounded-lg bg-sky-950/90 hover:bg-sky-900 border border-sky-700 text-sky-300 transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-download"></i>
                    <span>access.log</span>
                </a>
                <a href="<?= e(url_for('blue_soc_olay_1_download', ['filename' => 'auth.log'])) ?>"
                   class="px-3 py-1.5 rounded-lg bg-sky-950/90 hover:bg-sky-900 border border-sky-700 text-sky-300 transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-download"></i>
                    <span>auth.log</span>
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 space-y-6 flex-1">

        <!-- Telemetry Overview Strip -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 font-mono text-xs">
            <div class="p-3.5 rounded-xl bg-slate-900/70 border border-slate-800">
                <div class="text-slate-400 text-[11px]">access.log</div>
                <div class="text-lg font-bold text-white mt-0.5"><?= (int)$stats['access_total'] ?> satır</div>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-900/70 border border-slate-800">
                <div class="text-slate-400 text-[11px]">HTTP 404 / 403 / 405</div>
                <div class="text-lg font-bold text-amber-400 mt-0.5"><?= (int)$stats['http_errors'] ?> istek</div>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-900/70 border border-slate-800">
                <div class="text-slate-400 text-[11px]">HTTP 200 OK</div>
                <div class="text-lg font-bold text-emerald-400 mt-0.5"><?= (int)$stats['http_200'] ?> istek</div>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-900/70 border border-slate-800">
                <div class="text-slate-400 text-[11px]">auth.log</div>
                <div class="text-lg font-bold text-white mt-0.5"><?= (int)$stats['auth_total'] ?> satır</div>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-900/70 border border-slate-800">
                <div class="text-slate-400 text-[11px]">Failed SSH</div>
                <div class="text-lg font-bold text-rose-400 mt-0.5"><?= (int)$stats['ssh_failed'] ?> deneme</div>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-900/70 border border-slate-800">
                <div class="text-slate-400 text-[11px]">Accepted SSH</div>
                <div class="text-lg font-bold text-sky-400 mt-0.5"><?= (int)$stats['ssh_accepted'] ?> giriş</div>
            </div>
        </div>

        <!-- Log Viewer Card -->
        <section class="rounded-2xl bg-[#0a101d] border border-slate-800 shadow-xl overflow-hidden">
            <div class="p-4 border-b border-slate-800 bg-slate-950/70 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex items-center gap-2 font-mono text-xs">
                    <button type="button" id="tab-access" onclick="switchLogTab('access')"
                            class="px-4 py-2 rounded-lg font-bold border transition-all bg-sky-600 text-white border-sky-500 shadow-md shadow-sky-950/50">
                        <i class="fa-solid fa-globe mr-1.5"></i>access.log (Nginx)
                    </button>
                    <button type="button" id="tab-auth" onclick="switchLogTab('auth')"
                            class="px-4 py-2 rounded-lg font-bold border transition-all bg-slate-900 text-slate-300 border-slate-700 hover:border-slate-500">
                        <i class="fa-solid fa-terminal mr-1.5"></i>auth.log (SSH &amp; Sudo)
                    </button>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 flex-1 lg:max-w-xl">
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </span>
                        <input type="text" id="log-search-input"
                               placeholder="Loglarda ara / grep (IP, kullanıcı, yol, durum kodu...)"
                               oninput="renderActiveLogs()"
                               class="w-full pl-9 pr-8 py-2 rounded-lg bg-slate-900 border border-slate-700 text-xs font-mono text-white placeholder-slate-500 focus:outline-none focus:border-sky-500">
                        <button type="button" onclick="clearSearch()" title="Aramayı Temizle"
                                class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-500 hover:text-white">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>
                    <div class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-800 text-xs font-mono text-slate-400 whitespace-nowrap text-center">
                        Gösterilen: <span id="visible-line-count" class="text-sky-300 font-bold">0</span>
                    </div>
                </div>
            </div>

            <div class="px-4 py-2.5 border-b border-slate-800/80 bg-slate-950/40 flex flex-wrap items-center gap-2 font-mono text-[11px]" id="quick-filters-bar"></div>

            <div id="log-lines-container" class="log-scroll max-h-[460px] overflow-auto p-3 font-mono text-xs leading-relaxed divide-y divide-slate-900/80 bg-[#05080f]"></div>
        </section>

        <!-- SOC Analyst Toolbox: Base64 Decoder -->
        <section class="rounded-2xl bg-[#0a101d] border border-sky-900/40 p-5 shadow-lg">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h2 class="text-sm font-bold text-white font-mono flex items-center gap-2">
                    <i class="fa-solid fa-toolbox text-sky-400"></i>
                    <span>SOC Analist Araç Kutusu: Base64 Çözücü</span>
                </h2>
                <span class="text-[11px] font-mono text-slate-400">
                    Loglarda bulduğunuz kodlanmış (encoded) komut dizgilerini burada anında çözebilirsiniz.
                </span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-stretch font-mono text-xs">
                <div class="lg:col-span-5">
                    <label for="b64-input" class="block text-slate-400 mb-1">Base64 Girdisi</label>
                    <input type="text" id="b64-input"
                           placeholder="Örn: KiAqICogKiAqIHJvb3Qg..."
                           onkeydown="if(event.key==='Enter'){event.preventDefault();decodeBase64Input();}"
                           class="w-full px-3 py-2.5 rounded-lg bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-600 focus:outline-none focus:border-sky-500">
                </div>
                <div class="lg:col-span-2 flex items-end">
                    <button type="button" onclick="decodeBase64Input()"
                            class="w-full py-2.5 px-4 rounded-lg bg-sky-600 hover:bg-sky-500 text-white font-bold transition-colors flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-unlock-keyhole"></i>
                        <span>Çöz (Decode)</span>
                    </button>
                </div>
                <div class="lg:col-span-5">
                    <label class="block text-slate-400 mb-1">Çözümlenmiş Çıktı (UTF-8)</label>
                    <div id="b64-output"
                         class="w-full min-h-[38px] px-3 py-2.5 rounded-lg bg-slate-950 border border-slate-800 text-emerald-300 break-all">
                        <span class="text-slate-600">// Çözülen metin burada görüntülenecektir...</span>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <script>
        const ACCESS_LOGS = <?= json_encode($access_lines, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        const AUTH_LOGS = <?= json_encode($auth_lines, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

        let activeTab = 'access';
        let activeFilter = 'all';

        const TAB_FILTERS = {
            access: [
                { id: 'all', label: 'Tümü' },
                { id: 'errors', label: '404 / 403 / 405 Yanıtları' },
                { id: 'ok200', label: '200 OK' },
                { id: 'post', label: 'POST İstekleri' },
                { id: 'large', label: 'Yüksek Boyut (>1 MB)' }
            ],
            auth: [
                { id: 'all', label: 'Tümü' },
                { id: 'failed', label: 'Failed / Invalid' },
                { id: 'accepted', label: 'Accepted (Başarılı Giriş)' },
                { id: 'sudo', label: 'sudo Komutları' }
            ]
        };

        function escapeHtml(text) {
            return (text || '').replace(/[&<>"']/g, (ch) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
            }[ch]));
        }

        function switchLogTab(tab) {
            activeTab = tab;
            activeFilter = 'all';
            const tabAccess = document.getElementById('tab-access');
            const tabAuth = document.getElementById('tab-auth');
            const activeCls = 'px-4 py-2 rounded-lg font-bold border transition-all bg-sky-600 text-white border-sky-500 shadow-md shadow-sky-950/50';
            const inactiveCls = 'px-4 py-2 rounded-lg font-bold border transition-all bg-slate-900 text-slate-300 border-slate-700 hover:border-slate-500';
            tabAccess.className = tab === 'access' ? activeCls : inactiveCls;
            tabAuth.className = tab === 'auth' ? activeCls : inactiveCls;
            renderFilterPills();
            renderActiveLogs();
        }

        function setQuickFilter(filterId) {
            activeFilter = filterId;
            renderFilterPills();
            renderActiveLogs();
        }

        function clearSearch() {
            const input = document.getElementById('log-search-input');
            if (input) input.value = '';
            renderActiveLogs();
        }

        function renderFilterPills() {
            const bar = document.getElementById('quick-filters-bar');
            const filters = TAB_FILTERS[activeTab] || [];
            bar.innerHTML = '<span class="text-slate-500 mr-1">Hızlı Filtre:</span>' + filters.map(f => {
                const isActive = f.id === activeFilter;
                const cls = isActive
                    ? 'px-2.5 py-1 rounded-md bg-sky-950 border border-sky-500 text-sky-300 font-bold'
                    : 'px-2.5 py-1 rounded-md bg-slate-900 border border-slate-800 text-slate-400 hover:text-white hover:border-slate-600';
                return `<button type="button" onclick="setQuickFilter('${f.id}')" class="${cls} transition-colors">${escapeHtml(f.label)}</button>`;
            }).join('');
        }

        function matchesQuickFilter(line) {
            if (activeFilter === 'all') return true;
            if (activeTab === 'access') {
                if (activeFilter === 'errors') return /" (401|403|404|405|500) /.test(line);
                if (activeFilter === 'ok200') return /" 200 /.test(line);
                if (activeFilter === 'post') return /"POST /.test(line);
                if (activeFilter === 'large') {
                    const m = line.match(/" \d{3} (\d+) /);
                    return m ? parseInt(m[1], 10) >= 1000000 : false;
                }
            } else {
                if (activeFilter === 'failed') return line.includes('Failed password') || line.includes('Invalid user');
                if (activeFilter === 'accepted') return line.includes('Accepted ');
                if (activeFilter === 'sudo') return line.includes('sudo:');
            }
            return true;
        }

        function classifyLineColor(line) {
            if (activeTab === 'access') {
                if (/" 404 /.test(line)) return 'text-amber-300/90';
                if (/" (401|403|405|500) /.test(line)) return 'text-rose-300';
                if (/"POST /.test(line)) return 'text-sky-300';
                const m = line.match(/" 200 (\d+) /);
                if (m && parseInt(m[1], 10) >= 1000000) return 'text-cyan-300 font-semibold';
                return 'text-slate-300';
            }
            if (line.includes('Accepted password')) return 'text-amber-300 font-semibold';
            if (line.includes('Accepted publickey')) return 'text-emerald-300';
            if (line.includes('Failed password') || line.includes('Invalid user')) return 'text-rose-300/90';
            if (line.includes('sudo:')) return 'text-cyan-300';
            return 'text-slate-300';
        }

        function renderActiveLogs() {
            const source = activeTab === 'access' ? ACCESS_LOGS : AUTH_LOGS;
            const query = (document.getElementById('log-search-input')?.value || '').trim().toLowerCase();
            const container = document.getElementById('log-lines-container');
            const counter = document.getElementById('visible-line-count');

            const filtered = [];
            source.forEach((line, idx) => {
                if (!matchesQuickFilter(line)) return;
                if (query && !line.toLowerCase().includes(query)) return;
                filtered.push({ num: idx + 1, text: line });
            });

            if (counter) counter.textContent = `${filtered.length} / ${source.length}`;

            if (filtered.length === 0) {
                container.innerHTML = '<div class="py-10 text-center text-slate-500">Seçilen filtre veya arama kriterine uyan log kaydı bulunamadı.</div>';
                return;
            }

            container.innerHTML = filtered.map(item => `
                <div class="py-1.5 px-2 hover:bg-slate-900/70 rounded flex items-start gap-3 transition-colors">
                    <span class="text-slate-600 select-none w-8 text-right shrink-0">${item.num}</span>
                    <span class="${classifyLineColor(item.text)} whitespace-pre-wrap break-all">${escapeHtml(item.text)}</span>
                </div>
            `).join('');
        }

        function decodeBase64Input() {
            const raw = (document.getElementById('b64-input')?.value || '').trim();
            const out = document.getElementById('b64-output');
            if (!out) return;
            if (!raw) {
                out.className = 'w-full min-h-[38px] px-3 py-2.5 rounded-lg bg-slate-950 border border-slate-800 text-slate-500 break-all';
                out.textContent = '// Önce bir Base64 metni girin.';
                return;
            }
            try {
                const binary = atob(raw);
                const bytes = Uint8Array.from(binary, c => c.charCodeAt(0));
                const decoded = new TextDecoder('utf-8').decode(bytes);
                out.className = 'w-full min-h-[38px] px-3 py-2.5 rounded-lg bg-emerald-950/30 border border-emerald-700/70 text-emerald-300 font-semibold break-all';
                out.textContent = decoded;
            } catch (err) {
                out.className = 'w-full min-h-[38px] px-3 py-2.5 rounded-lg bg-rose-950/30 border border-rose-700/70 text-rose-300 break-all';
                out.textContent = 'Geçersiz Base64 dizgisi! Lütfen yalnızca kodlanmış metni yapıştırın.';
            }
        }

        renderFilterPills();
        renderActiveLogs();
    </script>

</body>
</html>
