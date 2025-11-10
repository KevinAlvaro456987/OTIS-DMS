<?php
require '../includes/db.php';

// Obtener permisos de un documento para un usuario
function obtener_permisos($usuario_id, $documento_id) {
    global $conn;

    // Primero, ver permisos individuales
    $stmt = $conn->prepare("SELECT puede_ver, puede_descargar, puede_imprimir 
                            FROM permisos_usuario 
                            WHERE usuario_id=? AND documento_id=?");
    $stmt->bind_param("ii", $usuario_id, $documento_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        return $res->fetch_assoc();
    }

    // Si no tiene permisos individuales, usar los de su área
    $stmt = $conn->prepare("SELECT p.puede_ver, p.puede_descargar, p.puede_imprimir
                            FROM permisos_area p
                            JOIN usuarios u ON u.area_id = p.area_id
                            WHERE u.id=? AND p.documento_id=?");
    $stmt->bind_param("ii", $usuario_id, $documento_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        return $res->fetch_assoc();
    }

    // Por defecto, sin permisos
    return ['puede_ver'=>0, 'puede_descargar'=>0, 'puede_imprimir'=>0];
}
