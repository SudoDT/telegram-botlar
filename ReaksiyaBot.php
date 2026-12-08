<?php
$bot_token = "PASTE_YOUR_BOT_TOKEN_HERE";

define("TOKEN", "API_TOKEN");
$owner_id = "ADMIN_ID";

if (!is_dir("channels")) {
	mkdir("channels", 0777, true);
}
if (!is_dir("reaksiya")) {
	mkdir("reaksiya", 0777, true);
}
if (!is_dir("stats")) {
	mkdir("stats", 0777, true);
}
if (!is_dir("step")) {
	mkdir("step", 0777, true);
}
/*
if (!file_exists("channels/channels.id")) {
	file_put_contents("channels/channels.id", "-1002449560053");
}
*/
$user_ids = file_get_contents("stats/user.ids");
$channel_ids = file_get_contents("stats/channel.ids");
$users = substr_count($user_ids, "\n");
$channels = substr_count($channel_ids, "\n");

$emojilar = [1 => "👍", 2 => "👎", 3 => "❤", 4 => "🔥", 5 => "🥰", 6 => "👏", 7 => "😁", 8 => "🤔", 9 => "🤯", 10 => "😱", 11 => "🤬", 12 => "😢", 13 => "🎉", 14 => "🤩", 15 => "🤮", 16 => "💩", 17 => "🙏", 18 => "👌", 19 => "🕊", 20 => "🤡", 21 => "🥱", 22 => "🥴", 23 => "😍", 24 => "🐳", 25 => "❤‍🔥", 26 => "🌚", 27 => "🌭", 28 => "💯", 29 => "🤣", 30 => "⚡", 31 => "🍌", 32 => "🏆", 33 => "💔", 34 => "🤨", 35 => "😐", 36 => "🍓", 37 => "🍾", 38 => "💋", 39 => "🖕", 40 => "😈", 41 => "😴", 42 => "😭", 43 => "🤓", 44 => "👻", 45 => "👨‍💻", 46 => "👀", 47 => "🎃", 48 => "🙈", 49 => "😇", 50 => "😨", 51 => "🤝", 52 => "✍", 53 => "🤗", 54 => "🫡", 55 => "🎅", 56 => "🎄", 57 => "☃", 58 => "💅", 59 => "🤪", 60 => "🗿", 61 => "🆒", 62 => "💘", 63 => "🙉", 64 => "🦄", 65 => "😘", 66 => "💊", 67 => "🙊", 68 => "😎", 69 => "👾", 70 => "🤷‍♂", 71 => "🤷", 72 => "🤷‍♀", 73 => "😡",];
$emojilar_txt = "reaksiya/emojilar.txt";
$emoji_text = implode("\n", $emojilar);
file_put_contents($emojilar_txt, $emoji_text);
$qatorlar = file($emojilar_txt, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$users_file = array_map("trim", file("stats/user.ids", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
$users_file = array_filter($users_file, is_numeric);
$users_file = array_unique($users_file);
$channels_file = file("stats/channel.ids", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$channels_file = array_unique($channels_file);
for ($i = 0; $i < count($qatorlar); $i++) {
	$ {
		"emoji_" . ($i + 1)
	} = $qatorlar[$i];
}
$inline_keyboard = [];
$row = [];
foreach ($qatorlar as $emoji) {
	$call_text = "reaksiya_" . $emoji;
	if (mb_strlen($call_text) > 64) {
		$call_text = "reaksiya_" . base64_encode($emoji);
	}
	$row[] = [
		"text" => $emoji,
		"callback_data" => $call_text
	];
	if (count($row) == 7) {
		$inline_keyboard[] = $row;
		$row = [];
	}
}
if (!empty($row)) {
	$inline_keyboard[] = $row;
}

$php_input = file_get_contents("php://input");
$updates = json_decode($php_input, true);
$message = $updates["message"];
$message_id = $message["message_id"];
$ch_id = $message["chat"]["id"];
$ch_user = $message["chat"]["username"];
$ch_title = $message["chat"]["title"];
$type = $message["chat"]["type"];
$id = $message["from"]["id"];
$first = $message["from"]["first_name"];
$last = $message["from"]["last_name"];
$user = $message["from"]["username"];
$full = "<a href='tg:user?id=$id'>$first $last</a>";
$full_ = "<a href='tg:user?id=$id'>$id</a>";
$message_text = $message["text"];
$my = $updates["my_chat_member"];
$my_ch_id = $my["chat"]["id"];
$my_ch_user = $my["chat"]["username"];
$my_ch_title = $my["chat"]["title"];
$my_type = $my["chat"]["type"];
$my_id = $my["from"]["id"];
$my_first = $my["from"]["first_name"];
$my_last = $my["from"]["last_name"];
$my_user = $my["from"]["username"];
$my_full = "<a href='tg:user?id=$my_id'>$my_first $my_last</a>";
$my_full_ = "<a href='tg:user?id=$my_id'>$my_id</a>";
$new = $my["new_chat_member"];
$new_status = $new["status"];
$old = $my["old_chat_member"];
$old_status = $old["status"];
$post = $updates["channel_post"];
$post_message_id = $post["message_id"];
$post_ch_id = $post["chat"]["id"];
$post_ch_title = $post["chat"]["title"];
$post_ch_user = $post["chat"]["username"];
$post_text = $post["text"];

$call = $updates["callback_query"];
$callback_id = $call["id"];
$call_message = $call["message"];
$call_message_id = $call_message["message_id"];
$call_ch_id = $call_message["chat"]["id"];
$call_type = $call_message["chat"]["type"];
$call_id = $call["from"]["id"];
$call_text = $call["data"];

$reaksiya_1 = file_get_contents("reaksiya/$ch_id.txt");
$reaksiya_2 = file_get_contents("reaksiya/$call_ch_id.txt");
$next_step_1 = file_get_contents("step/$id.step");
$next_step_2 = file_get_contents("step/$call_ch_id.step");

bot("setMyCommands", [
	"commands" => [
		["command" => "start", "description" => "Botni ishga tushirish"],
		["command" => "reaksiya", "description" => "Reaksiyani tanlash"],
		["command" => "panel", "description" => "Admin panelga kirish"]
	]
]);

function bot($method, $datas = []) {
	$url = "https://api.telegram.org/bot".TOKEN."/$method";
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datas));
	curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
	$res = curl_exec($ch);
	if (curl_errno($ch)) {
		echo "cURL error:" .curl_error($ch);
	}
	curl_close($ch);
	return json_decode($res, true);
}

function deleteFile($file_name) {
	if (is_dir($file_name)) {
		$files = array_diff(scandir($file_name), array(".", ".."));
		foreach ($files as $file) {
			deleteFile($file_name . DIRECTORY_SEPARATOR . $file);
		}
		return @rmdir($file_name);
	} elseif (is_file($file_name)) {
		return unlink($file_name);
	}
	return false;
}

function getMe() {
	return bot("getMe")["result"];
}

function getChat($ch) {
	return bot("getChat", ["chat_id" => $ch])["result"];
}

function getAdmins($ch) {
	return bot("getChatAdministrators", ["chat_id" => $ch])["result"];
}

function getMember($ch, $u) {
	return bot("getChatMember", ["chat_id" => $ch, "user_id" => $u])["result"];
}

$ch_link = getChat($ch_id)["invite_link"];
$ch_full = "<a href='$ch_link'>$ch_title</a>";
$my_ch_link = getChat($my_ch_id)["invite_link"];
$my_ch_full = "<a href='$my_ch_link'>$my_ch_title</a>";
$my_ch_full_ = "<a href='$my_ch_link'>$my_ch_id</a>";
$request_ch_link = getChat($request_ch_id)["invite_link"];
$request_ch_full = "<a href='$request_ch_link'>$request_ch_title</a>";

$bot = getMe();
$bot_user = $bot["username"];
$owner_user = getChat($owner_id)["username"] ?? "JAVOHlRMAN";

function setMessageReaction($ch, $m, $e) {
	return bot("setMessageReaction", [
		"chat_id" => $ch,
		"message_id" => $m,
		"reaction" => json_encode(
			array([
				"type" => "emoji",
				"emoji" => $e,
			]),
		),
		"is_big" => false
	]);
}
function emojiReaction($ch, $m) {
	global $emojilar;
	$reaksiya_1 = file_get_contents("reaksiya/$ch.txt");
	if ($reaksiya_1 == null) {
		$random = array_rand($emojilar);
		$random_emoji = $emojilar[$random];
		return bot("setMessageReaction", [
			"chat_id" => $ch,
			"message_id" => $m,
			"reaction" => json_encode(
				array([
					"type" => "emoji",
					"emoji" => $random_emoji,
				]),
			),
			"is_big" => false,
		]);
	} else {
		return bot("setMessageReaction", [
			"chat_id" => $ch,
			"message_id" => $m,
			"reaction" => json_encode(
				array([
					"type" => "emoji",
					"emoji" => $reaksiya_1,
				]),
			),
			"is_big" => false,
		]);
	}
}

function joinchat($ch) {
	global $message_id;
	$inline_key = array("inline_keyboard");
	$channels_id = file_get_contents("channels/channels.id");
	if ($channels_id == null) {
		return true;
	} else {
		$channels_ids = explode("\n", $channels_id);
		for ($i = 0; $i <= count($channels_ids) - 1; $i++) {
			$channel_id = trim($channels_ids[$i]);
			$status = bot("getChatMember", [
				"chat_id" => $channel_id,
				"user_id" => $ch,
			])["result"]["status"];
			$channel_link = getChat($channel_id)["invite_link"];
			if ($status == "creator" or $status == "administrator" or $status == "member") {
				$inline_key["inline_keyboard"][$i][0]["text"] = "Obuna bo`ldingiz";
				$inline_key["inline_keyboard"][$i][0]["url"] = $channel_link;
			} else {
				$inline_key["inline_keyboard"][$i][0]["text"] = $i + 1 ." - kanal";
				$inline_key["inline_keyboard"][$i][0]["url"] = $channel_link;
				$result_member = true;
			}
		}
		$inline_key["inline_keyboard"][$i][0]["text"] = "Obuna bo`ldim";
		$inline_key["inline_keyboard"][$i][0]["callback_data"] = "obuna_boldim";
		if ($result_member == true) {
			bot("sendMessage", [
				"chat_id" => $ch,
				"text" => "Bot ishlashi uchun quyidagi kanallarga obuna bo`ling",
				"parse_mode" => "html",
				"reply_to_message_id" => $message_id,
				"allow_sending_without_reply" => true,
				"disable_web_page_preview" => true,
				"reply_markup" => json_encode($inline_key),
			]);
			return false;
		} else {
			return true;
		}
	}
}

if ($message) {
	emojiReaction($ch_id, $message_id);
	if ($type == "private") {
		if (mb_stripos($user_ids, $ch_id) == false) {
			file_put_contents("stats/user.ids", "$user_ids\n$ch_id");
			bot("sendMessage", [
				"chat_id" => $owner_id,
				"text" => "Yangi foydalanuvchi\n
ID: $full_
Ism: $full
Foydalanuvchi nom: @$user",
				"parse_mode" => "html",
				"disable_web_page_preview" => true,
				"reply_markup" => json_encode([
					"inline_keyboard" => [[[
						"text" => $first . $last,
						"url" => "tg:user?id=$id",
					]]],
				]),
			]);
		}
	}
}

if (mb_stripos($call_text, "reaksiya_") !== false) {
	$tanlangan_emoji = str_replace("reaksiya_", "", $call_text);
	if (base64_encode(base64_decode($tanlangan_emoji, true)) === $tanlangan_emoji) {
		$tanlangan_emoji = base64_decode($tanlangan_emoji);
	}
	$fayl_nomi = "reaksiya/$call_ch_id.txt";
	file_put_contents($fayl_nomi, $tanlangan_emoji);
	bot("answerCallbackQuery", [
		"callback_query_id" => $callback_id,
		"text" => "Siz `$tanlangan_emoji` reaksiyasini tanladingiz",
		"show_alert" => true,
	]);
	bot("editMessageText", [
		"chat_id" => $call_ch_id,
		"message_id" => $call_message_id,
		"text" => "Hozir bosilayotgan reaksiya: `$tanlangan_emoji` reaksiya",
		"parse_mode" => "HTML",
		"reply_markup" => json_encode([
			"inline_keyboard" => [
				[
					["text" => $tanlangan_emoji, "callback_data" => "reaksiya_" . $tanlangan_emoji]
				]
			],
		]),
	]);
}

if ($my and $my_type == "channel" and mb_stripos($channel_ids, $my_ch_id) == false) {
	file_put_contents("stats/channel.ids", "$channel_ids\n$my_ch_id");
	bot("sendMessage", [
		"chat_id" => $owner_id,
		"text" => "Yangi kanal\n
ID: $my_ch_full_
Nom: $my_ch_full
Foydalanuvchi nom: @$my_ch_user
Havola: $my_ch_link",
		"parse_mode" => "html",
		"disable_web_page_preview" => true,
		"reply_markup" => json_encode([
			"inline_keyboard" => [[[
				"text" => $my_ch_title,
				"url" => $my_ch_link,
			]], [[
				"text" => "$my_first $my_last",
				"url" => "tg:user?id=$my_id",
			]]],
		]),
	]);
}

if ($post) {
	$get_chat = bot("getChat", ["chat_id" => $post_ch_id]);
	$reactions = $get_chat["result"]["available_reactions"];
	$array_random = array_rand($reactions);
	$random_emoji = $reactions[$array_random]["emoji"];
	setMessageReaction($post_ch_id, $post_message_id, $random_emoji);
	if (mb_stripos($channel_ids, $post_ch_id) == false) {
		file_put_contents("stats/channel.ids", "$channel_ids\n$post_ch_id");
		bot("sendMessage", [
			"chat_id" => $owner_id,
			"text" => "Yangi kanal\n
ID: $post_ch_id
Foydalanuvchi nom: @$post_ch_user",
			"parse_mode" => "HTML",
			"disable_web_page_preview" => true,
		]);
	}
}

$admin_panel = json_encode([
	"keyboard" => [[[
		"text" => "Statistika",
	], [
		"text" => "Xabar",
	]]],
	"resize_keyboard" => true
]);

if ($message_text == "/start" and joinchat($id) == true) {
	bot("sendMessage", [
		"chat_id" => $ch_id,
		"text" => "Reaksiya Bosuvchi botga xush kelibsiz
« /reaksiya » buyrug`i orqali kerakli reaksiyani tanlashingiz mumkin

Menyuni tanlang",
		"parse_mode" => "html",
		"reply_to_message_id" => $message_id,
		"reply_markup" => json_encode([
			"keyboard" => [[[
				"text" => "Kanalga qo`shish",
			]]],
			"resize_keyboard" => true,
		])
	]);
}

