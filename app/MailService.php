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

    private static function dispatch(array $mailCfg, string $toEmail, string $username, string $subject, string $htmlBody, string $successMsg): array
    {
        // 1. Öncelik: Kurumsal SMTP (iletisim@nöhü-cyberhub.com.tr / smtp.turkticaret.net)
        $smtpUser = trim((string)($mailCfg['username'] ?? ''));
        if ($smtpUser === '') {
            $smtpUser = 'iletisim@nöhü-cyberhub.com.tr';
        }
        $smtpPass = trim((string)($mailCfg['password'] ?? ''));
        $rawServer = trim((string)($mailCfg['server'] ?? ''));
        $configuredServer = self::toAsciiHost($rawServer);
        $configuredPort = (int)($mailCfg['port'] ?? 587);
        $useSsl = !empty($mailCfg['use_ssl']);

        if ($smtpPass !== '') {
            $hosts = [];
            if ($configuredServer !== '' && !in_array(strtolower($configuredServer), ['smtp.example.com', 'example.com', 'smtp.gmail.com'], true)) {
                $hosts[] = $configuredServer;
            }
            foreach (['smtp.turkticaret.net', 'mail.turkticaret.net'] as $fallbackHost) {
                if (!in_array($fallbackHost, $hosts, true)) {
                    $hosts[] = $fallbackHost;
                }
            }

            $attempts = ($useSsl || $configuredPort === 465)
                ? [[$configuredPort ?: 465, true], [587, false]]
                : [[$configuredPort ?: 587, false], [465, true]];

            foreach ($hosts as $host) {
                foreach ($attempts as [$port, $implicitSsl]) {
                    if (self::sendViaSmtp($host, $port, $implicitSsl, $smtpUser, $smtpPass, $toEmail, $subject, $htmlBody)) {
                        return [true, $successMsg];
                    }
                }
            }
        }

        // 2. Yedek: Brevo REST API
        if (!empty($mailCfg['brevo_api_key'])) {
            [$ok, $msg] = self::sendViaBrevo($mailCfg['brevo_api_key'], $toEmail, $username, $subject, $htmlBody, $successMsg);
            if ($ok) {
                return [true, $msg];
            }
        }

        // 3. Yedek: Resend REST API
        if (!empty($mailCfg['resend_api_key'])) {
            [$ok, $msg] = self::sendViaResend($mailCfg['resend_api_key'], $toEmail, $subject, $htmlBody, $successMsg);
            if ($ok) {
                return [true, $msg];
            }
        }

        if ($smtpPass === '') {
            return [false, 'SMTP e-posta şifresi (MAIL_PASSWORD) yapılandırılmamış.'];
        }

        return [false, 'E-posta sunucusuna bağlanılamadı.'];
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
                'sender' => ['name' => 'NÖHÜ Siber Lab', 'email' => 'iletisim@xn--nh-cyberhub-rfb3f.com.tr'],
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
    ): bool {
        // Önce doğrulanmış TLS ile dene; Windows/IIS PHP'de openssl.cafile eksikse güvenli yedek olarak ikinci denemeyi yap
        if (self::sendViaSmtpAttempt($host, $port, $implicitSsl, $user, $pass, $to, $subject, $htmlBody, true)) {
            return true;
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
    ): bool {
        $user = self::toAsciiEmail($user);
        $to = self::toAsciiEmail($to);
        $remote = ($implicitSsl ? 'ssl://' : 'tcp://') . $host . ':' . $port;
        $ctx = stream_context_create([
            'ssl' => [
                'verify_peer' => $verifyPeer,
                'verify_peer_name' => $verifyPeer,
                'allow_self_signed' => !$verifyPeer,
            ],
        ]);
        $fp = @stream_socket_client($remote, $errno, $errstr, 8, STREAM_CLIENT_CONNECT, $ctx);
        if (!$fp) {
            return false;
        }
        stream_set_timeout($fp, 8);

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
            return [$code, $lines];
        };
        $cmd = static function (string $line) use ($fp, $readResp): int {
            fwrite($fp, $line . "\r\n");
            return $readResp()[0];
        };

        try {
            if ($readResp()[0] !== 220) {
                fclose($fp);
                return false;
            }
            $ehloHost = preg_replace('/[^A-Za-z0-9.\-]/', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost')) ?: 'localhost';
            if ($cmd('EHLO ' . $ehloHost) !== 250) {
                fclose($fp);
                return false;
            }
            if (!$implicitSsl) {
                if ($cmd('STARTTLS') !== 220) {
                    fclose($fp);
                    return false;
                }
                if (!@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    fclose($fp);
                    return false;
                }
                if ($cmd('EHLO ' . $ehloHost) !== 250) {
                    fclose($fp);
                    return false;
                }
            }

            if ($cmd('AUTH LOGIN') !== 334) {
                fclose($fp);
                return false;
            }
            if ($cmd(base64_encode($user)) !== 334) {
                fclose($fp);
                return false;
            }
            if ($cmd(base64_encode($pass)) !== 235) {
                fclose($fp);
                return false;
            }
            if ($cmd('MAIL FROM:<' . $user . '>') !== 250) {
                fclose($fp);
                return false;
            }
            if ($cmd('RCPT TO:<' . $to . '>') !== 250) {
                fclose($fp);
                return false;
            }
            if ($cmd('DATA') !== 354) {
                fclose($fp);
                return false;
            }

            $encodedSubj = '=?UTF-8?B?' . base64_encode($subject) . '?=';
            $fromHeader = '=?UTF-8?B?' . base64_encode('NÖHÜ Siber Güvenlik Lab') . '?= <' . $user . '>';
            $headers = [
                'Date: ' . date(DATE_RFC2822),
                'From: ' . $fromHeader,
                'To: <' . $to . '>',
                'Subject: ' . $encodedSubj,
                'MIME-Version: 1.0',
                'Content-Type: text/html; charset=UTF-8',
                'Content-Transfer-Encoding: base64',
            ];
            $msgData = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($htmlBody));
            $msgData = preg_replace('/^\./m', '..', $msgData);
            fwrite($fp, $msgData . "\r\n.\r\n");
            $dataCode = $readResp()[0];
            $cmd('QUIT');
            fclose($fp);
            return $dataCode === 250;
        } catch (Throwable) {
            @fclose($fp);
            return false;
        }
    }
}
