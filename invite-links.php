<?php
// Every guest's personal link, ready to send on Messenger. Admin only here;
// build-invites.php also saves it as invite-links.html for GitHub Pages, where there is no login.
require_once __DIR__ . '/guests.php';
if (PHP_SAPI !== 'cli') {
require __DIR__ . '/bingo-db.php';
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
try { $admin = bingo_is_admin(); } catch (Throwable $e) { $admin = false; }
if (!$admin) { header('Location: bingo-admin.php'); exit; }
}
$h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Invitation Links</title>
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Lora:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{color-scheme:dark}*{box-sizing:border-box}[hidden]{display:none!important}
body{margin:0;min-height:100vh;color:#eef3fb;font:17px/1.6 Lora,Georgia,serif;background:linear-gradient(180deg,#082567,#000080 45%,#003153) fixed}
main{max-width:820px;margin:0 auto;padding:clamp(24px,5vw,56px) 16px}
h1{font:400 clamp(44px,8vw,68px)/1.1 "Great Vibes",cursive;margin:0}h2{margin:28px 0 8px;font-size:19px;color:#9fc4ff}
a{color:#cfe0ff}.warn{color:#ffd9a0}
input[type=search]{width:100%;font:17px Lora,serif;color:#fff;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.5);border-radius:999px;padding:11px 18px}
.g{display:flex;flex-wrap:wrap;gap:8px 12px;align-items:center;padding:10px 0;border-top:1px solid rgba(201,211,227,.25)}
.g>a{flex:1 1 200px;overflow-wrap:anywhere}.g.sent>a{opacity:.55}
button{font:15px Lora,serif;color:#fff;cursor:pointer;border:1px solid rgba(255,255,255,.5);border-radius:999px;padding:9px 16px;background:rgba(255,255,255,.1)}
label{display:flex;gap:6px;align-items:center;font-size:15px}input[type=checkbox]{width:20px;height:20px}
:focus-visible{outline:2px solid #fff;outline-offset:2px}
</style>
</head>
<body>
<main>
<h1>Invitation Links</h1>
<p>Tap <b>Copy message</b>, then paste it to that guest on Messenger. On a phone, <b>Share</b> lets you choose Messenger directly.<?php if (PHP_SAPI !== 'cli'): ?> <a href="bingo-admin.php">Bingo results</a><?php endif ?></p>
<?php if (!is_file(__DIR__ . '/i/' . guest_code(guest_tables()[0][0] ?? '') . '.html')): ?><p class="warn">Run <b>php build-invites.php</b> first to make the guest pages.</p><?php endif ?>
<p><input type="search" id="find" placeholder="Find a guest" aria-label="Find a guest"></p>
<p id="count" role="status"></p>
<?php foreach (guest_tables() as $i => $names): ?>
<section><h2>Table <?= $i + 1 ?></h2>
<?php foreach ($names as $name): $code = guest_code($name); ?>
<div class="g" data-code="<?= $h($code) ?>" data-name="<?= $h($name) ?>">
  <a href="<?= $h(ONLINE_URL . 'i/' . $code) ?>" target="_blank"><?= $h($name) ?></a>
  <button type="button" class="copy">Copy message</button>
  <button type="button" class="share" hidden>Share</button>
  <label><input type="checkbox"> Sent</label>
</div>
<?php endforeach ?></section>
<?php endforeach ?>
</main>
<script>
// "Sent" ticks are remembered on this device only
const KEY = "nf-sent", rows = [...document.querySelectorAll(".g")], count = document.getElementById("count");
let sent = {}; try { sent = JSON.parse(localStorage.getItem(KEY)) || {}; } catch {}
const paint = () => { rows.forEach(r => { const on = !!sent[r.dataset.code]; r.classList.toggle("sent", on); r.querySelector("input").checked = on; }); count.textContent = `${rows.filter(r => sent[r.dataset.code]).length} of ${rows.length} sent`; };
const mark = (r, on) => { if (on) sent[r.dataset.code] = 1; else delete sent[r.dataset.code]; try { localStorage.setItem(KEY, JSON.stringify(sent)); } catch {} paint(); };
const text = r => `Hi ${r.dataset.name}! You're invited to Niña Faith's 18th birthday on Saturday, January 16, 2027, 5:00 PM. Here is your invitation: ${r.querySelector("a").href}`;
rows.forEach(r => {
  const b = r.querySelector(".copy"), s = r.querySelector(".share");
  b.addEventListener("click", async () => {
    try { await navigator.clipboard.writeText(text(r)); b.textContent = "Copied"; setTimeout(() => b.textContent = "Copy message", 1500); }
    catch { prompt("Copy this message:", text(r)); }
  });
  if (navigator.share) { s.hidden = false; s.addEventListener("click", () => navigator.share({ text: text(r) }).then(() => mark(r, true)).catch(() => {})); }
  r.querySelector("input").addEventListener("change", e => mark(r, e.target.checked));
});
const plain = s => s.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();
document.getElementById("find").addEventListener("input", e => {
  const q = plain(e.target.value.trim());
  rows.forEach(r => r.hidden = !plain(r.dataset.name).includes(q));
  document.querySelectorAll("section").forEach(s => s.hidden = !s.querySelector(".g:not([hidden])"));
});
paint();
</script>
</body>
</html>
