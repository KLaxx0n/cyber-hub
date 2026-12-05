<?php
declare(strict_types=1);

final class MainController
{
    public static function health(): void
    {
        json_response(['status' => 'healthy', 'service' => 'cyber-hub'], 200);
    }

    private static function getPlatformStats(PDO $pdo): array
    {
        $totalUsers = (int)$pdo->query('SELECT COUNT(*) FROM users WHERE is_verified = 1')->fetchColumn();
        $redLabs = (int)$pdo->query("SELECT COUNT(*) FROM labs WHERE category = 'red_team' AND is_published = 1")->fetchColumn();
        $blueLabs = (int)$pdo->query("SELECT COUNT(*) FROM labs WHERE category = 'blue_team' AND is_published = 1")->fetchColumn();
        $purpleLabs = (int)$pdo->query("SELECT COUNT(*) FROM labs WHERE category = 'purple_team' AND is_published = 1")->fetchColumn();
        $totalLabs = $redLabs + $blueLabs + $purpleLabs;

        return [
            'total_users' => $totalUsers,
            'total_labs' => $totalLabs,
            'red_labs' => $redLabs,
            'blue_labs' => $blueLabs,
            'purple_labs' => $purpleLabs,
        ];
    }

    public static function index(PDO $pdo): void
    {
        $stats = self::getPlatformStats($pdo);
        $baseDir = dirname(__DIR__, 2);

        $recentFeedbacks = $pdo->query("SELECT * FROM user_feedbacks WHERE is_public = 1 ORDER BY created_at DESC LIMIT 4")->fetchAll();
        $feedbackCount = (int)$pdo->query("SELECT COUNT(*) FROM user_feedbacks WHERE is_public = 1")->fetchColumn();

        render_view('index', array_merge($stats, [
            'current_user' => AuthGuard::currentUser($pdo),
            'team_ctx' => TeamConfig::getContext($baseDir),
            'recent_feedbacks' => $recentFeedbacks,
            'feedback_count' => $feedbackCount,
            'support_email' => FeedbackModel::SUPPORT_EMAIL,
        ]));
    }

