<?php
include("conexion.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];

// Actualizamos la etapa
$sql = "UPDATE etapa SET nombre='$nombre', descripcion='$descripcion' WHERE id='$id'";
mysqli_query($conn, $sql);

// Actualizamos los 5 aspectos
for ($i = 1; $i <= 5; $i++) {
    $nombre_aspecto = $_POST["aspecto_$i"];

    // Verificamos si ya existe ese aspecto
    $sql_check = "SELECT id_aspecto FROM aspectos WHERE id_etapa='$id' LIMIT 5 OFFSET " . ($i - 1);
    $res = mysqli_query($conn, $sql_check);
    
    if ($row = mysqli_fetch_assoc($res)) {
        // Si existe, actualizamos
        $id_aspecto = $row['id_aspecto'];
        $sql_update = "UPDATE aspectos SET nombre_aspecto='$nombre_aspecto' WHERE id_aspecto='$id_aspecto'";
        mysqli_query($conn, $sql_update);
    } else {
        // Si no existe, lo insertamos
        $sql_insert = "INSERT INTO aspectos (id_etapa, nombre_aspecto) VALUES ('$id', '$nombre_aspecto')";
        mysqli_query($conn, $sql_insert);
    }
}

header("Location: crud_etapas.php");
exit;
?>
