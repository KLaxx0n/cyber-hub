<?php
declare(strict_types=1);

final class LabController
{
    public static function teamLabs(PDO $pdo, string $category, string $viewName): void
    {
        $currentUser = AuthGuard::currentUser($pdo);
        $isSuperadmin = $currentUser && UserModel::isSuperadmin($currentUser);

        $sql = '
            SELECT l.*,
                   (SELECT u.username
                    FROM user_lab_progress p2
                    JOIN users u ON u.id = p2.user_id
                    WHERE p2.lab_id = l.id AND p2.is_first_blood = 1 AND p2.is_completed = 1
                    LIMIT 1) AS first_blood_username
            FROM labs l
            WHERE l.category = ?' . ($isSuperadmin ? '' : ' AND l.is_published = 1') . '
            ORDER BY l.is_published DESC, l.id ASC
        ';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$category]);
        $labs = $stmt->fetchAll();

        $userCompletedIds = [];
        $userProgressMap = [];
        if ($currentUser) {
            $pStmt = $pdo->prepare('SELECT * FROM user_lab_progress WHERE user_id = ?');
            $pStmt->execute([(int)$currentUser['id']]);
            foreach ($pStmt->fetchAll() as $p) {
                if (!empty($p['is_completed'])) {
                    $userCompletedIds[] = (int)$p['lab_id'];
                }
                $userProgressMap[(int)$p['lab_id']] = [
                    'solved_count' => count(LabModel::getSolvedTasks($p)),
                    'earned_points' => (int)($p['earned_points'] ?? 0),
                    'is_completed' => !empty($p['is_completed']),
                ];
            }
        }

        $allCfgs = LabConfigs::all();
        $taskCounts = [];
        $labWarnings = [];
        $labGuides = [];
        $labVideos = [];
        foreach ($allCfgs as $slug => $cfg) {
            $taskCounts[$slug] = count($cfg['tasks'] ?? []);
            if (!empty($cfg['card_warning'])) $labWarnings[$slug] = $cfg['card_warning'];
            if (!empty($cfg['guide_pdf'])) $labGuides[$slug] = $cfg['guide_pdf'];
            if (!empty($cfg['guide_video'])) $labVideos[$slug] = $cfg['guide_video'];
        }

        render_view($viewName, [
            'current_user' => $currentUser,
            'labs' => $labs,
            'user_completed_ids' => $userCompletedIds,
            'user_progress_map' => $userProgressMap,
            'task_counts' => $taskCounts,
            'lab_warnings' => $labWarnings,
            'lab_guides' => $labGuides,
            'lab_videos' => $labVideos,
        ]);
    }

    public static function purpleTeam(PDO $pdo): void
    {
        $labs = $pdo->query("SELECT * FROM labs WHERE category = 'purple_team' ORDER BY id ASC")->fetchAll();
        $userCompletedIds = [];
        $currentUser = AuthGuard::currentUser($pdo);
        if ($currentUser) {
            $stmt = $pdo->prepare('SELECT lab_id FROM user_lab_progress WHERE user_id = ? AND is_completed = 1');
            $stmt->execute([(int)$currentUser['id']]);
            $userCompletedIds = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
        }

        render_view('purple_team', [
            'current_user' => $currentUser,
            'labs' => $labs,
            'user_completed_ids' => $userCompletedIds,
        ]);
    }

    private static function findLabOr404(PDO $pdo, string $slug): array
    {
        $stmt = $pdo->prepare('SELECT * FROM labs WHERE slug = ? LIMIT 1');
        $stmt->execute([$slug]);
        $lab = $stmt->fetch();
        if (!$lab) {
            http_response_code(404);
            echo 'Laboratuvar bulunamadı.';
            exit;
        }
        return $lab;
    }

    private static function categoryEndpoint(string $category): string
    {
        if ($category === 'red_team') return 'red_team';
        if ($category === 'blue_team') return 'blue_team';
        return 'purple_team';
    }

