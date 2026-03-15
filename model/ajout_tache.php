<?php
include '../config/conn.php';
include 'function.php';

if (!empty($_POST['nom_tache']) && !empty($_POST['id_client'])) {
    
    $titre = $_POST['nom_tache'];
    $id_client = $_POST['id_client'];
    $duree = $_POST['duree'];
    $id_categorie = $_POST['id_categorie'];
    $prix = $_POST['prix_vente'];
    
    // Calcul des dates
    $date_debut = date('Y-m-d');
    $date_fin = date('Y-m-d', strtotime("+$duree days"));
    $statut = "En cours";
    $etat = "Non payé";

    try {
        $sql = "INSERT INTO tache (titre, duree, date_debut, date_fin, prix_prestation, statut, id_client, id_categorie, etat) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $titre, $duree, $date_debut, $date_fin, $prix, $statut, $id_client, $id_categorie, $etat
        ]);

        // Intégration de la notification dans le système Soloprofit
        $message_notif = "Nouvelle mission créée : " . $titre;
        ajouterNotification($conn, $message_notif, "success");

        header("Location: ../views/tache.php?success=Mission ajoutée avec succès");
        exit(); // Toujours ajouter exit() après une redirection header
    } catch (Exception $e) {
        header("Location: ../views/tache.php?error=Erreur : " . $e->getMessage());
        exit();
    }
} else {
    header("Location: ../views/tache.php?error=Veuillez remplir tous les champs");
    exit();
}