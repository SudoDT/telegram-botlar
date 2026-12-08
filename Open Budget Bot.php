<?php
ob_start();
error_reporting(0);
date_Default_timezone_set('Asia/Tashkent');

define("API_KEY",'API_TOKEN');

$admin = "ADMIN_ID";

/* Salom!

Dasturchi: @API_KEY
Kod @education_coders kanalida tarqatildi */

$bot = bot('getme',['bot'])->result->username;
$botname = bot('getme',['bot'])->result->first_name;
$user = file_get_contents("tizim/user.txt");

function joinchat($id){
global $mid;
$array = array("inline_keyboard");
$get = file_get_contents("tizim/kanal.txt");
$ex = explode("\n",$get);
if($get == null){
return true;
}else{
for($i=0;$i<=count($ex) -1;$i++){
$first_line = $ex[$i];
$first_ex = explode("-",$first_line);
$name = $first_ex[0];
$url = $first_ex[1];
     $ret = bot("getChatMember",[
         "chat_id"=>"@$url",
         "user_id"=>$id,
         ]);
$stat = $ret->result->status;
         if((($stat=="creator" or $stat=="administrator" or $stat=="member"))){
      $array['inline_keyboard']["$i"][0]['text'] = "✅ ". $name;
$array['inline_keyboard']["$i"][0]['url'] = "https://t.me/$url";
         }else{
$array['inline_keyboard']["$i"][0]['text'] = "❌ ". $name;
$array['inline_keyboard']["$i"][0]['url'] = "https://t.me/$url";
$uns = true;
}
}
$array['inline_keyboard']["$i"][0]['text'] = "🔄 Tekshirish";
$array['inline_keyboard']["$i"][0]['callback_data'] = "result";
if($uns == true){
     bot('sendMessage',[
         'chat_id'=>$id,
         'text'=>"⚠️ <b>Botdan foydalanish uchun, quyidagi kanallarga obuna bo'ling:</b>",
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode($array),
]);
return false;
}else{
return true;
}
}
}

function getAdmin($chat){
$url = "https://api.telegram.org/bot".API_KEY."/getChatAdministrators?chat_id=@".$chat;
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

$API_KEY = json_decode(file_get_contents('php://input'));
$message = $API_KEY->message;
$cid = $message->chat->id;
$name = $message->chat->first_name;
$tx = $message->text;
$step = file_get_contents("step/$cid.step");
$mid = $message->message_id;
$type = $message->chat->type;
$text = $message->text;
$uid= $message->from->id;
$name = $message->from->first_name;
$familya = $message->from->last_name;
$bio = $message->from->about;
$username = $message->from->username;
$chat_id = $message->chat->id;
$message_id = $message->message_id;
$reply = $message->reply_to_message->text;
$nameru = "<a href='tg://user?id=$uid'>$name $familya</a>";

//inline uchun metodlar
$data = $API_KEY->callback_query->data;
$qid = $API_KEY->callback_query->id;
$id = $API_KEY->inline_query->id;
$query = $API_KEY->inline_query->query;
$query_id = $API_KEY->inline_query->from->id;
$cid2 = $API_KEY->callback_query->message->chat->id;
$mid2 = $API_KEY->callback_query->message->message_id;
$callfrid = $API_KEY->callback_query->from->id;
$callname = $API_KEY->callback_query->from->first_name;
$calluser = $API_KEY->callback_query->from->username;
$surname = $API_KEY->callback_query->from->last_name;
$about = $API_KEY->callback_query->from->about;
$nameuz = "<a href='tg://user?id=$callfrid'>$callname $surname</a>";

if(file_get_contents("tugma/key1.txt")){
}else{
if(file_put_contents("tugma/key1.txt","🗣 Ovoz berish"));
}
if(file_get_contents("tugma/key2.txt")){
}else{
if(file_put_contents("tugma/key2.txt","💰 Hisobim"));
}
if(file_get_contents("tugma/key3.txt")){
}else{
if(file_put_contents("tugma/key3.txt","🏆 Reyting"));
}
if(file_get_contents("tugma/key4.txt")){
}else{
if(file_put_contents("tugma/key4.txt",'👫 Referal'));
}
if(file_get_contents("tugma/key5.txt")){
}else{
if(file_put_contents("tugma/key5.txt","💌 Biz bilan aloqa"));
}
/*
Dasturchi: @API_KEY

Manbaga tegilmasin.
*/
if(file_get_contents("tizim/user.txt")){
}else{
if(file_put_contents("tizim/user.txt",'Kiritilmagan'));
}
if(file_get_contents("tizim/promo.txt")){
}else{
if(file_put_contents("tizim/promo.txt",'Kiritilmagan'));
}
if(file_get_contents("tizim/referal.txt")){
}else{
if(file_put_contents("tizim/referal.txt",'1000'));
}
if(file_get_contents("tizim/ovoz.txt")){
}else{
if(file_put_contents("tizim/ovoz.txt",'5000'));
}
if(file_get_contents("tizim/valyuta.txt")){
}else{
if(file_put_contents("tizim/valyuta.txt","so'm"));
}

if(file_get_contents("tizim/reklama.txt")){
}else{
if(file_put_contents("tizim/reklama.txt","Yoqilgan"));
}

if(file_get_contents("tizim/min.txt")){
}else{
if(file_put_contents("tizim/min.txt","5000"));
}

if(file_get_contents("tizim/url.txt")){
}else{
if(file_put_contents("tizim/url.txt","nulls"));
}

if(file_get_contents("ovoz/$cid.txt")){
}else{
if(file_put_contents("ovoz/$cid.txt","0"));
}
$key1 = file_get_contents("tugma/key1.txt");
$key2 = file_get_contents("tugma/key2.txt");
$key3 = file_get_contents("tugma/key3.txt");
$key4 = file_get_contents("tugma/key4.txt");
$key5 = file_get_contents("tugma/key5.txt");

$test = file_get_contents("step/test.txt");
$test1 = file_get_contents("step/test1.txt");
$test2 = file_get_contents("step/test2.txt");

$turi = file_get_contents("tizim/turi.txt");
$addition = file_get_contents("tizim/$test/addition.txt");
$wallet = file_get_contents("tizim/$test/wallet.txt");

$pul = file_get_contents("pul/$cid.txt");
$pul = file_get_contents("pul/$cid2.txt");
$odam = file_get_contents("odam/$cid.dat");
$odam = file_get_contents("odam/$cid2.dat");
$ovozz = file_get_contents("ovoz/$cid.txt");
$ovozz = file_get_contents("ovoz/$cid2.txt");
$ban = file_get_contents("ban/$cid.txt");
$baza = file_get_contents("azo.dat");

$kod = file_get_contents("step/kod.txt");
$money = file_get_contents("step/money.txt");
$post = file_get_contents("step/mid.txt");

$valyuta = file_get_contents("tizim/valyuta.txt");
$ovoz = file_get_contents("tizim/ovoz.txt");
$referal = file_get_contents("tizim/referal.txt");
$saved = file_get_contents("step/API_KEY.txt");
$promo = file_get_contents("tizim/promo.txt");
$kanal = file_get_contents("tizim/kanal.txt");
$min = file_get_contents("tizim/min.txt");
$urls = file_get_contents("tizim/url.txt");

$ref1 = file_get_contents("step/$cid2.id");
$ref2 = file_get_contents("step/$cid2.txt");

mkdir("pul");
mkdir("ban");
mkdir("step");
mkdir("tizim");
mkdir("odam");
mkdir("tugma");
mkdir("ovoz");

function ovoz(){
$text = "🏆 <b>TOP 15 ta eng ko'p ovoz bergan foydalanuvchilar:</b>\n\n";
$daten = [];
$rev = [];
$fayllar = glob("ovoz/*.*");
foreach($fayllar as $file){
if(mb_stripos($file,".txt")!==false){
$value = file_get_contents($file);
$id = str_replace(["ovoz/",".txt"],["",""],$file);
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
$pul = file_get_contents("pul/$id.txt");
$valyuta = file_get_contents("tizim/valyuta.txt");
$text.= "<b>{$order}</b>. <a href='tg://user?id={$id}'>{$id}</a> - "."<code>".$reversed[$i]."</code>"." <b>ta - </b><code>".$pul."</code><b> $valyuta.</b> \n";
}
return $text;
}

$panel = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"⚙ Asosiy sozlamalar"]],
[['text'=>"📊 Statistika"],['text'=>"✉ Xabar yuborish"]],
[['text'=>"🔎 Foydalanuvchini boshqarish"]],
[['text'=>"🎛 Tugmalar"],['text'=>"🎫 Promokod"]],
[['text'=>"◀️ Orqaga"]],
]
]);

