<?php
ob_start();
error_reporting(0);
date_default_timezone_set("Asia/Tashkent");
/*Bu kod @PayClickerBot ning kodi bo‘lib, 
@FineCoders kanalida tarqarildi. Choparlarga insof bersin :) */

define('FINECODERS','API_TOKEN'); //Token
$time = date('H:i');
$sana = date('d.m.Y');
//Manba: @FineCoders
//Dasturchi: @BuilderNet
function getAdmin($chat){
$url = "https://api.telegram.org/bot".FINECODERS."/getChatAdministrators?chat_id=@".$chat;
$result = file_get_contents($url);
$result = json_decode ($result);
return $result->ok;
}

function number($str,$begin,$end){
for($i = $begin; $i < $end; $i++) $str[$i] = '*';
return $str;
}


function bot($method,$steps=[]){
$url = "https://api.telegram.org/bot".FINECODERS."/".$method;
$ch = curl_init();
curl_setopt($ch,CURLOPT_URL,$url);
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch,CURLOPT_POSTFIELDS,$steps);
$res = curl_exec($ch);
if(curl_error($ch)){
var_dump(curl_error($ch));
}else{
return json_decode($res);
}
}

function reytingref(){
    $text = "🏆 TOP 10 takliflar:\n\n";
    $daten = [];
    $rev = [];
    $fayllar = glob("./baza/*.*");
    foreach($fayllar as $file){
        if(mb_stripos($file,".ref")!==false){
        $value = file_get_contents($file);
        $id = str_replace(["./baza/",".ref"],["",""],$file);
        $daten[$value] = $id;
        $rev[$id] = $value;
        }
        echo $file;
    }

    asort($rev);
    $reversed = array_reverse($rev);
    for($i=0;$i<10;$i+=1){
        $order = $i+1;
        $id = $daten["$reversed[$i]"];
        $text.= "<b>{$order}</b>. <a href='tg://user?id={$id}'>{$id}</a> - "."<code>".$reversed[$i]."</code>"." <b>ball</b>"."\n";
    }
    return $text;
}

function reytingpul(){
    $text = "🏆 TOP 10 balanslar:\n\n";
    $daten = [];
    $rev = [];
    $fayllar = glob("./baza/*.*");
    foreach($fayllar as $file){
        if(mb_stripos($file,".pul")!==false){
        $value = file_get_contents($file);
        $id = str_replace(["./baza/",".pul"],["",""],$file);
        $daten[$value] = $id;
        $rev[$id] = $value;
        }
        echo $file;
    }

    asort($rev);
    $reversed = array_reverse($rev);
    for($i=0;$i<10;$i+=1){
        $order = $i+1;
        $id = $daten["$reversed[$i]"];
        $text.= "<b>{$order}</b>. <a href='tg://user?id={$id}'>{$id}</a> - "."<code>".$reversed[$i]."</code>"." <b>so’m</b>"."\n";
    }
    return $text;
}

function reytingcl(){
    $text = "🏆 TOP 10 clickerlar:\n\n";
    $daten = [];
    $rev = [];
    $fayllar = glob("./baza/*.*");
    foreach($fayllar as $file){
        if(mb_stripos($file,".cl")!==false){
        $value = file_get_contents($file);
        $id = str_replace(["./baza/",".cl"],["",""],$file);
        $daten[$value] = $id;
        $rev[$id] = $value;
        }
        echo $file;
    }

    asort($rev);
    $reversed = array_reverse($rev);
    for($i=0;$i<10;$i+=1){
        $order = $i+1;
        $id = $daten["$reversed[$i]"];
        $text.= "<b>{$order}</b>. <a href='tg://user?id={$id}'>{$id}</a> - "."<code>".$reversed[$i]."</code>"." <b>marta</b>"."\n";
    }
    return $text;
}

function joinchat($id){
global $mid;
$array = array("inline_keyboard");
$get = file_get_contents("admin/kanal.txt");
$ex = explode("\n",$get);
if($get == null){
return true;
}else{
$ex = explode("\n",$get);
for($i=0;$i<=count($ex) -1;$i++){
$first_line = $ex[$i];
$first_ex = explode("@",$first_line);
$url = $first_ex[1];
$ism=bot('getChat',['chat_id'=>"@".$url,])->result->title;
$ret = bot("getChatMember",[
"chat_id"=>"@$url",
"user_id"=>$id,
]);
$stat = $ret->result->status;
if((($stat=="creator" or $stat=="administrator" or $stat=="member"))){
$array['inline_keyboard']["$i"][0]['text'] = "✅ ". $ism;
$array['inline_keyboard']["$i"][0]['url'] = "https://t.me/$url";
}else{
$array['inline_keyboard']["$i"][0]['text'] = "❌ ". $ism;
$array['inline_keyboard']["$i"][0]['url'] = "https://t.me/$url";
$uns = true;
}}
$array['inline_keyboard']["$i"][0]['text'] = "🔄 Tekshirish";
$array['inline_keyboard']["$i"][0]['callback_data'] = "result";
if($uns == true){
bot('sendMessage',[
'chat_id'=>$id,
'text'=>"<b>⛔ Botdan foydalanish uchun kanalimizga obuna bo'ling:</b>",
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode($array),
]);
return false;
}else{
return true;
}}}


