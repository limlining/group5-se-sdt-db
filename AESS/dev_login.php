<?php
// DEV ONLY: stands in for US001 (Manage Account) so the screening module can be tested alone.
require __DIR__ . '/config/bootstrap.php';
if (APP_ENV !== 'dev') { http_response_code(404); exit; }
$_SESSION['user_id'] = 1;          // seeded parent "aina_parent"
$_SESSION['role'] = 'Parent';
$_SESSION['last_activity'] = time();
redirect('index.php');
