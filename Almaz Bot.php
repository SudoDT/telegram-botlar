<?php
/*Ushbu kod: Mengaliyev Atxam (https://t.me/Coder_Atxam) tomonidan yozilgan. Iltimos, mualliflik huquqi hurmat qilinsin!*/
//kanal @PHP_Scriptlar_Uz
ob_start();
define("Atxam","API_TOKEN");
$admin = "ADMIN_ID";
$adminuser = "ADMIN_USER";
$botname = Atxam('getme',['bot'])->result->username;
$arays = array($arays,$admin);

function addstat($id){
    $check = file_get_contents("Atxam.bot");
    $rd = explode("n",$check);
    if(!in_array($id,$rd)){
        file_put_contents("Atxam.bot","n".$id,FILE_APPEND);
    }
}

function banstat($id){
    $check = file_get_contents("Atxam.ban");
    $rd = explode("n",$check);
    if(!in_array($id,$rd)){
        file_put_contents("Atxam.ban","n".$id,FILE_APPEND);
    }
}

function step($id,$value){
file_put_contents("Atxam/$id.step","$value");
}

function stepbot($id,$value){
file_put_contents("Atxambot/$id.step","$value");
}

function typing($chatid){ 
return Atxam("sendChatAction",[
"chat_id"=>$chatid,
"action"=>"typing",
]);
}

function joinchat($id){
     global $message_id,$referalsum,$firstname;
$ch1 = file_get_contents("ch1.txt");
     $ret = Atxam("getChatMember",[
         "chat_id"=>"@".$ch1."",
         "user_id"=>$id,
         ]);
$stat = $ret->result->status;
$ch2 = file_get_contents("ch2.txt");
$rets = Atxam("getChatMember",[
         "chat_id"=>"@".$ch2."",
         "user_id"=>$id,
         ]);
$stats = $rets->result->status;
$ch3 = file_get_contents("ch3.txt");
$retus = Atxam("getChatMember",[
         "chat_id"=>"@".$ch3."",
         "user_id"=>$id,
         ]);
$status = $retus->result->status;
         if((($stat=="creator" or $stat=="administrator" or $stat=="member") and ($stats=="creator" or $stats=="administrator" or $stats=="member") and ($status=="creator" or $status=="administrator" or $status=="member"))){
      return true;
         }else{
     Atxam("sendMessage",[
         "chat_id"=>$id,
         "text"=>"<b>Quyidagi kanallarimizga obuna boʻling. Botni keyin toʻliq ishlatishingiz mumkin!</b>",
         "parse_mode"=>"html",
         "reply_to_message_id"=>$message_id,
"disable_web_page_preview"=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"➕ A‘zo bo‘lish","url"=>"https://t.me/$ch1"],],
[["text"=>"➕ A‘zo bo‘lish","url"=>"https://t.me/$ch2"],],
[["text"=>"➕ A‘zo bo‘lish","url"=>"https://t.me/$ch3"],],
[["text"=>"✅ Tasdiqlash","callback_data"=>"result"],],
]
]),
]);  
sleep(2);
     if(file_exists("Atxam/".$id.".referalid")){
           $file =  file_get_contents("Atxam/".$id.".referalid");
           $get =  file_get_contents("Atxam/".$id.".channel");
           if($get=="true"){
            file_put_contents("Atxam/".$id.".channel","failed");
            $minimal = $referalsum / 2;
            $user = file_get_contents("Atxam/".$file.".pul");
            $user = $user - $minimal;
            file_put_contents("Atxam/".$file.".pul","$user");
             Atxam("sendMessage",[
             "chat_id"=>$file,
             "text"=>"<b>Sizning do'stingiz</b>, <a href='tg://user?id=".$id."'>".$firstname."</a> <b>bizning kanallarimizdan chiqib ketgani almaz uchun sizga ".$minimal." so'm jarima berildi.</b>",
             "parse_mode"=>"html",
             "reply_markup"=>$menu,
             ]);
           }
         }  
return false;
}
}

function phonenumber($id){
     $phonenumber = file_get_contents("Atxam/$id.contact");
      if($phonenumber==true){
      return true;
         }else{
     stepbot($id,"request_contact");
     Atxam("sendMessage",[
    "chat_id"=>$id,
"photo"=>"",
    "text"=>"<b>Salom, hurmatli foydalanuvchi!</b>n<b>Pul ishlash ishonchli bo'lishi almaz uchun, pastdagi «📲 Telefon raqamni yuborish» tugmasini bosing:</b>",
    "parse_mode"=>"html",
    "reply_markup"=>json_encode([
      "resize_keyboard"=>true,
      "one_time_keyboard"=>true,
      "keyboard"=>[
        [["text"=>"📲 Telefon raqamni yuborish","request_contact"=>true],],
]
]),
]);  
return false;
}
}