    public static function labDetail(PDO $pdo, string $slug): void
    {
        $user = AuthGuard::requireLabAccess($pdo, '/lab/' . $slug);
        $lab = self::findLabOr404($pdo, $slug);

        if (empty($lab['is_published']) && !UserModel::isSuperadmin($user)) {
            flash('Bu laboratuvar henüz yayına açılmamıştır.', 'warning');
            redirect_to(url_for(self::categoryEndpoint((string)$lab['category'])));
        }

        $pStmt = $pdo->prepare('SELECT * FROM user_lab_progress WHERE user_id = ? AND lab_id = ? LIMIT 1');
        $pStmt->execute([(int)$user['id'], (int)$lab['id']]);
        $progress = $pStmt->fetch();

        if (!$progress) {
            $now = utc_now_str();
            $pdo->prepare("INSERT INTO user_lab_progress (user_id, lab_id, solved_tasks, started_at) VALUES (?, ?, '[]', ?)")
                ->execute([(int)$user['id'], (int)$lab['id'], $now]);
            $pStmt->execute([(int)$user['id'], (int)$lab['id']]);
            $progress = $pStmt->fetch();
        } elseif (empty($progress['started_at'])) {
            $pdo->prepare('UPDATE user_lab_progress SET started_at = ? WHERE id = ?')->execute([utc_now_str(), $progress['id']]);
            $progress['started_at'] = utc_now_str();
        }

        $isSolved = !empty($progress['is_completed']);

        $fbStmt = $pdo->prepare('
            SELECT u.username
            FROM user_lab_progress p
            JOIN users u ON u.id = p.user_id
            WHERE p.lab_id = ? AND p.is_first_blood = 1 AND p.is_completed = 1
            LIMIT 1
        ');
        $fbStmt->execute([(int)$lab['id']]);
        $firstBloodUser = $fbStmt->fetchColumn() ?: null;

        $wStmt = $pdo->prepare('SELECT COUNT(*) FROM lab_writeups WHERE lab_id = ?');
        $wStmt->execute([(int)$lab['id']]);
        $writeupCount = (int)$wStmt->fetchColumn();

        $cfg = LabConfigs::get($slug);
        if (($lab['lab_type'] ?? '') === 'multi_task' && $cfg !== null) {
            $tasks = LabConfigs::getPublicTasks($slug);
            $solvedTaskIds = LabModel::getSolvedTasks($progress);
            $initialScore = 0;
            foreach ($tasks as $t) {
                if (in_array($t['id'], $solvedTaskIds, true)) {
                    $initialScore += (int)$t['points'];
                }
            }

            render_view('lab_multi_task', [
                'current_user' => $user,
                'lab' => $lab,
                'lab_config' => $cfg,
                'tasks' => $tasks,
                'solved_task_ids' => $solvedTaskIds,
                'initial_score' => $initialScore,
                'is_solved' => $isSolved,
                'progress' => $progress,
                'first_blood_user' => $firstBloodUser,
                'writeup_count' => $writeupCount,
                'target_url' => url_for($cfg['target_endpoint']),
            ]);
        }

        render_view('lab_detail', [
            'current_user' => $user,
            'lab' => $lab,
            'is_solved' => $isSolved,
            'progress' => $progress,
            'first_blood_user' => $firstBloodUser,
            'writeup_count' => $writeupCount,
        ]);
    }

    private static function checkTargetAccess(PDO $pdo, string $slug, string $fallbackEndpoint, string $path): void
    {
        $user = AuthGuard::requireLabAccess($pdo, $path);
        $lab = self::findLabOr404($pdo, $slug);
        if (empty($lab['is_published']) && !UserModel::isSuperadmin($user)) {
            flash('Bu hedef kaynak henüz erişime açılmamıştır.', 'warning');
            redirect_to(url_for($fallbackEndpoint));
        }
    }

    public static function bayrakAvi1Target(PDO $pdo): void
    {
        self::checkTargetAccess($pdo, 'red-bayrak-avi-1', 'red_team', '/lab/red-bayrak-avi-1/target');
        render_view('labs/bayrak_avi_1_target', [], null);
    }

    public static function ohsint2Target(PDO $pdo, array $config): void
    {
        self::checkTargetAccess($pdo, 'red-ohsint-2', 'red_team', '/lab/red-ohsint-2/target');
        $filePath = $config['base_dir'] . DIRECTORY_SEPARATOR . 'lab_assets' . DIRECTORY_SEPARATOR . 'numune.jpg';
        self::sendDownloadFile($filePath, 'numune.jpg', 'image/jpeg');
    }

    public static function hayaletKapi3Target(PDO $pdo): void
    {
        self::checkTargetAccess($pdo, 'red-hayalet-kapi-3', 'red_team', '/lab/red-hayalet-kapi-3/target');
        render_view('labs/hayalet_kapi_3_target', [], null);
    }

    public static function blueSocOlay1Target(PDO $pdo, array $config): void
    {
        self::checkTargetAccess($pdo, 'blue-soc-olay-1', 'blue_team', '/lab/blue-soc-olay-1/target');
        $logsDir = $config['base_dir'] . DIRECTORY_SEPARATOR . 'lab_assets' . DIRECTORY_SEPARATOR . 'blue_soc_olay_1';

        $readLines = static function (string $path): array {
            if (!is_file($path)) return [];
            $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if ($lines === false) return [];
            return array_values(array_filter(array_map('rtrim', $lines), static fn($l) => trim($l) !== ''));
        };

        $accessLines = $readLines($logsDir . DIRECTORY_SEPARATOR . 'access.log');
        $authLines = $readLines($logsDir . DIRECTORY_SEPARATOR . 'auth.log');

        $httpErrors = 0;
        $http200 = 0;
        foreach ($accessLines as $l) {
            if (preg_match('/" (401|403|404|405|500) /', $l)) $httpErrors++;
            if (str_contains($l, '" 200 ')) $http200++;
        }

        $sshFailed = 0;
        $sshAccepted = 0;
        foreach ($authLines as $l) {
            if (str_contains($l, 'Failed password')) $sshFailed++;
            if (str_contains($l, 'Accepted ')) $sshAccepted++;
        }

        render_view('labs/blue_soc_olay_1_target', [
            'access_lines' => $accessLines,
            'auth_lines' => $authLines,
            'stats' => [
                'access_total' => count($accessLines),
                'http_errors' => $httpErrors,
                'http_200' => $http200,
                'auth_total' => count($authLines),
                'ssh_failed' => $sshFailed,
                'ssh_accepted' => $sshAccepted,
            ],
        ], null);
    }

    public static function blueSocOlay1Download(PDO $pdo, array $config, string $filename): void
    {
        if (!in_array($filename, ['access.log', 'auth.log'], true)) {
            json_response(['success' => false, 'message' => 'Dosya bulunamadı.'], 404);
        }
        self::checkTargetAccess($pdo, 'blue-soc-olay-1', 'blue_team', '/lab/blue-soc-olay-1/download/' . $filename);
        $filePath = $config['base_dir'] . DIRECTORY_SEPARATOR . 'lab_assets' . DIRECTORY_SEPARATOR . 'blue_soc_olay_1' . DIRECTORY_SEPARATOR . $filename;
        self::sendDownloadFile($filePath, $filename, 'text/plain; charset=UTF-8');
    }

    public static function blueWireshark1Target(PDO $pdo, array $config): void
    {
        self::checkTargetAccess($pdo, 'blue-wireshark-1', 'blue_team', '/lab/blue-wireshark-1/target');
        $packetsFile = $config['base_dir'] . DIRECTORY_SEPARATOR . 'lab_assets' . DIRECTORY_SEPARATOR . 'blue_wireshark' . DIRECTORY_SEPARATOR . 'network_packets.json';
        $packets = [];
        if (is_file($packetsFile)) {
            $raw = file_get_contents($packetsFile);
            if ($raw !== false) {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $packets = $decoded;
                }
            }
        }
        render_view('labs/blue_wireshark_1_target', [
            'packets' => $packets,
        ], null);
    }

