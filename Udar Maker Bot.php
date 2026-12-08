<?php
define('API_KEY',"API_TOKEN");

// Manba: @ViPKons 👨‍💻 Dasturchi: @Builder24 iltimos manbasiz tarqatmang.

$admin = "ADMIN_ID";
$xostfile = "MyKons";
$botkanal = "@MyKonsUz";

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
// Manba: @ViPKons 👨‍💻 Dasturchi: @Builder24 iltimos manbasiz tarqatmang.
function hisob(){
$text = "🏆 TOP10 = Hisoblar\n\n";
$daten = [];
$rev = [];
$fayllar = glob("foydalanuvchi/hisob/*.*");
foreach($fayllar as $file){
if(mb_stripos($file,".txt")!==false){
$value = file_get_contents($file);
$id = str_replace(["foydalanuvchi/hisob/",".txt"],["",""],$file);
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
$text.= "<b>{$order}</b>. <a href='tg://user?id={$id}'>{$id}</a> - "."<code>".$reversed[$i]."</code>"." <b>so'm</b>"."\n";
}
return $text;
}
// Manba: @ViPKons 👨‍💻 Dasturchi: @Builder24 iltimos manbasiz tarqatmang.
function referal(){
$text = "🏆 TOP10 = Reyting\n\n";
$daten = [];
$rev = [];
$fayllar = glob("foydalanuvchi/referal/*.*");
foreach($fayllar as $file){
if(mb_stripos($file,".txt")!==false){
$value = file_get_contents($file);
$id = str_replace(["foydalanuvchi/referal/",".txt"],["",""],$file);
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
$text.= "<b>{$order}</b>. <a href='tg://user?id={$id}'>{$id}</a> - "."<code>".$reversed[$i]."</code>"." <b>ta</b>"."\n";
}
return $text;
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
$kanallar=file_get_contents("sozlamalar/kanal/ch.txt");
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
}}
$array['inline_keyboard']["$i"][0]['text'] = "🔄 Tekshirish";
$array['inline_keyboard']["$i"][0]['callback_data'] = "check";
if($uns == true){
bot('sendMessage',[
'chat_id'=>$id,
'text'=>"⛔️ <b>Botdan to'liq foydalanish uchun</b> quyidagi kanallarga obuna bo'ling:",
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
$cid = $message->chat->id;
$tx = $message->text;
$mid = $message->message_id;
$name = $message->from->first_name;
$fid = $message->from->id;
$callback = $update->callback_query;
$data = $callback->data;
$callid = $callback->id;
$ccid = $callback->message->chat->id;
$step = file_get_contents("step/$cid.step");
$cmid = $callback->message->message_id;
$from_id = $update->message->from->id;
$token = $message->text;
$text = $message->text;
$message_id = $callback->message->message_id;
$data = $update->callback_query->data;
$callcid=$update->callback_query->message->chat->id;
$doc = $update->message->document;
$doc_id = $doc->file_id;
$cqid = $update->callback_query->id;
$callfrid = $update->callback_query->from->id;
$botname = bot('getme',['bot'])->result->username;
#-----------------------------
mkdir("foydalanuvchi");
mkdir("foydalanuvchi/bot/$fid");
mkdir("foydalanuvchi/referal");
mkdir("foydalanuvchi/hisob");
mkdir("sozlamalar/hamyon");
mkdir("sozlamalar/kanal");
mkdir("sozlamalar/tugma");
mkdir("sozlamalar/matn");
mkdir("sozlamalar/bot");
mkdir("sozlamalar/pul");
mkdir("statistika");
mkdir("sozlamalar");
mkdir("botlar");
mkdir("step");
mkdir("ban");
#-----------------------------

if(!file_exists("foydalanuvchi/hisob/$fid.karta")){
file_put_contents("foydalanuvchi/hisob/$fid.karta","0");
}
if(!file_exists("foydalanuvchi/hisob/$fid.1.txt")){
file_put_contents("foydalanuvchi/hisob/$fid.1.txt","0");
}
if(!file_exists("foydalanuvchi/hisob/$fid.1txt")){
file_put_contents("foydalanuvchi/hisob/$fid.1txt","0");
}
if(!file_exists("foydalanuvchi/hisob/$fid.txt")){
file_put_contents("foydalanuvchi/hisob/$fid.txt","0");
}
if(!file_exists("foydalanuvchi/referal/$fid.txt")){
file_put_contents("foydalanuvchi/referal/$fid.txt","0");
}
if(!file_exists("sozlamalar/pul/referal.txt")){
file_put_contents("sozlamalar/pul/referal.txt","100");
}
if(!file_exists("sozlamalar/pul/kunlik.txt")){
file_put_contents("sozlamalar/pul/kunlik.txt","100");
}
if(!file_exists("sozlamalar/pul/valyuta.txt")){
file_put_contents("sozlamalar/pul/valyuta.txt","so'm");
}
if(!file_exists("sozlamalar/tugma/tugma1.txt")){
file_put_contents("sozlamalar/tugma/tugma1.txt","🖥 Botlarni boshqarish");
}
if(!file_exists("sozlamalar/tugma/tugma2.txt")){
file_put_contents("sozlamalar/tugma/tugma2.txt","💳 Hisobim");
}
if(!file_exists("sozlamalar/tugma/tugma3.txt")){
file_put_contents("sozlamalar/tugma/tugma3.txt","🏦 Pul ishlash");
}
if(!file_exists("sozlamalar/tugma/tugma4.txt")){
file_put_contents("sozlamalar/tugma/tugma4.txt","🛒 Bot do'koni");
}
if(!file_exists("sozlamalar/tugma/tugma5.txt")){
file_put_contents("sozlamalar/tugma/tugma5.txt","📋 Ma'lumotlar");
}
if(!file_exists("sozlamalar/tugma/tugma6.txt")){
file_put_contents("sozlamalar/tugma/tugma6.txt","🔗 Taklifnoma");
}
if(!file_exists("sozlamalar/kanal/ch.txt")){
file_put_contents("sozlamalar/kanal/ch.txt","");
}
if(!file_exists("sozlamalar/matn/start.txt")){
file_put_contents("sozlamalar/matn/start.txt","<b>🖥 Asosiy menyudasiz</b>");
}
if(!file_exists("statistika/hammabot.txt")){  
file_put_contents("statistika/hammabot.txt","0");
}
if(file_get_contents("statistika/obunachi.txt")){
} else{
file_put_contents("statistika/obunachi.txt", "0");
}

$kiritgan=file_get_contents("foydalanuvchi/hisob/$fid.1.txt");
$karta=file_get_contents("foydalanuvchi/hisob/$fid.karta");
$asosiy=file_get_contents("foydalanuvchi/hisob/$fid.txt");
$pul = file_get_contents("sozlamalar/pul/valyuta.txt");
$taklifpul = file_get_contents("sozlamalar/pul/referal.txt");
$tugma1 = file_get_contents("sozlamalar/tugma/tugma1.txt");
$tugma2 = file_get_contents("sozlamalar/tugma/tugma2.txt");
$tugma3 = file_get_contents("sozlamalar/tugma/tugma3.txt");
$tugma4 = file_get_contents("sozlamalar/tugma/tugma4.txt");
$tugma5 = file_get_contents("sozlamalar/tugma/tugma5.txt");
$tugma6 = file_get_contents("sozlamalar/tugma/tugma6.txt");
$kanallar=file_get_contents("sozlamalar/kanal/ch.txt");
#-----------------------------------#
$kategoriya = file_get_contents("sozlamalar/bot/kategoriya.txt");
$royxat = file_get_contents("sozlamalar/bot/$kategoriya/royxat.txt");
$type = file_get_contents("sozlamalar/bot/$kategoriya/$royxat/turi.txt");
$narx = file_get_contents("sozlamalar/bot/$kategoriya/$royxat/narx.txt");
$tavsif = file_get_contents("sozlamalar/bot/$kategoriya/$royxat/tavsif.txt");
#-----------------------------------#
$kategoriya2 = file_get_contents("sozlamalar/hamyon/kategoriya.txt");
$raqam = file_get_contents("sozlamalar/hamyon/$kategoriya2/raqam.txt");
#-----------------------------------#

$saved = file_get_contents("step/odam.txt");
$ban = file_get_contents("ban/$fid.txt");
$post = file_get_contents("step/mid.txt");
$statistika = file_get_contents("statistika/obunachi.txt");
$hammabot=file_get_contents("statistika/hammabot.txt");
$kunnarx=file_get_contents("sozlamalar/pul/kunlik.txt");
$soat=date("H:i",strtotime("2 hour"));
$userstep=file_get_contents("step/$fid.txt");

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

$start = "💎 Salom: <b>$name!</b>\n\n🤖 @$botname ga hush kelibsiz!";

$asosiymenu = "<i>🖥️ Asosiy menyuga qaytdingiz.</i>";

$main_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"$tugma1"]],
[['text'=>"$tugma3"],['text'=>"$tugma2"]],
[['text'=>"$tugma4"],['text'=>"$tugma5"]],
]]);

$main_menuad = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"$tugma1"]],
[['text'=>"$tugma3"],['text'=>"$tugma2"]],
[['text'=>"$tugma4"],['text'=>"$tugma5"]],
[['text'=>"🗄 Boshqaruv"]],
]]);

if($tx=="/start"){
if($cid==$admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"$start",
'parse_mode'=>"html",
'reply_markup'=>$main_menuad,
]);
unlink("step/$cid.txt");
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"$start",
'parse_mode'=>"html",
'reply_markup'=>$main_menu,
]);
unlink("step/$cid.txt");
}}

if($tx=="◀️ Orqaga"){
if($cid==$admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"$asosiymenu",
'parse_mode'=>"html",
'reply_markup'=>$main_menuad,
]);
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"$asosiymenu",
'parse_mode'=>"html",
'reply_markup'=>$main_menu,
]);
}}

if(mb_stripos($text,"/start")!==false){
$refid = explode(" ",$text);
$refid = $refid[1];
if(strlen($refid)>0 and $refid>0){
if($refid == $cid){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"$start",
'parse_mode'=>'html',
'reply_markup'=>$main_menu,
]);
}else{
$statistika = file_get_contents("statistika/obunachi.txt");
if(mb_stripos($statistika,"$cid")!==false){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"$start",
'parse_mode'=>'html',
'reply_markup'=>$main_menu,
]);
}else{
bot('SendMessage',[
'chat_id'=>$refid,
'text'=>"<b>📳 Sizda yangi taklif mavjud!</b>",
'parse_mode'=>'html',
]);
file_put_contents("step/$cid.id","$refid");
file_put_contents("step/$cid.cid","$refid");
$joinkey = joinchat($cid);
if($joinkey != null){
$pulim = file_get_contents("foydalanuvchi/hisob/$refid.txt");
$a = $pulim + $taklifpul;
file_put_contents("foydalanuvchi/hisob/$refid.txt","$a");
$odam = file_get_contents("foydalanuvchi/referal/$refid.txt");
$b = $odam + 1;
file_put_contents("foydalanuvchi/referal/$refid.txt","$b");
bot('SendMessage',[
'chat_id'=>$refid,
'text'=>"💵 Hisobingizga $taklifpul $pul qo'shildi!",
'parse_mode'=>'html',
]);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"$start",
'parse_mode'=>'html',
'reply_markup'=>$main_menu,
]);
unlink("step/$cid.id");
unlink("step/$cid.cid");
}}}}}

if($data == "check"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if(joinchat($ccid)==true){
$refid = file_get_contents("step/$ccid.id");
$cid3 = file_get_contents("step/$ccid.cid");
if($refid !=$cid3){
if($ccid != $admin){
bot('SendMessage',[
'chat_id'=>$ccid,
'text'=>"$start",
'parse_mode'=>'html',
'reply_markup'=>$main_menu,
]);
}else{
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"$start",
'parse_mode'=>'html',
'reply_markup'=>$main_menuad,
]);
}}else{
$pulim = file_get_contents("foydalanuvchi/hisob/$cid3.txt");
$a = $pulim + $taklifpul;
$odam = file_get_contents("foydalanuvchi/referal/$cid3.txt");
$b = $odam + 1;
file_put_contents("foydalanuvchi/hisob/$cid3.txt","$a");
file_put_contents("foydalanuvchi/referal/$cid3.txt","$b");
if($ccid != $admin){
bot('SendMessage',[
'chat_id'=>$ccid,
'text'=>"$start",
'parse_mode'=>'html',
'reply_markup'=>$main_menu,
]);
}else{
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"$start",
'parse_mode'=>'html',
'reply_markup'=>$main_menuad,
]);
}
bot('SendMessage',[
'chat_id'=>$cid3,
'text'=>"💵 Hisobingizga $taklifpul $pul qo'shildi!",
'parse_mode'=>'html',
]);
unlink("step/$ccid.id");
unlink("step/$ccid.cid");
}}}

$admin1_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"⚙ Asosiy sozlamalar"]],
[['text'=>"📢 Kanallar"],['text'=>"📊 Statistika"]],
[['text'=>"🔎 Foydalanuvchini boshqarish"]],
[['text'=>"📨 Xabarnoma"],['text'=>"◀️ Orqaga"]],
]]);

if($tx=="/hisob"){
$hisoblar = hisob();
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"$hisoblar",
'parse_mode'=>"html",
]);
}

if($tx=="/dost"){
$hisoblar = referal();
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"$hisoblar",
'parse_mode'=>"html",
]);
}
// Manba: @ViPKons 👨‍💻 Dasturchi: @Builder24 iltimos manbasiz tarqatmang.
if($tx == "⚙ Asosiy sozlamalar" and $cid == $admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>⚙ Asosiy sozlamalar bo'limiga xush kelibsiz!</b>

<i>Nimani o'zgartiramiz?</i>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"*⃣ Birlamchi sozlamalar"]],
[['text'=>"💳 Hamyonlar"],['text'=>"🤖 Botlar"]],
[['text'=>"🗄 Boshqaruv"]],
]])
]);
}

