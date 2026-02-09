<?php
session_start();
include("conexion.php");

$id_usuario = $_POST['id_usuario'] ?? 0;
$usuario = $_POST['usuario'] ?? '';
$clave = $_POST['clave'] ?? '';

$id_usuario = (int)$id_usuario;

if ($id_usuario <= 0) {
    header("Location: index.php");
    exit;
}

// Limpiar sesión anterior
mysqli_query($conn, "UPDATE usuarios SET token_sesion = NULL, ultimo_acceso = NULL, ip_sesion = NULL WHERE id = $id_usuario");

// Crear nueva sesión
$token = bin2hex(random_bytes(32));
$ip = $_SERVER['REMOTE_ADDR'];

$updateToken = "UPDATE usuarios 
                SET token_sesion = '$token', 
                    ultimo_acceso = NOW(),
                    ip_sesion = '$ip'
                WHERE id = $id_usuario";

mysqli_query($conn, $updateToken);

// Obtener rol
$sqlRol = "SELECT rol_id, usuario FROM usuarios WHERE id = $id_usuario";
$resultRol = mysqli_query($conn, $sqlRol);
$user = mysqli_fetch_assoc($resultRol);

$_SESSION['id_usuario'] = $id_usuario;
$_SESSION['usuario'] = $user['usuario'];
$_SESSION['rol_id'] = $user['rol_id'];
$_SESSION['token'] = $token;

if ($user['rol_id'] == 1) {
    $_SESSION['id_admin'] = $id_usuario;
    header("Location: interfaz_admin.php");
} else {
    $_SESSION['id_jurado'] = $id_usuario;
    header("Location: pan_jurado.php");
}
exit;
?>