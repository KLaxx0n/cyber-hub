<?php if (!empty($current_user) && UserModel::isUnregistered($current_user)): ?>
<!-- Kayıtsız Kullanıcı Kilit & Blur Katmanı (Onay Bekliyor) -->
<div class="unregistered-lock-overlay">
    <div class="max-w-lg w-full text-center p-6 sm:p-8 rounded-2xl bg-[#090d16]/95 border-2 border-orange-500/70 shadow-[0_0_60px_rgba(249,115,22,0.3)] backdrop-blur-2xl">
        <!-- Lock Icon with Glow Pulse -->
        <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-4 rounded-2xl bg-orange-950/90 border border-orange-500/80 flex items-center justify-center text-orange-400 text-2xl sm:text-3xl shadow-lg shadow-orange-950/80">
            <i class="fa-solid fa-lock animate-pulse"></i>
        </div>

        <!-- Status Badge -->
        <div class="inline-flex items-center space-x-2 px-3.5 py-1 mb-3 rounded-full bg-orange-950/90 border border-orange-600/80 text-orange-300 font-mono text-xs font-semibold">
            <span class="w-2 h-2 rounded-full bg-orange-400 animate-ping"></span>
            <span>KAYIT ONAY BEKLİYOR</span>
        </div>

        <!-- Heading -->
        <h2 class="text-xl sm:text-2xl font-bold text-white mb-2 tracking-tight">
            Laboratuvarlar Kilitli &bull; Onay Bekleniyor
        </h2>

        <!-- Description -->
        <p class="text-slate-300 text-xs sm:text-sm leading-relaxed mb-5">
            Hesabınız şu anda <strong class="text-orange-400 font-mono">"Kayıtsız"</strong> rolündedir. Laboratuvar ve eğitim içeriklerini görüntüleyebilmek, hazırlık materyallerine erişmek ve görevleri başlatabilmek için kulüp yöneticisinin hesabınızı <strong class="text-emerald-400 font-mono">"Öğrenci"</strong> rolüne onaylaması gerekmektedir.
        </p>

        <!-- Process Info Box -->
        <div class="p-3.5 mb-6 rounded-xl bg-orange-950/40 border border-orange-800/60 text-left text-xs font-mono text-orange-200/90 flex items-start gap-3">
            <i class="fa-solid fa-user-clock text-orange-400 text-base mt-0.5 shrink-0"></i>
            <div>
                <div class="font-bold text-orange-300 mb-0.5">Yönetici Onay Durumu: Beklemede</div>
                <div class="text-[11px] text-slate-300">Kaydınız kulüp yöneticilerimiz tarafından incelendikten sonra onaylanacak ve tüm laboratuvarlar otomatik olarak erişiminize açılacaktır.</div>
            </div>
        </div>

        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="<?= e(url_for('dashboard')) ?>" class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-orange-600 hover:bg-orange-500 text-white font-bold text-xs font-mono flex items-center justify-center gap-2 shadow-lg shadow-orange-950/50 transition-all">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Panelime Git</span>
            </a>
            <a href="<?= e(url_for('biz_kimiz')) ?>" class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700 font-bold text-xs font-mono flex items-center justify-center gap-2 transition-all">
                <i class="fa-solid fa-users"></i>
                <span>Yönetimle İletişim</span>
            </a>
        </div>
    </div>
</div>
<?php endif; ?>
