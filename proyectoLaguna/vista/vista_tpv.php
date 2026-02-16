<?php
// --------------------------------------------------
// COMPROBAR QUE EXISTE UN TICKET ACTIVO EN SESIÓN
// --------------------------------------------------
if (!isset($_SESSION['ticket_id'])) {
    echo '<div class="alert alert-warning">No hay ticket activo</div>';
    return;
}

// --------------------------------------------------
// OBTENCIÓN DE DATOS DESDE EL MODELO
// --------------------------------------------------
$lineasTicket = Ticket::getLineas($_SESSION['ticket_id']);
$totalTicket  = Ticket::getTotal($_SESSION['ticket_id']);

$categorias  = Producto::getCategorias();

// Manejo de categoría: GET tiene prioridad, luego sesión, luego defecto
$idCategoria = $_GET['categoria'] ?? ($_SESSION['ultima_categoria'] ?? 1);
// Siempre actualizar sesión con la categoría actual
$_SESSION['ultima_categoria'] = $idCategoria;
$productos   = Producto::getProductosPorCategoria($idCategoria);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TPV</title>
    <link rel="stylesheet" href="../recursos/style.css">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="body-navegar tpv-layout">

<div class="container-fluid tpv-container p-2">
<div class="row g-2">

<!-- ==================================================
     PANEL IZQUIERDO - TICKET
     ================================================== -->
<div class="col-12 col-md-4">
    <div class="panel tpv-panel d-flex flex-column h-100"> <!-- Añadido h-100 -->
        <div class="fw-bold mb-2 text-white">Ticket</div>
        
        <!-- Contenedor para el ticket con scroll -->
        <div class="tpv-ticket-container flex-grow-1 overflow-auto">
            <table class="table table-sm ticket-table tpv-ticket-table mb-0">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cant.</th>
                        <th>Precio</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lineasTicket as $linea): ?>
                        <tr>
                            <td><?= htmlspecialchars($linea['nombre']) ?></td>
                            <td>
                            <div class="d-flex align-items-center gap-1">
                                <form action="../controlador/ticket_procesar.php" method="POST">
                                    <input type="hidden" name="accion" value="actualizar">
                                    <input type="hidden" name="idlinea" value="<?= $linea['idlinea'] ?>">
                                    <input type="hidden" name="cantidad" value="<?= $linea['cantidad'] - 1 ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-1">-</button>
                                </form>

                                <span class="fw-bold"><?= $linea['cantidad'] ?></span>

                                <form action="../controlador/ticket_procesar.php" method="POST">
                                    <input type="hidden" name="accion" value="actualizar">
                                    <input type="hidden" name="idlinea" value="<?= $linea['idlinea'] ?>">
                                    <input type="hidden" name="cantidad" value="<?= $linea['cantidad'] + 1 ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-success px-1">+</button>
                                </form>
                            </div>
                        </td>
                            <td><?= number_format($linea['precio'], 2) ?> €</td>
                            <td><?= number_format($linea['subtotal'], 2) ?> €</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Total siempre abajo -->
        <div class="border-top pt-2 d-flex justify-content-between fs-5 fw-bold text-white mt-auto">
            <span>Total</span>
            <span><?= number_format($totalTicket, 2) ?> €</span>
        </div>
    </div>
</div>

<!-- ==================================================
     PANEL CENTRAL - TECLADO
     ================================================== -->
