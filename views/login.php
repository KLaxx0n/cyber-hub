<?php
$title = 'Giriş Yap - CyberHub Platformu';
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

$nextParam = $_GET['next'] ?? '';
$actionUrl = $nextParam !== '' ? url_for('login', ['next' => $nextParam]) : url_for('login');
?>
<div class="aurora-stage">
    <section id="aurora-card" class="aurora-card" aria-labelledby="aurora-card-title">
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
            <h2 id="aurora-card-title" class="aurora-card-title">Öğrenci Girişi</h2>
            <p class="aurora-card-subtitle">Platforma erişmek için bilgilerinizi giriniz.</p>
        </div>

        <div id="aurora-form-alert" class="aurora-form-alert" role="alert" aria-live="polite">
            <i class="fa-solid fa-triangle-exclamation mt-0.5 shrink-0"></i>
            <span id="aurora-form-alert-text"></span>
        </div>

        <form id="aurora-login-form" action="<?= e($actionUrl) ?>" method="POST" class="aurora-form" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <div class="aurora-field-group">
                <label for="login_id" class="aurora-label">Kullanıcı Adı veya E-Posta</label>
                <div class="aurora-input-wrap">
                    <span class="aurora-input-icon" aria-hidden="true">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input
                        id="login_id"
                        type="text"
                        name="login_id"
                        value="<?= e($login_id ?? '') ?>"
                        required
                        autocomplete="username"
                        placeholder="kullanıcı adı veya e-posta"
                        spellcheck="false"
                        class="aurora-input"
                    >
                </div>
                <p id="login-err" class="aurora-field-err" role="alert" aria-live="polite"></p>
            </div>

            <div class="aurora-field-group">
                <div class="aurora-label-row">
                    <label for="pass" class="aurora-label">Şifre</label>
                    <a href="<?= e(url_for('forgot_password')) ?>" class="aurora-forgot-link font-mono">
                        Şifremi Unuttum?
                    </a>
                </div>
                <div class="aurora-input-wrap">
                    <span class="aurora-input-icon" aria-hidden="true">
                        <i class="fa-solid fa-key"></i>
                    </span>
                    <input
                        id="pass"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="aurora-input aurora-input--pass"
                    >
                    <button
                        id="aurora-toggle-pass"
                        class="aurora-eye-btn"
                        type="button"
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
                <p id="pass-err" class="aurora-field-err" role="alert" aria-live="polite"></p>
            </div>

            <button id="aurora-submit-btn" type="submit" class="aurora-submit-btn">
                <span id="aurora-submit-label">Giriş Yap</span>
            </button>
        </form>

        <div class="aurora-card-footer">
            Hesabınız yok mu?
            <a href="<?= e(url_for('register')) ?>" class="aurora-register-link">Kayıt Ol</a>
        </div>
    </section>

    <section id="aurora-welcome" class="aurora-welcome" aria-hidden="true">
        <div class="aurora-status-pill font-mono">
            <span class="aurora-status-dot" aria-hidden="true"></span>
            <span id="aurora-status-text">NÖHÜ SİBER LAB &bull; ERİŞİM ONAYLANDI</span>
        </div>
        <h1 id="aurora-welcome-title" class="aurora-welcome-title">Hoş geldin, Ajan</h1>
        <p id="aurora-welcome-sub" class="aurora-welcome-sub">Sisteme güvenli bağlantı kuruldu. Panele yönlendiriliyorsunuz...</p>
    </section>
</div>
