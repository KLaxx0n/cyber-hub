<?php
$title = 'Etkinlikler & CTF Takvimi - NÖHÜ Siber Güvenlik';
$isLeader = !empty($current_user) && UserModel::isTeamLeader($current_user);
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Header Section -->
    <div class="cyber-card p-6 md:p-8 mb-8 border border-emerald-500/40 rounded-xl bg-gradient-to-r from-emerald-950/20 via-slate-900/40 to-slate-900/60 shadow-lg relative overflow-hidden">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative z-10">
            <div>
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-md bg-emerald-950/90 border border-emerald-600 text-emerald-300 text-xs font-mono mb-3">
                    <i class="fa-regular fa-calendar-days text-emerald-400"></i>
                    <span>NÖHÜ TOPLULUK ETKİNLİK &amp; CTF RADARI</span>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-white tracking-tight flex items-center gap-3">
                    Siber Güvenlik &amp; NÖHÜ Etkinlik Takvimi
                </h1>
                <p class="text-xs md:text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
                    NÖHÜ Siber Güvenlik Kulübü bünyesinde düzenlenen workshoplar, CTF turnuvaları ve Niğde Ömer Halisdemir Üniversitesi (<span class="text-emerald-300 font-mono">ohu.edu.tr</span>) resmi etkinlik takvimini buradan takip edebilirsiniz.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                <?php if ($isLeader): ?>
                <button onclick="document.getElementById('addEventModal').classList.toggle('hidden')" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-mono flex items-center space-x-2 transition-all shadow-md">
                    <i class="fa-solid fa-plus"></i>
                    <span>Yeni Etkinlik Ekle</span>
                </button>
                <?php endif; ?>
                <a href="<?= e(url_for('leaderboard')) ?>" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs font-mono flex items-center space-x-2 transition-colors">
                    <i class="fa-solid fa-trophy text-amber-400"></i>
                    <span>Sıralama</span>
                </a>
            </div>
        </div>
    </div>

    <?php if ($isLeader): ?>
    <!-- Add Event Form -->
    <div id="addEventModal" class="hidden mb-8 cyber-card p-6 border border-emerald-500/50 rounded-xl bg-slate-950/90 shadow-2xl">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-800">
            <h3 class="text-sm font-bold text-emerald-300 font-mono flex items-center gap-2">
                <i class="fa-solid fa-calendar-plus"></i> Yeni Topluluk Etkinliği / CTF Tanımla
            </h3>
            <button onclick="document.getElementById('addEventModal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form action="<?= e(url_for('admin_add_event')) ?>" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs font-mono">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="md:col-span-2">
                <label class="block text-slate-300 mb-1">Etkinlik Başlığı *</label>
                <input type="text" name="title" required placeholder="Örn: TEKNOFEST 2026 Siber Savunma Kampı" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-slate-300 mb-1">Kategori / Tür *</label>
                <select name="event_type" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
                    <option value="CTF">🚩 Canlı CTF Yarışması</option>
                    <option value="Workshop">🛠️ Uygulamalı Workshop</option>
                    <option value="Seminer">🎤 Uzman Semineri / Konferans</option>
                    <option value="Yarışma">🏆 Harici Yarışma / Hackathon</option>
                    <option value="Kongre">🎓 Kongre / Sempozyum</option>
                    <option value="Spor">🏅 Spor / Kampüs Aktivitesi</option>
                    <option value="Etkinlik">📌 Üniversite Etkinliği</option>
                    <option value="Konferans">🎙️ Konferans</option>
                    <option value="Çalıştay">🧩 Çalıştay</option>
                </select>
            </div>
            <div>
                <label class="block text-slate-300 mb-1">Başlangıç Tarih &amp; Saat *</label>
                <input type="datetime-local" name="event_date" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-slate-300 mb-1">Bitiş Tarih &amp; Saat (İsteğe Bağlı)</label>
                <input type="datetime-local" name="end_date" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-slate-300 mb-1">Düzenleyen Kurum / Kulüp</label>
                <input type="text" name="organizer" placeholder="Örn: NÖHÜ Siber Güvenlik Kulübü" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-slate-300 mb-1">Konum / Platform</label>
                <input type="text" name="location" placeholder="Örn: Lab 301 veya Çevrimiçi Discord" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-slate-300 mb-1">Kayıt / Detay Linki (İsteğe Bağlı)</label>
                <input type="url" name="external_link" placeholder="https://..." class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
            </div>
            <div class="md:col-span-2">
                <label class="block text-slate-300 mb-1">Etkinlik Açıklaması *</label>
                <textarea name="description" rows="3" required placeholder="Etkinliğin detayları, katılım şartları ve kazanımları..." class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-emerald-500"></textarea>
            </div>
            <div class="md:col-span-2 flex justify-end gap-3 pt-2">
                <button type="button" onclick="document.getElementById('addEventModal').classList.add('hidden')" class="px-4 py-2 rounded-lg bg-slate-800 text-slate-300 hover:bg-slate-700">İptal</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold transition-all shadow-md">Etkinliği Yayınla</button>
            </div>
        </form>
    </div>

    <!-- Edit Event Modal -->
    <div id="editEventModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 backdrop-blur-sm p-4 hidden">
        <div class="cyber-card p-6 border border-emerald-500/50 rounded-xl bg-slate-950 max-w-2xl w-full shadow-2xl relative max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-800">
                <h3 class="text-sm font-bold text-emerald-300 font-mono flex items-center gap-2">
                    <i class="fa-solid fa-pen-to-square"></i> Etkinliği Düzenle
                </h3>
                <button type="button" onclick="closeEditEventModal()" class="text-slate-400 hover:text-white text-base">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form id="editEventForm" action="" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs font-mono">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="md:col-span-2">
                    <label class="block text-slate-300 mb-1">Etkinlik Başlığı *</label>
                    <input type="text" id="edit_title" name="title" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Kategori / Tür *</label>
                    <select id="edit_event_type" name="event_type" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
                        <option value="CTF">🚩 Canlı CTF Yarışması</option>
                        <option value="Workshop">🛠️ Uygulamalı Workshop</option>
                        <option value="Seminer">🎤 Uzman Semineri / Konferans</option>
                        <option value="Yarışma">🏆 Harici Yarışma / Hackathon</option>
                        <option value="Kongre">🎓 Kongre / Sempozyum</option>
                        <option value="Spor">🏅 Spor / Kampüs Aktivitesi</option>
                        <option value="Etkinlik">📌 Üniversite Etkinliği</option>
                        <option value="Konferans">🎙️ Konferans</option>
                        <option value="Çalıştay">🧩 Çalıştay</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Başlangıç Tarih &amp; Saat *</label>
                    <input type="datetime-local" id="edit_event_date" name="event_date" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Bitiş Tarih &amp; Saat (İsteğe Bağlı)</label>
                    <input type="datetime-local" id="edit_end_date" name="end_date" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Düzenleyen Kurum / Kulüp</label>
                    <input type="text" id="edit_organizer" name="organizer" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Konum / Platform</label>
                    <input type="text" id="edit_location" name="location" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Kayıt / Detay Linki (İsteğe Bağlı)</label>
                    <input type="url" id="edit_external_link" name="external_link" class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-slate-300 mb-1">Etkinlik Açıklaması *</label>
                    <textarea id="edit_description" name="description" rows="3" required class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white focus:outline-none focus:border-emerald-500"></textarea>
                </div>
                <div class="md:col-span-2 flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeEditEventModal()" class="px-4 py-2 rounded-lg bg-slate-800 text-slate-300 hover:bg-slate-700">İptal</button>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold transition-all shadow-md">Değişiklikleri Kaydet</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Next Urgent Event Countdown Widget -->
    <?php if (!empty($countdown_event)): ?>
    <?php $nextEv = $countdown_event; ?>
    <div class="mb-10 p-6 md:p-8 rounded-2xl bg-gradient-to-r from-emerald-950/40 via-slate-900 to-cyan-950/30 border border-emerald-500/40 shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 opacity-10 text-emerald-400 text-9xl pointer-events-none">
            <i class="fa-solid fa-flag-checkered"></i>
        </div>
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 relative z-10">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[11px] font-mono font-bold uppercase tracking-wider border <?= e(EventModel::badgeColor((string)$nextEv['event_type'])) ?>">
                    <i class="fa-solid fa-bolt"></i> En Yakın Etkinlik: <?= e($nextEv['event_type']) ?>
                </span>
                <h2 class="text-xl md:text-2xl font-bold text-white mt-2"><?= e($nextEv['title']) ?></h2>
                <p class="text-xs md:text-sm text-slate-300 mt-1 leading-relaxed"><?= e($nextEv['description']) ?></p>
                <div class="flex flex-wrap items-center gap-4 text-xs font-mono text-slate-400 mt-3">
                    <span class="flex items-center gap-1.5">
                        <i class="fa-regular fa-clock text-emerald-400"></i>
                        <?php if (!empty($nextEv['end_date'])): ?>
                            <?= e(format_dt($nextEv['event_date'], 'd.m.Y')) ?> – <?= e(format_dt($nextEv['end_date'], 'd.m.Y')) ?>
                        <?php else: ?>
                            <?= e(format_dt($nextEv['event_date'], 'd.m.Y - H:i')) ?>
                        <?php endif; ?>
                    </span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-location-dot text-rose-400"></i><?= e($nextEv['location']) ?></span>
                    <?php if (!empty($nextEv['organizer'])): ?>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-building-columns text-cyan-400"></i><?= e($nextEv['organizer']) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($nextEv['external_link'])): ?>
                    <a href="<?= e($nextEv['external_link']) ?>" target="_blank" rel="noopener noreferrer" class="text-cyan-400 hover:underline flex items-center gap-1">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Detay &amp; Kayıt
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 bg-slate-950/80 p-3.5 sm:p-4 rounded-xl border border-slate-800 shadow-inner text-center font-mono shrink-0" id="countdownContainer" data-target="<?= e(format_iso($nextEv['event_date'])) ?>">
                <div class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-800 min-w-[55px]">
                    <span class="text-xl sm:text-2xl font-bold text-emerald-400" id="cd-days">--</span>
                    <span class="block text-[9px] uppercase tracking-wider text-slate-500">Gün</span>
                </div>
                <span class="text-slate-600 font-bold">:</span>
                <div class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-800 min-w-[55px]">
                    <span class="text-xl sm:text-2xl font-bold text-emerald-400" id="cd-hours">--</span>
                    <span class="block text-[9px] uppercase tracking-wider text-slate-500">Saat</span>
                </div>
                <span class="text-slate-600 font-bold">:</span>
                <div class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-800 min-w-[55px]">
                    <span class="text-xl sm:text-2xl font-bold text-emerald-400" id="cd-mins">--</span>
                    <span class="block text-[9px] uppercase tracking-wider text-slate-500">Dk</span>
                </div>
                <span class="text-slate-600 font-bold">:</span>
                <div class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-800 min-w-[55px]">
                    <span class="text-xl sm:text-2xl font-bold text-cyan-400" id="cd-secs">--</span>
                    <span class="block text-[9px] uppercase tracking-wider text-slate-500">Sn</span>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Upcoming Events Grid -->
    <div class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-bold text-white font-mono flex items-center gap-2">
                <i class="fa-solid fa-radar text-emerald-400"></i> Yaklaşan &amp; Devam Eden Etkinlikler
                <span class="text-xs font-normal text-slate-400">(<?= count($upcoming_events) ?>)</span>
            </h2>
        </div>

        <?php if (!empty($upcoming_events)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($upcoming_events as $ev): ?>
            <?php
                $ongoing = EventModel::isOngoing($ev);
                $hm = format_dt($ev['event_date'], 'H:i');
            ?>
            <div class="cyber-card p-6 border border-slate-800 hover:border-emerald-500/50 rounded-xl transition-all shadow-md flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2.5 py-0.5 rounded text-[11px] font-mono font-bold uppercase tracking-wider border <?= e(EventModel::badgeColor((string)$ev['event_type'])) ?>">
                                <?= e($ev['event_type']) ?>
                            </span>
                            <?php if ($ongoing): ?>
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-semibold border border-emerald-500/60 bg-emerald-950/80 text-emerald-300 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>Devam Ediyor
                            </span>
                            <?php endif; ?>
                        </div>
                        <?php if ($isLeader): ?>
                        <div class="flex items-center gap-2">
                            <button type="button"
                                    data-event-id="<?= (int)$ev['id'] ?>"
                                    data-title="<?= e($ev['title']) ?>"
                                    data-type="<?= e($ev['event_type']) ?>"
                                    data-date="<?= e(format_dt($ev['event_date'], 'Y-m-d\TH:i')) ?>"
                                    data-end-date="<?= !empty($ev['end_date']) ? e(format_dt($ev['end_date'], 'Y-m-d\TH:i')) : '' ?>"
                                    data-organizer="<?= e($ev['organizer'] ?? '') ?>"
                                    data-location="<?= e($ev['location'] ?? '') ?>"
                                    data-link="<?= e($ev['external_link'] ?? '') ?>"
                                    data-desc="<?= e($ev['description'] ?? '') ?>"
                                    onclick="openEditModalFromButton(this)"
                                    class="text-slate-400 hover:text-emerald-400 text-xs transition-colors p-1"
                                    title="Etkinliği Düzenle">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <form action="<?= e(url_for('admin_delete_event', ['event_id' => (int)$ev['id']])) ?>" method="POST" onsubmit="return confirm('Bu etkinliği silmek istiyor musunuz?');" class="inline">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <button type="submit" class="text-slate-500 hover:text-red-400 text-xs transition-colors p-1" title="Etkinliği Sil">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                    <h3 class="text-base font-bold text-white group-hover:text-emerald-300 transition-colors"><?= e($ev['title']) ?></h3>
                    <p class="text-xs text-slate-300 mt-2 leading-relaxed"><?= e($ev['description']) ?></p>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-800/80 text-xs font-mono space-y-1.5 text-slate-400">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-slate-500 shrink-0"><i class="fa-regular fa-clock mr-1 text-slate-400"></i>Tarih:</span>
                        <span class="text-slate-200 font-semibold text-right">
                            <?php if (!empty($ev['end_date'])): ?>
                                <?= e(format_dt($ev['event_date'], 'd.m.Y')) ?> – <?= e(format_dt($ev['end_date'], 'd.m.Y')) ?><?= !in_array($hm, ['00:00', '09:00'], true) ? ' (' . e($hm) . ')' : '' ?>
                            <?php else: ?>
                                <?= e(format_dt($ev['event_date'], 'd.m.Y H:i')) ?>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-slate-500 shrink-0"><i class="fa-solid fa-location-dot mr-1 text-slate-400"></i>Yer:</span>
                        <span class="text-slate-300 text-right"><?= e($ev['location']) ?></span>
                    </div>
                    <?php if (!empty($ev['organizer'])): ?>
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-slate-500 shrink-0"><i class="fa-solid fa-building-columns mr-1 text-slate-400"></i>Kurum:</span>
                        <span class="text-slate-300 text-right"><?= e($ev['organizer']) ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($ev['external_link'])): ?>
                    <div class="pt-2">
                        <a href="<?= e($ev['external_link']) ?>" target="_blank" rel="noopener noreferrer" class="w-full text-center py-2 px-3 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs font-mono flex items-center justify-center gap-1.5 transition-all shadow-md">
                            <span><?= in_array($ev['event_type'], ['CTF', 'Yarışma'], true) ? 'Kayıt Ol & Yarışmaya Katıl' : 'Etkinlik Detayı & Kayıt' ?></span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="cyber-card p-10 text-center border-slate-800 rounded-xl text-slate-400 font-mono text-sm">
            <i class="fa-solid fa-calendar-xmark text-3xl mb-3 text-slate-600"></i>
            <p>Şu anda planlanmış aktif bir etkinlik bulunmamaktadır.</p>
        </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($past_events)): ?>
    <div class="mt-12 pt-8 border-t border-slate-800">
        <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider font-mono mb-4 flex items-center gap-2">
            <i class="fa-solid fa-clock-rotate-left"></i> Tamamlanan Geçmiş Etkinlikler
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs font-mono">
            <?php foreach ($past_events as $ev): ?>
            <div class="p-4 rounded-lg bg-slate-950/60 border border-slate-800/80 text-slate-400">
                <div class="flex items-center justify-between text-[11px] mb-1">
                    <span class="text-slate-500"><?= e($ev['event_type']) ?></span>
                    <div class="flex items-center gap-2">
                        <span><?= e(format_dt($ev['event_date'], 'd.m.Y')) ?></span>
                        <?php if ($isLeader): ?>
                        <button type="button"
                                data-event-id="<?= (int)$ev['id'] ?>"
                                data-title="<?= e($ev['title']) ?>"
                                data-type="<?= e($ev['event_type']) ?>"
                                data-date="<?= e(format_dt($ev['event_date'], 'Y-m-d\TH:i')) ?>"
                                data-end-date="<?= !empty($ev['end_date']) ? e(format_dt($ev['end_date'], 'Y-m-d\TH:i')) : '' ?>"
                                data-organizer="<?= e($ev['organizer'] ?? '') ?>"
                                data-location="<?= e($ev['location'] ?? '') ?>"
                                data-link="<?= e($ev['external_link'] ?? '') ?>"
                                data-desc="<?= e($ev['description'] ?? '') ?>"
                                onclick="openEditModalFromButton(this)"
                                class="text-slate-500 hover:text-emerald-400 text-xs transition-colors p-0.5"
                                title="Etkinliği Düzenle">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                        <form action="<?= e(url_for('admin_delete_event', ['event_id' => (int)$ev['id']])) ?>" method="POST" onsubmit="return confirm('Bu etkinliği silmek istiyor musunuz?');" class="inline">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <button type="submit" class="text-slate-600 hover:text-red-400 text-xs transition-colors p-0.5" title="Etkinliği Sil">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="font-semibold text-slate-300"><?= e($ev['title']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('countdownContainer');
        if (!container) return;
        const targetDate = new Date(container.getAttribute('data-target')).getTime();

        function updateCountdown() {
            const now = new Date().getTime();
            const diff = targetDate - now;
            if (diff <= 0) {
                document.getElementById('cd-days').textContent = '00';
                document.getElementById('cd-hours').textContent = '00';
                document.getElementById('cd-mins').textContent = '00';
                document.getElementById('cd-secs').textContent = '00';
                return;
            }
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const mins = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const secs = Math.floor((diff % (1000 * 60)) / 1000);
            document.getElementById('cd-days').textContent = String(days).padStart(2, '0');
            document.getElementById('cd-hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('cd-mins').textContent = String(mins).padStart(2, '0');
            document.getElementById('cd-secs').textContent = String(secs).padStart(2, '0');
        }
        updateCountdown();
        setInterval(updateCountdown, 1000);
    });

    function openEditModalFromButton(btn) {
        const id = btn.getAttribute('data-event-id');
        const form = document.getElementById('editEventForm');
        if (form) form.action = `/admin/event/edit/${id}`;
        const setVal = (elId, val) => { const el = document.getElementById(elId); if (el) el.value = val; };
        setVal('edit_title', btn.getAttribute('data-title') || '');
        setVal('edit_event_type', btn.getAttribute('data-type') || 'CTF');
        setVal('edit_event_date', btn.getAttribute('data-date') || '');
        setVal('edit_end_date', btn.getAttribute('data-end-date') || '');
        setVal('edit_organizer', btn.getAttribute('data-organizer') || '');
        setVal('edit_location', btn.getAttribute('data-location') || '');
        setVal('edit_external_link', btn.getAttribute('data-link') || '');
        setVal('edit_description', btn.getAttribute('data-desc') || '');
        const modal = document.getElementById('editEventModal');
        if (modal) modal.classList.remove('hidden');
    }

    function closeEditEventModal() {
        const modal = document.getElementById('editEventModal');
        if (modal) modal.classList.add('hidden');
    }

    window.addEventListener('click', function(e) {
        const editModal = document.getElementById('editEventModal');
        if (editModal && e.target === editModal) closeEditEventModal();
    });
</script>
