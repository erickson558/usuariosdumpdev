<?php
// File: login.php

// ─── Sesión y UTF-8 ────────────────────────────────────────────
session_start();
header('Content-Type: text/html; charset=utf-8');

// ─── Parámetros de conexión ────────────────────────────────────
$dbuser = "gestion";
$dbpass = "1234";
$dbname = "172.16.68.252:1521/xexdb";

// ─── Conectar a Oracle ─────────────────────────────────────────
$db = oci_connect($dbuser, $dbpass, $dbname);
if (!$db) {
    // No revelamos detalles en producción
    header("Location: index.php?error=Error de conexión a la base de datos");
    exit;
}

// ─── Recoger y validar input ────────────────────────────────────
$userInput = isset($_POST['user']) ? strtolower(trim($_POST['user'])) : '';
$passInput = isset($_POST['pass']) ? $_POST['pass']           : '';
if ($userInput === '' || trim($passInput) === '') {
    header("Location: index.php?error=Debes llenar usuario y contraseña");
    exit;
}

// ─── Lista blanca de usuarios ───────────────────────────────────
$allowed = ["osorio.albert", "luis.caballeros", "cesar.laroj"];
if (!in_array($userInput, $allowed, true)) {
    header("Location: index.php?error=Usuario no autorizado");
    exit;
}

// ─── Preparar y ejecutar consulta ───────────────────────────────
$sql  = "SELECT USUARIO, CONTRASENA, STATUS
         FROM USUARIOSDUMP
         WHERE LOWER(USUARIO) = :u";
$stmt = oci_parse($db, $sql);
oci_bind_by_name($stmt, ":u", $userInput);
oci_execute($stmt);

if ($row = oci_fetch_array($stmt, OCI_ASSOC+OCI_RETURN_NULLS)) {
    // ─ Verificar estado
    if ((int)$row['STATUS'] !== 1) {
        header("Location: index.php?error=El usuario se encuentra inactivo");
        exit;
    }

    // ─ Contraseña almacenada
    $dbUser   = strtolower($row['USUARIO']);
    $dbPass   = $row['CONTRASENA'];
    $loginOk  = false;

    // ── Si es SHA-256 (64 hex), comparamos hashes
    if (preg_match('/^[0-9a-f]{64}$/i', $dbPass)) {
        $inputHash = hash('sha256', $passInput);
        // comparación en tiempo constante
        $diff = 0;
        if (strlen($inputHash) === strlen($dbPass)) {
            for ($i = 0; $i < strlen($dbPass); $i++) {
                $diff |= ord($dbPass[$i]) ^ ord($inputHash[$i]);
            }
        } else {
            $diff = 1;
        }
        $loginOk = ($diff === 0);

    } else {
        // ── Legacy: texto plano
        $loginOk = ($passInput === $dbPass);
    }

    if ($loginOk && $dbUser === $userInput) {
        // ─── Autenticación exitosa
        $_SESSION['usuario']   = $dbUser;
        $_SESSION['verificar'] = true;
        oci_free_statement($stmt);
        oci_close($db);
        header("Location: insertar.php");
        exit;
    }
}

// ─── Si llegamos aquí, credenciales inválidas ─────────────────
oci_free_statement($stmt);
oci_close($db);
header("Location: index.php?error=Usuario o Contraseña inválidos");
exit;
