<?php
define('API_KEY','API_TOKEN');
$admin = "ADMIN_ID";
function del($nomi){
array_map('unlink', glob("$nomi"));
}
function put($fayl,$nima){
file_put_contents("$fayl","$nima");
}
function get($fayl){
$get = file_get_contents("$fayl");
return $get;
}
function editMessageText(
        $chatId,
        $messageId,
        $text,
        $parseMode = null,
        $disablePreview = false,
        $replyMarkup = null,
        $inlineMessageId = null
    ) {
       return bot('editMessageText', [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'text' => $text,
            'inline_message_id' => $inlineMessageId,
            'parse_mode' => $parseMode,
            'disable_web_page_preview' => $disablePreview,
            'reply_markup' => $replyMarkup,
        ]);
    }
function ACL($callbackQueryId, $text = null, $showAlert = false)
{
     return bot('answerCallbackQuery', [
        'callback_query_id' => $callbackQueryId,
        'text' => $text,
        'show_alert'=>$showAlert,
    ]);
}
function bot($method,$datas=[]){
    $url = "https://api.telegram.org/bot".API_KEY."/".$method;
    $ch = curl_init();
    curl_setopt($ch,CURLOPT_URL,$url);
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
    curl_setopt($ch,CURLOPT_POSTFIELDS,$datas);
    $res = curl_exec($ch);
    if(curl_error($ch)){
        var_dump(curl_error($ch));
    }else{
        return json_decode($res);
    }
}
$update = json_decode(get('php://input'));
$message = $update->message;
$tx = $message->text;
$text = $message->text;
$mesid = $message->message_id;
$mid = $message->message_id;
$type = $message->chat->type;
$cid = $message->chat->id;
$uid = $message->from->id;
$chat_id = $update->message->chat->id;
$callcid = $update->callback_query->message->chat->id;
$fname = $message->from->first_name;
$user = $message->from->username;
$data = $message->contact;
$data2 = $update->callback_query->data;
$nomer = $message->contact->phone_number;
$sana = date('d-M Y',strtotime('2 hour'));
$soat = date('H:i', strtotime('2 hour'));
$url = "https://daryo.uz/feed/";
$rss = simplexml_load_file($url);
foreach ($rss->channel->item as $item) {
$line = $item->title;
$link = $item->link;
}
$rpl = json_encode([
           'resize_keyboard'=>false,
            'force_reply' => true,
            'selective' => true
        ]);
$reply = $message->reply_to_message->text;
$cmid = $update->callback_query->message->message_id;
$ccid = $update->callback_query->message->chat->id;
$qid = $update->callback_query->id; 
$cid2 = $update->callback_query->message->chat->id; 
$cqid = $update->callback_query->id;
$ism = $message->from->first_name;
$inline = $update->callback_query->data;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id2 = $update->callback_query->message->message_id;

$kanal = "MakerChannel";
$ulashgr = "**BOT**";

$key = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"💬Admin panel Bot boshqaruvi✅"]],
[['text'=>"🔢Misol yechish"],['text'=>"📝 Telegram tillari"]],
[['text'=>"📙Ismlar Ma'nosi"],['text'=>"🎊Biz Haqimizda"]],
[['text'=>"🎇Telegram fon"],['text'=>"🔐Random Parol"]],
[['text'=>"🕌Qur'on haqida"],['text'=>"🎨Logotiplar"]],
[['text'=>"🗃 Muchallar"],['text'=>"🧠Psixologiya"]],
[['text'=>"💱Valyuta kursi"],['text'=>"📁Files Edit"]],
[['text'=>"🎄 Yangi Yil"],['text'=>"❤ Like Bot"]],
[['text'=>"🅰️Harflarga Videolar🅱️"]],
[['text'=>"TOSH ✊ QAYCHI ✌ QOG'OZ 📃"]],
[['text'=>"🌏Yangiliklar"],['text'=>"♻Yangilash"]],
[['text'=>"🤖BOT YASASH XIZMATI🤖"]],
]
]);

$key2 = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🐓Xo'roz"],['text'=>"🐀Sichqon"]],
[['text'=>"🐄Ho'kiz"],['text'=>"🐅Yo'lbars"]],
[['text'=>"🐒Maymun"],['text'=>"🐖To'ng'iz"]],
[['text'=>"🐇Quyon"],['text'=>"🐠Baliq"],['text'=>"🐕It"]],
[['text'=>"🐍Ilon"],['text'=>"🐎Ot"],['text'=>"🐑Qo'y"]],
[['text'=>"🔙 ORQAGA"]],
]
]);

$back = json_encode([
'inline_keyboard'=>[
[['text'=>"🔙Orqaga","callback_data"=>"back"]],
]
]);

$menu = json_encode([
	'resize_keyboard'=>true,
	'keyboard'=>[
	[['text'=>"♂️ Kun"],['text'=>"🧾 Oy"]],
[['text'=>"🌅 Fasl"],['text'=>"🔙 ORQAGA"]],
	]
	]);
	
$harfgavideo = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"A"],['text'=>"B"],['text'=>"D"]],
[['text'=>"E"],['text'=>"F"],['text'=>"G"]],
[['text'=>"H"],['text'=>"I"],['text'=>"J"]],
[['text'=>"K"],['text'=>"L"],['text'=>"M"]],
[['text'=>"N"],['text'=>"O"],['text'=>"P"]],
[['text'=>"Q"],['text'=>"R"],['text'=>"S"]],
[['text'=>"T"],['text'=>"U"],['text'=>"V"]],
[['text'=>"X"],['text'=>"Y"],['text'=>"Z"]],
[['text'=>"Sh"],['text'=>"Ch"],['text'=>"🔙 ORQAGA"]]
]
]);

$panel = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"📊Statistika"]],
[['text'=>"👤Userlarga xabar yuborish"]],
[['text'=>"📣Kanallarga xabar yuborish"]],
[['text'=>"🔙 ORQAGA"]],
]
]);
if($text=="💬Admin panel Bot boshqaruvi✅"){
	if($cid == $admin){
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"✔ Salom Admin! 
O'zingizga kerakli bo'limni tanlang!",
'reply_markup'=>$panel,
]);
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=> "*Panel Menyusi faqat Admin uchun Ochiladi!*",
'parse_mode'=>"markdown",
]);
}
}
	
if($data2=="back"){
    bot('EditMessageText',[
        'chat_id'=>$ccid,
'message_id'=>$cmid,
        'text'=>"🗒Bosh menyudasiz kerakli bolimni tanlang👇",
   'parse_mode' =>"html",
'reply_markup'=>$key,
]);
}

	if($text == "/start" or $text == "/start@$ulashgr"){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"✔ Shahsingiz Kiriting!",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍✈️Erkak👮‍♂️"],['text'=>"👮‍♀️Ayol👩‍✈️"]],
]
])
]);
}

if($text == "👨‍✈️Erkak👮‍♂️" or $text=="👮‍♀️Ayol👩‍✈️"){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"✔ Shahsingiz tasdiqlandi!

Yoshingizni tanlang!",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"10-15"],['text'=>"15-20"]],
[['text'=>"20-25"]],
[['text'=>"30-35"],['text'=>"40-50"]],
]
])
]);
}
if($text == "10-15" or $text=="15-20" or $text=="20-25" or $text=="30-35" or $text=="40-50"){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"✔ Yoshingiz tasdiqlandi!

Viloyatingizni tanlang!",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"Andijon"],['text'=>"Fargona"]],
[['text'=>"Samarqand"],['text'=>"Buxoro"]],
[['text'=>"Tashkent"],['text'=>"Navoiy"]],
[['text'=>"Jizzax"],['text'=>"QashqaDaryo"]],
[['text'=>"Namangan"],['text'=>"SurxanDaryo"]],
[['text'=>"Xorazm"],['text'=>"Nukus"]],
]
])
]);
}
if($text == "Andijon" or $text=="Tashkent" or $text=="Samarqand" or $text=="Buxoro" or $text=="Navoiy" or $text=="Jizzax" or $text=="QashqaDaryo" or $text=="Fargona" or $text=="Namangan" or $text=="SurxanDaryo" or $text=="Xorazm" or $text=="Nukus"){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"✔ Viloyatingiz Tasdiqlandi!

✔ Endi botdan foydalanish uchun royxatdan oting!",
'reply_markup'=>json_encode([
'resize_keyboard'=>true, 
'keyboard'=>[ 
[['text'=>"◀️RO'YXATDAN O'TISH▶️",'request_contact' =>true]], 
]
])
]);
}
if($data){
bot('SendMessage',[
    'chat_id'=>$admin,
    'text'=>"🔔BOTIMIZDA YANGI AZO
➖➖➖➖➖➖➖➖➖
▶️ ISMI: $fname
▶️ USERI: @$user
▶️ ID KODI: $uid
▶️ NOMERI: +$nomer
➖➖➖➖➖➖➖➖➖
😎 By: @$ulashgr",
    'parse_mode'=>"html",
        ]);
bot('SendMessage',[
    'chat_id'=>$cid,
    'text'=>"👏Tabriklaymiz siz ro'yxatdan omadli o'tdingiz.

✔ Endi botdan foydalanishingiz mumkin!

✔ O'zingizga kerakli bo'limni tanlang!",
    'reply_markup'=>$key,
]);
}

$lichka = file_get_contents("lichka.db");
$kanal = file_get_contents("kanal.db");
$group = file_get_contents("group.db");
$xabar = file_get_contents("xabarlar.txt");
if($type=="private"){
if(strpos($lichka,"$cid") !==false){
}else{
file_put_contents("lichka.db","$lichka\n$cid");
}
} 
if($type=="group" and $type=="supergroup"){
if(strpos($group,"$cid") !==false){
}else{
file_put_contents("group.db","$group\n$cid");
}
}

$left = $message->left_chat_member;
$leftid = $message->left_chat_member->id;
$leftname = $message->left_chat_member->first_name;
$new = $message->new_chat_member;
$newid = $message->new_chat_member->id;
$newname = $message->new_chat_member->first_name;
$ctitle = $update->message->chat->title;
if($left){
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid,
  ]);
 bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"❗ Diqqat <a href='tg://user?id=$leftid'>$leftname</a> $ctitle guruhimizni tark etdi!",
'parse_mode'=>"html",
]);
}
if($new){
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid,
  ]);
  bot('SendMessage',[
    'chat_id'=>$cid,
    'text'=>"<b>🤚 Salom</b> <a href='tg://user?id=$newid'>$newname</a> $ctitle Guruhimizga xush kelibsiz!",
    'parse_mode'=>"html",
   ]);
}

if($text=="📊Statistika"){
  $lich = substr_count($lichka,"\n");
  $kan = substr_count($kanal,"\n");
  $grup = substr_count($group,"\n");
  bot('SendMessage',[
    'chat_id'=>$admin,
    'reply_to_message_id'=>$mid,
    'text'=>"<b>♻Robot bilan bir vaqtning o'zida aniq statistika</b>
=====================
◆ Robot a'zolarining soni: <b>$lich</b> ta
◆ Kanal a'zolarining soni: <b>$kan</b> ta
◆ Guruh a'zolarining soni: <b>$grup</b> ta
----------------------------
$soat  |  $sana
😎 By: @$ulashgr
=====================
<i>👨‍💻Creator:</i> <a href = 'tg://user?id=5050337711'>KomilovOffical</a>",
    'parse_mode'=>"html",
]);
}

if($text == "🗂My Bot Code" and $cid == $admin){
bot('sendDocument',[
'chat_id'=>$cid,
'document'=>new CURLFile(__FILE__),
'caption'=>"😎 By: @$ulashgr",
]);	
}

if($text=="👤Userlarga xabar yuborish" and $cid==$admin){
  bot('SendMessage',[
    'chat_id'=>$cid,
    'text'=>"👤Foydalanuvchilarga yuboriladigan xabar matnini kiriting! Xabar turi markdown. Chiqish uchun /cancel ni bosing",
    'parse_mode'=>"html",
]);
    file_put_contents("xabarlar.txt","user");
}
if($xabar=="user" and $cid==$admin){
if($text=="/cancel"){
  file_put_contents("xabarlar.txt","");
}else{
  $lich = file_get_contents("lichka.db");
  $lichka = explode("\n",$lich);
  foreach($lichka as $lichkalar){
  $okuser=bot("SendMessage",[
    'chat_id'=>$lichkalar,
    'text'=>$text,
    'parse_mode'=>"html",
]);
}
if($okuser){
  bot("SendMessage",[
    'chat_id'=>$cid,
    'text'=>"✔Hamma userlarga yuborildi!",
    'parse_mode'=>"html",
]);
  file_put_contents("xabarlar.txt","");
}
}
}
if($text=="📣Kanallarga xabar yuborish" and $cid==$admin){
  bot('SendMessage',[
    'chat_id'=>$cid,
    'reply_to_message_id'=>$mid,
    'text'=>"📣Kanallarga yuboriladigan xabar matnini kiriting! Xabar turi markdown. 🔙Chiqish uchun /cancel ni bosing",
    'parse_mode'=>"html",
  ]);
  file_put_contents("xabarlar.txt","kanal");
}
if($xabar=="kanal" and $cid==$admin){
  if($text=="/cancel"){
  file_put_contents("xabarlar.txt","");
}else{
  $kn = file_get_contents("kanal.db");
  $knl = explode("\n",$kn);
foreach($knl as $chatlar){
  $okkanal=bot("SendMessage",[
    'chat_id'=>$chatlar,
    'text'=>$text,
    'parse_mode'=>"html",
]);
}
if($okkanal){
  bot("SendMessage",[
    'chat_id'=>$cid,
    'text'=>"✅Hamma 📣kanallarga muvaffaqiyatli yuborildi!",
    'parse_mode'=>"html",
]);
  file_put_contents("xabarlar.txt","");
}
}
}

