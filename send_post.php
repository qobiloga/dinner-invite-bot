<?php
// ================================================================
// Tugmali post yuborish (rasm + matn + Mini App ochuvchi tugma).
//
// Ishga tushirish:
//   php send_post.php @kanal_username         (yoki chat_id: -100...)
//
// DIQQAT: Tugma Mini App'ni ochishi uchun @BotFather'da
//   Bot Settings -> Configure Mini App -> URL: https://studyfy.uz/offerbot/app/
//   short name: app   bo'lib sozlangan bo'lishi kerak.
//   Shundan keyin https://t.me/surkhanoffbot/app sahifani ochadi.
// ================================================================
require __DIR__ . '/config.php';

$chat = $argv[1] ?? '';
if ($chat === '') {
    fwrite(STDERR, "Foydalanish: php send_post.php <@kanal | chat_id>\n");
    exit(1);
}

// --- Post matni ---
$caption =
    "💌 *Will you be my Valentine?*\n\n" .
    "Sevimli insoningizga chiroyli taklif yuboring — pastdagi tugmani bosing 👇";

// --- Rasm (ixtiyoriy). Bo'sh qoldirsangiz, faqat matn yuboriladi. ---
$photo = ""; // masalan: "https://studyfy.uz/offerbot/app/preview.jpg"

// --- Tugma: Mini App direct-link (kanalda ishlaydigan yagona usul) ---
$keyboard = json_encode([
    'inline_keyboard' => [[
        ['text' => '💘 Ilovani ochish', 'url' => MINIAPP_URL],
    ]],
]);

if ($photo !== '') {
    $res = bot('sendPhoto', [
        'chat_id'      => $chat,
        'photo'        => $photo,
        'caption'      => $caption,
        'parse_mode'   => 'Markdown',
        'reply_markup' => $keyboard,
    ]);
} else {
    $res = bot('sendMessage', [
        'chat_id'      => $chat,
        'text'         => $caption,
        'parse_mode'   => 'Markdown',
        'reply_markup' => $keyboard,
    ]);
}

echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