if ($message_text == "Kanalga qo`shish" and joinchat($id) == true) {
	bot("sendMessage", [
		"chat_id" => $ch_id,
		"text" => "@$bot_user ni kanalingizga admin qiling",
		"parse_mode" => "HTML",
		"reply_to_message_id" => $message_id,
		"reply_markup" => json_encode([
			"inline_keyboard" => [[[
				"text" => "Kanalga admin qilish",
				"url" => "t.me/AuksionPlusBot?startchannel",
			]]],
		]),
	]);
}



if ($message_text == "/reaksiya" or $message_text == "/reaksiya@$bot_user" and joinchat($id) == true) {
	bot("sendMessage", [
		"chat_id" => $ch_id,
		"text" => "Hozir bosilayotgan reaksiya: `$reaksiya_1` reaksiyasi",
		"parse_mode" => "HTML",
		"reply_to_message_id" => $message_id,
		"reply_markup" => json_encode([
			"inline_keyboard" => $inline_keyboard,
		]),
	]);
}

if ($message_text == "/panel" and $id == $owner_id) {
	bot("sendMessage", [
		"chat_id" => $ch_id,
		"text" => "$full admin panelga xush kelibsiz",
		"parse_mode" => "html",
		"reply_to_message_id" => $message_id,
		"reply_markup" => $admin_panel,
	]);
}

