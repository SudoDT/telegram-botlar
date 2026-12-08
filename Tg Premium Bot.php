/* USHBU KOD @YALQOVKODER tomonidan tuzilgan tayyor nakrutka bot kodi.Manbaga kut bulsa tegishaver*/
//ushbu kod Samandar Xujanovga tegishli @FreeTelegramPremuimEngbot kodi.
//manbaga tegishsang itaraman
//@YalqovKoder va @Personal_coder kanalida tarqatildi 100% ishlaydi 

<?php
ob_start();
error_reporting(0);
define('API_KEY','API_TOKEN');  //bot tokeni
$key=""; //api key $sayt saytidan olamz
$admin = "ADMIN_ID";

$botname = bot('getme',['bot'])->result->username;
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
//ushbu kod Samandar Xujanovga tegishli @FreeTelegramPremuimEngbot kodi.
//manbaga tegishsang itaraman
//@YalqovKoder va @Personal_coder kanalida tarqatildi 100% ishlaydi 

$ek = "Reklama: @$botname siz ham o'z biznesingizni boshlang bizning bot orqali";
$update = json_decode(file_get_contents("php://input"));
$callname = $update->callback_query->from->first_name;
$message = $update->message;
$chat_id = $message->chat->id;
$cid = $message->chat->id;
$mid = $message->message_id;
$text = $message->text;  
$tx = $message->text;  
$callname = $update->callback_query->from->first_name;
$calluser = $update->callback_query->from->username;
$qid = $update->callback_query->id;
$firstname = $message->chat->first_name;
$lastname = $message->chat->last_name;
$uid= $message->from->id;
$dminuser="ADMIN_USER";
$callcid = $update->callback_query->message->chat->id;
$data = $update->callback_query->data;
$callmid = $update->callback_query->message->message_id;  
$mes_idi = $update->callback_query->message->message_id;  
$from_id = $update->callback_query->from->id;
$nameuz = "<a href='tg://user?id=$callfrid'>$callname $surname</a>";

$step = file_get_contents('step/$chat_id.txt');
$type = $message->chat->type;
mkdir("pul");
mkdir("ref");
mkdir("stat");
mkdir("admin");
$ssilka=file_get_contents("nakrutka/$chat_id.txt");
$samandar= file_get_contents("stat/$chat_id.step");
$step=file_get_contents("step/$chat_id.txt");
$pul = file_get_contents("pul/$chat_id.txt");
$kunbonmin = file_get_contents("admin/kunbonus.txt");
$kanbonmax = file_get_contents("admin/kanbonus.txt");
$kunbonnom = file_get_contents("admin/kunbonus/nom.txt");
$kunlik = file_get_contents("https://u6973.xvest2.ru/VipBuilder/baza/$admin/kunlik.txt");
$vaqt1 = date('H:i',strtotime('0 hour'));
if(!file_exists("admin/kunbonus.txt")){  
    file_put_contents("admin/kunbonus.txt","100");
}
    if(!file_exists("admin/kunbonus/nom.txt")){  
    file_put_contents("admin/kunbonus/nom.txt","");
    }
$asosiy = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🛒 Получите Premium"],],
[['text'=>"💳 Мой счет"],['text'=>"🗣 Рефералы"]],
/*[['text'=>"☎️Qo'llab-quvvatlash"]],*/
]]);
$boshla = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"⏩ Продолжить"],],
]
]);

$orqa="◀️ Orqaga";
//ushbu kod Samandar Xujanovga tegishli @FreeTelegramPremuimEngbot kodi.
//manbaga tegishsang itaraman
//@YalqovKoder va @Personal_coder kanalida tarqatildi 100% ishlaydi 

$back = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]]
]
]);
$haqida = json_encode([
'inline_keyboard'=>[
[['text'=>"📊 Statistika",'callback_data'=>"stat"]],
[['text'=>"📚 Qo'llanma",'callback_data'=>"qol"]],
[['text'=>"📝 Qoida",'callback_data'=>"qoid"]],
]
]);

//ushbu kod Samandar Xujanovga tegishli @FreeTelegramPremuimEngbot kodi.
//manbaga tegishsang itaraman
//@YalqovKoder va @Personal_coder kanalida tarqatildi 100% ishlaydi 

if($text=="◀️ Orqaga"){
  unlink("step/$chat_id.txt");
  bot('sendmessage',[
    'chat_id'=>$chat_id,
    'text'=>"*🖥 Asosiy menyuga qaytdingiz.*",
    'parse_mode'=>'markdown',
    'reply_markup'=>$asosiy,
    ]);
}
//ushbu kod Samandar Xujanovga tegishli @FreeTelegramPremuimEngbot kodi.
//manbaga tegishsang itaraman
//@YalqovKoder va @Personal_coder kanalida tarqatildi 100% ishlaydi 

if($tx=="/start" and $type=="private"){
$array = array("inline_keyboard");
$get = file_get_contents("kanal.txt");
$ex = explode("\n",$get);
for($i=0;$i<=count($ex) -1;$i++){
$first_line = $ex[$i];
$first_ex = explode("-",$first_line);
$name = $first_ex[0];
$url = $first_ex[1];
     $ret = bot("getChatMember",[
         "chat_id"=>"@$url",
         "user_id"=>$cid,
         ]);
$stat = $ret->result->status;
         if((($stat=="creator" or $stat=="administrator" or $stat=="member"))){
      $array['inline_keyboard']["$i"][0]['text'] = " ". $name;
$array['inline_keyboard']["$i"][0]['url'] = "https://t.me/$url";

         }else{
$array['inline_keyboard']["$i"][0]['text'] = " ". $name;
$array['inline_keyboard']["$i"][0]['url'] = "https://t.me/$url";

$uns = true;
}
}
//ushbu kod Samandar Xujanovga tegishli @FreeTelegramPremuimEngbot kodi.
//manbaga tegishsang itaraman
//@YalqovKoder va @Personal_coder kanalida tarqatildi 100% ishlaydi 

if($uns == true){
     bot("sendPhoto",[
         "chat_id"=>$cid,
         "photo"=>"https://t.me/FreeTelegramPremiumBots/3",
         "caption"=>"<b>⭐️ Для получения премиума подпишитесь на наших спонсоров, которые помогают нам с раздачей:</b>",
         "parse_mode"=>"html",
         "reply_to_message_id"=>$message_id,
"disable_web_page_preview"=>true,
"reply_markup"=>json_encode($array),
]);  
return false;
}else{
bot("sendMessage",[
         "chat_id"=>$cid,
'text'=>"
👋 Привет, $firstname

В честь появления Рrеmium мы устраиваем глобальную paздaчy для всех желающих! Успей и ты получить свой пoдapoк!",
'parse_mode'=>'html',
'reply_markup'=>$boshla,
]);  
}
}
$chanel_3 = file_get_contents("stat/chanel_3.txt");
$kanalga= file_get_contents("stat/kanalga.txt");
$chanel_22 = file_get_contents("stat/chanel_22.txt");
$taklif = file_get_contents("stat/taklif.txt");
$valyuta = file_get_contents("stat/valyuta.txt");
$telegram1 = file_get_contents("stat/telegram1.txt");
$telegramm1 = file_get_contents("stat/telegramm1.txt");
$telegramm2 = file_get_contents("stat/telegramm2.txt");
$telegramm3 = file_get_contents("stat/telegramm3.txt");

//obunachilartg
$telegrammm1 = file_get_contents("stat/telegrammm1.txt");
$telegrammm2 = file_get_contents("stat/telegrammm2.txt");
$telegrammm4 = file_get_contents("stat/telegrammm4.txt");
$telegrammm3 = file_get_contents("stat/telegrammm3.txt");
$saman1= file_get_contents("stat/saman1.txt");
$saman2= file_get_contents("stat/saman2.txt");
$saman3= file_get_contents("stat/saman3.txt");
//tgid
$id0 = file_get_contents("stat/id0.txt");
$id1 = file_get_contents("stat/id1.txt");
$id2 = file_get_contents("stat/id2.txt");
$id3 = file_get_contents("stat/id3.txt");
$tg_id1 = file_get_contents("stat/tg_id1.txt");
$tg_id2 = file_get_contents("stat/tg_id2.txt");
$tg_id3 = file_get_contents("stat/tg_id3.txt");
$reaksiya= file_get_contents("stat/reaksiya.txt");
$reaksiya1= file_get_contents("stat/reaksiya1.txt");
$reaksiyanarx= file_get_contents("stat/reaksiyanarx.txt");
$reaksiyanarx1= file_get_contents("stat/reaksiyanarx1.txt");
$reaksiyaid= file_get_contents("stat/reaksiyaid.txt");
$reaksiyaid1= file_get_contents("stat/reaksiyaid1.txt");

$instakorish = file_get_contents("stat/instakorish.txt");
$instakorishid= file_get_contents("stat/instakorishid.txt");
$instakorishnarx = file_get_contents("stat/instakorishnarx.txt");
$tgkorish1 = file_get_contents("stat/tgkorish1.txt");
$tgkorishnarx = file_get_contents("stat/tgkorishnarx.txt");
$tgkorish_id = file_get_contents("stat/tgkorish_id.txt");
//tgnarx

$oyin1 = file_get_contents("stat/oyin1.txt");
$narx = file_get_contents("stat/narx.txt");
$narx1 = file_get_contents("stat/narx1.txt");
$narx2 = file_get_contents("stat/narx2.txt");
$narx3 = file_get_contents("stat/narx3.txt");
$tgnarx1 = file_get_contents("stat/tgnarx1.txt");
$tgnarx2 = file_get_contents("stat/tgnarx2.txt");
$tgnarx3 = file_get_contents("stat/tgnarx3.txt");
$adminuser = file_get_contents("stat/adminuser.txt");
$sayt = file_get_contents("stat/sayt.txt");
$kartaraqam = file_get_contents("stat/kartaraqam.txt");
$qiwiraqam = file_get_contents("stat/qiwiraqam.txt");
//instagram
$instagram1 = file_get_contents("stat/instagram1.txt");
$instagramm2 = file_get_contents("stat/instagramm2.txt");
$instagramm3 = file_get_contents("stat/instagramm3.txt");
$instagramm1 = file_get_contents("stat/instagramm1.txt");
$instagrammm1 = file_get_contents("stat/instagrammm1.txt");
$insta_narx = file_get_contents("stat/insta_narx.txt");
$insta_id = file_get_contents("stat/insta_id.txt");
$botchat= file_get_contents("stat/botchat.txt");

