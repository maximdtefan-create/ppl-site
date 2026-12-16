<?php
/**
 * language: PHP, file: language.php, target: PHP 7.4+/8.x
 * IP-based language detection, persistence, string translation, HTML rewriting.
 */

require_once __DIR__ . '/translations.php';

function site_default_language(): string
{
    return 'en';
}

function site_supported_languages(): array
{
    require_once __DIR__ . '/language_packs.php';

    return [
        'en' => 'English',
        'fr' => 'Français',
        'es' => 'Español',
        'de' => 'Deutsch',
        'pl' => 'Polski',
        'ro' => 'Română',
        'it' => 'Italiano',
        'pt' => 'Português',
    ] + site_extra_languages();
}

function site_language_aliases(): array
{
    require_once __DIR__ . '/language_packs.php';

    return [
        'english' => 'en',
        'en-us' => 'en',
        'en_gb' => 'en',
        'french' => 'fr',
        'fr-fr' => 'fr',
        'spanish' => 'es',
        'spanich' => 'es',
        'es-es' => 'es',
        'german' => 'de',
        'deutsch' => 'de',
        'deutsh' => 'de',
        'de-de' => 'de',
        'de_at' => 'de',
        'polish' => 'pl',
        'pl-pl' => 'pl',
        'romanian' => 'ro',
        'ro-ro' => 'ro',
        'italian' => 'it',
        'it-it' => 'it',
        'portuguese' => 'pt',
        'portuguesse' => 'pt',
        'pt-pt' => 'pt',
        'pt-br' => 'pt',
    ] + site_language_name_aliases();
}

function site_normalize_lang($value): string
{
    $value = strtolower(trim((string)$value));
    if ($value === '') {
        return '';
    }

    $value = str_replace('_', '-', $value);
    $aliases = site_language_aliases();
    if (isset($aliases[$value])) {
        return $aliases[$value];
    }

    $supported = site_supported_languages();
    if (isset($supported[$value])) {
        return $value;
    }

    $base = explode('-', $value)[0];
    return isset($supported[$base]) ? $base : '';
}

function site_start_session(): void
{
    if (session_status() !== PHP_SESSION_NONE || headers_sent()) {
        return;
    }
    @session_start();
}

function site_visitor_ip(): string
{
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '');

    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        foreach (explode(',', (string)$_SERVER['HTTP_X_FORWARDED_FOR']) as $candidate) {
            $candidate = trim($candidate);
            if (filter_var($candidate, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return $candidate;
            }
        }
    }

    return $ip;
}

function site_visitor_geo(): array
{
    static $geo = null;
    if ($geo !== null) {
        return $geo;
    }

    if (isset($_SESSION['site_geo']) && is_array($_SESSION['site_geo'])) {
        $cached = $_SESSION['site_geo'];
        if (($cached['ts'] ?? 0) > time() - 86400) {
            $geo = [
                'ip' => (string)($cached['ip'] ?? ''),
                'country_code' => strtoupper((string)($cached['country_code'] ?? '')),
                'country_name' => (string)($cached['country_name'] ?? ''),
            ];
            return $geo;
        }
    }

    $ip = site_visitor_ip();
    $geo = ['ip' => $ip, 'country_code' => '', 'country_name' => ''];

    if ($ip === '' || !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
        return $geo;
    }

    $ctx = stream_context_create([
        'http' => [
            'timeout' => 3,
            'header' => "User-Agent: site-language-detector/1.0\r\nAccept: application/json\r\n",
        ],
    ]);

    $url = 'https://ipwho.is/' . rawurlencode($ip);
    $raw = @file_get_contents($url, false, $ctx);
    if ($raw === false || $raw === '') {
        return $geo;
    }

    $data = json_decode($raw, true);
    if (!is_array($data) || empty($data['success'])) {
        return $geo;
    }

    $geo['country_code'] = strtoupper((string)($data['country_code'] ?? ''));
    $geo['country_name'] = (string)($data['country'] ?? '');

    if ($geo['country_code'] !== '' || $geo['country_name'] !== '') {
        $_SESSION['site_geo'] = $geo + ['ts' => time()];
    }

    return $geo;
}

function site_spanish_country_codes(): array
{
    return [
        'ES', 'MX', 'GT', 'SV', 'HN', 'NI', 'CR', 'PA', 'CU', 'DO', 'PR',
        'VE', 'CO', 'EC', 'PE', 'BO', 'PY', 'CL', 'AR', 'UY', 'GQ',
    ];
}

