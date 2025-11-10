<?php
session_start();
require 'includes/db.php';

$user_id = $_SESSION['user_id'];
$id_carpeta = intval($_GET['id'] ?? 0);

// Consulta documentos con permisos, usuario que subió y formatea permisos en texto
$sql = "SELECT d.*, p.ver, p.descargar, p.imprimir,
               u.nombre as registrado_por, d.fecha_subida
        FROM documentos d
        JOIN permisos p ON p.id_documento = d.id
        JOIN usuarios u ON d.id_encargado = u.id
        WHERE d.id_carpeta = ? AND p.id_usuario = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_carpeta, $user_id]);
$docs = $stmt->fetchAll();

$stmt2 = $pdo->prepare("SELECT nombre FROM carpetas WHERE id = ?");
$stmt2->execute([$id_carpeta]);
$carpeta = $stmt2->fetch();

function permisos_texto($doc) {
    $ps = [];
    if ($doc['ver']) $ps[] = "Ver";
    if ($doc['descargar']) $ps[] = "Descargar";
    if ($doc['imprimir']) $ps[] = "Imprimir";
    return implode(", ", $ps);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Carpeta: <?= htmlspecialchars($carpeta['nombre']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        #pdf-canvas { border: 1px solid #444; background: #333; display: block; margin: auto; }
        .pdf-toolbar { text-align: center; margin-bottom: 10px; }
        .accordion-button:not(.collapsed) { background-color: #e1e7ef; }
        .badge-permisos { background: #2d6a4f; }
    </style>
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-4">Carpeta: <span class="text-primary"><?= htmlspecialchars($carpeta['nombre']) ?></span></h2>
    <a href="index.php" class="btn btn-outline-secondary mb-3">← Volver a carpetas</a>
    <div class="accordion" id="docAccordion">
        <?php foreach($docs as $i => $doc): ?>
        <div class="accordion-item">
            <h2 class="accordion-header" id="heading<?= $i ?>">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $i ?>">
                    <?= htmlspecialchars($doc['nombre_original']) ?>
                    <span class="ms-2 badge badge-permisos"><?= permisos_texto($doc) ?></span>
                </button>
            </h2>
            <div id="collapse<?= $i ?>" class="accordion-collapse collapse" data-bs-parent="#docAccordion">
                <div class="accordion-body bg-white">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <ul class="list-unstyled mb-2">
                                <li><b>Registrado por:</b> <?= htmlspecialchars($doc['registrado_por']) ?></li>
                                <li><b>Fecha subida:</b> <?= $doc['fecha_subida'] ?></li>
                                <li><b>Permisos:</b> <?= permisos_texto($doc) ?></li>
                            </ul>
                        </div>
                        <div class="col-md-4 text-end">
                            <?php if ($doc['ver']): ?>
                                <button class="btn btn-primary btn-sm" onclick="verPDF(<?= $doc['id'] ?>, <?= $doc['descargar'] ? 'true' : 'false' ?>, <?= $doc['imprimir'] ? 'true' : 'false' ?>)">Vista previa</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($docs)): ?>
        <div class="alert alert-warning mt-4">No tienes documentos asignados en esta carpeta.</div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Visor PDF personalizado -->
<div class="modal fade" id="visorPDFModal" tabindex="-1" aria-labelledby="visorPDFLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" style="max-width:90vw;">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="visorPDFLabel">Vista previa PDF</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body bg-dark text-white">
        <div class="pdf-toolbar mb-2" id="pdf-toolbar" style="display:none;">
          <button id="pdf-prev" class="btn btn-light btn-sm">⟨</button>
          <span id="pdf-page-info" style="margin: 0 10px;"></span>
          <button id="pdf-next" class="btn btn-light btn-sm">⟩</button>
          <button id="pdf-download" class="btn btn-success btn-sm" style="display:none;">Descargar</button>
          <button id="pdf-print" class="btn btn-info btn-sm" style="display:none;">Imprimir</button>
        </div>
        <canvas id="pdf-canvas"></canvas>
        <div id="pdf-loader" style="text-align:center;display:none;">Cargando PDF...</div>
        <div id="pdf-error" class="alert alert-danger" style="display:none;"></div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- PDF.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
<script>
let pdfDoc = null, pageNum = 1, pageRendering = false, pageNumPending = null;
let canvas = document.getElementById('pdf-canvas');
let ctx = canvas.getContext('2d');
let currentPdfUrl = '';
let allowDownload = false, allowPrint = false;
let currentDocId = null;

// Obtener IP y ubicación (Geo API)
function getLocationAndIp(callback) {
    fetch('https://ipapi.co/json/')
        .then(resp => resp.json())
        .then(data => {
            callback({
                ip: data.ip,
                city: data.city,
                region: data.region,
                country: data.country_name,
                lat: data.latitude,
                lon: data.longitude
            });
        })
        .catch(() => callback({}));
}

function registrarAcceso(docId) {
    getLocationAndIp(function(data) {
        fetch('registrar_acceso.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                doc_id: docId,
                ip: data.ip || '',
                city: data.city || '',
                region: data.region || '',
                country: data.country || '',
                lat: data.lat || '',
                lon: data.lon || '',
                user_agent: navigator.userAgent
            })
        });
    });
}

