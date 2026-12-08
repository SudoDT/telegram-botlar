<?php
define('API_KEY','API_TOKEN');
$admin = "ADMIN_ID"; // admin idsi
$adminuser = "ADMIN_USER"; // admin user
$rasm = "Soatiladigan buyum rasimini yuboring"; // rasm yuborishi sorash txtsi
function del($nomi){
array_map('unlink', glob("step/$nomi.*"));
}
function put($fayl, $nima){
file_put_contents("$fayl", "$nima");
}
function pstep($cid,$zn){
file_put_contents("step/$cid.step",$zn);
}
function step($cid){
$step = file_get_contents("step/$cid.step");
$step += 1;
file_put_contents("step/$cid.step",$step);
}
function nextTx($cid,$txt){
$step = file_get_contents("step/$cid.txt");
file_put_contents("step/$cid.txt","$step\n\n$txt");
}
function ty($ch){
return bot('sendChatAction', [
'chat_id' => $ch,
'action' => 'typing',
]);
}

function joinchat($chatid){
    global $name, $cmid;
    $ch1 = file_get_contents("ch1.txt");
    $result = bot('getChatMember',[
    'chat_id'=>"@".$ch1."",
    'user_id'=>$chatid
    ])->result->status;
    if($result == "creator" or $result == "administrator" or $result == "member"){
        return true;
    } else {
        bot('deleteMessage',[
        'chat_id'=>"-100",        'message_id'=>$cmid
        ]); 
        bot('sendMessage',[
        'chat_id'=>$chatid,
        'text'=>"☑️ Xurmatli foydalanuvchi botda ishlashda muommolar bo'lmasligi uchun @KomilovOffical kanaliga A'zo bo'lishingiz kerak! Shundan so'ng Botni toʻliq ishlatishingiz mumkin!",
        'parse_mode'=>"html",
        'reply_markup'=>json_encode([
        'inline_keyboard'=>[
         [['text'=>"➕BotNews",'url'=>"https://t.me/$ch1"]],
        [['text'=>"➕Loyiha Dasturchilari",'url'=>"https://t.me/KomilovOffical"]],
        [['text'=>"✅ Tekshirish",'callback_data'=>"tekshir"]]
        ]
        ])
        ]);
        return false;
    }
}

function ACL($callbackQueryId, $text = null, $showAlert = false)
{
return bot('answerCallbackQuery', [
'callback_query_id' => $callbackQueryId,
'text' => $text,
'show_alert' => $showAlert,
]);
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

$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$cid = $message->chat->id;
$cidtyp = $message->chat->type;
$miid = $message->message_id;
$name = $message->chat->first_name;
$user = $message->from->username;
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
$step = file_get_contents("step/$cid.step");
$menu = file_get_contents("step/$cid.menu");
$stepe = file_get_contents("step/$cbid.step");
$menue = file_get_contents("step/$cbid.menu");
mkdir("step");

$otex = "❌ Бекор килиш";

$keys = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🏢 Uy"],['text'=>"🏠 Xovli"],],
[['text'=>"🚙 Avtomobil"],['text'=>"📱Telefon"],],
[['text'=>"📢 Boshqa e'lon"],['text'=>"📲Bog'lanish"],],
]
]);

$panel = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"📡Kanal sozlamalari"]],
[['text'=>"$otex"],],
]
]);

$kanal = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"📡Majburiy a'zo"]],
[['text'=>"$otex"],],
]
]);

$otmen = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"$otex"],],
]
]);

