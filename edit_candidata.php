<?php
// Configurar codificación UTF-8
header('Content-Type: text/html; charset=utf-8');

// Activar errores temporalmente
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("conexion.php");

// IMPORTANTE: Establecer charset UTF-8 en la conexión
mysqli_set_charset($conn, "utf8mb4");

// Validar que vengan los datos por POST
if (!isset($_POST['id'])) {
    die("Error: No se recibió el ID de la candidata");
}

$id = intval($_POST['id']);
$nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
$carrera = mysqli_real_escape_string($conn, $_POST['carrera']);
$descripcion = mysqli_real_escape_string($conn, $_POST['descripcion']); // SIN tilde ahora
$frase = mysqli_real_escape_string($conn, $_POST['frase']);

// Verificar que la carpeta IMAGES existe
$carpetaImagenes = "IMAGES/";
if (!file_exists($carpetaImagenes)) {
    mkdir($carpetaImagenes, 0755, true);
}

$sql = "";

// Verificar si se subió una nueva foto
if (isset($_FILES['fotografia']) && $_FILES['fotografia']['error'] === UPLOAD_ERR_OK) {
    
    $fotoTmp = $_FILES["fotografia"]["tmp_name"];
    $extension = strtolower(pathinfo($_FILES["fotografia"]["name"], PATHINFO_EXTENSION));
    
    // Validar extensión
    $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($extension, $extensionesPermitidas)) {
        die("Error: Formato de imagen no permitido");
    }
    
    // Validar tamaño (máximo 20MB)
    if ($_FILES["fotografia"]["size"] > 20971520) {
        die("Error: La imagen es muy grande (máximo 20MB)");
    }
    
    $fotoNombre = uniqid() . "_" . time() . "." . $extension;
    $rutaDestino = $carpetaImagenes . $fotoNombre;

    if (move_uploaded_file($fotoTmp, $rutaDestino)) {
        
        // Obtener foto anterior
        $sql_old = "SELECT fotografia FROM candidatas WHERE id_candidata = $id";
        $res = mysqli_query($conn, $sql_old);
        
        if ($res && $row = mysqli_fetch_assoc($res)) {
            $fotoAnterior = $carpetaImagenes . $row['fotografia'];
            if (!empty($row['fotografia']) && file_exists($fotoAnterior)) {
                unlink($fotoAnterior);
            }
        }

        // SQL con nueva foto - Ahora SIN tilde
        $sql = "UPDATE candidatas 
                SET nombre='$nombre', 
                    carrera='$carrera', 
                    descripcion='$descripcion', 
                    frase='$frase', 
                    fotografia='$fotoNombre'
                WHERE id_candidata=$id";
        
    } else {
        die("Error: No se pudo subir la foto");
    }
    
} else {
    // No se cambió la foto
    $sql = "UPDATE candidatas 
            SET nombre='$nombre', 
                carrera='$carrera', 
                descripcion='$descripcion', 
                frase='$frase'
            WHERE id_candidata=$id";
}

// Ejecutar
if (mysqli_query($conn, $sql)) {
    mysqli_close($conn);
    header("Location: crud_candidatas.php");
    exit;
} else {
    echo "Error al actualizar: " . mysqli_error($conn);
}
?>