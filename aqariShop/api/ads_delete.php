<?php
declare(strict_types=1);
require __DIR__.'/config.php';
require __DIR__.'/helpers.php';
require_ads_admin();
$id=(int)($_POST['id']??0);
$stmt=$pdo->prepare("SELECT image_path FROM ads WHERE id=?");
$stmt->execute([$id]);$r=$stmt->fetch();
if($r && file_exists($r['image_path'])) unlink($r['image_path']);
$pdo->prepare("DELETE FROM ads WHERE id=?")->execute([$id]);
json_response(['ok'=>true]);