<div class="col-12 col-md-2">
    <div class="panel tpv-panel keypad tpv-keypad d-flex flex-column h-100">
        <div class="flex-grow-1 d-flex align-items-center">
            <div class="row g-2 w-100">
                <?php
                // Teclado numérico del TPV - con iconos para algunas teclas
                $keys = [
                    ['num' => 7, 'class' => 'btn-num'],
                    ['num' => 8, 'class' => 'btn-num'],
                    ['num' => 9, 'class' => 'btn-num'],
                    ['num' => 4, 'class' => 'btn-num'],
                    ['num' => 5, 'class' => 'btn-num'],
                    ['num' => 6, 'class' => 'btn-num'],
                    ['num' => 1, 'class' => 'btn-num'],
                    ['num' => 2, 'class' => 'btn-num'],
                    ['num' => 3, 'class' => 'btn-num'],
                    ['num' => 'CE', 'class' => 'btn-action btn-clear', 'icon' => '↺'],
                    ['num' => 0, 'class' => 'btn-num'],
                    ['num' => 'INTRO', 'class' => 'btn-action btn-enter', 'icon' => '↵']
                ];
                foreach ($keys as $key):
                ?>
                    <div class="col-4 p-1">
                        <button class="btn tpv-key w-100 h-100 <?= $key['class'] ?> d-flex flex-column justify-content-center align-items-center">
                            <?php if (isset($key['icon'])): ?>
                                <span class="key-icon fs-4"><?= $key['icon'] ?></span>
                                <span class="key-label small mt-1"><?= $key['num'] ?></span>
                            <?php else: ?>
                                <span class="key-number fs-4 fw-bold"><?= $key['num'] ?></span>
                            <?php endif; ?>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- ==================================================
     PANEL DERECHO - CATEGORÍAS Y PRODUCTOS
     ================================================== -->
<div class="col-12 col-md-6">
    <div class="panel tpv-panel d-flex flex-column h-100">
        <!-- CATEGORÍAS -->
        <div class="tpv-categorias-grid mb-3">
            <?php foreach ($categorias as $cat): ?>
                <a href="?categoria=<?= $cat['idcategoria'] ?>"
                   class="tpv-categoria-btn d-flex flex-column justify-content-center align-items-center">
                    <span class="categoria-icon mb-1"><?= substr($cat['nombre'], 0, 1) ?></span>
                    <span class="categoria-nombre small text-center"><?= htmlspecialchars($cat['nombre']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- PRODUCTOS (CON SCROLL) -->
        <div class="tpv-productos-container flex-grow-1 overflow-auto">
            <div class="tpv-productos-grid">
                <?php foreach ($productos as $prod): ?>
                    <form action="../controlador/ticket_procesar.php" method="POST" 
                        class="d-flex">
                        <input type="hidden" name="idproducto" value="<?= $prod['idproducto'] ?>">
                        <input type="hidden" name="categoria" value="<?= $idCategoria ?>">
                        <button type="submit" class="btn tpv-producto-btn w-100">
                            <span class="producto-nombre fw-bold"><?= htmlspecialchars($prod['nombre']) ?></span>
                            <span class="producto-precio text-primary fw-bold mt-1">
                                <?= number_format($prod['precio'], 2) ?> €
                            </span>
                        </button>
                    </form>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

    <!-- ==================================================
         BARRA INFERIOR
         ================================================== -->
    <div class="col-12">
        <div class="panel tpv-panel">
            <div class="row g-2">
                <div class="col">
                    <a href="detalle_ticket.php?id=<?= $_SESSION['ticket_id'] ?>" 
                    target="_blank" 
                    class="btn btn-secondary w-100">
                    Pre-Ticket
                    </a>
                </div>

                <div class="col">
                    <form action="../controlador/ticket_procesar.php" method="POST">
                        <input type="hidden" name="accion" value="cobrar">
                        <input type="hidden" name="idticket" value="<?= $_SESSION['ticket_id'] ?>">
                        <button type="submit" class="btn btn-warning w-100 fw-bold">Cobrar</button>
                    </form>
                </div>

                <div class="col"><button class="btn btn-secondary w-100">Abrir Cajón</button></div>

                <div class="col">
                    <a href="?salir=1" class="btn btn-dark w-100">Mesas</a>
                </div>

                <div class="col"><button class="btn btn-dark w-100">Clientes</button></div>
                <div class="col"><button class="btn btn-dark w-100">Admin</button></div>
            </div>
        </div>
    </div>

</div>
</div>

</body>
</html>
