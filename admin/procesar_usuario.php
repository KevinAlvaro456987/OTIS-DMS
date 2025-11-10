<?php
session_start();
require '../includes/db.php';

// Solo el administrador puede registrar usuarios
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $ci = trim($_POST['ci']);
    $email = trim($_POST['email']);
    $rol = $_POST['rol'];
    $area_id = intval($_POST['area_id']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Validar campos requeridos
    if (empty($nombre) || empty($apellido) || empty($ci) || empty($email) || empty($password)) {
        header("Location: registrar_usuario.php?error=campos_vacios");
        exit;
    }

    // Verificar si el CI o el email ya existen
    $check = $conn->prepare("SELECT id FROM usuarios WHERE ci = ? OR email = ?");
    $check->bind_param("ss", $ci, $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        // Usuario duplicado
        header("Location: registrar_usuario.php?error=duplicado");
        exit;
    }

    $check->close();

    // Insertar usuario nuevo
    $stmt = $conn->prepare("
        INSERT INTO usuarios (nombre, apellido, ci, email, password, rol, area_id, activo)
        VALUES (?, ?, ?, ?, ?, ?, ?, 1)
    ");
    $stmt->bind_param("ssssssi", $nombre, $apellido, $ci, $email, $password, $rol, $area_id);

    if ($stmt->execute()) {
        header("Location: registrar_usuario.php?ok=1");
    } else {
        header("Location: registrar_usuario.php?error=sql");
    }

    $stmt->close();
    $conn->close();
}
?>
