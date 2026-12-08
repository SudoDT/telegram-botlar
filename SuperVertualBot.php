

<?php 
ob_start();
define('By_Max',"API_TOKEN"); //botfather dan olingan Api tokenni joylimiz
$admin = "ADMIN_ID"; //Admin Id raqami qo'yiladi
$users =  "bestuseruz"; //Admin useri qo'yiladi
$Raul_Ake =  "bestuseruz"; //Admin useri qo'yiladi
$Bot_Name = "$botname"; //Bot useri qo'yiladi
$my_key = "";





function sms($id,$text,$m){
return bot('sendMessage',[
'chat_id'=>$id,
'text'=>$text,
"reply_markup"=>$m,
]);
}

function del($id,$t){
return bot('deleteMessage',[
'chat_id'=>$id,
'message_id'=>$t,
]);
}
//
function save_id($id,$i){
file_put_contents("step/$id.id",$i);
}

function get_id($id){
return file_get_contents("step/$id.id");
}

function save_money($id,$i){
file_put_contents("step/$id.money",$i);
}

function get_money($id){
return file_get_contents("step/$id.money");
}

function joinchat($id,$chat){
global $panel;
$b=bot('getChatMember',[
'chat_id'=>$chat,
'user_id'=>$id,
])->result->status;
if(($b=="creator" or $b=="administrator" or $b=="member")){
return true;
}else{
bot('sendMessage',[
'chat_id'=>$id,
'text'=>"⚠️ Bot yoki siz kanal azosi emasiz.",
'reply_markup'=>$panel,
]);
unlink("step/$id.step");
unlink("set/edit.txt");
return false;
}
}


function bot($method,$datas=[]){
$url = "https://api.telegram.org/bot".RAUL_AKE."/$method";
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
$mid = $message->message_id;
$data = $update->callback_query->data;
$type = $message->chat->type;
$text = $message->text;
$cid = $message->chat->id;
$uid= $message->from->id;
$message = $update->message;
$cid = $message->chat->id;
$cidtyp = $message->chat->type;
$miid = $message->message_id;
$name = $message->chat->first_name;
$user1 = $message->from->username;
$tx = $message->text;
$callback = $update->callback_query;
$mmid = $callback->inline_message_id;
$mes = $callback->message;
$mid = $mes->message_id;
$cmtx = $mes->text;
$mmid = $callback->inline_message_id;
$idd = $callback->message->chat->id;
$cbid = $callback->from->id;
$cbuser = $callback->from->username;
$data = $callback->data;
$ida = $callback->id;
$cqid = $update->callback_query->id;
$cbins = $callback->chat_instance;
$cbchtyp = $callback->message->chat->type;
$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$mid = $message->message_id;
$msgs = json_decode(file_get_contents('msgs.json'),true);
$data = $update->callback_query->data;
$type = $message->chat->type;
$text = $message->text;
$cid = $message->chat->id;
$uid= $message->from->id;
$gname = $message->chat->title;
$left = $message->left_chat_member;
$new = $message->new_chat_member;
$name = $message->from->first_name;
$bio = $messenge->from->about;
$repid = $message->reply_to_message->from->id;
$repname = $message->reply_to_message->from->first_name;
$newid = $message->new_chat_member->id;
$leftid = $message->left_chat_member->id;
$newname = $message->new_chat_member->first_name;
$leftname = $message->left_chat_member->first_name;
$username = $message->from->username;
$callmid = $update->callback_query->message->message_id;
$cusername = $message->chat->username;
$repmid = $message->reply_to_message->message_id; 
$callcid = $update->callback_query->message->chat->id;
$cuid = $update->callback_query->message->from->id;
$Bot_Name = bot('getme',['bot'])->result->username;
$tx = $message->text;
$text= $message->text;
$name = $message->from->first_name;
$user = $message->from->username;
$message_id = $update->message->message_id;
$from_id = $update->message->from->id;
$edname = $editm ->from->first_name;
$message = $update->message;
$mesid = $message->message_id;
$mid = $message->message_id;
$chat_id = $message->chat->id;

//namoz uchun funksiya

$photo = $update->message->photo;
$gif = $update->message->animation;
$video = $update->message->video;
$music = $update->message->audio;
$voice = $update->message->voice;
$sticker = $update->message->sticker;
$document = $update->message->document;

if(file_get_contents("pul/$cid.pul")){
}else{file_put_contents("pul/$cid.pul","0");
}
if(file_get_contents("pul/$cid.ref")){
}else{file_put_contents("pul/$cid.ref","0");
}
mkdir("set");
//telegram settings
if(file_get_contents("set/tg_1_new.txt")){
}else{file_put_contents("set/tg_1_new.txt","10");
}
if(file_get_contents("set/tg_poll.txt")){
}else{file_put_contents("set/tg_poll.txt","10");
}
if(file_get_contents("set/tg_2_new.txt")){
}else{file_put_contents("set/tg_2_new.txt","10");
}
if(file_get_contents("set/tg_auto.txt")){
}else{file_put_contents("set/tg_auto.txt","10");
}
if(file_get_contents("set/tg_pm.txt")){
}else{file_put_contents("set/tg_pm.txt","10");
}
if(file_get_contents("set/tg_pmtez.txt")){
}else{file_put_contents("set/tg_pmtez.txt","10");
}
if(file_get_contents("set/tg_eron.txt")){
}else{file_put_contents("set/tg_eron.txt","10");
}
if(file_get_contents("set/tg_eng.txt")){
}else{file_put_contents("set/tg_eng.txt","10");
}
if(file_get_contents("set/tg_fast.txt")){
}else{file_put_contents("set/tg_fast.txt","10");
}
if(file_get_contents("set/tg_oddiy.txt")){
}else{file_put_contents("set/tg_oddiy.txt","10");
}
if(file_get_contents("set/tg_off.txt")){
}else{file_put_contents("set/tg_off.txt","10");
}
if(file_get_contents("set/tg_big.txt")){
}else{file_put_contents("set/tg_big.txt","10");
}
//yutub settings
if(file_get_contents("set/yt_memb.txt")){
}else{file_put_contents("set/yt_memb.txt","10");
}
if(file_get_contents("set/yt_pm.txt")){
}else{file_put_contents("set/yt_pm.txt","10");
}
if(file_get_contents("set/yt_like.txt")){
}else{file_put_contents("set/yt_like.txt","10");
}
if(file_get_contents("set/yt_dis.txt")){
}else{file_put_contents("set/yt_dis.txt","10");
}
//instagram settings
if(file_get_contents("set/inst_memb.txt")){
}else{file_put_contents("set/inst_memb.txt","10");
}
if(file_get_contents("set/inst_pm.txt")){
}else{file_put_contents("set/inst_pm.txt","10");
}
if(file_get_contents("set/inst_like.txt")){
}else{file_put_contents("set/inst_like.txt","10");
}
if(file_get_contents("set/inst_tez.txt")){
}else{file_put_contents("set/inst_tez.txt","10");
}

if(file_get_contents("set/tt_odam.txt")){
}else{file_put_contents("set/tt_odam.txt","10");
}
if(file_get_contents("set/tt_like.txt")){
}else{file_put_contents("set/tt_like.txt","10");
}
if(file_get_contents("set/tt_pm.txt")){
}else{file_put_contents("set/tt_pm.txt","10");
}

if(file_get_contents("top/rasm.txt")){
}else{file_put_contents("top/rasm.txt","0");
}
if(file_get_contents("top/maqola.txt")){
}else{file_put_contents("top/maqola.txt","0");
}
if(file_get_contents("top/qr.txt")){
}else{file_put_contents("top/qr.txt","0");
}
if(file_get_contents("top/hayoti.txt")){
}else{file_put_contents("top/hayoti.txt","0");
}
$tt_o=file_get_contents("set/tt_odam.txt");
$tt_l=file_get_contents("set/tt_like.txt");
$tt_p=file_get_contents("set/tt_pm.txt");
//get moneys telegram member pm auto new open
$a_v=file_get_contents("set/tg_auto.txt");
$poll=file_get_contents("set/tg_poll.txt");
$t_pm1=file_get_contents("set/tg_pm.txt");
$t_pm2=file_get_contents("set/tg_pmtez.txt");
$t_a=file_get_contents("set/tg_big.txt");
$t_o=file_get_contents("set/tg_oddiy.txt");
$t_ch=file_get_contents("set/tg_off.txt");
$t_t=file_get_contents("set/tg_fast.txt");
$t_i=file_get_contents("set/tg_eng.txt");
$t_e=file_get_contents("set/tg_eron.txt");
$r_b=file_get_contents("set/tg_1_new.txt");
$r_a=file_get_contents("set/tg_2_new.txt");
//get moneys telegram member pm auto new open

//get money youtube member like and glass open
$y_o=file_get_contents("set/yt_memb.txt");
$y_l=file_get_contents("set/yt_like.txt");
$y_d=file_get_contents("set/yt_dis.txt");
$y_p=file_get_contents("set/yt_pm.txt");
//get money youtube member like and glass clock

//get money instagram member like and glass open
$i_o=file_get_contents("set/inst_memb.txt");
$i_i=file_get_contents("set/inst_like.txt");
$i_p=file_get_contents("set/inst_pm.txt");
$i_t=file_get_contents("set/inst_tez.txt");
//get money instagram member like and glass clock
$cid = $message->chat->id;
$chat_id = $message->chat->id;
$text1 = $message->text;
$name = $message->from->first_name;
$username = $message->from->username;
$data = $update->callback_query->data;
$cid2 = $update->callback_query->message->chat->id; 
$cqid = $update->callback_query->id;
$clcid = $update->callback_query->message->chat->id;
$ch_user2 = $update->callback_query->message->chat->username;
$msgid = $update->callback_query->message->message_id;
$fadmin2 = $update->callback_query->from->id;
$fadmin = $message->from->id;
$cty = $message->chat->type;
$step = file_get_contents("step/$cid.step");
$mid = $message->message_id;
$tx = $message->text;
$id1 = $message->reply_to_message->from->id;   
$repmid = $message->reply_to_message->message_id; 
$repname = $message->reply_to_message->from->first_name;
$repuser = $message->reply_to_message->from->username;
$reply = $message->reply_to_message;
$sreply = $message->reply_to_message->text;
$name2 = $update->callback_query->from->first_name;
$username2 = $update->callback_query->from->username;
$about2 = $update->callback_query->from->about;
$lname2 = $update->callback_query->from->last_name;
$channel = $update->channel_post; 
$channel_text = $channel->text;
$channel_mid = $channel->message_id; 
$channel_id = $channel->chat->id; 
$channel_user = $channel->chat->username; 
$chanel_doc = $channel->document; 
$chanel_vid = $channel->video; 
$chanel_mus = $channel->audio; 
$chanel_voi = $channel->voice; 
$chanel_gif = $channel->animation; 
$chanel_fot = $channel->photo; 
$caption=$channel->caption;

/*soatlar*/
$timeuzb = date("H:i");
$timeusa = date("H:i");
$timerus=date("H:i",strtotime("1 hour"));
$timebra=date("H:i",strtotime("-5 hour"));
$timepor=date("H:i",strtotime("-1 hour"));
$timedub=date("H:i",strtotime("2 hour"));
$timearb=date("H:i",strtotime("0 hour"));
$timeisp=date("H:i",strtotime("0 hour"));
$timeger=date("H:i",strtotime("0 hour"));
$timeqir=date("H:i",strtotime("4 hour"));
$timeyap=date("H:i",strtotime("+7 hour"));
$sana1=date("d.m.y",strtotime("0 hour"));

/*start uchun so'z*/

if(file_get_contents("set/start.txt")){
}else{file_put_contents("set/start.txt","😌Assalom aleykum  <a href = 'tg://user?id=$cid'>$name</a>  !
💡Ushbu bot Raul Ake - ning Rasmiy boti!
✅ Vazifalari: ⏬
1- Rasm, Qidirish!📥
2- Mashhur odamlar haqida, Qidirish!📥
3- Maqolla,Qidirish!📥
4- Qiziqarli, Bo'lim!📝
🏠Kerakli menuni tanlang❗👇,");
}
$startxabar=file_get_contents("set/start.txt");





$data = $update->callback_query->data;
$qid = $update->callback_query->id;
$callcid = $update->callback_query->message->chat->id;
$calltext = $update->callback_query->message->text;
$clid = $update->callback_query->from->id;
$callmid = $update->callback_query->message->message_id;
$gid = $update->callback_query->message->chat->id;
$cqid = $update->callback_query->id;
$chiid = $update->channel_post;
$chuser = $chpost->chat->username;
$chmid = $chpost->message_id;
$chcaption = $chpost->caption;
$orqa = '⬅️ Orqaga';
$step = file_get_contents("step/$cid.step");
$userlar = file_get_contents("stat/users.txt");
$g_n = file_get_contents("narx.txt");


mkdir("step");
mkdir("stat");
mkdir("ref");
mkdir("pul");
mkdir("top");

$Uzb = file_get_contents("data/uzb.txt");
$Uzb1 = file_get_contents("data/uzb1.txt");
$Uzb3 = file_get_contents("data/uzb3.txt");
$Uzb4 = file_get_contents("data/uzb4.txt");
$to =  file_get_contents("data/$uid/token.txt");
mkdir("data/$uid");
mkdir("azo.dat");
mkdir("toop");
mkdir("toop/$cid");




if(file_get_contents("set/buyurtma.txt")){
}else{
file_put_contents("set/buyurtma.txt","➕ Buyurtma berish");
}
$buyurtma=file_get_contents("set/buyurtma.txt");

if(file_get_contents("set/status.txt")){
}else{
file_put_contents("set/status.txt","📊 Buyurtmani kuzatish");
}
$status=file_get_contents("set/status.txt");

if(file_get_contents("set/hisobim.txt")){
}else{
file_put_contents("set/hisobim.txt","💳 Hisobim");
}
$hisobim=file_get_contents("set/hisobim.txt");

if(file_get_contents("set/toldirish.txt")){
}else{
file_put_contents("set/toldirish.txt","💰 Pul ishlash");
}
$toldirish=file_get_contents("set/toldirish.txt");

if(file_get_contents("set/aloqa.txt")){
}else{
file_put_contents("set/aloqa.txt","📨 Yordam");
}
$aloqa=file_get_contents("set/aloqa.txt");

if(file_get_contents("set/yordam.txt")){
}else{
file_put_contents("set/yordam.txt","📚 Bot haqida");
}
$yordam=file_get_contents("set/yordam.txt");

$menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[["text"=>'🔍Rasm topish'],["text"=>'🔍Maqola qidirish'],['text'=>"🔍Hayoti"],],
[["text"=>'⛅ Ob-Havo °C'],["text"=>'⬛QR-Code'],['text'=>"🗃 Muchallar"]],
[["text"=>'✅Bu Qiziq'],["text"=>'Namoz🌙'],["text"=>'🔰 Foydali boʼlim']],
[['text'=>"📊 Statistika"],['text'=>"Vidiolar🥰"],['text'=>"🤖 Bot yasash🛠"]],
[['text'=>"😎 ⚔️ Bot ochilgan vaqt"]],
]
]);

//namoz menu

$main_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"😍Namoz😍"],['text'=>"😍Qur'on😍"]],
[['text'=>"😍Qirq farz😍"],['text'=>"😍Poklanish😍"]],
[['text'=>"😍6 Diniy kalima😍"],['text'=>"😍Qabrda bo‘ladigan savol-javoblar😍"]],
[['text'=>"😍Diniy bayramlar😍"],['text'=>"😍Ro'za😍"]],
[["text"=>'❎Orqaga']],
]
]);

//namoz

$organ_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🕋Namoz o'qish"],['text'=>"⏰Namoz vaqtlari"]],
[['text'=>"🌙Namoz haqida"],['text'=>"◀️Orqaga"]],
]
]);

$namoz_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🌅Bomdod"],['text'=>"🌁Peshin"]],
[['text'=>"🌇Asr"],['text'=>"🌆Shom"]],
[['text'=>"🌃Xufton"],['text'=>"🌙Namozdan keyingi zikrlar"]],
[['text'=>"🌙Ikki xayit namozi"],['text'=>"🌙Qazo namozlar"]],
[['text'=>"🌙Musofirning namozi"],['text'=>"🌙Juma namozi"]],
[['text'=>"🌙Janoza namozi"],['text'=>"◀️Orqaga"]],
]
]);

$vaqt_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🏙 Farg'ona"],['text'=>"🏙 Xiva"],],
 [['text'=>"🏙 Toshkent"],['text'=>"🏙 Namangan"],],
 [['text'=>"🏙 Buxoro"],['text'=>"🏙 Guliston"],],
 [['text'=>"🏙 Jizzax"],['text'=>"🏙 Zarafshon"],],
 [['text'=>"🏙 Qarshi"],['text'=>"🏙 Navoiy"],],
 [['text'=>"🏙 Nukus"],['text'=>"🏙 Samarqand"],],
 [['text'=>"🏙 Termiz"],['text'=>"🏙 Urganch"],],
 [['text'=>"◀️Orqaga"],],
]
]);

$namozh_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"Namoz Bu.."],['text'=>"Namozning Farzi.."],],
[['text'=>"Namozning Vojiblari.."],],
[['text'=>"Namozning Sunnatlar.."],['text'=>"Namozning Mustahablari.."],],
[['text'=>"Namozni buzuvchi amallar.."],],
[['text'=>"Namozning Makruhlari.."],['text'=>"Namozning mubohlari"],],
[['text'=>"Erkak va ayollar namozining farqlar"],],
[['text'=>"Namozni buzish joiz bo‘lgan o‘rinlar"],['text'=>"◀️Orqaga"],],
]
]);


//quron

$quron_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"📖Qur'on"],['text'=>"◀️Orqaga"]],
]
]);

$pora_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🎙1-pora🔉"],['text'=>"🎙2-pora🔉"],['text'=>"🎙3-pora🔉"],],
[['text'=>"🎙4-pora🔉"],['text'=>"🎙5-pora🔉"],['text'=>"🎙6-pora🔉"],],
[['text'=>"🎙7-pora🔉"],['text'=>"🎙8-pora🔉"],['text'=>"🎙9-pora🔉"],],
[['text'=>"🎙10-pora🔉"],['text'=>"🎙11-pora🔉"],['text'=>"🎙12-pora🔉"],],
[['text'=>"🎙13-pora🔉"],['text'=>"🎙14-pora🔉"],['text'=>"🎙15-pora🔉"],],
[['text'=>"🎙16-pora🔉"],['text'=>"🎙17-pora🔉"],['text'=>"🎙18-pora🔉"],],
[['text'=>"🎙19-pora🔉"],['text'=>"🎙20-pora🔉"],['text'=>"🎙21-pora🔉"],],
[['text'=>"🎙22-pora🔉"],['text'=>"🎙23-pora🔉"],['text'=>"🎙24-pora🔉"],],
[['text'=>"🎙25-pora🔉"],['text'=>"🎙26-pora🔉"],['text'=>"🎙27-pora🔉"],],
[['text'=>"🎙28-pora🔉"],['text'=>"🎙29-pora🔉"],['text'=>"🎙30-pora🔉"],],
[['text'=>"◀️Orqaga"]],
]
]);

$quran_menu = json_encode([
'resize_keyboard'=>true,
			'keyboard'=>[
				[['text'=>'📖Fotiha surasi']],				
[['text'=>'📖Baqara surasi'],['text'=>'📖Imron surasi'],['text'=>'📖Niso surasi']],
				[['text'=>'📖Maida surasi'],['text'=>'📖Anam surasi'],['text'=>'📖Arof surasi']],
				[['text'=>'??Anfol surasi'],['text'=>'📖Tavba surasi'],['text'=>'📖Yunus surasi']],
				[['text'=>'📖Hud surasi'],['text'=>'📖Yusuf surasi'],['text'=>'📖Rad surasi']],
				[['text'=>'📖Ibrohim surasi'],['text'=>'📖Hijr surasi'],['text'=>'📖Nahl surasi']],
				[['text'=>'📖Isro surasi'],['text'=>'📖Kahf surasi'],['text'=>'📖Maryam surasi']],
				[['text'=>'📖Toha surasi'],['text'=>'📖Anbiyo suarsi'],['text'=>'📖Haj surasi']],
				[['text'=>'📖Muminun surasi'],['text'=>'📖Nur surasi'],['text'=>'📖Furqon surasi']],
				[['text'=>'📖Shuaro surasi'],['text'=>'📖Naml surasi'],['text'=>'📖Qasos surasi']],
				[['text'=>'📖Ankabut surasi'],['text'=>'📖Rum Surasi'],['text'=>'📖Luqmon surasi']],
				[['text'=>'📖Sajda surasi'],['text'=>'📖Ahzob surasi'],['text'=>'📖Saba surasi']],
				[['text'=>'📖Fotir surasi'],['text'=>'📖Yosin surasi'],['text'=>'📖Soffat surasi']],
				[['text'=>'📖Sod surasi'],['text'=>'📖Zumar surasi'],['text'=>'📖Gofir surasi']],
				[['text'=>'📖Fussilat surasi'],['text'=>'📖Shoro surasi'],['text'=>'📖Zuxruf surasi']],
				[['text'=>'📖Zuhan surasi'],['text'=>'📖Jathiya surasi'],['text'=>'📖Ahqaf surasi']],
				[['text'=>'📖Muhammad surasi'],['text'=>'📖Fath surasi'],['text'=>'📖Hujurat surasi']],
				[['text'=>'📖Qof surasi'],['text'=>'📖Zuriyat surasi'],['text'=>'📖Tur surasi']],
				[['text'=>'📖Najim surasi'],['text'=>'📖Qamar surasi'],['text'=>'📖Rohman surasi']],
				[['text'=>'📖Voqiya surasi'],['text'=>'📖Hadid surasi'],['text'=>'📖Mujadila surasi']],
				[['text'=>'📖Hashir surasi'],['text'=>'📖Mumtahina surasi']],
				[['text'=>'📖Soff surasi'],['text'=>'📖Juma surasi'],['text'=>'📖Munofiqun surasi']],
				[['text'=>'📖Taghabun surasi'],['text'=>'📖Taloq surasi'],['text'=>'📖Tahrim surasi']],
				[['text'=>'📖Mulk surasi'],['text'=>'📖Qalam surasi'],['text'=>'📖Haqqa surasi']],
				[['text'=>'📖Muorij surasi'],['text'=>'📖Nuh surasi'],['text'=>'📖jinn surasi']],
				[['text'=>'📖Muzzammil surasi'],['text'=>'📖Muddathir surasi'],['text'=>'📖Qiyama surasi']],
				[['text'=>'📖Insan surasi'],['text'=>'📖Mursalat surasi'],['text'=>'📖Naba surasi']],
				[['text'=>'📖Naziat surasi'],['text'=>'📖Abasa surasi'],['text'=>'📖Takawir surasi']],
				[['text'=>'📖Infitar surasi'],['text'=>'📖Mutaffifin surasi'],['text'=>'📖Inshiqaq surasi']],
				[['text'=>'📖Burooj surasi'],['text'=>'📖Tariq surasi'],['text'=>'📖Ala surasi']],
				[['text'=>'📖Ghashiya surasi'],['text'=>'📖Fajir surasi'],['text'=>'📖Balad surasi']],
				[['text'=>'📖Shams surasi'],['text'=>'📖Lail surasi'],['text'=>'📖Dhuha surasi']],
				[['text'=>'📖Sharh surasi'],['text'=>'📖Tiyn surasi'],['text'=>'📖falaq surasi']],
				[['text'=>'📖Qadr surasi'],['text'=>'📖Bayyina surasi'],['text'=>'📖Zilzila surasi']],
				[['text'=>'📖Adiyat surasi'],['text'=>'📖Qaria surasi'],['text'=>'📖Takathur surasi']],
				[['text'=>'📖Asr surasi'],['text'=>'📖Hamza surasi'],['text'=>'📖Fil surasi']],
				[['text'=>'📖Quraysh surasi'],['text'=>'📖Moun surasi'],['text'=>'📖Kavsar surasi']],
				[['text'=>'📖Kofirun surasi'],['text'=>'📖Nosr surasi'],['text'=>'📖Masad surasi']],
[['text'=>'📖Ixlos surasi'],['text'=>'📖Falaq surasi'],['text'=>'📖Nos surasi']],
[['text'=>"◀️Orqaga"]],
]
]);

//poklanish

$gusl_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🚿G'usl haqida"]],
[['text'=>"🧖‍♂️ Tahorat"],['text'=>"🗻Tayammum"]],
[['text'=>"◀️Orqaga"]],
]
]);

//ro'za

$roza_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"😍Ro'za haqida😍"]],
[['text'=>"😍Ro'za duosi😍"],['text'=>"◀️Orqaga"]],
]
]);

//vidio

$vidio_menu = json_encode([
    'resize_keyboard'=>true,
     'keyboard'=>[
[['text'=>"Odiy Vidio💫"],['text'=>"Pro Vidio🔥"]],
[['text'=>"❎Orqaga"]]
]
]);

  $vidio_free_menu = json_encode([
    'resize_keyboard'=>true,
    'keyboard'=>[
      [['text'=>"A❤🔐"],['text'=>"B❤🔐"],['text'=>"D❤🔐"],['text'=>"E❤🔐"]],
[['text'=>"F❤🔐"],['text'=>"G❤🔐"],['text'=>"H❤🔐"],['text'=>"I❤🔐"]],
[['text'=>"J❤🔐"],['text'=>"K❤🔐"],['text'=>"L❤🔐"],['text'=>"M❤🔐"]],
[['text'=>"N❤🔐"],['text'=>"O❤🔐"],['text'=>"P❤🔐"],['text'=>"Q❤🔐"]],
[['text'=>"R❤🔐"],['text'=>"S❤🔐"],['text'=>"T❤🔐"],['text'=>"U❤🔐"]],
[['text'=>"V❤🔐"],['text'=>"X❤🔐"],['text'=>"Y❤🔐"],['text'=>"Z❤🔐"]],
[['text'=>"O'❤🔐"],['text'=>"G'❤🔐"],['text'=>"SH❤🔐"],['text'=>"CH❤🔐"]],
    [['text'=>"❎Orqaga"]],
    ]
    ]);

$vidio_pro_menu = json_encode([
    'resize_keyboard'=>true,
    'keyboard'=>[
      [['text'=>"A💫🥰"],['text'=>"B💫🥰"],['text'=>"D💫🥰"],['text'=>"E💫🥰"]],
[['text'=>"F💫🥰"],['text'=>"G💫🥰"],['text'=>"H💫🥰"],['text'=>"I💫🥰"]],
[['text'=>"J💫🥰"],['text'=>"K💫🥰"],['text'=>"L💫🥰"],['text'=>"M💫🥰"]],
[['text'=>"N💫🥰"],['text'=>"O💫🥰"],['text'=>"P💫🥰"],['text'=>"Q💫🥰"]],
[['text'=>"R💫🥰"],['text'=>"S💫🥰"],['text'=>"T💫🥰"],['text'=>"U💫🥰"]],
[['text'=>"V💫🥰"],['text'=>"X💫🥰"],['text'=>"Y💫🥰"],['text'=>"Z💫🥰"]],
[['text'=>"O'💫🥰"],['text'=>"G'💫🥰"],['text'=>"SH💫🥰"],['text'=>"CH💫🥰"]],
    [['text'=>"❎Orqaga"]],
    ]
    ]);


//smm tarmoqlar

$tarmoq=json_encode([
'inline_keyboard'=>[
[['text'=>"🟣 Instagram",'callback_data'=>"insta_tar"],['text'=>"🔵 Telegram",'callback_data'=>"tamir"],],
[['text'=>"⚫️ Tik-Tok",'callback_data'=>"tamir"],['text'=>"🔴 Youtube",'callback_data'=>"tamir"]],
]
]);

//orqaga stiker inlayn keyboard

$adminoken = json_encode([
"inline_keyboard"=>[
[["text"=>"🛠️ Coder","url"=>"https://t.me/Uxladiz"],],

]

]);

//ob havo andijon tumanlari

$tuman_a = json_encode([
"inline_keyboard"=>[
[["text"=>"♻️ Asaka tumani","callback_data"=>"asaka_tu"],["text"=>"♻️ Izboskan tumani","callback_data"=>"iz_tu"],],
[["text"=>"♻️ Marhamat tumani","callback_data"=>"ma_tu"],["text"=>"♻️ Oltinko'l tumani","callback_data"=>"ol_tu"],],
]

]);

//sms
//keyboard no1

$servis=json_encode([
'inline_keyboard'=>[
[['text'=>"🇮🇩Indoneziya",'callback_data'=>"tamir"],['text'=>"🇷🇺 Rossiya",'callback_data'=>"tamir"],],
[['text'=>"🇧🇷Braziliya",'callback_data'=>"tamir"],['text'=>"🏴󠁧󠁢󠁥󠁮󠁧󠁿Angliya",'callback_data'=>"tamir"]],
[['text'=>"🇺🇸Malayziya",'callback_data'=>"tamir"],['text'=>"🇮🇳Hindiston",'callback_data'=>"tamir"],],
[['text'=>"🇻🇳Vetnam",'callback_data'=>"tamir"],['text'=>"🇺🇦Ukraina",'callback_data'=>"tamir"]],
[['text'=>"🇺🇸AQSH",'callback_data'=>"tamir"],['text'=>"🇹🇷Turkiya",'callback_data'=>"tamir"],],
[['text'=>"Oldinga 🔜",'callback_data'=>"sms_oldin"],],
]
]);

//sms keyboard no2

$servis_2=json_encode([
'inline_keyboard'=>[
[['text'=>"🇪🇪Estoniya",'callback_data'=>"tamir"],['text'=>"🇰🇬Qirg'iziston",'callback_data'=>"tamir"]],
[['text'=>"🇷🇴Ruminiya",'callback_data'=>"tamir"],['text'=>"🇨🇦Kanada",'callback_data'=>"tamir"],],
[['text'=>"🇳🇮Argentina",'callback_data'=>"tamir"],['text'=>"🇰🇿Qozog'iston",'callback_data'=>"tamir"]],
[['text'=>"🇨🇴Kolumbiya",'callback_data'=>"tamir"],['text'=>"🇦🇲Armaniya",'callback_data'=>"tamir"]],
[['text'=>"🔙 Orqaga",'callback_data'=>"sms_orqa"],],
]
]);

mkdir("data");

//bosh menyu

$boshm = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[["text"=>'🔍Rasm topish'],["text"=>'🔍Maqola qidirish'],['text'=>"🔍Hayoti"],],
[["text"=>'⛅ Ob-Havo °C'],["text"=>'⬛QR-Code'],['text'=>"🗃 Muchallar"]],
[["text"=>'✅Bu Qiziq'],["text"=>'Namoz🌙'],["text"=>'🔰 Foydali boʼlim']],
[['text'=>"📊 Statistika"],['text'=>"Vidiolar🥰"],['text'=>"🤖 Bot yasash🛠"]],
[['text'=>"😎 ⚔️ Bot ochilgan vaqt"]],
]
]);

//sen sms bo'limi

if($text=="📞Nomer olish" and get_ok($cid)==1){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"🚀 Nomer olish uchun davlatlar ro'yxati:",
'parse_mode'=>'html',
  'reply_markup'=>$servis,
]);
}


$seen_sms = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[["text"=>'📞Nomer olish'],["text"=>'💡Xizmatlar']],
[["text"=>'❎Orqaga']],
]
]);

$foydali_menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[["text"=>'💬 Telegram Tillar'],["text"=>'🖼️ Telegram fon']],
[["text"=>'💱Valyuta kursi'],["text"=>'❎Orqaga']],
]
]);

$telegram_til = json_encode([
"inline_keyboard"=>[
[["text"=>"🇺🇿 O'zbek tili ⚡️","url"=>"tg://setlanguage?lang=uz-beta"],],
[["text"=>"🇹🇷 Turkiya tili ⚡️","url"=>"tg://setlanguage?lang=tr"],],
[["text"=>"🇸🇦 Arab tili ⚡️","url"=>"tg://setlanguage?lang=uz-beta"],],

]

]);

$bosh2 = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[["text"=>'📝Xabar yozish'],["text"=>'Tez kunda...']],
[["text"=>'❎Orqaga']],
]
]);

//ob havo menyu

$ob_viloyat = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[["text"=>'⛅ Andijon'],["text"=>'⛅ Buxoro']],
[["text"=>'⛅ Fargona'],["text"=>'⛅ Jizzax']],
[["text"=>'⛅ Xorazm'],["text"=>'⛅ Namangan']],
[["text"=>'⛅ Navoiy'],["text"=>'⛅ Qashqadaryo']],
[["text"=>'⛅ Toshkent'],["text"=>'⛅ Samarqand']],
[["text"=>'⛅ Sirdaryo'],["text"=>'⛅ Surxandaryo']],
[["text"=>'❎Orqaga']],
]
]);

$raul_xabar = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[["text"=>'📨 Yordam'],],
[["text"=>'♻️ Orqa']],
]
]);

$qz = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[["text"=>'🗞Futbol']],
[["text"=>'🇺🇿Dasturchi'],["text"=>'🌎Dunyo soatlari']],
[["text"=>'❎Orqaga']],
]
]);
/////https://yandex.uz/search/touch/?tasix=1&text=$text,


if($text == "r" or $text == "mu1"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://itunes.apple.com/search?term=bass",
 'parse_mode'=>"html",
]);
}

//foyda

if($text=="🔰 Foydali boʼlim" and get_ok($cid)==1){
	bot('sendChatAction',[
'chat_id'=>$cid,
'action'=>"typing"
]);
    bot('sendMessage',[
    'chat_id'=>$cid,
    'text'=>"Tanlang👇",
    'parse_mode'=>'html',
    'reply_markup'=>$foydali_menu
    ]);
}

if($text=="💬 Telegram Tillar" and get_ok($cid)==1){
    bot('sendMessage',[
    'chat_id'=>$cid,
    'text'=>"Telegramingiz tilini osongina o'zgartirish uchun quyidagi tillardan birini tanlang
",
    'parse_mode'=>'html',
    'reply_markup'=>$telegram_til
    ]);
}

if($text=="🖼️ Telegram fon" and get_ok($cid)==1){
    bot('sendMessage',[
    'chat_id'=>$cid,
    'text'=>"🖼️ Telegram fonlar  boʻlimga xush kelibsiz tanlang!
",
    'parse_mode'=>'html',
    ]);
    bot('SendPhoto',[
'chat_id'=>$cid,
'message_id'=>$callmid,
'photo'=>"https://t.me/botchi_botkanal/1130",
'caption'=>"Fon yoqan bo'lsa ✅️ ni bosib yuklab oling!
🆔️ Font raqami: 1",
'parse_mode'=>'html',
    'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅️",'callback_data'=>"fon11"],['text'=>"Keyingi🔜",'callback_data'=>"fon2"]],
]
])
]);
}

if($data=="fon2" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
bot('SendPhoto',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'photo'=>"https://t.me/botchi_botkanal/1128",
'caption'=>"Fon yoqan bo'lsa ✅️ ni bosib yuklab oling!
🆔️ Font raqami: 2",
'parse_mode'=>'html',
    'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙Avalgi",'callback_data'=>"fon1"],['text'=>"✅️",'callback_data'=>"fon22"],['text'=>"Keyingi🔜",'callback_data'=>"fon3"]],
]
])
]);
}

if($data=="fon1" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
bot('SendPhoto',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'photo'=>"https://t.me/botchi_botkanal/1130",
'caption'=>"Fon yoqan bo'lsa ✅️ ni bosib yuklab oling!
🆔️ Font raqami: 1",
'parse_mode'=>'html',
    'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅️",'callback_data'=>"fon11"],['text'=>"Keyingi🔜",'callback_data'=>"fon2"]],
]
])
]);
}

if($data=="fon3" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
bot('SendPhoto',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'photo'=>"https://t.me/botchi_botkanal/1131",
'caption'=>"Fon yoqan bo'lsa ✅️ ni bosib yuklab oling!
🆔️ Font raqami: 3",
'parse_mode'=>'html',
    'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙Avalgi",'callback_data'=>"fon2"],['text'=>"✅️",'callback_data'=>"fon33"],['text'=>"Keyingi🔜",'callback_data'=>"fon4"]],
]
])
]);
}

if($text=="💱Valyuta kursi" and get_ok($cid)==1){
    bot('sendMessage',[
    'chat_id'=>$cid,
    'text'=>"Valyutani tanlang",
    'parse_mode'=>'html',
    'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🇺🇸 AQSH dollari",'callback_data'=>"AQSH_V"],['text'=>"🇷🇺 Rubl",'callback_data'=>"rubl_v"]],
]
])
    ]);
}

if($data=="AQSH_V" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"Valyuta sotmoqchimisiz yoki sotib olmoqchimisiz?",
'parse_mode'=>'html',
    'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🇺🇸 USD ➔ 🇺🇿 UZS",'callback_data'=>"usd_uzs1"],['text'=>"🇺🇿 UZS ➔ 🇺🇸 USD",'callback_data'=>"uzs_usd1"]],
]
])
]);
}

$usd_uzs11 = json_encode([
'inline_keyboard'=>[
[['text'=>"Ko'proq ko'rsatish ➡️",'callback_data'=>"usd_uzs2"]],
]
]);

$usd_uzs1_admin = json_encode([
'inline_keyboard'=>[
[['text'=>"🔴 Tahrirlash",'callback_data'=>"usd_uzs1_taxrir"],['text'=>"Ko'proq ko'rsatish ➡️",'callback_data'=>"usd_uzs2"]],
]
]);

    mkdir("valyuta");
    mkdir("valyuta/aqsh");
    
    $usd_uzs_txt1=file_get_contents("valyuta/1.txt");
    
    $RAUL_BEK = "1838325935"; //Admin Id raqami qo'yiladi

if($data=="usd_uzs1_taxrir" and get_ok($callcid)==1){
	file_put_contents("valyuta/1.txt","usd_uzsr1");
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇸 USD ➔ 🇺🇿 UZS
♻️ Yangi valyutani kiriting!",
'parse_mode'=>'html',
    ]);
    }elseif($usd_uzs_txt1 == "usd_uzsr1"){
file_put_contents("valyuta/aqsh/1.txt",$text);
bot('sendMessage',[
'chat_id'=>$Uxladiz,
'text'=>"💲Valyuta
$text 
Ga o'zgartirildi",
]);
unlink("valyuta/1.txt");
}

$Uxladiz = "1838325935"; //Admin Id raqami qo'yiladi
$usd_uzs_txt=file_get_contents("valyuta/aqsh/1.txt");

if($data=="usd_uzs1" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"⚡ Valyuta kurslari: $sana1
⚡ $timedub da yangilandi",
'parse_mode'=>'html',
]);
if($callcid == $RAUL_BEK){
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇸 USD ➔ 🇺🇿 UZS

$usd_uzs_txt",
'parse_mode'=>'html',
    'reply_markup'=>$usd_uzs1_admin
    ]);
}else{
	bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇸 USD ➔ 🇺🇿 UZS

$usd_uzs_txt",
'parse_mode'=>'html',
    'reply_markup'=>$usd_uzs11
]);
}
}

$usd_uzs2_admin = json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️ Oldingi",'callback_data'=>"usd_uzs1"],['text'=>"🔴 Tahrirlash",'callback_data'=>"usd_uzs2_taxrir"],['text'=>"Keyingi ➡️",'callback_data'=>"usd_uzs3"]],
]
]);

$usd_uzs22 = json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️ Oldingi",'callback_data'=>"usd_uzs1"],['text'=>"Keyingi ➡️",'callback_data'=>"usd_uzs3"]],
]
]);

    $usd_uzs_txt2=file_get_contents("valyuta/2.txt");
    
    $Uxladiz = "1838325935"; //Admin Id raqami qo'yiladi

if($data=="usd_uzs2_taxrir" and get_ok($callcid)==1){
	file_put_contents("valyuta/2.txt","usd_uzsr2");
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇸 USD ➔ 🇺🇿 UZS
♻️ Yangi valyutani kiriting!",
'parse_mode'=>'html',
    ]);
    }elseif($usd_uzs_txt2 == "usd_uzsr2"){
file_put_contents("valyuta/aqsh/2.txt",$text);
bot('sendMessage',[
'chat_id'=>$RAUL_BEK,
'text'=>"💲Valyuta
$text 
Ga o'zgartirildi",
]);
unlink("valyuta/2.txt");
}


$Uxladiz = "1838325935"; //Admin Id raqami qo'yiladi
$usd_uzs2_txt=file_get_contents("valyuta/aqsh/2.txt");

if($data=="usd_uzs2" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
if($callcid == $Uxladiz){
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇸 USD ➔ 🇺🇿 UZS

$usd_uzs2_txt",
'parse_mode'=>'html',
    'reply_markup'=>$usd_uzs2_admin
    ]);
}else{
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇸 USD ➔ 🇺🇿 UZS

$usd_uzs2_txt",
'parse_mode'=>'html',
    'reply_markup'=>$usd_uzs22,
]);
}
}


$usd_uzs3_admin = json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️ Oldingi",'callback_data'=>"usd_uzs2"],['text'=>"🔴 Tahrirlash",'callback_data'=>"usd_uzs3_taxrir"]],
]
]);

$usd_uzs33 = json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️ Oldingi",'callback_data'=>"usd_uzs2"]],
]
]);

    $usd_uzs_txt3=file_get_contents("valyuta/3.txt");
    
    $Uxladiz = "1838325935"; //Admin Id raqami qo'yiladi

if($data=="usd_uzs3_taxrir" and get_ok($callcid)==1){
	file_put_contents("valyuta/3.txt","usd_uzsr3");
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇸 USD ➔ 🇺🇿 UZS
♻️ Yangi valyutani kiriting!",
'parse_mode'=>'html',
    ]);
    }elseif($usd_uzs_txt3 == "usd_uzsr3"){
file_put_contents("valyuta/aqsh/3.txt",$text);
bot('sendMessage',[
'chat_id'=>$Uxladiz,
'text'=>"💲Valyuta
$text 
Ga o'zgartirildi",
]);
unlink("valyuta/3.txt");
}


$Uxladiz = "1838325935"; //Admin Id raqami qo'yiladi
$usd_uzs3_txt=file_get_contents("valyuta/aqsh/3.txt");

if($data=="usd_uzs3" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
if($callcid == $Uxladiz){
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇸 USD ➔ 🇺🇿 UZS

$usd_uzs3_txt",
'parse_mode'=>'html',
    'reply_markup'=>$usd_uzs3_admin
    ]);
}else{
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇸 USD ➔ 🇺🇿 UZS

$usd_uzs3_txt",
'parse_mode'=>'html',
    'reply_markup'=>$usd_uzs33,
]);
}
}


//uzs usd

$uzs_usd1_admin = json_encode([
'inline_keyboard'=>[
[['text'=>"🔴 Tahrirlash",'callback_data'=>"uzs_usd1_taxrir"],['text'=>"Ko'proq ko'rsatish ➡️",'callback_data'=>"uzs_usd2"]],
]
]);

$uzs_usd11 = json_encode([
'inline_keyboard'=>[
[['text'=>"Ko'proq ko'rsatish ➡️",'callback_data'=>"uzs_usd2"]],
]
]);

    $uzs_usd_txt1=file_get_contents("valyuta/1.txt");
    
    $Uxladiz = "1838325935"; //Admin Id raqami qo'yiladi

if($data=="uzs_usd1_taxrir" and get_ok($callcid)==1){
	file_put_contents("valyuta/1.txt","uzs_usd1");
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇸 USD ➔ 🇺🇿 UZS
♻️ Yangi valyutani kiriting!",
'parse_mode'=>'html',
    ]);
    }elseif($uzs_usd_txt1 == "uzs_usd1"){
file_put_contents("valyuta/aqsh/R1.txt",$text);
bot('sendMessage',[
'chat_id'=>$Uxladiz,
'text'=>"💲Valyuta
$text 
Ga o'zgartirildi",
]);
unlink("valyuta/1.txt");
}


$Uxladiz = "1838325935"; //Admin Id raqami qo'yiladi
$uzs_usd1_txt=file_get_contents("valyuta/aqsh/R1.txt");

if($data=="uzs_usd1" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"⚡ Valyuta kurslari: $sana1
⚡ $timedub da yangilandi",
'parse_mode'=>'html',
]);
if($callcid == $Uxladiz){
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇿 UZS ➔ 🇺🇸 USD

$uzs_usd1_txt",
'parse_mode'=>'html',
    'reply_markup'=>$uzs_usd1_admin,
    ]);
}else{
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇿 UZS ➔ 🇺🇸 USD

$uzs_usd1_txt",
'parse_mode'=>'html',
    'reply_markup'=>$uzs_usd11,
]);
}
}



$uzs_usd2_admin = json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️ Oldingi",'callback_data'=>"uzs_usd1"],['text'=>"🔴 Tahrirlash",'callback_data'=>"uzs_usd2_taxrir"],['text'=>"Keyingi ➡️",'callback_data'=>"uzs_usd3"]],
]
]);

$uzs_usd22 = json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️ Oldingi",'callback_data'=>"uzs_usd1"],['text'=>"Keyingi ➡️",'callback_data'=>"uzs_usd3"]],
]
]);

    $uzs_usd_txt2=file_get_contents("valyuta/2.txt");
    
    $Uxladiz = "1838325935"; //Admin Id raqami qo'yiladi

if($data=="uzs_usd2_taxrir" and get_ok($callcid)==1){
	file_put_contents("valyuta/2.txt","uzs_usd2");
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇸 USD ➔ 🇺🇿 UZS
♻️ Yangi valyutani kiriting!",
'parse_mode'=>'html',
    ]);
    }elseif($uzs_usd_txt2 == "uzs_usd2"){
file_put_contents("valyuta/aqsh/R2.txt",$text);
bot('sendMessage',[
'chat_id'=>$Uxladiz,
'text'=>"💲Valyuta
$text 
Ga o'zgartirildi",
]);
unlink("valyuta/2.txt");
}


$Uxladiz = "1838325935"; //Admin Id raqami qo'yiladi
$uzs_usd2_txt=file_get_contents("valyuta/aqsh/R2.txt");

if($data=="uzs_usd2" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
if($callcid == $Uxladiz){
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇿 UZS ➔ 🇺🇸 USD

$uzs_usd2_txt",
'parse_mode'=>'html',
    'reply_markup'=>$uzs_usd2_admin,
    ]);
}else{
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇿 UZS ➔ 🇺🇸 USD

$uzs_usd2_txt",
'parse_mode'=>'html',
    'reply_markup'=>$uzs_usd22,
]);
}
}





$uzs_usd3_admin = json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️ Oldingi",'callback_data'=>"uzs_usd2"],['text'=>"🔴 Tahrirlash",'callback_data'=>"uzs_usd3_taxrir"]],
]
]);

$uzs_usd33 = json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️ Oldingi",'callback_data'=>"uzs_usd2"]],
]
]);

    $uzs_usd_txt3=file_get_contents("valyuta/3.txt");
    
    $Uxladiz = "1838325935"; //Admin Id raqami qo'yiladi

if($data=="uzs_usd3_taxrir" and get_ok($callcid)==1){
	file_put_contents("valyuta/3.txt","uzs_usd3");
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇸 USD ➔ 🇺🇿 UZS
♻️ Yangi valyutani kiriting!",
'parse_mode'=>'html',
    ]);
    }elseif($uzs_usd_txt3 == "uzs_usd3"){
file_put_contents("valyuta/aqsh/R3.txt",$text);
bot('sendMessage',[
'chat_id'=>$Uxladiz,
'text'=>"💲Valyuta
$text 
Ga o'zgartirildi",
]);
unlink("valyuta/3.txt");
}


$Uxladiz = "1838325935"; //Admin Id raqami qo'yiladi
$uzs_usd3_txt=file_get_contents("valyuta/aqsh/R3.txt");

if($data=="uzs_usd3" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
if($callcid == $Uxladiz){
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇿 UZS ➔ 🇺🇸 USD

$uzs_usd3_txt",
'parse_mode'=>'html',
    'reply_markup'=>$uzs_usd3_admin,
    ]);
}else{
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇿 UZS ➔ 🇺🇸 USD

$uzs_usd3_txt",
'parse_mode'=>'html',
    'reply_markup'=>$uzs_usd33,
]);
}
}



if($data=="rubl_v" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"Valyuta sotmoqchimisiz yoki sotib olmoqchimisiz?",
'parse_mode'=>'html',
    'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🇷🇺 RUB ➔ 🇺🇿 UZS",'callback_data'=>"rub_uzs1"],['text'=>"🇺🇿 UZS ➔ 🇷🇺 RUB",'callback_data'=>"uzs_rub1"]],
]
])
]);
}



//rubl

mkdir("valyuta/ru");

$rubl_uzs1_admin = json_encode([
'inline_keyboard'=>[
[['text'=>"🔴 Tahrirlash",'callback_data'=>"rubl_uzs1_taxrir"],['text'=>"Ko'proq ko'rsatish ➡️",'callback_data'=>"rub_uzs2"]],
]
]);

$rubl_uzs11 = json_encode([
'inline_keyboard'=>[
[['text'=>"Ko'proq ko'rsatish ➡️",'callback_data'=>"rub_uzs2"]],
]
]);

    $rubl_uzs_txt1=file_get_contents("valyuta/1.txt");
    
    $Uxladiz = "1838325935"; //Admin Id raqami qo'yiladi

if($data=="rubl_uzs1_taxrir" and get_ok($callcid)==1){
	file_put_contents("valyuta/1.txt","rubl_uzs1");
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇷🇺 RUB ➔ 🇺🇿 UZS
♻️ Yangi valyutani kiriting!",
'parse_mode'=>'html',
    ]);
    }elseif($rubl_uzs_txt1 == "rubl_uzs1"){
file_put_contents("valyuta/ru/1.txt",$text);
bot('sendMessage',[
'chat_id'=>$Uxladiz,
'text'=>"💲Valyuta
$text 
Ga o'zgartirildi",
]);
unlink("valyuta/1.txt");
}


$Uxladiz = "1838325935"; //Admin Id raqami qo'yiladi
$rubl_uzs1_txt=file_get_contents("valyuta/ru/1.txt");

if($data=="rub_uzs1" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"⚡ Valyuta kurslari: $sana1
⚡ $timedub da yangilandi",
'parse_mode'=>'html',
]);
if($callcid == $RAUL_BEK){
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇷🇺 RUB ➔ 🇺🇿 UZS

$rubl_uzs1_txt",
'parse_mode'=>'html',
    'reply_markup'=>$rubl_uzs1_admin,
    ]);
}else{
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇷🇺 RUB ➔ 🇺🇿 UZS

$rubl_uzs1_txt",
'parse_mode'=>'html',
    'reply_markup'=>$rubl_uzs11,
]);
}
}



if($data=="rub_uzs2" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇷🇺 RUB ➔ 🇺🇿 UZS

11. O‘zsanoatqurilishbank - 135 so'm
12. Uzagroeksportbank - 134 so'm
13. Tenge Bank - 132 so'm
14. Qishloq qurulish bank - 130 so'm
15. Orient Finans Bank - 130 so'm
16. Ravnaq-bank - 130 so'm
17. Madad Invest Bank - 125 so'm
18. Turon bank - 125 so'm
19. Ipoteka bank - 124 so'm
20. KDB Bank Uzbekiston - 120 so'm",
'parse_mode'=>'html',
    'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️ Oldingi",'callback_data'=>"rub_uzs1"],['text'=>"Keyingi ➡️",'callback_data'=>"rub_uzs3"]],
]
])
]);
}

if($data=="rub_uzs3" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇷🇺 RUB ➔ 🇺🇿 UZS

21. Davr bank - 115 so'm
22. Agrobank - 110 so'm
23. Aloqabank - 110 so'm
24. Hi-Tech Bank - 110 so'm
25. Anor bank - 110 so'm
26. Universal bank - 110 so'm
27. Xalq banki - 110 so'm",
'parse_mode'=>'html',
    'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️ Oldingi",'callback_data'=>"rub_uzs2"]],
]
])
]);
}

if($data=="uzs_rub1" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"⚡ Valyuta kurslari: $sana1
⚡ $timedub da yangilandi",
'parse_mode'=>'html',
]);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇿 UZS ➔ 🇷🇺 RUB

1. Agrobank - 180 so'm
2. Xalq banki - 180 so'm
3. Hamkorbank - 181 so'm
4. Aloqabank - 181 so'm
5. Anor bank - 181 so'm
6. Trastbank - 182 so'm
7. Ipoteka bank - 182 so'm
8. Tenge Bank - 182 so'm
9. Kapitalbank - 183 so'm
10. Universal bank - 185 so'm",
'parse_mode'=>'html',
    'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"Ko'proq ko'rsatish ➡️",'callback_data'=>"uzs_rub2"]],
]
])
]);
}

if($data=="uzs_rub2" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇿 UZS ➔ 🇷🇺 RUB

11. Turon bank - 189 so'm
12. Uzagroeksportbank - 189 so'm
13. Davr bank - 190 so'm
14. Infinbank - 190 so'm
15. Orient Finans Bank - 190 so'm
16. Ipak Yo'li Bank - 190 so'm
17. Ravnaq-bank - 190 so'm
18. O‘zsanoatqurilishbank - 190 so'm
19. Qishloq qurulish bank - 195 so'm
20. Madad Invest Bank - 195 so'm",
'parse_mode'=>'html',
    'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️ Oldingi",'callback_data'=>"uzs_rub1"],['text'=>"Keyingi ➡️",'callback_data'=>"uzs_rub3"]],
]
])
]);
}

if($data=="uzs_rub3" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
    'text'=>"🇺🇿 UZS ➔ 🇷🇺 RUB

21. Ziraat Bank - 200 so'm
22. Garant Bank (Savdogarbank) - 200 so'm
23. Hi-Tech Bank - 200 so'm
24. NBU - 200 so'm
25. Poytaxt bank - 200 so'm
26. Asakabank - 200 so'm
27. KDB Bank Uzbekiston - 205 so'm",
'parse_mode'=>'html',
    'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️ Oldingi",'callback_data'=>"uzs_rub2"]],
]
])
]);
}

//panel lar



//////}}} mashurlar.  https://newssearch.yandex.uz/news/search?text=$text


if($text=="📝Xabar yozish" and get_ok($cid)==1){
  bot('sendMessage',[
  'chat_id'=>$cid,
  'message_id'=>$mid,
  'text'=>"Xabaringizni kiriting!",
  'reply_markup'=>$rpl,
    ]);
    }
    if($reply=="Xabaringizni kiriting!"){
      bot('sendMessage',[
      'chat_id'=>$admin,
      'text'=>"Xabar keldi!
➖➖➖➖➖➖➖➖➖➖➖➖➖➖
🧒Yuboruvchi: <a href = 'tg://user?id=$uid'>$name</a>
🔷Usernamesi: @$username
🆔️Raqami: <a href = 'tg://user?id=$uid'>$uid</a>
📱$nomer
➖➖➖➖➖➖➖➖➖➖➖➖➖➖

🗒️Xabar: $text

➖➖➖➖➖➖➖➖➖➖➖➖➖➖

Javob yozish uchun  /sms 🆔️
Shu tarzda yozing!✅
⌚Soat: $timeuzb ",
'parse_mode'=>'html',
]);
sleep(2);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Yaxshi adminlarga xabaringiz yetkazildi!✅
👨‍💻Ibragimov sizga 24 soat ichida javob yozadi!",
'parse_mode'=>"markdown",
'reply_markup'=>$bosh2,
]);
}


if(mb_stripos($text,"/sms") !== false){
if($cid == $admin){
$ex = explode(" ",$text);
$sms = str_replace("/sms $ex[1]","",$text);
$ismi = $message->from->first_name;
if(mb_stripos($ex[1],"@") !== false){
$ssl = str_replace("@","",$ex[1]);
$egasi = "t.me/$ssl";
}else{
$egasi = "tg://user?id=$ex[1]";
$eegasi = "$ex[1]";
}
bot('sendMessage',[
'chat_id'=>$ex[1],
'text'=>"[👨‍💻Admin👨‍💻](tg://user?id=$admin) dan javob keldi!✅


💌Javob: $sms

⏰Soat: $timeuzb ",
'parse_mode'=>"markdown", 
]);
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"[👤Savol bergan odam👤]($egasi)ga xabaringiz yuborildi📩",
'parse_mode'=>"markdown", 
]);
}else{
bot("sendMessage",[
'chat_id'=>$cid,
'text'=> "<b>Bu bo‘limni faqat bot administratori ishlata oladi!</b>",
'parse_mode'=>'Markdown',
]);
}
}

if($text=="❎Orqaga" and get_ok($cid)==1){
	bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"🏠",
'parse_mode'=>'html',
  'reply_markup'=>$adminoken,
  ]);
  $soat = date('H:i', strtotime('0 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/namangan-province/chodak/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>♻  Bosh menuga qaytdingiz!</b>",
'parse_mode'=>'html',
  'reply_markup'=>$boshm,
]);
unlink("data/uzb4.txt");
unlink("data/uzb1.txt");
unlink("data/uzb3.txt");
unlink("data/uzb.txt");
}

if($text=="♻️ Orqa" and get_ok($cid)==1){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>♻  Bu qiziq bo'limiga qaytdingiz!  </b>",
'parse_mode'=>'html',
  'reply_markup'=>$qz,
]);
}

if($text=="💡Xizmatlar" and get_ok($cid)==1){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"Kerakli tarmoqni tanlang ♻️",
'parse_mode'=>'html',
  'reply_markup'=>$tarmoq,
]);
}

//fon

if($data=="fon11" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
bot('SendDocument',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'document'=>"https://t.me/botchi_botkanal/1127",
'caption'=>"🤖 Tayorlab berovchi: @sotiladigan_botla",
'parse_mode'=>'html',
]);
}

if($data=="fon22" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
bot('SendDocument',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'document'=>"https://t.me/botchi_botkanal/1129",
'caption'=>"🤖 Tayorlab berovchi: @Sotiladigan_botla",
'parse_mode'=>'html',
]);
}

if($data=="fon33" and get_ok($callcid)==1){
	   	bot('deleteMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
]);
bot('SendDocument',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'document'=>"https://t.me/botchi_botkanal/1132",
'caption'=>"🤖 Tayorlab berovchi: @vkmaudiosbot",
'parse_mode'=>'html',
]);
}


//vidio

if($text=="Vidiolar🥰" and get_ok($cid)==1){
    bot('sendMessage',[
    'chat_id'=>$cid,
    'text'=>"Tanlang👇",
    'parse_mode'=>'html',
    'reply_markup'=>$vidio_menu,
    ]);
}

if($text=="Odiy Vidio💫" and get_ok($cid)==1){
bot('sendMessage',[
'chat_id'=>$cid,
   'text'=>"<b>📋 Quyidagilardan birini tanlang:</b>",
    'parse_mode'=>'html',
'reply_markup'=>$vidio_free_menu
]);
}

if($text=="Pro Vidio🔥" and get_ok($cid)==1){
bot('sendMessage',[
'chat_id'=>$cid,
   'text'=>"<b>📋 Quyidagilardan birini tanlang:</b>",
    'parse_mode'=>'html',
'reply_markup'=>$vidio_pro_menu
]);	
}

if($text == "A❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/57",
'caption'=>"A harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//b
if($text == "B❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/58",
'caption'=>"B harfiga Video Tayyor 😉

➖➖➖➖➖
@vkmaudiosbot Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//d
if($text == "D❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/59",
'caption'=>"D harfiga Video Tayyor 😉

➖➖➖➖➖
@vkmaudiosbot Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//e
if($text == "E❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/60",
'caption'=>"E harfiga Video Tayyor 😉

➖➖➖➖➖
@vkmaudiosbot Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//f
if($text == "F❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/61",
'caption'=>"F harfiga Video Tayyor 😉

➖➖➖➖➖
@vkmaudiosbot Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//g
if($text == "G❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/62",
'caption'=>"G harfiga Video Tayyor 😉

➖➖➖➖➖
@vkmaudiosbot Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//h
if($text == "H❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/63",
'caption'=>"H harfiga Video Tayyor 😉

➖➖➖➖➖
@Vkmaudiosbot Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//i
if($text == "I❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/64",
'caption'=>"I harfiga Video Tayyor 😉

➖➖➖➖➖
@vkmaudiosbot Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//j
if($text == "J❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/65",
'caption'=>"J harfiga Video Tayyor 😉

➖➖➖➖➖
@vkmaudiosbot Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//k
if($text == "K❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/66",
'caption'=>"K harfiga Video Tayyor 😉

➖➖➖➖➖
@vkmaudiosbot Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//l
if($text == "L❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/67",
'caption'=>"L harfiga Video Tayyor 😉

➖➖➖➖➖
@vkmaudiosbot Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//m
if($text == "M❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/68",
'caption'=>"M harfiga Video Tayyor 😉

➖➖➖➖➖
@vkmaudiosbot Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//n
if($text == "N❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/69",
'caption'=>"N harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//o
if($text == "O❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/70",
'caption'=>"O harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//p
if($text == "P❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/71",
'caption'=>"P harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//q
if($text == "Q❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/72",
'caption'=>"Q harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//r
if($text == "R❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/73",
'caption'=>"R harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//s
if($text == "S❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/74",
'caption'=>"S harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//t
if($text == "T❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/75",
'caption'=>"T harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//u
if($text == "U❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/Bizziy_music/44",
'caption'=>"U harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//v
if($text == "V❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/Bizziy_music/45",
'caption'=>"V harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//X
if($text == "X❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/Bizziy_music/46",
'caption'=>"X harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//y
if($text == "Y❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/Bizziy_music/47",
'caption'=>"Y harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
///o'
if($text == "O'❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/Bizziy_music/49",
'caption'=>"O' harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//G'
if($text == "G'❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/Bizziy_music/50",
'caption'=>"G' harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//sh
if($text == "SH❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/Bizziy_music/51",
'caption'=>"SH harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//ch
if($text == "CH❤🔐"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/Bizziy_music/52",
'caption'=>"CH harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//sevinch
if($text == "Sevinch🍃"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/botchi_botkanal/187",
'caption'=>"Sevinch🍂 ismiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
#######pro#####
if($text == "A💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/15",
'caption'=>"A harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//b
if($text == "B💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/16",
'caption'=>"B harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//d
if($text == "D💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/17",
'caption'=>"D harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//e
if($text == "E💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/18",
'caption'=>"E harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//f
if($text == "F💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/19",
'caption'=>"F harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//g
if($text == "G💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/20",
'caption'=>"G harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//h
if($text == "H💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/21",
'caption'=>"H harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//i
if($text == "I💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/22",
'caption'=>"I harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//j
if($text == "J💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/23",
'caption'=>"J harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//k
if($text == "K💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/24",
'caption'=>"K harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//l
if($text == "L💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/25",
'caption'=>"L harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//m
if($text == "M💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/26",
'caption'=>"M harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//n
if($text == "N💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/27",
'caption'=>"N harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//o
if($text == "O💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/28",
'caption'=>"O harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//p
if($text == "P💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/29",
'caption'=>"P harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//q
if($text == "Q💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/30",
'caption'=>"Q harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//r
if($text == "R💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/31",
'caption'=>"R harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//s
if($text == "S💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/32",
'caption'=>"S harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//t
if($text == "T💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/33",
'caption'=>"T harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//u
if($text == "U💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/34",
'caption'=>"U harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//v
if($text == "V💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/35",
'caption'=>"V harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//X
if($text == "X💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/36",
'caption'=>"X harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//y
if($text == "Y💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/37",
'caption'=>"Y harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
///z
if($text == "Z💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/38",
'caption'=>"Z harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
///o'
if($text == "O'💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/39",
'caption'=>"O' harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//G'
if($text == "G'💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/40",
'caption'=>"G' harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//sh
if($text == "SH💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/41",
'caption'=>"SH harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}
//ch
if($text == "CH💫🥰"){
bot('Sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/SARDORCHIK_MUSIC/42",
'caption'=>"CH harfiga Video Tayyor 😉

➖➖➖➖➖
@SUPER_UZ_ROBOT Tomonidan Yasab Berildi!
Boshqa harfga yozish uchun shunchaki istalgan harfingizni yuboring!
----------------------------------------------",
'parse_mode'=>'html',
]);
}

//namoz

if($text=="Namoz🌙" and get_ok($cid)==1){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"$text Kerakli bo'limni tanlang ♻️",
'parse_mode'=>'html',
  'reply_markup'=>$main_menu,
]);
}


if($tx == "◀️Orqaga"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"🤗<b>Marhamat o‘zingizga kerakli bo‘limni tanlang.</b>",
	'parse_mode'=>"html",	'reply_markup'=>$main_menu,
	]);
	}


if($tx == "😍Namoz😍"){
	bot('sendMessage',[
	'chat_id'=>$cid,
	'text'=>"🤗<b>Marhamat o‘zingizga kerakli bo‘limni tanlang.</b>",
	'parse_mode'=>"html",
	'reply_markup'=>$organ_menu,
	]);
	}
	
	if($tx == "🕋Namoz o'qish"){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"🤗<b>Marhamat o‘zingizga kerakli bo‘limni tanlang.</b>",
'parse_mode'=>'html',
'reply_markup'=>$namoz_menu,
]);
}

if($tx == "🌅Bomdod"){
		bot('sendVideo',[
		'chat_id'=>$cid,	
		'video'=>"https://t.me/UzMaxWolf/5",
'caption'=>"Bomdod namozi o‘qilish tartibi.(Erkaklar uchun)",
]);
bot('SendVideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/UzMaxWolf/6",
'caption'=>"Bomdod namozi o‘qilish tartibi.(Ayollar uchun)",
'parse_mode'=>'html',
'reply_markup'=>$namoz_menu,		
]);
}
 
if($tx == "🌁Peshin"){
	bot('SendVideo',[
	'chat_id'=>$cid,	
	'video'=>"https://t.me/UzMaxWolf/7",
'caption'=>"Peshin namozi o‘qilish tartibi.(Erkaklar uchun)",
]);
bot('SendVideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/UzMaxWolf/8",
'caption'=>"Peshin namozi o‘qilish tartibi.(Ayollar uchun)",
	'parse_mode'=>"html",
	'reply_markup'=>$namoz_menu,
]);
}

if($tx == "🌇Asr"){
	bot('sendvideo',[
	'chat_id'=>$cid,
'video'=>"https://t.me/UzMaxWolf/9",
'caption'=>"Asr namozi o‘qilish tartibi.(Erkaklar uchun)",
]);
bot('sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/UzMaxWolf/10",
'caption'=>"Asr namozi o‘qilish tartibi.(Ayollar uchun)",
	'parse_mode'=>"html",
'reply_markup'=>$namoz_menu,
	]);
	}
	
	if($tx == "🌆Shom"){
	bot('sendvideo',[
	'chat_id'=>$cid,
'video'=>"https://t.me/UzMaxWolf/11",
'caption'=>"Shom namozi o‘qilish tartibi.(Erkaklar uchun)",
]);
bot('sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/UzMaxWolf/12",
'caption'=>"Shom namozi o‘qilish tartibi.(Ayollar uchun)",
	'parse_mode'=>"html",
	'reply_markup'=>$namoz_menu,
	]);
	}
	
		if($tx == "🌃Xufton"){
	bot('sendvideo',[
	'chat_id'=>$cid,
'video'=>"https://t.me/UzMaxWolf/13",
'caption'=>"Xufton namozi o‘qilish tartibi.(Erkaklar uchun)",
]);
bot('sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/UzMaxWolf/14",
'caption'=>"Xufton namozi o‘qilish tartibi.(Ayollar uchun)",
	'parse_mode'=>"html",
'reply_markup'=>$namoz_menu,
	]);
	}
	
	if($tx == "🌙Janoza namozi"){
		bot('sendvideo',[
		'chat_id'=>$cid,	'video'=>"https://t.me/UzMaxWolf/15",
'caption'=>"Janoza namozining o‘qilish tartibi.",
	'parse_mode'=>"html",	'reply_markup'=>$namoz_menu,
]);
}

if($tx == "🌙Namozdan keyingi zikrlar"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"NAMOZDAN KEYINGI ZIKRLAR

Namoz salom bilan tugaydi. Salomdan keyingi amallar (tasbehotu duolar) majburiy emas, ammo nihoyatda savoblidir.
Farz namozlaridan keyin quyidagi duoni o‘qish sunnatdir:
Allohumma antas-salam va minkas-salam. Tabarokta ya zaljalali val ikrom.
Mazmuni:
Ey Allohim, Sen barcha ayb-nuqsonlardan poksan. Barcha salomatlik va rahmat Sendandir. Ey azamat va qudrat egasi bo‘lgan Allohim, Sening shoning ulug‘dir.
Umuman, har vaqt namozni tugatgandan so‘ng Oyatal kursi o‘qilsa, tasbehot qilinsa, savobi ulug‘ bo‘ladi.",
'parse_mode'=>"html",
'reply_markup'=>$namoz_menu,
]);
}

if($tx == "🌙Musofirning namozi"){
	bot('sendMessage',[
	'chat_id'=>$cid,
	'text'=>"Musofir namozi
Bizning dinimiz qulaylik, insonlarga marhamat dinidir. Chunonchi, u musofirlarga ham ancha yengilliklarni muhayyo qilib qo‘ygan. Yashab turgan joyidan o‘rtacha yurishda kamida 18 soatlik (90 chaqirim) masofaga o‘n besh kundan oz muddatni niyat qilib yo‘lga chiqqan kishi qishlog‘i yoki shahrining oxirgi uylari ko‘rinmay qolgan daqiqadan boshlab musofir hisoblanadi. O‘n besh kunga yo bundan ko‘pga niyat qilib chiqilsa, yo‘ldagina musofir sanaladi, borayotgan manzilining dastlabki uylari ko‘ringandan boshlab esa, muqim hukmiga o‘tadi va namozlarini to‘liq o‘qiydi.

Musofir odam to‘rt rakatlik farz namozlarini ikki rakatga qisqartirib (bomdod namozining farzi kabi) o‘qiydi. Biroq shom namozining uch rakat farzi va uch rakatlik vitr namozlarini to‘liq ado etadi. Agar musofir kishi muqim kishiga ergashib namoz o‘qisa, to‘rt rakatlik farzlarni ham to‘liq o‘qiydi. Muqim kishi musofir kishiga iqtido qilib namoz o‘qiyotgan bo‘lsa, unda imom ikki rakatdan so‘ng salom bergach, ergashuvchi salom bermaydi, ichida «Allohu akbar» deb qiyomga turadi-da, qolgan ikki rakatni mustaqil o‘zi o‘qib tugatadi.",
'parse_mode'=>"html",
'reply_markup'=>$namoz_menu
]);
}

if($tx == "🌙Ikki xayit namozi"){
	bot('sendMessage',[
	'chat_id'=>$cid,
	'text'=>"Hayit namozlari ikki rakat vojib namoz bo‘lib, quyidagicha o‘qiladi: jamoat namoz o‘qishga hozir bo‘lib, saf tortganidan so‘ng hayit namozi o‘qishga niyat qilib, takbiri tahrima aytiladi (hayit namozlari uchun iqomat aytilmaydi). Va qo‘llar bog‘lanib, kindik ostida tutiladi. Hayit namozlariga bunday niyat qilinadi: «Shu vaqtda vojib bo‘lgan ro‘za (qurbon) hayiti namozini barcha takbirlari bilan shu imomga iqtido qilib, yuzimni Ka‘baning bir tarafiga qaratib, xolis Alloh uchun o‘qishni niyat qildim». Niyatdan so‘ng sano o‘qiladi. So‘ng imom eshittirib (qavm ichlarida) uch bor takbir («Allohu akbar») aytadi. Har takbirda qo‘llar quloqlar to‘g‘risigacha ko‘tariladi. Takbirlar orasida qo‘llar bog‘lanmaydi, yonda tutiladi. Bu holda uch bor takbir aytilgach, qo‘llar bog‘lanadi. So‘ng imom eshittirib qiroat qiladi, qavm jim eshitadi. Qiroatdan so‘ng ruku‘ va sajda qilinib, ikkinchi rakatga turiladi. Ikkinchi rakatda imom qiroatni tugatganidan so‘ng, rukudan oldin birinchi rakatda aytilgan tarzda uch bor takbir aytiladi. Va yana bir to‘rtinchi takbir aytilib, ruku‘ga boriladi va sajda qilinadi. Sajdadan so‘ng o‘tirib tashahhud, salovot va duo o‘qib salom beriladi.

Salomdan so‘ng imom minbarga chiqib, ikki xutba o‘qiydi. Imom birinchi xutbani ketma-ket to‘qqiz takbir, ikkinchi xutbani yetti takbir aytib boshlashi va ikkinchi xutbani o‘n to‘rt takbir aytib tugatishi mustahabdir.

Ikki hayit namoziga g‘usl qilib, eng yaxshi kiyimlarini kiyib, xushbo‘y bo‘lib borish sunnatdir. Ro‘za hayiti namozini ado qilishga borishdan oldin biror narsa yeb olish sunnat bo‘ladi. Qurbon hayiti namozini o‘qib bo‘lguncha esa hech narsa yemaslik sunnatdir. Qurbon hayiti namozini o‘qishga borishda yo‘lda ovoz chiqarib takbiri tashriq aytiladi.",
'parse_mode'=>"html",
'reply_markup'=>$namoz_menu,
]);
}

if($tx == "🌙Qazo namozlar"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"QAZO NAMOZLARI

Mo‘min-musulmonlar namozlarini doimo vaqtida o‘qishga harakat qilishlari lozim. Lekin biror sabab bilan o‘qilmay qolsa, u namozning qazosi o‘qilishi kerak. Farz namozlar va vitr namozi qoldirilsa, qazo qilib o‘qiladi.
Qazo namozi va umuman har qanday namoz o‘qish makruh hisoblangan uch vaqt borki, bular kun chiqish, kun botish va kun tikkaga kelgan (qiyom) paytlaridir.
Namozni o‘tkazib yuborish katta gunohdir. Binobarin, qazo namozi o‘qilgach, Alloh taolodan mag‘firat tilash va har namozni o‘z vaqtida, qazo qilmay o‘qishni nasib etishini so‘rab duo qilish kerak.


SAJDAI SAHV

Namozning farz yo vojiblaridan biri vaqtidan kechiktirib bajarilsa yoki vojib amali unutilib, bajarilmasa, qa‘dai oxirada (oxirgi o‘tirishda) faqat «Attahiy- yat» o‘qilib, o‘ng tomonga salom beradi va «Allohu akbar», deb ikki marta sajda qiladi va yana o‘tirgan holda «Attahiyyat», «Salovot», «Robbana» duolarini o‘qib, o‘ng va chap tomonga salom berib namozni tugallaydi. Bu ikki sajda «sajdai sahv» (xatoni o‘nglaydigan sajda) deyiladi.",
'parse_mode'=>"html",
'reply_markup'=>$namoz_menu,
]);
}

if($tx == "🌙Juma namozi"){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"Tartibi 

Juma namozi ikki rakat farz boʻlib, undan oldin va keyin toʻrt rakat sunnat oʻqiladi. Ilk va oxirgi sunnatlar peshin namozining sunnatlari kabi oʻqiladi. Imomga iqtido qilib oʻqiladigan ikki rakat farz esa, bomdod namozining farzi kabi oʻqiladi. Juma namozida ikki rakat farz oʻqilmasdan oldin imom minbarda xutba qiladi. Juma namozi hur, ozod, muqim, salomatligi joyida, oyoqlari sogʻ kishiga farzdir.

Shartlari

peshin namozi oʻqiladigan vaqtda oʻqish;
namozdan oldin xutba oʻqish;
juma oʻqiladigan joy hammaga ochiq boʻlishi;
imomdan tashqari kamida uch kishidan iborat jamoat boʻlishi;
imom juma namozini oʻqishi uchun rasman ruxsatli boʻlishi;
juma oʻqiladigan joy shahar yoxud shahar hukmida boʻlishi kerak.",
'parse_mode'=>"html",
'reply_markup'=>$namoz_menu,
]);
}

if($tx == "⏰Namoz vaqtlari"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"🤗<b>Marhamat o‘zingizga kerakli bo‘limni tanlang.</b>",
'parse_mode'=>'html',
'reply_markup'=>$vaqt_menu,
]);
}

if($text == "🏙 Farg'ona"){
$sayt = file_get_contents('http://uzsmart.ru/namoz-vaqtlari/shahar/Farg%60ona.html');
//bobdod
$bob = explode('<td><b>Tong (sahar)</b></td> <td>',"$sayt");
$bob2 = explode('</td>',"$bob[1]");
$bobdod = str_replace("$bob[1]"," ","$bob2[0]");
//quyosh
$quy = explode('<td><b>Quyosh</b></td> <td>',"$sayt");
$quy2 = explode('</td>',"$quy[1]");
$quyosh = str_replace("$quy[1]"," ","$quy2[0]");
//peshin
$pesh= explode('<td><b>Pеshin</b></td> <td>',"$sayt");
$pesh2 = explode('</td>',"$pesh[1]");
$pеshin = str_replace("$pesh[1]"," ","$pesh2[0]");
//asr
$as= explode('<td><b>Asr</b></td> <td>',"$sayt");
$as2 = explode('</td>',"$as[1]");
$asr = str_replace("$as[1]"," ","$as2[0]");
//shom
$sho= explode('<td><b>Shom (iftor)</b></td> <td>',"$sayt");
$sho2 = explode('</td>',"$sho[1]");
$shom = str_replace("$sho[1]"," ","$sho2[0]");
//xufton
$xuf= explode('<td><b>Xufton</b></td> <td>',"$sayt");
$xuf2 = explode('</td>',"$xuf[1]");
$xufton = str_replace("$xuf[1]"," ","$xuf2[0]");
$yil = date("Y",strtotime("5 hour"));
$Y = str_replace(["2021","2021","2022"],["2021","2021","2022"], $yil);
$kun = date("d",strtotime("2 hour"));
$d = str_replace(["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"],["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"], $kun);
$okun=date("n");
$oynoms = "1Yᴀɴᴠᴀʀ1 2Fᴇᴠʀᴀʟ2 3Mᴀʀᴛ3 4Aᴘʀᴇʟ4 5Mᴀʏ5 6Iʏᴜɴ6 7Iʏᴜʟ7 8Aᴠɢᴜsᴛ8 9Sᴇɴᴛᴀʙʀ9 11Oᴋᴛᴀʙʀ10 11Nᴏʏᴀʙʀ11 12Dᴇᴋᴀʙʀ12";
$ex2 = explode("$okun",$oynoms);
$oy = "$ex2[1]";
$haf = date('N',strtotime('2 hour'));
$haft="1Dᴜsʜᴀɴʙᴀ1 2Sᴇsʜᴀɴʙᴀ2 3Cʜᴏʀsʜᴀɴʙᴀ3 4Pᴀʏsʜᴀɴʙᴀ4 5Jᴜᴍᴀ5 6Sʜᴀɴʙᴀ6 7Yᴀᴋsʜᴀɴʙᴀ7";
$ex=explode("$haf",$haft);
$hafta="$ex[1]";

bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/18",
'caption'=>"Namoz vaqtlari
=========================
?? 《 🏙 Farg'ona 》 vaqti bilan
--------------------------------------------
🌓  Tong:          -  $bobdod
🌞  Quyosh:     -  $quyosh

🕰  Bomdod:   -  $bobdod 
🕰  Peshin:      -  $pеshin 
🕰  Asr:            -  $asr 
🕰  Shom:        -  $shom 
🕰  Xufton:       -  $xufton
--------------------------------------------

Eslatma...!
Quyosh tikkaga kelishi(qiyom) va zavolga og‘ishi vaqtida(taxminan, 7-8 daqiqa) namoz o‘qish makruxdir.",
'parse_mode'=>'html',
]);
}
if($text == "🏙 Xiva"){
$sayt = file_get_contents('http://uzsmart.ru/namoz-vaqtlari/shahar/Xiva.html');
//bobdod
$bob = explode('<td><b>Tong (sahar)</b></td> <td>',"$sayt");
$bob2 = explode('</td>',"$bob[1]");
$bobdod = str_replace("$bob[1]"," ","$bob2[0]");
//quyosh
$quy = explode('<td><b>Quyosh</b></td> <td>',"$sayt");
$quy2 = explode('</td>',"$quy[1]");
$quyosh = str_replace("$quy[1]"," ","$quy2[0]");
//peshin
$pesh= explode('<td><b>Pеshin</b></td> <td>',"$sayt");
$pesh2 = explode('</td>',"$pesh[1]");
$pеshin = str_replace("$pesh[1]"," ","$pesh2[0]");
//asr
$as= explode('<td><b>Asr</b></td> <td>',"$sayt");
$as2 = explode('</td>',"$as[1]");
$asr = str_replace("$as[1]"," ","$as2[0]");
//shom
$sho= explode('<td><b>Shom (iftor)</b></td> <td>',"$sayt");
$sho2 = explode('</td>',"$sho[1]");
$shom = str_replace("$sho[1]"," ","$sho2[0]");
//xufton
$xuf= explode('<td><b>Xufton</b></td> <td>',"$sayt");
$xuf2 = explode('</td>',"$xuf[1]");
$xufton = str_replace("$xuf[1]"," ","$xuf2[0]");
$yil = date("Y",strtotime("5 hour"));
$Y = str_replace(["2021","2021","2022"],["2021","2021","2022"], $yil);
$kun = date("d",strtotime("2 hour"));
$d = str_replace(["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"],["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"], $kun);
$okun=date("n");
$oynoms = "1Yᴀɴᴠᴀʀ1 2Fᴇᴠʀᴀʟ2 3Mᴀʀᴛ3 4Aᴘʀᴇʟ4 5Mᴀʏ5 6Iʏᴜɴ6 7Iʏᴜʟ7 8Aᴠɢᴜsᴛ8 9Sᴇɴᴛᴀʙʀ9 11Oᴋᴛᴀʙʀ10 11Nᴏʏᴀʙʀ11 12Dᴇᴋᴀʙʀ12";
$ex2 = explode("$okun",$oynoms);
$oy = "$ex2[1]";
$haf = date('N',strtotime('2 hour'));
$haft="1Dᴜsʜᴀɴʙᴀ1 2Sᴇsʜᴀɴʙᴀ2 3Cʜᴏʀsʜᴀɴʙᴀ3 4Pᴀʏsʜᴀɴʙᴀ4 5Jᴜᴍᴀ5 6Sʜᴀɴʙᴀ6 7Yᴀᴋsʜᴀɴʙᴀ7";
$ex=explode("$haf",$haft);
$hafta="$ex[1]";

bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/18",
'caption'=>"Namoz vaqtlari
=========================
📌 《 🏙 Xiva 》 vaqti bilan
--------------------------------------------
🌓  Tong:          -  $bobdod
🌞  Quyosh:     -  $quyosh

🕰  Bomdod:   -  $bobdod 
🕰  Peshin:      -  $pеshin 
🕰  Asr:            -  $asr 
🕰  Shom:        -  $shom 
🕰  Xufton:       -  $xufton
--------------------------------------------

Eslatma...!
Quyosh tikkaga kelishi(qiyom) va zavolga og‘ishi vaqtida(taxminan, 7-8 daqiqa) namoz o‘qish makruxdir.",
'parse_mode'=>'html',
]);
}
if($text == "🏙 Andijon"){
$sayt = file_get_contents('http://uzsmart.ru/namoz-vaqtlari/shahar/Andijon.html');
//bobdod
$bob = explode('<td><b>Tong (sahar)</b></td> <td>',"$sayt");
$bob2 = explode('</td>',"$bob[1]");
$bobdod = str_replace("$bob[1]"," ","$bob2[0]");
//quyosh
$quy = explode('<td><b>Quyosh</b></td> <td>',"$sayt");
$quy2 = explode('</td>',"$quy[1]");
$quyosh = str_replace("$quy[1]"," ","$quy2[0]");
//peshin
$pesh= explode('<td><b>Pеshin</b></td> <td>',"$sayt");
$pesh2 = explode('</td>',"$pesh[1]");
$pеshin = str_replace("$pesh[1]"," ","$pesh2[0]");
//asr
$as= explode('<td><b>Asr</b></td> <td>',"$sayt");
$as2 = explode('</td>',"$as[1]");
$asr = str_replace("$as[1]"," ","$as2[0]");
//shom
$sho= explode('<td><b>Shom (iftor)</b></td> <td>',"$sayt");
$sho2 = explode('</td>',"$sho[1]");
$shom = str_replace("$sho[1]"," ","$sho2[0]");
//xufton
$xuf= explode('<td><b>Xufton</b></td> <td>',"$sayt");
$xuf2 = explode('</td>',"$xuf[1]");
$xufton = str_replace("$xuf[1]"," ","$xuf2[0]");
$yil = date("Y",strtotime("5 hour"));
$Y = str_replace(["2021","2021","2022"],["2021","2021","2022"], $yil);
$kun = date("d",strtotime("2 hour"));
$d = str_replace(["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"],["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"], $kun);
$okun=date("n");
$oynoms = "1Yᴀɴᴠᴀʀ1 2Fᴇᴠʀᴀʟ2 3Mᴀʀᴛ3 4Aᴘʀᴇʟ4 5Mᴀʏ5 6Iʏᴜɴ6 7Iʏᴜʟ7 8Aᴠɢᴜsᴛ8 9Sᴇɴᴛᴀʙʀ9 11Oᴋᴛᴀʙʀ10 11Nᴏʏᴀʙʀ11 12Dᴇᴋᴀʙʀ12";
$ex2 = explode("$okun",$oynoms);
$oy = "$ex2[1]";
$haf = date('N',strtotime('2 hour'));
$haft="1Dᴜsʜᴀɴʙᴀ1 2Sᴇsʜᴀɴʙᴀ2 3Cʜᴏʀsʜᴀɴʙᴀ3 4Pᴀʏsʜᴀɴʙᴀ4 5Jᴜᴍᴀ5 6Sʜᴀɴʙᴀ6 7Yᴀᴋsʜᴀɴʙᴀ7";
$ex=explode("$haf",$haft);
$hafta="$ex[1]";

bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/18",
'caption'=>"Namoz vaqtlari
=========================
📌 《 🏙 Andijon 》 vaqti bilan
--------------------------------------------
🌓  Tong:          -  $bobdod
🌞  Quyosh:     -  $quyosh

🕰  Bomdod:   -  $bobdod 
🕰  Peshin:      -  $pеshin 
🕰  Asr:            -  $asr 
🕰  Shom:        -  $shom 
🕰  Xufton:       -  $xufton
--------------------------------------------

Eslatma...!
Quyosh tikkaga kelishi(qiyom) va zavolga og‘ishi vaqtida(taxminan, 7-8 daqiqa) namoz o‘qish makruxdir.",
'parse_mode'=>'html',
]);
}
if($text == "🏙 Namangan"){
$sayt = file_get_contents('http://uzsmart.ru/namoz-vaqtlari/shahar/Jambul.html');
//bobdod
$bob = explode('<td><b>Tong (sahar)</b></td> <td>',"$sayt");
$bob2 = explode('</td>',"$bob[1]");
$bobdod = str_replace("$bob[1]"," ","$bob2[0]");
//quyosh
$quy = explode('<td><b>Quyosh</b></td> <td>',"$sayt");
$quy2 = explode('</td>',"$quy[1]");
$quyosh = str_replace("$quy[1]"," ","$quy2[0]");
//peshin
$pesh= explode('<td><b>Pеshin</b></td> <td>',"$sayt");
$pesh2 = explode('</td>',"$pesh[1]");
$pеshin = str_replace("$pesh[1]"," ","$pesh2[0]");
//asr
$as= explode('<td><b>Asr</b></td> <td>',"$sayt");
$as2 = explode('</td>',"$as[1]");
$asr = str_replace("$as[1]"," ","$as2[0]");
//shom
$sho= explode('<td><b>Shom (iftor)</b></td> <td>',"$sayt");
$sho2 = explode('</td>',"$sho[1]");
$shom = str_replace("$sho[1]"," ","$sho2[0]");
//xufton
$xuf= explode('<td><b>Xufton</b></td> <td>',"$sayt");
$xuf2 = explode('</td>',"$xuf[1]");
$xufton = str_replace("$xuf[1]"," ","$xuf2[0]");
$yil = date("Y",strtotime("5 hour"));
$Y = str_replace(["2021","2021","2022"],["2021","2021","2022"], $yil);
$kun = date("d",strtotime("2 hour"));
$d = str_replace(["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"],["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"], $kun);
$okun=date("n");
$oynoms = "1Yᴀɴᴠᴀʀ1 2Fᴇᴠʀᴀʟ2 3Mᴀʀᴛ3 4Aᴘʀᴇʟ4 5Mᴀʏ5 6Iʏᴜɴ6 7Iʏᴜʟ7 8Aᴠɢᴜsᴛ8 9Sᴇɴᴛᴀʙʀ9 11Oᴋᴛᴀʙʀ10 11Nᴏʏᴀʙʀ11 12Dᴇᴋᴀʙʀ12";
$ex2 = explode("$okun",$oynoms);
$oy = "$ex2[1]";
$haf = date('N',strtotime('2 hour'));
$haft="1Dᴜsʜᴀɴʙᴀ1 2Sᴇsʜᴀɴʙᴀ2 3Cʜᴏʀsʜᴀɴʙᴀ3 4Pᴀʏsʜᴀɴʙᴀ4 5Jᴜᴍᴀ5 6Sʜᴀɴʙᴀ6 7Yᴀᴋsʜᴀɴʙᴀ7";
$ex=explode("$haf",$haft);
$hafta="$ex[1]";

bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/18",
'caption'=>"Namoz vaqtlari
=========================
📌 《 🏙 Namangan 》 vaqti bilan
--------------------------------------------
🌓  Tong:          -  $bobdod
🌞  Quyosh:     -  $quyosh

🕰  Bomdod:   -  $bobdod 
🕰  Peshin:      -  $pеshin 
🕰  Asr:            -  $asr 
🕰  Shom:        -  $shom 
🕰  Xufton:       -  $xufton
--------------------------------------------

Eslatma...!
Quyosh tikkaga kelishi(qiyom) va zavolga og‘ishi vaqtida(taxminan, 7-8 daqiqa) namoz o‘qish makruxdir.",
'parse_mode'=>'html',
]);
}
if($text == "🏙 Buxoro"){
$sayt = file_get_contents('http://uzsmart.ru/namoz-vaqtlari/shahar/Buxoro.html');
//bobdod
$bob = explode('<td><b>Tong (sahar)</b></td> <td>',"$sayt");
$bob2 = explode('</td>',"$bob[1]");
$bobdod = str_replace("$bob[1]"," ","$bob2[0]");
//quyosh
$quy = explode('<td><b>Quyosh</b></td> <td>',"$sayt");
$quy2 = explode('</td>',"$quy[1]");
$quyosh = str_replace("$quy[1]"," ","$quy2[0]");
//peshin
$pesh= explode('<td><b>Pеshin</b></td> <td>',"$sayt");
$pesh2 = explode('</td>',"$pesh[1]");
$pеshin = str_replace("$pesh[1]"," ","$pesh2[0]");
//asr
$as= explode('<td><b>Asr</b></td> <td>',"$sayt");
$as2 = explode('</td>',"$as[1]");
$asr = str_replace("$as[1]"," ","$as2[0]");
//shom
$sho= explode('<td><b>Shom (iftor)</b></td> <td>',"$sayt");
$sho2 = explode('</td>',"$sho[1]");
$shom = str_replace("$sho[1]"," ","$sho2[0]");
//xufton
$xuf= explode('<td><b>Xufton</b></td> <td>',"$sayt");
$xuf2 = explode('</td>',"$xuf[1]");
$xufton = str_replace("$xuf[1]"," ","$xuf2[0]");
$yil = date("Y",strtotime("5 hour"));
$Y = str_replace(["2021","2021","2022"],["2021","2021","2022"], $yil);
$kun = date("d",strtotime("2 hour"));
$d = str_replace(["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"],["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"], $kun);
$okun=date("n");
$oynoms = "1Yᴀɴᴠᴀʀ1 2Fᴇᴠʀᴀʟ2 3Mᴀʀᴛ3 4Aᴘʀᴇʟ4 5Mᴀʏ5 6Iʏᴜɴ6 7Iʏᴜʟ7 8Aᴠɢᴜsᴛ8 9Sᴇɴᴛᴀʙʀ9 11Oᴋᴛᴀʙʀ10 11Nᴏʏᴀʙʀ11 12Dᴇᴋᴀʙʀ12";
$ex2 = explode("$okun",$oynoms);
$oy = "$ex2[1]";
$haf = date('N',strtotime('2 hour'));
$haft="1Dᴜsʜᴀɴʙᴀ1 2Sᴇsʜᴀɴʙᴀ2 3Cʜᴏʀsʜᴀɴʙᴀ3 4Pᴀʏsʜᴀɴʙᴀ4 5Jᴜᴍᴀ5 6Sʜᴀɴʙᴀ6 7Yᴀᴋsʜᴀɴʙᴀ7";
$ex=explode("$haf",$haft);
$hafta="$ex[1]";

bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/18",
'caption'=>"Namoz vaqtlari
=========================
📌 《 🏙 Buxoro 》 vaqti bilan
--------------------------------------------
🌓  Tong:          -  $bobdod
🌞  Quyosh:     -  $quyosh

🕰  Bomdod:   -  $bobdod 
🕰  Peshin:      -  $pеshin 
🕰  Asr:            -  $asr 
🕰  Shom:        -  $shom 
🕰  Xufton:       -  $xufton
--------------------------------------------

Eslatma...!
Quyosh tikkaga kelishi(qiyom) va zavolga og‘ishi vaqtida(taxminan, 7-8 daqiqa) namoz o‘qish makruxdir.",
'parse_mode'=>'html',
]);
}
if($text == "🏙 Guliston"){
$sayt = file_get_contents('http://uzsmart.ru/namoz-vaqtlari/shahar/Guliston.html');
//bobdod
$bob = explode('<td><b>Tong (sahar)</b></td> <td>',"$sayt");
$bob2 = explode('</td>',"$bob[1]");
$bobdod = str_replace("$bob[1]"," ","$bob2[0]");
//quyosh
$quy = explode('<td><b>Quyosh</b></td> <td>',"$sayt");
$quy2 = explode('</td>',"$quy[1]");
$quyosh = str_replace("$quy[1]"," ","$quy2[0]");
//peshin
$pesh= explode('<td><b>Pеshin</b></td> <td>',"$sayt");
$pesh2 = explode('</td>',"$pesh[1]");
$pеshin = str_replace("$pesh[1]"," ","$pesh2[0]");
//asr
$as= explode('<td><b>Asr</b></td> <td>',"$sayt");
$as2 = explode('</td>',"$as[1]");
$asr = str_replace("$as[1]"," ","$as2[0]");
//shom
$sho= explode('<td><b>Shom (iftor)</b></td> <td>',"$sayt");
$sho2 = explode('</td>',"$sho[1]");
$shom = str_replace("$sho[1]"," ","$sho2[0]");
//xufton
$xuf= explode('<td><b>Xufton</b></td> <td>',"$sayt");
$xuf2 = explode('</td>',"$xuf[1]");
$xufton = str_replace("$xuf[1]"," ","$xuf2[0]");
$yil = date("Y",strtotime("5 hour"));
$Y = str_replace(["2021","2021","2022"],["2021","2021","2022"], $yil);
$kun = date("d",strtotime("2 hour"));
$d = str_replace(["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"],["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"], $kun);
$okun=date("n");
$oynoms = "1Yᴀɴᴠᴀʀ1 2Fᴇᴠʀᴀʟ2 3Mᴀʀᴛ3 4Aᴘʀᴇʟ4 5Mᴀʏ5 6Iʏᴜɴ6 7Iʏᴜʟ7 8Aᴠɢᴜsᴛ8 9Sᴇɴᴛᴀʙʀ9 11Oᴋᴛᴀʙʀ10 11Nᴏʏᴀʙʀ11 12Dᴇᴋᴀʙʀ12";
$ex2 = explode("$okun",$oynoms);
$oy = "$ex2[1]";
$haf = date('N',strtotime('2 hour'));
$haft="1Dᴜsʜᴀɴʙᴀ1 2Sᴇsʜᴀɴʙᴀ2 3Cʜᴏʀsʜᴀɴʙᴀ3 4Pᴀʏsʜᴀɴʙᴀ4 5Jᴜᴍᴀ5 6Sʜᴀɴʙᴀ6 7Yᴀᴋsʜᴀɴʙᴀ7";
$ex=explode("$haf",$haft);
$hafta="$ex[1]";

bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/18",
'caption'=>"Namoz vaqtlari
=========================
📌 《 🏙 Guliston 》 vaqti bilan
--------------------------------------------
🌓  Tong:          -  $bobdod
🌞  Quyosh:     -  $quyosh

🕰  Bomdod:   -  $bobdod 
🕰  Peshin:      -  $pеshin 
🕰  Asr:            -  $asr 
🕰  Shom:        -  $shom 
🕰  Xufton:       -  $xufton
--------------------------------------------

Eslatma...!
Quyosh tikkaga kelishi(qiyom) va zavolga og‘ishi vaqtida(taxminan, 7-8 daqiqa) namoz o‘qish makruxdir.",
'parse_mode'=>'html',
]);
}
if($text == "🏙 Jizzax"){
$sayt = file_get_contents('http://uzsmart.ru/namoz-vaqtlari/shahar/Jizzax.html');
//bobdod
$bob = explode('<td><b>Tong (sahar)</b></td> <td>',"$sayt");
$bob2 = explode('</td>',"$bob[1]");
$bobdod = str_replace("$bob[1]"," ","$bob2[0]");
//quyosh
$quy = explode('<td><b>Quyosh</b></td> <td>',"$sayt");
$quy2 = explode('</td>',"$quy[1]");
$quyosh = str_replace("$quy[1]"," ","$quy2[0]");
//peshin
$pesh= explode('<td><b>Pеshin</b></td> <td>',"$sayt");
$pesh2 = explode('</td>',"$pesh[1]");
$pеshin = str_replace("$pesh[1]"," ","$pesh2[0]");
//asr
$as= explode('<td><b>Asr</b></td> <td>',"$sayt");
$as2 = explode('</td>',"$as[1]");
$asr = str_replace("$as[1]"," ","$as2[0]");
//shom
$sho= explode('<td><b>Shom (iftor)</b></td> <td>',"$sayt");
$sho2 = explode('</td>',"$sho[1]");
$shom = str_replace("$sho[1]"," ","$sho2[0]");
//xufton
$xuf= explode('<td><b>Xufton</b></td> <td>',"$sayt");
$xuf2 = explode('</td>',"$xuf[1]");
$xufton = str_replace("$xuf[1]"," ","$xuf2[0]");
$yil = date("Y",strtotime("5 hour"));
$Y = str_replace(["2021","2021","2022"],["2021","2021","2022"], $yil);
$kun = date("d",strtotime("2 hour"));
$d = str_replace(["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"],["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"], $kun);
$okun=date("n");
$oynoms = "1Yᴀɴᴠᴀʀ1 2Fᴇᴠʀᴀʟ2 3Mᴀʀᴛ3 4Aᴘʀᴇʟ4 5Mᴀʏ5 6Iʏᴜɴ6 7Iʏᴜʟ7 8Aᴠɢᴜsᴛ8 9Sᴇɴᴛᴀʙʀ9 11Oᴋᴛᴀʙʀ10 11Nᴏʏᴀʙʀ11 12Dᴇᴋᴀʙʀ12";
$ex2 = explode("$okun",$oynoms);
$oy = "$ex2[1]";
$haf = date('N',strtotime('2 hour'));
$haft="1Dᴜsʜᴀɴʙᴀ1 2Sᴇsʜᴀɴʙᴀ2 3Cʜᴏʀsʜᴀɴʙᴀ3 4Pᴀʏsʜᴀɴʙᴀ4 5Jᴜᴍᴀ5 6Sʜᴀɴʙᴀ6 7Yᴀᴋsʜᴀɴʙᴀ7";
$ex=explode("$haf",$haft);
$hafta="$ex[1]";

bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/18",
'caption'=>"Namoz vaqtlari
=========================
📌 《 🏙 Jizzax 》 vaqti bilan
--------------------------------------------
🌓  Tong:          -  $bobdod
🌞  Quyosh:     -  $quyosh

🕰  Bomdod:   -  $bobdod 
🕰  Peshin:      -  $pеshin 
🕰  Asr:            -  $asr 
🕰  Shom:        -  $shom 
🕰  Xufton:       -  $xufton
--------------------------------------------

Eslatma...!
Quyosh tikkaga kelishi(qiyom) va zavolga og‘ishi vaqtida(taxminan, 7-8 daqiqa) namoz o‘qish makruxdir.",
'parse_mode'=>'html',
]);
}
if($text == "🏙 Zarafshon"){
$sayt = file_get_contents('http://uzsmart.ru/namoz-vaqtlari/shahar/Nurota.html');
//bobdod
$bob = explode('<td><b>Tong (sahar)</b></td> <td>',"$sayt");
$bob2 = explode('</td>',"$bob[1]");
$bobdod = str_replace("$bob[1]"," ","$bob2[0]");
//quyosh
$quy = explode('<td><b>Quyosh</b></td> <td>',"$sayt");
$quy2 = explode('</td>',"$quy[1]");
$quyosh = str_replace("$quy[1]"," ","$quy2[0]");
//peshin
$pesh= explode('<td><b>Pеshin</b></td> <td>',"$sayt");
$pesh2 = explode('</td>',"$pesh[1]");
$pеshin = str_replace("$pesh[1]"," ","$pesh2[0]");
//asr
$as= explode('<td><b>Asr</b></td> <td>',"$sayt");
$as2 = explode('</td>',"$as[1]");
$asr = str_replace("$as[1]"," ","$as2[0]");
//shom
$sho= explode('<td><b>Shom (iftor)</b></td> <td>',"$sayt");
$sho2 = explode('</td>',"$sho[1]");
$shom = str_replace("$sho[1]"," ","$sho2[0]");
//xufton
$xuf= explode('<td><b>Xufton</b></td> <td>',"$sayt");
$xuf2 = explode('</td>',"$xuf[1]");
$xufton = str_replace("$xuf[1]"," ","$xuf2[0]");
$yil = date("Y",strtotime("5 hour"));
$Y = str_replace(["2021","2021","2022"],["2021","2021","2022"], $yil);
$kun = date("d",strtotime("2 hour"));
$d = str_replace(["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"],["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"], $kun);
$okun=date("n");
$oynoms = "1Yᴀɴᴠᴀʀ1 2Fᴇᴠʀᴀʟ2 3Mᴀʀᴛ3 4Aᴘʀᴇʟ4 5Mᴀʏ5 6Iʏᴜɴ6 7Iʏᴜʟ7 8Aᴠɢᴜsᴛ8 9Sᴇɴᴛᴀʙʀ9 11Oᴋᴛᴀʙʀ10 11Nᴏʏᴀʙʀ11 12Dᴇᴋᴀʙʀ12";
$ex2 = explode("$okun",$oynoms);
$oy = "$ex2[1]";
$haf = date('N',strtotime('2 hour'));
$haft="1Dᴜsʜᴀɴʙᴀ1 2Sᴇsʜᴀɴʙᴀ2 3Cʜᴏʀsʜᴀɴʙᴀ3 4Pᴀʏsʜᴀɴʙᴀ4 5Jᴜᴍᴀ5 6Sʜᴀɴʙᴀ6 7Yᴀᴋsʜᴀɴʙᴀ7";
$ex=explode("$haf",$haft);
$hafta="$ex[1]";


bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/18",
'caption'=>"Namoz vaqtlari
=========================
📌 《 🏙 Zarafshon 》 vaqti bilan
--------------------------------------------
🌓  Tong:          -  $bobdod
🌞  Quyosh:     -  $quyosh

🕰  Bomdod:   -  $bobdod 
🕰  Peshin:      -  $pеshin 
🕰  Asr:            -  $asr 
🕰  Shom:        -  $shom 
🕰  Xufton:       -  $xufton
--------------------------------------------

Eslatma...!
Quyosh tikkaga kelishi(qiyom) va zavolga og‘ishi vaqtida(taxminan, 7-8 daqiqa) namoz o‘qish makruxdir.",
'parse_mode'=>'html',
]);
}
if($text == "🏙 Qarshi"){
$sayt = file_get_contents('http://uzsmart.ru/namoz-vaqtlari/shahar/Qarshi.html');
//bobdod
$bob = explode('<td><b>Tong (sahar)</b></td> <td>',"$sayt");
$bob2 = explode('</td>',"$bob[1]");
$bobdod = str_replace("$bob[1]"," ","$bob2[0]");
//quyosh
$quy = explode('<td><b>Quyosh</b></td> <td>',"$sayt");
$quy2 = explode('</td>',"$quy[1]");
$quyosh = str_replace("$quy[1]"," ","$quy2[0]");
//peshin
$pesh= explode('<td><b>Pеshin</b></td> <td>',"$sayt");
$pesh2 = explode('</td>',"$pesh[1]");
$pеshin = str_replace("$pesh[1]"," ","$pesh2[0]");
//asr
$as= explode('<td><b>Asr</b></td> <td>',"$sayt");
$as2 = explode('</td>',"$as[1]");
$asr = str_replace("$as[1]"," ","$as2[0]");
//shom
$sho= explode('<td><b>Shom (iftor)</b></td> <td>',"$sayt");
$sho2 = explode('</td>',"$sho[1]");
$shom = str_replace("$sho[1]"," ","$sho2[0]");
//xufton
$xuf= explode('<td><b>Xufton</b></td> <td>',"$sayt");
$xuf2 = explode('</td>',"$xuf[1]");
$xufton = str_replace("$xuf[1]"," ","$xuf2[0]");
$yil = date("Y",strtotime("5 hour"));
$Y = str_replace(["2021","2021","2022"],["2021","2021","2022"], $yil);
$kun = date("d",strtotime("2 hour"));
$d = str_replace(["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"],["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"], $kun);
$okun=date("n");
$oynoms = "1Yᴀɴᴠᴀʀ1 2Fᴇᴠʀᴀʟ2 3Mᴀʀᴛ3 4Aᴘʀᴇʟ4 5Mᴀʏ5 6Iʏᴜɴ6 7Iʏᴜʟ7 8Aᴠɢᴜsᴛ8 9Sᴇɴᴛᴀʙʀ9 11Oᴋᴛᴀʙʀ10 11Nᴏʏᴀʙʀ11 12Dᴇᴋᴀʙʀ12";
$ex2 = explode("$okun",$oynoms);
$oy = "$ex2[1]";
$haf = date('N',strtotime('2 hour'));
$haft="1Dᴜsʜᴀɴʙᴀ1 2Sᴇsʜᴀɴʙᴀ2 3Cʜᴏʀsʜᴀɴʙᴀ3 4Pᴀʏsʜᴀɴʙᴀ4 5Jᴜᴍᴀ5 6Sʜᴀɴʙᴀ6 7Yᴀᴋsʜᴀɴʙᴀ7";
$ex=explode("$haf",$haft);
$hafta="$ex[1]";

bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/18",
'caption'=>"Namoz vaqtlari
=========================
📌 《 🏙 Qarshi 》 vaqti bilan
--------------------------------------------
🌓  Tong:          -  $bobdod
🌞  Quyosh:     -  $quyosh

🕰  Bomdod:   -  $bobdod 
🕰  Peshin:      -  $pеshin 
🕰  Asr:            -  $asr 
🕰  Shom:        -  $shom 
🕰  Xufton:       -  $xufton
--------------------------------------------

Eslatma...!
Quyosh tikkaga kelishi(qiyom) va zavolga og‘ishi vaqtida(taxminan, 7-8 daqiqa) namoz o‘qish makruxdir.",
'parse_mode'=>'html',
]);
}
if($text == "🏙 Navoiy"){
$sayt = file_get_contents('http://uzsmart.ru/namoz-vaqtlari/shahar/Navoiy.html');
//bobdod
$bob = explode('<td><b>Tong (sahar)</b></td> <td>',"$sayt");
$bob2 = explode('</td>',"$bob[1]");
$bobdod = str_replace("$bob[1]"," ","$bob2[0]");
//quyosh
$quy = explode('<td><b>Quyosh</b></td> <td>',"$sayt");
$quy2 = explode('</td>',"$quy[1]");
$quyosh = str_replace("$quy[1]"," ","$quy2[0]");
//peshin
$pesh= explode('<td><b>Pеshin</b></td> <td>',"$sayt");
$pesh2 = explode('</td>',"$pesh[1]");
$pеshin = str_replace("$pesh[1]"," ","$pesh2[0]");
//asr
$as= explode('<td><b>Asr</b></td> <td>',"$sayt");
$as2 = explode('</td>',"$as[1]");
$asr = str_replace("$as[1]"," ","$as2[0]");
//shom
$sho= explode('<td><b>Shom (iftor)</b></td> <td>',"$sayt");
$sho2 = explode('</td>',"$sho[1]");
$shom = str_replace("$sho[1]"," ","$sho2[0]");
//xufton
$xuf= explode('<td><b>Xufton</b></td> <td>',"$sayt");
$xuf2 = explode('</td>',"$xuf[1]");
$xufton = str_replace("$xuf[1]"," ","$xuf2[0]");
$yil = date("Y",strtotime("5 hour"));
$Y = str_replace(["2021","2021","2022"],["2021","2021","2022"], $yil);
$kun = date("d",strtotime("2 hour"));
$d = str_replace(["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"],["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"], $kun);
$okun=date("n");
$oynoms = "1Yᴀɴᴠᴀʀ1 2Fᴇᴠʀᴀʟ2 3Mᴀʀᴛ3 4Aᴘʀᴇʟ4 5Mᴀʏ5 6Iʏᴜɴ6 7Iʏᴜʟ7 8Aᴠɢᴜsᴛ8 9Sᴇɴᴛᴀʙʀ9 11Oᴋᴛᴀʙʀ10 11Nᴏʏᴀʙʀ11 12Dᴇᴋᴀʙʀ12";
$ex2 = explode("$okun",$oynoms);
$oy = "$ex2[1]";
$haf = date('N',strtotime('2 hour'));
$haft="1Dᴜsʜᴀɴʙᴀ1 2Sᴇsʜᴀɴʙᴀ2 3Cʜᴏʀsʜᴀɴʙᴀ3 4Pᴀʏsʜᴀɴʙᴀ4 5Jᴜᴍᴀ5 6Sʜᴀɴʙᴀ6 7Yᴀᴋsʜᴀɴʙᴀ7";
$ex=explode("$haf",$haft);
$hafta="$ex[1]";


bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/18",
'caption'=>"Namoz vaqtlari
=========================
📌 《 🏙 Navoiy 》 vaqti bilan
--------------------------------------------
🌓  Tong:          -  $bobdod
🌞  Quyosh:     -  $quyosh

🕰  Bomdod:   -  $bobdod 
🕰  Peshin:      -  $pеshin 
🕰  Asr:            -  $asr 
🕰  Shom:        -  $shom 
🕰  Xufton:       -  $xufton
--------------------------------------------

Eslatma...!
Quyosh tikkaga kelishi(qiyom) va zavolga og‘ishi vaqtida(taxminan, 7-8 daqiqa) namoz o‘qish makruxdir.",
'parse_mode'=>'html',
]);
}
if($text == "🏙 Nukus"){
$sayt = file_get_contents('http://uzsmart.ru/namoz-vaqtlari/shahar/Nukus.html');
//bobdod
$bob = explode('<td><b>Tong (sahar)</b></td> <td>',"$sayt");
$bob2 = explode('</td>',"$bob[1]");
$bobdod = str_replace("$bob[1]"," ","$bob2[0]");
//quyosh
$quy = explode('<td><b>Quyosh</b></td> <td>',"$sayt");
$quy2 = explode('</td>',"$quy[1]");
$quyosh = str_replace("$quy[1]"," ","$quy2[0]");
//peshin
$pesh= explode('<td><b>Pеshin</b></td> <td>',"$sayt");
$pesh2 = explode('</td>',"$pesh[1]");
$pеshin = str_replace("$pesh[1]"," ","$pesh2[0]");
//asr
$as= explode('<td><b>Asr</b></td> <td>',"$sayt");
$as2 = explode('</td>',"$as[1]");
$asr = str_replace("$as[1]"," ","$as2[0]");
//shom
$sho= explode('<td><b>Shom (iftor)</b></td> <td>',"$sayt");
$sho2 = explode('</td>',"$sho[1]");
$shom = str_replace("$sho[1]"," ","$sho2[0]");
//xufton
$xuf= explode('<td><b>Xufton</b></td> <td>',"$sayt");
$xuf2 = explode('</td>',"$xuf[1]");
$xufton = str_replace("$xuf[1]"," ","$xuf2[0]");
$yil = date("Y",strtotime("5 hour"));
$Y = str_replace(["2021","2021","2022"],["2021","2021","2022"], $yil);
$kun = date("d",strtotime("2 hour"));
$d = str_replace(["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"],["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"], $kun);
$okun=date("n");
$oynoms = "1Yᴀɴᴠᴀʀ1 2Fᴇᴠʀᴀʟ2 3Mᴀʀᴛ3 4Aᴘʀᴇʟ4 5Mᴀʏ5 6Iʏᴜɴ6 7Iʏᴜʟ7 8Aᴠɢᴜsᴛ8 9Sᴇɴᴛᴀʙʀ9 11Oᴋᴛᴀʙʀ10 11Nᴏʏᴀʙʀ11 12Dᴇᴋᴀʙʀ12";
$ex2 = explode("$okun",$oynoms);
$oy = "$ex2[1]";
$haf = date('N',strtotime('2 hour'));
$haft="1Dᴜsʜᴀɴʙᴀ1 2Sᴇsʜᴀɴʙᴀ2 3Cʜᴏʀsʜᴀɴʙᴀ3 4Pᴀʏsʜᴀɴʙᴀ4 5Jᴜᴍᴀ5 6Sʜᴀɴʙᴀ6 7Yᴀᴋsʜᴀɴʙᴀ7";
$ex=explode("$haf",$haft);
$hafta="$ex[1]";


bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/18",
'caption'=>"Namoz vaqtlari
=========================
📌 《 🏙 Nukus 》 vaqti bilan
--------------------------------------------
🌓  Tong:          -  $bobdod
🌞  Quyosh:     -  $quyosh

🕰  Bomdod:   -  $bobdod 
🕰  Peshin:      -  $pеshin 
🕰  Asr:            -  $asr 
🕰  Shom:        -  $shom 
??  Xufton:       -  $xufton
--------------------------------------------

Eslatma...!
Quyosh tikkaga kelishi(qiyom) va zavolga og‘ishi vaqtida(taxminan, 7-8 daqiqa) namoz o‘qish makruxdir.",
'parse_mode'=>'html',
]);
}
if($text == "🏙 Samarqand"){
$sayt = file_get_contents('http://uzsmart.ru/namoz-vaqtlari/shahar/Samarqand.html');
//bobdod
$bob = explode('<td><b>Tong (sahar)</b></td> <td>',"$sayt");
$bob2 = explode('</td>',"$bob[1]");
$bobdod = str_replace("$bob[1]"," ","$bob2[0]");
//quyosh
$quy = explode('<td><b>Quyosh</b></td> <td>',"$sayt");
$quy2 = explode('</td>',"$quy[1]");
$quyosh = str_replace("$quy[1]"," ","$quy2[0]");
//peshin
$pesh= explode('<td><b>Pеshin</b></td> <td>',"$sayt");
$pesh2 = explode('</td>',"$pesh[1]");
$pеshin = str_replace("$pesh[1]"," ","$pesh2[0]");
//asr
$as= explode('<td><b>Asr</b></td> <td>',"$sayt");
$as2 = explode('</td>',"$as[1]");
$asr = str_replace("$as[1]"," ","$as2[0]");
//shom
$sho= explode('<td><b>Shom (iftor)</b></td> <td>',"$sayt");
$sho2 = explode('</td>',"$sho[1]");
$shom = str_replace("$sho[1]"," ","$sho2[0]");
//xufton
$xuf= explode('<td><b>Xufton</b></td> <td>',"$sayt");
$xuf2 = explode('</td>',"$xuf[1]");
$xufton = str_replace("$xuf[1]"," ","$xuf2[0]");
$yil = date("Y",strtotime("5 hour"));
$Y = str_replace(["2021","2021","2022"],["2021","2021","2022"], $yil);
$kun = date("d",strtotime("2 hour"));
$d = str_replace(["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"],["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"], $kun);
$okun=date("n");
$oynoms = "1Yᴀɴᴠᴀʀ1 2Fᴇᴠʀᴀʟ2 3Mᴀʀᴛ3 4Aᴘʀᴇʟ4 5Mᴀʏ5 6Iʏᴜɴ6 7Iʏᴜʟ7 8Aᴠɢᴜsᴛ8 9Sᴇɴᴛᴀʙʀ9 11Oᴋᴛᴀʙʀ10 11Nᴏʏᴀʙʀ11 12Dᴇᴋᴀʙʀ12";
$ex2 = explode("$okun",$oynoms);
$oy = "$ex2[1]";
$haf = date('N',strtotime('2 hour'));
$haft="1Dᴜsʜᴀɴʙᴀ1 2Sᴇsʜᴀɴʙᴀ2 3Cʜᴏʀsʜᴀɴʙᴀ3 4Pᴀʏsʜᴀɴʙᴀ4 5Jᴜᴍᴀ5 6Sʜᴀɴʙᴀ6 7Yᴀᴋsʜᴀɴʙᴀ7";
$ex=explode("$haf",$haft);
$hafta="$ex[1]";


bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/18",
'caption'=>"Namoz vaqtlari
=========================
📌 《 🏙 Samarqand 》 vaqti bilan
--------------------------------------------
🌓  Tong:          -  $bobdod
🌞  Quyosh:     -  $quyosh

🕰  Bomdod:   -  $bobdod 
🕰  Peshin:      -  $pеshin 
🕰  Asr:            -  $asr 
🕰  Shom:        -  $shom 
🕰  Xufton:       -  $xufton
--------------------------------------------

Eslatma...!
Quyosh tikkaga kelishi(qiyom) va zavolga og‘ishi vaqtida(taxminan, 7-8 daqiqa) namoz o‘qish makruxdir.",
'parse_mode'=>'html',
]);
}
if($text == "🏙 Termiz"){
$sayt = file_get_contents('http://uzsmart.ru/namoz-vaqtlari/shahar/Denov.html');
//bobdod
$bob = explode('<td><b>Tong (sahar)</b></td> <td>',"$sayt");
$bob2 = explode('</td>',"$bob[1]");
$bobdod = str_replace("$bob[1]"," ","$bob2[0]");
//quyosh
$quy = explode('<td><b>Quyosh</b></td> <td>',"$sayt");
$quy2 = explode('</td>',"$quy[1]");
$quyosh = str_replace("$quy[1]"," ","$quy2[0]");
//peshin
$pesh= explode('<td><b>Pеshin</b></td> <td>',"$sayt");
$pesh2 = explode('</td>',"$pesh[1]");
$pеshin = str_replace("$pesh[1]"," ","$pesh2[0]");
//asr
$as= explode('<td><b>Asr</b></td> <td>',"$sayt");
$as2 = explode('</td>',"$as[1]");
$asr = str_replace("$as[1]"," ","$as2[0]");
//shom
$sho= explode('<td><b>Shom (iftor)</b></td> <td>',"$sayt");
$sho2 = explode('</td>',"$sho[1]");
$shom = str_replace("$sho[1]"," ","$sho2[0]");
//xufton
$xuf= explode('<td><b>Xufton</b></td> <td>',"$sayt");
$xuf2 = explode('</td>',"$xuf[1]");
$xufton = str_replace("$xuf[1]"," ","$xuf2[0]");
$yil = date("Y",strtotime("5 hour"));
$Y = str_replace(["2021","2021","2022"],["2021","2021","2022"], $yil);
$kun = date("d",strtotime("2 hour"));
$d = str_replace(["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"],["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"], $kun);
$okun=date("n");
$oynoms = "1Yᴀɴᴠᴀʀ1 2Fᴇᴠʀᴀʟ2 3Mᴀʀᴛ3 4Aᴘʀᴇʟ4 5Mᴀʏ5 6Iʏᴜɴ6 7Iʏᴜʟ7 8Aᴠɢᴜsᴛ8 9Sᴇɴᴛᴀʙʀ9 11Oᴋᴛᴀʙʀ10 11Nᴏʏᴀʙʀ11 12Dᴇᴋᴀʙʀ12";
$ex2 = explode("$okun",$oynoms);
$oy = "$ex2[1]";
$haf = date('N',strtotime('2 hour'));
$haft="1Dᴜsʜᴀɴʙᴀ1 2Sᴇsʜᴀɴʙᴀ2 3Cʜᴏʀsʜᴀɴʙᴀ3 4Pᴀʏsʜᴀɴʙᴀ4 5Jᴜᴍᴀ5 6Sʜᴀɴʙᴀ6 7Yᴀᴋsʜᴀɴʙᴀ7";
$ex=explode("$haf",$haft);
$hafta="$ex[1]";


bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/18",
'caption'=>"Namoz vaqtlari
=========================
📌 《 🏙 Termiz 》 vaqti bilan
--------------------------------------------
🌓  Tong:          -  $bobdod
🌞  Quyosh:     -  $quyosh

🕰  Bomdod:   -  $bobdod 
🕰  Peshin:      -  $pеshin 
🕰  Asr:            -  $asr 
🕰  Shom:        -  $shom 
🕰  Xufton:       -  $xufton
--------------------------------------------

Eslatma...!
Quyosh tikkaga kelishi(qiyom) va zavolga og‘ishi vaqtida(taxminan, 7-8 daqiqa) namoz o‘qish makruxdir.",
'parse_mode'=>'html',
]);
}
if($text == "🏙 Urganch"){
$sayt = file_get_contents('http://uzsmart.ru/namoz-vaqtlari/shahar/Jonboy.html');
//bobdod
$bob = explode('<td><b>Tong (sahar)</b></td> <td>',"$sayt");
$bob2 = explode('</td>',"$bob[1]");
$bobdod = str_replace("$bob[1]"," ","$bob2[0]");
//quyosh
$quy = explode('<td><b>Quyosh</b></td> <td>',"$sayt");
$quy2 = explode('</td>',"$quy[1]");
$quyosh = str_replace("$quy[1]"," ","$quy2[0]");
//peshin
$pesh= explode('<td><b>Pеshin</b></td> <td>',"$sayt");
$pesh2 = explode('</td>',"$pesh[1]");
$pеshin = str_replace("$pesh[1]"," ","$pesh2[0]");
//asr
$as= explode('<td><b>Asr</b></td> <td>',"$sayt");
$as2 = explode('</td>',"$as[1]");
$asr = str_replace("$as[1]"," ","$as2[0]");
//shom
$sho= explode('<td><b>Shom (iftor)</b></td> <td>',"$sayt");
$sho2 = explode('</td>',"$sho[1]");
$shom = str_replace("$sho[1]"," ","$sho2[0]");
//xufton
$xuf= explode('<td><b>Xufton</b></td> <td>',"$sayt");
$xuf2 = explode('</td>',"$xuf[1]");
$xufton = str_replace("$xuf[1]"," ","$xuf2[0]");
$yil = date("Y",strtotime("5 hour"));
$Y = str_replace(["2021","2021","2022"],["2021","2021","2022"], $yil);
$kun = date("d",strtotime("2 hour"));
$d = str_replace(["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"],["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"], $kun);
$okun=date("n");
$oynoms = "1Yᴀɴᴠᴀʀ1 2Fᴇᴠʀᴀʟ2 3Mᴀʀᴛ3 4Aᴘʀᴇʟ4 5Mᴀʏ5 6Iʏᴜɴ6 7Iʏᴜʟ7 8Aᴠɢᴜsᴛ8 9Sᴇɴᴛᴀʙʀ9 11Oᴋᴛᴀʙʀ10 11Nᴏʏᴀʙʀ11 12Dᴇᴋᴀʙʀ12";
$ex2 = explode("$okun",$oynoms);
$oy = "$ex2[1]";
$haf = date('N',strtotime('2 hour'));
$haft="1Dᴜsʜᴀɴʙᴀ1 2Sᴇsʜᴀɴʙᴀ2 3Cʜᴏʀsʜᴀɴʙᴀ3 4Pᴀʏsʜᴀɴʙᴀ4 5Jᴜᴍᴀ5 6Sʜᴀɴʙᴀ6 7Yᴀᴋsʜᴀɴʙᴀ7";
$ex=explode("$haf",$haft);
$hafta="$ex[1]";


bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/18",
'caption'=>"Namoz vaqtlari
=========================
📌 《 🏙 Urganch 》 vaqti bilan
--------------------------------------------
🌓  Tong:          -  $bobdod
🌞  Quyosh:     -  $quyosh

🕰  Bomdod:   -  $bobdod 
🕰  Peshin:      -  $pеshin 
🕰  Asr:            -  $asr 
🕰  Shom:        -  $shom 
🕰  Xufton:       -  $xufton
--------------------------------------------

Eslatma...!
Quyosh tikkaga kelishi(qiyom) va zavolga og‘ishi vaqtida(taxminan, 7-8 daqiqa) namoz o‘qish makruxdir.",
'parse_mode'=>'html',
]);
}
if($text == "🏙 Toshkent"){
$sayt = file_get_contents('http://uzsmart.ru/namoz-vaqtlari/');
//bobdod
$bob = explode('<td><b>Tong (sahar)</b></td> <td>',"$sayt");
$bob2 = explode('</td>',"$bob[1]");
$bobdod = str_replace("$bob[1]"," ","$bob2[0]");
//quyosh
$quy = explode('<td><b>Quyosh</b></td> <td>',"$sayt");
$quy2 = explode('</td>',"$quy[1]");
$quyosh = str_replace("$quy[1]"," ","$quy2[0]");
//peshin
$pesh= explode('<td><b>Pеshin</b></td> <td>',"$sayt");
$pesh2 = explode('</td>',"$pesh[1]");
$pеshin = str_replace("$pesh[1]"," ","$pesh2[0]");
//asr
$as= explode('<td><b>Asr</b></td> <td>',"$sayt");
$as2 = explode('</td>',"$as[1]");
$asr = str_replace("$as[1]"," ","$as2[0]");
//shom
$sho= explode('<td><b>Shom (iftor)</b></td> <td>',"$sayt");
$sho2 = explode('</td>',"$sho[1]");
$shom = str_replace("$sho[1]"," ","$sho2[0]");
//xufton
$xuf= explode('<td><b>Xufton</b></td> <td>',"$sayt");
$xuf2 = explode('</td>',"$xuf[1]");
$xufton = str_replace("$xuf[1]"," ","$xuf2[0]");
$yil = date("Y",strtotime("5 hour"));
$Y = str_replace(["2021","2021","2022"],["2021","2021","2022"], $yil);
$kun = date("d",strtotime("2 hour"));
$d = str_replace(["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"],["0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"], $kun);
$okun=date("n");
$oynoms = "1Yᴀɴᴠᴀʀ1 2Fᴇᴠʀᴀʟ2 3Mᴀʀᴛ3 4Aᴘʀᴇʟ4 5Mᴀʏ5 6Iʏᴜɴ6 7Iʏᴜʟ7 8Aᴠɢᴜsᴛ8 9Sᴇɴᴛᴀʙʀ9 11Oᴋᴛᴀʙʀ10 11Nᴏʏᴀʙʀ11 12Dᴇᴋᴀʙʀ12";
$ex2 = explode("$okun",$oynoms);
$oy = "$ex2[1]";
$haf = date('N',strtotime('2 hour'));
$haft="1Dᴜsʜᴀɴʙᴀ1 2Sᴇsʜᴀɴʙᴀ2 3Cʜᴏʀsʜᴀɴʙᴀ3 4Pᴀʏsʜᴀɴʙᴀ4 5Jᴜᴍᴀ5 6Sʜᴀɴʙᴀ6 7Yᴀᴋsʜᴀɴʙᴀ7";
$ex=explode("$haf",$haft);
$hafta="$ex[1]";


bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/18",
'caption'=>"Namoz vaqtlari
=========================
📌 《 🏙 Toshkent 》 vaqti bilan
--------------------------------------------
🌓  Tong:          -  $bobdod
🌞  Quyosh:     -  $quyosh

🕰  Bomdod:   -  $bobdod 
🕰  Peshin:      -  $pеshin 
🕰  Asr:            -  $asr 
🕰  Shom:        -  $shom 
🕰  Xufton:       -  $xufton
--------------------------------------------

Eslatma...!
Quyosh tikkaga kelishi(qiyom) va zavolga og‘ishi vaqtida(taxminan, 7-8 daqiqa) namoz o‘qish makruxdir.",
'parse_mode'=>'html',
]);
}

if($text == "🌙Namoz haqida"){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/botchi_botkanal/1124",
'caption'=>"O‘zingizga Kerakli Bo‘limni Tanlang..!",
'parse_mode'=>'html',
'reply_markup'=>$namozh_menu,
]);
}

if($text == "Namoz Bu.."){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/10",
'caption'=>"NAMOZ
Oldin ibodat nimaligini bilib olaylik. «Ibodat» soʻzi «toat», «itoat qilish» va «Parvardigorni ulugʻlash» ma‘nolarini oʻzida jamlagan. Shariatda bajarilgani uchun savob bеriladigan va niyatga bogʻliq boʻlgan amal «ibodat» dеyiladi. Alloh taolo amr-farmonlari va Uning Paygʻambari koʻrsatmalarini bajarish, Parvardigor roziligini topish va Unga bandalikni ado etish uchun buyurilgan namoz oʻqish, roʻza tutish, zakot bеrish, haj qilish, duo va zikrlar aytish, yaxshilik va ehsonlar qilish kabi toat va amallar ibodatdir.",
'parse_mode'=>'html',
]);
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"Ibodatlarning eng asosiysi, eng ulugʻi, eng ahamiyatlisi namozdir. Namoz arabchada «solat» dеyiladi, lugʻatda «yaxshilikka duo» dеgan ma‘noni anglatadi. Shariatda esa talab qilingan shartlar asosida takbir bilan boshlanib, salom bеrish bilan tugaydigan ibodat «namoz» dеyiladi. 

Namoz Isro kеchasida Paygʻambarimiz sollallohu alayhi vasallam hijratlaridan (Yasrib, ya‘ni Madina shahriga koʻchishlaridan) bir yarim yil oldin farz boʻlgan. Bеsh vaqt (bomdod, pеshin, asr, shom, xufton) namozning farzligi Qur‘on, sunnat, ijmo‘ bilan sobit (joriy) boʻlgan.

Namoz balogʻatga еtgan har bir musulmonga farz (majburiy)dir. Namozning farzligini inkor qilgan kishi kofir boʻladi. Namoz – Islom dinining ikkinchi rukni, kalimai shahodatdan kеyingi eng ulugʻ farz sanaladi. Namozni masjidlarda jamoat bilan oʻqishning alohida fazilati va afzalligi bor. 

U musulmon banda Allohning son-sanoqsiz nе‘matlariga shukr kеltirishi uchun shariatga kiritilgan boʻlib, uning diniy, tarbiyaviy, shaxsiy, sihhiy, ijtimoiy va boshqa qator foydalari koʻp. Avvalo, namoz bandaning Alloh bilan bogʻlanish vositasidir. Namozda banda Alloh bilan yolgʻiz qolib, unga munojot qiladi. Shu ibodat yordamida ruhiy, ma‘naviy lazzat oladi. Namoz oʻqish bilan banda oʻzining barcha ishlarini Alloh taologa topshiradi. Shu namozi ila oʻziga omonlik, xotirjamlik va najot tilaydi. 

Ikkinchidan, namoz yutuq va najot yoʻlidir. Namoz xato va gunohlarni yuvishning eng ishonchli yoʻli boʻlib, u doimo oʻz egasiga koʻplab shaxsiy foydalar kеltiradi. Namoz insonni Allohga yaqin qiladi, uning irodasini mustahkamlaydi, bu dunyo matohlaridan oʻzini yuqori tutishga oʻrgatadi va oʻz egasiga mislsiz nafsoniy rohat va ruhiy farogʻat baxsh etadi.

Namoz oʻqiydigan odam gʻaflat uyqusidan uygʻonib, hayotga tеranroq nazar solishni oʻrganadi. U kishiga intizomli boʻlishni, hamma ishlarni tartibli ravishda yoʻlga qoʻyishni, vaqtni tеjash va tartibga solishni oʻrgatadi. Namozxon odam hilm, xotirjamlik, shoshilmaslik, viqorli boʻlish, sabr kabi koʻplab shaxsiy va yuksak insoniy fazilatlarga ega boʻladi. 

Namoz insonning kundalik hayoti uchun har tomonlama zarur amal ekani ilmiy ravishda ham isbotlanmoqda. Namoz oʻzining son-sanoqsiz foydalari bilan inson hayotini hamma sohalarda tartibga solib turuvchi vosita ekani tobora ayon boʻlmoqda. Hozirgi kunda ilmiy yoʻl bilan hayot kеchirish uslubini izlagan moddiy taraqqiy etgan yurtlar aholisining koʻpchiligi namoz tufayli Islomga kirmoqda. Kishining har taraflama pokligini, sogʻligini ta‘minlovchi, uni Alloh bilan, Paygʻambar sollallohu alayhi vasallam bilan, moʻmin birodarlari bilan doimiy aloqada ushlab turuvchi namozning ahamiyatini endi kim ham inkor qila oladi?",
'parse_mode'=>'html',
]);
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"Islom dinida namozdan muhimroq, undan ulugʻroq va ahamiyatliroq boshqa ibodat yoʻq. Qur‘oni Karimning juda koʻp oʻrinlarida insonlar namoz oʻqishga targʻib qilingan, namoz musulmonlikning asosiy bеlgilaridan, Islomning muhim ruknlaridan ekani zikr etilgan. Qur‘oni Karimning oltmish bеsh oyatida namoz kishi iymonining dalili ekani zikr etilib, moʻminlar namozni toʻkis ado etishga, namozlarini muhofaza qilishga buyurilgan. Qolavеrsa, namoz poklik ramzi. Namozxon odamning eng avvalo, qalbi pok boʻladi. Uning nainki qalbi, badani, kiyim-boshi va makoni ham pok boʻladi. Namoz kishining ruhiy, ma‘naviy va jismoniy sogʻligi uchun nihoyatda zarur narsa ekani hozirda hеch kimga sir emas. 

Namoz moʻminga najot va panohdir, dardiga malhamdir. Sahih hadislarda kеltirilishicha, qachon Rasululloh sollallohu alayhi vasallamning boshlariga biror tashvishli ish tushsa, kеchada kuchli shamol boʻlsa, quyosh yoki oy tutilsa, biror hodisa yuz bеrsa, boshpanalari masjid, ibodatlari namoz boʻlib qolardi. 

Namoz ruh ozuqasi, qalb jarohatining shifosi, nafsning jilovidir. Namoz qiynalganlarga yordam, xavfdagilarga omonlik, zaiflarga quvvat, qurolsizlarga qalqondir. Namoz iymonning alomati, qabrni purnur etuvchi ziyo, oxiratda doʻzaxdan panoh boʻluvchi, bandani yomonlik, gunohlardan qaytaruvchi eng yaxshi davodir. Chunki dunyo hayotida namozdan jiddiyroq, muhimroq bir ish, biror vazifa yoʻqdir. Namoz Allohga bandalik qilishning, Unga ishonishning e‘tirofidir. Allohni sеvishning, Uni ehtirom qilishning ifodasidir. Namoz kibr va nafs choponini otib, qullik libosini kiyish kayfiyatidir. Musulmonni gʻayrimuslimdan ayiradigan eng katta alomatdir. Shuning uchun har qanday holatda ham uning tark etilishiga izn bеrilmagan.",
'parse_mode'=>'html',
]);
}


if($text == "Namozning Farzi.."){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/11",
'caption'=>"Namozda O‘n Ikkita Farz Amal Bor. Namozdan Tashqarida Oltita Farz Amal Bo‘lib, Ular “Namoz Shartlari”, Namoz Ichidagi Olti Farz Esa “Namoz Ruknlari” Deyiladi.",
'parse_mode'=>'html',
]);
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"Namoz shartlari quyidagilar:

1. Tana pok bo‘lishi (Tahoratsiz bo‘lsa, tahorat olish, junub bo‘lsa, g‘usl qilish).

2. Kiyim pok, avratni berkitadigan bo‘lishi.

3. Namoz o‘qiladigan joy pok bo‘lishi.

4. Namoz vaqti kirishi (Vaqti kirmay turib o‘qilgan namoz farz o‘rniga o‘tmaydi).

5. Namozni qiblaga yuzlanib o‘qish.

6. Namoz o‘qishga niyat qilish.

Namoz ruknlari quyidagilar:

1. Takbiri tahrima (“Allohu akbar” deb namozga kirish).

2. Qiyom (namozda tik turish. Sog‘lom kishi tik turishi farz. Agar bemor bo‘lsa, o‘tirib, bunga ham qodir bo‘lmasa, yonboshlab o‘qish mumkin).

3. Qiroat (namozda Qur’on suralari yoki oyatlarini o‘qish).

4. Ruku’ qilish (ikki qo‘l tirsaklarini bukmasdan tizzalarini ushlagan holda boshni egish. Bunda bel to‘g‘ri qilinishi, bosh bilan bel bir tekisda bo‘lishi kerak).

5. Sajda qilish (peshonani yerga qo‘yish. Bunda ham bel to‘g‘ri bo‘lishi shart).

6. Qa’dai oxir (oxirgi qa’dada tashahhud miqdoricha o‘tirish).

Agar bu amallardan birontasi tark etilsa yoki noto‘g‘ri bajarilsa, namoz buziladi, uni qaytadan o‘qish lozim bo‘ladi.",
'parse_mode'=>'html',
]);
}

if($text == "Namozning Vojiblari.."){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/12",
'caption'=>"Namozning Vojiblari.",
'parse_mode'=>'html',
]);
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"1. Farz namozlarining ikki rakatida, vitr, nafl (jumladan, ta’kidlangan sunnat) namozlarining hamma rakatida Fotiha surasini qiroat qilish.

2. Farz namozlarining avvalgi ikki rakatida, vitr, nafl (jumladan, ta’kidlangan sunnat) namozlarining har bir rakatida Fotiha surasidan so‘ng zam sura o‘qish. Zam sura kamida qisqa uch oyat yoki uzun bir oyatdan iborat bo‘ladi.

3. Zam surani Fotihadan keyin o‘qish.

4. Imom namozga o‘tganda ovoz chiqarib o‘qiladigan namozlarni (bomdod, shom, xuftonni) jahriy, ovoz chiqarmay o‘qiladigan namozlarni (peshinni, asrni) maxfiy o‘qishi.

5. Qiyom, ruku’, sajda kabi ruknlarni o‘z o‘rnida, tartib bilan bajarish.

6. Ruku’da, sajdada, qolgan barcha arkonlarda a’zolar taskin topishi, mazkur ruknlarni xotirjamlik bilan bajarish.

7. Sajdada burun bilan peshonaning baravar yerga tegib turishi.

8. Uch, to‘rt rakatli namozlarning ikkinchi rakatida hamda namoz oxiridagi o‘tirishda “Attahiyot” o‘qish.

9. Avvalgi qa’dada tashahhudni o‘qib bo‘lgach, kechiktirmay uchinchi rakatga turish.

10. Namozdagi vojib amallardan birontasi esdan chiqib tark etilsa, sajdai sahv qilish.

11. Namoz oxirida “Assalaamu alaykum va rohmatulloh” deb salom lafzi bilan chiqish. Salom yelkaga to‘la yuzlangandan keyin beriladi.

12. Vitr namozining oxirgi rakatida “Qunut” duosini o‘qish.

13. Ramazon va Qurbon hayiti namozlarining har rakatida uchtadan qo‘shimcha takbir aytish.

Mazkur vojib amallardan birontasini esdan chiqarib tark etgan kishi namoz oxirida sajdai sahv qilishi vojib. Sajdai sahv qilish tartibi bunday: imom oxirgi qa’dada tashahhudni o‘qigandan so‘ng o‘ng tomoniga salom beradi1. Keyin ikki marta sajda qilib, yana tashahhudni, salavotni o‘qiydi. Shundan so‘ng ikki tomonga salom berib namozdan chiqadi.

1 Agar kishi yolg‘iz o‘zi namoz o‘qiyotgan bo‘lsa, tashahhuddan keyin ikki tarafiga salom beradi. Keyin ikki marta sajda qilib, tashahhudni, salavotni o‘qiydi, o‘ng va so‘l tarafga salom berib namozdan chiqadi. Jamoat namozida imom sahv sajdasi qilish uchun faqat o‘ng tomonga salom beradi.",
'parse_mode'=>'html',
]);
}

if($text == "Namozning Sunnatlar.."){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/8",
'caption'=>"Quyidagilar Namozning Sunnatlaridir:",
'parse_mode'=>'html',
]);
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"1. Takbiri tahrimada qo‘l barmoqlarini o‘z holida ochiq tutib quloqqa tekkazish (Ayollar takbiri tahrima aytishda qo‘llarini yelka baravarida ko‘taradilar).

2. Iqtido qiluvchi takbiri imom takbiri bilan oldinma-ketin bo‘lishi.

3. Erkaklarning o‘ng kaftlarini chap kaftlari ustiga qo‘yib, ikkisini kindik ostida tutib turishlari (Ayollar o‘ng kaftlarini chap kaftlari ustiga qo‘yib, ko‘kraklari ustida ushlab turadilar).

4. “Allohu akbar” deb takbir aytgandan keyin sanoni maxfiy (ichida) o‘qish.

5. Sanodan keyin “Auvzu”, har rakatda Fotihadan oldin “Bismillaah” aytish (Taavvuz ham, basmala ham maxfiy – ovoz chiqarmay, pichirlab aytiladi).

6. Faqat birinchi rakatda Fotihadan oldin “auvzu”ni aytish.

7. Fotiha surasini o‘qib bo‘lgach, ichida “Omin” deyish (Buni imom ham, muqtadiy ham, yolg‘iz namoz o‘quvchi ham aytadi).

8. Imomning ruku’dan keyin “Samiallohu liman hamidah”, iqtido qilganlarning esa “Robbanaa lakal hamd”, deyishi (Namozni bir o‘zi o‘qigan kishi ikkalasini ham aytadi).

9. Bir rukndan boshqa ruknga o‘tayotganda “Allohu akbar”, deb takbir aytish.

10. Imom takbirlarni ovoz chiqarib aytishi. Iqtido qiluvchilar eshitishi uchun takbirlarni jahriy aytiladi.

11. Qiyomda ikki oyoq orasini to‘rt barmoq kengligida ochib turish.

12. Ruku’da qo‘l barmoqlarini ochib, ikki tizza ko‘zini mahkam ushlash, boshni orqa bilan bir tekis qilish, belini to‘g‘ri tutish, kamida uch marta “Subhaana robbiyal aziym”, deyish.

13. Ruku’dan bosh ko‘targach, a’zolar halovat topguncha biroz turish.

14. Qiyomdan sajdaga borishda avval tizzani, keyin kaftni, keyin burunni, oxirida peshonani qo‘yish. Sajdadan qiyomga turishda buning teskarisi qilinadi: avval peshona, keyin burun, keyin kaftlar, oxirida tizza yerdan ko‘tariladi.

15. Sajdada peshonani qo‘llar orasiga olish, barmoqlarni jipslab, bosh barmoqni qulog‘i to‘g‘risida ushlash, kamida uch marta “Subhaana robbiyal a’laa” deyish.

16. Sajdada erkaklar oyoqlari, tizzalari, qo‘llari, peshonasi, burni yerga tegib turishi, bilaklarini yerga ham, qorniga ham tekkazmay tutishi (Ayollar sajdada qorinlarini sonlariga, qo‘llarini yerga tekkazib turishadi).

17. Ikki sajda orasida o‘tirish. Bunda ikki kaft xuddi tashahhuddagidek tizzalar ustiga qo‘yiladi.

18. Erkaklarning chap oyoq ustiga o‘tirishi, o‘ng oyog‘ini tik qilib, barmoq uchlarini qiblaga qaratishi (Ayollar esa ikki oyog‘ini o‘ng tomonga chiqarib, chap dumbasiga o‘tiradi).

19. Tashahhuddan so‘ng salavot aytish, keyin Qur’onda, hadislarda kelgan duolarni o‘qish.

20. Namozdan chiqayotganda avval o‘ng, keyin chap tomonga salom berish.

21. Imomning har ikki tomonga salom berayotganida jamoatni, himoya qiluvchi farishtalarni, solih jinlarni niyat qilishi.

22. Iqtido qilgan kishining, imom o‘ng tomonda bo‘lsa, o‘ngga bergan, chapda bo‘lsa, chapga bergan, oldida bo‘lsa, har ikki tomonga bergan salomida imomni, jamoatdagi birodarlarini, himoya qiluvchi farishtalarni, solih jinlarni niyat qilishi.

23. Yolg‘iz namoz o‘qigan kishi salom berayotganda faqat farishtalarni niyat qilishi.

24. Jamoat salomini imom salomiga ergashtirishi.

25. To‘rt yoki uch rakatli farz namozlarining uchinchi, to‘rtinchi rakatlarida Fotiha surasini qiroat qilish. Lekin nafl (jumladan, ta’kidlangan sunnat) namozlarining uchinchi, to‘rtinchi rakatlarida Fotiha surasi bilan zam sura o‘qish vojibdir.

26. Farz namozlarini jamoat bo‘lib o‘qish.

Mazkur sunnat amallarni tark etish bilan namoz buzilmaydi, lekin go‘zal suratda ado etilmagan bo‘ladi. Demak, namozni xushu’ bilan o‘qishda, ulug‘ ajr-savoblar olishda namozdagi sunnat amallar o‘rni katta.",
'parse_mode'=>'html',
]);
}

if($text == "Namozning Mustahablari.."){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/13",
'caption'=>"Quyidagilar Namozning Mustahablaridir:",
'parse_mode'=>'html',
]);
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"1. Erkaklarning takbiri tahrima aytishda qo‘llarini ko‘ylak yengidan chiqarishlari.

2. Namoz o‘qiyotganda esnoq yoki yo‘tal kelsa, kuchi yetganicha qaytarish, iloji boricha yo‘talmaslikka harakat qilish.

3. Beixtiyor esnoq kelganida o‘ng qo‘l orqasi bilan og‘izni berkitish, Payg‘ambarimiz sollallohu alayhi va sallam biron marta esnamaganlarini yodga olish.

4. Muqim kishining bomdod namozida Fotiha surasidan so‘ng uzunroq, shom namozida qisqaroq, boshqa namozlarda o‘rtacha suralarni o‘qishi.

5. Sajdada barmoq oralarini zichlash, boshni ikki qo‘l orasiga, bosh barmoqni quloq to‘g‘risiga qo‘yish, qo‘l barmoqlari uchini, oyoq panjalarini qiblaga qaratish.

6. Namozni yolg‘iz o‘qiganda ruku’larda, sajdalarda tasbehni 3 martadan ko‘p (5, 7, 9 yoki 11 marta) aytish.

7. Qiyomda sajda o‘rniga, ruku’da oyoq barmoqlariga, sajdada burunga, qa’dada ko‘krakka, salom berayotganda yelkaga qarash.

8. Namozda tavoze’ bilan, o‘zini xokisor tutib turish.

Yuqorida sanalgan amallar namoz odoblari ham deyiladi. Ularga amal qilinsa, namoz yanada mukammal bo‘ladi.",
'parse_mode'=>'html',
]);
}

if($text == "Namozni buzuvchi amallar.."){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/14",
'caption'=>"Quyidagilar Namozni Buzuvchi Amallardir:",
'parse_mode'=>'html',
]);
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"1. Namozda gapirish (qasddan yoki adashib bo‘lsa ham).
2. Kishiga salom berish.
3. Salomga alik olish.
4. Uzrsiz tomoq qirish, yo‘talish.
5. ‘Uh‘, ‘uf‘, ‘ohkabi tovushlar chiqarish.
6. Og‘riq yoki musibatga ovoz chiqarib yig‘lash (ammo oxiratni o‘ylab yig‘lasa joiz).
7. O‘zi eshitadigan darajada kulish (qahqaha bilan qattiq kulsa, tahorati ham ketadi).

8. Aksa urganga javob qaytarish (ya’ni ‘Yarhamukalloh‘, deyish).
9. Savolga yoki xabarga oyatlar bilan bo‘lsa-da, javob berish.
10. Biror narsani yeb-ichish (labidagi, tishidagi ovqatni ham).
11. Namozni jamoat bilan o‘qiyotganda yonidagi odamga joy berish uchun surilish.
12. Qiroatni Mushafga qarab qilish.
13. ‘Amali kasir‘ qilish (ya’ni ko‘rgan odam ‘Namoz o‘qimayapti‘ deb o‘ylaydigan darajadagi amallarni qilish).
14. Najosat ustiga sajda qilish.
15. Ko‘krakni qibladan boshqa tarafga burish.

16. Sajdadagi holida ikki oyoq panjalarini yerdan ko‘tarish.
17. Qiroatni ma’no o‘zgaradigan darajada buzish.
18. Namoz farzlaridan birortasini uzrsiz qoldirish.
19. Namozning to‘la bir ruknida avratning ochiq bo‘lishi.
20. Tahoratning (tayammum, mashning ham) ketishi.
21. Bomdod namozida quyosh chiqib qolishi.
22. Namoz asnosida hushidan ketishi.",
'parse_mode'=>'html',
]);
}

if($text == "Namozning Makruhlari.."){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/15",
'caption'=>"Namoz O‘qiyotganda Quyidagi Ishlarni Qilish Man Etiladi:

1. Yuzni o‘ng yoki chap tarafga qaratish.

2. Osmonga qarash.

3. Farz namozlarida biron narsaga uzrsiz suyanish.

4. Ruku’da, sajdada oyoq yoki qo‘l barmoqlarini yerdan ko‘tarish.

5. Qa’dada ikki oyoqni tik qilib tovon ustida o‘tirish.

6. Badani yoki kiyimini ko‘p o‘ynash.

7. Salomni faqat bir tarafga berish.

8. Namoz vojiblaridan birini qasdan tark etish. Masalan, farz namozlarining birinchi, ikkinchi rakatida Fotihani qiroat qilmaslik, qa’dada tashahhudni o‘qimaslik va hokazo.",
'parse_mode'=>'html',
]);
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"NAMOZDAGI MAKRUH AMALLAR

 
1. Namoz sunnatlaridan birini atayin tark etish. Masalan, takbiri tahrimadan keyin sanoni o‘qimaslik, ruku’da, sajdada tasbeh aytmaslik va hokazo.

2. Mushaf tartibiga teskari qiroat qilish. Masalan, birinchi rakatda Ixlos, ikkinchi rakatda Masad surasini o‘qish.

3. Qisqa suralar o‘qiganda orada bir surani tashlab ketish. Misol uchun, birinchi rakatda Quraysh, ikkinchisida Kavsar surasini o‘qish.

4. Farz namozlarining bir rakatida bir surani ikki marta o‘qish.

5. Doim bir surani o‘qish, boshqalarini tark etish (Lekin, “Payg‘ambarimiz sollallohu alayhi va sallam namozda ko‘proq shu suralarni qiroat qilganlar”, degan niyati bo‘lsa, makruh emas).

6. Namozni xushu’siz, beparvo o‘qib qo‘yish.

7. Namoz o‘qiyotgan odamning sajda qilishga xalaqit bermaydigan mayda toshlarni surib tashlashi (Hadisda aytilganidek, bir marta sursa bo‘ladi).

8. Agar sajda o‘rni tuproq bo‘lsa, namozdan chiqqach peshonani tozalab artish.

9. Erkaklar sajda qilayotganda ikki bilagini yerga, qornini tizzasiga tekkazishi.

10. Erkaklar namoz vaqtida sochni turmaklab olishi.

11. Qiyomda qo‘lni belga qo‘yish.

12. Namoz o‘quvchi kiyimini osiltirib yoki yelkasiga tashlab yoxud yig‘ishtirib, yengini shimarib olishi.

13. Amali kasir qilmagan holda kiyimni uzrsiz to‘g‘rilash (Jumladan, sajdaga borayotganda qo‘li bilan shimini ko‘tarish), barmoqlarini bir-birining ichiga kirgizish, tanasining ayrim joylarini behuda o‘ynash. Chunki bu narsa xushu’ga xalal beradi.

14. Dangasalik yoki kibr tufayli bosh kiyimsiz namoz o‘qish (Ammo, Alloh huzurida o‘zini xor tutish niyatida boshyalang o‘qish makruh emas).

15. Qorin juda och paytda namoz o‘qish. Bunda avval ozroq taom yeb, nafs qondiriladi. Keyin xotirjam holda namoz o‘qiladi.

16. Fikrni chalg‘ituvchi narsalar qarshisida namoz o‘qish.

17. Hojatxonaga borish zarurati tug‘ilganda yoki yel chiqishi tang qilib turganda o‘zini majburlab ushlab turish.

18. Ko‘zini behuda yumib olish. Agar xushu’ hosil qilish uchun yumsa, hechqisi yo‘q.

19. Janoza namozida takbir aytilganida boshini ko‘tarish.

20. Imomning jamoatdan farqli darajada balandda turishi.

21. Namoz o‘quvchining – safda bo‘sh joy bo‘la turib – keyingi safda turishi.

22. Namozxon oldida, yon tarafida, kiyimida, sajdagohida jonli narsalar surati bo‘lishi (Agar surat orqada bo‘lsa, juda kichik yoki boshi o‘chirilgan bo‘lsa yoki jonsiz narsalar surati bo‘lsa, zarari yo‘q).

23. Olovga qarab namoz o‘qish. Chunki bunda namozxon majusiyga o‘xshab qoladi (Biroq, mehrobda chiroq turishining zarari yo‘q)

24. Namozxon oldidan birov o‘tishi ehtimoli bor joyda sutra qo‘ymasdan namoz o‘qish.

25. Kir, eski ish kiyimida namoz o‘qish.

26. Namozda oyatlarni, tasbehlarni barmoq bilan sanash.

Mazkur amallar bilan namoz buzilmaydi, lekin qusurli bo‘lib qoladi. Shuning uchun namozxon bunday ishlardan saqlangani ma’qul.",
'parse_mode'=>'html',
]);
}

if($text == "Namozning mubohlari"){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/16",
'caption'=>"Quyidagilar Namozning Mubohlaridir:",
'parse_mode'=>'html',
]);
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"1. Sajda qiladigan joyni zarurat uchun qo‘l bilan bir ikki marta surish

2. Ilon va chayonga o‘xshash chaqadigan hayvonlarni o‘ldirish

3. Nafl namozlarda bir rakatda bir surani takror o‘qish

4. Imom yanglishganda muqtadiylar takbir yoki tasbeh orqali imomni ogohlantirish

5. Ruku‘da badaniga yopishmasligi uchun kiyimlarini silkitish

6. Namozda ixtiyorsiz tahorati buzilgan kishi hech so‘zlamasdan tahorat qilib, kelgan joyidan boshlab, qolgan namozini o‘qish.",
'parse_mode'=>'html',
]);
}

if($text == "Erkak va ayollar namozining farqlar"){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/17",
'caption'=>"Erkak Va Ayol Kishi Namozi O‘rtasidagi Farqlar Quyidagilardir:",
'parse_mode'=>'html',
]);
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"1. Ayol takbiri tahrimada qo‘llarini yengidan chiqarmaydi.

2. Takbirda qo‘llarini ko‘kragi barobarigacha ko‘taradi.

3. Ayol qiyomda o‘ng qo‘l kaftini chap qo‘l kafti ustida qilib ko‘kragiga qo‘yadi.

4. Ruku‘da panjalarini ochmay, jamlab tizzaga qo‘yadi.

5. Ruku‘da o‘tirmoqchi bo‘lgan kishi kabi sal egiladi.

6. Ruku‘da tirsak (chig‘anoq)larini sonlariga, bilaklarini yonboshiga yopishtirib turadi.

7. Sajdada qornini soniga, qo‘l bilaklarini yerga yopishtirib turadi.

8. Qa‘dada dumbasi bilan o‘ng tomonidan ikki oyog‘ini chiqarib, chap iligi ustiga o‘ng iligini qo‘yib o‘tiradi.

9. Jahriy namozlarni ham maxfiy (ichida) o‘qiydi.",
'parse_mode'=>'html',
]);
}

if($text == "Namozni buzish joiz bo‘lgan o‘rinlar"){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/Namoz_Organish_Kanali/18",
'caption'=>"Quyidagi Holatlarda Namozni Buzish Joiz Hisoblanadi:",
'parse_mode'=>'html',
]);
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"1.  Halokatning oldini olish uchun, garchi farz namozi bo‘lsa-da, buzishlik vojib bo‘ladi. 

Misol uchun bir kishi suvga cho‘kayotganligini bilsa yoki bir hayvon hujum qilsa, xoh u 
o‘ziga, xoh boshqa kishiga, xoh namoz o‘qiyotgan odamga, xoh tashqaridagiga bo‘lsin, 

shu halokatning oldini olish uchun namozini buzadi. 

2.   Bir dirham miqdoridagi molini o‘g‘ridan himoya qilish uchun, garchi farz namozini 

bo‘lsa ham, buzishlik joizdir. Bir dirham Suriyaning pulida o‘ttiz besh qirsh miqdoricha 

keladi. (Bizning O’zbek so‘mimizda 3250 so‘mga to‘g‘ri keladi. 2005-yil...- tarj.) 

3.   Ota yoki ona farzandini namoz o‘qiyotganini sezmay turib chaqirsa, farzand agar 

nafl namoz o‘qiyotgan bo‘lsa, faqat shu nafl namozni buzishlik joizdir. Ammo ota yoki 

ona farzandni namoz o‘qiyotganini bilib turib chaqirsa, farzand namozini buzishi joiz emas.",
'parse_mode'=>'html',
]);
}

if($tx == "😍Qur'on😍"){
	bot('sendMessage',[
	'chat_id'=>$cid,
	'text'=>"🤗<b>Marhamat o‘zingizga kerakli bo‘limni tanlang.</b>",
	'parse_mode'=>"html",
	'reply_markup'=>$quron_menu,
	]);
	}
	
	if($tx == "📖Qur'on"){
	bot('sendMessage',[
	'chat_id'=>$cid,
	'text'=>"🤗<b>Marhamat o‘zingizga kerakli bo‘limni tanlang.</b>",
	'parse_mode'=>"html",
	'reply_markup'=>$quran_menu,
	]);
	}

if($tx == "🎙30 pora audio formatda"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"🤗<b>Marhamat o‘zingizga kerakli bo‘limni tanlang.</b>",
'parse_mode'=>'html',
'reply_markup'=>$pora_menu,
]);
}

if($text == "🎙1-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/147",
'caption'=>"🎙1-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}

if($text == "🎙2-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/148",
'caption'=>"🎙2-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}

if($text == "🎙3-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/149",
'caption'=>"🎙3-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙4-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/150",
'caption'=>"🎙4-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙5-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/151",
'caption'=>"🎙5-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙6-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/152",
'caption'=>"🎙6-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙7-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/153",
'caption'=>"🎙7-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙8-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/154",
'caption'=>"🎙8-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙9-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/155",
'caption'=>"🎙9-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙10-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/156",
'caption'=>"🎙10-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙11-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/157",
'caption'=>"🎙11-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙12-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/158",
'caption'=>"🎙12-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙13-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/159",
'caption'=>"🎙13-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙14-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/160",
'caption'=>"🎙14-pora?? Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙15-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/161",
'caption'=>"🎙15-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙16-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/162",
'caption'=>"🎙16-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙17-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/163",
'caption'=>"🎙17-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙18-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/164",
'caption'=>"🎙18-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙19-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/165",
'caption'=>"🎙19-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙20-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/166",
'caption'=>"🎙20-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙21-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/167",
'caption'=>"🎙21-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙22-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/168",
'caption'=>"🎙22-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙23-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/169",
'caption'=>"🎙23-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙24-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/170",
'caption'=>"🎙24-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙25-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/171",
'caption'=>"🎙25-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙26-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/172",
'caption'=>"🎙26-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙27-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/173",
'caption'=>"🎙27-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙28-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/174",
'caption'=>"🎙28-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙29-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/175",
'caption'=>"🎙29-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}
if($text == "🎙30-pora🔉"){
bot('sendAudio', [
'chat_id'=>$cid,
'audio'=>"https://t.me/Namoz_Organish_Kanali/176",
'caption'=>"🎙30-pora🔉 Tarjimasi",
'parse_mode'=>'html',
]);
}

if($text == "1" or $text == "📖Fotiha surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/3",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "2" or $text == "📖Baqara surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/4",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "3" or $text == "📖Imron surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/5",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "4" or $text == "📖Niso surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/6",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "5" or $text == "📖Maida surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/7",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "6" or $text == "📖Anam surasi"){
 bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/8",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "7" or $text == "📖Arof surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/9",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "8" or $text == "📖Anfol surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/10",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "9" or $text == "📖Tavba surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/11",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "10" or $text == "📖Yunus surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/12",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "11" or $text == "📖Hud surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/13",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "12" or $text == "📖Yusuf surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/14",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "13" or $text == "📖Rad surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/15",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "14" or $text == "📖Ibrohim surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/16",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "15" or $text == "📖Hijr surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/17",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "16" or $text == "📖Nahl surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/18",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "17" or $text == "📖Isro surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/19",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "18" or $text == "📖Kahf surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/20",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "19" or $text == "📖Maryam surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/21",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "20" or $text == "📖Toha surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/22",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "21" or $text == "📖Anbiyo suarsi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/23",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "22" or $text == "📖Haj surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/24",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "23" or $text == "📖Muminun surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/25",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "24" or $text == "📖Nur surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/26",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "25" or $text == "📖Furqon surasi"){
 bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/27",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "26" or $text == "📖Shuaro surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/28",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "27" or $text == "📖Naml surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/29",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "28" or $text == "📖Qasos surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/30",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "29" or $text == "📖Ankabut surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/31",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "30" or $text == "📖Rum Surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/32",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "31" or $text == "??Luqmon surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/33",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "32" or $text == "📖Sajda surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/34",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "33" or $text == "📖Ahzob surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/35",
'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "34" or $text == "📖Saba surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/36",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "35" or $text == "📖Fotir surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/37",
'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "36" or $text == "📖Yosin surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/38",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "37" or $text == "📖Soffat surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/39",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "38" or $text == "📖Sod surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/40",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "39" or $text == "📖Zumar surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/41",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "40" or $text == "📖Gofir surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/42",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "41" or $text == "📖Fussilat surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/43",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "42" or $text == "📖Shoro surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/44",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "43" or $text == "📖Zuxruf surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/45",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "44" or $text == "📖Zuhan surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/46",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "45" or $text == "📖Jathiya surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/47",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "46" or $text == "📖Ahqaf surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/48",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "47" or $text == "📖Muhammad surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/49",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "48" or $text == "📖Fath surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/50",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "49" or $text == "📖Hujurat surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/51",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "50" or $text == "📖Qof surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/52",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "51" or $text == "📖Zuriyat surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/53",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "52" or $text == "📖Tur surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/54",
'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "53" or $text == "📖Najim surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/55",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "54" or $text == "📖Qamar surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/56",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "55" or $text == "📖Rohman surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/57",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "56" or $text == "📖Voqiya surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/58",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "57" or $text == "📖Hadid surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/59",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "58" or $text == "📖Mujadila surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/60",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "59" or $text == "📖Hashir surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/61",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "60" or $text == "📖Mumtahina surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/62",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "61" or $text == "📖Soff surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/63",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "62" or $text == "📖Juma surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/64",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "63" or $text == "📖Munofiqun surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/65",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "64" or $text == "📖Taghabun surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/66",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "65" or $text == "📖Taloq surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/67",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "66" or $text == "📖Tahrim surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/68",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "67" or $text == "📖Mulk surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/69",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "68" or $text == "📖Qalam surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/70",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "69" or $text == "📖Haqqa surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/71",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "70" or $text == "📖Muorij surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/72",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "71" or $text == "📖Nuh surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/73",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "72" or $text == "📖jinn surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/74",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "73" or $text == "📖Muzzammil surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/75",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "74" or $text == "📖Muddathir surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/76",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "75" or $text == "📖Qiyama surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/77",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "76" or $text == "📖Insan surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/78",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "77" or $text == "📖Mursalat surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/79",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "78" or $text == "📖Naba surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/80",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "79" or $text == "📖Naziat surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/81",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "80" or $text == "📖Abasa surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/82",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "81" or $text == "📖Takawir surasi"){
bot( sendaudio ,[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/83",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "82" or $text == "📖Infitar surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/84",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "83" or $text == "📖Mutaffifin surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/85",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "84" or $text == "📖Inshiqaq surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/86",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "85" or $text == "📖Burooj surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/87",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "86" or $text == "📖Tariq surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/88",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "87" or $text == "📖Ala surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/89",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "88" or $text == "📖Ghashiya surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/90",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "89" or $text == "📖Fajir surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/91",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "90" or $text == "📖Balad surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/92",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "91" or $text == "📖Shams surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/93",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "92" or $text == "📖Lail surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/94",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "93" or $text == "📖Dhuha surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/95",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "94" or $text == "📖Sharh surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/96",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "95" or $text == "📖Tiyn surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/97",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "96" or $text == "📖falaq surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/98",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "97" or $text == "📖Qadr surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/99",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "98" or $text == "📖Bayyina surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/100",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "99" or $text == "📖Zilzila surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/101",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "100" or $text == "📖Adiyat surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/102",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "101" or $text == "📖Qaria surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/103",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "102" or $text == "📖Takathur surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/104",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "103" or $text == "📖Asr surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/105",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "104" or $text == "📖Hamza surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/106",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "105" or $text == "📖Fil surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/107",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "106" or $text == "📖Quraysh surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/108",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "107" or $text == "📖Moun surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 audio =>"https://t.me/quran_u/109",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "108" or $text == "📖Kavsar surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/110",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
if($text == "109" or $text == "📖Kofirun surasi"){
bot( 'sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/111",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "110" or $text == "📖Nosr surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/112",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "111" or $text == "📖Masad surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/113",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}
	
if($text == "112" or $text == "📖Ixlos surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/114",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "113" or $text == "📖Falaq surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/115",
 'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($text == "114" or $text == "📖Nos surasi"){
bot('sendaudio',[
 'chat_id'=>$chat_id, 
 'audio'=>"https://t.me/quran_u/116",
'parse_mode'=>"html",
 'reply_markup'=>$quran_menu, 
]);
}

if($tx == "😍Qirq farz😍"){
		bot('sendMessage',[
		'chat_id'=>$cid,
		'text'=>"Islom besh farzni o‘z ichiga oladi:

1. Imon.

2. Namoz.

3. Ro‘za.

4. Zakot.

5. Haj.

Imon yettita farzdan iborat:

1) Allohga;

2) Allohning farishtalariga;

3) Allohning kitoblariga;

4) Allohning payg‘ambarlariga;

5) Oxirat kuniga;

6) Taqdirga, ya’ni yaxshilik ham, yomonlik ham Allohdan ekaniga;

7) O‘limdan keyin qayta tirilmoqqa ishonish.

Tahoratning farzlari to‘rtta:

1. Yuzni sochlardan xoli joylarini iyak ostigacha va ikki quloq orasidagi qismini yuvish.

2. Qo‘llarni tirsaklari bilan birga qo‘shib yuvish.

3. Boshning to‘rtdan biriga mash tortish.

4. Oyoqlarni to‘piqlari bilan birga yuvish.

G‘uslning farzlari

1. Og‘izni yaxshilab chayish.

2. Burunni achishguncha yaxshilab chayish.

3. Badanning hamma joyini qoldirmasdan yuvish.

Tayammumning farzlari

1. Niyat.

2. Pok tuproqni qasd qilish.

3. Ikki qo‘lni pok tuproqqa urib yuzga surish.

4. Qo‘llarni yana tuproqqa urib, tirsak bilan qo‘shib qo‘llarga surish.

Namozning farzlari o‘n ikkitadir.

Oltitasi namoz tashqarisida, oltitasi namoz ichida.

Namoz tashqarisidagilar «shart», ichidagilar «rukn» deyiladi.

Namozning olti sharti

1. Tahorati yo‘qning tahorat olishi, junub bo‘lganning g‘usl qilishi.

2.   Badan, kiyim va namoz o‘qiladigan joy toza bo‘lishi.

3.   Avrat yopiq bo‘lishi.

4.   Qiblaga qarab turish.

5.   O‘z vaqtida o‘qish.

6.   O‘qiydigan namoziga niyat qilish.

Namozning olti rukni

1.   Iftitoh takbiri.

2.   Qiyom.

3.   Qiroat.

4.   Ruku.

5.   Sajda.

6.   Qa’da (so‘nggi o‘tirish).

Quyidagilar ham farzdir:

1. Ilm olish.

2. Amri ma’ruf, nahyi munkar.

3. Halol mehnat qilish.

4. Rizqni halol yo‘l bilan topish.

5. Shariat halol deb belgilagan narsalarni yeyish.",
'parse_mode'=>"html",
'reply_markup'=>$main_menu,
]);
}

if($tx == "😍Poklanish😍"){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"🤗<b>Marhamat o‘zingizga kerakli bo‘limni tanlang.</b>",
'parse_mode'=>'html',
'reply_markup'=>$gusl_menu,
]);
}

if($tx == "🚿G'usl haqida"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"🚿<b>G'usl haqida.</b>
https://telegra.ph/Gusl-haqida-11-05-4

<i>@SUPER_UZ_ROBOT </i>📚",
'parse_mode'=>'html',
'reply_markup'=>$gusl_menu,
]);
}

if($tx == "🧖‍♂️ Tahorat"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"🧖‍♂️ <b>Tahorat haqida.</b>

https://telegra.ph/Tahorat-haqida-11-05

<i>@SUPER_UZ_ROBOT</i> 📚",
'parse_mode'=>'html',
'reply_markup'=>$gusl_menu,
]);
}

if($tx == "🗻Tayammum"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"🗻<b>Tayammum haqida.</b>

https://telegra.ph/Tayammum-haqida-11-05

<i>@SUPER_UZ_ROBOT</i> 📚",
'parse_mode'=>'html',
'reply_markup'=>$gusl_menu,
]);
}

if($tx == "😍6 Diniy kalima😍"){
		bot('sendMessage',[
		'chat_id'=>$cid,
		'text'=>"📚<b>Olti Diniy kalimalar haqida.</b>

https://telegra.ph/Olti-Diniy-Kalima-11-05

<i>@SUPER_UZ_ROBOT</i>📚",
'parse_mode'=>"html",
'reply_markup'=>$main_menu,
]);
}

if($tx == "😍Qabrda bo‘ladigan savol-javoblar😍"){
	bot('sendMessage',[
		'chat_id'=>$cid,
		'text'=>"1-savol   Robbing kim? 
Javobi.!     Robbim Alloh. 
2-savol   Dining qaysi? 
Javobi.!     Dinim islom.
3-savol   Payg‘ambaring kim? 
Javobi.!     Payg‘ambarimiz Muhammad sollallohu alayhi vasallam.
4-savol   Kitobing qaysi? 
Javobi.!     Kitobim Qur‘oni Karim.
5-savol   Tilaging nima? 
Javobi.!     Tilagim iymon.
6-savol   Qiblang qaysi? 
Javobi.!     Qiblam Ka‘batulloh.
7-savol   Millating qaysi? 
Javobi.!     Ibrohim Halilulloh  millatidanman.
8-savol   Kimning mazhabidansan? 
Javobi.!     Imomi A‘zam Abu Xanifa mazhabi.
9-savol   Do‘stlaring kim? 
Javobi.!     Do‘stlarim choxor yorlar.
10-savol   Ular kimlar? 
Javobi.!     Abu Bakr Siddiq, Hazrati Umar, Hazrati Alidir.
11-savol   Qachondan beri musulmonsan? 
Javobi.!     Al-Misoqdan beri.
12-savol   Al-Misoq nima? 
Javobi.!     Alloh taolo ruhimizni yaratib, ulardan va‘da olgan kun.
13-savol   E‘tiqoding qaysi? 
Javobi.!     Ahli sunna va jamoat e‘tiqodi. 
14-savol   Kimni yaxshi ko‘rasan? 
Javobi.!     Alloh taoloni.
15-savol   Undan keyinchi? 
Javobi.!     Payg‘ambarimiz Muhammad Alayhissalomni.
16-savol   Undan keyinchi? 
Javobi.!     Ota-onamni.
17-savol   Undan keyinchi? 
Javobi.!     Barcha mo‘minlarni.
18-savol   Seni kim yaratgan? 
Javobi.!     Alloh taolo.
19-savol   Nima uchun yaratgan? 
Javobi.!     O‘ziga ibodat qilish uchun.
20-savol   Ibodat degani nima? 
Javobi.!     Ibodat Allohning aytganlarini qilish uchun.
21-savol   Iymon kalimasini aytchi? 
Javobi.!     Laa ilaha illalloh Muhammadur Rosululloh.
22-savol   Ma‘nosi nima? 
Javobi.!     Allohdan o‘zga iloh yo‘q. Muhammad alayhissalom uning elchisidir.",
'parse_mode'=>'html',
'reply_markup'=>$main_menu,
]);
}

if($tx == "😍Diniy bayramlar😍"){
		bot('sendMessage',[
		'chat_id'=>$cid,
		'text'=>"Islomiy bayramlar islom dinidagi bayramlar (xursandchilik kunlari) boʻlib, ikkita asosiy bayramdan iborat — Iyd al-Fitr va Iyd al-Adha. Bayramlarning nishonlanishi xalqlar va madaniyatlarga qarab, shuningdek, Islom sektalari (Sunniylar va Shialar)ga koʻra turlicha boʻlishi mumkin. Musulmon bayramlari qamariy taqvimga asoslangan boʻlib, shamsiy taqvimga nisbatan har yili surilib boradi. Islom taqvimida 12 oy va 354-355 kun bor. Sunniy va Shia taqvimlari har doim ham bir-biriga muvofiq kelmaydi. Baʼzan ayni bayram shialarda nishonlanayotgan boʻlsa, sunniylarda u boshqa kuni, odatda ketma-ket nishonlanishi ham mumkin.
		
Iyd al-Fitr 

Iyd (عيد) arabcha soʻz boʻlib, oʻzbek tilida 《bayram》, 《hayit》 degani va Fitr soʻzi esa roʻza tutish deganidir. Iyd al-Fitr (عيد الفطر) yoki roʻza hayiti Ramazon oyining tugashi bilan nishonlanadigan bayramdir. Ramazon oyida musulmonlar tong otgandan kun botguniga qadar roʻza tutadilar, yaʼni yeyish, ichish va jinsiy aloqadan tiyiladilar. Roʻza hayiti Ramazon oyining oxirgi kuni kun botgandan soʻng boshlanadi. Ushbu bayram Oʻzbekistonda ham musulmonlar tomonidan keng nishonlanib, umumxalq bayrami sifatida dam olish kuni deb eʼlon qilingan.

Iyd al-Adha 

Iyd al-Adha (عيد الأضحى), yoki Qurbon hayiti, Iyd a-Fitrdan taxminan 70 kun keyin nishonlanadi. Ushbu bayram Ibrohim paygʻambarni sharafiga nishonlanadi. Islomga koʻra Ibrohim paygʻambar Allohga sodiqligini koʻrsatish uchun oʻz oʻgʻlini qurbon qilishga ham tayyor boʻlgan. Ushbu bayram anʼanasiga koʻra qoʻy yoki mol soʻyilib, uning goʻshti oila, doʻstlar va muhtojlarga ulashiladi. Hayit, shuningdek, Makkaga hajj marosimini tugashiga toʻgʻri keladi. Qurbon hayiti ham ramazon hayiti singari Oʻzbekistonda umumxalq bayrami deb tan olingan va ushbu kun dam olish kunidir.",
'parse_mode'=>"html",
'reply_markup'=>$main_menu,
]);
}

if($tx == "😍Ro'za😍"){
	bot('sendMessage',[
	'chat_id'=>$cid,
	'text'=>"🤗<i>Siz Ro‘za bo‘limidasiz. 
O‘zingizga kerakli menyuni tanglang..!</i>",
'parse_mode'=>"html",
'reply_markup'=>$roza_menu,
]);
}


if($tx == "😍Ro'za haqida😍"){
		bot('sendMessage',[
		'chat_id'=>$cid,
		'text'=>"Ro‘za tutish qoidalarini bilasizmi?


Muqaddas Ramazon oyi ham kirib kelgach. Bu oy o‘zi bilan tinchlik-omonlik, qut-baraka, fayz va go‘zallik olib keladi. Ramazon ro‘zasini tutishning ham bir qancha qoidalari borki, uni ado etish barobarida savob va yaxshilik olinsa, ikkinchidan Muqaddas oyning hurmati ham joyiga qo‘yiladi.


Saharlik

Ro‘za lug‘atda – “siyom” deb atalib, o‘zini bir narsadan tiyishni bildiradi. Shariat istilohida esa: “Tong otgandan to quyosh botgunicha niyat bilan ro‘zani buzuvchi narsalardan o‘zini tiyishdir”. Ya'ni, kishi saharlik vaqtidan to shom vaqtiga qadar yemay, ichmay, jufti haloli bilan jinsiy aloqa qilmay turadi.



Subhi sodiq kirishi bilan saharlik vaqti tugab, ro‘za vaqti boshlanadi. Ikkisining o‘rtasini ajratib turadigan uchinchi bir vaqt yo‘q. Saharlik o‘z vaqtida bo‘lgani afzal. Lekin subhi sodiq kirgan-kirmagani borasida ikkilanadigan darajada kechiktirish makruh. Ro‘za tutish niyatsiz bo‘lmaydi, albatta, niyat qilinib, saharlik duosi o‘qilishi lozim.

Og‘iz yopish duosi quyidagicha: “Navaytu an asuma sovma shahri ramazona minal fajri ilal mag‘ribi, xolisan lillahi ta'ala. Allohu akbar”.

 

Iftorlik va taroveh

Iftorlik ham, albatta, niyat va duo ila qilinadi. Iftorlik (og‘iz ochish) duosi: “Allohumma laka sumtu va bika amantu va a'layka tavakkaltu va a'la rizqika aftartu, fag‘firli ya g‘offaruma qoddamtu va ma axxortu birohmatika ya arhamar rohimiyn, Allohu akbar”.



Ana shu duo ila ro‘zador og‘zini ochadi, halol taomlar bilan taomlanadi. Ovqatlanishda shoshma-shosharlikka yo‘l qo‘yilmaydi. Chunki bu holat mo‘min odobiga to‘g‘ri kelmasligi bilan birga salomatlikka ham zararlidir. Shundan so‘ng taroveh namoziga chiqiladi.

Ro‘zadorning odoblari

Kim ro‘za tutib, Allohning ibodatini amalga oshirsa, u o‘zini boshqalarga o‘rnak bo‘lishi uchun ham odobli, bosiq va xushmuomala tutishi lozim. Ro‘zadorning tilidan har xil keraksiz gaplar chiqmasligi, ro‘za tutgan kishi g‘iybat, chaqimchilik kabi ishlardan uzoq bo‘lishi, haqoratli gap-so‘zlarni, umuman, gapirmasligi lozim. O‘zga ro‘zadorlarni ham hurmat qilishi, ularga shirin so‘zlashi, mushkullarini oson qilib berishi kerak.



Rasululloh sollallohu alayhi va sallam dedilar: «Ro‘za va Qur'on qiyomat kunida banda uchun shafoat so‘raydilar. Ro‘za: «Robbim, men uni taom va maylliklardan to‘sdim, mening u haqidagi shafoatimni qabul qil!», deydi. Qur'on: «Men uni tunlari uyqudan to‘sdim, mening u haqidagi shafoatimni qabul qil!», deydi. Shundan so‘ng ularning shafoatlari qabul qilinadi» (Imom Ahmad rivoyati).

 

Ramazon oyida ro‘za tutmaslik oqibati

Abdulloh ibn Mas'ud roziyallohu anhu dedi: «Rasululloh sollallohu alayhi va sallam dedilar: «Islomning asosi va dinning poydevori uchta bo‘lib, ular ustiga Islom tiklangan. (Ular): «Allohdan o‘zga iloh yo‘q» deb guvohlik berish, farz qilingan namozlar va Ramazon oyining ro‘zasi» (Abu Ya'lo, Daylamiy va imom Zaxabiy rivoyatlari).

Abu Hurayra raziyallohu anhu dedi: «Rasululloh sollallohu alayhi va sallam dedilar: «Ramazonning bir kunida Alloh izn bermagan ruxsatsiz (qasddan) ro‘za tutmagan odam hayoti davomida ro‘za tutsa-da, qazo o‘rniga o‘tmas» (Imom Abu Dovud, Imom ibn Mojja, imom Termiziy rivoyatlari).


Ro‘zador unutib biron narsani yeb-ichsa, ro‘zasi buzilmaydi, balki Allohning mehmoni bo‘ladi. Rasululloh sollallohu alayhi va sallam dedilar: «Ro‘zadorligini unutib yegan yoki ichgan odam, ro‘zasini yetkazsin. Chunki uni Alloh yedirib, ichirgandir» (Imom Muslim rivoyati). Ammo ro‘zani qasddan ochish gunoh hisoblanadi.

Umuman olganda, Ramazonni munosib o‘tkazish, uning odoblariga, qoidalariga rioya etish har bir mo‘min-musulmonning farzidir. Ramazon ro‘zasini besabab qoldirish va uni tutmaslik kishini gunohkor etadi. Hayotidan baraka ko‘tariladi. Chunki Ramazonning har bir daqiqasida baraka yashiringan.",
'parse_mode'=>"html",
'reply_markup'=>$roza_menu,
]);
}

if($tx == "😍Ro'za duosi😍"){
	bot('sendMessage',[
	'chat_id'=>$cid,
	'text'=>"Рўза тутиш (саҳарлик, оғиз ёпиш) дуоси
➖➖➖➖➖➖➖➖➖➖➖➖➖➖

نَوَيْتُ أَنْ أَصُومَ صَوْمَ شَهْرَ رَمَضَانَ مِنَ الْفَجْرِ إِلَى الْمَغْرِبِ، خَالِصًا لِلهِ تَعَالَى أَللهُ أَكْبَرُ
➖➖➖➖➖➖➖➖➖➖➖➖➖➖

Навайту ан асувма совма шаҳри рамазона минал фажри илал мағриби, холисан лиллаҳи таъаалаа Аллоҳу акбар.
➖➖➖➖➖➖➖➖➖➖➖➖➖➖

Маъноси: Рамазон ойининг рўзасини субҳдан то кун ботгунча тутмоқни ният қилдим. Холис Аллоҳ учун Аллоҳ буюкдир.
➖➖➖➖➖➖➖➖➖➖➖➖➖➖

Ифторлик (оғиз очиш) дуоси
➖➖➖➖➖➖➖➖➖➖➖➖➖➖

اَللَّهُمَّ لَكَ صُمْتُ وَ بِكَ آمَنْتُ وَ عَلَيْكَ تَوَكَّلْتُ وَ عَلَى رِزْقِكَ أَفْتَرْتُ، فَغْفِرْلِى مَا قَدَّمْتُ وَ مَا أَخَّرْتُ بِرَحْمَتِكَ يَا أَرْحَمَ الرَّاحِمِينَ
➖➖➖➖➖➖➖➖➖➖➖➖➖➖

Аллоҳумма лака сумту ва бика ааманту ва аълайка таваккалту ва аълаа ризқика афтарту, фағфирлий ма қоддамту ва маа аххорту бироҳматика йаа арҳамар рооҳимийн.
➖➖➖➖➖➖➖➖➖➖➖➖➖➖

Маъноси: Эй Аллоҳ, ушбу Рўзамни Сен учун тутдим ва Сенга иймон келтирдим ва Сенга таваккал қилдим ва берган ризқинг билан ифтор қилдим. Эй меҳрибонларнинг энг меҳрибони, менинг аввалги ва кейинги гуноҳларимни мағфират қилгил
➖➖➖➖➖➖➖➖➖➖➖➖➖➖",
'parse_mode'=>"html",
'reply_markup'=>$roza_menu,
]);
}




//muchalar

if($text=="🗃 Muchallar" and get_ok($cid)==1){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"$text bo'limi ♻️",
'parse_mode'=>'html',
  'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🐎Ot",'callback_data'=>"ot1"],['text'=>"🐑Qo'y",'callback_data'=>"qoy1"],['text'=>"🐍Ilon",'callback_data'=>"ilon1"],],
[['text'=>"🐕It",'callback_data'=>"it1"],['text'=>"🐠Baliq",'callback_data'=>"baliq1"],['text'=>"🐇Quyon",'callback_data'=>"quyon1"],],
[['text'=>"🐖To'ng'iz",'callback_data'=>"tongiz1"],['text'=>"🐒Maymun",'callback_data'=>"maymun1"],['text'=>"🐅Yo'lbars",'callback_data'=>"yolbars1"],],
[['text'=>"🐄Ho'kiz",'callback_data'=>"hokiz1"],['text'=>"🐀Sichqon",'callback_data'=>"sichqon1"],['text'=>"🐓Xo'roz",'callback_data'=>"xoroz1"],],
]
]),
]);
}

if($data=="muchal_menu" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>♻️ Tanlang</b>",
'parse_mode'=>"html",
  'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🐎Ot",'callback_data'=>"ot1"],['text'=>"🐑Qo'y",'callback_data'=>"qoy1"],['text'=>"🐍Ilon",'callback_data'=>"ilon1"],],
[['text'=>"🐕It",'callback_data'=>"it1"],['text'=>"🐠Baliq",'callback_data'=>"baliq1"],['text'=>"🐇Quyon",'callback_data'=>"quyon1"],],
[['text'=>"🐖To'ng'iz",'callback_data'=>"tongiz1"],['text'=>"🐒Maymun",'callback_data'=>"maymun1"],['text'=>"🐅Yo'lbars",'callback_data'=>"yolbars1"],],
[['text'=>"🐄Ho'kiz",'callback_data'=>"hokiz1"],['text'=>"🐀Sichqon",'callback_data'=>"sichqon1"],['text'=>"🐓Xo'roz",'callback_data'=>"xoroz1"],],
]
]),
]);
}

$menu_muchal = json_encode([
"inline_keyboard"=>[
[["text"=>"🔙 ortga","callback_data"=>"muchal_menu"],],
]

]);

if($data=="xoroz1" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>🐓Xo‘roz (Tovuq) muchali — 1921, 1933, 1945, 1957, 1969, 1981, 1993, 2005, 2017, 2029, 2041, 2053 yil

Bu yilda tug‘ilgan odamlarga jurʼat, dovyuraklik xos. Bular chuqur fikrlovchi va isteʼdodli shaxslardir. Mehnatsevar va o‘z ishlariga jon dillari bilan berilishadi. Qurblari yetmasa ham, har qanday majburiyatni bajarishga kirishadi. mabodo muvaffaqiyatsizlikka uchrashsa, dillari juda ham siyoh bo‘ladi. Nima o‘ylasalar, shuni ro‘y-rost gapiradilar. Bu esa, ko‘pincha, ularning haddan tashqari to‘g‘ri so‘zligidan o‘zini chetga tortuvchilar bilan to‘qnashuvga olib boradi. Savlat to‘kib yurishni yaxshi ko‘rishadi, yon-atrofdagilar eʼtibor berishi uchun did bilan kiyinadilar. Ammo, aslini olganda, ular o‘zlariga zarar yetkazishlariga qaramay, mutaassibdirlar. Odatda, o‘zlarini mutlaqo laqma, deb o‘ylashadi, ayni paytda qilayotgan ishlarining mohiyatini yaxshi bilishadi. O‘zlariga bino qo‘yishlarining sababi ham shunda. Haqiqatdan ham, ko‘pincha haq bo‘lib chiqishadi. Aql-zakovatlari tevarak-atrofdagi odamlarda ularga nisbatan qiziqish uyg‘otadi. Biroq ularning ko‘pchiligi maqtanchoqligi bilan darrov ixlosni qaytaradi. Qo‘lidan keladigan ishdan ko‘ra ko‘proq gapiradilar. Aksariyat hollarda, ishqiy dilkashliklariga nisbatan, ko‘proq yoqimli qiyofalari bilan ko‘zga tashlanishadi. Baʼzan dangasalikka moyillik bildirishadi. Lekin aslida, ularning faol bo‘lishi uchun hamma asos bor. Pul ularga o‘z-o‘zidan kelavermaydi, o‘zini taʼminlashi uchun ishlashi lozim. Agar ular qatʼiyat ko‘rsatib, o‘z dangasaliklarini yenga olsalar, mol-dunyo bilan taʼminlanishadi. Ammo ular mabodo dangasalik va orzu-xayollariga berilishni o‘zlariga ep ko‘rsalar, bu ularning xonavayron bo‘lishlariga, obro‘-eʼtiborlarini yo‘qotishlariga, boshlagan hamma ishlarini puchga chiqishiga olib keladi. Ishq-muhabbat bobida hayotlari ancha mashaqqatli kechadi, sevgan kishilarini qo‘lga olmoq va qo‘ldan chiqarmaslik uchun ko‘pdan-ko‘p kuch-g‘ayrat sarflashadi. Ular kambag‘allikdan boylikgacha, yuksak muhabbatdan tubanlikgacha bo‘lgan yo‘lni bosib o‘tishadi. Keksayganlarida baxtli yashashadi.</b>",
'parse_mode'=>"html",
  'reply_markup'=>$menu_muchal,
]);
}

if($data=="sichqon1" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>🐀Sichqon muchali — 1912, 1924, 1936, 1948, 1960, 1972, 1984, 1996, 2008, 2020, 2032, 2044 yil

Ushbu muchalda tug‘ilganlar tashqi qiyofasidan yoqimli, jozibador, sobitqadam, mehnatsevardirlar. Bir qarashda xotirjam va bosiq ko‘rinsalarda, unga ishonmaslik kerak. Chunki ular asabiyligi va tajovuzkorliklarini yashirib turishadi. Bu yilda tug‘ilganlar tejamkor, boylik yig‘ishga ixlosmand kishilardir. O‘zlari yoqtirgan odamlargagina qo‘llari ochiq. Chaqmachaqarlikni xush ko‘rishadi, fisqu-fujurdan hazar qilishmaydi, shu bois haqiqiy do‘stlaridan ko‘ra tanish-bilishlari ko‘p. Hech qachon hech kimga ishonishmaydi, g‘am-tashvishlarini tanholikda o‘zlari tortadilar. Ular kelajaklaridan tashvishlanib, keksayganda birovga qaram bo‘lmaslik uchun, tejab-tergashni hamisha orzu qilishadi. Jismoniy ishlardan ko‘ra aqliy mehnat bilan bog‘liq ishlarni bajonidil bajarishadi. Baxtga qarshi yig‘gan pullarini orqa-oldiga qaramay shu zahoti sarf qilishadi. Ular keksayganda tinch hayot kechirishadi</b>",
'parse_mode'=>"html",
  'reply_markup'=>$menu_muchal,
]);
}

if($data=="hokiz1" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>🐄Ho‘kiz (Sigir) muchali — 1913, 1925, 1937, 1949, 1961, 1973, 1985, 1997, 2009, 2021, 2033, 2045 yil

Bular sabr-toqatli kamgap, ishonchga loyiq, vazmin, imillagan, yaxshi feʼl-atvorli kishilardir. Aksar hollarda sodda qiyofada bo‘lishsada, aql-zakovat sohibi hamda chuqur mulohaza yurita olish qobiliyatiga ega shaxslardir. Odatda kamgap, biroq ilhom kelganda gapdon bo‘lib ketishadi. Ular jismoniy jihatdan baquvvat, hayotning achchiq-chuchugini totishga bardoshlidir. Turmushlarida oila katta ahamiyat kasb etadi. Bolalarini yaxshi ko‘rib, ular bilan faxrlanishadi. Biroq buyruq berishga o‘rganganliklari sababli ularga ham tez-tez qo‘pollik qilib turishadi. Ho‘kiz yilida tug‘ilganlar o‘z oilasiga baxt-saodat keltiruvchi, haqiqiy mehnatkash kishilardir. Ushbu muchal ayollari xonanishin bo‘lib, o‘z oilalari uchun juda jon kuydirishadi. Oila ravnaqi uchun uni qattiqqo‘llik bilan boshqarib borishadi. Erlarini ko‘pincha o‘z izmlariga tushirishadi. Ushbu yilda tug‘ilgan aksariyat er-xotinlar xushmuomala, sadoqatli va hissiyotli bo‘lishi mumkin. Lekin xayolparast ham bo‘lishi mumkin. Keksayganlarida mushkul ahvolga tushib qolishlari mumkin, ammo buni bartaraf eta olishsa qarilik gashtini xotirjam suraveradilar.</b>",
'parse_mode'=>"html",
  'reply_markup'=>$menu_muchal,
]);
}

if($data=="yolbars1" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>🐅Yo‘lbars muchali — 1914, 1926, 1938, 1950, 1962, 1974, 1986, 1998, 2010, 2022, 2034, 2046 yil

Bu muchalda tug‘ilganlar hissiyotga beriluvchan, jahli tez va tartib-intizomga rioya qilmaydigan kishilardir. Ular katta yoshdagilar yoki rahbarlar bilan tez-tez janjallashib turishadi, hatto o‘zlarining haq emasliklarini fahmlasalarda, baribir bahslashishga tayyordirlar. Ulardan ko‘pincha inqilobchilar, rahnamolar chiqadi. Itoat etishni yoqtirishmaydi, ammo boshqalarga aytganini qildirishadi. Shu bilan birga, ko‘pincha, yaxshi o‘ylab ko‘rmasdan qaror qabul qilishadi yoki to‘g‘ri xulosani juda kech chiqarishadi. Agar biror ishni boshlashdan oldin yaxshilab o‘ylab ko‘rish va dono maslahatlarga quloq solishni uddasidan chiqa olishsa, katta-katta muvaffaqiyatlarga erishishi mumkin. Tabiatan kurashuvchang, qo‘rs va jizzaki bo‘lib, ko‘zlagan ishlari uchun o‘zlarini qurbon qilishga ham qodir. Ulardan yaxshi lashkarboshilar yoki korxonalarning rahbarlari chiqadi. Lekin xavfli jinoyatchi ham bo‘lishi mumkin, chunki tavakkalchilik bilan qilinadigan har qanday faoliyatni yaxshi ko‘rishadi. Ular juda ham jo‘shqin va kuchli sevgi sohibidirlar. Ammo ehtirosli bo‘la turib, kamdan-kamlari ishq-muhabbat bobida baxtga erishadi. Dastlabki hayotlari osuda va halovatli o‘tadi, biroq keyinchalik kuchli va shiddatli kechinmalarni boshdan kechirishadi. Shunga qaramay, keksayguncha yashay olsalar, qolgan umrlarini tinch va xotirjamlik bilan o‘tkazishadi. Bular odatda omadli odamlardir.</b>",
'parse_mode'=>"html",
  'reply_markup'=>$menu_muchal,
]);
}

if($data=="maymun1" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>🐒Maymun muchali — 1920, 1932, 1944, 1956, 1968, 1980, 1992, 2004, 2016, 2028, 2040, 2052 yil

Bu muchalda tug‘ilganlar ko‘ngilga kelgan ishni qiluvchi, ishonchga sazovor bo‘lmagan va ters odamlardir. Biroq ular epchil, aqlli, topqir bo‘lib, eng qiyin muammolarni ham osonlik bilan hal etishadi. Ayni paytlarda ular quv va makkordir, shu bois ular bilan doim hushyor bo‘lib muomala qilish kerak. Ularning kirishimliklari va hatto har qanday xizmatga bel bog‘lab turishlari ham munofiqonadir, aslida esa o‘z manfaatini o‘ylab shunday qilishadi. Shuningdek, ular xushchaqchaq va iltifotli bo‘lib, boshqalar to‘g‘risidagi yurakni ezadigan fikr-mulohazalarini soxta xushmuomalaliklari bilan yashiradilar. Ular o‘z faoliyatlarini avj oldira olmaydigan deyarli birorta soha yo‘q. Bo‘layotgan voqealardan hamisha xabardor. Xotiralari juda ham kuchli bo‘lib, ko‘rgan yoki eshitgan narsalarining mayda-chuydasigacha unutishmaydi. Barcha ishlari betartibligi uchun ularga xotira zarur. Ular juda hovliqma bo‘lib, hamma ishni shu zahoti amalga oshirib qo‘ya qolishni xohlashadi. Arzimas to‘siq ham ularning dilini xira qilib, rejalarini buzib yuborishi mumkin. Biror ishni boshlamasdan turib, shu zahoti uning bahridan o‘tishlari mumkin, ko‘pchiligi qatʼiyatsizligi va hatto qo‘rqoqligi bilan ajralib turishadi. Ularning har qanday mushkul ahvolga tushib qolganlarida ham, unga chap berib qutilib ketishlarini munosib baholash darkor. Ular o‘z xohishlarini amalga oshiradilar. Amalparastlik qonlarida bor. Hech ikkilanmay, hatto vijdonsizlik bilan bo‘lsada, o‘z niyatlariga erishishga qodirlar. O‘z hafsalalariga qarab ish qilishsa, ko‘pincha nom chiqarishadi. Faqat ular odamlarga malol kelishi mumkin bo‘lgan mahmadonagarchiliklardan o‘zini tiyishi lozim. Garchi baʼzi qiyinchiliklar bo‘lib yursa, umuman olganda, iqtisodiy jihatdan yaxshi yashashadi. Ishq-muhabbat bobida baxtga erishishlari qiyin. Chunki ular ehtirosli bo‘lib, juda tez oshiq bo‘lib, ko‘p maʼshuqalaridan ko‘ngillari sovib, boshqasini qidirishga tushishi mumkin.</b>",
'parse_mode'=>"html",
  'reply_markup'=>$menu_muchal,
]);
}

if($data=="tongiz1" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>🐖To‘ng‘iz muchali — 1923, 1935, 1947, 1959, 1971, 1983, 1995, 2007, 2019, 2031, 2043, 2055 yil

Bu muchalda tug‘ilganlarni mardonavor feʼl-atvori, odob-nazokat, xizmatga shaylik, nozik tabiatlilik xulqlari bor. Ularga hech ikkilanmay ishonish mumkin. Ular faqat to‘g‘ri yo‘lni tanlashadi. Ular vijdonli va mard kishilardir. Boshqa kishilar bilan til topishishi qiyin. Lekin do‘stlarini hurmat qiladi. To‘ng‘iz yilida tug‘ilganlar kundalik xarajatlari uchun kerakli mablag‘ni topa olishadi. Ammo beg‘amliklari tufayli ishlari yomon tus olishi mumkin. Ular beg‘am ko‘rinsalarda, aslida irodali va o‘jardirlar. O‘ylagan niyatlariga erishish uchun bor kuchini ishga solishadi. Tabiatan baquvvatlar, ularning kuchiga hech kim bas kela olmaydi. Biroq biror qarorga kelishdan oldin uning yaxshi va yomon tomonlarini uzoq qiyoslashadi, shunday kezlarda yon-beridagi kishilar nazarida ular nima qilishni bilmayotgandek tuyulishadi. Haqiqatda esa bunday emas, ular o‘z ishini juda yaxshi bilishadi, faqat ishni murakkablashtirmaslik, gohida unga zarar yetkazmaslik uchun uzoq vaqt mulohaza yuritishadi. Ushbu yilda tug‘ilgan ayollar sovg‘a-salom qilishni, shod-xursandchilikni xush ko‘rishadi. Ular yaxshi ona va oqilona uy bekasidirlar.</b>",
'parse_mode'=>"html",
  'reply_markup'=>$menu_muchal,
]);
}

if($data=="ot1" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>🐎Ot muchali — 1918, 1930, 1942, 1954, 1966, 1978, 1990, 2002, 2014, 2026, 2038, 2050 yil

Bu muchalda tug‘ilganlar dongdor, moʻtabar, xushfeʼl va pulni tejab-tergab ishlatuvchi kishilardir. Yaxshi kiyinishadi, ommaviy yig‘inlarni yoqtirishadi. Ko‘p gapirsalar ham, aqlli va sezgirdirlar. Ko‘pincha yaxshi natijalarga erishuv-chi ajoyib sportchi bo‘lib yetishadi. Hamma sohada ishlari yurishadi, ko‘zga tashlanib turishadi, boshqalar fikrini tez uqib olishadi. Tabiatan mustaqil feʼl-atvorga ega bo‘lib, maslahatlarga quloq solishmaydi. O‘zlariga ishonishadi, qadrlarini bilishadi. Shu yilda tug‘ilgan erkaklar ayollarga befarq bo‘lishmaydi. Muhabbat onlarida hamma narsani unutishadi. Xizmat vazifalarini ado etganda, boshqa hamma sohada bor kuch va ehtiroslarini kuchga solishga harakat qilishadi. Ishq-muhabbat yo‘lida hamma narsadan voz kechishlari mumkin. Shu bois boshlab qo‘ygan ishlarida muvaffaqiyatsizlikka uchraydi, agar bularni yengsa baxtli bo‘lishi mumkin. Oila qurgach, uyda doimo diqqat markazida bo‘lishadi. Ular ko‘zdan g‘oyib bo‘lishlari bilanoq, oilaning baxt-saodati puchga chiqadi. Baʼzilari oilani yoshlikdan tashlab ketishlari mumkin. His-tuyg‘ular sohasida ularning hayoti jo‘shqindir. Keksaygan chog‘larida tinch-xotirjam kun kechirishadi.
 🕊🍀</b>",
'parse_mode'=>"html",
  'reply_markup'=>$menu_muchal,
]);
}

if($data=="ilon1" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>🐍 Ilon muchali — 1917, 1929, 1941, 1953, 1965, 1977, 1989, 2001, 2013, 2025, 2037, 2049 yil

Ushbu muchalda tug‘ilganlarda donolik va ziyraklik ato etilgan. Ular vaysaqi emas. Ko‘p va xo‘p fikr-mulohaza yuritishadi. Boshlagan ishni qatʼiyat bilan oxirigacha yetkazishadi, muvaffaqiyatsizlikni juda yomon ko‘rishadi. Tabiatan xotirjam bo‘lsalar ham, ishning ko‘zini bilib, tez xulosa chiqarishadi. Juda ham omadli kishilardir, lekin ko‘pincha ziqnalik qilishadi. Gohida xudbin va maqtanchoq bo‘lishadi. Qarz berishni yomon ko‘rishadi. Ammo xushlariga kelib qolsa, yordam berishdan bo‘yin tovlamaydigan paytlari ham bo‘lib turadi. Bo‘rttirishga moyillik ularga xos xususiyat, mabodo birovga yordam berguday bo‘lishsa, jonlarini berishga ham tayyor, ayni paytda tortinchoq bo‘lib qolishadi, natijada zarar ko‘rishi mumkin. Bunday odamlardan yordam so‘rashdan oldin o‘ylab ko‘rish kerak. Aks holda, pushaymon bo‘lasiz. Yostiqdoshlarini o‘zlari tanlashadi, rashkchi va injiqdirlar. Agar ular o‘zlarining eng yaxshi his-tuyg‘ularini oilasiga bag‘ishlay olsalar edi, umrlari g‘am-tashvishsiz o‘tar edi. Hayotlarining dastlabki davri tinch o‘tadi. Umrlarining ikkinchi yarimida esa ortiqcha sertakallufligi, ehtiroslarning kuchliligi, sarguzashtlarga ishtiyoqmandligi mushkulliklarga duchor etishi mumkin. </b>",
'parse_mode'=>"html",
  'reply_markup'=>$menu_muchal,
]);
}

if($data=="qoy1" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>🐑Qo‘y muchali — 1919, 1931, 1943, 1955, 1967, 1979, 1991, 2003, 2015, 2027,2039, 2051 yil

Ushbu yilda tug‘ilganlar nafis sanʼat sohibidirlar. Ularning qaddi-qomati kelishgan, istarasi issiq va tabiat shaydolaridir. Xulq-atvori yoqimli, gap-so‘zi, o‘zini tutishi oqilona, shunday bo‘lsada tabiatan injiq, hardamxayol bo‘lib, hamisha nimadandir zorlanib yashashadi. Odatda xudojo‘y bo‘lib, turli xayoliy va o‘ta tabiiy narsalarga qiziqishadi. Bular rahmdil va muhtojlarga yordam beruvchi yaxshi kishilardir. Ammo baham ko‘rmoqchi bo‘lgan narsalari o‘zlariga tegishli bo‘lmaydi. Ularda xususiy mol-mulkka hech qanday havas yo‘q. Hayot kechirishlari ko‘pincha omadlariga bog‘liq bo‘ladi. Javobgarlik hissi ularga begona, tashabbus ko‘rsatishni yomon ko‘rishadi. Ularda did va isteʼdod bor. Ammo rahbarlikni eplay olishmaydi. Bir paytning o‘zida texnik va artistlik mahorati qo‘shib borib olinadigan ishlarni qoyil qilib bajarishadi. Lekin hech qachon asosiy vazifani bajarishmaydi. Gaplari ko‘pincha poyma-poy bo‘lib, o‘z fikrlarini qiynalib tushuntirishadi, goh tez, goh sekin baʼzan duduqlanib gapirishadi. Hayotlari davomida ko‘plab ishq-muhabbat muammolariga duch kelishadi. Ulardan biri fojia bilan tugashi mumkin. Yetuklik davri yoshlik va keksayganlariga qaraganda yaxshi kechadi. Shuni esda tutish kerakki, moddiy jihatdan g‘am-tashvishi yo‘q, maslahatgo‘ylari bor bo‘lgan quling o‘rgilsin o‘tloqda. Qo‘yning omadi yurishadi.</b>",
'parse_mode'=>"html",
  'reply_markup'=>$menu_muchal,
]);
}

if($data=="it1" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>🐕It muchali — 1922, 1934, 1946, 1958, 1970, 1982, 1994, 2006, 2018, 2030, 2042, 2054 yil

Ushbu yilda tug‘ilgan odamlarga eng yaxshi insoniy xislatlar xos. Ular sodiq va sofdilligi, sir saqlay olishi bilan o‘zlariga nisbatan ishonch uyg‘otishadi. Bundan tashqari ular hazil-mutoyiba tuyg‘usiga ega, mayda gaplardan uzoq. Haddan tashqari o‘jar va tez-tez surbetlik darajasigacha borishadi. Ularning sovuq gaplar bilan fikr bildirishga, o‘rinli va o‘rinsiz tanqid qilishga, hamma narsadan kamchilik topishi sezilib turadi. Har qanday nohaqlik ularda norozilik uyg‘otadi va to uni bartaraf etmaguncha tinchishmaydi. Boshqalar uchun qo‘llaridan kelgan ezgu ishni qilishadi. Atrofidagi kishilar ularni munosib ravishda hurmat qilishadi. Ular faqirlikda yashaydilarmi, farovon hayot kechirishadimi, bundan qatʼiy nazar, aqlga qarab ish tutadilar. Moddiy jihatdan to‘kin yashamasalar ham qanoatlidirlar. Biroq ularga pul zarur bo‘lib qolsa, uni osongina topisha oladi. Odatda, ulardan ajoyib rahbarlar va faol jamoat arboblari yetishib chiqadi. Ular ko‘pincha gapga no‘noq, baʼzan o‘z fikr-mulohazalarini qiynalib bayon etishadi. Lekin aqllari raso, ziyraklik bilan gapga quloq solib turadilar. Sevgi-muhabbat bobida pok va farosatlidir. Ularni adolat uchun kurashda katta sarguzasht va qizg‘in olishuvlar kutadi.</b>",
'parse_mode'=>"html",
  'reply_markup'=>$menu_muchal,
]);
}

if($data=="baliq1" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>🐠Baliq muchali — 1916, 1928, 1940, 1952, 1964, 1976, 1988, 2000, 2012, 2024, 2036, 2048 yil

Kimda-kim ushbu yilda tug‘ilgan bo‘lsa, juda yaxshi sihat-salomatlikka ega bo‘lib, serg‘ayrat va beg‘ubordir. Pastkashlik, tilyog‘lamalik va g‘iybat ularga begona. Ular ishonuvchan va rostgo‘ylar. Ko‘pincha yolg‘on-yashiq gaplar tufayli o‘z tinchligini yo‘qotadi. Barkamollikka intilish ularni o‘ziga ham, boshqalarga ham talabchan qilib qo‘yadi. Ular ko‘p narsani talab qilishadi, lekin talablaridan ko‘ra ko‘proq ishni o‘zlari amalga oshirishadi. Vijdonli, taʼsirchan va dovyurak kishilar bo‘lib, ularga bemalol ishonish mumkin. Samimiy kishi bo‘lib, odatda bildirgan fikr mulohazalari hamisha asosli bo‘ladi. Soddalarcha ishonuvchanliklari tufayli, ularni hamisha aldash mumkin. Shu bilan birga, ular serzarda bo‘lib, baʼzan tillariga erk berib yuborishadi. Biroq ularni fikr-mulohazasi bilan hisoblashish kerak, chunki yaxshi maslahat berishadi. Qiziqib, darrov ishga berilib ketishadi. Isteʼdodli, o‘qimishli va irodali kishilardir. Butun umr hech narsadan zoriqishmaydi, har qanaqangi ishda ham muvaffaqiyat qozonishlari mumkin. Qaysi kasbni tanlashmasin, doimo g‘alaba qozonishadi. Ular ko‘pincha, hamma uchun sevimlidirlar, biroq o‘zlari boshqalarni kamdan-kam hollardagina yoqtirishadi. Hech qachon muhabbat umidsizligi yoki dog‘u-alam ularning boshidan kechmaydi. Ammo o‘zlari muhabbat mojarosiga sababchi bo‘lishi mumkin. Bu muchalda tug‘ilganlar kamdan-kam hollardagina yoshligida oila qurishadi, baʼzilari hatto umr bo‘yi tanho yashashadi, biroq bu ular ko‘nglini cho‘ktirmaydi, aksincha, yolg‘iz yashaganidan ko‘proq baxtiyor sezishadi. Qarz olishni va uzundan-uzun gapirishni yoqtirmaydi. Rahmdillikka moyil bo‘lib baʼzan qisqa muddatga bo‘lsada, bundan boshqalarning foydalanib qo‘yishga yo‘l qo‘yishadi. Ularni ko‘pchiligining muammosi og‘ir, jinsiy qoniqmaslikdan qiynalib yurishadi. Shoirtabiat jo‘shqinliklari tufayli butun umr ko‘plab muammolarga sababchi bo‘lishadi. Biroq keksayganida baxt-saodatga va barcha istaklarini amalga oshirishga erishadi.</b>",
'parse_mode'=>"html",
  'reply_markup'=>$menu_muchal,
]);
}

if($data=="quyon1" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>🐇Quyon muchali — 1915, 1927, 1939, 1951, 1963, 1975, 1987, 1999, 2011, 2023, 2035, 2047 yil

Ushbu yilda tavallud topganlar o‘ziga xos xislatlarga ega bo‘lib, qobiliyatli, izzattalab, kamtarin, bosiq va saxovatli kishilardir. Benuqson didlari bilan ajralib turadilar, hammaning tahsiniga va ishonchiga sazovor bo‘ladilar. Biroq jiddiy kamchiligi yengiltaklik bo‘lib, hatto eng yaxshi xislatlari ham yuzakidir. Bundan tashqari, g‘iybat qilishni, gap tashishni yaxshi ko‘rishadi, lekin buni kishi bilmas holda, xushmuomalalik va ehtiyotlik bilan amalga oshirishadi. Odatda, vazmin va tepsa-tebranmas bo‘lganligidan, ular tinchini buzish qiyin. Ularda haqiqiy hissiyotdan ko‘ra, tantiqlik kuchli. Arzimas bahona bilan yig‘lashlari mumkin, lekin shu zahoti ovunib qolishadi. Odatda, ularning hammasi mutaassib bo‘lib, hayot tarzlariga putur yetkazadigan, uni qiyinlashtiradigan har qanday yangilikka toqatlari yo‘q. Eng avval badastir xavf-xatarsiz yashashga intiladi. Oldindan yaxshi va yomon tomonlarini jamlab ko‘rmaguncha, hech bir ishga qo‘l urishmaydi. Ajoyib ishchanlik qobiliyatiga ega kishilardir. Garchi, baʼzan o‘taketgan rasmiyatchi bo‘lishsada, halol va o‘z so‘zlarining ustidan chiqishadi. Iqtisodiy jihatdan hamisha omadlari yurishadi, o‘ylagan ishlarini amalga oshirishda epchillik ko‘rsatishadi. Ulardan ajoyib ishbilarmon kishilar yetishib chiqadi. Hayotlari tahlika ostida qolmasa, isteʼdodli huquqshunos yoki diplomat ham bo‘lishlari mumkin. Bu muchalda tug‘ilgan ayollar did, mehmondo‘stlik va yaxshi vakillik talab qilinadigan har qanday sohada o‘zini ko‘rsatishi mumkin. Umuman, ushbu yilda tavallud topganlar o‘zlari yoqtirgan odamlarga nisbatan juda xushmuomala va xizmatiga shaydirlar, lekin do‘stlar manfaatiga xizmat qilaman deb, eng yaqin kishilaridan judo bo‘lishlari oson. Agar ular favqulodda hodisalarga, fojiali voqealarga, yengib o‘tib bo‘lmas to‘siqlarga duch kelishmasa, butun umr osoyishta yashashadi.</b>",
'parse_mode'=>"html",
  'reply_markup'=>$menu_muchal,
]);
}

if($text=="✅️ Seen / Sms" and get_ok($cid)==1){
	bot('sendsticker',[
 'chat_id'=>$chat_id,
 'sticker'=>"https://t.me/botchi_botkanal/1123",
 ]);
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>O'zingizga kerak bo'lgan xizmatni tanlang!</b>

⚠️Eslatib o'tamiz no'mer olish avto emas!",
'parse_mode'=>'html',
  'reply_markup'=>$seen_sms,
]);
}

//sms inlayn keyboardlar
//sms inlayn no1

if($data=="sms_oldin" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>🚀 Nomer olish uchun davlatlar ro'yxati:</b>",
'parse_mode'=>"html",
'reply_markup'=>$servis_2,
]);
}

if($data=="sms_orqa" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>🚀 Nomer olish uchun davlatlar ro'yxati:</b>",
'parse_mode'=>"html",
'reply_markup'=>$servis,
]);
}


if($text=="⛅ Ob-Havo °C" and get_ok($cid)==1){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>Viloyatni tanlang </b>",
'parse_mode'=>'html',
  'reply_markup'=>$ob_viloyat,
]);
}


if($text=="♻️ortga"){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>♻  Menuga qaytdingiz!  </b>",
'parse_mode'=>'html',
  'reply_markup'=>$boshm,
]);
}

//instagram 

if($data=="insta_tar" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>Instagram bo'limlaridan birini tanlang!</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"👤 Obunachi",'callback_data'=>"insta_obuna"],],
[['text'=>"📽 Video ko'rish",'callback_data'=>"insta_vid"],],
[['text'=>"📖 Istoriya ko'rish",'callback_data'=>"tamir"],],
[['text'=>"🚀 Repost (ulashish)",'callback_data'=>"tamir"],],
[['text'=>"🔴 LIVE (Jonli efir)",'callback_data'=>"tamir"],],
[['text'=>"❤ Like",'callback_data'=>"tamir"],],
[['text'=>"⬅️ Orqaga",'callback_data'=>"tarmoq_in"],],
]
]),
]);
}

//obunachi instagram

if($data=="insta_obuna" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>Ta'riflardan birini tanlang!
Narxlar 1000 tasi uchun berilgan</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"👤 Obunachi - 1 532.25 so'm",'callback_data'=>"tamir"],],
[['text'=>"👤 Obunachi (MIX + BOT) - 2 043.00 so'm",'callback_data'=>"tamir"],],
[['text'=>"👤 Obunachi (REAL)⭐️ - 2 894.25 so'm",'callback_data'=>"tamir"],],
[['text'=>"👤 Obunachi (♻️R60) - 4 256.25 so'm",'callback_data'=>"tamir"],],
[['text'=>"👤 Obunachi MIX (♻️AR90) - 4 426.50 so'm",'callback_data'=>"tamir"],],
[['text'=>"👤 Obunachi MIX (♻️AR30)⭐️ - 5 788.50 so'm",'callback_data'=>"tamir"],],
[['text'=>"👤 Obunachi (PREMIUM)(♻️R90) - 5 788.50 so'm",'callback_data'=>"tamir"],],
[['text'=>"👤 Obunachi REAL (♻️AR60) - 7 491.00 so'm",'callback_data'=>"tamir"],],
[['text'=>"👤 Obunachi (REAL-VIP)(♻️R365)🔥 - 7 491.00 so'm",'callback_data'=>"tamir"],],
[['text'=>"👤 Obunachi (Bezminus) - 10 215.00 so'm",'callback_data'=>"tamir"],],
[['text'=>"🇺🇿 Obunachi (O'zbek)⭐️ - 177 400.50 so'm",'callback_data'=>"tamir"],],
[['text'=>"⬅️ Orqaga",'callback_data'=>"insta_tar"],],
]
]),
]);
}

//instagram vidio

if($data=="insta_vid" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>Ta'riflardan birini tanlang!
Narxlar 1000 tasi uchun berilgan</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📽 Video ko'rish - 817.20 so'm",'callback_data'=>"tamir"],],
[['text'=>"📽 Video ko'rish + RELS + IGTV - 885.30 so'm",'callback_data'=>"tamir"],],
[['text'=>"📽 Video ko'rish + RELS + IGTV⚡️ - 1 123.50 so'm",'callback_data'=>"tamir"],],
[['text'=>"⬅️ Orqaga",'callback_data'=>"insta_tar"],],
]
]),
]);
}


if($data=="tarmoq_in" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>Kerakli tarmoqni tanlang ♻️</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🟣 Instagram",'callback_data'=>"insta_tar"],['text'=>"🔵 Telegram",'callback_data'=>"teleg_tar"],],
[['text'=>"⚫️ Tik-Tok",'callback_data'=>"tik_tar"],['text'=>"🔴 Youtube",'callback_data'=>"you_tar"]],
]
]),
]);
}

if($data=="tamir" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>⚠️ Bu bo'limlar tamirda</b>",
'parse_mode'=>"html",
]);
}


$url = 'https://daryo.uz/';
$rss = simplexml_load_file($url);
foreach ($rss->channel->item as $item) {
    $line = $item->title;
    break;
}  
if($text=="Yn"){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>🆕️  $line  </b>",
'parse_mode'=>'html',
  'reply_markup'=>$boshm,
]);
}


if($text=="⛅ Andijon" and get_ok($cid)==1){
	  $soat = date('H:i', strtotime('2 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/andijan/andijon/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>⛅ Andijonda Havo Harorati: $obhavo °C</b>

♻️Krak bo'lgan tumanni tanlang!",
'parse_mode'=>'html',
'reply_markup'=>$tuman_a,
]);
}

if($data=="asaka_tu" and get_ok($callcid)==1){
	  $soat = date('H:i', strtotime('2 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/andijan/asaka/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>⛅ Andijon Asaka tumanida Havo Harorati: $obhavo °C</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"andijon_tum"],['text'=>"📞 Admin ",'url'=>"https://t.me/Raul_Ake"],],
]
]),
]);
}

if($data=="iz_tu" and get_ok($callcid)==1){
	  $soat = date('H:i', strtotime('2 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/andijan/izbaskan/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>⛅ Andijon viloyat Izboskan tumanida Havo Harorati: $obhavo °C</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"andijon_tum"],['text'=>"📞 Admin ",'url'=>"https://t.me/Raul_Ake"],],
]
]),
]);
}

if($data=="ma_tu" and get_ok($callcid)==1){
	  $soat = date('H:i', strtotime('2 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/andijan/marhamat/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>⛅ Andijon viloyati Marhamat tumanida Havo Harorati: $obhavo °C</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"andijon_tum"],['text'=>"📞 Admin ",'url'=>"https://t.me/Raul_Ake"],],
]
]),
]);
}

if($data=="ol_tu" and get_ok($callcid)==1){
	  $soat = date('H:i', strtotime('2 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/andijan/oltinkul/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>⛅ Andijon viloyat Oltinko'l tumanida Havo Harorati: $obhavo °C</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔙 Orqaga",'callback_data'=>"andijon_tum"],['text'=>"📞 Admin ",'url'=>"https://t.me/Raul_Ake"],],
]
]),
]);
}

if($data=="andijon_tum" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>♻️Krak bo'lgan tumanni tanlang!</b>",
'parse_mode'=>"html",
'reply_markup'=>$tuman_a,
]);
}

if($text=="⛅ Buxoro" and get_ok($cid)==1){
	  $soat = date('H:i', strtotime('2 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/bukhara-province/bukhara/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>⛅ Buxoroda Havo Harorati: $obhavo °C</b>",
'parse_mode'=>'html',
  'reply_markup'=>$boshm,
]);
}

if($text=="⛅ Fargona" and get_ok($cid)==1){
	  $soat = date('H:i', strtotime('2 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/fergana/fergana/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>⛅ Farg'onada Havo Harorati: $obhavo °C</b>",
'parse_mode'=>'html',
  'reply_markup'=>$boshm,
]);
}

if($text=="⛅ Jizzax" and get_ok($cid)==1){
	  $soat = date('H:i', strtotime('2 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/jizzakh-province/jizzax/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>⛅ Jizzaxda Havo Harorati: $obhavo °C</b>",
'parse_mode'=>'html',
  'reply_markup'=>$boshm,
]);
}

if($text=="⛅ Xorazm" and get_ok($cid)==1){
	  $soat = date('H:i', strtotime('2 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/karakalpakstan/xorazm/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>⛅ Xorazmda Havo Harorati: $obhavo °C</b>",
'parse_mode'=>'html',
  'reply_markup'=>$boshm,
]);
}

if($text=="⛅ Namangan" and get_ok($cid)==1){
	  $soat = date('H:i', strtotime('2 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/namangan-province/namangan/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>⛅ Namanganda Havo Harorati: $obhavo °C</b>",
'parse_mode'=>'html',
  'reply_markup'=>$boshm,
]);
}

if($text=="⛅ Navoiy" and get_ok($cid)==1){
	  $soat = date('H:i', strtotime('2 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/navoiy-province/navoiy/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>⛅ Navoiyda Havo Harorati: $obhavo °C</b>",
'parse_mode'=>'html',
  'reply_markup'=>$boshm,
]);
}

if($text=="⛅ Qashqadaryo" and get_ok($cid)==1){
	  $soat = date('H:i', strtotime('2 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/qashqadaryo-province/qashqadaryo/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>⛅ Qashqadaryoda Havo Harorati: $obhavo °C</b>",
'parse_mode'=>'html',
  'reply_markup'=>$boshm,
]);
}

if($text=="⛅ Toshkent" and get_ok($cid)==1){
	  $soat = date('H:i', strtotime('2 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/toshkent-shahri/tashkent/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>⛅ Toshkentda Havo Harorati: $obhavo °C</b>",
'parse_mode'=>'html',
  'reply_markup'=>$boshm,
]);
}

if($text=="⛅ Samarqand" and get_ok($cid)==1){
	  $soat = date('H:i', strtotime('2 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/samarqand-viloyati/samarqand/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>⛅ Samarqandda Havo Harorati: $obhavo °C</b>",
'parse_mode'=>'html',
  'reply_markup'=>$boshm,
]);
}

if($text=="⛅ Sirdaryo" and get_ok($cid)==1){
	  $soat = date('H:i', strtotime('2 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/sirdaryo/sirdaryo/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>⛅ Sirdaryoda Havo Harorati: $obhavo °C</b>",
'parse_mode'=>'html',
  'reply_markup'=>$boshm,
]);
}

if($text=="⛅ Surxandaryo" and get_ok($cid)==1){
	  $soat = date('H:i', strtotime('2 hour'));
$kun = date ('d.m.Y', strtotime('0 hour'));
$kun3 = date('N',strtotime('0 hour')); 
$hafta="1Dushanba1 2Seshanba2 3Chorshanba3 4Payshanba4 5Juma5 6Shanba6 7Yakshanba7"; 
$ex=explode("$kun3",$hafta); 
$hafta1="$ex[1]"; 
$anb8 = file_get_contents('http://obhavo.uz/'); $ex1=explode("\n",$anb8);
$obh = file_get_contents('https://fa.weather.town/uz/forecast/uzbekistan/surxondaryo-viloyati/degi-surkh/');
$ex = explode('title="Havo harorati"',$obh);
$exi = explode('right-container',$ex[1]);
$ubk = str_replace($exi[1],' ',$ex[1]);
$ubk1 = str_replace('dir="ltr">',' ',$ubk);
$ubk2 = str_replace('<div class="informer-main-page__container fleft right-container',' ',$ubk1);
$ubk3 = str_replace('&deg;C</div>',' ',$ubk2);
$ubk4 = str_replace('</div>',' ',$ubk3);
$obhavo = trim("$ubk4");
$gr2=str_replace('<span>',' ',$ex1[75]);  $gr2=str_replace('</span>',' ',$gr2); $gr2= trim($gr2);
$gr1=str_replace('<span><strong>',' ',$ex1[74]);  $gr1=str_replace('</strong></span>',' ',$gr1); $gr1= trim($gr1);
$havo1=str_replace('<div class="current-forecast-desc">',' ',$ex1[78]);  $havo1=str_replace('</div>',' ',$havo1); $havo1 = trim($havo1);
$kungr=str_replace('<p class="forecast">',' ',$ex1[105]);  $kungr=str_replace('</p>',' ',$kungr);$oqgr=str_replace('<p class="forecast">',' ',$ex1[110]);  $oqgr=str_replace('</p>',' ',$oqgr);
 $tongr=str_replace('<p class="forecast">',' ',$ex1[100]);  $tongr=str_replace('</p>',' ',$tongr);
 $bugun=str_replace('<div class="current-day">',' ',$ex1[68]);  $bugun=str_replace('</div>',' ',$bugun); $bugun = trim($bugun); $tongr = trim($tongr); $oqgr = trim($oqgr); $kungr = trim($kungr);
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>⛅ Surxandaryoda Havo Harorati: $obhavo °C</b>",
'parse_mode'=>'html',
  'reply_markup'=>$boshm,
]);
}

if($text=="✅Bu Qiziq" and get_ok($cid)==1){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>♻ Qiziqarli menyuga xush kelibsiz </b>",
'parse_mode'=>'html',
  'reply_markup'=>$qz,
]);
}/////*Ushbu kod Abdumutalibov Raul [@Raul_Ake] tomonidan yozildi iltimos manba bilan oling! *////



	if($text=="🤖 Bot yasash🛠" and get_ok($cid)==1){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b> 🤖 Huddi shunday bot ochish uchun
😁 @Raul_Ake Yozing 
💰 Botni oylik narxi narxi: 25.000 so'm
💡 Qo'shib beriladi hosting
⚠️ Eslatma bot kodi berilmaydi
♻️ To'lov usullari: Click, Paynet, Kartaga</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⭕️ Admin 📛",'url'=>"https://t.me/Raul_Ake"]],
           ]
        ])
]);
}

if($text=="🇺🇿Dasturchi" and get_ok($cid)==1){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>@$Bot_Name - 🇺🇿 Dasturchisi Raul Ake✅
🎁Sizga xam xoxlagandaqa bot yaratib beramiz:!
😊Dasturchi  bilan bog'laning! 
Sizham o'z botingizni quring @Raul_Ake</b>",
'parse_mode'=>'html',
  'reply_markup'=>$raul_xabar,
]);
}

if($text=="🌎Dunyo soatlari" and get_ok($cid)==1){
bot('sendMessage',[
'message_id'=>$mid,
'chat_id'=>$cid,
'text'=>"*
🇺🇿 O'zbekiston: $timedub
➖➖➖➖➖➖➖➖
🇺🇸 AQSH: $timeusa
➖➖➖➖➖➖➖➖
🇧🇷 Braziliya: $timebra
➖➖➖➖➖➖➖➖
🇵🇹 Portugaliya: $timepor
➖➖➖➖➖➖➖➖
🇸🇦 Saudiya Arabistoni: $timearb
➖➖➖➖➖➖➖➖
🇪🇸 Ispaniya: $timeisp
➖➖➖➖➖➖➖➖
🇦🇪 Dubay: $timedub
➖➖➖➖➖➖➖➖
🇯🇵 Yaponiya: $timeyap
➖➖➖➖➖➖➖➖
🇷🇺 Rossiya: $timerus
➖➖➖➖➖➖➖➖
🇩🇪 Germaniya: $timeger

By - @$Bot_Name *",
'parse_mode'=>'markdown',
]);
}


$url = 'https://daryo.uz/feed/';
$rss = simplexml_load_file($url);
foreach ($rss->channel->item as $item) {
$line = $item->title;
 $link = $item->link;
break;
}
if($text=="😎 ⚔️ Bot ochilgan vaqt" and get_ok($cid)==1){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b> @SUPER_UZ_ROBOT 
🌍2022 - yil ??6 - sentabr kuni soat ⏰23:00  da 📱Raul Ake tomonidan yaratildi!
🌏Hozir ⏳soat $timedub</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshm,
]);
}

if($text=="📹 Video qoʻllanma" and get_ok($cid)==1){
bot('sendvideo',[
'chat_id'=>$cid,
'video'=>"https://t.me/Botlar_zakas_EA7/1034", ///ushbu ssilkani oʻzgaryirsez bot video si ishlamay qoladi @EA7_CR7_777 manbani olmangggg! E.A.7
'caption'=>"🤖 @Chrome_Google_bot ni ishlatish videosi

🧑‍💻 Administrator Raul Ake

🌐 Telegram ssilka @Raul_Ake

🔊 Kanalimiz @superuzbotrasmiy


⌚ Hozirgi aniq soat $timedub", //Raul Ake (bu nomni oʻzgartirsez bot ishlamey qoladi @Raul_Ake
'parse_mode'=>'html',
'reply_markup'=>$boshm,
]);
}

if($text=="🗞Futbol" and get_ok($cid)==1){
$url = "https://m.stadion.uz/news/rss";
$rss = simplexml_load_file($url);
foreach ($rss->channel->item as $item) {
$Raul_10 = $item->title;
$Ake = $item->link;
}  
bot ('sendmessage', [
'chat_id'=> $cid,
'text'=>"🔔Eng so‘ngi 📰futbol yangiliklari

🆕️[$Raul_10]($Ake)

📍Xabarni o'qish uchun pastdagi tugmani bosing!",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
            'inline_keyboard'=>[
[['text'=>"🔍Xabarni o'qish ", 'url'=>"$Ake"]],
[['text'=>"● Admin ", 'url'=>"https://t.me/Raul_Ake"]],
]
])
]);
}


$qr_Raul = file_get_contents("toop/$cid/qrcod.txt");
if($text=="⬛QR-Code" and get_ok($cid)==1){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"🥀<b>Menga biror so'z yoki matn jonating

(Menga soz yoki matn yozing men Qr-Code Photo shaklda yetkazaman❗️)</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>false,
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"❎Orqaga"]],

]
])
]);
file_put_contents("toop/$cid/qrcod.txt", 'qr');
}
elseif($qr_Raul == "qr"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"
 ☇<b>🔍</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'🔍'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'Loading!.'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'Loading!..'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'Loading!...'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'Loading!....'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'✅'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'□□□□□ 0%'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■□□□□ 20%'
 ]);/////*Ushbu kod Abdumutalibov Raul [@Raul_Ake] tomonidan yozildi iltimos manba bilan oling! *////
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■■□□□ 40%'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■■■□□ 60%'
]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■■■■□ 80%'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■■■■■ 100%'
 ]); 
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'📣Qr-code tayyor'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
    ]);
 sleep(0.1);
bot('sendPhoto',[
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'photo'=>"http://api.qrserver.com/v1/create-qr-code/?data=$text",
'caption'=>" <b>Bizning Botdan foydalanganingiz uchun minnatdormiz!</b>
<i>
⬛QR-Code tayyor !!!

☞ Siz yozgan soz: $text

❤️ Tayorlovchi : @$Bot_Name 

 </i>",
'parse_mode'=>'HTML',
'reply_markup'=>json_encode([
'resize_keyboard'=>false,
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"❎Orqaga"]],
]/////*Ushbu kod Abdumutalibov Raul [@Raul_Ake] tomonidan yozildi iltimos manba bilan oling!*////
])
]);
        $getssss = file_get_contents("top/qr.txt");
        $getssss += 1;
        file_put_contents("top/qr.txt", $getssss);
unlink("toop/$cid/qrcod.txt");
exit();
}
/////https://yandex.uz/video/touch/search/?text=Bahor//////

$ha_Raul = file_get_contents("toop/$cid/hayoti.txt");
if($text=="🔍Hayoti" and get_ok($cid)==1){
file_put_contents("toop/$cid/hayoti.txt", 'ha');
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"🥀<b>Menga Mashhur odam ismi familyasini yozing!

(Menga Ismi yoki familyasini yozing men Global qidiruvdan foydalanman❗️)

❎Eslatma -> Admin akamiz Egamberganov Akmalbek ( @EA7_CR7_777_7 )
😌Bot ochmoqchi boʻlsangiz 👆👆👆</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>false,
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"❎Orqaga"]],
]
])
]);
}
elseif($ha_Raul == "ha"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"
 ☇<b>🔍</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'🔍'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'Loading!.'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'Loading!..'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'Loading!...'
 ]);/////*Ushbu kod Abdumutalibov Raul [@Raul_Ake] tomonidan yozildi iltimos manba bilan oling! *////
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'Loading!....'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'✅'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'□□□□□ 0%'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■□□□□ 20%'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■■□□□ 40%'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■■■□□ 60%'
]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■■■■□ 80%'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■■■■■ 100%'
 ]); 
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'📣Malumot  topildi!'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.1);
bot('sendMessage',[
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>" <b>Bizning Botdan foydalanganingiz uchun minnatdormiz!</b>
<i>☞ Siz yozgan Mashhur odam: $text

❤️ Tayorlovchi : @$Bot_Name 

$text Haqida malumot olish uchun pastdagi tugmani bosing!
 </i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
            'inline_keyboard'=>[
[['text'=>"$text haqida❗", 'url'=>"https://newssearch.yandex.uz/news/search?text=$text"]],
[['text'=>"● Admin ", 'url'=>"https://t.me/Raul_Ake"]],
]
])
]);
        $getssss = file_get_contents("top/hayoti.txt");
        $getssss += 1;
        file_put_contents("top/hayoti.txt", $getssss);
unlink("toop/$cid/hayoti.txt");
exit();
}

$rs_Raul = file_get_contents("toop/$cid/rasm.txt");
if($text=="🔍Rasm topish" and get_ok($cid)==1){
file_put_contents("toop/$cid/rasm.txt", 'ra');
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"🥀<b>Menga biror so'z yoki matn jonating

(Menga soz yoki matn yozing men Global qidiruvdan foydalanman❗️)
</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>false,
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"❎Orqaga"]],
]
])
]);
}
elseif($rs_Raul == "ra"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"
 ☇<b>🔍</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.3);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'🔍'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'Loading!.'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'Loading!..'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'Loading!...'
 ]);/////*Ushbu kod Abdumutalibov Raul [@Raul_Ake] tomonidan yozildi iltimos manba bilan oling! *////
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'Loading!....'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'✅'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'□□□□□ 0%'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■□□□□ 20%'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■■□□□ 40%'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■■■□□ 60%'
]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■■■■□ 80%'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■■■■■ 100%'
 ]); 
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'📣Rasm topildi!'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.1);
bot('sendPhoto',[
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'photo'=>"https://yandex.uz/images/touch/search/?text=$text",
'caption'=>" <b>Bizning Botdan foydalanganingiz uchun minnatdormiz!</b>
<i>☞ Siz yozgan so'z: $text

❤️ Tayorlovchi : @$Bot_Name 

 </i>",
'parse_mode'=>'HTML',
'reply_markup'=>json_encode([
'resize_keyboard'=>false,
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"❎Orqaga"]],
]
])
]);
        $getssss = file_get_contents("top/rasm.txt");
        $getssss += 1;
        file_put_contents("top/rasm.txt", $getssss);
unlink("toop/$cid/rasm.txt");
exit();
}

$mq_Raul = file_get_contents("toop/$cid/maqola.txt");
if($text=="🔍Maqola qidirish" and get_ok($cid)==1){
file_put_contents("toop/$cid/maqola.txt", 'ma');
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"🥀<b>Menga biror so'z yoki matn jonating

(Menga soz yoki matn yozing men Global qidiruvdan foydalanman❗️)

</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'resize_keyboard'=>false,
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"❎Orqaga"]],
]
])
]);
}
elseif($mq_Raul == "ma"){
bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"
 <b>🔍</b>",
 'parse_mode'=>"HTML"
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'text'=>'🔍'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid +1,
 'text'=>'Loading!.'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'Loading!..'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'Loading!...'
 ]);/////* Ushbu kod Abdumutalibov Raul [@Raul_Ake] tomonidan yozildi iltimos manba bilan oling! *////
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'Loading!....'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'✅'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'□□□□□ 0%'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■□□□□ 20%'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■■□□□ 40%'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■■■□□ 60%'
]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■■■■□ 80%'
 ]);
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'■■■■■ 100%'
 ]); 
 sleep(0.1);
bot('editMessageText',[
 'chat_id'=>$cid,
 'message_id'=>$mid + 1,
 'text'=>'📣Maqola topildi!'
 ]); 
  bot('deletemessage',[
    'chat_id'=>$cid,
    'message_id'=>$mid + 1,
  ]);
 sleep(0.1);
bot('sendMessage',[
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>" <b>🔍Maqola muofaqyatli topldi! !</b>

<i>☞ Siz qidirgan maqola: $text

❤️ Tayorlovchi : @$Bot_Name 

📝Maqolani o'qish uchun pastagi tugmani bosing!!

 </i>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
            'inline_keyboard'=>[
[['text'=>"$text Maqolasini  o'qish ! ", 'url'=>"https://yandex.uz/search/touch/?tasix=1&text=$text"]],
[['text'=>"● Admin ", 'url'=>"https://t.me/$Raul_Ake"]],
]
])
]);
        $getssss = file_get_contents("top/maqola.txt");
        $getssss += 1;
        file_put_contents("top/maqola.txt", $getssss);
unlink("toop/$cid/maqola.txt");
exit();
}

///panel boshlandi


$Update_oFf = json_decode(file_get_contents('php://input'));
$admin = "1838325935";
$message = $Update_oFf->message;
$mid = $message->message_id;
$cid = $message->chat->id;
$type = $message->chat->type;
$tx = $message->text;
$text= $message->text;
$ism = file_get_contents("firdavs_officall/$cid.ism");
$sguruhlar = file_get_contents("Stat/sguruh.dat");
$guruhlar = file_get_contents("Stat/guruh.dat");
$kanallar = file_get_contents("Stat/kanallar.dat");
$step = file_get_contents("Bot/$cid.step");
$step2 = file_get_contents("Bot/2.step");
$step3 = file_get_contents("Bot/3.step");
$step1 = file_get_contents("Bot/$chat_id2.step");
$rasm1 = file_get_contents("top/rasm.txt");
$maqola1 = file_get_contents("top/maqola.txt");
$hayoti1 = file_get_contents("top/hayoti.txt");
$qr1 = file_get_contents("top/qr.txt");
$name = $message->chat->first_name;
$user = $message->from->username;
$soat = date('H•i', strtotime('2 hour'));
mkdir("Bot");
mkdir("Stat");
mkdir("firdavs_officall");

$adminpanel = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"📋 Valyuta o'zgartirish"]],
[['text'=>"📋 Xabar yuborish"],['text'=>"📡 Kanal boshqaruvi"]],
[['text'=>"📊 Statistika"],['text'=>"📂Bot kodi"]],
[['text'=>"♻️ortga"]],
]
]);



//adokez RAULBEK
// Iltimos manba bilan oling!
//@Raul_Ake
$RAUL_OKEN = "1838325935"; //Admin id raqami yoziladi
if($text == "/panel"){
/* Bu funksiya Raulbek tomonidan yozildi !
iltimos manba bilan oling! */
if($cid == $RAUL_OKEN){
bot('sendMessage', [
'chat_id'=>$RAUL_OKEN,
'text'=>"
👨🏻‍💻Admin panelga xush kelibsiz xo'jayin!!",
'reply_markup'=>$adminpanel,
]);
}else{
bot("sendmessage",[
'chat_id'=>$cid,
'text'=> "
*🤪😂 Bu funksiyani Faqat men @Raul_Ake ishlata olaman.*",
'parse_mode'=>'Markdown',
]);
}
}

$lichka = file_get_contents("Stat/lichka.dat");
if($type=="private"){
if(stripos($lichka,"$cid") !==false){
}else{
file_put_contents("Stat/lichka.dat","$lichka\n$cid");
}
}

$sguruhlar = file_get_contents("Stat/sguruh.dat");
if($type=="group"){
if(stripos($sguruhlar,"$cid") !==false){
}else{
file_put_contents("Stat/sguruh.dat","$sguruhlar\n$cid");
}
}

$guruhlar = file_get_contents("Stat/guruh.dat");
if($type=="supergroup"){
if(stripos($guruhlar,"$cid") !==false){
}else{
file_put_contents("Stat/guruh.dat","$guruhlar\n$cid");
}
}

$kanallar = file_get_contents("Stat/kanallar.dat");
if($type=="channel"){
if(stripos($kanallar,"$cid") !==false){
}else{
file_put_contents("Stat/kanallar.dat","$kanallar\n$cid");
}
}

if($tx=="📂Bot kodi"){
if($cid==$admin){
bot('sendDocument',[
'chat_id'=>$admin,
'document'=>new CURLfile(__FILE__),
'caption'=>"@$bot_name -ning PHP kodi",
]);
}
}

if($text=="📊 Statistika" and get_ok($cid)==1){
$lich = substr_count($lichka,"\n");
$gr = substr_count($guruhlar,"\n");
$sgr = substr_count($sguruhlar,"\n");
$umumiy = $lich + $gr + $sgr;
bot('sendphoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/superuzbotrasmiy/3",
'caption'=>"*📊 ┌ Robot Statistikasi*

*🟦 ├ A'zolar Soni: ".substr_count($userlar,"\n")." ta*

*🟨 ├ Bot topib bergan rasmlar Soni: $rasm1 ta*

*🟨 ├ Bot topib bergan maqolalar Soni: $maqola1 ta*

*🟨 ├ Bot topib bergan hayoti Soni: $hayoti1 ta*

*🟩 └ Bot tayorlab bergan qr cod Soni: $qr1 ta*

*⏰$soat*",
'parse_mode'=>'markdown',
'reply_markup'=>$boshm,
]);
}

if($tx=="📤A'zolarga Xabar Yuborish📤" and $cid==$admin){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"Xabaringizni Yozing.Men Uni Forward Qilib Hamma a'zolarga yuboraman!!
Bekor qilish uchun /cancel buyrugidan foydalaning",
]);
file_put_contents("Bot/$cid.step","forward");
}

if($step=="forward" and $cid==$admin){
  if($text=="/cancel"){
  file_put_contents("Bot/$cid.step","");
}else{
$userlar = explode("\n",$lichka);
foreach($userlar as $users){
$xabarok=bot('ForwardMessage',[
'chat_id'=>$users,
'from_chat_id'=>$cid,
'message_id'=>$mid,
]);
}
}
}
if($xabarok){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"Xabar hamma bot a'zolariga yetkazildi",
]);
file_put_contents("Bot/$cid.step","");
}

if($tx=="📤Super Guruhlarga Xabar📤" and $cid==$admin){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"Xabaringizni Yozing.Men Uni Forward Qilib Hamma guruhlarga yuboraman!!
Bekor qilish uchun /cancel buyrugidan foydalaning",
]);
file_put_contents("Bot/$cid.step","forwardg");
}

if($step=="forwardg" and $cid==$admin){
  if($text=="/cancel"){
  file_put_contents("Bot/$cid.step","");
}else{
$guruhlarim = explode("\n",$guruhlar);
foreach($guruhlarim as $guruhs){
$xabarokkk=bot('ForwardMessage',[
'chat_id'=>$guruhs,
'from_chat_id'=>$cid,
'message_id'=>$mid,
]);
}
}
}
if($xabarokkk){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"Xabar hamma super guruhlarga forward qilindi :)",
]);
file_put_contents("Bot/$cid.step","");
}

if($tx=="📤Shaxsiy Guruhlarga Xabar📤" and $cid==$admin){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"Xabaringizni Yozing.Men Uni Forward Qilib Hamma guruhlarga yuboraman!!
Bekor qilish uchun /cancel buyrugidan foydalaning",
]);
file_put_contents("Bot/$cid.step","forwardgr");
}

if($step=="forwardgr" and $cid==$admin){
  if($text=="/cancel"){
  file_put_contents("Bot/$cid.step","");
}else{
$sguruhlarim = explode("\n",$sguruhlar);
foreach($sguruhlarim as $sguruhs){
$sxabarokkk=bot('ForwardMessage',[
'chat_id'=>$sguruhs,
'from_chat_id'=>$cid,
'message_id'=>$mid,
]);
}
}
}
if($sxabarokkk){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"Xabar hamma shaxsiy guruhlarga forward qilindi :)",
]);
file_put_contents("Bot/$cid.step","");
}

if($tx=="/cancel" and $cid==$admin){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"*Xabar yuborish bekor qilindi✅*",
'parse_mode'=>'markdown',
'reply_markup'=>$adminpanel,
]);
}



$pay = json_encode([
'inline_keyboard'=>[
[['text'=>"💳 Pul kiritish",'callback_data'=>"buy"]],/*['text'=>"🗣 Taklifnoma",'callback_data'=>"ref"]],*/
]
]);

$taklif = json_encode([
'inline_keyboard'=>[
[['text'=>"🖇 Takliflar",'callback_data'=>"ref"]],
]
]);


$haqida = json_encode([
'inline_keyboard'=>[
/*[['text'=>"📊 Statistika",'callback_data'=>"stat"]],*/
[['text'=>"📚 Qo'llanma",'callback_data'=>"qol"]],
[['text'=>"📝 Qoida",'callback_data'=>"qoid"]],
]
]);

if($text=="$orqa" and get_ok($cid)==1){
del($cid,$mid-1);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"$orqa qaytdik",
'reply_markup'=>$menu,
]);
unlink("step/$cid.step");
unlink("step/$cid.url");
unlink("step/$cid.start");
unlink("step/$cid.id");
unlink("status/$cid.status");
unlink("set/keyboard.txt");
}

function get_ok($did){
$kanal=file_get_contents("kanal.txt");
$ids = explode("\n",$kanal);
$soni = substr_count($kanal,"@");

foreach($ids as $id){
$keyboards = [];
$k=[];
for ($for = 1; $for <= $soni; $for++) {
$kanall=str_replace("@","",$ids[$for]);
$ism=bot('getChat',['chat_id'=>"@".$kanall,])->result->title;
$keyboards[]=["text"=>"$for $ism","url"=>"https://t.me/$kanall"];
}

$keyboard2=array_chunk($keyboards, 1);
$keyboard=json_encode([
'inline_keyboard'=>$keyboard2,
]);
}

$get = bot('getChatMember',[
'chat_id'=>$id,
'user_id'=>$did,
])->result->status;

if($get == "member" or $get == "administrator" or $get == "creator"){
return true;
}else{
bot('sendMessage',[
'chat_id'=>$did,
'text'=>"<b>❌  Kechirasiz <a href = 'tg://user?id=$did'>$name</a> siz bizning kanallarimizga obuna boʻlmasangiz botdan foydalana olmaysiz!
🔰Obuna boʻlib botga qayta /start bosing!</b>",
'parse_mode'=>'html',
'reply_markup'=>$keyboard,
]); 
return false;
}
}

if(mb_stripos($text,"/start $cid")!==false){
mkdir("pul");
mkdir("ref");
bot('sendMessage',[
      'chat_id'=>$cid,
      'text'=>"<b>Siz botga o'zingizni taklif qila olmaysiz!</b>",
      'parse_mode'=>'html',
      'reply_markup'=>$boshm,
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
file_put_contents("ref/$cid.txt", "$ex");
if(get_ok($cid)=="1"){
}
}
}


if($text){
$userlar = file_get_contents("stat/users.txt");
if(mb_stripos($userlar,"$cid")!==false){
}else{
file_put_contents("stat/users.txt","\n".$cid,FILE_APPEND);
}
}




if($data=="buy" and get_ok($callcid)==1){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>
💵 Qaysi to'lov usulida hisobingizni toldirmoqchisiz?
Karta va qiwi orqali toʻlovlar qilish tavsiya etiladi.
👇 Tugmalardan tanlang:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"💴Karta orqali",'callback_data'=>"card"],['text'=>"🥝 Qiwi xamyon",'callback_data'=>"qiwi"]],
[['text'=>"💳 UZCARD karta",'callback_data'=>"card"],['text'=>"💳 HUMO karta",'callback_data'=>"card"]],
[['text'=>"📞 Admin orqali",'url'=>"https://t.me/$users"],],
]
]),
]);
}

if($data=="card" and get_ok($callcid)==1){
bot('editMessagetext',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>💳 Karta orqali xizobni to’ldirish uchun admingamurojat eting</b>",
'parse_mode'=>"HTML",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🧑‍💻Administrator",'url'=>"https://t.me/$users"]],
]]),]);}

if($data=="qiwi" and get_ok($callcid)==1){
$json = json_decode(file_get_contents("https://cbu.uz/uz/arkhiv-kursov-valyut/json/"),true);
$r_rubl =$json["2"]["Rate"];
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>💳 Qiwi orqali to’lov qilish uchun adminga murojaat eting</b>",
'parse_mode'=>"HTML",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🧑‍💻Administrator",'url'=>"https://t.me/$users"]],
]]),]);}

if($data=="ref" and get_ok($callcid)==1){
bot('editMessagetext',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
Taklif havolangizni do'stlaringizga yuboring, ijtimoiy tarmoqlarda xizmatni tavsiya eting. Foydalanuvchi sizning havolangiz orqali kirib pul kiritsa va xizmatlar uchun pul sarflasa sizga u tomonidan xizmatlar uchun sarflangan puling hech qanday foiz miqdorini hisobingizga qoʻshib beramiz. Hamkor har safar xizmatdan foydalanganida mukofot hisobingizga o'tkaziladi.


🖇 Sizning taklif havolangiz👇;

👉🏻 https://telegram.me/$Bot_Name?start=$callcid
👉🏻 tg://resolve?domain=$Bot_Name&start=$callcid",
]);
bot('sendMessage',[
'chat_id'=>$callcid,
'text'=>"<b>Yuqoridagi xabarni tarqating va xar bir referalingiz uchun $g_n-UZS oling </b>",
'parse_mode'=>"html",
]);
}


$frid= $update->callback_query->from->id;
if($data == "bo"){
$bonus=file_get_contents("set/bonus.txt");
$getchat = bot('getChat',['chat_id'=>$bonus,])->result->id;
$olindi=file_get_contents("bonus2.txt");
$ee1 = file_get_contents("rubl/olindi1.txt");
$eea = substr_count($ee1,"\n"); 
if($eea==$olindi or $olindi==$eea){
bot('deleteMessage',[
'chat_id'=>$getchat,
'message_id'=>$callmid,
]);
}else{
$id = $update->callback_query->id;
$frid= $update->callback_query->from->id;
$ee1 = file_get_contents("rubl/olindi1.txt");
if(mb_stripos($ee1,$frid)!==false){
bot('answerCallbackQuery',[
'callback_query_id'=>$id,
'text'=>"<b>⚠️ Kechirasiz, siz bu o'yindan bonusni olib bo'ldingiz!</b>",
"show_alert"=>true,
]);
}else{
$min = file_get_contents("set/min.txt");
$max = file_get_contents("set/max.txt");
$bonusrand = rand($min,$max);
$vaqt1 = date('H:i');
$id = $update->callback_query->id;
$pul = file_get_contents("pul/$frid.pul");
$bonus=$pul+$bonusrand;
file_put_contents("pul/$frid.pul","$bonus");
$frid= $update->callback_query->from->id;
bot('answerCallbackQuery',[
'callback_query_id'=>$id,
'text'=>"
<b>?? Sizga taqdim etildi: $bonusrand UZS
💵 Hisobingiz: $bonus UZS
</b>

@$Bot_Name",
'parse_mode'=>"html",
'show_alert'=>true,
]);
file_put_contents("rubl/olindi1.txt","\n".$frid, FILE_APPEND);
$ee1 = file_get_contents("rubl/olindi1.txt");
$eea = substr_count($ee1,"\n"); 
$mm1 = file_get_contents("rubl/berildi1.txt");
$mm3 = $mm1+$bonusrand;
file_put_contents("rubl/berildi1.txt","$mm3");
$mn2 = file_get_contents("rubl/berildi1.txt");
$olindi=file_get_contents("bonus2.txt");
$bonus=file_get_contents("set/bonus.txt");
$getchat = bot('getChat',['chat_id'=>$bonus,])->result->id;
bot('editMessageText',[
'chat_id'=>$getchat,
'message_id'=>$callmid,
'text'=>"<b>
🚀 O'yin boshlandi!

⏩ Bonus olgan foydalanuvchilar: $eea/$olindi
🥝 Berilgan pullar miqdori: $mn2 UZS
👨‍💻 Admin: @$users
⚙ Botimiz: @$Bot_Name</b>
",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"?? Bonus olish","callback_data"=>"bo"]],
]
]),
]);
}
}
}
if($text=="$yordam"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Ma'lumot olish uchun, quyidagi tugmalardan foydalaning:</b>",
      'parse_mode'=>"html",
'reply_markup'=>$haqida,
]);
}
if($data=="qoid"){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>@$Bot_Name Qoidalari❗️
• Adminga yolgʻon xabar yubormang. Bu uchun botda ban olishingiz mumkin
• Yordam boʻlimidan foydalanayotganda adminga haqoratli soʻz yozmang. Bu uchun botda ban olishingiz mumkin.
• Buyurtma berilgan linkning buyurtmasi bajarilmasdan oʻsha link uchun yana buyurtma bermang. Bu holdagi xatolik uchun sizga pul qaytarilmaydi.
• Admindan tekinga yoki savob uchun hisobingizni toʻldirishni soʻramang.

Qoʻshimcha maʼlumotlar olish uchun @$users bilan bogʻlaning.</b>  ",
'parse_mode'=>"HTML",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🧑‍💻 Admin",'url'=>"https://t.me/$users"]],
]]),]);}
if($data=="qol"){
bot('editMessagetext',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>@$Bot_Name dan foydalanish.
•Qanday buyurtma berish mumkin ?
Buyurtma berish boʻlimiga kiring. Oʻzingizga kerakli Ijtimoiy tarmoqni tanlang. Soʻng xizmatni tanlang. Kerakli obunachi miqdorini yozing va kerrakli linkni kiriting. 
•Hisobni qanday toʻldirish mumkin ?
Hisobim boʻlimiga kiring. U yerdan hisobni toʻldirish boʻlimini tanlang. Oʻzizga kerakli toʻlov usulini tanlang va bot bergan qoʻllanma boʻyicha ish tuting.

Sizda boshqacharoq savol va murojaatlar boʻlsa @$users bilan bogʻlaning.</b> ",
'parse_mode'=>"HTML",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🚀 Bot admini",'url'=>"https://t.me/$users"]],
]]),]);}
if($data=="stat"){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>" 📊 <b>Bot foydalanuvchilari soni</b>: $userlar<b>ta/b>",
'parse_mode'=>"HTML",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🧑‍💻 Admin",'url'=>"https://t.me/$Raul_Ake"]],
]]),]);}


$set_edit=file_get_contents("set/edit.txt");
$set_menu=file_get_contents("set/set_menu.txt");

if($text=="/start" and get_ok($cid)==1){
bot("sendMessage",[
         "chat_id"=>$cid,
'text'=>"
<b>$startxabar</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshm,
]);  
bot('sendmessage',[
'chat_id'=>$admin,
'text'=>"<b>Admin aka yangi foydalanuvchi -> Ismi $name ,
🧒Malumot : <a href = 'tg://user?id=$cid'>$name</a>
🔷Usernamesi: @$username
🆔️Raqami: <a href = 'tg://user?id=$cid'>$cid</a>
 </b> ",
    'parse_mode'=>'html',
    ]);
$kele = file_get_contents("ref/$cid.txt");
bot('sendmessage',[
'chat_id'=>$kele,
'text'=>"<b>Siz 1- ta referal chaqirdingiz va sizga $g_n-UZS berildi</b>",
'parse_mode'=>"html",
]);

$refpuli = file_get_contents("pul/$kele.pul");
$ballplus = $refpuli + $g_n;
file_put_contents("pul/$kele.pul", "$ballplus");
unlink("ref/$cid.txt");
}

$bosh=json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"?? Boshqaruv"]],
]
]);


$pane4l = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"💴 Sovg’alar bo’limi"],['text'=>"🔧 Hisob tekshirish"]],
[['text'=>"📋 Xabar yuborish"],['text'=>"📡 Kanal boshqaruvi"]],
[['text'=>"➕ UZS berish"],['text'=>"➖ UZS ayirish"]],
[['text'=>"⚙️ API sozlamalari"],['text'=>"📊 Statistika"]],
[['text'=>"🔐 Botni o‘chirish"], ['text'=>"🔒 Botni yoqish"]],
[['text'=>"💴 Narx sozlamalar"],['text'=>"📋 Tugma sozlamalari"]],
[['text'=>$orqa]],
]
]);

$button_edit=json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"Buyurtma berish"]],
[['text'=>"Hisobim"], ['text'=>'Pul ishlash']],
[['text'=>"Buyurtmani kuzatish"]],
[['text'=>"Yordam"],['text'=>"Bot haqida"]],
[['text'=>"Tugmalarni asliga qaytarish"]],
[['text'=>"🗄 Boshqaruv"]],
]
]);

if($text=="📋 Tugma sozlamalari" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>$text,
'reply_markup'=>$button_edit,
]);
}

if($text=="🗄 Boshqaruv" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>$text,
'reply_markup'=>$adminpanel,
]);
unlink("set/edit.txt");
unlink("set/set_menu.txt");
unlink("step/$cid.step");
unlink("admin.txt");
unlink("set/step.txt");
unlink("step/$cid.step");
unlink("set/admin.txt");
}

if($text=="Tugmalarni asliga qaytarish" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Tugmalar asliga qaytarildi",
]);
unlink("set/buyurtma.txt");
unlink("set/toldirish.txt");
unlink("set/hisobim.txt");
unlink("set/aloqa.txt");
unlink("set/status.txt");
unlink("set/yordam.txt");
}

if($text=="Buyurtma berish" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
$buyurtma tugmasining yangi nomini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("step/$cid.step","buyurtma");
}
if($step=="buyurtma" and $cid==$admin and $text!="🗄 Boshqaruv"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Tugma nomi $text ga o‘zgardi",
'reply_markup'=>$panel,
]);
file_put_contents("set/buyurtma.txt",$text);
unlink("step/$cid.step");
}

if($text=="Hisobim" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
$hisobim tugmasining yangi nomini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("step/$cid.step","hisobim");
}
if($step=="hisobim" and $cid==$admin and $text!="🗄 Boshqaruv"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Tugma nomi $text ga o‘zgardi",
'reply_markup'=>$panel,
]);
file_put_contents("set/hisobim.txt",$text);
unlink("step/$cid.step");
}

if($text==" Pul ishlash" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
$toldirish tugmasining yangi nomini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("step/$cid.step","toldirish");
}
if($step=="toldirish" and $cid==$admin and $text!="🗄 Boshqaruv"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Tugma nomi $text ga o‘zgardi",
'reply_markup'=>$panel,
]);
file_put_contents("set/toldirish.txt",$text);
unlink("step/$cid.step");
}

if($text=="Buyurtmani kuzatish" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
$status tugmasining yangi nomini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("step/$cid.step","xolat");
}
if($step=="xolat" and $cid==$admin and $text!="🗄 Boshqaruv"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Tugma nomi $text ga o‘zgardi",
'reply_markup'=>$panel,
]);
file_put_contents("set/status.txt",$text);
unlink("step/$cid.step");
}

if($text=="Yordam" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
$aloqa tugmasining yangi nomini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("step/$cid.step","aloqa");
}
if($step=="aloqa" and $cid==$admin and $text!="🗄 Boshqaruv"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Tugma nomi $text ga o‘zgardi",
'reply_markup'=>$panel,
]);
file_put_contents("set/aloqa.txt",$text);
unlink("step/$cid.step");
}

if($text=="Bot haqida" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
$yordam tugmasining yangi nomini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("step/$cid.step","yordam");
}
if($step=="yordam" and $cid==$admin and $text!="🗄 Boshqaruv"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Tugma nomi $text ga o‘zgardi",
'reply_markup'=>$panel,
]);
file_put_contents("set/yordam.txt",$text);
unlink("step/$cid.step");
}
if($text=="📡 Kanal boshqaruvi" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>$text,
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🏛 Majburiy obuna"],['text'=>"💴 Sovg’alar kanali"]],
[['text'=>'🔎 Hozirgi holat']],
[['text'=>"🗄 Boshqaruv"]],
]
]),
]);
}

$kanal=file_get_contents("kanal.txt");
$kanal1=file_get_contents("kanal1.txt");
$set_edit=file_get_contents("set/edit.txt");
if($text == "📢 Kanal qoʻshish"  and $cid == $admin){
file_put_contents("kanal1.txt","kanal_add");
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>📡Kanal qo‘shish uchun kanal havolasini yuboring!
??Masalan: @superuzbotrasmiy</b>",
'parse_mode'=>'html',
'reply_markup'=>$bosh,
]);
}

if($kanal1 == "kanal_add" and $text!="🗄 Boshqaruv"){
if(joinchat($cid,$text,$panel)=="1"){
if(mb_stripos($kanal,"$text")!==false){
}else{
file_put_contents("kanal.txt","$kanal\n$text");
unlink("kanal1.txt");
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"<b>📡Kanalingiz botga muvaffaqiyatli qo‘shildi!
🤖Endi botni kanalingizga admin qiling!</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel,
]);
}
}
}

if($text == "📢 Kanalni oʻchirish"){
$ids = explode("\n",$kanal);
$soni = substr_count($kanal,"@");
$kanal=file_get_contents("kanal.txt");
$ids = explode("\n",$kanal);
foreach($ids as $id){
$keyboards = [];
$k=[];
for ($for = 1; $for <= $soni; $for++) {
$kanall=str_replace("@","",$ids[$for]);
$ism=bot('getChat',['chat_id'=>"@".$kanall,])->result->title;
$keyboards[]=["text"=>"$for $ism","callback_data"=>"del=@$kanall"];
}
$keyboard2=array_chunk($keyboards, 2);
$keyboard=json_encode([
'inline_keyboard'=>$keyboard2,
]);
}
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"
<b>📡Kanalni oʻchirish uchun kanalni tanlang

📝Jami kanallar soni: $soni ta
</b>",
'parse_mode'=>'html',
'reply_markup'=>$keyboard,
]);
}

if(mb_stripos($data,"del=")!==false){
$k2=explode("=",$data)[1];
if(mb_stripos($kanal,$k2)!==false){
$k = str_replace("\n".$k2."","",$kanal);
file_put_contents("kanal.txt",$k);
unlink("set/edit.txt");
bot('sendmessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"<b>🔰$k2 muvaffaqiyatli oʻchirildi!✅</b>",
'parse_mode'=>'html',
]);
del($callcid,$callmid);
}
}


if($text=="🏛 Majburiy obuna" or $text=="💴 Sovg’alar kanali" and $cid==$admin){
if($text=="🏛 Majburiy obuna"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>$text." sozlamalari",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"📢 Kanal qoʻshish"],],
[['text'=>"📢 Kanalni oʻchirish"]],
[['text'=>"🗄 Boshqaruv"]],
]
])
]);
}else{
if($text=="💴 Sovg’alar kanali"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>$text." sozlamalari",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🚀 Kanalni ulash"]],
[['text'=>"🗄 Boshqaruv"]],
]
])
]);
}
}
}







$set_edit=file_get_contents("set/edit.txt");
$set_menu=file_get_contents("set/set_menu.txt");


if($text=="🚀 Kanalni ulash"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🚀 Sovg’alar yuboriladigan kanalingiz manzilini yuboring
📋 Masalan: @username",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","step_1");
}

if($set_edit=="step_1" and $cid==$admin and mb_stripos($text,"@")!==false and joinchat($admin,$text)==1){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
📡 Kanal manzili: $text
➖ Sovg’aning minimal miqdorini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/bonus.txt",$text);
file_put_contents("set/edit.txt","step_2");
}

if($set_edit=="step_2" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
📡 Kanal manzili: ".file_get_contents("set/bonus.txt")."
➖ Sovg’aning minimal miqdori: $text
➕ Sovg’aning maksimal miqdorini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/min.txt",$text);
file_put_contents("set/edit.txt","step_3");
}

if($set_edit=="step_3" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
📡 Kanal manzili: ".file_get_contents("set/bonus.txt")."
➖ Sovg’aning minimal miqdori: ".file_get_contents("set/min.txt")."
➕ Sovg’aning maksimal miqdori: $text
✅ Xolat: sozlandi sovg’a yuborish mumkin",
'reply_markup'=>$panel,
]);
unlink("set/edit.txt");
}

if($text=="🔎 Hozirgi holat"){
$kanal=file_get_contents("kanal.txt");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>🔎 Hozirgi holat:</b>
Ulangan kanallar ro'yhati:
$kanal",
'parse_mode'=>"html",
'reply_markup'=>$panel,
]);
}

$step=file_get_contents("step/$cid.step");
if($text=="🔄 Taklif narxni" and $cid==$admin){
if(!is_dir("step")){
mkdir("step");
}
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Taklif narxini kiriting",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]
]),
]);
file_put_contents("step/$cid.step","narx");
}

$priz=json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"💴 Sovg’a yuborish"],['text'=>"🤝 Promokod yuborish"]],
[['text'=>"🗄 Boshqaruv"]],
]
]);

if($text=="💴 Sovg’alar bo’limi"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>$text,
'reply_markup'=>$priz,
]);
}

$bonus22 = file_get_contents("set/admin.txt");
$bepul1 = file_get_contents("bonus2.txt");
if($text=="💴 Sovg’a yuborish" and $cid==$admin){
$bonus=file_get_contents("set/bonus.txt");
if($bonus!=null){
mkdir("rubl");
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"Qancha odam sovg’a olishini yuboring?",
'reply_markup'=>$bosh,
]);
file_put_contents("set/admin.txt","bonusa");
unlink("rubl/olindi1.txt");
unlink("rubl/berildi1.txt");
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"💴 Sovg’alar kanali ulanmagan",
]);
}
}

$bonus=file_get_contents("set/bonus.txt");

if($text=="🤝 Promokod yuborish" and $cid==$admin){
$bonus=file_get_contents("set/bonus.txt");
if($bonus!=null){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>$text." bo’limi promokod uchun maxfiy so’zlarni yozing",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","promo_1");
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"❌ Sovg’alar kanali ulanmagan",
]);
}
}

if($set_edit=="promo_1" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Promokod uchun bonus miqdorini kiriting",
]);
file_put_contents("set/edit.txt","promo_2");
file_put_contents("set/promo_kod.txt",$text);
}

$rq=["panel","menu","key","uz"];
$r22=array_rand($rq);
$m=$rq[$r22];

if($set_edit=="promo_2" and is_numeric($text) and $cid==$admin){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"
🖥️ Promokod: ".file_get_contents("set/promo_kod.txt")."
💳 Sovg’a miqdori: $text UZS
🔗 Kanal: $bonus
⚙️ Xoalt: ✅ Kanalga yuborildi",
'reply_markup'=>$panel,
]);
file_put_contents("set/promo_bonus.txt",$text);
$getchat = bot('getChat',['chat_id'=>$bonus,])->result->id;
$bid=bot('sendMessage',[
'chat_id'=>$bonus,
'text'=>"
🎉 Yangi promokod

⏳ Promokod xolati: 🟢

🖥️ Maxfiy kod: ".file_get_contents("set/promo_kod.txt")."

💰 Sovg’a uchun: ".file_get_contents("set/promo_bonus.txt")."UZS",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🔗 Botga o’tish",'url'=>"t.me/$Bot_Name?start=bonus_$m"]],
]]),
])->result->message_id;
file_put_contents("set/keyboard.txt",$m);
unlink("set/edit.txt");
file_put_contents("set/mid.txt",$bid);
}

$mmi=file_get_contents("set/keyboard.txt");

if($text=="/start bonus_$mmi") {
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"🎉 Bonusni olish uchun maxfiy kodni kiriting",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>$orqa]],
]
]),
]);
file_put_contents("step/$cid.step","get_bonus");
}

if($step=="get_bonus") {
$hack_code=file_get_contents("set/promo_kod.txt");
if($hack_code==$text){
$hack_money=file_get_contents("set/promo_bonus.txt");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
👍 Tabriklaymiz siz *$hack_money* UZS yutib oldingiz",
'reply_markup'=>$menu,
'parse_mode'=>"markdown",
]);
bot('editMessageText',[
'chat_id'=>$bonus,
'message_id'=>file_get_contents("set/mid.txt"),
'text'=>"
⏳ Promokod xolati: 🔴

🗣 Foydalanuvchi <a href='tg://user?id=$cid'>$name</a>

🖥️ Maxfiy kod: ".file_get_contents("set/promo_kod.txt")."

💰 Sovg’a uchun: ".file_get_contents("set/promo_bonus.txt")."UZS",
'parse_mode'=>"html",
]);
$puli=file_get_contents("pul/$cid.pul");
$pute=$puli+$hack_money;
file_put_contents("pul/$cid.pul",$pute);
unlink("step/$cid.step");
unlink("set/promo_kod.txt");
unlink("set/promo_bonus.txt");
unlink("set/mid.txt");
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"😞 Mavjud bo’lmagan maxfiy kodlar kiritildi",
'reply_markup'=>$menu,
]);
unlink("step/$cid.step");
}
}

if($bonus22=="bonusa" and is_numeric($text) and $cid==$admin){
file_put_contents("bonus2.txt","$text");
$bonus=file_get_contents("set/bonus.txt");
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"$bonus kanaliga yuborildi",
'reply_markup'=>$panel,    
]);
unlink("set/admin.txt");
$vaqt1=date('H:i');
$getchat = bot('getChat',['chat_id'=>$bonus,])->result->id;
bot('sendmessage',[
'chat_id'=>$getchat,
'text'=>"<b>
🚀 O‘yin boshlandi!

⏩ Bonus olgan foydalanuvchilar: 0
🥝 Berilgan pullar miqdori: 0 UZS
👨‍💻 Admin: @$users
⚙ Botimiz: @$Bot_Name
</b>

⏳ Boshlangan vaqti: $vaqt1",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"?? Bonusni olish","callback_data"=>"bo"]],
]
]),
]);
}

if($step=="narx" and $cid==$admin and is_numeric($text)){
file_put_contents("narx.txt",$text);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Taklif qilish narxi ".$text."-UZS ga o‘zgardi",
'reply_markup'=>$panel,
]);
unlink("step/$cid.step");
}

$money_edit=json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"📋 Telegram"],['text'=>"📋 YouTube"]],
[['text'=>"📋 Instagram"],['text'=>"📋 TikTok"]],
[['text'=>"🔄 Taklif narxni"],['text'=>"🗄 Boshqaruv"]],
]
]);
if($text=="💴 Narx sozlamalar" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>$text,
'reply_markup'=>$money_edit,
]);
}

$inst_edit=json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🤵 Obunachi"]],
/*[['text'=>"👍 Like"]],['text'=>"👁 Ko’rish"]],*/
[['text'=>"🗄 Boshqaruv"]],
]
]);

$tt_edit=json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🤵 Obunachi"]],
/*[['text'=>"👍 Like"]*/[['text'=>"👁 Ko’rish"]],
[['text'=>"🗄 Boshqaruv"]],
]
]);

$tg_edit=json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🤵 Obunachi"],['text'=>"👍 Reaksiyalar"]],
[['text'=>"👁 Ko’rish"]],
[['text'=>"🗄 Boshqaruv"]],
]
]);

$yt_edit=json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🤵 Obunachi"],['text'=>"👁 Ko’rish"]],
[['text'=>"🗄 Boshqaruv"]],
]
]);

$set_edit=file_get_contents("set/edit.txt");
$set_menu=file_get_contents("set/set_menu.txt");





if($text=="📋 Telegram" or $text=="📋 YouTube" or $text=="📋 Instagram" or $text=="📋 TikTok" and $cid==$admin){
if($text=="📋 Telegram"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>$text." sozlamalari",
'reply_markup'=>$tg_edit,
]);
file_put_contents("set/set_menu.txt","edit_tg_menu");
}else{
if($text=="📋 YouTube"){
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>$text." sozlamalari",
'reply_markup'=>$yt_edit,
]);
file_put_contents("set/set_menu.txt","edit_yt_menu");
}else{
if($text=="📋 Instagram"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>$text." sozlamalari",
'reply_markup'=>$inst_edit,
]);
file_put_contents("set/set_menu.txt","edit_inst_menu");
}else{
if($text=="📋 TikTok"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>$text." sozlamalari",
'reply_markup'=>$tt_edit,
]);
file_put_contents("set/set_menu.txt","edit_tt_menu");
}
}
}
}
}

$tg_mem=json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"✅ Tezkor obunachi"],['text'=>"⚡️ Arab obunachi"]],
[['text'=>"Rus obunachi"],['text'=>"🇺🇸 Usa obunachi"]],
[['text'=>"💨 Arzon obunachi"],['text'=>"🤝 Chiqmaydigan obunachi"]],
[['text'=>"🗄 Boshqaruv"]],
]
]);

if($text=="🤵 Obunachi" and $cid==$admin and $set_menu=="edit_tg_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>$text." sozlamalari",
"reply_markup"=>$tg_mem,
]);
}

if($text=="👁 Ko’rish" and $cid==$admin and $set_menu=="edit_tg_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram $text bo’limi",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👁 Oddiy"],['text'=>"⚡ Tezkor"]],
[['text'=>"🗄 Boshqaruv"]],
]])]);}


if($text=="✅ Tezkor obunachi" and $cid==$admin and $set_menu=="edit_tg_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram uchun 1K(1000)-ta Eron obunaxhi narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","tg_eron");
}

if($set_edit=="tg_eron" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram 1K(1000) Eron obunachi narxi $text-UZS ga o’zgardi
telegram obunachi narxlarini taxrirlash bo’limi",
'reply_markup'=>$tg_mem,
]);
file_put_contents("set/tg_eron.txt",$text);
unlink("set/edit.txt");
}

if($text=="⚡️ Arab obunachi" and $cid==$admin and $set_menu=="edit_tg_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram uchun 1K(1000)-ta Tezkor obunaxhi narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","tg_faster");
}

if($set_edit=="tg_faster" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram 1K(1000) Tezkor obunachi narxi $text-UZS ga o’zgardi
telegram obunachi narxlarini taxrirlash bo’limi",
'reply_markup'=>$tg_mem,
]);
file_put_contents("set/tg_fast.txt",$text);
unlink("set/edit.txt");
}

if($text=="Rus obunachi" and $cid==$admin and $set_menu=="edit_tg_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram uchun 1K(1000)-ta Ingliz obunaxhi narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","tg_english");
}

if($set_edit=="tg_english" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram 1K(1000) Ingliz obunachi narxi $text-UZS ga o’zgardi
telegram obunachi narxlarini taxrirlash bo’limi",
'reply_markup'=>$tg_mem,
]);
file_put_contents("set/tg_eng.txt",$text);
unlink("set/edit.txt");
}

if($text=="💨 Arzon obunachi" and $cid==$admin and $set_menu=="edit_tg_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram uchun 1K(1000)-ta oddiy obunaxhi narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","tg_oddiy");
}

if($set_edit=="tg_oddiy" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram 1K(1000) oddiy obunachi narxi $text-UZS ga o’zgardi
telegram obunachi narxlarini taxrirlash bo’limi",
'reply_markup'=>$tg_mem,
]);
file_put_contents("set/tg_oddiy.txt",$text);
unlink("set/edit.txt");
}

if($text=="🤝 Chiqmaydigan obunachi" and $cid==$admin and $set_menu=="edit_tg_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram uchun 1K(1000)-ta chiqmaydigan obunaxhi narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","tg_chiqmaydigan");
}

if($set_edit=="tg_chiqmaydigan" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram 1K(1000) chiqmaydigan obunachi narxi $text-UZS ga o’zgardi
telegram obunachi narxlarini taxrirlash bo’limi",
'reply_markup'=>$tg_mem,
]);
file_put_contents("set/tg_off.txt",$text);
unlink("set/edit.txt");
}

if($text=="🇺🇸 Usa obunachi" and $cid==$admin and $set_menu=="edit_tg_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram uchun 1K(1000)-ta Arzon obunaxhi narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","tg_bigest");
}

if($set_edit=="tg_bigest" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram 1K(1000) Arzon obunachi narxi $text-UZS ga o’zgardi
telegram obunachi narxlarini taxrirlash bo’limi",
'reply_markup'=>$tg_mem,
]);
file_put_contents("set/tg_big.txt",$text);
unlink("set/edit.txt");
}

/*if($text=="?? So’rovnoma" and $cid==$admin and $set_menu=="edit_tg_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram uchun 1K(1000)-ta so’rovnoma narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","tg_poll");
}

if($set_edit=="tg_poll" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram 1K(1000) so’rovnoma narxi $text-UZS ga o’zgardi
telegram obunachi narxlarini taxrirlash bo’limi",
'reply_markup'=>$tg_mem,
]);
file_put_contents("set/tg_poll.txt",$text);
unlink("set/edit.txt");
}
*/

if($text=="👍 Reaksiyalar" and $cid==$admin and $set_menu=="edit_tg_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>$text."ni taxrirlash",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🎉,👍,🔥,❤️ Reaksiyalari"]],
[['text'=>"🎲 Random reaksiyalar"]],
[['text'=>"🗄 Boshqaruv"]],
]
])
]);
}

if($text=="🎲 Random reaksiyalar" and $cid==$admin and $set_menu=="edit_tg_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram uchun 1K(1000)-ta Random  reaksiy narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","tg_rands");
}

if($set_edit=="tg_rands" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram 1K(1000) Radom reaksiya narxi $text-UZS ga o’zgardi
telegram obunachi narxlarini taxrirlash bo’limi",
'reply_markup'=>$tg_mem,
]);
file_put_contents("set/tg_1_new.txt",$text);
unlink("set/edit.txt");
}

if($text=="🎉,👍,🔥,❤️ Reaksiyalari" and $cid==$admin and $set_menu=="edit_tg_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram uchun 1K(1000)-ta reaksiyalar narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","tg_new");
}

if($set_edit=="tg_new" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram 1K(1000) reaksiyalar narxi $text-UZS ga o’zgardi
Telegram narxlarini taxrirlash bo’limi",
'reply_markup'=>$tg_edit,
]);
file_put_contents("set/tg_2_new.txt",$text);
unlink("set/edit.txt");
}

if($text=="👁 Oddiy" and $cid==$admin and $set_menu=="edit_tg_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram uchun 1K(1000)-ta Oddiy Korish narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","tg_pm");
}

if($set_edit=="tg_pm" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram 1K(1000) korishlar narxi $text-UZS ga o’zgardi
Telegram narxlarini taxrirlash bo’limi",
'reply_markup'=>$tg_edit,
]);
file_put_contents("set/tg_pm.txt",$text);
unlink("set/edit.txt");
}

if($text=="⚡ Tezkor" and $cid==$admin and $set_menu=="edit_tg_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram uchun 1K(1000)-ta Tezkor Korish narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","tg_pmtez");
}

if($set_edit=="tg_pmtez" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Telegram 1K(1000) korishlar narxi $text-UZS ga o’zgardi
Telegram narxlarini taxrirlash bo’limi",
'reply_markup'=>$tg_edit,
]);
file_put_contents("set/tg_pmtez.txt",$text);
unlink("set/edit.txt");
}

if($text=="🤵 Obunachi" and $cid==$admin and $set_menu=="edit_yt_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"YouTube uchun 1K(1000)-ta obunachi narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","yt_memb");
}

if($set_edit=="yt_memb" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"YouTube 1K(1000) obunachi narxi $text-UZS ga o’zgardi
YouTube narxlarini taxrirlash bo’limi",
'reply_markup'=>$yt_edit,
]);
file_put_contents("set/yt_memb.txt",$text);
unlink("set/edit.txt");
}

if($text=="👍 Like" and $cid==$admin and $set_menu=="edit_yt_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"YouTube uchun 1K(1000)-ta Like narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","yt_like");
}

if($set_edit=="yt_like" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"YouTube 1K(1000) Like narxi $text-UZS ga o’zgardi
YouTube narxlarini taxrirlash bo’limi",
'reply_markup'=>$yt_edit,
]);
file_put_contents("set/yt_like.txt",$text);
unlink("set/edit.txt");
}

if($text=="👎 Dislike" and $cid==$admin and $set_menu=="edit_yt_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"YouTube uchun 1K(1000)-ta dislike narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","yt_dislike");
}

if($set_edit=="yt_dislike" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"YouTube 1K(1000) dislike narxi $text-UZS ga o’zgardi
YouTube narxlarini taxrirlash bo’limi",
'reply_markup'=>$yt_edit,
]);
file_put_contents("set/yt_dis.txt",$text);
unlink("set/edit.txt");
}

if($text=="👁 Ko’rish" and $cid==$admin and $set_menu=="edit_yt_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"YouTube uchun 1K(1000)-ta Korish narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","yt_pm");
}

if($set_edit=="yt_pm" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"YouTube 1K(1000) korishlar narxi $text-UZS ga o’zgardi
YouTube narxlarini taxrirlash bo’limi",
'reply_markup'=>$yt_edit,
]);
file_put_contents("set/yt_pm.txt",$text);
unlink("set/edit.txt");
}


if($text=="👁 Ko’rish" and $cid==$admin and $set_menu=="edit_inst_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Instagram uchun 1K(1000)-ta korish narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","ins_pm");
}

if($set_edit=="ins_pm" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Instagram 1K(1000) Ko’rish narxi $text-UZS ga o’zgardi
Instagram narxlarini taxrirlash bo’limi",
'reply_markup'=>$inst_edit,
]);
file_put_contents("set/inst_pm.txt",$text);
unlink("set/edit.txt");
}

if($text=="👍 Like" and $cid==$admin and $set_menu=="edit_inst_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Instagram uchun 1K(1000)-ta Like narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","ins_like");
}

if($set_edit=="ins_like" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Instagram 1K(1000) Like narxi $text-UZS ga o’zgardi
Instagram narxlarini taxrirlash bo’limi",
'reply_markup'=>$inst_edit,
]);
file_put_contents("set/inst_like.txt",$text);
unlink("set/edit.txt");
}

if($text=="🤵 Obunachi" and $cid==$admin and $set_menu=="edit_inst_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Instagram $text bo’limi",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"👁 Oddiy"],['text'=>"⚡ Tezkor"]],
[['text'=>"🗄 Boshqaruv"]],
]])]);}

if($text=="👁 Oddiy" and $cid==$admin and $set_menu=="edit_inst_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Instagram uchun 1K(1000)-ta oddiy obunachi narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","ins_memb");
}


if($set_edit=="ins_memb" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Instagram 1K(1000) Obunachi narxi $text-UZS ga o’zgardi
Instagram narxlarini taxrirlash bo’limi",
'reply_markup'=>$inst_edit,
]);
file_put_contents("set/inst_memb.txt",$text);
unlink("set/edit.txt");
}

if($text=="⚡ Tezkor" and $cid==$admin and $set_menu=="edit_inst_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Instagram uchun 1K(1000)-ta tezkor obunachi narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","ins_memb2");
}


if($set_edit=="ins_memb2" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Instagram 1K(1000) Obunachi narxi $text-UZS ga o’zgardi
Instagram narxlarini taxrirlash bo’limi",
'reply_markup'=>$inst_edit,
]);
file_put_contents("set/inst_tez.txt",$text);
unlink("set/edit.txt");
}
if($text=="🤵 Obunachi" and $cid==$admin and $set_menu=="edit_tt_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"TikTok uchun 1K(1000)-ta oddiy obunachi narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","tt_odam");
}


if($set_edit=="tt_odam" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"TikTok 1K(1000) Obunachi narxi $text-UZS ga o’zgardi
TikTok narxlarini taxrirlash bo’limi",
'reply_markup'=>$tt_edit,
]);
file_put_contents("set/tt_odam.txt",$text);
unlink("set/edit.txt");
}
if($text=="👁 Ko’rish" and $cid==$admin and $set_menu=="edit_tt_menu"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"TikTok uchun 1K(1000)-ta Oddiy Korish narxini kiriting",
'reply_markup'=>$bosh,
]);
file_put_contents("set/edit.txt","tt_pm");
}

if($set_edit=="tt_pm" and $cid==$admin and is_numeric($text)){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"TikTok 1K(1000) korishlar narxi $text-UZS ga o’zgardi
TikTok narxlarini taxrirlash bo’limi",
'reply_markup'=>$tt_edit,
]);
file_put_contents("set/tt_pm.txt",$text);
unlink("set/edit.txt");
}
if($text=="⚙️ API sozlamalari" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>$text,
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"⚙️ API token kiritish"],['text'=>"⚙️ API token uzish"]],
[['text'=>"💵 API hisob"]],
[['text'=>"🗄 Boshqaruv"]],
]
]),
]);
}

$set_key=file_get_contents("set/step.txt");
if($text=="⚙️ API token kiritish" and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$cid,
"text"=>"
⚙️ API token kiriting,
📝 Tokenni quyidagi botdan oling: @SpecialSmmiBot",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqaruv"]],
]
]),
]);
file_put_contents("set/step.txt","token");
}

$my_key=file_get_contents("set/api_key.txt");
if($set_key=="token" and $cid==$admin and $text!="🗄 Boshqaruv" and $text!="/start"){
$get_key=json_decode(file_get_contents("https://samvlogs04.myxvest.ru/api/?kalit=$text&act=scaner"),1);
if($get_key['xolat']=="topildi"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"✅ $text-tokeni ulandi",
]);
file_put_contents("set/api_key.txt",$text);
unlink("set/step.txt");
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"❌ Mavjud bo’lmagan token yuborildi",
]);
unlink("set/step.txt");
}
}

if($text=="⚙️ API token uzish" and $my_key!=null and $cid==$admin){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🗄 Token: $my_key
📋Xolat: Uzildi",
'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🗄 Tokeni ulash",'callback_data'=>"my_key=$my_key"]]
]
]),
]);
unlink("set/api_key.txt");
}

if((stripos($data,"my_key=")!==false and $callcid==$admin)){
$my_key=explode("=",$data)[1];
bot('answerCallbackQuery',[
'callback_query_id'=>$update->callback_query->id,
'text'=>"✅ ".$my_key." tokeni ulandi",
'show_alert'=>true,
]);
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
🗄 Token: $my_key
📋Xolat: Ulandi",
]);
file_put_contents("set/api_key.txt",$my_key);
}

if($text=="🔐 Botni o‘chirish"){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"Nakrutka urish to‘xtatildi",
]);
file_put_contents("status.txt","off");
}

if($text=="🔒 Botni yoqish"){
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"Yoqildi",
]);
unlink("status.txt");
}



$okstat=file_get_contents("status/$cid.status");
if($text==$status and get_ok($cid)==1){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>🆔 Buyurtma ID sini kiriting</b>:",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,'keyboard'=>[[['text'=>$orqa]],
]]),
]);
mkdir("status");
file_put_contents("status/$cid.status","1");
}
/*if($okstat==1){
if(is_numeric($tx)){
$orderstat=json_decode(file_get_contents("https://samvlogs04.myxvest.ru/api/?kalit=$my_key&act=status&id=$tx"),true);
if($orderstat['ok']==1){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
✅ Buyurtma topildi
📋 Buyurtma xolati: ".$orderstat['status']."
🔢 Buyurtma miqdori: ".$orderstat['remains']."-ta",'reply_markup'=>$menu,
]);
unlink("status/$cid.status");
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Buyurtma topilmadi" ,
'reply_markup'=>$menu,
]);
unlink("status/$cid.status");
}
}
}*/
if($okstat==1){
if(is_numeric($tx)){
$orderstat=json_decode(file_get_contents("https://samvlogs04.myxvest.ru/api/?kalit=$my_key&act=status&id=$tx"),true);
if($orderstat['error'] !="Incorrect order ID"){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
✅ <b>Buyurtma topildi</b>
📋<b>Buyurtma xolati:</b> ".$orderstat['xolat']."
🔢<b>Buyurtma miqdori:</b> ".$orderstat['miqdor']."-ta",
'parse_mode'=>"html",
'reply_markup'=>$menu,
]);unlink("status/$cid.status");
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"❌ Buyurtma topilmadi",
'reply_markup'=>$menu,
]);unlink("status/$cid.status");
}
}
}


if($text == "/pane4l" and $cid==$admin ){
	bot('sendmessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Assalamu alaykum <a href='tg://user?id=$uid'>ADMIN</a></b>\n\n<i>Kerakli boʻlimni tanlang!!</i>",
	'parse_mode'=>"html",
	'reply_markup'=>$panel,
]);
}

if($text=="💵 API hisob"  and $my_key!=null and $cid==$admin){
$api_balance = json_decode(file_get_contents("https://samvlogs04.myxvest.ru/api/?kalit=$my_key&act=hisob"),true);
bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Sizning hisobingizda: ".$api_balance['hisob']." UZS",
]);
}

if($text=="📊 Statistik1a" && $cid==$admin){
bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
$g_o=file_get_contents("zakaz.txt");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
@$Bot_Name statistikasi
Bot azolari ".substr_count($userlar,"\n")." ta
Bajarilgan buyurtmalar: $g_o ",
'reply_markup'=>$panel,
]);
}


$s=file_get_contents("step/$cid.step");
if($text == "📋 Xabar yuborish" and $cid == $admin){
 bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"✅ *Xabarni kiriting!*",
'parse_mode'=>'markdown',
'reply_markup'=>$bosh,
]);
file_put_contents("step/$cid.step","copy");
}

if($s == "copy" and $cid == $admin){
$ids=explode("\n",$userlar);
foreach($ids as $id){
$user2 = bot('copyMessage', [
'chat_id'=>$id,
'from_chat_id'=>$admin,
'message_id'=>$mid,
]);
unlink("step/$cid.step");
}
if($user2){
bot('sendmessage',[
'chat_id'=>$admin,
'text'=>"
🎉 Xabar yetkazish tugatildi",
'reply_markup'=>$panel,
]);     
unlink("step/$cid.step");
}
}

if($text==$hisobim and get_ok($cid)==1){
if((get_ok($cid)=="true")) {
$dost = file_get_contents("pul/$cid.ref");
$soat=date('H:i:s');
$sana=date("d-M-20y");
$hisob  = file_get_contents("pul/$cid.pul");
$g_o=file_get_contents("zakaz.txt");
bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
$dl = bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
<b>🔑 Sizning ID raqamingiz: </b><code>".floor($cid)."</code>

<b>💵 Umumiy balansingiz:</b> ".floor($hisob)." UZS
👥 <b>Takliflaringiz soni:</b> ".floor($dost)." ta
<b>Buyurtmalaringiz soni:</b> ".floor($g_o)." ta

<b>Statusingiz: </b>Oddiy


⏰ <b>$soat | 📆 $sana</b>
",
'parse_mode'=>"HTML",
'reply_markup'=>$pay,
])->result->message_id;
}
}


if($text==$toldirish and get_ok($cid)==1){
bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
$dl = bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"‍<b>Quyidagilardan birini tanlang ⤵️</b>
",
'parse_mode'=>"HTML",
'reply_markup'=>$taklif,
])->result->message_id;
}


$ss=file_get_contents("admin.txt");
if($text=="🔧 Hisob tekshirish" and $cid==$admin){
file_put_contents("admin.txt","result");
bot("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchini ID raqamini kiriting:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($ss=="result" and $cid==$admin){
$dost = file_get_contents("pul/$cid.ref");
$hisob  = file_get_contents("pul/$cid.pul");
bot("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchi topildi ✅

Foydalanuvchi hisobi: $hisob so'm
Takliflari soni: $dost ta


$Bot_Name</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
unlink("admin.txt");
}


$ort=json_encode([
"resize_keyboard"=>true,
'keyboard'=>[
[['text'=>$orqa]],
]]);

if($text==$aloqa and get_ok($cid)==1){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"Xabaringizni qoldiring xar qanday turdagi xabar qabul qilinadi",
"parse_mode"=>"HTML",
'reply_markup'=>$ort,
]);
file_put_contents("step/$cid.step","help");
}

if($step=="help" and get_ok($cid)==1){
bot('forwardMessage',[
'chat_id'=>$admin,
'message_id'=>$mid,
'from_chat_id'=>$cid,
]);
sms($cid,"✅ Murojatingiz yetkazildi.",$menu);
unlink("step/$cid.step");
}
                            
$r_id = $update->message->reply_to_message->forward_from->id;
if($cid==$admin){
bot('copyMessage',[
'chat_id'=>$r_id,
'message_id'=>$mid,
'from_chat_id'=>$admin,
]);
}


$ss=file_get_contents("admin.txt");
if($text=="➕ UZS berish" and $cid==$admin){
file_put_contents("admin.txt","coin");
bot("sendMessage",[
"chat_id"=>$admin,
"text"=>"Foydalanuvchi hisobini nechi UZS-ga toʻldirmoqchisiz:",
"parse_mode"=>"html",
"reply_markup"=>$bosh,
]);
}

if($ss=="coin" and $cid==$admin){
file_put_contents("adminpul.coin",$text);
bot("sendMessage",[
"chat_id"=>$admin,
"text"=>"Foydalanuvchi ID raqamini kiriting:",
"parse_mode"=>"html",
"reply_markup"=>$bosh,
]);
unlink("admin.txt");
file_put_contents("admin.txt","pay");
 }


if($ss=="pay" and $cid==$admin){
$summa = file_get_contents("adminpul.coin");
$sum =  file_get_contents("pul/$text.pul");
$jami = $sum + $summa;
file_put_contents("pul/$text.pul","$jami");
bot("sendMessage",[
   "chat_id"=>$text,
          "text"=>"
💰 Sizning hisobingiz admin tomonidan $summa UZS-ga toʻldirildi!

Hozirgi hisobingiz: $jami UZS",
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
if($text=="➖ UZS ayirish" and $cid==$admin){
file_put_contents("admin.txt","coin1");
bot("sendMessage",[
"chat_id"=>$admin,
"text"=>"Foydalanuvchi hisobidan qancha UZS ayirmoqchisiz:",
"parse_mode"=>"html",
"reply_markup"=>$bosh,
]);
}

if($ss=="coin1" and $cid==$admin){
file_put_contents("adminpul.coin",$text);
bot("sendMessage",[
"chat_id"=>$admin,
"text"=>"Foydalanuvchi ID raqamini kiriting:",
"parse_mode"=>"html",
"reply_markup"=>$bosh,
]);
unlink("admin.txt");
file_put_contents("admin.txt","pay1");
 }


if($ss=="pay1" and $cid==$admin){
$summa = file_get_contents("adminpul.coin");
$sum =  file_get_contents("pul/$text.pul");
$jami = $sum - $summa;
$okminus=file_put_contents("pul/$text.pul","$jami");
bot("sendMessage",[
   "chat_id"=>$text,
          "text"=>"
💰 Sizning hisobingizdan admin tomonidan $summa UZS ayirildi!

Hozirgi hisobingiz: $jami UZS",
]);
}
if($okminus){
bot("sendMessage",[
"chat_id"=>$admin,
"text"=>"✅ Foydalanuvchi balansidan $summa UZS ayirildi!",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
unlink("admin.txt");
unlink("adminpul.txt");
}



//telegram 
$tg_new=json_encode([
'inline_keyboard'=>[
[['text'=>"[👍 ][0%] Reaksiyasi [$r_a Rubl]",'callback_data'=>"new=20=??=$r_a"]],
[['text'=>"[👎 ][0%] Reaksiyasi [$r_a Rubl]",'callback_data'=>"new=19=👎=$r_a"]],
[['text'=>"[🎲][0%] Random reaksiyalar [$r_b Rubl]",'callback_data'=>"new=16=🎲=$r_b"]],
[['text'=>"[❤][0%] Reaksiyasi [$r_a Rubl]",'callback_data'=>"new=17=❤=$r_a"]],
[['text'=>"[🔥][0%] Reaksiyasi [$r_a Rubl]",'callback_data'=>"new=20=🔥=$r_a"]],
[['text'=>$orqa,'callback_data'=>"ort"]],
]]);

$tg_pm=json_encode([
'inline_keyboard'=>[
[['text'=>"👁⏰ Arzon ko'rishlar [$t_pm1 Rubl]",'callback_data'=>"new=11=👁⏰ Oddiy ko’rishlar=$t_pm1"]],
/*[['text'=>"👁⚡️ Tezkor ko’rishlar [$t_pm2 Rubl]",'callback_data'=>"new=23=👁⚡️ Tezkor ko’rishlar=$t_pm2"]],*/
[['text'=>$orqa,'callback_data'=>"ort"]],
]]);

$tg_odam=json_encode([
'inline_keyboard'=>[
[['text'=>"🤵 Arzon obunachi [$t_o Rubl]",'callback_data'=>"new=1=🤵 Arzon obunachi [$t_o Rubl]=$t_o"]],
[['text'=>"🤵 Usa obunachi [$t_a Rubl]",'callback_data'=>"new=1=🤵 Usa obunachi [$t_a Rubl]=$t_a"]],
[['text'=>"🤵 Tezkor obunachi [$t_e Rubl]",'callback_data'=>"new=1=🤵 Tezkor obunachi [$t_e Rubl]=$t_e"]],
[['text'=>"🤵 Rus obunachi [$t_i Rubl]",'callback_data'=>"new=1=🤵 Rus obunachi [$t_i Rubl]=$t_i"]],
[['text'=>"🤵 Arab obunachi [$t_t Rubl]",'callback_data'=>"new=1=?? Arab obunachi [$t_t Rubl]=$t_t"]],
[['text'=>"🤵Chiqmaydigan obunachi [$t_ch Rubl]",'callback_data'=>"new=1=🤵 Chiqmaydigan obunachi [$t_ch Rubl]=$t_ch"]],
[['text'=>$orqa,'callback_data'=>"ort"]],
]]);

$tg=json_encode([
"inline_keyboard"=>[
[['text'=>" 👤 Obunachilar",'callback_data'=>"tg=mem=👤 Obunachilar"]],
[['text'=>" 💥 Reaksiyalar",'callback_data'=>"tg=new=💥 Reaksiyalar"]],
[['text'=>" 🗨 Ko’rishlar",'callback_data'=>"tg=pm=🗨 Ko’rishlar"]],
/*[['text'=>"📊 So’rovnomaga ovozlar [$poll Rubl]",'callback_data'=>"tg=pol=24=📊 So’rovnomaga ovozlar"]],*/
[['text'=>$orqa,'callback_data'=>"ort"]],
]
]);
//telegram

$yt=json_encode([
"inline_keyboard"=>[
[['text'=>"👤  Obunachilar [$y_o Rubl]",'callback_data'=>"new=10=🤵 Obunachilar=$y_o"]],
[['text'=>"🗨 Ko’rishlar [$y_p Rubl]",'callback_data'=>"new=14=👁 Ko’rishlar=$y_p"]],
/*[['text'=>"Like [👍] [$y_l Rubl]",'callback_data'=>"new=17=Like [👍]=$y_l"]],
[['text'=>"DisLike [👎] [$y_d Rubl]",'callback_data'=>"new=18=DisLike [👎]=$y_d"]],*/
[['text'=>$orqa,'callback_data'=>"ort"]],
]
]);

$ins_odam=json_encode([
'inline_keyboard'=>[
[['text'=>"🤵 Arzon obunachi [15~34%] [$i_o Rubl]",'callback_data'=>"new=7=🤵 Arzon obunachi [15~34%] [$i_o Rubl]=$i_o"]],
[['text'=>"🤵 Tezkor obunachi [5~17%] [$i_t Rubl]",'callback_data'=>"new=8=🤵 Tezkor obunachi [5~17%] [$i_t Rubl]=$i_t"]],
[['text'=>$orqa,'callback_data'=>"ort"]],
]
]);

$insta=json_encode([
"inline_keyboard"=>[
[['text'=>"🤵  Obunachilar",'callback_data'=>"tg=inst=🤵 Obunachi"]],
/*[['text'=>"👁 Ko’rishlar [$i_p Rubl]",'callback_data'=>"new=12=👁 Ko’rishlar=$i_p"]],*/
/*[['text'=>"Like [👍] [$i_i Rubl]",'callback_data'=>"new=21=Like [??]=$i_i"]],*/
[['text'=>$orqa,'callback_data'=>"ort"]],
]
]);

$tt=json_encode([
"inline_keyboard"=>[
[['text'=>"🤵  Obunachilar [$tt_o Rubl]",'callback_data'=>"new=9=?? Obunachi=$tt_o"]],
[['text'=>"👁 Ko’rishlar [$tt_p Rubl]",'callback_data'=>"new=13=👁 Ko’rishlar=$tt_p"]],
/*[['text'=>"Like [👍] [$tt_l Rubl]",'callback_data'=>"new=22=Like [👍]=$tt_l"]],*/
[['text'=>$orqa,'callback_data'=>"ort"]],
]
]);

$tarmoq=json_encode([
'inline_keyboard'=>[
[['text'=>"🔵 Telegram",'callback_data'=>"tarmoq=Telegram"],['text'=>"🔴 Instagram",'callback_data'=>"tarmoq=Instagram"]],
/*[['text'=>"🔐 VIP status",'callback_data'=>"tarmoq=buyurtmaqil"],*/[['text'=>"⚫ TikTok",'callback_data'=>"tarmoq=TikTok"]],
]
]);

if($data=="ort"){
del($callcid,$callmid);
sms($callcid,"📱 Ijtimoiy tarmoqlarni tanlang",$tarmoq);

}


if($data=="back"){
del($callcid,$callmid);
sms($callcid,"🏘️ Bosh menu",$menu);
unlink("step/$callcid.step");
unlink("step/$callcid.url");
unlink("step/$callcid.start");
unlink("step/$callcid.id");
}

if($text=="🤖 Bot yasash1🛠" and get_ok($cid)==1){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>?? Ijtimoiy tarmoqlarni tanlang</b>",
'reply_markup'=>$tarmoq,
'parse_mode'=>"html",
]);
}

$r=["🔥","👍","🎉","🤩","⚡️","🥳","🤝"];
$r2=array_rand($r);
$like=$r[$r2];

if((stripos($data,"tarmoq=")!==false and get_ok($callcid)==1)){
$xizmat=explode("=",$data)[1];
if($xizmat=="Telegram"){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"$like $xizmat tarmog‘ini tanladingiz endi xizmatlarni tanlang",
"reply_markup"=>$tg,
]);
}else{	
if($xizmat=="Instagram") {
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"$like $xizmat tarmog’ini tanladingiz endi xizmatlarni tanlang",
'reply_markup'=>$insta,
]);
}else{
if($xizmat=="YouTube") {
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"$like $xizmat tarmog’ini tanladingiz endi xizmat turini tanlang",
'reply_markup'=>$yt,
]);
}else{
if($xizmat=="TikTok") {
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"$like $xizmat tarmog’ini tanladingiz endi xizmat turini tanlang",
'reply_markup'=>$tt,
]);
}
}
}
}
}
if($data == "buyurtmaqil"){
bot ('answerCallbackQuery', [
'callback_query_id'=>$callid,
'text'=>"📂 Xizmatlar qo'shilmagan",
'parse_mode'=>'html',
'show_alert'=>false,
]);
}


if((stripos($data,"tg=")!==false and get_ok($callcid)==1)){
$ty=explode("=",$data)[1];
$xizmat=explode("=",$data)[2];
$xizmat2=explode("=",$data)[3];
if($ty=="mem"){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"$xizmat bo’limi tanlandi xizmat turini tanlang",
'reply_markup'=>$tg_odam,
]);
}else{
if($ty=="new"){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"$like $xizmat turlarini tanlang",
'reply_markup'=>$tg_new,
]);
}else{
if($ty=="pm"){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"$like $xizmat turlarini tanlang",
"reply_markup"=>$tg_pm,
]);
}else{
if($ty=="pol") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like $xizmat2 bo’limi tanlandi

➖ Minimal: 15 ta

➕ Maksimal: 10000 ta

🔢 Xizmat ID: $xizmat

🔗 So’rovnoma manzilini yuboring

📋 Namuna: https://t.me/...

⏳ Boshlanishi: 15~30-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","poll_1");
save_id($callcid,$xizmat);
}else{
if($ty=="inst"){
bot('editMessageText',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"$like $xizmat turlarini tanlang",
"reply_markup"=>$ins_odam,
]);
}
}
}
}
}
}
//tayyor
if($step=="poll_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://t.me/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 So’rovnoma: $text

📊 Ovoz olish uchun so‘rovnomadagi ovoz raqamini yuboring

📋 Masalan: 3 yoki 4
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","poll_2");
}
}

if($step=="poll_2" and get_ok($cid)==1){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=$poll/1000;
$poll = $hisob / $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 So’rovnoma: ".file_get_contents("step/$cid.url")."

📊 Ovoz raqami: $text

🗣 Qancha ovoz kerak?

➖ Minimal: 15 ta
➕ Maksimal: 10000 ta

📝 Ovozlar miqdorini yuboring 

🔢 Siz olishingiz mumkin: $poll ta ovoz

📋 Masalan: 20 yoki 300",
]);
file_put_contents("step/$cid.start",$text);
file_put_contents("step/$cid.step","poll_3");
}
}
if($step=="poll_3" and get_ok($cid)==1){
if($text>=15 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=$poll/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 So’rovnoma: ".file_get_contents("step/$cid.url")."

📊 Ovoz raqami: ".file_get_contents("step/$cid.start")."

📝 Ovozlar miqdori: $text

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta ovoz

🔢 1000 ta ovoz == $poll UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"polll=$text=$link=$miqdor=$ids=".$poll.""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 15 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}
//tayyor

//Telegram
if((stripos($data,"new=")!==false and get_ok($callcid)==1)){
$id=explode("=",$data)[1];
$xizmat=explode("=",$data)[2];
$narxi=explode("=",$data)[3];
if($id=="15") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"

$like $xizmat Reaksiyasi tanlandi

➖ Minimal: 15 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Post manzilini yuboring

📋 Namuna: `https://t.me/...`

⏳ Boshlanishi: 2 ~ 5-daqiqa",
"reply_markup"=>$ort,'parse_mode'=>"MarkDown",
]);
file_put_contents("step/$callcid.step","like_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="16") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like $xizmat Reaksiyasi tanlandi

➖ Minimal: 15 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Post manzilini yuboring

?? Namuna: https://t.me/...

⏳ Boshlanishi: 2~5-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","dislike_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="17") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like $xizmat Random reaksiyalar tanlandi

➖ Minimal: 15 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Podt manzilini yuboring

📋 Namuna: https://t.me/...

⏳ Boshlanishi: 2~5-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","rand_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="18") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like $xizmat Reaksiya tanlandi

➖ Minimal: 15 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Post manzilini yuboring

📋 Namuna: https://t.me/...

⏳ Boshlanishi: 15~30-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","love_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="19") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like $xizmat Reaksiya tanlandi

➖ Minimal: 15 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Post manzilini yuboring

📋 Namuna: https://t.me/...

⏳ Boshlanishi: 15~30-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","love_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="20") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like $xizmat Reaksiya tanlandi

➖ Minimal: 15 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Post manzilini yuboring

📋 Namuna: https://t.me/...

⏳ Boshlanishi: 15~30-daqiqa",
"reply_markup"=>$ort,
]);

file_put_contents("step/$callcid.step","muz_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="9") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like Tiktok $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 TikTok manzilini yuboring

📋 Namuna: https://tiktok.com/...

⏳ Boshlanishi: 15~30-daqiqa",
"reply_markup"=>$ort,
]);/*
file_put_contents("step/$callcid.step","muz_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="22") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like Tiktok $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 TikTok manzilini yuboring

📋 Namuna: https://tiktok.com/...

⏳ Boshlanishi: 15~30-daqiqa",
"reply_markup"=>$ort,
]);*/
file_put_contents("step/$callcid.step","tiktok_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="1") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like Telegram $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Telegram manzilini yuboring

📋 Namuna: https://t.me/...

⏳ Boshlanishi: 15~30-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","tgarzon_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="1") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like Telegram $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

?? 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Telegram manzilini yuboring

📋 Namuna: https://t.me/...

⏳ Boshlanishi: 15~30-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","tgeron_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="1") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like Telegram $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Telegram manzilini yuboring

📋 Namuna: https://t.me/...

⏳ Boshlanishi: 30~57-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","tgeng_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="1") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like Telegram $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Telegram manzilini yuboring

📋 Namuna: https://t.me/...

⏳ Boshlanishi: 5~27-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","tgtez_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="10") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like YouTube $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 YouTube manzilini yuboring

📋 Namuna: https://youtube.com/...

⏳ Boshlanishi: 10~43-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","yt_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="14") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like YouTube $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 YouTube manzilini yuboring

📋 Namuna: https://youtube.com/...

⏳ Boshlanishi: 10~23-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","ytpm_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="17") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like YouTube $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 YouTube manzilini yuboring

📋 Namuna: https://youtube.com/...

⏳ Boshlanishi: 15~47-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","ytlike_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="18") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like YouTube $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 YouTube manzilini yuboring

📋 Namuna: https://youtube.com/...

⏳ Boshlanishi: 14~43-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","ytdislike_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="7") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like Instagram $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Instagram manzilini yuboring

📋 Namuna: https://instagram.com/...

⏳ Boshlanishi: 15~33-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","insoddiy_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="8") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like Instagram $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Instagram manzilini yuboring

📋 Namuna: https://instagram.com/...

⏳ Boshlanishi: 15~33-daqiqa",
"reply_markup"=>$ort,
]);/*
file_put_contents("step/$callcid.step","instez_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="21") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like Instagram $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Instagram manzilini yuboring

📋 Namuna: https://instagram.com/...

⏳ Boshlanishi: 5~7-daqiqa",
"reply_markup"=>$ort,
]);*/
file_put_contents("step/$callcid.step","instapm_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="12") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like Instagram $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Instagram manzilini yuboring

📋 Namuna: https://instagram.com/...

⏳ Boshlanishi: 5~8-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","instalike_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="13") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like TikTok $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 TikTok manzilini yuboring

📋 Namuna: https://vm.tiktok.com/...

⏳ Boshlanishi: 5~20-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","ttlike_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="9") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like TikTok $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Instagram manzilini yuboring

📋 Namuna: https://vm.tiktok.com/...

⏳ Boshlanishi: 10~42-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","ttpm_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="1") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like Telegram $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 telegram manzilini yuboring

📋 Namuna: https://t.me/...

⏳ Boshlanishi: 12~32-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","tgpm_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="1") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like Telegram $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Telegram manzilini yuboring

📋 Namuna: https://t.me/...

⏳ Boshlanishi: 10~20-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","tgtezpm_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}else{
if($id=="11") {
del($callcid,$callmid);
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
$like Telegram $xizmat  tanlandi

➖ Minimal: 500 ta

➕ Maksimal: 10000 ta

🔢 1000 ta == $narxi UZS

🔢 Xizmat ID: $id

🔗 Telegram manzilini yuboring

📋 Namuna: https://t.me/...

⏳ Boshlanishi: 10~12-daqiqa",
"reply_markup"=>$ort,
]);
file_put_contents("step/$callcid.step","tgchiqmaydi_1");
save_id($callcid,$id);
save_money($callcid,$narxi);
}
}
}
}
}
}
}
}
}
}
}
}
}
}
}
}
}
}
}
}
}
}
}
}



//👍 Reaksiyasi
if($step=="like_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://t.me/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👍 Reaksiyasini olish uchun reaksiya miqdorini yuboring

💳 1K(1000) ta reaksiya narxi ".get_money($cid)." UZS

?? Masalan: 3 yoki 4
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","like_2");
}
}

if($step=="like_2" and get_ok($cid)==1){
if($text>=15 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 Reaksiya miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta reaksiya

🔢 1000 ta Reaksiya == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 15 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}
//👍 Reaksiyasi

//👎 Reaksiyasi
if($step=="dislike_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://t.me/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👎 Reaksiyasini olish uchun reaksiya miqdorini yuboring

💳 1K(1000) ta reaksiya narxi ".get_money($cid)." UZS

📋 Masalan: 3 yoki 4
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","dislike_2");
}
}

if($step=="dislike_2" and get_ok($cid)==1){
if($text>=15 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 Reaksiya miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta reaksiya

🔢 1000 ta Reaksiya == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 15 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}
//👎 Reaksiyasi

//🎲 random reaksiyalari
if($step=="rand_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://t.me/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

?? Reaksiyasini olish uchun reaksiya miqdorini yuboring

💳 1K(1000) ta reaksiya narxi ".get_money($cid)." UZS

📋 Masalan: 3 yoki 4
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","rand_2");
}
}

if($step=="rand_2" and get_ok($cid)==1){
if($text>=15 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 Reaksiya miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta reaksiya

🔢 1000 ta Reaksiya == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 15 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}
//🎲 random Reaksiyasi

//❤ Reaksiyasi
if($step=="love_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://t.me/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

❤ Reaksiyasini olish uchun reaksiya miqdorini yuboring

💳 1K(1000) ta reaksiya narxi ".get_money($cid)." UZS

📋 Masalan: 3 yoki 4
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","love_2");
}
}

if($step=="love_2" and get_ok($cid)==1){
if($text>=15 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 Reaksiya miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta reaksiya

🔢 1000 ta Reaksiya == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 15 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}
//❤ reaksiyasi

//🎉 Reaksiyasi
if($step=="muz_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://t.me/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

🎉 Reaksiyasini olish uchun reaksiya miqdorini yuboring

💳 1K(1000) ta reaksiya narxi ".get_money($cid)." UZS

📋 Masalan: 3 yoki 4
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","muz_2");
}
}

if($step=="muz_2" and get_ok($cid)==1){
if($text>=15 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 Reaksiya miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta reaksiya

🔢 1000 ta Reaksiya == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 15 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//tiktok obunachi
if($step=="tiktok_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha obunachi kerak kiriting

💳 1K(1000) ta obunachi narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","tiktok_2");
}
}

if($step=="tiktok_2" and get_ok($cid)==1){
if($text>=100 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 obunachi miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta obunachi

🔢 1000 ta obunachi == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//tiktok obunachi

//arzon obunachi
if($step=="tgarzon_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://t.me/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha obunachi kerak kiriting

💳 1K(1000) ta obunachi narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","tgarzon_2");
}
}

if($step=="tgarzon_2" and get_ok($cid)==1){
if($text>=100 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 obunachi miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta obunachi

?? 1000 ta obunachi == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//arzon obunachi

//eron obunachi
if($step=="tgeron_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://t.me/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha obunachi kerak kiriting

💳 1K(1000) ta obunachi narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","tgeron_2");
}
}

if($step=="tgeron_2" and get_ok($cid)==1){
if($text>=500 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 obunachi miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta obunachi

🔢 1000 ta obunachi == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//eron obunachi

//ingliz obunachi
if($step=="tgeng_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://t.me/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha obunachi kerak kiriting

💳 1K(1000) ta obunachi narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","tgeng_2");
}
}

if($step=="tgeng_2" and get_ok($cid)==1){
if($text>=500 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 obunachi miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta obunachi

🔢 1000 ta obunachi == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//ingliz obunachi

//tezkor obunachi
if($step=="tgtez_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://t.me/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha obunachi kerak kiriting

💳 1K(1000) ta obunachi narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","tgtez_2");
}
}

if($step=="tgtez_2" and get_ok($cid)==1){
if($text>=500 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 obunachi miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta obunachi

?? 1000 ta obunachi == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//tezkor obunachi


//youtube obunachi
if($step=="yt_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://youtube.com/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha obunachi kerak kiriting

💳 1K(1000) ta obunachi narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","yt_2");
}
}

if($step=="yt_2" and get_ok($cid)==1){
if($text>=500 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 obunachi miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta obunachi

🔢 1000 ta obunachi == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//youtube obunachi

//youtube pm
if($step=="ytpm_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://youtube.com/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha korish kerak kiriting

💳 1K(1000) ta korish narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","ytpm_2");
}
}

if($step=="ytpm_2" and get_ok($cid)==1){
if($text>=500 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 korish miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta korish

🔢 1000 ta korish == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//youtube pm

//yutub like
if($step=="ytlike_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://youtube.com/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha like kerak kiriting

💳 1K(1000) ta like narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","ytlike_2");
}
}

if($step=="ytlike_2" and get_ok($cid)==1){
if($text>=500 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 like miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta like

🔢 1000 ta like == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//yutub like

//yutub dislike
if($step=="ytdislike_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://youtube.com/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha dislike kerak kiriting

💳 1K(1000) ta dislike narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","ytdislike_2");
}
}

if($step=="ytdislike_2" and get_ok($cid)==1){
if($text>=500 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 dislike miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta dislike

🔢 1000 ta dislike == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//yutub dislike

//ins oddiy obunachi
if($step=="insoddiy_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://instagram.com/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha obunachi kerak kiriting

💳 1K(1000) ta obunachi narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","insoddiy_2");
}
}

if($step=="insoddiy_2" and get_ok($cid)==1){
if($text>=500 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 obunachi miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta obunachi

🔢 1000 ta obunachi == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//ins oddiy obunachi

//ins tez obunachi
if($step=="instez_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://instagram.com/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha obunachi kerak kiriting

💳 1K(1000) ta obunachi narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","instez_2");
}
}

if($step=="instez_2" and get_ok($cid)==1){
if($text>=500 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 obunachi miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta obunachi

🔢 1000 ta obunachi == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//ins tez obunachi

//insta pm
if($step=="instapm_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://instagram.com/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha krish kerak kiriting

💳 1K(1000) ta korish narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","instapm_2");
}
}

if($step=="instapm_2" and get_ok($cid)==1){
if($text>=500 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 korish miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta korish

🔢 1000 ta obunachi == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//insta pm

//insta like
if($step=="instalike_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://instagram.com/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha like kerak kiriting

💳 1K(1000) ta like narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","instalike_2");
}
}

if($step=="instalike_2" and get_ok($cid)==1){
if($text>=500 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 like miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta like

🔢 1000 ta like == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
?? Qayta urining",
]);
}
}

//insta like

//tiktok like
if($step=="ttlike_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha Ko'rishlar kerak kiriting

💳 1K(1000) ta like narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","ttlike_2");
}
}

if($step=="ttlike_2" and get_ok($cid)==1){
if($text>=500 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 like miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta like

🔢 1000 ta like == ".get_money($cid)." UZS

?? Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//tiktok like

//insta like
if($step=="ttpm_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha ko’rish kerak kiriting

💳 1K(1000) ta like narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","ttpm_2");
}
}

if($step=="ttpm_2" and get_ok($cid)==1){
if($text>=500 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 korish miqdori: $text

?? Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta ko’rish

🔢 1000 ta ko’rish == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//tiktok korish

//tg pm oddiy
if($step=="tgpm_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://t.me/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha korish kerak kiriting

💳 1K(1000) ta korish narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","tgpm_2");
}
}

if($step=="tgpm_2" and get_ok($cid)==1){
if($text>=500 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 korish miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta korish

🔢 1000 ta korish == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//tg pm oddiy

//tg tez pm
if($step=="tgtezpm_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://t.me/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha korish kerak kiriting

💳 1K(1000) ta korish narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","tgtezpm_2");
}
}

if($step=="tgtezpm_2" and get_ok($cid)==1){
if($text>=500 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 korish miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta korish

🔢 1000 ta korish == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//tg tez pm 

//tg chiqmaydigan odam
if($step=="tgchiqmaydi_1" and get_ok($cid)==1){
if(mb_stripos($text,"https://t.me/")!==false){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: $text

👤 Qancha obunachi kerak kiriting

💳 1K(1000) ta obunachi narxi ".get_money($cid)." UZS

📋 Masalan: 100 yoki 400...
",
]);
file_put_contents("step/$cid.url",$text);
file_put_contents("step/$cid.step","tgchiqmaydi_2");
}
}

if($step=="tgchiqmaydi_2" and get_ok($cid)==1){
if($text>=500 and $text<=10000){
if(is_numeric($text)){
$hisob =  file_get_contents("pul/$cid.pul");
$s=get_money($cid)/1000;
$poll2 = $hisob / $s;
$link=file_get_contents("step/$cid.url");
$miqdor=file_get_contents("step/$cid.start");
$ids=get_id($cid);
$s=get_money($cid)/1000;
$k = $text * $s;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
🔗 Havola: ".file_get_contents("step/$cid.url")."

📝 obunachi miqdori: $text

🤝 Sizdan yechib olinadi $k UZS

🔢 Siz olishingiz mumkin: ".floor($poll2)." ta obunachi

🔢 1000 ta obunachi == ".get_money($cid)." UZS

🗄 Malumotlar to‘g‘ri bo‘lsa buyurtmani tasdiqlang",
"reply_markup"=>json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"order=$text=$link=$ids=".get_money($cid).""],['text'=>"❌ Bekor qilish",'callback_data'=>"back"]],
]
]),
]);
}
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"
❌ Xatolik mavjud
➖ Minimal: 100 ta
➕ Maksimal: 10000 ta
📋 Qayta urining",
]);
}
}

//tg chiqmaydigan odam




















if((stripos($data,"order=")!==false and get_ok($callcid)==1)){
del($callcid,$callmid);
$miqdor=explode("=",$data)[1];
$link=explode("=",$data)[2];
$order=explode("=",$data)[3];
$narxi1=explode("=",$data)[4];
$sumid =  file_get_contents("pul/$callcid.pul");
$s=$narxi1 / 1000;
$max = $sumid / $s;
$maxmember = floor($max);
if($maxmember>=$miqdor){
$order_id=json_decode(file_get_contents("https://samvlogs04.myxvest.ru/api/?kalit=$my_key&id=$order&manzil=$link&miqdor=$miqdor"),1);
$order_name=$order_id["xizmat"];
$order_id=$order_id["buyurtma"];
if($order_id!=null){
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
✅ Buyurtma qabul qilindi

📱 Buyurtma IDsi: $order_id

📝 Buyurtma turi: $order_name

🗄 Xizmat IDsi: $order",
"reply_markup"=>$menu,
]);
$sumid =  file_get_contents("pul/$callcid.pul");
$s=$narxi1/1000;
$pluscoin = $miqdor * $s;
$coinplus = $sumid - $pluscoin;
file_put_contents("pul/$callcid.pul","$coinplus");
unlink("step/$callcid.step");
unlink("step/$callcid.url");
unlink("step/$callcid.start");
unlink("step/$callcid.id");
}else{
bot('answerCallBackQuery',[
'callback_query_id'=>$update->callback_query->id,
'text'=>"😞 Xatolik yuz berdi",
"show_alert"=>true,
]);
sms($callcid,"🏘️ Bosh menu",$menu);
unlink("step/$callcid.step");
unlink("step/$callcid.url");
unlink("step/$callcid.start");
unlink("step/$callcid.id");
}
}else{
bot('answerCallbackQuery',[
'callback_query_id'=>$update->callback_qury->id,
'text'=>"😞 Mablag’ yetarli emas",
'show_alert'=>1,
]);
unlink("step/$callcid.step");
unlink("step/$callcid.url");
unlink("step/$callcid.start");
unlink("step/$callcid.id");
}
}

if((stripos($data,"polll=")!==false and get_ok($callcid)==1)){
del($callcid,$callmid);
$miqdor=explode("=",$data)[1];
$link=explode("=",$data)[2];
$soni=explode("=",$data)[3];
$order=explode("=",$data)[4];
$narxi1=explode("=",$data)[5];
$sumid =  file_get_contents("pul/$callcid.pul");
$s=$narxi1 / 1000;
$max = $sumid / $s;
$maxmember = floor($max);
if($maxmember>=$miqdor){
$order_id=json_decode(file_get_contents("https://samvlogs04.myxvest.ru/api/?kalit=$my_key&id=$order&manzil=$link&javob_raqami=$soni&miqdor=$miqdor"),1);
$order_name=$order_id["xizmat"];
$order_id=$order_id["buyurtma"];
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
✅ Buyurtma qabul qilindi

📱 Buyurtma IDsi: $order_id

📝 Buyurtma turi: $order_name

🗄 Xizmat IDsi: $order",
"reply_markup"=>$menu,
]);
$sumid =  file_get_contents("pul/$callcid.pul");
$s=$poll/1000;
$pluscoin = $miqdor * $s;
$coinplus = $sumid - $pluscoin;
file_put_contents("pul/$callcid.pul","$coinplus");
unlink("step/$callcid.step");
unlink("step/$callcid.url");
unlink("step/$callcid.start");
unlink("step/$callcid.id");
}else{
bot('answerCallBackQuery',[
'callback_query_id'=>$update->callback_query->id,
'text'=>"$narxi 😞 Mablag’ yetarli emas",
"show_alert"=>true,
]);
sms($callcid,"🏘️ Bosh menu",$menu);
unlink("step/$callcid.step");
unlink("step/$callcid.url");
unlink("step/$callcid.start");
unlink("step/$callcid.id");
}
}*/

if((stripos($data,"order=")!==false and get_ok($callcid)==1)){
del($callcid,$callmid);
$miqdor=explode("=",$data)[1];
$link=explode("=",$data)[2];
$order=explode("=",$data)[3];
$narxi1=explode("=",$data)[4];
$sumid =  file_get_contents("pul/$callcid.pul");
$s=$narxi1 / 1000;
$max = $sumid / $s;
$maxmember = floor($max);
if($maxmember>=$miqdor){
$order_id=json_decode(file_get_contents("https://samvlogs04.myxvest.ru/api/?kalit=$my_key&id=$order&manzil=$link&miqdor=$miqdor"),1);
$order_name=$order_id["xizmat"];
$order_id=$order_id["buyurtma"];
bot('sendMessage',[
'chat_id'=>$callcid,
'message_id'=>$callmid,
'text'=>"
✅ Buyurtma qabul qilindi

📱 Buyurtma IDsi: $order

📝 Buyurtma turi: $order_name

🗄 Xizmat IDsi: $order",
"reply_markup"=>$menu,
]);
$sumid =  file_get_contents("pul/$callcid.pul");
$s=$narxi1/1000;
$pluscoin = $miqdor * $s;
$coinplus = $sumid - $pluscoin;
file_put_contents("pul/$callcid.pul","$coinplus");
unlink("step/$callcid.step");
unlink("step/$callcid.url");
unlink("step/$callcid.start");
unlink("step/$callcid.id");
}else{
bot('answerCallBackQuery',[
'callback_query_id'=>$update->callback_query->id,
'text'=>"😞 Mablag' yetarli emas!",
"show_alert"=>true,
]);
sms($callcid,"🏘️ Bosh menu",$menu);
unlink("step/$callcid.step");
unlink("step/$callcid.url");
unlink("step/$callcid.start");
unlink("step/$callcid.id");
}
}