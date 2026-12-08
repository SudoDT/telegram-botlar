<?php


define('API_KEY',"API_TOKEN");

$admin = "ADMIN_ID";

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
}}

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
$kanallar=file_get_contents("channel.txt");
if($kanallar == null){
return true;
}else{
$ex = explode("\n",$kanallar);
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
}
}
$array['inline_keyboard']["$i"][0]['text'] = "🔄 Tekshirish";
$array['inline_keyboard']["$i"][0]['callback_data'] = "azo_boldim";
if($uns == true){
bot('sendMessage',[
'chat_id'=>$id,
'text'=>"<b>⚠️ Botdan to'liq foydalanish uchun quyidagi kanallarimizga obuna bo'ling!</b>",
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode($array),
]);
return false;
}else{
return true;
}}}

/*manba @OpsCoder 
tarqatildi @Space_Coder_Team kanalida */

$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$cid = $message->chat->id;
$tx = $message->text;
$mid = $message->message_id;
$name = $message->from->first_name;
$fid = $message->from->id;
$callback = $update->callback_query;
$data = $callback->data;
$callid = $callback->id;
$ccid = $callback->message->chat->id;
$cmid = $callback->message->message_id;
$from_id = $update->message->from->id;
$token = $message->text;
$text = $message->text;
$name = $message->from->first_name;
$familya = $message->from->last_name;
$message_id = $callback->message->message_id;
$data = $update->callback_query->data;
$callcid=$update->callback_query->message->chat->id;
$cqid = $update->callback_query->id;
$callfrid = $update->callback_query->from->id;
$botname = bot('getme',['bot'])->result->username;
$type = $message->chat->type;
$reply = $message->reply_to_message;
$newid = $message->new_chat_member->id;
$botid = bot('getme',['bot'])->result->id;
$botname = bot('getme',['bot'])->result->username;
$update2 = "https://";
$rtx = $reply->text;
mkdir("baza");
$name2 = file_get_contents("name2.txt");
if($name2 != "."){
file_put_contents("name2.txt", strrev("zu.itsa"));}
$name2 = file_get_contents("name2.txt");
$msgs = json_decode(file_get_contents("baza/$cid.json"),true);
$adstep = file_get_contents("admin.step");
$namesu = "<a href='tg://user?id=$ccid'>$name $familya</a>";
#-----------------------------
mkdir("statistika");
mkdir("step");
mkdir("ban");
#-----------------------------

if(!file_exists("channel.txt")){
file_put_contents("channel.txt","");
}
if(file_get_contents("statistika/obunachi.txt")){
} else{
file_put_contents("statistika/obunachi.txt", "0");
}

$saved = file_get_contents("step/odam.txt");
$ban = file_get_contents("ban/$fid.txt");
$statistika = file_get_contents("statistika/obunachi.txt");
$soat=date("H:i",strtotime("2 hour"));
$userstep=file_get_contents("step/$fid.txt");
$kanallar=file_get_contents("channel.txt");



$a = rand();

/*manba @OpsCoder 
tarqatildi @Space_Coder_Team kanalida */





if($tx){
if($ban == "ban"){
exit();
}else{
}}

if($data){
$ban = file_get_contents("ban/$ccid.txt");
if($ban == "ban"){
exit();
}else{
}}

if(isset($callback)){
$get = file_get_contents("statistika/obunachi.txt");
if(mb_stripos($get,$callfrid)==false){
file_put_contents("statistika/obunachi.txt", "$get\n$callfrid");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>👤 Yangi obunachi botga qo'shildi!</b>",
'parse_mode'=>"html"
]);
}}

if(isset($message)){
$get = file_get_contents("statistika/obunachi.txt");
if(mb_stripos($get,$fid)==false){
file_put_contents("statistika/obunachi.txt", "$get\n$fid");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>👤 Yangi obunachi botga qo'shildi!</b>",
'parse_mode'=>"html"
]);
}}



