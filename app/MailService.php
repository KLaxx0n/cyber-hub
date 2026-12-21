<?php
declare(strict_types=1);

final class MailService
{
    public static function sendVerificationEmail(array $config, string $toEmail, string $username, string $code): array
    {
        $subject = "🛡️ NÖHÜ Siber Lab - Hesap Doğrulama Kodunuz: {$code}";
        $safeUser = e($username);
        $safeCode = e($code);

        $htmlBody = <<<HTML
        <!DOCTYPE html>
        <html lang="tr">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
        </head>
        <body style="margin: 0; padding: 30px 15px; background-color: #06090f; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #cbd5e1;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #06090f; margin: 0; padding: 0;">
                <tr>
                    <td align="center">
                        <table role="presentation" width="100%" style="max-width: 520px; background-color: #0f172a; border: 1px solid #1e293b; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.6);" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td style="background-color: #030712; padding: 26px 20px; text-align: center; border-bottom: 1px solid #1e293b; border-top: 3px solid #2563eb;">
                                    <div style="font-size: 11px; font-family: 'Courier New', monospace; color: #38bdf8; letter-spacing: 2px; margin-bottom: 6px; text-transform: uppercase;">
                                        [ NÖHÜ SİBER GÜVENLİK LABORATUVARI ]
                                    </div>
                                    <h1 style="margin: 0; font-size: 18px; font-weight: 700; color: #ffffff; letter-spacing: 0.5px;">
                                        Kimlik Doğrulama Servisi
                                    </h1>
                                    <p style="margin: 5px 0 0; font-size: 12px; color: #64748b;">
                                        Bilgi Teknolojileri Güvenliği Bölümü &bull; Güvenlik Altyapısı
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 32px 28px; background-color: #0f172a; text-align: center;">
                                    <p style="margin: 0 0 16px; font-size: 15px; color: #f1f5f9; text-align: left;">
                                        Merhaba <strong style="color: #38bdf8; font-family: 'Courier New', monospace;">{$safeUser}</strong>,
                                    </p>
                                    <p style="margin: 0 0 24px; font-size: 13px; color: #94a3b8; line-height: 1.6; text-align: left;">
                                        Siber Güvenlik Eğitim Platformuna (Red Team & Blue Team Hub) kaydınızı tamamlamak ve hesabınızı aktifleştirmek için 6 haneli güvenlik kodunuz oluşturuldu:
                                    </p>
                                    <div style="background-color: #030712; border: 2px dashed #0284c7; border-radius: 8px; padding: 20px 15px; margin: 24px 0; text-align: center;">
                                        <div style="font-size: 10px; color: #64748b; font-family: 'Courier New', monospace; letter-spacing: 2px; margin-bottom: 8px;">
                                            // SECURITY_VERIFICATION_TOKEN
                                        </div>
                                        <div style="font-size: 32px; font-weight: 800; letter-spacing: 8px; color: #38bdf8; font-family: 'Courier New', Consolas, monospace; display: inline-block;">
                                            {$safeCode}
                                        </div>
                                        <div style="font-size: 11px; color: #10b981; font-family: 'Courier New', monospace; margin-top: 8px;">
                                            &bull; STATUS: ACTIVE_PENDING_CONFIRMATION
                                        </div>
                                    </div>
                                    <div style="background-color: #1a1015; border-left: 3px solid #dc2626; border-radius: 4px; padding: 12px 14px; margin-top: 20px; text-align: left;">
                                        <div style="font-size: 11px; font-weight: 600; color: #f87171; margin-bottom: 2px;">
                                            ⚠️ Güvenlik Uyarısı
                                        </div>
                                        <div style="font-size: 11px; color: #cbd5e1; line-height: 1.4;">
                                            Bu kod tek kullanımlıktır ve 15 dakika geçerlidir. Güvenliğiniz için bu anahtarı kimseyle paylaşmayınız.
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="background-color: #030712; padding: 18px 20px; text-align: center; font-size: 11px; color: #475569; border-top: 1px solid #1e293b; font-family: 'Courier New', monospace;">
                                    &copy; 2026 Niğde Ömer Halisdemir Üniversitesi &bull; NÖHÜ Siber Lab
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </body>
        </html>
        HTML;

        return self::dispatch($config['mail'], $toEmail, $username, $subject, $htmlBody, 'Doğrulama kodu başarıyla e-posta adresinize gönderildi.');
    }