$asosiy = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"*️⃣ Birlamchi sozlamalar"]],
[['text'=>"💳 To'lov Hamyonlari"],['text'=>"📢 Kanallar"]],
[['text'=>"🗄 Boshqarish"]],
]
]);

$menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"$key1"]],
[['text'=>"$key2"],['text'=>"$key3"]],
[['text'=>"$key4"],['text'=>"$key5"]],
]
]);

$menus = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"$key1"]],
[['text'=>"$key2"],['text'=>"$key3"]],
[['text'=>"$key4"],['text'=>"$key5"]],
[['text'=>"🗄 Boshqarish"]],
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

if($text){
if($ban == "ban"){
exit();
}else{
}
}

if($data){
$ban = file_get_contents("ban/$cid2.txt");
if($ban == "ban"){
exit();
}else{
}
}

if(isset($message)){
   $baza = file_get_contents("azo.dat");
   if(mb_stripos($baza,$chat_id) !==false){
   }else{
   $txt="\n$chat_id";
   $file=fopen("azo.dat","a");
   fwrite($file,$txt);
   fclose($file);
   }
}

if(isset($message)){
$pul = file_get_contents("pul/$cid.txt");
$mm = $pul + 0;
file_put_contents("pul/$cid.txt","$mm");
$odam = file_get_contents("odam/$cid.dat");
$kkd = $odam + 0;
file_put_contents("odam/$cid.dat","$kkd");
}


if($text == "/start" and joinchat($cid)==true){
if($cid == $admin){
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"<b>✋ Salom, hurmatli $nameru!

Ovoz berish uchun '$key1' tugmasini bosib, ovoz bering va $ovoz $valyuta mukofotni qo'lga kiriting!</b>",
'parse_mode'=>'html',
'reply_markup'=>$menus
]);
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✋ Salom, hurmatli $nameru!

Ovoz berish uchun '$key1' tugmasini bosib, ovoz bering va $ovoz $valyuta mukofotni qo'lga kiriting!</b>",
'parse_mode'=>'html',
'reply_markup'=>$menu
]);
exit();
}
}

if(mb_stripos($text,"v")!==false){
$refid = str_replace("/start v","",$text);
if(strlen($refid)>0 and $refid>0){
if($refid == $cid){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✋ Salom, hurmatli $nameru!

Ovoz berish uchun '$key1' tugmasini bosib, ovoz bering va $ovoz $valyuta mukofotni qo'lga kiriting!</b>",
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>$menyu,
]);
exit();
}else{
if(mb_stripos($user_id,"$cid")!==false){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✋ Salom, hurmatli $nameru!

Ovoz berish uchun '$key1' tugmasini bosib, ovoz bering va $ovoz $valyuta mukofotni qo'lga kiriting!</b>",
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>$menu,
]);
exit();
}else{
file_put_contents("step/$cid.id",$refid);
file_put_contents("step/$cid.txt",$refid);
$odam = file_get_contents("odam/$refid.dat");
$b = $odam + 1;
file_put_contents("odam/$refid.dat","$b");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✋ Salom, hurmatli $nameru!

Ovoz berish uchun '$key1' tugmasini bosib, ovoz bering va $ovoz $valyuta mukofotni qo'lga kiriting!</b>",
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>$menu,
]);
bot('SendMessage',[
'chat_id'=>$refid,
'text'=>"➕ <b>Sizda yangi taklif bor.</b>",
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
]);
exit();
}
}
}
}

if($data == "result"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2
]);
if(joinchat($cid2)==true){
if($ref1 != $ref2){
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"✅ <b>Obunangiz tasdiqlandi. Bosh menyudasiz.</b>",
'parse_mode'=>'html',
'reply_markup'=>$menu,
]);
exit();
}else{
$pul = file_get_contents("pul/$ref2.txt");
$a = $pul + $referal;
file_put_contents("pul/$ref2.txt","$a");
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"✅ <b>Obunangiz tasdiqlandi. Bosh menyudasiz.</b>",
'parse_mode'=>'html',
'reply_markup'=>$menu
]);
bot('SendMessage',[
'chat_id'=>$ref2,
'text'=>"✅ <b>Hisobingizga $referal $valyuta qo'shildi!</b>",
'parse_mode'=>'html',
]);
unlink("step/$cid2.txt");
unlink("step/$cid2.id");
exit();
}
}
}

if($text == "◀️ Orqaga"){
if($cid == $admin){
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"<b>🖥 Asosiy menyuga qaytdingiz.</b>",
'parse_mode'=>'html',
'reply_markup'=>$menus,
]);
unlink("step/$cid.step");
unlink("step/API_KEY.txt");
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>🖥 Asosiy menyuga qaytdingiz.</b>",
'parse_mode'=>'html',
'reply_markup'=>$menu
]);
unlink("step/$cid.step");
unlink("step/API_KEY.txt");
exit();
}
}

