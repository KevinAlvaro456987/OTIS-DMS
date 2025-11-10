<?php
// includes/auth.php
session_start();

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /dms_empresarial/login.php");
        exit;
    }
}

function verificarRol($rol_requerido) {
    require_login();
    if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== $rol_requerido) {
        header("Location: /dms_empresarial/login.php");
        exit;
    }
}
