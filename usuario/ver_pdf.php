<?php
session_start();
require '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    die("Acceso denegado");
}

$usuario_id = $_SESSION['user_id'];
$documento_id = intval($_GET['id'] ?? 0);

if (!$documento_id) {
    die("Documento no especificado");
}

// Verificar permisos: primero permisos de usuario, luego por área
$stmt = $conn->prepare("
    SELECT d.ruta_archivo
    FROM documentos d
    LEFT JOIN permisos_usuario pu ON pu.documento_id = d.id AND pu.usuario_id = ?
    LEFT JOIN usuarios u ON u.id = ?
    LEFT JOIN permisos_area pa ON pa.documento_id = d.id AND pa.area_id = u.area_id
    WHERE d.id = ? AND ((pu.puede_ver = 1) OR (pa.puede_ver = 1))
    LIMIT 1
");
$stmt->bind_param("iii", $usuario_id, $usuario_id, $documento_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("No tiene permiso para ver este documento.");
}

$row = $result->fetch_assoc();
$ruta_pdf = $row['ruta_archivo'];

// Registrar actividad
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$accion = "Visualizó documento ID: $documento_id";
$act = $conn->prepare("INSERT INTO actividad (usuario_id, accion, ip) VALUES (?, ?, ?)");
$act->bind_param("iss", $usuario_id, $accion, $ip);
$act->execute();
$act->close();

// Enviar PDF al navegador
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="'.basename($ruta_pdf).'"');
header('Content-Transfer-Encoding: binary');
header('Accept-Ranges: bytes');
@readfile($ruta_pdf);
exit;
?>
