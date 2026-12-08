<?php
ob_start();
error_reporting(0);
date_Default_timezone_set('Asia/Tashkent');

define('API_KEY',"API_TOKEN");
$builder24 = "ADMIN_ID";

/* Ma'lumot:

Ushbu kod oldin FermaBot kodi bo'lgan. 
Kodni @VisualCoderUz yangiladi va mukammal konchi bot loyihasini yaratdi.

Kodni 0'dan yozgan dasturchisi: @builder24
KonchiBot'ga aylantirdi: @VisualCoderUz 

Kod @SupperCoderUz kanalida tarqatildi.

Mualliflik huquqi hurmat qilinsin! */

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
$cqid = $update->callback_query->id;
$ccid = $callback->message->chat->id;
$cmid = $callback->message->message_id;
$from_id = $update->message->from->id;
$token = $message->text;
$text = $message->text;
$cid2 = $callback->message->chat->id;
$mid2 = $callback->message->message_id;
$message_id = $callback->message->message_id;
$data = $update->callback_query->data;
$callcid=$update->callback_query->message->chat->id;
$cqid = $update->callback_query->id;
$callfrid = $update->callback_query->from->id;
$botname = bot('getme',['bot'])->result->username;
$botnik = bot('getme',['bot'])->result->first_name;
$bugun = date('d',strtotime("2 hour"));
$soat = date('h');$sekund = date('s');
$minut = date('i');

mkdir("kabinet");
mkdir("sozlama");
mkdir("konchilar");
mkdir("konchilar/$cid");
mkdir("stat");
mkdir("step");
mkdir("ban");

if(!file_exists("konchilar/$cid/1.txt")){
file_put_contents("konchilar/$cid/1.txt","0");
}
if(!file_exists("konchilar/$cid/2.txt")){
file_put_contents("konchilar/$cid/2.txt","0");
}
if(!file_exists("konchilar/$cid/3.txt")){
file_put_contents("konchilar/$cid/3.txt","0");
}
if(!file_exists("konchilar/$cid/4.txt")){
file_put_contents("konchilar/$cid/4.txt","0");
}
if(!file_exists("konchilar/$cid/5.txt")){
file_put_contents("konchilar/$cid/5.txt","0");
}

$konchi_soni1=file_get_contents("konchilar/$cid/1.txt");
$konchi_soni2=file_get_contents("konchilar/$cid/2.txt");
$konchi_soni3=file_get_contents("konchilar/$cid/3.txt");
$konchi_soni4=file_get_contents("konchilar/$cid/4.txt");
$konchi_soni5=file_get_contents("konchilar/$cid/5.txt");

if(!file_exists("sozlama/asosiy.txt")){
file_put_contents("sozlama/asosiy.txt","0|0|null|null|₽|1|off");
#caw|mpul|tch|adm|val|ref|crdt
}
if(file_get_contents("stat/info.txt")){
}else{
file_put_contents("stat/info.txt","0|0|0|0|0|");
#kir|chiq|ikun|1kun|kms|card
}
if(!file_exists("sozlama/menyu.txt")){
file_put_contents("sozlama/menyu.txt","⛏ Konchilar|📤 Sotish|📲 Kabinet|🔗 Referall|🛒 Almashuv|📄 Yordam|📚 Ma'lumot|🖥 Asosiy menyudasiz.|🔄 Almashish|🎁 O'yinlar|kitilmagan.");
#tg1|tg2|tg3|tg4|tg5|tg6|start
}
if(file_get_contents("sozlama/konchi.txt")){
}else{
file_put_contents("sozlama/konchi.txt","10|25|50|100|250");
#1qsh|2qsh|3qsh|4qsh|5qsh|6qsh|7qsh
}
if(file_get_contents("sozlama/olmos.txt")){
}else{
file_put_contents("sozlama/olmos.txt","5|30|65|130|315");
#1qsh|2qsh|3qsh|4qsh|5qsh|6qsh|7qsh|min|mnrx
}
if(file_get_contents("sozlama/rasm-url.txt")){
}else{
file_put_contents("sozlama/rasm-url.txt","https://t.me/WebKoderUz_Baza/78|https://t.me/WebKoderUz_Baza/79|https://t.me/WebKoderUz_Baza/80|https://t.me/WebKoderUz_Baza/81|https://t.me/WebKoderUz_Baza/82");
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

$kabin=file_get_contents("kabinet/$cid.txt");
$asosiy = explode("|",$kabin)[0];
$yechish = explode("|",$kabin)[1];
$konchilar = explode("|",$kabin)[2];
$odam = explode("|",$kabin)[3];
$depozit = explode("|",$kabin)[4];
$daromad = explode("|",$kabin)[5];
$credit = explode("|",$kabin)[6];
$kon1 = explode("|",$kabin)[7];
$konv = explode("|",$kabin)[8];
$kon2 = explode("|",$kabin)[9];
$caqr = explode("|",$kabin)[10];
$konchi = file_get_contents("sozlama/konchi.txt");
$konchi1 = explode("|",$konchi)[0];
$konchi2 = explode("|",$konchi)[1];
$konchi3 = explode("|",$konchi)[2];
$konchi4 = explode("|",$konchi)[3];
$konchi5 = explode("|",$konchi)[4];
$konchi6 = explode("|",$konchi)[5];
$konchi7 = explode("|",$konchi)[6];
$olmos=file_get_contents("sozlama/olmos.txt");
$olmos1 = explode("|",$olmos)[0];
$olmos2 = explode("|",$olmos)[1];
$olmos3 = explode("|",$olmos)[2];
$olmos4 = explode("|",$olmos)[3];
$olmos5 = explode("|",$olmos)[4];
$olmos6 = explode("|",$olmos)[5];
$olmos7 = explode("|",$olmos)[6];
$mnrx = explode("|",$olmos)[7];
$rasm_url = file_get_contents("sozlama/rasm-url.txt");
$rasm_url1 = explode("|",$rasm_url)[0];
$rasm_url2 = explode("|",$rasm_url)[1];
$rasm_url3 = explode("|",$rasm_url)[2];
$rasm_url4 = explode("|",$rasm_url)[3];
$rasm_url5 = explode("|",$rasm_url)[4];
$rasm_url6 = explode("|",$rasm_url)[5];
$rasm_url7 = explode("|",$rasm_url)[6];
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
$key8 = explode("|",$menu)[8];
$key9 = explode("|",$menu)[9];
$botinfo = explode("|",$menu)[10];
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
if(!file_exists("kabinet/$cid.txt")){
file_put_contents("kabinet/$cid.txt","0|0|0|0|0|0|0|0|0|0|$minut|");
#as|ych|qsh|ref|sar|dar|krdt|txm|ktxm|stxm|cqr
}}}

$main_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"$key1"],['text'=>"$key8"]],
[['text'=>"$key3"],['text'=>"$key2"],['text'=>"$key4"]],
[['text'=>"$key6"],['text'=>"$key7"]],
[['text'=>"$key9"]],
]]);

