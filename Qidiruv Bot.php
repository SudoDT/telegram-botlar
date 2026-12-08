<?php 
ob_start();
$API_KEY = 'API_TOKEN';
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
$txt = $message->text;
$data = $update->callback_query->data;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id = $update->callback_query->message->message_id;

if($txt == "/start"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"🔎Qidiruv botimizga hush kelibsiz!
📝Botimizda ishlash qoidalari bilan tanishib chiqing:
🔍Biror narsani qidirish uchun birorta text yuboring Masalan: Biror video, rasm, music va telefon uchun dasturlarni nomini yozsangiz botimiz sizga siz yozgan so'z haqida ma'lumotlarni ko'rsatib beradi!",
'parse_mode'=>"Markdown",
    ]);
    }
    
    if($txt == "$txt"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"🔍Topish kerak: $txt ni
---------------------------
🔎Qidiruv natijalari: 👇",
'parse_mode'=>"Markdown",
    'reply_markup'=> json_encode([
    'inline_keyboard'=>[
    [
['text'=>"App store 🌐", 'url'=>"https://apple.com/us/search?q=$txt"],
],
[
['text'=>"Google 📈", 'url'=>"https://google.com.iq/search?q=$txt"],
],
[
['text'=>"Youtube 🎥", 'url'=>"https://m.youtube.com/results?q=$txt&sm=3"],
],
[
['text'=>"instagram 📯", 'url'=>"https://instagram.com/$txt"],
],
[
['text'=>"Telegram 📪", 'url'=>"https://telegram.me/$txt"],
],
    ]
    ])
    ]);
    }