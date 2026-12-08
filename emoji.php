<?php
// Ushbu kod @education_coders kanali tomonidan tarqatilgan.
date_default_timezone_set('Asia/Tashkent');

define('API_KEY', 'BOT_TOKENI_YOZILADI');
define('ADMIN_ID', ADMIN_ID_YOZILADI);

function bot($method, $datas = []) {
    if (in_array($method, ['sendMessage', 'editMessageText', 'editMessageCaption'])) {
        if (!isset($datas['disable_web_page_preview'])) {
            $datas['disable_web_page_preview'] = true;
        }
        if (!isset($datas['link_preview_options'])) {
            $datas['link_preview_options'] = json_encode(['is_disabled' => true]);
        }
    }
    $url = "https://api.telegram.org/bot" . API_KEY . "/" . $method;
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => $datas,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_TIMEOUT => 45
    ]);
    $res = curl_exec($ch);
    curl_close($ch);
    return json_decode($res);
}

function getTelegramFileContent($file_path) {
    $url = "https://api.telegram.org/file/bot" . API_KEY . "/" . $file_path;
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_TIMEOUT => 25
    ]);
    $res = curl_exec($ch);
    curl_close($ch);
    return $res;
}

function getBotUsername() {
    static $username = null;
    if ($username === null) {
        $res = bot('getMe');
        $username = ($res && isset($res->ok) && $res->ok && !empty($res->result->username)) ? $res->result->username : '';
    }
    return $username;
}

// Ushbu kod @education_coders kanali tomonidan tarqatilgan.
$db = new SQLite3(__DIR__ . '/bot.db');
$db->busyTimeout(5000);


$db->exec("CREATE TABLE IF NOT EXISTS users (
    user_id INTEGER PRIMARY KEY,
    first_name TEXT,
    username TEXT,
    step TEXT DEFAULT 'none',
    created_at TEXT,
    last_active TEXT
)");
$db->exec("CREATE TABLE IF NOT EXISTS pack_sessions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    packs_json TEXT,
    orig_text TEXT,
    custom_ids_json TEXT,
    created_at TEXT
)");

$db->exec("CREATE TABLE IF NOT EXISTS banned_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    item_type TEXT DEFAULT 'pack',
    item_value TEXT UNIQUE,
    created_at TEXT
)");

$db->exec("CREATE TABLE IF NOT EXISTS analytics_packs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pack_name TEXT UNIQUE,
    emoji_count INTEGER DEFAULT 0,
    analysis_count INTEGER DEFAULT 1,
    updated_at TEXT
)");

$db->exec("CREATE TABLE IF NOT EXISTS bot_settings (
    key TEXT PRIMARY KEY,
    value TEXT
)");

$db->exec("CREATE TABLE IF NOT EXISTS broadcast_states (
    chat_id INTEGER PRIMARY KEY,
    status TEXT NOT NULL,
    data TEXT NOT NULL DEFAULT '{}'
)");

function saveBroadcastState(int $chatId, string $status, array $data = []): void {
    global $db;
    $stmt = $db->prepare("INSERT OR REPLACE INTO broadcast_states (chat_id, status, data) VALUES (:cid, :st, :dt)");
    $stmt->bindValue(':cid', $chatId, SQLITE3_INTEGER);
    $stmt->bindValue(':st', $status, SQLITE3_TEXT);
    $stmt->bindValue(':dt', json_encode($data, JSON_UNESCAPED_UNICODE), SQLITE3_TEXT);
    $stmt->execute();
}

function getBroadcastState(int $chatId): array {
    global $db;
    $stmt = $db->prepare("SELECT status, data FROM broadcast_states WHERE chat_id = :cid");
    $stmt->bindValue(':cid', $chatId, SQLITE3_INTEGER);
    $row = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
    if (!$row) return ['status' => null, 'data' => []];
    return ['status' => $row['status'], 'data' => json_decode((string)$row['data'], true) ?: []];
}

function clearBroadcastState(int $chatId): void {
    global $db;
    $stmt = $db->prepare("DELETE FROM broadcast_states WHERE chat_id = :cid");
    $stmt->bindValue(':cid', $chatId, SQLITE3_INTEGER);
    $stmt->execute();
}

function parseBroadcastKeyboard(?string $text): ?array {
    if (empty($text)) return null;
    $keyboard = [];
    
    $lines = explode("\n", trim($text));
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') continue;

        $row = [];

        if (preg_match_all("|\[(.*)\]|U", $line, $matches)) {
            foreach ($matches[1] as $btnStr) {
                $parts = explode("+", $btnStr, 2);
                if (count($parts) === 2) {
                    $bText = trim($parts[0]);
                    $bUrl  = trim($parts[1]);
                    if ($bText !== '' && $bUrl !== '') {
                        $row[] = ['text' => $bText, 'url' => $bUrl];
                    }
                }
            }
        } else {
            $buttons = explode("|", $line);
            foreach ($buttons as $btn) {
                $parts = explode("=", $btn, 2);
                if (count($parts) === 2) {
                    $bText = trim($parts[0]);
                    $bUrl  = trim($parts[1]);
                    if ($bText !== '' && $bUrl !== '') {
                        $row[] = ['text' => $bText, 'url' => $bUrl];
                    }
                }
            }
        }

        if (!empty($row)) {
            $keyboard[] = $row;
        }
    }

    return !empty($keyboard) ? ['inline_keyboard' => $keyboard] : null;
}

function sendBroadcastPayload(int $targetId, array $data, $replyMarkup = null) {
    $caption = $data['bc_text'] ?? null;
    $markup  = $replyMarkup ? (is_array($replyMarkup) ? json_encode($replyMarkup) : $replyMarkup) : null;

    $params = ['chat_id' => $targetId, 'parse_mode' => 'HTML'];
    if ($markup) {
        $params['reply_markup'] = $markup;
    }

    if (!empty($data['bc_photo'])) {
        $params['photo']   = $data['bc_photo'];
        if ($caption !== null) $params['caption'] = $caption;
        return bot('sendPhoto', $params);
    } elseif (!empty($data['bc_video'])) {
        $params['video']   = $data['bc_video'];
        if ($caption !== null) $params['caption'] = $caption;
        return bot('sendVideo', $params);
    } elseif (!empty($data['bc_doc'])) {
        $params['document'] = $data['bc_doc'];
        if ($caption !== null) $params['caption'] = $caption;
        return bot('sendDocument', $params);
    } elseif (!empty($data['bc_gif'])) {
        $params['animation'] = $data['bc_gif'];
        if ($caption !== null) $params['caption'] = $caption;
        return bot('sendAnimation', $params);
    } elseif (!empty($data['bc_audio'])) {
        $params['audio']   = $data['bc_audio'];
        if ($caption !== null) $params['caption'] = $caption;
        return bot('sendAudio', $params);
    } elseif (!empty($data['bc_voice'])) {
        $params['voice']   = $data['bc_voice'];
        if ($caption !== null) $params['caption'] = $caption;
        return bot('sendVoice', $params);
    } else {
        $params['text'] = $caption ?? " (Bo'sh xabar)";
        return bot('sendMessage', $params);
    }
}

function runDirectBroadcastProcess($adminCid, array $postData, ?string $rawButtons) {
    global $db;
    $replyMarkup = parseBroadcastKeyboard($rawButtons);

    $status_msg = bot('sendMessage', [
        'chat_id' => $adminCid,
        'text' => "🚀 <b>Xabar barcha foydalanuvchilarga yuborilmoqda...</b>\n\n<i>Iltimos kuting, jarayon bajarilmoqda...</i>",
        'parse_mode' => 'HTML'
    ]);
    $status_mid = $status_msg->result->message_id ?? null;

    $users_res = $db->query("SELECT user_id FROM users");
    $success = 0;
    $fail = 0;

    while ($row = $users_res->fetchArray(SQLITE3_ASSOC)) {
        $targetUid = intval($row['user_id']);
        try {
            $res = sendBroadcastPayload($targetUid, $postData, $replyMarkup);
            if ($res && isset($res->ok) && $res->ok === true) {
                $success++;
            } else {
                $fail++;
            }
        } catch (Throwable $e) {
            $fail++;
        }
        usleep(35000);
    }

    if ($status_mid) {
        bot('deleteMessage', ['chat_id' => $adminCid, 'message_id' => $status_mid]);
    }

    bot('sendMessage', [
        'chat_id' => $adminCid,
        'text' => "🚀 <b>Xabar yuborish muvaffaqiyatli yakunlandi!</b>\n\n✅ Muvaffaqiyatli yetib bordi: <b>{$success}</b> ta\n❌ Yetib bormadi (bloklagan): <b>{$fail}</b> ta",
        'parse_mode' => 'HTML',
        'reply_markup' => renderAdminMainKeyboard()
    ]);
}

function getSetting($key, $default = '') {
    global $db;
    $stmt = $db->prepare("SELECT value FROM bot_settings WHERE key = :key");
    $stmt->bindValue(':key', $key, SQLITE3_TEXT);
    $res = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
    return $res ? $res['value'] : $default;
}

function setSetting($key, $value) {
    global $db;
    $stmt = $db->prepare("INSERT OR REPLACE INTO bot_settings (key, value) VALUES (:key, :val)");
    $stmt->bindValue(':key', $key, SQLITE3_TEXT);
    $stmt->bindValue(':val', strval($value), SQLITE3_TEXT);
    return $stmt->execute();
}

function isMaintenanceMode() {
    return getSetting('maintenance_mode', '0') === '1';
}

function toggleMaintenanceMode() {
    $current = isMaintenanceMode();
    $new = $current ? '0' : '1';
    setSetting('maintenance_mode', $new);
    return $new === '1';
}

class SimpleZip {
    private $files = [];
    
    public function addFile($filename, $data) {
        $this->files[] = [
            'name' => str_replace('\\', '/', $filename),
            'data' => $data,
            'crc32' => crc32($data),
            'size' => strlen($data)
        ];
    }
    
    public function getZipData() {
        $data = '';
        $cd = '';
        $offset = 0;
        
        foreach ($this->files as $file) {
            $nameLen = strlen($file['name']);
            $size = $file['size'];
            $crc = $file['crc32'];
            
            $header = "\x50\x4b\x03\x04\x14\x00\x00\x00\x00\x00\x00\x00\x00\x00" .
                      pack('V', $crc) . pack('V', $size) . pack('V', $size) .
                      pack('v', $nameLen) . "\x00\x00" . $file['name'];
            
            $data .= $header . $file['data'];
            
            $cdRecord = "\x50\x4b\x01\x02\x14\x00\x14\x00\x00\x00\x00\x00\x00\x00\x00\x00" .
                        pack('V', $crc) . pack('V', $size) . pack('V', $size) .
                        pack('v', $nameLen) . "\x00\x00\x00\x00\x00\x00\x00\x00\x20\x00\x00\x00" .
                        pack('V', $offset) . $file['name'];
            
            $cd .= $cdRecord;
            $offset += strlen($header) + $size;
        }
        
        $eocd = "\x50\x4b\x05\x06\x00\x00\x00\x00" .
                pack('v', count($this->files)) . pack('v', count($this->files)) .
                pack('V', strlen($cd)) . pack('V', $offset) . "\x00\x00";
                
        return $data . $cd . $eocd;
    }
}