$main_menuad = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"$key1"],['text'=>"$key8"]],
[['text'=>"$key3"],['text'=>"$key2"],['text'=>"$key4"]],
[['text'=>"$key6"],['text'=>"$key7"]],
[['text'=>"$key9"],['text'=>"👨‍💻 Admin panel"]],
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
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$start</b>",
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
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$start</b>",
'parse_mode'=>"html",
'reply_markup'=>$menyu,
]);
exit();
}else{
if(mb_stripos($baza,"$cid")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$start</b>",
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
$konchilar = explode("|",$kirdi)[2];
$odam = explode("|",$kirdi)[3];
$depozit = explode("|",$kirdi)[4];
$daromad = explode("|",$kirdi)[5];
$credit = explode("|",$kirdi)[6];
$kon1 = explode("|",$kirdi)[7];
$konv = explode("|",$kirdi)[8];
$kon2 = explode("|",$kirdi)[9];
$second = explode("|",$kirdi)[10];
$caqr = explode("|",$kirdi)[11];
file_put_contents("kabinet/$cid.txt","$asosiy|$yechish|$konchilar|$odam|$depozit|$daromad|$credit|$kon1|$konv|$kon2|$second|$refid");
file_put_contents("step/$cid.id","$refid");
$joinkey = joinchat($cid);
if($joinkey != null){
$kird=file_get_contents("kabinet/$refid.txt");
$asosiy2 = explode("|",$kird)[0];
$yechish2 = explode("|",$kird)[1];
$konchilar2 = explode("|",$kird)[2];
$odam2 = explode("|",$kird)[3];
$depozit2 = explode("|",$kird)[4];
$daromad2 = explode("|",$kird)[5];
$credit2 = explode("|",$kird)[6];
$kon12 = explode("|",$kird)[7];
$konv2 = explode("|",$kird)[8];
$kon22 = explode("|",$kird)[9];
$second2 = explode("|",$kird)[10];
$caqr2 = explode("|",$kird)[11];
$plus1 = $odam2 + 1;
if($refpul=="0"){
file_put_contents("kabinet/$refid.txt","$asosiy2|$yechish2|$konchilar2|$plus1|$depozit2|$daromad2|$credit2|$kon12|$konv2|$kon22|$second2|$caqr2");
}else{
$plus2 = $asosiy2 + $refpul;
file_put_contents("kabinet/$refid.txt","$plus2|$yechish2|$konchilar2|$plus1|$depozit2|$daromad2|$credit2|$kon12|$konv2|$kon22|$second2|$caqr2");
$matn2="Hisobingizga $refpul $pul qo'shildi!";
}
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$start</b>",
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
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$start</b>",
'parse_mode'=>"html",
'reply_markup'=>$menyus,
]);
exit();
}else{
$kird=file_get_contents("kabinet/$cid3.txt");
$asosiy = explode("|",$kird)[0];
$yechish = explode("|",$kird)[1];
$konchilar = explode("|",$kird)[2];
$odam = explode("|",$kird)[3];
$depozit = explode("|",$kird)[4];
$daromad = explode("|",$kird)[5];
$credit = explode("|",$kird)[6];
$kon1 = explode("|",$kird)[7];
$konv = explode("|",$kird)[8];
$kon2 = explode("|",$kird)[9];
$second = explode("|",$kird)[10];
$caqr = explode("|",$kird)[11];
$plus1 = $odam + 1;
if($refpul=="0"){
file_put_contents("kabinet/$cid3.txt","$asosiy|$yechish|$konchilar|$plus1|$depozit|$daromad|$credit|$kon1|$konv|$kon2|$second|$caqr");
}else{
$plus2 = $asosiy + $refpul;
file_put_contents("kabinet/$cid3.txt","$plus2|$yechish|$konchilar|$plus1|$depozit|$daromad|$credit|$kon1|$konv|$kon2|$second|$caqr");
$matn2="Hisobingizga $refpul $pul qo'shildi!";
}
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>$start</b>",
'parse_mode'=>"html",
'reply_markup'=>$menyus,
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
$minut = date('i');
$kabin=file_get_contents("kabinet/$ids.txt");
$hozir = explode("|",$kabin)[10];
if($hozir != $minut){
$kabin=file_get_contents("kabinet/$ids.txt");
$asosiy = explode("|",$kabin)[0];
$yechish = explode("|",$kabin)[1];
$konchilar = explode("|",$kabin)[2];
$odam = explode("|",$kabin)[3];
$depozit = explode("|",$kabin)[4];
$daromad = explode("|",$kabin)[5];
$credit = explode("|",$kabin)[6];
$kon1 = explode("|",$kabin)[7];
$konv = explode("|",$kabin)[8];
$kon2 = explode("|",$kabin)[9];
$second = explode("|",$kabin)[10];
$caqr = explode("|",$kabin)[11];
$plus = $kon2 + $konv/60;
file_put_contents("kabinet/$ids.txt",
"$asosiy|$yechish|$konchilar|$odam|$depozit|$daromad|$credit|$kon1|$konv|$plus|$minut|$caqr");
}}}

$admin1_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"⚙ Asosiy sozlamalar"]],
[['text'=>"📢 Kanallar"],['text'=>"📊 Statistika"]],
[['text'=>"🔎 Foydalanuvchini boshqarish"]],
[['text'=>"🎛 Tugmalar"],['text'=>"📋 Matnlar"]],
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
[['text'=>"$key1'ni sozlash"]],
[['text'=>"📋 Adminlar"],['text'=>"⚙ Sozlamalar"]],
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

