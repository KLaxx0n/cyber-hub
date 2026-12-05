<?php
$title = 'Kayıt Ol - NÖHÜ Siber Güvenlik Platformu';
?>
<div class="max-w-md mx-auto px-4 py-12">
    <div class="cyber-card p-8 border border-slate-800/80 shadow-xl">
        <div class="text-center mb-6">
            <div class="w-16 h-16 flex items-center justify-center mx-auto mb-3">
                <img src="<?= e(url_for('static', ['filename' => 'img/logo.png'])) ?>" alt="Logo" class="w-16 h-16 object-contain drop-shadow-[0_0_12px_rgba(34,211,238,0.4)]">
            </div>
            <h2 class="text-xl font-bold text-white">Öğrenci Kaydı</h2>
            <p class="text-xs text-slate-400 mt-1">Laboratuvar ortamına katılmak için bilgilerinizi giriniz.</p>
        </div>

        <?php if (!empty($existing_user)): ?>
        <div class="mb-4 p-3 rounded-lg bg-blue-950/60 border border-blue-500/40 text-blue-200 text-xs flex items-start gap-2">
            <i class="fa-solid fa-circle-info mt-0.5 shrink-0 text-blue-400"></i>
            <div class="space-y-1.5">
                <p>
                    Şu anda <strong class="text-white"><?= e((string)$existing_user['username']) ?></strong> olarak oturum açtınız. Yeni hesap oluşturduğunuzda mevcut oturum kapatılıp yeni hesabınıza geçiş yapılacaktır.
                </p>
                <div class="flex flex-wrap gap-3 font-mono text-[11px]">
                    <a href="<?= e(url_for('dashboard')) ?>" class="text-cyan-300 hover:text-cyan-200 underline">Panele Dön</a>
                    <a href="<?= e(url_for('logout')) ?>" class="text-red-300 hover:text-red-200 underline">Çıkış Yap</a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Client-Side Form Validation Alert -->
        <div id="client_form_error" class="hidden mb-4 p-3 rounded-lg bg-red-950/70 border border-red-500/60 text-red-200 text-xs flex items-start gap-2">
            <i class="fa-solid fa-triangle-exclamation mt-0.5 shrink-0 text-red-400"></i>
            <span id="client_form_error_text"></span>
        </div>

        <form id="register_form" action="<?= e(url_for('register')) ?>" method="POST" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">Kullanıcı Adı</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                        <i class="fa-solid fa-user text-xs"></i>
                    </span>
                    <input type="text" id="reg_username" name="username" value="<?= e($username ?? '') ?>" required placeholder="ornek_ogrenci" maxlength="64"
                        class="w-full pl-9 pr-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-sm text-white focus:outline-none focus:border-blue-500 transition-colors">
                </div>
                <p class="text-[11px] text-slate-500 mt-1">Harf, rakam, alt çizgi (_), nokta (.) ve tire (-) içerebilir (3-64 karakter; boşluklar otomatik _ olur).</p>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">E-Posta Adresi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                        <i class="fa-solid fa-envelope text-xs"></i>
                    </span>
                    <input type="email" name="email" value="<?= e($email ?? '') ?>" required placeholder="ogrenci@ohu.edu.tr"
                        class="w-full pl-9 pr-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-sm text-white focus:outline-none focus:border-blue-500 transition-colors">
                </div>
                <p class="text-[11px] text-slate-500 mt-1">Platform bilgilendirmeleri ve hesap güvenliği için geçerli bir e-posta adresi giriniz.</p>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">Şifre</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                        <i class="fa-solid fa-lock text-xs"></i>
                    </span>
                    <input type="password" id="reg_password" name="password" required placeholder="••••••••"
                        class="w-full pl-9 pr-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-sm text-white focus:outline-none focus:border-blue-500 transition-colors">
                </div>

                <!-- Regex Password Rules -->
                <div class="mt-2.5 p-3 rounded-lg bg-slate-950 border border-slate-800 text-xs space-y-1.5 font-mono">
                    <div class="text-[11px] text-slate-400 font-medium mb-1">Şifre Güvenlik Kriterleri:</div>
                    <div id="rule_length" class="text-slate-500 flex items-center">
                        <i class="fa-regular fa-circle mr-2 text-[10px]"></i> En az 6 karakter
                    </div>
                    <div id="rule_letter" class="text-slate-500 flex items-center">
                        <i class="fa-regular fa-circle mr-2 text-[10px]"></i> En az bir harf (a-z / A-Z)
                    </div>
                    <div id="rule_number" class="text-slate-500 flex items-center">
                        <i class="fa-regular fa-circle mr-2 text-[10px]"></i> En az bir rakam (0-9)
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">Şifre Tekrar</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                        <i class="fa-solid fa-check-double text-xs"></i>
                    </span>
                    <input type="password" id="reg_confirm_password" name="confirm_password" required placeholder="••••••••"
                        class="w-full pl-9 pr-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-sm text-white focus:outline-none focus:border-blue-500 transition-colors">
                </div>
                <div id="rule_match" class="text-slate-500 flex items-center text-xs mt-1.5 font-mono hidden">
                    <i class="fa-regular fa-circle mr-2 text-[10px]"></i> <span id="rule_match_text">Şifreler eşleşiyor</span>
                </div>
            </div>

            <button type="submit" id="register_btn" class="w-full py-2.5 rounded-lg bg-blue-600 text-white font-medium text-sm shadow-sm hover:bg-blue-700 transition-colors cursor-pointer">
                Kayıt Ol
            </button>
        </form>

        <div class="text-center mt-6 pt-4 border-t border-slate-800 text-xs text-slate-400">
            Zaten hesabınız var mı?
            <a href="<?= e(url_for('login')) ?>" class="text-blue-400 hover:text-blue-300 font-medium ml-1">Giriş Yap</a>
        </div>
    </div>
</div>
