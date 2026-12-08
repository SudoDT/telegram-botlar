<?php
ob_start();
error_reporting(0);
date_Default_timezone_set('Asia/Tashkent');

define('API_KEY',"API_TOKEN");
$builder24 = "ADMIN_ID";
$startphoto = file_get_contents("setting/startphoto.txt");
$personaj = file_get_contents("setting/personaj.txt");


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

function token($str,$begin,$end){
for($i = $begin; $i < $end; $i++) $str[$i] = '*';
return $str;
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

function joinchat($id){
global $mid;
$array = array("inline_keyboard");
$kanallar=file_get_contents("sozlama/kanal.txt");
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
exit();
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
$cqid = $update->callback_query->id;
$callfrid = $update->callback_query->from->id;
$botname = bot('getme',['bot'])->result->username;
$bugun = date('d',strtotime("+2  hour"));
$soat = date('h');
$minut = date('i');

mkdir("setting");
mkdir("kabinet");
mkdir("sozlama");
mkdir("stat");
mkdir("step");
mkdir("ban");

if(!file_exists("setting/startphoto.txt")){
file_put_contents("setting/startphoto.txt","https://t.me/AliBuilderNews/3131");
}
if(!file_exists("setting/personaj.txt")){
file_put_contents("setting/personaj.txt","konchi");
}
if(!file_exists("kabinet/$fid.txt")){
file_put_contents("kabinet/$fid.txt","0|0|0|0|0|0|0|0|0|0|");
#as|ych|qsh|ref|sar|dar|krdt|txm|ktxm|stxm|cqr
}
if(!file_exists("sozlama/asosiy.txt")){
file_put_contents("sozlama/asosiy.txt","0|0|null|null|₽|1|off");
#caw|mpul|tch|adm|val|ref|crdt
}
if(!file_exists("sozlama/menyu.txt")){
file_put_contents("sozlama/menyu.txt","🏭 Shaxta|🎪 Magazin|💸 Kabinet|🔗 Referall|🛒 Almashuv|💳 Kreditlar|📚 Ma'lumot|<b>🇺🇿 Assalomu alaykum, foydalanuvchi!

📝 Konimiz qoidalari:</b>
├─Do'stlaringizni botga taklif qiling,
├─Konchilarni sotib oling,
├─Rudalarni yig'ing va soting,
└─Pulni hamyonga yechib oling,");
#tg1|tg2|tg3|tg4|tg5|tg6|start
}
if(file_get_contents("stat/info.txt")){
}else{
file_put_contents("stat/info.txt","0|0|0|0|0|");
#kir|chiq|ikun|1kun|kms|card
}
if(file_get_contents("sozlama/qushlar.txt")){
}else{
file_put_contents("sozlama/qushlar.txt","10|25|50|100|250|500|1000");
#1qsh|2qsh|3qsh|4qsh|5qsh|6qsh|7qsh
}
if(file_get_contents("sozlama/tuxum.txt")){
}else{
file_put_contents("sozlama/tuxum.txt","5|30|65|130|315|630|1500|300");
#1qsh|2qsh|3qsh|4qsh|5qsh|6qsh|7qsh|min|mnrx
}
if(!file_exists("stat/odam.txt")){
file_put_contents("stat/odam.txt","");
}
if(!file_exists("sozlama/kanal.txt")){
file_put_contents("sozlama/kanal.txt","");
}
if(file_get_contents("stat/admins.txt")){
}else{
if(file_put_contents("stat/admins.txt",""));
}
if(file_get_contents("stat/kun.txt")){
}else{
if(file_put_contents("stat/kun.txt","$bugun"));
}

$kabin=file_get_contents("kabinet/$fid.txt");
$asosiy = explode("|",$kabin)[0];
$yechish = explode("|",$kabin)[1];
$qushlar = explode("|",$kabin)[2];
$odam = explode("|",$kabin)[3];
$depozit = explode("|",$kabin)[4];
$daromad = explode("|",$kabin)[5];
$credit = explode("|",$kabin)[6];
$tuxum1 = explode("|",$kabin)[7];
$tuxumv = explode("|",$kabin)[8];
$tuxum2 = explode("|",$kabin)[9];
$caqr = explode("|",$kabin)[10];
$qush = file_get_contents("sozlama/qushlar.txt");
$qush1 = explode("|",$qush)[0];
$qush2 = explode("|",$qush)[1];
$qush3 = explode("|",$qush)[2];
$qush4 = explode("|",$qush)[3];
$qush5 = explode("|",$qush)[4];
$qush6 = explode("|",$qush)[5];
$qush7 = explode("|",$qush)[6];
$txm=file_get_contents("sozlama/tuxum.txt");
$txm1 = explode("|",$txm)[0];
$txm2 = explode("|",$txm)[1];
$txm3 = explode("|",$txm)[2];
$txm4 = explode("|",$txm)[3];
$txm5 = explode("|",$txm)[4];
$txm6 = explode("|",$txm)[5];
$txm7 = explode("|",$txm)[6];
$mnrx = explode("|",$txm)[7];
$asos=file_get_contents("sozlama/asosiy.txt");
$referal = explode("|",$asos)[0];
$minimal = explode("|",$asos)[1];
$tkanal = explode("|",$asos)[2];
$adus = explode("|",$asos)[3];
$pul = explode("|",$asos)[4];
$refpul = explode("|",$asos)[5];
$kredit = explode("|",$asos)[6];
$menu=file_get_contents("sozlama/menyu.txt");
$key1 = explode("|",$menu)[0];
$key2 = explode("|",$menu)[1];
$key3 = explode("|",$menu)[2];
$key4 = explode("|",$menu)[3];
$key5 = explode("|",$menu)[4];
$key6 = explode("|",$menu)[5];
$key7 = explode("|",$menu)[6];
$start = explode("|",$menu)[7];
$stat=file_get_contents("stat/info.txt");
$kir = explode("|",$stat)[0];
$ciq = explode("|",$stat)[1];
$ikun = explode("|",$stat)[2];
$okun = explode("|",$stat)[3];
$komisa = explode("|",$stat)[4];
$botcard = explode("|",$stat)[5];
$bukun=file_get_contents("stat/kun.txt");
$admins=file_get_contents("stat/admins.txt");
$admin = explode("\n", $admins);
array_push($admin,$builder24);
$chans=file_get_contents("sozlama/kanal.txt");
$ban = file_get_contents("ban/$fid.txt");
$baza=file_get_contents("stat/odam.txt");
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

if(isset($message)){
$baza=file_get_contents("stat/odam.txt");
if(mb_stripos($baza,$cid)==false){
file_put_contents("stat/odam.txt", "$baza\n$cid");
$stat=file_get_contents("stat/info.txt");
$kir = explode("|",$stat)[0];
$ciq = explode("|",$stat)[1];
$ikun = explode("|",$stat)[2];
$okun = explode("|",$stat)[3];
$komisa = explode("|",$stat)[4];
$botcard = explode("|",$stat)[5];
$plus=$okun+1;
file_put_contents("stat/info.txt",
"$kir|$ciq|$ikun|$plus|$komisa|$botcard");
}}

$main_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"$key1"],['text'=>"$key2"]],
[['text'=>"$key3"],['text'=>"$key4"],['text'=>"$key5"]],
[['text'=>"$key6"],['text'=>"$key7"]],
[['text'=>"👨‍💻 Qo'llab-quvvatlash"]],
]]);

$auksion=json_encode(['inline_keyboard'=>[
    [['callback_data'=>"startauksion",'text'=>"🧑‍⚖️ Auksionni boshlash"]],
    [['url'=>"https://t.me/newauctionbot_action",'text'=>"👀 Auksionni kuzatish"]],
    ]
    ]);

$main_menuad = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"$key1"],['text'=>"$key2"]],
[['text'=>"$key3"],['text'=>"$key4"],['text'=>"$key5"]],
[['text'=>"$key6"],['text'=>"$key7"]],
[['text'=>"👨‍💻 Admin panel"]],
]]);

if(in_array($cid,$admin)){
$menyu = $main_menuad;
}
if(in_array($cid,$admin)){
}else{
$menyu = $main_menu;
}

if($bugun!=$bukun){
$stat=file_get_contents("stat/info.txt");
$kir = explode("|",$stat)[0];
$ciq = explode("|",$stat)[1];
$ikun = explode("|",$stat)[2];
$okun = explode("|",$stat)[3];
$komisa = explode("|",$stat)[4];
$botcard = explode("|",$stat)[5];
$pkun=$ikun + 1;
file_put_contents("stat/info.txt","$kir|$ciq|$pkun|0|$komisa|$botcard");
file_put_contents("stat/kun.txt","$bugun");
}

if(in_array($ccid,$admin)){
$menyus = $main_menuad;
}
if(in_array($ccid,$admin)){
}else{
$menyus = $main_menu;
}

if($tx=="/start" or $text=="◀️ Orqaga"){
bot('sendPhoto',[
'photo'=>"$startphoto ",
'chat_id'=>$cid,
'caption'=>"<b>$start</b>",
'parse_mode'=>"html",
'reply_markup'=>$menyu,
]);
unlink("step/$cid.txt");
exit();
}

if(mb_stripos($text,"/start")!==false){
$refid = explode(" ",$text);
$refid = $refid[1];
if(strlen($refid)>0 and $refid>0){
if($refid == $cid){
bot('sendPhoto',[
'photo'=>"$startphoto ",
'chat_id'=>$cid,
'caption'=>"<b>$start</b>",
'parse_mode'=>"html",
'reply_markup'=>$menyu,
]);
exit();
}else{
if(mb_stripos($baza,"$cid")!==false){
bot('sendPhoto',[
'photo'=>"$startphoto ",
'chat_id'=>$cid,
'caption'=>"<b>$start</b>",
'parse_mode'=>"html",
'reply_markup'=>$menyu,
]);
exit();
}else{
if($refpul=="0"){
}else{
$matn1="Do'stingiz to'liq ro'yxatdan o'tmagunicha sizga referal pul berilmaydi";
}
bot('SendMessage',[
'chat_id'=>$refid,
'text'=>"<b>📳 Sizda yangi taklif mavjud!</b>

$matn1",
'parse_mode'=>'html',
]);
$kirdi=file_get_contents("kabinet/$cid.txt");
$asosiy = explode("|",$kirdi)[0];
$yechish = explode("|",$kirdi)[1];
$qushlar = explode("|",$kirdi)[2];
$odam = explode("|",$kirdi)[3];
$depozit = explode("|",$kirdi)[4];
$daromad = explode("|",$kirdi)[5];
$credit = explode("|",$kirdi)[6];
$tuxum1 = explode("|",$kirdi)[7];
$tuxumv = explode("|",$kirdi)[8];
$tuxum2 = explode("|",$kirdi)[9];
$caqr = explode("|",$kirdi)[10];
file_put_contents("kabinet/$cid.txt","$asosiy|$yechish|$qushlar|$odam|$depozit|$daromad|$credit|$tuxum1|$tuxumv|$tuxum2|$refid");
file_put_contents("step/$cid.id","$refid");
$joinkey = joinchat($cid);
if($joinkey != null){
$kird=file_get_contents("kabinet/$refid.txt");
$asosiy2 = explode("|",$kird)[0];
$yechish2 = explode("|",$kird)[1];
$qushlar2 = explode("|",$kird)[2];
$odam2 = explode("|",$kird)[3];
$depozit2 = explode("|",$kird)[4];
$daromad2 = explode("|",$kird)[5];
$credit2 = explode("|",$kird)[6];
$tuxum12 = explode("|",$kird)[7];
$tuxumv2 = explode("|",$kird)[8];
$tuxum22 = explode("|",$kird)[9];
$caqr2 = explode("|",$kird)[10];
$plus1 = $odam2 + 1;
if($refpul=="0"){
file_put_contents("kabinet/$refid.txt","$asosiy2|$yechish2|$qushlar2|$plus1|$depozit2|$daromad2|$credit2|$tuxum12|$tuxumv2|$tuxum22|$caqr2");
}else{
$plus2 = $asosiy2 + $refpul;
file_put_contents("kabinet/$refid.txt","$plus2|$yechish2|$qushlar2|$plus1|$depozit2|$daromad2|$credit2|$tuxum12|$tuxumv2|$tuxum22|$caqr2");
$matn2="Hisobingizga $refpul $pul qo'shildi!";
}
bot('sendPhoto',[
'photo'=>"$startphoto ",
'chat_id'=>$cid,
'caption'=>"<b>$start</b>",
'parse_mode'=>"html",
'reply_markup'=>$menyu,
]);
bot('SendMessage',[
'chat_id'=>$refid,
'text'=>"$matn2",
'parse_mode'=>'html',
]);
unlink("step/$cid.id");
exit();
}}}}}

if($data == "check"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if(joinchat($ccid)==true){
$refid = file_get_contents("step/$ccid.id");
$cid3 = file_get_contents("step/$ccid.id");
if($refid !=$cid3){
bot('sendPhoto',[
'photo'=>"$startphoto",
'chat_id'=>$cid,
'caption'=>"<b>$start</b>",
'parse_mode'=>"html",
'reply_markup'=>$menyu,
]);
exit();
}else{
$kird=file_get_contents("kabinet/$cid3.txt");
$asosiy = explode("|",$kird)[0];
$yechish = explode("|",$kird)[1];
$qushlar = explode("|",$kird)[2];
$odam = explode("|",$kird)[3];
$depozit = explode("|",$kird)[4];
$daromad = explode("|",$kird)[5];
$credit = explode("|",$kird)[6];
$tuxum1 = explode("|",$kird)[7];
$tuxumv = explode("|",$kird)[8];
$tuxum2 = explode("|",$kird)[9];
$caqr = explode("|",$kird)[10];
$plus1 = $odam + 1;
if($refpul=="0"){
file_put_contents("kabinet/$cid3.txt","$asosiy|$yechish|$qushlar|$plus1|$depozit|$daromad|$credit|$tuxum1|$tuxumv|$tuxum2|$caqr");
}else{
$plus2 = $asosiy + $refpul;
file_put_contents("kabinet/$cid3.txt","$plus2|$yechish|$qushlar|$plus1|$depozit|$daromad|$credit|$tuxum1|$tuxumv|$tuxum2|$caqr");
$matn2="Hisobingizga $refpul $pul qo'shildi!";
}
bot('sendPhoto',[
'photo'=>"$startphoto",
'chat_id'=>$cid,
'caption'=>"<b>$start</b>",
'parse_mode'=>"html",
'reply_markup'=>$menyu,
]);
bot('SendMessage',[
'chat_id'=>$refid,
'text'=>"$matn2",
'parse_mode'=>'html',
]);
unlink("step/$ccid.id");
exit();
}}}

$glob = glob("kabinet/*.*");
foreach($glob as $globa){
if(mb_stripos($globa,".txt")!==false){
$ids = str_replace(["kabinet/",".txt"],["",""],$globa);
$soat = date('h'); $minut = date('i');
$kabin=file_get_contents("kabinet/$ids.txt");
$hozir=file_get_contents("vaqt/$ids.txt");
$time = explode("|",$kabin)[10];
if($hozir != $minut){
$kabin=file_get_contents("kabinet/$ids.txt");
$asosiy = explode("|",$kabin)[0];
$yechish = explode("|",$kabin)[1];
$qushlar = explode("|",$kabin)[2];
$odam = explode("|",$kabin)[3];
$depozit = explode("|",$kabin)[4];
$daromad = explode("|",$kabin)[5];
$credit = explode("|",$kabin)[6];
$tuxum1 = explode("|",$kabin)[7];
$tuxumv = explode("|",$kabin)[8];
$tuxum2 = explode("|",$kabin)[9];
$caqr = explode("|",$kabin)[10];
$plus = $tuxum2 + $tuxumv/60;
file_put_contents("kabinet/$ids.txt",
"$asosiy|$yechish|$qushlar|$odam|$depozit|$daromad|$credit|$tuxum1|$tuxumv|$plus|$caqr");
mkdir("vaqt");
file_put_contents("vaqt/$ids.txt","$minut");
}}}

