<?php

ob_start();

$API_KEY = "API_TOKEN";
define('API_KEY',$API_KEY);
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
$from_id = $message->from->id;
$chat_id = $message->chat->id;
$name = $message->chat->first_name;
$text = $message->text;
$cid = $message->chat->id;
$uid= $message->from->id;
$ccid = $update->callback_query->message->chat->id;
$cuid = $update->callback_query->message->from->id;
$mid = $message->message_id;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id2 = $update->callback_query->message->message_id;
$data = $update->callback_query->data;
$u = explode("n",file_get_contents("memb.txt"));
$c = count($u)-1;
$modxe = file_get_contents("usr.txt");
$admin = "[**ADMIN**]";
$botm = "[*BOTNAME*]";
$time = date('H:i', strtotime('2 hour'));


if($text=="/start" or "/Start"){
    bot('sendmessage',[
        'chat_id'=>$chat_id,
        'text'=>"Salom ← $name → HA YOKI YO`Q o`yiniga tashrif buyurdingiz mazza qilasiz degan umitdaman!
Sizni eng zor kanalga taklif qilaman @SharobboyevOybek_2005 obuna bolishga tayyormisiz?",
        'reply_markup'=>json_encode([
            'inline_keyboard'=>[
                [['text'=>'HA', 'callback_data' => "start"],['text'=>'YO`Q', 'callback_data' => "start"]],
                [['text'=>'💠 Obuna bo`lish','url'=>"https://t.me/SharobboyevOybek_2005"]],
            ]
        ]),
        ]);

}
if($data=="start"){
   bot('editMessageText',[
    'message_id'=>$message_id2,
    'chat_id'=>$ccid,
    'text'=>"Obuna bo'lgan bo'lsangiz rahmat! Endi BOSHLASH tugmasini bosing!",
    'parse_mode'=>'markdown',
    'reply_markup'=>json_encode([
    'inline_keyboard'=>[
       [['text'=>"BOSHLASH",'callback_data'=>"10"]],
]
       ])
  ]);
}
if($data=="10"){
   bot('editMessageText',[
    'message_id'=>$message_id2,
    'chat_id'=>$ccid,
    'text'=>"Sizga muzqaymoq yoqadimi?",
    'parse_mode'=>'markdown',
    'reply_markup'=>json_encode([
    'inline_keyboard'=>[
       [['text'=>"YO`Q",'callback_data'=>"20"],['text'=>"HA",'callback_data'=>"20"]],
]
       ])
  ]);
}
if($data=="20"){
   bot('editMessageText',[
    'message_id'=>$message_id2,
    'chat_id'=>$ccid,
    'text'=>"8-martda Onangizni tabriklaganmisiz?",
    'parse_mode'=>'markdown',
    'reply_markup'=>json_encode([
    'inline_keyboard'=>[
       [['text'=>"HA",'callback_data'=>"30"],['text'=>"YO`Q",'callback_data'=>"30"]],
]
       ])
  ]);
}
if($data=="30"){
   bot('editMessageText',[
    'message_id'=>$message_id2,
    'chat_id'=>$ccid,
    'text'=>"Dunyoda yer maydoni eng katta bo'lgan davlatni bilasizmi?",
    'parse_mode'=>'markdown',
    'reply_markup'=>json_encode([
    'inline_keyboard'=>[
       [['text'=>"YO`Q",'callback_data'=>"40"],['text'=>"HA",'callback_data'=>"40"]],
]
       ])
  ]);
}
if($data=="40"){
   bot('editMessageText',[
    'message_id'=>$message_id2,
    'chat_id'=>$ccid,
    'text'=>"O'zbekiston dunyoda birinchi bo'lishiga ishonasizmi?",
    'parse_mode'=>'markdown',
    'reply_markup'=>json_encode([
    'inline_keyboard'=>[
       [['text'=>"HA",'callback_data'=>"50"],['text'=>"YO`Q",'callback_data'=>"50"]],
]
       ])
  ]);
}
if($data=="50"){
   bot('editMessageText',[
    'message_id'=>$message_id2,
    'chat_id'=>$ccid,
    'text'=>"Qalesiz endi keyingi savolimizga javob berishga tayyormisiz?",
    'parse_mode'=>'markdown',
    'reply_markup'=>json_encode([
    'inline_keyboard'=>[
       [['text'=>"YO`Q",'callback_data'=>"60"],['text'=>"HA",'callback_data'=>"60"]],
]
       ])
  ]);
}
if($data=="60"){
   bot('editMessageText',[
    'message_id'=>$message_id2,
    'chat_id'=>$ccid,
    'text'=>"Siz musiqaga qiziqasizmi?",
    'parse_mode'=>'markdown',
    'reply_markup'=>json_encode([
    'inline_keyboard'=>[
       [['text'=>"HA",'callback_data'=>"70"],['text'=>"YO`Q",'callback_data'=>"70"]],
]
       ])
  ]);
}
if($data=="70"){
   bot('editMessageText',[
    'message_id'=>$message_id2,
    'chat_id'=>$ccid,
    'text'=>"Siz uchun Havo juda kerakmi?",
    'parse_mode'=>'markdown',
    'reply_markup'=>json_encode([
    'inline_keyboard'=>[
       [['text'=>"YO`Q",'callback_data'=>"80"],['text'=>"HA",'callback_data'=>"80"]],
]
       ])
  ]);
}
if($data=="80"){
   bot('editMessageText',[
    'message_id'=>$message_id2,
    'chat_id'=>$ccid,
    'text'=>"Hozir soat: $time  Shu voqtda uhlash mumkinmi?",
    'parse_mode'=>'markdown',
    'reply_markup'=>json_encode([
    'inline_keyboard'=>[
       [['text'=>"HA",'callback_data'=>"90"],['text'=>"YO`Q",'callback_data'=>"90"]],
]
       ])
  ]);
}
if($data=="90"){
   bot('editMessageText',[
    'message_id'=>$message_id2,
    'chat_id'=>$ccid,
    'text'=>"Men sizni sevib qoldim ❤",
    'parse_mode'=>'markdown',
    'reply_markup'=>json_encode([
    'inline_keyboard'=>[
       [['text'=>"♥Oooo menham jonim",'callback_data'=>"100"],['text'=>"Uff ♡",'callback_data'=>"100"]],
]
       ])
  ]);
}
if($data=="100"){
   bot('editMessageText',[
    'message_id'=>$message_id2,
    'chat_id'=>$ccid,
    'text'=>"Ex siz uchun savolimiz tugadi!!!",
    'parse_mode'=>'markdown',
    'reply_markup'=>json_encode([
    'inline_keyboard'=>[
       [['text'=>"Boshidan",'callback_data'=>"10"],['text'=>"Tugatish",'callback_data'=>"end"]],
       [['text'=>"↗Doʻstlarga yuborish",'url'=>"https://t.me/share/url?url=✅ Bu bot judayam zo'r ekan qoyil!nSizgaxam tafsiya qilaman👇n🤖Bot: @UzBots_CreateBot"]],
]
       ])
  ]);
}
$input = array("25","83","41","82","62","52","95","23","77","27","32","75","36","11","41","97","99","100","53","29","88","37","64","90","72","33","81","7","60","62","71","23","93","95","71","98","31");
$rand=rand(0,7);
$soz="$input[$rand]";
if($data=="end"){
   bot('editMessageText',[
    'message_id'=>$message_id2,
    'chat_id'=>$ccid,
    'text'=>"SIZ *$soz* TA SAVOLGA TOG`RI JAVOB BERDINGIZ! TABRIKLAYMAN ★",
    'parse_mode'=>'markdown',
    'reply_markup'=>json_encode([
    'inline_keyboard'=>[
       [['text'=>"BOSHIDAN",'callback_data'=>"start"]],
       [['text'=>"↗Doʻstlarga yuborish",'url'=>"https://t.me/share/url?url=✅ Bu bot judayam zo'r ekan qoyil!nSizgaxam tafsiya qilaman👇n🤖Bot: @UzBots_CreateBot"]],
]
       ])
  ]);
}