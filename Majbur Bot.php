﻿<?php 

error_reporting(0);

set_time_limit(0);
$telegram_ip_ranges = [
['lower' => '149.154.160.0', 'upper' => '149.154.175.255'], 
['lower' => '91.108.4.0',    'upper' => '91.108.7.255'],    
];
$ip_dec = (float) sprintf("%u", ip2long($_SERVER['REMOTE_ADDR']));
$ok=false;
foreach ($telegram_ip_ranges as $telegram_ip_range) if (!$ok) {
$lower_dec = (float) sprintf("%u", ip2long($telegram_ip_range['lower']));
$upper_dec = (float) sprintf("%u", ip2long($telegram_ip_range['upper']));
if($ip_dec >= $lower_dec and $ip_dec <= $upper_dec) $ok=true;
}
if(!$ok) die("Sik :)");
flush();
$API_KEY = 'API_TOKEN'; //توکن
##------------------------------##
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
 function sendmessage($chat_id, $text, $model){
	bot('sendMessage',[
	'chat_id'=>$chat_id,
	'text'=>$text,
	'parse_mode'=>$mode
	]);
	}
	function sendaction($chat_id, $action){
	bot('sendchataction',[
	'chat_id'=>$chat_id,
	'action'=>$action
	]);
	}
function Forward($KojaShe, $AzKoja, $KodomMSG)
{
    bot('ForwardMessage', [
        'chat_id' => $KojaShe,
        'from_chat_id' => $AzKoja,
        'message_id' => $KodomMSG
    ]);
}
//====================special======================//
$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$message_id = $update->message->id;
$chat_id = $message->chat->id;
$from_id = $message->from->id;
$text = $message->text;
$chatid = $update->callback_query->message->chat->id;
$fromid = $update->callback_query->from->id;
$username = $update->message->from->username;
$bcpv = file_get_contents("bcpv.txt");
$bcgap = file_get_contents("bcgap.txt");
@mkdir("data/$chat_id");
$codex = file_get_contents("data/$chat_id/codex.txt");
@$list = file_get_contents("users.txt");
$channelid = file_get_contents("data/$chat_id/channelid.txt");
$name = $update->message->from->first_name;
$gpname = $update->message->chat->title;
$rt = $update->message->reply_to_message;
$replyid = $update->message->reply_to_message->message_id;
$rtid = $update->message->reply_to_message->from->id;
$data = $update->callback_query->data;
$photo = $update->message->photo;
$forward = $update->message->forward_from;
$video = $update->message->video;
$location = $update->message->location;
$sticker = $update->message->sticker;
$document = $update->message->document;
$contact = $update->message->contact;
$game = $update->message->game;
$music = $update->message->audio;
$gif = $update->message->gif;
$voice = $update->message->voice;
$message_id2 = $update->callback_query->message->message_id;
$messageid = $update->callback_query->message->message_id;
$forchaneel = json_decode(file_get_contents("https://api.telegram.org/bot$API_KEY/getChatMember?chat_id=@$channelid&user_id=".$from_id)); 
$tch = $forchaneel->result->status;
$type = $update->message->chat->type;
$get = file_get_contents("https://api.telegram.org/bot$API_KEY/getChatMember?chat_id=$chat_id&user_id=".$from_id);
$info = json_decode($get, true);
$rank = $info['result']['status'];
$reply = $update->message->reply_to_message->message_id;
 $ADMIN = ADMIN_ID; //ایدی عددی
