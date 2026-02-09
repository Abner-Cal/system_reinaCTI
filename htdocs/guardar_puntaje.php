<?php
session_start();
include("conexion.php");

header('Content-Type: application/json');

// Verificar sesión
if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['token'])) {
    echo json_encode(['success' => false, 'error' => 'Sesión inválida']);
    exit;
}

$id_jurado = $_SESSION['id_usuario'];
$id_candidata = $_POST['id_candidata'] ?? 0;
$id_etapa = $_POST['id_etapa'] ?? 0;
$puntaje = $_POST['puntaje'] ?? 0;

// Validar datos
$id_candidata = (int)$id_candidata;
$id_etapa = (int)$id_etapa;
$puntaje = floatval($puntaje); // Permite decimales

// Validaciones
if ($id_candidata <= 0 || $id_etapa <= 0) {
    echo json_encode(['success' => false, 'error' => 'Datos inválidos']);
    exit;
}

if ($puntaje < 0 || $puntaje > 15) {
    echo json_encode(['success' => false, 'error' => 'El puntaje debe estar entre 0 y 15']);
    exit;
}

// Verificar que no haya votado antes por esta candidata en esta etapa
$sql_check = "SELECT id_votacion FROM votacion 
              WHERE id_jurado = $id_jurado 
              AND id_candidata = $id_candidata 
              AND id_etapa = $id_etapa";

$result_check = mysqli_query($conn, $sql_check);

if (mysqli_num_rows($result_check) > 0) {
    echo json_encode(['success' => false, 'error' => 'Ya votaste por esta candidata en esta etapa']);
    exit;
}

// Insertar voto
$sql = "INSERT INTO votacion (id_jurado, id_candidata, id_etapa, puntaje) 
        VALUES ($id_jurado, $id_candidata, $id_etapa, $puntaje)";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'success' => true, 
        'mensaje' => 'Voto registrado correctamente',
        'puntaje' => $puntaje
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Error al guardar: ' . mysqli_error($conn)]);
}
?>