$admin1_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"⚙ Asosiy sozlamalar"]],
[['text'=>"📢 Kanallar"],['text'=>"📊 Statistika"]],
[['text'=>"🔎 Foydalanuvchini boshqarish"]],
[['text'=>"🎛 Tugmalar"],['text'=>"📋 Matnlar"]],
[['text'=>"📷 Rasmlarni sozlash"]],
[['text'=>"📨 Xabarnoma"],['text'=>"◀️ Orqaga"]],
]]);

if($tx == "👨‍💻 Admin panel" and in_array($cid,$admin)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>👨‍💻 Admin paneliga xush kelibsiz!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}

$admin2_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🕹 Personajni sozlash"]],
[['text'=>"📋 Adminlar"],['text'=>"⚙ Sozlamalar"]],
[['text'=>"#⃣ Bot dizayni"]],
[['text'=>"👨‍💻 Admin panel"]],
]]);

if($tx == "⚙ Asosiy sozlamalar" and in_array($cid,$admin)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⚙ Asosiy sozlamalar bo'limidasiz</b>

Nimani o'zgartiramiz?",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
exit();
}

$personaj = file_get_contents("setting/personaj.txt");
if($tx=="🕹 Personajni sozlash" or $tx=="➕ Создать нового бота"){
if(joinchat($cid)=="true"){
$hisob = file_get_contents("foydalanuvchi/hisob/$cid.txt");
if($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⛏ 1-darajali konchi

Narxi: $qush1 $pul
Soatiga: $txm1 💎</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx1"],['text'=>"📝 Rudani",'callback_data'=>"tuxum1"]],
[['text'=>"✅",'callback_data'=>"shu"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"5⃣",'callback_data'=>"q5"],['text'=>"6⃣",'callback_data'=>"q6"],['text'=>"7⃣",'callback_data'=>"q7"]],
]])
]);
}elseif($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>1-darajali qush

Narxi: $qush1 $pul
Soatiga: $txm1 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx1"],['text'=>"📝 Tuxumni",'callback_data'=>"tuxum1"]],
[['text'=>"✅",'callback_data'=>"shu"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"5⃣",'callback_data'=>"q5"],['text'=>"6⃣",'callback_data'=>"q6"],['text'=>"7⃣",'callback_data'=>"q7"]],
]])
]);
}}}

if($data=="narx1"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","narx1");
}
if($userstep == "narx1"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$qush = file_get_contents("sozlama/qushlar.txt");
$qush1 = explode("|",$qush)[0];
$qush2 = explode("|",$qush)[1];
$qush3 = explode("|",$qush)[2];
$qush4 = explode("|",$qush)[3];
$qush5 = explode("|",$qush)[4];
$qush6 = explode("|",$qush)[5];
$qush7 = explode("|",$qush)[6];
file_put_contents("sozlama/qushlar.txt","$text|$qush2|$qush3|$qush4|$qush5|$qush6|$qush7");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="narx2"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","narx2");
}
if($userstep == "narx2"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$qush = file_get_contents("sozlama/qushlar.txt");
$qush1 = explode("|",$qush)[0];
$qush2 = explode("|",$qush)[1];
$qush3 = explode("|",$qush)[2];
$qush4 = explode("|",$qush)[3];
$qush5 = explode("|",$qush)[4];
$qush6 = explode("|",$qush)[5];
$qush7 = explode("|",$qush)[6];
file_put_contents("sozlama/qushlar.txt","$qush1|$text|$qush3|$qush4|$qush5|$qush6|$qush7");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="narx3"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","narx3");
}
if($userstep == "narx3"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$qush = file_get_contents("sozlama/qushlar.txt");
$qush1 = explode("|",$qush)[0];
$qush2 = explode("|",$qush)[1];
$qush3 = explode("|",$qush)[2];
$qush4 = explode("|",$qush)[3];
$qush5 = explode("|",$qush)[4];
$qush6 = explode("|",$qush)[5];
$qush7 = explode("|",$qush)[6];
file_put_contents("sozlama/qushlar.txt","$qush1|$qush2|$text|$qush4|$qush5|$qush6|$qush7");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="narx4"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","narx4");
}
if($userstep == "narx4"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$qush = file_get_contents("sozlama/qushlar.txt");
$qush1 = explode("|",$qush)[0];
$qush2 = explode("|",$qush)[1];
$qush3 = explode("|",$qush)[2];
$qush4 = explode("|",$qush)[3];
$qush5 = explode("|",$qush)[4];
$qush6 = explode("|",$qush)[5];
$qush7 = explode("|",$qush)[6];
file_put_contents("sozlama/qushlar.txt","$qush1|$qush2|$qush3|$text|$qush5|$qush6|$qush7");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="narx5"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","narx5");
}
if($userstep == "narx5"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$qush = file_get_contents("sozlama/qushlar.txt");
$qush1 = explode("|",$qush)[0];
$qush2 = explode("|",$qush)[1];
$qush3 = explode("|",$qush)[2];
$qush4 = explode("|",$qush)[3];
$qush5 = explode("|",$qush)[4];
$qush6 = explode("|",$qush)[5];
$qush7 = explode("|",$qush)[6];
file_put_contents("sozlama/qushlar.txt","$qush1|$qush2|$qush3|$qush4|$text|$qush6|$qush7");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="narx6"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","narx6");
}
if($userstep == "narx6"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$qush = file_get_contents("sozlama/qushlar.txt");
$qush1 = explode("|",$qush)[0];
$qush2 = explode("|",$qush)[1];
$qush3 = explode("|",$qush)[2];
$qush4 = explode("|",$qush)[3];
$qush5 = explode("|",$qush)[4];
$qush6 = explode("|",$qush)[5];
$qush7 = explode("|",$qush)[6];
file_put_contents("sozlama/qushlar.txt","$qush1|$qush2|$qush3|$qush4|$qush5|$text|$qush7");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="narx7"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","narx7");
}
if($userstep == "narx7"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$qush = file_get_contents("sozlama/qushlar.txt");
$qush1 = explode("|",$qush)[0];
$qush2 = explode("|",$qush)[1];
$qush3 = explode("|",$qush)[2];
$qush4 = explode("|",$qush)[3];
$qush5 = explode("|",$qush)[4];
$qush6 = explode("|",$qush)[5];
$qush7 = explode("|",$qush)[6];
file_put_contents("sozlama/qushlar.txt","$qush1|$qush2|$qush3|$qush4|$qush5|$qush6|$text");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="tuxum1"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tuxum1");
}
if($userstep == "tuxum1"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$txm=file_get_contents("sozlama/tuxum.txt");
$txm1 = explode("|",$txm)[0];
$txm2 = explode("|",$txm)[1];
$txm3 = explode("|",$txm)[2];
$txm4 = explode("|",$txm)[3];
$txm5 = explode("|",$txm)[4];
$txm6 = explode("|",$txm)[5];
$txm7 = explode("|",$txm)[6];
$mnrx = explode("|",$txm)[7];
file_put_contents("sozlama/tuxum.txt","$text|$txm2|$txm3|$txm4|$txm5|$txm6|$txm7|$mnrx");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="tuxum2"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tuxum2");
}
if($userstep == "tuxum2"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$txm=file_get_contents("sozlama/tuxum.txt");
$txm1 = explode("|",$txm)[0];
$txm2 = explode("|",$txm)[1];
$txm3 = explode("|",$txm)[2];
$txm4 = explode("|",$txm)[3];
$txm5 = explode("|",$txm)[4];
$txm6 = explode("|",$txm)[5];
$txm7 = explode("|",$txm)[6];
$mnrx = explode("|",$txm)[7];
file_put_contents("sozlama/tuxum.txt","$txm1|$text|$txm3|$txm4|$txm5|$txm6|$txm7|$mnrx");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="tuxum3"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tuxum3");
}
if($userstep == "tuxum3"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$txm=file_get_contents("sozlama/tuxum.txt");
$txm1 = explode("|",$txm)[0];
$txm2 = explode("|",$txm)[1];
$txm3 = explode("|",$txm)[2];
$txm4 = explode("|",$txm)[3];
$txm5 = explode("|",$txm)[4];
$txm6 = explode("|",$txm)[5];
$txm7 = explode("|",$txm)[6];
$mnrx = explode("|",$txm)[7];
file_put_contents("sozlama/tuxum.txt","$txm1|$txm2|$text|$txm4|$txm5|$txm6|$txm7|$mnrx");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="tuxum4"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tuxum4");
}
if($userstep == "tuxum4"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$txm=file_get_contents("sozlama/tuxum.txt");
$txm1 = explode("|",$txm)[0];
$txm2 = explode("|",$txm)[1];
$txm3 = explode("|",$txm)[2];
$txm4 = explode("|",$txm)[3];
$txm5 = explode("|",$txm)[4];
$txm6 = explode("|",$txm)[5];
$txm7 = explode("|",$txm)[6];
$mnrx = explode("|",$txm)[7];
file_put_contents("sozlama/tuxum.txt","$txm1|$txm2|$txm3|$text|$txm5|$txm6|$txm7|$mnrx");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="tuxum5"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tuxum5");
}
if($userstep == "tuxum5"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$txm=file_get_contents("sozlama/tuxum.txt");
$txm1 = explode("|",$txm)[0];
$txm2 = explode("|",$txm)[1];
$txm3 = explode("|",$txm)[2];
$txm4 = explode("|",$txm)[3];
$txm5 = explode("|",$txm)[4];
$txm6 = explode("|",$txm)[5];
$txm7 = explode("|",$txm)[6];
$mnrx = explode("|",$txm)[7];
file_put_contents("sozlama/tuxum.txt","$txm1|$txm2|$txm3|$txm4|$text|$txm6|$txm7|$mnrx");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="tuxum6"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tuxum6");
}
if($userstep == "tuxum6"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$txm=file_get_contents("sozlama/tuxum.txt");
$txm1 = explode("|",$txm)[0];
$txm2 = explode("|",$txm)[1];
$txm3 = explode("|",$txm)[2];
$txm4 = explode("|",$txm)[3];
$txm5 = explode("|",$txm)[4];
$txm6 = explode("|",$txm)[5];
$txm7 = explode("|",$txm)[6];
$mnrx = explode("|",$txm)[7];
file_put_contents("sozlama/tuxum.txt","$txm1|$txm2|$txm3|$txm4|$txm5|$text|$txm7|$mnrx");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="tuxum7"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tuxum7");
}
if($userstep == "tuxum7"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$txm=file_get_contents("sozlama/tuxum.txt");
$txm1 = explode("|",$txm)[0];
$txm2 = explode("|",$txm)[1];
$txm3 = explode("|",$txm)[2];
$txm4 = explode("|",$txm)[3];
$txm5 = explode("|",$txm)[4];
$txm6 = explode("|",$txm)[5];
$txm7 = explode("|",$txm)[6];
$mnrx = explode("|",$txm)[7];
file_put_contents("sozlama/tuxum.txt","$txm1|$txm2|$txm3|$txm4|$txm5|$txm6|$text|$mnrx");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="q1"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⛏ 1-darajali konchi

Narxi: $qush1 $pul
Soatiga: $txm1 💎</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx1"],['text'=>"📝 Rudani",'callback_data'=>"tuxum1"]],
[['text'=>"✅",'callback_data'=>"shu"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"5⃣",'callback_data'=>"q5"],['text'=>"6⃣",'callback_data'=>"q6"],['text'=>"7⃣",'callback_data'=>"q7"]],
]])
]);
}elseif($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>1-darajali qush

Narxi: $qush1 $pul
Soatiga: $txm1 ta tuxum</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx1"],['text'=>"📝 Tuxumni",'callback_data'=>"tuxum1"]],
[['text'=>"✅",'callback_data'=>"shu"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"5⃣",'callback_data'=>"q5"],['text'=>"6⃣",'callback_data'=>"q6"],['text'=>"7⃣",'callback_data'=>"q7"]],
]])
]);
}}

if($data=="q2"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⛏ 2-darajali konchi

Narxi: $qush2 $pul
Soatiga: $txm2 💎</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx2"],['text'=>"📝 Rudani",'callback_data'=>"tuxum2"]],
[['text'=>"1⃣",'callback_data'=>"q1"],['text'=>"✅",'callback_data'=>"shu"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"5⃣",'callback_data'=>"q5"],['text'=>"6⃣",'callback_data'=>"q6"],['text'=>"7⃣",'callback_data'=>"q7"]],
]])
]);
}elseif($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>2-darajali qush

Narxi: $qush2 $pul
Soatiga: $txm2 ta tuxum</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx2"],['text'=>"📝 Tuxumni",'callback_data'=>"tuxum2"]],
[['text'=>"1⃣",'callback_data'=>"q1"],['text'=>"✅",'callback_data'=>"shu"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"5⃣",'callback_data'=>"q5"],['text'=>"6⃣",'callback_data'=>"q6"],['text'=>"7⃣",'callback_data'=>"q7"]],
]])
]);
}}

if($data=="q3"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⛏ 3-darajali konchi

Narxi: $qush3 $pul
Soatiga: $txm3 💎</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx3"],['text'=>"📝 Tuxumni",'callback_data'=>"tuxum3"]],
[['text'=>"1⃣",'callback_data'=>"q1"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"✅",'callback_data'=>"shu"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"5⃣",'callback_data'=>"q5"],['text'=>"6⃣",'callback_data'=>"q6"],['text'=>"7⃣",'callback_data'=>"q7"]],
]])
]);
}elseif($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>3-darajali qush

Narxi: $qush3 $pul
Soatiga: $txm3 ta tuxum</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx3"],['text'=>"📝 Tuxumni",'callback_data'=>"tuxum3"]],
[['text'=>"1⃣",'callback_data'=>"q1"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"✅",'callback_data'=>"shu"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"5⃣",'callback_data'=>"q5"],['text'=>"6⃣",'callback_data'=>"q6"],['text'=>"7⃣",'callback_data'=>"q7"]],
]])
]);
}} 

// 4
if($data=="q4"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⛏ 4-darajali konchi

Narxi: $qush4 $pul
Soatiga: $txm4 💎</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx4"],['text'=>"📝 Rudani",'callback_data'=>"tuxum4"]],
[['text'=>"1⃣",'callback_data'=>"q1"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"✅",'callback_data'=>"shu"],['text'=>"5⃣",'callback_data'=>"q5"],['text'=>"6⃣",'callback_data'=>"q6"],['text'=>"7⃣",'callback_data'=>"q7"]],
]])
]);
}elseif($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>4-darajali qush

Narxi: $qush4 $pul
Soatiga: $txm4 ta tuxum</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx4"],['text'=>"📝 Tuxumni",'callback_data'=>"tuxum4"]],
[['text'=>"1⃣",'callback_data'=>"q1"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"✅",'callback_data'=>"shu"],['text'=>"5⃣",'callback_data'=>"q5"],['text'=>"6⃣",'callback_data'=>"q6"],['text'=>"7⃣",'callback_data'=>"q7"]],
]])
]);
}} 
// 5
if($data=="q5"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⛏ 5-darajali konchi

Narxi: $qush5 $pul
Soatiga: $txm5 💎</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx5"],['text'=>"📝 Rudani",'callback_data'=>"tuxum5"]],
[['text'=>"1⃣",'callback_data'=>"q1"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"✅",'callback_data'=>"shu"],['text'=>"6⃣",'callback_data'=>"q6"],['text'=>"7⃣",'callback_data'=>"q7"]],
]])
]);
}elseif($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>5-darajali qush

Narxi: $qush5 $pul
Soatiga: $txm5 ta tuxum</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx5"],['text'=>"📝 Tuxumni",'callback_data'=>"tuxum5"]],
[['text'=>"1⃣",'callback_data'=>"q1"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"✅",'callback_data'=>"shu"],['text'=>"6⃣",'callback_data'=>"q6"],['text'=>"7⃣",'callback_data'=>"q7"]],
]])
]);
}} 
//6
if($data=="q6"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⛏ 6-darajali konchi

Narxi: $qush6 $pul
Soatiga: $txm6 💎</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx6"],['text'=>"📝 Rudani",'callback_data'=>"tuxum6"]],
[['text'=>"1⃣",'callback_data'=>"q1"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"5⃣",'callback_data'=>"q5"],['text'=>"✅",'callback_data'=>"shu"],['text'=>"7⃣",'callback_data'=>"q7"]],
]])
]);
}elseif($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>6-darajali qush

Narxi: $qush6 $pul
Soatiga: $txm6 ta tuxum</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx6"],['text'=>"📝 Tuxumni",'callback_data'=>"tuxum6"]],
[['text'=>"1⃣",'callback_data'=>"q1"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"5⃣",'callback_data'=>"q5"],['text'=>"✅",'callback_data'=>"shu"],['text'=>"7⃣",'callback_data'=>"q7"]],
]])
]);
}} 
//7
if($data=="q7"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⛏ 7-darajali konchi

Narxi: $qush7 $pul
Soatiga: $txm7 💎</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx7"],['text'=>"📝 Rudani",'callback_data'=>"tuxum7"]],
[['text'=>"1⃣",'callback_data'=>"q1"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"5⃣",'callback_data'=>"q5"],['text'=>"6⃣",'callback_data'=>"q6"],['text'=>"✅",'callback_data'=>"shu"]],
]])
]);
}elseif($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>7-darajali qush

Narxi: $qush7 $pul
Soatiga: $txm7 ta tuxum</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx7"],['text'=>"📝 Tuxumni",'callback_data'=>"tuxum7"]],
[['text'=>"1⃣",'callback_data'=>"q1"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"5⃣",'callback_data'=>"q5"],['text'=>"6⃣",'callback_data'=>"q6"],['text'=>"✅",'callback_data'=>"shu"]],
]])
]);
}}

