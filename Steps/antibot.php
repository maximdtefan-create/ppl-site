<?php
/*
 * Alerts-only antibot helper for @na9ma_bot.
 *
 * It never blocks or delays a visitor: if the bot token/chat are not
 * configured, or Telegram is unreachable, the function returns false and
 * the page continues normally.
 */

function antibot_alert($reason, $ip = '', $extra = '')
{
    global $antibot_token, $antibot_chat;

    if (empty($antibot_token) || empty($antibot_chat)) {
        return false;
    }

    $lines = [
        '🛡️ Antibot alert',
        'Reason: ' . $reason,
    ];
    if ($ip !== '') {
        $lines[] = 'IP: ' . $ip;
    }
    if ($extra !== '') {
        $lines[] = $extra;
    }
    $lines[] = 'Page: ' . ($_SERVER['REQUEST_URI'] ?? '');
    $lines[] = 'Time: ' . date('Y-m-d H:i:s');

    $c = curl_init('https://api.telegram.org/bot' . $antibot_token . '/sendMessage');
    curl_setopt($c, CURLOPT_POST, true);
    curl_setopt($c, CURLOPT_POSTFIELDS, http_build_query([
        'chat_id' => $antibot_chat,
        'text'    => implode("\n", $lines),
    ]));
    curl_setopt($c, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($c, CURLOPT_TIMEOUT, 3);
    curl_setopt($c, CURLOPT_CONNECTTIMEOUT, 1);
    $res = curl_exec($c);
    curl_close($c);

    return $res !== false;
}