if($text == "🔙 ORQAGA"){
bot('SendMessage',[
'chat_id'=>$cid, 
'reply_to_message_id'=>$mid,
'text'=>"● <b>Assalomu Alaykum $fname\n● Botimizga hush kelibsiz!\n😎 By: @$ulashgr\n----------------------------------\n$soat  |  $sana\n=====================\n● Quyidagilardan birini tanlang👇</b>",
        'parse_mode'=>"html",
        'reply_markup'=>$key,
]);
}

if($text=="🔢Misol yechish"){
bot('SendMessage',[
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"● Misolni kiriting!\n\n● Namuna: 5*5 | 5/5\n● Namuna: 5+5 | 5-5",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🔙 ORQAGA"]],
]
])
]);
}
$text1 = $update->message->text;
if(isset($text1)){
$calc = urlencode($text1);
$url = file_get_contents("http://api.mathjs.org/v1/?expr=$calc");
bot('sendChatAction',['chat_id'=>$cid,
 'action'=>"typing"]);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"$url",
'parse_mode'=>"html",
]);
}


if($text=="📝 Telegram tillari"){
bot('SendMessage',[
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"💫 <i>Telegramingiz tilini osongina o'zgartirish uchun quyidagi tillardan birini tanlang </i>👇",
'parse_mode'=>"html",
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🇺🇿 Крил тили",'url'=>"tg://setlanguage?lang=uzbekcyr"],['text'=>"🇺🇿O'zbek tili",'url'=>"tg://setlanguage?lang=uz-beta"]],
[['text'=>"🇷🇺Руский язик",'url'=>"tg://setlanguage?lang=ru"],['text'=>"🇵🇷English Languge",'url'=>"tg://setlanguage?lang=en"]],
[['text'=>"💠 Arab tili",'url'=>"tg://setlanguage?lang=ar-beta"],['text'=>"💠 Koreys tili",'url'=>"tg://setlanguage?lang=ko"]],
[['text'=>"💠 Turk tili",'url'=>"tg://setlanguage?lang=tk-beta"],['text'=>"💠 Ispan tili",'url'=>"tg://setlanguage?lang=es"]],
[['text'=>"💠 Belarussiya tili",'url'=>"tg://setlanguage?lang=be-beta"],['text'=>"💠 Azerbayjan tili",'url'=>"tg://setlanguage?lang=az-beta"]],
[['text'=>"👨‍💻Adminstrator",'url'=>"t.me/SharobboyevOybek"],['text'=>"🔙Orqaga","callback_data"=>"back"]],
]
])
]);
}


if($text=="📙Ismlar Ma'nosi"){
bot('SendMessage',[
'chat_id'=>$cid, 
'reply_to_message_id'=>$mid,
'text'=>"<b>⭕Assalomu Alaykum $fname\n<i>📙Ismlar Ma'nosi</i> bo'limiga hush kelibsiz!\n----------------------------------\n$soat  |  $sana\n=====================\n📙Ismingiz ma'nosini bilish uchun:\nBotimizga /ism va Ism\nMasalan: /ism Oybek\nShunday ko'rinishda yuborasiz!</b>",
        'parse_mode'=>"html",
        'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard' => [
[['text'=>"🔙 ORQAGA"]],
]
])
]);
}
if(mb_stripos($text,"/ism") !== false){
    sleep("0.5");
$ex=explode(" ",$text);
$ism = file_get_contents("https://ismlar.com/search/$ex[1]");
$exp = explode('<p class="text-size-5">',$ism);
$expl = explode('<div class="col-12 col-md-4 text-md-right">',$exp[1]);
$im = str_replace($expl[1],' ',$exp[1]);
$ims = str_replace('</p>',' ',$im);
$isms = str_replace('</div>',' ',$ims);
$ismn = str_replace('<div class="col-12 col-md-4 text-md-right">',' ',$isms);
$ismk = str_replace('&#039;','`',$ismn);
$ismm = trim("$ismk");
bot('SendMessage',[
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"📙<b>Ismlar Ma'nosi

🔖 $ex[1]

📑Ma'nosi:</b> <i>$ismm</i>

😎 By: @$ulashgr
👨‍💻 Developer by: <a href = 'tg://user?id=1799278698'>Sharobboyev Oybek</a>",
'parse_mode'=>"html",
    ]);
    sleep("0.5");
   }


if($text == "🎊Biz Haqimizda"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'reply_to_message_id'=>$mid,
	'text'=>"<i><b>● Assalomu Alaykum $fname 
● Biz bilan aloqa qilmoqchimisiz? 
● Yoki savoliz bormi, 
● Biz barchasiga javob beramiz. 
● Marxamat pastdagi tugmani bosing! </b></i>

○ Dasturchi 👉 <a href = 'tg://user?id=5050337711'>Komilovoffical</a>

@KomilovOffical
Kanalimizga obuna bõling!",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard' => [
[['text'=>"⭕Taklifim Bor"],['text'=>"❓Savolim Bor"]],
[['text'=>"🔙 ORQAGA"]],
]
])
]);
}

if($text == "⭕Taklifim Bor"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"Taklifingizni kiriting!",
	'reply_markup'=>$rpl,
		]);
		}
		if($reply=="Taklifingizni kiriting!"){
			bot('SendMessage',[
			'chat_id'=>$admin,
			'text'=>"<b>Taklif keldi!</b>
      
🧒Yuboruvchi: $fname

🔷Login: @$user

🔢Id raqami: <code>$cid</code>

🗒️Taklif: <i>$text</i>

⌚Soat-<b>$soat</b> Bugun-<b>$sana</b>",
'parse_mode'=>"html",
]);
sleep(2);
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"*Yaxshi adminga xabar yetkazildi!*\nTaklifingiz adminlarga yoqsa 24 soat ichida siz bilan bog'lanishadi.",
'parse_mode'=>"markdown",
'reply_markup'=>$key,
]);
}
    
    if($text == "❓Savolim Bor"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"Savolingizni kiriting!",
	'reply_markup'=>$rpl,
		]);
		}
		if($reply=="Savolingizni kiriting!"){
			bot('SendMessage',[
			'chat_id'=>$admin,
			'text'=>"<b>Savol keldi!</b>
      
🧒Yuboruvchi: $fname

🔷Login: @$user

🔢Id raqami: <code>$cid</code>

🗒️Savol: <i>$text</i>

⌚Soat-<b>$soat</b> Bugun-<b>$sana</b>",
'parse_mode'=>"html",
]);
sleep(2);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"*Yaxshi adminga xabar yetkazildi!*\nSavolingiz adminlarga yoqsa 24 soat ichida kanalda javobini yozib yuboradilar!",
'parse_mode'=>"markdown",
'reply_markup'=>$key,
]);
}

if(mb_stripos($text,"/sms") !== false){
$ex = explode(" ",$text);
$sms = str_replace("/sms $ex[1]","",$text);
$ismi = $message->from->first_name;

if(mb_stripos($ex[1],"@") !== false){
$ssl = str_replace("@","",$ex[1]);
$egasi = "t.me/$ssl";
}else{
$egasi = "tg://user?id=$ex[1]";
$eegasi = "$ex[1]";
}
bot('SendMessage',[
'chat_id'=>$ex[1],
'text'=>"🔔ADMINDAN SIZGA XABAR KELDI🔔
➖➖➖➖➖➖➖➖➖➖➖
👁‍🗨 YOZGAN XABARI: $sms",
'parse_mode'=>"html", 
]);
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"▶️ [Foydalanuvchi]($egasi) *ga xabaringiz yuborildi* ◀️",
'parse_mode'=>"markdown", 
]);
}


if($text == "🎇Telegram fon"){
  bot('SendMessage',[
    'chat_id'=>$cid,
    'text'=>"<b>🌐Telegram fonlar uzingizga yoqqanini tanlang.</b>",
'parse_mode'=>"html",
'reply_markup' => json_encode([
                'inline_keyboard'=>[
 [['text'=>'🌅Telegram 1fon','url'=>'https://t.me/bg/sp-xMi7A-VEBAAAABRn6rGsUKFs'],['text'=>'🌅Telegram 2fon','url'=>'https://t.me/bg/CiwwsoTP-VEBAAAAmDYEizr71BQ']], 
   [['text'=>'🌅Telegram 3fon','url'=>'https://t.me/bg/MzLRSHubAVIBAAAAqKgYQTObnhw'],['text'=>'🌅Telegram 4fon','url'=>'https://t.me/bg/Br6nNA9WAVIBAAAAe6AHvL7eOMM']], 
     [['text'=>'🌅Telegram 5fon','url'=>'https://t.me/bg/MiE64ER4AFIBAAAAHQZRZyDCfu0'],['text'=>'🌅Telegram 6fon','url'=>'https://t.me/bg/CiwwsoTP-VEBAAAAmDYEizr71BQ']],
      [['text'=>'🌅Telegram 7fon','url'=>'https://t.me/bg/7wznfgBk-VEBAAAAncxYg0vokZY'],['text'=>'🌅Telegram 8fon','url'=>'https://t.me/bg/EhCMFgys-FEBAAAA04qJyrs1G6M']], 
         [['text'=>'🌅Telegram 9fon','url'=>'https://t.me/bg/7wznfgBk-VEBAAAAncxYg0vokZY'],['text'=>'🌅Telegram 10fon','url'=>'https://t.me/bg/7wznfgBk-VEBAAAAncxYg0vokZY']], 
         [['text'=>'🌅Telegram 11fon','url'=>'https://t.me/bg/FJIYygt_iVIBAAAA8tzV8Ju0QvM'],['text'=>'🌅Telegram 12fon','url'=>'https://t.me/bg/Qe9IiLLfiVIBAAAAn_BDUKSYaCs']],
[['text'=>"👨‍💻Adminstrator",'url'=>"t.me/KomilovOffical"],['text'=>"🔙Orqaga","callback_data"=>"back"]],
]
]),
]);
}


if($text == "🔐Random Parol"){
$kodish = substr(str_shuffle('abcdefghijklmnopqrstuvwxyz12345689807'),1,8);
bot('SendMessage',[
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"● Ishonchli parol: $kodish\n😎 By: @$ulashgr",
]);
}

if($text == "🕌Qur'on haqida"){
bot('SendMessage',[
    'chat_id'=>$cid,
    'text'=>"<b>🌸🌸Qur'on haqida🌸🌸
➖➖➖➖➖➖➖➖➖➖➖➖
Qurʼon (arab. القرآن oʻqimoq, qiroat qilmoq) — musulmonlarning asosiy muqaddas kitobi. Islom eʼtiqodiga koʻra,
Qurʼon vahiy orqali Muhammad paygʻambarga 610—632 yillar davomida nozil qilingan Allohning kalomi (Kalomulloh). Qurʼon „Kitob“ (yozuv), 
„Furqon“ (haq bilan botilning orasini ayiruvchi), 
„Zikr“ (eslatma), „Tanzil“ (nozil qilingan) kabi nomlar bilan atalib, „Nur“ (yorugʻlik), 
„Hudo“ (hidoyat), „Muborak“ (barakotli),
 „Mubin“ (ochiq-ravshan), „Bushro“ (xushxabar), 
„Aziz“ (eʼzozlanuvchi), „Majid“ (ulugʻ), 
„Bashir“ (bashorat beruvchi), 
„Nazir“ (ogohlantiruvchi) kabi soʻzlar bilan sifatlangan. 
Islom olamida Qurʼon musʼhaf nomi bilan ham mashhur. 
Islom ulamolari Qurʼonning 30 xil nom va sifatlarini sanab oʻtganlar.*
➖➖➖➖➖➖➖➖➖➖➖➖
Qur'onning tuzulishi
➖➖➖➖➖➖➖➖➖➖➖➖
Qurʼonning boʻlimlari sura deyiladi,
uni shartli ravishda bob bilan taqqoslash mumkin.
Har sura oyatlarga boʻlingan. 
Qurʼon 114 sura, 6236 oyatdan iborat.
Har bir suraning oʻz nomi bor. Oyatlar esa tartib raqami bilan berilgan. 
Suralarning nomlari uning boshida kelgan soʻzdan olingan yoki zikri koʻproq kelgan narsalar,
voqealar yohud asosiy qahramon nomi bilan atalgan. 
Keyinchalik oʻqish va yodlash oson boʻlishi uchun Iroq hokimi Hajjoj ibn Yusuf (hukmronlik yillari 694—714) koʻrsatmasiga binoan Qurʼon 30 qism (arab.juz, fors. pora)ga boʻlingan.
Qurʼonda birinchi kelgan „Fotiha“ surasidan keyingi suralar katta, 
oʻrtacha va kichik suralar tartibida joylashgan. 2-Baqara surasi 286 oyatdan, eng qisqa Kavsar surasi 3 oyatdan iborat. 
Eng qisqa oyatlar „Toho“ va „Yosin“, eng uzun oyat „Baqara“ surasining 282-oyatidir. Suralar nozil boʻlish vaqti va joyiga koʻra 2 ga: hijradan oldin nozil boʻlgan suralar —
„Makka suralari“ (610—622 yillar, 90 sura) va hijradan keyin nozil boʻlgan suralar — „Madina suralari“ (622-yildan, 24 sura) ga ajratiladi.
Qurʼon matnining koʻp qismi Alloh bilan soʻzlashish, islom dushmanlari yoki undan ikkilanuvchilar bilan munozara qilish shaklida berilgan.
➖➖➖➖➖➖➖➖➖➖➖➖

👮Dasturchi: @KomilovOffical",
'parse_mode'=>"html",
]);
}