function reyting(){
    $text = "🏆 <b>TOP 10 ta eng koʻp pul ishlagan foydalanuvchilar:</b>nn";
    $daten = [];
    $rev = [];
    $fayllar = glob("./Atxam/*.*");
    foreach($fayllar as $file){
        if(mb_stripos($file,".pul")!==false){
        $value = file_get_contents($file);
        $id = str_replace(["./Atxam/",".pul"],["",""],$file);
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
        $text.= "<b>{$order}</b>.{$id}- "."<code>".$reversed[$i]."</code>"." <b>soʻm</b>"."n";
    }
    return $text;
}

function Atxam($method,$datas=[]){
    $url = "https://api.telegram.org/bot".Atxam."/".$method;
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
$callbackdata = $update->callback_query->data;
$chatid = $message->chat->id;
$chat_id = $update->callback_query->message->chat->id;
$messageid = $message->message_id;
$id = $update->callback_query->id;
$fromid = $message->from->id;
$from_id = $update->callback_query->from->id;
$firstname = $message->from->first_name;
$first_name = $update->callback_query->from->first_name;
$lastname = $message->from->last_name;
$message_id = $update->callback_query->message->message_id;
$text = $message->text;
$contact = $message->contact;
$contactid = $contact->user_id;
$contactuser = $contact->username;
$contactname = $contact->first_name;
$phonenumber = $contact->phone_number;
$messagereply = $message->reply_to_message->message_id;
$user = $message->from->username;
$userid = $update->callback_query->from->username;
$query = $update->inline_query->query;
$inlineid = $update->inline_query->from->id;
$messagereply = $message->reply_to_message->message_id;
$ch4 = file_get_contents("ch4.txt");
$soat = date("H:i:s",strtotime("4 hour")); 
$sana = date("d/m/20y",strtotime("3 hour"));
$resultid = file_get_contents("Atxam.bot");
$ban = file_get_contents("Atxam/$chatid.ban");
$banid = file_get_contents("Atxam/$chat_id.ban");
$kanala = file_put_contents("kanal/chatid.kanal1","$text");
$kanalr = file_put_contents("kanal/chatid.kanal2","$text");
$kanals = file_put_contents("kanal/chatid.kanal3","$text");
$sabab = file_get_contents("Atxam/$chat_id.sabab");
$contact = file_get_contents("Atxam/$chatid.contact");
$minimalsumma = file_get_contents("Atxam/minimal.sum");
$sum = file_get_contents("Atxam/$chatid.pul");
$sumid = file_get_contents("Atxam/$chat_id.pul");
$jami = file_get_contents("Atxam/summa.text");
$referal = file_get_contents("Atxam/$chatid.referal");
$referalcallback = file_get_contents("Atxam/$chat_id.referal");
$click = file_get_contents("Atxam/$chatid.karta");
$paynet = file_get_contents("Atxam/$chatid.paynet");
$click = file_get_contents("Atxam/$chatid.click");
$referalsum = file_get_contents("Atxam/referal.sum");
if(file_get_contents("Atxam/minimal.sum")){
}else{    file_put_contents("Atxam/minimal.sum","1000");
}
if(file_get_contents("Atxam/$chatid.referal")){
}else{    file_put_contents("Atxam/$chatid.referal","0");
}
if(file_get_contents("Atxam/$chat_id.referal")){
}else{    file_put_contents("Atxam/$chat_id.referal","0");
}
if(file_get_contents("Atxam/summa.text")){
}else{    file_put_contents("Atxam/summa.text","0");
}
if(file_get_contents("Atxam/referal.sum")){
}else{    file_put_contents("Atxam/referal.sum","0");
}
if(file_get_contents("Atxam/$chatid.pul")){
}else{    file_put_contents("Atxam/$chatid.pul","0");
}
if(file_get_contents("Atxam/$chat_id.pul")){
}else{    file_put_contents("Atxam/$chat_id.pul","0");
}
if(file_get_contents("Atxam/$chat_id.sabab")){
}else{    file_put_contents("Atxam/$chat_id.sabab","Botdan faqat O'zbekiston fuqarolari foydalanishi mumkin!");
}
$step = file_get_contents("Atxam/$chatid.step");
$step = file_get_contents("Atxambot/$chatid.step");
mkdir("kanal");
mkdir("Atxam");
mkdir("Atxambot");
if(!is_dir("Atxam")){
  mkdir("Atxam");
}

$menu = json_encode([
"resize_keyboard"=>true,
    "keyboard"=>[
[["text"=>"💎 Almaz  ishlash"],["text"=>"💳 Hisobim"],],
[["text"=>"🗒 Qo‘llanma"],["text"=>"🏆 Reyting"],],
[["text"=>"✉ Administratsiya"],["text"=>"📊 Statistika"],],
]
]);

$kanal = json_encode([
"resize_keyboard"=>true,
    "keyboard"=>[
[["text"=>"1-kanal"],["text"=>"2-kanal"],["text"=>"3-kanal"],],
[["text"=>"◀ Orqaga"],],
]
]);

$panel = json_encode([
"resize_keyboard"=>true,
    "keyboard"=>[
[["text"=>"🗣 Xabar yuborish"],["text"=>"📤 majburiy azolik"],],
[["text"=>"💳 Hisob tekshirish"],["text"=>"💰 Hisob toʻldirish"],],
[["text"=>"👥 Referal narxini o'zgartirish"],],
[["text"=>"✅ Bandan olish"],["text"=>"🚫 Ban berish"],],
[["text"=>"📤 Minimal yechish"],["text"=>"📡 To‘lov kanali"],],
[["text"=>"⬅️ Ortga"],],
]
]);

$back = json_encode([
 "one_time_keyboard"=>true,
"resize_keyboard"=>true,
    "keyboard"=>[
[["text"=>"⬅️ Ortga"],],
]
]);

if(($step=="request_contact") and ($ban==false) and (isset($phonenumber))){
$phonenumber = str_replace("+","","$phonenumber");
if(joinchat($fromid)=="true"){
if((strlen($phonenumber)==12) and (stripos($phonenumber,"998")!==false)){
if($contactid==$chatid){
addstat($fromid);
if($user){
$username = "@$user";
}else{
$username = "$firstname";
}
if(file_exists("Atxam/".$fromid.".referalid")){
$referalid = file_get_contents("Atxam/".$fromid.".referalid"); 
$channel = file_get_contents("Atxam/".$fromid.".channel");
$conts = file_get_contents("Atxam/".$fromid.".login");
if($channel=="true" and $conts=="false"){
if(joinchat($referalid)=="true"){
file_put_contents("Atxam/".$fromid.".login","true");
Atxam("deleteMessage",[
"chat_id"=>$chat_id,
"message_id"=>$message_id,
]);
$user = file_get_contents("Atxam/".$referalid.".pul");
$referalsum = $referalsum / 2;
$user = $user + $referalsum;
file_put_contents("Atxam/".$referalid.".pul","$user");
$firstname = str_replace(["<",">","/"],["","",""],$firstname);
Atxam("sendMessage",[
"chat_id"=>$referalid,
"text"=>"<b>👏 Tabriklaymiz! Sizni do'stingiz</b> <a href='tg://user?id=$fromid'>$firstname</a> <b>botimizdan ro'yxatdan o'tdi va sizga $referalsum almaz  taqdim etildi.</b>",
"parse_mode"=>"html",
"reply_markup"=>$menu,
]);
}
}
}
$reply = Atxam("sendMessage",[
"chat_id"=>$fromid,
"text"=>"<b>Bosh menyu</b>",
"parse_mode"=>"html",
"reply_markup"=>$menu,
])->result->message_id;
Atxam("sendMessage",[
"chat_id"=>$fromid,
"text"=>"",
"parse_mode"=>"html",
"reply_to_message_id"=>$reply,
"disable_web_page_preview"=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"↗️ Doʻstlarga yuborish","switch_inline_query"=>$fromid],],
]
]),
]);
unlink("Atxambot/$chatid.step");
file_put_contents("Atxam/$chatid.contact","$phonenumber");
}else{
  addstat($chatid);
  Atxam("sendMessage",[
    "chat_id"=>$chatid,
    "text"=>"<b>Faqat o'zingizni kontaktingizni yuboring:</b>",
    "parse_mode"=>"html",
    "reply_markup"=>json_encode([
      "resize_keyboard"=>true,
      "one_time_keyboard"=>true,
      "keyboard"=>[
        [["text"=>"📲 Telefon raqamni yuborish","request_contact"=>true],],
]
]),
]);
}
}else{
  banstat($chatid);
  Atxam("sendMessage",[
    "chat_id"=>$chatid,
    "text"=>"<b>Kechirasiz! Botdan faqat O'zbekiston fuqarolari foydalanishi mumkin!</b>",
    "parse_mode"=>"html",
    "reply_to_message_id"=>$messageid,
    "reply_markup"=>json_encode([
    "remove_keyboard"=>true,
    ]),
  ]);
unlink("Atxambot/$chatid.step");
file_put_contents("Atxam/$chatid.ban","ban");
}
}
}

