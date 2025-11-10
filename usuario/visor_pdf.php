<?php
session_start();
require '../includes/db.php';
require 'includes/funciones.php';

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'usuario') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$doc_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT nombre_archivo, ruta_archivo FROM documentos WHERE id=?");
$stmt->bind_param("i", $doc_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    die("Documento no encontrado");
}

$doc = $res->fetch_assoc();

// Verificar permisos
$permisos = obtener_permisos($user_id, $doc_id);
if (!$permisos['puede_ver']) {
    die("No tienes permiso para ver este documento");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Visor PDF</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfobject/2.2.10/pdfobject.min.js"></script>
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="text-center mb-4 text-primary"><?= htmlspecialchars($doc['nombre_archivo']) ?></h2>
  <div id="pdfViewer" style="height: 80vh; border:1px solid #ccc;"></div>

  <?php if($permisos['puede_descargar']): ?>
    <div class="text-center mt-3">
      <a href="<?= $doc['ruta_archivo'] ?>" download class="btn btn-success">Descargar PDF</a>
    </div>
  <?php endif; ?>

    <script>
        // Variable JavaScript con la ruta correcta
        var pdfUrl = "../<?= $doc['ruta_archivo'] ?>"; // Ajusta según tu estructura
        PDFObject.embed(pdfUrl, "#pdfViewer", {height: "100%"});
    </script>
</div>
</body>
</html>