$manzil = json_encode(
['inline_keyboard' => [
[['callback_data' => "Бухоро Ш", 'text' => "Бухоро Ш"],['callback_data' => "Бухоро Т", 'text' => "Бухоро Т"],],
[['callback_data' => "Когон Ш", 'text' => "Когон Ш"],['callback_data' => "Когон Т", 'text' => "Когон Т"],],
[['callback_data' => "Жондор", 'text' => "Жондор"],['callback_data' => "Ромитан", 'text' => "Ромитан"],],
[['callback_data' => "Олот", 'text' => "Олот"],['callback_data' => "Пешку", 'text' => "Пешку"],],
[['callback_data' => "Коракул", 'text' => "Коракул"],['callback_data' => "Коравул Бозор", 'text' => "Коравул Бозор"],],
[['callback_data' => "Гиждувон", 'text' => "Гиждувон"],['callback_data' => "Шофиркон", 'text' => "Шофиркон"],],
[['callback_data' => "Вопкен", 'text' => "Вопкен"],],
]
]);

$tasdiq = json_encode(
['inline_keyboard' => [
[['callback_data' => "ok", 'text' => "Xa✅"],['callback_data' => "clear", 'text' => "Йук❌"],],
]
]);

if(isset($tx)){
ty($cid);
}

if($tx == "Админ билан богланиш"){
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"👇 Админ билан богланиш учун кнопкани босинг",
'reply_markup'=>json_encode(
['inline_keyboard' => [
[['url' => "telegram.me/$adminuser", 'text' => "Админ"],],
]
]),
]);
}

if($tx == "/start"){
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"Nima doatmoqchisiz tanlang👇🏻",
'reply_markup'=>$keys,
]);
}

// uy uchun
if($tx == "🏢 Uy"){
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Sarlavha kiriting:*
 _(масалан, 2 хонали уй сотилади)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
pstep($cid,"0");
put("step/$cid.menu","uy");
}

if($step == "0" and $menu == "uy"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ E'lon uchun qisqa izoh qoldiring:*
_(масалан, Евро ремонт, ҳамма шароитлар бор, 3-этажда) _",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
nextTx($cid, "📢 ".$tx);
step($cid);
}
}

if($step == "1" and $menu == "uy"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Narxni kiriting:*
_(масалан 35 000 000 ёки 15 000$)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
nextTx($cid, "✅ ".$tx);
step($cid);
}
}

if($step == "2" and $menu == "uy"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>$rasm,
]);
nextTx($cid, "💰 ".$tx);
step($cid);
}
}

$photo_id = $message->photo[1]->file_id;
if(isset($photo_id) and $step == "3" and $menu == "uy"){
put("step/$cid.photo","$photo_id");
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Telefon raqamini kiriting:*
_(+99891 2345678 шаклда)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
step($cid);
}

if($step == "3" and $menu == "uy" and isset($tx)){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>$rasm,
]);
}
}

if($step == "4" and $menu == "uy"){
if($tx == $otex){}else{
if(mb_stripos($tx,"+9989")!==false){
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Manzilni tanlang👇*",
'parse_mode'=>'markdown',
'reply_markup'=>$manzil,
]);
nextTx($cid, "📞 ".$tx);
step($cid);
}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Telefon raqamni kiriting:*
_(+99891 2345678 шаклда)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
}
}
}

if(isset($data) and $stepe == "5" and $menue == "uy"){
ACL($ida);
$baza = file_get_contents("step/$cbid.txt");
bot('sendMessage',[
'chat_id'=>$cbid,
'text'=>"<b>Endi e'lonni tasdiqlang:</b>$baza

📡 $data

👉 @KomilovOffical
",
'parse_mode'=>'html',
'reply_markup'=>$tasdiq,
]);
nextTx($cbid, "📡 ".$data);
step($cbid);
}

if($data == "ok" and $stepe == "6" and $menue == "uy"){
ACL($ida);
$photo = file_get_contents("step/$cbid.photo");
bot('sendPhoto',[
'chat_id'=>$admin,
'photo'=>$photo,
'caption'=>"Id: $cbid
Username: @$cbuser",
]);
$baza = file_get_contents("step/$cbid.txt");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Yangi e'lon keldi :</b>
Id: $cbid
Username: @$cbuser
<a href='tg://user?id=$cbid'>Zahiraviy lrofilga kirish</a><code>$baza

👉 @KomilovOffical</code>",
'parse_mode'=>'html',
]);
bot('sendMessage',[
'chat_id'=>$cbid,
'text'=>"✅ Сизнинг эълонингиз Админлариимиз томонидан кўриб чиқилади ва сизга мурожаат қилишади!",
'parse_mode'=>'html',
'reply_markup'=>$keys,
]);
del($cbid);
}

