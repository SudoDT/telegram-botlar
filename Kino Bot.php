<?php
ob_start();
error_reporting(0);
date_Default_timezone_set('Asia/Tashkent');

// @iTDevo

define('YaxshiDasturchi',"API_TOKEN");
$iTDevo = "ADMIN_ID";
$admins = file_get_contents("admin/admins.txt");
$admin = explode("\n", $admins);
array_push($admin,$iTDevo);
$user = file_get_contents("admin/user.txt");
$api = file_get_contents("admin/api.txt");
$bot = bot('getme',['bot'])->result->username;
$soat = date('H:i');
$clock = date('H:i:s');
$sana = date("d.m.Y");

function getAdmin($chat){
$url = "https://api.telegram.org/bot".YaxshiDasturchi."/getChatAdministrators?chat_id=@".$chat;
$result = file_get_contents($url);
$result = json_decode ($result);
return $result->ok;
}

function deleteFolder($path){
if(is_dir($path) === true){
$files = array_diff(scandir($path), array('.', '..'));
foreach ($files as $file)
deleteFolder(realpath($path) . '/' . $file);
return rmdir($path);
}else if (is_file($path) === true)
return unlink($path);
return false;
}

function joinchat($id){
global $mid;
$array = array("inline_keyboard");
$get = file_get_contents("admin/kanal.txt");
$ex = explode("\n",$get);
if($get == null){
return true;
	}else{
for($i=0;$i<=count($ex) -1;$i++){
$url = explode("\n",$get)[$i]; 
$a = json_decode(file_get_contents("https://api.telegram.org/bot".YaxshiDasturchi."/getchat?chat_id=$url"));
$name = $a->result->title;
     $ret = bot("getChatMember",[
         "chat_id"=>"$url",
         "user_id"=>$id,
         ]);
$stat = $ret->result->status;
         if((($stat=="creator" or $stat=="administrator" or $stat=="member"))){
      $array['inline_keyboard']["$i"][0]['text'] = "✅ ". $name;
      $array['inline_keyboard']["$i"][0]['url'] = "https://t.me/".str_replace('@','',$url);
         }else{
  $array['inline_keyboard']["$i"][0]['text'] = "❌ ". $name;
      $array['inline_keyboard']["$i"][0]['url'] = "https://t.me/".str_replace('@','',$url);
$uns = true;
}
}
$array['inline_keyboard']["$i"][0]['text'] = "🔄 Tekshirish";
$array['inline_keyboard']["$i"][0]['callback_data'] = "result";
if($uns == true){
     bot('sendMessage',[
         'chat_id'=>$id,
         'text'=>"⛔️ <b>Botdan to'liq foydalanish uchun</b> quyidagi kanallarga obuna bo'ling:",
'parse_mode'=>html,
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode($array),
]);  
exit();
return false;
}else{
return true;
}
}
}

function bot($method,$datas=[]){
	$url = "https://api.telegram.org/bot".YaxshiDasturchi."/".$method;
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

$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$cid = $message->chat->id;
$name = $message->chat->first_name;
$step = file_get_contents("step/$cid.step");
$mid = $message->message_id;
$text = $message->text;
$data = $update->callback_query->data;
$qid = $update->callback_query->id;
$id = $update->inline_query->id;
$query = $update->inline_query->query;
$query_id = $update->inline_query->from->id;
$cid2 = $update->callback_query->message->chat->id;
$mid2 = $update->callback_query->message->message_id;
$saved = file_get_contents("step/iTDevo.txt");
$kanal = file_get_contents("admin/kanal.txt");
$step = file_get_contents("step/$cid.step");
$kinobaza = file_get_contents("kinolar/royxat.txt");
$kinosoni = file_get_contents("kinolar/soni.txt");
$kinokey = file_get_contents("kinolar/key.txt");

if(file_get_contents("tugma/key1.txt")){
	}else{
		if(file_put_contents("tugma/key1.txt",'🧛 Wednesday Filmi'));
	}
if(file_get_contents("tugma/key2.txt")){
	}else{
		if(file_put_contents("tugma/key2.txt","📨 Bogʻlanish"));
	}
if(file_get_contents("tugma/key3.txt")){
	}else{
		if(file_put_contents("tugma/key3.txt",'💡 Reklama berish'));
	}
$tugma1 = file_get_contents("tugma/key1.txt");
$tugma2 = file_get_contents("tugma/key2.txt");
$tugma3 = file_get_contents("tugma/key3.txt");

mkdir("step");
mkdir("tugma");
mkdir("admin");
mkdir("kinolar");

//// @ITDevo

$panel = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"📢 Kanallarni sozlash"]],
[['text'=>"📊 Statistika"],['text'=>"✉ Xabar Yuborish"]],
[['text'=>"🎥 Kino qoʻshish ➕"]],
[['text'=>"📋 Adminlar"],['text'=>"◀️ Orqaga"]]
]
]);

