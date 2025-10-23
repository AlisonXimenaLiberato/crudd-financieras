<?php
header('Content-Type: application/json');
echo json_encode([
  'app' => 'CRUD Financieras Backend',
  'status' => 'ok',
  'time' => date('c')
]);
