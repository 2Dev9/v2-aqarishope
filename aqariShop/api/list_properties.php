<?php
// api/list_properties.php
declare(strict_types=1);
require __DIR__.'/config.php';
require __DIR__.'/helpers.php';

$type   = isset($_GET['type']) ? trim((string)$_GET['type']) : '';
$search = isset($_GET['q'])    ? trim((string)$_GET['q'])    : '';

$sql = "SELECT p.id, p.title, p.description, p.type, p.price, p.city,
               p.bedrooms, p.bathrooms, p.area, p.image_path, p.created_at,
               u.first_name, u.last_name, u.phone
        FROM properties p
        JOIN users u ON u.id = p.user_id";
$where = [];
$args = [];

if ($type !== '' && in_array($type, ['sale','rent','land','commercial'], true)) {
  $where[] = 'p.type = ?';
  $args[]  = $type;
}
if ($search !== '') {
  $where[] = '(p.title LIKE ? OR p.description LIKE ? OR p.city LIKE ?)';
  $args[]  = "%$search%"; $args[] = "%$search%"; $args[] = "%$search%";
}

if ($where) $sql .= ' WHERE '.implode(' AND ', $where);
$sql .= ' ORDER BY p.created_at DESC LIMIT 100';

$stmt = $pdo->prepare($sql);
$stmt->execute($args);
$rows = $stmt->fetchAll();

// Build image URLs
foreach ($rows as &$r) {
  $r['image_url'] = $r['image_path'] ? ('../uploads/'.basename($r['image_path'])) : null;
}

json_response(['ok'=>true,'items'=>$rows]);
