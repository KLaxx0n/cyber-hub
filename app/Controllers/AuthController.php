<?php
declare(strict_types=1);

final class AuthController
{
    private const RESERVED_USERNAMES = [
        'admin', 'administrator', 'root', 'system', 'superuser',
        'founder', 'moderator', 'support', 'sefa_admin', 'aziz_red',
    ];

    public static function register(PDO $pdo, array $config): void
    {
        $wantsJson = is_json_or_api_request('/register');
        $existingUser = null;
        if (!empty($_SESSION['user_id'])) {
            $u = UserModel::findById($pdo, (int)$_SESSION['user_id']);
            if ($u && empty($u['is_suspended'])) {
                $existingUser = $u;
            } else {
                unset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['pending_2fa_user_id']);
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            RateLimiter::enforce($config['base_dir'], 'register', 60, 60, '/register');
            Security::verifyCsrfOrRedirect('/register');

            $rawUsername = trim((string)($_POST['username'] ?? ''));
            $username = preg_replace('/\s+/u', '_', $rawUsername) ?? $rawUsername;
            $email = strtolower(trim((string)($_POST['email'] ?? '')));
            $password = trim((string)($_POST['password'] ?? ''));
            $confirm = trim((string)($_POST['confirm_password'] ?? ''));

            if ($username === '' || $email === '' || $password === '') {
                $msg = 'Lütfen tüm zorunlu alanları doldurun.';
                if ($wantsJson) {
                    $missingField = $username === '' ? 'username' : ($email === '' ? 'email' : 'password');
                    json_response(['success' => false, 'field' => $missingField, 'message' => $msg], 400);
                }
                flash($msg, 'danger');
                render_view('register', ['username' => $rawUsername, 'email' => $email, 'existing_user' => $existingUser, 'current_user' => $existingUser]);
            }

            $uLen = mb_strlen($username, 'UTF-8');
            if ($uLen < 3 || $uLen > 64 || !preg_match('/^[a-zA-Z0-9_çğıöşüÇĞİÖŞÜ.\-]+$/u', $username)) {
                $msg = 'Kullanıcı adı 3-64 karakter uzunluğunda olmalı ve yalnızca harf, rakam, alt çizgi, nokta ve tire içerebilir.';
                if ($wantsJson) {
                    json_response(['success' => false, 'field' => 'username', 'message' => $msg], 400);
                }
                flash($msg, 'danger');
                render_view('register', ['username' => $rawUsername, 'email' => $email, 'existing_user' => $existingUser, 'current_user' => $existingUser]);
            }

            if (in_array(strtolower($username), self::RESERVED_USERNAMES, true)) {
                $msg = 'Bu kullanıcı adı sistem tarafından ayrılmıştır. Lütfen farklı bir kullanıcı adı seçiniz.';
                if ($wantsJson) {
                    json_response(['success' => false, 'field' => 'username', 'message' => $msg], 400);
                }
                flash($msg, 'danger');
                render_view('register', ['username' => $rawUsername, 'email' => $email, 'existing_user' => $existingUser, 'current_user' => $existingUser]);
            }

            if (strlen($email) > 120 || str_contains($email, '..') || !preg_match('/^[a-zA-Z0-9_.+\-]+@[a-zA-Z0-9\-]+(?:\.[a-zA-Z0-9\-]+)+$/', $email)) {
                $msg = 'Geçerli bir e-posta adresi giriniz.';
                if ($wantsJson) {
                    json_response(['success' => false, 'field' => 'email', 'message' => $msg], 400);
                }
                flash($msg, 'danger');
                render_view('register', ['username' => $rawUsername, 'email' => $email, 'existing_user' => $existingUser, 'current_user' => $existingUser]);
            }

            if (UserModel::findByUsernameCI($pdo, $username)) {
                $msg = 'Bu kullanıcı adı zaten kullanılmaktadır.';
                if ($wantsJson) {
                    json_response(['success' => false, 'field' => 'username', 'message' => $msg], 409);
                }
                flash($msg, 'danger');
                render_view('register', ['username' => $rawUsername, 'email' => $email, 'existing_user' => $existingUser, 'current_user' => $existingUser]);
            }

            $existingEmailUser = UserModel::findByEmail($pdo, $email);
            if ($existingEmailUser) {
                if (empty($existingEmailUser['is_verified']) && empty($existingEmailUser['is_suspended'])) {
                    $pendingEmail = (string)$existingEmailUser['email'];
                    $exp = parse_utc_datetime($existingEmailUser['verification_code_expires_at'] ?? null);
                    $storedCode = trim((string)($existingEmailUser['verification_code'] ?? ''));
                    if ($storedCode === '' || !$exp || utc_now() > $exp) {
                        $newCode = generate_verification_code();
                        $newExp = utc_now()->modify('+15 minutes')->format('Y-m-d H:i:s');
                        $pdo->prepare('UPDATE users SET verification_code = ?, verification_code_expires_at = ? WHERE id = ?')
                            ->execute([$newCode, $newExp, $existingEmailUser['id']]);
                        MailService::sendVerificationEmail($config, $pendingEmail, (string)$existingEmailUser['username'], $newCode);
                        $infoMsg = "Bu e-posta adresiyle onay bekleyen bir kayıt bulundu. Yeni 6 haneli doğrulama kodunuz {$pendingEmail} adresine gönderildi.";
                    } else {
                        $infoMsg = "Bu e-posta adresiyle onay bekleyen bir kayıt zaten var. Lütfen {$pendingEmail} adresine gelen doğrulama kodunu giriniz.";
                    }
                    Security::resetSessionPreservingFlashes(['pending_verify_email' => $pendingEmail]);
                    flash($infoMsg, 'info');
                    $verifyUrl = url_for('verify', ['email' => $pendingEmail]);
                    if ($wantsJson) {
                        json_response([
                            'success' => true,
                            'status' => 'verify',
                            'username' => (string)$existingEmailUser['username'],
                            'redirect_url' => $verifyUrl,
                            'message' => $infoMsg,
                        ], 200);
                    }
                    redirect_to($verifyUrl);
                }

                $msg = 'Bu e-posta adresiyle zaten bir kayıt bulunmaktadır.';
                if ($wantsJson) {
                    json_response(['success' => false, 'field' => 'email', 'message' => $msg], 409);
                }
                flash($msg, 'danger');
                render_view('register', ['username' => $rawUsername, 'email' => $email, 'existing_user' => $existingUser, 'current_user' => $existingUser]);
            }

            if ($password !== $confirm) {
                $msg = 'Girilen şifreler birbiriyle uyuşmuyor.';
                if ($wantsJson) {
                    json_response(['success' => false, 'field' => 'confirm_password', 'message' => $msg], 400);
                }
                flash($msg, 'danger');
                render_view('register', ['username' => $rawUsername, 'email' => $email, 'existing_user' => $existingUser, 'current_user' => $existingUser]);
            }

            [$validPw, $pwMsg] = validate_password_complexity($password);
            if (!$validPw) {
                if ($wantsJson) {
                    json_response(['success' => false, 'field' => 'password', 'message' => $pwMsg], 400);
                }
                flash($pwMsg, 'danger');
                render_view('register', ['username' => $rawUsername, 'email' => $email, 'existing_user' => $existingUser, 'current_user' => $existingUser]);
            }

            $isRoot = in_array(strtolower($username), ['sefa_gumus', 'sefagumus', 'sefa'], true) || ($email === 'gsefa5683@gmail.com');
            $verificationCode = $isRoot ? null : generate_verification_code();
            $verificationExpiresAt = $isRoot ? null : utc_now()->modify('+15 minutes')->format('Y-m-d H:i:s');

            try {
                $stmt = $pdo->prepare('
                    INSERT INTO users (username, email, password_hash, is_verified, verification_code, verification_code_expires_at, is_leader, is_founder, role, score, is_suspended, failed_login_attempts, assigned_team, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 0, 0, ?, ?)
                ');
                $stmt->execute([
                    $username,
                    $email,
                    UserModel::hashPassword($password),
                    $isRoot ? 1 : 0,
                    $verificationCode,
                    $verificationExpiresAt,
                    $isRoot ? 1 : 0,
                    $isRoot ? 1 : 0,
                    $isRoot ? 'root' : 'unregistered',
                    'unassigned',
                    utc_now_str(),
                ]);
            } catch (PDOException $e) {
                if ((string)$e->getCode() === '23000') {
                    $msg = 'Bu kullanıcı adı veya e-posta adresi zaten kayıtlı.';
                    $code = 409;
                } else {
                    $msg = 'Kayıt sırasında veritabanı hatası oluştu. Lütfen tekrar deneyin.';
                    $code = 500;
                }
                if ($wantsJson) {
                    json_response(['success' => false, 'field' => 'form', 'message' => $msg], $code);
                }
                flash($msg, 'danger');
                render_view('register', ['username' => $rawUsername, 'email' => $email, 'existing_user' => $existingUser, 'current_user' => $existingUser]);
            }

            $newId = (int)$pdo->lastInsertId();
            $createdUser = $newId > 0 ? UserModel::findById($pdo, $newId) : null;
            if (!$createdUser) {
                $createdUser = UserModel::findByEmail($pdo, $email) ?: UserModel::findByUsernameCI($pdo, $username);
                $newId = $createdUser ? (int)$createdUser['id'] : 0;
            }

            if ($newId <= 0 || !$createdUser) {
                flash('Hesap oluşturuldu ancak oturum başlatılamadı. Lütfen giriş sayfasından giriş yapınız.', 'warning');
                $loginUrl = url_for('login');
                if ($wantsJson) {
                    json_response([
                        'success' => true,
                        'status' => 'login',
                        'username' => $username,
                        'redirect_url' => $loginUrl,
                        'message' => 'Hesap oluşturuldu. Giriş sayfasına yönlendiriliyorsunuz...',
                    ], 200);
                }
                redirect_to($loginUrl);
            }

            if ($isRoot) {
                Security::resetSessionPreservingFlashes(['user_id' => $newId, 'username' => (string)$createdUser['username']]);
                flash("🎉 Kaydınız başarıyla tamamlandı! Hoş geldiniz, {$createdUser['username']}.", 'success');
                $dashUrl = url_for('dashboard');
                if ($wantsJson) {
                    json_response([
                        'success' => true,
                        'status' => 'authenticated',
                        'username' => (string)$createdUser['username'],
                        'redirect_url' => $dashUrl,
                        'message' => 'Kaydınız oluşturuldu! Panele yönlendiriliyorsunuz...',
                    ], 200);
                }
                redirect_to($dashUrl);
            }

            // E-posta doğrulama kodunu gönder ve oturum açmadan doğrulama ekranına yönlendir
            [$sent, $mailMsg] = MailService::sendVerificationEmail($config, $email, (string)$createdUser['username'], (string)$verificationCode);
            Security::resetSessionPreservingFlashes(['pending_verify_email' => $email]);
            if ($sent) {
                $flashMsg = "Kayıt talebiniz alındı! Hesabınızı açmak için {$email} adresine gönderilen 6 haneli doğrulama kodunu giriniz (Spam klasörünü de kontrol ediniz).";
                flash($flashMsg, 'success');
            } else {
                error_log("[CyberHub Mail] Verification email failed for {$email}: {$mailMsg}");
                $flashMsg = 'Kaydınız oluşturuldu ancak doğrulama e-postası gönderilirken bir sorun oluştu. Lütfen "Kodu Tekrar Gönder" butonunu deneyiniz.';
                flash($flashMsg, 'warning');
            }
            $verifyUrl = url_for('verify', ['email' => $email]);
            if ($wantsJson) {
                json_response([
                    'success' => true,
                    'status' => 'verify',
                    'username' => (string)$createdUser['username'],
                    'redirect_url' => $verifyUrl,
                    'message' => $sent
                        ? 'Doğrulama kodu e-posta adresinize gönderildi. Doğrulama ekranına yönlendiriliyorsunuz...'
                        : 'Doğrulama ekranına yönlendiriliyorsunuz...',
                ], 200);
            }
            redirect_to($verifyUrl);
        }

        render_view('register', ['existing_user' => $existingUser, 'current_user' => $existingUser]);
    }

    public static function resendVerification(PDO $pdo, array $config): void
    {
        RateLimiter::enforce($config['base_dir'], 'resend_verification', 20, 60, '/resend-verification');
        Security::verifyCsrfOrRedirect();

        $email = strtolower(trim((string)($_POST['email'] ?? ($_SESSION['pending_verify_email'] ?? ''))));
        $user = $email !== '' ? UserModel::findByEmail($pdo, $email) : null;
        if (!$user) {
            flash('Kullanıcı bulunamadı.', 'danger');
            redirect_to(url_for('register'));
        }
        if (!empty($user['is_suspended'])) {
            flash(AuthGuard::SUSPENDED_BLOCK_MSG, 'danger');
            redirect_to(url_for('login'));
        }
        if (!empty($user['is_verified'])) {
            flash('Hesabınız zaten doğrulanmış. Giriş yapabilirsiniz.', 'info');
            redirect_to(url_for('login'));
        }

        $newCode = generate_verification_code();
        $exp = utc_now()->modify('+15 minutes')->format('Y-m-d H:i:s');
        $pdo->prepare('UPDATE users SET verification_code = ?, verification_code_expires_at = ? WHERE id = ?')
            ->execute([$newCode, $exp, $user['id']]);

        [$sent, $mailMsg] = MailService::sendVerificationEmail($config, (string)$user['email'], (string)$user['username'], $newCode);
        $_SESSION['pending_verify_email'] = (string)$user['email'];
        if ($sent) {
            flash("Yeni doğrulama kodunuz {$user['email']} adresine tekrar gönderildi. Lütfen gelen kutunuzu (ve Spam klasörünü) kontrol ediniz.", 'success');
        } else {
            error_log("[CyberHub Mail] Resend verification failed for {$user['email']}: {$mailMsg}");
            flash('Doğrulama e-postası gönderilirken bir sorun oluştu. Lütfen biraz sonra tekrar deneyiniz.', 'warning');
        }
        redirect_to(url_for('verify', ['email' => $user['email']]));
    }

    public static function verify(PDO $pdo, array $config): void
    {
        $email = (string)($_GET['email'] ?? ($_POST['email'] ?? ($_SESSION['pending_verify_email'] ?? '')));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            RateLimiter::enforce($config['base_dir'], 'verify', 30, 60, '/verify');
            Security::verifyCsrfOrRedirect();

            $email = strtolower(trim((string)($_POST['email'] ?? ($_SESSION['pending_verify_email'] ?? ''))));
            $code = str_replace(' ', '', strtoupper(trim((string)($_POST['code'] ?? ''))));

            if ($email === '') {
                flash('Lütfen e-posta adresinizi giriniz.', 'danger');
                render_view('verify', ['email' => $email, 'current_user' => AuthGuard::currentUser($pdo)]);
            }
            if ($code === '') {
                flash('Lütfen 6 haneli doğrulama kodunu giriniz.', 'danger');
                render_view('verify', ['email' => $email, 'current_user' => AuthGuard::currentUser($pdo)]);
            }

            $user = UserModel::findByEmail($pdo, $email);
            if (!$user) {
                flash('Bu e-posta adresiyle kayıtlı bir hesap bulunamadı.', 'danger');
                render_view('verify', ['email' => $email, 'current_user' => AuthGuard::currentUser($pdo)]);
            }
            if (!empty($user['is_suspended'])) {
                flash(AuthGuard::SUSPENDED_BLOCK_MSG, 'danger');
                redirect_to(url_for('login'));
            }
            if (!empty($user['is_verified'])) {
                flash('Hesabınız zaten onaylanmış! Giriş yapabilirsiniz.', 'success');
                redirect_to(url_for('login'));
            }

            $isValid = false;
            $storedCode = strtoupper((string)($user['verification_code'] ?? ''));
            if ($storedCode !== '' && hash_equals($storedCode, $code)) {
                $exp = parse_utc_datetime($user['verification_code_expires_at'] ?? null);
                if ($exp && utc_now() > $exp) {
                    flash('Doğrulama kodunun geçerlilik süresi (15 dakika) dolmuştur. Lütfen "Kodu Tekrar Gönder" butonuna basınız.', 'warning');
                    render_view('verify', ['email' => $email, 'current_user' => AuthGuard::currentUser($pdo)]);
                }
                $isValid = true;
            }

            if ($isValid) {
                $pdo->prepare('UPDATE users SET is_verified = 1, verification_code = NULL, verification_code_expires_at = NULL, failed_login_attempts = 0 WHERE id = ?')
                    ->execute([$user['id']]);
                unset($_SESSION['pending_verify_email']);
                Security::resetSessionPreservingFlashes([
                    'user_id' => (int)$user['id'],
                    'username' => (string)$user['username'],
                ]);
                if (UserModel::isUnregistered($user)) {
                    flash("🎉 E-posta doğrulamanız tamamlandı ve hesabınız açıldı, hoş geldiniz {$user['username']}! Hesabınız şu anda \"Kayıtsız\" rolündedir; yönetici tarafından \"Öğrenci\" rolüne onaylandığında laboratuvarlara erişebilirsiniz.", 'success');
                } else {
                    flash("🎉 Tebrikler Ajan {$user['username']}! E-posta doğrulamanız başarıyla tamamlandı ve hesabınız aktifleştirildi.", 'success');
                }
                redirect_to(url_for('dashboard'));
            }

            flash('Hatalı doğrulama kodu! Lütfen e-postanıza (veya Spam klasörünüze) gelen 6 haneli kodu kontrol ediniz.', 'danger');
            render_view('verify', ['email' => $email, 'current_user' => AuthGuard::currentUser($pdo)]);
        }

        render_view('verify', ['email' => $email, 'current_user' => AuthGuard::currentUser($pdo)]);
    }