if($text == "$key3" and joinchat($cid)==true){
$ovozlar = ovoz();
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"$ovozlar",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
]
])
]);
exit();
}

if($text == "$key2" and joinchat($cid)==true){
$ovozz = file_get_contents("ovoz/$cid.txt");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"🔑<b> Sizning ID raqamingiz:</b> <code>$cid</code>

💵 <b>Umumiy balansingiz:</b> $pul $valyuta
🗣 <b>Ovozlaringiz soni: $ovozz ta</b>
👥 <b>Takliflaringiz soni:</b> $odam ta",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💳 Pul yechish",'callback_data'=>"yechish"]],
]
])
]);
exit();
}

if($data == "kabinet"){
$ovozz = file_get_contents("ovoz/$cid2.txt");
bot('DeleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"🔑<b> Sizning ID raqamingiz:</b> <code>$cid</code>

💵 <b>Umumiy balansingiz:</b> $pul $valyuta
🗣 <b>Ovozlaringiz soni: $ovozz ta</b>
👥 <b>Takliflaringiz soni:</b> $odam ta",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💳 Pul yechish",'callback_data'=>"yechish"]],
]
])
]);
exit();
}

$turi = file_get_contents("tizim/turi.txt");
$more = explode("\n",$turi);
$soni = substr_count($turi,"\n");
$keys=[];
for ($for = 1; $for <= $soni; $for++) {
$title=str_replace("\n","",$more[$for]);
$keys[]=["text"=>"$title","callback_data"=>"pay-$title"];
$keysboard2 = array_chunk($keys, 2);
$keysboard2[] = [['text'=>"◀️ Orqaga",'callback_data'=>"kabinet"]];
$payment = json_encode([
'inline_keyboard'=>$keysboard2,
]);
}

if($data == "yechish"){
if($turi == null){
bot('answerCallbackQuery',[
'callback_query_id'=>$qid,
'text'=>"Pul yechish uchun to'lov tizimlari topilmadi!",
'show_alert'=>true,
]);
}else{
     bot('editMessageText',[
        'chat_id'=>$cid2,
       'message_id'=>$mid2,
                'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>"html",
        'reply_markup'=>$payment
]);
}
}

if($data == "orqa"){
        bot('editMessageText',[
        'chat_id'=>$cid2,
        'message_id'=>$mid2,
        'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>"html",
        'reply_markup'=>$payment
]);
}

if(mb_stripos($data, "pay-")!==false){
$ex = explode("-",$data);
$tur = $ex[1];
bot('DeleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>💵 Qancha miqdorda pul yechib olmoqchisiz:</b>",
'parse_mode'=>"html",
'reply_markup'=>$back,
]);
file_put_contents("step/$cid2.step","yechish-$tur");
}

if(mb_stripos($step, "yechish-")!==false){
$ex = explode("-",$step);
$tur = $ex[1];
if (is_numeric($text)) {
if($text >= $min){
if($pul < "$text"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>🤷🏻‍♂ Pul yechib olsih uchun hisobingizda yetarli mablag' mavjud emas.

Qaytadan urining</b>",
'parse_mode'=>'html',
'reply_markup'=>$back
]);
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>💳 Pul yechib olish uchun $tur hamyon raqamingizni kiriting:</b>",
'parse_mode'=>'html',
'reply_markup'=>$back
]);
file_put_contents("step/$cid.step","yechish2-$tur-$text");
exit();
}
}else{
  bot('SendMessage',[
  'chat_id'=>$cid,
  'text'=>"<b>Minimal yechish - $min $valyuta.

Qaytadan urining.</b> ",
  'parse_mode'=>'html',
  ]);
  }
}
}

if(mb_stripos($step, "yechish2-")!==false){
$ex = explode("-",$step);
$tur = $ex[1];
$miqdor = $ex[2];
$i = $pul-$miqdor;
if (is_numeric($text)) {
file_put_contents("pul/$cid.txt",$i);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>💳 Pul yechib olish bo'yicha so'rovingiz adminga yuborildi.

Tez orada sizga pulingiz $tur hisobingizga tushgani haqida xabar beramiz!</b>",
'parse_mode'=>'html',
'reply_markup'=>$menu
]);
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"<b>💳 Pul yechib olish bo'yicha so'rov kelib tushdi:

Foydalanuvchi: <a href='tg://user?id=$cid'>$cid</a>,
To'lov tizimi: $tur,
Hamyon raqami: <code>$text</code>,
Pul miqdori: $miqdor.

✅ To'lovni amalga oshirgach '✅ Tastiqlash' tugmasini bosing.</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tastiqlash",'callback_data'=>"tayyor-$cid-$tur-$text-$miqdor"]],
[['text'=>"❌ Bekor qilish",'callback_data'=>"bekor-$cid"]],
]
])
]);
unlink("step/$cid.step");
exit();
}else{
  bot('SendMessage',[
  'chat_id'=>$cid,
  'text'=>"<b>Faqat raqamlardan foydalaning.

Qaytadan urining:</b> ",
  'parse_mode'=>'html',
  ]);
  }
}

if(mb_stripos($data, "tayyor-")!==false){
$ex = explode("-",$data);
$ids = $ex[1];
$tur = $ex[2];
$hamyon = $ex[3];
$miqdor = $ex[4];
$bow = substr($hamyon,0,5);
$result =  "$bow***";
bot('DeleteMessage',[
'chat_id'=>$ids,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$ids,
'text'=>"<b>✅ Pul yechib olish bo'yicha so'rovingiz qabul qilindi.</b>",
'parse_mode'=>'html',
'reply_markup'=>$menu
]);
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"<b>✅ Qabul qilindi.</b>",
'parse_mode'=>'html',
'reply_markup'=>$menu
]);
bot('SendMessage',[
'chat_id'=>$promo,
'text'=>"<b>✅ Foydalanuvchi pul yechib oldi:

Foydalanuvchi: <a href='https://t.me/$ids'>$ids</a>
To'lov turi: $tur
$tur hamyon raqami: $result
Pul miqdori: $miqdor $valyuta

Holat: ✔️ Tastiqlandi.</b>",
'parse_mode'=>'html',
]);
exit();
}

if(mb_stripos($data, "bekor-")!==false){
$ex = explode("-",$data);
$ids = $ex[1];
bot('DeleteMessage',[
'chat_id'=>$ids,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$ids,
'text'=>"<b>❌ Pul yechib olish bo'yicha so'rovingiz qabul qilinmadi.</b>",
'parse_mode'=>'html',
'reply_markup'=>$menu
]);
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"<b>❌ Qabul qilinmadi.</b>",
'parse_mode'=>'html',
'reply_markup'=>$menu
]);
exit();
}

