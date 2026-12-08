<?php

ob_start();
define('INET_HACK', 'API_TOKEN');
$admin = "ADMIN_ID";  

   function del($nomi){
   array_map('unlink', glob("$nomi"));
   }

   function ty($ch){ 
   return bot('sendChatAction', [
   'chat_id' => $ch,
   'action' => 'typing',
   ]);
} 

function bot($method,$datas=[]){
    $url = "https://api.telegram.org/bot".INET_HACK."/".$method;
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
$botid = bot('getme',['bot'])->result->id;
$botname = bot('getme',['bot'])->result->username;
$tx = $message->text;
$cid = $update->message->chat->id;
$cty = $message->chat->type;
$name = $update->message->from->first_name;
$fadmin = $update->message->from->id;$mtext = $message->text;
$mid = $message->message_id;
$soat = date('H:i:s', strtotime('2 hour'));
$bugun = date('d-M Y',strtotime('2 hour'));
$is_bot = $message->new_chat_member->is_bot;
$title = $message->chat->title;
$new_chat_members = $message->new_chat_member->id;
$capt = $message->caption;
$edname = $editm ->from->first_name;
$message = $update->message;
$mesid = $message->message_id;
$mid = $message->message_id;
$chat_id = $message->chat->id;
$cid = $message->chat->id;
$mtext = $message->text;
$capt = $message->caption;
$forward = $update->message->forward_from;
$editm = $update->edited_message;
$fadmin = $message->from->id;
$cty = $message->chat->type;
$step=file_get_contents("data/$fadmin/name.txt");
$reply = $message->reply_to_message->text;
$data = $update->callback_query->data;
$qid = $update->callback_query->id;
$callcid = $update->callback_query->message->chat->id;
$clid = $update->callback_query->from->id;
$callmid = $update->callback_query->message->message_id;

$update = json_decode(file_get_contents('php://input'));
$data = $update->callback_query->data;
$cid2 = $update->callback_query->message->chat->id; 
$cqid = $update->callback_query->id;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id2 = $update->callback_query->message->message_id;
$soat = date('H:i', strtotime('0 hour'));
$message = $update->message;
$mid = $message->message_id;
$chat_id = $message->chat->id;
$text1 = $message->text;
$gif = $message->animation;
$doc = $message->document;
$title = $message->chat->title;
$fadmin = $message->from->id;
$lang = $message->from->language_code;
$from = $message->from;
$id = $message->reply_to_message->from->id;
$message_id = $message->reply_to_message->message_id;
$from_user_first_name = $message->reply_to_message->from->first_name;
//Yangi odam id si
$new_chat_members = $message->new_chat_member->id;
$lan = $message->new_chat_member->language_code;
$ism = $message->new_chat_member->first_name;
$username = $message->from->username;
$first_name = $message->from->first_name;
$is_bot = $message->new_chat_member->is_bot;
$step = file_get_contents("stat/$chat_id.step");
$guruhlar = file_get_contents("stat/group.list");
$userlar = file_get_contents("stat/user.list");
mkdir("warn");
mkdir("stat");


    if (($new_chat_members != NUll)&&($is_bot!=true)) {
  if((stripos($lan,"fa")!== false) or (stripos($lan,"ar")!==false)){
      $vaqti = strtotime("+999999999999 minutes");
  bot('kickChatMember', [
      'chat_id' => $chat_id,
      'user_id' => $new_chat_members,
      'until_date'=> $vaqti,
    ]);
    }else{
      $test = "";
       bot('sendmessage',[
       'chat_id'=>$chat_id,
       'text'=>$test,
       'parse_mode'=>'html'
       ]);
   }
}

if(isset($text1)){
  if($cty == "group" or $cty == "supergroup"){
    if(stripos($guruhlar,"$chat_id")!==false){
    }else{
    file_put_contents("stat/group.list","$guruhlar\n$chat_id");
    }
  }else{
   $userlar = file_get_contents("stat/user.list");
   if(stripos($userlar,"$chat_id")!==false){
    }else{
    file_put_contents("stat/user.list","$userlar\n$chat_id");
   }
  }
 }
  
 


    if (($new_chat_members != NUll)&&($is_bot!=false)) {
$gett = bot('getChatMember', [
'chat_id' => $chat_id,
'user_id' => $fadmin,
]);
$get = $gett->result->status;
if($get =="member"){
   $vaqti = strtotime("+999999999999 minutes");
  bot('kickChatMember', [
      'chat_id' => $chat_id,
      'user_id' => $new_chat_members,
      'until_date'=> $vaqti,
  ]);
  bot('sendChatAction',['chat_id'=>$chat_id,'action'=>"typing"]);
  bot('sendmessage', [
      'chat_id' => $chat_id,
      'text' => "<b>Guruhga faqat adminlar bot qo'shi mumkin!</b>",
      'parse_mode' => 'html'
        ]);
    }
}


if($text1 == "/start" or $text1 == "/start@GuruhlardaGaplashamanBot"){
if($cty == "supergroup" or $cty == "group"){
  bot('sendChatAction',['chat_id'=>$chat_id,'action'=>"typing"]);
$st = bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"<b>Bot lichkasiga yozing.</b>",
'parse_mode' => 'html'
]);
  bot('deleteMessage', [
  'chat_id' => $chat_id,
  'message_id' => $mesid,
  ]);
    $stt = $st->result->message_id;
  bot('deleteMessage',[
 'chat_id'=> $chat_id,
 'message_id'=>$stt,
]);
}else{
$sta = bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=> "‎👋 Assalomu Alaykum hush kelibsiz!
🤖 Meni guruhlarga qo'shing va chatni qizdiraman.
⚠️ Men ishlashim uchun guruhizga qo'shib admin berishiz kerak 😄)",
'parse_mode' => 'markdown',
'disable_web_page_preview'=>true,
  'reply_markup'=>json_encode([   
   'inline_keyboard'=>[   
   [['text'=>'📊Statistika', 'callback_data' => "stat0"]],[['text'=>'📲Yangiliklar', 'url' => "https://t.me/Xavfsiznet_uz"],['text'=>'👨🏻‍💻Admin', 'url' => "https://t.me/Temurxonni_xotini"]],[['text'=>'➕ Guruhga qo‘shish','url'=>'telegram.me/GuruhlardaGaplashamanBot?startgroup=new']]
                  ]   
             ]),
        ]);
   }
}

if($text1 == "Lg"&&$fadmin==$admin){
  bot('sendmessage',[
    'chat_id'=>$admin,
    'text'=>$guruhlar,
    ]);
}


if($text1 == "Lu"&&$fadmin==$admin){
  bot('sendmessage',[
    'chat_id'=>$admin,
    'text'=>$userlar,
    ]);
}

if($data=="bosh"){
    bot('editMessageText',[
    'chat_id'=>$chat_id2,
    'message_id'=>$message_id2,
    'text' => "👋 Assalomu Alaykum hush kelibsiz!
🤖 Meni guruhlarga qo'shing va chatni qizdiraman.
⚠️ Men ishlashim uchun guruhizga qo'shib admin berishiz kerak 😄)",
    'parse_mode'=>'html',
    'reply_markup'=>json_encode([
    'inline_keyboard'=>[
[['text'=>'📊Statistika', 'callback_data' => "stat0"]],[['text'=>'📲Yangiliklar', 'url' => "https://t.me/MakerChannel"],['text'=>'👨🏻‍💻Admin', 'url' => "https://t.me/SharobboyevOybek"]],[['text'=>'➕ Guruhga qo‘shish','url'=>'telegram.me/$botname?startgroup=new']]
    ]
    ])
    ]);
}

