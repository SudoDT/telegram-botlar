if(mb_stripos($data,"orderz=")!==false){
$id = str_replace("orderz=","",$data);
$response = mysqli_fetch_assoc(mysqli_query($connect,"SELECT * FROM orders WHERE order_id = $id"))['status'];
if($response=="Completed") {
   $status="Bajarilgan ✅";
   }
   if($response=="In progress") {
   $status="Kutilmoqda..⌛️";
   }
   if($response=="Partial"){
   $status="Qayta ishlanmoqda 🔁";
   }
   if($response=="Pending"){
  $status="Bajarilmoqda..⌛️";
  }
  if($response=="Processing"){
  $status="Bajarilmoqda..⌛️";
  }
  if($response=="Canceled"){
  $status="Bekor qilingan ❌";
 }
bot('answerCallbackQuery',[
'callback_query_id'=>$qid,
'text'=>"
🔎 Holati: $status",
'show_alert'=>true,
]);
}

//Manba: @Education_Coders


if($_GET['update']=="status"){
echo json_encode(["status"=>true,"cron"=>"Orders status"]);

$mysql=mysqli_query($connect,"SELECT * FROM `orders`");
while($mys=mysqli_fetch_assoc($mysql)){
$prv=$mys['provider'];
$order=$mys['api_order'];
$uorder=$mys['order_id'];
$mysa=mysqli_fetch_assoc(mysqli_query($connect,"SELECT * FROM `myorder` WHERE order_id=$uorder"));
$adm=$mysa['user_id'];
$retail=$mysa['retail'];
if($mys['status']=="Canceled" or $mys['status']=="Completed"){
}else{
$m = mysqli_fetch_assoc(mysqli_query($connect,"SELECT * FROM `providers` WHERE id = $prv"));
$surl = $m['api_url'];
$skey =$m['api_key'];
$sav = date("Y.m.d H:i:s");
$j=json_decode(get($surl."?key=".$skey."&action=status&order=$order"),1);
$status=$j['status'];
if($status){
mysqli_query($connect,"UPDATE orders SET status='$status' WHERE order_id=$uorder");
mysqli_query($connect,"UPDATE myorder SET status='$status', last_check='$sav' WHERE order_id=$uorder");
}
$error=$j['error'];
if(isset($error)){
$oi = $mys['order_id'];
mysqli_query($connect,"DELETE FROM myorder WHERE order_id = $oi");
}elseif($status=="Completed"){
sms($adm,"✅ <b>Sizning $uorder raqamli burtmangiz bajarildi !
' @$bot dan uzoqlashmang !</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"🔎 | 𝙆𝙤‘𝙧𝙞𝙨𝙝",'callback_data'=>"checkorders=$uorder"]]]]));
}elseif($status=="Canceled"){
sms($adm,"❌ <b>Sizning $uorder raqamli burtmangiz bekor qilindi ❌

✅Hisobingizga $retail so'm qaytarildi !</b>",null);
$rew = mysqli_fetch_assoc(mysqli_query($connect,"SELECT * FROM users WHERE id = $adm"));
$miqdor = $retail+$rew['balance'];
mysqli_query($connect,"UPDATE users SET balance=$miqdor WHERE id =$adm");
}
}
}
}
