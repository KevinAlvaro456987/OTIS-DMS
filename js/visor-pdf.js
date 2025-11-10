// Visor PDF Nativo en modal sin PDF.js
// Requiere: un div#modalPDFbg y un div#modalPDFcontent en tu HTML

/**
 * Abre el visor PDF nativo en un modal
 * @param {string} url - URL del PDF a mostrar (ej: 'stream_pdf.php?id=5')
 * @param {string} nombre - Nombre del documento para mostrar/título
 * @param {boolean} puedeImprimir - Permiso para imprimir
 * @param {boolean} puedeDescargar - Permiso para descargar
 */
function abrirVisorPDF(url, nombre, puedeImprimir, puedeDescargar) {
    // Prepara el contenido del visor
    let html = `
        <div style="padding:10px 16px;background:#0f1724;color:#fff;display:flex;justify-content:space-between;align-items:center;">
            <div>
                <b>${nombre}</b>
            </div>
            <div style="display:flex;gap:10px;">
                ${puedeImprimir ? `<button onclick="imprimirPDF('${url}')" title="Imprimir">🖨️</button>` : ''}
                ${puedeDescargar ? `<a href="${url}" download="${nombre}" title="Descargar"><button>⬇️</button></a>` : ''}
                <button onclick="cerrarVisorPDF()" title="Cerrar">❌</button>
            </div>
        </div>
        <div style="background:#212737;padding:0 0 16px 0">
            <iframe id="pdf-viewer-frame" src="${url}#toolbar=0&navpanes=0&scrollbar=1" 
                style="width:98%;height:70vh;border:none;display:block;margin:0 auto;background:#fff;" allow="autoplay"></iframe>
        </div>
    `;
    document.getElementById('modalPDFcontent').innerHTML = html;
    document.getElementById('modalPDFbg').style.display = 'block';
}

function cerrarVisorPDF() {
    document.getElementById('modalPDFbg').style.display = 'none';
    document.getElementById('modalPDFcontent').innerHTML = '';
}

function imprimirPDF(url) {
    // Abrir el PDF en ventana nueva y lanzar print
    let w = window.open(url, '_blank');
    if (w) {
        w.focus();
        w.print();
    } else {
        alert('Permite ventanas emergentes para imprimir el PDF.');
    }
}

// Cerrar visor al pulsar fondo oscuro
document.addEventListener('DOMContentLoaded', function(){
    const bg = document.getElementById('modalPDFbg');
    if(bg) bg.onclick = function(e){
        if(e.target === bg) cerrarVisorPDF();
    }
});