if($tx=="*⃣ Birlamchi sozlamalar" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>*⃣ Birlamchi sozlamalar bo'limi:

1. Valyuta nomi:</b> $pul
<b>2. Taklif narxi:</b> $taklifpul $pul
<b>3. Kunlik to'lov narxi:</b> $kunnarx $pul",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"1",'callback_data'=>"valyuta_nomi"],['text'=>"2",'callback_data'=>"taklif_narxi"],['text'=>"3",'callback_data'=>"tolov_narxi"]],
]])
]);
}

if($tx == "🗄 Boshqaruv" and $cid == $admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>🗄 Boshqaruv paneliga xush kelibsiz!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu
]);
unlink("step/$cid.txt");
}

if($data == "oddiy_xabar" and $ccid==$admin){
$odam=substr_count($statistika,"\n");
bot('deleteMessage',[
'chat_id'=>$admin,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>$odam ta foydalanuvchiga yuboriladigan xabar matnini yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","oddiy");
}
if($userstep=="oddiy" and $cid==$admin){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$odam=substr_count($statistika,"\n");
bot('sendmessage',[
'chat_id'=>$admin,
'text'=>"<b>$odam ta foydalanuvchiga xabar yuborish boshlandi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
$odam = explode("\n",$statistika);
foreach($odam as $odamlar){
$usr=bot("sendMessage",[
'chat_id'=>$odamlar,
'text'=>"<b>$text</b>",
'parse_mode'=>'html'
]);
unlink("step/$cid.txt");
}}}
if($usr){
$odam=substr_count($statistika,"\n");
bot("sendmessage",[
'chat_id'=>$admin,
'text'=>"<b>$odam ta foydalanuvchiga muvaffaqiyatli yuborildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
}

if($data =="forward_xabar" and $ccid==$admin){
$odam=substr_count($statistika,"\n");
bot('deleteMessage',[
'chat_id'=>$admin,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>$odam ta foydalanuvchiga yuboriladigan xabarni forward shaklida yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","forward");
}
if($userstep=="forward" and $cid==$admin){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$odam=substr_count($statistika,"\n");
bot('sendmessage',[
'chat_id'=>$admin,
'text'=>"<b>$odam ta foydalanuvchiga xabar yuborish boshlandi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
$odam = explode("\n",$statistika);
foreach($odam as $odamlar){
$fors=bot("forwardMessage",[
'from_chat_id'=>$cid,
'chat_id'=>$odamlar,
'message_id'=>$mid,
]);
unlink("step/$cid.txt");
}}}
if($fors){
$odam=substr_count($statistika,"\n");
bot("sendmessage",[
'chat_id'=>$admin,
'text'=>"<b>$odam ta foydalanuvchiga muvaffaqiyatli yuborildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
}

if($tx=="📨 Xabarnoma" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>📨 Yuboriladigan xabar turini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=> json_encode([
'inline_keyboard'=>[
[['text'=>"Oddiy xabar",'callback_data'=>"oddiy_xabar"],['text'=>"Forward xabar",'callback_data'=>"forward_xabar"]],
]])
]);
}

if($tx == "🤖 Botlar" and $cid == $admin){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"🤖 <b>Botlarni sozlash bo'limidasiz:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🤖 Botlarni sozlash",'callback_data'=>"BotSet"]],
[['text'=>"📂 Bo'limlarni sozlash",'callback_data'=>"kategoriya"]],
[['text'=>"🗑 Barchasini tozalash",'callback_data'=>"toza"]],
]])
]);
}

if($data == "toza"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⚠️ Ushbu holatda bo'limlarni tozalasangiz, keyinchalik qayta tiklab bo'lmaydi</b>

Shu bilan birgalikda bo'lim, va botlarni barchasi o'chiriladi!",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"barcha2"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"bbosh"]],
]])
]);
}

if($data=="barcha2" and $ccid == $admin){
bot('deleteMessage',[
'chat_id'=>$admin,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Barcha malumotlar tozlalandi</b>",
'parse_mode'=>"html",
]);
deleteFolder("sozlamalar/bot/");
}

if($data == "bbosh"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"🤖 <b>Botlarni sozlash bo'limidasiz:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🤖 Botlarni sozlash",'callback_data'=>"BotSet"]],
[['text'=>"📂 Bo'limlarni sozlash",'callback_data'=>"kategoriya"]],
[['text'=>"🗑 Barchasini tozalash",'callback_data'=>"toza"]],
]])
]);
}

if($data == "kategoriya"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"📂 <b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➕ Yangi bo'lim qo'shish",'callback_data'=>"AdKat"]],
[['text'=>"📄 Bo'limlar ro'yxati",'callback_data'=>"listKat"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"bbosh"]]
]])
]);
}

if($data == "BotSet"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"🤖 <b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➕ Bot qo'shish",'callback_data'=>"AdBot"]],
[['text'=>"📄 Botlar ro'yxati",'callback_data'=>"listBot"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"bbosh"]]
]])
]);
}

if($data == "listKat"){
$more = explode("\n",$kategoriya);
$soni = substr_count($kategoriya,"\n");
$keys=[];
for ($for = 1; $for <= $soni; $for++) {
$title=str_replace("\n","",$more[$for]);
$keys[]=["text"=>"📁 $title","callback_data"=>"setKat-$title"];
$keysboard2 = array_chunk($keys, 1);
$keysboard2[] = [['text'=>"◀️ Orqaga",'callback_data'=>"kategoriya"]];
$key = json_encode([
'inline_keyboard'=>$keysboard2,
]);
}
if($kategoriya != null){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>Quyidagi bo'limlardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>$key,
]);
}else{
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"🤷🏻‍♂ Bo'limlar qo'shilmagan!",
'show_alert'=>true,
]);
}}

if(mb_stripos($data, "setKat-")!==false){
$ex = explode("-",$data);
$kat = $ex[1];
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"📁 <b>Bo'lim nomi:</b> $kat",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"✏ Nomni o'zgartirish",'callback_data'=>"tahrir-$kat"]],
[['text'=>"🗑 Bo'limni o'chirish",'callback_data'=>"delKat-$kat"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"listKat"]]
]])
]);
}

if(mb_stripos($data, "tahrir-")!==false){
$kat = explode("-",$data)[1];
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Hozirgi holat:</b> $kat

Yangi qiymatni yuboring:",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tahrir-$kat");
}

if(mb_stripos($userstep, "tahrir-")!==false){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
if(isset($text)){
$kat = explode("-",$userstep)[1];
$a = str_replace($kat,$text,$kategoriya);
file_put_contents("sozlamalar/bot/kategoriya.txt",$a);
rename("sozlamalar/bot/$kat","sozlamalar/bot/$text");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⚠️ Faqat harflardan foydalaning!</b>",
'parse_mode'=>'html',
]);
}}}

if(mb_stripos($data, "delKat-")!==false){
$ex = explode("-",$data);
$kat = $ex[1];
$k = str_replace("\n".$kat."","",$kategoriya);
file_put_contents("sozlamalar/bot/kategoriya.txt",$k);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>$kat - nomli bo'lim o'chirildi</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"kategoriya"]]
]])
]);
deleteFolder("sozlamalar/bot/$kat");
}

if($data == "listBot"){
$kategoriya = file_get_contents("sozlamalar/bot/kategoriya.txt");
$more = explode("\n",$kategoriya);
$soni = substr_count($kategoriya,"\n");
$keys=[];
for ($for = 1; $for <= $soni; $for++) {
$title=str_replace("\n","",$more[$for]);
$keys[]=["text"=>"📁 $title ->","callback_data"=>"setBot-$title"];
$keysboard2 = array_chunk($keys, 1);
$keysboard2[] = [['text'=>"◀️ Orqaga",'callback_data'=>"BotSet"]];
$key = json_encode([
'inline_keyboard'=>$keysboard2,
]);
}
if($kategoriya != null){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⬇️ <b>Quyidagi bo'limlardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>$key,
]);
}else{
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"🤷🏻‍♂ Bo'limlar qo'shilmagan!",
'show_alert'=>true,
]);
}}

if(mb_stripos($data, "setBot-")!==false){
$ex = explode("-",$data);
$kat = $ex[1];
$royxat = file_get_contents("sozlamalar/bot/$kat/royxat.txt");
$ids = explode("\n",$royxat);
$soni = substr_count($royxat,"\n");
foreach($ids as  $id){
$key = [];
$text = "";
for ($for = 1; $for <= $soni; $for++) {
$title = str_replace("\n","",$ids[$for]);
$text .= "<b>$for.🤖</b> ".$ids[$for]."\n";
$key[]=["text"=>"$for.🤖","callback_data"=>"bset-$title-$kat"];
}
$keysboard2 = array_chunk($key, 1);
$keysboard2[] = [['text'=>"◀️ Orqaga",'callback_data'=>"listBot"]];
$key = json_encode([
'inline_keyboard'=>$keysboard2,
]);
}
if($royxat != null){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⬇️ <b>Quyidagi botlardan birini tanlang:</b>

$text",
'parse_mode'=>'html',
'reply_markup'=>$key,
]);
}else{
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"🤷🏻‍♂ Botlar qo'shilmagan!",
'show_alert'=>true,
]);
}}

if(mb_stripos($data, "bset-")!==false){
$ex = explode("-",$data);
$roy = $ex[1];
$kat = $ex[2];
$tavsif = file_get_contents("sozlamalar/bot/$kat/$roy/tavsif.txt");
$type = file_get_contents("sozlamalar/bot/$kat/$roy/turi.txt");
$yaratish = file_get_contents("sozlamalar/bot/$kat/$roy/asosiy.txt");
if($yaratish){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"🤖 Bot nomi: $type
💬 Interfeys tili: O'zbekcha
📆 Kunlik to'lov narxi: $kunnarx $pul

🎁 Bonus sifatida 7 kunlik to'lov bepul taqdim etiladi!

📋 Qo'shimcha ma'lumot: <i>$tavsif</i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"Scriptni o'zgartirish",'callback_data'=>"kod-$type"]],
[['text'=>"Kunlik narx o'zgartirish",'callback_data'=>"editBot-kunlik-$kat-$roy"],['text'=>"Tavsifni o'zgartirish",'callback_data'=>"editBot-tavsif-$kat-$roy"]],
[['text'=>"Turini o'zgartirish",'callback_data'=>"editBot-turi-$kat-$roy"],['text'=>"Botni o'chirish",'callback_data'=>"delBot-$kat-$roy-$type"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"setBot-$kat"]]
]])
]);
}else{
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"🤖 Bot nomi: $type
💬 Interfeys tili: O'zbekcha
📆 Kunlik to'lov narxi: $kunnarx $pul

🎁 Bonus sifatida 7 kunlik to'lov bepul taqdim etiladi!

📋 Qo'shimcha ma'lumot: <i>$tavsif</i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"O'chirish",'callback_data'=>"delBot-$kat-$roy-$type"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"setBot-$kat"]]
]])
]);
}}

if(mb_stripos($data, "editBot-")!==false){
$ex = explode("-",$data)[1];
$kat = explode("-",$data)[2];
$roy = explode("-",$data)[3];
$holat = file_get_contents("sozlamalar/bot/$kat/$roy/$ex.txt");
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Hozirgi holat:</b> $holat

<i>Yangi qiymatni yuboring:</i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","editBot-$ex-$kat-$roy");
}

if(mb_stripos($userstep, "editBot-")!==false){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
if(isset($text)){
$ex = explode("-",$userstep)[1];
$kat = explode("-",$userstep)[2];
$roy = explode("-",$userstep)[3];
file_put_contents("sozlamalar/bot/$kat/$roy/$ex.txt",$text);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⚠️ Faqat harflardan foydalaning!</b>",
'parse_mode'=>'html',
]);
}}}

if(mb_stripos($data, "kod-")!==false){
$ex = explode("-",$data)[1];
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<i>Yangi qiymatni yuboring:</i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","code-$ex");
}

if(mb_stripos($userstep, "code-")!==false){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$ex = explode("-",$userstep);
$type = $ex[1];
if(isset($doc)){
unlink("botlar/$type.php");
$url = json_decode(file_get_contents('https://api.telegram.org/bot'.API_KEY.'/getFile?file_id='.$doc_id),true);
$path=$url['result']['file_path'];
$file = 'https://api.telegram.org/file/bot'.API_KEY.'/'.$path;
$ok = file_put_contents("botlar/$type.php",file_get_contents($file));
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
}}}

if(mb_stripos($data, "delBot-")!==false){
$ex = explode("-",$data);
$kat = $ex[1];
$roy = $ex[2];
$type = $ex[3];
$royxat = file_get_contents("sozlamalar/bot/$kat/royxat.txt");
$k = str_replace("\n".$roy."","",$royxat);
file_put_contents("sozlamalar/bot/$kat/royxat.txt",$k);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>$roy - nomli bot o'chirildi</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"listBot"]]
]])
]);
deleteFolder("sozlamalar/bot/$kat/$roy");
unlink("botlar/$type.php");
}

if($data == "AdKat"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi bo'lim nomini yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt",'AdKat');
}

if($userstep == "AdKat"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$kategoriya = file_get_contents("sozlamalar/bot/kategoriya.txt");
file_put_contents("sozlamalar/bot/kategoriya.txt","$kategoriya\n$text");
mkdir("sozlamalar/bot/$text");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$text - nomli bo'lim qo'shildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
}}

if($data == "AdBot"){
$kategoriya = file_get_contents("sozlamalar/bot/kategoriya.txt");
$more = explode("\n",$kategoriya);
$soni = substr_count($kategoriya,"\n");
$keys=[];
for ($for = 1; $for <= $soni; $for++) {
$title=str_replace("\n","",$more[$for]);
$keys[]=["text"=>"📁 $title ->","callback_data"=>"addb-$title"];
$keysboard2 = array_chunk($keys, 1);
$keysboard2[] = [['text'=>"◀️ Orqaga",'callback_data'=>"BotSet"]];
$AdBot = json_encode([
'inline_keyboard'=>$keysboard2,
]);
}

if($kategoriya != null){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>$AdBot,
]);
}else{
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"Bo'limlar qo'shilmagan!",
'show_alert'=>true,
]);
}}

if(mb_stripos($data, "addb-")!==false){
$ex = explode("-",$data);
$kat = $ex[1];
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>✅ $kat tanlandi</b>

📝 Bot turini yuboring: ",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","botturi-$kat");
}

