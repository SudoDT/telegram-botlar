<?php
// Promokod funksiyalari
// Dasturchi: @EmeraldDev

// Asosiy o'zgaruvchilar
$promo = file_get_contents("tizim/promo.txt");
$kod = file_get_contents("step/kod.txt");
$money = file_get_contents("step/money.txt");
$post = file_get_contents("step/mid.txt");
$saved = file_get_contents("step/emeralddev.txt");

// Fayl tekshirish va yaratish funksiyalari
if (file_get_contents("tizim/promo.txt")) {
} else {
    if (file_put_contents("tizim/promo.txt", 'Kiritilmagan'));
}

if (file_get_contents("step/kod.txt")) {
} else {
    if (file_put_contents("step/kod.txt", 'Kiritilmagan'));
}

if (file_get_contents("step/money.txt")) {
} else {
    if (file_put_contents("step/money.txt", '0'));
}

if (file_get_contents("step/mid.txt")) {
} else {
    if (file_put_contents("step/mid.txt", '0'));
}

// Papka yaratish
mkdir("step");
mkdir("tizim");

// Promokod ishlatish funksiyasi
if ($data == "promokod") {
    if ($promo == "Kiritilmagan") {
        bot('answerCallbackQuery', [
            'callback_query_id' => $qid,
            'text' => "Promokod kanali ulanmagan!",
            'show_alert' => true,
        ]);
    } else {
        bot('deleteMessage', [
            'chat_id' => $cid2,
            'message_id' => $mid2,
        ]);
        bot('SendMessage', [
            'chat_id' => $cid2,
            'text' => "<b>Promokodni kiriting:</b>",
            'parse_mode' => 'html',
            'reply_markup' => $back
        ]);
        file_put_contents("step/$cid2.step", 'emeralddev');
        exit();
    }
}

// Promokod tekshirish va ishlatish
if ($step == "emeralddev") {
    $kod = file_get_contents("step/kod.txt");
    if ($text == $kod) {
        $money = file_get_contents("step/money.txt");
        $a = $pul + $money;
        file_put_contents("pul/$cid.txt", $a);
        bot('SendMessage', [
            'chat_id' => $cid,
            'text' => "✅ <b>Promokod to'g'ri kiritildi va hisobingizga $money $valyuta qo'shildi!</b>",
            'parse_mode' => 'html',
            'reply_markup' => $menu,
        ]);
        bot('deleteMessage', [
            'chat_id' => $promo,
            'message_id' => $post,
        ]);
        bot('SendMessage', [
            'chat_id' => $promo,
            'text' => "<b>✅ Promokod ishlatildi!</b>

🎫 <i>Promokod:</i> <code>$kod</code>
👤 <i>Foydalanuvchi:</i> <a href='https://t.me/$username'>$name</a>",
            'disable_web_page_preview' => true,
            'parse_mode' => 'html',
            'reply_markup' => json_encode([
                'inline_keyboard' => [
                    [['text' => "🤖 Botga kirish", 'url' => "https://t.me/$bot"]]
                ]
            ])
        ]);
        unlink("step/money.txt");
        unlink("step/kod.txt");
        unlink("step/mid.txt");
        unlink("step/$cid.step");
        exit();
    } else {
        bot('SendMessage', [
            'chat_id' => $cid,
            'text' => "<b>🙁 Qabul qilinmadi</b>
   Qayta urinib ko'ring:",
            'parse_mode' => 'html',
        ]);
        exit();
    }
}

// Admin panelida promokod yaratish
if ($text == "🎫 Promokod") {
    if ($cid == $admin) {
        if ($promo != "Kiritilmagan") {
            bot('SendMessage', [
                'chat_id' => $cid,
                'text' => "<b>Yangi promokodni kiriting:</b>",
                'parse_mode' => 'html',
                'reply_markup' => $boshqarish,
            ]);
            file_put_contents("step/$cid.step", 'pro');
            exit();
        } else {
            bot('SendMessage', [
                'chat_id' => $cid,
                'text' => "📢 <b>Promokod kanali ulanmagan!</b>",
                'parse_mode' => 'html',
            ]);
            exit();
        }
    }
}

// Promokod nomini kiritish
if ($step == "pro") {
    if ($cid == $admin) {
        if (isset($text)) {
            file_put_contents("step/kod.txt", $text);
            bot('SendMessage', [
                'chat_id' => $cid,
                'text' => "<b>Beriladigan pul miqdorini kiriting:</b>",
                'parse_mode' => 'html',
            ]);
            file_put_contents("step/$cid.step", 'Next_Promo');
            exit();
        }
    }
}

// Promokod qiymatini kiritish va yaratish
if ($step == "Next_Promo") {
    if ($cid == $admin) {
        if (is_numeric($text) == "true") {
            file_put_contents("step/money.txt", $text);
            bot('SendMessage', [
                'chat_id' => $cid,
                'text' => "✅ <b>Promokod muvaffaqiyatli yaratildi!</b>",
                'parse_mode' => 'html',
                'reply_markup' => $panel,
            ]);
            $msg = bot('SendMessage', [
                'chat_id' => $promo,
                'text' => "💡 <b>Yangi Promokod!</b>

🎫 <i>Promokod:</i> <code>$kod</code>
💵 <i>Promokod qiymati: $text $valyuta</i>",
                'parse_mode' => 'html',
                'reply_markup' => json_encode([
                    'inline_keyboard' => [
                        [['text' => "🤖 Botga kirish", 'url' => "https://t.me/$bot"]]
                    ]
                ])
            ])->result->message_id;
            file_put_contents("step/mid.txt", $msg);
            unlink("step/$cid.step");
            exit();
        } else {
            bot('SendMessage', [
                'chat_id' => $cid,
                'text' => "<b>Faqat raqamlardan foydalaning!</b>",
                'parse_mode' => 'html',
            ]);
            exit();
        }
    }
}

