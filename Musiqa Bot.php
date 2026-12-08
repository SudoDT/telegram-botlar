<?php
define('API_KEY',"API_TOKEN");
$EvilCodeUz = "ADMIN_ID";
//@UzFineSaveBot kodi!
//Manba: @EvilCodeUz 
//Dasturchi: @EvilCoderBoy
$admins=file_get_contents("statistika/admins.txt");
$admin = explode("\n", $admins);
array_push($admin,$EvilCodeUz);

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



$user = file_get_contents("user.txt");
$user = file_get_contents("user.txt");
$u = substr_count($user,"\n");

$stat = str_replace(["%inson%","%stat%"], [$calluser,$u],file_get_contents("matn/stat.txt"));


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
}
}
$array['inline_keyboard']["$i"][0]['text'] = "🔄 Tekshirish";
$array['inline_keyboard']["$i"][0]['callback_data'] = "check";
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
$message_id = $callback->message->message_id;
$data = $update->callback_query->data;
$callcid=$update->callback_query->message->chat->id;
$doc = $update->message->document;
$doc_id = $doc->file_id;
$cqid = $update->callback_query->id;
$callfrid = $update->callback_query->from->id;
$botname = bot('getme',['bot'])->result->username;
$type = $message->chat->type;
$photo = $update->message->photo;
$gif = $update->message->animation;
$video = $update->message->video;
$music = $update->message->audio;
$voice = $update->message->voice;
$sticker = $update->message->sticker;
#-----------------------------
mkdir("foydalanuvchi");
mkdir("sozlamalar/kanal");
mkdir("sozlamalar/matn");
mkdir("statistika");
mkdir("sozlamalar");
mkdir("step");
mkdir("ban");

if(!file_exists("sozlamalar/matn/start.txt")){
file_put_contents("sozlamalar/matn/start.txt","<b>🖥 Asosiy menyudasiz</b>");
}
if(!file_exists("sozlamalar/kanal/ch.txt")){
file_put_contents("sozlamalar/kanal/ch.txt","");
}
if(file_get_contents("statistika/obunachi.txt")){
} else{
file_put_contents("statistika/obunachi.txt", "0");
}
if(file_get_contents("statistika/admins.txt")){
}else{
if(file_put_contents("statistika/admins.txt","$EvilCodeUz"));
}

if(isset($message)){
    $user = file_get_contents("user.txt");
    if(mb_stripos($user,$fid) !==false){
    }else{
    $txt="\n$fid";
    $file=fopen("user.txt","a");
    fwrite($file,$txt);
    fclose($file);
    }
 }


$start = file_get_contents("sozlamalar/matn/start.txt");
$kanallar=file_get_contents("sozlamalar/kanal/ch.txt");
#-----------------------------------#
$kategoriya2 = file_get_contents("sozlamalar/hamyon/kategoriya.txt");
$raqam = file_get_contents("sozlamalar/hamyon/$kategoriya2/raqam.txt");
#-----------------------------------#

$saved = file_get_contents("step/odam.txt");
$ban = file_get_contents("ban/$fid.txt");
$statistika = file_get_contents("statistika/obunachi.txt");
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

$lan = json_encode([
'inline_keyboard'=>[
[["text"=>"🇺🇿O`zbek tili","callback_data"=>"0"]],
[["text"=>"🇷🇺Русский язык","callback_data"=>"1"]],
[["text"=>"❎","callback_data"=>"del"]],
]
]);


$txt = "<b>🤠 Salom, Men sizga istalgan turdagi musiqalarni  izlashda yordamlashaman.

🔎 Shunchaki qidirish kerak bo'lgan musiqa nomini yuboring...

⭐️ Afzal taraflarim:
➖ Yuqori algoritmi qidiruvi.
➖ Kengaytirilgan qidiruv.
➖ Sifatli musiqalar ombori. Remix va mikrofon yozuvlarisiz.
➖ Jo'natilayotgan audiolarning original sifati. AAC 320 Kbps.
➖ Har-bir audio Original muqova bilan yuboriladi.

❗ Agar audio avval men orqali yuklangan bo'lsa, uni bir zumda yuboraman, aks xolda yuklash 10 soniyagacha cho'zilishi mumkin.

🗄 Musiqalar bazasi: @Yangi_Builder_bot
👨🏻‍💻 Dasturchi: @$adminuser</b>


<b>$reklamauz</b>";


$txt2 = "<b> 🤠 Здравствуйте, я могу помочь вам найти любую музыку.

 /top - Самая скачиваемая музыка.
 /help - Набор всех команд.
 /rand - Случайная музыка.
 /last - Самая последняя добавленная музыка.
 /add - Руководство по загрузке музыки ботом.
 /settings - Сменить язык.

 🔎 Просто отправьте название музыки, которую хотите найти... 

 ⭐️ Мои предпочтения:
 ➖ Поисковая система с высоким алгоритмом.
 ➖ Расширенный поиск.
 ➖ Склад качественной музыки.  Без ремикса и записи с микрофона.
 ➖ Оригинальное качество передаваемого аудио.  ААС 320 Кбит/с.
 ➖ Каждое аудио отправляется с оригинальной обложкой.

 ❗ Если аудио ранее было загружено мной, я отправлю его моментально, иначе загрузка может занять до 10 секунд.

 🗄 Музыкальная база: @Yangi_Builder_bot
 👨🏻‍💻 Разработчик: @$adminuser</b>.


<b>$reklamaru</b>";


$topilmadi = "Hech narsa topilmadi. 💔";

$topilmadi2 = "Ничего не нашлось. 💔";

$txt = "<b>🤠 Salom, Men sizga istalgan turdagi musiqalarni  izlashda yordamlashaman.

🔎 Shunchaki qidirish kerak bo'lgan musiqa nomini yuboring...

⭐️ Afzal taraflarim:
➖ Yuqori algoritmi qidiruvi.
➖ Kengaytirilgan qidiruv.
➖ Sifatli musiqalar ombori. Remix va mikrofon yozuvlarisiz.
➖ Jo'natilayotgan audiolarning original sifati. AAC 320 Kbps.
➖ Har-bir audio Original muqova bilan yuboriladi.

❗ Agar audio avval men orqali yuklangan bo'lsa, uni bir zumda yuboraman, aks xolda yuklash 10 soniyagacha cho'zilishi mumkin.

🗄 Musiqalar bazasi: @vertualbotlar
👨🏻‍💻 Dasturchi: @$adminuser</b>


<b>$reklamauz</b>";


$txt2 = "<b> 🤠 Здравствуйте, я могу помочь вам найти любую музыку.

 /top - Самая скачиваемая музыка.
 /help - Набор всех команд.
 /rand - Случайная музыка.
 /last - Самая последняя добавленная музыка.
 /add - Руководство по загрузке музыки ботом.
 /settings - Сменить язык.

 🔎 Просто отправьте название музыки, которую хотите найти... 

 ⭐️ Мои предпочтения:
 ➖ Поисковая система с высоким алгоритмом.
 ➖ Расширенный поиск.
 ➖ Склад качественной музыки.  Без ремикса и записи с микрофона.
 ➖ Оригинальное качество передаваемого аудио.  ААС 320 Кбит/с.
 ➖ Каждое аудио отправляется с оригинальной обложкой.

 ❗ Если аудио ранее было загружено мной, я отправлю его моментально, иначе загрузка может занять до 10 секунд.

 🗄 Музыкальная база: @Sotiladigan_botla
 👨🏻‍💻 Разработчик: @$adminuser</b>.


<b>$reklamaru</b>";


$topilmadi = "Hech narsa topilmadi. 💔";

$topilmadi2 = "Ничего не нашлось. 💔";



$main_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
]]);

$main_menuad = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]]);

if(in_array($cid,$admin)){
$menyu = $main_menuad;
}
if(in_array($cid,$admin)){
}else{
$menyu = $main_menu;
}

if(in_array($ccid,$admin)){
$menyus = $main_menuad;
}
if(in_array($ccid,$admin)){
}else{
$menyus = $main_menu;
}


if($tx=="/start"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"$start",
'parse_mode'=>"html",
'reply_markup'=>$menyu,
]);
unlink("step/$cid.txt");
}
if(mb_stripos($text,"/start")!==false){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
$refid = explode(" ",$text);
$refid = $refid[1];
if(strlen($refid)>0 and $refid>0){
if($refid == $cid){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"$start",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
]);
}else{
$statistika = file_get_contents("statistika/obunachi.txt");
if(mb_stripos($statistika,"$cid")!==false){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"$start",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
]);
}else{
bot('SendMessage',[
'chat_id'=>$refid,
'text'=>"<b>Sizda yangi taklif mavjud!</b>",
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
'text'=>"Hisobingizga $taklifpul $pul qo'shildi!",
'parse_mode'=>'html',
]);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"$start",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
]);
unlink("step/$cid.id");
unlink("step/$cid.cid");
}}}}}





$admin1_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"⚙ Asosiy sozlamalar"]],
[['text'=>"📢 Kanallar"],['text'=>"📊 Statistika"]],
[['text'=>"📨 Xabarnoma"],['text'=>"◀️ Orqaga"]],
]]);

if($tx == "⚙ Asosiy sozlamalar" and in_array($cid,$admin)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⚙ Asosiy sozlamalar bo'limiga xush kelibsiz!</b>

<i>Nimani o'zgartiramiz?</i>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👤 Adminlar"]],
[['text'=>"🗄 Boshqaruv"]],
]])
]);
}



if($tx == "🗄 Boshqaruv" and in_array($cid,$admin)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>🗄 Boshqaruv paneliga xush kelibsiz!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu
]);
unlink("step/$cid.txt");
}

if($text == "👤 Adminlar"){
if(in_array($cid,$admin)){
if($cid == $EvilCodeUz){
bot('SendMessage',[
'chat_id'=>$EvilCodeUz,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📑 Ro'yxatni ko'rish",'callback_data'=>"list"]],
[['text'=>"➕ Qo'shish",'callback_data'=>"add"],['text'=>"🗑 O'chirish",'callback_data'=>"remove"]],
]])
]);
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📑 Ro'yxatni ko'rish",'callback_data'=>"list"]],
]])
]);
}}}

if($data == "admins"){
if($ccid == $EvilCodeUz){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);	
bot('SendMessage',[
'chat_id'=>$EvilCodeUz,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📑 Ro'yxatni ko'rish",'callback_data'=>"list"]],
[['text'=>"➕ Qo'shish",'callback_data'=>"add"],['text'=>"🗑 O'chirish",'callback_data'=>"remove"]],
]])
]);
}else{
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
[['text'=>"📑 Ro'yxatni ko'rish",'callback_data'=>"list"]],
]])
]);
}}

if($data == "list"){
$admins=file_get_contents("statistika/admins.txt");
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>📑 Botdagi adminlar ro'yxati:</b>

$admins",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"admins"]],
]])
]);
}