if(mb_stripos($userstep, "botturi-")!==false){
$ex = explode("-",$userstep);
$kat = $ex[1];
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
if(isset($text)){
$royxat = file_get_contents("sozlamalar/bot/$kat/royxat.txt");
file_put_contents("sozlamalar/bot/$kat/royxat.txt","$royxat\n$text");
mkdir("sozlamalar/bot/$kat/$text");
file_put_contents("sozlamalar/bot/$kat/$text/turi.txt",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"$text <b>nomi qabul qilindi.</b>

📝 Bot tavsifini yuboring:",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$cid.txt","malumot-$kat-$text-$text");
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⚠️ Faqat harflardan foydalaning!</b>",
'parse_mode'=>'html',
]);
}}}

if(mb_stripos($userstep, "malumot-")!==false){
$ex = explode("-",$userstep);
$kat = $ex[1];
$roy = $ex[2];
$type = $ex[3];
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
unlink("sozlamalar/bot/$kat/$roy");
$royxat = file_get_contents("sozlamalar/bot/$kat/royxat.txt");
$k = str_replace("\n".$roy."","",$royxat);
file_put_contents("sozlamalar/bot/$kat/royxat.txt",$k);
}else{
if(isset($text)){
file_put_contents("sozlamalar/bot/$kat/$roy/tavsif.txt",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Qabul qilindi</b>

🗂 Bot kodini yuboring:",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"⏩ O'tkazib yuborish"]],
]])
]);
file_put_contents("step/$cid.txt","script-$kat-$roy-$type");
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⚠️ Faqat harflardan foydalaning!</b>",
'parse_mode'=>'html',
]);
}}}

if(mb_stripos($userstep, "script-")!==false){
$ex = explode("-",$userstep);
$kat = $ex[1];
$roy = $ex[2];
$type = $ex[3];
if($tx=="⏩ O'tkazib yuborish"){
unlink("step/$cid.txt");
file_put_contents("sozlamalar/bot/$kat/$roy/asosiy.txt","");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✅ Yangi bot qo'shildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
}else{
if(isset($doc)){
$url = json_decode(file_get_contents('https://api.telegram.org/bot'.API_KEY.'/getFile?file_id='.$doc_id),true);
$path=$url['result']['file_path'];
$file = 'https://api.telegram.org/file/bot'.API_KEY.'/'.$path;
$ok = file_put_contents("botlar/$type.php",file_get_contents($file));
file_put_contents("sozlamalar/bot/$kat/$roy/asosiy.txt","✅ Yaratish");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✅ Yangi bot qo'shildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Qabul qilindi</b>

🗂 Bot kodini yuboring:",
'parse_mode'=>'html',
]);
}}}

if($data=="taklif_narxi" and $ccid==$admin){
bot('deleteMessage',[
'chat_id'=>$admin,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","taklif");
}
if($userstep == "taklif" and $cid==$admin){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
file_put_contents("sozlamalar/pul/referal.txt","$tx");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu
]);
unlink("step/$cid.txt");
}}

if($data=="tolov_narxi" and $ccid == $admin){
bot('deleteMessage',[
'chat_id'=>$admin,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$cid.txt","tolov");
}
if($userstep == "tolov" and $cid==$admin){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
file_put_contents("sozlamalar/pul/kunlik.txt","$tx");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu
]);
unlink("step/$cid.txt");
}}

if($data=="valyuta_nomi" and $ccid == $admin){
bot('deleteMessage',[
'chat_id'=>$admin,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","valyuta");
}
if($userstep == "valyuta" and $cid==$admin){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
file_put_contents("sozlamalar/pul/valyuta.txt","$tx");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu
]);
unlink("step/$cid.txt");
}}

if($tx=="🔎 Foydalanuvchini boshqarish" and $cid == $admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Kerakli foydalanuvchining ID raqamini yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$cid.txt","idraqam");
}

if($userstep=="idraqam" and $cid==$admin){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
if(file_exists("ban/$tx.txt")){
if(file_exists("foydalanuvchi/hisob/$tx.txt")){
file_put_contents("step/odam.txt",$tx);
$asos = file_get_contents("foydalanuvchi/hisob/$tx.txt");
$tpul = file_get_contents("foydalanuvchi/hisob/$tx.1txt");
$kirit=file_get_contents("foydalanuvchi/hisob/$tx.1.txt");
$odam = file_get_contents("foydalanuvchi/referal/$tx.txt");
bot("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>✅ Foydalanuvchi topildi:</b> <a href='tg://user?id=$tx'>$tx</a>

<b>Asosiy balans:</b> $asos $pul
<b>Takliflari:</b> $odam ta

<b>Kiritgan pullari:</b> $kirit $pul",
'parse_mode'=>"html",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔕 Bandan olish",'callback_data'=>"unban"]],
[['text'=>"➕ Pul qo'shish",'callback_data'=>"val_qoshish"],['text'=>"➖ Pul ayirish",'callback_data'=>"val_ayirish"]],
]])
]); 
unlink("step/$cid.txt");
}else{
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Ushbu foydalanuvchi botdan foydalanmaydi!</b>

<i>Qayta yuboring:</i>",
'parse_mode'=>'html',
]);
}}else{
if(file_exists("foydalanuvchi/hisob/$tx.txt")){
file_put_contents("step/odam.txt",$tx);
$asos = file_get_contents("foydalanuvchi/hisob/$tx.txt");
$tpul = file_get_contents("foydalanuvchi/hisob/$tx.1txt");
$kirit=file_get_contents("foydalanuvchi/hisob/$tx.1.txt");
$odam = file_get_contents("foydalanuvchi/referal/$tx.txt");
bot("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>✅ Foydalanuvchi topildi:</b> <a href='tg://user?id=$tx'>$tx</a>

<b>Asosiy balans:</b> $asos $pul
<b>Takliflari:</b> $odam ta

<b>Kiritgan pullari:</b> $kirit $pul",
'parse_mode'=>"html",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔔 Banlash",'callback_data'=>"ban"]],
[['text'=>"➕ Pul qo'shish",'callback_data'=>"val_qoshish"],['text'=>"➖ Pul ayirish",'callback_data'=>"val_ayirish"]],
]])
]);
unlink("step/$cid.txt");
}else{
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Ushbu foydalanuvchi botdan foydalanmaydi!</b>

<i>Qayta yuboring:</i>",
'parse_mode'=>'html',
]);
}}}}

if($data=="ban"){
file_put_contents("ban/$saved.txt","ban");
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<a href='tg://user?id=$saved'>$saved</a> <b>banlandi</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
bot('sendMessage',[
'chat_id'=>$saved,
'text'=>"<b>Admin tomonidan bloklandingiz!</b>",
'parse_mode'=>"html",
]);
unlink("step/odam.txt");
deleteFolder("foydalanuvchi/bot/$saved/");
}

if($data=="unban"){
unlink("ban/$saved.txt");
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<a href='tg://user?id=$saved'>$saved</a> <b>banlandan olindi</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
bot('sendMessage',[
'chat_id'=>$saved,
'text'=>"<b>Admin tomonidan blokdan olindingiz!</b>",
'parse_mode'=>"html",
]);
unlink("step/odam.txt");
}

if($data == "val_qoshish" and $ccid==$admin){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'parse_mode'=>"html",
'text'=>"<a href='tg://user?id=$saved'>$saved</a> <b>ning hisobiga qancha pul qo'shmoqchisiz?</b>",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","valqosh");
}

if($userstep == "valqosh" and $cid==$admin){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
unlink("step/odam.txt");
}else{
bot('sendMessage',[
'chat_id'=>$saved,
'text'=>"<b>Adminlar tomonidan hisobingiz $tx $pul to'ldirildi</b>",
'parse_mode'=>"html",
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Foydalanuvchi hisobiga $tx $pul qo'shildi</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
$currency=file_get_contents("foydalanuvchi/hisob/$saved.1.txt");
$get = file_get_contents("foydalanuvchi/hisob/$saved.txt");
$get += $tx;
$currency += $tx;
file_put_contents("foydalanuvchi/hisob/$saved.1.txt",$currency);
file_put_contents("foydalanuvchi/hisob/$saved.txt", $get);
unlink("step/$cid.txt");
unlink("step/odam.txt");
}}

if($data == "val_ayirish" and $ccid==$admin){
file_put_contents("step/$ccid.txt","valayir");
bot('sendMessage',[
'chat_id'=>$admin,
'parse_mode'=>"html",
'text'=>"<a href='tg://user?id=$saved'>$saved</a> <b>ning hisobidan qancha pul ayirmoqchisiz?</b>",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
}

if($userstep == "valayir" and $cid==$admin){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
unlink("step/odam.txt");
}else{
bot('sendMessage',[
'chat_id'=>$saved,
'text'=>"<b>Adminlar tomonidan hisobingizdan $tx $pul olib tashlandi</b>",
'parse_mode'=>"html",
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Foydalanuvchi hisobidan $tx $pul olib tashlandi</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
$get = file_get_contents("foydalanuvchi/hisob/$saved.txt");
$get -= $tx;
file_put_contents("foydalanuvchi/hisob/$saved.txt", $get);
unlink("step/$cid.txt");
unlink("step/odam.txt");
}}

if($tx=="💳 Hamyonlar" and $cid==$admin){
$kategoriya = file_get_contents("sozlamalar/hamyon/kategoriya.txt");
$more = explode("\n",$kategoriya);
$soni = substr_count($kategoriya,"\n");
$keys=[];
for ($for = 1; $for <= $soni; $for++) {
$title=str_replace("\n","",$more[$for]);
$keys[]=["text"=>"$title - o'chirish","callback_data"=>"delete-$title"];
$keysboard2 = array_chunk($keys, 1);
$keysboard2[] = [['text'=>"➕ Yangi to'lov tizimi qo'shish",'callback_data'=>"yangi_tolov"]];
$key = json_encode([
'inline_keyboard'=>$keysboard2,
]);
}
if($kategoriya != null){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=>$key,
]);
}else{
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➕ Yangi to'lov tizimi qo'shish",'callback_data'=>"yangi_tolov"]],
]])
]);
}}

if(mb_stripos($data, "delete-")!==false){
$ex = explode("-",$data);
$kat = $ex[1];
$royxat = file_get_contents("sozlamalar/hamyon/kategoriya.txt");
$k = str_replace("\n".$kat."","",$royxat);
file_put_contents("sozlamalar/hamyon/kategoriya.txt",$k);
deleteFolder("sozlamalar/hamyon/$kat");
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('SendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>$kat - nomli to'lov tizimi o'chirildi</b>",
'parse_mode'=>'html',
]);
}

if($data== "yangi_tolov"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('SendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Yangi to'lov tizimi nomini yuboring:

Masalan:</b> Click",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tolov");
}

if($userstep=="tolov"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
if(isset($text)){
$kategoriya2 = file_get_contents("sozlamalar/hamyon/kategoriya.txt");
file_put_contents("sozlamalar/hamyon/kategoriya.txt","$kategoriya2\n$text");
mkdir("sozlamalar/hamyon/$text");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Ushbu to'lov tizimidagi hamyoningiz raqamini yuboring:</b>",
'parse_mode'=>'html',
]);
file_put_contents("step/$cid.txt","raqam-$text");
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Yangi to'lov tizimi nomini yuboring:

Masalan:</b> Click",
'parse_mode'=>'html',
]);
}}}

if(mb_stripos($userstep, "raqam-")!==false){
$ex = explode("-",$userstep);
$kat = $ex[1];
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
unlink("sozlamalar/hamyon/$kat");
}else{
if(is_numeric($text)){
file_put_contents("sozlamalar/hamyon/$kat/raqam.txt",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$text - nomli to'lov tizimi qo'shildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Ushbu to'lov tizimidagi hamyoningiz raqamini yuboring:</b>",
'parse_mode'=>'html',
]);
}}}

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
}

if($tx == "📊 Statistika" and $cid == $admin){
$odam=substr_count($statistika,"\n");
$load = sys_getloadavg();
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>💡 O'rtacha yuklanish:</b> <code>$load[0]</code>

📊 <b>Yaratilgan botlar: $hammabot ta</b>
👥 <b>Foydalanuvchilar: $odam ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔁 Yangilash",'callback_data'=>"stats"]],
]])
]);
}

if($data=="stats" and $ccid == $admin){
$odam=substr_count($statistika,"\n");
$load = sys_getloadavg();
bot('deleteMessage',[
'chat_id'=>$admin,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>💡 O'rtacha yuklanish:</b> <code>$load[0]</code>

📊 <b>Yaratilgan botlar: $hammabot ta</b>
👥 <b>Foydalanuvchilar: $odam ta</b>",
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
}

if($data=="majburiy_obuna1" and $ccid == $admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>📢 Kerakli kanalni manzilini yuboring:</b>

Namuna: @UlugBuilder",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","majburiy1");
}
if($userstep=="majburiy1" and $cid==$admin){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
if(stripos($text,"@")!==false){
if($kanallar == null){
file_put_contents("sozlamalar/kanal/ch.txt",$text);
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"<b>$text - kanal qo'shildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
}else{
file_put_contents("sozlamalar/kanal/ch.txt","$kanallar\n$text");
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"<b>$text - kanal qo'shildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
}}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⚠️ Kanal manzili kiritishda xatolik:</b>

Masalan: @UlugBuilder",
'parse_mode'=>'html',
]);
}}}

if($data=="majburiy_obuna2" and $ccid == $admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Barcha kanallar o'chirildi</b>",
'parse_mode'=>"html",
]);
deleteFolder("sozlamalar/kanal/ch.txt");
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

if(isset($callback)){
$get = file_get_contents("statistika/obunachi.txt");
if(mb_stripos($get,$callfrid)==false){
file_put_contents("statistika/obunachi.txt", "$get\n$callfrid");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>👤 Yangi obunachi qo'shildi</b>",
'parse_mode'=>"html"
]);
}}

if(isset($message)){
$get = file_get_contents("statistika/obunachi.txt");
if(mb_stripos($get,$fid)==false){
file_put_contents("statistika/obunachi.txt", "$get\n$fid");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>👤 Yangi obunachi qo'shildi</b>",
'parse_mode'=>"html"
]);
}}