$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$channel=$update->channel_post;
$channel_id =$channel->chat->id;
$chanel_mid =$channel->message_id;
$channel_mid = $channel->message_id;
$mid = $message->message_id;
$chat_id = $message->chat->id;
$cid = $message->chat->id;
$uid = $message->from->id;
$callback = $update->callback_query;
$data = $callback->data;
$callid = $callback->id;
$qid = $update->callback_query->id;
$ccid = $callback->message->chat->id;
$cmid = $callback->message->message_id;
$name = $message->chat->first_name;
$bot = bot('getme',['bot'])->result->username; 
$text = $message->text;
$back = "◀️ Ortga";
$step = file_get_contents("step/$cid.step");
$admin = "ADMIN_ID"; ////////admin id
$userlar = file_get_contents("stat/stat.txt");

$stat = substr_count($userlar, "\n");
$pul = file_get_contents("baza/$cid.pul");
$ref = file_get_contents("baza/$cid.ref");
$cl = file_get_contents("baza/$cid.cl");
$yec = file_get_contents("baza/$cid.yechib");
$clic = file_get_contents("admin/click.txt");
$valyuta = file_get_contents("admin/valyuta.txt");
$clicpro = file_get_contents("admin/clickpro.txt");
$min = file_get_contents("admin/minimal.txt");
$kanal = file_get_contents("admin/kanal.txt");
$pay = file_get_contents("admin/pay.txt");
$taklif = file_get_contents("admin/taklif.txt");
$jami = file_get_contents("admin/pul.txt");
$cpref = file_get_contents("admin/cpref.txt");
$saved = file_get_contents("step/umidjon.txt");
$start = "🖥️<b> Asosiy menyudasiz</b>";

mkdir("step");
mkdir("stat");
mkdir("baza");
mkdir("admin");
//Manba: @FineCoders
//Dasturchi: @BuilderNet
if(!file_exists("baza/$cid.pul")){
file_put_contents("baza/$cid.pul","0");
}
if(!file_exists("baza/$cid.ref")){
file_put_contents("baza/$cid.ref","0");
}
if(!file_exists("baza/$cid.cl")){
file_put_contents("baza/$cid.cl","0");
}
if(!file_exists("admin/pul.txt")){
file_put_contents("admin/pul.txt","0");
}
if(!file_exists("admin/valyuta.txt")){
file_put_contents("admin/valyuta.txt","so'm");
}
if(!file_exists("admin/click.txt")){
file_put_contents("admin/click.txt","0.05");
}
if(!file_exists("admin/clickpro.txt")){
file_put_contents("admin/clickpro.txt","5");
}
if(!file_exists("admin/minimal.txt")){
file_put_contents("admin/minimal.txt","3000");
}
if(!file_exists("admin/taklif.txt")){
file_put_contents("admin/taklif.txt","100");
}
if(!file_exists("admin/cpref.txt")){
file_put_contents("admin/cpref.txt","20");
}
if(!file_exists("baza/$cid.yechib")){
file_put_contents("baza/$cid.yechib","0");
}

$panel = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"📊 Statistika"],['text'=>"📢 Kanallar"]],
[['text'=>"🔐 Birlamchi sozlamalar"]],
[['text'=>"📨 Pochta"],['text'=>"$back"]]
]
]);

$boshqarish = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"⚙️ Boshqarish"]],
]
]);

$menus = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"💎 Maxsus tugma"]],
[['text'=>"🗄️ Kabinet"],['text'=>"💵 Pul ishlash"]],
[['text'=>"📤 Yechish"],['text'=>"💬 Qo'llanma"]],
[['text'=>"📨 Bot haqida"],['text'=>"🏆 Reyting"]],
]
]);

$menku = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"💎 Maxsus tugma"]],
[['text'=>"🗄️ Kabinet"],['text'=>"💵 Pul ishlash"]],
[['text'=>"📤 Yechish"],['text'=>"💬 Qo'llanma"]],
[['text'=>"📨 Bot haqida"],['text'=>"🏆 Reyting"]],
[['text'=>"⚙️ Boshqarish"]],
]
]);

if($cid==$admin){
	$menu = $menku;
	}else{
		$menu = $menus;
		}

$ort = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"$back"]],
]
]);
if($text=="/start" or $text=="$back" and joinchat($cid)=="true"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"$start",
'parse_mode'=>"html",
	'reply_markup'=>$menu,
	]);
	unlink("step/$cid.step");
	unlink("step/$cid.tizim");
	}
	
	
	$ids=file_get_contents("stat/users.id");
if(mb_stripos($text,"USER")!==false){
$refid = str_replace("/start USER","",$text);
if(strlen($refid)>0 and $refid>0){
if($refid == $cid){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>$start,
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>$menu,
]);
exit();
}else{
if(mb_stripos($ids,"$cid")!==false){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>$start,
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>$menu,
]);
exit();
}else{
file_put_contents("step/$cid.id",$refid);
file_put_contents("step/$cid.txt",$refid);
$odam = file_get_contents("baza/$refid.ref");
$b = $odam + 1;
file_put_contents("baza/$refid.ref","$b");
bot('sendMessage',[
'chat_id'=>$cid,
    'text'=>$start,
    'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>$menu,
]);
bot('SendMessage',[
'chat_id'=>$refid,
'text'=>"➕ <b>Sizda yangi taklif bor</b>",
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
]);
exit();
}
}
}
}

$ref1 = file_get_contents("step/$ccid.txt");
$ref2 = file_get_contents("step/$ccid.id");

