<?php
ob_start();
define("opscoder",'API_TOKEN');
$opscoder = "ADMIN_ID";
$admins=file_get_contents("admin/admins.txt");
$admin = explode("\n", $admins);
array_push($admin,$opscoder);
$bot = bot('getme',['bot'])->result->username;
$vaucher_kanal = '-100';// -100 dan keyin kanalingiz id raqami qo'yiladi.
$vaucher_kanal_link = 'Kanal User';
$botuser = 'Bot user';

Manba: @Kibrmizde manbasiz tarqatgani hudoga soldim

$v_id = rand();

function name($ch){
$c = bot('getchat',['chat_id' => "@".$ch]);
return $c->result->title;
}

function getAdmin($chat){
$url = "https://api.telegram.org/bot".opscoder."/getChatAdministrators?chat_id=@".$chat;
$result = file_get_contents($url);
$result = json_decode ($result);
return $result->ok;
}

function bot($method,$datas=[]){
$url = "https://api.telegram.org/bot".opscoder."/".$method;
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

$inew = json_decode(file_get_contents('php://input'));
$message = $inew->message;
$tx = $message->text;
$cid = $message->chat->id;
$mid = $message->message_id;
$text = $message->text;
$chat_id = $message->chat->id;
$message_id = $message->message_id;
$from_id = $message->from->id;
$name = $message->from->first_name;
$bio = $message->from->about;
$username = $message->from->username;

$data = $inew->callback_query->data;
$qid = $inew->callback_query->id;
$cid2 = $inew->callback_query->message->chat->id;
$mid2 = $inew->callback_query->message->message_id;
$callfrid = $inew->callback_query->from->id;
$callname = $inew->callback_query->from->first_name;
$about = $inew->callback_query->from->about;

$step = file_get_contents("step/$cid.step");
$pul = file_get_contents("pul/$cid.txt");
$kpul = file_get_contents("pul/$cid.1txt");
$odam = file_get_contents("odam/$cid.txt");
$ban = file_get_contents("ban/$cid.txt");
$baza = file_get_contents("azo.dat");


$valyuta = file_get_contents("admin/valyuta.txt");
$taklif=file_get_contents("admin/taklif.txt");
$saved = file_get_contents("step/inew.txt");
$knhamma = file_get_contents("buyurtma/$cid/hammasi.txt");
$kanallar = file_get_contents("channel.txt");
$manzil = file_get_contents("nakrutka/$cid/manzil.txt");
$miqdor = file_get_contents("nakrutka/$cid/miqdor.txt");
$post = file_get_contents("step/mid.txt");

if(file_get_contents("buyurtma/$cid/hammasi.txt")){
}else{
file_put_contents("buyurtma/$cid/hammasi.txt","0");
}
if(file_get_contents("pul/$cid.txt")){
}else{
file_put_contents("pul/$cid.txt","0");
}
if(file_get_contents("pul/$cid.1txt")){
}else{
file_put_contents("pul/$cid.1txt","0");
}
if(file_get_contents("odam/$cid.txt")){
}else{
file_put_contents("odam/$cid.txt","0");
}
if(file_get_contents("admin/kunbonus.txt")){
}else{
file_put_contents("admin/kunbonus.txt","50");
}
if(file_get_contents("buyurtma/$cid/buyurtma.txt")){
}else{
file_put_contents("buyurtma/$cid/buyurtma.txt","0");
}
if(file_get_contents("buyurtma/$cid2/buyurtma.txt")){
}else{
file_put_contents("buyurtma/$cid2/buyurtma.txt","0");
}
if(file_get_contents("admin/kanal_shikoyat.txt")){
}else{
if(file_put_contents("admin/kanal_shikoyat.txt","10"));
}
if(file_get_contents("admin/guruh_shikoyat.txt")){
}else{
if(file_put_contents("admin/guruh_shikoyat.txt","10"));
}
if(file_get_contents("admin/taklif.txt")){
}else{
if(file_put_contents("admin/taklif.txt","50"));
}
if(file_get_contents("admin/valyuta.txt")){
}else{
if(file_put_contents("admin/valyuta.txt","so'm"));
}
if(file_get_contents("admin/kanalobuna.txt")){
}else{
if(file_put_contents("admin/kanalobuna.txt","30"));
}
if(file_get_contents("admin/kanaltolov.txt")){
}else{
if(file_put_contents("admin/kanaltolov.txt","25"));
}
if(file_get_contents("admin/guruhobuna.txt")){
}else{
if(file_put_contents("admin/guruhobuna.txt","30"));
}
if(file_get_contents("admin/guruhtolov.txt")){
}else{
if(file_put_contents("admin/guruhtolov.txt","25"));
}
if(file_get_contents("admin/buyurtma_kanal.txt")){
}else{
if(file_put_contents("admin/buyurtma_kanal.txt",""));
}
if(file_get_contents("admin/buyurtma_guruh.txt")){
}else{
if(file_put_contents("admin/buyurtma_guruh.txt",""));
}
if(file_get_contents("admin/admins.txt")){
}else{
if(file_put_contents("admin/admins.txt","$opscoder"));
}
if(file_get_contents("channel.txt")){
}else{
if(file_put_contents("channel.txt",""));
}
if(file_get_contents("admin/kanalmin.txt")){
}else{
if(file_put_contents("admin/kanalmin.txt","5"));
}
if(file_get_contents("admin/kanalmax.txt")){
}else{
if(file_put_contents("admin/kanalmax.txt","500"));
}
if(file_get_contents("admin/guruhmin.txt")){
}else{
if(file_put_contents("admin/guruhmin.txt","5"));
}
if(file_get_contents("admin/guruhmax.txt")){
}else{
if(file_put_contents("admin/guruhmax.txt","500"));
}
if(!file_exists("admin/promo.txt")){

file_put_contents("admin/promo.txt","");

}
#-----------------------------------#
$kategoriya2 = file_get_contents("admin/hamyon/kategoriya.txt");
$raqam = file_get_contents("admin/hamyon/$kategoriya2/raqam.txt");
#-----------------------------------#
mkdir("ban");
mkdir("pul");
mkdir("odam");
mkdir("admin");
mkdir("admin/hamyon");
mkdir("buyurtma");
mkdir("buyurtma/$cid");
mkdir("step");
mkdir("nakrutka");
mkdir("nakrutka/user");
mkdir("nakrutka/shikoyat");
mkdir("nakrutka/$cid");

$panel = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"⚙ Asosiy sozlamalar"]],
[['text'=>"📢 Kanallar"],['text'=>"📊 Statistika"]],
[['text'=>"💳 Hamyonlar"]],
[['text'=>"🔎 Foydalanuvchini boshqarish"]],
[['text'=>"👤 Adminlar"]],
[['text'=>"✉️ Xabarnoma"],['text'=>"◀️ Orqaga"]],
]]);