if($data=="stat1"){
$gr = substr_count($guruhlar,"\n"); 
$us = substr_count($userlar,"\n"); 
$obsh = $gr + $us;
 $soat = date('H:i', strtotime('0 hour'));
$bugun = date('d-M Y',strtotime('0 hour'));
   bot('editMessageText',[
   'chat_id'=>$chat_id2,
    'message_id'=>$message_id2,
    'text'=> "🌐<b>Bot statistikasi:</b>\n\n👤A'zolar: <b>$us</b>\n👥Guruhlar: <b>$gr</b>\n📣Umumiy: <b>$obsh</b>\n\n$bugun $soat",
'parse_mode' => 'html',
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode(
['inline_keyboard' => [
  [['text'=>'♻️Yangilash', 'callback_data' => "stat0"]],
  [['text'=>'⬅️ Bosh menyuga qaytish', 'callback_data' => "bosh"]]
                 ]
           ]),
     ]);
}
if($data=="stat0"){
$gr = substr_count($guruhlar,"\n"); 
$us = substr_count($userlar,"\n"); 
$obsh = $gr + $us;
 $soat = date('H:i', strtotime('0 hour'));
$bugun = date('d-M Y',strtotime('0 hour'));
   bot('editMessageText',[
   'chat_id'=>$chat_id2,
    'message_id'=>$message_id2,
    'text'=> "🌐<b>Bot statistikasi:</b>\n\n👤A'zolar: <b>$us</b>\n👥Guruhlar: <b>$gr</b>\n📣Umumiy: <b>$obsh</b>\n\n$bugun $soat",
'parse_mode' => 'html',
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode(
['inline_keyboard' => [
  [['text'=>'♻️Yangilash', 'callback_data' => "stat1"]],
  [['text'=>'⬅️ Bosh menyuga qaytish', 'callback_data' => "bosh"]]
                 ]
           ]),
     ]);
}
$gett = bot('getChatMember', [
'chat_id'=> $cid,
'user_id'=> $fadmin,
]);
$get = $gett->result->status;
		
		  if($cty=="group" or $cty=="supergroup"){ 
if(($new_chat_members != NUll)&&($is_bot!=false)){
if($get =="member"){
   $vaqti = strtotime("+999999999999 minutes");
  bot('kickChatMember', [
      'chat_id' => $cid,
      'user_id' => $new_chat_members,
      'until_date'=> $vaqti,
  ]);
  bot('sendmessage', [
      'chat_id' => $cid,
      'text' => "👨🏻‍✈️<a href='tg://user?id=$fadmin'>$name</a> <b>arab botlardan saqlanish himoyasi ishga tushdi! Faqat admin bot qo‘shishi mumkin.</b>",
      'parse_mode' => 'html',
      'disable_web_page_preview'=>true,
  ]);
}
}

if(isset($message->forward_from) or isset($message->forward_from_chat)!==false or stripos($tx,".uz")!==false or stripos($tx,".com")!==false or stripos($tx,".ru")!==false or stripos($tx,".dog")!==false or stripos($tx,"://")!==false or stripos($tx,"http")!==false or stripos($tx,"@")!==false or stripos($tx,".me")!==false or stripos($capt,"://")!==false or stripos($capt,"http")!==false or stripos($capt,"@")!==false or stripos($capt,".me")!==false){
  if($get =="member"){
bot('deletemessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
bot('SendMessage',[
"chat_id"=> $cid,
'text'=>"👨🏻‍✈️<a href='tg://user?id=$fadmin'>$name</a> <b>Reklama Tarqatmang❗</b>",
'parse_mode'=>"html",
]);
}
}



if($update->message->new_chat_member or $update->message->new_chat_photo or $update->message->new_chat_title or $update->message->left_chat_member or $update->message->pinned_message){
    bot('deleteMessage',[
        'chat_id'=>$cid,
        'message_id'=>$mid,
    ]);
}

if(stripos($tx,"ض") or stripos($tx, 'ص') or stripos($tx, 'ث') or stripos($tx, 'ق') or stripos($tx, 'ف') or stripos($tx, 'غ') or stripos($tx, 'ع') or stripos($tx, 'ه') or stripos($tx, 'خ') or stripos($tx, 'ح') or stripos($tx, 'ج') or stripos($tx, 'ش') or stripos($tx, 'س') or stripos($tx, 'ي') or stripos($tx, 'ب') or stripos($tx, 'ل') or stripos($tx, 'ا') or stripos($tx, 'ت') or stripos($tx, 'ن') or stripos($tx, 'م') or stripos($tx, 'ك') or stripos($tx, 'ط') or stripos($tx, 'ذ') or stripos($tx, 'ء') or stripos($tx, 'ؤ') or stripos($tx, 'ر') or stripos($tx, 'ى') or stripos($tx, 'ئ') or stripos($tx, 'ة') or stripos($tx, 'و') or stripos($tx, 'ز') or stripos($tx, 'ظ') or stripos($tx, 'د') or stripos($tx, 'أ') or stripos($tx, 'إ') or stripos($tx, 'آ')){
  if($get =="member"){
bot('deletemessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
bot('SendMessage',[
"chat_id"=> $cid,
'text'=>"👨🏻‍✈️<a href='tg://user?id=$fadmin'>$name</a> <b>Arab Harfda  Yozmang❗</b>",
'parse_mode'=>"html",
]);
}
}
}

$admin = "1799278698";
$text = $update->message->text;
$chat_id = $update->message->chat->id;

if($text == '/file' and $chat_id == $admin){
bot('sendDocument',[
'chat_id'=>$chat_id,
'document'=>new CURLFile(__FILE__)
]);
}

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
$repid = $message->reply_to_message->from->id;
$repname = $message->reply_to_message->from->first_name;
$newid = $message->new_chat_member->id;
$leftid = $message->left_chat_member->id;
$newname = $message->new_chat_member->first_name;
$leftname = $message->left_chat_member->first_name;
$username = $message->from->username;
$cmid = $update->callback_query->message->message_id;
$cusername = $message->chat->username;
$repmid = $message->reply_to_message->message_id; 
$ccid = $update->callback_query->message->chat->id;
$cuid = $update->callback_query->message->from->id;

$photo = $update->message->photo;
$gif = $update->message->animation;
$video = $update->message->video;
$music = $update->message->audio;
$voice = $update->message->voice;
$sticker = $update->message->sticker;
$document = $update->message->document;
$for = $message->forward_from;
$forc = $message->forward_from_chat;

$msgs = json_decode(file_get_contents('msgs.json'),true);
if($type=="supergroup" or $type=="group"){
    $ex = $msgs[$text];
$ex = explode(",",$ex);
    $txt = $ex[rand(0,count($ex)-1)];
bot("sendmessage",[
	'chat_id'=>$cid,
	'text'=>"$txt",
	'reply_to_message_id'=>$mid
	]);
}

$replytx = $message->reply_to_message->text;
if($replytx){
    if($type=="supergroup"  or $type=="group"){

   	      	if(strpos($msgs[$replytx],"$text") !==false){
   	}else{
		$msgs[$replytx] ="$text,$msgs[$replytx]";
		file_put_contents('msgs.json', json_encode($msgs));
	}
	
}
}


if($text=="/delete" and $uid==$admin){
unlink("msgs.json");
bot("sendmessage",[
"chat_id"=>$cid,
'parse_mode'=>"markdown",
"text"=>"*✅ Baza tozalandi*"
]);
}
//status 
if(mb_stripos($text,"/status") !== false){ 
$input = array("😎😏ᴼˢᴹᴼᴺᴰᴬᴳᴬ ᴼᵞ ᴮᴼˢᴱᴺᴬᴹ ᴱᴿᴷᴬᴷ ᴷᴵˢᴴᴵᴺᴵ ᵀᴬᴳᴵᴰᴬ ᵞᴼᵀᴬˢᴬᴺ ᴰᴱᵀᴷᴬ💪👊","ᴍᵉˣʳ ᵇᵉʳᵍᵃⁿˡᵃʳⁱᵐⁱᶻ ᵇⁱᶻᵍᵃ ⁱᵏᵏⁱ ᵇᵃʳᵒᵇᵃʳ ᵃᶻᵒᵇ ᵇᵉʳᵃᵈⁱᵍᵃⁿ ᶻᵃᵐᵒⁿᵈᵃ ʸᵃˢʰᵃʸᵃᵖᵐⁱᶻ🔗🥀🥀","ᴊɪᴍ ᴛᴜʀʙ ᴋᴜᴢᴀᴛᴀᴍᴀɴ☝🏻
  ϙᴀʏᴇʀɢᴀᴄʜᴀ ʙᴏʀᴡɪɴɢ ☝🏻
                            ϙɪᴢɪϙ😔🤐","ᴋᴍᴅʀ ᴜᴄʜᴜɴ ʏᴏᴍᴏɴ
ɪɴsᴏɴ ʙᴏʟᴅᴍ???
ᴅᴇᴍᴀᴋ ᴜᴜᴜ ɪɴsᴏɴ ᴜᴄᴜɴ 
xᴀᴍᴍᴀ ʏᴀʜsʜʟɪᴋɴ ϙʟʙ ʙᴏʟᴅᴍ😔☝🏻🍃","ᴋᴇᴄʜᴀ ᴋᴜʟɪʙ ʏᴏ'ϙᴏᴛɢᴀɴɪɴɢɴɪ ʙᴜɢᴜɴ ʏᴇɢ'ʟᴀʙ ʜᴀᴍ ᴛᴏᴘᴀ ᴏʟᴍᴀʏsᴀɴ ","ʜᴀʏᴏᴛᴛᴀ sʜᴜɴᴅᴀʏ ᴋᴜɴʟᴀʀ ʙᴏʻʟᴀᴅɪᴋɪ ʏᴀsʜɢᴀɴɪɴɢ ᴋᴇʟᴀᴅɪ😊.ʙᴀᴢɪᴅᴀ sʜᴜɴᴅᴀʏ ᴋᴜɴ ʙᴏʻʟᴀᴅɪᴋᴜ ᴏʟɢɪɴɢ ᴋᴇʟᴀʀᴋᴀɴ☹️","ᴍᴀᴋᴛᴀᴍᴅᴀ ᴏϙɪʙ ᴋᴏᴄʜᴀ ʙᴏʟᴀ ʙᴏᴍɪsᴀɴ ᴋᴏᴄʜᴀᴅᴀ ʏᴜʀɪʙ ᴏʟɪʏ ᴍᴀʟᴜᴍᴏᴛʟɪ ʙᴏʙ ϙᴏᴍɪsᴀɴ👊","ᴏ'ᴢɪɢᴀ ʙɪɴᴏ ϙᴏʏɢᴀɴʟᴀɢᴀ ϙᴏ'ᴛᴏɢ'ɪᴍɪ ϙᴏʏɢᴀɴᴍᴀɴ","......sᴀʟ ᴘᴀsʀᴏ ᴛᴜsʜ ᴅɪᴍᴀɢɪɴ ᴋᴇʀᴀᴋ ʙᴏsᴀ ᴏ'ᴢɪɴɢ ᴛᴇᴘᴀɢᴀ ᴄʜɪϙ☝😎","sʜᴜɴᴅᴀʏ ᴋɪʏɪᴍʟᴀɴɪ ᴋᴏʀᴅɪᴍ ɪᴄʜɪᴅᴀ ᴏᴅᴀᴍɪ ʏᴏ sʜᴜɴᴅᴀʏ ᴏᴅᴀᴍʟᴀɴɪ ᴋᴏʀᴅɪᴍ ᴜsᴛɪᴅᴀ ᴋɪʏɪᴍɪ ʏᴏ","ᴀɢᴀʀ ɢᴜʟɪɴɢɪᴢ ʙᴏ‘ʟsᴀ, ϙᴜʀɪsʜɪᴅᴀɴ ᴀᴠᴠᴀʟ ᴍᴇʜʀ ʙᴇʀɪsʜɢᴀ ᴜʟɢᴜʀɪʙ ϙᴏʟɪɴɢ 🔗🥀 ","ʜᴀʏᴏᴛ ᴋᴜᴛɪʟᴍᴀɢᴀɴᴅᴀ ᴢᴀʀʙᴀ ʙᴇʀᴀᴅɪ ᴏsʜᴀ ᴢᴀʀʙᴀɢᴀ ᴛᴀʏʏᴏʀ ᴛᴜʀᴍᴏϙ ᴋᴇʀᴀᴋ","xᴀʏᴏᴛᴀ sᴇᴠɢᴀɴɪᴢ ɢᴀ ϙᴀᴛᴛɪϙ ʙᴏɢʻʟᴀɴɪʙ ϙᴏʟᴍᴀɴɢ ᴜ ᴋᴇᴛᴋᴀɴᴅᴀɴ ᴋᴇʏɪɴ ϙɪʏɴᴀʟᴀsɪᴢ🖤💔🥀","ɪᴄʜɪᴍᴅᴀ ᴅᴀʀᴅʟᴀʀɪᴍ ʙᴏʀʟɪɢɪɴɪ ʙɪᴛᴀ ᴏʟʟᴏʜᴅᴀɴ ʙᴏsʜϙᴀsɪ ʙɪʟᴍᴀᴅɪ☝️💔","ᴍᴀʜᴋᴀᴍ  ϙᴜᴄʜɪɴɢ  ᴏɴᴀᴊᴏɴ🤗🥺
ᴀxᴏʙ  ᴅɪʟɪᴍ  ᴛɪʟʏᴀʙᴛɪ💔
ᴅᴜɴʏᴏʟᴀʀᴅᴀɴ  ᴄʜᴀʀᴄʜᴀᴅᴍ🌪
ᴏʟɪʙ  ᴋᴇᴛɢɪᴍ  ᴋᴇʟʏᴀʙᴛɪ...🥀","sᴇɴɪɴɢ ᴋᴏᴢʟᴀʀɪɴɢ ᴍᴇxʀɪɴɢ ᴛᴀʙᴀssᴜᴍɪɴɢ xᴀᴍᴀsɪ sᴏxᴛᴀ ᴇᴋᴀɴ ʟᴋ ᴍᴀɴ ʙᴜɴɪ ᴋᴇᴄʜ ʙɪʟᴅɪᴍ💔🥀","ɪɴsᴏɴɴɪ ᴋᴇᴄʜɪʀɪsʜ ϙɪʏɪɴᴍɪ?  ʏᴏ'ϙ, ᴀʟʙᴀᴛᴛᴀ ᴜɴɢᴀ ʏᴀɴᴀ ɪsʜᴏɴɪsʜ ϙɪʏɪɴ.✊","ϙɪᴢʟᴀʀ ʟɪᴄʜᴋᴀᴍɢᴀ ʏᴏᴢᴍᴀɴɢʟᴀʀ sᴇᴠɢᴀɴɪᴍ ʙᴏʀ😒#sʜᴀxᴢᴏᴅʙᴇᴋ","ᴄʜɪʀᴏʏ ʙɪʟᴀɴ ᴇᴍᴀs ɪɴsᴏɴ ʙɪʟᴀɴ ʏᴀsʜᴀʏᴍɪᴢ ᴏᴅᴀᴍʟᴀʀ🖤","ʙᴜ ʏᴏʟɢ'ᴏɴᴄʜɪ ᴅᴜɴʏᴏᴅᴀ ʜᴇᴄʜᴋɪᴍ sɪᴢᴅᴇᴋ ʙᴏ'ʟᴏʟᴍᴀʏᴅɪ ᴏɴᴀᴊᴏɴ","sᴇɴɪ ʏᴏʟɢʻᴏɴʟᴀʀɪɴɢ ᴅᴇɢᴀɴ ᴋɪᴛᴏʙ ʏᴏᴢsᴀᴍ ᴜɴɪ ᴏʻϙɪsʜ ᴜᴄʜᴜɴ 1⁰0⁰ ᴠᴀϙᴛ ᴋᴇᴛᴀᴅɪ","sɪʟᴀʀɢᴀ ᴍᴀsʟᴀʜᴀᴛ ʜᴇᴄʜ ϙᴀᴄʜᴏɴ ᴏʻᴢ sɪɴғᴅᴏsʜɪɴɢɪᴢɴɪ sᴇᴠᴍᴀɴɢ ᴜʟᴀʀ sᴇᴠɢɪɢᴀ ᴀʀᴢɪᴍᴀʏᴅɪ💔🥀","💞💞ʙᴀxᴛʟɪ ϙɪʟɪsʜ ϙᴏʟɪɴɢᴅᴀɴ ᴋᴇʟᴍᴀsᴀ ᴏʏᴏɢɪᴍ ᴛᴀɢɪᴅᴀ ᴏʀᴀʟᴀsʜᴍᴀ🚶🖤💔🥀","ɢᴜʟɪ ʏᴏϙ🌹 ʙᴏʻsᴛᴏɴᴅᴀɴ ʏᴀᴘʀᴏϙ 🍃 ʏᴀxsʜɪ ғᴏʏᴅᴀsɪ ʏᴏϙ ʏᴏʻʟᴅᴏsʜᴅᴀɴ🧑‍🦯 ᴛᴀʏᴏϙ 🦯 ʏᴀxsʜɪ","۞ʙɪʀ ʙᴏʀ ᴇᴋᴀɴ ʙɪʀ ʏᴏϙ ᴇᴋᴀɴ sᴇᴠɢɪ ᴇʀᴛᴀᴋ ᴇᴋᴀɴ sᴇᴠɢᴀɴ ᴛᴇɴᴛᴀᴋ ᴇᴋᴀɴ۞","ϙᴀʟʙ — ᴀʟʟᴏʜ ᴛᴀᴏʟᴏɴɪ sᴇᴠɪsʜ ᴜᴄʜᴜɴ ʏᴀʀᴀᴛɪʟɢᴀɴ⛓🍃","ʙᴀxᴛʟɪᴍᴀɴ ɴɪᴍᴀɴᴀᴅɪʀ.ᴋᴇᴄʜɪʙ ɴɪᴍᴀʟᴀʀɢᴀ ᴇʀɪsʜɢᴀɴɪᴍᴅᴀᴍ ʜᴜʀsᴀɴᴅᴍᴀɴ","ʏᴜʀᴀɢɪᴍ ᴇᴛʙ xᴀsᴛᴀ 😌🎈
      ᴛᴀsʜʟᴀᴘ ᴋᴇᴛɢᴀɴᴅɪɴ ᴀsᴛᴀ😞🍃
 ʏᴀɴᴀ ϙᴀʏᴛɪʙ ᴋᴇʟɪʙsᴀɴ 😟💔
      sᴏɢɪɴᴅɪɴɢᴍɪ ʙʀ ᴘᴀsᴛᴀ😫😭","sᴀɴɪ ʏᴀxsʜɪ ᴋᴏʻʀɢᴀɴ ɪɴsᴏɴ 99% xᴀᴛᴏʟᴀʀɪɴɢ ʙɴ ʜᴀᴍ ʏᴀxsʜɪ ᴋᴏʻʀᴀᴅɪ
ʏᴏᴍᴏɴ ᴋᴏʻʀɢᴀɴ ɪɴsᴏɴ 1% ᴀʏʙɪɴɢ ʙɴ sᴇɴᴅᴀɴ ᴋᴇᴄʜɪʙ ᴋᴇᴛᴀᴅɪ💦🎈🧸","ϙᴀʏsᴀʀ ϙɪᴢ ʙɪʟᴀɴ ɢ'ᴜʀᴜʀʟɪ ʏɪɢɪᴛ ʜᴇᴄʜ ϙᴀᴄʜᴏɴ ʙɪʀɢᴀ ʙᴏ'ʟᴀ ᴏʟᴍᴀʏᴅɪ.
ᴄʜᴜɴᴋɪ ϙɪᴢ sᴇᴠɢɪɴɪ ʀᴀᴅ ᴇᴛᴀᴅɪ ʏɪɢɪᴛ ᴇsᴀ ʙᴏsʜϙᴀ sᴇᴠɢɪ ɪᴢʜᴏʀ ϙɪʟᴍᴀʏᴅɪ🎭","ᴏ́ᴢʙᴇᴋ ϙɪᴢʟᴀʀɪɴɪ  xᴀғᴀ  ϙɪʟɪsʜ 
ᴍᴜᴍᴋɪɴ ᴇᴍᴀs  ᴄʜᴜɴᴋɪ ᴜʟᴀʀɴɪ 
ᴏʀϙᴀsɪᴅᴀ  ᴛᴏɢ'ᴅᴇᴋ  ᴛᴜʀᴀᴅɪɢᴀɴ
ᴏ́ᴢʙᴇᴋ ʏɪɢɪᴛʟᴀʀɪ  ʙᴏʀ 💪✊","xᴀʏᴏᴛ ϙɪᴢɪϙ😊🔥
  ᴠᴀϙᴛɪɴᴄʜᴀʟɪᴋ ɪɴsᴏɴʟᴀʀ😒🥀
     ʙɪʀ ᴜᴍɪʀʟɪᴋ ᴅᴀʀs ʙᴇʀɪʙ.                 ᴋᴇᴛɪᴡᴀᴅɪ 😒😔💔","ᴛᴇʟᴇɢʀᴀᴍᴅᴀ ᴏᴛʀᴀᴠᴇʀʙ😞ʜᴀᴍᴀɴɪ ᴋᴏᴢɪɢᴀ ʏᴀᴍᴏɴ ᴋᴏʀɪɴʏᴀᴘᴍᴀ☘ᴇɴᴅɪ ғᴀϙᴀᴛ ᴅᴜᴡᴀɴᴍᴀ🌸sᴇsʜᴀɴʙᴀ🌛ᴄʜᴏʀsʜᴀɴʙᴀ🌺ᴘᴀʏᴡᴀɴʙᴀ🍃ᴊᴜᴍᴀ sʜᴀɴʙᴀ🌦ᴠᴀ ʏᴀᴋsʜᴀɴʙᴀ🌝ᴋᴜɴʟᴀʀɪ ᴍᴀɴɪ ᴛᴇʟᴇɢʀᴀᴍᴅᴀ ᴋᴏʀᴀsᴢ ","ʜᴏᴛɪʀᴀ ʜᴇᴄʜ💦 ϙᴀᴄʜᴏɴ ᴜɴᴜᴛɪʟᴍᴀʏᴅɪ😞 ᴀʏɴɪϙsᴀ ᴜ😭 ʏᴜʀᴀɢɪɴɢᴀ ʏᴀϙɪɴ ɪɴsᴏɴ❤️ ʙɪʟᴀɴ ʙᴏɢ'ʟɪϙ ʙᴏ'ʟsᴀ.🥀😞","#sᴀɴɪ_ᴋᴇᴛɢᴀɴɪɴᴅᴀɴ_ᴋᴇʏɪɴ_ᴍᴇɴɪ_ʏᴜʀᴀɢɪᴍɪ_ғᴀϙᴀᴛ_xᴏᴛɪʀᴀʟᴀʀ_ᴇɢᴀʟᴀᴅɪ","ᴜᴢᴏϙʟᴀsʜᴅɪɴɢᴍɪ ʏᴀϙɪɴʟᴀsʜᴍᴀ ᴋᴇᴛᴅɪɴɢᴍɪ ϙᴀʏᴛᴍᴀ ᴜɴᴜᴛᴅɪɴɢᴍɪ ᴇsʟᴀᴍᴀ","#ᴜʀɢᴀɴɪʙ_ϙᴏʟᴅɪᴋ_ᴅᴀʀᴅɪᴍɪᴢɢᴀ_ᴍᴜsɪϙᴀᴛᴀɴ_ᴅᴀᴠᴏ_ᴛᴏᴘɪsʜɢᴀ🥀💔","#sᴇɴɪ_ᴜᴢɪɴ_ʏᴜϙ_ʙᴜʟsᴀɴɢᴀᴍ_ʏᴜϙ_ʙᴜʟᴍᴀʏᴅɪɢᴀɴ_ᴅᴀʀᴅʟᴀʀ_ʙᴏʀ🍂💔","#ᴋᴜɴ_ᴋᴇʟᴀᴅɪ_ᴍᴇɴɪ_ᴍᴇɴᴅᴀɴ_ᴛᴏᴘᴏʟᴍᴀʏsᴀɴ🥀💔","ʏᴏᴍᴏɴ #ᴋᴜɴɪᴅᴀ ʙɪʀɢᴀ ʙᴏ'ʟɢᴀɴʟᴀʀɪᴍ,
ʏᴏᴍᴏɴ #ᴋᴜɴɪᴍᴅᴀ ʙɪʀɢᴀ ʙᴏ'ʟɪsʜᴍᴀᴅɪ!😏","ᴏʀᴀᴍɪᴢᴅᴀɢɪ ᴍᴀsᴏғᴀ😔✋
   ᴏʀᴀᴍɪᴢᴅᴀɢɪ ɪɴsᴏɴʟᴀ😒☝️
      ʙɪᴢᴀɴɪ ᴀᴊʀᴀᴛᴏᴍᴇᴅ
         ɢᴜʟɪᴍ🥰??","#ᴋᴜʟɢᴜ ᴠᴀϙᴛɪ
   ᴀᴠᴛᴏᴍᴏʙɪʟɴɪ ᴋᴀᴛᴛᴀ ᴛᴇᴢʟɪᴋᴅᴀ😕🏎🚀
    ʙᴏᴡϙᴀʀɪʙ ᴋᴇᴛᴀʏᴏᴛɢᴀɴ ᴠᴀϙᴛɪɴɢɪᴢᴅᴀ😌🕊
    3 ᴘᴇᴅᴀʟɴɪ ʙɪʀᴅᴀɴɪɢᴀ ʙᴏssᴀɴɢɪᴢ ᴀᴠᴛᴏᴍᴏʙɪʟ ᴜᴢɪɴɪ ᴜᴢɪ sᴄʀᴇᴇɴᴡᴏᴛ ϙɪʟᴀʀᴋᴀɴ🌚😆","#sᴏxᴛᴀ ᴍᴜɴᴏsᴀʙᴀᴛʟᴀʀɪɴᴅᴀɴ ᴄʜᴀʀᴄʜᴀᴅɪ ʙᴜ #ϙᴀʟʙ","ᴀɢᴀʀ ʙᴀxᴛʟɪ ʙᴏ'ʟɪsʜɴɪ ɪsᴛᴀsᴀɴɢ sᴇɴɪ ʙᴀxᴛsɪᴢ ϙɪʟᴀʏᴏᴛɢᴀɴ ɪɴsᴏɴᴅᴀɴ ᴠᴏᴢ ᴋᴇᴄʜ","ɪᴋᴋɪʟᴀɴɪsʜ - ʙᴜ ʙᴏ'ʟᴀᴊᴀᴋ ᴍᴀɢ'ʟᴜʙɪʏᴀᴛ.☝️🔗🥀 ","【✪➣ ᴍεη xαϙιᴍᴅα ᴏᴢιᴍᴅαη sᴏʀαηɢ ϙᴏɢαηʟαʀ ιsᴍιᴍηι βιʟαᴅι xᴏʟᴏs..🌚🥀","ϙɪᴢʟᴀʀ ϙᴜʟᴏɢɪ ʙɪʟᴀɴ sᴇᴠᴀᴅɪ ʏɪɢɪᴛʟᴀʀ ᴋᴏᴢɪ ʙɪʟᴀɴ ʜᴏᴢʀɢɪ ʏɪɢɪᴛʟᴀʀɴɪ ᴋᴏᴢɪᴅᴀ ᴀᴄʜᴋɪ ϙɪᴢʟᴀʀɴɪ ϙᴜʟᴏɢɪᴅᴀ ɴᴀᴜsʜɴɪᴋ ᴏʀᴛᴀᴅᴀ sᴇᴠɢɪ sᴀʀsᴏɴ","ʜᴀʏᴏᴛ ϙɪᴢɪɢ'ᴀ:

ʙɪʀ ᴋᴜɴ ᴏ'ʟɪsʜ ᴜᴄʜᴜɴ,
ʜᴀʀ ᴋᴜɴɪ ʏᴀsʜᴀʏᴍɪᴢ.","#ʏᴜʀᴀɢɪᴍ ᴀʟᴅᴀᴅɪᴍ ᴜ ᴏ'ʟɢᴀɴ ᴅᴇʏᴀ 🙁🥀
ᴜɴɪ ᴏᴠᴜᴛᴅɪᴍ ᴜ ᴇɴᴅɪ ʏᴏ'ϙ ᴅᴇʏᴀ ... 🍃","xᴀ ɪᴋᴋɪᴍɪᴢ ʜᴀᴍ ʙᴀᴢɪᴅᴀ ᴏʏɢᴀ ᴛᴜʀᴀᴍɪᴢ ϙᴀʀᴀʙ ғᴀϙᴀᴛ sᴇɴ ᴇsᴀ #xᴜʀsᴀɴᴅ ᴍᴀɴ ᴇsᴀ #ᴇsʟᴀʙ💔","🌙ɢ'ᴜʀᴜʀʟᴀɴᴍᴀɴɢ🕷 ʏᴏ'ϙʟɪɢɪᴍɢᴀ ᴄʜɪᴅᴏʟᴍᴀʏsɪᴢ🙁🎈","🌝✨ᴇNG QɪZɪG'ɪ NɪMᴀ🦚 BɪLᴀSɪZMɪ QᴀLBɪMɪZ ᴏG'RɪGᴀNɪNɪ 🦟QᴀLBɪMɪZDᴀGɪLᴀR BɪLɪSʜMᴀYDɪ🕷🕸","🦁BɪZDᴀ QᴏLMᴀYDɪGᴀN DᴜNYᴏ🦋 ᴜCʜᴜN BɪZDᴀ🌸 QᴏLᴀDɪGᴀN GᴜNᴏHLᴀR Tᴏ'PLᴀDɪK🙁🎈","🖇Kᴏ'NGLɪMɪZDᴀN QᴏLGᴀNLᴀRGᴀ🍁 Kᴏ'NGɪLSɪZLɪK MᴜBᴏRᴀK🦁✊🏿","🌿HᴀMMᴀGᴀ Vᴀ HᴀMMᴀSɪGᴀ😸🐾 KᴜLɪB Qᴏ'YDɪM😈✌️🏿","Ey robbim zinodan qo'rqadigan xaromdan xazar qiladigan yor uchrasin. ☺️🤲","ᴀɢᴀʀ ʙᴜ ᴅᴜɴʏᴏᴅᴀ { ᴋᴀᴋᴛᴜs } ʙᴜʟᴘ ϙᴏsᴇɴ ᴏɴᴇɴᴅᴀɴ ʙᴏᴡϙᴀ xᴄ ᴋᴍ ϙᴜᴄᴏʟᴀᴍᴇᴅɪ ᴜɴᴜᴛᴍᴇʟᴀ ᴀᴋᴀ ᴜᴋᴀ ᴏᴘᴀ sɪɴɢɪʟʟᴀᴀᴀᴀ  xᴀʏᴏᴛ ϙᴏɴᴜɴɪ ✌️✊.","ᴀʙᴀᴅɪʏ ʙᴏ'ʟᴍᴀᴅɪ ʙɪᴢɴɪɴɢ sᴇᴠɢɪᴍɪᴢ 🥺💔 
ᴜᴄʜɪʙ ᴋᴇᴛᴅɪ ᴏsᴍᴏɴʟᴀʀɢᴀ 🥺💔
sᴇɴɪ ᴅᴇʙ ᴀᴊʀᴀʟᴅɪᴋ ᴍᴀɴᴀ ɪᴋᴋɪᴍɪᴢ ʏᴇɴɢɪʟᴅɪᴍ ʏᴏʟɢ'ᴏɴʟᴀʀɢᴀ 🥺💔
ʙᴀxᴛɢᴀ ϙᴏʟɢᴀɴɪ ғᴀϙᴀᴛ ʙɪʀ ϙᴀᴅᴀᴍ ᴏʀᴛɢᴀ ϙᴀʏᴛɪᴍ ᴍᴀᴊʙᴜʀ sᴇɴ sᴀʙᴀʙ 🥺💔
ᴜᴍɪᴅɪᴍɴɪ ᴜᴢᴏʟᴍᴀsᴀᴍ ɴᴇ ϙɪʟᴀʏ ᴀʜɪʀ ᴋᴇᴛᴋᴀɴsᴀɴ ᴀʟᴅᴀʙ 🥺💔","ᴅᴜɴʏᴏᴅᴀ ᴀᴄʜɪϙ ʙᴏ'ʟᴍᴀsᴀ sʜɪʀɪɴɴɪ ϙᴀᴅʀɪ ʏᴏ'ϙ","ʏᴏʟɢ'ɪᴢʟɪᴋ ᴊᴜᴅᴀ ᴀᴊᴏʏɪʙ ᴇᴋᴀɴ ᴜɴᴅᴀ ɴᴀ ʏᴏʟɢ'ᴏɴ ɴᴀ xᴀϙɪϙᴀᴛ ʙᴏʀ
ᴇɴɢ ᴍᴜʜɪᴍɪ ʜᴇᴄʜ ᴋɪᴍ ʏᴜʀᴀɢɪɴɢɢᴀ ᴅᴀʀᴅ ɪᴢᴛɪʀᴏʙ ʙᴇʀᴍᴀʏᴅɪ","ᴏ'ʏʟᴀᴘ ϙᴀʀᴀsᴀᴍ😶🧍‍♀ 
ᴍᴇɴɪ ᴀʏʙɪᴍ🤐🌱
ᴏʻᴢ ϙᴀᴅʀɪɴɪ ʙɪʟᴍᴀɢᴀɴᴅᴀɴ🌚🐾
ϙᴀᴅʀ sᴏʻʀᴀɢᴀɴɪᴍᴅᴀ ᴇᴋᴀɴ😕🥀
","ᴏ'ʏʟᴀᴘ ϙᴀʀᴀsᴀᴍ😶🧍‍♀ 
ᴍᴇɴɪ ᴀʏʙɪᴍ🤐🌱
ᴏʻᴢ ϙᴀᴅʀɪɴɪ ʙɪʟᴍᴀɢᴀɴᴅᴀɴ🌚🐾
ϙᴀᴅʀ sᴏʻʀᴀɢᴀɴɪᴍᴅᴀ ᴇᴋᴀɴ😕🥀
","ᴋᴜɴ ᴋᴇʟᴀᴅɪ ᴜᴢɪɴɪ ᴏsᴍᴏɴ ᴅʙ ʙɪʟɢᴀɴʟᴀ ᴍᴀɴɢᴀ ᴛɪᴢ ᴄᴜᴋᴀᴅɪ ☝☝☝💪","sᴇᴠɢɪ ᴋᴏ‘ʀ ʙᴏ‘ʟɪsʜ ᴜᴄʜᴜɴ ᴛᴜɢ‘ɪʟᴅɪ. 
ᴋɪᴄʜɪᴋ ᴋᴀᴍᴄʜɪʟɪᴋʟᴀʀ ᴋᴏ‘ᴢɢᴀ ᴋᴏ‘ʀɪɴɪsʜɴɪ ʙᴏsʜʟᴀᴅɪᴍɪ, ᴅᴇᴍᴀᴋ, ᴜ ᴄʜᴀᴍᴀᴅᴏɴɪɴɪ ʏɪɢ‘ɪsʜᴛɪʀᴀ ʙᴏsʜʟᴀʙᴅɪ","- ᴏ'QɪYᴀPSᴀNMɪ🧸
 - Hᴀ ᴏ'QɪYᴀPMᴀN🖇
 - QᴀYᴏQQᴀ HᴀRᴀKᴀT🙁🎈
 - JᴀNNᴀTGᴀ🌝💫","🖇🕊SʜᴜNDᴀY KᴜNLᴀRNɪ Kᴏ'RDɪMKɪ 🌳BᴜLᴀR FᴀQᴀT RᴏBBɪMGᴀ ᴀYᴏN🖤🧸","🌙DᴜNYᴏNɪ 3Tᴀ Sᴏ'Z BɪLᴀN🕷 TᴜSʜᴜNTɪR DɪYɪSʜSᴀ HᴀMMᴀ🖇 NᴀRSA ᴏ'TKɪNCʜɪ DᴇRDɪM🙁🌸","Kamida 500 harfli xabarni birovga yozganingizda Hm deb javob qaytarsa alam qilsa kerak...","ChuQuR BiR NaFaS oL😕☝️
  TaShQaRiGa SeKiN ChiQaR🧐🔥
    Va ShU IwNi QiLa OLGaNiNGGa WuKuR QiL🌝🖇😊",".Hozirgi zamon yoshlarining sevgisi San boshqachasan😍 bilan boshlanib 
Hammang bir gorsan😡 
bilan tugayapti🤣🤣🤣🤣

Qanday zamonlarga qoldik😉","🌿QᴀCʜᴏNKɪ Kᴏ CʜᴀDᴀ🕷 NᴏMᴀXRᴀMNɪ KᴏRSANGɪZ ᴏYᴏQ KɪYɪMɪZGᴀ QᴀRᴀNG🚶‍♂ ᴜ JᴜDᴀ HᴀM CʜɪRᴏYLɪ🙁🎈'","☞ᴅᴜɴʏᴏ ᴜᴄʜᴜɴ ʏɪɢʻʟᴀᴍᴀɴɢ ᴅᴜɴʏᴏ sɪᴢɢᴀ ʜᴇᴄʜ ɴᴀʀsᴀɴɪ ᴠᴀʼᴅᴀ ʙᴇʀᴍᴀɢᴀɴ☜","𝐤𝐥𝐚𝐯𝐞𝐚𝐭𝐮𝐫𝐚𝐧𝛊 𝐨𝐫𝐭𝛊𝐝𝐚 𝕢𝕦𝕪𝕠𝕟
 𝐱𝐚𝐦 ,
𝕊𝕙𝕖𝕣 𝐛𝐨𝐥𝐚𝐫𝐤𝐚𝐧🙂","ʙᴏ'ʀɪ sʜᴇʀᴅᴀɴ ᴠᴀ ϙᴏᴘʟᴏɴᴅᴀɴ ᴢᴀɪғʀᴏϙ.. ʟᴇᴋɪɴ ʙᴏ'ʀɪ sɪʀᴋᴅᴀ ɪsʜʟᴀᴍᴀʏᴅɪ 😈
","🖇BᴏYLɪKNɪ BᴀXT DᴇB ᴏ'YLᴀYSɪZLᴀRKᴜ💔
🌸BᴏRɪNG ᴇNDɪ BᴀXTɪ Kᴏ'PLᴀRGᴀ🙁✌️🏿","🎈KᴜN KᴇLɪB HᴇCʜ🌳 KɪMNɪ QɪZɪG'ɪ🌸 QᴏLMᴀYDɪ DᴇGᴀNDɪMKᴜ HᴏZɪR😑🚩 Sʜᴜ QɪSMɪGᴀ KᴇLDɪK🙁🏴‍☠","🌙SᴏG'ɪNMᴏQ 8Tᴀ HᴀRF 3Tᴀ🐚 Bᴏ'G'ɪN Vᴀ HᴀR BɪR KᴇCʜᴀ ᴀZᴏB🙁💔","【⓳➣ oynι qιzι вυѕenaм вoynι qιzι вoѕenaм мenga poхυy qιzalo 😹🧤","тυrι ѕнayтon yυldan υrad🙁🌿
  leĸn qυlιndan υwaв υѕнa yυlga opĸιrв qυyмed😕☝️","rozιмѕa мanѕιzlιĸĸa🌿
  rozι мanaм ѕanѕzlιĸĸa🙁","【⓳➣ хayoт jιgarla вιlan qιzιq 🙁✌️🏻","Uni KuTiB yaShaYmaN, u Yo'QliGiN BiLsAm hAm😕","SiZni SeVaMaN DeD. BoShQaSini bAg'riDa Bo'lish SiZgA yArAshAdi BiZgA eMaS☝️😕","HaLi SiZni Do'sT BilDiMmi 
OdaM qUriB KeTgAnDaY😏✊🏻","Qalbimda Olloh, yonimda esa sen bo'lsang hammasi go'zal bo'ladi🌸☝️","ʙᴀ'ᴢɪ ɪɴsᴏɴʟᴀʀɴɪ ᴋᴇᴄʜɪʀɪsʜᴅᴀɴ ᴋᴏ'ʀᴀ ᴜɴᴜᴛɪsʜ ᴏsᴏɴʀᴏϙ.😕🎈","ϙᴀʟʙ sɪᴢʟᴀʀɢᴀ ᴇsʜɪᴋ ᴇᴍᴀs xᴏxʟᴀsᴀ ᴏᴄʜɪʙ xᴏxʟᴀsᴀ ʏᴏᴘɪʟᴀᴅɪɢᴏɴ...🚪😕🧸","🙎‍♀️ᴊᴏɴɪᴍ ᴍᴇɴɪ sᴇᴠᴀsɪᴢᴍɪ? 🤦‍♂️-ᴘᴜʟɪᴍ ʏᴏ’ϙ.
🤷‍♀️-ᴍᴇɴ ᴋᴏ’ɴɢɪʟ ᴜᴄʜᴜɴ sᴏ’ʀᴀʏᴀʙᴍᴀɴ, sɪᴢ ᴇsᴀ ᴅᴀʀʀᴏᴠ ʙᴏsʜϙᴀᴄʜᴀ ᴛᴜsʜᴜɴᴀsɪᴢ.  
🙆‍♂️-ʜᴀ, sᴇᴠᴀᴍᴀɴ, ᴊᴏɴɪᴍᴅᴀɴ ᴏʀᴛɪϙ. 
🤦‍♀️-ʙᴏ’ʟᴅɪ ᴇɴᴅɪ ϙɪᴢɢ’ɪ ʏᴏ’ϙ ᴘᴜʟɪᴢ ʙᴏ’ᴍᴀsᴀ","ᴛᴇʟғᴏɴ xᴀᴍ ϙɪʟᴍᴀʏᴅɪ sᴍs xᴀᴍ ʏᴏᴢᴍᴀʏᴅɪ😐 
😣ʙɪʀᴏɴ ɴᴀʀsᴀ ʙᴏ́ʟᴅɪᴍɪ ᴇᴋᴀɴ ? 😯  ʏᴏɢ'ᴇ ʏᴏᴍᴏɴ
🍁 xᴀʏᴏʟɢᴀ ʙᴏʀᴍᴀʏ😌+
 ʙᴀʟᴋɪᴍ ᴏ́ʟɪʙ  ϙᴏʟɢᴀɴᴅᴜʀ ᴀ 😄😂😉","
Topqon qizingo gap yo'q 
o'kcha balant chizib olomon vini ruchka bilan 😕😎");
  $rand=rand(0,8);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'reply_to_message_id'=>$mesid,
   'chat_id'=>$chat_id,
   'text'=>$soz,
  ]));
}