if($tx=="$key1'ni sozlash" and in_array($cid,$admin)){
bot('sendPhoto',[
'photo'=>"$rasm_url1",
'chat_id'=>$cid,
'caption'=>"<b>1-Darajali konchi:

ℹ️ Konchi: Yangi boshlovchi
💶 Konchi narxi: $konchi1 $pul
⏱ Soatiga rudalar: $olmos1 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx1"],['text'=>"📝 rudani",'callback_data'=>"ruda1"]],
[['text'=>"🆙 Rasmini",'callback_data'=>"rasm1"]],
[['text'=>"✅",'callback_data'=>"shu"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"5⃣",'callback_data'=>"q5"]],
]])
]);
exit();
}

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
$konchi = file_get_contents("sozlama/konchi.txt");
$konchi1 = explode("|",$konchi)[0];
$konchi2 = explode("|",$konchi)[1];
$konchi3 = explode("|",$konchi)[2];
$konchi4 = explode("|",$konchi)[3];
$konchi5 = explode("|",$konchi)[4];
$konchi6 = explode("|",$konchi)[5];
$konchi7 = explode("|",$konchi)[6];
file_put_contents("sozlama/konchi.txt","$text|$konchi2|$konchi3|$konchi4|$konchi5|$konchi6|$konchi7");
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
$konchi = file_get_contents("sozlama/konchi.txt");
$konchi1 = explode("|",$konchi)[0];
$konchi2 = explode("|",$konchi)[1];
$konchi3 = explode("|",$konchi)[2];
$konchi4 = explode("|",$konchi)[3];
$konchi5 = explode("|",$konchi)[4];
$konchi6 = explode("|",$konchi)[5];
$konchi7 = explode("|",$konchi)[6];
file_put_contents("sozlama/konchi.txt","$konchi1|$text|$konchi3|$konchi4|$konchi5|$konchi6|$konchi7");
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
$konchi = file_get_contents("sozlama/konchi.txt");
$konchi1 = explode("|",$konchi)[0];
$konchi2 = explode("|",$konchi)[1];
$konchi3 = explode("|",$konchi)[2];
$konchi4 = explode("|",$konchi)[3];
$konchi5 = explode("|",$konchi)[4];
$konchi6 = explode("|",$konchi)[5];
$konchi7 = explode("|",$konchi)[6];
file_put_contents("sozlama/konchi.txt","$konchi1|$konchi2|$text|$konchi4|$konchi5|$konchi6|$konchi7");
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
$konchi = file_get_contents("sozlama/konchi.txt");
$konchi1 = explode("|",$konchi)[0];
$konchi2 = explode("|",$konchi)[1];
$konchi3 = explode("|",$konchi)[2];
$konchi4 = explode("|",$konchi)[3];
$konchi5 = explode("|",$konchi)[4];
$konchi6 = explode("|",$konchi)[5];
$konchi7 = explode("|",$konchi)[6];
file_put_contents("sozlama/konchi.txt","$konchi1|$konchi2|$konchi3|$text|$konchi5|$konchi6|$konchi7");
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
$konchi = file_get_contents("sozlama/konchi.txt");
$konchi1 = explode("|",$konchi)[0];
$konchi2 = explode("|",$konchi)[1];
$konchi3 = explode("|",$konchi)[2];
$konchi4 = explode("|",$konchi)[3];
$konchi5 = explode("|",$konchi)[4];
$konchi6 = explode("|",$konchi)[5];
$konchi7 = explode("|",$konchi)[6];
file_put_contents("sozlama/konchi.txt","$konchi1|$konchi2|$konchi3|$konchi4|$text|$konchi6|$konchi7");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="ruda1"){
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
file_put_contents("step/$ccid.txt","ruda1");
}
if($userstep == "ruda1"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$olmos=file_get_contents("sozlama/olmos.txt");
$olmos1 = explode("|",$olmos)[0];
$olmos2 = explode("|",$olmos)[1];
$olmos3 = explode("|",$olmos)[2];
$olmos4 = explode("|",$olmos)[3];
$olmos5 = explode("|",$olmos)[4];
$olmos6 = explode("|",$olmos)[5];
$olmos7 = explode("|",$olmos)[6];
$mnrx = explode("|",$olmos)[7];
file_put_contents("sozlama/olmos.txt","$text|$olmos2|$olmos3|$olmos4|$olmos5|$olmos6|$olmos7|$mnrx");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="ruda2"){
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
file_put_contents("step/$ccid.txt","ruda2");
}
if($userstep == "ruda2"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$olmos=file_get_contents("sozlama/olmos.txt");
$olmos1 = explode("|",$olmos)[0];
$olmos2 = explode("|",$olmos)[1];
$olmos3 = explode("|",$olmos)[2];
$olmos4 = explode("|",$olmos)[3];
$olmos5 = explode("|",$olmos)[4];
$olmos6 = explode("|",$olmos)[5];
$olmos7 = explode("|",$olmos)[6];
$mnrx = explode("|",$olmos)[7];
file_put_contents("sozlama/olmos.txt","$olmos1|$text|$olmos3|$olmos4|$olmos5|$olmos6|$olmos7|$mnrx");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="ruda3"){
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
file_put_contents("step/$ccid.txt","ruda3");
}
if($userstep == "ruda3"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$txm=file_get_contents("sozlama/olmos.txt");
$olmos1 = explode("|",$olmos)[0];
$olmos2 = explode("|",$olmos)[1];
$olmos3 = explode("|",$olmos)[2];
$olmos4 = explode("|",$olmos)[3];
$olmos5 = explode("|",$olmos)[4];
$olmos6 = explode("|",$olmos)[5];
$olmos7 = explode("|",$olmos)[6];
$mnrx = explode("|",$olmos)[7];
file_put_contents("sozlama/olmos.txt","$olmos1|$olmos2|$text|$olmos4|$olmos5|$olmos6|$olmos7|$mnrx");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="ruda4"){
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
file_put_contents("step/$ccid.txt","ruda4");
}
if($userstep == "ruda4"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$olmos=file_get_contents("sozlama/olmos.txt");
$olmos1 = explode("|",$olmos)[0];
$olmos2 = explode("|",$olmos)[1];
$olmos3 = explode("|",$olmos)[2];
$olmos4 = explode("|",$olmos)[3];
$olmos5 = explode("|",$olmos)[4];
$olmos6 = explode("|",$olmos)[5];
$olmos7 = explode("|",$olmos)[6];
$mnrx = explode("|",$txm)[7];
file_put_contents("sozlama/olmos.txt","$olmos1|$olmos2|$olmos3|$text|$olmos5|$olmos6|$olmos7|$mnrx");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="ruda5"){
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
file_put_contents("step/$ccid.txt","ruda5");
}
if($userstep == "ruda5"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$olmos=file_get_contents("sozlama/olmos.txt");
$olmos1 = explode("|",$olmos)[0];
$olmos2 = explode("|",$olmos)[1];
$olmos3 = explode("|",$olmos)[2];
$olmos4 = explode("|",$olmos)[3];
$olmos5 = explode("|",$olmos)[4];
$olmos6 = explode("|",$olmos)[5];
$olmos7 = explode("|",$olmos)[6];
$mnrx = explode("|",$txm)[7];
file_put_contents("sozlama/olmos.txt","$olmos1|$olmos2|$olmos3|$olmos4|$text|$olmos6|$olmos7|$mnrx");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="rasm1"){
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
file_put_contents("step/$ccid.txt","rasm1");
}
if($userstep == "rasm1"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$rasm_url = file_get_contents("sozlama/rasm-url.txt");
$rasm_url1 = explode("|",$rasm_url)[0];
$rasm_url2 = explode("|",$rasm_url)[1];
$rasm_url3 = explode("|",$rasm_url)[2];
$rasm_url4 = explode("|",$rasm_url)[3];
$rasm_url5 = explode("|",$rasm_url)[4];
file_put_contents("sozlama/rasm-url.txt","$text|$rasm_url2|$rasm_url3|$rasm_url4|$rasm_url5");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="rasm2"){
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
file_put_contents("step/$ccid.txt","rasm2");
}
if($userstep == "rasm2"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$rasm_url = file_get_contents("sozlama/rasm-url.txt");
$rasm_url1 = explode("|",$rasm_url)[0];
$rasm_url2 = explode("|",$rasm_url)[1];
$rasm_url3 = explode("|",$rasm_url)[2];
$rasm_url4 = explode("|",$rasm_url)[3];
$rasm_url5 = explode("|",$rasm_url)[4];
file_put_contents("sozlama/rasm-url.txt","$rasm_url1|$text|$rasm_url3|$rasm_url4|$rasm_url5");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="rasm3"){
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
file_put_contents("step/$ccid.txt","rasm3");
}
if($userstep == "rasm3"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$rasm_url = file_get_contents("sozlama/rasm-url.txt");
$rasm_url1 = explode("|",$rasm_url)[0];
$rasm_url2 = explode("|",$rasm_url)[1];
$rasm_url3 = explode("|",$rasm_url)[2];
$rasm_url4 = explode("|",$rasm_url)[3];
$rasm_url5 = explode("|",$rasm_url)[4];
file_put_contents("sozlama/rasm-url.txt","$rasm_url1|$rasm_url2|$text|$rasm_url4|$rasm_url5");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="rasm4"){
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
file_put_contents("step/$ccid.txt","rasm4");
}
if($userstep == "rasm4"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$rasm_url = file_get_contents("sozlama/rasm-url.txt");
$rasm_url1 = explode("|",$rasm_url)[0];
$rasm_url2 = explode("|",$rasm_url)[1];
$rasm_url3 = explode("|",$rasm_url)[2];
$rasm_url4 = explode("|",$rasm_url)[3];
$rasm_url5 = explode("|",$rasm_url)[4];
file_put_contents("sozlama/rasm-url.txt","$rasm_url1|$rasm_url2|$rasm_url3|$text|$rasm_url5");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin2_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="rasm5"){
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
file_put_contents("step/$ccid.txt","rasm5");
}
if($userstep == "rasm5"){
if($tx=="🗄 Boshqaruv"){
unlink("step/$cid.txt");
}else{
$rasm_url = file_get_contents("sozlama/rasm-url.txt");
$rasm_url1 = explode("|",$rasm_url)[0];
$rasm_url2 = explode("|",$rasm_url)[1];
$rasm_url3 = explode("|",$rasm_url)[2];
$rasm_url4 = explode("|",$rasm_url)[3];
$rasm_url5 = explode("|",$rasm_url)[4];
file_put_contents("sozlama/rasm-url.txt","$rasm_url1|$rasm_url2|$rasm_url3|$rasm_url4|$text");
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
bot('sendPhoto',[
'photo'=>"$rasm_url1",
'chat_id'=>$ccid,
'caption'=>"<b>1-Darajali konchi:

ℹ️ Konchi: Yangi boshlovchi
💶 Konchi narxi: $konchi1 $pul
⏱ Soatiga rudalar: $olmos1 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx1"],['text'=>"📝 rudani",'callback_data'=>"ruda1"]],
[['text'=>"🆙 Rasmini",'callback_data'=>"rasm1"]],
[['text'=>"✅",'callback_data'=>"shu"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"5⃣",'callback_data'=>"q5"]],
]])
]);
}

if($data=="q2"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendPhoto',[
'photo'=>"$rasm_url2",
'chat_id'=>$ccid,
'caption'=>"<b>2-Darajali konchi:

ℹ️ Konchi: Tajribali
💶 Konchi narxi: $konchi2 $pul
⏱ Soatiga rudalar: $olmos2 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx2"],['text'=>"📝 rudani",'callback_data'=>"ruda2"]],
[['text'=>"🆙 Rasmini",'callback_data'=>"rasm2"]],
[['text'=>"1⃣",'callback_data'=>"q1"],['text'=>"✅",'callback_data'=>"shu"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"5⃣",'callback_data'=>"q5"]],
]])
]);
}

if($data=="q3"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendPhoto',[
'photo'=>"$rasm_url3",
'chat_id'=>$ccid,
'caption'=>"<b>3-Darajali konchi:

ℹ️ Konchi: Mutaxasis
💶 Konchi narxi: $konchi3 $pul
⏱ Soatiga rudalar: $olmos3 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx3"],['text'=>"📝 rudani",'callback_data'=>"ruda3"]],
[['text'=>"🆙 Rasmini",'callback_data'=>"rasm3"]],
[['text'=>"1⃣",'callback_data'=>"q1"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"✅",'callback_data'=>"shu"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"5⃣",'callback_data'=>"q5"]],
]])
]);
}