$boshqarish = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqarish"]],
]]);

$menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"💎 Coin Savdo"]],
[['text'=>"☎️ Murojaat"],['text'=>"📚 Qoidalar"]],
]]);

$menus = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"💎 Coin Savdo"]],
[['text'=>"☎️ Murojaat"],['text'=>"📚 Qoidalar"]],
[['text'=>"🗄 Boshqarish"]],
]]);

if(in_array($cid,$admin)){
$menyu = $menus;
}
if(in_array($cid,$admin)){
}else{
$menyu = $menu;
}

if(in_array($cid2,$admin)){
$menyus = $menus;
}
if(in_array($cid2,$admin)){
}else{
$menyus = $menu;
}

$back = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]]);

if($text){
if($ban == "ban"){
exit();
}else{
}}

if($data){
$ban = file_get_contents("ban/$cid2.txt");
if($ban == "ban"){
exit();
}else{
}}

if(isset($message)){
$baza=file_get_contents("azo.dat");
if(mb_stripos($baza,$chat_id) !==false){
}else{
$txt="\n$chat_id";
$file=fopen("azo.dat","a");
fwrite($file,$txt);
fclose($file);
}}

if(mb_stripos($text,"/start")!==false){
$refid = explode(" ",$text);
$refid = $refid[1];
if(strlen($refid)>0 and $refid>0){
if($refid == $cid){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"🖥",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
]);
}else{
if(mb_stripos($baza,"$cid")!==false){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"🖥",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
]);
}else{
bot('SendMessage',[
'chat_id'=>$refid,
'text'=>"<b>📳 Sizda yangi taklif mavjud!</b>",
'parse_mode'=>'html',
]);
file_put_contents("step/$cid.id","$refid");
file_put_contents("step/$cid.cid","$refid");
}
$joinkey = joinchat($cid);
if($joinkey != null){
$pulim = file_get_contents("pul/$refid.txt");
$a = $pulim + $taklif;
file_put_contents("pul/$refid.txt","$a");
$odam = file_get_contents("odam/$refid.txt");
$b = $odam + 1;
file_put_contents("odam/$refid.txt","$b");
bot('SendMessage',[
'chat_id'=>$refid,
'text'=>"<i>Hisobingizga $taklif $valyuta qo'shildi!</i>",
'parse_mode'=>'html',
]);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"🖥",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
]);
}}}}

if($data == "check"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
if(joinchat($cid2)==true){
$refid = file_get_contents("step/$cid2.id");
$cid3 = file_get_contents("step/$cid2.cid");
if($refid !=$cid3){
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"🖥",
'parse_mode'=>'html',
'reply_markup'=>$menyus,
]);
}else{
$pulim = file_get_contents("pul/$cid3.txt");
$a = $pulim + $taklif;
file_put_contents("pul/$cid3.txt","$a");
$odam = file_get_contents("odam/$cid3.txt");
$b = $odam + 1;
file_put_contents("odam/$cid3.txt","$b");
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"🖥",
'parse_mode'=>'html',
'reply_markup'=>$menyus,
]);
bot('SendMessage',[
'chat_id'=>$cid3,
'text'=>"<i>Hisobingizga $taklif $valyuta qo'shildi!</i>",
'parse_mode'=>'html',
]);
unlink("step/$cid2.id");
unlink("step/$cid2.cid");
}}}