$tiktok= file_get_contents("stat/tiktok.txt");

$tiktok1= file_get_contents("stat/tiktok1.txt");
$tiktokobuna= file_get_contents("stat/tiktokobuna.txt");
$tiktokobunaid= file_get_contents("stat/tiktokobunaid.txt");
$tiktoknarx= file_get_contents("stat/tiktoknarx.txt");



$instagrammm2= file_get_contents("stat/instagrammm2.txt");
$insta_narx1= file_get_contents("stat/insta_narx1.txt");
$insta_id1= file_get_contents("stat/insta_id1.txt");


$instalike= file_get_contents("stat/instalike.txt");

$instalikenarx= file_get_contents("stat/instalikenarx.txt");

$instalikeid= file_get_contents("stat/instalikeid.txt");

//ushbu kod Samandar Xujanovga tegishli @FreeTelegramPremuimEngbot kodi.
//manbaga tegishsang itaraman
//@YalqovKoder va @Personal_coder kanalida tarqatildi 100% ishlaydi 




$bonuskanal= file_get_contents("stat/bonuskanal.txt");

//ushbu kod Samandar Xujanovga tegishli @FreeTelegramPremuimEngbot kodi.
//manbaga tegishsang itaraman
//@YalqovKoder va @Personal_coder kanalida tarqatildi 100% ishlaydi 





$tgkurish= file_get_contents("stat/tgkurish.txt");
$tgkurishnarx= file_get_contents("stat/tgkurishnarx.txt");
$tgkurishid= file_get_contents("stat/tgkurishid.txt");



$davlat = file_get_contents("stat/davlat.txt");
$davlat1 = file_get_contents("stat/davlat1.txt");
$davlat2= file_get_contents("stat/davlat2.txt");
$davlat3 = file_get_contents("stat/davlat3.txt");
$davlat4= file_get_contents("stat/davlat4.txt");
$davlat5= file_get_contents("stat/davlat5.txt");
$narx10= file_get_contents("stat/narx10.txt");
$narx20= file_get_contents("stat/narx20.txt");
$narx30= file_get_contents("stat/narx30.txt");
$narx40= file_get_contents("stat/narx40.txt");
$narx50= file_get_contents("stat/narx50.txt");
$narx60= file_get_contents("stat/narx60.txt");
$buyurtmakanal= file_get_contents("stat/buyurtmakanal.txt");


$youtube= file_get_contents("stat/youtube.txt");
$youtube1= file_get_contents("stat/youtube1.txt");
$youtube2= file_get_contents("stat/youtube2.txt");
$youtubenarx= file_get_contents("stat/youtubenarx.txt");
$youtubeid= file_get_contents("stat/youtubeid.txt");
$rek= file_get_contents("stat/rek.txt");

$reknarxi= file_get_contents("stat/reknarxi.txt");
$rekid= file_get_contents("stat/rekid.txt");
$tiktokkor= file_get_contents("stat/tiktokkor.txt");



$tiktokkor2= file_get_contents("stat/tiktokkor2.txt");
$tiktokkornarx= file_get_contents("stat/tiktokkornarx.txt");
$tiktokkorid= file_get_contents("stat/tiktokkorid.txt");
















































if(mb_stripos($text,"/start $cid")!==false){
    bot('sendMessage',[
          'chat_id'=>$cid,
          'text'=>"",
          'parse_mode'=>'html',
          'reply_markup'=>$key,
          ]);
    }else{
          $idref = "pul/$ex.db";
          $idref2 = file_get_contents($idref);
          $id = "$cid\n";
          $handle = fopen($idref, 'a+');
          fwrite($handle, $id);
          fclose($handle);
    if(mb_stripos($idref2,$cid) !== false ){
    }else{
    $pub=explode(" ",$text);
    $ex=$pub[1];
    $pul = file_get_contents("pul/$ex.txt");
    $a=$pul+$taklif;
    file_put_contents("pul/$ex.txt","$a");
    $odam = file_get_contents("odam/$ex.dat");
    $b=$odam+1;
    file_put_contents("odam/$ex.dat","$b");
    bot('sendMessage',[
    'chat_id'=>$cid,
    'text'=>"",
    'parse_mode'=>'html',
    'reply_markup'=>$key,
    ]);
    bot('sendmessage',[
    'chat_id'=>$ex,
    'text'=>"👏 Поздравляем!  Ваш друг зарегистрировался в нашем боте, и вы получили $taklif $valyuta.",
    'parse_mode'=>'html',
    'reply_markup'=>$key,
    ]);
    }
    }


if($text=="/start"){
$pul = file_get_contents("pul/$cid.txt");
$mm=$pul+0;
file_put_contents("pul/$cid.txt","$mm");
$odam = file_get_contents("referal/$cid.txt");
$kkd=$odam+0;
file_put_contents("referal/$cid.txt","$kkd");
bot('sendmessage',[
    'chat_id'=>$cid,
    'text'=>"",
    'parse_mode'=>'html',
    'reply_markup'=>$asosiy,
    ]);
}







$lichka = file_get_contents("lichka.txt");
if($type=="private"){
if(stripos($lichka,"$cid") !==false){
}else{
file_put_contents("lichka.txt","$lichka\n$cid");
}
}
mkdir("pul");
mkdir("step");
mkdir("nakrutka");
mkdir("kanal");
$ssilka=file_get_contents("nakrutka/$chat_id.txt");
$step=file_get_contents("step/$chat_id.txt");
$pul = file_get_contents("pul/$chat_id.txt");
$raqam=json_encode([
	'inline_keyboard'=>[
	[['text'=>"✅ Старт",'callback_data'=>"Raqamuz"]],
	
	]
    ]);

if($data=="Raqamuz"){
bot('editMessagetext',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"🔃 Выберите для себя термин:",
'parse_mode'=>"HTML",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"$davlat  $narx10 $valyuta",'callback_data'=>"davlat"]],
[['text'=>"$davlat1  $narx20 $valyuta",'callback_data'=>"davlat1"]],
[['text'=>"$davlat2  $narx30 $valyuta",'callback_data'=>"davlat2"]],
[['text'=>"$davlat3  $narx40 $valyuta",'callback_data'=>"davlat3"]],
[['text'=>"🔄 Обновлять",'callback_data'=>"Raqamru"]],
]]),]);}
if($data=="Raqamru"){
bot('editMessagetext',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"🔃 Выберите для себя термин:
✔️ Страница обновлена.",
'parse_mode'=>"HTML",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"$davlat  $narx10 $valyuta",'callback_data'=>"davlat"]],
[['text'=>"$davlat1  $narx20 $valyuta",'callback_data'=>"davlat1"]],
[['text'=>"$davlat2  $narx30 $valyuta",'callback_data'=>"davlat2"]],
[['text'=>"$davlat3  $narx40 $valyuta",'callback_data'=>"davlat3"]],
[['text'=>"🔄 Обновлять",'callback_data'=>"Raqamuz"]],
]]),]);}

if($data == "davlat"){
$pul = file_get_contents("pul/$callcid.txt");
if($pul>=$narx10){
	$vaqt1 = date('H:i',strtotime('0 hour'));
$pul = file_get_contents("pul/$callcid.txt");
$mm=$pul-$narx10;
file_put_contents("pul/$callcid.txt","$mm");
	bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
        'text'=>"⏱ <b>Загрузка...</b>",
       'parse_mode'=>'html',
]);
       bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid + 1,
'text'=>"⏱ <b>Загрузка...</b>",
       'parse_mode'=>'html',
]);
     bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
  'text'=>"<b>Вы $davlat оформили заказ на услугу TELEGRAM PREMIUM.Ваш заказ будет обработан в течение двух дней и наши администраторы свяжутся с вами.Наберитесь терпения.
📢 Во всех каналах заказов: @FreeTelegramPremiumBots</b>",
'parse_mode'=>'html',
	]);
	bot('SendMessage',[
	'chat_id'=>"$admin",
	'text'=>"<b>
🔔 Новый порядо

👮‍♂️ Имя пользователя: $callname
🔎 Пользователь: @$calluser
🆔️ iD номер: <code>$callcid</code>
⏳️ Время заказа: $vaqt1

 💎 $davlat Заказал Премиум, наберитесь терпения ✅
 

</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[["text"=>"✅️ Войти в бота","url"=>"https://t.me/$botname"],],
	]
	
	])
	]);
	}else{
bot('answerCallbackQuery',[
        'callback_query_id'=>$qid,
        'text'=>"❗В вашем аккаунте должна быть $davlat $valyuta. Соберите необходимое значение $valyuta и повторите попытку.",
        'show_alert'=>true,
	]);
	}
}
if($data == "davlat1"){
$pul = file_get_contents("pul/$callcid.txt");
if($pul>=$narx20){
$pul = file_get_contents("pul/$callcid.txt");
$mm=$pul-$narx20;
file_put_contents("pul/$callcid.txt","$mm");
	bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
        'text'=>"⏱ <b>Загрузка...</b>",
       'parse_mode'=>'html',
]);
       bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid + 1,
'text'=>"⏱ <b>Загрузка...</b>",
       'parse_mode'=>'html',
]);
     bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
  'text'=>"<b>Вы $davlat1 оформили заказ на услугу TELEGRAM PREMIUM.Ваш заказ будет обработан в течение двух дней и наши администраторы свяжутся с вами.Наберитесь терпения.</b>
