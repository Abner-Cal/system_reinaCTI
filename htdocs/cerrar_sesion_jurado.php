<?php
session_start();
include("conexion.php");

// Verificar que quien ejecuta esto sea admin
if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 1) {
    echo "❌ No autorizado - No eres administrador";
    exit;
}

$id_jurado = $_POST['id_jurado'] ?? 0;
$id_jurado = (int)$id_jurado;

// LOG para debugging
error_log("Solicitud de cierre de sesión para ID: $id_jurado");

if ($id_jurado <= 0) {
    echo "❌ ID inválido: $id_jurado";
    exit;
}

// Verificar que sea un jurado (rol_id = 2)
$sql_check = "SELECT id, rol_id, usuario, token_sesion FROM usuarios WHERE id = $id_jurado";
$check = mysqli_query($conn, $sql_check);

if (!$check) {
    echo "❌ Error en consulta: " . mysqli_error($conn);
    exit;
}

if (mysqli_num_rows($check) == 0) {
    echo "❌ Usuario con ID $id_jurado no encontrado";
    exit;
}

$jurado = mysqli_fetch_assoc($check);

// Verificar que sea jurado
if ($jurado['rol_id'] != 2) {
    echo "❌ El usuario '{$jurado['usuario']}' no es un jurado (rol_id: {$jurado['rol_id']})";
    exit;
}

// Verificar que tenga sesión activa
if (empty($jurado['token_sesion'])) {
    echo "⚠️ El jurado '{$jurado['usuario']}' no tiene sesión activa";
    exit;
}

// Cerrar SOLO la sesión de este jurado específico
$sql_update = "UPDATE usuarios 
               SET token_sesion = NULL, 
                   ultimo_acceso = NULL, 
                   ip_sesion = NULL 
               WHERE id = $id_jurado AND rol_id = 2";

error_log("SQL ejecutado: $sql_update");

$update = mysqli_query($conn, $sql_update);

if (!$update) {
    echo "❌ Error al ejecutar UPDATE: " . mysqli_error($conn);
    exit;
}

$afectados = mysqli_affected_rows($conn);

if ($afectados > 0) {
    echo "✅ Sesión de '{$jurado['usuario']}' cerrada correctamente (ID: $id_jurado)";
} else {
    echo "⚠️ No se modificó ningún registro para '{$jurado['usuario']}' (ID: $id_jurado)";
}
?>