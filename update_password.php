<?php
// Habilitar la visualización de errores
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Configuración de la base de datos Oracle
$tns = "
(DESCRIPTION =
    (ADDRESS_LIST =
        (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.68.252)(PORT = 1521))
    )
    (CONNECT_DATA =
        (SERVICE_NAME = xexdb)
    )
)";
$username = "gestion";
$password = "1234";

try {
    echo "Intentando conectar a la base de datos...<br>";
    $conn = new PDO("oci:dbname=" . $tns, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexión exitosa a Oracle!<br>";

    // Obtener datos del formulario
    $username = $_POST['user'];
    $new_password = $_POST['new_pass'];
    $confirm_password = $_POST['confirm_pass'];

    echo "Datos recibidos:<br>";
    echo "Usuario: $username<br>";
    echo "Nueva contraseña: $new_password<br>";
    echo "Confirmar contraseña: $confirm_password<br>";

    // Validaciones del servidor
    if (empty($username) || empty($new_password) || empty($confirm_password)) {
        throw new Exception("Todos los campos son requeridos");
    }

    if ($new_password !== $confirm_password) {
        throw new Exception("Las contraseñas no coinciden");
    }

    if (strlen($new_password) < 8) {
        throw new Exception("La contraseña debe tener al menos 8 caracteres");
    }

    // Iniciar una transacción explícita
    $conn->beginTransaction();

    // Actualizar contraseña en Oracle (sin hash)
    $update_query = "UPDATE USUARIOSDUMP SET CONTRASENA = :new_password WHERE USUARIO = :username";
    echo "Consulta SQL: $update_query<br>";

    $stmt = $conn->prepare($update_query);
    $stmt->bindParam(':new_password', $new_password); // Almacenar en texto plano
    $stmt->bindParam(':username', $username);
    
    echo "Ejecutando la consulta...<br>";
    if ($stmt->execute()) {
        if ($stmt->rowCount() > 0) {
            // Commit explícito para guardar los cambios
            $conn->commit();
            $_SESSION['success_message'] = "Contraseña actualizada exitosamente";
            echo "Contraseña actualizada exitosamente.<br>";
        } else {
            // Rollback si no se actualizó ningún registro
            $conn->rollBack();
            $_SESSION['error_message'] = "Usuario no encontrado";
            echo "Usuario no encontrado.<br>";
        }
    } else {
        // Rollback en caso de error en la ejecución
        $conn->rollBack();
        $_SESSION['error_message'] = "Error al actualizar la contraseña";
        echo "Error al actualizar la contraseña.<br>";
    }
} catch (PDOException $e) {
    // Rollback en caso de excepción
    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }
    $_SESSION['error_message'] = "Error de base de datos: " . $e->getMessage();
    echo "Error de base de datos: " . $e->getMessage() . "<br>";
} catch (Exception $e) {
    // Rollback en caso de excepción
    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }
    $_SESSION['error_message'] = $e->getMessage();
    echo "Error: " . $e->getMessage() . "<br>";
}

// Redirección
$redirect_url = "recuperar.html";
if (isset($_SESSION['success_message'])) {
    $redirect_url .= "?success=" . urlencode($_SESSION['success_message']);
    unset($_SESSION['success_message']);
} elseif (isset($_SESSION['error_message'])) {
    $redirect_url .= "?error=" . urlencode($_SESSION['error_message']);
    unset($_SESSION['error_message']);
}

echo "Redirigiendo a: $redirect_url<br>";
header("Location: $redirect_url");
exit();
?>