$adPanel = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"📢 Kanallarni sozlash"]],
[['text'=>"📊 Statistika"],['text'=>"✉ Xabar Yuborish"]],
[['text'=>"🎥 Kino qoʻshish ➕"]],
[['text'=>"📋 Adminlar"],['text'=>"◀️ Orqaga"]]
]
]);


$botPanel = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"$tugma1"]],
[['text'=>"$tugma2"],['text'=>"$tugma3"]],
]
]);

$adPanel = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"$tugma1"]],
[['text'=>"$tugma2"],['text'=>"$tugma3"]],
]
]);

$cinema = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"1️⃣ - Qism"]],
[['text'=>"2️⃣ - Qism"]],
[['text'=>"3️⃣ - Qism"]],
[['text'=>"4️⃣ - Qism"]],
[['text'=>"5️⃣ - qism"]],
[['text'=>"◀️ Orqaga"]]
]
]);

$back = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]
]);

$boshqarish = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqarish"]],
]
]);

if(in_array($cid,$admin)){
$asosiy = $adPanel;
}
if(in_array($cid,$admin)){
}else{
$asosiy = $botPanel;
}

if(in_array($cid2,$admin)){
$asosiy = $adPanel;
}
if(in_array($cid2,$admin)){
}else{
$asosiy = $botPanel;
}

if(isset($message)){
$get = file_get_contents("azo.dat");
if(mb_stripos($get,$cid)==false){
file_put_contents("azo.dat", "$get\n$cid");
$baza = file_get_contents("azo.dat");
$barchasi = substr_count($baza,"\n");
bot('sendMessage',[
'chat_id'=>$iTDevo,
'text'=>"👤 Yangi aʼzo [ $barchasi ] \n💡 $cid > $name</a>",
'parse_mode'=>"html"
]);
}}

if($text == "/start"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'message_id'=>$mid,
	'text'=>"🍿 Assalomu alaykum $name \n👤 Asosiy menudasiz",
	'parse_mode'=>'html',
	'reply_markup'=>$asosiy,
	]);
}

if (preg_match("/$text/i",$kinobaza)){
$kinobazalink = explode("$text"."+","$kinobaza");
$kinobazalink2 = $kinobazalink[1];
	
	bot('SendVideo',[
'chat_id'=>$cid,
'replay_to_message_id'=>$mid,
'video'=>"$kinobazalink2",
'caption'=>"$text
@$bot • Biz bilan Kino topish oson! ",
'parse_mode'=>"html",
]);
}


if($text == "/start Cinema" or $text == "/start=Cinema" and joinchat($cid)=="true"){
$ids = explode("\n",$kinobaza);
$soni = substr_count($kinobaza,"\n");
foreach($ids as $id){
    $kinomatn = explode("+",$id);
$id2 = $kinomatn[0];
$keyboards[]=["text"=>"$id2"];
}
$keyboards[]=["text"=>"◀️ Orqaga"];
$keyboard2=array_chunk($keyboards, 1);
$keyboard=json_encode([
'resize_keyboard'=>true,
'keyboard'=>$keyboard2,
]);

	bot('sendMessage',[
	'chat_id'=>$cid,
	'message_id'=>$mid,
	'text'=>"👇 Quyidagi kinolardan birini tanlang",
	'parse_mode'=>"html",
	'reply_markup'=>$keyboard,
	]);
}

