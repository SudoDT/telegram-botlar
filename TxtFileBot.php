<?php
ini_set('display_errors', true);
error_reporting(E_ALL);

$reklama = "@JKonsBot  orqali  o'z  botingizga  ega  bo'ling.";
header('Content-Type: application/json');
echo json_encode(['ok' => true, 'result' => true, 'description' => $reklama], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

define('TOKEN', 'PASTE_YOUR_BOT_TOKEN_HERE');
$admin_id = '6448701250';

function bot($method, $datas = []) {
	$token = TOKEN;
	$url = "https://api.telegram.org/bot$token/$method";
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $datas);
	$res = curl_exec($ch);
	if (curl_error($ch)) {
		var_dump(curl_error($ch));
	} else {
		return json_decode($res);
	}
}

function sendMessage($ch, $t, $m, $r) {
	global $reklama;
	return bot('sendMessage', [
		'chat_id' => $ch,
		'text' => "<blockquote><b><i><u>$t\n\n<tg-spoiler>$reklama</tg-spoiler></u></i></b></blockquote>",
		'parse_mode' => 'HTML',
		'reply_to_message_id' => $m,
		'allow_sending_without_reply' => true,
		'disable_web_page_preview' => true,
		'disable_notification' => true,
		'protect_content' => false,
		'reply_markup' => $r
	]);
}

function deleteMessage($ch, $m) {
	return bot('deleteMessage', [
		'chat_id' => $ch,
		'message_id' => $m
	]);
}

function sendDocument($ch, $d, $c, $m, $r) {
	global $reklama;
	return bot('sendDocument', [
		'chat_id' => $ch,
		'document' => new CURLFile($d),
		'caption' => "<blockquote><b><i>$c\n\n<tg-spoiler>$reklama</tg-spoiler></i></b></blockquote>",
		'parse_mode' => 'HTML',
		'reply_to_message_id' => $m,
		'reply_markup' => $r
	]);
}

function chatAction($ch, $a = 'typing') {
	return bot('sendChatAction', [
		'chat_id' => $ch,
		'action' => $a
	]);
}

function keyboard($k, $r = true, $o = true) {
	return json_encode([
		'keyboard' => $k,
		'resize_keyboard' => $r,
		'one_time_keyboard' => $o,
	]);
}

function del($path) {
	if (is_dir($path) === true) {
		$files = array_diff(scandir($path), array('.', '..'));
		foreach ($files as $file)
		del(realpath($path) . '/' . $file);
		return rmdir($path);
	} else if (is_file($path) === true)
		return unlink($path);
	return false;
}

$updates = json_decode(file_get_contents('php://input'));
if (!$updates) {
	exit();
}
/*
bot('sendMessage', [
	'chat_id' => $admin_id,
	'text' => '<pre>' . json_encode($updates, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . '</pre>',
	'parse_mode' => 'HTML'
]);
*/

$message_1 = $updates->message;
$message_id_1 = $message_1->message_id;
$chat_id_1 = $message_1->chat->id;
$type_1 = $message_1->chat->type;
$from_id_1 = $message_1->from->id;
$first_1 = $message_1->from->first_name;
$fullname_1 = $first_1;
$last_1 = $message_1->from->last_name;
if ($last_1) {
	$fullname_1 .= " $last_1";
}
$user_1 = $message_1->from->username;
if ($user_1) {
	$name_1 = "@$user_1";
	$user_1 = $name_1;
} else {
	$name_1 = "<a href='tg://openmessage?user_id=$from_id_1'>$fullname_1</a>";
	$user_1 = 'Mavjud emas';
}
$text_1 = $message_1->text;

$my_chat = $updates->my_chat_member;
$my_chat_id = $my_chat->chat->id;
$my_type = $my_chat->chat->type;
$my_from_id = $my_chat->from->id;
$my_first = $my_chat->from->first_name;
$my_fullname = $my_first;
$my_last = $my_chat->from->last_name;
if ($my_last) {
	$my_fullname .= " $my_last";
}
$my_user = $my_chat->from->username;
if ($my_user) {
	$my_name = "@$my_user";
	$my_user = $my_name;
} else {
	$my_name = "<a href='tg://openmessage?user_id=$my_from_id'>$my_fullname</a>";
	$my_user = 'Mavjud emas';
}
$old_status = $my_chat->old_chat_member->status;
$new_status = $my_chat->new_chat_member->status;