if($text == "🎨Logotiplar"){
bot('SendMessage',[
  'chat_id'=>$cid,
  'text'=>"Logotip bulimini tanglang...",
 'reply_markup'=>json_encode([
'keyboard'=>[
[['text'=>"⚽Sport logotip"],['text' =>"🌀QR Cod"]],
[['text'=>"🔥Epic logotip"],['text'=>"🎻Music logotip"]], 
[['text'=>"✨Erkak & Ayol"],['text'=>"🔆Crazy logotip"]],
[['text'=>"🚗Moshin logotip"],['text'=>"🎤DJ logotip"]], 
[['text'=>"🎉Best logotip"],['text'=>"🔙 ORQAGA"]],
]
]),
 ]);
}


if($text == "🔥Epic logotip"){
    bot('SendMessage',[
        'chat_id'=>$cid,
'parse_mode'=>"markdown",
        'text'=>"Epic logotiplar yasaw uchun comandalarni yozing
`epic1` va text
`epic2` va text
`epic3` va text
`epic4` va text
`epic5` va text
`epic6` va text
`epic7` va text
`epic8` va text
`epic9` vatext
`epicX` va text ", 
    ]);
}

if($text == "🌀QR Cod"){
    bot('SendMessage',[
        'chat_id'=>$cid,
'parse_mode'=>"markdown",
        'text'=>"Siz ozingiz QR code yasawingiz mumkin
`QR` va text", 
    ]);
}

if($text == "🎻Music logotip"){
    bot('SendMessage',[
        'chat_id'=>$cid,
'parse_mode'=>"markdown",
        'text'=>"To create the music logos, click
`msc1` and text
`msc2` and text
`msc3` and text
`msc4` and text
`msc5` and text
`msc6` and text
`msc7` and text
`msc8` and text
`msc9` and text
`mscX` and text ", 
    ]);
}

if($text == "🔆Crazy logotip"){
    bot('SendMessage',[
        'chat_id'=>$cid,
'parse_mode'=>"markdown",
        'text'=>"To create the craze logos, click
`crazy1` and text
`crazy2` and text
`crazy3` and text
`crazy4` and text
`crazy5` and text
`crazy6` and text
`crazy7` and text
`crazy8` and text
`crazy9` and text
`crazyX` and text ", 
    ]);
}
if($text == "⚽Sport logotip"){
    bot('SendMessage',[
        'chat_id'=>$cid,
'parse_mode'=>"markdown",
        'text'=>"To create the sport logos, click
`sport1` and text
`sport2` and text
`sport3` and text
`sport4` and text
`sport5` and text
`sport6` and text
`sport7` and text
`sport8` and text
`sport9` and text
`sportX` and text ", 
    ]);
}

if($text == "✨Erkak & Ayol"){
    bot('SendMessage',[
        'chat_id'=>$cid,
'parse_mode'=>"markdown",
        'text'=>"Bayramlar  logolar  yasaw uchun comandalarni yozing
`girl1` va text
`8martch` va text
`girl2` va text
`girl3` va text
`girl4` va text 
`men1` va text
`men2` va text", 
    ]);
}
if($text == "🎉Best logotip"){
    bot('SendMessage',[
        'chat_id'=>$cid,
'parse_mode'=>"markdown",
        'text'=>"Bayram logotiplar yasaw uchun comandalarni yozing
`rok` va text
`idea` va text
`cars2` va text
`cars1` va text
`moto` va text
`game1` va text
`game2` va text
`st1` va text
`st2` va text
`para` va text
`btf` va text ", 
    ]);
}

if($text == "🚗Moshin logotip"){
    bot('SendMessage',[
        'chat_id'=>$cid,
'parse_mode'=>"markdown",
        'text'=>"Moshin logotiplar yasaw uchun comandalarni yozing
`tach1` va text
`tach2` va text
`tach3` va text
`tach4` va text
`tach5` va text
`tach6` va text
`tach7` va text
`tach8` va text
`tach9` vatext
`tachX` va text ", 
    ]);
}
if($text == "🎤DJ logotip"){
    bot('SendMessage',[
        'chat_id'=>$cid,
'parse_mode'=>"markdown",
        'text'=>"DJ logotiplar yasaw uchun comandalarni yozing
`dj1` va text
`dj2` va text
`dj3` va text
`dj4` va text
`dj5` va text
`dj6` va text
`dj7` va text
`dj8` va text
`dj9` vatext
`djX` va text ", 
    ]);
}

if(mb_stripos($text,"sport1") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/4b4b23e4-f3d3-42b1-9c5d-615ac62ef5ac/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
} 
if(mb_stripos($text,"sport2") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/08e30364-b0cf-48df-80f2-964bfe5547e4/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"sport3") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/2aeefb25-2d78-4058-8cc7-74e2b4083e50/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"sport4") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/fc3c8bc5-a48c-47f0-b034-b258b3abce68/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"sport5") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/79ff2b19-667e-43c4-9164-332330dc6f1b/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"sport6") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/e33c12b4-1128-4129-b31f-2c31cb0878c7/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"st1") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/d1d5e766-8cd8-424f-aa4d-fbc07908a8d2/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
} 
if(mb_stripos($text,"st2") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/99e9e246-fca4-4fbb-a7b2-a2ff497d85b3/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"QR") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"http://qr-code.ir/api/qr-code?s=5&e=M&t=P&d=$ex[1] ",
'caption'=>"QR CODE by @$ulashgr
You write $ex[1]",
]);
}
if(mb_stripos($text,"para") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/fa5b9460-2773-4c4d-a3d6-1f733bc42dba/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"test4") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"http://away-dev.000webhostapp.com/api/api.php?type=356&text1=$ex[1]&text2=dhurgham ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"sport7") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/bd00f834-d5f9-475a-ad48-0c6126f077c6/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"sport8") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/1b1869b4-e487-474b-b0e3-7f3bf8194194/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"sport9") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/48125ab7-a743-4f54-8da8-b2c6230e710f/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}

if(mb_stripos($text,"crazy1") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/2a23b1f8-1793-46ee-993b-d6c83b8df0dd/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"crazy2") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/87ea7fe8-4e10-4819-8814-60d63ce8f9b8/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"crazy3") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/f8d2306a-8987-40a0-9de8-d448a6f2b048/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"crazy4") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/5e47943d-4857-474d-b7ca-009652b9e52d/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"crazy5") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/55829798-84dd-428f-871f-0a83955e2d49/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"crazy6") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/ef89e50c-2d4e-42da-a6bb-90af099b66fa/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"crazy7") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/ab03a446-9f79-4278-aebf-141d6baa5e79/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"crazy8") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/bf0b8391-41e4-4f60-ace9-a18a114306e1/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"crazy9") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/cddaf4c3-5ab9-4957-9da0-437cd56d7a6c/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"crazyX") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/297c288d-4c21-4f1d-958b-e617feaef9be/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"msc1") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/2368b276-9678-4611-8d9f-232f858ffc5a/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"msc2") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/95e81a44-d412-49cf-a492-bf9530c0bcf2/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"msc3") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/ea44541f-995f-4525-89d4-17739b855a2e/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"msc4") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/1bfbead8-fd97-43f7-8e10-020578e6c349/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"msc5") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/85c09ff0-40bb-40c3-8c0c-802cc19a2297/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"msc6") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/2a97a62b-9851-42c0-96c8-8afe40f57e0a/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"msc7") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/b43f1777-660c-482c-bacd-2e1642baf003/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"msc8") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/11a70f98-24bf-41ff-8470-b9b096af31dd/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"msc9") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/ae3a80f0-5fd7-4fe6-bde8-a1ae017e33c1/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"mscX") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/f05edb5b-c016-4d31-955f-73a3e082e1c2/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"epic1") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/8d70e3bd-71b3-46e0-9dc8-7dfe3389e7e5/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"epic2") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/72b97da3-2e87-4e4b-889d-04c8711e805d/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"epic3") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/0b55f069-103e-459b-bd33-6dbdfc7ca811/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"epic4") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/93857f38-1788-47e3-9560-0220b88ac94e/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"epic5") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/b1c634dd-aacc-4190-986c-7ace14ed3ec6/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"epic6") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/e18e8c65-b2aa-49e6-8a07-ef2464ff25ae/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"epic7") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/e0e7aaf6-f3e6-457f-99ed-dc3487e29912/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"epic8") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/23eaaf26-a0f8-41f4-9ef5-468dc8b5bde3/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"epic9") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/45218131-8405-40a4-bb04-24d1710eff0d/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"epicX") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/b6d2d7ef-e4cb-44cd-9979-12068b09ec47/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"rok") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/4a2ea46d-5501-48a5-9d8d-8110f9420b85/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"sp") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/2de6d448-afc7-425a-b51f-903fb0bc9340/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"game1") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/b54cb74a-f0c5-4071-934b-019257430e4b/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"game logotip by @$ulashgr
You write $ex[1]",
]);
}
if(mb_stripos($text,"game2") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/a9a8ca01-e658-4339-917d-0010ddeaa0b6/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"game logotip by @$ulashgr
You write $ex[1]",
]);
}
if(mb_stripos($text,"men1") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/163f89d3-60a5-40ac-9325-0299844d5d67/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"men2") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/983dc163-be5a-406d-848e-9cc4e2b60109/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"girl1") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"http://away-dev.000webhostapp.com/api/api.php?type=372&text1=$ex[1]&text2=dhurgham ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"girl2") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/8d3db074-52eb-4888-8a35-f683ec1cef0f/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"girl3") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/9988e891-579c-47f5-bfaf-959c3a2d8e25/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"girl4") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/dff12af1-28d3-4645-aba0-b209b6ee8ed7/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"idea") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/2085a114-720f-4f81-bfeb-778ea5ac2052/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"cars1") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/1d774b95-f479-4380-a92b-51fe4c821129/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"8martch") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/fbff98fe-0132-4346-aa2b-af4488ebb4fd/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"cars2") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/b3236a76-dc4b-4605-a7a3-6649fb2da488/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"moto") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/45c72bf1-5935-4eee-a65e-e8dd850e37b8/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"moto logotip by @$ulashgr
You write $ex[1]",
]);
}
if(mb_stripos($text,"btf") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/a3defcce-fb2e-4a44-b654-4e3246141f94/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"tach1") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/707a772e-87ac-4225-be00-5715df731443/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"tach2") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/be26c778-4cbd-4a14-b8b1-4b8b1fe07952/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"tach3") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/4e78e518-91c8-40ea-bbc9-eba385c6d796/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"tach4") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/28ebcaf7-2371-43e9-8e1a-da980a834b1a/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"tach5") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/0a676c20-7b98-4bea-8652-dc0ad06f6c54/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"tach6") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/0d556a87-9ade-426a-b60a-e7575aa3edeb/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"tach7") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/e05bef29-964a-4a57-b6c2-128266b9c2c3/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"tach8") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/5223e7c6-3cc7-41b2-bb43-9ca4fc8b2d99/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"tach9") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/7d1a812d-9e8b-4451-a38c-d384ab1ed98e/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"tachX") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/127564ac-8114-43ce-9686-2f6befb8b14a/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨",
]);
}
if(mb_stripos($text,"dj1") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/9bd9f7b0-971d-460b-9f35-b30091cc32f6/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨
You write $ex[1]",
]);
}
if(mb_stripos($text,"dj2") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/dde89710-82d1-4d2a-8752-42bebc9b9a05/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨
You write $ex[1]",
]);
}
if(mb_stripos($text,"dj3") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/7229c0d6-cc4f-4e47-87b2-3b01285f502d/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨
You write $ex[1]",
]);
}
if(mb_stripos($text,"dj4") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/ad38bcc8-b76b-483c-88cb-41af5218d9ac/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨
You write $ex[1]",
]);
}
if(mb_stripos($text,"dj5") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/3f607d24-e269-4fd0-8ad1-34d315a51558/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨
You write $ex[1]",
]);
}
if(mb_stripos($text,"dj6") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/5275891b-6017-49a1-86cf-def79699e926/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨
You write $ex[1]",
]);
}
if(mb_stripos($text,"dj7") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/27a7162f-f00f-4d64-82aa-d77561298f14/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨
You write $ex[1]",
]);
}
if(mb_stripos($text,"dj8") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/ce7f825f-150c-46a0-842a-7235bc0442af/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨
You write $ex[1]",
]);
}
if(mb_stripos($text,"dj9") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/7c8b9cd6-4636-4230-bd82-d083b414c141/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨
You write $ex[1]",
]);
}
if(mb_stripos($text,"djX") !== false){ 
$ex = explode(" ",$text);
bot('SendPhoto',[
'chat_id'=>$chat_id, 
'reply_to_message_id'=>$mid,
'photo'=>"https://bcassetcdn.com/asset/logo/ea509e1b-89eb-457b-810b-2f3d42cc6841/logo?v=4&text= $ex[1] $ex[2] $ex[3] ",
'caption'=>"😀Chiroyli logotipni @$ulashgr yasadi🎨
You write $ex[1]",
]);
}

