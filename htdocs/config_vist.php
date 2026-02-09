<?php
include "conexion.php";

// 🔹 Obtener configuración activa
$sqlConf = "SELECT id_candidata, id_etapa FROM configuracion WHERE activo = 1 LIMIT 1";
$resultConf = $conn->query($sqlConf);
$conf = $resultConf->fetch_assoc();

if (!$conf || $conf['id_candidata'] == 0 || $conf['id_etapa'] == 0) {
    echo json_encode(["modo" => "espera"]);
    exit();
}

// 🔹 Traer datos completos
$sql = "SELECT c.id_candidata, c.nombre AS nombre_candidata, c.frase, c.descripcion, c.foto,
               e.id AS id_etapa, e.nombre AS nombre_etapa,
               a.nombre_aspecto
        FROM configuracion conf
        JOIN candidatas c ON conf.id_candidata = c.id_candidata
        JOIN etapa e ON conf.id_etapa = e.id
        LEFT JOIN aspectos a ON e.id = a.id_etapa
        WHERE conf.activo = 1";

$result = $conn->query($sql);

$candidata = null;
$aspectos = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if ($candidata === null) {
            $candidata = [
                "nombre" => $row['nombre_candidata'],
                "frase" => $row['frase'],
                "descripcion" => $row['descripcion'],
                "foto" => $row['foto'],
                "etapa" => $row['nombre_etapa']
            ];
        }
        if ($row['nombre_aspecto']) {
            $aspectos[] = $row['nombre_aspecto'];
        }
    }
}

echo json_encode([
    "modo" => "candidata",
    "candidata" => $candidata,
    "aspectos" => $aspectos
]);
?>