    public static function login(PDO $pdo, array $config): void
    {
        $wantsJson = is_json_or_api_request('/login');

        if (!empty($_SESSION['user_id'])) {
            $u = UserModel::findById($pdo, (int)$_SESSION['user_id']);
            if ($u && empty($u['is_suspended'])) {
                if ($wantsJson && $_SERVER['REQUEST_METHOD'] === 'POST') {
                    json_response([
                        'success' => true,
                        'status' => 'authenticated',
                        'username' => (string)$u['username'],
                        'redirect_url' => url_for('dashboard'),
                    ], 200);
                }
                redirect_to(url_for('dashboard'));
            }
            $_SESSION = ['csrf_token' => Security::csrfToken()];
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            RateLimiter::enforce($config['base_dir'], 'login', 30, 60, '/login');
            Security::verifyCsrfOrRedirect();

            $loginId = trim((string)($_POST['login_id'] ?? ''));
            $password = trim((string)($_POST['password'] ?? ''));

            if ($loginId === '' || $password === '') {
                $msg = 'Lütfen kullanıcı adı/e-posta ve şifrenizi girin.';
                if ($wantsJson) {
                    json_response([
                        'success' => false,
                        'field' => $loginId === '' ? 'login_id' : 'password',
                        'message' => $msg,
                    ], 400);
                }
                flash($msg, 'danger');
                render_view('login', ['login_id' => $loginId, 'current_user' => null]);
            }

            $user = UserModel::findByLoginId($pdo, $loginId, true);
            if (!$user) {
                $msg = 'Bu kullanıcı adı veya e-posta ile kayıtlı bir hesap bulunamadı.';
                if ($wantsJson) {
                    json_response(['success' => false, 'field' => 'login_id', 'message' => $msg], 401);
                }
                flash($msg, 'danger');
                render_view('login', ['login_id' => $loginId, 'current_user' => null]);
            }

            if (!empty($user['is_suspended'])) {
                if ($wantsJson) {
                    json_response(['success' => false, 'field' => 'form', 'message' => AuthGuard::SUSPENDED_BLOCK_MSG], 403);
                }
                flash(AuthGuard::SUSPENDED_BLOCK_MSG, 'danger');
                render_view('login', ['login_id' => $loginId, 'current_user' => null]);
            }

            $matchedLegacyScrypt = false;
            $passwordValid = UserModel::checkPassword($user, $password, $matchedLegacyScrypt);

            if (!$passwordValid) {
                $attempts = ((int)($user['failed_login_attempts'] ?? 0)) + 1;
                if ($attempts >= 3) {
                    $pdo->prepare('UPDATE users SET failed_login_attempts = ?, is_suspended = 1, reset_token = NULL, reset_token_expires_at = NULL WHERE id = ?')->execute([$attempts, $user['id']]);
                    $errMsg = '🚨 Şifrenizi 3 kez üst üste hatalı girdiniz! Hesabınız güvenlik için askıya alındı ve giriş kapatıldı. Askıyı yalnızca Root (Süper Yönetici) kaldırabilir.';
                } else {
                    $remaining = 3 - $attempts;
                    $pdo->prepare('UPDATE users SET failed_login_attempts = ? WHERE id = ?')->execute([$attempts, $user['id']]);
                    $errMsg = "Girdiğiniz şifre hatalı! Kalan giriş hakkınız: {$remaining}.";
                }
                if ($wantsJson) {
                    json_response(['success' => false, 'field' => 'password', 'message' => $errMsg], 401);
                }
                flash($errMsg, 'danger');
                render_view('login', ['login_id' => $loginId, 'current_user' => null]);
            }

            // Transparently upgrade migrated Werkzeug scrypt hashes to fast bcrypt after verified real-password login
            if ($matchedLegacyScrypt) {
                $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
                    ->execute([UserModel::hashPassword($password), $user['id']]);
            }

            if ((int)($user['failed_login_attempts'] ?? 0) > 0) {
                $pdo->prepare('UPDATE users SET failed_login_attempts = 0 WHERE id = ?')->execute([$user['id']]);
            }
            // E-posta doğrulama kontrolü: Doğrulanmamış hesaplar doğrulama kodu girmeden giriş yapamaz
            if (empty($user['is_verified']) && !UserModel::isSuperadmin($user)) {
                $exp = parse_utc_datetime($user['verification_code_expires_at'] ?? null);
                $storedCode = trim((string)($user['verification_code'] ?? ''));
                if ($storedCode === '' || !$exp || utc_now() > $exp) {
                    $newCode = generate_verification_code();
                    $newExp = utc_now()->modify('+15 minutes')->format('Y-m-d H:i:s');
                    $pdo->prepare('UPDATE users SET verification_code = ?, verification_code_expires_at = ? WHERE id = ?')
                        ->execute([$newCode, $newExp, $user['id']]);
                    MailService::sendVerificationEmail($config, (string)$user['email'], (string)$user['username'], $newCode);
                    $warnMsg = "Hesabınız henüz doğrulanmamıştır. Yeni 6 haneli doğrulama kodunuz {$user['email']} adresine gönderildi. Lütfen kodu girerek hesabınızı açınız.";
                } else {
                    $warnMsg = 'Hesabınız henüz onaylanmamıştır. Lütfen e-postanıza gönderilen 6 haneli doğrulama kodunu girerek hesabınızı aktifleştirin.';
                }
                Security::resetSessionPreservingFlashes(['pending_verify_email' => (string)$user['email']]);
                flash($warnMsg, 'warning');
                $verifyUrl = url_for('verify', ['email' => $user['email']]);
                if ($wantsJson) {
                    json_response([
                        'success' => true,
                        'status' => 'verify',
                        'username' => (string)$user['username'],
                        'redirect_url' => $verifyUrl,
                        'message' => $warnMsg,
                    ], 200);
                }
                redirect_to($verifyUrl);
            }

            $isRoot = in_array(strtolower((string)$user['username']), ['sefa_gumus', 'sefagumus', 'sefa'], true)
                || strtolower((string)$user['email']) === 'gsefa5683@gmail.com';
            if ($isRoot) {
                $pdo->prepare('UPDATE users SET role = ?, is_founder = 1, is_leader = 1, is_verified = 1, failed_login_attempts = 0 WHERE id = ?')
                    ->execute(['root', $user['id']]);
            }

            if (!empty($user['two_factor_enabled']) && !empty($user['totp_secret'])) {
                Security::resetSessionPreservingFlashes(['pending_2fa_user_id' => (int)$user['id']]);
                flash('İki Adımlı Doğrulama (2FA) aktif. Lütfen Google Authenticator uygulamanızdaki 6 haneli kodu giriniz.', 'info');
                $twofaUrl = url_for('login_2fa');
                if ($wantsJson) {
                    json_response([
                        'success' => true,
                        'status' => '2fa',
                        'username' => (string)$user['username'],
                        'redirect_url' => $twofaUrl,
                        'message' => 'İki adımlı doğrulama ekranına yönlendiriliyorsunuz...',
                    ], 200);
                }
                redirect_to($twofaUrl);
            }

            Security::resetSessionPreservingFlashes([
                'user_id' => (int)$user['id'],
                'username' => (string)$user['username'],
            ]);
            flash("Hoş geldin, Ajan {$user['username']}! Sisteme güvenli bağlantı kuruldu.", 'success');

            $nextUrl = $_GET['next'] ?? '';
            $targetUrl = (is_string($nextUrl) && is_safe_url($nextUrl)) ? $nextUrl : url_for('dashboard');
            if ($wantsJson) {
                json_response([
                    'success' => true,
                    'status' => 'authenticated',
                    'username' => (string)$user['username'],
                    'redirect_url' => $targetUrl,
                    'message' => "Hoş geldin, Ajan {$user['username']}! Sisteme güvenli bağlantı kuruldu.",
                ], 200);
            }
            redirect_to($targetUrl);
        }

        render_view('login', ['current_user' => null]);
    }