if($text == "#⃣ Bot dizayni"){
if(in_array($cid,$admin)){
bot('SendMessage',[
'chat_id'=>$builder24,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⛏ Konchi",'callback_data'=>"dizkonchi"]],
[['text'=>"🐦 Qush",'callback_data'=>"dizqush"]],
]])
]);
exit();
}}

if($text == "📷 Rasmlarni sozlash"){
if(in_array($cid,$admin)){
bot('SendMessage',[
'chat_id'=>$builder24,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⛏ Konchi",'callback_data'=>"photok"]],
[['text'=>"🐦 Qush",'callback_data'=>"photoq"]],
]])
]);
exit();
}}

if($data == "photok"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('SendMessage',[
'chat_id'=>$builder24,
'text'=>"*Rasm: ⛏ Konchi*",
'parse_mode'=>'MarkDown',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("setting/startphoto.txt","https://t.me/AliBuilderNews/3130");
}

if($data == "photoq"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('SendMessage',[
'chat_id'=>$builder24,
'text'=>"*Rasm: 🐦 Qush*",
'parse_mode'=>'MarkDown',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("setting/startphoto.txt","https://t.me/AliBuilderNews/3131");
}

if($data == "dizkonchi"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('SendMessage',[
'chat_id'=>$builder24,
'text'=>"*Personaj: ⛏ Konchi*",
'parse_mode'=>'MarkDown',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("setting/personaj.txt","konchi");
}

if($data == "dizqush"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('SendMessage',[
'chat_id'=>$builder24,
'text'=>"*Personaj: 🐦 Qush*",
'parse_mode'=>'MarkDown',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("setting/personaj.txt","qush");
}

if($text == "📋 Adminlar"){
if(in_array($cid,$admin)){
bot('SendMessage',[
'chat_id'=>$builder24,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📋",'callback_data'=>"list"]],
[['text'=>"➕",'callback_data'=>"add"],['text'=>"🗑",'callback_data'=>"remove"]],
]])
]);
exit();
}}

if($data == "admins"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);	
bot('SendMessage',[
'chat_id'=>$builder24,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📋",'callback_data'=>"list"]],
[['text'=>"➕",'callback_data'=>"add"],['text'=>"🗑",'callback_data'=>"remove"]],
]])
]);
}

if($data == "list"){
$admins=file_get_contents("stat/admins.txt");
$statad=substr_count("$admins","\n");
if($admins!=null){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>📑 Botdagi adminlar ro'yxati:</b>

$admins

<b>Botdagi barcha adminlar:</b> $statad ta",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"admins"]],
]])
]);
}else{
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>Botda adminlar mavjud emas!</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"admins"]],
]])
]);
}}

if($data == "add"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('SendMessage',[
'chat_id'=>$builder24,
'text'=>"*Kerakli ID raqamni kiriting:*",
'parse_mode'=>'MarkDown',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("step/$ccid.txt",'add-admin');
}

if($userstep=="add-admin" and $cid == $builder24){
if($tx=="👨‍💻 Admin panel"){
unlink("step/$cid.step");
}else{
if(is_numeric($text)=="true"){
if($text != $builder24){
file_put_contents("stat/admins.txt","$admins\n$text");
bot('SendMessage',[
'chat_id'=>$builder24,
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
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Ushbu ID bot egasi!</b>",
'parse_mode'=>'html',
]);
exit();
}}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kerakli ID raqamni kiriting:</b>",
'parse_mode'=>'html',
]);
exit();
}}}

if($data == "remove"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('SendMessage',[
'chat_id'=>$builder24,
'text'=>"<b>Kerakli ID raqamni kiriting:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("step/$ccid.txt",'remove-admin');
}

if($userstep == "remove-admin" and $cid == $builder24){
if($tx=="👨‍💻 Admin panel"){
unlink("step/$cid.step");
}else{
if(is_numeric($text)=="true"){
$soni = substr_count($admins,"\n");
if($soni != "1"){
$files=file_get_contents("stat/admins.txt");
$file = str_replace("\n".$text."","",$files);
file_put_contents("stat/admins.txt",$file);
bot('SendMessage',[
'chat_id'=>$builder24,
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
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✅ *$text* adminlikdan olindi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.step");
unlink("stat/admins.txt");
exit();
}}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kerakli ID raqamni kiriting:</b>",
'parse_mode'=>'html',
]);
exit();
}}}

if($data=="oddiy_xabar" and in_array($ccid,$admin)){
$odam=substr_count($baza,"\n");
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>{$odam}ta foydalanuvchiga yuboriladigan xabar matnini yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("step/$ccid.txt","oddiy");
}
if($userstep=="oddiy"){
if($tx=="👨‍💻 Admin panel"){
unlink("step/$cid.txt");
}else{
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>Xabar yuborish boshlandi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
$odam = explode("\n",$baza);
foreach($odam as $odamlar){
$usr=bot("copyMessage",[
'from_chat_id'=>$cid,
'chat_id'=>$odamlar,
'message_id'=>$mid,
]);
}}}
if($usr){
$odam=substr_count($baza,"\n");
bot("sendmessage",[
'chat_id'=>$cid,
'text'=>"<b>{$odam}ta foydalanuvchiga muvaffaqiyatli yuborildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}

if($data=="forward_xabar" and in_array($ccid,$admin)){
$odam=substr_count($baza,"\n");
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>{$odam}ta foydalanuvchiga yuboriladigan xabarni forward shaklida yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("step/$ccid.txt","forward");
}
if($userstep=="forward"){
if($tx=="👨‍💻 Admin panel"){
unlink("step/$cid.txt");
}else{
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>Xabar yuborish boshlandi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
$odam = explode("\n",$baza);
foreach($odam as $odamlar){
$fors=bot("forwardMessage",[
'from_chat_id'=>$cid,
'chat_id'=>$odamlar,
'message_id'=>$mid,
]);
}}}
if($fors){
$odam=substr_count($baza,"\n");
bot("sendmessage",[
'chat_id'=>$cid,
'text'=>"<b>{$odam}ta foydalanuvchiga muvaffaqiyatli yuborildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}

if($data =="obuna_xabar" and in_array($ccid,$admin)){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Kerakli foydalanuvchi ID raqamini yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("step/$ccid.txt","odamtop");
}

if($userstep=="odamtop"){
if($tx=="👨‍💻 Admin panel"){
unlink("step/$cid.txt");
}else{
if(mb_stripos($baza,"$text")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"✅<b>Foydalanuvchi topildi</b>

Yuboriladigan xabarni kiriting:",
'parse_mode'=>"html",
]);
file_put_contents("step/$cid.txt","yubor=$text");
exit();
}else{
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>Ushbu foydalanuvchi botdan foydalanmaydi!</b>",
'parse_mode'=>"html",
]);
exit();
}}}

if(mb_stripos($userstep, "yubor=")!==false){
$ex = explode("=",$userstep);
$odam = $ex[1];
if($tx=="👨‍💻 Admin panel"){
unlink("step/$cid.txt");
}else{
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>Xabar yuborildi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
bot('sendmessage',[
'chat_id'=>$odam,
'text'=>"<b>Adminstrator:</b> $text",
'parse_mode'=>"html",
]);
exit();
}}

if($tx=="📨 Xabarnoma" and in_array($cid,$admin)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>📨 Yuboriladigan xabar turini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=> json_encode([
'inline_keyboard'=>[
[['text'=>"Oddiy xabar",'callback_data'=>"oddiy_xabar"],['text'=>"Forward xabar",'callback_data'=>"forward_xabar"]],
[['text'=>"Bir foydalanuvchiga xabar",'callback_data'=>"obuna_xabar"]],
]])
]);
exit();
}

if($tx=="⚙ Sozlamalar" and in_array($cid,$admin)){
$asos=file_get_contents("sozlama/asosiy.txt");
$referal = explode("|",$asos)[0];
$minimal = explode("|",$asos)[1];
$tkanal = explode("|",$asos)[2];
$admin = explode("|",$asos)[3];
$pul = explode("|",$asos)[4];
$refpul = explode("|",$asos)[5];
$kredit = explode("|",$asos)[6];
if($admin=="null"){
$ads="kiritilmagan";}else{$ads="$admin";}
if($botcard==null){
$card="kiritilmagan";}else{$card="$botcard";}
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>*⃣ Birlamchi sozlamalar bo'limidasiz!</b>

<b>1. Valyuta:</b> $pul
<b>2. Admin useri:</b> $ads
<b>3. Kurs:</b> {$mnrx}ta - 1 $pul
<b>4. Referal narxi:</b> $refpul $pul
<b>5. Cashback foizi:</b> $referal%
<b>6. Pul yechish komisa:</b> $komisa%
<b>7. Minimal pul yechish:</b> $minimal $pul
<b>8. Tolov uchun karta:</b> $card",
'parse_mode'=>"html",
'reply_markup'=> json_encode([
'inline_keyboard'=>[
[['text'=>"1",'callback_data'=>"valyuta_nomi"],['text'=>"2",'callback_data'=>"admin_user"],['text'=>"3",'callback_data'=>"tuxum_kurs"],['text'=>"4",'callback_data'=>"referal_narxi"]],
[['text'=>"5",'callback_data'=>"taklif_narxi"],['text'=>"6",'callback_data'=>"komisa"],['text'=>"7",'callback_data'=>"min_pul"],['text'=>"8",'callback_data'=>"botcard"]],
]])
]);
exit();
}

if($data == "tuxum_kurs"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('SendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("step/$ccid.txt","txmkurs");
}

if($userstep == "txmkurs"){
if($tx=="👨‍💻 Admin panel"){
unlink("step/$cid.txt");
}else{
$txm=file_get_contents("sozlama/tuxum.txt");
$txm1 = explode("|",$txm)[0];
$txm2 = explode("|",$txm)[1];
$txm3 = explode("|",$txm)[2];
$txm4 = explode("|",$txm)[3];
$txm5 = explode("|",$txm)[4];
$txm6 = explode("|",$txm)[5];
$txm7 = explode("|",$txm)[6];
$mnrx = explode("|",$txm)[7];
file_put_contents("sozlama/tuxum.txt","$txm1|$txm2|$txm3|$txm4|$txm5|$txm6|$txm7|$text");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data == "botcard"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('SendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("step/$ccid.txt","botcard");
}

if($userstep == "botcard"){
if($tx=="👨‍💻 Admin panel"){
unlink("step/$cid.txt");
}else{
$stat=file_get_contents("stat/info.txt");
$kir = explode("|",$stat)[0];
$ciq = explode("|",$stat)[1];
$ikun = explode("|",$stat)[2];
$okun = explode("|",$stat)[3];
$komisa = explode("|",$stat)[4];
$botcard = explode("|",$stat)[5];
file_put_contents("stat/info.txt","$kir|$ciq|$ikun|$okun|$komisa|$text");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data == "komisa"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('SendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("step/$ccid.txt","komisa");
}

if($userstep == "komisa"){
if($tx=="👨‍💻 Admin panel"){
unlink("step/$cid.txt");
}else{
$stat=file_get_contents("stat/info.txt");
$kir = explode("|",$stat)[0];
$ciq = explode("|",$stat)[1];
$ikun = explode("|",$stat)[2];
$okun = explode("|",$stat)[3];
$komisa = explode("|",$stat)[4];
$botcard = explode("|",$stat)[5];
file_put_contents("stat/info.txt","$kir|$ciq|$ikun|$okun|$text|$botcard");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data == "admin_user"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('SendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("step/$ccid.txt","admin-user");
}

if($userstep == "admin-user"){
if($tx=="👨‍💻 Admin panel"){
unlink("step/$cid.txt");
}else{
if(mb_stripos($text,"@")!==false){
$asos=file_get_contents("sozlama/asosiy.txt");
$referal = explode("|",$asos)[0];
$minimal = explode("|",$asos)[1];
$tkanal = explode("|",$asos)[2];
$admin = explode("|",$asos)[3];
$pul = explode("|",$asos)[4];
$refpul = explode("|",$asos)[5];
$kredit = explode("|",$asos)[6];
file_put_contents("sozlama/asosiy.txt","$referal|$minimal|$tkanal|$text|$pul|$refpul|$kredit");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Admin user notog'ri kiritildi!

Namuna:</b> @MrDevUz",
'parse_mode'=>'html',
]);
exit();
}}}

if($data=="referal_narxi"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("step/$ccid.txt","refs");
}
if($userstep == "refs"){
if($tx=="👨‍💻 Admin panel"){
unlink("step/$cid.txt");
}else{
$asos=file_get_contents("sozlama/asosiy.txt");
$referal = explode("|",$asos)[0];
$minimal = explode("|",$asos)[1];
$tkanal = explode("|",$asos)[2];
$admin = explode("|",$asos)[3];
$pul = explode("|",$asos)[4];
$refpul = explode("|",$asos)[5];
$kredit = explode("|",$asos)[6];
file_put_contents("sozlama/asosiy.txt","$referal|$minimal|$tkanal|$admin|$pul|$tx|$kredit");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="min_pul"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("step/$ccid.txt","yech");
}
if($userstep == "yech"){
if($tx=="👨‍💻 Admin panel"){
unlink("step/$cid.txt");
}else{
$asos=file_get_contents("sozlama/asosiy.txt");
$referal = explode("|",$asos)[0];
$minimal = explode("|",$asos)[1];
$tkanal = explode("|",$asos)[2];
$admin = explode("|",$asos)[3];
$pul = explode("|",$asos)[4];
$refpul = explode("|",$asos)[5];
$kredit = explode("|",$asos)[6];
file_put_contents("sozlama/asosiy.txt","$referal|$text|$tkanal|$admin|$pul|$refpul|$kredit");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="taklif_narxi"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("step/$ccid.txt","taklif");
}
if($userstep == "taklif" ){
if($tx=="👨‍💻 Admin panel"){
unlink("step/$cid.txt");
}else{
$asos=file_get_contents("sozlama/asosiy.txt");
$referal = explode("|",$asos)[0];
$minimal = explode("|",$asos)[1];
$tkanal = explode("|",$asos)[2];
$admin = explode("|",$asos)[3];
$pul = explode("|",$asos)[4];
$refpul = explode("|",$asos)[5];
$kredit = explode("|",$asos)[6];
file_put_contents("sozlama/asosiy.txt","$text|$minimal|$tkanal|$admin|$pul|$refpul|$kredit");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="valyuta_nomi"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("step/$ccid.txt","valyuta");
}
if($userstep == "valyuta"){
if($tx=="👨‍💻 Admin panel"){
unlink("step/$cid.txt");
}else{
$asos=file_get_contents("sozlama/asosiy.txt");
$referal = explode("|",$asos)[0];
$minimal = explode("|",$asos)[1];
$tkanal = explode("|",$asos)[2];
$admin = explode("|",$asos)[3];
$pul = explode("|",$asos)[4];
$refpul = explode("|",$asos)[5];
$kredit = explode("|",$asos)[6];
file_put_contents("sozlama/asosiy.txt","$referal|$minimal|$tkanal|$admin|$text|$refpul|$kredit");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu
]);
unlink("step/$cid.txt");
exit();
}}

if($tx=="🔎 Foydalanuvchini boshqarish" and in_array($cid,$admin)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kerakli foydalanuvchining ID raqamini yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👨‍💻 Admin panel"]],
]])
]);
file_put_contents("step/$cid.txt","idraqam");
exit();
}

if($userstep=="idraqam"){
if($tx=="👨‍💻 Admin panel"){
unlink("step/$cid.txt");
}else{
if(mb_stripos($baza,"$tx")!==false){
$kabin=file_get_contents("kabinet/$tx.txt");
$xarid = explode("|",$kabin)[0];
$yechish = explode("|",$kabin)[1];
$qushlar = explode("|",$kabin)[2];
$odam = explode("|",$kabin)[3];
$caqr = explode("|",$kabin)[4];
$ban = file_get_contents("ban/$tx.txt");
if($ban == null){
$bans = "🔔 Banlash";
}else{
$bans = "🔕 Bandan olish";
}
bot("sendMessage",[
"chat_id"=>$cid,
"text"=>"┌<b>✅ Foydalanuvchi topildi:</b> <code>$tx</code>
├
<b>├Xaridlar balansi:</b> $xarid $pul
<b>├Yechish balansi:</b> $yechish $pul
<b>├Do'stlari:</b> $odam ta
<b>├Olingan qushlar:</b> $qushlar ta
├
<b>└Kichik loyihada - katta daromad!</b>",
'parse_mode'=>"html",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"$bans",'callback_data'=>"ban=$tx"]],
[['text'=>"➕ Pul qo'shish",'callback_data'=>"plus=$tx"],['text'=>"➖ Pul ayirish",'callback_data'=>"minus=$tx"]],
]])
]); 
unlink("step/$cid.txt");
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Ushbu foydalanuvchi botdan foydalanmaydi!</b>