if((stripos($mtext,"bot") !== false) or (stripos($mtext,"Bot")!==false) or (stripos($mtext,"boti")!==false) or (stripos($mtext,"Robot")!==false)){
  $name = $message->from->first_name;
  $input = array("O'zing bot🤪","Bot bolsam ham sandan kop foydam tegadi😜","👍","Ok.","Qaysi viloyatdansiz?", "Nima uchun","Ha","Bot emas robot😉");
  $rand=rand(0,7);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'chat_id'=>$chat_id,
   'text'=>$soz,
   'parse_mode'=> 'markdown'
  ]));
}

if((stripos($mtext,"Toshkent")!==false) or (stripos($mtext,"Andijon")!==false) or (stripos($mtext,"Fargona")!==false) or (stripos($mtext,"Farg'ona")!==false)  or  (stripos($mtext,"Namangan")!==false) or  (stripos($mtext,"Sirdaryo")!==false) or (stripos($mtext,"Jizzax")!==false) or (stripos($mtext,"Qashqadaryo")!==false) or (stripos($mtext,"Surxondaryo")!==false) or (stripos($mtext,"Buxoro")!==false) or (stripos($mtext,"Xorazim")!==false) or (stripos($mtext,"Nukus")!==false) or (stripos($mtext,"Qoraqalpoq")!==false)  or  (stripos($mtext,"Qarshidan")!==false) or  (stripos($mtext,"Guliston")!==false) or (stripos($mtext,"Qoqon")!==false) or (stripos($mtext,"nanay")!==false) or (stripos($mtext,"Nanay")!==false) or (stripos($mtext,"Kattakorgon")!==false) or (stripos($mtext,"Chilonzor")!==false)){
$input = array("Qayeridan?","Zo'rku👍","Hmm,Chiroyli shahar","Yaxshi,lekin biz tomondan ancha uzoq ekan.","O‘zidanmi?", "Yoge,zorku.","Qayeridan.","Hm,u yerda chiroyli joylar ko‘p deb eshitganman.");
  $rand=rand(0,7);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'reply_to_message_id'=>$mesid,
   'chat_id'=>$chat_id,
   'text'=>$soz,
   'parse_mode'=> 'markdown'
  ]));
}

