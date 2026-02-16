<?php
session_start();
require_once __DIR__ . '/../modelo/PdoConexion.php';

if ($_SESSION['descperfil'] !== 'Encargado general') {
    header('Location: index.php');
    exit;
}

$pdo = (new PdoConexion())->getConexion();

// ACCIÓN: GUARDAR O EDITAR
if (isset($_POST['accion']) && $_POST['accion'] === 'guardar') {
    $id = $_POST['idproducto'] ?? null;
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $idcat = $_POST['idcategoria'];

    if ($id) {
        // Editar existente
        $sql = "UPDATE productos SET nombre = ?, precio = ?, idcategoria = ? WHERE idproducto = ?";
        $pdo->prepare($sql)->execute([$nombre, $precio, $idcat, $id]);
    } else {
        // Nuevo producto
        $sql = "INSERT INTO productos (nombre, precio, idcategoria) VALUES (?, ?, ?)";
        $pdo->prepare($sql)->execute([$nombre, $precio, $idcat]);
    }
}

// ACCIÓN: ELIMINAR
if (isset($_GET['eliminar'])) {
    $pdo->prepare("DELETE FROM productos WHERE idproducto = ?")->execute([$_GET['eliminar']]);
}

header("Location: ../vista/gestion_productos.php");
exit;