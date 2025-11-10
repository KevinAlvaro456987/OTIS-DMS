<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel del Administrador</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card shadow p-4">
    <h2 class="text-center text-primary mb-4">Panel del Administrador</h2>

    <div class="list-group">
      <a href="usuarios.php" class="list-group-item list-group-item-action">👥 Gestionar usuarios</a>
      <a href="areas.php" class="list-group-item list-group-item-action">🏢 Gestionar áreas</a>
      <a href="actividad.php" class="list-group-item list-group-item-action">📊 Ver actividad del sistema</a>
      <a href="../logout.php" class="list-group-item list-group-item-action text-danger">🚪 Cerrar sesión</a>
    </div>
  </div>
</div>

</body>
</html>
