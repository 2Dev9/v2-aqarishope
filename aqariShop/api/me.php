<?php
// api/me.php
declare(strict_types=1);
require __DIR__.'/config.php';
require __DIR__.'/helpers.php';

json_response(['ok'=>true,'user'=>current_user()]);