if($text == "🗃 Muchallar"){
    bot('SendMessage',[
        'chat_id'=>$cid,
        'reply_to_message_id'=>$mid,
        'text'=>"● Tanlang 👇",
        'parse_mode'=>"html",
        'reply_markup'=>$key2,
]);
}

if($text=="🐓Xo'roz"){
bot ('SendMessage', [
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"🐓Xo‘roz (Tovuq) muchali — 1921, 1933, 1945, 1957, 1969, 1981, 1993, 2005, 2017, 2029, 2041, 2053 yil

Bu yilda tug‘ilgan odamlarga jurʼat, dovyuraklik xos. Bular chuqur fikrlovchi va isteʼdodli shaxslardir. Mehnatsevar va o‘z ishlariga jon dillari bilan berilishadi. Qurblari yetmasa ham, har qanday majburiyatni bajarishga kirishadi. mabodo muvaffaqiyatsizlikka uchrashsa, dillari juda ham siyoh bo‘ladi. Nima o‘ylasalar, shuni ro‘y-rost gapiradilar. Bu esa, ko‘pincha, ularning haddan tashqari to‘g‘ri so‘zligidan o‘zini chetga tortuvchilar bilan to‘qnashuvga olib boradi. Savlat to‘kib yurishni yaxshi ko‘rishadi, yon-atrofdagilar eʼtibor berishi uchun did bilan kiyinadilar. Ammo, aslini olganda, ular o‘zlariga zarar yetkazishlariga qaramay, mutaassibdirlar. Odatda, o‘zlarini mutlaqo laqma, deb o‘ylashadi, ayni paytda qilayotgan ishlarining mohiyatini yaxshi bilishadi. O‘zlariga bino qo‘yishlarining sababi ham shunda. Haqiqatdan ham, ko‘pincha haq bo‘lib chiqishadi. Aql-zakovatlari tevarak-atrofdagi odamlarda ularga nisbatan qiziqish uyg‘otadi. Biroq ularning ko‘pchiligi maqtanchoqligi bilan darrov ixlosni qaytaradi. Qo‘lidan keladigan ishdan ko‘ra ko‘proq gapiradilar. Aksariyat hollarda, ishqiy dilkashliklariga nisbatan, ko‘proq yoqimli qiyofalari bilan ko‘zga tashlanishadi. Baʼzan dangasalikka moyillik bildirishadi. Lekin aslida, ularning faol bo‘lishi uchun hamma asos bor. Pul ularga o‘z-o‘zidan kelavermaydi, o‘zini taʼminlashi uchun ishlashi lozim. Agar ular qatʼiyat ko‘rsatib, o‘z dangasaliklarini yenga olsalar, mol-dunyo bilan taʼminlanishadi. Ammo ular mabodo dangasalik va orzu-xayollariga berilishni o‘zlariga ep ko‘rsalar, bu ularning xonavayron bo‘lishlariga, obro‘-eʼtiborlarini yo‘qotishlariga, boshlagan hamma ishlarini puchga chiqishiga olib keladi. Ishq-muhabbat bobida hayotlari ancha mashaqqatli kechadi, sevgan kishilarini qo‘lga olmoq va qo‘ldan chiqarmaslik uchun ko‘pdan-ko‘p kuch-g‘ayrat sarflashadi. Ular kambag‘allikdan boylikgacha, yuksak muhabbatdan tubanlikgacha bo‘lgan yo‘lni bosib o‘tishadi. Keksayganlarida baxtli yashashadi.\n😎 By: @$ulashgr",
'parse_mode' =>"html",
]);
}
if($text=="🐀Sichqon"){
bot ('SendMessage', [
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"🐀Sichqon muchali — 1912, 1924, 1936, 1948, 1960, 1972, 1984, 1996, 2008, 2020, 2032, 2044 yil

Ushbu muchalda tug‘ilganlar tashqi qiyofasidan yoqimli, jozibador, sobitqadam, mehnatsevardirlar. Bir qarashda xotirjam va bosiq ko‘rinsalarda, unga ishonmaslik kerak. Chunki ular asabiyligi va tajovuzkorliklarini yashirib turishadi. Bu yilda tug‘ilganlar tejamkor, boylik yig‘ishga ixlosmand kishilardir. O‘zlari yoqtirgan odamlargagina qo‘llari ochiq. Chaqmachaqarlikni xush ko‘rishadi, fisqu-fujurdan hazar qilishmaydi, shu bois haqiqiy do‘stlaridan ko‘ra tanish-bilishlari ko‘p. Hech qachon hech kimga ishonishmaydi, g‘am-tashvishlarini tanholikda o‘zlari tortadilar. Ular kelajaklaridan tashvishlanib, keksayganda birovga qaram bo‘lmaslik uchun, tejab-tergashni hamisha orzu qilishadi. Jismoniy ishlardan ko‘ra aqliy mehnat bilan bog‘liq ishlarni bajonidil bajarishadi. Baxtga qarshi yig‘gan pullarini orqa-oldiga qaramay shu zahoti sarf qilishadi. Ular keksayganda tinch hayot kechirishadi\n😎 By: @$ulashgr",
'parse_mode' =>"html",
]);
}
if($text=="🐄Ho'kiz"){
bot ('SendMessage', [
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"🐄Ho‘kiz (Sigir) muchali — 1913, 1925, 1937, 1949, 1961, 1973, 1985, 1997, 2009, 2021, 2033, 2045 yil

Bular sabr-toqatli kamgap, ishonchga loyiq, vazmin, imillagan, yaxshi feʼl-atvorli kishilardir. Aksar hollarda sodda qiyofada bo‘lishsada, aql-zakovat sohibi hamda chuqur mulohaza yurita olish qobiliyatiga ega shaxslardir. Odatda kamgap, biroq ilhom kelganda gapdon bo‘lib ketishadi. Ular jismoniy jihatdan baquvvat, hayotning achchiq-chuchugini totishga bardoshlidir. Turmushlarida oila katta ahamiyat kasb etadi. Bolalarini yaxshi ko‘rib, ular bilan faxrlanishadi. Biroq buyruq berishga o‘rganganliklari sababli ularga ham tez-tez qo‘pollik qilib turishadi. Ho‘kiz yilida tug‘ilganlar o‘z oilasiga baxt-saodat keltiruvchi, haqiqiy mehnatkash kishilardir. Ushbu muchal ayollari xonanishin bo‘lib, o‘z oilalari uchun juda jon kuydirishadi. Oila ravnaqi uchun uni qattiqqo‘llik bilan boshqarib borishadi. Erlarini ko‘pincha o‘z izmlariga tushirishadi. Ushbu yilda tug‘ilgan aksariyat er-xotinlar xushmuomala, sadoqatli va hissiyotli bo‘lishi mumkin. Lekin xayolparast ham bo‘lishi mumkin. Keksayganlarida mushkul ahvolga tushib qolishlari mumkin, ammo buni bartaraf eta olishsa qarilik gashtini xotirjam suraveradilar.\n😎 By: @$ulashgr",
'parse_mode' =>"html",
]);
}
if($text=="🐅Yo'lbars"){
bot ('SendMessage', [
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"🐅Yo‘lbars muchali — 1914, 1926, 1938, 1950, 1962, 1974, 1986, 1998, 2010, 2022, 2034, 2046 yil

Bu muchalda tug‘ilganlar hissiyotga beriluvchan, jahli tez va tartib-intizomga rioya qilmaydigan kishilardir. Ular katta yoshdagilar yoki rahbarlar bilan tez-tez janjallashib turishadi, hatto o‘zlarining haq emasliklarini fahmlasalarda, baribir bahslashishga tayyordirlar. Ulardan ko‘pincha inqilobchilar, rahnamolar chiqadi. Itoat etishni yoqtirishmaydi, ammo boshqalarga aytganini qildirishadi. Shu bilan birga, ko‘pincha, yaxshi o‘ylab ko‘rmasdan qaror qabul qilishadi yoki to‘g‘ri xulosani juda kech chiqarishadi. Agar biror ishni boshlashdan oldin yaxshilab o‘ylab ko‘rish va dono maslahatlarga quloq solishni uddasidan chiqa olishsa, katta-katta muvaffaqiyatlarga erishishi mumkin. Tabiatan kurashuvchang, qo‘rs va jizzaki bo‘lib, ko‘zlagan ishlari uchun o‘zlarini qurbon qilishga ham qodir. Ulardan yaxshi lashkarboshilar yoki korxonalarning rahbarlari chiqadi. Lekin xavfli jinoyatchi ham bo‘lishi mumkin, chunki tavakkalchilik bilan qilinadigan har qanday faoliyatni yaxshi ko‘rishadi. Ular juda ham jo‘shqin va kuchli sevgi sohibidirlar. Ammo ehtirosli bo‘la turib, kamdan-kamlari ishq-muhabbat bobida baxtga erishadi. Dastlabki hayotlari osuda va halovatli o‘tadi, biroq keyinchalik kuchli va shiddatli kechinmalarni boshdan kechirishadi. Shunga qaramay, keksayguncha yashay olsalar, qolgan umrlarini tinch va xotirjamlik bilan o‘tkazishadi. Bular odatda omadli odamlardir.\n😎 By: @$ulashgr",
'parse_mode' =>"html",
]);
}
if($text=="🐒Maymun"){
bot ('SendMessage', [
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"🐒Maymun muchali — 1920, 1932, 1944, 1956, 1968, 1980, 1992, 2004, 2016, 2028, 2040, 2052 yil

Bu muchalda tug‘ilganlar ko‘ngilga kelgan ishni qiluvchi, ishonchga sazovor bo‘lmagan va ters odamlardir. Biroq ular epchil, aqlli, topqir bo‘lib, eng qiyin muammolarni ham osonlik bilan hal etishadi. Ayni paytlarda ular quv va makkordir, shu bois ular bilan doim hushyor bo‘lib muomala qilish kerak. Ularning kirishimliklari va hatto har qanday xizmatga bel bog‘lab turishlari ham munofiqonadir, aslida esa o‘z manfaatini o‘ylab shunday qilishadi. Shuningdek, ular xushchaqchaq va iltifotli bo‘lib, boshqalar to‘g‘risidagi yurakni ezadigan fikr-mulohazalarini soxta xushmuomalaliklari bilan yashiradilar. Ular o‘z faoliyatlarini avj oldira olmaydigan deyarli birorta soha yo‘q. Bo‘layotgan voqealardan hamisha xabardor. Xotiralari juda ham kuchli bo‘lib, ko‘rgan yoki eshitgan narsalarining mayda-chuydasigacha unutishmaydi. Barcha ishlari betartibligi uchun ularga xotira zarur. Ular juda hovliqma bo‘lib, hamma ishni shu zahoti amalga oshirib qo‘ya qolishni xohlashadi. Arzimas to‘siq ham ularning dilini xira qilib, rejalarini buzib yuborishi mumkin. Biror ishni boshlamasdan turib, shu zahoti uning bahridan o‘tishlari mumkin, ko‘pchiligi qatʼiyatsizligi va hatto qo‘rqoqligi bilan ajralib turishadi. Ularning har qanday mushkul ahvolga tushib qolganlarida ham, unga chap berib qutilib ketishlarini munosib baholash darkor. Ular o‘z xohishlarini amalga oshiradilar. Amalparastlik qonlarida bor. Hech ikkilanmay, hatto vijdonsizlik bilan bo‘lsada, o‘z niyatlariga erishishga qodirlar. O‘z hafsalalariga qarab ish qilishsa, ko‘pincha nom chiqarishadi. Faqat ular odamlarga malol kelishi mumkin bo‘lgan mahmadonagarchiliklardan o‘zini tiyishi lozim. Garchi baʼzi qiyinchiliklar bo‘lib yursa, umuman olganda, iqtisodiy jihatdan yaxshi yashashadi. Ishq-muhabbat bobida baxtga erishishlari qiyin. Chunki ular ehtirosli bo‘lib, juda tez oshiq bo‘lib, ko‘p maʼshuqalaridan ko‘ngillari sovib, boshqasini qidirishga tushishi mumkin.\n😎 By: @$ulashgr",
'parse_mode' =>"html",
]);
}
if($text=="🐖To'ng'iz"){
bot ('SendMessage', [
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"🐖To‘ng‘iz muchali — 1923, 1935, 1947, 1959, 1971, 1983, 1995, 2007, 2019, 2031, 2043, 2055 yil

Bu muchalda tug‘ilganlarni mardonavor feʼl-atvori, odob-nazokat, xizmatga shaylik, nozik tabiatlilik xulqlari bor. Ularga hech ikkilanmay ishonish mumkin. Ular faqat to‘g‘ri yo‘lni tanlashadi. Ular vijdonli va mard kishilardir. Boshqa kishilar bilan til topishishi qiyin. Lekin do‘stlarini hurmat qiladi. To‘ng‘iz yilida tug‘ilganlar kundalik xarajatlari uchun kerakli mablag‘ni topa olishadi. Ammo beg‘amliklari tufayli ishlari yomon tus olishi mumkin. Ular beg‘am ko‘rinsalarda, aslida irodali va o‘jardirlar. O‘ylagan niyatlariga erishish uchun bor kuchini ishga solishadi. Tabiatan baquvvatlar, ularning kuchiga hech kim bas kela olmaydi. Biroq biror qarorga kelishdan oldin uning yaxshi va yomon tomonlarini uzoq qiyoslashadi, shunday kezlarda yon-beridagi kishilar nazarida ular nima qilishni bilmayotgandek tuyulishadi. Haqiqatda esa bunday emas, ular o‘z ishini juda yaxshi bilishadi, faqat ishni murakkablashtirmaslik, gohida unga zarar yetkazmaslik uchun uzoq vaqt mulohaza yuritishadi. Ushbu yilda tug‘ilgan ayollar sovg‘a-salom qilishni, shod-xursandchilikni xush ko‘rishadi. Ular yaxshi ona va oqilona uy bekasidirlar.\n😎 By: @$ulashgr",
'parse_mode' =>"html",
]);
}
if($text=="🐇Quyon"){
bot ('SendMessage', [
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"🐇Quyon muchali — 1915, 1927, 1939, 1951, 1963, 1975, 1987, 1999, 2011, 2023, 2035, 2047 yil

Ushbu yilda tavallud topganlar o‘ziga xos xislatlarga ega bo‘lib, qobiliyatli, izzattalab, kamtarin, bosiq va saxovatli kishilardir. Benuqson didlari bilan ajralib turadilar, hammaning tahsiniga va ishonchiga sazovor bo‘ladilar. Biroq jiddiy kamchiligi yengiltaklik bo‘lib, hatto eng yaxshi xislatlari ham yuzakidir. Bundan tashqari, g‘iybat qilishni, gap tashishni yaxshi ko‘rishadi, lekin buni kishi bilmas holda, xushmuomalalik va ehtiyotlik bilan amalga oshirishadi. Odatda, vazmin va tepsa-tebranmas bo‘lganligidan, ular tinchini buzish qiyin. Ularda haqiqiy hissiyotdan ko‘ra, tantiqlik kuchli. Arzimas bahona bilan yig‘lashlari mumkin, lekin shu zahoti ovunib qolishadi. Odatda, ularning hammasi mutaassib bo‘lib, hayot tarzlariga putur yetkazadigan, uni qiyinlashtiradigan har qanday yangilikka toqatlari yo‘q. Eng avval badastir xavf-xatarsiz yashashga intiladi. Oldindan yaxshi va yomon tomonlarini jamlab ko‘rmaguncha, hech bir ishga qo‘l urishmaydi. Ajoyib ishchanlik qobiliyatiga ega kishilardir. Garchi, baʼzan o‘taketgan rasmiyatchi bo‘lishsada, halol va o‘z so‘zlarining ustidan chiqishadi. Iqtisodiy jihatdan hamisha omadlari yurishadi, o‘ylagan ishlarini amalga oshirishda epchillik ko‘rsatishadi. Ulardan ajoyib ishbilarmon kishilar yetishib chiqadi. Hayotlari tahlika ostida qolmasa, isteʼdodli huquqshunos yoki diplomat ham bo‘lishlari mumkin. Bu muchalda tug‘ilgan ayollar did, mehmondo‘stlik va yaxshi vakillik talab qilinadigan har qanday sohada o‘zini ko‘rsatishi mumkin. Umuman, ushbu yilda tavallud topganlar o‘zlari yoqtirgan odamlarga nisbatan juda xushmuomala va xizmatiga shaydirlar, lekin do‘stlar manfaatiga xizmat qilaman deb, eng yaqin kishilaridan judo bo‘lishlari oson. Agar ular favqulodda hodisalarga, fojiali voqealarga, yengib o‘tib bo‘lmas to‘siqlarga duch kelishmasa, butun umr osoyishta yashashadi.\n😎 By: @$ulashgr",
'parse_mode' =>"html",
]);
}
if($text=="🐠Baliq"){
bot ('SendMessage', [
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"🐠Baliq muchali — 1916, 1928, 1940, 1952, 1964, 1976, 1988, 2000, 2012, 2024, 2036, 2048 yil

Kimda-kim ushbu yilda tug‘ilgan bo‘lsa, juda yaxshi sihat-salomatlikka ega bo‘lib, serg‘ayrat va beg‘ubordir. Pastkashlik, tilyog‘lamalik va g‘iybat ularga begona. Ular ishonuvchan va rostgo‘ylar. Ko‘pincha yolg‘on-yashiq gaplar tufayli o‘z tinchligini yo‘qotadi. Barkamollikka intilish ularni o‘ziga ham, boshqalarga ham talabchan qilib qo‘yadi. Ular ko‘p narsani talab qilishadi, lekin talablaridan ko‘ra ko‘proq ishni o‘zlari amalga oshirishadi. Vijdonli, taʼsirchan va dovyurak kishilar bo‘lib, ularga bemalol ishonish mumkin. Samimiy kishi bo‘lib, odatda bildirgan fikr mulohazalari hamisha asosli bo‘ladi. Soddalarcha ishonuvchanliklari tufayli, ularni hamisha aldash mumkin. Shu bilan birga, ular serzarda bo‘lib, baʼzan tillariga erk berib yuborishadi. Biroq ularni fikr-mulohazasi bilan hisoblashish kerak, chunki yaxshi maslahat berishadi. Qiziqib, darrov ishga berilib ketishadi. Isteʼdodli, o‘qimishli va irodali kishilardir. Butun umr hech narsadan zoriqishmaydi, har qanaqangi ishda ham muvaffaqiyat qozonishlari mumkin. Qaysi kasbni tanlashmasin, doimo g‘alaba qozonishadi. Ular ko‘pincha, hamma uchun sevimlidirlar, biroq o‘zlari boshqalarni kamdan-kam hollardagina yoqtirishadi. Hech qachon muhabbat umidsizligi yoki dog‘u-alam ularning boshidan kechmaydi. Ammo o‘zlari muhabbat mojarosiga sababchi bo‘lishi mumkin. Bu muchalda tug‘ilganlar kamdan-kam hollardagina yoshligida oila qurishadi, baʼzilari hatto umr bo‘yi tanho yashashadi, biroq bu ular ko‘nglini cho‘ktirmaydi, aksincha, yolg‘iz yashaganidan ko‘proq baxtiyor sezishadi. Qarz olishni va uzundan-uzun gapirishni yoqtirmaydi. Rahmdillikka moyil bo‘lib baʼzan qisqa muddatga bo‘lsada, bundan boshqalarning foydalanib qo‘yishga yo‘l qo‘yishadi. Ularni ko‘pchiligining muammosi og‘ir, jinsiy qoniqmaslikdan qiynalib yurishadi. Shoirtabiat jo‘shqinliklari tufayli butun umr ko‘plab muammolarga sababchi bo‘lishadi. Biroq keksayganida baxt-saodatga va barcha istaklarini amalga oshirishga erishadi.\n😎 By: @$ulashgr",
'parse_mode' =>"html",
]);
}
if($text=="🐕It"){
bot ('SendMessage', [
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"🐕It muchali — 1922, 1934, 1946, 1958, 1970, 1982, 1994, 2006, 2018, 2030, 2042, 2054 yil

Ushbu yilda tug‘ilgan odamlarga eng yaxshi insoniy xislatlar xos. Ular sodiq va sofdilligi, sir saqlay olishi bilan o‘zlariga nisbatan ishonch uyg‘otishadi. Bundan tashqari ular hazil-mutoyiba tuyg‘usiga ega, mayda gaplardan uzoq. Haddan tashqari o‘jar va tez-tez surbetlik darajasigacha borishadi. Ularning sovuq gaplar bilan fikr bildirishga, o‘rinli va o‘rinsiz tanqid qilishga, hamma narsadan kamchilik topishi sezilib turadi. Har qanday nohaqlik ularda norozilik uyg‘otadi va to uni bartaraf etmaguncha tinchishmaydi. Boshqalar uchun qo‘llaridan kelgan ezgu ishni qilishadi. Atrofidagi kishilar ularni munosib ravishda hurmat qilishadi. Ular faqirlikda yashaydilarmi, farovon hayot kechirishadimi, bundan qatʼiy nazar, aqlga qarab ish tutadilar. Moddiy jihatdan to‘kin yashamasalar ham qanoatlidirlar. Biroq ularga pul zarur bo‘lib qolsa, uni osongina topisha oladi. Odatda, ulardan ajoyib rahbarlar va faol jamoat arboblari yetishib chiqadi. Ular ko‘pincha gapga no‘noq, baʼzan o‘z fikr-mulohazalarini qiynalib bayon etishadi. Lekin aqllari raso, ziyraklik bilan gapga quloq solib turadilar. Sevgi-muhabbat bobida pok va farosatlidir. Ularni adolat uchun kurashda katta sarguzasht va qizg‘in olishuvlar kutadi.\n😎 By: @$ulashgr",
'parse_mode' =>"html",
]);
}
if($text=="🐍Ilon"){
bot ('SendMessage', [
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"🐍 Ilon muchali — 1917, 1929, 1941, 1953, 1965, 1977, 1989, 2001, 2013, 2025, 2037, 2049 yil

Ushbu muchalda tug‘ilganlarda donolik va ziyraklik ato etilgan. Ular vaysaqi emas. Ko‘p va xo‘p fikr-mulohaza yuritishadi. Boshlagan ishni qatʼiyat bilan oxirigacha yetkazishadi, muvaffaqiyatsizlikni juda yomon ko‘rishadi. Tabiatan xotirjam bo‘lsalar ham, ishning ko‘zini bilib, tez xulosa chiqarishadi. Juda ham omadli kishilardir, lekin ko‘pincha ziqnalik qilishadi. Gohida xudbin va maqtanchoq bo‘lishadi. Qarz berishni yomon ko‘rishadi. Ammo xushlariga kelib qolsa, yordam berishdan bo‘yin tovlamaydigan paytlari ham bo‘lib turadi. Bo‘rttirishga moyillik ularga xos xususiyat, mabodo birovga yordam berguday bo‘lishsa, jonlarini berishga ham tayyor, ayni paytda tortinchoq bo‘lib qolishadi, natijada zarar ko‘rishi mumkin. Bunday odamlardan yordam so‘rashdan oldin o‘ylab ko‘rish kerak. Aks holda, pushaymon bo‘lasiz. Yostiqdoshlarini o‘zlari tanlashadi, rashkchi va injiqdirlar. Agar ular o‘zlarining eng yaxshi his-tuyg‘ularini oilasiga bag‘ishlay olsalar edi, umrlari g‘am-tashvishsiz o‘tar edi. Hayotlarining dastlabki davri tinch o‘tadi. Umrlarining ikkinchi yarimida esa ortiqcha sertakallufligi, ehtiroslarning kuchliligi, sarguzashtlarga ishtiyoqmandligi mushkulliklarga duchor etishi mumkin.\n😎 By: @$ulashgr",
'parse_mode' =>"html",
]);
}
if($text=="🐎Ot"){
bot ('SendMessage', [
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"🐎Ot muchali — 1918, 1930, 1942, 1954, 1966, 1978, 1990, 2002, 2014, 2026, 2038, 2050 yil

Bu muchalda tug‘ilganlar dongdor, moʻtabar, xushfeʼl va pulni tejab-tergab ishlatuvchi kishilardir. Yaxshi kiyinishadi, ommaviy yig‘inlarni yoqtirishadi. Ko‘p gapirsalar ham, aqlli va sezgirdirlar. Ko‘pincha yaxshi natijalarga erishuv-chi ajoyib sportchi bo‘lib yetishadi. Hamma sohada ishlari yurishadi, ko‘zga tashlanib turishadi, boshqalar fikrini tez uqib olishadi. Tabiatan mustaqil feʼl-atvorga ega bo‘lib, maslahatlarga quloq solishmaydi. O‘zlariga ishonishadi, qadrlarini bilishadi. Shu yilda tug‘ilgan erkaklar ayollarga befarq bo‘lishmaydi. Muhabbat onlarida hamma narsani unutishadi. Xizmat vazifalarini ado etganda, boshqa hamma sohada bor kuch va ehtiroslarini kuchga solishga harakat qilishadi. Ishq-muhabbat yo‘lida hamma narsadan voz kechishlari mumkin. Shu bois boshlab qo‘ygan ishlarida muvaffaqiyatsizlikka uchraydi, agar bularni yengsa baxtli bo‘lishi mumkin. Oila qurgach, uyda doimo diqqat markazida bo‘lishadi. Ular ko‘zdan g‘oyib bo‘lishlari bilanoq, oilaning baxt-saodati puchga chiqadi. Baʼzilari oilani yoshlikdan tashlab ketishlari mumkin. His-tuyg‘ular sohasida ularning hayoti jo‘shqindir. Keksaygan chog‘larida tinch-xotirjam kun kechirishadi.\n😎 By: @$ulashgr",
'parse_mode' =>"html",
]);
}
if($text=="🐑Qo'y"){
bot ('SendMessage', [
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"🐑Qo‘y muchali — 1919, 1931, 1943, 1955, 1967, 1979, 1991, 2003, 2015, 2027,2039, 2051 yil

Ushbu yilda tug‘ilganlar nafis sanʼat sohibidirlar. Ularning qaddi-qomati kelishgan, istarasi issiq va tabiat shaydolaridir. Xulq-atvori yoqimli, gap-so‘zi, o‘zini tutishi oqilona, shunday bo‘lsada tabiatan injiq, hardamxayol bo‘lib, hamisha nimadandir zorlanib yashashadi. Odatda xudojo‘y bo‘lib, turli xayoliy va o‘ta tabiiy narsalarga qiziqishadi. Bular rahmdil va muhtojlarga yordam beruvchi yaxshi kishilardir. Ammo baham ko‘rmoqchi bo‘lgan narsalari o‘zlariga tegishli bo‘lmaydi. Ularda xususiy mol-mulkka hech qanday havas yo‘q. Hayot kechirishlari ko‘pincha omadlariga bog‘liq bo‘ladi. Javobgarlik hissi ularga begona, tashabbus ko‘rsatishni yomon ko‘rishadi. Ularda did va isteʼdod bor. Ammo rahbarlikni eplay olishmaydi. Bir paytning o‘zida texnik va artistlik mahorati qo‘shib borib olinadigan ishlarni qoyil qilib bajarishadi. Lekin hech qachon asosiy vazifani bajarishmaydi. Gaplari ko‘pincha poyma-poy bo‘lib, o‘z fikrlarini qiynalib tushuntirishadi, goh tez, goh sekin baʼzan duduqlanib gapirishadi. Hayotlari davomida ko‘plab ishq-muhabbat muammolariga duch kelishadi. Ulardan biri fojia bilan tugashi mumkin. Yetuklik davri yoshlik va keksayganlariga qaraganda yaxshi kechadi. Shuni esda tutish kerakki, moddiy jihatdan g‘am-tashvishi yo‘q, maslahatgo‘ylari bor bo‘lgan quling o‘rgilsin o‘tloqda. Qo‘yning omadi yurishadi.\n😎 By: @$ulashgr",
'parse_mode' =>"html",
]);
}

