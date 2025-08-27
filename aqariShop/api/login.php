<?php
// api/login.php
declare(strict_types=1);
require __DIR__.'/config.php';
require __DIR__.'/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  json_response(['ok'=>false,'error'=>'method_not_allowed'], 405);
}

$email = strtolower(field('email'));
$pass  = field('password');
if (!is_email($email)) json_response(['ok'=>false,'error'=>'invalid_email']);

try {
  $stmt = $pdo->prepare('SELECT id,role,first_name,last_name,email,password_hash 
                         FROM users WHERE email=? LIMIT 1');
  $stmt->execute([$email]);
  $u = $stmt->fetch();

  if (!$u || !password_verify($pass, $u['password_hash'])) {
    json_response(['ok'=>false,'error'=>'invalid_credentials'], 401);
  }

  $_SESSION['user'] = [
    'id'=>(int)$u['id'],
    'role'=> strtolower(trim($u['role'])), // ✅ نخزن lowercase role
    'first_name'=>$u['first_name'],
    'last_name'=>$u['last_name'],
    'email'=>$u['email'],
  ];

  json_response(['ok'=>true,'user'=>$_SESSION['user']]);
} catch (Throwable $e) {
  json_response(['ok'=>false,'error'=>'server_error','details'=>$e->getMessage()], 500);
}
