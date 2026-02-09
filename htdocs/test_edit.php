<?php
// Mostrar todos los errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Iniciando prueba...<br><br>";

// Probar conexión
echo "1. Probando conexión a base de datos...<br>";
include("conexion.php");

if ($conn) {
    echo "✓ Conexión exitosa<br><br>";
} else {
    echo "✗ Error de conexión: " . mysqli_connect_error() . "<br><br>";
    die();
}

// Probar que la carpeta IMAGES existe y se puede escribir
echo "2. Probando carpeta IMAGES...<br>";
$carpeta = "IMAGES/";

if (file_exists($carpeta)) {
    echo "✓ La carpeta existe<br>";
} else {
    echo "✗ La carpeta NO existe<br>";
}

if (is_writable($carpeta)) {
    echo "✓ La carpeta tiene permisos de escritura<br><br>";
} else {
    echo "✗ La carpeta NO tiene permisos de escritura<br><br>";
}

// Probar una consulta simple
echo "3. Probando consulta a base de datos...<br>";
$sql = "SELECT * FROM candidatas LIMIT 1";
$result = mysqli_query($conn, $sql);

if ($result) {
    echo "✓ Consulta exitosa<br>";
    $row = mysqli_fetch_assoc($result);
    echo "Campos disponibles: " . implode(", ", array_keys($row)) . "<br><br>";
} else {
    echo "✗ Error en consulta: " . mysqli_error($conn) . "<br><br>";
}

// Ver versión de PHP
echo "4. Versión de PHP: " . phpversion() . "<br><br>";

// Ver configuración de upload
echo "5. Configuración de uploads:<br>";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "post_max_size: " . ini_get('post_max_size') . "<br>";
echo "max_execution_time: " . ini_get('max_execution_time') . " segundos<br><br>";

echo "<strong>Prueba completada. Si ves este mensaje, el servidor está funcionando.</strong>";
?>