<?php
// api/get_user.php
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/helpers.php';

if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
    json_response(['ok' => false, 'user' => null]);
    exit;
}

json_response(['ok' => true, 'user' => $_SESSION['user']]);