if($data == "result"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid
]);
if(joinchat($ccid)==true){
if($ref1 != $ref2){
bot('SendMessage',[
'chat_id'=>$ccid,
	'text'=>"✅ <b>Asosiy menyudasiz.</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$menu,
]);
exit();
}else{
$pul = file_get_contents("baza/$ref2.pul");
$a = $pul + $taklif;
file_put_contents("baza/$ref2.pul","$a");
bot('SendMessage',[
'chat_id'=>$ccid,
'text'=>"✅ <b>Obunangiz tasdiqlandi. Bosh menyudasiz.</b>",
'parse_mode'=>'html',
'reply_markup'=>$menu
]);
bot('SendMessage',[
'chat_id'=>$ref2,
'text'=>"✅ <b>Hisobingizga $taklif $valyuta qo'shildi!</b>",
'parse_mode'=>'html',
]);
unlink("step/$ccid.txt");
unlink("step/$ccid.id");
exit();
}
}
}

if(isset($message)){
   $baza=file_get_contents("stat/users.id");
   if(mb_stripos($baza,$uid) !==false){
   }else{
   $txt="
$uid";
   $file=fopen("stat/users.id","a");
   fwrite($file,$txt);
   fclose($file);
   }
}


	if($text=="🗄️ Kabinet" and joinchat($cid)=="true"){
		bot('SendMessage',[
		'chat_id'=>$cid,
		'text'=>"<b>📊 Sizning iD raqamingiz:</b> <code>$cid</code>

💰 <b>Balansingiz:</b> $pul $valyuta
📤 <b>Yechib olgan pullaringiz:</b> $yec $valyuta
🔗 <b>Takliflaringiz:</b> $ref ta

🔘 <b>Tugma bosishlar soni:</b> <code>$cl</code> ta",
		'parse_mode'=>"html",
		'reply_markup'=>json_encode([
'resize_keyboard'=>false,
'inline_keyboard'=>[
[['text'=>"➕ Pul ishlash",'callback_data'=>"iwla"],['text'=>"📤 Yechib olish",'callback_data'=>"yech"]],
]
]),
		]);
		}
		
		if($text=="💵 Pul ishlash" and joinchat($cid)=="true"){
			bot('SendMessage',[
		'chat_id'=>$cid,
		'text'=>"<b>⬇️ Quyidagilardan birini tanlang!</b>",
		'parse_mode'=>"html",
		'reply_markup'=>json_encode([
'resize_keyboard'=>false,
'inline_keyboard'=>[
[['text'=>"🔗 Taklif havolasi",'callback_data'=>"ref"]],
]
]),
		]);
		}
		if($data=="iwla" and joinchat($ccid)=="true"){
			bot('editmessagetext',[
'chat_id'=>$ccid,
		'message_id'=>$cmid,
		'text'=>"<b>⬇️ Quyidagilardan birini tanlang!</b>",
		'parse_mode'=>"html",
		'reply_markup'=>json_encode([
'resize_keyboard'=>false,
'inline_keyboard'=>[
[['text'=>"🔗 Taklif havolasi",'callback_data'=>"ref"]],
]
]),
]);
}
if($data=="ref" and joinchat($ccid)=="true"){
	$taklif = file_get_contents("admin/taklif.txt");
	$ref = file_get_contents("baza/$ccid.ref");
			bot('editmessagetext',[
'chat_id'=>$ccid,
		'message_id'=>$cmid,
		'text'=>"<b>🔗 Sizning taklif havolangiz:</b>

<code>https://t.me/$bot?start=USER$ccid</code>

🖇️ <b>Bitta taklif uchun: $taklif $valyuta
👤 Sizning refferallaringiz: $ref ta

⚠️ Eslatma: siz taklif qilgan foydalanuvchi kanallarimizga qo'shilib «Tasdiqlash» tugmasini bossagina hisobingizga mablag‘ qo‘shiladi!</b>",
		'parse_mode'=>"html",
		'reply_markup'=>json_encode([
'resize_keyboard'=>false,
'inline_keyboard'=>[
[['text'=>"↗️ Ulashish",'url'=>"https://t.me/share/url?url=https://t.me/$bot?start=USER$ccid"]],
[['text'=>"$back",'callback_data'=>"iwla"]],
]
]),
		]);
		}
		if($text=="💬 Qo'llanma" and joinchat($cid)=="true"){
			bot('SendMessage',[
		'chat_id'=>$cid,
		'text'=>"<b>📜 Qo'llanma bo'limi:

⁉️ Bot nima qila oladi?:
— Ushbu bot orqali cheksiz pul ishlasangiz bo'ladi.🤑

⁉️Qanday pul ishlaydi?:
— Botdagi '💎 Maxsus tugma' bo'limiga kiring va Oddiy clickerni bosing. Bot har bir bosganingiz uchun $clic $valyuta dan to'laydi.

⁉️Qanday tezroq pul ishlasa bo'ladi?:
— Buning uchun '💵 Pul ishlash' bo'limidan Taklif havolasini oling va $cpref ta do'stingizni taklif qiling. Bu orqali sizga ". $cpref * $taklif ." $valyuta beriladi va siz Click Pro versiyasini ochasiz.

👑 Click Pro haqida:
— Click Pro versiyani ochganingizdan so'ng siz har bir click Pro tugmasini bosganingiz uchun $clicpro $valyuta dan cheksiz olasiz.

👨‍💻 InvestCreator: @InvestCreatorBot</b>",
		'parse_mode'=>"html",
		'reply_markup'=>json_encode([
		'inline_keyboard'=>[
		[['text'=>"☎️ Adminstrator",'url'=>"tg://user?id=$admin"]],
		]
		]),
		]);
		}
		//Manba: @FineCoders
