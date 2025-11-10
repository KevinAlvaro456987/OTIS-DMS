<?php
session_start();
require '../includes/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$areas = $conn->query("SELECT * FROM areas ORDER BY nombre ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Áreas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
<div class="card shadow p-4">
<h2 class="text-center text-primary mb-4">Gestión de Áreas</h2>
<form action="procesar_area.php" method="POST" class="d-flex mb-3">
<input type="text" name="nombre" placeholder="Nueva área..." class="form-control me-2" required>
<button class="btn btn-success">Agregar</button>
</form>
<table class="table table-bordered">
<tr><th>ID</th><th>Nombre</th><th>Acción</th></tr>
<?php while ($a = $areas->fetch_assoc()): ?>
<tr>
<td><?= $a['id'] ?></td>
<td><?= htmlspecialchars($a['nombre']) ?></td>
<td><a href="procesar_area.php?del=<?= $a['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</div>
</body>
</html>
