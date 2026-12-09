<?php
$title = 'Kayıt Ol - NÖHÜ Siber Güvenlik Platformu';
$use_aurora_bg = true;
$auroraCss = e(url_for('static', ['filename' => 'css/aurora_login.css'])) . '?v=aurora_v2';
$auroraJs = e(url_for('static', ['filename' => 'js/aurora_login.js'])) . '?v=aurora_v3';
$extra_head = <<<HTML
<link rel="stylesheet" href="{$auroraCss}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
HTML;
$extra_scripts = <<<HTML
<script src="{$auroraJs}" defer></script>
HTML;
?>
<div class="aurora-stage">
    <section id="aurora-card" class="aurora-card aurora-card--wide" aria-labelledby="aurora-card-title">
        <button
            id="aurora-sound-toggle"
            class="aurora-sound-btn"
            type="button"
            aria-label="Ses efektlerini aç/kapat"
            aria-pressed="true"
            title="Ses efektlerini aç/kapat"
        >
            <svg class="icon-sound-on" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                <path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                <path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path>
            </svg>
            <svg class="icon-sound-off" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                <line x1="23" y1="9" x2="17" y2="15"></line>
                <line x1="17" y1="9" x2="23" y2="15"></line>
            </svg>
        </button>

        <div class="aurora-card-header">
            <div class="aurora-logo-wrap">
                <img src="<?= e(url_for('static', ['filename' => 'img/logo.png'])) ?>" alt="NÖHÜ Siber Güvenlik Logo" class="aurora-logo-img">
            </div>
            <h2 id="aurora-card-title" class="aurora-card-title">Öğrenci Kaydı</h2>
            <p class="aurora-card-subtitle">Laboratuvar ortamına katılmak için bilgilerinizi giriniz.</p>
        </div>

        <?php if (!empty($existing_user)): ?>
        <div class="aurora-existing-banner">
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

        <div id="aurora-form-alert" class="aurora-form-alert" role="alert" aria-live="polite">
            <i class="fa-solid fa-triangle-exclamation mt-0.5 shrink-0"></i>
            <span id="aurora-form-alert-text"></span>
        </div>

        <form id="aurora-register-form" data-aurora-mode="register" action="<?= e(url_for('register')) ?>" method="POST" class="aurora-form" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <div class="aurora-field-group">
                <label for="reg_username" class="aurora-label">Kullanıcı Adı</label>
                <div class="aurora-input-wrap">
                    <span class="aurora-input-icon" aria-hidden="true">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input
                        id="reg_username"
                        type="text"
                        name="username"
                        value="<?= e($username ?? '') ?>"
                        required
                        autocomplete="username"
                        placeholder="ornek_ogrenci"
                        maxlength="64"
                        spellcheck="false"
                        class="aurora-input"
                    >
                </div>
                <p class="aurora-hint">Harf, rakam, alt çizgi (_), nokta (.) ve tire (-) içerebilir (3-64 karakter; boşluklar otomatik _ olur).</p>
                <p id="username-err" class="aurora-field-err" role="alert" aria-live="polite"></p>
            </div>

            <div class="aurora-field-group">
                <label for="reg_email" class="aurora-label">E-Posta Adresi</label>
                <div class="aurora-input-wrap">
                    <span class="aurora-input-icon" aria-hidden="true">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input
                        id="reg_email"
                        type="email"
                        name="email"
                        value="<?= e($email ?? '') ?>"
                        required
                        autocomplete="email"
                        placeholder="ogrenci@ohu.edu.tr"
                        spellcheck="false"
                        class="aurora-input"
                    >
                </div>
                <p class="aurora-hint">Platform bilgilendirmeleri ve hesap güvenliği için geçerli bir e-posta adresi giriniz.</p>
                <p id="email-err" class="aurora-field-err" role="alert" aria-live="polite"></p>
            </div>

            <div class="aurora-field-group">
                <label for="reg_password" class="aurora-label">Şifre</label>
                <div class="aurora-input-wrap">
                    <span class="aurora-input-icon" aria-hidden="true">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input
                        id="reg_password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                        class="aurora-input aurora-input--pass"
                    >
                    <button
                        class="aurora-eye-btn"
                        type="button"
                        data-toggle-target="reg_password"
                        aria-label="Şifreyi göster"
                        aria-pressed="false"
                    >
                        <svg class="eye-open" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg class="eye-closed" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
                <p id="password-err" class="aurora-field-err" role="alert" aria-live="polite"></p>

                <div class="aurora-rules-box font-mono">
                    <div class="text-[11px] text-slate-400 font-medium mb-0.5">Şifre Güvenlik Kriterleri:</div>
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

            <div class="aurora-field-group">
                <label for="reg_confirm_password" class="aurora-label">Şifre Tekrar</label>
                <div class="aurora-input-wrap">
                    <span class="aurora-input-icon" aria-hidden="true">
                        <i class="fa-solid fa-check-double"></i>
                    </span>
                    <input
                        id="reg_confirm_password"
                        type="password"
                        name="confirm_password"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                        class="aurora-input aurora-input--pass"
                    >
                    <button
                        class="aurora-eye-btn"
                        type="button"
                        data-toggle-target="reg_confirm_password"
                        aria-label="Şifreyi göster"
                        aria-pressed="false"
                    >
                        <svg class="eye-open" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg class="eye-closed" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
                <div id="rule_match" class="text-slate-500 flex items-center text-xs mt-1 font-mono hidden">
                    <i class="fa-regular fa-circle mr-2 text-[10px]"></i> <span id="rule_match_text">Şifreler eşleşiyor</span>
                </div>
                <p id="confirm-err" class="aurora-field-err" role="alert" aria-live="polite"></p>
            </div>

            <button id="aurora-submit-btn" type="submit" class="aurora-submit-btn">
                <span id="aurora-submit-label">Kayıt Ol</span>
            </button>
        </form>

        <div class="aurora-card-footer">
            Zaten hesabınız var mı?
            <a href="<?= e(url_for('login')) ?>" class="aurora-register-link">Giriş Yap</a>
        </div>
    </section>

    <section id="aurora-welcome" class="aurora-welcome" aria-hidden="true">
        <div class="aurora-status-pill font-mono">
            <span class="aurora-status-dot" aria-hidden="true"></span>
            <span id="aurora-status-text">NÖHÜ SİBER LAB &bull; KAYIT OLUŞTURULDU</span>
        </div>
        <h1 id="aurora-welcome-title" class="aurora-welcome-title">Hoş geldin, Ajan</h1>
        <p id="aurora-welcome-sub" class="aurora-welcome-sub">Sisteme güvenli bağlantı kuruldu. Panele yönlendiriliyorsunuz...</p>
    </section>
</div>