if($data == "add"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('SendMessage',[
'chat_id'=>$EvilCodeUz,
'text'=>"*Kerakli ID raqamni kiriting:*",
'parse_mode'=>'MarkDown',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt",'add-admin');
}

if($userstep=="add-admin" and $cid == $EvilCodeUz){
if($tx=="🗄 Boshqarish"){
unlink("step/$cid.step");
}else{
if(is_numeric($text)=="true"){
if($text != $EvilCodeUz){
file_put_contents("statistika/admins.txt","$admins\n$text");
bot('SendMessage',[
'chat_id'=>$EvilCodeUz,
'text'=>"✅ *$text* admin qilib tayinlandi!",
'parse_mode'=>'MarkDown',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
bot('SendMessage',[
'chat_id'=>$text,
'text'=>"<b>Admin qilib tayinlandingiz!</b>",
'parse_mode'=>'html',
'reply_markup'=>$main_menuad,
]);
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kerakli ID raqamni kiriting:</b>",
'parse_mode'=>'html',
]);
}}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kerakli ID raqamni kiriting:</b>",
'parse_mode'=>'html',
]);
}}}

if($data == "remove"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('SendMessage',[
'chat_id'=>$EvilCodeUz,
'text'=>"<b>Kerakli ID raqamni kiriting:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt",'remove-admin');
}

if($userstep == "remove-admin" and $cid == $EvilCodeUz){
if($tx=="🗄 Boshqarish"){
unlink("step/$cid.step");
}else{
if(is_numeric($text)=="true"){
if($text != $EvilCodeUz){
$files=file_get_contents("statistika/admins.txt");
$file = str_replace("\n".$text."","",$files);
file_put_contents("statistika/admins.txt",$file);
bot('SendMessage',[
'chat_id'=>$EvilCodeUz,
'text'=>"✅ *$text* adminlikdan olindi!",
'parse_mode'=>'MarkDown',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
bot('SendMessage',[
'chat_id'=>$text,
'text'=>"<b>Adminlikdan olindingiz!</b>",
'parse_mode'=>'html',
'reply_markup'=>$main_menu,
]);
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kerakli ID raqamni kiriting:</b>",
'parse_mode'=>'html',
]);
}}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kerakli ID raqamni kiriting:</b>",
'parse_mode'=>'html',
]);
}}}

if($data == "oddiy_xabar" and in_array($ccid,$admin)){
$odam=substr_count($statistika,"\n");
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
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
if($userstep=="oddiy"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>Xabar yuborish boshlandi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
$odam = explode("\n",$statistika);
foreach($odam as $odamlar){
$usr=bot("sendMessage",[
'chat_id'=>$odamlar,
'text'=>$text,
'parse_mode'=>'HTML'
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

if($data =="forward_xabar" and in_array($ccid,$admin)){
$odam=substr_count($statistika,"\n");
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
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
if($userstep=="forward"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>Xabar yuborish boshlandi!</b>",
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

if($tx=="📨 Xabarnoma" and in_array($cid,$admin)){
bot('sendMessage',[
'chat_id'=>$cid,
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

if($data=="kanalsoz"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔐 Majburiy obuna",'callback_data'=>"majburiy_obuna"]],
]])
]);
unlink("step/$ccid.txt");
}

if($tx == "📊 Statistika" and in_array($cid,$admin)){
$lichka=file_get_contents("statistika/obunachi.txt");
$lich=substr_count($lichka,"\n");
$load = sys_getloadavg();
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>💡 O'rtacha yuklanish:</b> <code>$load[0]</code>

👥 <b>Foydalanuvchilar: $lich ta</b>
",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔁 Yangilash",'callback_data'=>"stats"]],
]])
]);
}


if($data=="stats"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
$lichka=file_get_contents("statistika/obunachi.txt");
$lich=substr_count($lichka,"\n");
$load = sys_getloadavg();
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>💡 O'rtacha yuklanish:</b> <code>$load[0]</code>

👥 <b>Foydalanuvchilar: $lich ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔁 Yangilash",'callback_data'=>"stats"]],
]])
]);
}
if($tx == "📢 Kanallar" and in_array($cid,$admin)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin6_menu
]);
}

if($data=="majburiy_obuna"){
bot('editMessageText',[
'chat_id'=>$ccid,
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

if($data=="tolovlar"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📢 Kerakli kanalni manzilini yuboring:</b>

Namuna: @MrErgashevUz",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tolovlar");
}


if($data=="majburiy_obuna1"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📢 Kerakli kanalni manzilini yuboring:</b>

Namuna: @EvilCodeUz",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","majburiy1");
}
if($userstep == "majburiy1"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
if(stripos($text,"@")!==false){
if($kanallar == null){
file_put_contents("sozlamalar/kanal/ch.txt",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$text - kanal qo'shildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
}else{
file_put_contents("sozlamalar/kanal/ch.txt","$kanallar\n$text");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$text - kanal qo'shildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
}}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⚠️ Kanal manzili kiritishda xatolik:</b>

Masalan: @MrErgashevUz",
'parse_mode'=>'html',
]);
}}}

if($data=="majburiy_obuna2"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>🗑 Kanallar o'chirildi!</b>",
'parse_mode'=>"html",
]);
file_put_contents("sozlamalar/kanal/ch.txt", "");
}

if($data=="majburiy_obuna3"){
if($kanallar==null){
bot('editMessageText',[
'chat_id'=>$ccid,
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
'chat_id'=>$ccid,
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
'chat_id'=>$EvilCodeUz,
'text'=>"<b>👤 Yangi obunachi qo'shildi</b>",
'parse_mode'=>"html"
]);
}}

if(isset($message)){
$get = file_get_contents("statistika/obunachi.txt");
if(mb_stripos($get,$fid)==false){
file_put_contents("statistika/obunachi.txt", "$get\n$fid");
bot('sendMessage',[
'chat_id'=>$EvilCodeUz,
'text'=>"<b>👤 Yangi obunachi qo'shildi</b>",
'parse_mode'=>"html"
]);
}}

if($data=="boglanish" and joinchat($ccid) == "true"){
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
[['text'=>"❌ Ortga Qaytish",'callback_data'=>"orqa"]],
]])
]);
file_put_contents("step/$ccid.txt","murojat");
}

if($userstep=="murojat"){
if($data=="orqa"){
unlink("step/$cid.txt");
}else{
file_put_contents("step/$cid.murojat","$cid");
$murojat=file_get_contents("step/$cid.murojat");
bot('sendMessage',[
'chat_id'=>$EvilCodeUz,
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
[['text'=>"❌ Ortga Qaytish",'callback_data'=>"orqa"]],
]])
]);
file_put_contents("step/$ccid.txt","javob");
file_put_contents("step/$ccid.javob","$odam");
}

if($userstep=="javob"){
if($data=="orqa"){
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
'chat_id'=>$EvilCodeUz,
'text'=>"<b>Javob yuborildi</b>",
'parse_mode'=>"html",
]);
unlink("step/$murojat.murojat");
unlink("step/$admin.txt");
unlink("step/$admin.javob");
}}
if($data=="check"and joinchat($ccid) == "true"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>$start</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔍 Musiqa qidirish",'callback_data'=>"mp3"]],
//[['text'=>"📨 Bog'lanish",'callback_data'=>"boglanish"]],
//[['text'=>"📡 Reklama berish",'callback_data'=>"rek"],['text'=>"📑 Qo'llanma",'callback_data'=>"qollanma"]],
]
])
]);
}


$rektxt = [
    "@MarslikDev  Bizning rasmiy kanal!",
    "@MarslikDev ",
    "@MarslikDev  Telegramdagi eng mukammal botlar yaratuvchisi!",
    "📑Bu yerda sizni reklamangiz bo'lishi mumkin edi.

📨Murojaat: @MarslikDev ",
    "👑@MarslikDev < User Bot >",
    "▪️ @MarslikDev ",
];

$rek = $rektxt[array_rand($rektxt)];

$message = $update->message;
$cid = $message->chat->id;
$tugma2 = json_encode([
    'inline_keyboard'=>[    
[['text'=>"🔍 Musiqa qidirish",'callback_data'=>"mp3"]],
//[['text'=>"📨 Bog'lanish",'callback_data'=>"boglanish"]],
//[['text'=>"📡 Reklama berish",'callback_data'=>"rek"],['text'=>"📑 Qo'llanma",'callback_data'=>"qollanma"]],
]
]);    
$ortga = json_encode([
    'inline_keyboard'=>[    
[['text'=>"◀️ Orqaga",'callback_data'=>"orqa"]],
]
]); 
if($tx=="/start" and joinchat($fid)=="true"){
bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
bot('sendMessage',[
    'chat_id'=>$cid,
    'reply_markup'=>$tugma2,
    'text'=>"<b>
😍  Assalomu Aleykum  botimizga xush kelibsiz

🔍 Izlash uchun quyidagilardan birini botga jo’nating👇

🎼 Qo‘shiq yoki ijrochi nomi yuboring🔍

😎 Tugmani bosmasdan ham nomini yuboring ishlaydi</b>",
    'parse_mode'=>'html',
  ]);
}
if($data=="rek"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Assalomu aleykum 👋
    
Biznesingiz qanday rivojlantirish haqida o'ylab yuribsizmi?
Unda siz bizga aloqaga chiqing juda arzon narxlarda botimizda reklama sotib olishizngiz mumkin ⚡️
    
Barcha reklama narxlarini @MarslikDev kanalimizda ko'rishingiz mumkin ❤️</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"orqa"]],
]
])
]);
}
if($data=="qollanma"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Qo'llanma videosi tez kunda...</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"orqa"]],
]
])
]);
}

if($data == "orqa"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>👋 Salom $name botimizga xush kelibsiz!
📊 Bot buyruqlari: 
/start - Botni yangilash ♻️
/help - Qo'llanma 🍿</b>

<i>Qaysi tarmoqdan video yuklamoqchisiz:</i>",
        'parse_mode'=>"html",
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔍 Musiqa qidirish",'callback_data'=>"mp3"]],
//[['text'=>"➕ Guruhga qoʻshish",'url'=>"https://t.me/vkuzbot$bot?startgroup=true"]],
]])
]);
}

if($text == "/start" and $text == "◀️ Orqaga"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>👋 Salom $name botimizga xush kelibsiz!
📊 Bot buyruqlari: 
/start - Botni yangilash ♻️
/help - Qo'llanma 🍿</b>

<i>Qaysi tarmoqdan video yuklamoqchisiz:</i>",
        'parse_mode'=>"html",
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔍 Musiqa qidirish",'callback_data'=>"mp3"]],
]])
]);
}

if($text == "/artist"){
bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
bot('sendMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
'text'=>"<b> Qaysi qo'shiqchining qo'shiqlarini qidiryapsiz?
 </b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]
])
]);
}

if($text == "/song"){
bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
bot('sendMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
'text'=>"<b> Qaysi qo'shiqni qidiryapsiz?
 </b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]
])
]);
}

