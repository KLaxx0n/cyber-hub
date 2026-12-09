<?php
$title = 'Şifre Sıfırlama - NÖHÜ Siber Güvenlik Platformu';
?>
<div class="max-w-md mx-auto px-4 py-12">
    <div class="cyber-card p-8 border border-slate-800/80 shadow-xl">
        <div class="text-center mb-6">
            <div class="w-16 h-16 flex items-center justify-center mx-auto mb-3">
                <img src="<?= e(url_for('static', ['filename' => 'img/logo.png'])) ?>" alt="Logo" class="w-16 h-16 object-contain drop-shadow-[0_0_12px_rgba(245,158,11,0.4)]">
            </div>
            <h2 class="text-xl font-bold text-white flex items-center justify-center gap-2">
                <i class="fa-solid fa-key text-amber-400"></i>
                <span>Şifremi Unuttum</span>
            </h2>
            <p class="text-xs text-slate-400 mt-1">Kayıtlı e-posta veya kullanıcı adınızı giriniz.</p>
        </div>

        <form action="<?= e(url_for('forgot_password')) ?>" method="POST" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">Kullanıcı Adı veya E-Posta Adresi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                        <i class="fa-solid fa-user-shield text-xs"></i>
                    </span>
                    <input type="text" name="login_id" value="<?= e($login_id ?? '') ?>" required placeholder="NÖHÜ"
                        class="w-full pl-9 pr-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-500 transition-colors">
                </div>
            </div>

            <div class="p-3 rounded-lg bg-amber-950/20 border border-amber-800/40 text-[11px] text-amber-200/80 leading-relaxed">
                <i class="fa-solid fa-circle-info text-amber-400 mr-1"></i>
                Hesabınızla eşleşen e-posta adresine <strong>6 haneli tek kullanımlık güvenlik kodu</strong> gönderilecektir.
            </div>

            <button type="submit" class="w-full py-2.5 rounded-lg bg-amber-600 hover:bg-amber-500 text-slate-950 font-bold text-sm transition-colors mt-2 flex items-center justify-center space-x-2 shadow-lg shadow-amber-950/50">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Sıfırlama Kodu Gönder</span>
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400 font-mono">
            <a href="<?= e(url_for('login')) ?>" class="text-blue-400 hover:text-blue-300 transition-colors flex items-center gap-1">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                <span>Giriş Ekranına Dön</span>
            </a>
            <a href="<?= e(url_for('verify_reset_code')) ?>" class="text-amber-400 hover:text-amber-300 transition-colors">
                <span>Kodum Var &rarr;</span>
            </a>
        </div>
    </div>
</div>
