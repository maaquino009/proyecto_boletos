<?php
header("Content-Type: application/json");
$conexion = new mysqli("localhost", "root", "", "venta_boletos");

if ($conexion->connect_errno) {
    http_response_code(500);
    echo json_encode(["error" => "Error de conexión"]);
    exit();
}
?>