/*Ushbu kod: Mengaliyev Atxam (https://t.me/Coder_Atxam) tomonidan yozilgan. Iltimos, mualliflik huquqi hurmat qilinsin!*/
//kanal @PHP_Scriptlar_Uz

if($text=="/panel" and $chatid==$admin){
typing($chatid);
Atxam('sendMessage',[
"chat_id"=>$chatid,
"text"=>"<b>Salom, Siz bot administratorisiz. Kerakli boʻlimni tanlang:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($text=="📡 To‘lov kanali" and $chatid==$admin){
typing($chatid);
Atxam('sendMessage',[
"chat_id"=>$chatid,
"text"=>"<b>To'lovlar kanalini o'zgartirish almaz uchun 
kanal id raqamini yozing 
Masalan!
/set-1234567899</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($text=="📤 majburiy azolik" and $chatid==$admin){
typing($chatid);
Atxam('sendMessage',[
"chat_id"=>$chatid,
"text"=>"<b>Majburiy azolik kanallarni o'zgartirish almaz uchun 
/ch1-kanaluseri @ belgisini qoymasdan!
/ch2-kanaluseri @ belgisini qoymasdan!
/ch3-kanaluseri @ belgisini qoymasdan! 
kanalingiz shaxsiy kanal bo'lmasin
xamma /ch1 /ch2 /ch3 larni aloxida xabar qilib yuboring!</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($text=="🗣 Userlarga xabar yuborish" and $chatid==$admin){
typing($chatid);
stepbot($chatid,"send_post");
      Atxam("sendMessage",[
      "chat_id"=>$chatid,
      "text"=>"<b>Rasmli xabar matnini kiriting. Xabar turi markdown:</b>",
      "parse_mode"=>"html",
          "reply_markup"=>$panel,
          ]);
            }

     if($step=="send_post" and $chatid==$admin){
        $file_id = $message->photo[0]->file_id;
        $caption = $message->caption;
                $ok = Atxam("sendPhoto",[
                  "chat_id"=>$chatid,
                  "photo"=>$file_id,
                  "caption"=>$caption,
                  "parse_mode"=>"markdown",
                ]);
                if($ok->ok){
                  Atxam("sendPhoto",[
                    "chat_id"=>$chatid,
                    "photo"=>$file_id,
                      "caption"=>"$captionnnYaxshi, rasmni qabul qildim!nEndi tugmani na‘muna bo'yicha joylang.n
<pre>[Atxam+https://t.me/Atxam]n[Yangiliklar+https://t.me/Atxam]</pre>",
"parse_mode"=>"html",
                      "disable_web_page_preview"=>true,
                    ]);
             file_put_contents("Atxambot/$chatid.text","$file_id{set}$caption");
             stepbot($chatid,"xabar_tugma");
         }
     }
     
    if($step=="xabar_tugma" and $chatid==$admin){
      $xabar = Atxam("sendMessage",[
        "chat_id"=>$chatid,
        "text"=>"Connections...",
      ])->result->message_id;
      Atxam("deleteMessage",[
        "chat_id"=>$chat_id,
        "message_id"=>$xabar,
      ]);
   $usertext = file_get_contents("Atxambot/$chatid.text");
   $fileid = explode("{set}",$usertext);
   $file_id = $fileid[0];
   $caption = $fileid[1];
       preg_match_all("|[(.*)]|U",$text,$ouvt);
$keyboard = [];
foreach($ouvt[1] as $ouut){
$ot = explode("+",$ouut);
array_push($keyboard,[["url"=>"$ot[1]", "text"=>"$ot[0]"],]);
}
$ok = Atxam("sendPhoto",[
"chat_id"=>$chatid,
"photo"=>$file_id,
"caption"=>"Sizning rasmingiz ko‘rinishi:nn".$caption,
"parse_mode"=>"html",
"reply_markup"=>json_encode(
["inline_keyboard"=>
$keyboard
]),
]);
if($ok->ok){
$userlar = file_get_contents("Atxam.bot");
$count = substr_count($userlar,"n");
$count_member = count(file("Atxam.bot"))-1;
  $ids = explode("n",$userlar);
  foreach ($ids as $line => $id) {
    $clear = Atxam("sendPhoto",[
"chat_id"=>$id,
"photo"=>$file_id,
"caption"=>$caption,
"parse_mode"=>"markdown",
"disable_web_page_preview"=>true,
"reply_markup"=>json_encode(
["inline_keyboard"=>
$keyboard
]),
]);
unlink("Atxambot/$chatid.step");
}

if($clear){
$userlar = file_get_contents("Atxam.bot");
$count = substr_count($userlar,"n");
$count_member = count(file("Atxam.bot"))-1;
  Atxam("sendMessage",[
    "chat_id"=>$chatid,
    "text"=>"Xabar <b>$count_member</b> userlarga yuborildi!",
    "parse_mode"=>"html",
  ]);
}
}else{
  Atxam("sendMessage",[
    "chat_id"=>$chatid,
    "text"=>"Tugmani kiritishda xato bor. Iltimos, qaytadan yuboring:",
  ]);
unlink("Atxambot/$chatid.step");  
}
}

if($text=="💳 Hisob tekshirish" and $chatid==$admin){
typing($chatid);
stepbot($chatid,"result");
Atxam("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchini ID raqamini kiriting:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($step=="result" and $chatid==$admin){
typing($chatid);
if($text=="🗣 Userlarga xabar yuborish" or $text=="👥 Referal narxini o'zgartirish" or $text=="💳 Hisob tekshirish" or $text=="💰 Hisob toʻldirish" or $text=="✅ Bandan olish" or $text=="🚫 Ban berish" or $text=="📤 Minimal pul yechish" or $text=="⬅️ Ortga"){
}else{
$sum = file_get_contents("Atxam/$text.pul");
$referal = file_get_contents("Atxam/$text.referal");
$raqam = file_get_contents("Atxam/$text.contact");
Atxam("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchi hisobi:</b> <code>$sum</code>n<b>Foydalanuvchi referali:</b> <code>$referal</code>n<b>Foydalanuvchi raqami:</b> <code>$raqam</code>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}
}

if($text=="💰 Hisob toʻldirish" and $chatid==$admin){
typing($chatid);
stepbot($chatid,"coin");
Atxam("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchi hisobini necha almaz  ga toʻldirmoqchisiz:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($step=="coin" and $chatid==$admin){
typing($chatid);
file_put_contents("Atxam/$chatid.coin",$text);
if($text=="🗣 Userlarga xabar yuborish" or $text=="👥 Referal narxini o'zgartirish" or $text=="💳 Hisob tekshirish" or $text=="💰 Hisob toʻldirish" or $text=="✅ Bandan olish" or $text=="🚫 Ban berish" or $text=="📤 Minimal pul yechish" or $text=="⬅️ Ortga"){
}else{
stepbot($chatid,"pay");
Atxam("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchi ID raqamini kiriting:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}
}

if($step=="pay" and $chatid==$admin){
typing($chatid);
if($text=="🗣 Userlarga xabar yuborish" or $text=="👥 Referal narxini o'zgartirish" or $text=="💳 Hisob tekshirish" or $text=="💰 Hisob toʻldirish" or $text=="✅ Bandan olish" or $text=="🚫 Ban berish" or $text=="📤 Minimal pul yechish" or $text=="⬅️ Ortga"){
}else{
$summa = file_get_contents("Atxam/$chatid.coin");
$sum =  file_get_contents("Atxam/$text.pul");
$jami = $sum + $summa;
file_put_contents("Atxam/$text.pul","$jami");
Atxam("sendMessage",[
   "chat_id"=>$text,
          "text"=>"💰 Hisobingiz: $summa almaz  ga to'ldirildi!nHozirgi hisobingiz: $jami",
]);
Atxam("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchi balansi toʻldirildi!</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
unlink("Atxambot/$chatid.step");
}
}

if($text=="👥 Referal narxini o'zgartirish" and $chatid==$admin){
typing($chatid);
stepbot($chatid,"referal");
Atxam("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Referal narxini kiriting:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($step=="referal" and $chatid==$admin){
typing($chatid);
if($text=="🗣 Userlarga xabar yuborish" or $text=="👥 Referal narxini o'zgartirish" or $text=="💳 Hisob tekshirish" or $text=="💰 Hisob toʻldirish" or $text=="✅ Bandan olish" or $text=="🚫 Ban berish" or $text=="📤 Minimal pul yechish" or $text=="⬅️ Ortga"){
}else{
file_put_contents("Atxam/referal.sum","$text");
Atxam("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Referal taklif qilish narxi: $text almaz  ga o'zgardi!</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
unlink("Atxambot/$chatid.step");
}
}

if($text=="✅ Bandan olish" and $chatid==$admin){
stepbot($chatid,"unban");
Atxam("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchini ID raqamini kiriting:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($step=="unban" and $chatid==$admin){
unlink("Atxam/$text.ban");
if($text=="🗣 Userlarga xabar yuborish" or $text=="👥 Referal narxini o'zgartirish" or $text=="💳 Hisob tekshirish" or $text=="💰 Hisob toʻldirish" or $text=="✅ Bandan olish" or $text=="🚫 Ban berish" or $text=="📤 Minimal pul yechish" or $text=="⬅️ Ortga"){
}else{
Atxam("sendMessage",[
"chat_id"=>$chatid,
"text"=>"<a href='tg://user?id=$text'>Foydalanuvchi</a> <b>bandan olindi!</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
unlink("Atxambot/$chatid.step");
}
}

if($text=="🚫 Ban berish" and $chatid==$admin){
stepbot($chatid,"sabab");
Atxam("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchini nima sababdan ban qilmoqchisiz:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($step=="sabab" and $chatid==$admin){
file_put_contents("Atxam/$chatid.sabab","$text");
Atxam("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchini ID raqamini kiriting:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
stepbot($chatid,"ban");
}

if($step=="ban" and $chatid==$admin){
banstat($text);
$sabab = file_get_contents("Atxam/$chatid.sabab");
file_put_contents("Atxam/$text.sabab","$sabab");
file_put_contents("Atxam/$text.ban","ban");
if($text=="🗣 Userlarga xabar yuborish" or $text=="👥 Referal narxini o'zgartirish" or $text=="💳 Hisob tekshirish" or $text=="💰 Hisob toʻldirish" or $text=="✅ Bandan olish" or $text=="🚫 Ban berish" or $text=="📤 Minimal pul yechish" or $text=="⬅️ Ortga"){
}else{
Atxam("sendMessage",[
"chat_id"=>$chatid,
"text"=>"<a href='tg://user?id=$text'>Foydalanuvchi</a> <b>banlandi!</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
unlink("Atxambot/$chatid.step");
Atxam("sendMessage",[
"chat_id"=>$text,
"text"=>"<b>Hurmatli foydalanuvchi!</b>n<b>Siz botdan banlandingiz. Suchuning almaz uchun botni ishlata olmaysiz!</b>",
"parse_mode"=>"html",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"📃 Batafsil maʼlumot","callback_data"=>"sabab"],],
]
]),
]);
}
}

if($text=="📤 Minimal yechish" and $chatid==$admin){
typing($chatid);
stepbot($chatid,"minimalsumma");
Atxam("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Minimal almaz  yechish narxini kiriting:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($step=="minimalsumma" and $chatid==$admin){
typing($chatid);
if($text=="🗣 Userlarga xabar yuborish" or $text=="👥 Referal narxini o'zgartirish" or $text=="💳 Hisob tekshirish" or $text=="💰 Hisob toʻldirish" or $text=="✅ Bandan olish" or $text=="🚫 Ban berish" or $text=="📤 Minimal pul yechish" or $text=="⬅️ Ortga"){
}else{
file_put_contents("Atxam/minimal.sum","$text");
Atxam("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Minimal pul yechish narxi: $text almaz  ga o'zgardi!</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
unlink("Atxambot/$chatid.step");
}
}

if(mb_stripos($text, "/ch1-")!==false){
  $m1 = explode("-",$text);
 $m2 = $m1[1];
 file_put_contents("ch1.txt","$m2");
 Atxam('sendMessage',[
'chat_id'=>$admin,
'text'=>"1-kanal @$m2 ga o'zgardi!",
 ]);
}
if(mb_stripos($text, "/ch2-")!==false){
  $m1 = explode("-",$text);
 $m2 = $m1[1];
 file_put_contents("ch2.txt","$m2");
 Atxam('sendMessage',[
'chat_id'=>$admin,
'text'=>"2-kanal @$m2 ga o'zgardi!",
 ]);
}
if(mb_stripos($text, "/ch3-")!==false){
  $m1 = explode("-",$text);
 $m2 = $m1[1];
 file_put_contents("ch3.txt","$m2");
 Atxam('sendMessage',[
'chat_id'=>$admin,
'text'=>"3-kanal @$m2 ga o'zgardi!",
 ]);
}
if(mb_stripos($text, "/set-")!==false){
  $m1 = explode("-",$text);
 $m2 = $m1[1];
 file_put_contents("ch4.txt","$m2");
 Atxam('sendMessage',[
'chat_id'=>$admin,
'text'=>"To'lovlar kanali ID raqami -100$m2 ga o'zgardi!",
 ]);
}

/*Ushbu kod: Mengaliyev Atxam (https://t.me/Coder_Atxam) tomonidan yozilgan. Iltimos, mualliflik huquqi hurmat qilinsin!*/
//kanal @PHP_Scriptlar_Uz

if($callbackdata=="back" and $banid==false){
if((joinchat($from_id)=="true") and (phonenumber($from_id)=="true") and ($banid==false)){
Atxam("deleteMessage",[
"chat_id"=>$chat_id,
"message_id"=>$message_id,
]);
Atxam("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"<b>Kerakli boʻlimni tanlang</b> 👇",
"parse_mode"=>"html",
"reply_markup"=>$menu,
]);
}
}

if($text=="💎 Almaz  ishlash" and $ban==false){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
if($user){
$username = "@$user";
}else{
$username = "$firstname";
}
Atxam("sendMessage",[
    "chat_id"=>$chatid,
"photo"=>"",
    "text"=>"<b>Hurmatli $firstname botimizdan almaz  ishlash almaz uchun pastdagi referal havolani do‘stlaringizga ulashing va pul ishlang!</b>

<i>Taklif havolangiz👇</i>

https://t.me/$botname?start=$chatid",
"parse_mode"=>"html",
"disable_web_page_preview"=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"💰almaz  ishlashni boshlash","switch_inline_query"=>$chatid],],
]
]),
]);
}
}

if($text=="💳 Hisobim" and $ban==false){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
Atxam("sendMessage",[
"chat_id"=>$chatid,
"photo"=>"",
"text"=>"<b>Sizning balansingiz:</b> $sum <b>almaz </b>
<b>Taklif qilgan do‘stlaringiz:</b> $referal <b>ta</b>
<b>Sizning raqamingiz:</b> +$contact

<b>Pul yechib olish almaz uchun minimal summa:</b> <code>$minimalsumma</code> <b>almaz </b>",
"parse_mode"=>"html",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"📤 almaz  yechish","callback_data"=>"prodalmaz tion"],],
]
]),
]);
}
}

if($text=="🏆 Reyting" and $ban==false){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
$reyting = reyting();
Atxam("sendMessage",[
"chat_id"=>$chatid,
"text"=>"$reyting

✅<b>Bot to‘lab bergan jami almaz: $jami almaz  </b>",
"parse_mode"=>"html",
"reply_markup"=>$menu,
]);
}
}

if($text=="⬅️ Ortga" and $ban==false){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
addstat($chatid);
Atxam("sendMessage",[
"chat_id"=>$chatid,
"text"=>"<b>Kerakli boʻlimni tanlang</b> 👇",
"parse_mode"=>"html",
"reply_markup"=>$menu,
]);
unlink("Atxam/$chatid.step");
unlink("Atxambot/$chatid.step");
}
}

if((stripos($text,"/start")!==false) && ($ban==false)){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
addstat($fromid);
if($user){
$username = "@$user";
}else{
$username = "$firstname";
}
$reply = Atxam("sendMessage",[
"chat_id"=>$fromid,
"text"=>"<b>Bosh menyu</b>",
"parse_mode"=>"html",
"reply_markup"=>$menu,
])->result->message_id;
Atxam("sendMessage",[
"chat_id"=>$fromid,
"text"=>"",
"parse_mode"=>"html",
"reply_to_message_id"=>$reply,
"disable_web_page_preview"=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"↗️ Doʻstlarga yuborish","switch_inline_query"=>$fromid],],
]
]),
]);
}
}

if((stripos($text,"/start")!==false) && ($ban==false)){
$public = explode("*",$text);
$refid = explode(" ",$text);
$refid = $refid[1];
if(strlen($refid)>0){
$idref = "Atxam/$refid.id";
$idrefs = file_get_contents($idref);
$userlar = file_get_contents("Atxam.bot");
$explode = explode("n",$userlar);
if(!in_array($chatid,$explode)){
file_put_contents("Atxam.bot","n".$chatid,FILE_APPEND);
}
if($refid==$chatid and $ban==false){
      Atxam("sendMessage",[
      "chat_id"=>$chatid,
      "text"=>"☝️ <b>Hurmatli foydalanuvchi!</b>n<b>Botga o'zingizni taklif qila olmaysiz!</b>",
      "parse_mode"=>"html",
      "reply_to_message_id"=>$messageid,
      ]);
      }else{
    if((stripos($userlar,"$chatid")!==false) and ($ban==false)){
      Atxam("sendMessage",[
      "chat_id"=>$chatid,
      "text"=>"<b>Hurmatli foydalanuvchi!</b>n<b>Siz do'stingizga referal bo'la olmaysiz, agar ushbu holat yana takrorlansa, siz botdan blocklanishingiz mumkin!</b>",
"parse_mode"=>"html",
"reply_to_message_id"=>$messageid,
]);
}else{
$id = "$chatidn";
$handle = fopen("$idref","a+");
fwrite($handle,$id);
fclose($handle);
file_put_contents("Atxam/$fromid.referalid","$refid");
file_put_contents("Atxam/$fromid.channel","false");
file_put_contents("Atxam/$fromid.login","false");
      Atxam("sendMessage",[
      "chat_id"=>$refid,
"text"=>"<b>👏 Tabriklaymiz! Siz do'stingiz</b> <a href='tg://user?id=$chatid'>foydalanuvchi</a><b>ni botga taklif qildingiz!</b>n<b>Do'stingiz kanalimizga a'zo bo'lmagunicha, biz sizga referal puli taqdim etmaymiz!</b>",
"parse_mode"=>"html",
]);
}
}
}
}

if($callbackdata=="result" and ($banid==false)){
addstat($from_id);
if((joinchat($from_id)=="true")  and ($banid==false)){
if(phonenumber($from_id)=="true"){
if($userid==true){
$result = "@$userid";
}else{
$result = "$first_name";
}
Atxam("deleteMessage",[
"chat_id"=>$from_id,
"message_id"=>$message_id,
]);
$reply = Atxam("sendMessage",[
"chat_id"=>$from_id,
"text"=>"<b>Bosh menyu</b>",
"parse_mode"=>"html",
"reply_markup"=>$menu,
])->result->message_id;
Atxam("sendMessage",[
    "chat_id"=>$from_id,
"photo"=>"",
    "caption"=>"",
"parse_mode"=>"html",
"reply_to_message_id"=>$reply,
"disable_web_page_preview"=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"↗️ Doʻstlarga yuborish","switch_inline_query"=>$from_id],],
]
]),
]);
}
$time =  microtime(true);
$random  = rand(999999,3456789);
usleep($random);
$current  = microtime(true)-$time;
usleep($current);
if($referalsum==true){
if(file_exists("Atxam/".$from_id.".referalid")){
$referalid = file_get_contents("Atxam/".$from_id.".referalid");
if(joinchat($referalid)=="true"){
$is_user = file_get_contents("Atxam/".$from_id.".channel");
$login = file_get_contents("Atxam/".$from_id.".login");
if($is_user=="false" and $login=="false"){
$minimal = $referalsum / 2;
$user = file_get_contents("Atxam/".$referalid.".pul");
$user = $user + $minimal;
file_put_contents("Atxam/".$referalid.".pul","$user");
$referal = file_get_contents("Atxam/".$referalid.".referal");
$referal = $referal + 1;
file_put_contents("Atxam/".$referalid.".referal",$referal);
file_put_contents("Atxam/".$from_id.".channel","true");
$firstname = str_replace(["<",">","/"],["","",""],$firstname);
Atxam("sendMessage",[
"chat_id"=>$referalid,
"text"=>"<b>👏 Tabriklaymiz! Sizning do'stingiz</b> <a href='tg://user?id=".$from_id."'>".$first_name."</a> <b>kanallarga a'zo bo'ldi.</b>n<b>Sizga ".$minimal." almaz  taqdim etildi!</b>n<b>Do'stingiz roʻyxatdan oʻtsa, sizga yana ".$minimal." almaz  taqdim etiladi!</b>",
"parse_mode"=>"html",
"reply_markup"=>$menu,
]);
}
}
}
}
}else{
Atxam("answerCallbackQuery",[
"callback_query_id"=>$id,
"text"=>"Siz hali kanallarga aʼzo boʻlmadingiz!",
"show_alert"=>false,
]);
}
}

