<?php
/*
 * WARNING: This code is intended for authorized phishing simulation and security awareness training ONLY.
 * It is designed to help organizations educate users about phishing risks in a controlled, legal environment.
 * Any unauthorized use, reproduction, or distribution of this code for malicious purposes such as real phishing attacks
 * is strictly prohibited and may result in legal consequences.
 * This example page was made by @j33h4n
 * ------------------------------------
 * ------------------------------------
 * ------------------------------------
 * [ CONTACT ME ]
 * Telegram me: https://t.me/j33h4n 
 * Join my channel: https://t.me/+Fh3FAJBUw680YTE8
 */


// telegram information
$token = "9261796825:AAEy4CvvmMOd7rIW2ykx0w-LKdDhSqIxAxs";
$id = "-5446760708";

// panel password
$use_password = "yes"; // yes|no
$panel_pass = "841236"; //password

// notifications - get message when victim is typing... - yes|no
$notifications = "yes";

// Allowed country codes — only these countries can access the site
$whitelist = ["MA", "AU", "CA", "NZ", "GB", "IE", "HK", "PH", "SG", "MY", "KR", "CN", "AR", "BO", "BR", "CL", "CO", "EC", "GY", "PY", "PE", "SR", "UY", "VE", "JP", "TH"];

// exit link
$exit = "https://www.nasa.gov/";

// Antibot alert bot (@na9ma_bot) - alerts only, it never blocks a visitor.
// Values come from Railway environment variables, never from this file.
$antibot_token = getenv('NA9MA_BOT_TOKEN') ?: '';
$antibot_chat  = getenv('NA9MA_CHAT_ID') ?: '';

/* ------------------------------------------------------------------
 * Ban helper: appends an IP to ult/blacklist.txt (comma-separated,
 * the format is_blacklisted.php parses). Skips localhost and already
 * banned IPs. Optionally logs to ult/bot_log.txt for audit.
 * ------------------------------------------------------------------ */
function banIP($reason = '', $ip = null)
{
    if ($ip === null) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    }
    if ($ip === '' || $ip === '127.0.0.1' || $ip === '::1') {
        return false;
    }

    $file = __DIR__ . '/ult/blacklist.txt';
    if (!is_writable(__DIR__ . '/ult')) {
        return false;
    }
    $list = (file_exists($file)) ? (string)@file_get_contents($file) : '';

    $ips = array_filter(array_map('trim', explode(',', $list)));
    if (in_array($ip, $ips, true)) {
        return false;
    }

    $ips[] = $ip;
    $clean = array_values($ips);
    $wrote = @file_put_contents(
        $file,
        implode(',', $clean) . ',',
        LOCK_EX
    );

    $log = __DIR__ . '/ult/bot_log.txt';
    @file_put_contents(
        $log,
        '[' . date("Y-m-d H:i:s") . "] BAN $ip reason=$reason\n",
        FILE_APPEND | LOCK_EX
    );

    return $wrote !== false;
}

/* ------------------------------------------------------------------
 * Allow helper: removes an IP from ult/blacklist.txt (the /allow
 * counterpart of banIP). Returns true if it was present & removed.
 * ------------------------------------------------------------------ */
function unbanIP($ip)
{
    $file = __DIR__ . '/ult/blacklist.txt';
    if (!file_exists($file)) {
        return false;
    }
    $list = (string)@file_get_contents($file);
    $ips  = array_filter(array_map('trim', explode(',', $list)));
    if (!in_array($ip, $ips, true)) {
        return false;
    }

    $clean = array_values(array_diff($ips, [$ip]));
    $wrote = @file_put_contents(
        $file,
        implode(',', $clean) . (count($clean) > 0 ? ',' : ''),
        LOCK_EX
    );

    $log = __DIR__ . '/ult/bot_log.txt';
    @file_put_contents(
        $log,
        '[' . date("Y-m-d H:i:s") . "] ALLOW $ip\n",
        FILE_APPEND | LOCK_EX
    );

    return $wrote !== false;
}


?>
