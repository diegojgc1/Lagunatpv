<?php

session_start();

require_once __DIR__ . '/../modelo/Ticket.php';
require_once __DIR__ . '/../modelo/PdoConexion.php';

// 1. Seguridad: Si no hay ticket, al login
if (!isset($_SESSION['ticket_id'])) {
    header('Location: ../vista/index.php');
    exit;
}

// 2. CASO A: Añadir nuevo producto
if (isset($_POST['idproducto'])) {
    Ticket::addProducto(
        $_SESSION['ticket_id'],
        (int) $_POST['idproducto']
    );
}

// 3. CASO B: Actualizar cantidad (Botones +/- del ticket)
if ($_POST['accion'] === 'actualizar') {
    $idLinea = (int)$_POST['idlinea'];
    $nuevaCantidad = (int)$_POST['cantidad'];
    
    Ticket::cambiarCantidad($idLinea, $nuevaCantidad);    
}

// CASO C: Cobrar y cerrar ticket
if (isset($_POST['accion']) && $_POST['accion'] === 'cobrar') {
    $idTicket = (int)$_POST['idticket'];
    
    // PRIMERO: Obtener el ID de la mesa antes de cerrar
    $pdo = (new PdoConexion())->getConexion();
    $stmt = $pdo->prepare("SELECT idmesa FROM tickets WHERE idticket = ?");
    $stmt->execute([$idTicket]);
    $ticket = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($ticket) {
        $idMesa = $ticket['idmesa'];
        
        // 1. Llamamos a la función para cambiar el estado a 'cerrado'
        Ticket::cerrarTicket($idTicket);
        
        // 2. LIBERAR LA MESA - IMPORTANTE
        $stmt = $pdo->prepare("UPDATE mesas SET estado = 'libre' WHERE idmesa = ?");
        $stmt->execute([$idMesa]);
    }
    
    // 3. Quitamos el ticket de la sesión para dejar la mesa libre
    unset($_SESSION['ticket_id']);
    
    // 4. Redirigimos
    header("Location: ../vista/index.php"); 
    exit;
}

// Si alguien entra aquí sin POST o por error, redirigir al TPV por defecto
header('Location: ../vista/index.php');
exit;

?>