if($tx=="$tugma1" and joinchat($fid)=="true"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>🤖 Botlarni boshqarish bo'limiga xush kelibsiz!</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"➕ Yangi bot ochish"]],
[['text'=>"⚙️ Botni sozlash"],['text'=>"💵 To'lov qilish"]],
[['text'=>"🗄 Buyurtmalar"],['text'=>"◀️ Orqaga"]],
]])
]);
}

if($tx=="🗄 Buyurtmalar" and joinchat($fid)=="true"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>📋 Quyidagilardan birini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📒 Buyurtmalar ro'yxati",'callback_data'=>"byroy"]],
[['text'=>"📞 Buyurtma berish",url=>"tg://user?id=$admin"]],
]])
]);
}

if($data=="byorqa"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📋 Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📒 Buyurtmalar ro'yxati",'callback_data'=>"byroy"]],
[['text'=>"📞 Buyurtma berish",url=>"tg://user?id=$admin"]],
]])
]);
}

if($data=="byroy"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editmessagetext',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[["text"=>"1. RCGramBot","callback_data"=>"rcgram"]],
[["text"=>"◀️ Orqaga","callback_data"=>"byorqa"]],
]])
]);
}

if(mb_stripos($text, "/start RCGram")!== false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>🤖 RCGramBot</b>

<b>💬 Interfeys tili:</b> O'zbekcha
<b>💵 Yaratish narxi:</b> Bepul
<b>📆 Kunlik to'lov narxi:</b> Mavjud emas

📋 <b>Qo'shimcha ma'lumot:</b> <i>Ushbu bot @RCGram_bot dan olingan API yordamida ishlaydi.Boshqaruv paneli orqali bo'lim, ichki bo'lim va xizmatlar qo'shish imkoniyati mavjud. Tugma va matnlarni tahrirlash va promokod yuborish mumkin. Shu bilan birga bot dizayni sozlash, cheklanmagan holda to'lov tizimi va majburiy kanal ulash imkoniyati bor.</i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🛠 Botni yaratish",'callback_data'=>"rcgram-yarat"]],
]])
]);
}

if($data=="rcgram"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>🤖 RCGramBot</b>

<b>💬 Interfeys tili:</b> O'zbekcha
<b>💵 Yaratish narxi:</b> Bepul
<b>📆 Kunlik to'lov narxi:</b> Mavjud emas

📋 <b>Qo'shimcha ma'lumot:</b> <i>Ushbu bot @RCGram_bot dan olingan API yordamida ishlaydi.Boshqaruv paneli orqali bo'lim, ichki bo'lim va xizmatlar qo'shish imkoniyati mavjud. Tugma va matnlarni tahrirlash va promokod yuborish mumkin. Shu bilan birga bot dizayni sozlash, cheklanmagan holda to'lov tizimi va majburiy kanal ulash imkoniyati bor.</i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🛠 Botni yaratish",'callback_data'=>"rcgram-yarat"]],
[['text'=>"🔙️ Orqaga",'callback_data'=>"byroy"]],
]])
]);
}

if($data=="rcgram-yarat"){
$bots=file_get_contents("foydalanuvchi/bot/$ccid/bots.txt");
if($bots==null){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>🔑 Botingizni tokenini yuboring:</b>

<i>Token haqida ma'lumotga ega bo'lmasangiz qo'llanma bilan tanishib chiqing:</i>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]])
]);
file_put_contents("step/$ccid.txt","rcgram-token");
}else{
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"⚠️ Sizda aktiv bot mavjud!",
'show_alert'=>true,
]);
}}

if($userstep== "rcgram-token"){
if($tx=="◀️ Orqaga"){
unlink("step/$cid.txt");
}else{
if(mb_stripos($tx, ":")!==false){
$botuser = json_decode(file_get_contents("https://api.telegram.org/bot$tx/getme"))->result->username;
$kod = file_get_contents("botlar/rcgram.php");
$kod = str_replace("API_TOKEN", "$tx", $kod);
$kod = str_replace("ADMIN_ID", "$fid", $kod);

mkdir("foydalanuvchi/bot/$cid/");
file_put_contents("foydalanuvchi/bot/$cid/rcgram.php", $kod);

$get = json_decode(file_get_contents("https://api.telegram.org/bot$tx/setwebhook?url=https://".$_SERVER['SERVER_NAME']."/$xostfile/foydalanuvchi/bot/$cid/rcgram.php"))->result;

if($get){
$botuser = json_decode(file_get_contents("https://api.telegram.org/bot$tx/getme"))->result->username;
$nomi = json_decode(file_get_contents("https://api.telegram.org/bot$tx/getme"))->result->first_name;
$id = json_decode(file_get_contents("https://api.telegram.org/bot$tx/getme"))->result->id;
mkdir("foydalanuvchi/bot/$cid/");
$soat = date("H:i",strtotime("2 hour"));
$kun = date("d.m.y",strtotime("2 hour"));
file_put_contents("foydalanuvchi/bot/$cid/soat.txt","$soat");
file_put_contents("foydalanuvchi/bot/$cid/kunida.txt","$kun");
file_put_contents("foydalanuvchi/bot/$cid/token.txt","$tx");
file_put_contents("foydalanuvchi/bot/$cid/botholat.txt","activ");
file_put_contents("foydalanuvchi/bot/$cid/turi.txt","RCGram_bot");
file_put_contents("foydalanuvchi/bot/$cid/bots.txt");
$bots=file_get_contents("foydalanuvchi/bot/$cid/bots.txt");
file_put_contents("foydalanuvchi/bot/$cid/bots.txt", "$bots\n$botuser");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>ℹ️ Botingiz tayyor. Quyidagi tugma orqali botingizga o'tishingiz mumkin.</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➡️ Botga o'tish",'url'=>"https://t.me/$botuser"]],
]])
]);
bot('sendMessage',[
'chat_id'=>$botkanal,
'text'=>"<b>➕ Yangi bot yaratildi!</b>

🧾 <b>Bot turi</b>: RCGramBot
🔎 <b>Bot useri</b>: @$botuser
🤖 <b>Bot egasi:</b> <a href='tg://user?id=$fid'>$name</a>

🖥️ <b>$botkanal</b>   🤖 <b>@$botname</b>",
'parse_mode'=>"html",
]);
date_default_timezone_set('Asia/Tashkent');
$t=date("d");
$d['sana']=$t;
$d['kun']=7;
file_put_contents("foydalanuvchi/bot/$cid/kunlik.tolov",json_encode($d));
$hammabot = file_get_contents("statistika/hammabot.txt");
$hammabot += 1;
file_put_contents("statistika/hammabot.txt", $hammabot);
}
unlink("step/$cid.txt");
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'message_id'=>$getid,
'text'=>"<b>⛔️ Kechirasiz token qabul qilinmadi!</b>

Qayta yuboring:",
'parse_mode'=>"html",
]);
}}}

$board2=file_get_contents("foydalanuvchi/bot/$cid/bots.txt");
$more2 = explode("\n",$board2);
$soni2 = substr_count($board2,"\n");
$key2=[];
for ($for2 = 1; $for2 <= $soni2; $for2++) {
$title2=str_replace("\n","",$more2[$for2]);
$key2[]=["text"=>"💵 $title2","callback_data"=>"botpay_$title2"];
$key2board2=array_chunk($key2, 1);
$keyboard2=json_encode([
'inline_keyboard'=>$key2board2,
]);
}

if($tx=="💵 To'lov qilish" and joinchat($fid)=="true"){
$bot = file_get_contents("foydalanuvchi/bot/$cid/bots.txt");
$turi = file_get_contents("foydalanuvchi/bot/$cid/turi.txt");
if($bot==null or $turi=="GramAPIBot"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>📂 Sizda to'lov uchun bot yo'q</b>",
'parse_mode'=>'html',
]);
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>📋 Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>$keyboard2,
]);
}}

$board=file_get_contents("foydalanuvchi/bot/$ccid/bots.txt");
$more = explode("\n",$board);
$soni = substr_count($board,"\n");
$key=[];
for ($for = 1; $for <= $soni; $for++) {
$title=str_replace("\n","",$more[$for]);
$key[]=["text"=>"💵 $title","callback_data"=>"botpay_$title"];
$keyboard2=array_chunk($key, 1);
$payboard=json_encode([
'inline_keyboard'=>$keyboard2,
]);
}

if(mb_stripos($data,"orqa_")!==false){
$ex=explode("orqa_",$data)[1];
$botsss = file_get_contents("foydalanuvchi/bot/$ccid/bots.txt");
if($botsss){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📋 Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>$payboard,
]);
}else{
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📂 Sizda hech qanday bot yo'q</b>",
'parse_mode'=>'html',
]);
}}

if(mb_stripos($data,"botpay_")!==false){
$ex=explode("_",$data)[1];
$txolat=json_decode(file_get_contents("foydalanuvchi/bot/$ccid/kunlik.tolov"));
$kun = $txolat->kun;
$times = "$sana — $soat";
$b_time = explode(" — ",$times)[1];
$s_time = explode(":",$b_time)[0]*60;
$m_time = explode(":",$b_time)[1];
$minutes = $s_time + $m_time;
$minus = 24*60;
$qoldi = ($minus - $minutes)*60;
$hours = str_pad(floor($qoldi / (60*60)), 2, '0', STR_PAD_LEFT);
$minutes = str_pad(floor(($qoldi - $hours*60*60)/60), 2, '0', STR_PAD_LEFT);
$bots = file_get_contents("foydalanuvchi/bot/$ccid/bots.txt");
if($kun=="0"){
$day="Tugallangan";
}else{
$day="$kun kun
<b>🔐 Keyingi yechilish:</b> $hours soat, $minutes daqiqa";
}
if($bots==null){
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"⚠️ [Error $callfrid]️",
'show_alert'=>true,
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
}else{
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editmessagetext',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>✅ @$ex tanlandi!</b>

<b>🗓 To'lov holati:</b> $day",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➕ Kunlik to'lov",'callback_data'=>"tkunlik_$ex"]],
[['text'=>"➕ Oylik to'lov",'callback_data'=>"toylik_$ex"],['text'=>"➕ Yillik to'lov",'callback_data'=>"tyillik_$ex"]],
[["text"=>"◀️ Orqaga","callback_data"=>"orqa_$ex"]],
]])
]);
}}

if(mb_stripos($data,"tkunlik_")!==false){
$bots = file_get_contents("foydalanuvchi/bot/$ccid/bots.txt");
if($bots==null){
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"⚠️ [Error $callfrid]️",
'show_alert'=>true,
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
}else{
$ex=explode("_",$data)[1];
$tolov1 = $kunnarx;
$tolov3 = $kunnarx * 3;
$tolov7 = $kunnarx * 7;
$tolov15= $kunnarx * 15;
$tolov30= $kunnarx * 30;
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editmessagetext',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>🗓 Necha kunlik to'lovni amalga oshirmoqchisiz?</b>

<i>1 kunlik to'lov - $tolov1 $pul
3 kunlik to'lov - $tolov3 $pul
7 kunlik to'lov - $tolov7 $pul
15 kunlik to'lov - $tolov15 $pul
30 kunlik to'lov - $tolov30 $pul</i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"1",'callback_data'=>"dataPay=1=$tolov1=$ex"],['text'=>"3",'callback_data'=>"dataPay=3=$tolov3=$ex"],['text'=>"7",'callback_data'=>"dataPay=7=$tolov7=$ex"],['text'=>"15",'callback_data'=>"dataPay=15=$tolov15=$ex"],['text'=>"30",'callback_data'=>"dataPay=30=$tolov30=$ex"]],
[["text"=>"◀️ Orqaga","callback_data"=>"botpay_$ex"]],
]])
]);
}}

if(mb_stripos($data,"toylik_")!==false){
$bots = file_get_contents("foydalanuvchi/bot/$ccid/bots.txt");
if($bots==null){
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"⚠️ [Error $callfrid]️",
'show_alert'=>true,
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
}else{
$ex=explode("_",$data)[1];
$tolov1 = $kunnarx * 30;
$tolov2 = $kunnarx * 60;
$tolov3 = $kunnarx * 90;
$tolov4 = $kunnarx * 120;
$tolov5 = $kunnarx * 150;
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editmessagetext',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>🗓 Necha oylik to'lovni amalga oshirmoqchisiz?</b>

<i>1 oylik to'lov - $tolov1 $pul
2 oylik to'lov - $tolov2 $pul
3 oylik to'lov - $tolov3 $pul
4 oylik to'lov - $tolov4 $pul
5 oylik to'lov - $tolov5 $pul</i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"1 oy",'callback_data'=>"dataPay=30=$tolov1=$ex"],['text'=>"2 oy",'callback_data'=>"dataPay=60=$tolov2=$ex"],['text'=>"3 oy",'callback_data'=>"dataPay=90=$tolov3=$ex"],['text'=>"4 oy",'callback_data'=>"dataPay=120=$tolov4=$ex"],['text'=>"5 oy",'callback_data'=>"dataPay=150=$tolov5=$ex"]],
[["text"=>"◀️ Orqaga","callback_data"=>"botpay_$ex"]],
]])
]);
}}

if(mb_stripos($data,"tyillik_")!==false){
$bots = file_get_contents("foydalanuvchi/bot/$ccid/bots.txt");
if($bots==null){
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"⚠️ [Error $callfrid]️",
'show_alert'=>true,
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
}else{
$ex=explode("_",$data)[1];
$tolov1 = $kunnarx * 365;
$tolov2 = $kunnarx * 730;
$tolov3 = $kunnarx * 1095;
$tolov4 = $kunnarx * 1460;
$tolov5 = $kunnarx * 1825;
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editmessagetext',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>🗓 Necha yillik to'lovni amalga oshirmoqchisiz?</b>

<i>1 yillik to'lov - $tolov1 $pul
2 yillik to'lov - $tolov2 $pul
3 yillik to'lov - $tolov3 $pul
4 yillik to'lov - $tolov4 $pul
5 yillik to'lov - $tolov5 $pul</i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"1 yil",'callback_data'=>"dataPay=365=$tolov1=$ex"],['text'=>"2 yil",'callback_data'=>"dataPay=730=$tolov2=$ex"],['text'=>"3 yil",'callback_data'=>"dataPay=1095=$tolov3=$ex"],['text'=>"4 yil",'callback_data'=>"dataPay=1460=$tolov4=$ex"],['text'=>"5 yil",'callback_data'=>"dataPay=1825=$tolov5=$ex"]],
[["text"=>"◀️ Orqaga","callback_data"=>"botpay_$ex"]],
]])
]);
}}

