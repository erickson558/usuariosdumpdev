<!DOCTYPE html>
<html lang="es" class="dark-mode">
<head>
  <meta charset="utf-8">
  <title>Manejo de Usuarios para DUMPS AXESS REGIONAL</title>
  <!-- Bootstrap 5 CSS desde CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Fuente Google: Roboto -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
  <!-- Archivo de estilos externo -->
  <link rel="stylesheet" href="assets/css/estilo.css">
  <style>
    /* Estilos base y transición */
    body {
      font-family: 'Roboto', sans-serif;
      transition: background-color 0.3s, color 0.3s;
    }
    /* Modo oscuro y claro usando el <html> */
    html.dark-mode body {
      background-color: #2c2f33;
      color: #f0f0f0;
    }
    html:not(.dark-mode) body {
      background-color: #f5f6fa;
      color: #333;
    }
    /* Aseguramos que el contenedor herede el fondo */
    .container.mt-5 {
      background-color: transparent !important;
      color: inherit !important;
    }
    /* Notificaciones emergentes */
    #alert-notification {
      position: fixed;
      top: 120px;
      right: 20px;
      max-width: 300px;
      z-index: 1050;
      padding: 10px 15px;
      border-radius: 5px;
      font-weight: bold;
      display: none;
    }
    /* Forzar estilos para alerta de error */
    .alert-danger-custom {
      background-color: #f44336 !important;
      color: #fff !important;
      font-weight: bold !important;
    }
    /* Input de contraseña con toggle */
    .password-wrapper {
      position: relative;
    }
    .password-wrapper .toggle-password {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #0d6efd;
      user-select: none;
    }
    html.dark-mode .password-wrapper .toggle-password {
      color: #66b0ff;
    }
    /* Navbar: centrar la marca y ajustar layout */
    .navbar-brand {
      text-align: center;
      flex: 1;
    }
    .navbar-placeholder {
      width: 50px;
    }
    /* Card de login más estrecha */
    .login-card {
      max-width: 350px;
      margin: 0 auto;
    }
    /* Dark mode para la card y sus elementos */
    html.dark-mode .card {
      background-color: #495057 !important;
      color: #f8f9fa !important;
      border: 1px solid #6c757d;
    }
    html.dark-mode .card .form-control {
      background-color: #495057 !important;
      color: #f8f9fa !important;
      border-color: #6c757d !important;
    }
    /* Forzar que el formulario herede estilos en modo oscuro */
    html.dark-mode form[name="register"] {
      background-color: transparent !important;
      box-shadow: none !important;
      color: inherit !important;
    }
  </style>
  <script>
    // Forzar modo oscuro por defecto usando localStorage y <html>
    (function() {
      if(localStorage.getItem('darkMode') === null){
        localStorage.setItem('darkMode', 'true');
      }
      if(localStorage.getItem('darkMode') === 'true'){
        document.documentElement.classList.add('dark-mode');
      } else {
        document.documentElement.classList.remove('dark-mode');
      }
    })();

    // Función para mostrar notificaciones en el div #alert-notification con botón de cierre
    function showNotification(message, type) {
      const notification = document.getElementById('alert-notification');
      if(type === 'error'){
        notification.classList.add('alert-danger-custom');
      } else {
        notification.classList.remove('alert-danger-custom');
      }
      notification.innerHTML = "";
      const closeBtn = document.createElement('button');
      closeBtn.textContent = "X";
      closeBtn.style.float = "right";
      closeBtn.style.background = "none";
      closeBtn.style.border = "none";
      closeBtn.style.color = "inherit";
      closeBtn.style.fontWeight = "bold";
      closeBtn.style.cursor = "pointer";
      closeBtn.onclick = () => { notification.style.display = 'none'; };
      notification.appendChild(closeBtn);
      const msgSpan = document.createElement('span');
      msgSpan.textContent = " " + message;
      notification.appendChild(msgSpan);
      notification.style.display = 'block';
      setTimeout(() => {
        notification.style.display = 'none';
      }, 5000);
    }

    // Capturar parámetros y mostrar notificaciones
    window.addEventListener('DOMContentLoaded', () => {
      const urlParams = new URLSearchParams(window.location.search);
      const errorMessage = urlParams.get('error');
      const successMessage = urlParams.get('success');
      console.log("Error:", errorMessage, "Success:", successMessage); // Depuración
      if(errorMessage) {
        showNotification(errorMessage, 'error');
      }
      if(successMessage) {
        showNotification(successMessage, 'success');
        setTimeout(() => {
          window.location.href = "index.php";
        }, 3000);
      }
    });

    // Función para actualizar el botón de tema (invirtiendo el texto)
    function updateTheme() {
      const isDark = document.documentElement.classList.contains('dark-mode');
      const themeToggle = document.getElementById('theme-toggle');
      // Si está en modo oscuro, el botón muestra "Modo Claro" para cambiar a claro.
      themeToggle.textContent = isDark ? 'Modo Claro' : 'Modo Oscuro';
      localStorage.setItem('darkMode', isDark);
    }

    // Función para alternar el modo (aplicada en el <html>)
    function toggleTheme() {
      document.documentElement.classList.toggle('dark-mode');
      updateTheme();
    }
  </script>
