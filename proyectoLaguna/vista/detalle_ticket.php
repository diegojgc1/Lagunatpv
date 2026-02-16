<?php
session_start();

// Carga de la librería Dompdf
require_once __DIR__ . '/../recursos/dompdf/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Conexión y Datos
require_once __DIR__ . '/../modelo/PdoConexion.php';
$pdo = (new PdoConexion())->getConexion();

if (!isset($_GET['id'])) {
    exit("ID de ticket no proporcionado.");
}

$idTicket = (int)$_GET['id'];

// 1. Obtener datos del ticket
$stmtTicket = $pdo->prepare("
    SELECT t.*, m.numero AS num_mesa 
    FROM tickets t 
    JOIN mesas m ON t.idmesa = m.idmesa 
    WHERE t.idticket = ?
");
$stmtTicket->execute([$idTicket]);
$infoTicket = $stmtTicket->fetch(PDO::FETCH_ASSOC);

if (!$infoTicket) exit("Ticket no encontrado.");

// 2. Obtener líneas
$stmtLineas = $pdo->prepare("
    SELECT l.*, p.nombre AS nombre_prod
    FROM lineas_ticket l
    JOIN productos p ON l.idproducto = p.idproducto
    WHERE l.idticket = ?
");
$stmtLineas->execute([$idTicket]);
$lineas = $stmtLineas->fetchAll(PDO::FETCH_ASSOC);

$totalAcumulado = 0;

// 1. Convertir imagen a Base64 porque si ponga la ruta normal dentro de la imagen en el pdf no sale
$path = __DIR__ . '/../recursos/logolaguna2.jpg'; 
$type = pathinfo($path, PATHINFO_EXTENSION);
$data = file_get_contents($path);
$base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);

// --- INICIO DEL DISEÑO PDF ---
ob_start(); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 8px; color: #333; }
        .ticket-header { text-align: center; margin-bottom: 20px; border-bottom: 1px solid #000; padding-bottom: 10px; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .products-table { width: 100%; border-collapse: collapse; }
        .products-table th { border-bottom: 2px solid #444; padding: 8px; text-align: left; background-color: #eee; }
        .products-table td { padding: 8px; border-bottom: 1px solid #ddd; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-box { margin-top: 20px; text-align: right; font-size: 16px; font-weight: bold; }
        .footer { margin-top: 30px; text-align: center; font-style: italic; font-size: 10px; }
    </style>
</head>
<body>
    

    <div class="ticket-header">        
        <img src="<?= $base64 ?>" style="width:100px; height:auto; display:block; margin:5px auto;">
        <h2>RESTAURANTE - TICKET #<?= $idTicket ?></h2>
        <p>Fecha: <?= date("d/m/Y H:i", strtotime($infoTicket['creado_en'])) ?></p>
    </div>

    <table class="info-table">
        <tr>
            <td><strong>Mesa:</strong> <?= $infoTicket['num_mesa'] ?></td>
            <td class="text-right"><strong>Atendido por:</strong> <?= htmlspecialchars($infoTicket['usuario']) ?></td>
        </tr>
    </table>

    <table class="products-table">
        <thead>
            <tr>
                <th>Producto</th>
                <th class="text-center">Cant.</th>
                <th class="text-right">Precio</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lineas as $l): 
                $subtotal = $l['cantidad'] * $l['precio'];
                $totalAcumulado += $subtotal;
            ?>
            <tr>
                <td><?= htmlspecialchars($l['nombre_prod']) ?></td>
                <td class="text-center"><?= $l['cantidad'] ?></td>
                <td class="text-right"><?= number_format($l['precio'], 2) ?> €</td>
                <td class="text-right"><?= number_format($subtotal, 2) ?> €</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="total-box">
        TOTAL A PAGAR: <?= number_format($totalAcumulado, 2) ?> €
    </div>

    <div class="footer">
        Gracias por su visita
    </div>

</body>
</html>
<?php
$html = ob_get_clean();

// Configuración de Dompdf
$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('isHtml5ParserEnabled', true);
$dompdf = new Dompdf($options);

$dompdf->loadHtml($html);

// Formato para ticket de 80mm)
$dompdf->setPaper([0, 0, 226.77, 500], 'portrait');

$dompdf->render();

// "Attachment" => false hace que se abra en el navegador en lugar de descargarse
$dompdf->stream("Ticket_".$idTicket.".pdf", ["Attachment" => false]);
?>