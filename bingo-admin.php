<?php
// Password-protected results of the Human Bingo game.
require __DIR__ . '/bingo-db.php';
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
header('Referrer-Policy: no-referrer');

$h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$error = '';
$cards = [];
$password = $key = '';
try {
    $password = (string) bingo_config()['admin_password'];
    $key = (string) (bingo_config()['admin_key'] ?? '');
    if ($key === '') $error = 'Set admin_key in config.php first.';
} catch (Throwable $e) {
    $error = 'config.php is missing. Copy config.example.php to config.php and fill it in.';
}

// the private link: remember this device, then go to the game
if ($key !== '' && is_string($_GET['key'] ?? null)) {
    if (hash_equals($key, $_GET['key'])) {
        bingo_admin_cookie($key);
        header('Location: bingo.html');
        exit;
    }
    sleep(1);
    $error = 'That admin link is not valid.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['logout'])) {
        bingo_admin_cookie('');
    } elseif (isset($_POST['delete_tests'])) {
        try {
            if ($key !== '' && bingo_is_admin()) bingo_db()->query('DELETE FROM bingo_cards WHERE is_test = 1');
        } catch (Throwable $e) {
            error_log('Bingo test delete failed: ' . $e->getMessage());
            $error = 'Could not delete the test cards.';
        }
    } elseif ($password !== '' && $key !== '') {
        $given = $_POST['password'] ?? '';
        if (is_string($given) && hash_equals($password, $given)) {
            bingo_admin_cookie($key);
        } else {
            sleep(1);
            $error = 'Wrong password.';
        }
    }
    if ($error === '') {
        header('Location: bingo-admin.php');
        exit;
    }
}

$admin = $key !== '' && bingo_is_admin();
if ($admin) {
    try {
        $cards = bingo_db()->query('SELECT * FROM bingo_cards ORDER BY is_test, finished_at IS NULL, finished_at, found DESC, updated_at')->fetch_all(MYSQLI_ASSOC);
    } catch (Throwable $e) {
        error_log('Bingo results failed: ' . $e->getMessage());
        $error = 'Could not reach the database. Check that MySQL is running and the settings in config.php are right.';
    }
}
$real = array_filter($cards, fn($c) => !$c['is_test']);
$tests = count($cards) - count($real);
$finished = count(array_filter($real, fn($c) => $c['finished_at'] !== null));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Human Bingo Results</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Great+Vibes&family=Lora:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{color-scheme:dark;--line:rgba(201,211,227,.25);--muted:#b4c4de;--accent:#9fc4ff}
*{box-sizing:border-box}
body{margin:0;min-height:100vh;color:#eef3fb;font:17px/1.6 Lora,Georgia,serif;background:linear-gradient(180deg,#082567,#000080 45%,#003153) fixed}
main{max-width:860px;margin:0 auto;padding:clamp(24px,5vw,56px) 16px}
h1{font:400 clamp(44px,8vw,68px)/1.1 "Great Vibes",cursive;margin:0}
.head{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between}
.muted{color:var(--muted)}.error{color:#ffd9a0}
button,input{font:16px Lora,serif;color:#fff;border:1px solid rgba(255,255,255,.5);border-radius:999px;padding:10px 18px;background:rgba(255,255,255,.1)}
button{cursor:pointer}button:hover{background:rgba(255,255,255,.22)}
:focus-visible{outline:2px solid #fff;outline-offset:2px}
.login{display:flex;flex-wrap:wrap;gap:10px;align-items:center}
.tests{display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;margin:26px 0 12px}
details{margin:0 0 12px;border:1px solid var(--line);border-radius:14px;background:rgba(8,37,103,.6)}
details.win{border-color:rgba(255,255,255,.75)}
summary{display:flex;flex-wrap:wrap;gap:4px 14px;align-items:center;padding:14px 18px;cursor:pointer}
summary b{flex:1 1 150px;overflow-wrap:anywhere;font-size:19px}
.rank{min-width:2.6em;font:700 16px/1 Cinzel,serif;color:var(--accent)}
ol{margin:0;padding:12px 18px 18px 46px;border-top:1px solid var(--line)}
li{padding:4px 0}li strong{display:block;color:#fff;overflow-wrap:anywhere}li span{color:var(--muted);font-size:15px}
</style>
</head>
<body>
<main>
<div class="head">
  <h1>Bingo Results</h1>
  <?php if ($admin): ?><a href="invite-links.php" target="_top" style="color:#cfe0ff">Invitation links</a><form method="post"><button name="logout" value="1">Log out</button></form><?php endif ?>
</div>
<?php if (!$admin): ?>
<p class="muted">For the host only.</p>
<form method="post" class="login">
  <label for="password">Password</label>
  <input id="password" name="password" type="password" autocomplete="current-password" required autofocus>
  <button>See results</button>
</form>
<?php if ($error): ?><p class="error" role="alert"><?= $h($error) ?></p><?php endif ?>
<?php else: ?>
<p class="error" id="offline" role="status" hidden>Can't refresh right now. These results may be out of date.</p>
<div id="results">
<?php if ($error): ?><p class="error" role="alert"><?= $h($error) ?></p>
<?php else: ?>
<p class="muted"><?= count($real) ?> submitted · <?= $finished ?> full. Tap a player to see their answers. Updates every 10 seconds.</p>
<?php if (!$cards): ?><p>No cards yet. Players appear here after they submit their card on the day of the program.</p><?php endif ?>
<?php foreach ($cards as $i => $c): $done = $c['finished_at'] !== null; $isTest = (bool) $c['is_test']; ?>
<?php if ($isTest && $i === count($real)): ?>
<form method="post" class="tests"><span class="muted">Test cards (<?= $tests ?>), not ranked</span><button name="delete_tests" value="1">Delete test cards</button></form>
<?php endif ?>
<details id="c<?= $h($c['card_id']) ?>"<?= $done && !$isTest && $i < 3 ? ' class="win"' : '' ?>>
  <summary>
    <span class="rank"><?= $isTest ? 'Test' : ($done ? '#' . ($i + 1) : '–') ?></span>
    <b><?= $h($c['player']) ?></b>
    <span><?= (int) $c['found'] ?> / <?= BINGO_SQUARES ?></span>
    <span class="muted"><?= $done ? 'Bingo at ' . date('g:i:s A, M j', strtotime($c['finished_at'])) : 'Not full' ?></span>
  </summary>
  <ol>
  <?php foreach (json_decode($c['answers'], true) ?: [] as $a): ?>
    <li><span><?= $h($a['q']) ?></span><strong><?= $a['name'] !== '' ? $h($a['name']) : '—' ?></strong></li>
  <?php endforeach ?>
  </ol>
</details>
<?php endforeach ?>
<?php endif ?>
</div>
<script>
// refresh the list without closing the cards the host has open
setInterval(async () => {
  if (document.hidden) return;
  const note = document.getElementById("offline");
  try {
    const r = await fetch("bingo-admin.php", { cache: "no-store" });
    if (!r.ok) throw 0;
    const next = new DOMParser().parseFromString(await r.text(), "text/html").getElementById("results");
    if (!next) return location.reload(); // logged out
    const box = document.getElementById("results"), focused = document.activeElement.closest?.("details")?.id;
    box.querySelectorAll("details[open]").forEach(d => { const n = next.querySelector("#" + d.id); if (n) n.open = true; });
    box.innerHTML = next.innerHTML;
    if (focused) document.getElementById(focused)?.querySelector("summary").focus({ preventScroll: true });
    note.hidden = true;
  } catch { note.hidden = false; }
}, 10000);
</script>
<?php endif ?>
</main>
</body>
</html>