    public static function sendPasswordResetEmail(array $config, string $toEmail, string $username, string $resetCode): array
    {
        $subject = "🔐 NÖHÜ Siber Lab - Şifre Sıfırlama Kodunuz: {$resetCode}";
        $safeUser = e($username);
        $safeCode = e($resetCode);

        $htmlBody = <<<HTML
        <!DOCTYPE html>
        <html lang="tr">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
        </head>
        <body style="margin: 0; padding: 30px 15px; background-color: #06090f; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #cbd5e1;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #06090f; margin: 0; padding: 0;">
                <tr>
                    <td align="center">
                        <table role="presentation" width="100%" style="max-width: 520px; background-color: #0f172a; border: 1px solid #1e293b; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.6);" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td style="background-color: #030712; padding: 26px 20px; text-align: center; border-bottom: 1px solid #1e293b; border-top: 3px solid #f59e0b;">
                                    <div style="font-size: 11px; font-family: 'Courier New', monospace; color: #fbbf24; letter-spacing: 2px; margin-bottom: 6px; text-transform: uppercase;">
                                        [ NÖHÜ SİBER GÜVENLİK LABORATUVARI ]
                                    </div>
                                    <h1 style="margin: 0; font-size: 18px; font-weight: 700; color: #ffffff; letter-spacing: 0.5px;">
                                        Hesap Şifresi Sıfırlama Talebi
                                    </h1>
                                    <p style="margin: 5px 0 0; font-size: 12px; color: #64748b;">
                                        Güvenlik Operasyonları &bull; Kimlik Doğrulama
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 32px 28px; background-color: #0f172a; text-align: center;">
                                    <p style="margin: 0 0 16px; font-size: 15px; color: #f1f5f9; text-align: left;">
                                        Merhaba <strong style="color: #fbbf24; font-family: 'Courier New', monospace;">{$safeUser}</strong>,
                                    </p>
                                    <p style="margin: 0 0 24px; font-size: 13px; color: #94a3b8; line-height: 1.6; text-align: left;">
                                        Hesabınız için şifre sıfırlama veya şifre güncelleme talebinde bulunuldu. Yeni şifrenizi tanımlamak için aşağıdaki 6 haneli tek kullanımlık güvenlik kodunu kullanabilirsiniz:
                                    </p>
                                    <div style="background-color: #030712; border: 2px dashed #d97706; border-radius: 8px; padding: 20px 15px; margin: 24px 0; text-align: center;">
                                        <div style="font-size: 10px; color: #64748b; font-family: 'Courier New', monospace; letter-spacing: 2px; margin-bottom: 8px;">
                                            // PASSWORD_RESET_TOKEN
                                        </div>
                                        <div style="font-size: 32px; font-weight: 800; letter-spacing: 8px; color: #fbbf24; font-family: 'Courier New', Consolas, monospace; display: inline-block;">
                                            {$safeCode}
                                        </div>
                                        <div style="font-size: 11px; color: #38bdf8; font-family: 'Courier New', monospace; margin-top: 8px;">
                                            &bull; GEÇERLİLİK: 15 DAKİKA
                                        </div>
                                    </div>
                                    <div style="background-color: #1a1015; border-left: 3px solid #f59e0b; border-radius: 4px; padding: 12px 14px; margin-top: 20px; text-align: left;">
                                        <div style="font-size: 11px; font-weight: 600; color: #fbbf24; margin-bottom: 2px;">
                                            ⚠️ Güvenlik Bilgilendirmesi
                                        </div>
                                        <div style="font-size: 11px; color: #cbd5e1; line-height: 1.4;">
                                            Bu talebi siz yapmadıysanız lütfen endişelenmeyiniz. Mevcut şifreniz siz yeni bir şifre tanımlayana kadar değişmeyecektir. Kodunuzu kimseyle paylaşmayınız.
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="background-color: #030712; padding: 18px 20px; text-align: center; font-size: 11px; color: #475569; border-top: 1px solid #1e293b; font-family: 'Courier New', monospace;">
                                    &copy; 2026 Niğde Ömer Halisdemir Üniversitesi &bull; NÖHÜ Siber Lab
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </body>
        </html>
        HTML;

        return self::dispatch($config['mail'], $toEmail, $username, $subject, $htmlBody, 'Şifre sıfırlama kodu başarıyla e-posta adresinize gönderildi.');
    }