if($text == "$tugma1" and joinchat($cid)=="true"){
$ids = explode("\n",$kinobaza);
$soni = substr_count($kinobaza,"\n");
foreach($ids as $id){
    $kinomatn = explode("+",$id);
$id2 = $kinomatn[0];
$keyboards[]=["text"=>"$id2"];
}
$keyboards[]=["text"=>"◀️ Orqaga"];
$keyboard2=array_chunk($keyboards, 1);
$keyboard=json_encode([
'resize_keyboard'=>true,
'keyboard'=>$keyboard2,
]);

	bot('sendMessage',[
	'chat_id'=>$cid,
	'message_id'=>$mid,
	'text'=>"👇 Quyidagi kinolardan birini tanlang",
	'parse_mode'=>"html",
	'reply_markup'=>$keyboard,
	]);
}



if($text == "🎥 Kino qoʻshish ➕"){
if(in_array($cid,$admin)){
    
file_put_contents("step/$cid.step","kinoqosh");

 bot('SendMessage',[
 'chat_id'=>$cid,
 'text'=>"Kino nomini kiriting",
 'parse_mode'=>'html'
 ]);
}}

if($step == "kinoqosh"){
    file_put_contents("kinolar/royxat.txt","$kinobaza\n$text");
    bot('SendMessage',[
 'chat_id'=>$cid,
 'text'=>"Bironta kanaldagi kino linkini kiriting
 
 Masalan: <code>https://t.me/Tarjima_Kinolar_Ozbek_Tilida1/17</code>",
 'parse_mode'=>'html'
 ]);
 file_put_contents("step/$cid.step","kinolink");
}


if($step == "kinolink"){
    file_put_contents("kinolar/royxat.txt","$kinobaza"."+"."$text");
    bot('SendMessage',[
 'chat_id'=>$cid,
 'text'=>"Shu kino bot menyusiga qoʻshildi",
 'parse_mode'=>'html',
 ]);
unlink("step/$cid.step");
}

if($text == "◀️ Orqaga"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>🖥 Asosiy menyuga qaytdingiz.</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$botPanel,
]);
unlink("step/$cid.step");
unlink("step/iTDevo.txt");
exit();
}

if($text == "$tugma2" and joinchat($cid)==true){
if($mt == null){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"📝 <b>Murojaat maqsadini yuboring:</b>

<i>Maksimal 24 belgi</i>",
'parse_mode'=>'html',
'reply_markup'=>$back
]);
file_put_contents("step/$cid.step","maqsadi");
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
    'text'=>"📋 <b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
       'reply_markup'=>json_encode([
          'inline_keyboard'=>[          
[['text'=>"$mt",'callback_data'=>"mt"]],           
]
])      
]);
exit();
}
}

if($data == "yordam"){
$mt = file_get_contents("step/$cid2.mt");
if($mt == null){
bot('deleteMessage',[
        'chat_id'=>$cid2,
       'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"📝 <b>Murojaat maqsadini yuboring:</b>

<i>Maksimal 24 belgi</i>",
'parse_mode'=>'html',
'reply_markup'=>$back
]);
file_put_contents("step/$cid2.step","maqsadi");
exit();
}else{
bot('deleteMessage',[
        'chat_id'=>$cid2,
       'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
    'text'=>"📋 <b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
       'reply_markup'=>json_encode([
          'inline_keyboard'=>[          
[['text'=>"$mt",'callback_data'=>"mt"]],           
]
])      
]);
exit();
}
}

if($data == "mt"){
	$mt = file_get_contents("step/$cid2.mt");
	$mt2 = file_get_contents("step/$cid2.mt2");
	bot('editMessageText',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	'text'=>"$mt
	
$mt2",
   'parse_mode'=>'html',
	'reply_markup'=>json_encode([
   'inline_keyboard'=>[          
[['text'=>"🗑 O'chirib tashlash",'callback_data'=>"delmt"]],   
[['text'=>"◀️ Orqaga",'callback_data'=>"yordam"]],  
]
])      
]);
}

if($data == "delmt"){
	bot('editMessageText',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	'text'=>"<b>Murojaat o'chirib tashlandi.</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
   'inline_keyboard'=>[             
[['text'=>"◀️ Orqaga",'callback_data'=>"yordam"]],  
]
])      
]);
unlink("step/$cid2.mt");
unlink("step/$cid2.mt2");
}

if($step == "maqsadi"){
if(strlen($text)<"24"){
file_put_contents("step/$cid.mt",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"📝 <b>Murojaat matnini yuboring:</b>",
'parse_mode'=>'html',
]);
file_put_contents("step/$cid.step","matni");
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"📝 <b>Murojaat maqsadini yuboring:</b>

<i>Maksimal 24 belgi</i>",
'parse_mode'=>'html',
]);
exit();
}
}