if(($tx == "/panel") and $cid == $admin){
    bot('deleteMessage',['chat_id'=>$cid,'message_id'=>$mid]);
    bot('sendMessage',[
    'chat_id'=>$admin,
    'text'=>"<b>👨‍💻Admin panelga xush kelibsiz.</b>",
    'parse_mode'=>"html",
    'reply_markup'=>$panel,
]);
}

// uy uchun e'lon tugadi

// xovli uchun
if($tx == "🏠 Xovli"){
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*🏠 Сарлавҳа киритинг:*
_(масалан, 2 хонали уй ҳовли, Ер, дача, котеж)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
pstep($cid,"0");
put("step/$cid.menu","xovli");
}

if($step == "0" and $menu == "xovli"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Ер майдонини киритинг:*
_(16 сотих)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
nextTx($cid, "🏠 ".$tx);
step($cid);
}
}

if($step == "1" and $menu == "xovli"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Қисқа маълумот*
_(Ҳолати яхши, Ҳужжат бор ...)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
nextTx($cid, "📐 ".$tx);
step($cid);
}
}

if($step == "2" and $menu == "xovli"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*💰Нархни киритинг:*
_(масалан 35 000 000 ёки 15 000$)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
nextTx($cid, "✅ ".$tx);
step($cid);
}
}

if($step == "3" and $menu == "xovli"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>$rasm,
]);
nextTx($cid, "💰 ".$tx);
step($cid);
}
}

if($step == "4" and $menu == "xovli" and isset($tx)){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>$rasm,
]);
}
}

$photo_id = $message->photo[1]->file_id;
if(isset($photo_id) and $step == "4" and $menu == "xovli"){
put("step/$cid.photo","$photo_id");
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Телефон номерни киритинг:*
_(+99891 2345678 шаклда)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
step($cid);
}

if($step == "5" and $menu == "xovli"){
if($tx == $otex){}else{
if(mb_stripos($tx,"+9989")!==false){
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Манзилни танланг👇*",
'parse_mode'=>'markdown',
'reply_markup'=>$manzil,
]);
nextTx($cid, "📞 ".$tx);
step($cid);
}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Телефон номерни киритинг:*
_(+99891 2345678 шаклда)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
}
}
}

if(isset($data) and $stepe == "6" and $menue == "xovli"){
ACL($ida);
$baza = file_get_contents("step/$cbid.txt");
bot('sendMessage',[
'chat_id'=>$cbid,
'text'=>"<b>Энди эълонни тасдиқланг:</b>$baza

📡 $data

👉 @KomilovOffical
",
'parse_mode'=>'html',
'reply_markup'=>$tasdiq,
]);
nextTx($cbid, "📡 ".$data);
step($cbid);
}

if($data == "ok" and $stepe == "7" and $menue == "xovli"){
ACL($ida);
$photo = file_get_contents("step/$cbid.photo");
bot('sendPhoto',[
'chat_id'=>$admin,
'photo'=>$photo,
'caption'=>"Id: $cbid
Username: @$cbuser",
]);
$baza = file_get_contents("step/$cbid.txt");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Янги эълон келди:</b>
Id: $cbid
Username: @$cbuser
<a href='tg://user?id=$cbid'>Захиравий профилга кириш</a><code>$baza

👉 @KomilovOffical</code>",
'parse_mode'=>'html',
]);
bot('sendMessage',[
'chat_id'=>$cbid,
'text'=>"✅ Сизнинг эълонингиз Админлариимиз томонидан кўриб чиқилади ва сизга мурожаат қилишади!",
'parse_mode'=>'html',
'reply_markup'=>$keys,
]);
del($cbid);
}
// xovli uchun e'lon tugadi


