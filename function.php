//Botga yangi obunachi qo'shilsa adminga xabar yuboradigan funksiya.

$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$fid = $message->from->id;

if(isset($message)){
$get = file_get_contents("statistika/obunachi.txt");
if(mb_stripos($get,$fid)==false){
file_put_contents("statistika/obunachi.txt", "$get\n$fid");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>👤 Yangi obunachi qo'shildi</b>",
'parse_mode'=>"html"
]);
}}

//Bu esa shuni teskarisi, ya'ni botni obunachi tark etganda adminga xabar yuboradigan funksiya

$update = json_decode(file_get_contents('php://input'));
$botdel = $update->my_chat_member->new_chat_member;
$botdelid = $update->my_chat_member->from->id;
$status= $botdel->status;

if($botdel){
if($status=="kicked"){ 
$get = file_get_contents("statistika/chiqdi.txt");
if(mb_stripos($get,$botdelid)==false){
file_put_contents("statistika/chiqdi.txt", "$get\n$botdelid");
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"<b>🔴 Obunachi botni tark etdi</b>",
'parse_mode'=>"html"
]);
}}}





