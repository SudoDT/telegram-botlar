<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$BOT_TOKEN = 'YOUR_BOT_TOKEN';
$ADMIN_IDS = [0];

$PE_SETTINGS    = "5870982283724328568";
$PE_PEOPLE      = "5870772616305839506";
$PE_STATS       = "5870921681735781843";
$PE_GRAPH_UP    = "5870930636742595124";
$PE_MEGAPHONE   = "6039422865189638057";
$PE_CHECK       = "5870633910337015697";
$PE_CROSS       = "5870657884844462243";
$PE_PENCIL      = "5870676941614354370";
$PE_TRASH       = "5870875489362513438";
$PE_MEDIA       = "6035128606563241721";
$PE_FILE        = "5870528606328852614";
$PE_WALLET      = "5769126056262898415";
$PE_MONEY       = "5904462880941545555";
$PE_MONEY_SEND  = "5890848474563352982";
$PE_MONEY_RECV  = "5879814368572478751";
$PE_GIFT        = "6032644646587338669";
$PE_CELEBRATE   = "6041731551845159060";
$PE_BOT         = "6030400221232501136";
$PE_EYE         = "6037397706505195857";
$PE_EYE_HIDE    = "6037243349675544634";
$PE_DOWNLOAD    = "6039802767931871481";
$PE_UPLOAD      = "5963103826075456248";
$PE_BELL        = "6039486778597970865";
$PE_LOADING     = "5345906554510012647";
$PE_BOX         = "5884479287171485878";
$PE_CALENDAR    = "5890937706803894250";
$PE_INFO        = "6028435952299413210";
$PE_LOCK        = "6037249452824072506";
$PE_UNLOCK      = "6037496202990194718";
$PE_BRUSH       = "6050679691004612757";

$CHAR = [
    $PE_SETTINGS   => "⚙",
    $PE_PEOPLE     => "👥",
    $PE_STATS      => "📊",
    $PE_GRAPH_UP   => "📈",
    $PE_MEGAPHONE  => "📣",
    $PE_CHECK      => "✅",
    $PE_CROSS      => "❌",
    $PE_PENCIL     => "✏",
    $PE_TRASH      => "🗑",
    $PE_MEDIA      => "🖼",
    $PE_FILE       => "📁",
    $PE_WALLET     => "👛",
    $PE_MONEY      => "🪙",
    $PE_MONEY_SEND => "🪙",
    $PE_MONEY_RECV => "🏧",
    $PE_GIFT       => "🎁",
    $PE_CELEBRATE  => "🎉",
    $PE_BOT        => "🤖",
    $PE_EYE        => "👁",
    $PE_EYE_HIDE   => "👁",
    $PE_DOWNLOAD   => "⬇",
    $PE_UPLOAD     => "⬆",
    $PE_BELL       => "🔔",
    $PE_LOADING    => "🔄",
    $PE_BOX        => "📦",
    $PE_CALENDAR   => "📅",
    $PE_INFO       => "ℹ",
    $PE_LOCK       => "🔒",
    $PE_UNLOCK     => "🔓",
    $PE_BRUSH      => "🖌",
];

function e($eid) {
    global $CHAR;
    $fallback = isset($CHAR[$eid]) ? $CHAR[$eid] : "★";
    return '<tg-emoji emoji-id="' . $eid . '">' . $fallback . '</tg-emoji>';
}

$ICON_BY_TYPE = ["photo" => $PE_MEDIA, "video" => $PE_BOX, "document" => $PE_FILE];

function auto_title($html, $limit = 40) {
    $plain = preg_replace('/<[^>]+>/', '', $html ?? '');
    $plain = trim($plain);
    if (strlen($plain) > $limit) {
        return mb_substr($plain, 0, $limit) . '…';
    }
    return $plain ?: 'Kontent';
}

function get_conn() {
    $conn = new SQLite3('stars_media.db');
    $conn->busyTimeout(5000);
    $conn->exec('PRAGMA journal_mode=WAL');
    return $conn;
}

