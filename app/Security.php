<?php
declare(strict_types=1);

final class Security
{
    public static function initSession(string $baseDir): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $sessionDir = $baseDir . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'sessions';
        if (!is_dir($sessionDir)) {
            @mkdir($sessionDir, 0755, true);
        }
        if (is_dir($sessionDir) && is_writable($sessionDir)) {
            ini_set('session.save_path', $sessionDir);
        }

        $lifetime = 365 * 24 * 60 * 60;
        ini_set('session.gc_maxlifetime', (string)$lifetime);
        ini_set('session.cookie_lifetime', (string)$lifetime);
        ini_set('session.use_strict_mode', '1');

        session_name('cyberhub_session');
        session_set_cookie_params([
            'lifetime' => $lifetime,
            'path' => '/',
            'domain' => '',
            'secure' => is_https_request(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();

        if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    public static function csrfToken(): string
    {
        if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function resetSessionPreservingFlashes(array $newData): void
    {
        $flashes = $_SESSION['_flashes'] ?? [];
        $_SESSION = [];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        if ($flashes !== []) {
            $_SESSION['_flashes'] = $flashes;
        }
        foreach ($newData as $k => $v) {
            $_SESSION[$k] = $v;
        }
    }

    public static function verifyCsrfOrRedirect(?string $fallbackPath = null): void
    {
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        $submitted = (string)($_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRFTOKEN'] ?? ''));

        if ($sessionToken === '' || $submitted === '' || !hash_equals($sessionToken, $submitted)) {
            if (is_json_or_api_request((string)($_SERVER['REQUEST_URI'] ?? ''))) {
                json_response([
                    'success' => false,
                    'message' => 'Güvenlik oturumu yenilendi. Lütfen sayfayı yenileyip tekrar deneyin.',
                    'reload' => true,
                ], 400);
            }
            flash('Güvenlik oturumu yenilendi. Lütfen formu tekrar gönderin.', 'warning');
            if ($fallbackPath !== null && $fallbackPath !== '') {
                redirect_to($fallbackPath);
            }
            $ref = $_SERVER['HTTP_REFERER'] ?? '';
            $target = ($ref !== '' && is_safe_url($ref)) ? $ref : url_for('index');
            redirect_to($target);
        }
    }

    public static function sendSecurityHeaders(): void
    {
        header('X-Frame-Options: SAMEORIGIN');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    }

    public static function clientIp(): string
    {
        $forwarded = (string)($_SERVER['HTTP_X_FORWARDED_FOR'] ?? '');
        if ($forwarded !== '') {
            $parts = explode(',', $forwarded);
            $first = trim($parts[0]);
            if (filter_var($first, FILTER_VALIDATE_IP)) {
                return $first;
            }
        }
        return (string)($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
    }
}

final class RateLimiter
{
    public static function enforce(string $baseDir, string $bucket, int $limit, int $windowSec, string $path): void
    {
        $dir = $baseDir . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'ratelimit';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        $ip = Security::clientIp();
        $key = hash('sha256', $bucket . '|' . $ip);
        $file = $dir . DIRECTORY_SEPARATOR . $key . '.json';
        $now = time();
        $cutoff = $now - $windowSec;

        $fp = @fopen($file, 'c+');
        if ($fp === false) {
            return;
        }

        if (flock($fp, LOCK_EX)) {
            $raw = stream_get_contents($fp);
            $timestamps = is_string($raw) && $raw !== '' ? json_decode($raw, true) : [];
            if (!is_array($timestamps)) {
                $timestamps = [];
            }

            $timestamps = array_values(array_filter($timestamps, static fn($ts) => is_int($ts) && $ts >= $cutoff));

            if (count($timestamps) >= $limit) {
                flock($fp, LOCK_UN);
                fclose($fp);

                if (is_json_or_api_request($path)) {
                    json_response([
                        'success' => false,
                        'message' => 'Çok fazla istek yapıldı. Lütfen biraz bekleyip tekrar deneyin.',
                    ], 429);
                }

                flash('Kısa süre içinde çok fazla işlem denemesi yapıldı. Güvenliğiniz için lütfen biraz bekleyiniz.', 'danger');
                redirect_to(url_for('index'));
            }

            $timestamps[] = $now;
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, json_encode($timestamps));
            fflush($fp);
            flock($fp, LOCK_UN);
        }

        fclose($fp);
    }
}

function csrf_token(): string
{
    return Security::csrfToken();
}