function site_french_country_codes(): array
{
    return [
        'FR', 'MC', 'BE', 'CH', 'LU', 'CA', 'HT', 'SN', 'ML', 'BF',
        'NE', 'GN', 'CI', 'CM', 'TD', 'CF', 'CG', 'CD', 'GA', 'MG',
        'KM', 'DJ', 'BI', 'BJ', 'TG', 'SC', 'MU', 'VU', 'RW',
        'NC', 'PF', 'PM', 'RE', 'YT', 'GP', 'MQ', 'GF', 'WF', 'BL', 'MF',
    ];
}

function site_german_country_codes(): array
{
    return ['DE', 'AT', 'CH', 'LI', 'LU', 'BE'];
}

function site_italian_country_codes(): array
{
    return ['IT', 'SM', 'VA', 'CH'];
}

function site_multilingual_country_candidates(string $code): array
{
    $map = [
        'CA' => ['en', 'fr'],
        'BE' => ['fr', 'de'],
        'CH' => ['de', 'fr', 'it'],
        'LU' => ['de', 'fr'],
        'CM' => ['en', 'fr'],
        'RW' => ['en', 'fr'],
        'SC' => ['en', 'fr'],
        'MU' => ['en', 'fr'],
        'VU' => ['en', 'fr'],
    ];

    return $map[strtoupper(trim($code))] ?? [];
}

function site_country_language(string $code, string $name): string
{
    require_once __DIR__ . '/language_packs.php';

    $code = strtoupper(trim($code));

    $candidates = site_multilingual_country_candidates($code);
    if ($candidates !== []) {
        return $candidates[0];
    }

    $extra = site_extra_country_languages();
    if (isset($extra[$code])) {
        return $extra[$code];
    }

    $byCode = array_fill_keys(site_spanish_country_codes(), 'es');
    $byCode += array_fill_keys(site_german_country_codes(), 'de');
    $byCode += array_fill_keys(site_french_country_codes(), 'fr');
    $byCode += array_fill_keys(site_italian_country_codes(), 'it');
    $byCode += [
        'PL' => 'pl',
        'RO' => 'ro', 'MD' => 'ro',
        'PT' => 'pt', 'BR' => 'pt', 'AO' => 'pt', 'MZ' => 'pt', 'CV' => 'pt',
        'GW' => 'pt', 'ST' => 'pt', 'TL' => 'pt',
    ];

    if (isset($byCode[$code])) {
        return $byCode[$code];
    }

    $name = trim($name);
    $name = function_exists('mb_strtolower') ? mb_strtolower($name, 'UTF-8') : strtolower($name);
    $byName = [
        'germany' => 'de', 'deutschland' => 'de', 'allemagne' => 'de', 'alemania' => 'de',
        'france' => 'fr', 'spain' => 'es', 'espana' => 'es', 'espania' => 'es',
        'mexico' => 'es', 'guatemala' => 'es', 'el salvador' => 'es', 'honduras' => 'es',
        'nicaragua' => 'es', 'costa rica' => 'es', 'panama' => 'es', 'cuba' => 'es',
        'dominican republic' => 'es', 'republica dominicana' => 'es', 'puerto rico' => 'es',
        'venezuela' => 'es', 'colombia' => 'es', 'ecuador' => 'es', 'peru' => 'es',
        'bolivia' => 'es', 'paraguay' => 'es', 'chile' => 'es', 'argentina' => 'es',
        'uruguay' => 'es', 'equatorial guinea' => 'es', 'guinea ecuatorial' => 'es',
        'austria' => 'de', 'österreich' => 'de', 'autriche' => 'de',
        'switzerland' => 'de', 'schweiz' => 'de', 'suisse' => 'de', 'svizzera' => 'de',
        'liechtenstein' => 'de', 'luxembourg' => 'de', 'belgium' => 'de',
        'belgique' => 'de', 'belgien' => 'de',
        'monaco' => 'fr', 'haiti' => 'fr', 'senegal' => 'fr', 'sénégal' => 'fr',
        'mali' => 'fr', 'burkina faso' => 'fr', 'niger' => 'fr', 'guinea' => 'fr',
        'guinée' => 'fr', 'ivory coast' => 'fr', 'côte d\'ivoire' => 'fr',
        'cameroon' => 'fr', 'cameroun' => 'fr', 'chad' => 'fr', 'tchad' => 'fr',
        'central african republic' => 'fr', 'republic of the congo' => 'fr',
        'democratic republic of the congo' => 'fr', 'gabon' => 'fr',
        'madagascar' => 'fr', 'comoros' => 'fr', 'djibouti' => 'fr',
        'burundi' => 'fr', 'benin' => 'fr', 'togo' => 'fr', 'seychelles' => 'fr',
        'mauritius' => 'fr', 'vanuatu' => 'fr', 'rwanda' => 'fr',
        'san marino' => 'it', 'vatican' => 'it', 'vatican city' => 'it',
        'poland' => 'pl', 'polska' => 'pl',
        'romania' => 'ro', 'rumanien' => 'ro', 'moldova' => 'ro', 'moldau' => 'ro',
        'italy' => 'it', 'italia' => 'it',
        'portugal' => 'pt', 'brazil' => 'pt', 'brasil' => 'pt',
    ] + site_extra_country_name_languages();

    return $byName[$name] ?? '';
}

