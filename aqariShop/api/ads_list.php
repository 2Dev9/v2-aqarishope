<?php
declare(strict_types=1);
require __DIR__.'/config.php';
require __DIR__.'/helpers.php';

$all = isset($_GET['all']) ? (int)$_GET['all'] : 0;
$sql = "SELECT a.*, u.first_name, u.last_name FROM ads a JOIN users u ON a.user_id=u.id";
if(!$all) $sql .= " WHERE a.is_active=1";
$sql .= " ORDER BY a.created_at DESC";
$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll();

$base = dirname($_SERVER['SCRIPT_NAME']); // /api
$uploads_url = $base."/../uploads/";

foreach($rows as &$r){
  $r['url'] = $uploads_url . basename($r['image_path']);
}
json_response(['ok'=>true,'items'=>$rows]);