</head>
<body class="dark-mode">
  <!-- Div de notificación -->
  <div id="alert-notification"></div>

  <!-- Navbar centrado y con fondo azul reducido -->
  <nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center bg-primary mx-auto" style="max-width: 500px; border-radius: 5px; padding: 10px;">
      <div class="navbar-placeholder"></div>
      <a class="navbar-brand mx-auto text-white" href="#">DUMPS AXESS User Management</a>
      <button id="theme-toggle" class="btn btn-outline-light" onclick="toggleTheme()">Modo Claro</button>
    </div>
  </nav>

  <!-- Contenedor principal -->
  <div class="container mt-5">
    <h1 class="text-center mb-4">Manejo de Usuarios para DUMPS AXESS REGIONAL</h1>
    
    <!-- Card de Login -->
    <div class="card shadow mb-4 login-card">
      <div class="card-body">
        <form name="register" method="post" action="login.php">
          <div class="mb-3">
            <label class="form-label"><strong>Username:</strong></label>
            <!-- Se aplica text-transform para que se muestre en minúsculas -->
            <input type="text" name="user" class="form-control" required style="text-transform: lowercase;" />
          </div>
          <div class="mb-3">
            <label class="form-label"><strong>Password:</strong></label>
            <div class="password-wrapper">
              <input type="password" id="pass" name="pass" class="form-control" required />
              <span class="toggle-password" onclick="togglePassword()">Mostrar</span>
            </div>
          </div>
          <div class="mb-3 form-check">
            <input type="checkbox" name="terms" class="form-check-input" />
            <label class="form-check-label">Recordarme</label>
          </div>
          <div class="mb-3">
            <input type="submit" class="btn btn-primary w-100" value="Login" />
          </div>
          <div class="mb-3 text-center">
            <a href="recuperar.html" class="link-primary">¿Ha Olvidado su Contraseña?</a>
          </div>
        </form>
      </div>
    </div>

    <!-- Logo -->
    <div class="text-center mb-4">
      <img src="assets/images/logoclaro.png" alt="Logo" class="img-fluid" style="max-width: 150px;">
    </div>

    <!-- Footer -->
    <footer class="text-center">
      <p class="text-muted">Copyright© 2025 By Albert Osorio</p>
    </footer>
  </div>

  <!-- Bootstrap 5 JS (Popper incluido) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    updateTheme();
    
    function togglePassword() {
      const passInput = document.getElementById('pass');
      const toggleElem = document.querySelector('.toggle-password');
      if (passInput.type === "password") {
        passInput.type = "text";
        toggleElem.textContent = "Ocultar";
      } else {
        passInput.type = "password";
        toggleElem.textContent = "Mostrar";
      }
    }
  </script>
</body>
</html>