    public static function login2fa(PDO $pdo): void
    {
        $pendingId = $_SESSION['pending_2fa_user_id'] ?? null;
        if (!$pendingId) {
            flash('Lütfen önce kullanıcı adı ve şifrenizle giriş yapınız.', 'warning');
            redirect_to(url_for('login'));
        }

        $user = UserModel::findById($pdo, (int)$pendingId);
        if (!$user || empty($user['two_factor_enabled']) || empty($user['totp_secret'])) {
            unset($_SESSION['pending_2fa_user_id']);
            redirect_to(url_for('login'));
        }
        if (!empty($user['is_suspended'])) {
            unset($_SESSION['pending_2fa_user_id']);
            flash(AuthGuard::SUSPENDED_BLOCK_MSG, 'danger');
            redirect_to(url_for('login'));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrfOrRedirect();
            $otpCode = str_replace(' ', '', trim((string)($_POST['otp_code'] ?? '')));
            if ($otpCode === '' || strlen($otpCode) !== 6) {
                flash('Lütfen 6 haneli doğrulama kodunu eksiksiz giriniz.', 'danger');
                render_view('login_2fa', ['username' => $user['username'], 'current_user' => null]);
            }

            if (Totp::verify((string)$user['totp_secret'], $otpCode, 1)) {
                Security::resetSessionPreservingFlashes([
                    'user_id' => (int)$user['id'],
                    'username' => (string)$user['username'],
                ]);
                flash("2FA doğrulaması başarılı! Hoş geldin, Ajan {$user['username']}.", 'success');
                redirect_to(url_for('dashboard'));
            }

            flash('Geçersiz veya süresi dolmuş 2FA kodu. Lütfen Authenticator uygulamasını kontrol edip tekrar deneyiniz.', 'danger');
            render_view('login_2fa', ['username' => $user['username'], 'current_user' => null]);
        }

        render_view('login_2fa', ['username' => $user['username'], 'current_user' => null]);
    }