if ($message_text == "/stat" or $message_text == "Statistika" and $id == $owner_id) {
	bot("sendMessage", [
		"chat_id" => $ch_id,
		"text" => "Aktiv foydalanuvchilar: $users ta
Aktiv kanallar: $channels ta",
		"parse_mode" => "html",
		"reply_to_message_id" => $message_id,
		"reply_markup" => json_encode([
			"inline_keyboard" => [[[
				"text" => "Yangilash",
				"callback_data" => "yangilash",
			]]],
		]),
	]);
}

if ($message_text == "Kanallar" and $id == $owner_id) {
	bot("sendMessage", [
		"chat_id" => $ch_id,
		"text" => "Kanallar bo`limiga xush kelibsiz

Menyuni tanlang",
		"parse_mode" => "html",
		"reply_to_message_id" => $message_id,
		"reply_markup" => json_encode([
			"inline_keyboard" => [[[
				"text" => "Kanal qo`shish",
				"callback_data" => "kanal_qoshish",
			], [
				"text" => "Kanal o`chirish",
				"callback_data" => "kanal_ochirish",
			]], [[
				"text" => "Kanallar ro`yxati",
				"callback_data" => "kanal_royxat",
			]]],
		]),
	]);
}

if ($message_text == "/send" or $message_text == "Xabar" and $id == $owner_id) {
	bot("sendMessage", [
		"chat_id" => $ch_id,
		"text" => "Kimga xabar yuborishni tanlang",
		"parse_mode" => "html",
		"reply_to_message_id" => $message_id,
		"reply_markup" => json_encode([
			"inline_keyboard" => [[[
				"text" => "Foydalanuvchilarga",
				"callback_data" => "foydalanuvchi",
			]], [[
				"text" => "Kanallarga",
				"callback_data" => "kanal",
			]]],
		]),
	]);
}

