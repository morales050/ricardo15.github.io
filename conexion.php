<?php
$conexion = new mysqli("localhost", "root", "", "mi_app");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$data = json_decode(file_get_contents('php://input'), true);

$nombre = $conexion->real_escape_string($data['nombre']);
$apellido = $conexion->real_escape_string($data['apellido']);
$email = $conexion->real_escape_string($data['email']);
$telefono = $conexion->real_escape_string($data['telefono']);
$direccion = $conexion->real_escape_string($data['direccion']);
$respuesta_si_no = $conexion->real_escape_string($data['respuesta_si_no']);

$sql = "INSERT INTO personas (nombre, apellido, email, telefono, direccion, respuesta_si_no)
        VALUES ('$nombre', '$apellido', '$email', '$telefono', '$direccion', '$respuesta_si_no')";

if ($conexion->query($sql) === TRUE) {
    echo "✅ Gracias por su participación. Este aplicativo ha sido desarrollado con fines exclusivamente educativos. El creador del sistema, Ing. Ricardo Morales Munguía, se deslinda de toda responsabilidad por cualquier tipo de efecto emocional, psicológico, moral o existencial que pudiera afectar al buen amigo Hugo durante el uso o interpretación del contenido del programa. En caso de que el mencionado amigo considere lo contrario, se aclara que tales percepciones son producto de su imaginación y carecen de validez objetiva.";
} else {
    echo "❌ Error: " . $conexion->error;
}

$conexion->close();
?>