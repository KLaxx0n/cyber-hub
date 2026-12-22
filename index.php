<?php
declare(strict_types=1);

mb_internal_encoding('UTF-8');
date_default_timezone_set('UTC');

$config = require __DIR__ . DIRECTORY_SEPARATOR . 'config.php';

foreach ([
    'app/Helpers.php',
    'app/Security.php',
    'app/Database.php',
    'app/Schema.php',
    'app/Models.php',
    'app/LabConfigs.php',
    'app/Seed.php',
    'app/Totp.php',
    'app/QrCode.php',
    'app/MailService.php',
    'app/AuthGuard.php',
    'app/TeamConfig.php',
    'app/Controllers/AuthController.php',
    'app/Controllers/MainController.php',
    'app/Controllers/AdminController.php',
    'app/Controllers/LabController.php',
] as $rel) {
    require_once __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
}

Security::sendSecurityHeaders();
Security::initSession($config['base_dir']);

try {
    $pdo = Database::pdo($config);
    $dataDir = $config['base_dir'] . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'data';
    if (!is_dir($dataDir)) {
        @mkdir($dataDir, 0755, true);
    }
    Seed::run($pdo, false, $dataDir);
} catch (Throwable $e) {
    http_response_code(500);
    if (!empty($config['app_debug'])) {
        echo '<pre>' . e($e->getMessage()) . '</pre>';
    } else {
        echo 'Veritabanı bağlantı hatası. Lütfen yapılandırmayı kontrol edin.';
    }
    exit;
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($path === '/index.php') {
    $path = '/';
}
if ($path !== '/' && str_ends_with($path, '/')) {
    $path = rtrim($path, '/');
}

AuthGuard::enforceNotSuspended($pdo, $path);

// Route dispatch
switch ($path) {
    case '/health':
        MainController::health();
        break;
    case '/':
        MainController::index($pdo);
        break;
    case '/biz-kimiz':
        MainController::bizKimiz($pdo);
        break;
    case '/about':
        MainController::about();
        break;
    case '/geri-bildirim':
        MainController::feedbackPage($pdo, $config);
        break;
    case '/register':
        AuthController::register($pdo, $config);
        break;
    case '/resend-verification':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AuthController::resendVerification($pdo, $config);
        }
        redirect_to(url_for('register'));
        break;
    case '/verify':
        AuthController::verify($pdo, $config);
        break;
    case '/login':
        AuthController::login($pdo, $config);
        break;
    case '/login/2fa':
        AuthController::login2fa($pdo);
        break;
    case '/2fa/setup':
        AuthController::twoFactorSetup($pdo);
        break;
    case '/2fa/disable':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AuthController::twoFactorDisable($pdo);
        }
        redirect_to(url_for('dashboard'));
        break;
    case '/logout':
        AuthController::logout();
        break;
    case '/change-password':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AuthController::changePassword($pdo);
        }
        redirect_to(url_for('dashboard'));
        break;
    case '/dashboard/forgot-password-request':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AuthController::dashboardForgotPasswordRequest($pdo, $config);
        }
        redirect_to(url_for('dashboard'));
        break;
    case '/forgot-password':
        AuthController::forgotPassword($pdo, $config);
        break;
    case '/reset-password/verify':
        AuthController::verifyResetCode($pdo, $config);
        break;
    case '/reset-password/resend':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AuthController::resendResetCode($pdo, $config);
        }
        redirect_to(url_for('forgot_password'));
        break;
    case '/reset-password':
        AuthController::resetPassword($pdo, $config);
        break;
    case '/dashboard':
        MainController::dashboard($pdo);
        break;
    case '/admin':
        AdminController::panel($pdo);
        break;
    case '/admin/mail-test':
        AdminController::mailTest($pdo, $config);
        break;
    case '/red-team':
        LabController::teamLabs($pdo, 'red_team', 'red_team');
        break;
    case '/blue-team':
        LabController::teamLabs($pdo, 'blue_team', 'blue_team');
        break;
    case '/purple-team':
        LabController::purpleTeam($pdo);
        break;
    case '/lab/red-bayrak-avi-1/target':
        LabController::bayrakAvi1Target($pdo);
        break;
    case '/lab/red-ohsint-2/target':
        LabController::ohsint2Target($pdo, $config);
        break;
    case '/lab/red-hayalet-kapi-3/target':
        LabController::hayaletKapi3Target($pdo);
        break;
    case '/lab/blue-soc-olay-1/target':
        LabController::blueSocOlay1Target($pdo, $config);
        break;
    case '/lab/blue-wireshark-1/target':
        LabController::blueWireshark1Target($pdo, $config);
        break;
    case '/leaderboard':
        MainController::leaderboard($pdo);
        break;
    case '/events':
        MainController::eventsPage($pdo);
        break;
    case '/admin/event/add':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            MainController::adminAddEvent($pdo);
        }
        redirect_to(url_for('events_page'));
        break;
    case '/api/submit-flag':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            LabController::submitFlag($pdo, $config);
        }
        json_response(['success' => false, 'message' => 'Method not allowed'], 405);
        break;
    case '/api/unlock-hint':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            LabController::unlockHint($pdo);
        }
        json_response(['success' => false, 'message' => 'Method not allowed'], 405);
        break;
    case '/api/submit-writeup':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            LabController::submitWriteup($pdo);
        }
        json_response(['success' => false, 'message' => 'Method not allowed'], 405);
        break;
}