if($callbackdata=="prodalmaz tion" and $banid==false){
if((joinchat($from_id)=="true") and (phonenumber($from_id)=="true") and ($banid==false)){
if($sumid>=$minimalsumma){
    Atxam("deleteMessage",[
    "chat_id"=>$chat_id,
    "message_id"=>$message_id,
]);
 Atxam("sendMessage",[
    "chat_id"=>$chat_id,
          "text"=>"💰 <b>Sizning hisobingizda: $sumid almaz  mavjud!</b>n<b>Pulingizni yechib olish almaz ucuchun hamyonlarni birini tanlang!</b>",
          "parse_mode"=>"html",
          "reply_markup"=>json_encode([
              "inline_keyboard"=>[
                  [["text"=>"PubG almaz ","callback_data"=>"paynet"],],
                  [["text"=>"⬅️ Ortga","callback_data"=>"back"],],
                  ]
                  ])
                  ]);
        }else{
          $som = $minimalsumma - $sumcallback;
          Atxam("answerCallbackquery",[
              "callback_query_id"=>$id,
              "text"=>"☝️ Sizning hisobingizda mablag' yetarli emas!nSizga yana mablag'ni yechib olish almaz uchun $som almaz  kerak!nSizning hisobingizda: $sumid almaz  mavjud!",
              "show_alert"=>true,
]);
}
}
}

