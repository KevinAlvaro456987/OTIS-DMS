<?php
session_start();
require '../includes/db.php';

// Solo administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Cargar áreas
$areas = $conn->query("SELECT id, nombre FROM areas ORDER BY nombre ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registrar Usuario - DMS OTIS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { background-color: #f8f9fa; }
  .card { border-radius: 15px; }
</style>
</head>
<body>

<div class="container py-5">
  <div class="card shadow p-4">
    <h2 class="text-center text-primary mb-4">Registro de nuevo usuario</h2>

    <!-- Alertas -->
    <?php if (isset($_GET['ok'])): ?>
      <div class="alert alert-success">✅ Usuario registrado correctamente.</div>
    <?php elseif (isset($_GET['error'])): ?>
      <?php if ($_GET['error'] === 'duplicado'): ?>
        <div class="alert alert-danger">⚠️ El CI o correo ya está registrado.</div>
      <?php elseif ($_GET['error'] === 'campos_vacios'): ?>
        <div class="alert alert-warning">⚠️ Todos los campos son obligatorios.</div>
      <?php else: ?>
        <div class="alert alert-danger">❌ Error al registrar el usuario.</div>
      <?php endif; ?>
    <?php endif; ?>

    <form method="POST" action="procesar_usuario.php" class="row g-3 needs-validation" novalidate>

      <div class="col-md-6">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" required>
        <div class="invalid-feedback">Ingrese el nombre.</div>
      </div>

      <div class="col-md-6">
        <label class="form-label">Apellido</label>
        <input type="text" name="apellido" class="form-control" required>
        <div class="invalid-feedback">Ingrese el apellido.</div>
      </div>

      <div class="col-md-6">
        <label class="form-label">CI</label>
        <input type="text" name="ci" class="form-control" required>
        <div class="invalid-feedback">Ingrese el número de CI.</div>
      </div>

      <div class="col-md-6">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="email" class="form-control" required>
        <div class="invalid-feedback">Ingrese un correo válido.</div>
      </div>

      <div class="col-md-6">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" required minlength="6">
        <div class="invalid-feedback">La contraseña debe tener al menos 6 caracteres.</div>
      </div>

      <div class="col-md-6">
        <label class="form-label">Área</label>
        <select name="area_id" class="form-select" required>
          <option value="">Seleccione un área</option>
          <?php while ($a = $areas->fetch_assoc()): ?>
            <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nombre']) ?></option>
          <?php endwhile; ?>
        </select>
        <div class="invalid-feedback">Seleccione un área.</div>
      </div>

      <div class="col-md-6">
        <label class="form-label">Rol</label>
        <select name="rol" class="form-select" required>
          <option value="usuario">Trabajador</option>
          <option value="gerente">Gerente</option>
        </select>
        <div class="invalid-feedback">Seleccione un rol.</div>
      </div>

      <div class="col-12 text-center">
        <button type="submit" class="btn btn-success px-4">💾 Registrar usuario</button>
        <a href="dashboard.php" class="btn btn-secondary px-4">↩ Volver</a>
      </div>

    </form>
  </div>
</div>

<script>
// Validación visual Bootstrap
(() => {
  'use strict';
  const forms = document.querySelectorAll('.needs-validation');
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})();
</script>

</body>
</html>
