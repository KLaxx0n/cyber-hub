<?php
$title = 'Öğrenci Paneli - NÖHÜ Siber Güvenlik Platformu';
$isSuperadmin = UserModel::isSuperadmin($user);
$isTeamLeader = UserModel::isTeamLeader($user);
$isUnregistered = UserModel::isUnregistered($user);
$initialChar = mb_strtoupper(mb_substr((string)$user['username'], 0, 1, 'UTF-8'), 'UTF-8');
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Top Profile Header -->
    <div class="cyber-card p-6 md:p-8 mb-8 border border-slate-800/80 rounded-xl shadow-md">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center space-x-5 text-center md:text-left">
                <div class="w-16 h-16 rounded-lg bg-blue-600 flex items-center justify-center text-white text-2xl font-bold shadow-sm">
                    <?= e($initialChar) ?>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2 justify-center md:justify-start">
                        <h1 class="text-xl font-bold text-white"><?= e($user['username']) ?></h1>
                        <span class="px-2 py-0.5 rounded bg-emerald-950 border border-emerald-800 text-emerald-400 text-xs font-mono">
                            <i class="fa-solid fa-check mr-1"></i>Onaylı Hesap
                        </span>

                        <?php if ($isSuperadmin): ?>
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-950/90 border border-amber-500 text-amber-300 font-mono text-xs font-bold flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-crown text-[11px] text-amber-400"></i>Süper Yönetici (Root)
                        </span>
                        <?php elseif ($isTeamLeader): ?>
                        <span class="px-2.5 py-0.5 rounded-full bg-sky-950/90 border border-sky-600 text-sky-300 font-mono text-xs font-semibold flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-user-shield text-[11px] text-sky-400"></i>Takım Lideri
                        </span>
                        <?php elseif ($isUnregistered): ?>
                        <span class="px-2.5 py-0.5 rounded bg-orange-950/90 border border-orange-600 text-orange-300 text-xs font-mono font-semibold flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-user-clock text-[11px] text-orange-400"></i>Kayıtsız
                        </span>
                        <?php else: ?>
                        <span class="px-2.5 py-0.5 rounded bg-slate-900 border border-slate-700 text-slate-400 text-xs font-mono">
                            <i class="fa-solid fa-user-graduate text-[10px] mr-1"></i>Öğrenci
                        </span>
                        <?php endif; ?>

                        <?php if (($user['assigned_team'] ?? '') === 'red_team'): ?>
                        <span class="px-2.5 py-0.5 rounded bg-red-950/90 border border-red-700 text-red-400 text-xs font-mono font-semibold flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-crosshairs text-[11px]"></i>Red Team (Saldırı)
                        </span>
                        <?php elseif (($user['assigned_team'] ?? '') === 'blue_team'): ?>
                        <span class="px-2.5 py-0.5 rounded bg-blue-950/90 border border-blue-700 text-blue-400 text-xs font-mono font-semibold flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-shield-halved text-[11px]"></i>Blue Team (Savunma)
                        </span>
                        <?php elseif (($user['assigned_team'] ?? '') === 'purple_team'): ?>
                        <span class="px-2.5 py-0.5 rounded bg-purple-950/90 border border-purple-700 text-purple-400 text-xs font-mono font-semibold flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-bolt text-[11px]"></i>Purple Team (Karma)
                        </span>
                        <?php else: ?>
                        <span class="px-2.5 py-0.5 rounded bg-slate-900 border border-slate-700 text-slate-400 text-xs font-mono flex items-center gap-1.5">
                            <i class="fa-regular fa-clock text-[11px]"></i>Takım: Lider Ataması Bekleniyor
                        </span>
                        <?php endif; ?>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 mt-2 justify-center md:justify-start">
                        <p class="text-xs text-slate-400 font-mono"><?= e($user['email']) ?> &bull; Kayıt: <?= e(format_dt($user['created_at'] ?? null, 'd.m.Y')) ?></p>
                        <a href="#security-settings" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded bg-slate-900 hover:bg-slate-800 border border-slate-700 hover:border-slate-600 text-xs text-amber-400 font-mono transition-colors">
                            <i class="fa-solid fa-key text-[10px]"></i>
                            <span>Şifre &amp; Güvenlik</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-4 text-center">
                <div class="p-3 px-5 rounded-lg bg-slate-950 border border-slate-800">
                    <div class="text-[11px] text-slate-400 uppercase font-mono">Toplam Puan</div>
                    <div class="text-xl font-bold text-blue-400 font-mono"><?= (int)$user['score'] ?> P</div>
                </div>
                <div class="p-3 px-5 rounded-lg bg-slate-950 border border-slate-800">
                    <div class="text-[11px] text-slate-400 uppercase font-mono">Genel Sıralama</div>
                    <div class="text-xl font-bold text-amber-400 font-mono">#<?= (int)$rank ?></div>
                </div>
                <div class="p-3 px-5 rounded-lg bg-slate-950 border border-slate-800">
                    <div class="text-[11px] text-slate-400 uppercase font-mono">Çözülen Lab</div>
                    <div class="text-xl font-bold text-emerald-400 font-mono"><?= count($completed_progress) ?></div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($isUnregistered): ?>
    <div class="cyber-card p-5 mb-8 border border-orange-500/60 rounded-xl bg-gradient-to-r from-orange-950/40 via-slate-900/60 to-slate-900/60 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-lg">
        <div class="flex items-start sm:items-center space-x-3.5">
            <div class="w-11 h-11 rounded-lg bg-orange-950 border border-orange-600 text-orange-400 flex items-center justify-center text-xl flex-shrink-0 shadow-md">
                <i class="fa-solid fa-user-clock animate-pulse"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-white flex flex-wrap items-center gap-2">
                    <span>Hesabınız "Kayıtsız" Rolünde — Yönetici Onayı Bekleniyor</span>
                    <span class="text-[10px] px-2 py-0.5 rounded bg-orange-950 border border-orange-600 text-orange-300 font-mono font-bold">Kısıtlı Erişim</span>
                </h3>
                <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                    Site sayfalarını, etkinlik takvimini ve liderlik tablosunu görüntüleyebilirsiniz; ancak <strong>laboratuvar ve ders içeriklerine erişebilmek</strong> için yöneticinin kaydınızı <strong>Öğrenci</strong> rolüne onaylaması gerekmektedir. Tüm ders ve laboratuvar içerikleri onay sürecinde kilitli kalacaktır.
                </p>
            </div>
        </div>
        <a href="<?= e(url_for('events_page')) ?>" class="px-4 py-2 rounded-lg bg-orange-950/80 hover:bg-orange-900 border border-orange-600/80 text-orange-200 font-bold text-xs font-mono flex items-center space-x-2 transition-all shrink-0">
            <i class="fa-regular fa-calendar-days"></i>
            <span>Etkinliklere Göz At</span>
        </a>
    </div>
    <?php endif; ?>

    <!-- Badges -->
    <div class="cyber-card p-6 mb-8 border border-slate-800 rounded-xl shadow-md">
        <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-800">
            <h3 class="text-sm font-bold text-white font-mono flex items-center gap-2">
                <i class="fa-solid fa-medal text-amber-400"></i> KAZANILAN BAŞARIM ROZETLERİ (BADGES)
                <span class="text-xs text-slate-400 font-normal">(<?= count($earned_badges) ?>)</span>
            </h3>
            <span class="text-xs font-mono text-slate-500">Operasyonel Başarılar</span>
        </div>

        <?php if (!empty($earned_badges)): ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
            <?php foreach ($earned_badges as $b): ?>
            <div class="p-3 rounded-xl border <?= e($b['class']) ?> flex flex-col items-center text-center transition-all hover:scale-105 shadow-sm group relative cursor-pointer" title="<?= e($b['description']) ?>">
                <div class="w-9 h-9 rounded-full bg-slate-950/70 border border-white/10 flex items-center justify-center text-base mb-2">
                    <i class="<?= e($b['icon']) ?>"></i>
                </div>
                <span class="font-bold text-xs font-mono"><?= e($b['name']) ?></span>
                <span class="text-[9px] text-slate-400 mt-1 line-clamp-2 leading-tight"><?= e($b['description']) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-6 text-slate-500 font-mono text-xs">
            <i class="fa-solid fa-award text-3xl mb-2 text-slate-700 block"></i>
            Henüz rozet kazanılmadı. Bir lab tamamlayarak veya 2FA aktifleştirerek ilk rozetinizi açabilirsiniz!
        </div>
        <?php endif; ?>
    </div>

    <!-- Leader / SuperAdmin Control Quick Banner -->
    <?php if ($isSuperadmin): ?>
    <div class="cyber-card p-5 mb-8 border border-amber-500/50 rounded-xl bg-gradient-to-r from-amber-950/30 via-slate-900/50 to-slate-900/60 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-lg">
        <div class="flex items-center space-x-3.5">
            <div class="w-11 h-11 rounded-lg bg-amber-950 border border-amber-600 text-amber-400 flex items-center justify-center text-xl flex-shrink-0 shadow-md">
                <i class="fa-solid fa-crown"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    Süper Yönetici (Root) Yetkisi
                    <span class="text-[10px] px-2 py-0.5 rounded bg-amber-950 border border-amber-600 text-amber-300 font-mono font-bold">Tam Yetki</span>
                </h3>
                <p class="text-xs text-slate-300 mt-0.5">
                    Platformun en üst yöneticisisiniz. Takım liderleri atayabilir, öğrencileri Red/Blue Team'e yerleştirebilir, skor düzenleyebilir veya hesapları yönetebilirsiniz.
                </p>
            </div>
        </div>
        <a href="<?= e(url_for('admin_panel')) ?>" class="px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs font-mono flex items-center space-x-2 transition-all shadow-md flex-shrink-0">
            <i class="fa-solid fa-crown"></i>
            <span>Süper Yönetici Paneline Git &rarr;</span>
        </a>
    </div>
    <?php elseif ($isTeamLeader): ?>
    <div class="cyber-card p-5 mb-8 border border-sky-500/40 rounded-xl bg-gradient-to-r from-sky-950/30 to-slate-900/40 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-md">
        <div class="flex items-center space-x-3.5">
            <div class="w-10 h-10 rounded-lg bg-sky-950 border border-sky-700 text-sky-400 flex items-center justify-center text-lg flex-shrink-0 shadow-sm">
                <i class="fa-solid fa-user-shield"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    Takım Lideri Yetkisi
                    <span class="text-[10px] px-2 py-0.5 rounded bg-sky-950 border border-sky-700 text-sky-300 font-mono">Takım Koordinasyonu</span>
                </h3>
                <p class="text-xs text-slate-300 mt-0.5">
                    Öğrencileri <strong>Red Team</strong> veya <strong>Blue Team</strong> gruplarına atayabilir ve hesap aktivasyonlarını onaylayabilirsiniz.
                </p>
            </div>
        </div>
        <a href="<?= e(url_for('admin_panel')) ?>" class="px-4 py-2 rounded-lg bg-sky-600 hover:bg-sky-500 text-white font-bold text-xs font-mono flex items-center space-x-2 transition-all shadow-md flex-shrink-0">
            <i class="fa-solid fa-users-gear"></i>
            <span>Lider Paneline Git &rarr;</span>
        </a>
    </div>
    <?php endif; ?>

    <!-- Progress & Competence Tracks -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="cyber-card p-6 border-slate-800 rounded-xl">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-lg bg-red-950 border border-red-800/80 flex items-center justify-center text-red-400 text-sm">
                        <i class="fa-solid fa-crosshairs"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white">Red Team İlerlemesi</h3>
                        <p class="text-[11px] text-slate-400">Ofansif Güvenlik &amp; Zafiyet Analizi</p>
                    </div>
                </div>
                <span class="text-xs font-bold font-mono text-red-400"><?= (int)$completed_red ?>/<?= (int)$total_red ?> (%<?= (int)$red_percent ?>)</span>
            </div>
            <div class="w-full bg-slate-950 rounded-full h-2.5 border border-slate-800 overflow-hidden">
                <div class="bg-red-600 h-2.5 rounded-full transition-all duration-500" style="width: <?= (int)$red_percent ?>%;"></div>
            </div>
            <div class="mt-4 flex justify-end">
                <a href="<?= e(url_for('red_team')) ?>" class="text-xs font-medium text-red-400 hover:text-red-300">
                    Bölümü İncele <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i>
                </a>
            </div>
        </div>

        <div class="cyber-card p-6 border-slate-800 rounded-xl">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-950 border border-blue-800/80 flex items-center justify-center text-blue-400 text-sm">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white">Blue Team İlerlemesi</h3>
                        <p class="text-[11px] text-slate-400">Savunma &amp; Kriminalistika</p>
                    </div>
                </div>
                <span class="text-xs font-bold font-mono text-blue-400"><?= (int)$completed_blue ?>/<?= (int)$total_blue ?> (%<?= (int)$blue_percent ?>)</span>
            </div>
            <div class="w-full bg-slate-950 rounded-full h-2.5 border border-slate-800 overflow-hidden">
                <div class="bg-blue-600 h-2.5 rounded-full transition-all duration-500" style="width: <?= (int)$blue_percent ?>%;"></div>
            </div>
            <div class="mt-4 flex justify-end">
                <a href="<?= e(url_for('blue_team')) ?>" class="text-xs font-medium text-blue-400 hover:text-blue-300">
                    Bölümü İncele <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Completed Labs Table -->
    <div class="cyber-card p-6 border-slate-800 rounded-xl">
        <h3 class="text-sm font-bold text-white mb-4 flex items-center">
            <i class="fa-solid fa-clock-rotate-left text-slate-400 mr-2"></i>Tamamlanan Laboratuvarlar Geçmişi
        </h3>

        <?php if (!empty($completed_progress)): ?>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs font-mono">
                <thead class="border-b border-slate-800 text-slate-400 uppercase bg-slate-950/60">
                    <tr>
                        <th class="py-3 px-4">Laboratuvar Başlığı</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Kazanılan Puan</th>
                        <th class="py-3 px-4">Deneme</th>
                        <th class="py-3 px-4">Tarih</th>
                        <th class="py-3 px-4 text-right">Durum</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    <?php foreach ($completed_progress as $item): ?>
                    <tr class="hover:bg-slate-900/40 transition-colors">
                        <td class="py-3 px-4 font-semibold text-white"><?= e($item['lab_title']) ?></td>
                        <td class="py-3 px-4">
                            <?php if (($item['lab_category'] ?? '') === 'red_team'): ?>
                                <span class="text-red-400 bg-red-950 px-2 py-0.5 rounded border border-red-800">Red Team</span>
                            <?php else: ?>
                                <span class="text-blue-400 bg-blue-950 px-2 py-0.5 rounded border border-blue-800">Blue Team</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-4 font-bold">
                            <span class="text-emerald-400">+<?= (int)$item['earned_points'] ?> P</span>
                            <?php if (!empty($item['speed_bonus']) && (int)$item['speed_bonus'] > 0): ?>
                                <span class="text-[10px] text-amber-300 bg-amber-950/80 px-1.5 py-0.5 rounded border border-amber-700/80 ml-1.5" title="Hız Bonusu: +<?= (int)$item['speed_bonus'] ?> P">⚡ +<?= (int)$item['speed_bonus'] ?></span>
                            <?php endif; ?>
                            <?php if (!empty($item['is_first_blood'])): ?>
                                <span class="text-[10px] text-rose-300 bg-rose-950/80 px-1.5 py-0.5 rounded border border-rose-800 ml-1" title="İlk Kan Bonusu: +50 P">🩸 FB</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-4 text-slate-400"><?= (int)$item['attempts'] ?></td>
                        <td class="py-3 px-4 text-slate-400"><?= e(format_dt($item['completed_at'] ?? null, 'd.m.Y H:i')) ?></td>
                        <td class="py-3 px-4 text-right">
                            <span class="inline-flex items-center text-emerald-400 text-xs font-medium">
                                <i class="fa-solid fa-check mr-1"></i>Çözüldü
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center py-8 text-slate-400 font-mono text-xs border border-dashed border-slate-800 rounded-lg">
            Henüz çözülmüş bir laboratuvarınız bulunmuyor.
        </div>
        <?php endif; ?>
    </div>

    <!-- Account & Security Settings Card -->
    <div id="security-settings" class="cyber-card p-6 md:p-8 mt-8 border border-slate-800 rounded-xl scroll-mt-6 shadow-lg">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-5 border-b border-slate-800">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-lg bg-amber-950/70 border border-amber-600/60 flex items-center justify-center text-amber-400 text-lg">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        Hesap &amp; Şifre Güvenliği
                        <span class="text-[10px] px-2 py-0.5 rounded bg-blue-950/80 border border-blue-800 text-blue-400 font-mono">Kullanıcı Ayarları</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Mevcut şifrenizi değiştirebilir veya unuttuysanız e-posta adresinize sıfırlama kodu talep edebilirsiniz.</p>
                </div>
            </div>
            <div class="text-xs font-mono text-slate-400 flex items-center gap-2 bg-slate-950 px-3 py-1.5 rounded-lg border border-slate-800">
                <i class="fa-solid fa-envelope text-amber-400"></i>
                <span><?= e($user['email']) ?></span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            <!-- 1. Şifre Değiştir -->
            <div class="p-5 rounded-xl bg-slate-950/60 border border-slate-800/80">
                <div class="flex items-center space-x-2 text-white font-bold text-sm mb-1">
                    <i class="fa-solid fa-key text-blue-400"></i>
                    <h4>Şifremi Değiştir</h4>
                </div>
                <p class="text-[11px] text-slate-400 mb-4">
                    Mevcut şifrenizi girerek hesabınız için yeni bir güvenli şifre belirleyebilirsiniz.
                </p>

                <form action="<?= e(url_for('change_password')) ?>" method="POST" class="space-y-3.5">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Mevcut Şifre</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                                <i class="fa-solid fa-lock text-xs"></i>
                            </span>
                            <input type="password" name="current_password" required placeholder="Mevcut şifreniz"
                                class="w-full pl-9 pr-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-xs text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 transition-colors">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Yeni Şifre</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                                <i class="fa-solid fa-shield-cat text-xs"></i>
                            </span>
                            <input type="password" name="new_password" required placeholder="En az 6 karakter (harf + rakam)"
                                class="w-full pl-9 pr-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-xs text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 transition-colors">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Yeni Şifre (Tekrar)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                                <i class="fa-solid fa-shield-cat text-xs"></i>
                            </span>
                            <input type="password" name="confirm_password" required placeholder="Yeni şifrenizi tekrar yazın"
                                class="w-full pl-9 pr-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-xs text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 transition-colors">
                        </div>
                    </div>
                    <div class="pt-2">
                        <button type="submit" class="w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-medium text-xs font-mono transition-colors flex items-center justify-center space-x-2 shadow-sm">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Şifremi Güncelle</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- 2. İki Adımlı Doğrulama (2FA) -->
            <div class="p-5 rounded-xl bg-slate-950/60 border border-slate-800/80 flex flex-col justify-between">
                <div>
                    <div class="flex items-center space-x-2 text-white font-bold text-sm mb-1">
                        <i class="fa-solid fa-shield-halved text-cyan-400"></i>
                        <h4>İki Adımlı Doğrulama (2FA)</h4>
                    </div>
                    <p class="text-[11px] text-slate-400 mb-4">
                        Google Authenticator veya Microsoft Authenticator ile hesabınızı zırhlayın.
                    </p>

                    <?php if (!empty($user['two_factor_enabled'])): ?>
                    <div class="p-3.5 rounded-xl bg-cyan-950/40 border border-cyan-700/60 mb-4">
                        <div class="flex items-center space-x-2 text-cyan-300 font-bold text-xs font-mono mb-1">
                            <i class="fa-solid fa-circle-check text-emerald-400"></i>
                            <span>2FA ZIRHI AKTİF</span>
                        </div>
                        <p class="text-[11px] text-slate-300 leading-relaxed font-mono">
                            Hesabınıza giriş yapılırken şifrenizin yanı sıra telefonunuzdaki tek kullanımlık 6 haneli kod sorgulanır.
                        </p>
                    </div>

                    <form action="<?= e(url_for('two_factor_disable')) ?>" method="POST" class="space-y-3 pt-2" onsubmit="return confirm('2FA korumasını devre dışı bırakmak istediğinize emin misiniz?');">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <div>
                            <label class="block text-[11px] font-mono text-slate-400 mb-1">Onay İçin Şifreniz</label>
                            <input type="password" name="password" required placeholder="Mevcut şifreniz"
                                class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-xs text-white placeholder-slate-500 focus:outline-none focus:border-red-500 font-mono">
                        </div>
                        <button type="submit" class="w-full py-2 rounded-lg bg-red-950 hover:bg-red-900 border border-red-800 text-red-300 font-medium text-xs font-mono transition-colors flex items-center justify-center gap-2">
                            <i class="fa-solid fa-lock-open text-[11px]"></i>
                            <span>2FA'yı Kapat</span>
                        </button>
                    </form>
                    <?php else: ?>
                    <div class="p-3.5 rounded-xl bg-slate-900/60 border border-slate-800 mb-4">
                        <div class="flex items-center space-x-2 text-slate-400 font-bold text-xs font-mono mb-1">
                            <i class="fa-solid fa-shield-xmark text-slate-500"></i>
                            <span>2FA DEVRE DIŞI</span>
                        </div>
                        <p class="text-[11px] text-slate-400 leading-relaxed">
                            Hesabınız yalnızca şifre ile korunmaktadır. Ekstra güvenlik katmanı için Google Authenticator kurulumunu tamamlayın.
                        </p>
                    </div>

                    <div class="pt-2">
                        <a href="<?= e(url_for('two_factor_setup')) ?>" class="w-full py-2.5 rounded-lg bg-cyan-600 hover:bg-cyan-500 text-white font-bold text-xs font-mono transition-all flex items-center justify-center gap-2 shadow-md shadow-cyan-950/60">
                            <i class="fa-solid fa-qrcode"></i>
                            <span>2FA Kurulumunu Başlat &rarr;</span>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 3. Şifremi Unuttum / Sıfırlama -->
            <div class="p-5 rounded-xl bg-slate-950/60 border border-slate-800/80 flex flex-col justify-between">
                <div>
                    <div class="flex items-center space-x-2 text-white font-bold text-sm mb-1">
                        <i class="fa-solid fa-circle-question text-amber-400"></i>
                        <h4>Mevcut Şifremi Hatırlamıyorum</h4>
                    </div>
                    <p class="text-[11px] text-slate-400 mb-4">
                        Eski şifrenizi hatırlamıyorsanız veya unuttuysanız, doğrudan sistemde kayıtlı e-posta adresinize tek kullanımlık <strong>6 haneli güvenlik kodu</strong> gönderebilirsiniz.
                    </p>

                    <div class="p-3.5 rounded-lg bg-amber-950/30 border border-amber-800/50 mb-4">
                        <div class="flex items-start space-x-2.5">
                            <i class="fa-solid fa-triangle-exclamation text-amber-400 text-sm mt-0.5 shrink-0"></i>
                            <div class="text-[11px] text-amber-200/90 leading-relaxed">
                                Kod <strong><?= e($user['email']) ?></strong> adresine iletilecektir. Gönderilen kod <strong>15 dakika</strong> geçerlidir.
                            </div>
                        </div>
                    </div>

                    <div class="space-y-1.5 text-[11px] text-slate-400 font-mono mb-4">
                        <div class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400 text-[10px]"></i><span>En az 6 karakter uzunluk</span></div>
                        <div class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400 text-[10px]"></i><span>En az bir harf (a-z / A-Z)</span></div>
                        <div class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400 text-[10px]"></i><span>En az bir rakam (0-9)</span></div>
                    </div>
                </div>

                <div class="space-y-2 pt-2">
                    <form action="<?= e(url_for('dashboard_forgot_password_request')) ?>" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <button type="submit" class="w-full py-2.5 rounded-lg bg-amber-600 hover:bg-amber-500 text-slate-950 font-bold text-xs font-mono transition-colors flex items-center justify-center space-x-2 shadow-sm">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>E-Postama Sıfırlama Kodu Gönder</span>
                        </button>
                    </form>
                    <a href="<?= e(url_for('verify_reset_code', ['email' => $user['email']])) ?>" class="w-full py-2 rounded-lg bg-slate-900 hover:bg-slate-800 border border-slate-700 text-slate-300 font-medium text-xs font-mono transition-colors flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-key"></i>
                        <span>Zaten Kodum Var, Şifremi Yenile &rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
