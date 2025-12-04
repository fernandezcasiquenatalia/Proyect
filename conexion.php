<?php
$conexion = mysqli_connect(
    "sql302.infinityfree.com",
    "if0_40475205",
    "yslYbePYHKDvyvl",
    "if0_40475205_interactivo"
);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>