//Dasturchi: @BuilderNet
		if($text=="📨 Bot haqida" and joinchat($cid)=="true"){
			$stat = substr_count($ids, "\n");
$pay = file_get_contents("admin/pay.txt");
$new = file_get_contents("admin/news.txt");
$texts = str_replace('@', '', $pay);	
$news = str_replace('@', '', $new);				
bot('sendmessage',[
			'chat_id'=>$cid,
			'text'=>"📊 <b>Loyiha statistikasi:\n\n👤 Foydalanuvchilar soni: $stat ta\n📤 Jami yechilgan pullar: $jami $valyuta\n📑 Ishga tushirilgan sana: 30.05.2023\n</b>",
			'parse_mode'=>"html",
			'reply_markup'=>json_encode([
		'inline_keyboard'=>[
		[['text'=>"☎️ Adminstrator",'url'=>"tg://user?id=$admin"]],
		[['text'=>"➕ To'lovlar",'url'=>"https://t.me/$texts"],['text'=>"📑 Yangiliklar",'url'=>"https://t.me/$news"]],
		[['text'=>"🤖 Bot ochish",'url'=>"https://t.me/InvestCreatorBot"]],
		]
		]),
			]);
			}
			
		
		if($text=="🏆 Reyting" or $text=="🏆 Top a'zolar reytingi" and joinchat($cid)=="true"){
			bot('sendmessage',[
			'chat_id'=>$cid,
			'text'=>"✍️ <b>Reyting nima bo'yicha saralansin?</b>",
			'parse_mode'=>html,
			'reply_markup'=>json_encode([
		'inline_keyboard'=>[
		[['text'=>"🏆 Balans",'callback_data'=>"reytingpul"],['text'=>"🏆 Takliflar",'callback_data'=>"reytingref"]],
		[['text'=>"🏆 Tugma bosishlar (click)",'callback_data'=>"reytingcl"]],
		]
		]),
	    ]);
	}
	
	if($data=="rate"){
		bot('deletemessage',[
		'chat_id'=>$ccid,
		'message_id'=>$cmid,
		]);
		bot('sendmessage',[
		'chat_id'=>$ccid,
		'text'=>"✍️ <b>Reyting nima bo'yicha saralansin?</b>",
			'parse_mode'=>html,
			'reply_markup'=>json_encode([
		'inline_keyboard'=>[
		[['text'=>"🏆 Balans",'callback_data'=>"reytingpul"],['text'=>"🏆 Takliflar",'callback_data'=>"reytingref"]],
		[['text'=>"🏆 Tugma bosishlar (click)",'callback_data'=>"reytingcl"]],
		]
		]),
	    ]);
	}
	
	if(mb_stripos($data, "reyting")!==false){
		$top = $data();
		bot('deletemessage',[
		'chat_id'=>$ccid,
		'message_id'=>$cmid,
		]);
		bot('sendmessage',[
		'chat_id'=>$ccid,
			'text'=>"$top",
			'parse_mode'=>html,
			'reply_markup'=>json_encode([
		'inline_keyboard'=>[
		[['text'=>"$back",'callback_data'=>"rate"]],
		]
		]),
	    ]);
	}

