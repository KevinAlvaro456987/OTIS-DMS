<?php
session_start();
require '../includes/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $nombre = trim($_POST['nombre']);
  $stmt = $conn->prepare("INSERT INTO areas (nombre) VALUES (?)");
  $stmt->bind_param("s", $nombre);
  $stmt->execute();
  $stmt->close();
} elseif (isset($_GET['del'])) {
  $id = intval($_GET['del']);
  $conn->query("DELETE FROM areas WHERE id=$id");
}
header("Location: areas.php");
