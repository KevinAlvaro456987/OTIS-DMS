<?php
session_start();
require 'includes/db.php';

$user_id = $_SESSION['user_id'] ?? 0; // ID del usuario logueado

// Obtener carpetas donde el usuario tiene al menos 1 documento con permiso VER
$sql = "SELECT DISTINCT c.id, c.nombre, c.fecha_creacion
        FROM carpetas c
        JOIN documentos d ON d.id_carpeta = c.id
        JOIN permisos p ON p.id_documento = d.id
        WHERE p.id_usuario = ? AND p.ver = 1";
$stmt = $pdo->prepare($mysql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$carpetas = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Gestor de Documentos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Mis Carpetas</h2>
    <div class="list-group">
    <?php while ($carpeta = $carpetas->fetch_assoc()): ?>
        <a href="carpeta.php?id=<?= $carpeta['id'] ?>" class="list-group-item list-group-item-action">
            <?= htmlspecialchars($carpeta['nombre']) ?> <span class="text-muted">(creada: <?= $carpeta['fecha_creacion'] ?>)</span>
        </a>
    <?php endwhile; ?>
    </div>
</div>
</body>
</html>