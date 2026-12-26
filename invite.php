<?php
// A guest's personal invitation: invite.php?g=mr-aj-versoza shows index.html with their name on it,
// and gives Messenger a preview with their name. An unknown code shows the normal invitation.
require __DIR__ . '/guests.php';
$h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$code = is_string($_GET['g'] ?? null) ? $_GET['g'] : '';
$name = guest_name($code);
$url = site_url();
$title = ($name !== null ? "$name, you're invited!" : "You're invited!");
$tags = [
    'og:type' => 'website',
    'og:title' => $title,
    'og:description' => "Niña Faith Briones turns 18 · Saturday, January 16, 2027, 5:00 PM · SLT Court, Kingswood Village",
    'og:url' => $url . 'invite.php' . ($name !== null ? '?g=' . rawurlencode($code) : ''),
    'og:image' => $url . 'images/share.jpg',
    'og:image:width' => '1200',
    'og:image:height' => '630',
];
$head = '<meta name="robots" content="noindex">' . "\n";
foreach ($tags as $k => $v) $head .= '<meta property="' . $k . '" content="' . $h($v) . "\">\n";

$html = (string) file_get_contents(__DIR__ . '/index.html');
$cut = strpos($html, '</title>') + strlen('</title>'); // the page's own title; drawings have titles too
$html = substr($html, 0, $cut) . "\n" . $head . substr($html, $cut);
if ($name !== null) $html = str_replace('<p class="dear" hidden></p>', '<p class="dear">Dear ' . $h($name) . ',</p>', $html);
header('Content-Type: text/html; charset=utf-8');
echo $html;
