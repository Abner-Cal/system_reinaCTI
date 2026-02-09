<?php
// Evitar caché
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

include "conexion.php";

// Función para obtener la configuración activa
function getConfig($conn) {
    // Obtener la configuración activa más reciente
    $sqlConf = "SELECT id_candidata, id_etapa FROM configuracion 
                WHERE activo = 1 
                ORDER BY id DESC 
                LIMIT 1";
    $resultConf = $conn->query($sqlConf);
    
    $data = [
        'mostrar_espera' => true,
        'candidata' => null,
        'aspectos' => [],
        'timestamp' => time()
    ];

    if ($resultConf && $resultConf->num_rows > 0) {
        $conf = $resultConf->fetch_assoc();
        
        // Si ambos son 0 o vacíos, mostrar espera
        if (empty($conf['id_candidata']) || empty($conf['id_etapa']) ||
            $conf['id_candidata'] == 0 || $conf['id_etapa'] == 0) {
            return $data; // Modo espera
        }

        // Obtener datos de la candidata y etapa
        $id_candidata = (int)$conf['id_candidata'];
        $id_etapa = (int)$conf['id_etapa'];
        
        $sql = "SELECT c.id_candidata, c.nombre AS nombre_candidata, c.frase, c.descripcion, c.fotografia,
                       e.id AS id_etapa, e.nombre AS nombre_etapa,
                       a.nombre_aspecto
                FROM candidatas c
                CROSS JOIN etapa e
                LEFT JOIN aspectos a ON e.id = a.id_etapa
                WHERE c.id_candidata = $id_candidata AND e.id = $id_etapa";
        
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $candidata = null;
            $aspectos = [];
            
            while ($row = $result->fetch_assoc()) {
                if ($candidata === null) {
                    $candidata = [
                        'id' => $row['id_candidata'],
                        'id_etapa' => $row['id_etapa'],
                        'nombre' => $row['nombre_candidata'],
                        'frase' => $row['frase'],
                        'descripcion' => $row['descripcion'],
                        'fotografia' => $row['fotografia'],
                        'etapa' => $row['nombre_etapa']
                    ];
                }
                if (!empty($row['nombre_aspecto'])) {
                    $aspectos[] = $row['nombre_aspecto'];
                }
            }
            
            // Solo cambiar a modo votación si se encontró la candidata
            if ($candidata !== null) {
                $data['mostrar_espera'] = false;
                $data['candidata'] = $candidata;
                $data['aspectos'] = $aspectos;
            }
        }
    }
    
    return $data;
}

// AJAX - Verificar sesión en las peticiones AJAX
if (isset($_GET['ajax'])) {
    session_start();
    
    // Verificar que exista sesión
    if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['token'])) {
        header('Content-Type: application/json');
        echo json_encode(['error' => 'sesion_invalida', 'redirect' => 'index.php']);
        exit;
    }
    
    // Verificar token en BD
    $id_usuario = $_SESSION['id_usuario'];
    $token_sesion = mysqli_real_escape_string($conn, $_SESSION['token']);
    
    $sql = "SELECT token_sesion FROM usuarios WHERE id = $id_usuario";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // Si el token fue borrado o no coincide
        if ($user['token_sesion'] === null || $user['token_sesion'] === '' || $user['token_sesion'] !== $token_sesion) {
            session_unset();
            session_destroy();
            header('Content-Type: application/json');
            echo json_encode(['error' => 'sesion_cerrada', 'redirect' => 'index.php']);
            exit;
        }
        
        // Actualizar último acceso
        mysqli_query($conn, "UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = $id_usuario");
    } else {
        header('Content-Type: application/json');
        echo json_encode(['error' => 'usuario_no_existe', 'redirect' => 'index.php']);
        exit;
    }
    
    // Si llegamos aquí, la sesión es válida
    header('Content-Type: application/json');
    echo json_encode(getConfig($conn));
    exit;
}

// VERIFICACIÓN INICIAL - Solo para carga normal de la página (no AJAX)
include "verificar_sesion.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel Jurado</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    height: 100vh;
    overflow: hidden;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #4A90E2 0%, #1A3D7C 100%);
    color: #1A3D7C;
}

