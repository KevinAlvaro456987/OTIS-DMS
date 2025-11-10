<?php
// gerente/gerente_dashboard.php
require_once __DIR__ . '/../includes/auth.php';
verificarRol('gerente');
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Panel del Gerente</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card shadow p-4">
    <h2 class="text-center mb-4 text-primary">Panel del Gerente</h2>

    <div class="list-group">
      <a href="index.php" class="list-group-item list-group-item-action">📁 Ver estructura de carpetas</a>
      <a href="crear_carpeta.php" class="list-group-item list-group-item-action">➕ Crear carpeta o subcarpeta</a>
      <a href="subir_archivo.php" class="list-group-item list-group-item-action">⬆️ Subir archivos PDF</a>
      <a href="permisos.php" class="list-group-item list-group-item-action">🔒 Asignar permisos</a>
      <a href="../logout.php" class="list-group-item list-group-item-action text-danger">🚪 Cerrar sesión</a>
    </div>
  </div>
</div>
</body>
</html>