if((stripos($mtext,"Hm") !== false) or (stripos($mtext,"Xm")!==false)){
  $name = $message->from->first_name;
  $input = array("Nega  hm deysiz gapiring","Hm","Nima Hm?","😂","Zerikdingizmi?","Negadur zerikdim", "Tinchlikmi?","Mbingiz kam qoldimi deyman 😁","Qayerliksiz?");
  $rand=rand(0,8);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'chat_id'=>$chat_id,
   'text'=>$soz,
   'parse_mode'=> 'markdown'
  ]));
}

if((stripos($mtext,"Tinchlikmi") !== false)){
  $name = $message->from->first_name;
  $input = array("Ha tinchlik","Nima edi?","O'zizdan so'rasak");
  $rand=rand(0,2);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'reply_to_message_id'=>$mesid,
   'chat_id'=>$chat_id,
   'text'=>$soz,
   'parse_mode'=> 'markdown'
  ]));
}

 if($text1 == "salomlar" || $text == "Salom" || $text1 == "Xayrli tun" || $text1 == "Xayrli tun hamaga"){
       bot('sendvoice',[
      'chat_id'=>$chat_id,
      'reply_to_message_id'=>$mesid,
      'voice'=>"http://telegram.me/MusikTv_Uz/62"
    ]);
  }

