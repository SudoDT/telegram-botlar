<?php
define('BOT_TOKEN', 'BOT_TOKENI'); //Bot tokeni yoziladi
define('YOUTUBE_API_KEY', 'PASTE_YOUR_GOOGLE_API_KEY_HERE');
define('TELEGRAM_API', 'https://api.telegram.org/bot' . BOT_TOKEN . '/');
define('WEBHOOK_URL', 'https://example.com/YouTubeVideo.php');
define('RATE_LIMIT_FILE', 'rate_limit.txt');
define('RATE_LIMIT_REQUESTS', 100);
define('RATE_LIMIT_WINDOW', 3600);
define('BLOCKED_USERS_FILE', 'blocked_users.txt');
define('ADMINS', ['7497765846', '7497765846']); //Admin id yoziladi

$update = json_decode(file_get_contents('php://input'), true);
$chatId = $update['message']['chat']['id'] ?? null;
$text = $update['message']['text'] ?? null;

function logError($message, $details = '') {
    $logFile = 'error_log.txt';
    $logMessage = date('Y-m-d H:i:s') . " - $message - $details\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

function isAdmin($chatId) {
    $isAdmin = in_array((string)$chatId, ADMINS);
    if (!$isAdmin) {
        logError("Admin huquqlari tekshiruvi muvaffaqiyatsiz: chat_id=$chatId");
    }
    return $isAdmin;
}

function isBlocked($chatId) {
    $blockedUsers = file_exists(BLOCKED_USERS_FILE) ? json_decode(file_get_contents(BLOCKED_USERS_FILE), true) : [];
    return in_array((string)$chatId, $blockedUsers);
}

function banUser($chatId, $targetId) {
    $blockedUsers = file_exists(BLOCKED_USERS_FILE) ? json_decode(file_get_contents(BLOCKED_USERS_FILE), true) : [];
    if (!in_array((string)$targetId, $blockedUsers)) {
        $blockedUsers[] = (string)$targetId;
        file_put_contents(BLOCKED_USERS_FILE, json_encode($blockedUsers));
        sendMessageWithKeyboard($chatId, "⚠️ Foydalanuvchi $targetId bloklandi.", [['🔄 Asosiy menyuga qaytish']]);
    } else {
        sendMessageWithKeyboard($chatId, "⚠️ Foydalanuvchi $targetId allaqachon bloklangan.", [['🔄 Asosiy menyuga qaytish']]);
    }
}

function unbanUser($chatId, $targetId) {
    $blockedUsers = file_exists(BLOCKED_USERS_FILE) ? json_decode(file_get_contents(BLOCKED_USERS_FILE), true) : [];
    if (($key = array_search((string)$targetId, $blockedUsers)) !== false) {
        unset($blockedUsers[$key]);
        file_put_contents(BLOCKED_USERS_FILE, json_encode(array_values($blockedUsers)));
        sendMessageWithKeyboard($chatId, "⚠️ Foydalanuvchi $targetId blokdan chiqarildi.", [['🔄 Asosiy menyuga qaytish']]);
    } else {
        sendMessageWithKeyboard($chatId, "⚠️ Foydalanuvchi $targetId bloklangan emas.", [['🔄 Asosiy menyuga qaytish']]);
    }
}

function getStats($chatId) {
    $rateLimitData = file_exists(RATE_LIMIT_FILE) ? json_decode(file_get_contents(RATE_LIMIT_FILE), true) : [];
    $blockedUsers = file_exists(BLOCKED_USERS_FILE) ? json_decode(file_get_contents(BLOCKED_USERS_FILE), true) : [];
    $totalUsers = count($rateLimitData);
    $totalRequests = array_sum(array_column($rateLimitData, 'count'));
    $blockedCount = count($blockedUsers);
    
    $message = "🤖 <b>Bot statistikasi</b>\n";
    $message .= "👤 Umumiy foydalanuvchilar: $totalUsers\n";
    $message .= "⚙️ Umumiy so‘rovlar: $totalRequests\n";
    $message .= "❌ Bloklangan foydalanuvchilar: $blockedCount\n";
    sendMessageWithKeyboard($chatId, $message, [['🔄 Asosiy menyuga qaytish']]);
}

function showAdminPanel($chatId) {
    $message = "😉 <b>Boshqaruv panelga xush kelibsiz!</b>\nIltimos, bo‘limni tanlang:";
    $keyboard = [
        ['⚙️Foydalanuvchini  boshqarish', '📊 Statistika'],
        ['🔄 Asosiy menyuga qaytish']
    ];
    sendMessageWithKeyboard($chatId, $message, $keyboard);
    logError("Boshqaruv panel ko‘rsatildi: chat_id=$chatId");
}

function showUserManagement($chatId) {
    $message = "⚠️ <b>Foydalanuvchini boshqarish</b>\nIltimos, buyruq yuboring yoki bo‘limni tanlang:\n/ban <chat_id> - Foydalanuvchini bloklash\n/unban <chat_id> - Foydalanuvchini blokdan chiqarish";
    $keyboard = [
        ['✅ Foydalanuvchini bloklash', '❌ Foydalanuvchini blokdan chiqarish'],
        ['🔄 Asosiy menyuga qaytish']
    ];
    sendMessageWithKeyboard($chatId, $message, $keyboard);
    logError("Foydalanuvchini boshqarish menyusi ko‘rsatildi: chat_id=$chatId");
}

function sendMessageWithKeyboard($chatId, $text, $keyboard) {
    $url = TELEGRAM_API . 'sendMessage';
    $replyMarkup = [
        'keyboard' => $keyboard,
        'resize_keyboard' => true,
        'one_time_keyboard' => true
    ];
    $data = [
        'chat_id' => $chatId,
        'text' => $text,
        'parse_mode' => 'HTML',
        'reply_markup' => json_encode($replyMarkup)
    ];
    $options = [
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json\r\n",
            'content' => json_encode($data)
        ]
    ];
    $context = stream_context_create($options);
    $response = file_get_contents($url, false, $context);
    if ($response === false) {
        logError("Telegram sendMessageWithKeyboard xatosi: chat_id=$chatId", "HTTP javobi: " . print_r($http_response_header, true));
    }
}

