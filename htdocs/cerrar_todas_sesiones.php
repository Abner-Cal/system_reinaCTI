<?php
session_start();
include("conexion.php");

// Verificar que quien ejecuta esto sea admin
if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 1) {
    echo "❌ No autorizado";
    exit;
}

// Cerrar todas las sesiones de jurados (rol_id = 2)
$update = mysqli_query($conn, "UPDATE usuarios SET token_sesion = NULL, ultimo_acceso = NULL, ip_sesion = NULL WHERE rol_id = 2");

if ($update) {
    $afectados = mysqli_affected_rows($conn);
    
    if ($afectados > 0) {
        echo "✅ Se cerraron $afectados sesiones de jurados correctamente";
    } else {
        echo "⚠️ No había sesiones activas para cerrar";
    }
} else {
    echo "❌ Error al cerrar sesiones: " . mysqli_error($conn);
}
?>