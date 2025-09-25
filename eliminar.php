<?php
session_start();

// Verificar que el usuario esté autenticado.
if (!isset($_SESSION['usuario'])) {
    echo "error";
    exit();
}

// Datos de conexión (asegúrate de que coincidan con los de tu aplicación)
$dbuser = "gestion";
$dbpass = "1234";
$dbname = "172.16.68.252:1521/xexdb";

// Conexión a la base de datos Oracle
$conn = oci_connect($dbuser, $dbpass, $dbname);
if (!$conn) {
    echo "error";
    exit();
}

// Se espera recibir el usuario a eliminar vía GET
if (!isset($_GET['usuario']) || trim($_GET['usuario']) === "") {
    echo "error";
    exit();
}

$usuarioAEliminar = $_GET['usuario'];

// Preparar la consulta DELETE
$sql = "DELETE FROM usuariosdump WHERE USUARIO = :usuario";
$stmt = oci_parse($conn, $sql);
if (!$stmt) {
    echo "error";
    exit();
}

// Vincular el parámetro
oci_bind_by_name($stmt, ":usuario", $usuarioAEliminar);

// Ejecutar la consulta sin auto-commit
if (!oci_execute($stmt, OCI_NO_AUTO_COMMIT)) {
    echo "error";
    oci_free_statement($stmt);
    oci_close($conn);
    exit();
}

// Realizar el commit para confirmar la eliminación
oci_commit($conn);

oci_free_statement($stmt);
oci_close($conn);

echo "success";
exit();
?>