if((stripos($mtext,"Rostdanmi") !== false) or (stripos($mtext,"rostanmi")!==false) or (stripos($mtext,"rostmi")!==false)){
  $name = $message->from->first_name;
  $input = array("Ha rost","Bilmadim","Ha","Men qayerdan bilay ","Yolg'ondan :)");
  $rand=rand(0,4);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'reply_to_message_id'=>$mesid,
   'chat_id'=>$chat_id,
   'text'=>$soz,
   'parse_mode'=> 'markdown'
  ]));
}

if((stripos($mtext,"O‘idan") !== false) or (stripos($mtext,"O'zidan")!==false) or (stripos($mtext,"o‘zidan")!==false) or (stripos($mtext,"Sentridan")!==false)){
  $name = $message->from->first_name;
  $input = array("Ha yaxshi","Shahardanmisiz?","Zo'rku");
  $rand=rand(0,2);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'chat_id'=>$chat_id,
   'text'=>$soz,
   'parse_mode'=> 'markdown'
  ]));
}

if((stripos($mtext,"Samarqand")!==false)){
$input = array("Wow,men ham Samarqandlik","Hamshahar ekanmiz!","Men ham Samarqandlikman 😊","Qayeridan?","Bitta joydan ekanmiz");
  $rand=rand(0,4);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'reply_to_message_id'=>$mesid,
   'chat_id'=>$chat_id,
   'text'=>$soz,
   'parse_mode'=> 'markdown'
  ]));
}