if($text == "/help"){
bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
bot('sendMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
'text'=>"<b>💾 👋🏻Qo'llanma bo'limiga xush kelibsiz
/song
 /artist
Dasturchi:@MarslikDev  </b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]
])
]);
}
if($data == "vip"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>🔽 Quyidagilardan birini tanlang:</b>

<i>$rek</i>",
        'parse_mode'=>"html",
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📑Yoshni hisoblash",'web_app'=>['url'=>"https://cl2653.clouduz.ru/EvilCodeUz/Age%20calculation/index.html"]],['text'=>"🧩 O'yinlar",'web_app'=>['url'=>"https://cl2653.clouduz.ru/EvilCodeUz/games/index.html"]]],
[['text'=>"🔑 QR kod yasash",'web_app'=>['url'=>"https://cl2653.clouduz.ru/EvilCodeUz/qr.html"]],['text'=>"🔄 Tarjimon",'web_app'=>['url'=>"https://cl2653.clouduz.ru/EvilCodeUz/translator/index.html"]]],
//[['text'=>"📞Number info",'callback_data'=>"number"]],
[['text'=>"🎵Musiqa yuklash",'callback_data'=>"musiqa"]],
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]])
]);
}

if($data == "number"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
$url = "https://cl2653.clouduz.ru/APIlar/Number.php";
$data = file_get_contents($url);
$get = json_decode($data, true);
$text=$get["text"];
$year=$get["year"];
$number=$get["number"];
bot('sendMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>🔽Nomer: $number 
📑Ma'lumot: $text 
🏞Yil: $year</b>

<i>$rek</i>",
        'parse_mode'=>"html",
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]])
]);
}

if($data == "insta"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>🔽 Quyidagilardan birini tanlang:</b>

<i>$rek</i>",
        'parse_mode'=>"html",
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📥 Instagram download",'web_app'=>['url'=>"https://cl2653.clouduz.ru/Down/index.html"]]],
[['text'=>"📥 Video yuklash",'callback_data'=>"instadown"]],
[['text'=>"📑 Profil ma'lumotlari",'callback_data'=>"instainfo"]],
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]])
]);
}
if($data == "instadown"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>🔸️ Kerakli havolani kiriting:</b>

<i>$rek</i>",
        'parse_mode'=>"html",
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]])
]);
}
if($data == "instainfo"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>🔸️ Kerakli username'ni kiriting:

Namuna: abdulbosit.alijonov</b>

<i>$rek</i>",
        'parse_mode'=>"html",
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]])
]);
}
if($data == "youtube"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>YouTubedan yuklash uchun havola yuboring</b>

<i>$rek</i>",
        'parse_mode'=>"html",
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]])
]);
}
if($data == "tiktok"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>TikTokdan yuklash uchun havola yuboring</b>

<i>$rek</i>",
        'parse_mode'=>"html",
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]])
]);
}
if($data == "likee"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>Likeedan yuklash uchun havola yuboring</b>

<i>$rek</i>",
        'parse_mode'=>"html",
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]])
]);
}
if($data == "facebook"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>Facebookdan yuklash uchun havola yuboring</b>

<i>$rek</i>",
        'parse_mode'=>"html",
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]])
]);
}
if($data == "pinterest"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>Pinterestdan yuklash uchun havola yuboring</b>

<i>$rek</i>",
        'parse_mode'=>"html",
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]])
]);
}

if($data == "mp3"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>Musiqa yuklash uchun qo'shiqni nomini yoki ijrochisini nomini yuboring</b>

<i>$rek</i>",
        'parse_mode'=>"html",
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]])
]);
}
if($data == "pinterest"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>Pinterestdan yuklash uchun havola yuboring</b>

<i>$rek</i>",
        'parse_mode'=>"html",
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]])
]);
}

if($data == "soundcloud"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>Soundclouddan yuklash uchun havola yuboring</b>

<i>$rek</i>",
        'parse_mode'=>"html",
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]])
]);
}
if($data == "twitter"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>Twitterdan yuklash uchun havola yuboring</b>

<i>$rek</i>",
        'parse_mode'=>"html",
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"orqa"]],
]])
]);
}
$sticker = "CAACAgIAAxkBAAEJ0zFkwgFZNO1JdudYkXlgM1lIa9gJnQACiSkAAoDw6EnO_gABFleF8hUvBA";
if (mb_stripos($text, "pin.it") !== false) {
    bot('deleteMessage',[
        'chat_id' => $cid,
        'message_id' => $mid,
    ]);
        bot('SendSticker', [
            'chat_id' => $cid,
            'sticker' => "$sticker",
        ]);
    $a = json_decode(file_get_contents("https://cl2653.clouduz.ru/APIlar/pinterest.php?url=$text"), true);
    $url = $a['UrlVideo'];
    if ($url) {
        bot('sendVideo', [
            'chat_id' => $cid,
            'video' => $url,
            'caption' => "<b>@$botname orqali yuklandi</b>\n\n<i>$rek</i>",
                'parse_mode' => "html",
                'reply_markup' => json_encode([
                    'inline_keyboard' => [
                        [['text' => "↗️ Guruhga qo'shish", 'url' => "https://t.me/$botname?startgroup=true"]],
                        [['text' => "🔙 Orqaga", 'callback_data' => "orqa"]],
                    ],
                ]),
            ]);
        }
    }
if (mb_stripos($text, "instagram.com") !== false) {
    bot('deleteMessage',[
        'chat_id' => $cid,
        'message_id' => $mid,
    ]);
        bot('SendSticker', [
            'chat_id' => $cid,
            'sticker' => "$sticker",
        ]);
$url=json_decode(file_get_contents("https://cl2653.clouduz.ru/APIlar/InstaDown.php?url=".$text),true);
$videou = $url["medias"][0]["url"];
$sifat = $url["medias"][0]["quality"];
$size = $url["medias"][0]["size"];
$vsize = $url["medias"][0]["formattedSize"];
        bot('sendVideo', [
            'chat_id' => $cid,
            'video' =>$videou,
            'caption' => "Sifat: $sifat
Hajm: $size
Video hajmi: $vsize

<b>@$botname orqali yuklandi</b>\n\n<i>$rek</i>",
                'parse_mode' => "html",
                'reply_markup' => json_encode([
                    'inline_keyboard' => [
                        [['text' => "↗️ Guruhga qo'shish", 'url' => "https://t.me/$botname?startgroup=true"]],
                        [['text' => "🔙 Orqaga", 'callback_data' => "orqa"]],
                    ],
                ]),
            ]);
        }
if(mb_stripos($text,"tiktok.com")!==false){
$wait=bot('sendMessage',[
	'chat_id'=>$cid,
	'text'=>"⏳",
'reply_to_message_id'=>$mid,
])->result->message_id;
$get=json_decode(file_get_contents("https://cl2653.clouduz.ru/APIlar/tiktok.php?url=".$text),true);
$videou=$get["play_url"];
$soz=$get["desc"];
$titl=$get['title'];
bot('sendvideo',[
'chat_id'=>$cid,
'video'=>$videou,
'caption'=>" <b>$soz

📥$down</b>",
'parse_mode'=>"html",
'reply_to_message_id'=>$mid,
'disable_web_page_preview'=>true,
]);
$mp3=$get["a"];
bot('sendaudio',[
'chat_id'=>$cid,
'audio'=>$mp3,
'caption'=>" <b>$text 

📥$botname</b>",
'parse_mode'=>"html",
'reply_to_message_id'=>$mid,
'disable_web_page_preview'=>true,
]);
bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$wait]);
}



$insta = json_decode(file_get_contents("https://cl2653.clouduz.ru/APIlar/Insta.php?user=$text"));
$id = $insta->result->id; 
$username = $insta->result->username; 
$is_private = $insta->result->is_private; 
$profile_pic_url = $insta->result->profile_pic_url; 
$biography = $insta->result->biography; 
$full_name = $insta->result->full_name; 
$edge_owner_to_timeline_media_count = $insta->result->edge_owner_to_timeline_media->count; 
$edge_followed_by_count = $insta->result->edge_followed_by->count; 
$edge_follow_count = $insta->result->edge_follow->count; 
$profile_pic_url_signature_expires = $insta->result->profile_pic_url_signature->expires; 
$profile_pic_url_signature_signature = $insta->result->profile_pic_url_signature->signature; 
if($text != "/start" and !$data) {
	if($insta) {
		
		if($is_private == null) {
			$priv = "umumiy hisob" ;
			} else {
				$priv = "shaxsiy hisob";
				} 
		bot('sendphoto',[
'chat_id'=>$cid,
'photo'=>$profile_pic_url,
'caption'=>"*
✅ $text foydalanuvchi ma'lumotlari!

 *
 <i>Hisob idsi: $id
 Hisob nomi: $full_name
 Hisob usernamesi: $username
Tarjimai holi: $biography</i>
 Quyidagilar: *$edge_follow_count *
 Obunachilar soni: *$edge_followed_by_count*
 Hisob holati: *$priv*

" , 
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"↗️ Ulashish","switch_inline_query"=>"$text"]]
                        [['text' => "↗️ Guruhga qo'shish", 'url' => "https://t.me/$botname?startgroup=true"]],
                        [['text' => "🔙 Orqaga", 'callback_data' => "orqa"]],
      ]
    ])
]);
		
}
}

$inline = $update->inline_query->query;

