<?php
declare(strict_types=1);

final class AdminController
{
    public static function panel(PDO $pdo): void
    {
        $currentUser = AuthGuard::requireLeader($pdo);
        $allUsers = $pdo->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll();

        $completedRows = $pdo->query('SELECT user_id, COUNT(*) AS cnt FROM user_lab_progress WHERE is_completed = 1 GROUP BY user_id')->fetchAll();
        $completedMap = [];
        foreach ($completedRows as $r) {
            $completedMap[(int)$r['user_id']] = (int)$r['cnt'];
        }

        $totalUsers = count($allUsers);
        $verifiedUsers = 0;
        $redCount = 0;
        $blueCount = 0;
        $superadminCount = 0;
        $leaderCount = 0;
        $studentCount = 0;
        $unregisteredCount = 0;
        $totalScore = 0;
        $suspendedCount = 0;

        foreach ($allUsers as $u) {
            if (!empty($u['is_verified'])) $verifiedUsers++;
            if (($u['assigned_team'] ?? '') === 'red_team') $redCount++;
            if (($u['assigned_team'] ?? '') === 'blue_team') $blueCount++;
            $isSuper = UserModel::isSuperadmin($u);
            $isLead = UserModel::isTeamLeader($u);
            $isUnreg = UserModel::isUnregistered($u);
            if ($isSuper) $superadminCount++;
            if (($u['role'] ?? '') === 'leader' && !$isSuper) $leaderCount++;
            if ((($u['role'] ?? '') === 'student' || empty($u['role'])) && !$isSuper && !$isLead) $studentCount++;
            if ($isUnreg) $unregisteredCount++;
            if (!empty($u['is_suspended'])) $suspendedCount++;
            $totalScore += (int)$u['score'];
        }

        $totalCompleted = (int)$pdo->query('SELECT COUNT(*) FROM user_lab_progress WHERE is_completed = 1')->fetchColumn();
        $feedbacks = $pdo->query('SELECT * FROM user_feedbacks ORDER BY created_at DESC')->fetchAll();

        render_view('admin', [
            'current_user' => $currentUser,
            'users' => $allUsers,
            'completed_map' => $completedMap,
            'total_users' => $totalUsers,
            'verified_users' => $verifiedUsers,
            'unverified_users' => $totalUsers - $verifiedUsers,
            'suspended_count' => $suspendedCount,
            'red_count' => $redCount,
            'blue_count' => $blueCount,
            'superadmin_count' => $superadminCount,
            'leader_count' => $leaderCount,
            'student_count' => $studentCount,
            'unregistered_count' => $unregisteredCount,
            'total_completed' => $totalCompleted,
            'total_score' => $totalScore,
            'feedbacks' => $feedbacks,
            'support_email' => FeedbackModel::SUPPORT_EMAIL,
        ]);
    }