<i>Qayta yuboring:</i>",
'parse_mode'=>'html',
]);
exit();
}}}

if(mb_stripos($data,"id=")!==false){
$odam=explode("=",$data)[1];
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
$kabin=file_get_contents("kabinet/$odam.txt");
$xarid = explode("|",$kabin)[0];
$yechish = explode("|",$kabin)[1];
$qushlar = explode("|",$kabin)[2];
$dost = explode("|",$kabin)[3];
$caqr = explode("|",$kabin)[4];
$ban = file_get_contents("ban/$odam.txt");
if($ban == null){
$bans = "🔔 Banlash";
}else{
$bans = "🔕 Bandan olish";
}
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"┌<b>✅ Foydalanuvchi topildi:</b> <code>$odam</code>
├
<b>├Xaridlar balansi:</b> $xarid $pul
<b>├Yechish balansi:</b> $yechish $pul
<b>├Do'stlari:</b> $dost ta
<b>├Olingan qushlar:</b> $qushlar ta
├
<b>└Kichik loyihada - katta daromad!</b>",
'parse_mode'=>"html",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"$bans",'callback_data'=>"ban=$odam"]],
[['text'=>"➕ Pul qo'shish",'callback_data'=>"plus=$odam"],['text'=>"➖ Pul ayirish",'callback_data'=>"minus=$odam"]],
]])
]);
unlink("step/$ccid.txt");
}

if(mb_stripos($data,"ban=")!==false){
$odam=explode("=",$data)[1];
$ban = file_get_contents("ban/$odam.txt");
if($builder24 != $odam){
if($ban == "ban"){
unlink("ban/$odam.txt");
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>Foydalanuvchi ($odam) bandan olindi!</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"id=$odam"]],
]])
]);
}else{
file_put_contents("ban/$odam.txt",'ban');
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>Foydalanuvchi ($odam) banlandi!</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"id=$odam"]],
]])
]);
}}else{
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"Asosiy adminni bloklash mumkin emas!",
'show_alert'=>true,
]);
}}

if(mb_stripos($data,"plus=")!==false){
$odam=explode("=",$data)[1];
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'parse_mode'=>"html",
'text'=>"<a href='tg://user?id=$odam'>$odam</a> <b>ning hisobiga qancha pul qo'shmoqchisiz?</b>",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"id=$odam"]]
]])
]);
file_put_contents("step/$ccid.txt","plus=$odam");
}

if(mb_stripos($userstep,"plus=")!==false){
$odam=explode("=",$userstep)[1];
$kab=file_get_contents("kabinet/$odam.txt");
$asosiy = explode("|",$kab)[0];
$yechish = explode("|",$kab)[1];
$qushlar = explode("|",$kab)[2];
$dost = explode("|",$kab)[3];
$depozit = explode("|",$kab)[4];
$daromad = explode("|",$kab)[5];
$credit = explode("|",$kab)[6];
$tuxum1 = explode("|",$kab)[7];
$tuxumv = explode("|",$kab)[8];
$tuxum2 = explode("|",$kab)[9];
$caqr = explode("|",$kab)[10];
$plus1=$asosiy+$tx;$plus2=$depozit+$tx;
file_put_contents("kabinet/$odam.txt",
"$plus1|$yechish|$qushlar|$dost|$plus2|$daromad|$credit|$tuxum1|$tuxumv|$tuxum2|$caqr");
bot('sendMessage',[
'chat_id'=>$odam,
'text'=>"<b>Hisobingizga $tx $pul qo'shildi</b>",
'parse_mode'=>"html",
]);
$kab2=file_get_contents("kabinet/$caqr.txt");
$asosiy2 = explode("|",$kab2)[0];
$yechish2 = explode("|",$kab2)[1];
$qushlar2 = explode("|",$kab2)[2];
$odam2 = explode("|",$kab2)[3];
$depozit2 = explode("|",$kab2)[4];
$daromad2 = explode("|",$kab2)[5];
$credit2 = explode("|",$kab2)[6];
$tuxum12 = explode("|",$kab2)[7];
$tuxumv2 = explode("|",$kab2)[8];
$tuxum22 = explode("|",$kab2)[9];
$caqr2 = explode("|",$kab2)[10];
$plus3=$asosiy2+$tx/100*$referal;
$ok=$tx/100*$referal;
file_put_contents("kabinet/$caqr2.txt","$plus3|$yechish2|$qushlar2|$odam2|$depozit2|$daromad2|$credit2|$tuxum12|$tuxumv2|$tuxum22|$caqr2");
bot('sendMessage',[
'chat_id'=>$caqr,
'text'=>"<b>Do'stingiz hisobini to'ldirgani uchun hisobingizga $ok $pul qo'shildi</b>",
'parse_mode'=>"html",
]);
bot('sendMessage',[
'chat_id'=>$tkanal,
'text'=>"<b>📤 Foydalanuvchi hisobini to'ldirdi!</b>

<b>▫️ Foydalanuvchi:</b> <a href='tg://user?id=$odam'>$odam</a>
<b>▫️ Summa:</b> $tx $pul",
'parse_mode'=>'html',
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔎 Foydalanuvchi",'url'=>"tg://user?id=$odam"]],
]])
]);
$stat=file_get_contents("stat/info.txt");
$kir = explode("|",$stat)[0];
$ciq = explode("|",$stat)[1];
$ikun = explode("|",$stat)[2];
$okun = explode("|",$stat)[3];
$komisa = explode("|",$stat)[4];
$botcard = explode("|",$stat)[5];
$qosh=$kir+$tx;
file_put_contents("stat/info.txt", 
"$qosh|$ciq|$ikun|$okun|$komisa|$botcard");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Foydalanuvchi hisobiga $tx $pul qo'shildi</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}

if(mb_stripos($data,"minus=")!==false){
$odam=explode("=",$data)[1];
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'parse_mode'=>"html",
'text'=>"<a href='tg://user?id=$odam'>$odam</a> <b>ning hisobidan qancha pul ayirmoqchisiz?</b>",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"id=$odam"]]
]])
]);
file_put_contents("step/$ccid.txt","minus=$odam");
}

if(mb_stripos($userstep,"minus=")!==false){
$odam=explode("=",$userstep)[1];
$kab=file_get_contents("kabinet/$odam.txt");
$asosiy = explode("|",$kab)[0];
$yechish = explode("|",$kab)[1];
$qushlar = explode("|",$kab)[2];
$dost = explode("|",$kab)[3];
$depozit = explode("|",$kab)[4];
$daromad = explode("|",$kab)[5];
$credit = explode("|",$kab)[6];
$tuxum1 = explode("|",$kab)[7];
$tuxumv = explode("|",$kab)[8];
$tuxum2 = explode("|",$kab)[9];
$caqr = explode("|",$kab)[10];
$minus1=$asosiy-$tx;$minus2=$depozit-$tx;
file_put_contents("kabinet/$odam.txt",
"$minus1|$yechish|$qushlar|$dost|$minus2|$daromad|$credit|$tuxum1|$tuxumv|$tuxum2|$caqr");
bot('sendMessage',[
'chat_id'=>$odam,
'text'=>"<b>Hisobingizdan $tx $pul olib tashlandi</b>",
'parse_mode'=>"html",
]);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Foydalanuvchi hisobidan $tx $pul olib tashlandi</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}

if($tx == "🎛 Tugmalar" and in_array($cid,$admin)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>🎛 Tugmalarni sozlash bo'limidasiz!</b>

O'zgartirish uchun tanlang:",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"$key1",'callback_data'=>"tugma1"],['text'=>"$key2",'callback_data'=>"tugma2"]],
[['text'=>"$key3",'callback_data'=>"tugma3"],['text'=>"$key4",'callback_data'=>"tugma4"],['text'=>"$key5",'callback_data'=>"tugma5"]],
[['text'=>"$key6",'callback_data'=>"tugma6"],['text'=>"$key7",'callback_data'=>"tugma7"]],
[['text'=>"⚠️ O'z holiga qaytarish",'callback_data'=>"delete"]],
]])
]);
exit();
}

if($data=="tugma1"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tugma1");
}
if($userstep == "tugma1"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$menu=file_get_contents("sozlama/menyu.txt");
$key1 = explode("|",$menu)[0];
$key2 = explode("|",$menu)[1];
$key3 = explode("|",$menu)[2];
$key4 = explode("|",$menu)[3];
$key5 = explode("|",$menu)[4];
$key6 = explode("|",$menu)[5];
$key7 = explode("|",$menu)[6];
$start = explode("|",$menu)[7];
file_put_contents("sozlama/menyu.txt","$text|$key2|$key3|$key4|$key5|$key6|$key7|$start");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="tugma2"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tugma2");
}
if($userstep == "tugma2"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$menu=file_get_contents("sozlama/menyu.txt");
$key1 = explode("|",$menu)[0];
$key2 = explode("|",$menu)[1];
$key3 = explode("|",$menu)[2];
$key4 = explode("|",$menu)[3];
$key5 = explode("|",$menu)[4];
$key6 = explode("|",$menu)[5];
$key7 = explode("|",$menu)[6];
$start = explode("|",$menu)[7];
file_put_contents("sozlama/menyu.txt","$key1|$text|$key3|$key4|$key5|$key6|$key7|$start");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="tugma3"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tugma3");
}
if($userstep == "tugma3"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$menu=file_get_contents("sozlama/menyu.txt");
$key1 = explode("|",$menu)[0];
$key2 = explode("|",$menu)[1];
$key3 = explode("|",$menu)[2];
$key4 = explode("|",$menu)[3];
$key5 = explode("|",$menu)[4];
$key6 = explode("|",$menu)[5];
$key7 = explode("|",$menu)[6];
$start = explode("|",$menu)[7];
file_put_contents("sozlama/menyu.txt","$key1|$key2|$text|$key4|$key5|$key6|$key7|$start");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="tugma4"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tugma4");
}
if($userstep == "tugma4"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$menu=file_get_contents("sozlama/menyu.txt");
$key1 = explode("|",$menu)[0];
$key2 = explode("|",$menu)[1];
$key3 = explode("|",$menu)[2];
$key4 = explode("|",$menu)[3];
$key5 = explode("|",$menu)[4];
$key6 = explode("|",$menu)[5];
$key7 = explode("|",$menu)[6];
$start = explode("|",$menu)[7];
file_put_contents("sozlama/menyu.txt","$key1|$key2|$key3|$text|$key5|$key6|$key7|$start");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="tugma5"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tugma5");
}
if($userstep == "tugma5"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$menu=file_get_contents("sozlama/menyu.txt");
$key1 = explode("|",$menu)[0];
$key2 = explode("|",$menu)[1];
$key3 = explode("|",$menu)[2];
$key4 = explode("|",$menu)[3];
$key5 = explode("|",$menu)[4];
$key6 = explode("|",$menu)[5];
$key7 = explode("|",$menu)[6];
$start = explode("|",$menu)[7];
file_put_contents("sozlama/menyu.txt","$key1|$key2|$key3|$key4|$text|$key6|$key7|$start");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="tugma6"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tugma6");
}
if($userstep == "tugma6"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$menu=file_get_contents("sozlama/menyu.txt");
$key1 = explode("|",$menu)[0];
$key2 = explode("|",$menu)[1];
$key3 = explode("|",$menu)[2];
$key4 = explode("|",$menu)[3];
$key5 = explode("|",$menu)[4];
$key6 = explode("|",$menu)[5];
$key7 = explode("|",$menu)[6];
$start = explode("|",$menu)[7];
file_put_contents("sozlama/menyu.txt","$key1|$key2|$key3|$key4|$key5|$text|$key7|$start");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="tugma7"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","tugma7");
}
if($userstep == "tugma7"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$menu=file_get_contents("sozlama/menyu.txt");
$key1 = explode("|",$menu)[0];
$key2 = explode("|",$menu)[1];
$key3 = explode("|",$menu)[2];
$key4 = explode("|",$menu)[3];
$key5 = explode("|",$menu)[4];
$key6 = explode("|",$menu)[5];
$key7 = explode("|",$menu)[6];
$start = explode("|",$menu)[7];
file_put_contents("sozlama/menyu.txt","$key1|$key2|$key3|$key4|$key5|$key6|$text|$start");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($tx == "📋 Matnlar" and in_array($cid,$admin)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>📋 Matnlar sozlash bo'limidasiz!</b>

O'zgartirish uchun tanlang:",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"START - xabar matni",'callback_data'=>"boshlangich"]],
[['text'=>"⚠️ O'z holiga qaytarish",'callback_data'=>"delete"]],
]])
]);
exit();
}

if($data=="boshlangich"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yangi qiymatni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]])
]);
file_put_contents("step/$ccid.txt","matn1");
}
if($userstep == "matn1"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$menu=file_get_contents("sozlama/menyu.txt");
$key1 = explode("|",$menu)[0];
$key2 = explode("|",$menu)[1];
$key3 = explode("|",$menu)[2];
$key4 = explode("|",$menu)[3];
$key5 = explode("|",$menu)[4];
$key6 = explode("|",$menu)[5];
$key7 = explode("|",$menu)[6];
$start = explode("|",$menu)[7];
file_put_contents("sozlama/menyu.txt","$key1|$key2|$key3|$key4|$key5|$key6|$key7|$text");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="delete"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
unlink("sozlama/asosiy.txt");
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"✅ Asosiy menyu ma'lumotlari qaytarildi!",
'show_alert'=>true,
]);
}

if($tx == "📊 Statistika" and in_array($cid,$admin)){
$stats=substr_count($baza,"\n");
$load = sys_getloadavg();
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>💡 O'rtacha yuklanish:</b> <code>$load[0]</code>

👥 <b>Foydalanuvchilar: $stats ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📑 Hisobotlar",'callback_data'=>"hisobot"]],
[['text'=>"🔁 Yangilash",'callback_data'=>"stats"]],
]])
]);
exit();
}