if($step == "matni"){
file_put_contents("step/$cid.mt2",$text);
bot('SendMessage',[
'chat_id'=>$iTDevo,
    'text'=>"<b>Yangi murojaat:

Maqsad:</b> $mt

<b>Matn:</b> $text",
'disable_web_page_preview'=>true,
'parse_mode'=>'html',
       'reply_markup'=>json_encode([
          'inline_keyboard'=>[
            [['text'=>"Javob berish",'callback_data'=>"javob-$cid"]],           
            ]
           ])      
]);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"✅ <b>Murojaatingiz yuborildi.</b>

Tez orada javob qaytaramiz!",
'parse_mode'=>"html",
'reply_markup'=>$menyu
]);
unlink("step/$cid.step");
exit();
}

##@iTDevo

if(mb_stripos($data, "javob-")!==false){
  $ex = explode("-",$data);
  $id = $ex[1];
$mt = file_get_contents("step/$id.mt");
if($mt != null){
  bot('deleteMessage',[
    'chat_id'=>$cid2,
    'message_id'=>$mid2,
    ]);
    bot('sendMessage',[
      'chat_id'=>$cid2,
      'text'=>"<b>Javob matnini kiriting:</b>",
      'parse_mode'=>'html',
      'reply_markup'=>$back,
    ]);
    file_put_contents("step/$cid2.step","javob-$id");
    exit();
}else{
bot('answerCallbackQuery',[
'callback_query_id'=>$qid,
'text'=>"Ushbu murojaatga javob berilgan yoki murojaat o'chirib tashlangan!",
'show_alert'=>true,
]);
}
}

if(mb_stripos($step, "javob-")!==false){
$ex = explode("-",$step);
$id = $ex[1];
  bot('sendMessage',[
    'chat_id'=>$id,
    'text'=>$text,
    'parse_mode'=>'html',
  'reply_markup'=>json_encode([
          'inline_keyboard'=>[
[['text'=>"📨 Yordam",'callback_data'=>"yordam"]],           
]
])      
]);
  bot('sendMessage',[
    'chat_id'=>$cid,
    'text'=>"<b>Javob yuborildi.</b>",
    'parse_mode'=>'html',
    'reply_markup'=>$menus,
    ]);
    unlink("step/$cid.step");
    unlink("step/$id.mt");
    unlink("step/$id.mt2");
    exit();
}

if($text == "$tugma3"){
$baza = file_get_contents("azo.dat");
$obsh = substr_count($baza,"\n");
$start_time = round(microtime(true) * 1000);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"",
'parse_mode'=>'html',
]);
$end_time = round(microtime(true) * 1000);
$ping = $end_time - $start_time;
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"💡 <b>O'rtacha yuklanish:</b> <code>$ping</code>
👥 <b>Foydalanuvchilar:</b> $obsh ta

Reklama berish uchun adminga murojaat qiling
Administrator 👇",
'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
[['text'=>"📞 Admin",'url'=>"tg://user?id=$iTDevo"]]
]
])
]);
exit();
}



if($data == "key1"){
	bot('deleteMessage',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	]);
	bot('SendMessage',[
	'chat_id'=>$cid2,
	'text'=>"<b>Tugma uchun yangi nom yuboring:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$boshqarish
	]);
	file_put_contents("step/$cid2.step",'key1');
	exit();
}

if($text == "🎛 Tugmalar"){
if(in_array($cid,$admin)){
	bot('editMessageText',[
        'chat_id'=>$cid,
        'message_id'=>$mid,
        'text'=>"<b>Kuting...</b>",
       'parse_mode'=>'html',
]);
       bot('editMessageText',[
      'chat_id'=>$cid,
     'message_id'=>$mid + 1,
'text'=>"<b>Kuting...</b>",
       'parse_mode'=>'html',
]);
     bot('editMessageText',[
        'chat_id'=>$cid,
       'message_id'=>$mid,
	'text'=>"<b>Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
			'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⚙️ Kino nomi",'callback_data'=>"key1"]],
[['text'=>"⚙️ Yordam tugmasi",'callback_data'=>"key2"],['text'=>"⚙️ Reklama tugmasi",'callback_data'=>"key3"]]
]
])
]);
}
}

