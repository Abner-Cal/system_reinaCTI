<?php
session_start();
include("conexion.php");

header('Content-Type: application/json');

// Verificar sesión
if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['token'])) {
    echo json_encode(['error' => 'sesion_invalida']);
    exit;
}

$id_jurado = $_SESSION['id_usuario'];
$id_candidata = $_POST['id_candidata'] ?? 0;
$id_etapa = $_POST['id_etapa'] ?? 0;

$id_candidata = (int)$id_candidata;
$id_etapa = (int)$id_etapa;

if ($id_candidata <= 0 || $id_etapa <= 0) {
    echo json_encode(['error' => 'datos_invalidos']);
    exit;
}

// Verificar si ya votó
$sql = "SELECT id_votacion, puntaje 
        FROM votacion 
        WHERE id_jurado = $id_jurado 
        AND id_candidata = $id_candidata 
        AND id_etapa = $id_etapa
        LIMIT 1";

$result = mysqli_query($conn, $sql);

// Contar total de votos del jurado para detectar reinicios
$sqlTotal = "SELECT COUNT(*) as total FROM votacion WHERE id_jurado = $id_jurado";
$resultTotal = mysqli_query($conn, $sqlTotal);
$totalVotos = mysqli_fetch_assoc($resultTotal)['total'];

if (mysqli_num_rows($result) > 0) {
    $voto = mysqli_fetch_assoc($result);
    echo json_encode([
        'ya_voto' => true,
        'puntaje' => $voto['puntaje'],
        'total_votos' => $totalVotos,
        'mensaje' => 'Ya votaste por esta candidata en esta etapa'
    ]);
} else {
    echo json_encode([
        'ya_voto' => false,
        'puede_votar' => true,
        'total_votos' => $totalVotos
    ]);
}
?>