    public static function twoFactorSetup(PDO $pdo): void
    {
        $user = AuthGuard::requireLogin($pdo);
        if (!empty($user['two_factor_enabled'])) {
            flash('İki Adımlı Doğrulama (2FA) hesabınızda zaten aktif durumda.', 'info');
            redirect_to(url_for('dashboard'));
        }

        $secret = (string)($user['totp_secret'] ?? '');
        if ($secret === '') {
            $secret = Totp::randomBase32();
            $pdo->prepare('UPDATE users SET totp_secret = ? WHERE id = ?')->execute([$secret, $user['id']]);
            $user['totp_secret'] = $secret;
        }

        $uri = Totp::provisioningUri($secret, (string)$user['email'], 'NOHU Cyber-Hub');
        $qrDataUri = QrCode::svgDataUri($uri);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrfOrRedirect();
            $otpCode = str_replace(' ', '', trim((string)($_POST['otp_code'] ?? '')));
            if (Totp::verify($secret, $otpCode, 1)) {
                $pdo->prepare('UPDATE users SET two_factor_enabled = 1 WHERE id = ?')->execute([$user['id']]);
                flash('Tebrikler! İki Adımlı Doğrulama (2FA) başarıyla aktifleştirildi. Hesabınız artık zırhlı!', 'success');
                redirect_to(url_for('dashboard'));
            }
            flash('Girilen 6 haneli kod doğrulanamadı. Lütfen Authenticator uygulamanızdaki güncel kodu deneyiniz.', 'danger');
        }

