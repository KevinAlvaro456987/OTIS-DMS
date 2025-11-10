<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'usuario') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel del Usuario</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card shadow p-4">
    <h2 class="text-center mb-4 text-primary">Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?></h2>

    <div class="list-group">
      <a href="ver_documentos.php" class="list-group-item list-group-item-action">
        📄 Ver documentos de mi área
      </a>
      <a href="registro_actividad.php" class="list-group-item list-group-item-action">
        📜 Ver registro de actividades
      </a>
      <a href="../logout.php" class="list-group-item list-group-item-action text-danger">
        🚪 Cerrar sesión
      </a>
    </div>
  </div>
</div>

</body>
</html>
