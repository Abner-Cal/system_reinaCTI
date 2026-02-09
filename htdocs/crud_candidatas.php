<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("conexion.php");
$sql = "SELECT * FROM candidatas";
$query = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CANDIDATAS</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
      margin: 0;
      display: flex;
      flex-direction: column;
    }

    body {
      background: linear-gradient(135deg, #1A3D7C 0%, #4A90E2 100%);
      color: #1A3D7C;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .content {
      flex: 1;
      padding-top: 20px;
      padding-bottom: 20px;
    }

    header {
      background: rgba(253, 253, 253, 0.98);
      box-shadow: 0 4px 15px rgba(26, 61, 124, 0.3);
      border-bottom: 3px solid #D4AF37;
    }

    header h2 {
      color: #1A3D7C;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 2px;
    }

    header img {
      width: 80px;
      height: 80px;
      object-fit: contain;
      border-radius: 50%;
      border: 3px solid #D4AF37;
      box-shadow: 0 0 15px rgba(212, 175, 55, 0.4);
    }

    .btn-outline-custom {
      border: 2px solid #4A90E2;
      color: #4A90E2;
      border-radius: 25px;
      padding: 8px 20px;
      font-weight: bold;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .btn-outline-custom:hover {
      background: linear-gradient(90deg, #4A90E2, #1A3D7C);
      color: white;
      border-color: #1A3D7C;
      transform: translateY(-2px);
      box-shadow: 0 4px 15px rgba(26, 61, 124, 0.3);
    }

    .card {
      background: rgba(253, 253, 253, 0.98);
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 6px 20px rgba(26, 61, 124, 0.25);
      transition: transform 0.3s, box-shadow 0.3s;
      animation: fadeIn 0.8s ease;
      border: 2px solid #E5E5E5;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(26, 61, 124, 0.35);
      border-color: #D4AF37;
    }

    .card img {
      width: 100%;
      height: 280px;
      object-fit: contain;
      background-color: #E5E5E5;
    }

    .card-body {
      text-align: center;
      padding: 20px;
    }

    .card-body h5 {
      color: #1A3D7C !important;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 15px;
    }

    .card-body p {
      color: #1A3D7C !important;
      margin-bottom: 10px;
    }

    .btn-editar {
      background: linear-gradient(90deg, #4A90E2, #1A3D7C);
      border: none;
      color: #fff;
      border-radius: 20px;
      padding: 8px 18px;
      font-weight: bold;
      transition: all 0.3s ease;
      text-transform: uppercase;
      font-size: 14px;
    }

    .btn-editar:hover {
      background: linear-gradient(90deg, #1A3D7C, #4A90E2);
      box-shadow: 0 4px 15px rgba(26, 61, 124, 0.4);
      transform: translateY(-2px);
    }

    .btn-eliminar {
      background: linear-gradient(90deg, #7B1E3A, #F8D7DA);
      border: none;
      color: #fff;
      border-radius: 20px;
      padding: 8px 18px;
      font-weight: bold;
      transition: all 0.3s ease;
      text-transform: uppercase;
      font-size: 14px;
    }

    .btn-eliminar:hover {
      background: linear-gradient(90deg, #F8D7DA, #7B1E3A);
      box-shadow: 0 4px 15px rgba(123, 30, 58, 0.4);
      transform: translateY(-2px);
    }

    footer {
      background: linear-gradient(90deg, #1A3D7C, #4A90E2);
      color: #D4AF37;
      box-shadow: 0 -4px 15px rgba(26, 61, 124, 0.3);
      padding: 20px 0;
      text-align: center;
      font-weight: bold;
      letter-spacing: 1px;
      text-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
    }

    h3 {
      color: #FDFDFD;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 2px;
      text-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
      
      .card-con-votos {
    border: 3px solid #ffc107 !important;
    background: linear-gradient(135deg, rgba(255,193,7,0.05), rgba(255,193,7,0.1)) !important;
}

.badge-votos {
    position: absolute;
    top: 10px;
    right: 10px;
    background: linear-gradient(90deg, #ffc107, #ff9800);
    color: #1A3D7C;
    padding: 8px 15px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 12px;
    box-shadow: 0 2px 10px rgba(255, 193, 7, 0.4);
    z-index: 10;
}

.btn-eliminar-bloqueado {
    background: #6c757d !important;
    cursor: not-allowed !important;
    opacity: 0.6;
}

.btn-eliminar-bloqueado:hover {
    transform: none !important;
    box-shadow: none !important;
}
      
  </style>
</head>
<body>
  <!-- Header -->
  <header class="shadow-sm">
    <div class="container py-3 d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center">
        <img src="logo_tecno.png" alt="Logo Colegio" class="me-3">
        <h2 class="m-0">CANDIDATAS</h2>
      </div>
      <nav>
        <a href="interfaz_admin.php" class="btn btn-outline-custom me-2">
          <i class="bi bi-house-door"></i> INICIO
        </a>
        <a href="agreg_cand.php" class="btn btn-outline-custom">
          <i class="bi bi-plus-circle"></i> AGREGAR
        </a>
      </nav>
    </div>
  </header>

  <!-- Contenido -->
  <div class="content container py-5">
    <h3 class="text-center mb-4"><i class="bi bi-person-badge-fill"></i> CANDIDATAS</h3>
    <div class="row g-4">
      <?php while($row = mysqli_fetch_array($query)): 
    // Verificar si tiene votos
    $idCand = $row['id_candidata'];
    $sqlVotos = "SELECT COUNT(*) as total FROM votacion WHERE id_candidata = $idCand";
    $resultVotos = mysqli_query($conn, $sqlVotos);
    $totalVotos = mysqli_fetch_assoc($resultVotos)['total'];
    $tieneVotos = $totalVotos > 0;
?>
<div class="col-md-4">
    <div class="card h-100 <?= $tieneVotos ? 'card-con-votos' : '' ?>" style="position: relative;">
        <?php if($tieneVotos): ?>
            <span class="badge-votos">
                <i class="bi bi-check2-circle"></i> <?= $totalVotos ?> Voto<?= $totalVotos > 1 ? 's' : '' ?>
            </span>
        <?php endif; ?>
        
        <img src="IMAGES/<?= $row['fotografia'] ?>" alt="Foto candidata">
        <div class="card-body">
            <h5 class="card-title"><?= $row['nombre'] ?></h5>
            <p><i class="bi bi-book"></i> <?= $row['carrera'] ?></p>
            <p><?= $row['descripcion'] ?></p>
            <p><?= $row['frase'] ?></p>
            <div class="d-flex justify-content-center gap-2 mt-3">
                <a href="update_candidata.php?id=<?= $row['id_candidata'] ?>" class="btn btn-editar btn-sm">
                    <i class="bi bi-pencil"></i> EDITAR
                </a>
                <?php if($tieneVotos): ?>
                    <button class="btn btn-eliminar btn-sm btn-eliminar-bloqueado" 
                            onclick="alert('⛔ Esta candidata tiene <?= $totalVotos ?> voto<?= $totalVotos > 1 ? 's' : '' ?> registrado<?= $totalVotos > 1 ? 's' : '' ?>.\n\nPara eliminarla, primero debes eliminar sus votos desde el panel de Reiniciar Votación.')">
                        <i class="bi bi-shield-lock"></i> BLOQUEADA
                    </button>
                <?php else: ?>
                    <a href="delete_candidata.php?id=<?= $row['id_candidata'] ?>" 
                       class="btn btn-eliminar btn-sm" 
                       onclick="return confirm('¿Seguro que deseas eliminar este registro?')">
                        <i class="bi bi-trash"></i> ELIMINAR
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endwhile; ?>
    </div>
  </div>

  <footer>
    &copy; TODOS LOS DERECHOS RESERVADOS: REINA DE REINAS / <?= date("Y") ?>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>