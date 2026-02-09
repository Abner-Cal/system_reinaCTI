<?php
include "verificar_sesion.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Sesiones - Jurados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1A3D7C 0%, #4A90E2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header-section {
            background: rgba(253, 253, 253, 0.98);
            border-radius: 25px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(26, 61, 124, 0.4);
            border: 3px solid #D4AF37;
            text-align: center;
        }

        h1 {
            color: #1A3D7C;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 36px;
        }

        .btn-volver {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(90deg, #7B1E3A, #F8D7DA);
            color: white;
            padding: 12px 24px;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(123, 30, 58, 0.3);
            z-index: 9999;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 14px;
        }

        .btn-volver:hover {
            background: linear-gradient(90deg, #F8D7DA, #7B1E3A);
            transform: translateY(-2px);
            color: white;
        }

        .sesiones-section {
            background: rgba(253, 253, 253, 0.98);
            border-radius: 25px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(26, 61, 124, 0.4);
            border: 2px solid #E5E5E5;
        }

        .jurado-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 15px;
            border-left: 5px solid #4A90E2;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .jurado-card:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        .jurado-card.activo {
            border-left-color: #28a745;
            background: linear-gradient(90deg, rgba(40,167,69,0.1), #f8f9fa);
        }

        .jurado-card.inactivo {
            border-left-color: #dc3545;
            background: linear-gradient(90deg, rgba(220,53,69,0.1), #f8f9fa);
        }

        .badge-status {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-activo {
            background: #28a745;
            color: white;
        }

        .badge-inactivo {
            background: #dc3545;
            color: white;
        }

        .btn-cerrar {
            padding: 8px 20px;
            border: none;
            background: linear-gradient(90deg, #dc3545, #c82333);
            color: white;
            border-radius: 20px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-cerrar:hover {
            background: linear-gradient(90deg, #c82333, #dc3545);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        }

        .btn-cerrar-todas {
            width: 100%;
            padding: 15px;
            border: none;
            background: linear-gradient(90deg, #ffc107, #ff9800);
            color: #1A3D7C;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            margin-top: 20px;
            transition: all 0.3s ease;
            text-transform: uppercase;
        }

        .btn-cerrar-todas:hover {
            background: linear-gradient(90deg, #ff9800, #ffc107);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4);
        }

        .info-text {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }

        .no-sesiones {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 18px;
        }
    </style>
</head>
<body>

<a href="interfaz_admin.php" class="btn-volver">
    ⬅ VOLVER
</a>

<div class="container">
    <div class="header-section">
        <h1><i class="bi bi-shield-lock-fill"></i> CONTROL DE SESIONES</h1>
        <p style="color: #666; margin-top: 10px; margin-bottom: 0;">Gestión de sesiones activas de jurados</p>
    </div>

    <div class="sesiones-section">
        <h3 style="color: #1A3D7C; margin-bottom: 20px; font-weight: bold;">
            <i class="bi bi-people-fill"></i> Jurados Registrados
        </h3>

        <div id="lista-jurados">
            <?php
            // Obtener TODOS los jurados
            $sql = "SELECT u.id, u.usuario, u.token_sesion, u.ultimo_acceso, u.ip_sesion 
                    FROM usuarios u 
                    WHERE u.rol_id = 2 
                    ORDER BY u.token_sesion IS NOT NULL DESC, u.ultimo_acceso DESC";
            $result = mysqli_query($conn, $sql);
            
            if (mysqli_num_rows($result) > 0) {
                $hay_activos = false;
                
                while ($jurado = mysqli_fetch_assoc($result)) {
                    $activo = !empty($jurado['token_sesion']);
                    
                    if ($activo) {
                        $hay_activos = true;
                        $tiempo = '';
                        if ($jurado['ultimo_acceso']) {
                            $minutos = floor((time() - strtotime($jurado['ultimo_acceso'])) / 60);
                            if ($minutos < 1) {
                                $tiempo = 'Activo ahora';
                            } elseif ($minutos < 60) {
                                $tiempo = "Hace $minutos min";
                            } else {
                                $horas = floor($minutos / 60);
                                $tiempo = "Hace $horas hora" . ($horas > 1 ? 's' : '');
                            }
                        }
                        
                        $clase = 'activo';
                        $badge = '<span class="badge-status badge-activo">🟢 SESIÓN ACTIVA</span>';
                    } else {
                        $tiempo = 'Sin sesión';
                        $clase = 'inactivo';
                        $badge = '<span class="badge-status badge-inactivo">🔴 SIN SESIÓN</span>';
                    }
                    
                    echo '<div class="jurado-card ' . $clase . '">';
                    echo '<div class="d-flex justify-content-between align-items-center">';
                    echo '<div>';
                    echo '<h5 style="color: #1A3D7C; margin-bottom: 5px; font-weight: bold;">';
                    echo '<i class="bi bi-person-circle"></i> ' . htmlspecialchars($jurado['usuario']);
                    echo '</h5>';
                    echo '<p class="info-text" style="margin-bottom: 5px;">';
                    echo '<i class="bi bi-clock"></i> ' . $tiempo;
                    echo '</p>';
                    if ($activo && $jurado['ip_sesion']) {
                        echo '<p class="info-text" style="margin-bottom: 0;">';
                        echo '<i class="bi bi-pc-display"></i> IP: ' . htmlspecialchars($jurado['ip_sesion']);
                        echo '</p>';
                    }
                    echo '</div>';
                    echo '<div class="text-end">';
                    echo $badge;
                    if ($activo) {
                        echo '<br><button onclick="cerrarSesionJurado(' . $jurado['id'] . ', \'' . htmlspecialchars($jurado['usuario']) . '\')" class="btn-cerrar mt-2">';
                        echo '<i class="bi bi-x-circle"></i> Cerrar Sesión';
                        echo '</button>';
                    }
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
                
                // Botón para cerrar todas las sesiones activas
                if ($hay_activos) {
                    echo '<button onclick="cerrarTodasSesiones()" class="btn-cerrar-todas">';
                    echo '<i class="bi bi-shield-x"></i> Cerrar Todas las Sesiones Activas';
                    echo '</button>';
                }
            } else {
                echo '<div class="no-sesiones">';
                echo '<i class="bi bi-inbox" style="font-size: 48px; color: #ccc;"></i>';
                echo '<p>No hay jurados registrados en el sistema</p>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</div>

<script>
async function cerrarSesionJurado(idJurado, nombreJurado) {
    if (!confirm('¿Cerrar la sesión de ' + nombreJurado + '?')) return;
    
    console.log("Cerrando sesión del jurado ID:", idJurado); // DEBUG
    
    try {
        const response = await fetch('cerrar_sesion_jurado.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'id_jurado=' + idJurado
        });
        
        const resultado = await response.text();
        console.log("Respuesta del servidor:", resultado); // DEBUG
        
        alert(resultado);
        location.reload();
    } catch (error) {
        alert('❌ Error al cerrar sesión');
        console.error(error);
    }
}

async function cerrarTodasSesiones() {
    if (!confirm('⚠️ ¿Cerrar TODAS las sesiones activas de jurados?\n\nEsta acción no se puede deshacer.')) return;
    
    try {
        const response = await fetch('cerrar_todas_sesiones.php', {
            method: 'POST'
        });
        
        const resultado = await response.text();
        alert(resultado);
        location.reload();
    } catch (error) {
        alert('❌ Error al cerrar sesiones');
        console.error(error);
    }
}

// Auto-refrescar cada 10 segundos
setInterval(() => location.reload(), 10000);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>