<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function json_attr(mixed $value): string
{
    $json = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return htmlspecialchars($json !== false ? $json : '[]', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url_for(string $endpoint, array $params = []): string
{
    if ($endpoint === 'static') {
        $filename = ltrim((string)($params['filename'] ?? ''), '/');
        return '/static/' . $filename;
    }

    $routes = [
        'health_check' => '/health',
        'index' => '/',
        'biz_kimiz' => '/biz-kimiz',
        'about' => '/about',
        'register' => '/register',
        'resend_verification' => '/resend-verification',
        'verify' => '/verify',
        'login' => '/login',
        'login_2fa' => '/login/2fa',
        'two_factor_setup' => '/2fa/setup',
        'two_factor_disable' => '/2fa/disable',
        'logout' => '/logout',
        'change_password' => '/change-password',
        'dashboard_forgot_password_request' => '/dashboard/forgot-password-request',
        'forgot_password' => '/forgot-password',
        'verify_reset_code' => '/reset-password/verify',
        'resend_reset_code' => '/reset-password/resend',
        'reset_password' => '/reset-password',
        'dashboard' => '/dashboard',
        'admin_panel' => '/admin',
        'red_team' => '/red-team',
        'blue_team' => '/blue-team',
        'purple_team' => '/purple-team',
        'bayrak_avi_1_target' => '/lab/red-bayrak-avi-1/target',
        'ohsint_2_target' => '/lab/red-ohsint-2/target',
        'hayalet_kapi_3_target' => '/lab/red-hayalet-kapi-3/target',
        'blue_soc_olay_1_target' => '/lab/blue-soc-olay-1/target',
        'blue_wireshark_1_target' => '/lab/blue-wireshark-1/target',
        'leaderboard' => '/leaderboard',
        'events_page' => '/events',
        'admin_add_event' => '/admin/event/add',
        'feedback_page' => '/geri-bildirim',
    ];

    $path = null;
    if (isset($routes[$endpoint])) {
        $path = $routes[$endpoint];
    } elseif ($endpoint === 'admin_delete_feedback' && isset($params['feedback_id'])) {
        $path = '/admin/delete-feedback/' . (int)$params['feedback_id'];
        unset($params['feedback_id']);
    } elseif ($endpoint === 'lab_detail' && isset($params['slug'])) {
        $path = '/lab/' . rawurlencode((string)$params['slug']);
        unset($params['slug']);
    } elseif ($endpoint === 'blue_soc_olay_1_download' && isset($params['filename'])) {
        $path = '/lab/blue-soc-olay-1/download/' . rawurlencode((string)$params['filename']);
        unset($params['filename']);
    } elseif ($endpoint === 'blue_wireshark_1_download' && isset($params['filename'])) {
        $path = '/lab/blue-wireshark-1/download/' . rawurlencode((string)$params['filename']);
        unset($params['filename']);
    } elseif (in_array($endpoint, ['admin_set_team', 'admin_verify_user', 'admin_delete_user', 'admin_toggle_suspend', 'admin_set_role', 'admin_adjust_score', 'admin_toggle_leader'], true) && isset($params['user_id'])) {
        $map = [
            'admin_set_team' => '/admin/set-team/',
            'admin_verify_user' => '/admin/verify/',
            'admin_delete_user' => '/admin/delete/',
            'admin_toggle_suspend' => '/admin/toggle-suspend/',
            'admin_set_role' => '/admin/set-role/',
            'admin_adjust_score' => '/admin/adjust-score/',
            'admin_toggle_leader' => '/admin/toggle-leader/',
        ];
        $path = $map[$endpoint] . (int)$params['user_id'];
        unset($params['user_id']);
    } elseif (in_array($endpoint, ['admin_edit_event', 'admin_delete_event'], true) && isset($params['event_id'])) {
        $prefix = $endpoint === 'admin_edit_event' ? '/admin/event/edit/' : '/admin/event/delete/';
        $path = $prefix . (int)$params['event_id'];
        unset($params['event_id']);
    } elseif (in_array($endpoint, ['admin_toggle_publish_lab', 'admin_delete_lab'], true) && isset($params['lab_id'])) {
        $prefix = $endpoint === 'admin_toggle_publish_lab' ? '/admin/lab/toggle-publish/' : '/admin/lab/delete/';
        $path = $prefix . (int)$params['lab_id'];
        unset($params['lab_id']);
    }

    if ($path === null) {
        $path = '/';
    }

    $filtered = [];
    foreach ($params as $k => $v) {
        if ($v !== null && $v !== '') {
            $filtered[$k] = $v;
        }
    }

    if ($filtered !== []) {
        $path .= '?' . http_build_query($filtered);
    }

    return $path;
}

function redirect_to(string $url, int $status = 302): never
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        @session_write_close();
    }
    header('Location: ' . $url, true, $status);
    exit;
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function flash(string $message, string $category = 'info'): void
{
    if (!isset($_SESSION['_flashes']) || !is_array($_SESSION['_flashes'])) {
        $_SESSION['_flashes'] = [];
    }
    $_SESSION['_flashes'][] = ['category' => $category, 'message' => $message];
}

function get_flashed_messages(): array
{
    $messages = $_SESSION['_flashes'] ?? [];
    unset($_SESSION['_flashes']);
    return is_array($messages) ? $messages : [];
}

function render_view(string $template, array $vars = [], ?string $layout = 'base'): void
{
    $viewsDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'views';
    $templateFile = $viewsDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $template) . '.php';
    if (!is_file($templateFile)) {
        http_response_code(500);
        echo 'Template not found: ' . e($template);
        exit;
    }

    extract($vars, EXTR_SKIP);
    $title = $vars['title'] ?? 'Siber Güvenlik Eğitim Platformu';
    $extra_head = '';
    $extra_scripts = '';
    $use_aurora_bg = false;

    ob_start();
    require $templateFile;
    $content = (string)ob_get_clean();

    if ($layout === null) {
        header('Content-Type: text/html; charset=UTF-8');
        echo $content;
        exit;
    }

    $layoutFile = $viewsDir . DIRECTORY_SEPARATOR . $layout . '.php';
    header('Content-Type: text/html; charset=UTF-8');
    require $layoutFile;
    exit;
}