    public static function deleteFeedback(PDO $pdo, int $feedbackId): void
    {
        AuthGuard::requireSuperadmin($pdo);
        if (!empty($_POST['csrf_token'])) {
            Security::verifyCsrfOrRedirect();
        }
        $stmt = $pdo->prepare('SELECT id FROM user_feedbacks WHERE id = ? LIMIT 1');
        $stmt->execute([$feedbackId]);
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo 'Geri bildirim bulunamadı.';
            exit;
        }
        $pdo->prepare('DELETE FROM user_feedbacks WHERE id = ?')->execute([$feedbackId]);
        flash('Geri bildirim mesajı Root yetkisiyle silindi.', 'info');
        $returnTo = (string)($_POST['return_to'] ?? 'admin');
        if ($returnTo === 'feedback') {
            redirect_to(url_for('feedback_page') . '#geri-donusler');
        }
        if ($returnTo === 'index') {
            redirect_to(url_for('index') . '#geri-bildirim');
        }
        redirect_to(url_for('admin_panel') . '#admin-feedbacks');
    }

    private static function requireTargetUser(PDO $pdo, int $userId): array
    {
        $u = UserModel::findById($pdo, $userId);
        if (!$u) {
            http_response_code(404);
            echo 'Kullanıcı bulunamadı.';
            exit;
        }
        return $u;
    }

    public static function setTeam(PDO $pdo, int $userId): void
    {
        AuthGuard::requireLeader($pdo);
        if (!empty($_POST['csrf_token'])) {
            Security::verifyCsrfOrRedirect();
        }
        $target = self::requireTargetUser($pdo, $userId);
        $newTeam = (string)($_POST['team'] ?? 'unassigned');
        if (!in_array($newTeam, ['red_team', 'blue_team', 'purple_team', 'unassigned'], true)) {
            flash('Geçersiz takım seçimi.', 'danger');
            redirect_to(url_for('admin_panel'));
        }
        $pdo->prepare('UPDATE users SET assigned_team = ? WHERE id = ?')->execute([$newTeam, $userId]);
        $labels = [
            'red_team' => 'Red Team (Saldırı)',
            'blue_team' => 'Blue Team (Savunma)',
            'purple_team' => 'Purple Team (Karma)',
            'unassigned' => 'Atanmamış',
        ];
        flash("'{$target['username']}' öğrencisi başarıyla {$labels[$newTeam]} grubuna atandı.", 'success');
        redirect_to(url_for('admin_panel'));
    }

    public static function verifyUser(PDO $pdo, int $userId): void
    {
        AuthGuard::requireSuperadmin($pdo);
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['csrf_token'])) {
            Security::verifyCsrfOrRedirect();
        }
        $target = self::requireTargetUser($pdo, $userId);
        $pdo->prepare('UPDATE users SET is_verified = 1, verification_code = NULL, verification_code_expires_at = NULL WHERE id = ?')->execute([$userId]);
        flash("'{$target['username']}' kullanıcısı başarıyla doğrulandı.", 'success');
        redirect_to(url_for('admin_panel'));
    }

    public static function deleteUser(PDO $pdo, int $userId): void
    {
        $current = AuthGuard::requireSuperadmin($pdo);
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['csrf_token'])) {
            Security::verifyCsrfOrRedirect();
        }
        $target = self::requireTargetUser($pdo, $userId);
        if ((int)$target['id'] === (int)$current['id']) {
            flash('Kendi yönetici hesabınızı silemezsiniz.', 'danger');
            redirect_to(url_for('admin_panel'));
        }
        if (UserModel::isSuperadmin($target)) {
            flash('Süper Yönetici (Root) hesabı silinemez.', 'danger');
            redirect_to(url_for('admin_panel'));
        }
        $username = (string)$target['username'];
        $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$userId]);
        flash("'{$username}' kullanıcısı ve tüm kayıtları Süper Yönetici yetkisiyle silindi.", 'info');
        redirect_to(url_for('admin_panel'));
    }

    public static function toggleSuspend(PDO $pdo, int $userId): void
    {
        $current = AuthGuard::requireSuperadmin($pdo);
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['csrf_token'])) {
            Security::verifyCsrfOrRedirect();
        }
        $target = self::requireTargetUser($pdo, $userId);
        if ((int)$target['id'] === (int)$current['id'] && empty($target['is_suspended'])) {
            flash('Kendi yönetici hesabınızı askıya alamazsınız.', 'warning');
            redirect_to(url_for('admin_panel'));
        }
        if (!empty($target['is_suspended'])) {
            $pdo->prepare('UPDATE users SET is_suspended = 0, failed_login_attempts = 0 WHERE id = ?')->execute([$userId]);
            flash("'{$target['username']}' kullanıcısının hesap askısı Süper Yönetici tarafından kaldırıldı. Kullanıcı artık sisteme giriş yapabilir.", 'success');
        } else {
            $pdo->prepare('UPDATE users SET is_suspended = 1, failed_login_attempts = 3, reset_token = NULL, reset_token_expires_at = NULL WHERE id = ?')->execute([$userId]);
            flash("'{$target['username']}' hesabı Süper Yönetici tarafından askıya alındı.", 'warning');
        }
        redirect_to(url_for('admin_panel'));
    }

    public static function setRole(PDO $pdo, int $userId): void
    {
        AuthGuard::requireSuperadmin($pdo);
        if (!empty($_POST['csrf_token'])) {
            Security::verifyCsrfOrRedirect();
        }
        $target = self::requireTargetUser($pdo, $userId);
        $newRole = (string)($_POST['role'] ?? 'student');
        if (!in_array($newRole, ['unregistered', 'student', 'leader', 'superadmin', 'root'], true)) {
            flash('Geçersiz rol seçimi.', 'danger');
            redirect_to(url_for('admin_panel'));
        }

        if (in_array($newRole, ['superadmin', 'root'], true)) {
            $canonical = 'root';
            $isLeader = 1;
            $isFounder = 1;
        } elseif ($newRole === 'leader') {
            $canonical = 'leader';
            $isLeader = 1;
            $isFounder = 0;
        } elseif ($newRole === 'unregistered') {
            $canonical = 'unregistered';
            $isLeader = 0;
            $isFounder = 0;
        } else {
            $canonical = 'student';
            $isLeader = 0;
            $isFounder = 0;
        }

        $pdo->prepare('UPDATE users SET role = ?, is_leader = ?, is_founder = ? WHERE id = ?')
            ->execute([$canonical, $isLeader, $isFounder, $userId]);

        $roleNames = [
            'root' => 'Root (Süper Yönetici)',
            'leader' => 'Takım Lideri',
            'student' => 'Öğrenci',
            'unregistered' => 'Kayıtsız',
        ];
        flash("'{$target['username']}' kullanıcısının rolü '{$roleNames[$canonical]}' olarak başarıyla güncellendi.", 'success');
        redirect_to(url_for('admin_panel'));
    }

    public static function adjustScore(PDO $pdo, int $userId): void
    {
        AuthGuard::requireSuperadmin($pdo);
        if (!empty($_POST['csrf_token'])) {
            Security::verifyCsrfOrRedirect();
        }
        $target = self::requireTargetUser($pdo, $userId);
        $rawDelta = $_POST['score_delta'] ?? null;
        if (!is_numeric($rawDelta)) {
            flash('Geçersiz puan değeri.', 'danger');
            redirect_to(url_for('admin_panel'));
        }
        $delta = (int)$rawDelta;
        $newScore = max(0, (int)$target['score'] + $delta);
        $pdo->prepare('UPDATE users SET score = ? WHERE id = ?')->execute([$newScore, $userId]);
        $signed = $delta >= 0 ? ('+' . $delta) : (string)$delta;
        flash("'{$target['username']}' kullanıcısına {$signed} puan uygulandı. Güncel puan: {$newScore} P", 'success');
        redirect_to(url_for('admin_panel'));
    }

    public static function toggleLeader(PDO $pdo, int $userId): void
    {
        $current = AuthGuard::requireSuperadmin($pdo);
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['csrf_token'])) {
            Security::verifyCsrfOrRedirect();
        }
        $target = self::requireTargetUser($pdo, $userId);
        if (!empty($target['is_founder']) && !empty($target['is_leader'])) {
            flash("'{$target['username']}' kurucu liderdir, yetkisi kaldırılamaz.", 'warning');
            redirect_to(url_for('admin_panel'));
        }
        if ((int)$target['id'] === (int)$current['id']) {
            flash('Kendi yönetici yetkinizi kaldıramazsınız.', 'warning');
            redirect_to(url_for('admin_panel'));
        }
        $nowLeader = empty($target['is_leader']) ? 1 : 0;
        $newRole = $nowLeader ? 'leader' : 'student';
        $pdo->prepare('UPDATE users SET is_leader = ?, role = ? WHERE id = ?')->execute([$nowLeader, $newRole, $userId]);
        if ($nowLeader) {
            flash("'{$target['username']}' kullanıcısına başarıyla Takım Lideri yetkisi verildi.", 'success');
        } else {
            flash("'{$target['username']}' kullanıcısının Takım Lideri yetkisi geri alındı.", 'info');
        }
        redirect_to(url_for('admin_panel'));
    }

    /** Süper yönetici: doğrulama mailinin neden gitmediğini görmek için test maili gönderir. */
    public static function mailTest(PDO $pdo, array $config): void
    {
        $currentUser = AuthGuard::requireSuperadmin($pdo);
        $mailCfg = $config['mail'] ?? [];
        $envPass = getenv('MAIL_PASSWORD');
        $status = [
            'server' => (string)($mailCfg['server'] ?? '(boş)'),
            'port' => (string)($mailCfg['port'] ?? '(boş)'),
            'username' => (string)($mailCfg['username'] ?? '(boş → iletisim@nöhü-cyberhub.com.tr)'),
            'password_set' => trim((string)($mailCfg['password'] ?? '')) !== '' || (is_string($envPass) && trim($envPass) !== ''),
        ];
        $result = null;
        $to = (string)($currentUser['email'] ?? '');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrfOrRedirect('/admin/mail-test');
            $to = strtolower(trim((string)($_POST['to'] ?? $to)));
            if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
                flash('Geçerli bir e-posta adresi giriniz.', 'danger');
            } else {
                $result = MailService::sendTestEmail($config, $to);
            }
        }
        render_view('admin_mail_test', ['status' => $status, 'result' => $result, 'to' => $to, 'current_user' => $currentUser]);
    }

    private static function labFallbackUrl(string $category): string
    {
        if ($category === 'red_team') return url_for('red_team');
        if ($category === 'blue_team') return url_for('blue_team');
        return url_for('purple_team');
    }

    public static function togglePublishLab(PDO $pdo, int $labId): void
    {
        AuthGuard::requireSuperadmin($pdo);
        Security::verifyCsrfOrRedirect();

        $stmt = $pdo->prepare('SELECT * FROM labs WHERE id = ? LIMIT 1');
        $stmt->execute([$labId]);
        $lab = $stmt->fetch();
        if (!$lab) {
            flash('Laboratuvar bulunamadı.', 'danger');
            redirect_to(url_for('dashboard'));
        }

        $nowPublished = empty($lab['is_published']) ? 1 : 0;
        $pdo->prepare('UPDATE labs SET is_published = ? WHERE id = ?')->execute([$nowPublished, $labId]);

        if ($nowPublished) {
            flash("'{$lab['title']}' laboratuvarı tekrar yayına alındı ve öğrencilere açıldı.", 'success');
        } else {
            flash("'{$lab['title']}' laboratuvarı gizlendi. Yalnızca Root yöneticiler görebilir.", 'warning');
        }

        $next = trim((string)($_POST['redirect_to'] ?? ''));
        if ($next !== '' && is_safe_url($next)) {
            redirect_to($next);
        }
        redirect_to(self::labFallbackUrl((string)$lab['category']));
    }

    public static function deleteLab(PDO $pdo, array $config, int $labId): void
    {
        AuthGuard::requireSuperadmin($pdo);
        Security::verifyCsrfOrRedirect();

        $stmt = $pdo->prepare('SELECT * FROM labs WHERE id = ? LIMIT 1');
        $stmt->execute([$labId]);
        $lab = $stmt->fetch();
        if (!$lab) {
            flash('Laboratuvar bulunamadı.', 'danger');
            redirect_to(url_for('dashboard'));
        }

        $slug = (string)$lab['slug'];
        $title = (string)$lab['title'];
        $category = (string)$lab['category'];

        try {
            $pdo->beginTransaction();
            $pdo->prepare('DELETE FROM lab_writeups WHERE lab_id = ?')->execute([$labId]);
            $pdo->prepare('DELETE FROM user_lab_progress WHERE lab_id = ?')->execute([$labId]);
            $pdo->prepare('DELETE FROM labs WHERE id = ?')->execute([$labId]);
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            flash('Laboratuvar kaldırılırken bir veritabanı hatası oluştu.', 'danger');
            redirect_to(self::labFallbackUrl($category));
        }

        // Seed::run() tarafından yeniden eklenmemesi için silinen slug'ı kaydet
        $dataDir = ($config['base_dir'] ?? dirname(__DIR__, 2)) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'data';
        if (!is_dir($dataDir)) {
            @mkdir($dataDir, 0755, true);
        }
        $deletedFile = $dataDir . DIRECTORY_SEPARATOR . '.deleted_labs.json';
        $deletedSlugs = [];
        if (is_file($deletedFile)) {
            $raw = @file_get_contents($deletedFile);
            $decoded = is_string($raw) ? json_decode($raw, true) : null;
            if (is_array($decoded)) {
                $deletedSlugs = $decoded;
            }
        }
        if ($slug !== '' && !in_array($slug, $deletedSlugs, true)) {
            $deletedSlugs[] = $slug;
            @file_put_contents($deletedFile, json_encode(array_values($deletedSlugs), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        }

        flash("'{$title}' laboratuvarı kalıcı olarak kaldırıldı.", 'warning');

        $next = trim((string)($_POST['redirect_to'] ?? ''));
        if ($next !== '' && is_safe_url($next)) {
            redirect_to($next);
        }
        redirect_to(self::labFallbackUrl($category));
    }
}
