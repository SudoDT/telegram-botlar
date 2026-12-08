<?php
ini_set('display_errors', true);
error_reporting(E_ALL);

define('API_KEY', 'API_TOKEN');

function bot($method, $datas = []) {
	$url = 'https://api.telegram.org/bot' . API_KEY . '/' . $method;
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

$update = json_decode(file_get_contents('php://input'));
$message = $update->message ?? null;

$message_id = $message->message_id ?? null;
$chat_id = $message->chat->id ?? null;
$type = $message->chat->type ?? null;
$first_name = $message->from->first_name ?? null;
$last_name = $message->from->last_name ?? null;
$name = $first_name;
if ($last_name !== null) $name .= " $last_name";
$text = $message->text ?? null;

$users_shared = $message->users_shared ?? null;
$chat_shared = $message->chat_shared ?? null;

$bot_user = bot('getme', ['bot'])->result->username ?? null;

$menu = json_encode([
	'resize_keyboard' => true,
	'keyboard' => [
		[['text' => '🤖 Bot', 'request_users' => ['request_id' => rand(1, 99), 'user_is_bot' => true, 'request_name' => true, 'request_username' => true]]],
		[['text' => '👤 Foydalanuvchi', 'request_users' => ['request_id' => rand(1, 99), 'user_is_bot' => false, 'user_is_premium' => false, 'request_name' => true, 'request_username' => true]], ['text' => '🌟 Premium', 'request_users' => ['request_id' => rand(1, 99), 'user_is_bot' => false, 'user_is_premium' => true, 'request_name' => true, 'request_username' => true]]],
		[['text' => '👥 Maxfiy guruh', 'request_chat' => ['request_id' => rand(1, 99), 'chat_is_channel' => false, 'chat_has_username' => false, 'request_title' => true]], ['text' => '👥 Ommaviy guruh', 'request_chat' => ['request_id' => rand(1, 99), 'chat_is_channel' => false, 'chat_has_username' => true, 'request_title' => true, 'request_username' => true]]],
		[['text' => '🔊 Maxfiy kanal', 'request_chat' => ['request_id' => rand(1, 99), 'chat_is_channel' => true, 'chat_has_username' => false, 'request_title' => true]], ['text' => '🔊 Ommaviy kanal', 'request_chat' => ['request_id' => rand(1, 99), 'chat_is_channel' => true, 'chat_has_username' => true, 'request_title' => true, 'request_username' => true]]]
	]
]);

if ($type == 'group' or $type == 'supergroup') {
	bot('leaveChat', ['chat_id' => $chat_id]);
	exit();
}

if ($text == '/start') {
	bot('sendMessage', [
		'chat_id' => $chat_id,
		'reply_to_message_id' => $message_id,
		'text' => "Salom $name\n@$bot_user sizga foydalanuvchilar, guruhlar, kanallar va botlar haqida ma'lumot beradi",
		'reply_markup' => $menu
	]);
}

if (isset($users_shared)) {
	$shared_user_id = $users_shared->users[0]->user_id;
	$shared_first_name = $users_shared->users[0]->first_name;
	$shared_username = $users_shared->users[0]->username;
	if ($shared_username == null) {
		$shared_username = 'Mavjud emas';
	} else {
		$shared_username = '@' . $shared_username;
	}
	$shared_user_id = "<a href='tg://openmessage?user_id=$shared_user_id'>$shared_user_id</a>";
	bot('sendMessage', [
		'chat_id' => $chat_id,
		'reply_to_message_id' => $message_id,
		'text' => "🆔 ID: $shared_user_id\n👤 Nom: <b>$shared_first_name</b>\n🔍 Foydalanuvchi nom: $shared_username",
		'parse_mode' => 'HTML',
		'reply_markup' => $menu
	]);
}

if (isset($chat_shared)) {
	$shared_chat_id = $chat_shared->chat_id;
	$shared_title = $chat_shared->title;
	$shared_username = $chat_shared->username;
	if ($shared_username == null) {
		$shared_username = 'Mavjud emas';
	} else {
		$shared_username = '@' . $shared_username;
	}
	bot('sendMessage', [
		'chat_id' => $chat_id,
		'reply_to_message_id' => $message_id,
		'text' => "🆔 ID: $shared_chat_id\n👥 Nom: <b>$shared_title</b>\n🔍 Foydalanuvchi nom: $shared_username",
		'parse_mode' => 'HTML',
		'reply_markup' => $menu
	]);
}
?>