if(mb_stripos($data,"dataPay=")!==false){
$bots = file_get_contents("foydalanuvchi/bot/$ccid/bots.txt");
if($bots==null){
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"⚠️ [Error $callfrid]️",
'show_alert'=>true,
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
}else{
$kun=explode("=",$data)[1];
$narx=explode("=",$data)[2];
$ex=explode("=",$data)[3];
$p=file_get_contents("foydalanuvchi/hisob/$ccid.txt");
if($kun=="1" or $kun=="3" or $kun=="7" or $kun=="15" or $kun=="30"){
$tolandi = "$kun kunlik";
}
if($kun=="30"){
$tolandi = "1 oylik";
}
if($kun=="60"){
$tolandi = "2 oylik";
}
if($kun=="90"){
$tolandi = "3 oylik";
}
if($kun=="120"){
$tolandi = "4 oylik";
}
if($kun=="150"){
$tolandi = "5 oylik";
}
if($kun=="365"){
$tolandi = "1 yillik";
}
if($kun=="730"){
$tolandi = "2 yillik";
}
if($kun=="1095"){
$tolandi = "3 yillik";
}
if($kun=="1460"){
$tolandi = "4 yillik";
}
if($kun=="1825"){
$tolandi = "5 yillik";
}
$turi = file_get_contents("foydalanuvchi/bot/$ccid/turi.txt");
$tokeni = file_get_contents("foydalanuvchi/bot/$ccid/token.txt");
$kod = file_get_contents("botlar/$turi.php");
$kod = str_replace("API_TOKEN", "$tokeni", $kod);
$kod = str_replace("ADMIN_ID", "$ccid", $kod);
file_put_contents("foydalanuvchi/bot/$ccid/$turi.php","$kod");
file_put_contents("foydalanuvchi/bot/$ccid/botholat.txt","activ");
$get = json_decode(file_get_contents("https://api.telegram.org/bot$tokeni/setwebhook?url=https://".$_SERVER['SERVER_NAME']."/$xostfile/foydalanuvchi/bot/$ccid/$turi.php"))->result;
if($get){
if($p>=$narx){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>✅ Botingiz uchun $tolandi to'lov to'landi!</b>

<i>Hisobingizdan $narx $pul olib tashlandi</i>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[["text"=>"◀️ Orqaga","callback_data"=>"botpay_$ex"]],
]])
]);
file_put_contents("foydalanuvchi/hisob/$ccid.txt",$p-$narx);
date_default_timezone_set('Asia/Tashkent');
$t=date("d");
$files=json_decode(file_get_contents("foydalanuvchi/bot/$ccid/kunlik.tolov"));
$d['kun']=$files->kun+$kun;
$d['sana']=$t;
file_put_contents("foydalanuvchi/bot/$ccid/kunlik.tolov",json_encode($d));
unlink("foydalanuvchi/bot/$ccid/ogohlantirish.txt");
}else{
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>😞 Kechirasiz, hisobingizda yetarli mablag' mavjud emas.</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[["text"=>"◀️ Orqaga","callback_data"=>"botpay_$ex"]],
]])
]);
}}}}

date_default_timezone_set('Asia/Tashkent'); 
$glob=glob("foydalanuvchi/bot/*/kunlik.tolov");
$t=date("d");
foreach($glob as $globa){
$ids = str_replace(["foydalanuvchi/bot/","/kunlik.tolov"], ["",""], $globa); 
$bot=file_get_contents("foydalanuvchi/bot/$ids/botholat.txt");
$boturi=file_get_contents("foydalanuvchi/bot/$ids/turi.txt");
$files = json_decode(file_get_contents("foydalanuvchi/bot/$ids/kunlik.tolov")); 
if($files->sana!=$t){
if($files->kun==0 or $bot=="none" or $boturi =="GramAPIBot" or $files->kun<=0){
$d["sana"]=$t;
$d["kun"]=$files->kun - 0; 
file_put_contents("foydalanuvchi/bot/$ids/kunlik.tolov",json_encode($d));
}else{
$d["sana"]=$t;
$d["kun"]=$files->kun - 1; 
file_put_contents("foydalanuvchi/bot/$ids/kunlik.tolov",json_encode($d));
}}
if($files->kun==0 or $files->kun<=0){
$botism=file_get_contents("foydalanuvchi/bot/$ids/bots.txt");
file_put_contents("foydalanuvchi/bot/$ids/ogohlantirish.txt");
$nak = file_get_contents("foydalanuvchi/bot/$ids/ogohlantirish.txt");
if(stripos($nak,"$ids") !== false){
}else{
$botism=file_get_contents("foydalanuvchi/bot/$ids/bots.txt");
$tokeni=file_get_contents("foydalanuvchi/bot/$ids/token.txt");
$turi=file_get_contents("foydalanuvchi/bot/$ids/turi.txt");
file_put_contents("foydalanuvchi/bot/$ids/ogohlantirish.txt","\n".$ids,FILE_APPEND);
$get = json_decode(file_get_contents("https://api.telegram.org/bot$tokeni/deletewebhook?url=https://".$_SERVER['SERVER_NAME']."/$xostfile/foydalanuvchi/bot/$ids/$turi.php"))->result;
if($get){
$id = json_decode(file_get_contents("https://api.telegram.org/bot$tokeni/getme"))->result->id;
bot('sendMessage',[ 
'chat_id'=>$ids, 
'text'=>"<b>⚠️ Diqqat ogohlantirish!
<a href='tg://botuser?id=$id'>$botism</a> botingiz uyqu holatiga o'tkazildi</b>

Agarda 7 kun ichida botga to'lov qilmasangiz botingiz o'chiriladi!",
'parse_mode'=>'html',
]);
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<b><a href='tg://botuser?id=$id'>$botism</a> bot uyqu holatiga o'tkazildi</b>",
'parse_mode'=>'html',
]);
date_default_timezone_set('Asia/Tashkent');
$t=date("d");
$d['sana']=$t;
$d['kun']=7;
file_put_contents("foydalanuvchi/bot/$ids/ogoh.tolov",json_encode($d));
}}}}

date_default_timezone_set('Asia/Tashkent'); 
$ogoh=glob("foydalanuvchi/bot/*/ogoh.tolov");
$t=date("d");
foreach($ogoh as $ogohku){
$ids = str_replace(["foydalanuvchi/bot/","/ogoh.tolov"], ["",""], $ogohku); 
$boting = json_decode(file_get_contents("foydalanuvchi/bot/$ids/ogoh.tolov")); 
if($boting->kun==0 or $boting->kun<=0){
$botism=file_get_contents("foydalanuvchi/bot/$ids/bots.txt");
bot('sendMessage',[ 
'chat_id'=>$ids,
'text'=>"<a href='tg://botuser?id=$id'>$botism</a> bizning serverdan o'chirildi!</b>",
'parse_mode'=>'html',
]);
bot('sendMessage',[ 
'chat_id'=>$admin,
'text'=>"<a href='tg://botuser?id=$id'>$botism</a> bizning serverdan o'chirildi!</b>",
'parse_mode'=>'html',
]);
deleteFolder("foydalanuvchi/bot/$ids/");
}}

$board=file_get_contents("foydalanuvchi/bot/$cid/bots.txt");
$more = explode("\n",$board);
$soni = substr_count($board,"\n");
$key=[];
for ($for = 1; $for <= $soni; $for++) {
$title=str_replace("\n","",$more[$for]);
$key[]=["text"=>"🤖 $title","callback_data"=>"set_$title"];
$keyboard2=array_chunk($key, 1);
$keyboard=json_encode([
'inline_keyboard'=>$keyboard2,
]);
}

if($tx=="⚙️ Botni sozlash" and joinchat($fid)=="true"){
$botsss = file_get_contents("foydalanuvchi/bot/$cid/bots.txt");
if($botsss){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>📋 Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>$keyboard,
]);
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>📂 Sizda hech qanday bot yo'q</b>",
'parse_mode'=>'html',
]);
}}

$backboard=file_get_contents("foydalanuvchi/bot/$ccid/bots.txt");
$backmore = explode("\n",$backboard);
$backsoni = substr_count($backboard,"\n");
$backkey=[];
for ($backfor = 1; $backfor <= $backsoni; $backfor++) {
$title=str_replace("\n","",$backmore[$backfor]);
$backkey[]=["text"=>"🤖 $title","callback_data"=>"set_$title"];
$backkeyboard2=array_chunk($backkey, 1);
$backkeyboard=json_encode([
'inline_keyboard'=>$backkeyboard2,
]);
}

if(mb_stripos($data,"back_")!==false){
$ex=explode("back_",$data)[1];
$botsss = file_get_contents("foydalanuvchi/bot/$ccid/bots.txt");
if($botsss){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📋 Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>$backkeyboard,
]);
}else{
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📂 Sizda hech qanday bot yo'q</b>",
'parse_mode'=>'html',
]);
}}

if(mb_stripos($data,"set_")!==false){
$ex=explode("set_",$data)[1];
$token=file_get_contents("foydalanuvchi/bot/$ccid/token.txt");
$turi=file_get_contents("foydalanuvchi/bot/$ccid/turi.txt");
$kunida=file_get_contents("foydalanuvchi/bot/$ccid/kunida.txt");
$soatida=file_get_contents("foydalanuvchi/bot/$ccid/soat.txt");
$text = "$token"; 
$i = substr($text,31,46); 
$b = substr($text,0,15); 
$alitoken =  "$b****************$i"; 
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editmessagetext',[ 
'chat_id'=>$ccid, 
'message_id'=>$cmid, 
'text'=>"<b>✅ @$ex tanlandi!</b> 
 
<b><i>🔑 Bot tokeni:</i></b> <code>$alitoken</code> 
<b><i>🗓 Bot ochilgan vaqt:</i></b> $kunida | $soatida 
<b><i>📂 Bot turi:</i></b> <i>$turi</i> 
 
<b><i> 🔽 Quyidagi tugmalar yordamida botingizni sozlashingiz mumkin:</i></b>", 
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⚙ Qo'shimcha sozlamalar",'callback_data'=>"plus_$ex"]],
[['text'=>"💡 Yangilash",'callback_data'=>"up_$ex"],['text'=>"🗑 O'chirish",'callback_data'=>"del_$ex"]],
[['text'=>"🔄 Botni o'tkazish",'callback_data'=>"trans_$ex"]],
[["text"=>"◀️ Orqaga","callback_data"=>"back_$ex"]],
]])
]);
}

if(mb_stripos($data,"trans_") !== false){
$files = json_decode(file_get_contents("foydalanuvchi/bot/$ccid/kunlik.tolov"));
$ex = explode("_",$data);
$nomi = $ex[1];
$turi = file_get_contents("foydalanuvchi/bot/$ccid/turi.txt");
$tokeni = file_get_contents("foydalanuvchi/bot/$ccid/token.txt");
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('SendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>@$nomi ni kimga o'tkazmoqchisiz?</b>

<i>Kerakli foydalanuvchi ID raqamini yuboring:</i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]])
]);
file_put_contents("step/$ccid.txt","trans-$nomi");
}

if(mb_stripos($userstep, "trans-")!==false){
if($tx=="◀️ Orqaga"){
unlink("step/$cid.txt");
}else{
$ex = explode("-",$userstep);
$nomi = $ex[1];
$turi = file_get_contents("foydalanuvchi/bot/$ccid/turi.txt");
$tokeni = file_get_contents("foydalanuvchi/bot/$ccid/token.txt");
$botibor = file_get_contents("foydalanuvchi/bot/$text/bots.txt");
if($botibor){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Foydalanuvchida aktiv bot mavjud.</b>

Qayta urinib ko'ring:",
'parse_mode'=>'html',
]);
}else{
if(file_exists("foydalanuvchi/hisob/$tx.txt")){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"📑 <b>@$nomi ni <a href='tg://user?id=$text'>$text</a> ga o'tkazishga ishonchingiz komilmi?</b>

<i>Bot ushbu foydalanuvchiga o'tgach, botning to'liq boshqaruviga ega bo'ladi!</i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"confirm-$nomi-$text"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"set_$nomi"]],
]])
]);
unlink("step/$cid.txt");
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Foydalanuvchi topilmadi.</b>

Qayta urinib ko'ring:",
'parse_mode'=>'html',
]);
}}}}

if(mb_stripos($data, "confirm-")!==false){
$files = json_decode(file_get_contents("foydalanuvchi/bot/$ccid/kunlik.tolov"));
$ex = explode("-",$data);
$nomi = $ex[1];
$odam = $ex[2];
$turi = file_get_contents("foydalanuvchi/bot/$ccid/turi.txt");
$tokeni = file_get_contents("foydalanuvchi/bot/$ccid/token.txt");
$kod = file_get_contents("foydalanuvchi/bot/$ccid/$turi.php");
$kod = str_replace("$ccid", "$odam", $kod);
file_put_contents("foydalanuvchi/bot/$ccid/$turi.php","$kod");
$get = json_decode(file_get_contents("https://api.telegram.org/bot$yengitoken/setwebhook?url=https://".$_SERVER['SERVER_NAME']."/$xostfile/foydalanuvchi/bot/$odam/$turi.php"))->result;
rename("foydalanuvchi/bot/$ccid","foydalanuvchi/bot/$odam");
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid + 1,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if($ccid==$admin){
bot('SendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>✅ Botingiz $odam ga o'tkazildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$main_menuad,
]);
}else{
bot('SendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>✅ Botingiz $odam ga o'tkazildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$main_menu,
]);
}
bot('SendMessage',[
'chat_id'=>$odam,
'text'=>"🔔 <b>Sizga bot o'tkazishdi!

🔗  Havola:</b> @$nomi
📨 <b>Yuboruvchi:</b> <a href='tg://user?id=$ccid'>$ccid</a>

<i>Bot to'liq sizni boshqaruvingizga o'tishi uchun, yangilab olishni unutmang!</i>",
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
]);
}