if($callbackdata=="paynet" and $banid==false){ 
if((joinchat($from_id)=="true") and (phonenumber($from_id)=="true") and ($banid==false)){
if($sumid>=$minimalsumma){
  $paynet = file_get_contents("Atxam/$chat_id.paynet");
          Atxam("deleteMessage",[
    "chat_id"=>$chat_id,
    "message_id"=>$message_id,
]);
 Atxam("sendMessage",[
    "chat_id"=>$chat_id,
              "text"=>"❗️ ID RAQAM KIRITING!nNa'muna: 12345678",
          "reply_markup"=>json_encode([
             "one_time_keyboard"=>true,
"resize_keyboard"=>true,
    "keyboard"=>[
            [["text"=>"$paynet"],],
    [["text"=>"⬅️ Ortga"],],
                  ]
                  ])
                  ]);
stepbot($chat_id,"raqam");
        }else{
          $som = $minimalsumma - $sumcallback;
          Atxam("answerCallbackquery",[
              "callback_query_id"=>$id,
              "text"=>"☝️ Sizning hisobingizda mablag' yetarli emas!nSizga yana mablag'ni yechib olish almaz uchun $som almaz  kerak!nSizning hisobingizda: $sumid almaz  mavjud!",
              "show_alert"=>true,
]);
}
}
}