function init_db() {
    $conn = get_conn();
    $conn->exec("
        CREATE TABLE IF NOT EXISTS users (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            tg_id      INTEGER UNIQUE NOT NULL,
            username   TEXT,
            first_name TEXT,
            joined_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS content (
            id             INTEGER PRIMARY KEY AUTOINCREMENT,
            title          TEXT    NOT NULL,
            broadcast_text TEXT,
            file_id        TEXT    NOT NULL,
            file_type      TEXT    NOT NULL,
            stars_price    INTEGER NOT NULL,
            created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            created_by     INTEGER
        );
        CREATE TABLE IF NOT EXISTS purchases (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            user_tg_id INTEGER NOT NULL,
            content_id INTEGER NOT NULL,
            stars_paid INTEGER NOT NULL,
            bought_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE (user_tg_id, content_id)
        );
    ");
    $existing = $conn->querySingle("PRAGMA table_info(content)");
    if (strpos($existing, 'broadcast_text') === false) {
        $conn->exec("ALTER TABLE content ADD COLUMN broadcast_text TEXT");
    }
    $conn->close();
}

function db_register_user($tg_id, $username, $first_name) {
    $conn = get_conn();
    $stmt = $conn->prepare("INSERT OR IGNORE INTO users (tg_id, username, first_name) VALUES (:tg_id, :username, :first_name)");
    $stmt->bindValue(':tg_id', $tg_id, SQLITE3_INTEGER);
    $stmt->bindValue(':username', $username, SQLITE3_TEXT);
    $stmt->bindValue(':first_name', $first_name, SQLITE3_TEXT);
    $stmt->execute();
    $conn->close();
}

function db_all_user_ids() {
    $conn = get_conn();
    $result = $conn->query("SELECT tg_id FROM users");
    $ids = [];
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $ids[] = (int)$row['tg_id'];
    }
    $conn->close();
    return $ids;
}

function db_add_content($title, $broadcast_text, $file_id, $file_type, $stars_price, $created_by) {
    $conn = get_conn();
    $stmt = $conn->prepare("INSERT INTO content (title, broadcast_text, file_id, file_type, stars_price, created_by) VALUES (:title, :broadcast_text, :file_id, :file_type, :stars_price, :created_by)");
    $stmt->bindValue(':title', $title, SQLITE3_TEXT);
    $stmt->bindValue(':broadcast_text', $broadcast_text, SQLITE3_TEXT);
    $stmt->bindValue(':file_id', $file_id, SQLITE3_TEXT);
    $stmt->bindValue(':file_type', $file_type, SQLITE3_TEXT);
    $stmt->bindValue(':stars_price', $stars_price, SQLITE3_INTEGER);
    $stmt->bindValue(':created_by', $created_by, SQLITE3_INTEGER);
    $stmt->execute();
    $id = $conn->lastInsertRowID();
    $conn->close();
    return $id;
}

function db_get_content($content_id) {
    $conn = get_conn();
    $stmt = $conn->prepare("SELECT * FROM content WHERE id = :id");
    $stmt->bindValue(':id', $content_id, SQLITE3_INTEGER);
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $conn->close();
    return $row ?: null;
}

function db_all_content() {
    $conn = get_conn();
    $result = $conn->query("SELECT * FROM content ORDER BY created_at DESC");
    $rows = [];
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $rows[] = $row;
    }
    $conn->close();
    return $rows;
}

function db_add_purchase($user_tg_id, $content_id, $stars_paid) {
    $conn = get_conn();
    $stmt = $conn->prepare("INSERT OR IGNORE INTO purchases (user_tg_id, content_id, stars_paid) VALUES (:user_tg_id, :content_id, :stars_paid)");
    $stmt->bindValue(':user_tg_id', $user_tg_id, SQLITE3_INTEGER);
    $stmt->bindValue(':content_id', $content_id, SQLITE3_INTEGER);
    $stmt->bindValue(':stars_paid', $stars_paid, SQLITE3_INTEGER);
    $stmt->execute();
    $conn->close();
}

