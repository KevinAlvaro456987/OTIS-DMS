<?php
// includes/funciones.php
require_once __DIR__ . '/db.php';

// Genera usuario: primera inicial del primer nombre + primer apellido, en minúsculas.
// Si ya existe, añade un número incremental.
function generarUsuario($nombreCompleto) {
    global $conn;
    $parts = preg_split('/\s+/', trim($nombreCompleto));
    if (count($parts) < 2) {
        $base = strtolower(substr($parts[0],0,1));
    } else {
        $base = strtolower(substr($parts[0],0,1) . $parts[count($parts)-1]);
    }
    $base = preg_replace('/[^a-z0-9]/', '', $base);
    $usuario = $base;
    $i = 1;
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
    while (true) {
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows === 0) break;
        $usuario = $base . $i;
        $i++;
    }
    $stmt->close();
    return $usuario;
}

// Registra actividad en la tabla actividad
function logActividad($usuario_id, $accion) {
    global $conn;
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $stmt = $conn->prepare("INSERT INTO actividad (usuario_id, accion, ip) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $usuario_id, $accion, $ip);
    $stmt->execute();
    $stmt->close();
}

function registrarActividad($conn, $usuario_id, $accion) {
    $stmt = $conn->prepare("INSERT INTO registro_actividad (usuario_id, accion, fecha) VALUES (?, ?, NOW())");
    $stmt->bind_param("is", $usuario_id, $accion);
    $stmt->execute();
}
