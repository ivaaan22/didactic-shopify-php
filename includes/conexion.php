<?php
$host = "mysql-ivancetee.alwaysdata.net";
$usuario = "ivancetee";
$password = "Ivancete@1803";
$bd = "ivancetee_shopify";

if (!function_exists('mysqli_connect')) {
    $conexion = false;
} else {
    $conexion = mysqli_connect($host, $usuario, $password, $bd);
    if (!$conexion) {
        $conexion = false;
    } else {
        mysqli_set_charset($conexion, "utf8");
    }
}
?>