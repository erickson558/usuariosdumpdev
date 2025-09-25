<?php
session_start();

// Si se solicita el logout, destruir la sesión y redirigir a index.php.
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

// Verificar que el usuario haya iniciado sesión.
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

// Datos de conexión
$dbuser   = "gestion";
$dbpass   = "1234";
$dbname   = "172.16.68.252:1521/xexdb";

$mensaje   = "";
$erroresDB = false;

// === DEBUG ===
ini_set('display_errors',        1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);
ini_set('log_errors',            1);
ini_set('error_log',             __DIR__ . '/php_errors.log');

// Funciones de cifrado reversible (AES-256-CBC)
define('ENCRYPT_METHOD','AES-256-CBC');
define('SECRET_KEY',   '0123456789abcdef0123456789abcdef');
define('SECRET_IV',    'abcdef9876543210');

function encryptPassword($pwd) {
    $key = hash('sha256', SECRET_KEY);
    $iv  = substr(hash('sha256', SECRET_IV), 0, 16);
    return openssl_encrypt($pwd, ENCRYPT_METHOD, $key, 0, $iv);
}

function decryptPassword($enc) {
    if (empty($enc)) return '';
    $key = hash('sha256', SECRET_KEY);
    $iv  = substr(hash('sha256', SECRET_IV), 0, 16);
    return openssl_decrypt($enc, ENCRYPT_METHOD, $key, 0, $iv);
}

// Conexión a Oracle
$conn = oci_connect($dbuser, $dbpass, $dbname);
if (!$conn) {
    $mensaje   = "No se pudo conectar a la base de datos. Por favor, intente más tarde.";
    $erroresDB = true;
}

// Añadir columna contrasena_enc si no existe
if (!$erroresDB) {
    $ddl = "
      BEGIN
        EXECUTE IMMEDIATE 'ALTER TABLE usuariosdump ADD (contrasena_enc VARCHAR2(4000))';
      EXCEPTION
        WHEN OTHERS THEN
          IF SQLCODE != -1430 THEN RAISE; END IF;
      END;";
    @oci_execute(oci_parse($conn, $ddl));
}

// Procesa el formulario de inserción
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['insertar']) && !$erroresDB) {
    $usuarioNuevo = strtolower(trim($_POST['usuario']));
    $plainPass    = $_POST['contrasena'];
    $pais         = trim($_POST['pais']);

    if ($usuarioNuevo === "" || $plainPass === "" || $pais === "") {
        $mensaje   = "Por favor, complete todos los campos.";
        $erroresDB = true;
    } else {
        // Validar existencia
        $sql_check  = "SELECT COUNT(*) AS TOTAL FROM usuariosdump WHERE LOWER(usuario)=:usuario";
        $stmt_check = oci_parse($conn, $sql_check);
        oci_bind_by_name($stmt_check, ":usuario", $usuarioNuevo);
        if (!oci_execute($stmt_check)) {
            $mensaje   = "Ocurrió un error al validar usuario.";
            $erroresDB = true;
        } else {
            $row = oci_fetch_array($stmt_check, OCI_ASSOC+OCI_RETURN_NULLS);
            if ($row['TOTAL'] > 0) {
                $mensaje   = "El usuario '" . htmlentities($usuarioNuevo) . "' ya existe.";
                $erroresDB = true;
            }
        }
        oci_free_statement($stmt_check);

        if (!$erroresDB) {
            // Insertar con SHA-256 + AES
            $hashPass = hash('sha256', $plainPass);
            $encPass  = encryptPassword($plainPass);

            $sql_insert  = "INSERT INTO usuariosdump
                              (id_usuario, usuario, contrasena, pais, status, contrasena_enc)
                             VALUES
                              (USUARIOSDUMP_SEQ.nextval, :usuario, :hash, :pais, 1, :enc)";
            $stmt_insert = oci_parse($conn, $sql_insert);
            oci_bind_by_name($stmt_insert, ":usuario", $usuarioNuevo);
            oci_bind_by_name($stmt_insert, ":hash",    $hashPass);
            oci_bind_by_name($stmt_insert, ":pais",    $pais);
            oci_bind_by_name($stmt_insert, ":enc",     $encPass);

            if (!oci_execute($stmt_insert, OCI_NO_AUTO_COMMIT)) {
                $mensaje   = "Ocurrió un error al insertar usuario.";
                $erroresDB = true;
            } else {
                oci_commit($conn);
                $mensaje   = "Usuario creado: " . htmlentities($usuarioNuevo)
                           . " | Contraseña: " . htmlentities($plainPass)
                           . " | País: " . htmlentities($pais);
            }
            oci_free_statement($stmt_insert);
        }
    }
}