if($text=="/start"){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>📊Assalomu Aleykum Xurmatli $name !

📌Sizni botimizda ko'rib turganimdan xursandman.

💎Asosiy menu siz uchun ochiq , bemalol foydalanishingiz mumkin📱</b>",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
]);
unlink("step/$cid.step");
unlink("step/$cid.id");
}

if($text == "◀️ Orqaga" and joinchat($cid)==true){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"Hurmatli Foydalanuvchi! Asosiy Menyudasiz.",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
]);
unlink("step/$cid.step");
unlink("step/$cid.id");
}

if($text == "🗄 Boshqarish"){
if(in_array($cid,$admin)){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Assalomu alaykum admin panelga xush kelibsiz!</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel,
]);
unlink("step/inew.txt");
unlink("step/$cid.step");
unlink("code.txt");
unlink("codemiq.txt"); 
}}

// 💎 TapSwap Savdo
// [['text'=>"💵 TapSwap Sotish",'callback_data'=>"sotish"]],
// [['text'=>"⏩ TapSwap Sotib Olish",'url'=>"https://t.me/$vaucher_kanal_link"]],

if($text == "💎 Coin Savdo" and joinchat($cid)==true){
$kunbonnom=file_get_contents("admin/nom.txt");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>🔑 Sizning ID raqamingiz:</b> <code>$cid</code>


💳 <b>Tugmalardan foydalanishingiz mumkin:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💵  Sotish",'callback_data'=>"sotish"]],
[['text'=>"⏩  Sotib Olish",'url'=>"https://t.me/$vaucher_kanal_link"]],
]])
]);
}


if($data == "sotish" and joinchat($cid2)==true){
$kategoriya = file_get_contents("admin/hamyon/kategoriya.txt");
$more = explode("\n",$kategoriya);
$soni = substr_count($kategoriya,"\n");
$key=[];
for ($for = 1; $for <= $soni; $for++) {
$title = str_replace("\n","",$more[$for]);
$key[]=["text"=>"$title","callback_data"=>"karta-$title"];
$keyboard2 = array_chunk($key, 1);
$keyboard2[] = [['text'=>"◀️ Orqaga",'callback_data'=>"kabinet"]];
$bolim = json_encode([
'inline_keyboard'=>$keyboard2,
]);
}
if($kategoriya == null){
bot("answerCallbackQuery",[
"callback_query_id"=>$qid,
"text"=>"⚠️ xatolik!",
"show_alert"=>true,
]);
}else{
bot('editMessageText',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>"<b>Tizimlardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>$bolim,
]);
}}

if(mb_stripos($data, "karta-")!==false){
$ex = explode("-",$data);
$kategoriya = $ex[1];
$raqam = file_get_contents("admin/hamyon/$kategoriya/raqam.txt");
bot('editMessageText',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>"<b>📲 Savdo turi:</b> <u>$kategoriya</u>


Savdo muvaffaqiyatli bajarilishi uchun quyidagi harakatlarni amalga oshiring: 
1) Boshlashdan avval bot qoidalarini o'qib chiqing;
2) «✅ Tushundim, savdoni boshlash» tugmasini bosing; 
4) TapSwap va Blum va Hamstr  ga narx belgilang;
3) O'zingizdagi coinlarni skrinshot qilish orqali botga jo'nating;
3) Haridorlar sizning vaucheringizni ko'rishadi, sotib olinishini kuting!",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tushundim, savdoni boshlash",'callback_data'=>"savdo"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"toldirish"]],
]])
]);
}

if($data == "savdo"){
bot('DeleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>📝 Sotmoqchi bo'lgan coinlaringiz narxini kiriting:

Masalan :<i>100$!</i></b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]])
]);
file_put_contents("step/$cid2.step",'oplata');
}

if($step == "oplata"){
if($text=="◀️ Orqaga"){
unlink("step/$cid.step");
}else{
file_put_contents("step/hisob.$cid",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>🧾 Coinbotdag asosiy sahifangizni rasmga olib ( skrinshot ) botga jo'nating.

masalan: https://t.me/namuna_tapswap/2 shu rasm kabi:    </b>",
'parse_mode'=>'html',
]);
file_put_contents("step/$cid.step",'rasm');
}}

