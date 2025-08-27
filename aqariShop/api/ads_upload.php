<?php
declare(strict_types=1);
require __DIR__.'/config.php';
require __DIR__.'/helpers.php';
$user=require_ads_admin();
$title=field('title');
$link=field('link_url');
$active=isset($_POST['is_active'])?(int)$_POST['is_active']:1;
if(!$title) json_response(['ok'=>false,'error'=>'title_required'],422);
if(!isset($_FILES['media'])||$_FILES['media']['error']!=UPLOAD_ERR_OK){
  json_response(['ok'=>false,'error'=>'file_required'],422);
}
$f=$_FILES['media'];
$ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
$vid=['mp4','webm','ogg'];$img=['jpg','jpeg','png','gif','webp'];
$type=in_array($ext,$vid)?'video':'image';
$allowed=array_merge($vid,$img);
if(!in_array($ext,$allowed)) json_response(['ok'=>false,'error'=>'invalid_file'],422);
$targetDir=dirname(__DIR__).'/uploads';if(!is_dir($targetDir)) mkdir($targetDir);
$name='ad_'.time().'_'.bin2hex(random_bytes(3)).'.'.$ext;
$path=$targetDir.'/'.$name;
if(!move_uploaded_file($f['tmp_name'],$path)) json_response(['ok'=>false,'error'=>'upload_failed'],500);
$stmt=$pdo->prepare("INSERT INTO ads(user_id,title,link_url,image_path,media_type,is_active) VALUES (?,?,?,?,?,?)");
$stmt->execute([$user['id'],$title,$link,$path,$type,$active]);
json_response(['ok'=>true]);
