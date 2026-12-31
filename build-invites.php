<?php
// Makes one small page per guest in i/, plus invite-links.html listing them all, for GitHub Pages. Run it after changing names in the Tables of index.html:
//   php build-invites.php
// Each page gives Messenger a preview with the guest's name, then opens the invitation. Old pages are kept so sent links still work.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/guests.php';
$h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
@mkdir(__DIR__ . '/i');
$made = [];
foreach (guest_tables() as $names) foreach ($names as $name) {
    $code = guest_code($name);
    if (isset($made[$code])) exit("Two guests share the link \"$code\": {$made[$code]} and $name\n");
    $made[$code] = $name;
    $title = $h("$name, you're invited!");
    $to = "../index.html?g=$code";
    file_put_contents(__DIR__ . "/i/$code.html", '<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>' . $title . '</title>
<meta name="robots" content="noindex">
<meta property="og:type" content="website">
<meta property="og:title" content="' . $title . '">
<meta property="og:description" content="Niña Faith Briones turns 18 · Saturday, January 16, 2027, 5:00 PM · SLT Court, Kingswood Village">
<meta property="og:url" content="' . ONLINE_URL . "i/$code" . '">
<meta property="og:image" content="' . ONLINE_URL . 'images/share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<style>body{margin:0;background:#082567;color:#fff;font:18px Georgia,serif;text-align:center;padding-top:40vh}a{color:#fff}</style>
<script>location.replace("' . $to . '");</script>
</head>
<body><a href="' . $to . '">Open your invitation</a></body>
</html>
');
}
ob_start();
require __DIR__ . '/invite-links.php';
file_put_contents(__DIR__ . '/invite-links.html', ob_get_clean());
echo count($made), " guest pages and invite-links.html ready\n";