$botuser = bot('getMe')->result->username;
$bot_user = "@$botuser";

$today = date('d.m.Y');
$now = date('H:i:s');

$ubf = 'stats/users/bans';
$ulf = 'stats/users/blocks';
$uaf = 'stats/users/activs';

mkdir('faol');
mkdir('stats');
mkdir('stats/users');
mkdir($ubf);
mkdir($ulf);
mkdir($uaf);
mkdir('steps');
mkdir('datas');
mkdir("datas/$chat_id_1");

$ubf = $ubf . '/ids.txt';
$ulf = $ulf . '/ids.txt';
$uaf = $uaf . '/ids.txt';

$ubt = file_get_contents($ubf);
$ult = file_get_contents($ulf);
$uat = file_get_contents($uaf);

$main_menu = keyboard([
	[['text' => 'Fayl yaratish']]
]);

$main_menu_ad = keyboard([
	[['text' => 'Fayl yaratish']],
	[['text' => 'Admin panel']]
]);

$back_menu = keyboard([
	[['text' => 'Orqaga']],
]);

$panel_menu = keyboard([
	[['text' => 'Statistika'], ['text' => 'Xabar yuborish']],
	[['text' => 'Asosiy menyu']]
]);

$admin_menu = keyboard([
	[['text' => 'Admin panel']]
]);

$next_step = file_get_contents("steps/$chat_id_1.txt");

if ($from_id_1 == $admin_id) {
	$main_menu = $main_menu_ad;
}

if ($chat_id_1 && $text_1 && $type_1 === 'private') {
	file_put_contents("faol/$chat_id_1.txt", time());
	if (mb_stripos($uat, $chat_id_1) === false && substr_count($uat, $chat_id_1) === 0) {
		chatAction($admin_id);
		file_put_contents($uaf, $uat . "\n$chat_id_1");
		$uid = substr_count($uat, "\n") + 1;
		file_put_contents("datas/$chat_id_1/uid.txt", $uid);
		$reply_markup = json_encode([
			'inline_keyboard' => [
				[['text' => $fullname_1, 'url' => "tg://openmessage?user_id=$chat_id_1"]]
			]
		]);
		sendMessage($admin_id, "Yangi  foydalanuvchi\n\nUID:  $uid\nID:  <a href='tg://openmessage?user_id=$chat_id_1'>$chat_id_1</a>\nIsm:  <a href='tg://openmessage?user_id=$chat_id_1'>$fullname_1</a>\nUsername:  $user_1\nVaqt:  $today  |  $now", null, $reply_markup);
	}
}

if (($text_1 === '/start' || $text_1 === 'Orqaga' || $text_1 === 'Asosiy menyu') && $type_1 === 'private') {
	sendMessage($chat_id_1, "Assalomu  alaykum  hurmatli  $name_1\n$bot_user'ga  xush  kelibsiz.\n$bot_user  sizga  '.txt'  faylini  yaratishga  yordam  beradi.\nFayl  yaratish  uchun  pastdagi  'Fayl yaratish'  tugmasini  bosing.", $message_id_1, $main_menu);
	exit();
}

if ($text_1 === 'Fayl yaratish' && $type_1 === 'private') {
	sendMessage($chat_id_1, "'.txt'  fayl  yaratish  uchun  nom  kiriting.", $message_id_1, $back_menu);
	file_put_contents("steps/$chat_id_1.txt", 'nom');
}

