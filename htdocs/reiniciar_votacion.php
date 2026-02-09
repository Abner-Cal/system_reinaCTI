<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

// IMPORTANTE: No destruir la sesión aquí
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include("conexion.php");

header('Content-Type: application/json');

// Verificar que quien ejecuta esto sea admin
if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 1) {
    echo json_encode(['success' => false, 'error' => 'No autorizado - Debes ser administrador']);
    exit;
}

// Verificar que el admin tiene sesión válida
if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['token'])) {
    echo json_encode(['success' => false, 'error' => 'Sesión inválida']);
    exit;
}

// Verificar conexión a BD
if (!$conn) {
    echo json_encode(['success' => false, 'error' => 'Error de conexión a base de datos']);
    exit;
}

// Obtener parámetros opcionales
$id_etapa = isset($_POST['id_etapa']) ? (int)$_POST['id_etapa'] : null;
$id_candidata = isset($_POST['id_candidata']) ? (int)$_POST['id_candidata'] : null;

// Construir SQL según los parámetros
if ($id_etapa && $id_candidata) {
    // Eliminar votos de una candidata específica en una etapa específica
    $sql = "DELETE FROM votacion WHERE id_etapa = $id_etapa AND id_candidata = $id_candidata";
    $mensaje = "Votos eliminados para la candidata en esta etapa";
} elseif ($id_etapa) {
    // Eliminar todos los votos de una etapa
    $sql = "DELETE FROM votacion WHERE id_etapa = $id_etapa";
    $mensaje = "Votos eliminados para toda la etapa";
} else {
    // Eliminar TODOS los votos
    $sql = "DELETE FROM votacion";
    $mensaje = "Todos los votos eliminados";
}

// Ejecutar la consulta
$result = mysqli_query($conn, $sql);

if ($result) {
    $eliminados = mysqli_affected_rows($conn);
    
    // Actualizar último acceso del admin para mantener sesión activa
    if (isset($_SESSION['id_usuario'])) {
        $id_admin = $_SESSION['id_usuario'];
        mysqli_query($conn, "UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = $id_admin");
    }
    
    echo json_encode([
        'success' => true, 
        'mensaje' => $mensaje,
        'votos_eliminados' => $eliminados
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'error' => 'Error al eliminar votos: ' . mysqli_error($conn)
    ]);
}

// NO cerrar la sesión aquí
mysqli_close($conn);
?>