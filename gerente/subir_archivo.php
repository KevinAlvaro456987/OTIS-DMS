<?php
// gerente/subir_archivo.php
require_once __DIR__ . '/../includes/auth.php';
verificarRol('gerente');
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Subir PDF</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card p-4 shadow">
    <h5>Subir PDF</h5>
    <form id="formSubir" enctype="multipart/form-data">
      <div class="mb-3">
        <label>Seleccionar carpeta destino</label>
        <select name="carpeta_id" id="carpeta_id" class="form-select" required>
          <option value="">-- Seleccione --</option>
        </select>
      </div>
      <div class="mb-3">
        <label>Archivo (PDF)</label>
        <input type="file" name="pdf" accept="application/pdf" class="form-control" required>
      </div>
      <button class="btn btn-primary">Subir</button>
      <a href="gerente_dashboard.php" class="btn btn-secondary ms-2">Volver</a>
    </form>
  </div>
</div>

<script>
$(function(){
  $.getJSON('ajax/cargar_estructura.php', function(list){
    list.forEach(function(it){
      $('#carpeta_id').append($('<option>').val(it.id).text(it.ruta));
    });
  });

  $('#formSubir').on('submit', function(e){
    e.preventDefault();
    var fd = new FormData(this);
    $.ajax({
      url: 'ajax/subir_archivo.php',
      type: 'POST',
      data: fd,
      contentType: false,
      processData: false,
      success: function(resp){
        try {
          const j = JSON.parse(resp);
          if (j.ok) Swal.fire('OK', j.mensaje, 'success');
          else Swal.fire('Error', j.mensaje, 'error');
        } catch(e){
          Swal.fire('Error','Respuesta inválida','error');
        }
      }
    });
  });
});
</script>
</body>
</html>
