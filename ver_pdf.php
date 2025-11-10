<?php
session_start();
require 'includes/db.php';

// Validar sesión
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit("No tienes permiso.");
}

$user_id = $_SESSION['user_id'];
$id_doc = intval($_GET['id'] ?? 0); // Cambié id_doc por id para consistencia
$descargar = isset($_GET['descargar']);
$raw = isset($_GET['raw']); // Para servir inline al visor

// Consulta documento y permisos del usuario
$sql = "
    SELECT d.ruta_archivo, d.nombre_original, d.tipo_archivo, p.ver, p.descargar, p.imprimir
    FROM documentos d
    LEFT JOIN permisos p ON d.id = p.id_documento AND p.id_usuario = ?
    WHERE d.id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $id_doc);
$stmt->execute();
$result = $stmt->get_result();
$doc = $result->fetch_assoc();

// Validaciones
if (!$doc) {
    http_response_code(404);
    exit("Documento no encontrado.");
}

if (!$doc['ver'] && !$descargar) {
    http_response_code(403);
    exit("No tienes permiso para ver este documento.");
}

$file = $doc['ruta_archivo'];
if (!file_exists($file)) {
    http_response_code(404);
    exit("Archivo físico no encontrado.");
}

// Configurar headers
header('Content-Type: ' . $doc['tipo_archivo']);

if ($descargar) {
    if (!$doc['descargar']) {
        http_response_code(403);
        exit("No tienes permiso de descarga.");
    }
    header('Content-Disposition: attachment; filename="' . basename($doc['nombre_original']) . '"');
} elseif (!$raw) {
    // Si NO es preview para visor, forzar mostrar inline
    header('Content-Disposition: inline; filename="' . basename($doc['nombre_original']) . '"');
}

// Leer archivo
readfile($file);
exit;
?>
