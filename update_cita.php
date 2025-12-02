<?php
include 'db.php';

$id      = $_POST['id'];
$nombre  = $_POST['nombre'];
$servicio = $_POST['servicio'];
$fecha   = $_POST['fecha'];
$hora    = $_POST['hora'];

$stmt = $conn->prepare("UPDATE citas SET nombre=?, servicio=?, fecha=?, hora=? WHERE id=?");
$stmt->bind_param("ssssi", $nombre, $servicio, $fecha, $hora, $id);

$stmt->execute();

echo "ok";
?>
