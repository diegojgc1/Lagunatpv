<?php
session_start();

require_once __DIR__ . '/../modelo/PdoConexion.php';
require_once __DIR__ . '/../modelo/Ticket.php';
require_once __DIR__ . '/../modelo/Producto.php';

/* ================= PROTECCIÓN ================= */
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$pdo = (new PdoConexion())->getConexion();

/* ================= CERRAR SESIÓN ================= */
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php?logout=1");
    exit;
}

/* ================= SELECCIONAR MESA ================= */
if (isset($_GET['mesa']) && is_numeric($_GET['mesa'])) {
    $mesaId = (int) $_GET['mesa'];

    /* Buscar ticket abierto */
    $stmt = $pdo->prepare("SELECT * FROM tickets WHERE idmesa = ? AND estado = 'abierto'");
    $stmt->execute([$mesaId]);
    $ticket = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ticket) {
        /* Creamos el ticket pero NO marcamos la mesa como ocupada todavía */
        $stmt = $pdo->prepare("INSERT INTO tickets (idmesa, usuario) VALUES (?,?)");
        $stmt->execute([$mesaId, $_SESSION['usuario']]);
        $ticketId = $pdo->lastInsertId();
    } else {
        $ticketId = $ticket['idticket'];
    }

    $_SESSION['mesa'] = $mesaId;
    $_SESSION['ticket_id'] = $ticketId;

    header("Location: index.php");
    exit;
}

/* ================= SALIR DE MESA ================= */
if (isset($_GET['salir'])) {
    $ticketId = $_SESSION['ticket_id'] ?? null;
    
    if ($ticketId) {
        /* Comprobar si el ticket tiene productos */
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM lineas_ticket WHERE idticket = ?");
        $stmt->execute([$ticketId]);
        $hasItems = $stmt->fetchColumn();

        if ($hasItems == 0) {
            /* Si no hay productos, borramos el ticket fantasma */
            $pdo->prepare("DELETE FROM tickets WHERE idticket = ?")->execute([$ticketId]);
            
            /* Aseguramos que la mesa vuelva a estar libre por si acaso */
            $pdo->prepare("UPDATE mesas SET estado = 'libre' WHERE idmesa = ?")
                ->execute([$_SESSION['mesa']]);
        } else {
            /* Si hay productos, ahora sí nos aseguramos de que la mesa conste como ocupada */
            $pdo->prepare("UPDATE mesas SET estado = 'ocupada' WHERE idmesa = ?")
                ->execute([$_SESSION['mesa']]);
        }
    }

    unset($_SESSION['mesa'], $_SESSION['ticket_id']);
    header("Location: index.php");
    exit;
}

$mesaSeleccionada = $_SESSION['mesa'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LAGUNA TPV</title>
    <link rel="stylesheet" href="../recursos/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


<body class="body-navegar">

<div class="container-fluid p-3">

    <!-- ================= BARRA SUPERIOR ================= -->
    <div class="top-bar d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <img src="../recursos/logolaguna2.jpg" class="tpv-logo me-2">
            <strong><?= htmlspecialchars($_SESSION['usuario']) ?></strong>&nbsp&nbsp&nbsp
            <span class="badge bg-primary ms-2"><?= htmlspecialchars($_SESSION['descperfil']) ?></span>

        </div>

        <a href="?logout=1" class="btn btn-sm btn-outline-light">
            Cerrar sesión
        </a>
    </div>

<?php if (!$mesaSeleccionada): ?>

    <?php if ($_SESSION['descperfil'] === 'Encargado general'): ?>
    <div class="panel mb-4 p-3" style="background: rgba(255,255,255,0.1); border-radius: 10px; border: 1px solid #396ab3;">
        <h6 class="text-dark mb-3 fw-bold text-uppercase">Gestión de Administración</h6>
        <div class="row g-2">
            <div class="col-md-4">
                <a href="gestion_productos.php" class="btn btn-light w-100 fw-bold">Modificar Productos</a>
            </div>
            <div class="col-md-4">
                <a href="ver_tickets.php" class="btn btn-light w-100 fw-bold">Historial de Tickets</a>
            </div>
            <div class="col-md-4">
                <a href="gestion_usuarios.php" class="btn btn-light w-100 fw-bold">Gestionar Usuarios</a>
            </div>
        </div>
    </div>
    <?php endif; ?>

<?php else: ?>

    <div class="panel mb-2 d-flex justify-content-between align-items-center bg-dark p-2 rounded">
        <h5 class="mb-0 text-white">Atendiendo: <strong>Mesa <?= $mesaSeleccionada ?></strong></h5>
        <a href="?salir=1" class="btn btn-outline-danger btn-sm">Cambiar mesa / Volver</a>
    </div>

    <?php 
    if (file_exists('vista_tpv.php')); 
    else echo '<div class="alert alert-danger">Error: vista_tpv.php no encontrado.</div>';
    ?>

<?php endif; ?>

</div>



<?php if (!$mesaSeleccionada): ?>

    <!-- ================= PANTALLA DE MESAS ================= -->
    <div class="panel">
        <h4 class="text-center mb-4">Seleccione una mesa</h4>

        <div class="row g-4">
            <?php
            $mesas = $pdo->query("SELECT * FROM mesas ORDER BY numero")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($mesas as $mesa):
                // Definimos el código hexadecimal según el estado
                $colorHex = ($mesa['estado'] === 'ocupada') ? '#d83830' : '#268b40';
            ?>
                <div class="col-3">
                    <a href="?mesa=<?= $mesa['idmesa'] ?>"
                    class="btn w-100 mesa-btn text-white" 
                    style="background-color: <?= $colorHex ?>; border: none; padding: 15px;">
                        <span class="fw-bold">Mesa <?= $mesa['numero'] ?></span><br>
                        <small><?= strtoupper($mesa['estado']) ?></small>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php else: ?>


    <!-- ================= TPV ================= -->
    <?php
    if (file_exists('vista_tpv.php')) {
        include 'vista_tpv.php';
    } else {
        echo '<div class="alert alert-danger">No existe vista_tpv.php</div>';
    }
    ?>

<?php endif; ?>

</div>

</body>
</html>