//====================special=================//
if ($text == "/start") {
sendaction($chat_id, typing);
        $user = file_get_contents('users.txt');
        $members = explode("\n", $user);
        if (!in_array($from_id, $members)) {
            $add_user = file_get_contents('users.txt');
            $add_user .= $from_id . "\n";
            file_put_contents("data/$chat_id/codex.txt");
            file_put_contents('users.txt', $add_user);
        }
            bot('sendmessage', [
                'chat_id' =>$chat_id,
                'text' =>"Salom $name Kanalning majburiy a'zolik robotiga xush kelibsiz!
🤖Bu robot kanalga majburiy a'zo bo'lish uchun ✔️
🔰Robotni o'z guruhingizga va adminingizga olib boring /help .",
 'parse_mode'=>'html',
            'reply_markup' =>  json_encode([
                'inline_keyboard' => [
                    [
                        ['text' => "Obuna bolish",'url'=>"https://telegram.me/$channelid"]
                    ],
                    [['text' => "Obuna bolish",'url'=>"https://telegram.me/KOMILOVOFFICAL"]
                    ],
    ]
])
        ]);
 bot('sendmessage', [
                'chat_id' =>$ADMIN,
                'text' =>"Shu $from_id botga kirdi!",
 'parse_mode'=>'html' ] );
}
if($tch != 'member' && $tch != 'creator' && $tch != 'administrator'){
if($type == "supergroup" or $type == "group"){
bot('sendmessage', [
            'chat_id' => $chat_id,
            'message_id' => $message_id2,
            'text' => "Salom $name Guruhga xabar yuborish uchun siz bizning kanalimizga a'zo bo'lishingiz kerak: Bizning kanal identifikatorimiz🆔: @$channelid",
				'parse_mode'=>'html',
            'reply_markup' =>  json_encode([
                'inline_keyboard' => [
                    [
                    ['text' => "Obuna bolish",'url'=>"https://telegram.me/$channelid"]
                        ],
                    [
                        ['text' => "Obuna bolish",'url'=>"https://telegram.me/KOMILOVOFFICAL"]
                    ]
    ]
])
        ]);
    }}
if($rank != "creator" && $rank != "administrator"){ 
if($text || $photo || $video || $location || $sticker || $document || $contact || $music || $gif || $voice){
if($tch != 'member' && $tch != 'creator' && $tch != 'administrator'){
bot('deleteMessage',[
'chat_id'=>$chat_id,
'message_id'=>$message->message_id
  ]);
}
}
}
if($text == "/help" && $from_id == $chat_id) {
sendaction($chat_id, typing);
            bot('sendmessage', [
                'chat_id' =>$chat_id,
                'text' =>"Robot buyruqlar qo'llanmasi: Bu buyruqlar sizning guruhingizga yuborilishi kerak.🔶Kanalni ro'yxatdan o'tkazish uchun quyidagi buyruqni yuboring: /setch Robot e'lon qilingandan so'ng, kanal identifikatorini @ bo'lmasdan yuboring ... ✔️ Robot bo'lishi kerak. kanal va adminlar guruhi",
                 'parse_mode'=>'html']);
}
if($text == "/setch"){
    if($rank == "creator" or $rank== "administrator"){
sendaction($chat_id, typing);
 file_put_contents("data/$chat_id/codex.txt","sett");
$channelid = file_get_contents("data/$chat_id/channelid.txt");
        bot('sendmessage', [
                'chat_id' =>$chat_id,
                'text' =>"Avvalo, sizning kanalingizdagi robotni boshqaring Keyin, kanal identifikatorini @ pastda ko'rsatmasdan yuboring channelid Misol: MakerChannel yuklashining buyuk kodeks jamoasiga rahmat yuborish.
🆔: @KOMILOVOFFICAL",
 'parse_mode'=>'html']);
} }
if($codex == "sett"){
    if($rank == "creator" or $rank== "administrator"){
 file_put_contents("data/$chat_id/codex.txt","none");
 file_put_contents("data/$chat_id/channelid.txt",$text);
     bot('sendmessage', [
                'chat_id' =>$chat_id,
                'text' =>"Kanal muvaffaqiyatli o'rnatildi.",
 'parse_mode'=>'html']);
    }}

