<?php
session_start();
require '../includes/db.php';
require 'includes/funciones.php';

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'usuario') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Traer el area del usuario
$stmt_area = $conn->prepare("SELECT area_id FROM usuarios WHERE id = ?");
$stmt_area->bind_param("i", $user_id);
$stmt_area->execute();
$res_area = $stmt_area->get_result();
if ($res_area->num_rows === 0) {
    die("⚠️ No se pudo determinar el área del usuario. Contacte al administrador.");
}
$area_id = $res_area->fetch_assoc()['area_id'];

// Obtener documentos que el área o el usuario puede ver
$query = "
SELECT DISTINCT d.id, d.titulo, d.nombre_archivo, d.ruta_archivo, c.nombre AS carpeta
FROM documentos d
JOIN carpetas c ON d.carpeta_id = c.id
LEFT JOIN permisos_area pa ON pa.documento_id = d.id AND pa.area_id = ?
LEFT JOIN permisos_usuario pu ON pu.documento_id = d.id AND pu.usuario_id = ?
WHERE (pa.puede_ver = 1 OR pu.puede_ver = 1)
ORDER BY d.fecha_subida DESC
";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $area_id, $user_id);
$stmt->execute();
$docs = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mis Documentos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="text-center mb-4 text-primary">📂 Documentos de mi Área</h2>

  <?php if($docs->num_rows > 0): ?>
    <div class="table-responsive">
      <table class="table table-striped table-bordered text-center">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Título</th>
            <th>Archivo</th>
            <th>Carpeta</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php while($doc = $docs->fetch_assoc()): 
            $permisos = obtener_permisos($user_id, $doc['id']);
        ?>
          <tr>
            <td><?= $doc['id'] ?></td>
            <td><?= htmlspecialchars($doc['titulo'] ?: $doc['nombre_archivo']) ?></td>
            <td><?= htmlspecialchars($doc['nombre_archivo']) ?></td>
            <td><?= htmlspecialchars($doc['carpeta']) ?></td>
            <td>
              <?php if($permisos['puede_ver']): ?>
                <a href="visor_pdf.php?id=<?= $doc['id'] ?>" class="btn btn-primary btn-sm">Ver PDF</a>
              <?php endif; ?>
              <?php if($permisos['puede_descargar']): ?>
                <a href="descargar.php?id=<?= $doc['id'] ?>" class="btn btn-success btn-sm">Descargar</a>
              <?php endif; ?>
              <?php if($permisos['puede_imprimir']): ?>
                <a href="visor.php?id=<?= $doc['id'] ?>&imprimir=1" class="btn btn-warning btn-sm" target="_blank">Imprimir</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="alert alert-info text-center">No hay documentos disponibles en tu área.</div>
  <?php endif; ?>
</div>
</body>
</html>
