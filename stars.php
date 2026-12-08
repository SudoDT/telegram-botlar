<?php

/**
 * Telegram API'ga so'rov yuborish uchun yordamchi funksiya
 */
function sendTelegramRequest(string $method, array $parameters = []): array
{
    $token = getenv('BOT_TOKEN') ?: (defined('BOT_TOKEN') ? BOT_TOKEN : '');
    $apiUrl = "https://api.telegram.org/bot{$token}/";

    $ch = curl_init($apiUrl . $method);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($parameters));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $result = curl_exec($ch);
    curl_close($ch);
    
    return json_decode($result, true) ?? [];
}

// Telegram'dan kelayotgan JSON ma'lumotni qabul qilish (Webhook)
$content = file_get_contents('php://input');
$update = json_decode($content, true);

if (!$update) {
    exit;
}

// 1. /start buyrug'ini ushlash va Invoys yuborish
if (isset($update['message']['text']) && $update['message']['text'] === '/start') {
    $chatId = $update['message']['chat']['id'];

    sendTelegramRequest('sendInvoice', [
        'chat_id' => $chatId,
        'title' => '🌟 Maxsus Tarif (1 Kun)',
        'description' => "24 soat davomida botning barcha maxsus imkoniyatlaridan cheksiz foydalanish.",
        'payload' => '10star_daily_subscription',
        'currency' => 'XTR',
        'prices' => [
            [
                'label' => 'XTR',
                'amount' => 10
            ]
        ]
    ]);
}

// 2. PreCheckoutQuery - To'lov oldidan tasdiqlash
if (isset($update['pre_checkout_query'])) {
    $preCheckoutQueryId = $update['pre_checkout_query']['id'];

    sendTelegramRequest('answerPreCheckoutQuery', [
        'pre_checkout_query_id' => $preCheckoutQueryId,
        'ok' => true
    ]);
}

// 3. SuccessfulPayment - Muvaffaqiyatli to'lovdan so'ng
if (isset($update['message']['successful_payment'])) {
    $chatId = $update['message']['chat']['id'];
    $payment = $update['message']['successful_payment'];
    
    $currency = $payment['currency'] ?? '';
    $amount = $payment['total_amount'] ?? 0;

    if ($currency === 'XTR' && $amount >= 1 && $amount <= 2500) {
        $messageText = "🎉 <b>To'lov muvaffaqiyatli amalga oshirildi!</b>\n\n"
                     . "Sizga 24 soat muddatga <b>Maxsus tarif</b> faollashtirildi. Barcha imkoniyatlardan bemalol foydalanishingiz mumkin.\n\n"
                     . "Xaridingiz uchun tashakkur! 🚀";

        sendTelegramRequest('sendMessage', [
            'chat_id' => $chatId,
            'text' => $messageText,
            'parse_mode' => 'HTML'
        ]);
    } else {
        $errorText = "⚠️ <b>To'lovni tasdiqlashda xatolik yuz berdi.</b>\n\n"
                   . "To'lov parametrlari mos kelmadi. Iltimos, qaytadan urinib ko'ring yoki qo'llab-quvvatlash xizmati bilan bog'laning.";

        sendTelegramRequest('sendMessage', [
            'chat_id' => $chatId,
            'text' => $errorText,
            'parse_mode' => 'HTML'
        ]);
    }
}