// telefon uchun
if($tx == "📱Telefon"){
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*📱 Телефон номи:*
_(Samsung Galaxy J1)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
pstep($cid,"0");
put("step/$cid.menu","tel");
}

if($step == "0" and $menu == "tel"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Қисқа маълумот*
_(Ҳолати яхши, Экран синган, Ҳужжат бор ...)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
nextTx($cid, "📱 ".$tx);
step($cid);
}
}

if($step == "1" and $menu == "tel"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*💰Нархни киритинг:*
_(масалан 35 000 000 ёки 15 000$)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
nextTx($cid, "⚙ ".$tx);
step($cid);
}
}

if($step == "2" and $menu == "tel"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>$rasm,
]);
nextTx($cid, "💰 ".$tx);
step($cid);
}
}

if($step == "3" and $menu == "tel" and isset($tx)){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>$rasm,
]);
}
}

$photo_id = $message->photo[1]->file_id;
if(isset($photo_id) and $step == "3" and $menu == "tel"){
put("step/$cid.photo","$photo_id");
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Телефон номерни киритинг:*
_(+99891 2345678 шаклда)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
step($cid);
}

if($step == "4" and $menu == "tel"){
if($tx == $otex){}else{
if(mb_stripos($tx,"+9989")!==false){
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Манзилни танланг👇*",
'parse_mode'=>'markdown',
'reply_markup'=>$manzil,
]);
nextTx($cid, "📞 ".$tx);
step($cid);
}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Телефон номерни киритинг:*
_(+99891 2345678 шаклда)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
}
}
}

if(isset($data) and $stepe == "5" and $menue == "tel"){
ACL($ida);
$baza = file_get_contents("step/$cbid.txt");
bot('sendMessage',[
'chat_id'=>$cbid,
'text'=>"<b>Энди эълонни тасдиқланг:</b>$baza

📡 $data

👉 @KomilovOffical
",
'parse_mode'=>'html',
'reply_markup'=>$tasdiq,
]);
nextTx($cbid, "📡 ".$data);
step($cbid);
}

if($data == "ok" and $stepe == "6" and $menue == "tel"){
ACL($ida);
$photo = file_get_contents("step/$cbid.photo");
bot('sendPhoto',[
'chat_id'=>$admin,
'photo'=>$photo,
'caption'=>"Id: $cbid
Username: @$cbuser",
]);
$baza = file_get_contents("step/$cbid.txt");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Янги эълон келди:</b>
Id: $cbid
Username: @$cbuser
<a href='tg://user?id=$cbid'>Захиравий профилга кириш</a><code>$baza

👉 @KomilovOffical</code>",
'parse_mode'=>'html',
]);
bot('sendMessage',[
'chat_id'=>$cbid,
'text'=>"✅ Сизнинг эълонингиз Админлариимиз томонидан кўриб чиқилади ва сизга мурожаат қилишади!",
'parse_mode'=>'html',
'reply_markup'=>$keys,
]);
del($cbid);
}
// telefon uchun e'lon tugadi


// moshina uchun
if($tx == "🚙 Avtomobil"){
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*🚙 Машина номини ва йилини киритинг:*
_(намуна: Спарк 2017йил)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
pstep($cid,"0");
put("step/$cid.menu","moshina");
}

if($step == "0" and $menu == "moshina"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*👣 Машина босиб ўтган масофани киритинг:*
_(намуна 5 000км)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
nextTx($cid, "🚙 ".$tx);
step($cid);
}
}

if($step == "1" and $menu == "moshina"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*⚙️ Машина ҳақида қисқача изоҳ қолдиринг:*
_(намуна: чап крела краска бўлган, балони янги)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
nextTx($cid, "👣 ".$tx);
step($cid);
}
}

if($step == "2" and $menu == "moshina"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*⛽️ Ёқилғи:*
_( Бензин, Пропан, Метан)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
nextTx($cid, "⚙ ".$tx);
step($cid);
}
}

