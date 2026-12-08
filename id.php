<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$token = "BOT_TOKENI";
$bot_username = "BOT_USERNAME";
$api = "https://api.telegram.org/bot$token/";
$cache_file = __DIR__ . "/photo_cache.json";
$users_dir = __DIR__ . "/users/";
$stats_file = __DIR__ . "/bot_stats.json";
$admin_file = __DIR__ . "/admin_states.json";

$update = json_decode(file_get_contents("php://input"), true);

$admin_ids = [7497765846];

function isAdmin($user_id) {
    global $admin_ids;
    return in_array((int)$user_id, $admin_ids);
}

function loadJSON($file) {
    return file_exists($file) ? (json_decode(file_get_contents($file), true) ?: []) : [];
}

function saveJSON($file, $data) {
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function loadAdminStates() {
    global $admin_file;
    return loadJSON($admin_file);
}

function saveAdminState($chat_id, $status, $data = []) {
    global $admin_file;
    $states = loadJSON($admin_file);
    $states[$chat_id] = ["status" => $status, "data" => $data, "time" => time()];
    saveJSON($admin_file, $states);
}

function getAdminState($chat_id) {
    global $admin_file;
    $states = loadJSON($admin_file);
    return $states[$chat_id] ?? ["status" => null, "data" => []];
}

function clearAdminState($chat_id) {
    global $admin_file;
    $states = loadJSON($admin_file);
    unset($states[$chat_id]);
    saveJSON($admin_file, $states);
}

function loadUser($user_id) {
    global $users_dir;
    $file = $users_dir . "$user_id.json";
    return file_exists($file) ? (json_decode(file_get_contents($file), true) ?: []) : [];
}

function saveUser($user_id, $data) {
    global $users_dir;
    if (!is_dir($users_dir)) mkdir($users_dir, 0777, true);
    saveJSON($users_dir . "$user_id.json", $data);
}

function loadUserLang($user_id) {
    return "uz";
}

function trackUser($user_id, $name, $username) {
    $user = loadUser($user_id);
    if (!isset($user["first_use"])) $user["first_use"] = date("Y-m-d H:i:s");
    $user["name"] = $name;
    $user["username"] = $username;
    $user["total_use"] = ($user["total_use"] ?? 0) + 1;
    saveUser($user_id, $user);
}

function loadAllUsers() {
    global $users_dir;
    $users = [];
    if (is_dir($users_dir)) {
        foreach (glob($users_dir . "*.json") as $file) {
            $uid = basename($file, ".json");
            $data = json_decode(file_get_contents($file), true);
            if ($data) $users[$uid] = $data;
        }
    }
    return $users;
}

function loadStats() {
    global $stats_file;
    return loadJSON($stats_file);
}

function saveStats($data) {
    global $stats_file;
    saveJSON($stats_file, $data);
}

function trackUsage($user_id) {
    $stats = loadStats();
    $today = date("Y-m-d");
    if (!isset($stats["users"])) $stats["users"] = [];
    if (!isset($stats["users"][$user_id])) $stats["users"][$user_id] = [];
    if (!isset($stats["users"][$user_id][$today])) $stats["users"][$user_id][$today] = 0;
    $stats["users"][$user_id][$today]++;
    $stats["total"] = ($stats["total"] ?? 0) + 1;
    saveStats($stats);
}

function getGlobalStats() {
    $stats = loadStats();
    $now = time();
    $total = $stats["total"] ?? 0;
    $h24 = $d7 = $d30 = $d365 = 0;
    $daily = $weekly = $monthly = [];
    foreach ($stats["users"] ?? [] as $user_stats) {
        foreach ($user_stats as $date => $count) {
            $date_time = strtotime($date);
            $diff = ($now - $date_time) / 86400;
            if ($diff <= 1) $h24 += $count;
            if ($diff <= 7) $d7 += $count;
            if ($diff <= 30) $d30 += $count;
            if ($diff <= 365) $d365 += $count;
            $daily[$date] = ($daily[$date] ?? 0) + $count;
            $month = date("Y-m", $date_time);
            $monthly[$month] = ($monthly[$month] ?? 0) + $count;
        }
    }
    arsort($daily);
    arsort($monthly);
    return compact("total", "h24", "d7", "d30", "d365", "daily", "monthly");
}

function getActiveUsers($days = 1) {
    $stats = loadStats();
    $now = time();
    $active = [];
    foreach ($stats["users"] ?? [] as $uid => $user_stats) {
        $count = 0;
        foreach ($user_stats as $date => $c) {
            if (($now - strtotime($date)) / 86400 <= $days) $count += $c;
        }
        if ($count > 0) $active[$uid] = $count;
    }
    arsort($active);
    return $active;
}

function getMostActiveUsers($limit = 10) {
    $stats = loadStats();
    $totals = [];
    foreach ($stats["users"] ?? [] as $uid => $user_stats) {
        $totals[$uid] = array_sum($user_stats);
    }
    arsort($totals);
    return array_slice($totals, 0, $limit, true);
}

$translations = [
    "uz" => [
        "welcome" => "👋 Salom, %name% ! Xush kelibsiz!\n\nBuyruqlarni ko'rish uchun - /help\n\n",
        "your_info" => "ℹ️ SIZNING MA'LUMOTINGIZ\n\n",
        "name" => "👤 Ism: %name%\n",
        "username" => "🌀 Username: @%username%\n",
        "id" => "🆔 ID: %id%\n",
        "lang" => "🌐 Til: O'zbek\n",
        "select_lang" => "🌐 Til: O'zbek",
        "lang_set" => "✅ Til: O'zbek",
        "user_info" => "👤 Foydalanuvchi ma'lumoti:\n\n",
        "nickname" => "📛 Nomi: %name%\n",
        "username_field" => "🌀 Username: %username%\n",
        "id_field" => "🆔 ID: %id%\n",
        "premium" => "⭐ Premium: ✅\n",
        "photo_yes" => "📷 Rasm: ✅",
        "photo_no" => "📷 Rasm: ❌",
        "no_username" => "Yo'q",
        "forward_disabled" => "⚠️ Foydalanuvchi uzatishni yopib qo'ygan.\nIltimos, menyudan foydalaning.",
        "forward_info" => "📤 Forward xabar orqali ma'lumot:\n\n",
        "forward_chat" => "📤 Forward orqali ma'lumot olindi:\n\n",
        "chat_name" => "📌 Nomi: %name%\n",
        "chat_username" => "🌀 Username: %username%\n",
        "chat_id" => "🆔 ID: %id%\n",
        "chat_type" => "📂 Turi: %type%",
        "not_found" => "❌ Topilmadi",
        "photo_not_found" => "📷 Rasm topilmadi",
        "photo_download_error" => "📷 Rasm yuklab olinmadi",
        "copy_id" => "📋 Copy ID",
        "share_id" => "📤 Share ID",
        "download_photo" => "📥 Rasmni yuklab olish",
        "group" => "👥 Guruh",
        "channel" => "📣 Kanal",
        "forum" => "💬 Forum",
        "my_group" => "👥 Mening guruhim",
        "my_channel" => "📣 Mening kanalim",
        "my_forum" => "💬 Mening forumim",
        "private" => "👤 Foydalanuvchi",
        "supergroup" => "👥 Supergrupp",
        "forward_user" => "👤 Forward foydalanuvchi",
        "chat_info" => "📋 %type% ma'lumoti:\n\n",
        "btn_user" => "👤 User",
        "btn_premium" => "⭐ Premium",
        "btn_bot" => "👽 Bot",
        "btn_group" => "👥 Group",
        "btn_channel" => "📣 Channel",
        "btn_forum" => "💬 Forum",
        "btn_my_group" => "👥 My Group",
        "btn_my_channel" => "📣 My Channel",
        "btn_my_forum" => "💬 My Forum",
        "help_title" => "╔══════════════════════╗\n║       📖 HELP       ║\n╚══════════════════════╝\n\n",
        "help_cmd" => "🔧 BUYRUQLAR:\n┌─────────────────────┐\n",
        "help_start" => "│ /start — Botni ishga tushirish\n",
        "help_help" => "│ /help — Yordam olish\n",
        "help_me" => "│ /me — O'zingiz haqida\n",
        "help_stats" => "│ /user_statistics — Statistika\n",
        "help_admin" => "│ /admin — Admin panel\n└─────────────────────┘\n\n",
        "help_usage" => "💡 Foydalanish:\n┌─────────────────────┐\n│ 1️⃣ Tugmalardan birini bosing\n│ 2️⃣ Kerakli foydalanuvchi yoki\n│     guruhni tanlang\n│ 3️⃣ ID avtomatik aniqlanadi\n│ 4️⃣ 📋 Copy ID — ID ni nusxalash\n│ 5️⃣ 📤 Share ID — ID ni ulashish\n│ 6️⃣ 📥 Rasm — Profil rasmini olish\n└─────────────────────┘\n\n",
        "me_title" => "👤 MEN HAQIMDA\n\n",
        "me_name" => "📛 Ism: %name%\n",
        "me_username" => "🌀 Username: @%username%\n",
        "me_id" => "🆔 ID: %id%\n",
        "me_lang" => "🌐 Til: O'zbek\n",
        "me_first_use" => "📅 Birinchi foydalanish: %date%\n",
        "me_total_use" => "📊 Umumiy foydalanish: %count% marta",
        "stats_title" => "#user_statistics\n\n",
        "stats_total" => "👤 Umumiy botdan foydalanish soni — %total% ta\n\n",
        "stats_24h" => "• Oxirgi 24 soatda — %h24% ta\n",
        "stats_7d" => "• Oxirgi 1 haftada — %d7% ta\n",
        "stats_30d" => "• Oxirgi 1 oyda — %d30% ta\n",
        "stats_365d" => "• Oxirgi 1 yilda — %d365% ta\n\n",
        "stats_user" => "📊 %name% statistikasi\n\n",
        "stats_desc" => "Ma'lumotlar to'g'ri bajarilgan jarayonalardan olindi.",

        "admin_title" => "🔧 <b>ADMIN PANEL</b>\n\n📊 Bot statistikasi:\n• Foydalanuvchilar: %users%\n• Jami ishlatish: %total%\n• Faollar (24s): %active%",
        "admin_stats" => "📊 TO'LIQ STATISTIKA",
        "admin_broadcast" => "📨 Xabar tarqatish",
        "admin_broadcast_step1" => "📨 <b>1-qadam: Xabar matnini yuboring:</b>",
        "admin_broadcast_step2" => "📨 <b>2-qadam: Rasm, video yoki GIF yuboring (yoki o'tkazib yuboring)</b>",
        "admin_broadcast_step3" => "🔘 <b>3-qadam: Tugma qo'shilsinmi?</b>",
        "admin_broadcast_step4" => "🔘 <b>4-qadam: Tugma matnini yuboring:</b>",
        "admin_broadcast_step5" => "🔗 <b>5-qadam: Tugma URL manzilini yuboring:</b>",
        "admin_broadcast_confirm" => "❓ Xabar barcha foydalanuvchilarga yuborilsinmi?",
        "admin_broadcast_sending" => "📤 Yuborilmoqda...",
        "admin_broadcast_done" => "✅ Tugallandi!\n\n✅ Muvaffaqiyatli: %ok%\n❌ Xatolik: %err%",
        "admin_users_list" => "👥 FOYDALANUVCHILAR RO'YXATI",
        "admin_back" => "◁ Orqaga",
        "admin_cancel" => "❌ Bekor qilish",
        "admin_skip_media" => "⏭ O'tkazib yuborish",
        "admin_skip_url" => "⏭ URL o'tkazib yuborish",
        "admin_add_button" => "🔘 Tugma qo'shish",
        "admin_no_button" => "🚫 Tugmasiz",
        "admin_confirm" => "✅ Tasdiqlash",
        "admin_deny" => "❌ Bekor",
        "admin_user_item" => "👤 %name% (ID: %id%)\n🌀 @%username%\n📅 %date% — %count% marta",
    ]
];

function t($key, $lang = "uz", $vars = []) {
    global $translations;
    if (is_array($lang)) {
        $vars = $lang;
        $lang = "uz";
    }
    $text = $translations["uz"][$key] ?? $translations[$key] ?? $key;
    foreach ($vars as $k => $v) $text = str_replace("%$k%", $v, $text);
    return $text;
}

function makeKeyboard($lang) {
    return [
        "keyboard" => [
            [
                ["text" => t("btn_user", $lang), "request_users" => ["request_id" => 1, "user_is_bot" => false, "request_name" => true, "request_username" => true, "request_photo" => true]],
                ["text" => t("btn_premium", $lang), "request_users" => ["request_id" => 2, "user_is_premium" => true, "request_name" => true, "request_username" => true, "request_photo" => true]],
                ["text" => t("btn_bot", $lang), "request_users" => ["request_id" => 3, "user_is_bot" => true, "request_name" => true, "request_username" => true, "request_photo" => true]]
            ],
            [
                ["text" => t("btn_group", $lang), "request_chat" => ["request_id" => 4, "chat_is_channel" => false, "chat_is_group" => true, "request_title" => true, "request_username" => true, "request_photo" => true]],
                ["text" => t("btn_channel", $lang), "request_chat" => ["request_id" => 5, "chat_is_channel" => true, "request_title" => true, "request_username" => true, "request_photo" => true]],
                ["text" => t("btn_forum", $lang), "request_chat" => ["request_id" => 6, "chat_is_channel" => false, "chat_is_group" => true, "chat_is_forum" => true, "request_title" => true, "request_username" => true, "request_photo" => true]]
            ],
            [
                ["text" => t("btn_my_group", $lang), "request_chat" => ["request_id" => 7, "chat_is_channel" => false, "chat_is_group" => true, "chat_is_created" => true, "request_title" => true, "request_username" => true, "request_photo" => true]],
                ["text" => t("btn_my_channel", $lang), "request_chat" => ["request_id" => 8, "chat_is_channel" => true, "chat_is_created" => true, "request_title" => true, "request_username" => true, "request_photo" => true]],
                ["text" => t("btn_my_forum", $lang), "request_chat" => ["request_id" => 9, "chat_is_channel" => false, "chat_is_group" => true, "chat_is_forum" => true, "chat_is_created" => true, "request_title" => true, "request_username" => true, "request_photo" => true]]
            ]
        ],
        "resize_keyboard" => true
    ];
}

function api($method, $params = []) {
    global $api;
    $ch = curl_init($api . $method);
    curl_setopt($ch, CURLOPT_POST, true);
    $has_file = false;
    foreach ($params as $val) {
        if (is_string($val) && strpos($val, "@") === 0) { $has_file = true; break; }
    }
    if ($has_file) {
        $post = [];
        foreach ($params as $k => $v) {
            $post[$k] = (is_string($v) && strpos($v, "@") === 0) ? new CURLFile(substr($v, 1)) : $v;
        }
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    } else {
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
    }
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $res = curl_exec($ch);
    curl_close($ch);
    return json_decode($res, true);
}

function loadCache() { return loadJSON($GLOBALS['cache_file']); }
function saveCache($data) { saveJSON($GLOBALS['cache_file'], $data); }
function cachePhotos($key, $file_ids) {
    $cache = loadCache();
    $cache[$key] = ["file_ids" => $file_ids, "time" => time()];
    saveCache($cache);
}
function getCachedPhotos($key) {
    $cache = loadCache();
    return $cache[$key]["file_ids"] ?? null;
}
function clearCache($key) {
    $cache = loadCache();
    unset($cache[$key]);
    saveCache($cache);
}
function cleanOldCache() {
    $cache = loadCache();
    $now = time();
    foreach ($cache as $k => $v) {
        if ($now - ($v["time"] ?? 0) > 3600) unset($cache[$k]);
    }
    saveCache($cache);
}

function sendAdminPanel($cid, $lang) {
    $all_users = loadAllUsers();
    $stats = getGlobalStats();
    $active_24h = count(getActiveUsers(1));
    $text = t("admin_title", $lang, [
        "users" => count($all_users),
        "total" => $stats["total"],
        "active" => $active_24h
    ]);
    api("sendMessage", [
        "chat_id" => $cid,
        "text" => $text,
        "parse_mode" => "HTML",
        "reply_markup" => json_encode(["inline_keyboard" => [
            [
                ["text" => t("admin_stats", $lang), "callback_data" => "adm_stats"],
                ["text" => t("admin_broadcast", $lang), "callback_data" => "adm_broadcast"]
            ],
            [
                ["text" => t("admin_users_list", $lang), "callback_data" => "adm_users"]
            ]
        ]])
    ]);
}

function sendAdminStats($cid, $lang) {
    $stats = getGlobalStats();
    $all_users = loadAllUsers();
    $active_24h = count(getActiveUsers(1));
    $active_7d = count(getActiveUsers(7));
    $active_30d = count(getActiveUsers(30));
    $total_users = count($all_users);

    $text = "📊 <b>TO'LIQ STATISTIKA</b>\n\n";
    $text .= "👥 Jami foydalanuvchilar: <b>$total_users</b>\n";
    $text .= "📈 Jami ishlatish: <b>".$stats["total"]."</b>\n\n";
    $text .= "⏰ Faol foydalanuvchilar:\n";
    $text .= "• 24 soat: <b>".$active_24h."</b>\n";
    $text .= "• 7 kun: <b>".$active_7d."</b>\n";
    $text .= "• 30 kun: <b>".$active_30d."</b>\n\n";
    $text .= "📅 Kunlik ishlatish:\n";
    $text .= "• 24 soat: <b>".$stats["h24"]."</b>\n";
    $text .= "• 7 kun: <b>".$stats["d7"]."</b>\n";
    $text .= "• 30 kun: <b>".$stats["d30"]."</b>\n";
    $text .= "• 1 yil: <b>".$stats["d365"]."</b>\n\n";
    $text .= "💾 Cache: <b>".count(loadCache())."</b> yozuv";

    api("sendMessage", [
        "chat_id" => $cid,
        "text" => $text,
        "parse_mode" => "HTML",
        "reply_markup" => json_encode(["inline_keyboard" => [[["text" => t("admin_back", $lang), "callback_data" => "adm_panel"]]]])
    ]);
}

function sendAdminUsers($cid, $lang, $page = 0) {
    $all_users = loadAllUsers();
    $per_page = 10;
    $total = count($all_users);
    $total_pages = ceil($total / $per_page);
    $users = array_slice($all_users, $page * $per_page, $per_page, true);

    $text = "👥 <b>FOYDALANUVCHILAR</b> (".($page + 1)."/".$total_pages.")\n\n";
    foreach ($users as $uid => $user) {
        $text .= "• <b>".($user["name"] ?? "N/A")."</b> (ID: <code>$uid</code>)\n";
        $text .= "  📊 ".($user["total_use"] ?? 0)." marta\n\n";
    }

    $buttons = [];
    if ($page > 0) $buttons[] = ["text" => "⬅️ Oldingi", "callback_data" => "adm_users_".($page - 1)];
    $buttons[] = ["text" => t("admin_back", $lang), "callback_data" => "adm_panel"];
    if ($page < $total_pages - 1) $buttons[] = ["text" => "Keyingi ➡️", "callback_data" => "adm_users_".($page + 1)];

    api("sendMessage", [
        "chat_id" => $cid,
        "text" => $text,
        "parse_mode" => "HTML",
        "reply_markup" => json_encode(["inline_keyboard" => [$buttons]])
    ]);
}

function showBroadcastPreview($cid, $data, $lang) {
    $bc_text = $data['bc_text'] ?? '';
    $bc_photo = $data['bc_photo'] ?? null;
    $bc_video = $data['bc_video'] ?? null;
    $bc_gif = $data['bc_gif'] ?? null;
    $bc_btn_text = $data['bc_btn_text'] ?? null;
    $bc_url = $data['bc_url'] ?? null;

    $preview = "📢 <b>PREVIEW</b>\n\n";
    if ($bc_text) $preview .= "$bc_text\n\n";
    if ($bc_btn_text) $preview .= "🔘 <b>Button:</b> $bc_btn_text\n🔗 <b>URL:</b> $bc_url\n\n";
    if ($bc_photo) $preview .= "📷 <b>Photo:</b> ✅\n";
    elseif ($bc_video) $preview .= "🎥 <b>Video:</b> ✅\n";
    elseif ($bc_gif) $preview .= "🎬 <b>GIF:</b> ✅\n";

    $all_users = loadAllUsers();
    $preview .= "👥 <b>Yuboriladi:</b> " . count($all_users) . " foydalanuvchiga";

    $preview_msg = api("sendMessage", [
        "chat_id" => $cid,
        "text" => $preview,
        "parse_mode" => "HTML"
    ]);

    if ($bc_photo) {
        api("sendPhoto", ["chat_id" => $cid, "photo" => $bc_photo, "caption" => $bc_text]);
    } elseif ($bc_video) {
        api("sendVideo", ["chat_id" => $cid, "video" => $bc_video, "caption" => $bc_text]);
    } elseif ($bc_gif) {
        api("sendAnimation", ["chat_id" => $cid, "animation" => $bc_gif, "caption" => $bc_text]);
    }

    $confirm_msg = api("sendMessage", [
        "chat_id" => $cid,
        "text" => t("admin_broadcast_confirm", $lang),
        "reply_markup" => json_encode(["inline_keyboard" => [
            [["text" => t("admin_confirm", $lang), "callback_data" => "adm_bc_confirm"]],
            [["text" => t("admin_cancel", $lang), "callback_data" => "adm_bc_cancel"]]
        ]])
    ]);

    $data['preview_mid'] = $preview_msg['result']['message_id'];
    $data['confirm_mid'] = $confirm_msg['result']['message_id'];
    saveAdminState($cid, 'confirm', $data);
}

cleanOldCache();

if (!$update) { http_response_code(200); exit; }

$msg = $update['message'] ?? null;
$callback = $update['callback_query'] ?? null;

if ($callback) {
    $cid = $callback['message']['chat']['id'];
    $uid = $callback['from']['id'];
    $data = $callback['data'];
    $qid = $callback['id'];
    $mid = $callback['message']['message_id'];
    $lang = loadUserLang($uid) ?? "uz";

    if (strpos($data, 'dlphoto:') === 0) {
        $uid_dl = substr($data, 8);
        $photos_result = api("getUserProfilePhotos", ["user_id" => $uid_dl, "limit" => 100]);
        $total = $photos_result["result"]["total_count"] ?? 0;
        if ($total > 0) {
            api("answerCallbackQuery", ["callback_query_id" => $qid]);
            $media = [];
            $seen = [];
            foreach ($photos_result["result"]["photos"] as $sizes) {
                $largest = end($sizes);
                $fid = $largest['file_id'];
                if (!in_array($fid, $seen)) { $seen[] = $fid; $media[] = ["type" => "photo", "media" => $fid]; }
            }
            for ($i = 0; $i < count($media); $i += 10) {
                api("sendMediaGroup", ["chat_id" => $cid, "media" => json_encode(array_slice($media, $i, 10))]);
            }
        } else {
            $cached = getCachedPhotos("user:$uid_dl");
            if ($cached) {
                api("answerCallbackQuery", ["callback_query_id" => $qid]);
                clearCache("user:$uid_dl");
                $media = array_map(fn($fid) => ["type" => "photo", "media" => $fid], $cached);
                for ($i = 0; $i < count($media); $i += 10) {
                    api("sendMediaGroup", ["chat_id" => $cid, "media" => json_encode(array_slice($media, $i, 10))]);
                }
            } else {
                api("answerCallbackQuery", ["callback_query_id" => $qid, "text" => t("photo_not_found", $lang), "show_alert" => true]);
            }
        }
        http_response_code(200);
        exit;
    }

    if (strpos($data, 'dlchat:') === 0) {
        $chat_dl = substr($data, 7);
        $cached = getCachedPhotos("chat:$chat_dl");
        $file_id = $cached ? $cached[0] : null;
        if (!$file_id) {
            $chat_result = api("getChat", ["chat_id" => $chat_dl]);
            $photo = ($chat_result["result"] ?? [])['photo'] ?? null;
            $file_id = $photo ? ($photo['big_file_id'] ?? $photo['small_file_id'] ?? null) : null;
        }
        if ($file_id) {
            $file_result = api("getFile", ["file_id" => $file_id]);
            if ($file_result['ok'] ?? false) {
                $tmp = __DIR__ . "/tmp_chat_" . time() . ".jpg";
                file_put_contents($tmp, file_get_contents("https://api.telegram.org/file/bot$token/".$file_result['result']['file_path']));
                api("answerCallbackQuery", ["callback_query_id" => $qid]);
                api("sendDocument", ["chat_id" => $cid, "document" => "@" . $tmp]);
                unlink($tmp);
                clearCache("chat:$chat_dl");
            } else {
                api("answerCallbackQuery", ["callback_query_id" => $qid, "text" => t("photo_download_error", $lang), "show_alert" => true]);
            }
        } else {
            api("answerCallbackQuery", ["callback_query_id" => $qid, "text" => t("photo_not_found", $lang), "show_alert" => true]);
        }
        http_response_code(200);
        exit;
    }

    if (!isAdmin($uid)) {
        api("answerCallbackQuery", ["callback_query_id" => $qid, "text" => "Ruxsat yo'q!", "show_alert" => true]);
        http_response_code(200);
        exit;
    }

    $state = getAdminState($cid);

    if ($data === 'adm_panel') {
        api("deleteMessage", ["chat_id" => $cid, "message_id" => $mid]);
        clearAdminState($cid);
        sendAdminPanel($cid, $lang);
        api("answerCallbackQuery", ["callback_query_id" => $qid]);
    }

    elseif ($data === 'adm_stats') {
        api("deleteMessage", ["chat_id" => $cid, "message_id" => $mid]);
        sendAdminStats($cid, $lang);
        api("answerCallbackQuery", ["callback_query_id" => $qid]);
    }

    elseif (strpos($data, 'adm_users') === 0) {
        api("deleteMessage", ["chat_id" => $cid, "message_id" => $mid]);
        $page = $data === 'adm_users' ? 0 : intval(str_replace('adm_users_', '', $data));
        sendAdminUsers($cid, $lang, $page);
        api("answerCallbackQuery", ["callback_query_id" => $qid]);
    }

    elseif ($data === 'adm_broadcast') {
        api("deleteMessage", ["chat_id" => $cid, "message_id" => $mid]);
        $step = api("sendMessage", [
            "chat_id" => $cid,
            "text" => t("admin_broadcast_step1", $lang),
            "parse_mode" => "HTML",
            "reply_markup" => json_encode(["inline_keyboard" => [[["text" => t("admin_cancel", $lang), "callback_data" => "adm_panel"]]]])
        ]);
        saveAdminState($cid, 'waiting_text', ['step1_mid' => $step['result']['message_id']]);
        api("answerCallbackQuery", ["callback_query_id" => $qid, "text" => "Xabar yozing"]);
    }

    elseif ($data === 'adm_bc_skip_media') {
        api("deleteMessage", ["chat_id" => $cid, "message_id" => $mid]);
        $state['data']['bc_photo'] = null;
        $state['data']['bc_video'] = null;
        $state['data']['bc_gif'] = null;
        $step = api("sendMessage", [
            "chat_id" => $cid,
            "text" => t("admin_broadcast_step3", $lang),
            "parse_mode" => "HTML",
            "reply_markup" => json_encode(["inline_keyboard" => [
                [["text" => t("admin_add_button", $lang), "callback_data" => "adm_bc_add_btn"]],
                [["text" => t("admin_no_button", $lang), "callback_data" => "adm_bc_no_btn"]],
                [["text" => t("admin_cancel", $lang), "callback_data" => "adm_panel"]],
            ]])
        ]);
        $state['data']['step3_mid'] = $step['result']['message_id'];
        saveAdminState($cid, 'waiting_btn', $state['data']);
        api("answerCallbackQuery", ["callback_query_id" => $qid]);
    }

    elseif ($data === 'adm_bc_add_btn') {
        api("deleteMessage", ["chat_id" => $cid, "message_id" => $mid]);
        $step = api("sendMessage", [
            "chat_id" => $cid,
            "text" => t("admin_broadcast_step4", $lang),
            "parse_mode" => "HTML",
            "reply_markup" => json_encode(["inline_keyboard" => [[["text" => t("admin_cancel", $lang), "callback_data" => "adm_panel"]]]])
        ]);
        $state['data']['step4_mid'] = $step['result']['message_id'];
        saveAdminState($cid, 'waiting_btn_text', $state['data']);
        api("answerCallbackQuery", ["callback_query_id" => $qid]);
    }

    elseif ($data === 'adm_bc_no_btn') {
        api("deleteMessage", ["chat_id" => $cid, "message_id" => $mid]);
        $state['data']['bc_btn_text'] = null;
        $state['data']['bc_btn_url'] = null;
        showBroadcastPreview($cid, $state['data'], $lang);
        api("answerCallbackQuery", ["callback_query_id" => $qid]);
    }

    elseif ($data === 'adm_bc_skip_url') {
        global $bot_username;
        api("deleteMessage", ["chat_id" => $cid, "message_id" => $mid]);
        $state['data']['bc_btn_url'] = "https://t.me/" . $bot_username;
        $state['data']['bc_url'] = $state['data']['bc_btn_url'];
        showBroadcastPreview($cid, $state['data'], $lang);
        api("answerCallbackQuery", ["callback_query_id" => $qid]);
    }

    elseif ($data === 'adm_bc_confirm') {
        api("deleteMessage", ["chat_id" => $cid, "message_id" => $state['data']['preview_mid'] ?? 0]);
        api("deleteMessage", ["chat_id" => $cid, "message_id" => $state['data']['confirm_mid'] ?? 0]);

        $replyMarkup = null;
        if (!empty($state['data']['bc_btn_text']) && !empty($state['data']['bc_btn_url'])) {
            $replyMarkup = ["inline_keyboard" => [["text" => $state['data']['bc_btn_text'], "url" => $state['data']['bc_url']]]];
        }

        $status_msg = api("sendMessage", ["chat_id" => $cid, "text" => t("admin_broadcast_sending", $lang)]);

        $all_users = loadAllUsers();
        $ok = $err = 0;

        foreach ($all_users as $uid_send => $user) {
            try {
                if (!empty($state['data']['bc_photo'])) {
                    api("sendPhoto", [
                        "chat_id" => $uid_send,
                        "photo" => $state['data']['bc_photo'],
                        "caption" => $state['data']['bc_text'],
                        "reply_markup" => $replyMarkup ? json_encode($replyMarkup) : null
                    ]);
                } elseif (!empty($state['data']['bc_video'])) {
                    api("sendVideo", [
                        "chat_id" => $uid_send,
                        "video" => $state['data']['bc_video'],
                        "caption" => $state['data']['bc_text'],
                        "reply_markup" => $replyMarkup ? json_encode($replyMarkup) : null
                    ]);
                } elseif (!empty($state['data']['bc_gif'])) {
                    api("sendAnimation", [
                        "chat_id" => $uid_send,
                        "animation" => $state['data']['bc_gif'],
                        "caption" => $state['data']['bc_text'],
                        "reply_markup" => $replyMarkup ? json_encode($replyMarkup) : null
                    ]);
                } else {
                    $d = ['chat_id' => $uid_send, 'text' => $state['data']['bc_text']];
                    if ($replyMarkup) $d['reply_markup'] = json_encode($replyMarkup);
                    api("sendMessage", $d);
                }
                $ok++;
            } catch (Exception $e) { $err++; }
            usleep(50000);
        }

        clearAdminState($cid);
        api("editMessageText", [
            "chat_id" => $cid,
            "message_id" => $status_msg['result']['message_id'],
            "text" => t("admin_broadcast_done", $lang, ["ok" => $ok, "err" => $err]),
            "reply_markup" => json_encode(["inline_keyboard" => [[["text" => t("admin_back", $lang), "callback_data" => "adm_panel"]]]])
        ]);
        api("answerCallbackQuery", ["callback_query_id" => $qid, "text" => "Yuborildi!"]);
    }

    elseif ($data === 'adm_bc_cancel') {
        api("deleteMessage", ["chat_id" => $cid, "message_id" => $state['data']['preview_mid'] ?? 0]);
        api("deleteMessage", ["chat_id" => $cid, "message_id" => $state['data']['confirm_mid'] ?? 0]);
        clearAdminState($cid);
        sendAdminPanel($cid, $lang);
        api("answerCallbackQuery", ["callback_query_id" => $qid, "text" => "Bekor qilindi"]);
    }

    http_response_code(200);
    exit;
}

if ($msg) {
    $cid = $msg['chat']['id'];
    $uid = $msg['from']['id'];
    $mid = $msg['message_id'];
    $text = $msg['text'] ?? "";
    $name = $msg['from']['first_name'] ?? "";
    $lastname = $msg['from']['last_name'] ?? "";
    $fullname = trim($name . " " . $lastname);
    $username = $msg['from']['username'] ?? "";
    $lang = loadUserLang($uid);

    if (isAdmin($uid)) {
        $state = getAdminState($cid);

        if ($state['status'] === 'waiting_text' && $text && strpos($text, '/') !== 0) {
            api("deleteMessage", ["chat_id" => $cid, "message_id" => $state['data']['step1_mid'] ?? 0]);
            api("deleteMessage", ["chat_id" => $cid, "message_id" => $mid]);

            saveAdminState($cid, 'waiting_media', ['bc_text' => $text]);

            api("sendMessage", [
                "chat_id" => $cid,
                "text" => t("admin_broadcast_step2", $lang),
                "parse_mode" => "HTML",
                "reply_markup" => json_encode(["inline_keyboard" => [
                    [["text" => t("admin_skip_media", $lang), "callback_data" => "adm_bc_skip_media"]],
                    [["text" => t("admin_cancel", $lang), "callback_data" => "adm_panel"]],
                ]])
            ]);
            http_response_code(200);
            exit;
        }

        if ($state['status'] === 'waiting_media') {
            api("deleteMessage", ["chat_id" => $cid, "message_id" => $mid]);

            if (isset($msg['photo'])) {
                $photo = end($msg['photo']);
                $state['data']['bc_photo'] = $photo['file_id'];
            } elseif (isset($msg['video'])) {
                $state['data']['bc_video'] = $msg['video']['file_id'];
            } elseif (isset($msg['animation'])) {
                $state['data']['bc_gif'] = $msg['animation']['file_id'];
            }

            $step = api("sendMessage", [
                "chat_id" => $cid,
                "text" => t("admin_broadcast_step3", $lang),
                "parse_mode" => "HTML",
                "reply_markup" => json_encode(["inline_keyboard" => [
                    [["text" => t("admin_add_button", $lang), "callback_data" => "adm_bc_add_btn"]],
                    [["text" => t("admin_no_button", $lang), "callback_data" => "adm_bc_no_btn"]],
                    [["text" => t("admin_cancel", $lang), "callback_data" => "adm_panel"]],
                ]])
            ]);
            $state['data']['step3_mid'] = $step['result']['message_id'];
            saveAdminState($cid, 'waiting_btn', $state['data']);
            http_response_code(200);
            exit;
        }

        if ($state['status'] === 'waiting_btn_text' && $text && strpos($text, '/') !== 0) {
            api("deleteMessage", ["chat_id" => $cid, "message_id" => $state['data']['step4_mid'] ?? 0]);
            api("deleteMessage", ["chat_id" => $cid, "message_id" => $mid]);

            $state['data']['bc_btn_text'] = $text;
            $step = api("sendMessage", [
                "chat_id" => $cid,
                "text" => t("admin_broadcast_step5", $lang),
                "parse_mode" => "HTML",
                "reply_markup" => json_encode(["inline_keyboard" => [
                    [["text" => t("admin_skip_url", $lang), "callback_data" => "adm_bc_skip_url"]],
                    [["text" => t("admin_cancel", $lang), "callback_data" => "adm_panel"]]
                ]])
            ]);
            $state['data']['step5_mid'] = $step['result']['message_id'];
            saveAdminState($cid, 'waiting_url', $state['data']);
            http_response_code(200);
            exit;
        }

        if ($state['status'] === 'waiting_url' && $text && strpos($text, '/') !== 0) {
            api("deleteMessage", ["chat_id" => $cid, "message_id" => $state['data']['step5_mid'] ?? 0]);
            api("deleteMessage", ["chat_id" => $cid, "message_id" => $mid]);

            if (!preg_match("/^https?:\/\//", $text)) $text = "https://" . $text;
            $state['data']['bc_btn_url'] = $text;
            $state['data']['bc_url'] = $text;

            showBroadcastPreview($cid, $state['data'], $lang);
            http_response_code(200);
            exit;
        }
    }

    if ($text == "/start") {
        trackUser($uid, $fullname, $username);
        trackUsage($uid);

        api("sendMessage", ["chat_id" => $cid, "text" => t("welcome", $lang, ["name" => $fullname])]);
        $photos_result = api("getUserProfilePhotos", ["user_id" => $uid, "limit" => 1]);
        $has_photo = ($photos_result["result"]["total_count"] ?? 0) > 0;
        $info_msg = t("your_info", $lang);
        $info_msg .= t("name", $lang, ["name" => $fullname]);
        $info_msg .= t("username", $lang, ["username" => $username ?: t("no_username", $lang)]);
        $info_msg .= t("id", $lang, ["id" => $uid]);
        $info_msg .= t("lang", $lang, ["lang" => "UZ"]) . "\n";
        $info_msg .= ($has_photo ? t("photo_yes", $lang) : t("photo_no", $lang));
        $share_url = "https://t.me/share/url?text=" . rawurlencode("@$bot_username 🆔 ID: $uid");
        $keyboard = [[
            ["text" => t("copy_id", $lang), "copy_text" => ["text" => "$uid"]],
            ["text" => t("share_id", $lang), "url" => $share_url]
        ]];
        if ($has_photo) {
            $largest = end($photos_result["result"]["photos"][0]);
            cachePhotos("user:$uid", [$largest["file_id"]]);
            $keyboard[] = [["text" => t("download_photo", $lang), "callback_data" => "dlphoto:$uid"]];
        }
        api("sendMessage", ["chat_id" => $cid, "text" => $info_msg, "reply_markup" => json_encode(["inline_keyboard" => $keyboard])]);

        $extra = "";
        if (isAdmin($uid)) {
            $extra = "\n\n🔧 Admin: /admin";
        }
        api("sendMessage", ["chat_id" => $cid, "text" => "⬇️".$extra, "reply_markup" => json_encode(makeKeyboard($lang))]);
    }

    if ($text == "/admin" && isAdmin($uid)) {
        trackUsage($uid);
        clearAdminState($cid);
        sendAdminPanel($cid, $lang ?? "uz");
    }

    if ($text == "/help") {
        trackUsage($uid);
        $help_msg = t("help_title", $lang);
        $help_msg .= t("help_cmd", $lang);
        $help_msg .= t("help_start", $lang);
        $help_msg .= t("help_help", $lang);
        $help_msg .= t("help_me", $lang);
        $help_msg .= t("help_stats", $lang);
        $help_msg .= t("help_admin", $lang);
        $help_msg .= t("help_usage", $lang);
        api("sendMessage", ["chat_id" => $cid, "text" => $help_msg]);
    }

    if ($text == "/me") {
        trackUsage($uid);
        $user = loadUser($uid);
        $photos_result = api("getUserProfilePhotos", ["user_id" => $uid, "limit" => 1]);
        $has_photo = ($photos_result["result"]["total_count"] ?? 0) > 0;
        $me_msg = t("me_title", $lang);
        $me_msg .= t("me_name", $lang, ["name" => $fullname]);
        $me_msg .= t("me_username", $lang, ["username" => $username ?: t("no_username", $lang)]);
        $me_msg .= t("me_id", $lang, ["id" => $uid]);
        $me_msg .= t("me_lang", $lang, ["lang" => "UZ"]);
        $me_msg .= ($has_photo ? t("photo_yes", $lang) : t("photo_no", $lang)) . "\n";
        $me_msg .= t("me_first_use", $lang, ["date" => $user["first_use"] ?? "N/A"]);
        $me_msg .= t("me_total_use", $lang, ["count" => $user["total_use"] ?? 0]);
        $share_url = "https://t.me/share/url?text=" . rawurlencode("@$bot_username 🆔 ID: $uid");
        $keyboard = [[
            ["text" => t("copy_id", $lang), "copy_text" => ["text" => "$uid"]],
            ["text" => t("share_id", $lang), "url" => $share_url]
        ]];
        if ($has_photo) {
            $largest = end($photos_result["result"]["photos"][0]);
            cachePhotos("user:$uid", [$largest["file_id"]]);
            $keyboard[] = [["text" => t("download_photo", $lang), "callback_data" => "dlphoto:$uid"]];
        }
        api("sendMessage", ["chat_id" => $cid, "text" => $me_msg, "reply_markup" => json_encode(["inline_keyboard" => $keyboard])]);
    }

    if ($text == "/user_statistics") {
        trackUsage($uid);
        $global_stats = getGlobalStats();
        $stats_msg = t("stats_title", $lang);
        $stats_msg .= t("stats_total", $lang, ["total" => $global_stats["total"]]);
        $stats_msg .= t("stats_24h", $lang, ["h24" => $global_stats["h24"]]);
        $stats_msg .= t("stats_7d", $lang, ["d7" => $global_stats["d7"]]);
        $stats_msg .= t("stats_30d", $lang, ["d30" => $global_stats["d30"]]);
        $stats_msg .= t("stats_365d", $lang, ["d365" => $global_stats["d365"]]);
        $stats_msg .= "\n" . t("stats_user", $lang, ["name" => $fullname]);
        $stats_msg .= t("stats_desc", $lang);
        api("sendMessage", ["chat_id" => $cid, "text" => $stats_msg]);
    }

    if (isset($msg['users_shared'])) {
        $users = $msg['users_shared']['users'] ?? [];
        $req_id = $msg['users_shared']['request_id'] ?? 0;
        foreach ($users as $user) {
            $id = $user['user_id'];
            $first = $user['first_name'] ?? "";
            $last = $user['last_name'] ?? "";
            $uname = $user['username'] ?? "";
            $is_premium = ($req_id == 2);
            $info = t("user_info", $lang);
            $info .= t("nickname", $lang, ["name" => "$first $last"]);
            $info .= t("username_field", $lang, ["username" => $uname ? $uname : t("no_username", $lang)]);
            $info .= t("id_field", $lang, ["id" => $id]);
            if ($is_premium) $info .= t("premium", $lang);
            $user_photo = $user['photo'] ?? [];
            $has_photo = count($user_photo) > 0;
            $info .= $has_photo ? t("photo_yes", $lang) : t("photo_no", $lang);
            $share_url = "https://t.me/share/url?text=" . rawurlencode("@$bot_username 🆔 ID: $id");
            $keyboard = [[
                ["text" => t("copy_id", $lang), "copy_text" => ["text" => "$id"]],
                ["text" => t("share_id", $lang), "url" => "https://t.me/share/url?text=" . rawurlencode("@$bot_username 🆔 ID: $id")]
            ]];
            if ($has_photo) {
                $largest = end($user_photo);
                cachePhotos("user:$id", [$largest['file_id']]);
                $keyboard[] = [["text" => t("download_photo", $lang), "callback_data" => "dlphoto:$id"]];
            }
            api("sendMessage", ["chat_id" => $cid, "text" => $info, "reply_markup" => json_encode(["inline_keyboard" => $keyboard])]);
        }
    }

    if (isset($msg['chat_shared'])) {
        $chat = $msg['chat_shared'];
        $id = $chat['chat_id'];
        $title = $chat['title'] ?? "";
        $uname = $chat['username'] ?? "";
        $request_id = $chat['request_id'] ?? 0;
        $chat_photo = $chat['photo'] ?? [];
        $types = [
            4 => t("group", $lang), 5 => t("channel", $lang), 6 => t("forum", $lang),
            7 => t("my_group", $lang), 8 => t("my_channel", $lang), 9 => t("my_forum", $lang)
        ];
        $type = $types[$request_id] ?? "📋 Chat";
        $share_url = "https://t.me/share/url?text=" . rawurlencode("@$bot_username 🆔 ID: $id");
        $info = t("chat_info", $lang, ["type" => $type]);
        $info .= t("chat_name", $lang, ["name" => $title]);
        $info .= t("chat_username", $lang, ["username" => $uname ? "@$uname" : t("no_username", $lang)]);
        $info .= t("chat_id", $lang, ["id" => $id]);
        $has_photo = count($chat_photo) > 0;
        if ($has_photo) $info .= t("photo_yes", $lang);
        $keyboard = [[
            ["text" => t("copy_id", $lang), "copy_text" => ["text" => "$id"]],
            ["text" => t("share_id", $lang), "url" => $share_url]
        ]];
        if ($has_photo) {
            $largest = end($chat_photo);
            cachePhotos("chat:$id", [$largest['file_id']]);
            $keyboard[] = [["text" => t("download_photo", $lang), "callback_data" => "dlchat:$id"]];
        }
        api("sendMessage", ["chat_id" => $cid, "text" => $info, "reply_markup" => json_encode(["inline_keyboard" => $keyboard])]);
    }

    if (isset($msg['forward_sender_name'])) {
        api("sendMessage", ["chat_id" => $cid, "text" => t("forward_disabled", $lang)]);
    }

    if (isset($msg['forward_from']) || isset($msg['forward_from_chat'])) {
        if (isset($msg['forward_from'])) {
            $fwd = $msg['forward_from'];
            $id = $fwd['id'];
            $first = $fwd['first_name'] ?? "";
            $last = $fwd['last_name'] ?? "";
            $uname = $fwd['username'] ?? "";
            $is_premium = $fwd['is_premium'] ?? false;
            $info = t("forward_info", $lang);
            $info .= t("nickname", $lang, ["name" => "$first $last"]);
            $info .= t("username_field", $lang, ["username" => $uname ? "@$uname" : t("no_username", $lang)]);
            $info .= t("id_field", $lang, ["id" => $id]);
            if ($is_premium) $info .= t("premium", $lang);
            $photos_result = api("getUserProfilePhotos", ["user_id" => $id, "limit" => 1]);
            $has_photo = ($photos_result["result"]["total_count"] ?? 0) > 0;
            $info .= $has_photo ? t("photo_yes", $lang) : t("photo_no", $lang);
            $keyboard = [[
                ["text" => t("copy_id", $lang), "copy_text" => ["text" => "$id"]],
                ["text" => t("share_id", $lang), "url" => "https://t.me/share/url?text=" . rawurlencode("@$bot_username 🆔 ID: $id")]
            ]];
            if ($has_photo) {
                $largest = end($photos_result["result"]["photos"][0]);
                cachePhotos("user:$id", [$largest['file_id']]);
                $keyboard[] = [["text" => t("download_photo", $lang), "callback_data" => "dlphoto:$id"]];
            }
            api("sendMessage", ["chat_id" => $cid, "text" => $info, "reply_markup" => json_encode(["inline_keyboard" => $keyboard])]);
        }
        if (isset($msg['forward_from_chat'])) {
            $fwd = $msg['forward_from_chat'];
            $id = $fwd['id'];
            $title = $fwd['title'] ?? "";
            $uname = $fwd['username'] ?? "";
            $chat_photo = $fwd['photo'] ?? null;
            if ($chat_photo === null) {
                $chat_result = api("getChat", ["chat_id" => $id]);
                $chat_photo = ($chat_result["result"] ?? [])['photo'] ?? null;
            }
            $info = t("forward_chat", $lang);
            $info .= t("chat_name", $lang, ["name" => $title]);
            $info .= t("chat_username", $lang, ["username" => $uname ? "@$uname" : t("no_username", $lang)]);
            $info .= t("chat_id", $lang, ["id" => $id]);
            $has_photo = $chat_photo !== null;
            if ($has_photo) $info .= t("photo_yes", $lang);
            $keyboard = [[
                ["text" => t("copy_id", $lang), "copy_text" => ["text" => "$id"]],
                ["text" => t("share_id", $lang), "url" => "https://t.me/share/url?text=" . rawurlencode("@$bot_username 🆔 ID: $id")]
            ]];
            if ($has_photo) {
                $big_id = $chat_photo['big_file_id'] ?? $chat_photo['small_file_id'] ?? null;
                if ($big_id) {
                    cachePhotos("chat:$id", [$big_id]);
                    $keyboard[] = [["text" => t("download_photo", $lang), "callback_data" => "dlchat:$id"]];
                }
            }
            api("sendMessage", ["chat_id" => $cid, "text" => $info, "reply_markup" => json_encode(["inline_keyboard" => $keyboard])]);
        }
    }
}

http_response_code(200);