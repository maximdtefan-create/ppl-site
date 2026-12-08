<?php
// Single consolidated poll endpoint — replaces 3 separate getData + get_statu calls
require 'panel.class.php';
$pnl = new Panel();

if (isset($_POST['ip'])) {
    $ip = trim($_POST['ip']);

    $time   = $pnl->getStatu($ip);
    $online = ($time >= time() - 5);
    $step   = $pnl->getCp($ip);
    $device = $pnl->getDevice($ip);

    header('Content-Type: application/json');
    echo json_encode([
        'online' => $online,
        'step'   => htmlspecialchars($step ?? ''),
        'device' => htmlspecialchars($device ?? ''),
    ]);
}