if($data=="hisobot" ){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
$top10="<b>🏆 TOP10 Investorlarimiz:</b>\n\n";
$daten2 = [];
$rev2 = [];
$fayllar2 = glob("kabinet/*.*");
foreach($fayllar2 as $file2){
if(mb_stripos($file2,".txt")!==false){
$kabinet = file_get_contents($file2);
$value2 = explode("|",$kabinet)[1];
$id2 = str_replace(["kabinet/",".txt"],["",""],$file2);
$daten2[$value2] = $id2;
$rev2[$id2] = $value2;
}
echo $file2;
}
asort($rev2);
$reversed2 = array_reverse($rev2);
for($i2=0;$i2<10;$i2+=1){
$order2 = $i2+1;
$id2 = $daten2["$reversed2[$i2]"];
$top10.= "<b>{$order2}</b>. <a href='tg://user?id={$id2}'>{$id2}</a> - ".$reversed2[$i2]." $pul"."\n";
}
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"$top10",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"stats"]],
]])
]);
}

if($data=="stats"){
$stats=substr_count($baza,"\n");
$load = sys_getloadavg();
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>💡 O'rtacha yuklanish:</b> <code>$load[0]</code>

👥 <b>Foydalanuvchilar: $stats ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📑 Hisobotlar",'callback_data'=>"hisobot"]],
[['text'=>"🔁 Yangilash",'callback_data'=>"stats"]],
]])
]);
}
if($tx == "📢 Kanallar" and in_array($cid,$admin)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>📢 Kanallar sozlash bo'limidasiz!</b>

Nimani o'zgartiramiz?",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📢 Majburiy kanal",'callback_data'=>"majburiy_obuna"]],
[['text'=>"ℹ️ Qo'shimcha kanal",'callback_data'=>"qoshimcha"]],
]])
]);
exit();
}

if($data=="kanallar"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📢 Kanallar sozlash bo'limidasiz!</b>

Nimani o'zgartiramiz?",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📢 Majburiy kanal",'callback_data'=>"majburiy_obuna"]],
[['text'=>"ℹ️ Qo'shimcha kanal",'callback_data'=>"qoshimcha"]],
]])
]);
}

if($data=="majburiy_obuna"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>📢 Majburiy kanallar bo'limidasiz!</b>

Marhamat tanlang:",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➕",'callback_data'=>"majburiy_obuna1"],['text'=>"📋",'callback_data'=>"majburiy_obuna3"],['text'=>"🗑",'callback_data'=>"majburiy_obuna2"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"kanallar"]],
]])
]);
unlink("step/$ccid.txt");
}

if($data=="qoshimcha"){
if($tkanal=="null"){
$ads="kiritilmagan";}else{$ads="$tkanal";}
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>ℹ️ Qo'shimcha kanallar ro'yaxti:

To'lovlar uchun:</b> $ads",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"To'lovlar uchun",'callback_data'=>"tolovlar"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"kanallar"]],
]])
]);
unlink("step/$ccid.txt");
}

if($data=="tolovlar"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>📢 Kerakli kanalni manzilini yuboring:</b>

Namuna: @AvazbeksBlog",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"qoshimcha"]],
]])
]);
file_put_contents("step/$ccid.txt","tolovlar");
}
if($userstep == "tolovlar"){
if(mb_stripos($text, "@")!==false){
$get = bot('getChat',[
'chat_id'=>$text
]);
$types = $get->result->type;
$ch_name = $get->result->title;
$ch_user = $get->result->username;
if(getAdmin($ch_user)== true){
$asos=file_get_contents("sozlama/asosiy.txt");
$referal = explode("|",$asos)[0];
$minimal = explode("|",$asos)[1];
$tkanal = explode("|",$asos)[2];
$admin = explode("|",$asos)[3];
$pul = explode("|",$asos)[4];
$refpul = explode("|",$asos)[5];
$kredit = explode("|",$asos)[6];
file_put_contents("sozlama/asosiy.txt","$referal|$minimal|$text|$admin|$pul|$refpul|$kredit");
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$text - kanal qabul qilindi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Bot ushbu kanalda admin emas!</b>

Admin qilib qayta yuboring:",
'parse_mode'=>'html',
]);
exit();
}}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kanal manzilini to'g'ri yuboring:</b>

Namuna: @AvazbeksBlog",
'parse_mode'=>'html',
]);
exit();
}}

if($data=="majburiy_obuna1"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>📢 Kerakli kanalni manzilini yuboring:</b>

Namuna: @AvazbeksBlog",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"majburiy_obuna"]],
]])
]);
file_put_contents("step/$ccid.txt","majburiy1");
}
if($userstep == "majburiy1"){
if(mb_stripos($text, "@")!==false){
$get = bot('getChat',[
'chat_id'=>$text
]);
$types = $get->result->type;
$ch_name = $get->result->title;
$ch_user = $get->result->username;
if(getAdmin($ch_user)== true){
if($chans == null){
file_put_contents("sozlama/kanal.txt",$text);
}else{
file_put_contents("sozlama/kanal.txt","\n".$text,FILE_APPEND);
}
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$text - kanal qo'shildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Bot ushbu kanalda admin emas!</b>

Admin qilib qayta yuboring:",
'parse_mode'=>'html',
]);
exit();
}}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kanal manzilini to'g'ri yuboring:</b>

Namuna: @AvazbeksBlog",
'parse_mode'=>'html',
]);
exit();
}}

if($data == "majburiy_obuna2"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>O'chiriladigan kanal manzilini yuboring:

Namuna:</b> @AvazbeksBlog",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"majburiy_obuna"]],
]])
]);
file_put_contents("step/$ccid.txt","remove-channel");
exit();
}

if($userstep == "remove-channel"){
if(isset($text)){
if(mb_stripos($text, "@")!==false){
if(mb_stripos($chans, $text)!==false){
$soni = substr_count($chans,"@");
if($soni != "1"){
$files=file_get_contents("sozlama/kanal.txt");
$file = str_replace("\n".$text."","",$files);
file_put_contents("sozlama/kanal.txt",$file);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$text - kanal o'chirildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$text - kanal o'chirildi</b>",
'parse_mode'=>'html',
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
unlink("sozlama/kanal.txt");
exit();
}}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Ro'yxatdan topilmadi!</b>

Qayta urinib ko'ring:",
'parse_mode'=>'html',
]);
exit();
}}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kanal manzilini to'g'ri yuboring:</b>

Namuna: @AvazbeksBlog",
'parse_mode'=>'html',
]);
exit();
}}}

if($data=="majburiy_obuna3"){
if($chans==null){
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
$soni = substr_count($chans,"@");
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"⤵️ <b>Ulangan kanallar ro'yxati</b>

$chans

<b>Ulangan kanallar soni:</b> $soni ta",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"majburiy_obuna"]],
]])
]);
}}

if($tx=="$key1"){
if(joinchat($cid)=="true"){
if($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$key1 - bo'limidasiz, siz bu yerda turli qushlarni sotib olishingiz, tuxumlarni yig'ib olishingiz va qushlaringizni ko'rishingiz mumkin!</b>

⬇️ Quyidagilardan birini tanlang:",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🛒 Qush sotib olish",'callback_data'=>"1"],['text'=>"🥚 Tuxumlar yig'ish",'callback_data'=>"tuxumlar"]],
[['text'=>"🦜 Mening qushlarim",'callback_data'=>"mybirds"]],
]])
]);
}elseif($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$key1 - bo'limidasiz, siz bu yerda turli konchilarni sotib olishingiz, rudalarni yig'ib olishingiz va konchilarni ko'rishingiz mumkin!</b>

⬇️ Quyidagilardan birini tanlang:",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🛒 Konchi sotib olish",'callback_data'=>"1"],['text'=>"💎 Rudalarni yig'ish",'callback_data'=>"tuxumlar"]],
[['text'=>"⛏ Mening konchilarim",'callback_data'=>"mybirds"]],
]])
]);
}}}


if($data=="1"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⛏ $data-Darajali konchi

Narxi: $qush1 $pul
Soatiga: $txm1 💎</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️",'callback_data'=>"7"],['text'=>"➡️",'callback_data'=>"2"]],
[['text'=>"🔵",'callback_data'=>"shu"],['text'=>"2⃣",'callback_data'=>"2"],['text'=>"3⃣",'callback_data'=>"3"],['text'=>"4⃣",'callback_data'=>"4"],['text'=>"5⃣",'callback_data'=>"5"],['text'=>"6⃣",'callback_data'=>"6"],['text'=>"7⃣",'callback_data'=>"7"]],
[['text'=>"➕ Konchi sotib olish",'callback_data'=>"qush=$qush1=$txm1=$data"]],
]])
]);
}elseif($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>$data-Darajali qush

💶 Qush narxi: $qush1 $pul
🥚 Soatiga tuxumlar: $txm1 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️",'callback_data'=>"7"],['text'=>"➡️",'callback_data'=>"2"]],
[['text'=>"🔵",'callback_data'=>"shu"],['text'=>"2⃣",'callback_data'=>"2"],['text'=>"3⃣",'callback_data'=>"3"],['text'=>"4⃣",'callback_data'=>"4"],['text'=>"5⃣",'callback_data'=>"5"],['text'=>"6⃣",'callback_data'=>"6"],['text'=>"7⃣",'callback_data'=>"7"]],
[['text'=>"➕ Qush sotib olish",'callback_data'=>"qush=$qush1=$txm1=$data"]],
]])
]);
}} 
//2
if($data=="2"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⛏ $data-Darajali konchi

Narxi: $qush2 $pul
Soatiga: $txm2 💎</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️",'callback_data'=>"1"],['text'=>"➡️",'callback_data'=>"3"]],
[['text'=>"1⃣",'callback_data'=>"1"],['text'=>"🔵",'callback_data'=>"shu"],['text'=>"3⃣",'callback_data'=>"3"],['text'=>"4⃣",'callback_data'=>"4"],['text'=>"5⃣",'callback_data'=>"5"],['text'=>"6⃣",'callback_data'=>"6"],['text'=>"7⃣",'callback_data'=>"7"]],
[['text'=>"➕ Konchi sotib olish",'callback_data'=>"qush=$qush1=$txm1=$data"]],
]])
]);
}elseif($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>$data-Darajali qush

💶 Qush narxi: $qush2 $pul
🥚 Soatiga tuxumlar: $txm2 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️",'callback_data'=>"1"],['text'=>"➡️",'callback_data'=>"3"]],
[['text'=>"1⃣",'callback_data'=>"1"],['text'=>"🔵",'callback_data'=>"shu"],['text'=>"3⃣",'callback_data'=>"3"],['text'=>"4⃣",'callback_data'=>"4"],['text'=>"5⃣",'callback_data'=>"5"],['text'=>"6⃣",'callback_data'=>"6"],['text'=>"7⃣",'callback_data'=>"7"]],
[['text'=>"➕ Qush sotib olish",'callback_data'=>"qush=$qush1=$txm1=$data"]],
]])
]);
}} 
//3
if($data=="3"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⛏ $data-Darajali konchi

Narxi: $qush3 $pul
Soatiga: $txm3 💎</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️",'callback_data'=>"2"],['text'=>"➡️",'callback_data'=>"4"]],
[['text'=>"1⃣",'callback_data'=>"1"],['text'=>"2⃣",'callback_data'=>"2"],['text'=>"🔵",'callback_data'=>"shu"],['text'=>"4⃣",'callback_data'=>"4"],['text'=>"5⃣",'callback_data'=>"5"],['text'=>"6⃣",'callback_data'=>"6"],['text'=>"7⃣",'callback_data'=>"7"]],
[['text'=>"➕ Konchi sotib olish",'callback_data'=>"qush=$qush1=$txm1=$data"]],
]])
]);
}elseif($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>$data-Darajali qush

💶 Qush narxi: $qush3 $pul
🥚 Soatiga tuxumlar: $txm3 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️",'callback_data'=>"2"],['text'=>"➡️",'callback_data'=>"4"]],
[['text'=>"1⃣",'callback_data'=>"1"],['text'=>"2⃣",'callback_data'=>"2"],['text'=>"🔵",'callback_data'=>"shu"],['text'=>"4⃣",'callback_data'=>"4"],['text'=>"5⃣",'callback_data'=>"5"],['text'=>"6⃣",'callback_data'=>"6"],['text'=>"7⃣",'callback_data'=>"7"]],
[['text'=>"➕ Qush sotib olish",'callback_data'=>"qush=$qush1=$txm1=$data"]],
]])
]);
}} 
//4
if($data=="4"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⛏ $data-Darajali konchi

Narxi: $qush4 $pul
Soatiga: $txm4 💎</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️",'callback_data'=>"3"],['text'=>"➡️",'callback_data'=>"5"]],
[['text'=>"1⃣",'callback_data'=>"1"],['text'=>"2⃣",'callback_data'=>"2"],['text'=>"3⃣",'callback_data'=>"3"],['text'=>"🔵",'callback_data'=>"shu"],['text'=>"5⃣",'callback_data'=>"5"],['text'=>"6⃣",'callback_data'=>"6"],['text'=>"7⃣",'callback_data'=>"7"]],
[['text'=>"➕ Konchi sotib olish",'callback_data'=>"qush=$qush1=$txm1=$data"]],
]])
]);
}elseif($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>$data-Darajali qush

💶 Qush narxi: $qush4 $pul
🥚 Soatiga tuxumlar: $txm4 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️",'callback_data'=>"3"],['text'=>"➡️",'callback_data'=>"5"]],
[['text'=>"1⃣",'callback_data'=>"1"],['text'=>"2⃣",'callback_data'=>"2"],['text'=>"3⃣",'callback_data'=>"3"],['text'=>"🔵",'callback_data'=>"shu"],['text'=>"5⃣",'callback_data'=>"5"],['text'=>"6⃣",'callback_data'=>"6"],['text'=>"7⃣",'callback_data'=>"7"]],
[['text'=>"➕ Qush sotib olish",'callback_data'=>"qush=$qush1=$txm1=$data"]],
]])
]);
}} 
//5
if($data=="5"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⛏ $data-Darajali konchi

Narxi: $qush5 $pul
Soatiga: $txm5 💎</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️",'callback_data'=>"4"],['text'=>"➡️",'callback_data'=>"6"]],
[['text'=>"1⃣",'callback_data'=>"1"],['text'=>"2⃣",'callback_data'=>"2"],['text'=>"3⃣",'callback_data'=>"3"],['text'=>"4⃣",'callback_data'=>"4"],['text'=>"🔵",'callback_data'=>"shu"],['text'=>"6⃣",'callback_data'=>"6"],['text'=>"7⃣",'callback_data'=>"7"]],
[['text'=>"➕ Konchi sotib olish",'callback_data'=>"qush=$qush1=$txm1=$data"]],
]])
]);
}elseif($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>$data-Darajali qush

💶 Qush narxi: $qush5 $pul
🥚 Soatiga tuxumlar: $txm5 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️",'callback_data'=>"4"],['text'=>"➡️",'callback_data'=>"6"]],
[['text'=>"1⃣",'callback_data'=>"1"],['text'=>"2⃣",'callback_data'=>"2"],['text'=>"3⃣",'callback_data'=>"3"],['text'=>"4⃣",'callback_data'=>"4"],['text'=>"🔵",'callback_data'=>"shu"],['text'=>"6⃣",'callback_data'=>"6"],['text'=>"7⃣",'callback_data'=>"7"]],
[['text'=>"➕ Qush sotib olish",'callback_data'=>"qush=$qush1=$txm1=$data"]],
]])
]);
}} 
//6
if($data=="6"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⛏ $data-Darajali konchi

Narxi: $qush6 $pul
Soatiga: $txm6 💎</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️",'callback_data'=>"5"],['text'=>"➡️",'callback_data'=>"7"]],
[['text'=>"1⃣",'callback_data'=>"1"],['text'=>"2⃣",'callback_data'=>"2"],['text'=>"3⃣",'callback_data'=>"3"],['text'=>"4⃣",'callback_data'=>"4"],['text'=>"5⃣",'callback_data'=>"5"],['text'=>"🔵",'callback_data'=>"shu"],['text'=>"7⃣",'callback_data'=>"7"]],
[['text'=>"➕ Konchi sotib olish",'callback_data'=>"qush=$qush1=$txm1=$data"]],
]])
]);
}elseif($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>$data-Darajali qush

💶 Qush narxi: $qush6 $pul
🥚 Soatiga tuxumlar: $txm6 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️",'callback_data'=>"5"],['text'=>"➡️",'callback_data'=>"7"]],
[['text'=>"1⃣",'callback_data'=>"1"],['text'=>"2⃣",'callback_data'=>"2"],['text'=>"3⃣",'callback_data'=>"3"],['text'=>"4⃣",'callback_data'=>"4"],['text'=>"5⃣",'callback_data'=>"5"],['text'=>"🔵",'callback_data'=>"shu"],['text'=>"7⃣",'callback_data'=>"7"]],
[['text'=>"➕ Qush sotib olish",'callback_data'=>"qush=$qush1=$txm1=$data"]],
]])
]);
}} 
//7
if($data=="7"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⛏ $data-Darajali konchi

Narxi: $qush7 $pul
Soatiga: $txm7 💎</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️",'callback_data'=>"6"],['text'=>"➡️",'callback_data'=>"1"]],
[['text'=>"1⃣",'callback_data'=>"1"],['text'=>"2⃣",'callback_data'=>"2"],['text'=>"3⃣",'callback_data'=>"3"],['text'=>"4⃣",'callback_data'=>"4"],['text'=>"5⃣",'callback_data'=>"5"],['text'=>"6⃣",'callback_data'=>"6"],['text'=>"🔵",'callback_data'=>"shu"]],
[['text'=>"➕ Konchi sotib olish",'callback_data'=>"qush=$qush1=$txm1=$data"]],
]])
]);
}elseif($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>$data-Darajali qush

💶 Qush narxi: $qush7 $pul
🥚 Soatiga tuxumlar: $txm7 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️",'callback_data'=>"6"],['text'=>"➡️",'callback_data'=>"1"]],
[['text'=>"1⃣",'callback_data'=>"1"],['text'=>"2⃣",'callback_data'=>"2"],['text'=>"3⃣",'callback_data'=>"3"],['text'=>"4⃣",'callback_data'=>"4"],['text'=>"5⃣",'callback_data'=>"5"],['text'=>"6⃣",'callback_data'=>"6"],['text'=>"🔵",'callback_data'=>"shu"]],
[['text'=>"➕ Qush sotib olish",'callback_data'=>"qush=$qush1=$txm1=$data"]],
]])
]);
}} 


