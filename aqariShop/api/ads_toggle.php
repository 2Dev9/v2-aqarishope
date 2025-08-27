<?php
declare(strict_types=1);
require __DIR__.'/config.php';
require __DIR__.'/helpers.php';
require_ads_admin();
$id=(int)($_POST['id']??0);$active=(int)($_POST['is_active']??1);
$stmt=$pdo->prepare("UPDATE ads SET is_active=? WHERE id=?");
$stmt->execute([$active,$id]);
json_response(['ok'=>true]);
