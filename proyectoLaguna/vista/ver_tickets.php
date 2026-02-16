<?php
session_start();
if ($_SESSION['descperfil'] !== 'Encargado general') { header('Location: index.php'); exit; }

require_once __DIR__ . '/../modelo/PdoConexion.php';
$pdo = (new PdoConexion())->getConexion();

// Consulta para obtener tickets cerrados con su total calculado
$sql = "SELECT 
            t.idticket, 
            t.idmesa, 
            t.usuario, 
            t.creado_en, 
            m.numero AS num_mesa,
            SUM(l.cantidad * l.precio) AS total_ticket
        FROM tickets t
        JOIN mesas m ON t.idmesa = m.idmesa
        LEFT JOIN lineas_ticket l ON t.idticket = l.idticket
        WHERE t.estado = 'cerrado'
        GROUP BY t.idticket
        ORDER BY t.creado_en DESC";

$tickets = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Cálculo del total de caja del día
$totalCaja = 0;
foreach ($tickets as $t) { $totalCaja += $t['total_ticket']; }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LAGUNA - Historial de Tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../recursos/style.css">
</head>
<body class="body-navegar">

<div class="container-fluid p-3">
    <div class="panel2 mb-4 d-flex align-items-center justify-content-between p-2">
        
        <div class="flex-fill" style="flex-basis: 0;">
            <img src="../recursos/logolaguna2.jpg" class="tpv-logo2" style="height: 150px;">
        </div>

        <div class="flex-fill text-center">
            <h4 class="mb-0 text-white fw-bold">Historial de Tickets</h4>
        </div>

        <div class="flex-fill text-end" style="flex-basis: 0;">
            <span class="text-white me-3">Total en Caja: <strong><?= number_format($totalCaja, 2) ?> €</strong></span>
            <a href="index.php" class="btn btn-sm btn-outline-light">Volver al TPV</a>
        </div>

    </div>
</div>

    <div class="panel2">
        <h5 class="text-warning mb-4">Tickets Finalizados</h5>
        
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead style="border-bottom: 2px solid #4c5f79;">
                    <tr>
                        <th class="bg-transparent text-warning">ID</th>
                        <th class="bg-transparent text-warning">Fecha</th>
                        <th class="bg-transparent text-warning text-center">Mesa</th>
                        <th class="bg-transparent text-warning">Atendido por</th>
                        <th class="bg-transparent text-warning text-end">Importe Total</th>
                        <th class="bg-transparent text-warning text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tickets)): ?>
                        <tr>
                            <td colspan="6" class="text-center p-4 bg-transparent">No hay tickets cerrados registrados.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($tickets as $t): ?>
                    <tr>
                        <td class="bg-transparent text-white border-secondary"><?= $t['idticket'] ?></td>
                        <td class="bg-transparent text-white border-secondary">
                            <?= date("d/m/Y H:i", strtotime($t['creado_en'])) ?>
                        </td>
                        <td class="bg-transparent text-white border-secondary text-center">
                            <span class="badge bg-primary">Mesa <?= $t['num_mesa'] ?></span>
                        </td>
                        <td class="bg-transparent text-white border-secondary"><?= htmlspecialchars($t['usuario']) ?></td>
                        <td class="bg-transparent text-white border-secondary text-end fw-bold">
                            <?= number_format($t['total_ticket'], 2) ?> €
                        </td>
                        <td class="bg-transparent border-secondary text-center">
                            <a href="detalle_ticket.php?id=<?= $t['idticket'] ?>" class="btn btn-sm btn-outline-info" target="_blank" >
                                Ver Detalle
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>