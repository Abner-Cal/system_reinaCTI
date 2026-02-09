<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
      body {
          height: 100vh;
          display: flex;
          justify-content: center;
          align-items: center;
          font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
          background: linear-gradient(135deg, #1A3D7C 0%, #4A90E2 100%);
          position: relative;
          overflow: hidden;
      }

      body::before {
          content: '';
          position: absolute;
          top: -50%;
          left: -50%;
          width: 200%;
          height: 200%;
          background: radial-gradient(circle, rgba(212, 175, 55, 0.1) 0%, transparent 70%);
          animation: rotate 20s linear infinite;
      }

      @keyframes rotate {
          from { transform: rotate(0deg); }
          to { transform: rotate(360deg); }
      }

      .login-card {
          background: rgba(253, 253, 253, 0.98);
          border-radius: 25px;
          padding: 60px 70px;
          text-align: center;
          border: 3px solid #D4AF37;
          box-shadow: 0 10px 40px rgba(26, 61, 124, 0.4);
          position: relative;
          width: 500px;
          z-index: 1;
          animation: fadeIn 1s ease-in-out;
      }

      @keyframes fadeIn {
          from { opacity: 0; transform: scale(0.9); }
          to { opacity: 1; transform: scale(1); }
      }

      .logo {
          width: 180px;
          height: 180px;
          margin-bottom: 20px;
          border-radius: 50%;
          border: 4px solid #D4AF37;
          box-shadow: 0 0 20px rgba(212, 175, 55, 0.5);
          object-fit: contain;
      }

      /* Corona más grande con brillo animado */
      .crown {
          position: absolute;
          top: -10px;
          left: 50%;
          transform: translateX(-50%);
          width: 100px;
          animation: crownGlow 2s infinite alternate ease-in-out;
      }

      @keyframes crownGlow {
          from {
              filter: drop-shadow(0 0 5px #D4AF37) drop-shadow(0 0 10px #D4AF37);
              transform: translateX(-50%) scale(1);
          }
          to {
              filter: drop-shadow(0 0 15px #D4AF37) drop-shadow(0 0 30px #F8D7DA);
              transform: translateX(-50%) scale(1.1);
          }
      }

      /* Inputs */
      .form-control {
          border-radius: 30px;
          background-color: #FDFDFD;
          color: #1A3D7C;
          border: 2px solid #4A90E2;
          padding-left: 45px;
          font-weight: bold;
          height: 50px;
          transition: all 0.3s ease;
      }

      .form-control::placeholder {
          color: #1A3D7C;
          opacity: 0.6;
      }

      .form-control:focus {
          background-color: #FDFDFD;
          color: #1A3D7C;
          border-color: #D4AF37;
          box-shadow: 0 0 15px rgba(212, 175, 55, 0.4);
          outline: none;
      }

      .input-group-text {
          background: linear-gradient(90deg, #4A90E2, #1A3D7C);
          border: none;
          border-radius: 30px 0 0 30px;
          font-size: 20px;
          color: white;
      }

      /* Botón */
      .btn-login {
          background: linear-gradient(90deg, #4A90E2, #1A3D7C);
          border-radius: 25px;
          font-weight: bold;
          padding: 14px;
          font-size: 20px;
          transition: all 0.3s ease;
          color: white;
          border: none;
          text-transform: uppercase;
          letter-spacing: 2px;
          box-shadow: 0 4px 15px rgba(26, 61, 124, 0.3);
      }

      .btn-login:hover {
          background: linear-gradient(90deg, #1A3D7C, #4A90E2);
          box-shadow: 0 6px 25px rgba(26, 61, 124, 0.5);
          transform: translateY(-3px);
      }

      .btn-login:active {
          transform: translateY(-1px);
          box-shadow: 0 4px 15px rgba(26, 61, 124, 0.4);
      }

      h3 {
          color: #1A3D7C;
          font-weight: bold;
          margin-bottom: 30px;
          text-transform: uppercase;
          letter-spacing: 2px;
      }

      /* Estilos para alertas */
      .alert {
          border-radius: 15px;
          font-weight: bold;
          margin-bottom: 20px;
          animation: slideDown 0.5s ease-out;
      }

      @keyframes slideDown {
          from {
              opacity: 0;
              transform: translateY(-20px);
          }
          to {
              opacity: 1;
              transform: translateY(0);
          }
      }
  </style>
</head>
<body>
  <div class="login-card">
      <!-- Logo con corona -->
      <div class="position-relative">
          <img src="corona.png" alt="Corona" class="crown">
          <img src="logo_tecno.png" alt="Logo Colegio" class="logo">
      </div>

      <h3>Iniciar Sesión</h3>

      <?php
      // Mostrar mensajes de error o información
      if (isset($_GET['error'])) {
          $mensaje = '';
          $clase = 'alert-warning';
          
          switch ($_GET['error']) {
              case 'sesion_cerrada':
                  $mensaje = '⚠️ Tu sesión fue cerrada. Por favor, inicia sesión nuevamente.';
                  break;
              case 'sesion_invalida':
                  $mensaje = '🔒 Debes iniciar sesión para acceder.';
                  $clase = 'alert-info';
                  break;
              case 'usuario_no_existe':
                  $mensaje = '❌ Usuario no encontrado.';
                  $clase = 'alert-danger';
                  break;
              default:
                  $mensaje = '❌ Error al iniciar sesión.';
                  $clase = 'alert-danger';
          }
          
          echo '<div class="alert ' . $clase . ' alert-dismissible fade show" role="alert">';
          echo $mensaje;
          echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
          echo '</div>';
      }
      ?>

      <form action="validar.php" method="POST">
          <div class="input-group mb-3">
              <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
              <input type="text" name="usuario" class="form-control" placeholder="USUARIO" required>
          </div>
          <div class="input-group mb-4">
              <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
              <input type="password" name="clave" class="form-control" placeholder="CONTRASEÑA" required>
          </div>
          <button type="submit" class="btn btn-login w-100">INGRESAR</button>
      </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>