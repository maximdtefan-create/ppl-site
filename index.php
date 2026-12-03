<?php
// language: PHP, file: index.php, target: PHP 7.4+/8.x
// Detects language from IP, logs the visit, then renders Steps/index.php through the translator.
require_once __DIR__ . '/language.php';
require_once __DIR__ . '/log.php';

$target = __DIR__ . '/Steps/index.php';
if (!is_file($target)) {
    http_response_code(404);
    exit('Steps/index.php is missing.');
}

$baseHref = site_base_href();

// Keep downstream scripts seeing the same script path they had before the redirect.
$scriptDir = rtrim(dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
$stepsScript = ($scriptDir === '' ? '/' : $scriptDir . '/') . 'Steps/index.php';
$_SERVER['PHP_SELF'] = $stepsScript;
$_SERVER['SCRIPT_NAME'] = $stepsScript;

ob_start(static function (string $html) use ($baseHref): string {
    if (!site_output_is_html()) {
        return $html;
    }

    $html = site_inject_base_href($html, $baseHref);
    return site_translate_html($html, SITE_LANG);
});

include $target;