if($data=="q4"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendPhoto',[
'photo'=>"$rasm_url4",
'chat_id'=>$ccid,
'caption'=>"<b>4-Darajali konchi:

ℹ️ Konchi: Pro
💶 Konchi narxi: $konchi4 $pul
⏱ Soatiga rudalar: $olmos4 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx4"],['text'=>"📝 rudani",'callback_data'=>"ruda4"]],
[['text'=>"🆙 Rasmini",'callback_data'=>"rasm4"]],
[['text'=>"1⃣",'callback_data'=>"q1"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"✅",'callback_data'=>"shu"],['text'=>"5⃣",'callback_data'=>"q5"]],
]])
]);
}

if($data=="q5"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendPhoto',[
'photo'=>"$rasm_url5",
'chat_id'=>$ccid,
'caption'=>"<b>5-Darajali konchi:

ℹ️ Konchi: Oligarx
💶 Konchi narxi: $konchi5 $pul
⏱ Soatiga rudalar: $olmos5 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📝 Narxini",'callback_data'=>"narx5"],['text'=>"📝 rudani",'callback_data'=>"ruda5"]],
[['text'=>"🆙 Rasmini",'callback_data'=>"rasm5"]],
[['text'=>"1⃣",'callback_data'=>"q1"],['text'=>"2⃣",'callback_data'=>"q2"],['text'=>"3⃣",'callback_data'=>"q3"],['text'=>"4⃣",'callback_data'=>"q4"],['text'=>"✅",'callback_data'=>"shu"]],
]])
]);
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
<b>3. ruda kursi:</b> {$mnrx}ta - 1 $pul
<b>4. Referal narxi:</b> $refpul $pul
<b>5. Cashback foizi:</b> $referal%
<b>6. Pul yechish komisa:</b> $komisa%
<b>7. Minimal pul yechish:</b> $minimal $pul
<b>8. Tolov uchun karta:</b> $card",
'parse_mode'=>"html",
'reply_markup'=> json_encode([
'inline_keyboard'=>[
[['text'=>"1",'callback_data'=>"valyuta_nomi"],['text'=>"2",'callback_data'=>"admin_user"],['text'=>"3",'callback_data'=>"ruda_kurs"],['text'=>"4",'callback_data'=>"referal_narxi"]],
[['text'=>"5",'callback_data'=>"taklif_narxi"],['text'=>"6",'callback_data'=>"komisa"],['text'=>"7",'callback_data'=>"min_pul"],['text'=>"8",'callback_data'=>"botcard"]],
]])
]);
exit();
}

if($data == "ruda_kurs"){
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
$txm=file_get_contents("sozlama/olmos.txt");
$olmos1 = explode("|",$txm)[0];
$olmos2 = explode("|",$txm)[1];
$olmos3 = explode("|",$txm)[2];
$olmos4 = explode("|",$txm)[3];
$olmos5 = explode("|",$txm)[4];
$olmos6 = explode("|",$txm)[5];
$olmos7 = explode("|",$txm)[6];
$mnrx = explode("|",$txm)[7];
file_put_contents("sozlama/olmos.txt","$olmos1|$olmos2|$olmos3|$olmos4|$olmos5|$olmos6|$olmos7|$text");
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

Namuna:</b> @SupperCoderUz",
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
$konchilar = explode("|",$kabin)[2];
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
<b>├Olingan qushlar:</b> $konchilar ta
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
$konchilar = explode("|",$kabin)[2];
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
<b>├Olingan qushlar:</b> $konchilar ta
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
$konchilar = explode("|",$kab)[2];
$dost = explode("|",$kab)[3];
$depozit = explode("|",$kab)[4];
$daromad = explode("|",$kab)[5];
$credit = explode("|",$kab)[6];
$kon1 = explode("|",$kab)[7];
$konv = explode("|",$kab)[8];
$kon2 = explode("|",$kab)[9];
$second = explode("|",$kab)[10];
$caqr = explode("|",$kan)[11];
$plus1=$asosiy+$tx;$plus2=$depozit+$tx;
file_put_contents("kabinet/$odam.txt",
"$plus1|$yechish|$konchilar|$dost|$plus2|$daromad|$credit|$kon1|$konv|$kon2|$second|$caqr");
bot('sendMessage',[
'chat_id'=>$odam,
'text'=>"<b>Hisobingizga $tx $pul qo'shildi</b>",
'parse_mode'=>"html",
]);
$kab2=file_get_contents("kabinet/$caqr.txt");
$asosiy2 = explode("|",$kab2)[0];
$yechish2 = explode("|",$kab2)[1];
$konchilar2 = explode("|",$kab2)[2];
$odam2 = explode("|",$kab2)[3];
$depozit2 = explode("|",$kab2)[4];
$daromad2 = explode("|",$kab2)[5];
$credit2 = explode("|",$kab2)[6];
$kon12 = explode("|",$kab2)[7];
$konv2 = explode("|",$kab2)[8];
$kon22 = explode("|",$kab2)[9];
$second2 = explode("|",$kab2)[10];
$caqr2 = explode("|",$kab2)[11];
$plus3=$asosiy2+$tx/100*$referal;
$ok=$tx/100*$referal;
file_put_contents("kabinet/$caqr2.txt","$plus3|$yechish2|$konchilar2|$odam2|$depozit2|$daromad2|$credit2|$kon12|$konv2|$kon22|$second2|$caqr2");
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
$konchilar = explode("|",$kab)[2];
$dost = explode("|",$kab)[3];
$depozit = explode("|",$kab)[4];
$daromad = explode("|",$kab)[5];
$credit = explode("|",$kab)[6];
$kon1 = explode("|",$kab)[7];
$konv = explode("|",$kab)[8];
$kon2 = explode("|",$kab)[9];
$second = explode("|",$kab)[10];
$caqr = explode("|",$kab)[11];
$minus1=$asosiy-$tx;$minus2=$depozit-$tx;
file_put_contents("kabinet/$odam.txt",
"$minus1|$yechish|$konchilar|$dost|$minus2|$daromad|$credit|$kon1|$konv|$kon2|$second|$caqr");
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
[['text'=>"$key1",'callback_data'=>"tugma1"],['text'=>"$key8",'callback_data'=>"tugma2"]],
[['text'=>"$key3",'callback_data'=>"tugma3"],['text'=>"$key2",'callback_data'=>"tugma4"],['text'=>"$key4",'callback_data'=>"tugma5"]],
[['text'=>"$key6",'callback_data'=>"tugma6"],['text'=>"$key7",'callback_data'=>"tugma7"]],
[['text'=>"$key9",'callback_data'=>"tugma8"]],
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
$key8 = explode("|",$menu)[8];
$key9 = explode("|",$menu)[9];
$botinfo = explode("|",$menu)[10];
file_put_contents("sozlama/menyu.txt","$text|$key2|$key3|$key4|$key5|$key6|$key7|$start|$key8|$key9|$botinfo");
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
$key8 = explode("|",$menu)[8];
$key9 = explode("|",$menu)[9];
$botinfo = explode("|",$menu)[10];
file_put_contents("sozlama/menyu.txt","$key1|$key2|$key3|$key4|$key5|$key6|$key7|$start|$text|$key9|$botinfo");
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
$key8 = explode("|",$menu)[8];
$key9 = explode("|",$menu)[9];
$botinfo = explode("|",$menu)[10];
file_put_contents("sozlama/menyu.txt","$key1|$key2|$text|$key4|$key5|$key6|$key7|$start|$key8|$key9|$botinfo");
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
$key8 = explode("|",$menu)[8];
$key9 = explode("|",$menu)[9];
$botinfo = explode("|",$menu)[10];
file_put_contents("sozlama/menyu.txt","$key1|$text|$key3|$key4|$key5|$key6|$key7|$start|$key8|$key9|$botinfo");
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
$key8 = explode("|",$menu)[8];
$key9 = explode("|",$menu)[9];
$botinfo = explode("|",$menu)[10];
file_put_contents("sozlama/menyu.txt","$key1|$key2|$key3|$text|$key5|$key6|$key7|$start|$key8|$key9|$botinfo");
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
$key8 = explode("|",$menu)[8];
$key9 = explode("|",$menu)[9];
$botinfo = explode("|",$menu)[10];
file_put_contents("sozlama/menyu.txt","$key1|$key2|$key3|$key4|$key5|$text|$key7|$start|$key8|$key9|$botinfo");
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
$key8 = explode("|",$menu)[8];
$key9 = explode("|",$menu)[9];
$botinfo = explode("|",$menu)[10];
file_put_contents("sozlama/menyu.txt","$key1|$key2|$key3|$key4|$key5|$key6|$text|$start|$key8|$key9|$botinfo");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="tugma8"){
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
file_put_contents("step/$ccid.txt","tugma8");
}
if($userstep == "tugma8"){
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
$key8 = explode("|",$menu)[8];
$key9 = explode("|",$menu)[9];
$botinfo = explode("|",$menu)[10];
file_put_contents("sozlama/menyu.txt","$key1|$key2|$key3|$key4|$key5|$key6|$key7|$start|$key8|$text|$botinfo");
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
[['text'=>"$key7 - xabar matni",'callback_data'=>"key7txt"]],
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
$key8 = explode("|",$menu)[8];
$key9 = explode("|",$menu)[9];
$botinfo = explode("|",$menu)[10];
file_put_contents("sozlama/menyu.txt","$key1|$key2|$key3|$key4|$key5|$key6|$key7|$text|$key8|$key9|$botinfo");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}}