        render_view('two_factor_setup', [
            'user' => $user,
            'current_user' => $user,
            'secret' => $secret,
            'qr_data_uri' => $qrDataUri,
        ]);
    }

    public static function twoFactorDisable(PDO $pdo): void
    {
        Security::verifyCsrfOrRedirect();
        $user = AuthGuard::requireLogin($pdo);
        $password = trim((string)($_POST['password'] ?? ''));

        if (!UserModel::checkPassword($user, $password)) {
            flash('2FA korumasını kapatmak için şifrenizi doğru girmelisiniz.', 'danger');
            redirect_to(url_for('dashboard'));
        }

        $pdo->prepare('UPDATE users SET two_factor_enabled = 0, totp_secret = NULL WHERE id = ?')->execute([$user['id']]);
        flash('İki Adımlı Doğrulama (2FA) başarıyla devre dışı bırakıldı.', 'warning');
        redirect_to(url_for('dashboard'));
    }

    public static function logout(): void
    {
        Security::resetSessionPreservingFlashes([]);
        flash('Oturum başarıyla sonlandırıldı. Güvenli çıkış yapıldı.', 'info');
        redirect_to(url_for('index'));
    }

    public static function changePassword(PDO $pdo): void
    {
        $user = AuthGuard::requireLogin($pdo);
        if (!empty($_POST['csrf_token'])) {
            Security::verifyCsrfOrRedirect();
        }

        $currentPw = trim((string)($_POST['current_password'] ?? ''));
        $newPw = trim((string)($_POST['new_password'] ?? ''));
        $confirmPw = trim((string)($_POST['confirm_password'] ?? ''));

        if ($currentPw === '' || $newPw === '' || $confirmPw === '') {
            flash('Lütfen tüm şifre alanlarını eksiksiz doldurunuz.', 'danger');
            redirect_to(url_for('dashboard') . '#security-settings');
        }
        if (!UserModel::checkPassword($user, $currentPw)) {
            flash('Mevcut şifrenizi hatalı girdiniz! Şifrenizi unuttuysanız aşağıdaki "Şifremi Unuttum" seçeneğini kullanabilirsiniz.', 'danger');
            redirect_to(url_for('dashboard') . '#security-settings');
        }
        if ($newPw !== $confirmPw) {
            flash('Yeni şifreler birbiriyle uyuşmuyor. Lütfen tekrar deneyiniz.', 'danger');
            redirect_to(url_for('dashboard') . '#security-settings');
        }
        if ($currentPw === $newPw) {
            flash('Yeni şifreniz mevcut şifrenizle aynı olamaz.', 'warning');
            redirect_to(url_for('dashboard') . '#security-settings');
        }

        [$validPw, $pwMsg] = validate_password_complexity($newPw);
        if (!$validPw) {
            flash($pwMsg, 'danger');
            redirect_to(url_for('dashboard') . '#security-settings');
        }

        $pdo->prepare('UPDATE users SET password_hash = ?, failed_login_attempts = 0 WHERE id = ?')
            ->execute([UserModel::hashPassword($newPw), $user['id']]);

        flash('🔐 Şifreniz başarıyla güncellendi! Yeni şifreniz anında aktif edildi.', 'success');
        redirect_to(url_for('dashboard') . '#security-settings');
    }

    public static function dashboardForgotPasswordRequest(PDO $pdo, array $config): void
    {
        $user = AuthGuard::requireLogin($pdo);
        if (!empty($_POST['csrf_token'])) {
            Security::verifyCsrfOrRedirect();
        }

        $resetCode = generate_verification_code();
        $exp = utc_now()->modify('+15 minutes')->format('Y-m-d H:i:s');
        $pdo->prepare('UPDATE users SET reset_token = ?, reset_token_expires_at = ? WHERE id = ?')
            ->execute([$resetCode, $exp, $user['id']]);

        $_SESSION['pending_reset_email'] = (string)$user['email'];
        unset($_SESSION['verified_reset_user_id'], $_SESSION['verified_reset_token']);

        [$sent, $mailMsg] = MailService::sendPasswordResetEmail($config, (string)$user['email'], (string)$user['username'], $resetCode);
        if ($sent) {
            flash("6 haneli şifre sıfırlama kodunuz kayıtlı e-posta adresinize ({$user['email']}) gönderildi. Lütfen gelen kutunuzu (ve Spam klasörünü) kontrol ediniz.", 'success');
        } else {
            error_log("[CyberHub Mail] Dashboard password reset email failed for {$user['email']}: {$mailMsg}");
            flash('Şifre sıfırlama e-postası gönderilirken bir sorun oluştu. Lütfen "Kodu Tekrar Gönder" butonunu deneyiniz.', 'warning');
        }
        redirect_to(url_for('verify_reset_code', ['email' => $user['email']]));
    }

    public static function forgotPassword(PDO $pdo, array $config): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            RateLimiter::enforce($config['base_dir'], 'forgot_password', 15, 60, '/forgot-password');
            if (!empty($_POST['csrf_token'])) {
                Security::verifyCsrfOrRedirect();
            }

            $loginId = trim((string)($_POST['login_id'] ?? ''));
            if ($loginId === '') {
                flash('Lütfen kullanıcı adı veya e-posta adresinizi giriniz.', 'danger');
                render_view('forgot_password', ['current_user' => AuthGuard::currentUser($pdo)]);
            }

            $user = UserModel::findByLoginId($pdo, $loginId, false);
            if (!$user) {
                flash('Bu kullanıcı adı veya e-posta ile kayıtlı bir hesap bulunamadı.', 'danger');
                render_view('forgot_password', ['login_id' => $loginId, 'current_user' => AuthGuard::currentUser($pdo)]);
            }
            if (!empty($user['is_suspended'])) {
                flash(AuthGuard::SUSPENDED_BLOCK_MSG, 'danger');
                redirect_to(url_for('login'));
            }

            $resetCode = generate_verification_code();
            $exp = utc_now()->modify('+15 minutes')->format('Y-m-d H:i:s');
            $pdo->prepare('UPDATE users SET reset_token = ?, reset_token_expires_at = ? WHERE id = ?')
                ->execute([$resetCode, $exp, $user['id']]);

            $_SESSION['pending_reset_email'] = (string)$user['email'];
            unset($_SESSION['verified_reset_user_id'], $_SESSION['verified_reset_token']);

            [$sent, $mailMsg] = MailService::sendPasswordResetEmail($config, (string)$user['email'], (string)$user['username'], $resetCode);
            if ($sent) {
                flash("6 haneli şifre sıfırlama kodunuz {$user['email']} adresine gönderildi. Lütfen gelen kutunuzu (ve Spam klasörünü) kontrol ediniz.", 'success');
            } else {
                error_log("[CyberHub Mail] Password reset email failed for {$user['email']}: {$mailMsg}");
                flash('Şifre sıfırlama e-postası gönderilirken bir sorun oluştu. Lütfen "Kodu Tekrar Gönder" butonunu deneyiniz.', 'warning');
            }
            redirect_to(url_for('verify_reset_code', ['email' => $user['email']]));
        }

        $prefill = (string)($_GET['email'] ?? '');
        render_view('forgot_password', ['login_id' => $prefill, 'current_user' => AuthGuard::currentUser($pdo)]);
    }

    public static function resendResetCode(PDO $pdo, array $config): void
    {
        RateLimiter::enforce($config['base_dir'], 'resend_reset_code', 15, 60, '/reset-password/resend');
        Security::verifyCsrfOrRedirect('/reset-password/verify');

        $loginId = trim((string)($_POST['email'] ?? ($_SESSION['pending_reset_email'] ?? '')));
        $user = $loginId !== '' ? UserModel::findByLoginId($pdo, $loginId, false) : null;
        if (!$user) {
            flash('Bu e-posta veya kullanıcı adı ile kayıtlı bir hesap bulunamadı.', 'danger');
            redirect_to(url_for('forgot_password'));
        }
        if (!empty($user['is_suspended'])) {
            flash(AuthGuard::SUSPENDED_BLOCK_MSG, 'danger');
            redirect_to(url_for('login'));
        }

        $newCode = generate_verification_code();
        $exp = utc_now()->modify('+15 minutes')->format('Y-m-d H:i:s');
        $pdo->prepare('UPDATE users SET reset_token = ?, reset_token_expires_at = ? WHERE id = ?')
            ->execute([$newCode, $exp, $user['id']]);

        $_SESSION['pending_reset_email'] = (string)$user['email'];
        unset($_SESSION['verified_reset_user_id'], $_SESSION['verified_reset_token']);

        [$sent, $mailMsg] = MailService::sendPasswordResetEmail($config, (string)$user['email'], (string)$user['username'], $newCode);
        if ($sent) {
            flash("Yeni 6 haneli şifre sıfırlama kodunuz {$user['email']} adresine tekrar gönderildi. Lütfen gelen kutunuzu (ve Spam klasörünü) kontrol ediniz.", 'success');
        } else {
            error_log("[CyberHub Mail] Resend password reset failed for {$user['email']}: {$mailMsg}");
            flash('Şifre sıfırlama e-postası gönderilirken bir sorun oluştu. Lütfen biraz sonra tekrar deneyiniz.', 'warning');
        }
        redirect_to(url_for('verify_reset_code', ['email' => $user['email']]));
    }

    public static function verifyResetCode(PDO $pdo, array $config): void
    {
        $email = trim((string)($_GET['email'] ?? ($_POST['email'] ?? ($_SESSION['pending_reset_email'] ?? ''))));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            RateLimiter::enforce($config['base_dir'], 'verify_reset_code', 30, 60, '/reset-password/verify');
            Security::verifyCsrfOrRedirect('/reset-password/verify');

            $loginId = trim((string)($_POST['email'] ?? ($_SESSION['pending_reset_email'] ?? '')));
            $code = str_replace(' ', '', strtoupper(trim((string)($_POST['code'] ?? ''))));

            if ($loginId === '') {
                flash('Lütfen e-posta adresinizi veya kullanıcı adınızı giriniz.', 'danger');
                render_view('verify_reset_code', ['email' => $loginId, 'current_user' => AuthGuard::currentUser($pdo)]);
            }
            if ($code === '') {
                flash('Lütfen e-postanıza gelen 6 haneli doğrulama kodunu giriniz.', 'danger');
                render_view('verify_reset_code', ['email' => $loginId, 'current_user' => AuthGuard::currentUser($pdo)]);
            }

            $user = UserModel::findByLoginId($pdo, $loginId, false);
            if (!$user) {
                flash('Bu e-posta veya kullanıcı adı ile kayıtlı bir hesap bulunamadı.', 'danger');
                render_view('verify_reset_code', ['email' => $loginId, 'current_user' => AuthGuard::currentUser($pdo)]);
            }
            if (!empty($user['is_suspended'])) {
                flash(AuthGuard::SUSPENDED_BLOCK_MSG, 'danger');
                redirect_to(url_for('login'));
            }

            $storedToken = strtoupper(trim((string)($user['reset_token'] ?? '')));
            if ($storedToken === '' || !hash_equals($storedToken, $code)) {
                flash('Hatalı doğrulama kodu! Lütfen e-postanıza (veya Spam klasörünüze) gelen 6 haneli kodu kontrol ediniz.', 'danger');
                render_view('verify_reset_code', ['email' => (string)$user['email'], 'current_user' => AuthGuard::currentUser($pdo)]);
            }

            $exp = parse_utc_datetime($user['reset_token_expires_at'] ?? null);
            if ($exp && $exp < utc_now()) {
                flash('Doğrulama kodunun 15 dakikalık süresi dolmuştur. Lütfen "Kodu Tekrar Gönder" butonuna basınız.', 'warning');
                render_view('verify_reset_code', ['email' => (string)$user['email'], 'current_user' => AuthGuard::currentUser($pdo)]);
            }

            $_SESSION['pending_reset_email'] = (string)$user['email'];
            $_SESSION['verified_reset_user_id'] = (int)$user['id'];
            $_SESSION['verified_reset_token'] = $storedToken;
            flash('✅ Doğrulama kodu onaylandı! Şimdi yeni şifrenizi belirleyebilirsiniz.', 'success');
            redirect_to(url_for('reset_password'));
        }

        render_view('verify_reset_code', ['email' => $email, 'current_user' => AuthGuard::currentUser($pdo)]);
    }

    public static function resetPassword(PDO $pdo, array $config): void
    {
        $verifiedUserId = (int)($_SESSION['verified_reset_user_id'] ?? 0);
        $verifiedToken = strtoupper(trim((string)($_SESSION['verified_reset_token'] ?? '')));
        $fallbackEmail = trim((string)($_GET['email'] ?? ($_SESSION['pending_reset_email'] ?? '')));

        if ($verifiedUserId <= 0 || $verifiedToken === '') {
            flash('Yeni şifre belirlemeden önce e-postanıza gelen 6 haneli doğrulama kodunu onaylamanız gerekmektedir.', 'warning');
            redirect_to(url_for('verify_reset_code', ['email' => $fallbackEmail]));
        }

        $user = UserModel::findById($pdo, $verifiedUserId);
        if (!$user) {
            unset($_SESSION['verified_reset_user_id'], $_SESSION['verified_reset_token']);
            flash('Kullanıcı hesabı bulunamadı.', 'danger');
            redirect_to(url_for('forgot_password'));
        }
        if (!empty($user['is_suspended'])) {
            unset($_SESSION['verified_reset_user_id'], $_SESSION['verified_reset_token']);
            flash(AuthGuard::SUSPENDED_BLOCK_MSG, 'danger');
            redirect_to(url_for('login'));
        }

        $storedToken = strtoupper(trim((string)($user['reset_token'] ?? '')));
        if ($storedToken === '' || !hash_equals($storedToken, $verifiedToken)) {
            unset($_SESSION['verified_reset_user_id'], $_SESSION['verified_reset_token']);
            flash('Doğrulama oturumunuz geçersiz. Lütfen e-postanıza gelen kodu tekrar giriniz.', 'warning');
            redirect_to(url_for('verify_reset_code', ['email' => $user['email']]));
        }

        $exp = parse_utc_datetime($user['reset_token_expires_at'] ?? null);
        if ($exp && $exp < utc_now()) {
            unset($_SESSION['verified_reset_user_id'], $_SESSION['verified_reset_token']);
            flash('Doğrulama kodunun 15 dakikalık süresi dolmuş. Lütfen yeni bir kod talep ediniz.', 'warning');
            redirect_to(url_for('verify_reset_code', ['email' => $user['email']]));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            RateLimiter::enforce($config['base_dir'], 'reset_password', 15, 60, '/reset-password');
            Security::verifyCsrfOrRedirect('/reset-password');

            $newPw = trim((string)($_POST['new_password'] ?? ''));
            $confirmPw = trim((string)($_POST['confirm_password'] ?? ''));

            if ($newPw === '' || $confirmPw === '') {
                flash('Lütfen yeni şifre alanlarını eksiksiz doldurunuz.', 'danger');
                render_view('reset_password', ['email' => (string)$user['email'], 'current_user' => AuthGuard::currentUser($pdo)]);
            }

            if ($newPw !== $confirmPw) {
                flash('Girilen yeni şifreler birbiriyle uyuşmuyor.', 'danger');
                render_view('reset_password', ['email' => (string)$user['email'], 'current_user' => AuthGuard::currentUser($pdo)]);
            }

            [$validPw, $pwMsg] = validate_password_complexity($newPw);
            if (!$validPw) {
                flash($pwMsg, 'danger');
                render_view('reset_password', ['email' => (string)$user['email'], 'current_user' => AuthGuard::currentUser($pdo)]);
            }

            $pdo->prepare('UPDATE users SET password_hash = ?, reset_token = NULL, reset_token_expires_at = NULL, failed_login_attempts = 0 WHERE id = ?')
                ->execute([UserModel::hashPassword($newPw), $user['id']]);

            unset($_SESSION['pending_reset_email'], $_SESSION['verified_reset_user_id'], $_SESSION['verified_reset_token']);
            flash('🎉 Şifreniz başarıyla sıfırlandı! Yeni şifrenizle giriş yapabilirsiniz.', 'success');
            redirect_to(url_for('login'));
        }

        render_view('reset_password', ['email' => (string)$user['email'], 'current_user' => AuthGuard::currentUser($pdo)]);
    }
}