$insta = json_decode(file_get_contents("https://cl2653.clouduz.ru/APIlar/Insta.php?user=$inline"));
$id = $insta->result->id; 
$username = $insta->result->username; 
$is_private = $insta->result->is_private; 
$profile_pic_url = $insta->result->profile_pic_url; 
$biography = $insta->result->biography; 
$full_name = $insta->result->full_name; 
$edge_owner_to_timeline_media_count = $insta->result->edge_owner_to_timeline_media->count; 
$edge_followed_by_count = $insta->result->edge_followed_by->count; 
$edge_follow_count = $insta->result->edge_follow->count; 
$profile_pic_url_signature_expires = $insta->result->profile_pic_url_signature->expires; 
$profile_pic_url_signature_signature = $insta->result->profile_pic_url_signature->signature; 
if($inline) {
	if($insta) {
		
		if($is_private == null) {
			$priv = "umumiy hisob" ;
			} else {
				$priv = "shaxsiy hisob";
				} 
				
	bot('answerInlineQuery', [
'inline_query_id' => $update->inline_query->id,
'results'=>json_encode([[
'type' =>'article',
'id'=>base64_encode(rand(5, 555)),
'title'=>"Ma'lumot yuborish uchun bosing ( $inline) ™️",
'input_message_content'=>['parse_mode' => 'MarkDown', 'disable_web_page_preview'=> true,
'message_text' =>"
*
✅ $text foydalanuvchi ma'lumotlari!

 *
 Hisob idsi: `$id`
 Hisob nomi: `$full_name`
 Hisob usernamesi: `$username`
Tarjimai holi: `$biography`
 Quyidagilar: *$edge_follow_count *
 Obunachilar soni: *$edge_followed_by_count*
 Hisob holati: *$priv*
"],
'reply_markup' => [
'inline_keyboard' => [
[['text'=>"↗️ Ulashish","switch_inline_query"=>"$inline"]]
]]
]])
]);
        
} else {
	bot('answerInlineQuery', [
'inline_query_id' => $update->inline_query->id,
'results'=>json_encode([[
'type' =>'article',
'id'=>base64_encode(rand(5, 555)),
'title'=>"Foydalanuvchiga ishonchingiz komilmi?",
'input_message_content'=>['parse_mode' => 'MarkDown', 'disable_web_page_preview'=> true,
'message_text' =>"
*
Iltimos, foydalanuvchi nomingizni tekshiring!
*

"],
'reply_markup' => [
'inline_keyboard' => [
[['text'=>"Bu yerni bosing va foydalanuvchini uning ma'lumotlarini ko'rish uchun qo'ying","switch_inline_query"=>"Bu erda foydalanuvchini qo'ying"]]
]]
]])
]);
} 
}

//@UzFineSaveBot kodi!
//Manba: @EvilCodeUz 
//Dasturchi: @EvilCoderBoy


$sticker = "CAACAgIAAxkBAAEJ0zFkwgFZNO1JdudYkXlgM1lIa9gJnQACiSkAAoDw6EnO_gABFleF8hUvBA";
if(mb_stripos($text,"instagram.com/")!==false){
$json=json_decode(file_get_contents("https://api.msxost.uz/instagram/?key=65c4a60935bb165c4a60935bb2&url=".$text),true);
$video = $json['video'];
bot('SendSticker', [
            'chat_id' => $cid,
            'sticker' => "$sticker",
 'reply_to_message_id'=>$mid,
]);
sleep(3);
bot('deletemessage',[
'chat_id'=>$cid, 
'message_id'=>$mid+1,
]);
bot('sendVideo',[
'chat_id'=>$cid, 
'video'=>$video,
'caption'=>"$title\n$botname orqali vidio Hd variantda yuklab olindi🥷",
]); 
exit;
}

if(mb_stripos($text,"likee")!==false){
$json=json_decode(file_get_contents("https://api.msxost.uz/likee/?key=65c4a531debee65c4a531debf0&url=".$text),true);
$video = $json['video'];
bot('SendSticker', [
            'chat_id' => $cid,
            'sticker' => "$sticker",
 'reply_to_message_id'=>$mid,
]);
sleep(3);
bot('deletemessage',[
'chat_id'=>$cid, 
'message_id'=>$mid+1,
]);
bot('sendVideo',[
'chat_id'=>$cid, 
'video'=>$video,
'caption'=>"$title\n@$botname orqali yuklab olindi",
]); 
exit;
}


if(isset($message->text)){ 
if(joinchat($cid)=="true"){ 
$m=bot('sendmessage',[ 
'chat_id'=>$cid, 
'text'=>"🚀", 
'parse_mode'=>html, 
'reply_to_message_id'=>$message->message_id 
])->result->message_id; 
$t = str_replace(" ",'+',$text); 
$json = json_decode(file_get_contents("https://api.msxost.uz/shazam-vkm/?key=65c4a60935bb165c4a60935bb2&text=".$t."&offset=0&num=20"),true); 
$ol = $json['results']; 
if(isset($ol)){  
foreach($ol as $oll=>$oldi){  
$i++; 
$url = $oldi['url']; 
$img = $oldi['img']; 
$artist = $oldi['title']; 
$name = $oldi['name']; 
$s[$cid][$i]['url']=$url; $s[$cid][$i]['artist']=$artist; 
$s[$cid][$i]['name']=$name; $s[$cid]['text']=$txt; 
file_put_contents("step/$cid.music.json",json_encode($s)); 
$tex .= "<b>$i.</b> $name - $artist\n"; 
$key[]=["text"=>"$i","callback_data"=>"music=$i"]; 
} 
$keyboard2 = array_chunk($key, 5); 
$list = json_encode(['inline_keyboard'=>$keyboard2]); 
bot('editmessagetext',[ 
'chat_id'=>$cid, 
'message_id'=>$m, 
'chat_id'=>$cid, 
'text'=>"🔎 Qidiruv: <b>$text</b>\n\n$tex", 
'parse_mode'=>'html', 
'reply_markup'=>$list 
]); 
}else{ 
bot('editmessagetext',[ 
'chat_id'=>$cid, 
'message_id'=>$m, 
'text'=>"<b>😔 Afsuski hech narsa topilmadi!</b>", 
'parse_mode'=>'html','reply_to_message_id' => $message->message_id 
]); 
}} 
} 
 
if(mb_stripos($data, "music=")!==false){ 
$i = explode("=",$data)[1]; 
$stepj = json_decode(file_get_contents("step/$cid2.music.json"),true); 
$url = $stepj[$cid2][$i]['url'];  
$artist = $stepj[$cid2][$i]['artist']; 
$name = $stepj[$cid2][$i]['name']; 
$music = file_get_contents($url); 
bot('sendAudio',[ 
'chat_id'=>$cid2, 
'audio'=>new CURLFile($url), 
'performer'=>$artist, 
'title'=>$name, 
'caption'=>"$artist - $name 
 
<b>@VKUZBOT$bot - orqali yuklab olindi!</b>", 
'parse_mode'=>html, 
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[ 
[['text'=>"➕ Guruhga qoʻshish",'url'=>"https://t.me/vkuzbot$vkuzbotbot?startgroup=true"]], 
]]) 
]); 
} 
 
if($soat=="00:00"){ 
deleteFolder("step"); 
} 

if(isset($message->text)){ 
if(joinchat($cid)=="true"){ 
$m=bot('sendmessage',[ 
'chat_id'=>$cid, 
'text'=>"", 
'parse_mode'=>html, 
'reply_to_message_id'=>$message->message_id 
])->result->message_id; 
$t = str_replace(" ",'+',$text); 
$json = json_decode(file_get_contents("https://api.msxost.uz/shazam-vkm/?key=65c53af38470f65c53af384710&text=".$t."&offset=0&num=15"),true); 
$ol = $json['results']; 
if(isset($ol)){  
foreach($ol as $oll=>$oldi){  
$i++; 
$url = $oldi['url']; 
$img = $oldi['img']; 
$artist = $oldi['title']; 
$name = $oldi['name']; 
$s[$cid][$i]['url']=$url; $s[$cid][$i]['artist']=$artist; 
$s[$cid][$i]['name']=$name; $s[$cid]['text']=$txt; 
file_put_contents("step/$cid.music.json",json_encode($s)); 
$tex .= "<b>$i.</b> $name - $artist\n"; 
$key[]=["text"=>"$i","callback_data"=>"music=$i"]; 
} 
$keyboard2 = array_chunk($key, 5); 
$list = json_encode(['inline_keyboard'=>$keyboard2]); 
bot('editmessagetext',[ 
'chat_id'=>$cid, 
'message_id'=>$m, 
'chat_id'=>$cid, 
'text'=>"🔎 Qidiruv: <b>$text</b>\n\n$tex", 
'parse_mode'=>'html', 
'reply_markup'=>$list 
]); 
}else{ 
bot('editmessagetext',[ 
'chat_id'=>$cid, 
'message_id'=>$m, 
'text'=>"<b>😔 Afsuski hech narsa topilmadi!</b>", 
'parse_mode'=>'html','reply_to_message_id' => $message->message_id 
]); 
}} 
} 
 
if(mb_stripos($data, "music=")!==false){ 
$i = explode("=",$data)[1]; 
$stepj = json_decode(file_get_contents("step/$cid2.music.json"),true); 
$url = $stepj[$cid2][$i]['url'];  
$artist = $stepj[$cid2][$i]['artist']; 
$name = $stepj[$cid2][$i]['name']; 
$music = file_get_contents($url); 
bot('sendAudio',[ 
'chat_id'=>$cid2, 
'audio'=>new CURLFile($url), 
'performer'=>$artist, 
'title'=>$name, 
'caption'=>"$artist - $name 
 
<b>@$bot - orqali yuklab olindi!</b>", 
'parse_mode'=>html, 
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[ 
[['text'=>"➕ Guruhga qoʻshish",'url'=>"https://t.me/$bot?startgroup=true"]], 
]]) 
]); 
} 
 
if($soat=="00:00"){ 
deleteFolder("step"); 
} 
define("DB_SERVER", "localhost"); // Tegilmaydi
define("DB_USERNAME", "ytseen_musiqa"); // Mysql baza nomi
define("DB_PASSWORD", "akobirshox"); // Mysql baza paroli
define("DB_NAME", "ytseen_musiqa"); // Mysql baza nomi

$connect = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
mysqli_set_charset($connect, "utf8mb4");
if($connect){
    echo "Ulandi";
}






$update = json_decode(file_get_contents('php://input'));
$data = $update->callback_query->data;
$cid2 = $update->callback_query->message->chat->id;
$mid2 = $update->callback_query->message->message_id;
$post = $update->channel_post;
$type2 = $update->channel_post->chat->type;
$fid2 = $update->callback_query->message->from->id;
$call = $update->callback_query;
$qid = $call->id;
$xabar = $update->message;
$xabar_id = $xabar->message_id;
$chat_id = $xabar->chat->id;
$cid = $xabar->chat->id;
$mid = $xabar->message_id;
$text = $xabar->text;
$name = $message->from->first_name;
$step = file_get_contents("step/$cid.txt");
mkdir("step");
$res = mysqli_query($connect, "SELECT * FROM users");
$us = mysqli_num_rows($res);

$resu=mysqli_query($connect,"SELECT*FROM davlat WHERE davlat='uz'");
$uzu=mysqli_num_rows($resu);

$resr=mysqli_query($connect,"SELECT*FROM davlat WHERE davlat='ru'");
$ruu=mysqli_num_rows($resr);

$rese=mysqli_query($connect,"SELECT*FROM davlat WHERE davlat='eng'");
$eu=mysqli_num_rows($rese);


//$mp3 = $post->audio;
if(!empty($post->audio)){
	$mp3 = true;
			$doc_id = $post->message_id;
            $doc_f = $post->audio->title." - ".$post->audio->performer;
            $doc_s = $post->audio->file_size;
}

$fid = $xabar->from->id;
$fname = $xabar->from->first_name;
$fuser = $xabar->from->username;
$sana = date('d.m.Y');
$soat = date('H:i:s');
$call = $update->callback_query;
$qid = $call->id;
$type = $xabar->chat->type;
$botname = "@VKUZBot";
$k1 = json_encode([
'inline_keyboard'=>[
[["text"=>"❤️","callback_data"=>"my"],["text"=>"❌","callback_data"=>"del"],["text"=>"💔","callback_data"=>"my1"]],
]
]);

$reklamauz = "<i>🔥Reklama: @MarslikDev</i>";
$reklamaru = "<i>🔥Реклама: SmartXost.Ru - Надёжный хостинг</i>";

