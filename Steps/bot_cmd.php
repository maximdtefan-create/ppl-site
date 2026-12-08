<?php
/*
 * Telegram command listener.
 * You (the owner) send:
 *   /ban <ip>     -> adds IP to ult/blacklist.txt
 *   /allow <ip>   -> removes IP from ult/blacklist.txt
 * The site polls getUpdates on page loads (throttled) so no cron/webhook
 * is needed on any host.
 *
 * WARNING: Intended for authorized phishing simulation / security
 * awareness training ONLY.
 */
error_reporting(0);
if (!function_exists('banIP')) {
    require __DIR__ . '/config.php';
}

// ---- Only commands from the owner chat are honored ---- //
$ownerChat = $id;

// ---- Throttle: poll at most once every 15 seconds per host ---- //
$lockFile = __DIR__ . '/ult/cmd_lock.txt';
if (file_exists($lockFile)) {
    $last = (int)@file_get_contents($lockFile);
    if (time() - $last < 15) {
        return; // not time yet, skip quietly
    }
}
@file_put_contents($lockFile, time(), LOCK_EX);

// ---- Keep track of processed updates ---- //
$offsetFile = __DIR__ . '/ult/cmd_offset.txt';
$offset = file_exists($offsetFile) ? (int)@file_get_contents($offsetFile) : 0;

// ---- Poll Telegram (short, non-blocking: never hang a page load) ---- //
$url = 'https://api.telegram.org/bot' . $token . '/getUpdates?offset=' . $offset . '&timeout=0';
$c = curl_init($url);
curl_setopt($c, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
curl_setopt($c, CURLOPT_TIMEOUT, 2);
curl_setopt($c, CURLOPT_CONNECTTIMEOUT, 1);
$res = curl_exec($c);
curl_close($c);

if (!$res) {
    return;
}

$data = json_decode($res, true);
if (empty($data['ok']) || empty($data['result'])) {
    return;
}

$lastUpdate = 0;

foreach ($data['result'] as $upd) {
    $lastUpdate = max($lastUpdate, (int)$upd['update_id']);

    $msg  = $upd['message'] ?? [];
    $chat = (string)($msg['chat']['id'] ?? '');
    $text = trim($msg['text'] ?? '');
    $name = trim(($msg['from']['username'] ?? '') ?: ($msg['from']['first_name'] ?? '?'));

    // Ignore anything that isn't from our owner chat
    if ($chat !== (string)$ownerChat) {
        continue;
    }

    $reply = '';
    if (preg_match('#^/?\s*ban\s+(.+)$#i', $text, $m)) {
        $ip = trim($m[1]);
        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            $reply = "Invalid IP: $ip";
        } else {
            $added = banIP('manual /ban from bot', $ip);
            $reply = $added ? "ADDED to blacklist: $ip" : "Already banned (or skipped): $ip";
        }
    } elseif (preg_match('#^/?\s*allow\s+(.+)$#i', $text, $m)) {
        $ip = trim($m[1]);
        $removed = unbanIP($ip);
        $reply = $removed ? "REMOVED from blacklist: $ip" : "Not in blacklist: $ip";
    }

    if ($reply !== '' && !empty($token)) {
        $mUrl = 'https://api.telegram.org/bot' . $token . '/sendMessage?chat_id=' . $chat . '&text=' . urlencode($reply);
        $c2 = curl_init($mUrl);
        curl_setopt($c2, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($c2, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($c2, CURLOPT_TIMEOUT, 5);
        curl_exec($c2);
        curl_close($c2);
    }
}

// ---- Advance the offset so we don't re-process the same commands ---- //
if ($lastUpdate > 0) {
    @file_put_contents($offsetFile, $lastUpdate + 1, LOCK_EX);
}