if($step == "rasm"){
if($text=="◀️ Orqaga"){
unlink("step/$cid.step");
}else{
$photo = $message->photo;
$file = $photo[count($photo)-1]->file_id;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⏱ So'rovingiz qabul qilindi!✅
-----------------------------------------------
🔑Vaucher asosiy kanalga joylandi📦
-----------------------------------------------
🟢Vaucheringiz orqali haridorlarning o'zi sizni topadi!💰</b>",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
]);
$hisob=file_get_contents("step/hisob.$cid");
$username = $message->from->username;
unlink("step/$cid.step");
bot('sendPhoto',[
'chat_id'=>$vaucher_kanal,
'photo'=>$file,
'caption'=>"📄 <b>Yangi vaucher:


🔑Vaucher Id raqami: <pre>$v_id</pre>

👮‍♂️ Sotuvchi ID raqami:</b> <a href='https://t.me/$username'>$cid</a>
👮‍♂️ <b>Sotib Olish Uchun:</b> <a href='https://t.me/$username'>$name</a> <b>ga murojat qiling!</b>


💵 <b>Coin Narxi:</b> $hisob ",
'disable_web_page_preview'=>true,
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💰 Sotib Olish",'url'=>"https://t.me/$username"]],
[['text'=>"🖇 Botga O'tish",'url'=>"https://t.me/$botuser"]]
]])
]);
}}



// if($data == "sotish" and joinchat($cid2)==true){
// $kategoriya = file_get_contents("admin/hamyon/kategoriya.txt");
// $more = explode("\n",$kategoriya);
// $soni = substr_count($kategoriya,"\n");
// $key=[];
// for ($for = 1; $for <= $soni; $for++) {
// $title = str_replace("\n","",$more[$for]);
// $key[]=["text"=>"$title","callback_data"=>"karta-$title"];
// $keyboard2 = array_chunk($key, 1);
// $keyboard2[] = [['text'=>"◀️ Orqaga",'callback_data'=>"kabinet"]];
// $bolim = json_encode([
// 'inline_keyboard'=>$keyboard2,
// ]);
// }
// if($kategoriya == null){
// bot("answerCallbackQuery",[
// "callback_query_id"=>$qid,
// "text"=>"⚠️ xatolik!",
// "show_alert"=>true,
// ]);
// }else{
// bot('editMessageText',[
// 'chat_id'=>$cid2,
// 'message_id'=>$mid2,
// 'text'=>"<b>Tizimlardan birini tanlang:</b>",
// 'parse_mode'=>'html',
// 'reply_markup'=>$bolim,
// ]);
// }}

// if(mb_stripos($data, "karta-")!==false){
// $ex = explode("-",$data);
// $kategoriya = $ex[1];
// $raqam = file_get_contents("admin/hamyon/$kategoriya/raqam.txt");
// bot('editMessageText',[
// 'chat_id'=>$cid2,
// 'message_id'=>$mid2,
// 'text'=>"<b>📲 Savdo turi:</b> <u>$kategoriya</u>


// Savdo muvaffaqiyatli bajarilishi uchun quyidagi harakatlarni amalga oshiring: 
// 1) Boshlashdan avval bot qoidalarini o'qib chiqing;
// 2) «✅ Tushundim, savdoni boshlash» tugmasini bosing; 
// 4) TapSwap ga narx belgilang;
// 3) O'zingizdagi coinlarni skrinshot qilish orqali botga jo'nating;
// 3) Haridorlar sizning vaucheringizni ko'rishadi, sotib olinishini kuting!",
// 'parse_mode'=>'html',
// 'reply_markup'=>json_encode([
// 'inline_keyboard'=>[
// [['text'=>"✅ Tushundim, savdoni boshlash",'callback_data'=>"savdo"]],
// [['text'=>"◀️ Orqaga",'callback_data'=>"sotish"]],
// ]])
// ]);
// }

// if($data == "savdo"){
// bot('DeleteMessage',[
// 'chat_id'=>$cid2,
// 'message_id'=>$mid2,
// ]);
// bot('SendMessage',[
// 'chat_id'=>$cid2,
// 'text'=>"<b>📝 Sotmoqchi bo'lgan TapSwap coinlaringiz to'g'risida ma'lumot yuboring, u yerda sotuvchi bilan bo'g'lanish uchun havola ham bo'lsin:

// Masalan :<i> 20 million TapSwap sotiladi.Akkaunt bilan.Narxi 100$ kelishamiz. Sotib  olish uchun @sotuvchi_ismi ga murojat qiling!</i></b>",
// 'parse_mode'=>'html',
// 'reply_markup'=>json_encode([
// 'resize_keyboard'=>true,
// 'keyboard'=>[
// [['text'=>"◀️ Orqaga"]],
// ]])
// ]);
// file_put_contents("step/$cid2.step",'oplata');
// }

// if($step == "oplata"){
// if($text=="◀️ Orqaga"){
// unlink("step/$cid.step");
// }else{
// file_put_contents("step/hisob.$cid",$text);
// bot('SendMessage',[
// 'chat_id'=>$cid,
// 'text'=>"<b>🧾 TapSwap dagi asosiy sahifangizni rasmga olib ( skrinshot ) botga jo'nating.

// masalan: https://t.me/namuna_tapswap/2 shu rasm kabi:    </b>",
// 'parse_mode'=>'html',
// ]);
// file_put_contents("step/$cid.step",'rasm');
// }}