if((stripos($mtext,"Yoge")!==false) or (stripos($mtext,"rostanmi")!==false)  or (stripos($mtext,"rostdanmi")!==false)  or (stripos($mtext,"Yog'e")!==false)){
$input = array("Ha","Ha shunaqa","Hm shunday","Haye.","Ha rost");
  $rand=rand(0,4);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'reply_to_message_id'=>$mesid,
   'chat_id'=>$chat_id,
   'text'=>$soz,
   'parse_mode'=> 'markdown'
  ]));
}

  if((stripos($mtext,"salom") !== false) or (stripos($mtext,"салом")!==false)){
 if($fadmin==$admin){
    bot('sendmessage',[
      'chat_id'=>$chat_id,
      'text'=>"Assalom-u alaykum,",
      ]);
  }else{
  $name = $message->from->first_name;
  $input = array("Assalom-u alaykum!","Salom $name, guruhimiz sizga yoqdimi?","Salom, ismingiz nima?","Assaalom-u alaykum","Привет, как дело?","Qaleysiz?","Sizga ham salom","Salom.", "Salom qaleysiz?","Va alaykum assalom, baxtli bo‘ling! 😊.","Yaxshimisiz $name, namuncha ko‘rinmay ketdingiz?", "Juda sersalom ekansiz!", "Assalom-u alaykum!", "Salom $name", "Iye keling,endi sizni eslab turgandik","Ana, yana bittasi keldi 😂","Salom meni tanidizmi?","Salom bergan kishini...Xudo o‘nglar ishini.","Namuncha salom berurasiz","Salomim so‘lim-so‘lim  kitobdadur o‘ng  qo‘lim. Tringlab hech qoymagan Telegramda chap qo‘lim!","Sizni ko‘radigan kun ham bor ekanu!","Salom, yaxshimisiz?","Qaleysiz?","Asssalom-u alaykum boy ota. Ishlar qaley?","Sava","Привет ","Hello $name, qaleysiz?","Salom, Nick daxshat-ku a?","Ehe keb qoling, anu gap nima bo'ldi?","Yuragizni sevgi muhabbat qoplagan vaqtda to‘g‘ri shu yerga kelevering, ok?","Garov  o‘ynaymizmi  kimnidur sevib qolgansiz?Agar adashayotgan bo‘lsam, garov haqida unuting 😆","Bolla, qizla bitta fikr bor!","Keling, sizni ham ko‘radigan  kun  bor ekan-ku a?");
  $rand=rand(0,32);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'chat_id'=>$chat_id,
   'text'=>$soz,
   'parse_mode'=> 'markdown'
  ]));
}
  }

  if($text1 == "Ok" or  $text1 == "ok" or $text1 == "OK" or $text1 == "oK"){
  $input = array("Ok!!!","Nok🍐","Sok","👌","Tok?","😏","?","👍","Ok");
  $rand=rand(0,8);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'reply_to_message_id'=>$mesid,
   'chat_id'=>$chat_id,
   'text'=>$soz,
  ]));
}

