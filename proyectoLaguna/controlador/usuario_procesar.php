<?php
session_start();
require_once __DIR__ . '/../modelo/PdoConexion.php';

// Verificamos el perfil con tu nombre de columna de sesión
if ($_SESSION['descperfil'] !== 'Encargado general') {
    header('Location: ../vista/index.php');
    exit;
}

$pdo = (new PdoConexion())->getConexion();

if (isset($_POST['accion']) && $_POST['accion'] === 'guardar') {
    $usuarioOriginal = $_POST['usuario_original'] ?? null;
    $nombreUsuario = $_POST['nombcusuapp'];
    $password = $_POST['passusuapp'];
    $idperfil = $_POST['idperfil'];

    if ($usuarioOriginal) {
        // EDITAR USUARIO
        if (!empty($password)) {
            $passHash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET nombcusuapp = ?, passusuapp = ?, idperfil = ? WHERE nombcusuapp = ?";
            $pdo->prepare($sql)->execute([$nombreUsuario, $passHash, $idperfil, $usuarioOriginal]);
        } else {
            $sql = "UPDATE usuarios SET nombcusuapp = ?, idperfil = ? WHERE nombcusuapp = ?";
            $pdo->prepare($sql)->execute([$nombreUsuario, $idperfil, $usuarioOriginal]);
        }
    } else {
        // INSERTAR NUEVO
        $passHash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nombcusuapp, passusuapp, idperfil) VALUES (?, ?, ?)";
        $pdo->prepare($sql)->execute([$nombreUsuario, $passHash, $idperfil]);
    }
}

if (isset($_GET['eliminar'])) {
    $pdo->prepare("DELETE FROM usuarios WHERE nombcusuapp = ?")->execute([$_GET['eliminar']]);
}

header("Location: ../vista/gestion_usuarios.php");
exit;