// if($step == "rasm"){
// if($text=="◀️ Orqaga"){
// unlink("step/$cid.step");
// }else{
// $photo = $message->photo;
// $file = $photo[count($photo)-1]->file_id;
// bot('sendMessage',[
// 'chat_id'=>$cid,
// 'text'=>"<b>⏱ So'rovingiz qabul qilindi!✅

// 🔑Vaucher asosiy kanalga joylandi📦

// 🟢Vaucheringiz orqali haridorlarning o'zi sizni topadi!💰</b>",
// 'parse_mode'=>'html',
// 'reply_markup'=>$menyu,
// ]);
// $hisob=file_get_contents("step/hisob.$cid");
// $username = $message->from->username;
// unlink("step/$cid.step");
// bot('sendPhoto',[
// 'chat_id'=>$vaucher_kanal,
// 'photo'=>$file,
// 'caption'=>"📄 <b>Yangi Vaucher:

// Vaucher Haqida Ma'lumot
// ------------------------
// <b> $hisob </b>
// ------------------------",
// 'disable_web_page_preview'=>true,
// 'parse_mode'=>'html',
// 'reply_markup'=>json_encode([
// 'inline_keyboard'=>[
// [['text'=>"🖇 Botga O'tish",'url'=>"https://t.me/TapSwap_Savdobot"]]
// ]])
// ]);
// }}


if($text=="☎️ Murojaat" and joinchat($cid)==true){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>📝 Murojaat matnini yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]])
]);
file_put_contents("step/$cid.step","murojat");
}

if($data=="boglanish" and joinchat($cid2)==true){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('sendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>📝 Murojaat matnini yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]])
]);
file_put_contents("step/$cid2.step","murojat");
}

if($step=="murojat"){
if($text=="◀️ Orqaga"){
unlink("step/$cid.step");
}else{
file_put_contents("step/$cid.murojat","$cid");
$murojat=file_get_contents("step/$cid.murojat");
bot('sendMessage',[
'chat_id'=>$opscoder,
'text'=>"<b>📨 Yangi murojat keldi:</b> $murojat

<b>📑 Murojat matni:</b> $text

<b>⏰ Kelgan vaqti:</b> $soat",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💌 Javob yozish",'callback_data'=>"yozish=$murojat"]],
]])
]);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✅ Murojaatingiz yuborildi.</b>

<i>Tez orada javob qaytaramiz!</i>",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
]);
unlink("step/$murojat.step");
}}

if(mb_stripos($data,"yozish=")!==false){
$odam=explode("=",$data)[1];
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('sendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>Javob matnini yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]])
]);
file_put_contents("step/$cid2.step","javob");
file_put_contents("step/$cid2.javob","$odam");
}

if($step=="javob"){
if($tx=="◀️ Orqaga"){
unlink("step/$cid.step");
unlink("step/$cid.javob");
}else{
$murojat=file_get_contents("step/$cid.javob");
bot('sendMessage',[
'chat_id'=>$murojat,
'text'=>"<b>☎️ Administrator:</b>

<i>$text</i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"☎️ Murojaat",'callback_data'=>"boglanish"]],
]])
]);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Javob yuborildi</b>",
'parse_mode'=>"html",
'reply_markup'=>$menus,
]);
unlink("step/$murojat.murojat");
unlink("step/$cid.step");
unlink("step/$cid.javob");
}}


if($text=="📚 Qoidalar" and joinchat($cid)==true){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>Ma'lumot olish uchun, quyidagi tugmalardan foydalaning:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⚠️ Qoidalar",'callback_data'=>"qoida"]],
]])
]);
}

if($data=="orqa"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('sendmessage',[
'chat_id'=>$cid2,
'text'=>"<b>Ma'lumot olish uchun, quyidagi tugmalardan foydalaning:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⚠️ Qoidalar",'callback_data'=>"qoida"]],
]])
]);
}

if($data == "qoida"){
bot('editMessageText',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>"<b>Muhum qoidalar bilan tanishing:</b>

<i>• Botga FEYK skrinshot yuborman!

• TapSwap va Blum va Hmastr narxini o'rtacha belgilang!

• Botdan intizomli foydalaning!

• Adminga yolgʻon xabar yubormang. Bu uchun botda ban olishingiz mumkin!

• Murojaat boʻlimidan foydalanayotganda adminga haqiratli soʻz yozmang. Bu uchun botda ban olishingiz mumkin!
</i> 
<b>UNUTMANG QOIDALARGA RIOYA QILMASLIK BOTDAN BIR UMIRGA BLOKLANISHINGIZGA OLIB KELADI!</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
// [['text'=>"☎️ Administrator",url=>"tg://user?id=$admin"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"orqa"]],
]])
]);
}


