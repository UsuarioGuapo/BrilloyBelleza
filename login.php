<?php
session_start();
if(isset($_SESSION["login"]) && $_SESSION["login"] === true){
    header("Location: trabajadores.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login Trabajadores</title>
<style>
body{
    background:#ffe6f5;
    font-family:Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.card{
    background:white;
    padding:30px;
    border-radius:12px;
    width:300px;
    box-shadow:0 4px 15px rgba(0,0,0,0.15);
    text-align:center;
}
input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #ccc;
}
button{
    width:100%;
    padding:12px;
    background:#ff5fa3;
    border:none;
    border-radius:8px;
    color:white;
    font-weight:bold;
    cursor:pointer;
}
button:hover{background:#ff3d8f}
</style>
</head>
<body>

<div class="card">
    <h2>Acceso Trabajadores</h2>
    <form action="validar_login.php" method="POST">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Entrar</button>
    </form>
</div>

</body>
</html>