function db_stats() {
    $conn = get_conn();
    $users = $conn->querySingle("SELECT COUNT(*) FROM users");
    $content = $conn->querySingle("SELECT COUNT(*) FROM content");
    $purchases = $conn->querySingle("SELECT COUNT(*) FROM purchases");
    $total_stars = $conn->querySingle("SELECT COALESCE(SUM(stars_paid), 0) FROM purchases");
    $conn->close();
    return [$users, $content, $purchases, $total_stars];
}

function db_delete_content($content_id) {
    $conn = get_conn();
    $stmt = $conn->prepare("DELETE FROM content WHERE id = :id");
    $stmt->bindValue(':id', $content_id, SQLITE3_INTEGER);
    $stmt->execute();
    $stmt2 = $conn->prepare("DELETE FROM purchases WHERE content_id = :id");
    $stmt2->bindValue(':id', $content_id, SQLITE3_INTEGER);
    $stmt2->execute();
    $conn->close();
}

function is_admin($uid) {
    global $ADMIN_IDS;
    return in_array($uid, $ADMIN_IDS);
}

function api($method, $data = []) {
    global $BOT_TOKEN;
    $url = "https://api.telegram.org/bot" . $BOT_TOKEN . "/" . $method;
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
    return json_decode($response, true);
}

function send_message($chat_id, $text, $reply_markup = null, $parse_mode = "HTML") {
    $data = [
        'chat_id' => $chat_id,
        'text' => $text,
        'parse_mode' => $parse_mode,
    ];
    if ($reply_markup !== null) {
        $data['reply_markup'] = $reply_markup;
    }
    return api('sendMessage', $data);
}

function edit_message_text($chat_id, $message_id, $text, $reply_markup = null, $parse_mode = "HTML") {
    $data = [
        'chat_id' => $chat_id,
        'message_id' => $message_id,
        'text' => $text,
        'parse_mode' => $parse_mode,
    ];
    if ($reply_markup !== null) {
        $data['reply_markup'] = $reply_markup;
    }
    return api('editMessageText', $data);
}

function answer_callback_query($callback_query_id, $text = null, $show_alert = false) {
    $data = [
        'callback_query_id' => $callback_query_id,
        'show_alert' => $show_alert,
    ];
    if ($text !== null) {
        $data['text'] = $text;
    }
    return api('answerCallbackQuery', $data);
}

function delete_message($chat_id, $message_id) {
    return api('deleteMessage', ['chat_id' => $chat_id, 'message_id' => $message_id]);
}

function send_paid_media($chat_id, $star_count, $media, $caption, $payload, $parse_mode = "HTML") {
    $data = [
        'chat_id' => $chat_id,
        'star_count' => $star_count,
        'media' => $media,
        'caption' => $caption,
        'parse_mode' => $parse_mode,
        'payload' => $payload,
    ];
    return api('sendPaidMedia', $data);
}

function send_invoice($chat_id, $title, $description, $payload, $prices) {
    $data = [
        'chat_id' => $chat_id,
        'title' => $title,
        'description' => $description,
        'payload' => $payload,
        'currency' => 'XTR',
        'prices' => $prices,
    ];
    return api('sendInvoice', $data);
}

function kb_main($admin = false) {
    global $PE_MEDIA, $PE_SETTINGS;
    $rows = [
        [
            ['text' => 'Kontent katalogi', 'callback_data' => 'catalog', 'icon_custom_emoji_id' => $PE_MEDIA]
        ]
    ];
    if ($admin) {
        $rows[] = [
            ['text' => 'Admin paneli', 'callback_data' => 'admin', 'icon_custom_emoji_id' => $PE_SETTINGS]
        ];
    }
    return json_encode(['inline_keyboard' => $rows]);
}

function kb_admin() {
    global $PE_PENCIL, $PE_MEGAPHONE, $PE_TRASH, $PE_STATS;
    return json_encode([
        'inline_keyboard' => [
            [
                ['text' => 'Kontent qo\'shish', 'callback_data' => 'admin_add', 'icon_custom_emoji_id' => $PE_PENCIL],
                ['text' => 'Xabar yuborish', 'callback_data' => 'admin_broadcast', 'icon_custom_emoji_id' => $PE_MEGAPHONE],
            ],
            [
                ['text' => 'Kontentni o\'chirish', 'callback_data' => 'admin_delete_list', 'icon_custom_emoji_id' => $PE_TRASH],
                ['text' => 'Statistika', 'callback_data' => 'admin_stats', 'icon_custom_emoji_id' => $PE_STATS],
            ],
            [['text' => '◁ Orqaga', 'callback_data' => 'main']],
        ]
    ]);
}

