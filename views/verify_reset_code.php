<?php
$title = 'Şifre Sıfırlama Kodu Doğrulama - NÖHÜ Siber Güvenlik Platformu';
$email = $email ?? '';
$extra_head = <<<HTML
<style>
    #reset_code_input::placeholder {
        letter-spacing: normal !important;
        text-transform: none !important;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
        font-size: 13px !important;
        color: #64748b !important;
        opacity: 0.8 !important;
    }
</style>
HTML;
?>
<div class="max-w-md mx-auto px-4 py-12">
    <div class="cyber-card p-8 border border-slate-800/80 text-center shadow-xl">
        <div class="w-16 h-16 flex items-center justify-center mx-auto mb-4">
            <img src="<?= e(url_for('static', ['filename' => 'img/logo.png'])) ?>" alt="Logo" class="w-16 h-16 object-contain drop-shadow-[0_0_12px_rgba(245,158,11,0.4)]">
        </div>
        <h2 class="text-xl font-bold text-white flex items-center justify-center gap-2">
            <i class="fa-solid fa-shield-halved text-amber-400"></i>
            <span>Şifre Sıfırlama Kodu</span>
        </h2>
        <p class="text-xs text-slate-400 mt-2 leading-relaxed">
            Yeni şifrenizi belirlemek için <span class="text-slate-200 font-mono font-medium"><?= e($email !== '' ? $email : 'e-posta') ?></span> adresine gönderilen 6 haneli doğrulama kodunu giriniz.
        </p>

        <form action="<?= e(url_for('verify_reset_code')) ?>" method="POST" class="mt-6 space-y-4">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <?php if ($email !== ''): ?>
            <input type="hidden" name="email" value="<?= e($email) ?>">
            <?php else: ?>
            <div class="text-left">
                <label class="block text-xs font-medium text-slate-300 mb-1.5">E-Posta Adresi veya Kullanıcı Adı</label>
                <input type="text" name="email" value="" required placeholder="ogrenci@ohu.edu.tr"
                    class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-sm text-white focus:outline-none focus:border-amber-500 transition-colors">
            </div>
            <?php endif; ?>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-2">6 Haneli Doğrulama Kodu</label>
                <input type="text" id="reset_code_input" name="code" value="" maxlength="8" required autofocus placeholder="Örn: 9F2A8K"
                    class="w-full text-center text-xl tracking-[0.3em] uppercase py-2.5 bg-slate-950 border border-slate-800 rounded-lg text-amber-300 focus:outline-none focus:border-amber-500 font-mono font-bold transition-colors">
            </div>

            <p class="text-[11px] text-slate-500">
                <i class="fa-solid fa-circle-info mr-1"></i>Lütfen gelen kutunuzu (veya Spam klasörünü) kontrol ediniz. Kod 15 dakika geçerlidir.
            </p>

            <button type="submit" class="w-full py-2.5 rounded-lg bg-amber-600 hover:bg-amber-500 text-slate-950 font-bold text-sm transition-colors shadow-sm cursor-pointer">
                Kodu Doğrula ve Devam Et
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-800/80 flex items-center justify-between text-xs text-slate-400">
            <form action="<?= e(url_for('resend_reset_code')) ?>" method="POST" class="inline">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="email" value="<?= e($email) ?>">
                <button type="submit" class="text-amber-400 hover:text-amber-300 font-medium transition-colors cursor-pointer">
                    <i class="fa-solid fa-rotate-right mr-1"></i>Kodu Tekrar Gönder
                </button>
            </form>
            <a href="<?= e(url_for('forgot_password')) ?>" class="text-slate-400 hover:text-white transition-colors">Farklı Hesap</a>
        </div>
    </div>
</div>
