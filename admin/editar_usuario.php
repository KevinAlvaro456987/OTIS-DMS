<?php
session_start();
require '../includes/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = intval($_GET['id']);
$res = $conn->query("SELECT * FROM usuarios WHERE id=$id");
$usuario = $res->fetch_assoc();
$areas = $conn->query("SELECT id, nombre FROM areas ORDER BY nombre ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Usuario</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
<div class="card shadow p-4">
<h2 class="text-center mb-4 text-primary">Editar Usuario</h2>

<form method="POST" action="procesar_usuario.php" class="row g-3">
<input type="hidden" name="id" value="<?= $usuario['id'] ?>">

<div class="col-md-6">
<label class="form-label">Nombre completo</label>
<input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
</div>

<div class="col-md-6">
<label class="form-label">Área</label>
<select name="area_id" class="form-select" required>
<?php while ($a = $areas->fetch_assoc()): ?>
<option value="<?= $a['id'] ?>" <?= $a['id']==$usuario['area_id']?'selected':'' ?>>
<?= htmlspecialchars($a['nombre']) ?>
</option>
<?php endwhile; ?>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Rol</label>
<select name="rol" class="form-select">
<option value="usuario" <?= $usuario['rol']=='usuario'?'selected':'' ?>>Trabajador</option>
<option value="gerente" <?= $usuario['rol']=='gerente'?'selected':'' ?>>Gerente</option>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Restablecer contraseña (opcional)</label>
<input type="password" name="nueva_password" class="form-control">
</div>

<div class="col-12 text-center">
<button class="btn btn-primary px-4">Actualizar</button>
</div>
</form>
</div>
</div>
</body>
</html>