    public static function sendFeedbackNotificationEmail(
        array $config,
        string $senderName,
        string $senderEmail,
        string $category,
        int $rating,
        string $message,
        string $targetEmail = 'iletisim@nöhü-cyberhub.com.tr'
    ): array {
        $safeName = e($senderName ?: 'Ziyaretçi');
        $safeEmail = e($senderEmail ?: 'Belirtilmedi');
        $safeCat = e($category ?: 'Genel');
        $safeMsg = nl2br(e($message));
        $safeRating = max(1, min(5, $rating));
        $starsText = str_repeat('★', $safeRating) . str_repeat('☆', 5 - $safeRating);
        $subject = "💬 NÖHÜ CyberHub Yeni Geri Bildirim [{$category}] - {$senderName}";

        $htmlBody = <<<HTML
        <!DOCTYPE html>
        <html lang="tr">
        <head><meta charset="utf-8"></head>
        <body style="margin:0;padding:24px;background:#06090f;font-family:Arial,sans-serif;color:#e2e8f0;">
            <div style="max-width:560px;margin:0 auto;background:#0f172a;border:1px solid #1e293b;border-radius:12px;overflow:hidden;">
                <div style="background:#030712;padding:20px;border-bottom:1px solid #1e293b;border-top:3px solid #06b6d4;">
                    <div style="font-size:11px;color:#22d3ee;font-family:monospace;letter-spacing:1.5px;">[ NÖHÜ CYBERHUB GERİ BİLDİRİM ]</div>
                    <h2 style="margin:6px 0 0;color:#ffffff;font-size:18px;">Yeni Kullanıcı Geri Dönüşü</h2>
                </div>
                <div style="padding:22px;font-size:13px;line-height:1.6;">
                    <p style="margin:0 0 8px;"><strong>Gönderen:</strong> {$safeName}</p>
                    <p style="margin:0 0 8px;"><strong>Yanıt E-Postası:</strong> {$safeEmail}</p>
                    <p style="margin:0 0 8px;"><strong>Kategori:</strong> {$safeCat}</p>
                    <p style="margin:0 0 14px;"><strong>Değerlendirme:</strong> {$starsText} ({$safeRating}/5)</p>
                    <div style="padding:14px;background:#030712;border:1px solid #334155;border-radius:8px;color:#cbd5e1;">
                        {$safeMsg}
                    </div>
                </div>
            </div>
        </body>
        </html>
        HTML;

        return self::dispatch($config['mail'], $targetEmail, 'CyberHub Admin', $subject, $htmlBody, 'Geri bildirim e-postası gönderildi.');
    }

    /** Son gönderim denemesinin adım adım sonuçları (tanı için). */
    private static array $lastTrail = [];

    public static function lastTrail(): array
    {
        return self::$lastTrail;
    }

