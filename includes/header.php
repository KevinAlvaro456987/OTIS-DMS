<?php
date_default_timezone_set('America/La_Paz');

// Verificar si ya es >= 18:00 y si aún no se hizo el backup
$hora_actual = date("H:i:s");
$fecha = date("d-m-Y");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DMS - OTIS</title>
    <link rel="shortcut icon" type="image/png" href="assets/images/icon/favicon.ico">
    
    <!-- Archivos CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/themify-icons.css">
    <link rel="stylesheet" href="assets/css/metisMenu.css">
    <link rel="stylesheet" href="assets/css/typography.css">
    <link rel="stylesheet" href="assets/css/default-css.css">
    <link rel="stylesheet" href="assets/css/styles.css?v=10">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <!-- amchart css -->
    <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />
    <!-- others css -->
    <script src="https://cdn.jsdelivr.net/npm/luxon@3/build/global/luxon.min.js"></script>

    <!--<script src="./assets/js/vendor/modernizr-2.8.3.min.js"></script> -->
</head>

<body>
    <!-- main header area end -->
        <!-- header area start -->
        <div class="header-area header-bottom">
            <div class="container">
                <div class="row align-items-center">
                     <div class="col-lg-9 d-none d-lg-block">
                    <div class="horizontal-menu">
                        <nav>
                            <!-- CORREGIDO: usar id="nav_menu" y submenu -->
                            <ul id="nav_menu">
                                <li class="logo">
                                    <a href="../index.php">
                                        <img src="./assets/img/Otis.png" alt="logo" style="max-height: 50px;">
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)"><i class="ti-layers-alt"></i><span>Archivos</span></a>
                                    <ul class="submenu">
                                        <li><a href="carpetas.php">Carpetas</a></li>
                                        <li><a href="mis_documentos.php">Archivos</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="logout.php"><i class="ti-power-off"></i><span>Cerrar Sesion</span></a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
                    <!-- nav and search button -->
                    <div class="text-right text-muted" id="clock-header" style="font-size: 14px;">
                        Hora Bolivia (UTC-4): <span id="live-clock"></span>
                    </div>
                   </div>
                </div>
            </div>
        </div>
        <!-- header area end -->
    <script src="assets/js/vendor/jquery-2.2.4.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/metisMenu.min.js"></script>
    <script src="assets/js/scripts.js"></script>

     <!-- offset area end -->
    <!-- jquery latest version -->
    <script src="assets/js/vendor/jquery-2.2.4.min.js"></script>
    <!-- bootstrap 4 js -->
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/metisMenu.min.js"></script>
    <script src="assets/js/jquery.slimscroll.min.js"></script>
    <script src="assets/js/jquery.slicknav.min.js"></script>

    <!-- start chart js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.2/Chart.min.js"></script>
    <!-- start highcharts js -->
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <!-- start amcharts -->


    <script>
        const DateTime = luxon.DateTime;

        function updateLaPazClock() {
            const laPazTime = DateTime.now().setZone('America/La_Paz');
            const formatted = laPazTime.toFormat('HH:mm:ss');
            const clock = document.getElementById('live-clock');
            if (clock) {
                clock.textContent = formatted;
            }
        }

        setInterval(updateLaPazClock, 1000);
        updateLaPazClock();
    </script>


</body>
</html>