if($text=="$key1" and joinchat($cid)==true){
if ($urls == "nulls") {
bot('SendMessage',[
'chat_id'=>$chat_id,
'text'=>"<b>⚠️ Ovoz berish jarayonini boshlash uchun botga maxsus Ssilka ulanmagan.</b>

<i>Keyinroq qaytadan urinib ko'ring.</i>",
'parse_mode'=>'html',
]);
exit();
} else {
bot('SendMessage',[
'chat_id'=>$chat_id,
'text'=>"<b>Ovoz berish jarayoni muvaffaqiyatli yakunlangach, hisobingizga $ovozz $valyuta o'tkaziladi!

Diqqat! Ovoz bermasdan turib '✅ Ovoz berdim' tugmasini bossangiz, botdan bloklanasiz!</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🗣 Ovoz berish",'url'=>"$urls"]],
[['text'=>"✅ Ovoz berdim",'callback_data'=>"berildi"]]
]
])
]);
exit();
}
}

if($data == "berildi" and joinchat($cid2)==true){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('sendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>Ovoz bergan raqamingizni yuboring:

Masalan: +998901234567</b>",
'parse_mode'=>'html',
'reply_markup'=>$back,
]);
file_put_contents("step/$cid2.step",'berildi');
exit();
}

if($step == "berildi"){
    if (is_numeric($text)) {
    bot('SendMessage',[
      'chat_id'=>$cid,
      'text'=>"<b>Sizning ovoz berganlik haqidagi arizangiz tekshiruvga yuborildi. Agar haqiqatan ham ovoz bergan bo'lsangiz, sizning bot hisobingizga $ovoz $valyuta o'tkaziladi.</b>",
      'parse_mode'=>'html',
      'reply_markup'=>$menu,
      ]);
      bot('SendMessage',[
        'chat_id'=>$admin,
        'text'=>"🗣 <a href='https://t.me/$username'>$cid</a> <b>ovoz berdi:

📞 Telefon raqami: $text

Ma'lumotlar to'g'ri bo'lsa '✅ Tastiqlash' tugmasini bosing.</b>",
        'parse_mode'=>'html',
'disable_web_page_preview'=>true,
        'reply_markup'=>json_encode([
          'inline_keyboard'=>[
            [['text'=>"✅ Tastiqlash",'callback_data'=>"ok-$cid"]],
            [['text'=>"❌ Bekor qilish",'callback_data'=>"no-$cid"]],
            ]
           ])
        ]);
        unlink("step/$cid.step");
        exit();
    } else {
        bot('SendMessage', [
        'chat_id' => $cid,
        'text' => "<b>⚠️ Faqat raqamlardan foydalaning!</b>",
        'parse_mode' => 'html',
        ]);
        }
}

if(mb_stripos($data, "ok-")!==false){
  $ex = explode("-",$data);
  $id = $ex[1];
  $pul = file_get_contents("pul/$cid2.txt");
  $ovozz = file_get_contents("ovoz/$cid2.txt");
  $res = $pul+$ovoz;
  $ul = $ovozz+1;
  file_put_contents("pul/$cid2.txt",$res);
  file_put_contents("ovoz/$cid2.txt",$ul);
  bot('deleteMessage',[
    'chat_id'=>$cid2,
    'message_id'=>$mid2,
    ]);
    bot('sendMessage',[
      'chat_id'=>$admin,
      'text'=>"<b>✅ Qabul qilindi.</b>",
      'parse_mode'=>'html',
      'reply_markup'=>$menus,
    ]);
    bot('sendMessage',[
      'chat_id'=>$id,
      'text'=>"<b>✅ Sizning ovoz berganlik to'g'risidagi arizangiz qabul qilindi va bot hisobingizga $ovoz $valyuta o'tkazildi.</b>",
      'parse_mode'=>'html',
      'reply_markup'=>$back,
    ]);
    exit();
  }

  if(mb_stripos($data, "no-")!==false){
  $ex = explode("-",$data);
  bot('deleteMessage',[
    'chat_id'=>$cid2,
    'message_id'=>$mid2,
    ]);
    bot('sendMessage',[
      'chat_id'=>$admin,
      'text'=>"<b>❌ Qabul qilinmadi.</b>",
      'parse_mode'=>'html',
      'reply_markup'=>$menus,
    ]);
    bot('sendMessage',[
      'chat_id'=>$id,
      'text'=>"<b>❌ Sizning ovoz berganlik to'g'risidagi arizangiz tekshiruvdan o'tmadi.

      Izoh: ushbu raqamdan ovoz berilmagan!
      Agar ushbu harakatni asossiz deb hisoblasangiz, iltimos, $user'ga ovoz berganlik to'g'risidagi screenshotingizni yuboring! va bot hisobingizga $ovoz $valyuta o'tkaziladi.</b>",
      'parse_mode'=>'html',
      'reply_markup'=>$back,
    ]);
    exit();
  }

if($text=="$key5" and joinchat($cid)==true){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Nima haqida yozmoqchisiz? 😊

📞 Aloqa markazi: $user</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"❓ Savolim bor",'callback_data'=>"savol"]],
[['text'=>"❗️ Xatolik topdim",'callback_data'=>"xatolik"]],
[['text'=>"🤝 Taklifim bor",'callback_data'=>"taklif"]],
]
])
]);
exit();
}

if($data == "savol" and joinchat($cid2)==true){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('sendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>🤓 Savolingizni batafsil yozib yuboring. Biz qisqa fursatlarda savolingizga javob berishga harakat qilamiz.

☝️ Hozir menga yuboradigan xabaringiz administratorga yuboriladi.</b>",
'parse_mode'=>'html',
'reply_markup'=>$back,
]);
file_put_contents("step/$cid2.step",'savol');
exit();
}

if($step == "savol"){
    bot('SendMessage',[
      'chat_id'=>$cid,
      'text'=>"<b>Savolingiz qabul qilindi. Javobni kuting!</b>",
      'parse_mode'=>'html',
      'reply_markup'=>$menu,
      ]);
      bot('SendMessage',[
        'chat_id'=>$admin,
        'text'=>"<a href='https://t.me/$username'>$cid</a> <b>dan savol keldi:</b> $text",
        'parse_mode'=>'html',
'disable_web_page_preview'=>true,
        'reply_markup'=>json_encode([
          'inline_keyboard'=>[
            [['text'=>"📝 Javob yozish",'callback_data'=>"ssend-$cid"]],
            ]
           ])
        ]);
        unlink("step/$cid.step");
        exit();
}

