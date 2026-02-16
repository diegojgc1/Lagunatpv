<?php
session_start();
if ($_SESSION['descperfil'] !== 'Encargado general') { header('Location: index.php'); exit; }

require_once __DIR__ . '/../modelo/PdoConexion.php';
$pdo = (new PdoConexion())->getConexion();

// Lógica para cargar datos si vamos a editar
$userAEditar = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE nombcusuapp = ?");
    $stmt->execute([$_GET['editar']]);
    $userAEditar = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Obtener usuarios usando la tabla ROLES
$usuarios = $pdo->query("
    SELECT u.nombcusuapp, u.idperfil, r.descperfil 
    FROM usuarios u 
    JOIN roles r ON u.idperfil = r.idperfil
")->fetchAll(PDO::FETCH_ASSOC);

// Obtener todos los roles para el select
$roles = $pdo->query("SELECT * FROM roles")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LAGUNA - Gestión de Usuarios</title>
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
        <h4 class="mb-0 text-white fw-bold">Gestión de Usuarios</h4>
    </div>

    <div class="flex-fill text-end" style="flex-basis: 0;">
        <a href="index.php" class="btn btn-sm btn-outline-light">Volver al TPV</a>
    </div>
</div>

    <div class="panel2 mb-4">
        <h5 class="text-warning mb-3"><?= $userAEditar ? 'Modificar Usuario' : 'Crear Nuevo Usuario' ?></h5>
        <form action="../controlador/usuario_procesar.php" method="POST" class="row g-3">
            <input type="hidden" name="accion" value="guardar">
            <?php if ($userAEditar): ?>
                <input type="hidden" name="usuario_original" value="<?= $userAEditar['nombcusuapp'] ?>">
            <?php endif; ?>

            <div class="col-md-3">
                <label class="text-white">Nombre de Usuario (Login)</label>
                <input type="text" name="nombcusuapp" value="<?= $userAEditar['nombcusuapp'] ?? '' ?>" required>
            </div>
            
            <div class="col-md-3">
                <label class="text-white">Contraseña <?= $userAEditar ? '(vacío = no cambiar)' : '' ?></label>
                <input type="password" name="passusuapp" <?= $userAEditar ? '' : 'required' ?>>
            </div>

            <div class="col-md-3">
                <label class="text-white">Rol del Usuario</label>
                <select name="idperfil" class="form-select" style="padding: 0.75rem;">
                    <?php foreach($roles as $rol): ?>
                        <option value="<?= $rol['idperfil'] ?>" <?= (isset($userAEditar) && $userAEditar['idperfil'] == $rol['idperfil']) ? 'selected' : '' ?>>
                            <?= $rol['descperfil'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" style="background-color: #268b40;">
                    <?= $userAEditar ? 'Actualizar' : 'Registrar' ?>
                </button>
                <?php if ($userAEditar): ?>
                    <a href="gestion_usuarios.php" class="btn btn-light d-flex align-items-center justify-content-center" style="width:100%; height:48px; text-decoration:none; border-radius:6px;">Cancelar</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="panel2">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="bg-transparent text-warning">Nombre de Usuario</th>
                    <th class="bg-transparent text-warning">Rol / Perfil</th>
                    <th class="bg-transparent text-warning text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td class="bg-transparent text-white border-secondary"><?= htmlspecialchars($u['nombcusuapp']) ?></td>
                    <td class="bg-transparent text-white border-secondary">
                        <span class="badge bg-dark"><?= $u['descperfil'] ?></span>
                    </td>
                    <td class="bg-transparent border-secondary text-center">
                    <a href="?editar=<?= $u['nombcusuapp'] ?>" 
                    class="btn btn-sm me-2" 
                    style="background-color: #268b40; color: #ffffff; border: none; font-weight: 500;">
                    Editar
                    </a>
                    
                    <a href="../controlador/usuario_procesar.php?eliminar=<?= $u['nombcusuapp'] ?>" 
                    class="btn btn-sm" 
                    style="background-color: #e6473f; color: #ffffff; border: none; font-weight: 500;">
                    Eliminar
                    </a>
                </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>