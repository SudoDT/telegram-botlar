if($data == "clicker"){
    bot('editMessageText',[
        'chat_id'=>$ccid,
        'message_id'=>$cmid,
        'text'=>"⏱ <b>Yuklanmoqda...</b>",
        'parse_mode'=>'html',
    ]);

    bot('editMessageText',[
        'chat_id'=>$ccid,
        'message_id'=>$cmid,
        'text'=>"<b>💎 Ushbu bo'limda siz tugma bosib pul ishlashingiz va CLICKER statistikasini ko'rishingiz mumkin!</b>",
        'parse_mode'=>'html',
        'reply_markup'=>json_encode([
            'inline_keyboard'=>[
                [['text'=>"👑 CLICKER — (x1 - 10 $pul)",'callback_data'=>"clickbos"]],[['text'=>"📊 CLICKER statistikasi", 'callback_data'=>"clickstats"]],
                [['text'=>"◀️ Orqaga",'callback_data'=>"orqaga3"]]
            ]
        ])
    ]);
}

if($data == "clickbos"){
    $pul_file = "foydalanuvchi/hisob/$callfrid.txt";
    $status_file = "foydalanuvchi/status/$callfrid.txt";
    $created_file = "foydalanuvchi/uidlar/$callfrid.created.txt";
    $valyuta_file = "sozlamalar/pul/valyuta.txt";
     $click_file = "foydalanuvchi/clicker_soni/$callfrid.txt";

    if(!is_dir("foydalanuvchi/clicker_soni")){
        mkdir("foydalanuvchi/clicker_soni", 0777, true);
    }

    $clicks = file_exists($click_file) ? (int)file_get_contents($click_file) : 0;

    $clicks++;
    file_put_contents($click_file, $clicks);

    bot('answerCallbackQuery', [
        'callback_query_id' => $callid,
        'text' => "➕ 10 so'm balansga qo'shildi!",
        'show_alert' => false
    ]);

    if (!file_exists($pul_file)) file_put_contents($pul_file, 0);
    if (!file_exists($status_file)) file_put_contents($status_file, "Oddiy");
    if (!file_exists($created_file)) file_put_contents($created_file, time());

    $pul = (int)file_get_contents($pul_file);
    $status = trim(file_get_contents($status_file));
    $valyuta = file_exists($valyuta_file) ? trim(file_get_contents($valyuta_file)) : "so'm";
    $created_time = (int)file_get_contents($created_file);
    $days_used = floor((time() - $created_time) / 86400);

    if($days_used >= 1){ 
        $pul += 10;
        file_put_contents($pul_file, $pul);

        bot('answerCallbackQuery',[
            'callback_query_id' => $callid,
            'text' => "➕ 10 $valyuta balansga qo'shildi!",
            'show_alert' => false
        ]);
    } else {
        bot('answerCallbackQuery',[
            'callback_query_id' => $callid,
            'text' => "⏳ CLICKER ishlashi uchun kamida 1 kun kuting!",
            'show_alert' => true
        ]);
    }
}

if($data == "clickstats"){
    $click_file = "foydalanuvchi/clicker_soni/$callfrid.txt";
    $clicks = file_exists($click_file) ? (int)file_get_contents($click_file) : 0;

    bot('answerCallbackQuery', [
        'callback_query_id' => $callid,
        'text' => "📊 CLICKER statistikasi: $clicks marta bosgansiz!",
        'show_alert' => true
    ]);
}