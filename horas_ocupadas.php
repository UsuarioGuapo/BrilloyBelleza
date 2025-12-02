<?php
include 'db.php';

$fecha = $_GET['fecha'];

$stmt = $conn->prepare("SELECT hora FROM citas WHERE fecha = ?");
$stmt->bind_param("s", $fecha);
$stmt->execute();
$result = $stmt->get_result();

$horas = [];

while ($row = $result->fetch_assoc()) {
    $horas[] = $row["hora"];
}

echo json_encode($horas);
?>
