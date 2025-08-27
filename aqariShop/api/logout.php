<?php
// api/logout.php
declare(strict_types=1);
require __DIR__.'/config.php';
require __DIR__.'/helpers.php';

session_destroy();
json_response(['ok'=>true,'message'=>'logged_out']);
