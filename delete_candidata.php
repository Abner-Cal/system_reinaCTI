<?php  
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("conexion.php");

$id = $_GET['id'] ?? 0;
$id = (int)$id;

if ($id <= 0) {
    echo "<script>
        alert('❌ ID inválido');
        window.location='crud_candidatas.php';
    </script>";
    exit;
}

// Verificar si la candidata tiene votos
$sqlVerificar = "SELECT COUNT(*) as total FROM votacion WHERE id_candidata = $id";
$resultVerificar = mysqli_query($conn, $sqlVerificar);
$votos = mysqli_fetch_assoc($resultVerificar)['total'];

if ($votos > 0) {
    // Tiene votos - NO se puede eliminar
    echo "<!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>No se puede eliminar</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css' rel='stylesheet'>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css' rel='stylesheet'>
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
                max-width: 600px;
                border: 3px solid #dc3545;
                animation: bounceIn 0.6s ease-out;
            }
            @keyframes bounceIn {
                0% { opacity: 0; transform: scale(0.8); }
                60% { opacity: 1; transform: scale(1.05); }
                100% { transform: scale(1); }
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
                text-transform: uppercase;
            }
            p {
                color: #666;
                font-size: 18px;
                margin-bottom: 15px;
                line-height: 1.6;
            }
            .info-box {
                background: linear-gradient(90deg, rgba(220,53,69,0.1), rgba(220,53,69,0.2));
                border-left: 4px solid #dc3545;
                padding: 20px;
                margin: 20px 0;
                border-radius: 10px;
                text-align: left;
            }
            .info-box strong {
                color: #dc3545;
            }
            .btn-volver {
                background: linear-gradient(90deg, #4A90E2, #1A3D7C);
                color: white;
                padding: 15px 40px;
                border-radius: 25px;
                text-decoration: none;
                font-weight: bold;
                display: inline-block;
                margin-top: 20px;
                transition: all 0.3s ease;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            .btn-volver:hover {
                background: linear-gradient(90deg, #1A3D7C, #4A90E2);
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(26, 61, 124, 0.4);
                color: white;
            }
        </style>
    </head>
    <body>
        <div class='error-card'>
            <div class='error-icon'><i class='bi bi-shield-x'></i></div>
            <h2>⛔ No se puede eliminar</h2>
            <p>Esta candidata no puede ser eliminada del sistema.</p>
            
            <div class='info-box'>
                <p><strong><i class='bi bi-exclamation-triangle-fill'></i> Motivo:</strong></p>
                <p>La candidata ya cuenta con <strong>$votos voto" . ($votos > 1 ? 's' : '') . "</strong> registrado" . ($votos > 1 ? 's' : '') . " en el sistema.</p>
                <hr style='border-color: #dc3545; opacity: 0.3;'>
                <p style='font-size: 14px; margin: 0;'>
                    <strong>💡 Sugerencia:</strong> Si deseas eliminar esta candidata, primero debes eliminar sus votos desde el panel de \"Reiniciar Votación\".
                </p>
            </div>
            
            <a href='crud_candidatas.php' class='btn-volver'>
                <i class='bi bi-arrow-left'></i> Volver a Candidatas
            </a>
        </div>
    </body>
    </html>";
    exit;
}

// No tiene votos - SÍ se puede eliminar
$sql = "DELETE FROM candidatas WHERE id_candidata = $id";
$elim = mysqli_query($conn, $sql);

if ($elim) {
    echo "<script>
        alert('✅ Candidata eliminada correctamente');
        window.location='crud_candidatas.php';
    </script>";
} else {
    echo "<script>
        alert('❌ Error al eliminar: " . mysqli_error($conn) . "');
        window.location='crud_candidatas.php';
    </script>";
}
?>