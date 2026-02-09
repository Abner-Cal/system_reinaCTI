<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGREGAR ETAPA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1A3D7C 0%, #4A90E2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        .card {
            background: rgba(253, 253, 253, 0.98);
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(26, 61, 124, 0.25);
            border: 2px solid #D4AF37;
            margin-top: 40px;
        }
        .btn-submit {
            background: linear-gradient(90deg, #4A90E2, #1A3D7C);
            border: none;
            color: white;
            padding: 14px;
            border-radius: 25px;
            font-weight: bold;
            text-transform: uppercase;
            transition: all 0.3s ease;
            font-size: 16px;
        }
        .btn-submit:hover {
            background: linear-gradient(90deg, #1A3D7C, #4A90E2);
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
            border: 3px solid #D4AF37;
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.4);
        }
        .btn-back {
            border: 2px solid #4A90E2;
            color: #4A90E2;
            border-radius: 25px;
            padding: 8px 20px;
            font-weight: bold;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .btn-back:hover {
            background: linear-gradient(90deg, #4A90E2, #1A3D7C);
            color: white;
        }
        footer {
            background: linear-gradient(90deg, #1A3D7C, #4A90E2);
            color: #D4AF37;
            font-weight: bold;
            text-align: center;
            padding: 10px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<!-- 🔹 Header -->
<header class="shadow-sm">
    <div class="container py-3 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <img src="logo_tecno.png" alt="" width="80" height="80" class="me-3 rounded-circle">
            <h2 class="m-0">REINA DE REINAS</h2>
        </div>
        <a href="crud_etapas.php" class="btn-back"><i class="bi bi-arrow-left-circle"></i> Volver al listado</a>
    </div>
</header>

<!-- 🔹 Contenido principal -->
<div class="container mt-5">
    <div class="card shadow-lg border-0">
        <div class="card-header text-white" style="background:linear-gradient(90deg, #4A90E2, #1A3D7C);">
            <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Información de la Etapa</h4>
        </div>
        <div class="card-body p-4">
            <form action="insertar_etapa.php" method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label"><i class="bi bi-tag-fill"></i> Nombre de la Etapa</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label"><i class="bi bi-card-text"></i> Descripción</label>
                        <input type="text" name="descripcion" class="form-control" required>
                    </div>
                </div>

                <!-- 🔹 5 Aspectos fijos -->
                <div class="mt-4">
                    <label class="form-label"><i class="bi bi-list-check"></i> Aspectos de la Etapa (5 obligatorios)</label>
                    <div class="row g-3">
                        <?php for($i=1; $i<=5; $i++): ?>
                            <div class="col-md-6">
                                <input type="text" name="aspectos[]" class="form-control" placeholder="Aspecto <?= $i ?>" required>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="mt-4">
                    <input type="submit" value="AGREGAR ETAPA" class="btn btn-submit w-100">
                </div>
            </form>
        </div>
    </div>
</div>

<footer>
    &copy; TODOS LOS DERECHOS RESERVADOS: REINA DE REINAS / <?= date("d-m-Y") ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
