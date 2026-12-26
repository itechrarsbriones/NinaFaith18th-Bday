<?php
// Shared by bingo-save.php and bingo-admin.php: opens the database and makes sure the results table exists.
const BINGO_SQUARES = 24;

function bingo_config(): array
{
    if (!is_file(__DIR__ . '/config.php')) throw new RuntimeException('config.php is missing');
    return require __DIR__ . '/config.php';
}

// An admin device carries the admin key in a cookie, set by the private link or the password.
function bingo_is_admin(): bool
{
    $key = (string) (bingo_config()['admin_key'] ?? '');
    $given = $_COOKIE['bingo_admin'] ?? '';
    return $key !== '' && is_string($given) && hash_equals($key, $given);
}

function bingo_admin_cookie(string $value): void
{
    setcookie('bingo_admin', $value, [
        'expires' => $value === '' ? 1 : time() + 90 * 86400,
        'path' => rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function bingo_db(): mysqli
{
    $c = bingo_config();
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db = new mysqli($c['db_host'], $c['db_user'], $c['db_pass'], '', (int) $c['db_port']);
    $db->set_charset('utf8mb4');
    try {
        $db->select_db($c['db_name']);
    } catch (mysqli_sql_exception $e) {
        $name = '`' . str_replace('`', '``', $c['db_name']) . '`';
        $db->query("CREATE DATABASE IF NOT EXISTS $name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $db->select_db($c['db_name']);
    }
    $db->query("SET time_zone = '+08:00'"); // Philippine time
    $db->query("CREATE TABLE IF NOT EXISTS bingo_cards (
        card_id     CHAR(32)         NOT NULL,
        player      VARCHAR(40)      NOT NULL,
        found       TINYINT UNSIGNED NOT NULL,
        answers     TEXT             NOT NULL,
        started_at  DATETIME(3)      NOT NULL,
        updated_at  DATETIME(3)      NOT NULL,
        finished_at DATETIME(3)      NULL,
        is_test     TINYINT UNSIGNED NOT NULL DEFAULT 0,
        PRIMARY KEY (card_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    return $db;
}
