<?php
// ================================================================
// WebApp natijasini egaga (Qobil) yuborish.
// app/index.html "Yes" bosilganda bu yerga POST qiladi.
// ================================================================
require __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

global $owner_id;
if (empty($owner_id)) {
    echo json_encode(['ok' => false, 'error' => 'owner_id not set']);
    exit;
}

$answer   = $_POST['answer']   ?? 'yes';
$initData = $_POST['initData'] ?? '';
$wrongCnt = (int)($_POST['wrong_count'] ?? $_POST['no_count'] ?? 0);
$time     = trim($_POST['time'] ?? '');
$food     = trim($_POST['food'] ?? '');

// --- Ism: avval Telegram initData, bo'lmasa yuborilgan nom ---
$who = trim($_POST['name'] ?? '') ?: "Kimdir";
if ($initData !== '') {
    parse_str($initData, $arr);
    $hash = $arr['hash'] ?? '';
    unset($arr['hash']);
    ksort($arr);
    $pairs = [];
    foreach ($arr as $k => $v) { $pairs[] = "$k=$v"; }
    $dcs        = implode("\n", $pairs);
    $secret_key = hash_hmac('sha256', API_KEY, 'WebAppData', true);
    $calc       = hash_hmac('sha256', $dcs, $secret_key);

    if (hash_equals($calc, $hash) && !empty($arr['user'])) {
        $u    = json_decode($arr['user'], true);
        $name = trim(($u['first_name'] ?? '') . ' ' . ($u['last_name'] ?? ''));
        $uname = !empty($u['username']) ? " (@{$u['username']})" : '';
        $who  = ($name ?: 'Foydalanuvchi') . $uname;
    }
}

$whoEsc  = htmlspecialchars($who,  ENT_QUOTES, 'UTF-8');
$timeEsc = htmlspecialchars($time, ENT_QUOTES, 'UTF-8');
$foodEsc = htmlspecialchars($food, ENT_QUOTES, 'UTF-8');

// Hidden (spoiler) line: how many times the wrong buttons were tapped
$dim = $wrongCnt > 0
    ? "\n\n<tg-spoiler>tried the wrong buttons {$wrongCnt} times 😏</tg-spoiler>"
    : "\n\n<tg-spoiler>picked everything perfectly 🥰</tg-spoiler>";

$lines = [];
$lines[] = "💘 <b>{$whoEsc}</b> said <b>YES</b> to dinner! 🎉";
$lines[] = "";
if ($timeEsc !== '') $lines[] = "🕖 Time: <b>{$timeEsc}</b>";
if ($foodEsc !== '') $lines[] = "🍽 Dish: <b>{$foodEsc}</b>";

$textOut = implode("\n", $lines) . $dim;

$res = bot('sendMessage', [
    'chat_id'    => $owner_id,
    'text'       => $textOut,
    'parse_mode' => 'HTML',
]);

echo json_encode(['ok' => (bool)($res->ok ?? false)]);