// Ushbu kod @education_coders kanali tomonidan tarqatilgan.
function saveUser($user_id, $first_name, $username) {
    global $db;
    $now = date('Y-m-d H:i:s');
    $stmt = $db->prepare("INSERT INTO users (user_id, first_name, username, created_at, last_active) 
                          VALUES (:id, :fn, :un, :now, :now) 
                          ON CONFLICT(user_id) DO UPDATE SET 
                          first_name = :fn, 
                          username = :un, 
                          last_active = :now");
    $stmt->bindValue(':id', $user_id, SQLITE3_INTEGER);
    $stmt->bindValue(':fn', $first_name, SQLITE3_TEXT);
    $stmt->bindValue(':un', $username, SQLITE3_TEXT);
    $stmt->bindValue(':now', $now, SQLITE3_TEXT);
    $stmt->execute();
}

function setUserStep($user_id, $step) {
    global $db;
    $stmt = $db->prepare("UPDATE users SET step = :step WHERE user_id = :id");
    $stmt->bindValue(':step', $step, SQLITE3_TEXT);
    $stmt->bindValue(':id', $user_id, SQLITE3_INTEGER);
    $stmt->execute();
}

function getUserStep($user_id) {
    global $db;
    $stmt = $db->prepare("SELECT step FROM users WHERE user_id = :id");
    $stmt->bindValue(':id', $user_id, SQLITE3_INTEGER);
    $row = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
    return $row ? $row['step'] : 'none';
}

function getTotalUsers() {
    global $db;
    return $db->querySingle("SELECT COUNT(*) FROM users") ?: 0;
}

function getTodayActiveUsersCount() {
    global $db;
    $today = date('Y-m-d');
    return $db->querySingle("SELECT COUNT(*) FROM users WHERE last_active LIKE '{$today}%'") ?: 0;
}

function logPackAnalysis($pack_name, $emoji_count = 0) {
    global $db;
    if (empty($pack_name)) return;
    $stmt = $db->prepare("INSERT INTO analytics_packs (pack_name, emoji_count, analysis_count, updated_at) 
                          VALUES (:pn, :ec, 1, :dt) 
                          ON CONFLICT(pack_name) DO UPDATE SET 
                          analysis_count = analysis_count + 1, 
                          emoji_count = CASE WHEN :ec > 0 THEN :ec ELSE emoji_count END,
                          updated_at = :dt");
    $stmt->bindValue(':pn', trim($pack_name), SQLITE3_TEXT);
    $stmt->bindValue(':ec', intval($emoji_count), SQLITE3_INTEGER);
    $stmt->bindValue(':dt', date('Y-m-d H:i:s'), SQLITE3_TEXT);
    $stmt->execute();
}

function getTopAnalyzedPacks($limit = 5) {
    global $db;
    $results = [];
    $query = $db->query("SELECT pack_name, emoji_count, analysis_count FROM analytics_packs ORDER BY analysis_count DESC LIMIT " . intval($limit));
    if ($query) {
        while ($row = $query->fetchArray(SQLITE3_ASSOC)) {
            $results[] = $row;
        }
    }
    return $results;
}

function getTotalAnalyzedPacksCount() {
    global $db;
    return $db->querySingle("SELECT COUNT(*) FROM analytics_packs") ?: 0;
}

function banPack($pack_name) {
    global $db;
    $stmt = $db->prepare("INSERT OR REPLACE INTO banned_items (item_type, item_value, created_at) VALUES ('pack', :val, :dt)");
    $stmt->bindValue(':val', trim($pack_name), SQLITE3_TEXT);
    $stmt->bindValue(':dt', date('Y-m-d H:i:s'), SQLITE3_TEXT);
    return $stmt->execute();
}

function unbanItemById($id) {
    global $db;
    $stmt = $db->prepare("DELETE FROM banned_items WHERE id = :id");
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    return $stmt->execute();
}

function unbanPack($pack_name) {
    global $db;
    $stmt = $db->prepare("DELETE FROM banned_items WHERE LOWER(item_value) = LOWER(:val)");
    $stmt->bindValue(':val', trim($pack_name), SQLITE3_TEXT);
    return $stmt->execute();
}

function isPackBanned($pack_name) {
    global $db;
    if (empty($pack_name)) return false;
    $stmt = $db->prepare("SELECT id FROM banned_items WHERE item_type = 'pack' AND LOWER(item_value) = LOWER(:val)");
    $stmt->bindValue(':val', trim($pack_name), SQLITE3_TEXT);
    $res = $stmt->execute()->fetchArray();
    return !empty($res);
}

function getBannedItems() {
    global $db;
    $results = [];
    $query = $db->query("SELECT * FROM banned_items WHERE item_type = 'pack' ORDER BY id DESC");
    if ($query) {
        while ($row = $query->fetchArray(SQLITE3_ASSOC)) {
            $results[] = $row;
        }
    }
    return $results;
}

function getTotalBannedCount() {
    global $db;
    return $db->querySingle("SELECT COUNT(*) FROM banned_items WHERE item_type = 'pack'") ?: 0;
}

function renderPackExportKeyboard($pack_name, $back_sess_id = null) {
    $rows = [
        [['text' => "📦 Barcha Media (ZIP Arxiv Yuklash)", 'callback_data' => "export_zip_{$pack_name}"]],
        [
            ['text' => "📄 ID lar Ro'yxati (.TXT)", 'callback_data' => "export_txt_{$pack_name}"],
            ['text' => "📥 JSON Array (.JSON)", 'callback_data' => "export_json_{$pack_name}"]
        ],
        [
            ['text' => "💻 HTML Teglar", 'callback_data' => "export_html_{$pack_name}"]
        ],
        [['text' => "📦 Telegram'da ochish", 'url' => "https://t.me/addemoji/{$pack_name}"]]
    ];

    if ($back_sess_id !== null) {
        $rows[] = [['text' => "🔙 Packlar Ro'yxatiga Qarash", 'callback_data' => "choose_pack_{$back_sess_id}"]];
    }

    return json_encode(['inline_keyboard' => $rows]);
}

function renderAdminMainText() {
    $total = getTotalUsers();
    $today_active = getTodayActiveUsersCount();
    $total_analyzed = getTotalAnalyzedPacksCount();
    $total_banned = getTotalBannedCount();
    $top_packs = getTopAnalyzedPacks(5);
    $is_maint = isMaintenanceMode();
    $maint_status = $is_maint ? "🔴 YOQILGAN (Texnik tanaffus)" : "🟢 O'CHIRILGAN (Bot aktiv)";
    $php_ver = phpversion();
    $time = date('H:i:s (d.m.Y)');
    
    $out = "<b>⚙️ Admin Boshqaruv Paneli & Analitika</b>\n\n" .
           "👥 <b>Foydalanuvchilar:</b>\n" .
           "• <b>Jami foydalanuvchilar:</b> {$total} ta\n" .
           "• <b>Bugun aktiv:</b> {$today_active} ta\n\n" .
           "📊 <b>Emoji Pack Analitikasi:</b>\n" .
           "• <b>Jami tahlil qilingan packlar:</b> {$total_analyzed} ta\n" .
           "• <b>Taqiqlangan packlar:</b> {$total_banned} ta\n\n" .
           "⚡ <b>Texnik Tanaffus Rejimi:</b> {$maint_status}\n\n";

    if (!empty($top_packs)) {
        $out .= "🏆 <b>Top-5 Eng Ommabop Emoji Packlar:</b>\n";
        foreach ($top_packs as $idx => $p) {
            $num = $idx + 1;
            $name = htmlspecialchars($p['pack_name']);
            $count = $p['analysis_count'];
            $ec = $p['emoji_count'];
            $out .= "{$num}. <code>{$name}</code> — <b>{$count} marta</b> " . ($ec ? "({$ec} ta emoji)" : "") . "\n";
        }
        $out .= "\n";
    }

    $out .= "💻 <b>Server:</b> PHP {$php_ver} | {$time}\n\n" .
            "Quyidagi bo'limlardan birini tanlang:";

    return $out;
}

function renderAdminMainKeyboard() {
    $is_maint = isMaintenanceMode();
    $maint_btn_text = $is_maint ? "🟢 Texnik Tanaffusni O'chirish" : "⚡ Texnik Tanaffusni Yoqish";
    return json_encode([
        'keyboard' => [
            [['text' => $maint_btn_text], ['text' => "🚫 Emoji Pack Taqiqlash"]],
            [['text' => "📢 Xabar Yuborish (Broadcast)"], ['text' => "📋 Taqiqlanganlar Ro'yxati"]],
            [['text' => "❌ Admin Paneldan Chiqish"]]
        ],
        'resize_keyboard' => true
    ]);
}

function renderAdminBanText() {
    $total_banned = getTotalBannedCount();
    return "<b>🚫 Emoji Packlarni Taqiqlash Bo'limi</b>\n\n" .
           "Ushbu bo'lim orqali nojo'ya yoki taqiqlanishi kerak bo'lgan emoji packlarni botda bloklashingiz mumkin.\n\n" .
           "• <b>Jami taqiqlangan packlar:</b> {$total_banned} ta\n\n" .
           "Quyidagi tugmalardan birini tanlang:";
}

function renderAdminBanKeyboard() {
    return json_encode([
        'inline_keyboard' => [
            [['text' => "➕ Yangi Pack Taqiqlash", 'callback_data' => "admin_start_ban"]],
            [['text' => "📋 Taqiqlanganlar Ro'yxati", 'callback_data' => "admin_list_banned"]],
            [['text' => "🔙 Asosiy Admin Panel", 'callback_data' => "admin_main_section"]]
        ]
    ]);
}


function getBannedListResponse() {
    $items = getBannedItems();
    if (empty($items)) {
        return [
            'text' => "ℹ️ <b>Taqiqlangan emoji packlar mavjud emas.</b>",
            'reply_markup' => renderAdminMainKeyboard()
        ];
    }

    $out = "<b>📋 Taqiqlangan Emoji Packlar Ro'yxati:</b>\n\n";
    $buttons = [];
    foreach ($items as $idx => $item) {
        $num = $idx + 1;
        $val = htmlspecialchars($item['item_value']);
        $out .= "<b>{$num}. 🎛️ Pack:</b> <code>{$val}</code> (t.me/addemoji/{$val})\n";
        $buttons[] = [
            ['text' => "🗑 Taqiqlashni olib tashlash ({$val})", 'callback_data' => "unban_item_" . $item['id']]
        ];
    }

    return [
        'text' => $out,
        'reply_markup' => json_encode(['inline_keyboard' => $buttons])
    ];
}

function createPackSession($packs, $orig_text = '', $custom_ids = []) {
    global $db;
    $stmt = $db->prepare("INSERT INTO pack_sessions (packs_json, orig_text, custom_ids_json, created_at) VALUES (:pj, :ot, :cij, :dt)");
    $stmt->bindValue(':pj', json_encode(array_values($packs)), SQLITE3_TEXT);
    $stmt->bindValue(':ot', $orig_text, SQLITE3_TEXT);
    $stmt->bindValue(':cij', json_encode(array_values($custom_ids)), SQLITE3_TEXT);
    $stmt->bindValue(':dt', date('Y-m-d H:i:s'), SQLITE3_TEXT);
    $stmt->execute();
    return $db->lastInsertRowID();
}

function getPackSession($id) {
    global $db;
    $stmt = $db->prepare("SELECT packs_json, orig_text, custom_ids_json FROM pack_sessions WHERE id = :id");
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $res = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
    if (!$res) return null;
    return [
        'packs' => json_decode($res['packs_json'], true) ?: [],
        'text' => $res['orig_text'],
        'custom_ids' => json_decode($res['custom_ids_json'] ?? '[]', true) ?: []
    ];
}

function renderSelectedEmojisExportKeyboard($sess_id, $custom_emoji_ids, $unique_packs) {
    $count = count($custom_emoji_ids);
    $rows = [
        [
            ['text' => "📄 ID lar (.TXT)", 'callback_data' => "export_sel_txt_{$sess_id}"],
            ['text' => "📥 JSON Array (.JSON)", 'callback_data' => "export_sel_json_{$sess_id}"]
        ],
        [
            ['text' => "📦 Media (ZIP)", 'callback_data' => "export_sel_zip_{$sess_id}"],
            ['text' => "💻 HTML Teglar", 'callback_data' => "export_sel_html_{$sess_id}"]
        ]
    ];

    if (count($unique_packs) === 1) {
        $pack = $unique_packs[0];
        $rows[] = [['text' => "🎛️ Butun Pack Eksporti ({$pack})", 'callback_data' => "show_pack_{$sess_id}_{$pack}"]];
    } elseif (count($unique_packs) > 1) {
        $rows[] = [['text' => "🎛️ Emoji Packlar Menyusi (" . count($unique_packs) . " ta pack)", 'callback_data' => "choose_pack_{$sess_id}"]];
    }

    return json_encode(['inline_keyboard' => $rows]);
}

// Ushbu kod @education_coders kanali tomonidan tarqatilgan.
function processEmojiStickersList($custom_emoji_ids) {
    $out = "";
    $unique_packs = [];
    $string_ids = array_map('strval', $custom_emoji_ids);
    $emoji_res = bot('getCustomEmojiStickers', ['custom_emoji_ids' => json_encode($string_ids)]);

    if ($emoji_res && $emoji_res->ok && !empty($emoji_res->result)) {
        foreach ($emoji_res->result as $idx => $stk) {
            $e_id = $stk->custom_emoji_id ?? $custom_emoji_ids[$idx];
            $char = $stk->emoji ?? '❓';
            $fmt = !empty($stk->is_animated) ? "Animatsiyali 🎬" : (!empty($stk->is_video) ? "Video 📹" : "Statik 🖼");

            if (!empty($stk->set_name) && isPackBanned($stk->set_name)) {
                $out .= "<b>#" . ($idx + 1) . "</b> ⛔️ <b>Ushbu Emoji Pack (<code>t.me/addemoji/" . $stk->set_name . "</code>) admin tomonidan taqiqlangan!</b>\n\n";
                continue;
            }

            $out .= "<b>#" . ($idx + 1) . " {$char}</b>\n";
            $out .= "• <b>Emoji ID:</b> <code>{$e_id}</code>\n";
            $out .= "• <b>Format:</b> {$fmt}\n";
            $out .= "• <b>HTML Teg:</b> <code>&lt;tg-emoji emoji-id=\"{$e_id}\"&gt;{$char}&lt;/tg-emoji&gt;</code>\n";
            if (!empty($stk->set_name)) {
                $out .= "• <b>Pack Nomi:</b> <code>" . $stk->set_name . "</code>\n";
                $unique_packs[] = $stk->set_name;
                logPackAnalysis($stk->set_name);
            }
            $out .= "\n";
        }
    } else {
        foreach ($custom_emoji_ids as $idx => $e_id) {
            $out .= ($idx + 1) . ". ID: <code>{$e_id}</code>\n";
        }
    }

    return [$out, array_values(array_unique($unique_packs))];
}

function parseForwardSourceInfo($message) {
    if (isset($message['forward_origin'])) {
        $origin = $message['forward_origin'];
        $type = $origin['type'] ?? '';

        if (($type === 'user' || $type === 'chat' || $type === 'channel') && (isset($origin['sender_user']) || isset($origin['chat']))) {
            $entity = $origin['sender_user'] ?? $origin['chat'];
            $is_user = isset($origin['sender_user']);
            $title = htmlspecialchars($entity['title'] ?? ($entity['first_name'] . (!empty($entity['last_name']) ? " " . $entity['last_name'] : '')));
            
            $text = "<b>" . ($is_user ? "👤 Yuboruvchi Foydalanuvchi" : "📢 Kanal / Guruh ma'lumotlari") . ":</b>\n" .
                    "• <b>Nomi/Ism:</b> {$title}\n" .
                    "• <b>ID:</b> <code>{$entity['id']}</code>\n";
            if (!empty($entity['username'])) {
                $text .= "• <b>Username:</b> @{$entity['username']}\n";
            }
            if (isset($origin['message_id'])) {
                $text .= "• <b>Asl xabar ID:</b> <code>{$origin['message_id']}</code>\n";
            }
            return $text;
        } elseif ($type === 'hidden_user') {
            $name = htmlspecialchars($origin['sender_user_name'] ?? 'Noma\'lum');
            return "<b>👤 Maxfiy foydalanuvchi:</b>\n• <b>Ism:</b> {$name}\n<i>(Profil havolasi berkitilgan)</i>\n";
        }
    }

    if (isset($message['forward_from'])) {
        $u = $message['forward_from'];
        $name = htmlspecialchars($u['first_name'] . (!empty($u['last_name']) ? " " . $u['last_name'] : ''));
        $text = "<b>👤 Yuboruvchi Foydalanuvchi:</b>\n• <b>Ism:</b> {$name}\n• <b>ID:</b> <code>{$u['id']}</code>\n";
        if (!empty($u['username'])) $text .= "• <b>Username:</b> @{$u['username']}\n";
        return $text;
    }

    if (isset($message['forward_from_chat'])) {
        $c = $message['forward_from_chat'];
        $title = htmlspecialchars($c['title']);
        $text = "<b>📢 Kanal / Guruh ma'lumotlari:</b>\n• <b>Nomi:</b> {$title}\n• <b>ID:</b> <code>{$c['id']}</code>\n";
        if (!empty($c['username'])) $text .= "• <b>Username:</b> @{$c['username']}\n";
        if (isset($message['forward_from_message_id'])) $text .= "• <b>Asl xabar ID:</b> <code>{$message['forward_from_message_id']}</code>\n";
        return $text;
    }

    if (isset($message['forward_sender_name'])) {
        $name = htmlspecialchars($message['forward_sender_name']);
        return "<b>👤 Maxfiy foydalanuvchi:</b>\n• <b>Ism:</b> {$name}\n<i>(Profil havolasi berkitilgan)</i>\n";
    }

    return "";
}

$removeKeyboard = json_encode(['remove_keyboard' => true]);

function processUpdate($update) {
    global $db, $removeKeyboard;
    if (!$update) return;

    $from_id = $update['message']['from']['id'] ?? $update['callback_query']['from']['id'] ?? $update['inline_query']['from']['id'] ?? 0;
    $is_admin = ($from_id == ADMIN_ID);

    if (isMaintenanceMode() && !$is_admin) {
        if (isset($update['callback_query'])) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $update['callback_query']['id'],
                'text' => "🛠 Botda texnik tanaffus ketmoqda. Birozdan so'ng qayta urinib ko'ring.",
                'show_alert' => true
            ]);
            return;
        }

        if (isset($update['inline_query'])) {
            bot('answerInlineQuery', [
                'inline_query_id' => $update['inline_query']['id'],
                'results' => json_encode([[
                    'type' => 'article',
                    'id' => 'maint_1',
                    'title' => "🛠 Texnik Tanaffus Rejimi",
                    'description' => "Hozirda botda profilaktika va yangilanish ketmoqda.",
                    'input_message_content' => [
                        'message_text' => "🛠 <b>Botda texnik tanaffus ketmoqda!</b>\n\nHozirda botda profilaktika va yangilanish ishlari olib borilmoqda. Tez orada bot ish faoliyatini tiklaydi.",
                        'parse_mode' => 'HTML'
                    ]
                ]]),
                'cache_time' => 3
            ]);
            return;
        }

        if (isset($update['message'])) {
            bot('sendMessage', [
                'chat_id' => $update['message']['chat']['id'],
                'text' => "🛠 <b>Botda texnik tanaffus ketmoqda!</b>\n\nHozirda botda profilaktika va yangilanish ishlari olib borilmoqda. Tez orada bot o'z ish faoliyatini tiklaydi. Noqulayliklar uchun uzr so'raymiz!",
                'parse_mode' => 'HTML',
                'reply_markup' => $removeKeyboard
            ]);
            return;
        }
        return;
    }

    if (isset($update['callback_query'])) {
        $cb = $update['callback_query'];
        $cb_id = $cb['id'];
        $cb_data = $cb['data'];
        $cb_from_id = $cb['from']['id'];
        $cb_chat_id = $cb['message']['chat']['id'] ?? $cb_from_id;

        if ($cb_from_id == ADMIN_ID) {
            if ($cb_data === 'admin_toggle_maint') {
                $new_status = toggleMaintenanceMode();
                $msg_text = $new_status ? "⚡ Texnik tanaffus yoqildi! Endi oddiy foydalanuvchilar botdan foydalana olishmaydi." : "🟢 Texnik tanaffus o'chirildi! Bot barcha uchun aktivlashtirildi.";
                bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => $msg_text, 'show_alert' => true]);
                bot('editMessageText', [
                    'chat_id' => $cb_chat_id,
                    'message_id' => $cb['message']['message_id'],
                    'text' => renderAdminMainText(),
                    'parse_mode' => 'HTML',
                    'reply_markup' => renderAdminMainKeyboard()
                ]);
                return;
            }

            if ($cb_data === 'admin_main_section') {
                bot('answerCallbackQuery', ['callback_query_id' => $cb_id]);
                bot('editMessageText', [
                    'chat_id' => $cb_chat_id,
                    'message_id' => $cb['message']['message_id'],
                    'text' => renderAdminMainText(),
                    'parse_mode' => 'HTML',
                    'reply_markup' => renderAdminMainKeyboard()
                ]);
                return;
            }

            if ($cb_data === 'admin_ban_section') {
                bot('answerCallbackQuery', ['callback_query_id' => $cb_id]);
                bot('editMessageText', [
                    'chat_id' => $cb_chat_id,
                    'message_id' => $cb['message']['message_id'],
                    'text' => renderAdminBanText(),
                    'parse_mode' => 'HTML',
                    'reply_markup' => renderAdminBanKeyboard()
                ]);
                return;
            }

            if ($cb_data === 'admin_start_ban') {
                bot('answerCallbackQuery', ['callback_query_id' => $cb_id]);
                setUserStep($cb_from_id, 'send_ban_input');
                bot('sendMessage', [
                    'chat_id' => $cb_chat_id,
                    'text' => "<b>🚫 Emoji Packni Taqiqlash</b>\n\nIltimos, taqiqlamoqchi bo'lgan <b>Emoji Pack havolasi</b> (masalan: <code>t.me/addemoji/pack_name</code>) yoki <b>Pack nomi</b> (masalan: <code>pack_name</code>) yuboring:\n\n<i>(Jarayonni bekor qilish uchun /cancel yuboring)</i>",
                    'parse_mode' => 'HTML',
                    'reply_markup' => $removeKeyboard
                ]);
                return;
            }

            if ($cb_data === 'admin_list_banned') {
                bot('answerCallbackQuery', ['callback_query_id' => $cb_id]);
                $resp = getBannedListResponse();
                bot('editMessageText', [
                    'chat_id' => $cb_chat_id,
                    'message_id' => $cb['message']['message_id'],
                    'text' => $resp['text'],
                    'parse_mode' => 'HTML',
                    'reply_markup' => $resp['reply_markup']
                ]);
                return;
            }

            if (strpos($cb_data, 'unban_item_') === 0) {
                $unban_id = intval(substr($cb_data, 11));
                unbanItemById($unban_id);
                bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "✅ Taqiqlash olib tashlandi!"]);
                $resp = getBannedListResponse();
                bot('editMessageText', [
                    'chat_id' => $cb_chat_id,
                    'message_id' => $cb['message']['message_id'],
                    'text' => $resp['text'],
                    'parse_mode' => 'HTML',
                    'reply_markup' => $resp['reply_markup']
                ]);
                return;
            }

            if ($cb_data === 'admin_broadcast_prompt' || strpos($cb_data, 'bc_') === 0) {
                if ($cb_data === 'admin_broadcast_prompt' || $cb_data === 'bc_start') {
                    clearBroadcastState($cb_chat_id);
                    bot('deleteMessage', ['chat_id' => $cb_chat_id, 'message_id' => $cb['message']['message_id'] ?? 0]);
                    $step = bot('sendMessage', [
                        'chat_id' => $cb_chat_id,
                        'text' => "🔧 <b>Admin panel — Xabar yuborish bo'limi</b>\n\n📨 <b>1-qadam: Xabar matnini kiriting:</b>\n\n<i>Matn bo'lmasa, <b>O'tkazib yuborish</b> tugmasini bosing.</i>",
                        'parse_mode' => 'HTML',
                        'reply_markup' => json_encode(['inline_keyboard' => [
                            [['text' => "⏭ O'tkazib yuborish", 'callback_data' => 'bc_skip_text']],
                            [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']]
                        ]])
                    ]);
                    saveBroadcastState($cb_chat_id, 'waiting_text', ['step1_mid' => $step->result->message_id ?? null]);
                    bot('answerCallbackQuery', ['callback_query_id' => $cb_id]);
                    return;
                }

                if ($cb_data === 'bc_skip_text') {
                    bot('deleteMessage', ['chat_id' => $cb_chat_id, 'message_id' => $cb['message']['message_id'] ?? 0]);
                    $state = getBroadcastState($cb_chat_id);
                    $state['data']['bc_text'] = null;
                    $step = bot('sendMessage', [
                        'chat_id' => $cb_chat_id,
                        'text' => "📨 <b>2-qadam: Media yuboring:</b>\n\n<i>(Rasm, Video, Fayl/Hujjat, GIF animatsiya, Musiqa/Audio yoki Ovozli xabar yuborishingiz mumkin)\n\nMedia bo'lmasa, <b>O'tkazib yuborish</b> tugmasini bosing.</i>",
                        'parse_mode' => 'HTML',
                        'reply_markup' => json_encode(['inline_keyboard' => [
                            [['text' => "⏭ O'tkazib yuborish", 'callback_data' => 'bc_skip_media']],
                            [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']]
                        ]])
                    ]);
                    $state['data']['step2_mid'] = $step->result->message_id ?? null;
                    saveBroadcastState($cb_chat_id, 'waiting_media', $state['data']);
                    bot('answerCallbackQuery', ['callback_query_id' => $cb_id]);
                    return;
                }

                if ($cb_data === 'bc_skip_media') {
                    bot('deleteMessage', ['chat_id' => $cb_chat_id, 'message_id' => $cb['message']['message_id'] ?? 0]);
                    $state = getBroadcastState($cb_chat_id);
                    $state['data']['bc_photo'] = null;
                    $state['data']['bc_video'] = null;
                    $state['data']['bc_doc']   = null;
                    $state['data']['bc_gif']   = null;
                    $state['data']['bc_audio'] = null;
                    $state['data']['bc_voice'] = null;

                    $step = bot('sendMessage', [
                        'chat_id' => $cb_chat_id,
                        'text' => "📨 <b>3-qadam: Tugma (Inline Button) qo'shasizmi?</b>",
                        'parse_mode' => 'HTML',
                        'reply_markup' => json_encode(['inline_keyboard' => [
                            [['text' => "🔗 Tugma qo'shish", 'callback_data' => 'bc_add_btn']],
                            [['text' => '⏭ Tugmasiz', 'callback_data' => 'bc_no_btn']],
                            [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']]
                        ]])
                    ]);
                    $state['data']['step3_mid'] = $step->result->message_id ?? null;
                    saveBroadcastState($cb_chat_id, 'waiting_btn_choice', $state['data']);
                    bot('answerCallbackQuery', ['callback_query_id' => $cb_id]);
                    return;
                }

                if ($cb_data === 'bc_add_btn') {
                    bot('deleteMessage', ['chat_id' => $cb_chat_id, 'message_id' => $cb['message']['message_id'] ?? 0]);
                    $state = getBroadcastState($cb_chat_id);
                    $step = bot('sendMessage', [
                        'chat_id' => $cb_chat_id,
                        'text' => "📨 <b>3-qadam: Tugmalarni namuna bo'yicha kiriting:</b>\n\n" .
                                  "<pre>[KANAL+https://t.me/education_coders]\n[Yangiliklar+https://t.me/education_coders]</pre>\n\n" .
                                  "<i>Yoki har bir qatorda: Nomi=Link shaklida.</i>",
                        'parse_mode' => 'HTML',
                        'reply_markup' => json_encode(['inline_keyboard' => [
                            [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']]
                        ]])
                    ]);
                    $state['data']['step4_mid'] = $step->result->message_id ?? null;
                    saveBroadcastState($cb_chat_id, 'waiting_btn_text', $state['data']);
                    bot('answerCallbackQuery', ['callback_query_id' => $cb_id]);
                    return;
                }

                if ($cb_data === 'bc_no_btn') {
                    bot('deleteMessage', ['chat_id' => $cb_chat_id, 'message_id' => $cb['message']['message_id'] ?? 0]);
                    $state = getBroadcastState($cb_chat_id);
                    $state['data']['bc_buttons_raw'] = null;

                    $replyMarkup = parseBroadcastKeyboard(null);
                    $preview = sendBroadcastPayload($cb_chat_id, $state['data'], $replyMarkup);
                    $pMid = $preview->result->message_id ?? null;

                    $confirm = bot('sendMessage', [
                        'chat_id' => $cb_chat_id,
                        'text' => "❓ <b>Ushbu xabar barcha a'zolarga tarqatilsinmi?</b>",
                        'parse_mode' => 'HTML',
                        'reply_to_message_id' => $pMid,
                        'reply_markup' => json_encode(['inline_keyboard' => [[
                            ['text' => '✅ Ha, yuborilsin', 'callback_data' => 'bc_confirm'],
                            ['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']
                        ]]])
                    ]);
                    $state['data']['preview_mid'] = $pMid;
                    $state['data']['confirm_mid'] = $confirm->result->message_id ?? null;
                    saveBroadcastState($cb_chat_id, 'preview', $state['data']);
                    bot('answerCallbackQuery', ['callback_query_id' => $cb_id]);
                    return;
                }

                if ($cb_data === 'bc_confirm') {
                    $state = getBroadcastState($cb_chat_id);
                    bot('deleteMessage', ['chat_id' => $cb_chat_id, 'message_id' => $state['data']['preview_mid'] ?? 0]);
                    bot('deleteMessage', ['chat_id' => $cb_chat_id, 'message_id' => $state['data']['confirm_mid'] ?? 0]);
                    bot('deleteMessage', ['chat_id' => $cb_chat_id, 'message_id' => $cb['message']['message_id'] ?? 0]);
                    clearBroadcastState($cb_chat_id);

                    bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "Xabar yuborish boshlandi!"]);
                    runDirectBroadcastProcess($cb_chat_id, $state['data'], $state['data']['bc_buttons_raw'] ?? null);
                    return;
                }

                if ($cb_data === 'bc_cancel') {
                    $state = getBroadcastState($cb_chat_id);
                    bot('deleteMessage', ['chat_id' => $cb_chat_id, 'message_id' => $state['data']['preview_mid'] ?? 0]);
                    bot('deleteMessage', ['chat_id' => $cb_chat_id, 'message_id' => $state['data']['confirm_mid'] ?? 0]);
                    bot('deleteMessage', ['chat_id' => $cb_chat_id, 'message_id' => $cb['message']['message_id'] ?? 0]);
                    clearBroadcastState($cb_chat_id);

                    bot('sendMessage', [
                        'chat_id' => $cb_chat_id,
                        'text' => "🔧 <b>Admin panel</b>\n\nXabar yuborish bekor qilindi.",
                        'parse_mode' => 'HTML',
                        'reply_markup' => renderAdminMainKeyboard()
                    ]);
                    bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "Bekor qilindi"]);
                    return;
                }
            }

            if ($cb_data === 'admin_close') {
                bot('answerCallbackQuery', ['callback_query_id' => $cb_id]);
                bot('deleteMessage', [
                    'chat_id' => $cb_chat_id,
                    'message_id' => $cb['message']['message_id']
                ]);
                return;
            }
        }

