<?php
include "conexion.php";

// Obtener lista de etapas
$etapas = [];
$result = $conn->query("SELECT id, nombre FROM etapa");
while($row = $result->fetch_assoc()) {
    $etapas[] = $row;
}

// Si se envió selección de etapa
$tabla = '';
$nombre_etapa = '';
if(isset($_POST['id_etapa'])) {
    $id_etapa = intval($_POST['id_etapa']);
    $etapa_query = $conn->query("SELECT nombre FROM etapa WHERE id=$id_etapa");
    $nombre_etapa = $etapa_query->fetch_assoc()['nombre'];

    // Sumar puntajes de todos los jurados
    $sql = "SELECT c.nombre AS candidata, e.nombre AS etapa, SUM(v.puntaje) AS total_puntaje
            FROM votacion v
            JOIN candidatas c ON v.id_candidata = c.id_candidata
            JOIN etapa e ON v.id_etapa = e.id
            WHERE v.id_etapa = $id_etapa
            GROUP BY v.id_candidata
            ORDER BY total_puntaje DESC";
    $res = $conn->query($sql);

    if($res->num_rows > 0){
        $tabla = '<table class="table table-bordered mt-4">';
        $tabla .= '<thead><tr><th>Posición</th><th>Candidata</th><th>Puntaje Total</th></tr></thead><tbody>';
        $pos = 1;
        while($row = $res->fetch_assoc()){
            $class = ($pos == 1) ? 'primera-finalista' : '';
            $tabla .= "<tr class='$class'><td>$pos</td><td>{$row['candidata']}</td><td>{$row['total_puntaje']}</td></tr>";
            $pos++;
        }
        $tabla .= '</tbody></table>';
    } else {
        $tabla = '<div class="alert alert-info text-center">No hay puntajes registrados para esta etapa.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Resultados</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #1A3D7C 0%, #4A90E2 100%);
    min-height: 100vh;
    padding: 40px 20px;
}

.container {
    max-width: 1200px;
}

/* Header */
.header-section {
    background: rgba(253, 253, 253, 0.98);
    border-radius: 25px;
    padding: 40px;
    margin-bottom: 30px;
    box-shadow: 0 10px 40px rgba(26, 61, 124, 0.4);
    border: 3px solid #D4AF37;
    text-align: center;
}

h1 {
    font-size: 48px;
    font-weight: bold;
    color: #1A3D7C;
    margin-bottom: 0;
    text-transform: uppercase;
    letter-spacing: 3px;
}

/* Formulario de selección */
.form-section {
    background: rgba(253, 253, 253, 0.98);
    border-radius: 25px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 10px 40px rgba(26, 61, 124, 0.4);
    border: 2px solid #E5E5E5;
}

.form-section form {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.form-section select {
    padding: 12px 20px;
    font-size: 16px;
    border-radius: 25px;
    border: 2px solid #4A90E2;
    font-weight: bold;
    background: #FDFDFD;
    color: #1A3D7C;
    min-width: 250px;
    transition: all 0.3s ease;
}

.form-section select:focus {
    outline: none;
    border-color: #D4AF37;
    box-shadow: 0 0 10px rgba(212, 175, 55, 0.3);
}

.btn-mostrar {
    padding: 12px 30px;
    font-size: 16px;
    border-radius: 25px;
    border: none;
    background: linear-gradient(90deg, #4A90E2, #1A3D7C);
    color: white;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
}

.btn-mostrar:hover {
    background: linear-gradient(90deg, #1A3D7C, #4A90E2);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(26, 61, 124, 0.4);
}

.btn-volver {
    padding: 12px 30px;
    font-size: 16px;
    border-radius: 25px;
    border: 2px solid #7B1E3A;
    background: transparent;
    color: #7B1E3A;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
}

.btn-volver:hover {
    background: linear-gradient(90deg, #7B1E3A, #F8D7DA);
    color: white;
    border-color: #7B1E3A;
    transform: translateY(-2px);
}

.print-btn {
    padding: 12px 30px;
    font-size: 16px;
    border-radius: 25px;
    border: none;
    background: linear-gradient(90deg, #D4AF37, #F8D7DA);
    color: #1A3D7C;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
}

.print-btn:hover {
    background: linear-gradient(90deg, #F8D7DA, #D4AF37);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
    cursor: pointer;
}

/* Sección de resultados */
.results-section {
    background: rgba(253, 253, 253, 0.98);
    border-radius: 25px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(26, 61, 124, 0.4);
    border: 3px solid #D4AF37;
    animation: fadeIn 0.8s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.etapa-title {
    text-align: center;
    font-size: 36px;
    font-weight: bold;
    color: #1A3D7C;
    margin-bottom: 30px;
    text-transform: uppercase;
    letter-spacing: 2px;
    padding-bottom: 20px;
    border-bottom: 3px solid #D4AF37;
}

/* Tabla de resultados */
.table {
    background: #FDFDFD;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(26, 61, 124, 0.1);
}

.table thead {
    background: linear-gradient(90deg, #4A90E2, #1A3D7C);
    color: white;
}

.table thead th {
    text-align: center;
    font-weight: bold;
    font-size: 20px;
    padding: 20px;
    text-transform: uppercase;
    letter-spacing: 1px;
    border: none;
}

.table tbody td {
    text-align: center;
    font-weight: 600;
    font-size: 18px;
    padding: 18px;
    color: #1A3D7C;
    border-color: #E5E5E5;
}

.table tbody tr {
    transition: all 0.3s ease;
}

.table tbody tr:hover {
    background: rgba(74, 144, 226, 0.1);
    transform: scale(1.01);
}

.primera-finalista {
    background: linear-gradient(90deg, #D4AF37, #F8D7DA) !important;
    color: #1A3D7C !important;
    font-size: 22px !important;
    font-weight: bold !important;
}

.primera-finalista td {
    color: #1A3D7C !important;
    padding: 25px !important;
}

.alert-info {
    background: rgba(74, 144, 226, 0.1);
    border: 2px solid #4A90E2;
    color: #1A3D7C;
    font-weight: bold;
    border-radius: 15px;
    padding: 20px;
    font-size: 18px;
}

/* Responsive */
@media (max-width: 768px) {
    h1 { font-size: 32px; }
    .etapa-title { font-size: 24px; }
    .form-section form { flex-direction: column; }
    .form-section select { width: 100%; }
    .table thead th, .table tbody td { font-size: 16px; padding: 12px; }
}
</style>
</head>
<body>

<div class="container">
    <!-- Header -->
    <div class="header-section">
        <h1><i class="bi bi-trophy-fill"></i> Resultados</h1>
    </div>

    <!-- Formulario -->
    <div class="form-section">
        <form method="POST">
            <select name="id_etapa" required>
                <option value="">Seleccione una etapa</option>
                <?php foreach($etapas as $e): ?>
                    <option value="<?= $e['id'] ?>" <?= (isset($id_etapa) && $id_etapa==$e['id'])?'selected':'' ?>>
                        <?= $e['nombre'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn-mostrar">
                <i class="bi bi-search"></i> Mostrar Resultados
            </button>
            <?php if($tabla): ?>
            <button type="button" class="print-btn" onclick="imprimirResultados()">
                <i class="bi bi-printer-fill"></i> Imprimir Resultados
            </button>
            <?php endif; ?>
            <button type="button" onclick="window.location.href='interfaz_admin.php'" class="btn-volver">
                <i class="bi bi-arrow-left"></i> Volver
            </button>
        </form>
    </div>

    <!-- Resultados -->
    <?php if($tabla): ?>
    <div class="results-section">
        <h2 class="etapa-title"><i class="bi bi-award-fill"></i> <?= strtoupper($nombre_etapa) ?></h2>
        <div id="resultados">
            <?= $tabla ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function imprimirResultados() {
    const contenido = document.getElementById('resultados').innerHTML;
    const nombreEtapa = "<?= strtoupper($nombre_etapa) ?>";
    const ventana = window.open('', '', 'width=900,height=700');
    ventana.document.write(`
        <html>
        <head>
        <title>Resultados ${nombreEtapa}</title>
        <style>
            body { font-family: Arial, sans-serif; padding: 20px; }
            h1 { text-align: center; font-size: 36px; margin-bottom: 30px; color: #1A3D7C; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #000; padding: 12px; text-align: center; font-size: 18px; }
            th { background: #1A3D7C; color: white; }
            .primera-finalista { background: #D4AF37; color: #1A3D7C; font-weight: bold; font-size: 20px; }
        </style>
        </head>
        <body>
            <h1>${nombreEtapa}</h1>
            ${contenido}
        </body>
        </html>
    `);
    ventana.document.close();
    ventana.print();
}
</script>

</body>
</html>