function utc_now(): DateTimeImmutable
{
    return new DateTimeImmutable('now', new DateTimeZone('UTC'));
}

function utc_now_str(): string
{
    return utc_now()->format('Y-m-d H:i:s');
}

function tr_now(): DateTimeImmutable
{
    return utc_now()->modify('+3 hours');
}

function parse_utc_datetime(?string $str): ?DateTimeImmutable
{
    if ($str === null || trim($str) === '') {
        return null;
    }
    try {
        return new DateTimeImmutable(trim($str), new DateTimeZone('UTC'));
    } catch (Throwable) {
        return null;
    }
}

function format_dt(?string $dtStr, string $format = 'd.m.Y H:i'): string
{
    $dt = parse_utc_datetime($dtStr);
    return $dt ? $dt->format($format) : '-';
}

function format_iso(?string $dtStr): string
{
    $dt = parse_utc_datetime($dtStr);
    return $dt ? $dt->format('Y-m-d\TH:i:s') : '';
}

function is_https_request(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    $proto = strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
    if ($proto === 'https') {
        return true;
    }
    return ((int)($_SERVER['SERVER_PORT'] ?? 80)) === 443;
}

function current_host_url(): string
{
    $scheme = is_https_request() ? 'https' : 'http';
    $host = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? ($_SERVER['HTTP_HOST'] ?? 'localhost');
    return $scheme . '://' . $host . '/';
}

function current_full_url(): string
{
    $scheme = is_https_request() ? 'https' : 'http';
    $host = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? ($_SERVER['HTTP_HOST'] ?? 'localhost');
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    return $scheme . '://' . $host . $uri;
}

function is_safe_url(?string $target): bool
{
    if (!$target) {
        return false;
    }
    if (str_starts_with($target, '/') && !str_starts_with($target, '//')) {
        return true;
    }
    $ref = parse_url(current_host_url());
    $test = parse_url($target);
    if (!$test || empty($test['scheme']) || empty($test['host'])) {
        return false;
    }
    if (!in_array(strtolower($test['scheme']), ['http', 'https'], true)) {
        return false;
    }
    $refHost = strtolower((string)($ref['host'] ?? '')) . (isset($ref['port']) ? ':' . $ref['port'] : '');
    $testHost = strtolower((string)$test['host']) . (isset($test['port']) ? ':' . $test['port'] : '');
    return $refHost === $testHost;
}

function validate_password_complexity(string $password): array
{
    if (mb_strlen($password, 'UTF-8') < 6) {
        return [false, 'Şifre en az 6 karakter uzunluğunda olmalıdır.'];
    }
    if (!preg_match('/[A-Za-zçğıöşüÇĞİÖŞÜ]/u', $password)) {
        return [false, 'Şifre en az bir harf içermelidir.'];
    }
    if (!preg_match('/\d/', $password)) {
        return [false, 'Şifre en az bir rakam (0-9) içermelidir.'];
    }
    return [true, 'Şifre kurallara uygundur.'];
}

function generate_verification_code(): string
{
    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $max = strlen($chars) - 1;
    $out = '';
    for ($i = 0; $i < 6; $i++) {
        $out .= $chars[random_int(0, $max)];
    }
    return $out;
}

function request_json(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function is_json_or_api_request(string $path): bool
{
    $ct = strtolower((string)($_SERVER['CONTENT_TYPE'] ?? ''));
    $accept = strtolower((string)($_SERVER['HTTP_ACCEPT'] ?? ''));
    $xrw = strtolower((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''));
    return str_starts_with($path, '/api/') || $xrw === 'xmlhttprequest' || str_contains($ct, 'application/json') || str_contains($accept, 'application/json');
}
