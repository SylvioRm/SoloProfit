<?php
    include 'function.php';
    if ($_GET['client_id'] != 0) {
        $client_id = $_GET['client_id'];
        $sus = DeleteClientById($conn, $client_id);
        if ($sus) {
            $success = "Le client est supprimer avec success !";
            header("Location: ../views/client.php?success=$success");
            exit;
        }
    } else {
        $err = "Le client n'existe pas !";
        header("Location: ../views/client.php?error=$err");
        exit;
    }

?>