if ($call_text == "obuna_boldim") {
	if (joinchat($call_id) == true) {
		bot("answerCallbackQuery", [
			"callback_query_id" => $callback_id,
			"text" => "Kanallarga obuna bo`ldingiz",
			"show_alert" => true,
		]);
		bot("editMessageText", [
			"chat_id" => $call_ch_id,
			"message_id" => $call_message_id,
			"text" => "Reaksiya Bosuvchi botga xush kelibsiz
Botni kanalingizga qo`shing",
			"parse_mode" => "html",
			"reply_markup" => json_encode([
				"inline_keyboard" => [[[
					"text" => "Kanalga qo`shish",
					"url" => "t.me/$bot_user?startchannel",
				]]],
			]),
		]);
	} else {
		bot("answerCallbackQuery", [
			"callback_query_id" => $callback_id,
			"text" => "Kanallarga obuna bo`ling",
			"show_alert" => true,
		]);
		bot("deleteMessage", [
			"chat_id" => $call_ch_id,
			"message_id" => $call_message_id,
		]);
	}
}

if ($call_text == "yangilash") {
	bot("editMessageText", [
		"chat_id" => $call_ch_id,
		"message_id" => $call_message_id,
		"text" => "Aktiv foydalanuvchilar: $users ta
Aktiv kanallar: $channels ta",
		"parse_mode" => "html",
		"reply_markup" => json_encode([
			"inline_keyboard" => [[[
				"text" => "Yangilash",
				"callback_data" => "yangilash",
			]]],
		]),
	]);
}

if ($call_text == "foydalanuvchi" and $call_id == $owner_id) {
	bot("editMessageText", [
		"chat_id" => $call_ch_id,
		"message_id" => $call_message_id,
		"text" => "Nechtaga foydalanuvchiga yuborishni tanlang",
		"parse_mode" => "html",
		"reply_markup" => json_encode([
			"inline_keyboard" => [[[
				"text" => "Barchaga",
				"callback_data" => "barcha_foydalanuvchi",
			]], [[
				"text" => "Bittaga",
				"callback_data" => "bitta_foydalanuvchi",
			]]],
		]),
	]);
}

if ($call_text == "kanal" and $call_id == $owner_id) {
	bot("editMessageText", [
		"chat_id" => $call_ch_id,
		"message_id" => $call_message_id,
		"text" => "Nechtaga kanalga yuborishni tanlang",
		"parse_mode" => "html",
		"reply_markup" => json_encode([
			"inline_keyboard" => [[[
				"text" => "Barchaga",
				"callback_data" => "barcha_kanal",
			]], [[
				"text" => "Bittaga",
				"callback_data" => "bitta_kanal",
			]]],
		]),
	]);
}

if ($call_text == "barcha_foydalanuvchi" and $call_id == $owner_id) {
	bot("editMessageText", [
		"chat_id" => $call_ch_id,
		"message_id" => $call_message_id,
		"text" => "Barcha foydalanuvchiga yuboriladigan xabar turini tanlang",
		"parse_mode" => "html",
		"reply_markup" => json_encode([
			"inline_keyboard" => [[[
				"text" => "Oddiy xabar",
				"callback_data" => "barcha_foydalanuvchi_oddiy",
			]], [[
				"text" => "Forward xabar",
				"callback_data" => "barcha_foydalanuvchi_forward",
			]]],
		]),
	]);
}

if ($call_text == "bitta_foydalanuvchi" and $call_id == $owner_id) {
	bot("editMessageText", [
		"chat_id" => $call_ch_id,
		"message_id" => $call_message_id,
		"text" => "Bitta foydalanuvchiga yuboriladigan xabar turini tanlang",
		"parse_mode" => "html",
		"reply_markup" => json_encode([
			"inline_keyboard" => [[[
				"text" => "Oddiy xabar",
				"callback_data" => "bitta_foydalanuvchi_oddiy",
			]], [[
				"text" => "Forward xabar",
				"callback_data" => "bitta_foydalanuvchi_forward",
			]]],
		]),
	]);
}

