<?php
    session_start();
    require_once __DIR__ . "/conection.php";
    $con = conection();

    $name = trim($_POST["nom"] ?? '');
    $tel = trim($_POST["tel"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $pass = $_POST["password"] ?? '';
    $pass2 = $_POST["password2"] ?? '';

    if(empty($name) || empty($tel) || empty($email) || empty($pass)){
        header("Location: register.php?error=empty");
        exit();
    }

    if($pass != $pass2){
        header("Location: register.php?error=match");
        exit();
    }

    $sql = "SELECT ID FROM users WHERE Email = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->fetch_assoc()){
        header("Location: register.php?error=email");
        exit();
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (Nombre, Telefono, Email, password) VALUES (?, ?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ssss", $name, $tel, $email, $hash);

    if($stmt->execute()){
        $_SESSION["id"] = $con->insert_id;
        $_SESSION["name"] = $name;
        header("Location: index.php");
        exit();
    }

    header("Location: register.php?error=db");
    exit();
?>