if($text=="/stat" or $text=="📊 Statistika"){
	if($cid==$admin){
		$azo = substr_count($ids, "\n");
		bot('SendMessage',[
		'chat_id'=>$cid,
		'text'=>"📊<b> Bot statistikasi:

👤 A'zolar: $azo ta</b>",
		'parse_mode'=>html,
		]);
		}
		}
		
		if($text=="💎 Maxsus tugma" and joinchat($cid)=="true"){
			bot('SendMessage',[
		'chat_id'=>$cid,
		'text'=>"📊<b> Tugma bosib pul ishlang!\n\n✅ Quyidagilardan birini tanlang</b>:",
		'parse_mode'=>html,
		'reply_markup'=>json_encode([
		'inline_keyboard'=>[
		[['text'=>"🔘 CLICKER (x1 — $clic $valyuta)",'callback_data'=>"plus"]],
		[['text'=>"👑 CLICKER PRO (x1 — $clicpro $valyuta)",'callback_data'=>"plus-pro"]],
		]
		]),
		]);
		}
		
		if($data=="plus" and joinchat($ccid)=="true"){
			$pul = file_get_contents("baza/$ccid.pul");
			$cl = file_get_contents("baza/$ccid.cl");
			$clic = file_get_contents("admin/click.txt");
			bot('sendmessage',[
       'chat_id'=>$ccid,
        'text'=>"➕ <b>Xisobingizga $clic $valyuta qo'shildi</b>",
            'parse_mode'=>html
             ]);
             $put = $pul + $clic;
             $s = $cl + 1;
             file_put_contents("baza/$ccid.pul",$put);
             file_put_contents("baza/$ccid.cl",$s);
			}
			
			if($data == "plus-pro" and joinchat($ccid)=="true"){
				$ref = file_get_contents("baza/$ccid.ref");
				if($ref >= $cpref){
					$clic = file_get_contents("admin/clickpro.txt");
					$cl = file_get_contents("baza/$ccid.cl");
				$pul = file_get_contents("baza/$ccid.pul");
			bot('sendmessage',[
       'chat_id'=>$ccid,
        'text'=>"👑 <b>Xisobingizga $clic $valyuta qo'shildi</b>",
            'parse_mode'=>html
             ]);
             $put = $pul + $clic;
             $s = $cl + 1;
             file_put_contents("baza/$ccid.pul",$put);
             file_put_contents("baza/$ccid.cl",$s);
		}else{
			bot('answerCallbackQuery',[
		'callback_query_id'=>$qid,
		'text'=>"Ushbu tugmani bosish uchun takliflaringiz soni $cpref dan ortiq bo'lishi kerak :)",
		'show_alert'=>true,
		]);
		}
        }
			
			if($data=="yech" and joinchat($ccid)=="true"){
				bot('editmessagetext',[
'chat_id'=>$ccid,
		'message_id'=>$cmid,
		'text'=>"<b>⬇️ Quyidagilardan to'lov tizimlaridan birini tanlang!

⚠️ Diqqat: Humans telefon raqami, Payeer va Qiwi'ga to'lov qilinmaydi!</b>",
		'parse_mode'=>"html",
		'reply_markup'=>json_encode([
'resize_keyboard'=>false,
'inline_keyboard'=>[
[['text'=>"🌐 CLICK",'callback_data'=>"tolov-CLICK"],['text'=>"🇺🇿 UZCARD",'callback_data'=>"tolov-UzCard"]],
[['text'=>"🇺🇿 HUMO",'callback_data'=>"tolov-HUMO"],['text'=>"🔵 Paynet",'callback_data'=>"tolov-Paynet"]],
[['text'=>"🅿️ Payeer",'callback_data'=>"tolov-Payeer"],['text'=>"🥝 Qiwi",'callback_data'=>"tolov-Qiwi"]],
[['text'=>"⛔ Boshqa",'callback_data'=>"tolov-Maxsus"]],
]
]),
]);
}
if($text=="📤 Yechish" and joinchat($cid)=="true"){
				bot('SendMessage',[
'chat_id'=>$cid,
		'text'=>"<b>⬇️ Quyidagilardan to'lov tizimlaridan birini tanlang!

⚠️ Diqqat: Humans telefon raqami, Payeer va Qiwi'ga to'lov qilinmaydi!</b>",
		'parse_mode'=>"html",
		'reply_markup'=>json_encode([
'resize_keyboard'=>false,
'inline_keyboard'=>[
[['text'=>"🌐 CLICK",'callback_data'=>"tolov-CLICK"],['text'=>"🇺🇿 UZCARD",'callback_data'=>"tolov-UzCard"]],
[['text'=>"🇺🇿 HUMO",'callback_data'=>"tolov-HUMO"],['text'=>"🔵 Paynet",'callback_data'=>"tolov-Paynet"]],
[['text'=>"🅿️ Payeer",'callback_data'=>"tolov-Payeer"],['text'=>"🥝 Qiwi",'callback_data'=>"tolov-Qiwi"]],
[['text'=>"⛔ Boshqa",'callback_data'=>"tolov-Maxsus"]],
]
]),
]);
}

//Manba: @FineCoders
//Dasturchi: @BuilderNet

