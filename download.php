<?php
    session_start();
    require_once __DIR__ . "/conection.php";

    if(!isset($_SESSION["id"])){
        header("Location: login.php");
        exit();
    }

    $con = conection();
    $id = (int) ($_GET["id"] ?? 0);

    $sql = "SELECT Nombre, Ruta FROM archivos WHERE ID = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    $path = $row ? __DIR__ . "/uploads/" . $row["Ruta"] : "";

    if(!$row || !is_file($path)){
        http_response_code(404);
        die("Archivo no encontrado.");
    }

    $name = str_replace(['"', "\r", "\n"], "", $row["Nombre"]);

    header("Content-Type: application/pdf");
    header('Content-Disposition: attachment; filename="' . $name . '"');
    header("Content-Length: " . filesize($path));
    readfile($path);
    exit();
?>