if($data == "key1"){
	bot('deleteMessage',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	]);
	bot('SendMessage',[
	'chat_id'=>$cid2,
	'text'=>"<b>Tugma uchun yangi nom yuboring:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$boshqarish
	]);
	file_put_contents("step/$cid2.step",'key1');
	exit();
}

if($step == "key1"){
		if(in_array($cid,$admin)){
if(isset($text)){
	file_put_contents("tugma/key1.txt",$text);
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Qabul qilindi!</b>

<i>Tugma nomi</i> <b>$text</b> <i>ga o'zgartirildi.</i>",
'parse_mode'=>'html',
'reply_markup'=>$panel,
  ]);
unlink("step/$cid.step");
exit();
}
}
}

if($data == "key2"){
	bot('deleteMessage',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	]);
	bot('SendMessage',[
	'chat_id'=>$cid2,
	'text'=>"<b>Tugma uchun yangi nom yuboring:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$boshqarish
	]);
	file_put_contents("step/$cid2.step",'key2');
	exit();
}

if($step == "key2"){
		if(in_array($cid,$admin)){
if(isset($text)){
	file_put_contents("tugma/key2.txt",$text);
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Qabul qilindi!</b>

<i>Tugma nomi</i> <b>$text</b> <i>ga o'zgartirildi.</i>",
'parse_mode'=>'html',
'reply_markup'=>$panel,
  ]);
unlink("step/$cid.step");
exit();
}
}
}

if($data == "key3"){
	bot('deleteMessage',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	]);
	bot('SendMessage',[
	'chat_id'=>$cid2,
	'text'=>"<b>Tugma uchun yangi nom yuboring:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$boshqarish
	]);
	file_put_contents("step/$cid2.step",'key3');
	exit();
}

if($step == "key3"){
		if(in_array($cid,$admin)){
if(isset($text)){
	file_put_contents("tugma/key3.txt",$text);
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Qabul qilindi!</b>

<i>Tugma nomi</i> <b>$text</b> <i>ga o'zgartirildi.</i>",
'parse_mode'=>'html',
'reply_markup'=>$panel,
  ]);
unlink("step/$cid.step");
exit();
}
}
}

if($text == "📊 Statistika"){
	if(in_array($cid,$admin)){
$baza = file_get_contents("azo.dat");
$obsh = substr_count($baza,"\n");
$start_time = round(microtime(true) * 1000);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"",
'parse_mode'=>'html',
]);
$end_time = round(microtime(true) * 1000);
$ping = $end_time - $start_time;
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"💡 <b>O'rtacha yuklanish:</b> <code>$ping</code>
👥 <b>Foydalanuvchilar:</b> $obsh ta",
'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
[['text'=>"Yopish",'callback_data'=>"boshqarish"]],
[['text'=>"$tugma1",'callback_data'=>"key1"]],
[['text'=>"$tugma2",'callback_data'=>"key2"]],
[['text'=>"$tugma3",'callback_data'=>"key3"]]
]
])
]);
exit();
}
}

if($text == "📢 Kanallarni sozlash"){
	if(in_array($cid,$admin)){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[['text'=>"🔐 Majburiy obunalar",'callback_data'=>"majburiy"]],
	]
	])
	]);
	exit();
}
}

if($data == "kanallar"){
	bot('deleteMessage',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	]);
	bot('SendMessage',[
	'chat_id'=>$cid2,
	'text'=>"<b>Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[['text'=>"🔐 Majburiy obunalar",'callback_data'=>"majburiy"]],
	]
	])
	]);
	exit();
}

if($data == "majburiy"){
	bot('editMessageText',[
        'chat_id'=>$cid2,
        'message_id'=>$mid2,
        'text'=>"<b>Kuting...</b>",
       'parse_mode'=>'html',
]);
       bot('editMessageText',[
      'chat_id'=>$cid2,
     'message_id'=>$mid2 + 1,
'text'=>"<b>Kuting...</b>",
       'parse_mode'=>'html',
]);
     bot('editMessageText',[
        'chat_id'=>$cid2,
       'message_id'=>$mid2,
'text'=>"<b>Majburiy obunalarni sozlash bo'limidasiz:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➕ Qo'shish",'callback_data'=>"qoshish"]],
[['text'=>"📑 Ro'yxat",'callback_data'=>"royxat"],['text'=>"🗑 O'chirish",'callback_data'=>"ochirish"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"kanallar"]]
]
])
]);
}

