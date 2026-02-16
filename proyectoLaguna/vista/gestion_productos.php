<?php
session_start();
if ($_SESSION['descperfil'] !== 'Encargado general') { header('Location: index.php'); exit; }

require_once __DIR__ . '/../modelo/PdoConexion.php';
$pdo = (new PdoConexion())->getConexion();

// --- LÓGICA DE EDICIÓN ---
$productoAEditar = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE idproducto = ?");
    $stmt->execute([$_GET['editar']]);
    $productoAEditar = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Obtener datos para la vista
$productos = $pdo->query("SELECT p.*, c.nombre as cat_nombre FROM productos p JOIN categorias c ON p.idcategoria = c.idcategoria ORDER BY c.nombre, p.nombre")->fetchAll();
$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LAGUNA - Gestión de Productos</title>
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
        <h4 class="mb-0 text-white fw-bold">Gestión de Productos</h4>
    </div>

    <div class="flex-fill text-end" style="flex-basis: 0;">
        <a href="index.php" class="btn btn-sm btn-outline-light">Volver al TPV</a>
    </div>
</div>
    <div class="container-fluid p-3">

    <div class="panel2 mb-4">
        <h5 class="text-warning mb-3">
            <?= $productoAEditar ? '📝 Editando: ' . htmlspecialchars($productoAEditar['nombre']) : 'Añadir Nuevo Producto' ?>
        </h5>
        
        <form action="../controlador/producto_procesar.php" method="POST" class="row g-3">
            <input type="hidden" name="accion" value="guardar">
            
            <?php if ($productoAEditar): ?>
                <input type="hidden" name="idproducto" value="<?= $productoAEditar['idproducto'] ?>">
            <?php endif; ?>

            <div class="col-md-4">
                <label class="text-white">Nombre del Producto</label>
                <input type="text" name="nombre" 
                       value="<?= $productoAEditar['nombre'] ?? '' ?>" required>
            </div>
            
            <div class="col-md-2">
                <label class="text-white">Precio (€)</label>
                <input type="text" name="precio" 
                       value="<?= $productoAEditar['precio'] ?? '' ?>" required>
            </div>
            
            <div class="col-md-3">
                <label class="text-white">Categoría</label>
                <select name="idcategoria" class="form-select" style="padding: 0.75rem; border-radius: 6px;" required>
                    <option value="">Seleccione...</option>
                    <?php foreach($categorias as $cat): ?>
                        <option value="<?= $cat['idcategoria'] ?>" 
                            <?= (isset($productoAEditar) && $productoAEditar['idcategoria'] == $cat['idcategoria']) ? 'selected' : '' ?>>
                            <?= $cat['nombre'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" style="background-color: #e9a20a; color: #333;">
                    <?= $productoAEditar ? 'Actualizar' : 'Guardar' ?>
                </button>
                <?php if ($productoAEditar): ?>
                    <a href="gestion_productos.php" class="btn btn-light d-flex align-items-center justify-content-center" style="width: 100%; height: 48px; border-radius: 6px; text-decoration: none;">
                        Cancelar
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="panel2">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead style="border-bottom: 2px solid #4c5f79;">
                <tr>
                    <th class="bg-transparent text-warning">Categoría</th>
                    <th class="bg-transparent text-warning">Producto</th>
                    <th class="bg-transparent text-warning text-end">Precio</th>
                    <th class="bg-transparent text-warning text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $p): ?>
                <tr>
                    <td class="bg-transparent text-white border-secondary">
                        <small class="text-info"><?= strtoupper($p['cat_nombre']) ?></small>
                    </td>
                    <td class="bg-transparent text-white border-secondary">
                        <?= htmlspecialchars($p['nombre']) ?>
                    </td>
                    <td class="bg-transparent text-white border-secondary text-end">
                        <?= number_format($p['precio'], 2) ?> €
                    </td>
                    <td class="bg-transparent border-secondary text-center">
                        <a href="?editar=<?= $p['idproducto'] ?>" class="btn btn-sm btn-info text-dark me-2">
                            Editar
                        </a>
                        <a href="../controlador/producto_procesar.php?eliminar=<?= $p['idproducto'] ?>" 
                           class="btn btn-sm btn-danger">
                            Eliminar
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