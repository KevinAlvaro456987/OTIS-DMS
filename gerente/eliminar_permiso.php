<?php
session_start();
require '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'gerente') {
    exit('error');
}

if(isset($_POST['id'])){
    $id = intval($_POST['id']);
    $stmt = $conn->prepare("DELETE FROM permisos_area WHERE id=?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        echo 'ok';
    } else {
        echo 'error';
    }
}
?>