// Dynamic parameterized routes
if (preg_match('#^/lab/blue-soc-olay-1/download/([^/]+)$#', $path, $m)) {
    LabController::blueSocOlay1Download($pdo, $config, rawurldecode($m[1]));
} elseif (preg_match('#^/lab/blue-wireshark-1/download/([^/]+)$#', $path, $m)) {
    LabController::blueWireshark1Download($pdo, $config, rawurldecode($m[1]));
} elseif (preg_match('#^/lab/([^/]+)$#', $path, $m)) {
    LabController::labDetail($pdo, rawurldecode($m[1]));
} elseif (preg_match('#^/api/lab-task-submit/([^/]+)$#', $path, $m) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    LabController::submitLabTask($pdo, $config, rawurldecode($m[1]));
} elseif (preg_match('#^/api/lab-writeups/(\d+)$#', $path, $m)) {
    LabController::getLabWriteups($pdo, (int)$m[1]);
} elseif (preg_match('#^/api/lab-action/([^/]+)$#', $path, $m) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    LabController::labAction($pdo, rawurldecode($m[1]));
} elseif (preg_match('#^/admin/delete-feedback/(\d+)$#', $path, $m) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    AdminController::deleteFeedback($pdo, (int)$m[1]);
} elseif (preg_match('#^/admin/set-team/(\d+)$#', $path, $m) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    AdminController::setTeam($pdo, (int)$m[1]);
} elseif (preg_match('#^/admin/verify/(\d+)$#', $path, $m)) {
    AdminController::verifyUser($pdo, (int)$m[1]);
} elseif (preg_match('#^/admin/delete/(\d+)$#', $path, $m)) {
    AdminController::deleteUser($pdo, (int)$m[1]);
} elseif (preg_match('#^/admin/toggle-suspend/(\d+)$#', $path, $m)) {
    AdminController::toggleSuspend($pdo, (int)$m[1]);
} elseif (preg_match('#^/admin/set-role/(\d+)$#', $path, $m) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    AdminController::setRole($pdo, (int)$m[1]);
} elseif (preg_match('#^/admin/adjust-score/(\d+)$#', $path, $m) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    AdminController::adjustScore($pdo, (int)$m[1]);
} elseif (preg_match('#^/admin/toggle-leader/(\d+)$#', $path, $m)) {
    AdminController::toggleLeader($pdo, (int)$m[1]);
} elseif (preg_match('#^/admin/event/edit/(\d+)$#', $path, $m) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    MainController::adminEditEvent($pdo, (int)$m[1]);
} elseif (preg_match('#^/admin/event/delete/(\d+)$#', $path, $m)) {
    MainController::adminDeleteEvent($pdo, (int)$m[1]);
} elseif (preg_match('#^/admin/lab/toggle-publish/(\d+)$#', $path, $m) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    AdminController::togglePublishLab($pdo, (int)$m[1]);
} elseif (preg_match('#^/admin/lab/delete/(\d+)$#', $path, $m) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    AdminController::deleteLab($pdo, $config, (int)$m[1]);
}

http_response_code(404);
echo '404 - Sayfa bulunamadı.';
