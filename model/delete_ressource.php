<?php
    include 'function.php';
    if ($_GET['ressource_id'] != 0) {
        $ressource_id = $_GET['ressource_id'];
        $sus = DeleteRessourceById($conn, $ressource_id);
        if ($sus) {
            $success = "Le ressource est supprimer avec success !";
            header("Location: ../views/ressource.php?success=$success");
            exit;
        }
    } else {
        $err = "Le ressource n'existe pas !";
        header("Location: ../views/ressource.php?error=$err");
        exit;
    }

?>