#content {
    width: 100%;
    height: 100vh;
    display: flex;
    flex-direction: column;
}

h1 {
    text-align: center;
    color: #FDFDFD;
    font-size: 48px;
    font-weight: bold;
    margin: 20px 0 10px 0;
    text-transform: uppercase;
    letter-spacing: 3px;
    text-shadow: 0 4px 8px rgba(0,0,0,0.3);
    flex-shrink: 0;
}

.container {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    gap: 30px;
    flex: 1;
    padding: 0 20px;
    overflow-y: auto;
    max-height: calc(100vh - 150px);
}

.left-column, .center-column, .right-column {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.left-column, .right-column { flex: 1; }
.center-column { flex: 1.2; align-items: center; }

.box, .des {
    background: #FDFDFD;
    border-radius: 20px;
    padding: 25px;
    font-weight: bold;
    font-size: 20px;
    text-align: center;
    box-shadow: 0 8px 25px rgba(26,61,124,0.2);
    border: 2px solid #E5E5E5;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.box:hover, .des:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(26,61,124,0.3);
    border-color: #4A90E2;
}

.des { min-height: 200px; }

.foto {
    width: 100%;
    max-width: 450px;
    height: 550px;
    background: linear-gradient(135deg, #D4AF37, #F8D7DA);
    border-radius: 20px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    padding: 5px;
    box-shadow: 0 10px 40px rgba(212,175,55,0.4);
    animation: fadeIn 1s ease-in-out;
}

.foto img {
    width: 100%;
    height: 90%;
    object-fit: cover;
    border-radius: 20px;
}

.nombre-candidata {
    margin-top: 10px;
    font-size: 20px;
    font-weight: bold;
    color: #1A3D7C;
    text-align: center;
    text-transform: uppercase;
}

.aspects {
    background: #FDFDFD;
    border-radius: 20px;
    padding: 20px;
    width: 100%;
    box-shadow: 0 8px 25px rgba(26,61,124,0.2);
    border: 2px solid #E5E5E5;
}

.aspects h3 {
    text-transform: uppercase;
    font-size: 18px;
    margin-bottom: 15px;
    color: #1A3D7C;
    letter-spacing: 1px;
}

.aspect-btn {
    display: block;
    width: 80%;
    margin: 10px auto;
    padding: 10px;
    border-radius: 25px;
    border: none;
    background: linear-gradient(90deg, #4A90E2, #1A3D7C);
    color: white;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(26,61,124,0.3);
    transition: all 0.3s ease;
}

.aspect-btn:hover {
    transform: translateY(-3px);
    background: linear-gradient(90deg, #1A3D7C, #4A90E2);
    box-shadow: 0 6px 20px rgba(26,61,124,0.4);
}

.puntaje {
    background: #FDFDFD;
    border-radius: 20px;
    padding: 20px;
    width: 100%;
    box-shadow: 0 8px 25px rgba(26,61,124,0.2);
    border: 2px solid #E5E5E5;
    text-align: center;
}

.puntaje label {
    display: block;
    font-weight: bold;
    margin-bottom: 10px;
    font-size: 18px;
}

.puntaje-input {
    width: 60%;
    padding: 12px;
    border-radius: 25px;
    border: 2px solid #4A90E2;
    font-weight: bold;
    font-size: 20px;
    text-align: center;
    margin-bottom: 15px;
}

.puntaje-input:focus {
    outline: none;
    border-color: #D4AF37;
    box-shadow: 0 0 10px rgba(212,175,55,0.3);
}

.puntaje-input:disabled {
    background: #e9ecef !important;
    cursor: not-allowed !important;
    color: #6c757d;
}

.enviar-btn {
    padding: 12px 25px;
    border-radius: 25px;
    border: none;
    background: linear-gradient(90deg, #D4AF37, #F8D7DA);
    font-weight: bold;
    cursor: pointer;
    color: #1A3D7C;
    font-size: 16px;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.enviar-btn:hover {
    background: linear-gradient(90deg, #F8D7DA, #D4AF37);
    transform: scale(1.05);
    box-shadow: 0 6px 20px rgba(212,175,55,0.4);
}

.enviar-btn:disabled {
    background: #6c757d !important;
    cursor: not-allowed !important;
    opacity: 0.6;
    transform: none !important;
}

.enviar-btn:disabled:hover {
    transform: none !important;
    box-shadow: none !important;
}

.mensaje-voto {
    animation: slideIn 0.5s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

footer {
    text-align: center;
    font-size: 24px;
    font-weight: bold;
    color: #D4AF37;
    background: linear-gradient(90deg, #1A3D7C, #4A90E2);
    padding: 15px 0;
    letter-spacing: 2px;
    flex-shrink: 0;
    margin-top: auto;
}

@keyframes fadeIn {
    from {opacity:0; transform: scale(0.95);}
    to {opacity:1; transform: scale(1);}
}

@media (max-width: 900px) {
    .container { 
        flex-direction: column; 
        align-items: center; 
        padding: 10px;
    }
    .left-column, .center-column, .right-column { 
        width: 90%; 
        align-items: center; 
    }
    .aspect-btn, .puntaje-input, .enviar-btn { width: 90%; }
    h1 { font-size: 32px; }
    footer { font-size: 18px; }
}
    
    @keyframes fadeOut {
    0% {
        opacity: 1;
    }
    70% {
        opacity: 1;
    }
    100% {
        opacity: 0;
    }
}

.mensaje-voto {
    animation: slideIn 0.5s ease-out;
}
    
    .notificacion-reinicio {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    background: linear-gradient(90deg, #ffc107, #ff9800);
    color: #1A3D7C;
    padding: 20px 40px;
    border-radius: 25px;
    font-weight: bold;
    font-size: 18px;
    box-shadow: 0 10px 40px rgba(255, 193, 7, 0.5);
    z-index: 10000;
    animation: bounceIn 0.6s ease-out;
}

@keyframes bounceIn {
    0% {
        opacity: 0;
        transform: translateX(-50%) translateY(-100px);
    }
    60% {
        opacity: 1;
        transform: translateX(-50%) translateY(10px);
    }
    80% {
        transform: translateX(-50%) translateY(-5px);
    }
    100% {
        transform: translateX(-50%) translateY(0);
    }
}
    
</style>
</head>
<body>
<div id="content"></div>

<script>
let ultimaVista = null;
let puntajes = {};
let ultimoTimestamp = 0;
let totalVotosAnterior = null; // Nueva variable para detectar reinicios
let candidataActualId = null;
let etapaActualId = null;
    
// Función para verificar si ya votó
async function verificarVoto(idCandidato, idEtapa, forzarActualizacion = false) {
    try {
        const formData = new FormData();
        formData.append('id_candidata', idCandidato);
        formData.append('id_etapa', idEtapa);

        const response = await fetch('verificar_voto.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        const input = document.querySelector('.puntaje-input');
        const btnEnviar = document.querySelector('.enviar-btn');
        const mensajeDiv = document.querySelector('.mensaje-voto');

        // Si no existen los elementos, salir
        if (!input || !btnEnviar || !mensajeDiv) return;

        // Detectar si hubo un reinicio de votación
        if (totalVotosAnterior !== null && data.total_votos < totalVotosAnterior) {
            console.log('🔄 Reinicio de votación detectado! Desbloqueando...');
            forzarActualizacion = true;
            
            // Mostrar notificación flotante
            const notif = document.createElement('div');
            notif.className = 'notificacion-reinicio';
            notif.innerHTML = '🔄 ¡Votación Reiniciada! Puedes votar nuevamente';
            document.body.appendChild(notif);
            
            // Remover notificación después de 4 segundos
            setTimeout(() => {
                notif.style.animation = 'fadeOut 1s forwards';
                setTimeout(() => notif.remove(), 1000);
            }, 4000);
        }
        
        totalVotosAnterior = data.total_votos;

        if (data.ya_voto && !forzarActualizacion) {
            // Ya votó - Bloquear
            input.disabled = true;
            input.value = data.puntaje;
            input.style.background = '#e9ecef';
            input.style.cursor = 'not-allowed';
            
            btnEnviar.disabled = true;
            btnEnviar.style.background = '#6c757d';
            btnEnviar.style.cursor = 'not-allowed';
            btnEnviar.textContent = 'Ya Votaste';
            
            mensajeDiv.innerHTML = `
                <div style="background: linear-gradient(90deg, rgba(40,167,69,0.1), rgba(40,167,69,0.2)); 
                            border-left: 4px solid #28a745; 
                            padding: 15px; 
                            border-radius: 10px;
                            color: #155724;
                            font-weight: bold;
                            text-align: left;
                            margin-top: 10px;">
                    ✅ Ya votaste por esta candidata en esta etapa<br>
                    <small style="font-weight: normal;">Tu voto: ${data.puntaje} puntos</small>
                </div>
            `;
            mensajeDiv.style.display = 'block';
        } else {
            // Puede votar - Habilitar (o reinicio detectado)
            input.disabled = false;
            // NO limpiar el valor si el usuario está escribiendo
            // Solo limpiar si está forzando actualización (reinicio)
            if (forzarActualizacion) {
                input.value = '';
            }
            input.style.background = '#FDFDFD';
            input.style.cursor = 'text';
            
            btnEnviar.disabled = false;
            btnEnviar.style.background = 'linear-gradient(90deg, #D4AF37, #F8D7DA)';
            btnEnviar.style.cursor = 'pointer';
            btnEnviar.textContent = 'Enviar';
            
            if (forzarActualizacion) {
                mensajeDiv.innerHTML = `
                    <div style="background: linear-gradient(90deg, rgba(255,193,7,0.1), rgba(255,193,7,0.2)); 
                                border-left: 4px solid #ffc107; 
                                padding: 15px; 
                                border-radius: 10px;
                                color: #856404;
                                font-weight: bold;
                                text-align: left;
                                margin-top: 10px;
                                animation: fadeOut 3s forwards;">
                        🔄 Votación reiniciada - Puedes votar nuevamente
                    </div>
                `;
                mensajeDiv.style.display = 'block';
                
                // Ocultar mensaje después de 3 segundos
                setTimeout(() => {
                    mensajeDiv.style.display = 'none';
                }, 3000);
            } else {
                // Solo ocultar mensaje si no hay voto, no limpiar nada más
                if (mensajeDiv.style.display === 'block') {
                    mensajeDiv.style.display = 'none';
                }
            }
        }
        
        // Guardar IDs actuales para comparación
        candidataActualId = idCandidato;
        etapaActualId = idEtapa;
        
    } catch (error) {
        console.error('Error verificando voto:', error);
    }
}

// Función para enviar el voto
async function enviarVoto(idCandidato, idEtapa, input, key) {
    const puntaje = parseFloat(input.value);
    
    // Validaciones
    if (isNaN(puntaje)) {
        alert("❌ Por favor ingrese un puntaje válido");
        return;
    }
    
    if (puntaje < 0 || puntaje > 15) {
        alert("❌ El puntaje debe estar entre 0 y 15");
        return;
    }
    
    if (!confirm(`¿Confirmas tu voto de ${puntaje} puntos?\n\n⚠️ No podrás cambiar tu voto después.`)) {
        return;
    }
    
    const formData = new FormData();
    formData.append('id_candidata', idCandidato);
    formData.append('id_etapa', idEtapa);
    formData.append('puntaje', puntaje);

    try {
        const res = await fetch('guardar_puntaje.php', { 
            method: 'POST', 
            body: formData 
        });
        
        const json = await res.json();
        
        if (json.success) {
            alert("✅ Voto registrado correctamente: " + json.puntaje + " puntos");
            
            // Limpiar y bloquear
            delete puntajes[key];
            
            // Verificar de nuevo para actualizar interfaz
            await verificarVoto(idCandidato, idEtapa);
        } else {
            alert("❌ " + (json.error || "Error desconocido"));
        }
    } catch (err) {
        console.error("Error enviando voto:", err);
        alert("❌ Error de conexión al enviar el voto");
    }
}

async function actualizar() {
    try {
        let resp = await fetch("pan_jurado.php?ajax=1&t=" + Date.now());
        let data = await resp.json();
        
        // VERIFICAR SI HAY ERROR DE SESIÓN
        if (data.error) {
            console.log("Error de sesión detectado:", data.error);
            
            if (data.error === 'sesion_cerrada') {
                alert('⚠️ Tu sesión fue cerrada desde el panel de administración.');
            } else if (data.error === 'sesion_invalida') {
                alert('⚠️ Tu sesión ha expirado.');
            } else if (data.error === 'usuario_no_existe') {
                alert('⚠️ Error de autenticación.');
            }
            
            // Redirigir al login
            if (data.redirect) {
                window.location.href = data.redirect + '?error=' + data.error;
            } else {
                window.location.href = 'index.php';
            }
            return;
        }
        
        let content = document.getElementById('content');

        // MODO ESPERA
        if (data.mostrar_espera) {
            if (ultimaVista !== 'espera') {
                content.innerHTML = `<img src="esperas.jpg" 
                     style="width:100vw; height:100vh; object-fit:cover; display:block;">`;
                ultimaVista = 'espera';
                console.log("Mostrando panel de espera");
            }
            return;
        }

        // MODO VOTACIÓN
        let key = data.candidata.nombre + "_" + data.candidata.etapa;
        
        if (!document.querySelector('.container') || ultimaVista !== key) {
            ultimaVista = key;
            console.log("Mostrando candidata:", data.candidata.nombre, "- Etapa:", data.candidata.etapa);

            content.innerHTML = `
                <h1 class="etapa"></h1>
                <div class="container">
                    <div class="left-column">
                        <div class="box frase"></div>
                        <div class="des descripcion"></div>
                    </div>
                    <div class="center-column">
                        <div class="foto">
                            <img src="" alt="Foto de la Candidata">
                            <div class="nombre-candidata"></div>
                        </div>
                    </div>
                    <div class="right-column">
                        <div class="aspects"><h3>Aspectos a Calificar</h3></div>
                        <div class="puntaje">
                            <label>Puntaje Final (0-15)</label>
                            <input type="number" class="puntaje-input" min="0" max="15" step="0.1" placeholder="0.0">
                            <button class="enviar-btn">Enviar</button>
                            <div class="mensaje-voto" style="display: none;"></div>
                        </div>
                    </div>
                </div>
                <footer>ELECCIÓN REINA CTI 2026-2027</footer>
            `;

            // Agregar aspectos dinámicamente
            let aspectsDiv = document.querySelector('.aspects');
            data.aspectos.forEach(a => {
                let btn = document.createElement('button');
                btn.className = 'aspect-btn';
                btn.textContent = a;
                aspectsDiv.appendChild(btn);
            });

            // Verificar si ya votó por esta candidata en esta etapa
            await verificarVoto(data.candidata.id, data.candidata.id_etapa);

            // Configurar input de puntaje
            let input = document.querySelector('.puntaje-input');
            input.value = puntajes[key] || '';
            input.oninput = () => { 
                puntajes[key] = input.value;
                // Validar que no exceda 15
                if (parseFloat(input.value) > 15) {
                    input.value = 15;
                    puntajes[key] = 15;
                }
            };

            // Configurar botón enviar
            document.querySelector('.enviar-btn').onclick = async () => {
                await enviarVoto(data.candidata.id, data.candidata.id_etapa, input, key);
            };
        }

        // Actualizar contenido dinámico
        document.querySelector('.etapa').textContent = data.candidata.etapa;
        document.querySelector('.frase').textContent = data.candidata.frase;
        document.querySelector('.descripcion').textContent = data.candidata.descripcion;
        document.querySelector('.foto img').src = `IMAGES/${data.candidata.fotografia}`;
        document.querySelector('.nombre-candidata').textContent = data.candidata.nombre;

        // NUEVO: Verificar periódicamente si hubo cambios en los votos
        if (candidataActualId === data.candidata.id && etapaActualId === data.candidata.id_etapa) {
            // Estamos en la misma candidata/etapa, verificar si hubo reinicio
            await verificarVoto(data.candidata.id, data.candidata.id_etapa);
        }
    } catch (err) {
        console.error("Error cargando datos:", err);
    }
}

// Iniciar actualización automática
document.addEventListener('DOMContentLoaded', () => {
    console.log("Panel de jurado iniciado");
    actualizar();
    setInterval(actualizar, 2000); // Actualizar cada 2 segundos
});
</script>
</body>
</html>