function site_language_from_header(array $allowed = []): string
{
    $header = (string)($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
    if ($header === '') {
        return '';
    }

    if ($allowed !== []) {
        $allowed = array_values(array_filter(array_map('site_normalize_lang', $allowed)));
    }

    $parts = [];
    foreach (explode(',', $header) as $item) {
        $item = trim($item);
        if ($item === '') {
            continue;
        }

        $q = 1.0;
        if (preg_match('/;\s*q=([0-9.]+)/i', $item, $m)) {
            $q = (float)$m[1];
        }

        $tag = preg_replace('/;\s*q=[0-9.]+/i', '', $item);
        $lang = site_normalize_lang($tag);
        if ($lang !== '' && ($allowed === [] || in_array($lang, $allowed, true))) {
            $parts[] = ['lang' => $lang, 'q' => $q];
        }
    }

    usort($parts, static function (array $a, array $b): int {
        return $b['q'] <=> $a['q'];
    });

    return $parts[0]['lang'] ?? '';
}

function site_detect_language(): array
{
    site_start_session();

    $requested = $_GET['lang'] ?? $_GET['language'] ?? '';
    $lang = site_normalize_lang($requested);
    $geo = ['ip' => site_visitor_ip(), 'country_code' => '', 'country_name' => ''];

    if ($lang === '' && !empty($_COOKIE['site_lang'])) {
        $lang = site_normalize_lang($_COOKIE['site_lang']);
    }

    if ($lang === '' && !empty($_SESSION['site_lang'])) {
        $lang = site_normalize_lang($_SESSION['site_lang']);
    }

    if ($lang === '') {
        $geo = site_visitor_geo();
        $hasGeo = $geo['country_code'] !== '' || $geo['country_name'] !== '';

        if ($hasGeo) {
            $candidates = site_multilingual_country_candidates($geo['country_code']);

            if ($candidates !== []) {
                $lang = site_language_from_header($candidates);
                if ($lang === '') {
                    $lang = $candidates[0];
                }
            } else {
                $lang = site_country_language($geo['country_code'], $geo['country_name']);
            }

            if ($lang === '') {
                $lang = site_default_language();
            }
        }
    }

    if ($lang === '') {
        $lang = site_language_from_header();
    }

    return [$lang === '' ? site_default_language() : $lang, $geo];
}

function site_persist_language(string $lang): void
{
    $_SESSION['site_lang'] = $lang;
    $_COOKIE['site_lang'] = $lang;

    if (headers_sent()) {
        return;
    }

    $secure = !empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off';

    if (PHP_VERSION_ID >= 70300) {
        setcookie('site_lang', $lang, [
            'expires' => time() + 2592000,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        return;
    }

    setcookie('site_lang', $lang, time() + 2592000, '/', '', $secure, true);
}

function site_translation_dictionary(string $lang): array
{
    $all = site_translation_table();
    $lang = site_normalize_lang($lang) ?: site_default_language();
    return $all[$lang] ?? $all[site_default_language()];
}

function site_match_case(string $source, string $translation): string
{
    $hasMb = function_exists('mb_strtoupper');

    if ($hasMb) {
        if ($source === mb_strtoupper($source, 'UTF-8')) {
            return mb_strtoupper($translation, 'UTF-8');
        }

        $first = mb_substr($source, 0, 1, 'UTF-8');
        if ($first === mb_strtoupper($first, 'UTF-8')) {
            return mb_strtoupper(mb_substr($translation, 0, 1, 'UTF-8'), 'UTF-8')
                . mb_substr($translation, 1, null, 'UTF-8');
        }

        return $translation;
    }

    if ($source === strtoupper($source)) {
        return strtoupper($translation);
    }

    if (ucfirst($source) === $source) {
        return ucfirst($translation);
    }

    return $translation;
}

function site_translate_text(string $text, string $lang): string
{
    static $compiled = [];

    if (!isset($compiled[$lang])) {
        $dict = site_translation_dictionary($lang);
        $rules = [];

        foreach ($dict as $source => $target) {
            if ($source === $target || $source === '') {
                continue;
            }

            $rules[] = [
                'from' => (string)$source,
                'to' => (string)$target,
                'pattern' => '/(?<![\p{L}\p{N}])' . preg_quote((string)$source, '/') . '(?![\p{L}\p{N}])/iu',
            ];
        }

        usort($rules, static function (array $a, array $b): int {
            $la = function_exists('mb_strlen') ? mb_strlen($a['from'], 'UTF-8') : strlen($a['from']);
            $lb = function_exists('mb_strlen') ? mb_strlen($b['from'], 'UTF-8') : strlen($b['from']);
            return $lb <=> $la;
        });

        $compiled[$lang] = $rules;
    }

    foreach ($compiled[$lang] as $rule) {
        $text = preg_replace_callback($rule['pattern'], static function (array $m) use ($rule): string {
            return site_match_case($m[0], $rule['to']);
        }, $text);
    }

    return $text;
}

function site_translate_html(string $html, string $lang): string
{
    if (trim($html) === '' || $lang === 'en') {
        return $html;
    }

    if (!class_exists('DOMDocument') || !class_exists('DOMXPath')) {
        return site_translate_text($html, $lang);
    }

    $doctype = '';
    if (preg_match('/^\s*<!DOCTYPE[^>]*>/i', $html, $m)) {
        $doctype = $m[0];
    }

    $previous = libxml_use_internal_errors(true);
    $dom = new DOMDocument('1.0', 'UTF-8');
    $loaded = $dom->loadHTML('<?xml encoding="UTF-8"?>' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    if (!$loaded) {
        return $html;
    }

    $xpath = new DOMXPath($dom);
    $query = '//text()[not(ancestor::script) and not(ancestor::style) and not(ancestor::noscript) and not(ancestor::code) and not(ancestor::pre) and not(ancestor::*[@translate="no"]) and not(ancestor::*[contains(concat(" ", normalize-space(@class), " "), " notranslate ")])]';
    $nodes = $xpath->query($query);

    if ($nodes !== false) {
        foreach ($nodes as $node) {
            $original = (string)$node->nodeValue;
            $translated = site_translate_text($original, $lang);
            if ($translated !== $original) {
                $node->nodeValue = $translated;
            }
        }
    }

    $elements = $xpath->query('//*[@placeholder or @title or @alt or @aria-label or @value]');
    if ($elements !== false) {
        foreach ($elements as $element) {
            $attrs = ['placeholder', 'title', 'alt', 'aria-label'];
            $tag = strtolower($element->nodeName);
            $type = strtolower((string)$element->getAttribute('type'));
            if ($tag === 'input' && in_array($type, ['submit', 'button', 'reset'], true)) {
                $attrs[] = 'value';
            }

            foreach ($attrs as $attr) {
                if (!$element->hasAttribute($attr)) {
                    continue;
                }
                $original = (string)$element->getAttribute($attr);
                $translated = site_translate_text($original, $lang);
                if ($translated !== $original) {
                    $element->setAttribute($attr, $translated);
                }
            }
        }
    }

    $output = (string)$dom->saveHTML();
    $output = preg_replace('/^<\?xml[^>]*\?>\s*/i', '', $output) ?? $output;

    if ($doctype !== '' && stripos($output, '<!doctype') !== 0) {
        $output = $doctype . $output;
    }

    return $output;
}

function site_base_href(): string
{
    $script = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? '/'));
    $dir = rtrim(str_replace('\\', '/', dirname($script)), '/');
    return ($dir === '' ? '/' : $dir . '/') . 'Steps/';
}

function site_inject_base_href(string $html, string $href): string
{
    if (stripos($html, '<base ') !== false || trim($html) === '') {
        return $html;
    }

    $tag = '<base href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '">';

    if (preg_match('/<head\b[^>]*>/i', $html, $m, PREG_OFFSET_CAPTURE)) {
        $pos = $m[0][1] + strlen($m[0][0]);
        return substr($html, 0, $pos) . $tag . substr($html, $pos);
    }

    return $tag . $html;
}

function site_output_is_html(): bool
{
    foreach (headers_list() as $header) {
        if (stripos($header, 'Content-Type:') !== 0) {
            continue;
        }
        if (stripos($header, 'json') !== false || stripos($header, 'javascript') !== false || stripos($header, 'image') !== false) {
            return false;
        }
    }
    return true;
}

[$detectedLang, $geo] = site_detect_language();

if (!defined('SITE_LANG')) {
    define('SITE_LANG', $detectedLang);
}
if (!defined('SITE_COUNTRY')) {
    define('SITE_COUNTRY', $geo['country_code']);
}
if (!defined('SITE_COUNTRY_NAME')) {
    define('SITE_COUNTRY_NAME', $geo['country_name']);
}
if (!defined('SITE_VISITOR_IP')) {
    define('SITE_VISITOR_IP', $geo['ip']);
}

site_persist_language(SITE_LANG);

if (!isset($_GET['lang'])) {
    $_GET['lang'] = SITE_LANG;
    $_REQUEST['lang'] = SITE_LANG;
}

if (!headers_sent()) {
    header('Content-Language: ' . SITE_LANG);
    header('Vary: Accept-Language, Cookie');
}