if($data == "qoshish"){
$kanal = file_get_contents("admin/kanal.txt");
	bot('deleteMessage',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	]);
	bot('SendMessage',[
	'chat_id'=>$cid2,
'text'=>"<i>Kanalingiz manzilini yuborishdan avval botni kanalingizga admin qilib olishingiz kerak!</i>

📢 <b>Kerakli kanalni manzilini yuboring:

Namuna:</b> @iTDevoGarant",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$cid2.step","qo'shish");
exit();
}

if($step == "qo'shish"){
if(in_array($cid,$admin)){
if(isset($text)){		
if(mb_stripos($text, "@")!==false){
$kanal = file_get_contents("admin/kanal.txt");
if($kanal == null){
file_put_contents("admin/kanal.txt",$text);
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$panel
]);
unlink("step/$cid.step");
exit();
}else{
$kanal = file_get_contents("admin/kanal.txt");
file_put_contents("admin/kanal.txt","$kanal\n$text");
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Muvaffaqiyatli o'zgartirdi!</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$panel
]);
unlink("step/$cid.step");
exit();
}
}else{
	bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Qayta urunib ko'ring:</b>",
'parse_mode'=>'html',
]);
exit();
}
}
}
}

if($data == "ochirish"){
	bot('deleteMessage',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	]);
	bot('SendMessage',[
	'chat_id'=>$cid2,
'text'=>"<b>O'chirilishi kerak bo'lgan kanalning manzilini yuboring:

Namuna:</b> @ITDevoGarant",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$cid2.step","Kanal_o'chirish");
exit();
}

if($step == "Kanal_o'chirish"){
if(in_array($cid,$admin)){
if(isset($text)){	
if(mb_stripos($text, "@")!==false){
$files = file_get_contents("admin/kanal.txt");
$file = str_replace("\n".$text."","",$files);
file_put_contents("admin/kanal.txt",$file);
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$panel
]);
unlink("step/$cid.step");
exit();
}else{
	bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Qayta urunib ko'ring:</b>",
'parse_mode'=>'html',
]);
exit();
}
}
}
}


if($data == "royxat"){
$soni = substr_count($kanal,"@");
if($kanal == null){
bot('editMessageText',[
        'chat_id'=>$cid2,
        'message_id'=>$mid2,
        'text'=>"<b>Kuting...</b>",
       'parse_mode'=>'html',
]);
       bot('editMessageText',[
      'chat_id'=>$cid2,
     'message_id'=>$mid2 + 1,
'text'=>"<b>Kuting...</b>",
       'parse_mode'=>'html',
]);
     bot('editMessageText',[
        'chat_id'=>$cid2,
       'message_id'=>$mid2,
       'text'=>"<b>Hech qanday kanallar ulanmagan!</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"majburiy"]],
]
])
]);
}else{
bot('editMessageText',[
        'chat_id'=>$cid2,
        'message_id'=>$mid2,
        'text'=>"<b>Kuting...</b>",
       'parse_mode'=>'html',
]);
       bot('editMessageText',[
      'chat_id'=>$cid2,
     'message_id'=>$mid2 + 1,
'text'=>"<b>Kuting...</b>",
       'parse_mode'=>'html',
]);
     bot('editMessageText',[
        'chat_id'=>$cid2,
       'message_id'=>$mid2,
       'text'=>"<b>📢 Kanallar ro'yxati:</b>

$kanal

<b>Ulangan kanallar soni:</b> $soni ta",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"majburiy"]],
]
])
]);
}
}

if($text == "📋 Adminlar"){
if(in_array($cid,$admin)){
	if($cid == $iTDevo){
	bot('SendMessage',[
	'chat_id'=>$iTDevo,
	'text'=>"<b>Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
   [['text'=>"➕ Yangi admin qo'shish",'callback_data'=>"add"]],
   [['text'=>"📑 Ro'yxat",'callback_data'=>"list"],['text'=>"🗑 O'chirish",'callback_data'=>"remove"]],
	]
	])
	]);
	exit();
}else{	
bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
   [['text'=>"📑 Ro'yxat",'callback_data'=>"list"]],
	]
	])
	]);
	exit();
}
}
}