function sendMessage($chatId, $text, $removeKeyboard = false) {
    $url = TELEGRAM_API . 'sendMessage';
    $data = [
        'chat_id' => $chatId,
        'text' => $text,
        'parse_mode' => 'HTML'
    ];
    if ($removeKeyboard) {
        $data['reply_markup'] = json_encode(['remove_keyboard' => true]);
    }
    $options = [
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json\r\n",
            'content' => json_encode($data)
        ]
    ];
    $context = stream_context_create($options);
    $response = file_get_contents($url, false, $context);
    if ($response === false) {
        logError("Telegram sendMessage xatosi: chat_id=$chatId", "HTTP javobi: " . print_r($http_response_header, true));
    }
}

function sendPhoto($chatId, $photoUrl, $caption) {
    $url = TELEGRAM_API . 'sendPhoto';
    $data = [
        'chat_id' => $chatId,
        'photo' => $photoUrl,
        'caption' => $caption,
        'parse_mode' => 'HTML',
        'reply_markup' => json_encode(['remove_keyboard' => true])
    ];
    $options = [
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json\r\n",
            'content' => json_encode($data)
        ]
    ];
    $context = stream_context_create($options);
    $response = file_get_contents($url, false, $context);
    if ($response === false) {
        logError("Telegram sendPhoto xatosi: $photoUrl", "HTTP javobi: " . print_r($http_response_header, true));
        sendMessage($chatId, $caption, true);
    }
}

function validateUrl($url) {
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }
    $allowedDomains = ['youtube.com', 'youtu.be'];
    $host = parse_url($url, PHP_URL_HOST);
    return in_array($host, $allowedDomains) || in_array(str_replace('www.', '', $host), $allowedDomains);
}

function getYouTubeVideoId($url) {
    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $url, $match)) {
        return $match[1];
    }
    return false;
}

function isValidImageUrl($url) {
    $headers = @get_headers($url);
    return $headers && strpos($headers[0], '200') !== false;
}

function parseDuration($isoDuration) {
    $interval = new DateInterval($isoDuration);
    $seconds = $interval->s + ($interval->i * 60) + ($interval->h * 3600) + ($interval->d * 86400);
    return sprintf("%02d:%02d:%02d", intdiv($seconds, 3600), intdiv($seconds % 3600, 60), $seconds % 60);
}