if($data=="key7txt"){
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
file_put_contents("step/$ccid.txt","key7txt");
}
if($userstep == "key7txt"){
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
$key8 = explode("|",$menu)[8];
$key9 = explode("|",$menu)[9];
$botinfo = explode("|",$menu)[10];
file_put_contents("sozlama/menyu.txt","$key1|$key2|$key3|$key4|$key5|$key6|$key7|$start|$key8|$key9|$text");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Muvaffaqiyatli o'zgartirildi.</b>",
'parse_mode'=>"html",
'reply_markup'=>$admin1_menu,
]);
unlink("step/$cid.txt");
exit();
}}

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
[['text'=>"🥇 Depozit(TOP)",'callback_data'=>"depozit"],['text'=>"🥇 Daromad(TOP)",'callback_data'=>"daromad"]],
[['text'=>"👥 Referal(TOP)",'callback_data'=>"refedor"],['text'=>"🔁 Yangilash",'callback_data'=>"stats"]],
]])
]);
exit();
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
[['text'=>"◀️ Orqaga",'callback_data'=>"stats"]],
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
[['text'=>"◀️ Orqaga",'callback_data'=>"stats"]],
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
[['text'=>"🥇 Depozit(TOP)",'callback_data'=>"depozit"],['text'=>"🥇 Daromad(TOP)",'callback_data'=>"daromad"]],
[['text'=>"👥 Referal(TOP)",'callback_data'=>"refedor"],['text'=>"🔁 Yangilash",'callback_data'=>"stats"]],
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

Namuna: @SupperCoderUz",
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

Namuna: @SupperCoderUz",
'parse_mode'=>'html',
]);
exit();
}}

if($data=="majburiy_obuna1"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>📢 Kerakli kanalni manzilini yuboring:</b>

Namuna: @SupperCoderUz",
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

Namuna: @SupperCoderUz",
'parse_mode'=>'html',
]);
exit();
}}

if($data == "majburiy_obuna2"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>O'chiriladigan kanal manzilini yuboring:

Namuna:</b> @SupperCoderUz",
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

Namuna: @SupperCoderUz",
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

if($tx=="$key1" and joinchat($cid)==true){
bot('sendPhoto',[
'photo'=>"https://t.me/WebKoderUz_Baza/77",
'chat_id'=>$cid,
'caption'=>"<b>$key1 bo'limidasiz!:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🛒 Sotib olish",'callback_data'=>"1"],['text'=>"📦 Rudalarni yig'ish",'callback_data'=>"rudalar"]],
[['text'=>"⛑ Konchilar haqida",'callback_data'=>"kon_info"]],
]])
]);
exit();
}

if($data=="kon_info"){
$konchi_soni1=file_get_contents("konchilar/$ccid/1.txt");
$konchi_soni2=file_get_contents("konchilar/$ccid/2.txt");
$konchi_soni3=file_get_contents("konchilar/$ccid/3.txt");
$konchi_soni4=file_get_contents("konchilar/$ccid/4.txt");
$konchi_soni5=file_get_contents("konchilar/$ccid/5.txt");
$konchi_stat1=substr_count($konchi_soni1,"\n");
$konchi_stat2=substr_count($konchi_soni2,"\n");
$konchi_stat3=substr_count($konchi_soni3,"\n");
$konchi_stat4=substr_count($konchi_soni4,"\n");
$konchi_stat5=substr_count($konchi_soni5,"\n");
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b><i>⛑ Botdagi barcha konchilar haqida ma'lumotlar:

1️⃣. Yangi boshlovchi:

💶 Narxi: $konchi1 $pul,
⏱ Soatiga rudalar: $olmos1 ta,
⛑ Sizda mavjud: $konchi_stat1 ta.

2️⃣. Tajribali:

💶 Narxi: $konchi2 $pul,
⏱ Soatiga rudalar: $olmos2 ta,
⛑ Sizda mavjud: $konchi_stat2 ta.

3️⃣. Mutaxasis:

💶 Narxi: $konchi3 $pul,
⏱ Soatiga rudalar: $olmos3 ta,
⛑ Sizda mavjud: $konchi_stat3 ta.

4️⃣. Pro:

💶 Narxi: $konchi4 $pul,
⏱ Soatiga rudalar: $olmos4 ta,
⛑ Sizda mavjud: $konchi_stat4 ta.

5️⃣. Oligarx:

💶 Narxi: $konchi5 $pul,
⏱ Soatiga rudalar: $olmos5 ta,
⛑ Sizda mavjud: $konchi_stat5 ta.</i></b>",
'parse_mode'=>"html",
]);
}

if($data=="1"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendPhoto',[
'photo'=>"$rasm_url1",
'chat_id'=>$ccid,
'caption'=>"<b>Yangi boshlovchi

💶 Narxi: $konchi1 $pul
⏱ Soatiga rudalar: $olmos1 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅",'callback_data'=>"shu"],['text'=>"2⃣",'callback_data'=>"2"],['text'=>"3⃣",'callback_data'=>"3"],['text'=>"4⃣",'callback_data'=>"4"],['text'=>"5⃣",'callback_data'=>"5"]],
[['text'=>"➕ Sotib olish $konchi1 $pul",'callback_data'=>"kon=$konchi1=$olmos1=$data"]],
]])
]);
}

if($data=="2"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendPhoto',[
'photo'=>"$rasm_url2",
'chat_id'=>$ccid,
'caption'=>"<b>Tajribali

💶 Narxi: $konchi2 $pul
⏱ Soatiga rudalar: $olmos2 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"1⃣",'callback_data'=>"1"],['text'=>"✅",'callback_data'=>"shu"],['text'=>"3⃣",'callback_data'=>"3"],['text'=>"4⃣",'callback_data'=>"4"],['text'=>"5⃣",'callback_data'=>"5"]],
[['text'=>"➕ Sotib olish $konchi2 $pul",'callback_data'=>"kon=$konchi2=$olmos2=$data"]],
]])
]);
}

if($data=="3"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendPhoto',[
'photo'=>"$rasm_url3",
'chat_id'=>$ccid,
'caption'=>"<b>Mutaxasis

💶 Narxi: $konchi3 $pul
⏱ Soatiga rudalar: $olmos3 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"1⃣",'callback_data'=>"1"],['text'=>"2⃣",'callback_data'=>"2"],['text'=>"✅",'callback_data'=>"shu"],['text'=>"4⃣",'callback_data'=>"4"],['text'=>"5⃣",'callback_data'=>"5"]],
[['text'=>"➕ Sotib olish $konchi3 $pul",'callback_data'=>"kon=$konchi3=$olmos3=$data"]],
]])
]);
}

if($data=="4"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendPhoto',[
'photo'=>"$rasm_url4",
'chat_id'=>$ccid,
'caption'=>"<b>Pro

💶 Narxi: $konchi4 $pul
⏱ Soatiga rudalar: $olmos4 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"1⃣",'callback_data'=>"1"],['text'=>"2⃣",'callback_data'=>"2"],['text'=>"3⃣",'callback_data'=>"3"],['text'=>"✅",'callback_data'=>"shu"],['text'=>"5⃣",'callback_data'=>"5"]],
[['text'=>"➕ Sotib olish $konchi4 $pul",'callback_data'=>"kon=$konchi4=$olmos4=$data"]],
]])
]);
}

