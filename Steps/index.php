<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'config.php';
require 'antibot.php';

// Get IP address (keep this for logging)
if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
    $ip = $_SERVER['HTTP_CLIENT_IP'];
} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $ipList = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
    $ip = trim($ipList[0]);
} else {
    $ip = $_SERVER['REMOTE_ADDR'];
}

if ($ip === "::1") {
    $ip = "127.0.0.1";
}

// Fetch country info and enforce whitelist
$countryCode = '';
$ipInfo = @file_get_contents("https://ipwho.is/{$ip}");
if ($ipInfo) {
    $data = json_decode($ipInfo, true);
    if ($data['success'] ?? false) {
        $countryCode = strtoupper($data['country_code'] ?? '');
        $country = $data['country'] ?? 'Unknown';
        $city = $data['city'] ?? 'Unknown';
    } else {
        $country = 'Unknown';
        $city = 'Unknown';
    }
    $logEntry = date("Y-m-d H:i:s") . " | IP: {$ip} | Country: {$country} | City: {$city}\n";
    @file_put_contents('log.txt', $logEntry, FILE_APPEND | LOCK_EX);
}

// Block explicitly blocked countries
if (!empty($countryCode) && !empty($blocked_countries) && in_array($countryCode, $blocked_countries)) {
    antibot_alert('country blocked', $ip, 'Country: ' . $countryCode);
    header("location: " . $exit);
    exit;
}

// Block visitors not in the whitelist (when a whitelist is configured)
if (!empty($whitelist) && !empty($countryCode) && !in_array($countryCode, $whitelist)) {
    antibot_alert('country not allowed', $ip, 'Country: ' . $countryCode);
    header("location: " . $exit);
    exit;
}

$_SESSION['unlock'] = 'ok';
session_write_close();
$_base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
header("location: $_base/auth/cc.php?unlock=1");
exit;
?>