if($step=="raqam" and $ban==false){
if(strlen($text)==8){
if($sum>=$minimalsumma){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
$hisob = file_get_contents("Atxam/$chatid.pul");
stepbot($chatid,"summa");
              Atxam("sendMessage",[
                  "chat_id"=>$chatid,
                  "text"=>"💳 To'lov miqdorini kiriting.n💰 Sizning hisobingizda: $hisob almaz  mavud!",
"reply_markup"=>json_encode([
             "one_time_keyboard"=>true,
"resize_keyboard"=>true,
    "keyboard"=>[
            [["text"=>"$sum"],],
    [["text"=>"⬅️ Ortga"],],
                  ]
                  ])
                  ]);
file_put_contents("Atxam/$chatid.paynet","$text");
file_put_contents("Atxam/$chatid.raqam","$text");
}
}
    }else{
          Atxam("sendMessage",[
              "chat_id"=>$chatid,
              "text"=>"❗️ ID KIRITING kiriting!nNa'muna: 12345677",
              ]);
}
}

if($step=="summa" and $sum>=$minimalsumma and $step!="raqam" and $ban==false){
if($text=="/start" or $text=="⬅️ Ortga"){
unlink("Atxambot/$chatid.step");
}else{
if(stripos($text,"1")!==false){
}else{
$hisob = file_get_contents("Atxam/$chatid.pul");
if($text>=$minimalsumma and $hisob>=$text){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
$puts = $hisob - $text;
file_put_contents("Atxam/$chatid.pul","$puts");
$jami = file_get_contents("Atxam/summa.text");
$jami = $jami + $text;
file_put_contents("Atxam/summa.text","$jami");
file_put_contents("Atxam/$chatid.textsum","$text");
       $first_name = str_replace(["[","]","|"],["","",""],$firstname);
       Atxam("sendMessage",[
           "chat_id"=>$chatid,
           "text"=>"⏰ So'rovlar yakunlandi!nTo'lov 24 soat ichida amalga oshiriladi!nTo'lov qilinganligi haqida sizga o'zimiz bot orqali xabar beramiz!",
"reply_markup"=>$menu,
]);
          Atxam("sendMessage",[
              "chat_id"=>"$admin",
              "text"=>"💳 Foydalanuvchi pul yechib olmoqchi!nKimdan: $firstnamenRaqami: $paynetnTo'lov miqdori: $text almaz ",
          "parse_mode"=>"markdown",
          "reply_markup"=>json_encode([
                  "inline_keyboard"=>[
                      [["callback_data"=>"send|$chatid|$firstname","text"=>"💳 To'lov qabul qilindi"]],
[["callback_data"=>"no|$chatid|$firstname","text"=>"💳 To'lov bekor qilindi"]],
[["callback_data"=>"ban|$chatid|$firstname","text"=>"🚫 Ban berish"]],
                        ]
                       ])
                      ]);
unlink("Atxambot/$chatid.step");
        }
}else{
Atxam("sendmessage",[
"chat_id"=>$chatid,
            "text"=>"💵 Sizning hisobingizda siz yechib olmoqchi bo'lgan pul mavjud emas!nSiz faqat $hisob almaz  pulni yechib olishingiz mumkin!",
          ]);
unlink("Atxambot/$chatid.step");
}
}
}
}

