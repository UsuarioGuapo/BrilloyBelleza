<?php
session_start();
if(!isset($_SESSION["login"]) || $_SESSION["login"] !== true){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard Trabajadores</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#faf4fb;
    display:flex;
}

/* SIDEBAR */
.sidebar{
    width:220px;
    background:#ff5fa3;
    height:100vh;
    color:white;
    padding:20px;
    box-sizing:border-box;
}
.sidebar h2{
    margin-top:0;
}
.sidebar a{
    display:block;
    padding:10px;
    margin:10px 0;
    background:#ff91c7;
    border-radius:8px;
    color:white;
    text-decoration:none;
}
.sidebar a:hover{
    background:#ff78bb;
}

/* CONTENIDO */
.contenido{
    flex:1;
    padding:30px;
}

.caja{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

input{
    padding:8px;
    border-radius:6px;
    border:1px solid #ccc;
    width:300px;
}

.cita{
    background:#fff0fa;
    margin-top:15px;
    padding:15px;
    border-radius:10px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.btn{
    padding:8px 12px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:bold;
}

.editar{
    background:#6fa8ff;
    color:white;
}

.eliminar{
    background:#ff3b7c;
    color:white;
}

.guardar{
    background:#4caf50;
    color:white;
}

/* MODAL EDITAR */
.modal{
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.4);
    display:none;
    justify-content:center;
    align-items:center;
}

.modal-contenido{
    background:white;
    padding:20px;
    border-radius:10px;
    width:300px;
}
</style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Trabajadores</h2>
    <a href="trabajadores.php">Citas</a>
    <a href="logout.php">Cerrar sesión</a>
</div>

<!-- CONTENIDO -->
<div class="contenido">
    <h1>Panel de Citas</h1>

    <div class="caja">
        <h3>Buscar cita por nombre</h3>
        <input type="text" id="buscar" placeholder="Escribe un nombre...">

        <div id="lista"></div>
    </div>
</div>


<!-- MODAL EDITAR -->
<div class="modal" id="modalEditar">
    <div class="modal-contenido">
        <h3>Editar cita</h3>

        <input id="editNombre" placeholder="Nombre"><br><br>
        <input id="editServicio" placeholder="Servicio"><br><br>
        <input id="editFecha" type="date"><br><br>
        <input id="editHora" type="time"><br><br>

        <button class="guardar" onclick="guardarCambios()">Guardar cambios</button>
    </div>
</div>

<script>
let citas = [];
let citaIdEdit = null;

// CARGAR TODAS LAS CITAS
function cargar(){
    fetch("obtener_citas.php")
        .then(r => r.json())
        .then(data => {
            citas = data;
            mostrar(data);
        });
}

// MOSTRAR LISTA
function mostrar(lista){
    const box = document.getElementById("lista");
    box.innerHTML = "";

    lista.forEach(c => {
        box.innerHTML += `
            <div class="cita">
                <div>
                    <b>${c.nombre}</b><br>
                    ${c.servicio}<br>
                    ${c.fecha} - ${c.hora}<br>
                    ${c.email || ""} ${c.telefono || ""}
                </div>
                <div>
                    <button class="btn editar" onclick="editar(${c.id})">Editar</button>
                    <button class="btn eliminar" onclick="eliminar(${c.id})">Eliminar</button>
                </div>
            </div>
        `;
    });
}

// BUSCAR
document.getElementById("buscar").addEventListener("input", e => {
    let txt = e.target.value.toLowerCase();
    let filtrado = citas.filter(c => c.nombre.toLowerCase().includes(txt));
    mostrar(filtrado);
});

// ELIMINAR
function eliminar(id){
    let f = new FormData();
    f.append("id", id);

    fetch("delete_cita.php", {
        method: "POST",
        body: f
    })
    .then(() => cargar());
}

// ABRIR MODAL DE EDICIÓN
function editar(id){
    citaIdEdit = id;
    const c = citas.find(ci => ci.id == id);

    document.getElementById("editNombre").value = c.nombre;
    document.getElementById("editServicio").value = c.servicio;
    document.getElementById("editFecha").value = c.fecha;
    document.getElementById("editHora").value = c.hora;

    document.getElementById("modalEditar").style.display = "flex";
}

// GUARDAR CAMBIOS
function guardarCambios(){
    let f = new FormData();

    f.append("id", citaIdEdit);
    f.append("nombre", document.getElementById("editNombre").value);
    f.append("servicio", document.getElementById("editServicio").value);
    f.append("fecha", document.getElementById("editFecha").value);
    f.append("hora", document.getElementById("editHora").value);

    fetch("update_cita.php", {
        method: "POST",
        body: f
    })
    .then(() => {
        document.getElementById("modalEditar").style.display = "none";
        cargar();
    });
}

// INICIAR
cargar();
</script>

</body>
</html>
