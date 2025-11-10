<?php
// gerente/ajax/subir_archivo.php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/funciones.php';
verificarRol('gerente');
header('Content-Type: application/json');

// Validaciones básicas
$carpeta_id = intval($_POST['carpeta_id'] ?? 0);
if ($carpeta_id <= 0) {
    echo json_encode(['ok'=>false,'mensaje'=>'Seleccione carpeta destino']);
    exit;
}

if (!isset($_FILES['pdf'])) {
    echo json_encode(['ok'=>false,'mensaje'=>'Archivo no enviado']);
    exit;
}

$file = $_FILES['pdf'];
if ($file['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['ok'=>false,'mensaje'=>'Error al subir archivo']);
    exit;
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);
if ($mime !== 'application/pdf') {
    echo json_encode(['ok'=>false,'mensaje'=>'Solo archivos PDF permitidos']);
    exit;
}

// obtener ruta de la carpeta destino
$stmt = $conn->prepare("SELECT ruta FROM carpetas WHERE id = ?");
$stmt->bind_param("i", $carpeta_id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$res) {
    echo json_encode(['ok'=>false,'mensaje'=>'Carpeta destino no encontrada']);
    exit;
}
$ruta = $res['ruta'];
$dst_dir = __DIR__ . '/../../' . $ruta;
if (!is_dir($dst_dir)) mkdir($dst_dir, 0777, true);

// nombre seguro
$nombre_original = basename($file['name']);
$nombre_seguro = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $nombre_original);

// evitar sobrescribir: agregar timestamp si existe
$target = $dst_dir . '/' . $nombre_seguro;
if (file_exists($target)) {
    $nombre_seguro = time() . '_' . $nombre_seguro;
    $target = $dst_dir . '/' . $nombre_seguro;
}

if (!move_uploaded_file($file['tmp_name'], $target)) {
    echo json_encode(['ok'=>false,'mensaje'=>'No se pudo mover el archivo']);
    exit;
}

// registrar en tabla documentos
$ruta_relativa = $ruta . '/' . $nombre_seguro;
$stmt = $conn->prepare("INSERT INTO documentos (carpeta_id, nombre_archivo, ruta_archivo, tipo, subido_por) VALUES (?, ?, ?, 'pdf', ?)");
$stmt->bind_param("issi", $carpeta_id, $nombre_seguro, $ruta_relativa, $_SESSION['user_id']);
$stmt->execute();

logActividad($_SESSION['user_id'], "Subió archivo $nombre_seguro a carpeta ID $carpeta_id");
echo json_encode(['ok'=>true,'mensaje'=>'Archivo subido correctamente']);
