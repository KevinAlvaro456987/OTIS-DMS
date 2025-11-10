<?php
// gerente/crear_carpeta.php
require_once __DIR__ . '/../includes/auth.php';
verificarRol('gerente');
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Crear Carpeta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card p-4 shadow">
    <h5>Crear Carpeta / Subcarpeta</h5>
    <form id="formCarpeta">
      <div class="mb-3">
        <label>Nombre</label>
        <input name="nombre" id="nombre" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Carpeta padre (opcional)</label>
        <select name="padre_id" id="padre" class="form-select">
          <option value="">-- Ninguna (raíz) --</option>
        </select>
      </div>
      <button class="btn btn-primary">Crear</button>
      <a href="gerente_dashboard.php" class="btn btn-secondary ms-2">Volver</a>
    </form>
    <div id="msg" class="mt-3"></div>
  </div>
</div>

<script>
$(function(){
  // cargar opciones de carpeta padre
  $.getJSON('ajax/cargar_estructura.php', function(list){
    list.forEach(function(it){
      $('#padre').append($('<option>').val(it.id).text(it.ruta));
    });
  });

  $('#formCarpeta').on('submit', function(e){
    e.preventDefault();
    $.post('ajax/crear_carpeta.php', $(this).serialize(), function(resp){
      try {
        const j = JSON.parse(resp);
        if (j.ok) {
          Swal.fire('Hecho', j.mensaje, 'success');
          $('#formCarpeta')[0].reset();
        } else {
          Swal.fire('Error', j.mensaje, 'error');
        }
      } catch(e) {
        Swal.fire('Error', 'Respuesta inválida del servidor', 'error');
      }
    });
  });
});
</script>
</body>
</html>
