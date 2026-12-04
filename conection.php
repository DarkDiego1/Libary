<?php
    $dbHost = "localhost";
    $dbUser = "root";
    $dbPass = "Darklink1!";
    $dbName = "pdfs";

    function conection(){
        global $dbHost, $dbUser, $dbPass, $dbName;

        mysqli_report(MYSQLI_REPORT_OFF);
        $connect = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

        if($connect->connect_error){
            http_response_code(500);
            die("Error de conexión con la base de datos.");
        }

        $connect->set_charset("utf8mb4");
        return $connect;
    }
?>
