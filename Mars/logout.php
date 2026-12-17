<?php
session_start();
require __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Только POST'); }
if (!checkCsrf($_POST['csrf'] ?? null)) { http_response_code(403); exit('CSRF'); }

$_SESSION = [];
session_destroy();
header('Location: index.php', true, 303);
exit;