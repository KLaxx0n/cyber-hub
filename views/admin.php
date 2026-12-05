<?php
$title = 'Sistem Yönetimi & Lider Paneli - NÖHÜ Siber Güvenlik';
$isCurSuper = UserModel::isSuperadmin($current_user);
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Header Section -->
    <div class="cyber-card p-6 md:p-8 mb-8 border <?= $isCurSuper ? 'border-amber-500/50 bg-gradient-to-r from-amber-950/20 via-slate-900/40 to-slate-900/60' : 'border-blue-500/40' ?> rounded-xl shadow-lg relative overflow-hidden">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative z-10">
            <div>
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-md <?= $isCurSuper ? 'bg-amber-950/90 border border-amber-600 text-amber-300' : 'bg-sky-950/90 border border-sky-600 text-sky-300' ?> text-xs font-mono mb-3">
                    <?php if ($isCurSuper): ?>
                        <i class="fa-solid fa-crown text-amber-400"></i>
                        <span>SÜPER YÖNETİCİ (ROOT) &amp; SİSTEM KOORDİNASYON PANELİ</span>
                    <?php else: ?>
                        <i class="fa-solid fa-user-shield text-sky-400"></i>
                        <span>TAKIM LİDERİ KOORDİNASYON PANELİ</span>
                    <?php endif; ?>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-white tracking-tight flex items-center gap-3">
                    Öğrenci Yönetimi, Rol Yetkileri &amp; Takım Dağılımı
                </h1>
                <p class="text-xs md:text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
                    <?php if ($isCurSuper): ?>
                        Platformun en üst düzey <strong>Süper Yönetici (Root)</strong> yetkisine sahipsiniz. Öğrencileri Red/Blue/Purple takımlarına atayabilir, <strong>Takım Lideri</strong> rolü tanımlayabilir, skor düzenleyebilir veya hesapları yönetebilirsiniz.
                    <?php else: ?>
                        <strong>Takım Lideri</strong> yetkisiyle öğrencileri <strong>Red Team</strong>, <strong>Blue Team</strong> veya <strong>Purple Team</strong> gruplarına atayabilirsiniz. Öğrenci e-posta adresleri ve sistem ayarları liderler için gizlidir.
                    <?php endif; ?>
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="<?= e(url_for('events_page')) ?>" class="px-4 py-2 rounded-lg bg-emerald-950/80 hover:bg-emerald-900 border border-emerald-700 text-emerald-300 text-xs font-mono flex items-center space-x-2 transition-colors">
                    <i class="fa-regular fa-calendar-days"></i>
                    <span>Etkinlikler &amp; CTF</span>
                </a>
                <a href="<?= e(url_for('dashboard')) ?>" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs font-mono flex items-center space-x-2 transition-colors">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Panelim</span>
                </a>
                <a href="<?= e(url_for('leaderboard')) ?>" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-mono flex items-center space-x-2 transition-colors">
                    <i class="fa-solid fa-trophy"></i>
                    <span>Sıralama</span>
                </a>
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-white/10 flex flex-wrap items-center gap-3 text-xs font-mono">
            <span class="text-slate-400 font-semibold">Rol Hiyerarşisi:</span>
            <span class="px-2 py-0.5 rounded bg-amber-950/80 border border-amber-600/80 text-amber-300 flex items-center gap-1">
                <i class="fa-solid fa-crown text-[10px] text-amber-400"></i> Süper Yönetici (Root)
            </span>
            <span class="text-slate-600">&gt;</span>
            <span class="px-2 py-0.5 rounded bg-sky-950/80 border border-sky-600/80 text-sky-300 flex items-center gap-1">
                <i class="fa-solid fa-user-shield text-[10px] text-sky-400"></i> Takım Lideri (Takım İçi Liderlik)
            </span>
            <span class="text-slate-600">&gt;</span>
            <span class="px-2 py-0.5 rounded bg-slate-900 border border-slate-700 text-slate-400 flex items-center gap-1">
                <i class="fa-solid fa-user-graduate text-[10px]"></i> Öğrenci
            </span>
            <span class="text-slate-600">&gt;</span>
            <span class="px-2 py-0.5 rounded bg-orange-950/80 border border-orange-600/80 text-orange-300 flex items-center gap-1">
                <i class="fa-solid fa-user-clock text-[10px] text-orange-400"></i> Kayıtsız (Lab Erişimi Yok)
            </span>
        </div>
    </div>

    <?php if ($unregistered_count > 0 && $isCurSuper): ?>
    <div class="mb-6 p-4 rounded-xl bg-orange-950/60 border border-orange-600/80 shadow-lg flex items-center justify-between gap-4">
        <div class="flex items-center space-x-3 text-orange-200">
            <div class="w-10 h-10 rounded-lg bg-orange-950 border border-orange-700 flex items-center justify-center text-orange-300 text-lg shrink-0">
                <i class="fa-solid fa-user-clock animate-pulse"></i>
            </div>
            <div>
                <div class="font-bold text-sm text-white font-mono flex items-center gap-2">
                    <span>ONAY BEKLEYEN <?= (int)$unregistered_count ?> KAYITSIZ KULLANICI VAR</span>
                    <span class="px-2 py-0.5 rounded text-[10px] bg-orange-600 text-white font-sans uppercase">Yeni Kayıt</span>
                </div>
                <div class="text-xs text-orange-200/80 mt-0.5">Kayıtsız rolündeki kullanıcılar laboratuvarlara erişemez. Aşağıdaki "Sistem Rolü" sütunundan rollerini "Öğrenci" yaparak lab erişimi verebilirsiniz.</div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($suspended_count > 0): ?>
    <div class="mb-6 p-4 rounded-xl bg-red-950/80 border border-red-600/80 shadow-lg flex items-center justify-between gap-4">
        <div class="flex items-center space-x-3 text-red-200">
            <div class="w-10 h-10 rounded-lg bg-red-900 border border-red-700 flex items-center justify-center text-red-300 text-lg shrink-0">
                <i class="fa-solid fa-triangle-exclamation animate-pulse"></i>
            </div>
            <div>
                <div class="font-bold text-sm text-white font-mono flex items-center gap-2">
                    <span>GÜVENLİK ALARMI: <?= (int)$suspended_count ?> HESAP ASKIYA ALINDI</span>
                    <span class="px-2 py-0.5 rounded text-[10px] bg-red-600 text-white font-sans uppercase">Kilitli</span>
                </div>
                <div class="text-xs text-red-300/80 mt-0.5">3 kez üst üste hatalı şifre girişi nedeniyle askıya alınan hesapların kilidini aşağıdaki listeden "Askıyı Kaldır" butonuna basarak açabilirsiniz.</div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Metrics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        <div class="cyber-card p-5 border-slate-800 rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-[11px] font-mono text-slate-400 uppercase tracking-wider">Toplam Kayıtlı</div>
                    <div class="text-2xl font-bold font-mono text-white mt-1"><?= (int)$total_users ?></div>
                </div>
                <div class="w-10 h-10 rounded-lg bg-slate-900 border border-slate-700 text-slate-300 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
            <p class="text-[11px] text-slate-500 mt-2 font-mono"><?= (int)$student_count ?> Öğrenci &bull; <span class="<?= $unregistered_count ? 'text-orange-400 font-semibold' : '' ?>"><?= (int)$unregistered_count ?> Kayıtsız</span></p>
        </div>

        <div class="cyber-card p-5 border-amber-900/50 rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-[11px] font-mono text-amber-400 uppercase tracking-wider">Yetkili Kadro</div>
                    <div class="text-2xl font-bold font-mono text-amber-400 mt-1">
                        <?= (int)$superadmin_count ?> <span class="text-xs text-slate-400 font-normal">Root</span> / <?= (int)$leader_count ?> <span class="text-xs text-slate-400 font-normal">Lider</span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-lg bg-amber-950 border border-amber-700 text-amber-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
            </div>
            <p class="text-[11px] text-slate-500 mt-2 font-mono">Süper Admin ve Takım Liderleri</p>
        </div>

        <div class="cyber-card p-5 border-red-900/50 rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-[11px] font-mono text-red-400 uppercase tracking-wider">Red Team</div>
                    <div class="text-2xl font-bold font-mono text-red-400 mt-1"><?= (int)$red_count ?></div>
                </div>
                <div class="w-10 h-10 rounded-lg bg-red-950 border border-red-800 text-red-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-crosshairs"></i>
                </div>
            </div>
            <p class="text-[11px] text-slate-500 mt-2 font-mono">Ofansif güvenlik grubu</p>
        </div>

        <div class="cyber-card p-5 border-blue-900/50 rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-[11px] font-mono text-blue-400 uppercase tracking-wider">Blue Team</div>
                    <div class="text-2xl font-bold font-mono text-blue-400 mt-1"><?= (int)$blue_count ?></div>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-950 border border-blue-800 text-blue-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-shield"></i>
                </div>
            </div>
            <p class="text-[11px] text-slate-500 mt-2 font-mono">Defansif güvenlik grubu</p>
        </div>

        <div class="cyber-card p-5 <?= $suspended_count > 0 ? 'border-red-700/80 bg-red-950/30' : 'border-slate-800' ?> rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-[11px] font-mono <?= $suspended_count > 0 ? 'text-red-400 font-bold' : 'text-slate-400' ?> uppercase tracking-wider">Askıya Alınan</div>
                    <div class="text-2xl font-bold font-mono <?= $suspended_count > 0 ? 'text-red-400' : 'text-white' ?> mt-1"><?= (int)$suspended_count ?></div>
                </div>
                <div class="w-10 h-10 rounded-lg <?= $suspended_count > 0 ? 'bg-red-950 border border-red-700 text-red-400' : 'bg-slate-900 border border-slate-700 text-slate-400' ?> flex items-center justify-center text-lg">
                    <i class="fa-solid fa-user-lock"></i>
                </div>
            </div>
            <p class="text-[11px] text-slate-500 mt-2 font-mono">3 hatalı şifre girişi</p>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="cyber-card p-4 mb-6 border-slate-800 rounded-xl flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="relative w-full md:w-80">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                <i class="fa-solid fa-magnifying-glass text-xs"></i>
            </span>
            <input type="text" id="userSearchInput" placeholder="<?= $isCurSuper ? 'Kullanıcı adı veya e-posta ara...' : 'Kullanıcı adı ara...' ?>"
                class="w-full pl-9 pr-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-xs text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 transition-colors">
        </div>
        <div class="text-xs font-mono text-slate-400 flex items-center gap-2">
            <i class="fa-solid fa-circle-info text-amber-400"></i>
            <span>Takım atamaları seçim anında kaydedilir. Rol değişiklikleri yalnızca Süper Yönetici tarafından yapılabilir.</span>
        </div>
    </div>

    <!-- Users Table -->
    <div class="cyber-card p-6 border-slate-800 rounded-xl overflow-hidden shadow-md">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs font-mono" id="usersTable">
                <thead class="border-b border-slate-800 text-slate-400 uppercase bg-slate-950/70">
                    <tr>
                        <th class="py-3 px-3 text-center w-12">ID</th>
                        <th class="py-3 px-4">Kullanıcı</th>
                        <?php if ($isCurSuper): ?>
                        <th class="py-3 px-4">E-Posta Adresi</th>
                        <?php else: ?>
                        <th class="py-3 px-4 text-slate-500">E-Posta (Gizli)</th>
                        <?php endif; ?>
                        <th class="py-3 px-3 text-center">Durum</th>
                        <th class="py-3 px-4 text-center">Sistem Rolü</th>
                        <th class="py-3 px-4 text-center">Takım Ataması (Red / Blue / Purple)</th>
                        <th class="py-3 px-3 text-center">Puan / Lab</th>
                        <?php if ($isCurSuper): ?>
                        <th class="py-3 px-4 text-right">Yetkili İşlemleri</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60" id="usersTableBody">
                    <?php foreach ($users as $u): ?>
                    <?php
                        $uid = (int)$u['id'];
                        $uIsSuper = UserModel::isSuperadmin($u);
                        $uIsLeader = UserModel::isTeamLeader($u);
                        $uIsUnreg = UserModel::isUnregistered($u);
                        $uRoleBadge = UserModel::roleBadge($u);
                        $uCompleted = (int)($completed_map[$uid] ?? 0);
                        $uTeam = (string)($u['assigned_team'] ?? 'unassigned');
                        $uRole = (string)($u['role'] ?? 'student');
                    ?>
                    <tr class="hover:bg-slate-900/50 transition-colors user-row">
                        <td class="py-3.5 px-3 text-center text-slate-500">#<?= $uid ?></td>
                        <td class="py-3.5 px-4 font-bold text-white user-name">
                            <div class="flex items-center space-x-2">
                                <span><?= e($u['username']) ?></span>
                                <?php if ((int)$current_user['id'] === $uid): ?>
                                <span class="px-1.5 py-0.5 rounded bg-blue-950 border border-blue-800 text-blue-300 text-[10px]">(Sen)</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-300 user-email">
                            <?php if ($isCurSuper || (int)$current_user['id'] === $uid): ?>
                                <?= e($u['email']) ?>
                            <?php else: ?>
                                <span class="text-slate-500 text-xs flex items-center gap-1.5 font-mono" title="E-posta adresleri Takım Liderlerine gizlidir.">
                                    <i class="fa-solid fa-eye-slash text-slate-600 text-[10px]"></i>
                                    <span class="text-slate-600 tracking-wider">••••••••••••••••</span>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3.5 px-3 text-center">
                            <?php if (!empty($u['is_suspended'])): ?>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] bg-red-950/90 border border-red-700 text-red-400 font-bold animate-pulse" title="<?= (int)($u['failed_login_attempts'] ?: 3) ?> kez hatalı şifre denendi">
                                <i class="fa-solid fa-lock text-[10px] mr-1"></i>Askıda (<?= (int)($u['failed_login_attempts'] ?: 3) ?>/3)
                            </span>
                            <?php elseif (!empty($u['is_verified'])): ?>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] bg-emerald-950 border border-emerald-800 text-emerald-400">
                                <i class="fa-solid fa-check text-[10px] mr-1"></i>Onaylı
                            </span>
                            <?php else: ?>
                            <div class="inline-flex flex-col items-center gap-1">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] bg-amber-950 border border-amber-800 text-amber-400">
                                    <i class="fa-solid fa-clock text-[10px] mr-1"></i>Bekliyor
                                </span>
                                <?php if (!empty($u['verification_code'])): ?>
                                <span class="font-mono text-cyan-300 bg-cyan-950/80 px-1.5 py-0.5 rounded border border-cyan-800 text-[10px]" title="Aktif Doğrulama Kodu">
                                    Kod: <?= e($u['verification_code']) ?>
                                </span>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </td>

                        <!-- Sistem Rolü -->
                        <td class="py-3.5 px-4 text-center">
                            <?php if ($isCurSuper): ?>
                            <form action="<?= e(url_for('admin_set_role', ['user_id' => $uid])) ?>" method="POST" class="inline-block">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <?php
                                    $roleSelectCls = 'bg-slate-900/80 text-slate-400 border-slate-700';
                                    if ($uIsSuper) $roleSelectCls = 'bg-amber-950/80 text-amber-300 border-amber-600';
                                    elseif ($uIsLeader) $roleSelectCls = 'bg-sky-950/80 text-sky-300 border-sky-600';
                                    elseif ($uIsUnreg) $roleSelectCls = 'bg-orange-950/80 text-orange-300 border-orange-600';
                                ?>
                                <select name="role" onchange="this.form.submit()" class="text-xs py-1 px-2.5 rounded-lg border font-mono font-medium focus:outline-none cursor-pointer transition-all <?= $roleSelectCls ?>" title="Rolü değiştirmek için seçiniz">
                                    <option value="unregistered" <?= $uRole === 'unregistered' ? 'selected' : '' ?>>⏳ Kayıtsız</option>
                                    <option value="student" <?= ($uRole === 'student' || $uRole === '') ? 'selected' : '' ?>>🎓 Öğrenci</option>
                                    <option value="leader" <?= $uRole === 'leader' ? 'selected' : '' ?>>🛡️ Takım Lideri</option>
                                    <option value="root" <?= in_array($uRole, ['root', 'superadmin'], true) ? 'selected' : '' ?>>👑 Root (Süper Yönetici)</option>
                                </select>
                            </form>
                            <?php else: ?>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-mono font-semibold border <?= e($uRoleBadge['class']) ?>">
                                <i class="<?= e($uRoleBadge['icon']) ?>"></i>
                                <span><?= e($uRoleBadge['name']) ?></span>
                            </span>
                            <?php endif; ?>
                        </td>

                        <!-- Takım Seçimi -->
                        <td class="py-3.5 px-4 text-center">
                            <form action="<?= e(url_for('admin_set_team', ['user_id' => $uid])) ?>" method="POST" class="inline-block">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <?php
                                    $teamSelectCls = 'bg-slate-900/80 text-slate-400 border-slate-700 hover:border-slate-500';
                                    if ($uTeam === 'red_team') $teamSelectCls = 'bg-red-950/80 text-red-300 border-red-700 hover:border-red-500';
                                    elseif ($uTeam === 'blue_team') $teamSelectCls = 'bg-blue-950/80 text-blue-300 border-blue-700 hover:border-blue-500';
                                    elseif ($uTeam === 'purple_team') $teamSelectCls = 'bg-purple-950/80 text-purple-300 border-purple-700 hover:border-purple-500';
                                ?>
                                <select name="team" onchange="this.form.submit()" class="text-xs py-1 px-2.5 rounded-lg border font-mono font-medium focus:outline-none cursor-pointer transition-all <?= $teamSelectCls ?>">
                                    <option value="unassigned" <?= $uTeam === 'unassigned' ? 'selected' : '' ?>>⚪ Atanmadı</option>
                                    <option value="red_team" <?= $uTeam === 'red_team' ? 'selected' : '' ?>>🔴 Red Team (Saldırı)</option>
                                    <option value="blue_team" <?= $uTeam === 'blue_team' ? 'selected' : '' ?>>🔵 Blue Team (Savunma)</option>
                                    <option value="purple_team" <?= $uTeam === 'purple_team' ? 'selected' : '' ?>>🟣 Purple Team (Karma)</option>
                                </select>
                            </form>
                        </td>

                        <!-- Puan / Lab -->
                        <td class="py-3.5 px-3 text-center font-bold">
                            <span class="text-white"><?= (int)$u['score'] ?> P</span>
                            <span class="text-slate-500 mx-1">/</span>
                            <span class="text-slate-400"><?= $uCompleted ?> Lab</span>
                            <?php if ($isCurSuper && $uid !== (int)$current_user['id']): ?>
                            <div class="mt-1 flex items-center justify-center gap-1">
                                <form action="<?= e(url_for('admin_adjust_score', ['user_id' => $uid])) ?>" method="POST" class="inline">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="score_delta" value="25">
                                    <button type="submit" class="px-1.5 py-0.5 rounded bg-emerald-950 hover:bg-emerald-900 border border-emerald-800 text-emerald-400 text-[10px]" title="+25 Puan Ekle">+25</button>
                                </form>
                                <form action="<?= e(url_for('admin_adjust_score', ['user_id' => $uid])) ?>" method="POST" class="inline">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="score_delta" value="-25">
                                    <button type="submit" class="px-1.5 py-0.5 rounded bg-slate-900 hover:bg-slate-800 border border-slate-700 text-slate-400 text-[10px]" title="-25 Puan Çıkar">-25</button>
                                </form>
                            </div>
                            <?php endif; ?>
                        </td>

                        <!-- Yetkili İşlemleri -->
                        <?php if ($isCurSuper): ?>
                        <td class="py-3.5 px-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <?php if (!empty($u['is_suspended'])): ?>
                                    <form action="<?= e(url_for('admin_toggle_suspend', ['user_id' => $uid])) ?>" method="POST" class="inline" onsubmit="return confirm(<?= json_attr($u['username'] . ' kullanıcısının hesap askısını kaldırmak ve şifre haklarını sıfırlamak istiyor musunuz?') ?>);">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <button type="submit" class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-[11px] transition-all flex items-center shadow-lg shadow-emerald-950/60" title="Hesap Askısını Kaldır">
                                            <i class="fa-solid fa-lock-open mr-1"></i>Askıyı Kaldır
                                        </button>
                                    </form>
                                <?php elseif (!$uIsSuper && $uid !== (int)$current_user['id']): ?>
                                    <form action="<?= e(url_for('admin_toggle_suspend', ['user_id' => $uid])) ?>" method="POST" class="inline" onsubmit="return confirm(<?= json_attr($u['username'] . ' kullanıcısını askıya almak istiyor musunuz? Kullanıcı şifre girse dahi sisteme erişemeyecektir.') ?>);">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <button type="submit" class="p-1 px-2 rounded bg-slate-900 hover:bg-red-950 border border-slate-700 hover:border-red-800 text-slate-400 hover:text-red-300 text-[11px] transition-colors" title="Hesabı Askıya Al">
                                            <i class="fa-solid fa-user-slash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <?php if (empty($u['is_verified']) && empty($u['is_suspended'])): ?>
                                <form action="<?= e(url_for('admin_verify_user', ['user_id' => $uid])) ?>" method="POST" class="inline" onsubmit="return confirm('Bu öğrencinin hesabını manuel olarak onaylamak istiyor musunuz?');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <button type="submit" class="px-2 py-1 rounded bg-emerald-900/60 hover:bg-emerald-800 border border-emerald-700 text-emerald-300 text-[11px] transition-colors" title="Manuel Onayla">
                                        <i class="fa-solid fa-check mr-1"></i>Onayla
                                    </button>
                                </form>
                                <?php endif; ?>

                                <?php if (!$uIsSuper && $uid !== (int)$current_user['id']): ?>
                                <form action="<?= e(url_for('admin_delete_user', ['user_id' => $uid])) ?>" method="POST" class="inline" onsubmit="return confirm(<?= json_attr('DİKKAT: ' . $u['username'] . ' kullanıcısını ve tüm verilerini kalıcı olarak silmek istediğinize emin misiniz?') ?>);">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <button type="submit" class="p-1 px-2 rounded bg-red-950 hover:bg-red-900 border border-red-800 text-red-400 text-[11px] transition-colors" title="Kullanıcıyı Kalıcı Sil">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Kullanıcı Geri Bildirimleri Yönetimi -->
    <?php
        $supportEmail = $support_email ?? FeedbackModel::SUPPORT_EMAIL;
        $fbList = $feedbacks ?? [];
    ?>
    <div id="admin-feedbacks" class="cyber-card p-5 sm:p-6 border-slate-800 rounded-xl shadow-md mt-8">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 mb-4 border-b border-slate-800">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-comments text-cyan-400"></i>
                    <span>Gelen Kullanıcı Geri Bildirimleri (<?= count($fbList) ?>)</span>
                </h2>
                <p class="text-[11px] font-mono text-slate-400 mt-0.5">Hedef E-Posta: <?= e($supportEmail) ?></p>
            </div>
            <a href="<?= e(url_for('feedback_page')) ?>" class="text-xs font-mono text-cyan-400 hover:text-cyan-300">
                Herkese Açık Sayfaya Git &rarr;
            </a>
        </div>

        <?php if (!empty($fbList)): ?>
        <div class="space-y-3">
            <?php foreach ($fbList as $fb): ?>
            <?php
                $fbCatBadge = FeedbackModel::categoryBadge((string)($fb['category'] ?? 'Genel'));
                $fbRating = ((int)($fb['rating'] ?? 5)) ?: 5;
                $fbPublic = !empty($fb['is_public']);
            ?>
            <div class="p-4 rounded-xl bg-slate-950/80 border border-slate-800 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                <div class="space-y-1.5 min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2 text-xs font-mono">
                        <span class="font-bold text-white"><?= e((string)$fb['sender_name']) ?></span>
                        <?php if (!empty($fb['sender_email'])): ?>
                        <span class="text-cyan-300 break-all">&lt;<?= e((string)$fb['sender_email']) ?>&gt;</span>
                        <?php endif; ?>
                        <span class="px-2 py-0.5 rounded text-[10px] border <?= e($fbCatBadge['class']) ?>"><?= e((string)($fb['category'] ?? 'Genel')) ?></span>
                        <span class="px-2 py-0.5 rounded text-[10px] border <?= $fbPublic ? 'border-emerald-700 bg-emerald-950/70 text-emerald-300' : 'border-slate-700 bg-slate-900 text-slate-400' ?>">
                            <?= $fbPublic ? 'Sitede Açık' : 'Yalnızca Yönetici' ?>
                        </span>
                        <span class="text-amber-400"><?= $fbRating ?>/5 ★</span>
                        <span class="text-slate-500"><?= e(format_dt($fb['created_at'] ?? null, 'd.m.Y H:i')) ?></span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-300 whitespace-pre-line break-words"><?= e((string)$fb['message']) ?></p>
                </div>
                <?php if ($isCurSuper): ?>
                <form action="<?= e(url_for('admin_delete_feedback', ['feedback_id' => (int)$fb['id']])) ?>" method="POST" class="shrink-0" onsubmit="return confirm('Bu geri bildirimi silmek istiyor musunuz?');">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="return_to" value="admin">
                    <button type="submit" class="px-2.5 py-1.5 rounded bg-red-950 hover:bg-red-900 border border-red-800 text-red-300 text-xs font-mono inline-flex items-center gap-1">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Sil</span>
                    </button>
                </form>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="p-6 text-center text-xs font-mono text-slate-500">
            Henüz gelen bir geri bildirim kaydı bulunmuyor.
        </div>
        <?php endif; ?>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('userSearchInput');
        const rows = document.querySelectorAll('.user-row');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                const query = e.target.value.toLowerCase().trim();
                rows.forEach(row => {
                    const name = row.querySelector('.user-name')?.textContent.toLowerCase() || '';
                    const email = row.querySelector('.user-email')?.textContent.toLowerCase() || '';
                    row.style.display = (name.includes(query) || email.includes(query)) ? '' : 'none';
                });
            });
        }
    });
</script>