if(mb_stripos($data, "tolov-")!==false){
	$tizim = str_replace("tolov-", "", $data);
	bot('deleteMessage',[
    'chat_id'=>$ccid,
    'message_id'=>$cmid,
    ]);
    bot('sendmessage',[
     'chat_id'=>$ccid,
    'text'=>"<b>$tizim karta(hamyon) ga qancha miqdordagi pulingizni yechib olmoqchisiz?

Minimal yechib olish $min $valyuta</b>",
		'parse_mode'=>"html",
		'reply_markup'=>$ort,
		]);
		file_put_contents("step/$ccid.tizim",$tizim);
		file_put_contents("step/$ccid.step","yech");
		}
		
		if($step=="yech"){
			$pul = file_get_contents("baza/$cid.pul");
			if(isset($text) and $text!="$back"){
				if(is_numeric($text)==true){
					if($pul >= $text){
					if($text >= $min){
			bot('sendmessage',[
			'chat_id'=>$cid,
			'text'=>"<b>$text</b> qa'bul qilindi, endi esa karta (hamyon, telefon) raqamingizni kiriting",
			'parse_mode'=>html,
			'reply_markup'=>$ort,
			]);
			file_put_contents("step/$cid.step","yech-2");
			file_put_contents("step/$cid.yech",$text);
			}else{
				bot('sendmessage',[
			'chat_id'=>$cid,
			'text'=>"<b>😐 Minimal pul yechib olish $min $valyuta</b>",
			'parse_mode'=>html,
			'reply_markup'=>$ort,
			]);
			}
			}else{
				bot('sendmessage',[
			'chat_id'=>$cid,
			'text'=>"<b>⛔ Qa'bul qilinmadi!. Boshqa miqdor kiriting:</b>",
			'parse_mode'=>html,
			'reply_markup'=>$ort,
			]);
			}
			}else{
				bot('sendmessage',[
			'chat_id'=>$cid,
			'text'=>"<b>Raqamlardan foydalaning:</b>",
			'parse_mode'=>html,
			'reply_markup'=>$ort,
			]);
			}
			}
			}
			
			if(($step=="yech-2") and ($text!="$back")){
				$pul = file_get_contents("baza/$cid.pul");
				$cu = file_get_contents("step/$cid.yech");
$pay = file_get_contents("admin/pay.txt");
				bot('sendmessage',[
				'chat_id'=>$cid,
				'text'=>"<b>✅ $cu $valyuta pul yechib olish haqidagi so'rovingiz yuborildi.\n\nTez orada hisobingiz to'ldiriladi!</b>",
				'reply_markup'=>$menu,
				'parse_mode'=>html,
				]);
				bot('sendmessage',[
				'chat_id'=>"$pay",
				'text'=>"👤 <b><a href='tg://user?id=$cid'>Foydalanuvchi</a> pul yechib olmoqchi

📤 To'lov tizimi: ".  file_get_contents("step/$cid.tizim") ."
💳 Karta: </b><code>". number($text, 5,10) ."</code><b>
💸 Pul miqdori: $cu $valyuta</b>",
				'parse_mode'=>"html",
				'reply_markup'=>json_encode([
		'inline_keyboard'=>[
		[['text'=>"$name",'url'=>"tg://user?id=$cid"]],
		[['text'=>"👑 Pul ishlash",'url'=>"https://t.me/". $bot .""]],
		]
		]),
		]);
		bot('sendmessage',[
				'chat_id'=>$admin,
				'text'=>"👤 <b><a href='tg://user?id=$cid'>Foydalanuvchi</a> pul yechib olmoqchi

📤 To'lov tizimi: ".  file_get_contents("step/$cid.tizim") ."
💳 Karta: </b><code>$text</code><b>
💸 Pul miqdori: $cu $valyuta
➖➖➖➖➖➖➖➖➖➖➖
➕ Takliflari soni: $ref ta
📤 Yechib olgan pullari: $yec $valyuta
🔘 Tugma bosishlari: $cl ta</b>",
				'parse_mode'=>"html",
				'reply_markup'=>json_encode([
		'inline_keyboard'=>[
		[['text'=>"👑 $name",'url'=>"tg://user?id=$cid"]],
		]
		]),
	    ]);

$put = $pul - $cu;
				$put2 = $yec + $cu;
				$put3 = $jami + $cu;
				file_put_contents("baza/$cid.pul",$put);
				file_put_contents("baza/$cid.yechib",$put2);
				file_put_contents("admin/pul.txt", $put3);
				unlink("step/$cid.step");
				unlink("step/$cid.tizim");
				}
				
				//Manba: @FineCoders
//Dasturchi: @BuilderNet
				
				if($text=="⚙️ Boshqarish"){
					if($cid==$admin){
						bot('Sendmessage',[
						'chat_id'=>$cid,
						'text'=>"<b>👨‍💻 Admin paneliga xush kelibsiz:</b>",
						'parse_mode'=>"html",
						'reply_markup'=>$panel,
						]);
						}
						unlink("step/$cid.step");
						}
						
						
    if($text == "📢 Kanallar"){
	if($cid==$admin){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[['text'=>"🔐 Majburiy obunalar",'callback_data'=>"majburiy"]],
[['text'=>"*⃣ Qoshimcha kanallar",'callback_data'=>"tkanal"]],
	]
	])
	]);
	exit();
}
}

if($data == "kanallar"){
	bot('deleteMessage',[
	'chat_id'=>$ccid,
	'message_id'=>$cmid,
	]);
	bot('SendMessage',[
	'chat_id'=>$ccid,
	'text'=>"<b>Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[['text'=>"🔐 Majburiy obunalar",'callback_data'=>"majburiy"]],
[['text'=>"*⃣ Qoshimcha kanallar",'callback_data'=>"tkanal"]],
	]
	])
	]);
	exit();
}

