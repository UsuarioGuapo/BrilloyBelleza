<?php
include 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

$nombre  = $_POST['nombre'];
$servicio = $_POST['servicio'];
$precio  = $_POST['precio'];
$fecha   = $_POST['fecha'];
$hora    = $_POST['hora'];
$email   = $_POST['email'];
$telefono = $_POST['telefono'];

// Validación de fecha
$fecha_hoy = date("Y-m-d");
if ($fecha < $fecha_hoy) {
    echo "error_fecha";
    exit;
}

// Validación de hora
$hora_apertura = "09:00";
$hora_cierre   = "18:00";

if ($hora < $hora_apertura || $hora > $hora_cierre) {
    echo "error_hora_invalida";
    exit;
}

if ($fecha == $fecha_hoy && $hora < date("H:i")) {
    echo "error_hora_pasada";
    exit;
}

// Validar duplicados
$check = $conn->prepare("SELECT id FROM citas WHERE fecha=? AND hora=?");
$check->bind_param("ss", $fecha, $hora);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "error_horario_ocupado";
    exit;
}
$check->close();

// Insertar cita
$stmt = $conn->prepare("INSERT INTO citas (nombre, servicio, precio, fecha, hora, email, telefono) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssdssss", $nombre, $servicio, $precio, $fecha, $hora, $email, $telefono);

if ($stmt->execute()) {

    // Enviar correo
    if (!empty($email)) {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = "smtp.gmail.com";
            $mail->SMTPAuth = true;
            $mail->Username = "TU_CORREO@gmail.com";
            $mail->Password = "TU_CONTRASEÑA_APP";
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom("TU_CORREO@gmail.com", "Estética");
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = "Confirmación de Cita";
            $mail->Body = "
                <h3>Hola $nombre</h3>
                <p>Tu cita ha sido registrada correctamente.</p>
                <b>Servicio:</b> $servicio <br>
                <b>Fecha:</b> $fecha <br>
                <b>Hora:</b> $hora <br>
            ";

            $mail->send();

        } catch (Exception $e) {}
    }

    echo "ok";
} else {
    echo "error";
}
?>