// Qo'shimcha kanallar bo'limi
if ($data == "qoshimcha") {
    bot('editMessageText', [
        'chat_id' => $cid2,
        'message_id' => $mid2,
        'text' => "<b>Kuting...</b>",
        'parse_mode' => 'html',
    ]);
    bot('editMessageText', [
        'chat_id' => $cid2,
        'message_id' => $mid2 + 1,
        'text' => "<b>Kuting...</b>",
        'parse_mode' => 'html',
    ]);
    bot('editMessageText', [
        'chat_id' => $cid2,
        'message_id' => $mid2,
        'text' => "<b>Quyidagilardan birini tanlang:

Hozirgi holat:
Promokod va to'lovlar uchun uchun kanal:</b> $promo",
        'parse_mode' => 'html',
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [['text' => "🆕 Kiritish", 'callback_data' => "promo"]],
                [['text' => "◀️ Orqaga", 'callback_data' => "kanallar"]]
            ]
        ])
    ]);
}

// Promokod kanalini kiritish bo'limi
if ($data == "promo") {
    bot('deleteMessage', [
        'chat_id' => $cid2,
        'message_id' => $mid2,
    ]);
    bot('SendMessage', [
        'chat_id' => $cid2,
        'text' => "<b>Kanalingiz userini yuboring:</b>",
        'parse_mode' => 'html',
        'reply_markup' => $boshqarish,
    ]);
    file_put_contents("step/$cid2.step", 'kanal');
    exit();
}

// Kanal manzilini tekshirish va ulash
if ($step == "kanal" and $cid == $admin) {
    if (stripos($text, "@") !== false) {
        $get = bot('getChat', [
            'chat_id' => $text
        ]);
        $types = $get->result->type;
        $ch_name = $get->result->title;
        $ch_user = $get->result->username;
        if (getAdmin($ch_user) == true) {
            file_put_contents("tizim/promo.txt", "@$ch_user");
            bot('SendMessage', [
                'chat_id' => $admin,
                'text' => "<b>Muvaffaqiyatli o'zgartirildi!</b>",
                'parse_mode' => 'html',
                'reply_markup' => $asosiy,
            ]);
            unlink("step/$cid.step");
            exit();
        } else {
            bot('SendMessage', [
                'chat_id' => $cid,
                'text' => "<b>Bot ushbu kanalda admin emas yoki noto'g'ri kanal manzili yuborildi!</b>",
                'parse_mode' => 'html',
            ]);
            exit();
        }
    } else {
        bot('SendMessage', [
            'chat_id' => $cid,
            'text' => "⚠️ <b>Kanal manzili kiritishda xatolik!</b>

Qayta urinib ko'ring:",
            'parse_mode' => 'html',
        ]);
        exit();
    }
}

// Promokod statistikasi
if ($data == "promo_stats") {
    $promo_count = file_get_contents("tizim/promo_count.txt");
    if ($promo_count == null) {
        $promo_count = 0;
    }
    bot('editMessageText', [
        'chat_id' => $cid2,
        'message_id' => $mid2,
        'text' => "<b>📊 Promokod statistikasi:</b>

🎫 <i>Ishlatilgan promokodlar:</i> $promo_count ta
💵 <i>Jami berilgan pul:</i> " . ($promo_count * $money) . " $valyuta",
        'parse_mode' => 'html',
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [['text' => "◀️ Orqaga", 'callback_data' => "boshqarish"]]
            ]
        ])
    ]);
}

// Promokod ro'yxatini ko'rish
if ($data == "promo_list") {
    $promo_list = file_get_contents("tizim/promo_list.txt");
    if ($promo_list == null) {
        $promo_list = "Promokodlar ro'yxati bo'sh";
    }
    bot('editMessageText', [
        'chat_id' => $cid2,
        'message_id' => $mid2,
        'text' => "<b>📋 Promokodlar ro'yxati:</b>

$promo_list",
        'parse_mode' => 'html',
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [['text' => "◀️ Orqaga", 'callback_data' => "boshqarish"]]
            ]
        ])
    ]);
}

// Promokodni o'chirish
if ($data == "promo_delete") {
    unlink("step/kod.txt");
    unlink("step/money.txt");
    unlink("step/mid.txt");
    bot('editMessageText', [
        'chat_id' => $cid2,
        'message_id' => $mid2,
        'text' => "<b>✅ Promokod muvaffaqiyatli o'chirildi!</b>",
        'parse_mode' => 'html',
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [['text' => "◀️ Orqaga", 'callback_data' => "boshqarish"]]
            ]
        ])
    ]);
}

// Promokod holatini tekshirish
function checkPromoStatus($promo_code) {
    $kod = file_get_contents("step/kod.txt");
    if ($promo_code == $kod) {
        return true;
    } else {
        return false;
    }
}

// Promokod qiymatini olish
function getPromoValue($promo_code) {
    if (checkPromoStatus($promo_code)) {
        return file_get_contents("step/money.txt");
    } else {
        return 0;
    }
}

// Promokodni ishlatish
function usePromo($user_id, $promo_code) {
    if (checkPromoStatus($promo_code)) {
        $money = getPromoValue($promo_code);
        $current_balance = file_get_contents("pul/$user_id.txt");
        $new_balance = $current_balance + $money;
        file_put_contents("pul/$user_id.txt", $new_balance);
        
        // Promokodni o'chirish
        unlink("step/kod.txt");
        unlink("step/money.txt");
        unlink("step/mid.txt");
        
        return $money;
    } else {
        return false;
    }
}

?> 