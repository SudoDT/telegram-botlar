<?php

if (!function_exists('EmeraldDev')) {
    function EmeraldDev($method, $datas = []) {
        $token = "BOT_TOKENI";
        $url   = "https://api.telegram.org/bot" . $token . "/" . $method;
        $ch    = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $datas,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4,
            CURLOPT_TIMEOUT        => 30,
        ]);
        $res = curl_exec($ch);
        curl_close($ch);
        return json_decode($res);
    }
}

function getBroadcastDB(): SQLite3 {
    static $db = null;
    if ($db === null) {
        $db = new SQLite3(__DIR__ . '/bot.db');
        $db->enableExceptions(true);
        $db->exec("PRAGMA journal_mode=WAL;");
        $db->exec("PRAGMA synchronous=NORMAL;");
        $db->exec("CREATE TABLE IF NOT EXISTS broadcast_states (
            chat_id INTEGER PRIMARY KEY,
            status TEXT NOT NULL,
            data TEXT NOT NULL DEFAULT '{}'
        )");
        $db->exec("CREATE TABLE IF NOT EXISTS user_access (
            user_id INTEGER PRIMARY KEY,
            status TEXT NOT NULL DEFAULT 'allowed'
        )");
        $db->exec("CREATE TABLE IF NOT EXISTS broadcast_queue (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            data TEXT NOT NULL,
            reply_markup TEXT,
            admin_cid INTEGER NOT NULL,
            status TEXT NOT NULL DEFAULT 'pending',
            total_count INTEGER DEFAULT 0,
            success_count INTEGER DEFAULT 0,
            fail_count INTEGER DEFAULT 0,
            last_user_id INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");
    }
    return $db;
}

function saveBroadcastState(int $chatId, string $status, array $data = []): void {
    $db   = getBroadcastDB();
    $stmt = $db->prepare("INSERT OR REPLACE INTO broadcast_states (chat_id, status, data) VALUES (:cid, :st, :dt)");
    $stmt->bindValue(':cid', $chatId, SQLITE3_INTEGER);
    $stmt->bindValue(':st', $status, SQLITE3_TEXT);
    $stmt->bindValue(':dt', json_encode($data, JSON_UNESCAPED_UNICODE), SQLITE3_TEXT);
    $stmt->execute();
}

function getBroadcastState(int $chatId): array {
    $db   = getBroadcastDB();
    $stmt = $db->prepare("SELECT status, data FROM broadcast_states WHERE chat_id = :cid");
    $stmt->bindValue(':cid', $chatId, SQLITE3_INTEGER);
    $row = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
    if (!$row) return ['status' => null, 'data' => []];
    return ['status' => $row['status'], 'data' => json_decode((string)$row['data'], true) ?: []];
}

function clearBroadcastState(int $chatId): void {
    $db   = getBroadcastDB();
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
        $params['caption'] = $caption;
        return EmeraldDev('sendPhoto', $params);
    } elseif (!empty($data['bc_video'])) {
        $params['video']   = $data['bc_video'];
        $params['caption'] = $caption;
        return EmeraldDev('sendVideo', $params);
    } elseif (!empty($data['bc_doc'])) {
        $params['document'] = $data['bc_doc'];
        $params['caption']  = $caption;
        return EmeraldDev('sendDocument', $params);
    } elseif (!empty($data['bc_gif'])) {
        $params['animation'] = $data['bc_gif'];
        $params['caption']   = $caption;
        return EmeraldDev('sendAnimation', $params);
    } elseif (!empty($data['bc_audio'])) {
        $params['audio']   = $data['bc_audio'];
        $params['caption'] = $caption;
        return EmeraldDev('sendAudio', $params);
    } elseif (!empty($data['bc_voice'])) {
        $params['voice']   = $data['bc_voice'];
        $params['caption'] = $caption;
        return EmeraldDev('sendVoice', $params);
    } else {
        $params['text'] = $caption ?? " (Bo'sh xabar)";
        return EmeraldDev('sendMessage', $params);
    }
}

function triggerBroadcastWorker(): void {
    $script = __FILE__;
    if (PHP_OS_FAMILY === 'Windows') {
        pclose(popen("start /B php " . escapeshellarg($script) . " cron", "r"));
    } else {
        exec("php " . escapeshellarg($script) . " cron > /dev/null 2>&1 &");
    }
}