if ($call_text == "barcha_kanal" and $call_id == $owner_id) {
	bot("editMessageText", [
		"chat_id" => $call_ch_id,
		"message_id" => $call_message_id,
		"text" => "Barcha kanalga yuboriladigan xabar turini tanlang",
		"parse_mode" => "html",
		"reply_markup" => json_encode([
			"inline_keyboard" => [[[
				"text" => "Oddiy xabar",
				"callback_data" => "barcha_kanal_oddiy",
			]], [[
				"text" => "Forward xabar",
				"callback_data" => "barcha_kanal_forward",
			]]],
		]),
	]);
}

if ($call_text == "bitta_kanal" and $call_id == $owner_id) {
	bot("editMessageText", [
		"chat_id" => $call_ch_id,
		"message_id" => $call_message_id,
		"text" => "Bitta kanalga yuboriladigan xabar turini tanlang",
		"parse_mode" => "html",
		"reply_markup" => json_encode([
			"inline_keyboard" => [[[
				"text" => "Oddiy xabar",
				"callback_data" => "bitta_kanal_oddiy",
			]], [[
				"text" => "Forward xabar",
				"callback_data" => "bitta_kanal_forward",
			]]],
		]),
	]);
}

if ($call_text == "barcha_foydalanuvchi_oddiy" and $call_id == $owner_id) {
	bot("deleteMessage", [
		"chat_id" => $call_ch_id,
		"message_id" => $call_message_id,
	]);
	bot("sendMessage", [
		"chat_id" => $call_ch_id,
		"text" => "Barcha foydalanuvchiga yuboriladigan oddiy xabarni kiriting",
		"parse_mode" => "html",
		"reply_to_message_id" => $call_message_id - 1,
		"reply_markup" => json_encode([
			"input_field_placeholder" => "Xabarni kiriting",
		]),
	]);
	file_put_contents("step/$call_id.step", "barcha_foydalanuvchi_oddiy");
}

if ($next_step_1 == "barcha_foydalanuvchi_oddiy" or $next_step_2 == "barcha_foydalanuvchi_oddiy") {
	if (file_exists("sending.lock")) {
		die("Xabar yuborish allaqachon davom etmoqda.");
	}
	file_put_contents("sending.lock", "running");
	bot("sendMessage", [
		"chat_id" => $ch_id,
		"text" => "Xabar yuborish boshlandi",
		"parse_mode" => "html",
		"reply_to_message_id" => $message_id,
		"reply_markup" => $admin_panel,
	]);
	$edit_id = bot("sendMessage", [
		"chat_id" => $ch_id,
		"text" => "Xabar yuborilmoqda...",
		"parse_mode" => "html",
		"reply_to_message_id" => $message_id,
	])["result"]["message_id"];
	$x = 0;
	$y = 0;
	foreach ($users_file as $chat_id) {
		$ok = bot("copyMessage", [
			"from_chat_id" => $ch_id,
			"chat_id" => $chat_id,
			"message_id" => $message_id,
		])["ok"];
		sleep(0.5);
		if ($ok == true) {
			$x++;
			bot("editMessageText", [
				"chat_id" => $ch_id,
				"message_id" => $edit_id,
				"text" => "$x ta foydalanuvchiga yuborildi\n$y ta foydalanuvchiga yuborilmadi",
				"parse_mode" => "html",
			]);
		} else {
			$y++;
			bot("editMessageText", [
				"chat_id" => $ch_id,
				"message_id" => $edit_id,
				"text" => "$x ta foydalanuvchiga yuborildi\n$y ta foydalanuvchiga yuborilmadi",
				"parse_mode" => "html",
			]);
		}
	}
	unlink("sending.lock");
	unlink("step/$id.step");
}

if ($call_text == "barcha_foydalanuvchi_forward" and $call_id == $owner_id) {
	bot("deleteMessage", [
		"chat_id" => $call_ch_id,
		"message_id" => $call_message_id,
	]);
	bot("sendMessage", [
		"chat_id" => $call_ch_id,
		"text" => "Barcha foydalanuvchiga yuboriladigan forward xabarni kiriting",
		"parse_mode" => "html",
		"reply_to_message_id" => $call_message_id - 1,
	]);
	file_put_contents("step/$call_id.step", "barcha_foydalanuvchi_forward");
}

if ($next_step_1 == "barcha_foydalanuvchi_forward" or $next_step_2 == "barcha_foydalanuvchi_forward") {
	if (file_exists("sending.lock")) {
		die("Xabar yuborish allaqachon davom etmoqda.");
	}
	file_put_contents("sending.lock", "running");
	bot("sendMessage", [
		"chat_id" => $ch_id,
		"text" => "Xabar yuborish boshlandi",
		"parse_mode" => "html",
		"reply_to_message_id" => $message_id,
		"reply_markup" => $admin_panel,
	]);
	$edit_id = bot("sendMessage", [
		"chat_id" => $ch_id,
		"text" => "Xabar yuborilmoqda...",
		"parse_mode" => "html",
		"reply_to_message_id" => $message_id,
	])["result"]["message_id"];
	$x = 0;
	$y = 0;
	foreach ($users_file as $chat_id) {
		$ok = bot("forwardMessage", [
			"from_chat_id" => $ch_id,
			"chat_id" => $chat_id,
			"message_id" => $message_id,
		])["ok"];
		sleep(0.5);
		if ($ok == true) {
			$x++;
			bot("editMessageText", [
				"chat_id" => $ch_id,
				"message_id" => $edit_id,
				"text" => "$x ta foydalanuvchiga yuborildi\n$y ta foydalanuvchiga yuborilmadi",
				"parse_mode" => "html",
			]);
		} else {
			$y++;
			bot("editMessageText", [
				"chat_id" => $ch_id,
				"message_id" => $edit_id,
				"text" => "$x ta foydalanuvchiga yuborildi\n$y ta foydalanuvchiga yuborilmadi",
				"parse_mode" => "html",
			]);
		}
	}
	unlink("sending.lock");
	unlink("step/$id.step");
}