if($text == "🧠Psixologiya"){
    bot('SendMessage',[
        'chat_id'=>$cid,
        'reply_to_message_id'=>$mid,
        'text'=>"● Tanlang 👇",
        'parse_mode'=>"html",
        'reply_markup'=>$menu,
]);
}

if($text == "👈 Bosh menyu"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bosh menyuga qaytdik</b>",
	'parse_mode'=>"html",
	'reply_markup'=>$menu,
	]);
	}

if($tx == "♂️ Kun"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"Tugʻilgan kuningizni tanlang.",
	'reply_markup'=>json_encode([
	'resize_keyboard'=>true,
	'keyboard'=>[
	[['text'=>"1"],['text'=>"2"],['text'=>"3"],['text'=>"4"]],
	[['text'=>"5"],['text'=>"6"],['text'=>"7"],['text'=>"8"]],
	[['text'=>"9"],['text'=>"10"],['text'=>"11"],['text'=>"12"]],
	[['text'=>"13"],['text'=>"14"],['text'=>"15"],['text'=>"16"]],
	[['text'=>"17"],['text'=>"18"],['text'=>"19"],['text'=>"20"]],
	[['text'=>"21"],['text'=>"22"],['text'=>"23"],['text'=>"24"]],
	[['text'=>"25"],['text'=>"26"],['text'=>"27"],['text'=>"28"]],
	[['text'=>"29"],['text'=>"30"],['text'=>"31"]],
	[['text'=>"👈 Bosh menyu"]],
	]
	]),
	]);
	}