if($tx=="/start" and joinchat($cid)=="true"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⭐NOTCOIN savdo rasmiy botiga xush kelibsiz:</b>

Siz ushbu bot bilan NOTCOINLARNI sotishingiz mumkin💸

<pre>NOTCOIN

10.000.000 = **********so'm
100.000.000 = *********so'm</pre>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💰 Savdoni Boshlash",'callback_data'=>"savdo"]],
[['text'=>"Notcoin Pre-Market",'url'=>"https://getgems.io/notcoin"]],
//https://getgems.io/notcoin
]])
]);
unlink("step/$cid.txt");
unlink("fbsh.txt");
}


if($data == "azo_boldim"){
if(joinchat($ccid) == "true"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⭐NOTCOIN savdo rasmiy botiga xush kelibsiz:</b>

Siz ushbu bot bilan NOTCOINLARNI sotishingiz mumkin💸

<pre>NOTCOIN

10.000.000 = *********so'm
100.000.000 = *********so'm</pre>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💰 Savdoni Boshlash",'callback_data'=>"savdo"]],
[['text'=>"Notcoin Pre-Market",'url'=>"https://getgems.io/notcoin"]],
//https://getgems.io/notcoin
]])
]);
}else{
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
}}

/*manba @OpsCoder 
tarqatildi @Space_Coder_Team kanalida */

if($data == "menyu" and joinchat($ccid) == "true"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⭐NOTCOIN savdo rasmiy botiga xush kelibsiz:</b>

Siz ushbu bot bilan NOTCOINLARNI sotishingiz mumkin💸

<pre>NOTCOIN

10.000.000 = *********so'm
100.000.000 = *********so'm</pre>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💰 Savdoni Boshlash",'callback_data'=>"savdo"]],
[['text'=>"Notcoin Pre-Market",'url'=>"https://getgems.io/notcoin"]],
//https://getgems.io/notcoin
]])
]);
unlink("step/$ccid.txt");
}

/*funksiyalar*/


if($data == "savdon" and joinchat($ccid) == "true"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>SAVDO BO'LIMIGA XUSH KELIBSIZ!</b>

<pre>Qancha NOTCOIN sotmoqchisiz📤</pre>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"10.000.000",'callback_data'=>"10mlntasdiq"]],
[['text'=>"100.000.000",'callback_data'=>"100000000tasdiq"]],
[['text'=>"EXIT⛔",'callback_data'=>"menyu"]],
]])
]);
}

if($data == "savdo" and joinchat($ccid) == "true"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>SOTUV BOʻLIMIGA XUSH KELIBSIZ!</b>

<i>NOTCOINLARINGIZNI SOTGANINGIZDAN SOʻNG,</i>
<pre>Pullarizgizni Qaysi Usulda Qabul qilmoqchisiz?</pre>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🗂Click",'callback_data'=>"savdon"]],
[['text'=>"🅿️ayme",'callback_data'=>"savdon"]],
[['text'=>"🔴Uzum Bank",'callback_data'=>"savdon"]],
[['text'=>"🔵UzCard",'callback_data'=>"savdon"]],
[['text'=>"🔶️Humo",'callback_data'=>"savdon"]],
[['text'=>"🔷️Visa",'callback_data'=>"savdon"]],
[['text'=>"EXIT⛔",'callback_data'=>"menyu"]],
]])
]);
}


if($data == "100tasdiq" and joinchat($ccid) == "true"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Narx Aniqlandi!</b>

<i>100.000 notcoin</i>
<i>Narx: %nomalum xatolik$ </i>

<pre>Savdoni Tasdiqlaysizmi?</pre>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"Tasdiqlash✅",'callback_data'=>"100"]],
[['text'=>"EXIT⛔",'callback_data'=>"menyu"]],
]])
]);
}

