<?php
    session_start();
    if(isset($_SESSION["id"])){
        header("Location: index.php");
        exit();
    }

    define('APP_UI', true);
    require_once __DIR__ . "/includes/theme.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php ui_head("Iniciar sesión"); ?>
</head>
<body>
    <?php ui_backdrop(); ?>

    <form class="box" action="login_process.php" method="POST">
        <?php ui_header("Iniciar sesión", "Ingresa con tu correo y contraseña."); ?>

        <?php if(isset($_GET["error"])): ?>
            <div class="err" role="alert">Correo o contraseña incorrectos</div>
        <?php endif; ?>

        <div class="field">
            <label for="email">Correo</label>
            <input type="email" id="email" name="email" autocomplete="email" required>
        </div>

        <div class="field">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>

        <button type="submit">Entrar</button>

        <div class="footer-row">
            <p>¿No tienes cuenta? <a href="register.php">Regístrate</a></p>
            <p><a href="files.php">Ver archivos sin iniciar sesión</a></p>
        </div>
    </form>

    <?php ui_scripts(); ?>
</body>
</html>
