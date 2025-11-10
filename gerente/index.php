<?php
// gerente/index.php
require_once __DIR__ . '/../includes/auth.php';
verificarRol('gerente');
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Estructura de carpetas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>.folder-tree{list-style:none;padding-left:0}.folder-item{padding:6px 8px;border-radius:6px;margin-bottom:4px;background:#fff;display:flex;align-items:center;justify-content:space-between}</style>
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Estructura de carpetas</h4>
    <a href="../gerente/crear_carpeta.php" class="btn btn-sm btn-success">➕ Nueva Carpeta</a>
  </div>

  <div id="arbol">
    <!-- Se cargará por AJAX -->
    <div class="text-muted">Cargando...</div>
  </div>
</div>

<script src="js/carpetas.js"></script>
</body>
</html>