function checkRateLimit($chatId) {
    $currentTime = time();
    $data = file_exists(RATE_LIMIT_FILE) ? json_decode(file_get_contents(RATE_LIMIT_FILE), true) : [];
    
    if (isset($data[$chatId]) && $data[$chatId]['time'] > $currentTime - RATE_LIMIT_WINDOW) {
        if ($data[$chatId]['count'] >= RATE_LIMIT_REQUESTS) {
            sendMessage($chatId, "⚠️ So‘rovlar soni chegarasi oshdi. Iltimos, keyinroq urinib ko‘ring.", true);
            logError("Rate limit oshdi: chat_id=$chatId");
            exit;
        }
        $data[$chatId]['count']++;
    } else {
        $data[$chatId] = ['count' => 1, 'time' => $currentTime];
    }

    file_put_contents(RATE_LIMIT_FILE, json_encode($data));
}

if ($chatId === null || $text === null) {
    logError("Chat ID yoki matn topilmadi", json_encode($update));
    exit;
}

if (isBlocked($chatId)) {
    sendMessage($chatId, "⚠️ Siz bloklangansiz. Admin bilan bog‘laning.", true);
    exit;
}

if ($text === '/start') {
    sendMessage($chatId, "👋 Assalomu alaykum! YouTube URL yuboring, men sizga video ma'lumotlarini (sarlavha, muallif, tavsif, layklar, ulashishlar, fikrlar, yuklash vaqti, davomiylik, til) qaytaraman.", true);
    exit;
} elseif ($text === '/help') {
    sendMessage($chatId, "🔍 YouTube URL’larini yuboring. Masalan:\nhttps://www.youtube.com/watch?v=example\nhttps://youtu.be/example", true);
    exit;
} elseif ($text === '/admin' && isAdmin($chatId)) {
    showAdminPanel($chatId);
    exit;
} elseif ($text === '/admin') {
    sendMessage($chatId, "❌ Sizda admin huquqlari yo‘q.", true);
    exit;
} elseif ($text === '⚙️ Foydalanuvchini boshqarish' && isAdmin($chatId)) {
    showUserManagement($chatId);
    exit;
} elseif ($text === '📊 Statistika' && isAdmin($chatId)) {
    getStats($chatId);
    exit;
} elseif ($text === '🔄 Asosiy menyuga qaytish' && isAdmin($chatId)) {
    showAdminPanel($chatId);
    exit;
} elseif ($text === '✅ Foydalanuvchini bloklash' && isAdmin($chatId)) {
    sendMessageWithKeyboard($chatId, "⚠️ Iltimos, bloklash uchun foydalanuvchi ID’sini yuboring: /ban <chat_id>", [['🔄 Asosiy menyuga qaytish']]);
    exit;
} elseif ($text === '✅ Foydalanuvchini blokdan chiqarish' && isAdmin($chatId)) {
    sendMessageWithKeyboard($chatId, "⚠️ Iltimos, blokdan chiqarish uchun foydalanuvchi ID’sini yuboring: /unban <chat_id>", [['🔄 Asosiy menyuga qaytish']]);
    exit;
} elseif (preg_match('/^\/ban\s+(\d+)/', $text, $matches) && isAdmin($chatId)) {
    banUser($chatId, $matches[1]);
    exit;
} elseif (preg_match('/^\/unban\s+(\d+)/', $text, $matches) && isAdmin($chatId)) {
    unbanUser($chatId, $matches[1]);
    exit;
} elseif ($text === '/stats' && isAdmin($chatId)) {
    getStats($chatId);
    exit;
} elseif (strpos($text, '/ban') === 0 || strpos($text, '/unban') === 0 || $text === '/stats' || in_array($text, ['⚙️ ️Foydalanuvchini boshqarish', '📊 Statistika', '🔄 Asosiy menyuga qaytish', '✅ Foydalanuvchini bloklash', '❌ Foydalanuvchini blokdan chiqarish'])) {
    sendMessage($chatId, "Sizda admin huquqlari yo‘q.", true);
    exit;
}

checkRateLimit($chatId);

