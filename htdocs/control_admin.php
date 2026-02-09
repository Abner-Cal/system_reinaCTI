<?php
include "conexion.php";

$sqlEtapas = "SELECT id, nombre FROM etapa";
$resultEtapas = $conn->query($sqlEtapas);
$etapas = [];
while($row = $resultEtapas->fetch_assoc()){
    $etapas[] = $row;
}

$sqlCandidatas = "SELECT id_candidata, nombre FROM candidatas";
$resultCandidatas = $conn->query($sqlCandidatas);
$candidatas = [];
while($row = $resultCandidatas->fetch_assoc()){
    $candidatas[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Configuración</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #1A3D7C 0%, #4A90E2 100%);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: #1A3D7C;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
        }
        
        form {
            background: #FDFDFD;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(26, 61, 124, 0.3);
            width: 450px;
            text-align: center;
            animation: caida 0.8s ease-out;
            border: 2px solid #E5E5E5;
        }
        
        h2 {
            color: #1A3D7C;
            font-size: 32px;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: bold;
        }
        
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            text-align: left;
            color: #1A3D7C;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        select {
            width: 100%;
            padding: 14px;
            border-radius: 25px;
            border: 2px solid #4A90E2;
            margin-bottom: 25px;
            font-size: 15px;
            text-align: center;
            background-color: #FDFDFD;
            color: #1A3D7C;
            font-weight: 500;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        
        select:focus {
            outline: none;
            border-color: #D4AF37;
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.3);
        }
        
        select option {
            padding: 10px;
            background: #FDFDFD;
            color: #1A3D7C;
        }
        
        button {
            padding: 14px 28px;
            margin: 10px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .btn-guardar {
            background: linear-gradient(90deg, #4A90E2, #1A3D7C);
            color: white;
        }
        
        .btn-guardar:hover {
            background: linear-gradient(90deg, #1A3D7C, #4A90E2);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(26, 61, 124, 0.4);
        }
        
        .btn-espera {
            background: linear-gradient(90deg, #D4AF37, #F8D7DA);
            color: #1A3D7C;
        }
        
        .btn-espera:hover {
            background: linear-gradient(90deg, #F8D7DA, #D4AF37);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
        }
        
        .btn-volver {
            position: absolute;
            top: 30px;
            right: 30px;
            background: linear-gradient(90deg, #7B1E3A, #F8D7DA);
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(123, 30, 58, 0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 14px;
        }
        
        .btn-volver:hover {
            background: linear-gradient(90deg, #F8D7DA, #7B1E3A);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(123, 30, 58, 0.4);
        }

        #mensaje {
            margin-top: 20px;
            padding: 15px;
            border-radius: 15px;
            text-align: center;
            font-weight: bold;
            display: none;
        }

        #mensaje.success {
            background: rgba(74, 144, 226, 0.2);
            color: #1A3D7C;
            border: 2px solid #4A90E2;
        }

        #mensaje.error {
            background: rgba(123, 30, 58, 0.2);
            color: #7B1E3A;
            border: 2px solid #7B1E3A;
        }

        @keyframes caida {
            0% {
                opacity: 0;
                transform: translateY(-50px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<a href="interfaz_admin.php" class="btn-volver">⮌ Volver</a>

    <form id="formConfig">
        <h2>Configuración</h2>
        
        <label for="etapa">Etapa:</label>
        <select name="id_etapa" id="etapa">
            <option value="">-- Seleccione etapa --</option>
            <?php foreach($etapas as $etapa): ?>
                <option value="<?php echo $etapa['id']; ?>"><?php echo $etapa['nombre']; ?></option>
            <?php endforeach; ?>
        </select>

        <label for="candidata">Candidata:</label>
        <select name="id_candidata" id="candidata">
            <option value="">-- Seleccione candidata --</option>
            <?php foreach($candidatas as $c): ?>
                <option value="<?php echo $c['id_candidata']; ?>"><?php echo $c['nombre']; ?></option>
            <?php endforeach; ?>
        </select>

        <button type="button" class="btn-guardar" onclick="guardarConfiguracion()">Guardar Configuración</button>
        <button type="button" class="btn-espera" onclick="activarEspera()">Panel de Espera</button>

        <div id="mensaje"></div>
    </form>

<script>
// Función para guardar configuración con candidata y etapa
function guardarConfiguracion() {
    const etapa = document.getElementById('etapa').value;
    const candidata = document.getElementById('candidata').value;

    // Validar que ambos campos estén seleccionados
    if (!etapa || !candidata) {
        mostrarMensaje('❌ Debe seleccionar una etapa y una candidata', 'error');
        return;
    }

    const formData = new FormData();
    formData.append('id_etapa', etapa);
    formData.append('id_candidata', candidata);

    enviarConfiguracion(formData);
}

// Función para activar panel de espera (sin validación)
function activarEspera() {
    const formData = new FormData();
    formData.append('accion', 'espera');

    enviarConfiguracion(formData);
}

// Función común para enviar la configuración
async function enviarConfiguracion(formData) {
    try {
        const response = await fetch('guardar_config.php', {
            method: 'POST',
            body: formData
        });

        const resultado = await response.text();
        
        if (resultado.includes('✅')) {
            mostrarMensaje(resultado, 'success');
            // Limpiar selección después de guardar
            document.getElementById('etapa').value = '';
            document.getElementById('candidata').value = '';
        } else {
            mostrarMensaje(resultado, 'error');
        }
    } catch (error) {
        mostrarMensaje('❌ Error de conexión', 'error');
        console.error('Error:', error);
    }
}

// Función para mostrar mensajes
function mostrarMensaje(texto, tipo) {
    const mensaje = document.getElementById('mensaje');
    mensaje.textContent = texto;
    mensaje.className = tipo;
    mensaje.style.display = 'block';

    // Ocultar mensaje después de 4 segundos
    setTimeout(() => {
        mensaje.style.display = 'none';
    }, 4000);
}
</script>

</body>
</html>