if($tx == "1"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bu kuni tugʻilganlarning xotirasi pastroq boʻlib, ayrim voqealarni unutib qoʻyadi. Turmush qurishda doimo baxti yurishavermaydi. Agar turmush oʻrtogi mahkam turmasa uyi buzilib ketsa ham parvo qilmaydi.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "2"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bu kuni tugʻilganlar koʻngliga yaqin odami bilan ruhan yaqinlashishga moyil boladi. Sevgiga aql bilan yondoshadilar. Oʻziga ruhan yaqinlar bilan turmush qurishni xohlaydilar.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "3"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bu kun tugʻilganlar oʻzlarining shiddatkorliklari bilan ajralib turadilar. Koʻngilxushlik jonu-dili. Nafsni qondirmaguncha tinchimaydilar. Doimo oʻzlarini boshqalardan bir pogʻona ustun qoʻyadilar.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "4"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bu kun tugʻilganlar boshqalar bilan munosabatda qiynalishadi, shuningdek ular bilan ham oldi-berdi qilish qiyin. Intim munosabatda juda sust. Tushkunlikka beriluvchan, oʻziga sodiq odamni qoʻllab turishga doim muhtoj va qizgʻanchiq boʻlishadi. Unaqalar bilan yashash uchun sabr-bardoshli boʻlish kerak.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "5"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Shu kuni tugʻilganlar pulni juda yaxshi koʻrishadi. Oʻzlariga bino qoʻygan boʻladilar. Oʻzlariga uncha qaramasalarda, pul topib boyish payida boʻladilar.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "6"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bu kunda tugʻilganlar hissiyotli, xayolparast, oʻz eʼtiqodlariga sodiq boʻladilar. Koʻpincha oʻz hissiyotlarini uygʻunlashtirib yuboradilar.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "7"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Shu kuni tugʻilganlar bilan ehtiyotkorroq boʻlish zarur. Chunki ularning fikri tez-tez oʻzgarib turadi. Bir joyda turolmaydilar, doim yaxshi sherik axtarib yuradilar, shuning uchun ham ikkinchi bor yostiqdoshlarini almashtirishga toʻgʻri keladi.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "8"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bu kunda tugʻilganlar hissiyotli, oʻz doʻstlariga sodiq boʻladilar. Lekin ularni koʻpincha eng ishonganlari ham sotadi. Ularni tushunish va sevish murakkab boʻlib, agar ular sevsalar qattiq sevadilar.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "9"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bu odamlar xohishni bayon qilishga ojiz boʻladilar. Toʻqqizinchida tugʻilganlar kamdan-kam sevib qoladilar, ammo sevsalar bir umrga vafodor boʻladilar. Ular bir marta xato qiladilar. Oʻzlariga mos kishilar bilan tez kirishib ketadilar.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "10"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bu kun juda yaxshi va baxtli kun. Shu kuni tugʻilganlar ham oʻziga oʻxshagan qobiliyatli sherik izlaydilar. Ular bilan kelishish oson.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "11"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bu kuni tugʻilganlarning koʻngli ochiq va sadoqatli boʻladilar. Sotqinlik va magʻlubiyatni koʻtara olmaydilar. Ular mustaqillikka intiladilar, lekin mustaqil yashashga qodir emaslar. Ularning hayoti doimo kurashdan iborat.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "12"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Ular bilan yashash oson, koʻngli ochiq, oʻzlariga oʻxshaganlarni izlab yuradilar, yumshoq xarakterli, ularga qattiq gapirib ish bitkazib boʻlmaydi. Ularga muhabbat,yumshoq soʻzlar bilan muomila qilib kop narsaga erishish mumkin.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "13"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Ular hissiyotida qiyinchiliklar bor. Bunaqa odamlar ichki tomondan doimo birortasini qoʻllashga muhtoj. Ular bilan doim birga yashash qiyin.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "14"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bu kun tugʻilganlarga sherik boʻlish uchun boy odam boʻlish kerak. Munosabati sovuq. Ularni sevib qolish ham mushkul, lekin oʻziga tortadigan ohangrabosi bor.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "15"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Oyning 15-da tugʻilganlar xayolparast, sal narsaga lovullab yonadi, shuncha tez oʻchadi. Yaxshi taʼminlangan puldor odamlar bilan tez chiqishib ketadi. Agar uni yostiqdoshi tushunsa oilasi mustahkam boʻladi</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "16"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bu kun tugʻilganlar kimgadir qattiq boglanib qolish xususiyatiga ega. Lekin koʻp kishi bilan koʻproq boʻlish ham joniga tegadi. Turmushni turli tomonlarini totib koʻrishga ishqiboz. Ishqiy munosabatda ehtirosga ega,lekin koʻngli boʻsh.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "17"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Xissiyoti kayfiyatiga qarab oʻzgarib turadi. Agar sherigi pand bersa, aloqani butunlay uzadi. Turmushi kamdan-kam buziladi.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "18"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Juda ehtirosli boʻlsalarda, oʻzlaridagi moyillikni aytishga uyaladi. Buning uchun oʻzlarini koyib yuradilar. Yumshoq muomilali, juda kam janjallashadi.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "19"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bu kuni tugʻilganlar oʻzimniki toʻgʻri deydigan, choʻrtkesar, boshqalar uning uchun xizmat qilishni xohlaydigan feʼlga ega. Biror masalani koʻpchilik bilan hal etishni istamaydi, yolgiz oʻzi hal qilishni xohlaydi.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "20"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bu kuni tugʻilganlar ruhlar dunyosi bilan yashaydi. Shuning uchun ham sevgan kishisi shunday boʻlishini xohlaydi.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "21"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bu kuni tugʻilganlar ham ruhan yaqinlikka moyil boladi. Ular juda beriluvchan boʻlishadi.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "22"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bu kuni tugʻilganlarning hissiyotlari kuchli emas. Agar sevib qolsalar bir umr vafodor boʻladilar. Qizgʻanchiq, koʻngli yarim kishilar. Arazchan, ularni doim qoʻllab turishi kerak.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "23"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Sherigiga oʻz tazyiqini oʻtkazishni yoqtiradigan, ehtirosli va unga boʻysunuvchan sherik topmoqchi. Agar shunday sherik topsa turmushi yaxshi boʻladi.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "24"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Jismonan zaif, orzular dunyosida yashaydi. Ehtiros bilan sevadi, har xil ish bajarishni yaxshi koʻradi.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "25"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Shu kuni tugʻilganlar koʻproq moddiy tomondan taʼminlangan odamlar bilan birga birga boʻlishni yoqtiradilar.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "26"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Juda sezgir boʻladilar, ruhan yaqinlikka muhtoj, sevgan kishilari uchun qurbon boʻlishga ham tayyor koʻngilchangligidan foydalanib turishadi. Lekin qaʼtiyatli</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "27"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Oʻzgaruvchan, pulga yoki narsaga och boʻlganligi uchun ham ogʻmachi, oʻziga oʻxshaganlarni yaxshi koʻradi, koʻp kishi bilan kelishib ketadi, aqlli, kuchli xarakterga ega.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "28"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Chin yurakdan sherigiga sadoqatli, kamtar, ruhan yaqinlikka moyil, yumshoq, sherigi bilan kelishmasa voz kechishi oson. Ular bilan turmush qursa baxtli bola oladilar.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "29"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Bu kuni tugʻilganlar oʻziga yoqqanlarni maqtanishni xush koʻradilar. Uni baʼzida kimdir yoʻnaltirib turish kerak. Bu kuni tugʻilganlar oʻzgaruvchan boʻladilar.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "30"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Ular oʻz hukmini oʻtkazishni yaxshi koʻradilar. Shuning uchun ularga yumshoq soʻz, yon beruvchi sherik zarur boladi. Oʻziga yoqqan narsani orqasidan quvib yuradi va unga erishmaguncha qoʻymaydi, sherigi uning yoʻliga qanday yurganini ham sezmay qoladi. Oʻziga boʻysunuvchilar bilan aloqada boʻlishni koʻproq yoqtiradilar.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "31"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Sadoqatli va koʻngli toza, sevgiga sodiq boʻladilar. Ular juda jahldor va injiq boʻlishlari ham mumkin. Xarakterlari juda ogʻir, bunaqa odamlarni koʻnliga qarab yashaydigan odamlargina baxtli qila oladilar.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "🧾 Oy"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"Tugʻilgan oyingizni tanlang.",
	'reply_markup'=>json_encode([
	'resize_keyboard'=>true,
	'keyboard'=>[
	[['text'=>"Yanvar"],['text'=>"Fevral"],['text'=>"Mart"]],
	[['text'=>"Aprel"],['text'=>"May"],['text'=>"Iyun"]],
	[['text'=>"Iyul"],['text'=>"Avgust"],['text'=>"Sentabr"]],
	[['text'=>"Oktabr"],['text'=>"Noyabr"],['text'=>"Dekabr"]],
	[['text'=>"👈 Bosh menyu"]],
	]
	]),
	]);
	}
