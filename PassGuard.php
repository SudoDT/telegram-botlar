<?php

declare(strict_types=1);

date_default_timezone_set('Asia/Tashkent');

if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool
    {
        return $needle === '' || strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}
if (!function_exists('str_ends_with')) {
    function str_ends_with(string $haystack, string $needle): bool
    {
        return $needle === '' || substr($haystack, -strlen($needle)) === $needle;
    }
}
if (!function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool
    {
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}

if (!defined('BOT_TOKEN')) {
    define('BOT_TOKEN', 'API_TOKEN');
}
if (!defined('ADMIN_IDS')) {
    define('ADMIN_IDS', [12345678, 7497765846]);
}
if (!defined('DB_PATH')) {
    define('DB_PATH', __DIR__ . '/bot_database.db');
}
if (!defined('TELEGRAM_API_URL')) {
    define('TELEGRAM_API_URL', 'https://api.telegram.org/bot' . BOT_TOKEN . '/');
}
if (!defined('REST_API_URL')) {
    define('REST_API_URL', buildBaseUrl() . '/bot.php');
}

function buildBaseUrl(): string
{
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? 80) == 443)
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '') === 'on');
    $protocol = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';
    $rawScriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
    $scriptDir = rtrim(str_replace('\\', '/', $rawScriptDir), '/');

    if (basename($scriptDir) === 'api') {
        $scriptDir = dirname($scriptDir);
        $scriptDir = rtrim(str_replace('\\', '/', $scriptDir), '/');
    }

    $path = ($scriptDir === '' || $scriptDir === '/' || $scriptDir === '.') ? '' : $scriptDir;
    return $protocol . '://' . $host . $path;
}

function safeHtml(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

class TelegramBot
{
    private string $token;
    private string $apiUrl;

    public function __construct(string $token)
    {
        $this->token  = $token;
        $this->apiUrl = "https://api.telegram.org/bot{$this->token}/";
    }

    public function request(string $method, array $params = []): ?array
    {
        $url  = $this->apiUrl . $method;
        $json = json_encode($params, JSON_UNESCAPED_UNICODE);

        if (function_exists('curl_init')) {
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $url,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $json,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json; charset=utf-8'],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_TIMEOUT        => 60,
                CURLOPT_CONNECTTIMEOUT => 15,
            ]);

            $result = curl_exec($ch);
            $error  = curl_error($ch);
            curl_close($ch);

            if ($error) {
                error_log("Telegram API cURL Error ({$method}): {$error}");
                return null;
            }

            return is_string($result) ? json_decode($result, true) : null;
        }

        $options = [
            'http' => [
                'header'  => "Content-Type: application/json\r\n",
                'method'  => 'POST',
                'content' => $json,
                'timeout' => 60,
                'ignore_errors' => true,
            ],
            'ssl' => [
                'verify_peer'      => false,
                'verify_peer_name' => false,
            ]
        ];
        $context = stream_context_create($options);
        $result = @file_get_contents($url, false, $context);
        return is_string($result) ? json_decode($result, true) : null;
    }

    public function sendMessage(int $chatId, string $text, ?array $replyMarkup = null, string $parseMode = 'HTML'): ?array
    {
        if (mb_strlen($text, 'UTF-8') > 4000) {
            $text = mb_substr($text, 0, 3990, 'UTF-8') . "\n...";
        }

        $params = [
            'chat_id'    => $chatId,
            'text'       => $text,
            'parse_mode' => $parseMode,
        ];

        if ($replyMarkup !== null) {
            $params['reply_markup'] = $replyMarkup;
        }

        $res = $this->request('sendMessage', $params);
        if ((empty($res['ok']) || !$res['ok']) && isset($params['reply_markup'])) {
            unset($params['reply_markup']);
            $res = $this->request('sendMessage', $params);
        }
        return $res;
    }

    public function editMessageText(int $chatId, int $messageId, string $text, ?array $replyMarkup = null, string $parseMode = 'HTML'): ?array
    {
        if (mb_strlen($text, 'UTF-8') > 4000) {
            $text = mb_substr($text, 0, 3990, 'UTF-8') . "\n...";
        }

        $params = [
            'chat_id'    => $chatId,
            'message_id' => $messageId,
            'text'       => $text,
            'parse_mode' => $parseMode,
        ];

        if ($replyMarkup !== null) {
            $params['reply_markup'] = $replyMarkup;
        }

        $res = $this->request('editMessageText', $params);
        if ((empty($res['ok']) || !$res['ok']) && isset($params['reply_markup'])) {
            unset($params['reply_markup']);
            $res = $this->request('editMessageText', $params);
        }
        return $res;
    }

    public function deleteMessage(int $chatId, int $messageId): ?array
    {
        return $this->request('deleteMessage', [
            'chat_id'    => $chatId,
            'message_id' => $messageId,
        ]);
    }

    public function answerCallbackQuery(string $callbackQueryId, string $text = '', bool $showAlert = false): ?array
    {
        return $this->request('answerCallbackQuery', [
            'callback_query_id' => $callbackQueryId,
            'text'              => $text,
            'show_alert'        => $showAlert,
        ]);
    }

    public function deleteWebhook(bool $dropPendingUpdates = true): ?array
    {
        return $this->request('deleteWebhook', [
            'drop_pending_updates' => $dropPendingUpdates,
        ]);
    }

    public function setWebhook(string $url): ?array
    {
        return $this->request('setWebhook', [
            'url' => $url,
        ]);
    }

    public function getMe(): ?array
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        $res = $this->request('getMe');
        if (!empty($res['ok']) && !empty($res['result'])) {
            $cached = $res['result'];
            return $cached;
        }
        return null;
    }

    public function getMainKeyboard(bool $isAdmin = false): array
    {
        $keyboard = [
            [['text' => '🔍 Parol Tekshirish'], ['text' => '🎲 Parol Yaratish']],
            [['text' => '🔐 Hesh Generator'], ['text' => '🌐 REST API Hujjatlari']],
            [['text' => '📊 Statistikam'], ['text' => 'ℹ️ Yordam']],
        ];

        if ($isAdmin) {
            $keyboard[] = [['text' => '👑 Admin Panel']];
        }

        return [
            'keyboard'          => $keyboard,
            'resize_keyboard'   => true,
            'one_time_keyboard' => false,
        ];
    }

    public function getAdminKeyboard(): array
    {
        return $this->getMainKeyboard(true);
    }

    public function getAdminSubKeyboard(): array
    {
        return [
            'keyboard' => [
                [['text' => '📊 Tizim Statistikasi'], ['text' => '📋 Harakatlar Jurnali']],
                [['text' => '🏠 Asosiy Menyuga Qaytish']],
            ],
            'resize_keyboard'   => true,
            'one_time_keyboard' => false,
        ];
    }

    public function getCancelKeyboard(): array
    {
        return [
            'keyboard' => [
                [['text' => '❌ Bekor qilish']],
            ],
            'resize_keyboard'   => true,
            'one_time_keyboard' => true,
        ];
    }

    public function getGeneratorInlineKeyboard(): array
    {
        return [
            'inline_keyboard' => [
                [
                    ['text' => '⚡ 12 belgi', 'callback_data' => 'gen_12'],
                    ['text' => '🔒 16 belgi', 'callback_data' => 'gen_16'],
                    ['text' => '🛡️ 20 belgi', 'callback_data' => 'gen_20'],
                ],
                [
                    ['text' => '🎲 Passphrase Yaratish', 'callback_data' => 'gen_passphrase'],
                    ['text' => '🔢 6-Xonali PIN', 'callback_data' => 'gen_pin'],
                ],
            ],
        ];
    }
}

class Database
{
    private PDO $pdo;
    private string $dbPath;

    public function __construct(string $dbPath)
    {
        $this->dbPath = $dbPath;
        $dir = dirname($this->dbPath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }

        $this->pdo = new PDO("sqlite:" . $this->dbPath);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        try {
            $this->pdo->exec("PRAGMA journal_mode = WAL;");
            $this->pdo->exec("PRAGMA synchronous = NORMAL;");
        } catch (\Throwable $e) {
        }

        $this->init();
    }

    public function init(): void
    {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                user_id INTEGER PRIMARY KEY,
                username TEXT,
                first_name TEXT,
                state TEXT DEFAULT NULL,
                joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE IF NOT EXISTS checks_log (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER,
                username TEXT,
                password TEXT,
                strength_result TEXT,
                crack_time TEXT,
                check_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            );
            CREATE INDEX IF NOT EXISTS idx_checks_log_user_id ON checks_log(user_id);
            CREATE INDEX IF NOT EXISTS idx_checks_log_time ON checks_log(check_time);
        ");
    }