if($data == "admins"){
if($cid2 == $iTDevo){
	bot('deleteMessage',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	]);	
bot('SendMessage',[
	'chat_id'=>$iTDevo,
	'text'=>"<b>Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
   [['text'=>"➕ Yangi admin qo'shish",'callback_data'=>"add"]],
   [['text'=>"📑 Ro'yxat",'callback_data'=>"list"],['text'=>"🗑 O'chirish",'callback_data'=>"remove"]],
	[['text'=>"Yopish",'callback_data'=>"boshqarish"]]
	]
	])
	]);
	exit();
}else{
bot('deleteMessage',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	]);	
bot('SendMessage',[
	'chat_id'=>$cid2,
	'text'=>"<b>Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
   [['text'=>"📑 Ro'yxat",'callback_data'=>"list"]],
[['text'=>"Yopish",'callback_data'=>"boshqarish"]]
	]
	])
	]);
	exit();
}
}

if($data == "list"){
	$admins = file_get_contents("admin/admins.txt");
bot('editMessageText',[
        'chat_id'=>$cid2,
        'message_id'=>$mid2,
        'text'=>"<b>Kuting...</b>",
       'parse_mode'=>'html',
]);
       bot('editMessageText',[
      'chat_id'=>$cid2,
     'message_id'=>$mid2 + 1,
'text'=>"<b>Kuting...</b>",
       'parse_mode'=>'html',
]);
     bot('editMessageText',[
        'chat_id'=>$cid2,
       'message_id'=>$mid2,
       'text'=>"<b>👮 Adminlar ro'yxati:</b>

$admins",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"admins"]],
]
])
]);
}

if($data == "add"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$iTDevo,
'text'=>"*Kerakli iD raqamni kiriting:*",
'parse_mode'=>'MarkDown',
'reply_markup'=>$boshqarish
]);
file_put_contents("step/$cid2.step",'add-admin');
exit();
}
if($step == "add-admin" and $cid == $iTDevo){
if(is_numeric($text)=="true"){
if($text != $iTDevo){
file_put_contents("admin/admins.txt","$admins\n$text");
bot('SendMessage',[
'chat_id'=>$iTDevo,
'text'=>"✅ *$text* endi botda admin.",
'parse_mode'=>'MarkDown',
'reply_markup'=>$panel
]);
unlink("step/$cid.step");
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kerakli iD raqamni kiriting:</b>",
'parse_mode'=>'html',
]);
exit();
}
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kerakli iD raqamni kiriting:</b>",
'parse_mode'=>'html',
]);
exit();
}
}

if($data == "remove"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$iTDevo,
'text'=>"<b>Kerakli iD raqamni kiriting:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish
]);
file_put_contents("step/$cid2.step",'remove-admin');
exit();
}
if($step == "remove-admin" and $cid == $iTDevo){
if(is_numeric($text)=="true"){
if($text != $iTDevo){
$files = file_get_contents("admin/admins.txt");
$file = str_replace("\n".$text."","",$files);
file_put_contents("admin/admins.txt",$file);
bot('SendMessage',[
'chat_id'=>$iTDevo,
'text'=>"✅ *$text* endi botda admin emas.",
'parse_mode'=>'MarkDown',
'reply_markup'=>$panel
]);
unlink("step/$cid.step");
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kerakli iD raqamni kiriting:</b>",
'parse_mode'=>'html',
]);
exit();
}
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kerakli iD raqamni kiriting:</b>",
'parse_mode'=>'html',
]);
exit();
}
}

if($text == "✉ Xabar Yuborish"){
if(in_array($cid,$admin)){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Yuboriladigan xabar turini tanlang;</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[['text'=>"Userga",'callback_data'=>"user"]],
	[['text'=>"Oddiy",'callback_data'=>"send"]],
	]
	])
	]);
	exit();
}
}

if($data == "user"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>Foydalanuvchi iD raqamini kiriting:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$cid2.step",'user');
exit();
}

if($step == "user"){
if(in_array($cid,$admin)){
if(is_numeric($text)=="true"){
file_put_contents("step/iTDevo.txt",$text);
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Xabaringizni kiriting:</b>",
	'parse_mode'=>'html',
	]);
file_put_contents("step/$cid.step",'xabar');
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Faqat raqamlardan foydalaning!</b>",
'parse_mode'=>'html',
]);
exit();
}
}
}

