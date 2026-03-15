<?php
    include 'function.php';
    if ($_GET['categorie_id'] != 0) {
        $categorie_id = $_GET['categorie_id'];
        $sus = DeleteCategoryById($conn, $categorie_id);
        if ($sus) {
            $success = "Le categorie est supprimer avec success !";
            header("Location: ../views/categorie.php?success=$success");
            exit;
        }
    } else {
        $err = "Le categorie n'existe pas !";
        header("Location: ../views/categorie.php?error=$err");
        exit;
    }

?>