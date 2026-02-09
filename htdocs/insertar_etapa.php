<?php
include("conexion.php");

// Obtener datos de la etapa
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$aspectos = $_POST['aspectos'] ?? [];

// Insertar la nueva etapa
$sql_etapa = "INSERT INTO etapa (nombre, descripcion) VALUES ('$nombre', '$descripcion')";
$query_etapa = mysqli_query($conn, $sql_etapa);

// Obtener el ID de la etapa recién insertada
$id_etapa = mysqli_insert_id($conn);

// Insertar los aspectos asociados
if ($query_etapa && count($aspectos) > 0) {
    foreach ($aspectos as $aspecto) {
        $aspecto = mysqli_real_escape_string($conn, $aspecto);
        $sql_aspecto = "INSERT INTO aspectos (id_etapa, nombre_aspecto) VALUES ('$id_etapa', '$aspecto')";
        mysqli_query($conn, $sql_aspecto);
    }
}

// Redirigir al CRUD
if ($query_etapa) {
    header("Location: crud_etapas.php");
    exit();
} else {
    echo "Error al insertar la etapa.";
}
?>
