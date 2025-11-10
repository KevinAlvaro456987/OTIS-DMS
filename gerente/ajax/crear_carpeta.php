<?php
// gerente/ajax/crear_carpeta.php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/funciones.php';
verificarRol('gerente');
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
if ($action === 'eliminar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    if ($id <= 0) { echo json_encode(['ok'=>false,'mensaje'=>'Id inválido']); exit; }
    // obtener ruta
    $stmt = $conn->prepare("SELECT ruta FROM carpetas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $ruta = $stmt->get_result()->fetch_assoc()['ruta'] ?? null;
    $stmt->close();

    if ($ruta) {
        $path = __DIR__ . '/../../' . $ruta;
        // intentar eliminar (solo si está vacía)
        if (is_dir($path)) {
            $files = array_diff(scandir($path), ['.','..']);
            if (count($files) > 0) {
                echo json_encode(['ok'=>false,'mensaje'=>'La carpeta no está vacía. Elimínela manualmente o borre su contenido primero.']);
                exit;
            } else {
                @rmdir($path);
            }
        }
    }

    $stmt = $conn->prepare("DELETE FROM carpetas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    logActividad($_SESSION['user_id'], "Eliminó carpeta ID: $id");
    echo json_encode(['ok'=>true,'mensaje'=>'Carpeta eliminada (si existía físicamente).']);
    exit;
}

// creación estándar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $padre_id = !empty($_POST['padre_id']) ? intval($_POST['padre_id']) : null;
    $usuario_id = $_SESSION['user_id'];

    if ($nombre === '') {
        echo json_encode(['ok'=>false,'mensaje'=>'Nombre vacío']);
        exit;
    }

    // obtener ruta padre
    if ($padre_id) {
        $stmt = $conn->prepare("SELECT ruta FROM carpetas WHERE id = ?");
        $stmt->bind_param("i",$padre_id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $ruta_padre = $res['ruta'] ?? 'uploads';
        $stmt->close();
    } else {
        $ruta_padre = 'uploads';
    }

    $ruta_final = rtrim($ruta_padre, '/') . '/' . preg_replace('/[\\\\\/]+/','_', $nombre);
    $fs_path = __DIR__ . '/../../' . $ruta_final;

    if (!is_dir($fs_path)) {
        if (!mkdir($fs_path, 0777, true)) {
            echo json_encode(['ok'=>false,'mensaje'=>'No se pudo crear la carpeta en el servidor.']);
            exit;
        }
    }

    $stmt = $conn->prepare("INSERT INTO carpetas (nombre, padre_id, ruta, creada_por) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sisi", $nombre, $padre_id, $ruta_final, $usuario_id);
    $stmt->execute();
    $new_id = $stmt->insert_id;
    $stmt->close();

    logActividad($usuario_id, "Creó carpeta ID $new_id ruta $ruta_final");
    echo json_encode(['ok'=>true,'mensaje'=>"Carpeta creada: $ruta_final"]);
    exit;
}

echo json_encode(['ok'=>false,'mensaje'=>'Acción no permitida']);