if ($next_step === 'nom' && $type_1 === 'private' && $text_1) {
	if ($text_1 === '/start' || $text_1 === 'Orqaga' || $text_1 === 'Asosiy menyu' || $text_1 === '/panel' || $text_1 === 'Admin panel' || $text_1 === '/stat' || $text_1 === 'Statistika' || $text_1 === 'Xabar yuborish') {
		del("steps/$chat_id_1.txt");
	} else {
		sendMessage($chat_id_1, "'$text_1.txt'  fayliga  yoziladigan  matnni  kiriting.", $message_id_1, $back_menu);
		file_put_contents("steps/$chat_id_1.txt", 'xabar');
		file_put_contents("steps/$chat_id_1.nom", $text_1);
	}
}

if ($next_step === 'xabar' && $type_1 === 'private' && $text_1) {
	if ($text_1 === '/start' || $text_1 === 'Orqaga' || $text_1 === 'Asosiy menyu' || $text_1 === '/panel' || $text_1 === 'Admin panel' || $text_1 === '/stat' || $text_1 === 'Statistika' || $text_1 === 'Xabar yuborish') {
		del("steps/$chat_id_1.txt");
	} else {
		$id = sendMessage($chat_id_1, "Fayl  yaratilmoqda...", $message_id_1, $back_menu)->result->message_id;
		$nom = file_get_contents("steps/$chat_id_1.nom");
		file_put_contents("datas/$chat_id_1/$nom.txt", $text_1);
		chatAction($chat_id_1, 'upload_document');
		chatAction($chat_id_1, 'upload_document');
		sendDocument($chat_id_1, realpath("datas/$chat_id_1/$nom.txt"), "'$nom.txt'  fayli  yaratildi.", $message_id_1, $main_menu);
		deleteMessage($chat_id_1, $id);
		del("steps/$chat_id_1.txt");
		del("steps/$chat_id_1.nom");
	}
}

if (($text_1 === '/panel' || $text_1 === 'Admin panel') && $from_id_1 == $admin_id && $type_1 === 'private') {
	sendMessage($chat_id_1, "Assalomu  alaykum  hurmatli  $name_1\n$bot_user'ning  admin  panelga  xush  kelibsiz.", $message_id_1, $panel_menu);
}

if ($my_type === 'private' && $old_status === 'member' && $new_status === 'kicked' && mb_stripos($ult, $my_from_id) === false && substr_count($ult, $my_from_id) === 0) {
	chatAction($admin_id);
	$reply_markup = json_encode([
		'inline_keyboard' => [
			[['text' => $my_fullname, 'url' => "tg://openmessage?user_id=$my_from_id"]]
		]
	]);
	sendMessage($admin_id, "Foydalanuvchi  botni  blokladi\n\nID:  <a href='tg://openmessage?user_id=$my_from_id'>$my_from_id</a>\nIsm:  <a href='tg://openmessage?user_id=$my_from_id'>$my_fullname</a>\nUsername:  $my_user\nVaqt:  $today  |  $now", null, $reply_markup);
	file_put_contents($ulf, $ult . "\n$my_from_id");
}

if ($my_type === 'private' && $old_status === 'kicked' && $new_status === 'member') {
	sendMessage($my_from_id, "Salom  hurmatli  $my_name\n$bot_user'ga  xush  kelibsiz.\n$bot_user  sizga  '.txt'  faylini  yaratishga  yordam  beradi.\nFayl  yaratish  uchun  pastdagi  'Fayl yaratish'  tugmasini  bosing.", null, $main_menu);
	if (mb_stripos($ult, $my_from_id) !== false && substr_count($ult, $my_from_id) >= 1) {
		chatAction($admin_id);
		$reply_markup = json_encode([
			'inline_keyboard' => [
				[['text' => $my_fullname, 'url' => "tg://openmessage?user_id=$my_from_id"]]
			]
		]);
		sendMessage($admin_id, "Foydalanuvchi  botni  blokldan  ochdi\n\nID:  <a href='tg://openmessage?user_id=$my_from_id'>$my_from_id</a>\nIsm:  <a href='tg://openmessage?user_id=$my_from_id'>$my_fullname</a>\nUsername:  $my_user\nBlokdan  ochgan  vaqt:  $today  |  $now", null, $reply_markup);
		file_put_contents($ulf, str_replace($my_from_id, '', str_replace($my_from_id . PHP_EOL, '', $ult)));
	}
}
?>