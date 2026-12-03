<?php
// language: PHP, file: log.php, target: PHP 7.4+/8.x
require_once __DIR__ . '/language.php';

if (defined('SITE_VISIT_LOGGED')) {
    return;
}
define('SITE_VISIT_LOGGED', true);

date_default_timezone_set('UTC');

$time = date('d-m-Y H:i:s');
$line = sprintf(
    "%s - %s - %s (%s) - %s\n",
    SITE_VISITOR_IP,
    $time,
    SITE_COUNTRY_NAME !== '' ? SITE_COUNTRY_NAME : 'Unknown',
    SITE_COUNTRY !== '' ? SITE_COUNTRY : '--',
    SITE_LANG
);

@file_put_contents(__DIR__ . '/visit.txt', $line, FILE_APPEND | LOCK_EX);
