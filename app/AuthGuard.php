<?php
declare(strict_types=1);

final class AuthGuard
{
    public const SUSPENDED_BLOCK_MSG = '🚨 Hesabınız askıya alınmıştır ve şu an giriş yapılamaz! Askıyı yalnızca Root (Süper Yönetici) kaldırabilir.';

    public static function rejectSuspendedUser(string $path = '/'): never
    {
        Security::resetSessionPreservingFlashes([]);
        if (is_json_or_api_request($path)) {
            json_response(['success' => false, 'message' => self::SUSPENDED_BLOCK_MSG], 403);
        }
        flash(self::SUSPENDED_BLOCK_MSG, 'danger');
        redirect_to(url_for('login'));
    }

    public static function enforceNotSuspended(PDO $pdo, string $path = '/'): void
    {
        if (empty($_SESSION['user_id'])) {
            return;
        }
        $user = UserModel::findById($pdo, (int)$_SESSION['user_id']);
        if (!$user) {
            unset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['pending_2fa_user_id']);
            return;
        }
        if (!empty($user['is_suspended'])) {
            self::rejectSuspendedUser($path);
        }
        if (empty($user['is_verified']) && !UserModel::isSuperadmin($user)) {
            $pendingEmail = (string)($user['email'] ?? '');
            Security::resetSessionPreservingFlashes(['pending_verify_email' => $pendingEmail]);
            $msg = 'Hesabınız henüz e-posta ile doğrulanmamış. Lütfen e-postanıza gelen 6 haneli doğrulama kodunu giriniz.';
            if (is_json_or_api_request($path)) {
                json_response(['success' => false, 'message' => $msg], 403);
            }
            flash($msg, 'warning');
            redirect_to(url_for('verify', ['email' => $pendingEmail]));
        }
    }

    public static function currentUser(PDO $pdo): ?array
    {
        if (empty($_SESSION['user_id'])) {
            return null;
        }
        $user = UserModel::findById($pdo, (int)$_SESSION['user_id']);
        if (!$user || !empty($user['is_suspended'])) {
            $_SESSION = ['csrf_token' => Security::csrfToken()];
            return null;
        }
        if (empty($user['is_verified']) && !UserModel::isSuperadmin($user)) {
            $pendingEmail = (string)($user['email'] ?? '');
            $_SESSION = ['csrf_token' => Security::csrfToken(), 'pending_verify_email' => $pendingEmail];
            return null;
        }
        return $user;
    }

    public static function requireLogin(PDO $pdo): array
    {
        if (empty($_SESSION['user_id'])) {
            flash('Bu sayfayı görüntülemek için lütfen önce giriş yapınız.', 'warning');
            redirect_to(url_for('login', ['next' => current_full_url()]));
        }
        $user = UserModel::findById($pdo, (int)$_SESSION['user_id']);
        if (!$user) {
            $_SESSION = ['csrf_token' => Security::csrfToken()];
            flash('Oturum süreniz dolmuş veya hesap bulunamadı. Lütfen tekrar giriş yapınız.', 'warning');
            redirect_to(url_for('login'));
        }
        if (!empty($user['is_suspended'])) {
            self::rejectSuspendedUser();
        }
        if (empty($user['is_verified']) && !UserModel::isSuperadmin($user)) {
            $pendingEmail = (string)($user['email'] ?? '');
            Security::resetSessionPreservingFlashes(['pending_verify_email' => $pendingEmail]);
            flash('Hesabınız henüz e-posta ile doğrulanmamış. Lütfen e-postanıza gelen 6 haneli doğrulama kodunu giriniz.', 'warning');
            redirect_to(url_for('verify', ['email' => $pendingEmail]));
        }
        return $user;
    }

    public static function requireLabAccess(PDO $pdo, string $path): array
    {
        if (empty($_SESSION['user_id'])) {
            if (is_json_or_api_request($path)) {
                json_response(['success' => false, 'message' => 'Bu işlemi gerçekleştirmek için giriş yapmalısınız.'], 401);
            }
            flash('Bu sayfayı görüntülemek için lütfen önce giriş yapınız.', 'warning');
            redirect_to(url_for('login', ['next' => current_full_url()]));
        }
        $user = UserModel::findById($pdo, (int)$_SESSION['user_id']);
        if (!$user) {
            $_SESSION = ['csrf_token' => Security::csrfToken()];
            if (is_json_or_api_request($path)) {
                json_response(['success' => false, 'message' => 'Oturum geçersiz.'], 401);
            }
            flash('Oturum süreniz dolmuş veya hesap bulunamadı. Lütfen tekrar giriş yapınız.', 'warning');
            redirect_to(url_for('login'));
        }
        if (!empty($user['is_suspended'])) {
            self::rejectSuspendedUser($path);
        }
        if (empty($user['is_verified']) && !UserModel::isSuperadmin($user)) {
            $pendingEmail = (string)($user['email'] ?? '');
            Security::resetSessionPreservingFlashes(['pending_verify_email' => $pendingEmail]);
            $msg = 'Hesabınız henüz e-posta ile doğrulanmamış. Lütfen e-postanıza gelen 6 haneli doğrulama kodunu giriniz.';
            if (is_json_or_api_request($path)) {
                json_response(['success' => false, 'message' => $msg], 403);
            }
            flash($msg, 'warning');
            redirect_to(url_for('verify', ['email' => $pendingEmail]));
        }
        if (UserModel::isUnregistered($user)) {
            $msg = 'Laboratuvarlara erişim izniniz yok. Hesabınız "Kayıtsız" rolünde olduğu için yöneticinin rolünüzü "Öğrenci" olarak onaylaması gerekmektedir.';
            if (is_json_or_api_request($path)) {
                json_response(['success' => false, 'message' => $msg], 403);
            }
            flash($msg, 'warning');
            redirect_to(url_for('dashboard'));
        }
        return $user;
    }

    public static function requireLeader(PDO $pdo): array
    {
        if (empty($_SESSION['user_id'])) {
            flash('Bu sayfayı görüntülemek için lütfen önce giriş yapınız.', 'warning');
            redirect_to(url_for('login', ['next' => current_full_url()]));
        }
        $user = UserModel::findById($pdo, (int)$_SESSION['user_id']);
        if (!$user) {
            $_SESSION = ['csrf_token' => Security::csrfToken()];
            flash('Oturum geçersiz. Lütfen tekrar giriş yapınız.', 'warning');
            redirect_to(url_for('login'));
        }
        if (!empty($user['is_suspended'])) {
            self::rejectSuspendedUser();
        }
        if (!UserModel::isTeamLeader($user)) {
            flash('Bu sayfaya erişim yetkiniz bulunmamaktadır. Yalnızca Takım Liderleri ve Süper Yöneticiler görüntüleyebilir.', 'danger');
            redirect_to(url_for('dashboard'));
        }
        return $user;
    }

    public static function requireSuperadmin(PDO $pdo): array
    {
        if (empty($_SESSION['user_id'])) {
            flash('Bu sayfayı görüntülemek için lütfen önce giriş yapınız.', 'warning');
            redirect_to(url_for('login', ['next' => current_full_url()]));
        }
        $user = UserModel::findById($pdo, (int)$_SESSION['user_id']);
        if (!$user) {
            $_SESSION = ['csrf_token' => Security::csrfToken()];
            flash('Oturum geçersiz. Lütfen tekrar giriş yapınız.', 'warning');
            redirect_to(url_for('login'));
        }
        if (!empty($user['is_suspended'])) {
            self::rejectSuspendedUser();
        }
        if (!UserModel::isSuperadmin($user)) {
            flash('Bu kritik işlem için yetkiniz yetersiz. Yalnızca Süper Yönetici (Root) gerçekleştirebilir.', 'danger');
            redirect_to(url_for('admin_panel'));
        }
        return $user;
    }
}