if($text=="/top" or $text=="/top$botname"){
$result7 = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid'");
$row7 = mysqli_fetch_assoc($result7);
$lang = $row7['lang'];
$res = mysqli_query($connect,"SELECT * FROM `data`ORDER BY top DESC LIMIT 10");
while($a = mysqli_fetch_assoc($res)){
$vid = $a['doc_id'];
$f = $a['name'];
$size = $a['size'];
$id = $a['id'];
$k .= "$f-<i>$size</i>\n";
$u .= "$id\n";
}
$g = substr_count($k,"\n");
$g = $g - 1;
for ($i=0; $i <=$g; $i++){
$ii = $i + 1;
$a = explode("\n",$k);
$a1 = explode("\n",$u);
$b .="$ii. $a[$i]\n";
$b1 .="$a1[$i]\n";
}

$b1 = "".$b1."del";

$knopka = explode("\n",$b1);
$so = explode("\n",$so);
$f = count($knopka);
for($s=0;$s<$f;$s++){
$ss = $s + 1;
if($s==10){
$ss = "❎";
}
$uz[]=["text"=>"$ss","callback_data"=>"mp3_$knopka[$s]"];
}
$key=array_chunk($uz, 5);

$keyboard=json_encode([
'inline_keyboard'=>$key,
]);

if($lang == "0"){
bot('sendMessage',[
  'chat_id'=>$cid,
  'text'=>"<b>Top 10:</b>

$b

$reklamauz",
'reply_markup'=>$keyboard,
 'parse_mode'=>'html',
 'disable_web_page_preview'=>true,
        ]);
exit();
}elseif($lang == "1"){
	bot('sendMessage',[
  'chat_id'=>$cid,
  'text'=>"<b>Вершина 10:</b>

$b

$reklamaru",
'reply_markup'=>$keyboard,
 'parse_mode'=>'html',
 'disable_web_page_preview'=>true,
        ]);
exit();
}}

if($text=="/start"){
$fine=array(['type'=>'emoji',
'emoji'=>"❤️"]);
bot('SetMessageReaction', [
'chat_id'=>$cid,
'message_id'=>$mid,
'reaction'=>json_encode($fine)
]);
}


if($text=="/speed" or $text == "/speed$botname"){
$start_time = round(microtime(true) * 1000);
      $send=  bot('sendmessage', [
                'chat_id' => $cid,
                'text' =>"Loading...",
            ])->result->message_id;

                    $end_time = round(microtime(true) * 1000);
                    $time_taken = $end_time - $start_time;
                    bot('editMessagetext',[
                        "chat_id" => $cid,
                        "message_id" => $send,
                        "text" => "Bot Tezligi: " . $time_taken .  "Ms",
]);
}
if($text=="/tezlik" or $text == "/tezlik$botname"){
$start_time = round(microtime(true) * 1000);
      $send=  bot('sendmessage', [
                'chat_id' => $cid,
                'text' =>"Loading...",
            ])->result->message_id;

                    $end_time = round(microtime(true) * 1000);
                    $time_taken = $end_time - $start_time;
                    bot('editMessagetext',[
                        "chat_id" => $cid,
                        "message_id" => $send,
                        "text" => "Bot Tezligi: " . $time_taken .  "Ms",
]);
}


$lan = json_encode([
'inline_keyboard'=>[
[["text"=>"🇺🇿 O`zbek tili ✅ ","callback_data"=>"0"]],
[["text"=>"🇷🇺 Русский язык","callback_data"=>"1"]],
[["text"=>"❌","callback_data"=>"del"]],
]
]);

$lan1 = json_encode([
'inline_keyboard'=>[
[["text"=>"🇺🇿 O`zbek tili","callback_data"=>"0"]],
[["text"=>"🇷🇺 Русский язык ✅ ","callback_data"=>"1"]],
[["text"=>"❌","callback_data"=>"del"]],
]
]);

$txt = "<b></b>";


$txt2 = "<b>Просто отправьте мне имя артиста и/или название композиции, и я найду эту композицию!
/song — поиск по композициям
/artist — поиск по исполнителям
/setlang — изменить язык</b>";


$topilmadi = "";

$topilmadi2 = "Ничего не нашлось 😔";


if(mb_stripos($text,"/start") !== false){ 
$result = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid'");
$row = mysqli_fetch_assoc($result);
$lang = $row['lang'];
if($row){
if($lang=="0"){
bot('sendmessage',[
        'chat_id'=>$cid,
        'text'=>$txt,
        'parse_mode'=>'html',
]);
file_put_contents("step/$cid.txt",'music');
exit();
}elseif($lang=="1"){
bot('sendmessage',[
        'chat_id'=>$cid,
        'text'=>$txt2,
        'parse_mode'=>'html',
]);
file_put_contents("step/$cid.txt",'music');
exit();
}
}else{
mysqli_query($connect, "INSERT INTO users(`user_id`,`reg`) VALUES ('$cid','$sana--$soat')");
$result = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid'");
$row = mysqli_fetch_assoc($result);
$lang = $row['lang'];
if($lang=="0"){
bot('sendmessage',[
        'chat_id'=>$cid,
        'text'=>$txt,
        'parse_mode'=>'html',
]);
file_put_contents("step/$cid.txt",'music');
exit();
}elseif($lang=="1"){
bot('sendmessage',[
        'chat_id'=>$cid,
        'text'=>$txt2,
        'parse_mode'=>'html',
]);
file_put_contents("step/$cid.txt",'music');
exit();
}
}
}

define("DB_SERVER", "localhost"); // Tegilmaydi
define("DB_USERNAME", "ytseen_musiqa"); // Mysql baza nomi
define("DB_PASSWORD", "akobirshox"); // Mysql baza paroli
define("DB_NAME", "ytseen_musiqa"); // Mysql baza nomi

$connect = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
mysqli_set_charset($connect, "utf8mb4");
if($connect){
    echo "Ulandi";
}

if($data=="Musiqayuklash" or $text == "/song$botname"){
$result = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid'");
$row = mysqli_fetch_assoc($result);
$lang = $row['lang'];
if($lang=="0"){
	bot('sendmessage',[
	'chat_id'=>$cid,
	'text'=>"Qaysi qo'shiqni qidiryapsiz?",
	"reply_to_message_id"=>$mid,
"disable_web_page_preview"=>true,
	'parse_mode'=>"html",
]);file_put_contents("step/$cid.txt",'music');
exit();
}elseif($lang == "1"){
	bot('sendmessage',[
	'chat_id'=>$cid,
	'text'=>"Какую композицию ищете?",
	"reply_to_message_id"=>$mid,
"disable_web_page_preview"=>true,
	'parse_mode'=>"html",
]);file_put_contents("step/$cid.txt",'music');
exit();
}
}

if($text=="/artist" or $text == "/artist$botname"){
$result = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid'");
$row = mysqli_fetch_assoc($result);
$lang = $row['lang'];
if($lang=="0"){
	bot('sendmessage',[
	'chat_id'=>$cid,
	'text'=>"Qaysi qo'shiqchining qo'shiqlarini qidiryapsiz?",
	"reply_to_message_id"=>$mid,
"disable_web_page_preview"=>true,
	'parse_mode'=>"html",
]);file_put_contents("step/$cid.txt",'music');
exit();
}elseif($lang == "1"){
	bot('sendmessage',[
	'chat_id'=>$cid,
	'text'=>"Какого исполнителя ищете?",
	"reply_to_message_id"=>$mid,
"disable_web_page_preview"=>true,
	'parse_mode'=>"html",
]);file_put_contents("step/$cid.txt",'music');
exit();
}
}



//Delete

if($data == "del"){
	bot ('answerCallbackQuery', [
	'cache_time'=>0,
    'callback_query_id'=> $qid,
    'show_alert'=>false,
]);
	bot('deletemessage',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
]);
}


$buyruquz = "<b><u></u>
<i>
</i></b>";

$buyruqru = "<b><u>🔊 Команды!!</u>
<i>
Просто отправьте мне имя артиста и/или название композиции, и я найду эту композицию!
/song — поиск по композициям
/artist — поиск по исполнителям
/setlang — изменить язык
</i> </b>";


if((mb_stripos($text, "help") !== false) or (mb_stripos($text, "/help") !== false)){
$result = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid'");
$row = mysqli_fetch_assoc($result);
$lang = $row['lang'];
if($lang=="0"){
	bot('sendmessage',[
	'chat_id'=>$cid,
	'text'=>$buyruquz,
	'parse_mode'=>"html",
]);file_put_contents("step/$cid.txt",'music');
exit();
}elseif($lang == "1"){
	bot('sendmessage',[
	'chat_id'=>$cid,
	'text'=>$buyruqru,
	'parse_mode'=>"html",
]);file_put_contents("step/$cid.txt",'music');
exit();
}
}



if($data=="my"){
$result = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid2'");
$row = mysqli_fetch_assoc($result);
$lang = $row['lang'];
if($lang=="0"){
bot ('answerCallbackQuery', [
'callback_query_id'=> $qid,
'text'=>"💖 Bu sizga yoqti ",
'show_alert'=>false,
]);
exit();
}elseif($lang=="1"){
bot ('answerCallbackQuery', [
'callback_query_id'=> $qid,
'text'=>"💖 Тебе понравилось",
'show_alert'=>false,
]);
exit();
}
}

if($data=="my1"){
$result = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid2'");
$row = mysqli_fetch_assoc($result);
$lang = $row['lang'];
if($lang=="0"){
bot ('answerCallbackQuery', [
'callback_query_id'=> $qid,
'text'=>"😐 Bu sizga yoqmadi",
'show_alert'=>false,
]);
exit();
}elseif($lang=="1"){
bot ('answerCallbackQuery', [
'callback_query_id'=> $qid,
'text'=>"😐 Тебе это не понравилось",
'show_alert'=>false,
]);
exit();
}
}





$size = fsize($doc_s);
function fsize($size,$round=2)
{
$sizes=array(' Bytes',' Kb',' Mb',' Gb',' Tb');
$total=count($sizes)-1;
for($i=0;$size>1024 && $i<$total;$i++){
$size/=1024;
}
return round($size,$round).$sizes[$i];
}

if(($mp3) and $type2=="channel"){
$doc_f = str_replace(["[","]","'"],["(",")","ʻ"],$doc_f);
if($mp3){
$result = mysqli_query($connect,"SELECT * FROM `data` WHERE `name` = '$doc_f'");
$row = mysqli_fetch_assoc($result);
}//@Xusan98
if($row){

bot('sendMessage',[
  'chat_id'=>$adminn,
  'text'=>"<b>Ushbu $doc_f fayl bazada mavjud
Iltimos boshqa fayl yuboring yoki fayl nomiga qo`shimchalar qo`shing !</b>

$reklamauz",
 'parse_mode'=>'html',
  'disable_web_page_preview'=>true,
        ]);
exit();

}else{
if($mp3){
$a = mysqli_query($connect, "INSERT INTO data (`name`,`doc_id`,`size`,`creator`) VALUES ('$doc_f','$doc_id','$size','Xusan')");
$eror = mysqli_error($connect);
}
if($a){
bot('sendMessage',[
  'chat_id'=>$adminn,
  'text'=>"✅ Fayl yuklandi !
$doc_f - $size

$reklamauz",
 'parse_mode'=>'html',
  'disable_web_page_preview'=>true,
        ]);
exit();
}else{
bot('sendMessage',[
  'chat_id'=>$adminn,
  'text'=>"<b>Baza bilan aloqa yo`q</b>

$eror",
 'parse_mode'=>'html',
        ]);
exit();
}
}
}



