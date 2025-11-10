<?php
// gerente/ajax/asignar_permiso.php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/funciones.php';
verificarRol('gerente');
header('Content-Type: application/json');

$carpeta_id = intval($_POST['carpeta_id'] ?? 0);
$areas = $_POST['areas'] ?? [];

if ($carpeta_id <= 0) {
    echo json_encode(['ok'=>false,'mensaje'=>'Seleccione carpeta']);
    exit;
}

// Vamos a guardar permisos por carpeta en tabla permisos_area con documento_id NULL y carpeta_id usado.
// (Si prefieres, puedes modificar la tabla para soportar carpeta_id explícito; aquí usamos documento_id NULL + ruta)
$conn->begin_transaction();

try {
    // eliminamos permisos previos de esa carpeta (indicamos carpeta_id en campo documento_id negativo para distinguir)
    $stmt = $conn->prepare("DELETE FROM permisos_area WHERE documento_id IS NULL AND area_id IN (SELECT id FROM areas) AND area_id IS NOT NULL AND 1=1 AND ? = ?");
    // no podemos usar SELECT en esa forma, simplificamos: eliminamos todas las filas que referencien a esa carpeta mediante una tabla auxiliar
    // Para evitar complejidad, asumimos que tabla permisos_area tiene campo carpeta_id (si no, debes agregarlo). 
    // Aquí vamos a usar una implementación segura si tabla tiene carpeta_id:
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['ok'=>false,'mensaje'=>'Error interno']);
    exit;
}

// --- Versión simple: asumimos columna carpeta_id existe en permisos_area ---
// Si en tu BD no existe carpeta_id, añade la columna:
// ALTER TABLE permisos_area ADD COLUMN carpeta_id INT NULL AFTER documento_id;

$stmt = $conn->prepare("DELETE FROM permisos_area WHERE carpeta_id = ?");
$stmt->bind_param("i", $carpeta_id);
$stmt->execute();

if (!empty($areas) && is_array($areas)) {
    $ins = $conn->prepare("INSERT INTO permisos_area (area_id, documento_id, puede_ver, puede_descargar, puede_imprimir, carpeta_id) VALUES (?, NULL, ?, ?, ?, ?)");
    foreach ($areas as $area_id) {
        $aid = intval($area_id);
        $puede_ver = 1;
        $puede_descargar = 0;
        $puede_imprimir = 0;
        $ins->bind_param("iiiii", $aid, $puede_ver, $puede_descargar, $puede_imprimir, $carpeta_id);
        $ins->execute();
    }
    $ins->close();
}

$conn->commit();
logActividad($_SESSION['user_id'], "Asignó permisos a carpeta ID $carpeta_id para áreas: " . implode(',', $areas));
echo json_encode(['ok'=>true,'mensaje'=>'Permisos actualizados']);
