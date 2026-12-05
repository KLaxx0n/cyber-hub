<?php
$title = 'Başarı Sıralaması - NÖHÜ Siber Güvenlik Platformu';
$renderPodiumTeamBadge = static function (string $team): string {
    return match ($team) {
        'red_team' => '<span class="inline-block px-2 py-0.5 rounded text-[10px] bg-red-950 text-red-400 border border-red-800 my-1 font-mono">Red Team</span>',
        'blue_team' => '<span class="inline-block px-2 py-0.5 rounded text-[10px] bg-blue-950 text-blue-400 border border-blue-800 my-1 font-mono">Blue Team</span>',
        'purple_team' => '<span class="inline-block px-2 py-0.5 rounded text-[10px] bg-purple-950 text-purple-400 border border-purple-800 my-1 font-mono">Purple Team</span>',
        default => '',
    };
};
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="text-center max-w-2xl mx-auto mb-10">
        <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-md bg-blue-950 border border-blue-800 text-blue-300 text-xs font-mono mb-3">
            <i class="fa-solid fa-trophy mr-1"></i>
            <span>AKADEMİK BAŞARI VE SIRALAMA TABLOSU</span>
        </div>
        <h1 class="text-2xl md:text-3xl font-bold text-white tracking-tight">Öğrenci Liderlik Tablosu</h1>
        <p class="text-xs text-slate-400 mt-2">
            Laboratuvarları tamamlayarak bayrak toplayan ve puan kazanan öğrencilerin genel sıralaması.
        </p>
    </div>

    <!-- Takım Savaşı -->
    <div class="cyber-card p-6 border-slate-800 max-w-4xl mx-auto rounded-2xl mb-10 shadow-xl bg-gradient-to-r from-slate-950 via-slate-900 to-slate-950">
        <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-800">
            <h3 class="text-sm font-bold text-white font-mono flex items-center gap-2">
                <i class="fa-solid fa-swords text-amber-400"></i> TAKIMLAR ARASI SİBER MEYDAN SAVAŞI
            </h3>
            <span class="text-xs font-mono text-slate-400">Canlı Hakimiyet Oranı</span>
        </div>

        <div class="h-4 w-full rounded-full bg-slate-950 border border-slate-800 flex overflow-hidden p-0.5 mb-4 shadow-inner">
            <div class="h-full bg-gradient-to-r from-red-600 to-rose-600 rounded-l-full transition-all duration-700" style="width: <?= (float)$red_pct ?>%;" title="Red Team: %<?= (float)$red_pct ?>"></div>
            <div class="h-full bg-gradient-to-r from-blue-600 to-sky-600 transition-all duration-700" style="width: <?= (float)$blue_pct ?>%;" title="Blue Team: %<?= (float)$blue_pct ?>"></div>
            <div class="h-full bg-gradient-to-r from-purple-600 to-fuchsia-600 rounded-r-full transition-all duration-700" style="width: <?= (float)$purple_pct ?>%;" title="Purple Team: %<?= (float)$purple_pct ?>"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs font-mono">
            <div class="p-4 rounded-xl bg-red-950/40 border border-red-800/60 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-1.5 text-red-400 font-bold uppercase text-[11px]">
                        <i class="fa-solid fa-crosshairs"></i> Red Team
                    </div>
                    <div class="text-lg font-bold text-white mt-1"><?= (int)$red_score ?> P</div>
                    <div class="text-[10px] text-slate-400 mt-0.5"><?= (int)($team_counts['red_team'] ?? 0) ?> Ajan &bull; %<?= (float)$red_pct ?></div>
                </div>
                <div class="w-10 h-10 rounded-lg bg-red-950 border border-red-700 text-red-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-skull"></i>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-blue-950/40 border border-blue-800/60 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-1.5 text-blue-400 font-bold uppercase text-[11px]">
                        <i class="fa-solid fa-shield-halved"></i> Blue Team
                    </div>
                    <div class="text-lg font-bold text-white mt-1"><?= (int)$blue_score ?> P</div>
                    <div class="text-[10px] text-slate-400 mt-0.5"><?= (int)($team_counts['blue_team'] ?? 0) ?> Ajan &bull; %<?= (float)$blue_pct ?></div>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-950 border border-blue-700 text-blue-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-shield-check"></i>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-purple-950/40 border border-purple-800/60 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-1.5 text-purple-400 font-bold uppercase text-[11px]">
                        <i class="fa-solid fa-bolt"></i> Purple Team
                    </div>
                    <div class="text-lg font-bold text-white mt-1"><?= (int)$purple_score ?> P</div>
                    <div class="text-[10px] text-slate-400 mt-0.5"><?= (int)($team_counts['purple_team'] ?? 0) ?> Ajan &bull; %<?= (float)$purple_pct ?></div>
                </div>
                <div class="w-10 h-10 rounded-lg bg-purple-950 border border-purple-700 text-purple-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-atom"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Podium (Top 3) -->
    <?php if (count($users) >= 1): ?>
    <div class="flex flex-wrap justify-center items-end gap-5 max-w-3xl mx-auto mb-10">
        <?php if (count($users) >= 2): ?>
        <?php $u2 = $users[1]; $c2 = (int)($user_stats[(int)$u2['id']]['completed'] ?? 0); ?>
        <div class="cyber-card p-5 text-center border-slate-800/80 order-2 md:order-1 rounded-xl w-full sm:w-60">
            <div class="w-10 h-10 rounded-full bg-slate-800 text-slate-300 font-bold text-sm flex items-center justify-center mx-auto mb-2 border border-slate-600">2</div>
            <div class="text-slate-400 text-xs font-medium mb-1">2. Derece</div>
            <h3 class="text-base font-bold text-white font-mono"><?= e($u2['username']) ?></h3>
            <?= $renderPodiumTeamBadge((string)($u2['assigned_team'] ?? '')) ?>
            <div class="text-xl font-bold text-slate-200 font-mono mt-1"><?= (int)$u2['score'] ?> P</div>
            <p class="text-[11px] text-slate-500 mt-1 font-mono"><?= $c2 ?> Görev Tamamlandı</p>
        </div>
        <?php endif; ?>

        <?php $u1 = $users[0]; $c1 = (int)($user_stats[(int)$u1['id']]['completed'] ?? 0); ?>
        <div class="cyber-card p-6 text-center border-blue-600/80 order-1 md:order-2 transform md:-translate-y-2 shadow-md rounded-xl w-full sm:w-64">
            <div class="w-12 h-12 rounded-full bg-blue-600 text-white font-bold text-base flex items-center justify-center mx-auto mb-2 shadow-sm">
                <i class="fa-solid fa-trophy"></i>
            </div>
            <div class="text-blue-400 text-xs font-medium uppercase tracking-wider mb-1">Lider</div>
            <h3 class="text-lg font-bold text-white font-mono"><?= e($u1['username']) ?></h3>
            <?= $renderPodiumTeamBadge((string)($u1['assigned_team'] ?? '')) ?>
            <div class="text-2xl font-bold text-blue-400 font-mono mt-1"><?= (int)$u1['score'] ?> P</div>
            <p class="text-xs text-slate-400 mt-1 font-mono"><?= $c1 ?> Görev Tamamlandı</p>
        </div>

        <?php if (count($users) >= 3): ?>
        <?php $u3 = $users[2]; $c3 = (int)($user_stats[(int)$u3['id']]['completed'] ?? 0); ?>
        <div class="cyber-card p-5 text-center border-slate-800/80 order-3 rounded-xl w-full sm:w-60">
            <div class="w-10 h-10 rounded-full bg-slate-800 text-slate-400 font-bold text-sm flex items-center justify-center mx-auto mb-2 border border-slate-700">3</div>
            <div class="text-slate-400 text-xs font-medium mb-1">3. Derece</div>
            <h3 class="text-base font-bold text-white font-mono"><?= e($u3['username']) ?></h3>
            <?= $renderPodiumTeamBadge((string)($u3['assigned_team'] ?? '')) ?>
            <div class="text-xl font-bold text-slate-200 font-mono mt-1"><?= (int)$u3['score'] ?> P</div>
            <p class="text-[11px] text-slate-500 mt-1 font-mono"><?= $c3 ?> Görev Tamamlandı</p>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Full Table -->
    <div class="cyber-card p-6 border-slate-800 max-w-4xl mx-auto rounded-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs font-mono">
                <thead class="border-b border-slate-800 text-slate-400 uppercase bg-slate-950/60">
                    <tr>
                        <th class="py-3 px-4 w-16 text-center">Sıra</th>
                        <th class="py-3 px-4">Öğrenci Adı</th>
                        <th class="py-3 px-4 text-center">Takım</th>
                        <th class="py-3 px-4 text-center">Tamamlanan Lab</th>
                        <th class="py-3 px-4 text-center">Durum</th>
                        <th class="py-3 px-4 text-right">Puan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $idx => $u): ?>
                        <?php
                            $uid = (int)$u['id'];
                            $isMe = (!empty($current_user) && (int)$current_user['id'] === $uid);
                            $uCompleted = (int)($user_stats[$uid]['completed'] ?? 0);
                            $uFirstBloods = (int)($user_stats[$uid]['first_bloods'] ?? 0);
                        ?>
                        <tr class="hover:bg-slate-900/60 transition-colors <?= $isMe ? 'bg-blue-950/30 border-l-2 border-blue-500' : '' ?>">
                            <td class="py-3 px-4 text-center font-bold text-slate-400"><?= $idx + 1 ?></td>
                            <td class="py-3 px-4 font-semibold text-white flex items-center space-x-2">
                                <span><?= e($u['username']) ?></span>
                                <?php if (UserModel::isSuperadmin($u)): ?>
                                <span class="text-[10px] bg-amber-950/90 text-amber-300 px-1.5 py-0.5 rounded border border-amber-600 font-mono" title="Süper Yönetici">
                                    <i class="fa-solid fa-crown text-[9px] mr-0.5 text-amber-400"></i>Root
                                </span>
                                <?php elseif (UserModel::isTeamLeader($u)): ?>
                                <span class="text-[10px] bg-sky-950/90 text-sky-300 px-1.5 py-0.5 rounded border border-sky-600 font-mono" title="Takım Lideri">
                                    <i class="fa-solid fa-user-shield text-[9px] mr-0.5 text-sky-400"></i>Lider
                                </span>
                                <?php elseif (UserModel::isUnregistered($u)): ?>
                                <span class="text-[10px] bg-orange-950/90 text-orange-300 px-1.5 py-0.5 rounded border border-orange-600 font-mono" title="Yönetici onayı bekleyen kayıtsız hesap">
                                    <i class="fa-solid fa-user-clock text-[9px] mr-0.5 text-orange-400"></i>Kayıtsız
                                </span>
                                <?php endif; ?>
                                <?php if ($uFirstBloods > 0): ?>
                                <span class="text-[10px] bg-rose-950/90 text-rose-300 px-1.5 py-0.5 rounded border border-rose-700 font-mono font-bold flex items-center gap-1" title="<?= $uFirstBloods ?> laboratuvarda İlk Kan elde etti">
                                    <i class="fa-solid fa-droplet text-red-500 text-[9px]"></i><?= $uFirstBloods ?>x
                                </span>
                                <?php endif; ?>
                                <?php if (!empty($u['two_factor_enabled'])): ?>
                                <span class="text-cyan-400 text-xs" title="2FA Google Authenticator ile zırhlanmış hesap">
                                    <i class="fa-solid fa-shield-halved"></i>
                                </span>
                                <?php endif; ?>
                                <?php if ($isMe): ?>
                                <span class="text-[10px] bg-blue-950 text-blue-300 px-1.5 py-0.5 rounded border border-blue-800 font-sans">Sen</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <?php if (($u['assigned_team'] ?? '') === 'red_team'): ?>
                                <span class="inline-flex items-center gap-1 text-[11px] font-mono px-2 py-0.5 rounded bg-red-950/80 border border-red-800 text-red-400 font-semibold">
                                    <i class="fa-solid fa-crosshairs text-[10px]"></i>Red Team
                                </span>
                                <?php elseif (($u['assigned_team'] ?? '') === 'blue_team'): ?>
                                <span class="inline-flex items-center gap-1 text-[11px] font-mono px-2 py-0.5 rounded bg-blue-950/80 border border-blue-800 text-blue-400 font-semibold">
                                    <i class="fa-solid fa-shield-halved text-[10px]"></i>Blue Team
                                </span>
                                <?php elseif (($u['assigned_team'] ?? '') === 'purple_team'): ?>
                                <span class="inline-flex items-center gap-1 text-[11px] font-mono px-2 py-0.5 rounded bg-purple-950/80 border border-purple-800 text-purple-400 font-semibold">
                                    <i class="fa-solid fa-bolt text-[10px]"></i>Purple Team
                                </span>
                                <?php else: ?>
                                <span class="inline-flex items-center gap-1 text-[11px] font-mono px-2 py-0.5 rounded bg-slate-900 border border-slate-800 text-slate-500">
                                    <i class="fa-regular fa-clock text-[10px]"></i>Atanmadı
                                </span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4 text-center text-slate-400"><?= $uCompleted ?> Lab</td>
                            <td class="py-3 px-4 text-center">
                                <span class="text-emerald-400 text-[11px] bg-emerald-950/60 px-2 py-0.5 rounded border border-emerald-900 font-sans">Aktif</span>
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-white text-sm"><?= (int)$u['score'] ?> P</td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-500 font-mono">
                            <i class="fa-solid fa-user-slash text-2xl mb-2 block text-slate-600"></i>
                            Henüz kayıtlı öğrenci bulunmamaktadır.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
