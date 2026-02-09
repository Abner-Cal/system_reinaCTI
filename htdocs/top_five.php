<?php
include("conexion.php");

// Si se presionó el botón "Mostrar Top 5"
$topCandidatas = [];
if(isset($_POST['mostrar_top'])) {
    $sql = "SELECT c.nombre AS candidata, SUM(v.puntaje) AS total_puntaje
            FROM votacion v
            JOIN candidatas c ON v.id_candidata = c.id_candidata
            GROUP BY v.id_candidata
            ORDER BY total_puntaje DESC
            LIMIT 5";
    $query = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($query)) {
        $topCandidatas[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Top 5 Candidatas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #4A90E2 0%, #1A3D7C 100%);
    color: #1A3D7C;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

header {
    background: #1A3D7C;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

header h2 { color: #FDFDFD; margin:0; }

header nav a {
    margin-left: 15px;
    padding: 10px 20px;
    border-radius: 25px;
    color: #FDFDFD;
    font-weight: bold;
    text-decoration: none;
    background: linear-gradient(90deg, #4A90E2, #1A3D7C);
    transition: all 0.3s ease;
}

header nav a:hover {
    background: linear-gradient(90deg, #1A3D7C, #4A90E2);
    transform: translateY(-3px);
}

.container-main {
    flex: 1;
    padding: 30px;
}

.card {
    background: #FDFDFD;
    border-radius: 20px;
    padding: 25px;
    color: #1A3D7C;
    box-shadow: 0 8px 25px rgba(26,61,124,0.2);
    margin: auto;
    max-width: 700px;
    text-align: center;
}

.card h3 {
    margin-bottom: 20px;
    font-size: 28px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th, td {
    padding: 12px 15px;
    border: 1px solid #1A3D7C;
    font-weight: bold;
}

th {
    background: #4A90E2;
    color: #fff;
}

tr:first-child {
    background: #D4AF37;
    color: #fff;
}

tr:nth-child(even) { background: #f2f2f2; }

button, .btn-print {
    padding: 12px 25px;
    border-radius: 25px;
    border: none;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
    background: linear-gradient(90deg, #4A90E2, #1A3D7C);
    color: white;
    transition: all 0.3s ease;
}

button:hover, .btn-print:hover {
    background: linear-gradient(90deg, #1A3D7C, #4A90E2);
    transform: translateY(-3px);
}

footer {
    text-align: center;
    padding: 15px 0;
    background: linear-gradient(90deg, #1A3D7C, #4A90E2);
    color: #D4AF37;
    font-weight: bold;
    margin-top: auto;
}
</style>
<script>
function imprimirTabla() {
    let contenido = document.getElementById('tablaTop5').outerHTML;
    let encabezado = "<h2 style='text-align:center'>Top 5 Candidatas</h2><br>";
    let ventana = window.open('', '', 'width=800,height=600');
    ventana.document.write('<html><head><title>Top 5 Candidatas</title>');
    ventana.document.write('<style>table {width:100%; border-collapse: collapse;} th, td {border:1px solid #000; padding:8px; text-align:center;} th {background:#4A90E2; color:#fff;} tr:first-child{background:#D4AF37; color:#fff;} </style>');
    ventana.document.write('</head><body>');
    ventana.document.write(encabezado + contenido);
    ventana.document.write('</body></html>');
    ventana.document.close();
    ventana.print();
}
</script>
</head>
<body>

<header>
    <h2>Top 5 Candidatas</h2>
    <nav>
        <a href="interfaz_admin.php"><i class="bi bi-house-door"></i> Inicio</a>
    </nav>
</header>

<div class="container-main">
    <div class="card">
        <h3>Ver Top 5 Candidatas</h3>

        <!-- 🔹 Botones centrados -->
        <form method="POST" style="text-align:center;">
            <div style="display:flex; justify-content:center; flex-wrap:wrap; gap:15px; margin-bottom:20px;">
                <button type="submit" name="mostrar_top">Mostrar Top 5</button>
                <?php if(count($topCandidatas) > 0): ?>
                    <button type="button" class="btn-print" onclick="imprimirTabla()">🖨️ Imprimir Top 5</button>
                <?php endif; ?>
            </div>
        </form>

        <?php if(count($topCandidatas) > 0): ?>
        <table id="tablaTop5">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Candidata</th>
                    <th>Total Puntaje</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($topCandidatas as $i => $candidata): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= $candidata['candidata'] ?></td>
                    <td><?= $candidata['total_puntaje'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<footer>
    &copy; REINA DE REINAS / <?= date("Y") ?>
</footer>

</body>
</html>