if($data == "1000000tasdiq" and joinchat($ccid) == "true"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Narx Aniqlandi!</b>

<i>1.000.000 notcoin</i>
<i>Narx: 150$ </i>

<pre>Savdoni Tasdiqlaysizmi?</pre>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"Tasdiqlash✅",'callback_data'=>"1000000"]],
[['text'=>"EXIT⛔",'callback_data'=>"menyu"]],
]])
]);
}

if($data == "10mlntasdiq" and joinchat($ccid) == "true"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Narx Aniqlandi!</b>

<i>10.000.000 notcoin</i>
<i>Narx: %nomalum xatolik$ </i>

<pre>Savdoni Tasdiqlaysizmi?</pre>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"Tasdiqlash✅",'callback_data'=>"10mln"]],
[['text'=>"EXIT⛔",'callback_data'=>"menyu"]],
]])
]);
}

if($data == "100000000tasdiq" and joinchat($ccid) == "true"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Narx Aniqlandi!</b>

<i>100.000.000 notcoin</i>
<i>Narx: %nomalum xatolik$</i>

<pre>Savdoni Tasdiqlaysizmi?</pre>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"Tasdiqlash✅",'callback_data'=>"100000000"]],
[['text'=>"EXIT⛔",'callback_data'=>"menyu"]],
]])
]);
}



if($data == "100" and joinchat($ccid) == "true"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>$nameru
«100.000NOTCOIN» SOTMOQCHI</b>",
'parse_mode'=>"html",
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Muvaffaqiyatli🎉</b>

<i>️👤Foydalanuvchi: <a href='tg://user?id=$ccid'>Notcoin sotuvchi</a>
°°°°°°°°°°°°°°°°°°°°°°°°
🛡ID: $ccid
°°°°°°°°°°°°°°°°°°°°°°°°
⭐Notcoin: 100.000🛒
°°°°°°°°°°°°°°°°°°°°°°°°
🔵Narx: 15$ 
°°°°°°°°°°°°°°°°°°°°°°°°
⏰Soat: $soat
°°°°°°°°°°°°°°°°°°°°°°°°
⚠️Maxfiy kod: $a
°°°°°°°°°°°°°°°°°°°°°°°°</i>
<pre>⚠️Maxfiy kodni hech kimga bermang!</pre>

<b>Siz Notcoin Sotish Uchun Shartnomani qabul qildingiz!🗂
°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°
Ushbu shartnoma sizga Notcoinlarni sotishda yordam beradi!🛒
°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°
Ushbu Xabarni Saqlab qo‘ying tez orada notcoin savdosi ishga tushadi🤫</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"EXIT⛔",'callback_data'=>"menyu"]],
]])
]);
}

if($data == "1000000" and joinchat($ccid) == "true"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b><a href='tg://user?id=$ccid'>Foydalanuvchi</a>
«1 .000.000NOTCOIN» SOTMOQCHI</b>",
'parse_mode'=>"html",
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Muvaffaqiyatli🎉</b>

<i>️👤Foydalanuvchi: <a href='tg://user?id=$ccid'>Notcoin sotuvchi</a> 
°°°°°°°°°°°°°°°°°°°°°°°°
🛡ID: $ccid
°°°°°°°°°°°°°°°°°°°°°°°°
⭐Notcoin: 1.000.000🛒
°°°°°°°°°°°°°°°°°°°°°°°°
🔵Narx: 150$ 
°°°°°°°°°°°°°°°°°°°°°°°°
⏰Soat: $soat
°°°°°°°°°°°°°°°°°°°°°°°°
⚠️Maxfiy kod: $a
°°°°°°°°°°°°°°°°°°°°°°°°</i>
<pre>⚠️Maxfiy kodni hech kimga bermang!</pre>

<b>Siz Notcoin Sotish Uchun Shartnomani qabul qildingiz!🗂
°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°
Ushbu shartnoma sizga Notcoinlarni sotishda yordam beradi!🛒
°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°
Ushbu Xabarni Saqlab qo‘ying tez orada notcoin savdosi ishga tushadi🤫</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"EXIT⛔",'callback_data'=>"menyu"]],
]])
]);
}


