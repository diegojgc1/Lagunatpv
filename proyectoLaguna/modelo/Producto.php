<?php

require_once __DIR__ . '/PdoConexion.php';
require_once __DIR__ . '/../modelo/Producto.php';


class Producto
{
    /* ================= OBTENER CATEGORIAS DE UN PRODUCTO ================= */
    public static function getCategorias(): array
    {
        $pdo = (new PdoConexion())->getConexion();
        return $pdo->query("SELECT * FROM categorias")->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ================= OBTENER PRODUCTOS POR CATEGORIAS ================= */
    public static function getProductosPorCategoria(int $idcategoria): array
    {
        $pdo = (new PdoConexion())->getConexion();

        $stmt = $pdo->prepare("
            SELECT * FROM productos 
            WHERE idcategoria = ? AND activo = 1
        ");
        $stmt->execute([$idcategoria]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ================= OBTENER PRODUCTOS ================= */
    public static function getProducto(int $idproducto): array
    {
        $pdo = (new PdoConexion())->getConexion();
        $stmt = $pdo->prepare("SELECT * FROM productos WHERE idproducto = ?");
        $stmt->execute([$idproducto]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>