if(mb_stripos($data,"plus_")!==false){
$files = json_decode(file_get_contents("foydalanuvchi/bot/$ccid/kunlik.tolov"));
if($files->kun==0){
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"⚠️ [Error $callfrid]️",
'show_alert'=>true,
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
}else{
$files = json_decode(file_get_contents("foydalanuvchi/bot/$ccid/kunlik.tolov"));
$ex=explode("plus_",$data)[1];
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editmessagetext',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>📋 Quyidagilardan birini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔑 Tokenni almashtirish",'callback_data'=>"token_$ex"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"set_$ex"]],
]])
]);
}}

if(mb_stripos($data,"token_")!==false){
$files = json_decode(file_get_contents("foydalanuvchi/bot/$ccid/kunlik.tolov"));
if($files->kun==0){
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"⚠️ [Error $callfrid]️",
'show_alert'=>true,
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
}else{
$ex=explode("token_",$data)[1];
$turi = file_get_contents("foydalanuvchi/bot/$ccid/turi.txt");
$tokeni = file_get_contents("foydalanuvchi/bot/$ccid/token.txt");
file_put_contents("botuser$ccid.txt","$ex");
file_put_contents("boturi$ccid.txt","$turi");
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>🔑 Botingizni yangi tokenini yuboring:</b>

<i>Diqqat, yangi token tanlangan botga tegishli bo'lmasa, qabul qilinmaydi!</i>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]])
]);
file_put_contents("step/$ccid.txt","token");
}}

if($userstep == "token"){
if($tx=="◀️ Orqaga"){
unlink("step/$cid.txt");
unlink("botuser$cid.txt");
unlink("boturi$cid.txt");
}else{
if(mb_stripos($tx, ":")!==false){
if($cid==$admin){
$bot=file_get_contents("botuser$cid.txt");
$boturi=file_get_contents("boturi$cid.txt");
file_put_contents("foydalanuvchi/bot/$cid/token.txt","$tx");
$yengitoken=file_get_contents("foydalanuvchi/bot/$cid/token.txt");
$kod = file_get_contents("botlar/$boturi.php");
$kod = str_replace("API_TOKEN", "$yengitoken", $kod);
$kod = str_replace("ADMIN_ID", "$cid", $kod);
file_put_contents("foydalanuvchi/bot/$cid/$boturi.php","$kod");
file_put_contents("foydalanuvchi/bot/$cid/botholat.txt","activ");
$get = json_decode(file_get_contents("https://api.telegram.org/bot$yengitoken/setwebhook?url=https://".$_SERVER['SERVER_NAME']."/$xostfile/foydalanuvchi/bot/$cid/$boturi.php"))->result;
if($get){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✅ Yangi token qabul qilindi</b>",
'parse_mode'=>"html",
'reply_markup'=>$main_menuad,
]);
}
unlink("step/$cid.txt");
unlink("botuser$cid.txt");
unlink("boturi$cid.txt");
}else{
$bot=file_get_contents("botuser$cid.txt");
$boturi=file_get_contents("boturi$cid.txt");
file_put_contents("foydalanuvchi/bot/$cid/token.txt","$tx");
$yengitoken=file_get_contents("foydalanuvchi/bot/$cid/token.txt");
$kod = file_get_contents("botlar/$boturi.php");
$kod = str_replace("API_TOKEN", "$yengitoken", $kod);
$kod = str_replace("ADMIN_ID", "$cid", $kod);
file_put_contents("foydalanuvchi/bot/$cid/$boturi.php","$kod");
file_put_contents("foydalanuvchi/bot/$cid/botholat.txt","activ");
$get = json_decode(file_get_contents("https://api.telegram.org/bot$yengitoken/setwebhook?url=https://".$_SERVER['SERVER_NAME']."/$xostfile/foydalanuvchi/bot/$cid/$boturi.php"))->result;
if($get){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✅ Yangi token qabul qilindi</b>",
'parse_mode'=>"html",
'reply_markup'=>$main_menu,
]);
}
unlink("step/$cid.txt");
unlink("botuser$cid.txt");
unlink("boturi$cid.txt");
}}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⛔️ Kechirasiz token qabul qilinmadi!</b>

Qayta yuboring:",
'parse_mode'=>"html",
]);
}}}

if(mb_stripos($data,"del_")!==false){
$ex=explode("del_",$data)[1];
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editmessagetext',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>⚠️ @$ex ni o'chirib yuborishga ishonchingiz komilmi?</b>

Agar o'chirib yuborsangiz keyinchalik botni qayta tiklab bo'lmaydi!",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🗑 O'chirish",'callback_data'=>"dels_$ex"]],
[["text"=>"◀️ Orqaga","callback_data"=>"set_$ex"]],
]])
]);
}

if(mb_stripos($data,"dels_")!==false){
$ex=explode("dels_",$data)[1];
$turi = file_get_contents("foydalanuvchi/bot/$ccid/turi.txt");
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>✅ @$ex ni o'chirish yakunlandi</b>",
'parse_mode'=>'html',
]);
$aktivbot = file_get_contents("statistika/aktivbot.txt");
$aktivbot -= 1;
file_put_contents("statistika/aktivbot.txt", $aktivbot);
deleteFolder("foydalanuvchi/bot/$ccid/");
}

if(mb_stripos($data,"fl_")!==false){
$files = json_decode(file_get_contents("foydalanuvchi/bot/$ccid/kunlik.tolov"));
if($files->kun==0){
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"⚠️ [Error $callfrid]️",
'show_alert'=>true,
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
}else{
$ex=explode("fl_",$data)[1];
$turi = file_get_contents("foydalanuvchi/bot/$ccid/turi.txt");
$tokeni = file_get_contents("foydalanuvchi/bot/$ccid/token.txt");
$kod = file_get_contents("botlar/$turi.php");
$kod = str_replace("API_TOKEN", "$tokeni", $kod);
$kod = str_replace("ADMIN_ID", "$ccid", $kod);
file_put_contents("foydalanuvchi/bot/$ccid/$turi.php","$kod");
file_put_contents("foydalanuvchi/bot/$ccid/botholat.txt","activ");
$get = json_decode(file_get_contents("https://api.telegram.org/bot$tokeni/setwebhook?url=https://".$_SERVER['SERVER_NAME']."/$xostfile/foydalanuvchi/bot/$ccid/$turi.php"))->result;
if($get){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Faollashmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Faollashmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Faollashmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editmessagetext',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>✅ Botingiz muvaffaqiyatli faollashdi</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➡️ Botga o'tish",'url'=>"https://t.me/$ex"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"sozlash_$ex"]],
]])
]);
}}}

if(mb_stripos($data,"flz_")!==false){
$files = json_decode(file_get_contents("foydalanuvchi/bot/$ccid/kunlik.tolov"));
if($files->kun==0){
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"⚠️ [Error $callfrid]️",
'show_alert'=>true,
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
}else{
$ex=explode("flz_",$data)[1];
$turi = file_get_contents("foydalanuvchi/bot/$ccid/turi.txt");
$tokeni = file_get_contents("foydalanuvchi/bot/$ccid/token.txt");
$kod = file_get_contents("botlar/$turi.php");
$kod = str_replace("API_TOKEN", "$tokeni", $kod);
$kod = str_replace("ADMIN_ID", "$ccid", $kod);
file_put_contents("foydalanuvchi/bot/$ccid/$turi.php","$kod");
file_put_contents("foydalanuvchi/bot/$ccid/botholat.txt","none");
$get = json_decode(file_get_contents("https://api.telegram.org/bot$tokeni/deletewebhook?url=https://".$_SERVER['SERVER_NAME']."/$xostfile/foydalanuvchi/bot/$ccid/$turi.php"))->result;
if($get){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Faolsizlanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Faolsizlanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Faolsizlanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editmessagetext',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>✅ Botingiz muvaffaqiyatli faolsizlandi</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➡️ Botga o'tish",'url'=>"https://t.me/$ex"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"sozlash_$ex"]],
]])
]);
}}}

if(mb_stripos($data,"up_")!==false){
$files = json_decode(file_get_contents("foydalanuvchi/bot/$ccid/kunlik.tolov"));
if($files->kun==0 or $files->kun<=0){
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"⚠️ [Error $callfrid]",
'show_alert'=>true,
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
}else{
$ex=explode("up_",$data)[1];
$turi = file_get_contents("foydalanuvchi/bot/$ccid/turi.txt");
$tokeni = file_get_contents("foydalanuvchi/bot/$ccid/token.txt");
$kod = file_get_contents("botlar/$turi.php");
$kod = str_replace("API_TOKEN", "$tokeni", $kod);
$kod = str_replace("ADMIN_ID", "$ccid", $kod);
file_put_contents("foydalanuvchi/bot/$ccid/$turi.php","$kod");
file_put_contents("foydalanuvchi/bot/$ccid/botholat.txt","activ");
$get = json_decode(file_get_contents("https://api.telegram.org/bot$tokeni/setwebhook?url=https://".$_SERVER['SERVER_NAME']."/$xostfile/foydalanuvchi/bot/$ccid/$turi.php"))->result;
if($get){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yangilanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yangilanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yangilanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editmessagetext',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>✅ Botingiz muvaffaqiyatli yangilandi</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➡️ Botga o'tish",'url'=>"https://t.me/$ex"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"set_$ex"]],
]])
]);
}}}

if($text == "➕ Yangi bot ochish" and joinchat($cid)==true){
$kategoriya = file_get_contents("sozlamalar/bot/kategoriya.txt");
$more = explode("\n",$kategoriya);
$soni = substr_count($kategoriya,"\n");
$key=[];
for ($for = 1; $for <= $soni; $for++) {
$title = str_replace("\n","",$more[$for]);
$key[]=["text"=>"📁 $title","callback_data"=>"bolim-$title"];
$keyboard2 = array_chunk($key, 1);
$bolim = json_encode([
'inline_keyboard'=>$keyboard2,
]);
}
if($kategoriya == null){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>🤷🏻‍♂ Bo'limlar qo'shilmagan!</b>",
'parse_mode'=>'html',
]);
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"⬇️ <b>Quyidagi bo'limlardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>$bolim,
]);
}}

if($data == "orqaga" and joinchat($ccid)=="true"){
$more = explode("\n",$kategoriya);
$soni = substr_count($kategoriya,"\n");
$key=[];
for ($for = 1; $for <= $soni; $for++) {
$title = str_replace("\n","",$more[$for]);
$key[]=["text"=>"📁 $title","callback_data"=>"bolim-$title"];
$keyboard2 = array_chunk($key, 1);
$bolim = json_encode([
'inline_keyboard'=>$keyboard2,
]);
}
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"⬇️ <b>Quyidagi bo'limlardan birini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=>$bolim,
]);
}

if(mb_stripos($data, "bolim-")!==false){
$ex = explode("-",$data);
$kat = $ex[1];
$royxat = file_get_contents("sozlamalar/bot/$kat/royxat.txt");
$ids = explode("\n",$royxat);
$soni = substr_count($royxat,"\n");
foreach($ids as  $id){
$key = [];
$text = "";
for ($for = 1; $for <= $soni; $for++) {
$title = str_replace("\n","",$ids[$for]);
$text .= "<b>$for.🤖</b> ".$ids[$for]."\n";
$key[]=["text"=>"$for.🤖","callback_data"=>"botyarat-$title-$kat"];
}
$keysboard2 = array_chunk($key, 1);
$keysboard2[] = [['text'=>"🔙 Orqaga",'callback_data'=>"orqaga"]];
$key = json_encode([
'inline_keyboard'=>$keysboard2,
]);
}
if($royxat != null){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⬇️ <b>Quyidagi botlardan birini tanlang:</b>

$text",
'parse_mode'=>'html',
'reply_markup'=>$key,
]);
}else{
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"🤷🏻‍♂ Botlar qo'shilmagan!",
'show_alert'=>true,
]);
}}

if(mb_stripos($data, "botyarat-")!==false){
$ex = explode("-",$data);
$royxat = $ex[1];
$kategoriya = $ex[2];
$type = file_get_contents("sozlamalar/bot/$kategoriya/$royxat/turi.txt");
$tavsif = file_get_contents("sozlamalar/bot/$kategoriya/$royxat/tavsif.txt");
$yaratish = file_get_contents("sozlamalar/bot/$kategoriya/$royxat/asosiy.txt");
$karta = file_get_contents("foydalanuvchi/hisob/$ccid.karta");
$hisob = file_get_contents("foydalanuvchi/hisob/$ccid.txt");
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
if($type=="GramAPIBot"){
$kunpul="Mavjud emas";
}else{
$kunpul="$kunnarx $pul";
}
if($yaratish){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>🤖 Bot nomi:</b> $type
<b>💬 Interfeys tili:</b> O'zbekcha
<b>📆 Kunlik to'lov narxi:</b> $kunnarx

🎁 Bonus sifatida 7 kunlik to'lov bepul taqdim etiladi!

📋 <b>Qo'shimcha ma'lumot:</b> <i>$tavsif</i>

💵 <b>Asosiy balansingiz:</b> $hisob $pul
🧩 <b>Bot ochish uchun kartangiz:</b> [$karta] ta",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🛠 Botni yaratish",'callback_data'=>"bots-$type-$narx-$royxat-$kategoriya"]],
[['text'=>"🔙️ Orqaga",'callback_data'=>"bolim-$kategoriya"]],
]])
]);
}else{
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>🤖 Bot nomi:</b> $type
<b>💬 Interfeys tili:</b> O'zbekcha
<b>📆 Kunlik to'lov narxi:</b> $kunnarx

📋 <b>Qo'shimcha ma'lumot:</b> <i>$tavsif</i>

💵 <b>Asosiy balansingiz:</b> $hisob $pul
🧩 <b>Bot ochish uchun kartangiz:</b> [$karta] ta",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙️ Orqaga",'callback_data'=>"bolim-$kategoriya"]],
]])
]);
}}

