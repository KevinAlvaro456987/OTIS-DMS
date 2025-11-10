<?php
session_start();
require '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'usuario') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT accion, fecha FROM registro_actividad WHERE usuario_id = $user_id ORDER BY fecha DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro de Actividad</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card shadow p-4">
    <h3 class="text-primary mb-4">📜 Registro de Actividades</h3>
    <table class="table table-bordered">
      <thead class="table-dark"><tr><th>Acción</th><th>Fecha</th></tr></thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr><td><?= htmlspecialchars($row['accion']) ?></td><td><?= $row['fecha'] ?></td></tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <a href="usuario_dashboard.php" class="btn btn-secondary">⬅ Volver</a>
  </div>
</div>
</body>
</html>
