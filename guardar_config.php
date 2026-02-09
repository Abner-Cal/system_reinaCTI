<?php 
include "conexion.php";

// Desactivar todas las configuraciones anteriores
$conn->query("UPDATE configuracion SET activo = 0");

// Limpiar registros antiguos (mantener solo los últimos 100)
$conn->query("DELETE FROM configuracion 
              WHERE activo = 0 
              AND id < (SELECT max_id FROM (SELECT MAX(id) - 100 AS max_id FROM configuracion) AS tmp)");

$id_etapa = $_POST['id_etapa'] ?? null; 
$id_candidata = $_POST['id_candidata'] ?? null;

// Determinar si es modo espera o modo votación
if (isset($_POST['accion']) && $_POST['accion'] === 'espera') {
    // Modo espera: usar 0 en ambos campos
    $sql = "INSERT INTO configuracion (id_etapa, id_candidata, activo) 
            VALUES (0, 0, 1)";
} else {
    // Modo votación: validar que vengan los valores
    if (!$id_etapa || !$id_candidata) {
        echo "❌ Error: Debe seleccionar candidata y etapa";
        exit;
    }
    
    $id_etapa = (int)$id_etapa;
    $id_candidata = (int)$id_candidata;
    
    $sql = "INSERT INTO configuracion (id_etapa, id_candidata, activo) 
            VALUES ($id_etapa, $id_candidata, 1)";
}

if ($conn->query($sql) === TRUE) {
    echo "✅ Configuración guardada correctamente.";
} else {
    echo "❌ Error: " . $conn->error;
}
?>