if($step == "xabar"){
if(in_array($cid,$admin)){
	bot('SendMessage',[
	'chat_id'=>$saved,
	'text'=>"$text",
        'parse_mode'=>'html',
'disable_web_page_preview'=>true,

	]);
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Xabaringiz yuborildi ✅</b>",
       'parse_mode'=>'html',
        'reply_markup'=>$panel,
	]);
	unlink("step/$cid.step");
	unlink("step/iTDevo.txt");
	exit();
}
}

if($data == "send"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"*Xabaringizni kiriting:*",
'parse_mode'=>"markdown",
'reply_markup'=>$boshqarish
]);
 file_put_contents("step/$cid2.step","send-user");
exit();
}

if($step == "send-user"){
if(in_array($cid,$admin)){
$lich = file_get_contents("azo.dat");
$lichka = explode("\n",$lich);
foreach($lichka as $lichkalar){
$okuser=bot("sendmessage",[
'chat_id'=>$lichkalar,
'text'=>$text,
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
]);
}
}
}
if($okuser){
bot("sendmessage",[
'chat_id'=>$cid,
'text'=>"<b>Hammaga yuborildi ✅</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel
]);
unlink("step/$cid.step");
exit();
}

if($text == "🗄 Boshqarish"){
	if(in_array($cid,$admin)){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Admin paneliga xush kelibsiz!</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$panel,
	]);
	unlink("step/$cid.step");
	unlink("step/iTDevo.txt");
        unlink("step/test.txt");
	exit();
}
}

if($text == "/panel"){
	if(in_array($cid,$admin)){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Admin paneliga xush kelibsiz!</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$panel,
	]);
	unlink("step/$cid.step");
	unlink("step/iTDevo.txt");
        unlink("step/test.txt");
	exit();
}
}

if($text == "1️⃣ - Qism" and joinchat($cid)==true){
bot('SendVideo',[
'chat_id'=>$cid,
'message_id'=>$mid,
'video'=>"https://t.me/Tarjima_Kinolar_Ozbek_Tilida1/12",
'caption'=>"@$bot • Biz bilan qoling ! ",
'parse_mode'=>"html",
'reply_markup'=>$cinema,
]);
}


if($text == "2️⃣ - Qism" and joinchat($cid)==true){
bot('SendVideo',[
'chat_id'=>$cid,
'message_id'=>$mid,
'video'=>"https://t.me/Tarjima_Kinolar_Ozbek_Tilida1/13",
'caption'=>"@$bot • Biz bilan qoling ! ",
'parse_mode'=>"html",
'reply_markup'=>$cinema,
]);
}

if($text == "3️⃣ - Qism" and joinchat($cid)==true){
bot('SendVideo',[
'chat_id'=>$cid,
'message_id'=>$mid,
'video'=>"https://t.me/Tarjima_Kinolar_Ozbek_Tilida1/14",
'caption'=>"@$bot • Biz bilan qoling ! ",
'parse_mode'=>"html",
'reply_markup'=>$cinema,
]);
}

if($text == "4️⃣ - Qism" and joinchat($cid)==true){
bot('SendVideo',[
'chat_id'=>$cid,
'message_id'=>$mid,
'video'=>"https://t.me/Tarjima_Kinolar_Ozbek_Tilida1/15",
'caption'=>"@$bot • Biz bilan qoling ! ",
'parse_mode'=>"html",
'reply_markup'=>$cinema,
]);
}

if($text == "5️⃣ - qism" and joinchat($cid)==true){
bot('SendVideo',[
'chat_id'=>$cid,
'message_id'=>$mid,
'video'=>"https://t.me/Tarjima_Kinolar_Ozbek_Tilida1/17",
'caption'=>"@$bot • Biz bilan qoling ! ",
'parse_mode'=>"html",
'reply_markup'=>$cinema,
]);
}

if($data == "result" and joinchat($cid2)==true){
bot('sendMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>"😉 Asosiy menyudasiz",
'parse_mode'=>"html",
'reply_markup'=>$botPanel,
]);
}

/* ushbu kod @iTDevo ( @YaxshiDasturchi ) tomonidan tuzub chiqildi . 
manbaga teggan Gud */


?>