if(mb_stripos($data, "bots-")!==false){
$ex = explode("-",$data);
$turi = $ex[1];
$narx = $ex[2];
$royxat = $ex[3];
$kategoriya = $ex[4];
$get = file_get_contents("foydalanuvchi/hisob/$ccid.karta");
$bots=file_get_contents("foydalanuvchi/bot/$ccid/bots.txt");
if($bots==null){
if($get < "1"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>🤷🏻‍♂ Sizda bot yaratish uchun karta yo'q!</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🧩 Karta sotib olish",'callback_data'=>"sotib_olish"]],
]])
]);
}else{
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>🔑 Botingizni tokenini yuboring:</b>

<i>Token haqida ma'lumotga ega bo'lmasangiz qo'llanma bilan tanishib chiqing:</i>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]])
]);
file_put_contents("step/$ccid.txt","make-$turi-$narx-$royxat-$kategoriya");
}}else{
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"⚠️ Sizda aktiv bot mavjud!",
'show_alert'=>true,
]);
}}

if(mb_stripos($userstep, "make-")!==false){
if($tx=="◀️ Orqaga"){
unlink("step/$cid.txt");
}else{
$ex = explode("-",$userstep);
$turi = $ex[1];
$narx = $ex[2];
$nomi = $ex[3];
$kategoriya = $ex[4];
if(mb_stripos($tx, ":")!==false){
$getid = bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✅ Siz yuborgan bot tokeni qabul qilindi!</b>",
'parse_mode'=>'html',
])->result->message_id;
$botuser = json_decode(file_get_contents("https://api.telegram.org/bot$tx/getme"))->result->username;
$kod = file_get_contents("botlar/$turi.php");
$kod = str_replace("API_TOKEN", "$tx", $kod);
$kod = str_replace("ADMIN_ID", "$fid", $kod);

mkdir("foydalanuvchi/bot/$cid/");
file_put_contents("foydalanuvchi/bot/$cid/$turi.php", $kod);

$get = json_decode(file_get_contents("https://api.telegram.org/bot$tx/setwebhook?url=https://".$_SERVER['SERVER_NAME']."/$xostfile/foydalanuvchi/bot/$cid/$turi.php"))->result;

if($get){
$botuser = json_decode(file_get_contents("https://api.telegram.org/bot$tx/getme"))->result->username;
$nomi = json_decode(file_get_contents("https://api.telegram.org/bot$tx/getme"))->result->first_name;
$id = json_decode(file_get_contents("https://api.telegram.org/bot$tx/getme"))->result->id;
mkdir("foydalanuvchi/bot/$cid/");
$soat = date("H:i",strtotime("2 hour"));
$kun = date("d.m.y",strtotime("2 hour"));
file_put_contents("foydalanuvchi/bot/$cid/soat.txt","$soat");
file_put_contents("foydalanuvchi/bot/$cid/kunida.txt","$kun");
file_put_contents("foydalanuvchi/bot/$cid/token.txt","$tx");
file_put_contents("foydalanuvchi/bot/$cid/botholat.txt","activ");
file_put_contents("foydalanuvchi/bot/$cid/turi.txt","$turi");
file_put_contents("foydalanuvchi/bot/$cid/bots.txt");
$bots=file_get_contents("foydalanuvchi/bot/$cid/bots.txt");
file_put_contents("foydalanuvchi/bot/$cid/bots.txt", "$bots\n$botuser");
bot('editMessageText',[
'chat_id'=>$cid,
'message_id'=>$getid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$cid,
'message_id'=>$getid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$cid,
'message_id'=>$getid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$cid,
'message_id'=>$getid,
'text'=>"<b>ℹ️ Botingiz tayyor. Quyidagi tugma orqali botingizga o'tishingiz mumkin.</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➡️ Botga o'tish",'url'=>"https://t.me/$botuser"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"bolim-$kategoriya"]],
]])
]);
bot('sendMessage',[
'chat_id'=>$botkakal,
'text'=>"<b>➕ Yangi bot yaratildi!</b>

🧾 <b>Bot turi</b>: $turi
🔎 <b>Bot useri</b>: @$botuser
🤖 <b>Bot egasi:</b> <a href='tg://user?id=$fid'>$name</a>

🖥️ <b>$botkanal</b>   🤖 <b>@$botname</b>",
'parse_mode'=>"html",
]);
date_default_timezone_set('Asia/Tashkent');
$t=date("d");
$d['sana']=$t;
$d['kun']=7;
file_put_contents("foydalanuvchi/bot/$cid/kunlik.tolov",json_encode($d));
$karta = file_get_contents("foydalanuvchi/hisob/$cid.karta");
$minus = $karta - 1;
file_put_contents("foydalanuvchi/hisob/$cid.karta", $minus);
$hammabot = file_get_contents("statistika/hammabot.txt");
$hammabot += 1;
file_put_contents("statistika/hammabot.txt", $hammabot);
}
unlink("step/$cid.txt");
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'message_id'=>$getid,
'text'=>"<b>⛔️ Kechirasiz token qabul qilinmadi!</b>

Qayta yuboring:",
'parse_mode'=>"html",
]);
}}}

if($tx=="$tugma2" and joinchat($fid)=="true"){
$odam=file_get_contents("foydalanuvchi/referal/$cid.txt");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>🔎 ID raqamingiz:</b> <code>$cid</code>

<b>💵 Asosiy balans:</b> $asosiy $pul
<b>🔗 Takliflaringiz:</b> $odam ta

<b>🧩 Bot ochish uchun karta:</b> [$karta] ta
<b>💳 Botga kiritgan pullaringiz:</b> $kiritgan $pul",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💳 Pul o'tkazish",'callback_data'=>"otkazma"]],
[['text'=>"➕ Hisobni to'ldirish",'callback_data'=>"oplata"]],
]])
]);
}

if($data == "orqaga12" and joinchat($ccid)=="true"){
$hisob = file_get_contents("foydalanuvchi/hisob/$ccid.txt");
$karta = file_get_contents("foydalanuvchi/hisob/$ccid.karta");
$kiritgan = file_get_contents("foydalanuvchi/hisob/$ccid.1.txt");
$sar = file_get_contents("foydalanuvchi/hisob/$ccid.1txt");
$odam=file_get_contents("foydalanuvchi/referal/$ccid.txt");
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>🔎 ID raqamingiz:</b> <code>$ccid</code>

<b>💵 Asosiy balans:</b> $hisob $pul
<b>🔗 Takliflaringiz:</b> $odam ta

<b>🧩 Bot ochish uchun karta:</b> [$karta] ta
<b>💳 Botga kiritgan pullaringiz:</b> $kiritgan $pul",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💳 Pul o'tkazish",'callback_data'=>"otkazma"]],
[['text'=>"➕ Hisobni to'ldirish",'callback_data'=>"oplata"]],
]])
]);
}

if($data == "otkazma" and joinchat($ccid)=="true"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Foydalanuvchi ID raqamini yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]]
]])
]);
file_put_contents("step/$ccid.txt","otkazma");
}

if($userstep == "otkazma"){
if($text=="◀️ Orqaga"){
unlink("step/$cid.txt");
}else{
$odambor = file_get_contents("foydalanuvchi/hisob/$text.txt");
if($odambor){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>O'tkazma miqdorini yuboring:

💵 Asosiy balans:</b> $asosiy $pul",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]]
]])
]);

file_put_contents("step/$cid.txt","otkazma2-$text");
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Ushbu foydalanuvchi botdan foydalanmaydi!</b>

Qayta yuboring:",
'parse_mode'=>'html',
]);
}}}

if(mb_stripos($userstep, "otkazma2-")!==false){
if($text=="◀️ Orqaga"){
unlink("step/$cid.txt");
}else{
$ex = explode("-",$userstep);
$odam = $ex[1];
$qoshiladi = file_get_contents("foydalanuvchi/hisob/$odam.txt");
$olinadi = file_get_contents("foydalanuvchi/hisob/$cid.txt");
$komisa = $text / 1 * 1;
if($olinadi>=$komisa and $text>=0){
$plus = $qoshiladi + $text;
$minus = $olinadi - $komisa;
file_put_contents("foydalanuvchi/hisob/$odam.txt","$plus");
file_put_contents("foydalanuvchi/hisob/$cid.txt","$minus");
if($cid==$admin){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✅</b> <a href='tg://user?id=$odam'>Foydalanuvchiga</a><b> $text $pul o'tkazildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$main_menuad,
]);
unlink("step/$cid.txt");
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✅</b> <a href='tg://user?id=$odam'>Foydalanuvchiga</a><b> $text $pul o'tkazildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$main_menu,
]);
unlink("step/$cid.txt");
}
bot("sendMessage",[
"chat_id"=>$odam,
"text"=>"<a href='tg://user?id=$cid'>$cid</a><b> hisobingizga $text $pul o'tkazdi</b>",
'parse_mode'=>'html',
]);
}else{
bot("sendMessage",[
"chat_id"=>$cid,
"text"=>"<b>⚠️ Mablag' yetarli emas!</b>",
'parse_mode'=>'html',
]);
}}}

if($data=="oplata" and joinchat($ccid)==true){
$kategoriya = file_get_contents("sozlamalar/hamyon/kategoriya.txt");
$more = explode("\n",$kategoriya);
$soni = substr_count($kategoriya,"\n");
$key=[];
for ($for = 1; $for <= $soni; $for++) {
$title = str_replace("\n","",$more[$for]);
$key[]=["text"=>"$title","callback_data"=>"karta-$title"];
$keyboard2 = array_chunk($key, 1);
$keyboard2[] = [['text'=>"Payme (avto)",'callback_data'=>"payme_avto"]];
$keyboard2[] = [['text'=>"◀️ Orqaga",'callback_data'=>"orqaga12"]];
$bolim = json_encode([
'inline_keyboard'=>$keyboard2,
]);
}
if($kategoriya == null){
bot("answerCallbackQuery",[
"callback_query_id"=>$callid,
"text"=>"⚠️ To'lov tizimlari qo'shilmagan!",
"show_alert"=>true,
]);
}else{
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>💳 To'lov tizimlaridan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>$bolim,
]);
}}

if(mb_stripos($data, "karta-")!==false){
$ex = explode("-",$data);
$kategoriya = $ex[1];
$raqam = file_get_contents("sozlamalar/hamyon/$kategoriya/raqam.txt");
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>📲 To‘lov turi:</b> <u>$kategoriya</u>

💳 Karta: <code>$raqam</code>
📝 Izoh: #ID$ccid

Almashuvingiz muvaffaqiyatli bajarilishi uchun quyidagi harakatlarni amalga oshiring: 
1) Istalgan pul miqdorini tepadagi Hamyonga tashlang
2) «✅ To'lov qildim» tugmasini bosing; 
4) Qancha pul miqdoni yuborganingizni kiritin;
3) Toʻlov haqidagi suratni botga yuboring;
3) Operator tomonidan almashuv tasdiqlanishini kuting!",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ To'lov qildim",'callback_data'=>"tolov"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"oplata"]],
]])
]);
}

if($data == "tolov" and joinchat($ccid)=="true"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>📝 To'lov miqdorini yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]])
]);
file_put_contents("step/$ccid.txt",'oplata');
}

if($userstep == "oplata"){
if($tx=="◀️ Orqaga"){
unlink("step/$cid.txt");
}else{
file_put_contents("step/hisob.$cid",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>🧾 To'lovingiz haqidagi chekni shu yerga yuboring:</b>",
'parse_mode'=>'html',
]);
file_put_contents("step/$cid.txt",'rasm');
}}

if($userstep == "rasm"){
if($cid==$admin){
if($tx=="◀️ Orqaga"){
unlink("step/$fid.txt");
}else{
$photo = $message->photo;
$file = $photo[count($photo)-1]->file_id;
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>💌 So'rovingiz adminga yuborildi!</b>

<i>Biroz kuting...</i>",
'parse_mode'=>'html',
'reply_markup'=>$main_menuad,
]);
$hisob=file_get_contents("step/hisob.$fid");
unlink("step/$fid.txt");
bot('sendPhoto',[
'chat_id'=>$admin,
'photo'=>$file,
'caption'=>"📄 <b>Foydalanuvchidan check:

👮‍♂️ Foydalanuvchi:</b> <a href='https://tg://user?id=$cid'>$name</a>
🔎 <b>ID raqami:</b> $fid
💵 <b>To'lov miqdori:</b> $hisob $pul",
'disable_web_page_preview'=>true,
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"on=$fid"],['text'=>"❌ Bekor qilish",'callback_data'=>"off=$fid"]],
]])
]);
}}else{
if($tx=="◀️ Orqaga"){
unlink("step/$fid.txt");
}else{
$photo = $message->photo;
$file = $photo[count($photo)-1]->file_id;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>💌 So'rovingiz adminga yuborildi!</b>

<i>Biroz kuting...</i>",
'parse_mode'=>'html',
'reply_markup'=>$main_menu,
]);
$hisob=file_get_contents("step/hisob.$fid");
unlink("step/$fid.txt");
bot('sendPhoto',[
'chat_id'=>$admin,
'photo'=>$file,
'caption'=>"📄 <b>Foydalanuvchidan check:

👮‍♂️ Foydalanuvchi:</b> <a href='https://tg://user?id=$cid'>$name</a>
🔎 <b>ID raqami:</b> $fid
💵 <b>To'lov miqdori:</b> $hisob $pul",
'disable_web_page_preview'=>true,
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"on=$fid"],['text'=>"❌ Bekor qilish",'callback_data'=>"off=$fid"]],
]])
]);
}}}

if(mb_stripos($data,"on=")!==false){
$odam=explode("=",$data)[1];
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
$hisob=file_get_contents("step/hisob.$odam");
bot('SendMessage',[
'chat_id'=>$odam,
'text'=>"<b>✅ So'rovingiz qabul qilindi!</b>

<i>Hisobingizga $hisob $pul qo'shildi</b>",
'parse_mode'=>'html',
]);
$currency=file_get_contents("foydalanuvchi/hisob/$odam.1.txt");
$get = file_get_contents("foydalanuvchi/hisob/$odam.txt");
$get += $hisob;
$currency += $hisob;
file_put_contents("foydalanuvchi/hisob/$odam.txt",$get);
file_put_contents("foydalanuvchi/hisob/$odam.1.txt",$currency);
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"<b>✅ Foydalanuvchi cheki qabul qilindi!</b>",
'parse_mode'=>'html',
]);
unlink("step/hisob.$odam");
}