if($data=="5"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendPhoto',[
'photo'=>"$rasm_url5",
'chat_id'=>$ccid,
'caption'=>"<b>Oligarx

💶 Narxi: $konchi5 $pul
⏱ Soatiga rudalar: $olmos5 ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"1⃣",'callback_data'=>"1"],['text'=>"2⃣",'callback_data'=>"2"],['text'=>"3⃣",'callback_data'=>"3"],['text'=>"4⃣",'callback_data'=>"4"],['text'=>"✅",'callback_data'=>"shu"]],
[['text'=>"➕ Sotib olish $konchi5 $pul",'callback_data'=>"kon=$konchi5=$olmos5=$data"]],
]])
]);
}

if(mb_stripos($data,"kon=")!==false){
$narx=explode("=",$data)[1];
$olmosi=explode("=",$data)[2];
$daraja=explode("=",$data)[3];
$kabin=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$kabin)[0];
if($asosiy>=$narx){
$hisob=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$hisob)[0];
$yechish = explode("|",$hisob)[1];
$konchilar = explode("|",$hisob)[2];
$odam = explode("|",$hisob)[3];
$depozit = explode("|",$hisob)[4];
$daromad = explode("|",$hisob)[5];
$credit = explode("|",$hisob)[6];
$kon1 = explode("|",$hisob)[7];
$konv = explode("|",$hisob)[8];
$kon2 = explode("|",$hisob)[9];
$second = explode("|",$hisob)[10];
$caqr = explode("|",$hisob)[11];
$minus = $asosiy - $narx;
$plus1 = $konv + $olmosi;
$plus2 = $konchilar + 1;
file_put_contents("kabinet/$ccid.txt","$minus|$yechish|$plus2|$odam|$depozit|$daromad|$credit|$kon1|$plus1|$kon2|$second|$caqr");
$konchi_soni = $konchi_soni1 + $daraja;
$holat=file_get_contents("konchilar/$ccid/$daraja.txt");
file_put_contents("konchilar/$ccid/$daraja.txt","$holat\n$konchi_soni");
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>✅ Siz «$daraja-Darajali» - Konchini sotib oldingiz!</b>",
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

if($data=="rudalar"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
$kabin=file_get_contents("kabinet/$ccid.txt");
$konchilar = explode("|",$kabin)[2];
$konv = explode("|",$kabin)[8];
$kon2 = explode("|",$kabin)[9];
$kun=$konv;
$eggs = "$kon2";
if($eggs=="0"){$rudalar="0.00";}if($eggs>=9){$b = substr($eggs,0,5); $rudalar =  "$b";}else{$b = substr($eggs,0,4); $rudalar =  "$b";}if($eggs>=99){$b = substr($eggs,0,6); $rudalar =  "$b";}if($eggs>=999){$b = substr($eggs,0,7); $rudalar =  "$b";}if($eggs>=9999){$b = substr($eggs,0,8); $rudalar =  "$b";}if($eggs>=99999){$b = substr($eggs,0,9); $rudalar =  "$b";}if($eggs>=999999){$b = substr($eggs,0,10); $rudalar =  "$b";}if($eggs>=9999999){$b = substr($eggs,0,11); $rudalar =  "$b";}if($eggs>=99999999){$b = substr($eggs,0,12); $rudalar =  "$b";}if($eggs>=999999999){$b = substr($eggs,0,13); $rudalar =  "$b";}if($eggs>=9999999999){$b = substr($eggs,0,14); $rudalar =  "$b";}if($eggs>=99999999999){$b = substr($eggs,0,15); $rudalar =  "$b";}
bot('sendPhoto',[
'photo'=>"https://t.me/WebKoderUz_Baza/84",
'chat_id'=>$ccid,
'caption'=>"<b>Sizning daromad ma'lumotlaringiz:

⛑ Barcha konchilar: $konchilar ta
🕔 Soatiga rudalar: $kun ta</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➕ $rudalar ta rudalarni yig'ish",'callback_data'=>"yigish=$rudalar"]],
]])
]);
}

if(mb_stripos($data,"yigish=")!==false){
$egg=explode("=",$data)[1];
$hisob=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$hisob)[0];
$yechish = explode("|",$hisob)[1];
$konchilar = explode("|",$hisob)[2];
$odam = explode("|",$hisob)[3];
$depozit = explode("|",$hisob)[4];
$daromad = explode("|",$hisob)[5];
$credit = explode("|",$hisob)[6];
$kon1 = explode("|",$hisob)[7];
$konv = explode("|",$hisob)[8];
$kon2 = explode("|",$hisob)[9];
$second = explode("|",$hisob)[10];
$caqr = explode("|",$hisob)[11];
$plus = $kon1 + $egg;
$minus = $kon2 - $kon2;
file_put_contents("kabinet/$ccid.txt",
"$asosiy|$yechish|$konchilar|$odam|$depozit|$daromad|$credit|$plus|$konv|$minus|$second|$caqr");
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"🥚 Siz $egg ta rudalarni yig'ib oldingiz",
'show_alert'=>true,
]);
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
}

if($tx=="$key2" and joinchat($cid)==true){
$ruda = $kon1/$mnrx;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>🏦 Barcha yig'ilgan rudalarni shu yerda sotishingiz mumkin!

📊 Hozirda botda:</b>
$mnrx ruda - 1 $pul

<b>📦 Sizning rudalaringiz:</b> $kon1 ta
<b>🛒 Minimal sotish miqdori:</b> $mnrx ta.

<b>💵 Siz hozirda rudalaringizni sotib $ruda $pul ishlab olishigiz mumkin. Barcha pullar yechish hisobingizga tushurib beriladi</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💰 Rudalarni sotish",'callback_data'=>"savdo=$ruda"]],
]])
]);
exit();
}

if(mb_stripos($data,"savdo=")!==false){
$puls=explode("=",$data)[1];
$hisob=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$hisob)[0];
$yechish = explode("|",$hisob)[1];
$konchilar = explode("|",$hisob)[2];
$odam = explode("|",$hisob)[3];
$depozit = explode("|",$hisob)[4];
$daromad = explode("|",$hisob)[5];
$credit = explode("|",$hisob)[6];
$kon1 = explode("|",$hisob)[7];
$konv = explode("|",$hisob)[8];
$kon2 = explode("|",$hisob)[9];
$second = explode("|",$hisob)[10];
$caqr = explode("|",$hisob)[11];
if($kon1 >= $mnrx){
$p2 = $yechish + $puls;
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"✅ Rudalar muvaffaqiyatli sotildi!

Yechish balansi: $p2 $pul",
'show_alert'=>true,
]);
file_put_contents("kabinet/$ccid.txt","$asosiy|$p2|$konchilar|$odam|$depozit|$daromad|$credit|0|$konv|$kon2|$second|$caqr");
}else{
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"⚠ Minimal sotish miqdori $mnrx ta ruda",
'show_alert'=>true,
]);
}}

if($tx=="$key3" and joinchat($cid)==true){
$kabin=file_get_contents("kabinet/$cid.txt");
$asosiy = explode("|",$kabin)[0];
$yechish = explode("|",$kabin)[1];
$konchilar = explode("|",$kabin)[2];
$odam = explode("|",$kabin)[3];
$depozit = explode("|",$kabin)[4];
$daromad = explode("|",$kabin)[5];
$credit = explode("|",$kabin)[6];
$kon1 = explode("|",$kabin)[7];
$konv = explode("|",$kabin)[8];
$kon2 = explode("|",$kabin)[9];
$second = explode("|",$kabin)[10];
$caqr = explode("|",$kabin)[11];
if($caqr){
$name="<a href='tg://user?id=$caqr'>$caqr</a>";
}else{
$name="Hech kim";
}
bot('sendPhoto',[
'photo'=>"https://t.me/WebKoderUz_Baza/85",
'chat_id'=>$cid,
'caption'=>"
<b>$key3 bo'limiga xush kelibsiz!

🔎 ID:</b> <code>$cid</code>
🛒 <b>Xaridlar balansi:</b> $asosiy $pul
💵 <b>Yechish uchun balans:</b> $yechish $pul

👥 <b>Takliflaringiz soni:</b> $odam ta
👤 <b>Sizni taklif qildi:</b> $name

👩‍🌾 <b>Konchilaringiz soni:</b> $konchilar ta
🧱 <b>Rudalaringiz soni:</b> $kon1 ta

📥 <b>Sarmoyalaringiz:</b> $depozit $pul
📤 <b>Daromadlaringiz:</b> $daromad $pul",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💵 Pul kiritish",'callback_data'=>"kiritish"]],
[['text'=>"📥 Pul yechish",'callback_data'=>"yechish"]],
]])
]);
exit();
}

