<?php
    session_start();
    require_once __DIR__ . "/conection.php";

    if(!isset($_SESSION["id"])){
        header("Location: login.php");
        exit();
    }

    function fail($e){
        header("Location: upload.php?error=" . $e);
        exit();
    }

    if(empty($_FILES) && ($_SERVER["CONTENT_LENGTH"] ?? 0) > 0){
        fail("size");
    }

    $file = $_FILES["pdf"] ?? null;

    if(!$file || $file["error"] == UPLOAD_ERR_NO_FILE){
        fail("empty");
    }

    if($file["error"] == UPLOAD_ERR_INI_SIZE || $file["size"] > 10 * 1024 * 1024){
        fail("size");
    }

    if($file["error"] != UPLOAD_ERR_OK){
        fail("save");
    }

    $name = basename($file["name"]);
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    if($ext != "pdf" || mime_content_type($file["tmp_name"]) != "application/pdf"){
        fail("type");
    }

    $path = bin2hex(random_bytes(16)) . ".pdf";
    $dest = __DIR__ . "/uploads/" . $path;

    if(!move_uploaded_file($file["tmp_name"], $dest)){
        fail("save");
    }

    $con = conection();
    $uid = $_SESSION["id"];

    $sql = "INSERT INTO archivos (user_id, Nombre, Ruta) VALUES (?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("iss", $uid, $name, $path);

    if(!$stmt->execute()){
        unlink($dest);
        fail("save");
    }

    header("Location: files.php?ok=1");
    exit();
?>