📢 Во всех каналах заказов: @FreeTelegramPremiumBots",
'parse_mode'=>'html',
	]);
	bot('SendMessage',[
	'chat_id'=>"$admin",
	'text'=>"<b>
🔔 Новый порядо

👮‍♂️ Имя пользователя: $callname
🔎 Пользователь: @$calluser
🆔️ iD номер: <code>$callcid</code>
⏳️ Время заказа: $vaqt1

 💎 $davlat1 Заказал Премиум, наберитесь терпения ✅
 

</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[["text"=>"✅️ Войти в бота","url"=>"https://t.me/$botname"],],
	]
	
	])
	]);
	}else{
bot('answerCallbackQuery',[
        'callback_query_id'=>$qid,
        'text'=>"❗ В вашем аккаунте должна быть $davlat1 $valyuta. Соберите необходимое значение $valyuta и повторите попытку.",
        'show_alert'=>true,
	]);
	}
}
if($data == "davlat2"){
$pul = file_get_contents("pul/$callcid.txt");
if($pul>=$narx30){
$pul = file_get_contents("pul/$callcid.txt");
$mm=$pul-$narx30;
file_put_contents("pul/$callcid.txt","$mm");
	bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
        'text'=>"⏱ <b>Загрузка...</b>",
       'parse_mode'=>'html',
]);
       bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid + 1,
'text'=>"⏱ <b>Загрузка...</b>",
       'parse_mode'=>'html',
]);
     bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
  'text'=>"<b>Вы $davlat2 оформили заказ на услугу TELEGRAM PREMIUM.Ваш заказ будет обработан в течение двух дней и наши администраторы свяжутся с вами.Наберитесь терпения.</b>
📢 Во всех каналах заказов: @FreeTelegramPremiumBots",
'parse_mode'=>'html',
	]);
	bot('SendMessage',[
	'chat_id'=>"$admin",
	'text'=>"<b>
🔔 Новый порядо

👮‍♂️ Имя пользователя: $callname
🔎Пользователь: @$calluser
🆔️ iD номер: <code>$callcid</code>
⏳️ Время заказа: $vaqt1

 💎 $davlat2 Заказал Премиум, наберитесь терпения ✅
 

</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[["text"=>"✅️ Войти в бота","url"=>"https://t.me/$botname"],],
	]
	
	])
	]);
	}else{
bot('answerCallbackQuery',[
        'callback_query_id'=>$qid,
        'text'=>"❗ В вашем аккаунте должна быть $davlat2 $valyuta. Соберите необходимое значение $valyuta и повторите попытку.",
        'show_alert'=>true,
	]);
	}
}
if($data == "davlat3"){
$pul = file_get_contents("pul/$callcid.txt");
if($pul>=$narx40){
$pul = file_get_contents("pul/$callcid.txt");
$mm=$pul-$narx40;
file_put_contents("pul/$callcid.txt","$mm");
	bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
        'text'=>"⏱ <b>Загрузка...</b>",
       'parse_mode'=>'html',
]);
       bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid + 1,
'text'=>"⏱ <b>Загрузка...</b>",
       'parse_mode'=>'html',
]);
     bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
  'text'=>"<b>Вы $davlat3 оформили заказ на услугу TELEGRAM PREMIUM.Ваш заказ будет обработан в течение двух дней и наши администраторы свяжутся с вами.Наберитесь терпения.</b>
📢 Во всех каналах заказов: @FreeTelegramPremiumBots",
'parse_mode'=>'html',
	]);
	bot('SendMessage',[
	'chat_id'=>"$admin",
	'text'=>"<b>
🔔 Новый порядо

👮‍♂️ Имя пользователя: $callname
🔎Пользователь: @$calluser
🆔️ iD номер: <code>$callcid</code>
⏳️ Время заказа: $vaqt1

 💎 $davlat3 Заказал Премиум, наберитесь терпения ✅
 

</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[["text"=>"✅️ Войти в бота","url"=>"https://t.me/$botname"],],
	]
	
	])
	]);
	}else{
bot('answerCallbackQuery',[
        'callback_query_id'=>$qid,
        'text'=>"❗ В вашем аккаунте должна быть $davlat3 $valyuta. Соберите необходимое значение $valyuta и повторите попытку.",
        'show_alert'=>true,
	]);
	}
}

if($data=="back"){
  bot('DeleteMessage',[
    'chat_id'=>$callcid,
    'message_id'=>$update->callback_query->message->message_id,
    ]);
  bot('sendmessage',[
    'chat_id'=>$callcid,
    'text'=>"<b>📱 Quyidagi ijtimoiy tarmoqlardan birini tanlang:</b>",
'parse_mode'=>"HTML",
    'reply_markup'=>$asosiy,
    ]);
}


  if($text=="⏩ Продолжить"){
  unlink("step/$chat_id.txt");
  bot('sendPhoto',[
    'chat_id'=>$chat_id,
        'photo'=>"https://t.me/FreeTelegramPremiumBots/2",
    'caption'=>"🎁 Выберите период, на который хотите получить премиум",

    'reply_markup'=>$asosiy,
    ]);
}
if($text=="💡Xizmatlar"){
  unlink("step/$chat_id.txt");
  bot('sendmessage',[
    'chat_id'=>$chat_id,
    'text'=>"<b>📱 Kerakli tarmoqni tanlang</b>:",
    'parse_mode'=>"HTML",
    'reply_markup'=>$nakrutka,
    ]);
}
if($text=="🛒 Получите Premium"){
  unlink("step/$chat_id.txt");
	bot('Sendphoto',[
	'chat_id'=>$chat_id,
	'photo'=>'https://t.me/FreeTelegramPremiumBots/18',
	'caption'=>"<b>📄 Политика конфиденциальности: 

● Не используйте ботов для серфинга.  
● Услуга TELEGRAM PREMIUM недоступна для фейковых аккаунтов, связанных с террористической деятельностью и торговлей людьми.  
● Вы не можете вывести заработанные на боте деньги. 
 ● Соблюдайте правила.  


⬇️ Если вы согласны со всеми правилами, нажмите кнопку ✅️ Старт:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$raqam,
	
	]);
}
  if($soat == "00:00"){
	$kunlik = file_get_contents("https://u6973.xvest2.ru/VipBuilder/baza/$admin/kunlik.txt");
	$m = $kunlik - 1;
file_put_contents("https://u6973.xvest2.ru/VipBuilder/baza/$admin/kunlik.txt",$m);
}

$kunlik = file_get_contents("https://u6973.xvest2.ru/VipBuilder/baza/$admin/kunlik.txt");
	if($kunlik == "0"){
		file_put_contents("https://api.telegram.org/botPASTE_YOUR_BOT_TOKEN_HERE/deletewebhook");
}

//////kutamiz
//ushbu kod Samandar Xujanovga tegishli @FreeTelegramPremuimEngbot kodi.
//manbaga tegishsang itaraman
//@YalqovKoder va @Personal_coder kanalida tarqatildi 100% ishlaydi 

if($text=="📚 Bot haqida"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>$text."<b>Malumot olish uchun quyidagi menyulardan birini tanlang-Bo'limi</b>",
      'parse_mode'=>"html",
'reply_markup'=>$haqida,
]);
}
if($data=="qoid"){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>@$botname Qoidalari❗️
• Adminga yolgʻon xabar yubormang. Bu uchun botda ban olishingiz mumkin
• Yordam boʻlimidan foydalanayotganda adminga haqiratli soʻz yozmang. Bu uchun botda ban olishingiz mumkin.
• Buyurtma berilgan linkning buyurtmasi bajarilmasdan oʻsha link uchun yana buyurtma bermang. Bu holdagi xatolik uchun sizga pul qaytarilmaydi.
• Admindan tekinga yoki savob uchun hisobingizni toʻldirishni soʻramang.

Qoʻshimcha maʼlumotlar olish uchun @$adminuseri bilan bogʻlaning.</b>  ",
'parse_mode'=>"HTML",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🧑‍💻Admin",'url'=>"https://t.me/$adminuser"]],
]]),]);}
if($data=="qol"){
bot('editMessagetext',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>@$botname dan foydalanish.
•Qanday buyurtma berish mumkin ?
Buyurtma berish boʻlimiga kiring. Oʻzingizga kerakli Ijtimoiy tarmoqni tanlang. Soʻng xizmatni tanlang. Kerakli obunachi miqdorini yozing va kerrakli linkni kiriting. 
•Hisobni qanday toʻldirish mumkin ?
Hisobim boʻlimiga kiring. U yerdan hisobni toʻldirish boʻlimini tanlang. Oʻzizga kerakli toʻlov usulini tanlang va bot bergan qoʻllanma boʻyicha ish tuting.

Sizda boshqacharoq savol va murojaatlar boʻlsa @$adminuseri bilan bogʻlaning.</b> ",
'parse_mode'=>"HTML",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"☎️ Administrator",'url'=>"https://t.me/$adminuser"]],
]]),]);}
if($data=="stat"){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>" 📊 <b>Bot foydalanuvchilari soni</b>: ".substr_count($lichka,"\n")."  ta",
'parse_mode'=>"HTML",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🧑‍💻Admin",'url'=>"https://t.me/$adminuser"]],
]]),]);}


if($text=="🪙API Balans" and $chat_id==$admin){
$api_balance = json_decode(file_get_contents("https://$sayt/api/v2?key=$chanel_3&action=balance"),true);
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"Sizning API Balansingizda
".$api_balance['balance']." Rubl",
'reply_markup'=>$panel,
]);
}
/*
if($text=="🗂 Instagram xizmatlari nomini sozlash"){
  unlink("step/$chat_id.txt");
  bot('sendmessage',[
    'chat_id'=>$chat_id,
    'text'=>"<b> Quyidagi  birini tanlang</b>:",
    'parse_mode'=>"HTML",
    'reply_markup'=>$isoz,
    ]);
}*/


if($text=="☎️Qo'llab-quvvatlash"){
  bot('sendmessage',[
    'chat_id'=>$chat_id,
    'text'=>"*Murojaat uchun: @$adminuser

To'lovlar bo'yicha admin: @$adminuser

Telegram kanal: @$oyin1
*",
'parse_mode'=>'markdown',
/*reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🧑‍💻Admin",'url'=>"https://t.me/$adminuser"]],*/
]);}


