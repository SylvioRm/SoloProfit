<?php
    include 'function.php';
    if (!empty($_POST['nom']) && !empty($_POST['description'])) {
        $nom = $_POST['nom'];
        $description = $_POST['description'];

        $stmt = $conn->prepare("INSERT INTO categorie(nom_categorie, description) VALUES (?, ?)");
         $res = $stmt->execute([$nom, $description]);
        $success = "Categories ajoute avec success !";
        header("Location: ../views/categorie.php?success=$success");
        exit;

    } elseif(empty($_POST['description'])){
        $nom = $_POST['nom'];
        $description = "...";

        $stmt = $conn->prepare("INSERT INTO categorie(nom_categorie, description) VALUES (?, ?)");
         $res = $stmt->execute([$nom, $description]);
        $success = "Categories ajoute avec success !";
        header("Location: ../views/categorie.php?success=$success");
        exit;
    } else {
        $err = "Impossible d'enregistrer !";
        header("Location: ../views/categorie.php?error=$err");
        exit;
    }
?>