<?php
$servidor = "127.0.0.1";
$usuario  = "admin";
$password = "vamos";
$base_datos = "AVS_03_04_01";
$conexion = new mysqli($servidor, $usuario, $password, $base_datos, 3306);
if ($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");
?>