// Ushbu kod @education_coders kanali tomonidan tarqatilgan.

        $export_prefixes = ['export_txt_', 'export_json_', 'export_code_', 'export_zip_range_', 'export_zip_', 'export_html_'];
        foreach ($export_prefixes as $pref) {
            if (strpos($cb_data, $pref) === 0) {
                $raw_p = substr($cb_data, strlen($pref));
                $p_parts = explode('_', $raw_p);
                $pack_name = $p_parts[0] ?? $raw_p;
                if (isPackBanned($pack_name)) {
                    bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "⛔️ Ushbu emoji pack admin tomonidan taqiqlangan!"]);
                    return;
                }
            }
        }

        if (strpos($cb_data, 'export_sel_txt_') === 0) {
            $sess_id = intval(substr($cb_data, 15));
            $sess = getPackSession($sess_id);
            if (!$sess || empty($sess['custom_ids'])) {
                bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "❌ Seans topilmadi."]);
                return;
            }

            bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "📄 Topilgan emojilar TXT fayli tayyorlanmoqda..."]);
            $string_ids = array_map('strval', $sess['custom_ids']);
            $emoji_res = bot('getCustomEmojiStickers', ['custom_emoji_ids' => json_encode($string_ids)]);

            if ($emoji_res && $emoji_res->ok && !empty($emoji_res->result)) {
                $txt_content = "TOPILGAN EMOJILAR ID RO'YXATI\n" .
                               "TOTAL: " . count($emoji_res->result) . " ta emoji\n" .
                               "DATE: " . date('Y-m-d H:i:s') . "\n" .
                               "--------------------------------------------------\n\n";

                foreach ($emoji_res->result as $idx => $stk) {
                    $c_id = $stk->custom_emoji_id ?? 'N/A';
                    $e_char = $stk->emoji ?? '';
                    $pack = $stk->set_name ?? 'Noma\'lum';
                    $txt_content .= "#" . ($idx + 1) . " | Emoji: {$e_char} | Custom Emoji ID: {$c_id} | Pack: {$pack}\n";
                    $txt_content .= "HTML Tag: <tg-emoji emoji-id=\"{$c_id}\">{$e_char}</tg-emoji>\n\n";
                }

                $file_path = __DIR__ . "/tmp_" . uniqid() . "_topilgan_emojilar_ids.txt";
                file_put_contents($file_path, $txt_content);
                $real_path = realpath($file_path);

                if ($real_path && file_exists($real_path)) {
                    bot('sendDocument', [
                        'chat_id' => $cb_chat_id,
                        'document' => new CURLFile($real_path, 'text/plain', "topilgan_emojilar_ids.txt"),
                        'caption' => "📄 <b>Topilgan emojilar</b> TXT fayli (" . count($emoji_res->result) . " ta emoji).",
                        'parse_mode' => 'HTML'
                    ]);
                    @unlink($real_path);
                }
            }
            return;
        }

        if (strpos($cb_data, 'export_sel_json_') === 0) {
            $sess_id = intval(substr($cb_data, 16));
            $sess = getPackSession($sess_id);
            if (!$sess || empty($sess['custom_ids'])) {
                bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "❌ Seans topilmadi."]);
                return;
            }

            bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "📥 Topilgan emojilar JSON array tayyorlanmoqda..."]);
            $string_ids = array_map('strval', $sess['custom_ids']);
            $emoji_res = bot('getCustomEmojiStickers', ['custom_emoji_ids' => json_encode($string_ids)]);

            if ($emoji_res && $emoji_res->ok && !empty($emoji_res->result)) {
                $json_data = [];
                foreach ($emoji_res->result as $stk) {
                    $json_data[] = [
                        'emoji' => $stk->emoji ?? '',
                        'custom_emoji_id' => $stk->custom_emoji_id ?? '',
                        'set_name' => $stk->set_name ?? '',
                        'file_id' => $stk->file_id ?? ''
                    ];
                }

                $json_str = json_encode($json_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                $file_path = __DIR__ . "/tmp_" . uniqid() . "_topilgan_emojilar.json";
                file_put_contents($file_path, $json_str);
                $real_path = realpath($file_path);

                if ($real_path && file_exists($real_path)) {
                    bot('sendDocument', [
                        'chat_id' => $cb_chat_id,
                        'document' => new CURLFile($real_path, 'application/json', "topilgan_emojilar.json"),
                        'caption' => "📥 <b>Topilgan emojilar</b> JSON array fayli (" . count($json_data) . " ta emoji).",
                        'parse_mode' => 'HTML'
                    ]);
                    @unlink($real_path);
                }
            }
            return;
        }

        if (strpos($cb_data, 'export_sel_zip_') === 0) {
            $sess_id = intval(substr($cb_data, 15));
            $sess = getPackSession($sess_id);
            if (!$sess || empty($sess['custom_ids'])) {
                bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "❌ Seans topilmadi."]);
                return;
            }

            bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "📦 Topilgan emojilar media fayllari yuklanib ZIP tayyorlanmoqda..."]);
            $string_ids = array_map('strval', $sess['custom_ids']);
            $emoji_res = bot('getCustomEmojiStickers', ['custom_emoji_ids' => json_encode($string_ids)]);

            if ($emoji_res && $emoji_res->ok && !empty($emoji_res->result)) {
                $zip = new SimpleZip();
                foreach ($emoji_res->result as $idx => $stk) {
                    if (empty($stk->file_id)) continue;
                    $f_res = bot('getFile', ['file_id' => $stk->file_id]);
                    if ($f_res && $f_res->ok && !empty($f_res->result->file_path)) {
                        $f_path = $f_res->result->file_path;
                        $ext = pathinfo($f_path, PATHINFO_EXTENSION) ?: 'webp';
                        $file_bytes = getTelegramFileContent($f_path);
                        if (!empty($file_bytes)) {
                            $idx_num = sprintf('%02d', $idx + 1);
                            $c_id = $stk->custom_emoji_id ?? $idx;
                            $zip->addFile("{$idx_num}_emoji_{$c_id}.{$ext}", $file_bytes);
                        }
                    }
                }

                $zip_bytes = $zip->getZipData();
                $zip_file_path = __DIR__ . "/tmp_" . uniqid() . "_topilgan_emojilar_media.zip";
                file_put_contents($zip_file_path, $zip_bytes);
                $real_path = realpath($zip_file_path);

                if ($real_path && file_exists($real_path)) {
                    bot('sendDocument', [
                        'chat_id' => $cb_chat_id,
                        'document' => new CURLFile($real_path, 'application/zip', "topilgan_emojilar_media.zip"),
                        'caption' => "📦 <b>Topilgan emojilar</b> media ZIP arxivi (" . count($emoji_res->result) . " ta fayl).",
                        'parse_mode' => 'HTML'
                    ]);
                    @unlink($real_path);
                }
            }
            return;
        }

        if (strpos($cb_data, 'export_sel_html_') === 0) {
            $sess_id = intval(substr($cb_data, 16));
            $sess = getPackSession($sess_id);
            if (!$sess || empty($sess['custom_ids'])) {
                bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "❌ Seans topilmadi."]);
                return;
            }

            bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "💻 Topilgan emojilar HTML teglari tayyorlanmoqda..."]);
            $string_ids = array_map('strval', $sess['custom_ids']);
            $emoji_res = bot('getCustomEmojiStickers', ['custom_emoji_ids' => json_encode($string_ids)]);

            if ($emoji_res && $emoji_res->ok && !empty($emoji_res->result)) {
                $html_out = "<b>💻 Topilgan Emojilar HTML Teglari:</b>\n\n";
                foreach ($emoji_res->result as $idx => $stk) {
                    $c_id = $stk->custom_emoji_id ?? 'N/A';
                    $e_char = $stk->emoji ?? '';
                    $html_out .= "<b>#" . ($idx + 1) . " {$e_char}</b>\n<code>&lt;tg-emoji emoji-id=\"{$c_id}\"&gt;{$e_char}&lt;/tg-emoji&gt;</code>\n\n";
                }

                bot('sendMessage', [
                    'chat_id' => $cb_chat_id,
                    'text' => $html_out,
                    'parse_mode' => 'HTML'
                ]);
            }
            return;
        }

        if (strpos($cb_data, 'export_txt_') === 0) {
            bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "📄 TXT fayli tayyorlanmoqda..."]);
            $pack_name = substr($cb_data, 11);
            $set_res = bot('getStickerSet', ['name' => $pack_name]);

            if ($set_res && $set_res->ok) {
                $set = $set_res->result;
                $txt_content = "EMOJI PACK: " . $set->title . " (t.me/addemoji/" . $set->name . ")\n" .
                               "TOTAL EMOJIS: " . count($set->stickers) . "\n" .
                               "DATE: " . date('Y-m-d H:i:s') . "\n" .
                               "--------------------------------------------------\n\n";

                foreach ($set->stickers as $idx => $stk) {
                    $c_id = $stk->custom_emoji_id ?? 'N/A';
                    $e_char = $stk->emoji ?? '';
                    $txt_content .= "#" . ($idx + 1) . " | Emoji: {$e_char} | Custom Emoji ID: {$c_id}\n";
                    $txt_content .= "HTML Tag: <tg-emoji emoji-id=\"{$c_id}\">{$e_char}</tg-emoji>\n\n";
                }

                $file_path = __DIR__ . "/tmp_" . uniqid() . "_{$pack_name}_emoji_ids.txt";
                file_put_contents($file_path, $txt_content);
                $real_path = realpath($file_path);

                if ($real_path && file_exists($real_path)) {
                    bot('sendDocument', [
                        'chat_id' => $cb_chat_id,
                        'document' => new CURLFile($real_path, 'text/plain', "{$pack_name}_emoji_ids.txt"),
                        'caption' => "📄 <b>{$set->title}</b> pack emojilari to'liq ID fayli.",
                        'parse_mode' => 'HTML'
                    ]);
                    @unlink($real_path);
                }
            }
            return;
        }

        if (strpos($cb_data, 'export_json_') === 0) {
            bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "📥 JSON fayli tayyorlanmoqda..."]);
            $pack_name = substr($cb_data, 12);
            $set_res = bot('getStickerSet', ['name' => $pack_name]);

            if ($set_res && $set_res->ok) {
                $set = $set_res->result;
                $json_data = [];

                foreach ($set->stickers as $stk) {
                    $json_data[] = [
                        'emoji' => $stk->emoji ?? '',
                        'custom_emoji_id' => $stk->custom_emoji_id ?? '',
                        'file_id' => $stk->file_id ?? ''
                    ];
                }

                $json_str = json_encode($json_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                $file_path = __DIR__ . "/tmp_" . uniqid() . "_{$pack_name}_emoji_pack.json";
                file_put_contents($file_path, $json_str);
                $real_path = realpath($file_path);

                if ($real_path && file_exists($real_path)) {
                    bot('sendDocument', [
                        'chat_id' => $cb_chat_id,
                        'document' => new CURLFile($real_path, 'application/json', "{$pack_name}_emoji_pack.json"),
                        'caption' => "📥 <b>{$set->title}</b> pack emojilari JSON array fayli.",
                        'parse_mode' => 'HTML'
                    ]);
                    @unlink($real_path);
                }
            }
            return;
        }

        if (strpos($cb_data, 'export_zip_range_') === 0) {
            $params = explode('_', substr($cb_data, 17));
            $pack_name = $params[0] ?? '';
            $start_idx = intval($params[1] ?? 1);
            $end_idx = intval($params[2] ?? 20);

            bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "📦 Media fayllar ({$start_idx}-{$end_idx}) yuklanib ZIP tayyorlanmoqda..."]);
            $set_res = bot('getStickerSet', ['name' => $pack_name]);

            if ($set_res && $set_res->ok) {
                $set = $set_res->result;
                logPackAnalysis($set->name, count($set->stickers));
                $total = count($set->stickers);
                $end_idx = min($end_idx, $total);

                $zip = new SimpleZip();
                for ($i = $start_idx - 1; $i < $end_idx; $i++) {
                    if (!isset($set->stickers[$i])) continue;
                    $stk = $set->stickers[$i];
                    $f_res = bot('getFile', ['file_id' => $stk->file_id]);
                    
                    if ($f_res && $f_res->ok && !empty($f_res->result->file_path)) {
                        $f_path = $f_res->result->file_path;
                        $ext = pathinfo($f_path, PATHINFO_EXTENSION) ?: 'webp';
                        $file_bytes = getTelegramFileContent($f_path);

                        if (!empty($file_bytes)) {
                            $idx_num = sprintf('%02d', $i + 1);
                            $c_id = $stk->custom_emoji_id ?? $i;
                            $zip->addFile("{$idx_num}_emoji_{$c_id}.{$ext}", $file_bytes);
                        }
                    }
                }

                $zip_bytes = $zip->getZipData();
                $zip_file_path = __DIR__ . "/tmp_" . uniqid() . "_{$pack_name}_{$start_idx}_{$end_idx}.zip";
                file_put_contents($zip_file_path, $zip_bytes);
                $real_path = realpath($zip_file_path);

                if ($real_path && file_exists($real_path)) {
                    $downloaded_count = ($end_idx - $start_idx + 1);
                    bot('sendDocument', [
                        'chat_id' => $cb_chat_id,
                        'document' => new CURLFile($real_path, 'application/zip', "{$pack_name}_{$start_idx}_{$end_idx}.zip"),
                        'caption' => "📦 <b>{$set->title}</b> ZIP arxivi ({$start_idx}-{$end_idx} emojilar, jami {$downloaded_count} ta fayl).",
                        'parse_mode' => 'HTML'
                    ]);
                    @unlink($real_path);
                }
            }
            return;
        }

        if (strpos($cb_data, 'export_zip_') === 0) {
            $pack_name = substr($cb_data, 11);
            $set_res = bot('getStickerSet', ['name' => $pack_name]);

            if ($set_res && $set_res->ok) {
                $set = $set_res->result;
                logPackAnalysis($set->name, count($set->stickers));
                $total = count($set->stickers);

                if ($total <= 20) {
                    bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "📦 Media fayllar yuklanib ZIP tayyorlanmoqda, kuting..."]);
                    $zip = new SimpleZip();
                    for ($i = 0; $i < $total; $i++) {
                        $stk = $set->stickers[$i];
                        $f_res = bot('getFile', ['file_id' => $stk->file_id]);
                        
                        if ($f_res && $f_res->ok && !empty($f_res->result->file_path)) {
                            $f_path = $f_res->result->file_path;
                            $ext = pathinfo($f_path, PATHINFO_EXTENSION) ?: 'webp';
                            $file_bytes = getTelegramFileContent($f_path);

                            if (!empty($file_bytes)) {
                                $idx_num = sprintf('%02d', $i + 1);
                                $c_id = $stk->custom_emoji_id ?? $i;
                                $zip->addFile("{$idx_num}_emoji_{$c_id}.{$ext}", $file_bytes);
                            }
                        }
                    }

                    $zip_bytes = $zip->getZipData();
                    $zip_file_path = __DIR__ . "/tmp_" . uniqid() . "_{$pack_name}_stickers.zip";
                    file_put_contents($zip_file_path, $zip_bytes);
                    $real_path = realpath($zip_file_path);

                    if ($real_path && file_exists($real_path)) {
                        bot('sendDocument', [
                            'chat_id' => $cb_chat_id,
                            'document' => new CURLFile($real_path, 'application/zip', "{$pack_name}_stickers.zip"),
                            'caption' => "📦 <b>{$set->title}</b> emoji pack media ZIP arxivi ({$total} ta fayl).",
                            'parse_mode' => 'HTML'
                        ]);
                        @unlink($real_path);
                    }
                } else {
                    bot('answerCallbackQuery', ['callback_query_id' => $cb_id]);
                    $range_buttons = [];
                    $step = 20;
                    for ($s = 1; $s <= $total; $s += $step) {
                        $e = min($s + $step - 1, $total);
                        $range_buttons[] = ['text' => "📦 {$s} - {$e} (ZIP)", 'callback_data' => "export_zip_range_{$pack_name}_{$s}_{$e}"];
                    }
                    $rows = array_chunk($range_buttons, 2);
                    $rows[] = [['text' => "📦 Barcha {$total} ta emoji (ZIP)", 'callback_data' => "export_zip_range_{$pack_name}_1_{$total}"]];

                    bot('sendMessage', [
                        'chat_id' => $cb_chat_id,
                        'text' => "📦 <b>{$set->title}</b> packida <b>{$total} ta emoji</b> bor.\n\nQaysi bo'limini ZIP arxiv shaklida yuklamoqchisiz? Quyidan tanlang:",
                        'parse_mode' => 'HTML',
                        'reply_markup' => json_encode(['inline_keyboard' => $rows])
                    ]);
                }
            }
            return;
        }

        if (strpos($cb_data, 'export_html_') === 0) {
            bot('answerCallbackQuery', ['callback_query_id' => $cb_id]);
            $pack_name = substr($cb_data, 12);
            $set_res = bot('getStickerSet', ['name' => $pack_name]);

            if ($set_res && $set_res->ok) {
                $set = $set_res->result;
                $html_out = "<b>💻 Telegram HTML Teglari ({$set->title}):</b>\n\n";
                $limit = min(10, count($set->stickers));

                for ($i = 0; $i < $limit; $i++) {
                    $stk = $set->stickers[$i];
                    $c_id = $stk->custom_emoji_id ?? '';
                    $e_char = $stk->emoji ?? '🔥';
                    $html_out .= "<code>&lt;tg-emoji emoji-id=\"{$c_id}\"&gt;{$e_char}&lt;/tg-emoji&gt;</code>\n";
                }

                if (count($set->stickers) > 10) {
                    $html_out .= "\n<i>(Qolgan barcha teglarni TXT fayli orqali olishingiz mumkin)</i>";
                }

                bot('sendMessage', [
                    'chat_id' => $cb_chat_id,
                    'text' => $html_out,
                    'parse_mode' => 'HTML'
                ]);
            }
            return;
        }

        if (strpos($cb_data, 'choose_pack_') === 0 || strpos($cb_data, 'choose_zip_') === 0) {
            $sess_id = intval(substr($cb_data, strpos($cb_data, 'choose_pack_') === 0 ? 12 : 11));
            $sess_data = getPackSession($sess_id);
            if ($sess_data && !empty($sess_data['packs'])) {
                bot('answerCallbackQuery', ['callback_query_id' => $cb_id]);
                $pack_buttons = [];
                foreach ($sess_data['packs'] as $p_name) {
                    $pack_buttons[] = ['text' => "🎛️ {$p_name}", 'callback_data' => "show_pack_{$sess_id}_{$p_name}"];
                }
                $btn_rows = array_chunk($pack_buttons, 2);
                $btn_rows[] = [['text' => "🔙 Asl Tahlilga Qarash", 'callback_data' => "back_zip_{$sess_id}"]];

                bot('editMessageText', [
                    'chat_id' => $cb_chat_id,
                    'message_id' => $cb['message']['message_id'],
                    'text' => "🎛️ <b>Qaysi emoji pack bo'yicha ma'lumot (ZIP, TXT, JSON, Kod) olmoqchisiz?</b>\n\nIltimos, packni tanlang:",
                    'parse_mode' => 'HTML',
                    'reply_markup' => json_encode(['inline_keyboard' => $btn_rows])
                ]);
            } else {
                bot('answerCallbackQuery', ['callback_query_id' => $cb_id, 'text' => "❌ Pack ma'lumotlari topilmadi."]);
            }
            return;
        }

        if (strpos($cb_data, 'show_pack_') === 0) {
            $rest = substr($cb_data, 10);
            $parts = explode('_', $rest, 2);
            $sess_id = intval($parts[0] ?? 0);
            $p_name = $parts[1] ?? '';

            bot('answerCallbackQuery', ['callback_query_id' => $cb_id]);
            bot('editMessageText', [
                'chat_id' => $cb_chat_id,
                'message_id' => $cb['message']['message_id'],
                'text' => "🎛️ <b>{$p_name}</b> emoji pack boshqaruvi:\n\nQuyidagi tugmalar orqali ushbu pack fayllari va kodlarini yuklab oling:",
                'parse_mode' => 'HTML',
                'reply_markup' => renderPackExportKeyboard($p_name, $sess_id)
            ]);
            return;
        }

        if (strpos($cb_data, 'back_zip_') === 0) {
            $sess_id = intval(substr($cb_data, 9));
            $sess_data = getPackSession($sess_id);
            if ($sess_data && !empty($sess_data['packs'])) {
                bot('answerCallbackQuery', ['callback_query_id' => $cb_id]);
                bot('editMessageText', [
                    'chat_id' => $cb_chat_id,
                    'message_id' => $cb['message']['message_id'],
                    'text' => $sess_data['text'],
                    'parse_mode' => 'HTML',
                    'reply_markup' => renderSelectedEmojisExportKeyboard($sess_id, $sess_data['custom_ids'], $sess_data['packs'])
                ]);
            }
            return;
        }
        return;
    }