if ($call_text == "bitta_foydalanuvchi_oddiy" and $call_id == $owner_id) {
	bot("deleteMessage", [
		"chat_id" => $call_ch_id,
		"message_id" => $call_message_id,
	]);
	$text = "Oddiy xabar yuboriladigan foydalanuvchining ID raqamini kiriting";
	bot("sendMessage", [
		"chat_id" => $call_ch_id,
		"text" => $text,
		"parse_mode" => "html",
		"reply_to_message_id" => $call_message_id - 1,
		"reply_markup" => json_encode([
			"input_field_placeholder" => "ID raqamni kiriting",
		]),
	]);
	file_put_contents("step/$call_id.step", "bitta_foydalanuvchi_oddiy");
}

if ($next_step_1 == "bitta_foydalanuvchi_oddiy") {
	if (is_numeric($message_text) == true) {
		$result = getChat($message_text);
		if ($result != null) {
			bot("sendMessage", [
				"chat_id" => $ch_id,
				"text" => "$message_text foydalanuvchisiga yuboriladigan xabarni kiriting",
				"parse_mode" => "html",
				"reply_to_message_id" => $message_id,
				"reply_markup" => json_encode([
					"input_field_placeholder" => "Xabarni kiriting",
				]),
			]);
			unlink("step/$id.step");
			file_put_contents("step/$id.step", "bitta_foydalanuvchi_oddiy_xabar");
			file_put_contents("step/$id.id", $message_text);
		} else {
			bot("sendMessage", [
				"chat_id" => $ch_id,
				"text" => "$message_text foydalanuvchisi topilmadi",
				"parse_mode" => "html",
				"reply_to_message_id" => $message_id,
				"reply_markup" => json_encode([
					"input_field_placeholder" => "Xabarni kiriting",
				]),
			]);
		}
	} else {
		bot("sendMessage", [
			"chat_id" => $ch_id,
			"text" => "Faqat raqamlardan foydalaning",
			"parse_mode" => "html",
			"reply_to_message_id" => $message_id,
			"reply_markup" => json_encode([
				"input_field_placeholder" => "Xabarni kiriting",
			]),
		]);
	}
}

if ($next_step_1 == "bitta_foydalanuvchi_oddiy_xabar") {
	$chat_id = file_get_contents("step/$id.id");
	$ok = bot("copyMessage", [
		"from_chat_id" => $ch_id,
		"chat_id" => $chat_id,
		"message_id" => $message_id,
		"parse_mode" => "html",
	])["ok"];
	if ($ok == true) {
		bot("sendMessage", [
			"chat_id" => $ch_id,
			"text" => "$chat_id foydalanuvchisiga xabar yuborildi",
			"parse_mode" => "html",
			"reply_to_message_id" => $message_id,
		]);
	} else {
		bot("sendMessage", [
			"chat_id" => $ch_id,
			"text" => "$chat_id foydalanuvchisiga xabar yuborilmadi

Sababi $chat_id foydalanuvchisi botni bloklagan bo`lishi mumkin",
			"parse_mode" => "html",
			"reply_to_message_id" => $message_id,
		]);
	}
	unlink("step/$id.step");
	unlink("step/$id.id");
}

if ($call_text == "bitta_foydalanuvchi_forward" and $call_id == $owner_id) {
	bot("deleteMessage", [
		"chat_id" => $call_ch_id,
		"message_id" => $call_message_id,
	]);
	$text = "Forward xabar yuboriladigan foydalanuvchining ID raqamini kiriting";
	bot("sendMessage", [
		"chat_id" => $call_ch_id,
		"text" => $text,
		"parse_mode" => "html",
		"reply_to_message_id" => $call_message_id - 1,
		"reply_markup" => json_encode([
			"input_field_placeholder" => "ID raqamni kiriting",
		]),
	]);
	file_put_contents("step/$call_id.step", "bitta_foydalanuvchi_forward");
}

if ($next_step_1 == "bitta_foydalanuvchi_forward") {
	if (is_numeric($message_text) == true) {
		$result = getChat($message_text);
		if ($result != null) {
			bot("sendMessage", [
				"chat_id" => $ch_id,
				"text" => "$message_text foydalanuvchisiga yuboriladigan xabarni kiriting",
				"parse_mode" => "html",
				"reply_to_message_id" => $message_id,
				"reply_markup" => json_encode([
					"input_field_placeholder" => "Xabarni kiriting",
				]),
			]);
			unlink("step/$id.step");
			file_put_contents("step/$id.step", "bitta_foydalanuvchi_forward_xabar");
			file_put_contents("step/$id.id", $message_text);
		} else {
			bot("sendMessage", [
				"chat_id" => $ch_id,
				"text" => "$message_text foydalanuvchisi topilmadi",
				"parse_mode" => "html",
				"reply_to_message_id" => $message_id,
				"reply_markup" => json_encode([
					"input_field_placeholder" => "Xabarni kiriting",
				]),
			]);
		}
	} else {
		bot("sendMessage", [
			"chat_id" => $ch_id,
			"text" => "Faqat raqamlardan foydalaning",
			"parse_mode" => "html",
			"reply_to_message_id" => $message_id,
			"reply_markup" => json_encode([
				"input_field_placeholder" => "Xabarni kiriting",
			]),
		]);
	}
}

if ($next_step_1 == "bitta_foydalanuvchi_forward_xabar") {
	$chat_id = file_get_contents("step/$id.id");
	$ok = bot("forwardMessage", [
		"from_chat_id" => $ch_id,
		"chat_id" => $chat_id,
		"message_id" => $message_id,
		"parse_mode" => "html",
	])["ok"];
	if ($ok == true) {
		bot("sendMessage", [
			"chat_id" => $ch_id,
			"text" => "$chat_id foydalanuvchisiga xabar yuborildi",
			"parse_mode" => "html",
			"reply_to_message_id" => $message_id,
		]);
	} else {
		bot("sendMessage", [
			"chat_id" => $ch_id,
			"text" => "$ch_id foydalanuvchisiga xabar yuborilmadi

Sababi $chat_id foydalanuvchisi botni bloklagan bo`lishi mumkin",
			"parse_mode" => "html",
			"reply_to_message_id" => $message_id,
		]);
	}
	unlink("step/$id.step");
	unlink("step/$id.id");
}

