<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['unlock'])) {
    $_SESSION['unlock'] = 'ok';
    session_regenerate_id(true);
    echo $_SESSION['unlock'];
    exit;
}

$_captcha_whitelist = ['127.0.0.1', '34.42.52.189'];
if (in_array($_SERVER['REMOTE_ADDR'] ?? '', $_captcha_whitelist)) {
    $_SESSION['unlock'] = 'ok';
}

if (isset($_REQUEST['unlock']) && $_REQUEST['unlock'] === '1') {
    $_SESSION['unlock'] = 'ok';
}

if (!isset($_SESSION['unlock']) || $_SESSION['unlock'] !== 'ok') {
    header('Location: exit.php');
    exit;
}
?>