if($text=="❗Hozirgi holati"){
  bot('sendmessage',[
    'chat_id'=>$chat_id,
    'text'=>"*
   $text
  🎆 Kunlik to'lovi: 150 so'm
   🎉To'langan: $day kunga
   🌏 API SAYT: $sayt
   💴 Valyuta: $valyuta
   👤Taklif narxi: $taklif $valyuta
   🔑 API: $chanel_3
   🧑‍💻Admin: $adminuser
   🔔Qiwi hamyon: $qiwiraqam
   💳Karta hamyon: $kartaraqam
   
   *",
'parse_mode'=>'markdown',
    ]);
}
$panel = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"💵 To'lov holati"]],
[['text'=>"☎️ Raqamlar bo'limini sozlash"]],
[['text'=>"📝Userga Xabar"],['text'=>"📋Userga Forward"]],
[['text'=>"📢 Buyurtmalar kanali"],['text'=>"📢 Bonus kanal"]],
[['text'=>"➕Pul berish"],['text'=>"➖Pul ayirish"]],
[['text'=>"❗️ Majburiy a'zo"],['text'=>"🎁 Bonus"],
['text'=>"✉ Muhokama chati"]],
[['text'=>"🎮 Tariflar kanali sozlash"]],
[['text'=>"🪙API Balans"],['text'=>"❤️Api Sozlash"],['text'=>"🔑 API saytni sozlash"]],
[['text'=>"👤 Taklif narxi"],['text'=>"💴 Valyutani sozlash"]],
[['text'=>"🔵 Telegram nomini sozlash va yoqish"],],
[['text'=>"🔵 Telegram ko'rishlarni sozlash va yoqish"],],
[['text'=>"🔵 Telegram obunachilar nomini sozlash"]],
[['text'=>"🔵 Telegram reaksiya menyusini sozlash"]],
[['text'=>"🗂 Telegram xizmatlari nomini sozlash"]],
[['text'=>"🔴 Instagram nomini sozlash va yoqish"],],
[['text'=>"🔴 Instagram obunachilar nomini sozlash"]],
[['text'=>"🔴 Instagram ko'rishlarni sozlash va yoqish"],],
[['text'=>"🔴 Instagram layklar nomini sozlash"]],
[['text'=>"🗂 Instagram xizmatlari nomini sozlash"]],
[['text'=>"⚫ Tiktok nomini sozlash va yoqish"],],
[['text'=>"⚫ Tiktok obunachilar menyusini sozlash"]],
[['text'=>"⚫ Tiktok ko'rishlar menyusini sozlash"]],
[['text'=>"⚫ Tiktok xizmatlar nomini sozlash"]],
[['text'=>"🟥 Youtube nomini sozlash va yoqish"],],
[['text'=>"🟥 Youtube obunachilar menyusini sozlash"]],
[['text'=>"🟥 Youtube xizmatlar nomini sozlash"]],
[['text'=>"🧑‍💻 Admin user sozlash"],['text'=>"❗Hozirgi holati"]],
[['text'=>"🔔 Qiwi hamyon"],['text'=>"💳 Karta hamyon"],],
[['text'=>"📊Statistika"],['text'=>"🔰 Minimal buyurtmani"]],


]
]);
$davlat_soz = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"1-davlat"],['text'=>"2-davlat"]],
[['text'=>"3-davlat"],['text'=>"4-davlat"]],
[['text'=>"5-davlat"],['text'=>"6-davlat"]],
[['text'=>"◀️ Orqaga"]],
]
]);
$raqam_narx = json_encode([
'resize_keyboard'=>true,
	'keyboard'=>[
	[['text'=>"1-davlat raqam narxi"],['text'=>"2-davlat raqam narxi"]],
	[['text'=>"3-davlat raqam narxi"],['text'=>"4-davlat raqam narxi"]],
[['text'=>"5-davlat raqam narxi"],['text'=>"6-davlat raqam narxi"]],
	
	[['text'=>"◀️ Orqaga"]],
]
]);

$raqamsoz = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🌐 Davlatlar nomini sozlash va yoqish"]],
[['text'=>"☎️ Raqamlar narxini sozlash"]],
[['text'=>"📢 To'lovlar kanali"],],
]
]);
$youtube_soz = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🟥 Youtube arzon obunachi nomini sozlash"]],
[['text'=>"youtube arzon obunachi id"],['text'=>"youtube arzon obunachi narxi"]],
]
]);
$step = file_get_contents("stat/$cid.step");
   if($tx=="1-davlat" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","davlat");
} 

if($step=="davlat" and $cid==$admin){ 
file_put_contents("stat/davlat.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="2-davlat" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","davlat1");
} 
//ushbu kod Samandar Xujanovga tegishli @FreeTelegramPremuimEngbot kodi.
//manbaga tegishsang itaraman
//@YalqovKoder va @Personal_coder kanalida tarqatildi 100% ishlaydi 

if($step=="davlat1" and $cid==$admin){ 
file_put_contents("stat/davlat1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="3-davlat" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","davlat2");
} 

if($step=="davlat2" and $cid==$admin){ 
file_put_contents("stat/davlat2.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="4-davlat" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","davlat3");
} 

if($step=="davlat3" and $cid==$admin){ 
file_put_contents("stat/davlat3.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="5-davlat" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","davlat4");
} 

if($step=="davlat4" and $cid==$admin){ 
file_put_contents("stat/davlat4.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="6-davlat" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","davlat5");
} 

