<?php
// api/add_property.php
declare(strict_types=1);
require __DIR__.'/config.php';
require __DIR__.'/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  json_response(['ok'=>false,'error'=>'method_not_allowed'], 405);
}

$user = require_seller();

$title = field('title');
$description = field('description');
$type = field('type'); // sale | rent | land | commercial
$price = (float)(field('price') ?: 0);
$city  = field('city');
$bedrooms  = (int)(field('bedrooms') ?: 0);
$bathrooms = (int)(field('bathrooms') ?: 0);
$area      = (int)(field('area') ?: 0);

if ($title==='' || $type==='' || $price<=0) {
  json_response(['ok'=>false,'error'=>'missing_fields']);
}

$imagePath = null;
if (!empty($_FILES['image']['name'])) {
  $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
  if (!in_array($_FILES['image']['type'], $allowed, true)) {
    json_response(['ok'=>false,'error'=>'invalid_image_type']);
  }
  if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    json_response(['ok'=>false,'error'=>'upload_error']);
  }
  $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
  $filename = 'prop_'.time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
  $target = dirname(__DIR__).DIRECTORY_SEPARATOR.'uploads'.DIRECTORY_SEPARATOR.$filename;
  if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
    json_response(['ok'=>false,'error'=>'save_failed']);
  }
  $imagePath = $target;
}

try {
  $stmt = $pdo->prepare('INSERT INTO properties (user_id,title,description,type,price,city,bedrooms,bathrooms,area,image_path)
                         VALUES (?,?,?,?,?,?,?,?,?,?)');
  $stmt->execute([$user['id'],$title,$description,$type,$price,$city,$bedrooms,$bathrooms,$area,$imagePath]);
  json_response(['ok'=>true,'message'=>'property_added']);
} catch (Throwable $e) {
  json_response(['ok'=>false,'error'=>'server_error','details'=>$e->getMessage()], 500);
}