if($step == "3" and $menu == "moshina"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*💰Нархни киритинг :*
_ (масалан 35 000 000 ёки 15 000$)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
nextTx($cid, "⛽️ ".$tx);
step($cid);
}
}

if($step == "4" and $menu == "moshina"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>$rasm,
]);
nextTx($cid, "💰 ".$tx);
step($cid);
}
}

if($step == "5" and $menu == "moshina" and isset($tx)){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>$rasm,
]);
}
}

$photo_id = $message->photo[1]->file_id;
if(isset($photo_id) and $step == "5" and $menu == "moshina"){
put("step/$cid.photo","$photo_id");
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Телефон номерни киритинг:*
_(+99891 2345678 шаклда)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
step($cid);
}

if($step == "6" and $menu == "moshina"){
if($tx == $otex){}else{
if(mb_stripos($tx,"+9989")!==false){
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Манзилни танланг👇*",
'parse_mode'=>'markdown',
'reply_markup'=>$manzil,
]);
nextTx($cid, "📞 ".$tx);
step($cid);
}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Телефон номерни киритинг:*
_(+99891 2345678 шаклда)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
}
}
}

if(isset($data) and $stepe == "7" and $menue == "moshina"){
ACL($ida);
$baza = file_get_contents("step/$cbid.txt");
bot('sendMessage',[
'chat_id'=>$cbid,
'text'=>"<b>Энди эълонни тасдиқланг:</b>$baza

📡 $data

👉 @KomilovOffical
",
'parse_mode'=>'html',
'reply_markup'=>$tasdiq,
]);
nextTx($cbid, "📡 ".$data);
step($cbid);
}

if($data == "ok" and $stepe == "8" and $menue == "moshina"){
ACL($ida);
$photo = file_get_contents("step/$cbid.photo");
bot('sendPhoto',[
'chat_id'=>$admin,
'photo'=>$photo,
'caption'=>"Id: $cbid
Username: @$cbuser",
]);
$baza = file_get_contents("step/$cbid.txt");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Янги эълон келди:</b>
Id: $cbid
Username: @$cbuser
<a href='tg://user?id=$cbid'>Захиравий профилга кириш</a><code>$baza

👉 @KomilovOffical</code>",
'parse_mode'=>'html',
]);
bot('sendMessage',[
'chat_id'=>$cbid,
'text'=>"✅ Сизнинг эълонингиз Админлариимиз томонидан кўриб чиқилади ва сизга мурожаат қилишади!",
'parse_mode'=>'html',
'reply_markup'=>$keys,
]);
del($cbid);
}
// moshina uchun e'lon tugadi

// boshqa e'lon
if($tx == "📢 Boshqa e'lon"){
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*📢 Сарлавҳа киритинг:*
_(Холоделник Samsung сотилади)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
pstep($cid,"0");
put("step/$cid.menu","boshqa");
}

if($step == "0" and $menu == "boshqa"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*✅ Эълон учун қисқа изоҳ қолдиринг:*
_(масалан, Ҳолати яхши, Корпус синган)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
nextTx($cid, "📢 ".$tx);
step($cid);
}
}

if($step == "1" and $menu == "boshqa"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*💰Нархни киритинг:*
_(масалан 35 000 000 ёки 15 000$)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
nextTx($cid, "✅ ".$tx);
step($cid);
}
}

if($step == "2" and $menu == "boshqa"){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>$rasm,
]);
nextTx($cid, "💰 ".$tx);
step($cid);
}
}

if($step == "3" and $menu == "boshqa" and isset($tx)){
if($tx == $otex){}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>$rasm,
]);
}
}

$photo_id = $message->photo[1]->file_id;
if(isset($photo_id) and $step == "3" and $menu == "boshqa"){
put("step/$cid.photo","$photo_id");
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Телефон номерни киритинг:*
_(+99891 2345678 шаклда)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
step($cid);
}