if($callbackdata=="click" and $banid==false){
if($sumid>=$minimalsumma){
if((joinchat($from_id)=="true") and (phonenumber($from_id)=="true") and ($banid==false)){
$clickraqam = file_get_contents("Atxam/$chat_id.click");
     Atxam("deleteMessage",[
    "chat_id"=>$chat_id,
    "message_id"=>$message_id,
]);
 Atxam("sendMessage",[
    "chat_id"=>$chat_id,
              "text"=>"❗️ Click karta raqamingizni kiriting!nNa'muna: 8600000000000000",
          "reply_markup"=>json_encode([
             "one_time_keyboard"=>true,
"resize_keyboard"=>true,
    "keyboard"=>[
            [["text"=>"$clickraqam"],],
                  [["text"=>"⬅️ Ortga"],],
                  ]
                  ])
                  ]);
stepbot($chat_id,"clickraqam");
        }else{
          $som = $minimalsumma - $sum;
          Atxam("answerCallbackquery",[
              "callback_query_id"=>$id,
              "text"=>"☝️ Sizning hisobingizda mablag' yetarli emas!nSizga yana mablag'ni yechib olish almaz uchun $som so'm kerak!nSizning hisobingizda: $sumid so'm mavjud!",
              "show_alert"=>true,
]);
}
}
}

if($step=="clickraqam" and $ban==false){
if(strlen($text)==16){
if($sum>=$minimalsumma){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
$hisob = file_get_contents("Atxam/$chatid.pul");
stepbot($chatid,"clicksumma");
              Atxam("sendMessage",[
                  "chat_id"=>$chatid,
                  "text"=>"💳 To'lov miqdorini kiriting.n💰 Sizning hisobingizda: $hisob so'm mavud!",
"reply_markup"=>json_encode([
             "one_time_keyboard"=>true,
"resize_keyboard"=>true,
    "keyboard"=>[
            [["text"=>"$sum"],],
    [["text"=>"⬅️ Ortga"],],
                  ]
                  ])
                  ]);
              file_put_contents("Atxam/$chatid.click","$text");
file_put_contents("Atxam/$chatid.raqam","$text");
}
}
}else{
Atxam("sendMessage",[
"chat_id"=>$chatid,
"text"=>"❗️ Click karta raqamingizni kiriting!nNa'muna: 8600000000000000",
              ]);
      }
    }

if($step=="clicksumma" and $sum>=$minimalsumma and $step!="clickraqam" and $ban==false){
if($text=="/start" or $text=="⬅️ Ortga"){
Atxam("Atxambot/$chatid.step");
}else{
if(stripos($text,"8600")!==false){
}else{
$hisob = file_get_contents("Atxam/$chatid.pul");
if($text>=$minimalsumma and $hisob>=$text){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
$puts = $hisob - $text;
file_put_contents("Atxam/$chatid.pul","$text");
file_put_contents("Atxam/$chatid.pul","$puts");
$jami = file_get_contents("Atxam/summa.text");
$jami = $jami + $text;
file_put_contents("Atxam/summa.text","$jami");
file_put_contents("Atxam/$chatid.textsum","$text");
       $firstname = str_replace(["[","]","|"],["","",""],$firstname);
       Atxam("sendMessage",[
           "chat_id"=>$chatid,
           "text"=>"⏰ So'rovlar yakunlandi!nTo'lov 24 soat ichida amalga oshiriladi!nTo'lov qilinganligi haqida sizga o'zimiz bot orqali xabar beramiz!",
"reply_markup"=>$menu,
]);
          Atxam("sendMessage",[
              "chat_id"=>"-100$ch4",
              "text"=>"💳 Foydalanuvchi pul yechib olmoqchi!nKimdan: $firstnamenRaqami: $clicknTo'lov miqdori: $text so'm",
          "parse_mode"=>"markdown",
          "reply_markup"=>json_encode([
                  "inline_keyboard"=>[
                      [["callback_data"=>"send|$chatid|$firstname","text"=>"💳 To'lov qabul qilindi"]],
[["callback_data"=>"no|$chatid|$firstname","text"=>"💳 To'lov bekor qilindi"]],
[["callback_data"=>"ban|$chatid|$firstname","text"=>"🚫 Ban berish"]],
                        ]
                       ])
                      ]);
                      unlink("Atxambot/$chatid.step");
                    }
                    }else{
          Atxam("sendMessage",[
              "chat_id"=>$chatid,
            "text"=>"💵 Sizning hisobingizda siz yechib olmoqchi bo'lgan pul mavjud emas!nSiz faqat $hisob so'm pulni yechib olishingiz mumkin!",
              "reply_markup"=>$menu,
]);
unlink("Atxambot/$chatid.step");
}
}
}
}

if((stripos($callbackdata,"send|")!==false) and ($from_id=="ADMIN_ID")){
    Atxam("deleteMessage",[
    "chat_id"=>$chat_id,
    "message_id"=>$message_id,
]); 
       $ex = explode("|",$callbackdata);
       $id = $ex[1];
       $name = $ex[2];
$raqam = file_get_contents("Atxam/$id.raqam");
$referal = file_get_contents("Atxam/$id.referal");
$miqdor = file_get_contents("Atxam/$id.textsum");
Atxam("sendMessage",[
"chat_id"=>"-100$ch4",
"text"=>"*💳 Foydalanuvchi puli toʻlab berildi!*nn👤 *Foydalanuvchii*: $namen🔢 *Raqami:* `$raqam`n*👥 Taklif qilgan aʼzolari:* `$referal`n💰 *To'lov miqdori:* `$miqdor` *so'm*nn✅ *Muvaffaqiyatli oʻtkazildi!*",
"parse_mode"=>"markdown",
]);
       Atxam("sendMessage",[
              "chat_id"=>$id,
              "text"=>"<b>Assalom-u alaykum, $name!</b>n<b>Sizning botdan yechib olgan pulingiz to'lab berildi!nIltimos, o'z fikringizni qoldiring!</b>",
              "parse_mode"=>"html",
               "reply_markup"=>json_encode([   
   "inline_keyboard"=>[
[["text"=>"🤖 Bot ochish","url"=>"https://t.me/MakerPayBot"],],
]
]),
]);
}

if((stripos($callbackdata,"no|")!==false) and ($from_id=="ADMIN_ID")){
        Atxam("deleteMessage",[
    "chat_id"=>$chat_id,
    "message_id"=>$message_id,
]); 
       $ex = explode("|",$callbackdata);
       $id = $ex[1];
       $name = $ex[2];
       Atxam("sendMessage",[
              "chat_id"=>$id,
              "text"=>"<b>Assalom-u alaykum, $name!</b>n<b>Sizning botdan yechib olgan pulingiz bekor qilindi!</b>",
              "parse_mode"=>"html",
               "reply_markup"=>$menu,
]);
}

if((stripos($callbackdata,"ban|")!==false) and ($from_id=="ADMIN_ID")){
        Atxam("deleteMessage",[
    "chat_id"=>$chat_id,
    "message_id"=>$message_id,
]); 
       $ex = explode("|",$callbackdata);
       $id = $ex[1];
       $name = $ex[2];
file_put_contents("Atxam/$id.ban","ban");
Atxam("sendMessage",[
"chat_id"=>$id,
"text"=>"<b>Hurmatli foydalanuvchi!</b>n<b>Siz botdan blocklandingiz. Suchuning almaz uchun botni ishlata olmaysiz!</b>",
"parse_mode"=>"html",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"📃 Batafsil maʼlumot","callback_data"=>"sabab"],],
]
]),
]);
}

