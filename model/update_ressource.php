<?php
    include 'function.php';
    if (!empty($_POST['nom']) && !empty($_POST['unite']) && !empty($_POST['duration'])  && !empty($_POST['periode']) && !empty($_POST['prix_unitaire']) && !empty($_POST['quantite']) && isset($_POST['id_ressource'])) {
        $nom = $_POST['nom'];
        $unite = $_POST['unite'];
        $duration = $_POST['duration'];
        $periode = $_POST['periode'];
        $prix_unitaire = $_POST['prix_unitaire'];
        $quantite = $_POST['quantite'];
        $id_ressource = $_POST['id_ressource'];

        $stmt = $conn->prepare("UPDATE ressource SET nom_ressource = ?, unite = ?, duration = ?, periode = ?, prix_unitaire = ?, quantite = ? WHERE id_ressource = ?");
         $res = $stmt->execute([$nom, $unite, $duration, $periode, $prix_unitaire, $quantite, $id_ressource]);
        $success = "Ressource modifier avec success !";
        header("Location: ../views/ressource.php?success=$success");
        exit;

    } elseif (empty($_POST['duration']) && empty($_POST['periode']) && isset($_POST['id_ressource'])) {
        $nom = $_POST['nom'];
        $unite = $_POST['unite'];
        $duration = 0;
        $periode = '...';
        $prix_unitaire = $_POST['prix_unitaire'];
        $quantite = $_POST['quantite'];
        $id_ressource = $_POST['id_ressource'];

        $stmt = $conn->prepare("UPDATE ressource SET nom_ressource = ?, unite = ?, duration = ?, periode = ?, prix_unitaire = ?, quantite = ? WHERE id_ressource = ?");
         $res = $stmt->execute([$nom, $unite, $duration, $periode, $prix_unitaire, $quantite, $id_ressource]);
        $success = "Ressource modifier avec success !";
        header("Location: ../views/ressource.php?success=$success");
        exit;
    } else {
        $err = "Impossible d'enregistrer !";
        header("Location: ../views/ressource.php?error=$err");
        exit;
    }
?>