if($text=="/st" or $text=="/stat$botname" and $cid==$admin){
$res = mysqli_query($connect, "SELECT * FROM `users`");
$stat = mysqli_num_rows($res);
$res2 = mysqli_query($connect, "SELECT * FROM `data`");
$stat2 = mysqli_num_rows($res2);
$res3 = mysqli_query($connect, "SELECT * FROM `data3`");
$stat3 = mysqli_num_rows($res3);
$result7 = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid'");
$row7 = mysqli_fetch_assoc($result7);
$lang = $row7['lang'];
if($lang=="0"){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"📊<b>┌ STATISTIKA
👥├ A`zolar: <code>$stat</code>
🎧└ Yuklangan musiqa soni: <code>$stat2</code></b>
$uzu
$reklamauz",
'parse_mode'=>'html',
'reply_markup'=> json_encode([
'inline_keyboard'=>[
[['text'=>"🔹Yangilash",'callback_data'=>"stat"]],
]
]),
]);
exit();
}elseif($lang=="1"){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"📊<b>┌ СТАТИСТИКА
👥├ Члены: <code>$stat</code>
🎧└ Кол-во скачанной музыки: <code>$stat2</code></b>

$reklamaru",
'parse_mode'=>'html',
'reply_markup'=> json_encode([
'inline_keyboard'=>[
[['text'=>"🔹Обновлять",'callback_data'=>"stat"]],
]
]),
]);
exit();
}
}


if($data == "stat"){
$res = mysqli_query($connect, "SELECT * FROM `users`");
$stat = mysqli_num_rows($res);
$res2 = mysqli_query($connect, "SELECT * FROM `data`");
$stat2 = mysqli_num_rows($res2);
$res3 = mysqli_query($connect, "SELECT * FROM `data3`");
$stat3 = mysqli_num_rows($res3);
$result7 = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid2'");
$row7 = mysqli_fetch_assoc($result7);
$lang = $row7['lang'];
if($lang=="0"){
	bot('answerCallbackQuery',[
    'cache_time'=>0,
    'callback_query_id'=>$qid,
    'text'=>"Statistika Yangilandi ✅",
    'show_alert'=>false,
]);
	bot('editmessagetext',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>"📊<b>┌ STATISTIKA
👥├ A`zolar: <code>$stat</code>
🎧└ Yuklangan musiqa soni: <code>$stat2</code></b>

$reklamauz",
'parse_mode'=>'html',
'reply_markup'=> json_encode([
'inline_keyboard'=>[
[['text'=>"🔹Yangilash",'callback_data'=>"stat"]],
]
]),
]);
exit();
}elseif($lang=="1"){
	bot('answerCallbackQuery',[
    'cache_time'=>0,
    'callback_query_id'=>$qid,
    'text'=>"Статистика обновлена ✅",
    'show_alert'=>false,
]);
bot('editmessagetext',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>"📊<b>┌ СТАТИСТИКА
👥├ Члены: <code>$stat</code>
🎧└ Кол-во скачанной музыки: <code>$stat2</code></b>

$reklamaru",
'parse_mode'=>'html',
'reply_markup'=> json_encode([
'inline_keyboard'=>[
[['text'=>"🔹Обновлять",'callback_data'=>"stat"]],
]
]),
]);
exit();
}
}
	
	
	