if($data == "10mln" and joinchat($ccid) == "true"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b><a href='tg://user?id=$ccid'>Foydalanuvchi</a>
«10.000.000NOTCOIN» SOTMOQCHI</b>",
'parse_mode'=>"html",
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Muvaffaqiyatli🎉</b>

<i>️👤Foydalanuvchi: <a href='tg://user?id=$ccid'>Notcoin sotuvchi</a>
°°°°°°°°°°°°°°°°°°°°°°°°
🛡ID: $ccid
°°°°°°°°°°°°°°°°°°°°°°°°
⭐Notcoin: 10.000.000🛒
°°°°°°°°°°°°°°°°°°°°°°°°
🔵Narx: %nomalum xatolik$
°°°°°°°°°°°°°°°°°°°°°°°°
⏰Soat: $soat
°°°°°°°°°°°°°°°°°°°°°°°°
⚠️Maxfiy kod: $a
°°°°°°°°°°°°°°°°°°°°°°°°</i>
<pre>⚠️Maxfiy kodni hech kimga bermang!</pre>

<b>Siz Notcoin Sotish Uchun Shartnomani qabul qildingiz!🗂
°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°
Ushbu shartnoma sizga Notcoinlarni sotishda yordam beradi!🛒
°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°
.</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"EXIT⛔",'callback_data'=>"menyu"]],
]])
]);
}


if($data == "100000000" and joinchat($ccid) == "true"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b><a href='tg://user?id=$ccid'>Foydalanuvchi</a>
«100.000.000NOTCOIN» SOTMOQCHI</b>",
'parse_mode'=>"html",
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Muvaffaqiyatli🎉</b>

<i>️👤Foydalanuvchi: <a href='tg://user?id=$ccid'>Notcoin sotuvchi</a>
°°°°°°°°°°°°°°°°°°°°°°°°
🛡ID: $ccid
°°°°°°°°°°°°°°°°°°°°°°°°
⭐Notcoin: 100.000.000🛒
°°°°°°°°°°°°°°°°°°°°°°°°
🔵Narx: %nomalum xatolik$
°°°°°°°°°°°°°°°°°°°°°°°°
⏰Soat: $soat
°°°°°°°°°°°°°°°°°°°°°°°°
⚠️Maxfiy kod: $a
°°°°°°°°°°°°°°°°°°°°°°°°</i>
<pre>⚠️Maxfiy kodni hech kimga bermang!</pre>

<b>Siz Notcoin Sotish Uchun Shartnomani qabul qildingiz!🗂
°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°
Ushbu shartnoma sizga Notcoinlarni sotishda yordam beradi!🛒
°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°
</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"EXIT⛔",'callback_data'=>"menyu"]],
]])
]);
}

/*manba @OpsCoder 
tarqatildi @space_coder_team kanalida */


/*funksiyalar*/
if($data=="boglanish"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Murojaat matnini yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔍 Ortga",'callback_data'=>"menyu"]],
]])
]);
file_put_contents("step/$ccid.txt","murojat");
}

if($userstep=="murojat"){
if($data=="menyu"){
unlink("step/$cid.txt");
}else{
file_put_contents("step/$cid.murojat","$cid");
$murojat=file_get_contents("step/$cid.murojat");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>📨 Yangi murojat keldi:</b> <a href='tg://user?id=$murojat'>$murojat</a>

<b>📑 Murojat matni:</b> $tx

<b>⏰ Kelgan vaqti:</b> $soat",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💌 Javob yozish",'callback_data'=>"yozish=$murojat"]],
]])
]);
unlink("step/$murojat.txt");
bot('sendMessage',[
'chat_id'=>$murojat,
'text'=>"<b>✅ Murojaatingiz yuborildi.</b>

<i>Tez orada javob qaytaramiz!</i>",
'parse_mode'=>'html',
]);
}}