if(mb_stripos($data,"off=")!==false){
$odam=explode("=",$data)[1];
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
$hisob=file_get_contents("step/hisob.$odam");
bot('SendMessage',[
'chat_id'=>$odam,
'text'=>"<b>❌ So'rovingiz bekor qilindi!</b>",
'parse_mode'=>'html',
]);
bot('SendMessage',[
'chat_id'=>$admin,
'text'=>"<b>❌ Foydalanuvchi cheki bekor qilindi!</b>",
'parse_mode'=>'html',
]);
unlink("step/hisob.$odam");
}

if($data=="payme_avto"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 To'lov miqdorini tanlang:\n\nMinimal miqdor: 1000 $pul</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"1000"],['text'=>"3000"]],
[['text'=>"5000"],['text'=>"8000"],['text'=>"10000"]],
[['text'=>"15000"],['text'=>"20000"],['text'=>"25000"]],
[['text'=>"◀️ Orqaga"]],
]])
]);
file_put_contents("step/$ccid.step","avtotolov");
}

if($step == "avtotolov" and $text != "/start" and $text != "◀️ Orqaga"){
if(is_numeric($text)){
if($text >= 1000){
$amount = $text;
$card = "63712c9365f23ea1d30cf87b";
$description = "@$botname Uchun To'lov";
$checkout = json_decode(file_get_contents("https://m2016.myxvest.ru/Api/payme.php?action=create&amount=".$amount."&description=".urlencode($description)."&card=".$card.""),true);
$url = $checkout['url'];
$check_id = $checkout['id'];
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>📋 To'lov miqdori qabul qilindi!</b>

To'lovni bajarish uchun quyidagi tugmalardan foydalaning:",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📱 Ilova orqali to'lash",'url'=>"$url"],],
[['text'=>"🚀 Telegramda to'lash",'web_app'=>['url'=>"$url"]]],
[['text'=>"✅ To'lovni tekshirish",'callback_data'=>"checkout=$check_id=$amount"]]
]])
]);
unlink("step/$cid.step");
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>🤷🏻‍♂ Minimal to'lov narxi 1000 so'm</b>

Qayta yuboring:",
'parse_mode'=>'html',
]);
}}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>️🤷🏻‍♂ Raqamdan foydalanib yuboring!</b>",
'parse_mode'=>'html',
]);
}}

if(mb_stripos($data,"checkout=")!==false){
$check_id = explode("=",$data)[1];
$amount = explode("=",$data)[2];
$payments = file_get_contents("payments.txt");
if(mb_stripos($payments,$check_id)!==false){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>🤷🏻‍♂ Ushbu to'lovga pul berilgan!</b>",
'parse_mode'=>"html",
'reply_markup'=>$main_menu
]);
}else{
$get = json_decode(file_get_contents("https://m2016.myxvest.ru/Api/payme.php?action=info&id=".$check_id.""),true);
$result = $get['result'];
if($result == "successfully"){
file_put_contents("payments.txt","\n".$check_id,FILE_APPEND);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>✅ Muvaffaqiyatli qabul qilindi!

💰Hisobingizga $amount $pul qo'shildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$main_menu,
]);
$currency=file_get_contents("foydalanuvchi/hisob/$odam.1.txt");
$get = file_get_contents("foydalanuvchi/hisob/$odam.txt");
$get += $amount;
$currency += $amount;
file_put_contents("foydalanuvchi/hisob/$odam.txt",$get);
file_put_contents("foydalanuvchi/hisob/$odam.1.txt",$currency);
}else{
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>🤷🏻‍♂ Ushbu toʻlov amalga oshirilmagan!</b>",
'parse_mode'=>"html",
'reply_markup'=>$main_menu,
]);
}}}

if($tx=="$tugma3" and joinchat($fid)=="true"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>📋 Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"$tugma6",'callback_data'=>"taklifnoma"]],
[['text'=>"🎁 Kunlik bonus",'callback_data'=>"kunbonus"]],
]])
]);
}

if($data == "orqaga3" and joinchat($ccid)=="true"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>📋 Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"$tugma6",'callback_data'=>"taklifnoma"]],
[['text'=>"🎁 Kunlik bonus",'callback_data'=>"kunbonus"]],
]])
]);
}

if($data == "taklifnoma" and joinchat($ccid)=="true"){
$odam=file_get_contents("foydalanuvchi/referal/$ccid.txt");
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>🔗 Sizning taklif havolangiz:</b>

https://t.me/$botname?start=$ccid

<b>1 ta taklif uchun $taklifpul so'm beriladi

Sizning takliflaringiz: $odam ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"orqaga3"]],
]])
]);
}

$vaqt = date('d-m-y');
$frid= $update->callback_query->from->id;
if($data == "kunbonus"){
$bonustime = file_get_contents("foydalanuvchi/hisob/$frid.bonus");
if($bonustime == $vaqt){
bot("editMessageText",[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>📛 Siz kunlik bonus olib bo'lgansiz!</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"pul_ishlash"]],
]])
]);
}else{
$olmos = file_get_contents("foydalanuvchi/hisob/$frid.txt");
$bonus=$olmos+500;
file_put_contents("foydalanuvchi/hisob/$frid.txt","$bonus");
file_put_contents("foydalanuvchi/hisob/$frid.bonus","$vaqt");
bot("editMessageText",[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>💸 Kunlik bonus - 500 so'm

✅ Bonus berildi! ✅</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"orqaga3"]],
]])
]);
}}

if($tx=="$tugma4" and joinchat($fid)=="true"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Karta sotib olish uchun narxlar bilan tanishing!</b>

🧩 <b>[1] dona karta</b> - 10 000 so'm
🧩 <b>[3] dona karta</b> - 27 000 so'm
🧩 <b>[7] dona karta</b> - 60 000 so'm

Quyidagilardan birini tanlang:",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🧩 [1]",'callback_data'=>"card-1-10000"],['text'=>"🧩 [3]",'callback_data'=>"card-3-27000"],['text'=>"🧩 [7]",'callback_data'=>"card-7-60000"]],
]])
]);
}

if($data=="sotib_olish" and joinchat($ccid)=="true"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Karta sotib olish uchun narxlar bilan tanishing!</b>

🧩 <b>[1] dona karta</b> - 10 000 so'm
🧩 <b>[3] dona karta</b> - 27 000 so'm
🧩 <b>[7] dona karta</b> - 60 000 so'm

Quyidagilardan birini tanlang:",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🧩 [1]",'callback_data'=>"card-1-10000"],['text'=>"🧩 [3]",'callback_data'=>"card-3-27000"],['text'=>"🧩 [7]",'callback_data'=>"card-7-60000"]],
]])
]);
}

if(mb_stripos($data, "card-")!==false){
$ex = explode("-",$data);
$son = $ex[1];
$narx = $ex[2];
$get = file_get_contents("foydalanuvchi/hisob/$ccid.txt");
if($get < "$narx"){
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"⚠️ Mablag' yetarli emas!

Balansingiz: $get $pul",
'show_alert'=>true,
]);
}else{
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"✅<b> [$son] ta karta uchun to'lov muvaffaqiyatli yechildi!</b>",
'parse_mode'=>'html',
]);
$karta = file_get_contents("foydalanuvchi/hisob/$ccid.karta");
$plus = $karta + $son;
file_put_contents("foydalanuvchi/hisob/$ccid.karta", $plus);
$hisob = file_get_contents("foydalanuvchi/hisob/$ccid.txt");
$minus = $hisob - $narx;
file_put_contents("foydalanuvchi/hisob/$ccid.txt", $minus);
}}

if($tx=="$tugma5" and joinchat($fid)=="true"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"📋 <b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📚 Videolar - You Tube",'url'=>"https://youtube.com/@OrgBuilder"]],
[/*['text'=>"📕 Qoidalar",'callback_data'=>"qoida"],*/['text'=>"☎️ Murojaat",'callback_data'=>"murojaatuz"]],
[['text'=>"👨‍💻 Dasturchilar",'url'=>"https://t.me/MyrixRu"],['text'=>"📢 Kanal",'url'=>"https://t.me/MyKonsUz"]],
[['text'=>"☎️ Texnik Yordam",'url'=>"tg://user?id=$admin"]],
]])
]);
}

if($data == "malumot"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
		'chat_id'=>$ccid,
		'text'=>"📋 <b>Quyidagilardan birini tanlang:</b>",
		'parse_mode'=>'html',
        'reply_markup'=>json_encode([
    'inline_keyboard'=>[
    [['text'=>"📚 Videolar - You Tube",'url'=>"https://youtube.com/@OrgBuilder"]],
[/*['text'=>"📕 Qoidalar",'callback_data'=>"qoida"],*/['text'=>"☎️ Murojaat",'callback_data'=>"murojaatuz"]],
[['text'=>"👨‍💻 Dasturchilar",'url'=>"https://t.me/MyrixRu"],['text'=>"📢 Kanal",'url'=>"https://t.me/MyKonsUz"]],
[['text'=>"☎️ Texnik Yordam",'url'=>"tg://user?id=$admin"]],
]
])
]);
}

/*if($data == "qoida"){
	bot('editMessageText',[
		'chat_id'=>$ccid,
                'message_id'=>$cmid,
		'text'=>$qoida,
		'parse_mode'=>'html',
'reply_markup'=>json_encode([
    'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"malumot"]],
]
])
]);
}
}*/

if($data == "murojaatuz"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
		'chat_id'=>$ccid,
		'text'=>"<b>📞 Aloqa markazi: @$botname</b>

<i>Nima haqida yozmoqchisiz?:</i>",
		'parse_mode'=>'html',
        'reply_markup'=>json_encode([
    'inline_keyboard'=>[
[['text'=>"⚠️ Xatolik topdim",'callback_data'=>"xatolik"]],
[['text'=>"🤝 Taklifim bor",'callback_data'=>"taklifim"],['text'=>"❓ Savolim bor",'callback_data'=>"admins"]],
[['text'=>"⬅️ Orqaga",'callback_data'=>"malumot"]],
]
])
]);
}

if($data=="xatolik" and joinchat($ccid)=="true"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Xatolik matnini yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]])
]);
file_put_contents("step/$ccid.txt","xatolik");
}

if($userstep=="xatolik"){
if($tx=="◀️ Orqaga"){
unlink("step/$cid.txt");
}else{
file_put_contents("step/$cid.murojat","$cid");
$murojat=file_get_contents("step/$cid.murojat");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>📨 Xatolik topildi:</b> <a href='tg://user?id=$murojat'>$murojat</a>

<b>📑 Murojat matni:</b> $tx

<b>⏰ Kelgan vaqti:</b> $soat",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"Javob yozish",'callback_data'=>"yozish=$murojat"]],
]])
]);
unlink("step/$murojat.txt");
if($cid==$admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>✅ Murojaatingiz yuborildi.</b>

<i>Tez orada javob qaytaramiz!</i>",
'parse_mode'=>'html',
'reply_markup'=>$main_menuad,
]);
}else{
bot('sendMessage',[
'chat_id'=>$murojat,
'text'=>"<b>✅ Murojaatingiz yuborildi.</b>

<i>Tez orada javob qaytaramiz!</i>",
'parse_mode'=>'html',
'reply_markup'=>$main_menu,
]);
}}}

if($data=="taklifim" and joinchat($ccid)=="true"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Taklif matnini yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]])
]);
file_put_contents("step/$ccid.txt","taklif");
}

if($userstep=="taklif"){
if($tx=="◀️ Orqaga"){
unlink("step/$cid.txt");
}else{
file_put_contents("step/$cid.murojat","$cid");
$murojat=file_get_contents("step/$cid.murojat");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>📨 Yangi taklif keldi:</b> <a href='tg://user?id=$murojat'>$murojat</a>

<b>📑 Murojat matni:</b> $tx

<b>⏰ Kelgan vaqti:</b> $soat",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"Javob yozish",'callback_data'=>"yozish=$murojat"]],
]])
]);
unlink("step/$murojat.txt");
if($cid==$admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>✅ Murojaatingiz yuborildi.</b>

<i>Tez orada javob qaytaramiz!</i>",
'parse_mode'=>'html',
'reply_markup'=>$main_menuad,
]);
}else{
bot('sendMessage',[
'chat_id'=>$murojat,
'text'=>"<b>✅ Murojaatingiz yuborildi.</b>

<i>Tez orada javob qaytaramiz!</i>",
'parse_mode'=>'html',
'reply_markup'=>$main_menu,
]);
}}}

if($data=="admins" and joinchat($ccid)=="true"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Murojaat matnini yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]])
]);
file_put_contents("step/$ccid.txt","murojat");
}

if($userstep=="murojat"){
if($tx=="◀️ Orqaga"){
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
[['text'=>"Javob yozish",'callback_data'=>"yozish=$murojat"]],
]])
]);
unlink("step/$murojat.txt");
if($cid==$admin){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>✅ Murojaatingiz yuborildi.</b>

<i>Tez orada javob qaytaramiz!</i>",
'parse_mode'=>'html',
'reply_markup'=>$main_menuad,
]);
}else{
bot('sendMessage',[
'chat_id'=>$murojat,
'text'=>"<b>✅ Murojaatingiz yuborildi.</b>

<i>Tez orada javob qaytaramiz!</i>",
'parse_mode'=>'html',
'reply_markup'=>$main_menu,
]);
}}}

if(mb_stripos($data,"yozish=")!==false){
$odam=explode("=",$data)[1];
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⏱ <b>Yuklanmoqda...</b>",
'parse_mode'=>'html',
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Javob matnini yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]])
]);
file_put_contents("step/$ccid.txt","javob");
file_put_contents("step/$ccid.javob","$odam");
}

if($userstep=="javob"){
if($tx=="◀️ Orqaga"){
unlink("step/$admin.txt");
unlink("step/$admin.javob");
}else{
$murojat=file_get_contents("step/$cid.javob");
bot('sendMessage',[
'chat_id'=>$murojat,
'text'=>"<b>☎️ Administrator:</b>

<i>$tx</i>",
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
'reply_markup'=>$main_menuad,
]);
unlink("step/$murojat.murojat");
unlink("step/$admin.txt");
unlink("step/$admin.javob");
}}
?>