<?php

//CAMBIO APLICADO EN WINDOWS 11 PARRA PROBAR GIT

//Credenciales para administrador: usuario: julen password: admin
//credenciales para camarero: usuario: pedro password: cein
session_start();
// Si ya está logueado, redirige al área de gestion
if (isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit();
}

$mensaje = $_SESSION['mensaje'] ?? '';
$tipo_error = $_SESSION['tipo_error'] ?? '';
$usuario_temp = $_SESSION['usuario_temp'] ?? '';

// Limpiar mensajes después de mostrarlos
unset($_SESSION['mensaje']);
unset($_SESSION['tipo_error']);
// No limpiamos usuario_temp para que se mantenga en el campo

// Si viene de logout
$logout_msg = '';
if (isset($_GET['logout']) && $_GET['logout'] == '1') {
    $logout_msg = '<div class="alert alert-info">Sesión cerrada correctamente</div>';
    // Limpiar también usuario_temp al cerrar sesión
    unset($_SESSION['usuario_temp']);
}

// Determinar clase CSS según tipo de error
$clase_alerta = 'alert-error'; // Por defecto
if ($tipo_error === 'logout_exitoso') {
    $clase_alerta = 'alert-info';
}

// Determinar estilos de campos según tipo de error
$usuario_class = '';
$password_class = '';
$usuario_focus = false;
$password_focus = false;

switch($tipo_error) {
    case 'usuario_vacio':
    case 'usuario_no_existe':
        $usuario_class = 'error';
        $usuario_focus = true;
        break;
    case 'password_vacio':
    case 'password_incorrecta':
        $password_class = 'error';
        $password_focus = true;
        break;
    case 'ambos_vacios':
        $usuario_class = 'error';
        $password_class = 'error';
        $usuario_focus = true;
        break;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema</title>
    <link rel="stylesheet" href="../recursos/style.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="logo-container">
            <img src="../recursos/logolaguna2.jpg" class="tpv-logo2">
        </div>
        
        <?php if (!empty($logout_msg)): ?>
            <?= $logout_msg ?>
        <?php endif; ?>
        
        <?php if (!empty($mensaje)): ?>
            <div class="alert <?= $clase_alerta ?>">
                <div class="icono-alerta">
                    <?php if ($clase_alerta === 'alert-error'): ?>
                        ⚠️
                    <?php elseif ($clase_alerta === 'alert-info'): ?>
                        ℹ️
                    <?php endif; ?>
                </div>
                <div class="contenido-alerta">
                    <strong><?= htmlspecialchars($mensaje) ?></strong>
                    
                    <?php if ($tipo_error === 'usuario_no_existe'): ?>
                        <div class="ayuda-texto">
                            Verifique el nombre de usuario o 
                            <a href="#" class="link-ayuda">solicite acceso</a>
                        </div>
                    <?php elseif ($tipo_error === 'password_incorrecta'): ?>
                        <div class="ayuda-texto">
                            ¿Olvidó su contraseña? 
                            <a href="recuperar_password.php" class="link-ayuda">Recuperar contraseña</a>
                        </div>
                    <?php elseif ($tipo_error === 'ambos_vacios'): ?>
                        <div class="ayuda-texto">
                            Complete ambos campos para continuar
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <form action="../controlador/login_procesar.php" method="POST" id="loginForm">
            <div class="form-group">
                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" name="usuario"  
                       value="<?= htmlspecialchars($usuario_temp) ?>"
                       placeholder="Ingrese su usuario"
                       class="<?= $usuario_class ?>"
                       <?php if ($usuario_focus): ?>autofocus<?php endif; ?>>
                <?php if ($tipo_error === 'usuario_vacio'): ?>
                    <div class="ayuda-texto" style="color: #dc3545;">
                        Este campo es obligatorio
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" 
                       placeholder="Ingrese su contraseña"
                       class="<?= $password_class ?>"
                       <?php if ($password_focus): ?>autofocus<?php endif; ?>>
                <?php if ($tipo_error === 'password_vacio'): ?>
                    <div class="ayuda-texto" style="color: #dc3545;">
                        Este campo es obligatorio
                    </div>
                <?php endif; ?>
            </div>
            
            <button type="submit">Acceder al Sistema</button>
        </form>
        
        <div style="margin-top: 1rem; text-align: center; font-size: 0.9rem;">
            <p>¿Problemas para acceder? 
                <a href="contacto_soporte.php" class="link-ayuda">Contactar soporte Tecnico</a>
            </p>
        </div>
    </div>
</body>
</html>