<?php
    session_start();
    require_once __DIR__ . "/conection.php";
    $con = conection();

    $email = trim($_POST["email"] ?? '');
    $pass = $_POST["password"] ?? '';

    if(empty($email) || empty($pass)){
        header("Location: login.php?error=empty");
        exit();
    }

    $sql = "SELECT * FROM users WHERE Email = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($row = $result->fetch_assoc()){
        if(password_verify($pass, $row["password"])){
            $_SESSION["id"] = $row["ID"];
            $_SESSION["name"] = $row["Nombre"];
            header("Location: index.php");
            exit();
        }
    }

    header("Location: login.php?error=1");
    exit();
?>