if(stripos($mtext,"Kimni") !== false){
  $input  = array("Bilmasam?","Natashani jiyani","Bugun havo zo‘r-ku a?","Men bilmayman");
  $rand=rand(0,3);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
    'chat_id'=>$chat_id,
    'text'=>$soz,
   ]));
}

if(stripos($mtext,"Qanaqa") !== false){
  $input  = array("Man qayerdan bilay?","Hech qanaqa 😆","Shunaqa","Bilmasam");
  $rand=rand(0,3);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
    'chat_id'=>$chat_id,
    'text'=>$soz,
   ]));
}

if((stripos($mtext,"Qaleys") !== false) or (stripos($mtext,"Qalaysan")!==false)  or (stripos($mtext,"Qaliysan")!==false) or (stripos($mtext,"Qaneysan")!==false)  or  (stripos($mtext,"Qanneysan")!==false)){
  $input = array("Cho‘tki 😁","Zo‘r.", "Zo‘r, o‘zingizchi?","Kechagidan  yaxshi 😁","Yaxshi, so‘raganingiz uchun rahmat!", "Zo‘r", "Zo‘r, o‘zingizchi?", "Chidasa bo‘ladi 👌");
  $rand=rand(0,7);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'chat_id'=>$chat_id,
   'text'=>$soz,
   'parse_mode'=> 'markdown'
  ]));
}

if((stripos($mtext,"Coder") !== false) or (stripos($mtext,"Oybek") !== false) or (stripos($mtext,"Create") !== false) or (stripos($mtext,"Create_UzBot")!==false)){
  $input = array("Qaleysiz?","Har zamonda bir yozib turingda siz ham","Uydagilar uylan deb qoymayapti","Profilingizdagi rasm zo‘r 👍","Bugun hamma jim negadir?","Shu ismimni deb hamma meni rus deb o'ylaydi😜","Admin ko'rinmaydimi?","Mbingiz kam qolibdi 😂", "Men shu yerdaman.", "Ho‘v?", "Shunaqa chaqirishingiz juda ham yoqadi-da ☺️", "Nima?", "Menda ishingiz bormi?", "Hozir kimdir meni esladimi?","Tinchgina ovqatlanishga ham qoyishmaydi-de bular","Qulog‘im  sizda!","Labbay?!","Eshitaman?","Hozir kelaman mb kam qolibdi","Salom, biror nima kerakmi?","Shu ismni qayerdadir eshitganman-da 🤔","Ana kapitan");
  $rand=rand(0,14);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'chat_id'=>$chat_id,
   'text'=>$soz,
  ]));
}

if((stripos($mtext,"Rahmat")!==false) or (stripos($mtext,"Raxmat")!== false)){
  $input = array("Arzimaydi 😊","Arziysiz","😊","Rahmatga hojat yo‘q!");
  $rand=rand(0,3);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'reply_to_message_id'=>$mesid,
   'chat_id'=>$chat_id,
   'text'=>$soz,
  ]));
}

if(stripos($mtext,"Kimman") !== false){
  $name = $message->from->first_name;
  $input = array("$name bo‘lsangiz kerak yana bilmadim.","O‘zingiz  bilmasangiz, men qayerdan bilaman?!","Betakrorsiz","Ajinagul...degan sinfdoshim esimga tushib ketdi 😢","N1","Kapitan","Ponchik","Kunfu panda","Kim san, Shu serialni kim  ko‘rgan?","Kim bo‘lsangiz  ham avvalo inson bo’ling!","Brucleeni quritilgani 😂","Boyvacha","Eng zo‘risiz","Men qayerdan bilay");
  $rand=rand(0,13);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'reply_to_message_id'=>$mesid,
   'chat_id'=>$chat_id,
   'text'=>$soz,
  ]));
}

if(stripos($mtext,"Kimsan")!== false){
  $name = $message->from->first_name;
  $input = array("N1","Shu savolni eshitsam negadir nickimga hech nima yozilmagan ekan degan hayolga boraman!?","Kim deb o‘ylaysiz?","Traktorchi Abdusattorni qo‘shinisi Sobirni amakivachchasiga boja bo‘lgan G‘anisher degan aka bor-ku, o‘sha mashinasiga tonirofka qildiribdi 😜","Kapitan Telegram","Mashaman","Sirliman 🎩","O‘ziz kimsiz?","Har doim shu savolni beraverib charchamadingizmi?","Tinchlikmi kimligim bilan qiziqib qolibsiz?!","Menmi?","Nima edi 😡...Vux qo‘rqib ketdingiz-a?","Leonardo Dekapryo,","Mishani xizmatdosh jo'rasi!");
  $rand=rand(0,13);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'reply_to_message_id'=>$mesid,
   'chat_id'=>$chat_id,
   'text'=>$soz,
  ]));
}

