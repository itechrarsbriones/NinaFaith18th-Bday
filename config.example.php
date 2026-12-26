<?php
// Settings for the Human Bingo results. Copy to config.php and fill in. The results page stays locked while admin_key is empty.
return [
    'db_host' => '127.0.0.1',
    'db_port' => 3306,
    'db_user' => 'root',
    'db_pass' => '',
    'db_name' => 'ninafaith_debut',
    'submit_date' => '2027-01-16', // guests can submit bingo cards only on this day (Philippine time)
    'admin_key' => '', // long random text; opening bingo-admin.php?key=... once makes that device an admin. Change it to sign every device out.
    'admin_password' => '',
];
