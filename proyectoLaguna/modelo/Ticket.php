<?php

require_once __DIR__ . '/PdoConexion.php';
require_once __DIR__ . '/../modelo/Ticket.php';

class Ticket
{
    /* ================= OBTENER LÍNEAS DE UN TICKET ================= */
    public static function getLineas(int $idticket): array
    {
        $db = (new PdoConexion())->getConexion();

        $sql = "
            SELECT 
                l.idlinea,
                p.nombre,
                l.precio,
                l.cantidad,
                (l.precio * l.cantidad) AS subtotal
            FROM lineas_ticket l
            JOIN productos p ON l.idproducto = p.idproducto
            WHERE l.idticket = ?
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([$idticket]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ================= CALCULAR subtotal DEL TICKET ================= */
    public static function getTotal(int $idticket): float
    {
        $db = (new PdoConexion())->getConexion();

        $sql = "
            SELECT SUM(precio * cantidad) AS subtotal
            FROM lineas_ticket
            WHERE idticket = ?
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([$idticket]);

        return (float) ($stmt->fetchColumn() ?? 0);
    }

    /* ================= AÑADIR PRODUCTO AL TICKET ================= */
    public static function addProducto(int $idticket, int $idProducto): void
    {
        $db = (new PdoConexion())->getConexion();

        /* ¿Ya existe el producto en el ticket? */
        $sql = "
            SELECT idlinea, cantidad
            FROM lineas_ticket
            WHERE idticket = ? AND idproducto = ?
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([$idticket, $idProducto]);
        $linea = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($linea) {
            /* Si existe → aumentar cantidad */
            $sql = "
                UPDATE lineas_ticket
                SET cantidad = cantidad + 1
                WHERE idlinea = ?
            ";
            $db->prepare($sql)->execute([$linea['idlinea']]);

        } else {
            /* Si no existe → insertar */
            $sql = "
                INSERT INTO lineas_ticket (idticket, idproducto, precio, cantidad)
                SELECT ?, idproducto, precio, 1
                FROM productos
                WHERE idproducto = ?
            ";
            $db->prepare($sql)->execute([$idticket, $idProducto]);
        }
    }

    /* ================= ELIMINAR LÍNEA ================= */
    public static function eliminarLinea(int $idLinea): void
    {
        $db = (new PdoConexion())->getConexion();

        $sql = "DELETE FROM lineas_ticket WHERE idlinea = ?";
        $db->prepare($sql)->execute([$idLinea]);
    }

    /* ================= CAMBIAR CANTIDAD ================= */
    public static function cambiarCantidad(int $idLinea, int $cantidad): void
    {
        if ($cantidad <= 0) {
            self::eliminarLinea($idLinea);
            return;
        }

        $db = (new PdoConexion())->getConexion();

        $sql = "
            UPDATE lineas_ticket
            SET cantidad = ?
            WHERE idlinea = ?
        ";
        $db->prepare($sql)->execute([$cantidad, $idLinea]);
    }

    /* ================= CERRAR TICKET ================= */
    public static function cerrarTicket(int $idticket): void
{
    $db = (new PdoConexion())->getConexion();

    // 1. Cambiamos el estado del ticket a cerrado
    $db->prepare("
        UPDATE tickets SET estado = 'cerrado'
        WHERE idticket = ?
    ")->execute([$idticket]);

    // 2.Cambiamos el estado de la mesa a libre
    // Buscamos la mesa que tiene ese ticket asociado
    $db->prepare("
        UPDATE mesas 
        SET estado = 'libre' 
        WHERE idmesa = (SELECT idmesa FROM tickets WHERE idticket = ?)
    ")->execute([$idticket]);
}


}
