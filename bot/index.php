<?php
// ================================================================
// OfferBot - Webhook handler  (manzil: https://studyfy.uz/offerbot/bot)
//  - /start FAQAT egasiga (Qobil) javob beradi
//  - WebApp esa hammaga ochiq (link orqali)
// ================================================================
require __DIR__ . '/../config.php';

$update = json_decode(file_get_contents('php://input'));
if (!$update || !isset($update->message)) { http_response_code(200); exit; }

$msg     = $update->message;
$chat    = $msg->chat->id;
$from_id = $msg->from->id ?? 0;
$text    = $msg->text ?? '';
$name    = $msg->from->first_name ?? "Do'st";

global $owner_id;

// --- owner_id hali sozlanmagan bo'lsa: yuboruvchiga ID sini ko'rsatamiz ---
if (empty($owner_id)) {
    bot('sendMessage', [
        'chat_id'    => $chat,
        'text'       => "⚠️ Bot hali sozlanmagan.\n\nSizning Telegram ID: `{$from_id}`\n\nShu ID ni `config.php` dagi `\$owner_id` ga qo'ying.",
        'parse_mode' => 'Markdown',
    ]);
    http_response_code(200);
    exit;
}

// --- FAQAT egasiga javob; boshqalar bossa bot jim turadi ---
if ((string)$from_id !== (string)$owner_id) {
    http_response_code(200);
    exit;
}

$BTN_MAKE = "📮 Taklif post tayyorlash";

if (strpos($text, '/start') === 0) {
    bot('sendMessage', [
        'chat_id'      => $chat,
        'text'         => "Assalomu alaykum, *{$name}*! 💌\n\nTaklif postini tayyorlash uchun pastdagi tugmani bosing.",
        'parse_mode'   => 'Markdown',
        'reply_markup' => json_encode([
            'keyboard'        => [[ ['text' => $BTN_MAKE] ]],
            'resize_keyboard' => true,
        ]),
    ]);
}
// Reply tugma bosilganda: web OCHILMAYDI — tayyor taklif-post beriladi
elseif ($text === $BTN_MAKE) {
    bot('sendMessage', [
        'chat_id'      => $chat,
        'text'         => "💌 *Taklifnoma*",
        'parse_mode'   => 'Markdown',
        'reply_markup' => json_encode([
            'inline_keyboard' => [[
                ['text' => '💘 Taklifni ochish', 'url' => MINIAPP_URL],
            ]],
        ]),
    ]);
    // Qanday ulashishni eslatma
    bot('sendMessage', [
        'chat_id'    => $chat,
        'text'       => "☝️ Yuqoridagi postni istagan kishingizga yuboring yoki kanalga qo'ying.\nUlar tugmani bosib \"Yes\" desa — natija shu yerga keladi.",
    ]);
}

http_response_code(200);