// Ushbu kod @education_coders kanali tomonidan tarqatilgan.
    if (isset($update['inline_query'])) {
        $iq = $update['inline_query'];
        $iq_id = $iq['id'];
        $query = trim($iq['query']);

        $results = [];
        if (!empty($query)) {
            if (is_numeric($query)) {
                $emoji_res = bot('getCustomEmojiStickers', ['custom_emoji_ids' => json_encode([strval($query)])]);
                if ($emoji_res && $emoji_res->ok && !empty($emoji_res->result)) {
                    $stk = $emoji_res->result[0];
                    $char = $stk->emoji ?? '✨';
                    $pack = $stk->set_name ?? 'Noma\'lum';

                    if ($pack !== 'Noma\'lum' && isPackBanned($pack)) {
                        $results[] = [
                            'type' => 'article',
                            'id' => 'ban_1',
                            'title' => "⛔️ Taqiqlangan Emoji Pack",
                            'description' => "Pack: {$pack} admin tomonidan taqiqlangan.",
                            'input_message_content' => [
                                'message_text' => "⛔️ <b>Ushbu Emoji Pack (t.me/addemoji/{$pack}) admin tomonidan taqiqlangan!</b>",
                                'parse_mode' => 'HTML'
                            ]
                        ];
                    } else {
                        $results[] = [
                            'type' => 'article',
                            'id' => 'single_' . $query,
                            'title' => "{$char} Premium Emoji ID: {$query}",
                            'description' => "Belgi: {$char} | Pack: {$pack}",
                            'input_message_content' => [
                                'message_text' => "<tg-emoji emoji-id=\"{$query}\">{$char}</tg-emoji> <code>{$query}</code>",
                                'parse_mode' => 'HTML'
                            ]
                        ];
                    }
                } else {
                    $results[] = [
                        'type' => 'article',
                        'id' => 'not_found_' . substr(md5($query), 0, 8),
                        'title' => "❌ Emoji topilmadi",
                        'description' => "Ushbu ID ({$query}) bo'yicha hech qanday Telegram emoji topilmadi.",
                        'input_message_content' => [
                            'message_text' => "❌ <b>Emoji topilmadi:</b> <code>{$query}</code>\nUshbu ID mavjud emas yoki noto'g'ri kiritilgan.",
                            'parse_mode' => 'HTML'
                        ]
                    ];
                }
            } else {
                $pack_name = $query;
                if (preg_match('/(?:addemoji|addstickers)\/([a-zA-Z0-9_]+)/i', $query, $m)) {
                    $pack_name = $m[1];
                } else {
                    $pack_name = preg_replace('/[^a-zA-Z0-9_]/', '', $query);
                }

                if (!empty($pack_name)) {
                    if (isPackBanned($pack_name)) {
                        $results[] = [
                            'type' => 'article',
                            'id' => 'ban_pack_1',
                            'title' => "⛔️ Taqiqlangan Emoji Pack",
                            'description' => "Pack: {$pack_name} admin tomonidan taqiqlangan.",
                            'input_message_content' => [
                                'message_text' => "⛔️ <b>Ushbu Emoji Pack (t.me/addemoji/{$pack_name}) admin tomonidan taqiqlangan!</b>",
                                'parse_mode' => 'HTML'
                            ]
                        ];
                    } else {
                        $set_res = bot('getStickerSet', ['name' => $pack_name]);
                        if ($set_res && $set_res->ok && !empty($set_res->result->stickers)) {
                            $set = $set_res->result;
                            $total_stickers = count($set->stickers);
                            logPackAnalysis($set->name, $total_stickers);

                            $chunk_size = 40;
                            $chunks = array_chunk($set->stickers, $chunk_size);
                            $total_chunks = count($chunks);

                            foreach ($chunks as $c_idx => $chunk) {
                                $start_num = ($c_idx * $chunk_size) + 1;
                                $end_num = min(($c_idx + 1) * $chunk_size, $total_stickers);

                                $title_desc = ($total_chunks === 1) 
                                    ? "📋 " . htmlspecialchars($set->title) . " (Barcha {$total_stickers} ta emoji)" 
                                    : "📋 " . htmlspecialchars($set->title) . " (#{$start_num} - #{$end_num})";

                                $list_text = "🎏 <b>" . htmlspecialchars($set->title) . "</b>\n" .
                                             "💫 <i>Premium Custom Emoji Pack " . ($total_chunks > 1 ? "(#{$start_num} - #{$end_num})" : "") . "</i>\n" .
                                             "💎 <b>Jami: {$total_stickers} ta emoji</b>\n\n";

                                foreach ($chunk as $stk_item) {
                                    $c_id = $stk_item->custom_emoji_id ?? null;
                                    $e_char = $stk_item->emoji ?? '✨';
                                    if ($c_id) {
                                        $list_text .= "<tg-emoji emoji-id=\"{$c_id}\">{$e_char}</tg-emoji> <code>{$c_id}</code>\n";
                                    }
                                }

                                $results[] = [
                                    'type' => 'article',
                                    'id' => 'pk_' . time() . '_' . $c_idx . '_' . substr(md5($set->name), 0, 4),
                                    'title' => $title_desc,
                                    'description' => "{$start_num}-{$end_num} ta emoji ID larini yuborish",
                                    'input_message_content' => [
                                        'message_text' => $list_text,
                                        'parse_mode' => 'HTML'
                                    ]
                                ];
                            }
                        } else {
                            $results[] = [
                                'type' => 'article',
                                'id' => 'pack_not_found_' . substr(md5($query), 0, 8),
                                'title' => "💡 Emojidan ID olish eslatmasi",
                                'description' => "Premium emojining o'zidan ID olish uchun uni bot chatiga yuboring!",
                                'input_message_content' => [
                                    'message_text' => "💡 <b>Eslatma:</b> Telegram Inline rejimida yozilgan emojilardan ID ajratib ololmaydi.\n\nPremium emojining ID si va pack ma'lumotlarini olish uchun uni to'g'ridan-to'g'ri <b>bot chatiga yuboring!</b>",
                                    'parse_mode' => 'HTML'
                                ]
                            ];
                        }
                    }
                }
            }
        } else {
        $bot_user = getBotUsername();
        $bot_tag = !empty($bot_user) ? "@{$bot_user}" : "@bot";
        $results[] = [
            'type' => 'article',
            'id' => 'help_tip_1',
            'title' => "💡 Premium Emoji & Pack Qidiruv",
            'description' => "Emoji ID (52604632...), Pack nomi yoki linkini yozing",
            'input_message_content' => [
                'message_text' => "💡 <b>Inline rejimdan foydalanish ko'rsatmasi:</b>\n\n• <b>Emoji ID bo'yicha:</b> <code>{$bot_tag} 5260463209562776385</code>\n• <b>Pack nomi bo'yicha:</b> <code>{$bot_tag} pack_name</code>\n\n📌 <i>Eslatma: Premium emojining o'zidan ID olish uchun uni to'g'ridan-to'g'ri bot chatiga yuboring!</i>",
                'parse_mode' => 'HTML'
            ]
        ];
        }

        $inline_payload = [
            'inline_query_id' => $iq_id,
            'results' => json_encode($results),
            'cache_time' => 0,
            'is_personal' => true
        ];

        if (!empty($pack_name)) {
            $inline_payload['switch_pm_text'] = "⚡ Barcha qismlarni birin-ketin yuborish";
            $inline_payload['switch_pm_parameter'] = 'pack_' . $pack_name;
        }

        bot('answerInlineQuery', $inline_payload);
        return;
    }

    $message = $update['message'] ?? null;
    if (!$message) return;

    $chat_id = $message['chat']['id'];
    $from_id = $message['from']['id'];
    $first_name = $message['from']['first_name'] ?? 'Foydalanuvchi';
    $username = $message['from']['username'] ?? '';
    $text = trim($message['text'] ?? '');
    $caption = trim($message['caption'] ?? '');
    $full_text = $text ?: $caption;

    saveUser($from_id, $first_name, $username);
    $user_step = getUserStep($from_id);

    $is_forward = isset($message['forward_from']) || 
                  isset($message['forward_from_chat']) || 
                  isset($message['forward_sender_name']) || 
                  isset($message['forward_origin']);

    $bcState = getBroadcastState($chat_id);
    $statusName = $bcState['status'] ?? null;

    if ($is_forward && $user_step === 'none' && $statusName === null) {
        $out = "<b>📥 Forward qilingan xabar tahlili:</b>\n\n";
        $out .= parseForwardSourceInfo($message);

        $entities = array_merge($message['entities'] ?? [], $message['caption_entities'] ?? []);
        $custom_emoji_ids = [];
        foreach ($entities as $ent) {
            if (isset($ent['type']) && $ent['type'] === 'custom_emoji' && !empty($ent['custom_emoji_id'])) {
                $custom_emoji_ids[] = $ent['custom_emoji_id'];
            }
        }
        if (isset($message['sticker']['custom_emoji_id'])) {
            $custom_emoji_ids[] = $message['sticker']['custom_emoji_id'];
        }

        if (preg_match_all('/\b\d{10,20}\b/', $full_text, $num_matches)) {
            foreach ($num_matches[0] as $n_id) {
                $custom_emoji_ids[] = $n_id;
            }
        }

        if (!empty($custom_emoji_ids)) {
            $custom_emoji_ids = array_values(array_unique($custom_emoji_ids));
            $out .= "\n<b>💎 Xabardagi Premium Emojilar (" . count($custom_emoji_ids) . " ta):</b>\n\n";

            list($formatted_list, $unique_packs) = processEmojiStickersList($custom_emoji_ids);
            $out .= $formatted_list;
        } else {
            $out .= "\nℹ️ <i>Ushbu forward qilingan xabarda maxsus (Premium) emojilar topilmadi. Oddiy emojilar (Unicode) Telegram’da unikal ID ga ega bo'lmaydi.</i>";
            $unique_packs = [];
        }

        $reply_markup = $removeKeyboard;
        if (!empty($custom_emoji_ids)) {
            $sess_id = createPackSession($unique_packs, $out, $custom_emoji_ids);
            $reply_markup = renderSelectedEmojisExportKeyboard($sess_id, $custom_emoji_ids, $unique_packs);
        } elseif (count($unique_packs) === 1) {
            $reply_markup = renderPackExportKeyboard($unique_packs[0]);
        } elseif (count($unique_packs) > 1) {
            $sess_id = createPackSession($unique_packs, $out);
            $reply_markup = json_encode([
                'inline_keyboard' => [
                    [['text' => "🎛️ Emoji Packlar Menyusi & Eksport (" . count($unique_packs) . " ta pack)", 'callback_data' => "choose_pack_" . $sess_id]]
                ]
            ]);
        }

        $msg_data = [
            'chat_id' => $chat_id,
            'text' => $out,
            'parse_mode' => 'HTML',
            'reply_markup' => $reply_markup
        ];
        bot('sendMessage', $msg_data);
        return;
    }

    if (strpos($text, '/start') === 0) {
        setUserStep($from_id, 'none');
        $param = trim(substr($text, 6));

        if (!empty($param) && strpos($param, 'pack_') === 0) {
            $full_text = "t.me/addemoji/" . substr($param, 5);
        } else {
            $name_display = htmlspecialchars($first_name);
            $msg = "✨ <b>Assalomu alaykum</b> <b>{$name_display}</b>!\n\n" .
                   "Botga quyidagilardan birini yuboring:\n\n" .
                   "📦 <b>Emoji pack havolasi:</b> (masalan: <code>t.me/addemoji/pack_name</code>)\n" .
                   "✨ <b>Premium emoji:</b> istalgan maxsus emojini to'g'ridan-to'g'ri yuboring\n" .
                   "🔍 <b>Emoji ID raqami:</b> masalan <code>54321987654321</code>\n" .
                   "📥 <b>Forward qilingan xabar:</b> kanal, guruh, bot yoki foydalanuvchi xabarini uzating";

            $start_kb = json_encode([
                'inline_keyboard' => [
                    [['text' => "🔍 Inline rejimda foydalanish", 'switch_inline_query_current_chat' => ""]]
                ]
            ]);

            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => $msg,
                'parse_mode' => 'HTML',
                'reply_markup' => $start_kb
            ]);
            return;
        }
    }

    if (($text === '/admin' || $text === '/panel') && $from_id == ADMIN_ID) {
        setUserStep($from_id, 'none');
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => renderAdminMainText(),
            'parse_mode' => 'HTML',
            'reply_markup' => renderAdminMainKeyboard()
        ]);
        return;
    }

    if ($from_id == ADMIN_ID) {
        if ($text === "⚡ Texnik Tanaffusni Yoqish" || $text === "🟢 Texnik Tanaffusni O'chirish") {
            setUserStep($from_id, 'none');
            clearBroadcastState($chat_id);
            $new_status = toggleMaintenanceMode();
            $msg_text = $new_status ? "⚡ Texnik tanaffus yoqildi! Endi oddiy foydalanuvchilar botdan foydalana olishmaydi." : "🟢 Texnik tanaffus o'chirildi! Bot barcha uchun aktivlashtirildi.";
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => "<b>{$msg_text}</b>\n\n" . renderAdminMainText(),
                'parse_mode' => 'HTML',
                'reply_markup' => renderAdminMainKeyboard()
            ]);
            return;
        }

