<?php
// api/helpers.php
declare(strict_types=1);

function json_response($data, int $code = 200): void {
  http_response_code($code);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($data, JSON_UNESCAPED_UNICODE);
  exit;
}

function field(string $name): string {
  return isset($_POST[$name]) ? trim((string)$_POST[$name]) : '';
}

function is_email(string $email): bool {
  return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function current_user(): ?array {
  return $_SESSION['user'] ?? null;
}

function require_login(): array {
  $u = current_user();
  if (!$u) json_response(['ok'=>false,'error'=>'auth_required'], 401);
  return $u;
}

function require_seller(): array {
  $u = require_login();
  if (($u['role'] ?? '') !== 'seller') {
    json_response(['ok'=>false,'error'=>'seller_only'], 403);
  }
  return $u;
}


function require_ads_admin(): array {
  $u = require_login();
  if (($u['role'] ?? '') !== 'ads_admin') {
    json_response(['ok'=>false,'error'=>'ads_admin_only'],403);
  }
  return $u;
}
