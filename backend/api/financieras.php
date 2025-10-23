<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
require_once __DIR__ . '/../config/db.php';
$input = json_decode(file_get_contents('php://input'), true) ?: [];
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? intval($_GET['id']) : null;
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
if ($method === 'GET' && $id) {
  $stmt = $pdo->prepare('SELECT * FROM financieras WHERE id = ?');
  $stmt->execute([$id]);
  $row = $stmt->fetch();
  if(!$row){ http_response_code(404); echo json_encode(['error'=>'Not found']); exit; }
  echo json_encode($row); exit;
}
if ($method === 'GET') {
  if($q !== ''){
    $stmt = $pdo->prepare('SELECT * FROM financieras WHERE nombre LIKE ? ORDER BY id DESC');
    $stmt->execute(['%'.$q.'%']);
  } else {
    $stmt = $pdo->query('SELECT * FROM financieras ORDER BY id DESC');
  }
  echo json_encode($stmt->fetchAll()); exit;
}
if ($method === 'POST') {
  $stmt = $pdo->prepare('INSERT INTO financieras (nombre, tipo, telefono, direccion, estado) VALUES (?,?,?,?,?)');
  $stmt->execute([
    $input['nombre'] ?? '',
    $input['tipo'] ?? 'Banco',
    $input['telefono'] ?? null,
    $input['direccion'] ?? null,
    $input['estado'] ?? 'activo'
  ]);
  $newId = $pdo->lastInsertId();
  $stmt = $pdo->prepare('SELECT * FROM financieras WHERE id = ?');
  $stmt->execute([$newId]);
  echo json_encode($stmt->fetch()); exit;
}
if ($method === 'PUT' && $id) {
  $stmt = $pdo->prepare('UPDATE financieras SET nombre=?, tipo=?, telefono=?, direccion=?, estado=? WHERE id=?');
  $stmt->execute([
    $input['nombre'] ?? '',
    $input['tipo'] ?? 'Banco',
    $input['telefono'] ?? null,
    $input['direccion'] ?? null,
    $input['estado'] ?? 'activo',
    $id
  ]);
  $stmt = $pdo->prepare('SELECT * FROM financieras WHERE id = ?');
  $stmt->execute([$id]);
  echo json_encode($stmt->fetch()); exit;
}
if ($method === 'DELETE' && $id) {
  $stmt = $pdo->prepare('DELETE FROM financieras WHERE id = ?');
  $stmt->execute([$id]);
  echo json_encode(['deleted'=>true]); exit;
}
http_response_code(405);
echo json_encode(['error'=>'Method Not Allowed']);
