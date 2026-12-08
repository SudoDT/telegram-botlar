<?php
ini_set('display_errors', true);
error_reporting(E_ALL);

date_default_timezone_set('Asia/Tashkent');
$bugun = date('d.m.Y');
$hozir = date('H:i');
define('TOKEN', 'API_TOKEN');
$admin_id = 'ADMIN_ID';
$api_key = 'PASTE_YOUR_GOOGLE_API_KEY_HERE';
$reklama = '<tg-spoiler>@JKonsBot orqali har qanday botni tekinga yarating.</tg-spoiler>';

function gemini($savol, $api_key) {
	$url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . $api_key;
	$savol = "Men senga nimadir deb yozaman, sen esa '1.' qo‘yib, O‘zbek tilidagi javobni va '2.' qo‘yib, ingliz tilidagi javobni yozasan.\n\n" . $savol;
	$data = [
		'contents' => [
			[
				'parts' => [
					['text' => $savol]
				]
			]
		]
	];
	$ch = curl_init($url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_POST, true);
	curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
	curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
	$natija = curl_exec($ch);
	if ($natija === false) {
		curl_close($ch);
		return 'Uzr, so‘rovingizni qayta ishlashda xato yuz berdi.';
	}
	curl_close($ch);
	$result = json_decode($natija, true);
	if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
		return $result['candidates'][0]['content']['parts'][0]['text'];
	} else {
		return 'Uzr, so‘rovingizni qayta ishlashda xato yuz berdi.';
	}
}