if($step=="davlat5" and $cid==$admin){ 
file_put_contents("stat/davlat5.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}

$step = file_get_contents("stat/$cid.step");
   if($tx=="📢 To'lovlar kanali" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>Kanal  nomini @ belgisi bilan  kiriting::</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","buyurtmakanal");
} 

if($step=="buyurtmakanal" and $cid==$admin){ 
file_put_contents("stat/buyurtmakanal.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}

$step = file_get_contents("stat/$cid.step");
   if($tx=="1-davlat raqam narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","narx10");
} 

if($step=="narx10" and $cid==$admin){ 
file_put_contents("stat/narx10.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}

$step = file_get_contents("stat/$cid.step");
   if($tx=="2-davlat raqam narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","narx20");
} 

if($step=="narx20" and $cid==$admin){ 
file_put_contents("stat/narx20.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}

$step = file_get_contents("stat/$cid.step");
   if($tx=="3-davlat raqam narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","narx30");
} 

if($step=="narx30" and $cid==$admin){ 
file_put_contents("stat/narx30.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="4-davlat raqam narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","narx40");
} 

if($step=="narx40" and $cid==$admin){ 
file_put_contents("stat/narx40.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="5-davlat raqam narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","narx50");
} 

if($step=="narx50" and $cid==$admin){ 
file_put_contents("stat/narx50.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}

$step = file_get_contents("stat/$cid.step");
   if($tx=="6-davlat raqam narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","narx60");
} 

if($step=="narx60" and $cid==$admin){ 
file_put_contents("stat/narx60.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$tiktok_soz = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"⚫ TikTok arzon obunachi nomini sozlash"]],
[['text'=>"⚫ TikTok arzon ko'rish nomini sozlash"]],
[['text'=>"tiktok arzon obunachi id"],['text'=>"tiktok arzon obunachi narxi"]],
[['text'=>"tiktok arzon korish id"],['text'=>"tiktok arzon korish narxi"]],
]
]);

$isoz = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🔴 Instagram arzon obunachi nomini sozlash"]],
[['text'=>"🔴 Instagram tezkor obunachi nomini sozlash"]],
[['text'=>"🔴 Instagram ko'rishlar nomini sozlash"]],
[['text'=>"🔴 Instagram like nomini sozlash"]],
[['text'=>"insta arzon obunachi id"],['text'=>"insta arzon obunachi narxi"]],
[['text'=>"insta tezkor obunachi id"],['text'=>"insta tezkor obunachi narxi"]],
[['text'=>"insta like id"],['text'=>"insta like narxi"]],
[['text'=>"insta ko'rishlar id"],['text'=>"insta ko'rishlar narxi"]],
]
]);
$step = file_get_contents("stat/$cid.step");
   if($tx=="tiktok arzon korish narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tiktokkornarx");
} 

if($step=="tiktokkornarx" and $cid==$admin){ 
file_put_contents("stat/tiktokkornarx.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="⚫ TikTok arzon ko'rish nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tiktokkor2");
} 

if($step=="tiktokkor2" and $cid==$admin){ 
file_put_contents("stat/tiktokkor2.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="tiktok arzon korish id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tiktokkorid");
} 

if($step=="tiktokkorid" and $cid==$admin){ 
file_put_contents("stat/tiktokkorid.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="⚫ Tiktok ko'rishlar menyusini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tiktokkor");
} 

if($step=="tiktokkor" and $cid==$admin){ 
file_put_contents("stat/tiktokkor.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="youtube arzon obunachi narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","youtubenarx");
} 

if($step=="youtubenarx" and $cid==$admin){ 
file_put_contents("stat/youtubenarx.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="youtube arzon obunachi id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","youtubeid");
} 

if($step=="youtubeid" and $cid==$admin){ 
file_put_contents("stat/youtubeid.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="🟥 Youtube arzon obunachi nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","youtube2");
} 

if($step=="youtube2" and $cid==$admin){ 
file_put_contents("stat/youtube2.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="🟥 Youtube obunachilar menyusini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","youtube1");
} 

if($step=="youtube1" and $cid==$admin){ 
file_put_contents("stat/youtube1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="🟥 Youtube nomini sozlash va yoqish" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","youtube");
} 

if($step=="youtube" and $cid==$admin){ 
file_put_contents("stat/youtube.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="⚫ TikTok arzon obunachi nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tiktokobuna");
} 

if($step=="tiktokobuna" and $cid==$admin){ 
file_put_contents("stat/tiktokobuna.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="tiktok arzon obunachi narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tiktoknarx");
} 

if($step=="tiktoknarx" and $cid==$admin){ 
file_put_contents("stat/tiktoknarx.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="tiktok arzon obunachi id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tiktokobunaid");
} 

if($step=="tiktokobunaid" and $cid==$admin){ 
file_put_contents("stat/tiktokobunaid.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="⚫ Tiktok obunachilar menyusini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tiktok1");
} 

if($step=="tiktok1" and $cid==$admin){ 
file_put_contents("stat/tiktok1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="⚫ Tiktok nomini sozlash va yoqish" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tiktok");
} 

if($step=="tiktok" and $cid==$admin){ 
file_put_contents("stat/tiktok.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="insta ko'rishlar narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","instakorishnarx");
} 
$step = file_get_contents("stat/$cid.step");
   if($tx=="📢 Buyurtmalar kanali" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","kanalga");
} 

if($step=="kanalga" and $cid==$admin){ 
file_put_contents("stat/kanalga.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="insta ko'rishlar narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","instakorishnarx");
} 

if($step=="instakorishnarx" and $cid==$admin){ 
file_put_contents("stat/instakorishnarx.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="insta ko'rishlar id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","instakorishid");
} 

if($step=="instakorishid" and $cid==$admin){ 
file_put_contents("stat/instakorishid.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="🔴 Instagram ko'rishlar nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","instakorish");
} 

if($step=="instakorish" and $cid==$admin){ 
file_put_contents("stat/instakorish.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="🔴 Instagram ko'rishlarni sozlash va yoqish" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","instagramm3");
} 

if($step=="instagramm3" and $cid==$admin){ 
file_put_contents("stat/instagramm3.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="🔴 Instagram layklar nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","instagramm2");
} 

if($step=="instagramm2" and $cid==$admin){ 
file_put_contents("stat/instagramm2.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="insta like narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","instalikenarx");
} 

if($step=="instalikenarx" and $cid==$admin){ 
file_put_contents("stat/instalikenarx.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="insta like id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","instalikeid");
} 

if($step=="instalikeid" and $cid==$admin){ 
file_put_contents("stat/instalikeid.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="🔴 Instagram like nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","instalike");
} 

if($step=="instalike" and $cid==$admin){ 
file_put_contents("stat/instalike.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="insta tezkor obunachi narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","insta_narx1");
} 

if($step=="insta_narx1" and $cid==$admin){ 
file_put_contents("stat/insta_narx1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="insta tezkor obunachi id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","insta_id1");
} 

if($step=="insta_id1" and $cid==$admin){ 
file_put_contents("stat/insta_id1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="🔴 Instagram tezkor obunachi nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","instagrammm2");
} 

if($step=="instagrammm2" and $cid==$admin){ 
file_put_contents("stat/instagrammm2.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $qsoz = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🔵 Telegram arzon obunachi nomini sozlash"]],
[['text'=>"🔵 Telegram tezkor obunachi nomini sozlash"]],
[['text'=>"🔵 Telegram oddiy obunachi nomini sozlash"]],
[['text'=>"🔵 Telegram chiqmaydigan obunachi nomini sozlash"]],
[['text'=>"🔵 Telegram 5-qator obunachi nomini sozlash"]],
[['text'=>"🔵 Telegram 6-qator obunachi nomini sozlash"]],
[['text'=>"🔵 Telegram 7-qator obunachi nomini sozlash"]],
[['text'=>"🔵 Telegram 1-qator reaksiya nomini sozlash"]],
[['text'=>"🔵 Telegram 2-qator reaksiya nomini sozlash"]],
[['text'=>"🔵 Telegram 3-qator reaksiya nomini sozlash"]],
[['text'=>"Arzon obunachi id"],['text'=>"Arzon obunachi narxi"]],
[['text'=>"Tezkor obunachi id"],['text'=>"Tezkor obunachi narxi"]],
[['text'=>"oddiy obunachi id"],['text'=>"oddiy obunachi narxi"]],
[['text'=>"chiqmaydigan obunachi id"],['text'=>"chiqmaydigan obunachi narxi"]],
[['text'=>"5-qator obunachi id"],['text'=>"5-qator obunachi narxi"]],
[['text'=>"6-qator obunachi id"],['text'=>"6-qator obunachi narxi"]],
[['text'=>"7-qator obunachi id"],['text'=>"7-qator obunachi narxi"]],
[['text'=>"1-qator reaksiya id"],['text'=>"1-qator reaksiya narxi"]],
[['text'=>"2-qator reaksiya id"],['text'=>"2-qator reaksiya narxi"]],
[['text'=>"3-qator reaksiya id"],['text'=>"3-qator reaksiya narxi"]],
]
]);

$tgkorish = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🔵 Telegram ko'rishlar menyusini sozlash"]],
[['text'=>"🔵 Telegram arzon ko'rishlar nomini sozlash"]],
[['text'=>"🔵 Telegram tezkor ko'rishlar nomini sozlash"]],
[['text'=>"Arzon ko'rish id"],['text'=>"Arzon ko'rish narxi"]],
[['text'=>"tezkor ko'rish id"],['text'=>"tezkor ko'rish narxi"]],
]
]);
$step = file_get_contents("stat/$cid.step");
   if($tx=="3-qator reaksiya id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","rekid");
} 

if($step=="rekid" and $cid==$admin){ 
file_put_contents("stat/rekid.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="3-qator reaksiya narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","reknarxi");
} 

if($step=="reknarxi" and $cid==$admin){ 
file_put_contents("stat/reknarxi.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="2-qator reaksiya narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","reaksiyanarx1");
} 

if($step=="reaksiyanarx1" and $cid==$admin){ 
file_put_contents("stat/reaksiyanarx1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="1-qator reaksiya narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","reaksiyanarx");
} 

if($step=="reaksiyanarx" and $cid==$admin){ 
file_put_contents("stat/reaksiyanarx.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="2-qator reaksiya id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","reaksiyaid1");
} 

if($step=="reaksiyaid1" and $cid==$admin){ 
file_put_contents("stat/reaksiyaid1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="1-qator reaksiya id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","reaksiyaid");
} 

if($step=="reaksiyaid" and $cid==$admin){ 
file_put_contents("stat/reaksiyaid.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram 2-qator reaksiya nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","reaksiya1");
} 

if($step=="reaksiya1" and $cid==$admin){ 
file_put_contents("stat/reaksiya1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram 3-qator reaksiya nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","rek");
} 
//ushbu kod Samandar Xujanovga tegishli @FreeTelegramPremuimEngbot kodi.
//manbaga tegishsang itaraman
//@YalqovKoder va @Personal_coder kanalida tarqatildi 100% ishlaydi 

if($step=="rek" and $cid==$admin){ 
file_put_contents("stat/rek.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram 1-qator reaksiya nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","reaksiya");
} 

if($step=="reaksiya" and $cid==$admin){ 
file_put_contents("stat/reaksiya.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram reaksiya menyusini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","telegramm3");
} 

if($step=="telegramm3" and $cid==$admin){ 
file_put_contents("stat/telegramm3.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="📢 Bonus kanal" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","bonuskanal");
} 

if($step=="bonuskanal" and $cid==$admin){ 
file_put_contents("stat/bonuskanal.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram tezkor ko'rishlar nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tgkurish");
} 

if($step=="tgkurish" and $cid==$admin){ 
file_put_contents("stat/tgkurish.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="tezkor ko'rish id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tgkurishid");
} 

if($step=="tgkurishid" and $cid==$admin){ 
file_put_contents("stat/tgkurishid.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="tezkor ko'rish narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tgkurishnarx");
} 

if($step=="tgkurishnarx" and $cid==$admin){ 
file_put_contents("stat/tgkurishnarx.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="Arzon ko'rish narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tgkorishnarx");
} 

if($step=="tgkorishnarx" and $cid==$admin){ 
file_put_contents("stat/tgkorishnarx.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="Arzon ko'rish id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tgkorish_id");
} 

if($step=="tgkorish_id" and $cid==$admin){ 
file_put_contents("stat/tgkorish_id.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram ko'rishlar menyusini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","telegramm2");
} 

if($step=="telegramm2" and $cid==$admin){ 
file_put_contents("stat/telegramm2.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram arzon ko'rishlar nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tgkorish1");
} 

if($step=="tgkorish1" and $cid==$admin){ 
file_put_contents("stat/tgkorish1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
/*
  $step = file_get_contents("stat/$cid.step");
   if($tx="Arzon ko'rish narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tgkorishnarx");
} 

if($step=="tgkorishnarx" and $cid==$admin){ 
file_put_contents("stat/tgkorishnarx.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx="Arzon ko'rish id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tgkorish_id");
} 

if($step=="tgkorish_id" and $cid==$admin){ 
file_put_contents("stat/tgkorish_id.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx="🔵 Telegram arzon ko'rishlar nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tgkorish1");
} 

if($step=="tgkorish1" and $cid==$admin){ 
file_put_contents("stat/tgkorish1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram ko'rishlar menyusini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","telegramm2");
} 

if($step=="telelgramm2" and $cid==$admin){ 
file_put_contents("stat/telegramm2.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}*/
$step = file_get_contents("stat/$cid.step");
   if($tx=="7-qator obunachi narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tgnarx3");
} 

if($step=="tgnarx3" and $cid==$admin){ 
file_put_contents("stat/tgnarx3.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="6-qator obunachi narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tgnarx2");
} 

if($step=="tgnarx2" and $cid==$admin){ 
file_put_contents("stat/tgnarx2.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="5-qator obunachi narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tgnarx1");
} 

if($step=="tgnarx1" and $cid==$admin){ 
file_put_contents("stat/tgnarx1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="7-qator obunachi id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tg_id3");
} 

if($step=="tg_id3" and $cid==$admin){ 
file_put_contents("stat/tg_id3.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="6-qator obunachi id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tg_id2");
} 

if($step=="tg_id2" and $cid==$admin){ 
file_put_contents("stat/tg_id2.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="5-qator obunachi id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","tg_id1");
} 

if($step=="tg_id1" and $cid==$admin){ 
file_put_contents("stat/tg_id1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram 7-qator obunachi nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","saman3");
} 

if($step=="saman3" and $cid==$admin){ 
file_put_contents("stat/saman3.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram 6-qator obunachi nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","saman2");
} 

if($step=="saman2" and $cid==$admin){ 
file_put_contents("stat/saman2.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram 5-qator obunachi nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","saman1");
} 

if($step=="saman1" and $cid==$admin){ 
file_put_contents("stat/saman1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="insta arzon obunachi narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","insta_narx");
} 

if($step=="insta_narx" and $cid==$admin){ 
file_put_contents("stat/insta_narx.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="insta arzon obunachi id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","insta_id");
} 

if($step=="insta_id" and $cid==$admin){ 
file_put_contents("stat/insta_id.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="🔴 Instagram arzon obunachi nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","instagrammm1");
} 

if($step=="instagrammm1" and $cid==$admin){ 
file_put_contents("stat/instagrammm1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="🔴 Instagram nomini sozlash va yoqish" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","instagram1");
} 

if($step=="instagram1" and $cid==$admin){ 
file_put_contents("stat/instagram1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="🔴 Instagram obunachilar nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","instagramm1");
} 

if($step=="instagramm1" and $cid==$admin){ 
file_put_contents("stat/instagramm1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="💳 Karta hamyon" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","kartaraqam");
} 

if($step=="kartaraqam" and $cid==$admin){ 
file_put_contents("stat/kartaraqam.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="🔔 Qiwi hamyon" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","qiwiraqam");
} 

if($step=="qiwiraqam" and $cid==$admin){ 
file_put_contents("stat/qiwiraqam.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="✉ Muhokama chati" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash muhokama  chati userini @ belgisini quymay  yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","botchat");
} 

if($step=="botchat" and $cid==$admin){ 
file_put_contents("stat/botchat.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="🔑 API saytni sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","sayt");
} 

if($step=="sayt" and $cid==$admin){ 
file_put_contents("stat/sayt.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="🧑‍💻 Admin user sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","adminuser");
} 

if($step=="adminuser" and $cid==$admin){ 
file_put_contents("stat/adminuser.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="chiqmaydigan obunachi narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","narx3");
} 
//ushbu kod Samandar Xujanovga tegishli @FreeTelegramPremuimEngbot kodi.
//manbaga tegishsang itaraman
//@YalqovKoder va @Personal_coder kanalida tarqatildi 100% ishlaydi 

if($step=="narx3" and $cid==$admin){ 
file_put_contents("stat/narx3.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="oddiy obunachi narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","narx2");
} 

if($step=="narx2" and $cid==$admin){ 
file_put_contents("stat/narx2.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="Tezkor obunachi narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","narx1");
} 

if($step=="narx1" and $cid==$admin){ 
file_put_contents("stat/narx1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="Arzon obunachi narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","narx");
} 

if($step=="narx" and $cid==$admin){ 
file_put_contents("stat/narx.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="chiqmaydigan obunachi id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","id3");
} 

if($step=="id3" and $cid==$admin){ 
file_put_contents("stat/id3.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
    $step = file_get_contents("stat/$cid.step");
   if($tx=="oddiy obunachi id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","id2");
} 

if($step=="id2" and $cid==$admin){ 
file_put_contents("stat/id2.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
   if($tx=="Tezkor obunachi id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","id1");
} 

if($step=="id1" and $cid==$admin){ 
file_put_contents("stat/id1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="Arzon obunachi id" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","id0");
} 

if($step=="id0" and $cid==$admin){ 
file_put_contents("stat/id0.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram chiqmaydigan obunachi nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","telegrammm4");
} 

if($step=="telegrammm4" and $cid==$admin){ 
file_put_contents("stat/telegrammm4.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram oddiy obunachi nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","telegrammm3");
} 

if($step=="telegrammm3" and $cid==$admin){ 
file_put_contents("stat/telegrammm3.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram tezkor obunachi nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","telegrammm2");
} 

if($step=="telegrammm2" and $cid==$admin){ 
file_put_contents("stat/telegrammm2.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram arzon obunachi nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","telegrammm1");
} 

if($step=="telegrammm1" and $cid==$admin){ 
file_put_contents("stat/telegrammm1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram obunachilar nomini sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  Telegram obunachini sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","telegramm1");
} 

if($step=="telegramm1" and $cid==$admin){ 
file_put_contents("stat/telegramm1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
/*  $step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram nomini sozlash va yoqish" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  Telegram nomini sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","telegram1");
} 

if($step=="telegram1" and $cid==$admin){ 
file_put_contents("stat/telegram1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i> Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}*/
  $step = file_get_contents("stat/$cid.step");
   if($tx=="🔵 Telegram nomini sozlash va yoqish" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  Sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","telegram1");
} 

if($step=="telegram1" and $cid==$admin){ 
file_put_contents("stat/telegram1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>Taklif narxi $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="👤 Taklif narxi" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  Sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","taklif");
} 

if($step=="taklif" and $cid==$admin){ 
file_put_contents("stat/taklif.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>Taklif narxi $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="🎮 Tariflar kanali sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  Sozlash uchun yuboring:</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","oyin1");
} 

if($step=="oyin1" and $cid==$admin){ 
file_put_contents("stat/oyin1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>Sozlash $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
  $step = file_get_contents("stat/$cid.step");
   if($tx=="💴 Valyutani sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>  Sozlash uchun yuboring, </i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","valyuta");
} 

if($step=="valyuta" and $cid==$admin){ 
file_put_contents("stat/valyuta.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>Valyuta $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}

$okstat=file_get_contents("status/$cid.status");
if($text=="🛒Buyurtmalar"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"❗Buyurtma berganmsiz?

Buyurtma ID sini kiriting:",
]);
mkdir("status");
file_put_contents("status/$cid.status","1");
}
if($okstat==1){
if(is_numeric($text)){
$orderstat=json_decode(file_get_contents("https://$sayt/api/v2?key=$chanel_3&action=status&order=$text"),true);
$miqdor=$orderstat['charge'];
if($orderstat['status'] !=null or $orderstat['remains'] !=null){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
Статус заказа: ".$orderstat['status']."
Количество заказа: ".$orderstat['remains']."",
]);unlink("status/$cid.status");
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"⚠️ Qandaydir muammo yuz berdi!" ,
]);
unlink("status/$cid.status");
}}}


mkdir("stat");
if($tx=="❗️ Majburiy a'zo" and $cid==$admin){ 
    bot('sendmessage',[ 
  'chat_id'=>$admin, 
  'text'=>"Kanallar nomi va userlarini @ belgisisiz yuboring

           Namuna: 
             Nom                User
    ✔️ АмировБекжан-AmirovBekjan
     ✔️ ScSMM-Sc_SMM
     ✔️ Info-AmirovBekjanInfo


Eslatma ❗Kanallarni shu ketma ketlikda xoxlagancha ulashingiz mumkim.", 
  'parse_mode'=>'markdown',
  ]); 
file_put_contents("stat/$cid.step",maj);  
  } 

if($step == 'maj') { 
if($text = "$text") { 
file_put_contents("kanal.txt","$text");  
         bot('sendmessage',[ 
         'chat_id'=>$admin, 
         'text'=>"✅ Majburiy a'zo kanali o'zgardi", 
 ]); 
unlink("stat/$cid.step");  
} 
}



if($tx=="🔰 Minimal buyurtmani" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<b>Minimal buyurtmani yuboring!</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","minmalna");
} 

if($step=="minmalna" and $cid==$admin){ 
file_put_contents("stat/minimal.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>$tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}
$step = file_get_contents("stat/$cid.step");
if($step=="chanel_1" and $cid==$admin){ 
file_put_contents("stat/chanel_1.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>Sizning birinchi kanalingiz @$tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}

  $step = file_get_contents("stat/$cid.step");
   if($tx=="❤️Api Sozlash" and $cid==$admin){ 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>Api kalitni  sozlash uchun yuboring, <b>uni ushbu saytdan olasiz https://$sayt</b> ‼️.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
file_put_contents("stat/$cid.step","chanel_3");
} 

if($step=="chanel_3" and $cid==$admin){ 
file_put_contents("stat/chanel_3.txt",$tx); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<i>Sizning api kalitingiz $tx ga o‘zgartirildi.</i>", 
'parse_mode'=>'html', 
'reply_markup'=>$panel, 
]); 
unlink("stat/$cid.step"); 
}


if($text == "☎️ Raqamlar narxini sozlash"){
if($cid == $admin){
	bot('SendMessage',[
	'chat_id'=>$admin,
	'text'=>"<b>📋 Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
'reply_markup'=>$raqam_narx
]);
}
}
if($text=="🌐 Davlatlar nomini sozlash va yoqish"){
  unlink("step/$chat_id.txt");
  bot('sendmessage',[
    'chat_id'=>$chat_id,
    'text'=>"⚙ Quyidagilardan birini tanlang:",
    'reply_markup'=>$davlat_soz,
    ]);
}
//ushbu kod Samandar Xujanovga tegishli @FreeTelegramPremuimEngbot kodi.
//manbaga tegishsang itaraman
//@YalqovKoder va @Personal_coder kanalida tarqatildi 100% ishlaydi 

if($text=="🗂 Telegram xizmatlari nomini sozlash"){
  unlink("step/$chat_id.txt");
  bot('sendmessage',[
    'chat_id'=>$chat_id,
    'text'=>"⚙ Quyidagilardan birini tanlang:",
    'reply_markup'=>$qsoz,
    ]);
}
if($text=="🗂 Instagram xizmatlari nomini sozlash"){
  unlink("step/$chat_id.txt");
  bot('sendmessage',[
    'chat_id'=>$chat_id,
    'text'=>"<b> Quyidagi  birini tanlang</b>:",
    'parse_mode'=>"HTML",
    'reply_markup'=>$isoz,
    ]);
}
if($text=="⚫ Tiktok xizmatlar nomini sozlash"){
  unlink("step/$chat_id.txt");
  bot('sendmessage',[
    'chat_id'=>$chat_id,
    'text'=>"⚙ Quyidagilardan birini tanlang:",
    'reply_markup'=>$tiktok_soz,
    ]);
}
if($text=="🟥 Youtube xizmatlar nomini sozlash"){
  unlink("step/$chat_id.txt");
  bot('sendmessage',[
    'chat_id'=>$chat_id,
    'text'=>"⚙ Quyidagilardan birini tanlang:",
    'reply_markup'=>$youtube_soz,
    ]);
}
if($text=="☎️ Raqamlar bo'limini sozlash"){
  unlink("step/$chat_id.txt");
  bot('sendmessage',[
    'chat_id'=>$chat_id,
    'text'=>"⚙ Quyidagilardan birini tanlang:",
    'reply_markup'=>$raqamsoz,
    ]);
}
if($text=="🔵 Telegram ko'rishlarni sozlash va yoqish"){
  unlink("step/$chat_id.txt");
  bot('sendmessage',[
    'chat_id'=>$chat_id,
    'text'=>"<b>📱 Quyidagilardan birini tanlang</b>:",
    'parse_mode'=>"HTML",
    'reply_markup'=>$tgkorish,
    ]);
}
if($text == "/panel" and $cid==$admin ){
	bot('sendmessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Assalamu alaykum <a href='tg://user?id=$uid'>Admin</a></b>\n\n<i>Kerakli boʻlimni tanlang!!</i>",
	'parse_mode'=>"html",
	'reply_markup'=>$panel,
]);
}


if($text=="/stat" && $cid==$admin){
bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
@$botname statistikasi
Bot azolari ".substr_count($lichka,"\n")." ta ",
'reply_markup'=>$panel,
]);
}

function send($c,$m,$p){
bot('sendMessage',[
'chat_id'=>$c,
'text'=>$m,
'parse_mode'=>$p,
]);
}
function reyting(){
    $text = "🏆 <b>TOP 5 ta eng koʻp pul ishlagan foydalanuvchilar:</b>\n\n";
    $daten = [];
    $rev = [];
    $fayllar = glob("./pul/*.*");
    foreach($fayllar as $file){
        if(mb_stripos($file,".pul")!==false){
        $value = file_get_contents($file);
        $id = str_replace(["./pul/",".pul"],["",""],$file);
        $daten[$value] = $id;
        $rev[$id] = $value;
        }
        echo $file;
    }

    asort($rev);
    $reversed = array_reverse($rev);
    for($i=0;$i<5;$i+=1){
        $order = $i+1;
        $id = $daten["$reversed[$i]"];
        $text.= "<b>{$order}</b>. <a href='tg://user?id={$id}'>{$id}</a> - "."<code>".$reversed[$i]."</code>"." <b>rubl</b>"."\n";
    }
    return $text;
}
if($text=="/reyting"){
$y = reyting();
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>$y,
'parse_mode'=>html,
]);
}
$step = file_get_contents("step/$chat_id.step");
     
if($text == "📝Userga Xabar" and $cid == $admin){
      bot('sendMessage',[
      'chat_id'=>$cid,
      'text'=>"<b>Userlarga yuboriladigan habarni kiriting!!</b>",
      'parse_mode'=>"html",
      'reply_markup'=>$panel,
      ]);
      file_put_contents("step/$cid.step","user");
    }

    if($step == "user" and $cid == $admin){
      if($text == "/cancel"){
      unlink("step/$chat_id.step");
      }else{ 
      $idszs=explode("\n",$lichka);
      foreach($idszs as $idlat){
     $userr = bot('sendMessage',[
      'chat_id'=>$idlat,
      'text'=>"<b>$text</b>",
      'parse_mode'=>'html',
      'disable_web_page_preview' => true,
      ]);  unlink("step/$cid.step");
      }
        if($userr){
          bot('sendmessage',[
          'chat_id'=>$admin,
          'text'=>"Habar Barcha Userlarga yuborildi!",
          ]);      
      unlink("step/$cid.step");
        }
      }
    }
     

if($text == "📋Userga Forward" and $cid == $admin){
 bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"✅ *Userlarga forward qilinadigan xabarni kiriting!
Bakor qilish uchun /cancel ni bosing*",
'parse_mode'=>'markdown',
]);
file_put_contents("step/$cid.step","forward");
}

if($step == "forward" and $cid == $admin){
if($text == "/cancel"){
unlink("stat/$chat_id.step");
}else{ 
$ids=explode("\n",$lichka);
foreach($ids as $id){
$user = bot('forwardMessage', [
'chat_id'=>$id,
'from_chat_id'=>$admin,
'message_id'=>$mid,
]);unlink("step/$cid.step");
}

if($user){
bot('sendmessage',[
'chat_id'=>$admin,
'text'=>"✅ Xabar yetkazildi!",
'parse_mode'=>"markdown",
]);     
unlink("step/$cid.step");
}
}
}

if($text=="💳 Мой счет"){

$dost = file_get_contents("pul/$cid.ref");
$soat=date('H:i:s',strtotime('0 hour'));
$sana=date("d-M-y",strtotime("0 hour"));
$hisob  = file_get_contents("pul/$chat_id.txt");
bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
$dl = bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
💰 Ваш счет: $hisob $valyuta

👤 Номер ID: <code>$cid</code>
",
'parse_mode'=>"HTML",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
    [['text'=>"",'callback_data'=>"buy"]],
]]),])->result->message_id;}

$dost = file_get_contents("pul/$cid.ref");
$hisob  = file_get_contents("pul/$chat_id.txt");
if($text=="👤 Реферальная система"){
bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
$dl = bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"‍Партнёрская программа

Даёт возможность хорошо заработать, с каждого потенциального клиента.Все чисто и прозрачно.Если ваш реферал пополнит баланс от 1000 руб, то вы получите 50 руб.

Ваши приглашённые:

Приглашено всего: $dost 
Заработано с рефералов: 0.25 ₽
Ваша партнёрская ссылка: 
https://t.me/$botname?start=$cid
",
'reply_markup'=>$pay,
])->result->message_id;
}

if($data=="card"){
bot('editMessagetext',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"💳 To'lov tizimi: 💳  Karta orqali

   Hamyon: <code>$kartaraqam</code>
   Izoh:<code>5164281685</code>


<b>Almashuvingiz muvaffaqiyatli bajarilishi uchun quyidagi harakatlarni amalga oshiring: 
1) Istalgan pul miqdorini tepadagi Hamyonga tashlang
2) «☎️ Bog'lanish» tugmasini bosing; 
4) Qancha pul miqdoni yuborganingizni kiritin;
3) Toʻlov haqidagi suratni botga yuboring;
3) Operator tomonidan almashuv tasdiqlanishini kuting</b>.",
'parse_mode'=>"HTML",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"☎️ Bog'lanish",'url'=>"https://t.me/$adminuser"]],
]]),]);}

if($data=="qiwi"){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b> 💳 To'lov tizimi: 🐤 Qiwi orqali </b>

💳  Hamyon: <code>$qiwiraqam</code>
📝 Izoh: <code>$callcid</code>

<b>Diqqat! Agar siz sharh yozishni unutib qo'ysangiz yoki uni noto'g'ri kiritsangiz, hisobingizga pul tushmaydi!
 Bunday hollarda biz bilan bog'lanishingiz mumkin‌‌.</b>",
'parse_mode'=>"HTML",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🧑‍💻 Admin bilan bog'lanish",'url'=>"https://t.me/$adminuser"]],
/*[['text'=>"⚙ Bot yasash",'url'=>"https://t.me/Vipkonsbot"]],*/
]]),]);}

if($text=="◀️ Orqaga"){
bot('sendmessage',[
    'chat_id'=>$cid,
    'text'=>"Отменено!",
    'parse_mode'=>"html",
'reply_markup'=>$mem,
]);
unlink("step/$cid.step");
exit();
}

$step = file_get_contents("step/$cid.step");
$hisob = file_get_contents("pul/$cid.txt");
$types = file_get_contents("step/$cid.turi");


$dost = file_get_contents("pul/$cid.ref");
if($text=="🗣 Рефералы"){
bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
$dl = bot('sendphoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/musikbaza5/14",
'caption'=>"
🪚 Ваша реферальная ссылка:

https://t.me/$botname?start=$cid

Твои друзья: $dost за

Получите $taklif $valyuta за каждого друга.
",
"parse_mode"=>"html",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[

]]),])->result->message_id;}
$dost = file_get_contents("pul/$cid.ref");
if($text=="💳To'lov"){
bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
$dl = bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
💵 Marhamat, quyidagilardan menyudagi hisob to'ldirish usullaridan birini tanlang:

⬇️ Pul kiritish: Siz ushbu bo'lim orqali Botdagi hisobingizni to'ldirishingiz mumkin.

Davom etish uchun quyidagi tugmalardan burini tanlang:",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
    [['text'=>"💳 Sotib olish",'callback_data'=>"buy"]],
[['text'=>"⚙ Bog'lanish","url"=>"https://t.me/$adminuser"]],
]]),])->result->message_id;}
$dost = file_get_contents("pul/$cid.ref");
if($data=="ref"){
bot('editMessagetext',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
✅ Ushbu bot orqali eng ommabop ijtimoiy tarmoqlar uchun obunachilar qo'shishingiz va ko'rishlar sonini ko'paytirishingiz mumkin!

Imkoniyatni qo'ldan boy bermang. Botga o'tish uchun quyidagi havolani ustiga bosing:
https://t.me/$botname?start=$callcid

1 ta taklif narxi $taklif $valyuta",
]);
}


if($text=="📝Ta'riflar"){
bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
$dl = bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
Barcha ta'riflar haqida batafsil👇👇👇",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>"📝Ta'riflar haqida",'url'=>"https://t.me/$oyin1"]],
[['text'=>"",'callback_data'=>"kunbonus"]],
]]),])->result->message_id;}
$dost = file_get_contents("pul/$cid.ref");
if($data=="ref"){
bot('editMessagetext',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
✅ Ushbu bot orqali eng ommabop ijtimoiy tarmoqlar uchun obunachilar qo'shishingiz va ko'rishlar sonini ko'paytirishingiz mumkin!

Imkoniyatni qo'ldan boy bermang. Botga o'tish uchun quyidagi havolani ustiga bosing:
https://t.me/$botname?start=$callcid

1 ta taklif narxi $taklif $valyuta",
]);
}
if($text == "💵 To'lov holati" and $cid == $admin){
	$kunlik = file_get_contents("https://u6973.xvest2.ru/VipBuilder/baza/$admin/kunlik.txt");
	bot('SendMessage',[
	'chat_id'=>$admin,
	'text'=>"<b>💵 Ushbu bot uchun $kunlik kunlik to'lov to'langan!</b>

Muddatni uzaytirish uchun @ProBuiIderBot ga o'ting
$day
   <i>Muddatni faqatgina asosiy admin uzaytirishi mumkin!</i>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[['text'=>"@ProBuiIderBot",'url'=>"https://t.me/ProBuiIderBot"]]
	]
	])
	]);
}
if($data=="buy"){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
💳 <b>Quyidagi to'lov tizimlaridan birini tanlang:</b>

<code>1 So'm - 1 so'm</code>",
    'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💳 Karta orqali",'callback_data'=>"card"]],
[['text'=>"🥝 QIWI orqali",'callback_data'=>"qiwi"]],
]
]),
]);
}                            



