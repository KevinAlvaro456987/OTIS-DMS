<?php
// gerente/ajax/cargar_estructura.php
require_once __DIR__ . '/../../includes/db.php';
header('Content-Type: application/json');

$list = [];
$res = $conn->query("SELECT id, nombre, padre_id, ruta FROM carpetas ORDER BY ruta ASC");
while ($r = $res->fetch_assoc()) {
    $list[] = $r;
}
echo json_encode($list);
