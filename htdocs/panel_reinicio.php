<?php
include "verificar_sesion.php";

// Verificar que sea admin
if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: index.php");
    exit;
}

include "conexion.php";

// Obtener etapas para el selector
$sqlEtapas = "SELECT id, nombre FROM etapa ORDER BY nombre";
$resultEtapas = mysqli_query($conn, $sqlEtapas);
$etapas = [];
while($row = mysqli_fetch_assoc($resultEtapas)) {
    $etapas[] = $row;
}

// Obtener candidatas para el selector
$sqlCandidatas = "SELECT id_candidata, nombre FROM candidatas ORDER BY nombre";
$resultCandidatas = mysqli_query($conn, $sqlCandidatas);
$candidatas = [];
while($row = mysqli_fetch_assoc($resultCandidatas)) {
    $candidatas[] = $row;
}

// Contar total de votos
$sqlCount = "SELECT COUNT(*) as total FROM votacion";
$resultCount = mysqli_query($conn, $sqlCount);
$totalVotos = mysqli_fetch_assoc($resultCount)['total'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reiniciar Votación</title>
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
            max-width: 800px;
            margin: 0 auto;
        }

        .header-section {
            background: rgba(253, 253, 253, 0.98);
            border-radius: 25px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(26, 61, 124, 0.4);
            border: 3px solid #dc3545;
            text-align: center;
        }

        h1 {
            color: #dc3545;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 36px;
        }

        .warning-banner {
            background: linear-gradient(90deg, rgba(220,53,69,0.1), rgba(220,53,69,0.2));
            border-left: 5px solid #dc3545;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            color: #721c24;
            font-weight: bold;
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

        .opciones-section {
            background: rgba(253, 253, 253, 0.98);
            border-radius: 25px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(26, 61, 124, 0.4);
            border: 2px solid #E5E5E5;
            margin-bottom: 20px;
        }

        .opcion-card {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .opcion-card:hover {
            border-color: #4A90E2;
            box-shadow: 0 4px 15px rgba(74, 144, 226, 0.2);
        }

        .opcion-card h3 {
            color: #1A3D7C;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .opcion-card p {
            color: #666;
            margin-bottom: 15px;
        }

        select {
            width: 100%;
            padding: 12px;
            border-radius: 25px;
            border: 2px solid #4A90E2;
            font-size: 16px;
            margin-bottom: 15px;
            background: white;
        }

        select:focus {
            outline: none;
            border-color: #D4AF37;
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.3);
        }

        .btn-eliminar {
            padding: 12px 30px;
            border-radius: 25px;
            border: none;
            background: linear-gradient(90deg, #dc3545, #c82333);
            color: white;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            width: 100%;
        }

        .btn-eliminar:hover {
            background: linear-gradient(90deg, #c82333, #dc3545);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
        }

        .btn-eliminar-todo {
            background: linear-gradient(90deg, #721c24, #dc3545);
        }

        .btn-eliminar-todo:hover {
            background: linear-gradient(90deg, #dc3545, #721c24);
        }

        .stats-box {
            background: linear-gradient(90deg, rgba(74, 144, 226, 0.1), rgba(74, 144, 226, 0.2));
            border-left: 5px solid #4A90E2;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .stats-box h4 {
            color: #1A3D7C;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .stats-number {
            font-size: 48px;
            font-weight: bold;
            color: #4A90E2;
        }
    </style>
</head>
<body>

<a href="interfaz_admin.php" class="btn-volver">
    ⬅ VOLVER
</a>

<div class="container">
    <div class="header-section">
        <h1><i class="bi bi-trash3-fill"></i> REINICIAR VOTACIÓN</h1>
        <div class="warning-banner">
            <i class="bi bi-exclamation-triangle-fill"></i> ¡PRECAUCIÓN! 
            Estas acciones eliminarán votos de forma permanente y no se pueden deshacer.
        </div>
    </div>

    <div class="stats-box">
        <h4><i class="bi bi-bar-chart-fill"></i> Estadísticas Actuales</h4>
        <div class="stats-number"><?php echo $totalVotos; ?></div>
        <p style="margin: 0; color: #666;">Votos registrados en total</p>
    </div>

    <div class="opciones-section">
        <h2 style="color: #1A3D7C; margin-bottom: 25px; font-weight: bold;">
            <i class="bi bi-gear-fill"></i> Opciones de Reinicio
        </h2>

        <!-- Opción 1: Eliminar por Etapa -->
        <div class="opcion-card">
            <h3><i class="bi bi-calendar-event"></i> Eliminar votos por Etapa</h3>
            <p>Elimina todos los votos de una etapa específica. Los votos de otras etapas no se verán afectados.</p>
            
            <select id="etapa-select">
                <option value="">-- Seleccione una etapa --</option>
                <?php foreach($etapas as $etapa): ?>
                    <option value="<?php echo $etapa['id']; ?>">
                        <?php echo htmlspecialchars($etapa['nombre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <button class="btn-eliminar" onclick="eliminarPorEtapa()">
                <i class="bi bi-trash"></i> Eliminar Votos de esta Etapa
            </button>
        </div>

        <!-- Opción 2: Eliminar por Candidata y Etapa -->
        <div class="opcion-card">
            <h3><i class="bi bi-person-x"></i> Eliminar votos de Candidata en Etapa</h3>
            <p>Elimina los votos de una candidata específica en una etapa específica.</p>
            
            <select id="candidata-select">
                <option value="">-- Seleccione una candidata --</option>
                <?php foreach($candidatas as $candidata): ?>
                    <option value="<?php echo $candidata['id_candidata']; ?>">
                        <?php echo htmlspecialchars($candidata['nombre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <select id="etapa-select-2">
                <option value="">-- Seleccione una etapa --</option>
                <?php foreach($etapas as $etapa): ?>
                    <option value="<?php echo $etapa['id']; ?>">
                        <?php echo htmlspecialchars($etapa['nombre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <button class="btn-eliminar" onclick="eliminarPorCandidataEtapa()">
                <i class="bi bi-trash"></i> Eliminar Votos Específicos
            </button>
        </div>

        <!-- Opción 3: Eliminar TODO -->
        <div class="opcion-card" style="border-color: #dc3545; background: linear-gradient(90deg, rgba(220,53,69,0.05), rgba(220,53,69,0.1));">
            <h3 style="color: #dc3545;"><i class="bi bi-exclamation-octagon-fill"></i> Eliminar TODOS los votos</h3>
            <p style="color: #721c24; font-weight: bold;">
                ⚠️ Esta acción eliminará TODOS los votos de TODAS las candidatas en TODAS las etapas.
                Solo usar en caso de reinicio completo del sistema.
            </p>
            
            <button class="btn-eliminar btn-eliminar-todo" onclick="eliminarTodo()">
                <i class="bi bi-trash3-fill"></i> ELIMINAR TODOS LOS VOTOS
            </button>
        </div>
    </div>
</div>

<script>
async function eliminarPorEtapa() {
    const etapa = document.getElementById('etapa-select').value;
    
    if (!etapa) {
        alert('❌ Selecciona una etapa');
        return;
    }
    
    if (!confirm('¿Estás seguro de eliminar todos los votos de esta etapa?\n\nEsta acción no se puede deshacer.')) {
        return;
    }
    
    await ejecutarEliminacion({ id_etapa: etapa });
}

async function eliminarPorCandidataEtapa() {
    const candidata = document.getElementById('candidata-select').value;
    const etapa = document.getElementById('etapa-select-2').value;
    
    if (!candidata || !etapa) {
        alert('❌ Selecciona una candidata y una etapa');
        return;
    }
    
    if (!confirm('¿Estás seguro de eliminar los votos de esta candidata en esta etapa?\n\nEsta acción no se puede deshacer.')) {
        return;
    }
    
    await ejecutarEliminacion({ id_candidata: candidata, id_etapa: etapa });
}

async function eliminarTodo() {
    const confirmacion1 = confirm('⚠️ ¿Estás ABSOLUTAMENTE SEGURO de eliminar TODOS los votos?\n\nEsta acción es IRREVERSIBLE.');
    
    if (!confirmacion1) return;
    
    const confirmacion2 = confirm('⚠️ ÚLTIMA ADVERTENCIA\n\nSe eliminarán todos los votos de todas las candidatas en todas las etapas.\n\n¿Continuar?');
    
    if (!confirmacion2) return;
    
    await ejecutarEliminacion({});
}

async function ejecutarEliminacion(datos) {
    try {
        console.log('Enviando datos:', datos);
        
        const formData = new FormData();
        
        if (datos.id_etapa) {
            formData.append('id_etapa', datos.id_etapa);
        }
        if (datos.id_candidata) {
            formData.append('id_candidata', datos.id_candidata);
        }
        
        console.log('Haciendo petición a reiniciar_votacion.php');
        
        const response = await fetch('reiniciar_votacion.php', {
            method: 'POST',
            body: formData,
            credentials: 'same-origin' // IMPORTANTE: Mantener cookies de sesión
        });
        
        console.log('Respuesta recibida:', response);
        
        if (!response.ok) {
            throw new Error('HTTP error! status: ' + response.status);
        }
        
        const textoRespuesta = await response.text();
        console.log('Texto respuesta:', textoRespuesta);
        
        let resultado;
        try {
            resultado = JSON.parse(textoRespuesta);
        } catch (e) {
            console.error('Error parseando JSON:', e);
            console.error('Respuesta recibida:', textoRespuesta);
            alert('❌ Error: La respuesta del servidor no es válida.\n\nRevisa la consola (F12) para más detalles.');
            return;
        }
        
        if (resultado.success) {
            alert(`✅ ${resultado.mensaje}\n\nVotos eliminados: ${resultado.votos_eliminados}`);
            
            // En lugar de location.reload(), actualizar solo las estadísticas
            setTimeout(() => {
                window.location.href = 'panel_reinicio.php'; // Redirigir sin recargar
            }, 1000);
        } else {
            alert(`❌ ${resultado.error}`);
        }
    } catch (error) {
        console.error('Error completo:', error);
        alert('❌ Error de conexión: ' + error.message);
    }
}
    
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>