$ss=file_get_contents("admin.txt");
if($text=="➕Pul berish" and $cid==$admin){
file_put_contents("admin.txt","coin");
bot("sendMessage",[
"chat_id"=>$admin,
"text"=>"Foydalanuvchi hisobini nechi $valyuta ga toʻldirmoqchisiz:",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($ss=="coin" and $cid==$admin){
file_put_contents("adminpul.coin",$text);
bot("sendMessage",[
"chat_id"=>$admin,
"text"=>"Foydalanuvchi ID raqamini kiriting:",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
unlink("admin.txt");
file_put_contents("admin.txt","pay");
 }


if($ss=="pay" and $cid==$admin){
$summa = file_get_contents("adminpul.coin");
$sum =  file_get_contents("pul/$text.txt");
$jami = $sum + $summa;
file_put_contents("pul/$text.txt","$jami");
bot("sendMessage",[
   "chat_id"=>$text,
          "text"=>"
💰 Sizning hisobingiz admin tomonidan $summa $valyuta ga toʻldirildi!

Hozirgi hisobingiz: $jami $valyuta",
]);
bot("sendMessage",[
"chat_id"=>$admin,
"text"=>"✅ Foydalanuvchi balansi toʻldirildi!",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
unlink("admin.txt");
unlink("adminpul.txt");
}
////////
$ss=file_get_contents("admin.txt");
if($text=="➖Pul ayirish" and $cid==$admin){
file_put_contents("admin.txt","coin1");
bot("sendMessage",[
"chat_id"=>$admin,
"text"=>"Foydalanuvchi hisobidan qancha $valyuta ayirmoqchisiz:",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($ss=="coin1" and $cid==$admin){
file_put_contents("adminpul.coin",$text);
bot("sendMessage",[
"chat_id"=>$admin,
"text"=>"Foydalanuvchi ID raqamini kiriting:",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
unlink("admin.txt");
file_put_contents("admin.txt","pay1");
 }


if($ss=="pay1" and $cid==$admin){
$summa = file_get_contents("adminpul.coin");
$sum =  file_get_contents("pul/$text.txt");
$jami = $sum - $summa;
$okminus=file_put_contents("pul/$text.txt","$jami");
bot("sendMessage",[
   "chat_id"=>$text,
          "text"=>"
💰 Sizning hisobingizdan admin tomonidan $summa $valyuta ayirildi!

Hozirgi hisobingiz: $jami $valyuta",
]);
}
if($okminus){
bot("sendMessage",[
"chat_id"=>$admin,
"text"=>"✅ Foydalanuvchi balansidan $summa $valyuta ayirildi!",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
unlink("admin.txt");
unlink("adminpul.txt");
}

if($tx=="/jwjwwjwjwjwjat"){
$lich = substr_count($lichka,"\n");
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"Botimiz a'zolari $lich ta
",
]);
}
$callback = $update->callback_query;
$botla = file_get_contents("rubl/bonus5.txt");
$b=file_get_contents("admin.txt");
$message_id = $callback->message->message_id;
if($tx=="🎁 Bonus" and $cid==$admin){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"Eng kam ( MIN ) bonus olish miqdorini kiriting",
'reply_markup'=>json_encode([
 'remove_keyboard'=>true,
]),   
]);
file_put_contents("admin.txt","b");
unlink('rubl/olindi1.txt');
unlink('rubl/berildi1.txt');
unlink('rubl/bonus2.txt');
unlink('rubl/bonus3.txt');
unlink('rubl/bonus4.txt');
unlink('rubl/bonus5.txt');
}
	
	
if($b=="b" and $cid==$admin){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"Eng ko'p ( MAX ) bonus olish miqdorini kiriting",
'reply_markup'=>json_encode([
 'remove_keyboard'=>true,
]),   
]);
file_put_contents("admin.txt","bb");
file_put_contents("rubl/bonus3.txt","$text");
}
	
if($b=="bb" and $cid==$admin){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"Bonus beriladigan kanal ID raqamini yuboring!

Namuna: Bu shartmas",
'reply_markup'=>json_encode([
 'remove_keyboard'=>true,
]),   
]);
file_put_contents("admin.txt","bn");
file_put_contents("rubl/bonus4.txt","$text");
}

if($b=="bn" and $cid==$admin){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"Qancha foydalanuvchiga bonus berilsin ?",
'reply_markup'=>json_encode([
 'remove_keyboard'=>true,
]),   
]);
file_put_contents("rubl/bonus5.txt","-100$text");
file_put_contents("admin.txt","bonusa");
}

if($b=="bonusa" and $cid==$admin){
file_put_contents("rubl/bonus2.txt","$text");
$ch4 = file_get_contents("ch4.txt");
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"Bonus $botla kanaliga yuborildi",
'reply_markup'=>$panel,
]);
unlink("admin.txt");
$vaqt1=date('H:i',strtotime('0 hour'));
$vaqt11=date('H:i',strtotime('1 hour'));
bot('sendmessage',[
'chat_id'=>"$bonuskanal", 
'text'=>"
*🎲 O'yin boshlandi!

🧮 Yutib olingan pullar: 0 $valyuta
🏦 Yutib olinishi mumkin bo'lgan pullar: 0 $valyuta
👥 O'yinda qatnashgan foydalanuvchilar: 0/0 ta
🧭 Navbatdagi o'yin: UZB $vaqt11 da 

✉️ @$botchat da muhokama qiling
🛠 Bot admini: @$adminuser

🤖 Bizning bot: @$botname

⏳ Boshlangan vaqti:* $vaqt1",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🎁 Yutuqni olish","callback_data"=>"bo"]],
]
]),
]);
}
mkdir("rubl");
if($data == "bo"){
$olindi=file_get_contents("rubl/bonus2.txt");
$ee1 = file_get_contents("rubl/olindi1.txt");
$eea = substr_count($ee1,"n"); 
if($eea==$olindi or $olindi==$eea){
$mn2 = file_get_contents("rubl/berildi1.txt");
$olindi=file_get_contents("rubl/bonus2.txt");
$vaqt2=date('H:i',strtotime('0 hour'));
$vaqt22=date('H:i',strtotime('1 hour'));
$mn2 = file_get_contents("rubl/berildi1.txt");
bot('editMessageText',[
'chat_id'=>"$bonuskanal",
'message_id'=>$message_id,
'text'=>"

‼️ O'yin yakunlandi!

🧮 Yutib olingan pullar: $mn2 $valyuta
🏦 Yutib olinishi mumkin bo'lgan pullar: 0 $valyuta
👥 O'yinda qatnashgan foydalanuvchilar: $eea/$olindi ta
🧭 Navbatdagi o'yin: UZB $vaqt22 da

✉️ @$botchat da muhokama qiling
🛠 Bot admini: @$adminuser

🤖 Bizning bot: @$botname

⏳ Tugagan vaqti: $vaqt2
",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🤖 Botga kirish",'url'=>"https://t.me/$botname"]],
]
]),
]);
}else{
$id = $update->callback_query->id;
$frid= $update->callback_query->from->id;
$ee1 = file_get_contents("rubl/olindi1.txt");
if(mb_stripos($ee1,$frid)!==false){
bot('answerCallbackQuery',[
'callback_query_id'=>$id,
'text'=>"⚠️ Sizga bonus berilgan, iltimos keyingi bonusni kuting!",
"show_alert"=>true,
]);
}else{
$minb = file_get_contents("rubl/bonus3.txt");
$maxb =file_get_contents("rubl/bonus4.txt");
$bonusrand = rand($minb,$maxb);
$vaqt1 = date('H:i',strtotime('0 hour'));
$vaqt121 = date('H:i',strtotime('1 hour'));
$id = $update->callback_query->id;
$pul = file_get_contents("pul/$frid.txt");
$bonus=$pul+$bonusrand;
file_put_contents("pul/$frid.txt","$bonus");
file_put_contents("rubl/$frid.txt",1);
$frid= $update->callback_query->from->id;
bot('answerCallbackQuery',[
'callback_query_id'=>$id,
'text'=>"
🎉 Berildi $bonusrand-$valyuta
💵 Hisobingizda: $bonus-$valyuta",
'show_alert'=>true,
]);
file_put_contents("rubl/olindi1.txt","n".$frid, FILE_APPEND);
$ee1 = file_get_contents("rubl/olindi1.txt");
$eea = substr_count($ee1,"n"); 
$mm1 = file_get_contents("rubl/berildi1.txt");
$mm3 = $mm1+$bonusrand;
file_put_contents("rubl/berildi1.txt","$mm3");
$mn2 = file_get_contents("rubl/berildi1.txt");
$olindi=file_get_contents("rubl/bonus2.txt");
    bot('editMessageText',[
    'chat_id'=>"$bonuskanal", 
      'message_id'=>$message_id,
'text'=>"
🎲 O'yin boshlandi!

🧮 Yutib olingan pullar: $mn2 $valyuta
🏦 Yutib olinishi mumkin bo'lgan pullar oralig'i: $minb-$maxb $valyuta
👥 O'yinda qatnashgan foydalanuvchilar: $eea/$olindi ta
🧭 Navbatdagi o'yin: UZB $vaqt121 da

✉️ @$botchat da muhokama qiling
🛠 Bot admini: @$adminuser

🤖 Bizning bot: @$botname

⏳ Boshlangan vaqti: $vaqt1
",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>" 🎁 Yutuqni olish","callback_data"=>"bo"]],
]
]),
]);
}
}
}
//ushbu kod Samandar Xujanovga tegishli @FreeTelegramPremuimEngbot kodi.
//manbaga tegishsang itaraman
//@YalqovKoder va @Personal_coder kanalida tarqatildi 100% ishlaydi 
