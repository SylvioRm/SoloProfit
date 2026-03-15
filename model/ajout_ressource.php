<?php
    include 'function.php';
    if (!empty($_POST['nom']) && !empty($_POST['unite']) && !empty($_POST['duration'])  && !empty($_POST['periode']) && !empty($_POST['prix_unitaire']) && !empty($_POST['quantite'])) {
        $nom = $_POST['nom'];
        $unite = $_POST['unite'];
        $duration = $_POST['duration'];
        $periode = $_POST['periode'];
        $prix_unitaire = $_POST['prix_unitaire'];
        $quantite = $_POST['quantite'];

        $stmt = $conn->prepare("INSERT INTO ressource(nom_ressource, unite, duration, periode, prix_unitaire, quantite) VALUES (?, ?, ?, ?, ?, ?)");
         $res = $stmt->execute([$nom, $unite, $duration, $periode, $prix_unitaire, $quantite]);
        $success = "Ressource ajoute avec success !";
        header("Location: ../views/ressource.php?success=$success");
        exit;

    } elseif (empty($_POST['duration']) && empty($_POST['periode'])) {
        $nom = $_POST['nom'];
        $unite = $_POST['unite'];
        $duration = 0;
        $periode = '...';
        $prix_unitaire = $_POST['prix_unitaire'];
        $quantite = $_POST['quantite'];
       
        $stmt = $conn->prepare("INSERT INTO ressource(nom_ressource, unite, duration, periode, prix_unitaire, quantite) VALUES (?, ?, ?, ?, ?, ?)");
         $res = $stmt->execute([$nom, $unite, $duration, $periode, $prix_unitaire, $quantite]);
        $success = "Ressource ajoute avec success !";
        header("Location: ../views/ressource.php?success=$success");
        exit;
    } else {
        $err = "Impossible d'enregistrer !";
        header("Location: ../views/ressource.php?error=$err");
        exit;
    }
?>