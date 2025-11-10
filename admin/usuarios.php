<?php
session_start();
require '../includes/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$usuarios = $conn->query("
SELECT u.id, u.nombre, u.usuario, u.rol, a.nombre AS area
FROM usuarios u
LEFT JOIN areas a ON u.area_id = a.id
ORDER BY u.rol DESC, u.nombre ASC
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Usuarios</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
<div class="card shadow p-4">
<h2 class="text-center mb-4 text-primary">Usuarios registrados</h2>
<a href="crear_usuario.php" class="btn btn-success mb-3">➕ Nuevo usuario</a>

<table class="table table-bordered">
<thead class="table-primary">
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Usuario</th>
<th>Área</th>
<th>Rol</th>
<th>Acciones</th>
</tr>
</thead>
<tbody>
<?php while ($u = $usuarios->fetch_assoc()): ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= htmlspecialchars($u['nombre']) ?></td>
<td><?= htmlspecialchars($u['usuario']) ?></td>
<td><?= htmlspecialchars($u['area'] ?? '—') ?></td>
<td><?= htmlspecialchars($u['rol']) ?></td>
<td>
  <a href="editar_usuario.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-warning">✏️ Editar</a>
  <a href="eliminar_usuario.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro de eliminar este usuario?')">🗑️ Eliminar</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>
</body>
</html>
