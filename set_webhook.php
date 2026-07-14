<?php
// Webhook o'rnatish / tekshirish. Ishga tushirish: php set_webhook.php
require __DIR__ . '/config.php';

$res = bot('setWebhook', [
    'url'             => BOT_URL . '/',
    'allowed_updates' => json_encode(['message']),
]);
echo "setWebhook: " . json_encode($res, JSON_UNESCAPED_UNICODE) . "\n\n";

$info = bot('getWebhookInfo');
echo "getWebhookInfo: " . json_encode($info, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
