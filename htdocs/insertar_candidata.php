<?php
// Configurar codificación UTF-8
header('Content-Type: text/html; charset=utf-8');

// Activar errores para debug (quitar después)
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("conexion.php");

// IMPORTANTE: Establecer charset UTF-8
mysqli_set_charset($conn, "utf8mb4");

// Validar que vengan los datos
if (!isset($_POST['nombre']) || !isset($_FILES['fotografia'])) {
    die("Error: Datos incompletos");
}

// Variables del formulario con protección SQL
$nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
$carrera = mysqli_real_escape_string($conn, $_POST['carrera']);
$descripcion = mysqli_real_escape_string($conn, $_POST['descripcion']); // SIN tilde
$frase = mysqli_real_escape_string($conn, $_POST['frase']);

// Validar que se subió archivo correctamente
if ($_FILES['fotografia']['error'] !== UPLOAD_ERR_OK) {
    die("Error al subir el archivo. Código: " . $_FILES['fotografia']['error']);
}

// Manejo de la foto
$fotoTmp = $_FILES['fotografia']['tmp_name'];
$fotoNombre = $_FILES['fotografia']['name'];
$extension = strtolower(pathinfo($fotoNombre, PATHINFO_EXTENSION));

// Validar extensión
$extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
if (!in_array($extension, $extensionesPermitidas)) {
    die("Error: Formato de imagen no permitido. Use: jpg, jpeg, png, gif o webp");
}

// Validar tamaño (máximo 20MB)
if ($_FILES['fotografia']['size'] > 20971520) {
    die("Error: La imagen es muy grande (máximo 20MB)");
}

// Carpeta de destino
$carpeta = "IMAGES/";

// Verificar que la carpeta existe
if (!file_exists($carpeta)) {
    mkdir($carpeta, 0755, true);
}

// Crear nombre único para evitar duplicados
$nombreFotoUnico = uniqid() . "_" . time() . "." . $extension;

// Mover la foto a la carpeta
if (move_uploaded_file($fotoTmp, $carpeta . $nombreFotoUnico)) {
    
    // Guardar en BD - IMPORTANTE: descripcion SIN tilde
    $sql = "INSERT INTO candidatas (fotografia, nombre, carrera, frase, descripcion) 
            VALUES ('$nombreFotoUnico', '$nombre', '$carrera', '$frase', '$descripcion')";
    
    if (mysqli_query($conn, $sql)) {
        mysqli_close($conn);
        echo "<script>alert('Candidata agregada correctamente'); window.location='crud_candidatas.php';</script>";
        exit;
    } else {
        // Si falla, borrar la foto subida
        unlink($carpeta . $nombreFotoUnico);
        echo "Error en la base de datos: " . mysqli_error($conn);
        echo "<br><br>SQL: " . $sql;
    }
    
} else {
    echo "Error al subir la foto. Verifica que la carpeta IMAGES tenga permisos de escritura (755).";
}
?>