if($data=="kiritish"){
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>💳 Quyidagi to'lov turini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🅿️ Payeer",'callback_data'=>"payeer"]],
]])
]);
}

if($data=="payeer"){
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
$konchilar = explode("|",$kab)[2];
$dost = explode("|",$kab)[3];
$depozit = explode("|",$kab)[4];
$daromad = explode("|",$kab)[5];
$credit = explode("|",$kab)[6];
$kon1 = explode("|",$kab)[7];
$konv = explode("|",$kab)[8];
$kon2 = explode("|",$kab)[9];
$second = explode("|",$kab)[10];
$caqr = explode("|",$kab)[11];
$plus1=$asosiy+$miqdor;$plus2=$depozit+$miqdor;
file_put_contents("kabinet/$odam.txt",
"$plus1|$yechish|$konchilar|$dost|$plus2|$daromad|$credit|$kon1|$konv|$kon2|$second|$caqr");
bot('sendMessage',[
'chat_id'=>$odam,
'text'=>"<b>✅ So'rovingiz qabul qilindi!</b>

Hisobingizga $miqdor $pul qo'shildi",
'parse_mode'=>"html",
]);
$kab2=file_get_contents("kabinet/$caqr.txt");
$asosiy2 = explode("|",$kab2)[0];
$yechish2 = explode("|",$kab2)[1];
$konchilar2 = explode("|",$kab2)[2];
$odam2 = explode("|",$kab2)[3];
$depozit2 = explode("|",$kab2)[4];
$daromad2 = explode("|",$kab2)[5];
$credit2 = explode("|",$kab2)[6];
$kon12 = explode("|",$kab2)[7];
$konv2 = explode("|",$kab2)[8];
$kon22 = explode("|",$kab2)[9];
$second2 = explode("|",$kab)[10];
$caqr2 = explode("|",$kab)[11];
$plus3=$asosiy2+$miqdor/100*$referal;
$ok=$tx/100*$referal;
file_put_contents("kabinet/$caqr2.txt","$plus3|$yechish2|$konchilar2|$odam2|$depozit2|$daromad2|$credit2|$kon12|$konv2|$kon22|$second2|$caqr2");
bot('sendMessage',[
'chat_id'=>$caqr,
'text'=>"<b>Do'stingiz hisobini to'ldirgani uchun hisobingizga $ok $pul qo'shildi</b>",
'parse_mode'=>"html",
]);
bot('sendMessage',[
'chat_id'=>$tkanal,
'text'=>"<b>📤 Foydalanuvchi hisobini to'ldirdi!</b>

<b>▫️ Foydalanuvchi:</b> <a href='tg://user?id=$odam'>$odam</a>
<b>▫️ Summa:</b> $miqdor $pul",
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
bot('deleteMessage',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
]);
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>💳 Quyidagi to'lov turini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🅿️ Payeer",'callback_data'=>"payer"]],
]])
]);
}

if($data=="payer"){
$idpuli=file_get_contents("kabinet/$ccid.txt");
$idpuli1 = explode("|",$idpuli)[1];
$idpuli2 = explode("|",$idpuli)[6];
if($minimal>=$hisob){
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
}else{
bot("answerCallbackQuery",[
'callback_query_id'=>$callid,
'text'=>"⚠ Minimal yechish narxi $minimal $pul",
'show_alert'=>true,
]);
}}

if($userstep=="yechish"){
$yechuvchi=file_get_contents("kabinet/$cid.txt");
$yechuvchipul = explode("|",$yechuvchi)[1];
if($yechuvchipul>="$text"){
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
}else{
bot("sendMessage",[
'chat_id'=>$cid,
'text'=>"<b>⚠ Yechish balansingizda yetarli mablag' mavjud emas.

Qayta urinib ko'ring:</b>",
'parse_mode'=>"html",
]);
exit();
}}

if(mb_stripos($userstep, "cards=")!==false){
$ex = explode("=",$userstep);
$miqdor = $ex[1];
$tolash=$miqdor-$miqdor/100*$komisa;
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
$konchilar = explode("|",$kab)[2];
$dost = explode("|",$kab)[3];
$depozit = explode("|",$kab)[4];
$daromad = explode("|",$kab)[5];
$credit = explode("|",$kab)[6];
$kon1 = explode("|",$kab)[7];
$konv = explode("|",$kab)[8];
$kon2 = explode("|",$kab)[9];
$second = explode("|",$kab)[10];
$caqr = explode("|",$kab)[11];
$minus=$yechish-$miqdor;$plus=$daromad+$miqdor;
file_put_contents("kabinet/$odam.txt",
"$asosiy|$minus|$konchilar|$dost|$depozit|$plus|$credit|$kon1|$konv|$kon2|$second|$caqr");
$tolandi=$miqdor-$miqdor/100*$komisa;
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
'chat_id'=>$odam,
'text'=>"<b>❌ So'rovingiz bekor qilindi!</b>",
'parse_mode'=>'html',
]);
}

if($tx=="$key9" and joinchat($cid)==true){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>📋 Quyidagilardan birini tanlang:</b>",
'parse_mode'=>"html",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"💈 Ruletka",'callback_data'=>"ruletka"],['text'=>"📦 Quti tanlash",'callback_data'=>"quti"]],
]])
]);
}

if($data=="games"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('sendMessage',[
'chat_id'=>$cid2,
'text'=>"📋 <b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💈 Ruletka",'callback_data'=>"ruletka"],['text'=>"📦 Quti tanlash",'callback_data'=>"quti"]],
]])
]);
}

if($data == "quti"){
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"<b>4ta quti bor shulardan birini tanlang:</b>⤵️

<i>Har bir qutida pul yashirilgan bitta quti tanlash 4000 $pul</i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📦",'callback_data'=>"1quti"],['text'=>"📦",'callback_data'=>"2quti"]],
[['text'=>"📦",'callback_data'=>"3quti"],['text'=>"📦",'callback_data'=>"4quti"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"games"]],
]
])
]);
}
    
if($data == "1quti"){
$rand = array('1000','3000','2000','3500','4000');
$ra = array_rand($rand, 1);
$kabin=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$kabin)[0];
if($asosiy>"4000") {
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"*📦 Quti tanlandi

Siz $rand[$ra] $pul yutib oldingiz!🥳*",
'parse_mode'=>"Markdown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"quti"]],
]
])
]);
$kab=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$kab)[0];
$yechish = explode("|",$kab)[1];
$konchilar = explode("|",$kab)[2];
$dost = explode("|",$kab)[3];
$depozit = explode("|",$kab)[4];
$daromad = explode("|",$kab)[5];
$credit = explode("|",$kab)[6];
$kon1 = explode("|",$kab)[7];
$konv = explode("|",$kab)[8];
$kon2 = explode("|",$kab)[9];
$second = explode("|",$kab)[10];
$caqr = explode("|",$kan)[11];
$plus1= $asosiy - 4000 + $rand[$ra];
file_put_contents("kabinet/$ccid.txt",
"$plus1|$yechish|$konchilar|$dost|$depozit|$daromad|$credit|$kon1|$konv|$kon2|$second|$caqr");
}else{
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"*😞 Kechirasiz, hisobingizda yetarli mablag' mavjud emas.*",
'parse_mode'=>"Markdown",
'reply_markup'=>$back_menu
]);
}
}

