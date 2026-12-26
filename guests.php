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

function guest_name(string $code): ?string
{
    foreach (guest_tables() as $names) {
        foreach ($names as $name) if (guest_code($name) === $code) return $name;
    }
    return null;
}

// address of the folder this site is in, for example https://example.com/
function site_url(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    $host = preg_replace('/[^A-Za-z0-9.:\-]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    return ($https ? 'https://' : 'http://') . $host . rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
}