if(mb_stripos($data,"qush=")!==false){
$narx=explode("=",$data)[1];
$tuxum=explode("=",$data)[2];
$daraja=explode("=",$data)[3];
$kabin=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$kabin)[0];
if($asosiy>=$narx){
$hisob=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$hisob)[0];
$yechish = explode("|",$hisob)[1];
$qushlar = explode("|",$hisob)[2];
$odam = explode("|",$hisob)[3];
$depozit = explode("|",$hisob)[4];
$daromad = explode("|",$hisob)[5];
$credit = explode("|",$hisob)[6];
$tuxum1 = explode("|",$hisob)[7];
$tuxumv = explode("|",$hisob)[8];
$tuxum2 = explode("|",$hisob)[9];
$caqr = explode("|",$hisob)[10];
$minus = $asosiy - $narx;
$plus1 = $tuxumv + $tuxum;
$plus2 = $qushlar + 1;
file_put_contents("kabinet/$ccid.txt","$minus|$yechish|$plus2|$odam|$depozit|$daromad|$credit|$tuxum1|$plus1|$tuxum2|$caqr");
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>✅ Siz «$daraja-Darajali»ni sotib oldingiz!</b>",
'parse_mode'=>"html",
]);
}else{
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"⚠ Hisobingizda mablag' yetarli emas!",
'show_alert'=>true,
]);
mkdir("vaqt");
file_put_contents("vaqt/$ccid.txt","$minut");
}}

if($data=="shu"){
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"⚠ Siz shu qushni tanlagansiz!",
'show_alert'=>true,
]);
}

if($data=="tuxumlar"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
if($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>⛏ Sizning daromad ma'lumotlaringiz:

⛏ Barcha konchilar: $qushlar ta
Kunlik rudalaringiz: $kun 💎</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➕ $eggs 💎 rudalarni yig'ish",'callback_data'=>"yigish=$eggs"]],
]])
]);
}elseif($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Sizning daromad ma'lumotlaringiz:

🦜 Barcha qushlar: $qushlar ta
🥚 Kunlik tuxumlar: $kun ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➕ $eggs tuxumlarni yig'ish",'callback_data'=>"yigish=$eggs"]],
]])
]);
}} 


if(mb_stripos($data,"yigish=")!==false){
$egg=explode("=",$data)[1];
$hisob=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$hisob)[0];
$yechish = explode("|",$hisob)[1];
$qushlar = explode("|",$hisob)[2];
$odam = explode("|",$hisob)[3];
$depozit = explode("|",$hisob)[4];
$daromad = explode("|",$hisob)[5];
$credit = explode("|",$hisob)[6];
$tuxum1 = explode("|",$hisob)[7];
$tuxumv = explode("|",$hisob)[8];
$tuxum2 = explode("|",$hisob)[9];
$caqr = explode("|",$hisob)[10];
$plus = $tuxum1 + $egg;
$minus = $tuxum2 - $tuxum2;
file_put_contents("kabinet/$ccid.txt",
"$asosiy|$yechish|$qushlar|$odam|$depozit|$daromad|$credit|$plus|$tuxumv|$minus|$caqr");
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"Siz $egg ta yig'ib oldingiz",
'show_alert'=>true,
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
}

if($data=="mybirds"){
$kabin=file_get_contents("kabinet/$ccid.txt");
$qushlar = explode("|",$kabin)[2];
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"Sizdagi personajlar soni: $qushlar ta",
'show_alert'=>true,
]);
}

if($tx=="$key2"){
if(joinchat($cid)=="true"){
if($personaj=="qush"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>🏦 Barcha yig'ilgan tuxumlarni shu yerda sotishingiz mumkin!

📊 Tuxum valyuta kursi:</b>
$mnrx tuxum - 1 $pul

<i>Tuxumlarni sotiganingizdan so'ng 50% miqdori <b>Xaridlar balansi</b>ga 50% miqdori esa <b>Yechish balansi</b>ga o'tkaziladi</i>

<b>🥚 Sizdagi tuxumlar soni:</b> $tuxum1 ta
<b>🛒 Minimal sotish miqdori:</b> $mnrx ta tuxum",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💰 Tuxumlarni sotish",'callback_data'=>"savdo"]],
]])
]);
}elseif($personaj=="konchi"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>🏦 Barcha yig'ilgan rudalarni shu yerda sotishingiz mumkin!

📊 Ruda valyuta kursi:</b>
$mnrx 💎 - 1 $pul

<i>Tuxumlarni sotiganingizdan so'ng 50% miqdori <b>Xaridlar balansi</b>ga 50% miqdori esa <b>Yechish balansi</b>ga o'tkaziladi</i>

<b>🥚 Sizdagi rudalar soni:</b> $tuxum1 💎
<b>🛒 Minimal sotish miqdori:</b> $mnrx ta 💎",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💰 Rudalarni sotish",'callback_data'=>"savdo"]],
]])
]);
}}}

if($data == "savdo"){
$hisob=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$hisob)[0];
$yechish = explode("|",$hisob)[1];
$qushlar = explode("|",$hisob)[2];
$odam = explode("|",$hisob)[3];
$depozit = explode("|",$hisob)[4];
$daromad = explode("|",$hisob)[5];
$credit = explode("|",$hisob)[6];
$tuxum1 = explode("|",$hisob)[7];
$tuxumv = explode("|",$hisob)[8];
$tuxum2 = explode("|",$hisob)[9];
$caqr = explode("|",$hisob)[10];
if($tuxum1 >= $mnrx){
$pullar = $tuxum1 / $mnrx;
$plus1 = $pullar/2 + $asosiy;
$plus2 = $pullar/2 + $yechish;
$p1 = "$plus1";
$p2 = "$plus2";
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"✅ Tuxumlar muvaffaqiyatli sotildi!

Xaridlar balansi: $p1 $pul
Yechish balansi: $p2 $pul",
'show_alert'=>true,
]);
file_put_contents("kabinet/$ccid.txt","$p1|$p2|$qushlar|$odam|$depozit|$daromad|$credit|0|$tuxumv|$tuxum2|$caqr");
}else{
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"⚠ Minimal sotish miqdori $mnrx ta tuxum",
'show_alert'=>true,
]);
}}

if($tx=="$key3" and joinchat($cid)==true){
$kabin=file_get_contents("kabinet/$cid.txt");
$asosiy = explode("|",$kabin)[0];
$yechish = explode("|",$kabin)[1];
$qushlar = explode("|",$kabin)[2];
$odam = explode("|",$kabin)[3];
$depozit = explode("|",$kabin)[4];
$daromad = explode("|",$kabin)[5];
$credit = explode("|",$kabin)[6];
$tuxum1 = explode("|",$kabin)[7];
$tuxumv = explode("|",$kabin)[8];
$tuxum2 = explode("|",$kabin)[9];
$caqr = explode("|",$kabin)[10];
if($caqr){
$name="<a href='tg://user?id=$caqr'>$caqr</a>";
}else{
$name="Hech kim";
}
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>┌🏛 Sizning botdagi kabinetingiz
├
├ID raqamingiz:</b> <code>$cid</code>
<b>├Xaridlar balansi:</b> $asosiy $pul
<b>├Yechish balansi:</b> $yechish $pul
├
<b>├Do'stlaringiz soni:</b> $odam ta
<b>├Sizni taklif qildi:</b> $name
├
<b>├Sarmoyalaringiz:</b> $depozit $pul
<b>└Daromadlaringiz:</b> $daromad $pul",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📤 Pul kiritish",'callback_data'=>"kiritish"],['text'=>"📥 Pul yechish",'callback_data'=>"yechish"]],
]])
]);
exit();
}

if($data=="kiritish"){
if($botcard==null){
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"⚠ To'lov uchun karta kiritilmagan!",
'show_alert'=>true,
]);
}else{
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Kiritish uchun pul miqdorini yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]]
]])
]);
file_put_contents("step/$ccid.txt","kiritish");
}}

if($userstep=="kiritish"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>📝 To'lov kartangiz raqamini yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]]
]])
]);
file_put_contents("step/$cid.txt","karta=$text");
exit();
}

if(mb_stripos($userstep,"karta=")!==false){
$miqdor=explode("=",$userstep)[1];
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"✅ <b>Ma'lumot qabul qilindi!

💳 Karta:</b> <code>$botcard</code>

Ushbu kartaga $miqdor $pul to'lov qiling va 🔘 To'lov qildim tugmasi orqali tasdiqlang:",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔘 To'lov qildim",'callback_data'=>"qildim=$miqdor=$text"]]
]])
]);
unlink("step/$cid.txt");
exit();
}

if(mb_stripos($data,"qildim=")!==false){
$miqdor=explode("=",$data)[1];
$karta=explode("=",$data)[2];
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📑 To'lovingiz haqidagi chekni yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]]
]])
]);
file_put_contents("step/$ccid.txt","chek=$miqdor=$karta");
exit();
}

if(mb_stripos($userstep, "chek=")!==false){
$ex = explode("=",$userstep);
$miqdor = $ex[1];
$karta = $ex[2];
$photo = $message->photo;
$file = $photo[count($photo)-1]->file_id;
if($text=="◀️ Orqaga"){
unlink("step/$cid.txt");
}else{
bot('sendphoto',[
'chat_id'=>$builder24,
'photo'=>$file,
'caption'=>"<b>Foydalanuvchi hisobini to'ldirmoqchi!

To'lov qilingan karta:</b> $karta
<b>Foydalanuvchi:</b> <a href='tg://user?id=$cid'>$cid</a>
<b>To'lov miqdori:</b> $miqdor $pul",
'disable_web_page_preview'=>true,
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅",'callback_data'=>"on-$cid-$miqdor"],['text'=>"❌",'callback_data'=>"off-$cid-$miqdor"]],
]])
]);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⏳ Sizning so'rovingiz qabul qilindi...</b>

So'rovingiz adminlar tomonidan tekshiriladi va to'g'ri bo'lsa hisobingiz to'ldiriladi!",
'parse_mode'=>'html',
'reply_markup'=>$menyu
]);
unlink("step/$cid.txt");
exit();
}}

if(mb_stripos($data, "on-")!==false){
$ex = explode("-",$data);
$odam = $ex[1];
$miqdor = $ex[2];
$kab=file_get_contents("kabinet/$odam.txt");
$asosiy = explode("|",$kab)[0];
$yechish = explode("|",$kab)[1];
$qushlar = explode("|",$kab)[2];
$dost = explode("|",$kab)[3];
$depozit = explode("|",$kab)[4];
$daromad = explode("|",$kab)[5];
$credit = explode("|",$kab)[6];
$tuxum1 = explode("|",$kab)[7];
$tuxumv = explode("|",$kab)[8];
$tuxum2 = explode("|",$kab)[9];
$caqr = explode("|",$kab)[10];
$plus1=$asosiy+$miqdor;$plus2=$depozit+$miqdor;
file_put_contents("kabinet/$odam.txt",
"$plus1|$yechish|$qushlar|$dost|$plus2|$daromad|$credit|$tuxum1|$tuxumv|$tuxum2|$caqr");
bot('sendMessage',[
'chat_id'=>$odam,
'text'=>"<b>✅ So'rovingiz qabul qilindi!</b>

Hisobingizga $miqdor $pul qo'shildi",
'parse_mode'=>"html",
]);
$kab2=file_get_contents("kabinet/$caqr.txt");
$asosiy2 = explode("|",$kab2)[0];
$yechish2 = explode("|",$kab2)[1];
$qushlar2 = explode("|",$kab2)[2];
$odam2 = explode("|",$kab2)[3];
$depozit2 = explode("|",$kab2)[4];
$daromad2 = explode("|",$kab2)[5];
$credit2 = explode("|",$kab2)[6];
$tuxum12 = explode("|",$kab2)[7];
$tuxumv2 = explode("|",$kab2)[8];
$tuxum22 = explode("|",$kab2)[9];
$caqr2 = explode("|",$kab2)[10];
$plus3=$asosiy2+$miqdor/100*$referal;
$ok=$tx/100*$referal;
file_put_contents("kabinet/$caqr2.txt","$plus3|$yechish2|$qushlar2|$odam2|$depozit2|$daromad2|$credit2|$tuxum12|$tuxumv2|$tuxum22|$caqr2");
bot('sendMessage',[
'chat_id'=>$caqr,
'text'=>"<b>Do'stingiz hisobini to'ldirgani uchun hisobingizga $ok $pul qo'shildi</b>",
'parse_mode'=>"html",
]);
bot('sendMessage',[
'chat_id'=>$tkanal,
'text'=>"<b>📤 Foydalanuvchi hisobini to'ldirdi!</b>

<b>▫️ Foydalanuvchi:</b> <a href='tg://user?id=$odam'>$odam</a>
<b>▫️ Summa:</b> $miqdor $pul</b>",
'parse_mode'=>'html',
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔎 Foydalanuvchi",'url'=>"tg://user?id=$odam"]],
]])
]);
$stat=file_get_contents("stat/info.txt");
$kir = explode("|",$stat)[0];
$ciq = explode("|",$stat)[1];
$ikun = explode("|",$stat)[2];
$okun = explode("|",$stat)[3];
$komisa = explode("|",$stat)[4];
$botcard = explode("|",$stat)[5];
$qosh=$kir+$miqdor;
file_put_contents("stat/info.txt", 
"$qosh|$ciq|$ikun|$okun|$komisa|$botcard");
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Foydalanuvchi hisobiga $miqdor $pul qo'shildi</b>",
'parse_mode'=>"html",
]);
}

if(mb_stripos($data, "off-")!==false){
$ex = explode("-",$data);
$odam = $ex[1];
$miqdor = $ex[2];
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>❌ So'rov bekor qilindi!</b>",
'parse_mode'=>'html',
]);
bot('sendMessage',[
'chat_id'=>$odam,
'text'=>"<b>❌ So'rovingiz bekor qilindi!</b>",
'parse_mode'=>'html',
]);
}

