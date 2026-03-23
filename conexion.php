<?php
$host = "localhost";
$user = "root"; 
$pass = "";     
$db   = "kyladonuts";

// Intentar la conexión
$conexion = mysqli_connect($host, $user, $pass, $db);

// Verificar si hubo error
if (!$conexion) {
    // En producción, es mejor no mostrar detalles técnicos al usuario
    die("Error de conexión: " . mysqli_connect_error());
}

// Configurar el charset para evitar problemas con tildes y ñ
mysqli_set_charset($conexion, "utf8mb4");

?>