if($text=="/setlang"  or $text=="/setlang@SuylaBot"){
$result7 = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid'");
$row7 = mysqli_fetch_assoc($result7);
$lang = $row7['lang'];
if($lang=="0"){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Tilni tanlang </b>\n\n— <i>🇺🇿 O`zbek tili ✅ </i>",
'parse_mode'=>'html',
'reply_markup'=>$lan,
]);file_put_contents("step/$cid.txt",'music');
exit();
}elseif($lang=="1"){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Выберите новый язык :</b>\n\n — <i>🇷🇺 Русский язык ✅ </i>",
'parse_mode'=>'html',
'reply_markup'=>$lan1,
]);file_put_contents("step/$cid.txt",'music');
exit();
}
}


if($data=="0" or $data=="1"){
mysqli_query($connect,"UPDATE users SET  lang = '$data' WHERE user_id = '$cid2'");
$str = str_replace(["0","1"],["<b>Hozirgi til </b>\n\n— <i>🇺🇿 O`zbek tili ✅ </i>","<b>Текущий язык</b>\n\n — <i>🇷🇺 Русский язык ✅</i>"],$data);
$result7 = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid2'");$row7 = mysqli_fetch_assoc($result7);
$lang = $row7['lang'];
if($lang == "0"){
    bot('answerCallbackQuery',[
    'cache_time'=>0,
    'callback_query_id'=>$qid,
    'text'=>"Til yangilandi ✅",
    'show_alert'=>false,
]);
bot('editmessagetext',[
    'chat_id'=>$cid2,
    'message_id'=>$mid2,
    'text'=>"$str",
    'parse_mode'=>"html",
    'reply_markup'=>$lan,
]);file_put_contents("step/$cid2.txt",'music');
exit();
}
if($lang == "1"){
   bot('answerCallbackQuery',[
    'cache_time'=>0,
    'callback_query_id'=>$qid,
    'text'=>"Язык обновлен ✅",
    'show_alert'=>false,
]);
    bot('editmessagetext',[
    'chat_id'=>$cid2,
    'message_id'=>$mid2,
    'text'=>"$str",
    'parse_mode'=>"html",
    'reply_markup'=>$lan1,
]);file_put_contents("step/$cid2.txt",'music');
exit();
}
}



if((mb_stripos($text,"/del=")!==false) and (in_array($cid,$admin))){
$e = explode("/del=",$text);
$e = $e[1];
$r = mysqli_query($connect,"DELETE FROM `data` WHERE `name` = '$e'");
if($r){//@Xusan98
bot('sendMessage',[
  'chat_id'=>$cid,
  'text'=>"🗑<b>O`chirildi</b>
$e",
 'parse_mode'=>'html',
        ]);
exit();
}else{
bot('sendMessage',[
  'chat_id'=>$cid,
  'text'=>"<b>Fayl topilmadi baza bilan aloqa yo`q</b>
$e",
 'parse_mode'=>'html',
        ]);
exit();
}
exit();
}




if($type=="private" and $step == 'music'){
if($text and $text!=="/panel" and $text!=="/tezlik"){
$p = $text;
$result7 = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid'");
$row7 = mysqli_fetch_assoc($result7);
$lang = $row7['lang'];
$son = mb_strlen($p);
if($son>1){
$res = mysqli_query($connect,"SELECT * FROM `data` WHERE `name`  LIKE '%$p%' OR `creator` LIKE '%$p%'");
if(mysqli_fetch_assoc($res)){
$stat = mysqli_num_rows($res);
$res = mysqli_query($connect,"SELECT * FROM `data` WHERE `name`  LIKE '%$p%' OR `creator` LIKE '%$p%' LIMIT 0,10"); //@Xusan98
while($a = mysqli_fetch_assoc($res)){
$vid = $a['doc_id'];
$f = $a['name'];
$size = $a['size'];
$id = $a['id'];
$k .= "$f-<i>$size</i>\n";
$u .= "$id\n";
}
$g = substr_count($k,"\n");
$g = $g - 1;
for ($i=0; $i <=$g; $i++){
$ii = $i + 1;
$a = explode("\n",$k);
$a1 = explode("\n",$u);
$b .="$ii. $a[$i]\n";
$b1 .="$a1[$i]\n";
$so .= "$ii\n";
}
$r = substr_count($b,"\n");

$so = "".$so."⬅️\n❌\n➡️\n";
$b1 = "".$b1."back_0\ndel\ngo_0_".$p."_1_".$stat."\n";

$knopka = explode("\n",$b1);
$so = explode("\n",$so);
$f = count($knopka);
$f = $f - 1;
for($s=0;$s<$f;$s++){
$uz[]=["text"=>"$so[$s]","callback_data"=>"mp3_$knopka[$s]"];
}
$key=array_chunk($uz, 5);

$keyboard=json_encode([
'inline_keyboard'=>$key,
]);
if($lang=="0"){
bot('sendMessage',[
  'chat_id'=>$cid,
  'text'=>"<b>$text\n<u>Natijalar: 1-$r из $stat</u></b>

<code> <i>$b</i> </code>",
'reply_markup'=>$keyboard,
 'parse_mode'=>'html',
  'disable_web_page_preview'=>true,
        ]);
exit();
}elseif($lang=="1"){
bot('sendMessage',[
  'chat_id'=>$cid,
  'text'=>"<b>$text\n<u>Резултаты: 1-$r из $stat</u></b>

<code> <i>$b</i> </code>",
'reply_markup'=>$keyboard,
 'parse_mode'=>'html',
  'disable_web_page_preview'=>true,
        ]);
exit();
}
}else{

if($lang=="0"){
bot('sendMessage',[
  'chat_id'=>$cid,
  'text'=>"*$topilmadi*",
  'parse_mode'=>"markdown",
  'reply_markup'=> json_encode([
  'inline_keyboard'=>[
[['text'=>"❌",'callback_data'=>"del"]],
]
]),
]);
}elseif($lang=="1"){
bot('sendMessage',[
  'chat_id'=>$cid,
  'text'=>"*$topilmadi2*",
  'parse_mode'=>"markdown",
  'reply_markup'=> json_encode([
  'inline_keyboard'=>[
[['text'=>"❌",'callback_data'=>"del"]],
]
]),
]);
}

exit();
}
}else{
if($lang=="0"){
bot('sendmessage',[
  'chat_id'=>$cid,
  'text'=>"<i>Matn kamida 2 ta belgidan iborat bo`lsin</i>!",
 'parse_mode'=>'html',
        ]);
exit();
}elseif($lang=="1"){
bot('sendmessage',[
  'chat_id'=>$cid,
  'text'=>"<i>Убедитесь, что текст содержит не менее 2 символов</i>!",
 'parse_mode'=>'html',
        ]);
exit();
}
}
}
exit();
}



if($data=="mp3_back_0"){
$result7 = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid2'");
$row7 = mysqli_fetch_assoc($result7);
$lang = $row7['lang'];
if($lang=="0"){
bot ('answerCallbackQuery', [
'callback_query_id'=> $qid,
'text'=>"🙃 Siz 1-sahifadasiz !",
'show_alert'=>false,
]);
exit();
}elseif($lang=="1"){
bot ('answerCallbackQuery', [
'callback_query_id'=> $qid,
'text'=>"🙃 Вы на странице 1 !",
'show_alert'=>false,
]);
exit();
}
}

if (mb_stripos($data,"mp3_go_")!==false){
$d = explode("_", $data);
$result7 = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid2'");
$row7 = mysqli_fetch_assoc($result7);
$lang = $row7['lang'];
$son = $d[2];
$son = explode("_",$son);
$son = $son[0];
$name = $d[3];
$name = explode("_",$name);
$name = $name[0];
$sn = $d[4];
$sn = explode("_",$sn);
$sn = $sn[0];
$stat = $d[5];
$stat = explode("_",$stat);
$stat = $stat[0];
$r = $d[6];

/////////////////
$son = $son + 10;
$sonn = $son - 10;
$sn = $sn + 1;
$snn = $sn - 1;
$res = mysqli_query($connect,"SELECT * FROM `data` WHERE `name`  LIKE '%$name%' OR `creator` LIKE '%$name%'");
if(mysqli_fetch_assoc($res)){
$res = mysqli_query($connect,"SELECT * FROM `data` WHERE name LIKE '%$name%' OR `creator` LIKE '%$name%' LIMIT $son,10");
while($a = mysqli_fetch_assoc($res)){
$vid = $a['doc_id'];
$f = $a['name'];
$size = $a['size'];
$id = $a['id'];
$k .= "$f-<i>$size</i>\n";
$u .= "$id\n";
}
$g = substr_count($k,"\n");
$g = $g - 1;
for ($i=0; $i <=$g; $i++){
$ii = $i + 1;
$a = explode("\n",$k);
$a1 = explode("\n",$u);
$b .="$ii. $a[$i]\n";
$b1 .="$a1[$i]\n";
$so .= "$ii\n";
}
$r = substr_count($b,"\n");
if(!$r=="0"){

$so = "".$so."⬅️\n❌\n➡️\n";
$b1 = "".$b1."back_".$sonn."_".$name."_".$snn."_".$stat."\ndel\ngo_".$son."_".$name."_".$sn."_".$stat."\n";

$knopka = explode("\n",$b1);
$so = explode("\n",$so);
$f = count($knopka);
$f = $f - 1;
for($s=0;$s<$f;$s++){
$uz[]=["text"=>"$so[$s]","callback_data"=>"mp3_$knopka[$s]"];
}
$key=array_chunk($uz, 5);

$keyboard=json_encode([
'inline_keyboard'=>$key,
]);
if($lang=="0"){
bot('EditMessagetext',[
  'chat_id'=>$cid2,
  'message_id'=>$mid2,
  'text'=>"<b>$text\n<u>Natijalar: $sn-$r из $stat</u></b>

<code> <i>$b</i> </code>",
'reply_markup'=>$keyboard,
 'parse_mode'=>'html',
  'disable_web_page_preview'=>true,
        ]);
exit();
}elseif($lang=="1"){
bot('EditMessagetext',[
  'chat_id'=>$cid2,
  'message_id'=>$mid2,
  'text'=>"<b>$text\n <u>Результаты: $sn-$r из $stat</u></b>

<code> <i>$b</i> </code>",
'reply_markup'=>$keyboard,
 'parse_mode'=>'html',
  'disable_web_page_preview'=>true,
        ]);
exit();
}
}else{
if($lang=="0"){
bot ('answerCallbackQuery', [
'callback_query_id'=> $qid,
'text'=>"🤔 Siz oxirgi sahifadasiz !",
'show_alert'=>false,
]);
exit();
}elseif($lang=="1"){
bot ('answerCallbackQuery', [
'callback_query_id'=> $qid,
'text'=>"🤔 Вы на последней странице!",
'show_alert'=>false,
]);
exit();
}
}
}else{
if($lang=="0"){
bot('sendMessage',[
  'chat_id'=>$cid2,
  'text'=>"*$topilmadi*",
  'parse_mode'=>"markdown",
  'reply_markup'=> json_encode([
  'inline_keyboard'=>[
[['text'=>"❌",'callback_data'=>"del"]],
]
]),
]);
exit();
}elseif($lang=="1"){
bot('sendMessage',[
  'chat_id'=>$cid2,
  'text'=>"*$topilmadi2*",
  'parse_mode'=>"markdown",
  'reply_markup'=> json_encode([
  'inline_keyboard'=>[
[['text'=>"❌",'callback_data'=>"del"]],
]
]),
]);
exit();
}
}
exit();
}


if (mb_stripos($data,"mp3_back_")!==false){
$result7 = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid2'");
$row7 = mysqli_fetch_assoc($result7);
$lang = $row7['lang'];
$d = explode("_", $data);
if($d[4]==0){
if($lang=="0"){
bot ('answerCallbackQuery', [
'callback_query_id'=> $qid,
'text'=>"🙃 Siz 1-sahifadasiz !",
'show_alert'=>false,
]);
exit();
}elseif($lang=="1"){
bot ('answerCallbackQuery', [
'callback_query_id'=> $qid,
'text'=>"🙃 Вы на странице 1 !",
'show_alert'=>false,
]);
exit();
}
}
}


if($data == "bosh"){
$result7 = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid2'");
$row7 = mysqli_fetch_assoc($result7);
$lang = $row7['lang'];
if($lang=="0"){
bot ('answerCallbackQuery', [
'callback_query_id'=> $qid,
'text'=>"🙃 Siz 1-sahifadasiz !",
'show_alert'=>false,
]);
exit();
}elseif($lang=="1"){
bot ('answerCallbackQuery', [
'callback_query_id'=> $qid,
'text'=>"🙃 Вы на странице 1 !",
'show_alert'=>false,
]);
exit();
}
}


if($data == "keyin"){
$result7 = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid2'");
$row7 = mysqli_fetch_assoc($result7);
$lang = $row7['lang'];
if($lang=="0"){
bot ('answerCallbackQuery', [
'callback_query_id'=> $qid,
'text'=>"🤔 Siz oxirgi sahifadasiz !",
'show_alert'=>false,
]);
exit();
}elseif($lang=="1"){
bot ('answerCallbackQuery', [
'callback_query_id'=> $qid,
'text'=>"🤔 Вы на последней странице!",
'show_alert'=>false,
]);
exit();
}
}


if (mb_stripos($data,"mp3_back_")!==false){
$d = explode("_", $data);
$son = $d[2];
$son = explode("_",$son);
$son = $son[0];
$name = $d[3];
$name = explode("_",$name);
$name = $name[0];
$sn = $d[4];
$sn = explode("_",$sn);
$sn = $sn[0];
$stat = $d[5];
$stat = explode("_",$stat);
$stat = $stat[0];
$r = $d[6];

$sonn = $son - 10;
$snn = $sn - 1;
$result7 = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid2'");
$row7 = mysqli_fetch_assoc($result7);
$lang = $row7['lang'];
$res = mysqli_query($connect,"SELECT * FROM `data` WHERE `name`  LIKE '%$name%' OR `creator` LIKE '%$name%'");
if(mysqli_fetch_assoc($res)){
$res = mysqli_query($connect,"SELECT * FROM `data` WHERE name LIKE '%$name%' OR `creator` LIKE '%$name%' LIMIT $son,10");//@Xusan98
while($a = mysqli_fetch_assoc($res)){
$vid = $a['doc_id'];
$f = $a['name'];
$size = $a['size'];
$id = $a['id'];
$k .= "$f-<i>$size</i>\n";
$u .= "$id\n";
}
$g = substr_count($k,"\n");
$g = $g - 1;
for ($i=0; $i <=$g; $i++){
$ii = $i + 1;
$a = explode("\n",$k);
$a1 = explode("\n",$u);
$b .="$ii. $a[$i]\n";
$b1 .="$a1[$i]\n";
$so .= "$ii\n";
}
$so = "".$so."⬅️\n❌\n➡️\n";
$b1 = "".$b1."back_".$sonn."_".$name."_".$snn."_".$stat."\ndel\ngo_".$son."_".$name."_".$sn."_".$stat."\n";

$knopka = explode("\n",$b1);
$so = explode("\n",$so);
$f = count($knopka);
$f = $f - 1;
for($s=0;$s<$f;$s++){
$uz[]=["text"=>"$so[$s]","callback_data"=>"mp3_$knopka[$s]"];
}
$key=array_chunk($uz, 5);

$keyboard=json_encode([
'inline_keyboard'=>$key,
]);
$r = substr_count($b,"\n");
if($lang=="0"){
bot('EditMessagetext',[
  'chat_id'=>$cid2,
  'message_id'=>$mid2,
  'text'=>"<b>$text\n<u>Natijalar: $sn-$r из $stat</u></b>

<code> <i>$b</i> </code>",
'reply_markup'=>$keyboard,
 'parse_mode'=>'html',
  'disable_web_page_preview'=>true,
        ]);
exit();
}elseif($lang=="1"){
bot('EditMessagetext',[
  'chat_id'=>$cid2,
  'message_id'=>$mid2,
  'text'=>"<b>$text\n<u>Результаты: $sn-$r из $stat</u></b>
<code> <i>$b</i> </code>",
'reply_markup'=>$keyboard,
 'parse_mode'=>'html',
  'disable_web_page_preview'=>true,
        ]);
exit();
}
}else{
if($lang=="0"){
bot('sendMessage',[
  'chat_id'=>$cid2,
  'text'=>"*$topilmadi*",
  'parse_mode'=>"markdown",
  'reply_markup'=> json_encode([
  'inline_keyboard'=>[
[['text'=>"❌",'callback_data'=>"del"]],
]
]),
]);
exit();
}elseif($lang=="1"){
bot('sendMessage',[
  'chat_id'=>$cid2,
  'text'=>"*$topilmadi2*",
  'parse_mode'=>"markdown",
  'reply_markup'=> json_encode([
  'inline_keyboard'=>[
[['text'=>"❌",'callback_data'=>"del"]],
]
]),
]);
exit();
}
}
}


//mkdir(veb_baza);

if (mb_stripos($data,"mp3_")!==false){
$d = explode("_", $data);
$dgh = $d[1];
$dh = explode("_",$dgh);
$d1 = $dh[0];
$sql = "SELECT * FROM `data` WHERE id = '$d1'";
$result = mysqli_query($connect,$sql);
$row = mysqli_fetch_assoc($result);
$id = $row["doc_id"];
$f = $row["name"];
$t = $row["top"];
$c = $row["creator"];
$t = $t + 1;
mysqli_query($connect,"UPDATE data SET  top = '$t' WHERE id = '$d1'");

$result7 = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$cid2'");
$row7 = mysqli_fetch_assoc($result7);
$lang = $row7['lang'];
$get= bot ('getChat', [
'chat_id'=>$c,
]);
$g = $get->result->first_name;
if($lang=="0"){
bot('answerCallbackQuery',[
'cache_time'=>0,
'callback_query_id'=>$qid,
'text'=>"🎧Yuborilmoqda!",
'show_alert'=>false
]);
bot('sendaudio',[
  'chat_id'=>$cid2,
  'audio'=>"https://t.me/vkuzbaza/$id",
'title'=>" @vkuzbot",
'performer'=>"title",
  'caption'=>" [$f](t.me/vkuzBot)\n\n
@vkuzbot - Istagan musiqangizni tez va onson toping! ",

 'parse_mode'=>'markdown',
'reply_markup'=>$k1,
        ]);
exit();
}elseif($lang=="1"){
bot('answerCallbackQuery',[
'cache_time'=>0,
'callback_query_id'=>$qid,
'text'=>"🎧 Вам отправляется музыка!",
'show_alert'=>false
]);
/*$muzik="https://t.me/vkuzbaza/$id";
file_put_contents("veb_baza/$cid2.mp3",file_get_contents($muzik));*/
bot('sendaudio',[
  'chat_id'=>$cid2,
  'audio'=>"https://t.me/vkuzbaza/$id",
//new CURLFile("veb_baza/$cid2.mp3"),
'title'=>"$f",
'performer'=>"@vkuzBot - Найдите нужную музыку быстро и легко!",
  'caption'=>"[$f](t.me/VKUZBot)\n\n
@vkuzBot - Найдите нужную музыку быстро и легко! ",
 'parse_mode'=>'markdown',
'reply_markup'=>$k1,
        ]);
unlink("veb_baza/$cid2.mp3");
exit();
}
}

$api_url = "https://cl2653.clouduz.ru/Shazam/shz.php";
// https://cl2653.clouduz.ru/Shazam/shz.php
$bot_manzili = "https://cl2653.clouduz.ru/Shazam";
// https://cl2653.clouduz.ru/Shazam


if(isset($message->text)){ 
if(joinchat($cid)=="true"){ 
$m=bot('sendmessage',[ 
'chat_id'=>$cid, 
'text'=>"🚀", 
'parse_mode'=>html, 
'reply_to_message_id'=>$message->message_id 
])->result->message_id; 
$t = str_replace(" ",'+',$text); 
$json = json_decode(file_get_contents("https://api.msxost.uz/shazam-vkm/?key=65c4a60935bb165c4a60935bb2&text=".$t."&offset=0&num=20"),true); 
$ol = $json['results']; 
if(isset($ol)){  
foreach($ol as $oll=>$oldi){  
$i++; 
$url = $oldi['url']; 
$img = $oldi['img']; 
$artist = $oldi['title']; 
$name = $oldi['name']; 
$s[$cid][$i]['url']=$url; $s[$cid][$i]['artist']=$artist; 
$s[$cid][$i]['name']=$name; $s[$cid]['text']=$txt; 
file_put_contents("step/$cid.music.json",json_encode($s)); 
$tex .= "<b>$i.</b> $name - $artist\n"; 
$key[]=["text"=>"$i","callback_data"=>"music=$i"]; 
} 
$keyboard2 = array_chunk($key, 5); 
$list = json_encode(['inline_keyboard'=>$keyboard2]); 
bot('editmessagetext',[ 
'chat_id'=>$cid, 
'message_id'=>$m, 
'chat_id'=>$cid, 
'text'=>"🔎 Qidiruv: <b>$text</b>\n\n$tex", 
'parse_mode'=>'html', 
'reply_markup'=>$list 
]); 
}else{ 
bot('editmessagetext',[ 
'chat_id'=>$cid, 
'message_id'=>$m, 
'text'=>"<b>😔 Afsuski hech narsa topilmadi!</b>", 
'parse_mode'=>'html','reply_to_message_id' => $message->message_id 
]); 
}} 
} 
 
if(mb_stripos($data, "music=")!==false){ 
$i = explode("=",$data)[1]; 
$stepj = json_decode(file_get_contents("step/$cid2.music.json"),true); 
$url = $stepj[$cid2][$i]['url'];  
$artist = $stepj[$cid2][$i]['artist']; 
$name = $stepj[$cid2][$i]['name']; 
$music = file_get_contents($url); 
bot('sendAudio',[ 
'chat_id'=>$cid2, 
'audio'=>new CURLFile($url), 
'performer'=>$artist, 
'title'=>$name, 
'caption'=>"$artist - $name 
 
<b>@VKUZBOT$bot - orqali yuklab olindi!</b>", 
'parse_mode'=>html, 
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[ 
[['text'=>"➕ Guruhga qoʻshish",'url'=>"https://t.me/vkuzbot$vkuzbotbot?startgroup=true"]], 
]]) 
]); 
} 
 
