<?php
session_start();

$usuario_correcto = "admin";
$pass_correcto = "12345";

if ($_POST["usuario"] === $usuario_correcto && $_POST["password"] === $pass_correcto) {
    $_SESSION["login"] = true;
    header("Location: trabajadores.php");
} else {
    echo "<script>alert('Usuario o contraseña incorrectos');window.location.href='login.php';</script>";
}
?>