if (!validateUrl($text)) {
    sendMessage($chatId, "❌ Iltimos, faqat YouTube URL yuboring.", true);
    exit;
}

$opts = [
    'http' => ['method' => 'GET', 'header' => "User-Agent: Mozilla/5.0\r\nAccept: application/json\r\n"],
    'ssl' => ['verify_peer' => true, 'verify_peer_name' => true]
];
$context = stream_context_create($opts);

if (strpos($text, 'youtube.com') !== false || strpos($text, 'youtu.be') !== false) {
    $videoId = getYouTubeVideoId($text);
    if ($videoId) {
        $api = "https://www.googleapis.com/youtube/v3/videos?part=snippet,statistics,contentDetails&id=$videoId&key=" . YOUTUBE_API_KEY;
        $json = @file_get_contents($api, false, $context);
        if ($json) {
            $data = json_decode($json, true);
            if (!empty($data['items'])) {
                $snippet = $data['items'][0]['snippet'];
                $statistics = $data['items'][0]['statistics'];
                $contentDetails = $data['items'][0]['contentDetails'];
                
                $language = $snippet['defaultAudioLanguage'] ?? $snippet['defaultLanguage'] ?? 'Aniqlanmadi';
                
                $result = [
                    'platform'      => 'youtube',
                    'title'         => $snippet['title'] ?? 'Noma’lum',
                    'thumbnail'     => $snippet['thumbnails']['high']['url'] ?? $snippet['thumbnails']['medium']['url'] ?? $snippet['thumbnails']['default']['url'] ?? null,
                    'author'        => $snippet['channelTitle'] ?? 'Noma’lum',
                    'description'   => $snippet['description'] ?? 'Tavsif yo‘q',
                    'likes'         => $statistics['likeCount'] ?? '0',
                    'shares'        => $statistics['shareCount'] ?? '0',
                    'comments'      => $statistics['commentCount'] ?? '0',
                    'upload_time'   => $snippet['publishedAt'] ?? 'Noma’lum',
                    'duration'      => parseDuration($contentDetails['duration'] ?? 'PT0S'),
                    'language'      => $language,
                    'url'           => $text
                ];
                
                $caption = "🎥 <b>YouTube Video</b>\n";
                $caption .= "📝 <b>Sarlavha:</b> {$result['title']}\n";
                $caption .= "👤 <b>Muallif:</b> {$result['author']}\n";
                $caption .= "📩 <b>Tavsif:</b> " . (strlen($result['description']) > 200 ? substr($result['description'], 0, 197) . '...' : $result['description']) . "\n";
                $caption .= "♥️ <b>Layklar:</b> {$result['likes']}\n";
                $caption .= "🌐 <b>Ulashishlar:</b> {$result['shares']}\n";
                $caption .= "🤔 <b>Fikrlar:</b> {$result['comments']}\n";
                $caption .= "📥<b>Yuklangan vaqt:</b> {$result['upload_time']}\n";
                $caption .= "📊 <b>Davomiylik:</b> {$result['duration']}\n";
                $caption .= "🔎 <b>Til:</b> {$result['language']}\n";
                $caption .= "<a href='{$result['url']}'>Video link</a>";
                
                if ($result['thumbnail'] && isValidImageUrl($result['thumbnail'])) {
                    sendPhoto($chatId, $result['thumbnail'], $caption);
                } else {
                    logError("YouTube thumbnail xatosi: $text", "Thumbnail URL: {$result['thumbnail']}");
                    sendMessage($chatId, $caption, true);
                }
            } else {
                logError("YouTube video topilmadi: $text", "Video ID: $videoId");
                sendMessage($chatId, "YouTube video topilmadi.", true);
            }
        } else {
            logError("YouTube API xatosi: $text", "HTTP javobi: " . print_r($http_response_header, true));
            sendMessage($chatId, "YouTube ma'lumotlarini olishda xato yuz berdi.", true);
        }
    } else {
        sendMessage($chatId, "❌ Noto‘g‘ri YouTube URL formati.", true);
    }
} else {
    sendMessage($chatId, "❌ Noto‘g‘ri URL formati. Faqat YouTube URL’lar qo‘llab-quvvatlanadi.", true);
}
?>