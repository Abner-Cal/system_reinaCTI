<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGREGAR CANDIDATA</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            background: linear-gradient(135deg, #1A3D7C 0%, #4A90E2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .content {
            flex: 1;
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

        .btn-outline-custom {
            border: 2px solid #4A90E2;
            color: #4A90E2;
            border-radius: 25px;
            padding: 8px 20px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            background: linear-gradient(90deg, #4A90E2, #1A3D7C);
            color: white;
            transform: translateY(-2px);
        }

        .btn-add {
            background: linear-gradient(90deg, #D4AF37, #F8D7DA);
            color: #1A3D7C;
            border: none;
            border-radius: 25px;
            padding: 8px 20px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-add:hover {
            background: linear-gradient(90deg, #F8D7DA, #D4AF37);
            transform: translateY(-2px);
        }

        .card {
            background: rgba(253, 253, 253, 0.98);
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(26, 61, 124, 0.25);
            margin-top: 30px;
            animation: fadeIn 0.8s ease;
            border: 2px solid #D4AF37;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card-header {
            background: linear-gradient(90deg, #4A90E2, #1A3D7C) !important;
            color: white !important;
            border-radius: 18px 18px 0 0 !important;
            padding: 20px;
        }

        .card-header h4 {
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-label {
            color: #1A3D7C;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 14px;
        }

        .form-control {
            border: 2px solid #4A90E2;
            border-radius: 15px;
            padding: 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #D4AF37;
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.3);
        }

        .btn-submit {
            background: linear-gradient(90deg, #4A90E2, #1A3D7C);
            border: none;
            color: white;
            padding: 14px;
            border-radius: 25px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            font-size: 16px;
        }

        .btn-submit:hover {
            background: linear-gradient(90deg, #1A3D7C, #4A90E2);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(26, 61, 124, 0.4);
        }

        footer {
            background: linear-gradient(90deg, #1A3D7C, #4A90E2);
            color: #D4AF37;
            font-weight: bold;
            letter-spacing: 1px;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body>
    <div class="content">
        <!-- Header -->
        <header class="shadow-sm">
            <div class="container py-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <img src="logo_tecno.png" alt="" width="80" height="100" class="me-3 rounded-circle">
                    <h2 class="m-0">REINA DE REINAS</h2>
                </div>
                <nav>
                    <a href="crud_candidatas.php" class="btn btn-outline-custom me-2">
                        <i class="bi bi-house-door"></i> INICIO
                    </a>
                    
                </nav>
            </div>
        </header>

        <!-- Formulario -->
        <div class="container mt-5">
            <div class="card shadow-lg border-0">
                <div class="card-header">
                    <h4 class="mb-0"><i class="bi bi-plus-circle"></i> INFORMACIÓN CANDIDATA</h4>
                </div>
                <div class="card-body p-4">
                    <form action="insertar_candidata.php" method="post" class="row g-3" enctype="multipart/form-data">
                        <div class="col-md-4">
                            <label class="form-label"><i class="bi bi-camera-fill"></i> FOTOGRAFIA</label>
                            <input type="file" name="fotografia" class="form-control" accept="image/*" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><i class="bi bi-person-fill"></i> NOMBRE</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><i class="bi bi-book-fill"></i> DEPARTAMENTO</label>
                            <input type="text" name="carrera" class="form-control" required>
                        </div>
                         <div class="col-md-4">
                            <label class="form-label"><i class="bi bi-book-fill"></i> FRASE</label>
                            <input type="text" name="frase" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label"><i class="bi bi-card-text"></i> DESCRIPCION</label>
                            <input type="text" name="descripcion" class="form-control" required>
                        </div>
                        <div class="col-12 mt-4">
                            <input type="submit" value="AGREGAR CANDIDATA" class="btn btn-submit w-100">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-3 mt-5">
        &copy; TODOS LOS DERECHOS RESERVADOS: REINA DE REINAS / <?= date("d-m-Y") ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>