if(mb_stripos($data, "ssend-")!==false){
  $ex = explode("-",$data);
  $id = $ex[1];
  bot('deleteMessage',[
    'chat_id'=>$cid2,
    'message_id'=>$mid2,
    ]);
    bot('sendMessage',[
      'chat_id'=>$admin,
      'text'=>"<b>Xabaringizni kiriting:</b>",
      'parse_mode'=>'html',
      'reply_markup'=>$back,
    ]);
    file_put_contents("step/$cid2.step","ssend-$id");
    exit();
  }

if(mb_stripos($step, "ssend-")!==false){
$ex = explode("-",$step);
$id = $ex[1];
  bot('sendMessage',[
    'chat_id'=>$id,
    'text'=>"🧑🏻‍💻 Administratordan savolingizga javob xati keldi:

$text",
    'parse_mode'=>'html',
    ]);
  bot('sendMessage',[
    'chat_id'=>$admin,
    'text'=>"✅ <b>Xabaringiz yuborildi!</b>",
    'parse_mode'=>'html',
    'reply_markup'=>$menus,
    ]);
    unlink("step/$cid.step");
    exit();
}

if($data == "xatolik" and joinchat($cid2)==true){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('sendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>😨 Qanday xatolik topdingiz? Iltimos, xatolikni batafsil yozib yuboring.

☝️ Hozir menga yuboradigan xabaringiz administratorga yuboriladi.</b>",
'parse_mode'=>'html',
'reply_markup'=>$back,
]);
file_put_contents("step/$cid2.step",'xatolik');
exit();
}

if($step == "xatolik"){
    bot('SendMessage',[
      'chat_id'=>$cid,
      'text'=>"<b>So'rovingiz qabul qilindi. Javobni kuting!</b>",
      'parse_mode'=>'html',
      'reply_markup'=>$menu,
      ]);
      bot('SendMessage',[
        'chat_id'=>$admin,
        'text'=>"<a href='https://t.me/$username'>$cid</a> <b>dan xatolik xabari:</b> $text",
        'parse_mode'=>'html',
'disable_web_page_preview'=>true,
        'reply_markup'=>json_encode([
          'inline_keyboard'=>[
            [['text'=>"📝 Javob yozish",'callback_data'=>"xsend-$cid"]],
            ]
           ])
        ]);
        unlink("step/$cid.step");
        exit();
}

if(mb_stripos($data, "xsend-")!==false){
  $ex = explode("-",$data);
  $id = $ex[1];
  bot('deleteMessage',[
    'chat_id'=>$cid2,
    'message_id'=>$mid2,
    ]);
    bot('sendMessage',[
      'chat_id'=>$admin,
      'text'=>"<b>Xabaringizni kiriting:</b>",
      'parse_mode'=>'html',
      'reply_markup'=>$back,
    ]);
    file_put_contents("step/$cid2.step","xsend-$id");
    exit();
  }

if(mb_stripos($step, "xsend-")!==false){
$ex = explode("-",$step);
$id = $ex[1];
  bot('sendMessage',[
    'chat_id'=>$id,
    'text'=>"🧑🏻‍💻 Administratordan so'rovingizga javob xati keldi:

$text",
    'parse_mode'=>'html',
    ]);
  bot('sendMessage',[
    'chat_id'=>$admin,
    'text'=>"✅ <b>Xabaringiz yuborildi!</b>",
    'parse_mode'=>'html',
    'reply_markup'=>$menus,
    ]);
    unlink("step/$cid.step");
    exit();
}

if($data == "taklif" and joinchat($cid2)==true){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('sendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>👍 Ajoyib! G'oyangizni batafsil yozib yuboring.

☝️ Hozir menga yuboradigan xabaringiz administratorga yuboriladi.</b>",
'parse_mode'=>'html',
'reply_markup'=>$back,
]);
file_put_contents("step/$cid2.step",'taklif');
exit();
}

if($step == "taklif"){
    bot('SendMessage',[
      'chat_id'=>$cid,
      'text'=>"<b>Taklifingiz qabul qilindi. Javobni kuting!</b>",
      'parse_mode'=>'html',
      'reply_markup'=>$menu,
      ]);
      bot('SendMessage',[
        'chat_id'=>$admin,
        'text'=>"<a href='https://t.me/$username'>$cid</a> <b>dan taklif xabari:</b> $text",
        'parse_mode'=>'html',
'disable_web_page_preview'=>true,
        'reply_markup'=>json_encode([
          'inline_keyboard'=>[
            [['text'=>"📝 Javob yozish",'callback_data'=>"tsend-$cid"]],
            ]
           ])
        ]);
        unlink("step/$cid.step");
        exit();
}

if(mb_stripos($data, "tsend-")!==false){
  $ex = explode("-",$data);
  $id = $ex[1];
  bot('deleteMessage',[
    'chat_id'=>$cid2,
    'message_id'=>$mid2,
    ]);
    bot('sendMessage',[
      'chat_id'=>$admin,
      'text'=>"<b>Xabaringizni kiriting:</b>",
      'parse_mode'=>'html',
      'reply_markup'=>$back,
    ]);
    file_put_contents("step/$cid2.step","tsend-$id");
    exit();
  }

if(mb_stripos($step, "tsend-")!==false){
$ex = explode("-",$step);
$id = $ex[1];
  bot('sendMessage',[
    'chat_id'=>$id,
    'text'=>"🧑🏻‍💻 Administratordan taklifingizga javob xati keldi:

$text",
    'parse_mode'=>'html',
    ]);
  bot('sendMessage',[
    'chat_id'=>$admin,
    'text'=>"✅ <b>Xabaringiz yuborildi!</b>",
    'parse_mode'=>'html',
    'reply_markup'=>$menus,
    ]);
    unlink("step/$cid.step");
    exit();
}

if($text=="$key4" and joinchat($cid)==true){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>❓ DO'STLARINGIZNI TAKLIF QILIB $referal $valyuta SOHIBI BO'LISHNI ISTAYSIZMI?

🔗 O'zingizning unikal promo-havolagangizni do'stlaringizga ulashing.

👫 Promo-havolani do'stlaringizga yuboring, do'stlaringiz sizning havolangiz orqali kirib botimizda ro'yxatdan o'tsa har bir do'stingiz uchun $referal $valyuta sohibi bo'ling.</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔗 Promo-havolani olish",'callback_data'=>"havola"]],
]
])
]);
exit();
}

if($data == "havola" and joinchat($cid2)==true){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('sendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>✅ $botname'ning rasmiy boti.

👇 Taklif havolangiz:</b>

<code>https://t.me/$bot?start=v$cid2</code>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"↗️ Do'stlarga yuborish",'url'=>"https://t.me/share/url?url=https://t.me/$bot?start=v$cid2"]],
]
])
]);
exit();
  }

