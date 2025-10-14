<?php
$conexion = new mysqli("localhost", "root", "", "mi_app");

if ($conexion->connect_error) {
    die(json_encode(["error" => $conexion->connect_error]));
}

$sql = "SELECT 
            SUM(respuesta_si_no='Sí') AS si,
            SUM(respuesta_si_no='No') AS no
        FROM personas";

$result = $conexion->query($sql);
$data = $result->fetch_assoc();

echo json_encode([
    "si" => (int)$data['si'],
    "no" => (int)$data['no']
]);

$conexion->close();
?>