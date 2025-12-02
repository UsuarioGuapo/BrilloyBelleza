<?php
include 'db.php';

$r = $conn->query("SELECT * FROM citas ORDER BY fecha ASC, hora ASC");

$data = [];

while ($fila = $r->fetch_assoc()) {
    $data[] = $fila;
}

echo json_encode($data);
?>
