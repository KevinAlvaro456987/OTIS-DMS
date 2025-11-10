<?php
session_start();
require '../includes/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$logs = $conn->query("SELECT a.id, u.usuario, a.accion, a.ip, a.fecha
                      FROM actividad a
                      LEFT JOIN usuarios u ON a.usuario_id = u.id
                      ORDER BY a.fecha DESC LIMIT 100");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Actividad del Sistema</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
<div class="card shadow p-4">
<h2 class="text-center mb-4 text-primary">Actividad reciente</h2>
<table class="table table-striped">
<tr><th>Usuario</th><th>Acción</th><th>IP</th><th>Fecha</th></tr>
<?php while($l=$logs->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($l['usuario']) ?></td>
<td><?= htmlspecialchars($l['accion']) ?></td>
<td><?= htmlspecialchars($l['ip']) ?></td>
<td><?= $l['fecha'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</div>
</body>
</html>
