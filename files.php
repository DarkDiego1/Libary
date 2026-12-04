<?php
    session_start();
    require_once __DIR__ . "/conection.php";

    if(!isset($_SESSION["id"])){
        header("Location: login.php");
        exit();
    }

    $con = conection();

    $sql = "SELECT a.ID, a.Nombre, a.fecha, u.Nombre AS autor FROM archivos a INNER JOIN users u ON a.user_id = u.ID ORDER BY a.ID DESC";
    $result = $con->query($sql);

    $files = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $files[] = $row;
        }
    }
    $totalFiles = count($files);

    define('APP_UI', true);
    require_once __DIR__ . "/includes/theme.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php ui_head("Archivos"); ?>
</head>
<body class="page-wide">
    <?php ui_backdrop(); ?>

    <main class="box wide">
        <?php ui_header("Archivos", "Documentos PDF almacenados."); ?>

        <?php if(isset($_GET["ok"])): ?>
            <div class="ok" role="status">Archivo subido correctamente</div>
        <?php endif; ?>

        <div class="files-content">
            <?php if($totalFiles === 0): ?>
                <div class="empty-state">
                    <p>Todavía no hay archivos.</p>
                    <a class="btn btn-sm" href="upload.php">Subir archivo PDF</a>
                </div>
            <?php else: ?>
                <div class="toolbar" style="margin-bottom: 14px;">
                    <div class="search-box">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input type="search" id="archive-search" placeholder="Buscar archivo o autor" aria-label="Buscar archivos">
                    </div>

                    <div class="toolbar-right">
                        <span class="count-tag" id="archive-count">
                            <?= $totalFiles === 1 ? "1 archivo" : $totalFiles . " archivos" ?>
                        </span>

                        <div class="view-toggle" role="group" aria-label="Modo de vista">
                            <button type="button" class="view-btn is-active" data-view="list" aria-pressed="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="8" y1="6" x2="21" y2="6"/>
                                    <line x1="8" y1="12" x2="21" y2="12"/>
                                    <line x1="8" y1="18" x2="21" y2="18"/>
                                    <line x1="3" y1="6" x2="3.01" y2="6"/>
                                    <line x1="3" y1="12" x2="3.01" y2="12"/>
                                    <line x1="3" y1="18" x2="3.01" y2="18"/>
                                </svg>
                                Lista
                            </button>
                            <button type="button" class="view-btn" data-view="grid" aria-pressed="false">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="3" width="7" height="7"/>
                                    <rect x="14" y="3" width="7" height="7"/>
                                    <rect x="14" y="14" width="7" height="7"/>
                                    <rect x="3" y="14" width="7" height="7"/>
                                </svg>
                                Cuadros
                            </button>
                        </div>

                        <a class="btn btn-sm" href="upload.php">Subir PDF</a>
                    </div>
                </div>

                <!-- Vista de lista -->
                <div class="table-wrap" id="view-list">
                    <table>
                        <thead>
                            <tr>
                                <th>Archivo</th>
                                <th>Subido por</th>
                                <th>Fecha</th>
                                <th style="text-align:right;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($files as $row):
                                $searchKey = strtolower($row["Nombre"] . " " . $row["autor"]);
                            ?>
                                <tr data-search="<?= htmlspecialchars($searchKey, ENT_QUOTES, 'UTF-8') ?>">
                                    <td class="file-name"><?= htmlspecialchars($row["Nombre"]) ?></td>
                                    <td><?= htmlspecialchars($row["autor"]) ?></td>
                                    <td class="date-cell"><?= date("d/m/Y H:i", strtotime($row["fecha"])) ?></td>
                                    <td class="action-cell">
                                        <a class="btn btn-secondary btn-sm" href="download.php?id=<?= (int) $row["ID"] ?>">Descargar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Vista de cuadros -->
                <div class="files-grid is-hidden" id="view-grid">
                    <?php foreach($files as $row):
                        $searchKey = strtolower($row["Nombre"] . " " . $row["autor"]);
                    ?>
                        <article class="file-card" data-search="<?= htmlspecialchars($searchKey, ENT_QUOTES, 'UTF-8') ?>">
                            <div class="file-card-top">
                                <span class="pdf-badge" aria-hidden="true">PDF</span>
                                <div class="file-card-info">
                                    <div class="file-card-title"><?= htmlspecialchars($row["Nombre"]) ?></div>
                                    <div class="file-card-meta">
                                        <span><?= htmlspecialchars($row["autor"]) ?></span>
                                        <span><?= date("d/m/Y H:i", strtotime($row["fecha"])) ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="file-card-footer">
                                <a class="btn btn-secondary btn-sm" href="download.php?id=<?= (int) $row["ID"] ?>">Descargar</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="no-match-box is-hidden" id="archive-no-match">
                    Sin coincidencias.
                </div>
            <?php endif; ?>
        </div>

        <div class="footer-row footer-between">
            <a class="btn btn-ink btn-sm" href="index.php">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
                Regresar
            </a>
            <a class="btn btn-crimson btn-sm" href="logout.php">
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
