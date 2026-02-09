<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("conexion.php");

// Consulta para obtener todas las etapas
$sql = "SELECT * FROM etapa";
$query = mysqli_query($conn, $sql);

// Si hubo error en la consulta, mostrarlo
if (!$query) {
    $err = mysqli_error($conn);
    die("<div style='padding:20px; font-family:Arial; color:#900;'>
            <h3>Error en la consulta a la base de datos</h3>
            <p>$err</p>
         </div>");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ETAPAS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
/* (mantengo aquí los estilos que tenías, ligeramente recortados por brevedad) */
html, body { margin:0; padding:0; min-height:100vh; font-family:"Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg,#4A90E2 0%,#1A3D7C 100%); color:#1A3D7C; display:flex; flex-direction:column; }
h1 { text-align:center; font-size:52px; font-weight:bold; margin:25px 0; text-transform:uppercase; letter-spacing:3px; color:#FDFDFD; text-shadow:0 4px 8px rgba(0,0,0,0.3); }
.container-main { flex:1; display:flex; justify-content:center; align-items:flex-start; gap:30px; padding:20px; flex-wrap:wrap; }
.card-etapa { background:#FDFDFD; color:#1A3D7C; border-radius:20px; padding:25px; width:330px; text-align:center; font-weight:bold; box-shadow:0 8px 25px rgba(26,61,124,0.2); border:2px solid #E5E5E5; transition:transform .3s, box-shadow .3s; }
.card-etapa:hover { transform:translateY(-5px); box-shadow:0 12px 30px rgba(26,61,124,0.3); border-color:#4A90E2; }
.card-etapa h5 { font-size:24px; margin-bottom:10px; }
.card-etapa p { font-size:18px; margin-bottom:10px; color:#333; font-weight:600; }
.aspectos-lista { text-align:left; font-size:16px; margin-top:10px; margin-bottom:15px; }
.aspectos-lista ul { padding-left:20px; margin:0; }
.aspectos-lista li { list-style-type: "⭐ "; margin-bottom:5px; }
.card-etapa .btn-group { display:flex; justify-content:center; gap:10px; flex-wrap:wrap; }
.btn-editar, .btn-eliminar { padding:10px 20px; border-radius:25px; border:none; font-weight:bold; font-size:16px; cursor:pointer; transition:all .3s; }
.btn-editar { background: linear-gradient(90deg,#4A90E2,#1A3D7C); color:white; }
.btn-editar:hover { transform:translateY(-3px); box-shadow:0 6px 20px rgba(26,61,124,0.4); }
.btn-eliminar { background: linear-gradient(90deg,#D9534F,#C9302C); color:white; }
header { background:#1A3D7C; padding:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; }
header h2 { color:#FDFDFD; margin:0; }
header nav a { margin-left:15px; padding:10px 20px; border-radius:25px; color:#FDFDFD; font-weight:bold; text-decoration:none; background: linear-gradient(90deg,#4A90E2,#1A3D7C); transition:all .3s; }
footer { text-align:center; font-size:18px; font-weight:bold; color:#D4AF37; background: linear-gradient(90deg,#1A3D7C,#4A90E2); padding:15px 0; letter-spacing:1px; margin-top:auto; }
@media (max-width:900px) { .container-main { flex-direction:column; align-items:center; } .card-etapa { width:90%; } header { flex-direction:column; gap:10px; } }
</style>
</head>
<body>

<header>
    <h2>ETAPAS</h2>
    <nav>
        <a href="interfaz_admin.php"><i class="bi bi-house-door"></i> Inicio</a>
        <a href="agreg_etapa.php"><i class="bi bi-plus-circle"></i> Agregar</a>
    </nav>
</header>

<h1>Listado de Etapas</h1>

<div class="container-main">
<?php
// Si no hay filas, mostramos mensaje
if (mysqli_num_rows($query) == 0) {
    echo '<div style="color:#fff; text-align:center; width:100%;"><p style="font-size:18px; background:rgba(0,0,0,0.25); padding:20px; border-radius:12px;">No se encontraron etapas. Revisa tu tabla <strong>etapa</strong> o crea una nueva.</p></div>';
} else {
    // Recorremos cada etapa
    while($row = mysqli_fetch_assoc($query)):
        $id_etapa = (int)$row['id'];

        // Consulta CORREGIDA: tabla 'aspectos' (plural) y columna 'nombre_aspecto'
        $sql_aspectos = "SELECT nombre_aspecto FROM aspectos WHERE id_etapa = $id_etapa";
        $query_aspectos = mysqli_query($conn, $sql_aspectos);

        // si la consulta de aspectos da error, lo mostramos pero seguimos
        if (!$query_aspectos) {
            $errAsp = mysqli_error($conn);
            $aspectos_array = [];
        } else {
            $aspectos_array = mysqli_fetch_all($query_aspectos, MYSQLI_ASSOC);
        }
?>
    <div class="card-etapa">
        <h5><?= htmlspecialchars($row['nombre']) ?></h5>
        <p><?= htmlspecialchars($row['descripcion']) ?></p>

        <?php if (!empty($aspectos_array)): ?>
        <div class="aspectos-lista">
            <strong>Aspectos:</strong>
            <ul>
                <?php foreach($aspectos_array as $asp): ?>
                    <li><?= htmlspecialchars($asp['nombre_aspecto']) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php else: ?>
            <p style="font-style:italic; color:#666; font-weight:600;">No hay aspectos registrados.</p>
        <?php endif; ?>

        <div class="btn-group">
            <a href="update_etapa.php?id=<?= $row['id'] ?>" class="btn-editar">
                <i class="bi bi-pencil"></i> Editar
            </a>
            <a href="delete_etapa.php?id=<?= $row['id'] ?>" class="btn-eliminar" onclick="return confirm('¿Seguro que deseas eliminar esta etapa?')">
                <i class="bi bi-trash"></i> Eliminar
            </a>
        </div>
    </div>
<?php
    endwhile;
} // end else
?>
</div>

<footer>
    &copy; TODOS LOS DERECHOS RESERVADOS: REINA DE REINAS / <?= date("Y") ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
