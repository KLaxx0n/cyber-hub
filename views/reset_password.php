<?php
$title = 'Yeni Şifre Belirle - NÖHÜ Siber Güvenlik Platformu';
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
            <p class="text-xs text-slate-400 mt-1">Doğrulama kodunuz onaylandı. Hesabınız için yeni şifrenizi giriniz.</p>
        </div>

        <div class="mb-5 p-3 rounded-lg bg-emerald-950/50 border border-emerald-700/60 text-xs text-emerald-200 flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-400 shrink-0"></i>
            <span class="truncate"><strong class="font-mono"><?= e($email) ?></strong> için doğrulama tamamlandı.</span>
        </div>

        <form action="<?= e(url_for('reset_password')) ?>" method="POST" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">Yeni Şifre</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                        <i class="fa-solid fa-key text-xs"></i>
                    </span>
                    <input type="password" name="new_password" required autofocus placeholder="En az 6 karakter (harf + rakam)"
                        class="w-full pl-9 pr-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-sm text-white focus:outline-none focus:border-emerald-500 transition-colors">
                </div>
                <p class="text-[11px] text-slate-500 mt-1 font-mono">En az 6 karakter, en az bir harf ve en az bir rakam içermelidir.</p>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">Yeni Şifre (Tekrar)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                        <i class="fa-solid fa-check-double text-xs"></i>
                    </span>
                    <input type="password" name="confirm_password" required placeholder="Yeni şifrenizi tekrar giriniz"
                        class="w-full pl-9 pr-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-sm text-white focus:outline-none focus:border-emerald-500 transition-colors">
                </div>
            </div>

            <button type="submit" class="w-full py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-medium text-sm transition-colors mt-2 flex items-center justify-center space-x-2 shadow-lg shadow-emerald-950/50 cursor-pointer">
                <i class="fa-solid fa-circle-check"></i>
                <span>Yeni Şifreyi Kaydet</span>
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