if($tx=="💳 Hamyonlar"){
if(in_array($cid,$admin)){
$kategoriya = file_get_contents("admin/hamyon/kategoriya.txt");
$more = explode("\n",$kategoriya);
$soni = substr_count($kategoriya,"\n");
$keys=[];
for ($for = 1; $for <= $soni; $for++) {
$title=str_replace("\n","",$more[$for]);
$keys[]=["text"=>"$title- ni o'chirish","callback_data"=>"delete-$title"];
$keysboard2 = array_chunk($keys, 1);
$keysboard2[] = [['text'=>"➕ VAUCHER TIZIMI",'callback_data'=>"yangi_tolov"]];
$key = json_encode([
'inline_keyboard'=>$keysboard2,
]);
}
if($kategoriya != null){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=>$key,
]);
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➕ Yangi VAUCHER tizimi qo'shish",'callback_data'=>"yangi_tolov"]],
]])
]);
}}}

if(mb_stripos($data, "delete-")!==false){
$ex = explode("-",$data);
$kat = $ex[1];
$royxat = file_get_contents("admin/hamyon/kategoriya.txt");
$k = str_replace("\n".$kat."","",$royxat);
file_put_contents("admin/hamyon/kategoriya.txt",$k);
unlink("admin/hamyon/$kat");
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>VAUCHER tizimi o'chirildi!</b>",
'parse_mode'=>'html',
]);
}

if($data== "yangi_tolov"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>Yangi VAUCHER tizimi nomini yuboring:

Masalan:</b> VAUCHER",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqarish"]],
]])
]);
file_put_contents("step/$cid2.step","tolov");
}

if($step=="tolov"){
if($tx=="🗄 Boshqarish"){
unlink("step/$cid.txt");
}else{
if(isset($text)){
$kategoriya2 = file_get_contents("admin/hamyon/kategoriya.txt");
file_put_contents("admin/hamyon/kategoriya.txt","$kategoriya2\n$text");
mkdir("admin/hamyon/$text");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Ushbu VAUCHER tizimidagi hamyoningiz raqamini yuboring:</b>",
'parse_mode'=>'html',
]);
file_put_contents("step/$cid.step","raqam-$text");
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Yangi VAUCHER tizimi nomini yuboring:

Masalan:</b> VAUCHER",
'parse_mode'=>'html',
]);
}}}

if(mb_stripos($step, "raqam-")!==false){
$ex = explode("-",$step);
$kat = $ex[1];
if($tx=="🗄 Boshqarish"){
unlink("step/$cid.txt");
unlink("admin/hamyon/$kat");
}else{
file_put_contents("admin/hamyon/$kat/raqam.txt",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Yangi VAUCHER tizimi qo'shildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel,
]);
unlink("step/$cid.step");
}}





// Admin panel @opscoder

if($text == "📢 Kanallar"){
if(in_array($cid,$admin)){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔐 Majburiy obuna",'callback_data'=>"majburiy"]],
]])
]);
}}

if($data=="majburiy"){
bot('editMessageText',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>"<b>Majburiy obunalarni sozlash bo'limidasiz:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📋 Ro'yxatni ko'rish",'callback_data'=>"mroyxat"]],
[['text'=>"➕ Qo'shish",'callback_data'=>"kqosh"],['text'=>"🗑 O'chirish",'callback_data'=>"kochir"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"kanalsoz"]],
]])
]);
}

if($data=="kanalsoz"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('sendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📢 Vazifalar kanali",'callback_data'=>"vazifa"]],
]])
]);
}


if($data=="kqosh"){
bot('sendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>📢 Kerakli kanalni manzilini yuboring:</b>

Namuna: @opscoder",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqarish"]],
]])
]);
file_put_contents("step/$cid2.step","qosh");
}
if($step == "qosh"){
if($tx=="🗄 Boshqarish"){
unlink("step/$cid.step");
}else{
if(stripos($text,"@")!==false){
if($kanallar == null){
file_put_contents("channel.txt",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$text - kanal qo'shildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel,
]);
unlink("step/$cid.step");
}else{
file_put_contents("channel.txt","$kanallar\n$text");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$text - kanal qo'shildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.step");
}}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⚠️ Kanal manzili kiritishda xatolik:</b>

Masalan: @opscoder",
'parse_mode'=>'html',
]);
}}}

if($data=="kochir"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('sendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>🗑 Kanallar o'chirildi!</b>",
'parse_mode'=>"html",
]);
unlink("channel.txt");
}

if($data=="mroyxat"){
if($kanallar==null){
bot('editMessageText',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>"<b>Kanallar ulanmagan!</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"majburiy"]],
]])
]);
}else{
$soni = substr_count($kanallar,"@");
bot('editMessageText',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>"<b>Ulangan kanallar ro'yxati ⤵️</b>
➖➖➖➖➖➖➖➖

<i>$kanallar</i>

<b>Ulangan kanallar soni:</b> $soni ta",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"majburiy"]],
]])
]);
}}

