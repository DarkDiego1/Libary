<?php
    session_start();
    if(!isset($_SESSION["id"])){
        header("Location: login.php");
        exit();
    }

    $errs = [
        "empty" => "Selecciona un archivo",
        "type" => "Solo se permiten archivos PDF",
        "size" => "El archivo supera los 10 MB",
        "save" => "No se pudo guardar el archivo"
    ];
    $msg = $errs[$_GET["error"] ?? ''] ?? '';

    define('APP_UI', true);
    require_once __DIR__ . "/includes/theme.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php ui_head("Subir PDF"); ?>
</head>
<body>
    <?php ui_backdrop(); ?>

    <form class="box" action="upload_process.php" method="POST" enctype="multipart/form-data">
        <?php ui_header("Subir PDF", "Selecciona o arrastra un documento PDF."); ?>

        <?php if($msg != ""): ?>
            <div class="err" role="alert"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <div class="field">
            <label for="pdf">Archivo (máximo 10 MB)</label>
            <div class="dropzone" id="pdf-dropzone">
                <input type="file" id="pdf" name="pdf" accept=".pdf,application/pdf" required>
                <svg class="dropzone-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 16V4"/>
                    <path d="M7 9l5-5 5 5"/>
                    <path d="M4 20h16"/>
                </svg>
                <span class="dropzone-title" id="dropzone-title">Arrastra tu PDF aquí o haz clic</span>
                <span class="dropzone-meta" id="dropzone-meta">Formato PDF · Máximo 10 MB</span>
            </div>
        </div>

        <button type="submit">Subir</button>

        <div class="footer-row footer-split">
            <a class="btn btn-ink" href="index.php">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
                Regresar
            </a>
            <a class="btn btn-secondary" href="files.php">Ver archivos</a>
        </div>
    </form>

    <?php ui_scripts(); ?>
</body>
</html>