if ($call_text == "barcha_kanal_oddiy" and $call_id == $owner_id) {
	bot("deleteMessage", [
		"chat_id" => $call_ch_id,
		"message_id" => $call_message_id,
	]);
	bot("sendMessage", [
		"chat_id" => $call_ch_id,
		"text" => "Barcha kanalga yuboriladigan oddiy xabarni kiriting",
		"parse_mode" => "html",
		"reply_to_message_id" => $call_message_id - 1,
		"reply_markup" => json_encode([
			"input_field_placeholder" => "Xabarni kiriting",
		]),
	]);
	file_put_contents("step/$call_id.step", "barcha_kanal_oddiy");
}

if ($next_step_1 == "barcha_kanal_oddiy") {
	bot("sendMessage", [
		"chat_id" => $ch_id,
		"text" => "Xabar yuborish boshlandi",
		"parse_mode" => "html",
		"reply_to_message_id" => $message_id,
		"reply_markup" => $admin_panel,
	]);
	$edit_id = bot("sendMessage", [
		"chat_id" => $ch_id,
		"text" => "Xabar yuborilmoqda...",
		"parse_mode" => "html",
		"reply_to_message_id" => $message_id,
	])["result"]["message_id"];
	$x = 0;
	$y = 0;
	foreach ($channels_file as $chat_id) {
		$ok = bot("copyMessage", [
			"from_chat_id" => $ch_id,
			"chat_id" => $chat_id,
			"message_id" => $message_id,
		])["ok"];
		sleep(0.5);
		if ($ok == true) {
			$x++;
			bot("editMessageText", [
				"chat_id" => $ch_id,
				"message_id" => $edit_id,
				"text" => "$x ta kanalga yuborildi\n$y ta kanalga yuborilmadi",
				"parse_mode" => "html",
			]);
		} else {
			$y++;
			bot("editMessageText", [
				"chat_id" => $ch_id,
				"message_id" => $edit_id,
				"text" => "$x ta kanalga yuborildi\n$y ta kanalga yuborilmadi",
				"parse_mode" => "html",
			]);
		}
	}
	unlink("step/$id.step");
}

if ($call_text == "barcha_kanal_forward" and $call_id == $owner_id) {
	bot("deleteMessage", [
		"chat_id" => $call_ch_id,
		"message_id" => $call_message_id,
	]);
	bot("sendMessage", [
		"chat_id" => $call_ch_id,
		"text" => "Barcha kanalga yuboriladigan forward xabarni kiriting",
		"parse_mode" => "html",
		"reply_to_message_id" => $call_message_id - 1,
		"reply_markup" => json_encode([
			"input_field_placeholder" => "Xabarni kiriting",
		]),
	]);
	file_put_contents("step/$call_id.step", "barcha_kanal_forward");
}

if ($next_step_1 == "barcha_kanal_forward") {
	bot("sendMessage", [
		"chat_id" => $ch_id,
		"text" => "Xabar yuborish boshlandi",
		"parse_mode" => "html",
		"reply_to_message_id" => $message_id,
		"reply_markup" => $admin_panel,
	]);
	$edit_id = bot("sendMessage", [
		"chat_id" => $ch_id,
		"text" => "Xabar yuborilmoqda...",
		"parse_mode" => "html",
		"reply_to_message_id" => $message_id,
	])["result"]["message_id"];
	$x = 0;
	$y = 0;
	foreach ($channels_file as $chat_id) {
		$ok = bot("forwardMessage", [
			"from_chat_id" => $ch_id,
			"chat_id" => $chat_id,
			"message_id" => $message_id,
		])["ok"];
		sleep(0.5);
		if ($ok == true) {
			$x++;
			bot("editMessageText", [
				"chat_id" => $ch_id,
				"message_id" => $edit_id,
				"text" => "$x ta kanalga yuborildi\n$y ta kanalga yuborilmadi",
				"parse_mode" => "html",
			]);
		} else {
			$y++;
			bot("editMessageText", [
				"chat_id" => $ch_id,
				"message_id" => $edit_id,
				"text" => "$x ta kanalga yuborildi\n$y ta kanalga yuborilmadi",
				"parse_mode" => "html",
			]);
		}
	}
	unlink("step/$id.step");
}

if ($call_text == "bitta_kanal_oddiy" and $call_id == $owner_id) {
	bot("deleteMessage", [
		"chat_id" => $call_ch_id,
		"message_id" => $call_message_id,
	]);
	bot("sendMessage", [
		"chat_id" => $call_ch_id,
		"text" => "Oddiy xabar yuboriladigan kanalning ID raqamini kiriting",
		"parse_mode" => "html",
		"reply_to_message_id" => $call_message_id - 1,
		"reply_markup" => json_encode([
			"input_field_placeholder" => "ID raqamni kiriting",
		]),
	]);
	file_put_contents("step/$call_id.step", "bitta_kanal_oddiy");
}