if($text == "📊 Statistika"){
if(in_array($cid,$admin)){
$baza = file_get_contents("azo.dat");
$obsh = substr_count($baza,"\n");
$load = sys_getloadavg();
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>💡 O'rtacha yuklanish:</b> <code>$load[0]</code>

👥 <b>Foydalanuvchilar: $obsh ta</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔁 Yangilash",'callback_data'=>"stat"]],
]])
]);
}}

if($data == "stat"){
$baza = file_get_contents("azo.dat");
$obsh = substr_count($baza,"\n");
$load = sys_getloadavg();
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>💡 O'rtacha yuklanish:</b> <code>$load[0]</code>

👥 <b>Foydalanuvchilar: $obsh ta</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔁 Yangilash",'callback_data'=>"stat"]],
]])
]);
}

if($text == "🔎 Foydalanuvchini boshqarish"){
if(in_array($cid,$admin)){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kerakli foydalanuvchining ID raqamini yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish
]);
file_put_contents("step/$cid.step",'iD');
}}

if($step == "iD"){
if($text == "🗄 Boshqarish"){
unlink("step/$cid.step");
}else{
if(file_exists("pul/$text.txt")){
if(file_exists("ban/$text.txt")){
file_put_contents("step/inew.txt",$text);
$pul = file_get_contents("pul/$text.txt");
$odam = file_get_contents("odam/$text.txt");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Foydalanuvchi topildi!

ID:</b> <a href='tg://user?id=$text'>$text</a>

<b>Balansi: $pul $valyuta
Takliflari: $odam ta</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔕 Bandan olish",'callback_data'=>"unban"]],
[['text'=>"➕ Pul qo'shish",'callback_data'=>"plus"],['text'=>"➖ Pul ayirish",'callback_data'=>"minus"]],
]])
]);
unlink("step/$cid.step");
}else{
file_put_contents("step/inew.txt",$text);
$pul = file_get_contents("pul/$text.txt");
$odam = file_get_contents("odam/$text.txt");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Foydalanuvchi topildi!

ID:</b> <a href='tg://user?id=$text'>$text</a>

<b>Balansi: $pul $valyuta
Takliflari: $odam ta</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔔 Banlash",'callback_data'=>"ban"]],
[['text'=>"➕ Pul qo'shish",'callback_data'=>"plus"],['text'=>"➖ Pul ayirish",'callback_data'=>"minus"]],
]])
]);
unlink("step/$cid.step");
}
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Ushbu foydalanuvchi botdan foydalanmaydi!</b>

<i>Boshqa ID raqamni kiriting:</i>",
'parse_mode'=>'html',
]);
}}}

if($data == "plus"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('sendMessage',[
'chat_id'=>$cid2,
'text'=>"<a href='tg://user?id=$saved'>$saved</a> <b>ning hisobiga qancha pul qo'shmoqchisiz?</b>",
'parse_mode'=>"html",
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$cid2.step",'plus');
}

if($step == "plus"){
if($text == "🗄 Boshqarish"){
unlink("step/$cid.step");
}else{
if(is_numeric($text)=="true"){
bot('sendMessage',[
'chat_id'=>$saved,
'text'=>"<b>Adminlar tomonidan hisobingiz $text $valyuta to'ldirildi</b>",
'parse_mode'=>"html",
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
$kpul=file_get_contents("pul/$saved.1txt");
$plus = $kpul + $text;
file_put_contents("pul/$saved.1txt",$plus);
unlink("step/inew.txt");
unlink("step/$cid.step");
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Faqat raqamlardan foydalaning!</b>",
'parse_mode'=>'html',
'protect_content'=>true,
]);
}}}

if($data=="minus"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('sendMessage',[
'chat_id'=>$cid2,
'text'=>"<a href='tg://user?id=$saved'>$saved</a> <b>ning hisobiga qancha pul ayirmoqchisiz?</b>",
'parse_mode'=>"html",
'reply_markup'=>$boshqarish,
]);
file_put_contents("step/$cid2.step",'minus');
}

if($step == "minus"){
if($text == "🗄 Boshqarish"){
unlink("step/$cid.step");
}else{
if(is_numeric($text)=="true"){
bot('sendMessage',[
'chat_id'=>$saved,
'text'=>"<b>Adminlar tomonidan hisobingizdan $text $valyuta olib tashlandi</b>",
'parse_mode'=>"html",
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
unlink("step/inew.txt");
unlink("step/$cid.step");
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Faqat raqamlardan foydalaning!</b>",
'parse_mode'=>'html',
]);
}}}

if($data=="ban"){
file_put_contents("ban/$saved.txt",'ban');
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('sendMessage',[
'chat_id'=>$cid2,
'text'=>"<a href='tg://user?id=$saved'>$saved</a> <b>banlandi</b>",
'parse_mode'=>"html",
'reply_markup'=>$panel,
]);
}

if($data=="unban"){
unlink("ban/$saved.txt");
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('sendMessage',[
'chat_id'=>$cid2,
'text'=>"<a href='tg://user?id=$saved'>$saved</a> <b>banlandan olindi</b>",
'parse_mode'=>"html",
'reply_markup'=>$panel,
]);
}



if($text == "👤 Adminlar"){
if(in_array($cid,$admin)){
if($cid == $opscoder){
bot('SendMessage',[
'chat_id'=>$opscoder,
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
if($cid2 == $opscoder){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);	
bot('SendMessage',[
'chat_id'=>$opscoder,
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
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);	
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📑 Ro'yxatni ko'rish",'callback_data'=>"list"]],
]])
]);
}}

if($data == "list"){
$admins=file_get_contents("admin/admins.txt");
bot('editMessageText',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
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
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$opscoder,
'text'=>"*Kerakli ID raqamni kiriting:*",
'parse_mode'=>'MarkDown',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqarish"]],
]])
]);
file_put_contents("step/$cid2.step",'add-admin');
}