    public static function feedbackPage(PDO $pdo, array $config): void
    {
        $activeUser = AuthGuard::currentUser($pdo);
        $formData = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            RateLimiter::enforce($config['base_dir'], 'feedback', 12, 60, '/geri-bildirim');
            Security::verifyCsrfOrRedirect();

            $senderName = trim((string)($_POST['sender_name'] ?? ''));
            if ($senderName === '' && $activeUser) {
                $senderName = (string)$activeUser['username'];
            }
            $senderEmail = strtolower(trim((string)($_POST['sender_email'] ?? '')));
            $category = trim((string)($_POST['category'] ?? 'Genel'));
            if (!in_array($category, FeedbackModel::CATEGORIES, true)) {
                $category = 'Genel';
            }
            $rating = isset($_POST['rating']) && is_numeric($_POST['rating']) ? max(1, min(5, (int)$_POST['rating'])) : 5;
            $message = trim((string)($_POST['message'] ?? ''));
            $isPublic = isset($_POST['is_public']) ? 1 : 0;

            $formData = [
                'sender_name' => $senderName,
                'sender_email' => $senderEmail,
                'category' => $category,
                'rating' => $rating,
                'message' => $message,
                'is_public' => (bool)$isPublic,
            ];

            $nameLen = mb_strlen($senderName, 'UTF-8');
            $msgLen = mb_strlen($message, 'UTF-8');
            $emailValid = $senderEmail === '' || (mb_strlen($senderEmail, 'UTF-8') <= 120 && str_contains($senderEmail, '@') && str_contains(substr($senderEmail, strrpos($senderEmail, '@') + 1), '.'));

            if ($nameLen < 2 || $nameLen > 80) {
                flash('Lütfen adınızı veya kullanıcı adınızı (2-80 karakter) giriniz.', 'danger');
            } elseif (!$emailValid) {
                flash('Lütfen geçerli bir e-posta adresi giriniz veya alanı boş bırakınız.', 'danger');
            } elseif ($msgLen < 5 || $msgLen > 1500) {
                flash('Geri bildirim mesajınız en az 5, en fazla 1500 karakter olmalıdır.', 'danger');
            } else {
                $stmt = $pdo->prepare('
                    INSERT INTO user_feedbacks (user_id, sender_name, sender_email, category, rating, message, is_public, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ');
                $stmt->execute([
                    $activeUser ? (int)$activeUser['id'] : null,
                    $senderName,
                    $senderEmail !== '' ? $senderEmail : null,
                    $category,
                    $rating,
                    $message,
                    $isPublic,
                    utc_now_str(),
                ]);

                [$mailSent] = MailService::sendFeedbackNotificationEmail(
                    $config,
                    $senderName,
                    $senderEmail,
                    $category,
                    $rating,
                    $message,
                    FeedbackModel::SUPPORT_EMAIL
                );

                if ($mailSent) {
                    flash('Geri bildiriminiz alındı ve ' . FeedbackModel::SUPPORT_EMAIL . ' adresimize iletildi. Teşekkür ederiz!', 'success');
                } else {
                    flash('Geri bildiriminiz platforma kaydedildi! Doğrudan e-posta atmak isterseniz ' . FeedbackModel::SUPPORT_EMAIL . ' adresini kullanabilirsiniz.', 'success');
                }
                redirect_to(url_for('feedback_page') . '#geri-donusler');
            }
        }

        $feedbacks = $pdo->query("
            SELECT f.*, u.username AS author_username, u.role AS author_role, u.is_leader AS author_is_leader, u.is_founder AS author_is_founder
            FROM user_feedbacks f
            LEFT JOIN users u ON u.id = f.user_id
            WHERE f.is_public = 1
            ORDER BY f.created_at DESC
            LIMIT 50
        ")->fetchAll();

        $feedbackCount = count($feedbacks);
        $avgRating = 0;
        if ($feedbackCount > 0) {
            $sumR = 0;
            foreach ($feedbacks as $f) {
                $sumR += ((int)($f['rating'] ?? 5)) ?: 5;
            }
            $avgRating = round($sumR / $feedbackCount, 1);
        }

        render_view('feedback', [
            'current_user' => $activeUser,
            'feedbacks' => $feedbacks,
            'feedback_count' => $feedbackCount,
            'avg_rating' => $avgRating,
            'categories' => FeedbackModel::CATEGORIES,
            'form_data' => $formData,
            'support_email' => FeedbackModel::SUPPORT_EMAIL,
        ]);
    }

    public static function bizKimiz(PDO $pdo): void
    {
        $stats = self::getPlatformStats($pdo);
        $baseDir = dirname(__DIR__, 2);
        $teamCtx = TeamConfig::getContext($baseDir);

        render_view('biz_kimiz', array_merge($stats, $teamCtx, [
            'current_user' => AuthGuard::currentUser($pdo),
        ]));
    }

    public static function about(): void
    {
        redirect_to(url_for('biz_kimiz'));
    }

    public static function dashboard(PDO $pdo): void
    {
        $user = AuthGuard::requireLogin($pdo);
        $userId = (int)$user['id'];

        $rankStmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE is_verified = 1 AND score > ?');
        $rankStmt->execute([(int)$user['score']]);
        $rank = ((int)$rankStmt->fetchColumn()) + 1;

        $progStmt = $pdo->prepare("
            SELECT p.*, l.title AS lab_title, l.category AS lab_category
            FROM user_lab_progress p
            JOIN labs l ON l.id = p.lab_id
            WHERE p.user_id = ? AND p.is_completed = 1
            ORDER BY p.completed_at DESC
        ");
        $progStmt->execute([$userId]);
        $completedProgress = $progStmt->fetchAll();
        $completedLabIds = array_map(static fn(array $p) => (int)$p['lab_id'], $completedProgress);

        $redIds = $pdo->query("SELECT id FROM labs WHERE category = 'red_team' AND is_published = 1")->fetchAll(PDO::FETCH_COLUMN);
        $blueIds = $pdo->query("SELECT id FROM labs WHERE category = 'blue_team' AND is_published = 1")->fetchAll(PDO::FETCH_COLUMN);
        $redIds = array_map('intval', $redIds);
        $blueIds = array_map('intval', $blueIds);

        $totalRed = max(1, count($redIds));
        $totalBlue = max(1, count($blueIds));
        $completedRed = count(array_intersect($completedLabIds, $redIds));
        $completedBlue = count(array_intersect($completedLabIds, $blueIds));

        $redPercent = (int)(($completedRed / $totalRed) * 100);
        $bluePercent = (int)(($completedBlue / $totalBlue) * 100);
        $earnedBadges = UserModel::earnedBadges($pdo, $user);

        render_view('dashboard', [
            'current_user' => $user,
            'user' => $user,
            'rank' => $rank,
            'completed_progress' => $completedProgress,
            'completed_red' => $completedRed,
            'total_red' => $totalRed,
            'red_percent' => $redPercent,
            'completed_blue' => $completedBlue,
            'total_blue' => $totalBlue,
            'blue_percent' => $bluePercent,
            'earned_badges' => $earnedBadges,
        ]);
    }

    public static function leaderboard(PDO $pdo): void
    {
        $users = $pdo->query('SELECT * FROM users WHERE is_verified = 1 ORDER BY score DESC, created_at ASC')->fetchAll();

        // Precompute completed labs & first bloods in bulk (avoids N+1 queries)
        $statsRows = $pdo->query('
            SELECT user_id,
                   SUM(CASE WHEN is_completed = 1 THEN 1 ELSE 0 END) AS completed_cnt,
                   SUM(CASE WHEN is_completed = 1 AND is_first_blood = 1 THEN 1 ELSE 0 END) AS fb_cnt
            FROM user_lab_progress
            GROUP BY user_id
        ')->fetchAll();
        $userStats = [];
        foreach ($statsRows as $sr) {
            $userStats[(int)$sr['user_id']] = [
                'completed' => (int)$sr['completed_cnt'],
                'first_bloods' => (int)$sr['fb_cnt'],
            ];
        }

        $redUsers = array_values(array_filter($users, static fn($u) => ($u['assigned_team'] ?? '') === 'red_team'));
        $blueUsers = array_values(array_filter($users, static fn($u) => ($u['assigned_team'] ?? '') === 'blue_team'));
        $purpleUsers = array_values(array_filter($users, static fn($u) => ($u['assigned_team'] ?? '') === 'purple_team'));

        $sumScore = static fn(array $list): int => array_reduce($list, static fn(int $c, array $u) => $c + (int)$u['score'], 0);
        $redScore = $sumScore($redUsers);
        $blueScore = $sumScore($blueUsers);
        $purpleScore = $sumScore($purpleUsers);
        $totalTeamScore = max(1, $redScore + $blueScore + $purpleScore);

        $redPct = round(($redScore / $totalTeamScore) * 100, 1);
        $bluePct = round(($blueScore / $totalTeamScore) * 100, 1);
        $purplePct = round(($purpleScore / $totalTeamScore) * 100, 1);

        $teamCounts = [
            'red_team' => count($redUsers),
            'blue_team' => count($blueUsers),
            'purple_team' => count($purpleUsers),
        ];

        render_view('leaderboard', [
            'current_user' => AuthGuard::currentUser($pdo),
            'users' => $users,
            'user_stats' => $userStats,
            'team_counts' => $teamCounts,
            'red_score' => $redScore,
            'blue_score' => $blueScore,
            'purple_score' => $purpleScore,
            'red_pct' => $redPct,
            'blue_pct' => $bluePct,
            'purple_pct' => $purplePct,
        ]);
    }

    public static function eventsPage(PDO $pdo): void
    {
        $allEvents = $pdo->query('SELECT * FROM cyber_events ORDER BY event_date ASC')->fetchAll();

        $upcoming = [];
        $past = [];
        foreach ($allEvents as $ev) {
            if (EventModel::isPast($ev)) {
                $past[] = $ev;
            } else {
                $upcoming[] = $ev;
            }
        }

        usort($upcoming, static function (array $a, array $b): int {
            $ao = EventModel::isOngoing($a) ? 1 : 0;
            $bo = EventModel::isOngoing($b) ? 1 : 0;
            if ($ao !== $bo) {
                return $ao <=> $bo;
            }
            return strcmp((string)$a['event_date'], (string)$b['event_date']);
        });

        $countdownEvent = null;
        foreach ($upcoming as $ev) {
            if (!EventModel::isOngoing($ev)) {
                $countdownEvent = $ev;
                break;
            }
        }

        render_view('events', [
            'current_user' => AuthGuard::currentUser($pdo),
            'upcoming_events' => $upcoming,
            'past_events' => $past,
            'countdown_event' => $countdownEvent,
        ]);
    }

    private static function parseEventDatetime(string $str): ?DateTimeImmutable
    {
        foreach (['Y-m-d\TH:i', 'Y-m-d'] as $fmt) {
            $dt = DateTimeImmutable::createFromFormat('!' . $fmt, $str, new DateTimeZone('UTC'));
            if ($dt !== false) {
                return $dt;
            }
        }
        return null;
    }

    private static function extractEventForm(): array
    {
        $title = trim((string)($_POST['title'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $eventType = trim((string)($_POST['event_type'] ?? 'CTF')) ?: 'CTF';
        $location = trim((string)($_POST['location'] ?? '')) ?: 'NÖHÜ Siber Lab';
        $dateStr = trim((string)($_POST['event_date'] ?? ''));
        $endDateStr = trim((string)($_POST['end_date'] ?? ''));
        $externalLink = trim((string)($_POST['external_link'] ?? '')) ?: null;
        $organizer = trim((string)($_POST['organizer'] ?? '')) ?: 'NÖHÜ Siber Güvenlik Kulübü';

        if ($title === '' || $description === '' || $dateStr === '') {
            return [null, 'Lütfen etkinlik başlığı, açıklaması ve tarihini eksiksiz giriniz.'];
        }
        $eventDate = self::parseEventDatetime($dateStr);
        if (!$eventDate) {
            return [null, 'Geçersiz başlangıç tarihi formatı.'];
        }
        $endDate = null;
        if ($endDateStr !== '') {
            $endDate = self::parseEventDatetime($endDateStr);
            if (!$endDate) {
                return [null, 'Geçersiz bitiş tarihi formatı.'];
            }
            if ($endDate < $eventDate) {
                return [null, 'Bitiş tarihi başlangıç tarihinden önce olamaz.'];
            }
        }

        return [[
            'title' => $title,
            'description' => $description,
            'event_type' => $eventType,
            'location' => $location,
            'event_date' => $eventDate->format('Y-m-d H:i:s'),
            'end_date' => $endDate ? $endDate->format('Y-m-d H:i:s') : null,
            'external_link' => $externalLink,
            'organizer' => $organizer,
        ], null];
    }

    public static function adminAddEvent(PDO $pdo): void
    {
        AuthGuard::requireLeader($pdo);
        if (!empty($_POST['csrf_token'])) {
            Security::verifyCsrfOrRedirect();
        }
        [$data, $err] = self::extractEventForm();
        if ($err !== null) {
            flash($err, 'danger');
            redirect_to(url_for('events_page'));
        }

        $stmt = $pdo->prepare('INSERT INTO cyber_events (title, description, event_type, location, event_date, end_date, external_link, organizer, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['title'], $data['description'], $data['event_type'], $data['location'],
            $data['event_date'], $data['end_date'], $data['external_link'], $data['organizer'], utc_now_str(),
        ]);
        flash("'{$data['title']}' etkinliği başarıyla takvime eklendi.", 'success');
        redirect_to(url_for('events_page'));
    }

    public static function adminEditEvent(PDO $pdo, int $eventId): void
    {
        AuthGuard::requireLeader($pdo);
        if (!empty($_POST['csrf_token'])) {
            Security::verifyCsrfOrRedirect();
        }
        $check = $pdo->prepare('SELECT * FROM cyber_events WHERE id = ? LIMIT 1');
        $check->execute([$eventId]);
        if (!$check->fetch()) {
            http_response_code(404);
            echo 'Etkinlik bulunamadı.';
            exit;
        }

        [$data, $err] = self::extractEventForm();
        if ($err !== null) {
            flash($err, 'danger');
            redirect_to(url_for('events_page'));
        }

        $pdo->prepare('UPDATE cyber_events SET title=?, description=?, event_type=?, location=?, event_date=?, end_date=?, external_link=?, organizer=? WHERE id=?')
            ->execute([
                $data['title'], $data['description'], $data['event_type'], $data['location'],
                $data['event_date'], $data['end_date'], $data['external_link'], $data['organizer'], $eventId,
            ]);
        flash("'{$data['title']}' etkinliği başarıyla güncellendi.", 'success');
        redirect_to(url_for('events_page'));
    }

    public static function adminDeleteEvent(PDO $pdo, int $eventId): void
    {
        AuthGuard::requireLeader($pdo);
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['csrf_token'])) {
            Security::verifyCsrfOrRedirect();
        }
        $stmt = $pdo->prepare('SELECT title FROM cyber_events WHERE id = ? LIMIT 1');
        $stmt->execute([$eventId]);
        $ev = $stmt->fetch();
        if (!$ev) {
            http_response_code(404);
            echo 'Etkinlik bulunamadı.';
            exit;
        }
        $pdo->prepare('DELETE FROM cyber_events WHERE id = ?')->execute([$eventId]);
        flash("'{$ev['title']}' etkinliği takvimden silindi.", 'info');
        redirect_to(url_for('events_page'));
    }
}
