<?php
    include 'function.php';
    if (!empty($_POST['nom']) && !empty($_POST['description']) && isset($_POST['id'])) {
        $nom = $_POST['nom'];
        $description = $_POST['description'];
        $id = $_POST['id'];
            
        $stmt = $conn->prepare("UPDATE categorie SET nom_categorie = ?, description = ? WHERE id_categorie = ?");
        $res = $stmt->execute([$nom, $description, $id]);
        $success = "Categorie mis a jour avec success !";
        header("Location: ../views/categorie.php?success=$success");
        exit;

    } elseif (empty($_POST['descriptiion']) && !empty($_POST['id'])) {
        $nom = $_POST['nom'];
        $description = "...";
        $id = $_POST['id'];
            
        $stmt = $conn->prepare("UPDATE categorie SET nom_categorie = ?, description = ? WHERE id_categorie = ?");
        $res = $stmt->execute([$nom, $description, $id]);
        $success = "Categorie mis a jour avec success !";
        header("Location: ../views/categorie.php?success=$success");
        exit;
    } else {
        $err = "Impossible de modifier !";
        header("Location: ../views/categorie.php?error=$err");
        exit;
    }
?>