/////////////////////////////////////////////////
if ($text == "/panel" && $chat_id == $ADMIN) {
        file_put_contents("data/$chat_id/codex.txt", "no");
        sendAction($chat_id, 'typing');
        bot('sendmessage', [
            'chat_id' => $ADMIN,
            'text' => "🥊مدیر گرامی به پنل مدیریت ربات ‌جوین اجباری خوش امدید🙂",
            'parse_mode' => "MarkDown",
            'reply_markup' => json_encode([
                'inline_keyboard' => [
[
                        ['text' => "📈Statistika📉", 'callback_data' => "am"]
                    ],
                    [
                        ['text' => "ارسال پیام به همه کاربران🙂", 'callback_data' => "send"], ['text' => "فروارد همگانی🤓", 'callback_data' => "fwd"]
                    ]
                ]
            ])
        ]);
    }     
    elseif ($data == "homee" && $from_id == $admin){
        file_put_contents("data/$chat_id/codex.txt", "no");
        sendAction($chat_id, 'typing');
        bot('editmessagetext', [
            'chat_id' => $ADMIN,
            'message_id' => $message_id2,
            'text' => "خوش امدید",
            'parse_mode' => "MarkDown",
            'reply_markup' => json_encode([
                'inline_keyboard' => [
                    [
                        ['text' => "📈Statistika📉", 'callback_data' => "am"]
                    ],
                    [
                        ['text' => "ارسال پیام به همه کاربران🙂", 'callback_data' => "send"], ['text' => "فروارد همگانی🤓", 'callback_data' => "fwd"]
                    ]
                ]
            ])
        ]);
    } 
 elseif ($data == "am") {
        $user = file_get_contents("users.txt");
        $member_id = explode("\n", $user);
        $member_count = count($member_id) - 1;
        bot('answercallbackquery', [
            'callback_query_id' => $update->callback_query->id,
            'text' => "Obunachilar: $member_count ta
",

            'show_alert' => true
        ]);
    }
	elseif ($data == "send") {
        file_put_contents("data/$chatid/codex.txt", "send");
        bot('editmessagetext', [
            'chat_id' => $chatid,
            'message_id' => $message_id2,
            'text' => "خوب پیام خودتون را برام بفرستید تا بفرستم برا  کاربرا  . بدو وقت ندارم😑",
        ]);
    } elseif ($codex == "send") {
        file_put_contents("data/$chat_id/codex.txt", "no");
        $fp = fopen("users.txt", 'r');
        while (!feof($fp)) {
            $ckar = fgets($fp);
              bot('sendMessage', [
            'chat_id' => $ckar, 
			 'text' => $text,
				'parse_mode'=>'MarkDown'   ]);
        }
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => "Muvaffaqiyatli barcha foydalanuvchilarga yuborildi",
            'reply_markup' => json_encode([
                'inline_keyboard' => [
                    [
                        ['text' => "Bosh menyu", 'callback_data' => "homee"]
                    ],
      ]
            ])
        ]);
    } elseif ($data == "fwd") {
        file_put_contents("data/$chatid/codex.txt", "fwd");
        bot('editmessagetext', [
            'chat_id' => $chatid,
            'message_id' => $message_id2,
            'text' => "Xo'sh, zerikmasligim bilanoq o'z xabaringizni yuboring",
        ]);
    } elseif ($codex == 'fwd') {
        file_put_contents("data/$chat_id/codex.txt", "no");
        $forp = fopen("users.txt", 'r');
        while (!feof($forp)) {
            $fakar = fgets($forp);
			bot('ForwardMessage', [
			  'chat_id' =>$fakar, 
				'from_chat_id' => $chat_id,
				'message_id' => $message_id2 ]);
        }
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => "Hammaga yuborildi.",
            'reply_markup' => json_encode([
                'inline_keyboard' => [

                    [
                        ['text' => "Bosh menyu", 'callback_data' => "homee"]
                    ],
                ]
            ])
        ]);
    }

?>