function handleEmeraldDevBroadcast($update, $adminId) {
    if (!$update) return false;

    $db = getBroadcastDB();

    if (isset($update->message->from->id)) {
        $uid = (int)$update->message->from->id;
        $stmt = $db->prepare("INSERT OR IGNORE INTO user_access (user_id, status) VALUES (:uid, 'allowed')");
        $stmt->bindValue(':uid', $uid, SQLITE3_INTEGER);
        $stmt->execute();
    }

    $message      = $update->message ?? null;
    $callbackData = $update->callback_query->data ?? null;

    if ($callbackData) {
        $cid  = (int)$update->callback_query->message->chat->id;
        $uid  = (int)$update->callback_query->from->id;
        $qid  = $update->callback_query->id;
        $mid  = (int)$update->callback_query->message->message_id;

        if ($uid != $adminId && !in_array($uid, (array)$adminId)) {
            return false;
        }

        if (strpos($callbackData, 'bc_') !== 0 && $callbackData !== 'admin_panel' && $callbackData !== 'admin_broadcast') {
            return false;
        }

        $state = getBroadcastState($cid);

        if ($callbackData === 'admin_panel' || $callbackData === 'admin_broadcast') {
            clearBroadcastState($cid);
            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $mid]);
            $step = EmeraldDev('sendMessage', [
                'chat_id'    => $cid,
                'text'       => "📨 <b>1-qadam: Xabar matnini kiriting:</b>\n\n<i>Matn bo'lmasa, <b>O'tkazib yuborish</b> tugmasini bosing.</i>",
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode(['inline_keyboard' => [
                    [['text' => "⏭ O'tkazib yuborish", 'callback_data' => 'bc_skip_text']],
                    [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']],
                ]])
            ]);
            saveBroadcastState($cid, 'waiting_text', ['step1_mid' => $step->result->message_id ?? null]);
            EmeraldDev('answerCallbackQuery', ['callback_query_id' => $qid]);
            return true;
        }
        elseif ($callbackData === 'bc_skip_text') {
            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $mid]);
            $state['data']['bc_text'] = null;
            $step = EmeraldDev('sendMessage', [
                'chat_id'    => $cid,
                'text'       => "📨 <b>2-qadam: Media yuboring:</b>\n\n<i>(Rasm, Video, Fayl/Hujjat, GIF animatsiya, Musiqa/Audio yoki Ovozli xabar yuborishingiz mumkin)\n\nMedia bo'lmasa, <b>O'tkazib yuborish</b> tugmasini bosing.</i>",
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode(['inline_keyboard' => [
                    [['text' => "⏭ O'tkazib yuborish", 'callback_data' => 'bc_skip_media']],
                    [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']],
                ]])
            ]);
            $state['data']['step2_mid'] = $step->result->message_id ?? null;
            saveBroadcastState($cid, 'waiting_media', $state['data']);
            EmeraldDev('answerCallbackQuery', ['callback_query_id' => $qid]);
            return true;
        }
        elseif ($callbackData === 'bc_skip_media') {
            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $mid]);
            $state['data']['bc_photo'] = null;
            $state['data']['bc_video'] = null;
            $state['data']['bc_doc']   = null;
            $state['data']['bc_gif']   = null;
            $state['data']['bc_audio'] = null;
            $state['data']['bc_voice'] = null;

            $step = EmeraldDev('sendMessage', [
                'chat_id'    => $cid,
                'text'       => "📨 <b>3-qadam: Tugma (Inline Button) qo'shasizmi?</b>",
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode(['inline_keyboard' => [
                    [['text' => "🔗 Tugma qo'shish", 'callback_data' => 'bc_add_btn']],
                    [['text' => '⏭ Tugmasiz', 'callback_data' => 'bc_no_btn']],
                    [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']],
                ]])
            ]);
            $state['data']['step3_mid'] = $step->result->message_id ?? null;
            saveBroadcastState($cid, 'waiting_btn_choice', $state['data']);
            EmeraldDev('answerCallbackQuery', ['callback_query_id' => $qid]);
            return true;
        }
        elseif ($callbackData === 'bc_add_btn') {
            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $mid]);
            $step = EmeraldDev('sendMessage', [
                'chat_id'    => $cid,
                'text'       => "📨 <b>3-qadam: Tugmalarni namuna bo'yicha kiriting:</b>\n\n" .
                                "<pre>[KANAL+https://t.me/education_coders]\n[Yangiliklar+https://t.me/education_coders]</pre>",
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode(['inline_keyboard' => [
                    [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']],
                ]])
            ]);
            $state['data']['step4_mid'] = $step->result->message_id ?? null;
            saveBroadcastState($cid, 'waiting_btn_text', $state['data']);
            EmeraldDev('answerCallbackQuery', ['callback_query_id' => $qid]);
            return true;
        }
        elseif ($callbackData === 'bc_no_btn') {
            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $mid]);
            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $state['data']['step3_mid'] ?? 0]);
            $state['data']['bc_buttons_raw'] = null;
            
            $replyMarkup = parseBroadcastKeyboard(null);
            $preview = sendBroadcastPayload($cid, $state['data'], $replyMarkup);
            $pMid    = $preview->result->message_id ?? null;

            $confirm = EmeraldDev('sendMessage', [
                'chat_id'    => $cid,
                'text'       => "❓ <b>Ushbu xabar barcha a'zolarga tarqatilsinmi?</b>",
                'parse_mode' => 'HTML',
                'reply_to_message_id' => $pMid,
                'reply_markup' => json_encode(['inline_keyboard' => [[
                    ['text' => '✅ Ha, yuborilsin', 'callback_data' => 'bc_confirm'],
                    ['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel'],
                ]]])
            ]);
            $state['data']['preview_mid'] = $pMid;
            $state['data']['confirm_mid'] = $confirm->result->message_id ?? null;
            saveBroadcastState($cid, 'preview', $state['data']);
            EmeraldDev('answerCallbackQuery', ['callback_query_id' => $qid]);
            return true;
        }
        elseif ($callbackData === 'bc_confirm') {
            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $state['data']['preview_mid'] ?? 0]);
            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $state['data']['confirm_mid'] ?? 0]);
            clearBroadcastState($cid);

            $replyMarkup = parseBroadcastKeyboard($state['data']['bc_buttons_raw'] ?? '');

            $stmt = $db->prepare("INSERT INTO broadcast_queue (data, reply_markup, admin_cid, status) VALUES (:dt, :rm, :acid, 'pending')");
            $stmt->bindValue(':dt', json_encode($state['data'], JSON_UNESCAPED_UNICODE), SQLITE3_TEXT);
            $stmt->bindValue(':rm', $replyMarkup ? json_encode($replyMarkup, JSON_UNESCAPED_UNICODE) : null, SQLITE3_TEXT);
            $stmt->bindValue(':acid', $cid, SQLITE3_INTEGER);
            $stmt->execute();

            EmeraldDev('sendMessage', [
                'chat_id'    => $cid,
                'text'       => "🚀 <b>Xabar navbatga qo'shildi va tarqatila boshlandi!</b>\n\n<i>Botdan bemalol foydalanishingiz mumkin, tarqatish yakunlangach sizga hisobot yuboriladi.</i>",
                'parse_mode' => 'HTML',
            ]);
            triggerBroadcastWorker();
            EmeraldDev('answerCallbackQuery', ['callback_query_id' => $qid, 'text' => "Navbatga qo'shildi!"]);
            return true;
        }
        elseif ($callbackData === 'bc_cancel') {
            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $state['data']['preview_mid'] ?? 0]);
            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $state['data']['confirm_mid'] ?? 0]);
            clearBroadcastState($cid);
            EmeraldDev('sendMessage', [
                'chat_id'    => $cid,
                'text'       => "🔧 <b>Admin panel</b>\n\nXabar yuborish bekor qilindi.",
                'parse_mode' => 'HTML',
            ]);
            EmeraldDev('answerCallbackQuery', ['callback_query_id' => $qid, 'text' => "Bekor qilindi"]);
            return true;
        }
    }

    if ($message) {
        $cid = (int)$message->chat->id;
        $uid = (int)$message->from->id;
        $mid = (int)$message->message_id;
        $txt = $message->text ?? null;

        if ($uid != $adminId && !in_array($uid, (array)$adminId)) {
            return false;
        }

        $state      = getBroadcastState($cid);
        $statusName = $state['status'] ?? null;

        if ($txt === '/broadcast' || $txt === '🗣 Userlarga xabar yuborish') {
            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $mid]);
            clearBroadcastState($cid);
            $step = EmeraldDev('sendMessage', [
                'chat_id'    => $cid,
                'text'       => "🔧 <b>Admin panel — Xabar yuborish bo'limi</b>\n\n📨 <b>1-qadam: Xabar matnini kiriting:</b>\n\n<i>Matn bo'lmasa, <b>O'tkazib yuborish</b> tugmasini bosing.</i>",
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode(['inline_keyboard' => [
                    [['text' => "⏭ O'tkazib yuborish", 'callback_data' => 'bc_skip_text']],
                    [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']],
                ]])
            ]);
            saveBroadcastState($cid, 'waiting_text', ['step1_mid' => $step->result->message_id ?? null]);
            return true;
        }

        if ($statusName === 'waiting_text') {
            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $mid]);
            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $state['data']['step1_mid'] ?? 0]);

            $step = EmeraldDev('sendMessage', [
                'chat_id'    => $cid,
                'text'       => "📨 <b>2-qadam: Media yuboring:</b>\n\n<i>(Rasm, Video, Fayl/Hujjat, GIF animatsiya, Musiqa/Audio yoki Ovozli xabar yuborishingiz mumkin)\n\nMedia bo'lmasa, <b>O'tkazib yuborish</b> tugmasini bosing.</i>",
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode(['inline_keyboard' => [
                    [['text' => "⏭ O'tkazib yuborish", 'callback_data' => 'bc_skip_media']],
                    [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']],
                ]])
            ]);
            saveBroadcastState($cid, 'waiting_media', [
                'bc_text'   => $txt,
                'step2_mid' => $step->result->message_id ?? null,
            ]);
            return true;
        }

        if ($statusName === 'waiting_media') {
            $hasMedia = false;

            if (isset($message->photo)) {
                $photo = end($message->photo);
                $state['data']['bc_photo'] = $photo->file_id;
                $hasMedia = true;
            } elseif (isset($message->video)) {
                $state['data']['bc_video'] = $message->video->file_id;
                $hasMedia = true;
            } elseif (isset($message->document)) {
                $state['data']['bc_doc']   = $message->document->file_id;
                $hasMedia = true;
            } elseif (isset($message->animation)) {
                $state['data']['bc_gif']   = $message->animation->file_id;
                $hasMedia = true;
            } elseif (isset($message->audio)) {
                $state['data']['bc_audio'] = $message->audio->file_id;
                $hasMedia = true;
            } elseif (isset($message->voice)) {
                $state['data']['bc_voice'] = $message->voice->file_id;
                $hasMedia = true;
            }

            if (!$hasMedia) {
                EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $mid]);
                EmeraldDev('sendMessage', [
                    'chat_id'    => $cid,
                    'text'       => "⚠️ <b>Iltimos, faqat media fayl yuboring!</b>\n\n<i>(Rasm, Video, Fayl/Hujjat, GIF animatsiya, Musiqa/Audio yoki Ovozli xabar yuborishingiz kerak)\n\nMedia bo'lmasa, <b>O'tkazib yuborish</b> tugmasini bosing.</i>",
                    'parse_mode' => 'HTML',
                    'reply_markup' => json_encode(['inline_keyboard' => [
                        [['text' => "⏭ O'tkazib yuborish", 'callback_data' => 'bc_skip_media']],
                        [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']],
                    ]])
                ]);
                return true;
            }

            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $mid]);
            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $state['data']['step2_mid'] ?? 0]);

            $step = EmeraldDev('sendMessage', [
                'chat_id'    => $cid,
                'text'       => "📨 <b>3-qadam: Tugma (Inline Button) qo'shasizmi?</b>",
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode(['inline_keyboard' => [
                    [['text' => "🔗 Tugma qo'shish", 'callback_data' => 'bc_add_btn']],
                    [['text' => '⏭ Tugmasiz', 'callback_data' => 'bc_no_btn']],
                    [['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel']],
                ]])
            ]);
            $state['data']['step3_mid'] = $step->result->message_id ?? null;
            saveBroadcastState($cid, 'waiting_btn_choice', $state['data']);
            return true;
        }

        if ($statusName === 'waiting_btn_text') {
            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $mid]);
            EmeraldDev('deleteMessage', ['chat_id' => $cid, 'message_id' => $state['data']['step4_mid'] ?? 0]);

            $state['data']['bc_buttons_raw'] = $txt;
            
            $replyMarkup = parseBroadcastKeyboard($txt);
            $preview = sendBroadcastPayload($cid, $state['data'], $replyMarkup);
            $pMid    = $preview->result->message_id ?? null;

            $confirm = EmeraldDev('sendMessage', [
                'chat_id'    => $cid,
                'text'       => "❓ <b>Ushbu xabar barcha a'zolarga tarqatilsinmi?</b>",
                'parse_mode' => 'HTML',
                'reply_to_message_id' => $pMid,
                'reply_markup' => json_encode(['inline_keyboard' => [[
                    ['text' => '✅ Ha, yuborilsin', 'callback_data' => 'bc_confirm'],
                    ['text' => '❌ Bekor qilish', 'callback_data' => 'bc_cancel'],
                ]]])
            ]);
            $state['data']['preview_mid'] = $pMid;
            $state['data']['confirm_mid'] = $confirm->result->message_id ?? null;
            saveBroadcastState($cid, 'preview', $state['data']);
            return true;
        }
    }

    return false;
}