if($data == "2quti"){
$rand = array('0','3000','0','1000','4000');
$ra = array_rand($rand, 1);
$kabin=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$kabin)[0];
if($asosiy>"4000") {
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"*📦 Quti tanlandi

Siz $rand[$ra] $pul yutib oldingiz!🥳*",
'parse_mode'=>"Markdown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"quti"]],
]
])
]);
$kab=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$kab)[0];
$yechish = explode("|",$kab)[1];
$konchilar = explode("|",$kab)[2];
$dost = explode("|",$kab)[3];
$depozit = explode("|",$kab)[4];
$daromad = explode("|",$kab)[5];
$credit = explode("|",$kab)[6];
$kon1 = explode("|",$kab)[7];
$konv = explode("|",$kab)[8];
$kon2 = explode("|",$kab)[9];
$second = explode("|",$kab)[10];
$caqr = explode("|",$kan)[11];
$plus1= $asosiy - 4000 + $rand[$ra];
file_put_contents("kabinet/$ccid.txt",
"$plus1|$yechish|$konchilar|$dost|$depozit|$daromad|$credit|$kon1|$konv|$kon2|$second|$caqr");
}else{
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"*😞 Kechirasiz, hisobingizda yetarli mablag' mavjud emas.*",
'parse_mode'=>"Markdown",
'reply_markup'=>$back_menu
]);
}
}
    
if($data == "3quti"){
$rand = array('0','4000','6000','7200','5000');
$ra = array_rand($rand, 1);
$kabin=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$kabin)[0];
if($asosiy>"4000") {
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"*📦 Quti tanlandi

Siz $rand[$ra] $pul yutib oldingiz!🥳*",
'parse_mode'=>"Markdown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"quti"]],
]
])
]);
$kab=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$kab)[0];
$yechish = explode("|",$kab)[1];
$konchilar = explode("|",$kab)[2];
$dost = explode("|",$kab)[3];
$depozit = explode("|",$kab)[4];
$daromad = explode("|",$kab)[5];
$credit = explode("|",$kab)[6];
$kon1 = explode("|",$kab)[7];
$konv = explode("|",$kab)[8];
$kon2 = explode("|",$kab)[9];
$second = explode("|",$kab)[10];
$caqr = explode("|",$kan)[11];
$plus1= $asosiy - 4000 + $rand[$ra];
file_put_contents("kabinet/$ccid.txt",
"$plus1|$yechish|$konchilar|$dost|$depozit|$daromad|$credit|$kon1|$konv|$kon2|$second|$caqr");
}else{
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"*😞 Kechirasiz, hisobingizda yetarli mablag' mavjud emas.*",
'parse_mode'=>"Markdown",
'reply_markup'=>$back_menu
]);
}
}
    
if($data == "4quti"){
$rand = array('2000','3000','4000','5000','6000');
$ra = array_rand($rand, 1);
$kabin=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$kabin)[0];
if($asosiy>"4000") {
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"*📦 Quti tanlandi

Siz $rand[$ra] $pul yutib oldingiz!🥳*",
'parse_mode'=>"Markdown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"quti"]],
]
])
]);
$kab=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$kab)[0];
$yechish = explode("|",$kab)[1];
$konchilar = explode("|",$kab)[2];
$dost = explode("|",$kab)[3];
$depozit = explode("|",$kab)[4];
$daromad = explode("|",$kab)[5];
$credit = explode("|",$kab)[6];
$kon1 = explode("|",$kab)[7];
$konv = explode("|",$kab)[8];
$kon2 = explode("|",$kab)[9];
$second = explode("|",$kab)[10];
$caqr = explode("|",$kan)[11];
$plus1= $asosiy - 4000 + $rand[$ra];
file_put_contents("kabinet/$ccid.txt",
"$plus1|$yechish|$konchilar|$dost|$depozit|$daromad|$credit|$kon1|$konv|$kon2|$second|$caqr");
}else{
bot('editMessageText',[
'chat_id'=>$ccid,
'message_id'=>$cmid,
'text'=>"*😞 Kechirasiz, hisobingizda yetarli mablag' mavjud emas.*",
'parse_mode'=>"Markdown",
'reply_markup'=>$back_menu
]);
}
}

if($tx=="$key4" and joinchat($cid)==true){
$kabin=file_get_contents("kabinet/$cid.txt");
$odam = explode("|",$kabin)[3];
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
$konchilar = explode("|",$kab)[2];
$dost = explode("|",$kab)[3];
$depozit = explode("|",$kab)[4];
$daromad = explode("|",$kab)[5];
$credit = explode("|",$kab)[6];
$kon1 = explode("|",$kab)[7];
$konv = explode("|",$kab)[8];
$kon2 = explode("|",$kab)[9];
$second = explode("|",$kab)[10];
$caqr = explode("|",$kab)[11];
if($yechish>=$text){
if(is_numeric($text)=="true"){ 
$plus=$asosiy+$text/100*10+$text;
$minus=$yechish-$text;
file_put_contents("kabinet/$cid.txt",
"$plus|$minus|$konchilar|$dost|$depozit|$daromad|$credit|$kon1|$konv|$kon2|$second|$caqr");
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

if($text=="$key7" and joinchat($cid)==true){
bot('sendPhoto',[
'photo'=>"https://t.me/WebKoderUz_Baza/84",
'chat_id'=>$cid,
'caption'=>"<b><i>$botinfo</i></b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
]])
]);
exit();
}

if($tx=="$key8" and joinchat($cid)==true){
bot('sendPhoto',[
'photo'=>"https://t.me/WebKoderUz_Baza/86",
'chat_id'=>$cid,
'caption'=>"
<b>📋 Quyidagilardan birini tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📤 Yechish balans -> 💵 Xaridlar balans",'callback_data'=>"obmen1"]],
[['text'=>"💵 Xaridlar balans -> 📤 Yechish balans",'callback_data'=>"obmen2"]],
]])
]);
exit();
}

if($data=="obmen1"){
$kab=file_get_contents("kabinet/$ccid.txt");
$yechish = explode("|",$kab)[1];
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Pul miqdorini yozib qoldiring:

📤 Yechish balansingiz: $yechish $pul</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]]
]])
]);
file_put_contents("step/$ccid.txt","obmen1");
exit();
}

if($userstep == "obmen1"){
$kab=file_get_contents("kabinet/$cid.txt");
$asosiy = explode("|",$kab)[0];
$yechish = explode("|",$kab)[1];
$konchilar = explode("|",$kab)[2];
$dost = explode("|",$kab)[3];
$depozit = explode("|",$kab)[4];
$daromad = explode("|",$kab)[5];
$credit = explode("|",$kab)[6];
$kon1 = explode("|",$kab)[7];
$konv = explode("|",$kab)[8];
$kon2 = explode("|",$kab)[9];
$second = explode("|",$kab)[10];
$caqr = explode("|",$kab)[11];
if($yechish>=$text){
if(is_numeric($text)=="true"){ 
$plus=$asosiy+$text;
$minus=$yechish-$text;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✅ Muvaffaqiyatli almashtirildi!</b>

Xaridlar balansingiz $plus $pul bo'ldi",
'parse_mode'=>"html",
'reply_markup'=>$menu,
]);
file_put_contents("kabinet/$cid.txt",
"$plus|$minus|$konchilar|$dost|$depozit|$daromad|$credit|$kon1|$konv|$kon2|$second|$caqr");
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

if($data=="obmen2"){
$kab=file_get_contents("kabinet/$ccid.txt");
$asosiy = explode("|",$kab)[0];
bot('sendMessage',[
'chat_id'=>$ccid,
'text'=>"<b>📝 Pul miqdorini yozib qoldiring:

💵 Xaridlar balansingiz: $asosiy $pul</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]]
]])
]);
file_put_contents("step/$ccid.txt","obmen2");
exit();
}

if($userstep == "obmen2"){
$kab=file_get_contents("kabinet/$cid.txt");
$asosiy = explode("|",$kab)[0];
$yechish = explode("|",$kab)[1];
$konchilar = explode("|",$kab)[2];
$dost = explode("|",$kab)[3];
$depozit = explode("|",$kab)[4];
$daromad = explode("|",$kab)[5];
$credit = explode("|",$kab)[6];
$kon1 = explode("|",$kab)[7];
$konv = explode("|",$kab)[8];
$kon2 = explode("|",$kab)[9];
$second = explode("|",$kab)[10];
$caqr = explode("|",$kab)[11];
if($asosiy>=$text){
if(is_numeric($text)=="true"){ 
$plus=$yechish+$text;
$minus=$asosiy-$text;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✅ Muvaffaqiyatli almashtirildi!</b>

Yechish balansingiz $plus $pul bo'ldi.",
'parse_mode'=>"html",
'reply_markup'=>$menu,
]);
file_put_contents("kabinet/$cid.txt",
"$minus|$plus|$konchilar|$dost|$depozit|$daromad|$credit|$kon1|$konv|$kon2|$second|$caqr");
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

?>