// Ushbu kod @education_coders kanali tomonidan tarqatilgan.
        if ($text === "🚫 Emoji Pack Taqiqlash") {
            clearBroadcastState($chat_id);
            setUserStep($from_id, 'send_ban_input');
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => "<b>🚫 Emoji Packni Taqiqlash</b>\n\nIltimos, taqiqlamoqchi bo'lgan <b>Emoji Pack havolasi</b> (masalan: <code>t.me/addemoji/pack_name</code>) yoki <b>Pack nomi</b> (masalan: <code>pack_name</code>) yuboring:\n\n<i>(Jarayonni bekor qilish uchun /cancel yuboring)</i>",
                'parse_mode' => 'HTML',
                'reply_markup' => renderAdminMainKeyboard()
            ]);
            return;
        }

        if ($text === "📋 Taqiqlanganlar Ro'yxati") {
            setUserStep($from_id, 'none');
            clearBroadcastState($chat_id);
            $resp = getBannedListResponse();
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => $resp['text'],
                'parse_mode' => 'HTML',
                'reply_markup' => renderAdminMainKeyboard()
            ]);
            return;
        }

        if ($text === "📢 Xabar Yuborish (Broadcast)") {
            setUserStep($from_id, 'none');
            clearBroadcastState($chat_id);
            $step = bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => "🔧 <b>Admin panel — Xabar yuborish bo'limi</b>\n\n📨 <b>1-qadam: Xabar matnini kiriting:</b>\n\n<i>Matn bo'lmasa, <b>O'tkazib yuborish</b> tugmasini bosing.</i>",
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode(['inline_keyboard' => [
                    [['text' => "⏭ O'tkazib yuborish", 'callback_data' => 'bc_skip_text']],
                    [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']]
                ]])
            ]);
            saveBroadcastState($chat_id, 'waiting_text', ['step1_mid' => $step->result->message_id ?? null]);
            return;
        }

        if ($text === "❌ Admin Paneldan Chiqish") {
            setUserStep($from_id, 'none');
            clearBroadcastState($chat_id);
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => "❌ Admin paneldan chiqildi.",
                'reply_markup' => $removeKeyboard
            ]);
            return;
        }
    }

    if (($text === '/ban' || $text === '/block') && $from_id == ADMIN_ID) {
        clearBroadcastState($chat_id);
        setUserStep($from_id, 'send_ban_input');
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => "<b>🚫 Emoji Packni Taqiqlash</b>\n\nIltimos, taqiqlamoqchi bo'lgan <b>Emoji Pack havolasi</b> (masalan: <code>t.me/addemoji/pack_name</code>) yoki <b>Pack nomi</b> (masalan: <code>pack_name</code>) yuboring:\n\n<i>(Jarayonni bekor qilish uchun /cancel yuboring)</i>",
            'parse_mode' => 'HTML',
            'reply_markup' => $removeKeyboard
        ]);
        return;
    }

    if ($text === '/banlist' && $from_id == ADMIN_ID) {
        setUserStep($from_id, 'none');
        clearBroadcastState($chat_id);
        $resp = getBannedListResponse();
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => $resp['text'],
            'parse_mode' => 'HTML',
            'reply_markup' => $resp['reply_markup']
        ]);
        return;
    }

    if (strpos($text, '/unban') === 0 && $from_id == ADMIN_ID) {
        setUserStep($from_id, 'none');
        clearBroadcastState($chat_id);
        $param = trim(substr($text, 6));
        if (!empty($param)) {
            if (is_numeric($param)) {
                unbanItemById(intval($param));
            } else {
                unbanPack($param);
            }
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => "✅ <b>{$param}</b> taqiqi olib tashlandi!",
                'parse_mode' => 'HTML'
            ]);
        } else {
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => "ℹ️ Foydalanish: <code>/unban pack_name</code>",
                'parse_mode' => 'HTML'
            ]);
        }
        return;
    }

    if ($user_step === 'send_ban_input' && $from_id == ADMIN_ID) {
        $admin_menu_buttons = [
            "⚡ Texnik Tanaffusni Yoqish",
            "🟢 Texnik Tanaffusni O'chirish",
            "🚫 Emoji Pack Taqiqlash",
            "📋 Taqiqlanganlar Ro'yxati",
            "📢 Xabar Yuborish (Broadcast)",
            "❌ Admin Paneldan Chiqish"
        ];

        if ($text === '/cancel' || $text === '/admin') {
            setUserStep($from_id, 'none');
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => "❌ Taqiqlash bekor qilindi.",
                'reply_markup' => renderAdminBanKeyboard()
            ]);
            return;
        }

        if (in_array($text, $admin_menu_buttons) || (strpos($text, '/') === 0 && $text !== '/cancel')) {
            setUserStep($from_id, 'none');
        } else {
            $val = '';
            if (preg_match('/(?:addemoji|addstickers)\/([a-zA-Z0-9_]+)/i', $text, $m)) {
                $val = $m[1];
            } else {
                $val = preg_replace('/[^a-zA-Z0-9_]/', '', trim($text));
            }

            if (!empty($val)) {
                if (isPackBanned($val)) {
                    bot('sendMessage', [
                        'chat_id' => $chat_id,
                        'text' => "⚠️ <b>Ushbu Emoji Pack (<code>{$val}</code>) allaqachon taqiqlanganlar ro'yxatida mavjud!</b>",
                        'parse_mode' => 'HTML',
                        'reply_markup' => renderAdminBanKeyboard()
                    ]);
                    setUserStep($from_id, 'none');
                    return;
                }

                $set_res = bot('getStickerSet', ['name' => $val]);
                if ($set_res && $set_res->ok && !empty($set_res->result)) {
                    $set = $set_res->result;
                    $p_title = htmlspecialchars($set->title ?? $val);
                    $p_count = count($set->stickers ?? []);

                    banPack($val);
                    setUserStep($from_id, 'none');

                    $ban_success_btn = json_encode([
                        'inline_keyboard' => [
                            [['text' => "➕ Yana taqiqlash", 'callback_data' => "admin_start_ban"]],
                            [['text' => "📋 Taqiqlangan Packlar Ro'yxati", 'callback_data' => "admin_list_banned"]],
                            [['text' => "🔙 Admin Menyu", 'callback_data' => "admin_ban_section"]]
                        ]
                    ]);

                    bot('sendMessage', [
                        'chat_id' => $chat_id,
                        'text' => "✅ <b>Emoji Pack muvaffaqiyatli taqiqlandi!</b>\n\n" .
                                  "• <b>Sarlavha:</b> {$p_title}\n" .
                                  "• <b>Pack Nomi:</b> <code>{$val}</code>\n" .
                                  "• <b>Emojilar Soni:</b> {$p_count} ta\n" .
                                  "• <b>Havola:</b> <code>t.me/addemoji/{$val}</code>\n\n" .
                                  "Foydalanuvchilar ushbu packni tahlil qila olishmaydi.",
                        'parse_mode' => 'HTML',
                        'reply_markup' => $ban_success_btn
                    ]);
                } else {
                    bot('sendMessage', [
                        'chat_id' => $chat_id,
                        'text' => "❌ <b>Bunday Emoji Pack Telegram'da topilmadi!</b>\n\nIltimos, pack nomi (<code>{$val}</code>) yoki havolasi to'g'riligini tekshirib qaytadan yuboring:\n\n<i>(Jarayonni bekor qilish uchun /cancel yuboring)</i>",
                        'parse_mode' => 'HTML'
                    ]);
                }
            } else {
                bot('sendMessage', [
                    'chat_id' => $chat_id,
                    'text' => "❌ Noto'g'ri pack nomi yoki havola kiritildi. Qaytadan yuboring yoki /cancel bosing."
                ]);
            }
            return;
        }
    }


    if ($from_id == ADMIN_ID) {
        $bcState = getBroadcastState($chat_id);
        $statusName = $bcState['status'] ?? null;

        if ($text === '/broadcast' || $text === '/send') {
            clearBroadcastState($chat_id);
            $step = bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => "🔧 <b>Admin panel — Xabar yuborish bo'limi</b>\n\n📨 <b>1-qadam: Xabar matnini kiriting:</b>\n\n<i>Matn bo'lmasa, <b>O'tkazib yuborish</b> tugmasini bosing.</i>",
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode(['inline_keyboard' => [
                    [['text' => "⏭ O'tkazib yuborish", 'callback_data' => 'bc_skip_text']],
                    [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']]
                ]])
            ]);
            saveBroadcastState($chat_id, 'waiting_text', ['step1_mid' => $step->result->message_id ?? null]);
            return;
        }

        if ($statusName !== null && ($text === '/cancel' || $text === '/admin')) {
            clearBroadcastState($chat_id);
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => "❌ Xabar yuborish bekor qilindi.",
                'reply_markup' => renderAdminMainKeyboard()
            ]);
            return;
        }

        if ($statusName === 'waiting_text') {
            bot('deleteMessage', ['chat_id' => $chat_id, 'message_id' => $message['message_id'] ?? 0]);
            bot('deleteMessage', ['chat_id' => $chat_id, 'message_id' => $bcState['data']['step1_mid'] ?? 0]);

            $step = bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => "📨 <b>2-qadam: Media yuboring:</b>\n\n<i>(Rasm, Video, Fayl/Hujjat, GIF animatsiya, Musiqa/Audio yoki Ovozli xabar yuborishingiz mumkin)\n\nMedia bo'lmasa, <b>O'tkazib yuborish</b> tugmasini bosing.</i>",
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode(['inline_keyboard' => [
                    [['text' => "⏭ O'tkazib yuborish", 'callback_data' => 'bc_skip_media']],
                    [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']]
                ]])
            ]);
            saveBroadcastState($chat_id, 'waiting_media', [
                'bc_text' => $full_text,
                'step2_mid' => $step->result->message_id ?? null,
            ]);
            return;
        }

        if ($statusName === 'waiting_media') {
            $hasMedia = false;
            $mediaData = $bcState['data'];

            if (isset($message['photo'])) {
                $photo = end($message['photo']);
                $mediaData['bc_photo'] = $photo['file_id'];
                $hasMedia = true;
            } elseif (isset($message['video'])) {
                $mediaData['bc_video'] = $message['video']['file_id'];
                $hasMedia = true;
            } elseif (isset($message['document'])) {
                $mediaData['bc_doc'] = $message['document']['file_id'];
                $hasMedia = true;
            } elseif (isset($message['animation'])) {
                $mediaData['bc_gif'] = $message['animation']['file_id'];
                $hasMedia = true;
            } elseif (isset($message['audio'])) {
                $mediaData['bc_audio'] = $message['audio']['file_id'];
                $hasMedia = true;
            } elseif (isset($message['voice'])) {
                $mediaData['bc_voice'] = $message['voice']['file_id'];
                $hasMedia = true;
            }

            if (!$hasMedia) {
                bot('deleteMessage', ['chat_id' => $chat_id, 'message_id' => $message['message_id'] ?? 0]);
                bot('sendMessage', [
                    'chat_id' => $chat_id,
                    'text' => "⚠️ <b>Iltimos, faqat media fayl yuboring!</b>\n\n<i>(Rasm, Video, Fayl/Hujjat, GIF animatsiya, Musiqa/Audio yoki Ovozli xabar yuborishingiz kerak)\n\nMedia bo'lmasa, <b>O'tkazib yuborish</b> tugmasini bosing.</i>",
                    'parse_mode' => 'HTML',
                    'reply_markup' => json_encode(['inline_keyboard' => [
                        [['text' => "⏭ O'tkazib yuborish", 'callback_data' => 'bc_skip_media']],
                        [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']]
                    ]])
                ]);
                return;
            }

            bot('deleteMessage', ['chat_id' => $chat_id, 'message_id' => $message['message_id'] ?? 0]);
            bot('deleteMessage', ['chat_id' => $chat_id, 'message_id' => $bcState['data']['step2_mid'] ?? 0]);

            $step = bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => "📨 <b>3-qadam: Tugma (Inline Button) qo'shasizmi?</b>",
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode(['inline_keyboard' => [
                    [['text' => "🔗 Tugma qo'shish", 'callback_data' => 'bc_add_btn']],
                    [['text' => '⏭ Tugmasiz', 'callback_data' => 'bc_no_btn']],
                    [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']]
                ]])
            ]);
            $mediaData['step3_mid'] = $step->result->message_id ?? null;
            saveBroadcastState($chat_id, 'waiting_btn_choice', $mediaData);
            return;
        }

        if ($statusName === 'waiting_btn_text') {
            bot('deleteMessage', ['chat_id' => $chat_id, 'message_id' => $message['message_id'] ?? 0]);
            bot('deleteMessage', ['chat_id' => $chat_id, 'message_id' => $bcState['data']['step4_mid'] ?? 0]);

            $btnData = $bcState['data'];
            $btnData['bc_buttons_raw'] = $full_text;

            $replyMarkup = parseBroadcastKeyboard($full_text);
            $preview = sendBroadcastPayload($chat_id, $btnData, $replyMarkup);
            $pMid = $preview->result->message_id ?? null;

            $confirm = bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => "❓ <b>Ushbu xabar barcha a'zolarga tarqatilsinmi?</b>",
                'parse_mode' => 'HTML',
                'reply_to_message_id' => $pMid,
                'reply_markup' => json_encode(['inline_keyboard' => [[
                    ['text' => '✅ Ha, yuborilsin', 'callback_data' => 'bc_confirm'],
                    ['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']
                ]]])
            ]);
            $btnData['preview_mid'] = $pMid;
            $btnData['confirm_mid'] = $confirm->result->message_id ?? null;
            saveBroadcastState($chat_id, 'preview', $btnData);
            return;
        }
    }

    $entities = array_merge($message['entities'] ?? [], $message['caption_entities'] ?? []);
    $custom_emoji_ids = [];
    foreach ($entities as $ent) {
        if (isset($ent['type']) && $ent['type'] === 'custom_emoji' && !empty($ent['custom_emoji_id'])) {
            $custom_emoji_ids[] = $ent['custom_emoji_id'];
        }
    }
    if (isset($message['sticker']['custom_emoji_id'])) {
        $custom_emoji_ids[] = $message['sticker']['custom_emoji_id'];
    }

    if (!empty($custom_emoji_ids)) {
        $custom_emoji_ids = array_values(array_unique($custom_emoji_ids));
        $resp = "<b>💎 Topilgan Premium Emojilar ma'lumotlari:</b>\n\n";

        list($formatted_list, $unique_packs) = processEmojiStickersList($custom_emoji_ids);
        $resp .= $formatted_list;

        $sess_id = createPackSession($unique_packs, $resp, $custom_emoji_ids);
        $reply_markup = renderSelectedEmojisExportKeyboard($sess_id, $custom_emoji_ids, $unique_packs);

        $msg_payload = [
            'chat_id' => $chat_id,
            'text' => $resp,
            'parse_mode' => 'HTML',
            'reply_markup' => $reply_markup
        ];
        bot('sendMessage', $msg_payload);
        return;
    }