function runEmeraldDevBroadcastWorker($adminId): void {
    $db   = getBroadcastDB();
    $stmt = $db->prepare("SELECT * FROM broadcast_queue WHERE status IN ('pending', 'processing') ORDER BY id ASC LIMIT 1");
    $row  = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

    if (!$row) return;

    $queueId      = (int)$row['id'];
    $adminCid     = (int)$row['admin_cid'];
    $postData     = json_decode((string)$row['data'], true) ?: [];
    $replyMarkup  = json_decode((string)$row['reply_markup'], true);
    $lastUserId   = (int)$row['last_user_id'];
    $successCount = (int)$row['success_count'];
    $failCount    = (int)$row['fail_count'];

    $updateStmt = $db->prepare("UPDATE broadcast_queue SET status = 'processing' WHERE id = :qid");
    $updateStmt->bindValue(':qid', $queueId, SQLITE3_INTEGER);
    $updateStmt->execute();

    $adminIds = (array)$adminId;

    if ($lastUserId === 0) {
        foreach ($adminIds as $aId) {
            try {
                $res = sendBroadcastPayload((int)$aId, $postData, $replyMarkup);
                if (isset($res->ok) && $res->ok === true) {
                    $successCount++;
                }
            } catch (Throwable $e) {}
        }
    }

    $uStmt = $db->prepare("SELECT user_id FROM user_access WHERE status = 'allowed' AND user_id > :lastId ORDER BY user_id ASC");
    $uStmt->bindValue(':lastId', $lastUserId, SQLITE3_INTEGER);
    $uResult = $uStmt->execute();

    $batchCounter = 0;

    while ($uRow = $uResult->fetchArray(SQLITE3_ASSOC)) {
        $targetUid = (int)$uRow['user_id'];

        if (in_array($targetUid, $adminIds, true)) {
            $lastUserId = $targetUid;
            continue;
        }

        try {
            $res = sendBroadcastPayload($targetUid, $postData, $replyMarkup);
            if (isset($res->ok) && $res->ok === true) {
                $successCount++;
            } else {
                $failCount++;
                $bStmt = $db->prepare("UPDATE user_access SET status = 'blocked' WHERE user_id = :uid");
                $bStmt->bindValue(':uid', $targetUid, SQLITE3_INTEGER);
                $bStmt->execute();
            }
        } catch (Throwable $e) {
            $failCount++;
        }

        $lastUserId = $targetUid;
        $batchCounter++;

        if ($batchCounter % 20 === 0) {
            $progStmt = $db->prepare("UPDATE broadcast_queue SET last_user_id = :luid, success_count = :sc, fail_count = :fc WHERE id = :qid");
            $progStmt->bindValue(':luid', $lastUserId, SQLITE3_INTEGER);
            $progStmt->bindValue(':sc', $successCount, SQLITE3_INTEGER);
            $progStmt->bindValue(':fc', $failCount, SQLITE3_INTEGER);
            $progStmt->bindValue(':qid', $queueId, SQLITE3_INTEGER);
            $progStmt->execute();
        }

        usleep(35000);
    }

    $doneStmt = $db->prepare("UPDATE broadcast_queue SET status = 'completed', last_user_id = :luid, success_count = :sc, fail_count = :fc WHERE id = :qid");
    $doneStmt->bindValue(':luid', $lastUserId, SQLITE3_INTEGER);
    $doneStmt->bindValue(':sc', $successCount, SQLITE3_INTEGER);
    $doneStmt->bindValue(':fc', $failCount, SQLITE3_INTEGER);
    $doneStmt->bindValue(':qid', $queueId, SQLITE3_INTEGER);
    $doneStmt->execute();

    EmeraldDev('sendMessage', [
        'chat_id'    => $adminCid,
        'text'       => "🚀 <b>Xabar yuborish yakunlandi!</b>\n\n✅ Muvaffaqiyatli: <b>{$successCount}</b>\n❌ Muvaffaqiyatsiz: <b>{$failCount}</b>",
        'parse_mode' => 'HTML',
    ]);
}

if (PHP_SAPI === 'cli' || (isset($argv[1]) && $argv[1] === 'cron') || isset($_GET['cron'])) {
    $adminId = 7497765846;
    runEmeraldDevBroadcastWorker($adminId);
    if (PHP_SAPI !== 'cli') {
        echo "✅ Broadcast worker finished.";
    }
    exit;
}
