<?php
include("conexion.php");

$id = $_GET['id'];
$sql = "SELECT * FROM candidatas WHERE id_candidata = $id";
$query = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Candidata</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #1A3D7C 0%, #4A90E2 100%);
      color: #1A3D7C;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      align-items: center;
      padding: 40px 0;
    }

    .container {
      max-width: 700px;
    }

    .form-card {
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

    h2 {
      color: #1A3D7C;
      font-weight: bold;
      text-align: center;
      margin-bottom: 30px;
      text-transform: uppercase;
      letter-spacing: 2px;
    }

    .form-label {
      color: #1A3D7C;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 1px;
      font-size: 14px;
      margin-bottom: 8px;
    }

    .form-control, .form-select {
      border: 2px solid #4A90E2;
      border-radius: 15px;
      padding: 12px;
      transition: all 0.3s ease;
      background-color: #FDFDFD;
      color: #1A3D7C;
    }

    .form-control:focus, .form-select:focus {
      border-color: #D4AF37;
      box-shadow: 0 0 10px rgba(212, 175, 55, 0.3);
      outline: none;
    }

    textarea.form-control {
      min-height: 120px;
      resize: vertical;
    }

    .foto-actual {
      text-align: center;
      margin: 20px 0;
    }

    .foto-actual img {
      max-width: 200px;
      border-radius: 15px;
      border: 3px solid #D4AF37;
      box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
    }

    .btn-actualizar {
      background: linear-gradient(90deg, #4A90E2, #1A3D7C);
      border: none;
      color: white;
      padding: 12px 30px;
      border-radius: 25px;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: all 0.3s ease;
      width: 100%;
      font-size: 16px;
      box-shadow: 0 4px 15px rgba(26, 61, 124, 0.3);
    }

    .btn-actualizar:hover {
      background: linear-gradient(90deg, #1A3D7C, #4A90E2);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(26, 61, 124, 0.4);
    }

    .btn-volver {
      display: inline-block;
      margin-bottom: 20px;
      color: #FDFDFD;
      text-decoration: none;
      font-weight: bold;
      padding: 10px 20px;
      border-radius: 25px;
      background: rgba(253, 253, 253, 0.2);
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 1px;
      font-size: 14px;
    }

    .btn-volver:hover {
      background: rgba(253, 253, 253, 0.3);
      color: #D4AF37;
      transform: translateX(-5px);
    }

    .input-group-text {
      background: linear-gradient(90deg, #4A90E2, #1A3D7C);
      border: none;
      color: white;
    }
  </style>
</head>
<body>
  <div class="container">
    <a href="crud_candidatas.php" class="btn-volver">
      <i class="bi bi-arrow-left"></i> Volver
    </a>
    
    <div class="form-card">
      <h2><i class="bi bi-pencil-square"></i> Editar Candidata</h2>
      
      <form action="edit_candidata.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $row['id_candidata'] ?>">

        <div class="mb-3">
          <label class="form-label"><i class="bi bi-person-fill"></i> Nombre</label>
          <input type="text" name="nombre" class="form-control" value="<?= $row['nombre'] ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label"><i class="bi bi-book-fill"></i> Departamento</label>
          <input type="text" name="carrera" class="form-control" value="<?= $row['carrera'] ?>" required>
        </div>

         <div class="mb-3">
          <label class="form-label"><i class="bi bi-book-fill"></i>frase</label>
          <input type="text" name="frase" class="form-control" value="<?= $row['frase'] ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label"><i class="bi bi-card-text"></i> Descripcion</label>
          <textarea name="descripcion" class="form-control" required><?= $row['descripcion'] ?></textarea>
        </div>

        <div class="foto-actual">
          <label class="form-label d-block"><i class="bi bi-image-fill"></i> Foto Actual</label>
          <img src="IMAGES/<?= $row['fotografia'] ?>" alt="Foto actual">
        </div>

        <div class="mb-4">
          <label class="form-label"><i class="bi bi-camera-fill"></i> Nueva Fotografía (opcional)</label>
          <input type="file" name="fotografia" class="form-control">
        </div>

        <button type="submit" class="btn btn-actualizar">
          <i class="bi bi-check-circle-fill"></i> Actualizar
        </button>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>