// Ushbu kod @education_coders kanali tomonidan tarqatilgan.

    preg_match_all('/(?:addemoji|addstickers)\/([a-zA-Z0-9_]+)/i', $full_text, $link_matches);
    if (!empty($link_matches[1]) && count($link_matches[1]) > 1) {
        $count_packs = count($link_matches[1]);
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => "⚠️ <b>Iltimos, Emoji Pack havolalarini bittalab yuboring!</b>\n\nSiz bitta xabarda <b>{$count_packs} ta emoji pack</b> havolasini yubordingiz. Har bir packni to'liq tahlil qilish va eksport fayllarini tayyorlash uchun iltimos ularni <b>bittalab (alohida xabar ko'rinishida)</b> yuboring.",
            'parse_mode' => 'HTML',
            'reply_markup' => $removeKeyboard
        ]);
        return;
    }

    if (empty($link_matches[1]) && !preg_match('/\b\d{10,20}\b/', $text)) {
        $lines = array_values(array_filter(array_map('trim', explode("\n", $text))));
        if (count($lines) > 1) {
            $valid_packs_found = 0;
            foreach ($lines as $line) {
                if (preg_match('/^[a-zA-Z0-9_]{3,64}$/', $line) && !preg_match('/^\d+$/', $line) && strpos($line, '/') !== 0) {
                    $chk = bot('getStickerSet', ['name' => $line]);
                    if ($chk && $chk->ok) {
                        $valid_packs_found++;
                    }
                }
            }
            if ($valid_packs_found > 1) {
                bot('sendMessage', [
                    'chat_id' => $chat_id,
                    'text' => "⚠️ <b>Iltimos, Emoji Pack nomlarini bittalab yuboring!</b>\n\nSiz bitta xabarda <b>{$valid_packs_found} ta emoji pack</b> nomini yubordingiz. Har bir packni to'liq tahlil qilish va eksport fayllarini tayyorlash uchun iltimos ularni <b>bittalab (alohida xabar ko'rinishida)</b> yuboring.",
                    'parse_mode' => 'HTML',
                    'reply_markup' => $removeKeyboard
                ]);
                return;
            }
        }
    }

    $pack_name = null;
    if (!empty($link_matches[1])) {
        $pack_name = $link_matches[1][0];
    } elseif (!preg_match('/\b\d{10,20}\b/', $text)) {
        $clean_text = trim($text);
        if (preg_match('/^[a-zA-Z0-9_]{3,64}$/', $clean_text) && !preg_match('/^\d+$/', $clean_text) && strpos($clean_text, '/') !== 0) {
            $check_set = bot('getStickerSet', ['name' => $clean_text]);
            if ($check_set && $check_set->ok) {
                $pack_name = $clean_text;
            }
        }
    }

    if ($pack_name !== null) {
        if (isPackBanned($pack_name)) {
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => "⛔️ <b>Ushbu Emoji Pack taqiqlangan!</b>\n\nUshbu emoji pack (<code>t.me/addemoji/{$pack_name}</code>) admin tomonidan taqiqlanganligi sababli ma'lumotlar va emoji ID lar ko'rsatilmadi.",
                'parse_mode' => 'HTML',
                'reply_markup' => $removeKeyboard
            ]);
            return;
        }

        $set_res = bot('getStickerSet', ['name' => $pack_name]);

        if ($set_res && $set_res->ok) {
            $set = $set_res->result;
            $title = htmlspecialchars($set->title);
            $total_count = count($set->stickers);
            logPackAnalysis($pack_name, $total_count);

            $emoji_lines = [];
            if (!empty($set->stickers)) {
                foreach ($set->stickers as $stk_item) {
                    $c_id = $stk_item->custom_emoji_id ?? null;
                    $e_char = $stk_item->emoji ?? '✨';
                    if ($c_id) {
                        $emoji_lines[] = "<tg-emoji emoji-id=\"{$c_id}\">{$e_char}</tg-emoji> <code>{$c_id}</code>";
                    }
                }
            }

            $chunk_size = 40;
            $chunks = !empty($emoji_lines) ? array_chunk($emoji_lines, $chunk_size) : [[]];
            $total_chunks = count($chunks);

            foreach ($chunks as $c_idx => $chunk) {
                if ($c_idx === 0) {
                    $msg_text = "🎏 <b>{$title}</b>\n" .
                                "💫 <i>Premium Custom Emoji Pack</i>\n" .
                                "💎 <b>Jami: {$total_count} ta emoji</b>\n\n" .
                                implode("\n", $chunk);
                } else {
                    $msg_text = "📦 <i>davomi...</i>\n\n" . implode("\n", $chunk);
                }

                $payload = [
                    'chat_id' => $chat_id,
                    'text' => $msg_text,
                    'parse_mode' => 'HTML'
                ];

                if ($c_idx === $total_chunks - 1) {
                    $payload['reply_markup'] = renderPackExportKeyboard($pack_name);
                }

                bot('sendMessage', $payload);
            }
        } else {
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => "❌ Emoji pack topilmadi yoki havola xato kiritildi.",
                'reply_markup' => $removeKeyboard
            ]);
        }
        return;
    }

    preg_match_all('/\b\d{10,20}\b/', $text, $num_matches);
    if (!empty($num_matches[0]) && count($num_matches[0]) > 0 && !preg_match('/(?:addemoji|addstickers)/i', $full_text)) {
        $found_ids = array_values(array_unique($num_matches[0]));
        $s_info = "<b>🔍 Premium Emoji Qidiruv Natijasi (" . count($found_ids) . " ta ID):</b>\n\n";
        $unique_packs = [];

        $string_ids = array_map('strval', $found_ids);
        $emoji_res = bot('getCustomEmojiStickers', ['custom_emoji_ids' => json_encode($string_ids)]);

        $stickers_by_id = [];
        if ($emoji_res && $emoji_res->ok && !empty($emoji_res->result)) {
            foreach ($emoji_res->result as $stk_item) {
                if (!empty($stk_item->custom_emoji_id)) {
                    $stickers_by_id[strval($stk_item->custom_emoji_id)] = $stk_item;
                }
            }
        }

        foreach ($found_ids as $idx => $search_id) {
            $num = $idx + 1;
            $stk = $stickers_by_id[strval($search_id)] ?? null;

            if ($stk) {
                $char = $stk->emoji ?? '❓';
                $fmt = !empty($stk->is_animated) ? "Animatsiyali 🎬" : (!empty($stk->is_video) ? "Video 📹" : "Statik 🖼");

                if (!empty($stk->set_name) && isPackBanned($stk->set_name)) {
                    $s_info .= "<b>#{$num}</b> ⛔️ <b>Ushbu Emoji Pack (<code>t.me/addemoji/{$stk->set_name}</code>) admin tomonidan taqiqlangan!</b>\n\n";
                    continue;
                }

                $s_info .= "<b>#{$num} {$char}</b>\n" .
                           "• <b>Emoji ID:</b> <code>{$search_id}</code>\n" .
                           "• <b>Format:</b> {$fmt}\n" .
                           "• <b>HTML Teg:</b> <code>&lt;tg-emoji emoji-id=\"{$search_id}\"&gt;{$char}&lt;/tg-emoji&gt;</code>\n";
                if (!empty($stk->set_name)) {
                    $s_info .= "• <b>Pack Nomi:</b> <code>{$stk->set_name}</code>\n";
                    $unique_packs[] = $stk->set_name;
                }
                $s_info .= "\n";
            } else {
                $s_info .= "<b>#{$num} Emoji ID:</b> <code>{$search_id}</code> <i>(Emoji topilmadi)</i>\n\n";
            }
        }

        $unique_packs = array_values(array_unique($unique_packs));
        $sess_id = createPackSession($unique_packs, $s_info, $found_ids);
        $reply_markup = renderSelectedEmojisExportKeyboard($sess_id, $found_ids, $unique_packs);

        $msg_payload = [
            'chat_id' => $chat_id,
            'text' => $s_info,
            'parse_mode' => 'HTML',
            'reply_markup' => $reply_markup
        ];

        bot('sendMessage', $msg_payload);
        return;
    }

    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "💎 Premium emoji yuboring, <code>t.me/addemoji/...</code> havolasini kiriting, ID raqam yuboring yoki xabarni forward qiling.",
        'parse_mode' => 'HTML',
        'reply_markup' => $removeKeyboard
    ]);
}