if($tx == "Yanvar"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Yanvar.Shu oyda tugʻilgan boʻlsangiz, demak u muloyim va juda taʼsirchan. Doʻst-birodalardan yordamini ayashmaydi. Koʻngilsizliklardan toʻgʻri xulosa chiqarishga harakat qilishsa, omad qushi ularni tark etmaydi. Biroz sabrsizliklari sabab munosabatlarda tushunmovchilik kuzatilishi mumkin.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "Fevral"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Fevral.Oʻziga ishongan, uyim-joyim deydigan, zakovatli erkaklar aynan shu oyda tugʻilarkan. Ayriliqdan qoʻrqishadi. Doim oila davrasiga shoshishadi. Ular uchun eng muhimi, oilaviy baxt. Bitta kamchiliklari kurashuvchanmas. Maqsadlari yoʻlida kichik muammo sabab ham hammasiga qoʻl siltab ketishadi.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "Mart"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Mart.Bahorning ilk oyida tugʻilgan erkaklar sogʻlom fikrlaydigan boʻlisharkan. Shu bilan birga, juda tejamkor ham. Pullarini tiyin-tiyinlab yiqqanlari uchun ham katta rejalarni bemalol amalga oshirishadi. Salbiy tomonlari – muammoli vaziyat tugʻilganda quyon boʻlishga usta.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "Aprel"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Aprel.Katta boʻlsa-da, bolaligini qoʻymagan erkaklar tadbirkor va gapga toʻn kiydiradiganlardan. Aynan shu xususiyatlari sabab ular atrofdagilarni oʻz soʻziga ishontira olishadi va pul borasida omadlari chopadi. Maʼsuliyatli boʻlishsa, hayotda koʻp narsaga erisha olishardi.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "May"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>May.Vahimakashligini hisobga olmasak, aqlli va topqirligi taxsinga loyiq. Xotirjamlik ular uchun juda muhim. Shuning uchun shovqin-suronga yoqlar. Hayotlari bir maromda kechishini istashadi. Oʻzgarishlardan choʻchishadi.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "Iyun"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Iyun.Mazkur oyda tavallud topgan erkaklar barchaga birdek yaxshilik istashadi, qoʻldan kelgancha atrofdagilarga yordam qilishadi. Bu oyda tugʻilganlar bilan taqdiringizni bogʻlasangiz, hayotingiz farovon kechadi. Chunki ular har qanday vaziyatda ham oltin ortalikni topa olishadi. Salbiy jihatlari, salomataliklariga befarqligi.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "Iyul"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Iyul.Favqulodda iqtidor egalari ayni shu oyda dunyoga kelishar ekan. Biroz xayolparatsliklari ham shundan. Ular mashhurlikka va boylikka intilishadi. Agar maqsadlari sari tinmay harakat qilishsa, erishishadi ham. Faqat uni doim olgʻa undab turishingiz kerak.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "Avgust"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Avgust.Erkinlikni xush koʻrishadi. Oʻziga xon – koʻlankasi maydon, boʻlib yurishni istaydi doim. Shu sabab oʻsmirligi ota-onalar bilan muammolar kuzatiladi. Omadlari chopishi yanada oʻziga boʻlgan ishonchni oshiradi.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "Sentabr"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Sentabr.Kuzning ilk oyida tugʻilgan erkaklarning ham taʼqiqlarga xushi yoʻq.Xolis va ezgulik istovchi boʻlishadi. Manfaat koʻzlamaydigan doʻstdir ular. Faqat birovlarning fikri bilan ish tutishi yaxshimas.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "Oktabr"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Oktabr.Oilasining, yaqinlarining tashvishi bilan yonib-kuyadiganlar. Ishonuvchanliklar baʼzida pand berib qoladi. Tuygʻulariga quloq tutishadi. Vafodorliklari esa taxsinga loyiq.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "Noyabr"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Noyabr.Ushbu oy vakillari dono, hajviyaga usta va ishning koʻzini biladigan boʻlishadi. Karyera pogonalarining choʻqqisini zabt etishadi. Chunki ular maʼsuliyatli va mehnatkash. Birovlarning manfaatini deb, oʻzining imkoniyatlarini cheklashlari zarariga ishlaydi</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "Dekabr"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Dekabr.Kezi kelganda, juda qattiqqoʻl. Ilm qilishga moyil boʻlishadi. Notanishlar bilan tez til topishishadi. Karyera borasida ham oshigʻi olchi, faqat shuhratga berilib, manmanlik qilishmasa, bas. Jahli chiqqanda, olovga yogʻ sepmay, jim turishingiz shart</b>",
	'parse_mode'=>"html",
	]);
	}
	
if($tx == "🌅 Fasl"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"Qaysi faslda tugʻilgansiz?",
	'reply_markup'=>json_encode([
	'resize_keyboard'=>true,
	'keyboard'=>[
	[['text'=>"🌄 Bahor"],['text'=>"🏖️ Yoz"]],
	[['text'=>"🗻 Kuz"],['text'=>"🌨️ Qish"]],
	[['text'=>"👈 Bosh menyu"]],
	]
	]),
	]);
	}
if($tx == "🌄 Bahor"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>BAHOR 🌸
Bahor oshuftalari juda quvnoq va hayotga chanqoq insonlardir. Xushchaqchaqligi va hazilkashligi sabab doʻstlarining hamisha ardogʻida yuradilar. Hayotiy shiorlari: buncha goʻzal bu olam, bir qara! Jamoaning joni boʻlish bilan birga, turli hiyla-nayranglarni uyushtirishga ham usta. Bir joyda oʻtirishlari qiyin, sayohat jonu dili. Tez oshiq boʻlib qoladilar, ammo ayriliqlarni hech qanday gʻazabu-nafratsiz, yengil oʻtkazadilar. Ularni sodiq doʻst sifatida qabul qilmaslik kerak, chunki munosabatlari vaziyat taqozosiga koʻra oʻzgarib turadi. Istalgan daqiqada umuman koʻzdan gʻoyib boʻlib, sizni unutib yuborishlari mumkin. Birovga bogʻlanib qolish ular uchun qadriyat emas. Vujudida bir vaqtning oʻzida extiros, xudbinlik, romantika, talabchanlik va begʻamlik joʻsh urgan bu insonlar vaʼda berishga, ayniqsa, uni bajarmaslikka usta. Lekin ular bilan zerikmaysiz.</b>",
	'parse_mode'=>"html",
	]);
	}
if($tx == "🏖️ Yoz"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"YOZ 🌻
Bu faslni yaxshi koʻradiganlar yetakchilik, ilgʻorlik sifatlariga ega. Oʻzlari yonib, atrofdagilarni ham yondirib yurishadi. Ular bilan muloqot juda qiziqarli kechadi. Hech qachon tushkunlikka tushmaydilar va hamisha nekbin kayfiyatda yuradilar. Bunday kimsalar har doim yangidan-yangi gʻoyalar oʻylab topib, amalga oshiradi. Yoz fasli ishtiyoqmandlarining ishdagi oʻsishi ham tez suratda boʻlib, yuqori martabalarga erishadilar, yaxshi rahbarlik sifatlari bilan ajralib turishadi. Hayotiy shiorlari: qaʼtiyat va mehnat. Ayni paytda yetarli darajada murosasoz boʻlib, zarur oʻrinda yon berishni ham bilishadi. Ularning shaxsiy hayotlari ham havas qilsa arzigulik. Chunki aqlni yoʻqotar darajada sevish va juftlariga bir umr sodiq qolishni biladilar. Atrofdagilarning kamchiliklariga nisbatan anchayin sabrli va oʻzlariga nisbatan talabchan bolgan bunday insonlardan yaxshi doʻst chiqadi. Chunki doʻstlarini shodlikda ham, gʻamda ham yolgʻiz qoldirmaydilar. Birgina kamchiliklari bor: haddan ortiq arazchi boʻlganlari holda kechimli emas.",
	'parse_mode'=>"html",
	]);
	}
if($tx == "🗻 Kuz"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"KUZ 🍁
Kuzni sevadiganlar tinchlik, yolgʻizlik va osoyishtalikni xush koʻradi. Koʻpchilikni sevmaganlari holda odamlar orasida oʻzlarini noqulay his etmaydilar ham. Shunchaki jamoaning ular uchun ahamiyati yoq. Hayotiy shiori: meni tinch qoʻying! Kayfiyatlari juda beqaror: bir qarasangiz, xandon otib yuradi, bir qarasangiz, hech qanday sababsiz xomrayib oladi. Xuddi kuz havosiga oʻxshab. Begonalarning nekbinligiyu zafarlari koʻpincha gʻashlariga tegadi. Biroq kuzni yaxshi koʻradigan odamlar juda istedodli boʻlishadi. Tasviriy sanʼat, sheʼriyat va nasrda katta muvaffaqiyatlarga erishishlari mumkin. Fikrlashlari ham boshqalardan farq qiladi. Muhabbatda juda vafodor: faqat bir insonni sevib oʻtadilar. Bir bora va butun umrga! Agar muhabbatiga yetisha olmasa oʻlguncha azoblanadi va bu azob ularga ilhom manbai boʻlib qoladi. Ular tabiat va jonzotlar bilan muloqot chogʻidagina oʻzlarini topadilar. Biroq muhabbatiga javob berib, sevib ardoqlaydigan insonni uchratsalar, haqiqiy oilaparvarga aylanadi.",
	'parse_mode'=>"html",
	]);
	}
if($tx == "🌨️ Qish"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"QISH ❄️
Bu faslni sevadiganlar, odatda, oʻziga ishongan va mustaqil insonlardir. Hayotiy shiorlari: faqat oʻzingga ishon! Katta davralarni xush koʻrishmaydi. Doʻstu tanishlari juda oz. Ammo shu ozgina odamlarga qattiq ishonishadi. Ishonmasa, ularni yaqin yoʻlatmagan boʻlishardi. Juda qatʼiyatli bu kimsalar oʻz rejalarini birovga oshkor qilmay, yolgʻiz amalga oshirish yoki hayot oqimini maqsadlariga boʻysundirishni biladilar. Qishni yaxshi koʻradigan insonlar kamgap boʻlishadi. Soʻrasangiz, javob beradilar, ammo oʻzlari hech qachon birinchi boʻlib gap otmaydilar. Pul ishlab topishni bilishadi, qulaylik va farovonlikni qadrlashadi. Oʻzlariga qadrli insonlar uchun koʻp narsadan voz kechishlari mumkin. Kamchiliklari: xasislik va pismiqlik. Shuningdek, bunday insonlar kechirishni bilmaydi.",
	'parse_mode'=>"html",
	]);
	}
	
function kurs(){
       $response = "";
       $xml = file_get_contents("http://cbu.uz/uzc/arkhiv-kursov-valyut/xml/");
       $m = new SimpleXMLElement($xml);
       foreach ($m as $val) {
           if($val->Ccy == 'USD'){
               $response .= "1 USD - " . $val->Rate . " som\n\n";
           }
           if($val->Ccy == 'AED'){
               $response .= "1 AED - " . $val->Rate . " som\n";
           }
           if($val->Ccy == 'AFN'){
               $response .= "1 AFN - " . $val->Rate . " som\n";
           }
           if($val->Ccy == 'AMD'){
               $response .= "1 AMD - " . $val->Rate . " som\n";
           }
           if($val->Ccy == 'ARS'){
               $response .= "1 ARS - " . $val->Rate . " som\n";
           }
           if($val->Ccy == 'AUD'){
               $response .= "1 AUD - " . $val->Rate . " som\n";
           }
           if($val->Ccy == 'AZN'){
               $response .= "1 AZN - " . $val->Rate . " som\n";
           }
           if($val->Ccy == 'BDT'){
               $response .= "1 BDT - " . $val->Rate . " som\n";
           }
           if($val->Ccy == 'BGN'){
               $response .= "1 BGN - " . $val->Rate . " som\n";
           }
           if($val->Ccy == 'BDH'){
               $response .= "1 BDH - " . $val->Rate . " som\n";
           }
           if($val->Ccy == 'BND'){
               $response .= "1 BND - " . $val->Rate . " som\n";
           }
           if($val->Ccy == 'BRL'){
               $response .= "1 BRL - " . $val->Rate . " som\n";
           }
           if($val->Ccy == 'BYN'){
               $response .= "1 BYN - " . $val->Rate . " som\n";
           }
           if($val->Ccy == 'ZAR'){
               $response .= "Songgi Yangilanishlar: " . $val->date."\n";
           }
           if($val->Ccy == 'JPY'){
               $response .= "1 JPY - " . $val->Rate . " som\n";
           }  if($val->Ccy == 'RUB'){
               $response .= "1 RUB - " . $val->Rate . " som\n";
           }
       }
      return $response;
   }