if($soat=="00:00"){ 
deleteFolder("step"); 
} 
mkdir("step");
mkdir("step/$cid");
$sreak = file_get_contents("step/$cid/reaksiya.txt");

if (isset($message) and $type == "group" or $type == "supergroup") {
    if($sreak==1){
           $reaksiyalar = ["👍", "❤️", "🔥", "🥰", "👏"];
    $bos = $reaksiyalar[rand(0,sizeof($reaksiyalar))];
bot('setMessageReaction', [
    'chat_id' => $cid,
    'message_id' => $mid,
    'reaction' =>json_encode([
        ['type'=>"emoji", 'emoji'=>"$bos"]
    ]),
    'is_big'=> "true",
]);
    }
}

if(($text=="/auto_reaksiya_on") and ($type == "group" or $type == "supergroup")){
## Manba: @Reaksiya_News @Asilbek_Coder 
    $ret = bot("getChatMember",[
        "chat_id"=>"$cid",
        "user_id"=>$cffid,
    ]);
    $stat = $ret->result->status;

    if($stat=="creator" or $stat=="administrator" or $cffid == $admin){
    bot('sendmessage',[ 
        'chat_id'=>$cid, 
        "reply_to_message_id" => $mid,
        'text'=>"<b>Bu guruh uchun 🤖Auto reaksiya o'chirildi❌</b>", 
        'parse_mode' => 'html', 
    ]);
file_put_contents("step/$cid/reaksiya.txt", 1);
    }else{
    bot('sendmessage',[ 
        'chat_id'=>$cid, 
        "reply_to_message_id" => $mid,
        'text'=>"<b>Bu buyruqni faqat guruh adminlari ishlata oladi❗️</b>", 
        'parse_mode' => 'html', 
    ]);
    }
}
# Manba: @Reaksiya_News @Asilbek_Coder 
if(($text=="/auto_reaksiya_off") and ($type == "group" or $type == "supergroup")){
   
    bot('sendmessage',[ 
        'chat_id'=>$cid, 
        "reply_to_message_id" => $mid,
        'text'=>"<b>Bu guruh uchun 🤖Auto reaksiya yoqildi✅</b>", 
        'parse_mode' => 'html', 
    ]);
file_put_contents("step/$cid/reaksiya.txt", 0);

}
$sticker = "CAACAgIAAxkBAAEJ0zFkwgFZNO1JdudYkXlgM1lIa9gJnQACiSkAAoDw6EnO_gABFleF8hUvBA";
if(mb_stripos($text,"instagram.com/")!==false){
$json=json_decode(file_get_contents("https://api.msxost.uz/instagram/?key=65c4a60935bb165c4a60935bb2&url=".$text),true);
$video = $json['video'];
bot('SendSticker', [
            'chat_id' => $cid,
            'sticker' => "$sticker",
 'reply_to_message_id'=>$mid,
]);
sleep(3);
bot('deletemessage',[
'chat_id'=>$cid, 
'message_id'=>$mid+1,
]);
bot('sendVideo',[
'chat_id'=>$cid, 
'video'=>$video,
'caption'=>"$title\n$botname orqali vidio Hd variantda yuklab olindi🥷",
]); 
exit;
}

if(mb_stripos($text,"likee")!==false){
$json=json_decode(file_get_contents("https://api.msxost.uz/likee/?key=65c4a531debee65c4a531debf0&url=".$text),true);
$video = $json['video'];
bot('SendSticker', [
            'chat_id' => $cid,
            'sticker' => "$sticker",
 'reply_to_message_id'=>$mid,
]);
sleep(3);
bot('deletemessage',[
'chat_id'=>$cid, 
'message_id'=>$mid+1,
]);
bot('sendVideo',[
'chat_id'=>$cid, 
'video'=>$video,
'caption'=>"$title\n@$botname orqali yuklab olindi",
]); 
exit;
}


 if(mb_stripos($data, "music=")!==false){
    bot('answerCallbackQuery',[
        'callback_query_id'=>$cqid,
        'text'=>"⏳ Kuting , Yuklanmoqda ...",
        ]);
    $text = explode("=",$data)[1];
    $son = explode("=",$data)[2];
   
    $api = file_get_contents("$api_url?text=$text");
    $a = json_decode($api, true);
    $title = $a['result'][$son]['title'];
    $name = $a['result'][$son]['name'];
    $url = $a['result'][$son]['Audio url'];

     bot('sendaudio',[
     'chat_id'=>$cid2,
     'audio'=>new CURLFile("$url"),
     'caption'=>"<b>$name-$title $botname</b>",
     'parse_mode'=>'html',
     ]);
}

if(isset($message->voice)){
 mkdir("step/$cid");
    $id = $message->voice->file_id;
    $path = bot('getfile',[
        'file_id'=>$id,
        ])->result->file_path;
        $url = 'https://api.telegram.org/file/bot'.API_KEY.'/'.$path;
put("step/$cid/$cid.mp3",get($url));

$api = "https://api3.haji-api.ir/majid/tools/shazam?url=https://ani.u12354.xvest1.ru/vkm/step/$cid/$cid.mp3";
$a1 = file_get_contents("$api");
$a = json_decode($a1,true);
$url = $a['result']['hub']['actions'][1]['uri'];
$nomi = $a['result']['share']['subject'];


sms($cid,"  Qidirilmoqda",null);
bot('sendaudio',[
'chat_id'=>$cid,
'audio'=>new CURLFile($url),
'caption'=>"<b>$nomi

$rek</b>",
'parse_mode'=>'html',
'reply_markup'=>$yoqdi_yoqmadi,
]);
    unlink("step/$cid/$cid.mp3");
    unlink("step/$cid/$cid.mp4");
    
}

if((mb_stripos($text, "youtu.be")!==false) or (mb_stripos($text, "youtube.com")!==false)){
$json=json_decode(file_get_contents("https://api.msxost.uz/youtube/?key=65c4a60935bb165c4a60935bb2&url=".$text),true);
$video = $json['results'][1]['url'];
$title = $json['meta']['title'];
bot('SendSticker', [
            'chat_id' => $cid,
            'sticker' => "https://t.me/akobir_bio/17",
 'reply_to_message_id'=>$mid,
]);
sleep(3);
bot('deletemessage',[
'chat_id'=>$cid, 
'message_id'=>$mid+1,
]);
bot('sendVideo',[
'chat_id'=>$cid, 
'video'=>$video,
'caption'=>"$title\n@$botname orqali yuklab olindi",
]); 
exit;
}

if(mb_stripos($text,"tiktok.com/")!==false){
$json=json_decode(file_get_contents("https://api.msxost.uz/tiktok/?key=65c4a60935bb165c4a60935bb2&url=".$text),true);
$video = $json['video']['url'];
bot('deletemessage',[
'chat_id'=>$cid, 
'message_id'=>$mid+1,
]);
sleep(3);
bot('SendSticker', [
            'chat_id' => $cid,
            'sticker' => "$sticker",
 'reply_to_message_id'=>$mid,
]);
bot('sendVideo',[
'chat_id'=>$cid, 
'video'=>$video,
'caption'=>"$title\n@$botname orqali yuklab olindi",
]); 
exit;
}
?>