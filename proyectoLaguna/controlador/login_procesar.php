<?php
session_start();

require_once __DIR__ . '/../modelo/PdoConexion.php';

$usuario  = trim($_POST['usuario'] ?? '');
$password = trim($_POST['password'] ?? '');

/* VALIDACIONES */
if ($usuario === '' && $password === '') {
    $_SESSION['mensaje'] = 'Debe introducir usuario y contraseña';
    $_SESSION['tipo_error'] = 'ambos_vacios';
    header('Location: ../vista/login.php');
    exit;
}

if ($usuario === '') {
    $_SESSION['mensaje'] = 'El usuario es obligatorio';
    $_SESSION['tipo_error'] = 'usuario_vacio';
    header('Location: ../vista/login.php');
    exit;
}

if ($password === '') {
    $_SESSION['mensaje'] = 'La contraseña es obligatoria';
    $_SESSION['tipo_error'] = 'password_vacio';
    $_SESSION['usuario_temp'] = $usuario;
    header('Location: ../vista/login.php');
    exit;
}

/* CONSULTA */
$pdo = (new PdoConexion())->getConexion();

$stmt = $pdo->prepare("
    SELECT u.*, r.descperfil
    FROM usuarios u
    JOIN roles r ON u.idperfil = r.idperfil
    WHERE u.nombcusuapp = ?
");

$stmt->execute([$usuario]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

/* COMPROBACIÓN */
if (!$user || !password_verify($password, $user['passusuapp'])) {
    $_SESSION['mensaje'] = 'Usuario o contraseña incorrectos';
    $_SESSION['tipo_error'] = 'password_incorrecta';
    $_SESSION['usuario_temp'] = $usuario;
    header('Location: ../vista/login.php');
    exit;
}

/* LOGIN OK */
$_SESSION['usuario']   = $user['nombcusuapp'];
$_SESSION['idperfil']  = $user['idperfil'];
$_SESSION['descperfil'] = $user['descperfil'];

header('Location: ../vista/index.php');
exit;
