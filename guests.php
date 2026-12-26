<?php
// The guest list, read from the Tables in index.html so names are only kept in one place.
// Each guest gets a short code from their name, for example "Mr. Aj Versoza" => mr-aj-versoza.
function guest_code(string $name): string
{
    $plain = strtr($name, ['ñ' => 'n', 'Ñ' => 'N', 'é' => 'e', 'É' => 'E', 'á' => 'a', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', "'" => '', '’' => '']);
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($plain)), '-');
}

function guest_tables(): array
{
    $html = (string) file_get_contents(__DIR__ . '/index.html');
    if (!preg_match('/^const T = (\[.*?^\]);/ms', $html, $m)) return [];
    return json_decode($m[1], true) ?: [];
}

// where the site is online; the personal links are ONLINE_URL . 'i/' . code
const ONLINE_URL = 'https://itechrarsbriones.github.io/NinaFaith18th-Bday/';
