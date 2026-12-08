<?php

ob_start();
define("Maker_UzX","API_TOKEN");
$admin = "ADMIN_ID";
$adminuser = "ADMIN_USER";
$ch5 = file_get_contents("ch5.txt");
$admin1 = "$ch5";
$botname = Maker_UzX('getme',['bot'])->result->username;
$arays = array($arays,$admin);

function addstat($id){
    $check = file_get_contents("Maker_UzX.bot");
    $rd = explode("\n",$check);
    if(!in_array($id,$rd)){
        file_put_contents("Maker_UzX.bot","\n".$id,FILE_APPEND);
    }
}

function banstat($id){
    $check = file_get_contents("Maker_UzX.ban");
    $rd = explode("\n",$check);
    if(!in_array($id,$rd)){
        file_put_contents("Maker_UzX.ban","\n".$id,FILE_APPEND);
    }
}

function step($id,$value){
file_put_contents("Maker_UzX/$id.step","$value");
}

function stepbot($id,$value){
file_put_contents("Maker_UzXbot/$id.step","$value");
}

function typing($chatid){ 
return Maker_UzX("sendChatAction",[
"chat_id"=>$chatid,
"action"=>"typing",
]);
}

function joinchat($id){
     global $message_id,$referalsum,$firstname;
$ch1 = file_get_contents("ch1.txt");
     $ret = Maker_UzX("getChatMember",[
         "chat_id"=>"@".$ch1."",
         "user_id"=>$id,
         ]);
$stat = $ret->result->status;
$ch2 = file_get_contents("ch2.txt");
$rets = Maker_UzX("getChatMember",[
         "chat_id"=>"@".$ch2."",
         "user_id"=>$id,
         ]);
$stats = $rets->result->status;
$ch3 = file_get_contents("ch3.txt");
$retus = Maker_UzX("getChatMember",[
         "chat_id"=>"@".$ch3."",
         "user_id"=>$id,
         ]);
$status = $retus->result->status;
         if((($stat=="creator" or $stat=="administrator" or $stat=="member") and ($stats=="creator" or $stats=="administrator" or $stats=="member") and ($status=="creator" or $status=="administrator" or $status=="member"))){
      return true;
         }else{
     Maker_UzX("sendMessage",[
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
     if(file_exists("Maker_UzX/".$id.".referalid")){
           $file =  file_get_contents("Maker_UzX/".$id.".referalid");
           $get =  file_get_contents("Maker_UzX/".$id.".channel");
           if($get=="true"){
            file_put_contents("Maker_UzX/".$id.".channel","failed");
            $minimal = $referalsum / 2;
            $user = file_get_contents("Maker_UzX/".$file.".pul");
            $user = $user - $minimal;
            file_put_contents("Maker_UzX/".$file.".pul","$user");
             Maker_UzX("sendMessage",[
             "chat_id"=>$file,
             "text"=>"<b>Sizning do'stingiz</b>, <a href='tg://user?id=".$id."'>".$firstname."</a> <b>bizning kanallarimizdan chiqib ketgani uchun sizga ".$minimal." rubl jarima berildi.</b>",
             "parse_mode"=>"html",
             "reply_markup"=>$menu,
             ]);
           }
         }  
return false;
}
}

function phonenumber($id){
     $phonenumber = file_get_contents("Maker_UzX/$id.contact");
      if($phonenumber==true){
      return true;
         }else{
     stepbot($id,"request_contact");
     Maker_UzX("sendMessage",[
    "chat_id"=>$id,
"photo"=>"",
    "text"=>"<b>Salom, hurmatli foydalanuvchi!</b>\n<b>Rubl ishlash ishonchli bo'lishi uchun, pastdagi «📲 Telefon raqamni yuborish» tugmasini bosing:</b>",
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
    $text = "🏆 <b>TOP 10 ta eng koʻp rubl ishlagan foydalanuvchilar:</b>\n\n";
    $daten = [];
    $rev = [];
    $fayllar = glob("./Maker_UzX/*.*");
    foreach($fayllar as $file){
        if(mb_stripos($file,".pul")!==false){
        $value = file_get_contents($file);
        $id = str_replace(["./Maker_UzX/",".pul"],["",""],$file);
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
        $text.= "<b>{$order}</b>.{$id}- "."<code>".$reversed[$i]."</code>"." <b>rubl</b>"."\n";
    }
    return $text;
}

function Maker_UzX($method,$datas=[]){
    $url = "https://api.telegram.org/bot".Maker_UzX."/".$method;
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
$soat = date("H:i:s",strtotime("3 hour")); 
$sana = date("d/m/20y",strtotime("3 hour"));
$resultid = file_get_contents("Maker_UzX.bot");
$ban = file_get_contents("Maker_UzX/$chatid.ban");
$banid = file_get_contents("Maker_UzX/$chat_id.ban");
$kanala = file_put_contents("kanal/chatid.kanal1","$text");
$kanalr = file_put_contents("kanal/chatid.kanal2","$text");
$kanals = file_put_contents("kanal/chatid.kanal3","$text");
$sabab = file_get_contents("Maker_UzX/$chat_id.sabab");
$contact = file_get_contents("Maker_UzX/$chatid.contact");
$minimalsumma = file_get_contents("Maker_UzX/minimal.sum");
$sum = file_get_contents("Maker_UzX/$chatid.pul");
$sumid = file_get_contents("Maker_UzX/$chat_id.pul");
$jami = file_get_contents("Maker_UzX/summa.text");
$referal = file_get_contents("Maker_UzX/$chatid.referal");
$referalcallback = file_get_contents("Maker_UzX/$chat_id.referal");
$click = file_get_contents("Maker_UzX/$chatid.karta");
$paynet = file_get_contents("Maker_UzX/$chatid.paynet");
$click = file_get_contents("Maker_UzX/$chatid.click");
$referalsum = file_get_contents("Maker_UzX/referal.sum");
if(file_get_contents("Maker_UzX/minimal.sum")){
}else{    file_put_contents("Maker_UzX/minimal.sum","100");
}
if(file_get_contents("Maker_UzX/$chatid.referal")){
}else{    file_put_contents("Maker_UzX/$chatid.referal","0");
}
if(file_get_contents("Maker_UzX/$chat_id.referal")){
}else{    file_put_contents("Maker_UzX/$chat_id.referal","0");
}
if(file_get_contents("Maker_UzX/summa.text")){
}else{    file_put_contents("Maker_UzX/summa.text","0");
}
if(file_get_contents("Maker_UzX/referal.sum")){
}else{    file_put_contents("Maker_UzX/referal.sum","0");
}
if(file_get_contents("Maker_UzX/$chatid.pul")){
}else{    file_put_contents("Maker_UzX/$chatid.pul","0");
}
if(file_get_contents("Maker_UzX/$chat_id.pul")){
}else{    file_put_contents("Maker_UzX/$chat_id.pul","0");
}
if(file_get_contents("Maker_UzX/$chat_id.sabab")){
}else{    file_put_contents("Maker_UzX/$chat_id.sabab","Botdan faqat O'zbekiston fuqarolari foydalanishi mumkin!");
}
$step = file_get_contents("Maker_UzX/$chatid.step");
$step = file_get_contents("Maker_UzXbot/$chatid.step");
mkdir("kanal");
mkdir("Maker_UzX");
mkdir("Maker_UzXbot");
if(!is_dir("Maker_UzX")){
  mkdir("Maker_UzX");
}

$admin_menu = json_encode([
"resize_keyboard"=>true,
    "keyboard"=>[
[["text"=>"💶 Rubl ishlash"],["text"=>"📱 Kabinet"],],
[["text"=>"🏆 Reyting"],["text"=>"📊 Statistika"],],
[["text"=>"🗒 Qo‘llanma"],["text"=>"👨‍💻 Dasturchi"],],
[["text"=>"🗄 Boshqaruv paneli 🛠"],],
]
]);


$menu = json_encode([
"resize_keyboard"=>true,
    "keyboard"=>[
[["text"=>"💶 Rubl ishlash"],["text"=>"📱 Kabinet"],],
[["text"=>"🏆 Reyting"],["text"=>"📊 Statistika"],],
[["text"=>"🗒 Qo‘llanma"],["text"=>"👨‍💻 Dasturchi"],],
]
]);

$kanal = json_encode([
"resize_keyboard"=>true,
    "keyboard"=>[
[["text"=>"1-kanal"],["text"=>"2-kanal"],["text"=>"3-kanal"],],
[["text"=>"⬅ Back"],],
]
]);

$panel = json_encode([
"resize_keyboard"=>true,
    "keyboard"=>[
[["text"=>"📱 Hisob parametrlari"],["text"=>"📋 Adminlar"],],
[["text"=>"🛠 Kanal parametrlari"],["text"=>"💶 Rubl parametrlari"],],
[["text"=>"🔐 Blok parametrlari"],["text"=>"📨 Barchaga xabar yuborish"],],
[["text"=>"⬅ Orqaga"],],
]
]);

$hisob_panel = json_encode([
"resize_keyboard"=>true,
"keyboard"=>[
[["text"=>"📱 Hisobni tekshirish"],["text"=>"💳 Hisob to'ldirish"],],
[["text"=>"⬅ Back"],],
]
]);

$adminpanel = json_encode([
"resize_keyboard"=>true,
    "keyboard"=>[
[["text"=>"➕ Pul berish"],["text"=>"➖ Pul ayrish"],],
[["text"=>"⬅ Orqaga"],],
]
]);

$adminlar = json_encode([
"resize_keyboard"=>true,
"keyboard"=>[
[["text"=>"➕ Admin qo'shish"],["text"=>"➖ Adminlikdan olish"],],
[["text"=>"📂 Admin malumoti"],],
[["text"=>"⬅ Back"],],
]
]);

$kanal_panel = json_encode([
"resize_keyboard"=>true,
"keyboard"=>[
[["text"=>"🛠 Majburiy obuna"],["text"=>"🛠 To'lovlar kanali"],],
[["text"=>"⬅ Back"],],
]
]);

$pul_panel = json_encode([
"resize_keyboard"=>true,
"keyboard"=>[
[["text"=>"🔗 Referal narxi"],["text"=>"🔐 Minimal rubl yechish"],],
[["text"=>"⬅ Back"],],
]
]);

$blok_panel = json_encode([
"resize_keyboard"=>true,
"keyboard"=>[
[["text"=>"🔒 Bloklash"],["text"=>"🔐 Blokdan olish"],],
[["text"=>"⬅ Back"],],
]
]);

$back = json_encode([
 "one_time_keyboard"=>true,
"resize_keyboard"=>true,
    "keyboard"=>[
[["text"=>"⬅ Orqaga"],],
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
if(file_exists("Maker_UzX/".$fromid.".referalid")){
$referalid = file_get_contents("Maker_UzX/".$fromid.".referalid"); 
$channel = file_get_contents("Maker_UzX/".$fromid.".channel");
$conts = file_get_contents("Maker_UzX/".$fromid.".login");
if($channel=="true" and $conts=="false"){
if(joinchat($referalid)=="true"){
file_put_contents("Maker_UzX/".$fromid.".login","true");
Maker_UzX("deleteMessage",[
"chat_id"=>$chat_id,
"message_id"=>$message_id,
]);
$user = file_get_contents("Maker_UzX/".$referalid.".pul");
$referalsum = $referalsum / 2;
$user = $user + $referalsum;
file_put_contents("Maker_UzX/".$referalid.".pul","$user");
$firstname = str_replace(["<",">","/"],["","",""],$firstname);
Maker_UzX("sendMessage",[
"chat_id"=>$referalid,
"text"=>"<b>👏 Tabriklaymiz! Sizni do'stingiz</b> <a href='tg://user?id=$fromid'>$firstname</a> <b>botimizdan ro'yxatdan o'tdi va sizga $referalsum rubl taqdim etildi.</b>",
"parse_mode"=>"html",
"reply_markup"=>$menu,
]);
}
}
}
$reply = Maker_UzX("sendMessage",[
"chat_id"=>$fromid,
"text"=>"<b>Bosh menyu</b>",
"parse_mode"=>"html",
"reply_markup"=>$menu,
])->result->message_id;
Maker_UzX("sendMessage",[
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
unlink("Maker_UzXbot/$chatid.step");
file_put_contents("Maker_UzX/$chatid.contact","$phonenumber");
}else{
  addstat($chatid);
  Maker_UzX("sendMessage",[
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
  Maker_UzX("sendMessage",[
    "chat_id"=>$chatid,
    "text"=>"<b>Kechirasiz! Botdan faqat O'zbekiston fuqarolari foydalanishi mumkin!</b>",
    "parse_mode"=>"html",
    "reply_to_message_id"=>$messageid,
    "reply_markup"=>json_encode([
    "remove_keyboard"=>true,
    ]),
  ]);
unlink("Maker_UzXbot/$chatid.step");
file_put_contents("Maker_UzX/$chatid.ban","ban");
}
}
}

if($text=="/panel" and $chatid==$admin){
typing($chatid);
Maker_UzX('sendMessage',[
"chat_id"=>$chatid,
"text"=>"<b>Salom, Siz bot administratorisiz. Kerakli boʻlimni tanlang:</b>",
"parse_mode"=>"html",
"reply_markup"=>$admin_menu,
]);
}

if($text=="/panel" and $chatid==$admin1){
typing($chatid);
Maker_UzX('sendMessage',[
"chat_id"=>$chatid,
"text"=>"<b>Salom, Siz bot administratorisiz. Kerakli boʻlimni tanlang:</b>",
"parse_mode"=>"html",
"reply_markup"=>$adminpanel,
]);
}

if($text=="🗄 Boshqaruv paneli 🛠" and $chatid==$admin){
typing($chatid);
Maker_UzX('sendMessage',[
"chat_id"=>$chatid,
"text"=>"<b>Salom, Siz bot administratorisiz. Kerakli boʻlimni tanlang:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($text=="📱 Hisob parametrlari" and $chatid==$admin){
typing($chatid);
Maker_UzX('sendMessage',[
"chat_id"=>$chatid,
"text"=>"<b>🛠 Hisob parametrlari</b>",
"parse_mode"=>"html",
"reply_markup"=>$hisob_panel,
]);
}

if($text=="⬅ Back" and $chatid==$admin){
typing($chatid);
Maker_UzX('sendMessage',[
"chat_id"=>$chatid,
"text"=>"<b>⬅ Orqaga qaytdingiz</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($text=="🛠 Kanal parametrlari" and $chatid==$admin){
	typing($chatid);
Maker_UzX('sendMessage',[
"chat_id"=>$chatid,
"text"=>"<b>🛠 Kanal parametrlari</b>",
"parse_mode"=>"html",
"reply_markup"=>$kanal_panel,
]);
}

if($text=="📋 Adminlar" and $chatid==$admin){
	typing($chatid);
Maker_UzX('sendMessage',[
"chat_id"=>$chatid,
"text"=>"<b>📋 Adminlar</b>",
"parse_mode"=>"html",
"reply_markup"=>$adminlar,
]);
}

if($text=="📂 Admin malumoti" and $chatid==$admin){
	typing($chatid);
$ch5 = file_get_contents("ch5.txt");
Maker_UzX('sendMessage',[
"chat_id"=>$chatid,
"text"=>"<b>Admin: <code>$ch5</code></b>

<i>🔰Foydalanuvchi: <a href='tg://user?id=$ch5'>Admin</a></i>",
"parse_mode"=>"html",
"reply_markup"=>$adminlar,
]);
}

if($text=="➕ Admin qo'shish" and $chatid==$admin){
  typing($chatid);
  stepbot($chatid,"adminka");
  Maker_UzX("sendMessage",[
  "chat_id"=>$admin,
  "text"=>"<b>Qo'shmoqchi bo'lgan admin id raqami</b>",
  "parse_mode"=>"html",
  "reply_markup"=>$panel,
  ]);
  }
  
  if($step=="adminka" and $chatid==$admin){
  typing($chatid);
  if($text=="📨 Barchaga xabar yuborish" or $text=="🔗 Referal narxi" or $text=="📱 Hisobni tekshirish" or $text=="💳 Hisob to'ldirish" or $text=="🔐 Blokdan olish" or $text=="🔒 Bloklash" or $text=="📤 Minimal pul yechish" or $text=="⬅ Orqaga"){
  }else{
  file_put_contents("ch5.txt","$text");
  Maker_UzX("sendMessage",[
  "chat_id"=>$admin,
  "text"=>"<b>Yangi admin <a href='tg://user?id=$text'>$text</a> bo'ldi!</b>",
  "parse_mode"=>"html",
  "reply_markup"=>$panel,
  ]);
  unlink("Maker_UzXbot/$chatid.step");
  }
  }

if($text=="➖ Adminlikdan olish" and $chatid==$admin){
  typing($chatid);
  stepbot($chatid,"deladmin");
  Maker_UzX("sendMessage",[
  "chat_id"=>$admin,
  "text"=>"<b>Adminlikdan olish uchun</b>`del` ni yuboring!",
  "parse_mode"=>"html",
  "reply_markup"=>$panel,
  ]);
  }
  
  if($step=="deladmin" and $chatid==$admin){
  typing($chatid);
  if($text=="📨 Barchaga xabar yuborish" or $text=="🔗 Referal narxi" or $text=="📱 Hisobni tekshirish" or $text=="💳 Hisob to'ldirish" or $text=="🔐 Blokdan olish" or $text=="🔒 Bloklash" or $text=="📤 Minimal pul yechish" or $text=="⬅ Orqaga"){
  }else{
  file_put_contents("ch5.txt","Admin yo'q");
  Maker_UzX("sendMessage",[
  "chat_id"=>$admin,
  "text"=>"<b>Adminlikdan olindi!</b>",
  "parse_mode"=>"html",
  "reply_markup"=>$panel,
  ]);
  unlink("Maker_UzXbot/$chatid.step");
  }
  }

if($text=="💶 Rubl parametrlari" and $chatid==$admin){
	typing($chatid);
Maker_UzX('sendMessage',[
"chat_id"=>$chatid,
"text"=>"<b>💶 Rubl parametrlari</b>",
"parse_mode"=>"html",
"reply_markup"=>$pul_panel,
]);
}

if($text=="🔐 Blok parametrlari" and $chatid==$admin){
	typing($chatid);
Maker_UzX('sendMessage',[
"chat_id"=>$chatid,
"text"=>"<b>🔐 Blok parametrlari</b>",
"parse_mode"=>"html",
"reply_markup"=>$blok_panel,
]);
}

if($text=="🛠 To'lovlar kanali" and $chatid==$admin){
typing($chatid);
Maker_UzX('sendMessage',[
"chat_id"=>$chatid,
"text"=>"<b>To'lovlar kanalini o'zgartirish uchun 
kanal id raqamini yozing 
Masalan!
/set-1234567899</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($text=="🛠 Majburiy obuna" and $chatid==$admin){
typing($chatid);
Maker_UzX('sendMessage',[
"chat_id"=>$chatid,
"text"=>"<b>Majburiy azolik kanallarni o'zgartirish uchun 
/ch1-kanaluseri @ belgisini qoymasdan!
/ch2-kanaluseri @ belgisini qoymasdan!
/ch3-kanaluseri @ belgisini qoymasdan! 
kanalingiz shaxsiy kanal bo'lmasin
xamma /ch1 /ch2 /ch3 larni aloxida xabar qilib yuboring!</b>",
"parse_mode"=>"html",
"reply_markup"=>$kanal_panel,
]);
}

if($text=="1-kanal" and $chatid==$admin){
  typing($chatid);
  stepbot($chatid,"kanal");
  Maker_UzX("sendMessage",[
  "chat_id"=>$admin,
  "text"=>"<b>Kanal userini yuboring:</b>\n<b>Namuna: Blogim_Uzb @ belgi shartmas!</b>",
  "parse_mode"=>"html",
  "reply_markup"=>$panel,
  ]);
  }
  
  if($step=="kanal" and $chatid==$admin){
  typing($chatid);
  if($text=="📨 Barchaga xabar yuborish" or $text=="🔗 Referal narxi" or $text=="📱 Hisobni tekshirish" or $text=="💳 Hisob to'ldirish" or $text=="🔐 Blokdan olish" or $text=="🔒 Bloklash" or $text=="📤 Minimal pul yechish" or $text=="⬅ Orqaga"){
  }else{
  file_put_contents("ch1.txt","$text");
  Maker_UzX("sendMessage",[
  "chat_id"=>$admin,
  "text"=>"<b>1-Kanal @$text ga o'zgardi!</b>",
  "parse_mode"=>"html",
  "reply_markup"=>$panel,
  ]);
  unlink("Maker_UzXbot/$chatid.step");
  }
  }

if($text=="2-kanal" and $chatid==$admin){
  typing($chatid);
  stepbot($chatid,"kanal1");
  Maker_UzX("sendMessage",[
  "chat_id"=>$admin,
  "text"=>"<b>Kanal userini yuboring:</b>\n<b>Namuna: Blogim_Uzb @ belgi shartmas!</b>",
  "parse_mode"=>"html",
  "reply_markup"=>$panel,
  ]);
  }
  
  if($step=="kanal1" and $chatid==$admin){
  typing($chatid);
  if($text=="📨 Barchaga xabar yuborish" or $text=="🔗 Referal narxi" or $text=="📱 Hisobni tekshirish" or $text=="💳 Hisob to'ldirish" or $text=="🔐 Blokdan olish" or $text=="🔒 Bloklash" or $text=="📤 Minimal pul yechish" or $text=="⬅ Orqaga"){
  }else{
  file_put_contents("ch2.txt","$text");
  Maker_UzX("sendMessage",[
  "chat_id"=>$admin,
  "text"=>"<b>2-Kanal @$text ga o'zgardi!</b>",
  "parse_mode"=>"html",
  "reply_markup"=>$panel,
  ]);
  unlink("Maker_UzXbot/$chatid.step");
  }
  }

if($text=="3-kanal" and $chatid==$admin){
  typing($chatid);
  stepbot($chatid,"kanal2");
  Maker_UzX("sendMessage",[
  "chat_id"=>$admin,
  "text"=>"<b>Kanal userini yuboring:</b>\n<b>Namuna: Blogim_Uzb @ belgi shartmas!</b>",
  "parse_mode"=>"html",
  "reply_markup"=>$panel,
  ]);
  }
  
  if($step=="kanal2" and $chatid==$admin){
  typing($chatid);
  if($text=="📨 Barchaga xabar yuborish" or $text=="🔗 Referal narxi" or $text=="📱 Hisobni tekshirish" or $text=="💳 Hisob to'ldirish" or $text=="🔐 Blokdan olish" or $text=="🔒 Bloklash" or $text=="📤 Minimal pul yechish" or $text=="⬅ Orqaga"){
  }else{
  file_put_contents("ch3.txt","$text");
  Maker_UzX("sendMessage",[
  "chat_id"=>$admin,
  "text"=>"<b>1-Kanal @$text ga o'zgardi!</b>",
  "parse_mode"=>"html",
  "reply_markup"=>$panel,
  ]);
  unlink("Maker_UzXbot/$chatid.step");
  }
  }

if($text=="📨 Barchaga xabar yuborish" and $chatid==$admin){
typing($chatid);
stepbot($chatid,"send_post");
      Maker_UzX("sendMessage",[
      "chat_id"=>$chatid,
      "text"=>"<b>Rasmli xabar matnini kiriting. Xabar turi markdown:</b>",
      "parse_mode"=>"html",
          "reply_markup"=>$panel,
          ]);
            }

     if($step=="send_post" and $chatid==$admin){
        $file_id = $message->photo[0]->file_id;
        $caption = $message->caption;
                $ok = Maker_UzX("sendPhoto",[
                  "chat_id"=>$chatid,
                  "photo"=>$file_id,
                  "caption"=>$caption,
                  "parse_mode"=>"markdown",
                ]);
                if($ok->ok){
                  Maker_UzX("sendPhoto",[
                    "chat_id"=>$chatid,
                    "photo"=>$file_id,
                      "caption"=>"$caption\n\nYaxshi, rasmni qabul qildim!\nEndi tugmani na‘muna bo'yicha joylang.\n
<pre>[Maker_UzX+https://t.me/maker_uzx]\n[Yangiliklar+https://t.me/blogim_uzb]</pre>",//qoy
"parse_mode"=>"html",
                      "disable_web_page_preview"=>true,
                    ]);
             file_put_contents("Maker_UzXbot/$chatid.text","$file_id{set}$caption");
             stepbot($chatid,"xabar_tugma");
         }
     }
     
    if($step=="xabar_tugma" and $chatid==$admin){
      $xabar = Maker_UzX("sendMessage",[
        "chat_id"=>$chatid,
        "text"=>"Connections...",
      ])->result->message_id;
      Maker_UzX("deleteMessage",[
        "chat_id"=>$chat_id,
        "message_id"=>$xabar,
      ]);
   $usertext = file_get_contents("Maker_UzXbot/$chatid.text");
   $fileid = explode("{set}",$usertext);
   $file_id = $fileid[0];
   $caption = $fileid[1];
       preg_match_all("|\[(.*)\]|U",$text,$ouvt);
$keyboard = [];
foreach($ouvt[1] as $ouut){
$ot = explode("+",$ouut);
array_push($keyboard,[["url"=>"$ot[1]", "text"=>"$ot[0]"],]);
}
$ok = Maker_UzX("sendPhoto",[
"chat_id"=>$chatid,
"photo"=>$file_id,
"caption"=>"Sizning rasmingiz ko‘rinishi:\n\n".$caption,
"parse_mode"=>"html",
"reply_markup"=>json_encode(
["inline_keyboard"=>
$keyboard
]),
]);
if($ok->ok){
$userlar = file_get_contents("Maker_UzX.bot");
$count = substr_count($userlar,"\n");
$count_member = count(file("Maker_UzX.bot"))-1;
  $ids = explode("\n",$userlar);
  foreach ($ids as $line => $id) {
    $clear = Maker_UzX("sendPhoto",[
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
unlink("Maker_UzXbot/$chatid.step");
}

if($clear){
$userlar = file_get_contents("Maker_UzX.bot");
$count = substr_count($userlar,"\n");
$count_member = count(file("Maker_UzX.bot"))-1;
  Maker_UzX("sendMessage",[
    "chat_id"=>$chatid,
    "text"=>"Xabar <b>$count_member</b> userlarga yuborildi!",
    "parse_mode"=>"html",
  ]);
}
}else{
  Maker_UzX("sendMessage",[
    "chat_id"=>$chatid,
    "text"=>"Tugmani kiritishda xato bor. Iltimos, qaytadan yuboring:",
  ]);
unlink("Maker_UzXbot/$chatid.step");  
}
}

if($text=="📱 Hisobni tekshirish" and $chatid==$admin){
typing($chatid);
stepbot($chatid,"result");
Maker_UzX("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchini ID raqamini kiriting:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($step=="result" and $chatid==$admin){
typing($chatid);
if($text=="📨 Barchaga xabar yuborish" or $text=="🔗 Referal narxi" or $text=="📱 Hisobni tekshirish" or $text=="💳 Hisob to'ldirish" or $text=="🔐 Blokdan olish" or $text=="🔒 Bloklash" or $text=="📤 Minimal rubl yechish" or $text=="⬅ Orqaga"){
}else{
$sum = file_get_contents("Maker_UzX/$text.pul");
$referal = file_get_contents("Maker_UzX/$text.referal");
$raqam = file_get_contents("Maker_UzX/$text.contact");
Maker_UzX("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchi hisobi:</b> <code>$sum</code>\n<b>Foydalanuvchi referali:</b> <code>$referal</code>\n<b>Foydalanuvchi raqami:</b> <code>$raqam</code>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}
}

if($text=="💳 Hisob to'ldirish" and $chatid==$admin){
typing($chatid);
stepbot($chatid,"coin");
Maker_UzX("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchi hisobini necha rublga toʻldirmoqchisiz:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($step=="coin" and $chatid==$admin){
typing($chatid);
file_put_contents("Maker_UzX/$chatid.coin",$text);
if($text=="📨 Barchaga xabar yuborish" or $text=="🔗 Referal narxi" or $text=="📱 Hisobni tekshirish" or $text=="💳 Hisob to'ldirish" or $text=="🔐 Blokdan olish" or $text=="🔒 Bloklash" or $text=="📤 Minimal rubl yechish" or $text=="⬅ Orqaga"){
}else{
stepbot($chatid,"pay");
Maker_UzX("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchi ID raqamini kiriting:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}
}

if($step=="pay" and $chatid==$admin){
typing($chatid);
if($text=="📨 Barchaga xabar yuborish" or $text=="🔗 Referal narxi" or $text=="📱 Hisobni tekshirish" or $text=="💳 Hisob to'ldirish" or $text=="🔐 Blokdan olish" or $text=="🔒 Bloklash" or $text=="📤 Minimal rubl yechish" or $text=="⬅ Orqaga"){
}else{
$summa = file_get_contents("Maker_UzX/$chatid.coin");
$sum =  file_get_contents("Maker_UzX/$text.pul");
$jami = $sum + $summa;
file_put_contents("Maker_UzX/$text.pul","$jami");
Maker_UzX("sendMessage",[
   "chat_id"=>$text,
          "text"=>"💰 Hisobingiz: $summa rublga to'ldirildi!\nHozirgi hisobingiz: $jami",
]);
Maker_UzX("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchi balansi toʻldirildi!</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
unlink("Maker_UzXbot/$chatid.step");
}
}

if($text=="➕ Pul berish" and $chatid==$admin1){
typing($chatid);
stepbot($chatid,"coinpul");
Maker_UzX("sendMessage",[
"chat_id"=>$admin1,
"text"=>"<b>Foydalanuvchi hisobini necha rublga toʻldirmoqchisiz:</b>",
"parse_mode"=>"html",
"reply_markup"=>$adminpanel,
]);
}

if($step=="coinpul" and $chatid==$admin1){
typing($chatid);
file_put_contents("Maker_UzX/$chatid.coin",$text);
if($text=="📨 Barchaga xabar yuborish" or $text=="🔗 Referal narxi" or $text=="📱 Hisobni tekshirish" or $text=="💳 Hisob to'ldirish" or $text=="🔐 Blokdan olish" or $text=="🔒 Bloklash" or $text=="📤 Minimal pul yechish" or $text=="⬅ Orqaga"){
}else{
stepbot($chatid,"paypul");
Maker_UzX("sendMessage",[
"chat_id"=>$admin1,
"text"=>"<b>Foydalanuvchi ID raqamini kiriting:</b>",
"parse_mode"=>"html",
"reply_markup"=>$adminpanel,
]);
}
}

if($step=="paypul" and $chatid==$admin1){
typing($chatid);
if($text=="📨 Barchaga xabar yuborish" or $text=="🔗 Referal narxi" or $text=="📱 Hisobni tekshirish" or $text=="💳 Hisob to'ldirish" or $text=="🔐 Blokdan olish" or $text=="🔒 Bloklash" or $text=="📤 Minimal pul yechish" or $text=="⬅ Orqaga"){
}else{
$summa = file_get_contents("Maker_UzX/$chatid.coin");
$sum =  file_get_contents("Maker_UzX/$text.pul");
$jami = $sum + $summa;
file_put_contents("Maker_UzX/$text.pul","$jami");
Maker_UzX("sendMessage",[
   "chat_id"=>$text,
          "text"=>"💰 Hisobingiz: $summa rublga to'ldirildi!\nHozirgi hisobingiz: $jami",
]);
Maker_UzX("sendMessage",[
"chat_id"=>$admin1,
"text"=>"<b>Foydalanuvchi balansi toʻldirildi!</b>",
"parse_mode"=>"html",
"reply_markup"=>$adminpanel,
]);
unlink("Maker_UzXbot/$chatid.step");
}
}

if($text=="➖ Pul ayrish" and $chatid==$admin1){
typing($chatid);
stepbot($chatid,"coinpulayrish");
Maker_UzX("sendMessage",[
"chat_id"=>$admin1,
"text"=>"<b>Foydalanuvchi hisobini necha rublga ayirmoqchisiz:</b>",
"parse_mode"=>"html",
"reply_markup"=>$adminpanel,
]);
}

if($step=="coinpulayrish" and $chatid==$admin1){
typing($chatid);
file_put_contents("Maker_UzX/$chatid.coin",$text);
if($text=="📨 Barchaga xabar yuborish" or $text=="🔗 Referal narxi" or $text=="📱 Hisobni tekshirish" or $text=="💳 Hisob to'ldirish" or $text=="🔐 Blokdan olish" or $text=="🔒 Bloklash" or $text=="📤 Minimal pul yechish" or $text=="⬅ Orqaga"){
}else{
stepbot($chatid,"paypulid");
Maker_UzX("sendMessage",[
"chat_id"=>$admin1,
"text"=>"<b>Foydalanuvchi ID raqamini kiriting:</b>",
"parse_mode"=>"html",
"reply_markup"=>$adminpanel,
]);
}
}

if($step=="paypulid" and $chatid==$admin1){
typing($chatid);
if($text=="📨 Barchaga xabar yuborish" or $text=="🔗 Referal narxi" or $text=="📱 Hisobni tekshirish" or $text=="💳 Hisob to'ldirish" or $text=="🔐 Blokdan olish" or $text=="🔒 Bloklash" or $text=="📤 Minimal pul yechish" or $text=="⬅ Orqaga"){
}else{
$summa = file_get_contents("Maker_UzX/$chatid.coin");
$sum =  file_get_contents("Maker_UzX/$text.pul");
$jami = $sum - $summa;
file_put_contents("Maker_UzX/$text.pul","$jami");
Maker_UzX("sendMessage",[
   "chat_id"=>$text,
          "text"=>"💰 Hisobingiz: $summa rublga ayrildi!\nHozirgi hisobingiz: $jami",
]);
Maker_UzX("sendMessage",[
"chat_id"=>$admin1,
"text"=>"<b>Foydalanuvchi balansi ayrildi!</b>",
"parse_mode"=>"html",
"reply_markup"=>$adminpanel,
]);
unlink("Maker_UzXbot/$chatid.step");
}
}

if($text=="🔗 Referal narxi" and $chatid==$admin){
typing($chatid);
stepbot($chatid,"referal");
Maker_UzX("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Referal narxini kiriting:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($step=="referal" and $chatid==$admin){
typing($chatid);
if($text=="📨 Barchaga xabar yuborish" or $text=="🔗 Referal narxi" or $text=="📱 Hisobni tekshirish" or $text=="💳 Hisob to'ldirish" or $text=="🔐 Blokdan olish" or $text=="🔒 Bloklash" or $text=="📤 Minimal rubl yechish" or $text=="⬅ Orqaga"){
}else{
file_put_contents("Maker_UzX/referal.sum","$text");
Maker_UzX("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Referal taklif qilish narxi: $text rublga o'zgardi!</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
unlink("Maker_UzXbot/$chatid.step");
}
}

if($text=="🔐 Blokdan olish" and $chatid==$admin){
stepbot($chatid,"unban");
Maker_UzX("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchini ID raqamini kiriting:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($step=="unban" and $chatid==$admin){
unlink("Maker_UzX/$text.ban");
if($text=="📨 Barchaga xabar yuborish" or $text=="🔗 Referal narxi" or $text=="📱 Hisobni tekshirish" or $text=="💳 Hisob to'ldirish" or $text=="🔐 Blokdan olish" or $text=="🔒 Bloklash" or $text=="📤 Minimal rubl yechish" or $text=="⬅ Orqaga"){
}else{
Maker_UzX("sendMessage",[
"chat_id"=>$chatid,
"text"=>"<a href='tg://user?id=$text'>Foydalanuvchi</a> <b>bandan olindi!</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
unlink("Maker_UzXbot/$chatid.step");
}
}

if($text=="🔒 Bloklash" and $chatid==$admin){
stepbot($chatid,"sabab");
Maker_UzX("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchini nima sababdan ban qilmoqchisiz:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($step=="sabab" and $chatid==$admin){
file_put_contents("Maker_UzX/$chatid.sabab","$text");
Maker_UzX("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Foydalanuvchini ID raqamini kiriting:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
stepbot($chatid,"ban");
}

if($step=="ban" and $chatid==$admin){
banstat($text);
$sabab = file_get_contents("Maker_UzX/$chatid.sabab");
file_put_contents("Maker_UzX/$text.sabab","$sabab");
file_put_contents("Maker_UzX/$text.ban","ban");
if($text=="📨 Barchaga xabar yuborish" or $text=="🔗 Referal narxi" or $text=="📱 Hisobni tekshirish" or $text=="💳 Hisob to'ldirish" or $text=="🔐 Blokdan olish" or $text=="🔒 Bloklash" or $text=="📤 Minimal rubl yechish" or $text=="⬅ Orqaga"){
}else{
Maker_UzX("sendMessage",[
"chat_id"=>$chatid,
"text"=>"<a href='tg://user?id=$text'>Foydalanuvchi</a> <b>banlandi!</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
unlink("Maker_UzXbot/$chatid.step");
Maker_UzX("sendMessage",[
"chat_id"=>$text,
"text"=>"<b>Hurmatli foydalanuvchi!</b>\n<b>Siz botdan banlandingiz. Shuning uchun botni ishlata olmaysiz!</b>",
"parse_mode"=>"html",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"📃 Batafsil maʼlumot","callback_data"=>"sabab"],],
]
]),
]);
}
}

if($text=="🔐 Minimal rubl yechish" and $chatid==$admin){
typing($chatid);
stepbot($chatid,"minimalsumma");
Maker_UzX("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Minimal rubl yechish narxini kiriting:</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
}

if($step=="minimalsumma" and $chatid==$admin){
typing($chatid);
if($text=="📨 Barchaga xabar yuborish" or $text=="🔗 Referal narxi" or $text=="📱 Hisobni tekshirish" or $text=="💳 Hisob to'ldirish" or $text=="🔐 Blokdan olish" or $text=="🔒 Bloklash" or $text=="📤 Minimal rubl yechish" or $text=="⬅ Orqaga"){
}else{
file_put_contents("Maker_UzX/minimal.sum","$text");
Maker_UzX("sendMessage",[
"chat_id"=>$admin,
"text"=>"<b>Minimal rubl yechish narxi: $text rublga o'zgardi!</b>",
"parse_mode"=>"html",
"reply_markup"=>$panel,
]);
unlink("Maker_UzXbot/$chatid.step");
}
}

if(mb_stripos($text, "/ch1-")!==false){
  $m1 = explode("-",$text);
 $m2 = $m1[1];
 file_put_contents("ch1.txt","$m2");
 Maker_UzX('sendMessage',[
'chat_id'=>$admin,
'text'=>"1-kanal @$m2 ga o'zgardi!",
 ]);
}
if(mb_stripos($text, "/ch2-")!==false){
  $m1 = explode("-",$text);
 $m2 = $m1[1];
 file_put_contents("ch2.txt","$m2");
 Maker_UzX('sendMessage',[
'chat_id'=>$admin,
'text'=>"2-kanal @$m2 ga o'zgardi!",
 ]);
}
if(mb_stripos($text, "/ch3-")!==false){
  $m1 = explode("-",$text);
 $m2 = $m1[1];
 file_put_contents("ch3.txt","$m2");
 Maker_UzX('sendMessage',[
'chat_id'=>$admin,
'text'=>"3-kanal @$m2 ga o'zgardi!",
 ]);
}
if(mb_stripos($text, "/set-")!==false){
  $m1 = explode("-",$text);
 $m2 = $m1[1];
 file_put_contents("ch4.txt","$m2");
 Maker_UzX('sendMessage',[
'chat_id'=>$admin,
'text'=>"To'lovlar kanali ID raqami -100$m2 ga o'zgardi!",
 ]);
}

if($callbackdata=="back" and $banid==false){
if((joinchat($from_id)=="true") and (phonenumber($from_id)=="true") and ($banid==false)){
Maker_UzX("deleteMessage",[
"chat_id"=>$chat_id,
"message_id"=>$message_id,
]);
Maker_UzX("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"<b>Kerakli boʻlimni tanlang</b> 👇",
"parse_mode"=>"html",
"reply_markup"=>$menu,
]);
}
}

if($text=="💶 Rubl ishlash" and $ban==false){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
if($user){
$username = "@$user";
}else{
$username = "$firstname";
}
Maker_UzX("sendMessage",[
    "chat_id"=>$chatid,
"photo"=>"",
    "text"=>"<b>Hurmatli $firstname botimizdan Rubl ishlash uchun pastdagi referal havolani do‘stlaringizga ulashing va Rubl ishlang!</b>

<i>Taklif havolangiz👇</i>

https://t.me/$botname?start=$chatid",
"parse_mode"=>"html",
"disable_web_page_preview"=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"💶 Rubl ishlashni boshlash","switch_inline_query"=>$chatid],],
]
]),
]);
}
}

if($text=="📱 Kabinet" and $ban==false){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
Maker_UzX("sendMessage",[
"chat_id"=>$chatid,
"photo"=>"",
"text"=>"<b>Sizning balansingiz:</b> $sum <b>rubl</b>
<b>Taklif qilgan do‘stlaringiz:</b> $referal <b>ta</b>
<b>Sizning raqamingiz:</b> +$contact

<b>Rubl yechib olish uchun minimal summa:</b> <code>$minimalsumma</code> <b>rubl.</b>",
"parse_mode"=>"html",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"📤 Rubl yechish","callback_data"=>"production"],],
]
]),
]);
}
}

if($text=="🏆 Reyting" and $ban==false){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
$reyting = reyting();
Maker_UzX("sendMessage",[
"chat_id"=>$chatid,
"text"=>"$reyting

✅<b>Bot to‘lab bergan jami summa: $jami rubl.</b>",
"parse_mode"=>"html",
"reply_markup"=>$menu,
]);
}
}

if($text=="⬅ Orqaga" and $ban==false){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
addstat($chatid);
Maker_UzX("sendMessage",[
"chat_id"=>$chatid,
"text"=>"<b>Kerakli boʻlimni tanlang</b> 👇",
"parse_mode"=>"html",
"reply_markup"=>$menu,
]);
unlink("Maker_UzX/$chatid.step");
unlink("Maker_UzXbot/$chatid.step");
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
$reply = Maker_UzX("sendMessage",[
"chat_id"=>$fromid,
"text"=>"<b>Bosh menyu</b>",
"parse_mode"=>"html",
"reply_markup"=>$menu,
])->result->message_id;
Maker_UzX("sendMessage",[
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
$idref = "Maker_UzX/$refid.id";
$idrefs = file_get_contents($idref);
$userlar = file_get_contents("Maker_UzX.bot");
$explode = explode("\n",$userlar);
if(!in_array($chatid,$explode)){
file_put_contents("Maker_UzX.bot","\n".$chatid,FILE_APPEND);
}
if($refid==$chatid and $ban==false){
      Maker_UzX("sendMessage",[
      "chat_id"=>$chatid,
      "text"=>"☝️ <b>Hurmatli foydalanuvchi!</b>\n<b>Botga o'zingizni taklif qila olmaysiz!</b>",
      "parse_mode"=>"html",
      "reply_to_message_id"=>$messageid,
      ]);
      }else{
    if((stripos($userlar,"$chatid")!==false) and ($ban==false)){
      Maker_UzX("sendMessage",[
      "chat_id"=>$chatid,
      "text"=>"<b>Hurmatli foydalanuvchi!</b>\n<b>Siz do'stingizga referal bo'la olmaysiz, agar ushbu holat yana takrorlansa, siz botdan blocklanishingiz mumkin!</b>",
"parse_mode"=>"html",
"reply_to_message_id"=>$messageid,
]);
}else{
$id = "$chatid\n";
$handle = fopen("$idref","a+");
fwrite($handle,$id);
fclose($handle);
file_put_contents("Maker_UzX/$fromid.referalid","$refid");
file_put_contents("Maker_UzX/$fromid.channel","false");
file_put_contents("Maker_UzX/$fromid.login","false");
      Maker_UzX("sendMessage",[
      "chat_id"=>$refid,
"text"=>"<b>👏 Tabriklaymiz! Siz do'stingiz</b> <a href='tg://user?id=$chatid'>foydalanuvchi</a><b>ni botga taklif qildingiz!</b>\n<b>Do'stingiz kanalimizga a'zo bo'lmagunicha, biz sizga referal rubli taqdim etmaymiz!</b>",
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
Maker_UzX("deleteMessage",[
"chat_id"=>$from_id,
"message_id"=>$message_id,
]);
$reply = Maker_UzX("sendMessage",[
"chat_id"=>$from_id,
"text"=>"<b>Bosh menyu</b>",
"parse_mode"=>"html",
"reply_markup"=>$menu,
])->result->message_id;
Maker_UzX("sendMessage",[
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
if(file_exists("Maker_UzX/".$from_id.".referalid")){
$referalid = file_get_contents("Maker_UzX/".$from_id.".referalid");
if(joinchat($referalid)=="true"){
$is_user = file_get_contents("Maker_UzX/".$from_id.".channel");
$login = file_get_contents("Maker_UzX/".$from_id.".login");
if($is_user=="false" and $login=="false"){
$minimal = $referalsum / 2;
$user = file_get_contents("Maker_UzX/".$referalid.".pul");
$user = $user + $minimal;
file_put_contents("Maker_UzX/".$referalid.".pul","$user");
$referal = file_get_contents("Maker_UzX/".$referalid.".referal");
$referal = $referal + 1;
file_put_contents("Maker_UzX/".$referalid.".referal",$referal);
file_put_contents("Maker_UzX/".$from_id.".channel","true");
$firstname = str_replace(["<",">","/"],["","",""],$firstname);
Maker_UzX("sendMessage",[
"chat_id"=>$referalid,
"text"=>"<b>👏 Tabriklaymiz! Sizning do'stingiz</b> <a href='tg://user?id=".$from_id."'>".$first_name."</a> <b>kanallarga a'zo bo'ldi.</b>\n<b>Sizga ".$minimal." rubl taqdim etildi!</b>\n<b>Do'stingiz roʻyxatdan oʻtsa, sizga yana ".$minimal." rubl taqdim etiladi!</b>",
"parse_mode"=>"html",
"reply_markup"=>$menu,
]);
}
}
}
}
}else{
Maker_UzX("answerCallbackQuery",[
"callback_query_id"=>$id,
"text"=>"Siz hali kanallarga aʼzo boʻlmadingiz!",
"show_alert"=>false,
]);
}
}

if($callbackdata=="production" and $banid==false){
if((joinchat($from_id)=="true") and (phonenumber($from_id)=="true") and ($banid==false)){
if($sumid>=$minimalsumma){
    Maker_UzX("deleteMessage",[
    "chat_id"=>$chat_id,
    "message_id"=>$message_id,
]);
 Maker_UzX("sendMessage",[
    "chat_id"=>$chat_id,
          "text"=>"💰 <b>Sizning hisobingizda: $sumid rubl mavjud!</b>\n<b>rublingizni yechib olish uchun hamyonlarni birini tanlang!</b>",
          "parse_mode"=>"html",
          "reply_markup"=>json_encode([
              "inline_keyboard"=>[
                  [["text"=>"💳 Click","callback_data"=>"click"],["text"=>"™️ Paynet","callback_data"=>"paynet"],],
                  [["text"=>"⬅ Orqaga","callback_data"=>"back"],],
                  ]
                  ])
                  ]);
        }else{
          $som = $minimalsumma - $sumcallback;
          Maker_UzX("answerCallbackquery",[
              "callback_query_id"=>$id,
              "text"=>"☝️ Sizning hisobingizda mablag' yetarli emas!\nSizga yana mablag'ni yechib olish uchun $som rubl kerak!\nSizning hisobingizda: $sumid rubl mavjud!",
              "show_alert"=>true,
]);
}
}
}

if($callbackdata=="paynet" and $banid==false){ 
if((joinchat($from_id)=="true") and (phonenumber($from_id)=="true") and ($banid==false)){
if($sumid>=$minimalsumma){
  $paynet = file_get_contents("Maker_UzX/$chat_id.paynet");
          Maker_UzX("deleteMessage",[
    "chat_id"=>$chat_id,
    "message_id"=>$message_id,
]);
 Maker_UzX("sendMessage",[
    "chat_id"=>$chat_id,
              "text"=>"❗️ Paynet qilmoqchi bo'lgan telefon raqamingizni kiriting!\nNa'muna: 998xxxxxxxxx",
          "reply_markup"=>json_encode([
             "one_time_keyboard"=>true,
"resize_keyboard"=>true,
    "keyboard"=>[
            [["text"=>"$paynet"],],
    [["text"=>"⬅ Orqaga"],],
                  ]
                  ])
                  ]);
stepbot($chat_id,"raqam");
        }else{
          $som = $minimalsumma - $sumcallback;
          Maker_UzX("answerCallbackquery",[
              "callback_query_id"=>$id,
              "text"=>"☝️ Sizning hisobingizda mablag' yetarli emas!\nSizga yana mablag'ni yechib olish uchun $som rubl kerak!\nSizning hisobingizda: $sumid rubl mavjud!",
              "show_alert"=>true,
]);
}
}
}

if($step=="raqam" and $ban==false){
if(strlen($text)==12){
if($sum>=$minimalsumma){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
$hisob = file_get_contents("Maker_UzX/$chatid.pul");
stepbot($chatid,"summa");
              Maker_UzX("sendMessage",[
                  "chat_id"=>$chatid,
                  "text"=>"💳 To'lov miqdorini kiriting.\n💰 Sizning hisobingizda: $hisob rubl mavud!",
"reply_markup"=>json_encode([
             "one_time_keyboard"=>true,
"resize_keyboard"=>true,
    "keyboard"=>[
            [["text"=>"$sum"],],
    [["text"=>"⬅ Orqaga"],],
                  ]
                  ])
                  ]);
file_put_contents("Maker_UzX/$chatid.paynet","$text");
file_put_contents("Maker_UzX/$chatid.raqam","$text");
}
}
    }else{
          Maker_UzX("sendMessage",[
              "chat_id"=>$chatid,
              "text"=>"❗️ Paynet qilmoqchi bo'lgan telefon raqamingizni kiriting!\nNa'muna: 998xxxxxxxxx",
              ]);
}
}

if($step=="summa" and $sum>=$minimalsumma and $step!="raqam" and $ban==false){
if($text=="/start" or $text=="⬅ Orqaga"){
unlink("Maker_UzXbot/$chatid.step");
}else{
if(stripos($text,"998")!==false){
}else{
$hisob = file_get_contents("Maker_UzX/$chatid.pul");
if($text>=$minimalsumma and $hisob>=$text){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
$puts = $hisob - $text;
file_put_contents("Maker_UzX/$chatid.pul","$puts");
$jami = file_get_contents("Maker_UzX/summa.text");
$jami = $jami + $text;
file_put_contents("Maker_UzX/summa.text","$jami");
file_put_contents("Maker_UzX/$chatid.textsum","$text");
       $first_name = str_replace(["[","]","|"],["","",""],$firstname);
       Maker_UzX("sendMessage",[
           "chat_id"=>$chatid,
           "text"=>"⏰ So'rovlar yakunlandi!\nTo'lov 24 soat ichida amalga oshiriladi!\nTo'lov qilinganligi haqida sizga o'zimiz bot orqali xabar beramiz!",
"reply_markup"=>$menu,
]);
          Maker_UzX("sendMessage",[
              "chat_id"=>"-100$ch4",
              "text"=>"💳 Foydalanuvchi rubl yechib olmoqchi!\nKimdan: $firstname\nRaqami: $paynet\nTo'lov miqdori: $text rubl",
          "parse_mode"=>"markdown",
          "reply_markup"=>json_encode([
                  "inline_keyboard"=>[
                      [["callback_data"=>"send|$chatid|$firstname","text"=>"💳 To'lov qabul qilindi"]],
[["callback_data"=>"no|$chatid|$firstname","text"=>"💳 To'lov bekor qilindi"]],
[["callback_data"=>"ban|$chatid|$firstname","text"=>"🔒 Bloklash"]],
                        ]
                       ])
                      ]);
unlink("Maker_UzXbot/$chatid.step");
        }
}else{
Maker_UzX("sendmessage",[
"chat_id"=>$chatid,
            "text"=>"💵 Sizning hisobingizda siz yechib olmoqchi bo'lgan rubl mavjud emas!\nSiz faqat $hisob rubl  yechib olishingiz mumkin!",
          ]);
unlink("Maker_UzXbot/$chatid.step");
}
}
}
}

if($callbackdata=="click" and $banid==false){
if($sumid>=$minimalsumma){
if((joinchat($from_id)=="true") and (phonenumber($from_id)=="true") and ($banid==false)){
$clickraqam = file_get_contents("Maker_UzX/$chat_id.click");
     Maker_UzX("deleteMessage",[
    "chat_id"=>$chat_id,
    "message_id"=>$message_id,
]);
 Maker_UzX("sendMessage",[
    "chat_id"=>$chat_id,
              "text"=>"❗️ Click karta raqamingizni kiriting!\nNa'muna: 8600000000000000",
          "reply_markup"=>json_encode([
             "one_time_keyboard"=>true,
"resize_keyboard"=>true,
    "keyboard"=>[
            [["text"=>"$clickraqam"],],
                  [["text"=>"⬅ Orqaga"],],
                  ]
                  ])
                  ]);
stepbot($chat_id,"clickraqam");
        }else{
          $som = $minimalsumma - $sum;
          Maker_UzX("answerCallbackquery",[
              "callback_query_id"=>$id,
              "text"=>"☝️ Sizning hisobingizda mablag' yetarli emas!\nSizga yana mablag'ni yechib olish uchun $som rubl kerak!\nSizning hisobingizda: $sumid rubl mavjud!",
              "show_alert"=>true,
]);
}
}
}

if($step=="clickraqam" and $ban==false){
if(strlen($text)==16){
if($sum>=$minimalsumma){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
$hisob = file_get_contents("Maker_UzX/$chatid.pul");
stepbot($chatid,"clicksumma");
              Maker_UzX("sendMessage",[
                  "chat_id"=>$chatid,
                  "text"=>"💳 To'lov miqdorini kiriting.\n💰 Sizning hisobingizda: $hisob rubl mavud!",
"reply_markup"=>json_encode([
             "one_time_keyboard"=>true,
"resize_keyboard"=>true,
    "keyboard"=>[
            [["text"=>"$sum"],],
    [["text"=>"⬅ Orqaga"],],
                  ]
                  ])
                  ]);
              file_put_contents("Maker_UzX/$chatid.click","$text");
file_put_contents("Maker_UzX/$chatid.raqam","$text");
}
}
}else{
Maker_UzX("sendMessage",[
"chat_id"=>$chatid,
"text"=>"❗️ Click karta raqamingizni kiriting!\nNa'muna: 8600000000000000",
              ]);
      }
    }

if($step=="clicksumma" and $sum>=$minimalsumma and $step!="clickraqam" and $ban==false){
if($text=="/start" or $text=="⬅ Orqaga"){
Maker_UzX("Maker_UzXbot/$chatid.step");
}else{
if(stripos($text,"8600")!==false){
}else{
$hisob = file_get_contents("Maker_UzX/$chatid.pul");
if($text>=$minimalsumma and $hisob>=$text){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
$puts = $hisob - $text;
file_put_contents("Maker_UzX/$chatid.pul","$text");
file_put_contents("Maker_UzX/$chatid.pul","$puts");
$jami = file_get_contents("Maker_UzX/summa.text");
$jami = $jami + $text;
file_put_contents("Maker_UzX/summa.text","$jami");
file_put_contents("Maker_UzX/$chatid.textsum","$text");
       $firstname = str_replace(["[","]","|"],["","",""],$firstname);
       Maker_UzX("sendMessage",[
           "chat_id"=>$chatid,
           "text"=>"⏰ So'rovlar yakunlandi!\nTo'lov 24 soat ichida amalga oshiriladi!\nTo'lov qilinganligi haqida sizga o'zimiz bot orqali xabar beramiz!",
"reply_markup"=>$menu,
]);
          Maker_UzX("sendMessage",[
              "chat_id"=>"-100$ch4",
              "text"=>"💳 Foydalanuvchi rubl yechib olmoqchi!\nKimdan: $firstname\nRaqami: $click\nTo'lov miqdori: $text rubl",
          "parse_mode"=>"markdown",
          "reply_markup"=>json_encode([
                  "inline_keyboard"=>[
                      [["callback_data"=>"send|$chatid|$firstname","text"=>"💳 To'lov qabul qilindi"]],
[["callback_data"=>"no|$chatid|$firstname","text"=>"💳 To'lov bekor qilindi"]],
[["callback_data"=>"ban|$chatid|$firstname","text"=>"🔒 Bloklash"]],
                        ]
                       ])
                      ]);
                      unlink("Maker_UzXbot/$chatid.step");
                    }
                    }else{
          Maker_UzX("sendMessage",[
              "chat_id"=>$chatid,
            "text"=>"💵 Sizning hisobingizda siz yechib olmoqchi bo'lgan rubl mavjud emas!\nSiz faqat $hisob rubl  yechib olishingiz mumkin!",
              "reply_markup"=>$menu,
]);
unlink("Maker_UzXbot/$chatid.step");
}
}
}
}

if((stripos($callbackdata,"send|")!==false) and ($from_id=="ADMIN_ID")){
    Maker_UzX("deleteMessage",[
    "chat_id"=>$chat_id,
    "message_id"=>$message_id,
]); 
       $ex = explode("|",$callbackdata);
       $id = $ex[1];
       $name = $ex[2];
$raqam = file_get_contents("Maker_UzX/$id.raqam");
$referal = file_get_contents("Maker_UzX/$id.referal");
$miqdor = file_get_contents("Maker_UzX/$id.textsum");
Maker_UzX("sendMessage",[
"chat_id"=>"-100$ch4",
"text"=>"*💳 Foydalanuvchi rubli toʻlab berildi!*\n\n👤 *Foydalanuvchii*: $name\n🔢 *Raqami:* `$raqam`\n*👥 Taklif qilgan aʼzolari:* `$referal`\n💰 *To'lov miqdori:* `$miqdor` *rubl*\n\n✅ *Muvaffaqiyatli oʻtkazildi!*",
"parse_mode"=>"markdown",
]);
       Maker_UzX("sendMessage",[
              "chat_id"=>$id,
              "text"=>"<b>Assalom-u alaykum, $name!</b>\n<b>Sizning botdan yechib olgan rublingiz to'lab berildi!\nIltimos, o'z fikringizni qoldiring!</b>",
              "parse_mode"=>"html",
]);
}

if((stripos($callbackdata,"no|")!==false) and ($from_id=="ADMIN_ID")){
        Maker_UzX("deleteMessage",[
    "chat_id"=>$chat_id,
    "message_id"=>$message_id,
]); 
       $ex = explode("|",$callbackdata);
       $id = $ex[1];
       $name = $ex[2];
       Maker_UzX("sendMessage",[
              "chat_id"=>$id,
              "text"=>"<b>Assalom-u alaykum, $name!</b>\n<b>Sizning botdan yechib olgan rublingiz bekor qilindi!</b>",
              "parse_mode"=>"html",
               "reply_markup"=>$menu,
]);
}

if((stripos($callbackdata,"ban|")!==false) and ($from_id=="ADMIN_ID")){
        Maker_UzX("deleteMessage",[
    "chat_id"=>$chat_id,
    "message_id"=>$message_id,
]); 
       $ex = explode("|",$callbackdata);
       $id = $ex[1];
       $name = $ex[2];
file_put_contents("Maker_UzX/$id.ban","ban");
Maker_UzX("sendMessage",[
"chat_id"=>$id,
"text"=>"<b>Hurmatli foydalanuvchi!</b>\n<b>Siz botdan blocklandingiz. Shuning uchun botni ishlata olmaysiz!</b>",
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
Maker_UzX("answerInlineQuery",[
"inline_query_id"=>$update->inline_query->id,
"cache_time"=>1,
"results"=>json_encode([[
"type"=>"article",
"id"=>base64_encode(1),
"title"=>"🎈 Unikal havola-taklifnoma",
"description"=>"$username doʻstingizdan unikal havola-taklifnoma",
"thumb_url"=>"https://yearling-truck.000webhostapp.com/demo/download.png",
"input_message_content"=>[
"disable_web_page_preview"=>true,
"parse_mode"=>"html",
"message_text"=>"✅ <b>$botname tizimining rasmiy boti</b> 🤖\n\n🎈 $username do'stingizdan unikal havola-taklifnoma.\n\n👇 Boshlash uchun bosing:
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
Maker_UzX("sendMessage",[
"chat_id"=>$chatid,
"photo"=>"",
"text"=>"<b>Savol - botda qanday qilib rubl ishlash mumkin?</b>\n\n<b>Javob - botda rubl ishlash juda oson, rubl ishlash tugmasini bosing. Sizga berilgan unikal-havolani doʻstlaringizga yuboring. Doʻstingiz siz tarqatgan havola orqali botga kirib, bot bergan kanallarga a'zo bo‘lsa, biz sizning bot hisobingizga $referalsum soʻm oʻtkazamiz.</b>\n\n<b>Qanday qilib  botdan chiqarish mumkin? rubllarni chiqarish to'g'ridan-to'g'ri sizning mobil telefoningizning hisobiga yoki kartangiz hisobiga amalga oshiriladi:
Beeline, Ucell, Uzmobile, MOBIUZ (UMS), Perfectum, Click.</b>

<b>💳 Barcha to'lovlarni <a href='tg://user?id=$admin'>Homiy</a> amalga oshiradi.</b>",
"parse_mode"=>"html",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"👤 Admin","url"=>"https://t.me/$adminuser"],],
]
]),
]);
}
}

if($text=="📊 Statistika" and $ban==false){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
$userlar = file_get_contents("Maker_UzX.bot");
$count = substr_count($userlar,"\n");
$member = count(file("Maker_UzX.bot"))-1;
$banusers = file_get_contents("Maker_UzX.ban");
$bancount = substr_count($userlar,"\n");
$banmember = count(file("Maker_UzX.ban"))-1;
    Maker_UzX("sendMessage",[
"chat_id"=>$chatid,
"text"=>"<b>📊BOT STATISTIKASI</b>

<b>🤖 Botdagi a‘zolar soni:</b> $member <b>ta</b>
<b>📛 Botdan ban olganlar:</b> $banmember <b>ta</b>
<b>👥 Siz botga taklif qilgan aʼzolar soni:</b> <code>$referal</code> ta.

<b>✅ Bot to‘lab bergan jami summa: $jami rubl.</b>",
"parse_mode"=>"html",
]);
}
}

if($callbackdata=="upgrade" and $banid==false){
if((joinchat($from_id)=="true") and (phonenumber($from_id)=="true") and ($banid==false)){
$referal = file_get_contents("Maker_UzX/$chat_id.referal");
$userlar = file_get_contents("Maker_UzX.bot");
$count = substr_count($userlar,"\n");
$member = count(file("Maker_UzX.bot"))-1;
$banusers = file_get_contents("Maker_UzX.ban");
$bancount = substr_count($userlar,"\n");
$banmember = count(file("Maker_UzX.ban"))-1;
Maker_UzX("editMessageText",[
"chat_id"=>$chat_id,
"message_id"=>$message_id,
"text"=>"<b>Botimiz a'zolari soni:</b> <code>$member</code>\n<b>Qora roʻyxatdagi a'zolar soni:</b> <code>$banmember</code>\n<b>Siz botga taklif qilgan aʼzolar soni:</b> <code>$referal</code>\n\n$sana-$soat",
"parse_mode"=>"html",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"♻️ Yangilash","callback_data"=>"upgrade"],],
]
]),
]);
Maker_UzX("answerCallbackQuery",[
"callback_query_id"=>$id,
"text"=>"Botimiz a'zolari soni: $member\nQora roʻyxatdagi a'zolar soni: $banmember\nSiz botga taklif qilgan aʼzolar soni: $referal\n\n$sana-$soat",
"show_alert"=>true,
]);
}
}

if($text=="👨‍💻 Dasturchi" and $ban==false){
if((joinchat($fromid)=="true") and (phonenumber($fromid)=="true") and ($ban==false)){
Maker_UzX("sendPhoto",[
"chat_id"=>$chatid,
"photo"=>"https://t.me/Maker_UzX",
"caption"=>"<b>🤖 Bot dasturchisi:</b> <a href='tg://user?id=1962467047'>OYBEK CODER</a>\n\n<b>🕛 Ish vaqti: 07:00 dan 22:00 gacha</b>\n\n<b>‼️Diqqat! Bot pul to'lab berish yoki to'lab bermasligiga dasturchi javobgar emas!</b>\n\n<b>💳 Barcha to'lovlarni <a href='tg://user?id=$admin'>Homiy</a> amalga oshiradi.</b>",
"parse_mode"=>"html",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"🤖 Bot yaratish","url"=>"https://t.me/Builder_Robot"],],
]
]),
]);
}
}

if($ban==true){
Maker_UzX("deleteMessage",[
"chat_id"=>$chatid,
"message_id"=>$messageid,
]);
Maker_UzX("sendMessage",[
"chat_id"=>$chatid,
"text"=>"<b>Hurmatli foydalanuvchi!</b>\n<b>Siz botdan banlangansiz. Shuning uchun botni ishlata olmaysiz!</b>",
"parse_mode"=>"html",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"📃 Batafsil maʼlumot","callback_data"=>"sabab"],],
]
]),
]);
}

if($banid==true){
Maker_UzX("deleteMessage",[
"chat_id"=>$chat_id,
"message_id"=>$message_id,
]);
Maker_UzX("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"<b>Hurmatli foydalanuvchi!</b>\n<b>Siz botdan banlangansiz. Shuning uchun botni ishlata olmaysiz!</b>",
"parse_mode"=>"html",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[["text"=>"📃 Batafsil maʼlumot","callback_data"=>"sabab"],],
]
]),
]);
}

if($callbackdata=="sabab"){
Maker_UzX("answerCallbackQuery",[
"callback_query_id"=>$id,
"text"=>$sabab,
"show_alert"=>true,
]);
}