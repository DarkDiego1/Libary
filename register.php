<?php
    session_start();
    if(isset($_SESSION["id"])){
        header("Location: index.php");
        exit();
    }

    $errs = [
        "empty" => "Llena todos los campos",
        "match" => "Las contraseñas no coinciden",
        "email" => "Ese correo ya está registrado",
        "db" => "No se pudo registrar"
    ];
    $msg = $errs[$_GET["error"] ?? ''] ?? '';

    define('APP_UI', true);
    require_once __DIR__ . "/includes/theme.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php ui_head("Crear cuenta"); ?>
</head>
<body>
    <?php ui_backdrop(); ?>

    <form class="box" action="register_process.php" method="POST">
        <?php ui_header("Crear cuenta", "Completa tus datos para registrarte."); ?>

        <?php if($msg != ""): ?>
            <div class="err" role="alert"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <div class="field">
            <label for="nom">Nombre completo</label>
            <input type="text" id="nom" name="nom" maxlength="100" autocomplete="name" required>
        </div>

        <div class="field-row">
            <div class="field">
                <label for="tel">Teléfono</label>
                <input type="tel" id="tel" name="tel" maxlength="20" autocomplete="tel" required>
            </div>

            <div class="field">
                <label for="email">Correo</label>
                <input type="email" id="email" name="email" maxlength="120" autocomplete="email" required>
            </div>
        </div>

        <div class="field-row">
            <div class="field">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" minlength="6" autocomplete="new-password" required>
            </div>

            <div class="field">
                <label for="password2">Confirmar contraseña</label>
                <input type="password" id="password2" name="password2" minlength="6" autocomplete="new-password" required>
            </div>
        </div>

        <button type="submit">Crear cuenta</button>

        <div class="footer-row">
            <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
            <p><a href="files.php">Ver archivos sin iniciar sesión</a></p>
        </div>
    </form>

    <?php ui_scripts(); ?>
</body>
</html>