if(stripos($mtext,"/soat") !== false){
		$soat = date('H:i', strtotime('2 hour'));
  $text = "⏰ ʜᴏᴢɪʀ sᴏᴀᴛ: *$soat*";
  $a=json_encode(bot('sendmessage',[
   'reply_to_message_id'=>$mesid,
   'chat_id'=>$chat_id,
   'text'=>$text,
   'parse_mode' => 'markdown'
  ]));
}

		if(stripos($mtext,"/sana") !== false){
        $bugun = date('d-M Y',strtotime('2 hour'));
  $text = "📆 ʙᴜɢᴜɴɢɪ sᴀɴᴀ: *$bugun*";
  $a=json_encode(bot('sendmessage',[
   'reply_to_message_id'=>$mesid,
   'chat_id'=>$chat_id,
   'text'=>$text,
   'parse_mode'=> 'markdown'
  ]));
}

if(stripos($mtext,"/id") !== false){
  $text = "*▶️sɪᴢɴɪɴɢ ɪᴅ ᴋᴏᴅɪɴɢɪᴢ:* $fadmin";
  $a=json_encode(bot('sendmessage',[
   'reply_to_message_id'=>$mesid,
   'chat_id'=>$chat_id,
   'text'=>$text,
   'parse_mode'=> 'markdown'
  ]));
}

if(stripos($mtext,"/gid") !== false){
  $text = "*▶️ɢᴜʀᴜʜɴɪɴɢ ɪᴅ ᴋᴏᴅɪ:* $chat_id";
  $a=json_encode(bot('sendmessage',[
   'reply_to_message_id'=>$mesid,
   'chat_id'=>$chat_id,
   'text'=>$text,
   'parse_mode'=> 'markdown'
  ]));
}

if(mb_stripos($text,"/ism") !== false){ 
  $ex=explode(" ",$text);
  $ism = file_get_contents("https://ismlar.com/search/$ex[1]");
  $exp = explode('<p class="text-size-5">',$ism);
  $expl = explode('<div class="col-12 col-md-4 text-md-right">',$exp[1]);
  $im = str_replace($expl[1],' ',$exp[1]);
  $ims = str_replace('</p>',' ',$im);
  $isms = str_replace('</div>',' ',$ims);
  $ismn = str_replace('<div class="col-12 col-md-4 text-md-right">',' ',$isms);
  $ismk = str_replace('&#039;','`',$ismn);
  $ismm = trim("$ismk");
  bot('sendmessage',[
    'chat_id'=>$chat_id,
    'user_id'=>$fromid,
    'reply_to_message_id'=>$mid,
    'text'=>"<b>📚 ɪsᴍʟᴀʀ ᴍᴀɴᴏsɪ 📚

🔍 $ex[1]

📑 ᴍᴀɴᴏsɪ:</b> <i>$ismm</i>!",
    'parse_mode'=>'html',
  ]);
  }

if((stripos($mtext,"Zo‘r") !== false) or (stripos($mtext,"yaxshi")!==false) or (stripos($mtext,"Zor")!==false) or (stripos($mtext,"Zo'r")!==false)){
  $name = $message->from->first_name;
  $input = array("Qayerdansiz asalim?","Juda  yaxshi asalim😁","👍","Ok asalim.","Qaysi viloyatdansiz asalim?", "Nima uchun asalim","Har doim shunday bo'lsin asalim.","Qayerliksiz asalim?");
  $rand=rand(0,7);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'chat_id'=>$chat_id,
   'text'=>$soz,
   'parse_mode'=> 'markdown'
  ]));
}



if((stripos($mtext,"yoge")!==false) or (stripos($mtext,"rostanmi")!==false)  or (stripos($mtext,"rostdanmi")!==false)  or (stripos($mtext,"yog'e")!==false)){
$input = array("Ha","Ha shunaqa","Hm shunday","Haye.","Ha rost");
  $rand=rand(0,4);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'reply_to_message_id'=>$mesid,
   'chat_id'=>$chat_id,
   'text'=>$soz,
   'parse_mode'=> 'markdown'
  ]));
}

if((stripos($mtext,"bot")!==false) or (stripos($mtext,"bot ochib berin")!==false)  or (stripos($mtext,"php tashang")!==false)  or (stripos($mtext,"bot")!==false)){
$input = array("Nima Gapin Bor","Yoq Ochmima","Ozin Ochvol😆","tashamima😂.","Oneni Telegramidayam Mendaqa Botla Bormi😂😆");
  $rand=rand(0,4);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'reply_to_message_id'=>$mesid,
   'chat_id'=>$chat_id,
   'text'=>$soz,
   'parse_mode'=> 'markdown'
  ]));
}

  if((stripos($mtext,"Salom") !== false) or (stripos($mtext,"салом")!==false)){
 if($fadmin==$admin){
    bot('sendmessage',[
      'chat_id'=>$chat_id,
      'text'=>"Vay mana meni yaratgan inson keldilar 😘 @SharobboyevOybek cham😉.",
      ]);
  }else{
  $name = $message->from->first_name;
  $input = array("Assalom","Salom $name ,guruhimiz sizga yoqtimi?","Salom, ismiz nima?","Assaalomu alaykum","Привет, как дело?","Qaleysiz?","Sizga ham salom","Salom.", "Salom qaleysiz?","Vaalaykum salom,baxtli bo‘ling😊.","Yaxshimisiz $name,namuncha ko‘rinmay ketdiz?", "Juda sersalom ekansiz☺", "Assalomu aleykum.", "Salom $name.", "Iye keling,endi sizni eslab turgandik","Ana,yana bittasi keldi😂","Salom meni tanidizmi?","Salom bergan kishini...Xudo o‘nglar ishini.","Namuncha salom beruras","Salomim so‘lim-so‘lim  kitobdadur o‘ng  qo‘lim.Tringlab hech qoymagan telegramda chap qo‘lim🤣🤣🤣","Sizni ko‘radigan kun ham  bor ekanu!","Salom,yaxshimisiz?","Qaleysiz?","Asssalomu alekooom boy ota.Ishlar qaley?","Sava","Привет ","Hello $name,qaleysiz?","Salom.Nik daxshatu a?","Ehe keb qoling, anu gap nima bo'ldi?","Yuragizni sevgi muhabbat qoplagan vaqda to‘g‘ri shu yerga kelevering,ok?","Garov  o‘ynaymizmi  kimnidur sevib qolgansiz?Agar adashayotgan bo‘lsam,garov haqida unuting😆","Bolla, qizla bitta fikr bor!","Keling,sizni ham ko‘radigan  kun  bor ekanu");
  $rand=rand(0,32);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'chat_id'=>$chat_id,
   'text'=>$soz,
   'parse_mode'=> 'markdown'
  ]));
}
  }

if(stripos($mtext,"kimni") !== false){
  $input  = array("Bilmasam?","Anavi nasibani","Bugun havo zoru a?","Men bilmayman");
  $rand=rand(0,3);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
    'chat_id'=>$chat_id,
    'text'=>$soz,
   ]));
}


if(stripos($mtext,"qanaqa") !== false){
  $input  = array("Man qayerdan bilay?","Hech qanaqa😆","Shunaqa","Bilmasam");
  $rand=rand(0,3);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
    'chat_id'=>$chat_id,
    'text'=>$soz,
   ]));
}

if((stripos($mtext,"qaleys") !== false) or (stripos($mtext,"qalaysan")!==false)  or (stripos($mtext,"qaliysan")!==false) or (stripos($mtext,"Qalaysiz")!==false)  or  (stripos($mtext,"Qandeysan")!==false)){
  $input = array("Chotki😁","Zo‘y.", "Zo‘r,o‘zizchi?","Kechagidan  yaxshi😁","Yaxshi,so‘raganingiz uchun rahmat!", "Norm.", "Zo‘y,o‘zizchi?", "Chidasa bo‘ladi👌");
  $rand=rand(0,7);
  $soz="$input[$rand]";
  $a=json_encode(bot('sendmessage',[
   'chat_id'=>$chat_id,
   'text'=>$soz,
   'parse_mode'=> 'markdown'
  ]));
}

if($text== "/admin"){
      bot('sendmessage',[
        'chat_id'=>$chat_id,
        'text'=>"🚀Pastdagi tugmani bosing",
        'reply_markup'=>json_encode([   
        'inline_keyboard'=>[   
            [['text'=>'⚜ MENI YARATGAN ADMIN ⚜', 'callback_data' => "admin"]]
]   
]),
]);
}

    if($data == "admin"){
      bot('answerCallbackQuery',[
       'callback_query_id'=>$cqid,
       'text'=> "🦅Meni yaratgan admin @SharobboyevOybek",
       'show_alert'=>true
        ]);
    }
    