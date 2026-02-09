<?php
// Incluir este archivo al inicio de TODAS las páginas protegidas
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include("conexion.php");

// Verificar que exista sesión
if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['token'])) {
    if (isset($_COOKIE['PHPSESSID'])) {
        session_unset();
        session_destroy();
    }
    header("Location: index.php?error=sesion_invalida");
    exit;
}

// Verificar que el token coincida con la BD
$id_usuario = $_SESSION['id_usuario'];
$token_sesion = mysqli_real_escape_string($conn, $_SESSION['token']);

$sql = "SELECT u.token_sesion, u.ultimo_acceso, u.rol_id,
               TIMESTAMPDIFF(MINUTE, u.ultimo_acceso, NOW()) as minutos_inactivo 
        FROM usuarios u
        WHERE u.id = $id_usuario";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    
    // Definir tiempo de expiración según el rol
    if ($user['rol_id'] == 1) {
        // Admin: 3 horas de inactividad
        $tiempo_max_inactividad = 180;
    } else {
        // Jurado: 8 horas de inactividad (más que el evento completo)
        $tiempo_max_inactividad = 480;
    }
    
    // Verificar expiración por inactividad
    if ($user['minutos_inactivo'] > $tiempo_max_inactividad) {
        mysqli_query($conn, "UPDATE usuarios SET token_sesion = NULL, ultimo_acceso = NULL, ip_sesion = NULL WHERE id = $id_usuario");
        session_unset();
        session_destroy();
        header("Location: index.php?error=sesion_expirada");
        exit;
    }
    
    // Si el token es NULL o no coincide
    if ($user['token_sesion'] === null || $user['token_sesion'] === '' || $user['token_sesion'] !== $token_sesion) {
        session_unset();
        session_destroy();
        header("Location: index.php?error=sesion_cerrada");
        exit;
    }
    
    // Actualizar último acceso
    mysqli_query($conn, "UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = $id_usuario");
    
} else {
    session_unset();
    session_destroy();
    header("Location: index.php?error=usuario_no_existe");
    exit;
}
?>