<?php
include("conexion.php");

// Verificar que se haya recibido el ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No se recibió el ID de la etapa.");
}

$id = intval($_GET['id']); // Sanitizamos el valor

// 1️⃣ Eliminar primero los aspectos relacionados con esta etapa
$sql_aspectos = "DELETE FROM aspectos WHERE id_etapa = $id";
$elim_aspectos = mysqli_query($conn, $sql_aspectos);

// 2️⃣ Luego eliminar la etapa
$sql_etapa = "DELETE FROM etapa WHERE id = $id";
$elim_etapa = mysqli_query($conn, $sql_etapa);

// 3️⃣ Verificar resultados
if ($elim_etapa) {
    header("Location: crud_etapas.php");
    exit;
} else {
    echo "<div style='padding:20px; background:#fee; color:#900; font-family:Arial;'>
            <h3>Error al eliminar la etapa</h3>
            <p>" . mysqli_error($conn) . "</p>
          </div>";
}
?>
