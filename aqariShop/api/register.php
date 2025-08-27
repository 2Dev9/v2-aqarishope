<?php
declare(strict_types=1);
require __DIR__.'/config.php';
require __DIR__.'/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  json_response(['ok'=>false,'error'=>'method_not_allowed'],405);
}

$role = field('role');
$first = field('first_name');
$last  = field('last_name');
$email = strtolower(field('email'));
$phone = field('phone');
$city  = field('city');
$pass  = field('password');

if (!in_array($role,['seller','buyer','ads_admin'],true)) {
  json_response(['ok'=>false,'error'=>'invalid_role'],422);
}
if (!$first || !$last) json_response(['ok'=>false,'error'=>'name_required'],422);
if (!$email) json_response(['ok'=>false,'error'=>'email_required'],422);
if (!filter_var($email,FILTER_VALIDATE_EMAIL)) json_response(['ok'=>false,'error'=>'invalid_email'],422);
if (!$pass || strlen($pass)<6) json_response(['ok'=>false,'error'=>'weak_password'],422);

try {
  $stmt=$pdo->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
  $stmt->execute([$email]);
  if($stmt->fetch()) json_response(['ok'=>false,'error'=>'email_exists']);
  $hash=password_hash($pass,PASSWORD_DEFAULT);
  $stmt=$pdo->prepare('INSERT INTO users (role,first_name,last_name,email,phone,city,password_hash) VALUES (?,?,?,?,?,?,?)');
  $stmt->execute([$role,$first,$last,$email,$phone,$city,$hash]);
  json_response(['ok'=>true,'message'=>'registered']);
}catch(Throwable $e){
  json_response(['ok'=>false,'error'=>'server_error','details'=>$e->getMessage()],500);
}
