<?php
// ================================================================
// OfferBot - Configuration EXAMPLE
//
// Setup / O'rnatish:
//   cp config.example.php config.php
// then fill in the values below / keyin quyidagilarni to'ldiring.
//
// config.php is git-ignored, so your token is NOT pushed to GitHub.
// config.php .gitignore da — token GitHub'ga yuklanmaydi.
// ================================================================

// --- Bot token (from @BotFather) ---
$token = "YOUR_TELEGRAM_BOT_TOKEN_HERE";
if (!defined('API_KEY'))     define('API_KEY', $token);

// --- Public base URL where this folder is served ---
// Papka joylashgan public manzil (oxirida / qo'ymang):
if (!defined('BASE_URL'))    define('BASE_URL',    "https://yourdomain.com/offerbot");
if (!defined('BOT_URL'))     define('BOT_URL',     BASE_URL . "/bot");   // webhook
if (!defined('WEBAPP_URL'))  define('WEBAPP_URL',  BASE_URL . "/app");   // Mini App (web)

// --- Direct-link Mini App created in @BotFather via /newapp ---
// BotFather /newapp orqali yaratilgan direct-link Mini App:
if (!defined('MINIAPP_URL')) define('MINIAPP_URL', "https://t.me/YOUR_BOT_USERNAME/YourAppShortName");

// --- Owner Telegram ID (get it from @userinfobot) ---
//  - /start replies ONLY to this ID
//  - the WebApp result is sent to this ID
// Egasining Telegram ID (@userinfobot dan oling):
$owner_id = "YOUR_TELEGRAM_ID";
$admin = $owner_id;

date_default_timezone_set("Asia/Tashkent");

if (!function_exists('bot')) {
    function bot($method, $datas = []) {
        $url = "https://api.telegram.org/bot" . API_KEY . "/" . $method;
        $ch  = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $datas);
        $res = curl_exec($ch);
        if (curl_error($ch)) {
            error_log("bot() curl error: " . curl_error($ch));
            curl_close($ch);
            return null;
        }
        curl_close($ch);
        return json_decode($res);
    }
}
