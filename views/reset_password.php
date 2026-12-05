<?php
$title = 'Yeni Şifre Belirle - NÖHÜ Siber Güvenlik Platformu';
$code = $code ?? '';
$email = $email ?? '';
?>
<div class="max-w-md mx-auto px-4 py-12">
    <div class="cyber-card p-8 border border-slate-800/80 shadow-xl">
        <div class="text-center mb-6">
            <div class="w-16 h-16 flex items-center justify-center mx-auto mb-3">
                <img src="<?= e(url_for('static', ['filename' => 'img/logo.png'])) ?>" alt="Logo" class="w-16 h-16 object-contain drop-shadow-[0_0_12px_rgba(16,185,129,0.4)]">
            </div>
            <h2 class="text-xl font-bold text-white flex items-center justify-center gap-2">
                <i class="fa-solid fa-lock-open text-emerald-400"></i>
                <span>Yeni Şifre Belirleme</span>
            </h2>
            <p class="text-xs text-slate-400 mt-1">E-postanıza gönderilen 6 haneli kodu ve yeni şifrenizi giriniz.</p>
        </div>

        <form action="<?= e(url_for('reset_password')) ?>" method="POST" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">E-Posta Adresi veya Kullanıcı Adı</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                        <i class="fa-solid fa-envelope text-xs"></i>
                    </span>
                    <input type="text" name="email" value="<?= e($email) ?>" required placeholder="Kayıtlı e-posta adresiniz"
                        class="w-full pl-9 pr-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-sm text-white placeholder-slate-600 focus:outline-none focus:border-emerald-500 transition-colors font-mono">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">6 Haneli Doğrulama Kodu</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                        <i class="fa-solid fa-shield-halved text-xs"></i>
                    </span>
                    <input type="text" name="code" value="<?= e($code) ?>" required maxlength="6" placeholder="Örn: 9F3K2B"
                        class="w-full pl-9 pr-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-base text-center tracking-[4px] uppercase text-emerald-400 font-mono font-bold focus:outline-none focus:border-emerald-500 transition-colors">
                </div>
                <?php if ($code !== ''): ?>
                <div class="mt-2 p-2.5 rounded-lg bg-emerald-950/70 border border-emerald-600/80 text-[11px] text-emerald-300 flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-circle-check text-emerald-400 text-sm shrink-0"></i>
                    <span>Güvenlik kodunuz (<strong><?= e($code) ?></strong>) sistem tarafından otomatik olarak kutuya aktarıldı. Yeni şifrenizi belirleyebilirsiniz.</span>
                </div>
                <?php else: ?>
                <p class="text-[10px] text-slate-500 mt-1 font-mono">E-postanıza iletilen 6 haneli güvenlik kodu (15 dk geçerlidir).</p>
                <?php endif; ?>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">Yeni Şifre</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                        <i class="fa-solid fa-key text-xs"></i>
                    </span>
                    <input type="password" name="new_password" required placeholder="En az 6 karakter (harf + rakam)"
                        class="w-full pl-9 pr-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-sm text-white focus:outline-none focus:border-emerald-500 transition-colors">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">Yeni Şifre (Tekrar)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                        <i class="fa-solid fa-key text-xs"></i>
                    </span>
                    <input type="password" name="confirm_password" required placeholder="Yeni şifrenizi doğrulayın"
                        class="w-full pl-9 pr-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-sm text-white focus:outline-none focus:border-emerald-500 transition-colors">
                </div>
            </div>

            <button type="submit" class="w-full py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-medium text-sm transition-colors mt-2 flex items-center justify-center space-x-2 shadow-lg shadow-emerald-950/50">
                <i class="fa-solid fa-circle-check"></i>
                <span>Şifremi Sıfırla &amp; Giriş Yap</span>
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400 font-mono">
            <a href="<?= e(url_for('forgot_password', ['email' => $email])) ?>" class="text-amber-400 hover:text-amber-300 transition-colors flex items-center gap-1">
                <i class="fa-solid fa-rotate-right text-[10px]"></i>
                <span>Yeni Kod İste</span>
            </a>
            <a href="<?= e(url_for('login')) ?>" class="text-blue-400 hover:text-blue-300 transition-colors">
                <span>Giriş Yap &rarr;</span>
            </a>
        </div>
    </div>
</div>