if($data=="yechish"){
$kabin=file_get_contents("kabinet/$ccid.txt");
$hisob = explode("|",$kabin)[0];
$credit = explode("|",$kabin)[6];
if($credit=="0"){
if($minimal>=$hisob){
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"⚠ Minimal yechish narxi $minimal $pul",
'show_alert'=>true,
]);
}else{
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Yechish uchun pul miqdorini yuboring:

Komissiya:</b> $komisa%",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]]
]])
]);
file_put_contents("step/$ccid.txt","yechish");
}}else{
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"⚠ Sizda kredit mavjud!",
'show_alert'=>true,
]);
}}

if($userstep=="yechish"){
if($minimal>$text){
bot("sendMessage",[
'chat_id'=>$cid,
'text'=>"<b>⚠ Minimal yechish narxi:</b> $minimal $pul",
'parse_mode'=>"html",
]);
exit();
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>📝 Yechish uchun kartangiz raqamini yuboring:

Masalan:</b> <code>$botcard</code>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]]
]])
]);
file_put_contents("step/$cid.txt","cards=$text");
exit();
}}

if(mb_stripos($userstep, "cards=")!==false){
$ex = explode("=",$userstep);
$miqdor = $ex[1];
$tolash=$miqdor/100*$komisa+$miqdor;
if($text=="◀️ Orqaga"){
unlink("step/$cid.txt");
}else{
bot('sendMessage',[
'chat_id'=>$builder24,
'text'=>"<b>Foydalanuvchi pul yechib olmoqchi!

To'lash uchun karta:</b> <code>$text</code>
<b>Foydalanuvchi:</b> <a href='tg://user?id=$cid'>$cid</a>
<b>To'lov miqdori:</b> $tolash $pul(-$komisa%)",
'disable_web_page_preview'=>true,
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ To'landi",'callback_data'=>"ons-$cid-$miqdor-$text"],['text'=>"❌ To'lanmadi",'callback_data'=>"offs-$cid-$miqdor"]],
]])
]);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⏳ Pul yechish so'rovingiz qabul qilindi...</b>

So'rovingiz adminlar tomonidan tekshiriladi va pulingiz 24 soat ichida tushurib beriladi!",
'parse_mode'=>'html',
'reply_markup'=>$menyu
]);
unlink("step/$cid.txt");
exit();
}}

if(mb_stripos($data, "ons-")!==false){
$ex = explode("-",$data);
$odam = $ex[1];
$miqdor = $ex[2];
$raqam = $ex[3];
$investor = "$raqam"; 
$ohr = substr($investor,12,16); 
$bow = substr($investor,0,4); 
$investorFun =  "$bow****$ohr";
$kab=file_get_contents("kabinet/$odam.txt");
$asosiy = explode("|",$kab)[0];
$yechish = explode("|",$kab)[1];
$qushlar = explode("|",$kab)[2];
$dost = explode("|",$kab)[3];
$depozit = explode("|",$kab)[4];
$daromad = explode("|",$kab)[5];
$credit = explode("|",$kab)[6];
$tuxum1 = explode("|",$kab)[7];
$tuxumv = explode("|",$kab)[8];
$tuxum2 = explode("|",$kab)[9];
$caqr = explode("|",$kab)[10];
$minus=$asosiy+$miqdor;$plus=$daromad+$miqdor;
file_put_contents("kabinet/$odam.txt",
"$asosiy|$minus|$qushlar|$dost|$depozit|$plus|$credit|$tuxum1|$tuxumv|$tuxum2|$caqr");
$minus=$hisob-$miqdor; $plus=$yechish+$miqdor;
$tolandi=$miqdor/100*$komisa+$miqdor;
bot('sendMessage',[
'chat_id'=>$odam,
'text'=>"<b>✅ Pul yechish uchun so'rovingiz tasdiqlandi!</b>

$tolandi $pul(-$komisa%) kartangizga tushurib berildi, sarmoyalarni biz bilan amalga oshiring",
'parse_mode'=>"html",
]);
bot('sendMessage',[
'chat_id'=>$tkanal,
'text'=>"<b>📤 Foydalanuvchi pul yechib oldi!</b>

<b>▫️ Foydalanuvchi:</b> <a href='tg://user?id=$odam'>$odam</a>
<b>▫️️ Yechilgan summa:</b> $tolandi $pul
<b>▫️ Karta raqam:</b> <code>$investorFun</code>",
'parse_mode'=>'html',
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔎 Foydalanuvchi",'url'=>"tg://user?id=$odam"]],
]])
]);
$stat=file_get_contents("stat/info.txt");
$kir = explode("|",$stat)[0];
$ciq = explode("|",$stat)[1];
$ikun = explode("|",$stat)[2];
$okun = explode("|",$stat)[3];
$komisa = explode("|",$stat)[4];
$botcard = explode("|",$stat)[5];
$qosh=$ciq+$miqdor;
file_put_contents("stat/info.txt", 
"$qosh|$ciq|$ikun|$okun|$komisa|$botcard");
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>Foydalanuvchi puli to'lab berildi</b>",
'parse_mode'=>"html",
]);
}

if(mb_stripos($data, "offs-")!==false){
$ex = explode("-",$data);
$odam = $ex[1];
$miqdor = $ex[2];
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>❌ So'rov bekor qilindi!</b>",
'parse_mode'=>'html',
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>❌ So'rovingiz bekor qilindi!</b>",
'parse_mode'=>'html',
]);
}

if($tx=="$key4" and joinchat($cid)==true){
if($refpul=="0"){
$matn="<b>👥 Hamkorlik dasturi orqali pul ishlash:

💳 Siz hamkorlar orqali quydagilarni olasiz:</b>
1️⃣ Do'stingizni depozitidan 10% miqdorda bonus beriladi

<b>🔗 Sizning referal havolangiz:</b>
<code>https://t.me/$botname?start=$cid</code>

<b>👥 Sizning do'stlaringiz soni:</b> $odam ta";
}else{
$matn="<b>👥 Hamkorlik dasturi orqali pul ishlash:

💳 Siz hamkorlar orqali quydagilarni olasiz:</b>
1️⃣ Xar bir do'stingiz uchun $refpul $pul beriladi,
2️⃣ Do'stingizni depozitidan $referal% miqdorda bonus beriladi

<b>🔗 Sizning referal havolangiz:</b>
<code>https://t.me/$botname?start=$cid</code>

<b>👥 Sizning do'stlaringiz soni:</b> $odam ta";
}
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"$matn",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"↗️ Ulashish",'url'=>"https://t.me/share/url?url=https://t.me/$botname?start=$cid"]]
]])
]);
exit();
}

if($tx=="$key5" and joinchat($cid)==true){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>♻️ Siz bu bo'limda balansingizdagi pullarni almashtirishingiz mumkin!</b>

<i><b>Yechish balansi</b>dagi pullarni <b>Xaridlar balansi</b>ga o'tkaza olasiz va siz bu o'tkazmadan qo'shimcha <b>10% bonus</b> olasiz</i>

📝 Pul miqdorini yozib qoldiring:",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]]
]])
]);
file_put_contents("step/$cid.txt","almashuv");
exit();
}

if($userstep == "almashuv"){
$kab=file_get_contents("kabinet/$cid.txt");
$asosiy = explode("|",$kab)[0];
$yechish = explode("|",$kab)[1];
$qushlar = explode("|",$kab)[2];
$dost = explode("|",$kab)[3];
$depozit = explode("|",$kab)[4];
$daromad = explode("|",$kab)[5];
$credit = explode("|",$kab)[6];
$tuxum1 = explode("|",$kab)[7];
$tuxumv = explode("|",$kab)[8];
$tuxum2 = explode("|",$kab)[9];
$caqr = explode("|",$kab)[10];
if($yechish>=$text){
if($tx=="◀️ Orqaga"){
unlink("step/$cid.txt");
}else{
$plus=$asosiy+$tx/100*10+$tx;
$minus=$yechish-$tx;
file_put_contents("kabinet/$cid.txt",
"$plus|$minus|$qushlar|$dost|$depozit|$daromad|$credit|$tuxum1|$tuxumv|$tuxum2|$caqr");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✅ Muvaffaqiyatli almashtirildi!</b>

Xaridlar balansiga $plus $pul qo'shildi",
'parse_mode'=>"html",
'reply_markup'=>$menu,
]);
unlink("step/$cid.txt");
exit();
}}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⚠️ Mablag' yetarli emas!</b>",
'parse_mode'=>"html",
]);
exit();
}}

if($tx=="$key6" and joinchat($cid)==true){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>⚠️ Kredit olish imkoniyati o'chirilgan!</b>",
'parse_mode'=>"html",
]);
exit();
}

if($text=="$key7" and joinchat($cid)==true){
$subs = substr_count($baza,"\n");
if($tkanal=="null"){
$dat="callback_data";$ex="yoq1";
}else{
$dat="url";$kanal = str_replace("@","",$tkanal);$ex="t.me/$kanal";
}
if($adus=="null"){
$da="callback_data";$e="yoq2";
}else{
$da="url";$user = str_replace("@","",$adus);$e="t.me/$user";
}
$bank=$kir-$ciq+1000;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>@$botname - Loyiha statistikasi:

👥 Aktiv foydalanuvchilar:</b> $subs ta
<b>👥 Bugun kirgan odamlar:</b> $okun ta

<b>🏦 Botimiz hisobi:</b> $bank $pul
<b>📆 Botimiz ishlamoqda:</b> $ikun kun",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🥇 Depozit(TOP)",'callback_data'=>"depozit"],['text'=>"🥇 Daromad(TOP)",'callback_data'=>"daromad"]],
[['text'=>"🤖 Bot ochish",'url'=>"https://t.me/InvestCreatorBot?start=$builder24"]],
[['text'=>"💳 To'lovlar","$dat"=>"$ex"],['text'=>"☎️ Bog'lanish","$da"=>"$e"]],
[['text'=>"👥 Referal(TOP)",'callback_data'=>"refedor"]],
]])
]);
exit();
}

if($data=="yoq1"){
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"⚠ Kanal ulanmagan",
'show_alert'=>true,
]);
}

if($data=="yoq2"){
bot('answerCallbackQuery',[
'callback_query_id'=>$callid,
'text'=>"⚠ User kiritilmagan",
'show_alert'=>true,
]);
}

if($data=="depozit" ){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
$top10="<b>🏆 TOP10 Pul kititganlar:</b>\n\n";
$daten2 = [];
$rev2 = [];
$fayllar2 = glob("kabinet/*.*");
foreach($fayllar2 as $file2){
if(mb_stripos($file2,".txt")!==false){
$kabinet = file_get_contents($file2);
$value2 = explode("|",$kabinet)[4];
$id2 = str_replace(["kabinet/",".txt"],["",""],$file2);
$daten2[$value2] = $id2;
$rev2[$id2] = $value2;
}
echo $file2;
}
asort($rev2);
$reversed2 = array_reverse($rev2);
for($i2=0;$i2<10;$i2+=1){
$order2 = $i2+1;
$id2 = $daten2["$reversed2[$i2]"];
$top10.= "<b>{$order2}</b>. <a href='tg://user?id={$id2}'>{$id2}</a> - ".$reversed2[$i2]." $pul"."\n";
}
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"$top10",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"malumot"]],
]])
]);
}

if($data=="daromad" ){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
$top10="<b>🏆 TOP10 Pul yechganlar:</b>\n\n";
$daten2 = [];
$rev2 = [];
$fayllar2 = glob("kabinet/*.*");
foreach($fayllar2 as $file2){
if(mb_stripos($file2,".txt")!==false){
$kabinet = file_get_contents($file2);
$value2 = explode("|",$kabinet)[5];
$id2 = str_replace(["kabinet/",".txt"],["",""],$file2);
$daten2[$value2] = $id2;
$rev2[$id2] = $value2;
}
echo $file2;
}
asort($rev2);
$reversed2 = array_reverse($rev2);
for($i2=0;$i2<10;$i2+=1){
$order2 = $i2+1;
$id2 = $daten2["$reversed2[$i2]"];
$top10.= "<b>{$order2}</b>. <a href='tg://user?id={$id2}'>{$id2}</a> - ".$reversed2[$i2]." $pul"."\n";
}
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"$top10",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"malumot"]],
]])
]);
}

if($data=="refedor" ){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
$top10="<b>🏆 TOP10 Referallar:</b>\n\n";
$daten2 = [];
$rev2 = [];
$fayllar2 = glob("kabinet/*.*");
foreach($fayllar2 as $file2){
if(mb_stripos($file2,".txt")!==false){
$kabinet = file_get_contents($file2);
$value2 = explode("|",$kabinet)[3];
$id2 = str_replace(["kabinet/",".txt"],["",""],$file2);
$daten2[$value2] = $id2;
$rev2[$id2] = $value2;
}
echo $file2;
}
asort($rev2);
$reversed2 = array_reverse($rev2);
for($i2=0;$i2<10;$i2+=1){
$order2 = $i2+1;
$id2 = $daten2["$reversed2[$i2]"];
$top10.= "<b>{$order2}</b>. <a href='tg://user?id={$id2}'>{$id2}</a> - ".$reversed2[$i2]." ta"."\n";
}
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"$top10",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"malumot"]],
]])
]);
}

if($data=="malumot"){
$subs = substr_count($baza,"\n");
if($tkanal=="null"){
$dat="callback_data";$ex="yoq1";
}else{
$dat="url";$kanal = str_replace("@","",$tkanal);$ex="t.me/$kanal";
}
if($adus=="null"){
$da="callback_data";$e="yoq2";
}else{
$da="url";$user = str_replace("@","",$adus);$e="t.me/$user";
}
$bank=$kir-$ciq+1000;
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>@$botname - Loyiha statistikasi:

👥 Aktiv foydalanuvchilar:</b> $subs ta
<b>👥 Bugun kirgan odamlar:</b> $okun ta

<b>🏦 Botimiz hisobi:</b> $bank $pul
<b>📆 Botimiz ishlamoqda:</b> $ikun kun",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🥇 Depozit(TOP)",'callback_data'=>"depozit"],['text'=>"🥇 Daromad(TOP)",'callback_data'=>"daromad"]],
[['text'=>"🤖 Bot ochish",'url'=>"https://t.me/InvestCreatorBot?start=$builder24"]],
[['text'=>"💳 To'lovlar","$dat"=>"$ex"],['text'=>"☎️ Bog'lanish","$da"=>"$e"]],
[['text'=>"👥 Referal(TOP)",'callback_data'=>"refedor"]],
]])
]);
}

if($tx=="👨‍💻 Qo'llab-quvvatlash" and joinchat($cid)==true){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>📝 Bot haqida biron bir savolingiz bo'lsa yozib qoldiring:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]])
]);
file_put_contents("step/$cid.txt","suport");
exit();
}

if($userstep=="suport"){
if($tx=="◀️ Orqaga"){
unlink("step/$cid.txt");
}else{
bot('sendMessage',[
'chat_id'=>$builder24,
'text'=>"<b>📨 Yangi murojat keldi:</b> <a href='tg://user?id=$cid'>$cid</a>

<b>📑 Murojat matni:</b> $tx",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"Javob yozish",'callback_data'=>"yozish=$cid"]],
]])
]);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✅ Murojaatingiz yuborildi.</b>

Tez orada javob qaytaramiz!",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
]);
unlink("step/$cid.txt");
exit();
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
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]])
]);
file_put_contents("step/$ccid.txt","otvet=$odam");
exit();
}

if(mb_stripos($userstep, "otvet=")!==false){
$ex = explode("=",$userstep);
$odam = $ex[1];
if($tx=="◀️ Orqaga"){
unlink("step/$cid.txt");
}else{
bot('sendMessage',[
'chat_id'=>$odam,
'text'=>"<b>💌 Admindan xabar keldi:</b>

$tx",
'parse_mode'=>'html',
]);
bot('sendMessage',[
'chat_id'=>$builder24,
'text'=>"<b>Javob yuborildi</b>",
'parse_mode'=>"html",
'reply_markup'=>$menyu,
]);
unlink("step/$cid.txt");
exit();
}}