    public static function blueWireshark1Download(PDO $pdo, array $config, string $filename): void
    {
        if (!in_array($filename, ['office_network_dump.pcap', 'paket_ozeti.txt', 'network_packets.json'], true)) {
            json_response(['success' => false, 'message' => 'Dosya bulunamadı.'], 404);
        }
        self::checkTargetAccess($pdo, 'blue-wireshark-1', 'blue_team', '/lab/blue-wireshark-1/download/' . $filename);
        $filePath = $config['base_dir'] . DIRECTORY_SEPARATOR . 'lab_assets' . DIRECTORY_SEPARATOR . 'blue_wireshark' . DIRECTORY_SEPARATOR . $filename;
        $mime = match ($filename) {
            'office_network_dump.pcap' => 'application/vnd.tcpdump.pcap',
            'network_packets.json' => 'application/json; charset=UTF-8',
            default => 'text/plain; charset=UTF-8',
        };
        self::sendDownloadFile($filePath, $filename, $mime);
    }

    private static function sendDownloadFile(string $path, string $downloadName, string $mime): never
    {
        if (!is_file($path)) {
            http_response_code(404);
            echo 'Dosya bulunamadı.';
            exit;
        }
        header('Content-Type: ' . $mime);
        header('Content-Disposition: attachment; filename="' . $downloadName . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

    public static function submitFlag(PDO $pdo, array $config): void
    {
        RateLimiter::enforce($config['base_dir'], 'submit_flag', 20, 60, '/api/submit-flag');
        $user = AuthGuard::requireLabAccess($pdo, '/api/submit-flag');
        $data = request_json();
        $labId = (int)($data['lab_id'] ?? 0);
        $submittedFlag = trim((string)($data['flag'] ?? ''));

        if ($labId <= 0 || $submittedFlag === '') {
            json_response(['success' => false, 'message' => 'Eksik parametre gönderildi.'], 400);
        }

        $stmt = $pdo->prepare('SELECT * FROM labs WHERE id = ? LIMIT 1');
        $stmt->execute([$labId]);
        $lab = $stmt->fetch();
        if (!$lab) {
            json_response(['success' => false, 'message' => 'Laboratuvar bulunamadı.'], 404);
        }
        if (empty($lab['is_published']) && !UserModel::isSuperadmin($user)) {
            json_response(['success' => false, 'message' => 'Bu laboratuvar henüz aktif değildir.'], 403);
        }
        if (($lab['lab_type'] ?? '') === 'multi_task') {
            json_response(['success' => false, 'message' => 'Bu laboratuvar çoklu görev (Task) yapısına sahiptir; lütfen görev kartlarından bayrak gönderiniz.'], 400);
        }

        $pStmt = $pdo->prepare('SELECT * FROM user_lab_progress WHERE user_id = ? AND lab_id = ? LIMIT 1');
        $pStmt->execute([(int)$user['id'], $labId]);
        $progress = $pStmt->fetch();
        if (!$progress) {
            $pdo->prepare("INSERT INTO user_lab_progress (user_id, lab_id, attempts, solved_tasks, started_at) VALUES (?, ?, 1, '[]', ?)")
                ->execute([(int)$user['id'], $labId, utc_now_str()]);
            $pStmt->execute([(int)$user['id'], $labId]);
            $progress = $pStmt->fetch();
        } else {
            $pdo->prepare('UPDATE user_lab_progress SET attempts = attempts + 1 WHERE id = ?')->execute([$progress['id']]);
        }

        if (!empty($progress['is_completed'])) {
            json_response([
                'success' => true,
                'already_completed' => true,
                'message' => 'Bu laboratuvarı daha önce zaten tamamladınız! Puanınız profilinizde kayıtlıdır.',
            ]);
        }

        if (hash_equals((string)$lab['flag'], $submittedFlag)) {
            $priorStmt = $pdo->prepare('SELECT COUNT(*) FROM user_lab_progress WHERE lab_id = ? AND is_completed = 1');
            $priorStmt->execute([$labId]);
            $isFirst = ((int)$priorStmt->fetchColumn()) === 0;
            $firstBloodBonus = $isFirst ? 50 : 0;

            $timeLimit = (int)($lab['time_limit_sec'] ?: 600);
            $now = utc_now();
            $startedAt = parse_utc_datetime($progress['started_at'] ?? null) ?? $now;

            if (array_key_exists('remaining_seconds', $data) && $data['remaining_seconds'] !== null && is_numeric($data['remaining_seconds'])) {
                $remainingSec = max(0, min($timeLimit, (int)$data['remaining_seconds']));
                $elapsedSec = max(1, $timeLimit - $remainingSec);
            } else {
                $elapsedSec = max(1, $now->getTimestamp() - $startedAt->getTimestamp());
                $remainingSec = max(0, $timeLimit - $elapsedSec);
            }

            $labPoints = (int)$lab['points'];
            $maxSpeedBonus = (int)($labPoints * 0.50);
            $speedBonus = $timeLimit > 0 ? (int)round($maxSpeedBonus * ($remainingSec / $timeLimit)) : 0;
            $totalEarned = $labPoints + $firstBloodBonus + $speedBonus;

            $pdo->prepare('UPDATE user_lab_progress SET is_completed = 1, is_first_blood = ?, speed_bonus = ?, solve_time_sec = ?, earned_points = ?, completed_at = ? WHERE id = ?')
                ->execute([$isFirst ? 1 : 0, $speedBonus, $elapsedSec, $totalEarned, $now->format('Y-m-d H:i:s'), $progress['id']]);
            $newScore = (int)$user['score'] + $totalEarned;
            $pdo->prepare('UPDATE users SET score = ? WHERE id = ?')->execute([$newScore, $user['id']]);

            $timeStr = sprintf('%02d:%02d', intdiv($elapsedSec, 60), $elapsedSec % 60);
            $bonusDetails = ["+{$labPoints} Taban Puan"];
            if ($speedBonus > 0) $bonusDetails[] = "⚡ +{$speedBonus} Hız Bonusu ({$timeStr} sürede)";
            if ($isFirst) $bonusDetails[] = '🩸 +50 İlk Kan Bonusu';
            $msg = 'TEBRİKLER! Bayrak başarıyla doğrulandı! (' . implode(' + ', $bonusDetails) . " = Toplam +{$totalEarned} Puan)";

            json_response([
                'success' => true,
                'already_completed' => false,
                'is_first_blood' => $isFirst,
                'speed_bonus' => $speedBonus,
                'elapsed_sec' => $elapsedSec,
                'time_str' => $timeStr,
                'earned_points' => $totalEarned,
                'new_score' => $newScore,
                'message' => $msg,
            ]);
        }

        json_response([
            'success' => false,
            'message' => 'Hatalı bayrak (Flag)! Tekrar analiz edin veya ipucunu inceleyin.',
        ]);
    }

    public static function submitLabTask(PDO $pdo, array $config, string $slug): void
    {
        RateLimiter::enforce($config['base_dir'], 'lab_task_submit', 40, 60, '/api/lab-task-submit/' . $slug);
        $user = AuthGuard::requireLabAccess($pdo, '/api/lab-task-submit/' . $slug);
        $lab = self::findLabOr404($pdo, $slug);

        if (empty($lab['is_published']) && !UserModel::isSuperadmin($user)) {
            json_response(['success' => false, 'message' => 'Bu laboratuvar henüz aktif değildir.'], 403);
        }

        $cfg = LabConfigs::get($slug);
        if (!$cfg) {
            json_response(['success' => false, 'message' => 'Çoklu görev yapılandırması bulunamadı.'], 404);
        }

        $data = request_json();
        $taskId = trim((string)($data['task_id'] ?? ''));
        $submittedFlag = trim((string)($data['flag'] ?? ''));
        if ($taskId === '' || $submittedFlag === '') {
            json_response(['success' => false, 'message' => 'Lütfen geçerli bir bayrak giriniz.'], 400);
        }

        $task = null;
        foreach ($cfg['tasks'] as $t) {
            if ($t['id'] === $taskId) {
                $task = $t;
                break;
            }
        }
        if ($task === null) {
            json_response(['success' => false, 'message' => 'Geçersiz görev kimliği.'], 404);
        }

        $pStmt = $pdo->prepare('SELECT * FROM user_lab_progress WHERE user_id = ? AND lab_id = ? LIMIT 1');
        $pStmt->execute([(int)$user['id'], (int)$lab['id']]);
        $progress = $pStmt->fetch();
        if (!$progress) {
            $pdo->prepare("INSERT INTO user_lab_progress (user_id, lab_id, attempts, solved_tasks, earned_points, started_at) VALUES (?, ?, 1, '[]', 0, ?)")
                ->execute([(int)$user['id'], (int)$lab['id'], utc_now_str()]);
            $pStmt->execute([(int)$user['id'], (int)$lab['id']]);
            $progress = $pStmt->fetch();
        } else {
            $pdo->prepare('UPDATE user_lab_progress SET attempts = attempts + 1 WHERE id = ?')->execute([$progress['id']]);
        }

        $solvedTasks = LabModel::getSolvedTasks($progress);
        $candidates = $task['accepted_flags'] ?? [$task['flag']];
        $caseSensitive = $cfg['case_sensitive'] ?? true;
        $isMatch = false;
        foreach ($candidates as $cand) {
            $a = $caseSensitive ? $submittedFlag : mb_strtolower($submittedFlag, 'UTF-8');
            $b = $caseSensitive ? (string)$cand : mb_strtolower((string)$cand, 'UTF-8');
            if (hash_equals($b, $a)) {
                $isMatch = true;
                break;
            }
        }

        if (!$isMatch) {
            json_response(['success' => false, 'message' => 'Yanlış cevap! Tekrar deneyin.']);
        }

        if (in_array($taskId, $solvedTasks, true)) {
            json_response([
                'success' => true,
                'already_solved_task' => true,
                'task_id' => $taskId,
                'task_points' => (int)$task['points'],
                'solved_tasks' => $solvedTasks,
                'total_tasks' => count($cfg['tasks']),
                'earned_points' => (int)($progress['earned_points'] ?? 0),
                'lab_completed' => !empty($progress['is_completed']),
                'newly_completed_lab' => false,
                'is_first_blood' => !empty($progress['is_first_blood']),
                'bonus_points' => 0,
                'new_score' => (int)$user['score'],
                'message' => 'Doğru cevap! Bu görevi daha önce tamamladığınız için mevcut puanınız korunuyor.',
            ]);
        }

        $solvedTasks[] = $taskId;
        $solvedJson = LabModel::encodeSolvedTasks($solvedTasks);
        $taskPts = (int)$task['points'];
        $earnedPoints = ((int)($progress['earned_points'] ?? 0)) + $taskPts;
        $newUserScore = ((int)$user['score']) + $taskPts;

        $bonusPoints = 0;
        $speedBonus = 0;
        $newlyCompleted = false;
        $isFirstBlood = !empty($progress['is_first_blood']);

        if (count($solvedTasks) === count($cfg['tasks']) && empty($progress['is_completed'])) {
            $priorStmt = $pdo->prepare('SELECT COUNT(*) FROM user_lab_progress WHERE lab_id = ? AND is_completed = 1 AND user_id != ?');
            $priorStmt->execute([(int)$lab['id'], (int)$user['id']]);
            $isFirst = ((int)$priorStmt->fetchColumn()) === 0;
            $firstBloodBonus = $isFirst ? 50 : 0;

            $timeLimit = (int)($lab['time_limit_sec'] ?: 900);
            $now = utc_now();
            $startedAt = parse_utc_datetime($progress['started_at'] ?? null) ?? $now;

            if (array_key_exists('remaining_seconds', $data) && $data['remaining_seconds'] !== null && is_numeric($data['remaining_seconds'])) {
                $remainingSec = max(0, min($timeLimit, (int)$data['remaining_seconds']));
                $elapsedSec = max(1, $timeLimit - $remainingSec);
            } else {
                $elapsedSec = max(1, $now->getTimestamp() - $startedAt->getTimestamp());
                $remainingSec = max(0, $timeLimit - $elapsedSec);
            }

            $maxSpeedBonus = (int)(((int)$lab['points']) * 0.50);
            $speedBonus = $timeLimit > 0 ? (int)round($maxSpeedBonus * ($remainingSec / $timeLimit)) : 0;

            $bonusPoints = $firstBloodBonus + $speedBonus;
            $earnedPoints += $bonusPoints;
            $newUserScore += $bonusPoints;
            $newlyCompleted = true;
            $isFirstBlood = $isFirst;

            $pdo->prepare('UPDATE user_lab_progress SET solved_tasks = ?, earned_points = ?, is_completed = 1, is_first_blood = ?, speed_bonus = ?, solve_time_sec = ?, completed_at = ? WHERE id = ?')
                ->execute([$solvedJson, $earnedPoints, $isFirst ? 1 : 0, $speedBonus, $elapsedSec, $now->format('Y-m-d H:i:s'), $progress['id']]);
        } else {
            $pdo->prepare('UPDATE user_lab_progress SET solved_tasks = ?, earned_points = ? WHERE id = ?')
                ->execute([$solvedJson, $earnedPoints, $progress['id']]);
        }

        $pdo->prepare('UPDATE users SET score = ? WHERE id = ?')->execute([$newUserScore, $user['id']]);

        $fbStmt = $pdo->prepare('SELECT u.username FROM user_lab_progress p JOIN users u ON u.id = p.user_id WHERE p.lab_id = ? AND p.is_first_blood = 1 AND p.is_completed = 1 LIMIT 1');
        $fbStmt->execute([(int)$lab['id']]);
        $firstBloodUsername = $fbStmt->fetchColumn() ?: null;

        if ($newlyCompleted) {
            $bonusTexts = ["+{$taskPts} Görev Puanı"];
            if ($speedBonus > 0) $bonusTexts[] = "⚡ +{$speedBonus} Hız Bonusu";
            if ($isFirstBlood) $bonusTexts[] = '🩸 +50 İlk Kan Bonusu';
            $msg = '🎉 Tebrikler! Tüm görevler tamamlandı! (' . implode(' + ', $bonusTexts) . ')';
        } else {
            $msg = "Tebrikler! Doğru cevap (+{$taskPts} Puan).";
        }

        json_response([
            'success' => true,
            'already_solved_task' => false,
            'task_id' => $taskId,
            'task_points' => $taskPts,
            'solved_tasks' => $solvedTasks,
            'total_tasks' => count($cfg['tasks']),
            'earned_points' => $earnedPoints,
            'lab_completed' => $newlyCompleted || !empty($progress['is_completed']),
            'newly_completed_lab' => $newlyCompleted,
            'is_first_blood' => $isFirstBlood,
            'bonus_points' => $bonusPoints,
            'new_score' => $newUserScore,
            'first_blood_username' => $firstBloodUsername,
            'message' => $msg,
        ]);
    }

    public static function unlockHint(PDO $pdo): void
    {
        $user = AuthGuard::requireLabAccess($pdo, '/api/unlock-hint');
        $data = request_json();
        $labId = (int)($data['lab_id'] ?? 0);
        $hintNum = (int)($data['hint_num'] ?? 1);

        $stmt = $pdo->prepare('SELECT * FROM labs WHERE id = ? LIMIT 1');
        $stmt->execute([$labId]);
        $lab = $stmt->fetch();
        if (!$lab) {
            json_response(['success' => false, 'message' => 'Laboratuvar bulunamadı.'], 404);
        }

        $pStmt = $pdo->prepare('SELECT * FROM user_lab_progress WHERE user_id = ? AND lab_id = ? LIMIT 1');
        $pStmt->execute([(int)$user['id'], $labId]);
        $progress = $pStmt->fetch();
        if (!$progress) {
            $pdo->prepare("INSERT INTO user_lab_progress (user_id, lab_id, solved_tasks, started_at) VALUES (?, ?, '[]', ?)")
                ->execute([(int)$user['id'], $labId, utc_now_str()]);
            $pStmt->execute([(int)$user['id'], $labId]);
            $progress = $pStmt->fetch();
        }

        if ($hintNum === 1) {
            $pdo->prepare('UPDATE user_lab_progress SET hint1_unlocked = 1 WHERE id = ?')->execute([$progress['id']]);
            json_response([
                'success' => true,
                'hint_num' => 1,
                'hint_text' => LabModel::getHint1($lab),
                'cost' => 0,
            ]);
        }

        if ($hintNum === 2) {
            $cost = 10;
            $newScore = (int)$user['score'];
            if (empty($progress['hint2_unlocked'])) {
                if ($newScore < $cost) {
                    json_response([
                        'success' => false,
                        'message' => "İleri ipucunu açmak için en az {$cost} puana sahip olmalısınız. Mevcut puanınız: {$newScore}",
                    ], 400);
                }
                $newScore = max(0, $newScore - $cost);
                $pdo->prepare('UPDATE users SET score = ? WHERE id = ?')->execute([$newScore, $user['id']]);
                $pdo->prepare('UPDATE user_lab_progress SET hint2_unlocked = 1 WHERE id = ?')->execute([$progress['id']]);
            }
            json_response([
                'success' => true,
                'hint_num' => 2,
                'hint_text' => LabModel::getHint2($lab),
                'cost' => $cost,
                'new_score' => $newScore,
            ]);
        }

        json_response(['success' => false, 'message' => 'Geçersiz ipucu numarası.'], 400);
    }

    public static function submitWriteup(PDO $pdo): void
    {
        $user = AuthGuard::requireLabAccess($pdo, '/api/submit-writeup');
        $data = request_json();
        $labId = (int)($data['lab_id'] ?? 0);
        $title = trim((string)($data['title'] ?? ''));
        $content = trim((string)($data['content'] ?? ''));

        if ($labId <= 0 || $title === '' || $content === '') {
            json_response(['success' => false, 'message' => 'Lütfen başlık ve çözüm içeriğini eksiksiz doldurun.'], 400);
        }

        $stmt = $pdo->prepare('SELECT id FROM labs WHERE id = ? LIMIT 1');
        $stmt->execute([$labId]);
        if (!$stmt->fetch()) {
            json_response(['success' => false, 'message' => 'Laboratuvar bulunamadı.'], 404);
        }

        $pStmt = $pdo->prepare('SELECT id FROM user_lab_progress WHERE user_id = ? AND lab_id = ? AND is_completed = 1 LIMIT 1');
        $pStmt->execute([(int)$user['id'], $labId]);
        $hasCompleted = (bool)$pStmt->fetchColumn();

        if (!$hasCompleted && !UserModel::isSuperadmin($user)) {
            json_response(['success' => false, 'message' => 'Yalnızca bu laboratuvarı tamamlamış ajanlar writeup paylaşabilir.'], 403);
        }

        $pdo->prepare('INSERT INTO lab_writeups (user_id, lab_id, title, content, created_at, upvotes) VALUES (?, ?, ?, ?, ?, 0)')
            ->execute([(int)$user['id'], $labId, $title, $content, utc_now_str()]);

        json_response([
            'success' => true,
            'message' => 'Çözüm raporunuz (Writeup) başarıyla toplulukla paylaşıldı!',
        ]);
    }

    public static function getLabWriteups(PDO $pdo, int $labId): void
    {
        $user = AuthGuard::requireLabAccess($pdo, '/api/lab-writeups/' . $labId);
        $stmt = $pdo->prepare('SELECT id FROM labs WHERE id = ? LIMIT 1');
        $stmt->execute([$labId]);
        if (!$stmt->fetch()) {
            json_response(['success' => false, 'message' => 'Laboratuvar bulunamadı.'], 404);
        }

        $pStmt = $pdo->prepare('SELECT id FROM user_lab_progress WHERE user_id = ? AND lab_id = ? AND is_completed = 1 LIMIT 1');
        $pStmt->execute([(int)$user['id'], $labId]);
        $hasCompleted = (bool)$pStmt->fetchColumn();

        if (!$hasCompleted && !UserModel::isSuperadmin($user)) {
            json_response([
                'success' => false,
                'solved' => false,
                'message' => 'Spoiler Koruması: Çözüm raporlarını (Writeups) okuyabilmek için önce bu laboratuvarı kendiniz tamamlamalısınız.',
            ], 403);
        }

        $wStmt = $pdo->prepare('
            SELECT w.*, u.username AS author_username
            FROM lab_writeups w
            JOIN users u ON u.id = w.user_id
            WHERE w.lab_id = ?
            ORDER BY w.created_at DESC
        ');
        $wStmt->execute([$labId]);
        $results = [];
        foreach ($wStmt->fetchAll() as $w) {
            $results[] = [
                'id' => (int)$w['id'],
                'title' => (string)$w['title'],
                'content' => (string)$w['content'],
                'author' => (string)$w['author_username'],
                'created_at' => format_dt((string)$w['created_at'], 'd.m.Y H:i'),
                'upvotes' => (int)$w['upvotes'],
            ];
        }

        json_response([
            'success' => true,
            'solved' => true,
            'writeups' => $results,
        ]);
    }

    public static function labAction(PDO $pdo, string $slug): void
    {
        $user = AuthGuard::requireLabAccess($pdo, '/api/lab-action/' . $slug);
        $lab = self::findLabOr404($pdo, $slug);
        if (empty($lab['is_published']) && !UserModel::isSuperadmin($user)) {
            json_response(['success' => false, 'message' => 'Bu laboratuvar henüz aktif değildir.'], 403);
        }

        $data = request_json();
        $payload = trim((string)($data['payload'] ?? ''));

        if ($slug === 'red-sqli-basic') {
            $patterns = ["' or '1'='1", "' or 1=1", "admin' --", "' union select", "' or true --"];
            $lowered = mb_strtolower($payload, 'UTF-8');
            $vuln = false;
            foreach ($patterns as $p) {
                if (str_contains($lowered, $p)) {
                    $vuln = true;
                    break;
                }
            }
            if ($vuln) {
                json_response([
                    'success' => true,
                    'vulnerable' => true,
                    'output' => [
                        ['id' => 1, 'name' => 'Laptop Dell XPS', 'category' => 'Donanım', 'price' => '35.000 TL'],
                        ['id' => 2, 'name' => 'Mekanik Klavye RGB', 'category' => 'Aksesuar', 'price' => '2.500 TL'],
                        ['id' => 99, 'name' => '*** SISTEM GIZLI YEDEK KAYDI ***', 'category' => 'DATABASE_SECRET', 'price' => 'FLAG{sql1_inj3ct10n_succ3ss_4z1z}'],
                    ],
                    'log' => "[SQL DEBUG] Executed query: SELECT * FROM products WHERE name LIKE '%{$payload}%' -> Return count: 3 (AUTH_BYPASS_DETECTED)",
                ]);
            }
            json_response([
                'success' => true,
                'vulnerable' => false,
                'output' => [
                    ['id' => 1, 'name' => "Sonuç: \"{$payload}\" ile eşleşen ürün bulunamadı.", 'category' => '-', 'price' => '-'],
                ],
                'log' => "[SQL DEBUG] Executed query: SELECT * FROM products WHERE name LIKE '%{$payload}%' -> Return count: 0",
            ]);
        }

        if ($slug === 'red-xss-reflected') {
            $lowered = mb_strtolower($payload, 'UTF-8');
            if (str_contains($lowered, '<script>') || str_contains($lowered, 'onerror=') || str_contains($lowered, 'onload=')) {
                json_response([
                    'success' => true,
                    'triggered' => true,
                    'alert_message' => 'XSS Başarılı! Simüle Edilen Yönetici Oturum Çerezi: admin_session_token=FLAG{xss_cr0ss_s1t3_scr1pt1ng_2026}; path=/; HttpOnly=False',
                    'raw_render' => $payload,
                ]);
            }
            json_response([
                'success' => true,
                'triggered' => false,
                'raw_render' => $payload,
                'message' => 'Girdi filtrelenmeden yazıldı ancak çalıştırılabilir bir XSS payload (script veya event handler) tespit edilmedi.',
            ]);
        }

        if ($slug === 'red-phishing-analysis') {
            json_response([
                'success' => true,
                'headers' => [
                    'From' => '"Microsoft Security Team" <security-alert@micr0s0ft-security-auth.net>',
                    'To' => 'victim.user@sirket.com',
                    'Subject' => 'ACIL: Hesabiniz 24 Saat Icinde Askıya Alınacak',
                    'SPF' => 'FAIL (micr0s0ft-security-auth.net: domain does not match official SPF)',
                    'DKIM' => 'NONE',
                    'Return-Path' => '<attacker_dropzone@evil-c2-server.ru>',
                    'Form_Action_URL' => 'https://login.micr0s0ft-security-auth.net/harvest.php?c2_secret=FLAG{ph1sh1ng_h34d3r_4n4lys1s_2026}',
                ],
            ]);
        }

        if ($slug === 'blue-log-analysis') {
            $filterTerm = mb_strtolower($payload, 'UTF-8');
            $allLogs = [
                '192.168.1.45 - - [15/Nov/2026:02:40:11] "GET /index.html HTTP/1.1" 200 4521',
                '192.168.1.45 - - [15/Nov/2026:02:40:15] "GET /assets/style.css HTTP/1.1" 200 1204',
                '45.33.32.156 - - [15/Nov/2026:03:00:01] "GET /robots.txt HTTP/1.1" 404 162',
                '45.33.32.156 - - [15/Nov/2026:03:00:02] "GET /admin HTTP/1.1" 404 162',
                '45.33.32.156 - - [15/Nov/2026:03:00:03] "GET /wp-login.php HTTP/1.1" 404 162',
                '45.33.32.156 - - [15/Nov/2026:03:00:04] "GET /phpmyadmin HTTP/1.1" 404 162',
                '45.33.32.156 - - [15/Nov/2026:03:00:05] "GET /backup.sql HTTP/1.1" 404 162',
                '45.33.32.156 - - [15/Nov/2026:03:00:06] "GET /admin-secret-backup.zip HTTP/1.1" 200 894512 [X-Flag: FLAG{blu3_l0g_4n4lys1s_d3t3ct3d}]',
                '10.0.0.12 - - [15/Nov/2026:03:05:10] "GET /api/health HTTP/1.1" 200 35',
            ];
            $filtered = $filterTerm !== ''
                ? array_values(array_filter($allLogs, static fn($l) => str_contains(mb_strtolower($l, 'UTF-8'), $filterTerm)))
                : $allLogs;
            json_response(['success' => true, 'logs' => $filtered]);
        }

        if ($slug === 'blue-digital-forensics') {
            json_response([
                'success' => true,
                'hex_view' => [
                    '00000000  FF D8 FF E0 00 10 4A 46  49 46 00 01 01 01 00 48  |......JFIF.....H|',
                    '00000010  00 48 00 00 FF DB 00 43  00 08 06 06 07 06 05 08  |.H.....C........|',
                    '00000020  07 07 07 09 09 08 0A 0C  14 0D 0C 0B 0B 0C 19 12  |................|',
                    '000000F0  C0 25 32 4E 76 89 FF D9  46 4C 41 47 7B 64 31 67  |.%2Nv..FLAG{d1g|',
                    '00000100  31 74 34 6C 5F 66 30 72  36 6E 73 31 63 73 5F 63  |1t4l_f0r6ns1cs_c|',
                    '00000110  34 72 76 33 64 5F 66 31  6C 33 7D 0A 00 00 00 00  |4rv3d_f1l3}.....|',
                ],
                'note' => 'JPEG dosyasının standart sonlandırıcı baytları FF D9 değeridir. Bu değerin ardındaki verileri inceleyin!',
            ]);
        }

        if ($slug === 'blue-firewall-defense') {
            $rule = mb_strtolower($payload, 'UTF-8');
            if (str_contains($rule, 'drop') && (str_contains($rule, '45.33.32.156') || str_contains($rule, 'input'))) {
                json_response([
                    'success' => true,
                    'blocked' => true,
                    'message' => 'GÜVENLİK DUVARI KURALLARI UYGULANDI! Saldırgan paketleri başarıyla engellendi. FLAG: FLAG{f1r3w4ll_d3f3nd_blu3_t34m}',
                ]);
            }
            json_response([
                'success' => true,
                'blocked' => false,
                'message' => 'Kural uygulanamadı veya yetersiz filtreleme. Örnek doğru kural: iptables -A INPUT -s 45.33.32.156 -j DROP',
            ]);
        }

        json_response(['success' => false, 'message' => 'Bilinmeyen simülasyon türü.']);
    }
}