//<------ Admin Panel -------->//

if($text == "🗄 Boshqarish"){
if($cid == $admin){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Admin paneliga xush kelibsiz!</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel,
]);
unlink("step/$cid.step");
unlink("step/API_KEY.txt");
   unlink("step/test.txt");
exit();
}
}

if($data == "boshqarish"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
}

if($data == "foydalanuvchi"){
$pul = file_get_contents("pul/$saved.txt");
$odam = file_get_contents("odam/$saved.dat");
$ban = file_get_contents("ban/$saved.txt");
if($ban == null){
$bans = "🔔 Banlash";
}
if($ban == "ban"){
$bans = "🔕 Bandan olish";
}
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>Foydalanuvchi topildi!

ID:</b> <a href='tg://user?id=$saved'>$saved</a>
<b>Balans: $pul $valyuta
Takliflar: $odam ta</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"$bans",'callback_data'=>"ban"]],
[['text'=>"➕ Pul qo'shish",'callback_data'=>"plus"],['text'=>"➖ Pul ayirish",'callback_data'=>"minus"]]
]
])
]);
exit();
}

if($text == "🔎 Foydalanuvchini boshqarish"){
if($cid == $admin){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kerakli foydalanuvchining ID raqamini kiriting:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish
]);
file_put_contents("step/$cid.step",'iD');
exit();
}
}

if($step == "iD"){
if($cid == $admin){
if(file_exists("pul/$text.txt")){
file_put_contents("step/API_KEY.txt",$text);
$pul = file_get_contents("pul/$text.txt");
$odam = file_get_contents("odam/$text.dat");
$ban = file_get_contents("ban/$text.txt");
if($ban == null){
$bans = "🔔 Banlash";
}
if($ban == "ban"){
$bans = "🔕 Bandan olish";
}
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Qidirilmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
        'chat_id'=>$cid,
        'message_id'=>$mid + 1,
        'text'=>"<b>Qidirilmoqda...</b>",
       'parse_mode'=>'html',
]);
bot('editMessageText',[
      'chat_id'=>$cid,
     'message_id'=>$mid + 1,
'text'=>"<b>Foydalanuvchi topildi!

ID:</b> <a href='tg://user?id=$text'>$text</a>
<b>Balans: $pul $valyuta
Takliflar: $odam ta</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"$bans",'callback_data'=>"ban"]],
[['text'=>"➕ Pul qo'shish",'callback_data'=>"plus"],['text'=>"➖ Pul ayirish",'callback_data'=>"minus"]]
]
])
]);
unlink("step/$cid.step");
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Foydalanuvchi topilmadi.</b>

Qayta urinib ko'ring:",
'parse_mode'=>'html',
]);
exit();
}
}
}




//qo'shish
if($data == "plus"){
bot('editMessageText',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>"<a href='tg://user?id=$saved'>$saved</a> <b>ning hisobiga qancha pul qo'shmoqchisiz?</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"foydalanuvchi"]]
]
])
]);
file_put_contents("step/$cid2.step",'plus');
}

if($step == "plus"){
if($cid == $admin){
if(is_numeric($text)=="true"){
bot('sendMessage',[
'chat_id'=>$saved,
'text'=>"<b>Adminlar tomonidan hisobingiz $text $valyuta to'ldirildi</b>",
'parse_mode'=>"html",
'reply_markup'=>$menu,
]);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Foydalanuvchi hisobiga $text $valyuta qo'shildi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$panel,
]);
$pul = file_get_contents("pul/$saved.txt");
$miqdor = $pul + $text;
file_put_contents("pul/$saved.txt",$miqdor);
$oplata = file_get_contents("oplata/$saved.txt");
$plus = $oplata + $text;
file_put_contents("oplata/$saved.txt",$plus);
unlink("step/API_KEY.txt");
unlink("step/$cid.step");
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Faqat raqamlardan foydalaning!</b>",
'parse_mode'=>'html',
'protect_content'=>true,
]);
exit();
}
}
}

//ayirish
if($data=="minus"){
bot('editMessageText',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>"<a href='tg://user?id=$saved'>$saved</a> <b>ning hisobiga qancha pul ayirmoqchisiz?</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"foydalanuvchi"]]
]
])
]);
file_put_contents("step/$cid2.step",'minus');
}

if($step == "minus"){
if($cid == $admin){
if(is_numeric($text)=="true"){
bot('sendMessage',[
'chat_id'=>$saved,
'text'=>"<b>Adminlar tomonidan hisobingizdan $text $valyuta olib tashlandi</b>",
'parse_mode'=>"html",
'reply_markup'=>$menu,
]);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Foydalanuvchi hisobidan $text $valyuta olib tashlandi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$panel,
]);
$pul = file_get_contents("pul/$saved.txt");
$miqdor = $pul - $text;
file_put_contents("pul/$saved.txt",$miqdor);
unlink("step/API_KEY.txt");
unlink("step/$cid.step");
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

if($data=="ban"){
$ban = file_get_contents("ban/$saved.txt");
if($admin != $saved){
if($ban == "ban"){
unlink("ban/$saved.txt");
bot('editMessageText',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>"<b>Foydalanuvchi ($saved) bandan olindi!</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"foydalanuvchi"]]
]
])
]);
}else{
file_put_contents("ban/$saved.txt",'ban');
bot('editMessageText',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>"<b>Foydalanuvchi ($saved) banlandi!</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"foydalanuvchi"]]
]
])
]);
}
}else{
bot('answerCallbackQuery',[
'callback_query_id'=>$qid,
'text'=>"Asosiy adminlarni blocklash mumkin emas!",
'show_alert'=>true,
]);
}
}
/*
Dasturchi: @API_KEY

Manbaga tegilmasin.
*/
if($text == "✉ Xabar yuborish" and $cid == $admin){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Yuboriladigan xabar turini tanlang;</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"Oddiy",'callback_data'=>"send"]],
  [['text'=>"Yopish",'callback_data'=>"boshqarish"]],
]
])
]);
exit();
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
 file_put_contents("step/$cid2.step","send");
exit();
}

if($step == "send"){
if($cid == $admin){
$lich = file_get_contents("azo.dat");
$lichka = explode("\n",$lich);
foreach($lichka as $lichkalar){
$okuser=bot("SendMessage",[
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
'chat_id'=>$admin,
'text'=>"<b>Xabaringiz yuborildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel
]);
unlink("step/$cid.step");
exit();
}

if($text == "📊 Statistika"){
if($cid == $admin){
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
'text'=>"💡 <b>PING:</b> <code>$ping</code>
👥 <b>Foydalanuvchilar:</b> $obsh ta",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"Yopish",'callback_data'=>"boshqarish"]]
]
])
]);
exit();
}
}