$soat = date('H:i:s',strtotime('4 hour'));
   if($text  == "💱Valyuta kursi"){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>kurs()."\nHozir soat⌚: $soat",
 'parse_mode'=>"html",
	]);
}
if($text =="📁Files Edit"){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/SoatSoz_Channel/115",
'caption'=>"Faylni edit qilish uchun rasmni ko'ring",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
        'resize_keyboard'=>true,
			'keyboard'=>[
				[['text'=>"🔙 ORQAGA"]],
			]
		]),
	]);
}
$sreplyd = $message->reply_to_message->document;
$doc=$message->document;
$doc=$message->document;
$doc_id=$sreplyd->file_id;       
 if(isset($sreplyd)){
$url = json_decode(file_get_contents('https://api.telegram.org/bot'.API_KEY.'/getFile?file_id='.$doc_id),true);
$path=$url['result']['file_path'];
$file = 'https://api.telegram.org/file/bot'.API_KEY.'/'.$path;
$type = strtolower(strrchr($file,'.')); 
$type=str_replace('.','',$type);
$okey = file_put_contents("$text.$type",file_get_contents($file));
if($okey){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"*👌Tayyor*",
'parse_mode'=>"markdown",
]);  
bot('sendDocument',[
'chat_id'=>$cid,          
'document'=>new CURLFile("$text.$type"),
'thumb'=>$fileid,
'caption'=>"😎 By: @$ulashgr",
]);
del("$text.$type");
}
}

if($text=="🎄 Yangi Yil"){   
$kun1 = date('z ',strtotime('4 hour')); 
$a = 364;
$c2 = $a-$kun1;
$d = date('L ',strtotime('4 hour'));
$b = $c2+$d;
$f = $b+81;
$e = $b+240;
$kun2 = date('H ',strtotime('4 hour')); 
$a2 = 23;
$b2 = $a2-$kun2;
$kun3 = date('i ',strtotime('4 hour')); 
$a3 = 59;
$b3 = $a3-$kun3;
$kun4 = date('s ',strtotime('4 hour')); 
$a4 = 60;
$b4 = $a4-$kun4;
  bot('SendMessage',[   
   'chat_id'=>$cid,
'reply_to_message_id'=>$mid,  
   'text'=>"😃 Urra!\n🎄Yangi yilga
├📆 *$b* Kun 
├⏰ *$b2* Soat 
├⌛ *$b3* Minut 
└⏱ *$b4* Sekund Qoldi\n🎅Kirib Kelayotgan Yangi yil Bilan!\n😎 By: @$ulashgr\n\n📆: $sana | ⏰: $soat",
'parse_mode'=>"markdown", 
]);   
}

if($text=="❤ Like Bot"){
  bot('SendMessage',[
   'chat_id'=>$cid,
   'text'=>"👋Salom <b>$fname</b>\nBu bot kanallardagi postlaringizga like tugmasini qo'yib beradi. Buning uchun botni kanalingizga qo'shib administratorlik huquqlarini berib qo'yishingiz kerak!
<b>@Likeee_UzBot - 3.0 Versiyada Ishga Tushdi</b>
<b>#comment</b> va so'z - Har bir postingizga #comment so'zidan keyingi yozgan so'zingiz qo'shiladi
<b>#text</b> - #comment ga yozlilgan matningiz📝
<b>#clear</b> - #comment matnini o'chirib yuborish🚀

<b><i>⚠Botni Kanalga Qo'shgach 📡Kanalingizga /start Deb Yozing Va Bot Kanalingizda Ishga Tushadi</i></b>
<b>📡Yuqorida keltirilgan buyruqlar faqat kanallarda ishlaydi! 

🔰Dasturchi: <a href = 'tg://user?id=1799278698'>Sharobboyev Oybek</a></b>",
   'parse_mode'=>"html",
  ]);
}

if($text == "🅰️Harflarga Videolar🅱️"){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>'https://t.me/HarflargaVideo_Bot',
'caption'=>"🕋Harflarga video izlash uchun Ismingizni bosh harfini yuboring!",
'parse_mode'=>"html",
'reply_markup'=> $harfgavideo,
     ]);
}
if($text == "A" or $text == "a"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/2",
      'caption'=>"✊Ismingizni bosh A harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "B" or $text == "b"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/3",
      'caption'=>"✊Ismingizni bosh B harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "D" or $text == "d"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/4",
      'caption'=>"✊Ismingizni bosh D harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "E" or $text == "e"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/5",
      'caption'=>"✊Ismingizni bosh E harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "F" or $text == "f"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/8",
      'caption'=>"✊Ismingizni bosh F harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "G" or $text == "g"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/9",
      'caption'=>"✊Ismingizni bosh G harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "H" or $text == "h"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/10",
      'caption'=>"✊Ismingizni bosh H harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "I" or $text == "i"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/11",
      'caption'=>"✊Ismingizni bosh I harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "J" or $text == "j"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/12",
      'caption'=>"✊Ismingizni bosh J harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "K" or $text == "k"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/13",
      'caption'=>"✊Ismingizni bosh K harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}


if($text == "L" or $text == "l"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/14",
      'caption'=>"✊Ismingizni bosh L harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "M" or $text == "m"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/15",
      'caption'=>"✊Ismingizni bosh M harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "N" or $text == "n"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/16",
      'caption'=>"✊Ismingizni bosh N harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "O" or $text == "o"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/17",
      'caption'=>"✊Ismingizni bosh O harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "P" or $text == "p"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/19",
      'caption'=>"✊Ismingizni bosh P harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "Q" or $text == "q"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/20",
      'caption'=>"✊Ismingizni bosh Q harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}


if($text == "R" or $text == "r"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/21",
      'caption'=>"✊Ismingizni bosh R harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "S" or $text == "s"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/22",
      'caption'=>"✊Ismingizni bosh S harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "T" or $text == "t"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/23",
      'caption'=>"✊Ismingizni bosh T harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "U" or $text == "u"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/18",
      'caption'=>"✊Ismingizni bosh U harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "V" or $text == "v"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/24",
      'caption'=>"✊Ismingizni bosh V harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "X" or $text == "x"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/25",
      'caption'=>"✊Ismingizni bosh X harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "Y" or $text == "y"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/27",
      'caption'=>"✊Ismingizni bosh Y harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "Z" or $text == "z"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/26",
      'caption'=>"✊Ismingizni bosh Z harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "Sh" or $text == "sh"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/32",
      'caption'=>"✊Ismingizni bosh Sh harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "Ch" or $text == "ch"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>😎Videoni qidiryapman....</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
       bot('sendvideo',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'video'=>"https://t.me/hVidBot/31",
      'caption'=>"✊Ismingizni bosh Ch harfiga video tayyor!

✅Tayyorladi: @$ulashgr
"
    ]);
}

if($text == "TOSH ✊ QAYCHI ✌ QOG'OZ 📃"){
    bot('SendMessage',[
        'chat_id'=>$cid,
        'reply_to_message_id'=>$mid,
        'text'=>"● Assalomu Alaykum $fname\n● Bu menyuda siz <i>◀ TOSH QAYCHI QOG'OZ ▶</i> õyinini õynaysiz\n----------------------------------\n$soat  |  $sana\n=====================\n● Boshlash uchun bosing👇",
        'parse_mode'=>"html",
        'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard' => [
[['text'=>"TOSH ✊"],['text'=>"QAYCHI ✌"],['text'=>"QOG'OZ 📃"]],
[['text'=>"🔙 ORQAGA"]],
]
])
]);
}


if($text=="TOSH ✊"){
$ismlar = ['😝MEN YUTTIM SIZ YUTQAZDIZ','😊DURRANG BOLDI','😭SIZ YUTDIZ'];
$_ism = array_rand($ismlar,1);
$ism = $ismlar[$_ism];
bot('SendMessage',[
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"$ism",
]);
} 

if($text=="QAYCHI ✌"){
$ismlar = ['😝MEN YUTTIM SIZ YUTQAZDIZ','😊DURRANG BOLDI','😭SIZ YUTDIZ'];
$_ism = array_rand($ismlar,1);
$ism = $ismlar[$_ism];
bot('SendMessage',[
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"$ism",
]);
} 

if($text=="QOG'OZ 📃"){
$ismlar = ['😝MEN YUTTIM SIZ YUTQAZDIZ','😊DURRANG BO`LDI','😭SIZ YUTDIZ'];
$_ism = array_rand($ismlar,1);
$ism = $ismlar[$_ism];
bot('SendMessage',[
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"$ism",
]);
} 


if($text == "🌏Yangiliklar"){
    bot('SendMessage',[
        'chat_id'=>$cid,
        'reply_to_message_id'=>$mid,
        'text'=>"● Assalomu Alaykum $fname\n● Bu menyuda siz <i>🆕 Yangiliklar</i>dan xabardor bo'lasiz!\n----------------------------------\n$soat  |  $sana\n=====================\n● Tanlang 👇",
        'parse_mode'=>"html",
        'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard' => [
[['text'=>"⚽ Fudbol Yangiliklari"]],
[['text'=>"🔵 Daryo.uz Yangiliklari"]],
[['text'=>"🔙 ORQAGA"]],
]
])
]);
}

if($text=="⚽ Fudbol Yangiliklari"){
	bot('sendChatAction',['chat_id'=>$cid,
 'action'=>"typing"]);
$url = "https://m.stadion.uz/news/rss";
$rss = simplexml_load_file($url);
foreach ($rss->channel->item as $item) {
$titfud = $item->title;
$lifud = $item->link;
}  
bot ('SendMessage', [
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"🆕Dunyodagi eng sõngi fudbol yangiliklari:\n=====================\n📝 [$titfud]($lifud)\n=====================\n$sana | $soat\nVaqtiga ko'ra!\n😎 By: @$ulashgr",
'parse_mode' =>"markdown",
]);
}
if($text=="🔵 Daryo.uz Yangiliklari"){
	bot('sendChatAction',['chat_id'=>$cid,
 'action'=>"typing"]);
bot('SendMessage',[
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"🆕  Dunyodagi eng sõngi yangiliklar:\n=====================\n📝 [$line]($link)\n=====================\nℹ️ $sana\n⏱ $soat vaqtiga kõra!",
'parse_mode'=>"markdown",
]);
}

if($text == "♻Yangilash"){
bot('SendMessage',[
 'chat_id'=>$cid,
 'text'=>"
 <b>Yuklanmoqda... ⚡</b>",
 'parse_mode'=>"html"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'○○○○○○○○○○ 0%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'●○○○○○○○○○ 10%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●○○○○○○○○ 20%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●○○○○○○○ 30%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●○○○○○○ 40%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●○○○○○ 50%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●○○○○ 60%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●○○○ 70%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●○○ 80%'
]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●○ 90%'
 ]);
 sleep(0.5);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'●●●●●●●●●●100%'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.5);
    bot('SendMessage',[
      'chat_id'=>$cid,
'text'=>"● Botimiz yangilandi ✔\n● Qayta /start ni bosing!\n😎 By: @$ulashgr",
'reply_markup'=>json_encode([
'remove_keyboard'=>true,
])
]);
}

if($text == "🤖BOT YASASH XIZMATI🤖"){
bot('SendMessage',[
    'chat_id'=>$cid,
    'text'=>"<b>ASSALOMU ALAYKUM BOTIMIZ AZOSI ✌️😎
BOTIMIZDAN KOP FOYDALANGAN BOLSANGIZ XURSAND MAN 👍🤓
XUDDI SHUNDAY BOTINGIZ BO'LISHINI XOXLAR EDINGIZ TOGRIMI..? 🤔
BIZ SIZGA BUNDAY BOT EMAS ☝️😁
LEKIN SHUNI VAZIFASINI BAJARADIGAN BOTLAR 🤟😝
YASAB BERAMIZ ALBATTA XIZMAT KOʻRSATISH PULLI..! 😜

⭐ TOʻLOVLAR FAQAT ⭐

💳 CLICK 💳
💵 PAYNET 💵
💸 UZMOBILE PEREVOD 💸
🔔 UZMOBILE (GB) 🔔
💸 UCELL PEREVOD 💸
🔔 UCELL (GB) 🔔

ORQALI AMALGA OSHIRILADI ☝️😀

LICHKAMGA O'TIB AKA SAVOP UCHUN 👈😠
DEGAN GAPLAR BILAN VAQTIMNI OLMANG ☝️😡

🤖 BOTLAR MENYUSI 🤖

1) GURUH NAZORATCHI BOT 👮
2) MAJBUR BOT 🤓
3) REFERAL YIGʻIB KANALGA FAOL AʼZOLAR YIGʻUVCHI BOT 🤑
4) OB-HAVO BOT 
5) MULTIPHOTO BOT 👻
6) LIKE SHARE BOT ♻️
7) MP3 LARGA (@) NI QOʻYIB BERADIGAN BOT 🎵
8) USA NOMER OLUVCHI (REFERAL) BOT 🇺🇸
9) MEMBERSGRAM (FAOL OBUNACHI) YIG'UVCHI BOT 👥
10) ZAKASNOY BOT (100,000 sᴏ'ᴍ) 👈☺️

TURLI XIL BOTLARNI YASAB BERAMAN ☝️😉
SIZ XOXLAGAN VA XOXLAGAN TOʻLOVLARDA AMALGA OSHIRILADI 🤝

FURSATNI BOY BERMANG ☝️😀
XOZIROQ ZAKAS BERING 👈😄

LICHKAM 👇😎
@KomilovOffical </b>",
'parse_mode'=>"html",
	]);
}