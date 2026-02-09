<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

session_start();

// NUEVO: Limpiar sesiones huérfanas antes de validar
include("verificar_sesion_sync.php");

include("conexion.php");

$usuario    = $_POST['usuario'] ?? ''; 
$contrasena = $_POST['clave'] ?? ''; 

// Validar que vengan datos
if (empty($usuario) || empty($contrasena)) {
    echo "<script>alert('❌ Debes ingresar usuario y contraseña'); window.location='index.php';</script>";
    exit();
}

// Escapar datos
$usuario = mysqli_real_escape_string($conn, $usuario);
$contrasena = mysqli_real_escape_string($conn, $contrasena);

$sql = "SELECT u.id, u.usuario, u.clave, u.rol_id, r.nombre_rol, u.token_sesion, u.ultimo_acceso,
               TIMESTAMPDIFF(MINUTE, u.ultimo_acceso, NOW()) as minutos_inactivo
        FROM usuarios u 
        INNER JOIN roles r ON u.rol_id = r.id
        WHERE u.usuario = '$usuario' AND u.clave = '$contrasena'
        LIMIT 1"; 

$query = mysqli_query($conn, $sql); 

if (mysqli_num_rows($query) > 0) {
    $filas = mysqli_fetch_assoc($query); 
    $idUser = $filas['id'];
    $nombre = $filas['usuario']; 
    $rolId  = $filas['rol_id']; 
    $rol    = $filas['nombre_rol'];
    $tokenActual = $filas['token_sesion'];
    $ultimoAcceso = $filas['ultimo_acceso'];
    $minutosInactivo = $filas['minutos_inactivo'];
    
    // ========== VERIFICAR SI YA HAY SESIÓN ACTIVA ==========
    if (!empty($tokenActual)) {
    // Definir tiempo de expiración según el rol
    if ($rolId == 1) {
        // Admin: 3 horas
        $tiempo_max_inactividad = 180;
    } else {
        // Jurado: 8 horas
        $tiempo_max_inactividad = 480;
    }
    
    // Si hay inactividad mayor al tiempo máximo, limpiar y permitir acceso
    if ($minutosInactivo > $tiempo_max_inactividad) {
        mysqli_query($conn, "UPDATE usuarios SET token_sesion = NULL, ultimo_acceso = NULL, ip_sesion = NULL WHERE id = $idUser");
    } else {
        // Sesión activa reciente - BLOQUEAR
        $tipoUsuario = ($rolId == 1) ? 'administrador' : 'jurado';
        
        $tiempoTexto = '';
        if ($minutosInactivo < 1) {
            $tiempoTexto = 'Conectado ahora';
        } elseif ($minutosInactivo < 60) {
            $tiempoTexto = "Conectado hace $minutosInactivo minuto" . ($minutosInactivo != 1 ? 's' : '');
        } else {
            $horas = floor($minutosInactivo / 60);
            $tiempoTexto = "Conectado hace $horas hora" . ($horas != 1 ? 's' : '');
        }
            
            echo "<!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Acceso Denegado</title>
                <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
                <style>
                    body {
                        height: 100vh;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        background: linear-gradient(135deg, #1A3D7C 0%, #4A90E2 100%);
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    }
                    .error-card {
                        background: white;
                        border-radius: 25px;
                        padding: 50px;
                        text-align: center;
                        box-shadow: 0 10px 40px rgba(0,0,0,0.3);
                        max-width: 500px;
                        border: 3px solid #dc3545;
                    }
                    .error-icon {
                        font-size: 80px;
                        color: #dc3545;
                        margin-bottom: 20px;
                    }
                    h2 {
                        color: #1A3D7C;
                        font-weight: bold;
                        margin-bottom: 20px;
                    }
                    p {
                        color: #666;
                        font-size: 16px;
                        margin-bottom: 15px;
                    }
                    .info-box {
                        background: #f8f9fa;
                        border-left: 4px solid #dc3545;
                        padding: 15px;
                        margin: 20px 0;
                        border-radius: 10px;
                        text-align: left;
                    }
                    .btn-volver {
                        background: linear-gradient(90deg, #4A90E2, #1A3D7C);
                        color: white;
                        padding: 12px 30px;
                        border-radius: 25px;
                        text-decoration: none;
                        font-weight: bold;
                        display: inline-block;
                        margin-top: 20px;
                        transition: all 0.3s;
                    }
                    .btn-volver:hover {
                        background: linear-gradient(90deg, #1A3D7C, #4A90E2);
                        transform: translateY(-2px);
                        color: white;
                    }
                    .btn-forzar {
                        background: linear-gradient(90deg, #dc3545, #c82333);
                        color: white;
                        padding: 12px 30px;
                        border-radius: 25px;
                        text-decoration: none;
                        font-weight: bold;
                        display: inline-block;
                        margin-top: 10px;
                        transition: all 0.3s;
                        border: none;
                        cursor: pointer;
                    }
                    .btn-forzar:hover {
                        background: linear-gradient(90deg, #c82333, #dc3545);
                        transform: translateY(-2px);
                        color: white;
                    }
                </style>
            </head>
            <body>
                <div class='error-card'>
                    <div class='error-icon'>🔒</div>
                    <h2>Acceso Denegado</h2>
                    <p><strong>Este $tipoUsuario ya tiene una sesión activa.</strong></p>
                    
                    <div class='info-box'>
                        <p style='margin-bottom: 10px;'><strong>📊 Estado:</strong></p>
                        <p style='margin-bottom: 5px; font-size: 14px;'>⏰ $tiempoTexto</p>
                        <p style='margin-bottom: 0; font-size: 14px;'>🔐 Sesión activa</p>
                    </div>
                    
                    <p style='font-size: 14px;'>Si olvidaste cerrar sesión en otro dispositivo, puedes forzar el cierre:</p>
                    
                    <form method='POST' action='forzar_cierre_sesion.php' style='display: inline;'>
                        <input type='hidden' name='id_usuario' value='$idUser'>
                        <input type='hidden' name='usuario' value='$usuario'>
                        <input type='hidden' name='clave' value='$contrasena'>
                        <button type='submit' class='btn-forzar' onclick='return confirm(\"⚠️ ¿Cerrar la sesión anterior y entrar?\")'>
                            ⚠️ Forzar Cierre y Entrar
                        </button>
                    </form>
                    
                    <br>
                    <a href='index.php' class='btn-volver'>← Volver al Login</a>
                </div>
            </body>
            </html>";
            exit();
        }
    }
    // =====================================================
    
    // Si llegamos aquí, no hay sesión activa o expiró
    $token = bin2hex(random_bytes(32));
    $ip = $_SERVER['REMOTE_ADDR'];
    
    $updateToken = "UPDATE usuarios 
                    SET token_sesion = '$token', 
                        ultimo_acceso = NOW(),
                        ip_sesion = '$ip'
                    WHERE id = $idUser";
    
    if (!mysqli_query($conn, $updateToken)) {
        echo "<script>
            alert('❌ Error al crear la sesión.');
            window.location='index.php';
        </script>";
        exit();
    }
    
    $_SESSION['id_usuario'] = $idUser;
    $_SESSION['usuario'] = $nombre;
    $_SESSION['rol_id'] = $rolId;
    $_SESSION['token'] = $token;
    
    if ($rolId == 1) {
        $_SESSION['id_admin'] = $idUser;
        header("Location: interfaz_admin.php"); 
        exit();
    } elseif ($rolId == 2) {
        $_SESSION['id_jurado'] = $idUser;
        header("Location: pan_jurado.php"); 
        exit();
    } else {
        echo "<script>alert('⚠️ Rol no autorizado'); window.location='index.php';</script>"; 
        exit();
    }
} else {
    echo "<script>alert('❌ Usuario o contraseña incorrectos'); window.location='index.php';</script>"; 
    exit();
}
?>