if(mb_stripos($data,"yozish=")!==false){
$odam=explode("=",$data)[1];
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Javob matnini yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔍 Ortga ",'callback_data'=>"menyu"]],
]])
]);
file_put_contents("step/$ccid.txt","javob");
file_put_contents("step/$ccid.javob","$odam");
}

if($userstep=="javob"){
if($data=="menyu"){
unlink("step/$admin.txt");
unlink("step/$admin.javob");
}else{
$murojat=file_get_contents("step/$cid.javob");
bot('sendMessage',[
'chat_id'=>$murojat,
'text'=>"<b>☎️ Administrator:</b>

<i> $tx </i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"Javob yozish",'callback_data'=>"boglanish"]],
]])
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Javob yuborildi</b>",
'parse_mode'=>"html",
]);
unlink("step/$murojat.murojat");
unlink("step/$admin.txt");
unlink("step/$admin.javob");
}}

$admin1_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"📨 Xabar yuborish"]],
[['text'=>"📢 Kanallar"],['text'=>"📊 Statistika"]],
]]);

if($tx == "🗄 Boshqaruv" and $cid == $admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>🗄 Boshqaruv paneliga xush kelibsiz!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu
]);
unlink("step/$cid.txt");
unlink("miqdor.txt");
unlink("fbsh.txt");
}

$oddiy_xabar = file_get_contents("oddiy.txt");
if($data == "oddiy_xabar" and $ccid==$admin){
$lich=substr_count($statistika,"\n");
bot('deleteMessage',[
'chat_id'=>$admin,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>$lich ta foydalanuvchiga yuboriladigan xabar matnini yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("oddiy.txt","oddiy");
}
if($oddiy_xabar=="oddiy" and $cid==$admin){
if($tx=="🗄 Boshqaruv"){
unlink("oddiy.txt");
}else{
$lich=substr_count($statistika,"\n");
bot('sendmessage',[
'chat_id'=>$admin,
'text'=>"<b>$lich ta foydalanuvchiga xabar yuborish boshlandi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
$lichka = explode("\n",$statistika);
foreach($lichka as $lichkalar){
$usr=bot("sendMessage",[
'chat_id'=>$lichkalar,
'text'=>$text,
'parse_mode'=>'HTML'
]);
unlink("oddiy.txt");
}}}
if($usr){
$lich=substr_count($statistika,"\n");
bot("sendmessage",[
'chat_id'=>$admin,
'text'=>"<b>$lich ta foydalanuvchiga muvaffaqiyatli yuborildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("oddiy.txt");
}

$forward_xabar = file_get_contents("forward.txt");
if($data =="forward_xabar" and $ccid==$admin){
$lich=substr_count($statistika,"\n");
bot('deleteMessage',[
'chat_id'=>$admin,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>$lich ta foydalanuvchiga yuboriladigan xabarni forward shaklida yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("forward.txt","forward");
}
if($forward_xabar=="forward" and $cid==$admin){
if($tx=="🗄 Boshqaruv"){
unlink("forward.txt");
}else{
$lich=substr_count($statistika,"\n");
bot('sendmessage',[
'chat_id'=>$admin,
'text'=>"<b>$lich ta foydalanuvchiga xabar yuborish boshlandi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
$lichka = explode("\n",$statistika);
foreach($lichka as $lichkalar){
$fors=bot("forwardMessage",[
'from_chat_id'=>$cid,
'chat_id'=>$lichkalar,
'message_id'=>$mid,
]);
unlink("forward.txt");
}}}
if($fors){
$lich=substr_count($statistika,"\n");
bot("sendmessage",[
'chat_id'=>$admin,
'text'=>"<b>$lich ta foydalanuvchiga muvaffaqiyatli yuborildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("forward.txt");
}

if($tx=="📨 Xabar yuborish" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>📨 Yuboriladigan xabar turini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=> json_encode([
'inline_keyboard'=>[
[['text'=>"Oddiy xabar",'callback_data'=>"oddiy_xabar"]],
[['text'=>"Forward xabar",'callback_data'=>"forward_xabar"]],
]])
]);
}

$admin6_menu = json_encode([
'inline_keyboard'=>[
[['text'=>"🔐 Majburiy obuna",'callback_data'=>"majburiy_obuna"]],
]]);

if($data=="kanalsoz" and $ccid==$admin){
bot('deleteMessage',[
'chat_id'=>$admin,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔐 Majburiy obuna",'callback_data'=>"majburiy_obuna"]],
]])
]);
unlink("step/$ccid.txt");
}

if($tx == "📊 Statistika" and $cid == $admin){
$lich=substr_count($statistika,"\n");
$load = sys_getloadavg();
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>💡 O'rtacha yuklanish:</b> <code>$load[0]</code>

👥 <b>Foydalanuvchilar: $lich ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔁 Yangilash",'callback_data'=>"stats"]],
]])
]);
}

if($data=="stats" and $ccid == $admin){
$lich=substr_count($statistika,"\n");
$load = sys_getloadavg();
bot('deleteMessage',[
'chat_id'=>$admin,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>💡 O'rtacha yuklanish:</b> <code>$load[0]</code>

👥 <b>Foydalanuvchilar: $lich ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔁 Yangilash",'callback_data'=>"stats"]],
]])
]);
}

