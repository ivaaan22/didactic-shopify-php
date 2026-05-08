<?php
$host = "mysql-ivancetee.alwaysdata.net";
$usuario = "ivancetee";
$password = "Ivancete@1803";
$bd = "ivancetee_shopify";

$conexion = mysqli_connect($host, $usuario, $password, $bd);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

mysqli_set_charset($conexion, "utf8");
?>