if($text == "🎫 Promokod"){
if($cid == $admin){
if($promo != "Kiritilmagan"){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Yangi promokodni kiriting:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$cid.step",'pro');
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"📢 <b>Promokod kanali ulanmagan!</b>",
'parse_mode'=>'html',
]);
exit();
}
}
}

if($step == "pro"){
if($cid == $admin){
if(isset($text)){
file_put_contents("step/kod.txt",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Beriladigan pul miqdorini kiriting:</b>",
'parse_mode'=>'html',
]);
file_put_contents("step/$cid.step",'Next_Promo');
exit();
}
}
}

if($step == "Next_Promo"){
if($cid == $admin){
if(is_numeric($text)=="true"){
file_put_contents("step/money.txt",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"✅ <b>Promokod muvaffaqiyatli yaratildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel,
]);
$msg = bot('SendMessage',[
'chat_id'=>$promo,
'text'=>"💡 <b>Yangi Promokod!</b>

🎫 <i>Promokod:</i> <code>$kod</code>
💵 <i>Promokod qiymati: $text $valyuta</i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🤖 Botga kirish",'url'=>"https://t.me/$bot"]]
]
])
])->result->message_id;
file_put_contents("step/mid.txt",$msg);
unlink("step/$cid.step");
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

if($text == "🎛 Tugmalar"){
if($cid == $admin){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"$key1",'callback_data'=>"key1"]],
[['text'=>"$key2",'callback_data'=>"key2"],['text'=>"$key3",'callback_data'=>"key3"]],
[['text'=>"$key4",'callback_data'=>"key4"],['text'=>"$key5",'callback_data'=>"key5"]],
[['text'=>"Yopish",'callback_data'=>"boshqarish"]]
]
])
]);
exit();
}
}
/*
Dasturchi: @API_KEY

Manbaga tegilmasin.
*/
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
if($cid == $admin){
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
if($cid == $admin){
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
if($cid == $admin){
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

if($data == "key4"){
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
file_put_contents("step/$cid2.step",'key4');
exit();
}

if($step == "key4"){
if($cid == $admin){
if(isset($text)){
file_put_contents("tugma/key4.txt",$text);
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

if($data == "key5"){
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
file_put_contents("step/$cid2.step",'key5');
exit();
}

if($step == "key5"){
if($cid == $admin){
if(isset($text)){
file_put_contents("tugma/key5.txt",$text);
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

if($text == "⚙ Asosiy sozlamalar"){
if($cid == $admin){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⚙️ Asosiy sozlamalar bo'limiga xush kelibsiz!</b>

<i>Nimani o'zgartiramiz?</i>",
'parse_mode'=>'html',
'reply_markup'=>$asosiy,
]);
exit();
}
}

$delturi = file_get_contents("tizim/turi.txt");
$delmore = explode("\n",$delturi);
$delsoni = substr_count($delturi,"\n");
$key=[];
for ($delfor = 1; $delfor <= $delsoni; $delfor++) {
$title=str_replace("\n","",$delmore[$delfor]);
$key[]=["text"=>"$title - ni o'chirish","callback_data"=>"del-$title"];
$keyboard2 = array_chunk($key, 1);
$keyboard2[] = [['text'=>"➕ Yangi to'lov tizimi qo'shish",'callback_data'=>"new"]];
$pay = json_encode([
'inline_keyboard'=>$keyboard2,
]);
}

if($text == "💳 To'lov Hamyonlari"){
if($cid == $admin){
if($turi == null){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➕ Yangi to'lov tizimi qo'shish",'callback_data'=>"new"]],
]
])
]);
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>$pay
]);
exit();
}
}
}

if($data == "hamyon"){
if($turi == null){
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
[['text'=>"➕ Yangi to'lov tizimi qo'shish",'callback_data'=>"new"]],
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
'reply_markup'=>$pay
]);
exit();
}
}

if(mb_stripos($data,"del-")!==false){
$ex = explode("-",$data);
$tur = $ex[1];
$k = str_replace("\n".$tur."","",$turi);
   file_put_contents("tizim/turi.txt",$k);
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
'text'=>"$tur - <b>To'lov tizimi olib tashlandi.</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"hamyon"]],
]
])
]);
}

if($data == "new"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
   ]);
   bot('sendMessage',[
   'chat_id'=>$cid2,
   'text'=>"<b>Yangi to'lov tizimi nomini yuboring:</b>",
   'parse_mode'=>'html',
   'reply_markup'=>$boshqarish
]);
file_put_contents("step/$cid2.step",'turi');
exit();
}



if($step == "turi"){
if($cid == $admin){
if(isset($text)){
mkdir("tizim/$text");
file_put_contents("tizim/turi.txt","$turi\n$text");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Yangi to'lov tizimi qo'shildi!</b>",
'parse_mode'=>'html',
]);
unlink("step/$cid.step");
exit();
}
}
}

if($text == "*️⃣ Birlamchi sozlamalar"){
if($cid == $admin){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>*️⃣  Birlamchi sozlamalar bo'limidasiz.</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📋 Hozirgi holatni ko'rish",'callback_data'=>"holat"]],
[['text'=>"💶 Valyuta",'callback_data'=>"valyuta"],['text'=>"💸 Taklif narxi",'callback_data'=>"narx"]],
[['text'=>"🗣 Ovoz narxi",'callback_data'=>"ovozn"],['text'=>"Ⓜ️ Minimal to'lov",'callback_data'=>"min"]],
[['text'=>"📎 Admin useri",'callback_data'=>"admin"],['text'=>"🔗 Ovoz berish URL'si",'callback_data'=>"urls"]],
[['text'=>"Yopish",'callback_data'=>"boshqarish"]]
]
])
]);
exit();
}
}

if($data == "birlamchi"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>*️⃣  Birlamchi sozlamalar bo'limidasiz.</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📋 Hozirgi holatni ko'rish",'callback_data'=>"holat"]],
[['text'=>"💶 Valyuta",'callback_data'=>"valyuta"],['text'=>"💸 Taklif narxi",'callback_data'=>"narx"]],
[['text'=>"🗣 Ovoz narxi",'callback_data'=>"ovozn"],['text'=>"Ⓜ️ Minimal to'lov",'callback_data'=>"min"]],
[['text'=>"📎 Admin useri",'callback_data'=>"admin"],['text'=>"🔗 Ovoz berish URL'si",'callback_data'=>"urls"]],
[['text'=>"Yopish",'callback_data'=>"boshqarish"]]
]
])
]);
exit();
}

