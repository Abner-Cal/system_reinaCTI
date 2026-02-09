<?php
session_start();
include("conexion.php");

// Limpiar token de la BD para permitir nuevos accesos
if (isset($_SESSION['id_usuario'])) {
    $id = $_SESSION['id_usuario'];
    mysqli_query($conn, "UPDATE usuarios SET token_sesion = NULL, ultimo_acceso = NULL WHERE id = $id");
}

// Destruir sesión
session_unset();
session_destroy();

header("Location: index.php");
exit;
?>