    public function logUserAndCheck(
        int $userId,
        string $username,
        string $firstName,
        string $password,
        string $strengthResult,
        string $crackTime
    ): void {
        $stmtUser = $this->pdo->prepare("
            INSERT INTO users (user_id, username, first_name)
            VALUES (:user_id, :username, :first_name)
            ON CONFLICT(user_id) DO UPDATE SET
                username = EXCLUDED.username,
                first_name = EXCLUDED.first_name
        ");
        $stmtUser->execute([
            ':user_id'    => $userId,
            ':username'   => $username,
            ':first_name' => $firstName,
        ]);

        $maskedPassword = str_repeat('*', mb_strlen($password, 'UTF-8'));

        $stmtLog = $this->pdo->prepare("
            INSERT INTO checks_log (user_id, username, password, strength_result, crack_time)
            VALUES (:user_id, :username, :password, :strength_result, :crack_time)
        ");
        $stmtLog->execute([
            ':user_id'         => $userId,
            ':username'        => $username,
            ':password'        => $maskedPassword,
            ':strength_result' => $strengthResult,
            ':crack_time'      => $crackTime,
        ]);
    }

    public function setUserState(int $userId, ?string $state, string $username = '', string $firstName = ''): void
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO users (user_id, username, first_name, state)
            VALUES (:user_id, :username, :first_name, :state)
            ON CONFLICT(user_id) DO UPDATE SET state = EXCLUDED.state
        ");
        $stmt->execute([
            ':user_id'    => $userId,
            ':username'   => $username,
            ':first_name' => $firstName,
            ':state'      => $state,
        ]);
    }

    public function getUserState(int $userId): ?string
    {
        $stmt = $this->pdo->prepare("SELECT state FROM users WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $userId]);
        $row = $stmt->fetch();
        return $row ? $row['state'] : null;
    }

    public function clearUserState(int $userId): void
    {
        $this->setUserState($userId, null);
    }

    public function getUserStats(int $userId): array
    {
        $stmtStats = $this->pdo->prepare("
            SELECT strength_result, COUNT(*) as count 
            FROM checks_log 
            WHERE user_id = :user_id 
            GROUP BY strength_result
        ");
        $stmtStats->execute([':user_id' => $userId]);

        $stmtRecent = $this->pdo->prepare("
            SELECT strength_result, password, crack_time, check_time 
            FROM checks_log 
            WHERE user_id = :user_id 
            ORDER BY check_time DESC 
            LIMIT 10
        ");
        $stmtRecent->execute([':user_id' => $userId]);

        return [
            'stats'  => $stmtStats->fetchAll(),
            'recent' => $stmtRecent->fetchAll(),
        ];
    }

    public function getAdminFullStats(): array
    {
        $totalUsers     = (int)$this->pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $usersToday     = (int)$this->pdo->query("SELECT COUNT(*) FROM users WHERE DATE(joined_at) = DATE('now')")->fetchColumn();
        $usersThisWeek  = (int)$this->pdo->query("SELECT COUNT(*) FROM users WHERE joined_at >= DATE('now', '-7 days')")->fetchColumn();
        $usersThisMonth = (int)$this->pdo->query("SELECT COUNT(*) FROM users WHERE joined_at >= DATE('now', '-30 days')")->fetchColumn();

        $totalChecks    = (int)$this->pdo->query("SELECT COUNT(*) FROM checks_log")->fetchColumn();
        $checksToday    = (int)$this->pdo->query("SELECT COUNT(*) FROM checks_log WHERE DATE(check_time) = DATE('now')")->fetchColumn();
        $checksThisWeek = (int)$this->pdo->query("SELECT COUNT(*) FROM checks_log WHERE check_time >= DATE('now', '-7 days')")->fetchColumn();

        $strengthStats  = $this->pdo->query("
            SELECT strength_result, COUNT(*) as count 
            FROM checks_log 
            GROUP BY strength_result
        ")->fetchAll();

        $topUsers = $this->pdo->query("
            SELECT username, user_id, COUNT(*) as check_count 
            FROM checks_log 
            GROUP BY user_id 
            ORDER BY check_count DESC 
            LIMIT 5
        ")->fetchAll();

        $recentLogs = $this->pdo->query("
            SELECT username, strength_result, password, crack_time, check_time 
            FROM checks_log 
            ORDER BY check_time DESC 
            LIMIT 10
        ")->fetchAll();

        $dbSizeFormatted = '0 KB';
        if (file_exists($this->dbPath)) {
            $bytes = filesize($this->dbPath);
            $dbSizeFormatted = $bytes >= 1048576
                ? round($bytes / 1048576, 2) . ' MB'
                : round($bytes / 1024, 2) . ' KB';
        }

        $memoryUsage = round(memory_get_usage(true) / (1024 * 1024), 2) . ' MB';

        return [
            'total_users'      => $totalUsers,
            'users_today'      => $usersToday,
            'users_this_week'  => $usersThisWeek,
            'users_this_month' => $usersThisMonth,
            'total_checks'     => $totalChecks,
            'checks_today'     => $checksToday,
            'checks_this_week' => $checksThisWeek,
            'strength_stats'   => $strengthStats,
            'top_users'        => $topUsers,
            'recent_logs'      => $recentLogs,
            'db_size'          => $dbSizeFormatted,
            'php_version'      => PHP_VERSION,
            'memory_usage'     => $memoryUsage,
        ];
    }
}

class WeakPasswords
{
    public function evaluateWeakness(string $password): array
    {
        $length = mb_strlen($password, 'UTF-8');
        $lower  = mb_strtolower($password, 'UTF-8');

        if (preg_match('/^(.)\1+$/u', $password)) {
            return [
                'is_weak'  => true,
                'category' => 'TAKRORIY_BELGI',
                'reason'   => "Parol faqat bitta belgi takrorlanishidan iborat.",
            ];
        }

        if (preg_match('/^(.{2,})\1+$/u', $lower)) {
            return [
                'is_weak'  => true,
                'category' => 'SHABLON_TAKRORI',
                'reason'   => "Parol bir xil belgilardan tashkil topgan guruhlar takroridan iborat (masalan: 123123, abcabc).",
            ];
        }

        if ($this->hasSequentialASCII($lower, 4)) {
            return [
                'is_weak'  => true,
                'category' => 'ALFABET_KETMA_KETLIGI',
                'reason'   => "Parolda ketma-ket joylashgan alfavit yoki raqamlar ketma-ketligi mavjud (masalan: 1234, abcd).",
            ];
        }

        if ($this->hasKeyboardAdjacency($lower, 4)) {
            return [
                'is_weak'  => true,
                'category' => 'KLAVIATURA_KETMA_KETLIGI',
                'reason'   => "Parolda klaviaturada yonma-yon joylashgan tugmalar ketma-ketligi mavjud (masalan: qwerty, asdf, zxcv).",
            ];
        }

        if (preg_match('/^(password|admin|qwerty|welcome|master|system|tester|login|secret|shadow|dragon|pass)[0-9!@#$%^&*_\-+=]{0,8}$/i', $password)
            || preg_match('/^[a-zA-Z]{1,10}(19|20)\d{2}[!@#$%^&*_\-+=]{0,3}$/i', $password)
            || preg_match('/^[a-zA-Z]{1,10}\d{1,4}[!@#$%^&*_\-+=]{0,3}$/i', $password)) {
            return [
                'is_weak'  => true,
                'category' => 'STANDART_SHABLON',
                'reason'   => "Parol ommabop lug'at so'zi va oddiy raqam/belgilar birikmasidan iborat (masalan: Password123!, Admin2026!). Xakerlar bunday parollarni bir zumda buzishadi.",
            ];
        }

        if ($length >= 6) {
            $uniqueCount = count(array_unique(mb_str_split($password, 1, 'UTF-8')));
            if (($uniqueCount / $length) < 0.45) {
                return [
                    'is_weak'  => true,
                    'category' => 'PAST_TURFA_LIK',
                    'reason'   => "Parolda ishlatilgan takroriy belgilar nisbati juda yuqori va turfaligi past.",
                ];
            }
        }

        return [
            'is_weak'  => false,
            'category' => 'DINAMIK_XAVFSIZ',
            'reason'   => "Parolda dinamik strukturaviy zaifliklar va ketma-ketliklar aniqlanmadi.",
        ];
    }

    public function checkLocalLeakKAnonymity(string $password): array
    {
        $sha1   = strtoupper(sha1($password));
        $prefix = substr($sha1, 0, 5);
        $suffix = substr($sha1, 5);

        static $kAnonymityIndex = [
            '7C4A8' => ['D09CA3762AF61E59520943DC26494F8941B' => 24198304],
            '5BAA6' => ['1E4C9B93F3F0682250B6CF8331B7EE68FD8' => 9845231],
            'F7C3B' => ['C1D808E04732ADF679965CCC34CA7AE3441' => 8412039],
            '7C222' => ['FB2927D828AF22F592134E8932480637C0D' => 6210492],
            '8CB22' => ['37D0679CA88DB6464EAC60DA96345513964' => 5120394],
            '3D4F2' => ['BF07DC1BE38B20CD6E46949A1071F9D0E3D' => 4820129],
            '20EAB' => ['E5D64B0E216796E834F52D61FD0B70332FC' => 3901239],
            'B1B37' => ['73A05C0ED0176787A4F1574FF0075F7521E' => 3450123],
            'D033E' => ['22AE348AEB5660FC2140AEC35850C4DA997' => 3120000],
            'C0B13' => ['7FE2D792459F26FF763CCE44574A5B5AB03' => 2950000],
            '8D6E3' => ['4F987851AA599257D3831A1AF040886842F' => 2810000],
            'EE8D8' => ['728F435FD550F83852AABAB5234CE1DA528' => 2750000],
            'AAFDC' => ['23870ECBCD3D557B6423A8982134E17927E' => 2400000],
            'E38AD' => ['214943DAAD1D64C102FAEC29DE4AFE9DA3D' => 2300000],
            '6367C' => ['48DD193D56EA7B0BAAD25B19455E529F5EE' => 2100000],
        ];

        $isBreached  = false;
        $breachCount = 0;

        if (isset($kAnonymityIndex[$prefix])) {
            foreach ($kAnonymityIndex[$prefix] as $knownSuffix => $count) {
                if ($suffix === $knownSuffix || str_starts_with($suffix, substr($knownSuffix, 0, 20))) {
                    $isBreached  = true;
                    $breachCount = $count;
                    break;
                }
            }
        }

        if (!$isBreached) {
            $normalized  = strtolower(strtr($password, ['@' => 'a', '0' => 'o', '1' => 'i', '3' => 'e', '$' => 's', '!' => 'i']));
            $commonRoots = ['password', '123456', 'qwerty', 'admin', 'welcome', 'master', 'system', 'iloveyou', 'sunshine'];
            foreach ($commonRoots as $root) {
                if ($normalized === $root || (strlen($normalized) >= 4 && levenshtein($normalized, $root) <= 1)) {
                    $isBreached  = true;
                    $breachCount = 15000;
                    break;
                }
            }
        }

        return [
            'sha1'           => $sha1,
            'prefix_5'       => $prefix,
            'suffix'         => $suffix,
            'is_breached'    => $isBreached,
            'breach_count'   => $breachCount,
            'breach_details' => $isBreached
                ? "Lokal K-Anonymity SHA-1 hesh bazasida topildi (Tavsiya etilmaydigan sizdirilgan parol)"
                : "Xavfsiz (Lokal offline SHA-1 K-Anonymity bazada topilmadi)",
        ];
    }

    private function hasSequentialASCII(string $str, int $minLen = 4): bool
    {
        $len = strlen($str);
        if ($len < $minLen) {
            return false;
        }

        $inc = 1;
        $dec = 1;

        for ($i = 0; $i < $len - 1; $i++) {
            $c1 = $str[$i];
            $c2 = $str[$i + 1];

            $isBothDigits  = ctype_digit($c1) && ctype_digit($c2);
            $isBothLetters = ctype_lower($c1) && ctype_lower($c2);

            if ($isBothDigits || $isBothLetters) {
                $curr = ord($c1);
                $next = ord($c2);

                if ($next === $curr + 1) {
                    $inc++;
                    if ($inc >= $minLen) {
                        return true;
                    }
                } else {
                    $inc = 1;
                }

                if ($next === $curr - 1) {
                    $dec++;
                    if ($dec >= $minLen) {
                        return true;
                    }
                } else {
                    $dec = 1;
                }
            } else {
                $inc = 1;
                $dec = 1;
            }
        }

        return false;
    }

    private function hasKeyboardAdjacency(string $str, int $minLen = 4): bool
    {
        $rows = [
            '1234567890',
            'qwertyuiop',
            'asdfghjkl',
            'zxcvbnm',
            'qwertzuiop',
            'azertyuiop'
        ];

        foreach ($rows as $row) {
            $rowLen = strlen($row);
            for ($i = 0; $i <= $rowLen - $minLen; $i++) {
                $sub = substr($row, $i, $minLen);
                $rev = strrev($sub);
                if (str_contains($str, $sub) || str_contains($str, $rev)) {
                    return true;
                }
            }
        }

        return false;
    }
}

class PasswordChecker
{
    private WeakPasswords $weakDb;

    public function __construct()
    {
        $this->weakDb = new WeakPasswords();
    }

    public function validateInput(string $input): array
    {
        $trimmed = trim($input);

        if (mb_strlen($trimmed, 'UTF-8') === 0) {
            return [
                'valid'  => false,
                'reason' => "⚠️ <b>XATOLIK:</b> Parol bo'sh bo'lishi mumkin emas. Iltimos, parolingizni yuboring."
            ];
        }

        if (mb_strlen($trimmed, 'UTF-8') > 128) {
            return [
                'valid'  => false,
                'reason' => "⚠️ <b>XATOLIK:</b> Kiritilgan qiymat o'ta uzun (128 ta belgidan ko'p). Siz parol emas, balki maqola yoki xabar matnini yubordingiz!"
            ];
        }

        if (str_contains($trimmed, "\n") || str_contains($trimmed, "\r")) {
            return [
                'valid'  => false,
                'reason' => "⚠️ <b>XATOLIK:</b> Kiritilgan qiymat ko'p qatorli matndan/xabardan iborat. Parolda bunday matnlar ishlatilmaydi!"
            ];
        }

        if (preg_match('/•|-->|==>/u', $trimmed) || preg_match('/https?:\/\//i', $trimmed) || count(explode(' ', $trimmed)) > 6) {
            return [
                'valid'  => false,
                'reason' => "⚠️ <b>XATOLIK:</b> Kiritilgan qiymat parol emas, balki oddiy xabar/yo'riqnoma matni ko'rinishida! Parolda ko'plab bo'shliqlar (probel) va gaplar bo'lmaydi."
            ];
        }

        return ['valid' => true];
    }

    public function calculatePoolSize(string $password): int
    {
        $pool = 0;
        if (preg_match('/[a-z]/u', $password)) {
            $pool += 26;
        }
        if (preg_match('/[A-Z]/u', $password)) {
            $pool += 26;
        }
        if (preg_match('/\d/u', $password)) {
            $pool += 10;
        }
        if (preg_match('/[^a-zA-Z0-9\s]/u', $password)) {
            $pool += 33;
        }
        return $pool > 0 ? $pool : 26;
    }

    public function calculateEntropy(string $password): float
    {
        $weak = $this->weakDb->evaluateWeakness($password);
        $leak = $this->weakDb->checkLocalLeakKAnonymity($password);
        $len  = mb_strlen($password, 'UTF-8');

        if ($leak['is_breached']) {
            return 1.0;
        }

        if ($weak['is_weak']) {
            return round(min(26.0, max(2.0, $len * 2.2)), 1);
        }

        $pool = $this->calculatePoolSize($password);
        $rawEntropy = $len * log($pool, 2);

        $chars = mb_str_split($password, 1, 'UTF-8');
        $uniqueCount = count(array_unique($chars));
        $diversityRatio = $len > 0 ? $uniqueCount / $len : 1.0;

        if ($diversityRatio < 0.5) {
            $rawEntropy *= ($diversityRatio * 1.5);
        }

        return round($rawEntropy, 1);
    }

    public function estimateCrackTime(string $password): string
    {
        $length = mb_strlen($password, 'UTF-8');
        if ($length === 0) {
            return "Lahzada (< 1 soniya) 🔴";
        }

        $weak = $this->weakDb->evaluateWeakness($password);
        $leak = $this->weakDb->checkLocalLeakKAnonymity($password);

        if ($leak['is_breached']) {
            return "Lahzada (< 1 soniya) - Bazada sizdirilgan! 🔴";
        }

        if ($weak['is_weak']) {
            return "Lahzada (< 1 soniya) - Zaif shablon 🔴";
        }

        $entropy = $this->calculateEntropy($password);

        if ($entropy <= 15.0) {
            return "Lahzada (< 1 soniya) 🔴";
        }

        if ($entropy >= 95.0) {
            return "Cheksiz (1 Trillion+ yil - Buzish imkonsiz) 🛡";
        }

        $speed = 10000000000.0;
        $log2Seconds = ($entropy - 1.0) - log($speed, 2);

        if ($log2Seconds < 0) {
            return "Lahzada (< 1 soniya) 🔴";
        }

        $seconds = pow(2, $log2Seconds);

        if ($seconds < 1.0) {
            return "Lahzada (< 1 soniya) 🔴";
        }

        if ($seconds < 60.0) {
            $s = max(1, (int)round($seconds));
            return "{$s} soniya 🔴";
        }

        if ($seconds < 3600.0) {
            $m = (int)floor($seconds / 60.0);
            $s = (int)round(fmod($seconds, 60.0));
            if ($s >= 60) {
                $m++;
                $s = 0;
            }
            return $s > 0 ? "{$m} daqiqa, {$s} soniya 🟡" : "{$m} daqiqa 🟡";
        }

        if ($seconds < 86400.0) {
            $h = (int)floor($seconds / 3600.0);
            $m = (int)round(fmod($seconds, 3600.0) / 60.0);
            if ($m >= 60) {
                $h++;
                $m = 0;
            }
            return $m > 0 ? "{$h} soat, {$m} daqiqa 🟡" : "{$h} soat 🟡";
        }

        if ($seconds < 31536000.0) {
            $d = (int)floor($seconds / 86400.0);
            $h = (int)round(fmod($seconds, 86400.0) / 3600.0);
            if ($h >= 24) {
                $d++;
                $h = 0;
            }
            return $h > 0 ? "{$d} kun, {$h} soat 🟢" : "{$d} kun 🟢";
        }

        $years = $seconds / 31536000.0;

        if ($years < 100.0) {
            $y = (int)floor($years);
            $mo = (int)round(($years - $y) * 12.0);
            if ($mo >= 12) {
                $y++;
                $mo = 0;
            }
            return $mo > 0 ? "{$y} yil, {$mo} oy 🟢" : "{$y} yil 🟢";
        }

        if ($years < 1000.0) {
            $y = (int)round($years);
            return "{$y} yil 🛡";
        }

        if ($years < 1000000.0) {
            $thousands = round($years / 1000.0, 1);
            return "{$thousands} ming yil 🛡";
        }

        if ($years < 1000000000.0) {
            $millions = round($years / 1000000.0, 1);
            return "{$millions} million yil 🛡";
        }

        if ($years < 1000000000000.0) {
            $billions = round($years / 1000000000.0, 1);
            return "{$billions} milliard yil 🛡";
        }

        return "Cheksiz (1 Trillion+ yil - Buzish imkonsiz) 🛡";
    }

    public function evaluatePassword(string $password): array
    {
        $weak = $this->weakDb->evaluateWeakness($password);
        $leak = $this->weakDb->checkLocalLeakKAnonymity($password);

        if ($leak['is_breached']) {
            return [
                "🚨 O'TA ZAIF (SIZDIRILGAN PAROL)",
                ["⚠️ Ushbu parol ma'lumotlar sizib chiqishida (data breach) aniqlangan! Uni hech qachon ishlatmang."]
            ];
        }

        if ($weak['is_weak']) {
            return [
                "🔴 ZAIF PAROL",
                ["⚠️ " . $weak['reason']]
            ];
        }

        $score = 0;
        $tips  = [];

        if (mb_strlen($password, 'UTF-8') >= 12) {
            $score += 2;
        } elseif (mb_strlen($password, 'UTF-8') >= 8) {
            $score += 1;
        } else {
            $tips[] = "🔹 Parol uzunligi kamida 8 ta belgidan iborat bo'lishi shart (tavsiya: 12-16).";
        }

        if (preg_match('/[A-Z]/u', $password)) {
            $score += 1;
        } else {
            $tips[] = "🔹 Kamida bitta bosh harf qo'shing (A-Z).";
        }

        if (preg_match('/[a-z]/u', $password)) {
            $score += 1;
        } else {
            $tips[] = "🔹 Kamida bitta kichik harf qo'shing (a-z).";
        }

        if (preg_match('/\d/u', $password)) {
            $score += 1;
        } else {
            $tips[] = "🔹 Kamida bitta raqam qo'shing (0-9).";
        }

        if (preg_match('/[^a-zA-Z0-9\s]/u', $password)) {
            $score += 1;
        } else {
            $tips[] = "🔹 Kamida bitta maxsus belgi qo'shing (masalan: @, #, $, _).";
        }

        if ($score <= 3) {
            $result = "🔴 ZAIF PAROL";
        } elseif ($score <= 5) {
            $result = "🟡 O'RTACHA PAROL";
        } else {
            $result = "🟢 KUCHLI PAROL";
        }

        return [$result, $tips];
    }

    public function getStrengthBar(string $password): string
    {
        $weak = $this->weakDb->evaluateWeakness($password);
        $leak = $this->weakDb->checkLocalLeakKAnonymity($password);

        if ($leak['is_breached'] || $weak['is_weak']) {
            return "█░░░";
        }

        $entropy = $this->calculateEntropy($password);
        if ($entropy < 35.0) {
            $bars = 1;
        } elseif ($entropy < 60.0) {
            $bars = 2;
        } elseif ($entropy < 85.0) {
            $bars = 3;
        } else {
            $bars = 4;
        }

        return str_repeat("█", $bars) . str_repeat("░", 4 - $bars);
    }

    public function checkLocalWeakDictionary(string $password): array
    {
        return $this->weakDb->evaluateWeakness($password);
    }

    public function checkLocalLeakKAnonymity(string $password): array
    {
        return $this->weakDb->checkLocalLeakKAnonymity($password);
    }

    public function generateHashes(string $password): array
    {
        $bcrypt = password_hash($password, PASSWORD_BCRYPT);
        $argon2 = defined('PASSWORD_ARGON2ID') ? password_hash($password, PASSWORD_ARGON2ID) : $bcrypt;
        return [
            'bcrypt' => $bcrypt,
            'argon2' => $argon2,
            'sha256' => hash('sha256', $password),
            'sha512' => hash('sha512', $password),
            'md5'    => md5($password),
        ];
    }

    public function verifyHash(string $password, string $hash): array
    {
        $hash = trim($hash);
        if (str_starts_with($hash, '$2y$') || str_starts_with($hash, '$2a$') || str_starts_with($hash, '$2b$') || str_starts_with($hash, '$argon2')) {
            $valid = password_verify($password, $hash);
            $algo  = str_starts_with($hash, '$argon2') ? 'Argon2' : 'Bcrypt';
            return ['valid' => $valid, 'algorithm' => $algo];
        }

        $cleanHash = strtolower($hash);
        if (strlen($cleanHash) === 32 && ctype_xdigit($cleanHash)) {
            return ['valid' => hash_equals(md5($password), $cleanHash), 'algorithm' => 'MD5'];
        }
        if (strlen($cleanHash) === 40 && ctype_xdigit($cleanHash)) {
            return ['valid' => hash_equals(sha1($password), $cleanHash), 'algorithm' => 'SHA-1'];
        }
        if (strlen($cleanHash) === 64 && ctype_xdigit($cleanHash)) {
            return ['valid' => hash_equals(hash('sha256', $password), $cleanHash), 'algorithm' => 'SHA-256'];
        }
        if (strlen($cleanHash) === 128 && ctype_xdigit($cleanHash)) {
            return ['valid' => hash_equals(hash('sha512', $password), $cleanHash), 'algorithm' => 'SHA-512'];
        }

        return ['valid' => false, 'algorithm' => 'Mos kelmadi / Noma\'lum'];
    }

    public function generatePassword(int $length = 16, bool $includeSymbols = true): string
    {
        $length = max(6, min($length, 128));

        $lowerSet   = 'abcdefghijklmnopqrstuvwxyz';
        $upperSet   = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $digitSet   = '0123456789';
        $symbolSet  = '!@#$%^&*()_+-=[]{}|;:,.<>?';

        $allChars = $lowerSet . $upperSet . $digitSet;
        if ($includeSymbols) {
            $allChars .= $symbolSet;
        }

        $chars = [
            $lowerSet[random_int(0, strlen($lowerSet) - 1)],
            $upperSet[random_int(0, strlen($upperSet) - 1)],
            $digitSet[random_int(0, strlen($digitSet) - 1)],
        ];

        if ($includeSymbols) {
            $chars[] = $symbolSet[random_int(0, strlen($symbolSet) - 1)];
        }

        $maxAll = strlen($allChars) - 1;
        while (count($chars) < $length) {
            $chars[] = $allChars[random_int(0, $maxAll)];
        }

        for ($i = count($chars) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            $tmp = $chars[$i];
            $chars[$i] = $chars[$j];
            $chars[$j] = $tmp;
        }

        return implode('', $chars);
    }

    public function generateBatchPasswords(int $count = 5, int $length = 16): array
    {
        $count = max(1, min($count, 20));
        $length = max(6, min($length, 128));
        $passwords = [];
        for ($i = 0; $i < $count; $i++) {
            $passwords[] = $this->generatePassword($length);
        }
        return $passwords;
    }

    public function generatePassphrase(int $wordCount = 4): string
    {
        $wordCount  = max(3, min($wordCount, 8));
        $consonants = ['b', 'c', 'd', 'f', 'g', 'h', 'j', 'k', 'l', 'm', 'n', 'p', 'r', 's', 't', 'v', 'w', 'z'];
        $vowels     = ['a', 'e', 'i', 'o', 'u'];
        $midCons    = ['b', 'd', 'f', 'g', 'k', 'l', 'm', 'n', 'p', 'r', 's', 't', 'v', 'z'];
        $endings    = ['', 'd', 'k', 'l', 'm', 'n', 'p', 'r', 's', 't', 'x'];

        $words = [];
        for ($i = 0; $i < $wordCount; $i++) {
            $word = $consonants[random_int(0, count($consonants) - 1)]
                . $vowels[random_int(0, count($vowels) - 1)]
                . $midCons[random_int(0, count($midCons) - 1)]
                . $vowels[random_int(0, count($vowels) - 1)]
                . $endings[random_int(0, count($endings) - 1)];
            $words[] = ucfirst($word);
        }

        return implode('-', $words) . '-' . random_int(100, 999);
    }

    public function generatePin(int $digits = 6): string
    {
        $digits = max(4, min($digits, 12));
        $pin = '';
        for ($i = 0; $i < $digits; $i++) {
            $pin .= (string)random_int(0, 9);
        }
        return $pin;
    }

    public function analyzeComposition(string $password): array
    {
        $length  = mb_strlen($password, 'UTF-8');
        $upper   = (int)preg_match_all('/[A-Z]/u', $password);
        $lower   = (int)preg_match_all('/[a-z]/u', $password);
        $digits  = (int)preg_match_all('/\d/u', $password);
        $special = (int)preg_match_all('/[^a-zA-Z0-9\s]/u', $password);

        $charsArray    = mb_str_split($password, 1, 'UTF-8');
        $uniqueCount   = count(array_unique($charsArray));
        $uniquenessPct = $length > 0 ? round(($uniqueCount / $length) * 100, 1) : 0;

        return [
            'length'         => $length,
            'upper'          => $upper,
            'upper_pct'      => $length > 0 ? round(($upper / $length) * 100, 1) : 0,
            'lower'          => $lower,
            'lower_pct'      => $length > 0 ? round(($lower / $length) * 100, 1) : 0,
            'digits'         => $digits,
            'digits_pct'     => $length > 0 ? round(($digits / $length) * 100, 1) : 0,
            'special'        => $special,
            'special_pct'    => $length > 0 ? round(($special / $length) * 100, 1) : 0,
            'unique_count'   => $uniqueCount,
            'uniqueness_pct' => $uniquenessPct,
        ];
    }

    public function evaluateNistGrade(string $password, float $entropy, bool $isWeak, bool $isBreached): array
    {
        if ($isBreached) {
            return ['grade' => 'F', 'label' => '🚨 SIZDIRILGAN PAROL', 'nist' => '❌ Bekor qilingan'];
        }
        if ($isWeak) {
            return ['grade' => 'D', 'label' => '⚠️ ZAIF SHABLON', 'nist' => '⚠️ Qoniqarsiz'];
        }
        if ($entropy < 40) {
            return ['grade' => 'C', 'label' => '🔴 PAST ENTROPIYA', 'nist' => '⚠️ Zaxirasiz (Rate-limit talab etiladi)'];
        }
        if ($entropy < 64) {
            return ['grade' => 'B', 'label' => '🟡 STANDART PAROL', 'nist' => '✅ Minimum daraja'];
        }
        if ($entropy < 90) {
            return ['grade' => 'AA', 'label' => '🟢 YUQORI XAVFSIZ', 'nist' => '✅ NIST SP 800-63B Mos keladi'];
        }
        return ['grade' => 'AAA+', 'label' => '🛡️ MAKSIMAL KIBER-BUNKER', 'nist' => '✅ NIST SP 800-63B Optimal (Quantum Ready)'];
    }

    public function getAdvancedStrengthMeter(float $entropy): string
    {
        $percentage   = min(100, max(10, (int)round(($entropy / 100.0) * 100)));
        $filledBlocks = (int)round(($percentage / 100) * 10);
        $emptyBlocks  = 10 - $filledBlocks;
        $bar          = str_repeat("█", $filledBlocks) . str_repeat("░", $emptyBlocks);
        return "[{$bar}] {$percentage}%";
    }
}

class BotApplication
{
    private array $config;
    private Database $db;
    private PasswordChecker $checker;
    private TelegramBot $bot;

    public function __construct(?array $config = null)
    {
        if ($config !== null) {
            $this->config = $config;
        } elseif (file_exists(__DIR__ . '/config.php')) {
            $this->config = require __DIR__ . '/config.php';
        } else {
            $this->config = [
                'bot_token' => BOT_TOKEN,
                'admin_ids' => ADMIN_IDS,
                'db_path'   => DB_PATH,
                'api_url'   => REST_API_URL,
            ];
        }
        $this->db      = new Database($this->config['db_path']);
        $this->checker = new PasswordChecker();
        $this->bot     = new TelegramBot($this->config['bot_token']);
    }

    private function isAdmin(int $userId): bool
    {
        $adminIds = $this->config['admin_ids'] ?? [];
        if (!is_array($adminIds)) {
            $adminIds = [$adminIds];
        }
        foreach ($adminIds as $id) {
            if ((string)$id === (string)$userId) {
                return true;
            }
        }
        return false;
    }

    private function getKeyboardForUser(int $userId): array
    {
        return $this->bot->getMainKeyboard($this->isAdmin($userId));
    }

    private function getAdminStatsInlineKeyboard(): array
    {
        return [
            'inline_keyboard' => [
                [
                    ['text' => '🔄 Statistikalarni Yangilash', 'callback_data' => 'refresh_admin_stats']
                ]
            ]
        ];
    }

    private function buildApiInlineKeyboard(string $apiUrl): ?array
    {
        $rows = [];
        $host = parse_url($apiUrl, PHP_URL_HOST) ?? '';
        $isPublicUrl = preg_match('#^https?://#i', $apiUrl)
            && !preg_match('#^(localhost|127\.0\.0\.1)$#i', $host)
            && str_contains($host, '.');

        if ($isPublicUrl) {
            $rows[] = [
                ['text' => '📄 REST API Hujjatlar', 'url' => $apiUrl . '?action=docs'],
                ['text' => '⚡ API Test', 'url' => $apiUrl . '?action=generate&length=16'],
            ];
        } else {
            $rows[] = [
                ['text' => '⚡ Sinov: Parol Yaratish', 'callback_data' => 'api_demo_generate'],
                ['text' => '🔐 Sinov: Hesh Kodlar', 'callback_data' => 'api_demo_hash'],
            ];
        }

        return !empty($rows) ? ['inline_keyboard' => $rows] : null;
    }

    private function handleCallbackQuery(array $callbackQuery): void
    {
        $id        = (string)($callbackQuery['id'] ?? '');
        $data      = (string)($callbackQuery['data'] ?? '');
        $message   = $callbackQuery['message'] ?? [];
        $chatId    = isset($message['chat']['id']) ? (int)$message['chat']['id'] : null;
        $messageId = isset($message['message_id']) ? (int)$message['message_id'] : null;

        if (!$chatId || !$id) {
            return;
        }

        if (str_starts_with($data, 'gen_')) {
            $genText = '';
            if (in_array($data, ['gen_12', 'gen_16', 'gen_20'], true)) {
                $lenMap  = ['gen_12' => 12, 'gen_16' => 16, 'gen_20' => 20];
                $titleMap = [
                    'gen_12' => '12 Belgili Parol',
                    'gen_16' => '16 Belgili Parol (Tavsiya etiladi)',
                    'gen_20' => '20 Belgili Kiber-Parol',
                ];
                $len     = $lenMap[$data];
                $pass    = $this->checker->generatePassword($len);
                $entropy = $this->checker->calculateEntropy($pass);
                $crack   = $this->checker->estimateCrackTime($pass);

                $genText = "🔑 <b>{$titleMap[$data]}:</b>\n\n"
                    . "<code>" . safeHtml($pass) . "</code>\n\n"
                    . "📊 Entropiya: {$entropy} bit\n"
                    . "⏱️ Buzish vaqti: {$crack}";
            } elseif ($data === 'gen_passphrase') {
                $phrase  = $this->checker->generatePassphrase(4);
                $entropy = $this->checker->calculateEntropy($phrase);
                $crack   = $this->checker->estimateCrackTime($phrase);
                $genText = "🎲 <b>Eslab Qolish Oson Kiber-Passphrase:</b>\n\n"
                    . "<code>" . safeHtml($phrase) . "</code>\n\n"
                    . "📊 Entropiya: {$entropy} bit\n"
                    . "⏱️ Buzish vaqti: {$crack}\n\n"
                    . "💡 Passphrase tasodifiy fonetik so'zlar birikmasidan tuzilgan bo'lib, inson xotirasi uchun qulay va buzish mutlaqo imkonsiz!";
            } elseif ($data === 'gen_pin') {
                $pin     = $this->checker->generatePin(6);
                $entropy = $this->checker->calculateEntropy($pin);
                $crack   = $this->checker->estimateCrackTime($pin);
                $genText = "🔢 <b>6-Xonali PIN-kod:</b>\n\n"
                    . "<code>" . safeHtml($pin) . "</code>\n\n"
                    . "📊 Entropiya: {$entropy} bit\n"
                    . "⏱️ Buzish vaqti: {$crack}\n\n"
                    . "💡 Bank ilovalari, SIM-karta va 2FA kartalar uchun tavsiya etiladigan xavfsiz tasodifiy PIN.";
            }

            $genText .= "\n\n<i>(Ustiga bossangiz avtomatik nusxalanadi 📋)</i>\n\n"
                . "Boshqa o'lchamdagi yoki Passphrase/PIN yaratish uchun quyidagi tugmalardan foydalaning:";

            $this->bot->answerCallbackQuery($id, "Yangi parol yaratildi! 🚀");
            if ($messageId) {
                $this->bot->editMessageText($chatId, $messageId, $genText, $this->bot->getGeneratorInlineKeyboard());
            } else {
                $this->bot->sendMessage($chatId, $genText, $this->bot->getGeneratorInlineKeyboard());
            }
            return;
        }

        if ($data === 'refresh_admin_stats') {
            $userId = isset($callbackQuery['from']['id']) ? (int)$callbackQuery['from']['id'] : 0;

            if (!$this->isAdmin($userId)) {
                $this->bot->answerCallbackQuery($id, "🚫 Sizda admin huquqlari yo'q", true);
                return;
            }

            $stats          = $this->db->getAdminFullStats();
            $textMsg        = $this->formatAdminFullStatsText($stats);
            $inlineKeyboard = $this->getAdminStatsInlineKeyboard();

            $this->bot->answerCallbackQuery($id, "✅ Statistika yangilandi!");

            if ($messageId) {
                $this->bot->editMessageText($chatId, $messageId, $textMsg, $inlineKeyboard);
            } else {
                $this->bot->sendMessage($chatId, $textMsg, $inlineKeyboard);
            }
            return;
        }

        if ($data === 'api_demo_generate') {
            $pass = $this->checker->generatePassword(16);
            $demoJson = json_encode([
                'status' => 'success',
                'action' => 'generate',
                'data'   => [
                    'generated_password' => $pass,
                    'entropy_bits'       => $this->checker->calculateEntropy($pass),
                    'crack_time'         => $this->checker->estimateCrackTime($pass)
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

            $demoMsg = "⚡ <b>API JAVOBI NAMUNASI (JSON):</b>\n\n"
                . "<code>GET /bot.php?action=generate&length=16</code>\n\n"
                . "<pre><code class=\"language-json\">" . safeHtml($demoJson) . "</code></pre>";

            $this->bot->answerCallbackQuery($id, "API namunasi! ⚡");
            $this->bot->sendMessage($chatId, $demoMsg);
            return;
        }

        if ($data === 'api_demo_hash') {
            $demoJson = json_encode([
                'status' => 'success',
                'action' => 'hash',
                'data'   => $this->checker->generateHashes('MySecret123!')
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

            $demoMsg = "🔐 <b>API HESH JAVOBI NAMUNASI (JSON):</b>\n\n"
                . "<code>GET /bot.php?action=hash&password=MySecret123!</code>\n\n"
                . "<pre><code class=\"language-json\">" . safeHtml($demoJson) . "</code></pre>";

            $this->bot->answerCallbackQuery($id, "Hesh namunasi! 🔐");
            $this->bot->sendMessage($chatId, $demoMsg);
            return;
        }
    }

    private function processPasswordCheck(int $chatId, int $userId, string $username, string $firstName, string $passwordText, array $userKeyboard): void
    {
        $validation = $this->checker->validateInput($passwordText);
        if (!$validation['valid']) {
            $this->bot->sendMessage($chatId, $validation['reason'], $userKeyboard);
            return;
        }

        [$strength, $tips] = $this->checker->evaluatePassword($passwordText);
        $crackTime = $this->checker->estimateCrackTime($passwordText);
        $entropy   = $this->checker->calculateEntropy($passwordText);
        $comp      = $this->checker->analyzeComposition($passwordText);
        $weakCheck = $this->checker->checkLocalWeakDictionary($passwordText);
        $leakCheck = $this->checker->checkLocalLeakKAnonymity($passwordText);
        $nist      = $this->checker->evaluateNistGrade($passwordText, $entropy, $weakCheck['is_weak'], $leakCheck['is_breached']);
        $meter     = $this->checker->getAdvancedStrengthMeter($entropy);

        $this->db->logUserAndCheck($userId, $username, $firstName, $passwordText, $strength, $crackTime);
        $this->db->clearUserState($userId);

        $leakStr = $leakCheck['is_breached']
            ? "🚨 Sizdirilgan (SHA1: <code>" . safeHtml($leakCheck['prefix_5']) . "</code>)"
            : "✅ Xavfsiz (SHA1: <code>" . safeHtml($leakCheck['prefix_5']) . "</code>)";

        $weakStr = $weakCheck['is_weak']
            ? "⚠️ " . safeHtml($weakCheck['reason'])
            : "✅ Shablon va klaviatura zaifliklaridan xoli";

        $response = "🔐 <b>KIBER-PAROL TAHLILI</b> (Grade: <b>{$nist['grade']}</b>)\n\n"
            . "📊 <b>DARAJA:</b> {$strength}\n"
            . "📈 <b>INDIKATOR:</b> <code>{$meter}</code>\n\n"
            . "🔤 <b>TARKIBI:</b> <b>{$comp['length']} belgi</b> (Noyoblik: <b>{$comp['uniqueness_pct']}%</b>)\n"
            . "   └ 🔠 <b>{$comp['upper']}</b> | 🔤 <b>{$comp['lower']}</b> | 🔢 <b>{$comp['digits']}</b> | 🔣 <b>{$comp['special']}</b>\n"
            . "💡 <b>ENTROPIYA:</b> <b>{$entropy} bit</b> (NIST: {$nist['nist']})\n\n"
            . "⏱️ <b>BUZISH VAQTI:</b> {$crackTime}\n"
            . "🛡️ <b>PWNED LEAK:</b> {$leakStr}\n"
            . "🔍 <b>ZAIFLIK:</b> {$weakStr}\n\n";

        if (!empty($tips)) {
            $response .= "💡 <b>TAVSIYA:</b> " . implode(" ", $tips);
        } else {
            $response .= "🎉 <b>XULOSA:</b> ✅ Parolingiz kiber-hujumlarga 100% chidamli!";
        }

        $this->bot->sendMessage($chatId, $response, $userKeyboard);
    }

    private function processHashGen(int $chatId, int $userId, string $passwordText, array $userKeyboard): void
    {
        $validation = $this->checker->validateInput($passwordText);
        if (!$validation['valid']) {
            $this->bot->sendMessage($chatId, $validation['reason'], $userKeyboard);
            return;
        }

        $this->db->clearUserState($userId);
        $hashes = $this->checker->generateHashes($passwordText);

        $msg = "🔐 <b>PAROL HESH KODLARI YARATILDI:</b>\n\n"
            . "<b>Bcrypt (PHP default):</b>\n<code>" . safeHtml($hashes['bcrypt']) . "</code>\n\n"
            . "<b>Argon2id:</b>\n<code>" . safeHtml($hashes['argon2']) . "</code>\n\n"
            . "<b>SHA-256:</b>\n<code>" . safeHtml($hashes['sha256']) . "</code>\n\n"
            . "<b>SHA-512:</b>\n<code>" . safeHtml($hashes['sha512']) . "</code>\n\n"
            . "<b>MD5:</b>\n<code>" . safeHtml($hashes['md5']) . "</code>\n\n"
            . "💡 <i>Nusxalash uchun hesh ustiga bosing!</i>";

        $this->bot->sendMessage($chatId, $msg, $userKeyboard);
    }

    public function handleUpdate(array $update): void
    {
        if (isset($update['callback_query'])) {
            $this->handleCallbackQuery($update['callback_query']);
            return;
        }

        if (!isset($update['message'])) {
            return;
        }

        $message   = $update['message'];
        $chatId    = isset($message['chat']['id']) ? (int)$message['chat']['id'] : null;
        $from      = $message['from'] ?? [];
        $userId    = isset($from['id']) ? (int)$from['id'] : null;
        $username  = (string)($from['username'] ?? 'Anonymous');
        $firstName = (string)($from['first_name'] ?? 'Foydalanuvchi');
        $text      = trim((string)($message['text'] ?? ''));

        if (!$chatId || !$userId) {
            return;
        }

        $userKeyboard = $this->getKeyboardForUser($userId);
        $currentState = $this->db->getUserState($userId);

        if ($text === '/start') {
            $this->db->clearUserState($userId);
            $botInfo     = $this->bot->getMe();
            $botName     = (string)($botInfo['first_name'] ?? 'Kiberxavfsizlik Boti');
            $botUsername = !empty($botInfo['username']) ? '@' . $botInfo['username'] : '';

            $welcomeLine = !empty($botUsername)
                ? "<b>🔐 " . safeHtml($botName) . "</b> (" . safeHtml($botUsername) . ")ga xush kelibsiz!"
                : "<b>🔐 " . safeHtml($botName) . "</b>ga xush kelibsiz!";

            $startText = "Assalomu alaykum, <b>" . safeHtml($firstName) . "</b>! 👋\n\n"
                . $welcomeLine . "\n\n"
                . "Bot parollaringiz xavfsizligini 100% lokal tahlil qiladi hamda heshlarni generatsiya qiladi.\n\n"
                . "<b>⚡ Asosiy Imkoniyatlar:</b>\n"
                . "• Parol kuchi, entropiya va bruteforce vaqti\n"
                . "• Offline K-Anonymity Leak/Pwned tahlili\n"
                . "• Bcrypt, Argon2, SHA256, SHA512, MD5 heshlar generatori\n"
                . "• O'zimizning mustaqil REST API modulumiz\n\n"
                . "<b>🔒 Xavfsizlik Kafolati:</b> Parollar hech qayerga saqlanmaydi va tashqi API'larga yuborilmaydi.\n\n"
                . "<i>Parolingizni matn ko'rinishida yuboring yoki menyudan foydalaning!</i> 🚀";
            $this->bot->sendMessage($chatId, $startText, $userKeyboard);
            return;
        }

        if ($text === '/help' || $text === 'ℹ️ Yordam') {
            $botInfo     = $this->bot->getMe();
            $botName     = (string)($botInfo['first_name'] ?? 'Bot');
            $botUsername = !empty($botInfo['username']) ? " (@" . safeHtml($botInfo['username']) . ")" : "";

            $helpText = "<b>ℹ️ " . safeHtml($botName) . "{$botUsername} FOYDALANISH YO'RIQNOMASI:</b>\n\n"
                . "🔍 <b>Parol Tekshirish:</b> Parolingizni yuboring, bot kuchi, entropiya va buzish vaqtini tahlil qiladi.\n\n"
                . "🎲 <b>Parol Yaratish:</b> 12, 16, 20 belgili kuchli parollar yoki Passphraselar yarating.\n\n"
                . "🔐 <b>Hesh Generator:</b> Parolingiz uchun Bcrypt, Argon2, SHA256, MD5 heshlarini oling.\n\n"
                . "🌐 <b>REST API:</b> Masofaviy integratsiya uchun JSON API endpointi.\n\n"
                . "💡 <i>Shunchaki parolingizni botga xabar qilib yuborsangiz ham u darhol tahlil qilinadi!</i>";
            $this->bot->sendMessage($chatId, $helpText, $userKeyboard);
            return;
        }

        if ($text === '🎲 Parol Yaratish' || $text === '🔑 Parol Yaratish') {
            $pass      = $this->checker->generatePassword(16);
            $entropy   = $this->checker->calculateEntropy($pass);
            $crackTime = $this->checker->estimateCrackTime($pass);

            $genText = "🎲 <b>YANGI KUCHLI PAROL YARATILDI:</b>\n\n"
                . "<code>" . safeHtml($pass) . "</code>\n\n"
                . "<i>(Ustiga bossangiz avtomatik nusxalanadi 📋)</i>\n\n"
                . "📊 <b>Entropiya:</b> {$entropy} bit\n"
                . "⏱️ <b>Buzish vaqti:</b> {$crackTime}\n\n"
                . "Boshqa o'lchamdagi yoki Passphrase/PIN yaratish uchun quyidagi tugmalardan foydalaning:";
            $this->bot->sendMessage($chatId, $genText, $this->bot->getGeneratorInlineKeyboard());
            return;
        }

        if ($text === '🔐 Hesh Generator') {
            $this->db->setUserState($userId, 'waiting_for_hash_gen', $username, $firstName);
            $promptText = "🔐 <b>HESH GENERATOR</b>\n\n"
                . "Bcrypt, Argon2, SHA256, SHA512 va MD5 heshlarini generatsiya qilish uchun parolingizni yuboring:";
            $this->bot->sendMessage($chatId, $promptText, $this->bot->getCancelKeyboard());
            return;
        }

        if ($text === '🌐 REST API Hujjatlari') {
            $apiUrl  = safeHtml($this->config['api_url']);
            $apiDocs = "🌐 <b>MUSTAQIL REST API V2.1 ENGINE</b>\n"
                . "───────────────────────────\n"
                . "⚡ <i>Tashqi servislarsiz 100% lokal PHP REST API dvigateli</i>\n\n"
                . "📍 <b>Asosiy API Endpoint URL:</b>\n"
                . "<code>{$apiUrl}</code>\n\n"
                . "🚀 <b>MAVJUD API ENDPOINTLAR:</b>\n\n"
                . "🔹 <b>1. Parol Tahlili & Entropiya (Check)</b>\n"
                . "<code>GET {$apiUrl}?password=YourPassword123!@#</code>\n\n"
                . "🔹 <b>2. Parol & PIN Generatsiyasi (Generate)</b>\n"
                . "<code>GET {$apiUrl}?action=generate&length=16</code>\n\n"
                . "🔹 <b>3. Ommaviy Parol Yaratish (Batch)</b>\n"
                . "<code>GET {$apiUrl}?action=batch_generate&count=5&length=16</code>\n\n"
                . "🔹 <b>4. Hesh Generator (Bcrypt, Argon2, SHA, MD5)</b>\n"
                . "<code>GET {$apiUrl}?action=hash&password=YourPassword123!@#</code>\n\n"
                . "🔹 <b>5. Hesh Tekshiruvi (Verify)</b>\n"
                . "<code>POST {$apiUrl}</code>\n"
                . "Payload: <code>{\"action\":\"verify_hash\",\"password\":\"123\",\"hash\":\"$2y$...\"}</code>\n\n"
                . "🔹 <b>6. Offline Sizdirilganlik Tekshiruvi (Pwned/Leak)</b>\n"
                . "<code>GET {$apiUrl}?action=leak&password=123456</code>\n\n"
                . "🔹 <b>7. Interaktiv JSON OpenAPI Hujjatlar</b>\n"
                . "<code>GET {$apiUrl}?action=docs</code>\n\n"
                . "───────────────────────────\n"
                . "💡 <i>Har bir buyruq matniga bossangiz avtomatik nusxalanadi!</i>";

            $apiInlineKeyboard = $this->buildApiInlineKeyboard($this->config['api_url']);
            $this->bot->sendMessage($chatId, $apiDocs, $apiInlineKeyboard);
            return;
        }

        if ($text === '🔍 Parol Tekshirish' || $text === '🔐 Parol Tekshirish' || $text === '🔍 Zaiflik Tekshiruvi') {
            $this->db->setUserState($userId, 'waiting_for_password', $username, $firstName);
            $promptText = "🔍 <b>PAROL TEKSHIRUVI</b>\n\n"
                . "Tekshirmoqchi bo'lgan parolingizni yuboring.\n"
                . "<i>(Masalan: <code>MyPassword123!@#</code>)</i>\n\n"
                . "🔒 <i>Parolingiz 100% lokal tahlil qilinadi va hech qayerga yuborilmaydi.</i>";
            $this->bot->sendMessage($chatId, $promptText, $this->bot->getCancelKeyboard());
            return;
        }

        if ($currentState === 'waiting_for_password') {
            if ($text === '❌ Bekor qilish') {
                $this->db->clearUserState($userId);
                $this->bot->sendMessage($chatId, "❌ Amal bekor qilindi.", $userKeyboard);
                return;
            }
            $this->processPasswordCheck($chatId, $userId, $username, $firstName, $text, $userKeyboard);
            return;
        }

        if ($currentState === 'waiting_for_hash_gen') {
            if ($text === '❌ Bekor qilish') {
                $this->db->clearUserState($userId);
                $this->bot->sendMessage($chatId, "❌ Amal bekor qilindi.", $userKeyboard);
                return;
            }
            $this->processHashGen($chatId, $userId, $text, $userKeyboard);
            return;
        }

        if ($text === '📊 Statistikam' || $text === '📊 Mening Statistikam' || $text === '📊 Shaxsiy Statistika') {
            $userStats = $this->db->getUserStats($userId);

            $userDisplay = !empty($username) && $username !== 'Anonymous'
                ? "@" . safeHtml($username)
                : "ID: {$userId}";

            $statsText = "📊 <b>SHAXSIY KIBERXAVFSIZLIK STATISTIKASI</b>\n"
                . "───────────────────────────\n"
                . "👤 <b>Foydalanuvchi:</b> <b>" . safeHtml($firstName) . "</b> ({$userDisplay})\n";

            if (!empty($userStats['stats'])) {
                $total      = 0;
                $levelParts = [];
                foreach ($userStats['stats'] as $s) {
                    $total += (int)$s['count'];
                }

                foreach ($userStats['stats'] as $s) {
                    $cnt = (int)$s['count'];
                    $pct = $total > 0 ? round(($cnt / $total) * 100, 1) : 0;
                    $levelParts[] = safeHtml($s['strength_result']) . ": <b>{$cnt} ta</b> (<code>{$pct}%</code>)";
                }

                $lastTimeStr = "<i>Yo'q</i>";
                if (!empty($userStats['recent'][0]['check_time'])) {
                    $dt = new DateTime($userStats['recent'][0]['check_time']);
                    $lastTimeStr = $dt->format('H:i | d.m.Y');
                }

                $statsText .= "🔢 <b>Jami tekshiruvlar:</b> <code>{$total} ta</code>\n"
                    . "🕒 <b>Oxirgi tekshiruv:</b> <code>{$lastTimeStr}</code>\n\n"
                    . "📈 <b>UMUMIY NATIJALAR:</b>\n"
                    . "  • " . implode("\n  • ", $levelParts) . "\n";
            } else {
                $statsText .= "❌ <b>Hozircha tekshiruvlar o'tkazilmagan.</b>\n";
            }

            $statsText .= "───────────────────────────";

            $this->bot->sendMessage($chatId, $statsText, $userKeyboard);
            return;
        }

        if ($text === '👑 Admin Panel' || $text === '/admin') {
            if (!$this->isAdmin($userId)) {
                $this->bot->sendMessage($chatId, "🚫 Sizda admin huquqlari yo'q.", $this->bot->getMainKeyboard());
                return;
            }

            $adminWelcome = "👑 <b>ADMIN PANEL — BOSHQARUV BO'LIMI</b>\n"
                . "───────────────────────────\n\n"
                . "Assalomu alaykum, <b>Admin</b>! 👋\n\n"
                . "Kerakli admin bo'limini tanlang:\n"
                . "• 📊 <b>Tizim Statistikasi:</b> To'liq analitika va grafiklar\n"
                . "• 📋 <b>Harakatlar Jurnali:</b> So'nggi foydalanuvchilar harakatlari\n"
                . "• 🏠 <b>Asosiy Menyuga Qaytish:</b> Bosh menyuga o'tish";

            $this->bot->sendMessage($chatId, $adminWelcome, $this->bot->getAdminSubKeyboard());
            return;
        }

        if ($text === '📊 Tizim Statistikasi' || $text === '📊 To\'liq Statistika') {
            if (!$this->isAdmin($userId)) {
                $this->bot->sendMessage($chatId, "🚫 Sizda admin huquqlari yo'q.", $this->bot->getMainKeyboard());
                return;
            }

            $stats   = $this->db->getAdminFullStats();
            $textMsg = $this->formatAdminFullStatsText($stats);

            $inlineKeyboard = $this->getAdminStatsInlineKeyboard();

            $this->bot->sendMessage($chatId, $textMsg, $inlineKeyboard);
            return;
        }

        if ($text === '📋 Harakatlar Jurnali') {
            if (!$this->isAdmin($userId)) {
                $this->bot->sendMessage($chatId, "🚫 Sizda admin huquqlari yo'q.", $this->bot->getMainKeyboard());
                return;
            }

            $stats = $this->db->getAdminFullStats();
            $out   = "📋 <b>SO'NGGI HARAKATLAR JURNALI</b>\n"
                . "───────────────────────────\n\n";

            if (!empty($stats['recent_logs'])) {
                $idx = 1;
                foreach ($stats['recent_logs'] as $log) {
                    $dt            = new DateTime($log['check_time']);
                    $formattedTime = $dt->format('H:i | d.m.Y');
                    $unStr         = !empty($log['username']) && $log['username'] !== 'Anonymous'
                        ? "@" . safeHtml($log['username'])
                        : "Anonymous";
                    $lenInfo       = !empty($log['password']) ? " (" . mb_strlen($log['password']) . " belgi)" : "";
                    $resStr        = safeHtml($log['strength_result']);
                    $out          .= "{$idx}. {$unStr} | <b>{$resStr}</b>{$lenInfo} | <code>{$formattedTime}</code>\n";
                    $idx++;
                }
            } else {
                $out .= "Hozircha tizimda harakatlar yo'q.\n";
            }

            $this->bot->sendMessage($chatId, $out, $this->bot->getAdminSubKeyboard());
            return;
        }

        if ($text === '🏠 Asosiy Menyu' || $text === '🏠 Asosiy Menyuga Qaytish' || $text === '❌ Bekor qilish') {
            $this->db->clearUserState($userId);
            $this->bot->sendMessage($chatId, "🏠 <b>Asosiy Menyu</b> — Kerakli bo'limni tanlang:", $userKeyboard);
            return;
        }

        if (!empty($text) && !str_starts_with($text, '/')) {
            $validation = $this->checker->validateInput($text);
            if ($validation['valid']) {
                $this->processPasswordCheck($chatId, $userId, $username, $firstName, $text, $userKeyboard);
                return;
            }
        }

        $defaultText = "❓ Buyruq tushunilmadi.\n\n"
            . "Shunchaki parolingizni yuboring yoki menyu tugmalaridan foydalaning!\n\n"
            . "/start - Botni qayta boshlash\n"
            . "/help - Yordam yo'riqnomasi";
        $this->bot->sendMessage($chatId, $defaultText, $userKeyboard);
    }

    private function formatAdminFullStatsText(array $stats): string
    {
        $usersCount  = $stats['total_users'];
        $checksCount = $stats['total_checks'];
        $avg         = $checksCount / max($usersCount, 1);
        $avgInt      = (int)floor($avg);

        $out = "<b>👑 ADMIN PANEL — TO'LIQ SYSTEM STATISTIKASI</b>\n"
            . "───────────────────────────\n\n"
            . "👥 <b>FOYDALANUVCHILAR ANALITIKASI:</b>\n"
            . "  • Jami foydalanuvchilar: <b>{$stats['total_users']} ta</b>\n"
            . "  • Bugun qo'shilgan: <b>{$stats['users_today']} ta</b>\n"
            . "  • Oxirgi 7 kunda: <b>{$stats['users_this_week']} ta</b>\n"
            . "  • Oxirgi 30 kunda: <b>{$stats['users_this_month']} ta</b>\n\n"
            . "🔐 <b>PAROL TEKSHIRUVLARI ANALITIKASI:</b>\n"
            . "  • Jami tekshiruvlar: <b>{$stats['total_checks']} ta</b>\n"
            . "  • Bugungi tekshiruvlar: <b>{$stats['checks_today']} ta</b>\n"
            . "  • Oxirgi 7 kunda: <b>{$stats['checks_this_week']} ta</b>\n"
            . "  • O'rtacha ko'rsatkich: <b>{$avgInt} ta/foydalanuvchi</b>\n\n";

        $out .= "📊 <b>PAROL DARAJA FOIZLARI:</b>\n";
        if (!empty($stats['strength_stats'])) {
            $totalS = array_sum(array_column($stats['strength_stats'], 'count'));
            foreach ($stats['strength_stats'] as $s) {
                $cnt = (int)$s['count'];
                $pct = $totalS > 0 ? round(($cnt / $totalS) * 100, 1) : 0;
                $out .= "  • " . safeHtml($s['strength_result']) . ": <b>{$cnt} ta</b> (<code>{$pct}%</code>)\n";
            }
        } else {
            $out .= "  Hozircha ma'lumot yo'q.\n";
        }
        $out .= "\n";

        if (!empty($stats['top_users'])) {
            $out .= "🏆 <b>ENG FAOL FOYDALANUVCHILAR (TOP-5):</b>\n";
            $rank = 1;
            foreach ($stats['top_users'] as $u) {
                $un   = !empty($u['username']) && $u['username'] !== 'Anonymous'
                    ? "@" . safeHtml($u['username'])
                    : "ID: {$u['user_id']}";
                $out .= "  {$rank}. {$un} — <b>{$u['check_count']} ta</b> tekshiruv\n";
                $rank++;
            }
            $out .= "\n";
        }

        $out .= "🖥️ <b>SERVER VA TIZIM HOLATI:</b>\n"
            . "  • SQLite Baza hajmi: <b>{$stats['db_size']}</b>\n"
            . "  • PHP Versiyasi: <b>{$stats['php_version']}</b>\n"
            . "  • RAM xotira sarfi: <b>{$stats['memory_usage']}</b>\n"
            . "  • Dvigatel: <b>100% Offline Engine (Webhook Mode)</b>\n\n";

        $out .= "───────────────────────────\n"
            . "💡 <i>Statistikalarni real vaqtda yangilash uchun pastdagi tugmani bosing!</i>";

        return $out;
    }

    public function handleWebhook(?array $update = null): void
    {
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }

        if ($update === null) {
            $rawInput = file_get_contents('php://input');
            if (empty($rawInput)) {
                echo json_encode([
                    'status'    => 'active',
                    'mode'      => 'webhook',
                    'message'   => 'Telegram Webhook serveri ishchi holatda va Telegram so\'rovlarini kutmoqda.',
                    'endpoints' => [
                        'set_webhook'    => '?set_webhook=1',
                        'webhook_info'   => '?webhook_info=1',
                        'delete_webhook' => '?delete_webhook=1'
                    ]
                ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                return;
            }
            $update = json_decode($rawInput, true);
            if (!is_array($update)) {
                echo json_encode(['status' => 'error', 'message' => 'Invalid JSON']);
                return;
            }
        }

        try {
            $this->handleUpdate($update);
        } catch (\Throwable $e) {
            error_log("Bot Webhook Exception: " . $e->getMessage());
        }

        echo json_encode(['status' => 'ok']);
    }
}

function handleRestApi(?string $apiBase = null): void
{
    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    }

    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
        if (!headers_sent()) {
            http_response_code(200);
        }
        exit;
    }

    $sendJson = function (array $data, int $statusCode = 200): void {
        if (!headers_sent()) {
            http_response_code($statusCode);
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    };

    $checker = new PasswordChecker();

    $action = (string)($_GET['action'] ?? 'check');
    $rawInput = file_get_contents('php://input');
    $jsonParams = !empty($rawInput) ? json_decode($rawInput, true) : [];

    if (is_array($jsonParams) && isset($jsonParams['action'])) {
        $action = (string)$jsonParams['action'];
    }

    if ($apiBase === null) {
        $apiBase = buildBaseUrl() . '/bot.php';
    }

    $validActions = ['check', 'docs', 'generate', 'batch_generate', 'hash', 'verify_hash', 'leak'];
    if (!in_array($action, $validActions, true)) {
        $sendJson([
            'status'            => 'error',
            'message'           => "Noma'lum amal: '{$action}'. Ruxsat etilgan amallar: " . implode(', ', $validActions),
            'documentation_url' => $apiBase . '?action=docs',
        ], 400);
    }

    if ($action === 'docs') {
        $sendJson([
            'status'    => 'success',
            'action'    => 'docs',
            'api_name'  => 'Offline Password Evaluation & Security REST API',
            'version'   => '2.1.0',
            'endpoints' => [
                [
                    'action'      => 'check',
                    'description' => 'Parol kuchi, entropiya, bruteforce vaqti, tarkibi, zaiflik va offline sizdirilganlik tahlili',
                    'method'      => 'GET | POST',
                    'params'      => ['password' => 'string (required)'],
                    'example'     => $apiBase . '?password=MySecretPassword123!@#'
                ],
                [
                    'action'      => 'generate',
                    'description' => 'Ultra-kuchli tasodifiy parol, passphrase yoki PIN yaratish',
                    'method'      => 'GET | POST',
                    'params'      => ['length' => 'int (6-128, default 16)', 'type' => 'password|passphrase|pin'],
                    'example'     => $apiBase . '?action=generate&length=16&type=password'
                ],
                [
                    'action'      => 'batch_generate',
                    'description' => 'Bir nechta kuchli parollarni ommaviy yaratish',
                    'method'      => 'GET | POST',
                    'params'      => ['count' => 'int (1-20, default 5)', 'length' => 'int (6-128, default 16)'],
                    'example'     => $apiBase . '?action=batch_generate&count=5&length=16'
                ],
                [
                    'action'      => 'hash',
                    'description' => 'Parol heshlarini generatsiya qilish (Bcrypt, Argon2id, SHA256, SHA512, MD5)',
                    'method'      => 'GET | POST',
                    'params'      => ['password' => 'string (required)'],
                    'example'     => $apiBase . '?action=hash&password=MySecretPassword123!@#'
                ],
                [
                    'action'       => 'verify_hash',
                    'description'  => 'Parol berilgan hesh kodga mos kelishini tekshirish',
                    'method'       => 'POST',
                    'params'       => ['password' => 'string (required)', 'hash' => 'string (required)'],
                    'example_body' => ['action' => 'verify_hash', 'password' => '123456', 'hash' => '$2y$10$...']
                ],
                [
                    'action'      => 'leak',
                    'description' => 'Offline K-Anonymity (Pwned) sizdirilgan parollar tekshiruvi',
                    'method'      => 'GET | POST',
                    'params'      => ['password' => 'string (required)'],
                    'example'     => $apiBase . '?action=leak&password=123456'
                ]
            ]
        ]);
    }

    if ($action === 'generate') {
        $length = (int)($_GET['length'] ?? $jsonParams['length'] ?? 16);
        $type   = strtolower((string)($_GET['type'] ?? $jsonParams['type'] ?? 'password'));
        if ($length < 6 || $length > 128) {
            $length = 16;
        }

        switch ($type) {
            case 'passphrase':
                $primaryResult = $checker->generatePassphrase(max(3, min((int)round($length / 4), 8)));
                break;
            case 'pin':
                $primaryResult = $checker->generatePin(max(4, min($length, 12)));
                break;
            default:
                $primaryResult = $checker->generatePassword($length);
                break;
        }

        $sendJson([
            'status' => 'success',
            'action' => 'generate',
            'type'   => $type,
            'result' => $primaryResult,
            'data'   => [
                'generated_password' => $primaryResult,
                'password_12'        => $checker->generatePassword(12),
                'password_16'        => $checker->generatePassword(16),
                'password_20'        => $checker->generatePassword(20),
                'passphrase'         => $checker->generatePassphrase(4),
                'pin_6'              => $checker->generatePin(6)
            ]
        ]);
    }

    if ($action === 'batch_generate') {
        $count = (int)($_GET['count'] ?? $jsonParams['count'] ?? 5);
        $length = (int)($_GET['length'] ?? $jsonParams['length'] ?? 16);
        $count = max(1, min($count, 20));
        $length = max(6, min($length, 128));
        $passwords = $checker->generateBatchPasswords($count, $length);

        $sendJson([
            'status' => 'success',
            'action' => 'batch_generate',
            'count'  => count($passwords),
            'data'   => [
                'passwords' => $passwords
            ]
        ]);
    }

    $password = (string)($_GET['password'] ?? (is_array($jsonParams) ? ($jsonParams['password'] ?? '') : ''));

    if ($action === 'hash') {
        if ($password === '') {
            $sendJson([
                'status'  => 'error',
                'message' => 'Parol ko\'rsatilmadi ("password" parametrini bering).'
            ], 400);
        }

        $sendJson([
            'status' => 'success',
            'action' => 'hash',
            'data'   => $checker->generateHashes($password)
        ]);
    }

    if ($action === 'verify_hash') {
        $hash     = (string)($_GET['hash'] ?? $jsonParams['hash'] ?? '');
        if ($password === '' || $hash === '') {
            $sendJson([
                'status'  => 'error',
                'message' => '"password" va "hash" parametrlarini berishingiz shart.'
            ], 400);
        }

        $sendJson([
            'status' => 'success',
            'action' => 'verify_hash',
            'data'   => $checker->verifyHash($password, $hash)
        ]);
    }

    if ($action === 'leak') {
        if ($password === '') {
            $sendJson([
                'status'  => 'error',
                'message' => 'Parol ko\'rsatilmadi ("password" parametrini bering).'
            ], 400);
        }

        $sendJson([
            'status' => 'success',
            'action' => 'leak',
            'data'   => $checker->checkLocalLeakKAnonymity($password)
        ]);
    }

    if ($password === '') {
        $sendJson([
            'status'            => 'error',
            'message'           => 'Parol ko\'rsatilmadi. GET yoki POST so\'rovida "password" parametrini bering.',
            'documentation_url' => $apiBase . '?action=docs',
            'endpoints'         => [
                'check'    => $apiBase . '?password=YourPassword123!@#',
                'generate' => $apiBase . '?action=generate&length=16',
                'batch'    => $apiBase . '?action=batch_generate&count=5',
                'hash'     => $apiBase . '?action=hash&password=YourPassword123!@#',
                'leak'     => $apiBase . '?password=123456&action=leak',
                'docs'     => $apiBase . '?action=docs'
            ]
        ], 400);
    }

    $validation = $checker->validateInput($password);
    if (!$validation['valid']) {
        $sendJson([
            'status'  => 'error',
            'message' => strip_tags($validation['reason'])
        ], 400);
    }

    [$strength, $tips] = $checker->evaluatePassword($password);
    $crackTime   = $checker->estimateCrackTime($password);
    $strengthBar = $checker->getStrengthBar($password);
    $entropy     = $checker->calculateEntropy($password);
    $weakness    = $checker->checkLocalWeakDictionary($password);
    $leakCheck   = $checker->checkLocalLeakKAnonymity($password);
    $comp        = $checker->analyzeComposition($password);
    $nist        = $checker->evaluateNistGrade($password, $entropy, $weakness['is_weak'], $leakCheck['is_breached']);
    $meter       = $checker->getAdvancedStrengthMeter($entropy);

    $sendJson([
        'status' => 'success',
        'action' => 'check',
        'data'   => [
            'password_length'   => mb_strlen($password, 'UTF-8'),
            'strength_result'   => $strength,
            'strength_bar'      => $strengthBar,
            'strength_meter'    => $meter,
            'nist_grade'        => $nist,
            'entropy_bits'      => $entropy,
            'crack_time'        => $crackTime,
            'composition'       => $comp,
            'weakness_analysis' => $weakness,
            'leak_analysis'     => $leakCheck,
            'tips'              => $tips,
        ]
    ]);
}

$isDirectRun = isset($_SERVER['SCRIPT_FILENAME']) && (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? ''));
if ($isDirectRun) {
    if (php_sapi_name() === 'cli') {
        global $argv;
        $bot = new TelegramBot(BOT_TOKEN);
        $me  = $bot->getMe();
        $botTitle = (string)($me['first_name'] ?? 'Pass Checker Telegram Bot');
        $botUser  = !empty($me['username']) ? " (@" . $me['username'] . ")" : '';

        $action = $argv[1] ?? '--help';

        if ($action === '--set-webhook') {
            $url = $argv[2] ?? (buildBaseUrl() . '/bot.php');
            echo "🔄 Webhook o'rnatilmoqda: {$url}\n";
            $res = $bot->setWebhook($url);
            echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
            exit(0);
        }

        if ($action === '--delete-webhook') {
            echo "🔄 Webhook o'chirilmoqda...\n";
            $res = $bot->deleteWebhook(true);
            echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
            exit(0);
        }

        if ($action === '--info' || $action === '--webhook-info') {
            $res = $bot->request('getWebhookInfo');
            echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
            exit(0);
        }

        echo "====================================================\n";
        echo "🚀 {$botTitle}{$botUser} (100% Webhook Rejimi)\n";
        echo "====================================================\n";
        echo "ℹ️ Ushbu bot faqat Webhook orqali ishlaydi (Long polling o'chirilgan).\n\n";
        echo "CLI Buyruqlar:\n";
        echo "  php bot.php --set-webhook [url]   Webhook o'rnatish\n";
        echo "  php bot.php --info                Webhook holatini ko'rish\n";
        echo "  php bot.php --delete-webhook      Webhookni o'chirish\n\n";
        echo "Brauzer/Hosting orqali:\n";
        echo "  https://domain.com/bot.php?set_webhook=1\n";
        echo "  https://domain.com/bot.php?webhook_info=1\n";
        echo "  https://domain.com/bot.php?delete_webhook=1\n";
        echo "====================================================\n";
        exit(0);
    }

    if (isset($_GET['set_webhook'])) {
        $customUrl = is_string($_GET['set_webhook']) && filter_var($_GET['set_webhook'], FILTER_VALIDATE_URL)
            ? $_GET['set_webhook']
            : (buildBaseUrl() . '/bot.php');

        $bot = new TelegramBot(BOT_TOKEN);
        $res = $bot->setWebhook($customUrl);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'status'            => 'success',
            'message'           => 'Webhook URL o\'rnatildi',
            'webhook_url'       => $customUrl,
            'telegram_response' => $res
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    if (isset($_GET['webhook_info'])) {
        $bot = new TelegramBot(BOT_TOKEN);
        $res = $bot->request('getWebhookInfo');
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    if (isset($_GET['delete_webhook'])) {
        $bot = new TelegramBot(BOT_TOKEN);
        $res = $bot->deleteWebhook(true);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    $rawInput = file_get_contents('php://input');
    $jsonParams = !empty($rawInput) ? json_decode($rawInput, true) : [];

    $isApiRequest = isset($_GET['action'])
        || (isset($_GET['password']) && !isset($_GET['set_webhook']))
        || (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS')
        || (is_array($jsonParams) && (isset($jsonParams['action']) || isset($jsonParams['password'])) && !isset($jsonParams['update_id']));

    if ($isApiRequest) {
        handleRestApi(buildBaseUrl() . '/bot.php');
        exit;
    }

    $app = new BotApplication();
    $app->handleWebhook();
}