function kb_back($to = 'main') {
    return json_encode([
        'inline_keyboard' => [
            [['text' => '◁ Orqaga', 'callback_data' => $to]]
        ]
    ]);
}

function kb_catalog($rows) {
    global $ICON_BY_TYPE, $PE_BOX;
    $buttons = [];
    foreach ($rows as $r) {
        $icon = isset($ICON_BY_TYPE[$r['file_type']]) ? $ICON_BY_TYPE[$r['file_type']] : $PE_BOX;
        $buttons[] = [
            ['text' => $r['title'] . ' — ' . $r['stars_price'] . ' ⭐', 'callback_data' => 'item_' . $r['id'], 'icon_custom_emoji_id' => $icon]
        ];
    }
    $buttons[] = [['text' => '◁ Orqaga', 'callback_data' => 'main']];
    return json_encode(['inline_keyboard' => $buttons]);
}

function kb_broadcast_list($rows) {
    global $ICON_BY_TYPE, $PE_BOX;
    $buttons = [];
    foreach ($rows as $r) {
        $icon = isset($ICON_BY_TYPE[$r['file_type']]) ? $ICON_BY_TYPE[$r['file_type']] : $PE_BOX;
        $buttons[] = [
            ['text' => $r['title'] . ' — ' . $r['stars_price'] . ' ⭐', 'callback_data' => 'sel_broadcast_' . $r['id'], 'icon_custom_emoji_id' => $icon]
        ];
    }
    $buttons[] = [['text' => '◁ Orqaga', 'callback_data' => 'admin']];
    return json_encode(['inline_keyboard' => $buttons]);
}

function kb_delete_list($rows) {
    global $PE_TRASH;
    $buttons = [];
    foreach ($rows as $r) {
        $buttons[] = [
            ['text' => $r['title'] . ' (ID ' . $r['id'] . ')', 'callback_data' => 'confirm_delete_' . $r['id'], 'icon_custom_emoji_id' => $PE_TRASH]
        ];
    }
    $buttons[] = [['text' => '◁ Orqaga', 'callback_data' => 'admin']];
    return json_encode(['inline_keyboard' => $buttons]);
}

function kb_confirm_delete($content_id) {
    global $PE_CHECK, $PE_CROSS;
    return json_encode([
        'inline_keyboard' => [
            [
                ['text' => 'Ha, o\'chirish', 'callback_data' => 'do_delete_' . $content_id, 'icon_custom_emoji_id' => $PE_CHECK],
                ['text' => 'Bekor qilish', 'callback_data' => 'admin_delete_list', 'icon_custom_emoji_id' => $PE_CROSS],
            ]
        ]
    ]);
}