if($step=="add-admin" and $cid == $opscoder){
if($tx=="🗄 Boshqarish"){
unlink("step/$cid.step");
}else{
if(is_numeric($text)=="true"){
if($text != $opscoder){
file_put_contents("admin/admins.txt","$admins\n$text");
bot('SendMessage',[
'chat_id'=>$opscoder,
'text'=>"✅ *$text* admin qilib tayinlandi!",
'parse_mode'=>'MarkDown',
'reply_markup'=>$panel,
]);
unlink("step/$cid.step");
bot('SendMessage',[
'chat_id'=>$text,
'text'=>"<b>$opscoder </b>tomonidan admin qilib tayinlandingiz!",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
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
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$opscoder,
'text'=>"<b>Kerakli ID raqamni kiriting:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqarish"]],
]])
]);
file_put_contents("step/$cid2.step",'remove-admin');
}

if($step == "remove-admin" and $cid == $opscoder){
if($tx=="🗄 Boshqarish"){
unlink("step/$cid.step");
}else{
if(is_numeric($text)=="true"){
if($text != $opscoder){
$files=file_get_contents("admin/admins.txt");
$file = str_replace("\n".$text."","",$files);
file_put_contents("admin/admins.txt",$file);
bot('SendMessage',[
'chat_id'=>$opscoder,
'text'=>"✅ *$text* adminlikdan olindi!",
'parse_mode'=>'MarkDown',
'reply_markup'=>$panel,
]);
unlink("step/$cid.step");
bot('SendMessage',[
'chat_id'=>$text,
'text'=>"<b>$opscoder </b>tomonidan adminlikdan olindingiz!",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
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


if($text == '✉️ Xabarnoma'){
if(in_array($cid,$admin)){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Yuboriladigan xabar turini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"Oddiy xabar",'callback_data'=>"send"]],
[['text'=>"Forward xabar",'callback_data'=>"forsend"]],
]])
]);
}}

if($data == "send"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"*Barcha foydalanuvchilarga yuboriladigan xabarni matn shaklida yuboring:*",
'parse_mode'=>"markdown",
'reply_markup'=>$boshqarish,
]); file_put_contents("step/$cid2.step","users");
}

if($step=="users"){
if($text == "🗄 Boshqarish"){
unlink("step/$cid.step");
}else{
bot("sendmessage",[
'chat_id'=>$cid,
'text'=>"<b>Xabar yuborish boshlandi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel
]);
$lich = file_get_contents("azo.dat");
$lichka = explode("\n",$lich);
foreach($lichka as $lichkalar){
$okuser=bot("sendmessage",[
'chat_id'=>$lichkalar,
'text'=>$text,
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
]);
}}
if($okuser){
bot("sendmessage",[
'chat_id'=>$cid,
'text'=>"<b>Xabar yuborish yakunlandi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel
]);
unlink("step/$cid.step");
}}

if($data == "forsend"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"*Barcha foydalanuvchilarga yuboriladigan xabarni forward shaklida yuboring:*",
'parse_mode'=>"markdown",
'reply_markup'=>$boshqarish,
]); file_put_contents("step/$cid2.step","forusers");
}

if($step=="forusers"){
if($text == "🗄 Boshqarish"){
unlink("step/$cid.step");
}else{
bot("sendmessage",[
'chat_id'=>$cid,
'text'=>"<b>Xabar yuborish boshlandi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel
]);
$lich = file_get_contents("azo.dat");
$lichka = explode("\n",$lich);
foreach($lichka as $lichkalar){
$okforuser=bot("forwardMessage",[
'chat_id'=>$lichkalar,
'from_chat_id'=>$cid,
'message_id'=>$mid,
'disable_web_page_preview'=>true,
]);
}}

if($okforuser){
bot("sendmessage",[
'chat_id'=>$cid,
'text'=>"<b>Xabar yuborish yakunlandi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel
]);
unlink("step/$cid.step");
}}


if($text=="💠Blum Sovdo"){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>❌Tayyorlanmoqda......</b>",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
]);
}

if($text=="🐹Hamstr Savdo"){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>❌Tayyorlanmoqda.... </b>",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
]);
}



?>