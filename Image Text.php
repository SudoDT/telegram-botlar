<?php



# by @thirdbro #
# channel @ACodersUz
# channel2 @cvtsu

$token = "API_TOKEN";  //TOKEN

function bot($meth, $datas = []) { 
    global $token;
    $url = "https://api.telegram.org/bot" .$token. "/" . $meth;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $datas);
    $res = curl_exec($ch);
    if (curl_error($ch)) {
        var_dump(curl_error($ch));
    } else {
        return json_decode($res);
    }
}


$update = json_decode(file_get_contents("php://input"));
$message = $update->message;
$data = $update->callback_query->data;
if (isset($message)) {
    $caption = $message->caption;
    $chat_id = $message->chat->id;
    $ctyp = $message->chat->type;
    $text = $message->text;
    $message_id = $message->message_id;
    $language = $message->from->language_code;
    $lang = $language;
    $caption = $caption;
    $first_name = $message->from->first_name;
    $from_id = $message->from->id;
    $file_id = $message->audio->file_id ?? $message->video->file_id ?? $message->voice->file_id;
}
if (isset($data)) {
    $query_id = $update->callback_query->id;
    $chat_id = $update->callback_query->message->chat->id;
    $ctyp = $update->callback_query->message->chat->type;
    $datatext = $update->callback_query->message->text;
    $message_id = $update->callback_query->message->message_id;
    $language = $update->callback_query->from->language_code;
    $lang = $language;
    $iqueryid = $update->inline_query->id;
    $query = $update->inline_query->query;
    $from_id = $update->callback_query->from->id;
    $first_name = $update->callback_query->from->first_name;
}

# by @thirdbro #
# channel @ACodersUz
# channel2 @cvtsu

$photo = $update->message->photo[count($update->message->photo)-1]->file_id;

mkdir("photo");
if($photo){
$s = bot("sendmessage", [
        "chat_id" => $chat_id,
        "text" => "ðŸ“·"])->result->message_id;
$resp = bot("getfile",[
file_id => $photo,
]);
$file_url = "https://api.telegram.org/file/bot$token/".$resp->result->file_path;
$file_save_path = "photo/$chat_id.photo.jpg";
bot("editmessagetext", [
        chat_id => $chat_id,
        message_id => $s,
        text => "Processing..."]);
copy($file_url, $file_save_path);	
$api = "https://cvt.su/x/ocr/?url=". 
#HTTP ⬇️/ DOMENIZ⬇️ / BOT ⬇️ JOYLASHGAN PAPKA # 
             "https://cvt.su/sephoto/".
$file_save_path;

$api = json_decode(file_get_contents($api))->result;
$allMessages = '';
foreach ($api as $res){
    $allMessages .= $res . "\n";
    bot("editMessageText", [
    'chat_id' => $chat_id,
    'message_id' => $s,
    'text' => $allMessages
]);
}
  }


if ($text == "/start") {
	$s = bot("sendmessage", [
        "chat_id" => $chat_id,
        "text" => "Кчау ⚡"])->result->message_id;
	$txt = "Hi! Send me an image and I will extract the text for you.";
	$txt = urlencode($txt);
	$api = json_decode(file_get_contents("https://cvt.su/x/translator/?from=en&to=".$language."&text=".$txt))->result;
    bot("editmessagetext", [
        chat_id => $chat_id,
        message_id => $s,
        text => $api]);
    return false;
}


# by @thirdbro #
# channel @ACodersUz
# channel2 @cvtsu