function handle_update($update) {
    global $PE_CELEBRATE, $PE_MONEY, $PE_CROSS, $PE_SETTINGS, $PE_MEDIA, $PE_STATS;
    global $PE_PEOPLE, $PE_MONEY_RECV, $PE_PENCIL, $PE_TRASH, $PE_MEGAPHONE, $PE_LOADING, $PE_CHECK, $PE_BOX;

    if (isset($update['message'])) {
        $msg = $update['message'];
        $chat_id = $msg['chat']['id'];
        $text = $msg['text'] ?? '';
        $from = $msg['from'];
        $user_id = $from['id'];
        $first_name = $from['first_name'] ?? '';
        $username = $from['username'] ?? '';

        db_register_user($user_id, $username, $first_name);

        if ($text === '/start') {
            send_message($chat_id, e($PE_CELEBRATE) . '<b>Salom, ' . $first_name . '!</b>' . "\n\n" . '<i>Bu yerda maxsus media kontentni topasiz,' . "\n" . 'ularni <b>Telegram Stars ' . e($PE_MONEY) . '</b> orqali sotib olish mumkin.</i>' . "\n\n" . 'Bo\'limni tanlang:', kb_main(is_admin($user_id)));
            return;
        }

        if ($text === '/cancel') {
            $step_file = 'step/' . $chat_id . '.step';
            if (file_exists($step_file)) {
                unlink($step_file);
            }
            $data_file = 'step/' . $chat_id . '.data';
            if (file_exists($data_file)) {
                unlink($data_file);
            }
            send_message($chat_id, e($PE_CROSS) . '<b>Amal bekor qilindi.</b>', kb_main(is_admin($user_id)));
            return;
        }

        $step_file = 'step/' . $chat_id . '.step';
        $step = file_exists($step_file) ? file_get_contents($step_file) : '';

        if ($step === 'add_media' && is_admin($user_id)) {
            $file_id = null;
            $file_type = null;
            if (isset($msg['photo'])) {
                $file_id = end($msg['photo'])['file_id'];
                $file_type = 'photo';
            } elseif (isset($msg['video'])) {
                $file_id = $msg['video']['file_id'];
                $file_type = 'video';
            } elseif (isset($msg['document'])) {
                $file_id = $msg['document']['file_id'];
                $file_type = 'document';
            }
            if ($file_id) {
                $data_file = 'step/' . $chat_id . '.data';
                file_put_contents($data_file, json_encode(['file_id' => $file_id, 'file_type' => $file_type]));
                file_put_contents($step_file, 'add_text');
                send_message($chat_id, e($PE_PENCIL) . '<b>2/3-qadam — Xabar matnini yuboring</b>' . "\n\n" . '<i>Bu matnni foydalanuvchilar media bilan birga ko\'radilar.' . "\n" . 'Har qanday formatlash qo\'llab-quvvatlanadi: qalin, kursiv,' . "\n" . '<code>kod</code>, <tg-spoiler>spoiler</tg-spoiler>, iqtiba, premium-emoji.' . "\n\n" . 'Bekor qilish — /cancel</i>');
            } else {
                send_message($chat_id, e($PE_CROSS) . '<b>Rasm, video yoki hujjat yuboring.</b>');
            }
            return;
        }

        if ($step === 'add_text' && is_admin($user_id) && $text !== '') {
            $data_file = 'step/' . $chat_id . '.data';
            $data = json_decode(file_get_contents($data_file), true);
            $data['broadcast_text'] = $msg['text'] ?? '';
            file_put_contents($data_file, json_encode($data));
            file_put_contents($step_file, 'add_price');
            send_message($chat_id, e($PE_MONEY) . '<b>3/3-qadam — Yulduzlar narxini kiriting</b>' . "\n" . '<i>(butun son, kamida 1):</i>');
            return;
        }

        if ($step === 'add_price' && is_admin($user_id) && $text !== '') {
            $price = (int)$text;
            if ($price < 1) {
                send_message($chat_id, e($PE_CROSS) . '<b>Butun son kiriting ≥ 1.</b>');
                return;
            }
            $data_file = 'step/' . $chat_id . '.data';
            $data = json_decode(file_get_contents($data_file), true);
            $title = auto_title($data['broadcast_text']);
            db_add_content($title, $data['broadcast_text'], $data['file_id'], $data['file_type'], $price, $user_id);
            unlink($step_file);
            unlink($data_file);
            send_message($chat_id, e($PE_CHECK) . '<b>Kontent qo\'shildi!</b>' . "\n\n" . e($PE_MONEY) . '<b>Narx:</b> <code>' . $price . ' ⭐</code>', kb_admin());
            return;
        }

        if (isset($msg['successful_payment'])) {
            $payload = $msg['successful_payment']['invoice_payload'];
            $stars_paid = $msg['successful_payment']['total_amount'];
            if (strpos($payload, 'inv_') === 0) {
                $content_id = (int)substr($payload, 4);
                db_add_purchase($user_id, $content_id, $stars_paid);
                $row = db_get_content($content_id);
                if ($row) {
                    send_message($chat_id, e($PE_CELEBRATE) . '<b>To\'lov amalga oshirildi!</b>' . "\n" . e($PE_MONEY) . '<b>Sarflangan:</b> <code>' . $stars_paid . ' ⭐</code>');
                    $ft = $row['file_type'];
                    $fid = $row['file_id'];
                    $caption = '<b>' . $row['title'] . '</b>';
                    if ($ft === 'photo') {
                        api('sendPhoto', ['chat_id' => $chat_id, 'photo' => $fid, 'caption' => $caption, 'parse_mode' => 'HTML']);
                    } elseif ($ft === 'video') {
                        api('sendVideo', ['chat_id' => $chat_id, 'video' => $fid, 'caption' => $caption, 'parse_mode' => 'HTML']);
                    } else {
                        api('sendDocument', ['chat_id' => $chat_id, 'document' => $fid, 'caption' => $caption, 'parse_mode' => 'HTML']);
                    }
                }
            }
            return;
        }
    }

    if (isset($update['callback_query'])) {
        $cb = $update['callback_query'];
        $cb_id = $cb['id'];
        $chat_id = $cb['message']['chat']['id'];
        $message_id = $cb['message']['message_id'];
        $data = $cb['data'];
        $user_id = $cb['from']['id'];
        $first_name = $cb['from']['first_name'] ?? '';

        if ($data === 'main') {
            edit_message_text($chat_id, $message_id, e($PE_CELEBRATE) . '<b>Asosiy menyu</b>' . "\n\n" . '<i>Bo\'limni tanlang:</i>', kb_main(is_admin($user_id)));
            return;
        }

        if ($data === 'catalog') {
            $rows = db_all_content();
            if (empty($rows)) {
                edit_message_text($chat_id, $message_id, e($PE_BOX) . '<b>Katalog bo\'sh</b>' . "\n\n" . '<i>Keyinroq qarang — tez orada kontent paydo bo\'ladi!</i>', kb_back());
                return;
            }
            edit_message_text($chat_id, $message_id, e($PE_MEDIA) . '<b>Kontent katalogi</b>' . "\n\n" . '<i>Nimani sotib olmoqchisiz, tanlang:</i>', kb_catalog($rows));
            return;
        }

        if (strpos($data, 'item_') === 0) {
            $content_id = (int)substr($data, 5);
            $row = db_get_content($content_id);
            if (!$row) {
                answer_callback_query($cb_id, 'Kontent topilmadi.', true);
                return;
            }
            $caption = $row['broadcast_text'] ?: '<b>' . $row['title'] . '</b>';
            $pm_payload = 'pm_' . $content_id;
            $media = [];
            if ($row['file_type'] === 'photo') {
                $media[] = ['type' => 'photo', 'media' => $row['file_id']];
            } elseif ($row['file_type'] === 'video') {
                $media[] = ['type' => 'video', 'media' => $row['file_id']];
            } else {
                send_invoice($chat_id, $row['title'], ($row['broadcast_text'] ?: $row['title']), 'inv_' . $content_id, [['label' => $row['title'], 'amount' => (int)$row['stars_price']]]);
                api('answerCallbackQuery', ['callback_query_id' => $cb_id]);
                return;
            }
            send_paid_media($chat_id, (int)$row['stars_price'], $media, $caption, $pm_payload);
            api('answerCallbackQuery', ['callback_query_id' => $cb_id]);
            return;
        }

        if ($data === 'admin') {
            if (!is_admin($user_id)) {
                answer_callback_query($cb_id, 'Ruxsat yo\'q.', true);
                return;
            }
            edit_message_text($chat_id, $message_id, e($PE_SETTINGS) . '<b>Admin paneli</b>' . "\n\n" . '<i>Kontent va xabarlarni boshqarish</i>', kb_admin());
            return;
        }

        if ($data === 'admin_stats') {
            if (!is_admin($user_id)) {
                answer_callback_query($cb_id, 'Ruxsat yo\'q.', true);
                return;
            }
            list($users, $content, $purchases, $total_stars) = db_stats();
            edit_message_text($chat_id, $message_id, e($PE_STATS) . '<b>Statistika</b>' . "\n\n" . e($PE_PEOPLE) . '<b>Foydalanuvchilar:</b>   <code>' . $users . '</code>' . "\n" . e($PE_MEDIA) . '<b>Kontent soni:</b> <code>' . $content . '</code>' . "\n" . e($PE_MONEY_RECV) . '<b>Xaridlar:</b>         <code>' . $purchases . '</code>' . "\n" . e($PE_MONEY) . '<b>Yulduzlar olingan:</b>  <code>' . $total_stars . '</code>', kb_back('admin'));
            return;
        }

        if ($data === 'admin_add') {
            if (!is_admin($user_id)) {
                answer_callback_query($cb_id, 'Ruxsat yo\'q.', true);
                return;
            }
            $step_file = 'step/' . $chat_id . '.step';
            file_put_contents($step_file, 'add_media');
            edit_message_text($chat_id, $message_id, e($PE_PENCIL) . '<b>Kontent qo\'shish</b>' . "\n\n" . '<i>1/3-qadam — Media fayl yuboring (rasm, video).' . "\n" . 'Bekor qilish uchun — /cancel</i>');
            return;
        }

        if (strpos($data, 'confirm_delete_') === 0) {
            if (!is_admin($user_id)) {
                answer_callback_query($cb_id, 'Ruxsat yo\'q.', true);
                return;
            }
            $content_id = (int)substr($data, 15);
            $row = db_get_content($content_id);
            if (!$row) {
                answer_callback_query($cb_id, 'Topilmadi.', true);
                return;
            }
            edit_message_text($chat_id, $message_id, e($PE_TRASH) . '<b>«' . $row['title'] . '» ni o\'chirish kerakmi?</b>' . "\n\n" . '<i>Ushbu kontentning barcha xaridlari ham o\'chiriladi.</i>', kb_confirm_delete($content_id));
            return;
        }

        if (strpos($data, 'do_delete_') === 0) {
            if (!is_admin($user_id)) {
                answer_callback_query($cb_id, 'Ruxsat yo\'q.', true);
                return;
            }
            $content_id = (int)substr($data, 10);
            $row = db_get_content($content_id);
            $title = $row ? $row['title'] : (string)$content_id;
            db_delete_content($content_id);
            edit_message_text($chat_id, $message_id, e($PE_CHECK) . '<b>«' . $title . '» kontenti o\'chirildi.</b>', kb_back('admin'));
            return;
        }

        if ($data === 'admin_broadcast') {
            if (!is_admin($user_id)) {
                answer_callback_query($cb_id, 'Ruxsat yo\'q.', true);
                return;
            }
            $all = db_all_content();
            $rows = array_values(array_filter($all, function($r) {
                return $r['file_type'] === 'photo' || $r['file_type'] === 'video';
            }));
            if (empty($rows)) {
                edit_message_text($chat_id, $message_id, e($PE_MEGAPHONE) . '<b>Xabar yuborish</b>' . "\n\n" . '<i>Xabar yuborish uchun rasm/video kontent yo\'q.</i>', kb_back('admin'));
                return;
            }
            edit_message_text($chat_id, $message_id, e($PE_MEGAPHONE) . '<b>Xabar yuborish — kontentni tanlang:</b>', kb_broadcast_list($rows));
            return;
        }

        if (strpos($data, 'sel_broadcast_') === 0) {
            if (!is_admin($user_id)) {
                answer_callback_query($cb_id, 'Ruxsat yo\'q.', true);
                return;
            }
            $content_id = (int)substr($data, 14);
            $row = db_get_content($content_id);
            if (!$row) {
                answer_callback_query($cb_id, 'Kontent topilmadi.', true);
                return;
            }
            $users = db_all_user_ids();
            $count = count($users);
            $confirm_kb = json_encode([
                'inline_keyboard' => [
                    [['text' => $count . ' foydalanuvchiga yuborish', 'callback_data' => 'do_broadcast_' . $content_id, 'icon_custom_emoji_id' => $PE_CHECK]],
                    [['text' => 'Yo\'q', 'callback_data' => 'admin_broadcast', 'icon_custom_emoji_id' => $PE_CROSS]],
                ]
            ]);
            edit_message_text($chat_id, $message_id, e($PE_MEGAPHONE) . '<b>Xabar yuborilsinmi?</b>' . "\n\n" . e($PE_PEOPLE) . '<b>Qabul qiluvchilar:</b> <code>' . $count . '</code>' . "\n" . e($PE_MONEY) . '<b>Foydalanuvchilar uchun narx:</b> <code>' . $row['stars_price'] . ' ⭐</code>', $confirm_kb);
            api('answerCallbackQuery', ['callback_query_id' => $cb_id]);
            return;
        }

        if (strpos($data, 'do_broadcast_') === 0) {
            if (!is_admin($user_id)) {
                answer_callback_query($cb_id, 'Ruxsat yo\'q.', true);
                return;
            }
            $content_id = (int)substr($data, 13);
            $row = db_get_content($content_id);
            if (!$row) {
                answer_callback_query($cb_id, 'Kontent topilmadi.', true);
                return;
            }
            $users = db_all_user_ids();
            $broadcast_html = $row['broadcast_text'] ?: '<b>' . $row['title'] . '</b>';
            edit_message_text($chat_id, $message_id, e($PE_LOADING) . '<b>Xabar yuborish boshlandi...</b>' . "\n" . '<i>' . count($users) . ' foydalanuvchiga yuborilmoqda</i>');
            $sent = 0;
            $failed = 0;
            foreach ($users as $uid) {
                try {
                    $media = [];
                    if ($row['file_type'] === 'photo') {
                        $media[] = ['type' => 'photo', 'media' => $row['file_id']];
                    } elseif ($row['file_type'] === 'video') {
                        $media[] = ['type' => 'video', 'media' => $row['file_id']];
                    }
                    send_paid_media($uid, (int)$row['stars_price'], $media, $broadcast_html, 'pm_' . $content_id);
                    $sent++;
                } catch (Exception $e) {
                    $failed++;
                }
                if ($sent % 25 === 0) {
                    sleep(1);
                }
            }
            edit_message_text($chat_id, $message_id, e($PE_CHECK) . '<b>Xabar yuborish tugadi!</b>' . "\n\n" . e($PE_CHECK) . '<b>Yetkazildi:</b> <code>' . $sent . '</code>' . "\n" . e($PE_CROSS) . '<b>Xatoliklar:</b>    <code>' . $failed . '</code>', kb_admin());
            return;
        }
    }

    if (isset($update['pre_checkout_query'])) {
        $pcq = $update['pre_checkout_query'];
        api('answerPreCheckoutQuery', ['pre_checkout_query_id' => $pcq['id'], 'ok' => true]);
        return;
    }

    if (isset($update['paid_media_purchased'])) {
        $purchase = $update['paid_media_purchased'];
        $payload = $purchase['paid_media_payload'] ?? '';
        if (strpos($payload, 'pm_') === 0) {
            $content_id = (int)substr($payload, 3);
            $row = db_get_content($content_id);
            if ($row) {
                db_add_purchase($purchase['from']['id'], $content_id, (int)$row['stars_price']);
                send_message($purchase['from']['id'], e($PE_CELEBRATE) . '<b>To\'lov amalga oshirildi!</b>' . "\n" . e($PE_MONEY) . '<b>Sarflangan:</b> <code>' . $row['stars_price'] . ' ⭐</code>');
            }
        }
        return;
    }
}

if (php_sapi_name() === 'cli') {
    init_db();
    echo "Bot ishga tushdi. Polling rejimida...\n";
    $offset = 0;
    while (true) {
        $response = api('getUpdates', ['offset' => $offset, 'timeout' => 30, 'allowed_updates' => ['message', 'callback_query', 'pre_checkout_query', 'paid_media_purchased']]);
        if (isset($response['result'])) {
            foreach ($response['result'] as $update) {
                handle_update($update);
                $offset = $update['update_id'] + 1;
            }
        }
    }
} else {
    init_db();
    $input = file_get_contents('php://input');
    $update = json_decode($input, true);
    if ($update) {
        handle_update($update);
    }
    http_response_code(200);
    echo 'OK';
}
