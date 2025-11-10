<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401); exit("No autenticado.");
}
$id_user = $_SESSION['user_id'];
if (!isset($_GET['id'])) {
    http_response_code(400); exit("Falta parámetro id.");
}
$id_doc = intval($_GET['id']);

// Buscar documento y permisos
$stmt = $pdo->prepare("
    SELECT d.ruta_archivo, d.nombre_original, p.ver
    FROM documentos d
    JOIN permisos p ON d.id = p.id_documento
    WHERE d.id = ? AND p.id_usuario = ? AND p.ver = 1
    LIMIT 1
");
$stmt->execute([$id_doc, $id_user]);
$doc = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doc) {
    http_response_code(403); exit("No tienes permiso o documento no existe.");
}

// La ruta en la base ya incluye "uploads/"
$rel = $doc['ruta_archivo'];
$baseDir = realpath(__DIR__ . '/uploads');
$abs = realpath(__DIR__ . '/' . $rel);
if (
    !$baseDir ||
    !$abs ||
    strpos($abs, $baseDir) !== 0 ||
    !is_file($abs) ||
    !is_readable($abs)
) {
    http_response_code(404); exit("Archivo no encontrado.");
}

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . basename($doc['nombre_original'] ?: $abs) . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

readfile($abs);
exit;