if(mb_stripos($query,"$inlineid")!==false){
$user = $update->inline_query->from->username;
$firstname = $update->inline_query->from->first_name;
if($user){
$username = "@$user";
}else{
$username = "$firstname";
}
Atxam("answerInlineQuery",[
"inline_query_id"=>$update->inline_query->id,
"cache_time"=>1,
"results"=>json_encode([[
"type"=>"article",
"id"=>base64_encode(1),
"title"=>"🎈 Unikal havola-taklifnoma",
"description"=>"$username doʻstingizdan unikal havola-taklifnoma",
"thumb_url"=>"https://yearling-tralmaz k.000webhostapp.com/demo/download.png",
"input_message_content"=>[
"disable_web_page_preview"=>true,
"parse_mode"=>"html",
"message_text"=>"✅ <b>$botname tizimining rasmiy boti</b> 🤖nn🎈 $username do'stingizdan unikal havola-taklifnoma.nn👇 Boshlash almaz uchun bosing:
https://t.me/$botname?start=$inlineid"],
"reply_markup"=>[
"inline_keyboard"=>[
[["text"=>"🚀 Boshlash","url"=> "https://t.me/$botname?start=$inlineid"],],
]]
],
])
]);
}

if($text=="🗒 Qo‘llanma" and $ban==false){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
Atxam("sendMessage",[
"chat_id"=>$chatid,
"photo"=>"",
"text"=>"<b>Savol - botda qanday qilib pul ishlash mumkin?</b>nn<b>Javob - botda pul ishlash juda oson, pul ishlash tugmasini bosing. Sizga berilgan unikal-havolani doʻstlaringizga yuboring. Doʻstingiz siz tarqatgan havola orqali botga kirib, bot bergan kanallarga a'zo bo‘lsa, biz sizning bot hisobingizga $referalsum soʻm oʻtkazamiz.</b>nn<b>Qanday qilib pulni botdan chiqarish mumkin? Pullarni chiqarish to'g'ridan-to'g'ri sizning mobil telefoningizning hisobiga yoki kartangiz hisobiga amalga oshiriladi:
Beeline, almaz ell, Uzmobile, MOBIUZ (UMS), 
Perfectum, Click.</b>",
"parse_mode"=>"html",
"reply_markup"=>$menu,
]);
}
}

if($text=="📊 Statistika" and $ban==false){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
$userlar = file_get_contents("Atxam.bot");
$count = substr_count($userlar,"n");
$member = count(file("Atxam.bot"))-1;
$banusers = file_get_contents("Atxam.ban");
$bancount = substr_count($userlar,"n");
$banmember = count(file("Atxam.ban"))-1;
    Atxam("sendMessage",[
"chat_id"=>$chatid,
"text"=>"<b>📊BOT STATISTIKASI</b>

<b>Botdagi a‘zolar soni:</b> $member <b>ta</b>
<b>Botdan ban olganlar:</b> $banmember <b>ta</b>",
"parse_mode"=>"html",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"","callback_data"=>"upgrade"],],
]
]),
]);
}
}

if($callbackdata=="upgrade" and $banid==false){
if((joinchat($from_id)=="true") and (phonenumber($from_id)=="true") and ($banid==false)){
$referal = file_get_contents("Atxam/$chat_id.referal");
$userlar = file_get_contents("Atxam.bot");
$count = substr_count($userlar,"n");
$member = count(file("Atxam.bot"))-1;
$banusers = file_get_contents("Atxam.ban");
$bancount = substr_count($userlar,"n");
$banmember = count(file("Atxam.ban"))-1;
Atxam("editMessageText",[
"chat_id"=>$chat_id,
"message_id"=>$message_id,
"text"=>"<b>Botimiz a'zolari soni:</b> <code>$member</code>n<b>Qora roʻyxatdagi a'zolar soni:</b> <code>$banmember</code>n<b>Siz botga taklif qilgan aʼzolar soni:</b> <code>$referal</code>nn$sana-$soat",
"parse_mode"=>"html",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"♻️ Yangilash","callback_data"=>"upgrade"],],
]
]),
]);
Atxam("answerCallbackQuery",[
"callback_query_id"=>$id,
"text"=>"Botimiz a'zolari soni: $membernQora roʻyxatdagi a'zolar soni: $banmembernSiz botga taklif qilgan aʼzolar soni: $referalnn$sana-$soat",
"show_alert"=>true,
]);
}
}

if($text=="✉ Administratsiya" and $ban==false){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
Atxam("sendMessage",[
   "chat_id"=>$chatid,
   "text"=>"<b>Admin bilan bog‘lanish!</b>

<i>Admin bilan bog‘lanish almaz uchun pastagi 👤 Admin tugmasini bosing biz bilan faqat to‘lovlar va reklama haqida yozishingiz mumkin botdan tashqari savollar berish bloklanishga olib keladi!</i>

<b>Murojaat qilish: @$adminuser</b>",
"parse_mode"=>"html",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"👤 Admin","url"=>"https://t.me/$adminuser"],['text'=>"🛠️Bot yaratish","url"=>"https://t.me/MakerUz_konstruktor_bot"],],
]
]),
]);
}
}

if($text=="👨‍💻 Dasturchi" and $ban==false){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
Atxam("sendPhoto",[
"chat_id"=>$chatid,
"photo"=>"https://t.me/Tillo_Statuslar/1559",
"caption"=>"<b>Bot dasturchisi:</b> <a href='tg://user?id=5746797448'>Atxam</a>nn<b>Ish vaqti: 07:00 dan 23:00 gacha</b>nn<b>Diqqat! Bot pul to'lab berish yoki to'lab bermasligiga dasturchi javobgar emas!</b>",
"parse_mode"=>"html",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"♻️ Bogʻlanish","url"=>"https://t.me/Texno_Maker_Bot"],],
]
]),
]);
}
}

if($ban==true){
Atxam("deleteMessage",[
"chat_id"=>$chatid,
"message_id"=>$messageid,
]);
Atxam("sendMessage",[
"chat_id"=>$chatid,
"text"=>"<b>Hurmatli foydalanuvchi!</b>n<b>Siz botdan banlangansiz. Shuning uchun almaz uchun botni ishlata olmaysiz!</b>",
"parse_mode"=>"html",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"📃 Batafsil maʼlumot","callback_data"=>"sabab"],],
]
]),
]);
}

if($banid==true){
Atxam("deleteMessage",[
"chat_id"=>$chat_id,
"message_id"=>$message_id,
]);
Atxam("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"<b>Hurmatli foydalanuvchi!</b>n<b>Siz botdan banlangansiz. Suchuning almaz uchun botni ishlata olmaysiz!</b>",
"parse_mode"=>"html",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"📃 Batafsil maʼlumot","callback_data"=>"sabab"],],
]
]),
]);
}

if($callbackdata=="sabab"){
Atxam("answerCallbackQuery",[
"callback_query_id"=>$id,
"text"=>$sabab,
"show_alert"=>true,
]);
}