// Ushbu kod @education_coders kanali tomonidan tarqatilgan.
$content = file_get_contents('php://input');
if (!empty($content)) {
    $update = json_decode($content, true);
    if ($update) {
        processUpdate($update);
    }
} elseif (!empty($_SERVER['HTTP_HOST'])) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'https';
    $host = $_SERVER['HTTP_HOST'];
    $current_file = basename(__FILE__);
    $script = !empty($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/' . $current_file;
    $auto_webhook_url = "{$scheme}://{$host}{$script}";

    header('Content-Type: text/html; charset=utf-8');
    $res = bot('setWebhook', ['url' => $auto_webhook_url]);
    if ($res && isset($res->ok) && $res->ok) {
        echo "<div style='font-family: sans-serif; padding: 20px; border-radius: 8px; background: #e8f5e9; color: #2e7d32;'>";
        echo "<h2>✅ Webhook Muvaffaqiyatli O'rnatildi!</h2>";
        echo "<p>Fayl nomi (<code>{$current_file}</code>) va to'liq manzil avtomatik aniqlandi:</p>";
        echo "<p><code style='background: #fff; padding: 6px 12px; border-radius: 4px; border: 1px solid #c8e6c9;'>{$auto_webhook_url}</code></p>";
        echo "<p> Telegram Bot endi to'liq faol va kelayotgan barcha xabarlarga javob beradi!</p>";
        echo "</div>";
    } else {
        $err = htmlspecialchars($res->description ?? 'Noma\'lum xatolik');
        echo "<div style='font-family: sans-serif; padding: 20px; border-radius: 8px; background: #ffebee; color: #c62828;'>";
        echo "<h2>❌ Webhook O'rnatishda Xatolik!</h2>";
        echo "<p>Aniqlangan manzil: <code>{$auto_webhook_url}</code></p>";
        echo "<p><b>Sababi:</b> {$err}</p>";
        echo "</div>";
    }
    exit;
}