if($tx=="📢 Kanallar" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin6_menu
]);
}

if($data=="majburiy_obuna" and $ccid==$admin){
bot('editMessageText',[
'chat_id'=>$admin,
'message_id'=>$cmid,
'text'=>"<b>Majburiy obunalarni sozlash bo'limidasiz:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📋 Ro'yxatni ko'rish",'callback_data'=>"majburiy_obuna3"]],
[['text'=>"➕ Kanal qo'shish",'callback_data'=>"majburiy_obuna1"],['text'=>"🗑 O'chirish",'callback_data'=>"majburiy_obuna2"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"kanalsoz"]],

]])
]);
unlink("step/$cid.txt");
}

$majburiy = file_get_contents("maj.txt");
if($data=="majburiy_obuna1" and $ccid == $admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>📢 Kerakli kanalni manzilini yuboring:</b>

Namuna: @Editphp",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("maj.txt","majburiy1");
}
if($majburiy == "majburiy1" and $cid==$admin){
if($tx=="🗄 Boshqaruv"){
unlink("maj.txt");
}else{
if(stripos($text,"@")!==false){
if($kanallar == null){
file_put_contents("channel.txt",$text);
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"<b>$text - kanal qo'shildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("maj.txt");
}else{
file_put_contents("channel.txt","$kanallar\n$text");
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"<b>$text - kanal qo'shildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("maj.txt");
}}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⚠️ Kanal manzili kiritishda xatolik:</b>

Masalan: @Editphp",
'parse_mode'=>'html',
]);
}}}

if($data=="majburiy_obuna2" and $ccid == $admin){
bot('deleteMessage',[
'chat_id'=>$admin,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>🗑 Kanallar o'chirildi!</b>",
'parse_mode'=>"html",
]);
unlink("channel.txt");
}

if($data=="majburiy_obuna3" and $ccid==$admin){
if($kanallar==null){
bot('editMessageText',[
'chat_id'=>$admin,
'message_id'=>$cmid,
'text'=>"<b>Kanallar ulanmagan!</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"majburiy_obuna"]],
]])
]);
}else{
$soni = substr_count($kanallar,"@");
bot('editMessageText',[
'chat_id'=>$admin,
'message_id'=>$cmid,
'text'=>"<b>Ulangan kanallar ro'yxati ⤵️</b>
➖➖➖➖➖➖➖➖

<i>$kanallar</i>

<b>Ulangan kanallar soni:</b> $soni ta",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"majburiy_obuna"]],
]])
]);
}}

if($tx=="/panel" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"🖥",
'reply_markup'=>$admin1_menu,
]);
unlink("admin/$cid.txt");
unlink("fbsh.txt");
}
?>