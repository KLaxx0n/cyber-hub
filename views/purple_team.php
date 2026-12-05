<?php
$title = 'Purple Team Modülü - NÖHÜ Siber Güvenlik Platformu';
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Purple Team Header -->
    <div class="cyber-card p-8 mb-8 shadow-sm">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-md bg-purple-950/80 border border-purple-800/80 text-purple-300 text-xs font-mono mb-3">
                    <i class="fa-solid fa-bolt mr-1"></i>
                    <span>HİBRİT GÜVENLİK &amp; TEHDİT EMÜLASYONU</span>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-white tracking-tight">Purple Team Laboratuvarları</h1>
                <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
                    Saldırı (Red) ve savunma (Blue) ekiplerinin ortaklaşa çalıştığı; zararlı yazılım analizi, tersine mühendislik ve Atomic Red Team emülasyonları ile tespit ve savunma doğrulama testleri.
                </p>
            </div>
            <div class="p-4 rounded-lg bg-slate-950/60 backdrop-blur-sm border border-slate-800 text-xs font-mono text-slate-300">
                <div class="text-purple-400 font-semibold mb-1"><i class="fa-solid fa-user-ninja mr-1"></i>Modül Sorumluları:</div>
                <div>Mor Takım Sorumlusu (Geçici) - Tehdit Emülasyonu</div>
                <div>Zararlı Yazılım Analisti (Geçici) - Tersine Mühendislik</div>
            </div>
        </div>
    </div>

    <?php require __DIR__ . '/_unregistered_banner.php'; ?>
    <?php $isUnregisteredUser = !empty($current_user) && UserModel::isUnregistered($current_user); ?>

    <div class="relative min-h-[380px]">
        <?php require __DIR__ . '/partials/_unregistered_lab_overlay.php'; ?>

        <div class="cyber-card p-6 sm:p-12 text-center shadow-md <?= $isUnregisteredUser ? 'unregistered-locked-grid' : '' ?>" <?= $isUnregisteredUser ? 'aria-hidden="true"' : '' ?>>
            <div class="max-w-md mx-auto">
                <div class="w-14 h-14 mx-auto mb-4 rounded-lg bg-purple-950 border border-purple-800/80 flex items-center justify-center text-purple-400 text-2xl">
                    <i class="fa-solid fa-lock"></i>
                </div>

                <div class="inline-block px-3 py-1 mb-3 rounded-md bg-slate-800 text-slate-300 font-mono text-xs">
                    Geliştirme Aşamasında
                </div>

                <h2 class="text-xl sm:text-2xl font-bold text-white mb-2">
                    Laboratuvarlar Yakında Açılacak
                </h2>

                <p class="text-slate-400 text-xs leading-relaxed mb-6">
                    Bu bölümdeki hibrit tehdit emülasyonu, zararlı yazılım analizi ve tersine mühendislik laboratuvar içerikleri şu anda modül liderleri tarafından hazırlanmaktadır. Tamamlandığında erişime açılacaktır.
                </p>

                <div class="inline-flex items-center space-x-2 text-xs font-mono text-slate-400 bg-slate-950 px-3.5 py-1.5 rounded-md border border-slate-800">
                    <i class="fa-regular fa-clock text-purple-400"></i>
                    <span>Durum: Hazırlanıyor (Yakında Gelecek)</span>
                </div>
            </div>
        </div>
    </div>

</div>
