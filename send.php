<?php
$dbConnection = new mysqli("localhost", "login", "parol", "login");
if ($dbConnection->connect_error) {
echo 'Mysql ulanmadi:'  . $dbConnection->connect_error;
}
date_default_timezone_set("asia/Tashkent");
$soat = date('H:i');
$token = "bottokeni";
$admin="adminid";
$vaqt = file_get_contents("tek/vaqt.txt");
$vaqt2 = file_get_contents("tek/vaqt2.txt");
$t = file_get_contents("tek/t.txt");
$txt = file_get_contents("tek/text.txt");
$idd = file_get_contents("tek/idd.txt");
$fleyuz = file_get_contents("tek/flye.txt");
if(["GET"] and $fleyuz == "0"){  
}
if(["GET"] and $fleyuz == "1"){
$sql = "SELECT * FROM users LIMIT $t,50";
$res = mysqli_query($dbConnection,$sql);
while($a = mysqli_fetch_assoc($res)){
$id1111 =  $a['chat_id'];
if($id1111==$idd){


file_get_contents("https://api.telegram.org/bot$token/ForwardMessage?chat_id=$id1111&from_chat_id=-1001270062864&message_id=$txt");
file_put_contents("tek/vaqt.txt","zzz");
file_put_contents("tek/vaqt2.txt","zzz");
unlink("tek/t.txt");
unlink("tek/vaqt.txt");
unlink("tek/vaqt2.txt");
unlink("tek/text.txt");
file_put_contents("tek/flye.txt","0");
file_get_contents("https://api.telegram.org/bot$token/sendmessage?chat_id=adminid&text=✅Barchaga yuborildi");
exit();
}else{   
file_get_contents("https://api.telegram.org/bot$token/ForwardMessage?chat_id=$id1111&from_chat_id=-1001270062864&message_id=$txt");
}
}
$soatt = date('H:i', strtotime('+1 minutes'));
$soatt2 = date('H:i', strtotime('+2 minutes'));
file_put_contents("tek/vaqt.txt","$soatt");
file_put_contents("tek/vaqt2.txt","$soatt2");
$tt= $t + 50;
file_put_contents("tek/t.txt","$tt");
file_get_contents("https://api.telegram.org/bot$token/sendmessage?chat_id=adminid&text=✅Yuborildi $tt $id");
}

