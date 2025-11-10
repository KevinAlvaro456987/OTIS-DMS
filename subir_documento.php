<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'encargado') {
    die("❌ Acceso denegado.");
}

$mensaje = "";

// Obtener carpetas del encargado
$stmt = $pdo->prepare("SELECT * FROM carpetas WHERE id_encargado = ?");
$stmt->execute([$_SESSION['user_id']]);
$carpetas = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_carpeta = $_POST['id_carpeta'] ?? null;
    $id_encargado = $_SESSION['user_id'];

    // ✅ Verificar que se haya seleccionado un archivo
    if (!empty($_FILES['documento']['name'])) {
        $nombreOriginal = $_FILES['documento']['name'];
        $tipo = $_FILES['documento']['type'];
        $tmp = $_FILES['documento']['tmp_name'];

        // ✅ Crear carpeta de destino si no existe
        $carpetaDestino = __DIR__ . '/uploads/';
        if (!file_exists($carpetaDestino)) {
            mkdir($carpetaDestino, 0777, true);
        }

        // ✅ Generar nombre único y ruta completa
        $nombreSeguro = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $nombreOriginal);
        $nombreFinal = time() . '_' . $nombreSeguro;
        $rutaCompleta = $carpetaDestino . $nombreFinal;
        $rutaRelativa = 'uploads/' . $nombreFinal; // lo que se guarda en la BD

        // ✅ Mover archivo subido
        if (move_uploaded_file($tmp, $rutaCompleta)) {

            // Guardar registro en la BD
            $stmt = $pdo->prepare("INSERT INTO documentos 
                (nombre_original, ruta_archivo, tipo_archivo, id_carpeta, id_encargado, fecha_subida)
                VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$nombreOriginal, $rutaRelativa, $tipo, $id_carpeta, $id_encargado]);

            $mensaje = "✅ Documento subido correctamente.";
        } else {
            $mensaje = "❌ Error al mover el archivo. Verifica permisos de la carpeta '/uploads'.";
        }
    } else {
        $mensaje = "⚠️ Selecciona un archivo antes de subir.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Subir Documento - DMS</title>
<style>
body { font-family: Arial; background-color:#f4f6f9; margin:40px; }
form { background:#fff; padding:20px; border-radius:10px; width:450px; margin:auto; box-shadow:0 0 10px rgba(0,0,0,0.1); }
label { font-weight:bold; display:block; margin-top:10px; }
input, select { width:100%; padding:8px; border:1px solid #ccc; border-radius:5px; }
button { margin-top:15px; background:#007bff; color:white; border:none; padding:10px; border-radius:5px; width:100%; cursor:pointer; }
button:hover { background:#0056b3; }
p.msg { text-align:center; font-weight:bold; }
</style>
</head>
<body>

<h2 style="text-align:center;">Subir Documento</h2>
<?php if ($mensaje): ?><p class="msg"><?= htmlspecialchars($mensaje) ?></p><?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Seleccionar carpeta:</label>
    <select name="id_carpeta" required>
        <option value="">-- Seleccione --</option>
        <?php foreach ($carpetas as $c): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
        <?php endforeach; ?>
    </select>

    <label>Seleccionar documento:</label>
    <input type="file" name="documento" required>

    <button type="submit">Subir Documento</button>
</form>

<br>
<div style="text-align:center;">
    <a href="dashboard.php">← Volver al panel</a>
</div>

</body>
</html>