function bot($method, $datas = []) {
	$url = 'https://api.telegram.org/bot' . TOKEN . '/' . $method;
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

function is_admin($id) {
	$admins_file = 'tizim/admins.txt';
	$admins_get = file_get_contents($admins_file);
	$trim_admin = trim($admins_get);
	$admins = explode("\n", $trim_admin);
	if (in_array($id, $admins) === true) {
		return true;
	} else {
		return false;
	}
}

$php_input = file_get_contents('php://input');
$updates = json_decode($php_input, true);
$message = $updates['message'] ?? null;
$message_id = $message['message_id'] ?? null;
$chat = $message['chat'] ?? null;
$id = $chat['id'] ?? null;
$full_id = "<a href='tg://openmessage?user_id=$id'>$id</a>";
$name = $chat['first_name'] ?? null;
$sur_name = $chat['last_name'] ?? null;
$fullname = $name . ' ' . $sur_name;
$full_name = "<a href='tg://openmessage?user_id=$id'>$fullname</a>";
$user_name = $chat['username'] ?? null;
$username = '@' . $user_name;
$type = $chat['type'] ?? null;
$text = $message['text'] ?? null;

$call = $updates['callback_query'] ?? null;
$callback_id = $call['id'] ?? null;
$call_message = $call['message'] ?? null;
$call_message_id = $call_message['message_id'] ?? null;
$call_chat_id = $call_message['chat']['id'] ?? null;
$call_id = $call['from']['id'] ?? null;
$call_text = $call['data'] ?? null;

$bot_id = bot('getMe', ['bot'])->result->id ?? null;
$bot_name = bot('getMe', ['bot'])->result->first_name ?? null;
$bot_user = bot('getMe', ['bot'])->result->username ?? null;
$bot_user = '@' . $bot_user;
$admin_user = bot('getChat', ['chat_id' => $admin_id])->result->username ?? 'JavohirOchilov2009';

$papkalar = ['statistika', 'tizim', 'faol', 'step'];
foreach ($papkalar as $papkas) {
	if (!is_dir($papkas)) {
		mkdir($papkas);
	}
}

$ids_file = 'statistika/ids.txt';
$names_file = 'statistika/names.txt';
$admins_file = 'tizim/admins.txt';
$steps_file = "step/$id.step";

if (!file_exists($ids_file)) {
	file_put_contents($ids_file, '');
}
if (!file_exists($names_file)) {
	file_put_contents($names_file, '');
}
if (!file_exists($admins_file)) {
	file_put_contents($admins_file, $admin_id . PHP_EOL);
}

$ids_get = file_get_contents($ids_file);
$names_get = file_get_contents($names_file);
$admins_get = file_get_contents($admins_file);
$next_step = file_get_contents($steps_file);

$ids = substr_count($ids_get, "\n");
$names = substr_count($names_get, "\n");
$admins = substr_count($admins_get, "\n");

$ids_line = array_map('trim', file($ids_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
$ids_line = array_filter($ids_line, is_numeric);
$ids_line = array_unique($ids_line);
$names_line = file($names_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$admins_line = file($admins_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$admin_panel = json_encode([
	'keyboard' => [
		[['text' => '📊 Statistika'], ['text' => '💭 Xabar yuborish']]
	],
	'resize_keyboard' => true,
	'one_time_keyboard' => true
]);

$remove_keyboard = json_encode([
	'remove_keyboard' => true
]);

if ($text === '💭 Xabar yuborish' and is_admin($id)) {
	bot('sendChatAction', [
		'chat_id' => $id,
		'action' => 'typing'
	]);
	bot('sendMessage', [
		'chat_id' => $id,
		'text' => '<blockquote><b><i><u>Yuboriladigan xabar turini tanlang:</u></i></b></blockquote>',
		'parse_mode' => 'HTML',
		'disable_web_page_preview' => true,
		'disable_notification' => true,
		'protect_content' => false,
		'reply_to_message_id' => $message_id,
		'allow_sending_without_reply' => true,
		'reply_markup' => json_encode([
			'inline_keyboard' => [
				[['text' => 'Oddiy xabar', 'callback_data' => 'oddiy_xabar']],
			]
		])
	]);
}

if ($call_text == 'oddiy_xabar') {
	bot('editMessageText', [
		'chat_id' => $call_chat_id,
		'message_id' => $call_message_id,
		'text' => '<blockquote><b><i><u>Foydalanuvchilarga yuboriladigan oddiy xabarni kiriting:</u></i></b></blockquote>',
		'parse_mode' => 'HTML',
	]);
	file_put_contents("step/$call_chat_id.step", 'oddiy_xabar');
}

if ($next_step == 'oddiy_xabar' and is_admin($id) and $text != null) {
	bot('sendChatAction', [
		'chat_id' => $id,
		'action' => 'typing'
	]);
	bot('sendMessage', [
		'chat_id' => $id,
		'text' => '<blockquote><b><i><u>Foydalanuvchilarga oddiy xabar yuborish boshlandi.</u></i></b></blockquote>',
		'parse_mode' => 'HTML',
		'reply_markup' => $admin_panel,
	]);
	$edit_id = bot('sendMessage', [
		'chat_id' => $id,
		'text' => '<blockquote><b><i><u>Xabar yuborilmoqda...</u></i></b></blockquote>',
		'parse_mode' => 'HTML'
	])->result->message_id;
	$t = 0;
	$f = 0;
	foreach ($ids_line as $chat_id) {
		bot('sendChatAction', [
			'chat_id' => $chat_id,
			'action' => 'typing'
		]);
		$ok = bot('copyMessage', [
			'from_chat_id' => $id,
			'chat_id' => $chat_id,
			'message_id' => $message_id
		])->ok;
		if ($ok) {
			$t++;
		} else {
			$f++;
		}
		if (($t + $f) % 30 === 0) {
			sleep(3);
		}
		if (($t + $f) % 4 === 0) {
			bot('editMessageText', [
				'chat_id' => $id,
				'message_id' => $edit_id,
				'text' => '<blockquote><b><i><u>' . $t . " ta yuborildi.\n" . $f . ' ta yuborilmadi.</u></i></b></blockquote>',
				'parse_mode' => 'HTML'
			]);
		}
		if (($t + $f) === $ids) {
			bot('editMessageText', [
				'chat_id' => $id,
				'message_id' => $edit_id,
				'text' => '<blockquote><b><i><u>' . $t . " ta yuborildi.\n" . $f . ' ta yuborilmadi.</u></i></b></blockquote>',
				'parse_mode' => 'HTML'
			]);
		}
	}
	bot('sendChatAction', [
		'chat_id' => $id,
		'action' => 'typing'
	]);
	bot('sendMessage', [
		'chat_id' => $id,
		'text' => '<blockquote><b><i><u>Foydalanuvchilarga oddiy xabar yuborish yakunlandi.</u></i></b></blockquote>',
		'parse_mode' => 'HTML',
		'reply_markup' => $admin_panel
	]);
	unlink("step/$id.step");
}

if ($type !== 'private') {
	exit();
}

if ($id) {
	bot('sendChatAction', [
		'chat_id' => $id,
		'action' => 'typing'
	]);
	file_put_contents("faol/$id.txt", time());
	if (is_admin($id)) {
		$menu = $admin_panel;
	} else {
		$menu = $remove_keyboard;
	}
	if (mb_stripos($ids_get, $id) === false) {
		$file = fopen($ids_file, 'a');
		fwrite($file, "\n" . $id);
		fclose($file);
		bot('sendMessage', [
			'chat_id' => $admin_id,
			'text' => "<blockquote><b><i><u>🟢 Yangi foydalanuvchi qo‘shildi\n\n🆔 IDsi: " . $full_id . "\n👤 Ismi: " . $full_name . "\n🔹 Usernamesi: " . $username . "\n⏰ Qo‘shilgan vaqi: " . $bugun . "|" . $hozir . "</u></i></b></blockquote>",
			'parse_mode' => 'HTML',
			'reply_markup' => json_encode([
				'inline_keyboard' => [
					[['text' => $fullname, 'url' => 'tg://openmessage?user_id=' . $id]]
				]
			])
		]);
		if ($username !== '@' and mb_stripos($names_get, $username) === false) {
			$file = fopen($names_file, 'a');
			fwrite($file, "\n". $username);
			fclose($file);
		}
	}
}

$start_text = '<blockquote><b><i><u>Salom ' . $full_name . "!\n\nBot sizga savollaringizga javob topishda yordam beradi.\nFoydalanish uchun shunchaki savolingizni botga yozishingiz kifoya.\n\nBot nimalar qila oladi?\n1. Savolga javob berish;\n2. Kod yozish va uni tahrirlash;\n3. Har xil turdagi matnlar yozish va ularni tahrirlash;\n4. Matnni barcha tillarda tarjima qilish;\n5. Insho, she’r yozish va hokazolar.\n\nBuyruqlar:\n/start - Botni qayta ishga tushirish\n/help - Foydalanish qo’llanmasi\n\nBot savollarga qancha tez javob beradi.\nBir necha soniyadan bir necha daqiqagacha.\n\n" . $reklama . '</u></i></b></blockquote>';

if ($text === '/start') {
	bot('sendMessage', [
		'chat_id' => $id,
		'text' => $start_text,
		'parse_mode' => 'HTML',
		'disable_web_page_preview' => true,
		'disable_notification' => true,
		'protect_content' => false,
		'reply_to_message_id' => $message_id,
		'allow_sending_without_reply' => true,
		'reply_markup' => $menu
	]);
}

$help_text = "<blockquote><b><i><u>Bot OpenAI kompaniyasining ChatGPT sun’iy intellektiga ulangan. Foydalanish uchun shunchaki savolingizni botga yozishingiz kifoya.\n\nBuyruqlar:\n/start - Botni qayta ishga tushirish\n/help - Foydalanish qo’llanmasi\n\nFoydalanish qo’llanmasi:\nBot bilan haqiqiy suhbatdoshdek, har xil tillarda so’zlashishingiz mumkin. E’tibor bering, ba’zida bot savolga xato javob berishi mumkin, bot faqat 2021 yilgacha ma’lumotlarga ega. Maksimal to’g’ri javob olish uchun savolingizni iloji boricha batafsilroq yozing.\nBotga qo’shiladigan yangi funksiyalarni birinchilardan sinash uchun bot rasmiy kanaliga obuna bo’ling: @JAVOHlRMAN\n\nTaklif va murojaatlar uchun: @" . $admin_user . "\n\n" . $reklama . '</u></i></b></blockquote>';

if ($text === '/help') {
	bot('sendMessage', [
		'chat_id' => $id,
		'text' => $help_text,
		'parse_mode' => 'HTML',
		'disable_web_page_preview' => true,
		'disable_notification' => true,
		'protect_content' => false,
		'reply_to_message_id' => $message_id,
		'allow_sending_without_reply' => true
	]);
}

if ($text === '/panel' and is_admin($id)) {
	bot('sendMessage', [
		'chat_id' => $id,
		'text' => '<blockquote><b><i><u>' . $full_name . " admin panelga xush kelibsiz.\n\n" . $reklama . '</u></i></b></blockquote>',
		'parse_mode' => 'HTML',
		'disable_web_page_preview' => true,
		'disable_notification' => true,
		'protect_content' => false,
		'reply_to_message_id' => $message_id,
		'allow_sending_without_reply' => true,
		'reply_markup' => $admin_panel
	]);
}

if ($text === '📊 Statistika' and is_admin($id)) {
	$users_count = count($ids_line);
	$usernames_count = count($names_line);
	$daqiqa = 0;
	$soat = 0;
	$kun = 0;
	$hafta = 0;
	$oy = 0;
	$yil = 0;
	$now = time();
	foreach ($ids_line as $uid) {
		$uid = trim($uid);
		$faol_file = "faol/$uid.txt";
		if (file_exists($faol_file)) {
			$last = intval(file_get_contents($faol_file));
			if (($now - $last) <= (60)) {
				$daqiqa++;
			}
			if (($now - $last) <= (60 * 60)) {
				$soat++;
			}
			if (($now - $last) <= (60 * 60 * 24)) {
				$kun++;
			}
			if (($now - $last) <= (60 * 60 * 24 * 7)) {
				$hafta++;
			}
			if (($now - $last) <= (60 * 60 * 24 * 30)) {
				$oy++;
			}
			if (($now - $last) <= (60 * 60 * 24 * 365)) {
				$yil++;
			}
		}
	}
	$statistika_text = '<blockquote><b><i><u>📊 ' . $bot_user . "statistikasi:\n\n👤 Barcha foydalanuvchilar soni: " . $users_count . " ta\n🔹 Barcha usernamelar soni: " . $usernames_count . " ta\n\n🟢 Oxirgi 1 daqiqadagi aktiv foydalanuvchilar soni: " . $daqiqa . " ta\n🟢 Oxirgi 1 soatdagi aktiv foydalanuvchilar soni: " . $soat . " ta\n🟢 Oxirgi 1 kundagi aktiv foydalanuvchilar soni: " . $kun . " ta\n🟢 Oxirgi 1 haftadagi aktiv foydalanuvchilar soni: " . $hafta . " ta\n🟢 Oxirgi 1 oydagi aktiv foydalanuvchilar soni: " . $oy . " ta\n🟢 Oxirgi 1 yildagi aktiv foydalanuvchilar soni: " . $yil . " ta\n\n" . $reklama . '</u></i></b></blockquote>';
	bot('sendMessage', [
		'chat_id' => $id,
		'text' => $statistika_text,
		'parse_mode' => 'HTML',
		'disable_web_page_preview' => true,
		'disable_notification' => true,
		'protect_content' => false,
		'reply_to_message_id' => $message_id,
		'allow_sending_without_reply' => true
	]);
}

$commands = ['/start', '/help', '/panel', '📊 Statistika', '💭 Xabar yuborish'];
if (!in_array($text, $commands)) {
	bot('sendChatAction', [
		'chat_id' => $id,
		'action' => 'typing'
	]);
	$gemini = gemini($text, $api_key);
	bot('sendMessage', [
		'chat_id' => $id,
		'text' => '<blockquote><b><i><u>' . $gemini . "\n\n" . $reklama . '</u></i></b></blockquote>',
		'parse_mode' => 'HTML',
		'disable_web_page_preview' => true,
		'disable_notification' => true,
		'protect_content' => false,
		'reply_to_message_id' => $message_id,
		'allow_sending_without_reply' => true
	]);
}
?>