if($data == "holat"){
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
       'text'=>"<b>Hozirgi birlamchi sozlamalar:</b>

<i>1. Valyuta - $valyuta
2. Taklif narxi - $referal $valyuta
3. Ovoz narxi - $ovoz $valyuta
4. Minimal to'lov - $min $valyuta
5. Admin useri: $user

6. Ovoz berish uchun Ssilka:
$urls</i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"birlamchi"]],
]
])
]);
}

if($data == "urls"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
   'text'=>"📝 <b>Yangi qiymatni yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$cid2.step",'urls');
exit();
}

if($step == "urls"){
if($cid == $admin){
if(isset($text)){
file_put_contents("tizim/url.txt",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$asosiy,
]);
unlink("step/$cid.step");
exit();
}
}
}

if($data == "min"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
   'text'=>"📝 <b>Yangi qiymatni yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$cid2.step",'min');
exit();
}

if($step == "min"){
if($cid == $admin){
if(isset($text)){
file_put_contents("tizim/min.txt",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$asosiy,
]);
unlink("step/$cid.step");
exit();
}
}
}


if($data == "ovozn"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
   'text'=>"📝 <b>Yangi qiymatni yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$cid2.step",'ovozn');
exit();
}

if($step == "ovozn"){
if($cid == $admin){
if(isset($text)){
file_put_contents("tizim/ovoz.txt",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$asosiy,
]);
unlink("step/$cid.step");
exit();
}
}
}

if($data == "valyuta"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
   'text'=>"📝 <b>Yangi qiymatni yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$cid2.step",'valyuta');
exit();
}

if($step == "valyuta"){
if($cid == $admin){
if(isset($text)){
file_put_contents("tizim/valyuta.txt",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$asosiy,
]);
unlink("step/$cid.step");
exit();
}
}
}

if($data == "narx"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"📝 <b>Yangi qiymatni yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$cid2.step",'taklif');
exit();
}

if($step == "taklif"){
if($cid == $admin){
if(isset($text)){
file_put_contents("tizim/referal.txt",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$asosiy,
]);
unlink("step/$cid.step");
exit();
}
}
}
/*
Dasturchi: @API_KEY

Manbaga tegilmasin.
*/
if($data == "admin"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"📝 <b>Yangi qiymatni yuboring (@ bilan):</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$cid2.step",'admin');
exit();
}

if($step == "admin"){
if($cid == $admin){
if(isset($text)){
file_put_contents("tizim/user.txt",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$asosiy,
]);
unlink("step/$cid.step");
exit();
}
}
}


if($text == "📢 Kanallar"){
if($cid == $admin){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔐 Majburiy obunalar",'callback_data'=>"majburiy"]],
[['text'=>"*⃣ Qo'shimcha kanallar",'callback_data'=>"qoshimcha"]],
[['text'=>"Yopish",'callback_data'=>"boshqarish"]]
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
[['text'=>"*⃣ Qo'shimcha kanallar",'callback_data'=>"qoshimcha"]],
[['text'=>"Yopish",'callback_data'=>"boshqarish"]]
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
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>Kanalingiz userini kiriting:

Namuna:</b> SupperCoders-SupperCoderUz
( Kanal nomi-Kanal_useri )",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$cid2.step","qo'shish");
exit();
}

if($step == "qo'shish"){
if($cid == $admin){
if(isset($text)){
if(mb_stripos($text,"-")!==false){
if($kanal == null){
$a = $KanalMin + 1;
file_put_contents("tizim/KanalMin.txt",$a);
file_put_contents("tizim/kanal.txt",$text);
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$asosiy
]);
unlink("step/$cid.step");
exit();
}else{
file_put_contents("tizim/kanal.txt","$kanal\n$text");
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$asosiy
]);
unlink("step/$cid.step");
exit();
}
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kanalingiz userini kiriting:

Namuna:</b> SupperCoders-SupperCoderUz
( Kanal nomi-Kanal_useri )",
'parse_mode'=>'html',
]);
exit();
}
}
}
}

if($data == "ochirish"){
bot('editMessageText',[
        'chat_id'=>$cid2,
        'message_id'=>$mid2,
        'text'=>"⏱ <b>Yuklanmoqda...</b>",
       'parse_mode'=>'html',
]);
       bot('editMessageText',[
      'chat_id'=>$cid2,
     'message_id'=>$mid2 + 1,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
       'parse_mode'=>'html',
]);
     bot('editMessageText',[
        'chat_id'=>$cid2,
       'message_id'=>$mid2,
       'text'=>"✅ <b>Kanallar muvaffaqiyatli o'chirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"majburiy"]],
]
])
]);
unlink("tizim/kanal.txt");
}

if($data == "royxat"){
$soni = substr_count($kanal,"-");
if($kanal == null){
bot('editMessageText',[
        'chat_id'=>$cid2,
        'message_id'=>$mid2,
        'text'=>"⏱ <b>Yuklanmoqda...</b>",
       'parse_mode'=>'html',
]);
       bot('editMessageText',[
      'chat_id'=>$cid2,
     'message_id'=>$mid2 + 1,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
       'parse_mode'=>'html',
]);
     bot('editMessageText',[
        'chat_id'=>$cid2,
       'message_id'=>$mid2,
       'text'=>"📂 <b>Kanallar ro'yxati bo'sh!</b>",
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
        'text'=>"⏱ <b>Yuklanmoqda...</b>",
       'parse_mode'=>'html',
]);
       bot('editMessageText',[
      'chat_id'=>$cid2,
     'message_id'=>$mid2 + 1,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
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

if($data == "qoshimcha"){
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
'text'=>"<b>Quyidagilardan birini tanlang:

Hozirgi holat:
To'lovlar uchun uchun kanal:</b> $promo",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🆕 Kiritish",'callback_data'=>"promo"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"kanallar"]]
]
])
]);
}
/*
Dasturchi: @API_KEY

Manbaga tegilmasin.
*/
if($data == "promo"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>Kanalingiz userini yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$cid2.step",'kanal');
exit();
}

if($step == "kanal" and $cid == $admin){
if(stripos($text,"@")!==false){
$get = bot('getChat',[
'chat_id'=>$text
]);
$types = $get->result->type;
$ch_name = $get->result->title;
$ch_user = $get->result->username;
if(getAdmin($ch_user)== true){
file_put_contents("tizim/promo.txt","@$ch_user");
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$asosiy,
]);
unlink("step/$cid.step");
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Bot ushbu kanalda admin emas yoki noto'g'ri kanal manzili yuborildi!</b>",
'parse_mode'=>'html',
]);
exit();
}
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"⚠️ <b>Kanal manzili kiritishda xatolik!</b>

Qayta urinib ko'ring:",
'parse_mode'=>'html',
]);
exit();
}
}

/*
Dasturchi: @API_KEY

Manbaga tegilmasin.
*/

?>