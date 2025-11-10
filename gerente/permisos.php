<?php
session_start();
require '../includes/db.php';

// Solo gerente
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'gerente') {
    header("Location: ../login.php");
    exit;
}

// Cargar áreas
$areas = $conn->query("SELECT id, nombre FROM areas ORDER BY nombre ASC")->fetch_all(MYSQLI_ASSOC);

// Cargar carpetas
$carpetas = $conn->query("SELECT id, nombre, ruta FROM carpetas ORDER BY ruta ASC")->fetch_all(MYSQLI_ASSOC);

// Cargar permisos actuales
$permisos = $conn->query("
    SELECT pa.id, a.nombre AS area, c.ruta AS carpeta,
           pa.puede_ver, pa.puede_descargar, pa.puede_imprimir
    FROM permisos_area pa
    INNER JOIN areas a ON pa.area_id = a.id
    INNER JOIN carpetas c ON pa.carpeta_id = c.id
    ORDER BY c.ruta ASC, a.nombre ASC
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Permisos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
<div class="container py-5">

<!-- FORMULARIO DE ASIGNACIÓN -->
<div class="card shadow p-4 mb-5">
<h2 class="text-center mb-4 text-primary">Asignar Permisos por Área</h2>
<form id="form-permisos" class="row g-3">
  <div class="col-md-6">
    <label class="form-label fw-bold">Área</label>
    <select name="area_id" class="form-select" required>
      <option value="">Seleccione un área</option>
      <?php foreach ($areas as $a): ?>
      <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nombre']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label fw-bold">Carpeta</label>
    <select name="carpeta_id" class="form-select" required>
      <option value="">Seleccione carpeta</option>
      <?php foreach ($carpetas as $c): ?>
      <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['ruta']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-12">
    <label class="form-label fw-bold">Permisos</label><br>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="checkbox" name="ver" value="1"> <label class="form-check-label">Ver</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="checkbox" name="descargar" value="1"> <label class="form-check-label">Descargar</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="checkbox" name="imprimir" value="1"> <label class="form-check-label">Imprimir</label>
    </div>
  </div>
  <div class="col-12 text-center">
    <button type="submit" class="btn btn-primary px-4">Guardar Permisos</button>
  </div>
</form>
</div>

<!-- TABLA DE PERMISOS -->
<div class="card shadow p-4">
<h3 class="text-center mb-4 text-success">Permisos Actuales</h3>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>Área</th>
<th>Carpeta</th>
<th>Ver</th>
<th>Descargar</th>
<th>Imprimir</th>
<th>Acciones</th>
</tr>
</thead>
<tbody>
<?php if(count($permisos) > 0): ?>
<?php foreach($permisos as $p): ?>
<tr data-id="<?= $p['id'] ?>">
<td><?= htmlspecialchars($p['area']) ?></td>
<td><?= htmlspecialchars($p['carpeta']) ?></td>
<td><?= $p['puede_ver'] ? '✅' : '❌' ?></td>
<td><?= $p['puede_descargar'] ? '✅' : '❌' ?></td>
<td><?= $p['puede_imprimir'] ? '✅' : '❌' ?></td>
<td>
<button class="btn btn-sm btn-warning editar">Editar</button>
<button class="btn btn-sm btn-danger eliminar">Eliminar</button>
</td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr><td colspan="6" class="text-center">No hay permisos asignados.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>

<script>
$(document).ready(function(){

  // EDITAR PERMISO INLINE
  $('.editar').click(function(){
    let row = $(this).closest('tr');
    let id = row.data('id');
    let ver = row.find('td:eq(2)').text() === '✅' ? 1 : 0;
    let descargar = row.find('td:eq(3)').text() === '✅' ? 1 : 0;
    let imprimir = row.find('td:eq(4)').text() === '✅' ? 1 : 0;

    // Rellenar el formulario
    $('#form-permisos select[name="area_id"]').val(id); // opcional: mapear correctamente si quieres
    $('#form-permisos select[name="carpeta_id"]').val(id);
    $('#form-permisos input[name="ver"]').prop('checked', ver == 1);
    $('#form-permisos input[name="descargar"]').prop('checked', descargar == 1);
    $('#form-permisos input[name="imprimir"]').prop('checked', imprimir == 1);
    $('html, body').animate({ scrollTop: 0 }, 'fast');
  });

  // ELIMINAR PERMISO
  $('.eliminar').click(function(){
    if(!confirm("¿Desea eliminar este permiso?")) return;
    let row = $(this).closest('tr');
    let id = row.data('id');
    $.post('eliminar_permiso.php', { id:id }, function(res){
      if(res === 'ok') row.remove();
      else alert('Error al eliminar');
    });
  });

});
</script>
</body>
</html>