if($data == "majburiy"){
     bot('editMessageText',[
        'chat_id'=>$ccid,
       'message_id'=>$cmid,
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

if($data == "tkanal"){
     bot('editMessageText',[
        'chat_id'=>$ccid,
       'message_id'=>$cmid,
'text'=>"<b>Majburiy obunalarni sozlash bo'limidasiz:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"To'lovlar kanali",'callback_data'=>"tkanall"]],
[['text'=>"Yangiliklar kanali",'callback_data'=>"ykanall"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"kanallar"]]
]
])
]);
}
if($data == "tkanall"){
	bot('deleteMessage',[
	'chat_id'=>$ccid,
	'message_id'=>$cmid,
	]);
	bot('SendMessage',[
	'chat_id'=>$ccid,
'text'=>"<i>Kanalingiz manzilini yuborishdan avval botni kanalingizga admin qilib olishingiz kerak!</i>

📢 <b>Kerakli kanalni manzilini yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$ccid.step","qo'shishh");
exit();
}

if($step == "qo'shishh"){
if($cid==$admin){
if(isset($text)){		
if(mb_stripos($text, "@")!==false){
if($kanal == null){
file_put_contents("admin/pay.txt",$text);
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$panel
]);
unlink("step/$cid.step");
exit();
}else{
file_put_contents("admin/pay.txt","$text");
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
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

if($data == "ykanall"){
	bot('deleteMessage',[
	'chat_id'=>$ccid,
	'message_id'=>$cmid,
	]);
	bot('SendMessage',[
	'chat_id'=>$ccid,
'text'=>"<i>Kanalingiz manzilini yuborishdan avval botni kanalingizga admin qilib olishingiz kerak!</i>

📢 <b>Kerakli kanalni manzilini yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$ccid.step","qo'shishhh");
exit();
}

if($step == "qo'shishhh"){
if($cid==$admin){
if(isset($text)){		
if(mb_stripos($text, "@")!==false){
if($kanal == null){
file_put_contents("admin/news.txt",$text);
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$panel
]);
unlink("step/$cid.step");
exit();
}else{
file_put_contents("admin/news.txt","$text");
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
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

if($data == "qoshish"){
	bot('deleteMessage',[
	'chat_id'=>$ccid,
	'message_id'=>$cmid,
	]);
	bot('SendMessage',[
	'chat_id'=>$ccid,
'text'=>"<i>Kanalingiz manzilini yuborishdan avval botni kanalingizga admin qilib olishingiz kerak!</i>

<b>Masalan: <i>@WebWolfs</i></b> ",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$ccid.step","qo'shish");
exit();
}

if($step == "qo'shish"){
if($cid==$admin){
if(isset($text)){		
if(mb_stripos($text, "@")!==false){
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
file_put_contents("admin/kanal.txt","$kanal\n$text");
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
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
	'chat_id'=>$ccid,
	'message_id'=>$cmid,
	]);
	bot('SendMessage',[
	'chat_id'=>$ccid,
'text'=>"<b>O'chirilishi kerak bo'lgan kanalning manzilini yuboring:

Namuna:</b> <i>@WebWolfs</i>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$ccid.step","Kanal_o'chirish");
exit();
}

if($step == "Kanal_o'chirish"){
if($cid==$admin){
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
        'chat_id'=>$ccid,
       'message_id'=>$cmid,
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
        'chat_id'=>$ccid,
       'message_id'=>$cmid,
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

if($text=="🔐 Birlamchi sozlamalar" and $cid==$admin){
	bot('sendmessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💸 Valyuta - $valyuta",'callback_data'=>"p-val"]],
[['text'=>"💸 Minimal yechish - $min so‘m",'callback_data'=>"p-min"]],
[['text'=>"🖇️ Taklif narxi - $taklif $valyuta",'callback_data'=>"p-ref"]],
[['text'=>"🔘 Oddiy clicker bosish narxi - $clic $valyuta",'callback_data'=>"p-cnarx"]],
[['text'=>"👑 ClickerPro uchun takliflar - $cpref ta",'callback_data'=>"p-cpref"]],
[['text'=>"👑 PRO clicker bosish narxi - $clicpro $valyuta",'callback_data'=>"p-cpro"]],
]
])
]);
exit();
}

if($data=="p-min"){
	bot('deletemessage',[
	'chat_id'=>$ccid,
	'message_id'=>$cmid,
	]);
	bot('SendMessage',[
	'chat_id'=>$ccid,
'text'=>"<b>Yangi qiymatni kiriting:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$ccid.step","p-min");
exit();
}
			if($step=="p-min"){
				if(isset($text) and $text!="⚙️ Boshqarish"){
					if(is_numeric($text)==true){
						bot('sendmessage',[
	                    'chat_id'=>$cid,
	                    'text'=>"<b>Muvaffaqiyatli saqlandi!</b>",
	                    'parse_mode'=>'html',
	                    'reply_markup'=>$panel,
					]);
					     file_put_contents("admin/minimal.txt",$text); unlink("step/$cid.step");
					}else{ 
						bot('sendmessage',[
	                    'chat_id'=>$cid,
	                    'text'=>"<b>Faqat raqamlardan foydalaning !</b>",
	                    'parse_mode'=>'html',
	                    'reply_markup'=>$boshqarish
	                ]);
	             }
	}
	}
	
	if($data=="p-val"){
	bot('deletemessage',[
	'chat_id'=>$ccid,
	'message_id'=>$cmid,
	]);
	bot('SendMessage',[
	'chat_id'=>$ccid,
'text'=>"<b>Yangi qiymatni kiriting:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$ccid.step","p-val");
exit();
}
			if($step=="p-val"){
				if(isset($text) and $text!="⚙️ Boshqarish"){
						bot('sendmessage',[
	                    'chat_id'=>$cid,
	                    'text'=>"<b>Muvaffaqiyatli saqlandi!</b>",
	                    'parse_mode'=>'html',
	                    'reply_markup'=>$panel,
					]);
					     file_put_contents("admin/valyuta.txt",$text); unlink("step/$cid.step");
	             }
	}
	
	if($data=="p-ref"){
	bot('deletemessage',[
	'chat_id'=>$ccid,
	'message_id'=>$cmid,
	]);
	bot('SendMessage',[
	'chat_id'=>$ccid,
'text'=>"<b>Yangi qiymatni kiriting:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$ccid.step","p-ref");
exit();
}
			if($step=="p-ref"){
				if(isset($text) and $text!="⚙️ Boshqarish"){
					if(is_numeric($text)==true){
						bot('sendmessage',[
	                    'chat_id'=>$cid,
	                    'text'=>"<b>Muvaffaqiyatli saqlandi!</b>",
	                    'parse_mode'=>'html',
	                    'reply_markup'=>$panel,
					]);
					     file_put_contents("admin/taklif.txt",$text); unlink("step/$cid.step");
					}else{ 
						bot('sendmessage',[
	                    'chat_id'=>$cid,
	                    'text'=>"<b>Faqat raqamlardan foydalaning !</b>",
	                    'parse_mode'=>'html',
	                    'reply_markup'=>$boshqarish
	                ]);
	             }
	}
	}
	
	if($data=="p-cnarx"){
	bot('deletemessage',[
	'chat_id'=>$ccid,
	'message_id'=>$cmid,
	]);
	bot('SendMessage',[
	'chat_id'=>$ccid,
'text'=>"<b>Yangi qiymatni kiriting:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$ccid.step","p-cnarx");
exit();
}
			if($step=="p-cnarx"){
				if(isset($text) and $text!="⚙️ Boshqarish"){
					if(is_numeric($text)==true){
						bot('sendmessage',[
	                    'chat_id'=>$cid,
	                    'text'=>"<b>Muvaffaqiyatli saqlandi!</b>",
	                    'parse_mode'=>'html',
	                    'reply_markup'=>$panel,
					]);
					     file_put_contents("admin/click.txt",$text); unlink("step/$cid.step");
					}else{ 
						bot('sendmessage',[
	                    'chat_id'=>$cid,
	                    'text'=>"<b>Faqat raqamlardan foydalaning !</b>",
	                    'parse_mode'=>'html',
	                    'reply_markup'=>$boshqarish
	                ]);
	             }
	}
	}
	
	if($data=="p-cpro"){
	bot('deletemessage',[
	'chat_id'=>$ccid,
	'message_id'=>$cmid,
	]);
	bot('SendMessage',[
	'chat_id'=>$ccid,
'text'=>"<b>Yangi qiymatni kiriting:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$ccid.step","p-cpro");
exit();
}
			if($step=="p-cpro"){
				if(isset($text) and $text!="⚙️ Boshqarish"){
					if(is_numeric($text)==true){
						bot('sendmessage',[
	                    'chat_id'=>$cid,
	                    'text'=>"<b>Muvaffaqiyatli saqlandi!</b>",
	                    'parse_mode'=>'html',
	                    'reply_markup'=>$panel,
					]);
					     file_put_contents("admin/clickpro.txt",$text); unlink("step/$cid.step");
					}else{ 
						bot('sendmessage',[
	                    'chat_id'=>$cid,
	                    'text'=>"<b>Faqat raqamlardan foydalaning !</b>",
	                    'parse_mode'=>'html',
	                    'reply_markup'=>$boshqarish
	                ]);
	             }
	}
	}
	
	if($data=="p-cpref"){
	bot('deletemessage',[
	'chat_id'=>$ccid,
	'message_id'=>$cmid,
	]);
	bot('SendMessage',[
	'chat_id'=>$ccid,
'text'=>"<b>Yangi qiymatni kiriting:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$ccid.step","p-cpref");
exit();
}
			if($step=="p-cpref"){
				if(isset($text) and $text!="⚙️ Boshqarish"){
					if(is_numeric($text)==true){
						bot('sendmessage',[
	                    'chat_id'=>$cid,
	                    'text'=>"<b>Muvaffaqiyatli saqlandi!</b>",
	                    'parse_mode'=>'html',
	                    'reply_markup'=>$panel,
					]);
					     file_put_contents("admin/cpref.txt",$text); unlink("step/$cid.step");
					}else{ 
						bot('sendmessage',[
	                    'chat_id'=>$cid,
	                    'text'=>"<b>Faqat raqamlardan foydalaning !</b>",
	                    'parse_mode'=>'html',
	                    'reply_markup'=>$boshqarish
	                ]);
	             }
	}
	}
	
	if($text == "/speed" and joinchat($cid)=="true"){
$start_time = round(microtime(true) * 1000);
$send=  bot('sendMessage', [
'chat_id' => $cid,
 'text' =>"🚀 Bot tezligi:",
])->result->message_id;
$end_time = round(microtime(true) * 1000);
$time_taken = $end_time - $start_time;
bot('editMessageText',[
'chat_id'=>$cid,
'message_id'=> $send,
"text" => "🚀 *Bot tezligi: " . $time_taken .  "* m/s",
'parse_mode'=>'Markdown',
]);
}

if($text == "📨 Pochta"){
if($cid==$admin){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Yuboriladigan xabar turini tanlang;</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[['text'=>"Oddiy",'callback_data'=>"send"]],	
	]
	])
	]);
	exit();
}
}

if($data == "send"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('SendMessage',[
'chat_id'=>$ccid,
'text'=>"*Xabaringizni kiriting:*",
'parse_mode'=>"markdown",
'reply_markup'=>$boshqarish
]);
 file_put_contents("step/$ccid.step","send-user");
exit();
}

if($step == "send-user" and $text!="⚙️ Boshqarish"){
if($cid==$admin){
$lich = file_get_contents("stat/users.id");
$lichka = explode("\n",$lich);
foreach($lichka as $lichkalar){
$okuser=bot("CopyMessage",[
'chat_id'=>$lichkalar,
'from_chat_id'=>$cid,
'message_id'=>$mid
]);
}
}
}
if($okuser){
	$uz = substr_count($lich, "\n");
bot("sendmessage",[
'chat_id'=>$cid,
'text'=>"<b>✅ $uz ta foydalanuvchiga yuborildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel
]);
unlink("step/$cid.step");
exit();
}

//Manba: @FineCoders
//Dasturchi: @BuilderNet

?>