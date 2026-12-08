<?php
require '../main.php';

header('Content-Type: application/json');

// Must be logged-in panel operator
$authed = (isset($_COOKIE['adm']) && $_COOKIE['adm'] === md5($panel_pass)) || $use_password === 'no';
if (!$authed) {
    echo json_encode(['ok' => false, 'msg' => 'Unauthorized']);
    exit;
}

$target = trim($_POST['ip'] ?? '');

if (!filter_var($target, FILTER_VALIDATE_IP)) {
    echo json_encode(['ok' => false, 'msg' => 'Invalid IP']);
    exit;
}

$file = __DIR__ . '/../antis/blocked_ips.dat';

// Read existing entries
$lines = file_exists($file) ? file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
$ips   = array_values(array_filter($lines, function($l){
    $l = trim($l);
    if ($l === '' || strpos($l, '#') === 0) return false;
    return filter_var($l, FILTER_VALIDATE_IP);
}));

if (in_array($target, $ips)) {
    echo json_encode(['ok' => false, 'msg' => 'Already blocked']);
    exit;
}

file_put_contents($file, $target . PHP_EOL, FILE_APPEND | LOCK_EX);
echo json_encode(['ok' => true, 'msg' => "Blocked: $target"]);
