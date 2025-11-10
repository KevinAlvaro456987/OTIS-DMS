// gerente/js/carpetas.js
$(function(){
  function construirArbol(items, parentId = null) {
    let html = '';
    items.filter(i => i.padre_id == parentId).forEach(i => {
      html += `<div class="folder-item">
                 <div><strong>📁 ${i.nombre}</strong><div class="text-muted small">${i.ruta}</div></div>
                 <div>
                   <button class="btn btn-sm btn-danger" onclick="eliminarCarpeta(${i.id})">Eliminar</button>
                 </div>
               </div>`;
      html += construirArbol(items, i.id);
    });
    return html;
  }

  window.cargarArbol = function(){
    $('#arbol').html('<div class="text-muted">Cargando...</div>');
    $.getJSON('ajax/cargar_estructura.php', function(data){
      if (!Array.isArray(data)) {
        $('#arbol').html('<div class="text-danger">Error cargando estructura</div>');
        return;
      }
      $('#arbol').html(construirArbol(data));
    });
  };

  window.eliminarCarpeta = function(id){
    Swal.fire({
      title: '¿Eliminar carpeta?',
      text: 'Se eliminarán su registro en la BD y la carpeta (si está vacía).',
      icon: 'warning',
      showCancelButton: true
    }).then(res => {
      if (!res.isConfirmed) return;
      $.post('ajax/crear_carpeta.php?action=eliminar', { id: id }, function(resp){
        try {
          const j = JSON.parse(resp);
          if (j.ok) {
            Swal.fire('Eliminado', j.mensaje, 'success');
            cargarArbol();
          } else {
            Swal.fire('Error', j.mensaje, 'error');
          }
        } catch(e) {
          Swal.fire('Error', 'Respuesta inválida', 'error');
        }
      });
    });
  };

  // cargar al inicio si estamos en la página de arbol
  if ($('#arbol').length) cargarArbol();
});
