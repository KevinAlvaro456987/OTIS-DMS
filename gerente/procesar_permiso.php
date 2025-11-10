<?php
session_start();
require '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'gerente') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $area_id = intval($_POST['area_id']);
    $carpeta_id = intval($_POST['carpeta_id']);
    $puede_ver = isset($_POST['ver']) ? 1 : 0;
    $puede_descargar = isset($_POST['descargar']) ? 1 : 0;
    $puede_imprimir = isset($_POST['imprimir']) ? 1 : 0;

    if ($area_id && $carpeta_id) {
        $query = "SELECT id FROM documentos WHERE carpeta_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $carpeta_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($doc = $result->fetch_assoc()) {
                $documento_id = intval($doc['id']);

                // Verificar si ya existe
                $check = $conn->prepare("SELECT id FROM permisos_area WHERE area_id=? AND documento_id=?");
                $check->bind_param("ii", $area_id, $documento_id);
                $check->execute();
                $exists = $check->get_result();

                if ($exists->num_rows > 0) {
                    $upd = $conn->prepare("UPDATE permisos_area SET puede_ver=?, puede_descargar=?, puede_imprimir=? WHERE area_id=? AND documento_id=?");
                    $upd->bind_param("iiiii", $puede_ver, $puede_descargar, $puede_imprimir, $area_id, $documento_id);
                    $upd->execute();
                    $upd->close();
                } else {
                    $ins = $conn->prepare("
                        INSERT INTO permisos_area (area_id, documento_id, carpeta_id, puede_ver, puede_descargar, puede_imprimir)
                        VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    $ins->bind_param("iiiiii", $area_id, $documento_id, $carpeta_id, $puede_ver, $puede_descargar, $puede_imprimir);
                    $ins->execute();
                    $ins->close();
                }

                // Registrar actividad
                $accion = "Asignó permisos a área ID $area_id sobre documento ID $documento_id: ver=$puede_ver, descargar=$puede_descargar, imprimir=$puede_imprimir";
                $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
                $stmtAct = $conn->prepare("INSERT INTO actividad (usuario_id, accion, ip) VALUES (?,?,?)");
                $stmtAct->bind_param("iss", $_SESSION['user_id'], $accion, $ip);
                $stmtAct->execute();
                $stmtAct->close();

                $check->close();
            }
        } else {
            // Crear permiso para carpeta vacía
            $ins = $conn->prepare("
                INSERT INTO permisos_area (area_id, documento_id, carpeta_id, puede_ver, puede_descargar, puede_imprimir)
                VALUES (?, NULL, ?, ?, ?, ?)
            ");
            $ins->bind_param("iiiii", $area_id, $carpeta_id, $puede_ver, $puede_descargar, $puede_imprimir);
            $ins->execute();
            $ins->close();
        }

        header("Location: permisos.php?ok=1");
        exit;
    } else {
        header("Location: permisos.php?error=invalid");
        exit;
    }
}
?>
