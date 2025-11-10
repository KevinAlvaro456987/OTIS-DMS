<?php
session_start();

// 🔒 Si no hay sesión, redirigir al login
if (empty($_SESSION['user_id']) || empty($_SESSION['rol'])) {
    header("Location: login.php");
    exit;
}

// 🚦 Redirección automática según rol
switch ($_SESSION['rol']) {
    case 'admin':
        header("Location: admin/admin_dashboard.php"); // o la ruta real que uses
        break;
    case 'gerente':
        header("Location: gerente/gerente_dashboard.php");
        break;
    case 'usuario':
        header("Location: usuario/usuario_dashboard.php");
        break;
    default:
        // En caso de rol inválido o manipulación de sesión
        session_unset();
        session_destroy();
        header("Location: login.php?error=rol_invalido");
        exit;
}
exit;
?>
