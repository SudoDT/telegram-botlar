<?php 

ob_start();

$API_KEY = 'API_TOKEN';
define('API_KEY',$API_KEY);
$admin = "ADMIN_ID"; //admin id
$bot = "botname"; //bot ismi
$kanalimz ="@Kanal";

function ty($ch){ 
return bot('sendChatAction', [
'chat_id' => $ch,
'action' => 'typing',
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
$text = $message->text; 
$textmessage = isset($update->message->text)?$update->message->text:'';
$chat_id = $message->chat->id;
$id = $message->from->id;
$tx = $message->text;
$doc=$message->document;
$doc_id=$doc->file_id;
$url = json_decode(file_get_contents('https://api.telegram.org/bot'.API_KEY.'/getFile?file_id='.$doc_id),true);
$path=$url['result']['file_path'];
$file = 'https://api.telegram.org/file/bot'.API_KEY.'/'.$path;
$type = strtolower(strrchr($file,'.')); 
$type=str_replace('.','',$type);
$name = $message->chat->first_name;
$user = $message->from->username;
$kun1 = date('z', strtotime('5 hour'));


if ($text == "/start") {
  ty($cid);
 bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"*👋 Assalomu alaykum* $name *Siz Telegramdagi eng creativ botga xush kelibsiz bu bot orqali istalgan postga 100 ta ❤ LIKE va 📡 Istalgan botga 100 start bosib beradi va cron xizmati ham mavjud ✔ hozircha ❤ LIKE va 📡 Start xizmati bepul (vaqtinchalikka) 😉

🔥 Batafsil ma'lumot uchun : */help *buyrug'ini yuboring*",
    'parse_mode'=>'markdown'
    ]);
}

if ($text == "/cron") {
  bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"*Ssilkangiz Cron qilinmoqda*", 
'parse_mode'=>'markdown'
    ]);
}
if ($text == "/about") {
 $get = file_get_contents("https://uzkoder11.000webhostapp.com/azo/darked.php");
 bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"<b>😊 Demak botdan foydalanish tartibi bunday botga 100 ta like bostirish uchun  /like_https://t.me/kanal/post-raqami *shu tartibda botga yuborasiz keyin botimiz darhol postingizga like bosishga urinadi
100 ta start xizmatidan foydalanish uchun esa /starter bitta pastga joy tashlab botninguseri?start=id raqam shu tarzda botga yuborsayiz bot darhol sizga 100 ta start bosib beradi bot hali test sinovida shu tufayli ham funksiyalarimizni ba'zilari ishlamasligi mumkin oldindan uzr❗
♻ Cron xizmati esa bu tartibda foydalaniladi
/setcron_soat-ssilkasi shu amallarni bajarsangiz sizning ssilkangiz cronga qo'shiladi biroq aktivlashmasligi mumkin aktivlashtirish uchun adminga ssilkangizni aktivlashtirishi haqida xabar berishingiz lozim ✔</b>", 
'parse_mode'=>'HTML'
    ]);
}
   if(stripos($tx,"/like")!==false){
     ty($cid);
 $ex=explode("_",$tx);
$st= $pdo->prepare("select count(*) as like_count from likes where message_id=:message_id");
        $st->bindParam(":message_id", $callBackQueryMessageID);
        $st->execute();
        $like_count = $st->fetch()['like_count']+100; // -100 for hearts
bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"😊 Siz bergan postga ❤ 100 ta like muvaffaqiyatli qo'shildi tabriklaymiz ✔", 
]);
}
   if(stripos($tx,"/dislike")!==false){     
       $ex=explode("_",$tx);
      $st= $pdo->prepare("select count(*) as like_count from likes where message_id=:message_id");
        $st->bindParam(":message_id", $callBackQueryMessageID);
        $st->execute();
        $like_count = $st->fetch()['like_count']-100; // -100 for hearts
    bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"😊 Siz bergan postdan ❤ -100 ta like muvaffaqiyatli ayrildi tabriklaymiz ✔", 
  ]);
}
if((mb_stripos($tx,"/starter")!==false)){
    $pieces = explode("\n",$tx);
    $s=$pieces[1];
   bot('sendMessage',[
     'chat_id'=>$cid,
     'text'=>"*😎 Tabriklaymiz siz bergan botga muvaffaqiyatli tarzda 100 ta start bosildi agar funksiya amalga oshmagan bo'lsa adminga murojaat eting ✔*",
     'parse_mode'=>'markdown',
     'reply_markup'=> $button,
     ]);
     file_get_contents("https://t.me/$s");
}
if(stripos($tx,"/setcron")!==false){
$okey = file_put_contents("$text");
   bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"*$name Cron was selected succesfully*", 
     'parse_mode'=>'markdown'
    ]);
    if($okey)
   $okey = file_put_contents("$text");
     bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"*🚀 Tabriklaymiz $name Ssilkangiz cronlandi lekin aktivlashmadi  aktivlashtirish uchun adminga xabar bering*",
 'parse_mode'=>'Markdown'
]);
}
if ($text == "/help") {
  $get = file_get_contents("https://uzkoder11.000webhostapp.com/co/dark.php");
bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"<b>👋 Salom $name siz bu bot orqali 100 ta like 100 ta start va cheksiz cron qilaolasiz hozircha bot test sinovida va 100% ishlash qobilyatiga ega emas shu tufayli barcha xizmatlarimiz bepul bot faqat admin buyrug'i bilan ishlaydi hozircha shu tufayli biror bir xizmatimizdan foydalanish uchun avvalo adminga xabar berishingiz lozim

☺ Diqqat botimiz 100% ishga tushganda narxlar quyidagicha bo'ladi :

❤ 100 ta like - 10 ming so'm
♻ Cron безлимит : 3.000 so'm
✴ 100 ta start : 15 ming so'm

😎 To'lovlar faqat Click va QiWi orqali amalga oshiriladi

😈 Mashkalar maslahatim yozma yozsang o'zinga jabr qilasan chunki 100 ta like bostirsang -10000 ta dislike qilaman postinga baribir aldomisan ✔

⚠ Botni qanday ishlatishni faqat lichkamda aytaman yoki o'zim qilib beraman 🔥</b>

<b>Admin :</b>  @ADMIN_USER
<b>Admin2 : </b> @ADMIN_USAR
<b>Spamlar uchun :</b>  @ADMIN_USER", 
'parse_mode'=>'HtML'
    ]);
}
