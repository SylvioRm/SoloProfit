<?php
    $username = 'root';
    $pass = '';
    $servername = 'localhost';
    $db_name = 'gestion_profit';

    try {
        $conn = new PDO("mysql:host=$servername; dbname=$db_name", $username, $pass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOEXCEPTION $e) {
        echo 'connection failed'.$e->getMessage();
    }

?>