if(isset($message)){
if(in_array($cid,$admin)){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
]);
unlink("step/$cid.txt");
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"",
'parse_mode'=>'html',
'reply_markup'=>$menyu,
]);
unlink("step/$cid.txt");
}}

if($text=="👨‍⚖ Auksion"){
    step(" ");
    uzanubis($cid,"👨‍⚖️ Auktsion qoidalari:
    ⚜️ Auksionni 1₽dan boshlashingiz mumkun
    ⚜️ Auktsion 2 ta garovga yetganda tugashi mumkin
    ⚜️ Har qanday ishtirokchi oldingi garovni oshirishi va Liderga aylanishi mumkin
    ⚜️ Maksimal o'sish bosqichi-10 rubl
    ⚜️ Garov ko'tarilgandan so'ng, auksion 10 daqiqaga uzaytiriladi
    ⚜️ Taymer nolga yetgandan so'ng, pul oxirgi pul tikgan kishiga o'tkaziladi
    ⚜️ Foydalanuvchi ketma-ket pul tika olmaydi
    ⚜️ Auksion tugaganda g'olib bankni yechish balansiga oladi
    ⚜️ Agar xechkim boshlang'ich garovni buzmasa auksion 12 soatda tugaydi va pullarini 150% qilib yechish balansiga oladi
    
    👨‍⚖ Eng kuchlilar g'alaba qozonadi!",$auksion);
    exit();
    }

if($data=="startauksion"){
    delete();
    if($auksionstart=="start"){
        bot('answerCallbackQuery',[
            'callback_query_id'=>$qid,
            'text'=>"❗Auksion allaqachon boshlangan!",
            'show_alert'=>false,
        ]);
        exit();
    }else{
        if($gamebalans>0){
            bot('answerCallbackQuery',[
                'callback_query_id'=>$qid,
                'text'=>"◀️Botimizga boshlang'ich garov uchun miqdorni yuboring!",
                'show_alert'=>true,
            ]);
            uzanubis($cid,"👉 Auksionni boshlash uchun boshlang'ich garovni kiriting:",$back);
            step("stavka");
            exit();
        }else{
            bot('answerCallbackQuery',[
                'callback_query_id'=>$qid,
                'text'=>"❗O'yin balansida dastlabki garov uchun mablag' yetarli emas!",
                'show_alert'=>false,
            ]);
        }
    }
}
        
        
if($step=="stavka"){
    if(is_numeric($text) and $text>0){
        $tex=$text+1;
        $txt=$text+10;
        for($o=$tex;$o<=$txt;$o++){
            $keyboards[]=["text"=>"$o ₽","callback_data"=>"stavka|$o"];
            $key=array_chunk($keyboards, 5);
            $key[]=[['callback_data'=>"balansim",'text'=>"💳 Mening balansim"]];
            $key[]=[['url'=>"https://t.me/$bot",'text'=>"◀️ Botga Kirish"]];
            $stavki=json_encode(['inline_keyboard'=>$key]);
        }
        uzanubis($auksionkanal,"✅ <a href='tg://user?id=$uid'>$name1</a> auksionni $text ₽ bilan boshladi!",$no);
        $aumid=bot('sendMessage',[
            'chat_id'=>$auksionkanal,
            'text'=>"👨🏻‍⚖️ Auksion
        
            ⚜️ Holati: Boshlangan
            ⏱ Qolgan vaqt: 12:00:00
            💰 Auksion banki: $text rubl
            🔨 Garovlar soni: 1
        
            👑 Lider: <a href='tg://user?id=$uid'>$name1</a> Tikdi $text rubl!
        
            👇 Garovni oshirish uchun miqdorini tanlang:",
            'parse_mode'=>'HTML',
            'reply_markup'=>$stavki
            ])->result->message_id;
            $time=date("H:i",strtotime("+30 minutes"));
            $minus=$gamebalans-$text;
            mysqli_query($db,"UPDATE users SET gamebalans='$minus' WHERE user_id='$uid'");
            uzanubis($cid,"✅ Siz Auksionni $text ₽ bilan boshlab berdingiz!",$menu);
            file_put_contents("admin/last.id","$uid");
            file_put_contents("admin/garov.lar","1");
            file_put_contents("admin/bank.txt",$text);
            file_put_contents("admin/last.stavka","$text");
            file_put_contents("admin/auksion.start","start");
            file_put_contents("admin/auksion.mid","$aumid");
            file_put_contents("admin/auksion.time","$time");
            file_put_contents("admin/hour.txt","12");
            file_put_contents("admin/hour.txt2","10");
            step(" ");
            exit();
        }else{
            uzanubis($cid,"Raqamni kiriting:
            Minimal 1₽",$back);
            exit();
        }
    }
}
}
        
$soat=date("H:i");
$garovv=file_get_contents("admin/garov.lar");
$atime=file_get_contents("admin/auksion.time");
$ho=file_get_contents("admin/hour.txt");
if($soat==$atime and $garovv=="1" and $ho!="0"){
    if(!$ho){
        $ho=12;
    }
    $t=$ho-1;
    file_put_contents("admin/hour.txt",$t);
    $stavka=file_get_contents("admin/last.stavka");
    $last=file_get_contents("admin/last.id");
    $bank=file_get_contents("admin/bank.txt");
    $tex=$stavka+1;
    $txt=$stavka+10;
    for($o=$tex;$o<=$txt;$o++){
        $keyboards[]=["text"=>"$o ₽","callback_data"=>"stavka|$o"];
        $key=array_chunk($keyboards, 5);
        $key[]=[['callback_data'=>"balansim",'text'=>"💳 Mening balansim"]];
        $key[]=[['url'=>"https://t.me/$bot",'text'=>"◀️ Botga Kirish"]];
        $stavki=json_encode(['inline_keyboard'=>$key]);
    }
    $yname = bot ('getChatMember', [
        'chat_id'=> $last,
        'user_id'=> $last
        ])->result->user->first_name;
        bot('editMessageText',[
            'chat_id'=>$auksionkanal,
            'message_id'=>file_get_contents("admin/auksion.mid"),
            'text'=>"👨🏻‍⚖️ Auksion
        
            ⚜️ Holati: Boshlangan
            ⏱ Qolgan vaqt: $t:00:00
            💰 Auksion banki: $bank rubl
            🔨 Garovlar soni: 1
        
            👑 Lider: <a href='tg://user?id=$last'>$yname</a> Tikdi $stavka rubl!
        
            👇 Garovni oshirish uchun miqdorini tanlang:",
            'parse_mode'=>'HTML',
            'reply_markup'=>$stavki
        ]);
        $time=date("H:i",strtotime("+60 minutes"));
        file_put_contents("admin/auksion.time","$time");
        $timme=date("H:i",strtotime("+720 minutes"));
        file_put_contents("admin/auksion.end2","$timme");
    }
        
        
        
    $garovv=file_get_contents("admin/garov.lar");
    $atime=file_get_contents("admin/auksion.time");
    $hoo=file_get_contents("admin/hour.txt2");
    if($soat==$atime and $hoo!="0"){
        if(!$hoo){
            $hoo=10;
        }
        $t=$hoo-1;
        file_put_contents("admin/hour.txt2",$t);
        $stavka=file_get_contents("admin/last.stavka");
        $last=file_get_contents("admin/last.id");
        $bank=file_get_contents("admin/bank.txt");
        $tex=$stavka+1;
        $txt=$stavka+10;
        for($o=$tex;$o<=$txt;$o++){
        $keyboards[]=["text"=>"$o ₽","callback_data"=>"stavka|$o"];
        $key=array_chunk($keyboards, 5);
        $key[]=[['callback_data'=>"balansim",'text'=>"💳 Mening balansim"]];
        $key[]=[['url'=>"https://t.me/$bot",'text'=>"◀️ Botga Kirish"]];
        $stavki=json_encode(['inline_keyboard'=>$key]);
    }
    $yname = bot ('getChatMember', [
        'chat_id'=> $last,
        'user_id'=> $last
        ])->result->user->first_name;
        bot('editMessageText',[
            'chat_id'=>$auksionkanal,
            'message_id'=>file_get_contents("admin/auksion.mid"),
            'text'=>"👨🏻‍⚖️ Auksion
            
            ⚜️ Holati: Boshlangan
            ⏱ Qolgan vaqt: $t:00
            💰 Auksion banki: $bank rubl
            🔨 Garovlar soni: $garovv
        
            👑 Lider: <a href='tg://user?id=$last'>$yname</a> Tikdi $stavka rubl!
        
            👇 Garovni oshirish uchun miqdorini tanlang:",
            'parse_mode'=>'HTML',
            'reply_markup'=>$stavki
        ]);
        $time=date("H:i",strtotime("+1 minutes"));
        file_put_contents("admin/auksion.time","$time");
    }
        
        
        
        
    if(joinchannel($uid)==true){
        if(mb_stripos($data,"stavka|")!==false){
            $stavka=explode("|",$data)[1];
            $last=file_get_contents("admin/last.id");
            if($last==$uid){
                bot('answerCallbackQuery',[
                    'callback_query_id'=>$qid,
                    'text'=>"❗Siz ketma-ket 2 ta garov tikolmaysiz!",
                    'show_alert'=>false,
                ]);
            }else{
                $gamebalanss=$gamebalans+1;
                if($gamebalanss>$stavka){
                    $bankk=file_get_contents("admin/bank.txt");
                    $laststavka=file_get_contents("admin/last.stavka");
                    $garovv=file_get_contents("admin/garov.lar");
                    $garov=$garovv+1;
                    file_put_contents("admin/garov.lar","$garov");
                    file_put_contents("admin/last.stavka","$stavka");
                    $time=date("H:i",strtotime("+1 minutes"));
                    file_put_contents("admin/auksion.time","$time");
                    $timme=date("H:i",strtotime("+10 minutes"));
                    file_put_contents("admin/auksion.end","$timme");
        
                    file_put_contents("admin/last.id","$uid");
                    file_put_contents("admin/hour.txt2","10");
                    $tex=$stavka+1;
                    $txt=$stavka+10;
                    for($o=$tex;$o<=$txt;$o++){

                        $keyboards[]=["text"=>"$o ₽","callback_data"=>"stavka|$o"];
                        $key=array_chunk($keyboards, 5);
                        $key[]=[['callback_data'=>"balansim",'text'=>"💳 Mening balansim"]];
                        $key[]=[['url'=>"https://t.me/$bot",'text'=>"◀️ Botga Kirish"]];
                        $stavki=json_encode(['inline_keyboard'=>$key]);
                    }
                    $bank=$bankk+$stavka;
                    file_put_contents("admin/bank.txt",$bank);
                    bot('editMessageText',[
                        'chat_id'=>$cid,
                        'message_id'=>$mid,
                        'text'=>"👨🏻‍⚖️ Auksion
        
                        ⚜️ Holati: Boshlangan
                        ⏱ Qolgan vaqt: 10:00
                        💰 Auksion banki: $bank rubl
                        🔨 Garovlar soni: $garov
        
                        👑 Lider: <a href='tg://user?id=$uid'>$name1</a> Tikdi $stavka rubl!
        
                        👇 Garovni oshirish uchun miqdorini tanlang:",
                        'parse_mode'=>'HTML',
                        'reply_markup'=>$stavki
                    ]);
                    $minnus=$gamebalans-$stavka;
                    mysqli_query($db,"UPDATE users SET gamebalans='$minnus' WHERE user_id='$uid'");
        
                    uzanubis($auksionkanal,"<a href='tg://user?id=$uid'>$name1</a> Garovni $stavka rublga oshirdi!",$no);
                    exit();
                }else{
                    bot('answerCallbackQuery',[
                        'callback_query_id'=>$qid,
                        'text'=>"❗O'yin balansida dastlabki garov uchun mablag' yetarli emas!",
                        'show_alert'=>false,
                    ]);
                }
            }
        }
    }
    
    
    $end1=file_get_contents("admin/auksion.end2");
    $ho2=file_get_contents("admin/hour.txt");
    if($soat==$end1 or $ho2=="0"){
        if($auksionstart=="start"){
            $last=file_get_contents("admin/last.id");
            $bankk=file_get_contents("admin/bank.txt");
            $laststavka=file_get_contents("admin/last.stavka");
            $winn=$bankk/100*150;
            $result = mysqli_query($db,"SELECT * FROM users WHERE user_id = '$last'");
            $row = mysqli_fetch_assoc($result);
            $gamebalans=$row['balans'];
            $win=$gamebalans+$winn;
            mysqli_query($db,"UPDATE users SET balans='$win' WHERE user_id='$last'");
            $namei= bot ('getChatMember', [
                'chat_id'=> $last,
                'user_id'=> $last
                ])->result->user->first_name;
                uzanubis($auksionkanal,"🧑‍⚖️Auksion Tugadi!
        
                👑Lider: <a href='tg://user?id=$last'>$namei</a> tikdi <b>$laststavka</b> rubl!
                💰Auksion Banki: <b>$bankk</b> ₽!
                💳G'olib auksion bankining 90%ni oldi - <b>$winn</b>₽",$no);
                uzanubis($last,"📢Hurmatli <a href='tg://user?id=$last'>$namei</a> siz <b>🧑‍⚖️Auksionda</b> g'olib bo'ldingiz!
                💰Auksion Banki: <b>$bankk</b> ₽!
                💳Siz auksion bankining 90%ni oldingiz - <b>$winn</b>₽
                🎲O'yin balansingiz: <b>$win</b>₽",$menu);
                bot('deleteMessage',[
                    'chat_id'=>$auksionkanal,
                    'message_id'=>file_get_contents("admin/auksion.mid")
                ]);
                unlink("admin/last.id");
                unlink("admin/garov.lar");
                unlink("admin/bank.txt");
                unlink("admin/last.stavka");
                unlink("admin/auksion.start");
                unlink("admin/auksion.mid");
                unlink("admin/auksion.time");
                unlink("admin/hour.txt");
                unlink("admin/hour.txt2");
                unlink("admin/auksion.end2");
                exit();
            }
        }
        
        $end=file_get_contents("admin/auksion.end");
        $ho=file_get_contents("admin/hour.txt2");
        if($soat==$end or $ho=="0"){
            if($auksionstart=="start"){
                $last=file_get_contents("admin/last.id");
                $bankk=file_get_contents("admin/bank.txt");
                $laststavka=file_get_contents("admin/last.stavka");
                $winn=$bankk/100*90;
                $result = mysqli_query($db,"SELECT * FROM users WHERE user_id = '$last'");
                $row = mysqli_fetch_assoc($result);
                $gamebalans=$row['balans'];
                $win=$gamebalans+$winn;
                mysqli_query($db,"UPDATE users SET balans='$win' WHERE user_id='$last'");
                $namei= bot ('getChatMember', [
                    'chat_id'=> $last,
                    'user_id'=> $last
                    ])->result->user->first_name;
                    uzanubis($auksionkanal,"🧑‍⚖️Auksion Tugadi!
        
                    👑Lider: <a href='tg://user?id=$last'>$namei</a> tikdi <b>$laststavka</b> rubl!
                    💰Auksion Banki: <b>$bankk</b> ₽!
                    💳G'olib auksion bankining 90%ni oldi - <b>$winn</b>₽",$no);
                    uzanubis($last,"📢Hurmatli <a href='tg://user?id=$last'>$namei</a> siz <b>🧑‍⚖️Auksionda</b> g'olib bo'ldingiz!
                    💰Auksion Banki: <b>$bankk</b> ₽!
                    💳Siz auksion bankining 90%ni oldingiz - <b>$winn</b>₽
                    🎲O'yin balansingiz: <b>$win</b>₽",$menu);
                    bot('deleteMessage',[
                        'chat_id'=>$auksionkanal,
                        'message_id'=>file_get_contents("admin/auksion.mid")
                    ]);
                    unlink("admin/last.id");
                    unlink("admin/garov.lar");
                    unlink("admin/bank.txt");
                    unlink("admin/last.stavka");
                    unlink("admin/auksion.start");
                    unlink("admin/auksion.mid");
                    unlink("admin/auksion.time");
                    unlink("admin/hour.txt");
                    unlink("admin/hour.txt2");
                    unlink("admin/auksion.end");
                    exit();
                }
            }
        

?>