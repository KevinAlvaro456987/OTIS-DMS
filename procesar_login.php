<?php
session_start();
require 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ci = trim($_POST['ci']);
    $password = trim($_POST['password']);

    // Buscar usuario
    $stmt = $conn->prepare("SELECT id, nombre, rol, area_id, password FROM usuarios WHERE ci = ?");
    $stmt->bind_param("s", $ci);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // ✅ Verificar la contraseña (password_hash)
        if (password_verify($password, $user['password'])) {
            // Guardar sesión
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['rol'] = $user['rol'];
            $_SESSION['nombre'] = $user['nombre'];
            $_SESSION['area_id'] = $user['area_id']; // 🔑 CLAVE PARA FILTRAR DOCUMENTOS

            // Redirigir según el rol
            switch ($user['rol']) {
                case 'admin':
                    header("Location: admin/admin_dashboard.php");
                    break;
                case 'gerente':
                    header("Location: gerente/gerente_dashboard.php");
                    break;
                case 'usuario':
                    header("Location: usuario/usuario_dashboard.php");
                    break;
                default:
                    header("Location: login.php?error=rol_invalido");
                    break;
            }
            exit;

        } else {
            // Contraseña incorrecta
            header("Location: login.php?error=contraseña_incorrecta");
            exit;
        }
    } else {
        // Usuario no encontrado
        header("Location: login.php?error=usuario_no_encontrado");
        exit;
    }
}
?>