    private static function logFailure(array $mailCfg, string $toEmail, string $summary): void
    {
        $line = '[' . gmdate('Y-m-d H:i:s') . " UTC] to={$toEmail} :: {$summary} :: " . implode(' | ', self::$lastTrail);
        error_log('[CyberHub Mail] ' . $line);
        $dir = (string)($mailCfg['log_dir'] ?? (dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage'));
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        @file_put_contents($dir . DIRECTORY_SEPARATOR . 'mail_errors.log', $line . "\n", FILE_APPEND | LOCK_EX);
    }

    private static function dispatch(array $mailCfg, string $toEmail, string $username, string $subject, string $htmlBody, string $successMsg): array
    {
        self::$lastTrail = [];
        // Tüm SMTP denemeleri bitmeden PHP'nin 30 sn sınırına takılıp sayfanın çökmesini önle
        @set_time_limit(90);
        $startedAt = microtime(true);
        $budgetSeconds = 25.0;

        // 1. Öncelik: Kurumsal SMTP (iletisim@nöhü-cyberhub.com.tr / smtp.turkticaret.net)
        $smtpUser = trim((string)($mailCfg['username'] ?? ''));
        if ($smtpUser === '') {
            $smtpUser = 'iletisim@nöhü-cyberhub.com.tr';
        }
        $smtpPass = (string)($mailCfg['password'] ?? '');
        if (trim($smtpPass) === '') {
            $envPass = getenv('MAIL_PASSWORD');
            $smtpPass = is_string($envPass) ? $envPass : '';
        }
        $rawServer = trim((string)($mailCfg['server'] ?? ''));
        $configuredServer = self::toAsciiHost($rawServer);
        $configuredPort = (int)($mailCfg['port'] ?? 587);
        $useSsl = !empty($mailCfg['use_ssl']);
        $asciiUser = self::toAsciiEmail($smtpUser);
        $userDomain = str_contains($asciiUser, '@') ? explode('@', $asciiUser, 2)[1] : '';

        $lastSmtpErr = '';
        if (trim($smtpPass) !== '') {
            $hosts = [];
            if ($configuredServer !== '' && !in_array(strtolower($configuredServer), ['smtp.example.com', 'example.com', 'smtp.gmail.com'], true)) {
                $hosts[] = $configuredServer;
            }
            // Paylaşımlı hostingte dış SMTP portları çoğu zaman kapalıdır; sunucunun kendi mail servisi (localhost / mail.alanadı) çalışır
            $fallbacks = ['smtp.turkticaret.net', 'localhost'];
            if ($userDomain !== '') {
                $fallbacks[] = 'mail.' . $userDomain;
            }
            $fallbacks[] = 'mail.turkticaret.net';
            foreach ($fallbacks as $fallbackHost) {
                if (!in_array($fallbackHost, $hosts, true)) {
                    $hosts[] = $fallbackHost;
                }
            }

            $attempts = ($useSsl || $configuredPort === 465)
                ? [[$configuredPort ?: 465, true], [587, false]]
                : [[$configuredPort ?: 587, false], [465, true]];

            $stopRetries = false;
            foreach ($hosts as $host) {
                if ($stopRetries) {
                    break;
                }
                foreach ($attempts as [$port, $implicitSsl]) {
                    if ((microtime(true) - $startedAt) > $budgetSeconds) {
                        self::$lastTrail[] = 'SMTP süre sınırı aşıldı, diğer yöntemlere geçiliyor';
                        $stopRetries = true;
                        break;
                    }
                    [$smtpOk, $smtpErr, $fatalAuthOrPolicy] = self::sendViaSmtp($host, $port, $implicitSsl, $smtpUser, $smtpPass, $toEmail, $subject, $htmlBody);
                    if ($smtpOk) {
                        self::$lastTrail[] = "{$host}:{$port} => OK";
                        return [true, $successMsg];
                    }
                    $lastSmtpErr = "{$host}:{$port} => {$smtpErr}";
                    self::$lastTrail[] = $lastSmtpErr;
                    if ($fatalAuthOrPolicy) {
                        // Yanlış şifre / reddedilen gönderici: aynı hesapla başka sunucuları denemek anlamsız
                        $stopRetries = true;
                        break;
                    }
                }
            }
        } else {
            self::$lastTrail[] = 'SMTP atlandı: mail şifresi (config.php mail.password / MAIL_PASSWORD) boş';
        }

        // 2. Yedek: Brevo REST API
        if (!empty($mailCfg['brevo_api_key'])) {
            [$ok, $msg] = self::sendViaBrevo($mailCfg['brevo_api_key'], $toEmail, $username, $subject, $htmlBody, $successMsg);
            self::$lastTrail[] = 'Brevo => ' . ($ok ? 'OK' : $msg);
            if ($ok) {
                return [true, $msg];
            }
        }

        // 3. Yedek: Resend REST API
        if (!empty($mailCfg['resend_api_key'])) {
            [$ok, $msg] = self::sendViaResend($mailCfg['resend_api_key'], $toEmail, $subject, $htmlBody, $successMsg);
            self::$lastTrail[] = 'Resend => ' . ($ok ? 'OK' : $msg);
            if ($ok) {
                return [true, $msg];
            }
        }

        // 4. Son çare: hostingin kendi PHP mail() / sendmail servisi
        if (empty($mailCfg['disable_php_mail']) && function_exists('mail')) {
            $ok = self::sendViaPhpMail($asciiUser, $smtpUser, $toEmail, $subject, $htmlBody);
            self::$lastTrail[] = 'PHP mail() => ' . ($ok ? 'OK' : 'başarısız');
            if ($ok) {
                return [true, $successMsg];
            }
        }

        $summary = trim($smtpPass) === ''
            ? 'SMTP e-posta şifresi (MAIL_PASSWORD) yapılandırılmamış.'
            : 'E-posta sunucusuna bağlanılamadı. (' . ($lastSmtpErr ?: 'unknown') . ')';
        self::logFailure($mailCfg, $toEmail, $summary);
        return [false, $summary];
    }

    private static function sendViaPhpMail(string $asciiFrom, string $displayFrom, string $toEmail, string $subject, string $htmlBody): bool
    {
        $to = self::toAsciiEmail($toEmail);
        $headers = implode("\r\n", [
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
            'From: =?UTF-8?B?' . base64_encode($displayFrom) . '?= <' . $asciiFrom . '>',
            'Reply-To: ' . $asciiFrom,
        ]);
        $encodedSubj = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $params = preg_match('/^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+$/', $asciiFrom) ? '-f' . $asciiFrom : '';
        return @mail($to, $encodedSubj, chunk_split(base64_encode($htmlBody)), $headers, $params);
    }

    /** Süper yönetici tanı sayfası için: test maili gönderir ve tüm adımları döndürür. */
    public static function sendTestEmail(array $config, string $toEmail): array
    {
        $subject = 'NÖHÜ CyberHub - Mail test (' . gmdate('H:i:s') . ' UTC)';
        $body = '<p>Bu bir test mesajıdır. Bu maili aldıysanız doğrulama kodları da gönderilebilir.</p>';
        [$ok, $msg] = self::dispatch($config['mail'] ?? [], $toEmail, 'Admin', $subject, $body, 'Test maili gönderildi.');
        return [$ok, $msg, self::$lastTrail];
    }

    private static function toAsciiHost(string $host): string
    {
        $host = trim($host);
        if ($host === '') {
            return '';
        }
        $lower = mb_strtolower($host, 'UTF-8');
        if ($lower === 'mail.nöhü-cyberhub.com.tr') {
            return 'mail.xn--nh-cyberhub-rfb3f.com.tr';
        }
        if ($lower === 'nöhü-cyberhub.com.tr') {
            return 'xn--nh-cyberhub-rfb3f.com.tr';
        }
        if (function_exists('idn_to_ascii')) {
            $ascii = @idn_to_ascii($host, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
            if (is_string($ascii) && $ascii !== '') {
                return $ascii;
            }
        }
        return $host;
    }

    private static function toAsciiEmail(string $email): string
    {
        $email = trim($email);
        if ($email === '' || !str_contains($email, '@')) {
            return $email;
        }
        [$local, $domain] = explode('@', $email, 2);
        $domainLower = mb_strtolower($domain, 'UTF-8');
        if ($domainLower === 'nöhü-cyberhub.com.tr') {
            return $local . '@xn--nh-cyberhub-rfb3f.com.tr';
        }
        if (function_exists('idn_to_ascii')) {
            $ascii = @idn_to_ascii($domain, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
            if (is_string($ascii) && $ascii !== '') {
                return $local . '@' . $ascii;
            }
        }
        return $email;
    }

    private static function sendViaBrevo(string $apiKey, string $toEmail, string $username, string $subject, string $htmlBody, string $successMsg): array
    {
        if (!function_exists('curl_init')) {
            return [false, 'cURL unavailable'];
        }
        $asciiTo = self::toAsciiEmail($toEmail);
        $ch = curl_init('https://api.brevo.com/v3/smtp/email');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => [
                'api-key: ' . $apiKey,
                'Content-Type: application/json',
                'Accept: application/json',
                'User-Agent: NOHU-CyberHub/1.0',
            ],
            CURLOPT_POSTFIELDS => json_encode([
                'sender' => ['name' => 'iletisim@nöhü-cyberhub.com.tr', 'email' => 'iletisim@xn--nh-cyberhub-rfb3f.com.tr'],
                'to' => [['email' => $asciiTo, 'name' => $username ?: $toEmail]],
                'subject' => $subject,
                'htmlContent' => $htmlBody,
            ], JSON_UNESCAPED_UNICODE),
        ]);
        curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($code >= 200 && $code < 300) ? [true, $successMsg] : [false, "Brevo API HTTP {$code}"];
    }

    private static function sendViaResend(string $apiKey, string $toEmail, string $subject, string $htmlBody, string $successMsg): array
    {
        if (!function_exists('curl_init')) {
            return [false, 'cURL unavailable'];
        }
        $ch = curl_init('https://api.resend.com/emails');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $apiKey,
                'Content-Type: application/json',
                'User-Agent: NOHU-CyberHub/1.0',
            ],
            CURLOPT_POSTFIELDS => json_encode([
                'from' => 'NÖHÜ Siber Lab <onboarding@resend.dev>',
                'to' => [$toEmail],
                'subject' => $subject,
                'html' => $htmlBody,
            ], JSON_UNESCAPED_UNICODE),
        ]);
        curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($code >= 200 && $code < 300) ? [true, $successMsg] : [false, "Resend API HTTP {$code}"];
    }

    private static function sendViaSmtp(
        string $host,
        int $port,
        bool $implicitSsl,
        string $user,
        string $pass,
        string $to,
        string $subject,
        string $htmlBody
    ): array {
        // Önce doğrulanmış TLS ile dene; yalnızca bağlantı/TLS el sıkışma hatasında verify_peer=false yedeğini dene
        [$ok, $err1, $fatal1] = self::sendViaSmtpAttempt($host, $port, $implicitSsl, $user, $pass, $to, $subject, $htmlBody, true);
        if ($ok) {
            return [true, 'OK', false];
        }
        if ($fatal1 || !(str_starts_with($err1, 'TLS_HANDSHAKE_FAIL') || (str_starts_with($err1, 'CONNECT_FAIL') && $implicitSsl))) {
            return [false, $err1, $fatal1];
        }
        return self::sendViaSmtpAttempt($host, $port, $implicitSsl, $user, $pass, $to, $subject, $htmlBody, false);
    }

    private static function sendViaSmtpAttempt(
        string $host,
        int $port,
        bool $implicitSsl,
        string $user,
        string $pass,
        string $to,
        string $subject,
        string $htmlBody,
        bool $verifyPeer
    ): array {
        $asciiUser = self::toAsciiEmail($user);
        $to = self::toAsciiEmail($to);
        $remote = ($implicitSsl ? 'ssl://' : 'tcp://') . $host . ':' . $port;
        $ctx = stream_context_create([
            'ssl' => [
                'verify_peer' => $verifyPeer,
                'verify_peer_name' => $verifyPeer,
                'allow_self_signed' => !$verifyPeer,
            ],
        ]);
        $errno = 0;
        $errstr = '';
        $fp = @stream_socket_client($remote, $errno, $errstr, 4, STREAM_CLIENT_CONNECT, $ctx);
        if (!$fp) {
            return [false, "CONNECT_FAIL({$errno}): {$errstr}", false];
        }
        stream_set_timeout($fp, 4);

        $readResp = static function () use ($fp): array {
            $lines = '';
            $code = 0;
            while (($line = fgets($fp, 1024)) !== false) {
                $lines .= $line;
                if (preg_match('/^(\d{3})([ \-])/', $line, $m)) {
                    $code = (int)$m[1];
                    if ($m[2] === ' ') {
                        break;
                    }
                } else {
                    break;
                }
            }
            return [$code, trim(preg_replace('/\s+/', ' ', $lines) ?? $lines)];
        };
        $cmd = static function (string $line) use ($fp, $readResp): array {
            fwrite($fp, $line . "\r\n");
            return $readResp();
        };

        try {
            [$bannerCode, $bannerMsg] = $readResp();
            if ($bannerCode !== 220) {
                fclose($fp);
                return [false, "BANNER({$bannerCode}): {$bannerMsg}", false];
            }
            $ehloHost = preg_replace('/[^A-Za-z0-9.\-]/', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost')) ?: 'localhost';
            [$ehloCode, $ehloMsg] = $cmd('EHLO ' . $ehloHost);
            if ($ehloCode !== 250) {
                fclose($fp);
                return [false, "EHLO({$ehloCode}): {$ehloMsg}", false];
            }
            if (!$implicitSsl) {
                [$tlsCode, $tlsMsg] = $cmd('STARTTLS');
                if ($tlsCode !== 220) {
                    fclose($fp);
                    return [false, "STARTTLS({$tlsCode}): {$tlsMsg}", false];
                }
                $cryptoMethods = STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
                if (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT')) {
                    $cryptoMethods |= STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
                }
                if (!@stream_socket_enable_crypto($fp, true, $cryptoMethods) && !@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    fclose($fp);
                    return [false, 'TLS_HANDSHAKE_FAIL', false];
                }
                [$ehlo2Code, $ehlo2Msg] = $cmd('EHLO ' . $ehloHost);
                if ($ehlo2Code !== 250) {
                    fclose($fp);
                    return [false, "EHLO2({$ehlo2Code}): {$ehlo2Msg}", false];
                }
            }

            // Kimlik doğrulama: AUTH PLAIN (Punycode); 535 dönerse diğer portları boşuna deneme
            $plainToken = base64_encode("\0{$asciiUser}\0{$pass}");
            [$pCode, $pMsg] = $cmd('AUTH PLAIN ' . $plainToken);
            if ($pCode !== 235) {
                if (in_array($pCode, [500, 502, 504], true)) {
                    [$lCode, $lMsg] = $cmd('AUTH LOGIN');
                    if ($lCode !== 334) {
                        fclose($fp);
                        return [false, "AUTH_LOGIN({$lCode}): {$lMsg}", false];
                    }
                    [$uCode, $uMsg] = $cmd(base64_encode($asciiUser));
                    if ($uCode !== 334) {
                        fclose($fp);
                        return [false, "AUTH_LOGIN_USER({$uCode}): {$uMsg}", true];
                    }
                    [$pwCode, $pwMsg] = $cmd(base64_encode($pass));
                    if ($pwCode !== 235) {
                        fclose($fp);
                        return [false, "AUTH_LOGIN_PASS({$pwCode}): {$pwMsg}", $pwCode === 535];
                    }
                } else {
                    fclose($fp);
                    return [false, "AUTH_PLAIN({$pCode}): {$pMsg}", $pCode === 535];
                }
            }

            [$mfCode, $mfMsg] = $cmd('MAIL FROM:<' . $asciiUser . '>');
            if ($mfCode !== 250) {
                fclose($fp);
                return [false, "MAIL_FROM({$mfCode}): {$mfMsg}", true];
            }
            [$rtCode, $rtMsg] = $cmd('RCPT TO:<' . $to . '>');
            if ($rtCode !== 250 && $rtCode !== 251) {
                fclose($fp);
                return [false, "RCPT_TO({$rtCode}): {$rtMsg}", true];
            }
            [$dtCode, $dtMsg] = $cmd('DATA');
            if ($dtCode !== 354) {
                fclose($fp);
                return [false, "DATA({$dtCode}): {$dtMsg}", false];
            }

            $domain = str_contains($asciiUser, '@') ? explode('@', $asciiUser, 2)[1] : 'localhost';
            $msgId = '<' . bin2hex(random_bytes(12)) . '@' . $domain . '>';
            $encodedSubj = '=?UTF-8?B?' . base64_encode($subject) . '?=';
            $fromHeader = '=?UTF-8?B?' . base64_encode($user) . '?= <' . $asciiUser . '>';
            $headers = [
                'Date: ' . date(DATE_RFC2822),
                'Message-ID: ' . $msgId,
                'From: ' . $fromHeader,
                'Reply-To: ' . $asciiUser,
                'To: <' . $to . '>',
                'Subject: ' . $encodedSubj,
                'MIME-Version: 1.0',
                'Content-Type: text/html; charset=UTF-8',
                'Content-Transfer-Encoding: base64',
            ];
            $msgData = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($htmlBody));
            $msgData = preg_replace('/^\./m', '..', $msgData);
            fwrite($fp, $msgData . "\r\n.\r\n");
            [$dataCode, $dataMsg] = $readResp();
            $cmd('QUIT');
            fclose($fp);
            if ($dataCode === 250) {
                return [true, 'OK', false];
            }
            return [false, "DATA_END({$dataCode}): {$dataMsg}", false];
        } catch (Throwable $ex) {
            @fclose($fp);
            return [false, 'EXCEPTION: ' . $ex->getMessage(), false];
        }
    }
}
