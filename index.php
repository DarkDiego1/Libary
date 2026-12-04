<?php
    session_start();
    if(!isset($_SESSION["id"])){
        header("Location: login.php");
        exit();
    }

    define('APP_UI', true);
    require_once __DIR__ . "/includes/theme.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php ui_head("Inicio"); ?>
</head>
<body>
    <?php ui_backdrop(); ?>

    <main class="box">
        <?php ui_header("Hola, " . $_SESSION["name"], "Gestiona tus documentos PDF."); ?>

        <div class="menu-list">
            <a class="menu-item" href="upload.php">
                <span class="menu-label">
                    <span class="menu-title">Subir archivo PDF</span>
                    <span class="menu-desc">Agregar un nuevo documento</span>
                </span>
                <svg class="menu-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </a>

            <a class="menu-item" href="files.php">
                <span class="menu-label">
                    <span class="menu-title">Ver archivos</span>
                    <span class="menu-desc">Consultar y descargar documentos</span>
                </span>
                <svg class="menu-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </a>
        </div>

        <div class="footer-row">
            <a class="btn btn-crimson" href="logout.php">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Cerrar sesión
            </a>
        </div>
    </main>

    <?php ui_scripts(); ?>
</body>
</html>
