<?php
ob_start();
define('API_KEY','API_TOKEN');
$admin = "ADMIN_ID";
   function del($nomi){
   array_map('unlink', glob("$nomi"));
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
$mid = $message->message_id;
$cid = $message->chat->id;
$callback = $update->callback_query;    
$data = $update->callback_query->data;  
$callfrid = $update->callback_query->from->id; 
$cid2 = $update->callback_query->message->chat->id;  
$mesid = $update->callback_query->message->message_id;
$text = $message->text;
$q = ['cars','future','nature','computer','sports','music','business','food','travel','animals','religion','industry','health','people','education','fashion','places','love','coder','black','night','flower'];
$_q = array_rand($q,1);
$q = $q[$_q];
$name = $message->from->first_name;
$user = $message->from->username;
$reply = $message->reply_to_message->text;
$rpl = json_encode([
           'resize_keyboard'=>false,
            'force_reply' => true,
            'selective' => true
        ]);

$type = $message->chat->type;
$lichka = file_get_contents("data/users.db");
if($type == "private"){
    if(strpos($lichka,"$cid") !==false){
    }else{
        file_put_contents("data/users.db","$lichka\n$cid");
    }
}

if ($text=="/help") {

}

if($text=="/start"){
    mkdir("data");
    mkdir("data/$cid");
    bot('sendmessage',[ 
        'chat_id'=>$cid,
        'text'=>"$name botimizning bosh menyusidasiz

        ⏬Quyidagilardan brini tanlang ", 
        'reply_markup'=>json_encode([
    'inline_keyboard'=>[
    [
   ['text'=>"🖥",'callback_data'=>'pc'],['text'=>"📱",'callback_data'=>'ph']
   ],
    ],
        'resize_keyboard'=>true,
    ])
    ]); 
}

if ($data=="pc") {
    file_put_contents('data/'.$cid2.'/orientation.iCoderNet',"horizontal");
        bot('editmessagetext',[ 
        'chat_id'=>$cid2,
'message_id'=>$mesid,
        'text'=>"Fonni ikki xil usulda olishingiz mumkin

        🔀Random
        🔍Qidirish", 
        'reply_markup'=>json_encode([
    'inline_keyboard'=>[
    [
   ['text'=>"🔀",'callback_data'=>'ran'],['text'=>"🔍",'callback_data'=>'search']
   ],
    ],
        'resize_keyboard'=>true,
    ])
    ]); 
}


if ($data=="ph") {
    file_put_contents('data/'.$cid2.'/orientation.iCoderNet',"vertical");
        bot('editmessagetext',[ 
        'chat_id'=>$cid2,
'message_id'=>$mesid,
        'text'=>"Fonni ikki xil usulda olishingiz mumkin

        🔀Random
        🔍Qidirish", 
        'reply_markup'=>json_encode([
    'inline_keyboard'=>[
    [
   ['text'=>"🔀",'callback_data'=>'ran'],['text'=>"🔍",'callback_data'=>'search']
   ],
    ],
        'resize_keyboard'=>true,
    ])
    ]); 
}


if ($data=="search") {
 file_put_contents('data/'.$cid2.'/step.iCoderNet', "search");
        bot('sendmessage',[ 
        'chat_id'=>$cid2,
        'text'=>"🔍Qidiruv bo'limidasiz

Qidirmoqchi bo'lgan foningiz nomini ingliz tilida kiriting
Misol: black+night", 
        'reply_markup'=>json_encode([
    'inline_keyboard'=>[
    [
   ['text'=>"🔀",'callback_data'=>'ran'],['text'=>"🔍",'callback_data'=>'search']
   ],
    ],
        'resize_keyboard'=>true,
    ])
    ]); 
}


if (file_get_contents('data/'.$cid.'/step.iCoderNet')=="search" and $text==true) {
        @$doc= json_decode(file_get_contents("https://pixabay.com/api/?key=22278853-daca40997c8b4e776e129f472&orientation=".file_get_contents('data/'.$cid2.'/orientation.iCoderNet')."&category=backgrounds&image_type=photo&per_page=200&q=".$text),true);
    $r = rand(1, 200);
    $photo=$doc["hits"][$r]['largeImageURL'];
    $tags=$doc["hits"][$r]['tags'];
    $x=$doc["hits"][$r]['imageWidth'];
    $y=$doc["hits"][$r]['imageHeight'];
    
        bot('sendPhoto',[ 
        'chat_id'=>$cid,
        'photo'=>$photo,
        'caption'=>"🌄Background

        Tags: $tags
        O'lchami: ".$x."x".$y."

Yana Fonlar kerak bo'lsa Quyidagi tugmalardan foydalaning", 
        'reply_markup'=>json_encode([
    'inline_keyboard'=>[
        [
            ['text'=>'⏩','callback_data'=>'yana='.$text]
        ],
    [
   ['text'=>"🔀",'callback_data'=>'ran'],['text'=>"🔍",'callback_data'=>'search']
   ],
    ],
        'resize_keyboard'=>true,
    ])
    ]); 
}


if(mb_stripos($data,"yana=")!==false){ 
$ex=explode("=",$data); 
$q=$ex[1]; 
    @$doc= json_decode(file_get_contents("https://pixabay.com/api/?key=22278853-daca40997c8b4e776e129f472&orientation=".file_get_contents('data/'.$cid2.'/orientation.iCoderNet')."&category=backgrounds&image_type=photo&per_page=200&q=".$q),true);
    $r = rand(1, 200);
    $photo=$doc["hits"][$r]['largeImageURL'];
    $tags=$doc["hits"][$r]['tags'];
    $x=$doc["hits"][$r]['imageWidth'];
    $y=$doc["hits"][$r]['imageHeight'];
    
        bot('sendPhoto',[ 
        'chat_id'=>$cid2,
        'photo'=>$photo,
        'caption'=>"🌄Background

        Tags: $tags
        O'lchami: ".$x."x".$y."

Yana Fonlar kerak bo'lsa Quyidagi tugmalardan foydalaning", 
        'reply_markup'=>json_encode([
    'inline_keyboard'=>[
        [
            ['text'=>'⏩','callback_data'=>'yana='.$q]
        ],
    [
   ['text'=>"🔀",'callback_data'=>'ran'],['text'=>"🔍",'callback_data'=>'search']
   ],
    ],
        'resize_keyboard'=>true,
    ])
    ]);  
}



if ($data=="ran") {
    @$doc= json_decode(file_get_contents("https://pixabay.com/api/?key=22278853-daca40997c8b4e776e129f472&orientation=".file_get_contents('data/'.$cid2.'/orientation.iCoderNet')."&category=backgrounds&image_type=photo&per_page=200&q=".$q),true);
    $r = rand(1, 200);
    $photo=$doc["hits"][$r]['largeImageURL'];
    $tags=$doc["hits"][$r]['tags'];
    $x=$doc["hits"][$r]['imageWidth'];
    $y=$doc["hits"][$r]['imageHeight'];
    
        bot('sendPhoto',[ 
        'chat_id'=>$cid2,
        'photo'=>$photo,
        'caption'=>"🌄Background

        Tags: $tags
        O'lchami: ".$x."x".$y."

Yana Fonlar kerak bo'lsa Quyidagi tugmalardan foydalaning", 
        'reply_markup'=>json_encode([
    'inline_keyboard'=>[
    [
   ['text'=>"🔀",'callback_data'=>'ran'],['text'=>"🔍",'callback_data'=>'search']
   ],
    ],
        'resize_keyboard'=>true,
    ])
    ]); 
}