<?php
session_start();

// Verificar que el usuario esté autenticado.
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

// Datos de conexión (deben coincidir con los de tu aplicación)
$dbuser = "gestion";
$dbpass = "1234";
$dbname = "172.16.68.252:1521/xexdb";

// Conexión a la base de datos Oracle
$conn = oci_connect($dbuser, $dbpass, $dbname);
if (!$conn) {
    echo "error";
    exit();
}

// Procesa la petición POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recoger parámetros
    $original        = isset($_POST['original']) ? $_POST['original'] : "";
    $nuevoUsuario    = isset($_POST['usuario']) ? $_POST['usuario'] : "";
    $nuevaContrasena = isset($_POST['contrasena']) ? $_POST['contrasena'] : "";
    $nuevaEntidad    = isset($_POST['entidad']) ? $_POST['entidad'] : "";
    $nuevoStatus     = isset($_POST['status']) ? $_POST['status'] : "";

    if ($original === "" || $nuevoUsuario === "" || $nuevaContrasena === "" || $nuevaEntidad === "" || $nuevoStatus === "") {
        echo "error";
        exit();
    }

    // Preparar la consulta de actualización, incluyendo también el campo status
    $sql = "UPDATE usuariosdump 
            SET USUARIO = :nuevoUsuario, 
                CONTRASENA = :nuevaContrasena, 
                pais = :nuevaEntidad, 
                status = :nuevoStatus 
            WHERE USUARIO = :original";
    $stmt = oci_parse($conn, $sql);
    if (!$stmt) {
        echo "error";
        exit();
    }

    // Vincular variables a los parámetros
    oci_bind_by_name($stmt, ":nuevoUsuario", $nuevoUsuario);
    oci_bind_by_name($stmt, ":nuevaContrasena", $nuevaContrasena);
    oci_bind_by_name($stmt, ":nuevaEntidad", $nuevaEntidad);
    oci_bind_by_name($stmt, ":nuevoStatus", $nuevoStatus);
    oci_bind_by_name($stmt, ":original", $original);

    // Ejecutar la consulta sin auto-commit
    if (!oci_execute($stmt, OCI_NO_AUTO_COMMIT)) {
        echo "error";
        oci_free_statement($stmt);
        oci_close($conn);
        exit();
    }

    // Realizar el commit
    oci_commit($conn);

    echo "success";

    oci_free_statement($stmt);
}

oci_close($conn);
?>
