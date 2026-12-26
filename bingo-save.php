<?php
// Receives a guest's bingo card (JSON) from bingo.html and stores the latest version.
require __DIR__ . '/bingo-db.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function reply(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body);
    exit;
}

function clean($value, int $max): string
{
    if (!is_string($value)) return '';
    $value = trim((string) preg_replace('/[\s\p{C}]+/u', ' ', $value));
    return preg_match('/^.{0,' . $max . '}/us', $value, $m) ? $m[0] : '';
}

try {
    $admin = bingo_is_admin();
} catch (Throwable $e) {
    $admin = false;
}
if ($_SERVER['REQUEST_METHOD'] === 'GET') reply(200, ['admin' => $admin]); // bingo.html asks whether to show the results button
if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply(405, ['error' => 'POST only']);
$in = json_decode((string) file_get_contents('php://input', false, null, 0, 32768), true);
if (!is_array($in)) reply(400, ['error' => 'Invalid card']);

try {
    $day = new DateTimeImmutable(bingo_config()['submit_date'] ?? '2027-01-16', new DateTimeZone('Asia/Manila'));
} catch (Throwable $e) {
    error_log('Bingo settings failed: ' . $e->getMessage());
    reply(500, ['error' => 'Could not save the card']);
}
$today = (new DateTimeImmutable('now', $day->getTimezone()))->format('Y-m-d');
$test = $admin && $today !== $day->format('Y-m-d') ? 1 : 0; // admins can try the game on any other day
if (!$test && $today < $day->format('Y-m-d')) reply(403, ['error' => 'You can submit your card on the day of the program, ' . $day->format('F j, Y') . '.']);
if (!$test && $today > $day->format('Y-m-d')) reply(403, ['error' => 'Submissions closed after ' . $day->format('F j, Y') . '.']);

$id = $in['card'] ?? '';
if (!is_string($id) || !preg_match('/^[a-f0-9]{32}\z/', $id)) reply(400, ['error' => 'Invalid card']);
$player = clean($in['player'] ?? '', 40);
if ($player === '') reply(422, ['error' => 'Player name is required']);
$list = $in['answers'] ?? null;
if (!is_array($list) || count($list) !== BINGO_SQUARES) reply(400, ['error' => 'Invalid card']);

$answers = [];
$found = 0;
foreach ($list as $a) {
    $q = clean($a['q'] ?? '', 120);
    $name = clean($a['name'] ?? '', 40);
    if ($q === '') reply(400, ['error' => 'Invalid card']);
    if ($name !== '') $found++;
    $answers[] = ['q' => $q, 'name' => $name];
}
$json = json_encode($answers, JSON_UNESCAPED_UNICODE);

try {
    // The server's clock decides who finished first. Correcting a name on a full card keeps its time.
    $db = bingo_db(); // keep the connection open until the query has run
    $st = $db->prepare('INSERT INTO bingo_cards (card_id, player, found, answers, started_at, updated_at, finished_at, is_test)
        VALUES (?, ?, ?, ?, NOW(3), NOW(3), IF(? = ' . BINGO_SQUARES . ', NOW(3), NULL), ?)
        ON DUPLICATE KEY UPDATE player = VALUES(player), found = VALUES(found), answers = VALUES(answers), updated_at = NOW(3),
        finished_at = IF(VALUES(found) = ' . BINGO_SQUARES . ', IF(is_test > VALUES(is_test), NOW(3), COALESCE(finished_at, NOW(3))), NULL),
        is_test = LEAST(is_test, VALUES(is_test))');
    $st->bind_param('ssisii', $id, $player, $found, $json, $found, $test);
    $st->execute();
} catch (Throwable $e) {
    error_log('Bingo save failed: ' . $e->getMessage());
    reply(500, ['error' => 'Could not save the card']);
}
reply(200, ['ok' => true, 'found' => $found, 'test' => (bool) $test]);