// Listado de usuarios con fallback a contrasena original
$usuariosHtml = "";
$sql_select   = "SELECT id_usuario, usuario, contrasena, pais, status, contrasena_enc
                   FROM usuariosdump
                  ORDER BY id_usuario";
$stmt_select  = oci_parse($conn, $sql_select);
if (!$stmt_select || !oci_execute($stmt_select)) {
    $mensaje   = "Ocurrió un error al listar usuarios.";
    $erroresDB = true;
} else {
    while ($row = oci_fetch_array($stmt_select, OCI_ASSOC+OCI_RETURN_NULLS)) {
        $id        = htmlentities($row['ID_USUARIO']);
        $usr       = htmlentities($row['USUARIO']);
        $legacyPwd = $row['CONTRASENA'];
        $encPwd    = $row['CONTRASENA_ENC'];
        $plainPwd  = ($encPwd !== null && $encPwd !== '')
                      ? decryptPassword($encPwd)
                      : $legacyPwd;
        $plainPwd = htmlentities($plainPwd);
        $pais     = htmlentities($row['PAIS']);
        $status   = htmlentities($row['STATUS']);

        $usuariosHtml .= "<tr id='row_{$usr}' data-editing='false'>"
                       . "<td class='idusuario'>{$id}</td>"
                       . "<td class='username'>{$usr}</td>"
                       . "<td class='password'>{$plainPwd}</td>"
                       . "<td class='entidad'>{$pais}</td>"
                       . "<td class='status'>{$status}</td>"
                       . "<td><button class='btn-custom' onclick=\"toggleEdit(this,'".addslashes($usr)."')\">Editar</button></td>"
                       . "<td><button class='btn-custom' onclick=\"deleteUser('".addslashes($usr)."')\">Eliminar</button></td>"
                       . "</tr>";
    }
}
oci_free_statement($stmt_select);
if ($conn) oci_close($conn);
?>
<!DOCTYPE html>
<html lang="es" class="dark-mode">
<head>
  <meta charset="UTF-8">
  <title>Insertar Usuarios</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
  <link rel="stylesheet" href="assets/css/estilo.css">
  <style>
    /* Modo oscuro/claro */
    html.dark-mode body, html.dark-mode { background:#343a40; color:#f8f9fa; }
    html:not(.dark-mode) { background:#fff; color:#000; }
    /* Tarjeta */
    html.dark-mode .card { background:#495057!important; color:#f8f9fa!important; border:1px solid #6c757d; }
    html:not(.dark-mode) .card { background:#fff!important; color:#000!important; border:1px solid #dee2e6; }
    /* Tabla */
    html.dark-mode .table { background:#495057!important; color:#f8f9fa!important; }
    html.dark-mode .table thead { background:#6c757d!important; }
    /* Botones */
    .btn-custom { background:#007bff;color:#fff;padding:6px 12px;border:none;border-radius:4px;margin:2px;cursor:pointer;transition:background .3s; }
    .btn-custom:hover { background:#0056b3; }
    .btn-custom.btn-logout { background:red!important; }
    .btn-custom.btn-logout:hover { background:darkred!important; }
    /* Formulario */
    html.dark-mode #formUsuario .form-control { background:#495057!important;color:#f8f9fa!important;border-color:#6c757d!important; }
    html:not(.dark-mode) #formUsuario .form-control { background:#fff!important;color:#000!important;border-color:#ced4da!important; }
    #formUsuario label { color:#000!important; }
    html.dark-mode #formUsuario label { color:#fff!important; }
    /* Alertas */
    .custom-alert { position:relative;padding:1rem;margin:1rem auto;border:1px solid transparent;border-radius:.25rem;max-width:400px; }
    .custom-alert-info { background:green;color:#fff;font-weight:bold; }
    .custom-alert-danger { background:red;color:#000;font-weight:bold; }
    .custom-alert .close-btn { position:absolute;top:5px;right:10px;border:none;background:transparent;font-size:1.2rem;color:inherit;cursor:pointer; }
    /* Notificación */
    #notification { position:fixed;top:20px;right:20px;max-width:300px;z-index:1050;padding:1rem;border-radius:.25rem;display:none;box-shadow:0 2px 6px rgba(0,0,0,.3); }
    /* Alerta de mensaje fijo en esquina, un poco más abajo */
    #mensaje {
      position: fixed !important;
      top: 70px;
      right: 20px;
      z-index: 1100;
      max-width: 300px;
    }
  </style>
</head>
<body>
  <div id="notification"></div>
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <button id="theme-toggle" class="btn-custom">Modo Claro</button>
      <a href="insertar.php?logout=1" class="btn-custom btn-logout">Logout</a>
    </div>
    <div class="text-center mb-3">
      <strong>Usuario conectado: <?= htmlentities($_SESSION['usuario']); ?></strong>
    </div>

    <!-- Mensaje de inserción -->
    <?php if ($mensaje !== ""): ?>
      <div id="mensaje" class="custom-alert <?= $erroresDB ? 'custom-alert-danger' : 'custom-alert-info'; ?>">
        <?= $mensaje; ?>
        <button class="close-btn" onclick="this.parentElement.style.display='none'">&times;</button>
      </div>
    <?php endif; ?>

    <!-- Formulario de inserción -->
    <div class="card">
      <div class="card-header"><h2 class="text-center">Insertar Usuario</h2></div>
      <div class="card-body">
        <form id="formUsuario" method="post" action="">
          <div class="form-group">
            <label for="usuario">Usuario:</label>
            <input
              type="text"
              id="usuario"
              name="usuario"
              class="form-control"
              required
              oninput="this.value = this.value.toLowerCase()"
            >
          </div>
          <div class="form-group">
            <label for="contrasena">Contraseña Personalizada:</label>
            <div class="input-group">
              <input type="password" id="contrasena" name="contrasena" class="form-control" required>
              <div class="form-group" style="margin-right:10px;">
                <label for="entidad">País:</label>
                <select id="entidad" name="pais" class="form-control" required>
                  <option value="">Seleccione una opción</option>
                  <option value="GT">GT</option>
                  <option value="SV">SV</option>
                  <option value="HN">HN</option>
                  <option value="NI">NI</option>
                  <option value="CENAM">CENAM</option>
                </select>
              </div>
              <div class="input-group-append">
                <button type="button" class="btn-custom" onclick="crearYEnviarUsuario()">Crear Usuario con Contraseña Aleatoria</button>
              </div>
            </div>
          </div>
          <input type="hidden" name="insertar" value="1">
          <button type="submit" class="btn-custom">Crear Usuario con Contraseña Personalizada</button>
        </form>
      </div>
    </div>

    <hr>

    <!-- Listado de usuarios -->
    <div class="text-center">
      <button class="btn-custom" onclick="toggleUsuarios()">Listar Usuarios</button>
    </div>
    <div id="usuariosDiv" style="display:none;">
      <div class="card mt-3">
        <div class="card-header"><h2 class="text-center">Listado de Usuarios y Contraseñas</h2></div>
        <div class="card-body">
          <table class="table table-bordered">
            <thead class="thead-light">
              <tr>
                <th>ID Usuario</th><th>Usuario</th><th>Contraseña</th>
                <th>País</th><th>Status</th><th>Editar</th><th>Eliminar</th>
              </tr>
            </thead>
            <tbody><?= $usuariosHtml; ?></tbody>
          </table>
        </div>
      </div>
    </div>

  </div>

  <!-- Bootstrap y JS personalizado -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function showNotification(message,type) {
      const n = document.getElementById('notification');
      n.innerHTML = '<button onclick="this.parentElement.style.display=\'none\'" class="close-btn">&times;</button>'
                  + '<span> '+message+'</span>';
      n.style.background = (type==='success'?'green':'red');
      n.style.color      = '#fff';
      n.style.display    = 'block';
      setTimeout(()=> n.style.display='none',5000);
    }

    document.getElementById('theme-toggle').addEventListener('click', function(){
      document.documentElement.classList.toggle('dark-mode');
      this.textContent = document.documentElement.classList.contains('dark-mode')?'Modo Claro':'Modo Oscuro';
    });

    function toggleUsuarios(){
      const d = document.getElementById('usuariosDiv');
      d.style.display = (d.style.display==='none'?'block':'none');
    }

    function generarPassword(){
      const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*()";
      let p = '';
      for(let i=0;i<10;i++) p += chars.charAt(Math.floor(Math.random()*chars.length));
      return p;
    }

    function crearYEnviarUsuario(){
      const u = document.getElementById('usuario');
      if(!u.value.trim()){ alert('Ingrese un usuario'); return; }
      document.getElementById('contrasena').value = generarPassword();
      document.getElementById('formUsuario').submit();
    }

    function toggleEdit(button, originalUser) {
      var row = button.closest("tr");
      var editing = row.getAttribute("data-editing") === "true";
      if (!editing) {
        row.setAttribute("data-editing", "true");
        var usernameCell = row.querySelector(".username"), currentUsername = usernameCell.innerText;
        usernameCell.innerHTML = "<input type='text' value='" + currentUsername + "' class='form-control'>";
        var passwordCell = row.querySelector(".password"), currentPassword = passwordCell.innerText;
        passwordCell.innerHTML = "<input type='text' value='" + currentPassword + "' class='form-control'>";
        var entidadCell = row.querySelector(".entidad"), currentEntidad = entidadCell.innerText;
        entidadCell.innerHTML = "<select class='form-control'>"
                              + ["GT","SV","HN","NI","CENAM"].map(v=>
                                  `<option value='${v}'${currentEntidad===v?" selected":""}>${v}</option>`
                                ).join("") + "</select>";
        var statusCell = row.querySelector(".status"), currentStatus = statusCell.innerText;
        statusCell.innerHTML = "<select class='form-control'>"
                             + `<option value='1'${currentStatus==='1'?" selected":""}>1 - Activo</option>`
                             + `<option value='0'${currentStatus==='0'?" selected":""}>0 - Inactivo</option>`
                             + "</select>";
        button.innerText = "Guardar";
      } else {
        var newUsername = row.querySelector(".username input").value;
        var newPassword = row.querySelector(".password input").value;
        var newEntidad  = row.querySelector(".entidad select").value;
        var newStatus   = row.querySelector(".status select").value;
        fetch("editar.php", {
          method: "POST",
          headers: {"Content-Type":"application/x-www-form-urlencoded"},
          body: "original="+encodeURIComponent(originalUser)
               +"&usuario="+encodeURIComponent(newUsername)
               +"&contrasena="+encodeURIComponent(newPassword)
               +"&entidad="+encodeURIComponent(newEntidad)
               +"&status="+encodeURIComponent(newStatus)
        })
        .then(r=>r.text()).then(data=>{
          if(data.trim()==="success") {
            showNotification("Usuario modificado con éxito","success");
            row.querySelector(".username").innerText = newUsername;
            row.querySelector(".password").innerText = newPassword;
            row.querySelector(".entidad").innerText  = newEntidad;
            row.querySelector(".status").innerText   = newStatus;
            button.innerText = "Editar";
            row.setAttribute("data-editing","false");
          } else {
            showNotification("Error al modificar el usuario","error");
          }
        })
        .catch(()=> showNotification("Error al modificar el usuario","error"));
      }
    }

    function deleteUser(username) {
      if(!confirm("¿Está seguro de eliminar este usuario?")) return;
      fetch("eliminar.php?usuario="+encodeURIComponent(username))
      .then(r=>r.text()).then(data=>{
        if(data.trim()==="success") {
          document.getElementById("row_"+username).remove();
          showNotification("Usuario eliminado con éxito","success");
        } else {
          showNotification("Error al eliminar el usuario","error");
        }
      })
      .catch(()=> showNotification("Error al eliminar el usuario","error"));
    }
  </script>
</body>
</html>