if($step == "4" and $menu == "boshqa"){
if($tx == $otex){}else{
if(mb_stripos($tx,"+9989")!==false){
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Манзилни танланг👇*",
'parse_mode'=>'markdown',
'reply_markup'=>$manzil,
]);
nextTx($cid, "📞 ".$tx);
step($cid);
}else{
bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"*☝️ Телефон номерни киритинг:*
_(+99891 2345678 шаклда)_",
'parse_mode'=>'markdown',
'reply_markup'=>$otmen,
]);
}
}
}

if(isset($data) and $stepe == "5" and $menue == "boshqa"){
ACL($ida);
$baza = file_get_contents("step/$cbid.txt");
bot('sendMessage',[
'chat_id'=>$cbid,
'text'=>"<b>Энди эълонни тасдиқланг:</b>$baza

📡 $data

👉 @KomilovOffical
",
'parse_mode'=>'html',
'reply_markup'=>$tasdiq,
]);
nextTx($cbid, "📡 ".$data);
step($cbid);
}

if($data == "ok" and $stepe == "6" and $menue == "boshqa"){
ACL($ida);
$photo = file_get_contents("step/$cbid.photo");
bot('sendPhoto',[
'chat_id'=>$admin,
'photo'=>$photo,
'caption'=>"Id: $cbid
Username: @$cbuser",
]);
$baza = file_get_contents("step/$cbid.txt");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>Янги эълон келди:</b>
Id: $cbid
Username: @$cbuser
<a href='tg://user?id=$cbid'>Захиравий профилга кириш</a><code>$baza

👉 @KomilovOffical</code>",
'parse_mode'=>'html',
]);
bot('sendMessage',[
'chat_id'=>$cbid,
'text'=>"✅ Сизнинг эълонингиз Админлариимиз томонидан кўриб чиқилади ва сизга мурожаат қилишади!",
'parse_mode'=>'html',
'reply_markup'=>$keys,
]);
del($cbid);
}

if($text=="📡Kanal sozlamalari" and $chatid==$admin){
bot('sendMessage',[
'chat_id'=>$cbid,
'text'=>"<b>🛠 Kanal parametrlari</b>",
'parse_mode'=>"html",
'reply_markup'=>$kanal,
]);
}

if($text=="📡Majburiy a'zo" and $chatid==$admin){
  bot('sendMessage',[
  'chat_id'=>$cbid,
  'text'=>"<b>Majburiy azolik kanallarni o'zgartirish uchun 
  /ch1-kanaluseri @ belgisini qoymasdan!</b>",
  'parse_mode'=>"html",
  'reply_markup'=>$panel,
  ]);
  }

  if(mb_stripos($text, "/ch1-")!==false){
    $m1 = explode("-",$text);
   $m2 = $m1[1];
   file_put_contents("ch1.txt","$m2");
   bot('sendMessage',[
  'chat_id'=>$admin,
  'text'=>"1-kanal @$m2 ga o'zgardi!",
   ]);
  }

  if($text=="🛠 To'lovlar kanali" and $chatid==$admin){
    typing($chatid);
    bot('sendMessage',[
    "chat_id"=>$chatid,
    "text"=>"<b>To'lovlar kanalini o'zgartirish uchun 
    kanal id raqamini yozing 
    Masalan!
    /set-1234567899</b>",
    "parse_mode"=>"html",
    "reply_markup"=>$panel,
    ]);
    }

    if(mb_stripos($text, "/set-")!==false){
      $m1 = explode("-",$text);
     $m2 = $m1[1];
     file_put_contents("ch4.txt","$m2");
     bot('sendMessage',[
    'chat_id'=>$admin,
    'text'=>"To'lovlar kanali ID raqami -100$m2 ga o'zgardi!",
     ]);
    }

// boshqa e'lon tugadi

if($tx == $otex or $data == "clear"){
ACL($ida);
del($cbid);
del($cid);
if(isset($tx)) $url = "$cid";
if(isset($data)) $url = "$cbid";
bot('sendMessage', [
'chat_id'=>$url,
'text'=>"Эълон бекор килинди",
'reply_markup'=>$keys,
]);
}
?>