function verPDF(id_doc, puedeDescargar, puedeImprimir) {
    allowDownload = puedeDescargar;
    allowPrint = puedeImprimir;
    currentDocId = id_doc;
    let pdfUrl = "ver_pdf.php?id_doc=" + id_doc + "&raw=1";
    currentPdfUrl = pdfUrl;
    document.getElementById('pdf-download').style.display = allowDownload ? '' : 'none';
    document.getElementById('pdf-print').style.display = allowPrint ? '' : 'none';

    document.getElementById('pdf-loader').style.display = '';
    document.getElementById('pdf-canvas').style.display = 'none';
    document.getElementById('pdf-error').style.display = 'none';
    document.getElementById('pdf-toolbar').style.display = 'none';

    var modal = new bootstrap.Modal(document.getElementById('visorPDFModal'));
    modal.show();

    pdfjsLib.getDocument(pdfUrl).promise.then(function(pdfDoc_) {
        pdfDoc = pdfDoc_;
        pageNum = 1;
        document.getElementById('pdf-toolbar').style.display = '';
        renderPage(pageNum);
        registrarAcceso(id_doc); // Log acceso
    }, function(error) {
        document.getElementById('pdf-loader').style.display = 'none';
        document.getElementById('pdf-error').style.display = '';
        document.getElementById('pdf-error').innerText = "Error cargando PDF";
    });
}

function renderPage(num) {
    pageRendering = true;
    document.getElementById('pdf-loader').style.display = '';
    pdfDoc.getPage(num).then(function(page) {
        let viewport = page.getViewport({scale: 1.5});
        canvas.height = viewport.height;
        canvas.width = viewport.width;
        let renderContext = { canvasContext: ctx, viewport: viewport };
        let renderTask = page.render(renderContext);
        renderTask.promise.then(function() {
            pageRendering = false;
            document.getElementById('pdf-canvas').style.display = '';
            document.getElementById('pdf-loader').style.display = 'none';
            document.getElementById('pdf-page-info').innerText = 'Página ' + num + ' de ' + pdfDoc.numPages;
            if (pageNumPending !== null) {
                renderPage(pageNumPending);
                pageNumPending = null;
            }
        });
    });
}
document.getElementById('pdf-prev').onclick = function() {
    if (pageNum <= 1) return;
    pageNum--;
    renderPage(pageNum);
};
document.getElementById('pdf-next').onclick = function() {
    if (pageNum >= pdfDoc.numPages) return;
    pageNum++;
    renderPage(pageNum);
};
document.getElementById('pdf-download').onclick = function() {
    if (allowDownload && currentPdfUrl) {
        window.open(currentPdfUrl + "&descargar=1", "_blank");
    }
};
document.getElementById('pdf-print').onclick = function() {
    if (allowPrint && currentPdfUrl) {
        fetch(currentPdfUrl)
            .then(resp => resp.blob())
            .then(blob => {
                let url = URL.createObjectURL(blob);
                let iframe = document.createElement('iframe');
                iframe.style.display = "none";
                iframe.src = url;
                document.body.appendChild(iframe);
                iframe.onload = function() {
                    setTimeout(function() {
                        iframe.contentWindow.print();
                        URL.revokeObjectURL(url);
                        document.body.removeChild(iframe);
                    }, 500);
                }
            });
    }
};

// --- IMPOSIBLE BLOQUEAR CAPTURA DE PANTALLA ---
// Los navegadores NO permiten detectar ni bloquear capturas de pantalla por seguridad y privacidad
// Tampoco se puede volver el canvas negro en ese evento, porque no existe.
// Puedes mostrar un mensaje de advertencia en el visor, pero no puedes impedirlo técnicamente.

</script>
</body>
</html>