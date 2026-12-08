<?php
$bot_token = "API_TOKEN"; //Bot API tokeni yoziladi
$api_url = "https://api.telegram.org/bot$bot_token/";

function sendMessage($chat_id, $text, $api_url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url . "sendMessage");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, [
        "chat_id" => $chat_id,
        "text" => $text
    ]);

    $res = curl_exec($ch);

    if (curl_errno($ch)) {
        error_log("Telegram API xatosi: " . curl_error($ch));
    }
    curl_close($ch);

    return $res;
}

$update = json_decode(file_get_contents("php://input"), true);

if (isset($update["message"])) {
    $chat_id = $update["message"]["chat"]["id"];
    $text = $update["message"]["text"] ?? "";

    if ($text === "") {
        sendMessage($chat_id, "❌Hech narsa yubormadingiz!", $api_url);
        exit;
    }

    $emoji_codes = [];
    $len = mb_strlen($text, "UTF-8");

    for ($i = 0; $i < $len; $i++) {
        $char = mb_substr($text, $i, 1, "UTF-8");
        $emoji_codes[] = strtoupper(bin2hex(mb_convert_encoding($char, "UTF-32", "UTF-8")));
    }

    $reply = "📩: $text\n\n🔢 Unicode kodlari:\n" . implode("\n", $emoji_codes);

    if (mb_strlen($reply) > 4000) {
        $reply = mb_substr($reply, 0, 4000) . "\n...\n⚠️ Matn juda uzun kesildi.";
    }

    sendMessage($chat_id, $reply, $api_url);
}
?>