if ($next_step_1 == "bitta_kanal_oddiy") {
	if (is_numeric($message_text) == true) {
		$result = getChat($message_text);
		if ($result != null) {
			bot("sendMessage", [
				"chat_id" => $ch_id,
				"text" => "$message_text kanaliga yuboriladigan xabarni kiriting",
				"parse_mode" => "html",
				"reply_to_message_id" => $message_id,
				"reply_markup" => json_encode([
					"input_field_placeholder" => "Xabarni kiriting",
				]),
			]);
			unlink("step/$id.step");
			file_put_contents("step/$id.step", "bitta_kanal_oddiy_xabar");
			file_put_contents("step/$id.id", $message_text);
		} else {
			bot("sendMessage", [
				"chat_id" => $ch_id,
				"text" => "$message_text kanali topilmadi",
				"parse_mode" => "html",
				"reply_to_message_id" => $message_id,
				"reply_markup" => json_encode([
					"input_field_placeholder" => "Xabarni kiriting",
				]),
			]);
		}
	} else {
		bot("sendMessage", [
			"chat_id" => $ch_id,
			"text" => "Faqat raqamlardan foydalaning",
			"parse_mode" => "html",
			"reply_to_message_id" => $message_id,
			"reply_markup" => json_encode([
				"input_field_placeholder" => "Xabarni kiriting",
			]),
		]);
	}
}

if ($next_step_1 == "bitta_kanal_oddiy_xabar") {
	$chat_id = file_get_contents("step/$id.id");
	$ok = bot("copyMessage", [
		"from_chat_id" => $ch_id,
		"chat_id" => $chat_id,
		"message_id" => $message_id,
		"parse_mode" => "html",
	])["ok"];
	if ($ok == true) {
		bot("sendMessage", [
			"chat_id" => $ch_id,
			"text" => "$chat_id kanaliga xabar yuborildi",
			"parse_mode" => "html",
			"reply_to_message_id" => $message_id,
		]);
	} else {
		bot("sendMessage", [
			"chat_id" => $ch_id,
			"text" => "$chat_id kanaliga xabar yuborilmadi

Sababi $chat_id kanali botni bloklagan bo`lishi mumkin",
			"parse_mode" => "html",
			"reply_to_message_id" => $message_id,
		]);
	}
	unlink("step/$id.step");
	unlink("step/$id.id");
}

if ($call_text == "bitta_kanal_forward" and $call_id == $owner_id) {
	bot("deleteMessage", [
		"chat_id" => $call_ch_id,
		"message_id" => $call_message_id,
	]);
	bot("sendMessage", [
		"chat_id" => $call_ch_id,
		"text" => "Forward xabar yuboriladigan kanalning ID raqamini kiriting",
		"parse_mode" => "html",
		"reply_to_message_id" => $call_message_id - 1,
		"reply_markup" => json_encode([
			"input_field_placeholder" => "ID raqamni kiriting",
		]),
	]);
	file_put_contents("step/$call_id.step", "bitta_kanal_forward");
}

if ($next_step_1 == "bitta_kanal_forward") {
	if (is_numeric($message_text) == true) {
		$result = getChat($message_text);
		if ($result != null) {
			bot("sendMessage", [
				"chat_id" => $ch_id,
				"text" => "$message_text kanaliga yuboriladigan forward xabarni kiriting",
				"parse_mode" => "html",
				"reply_to_message_id" => $message_id,
				"reply_markup" => json_encode([
					"input_field_placeholder" => "Xabarni kiriting",
				]),
			]);
			unlink("step/$id.step");
			file_put_contents("step/$id.step", "bitta_kanal_forward_xabar");
			file_put_contents("step/$id.id", $message_text);
		} else {
			bot("sendMessage", [
				"chat_id" => $ch_id,
				"text" => "$message_text kanali topilmadi",
				"parse_mode" => "html",
				"reply_to_message_id" => $message_id,
				"reply_markup" => json_encode([
					"input_field_placeholder" => "Xabarni kiriting",
				]),
			]);
		}
	} else {
		bot("sendMessage", [
			"chat_id" => $ch_id,
			"text" => "Faqat raqamlardan foydalaning",
			"parse_mode" => "html",
			"reply_to_message_id" => $message_id,
			"reply_markup" => json_encode([
				"input_field_placeholder" => "Xabarni kiriting",
			]),
		]);
	}
}

if ($next_step_1 == "bitta_kanal_forward_xabar") {
	$chat_id = file_get_contents("step/$id.id");
	$ok = bot("forwardMessage", [
		"from_chat_id" => $ch_id,
		"chat_id" => $chat_id,
		"message_id" => $message_id,
		"parse_mode" => "html",
	])["ok"];
	if ($ok == true) {
		bot("sendMessage", [
			"chat_id" => $ch_id,
			"text" => "$chat_id kanaliga xabar yuborildi",
			"parse_mode" => "html",
			"reply_to_message_id" => $message_id,
		]);
		unlink("step/$id.step");
		unlink("step/$id.id");
	} else {
		bot("sendMessage", [
			"chat_id" => $ch_id,
			"text" => "$chat_id kanaliga xabar yuborilmadi

Sababi $chat_id kanali botni bloklagan bo`lishi mumkin",
			"parse_mode" => "html",
			"reply_to_message_id" => $message_id,
		]);
		unlink("step/$id.step");
		unlink("step/$id.id");
	}
}
?>