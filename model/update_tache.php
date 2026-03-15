<?php
include '../config/conn.php';
include 'function.php'; // Inclusion nécessaire pour utiliser ajouterNotification()

if (
    !empty($_POST['id_tache']) && 
    !empty($_POST['nom_tache']) && 
    !empty($_POST['id_client']) && 
    !empty($_POST['duree']) && 
    !empty($_POST['prix_vente']) && 
    !empty($_POST['statut'])
) {
    // Récupération des données du formulaire
    $id_tache = $_POST['id_tache'];
    $nom_tache = $_POST['nom_tache'];
    $id_client = $_POST['id_client'];
    $duree = (int)$_POST['duree'];
    $prix_vente = $_POST['prix_vente'];
    $statut = $_POST['statut'];

    try {
        // 1. Récupérer les anciennes données pour comparer le statut
        $stmtOld = $conn->prepare("SELECT date_debut, statut FROM tache WHERE id_tache = ?");
        $stmtOld->execute([$id_tache]);
        $tacheActuelle = $stmtOld->fetch();

        if ($tacheActuelle) {
            $date_debut = $tacheActuelle['date_debut'];
            $ancien_statut = $tacheActuelle['statut'];
            
            // Recalcul de la date de fin : Date début + Durée
            $date_fin = date('Y-m-d', strtotime($date_debut . ' + ' . $duree . ' days'));

            // 2. Mise à jour de la base de données
            $sql = "UPDATE tache SET 
                        titre = :titre, 
                        id_client = :id_client, 
                        duree = :duree, 
                        date_fin = :date_fin, 
                        prix_prestation = :prix, 
                        statut = :statut 
                    WHERE id_tache = :id";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':titre'    => $nom_tache,
                ':id_client'=> $id_client,
                ':duree'    => $duree,
                ':date_fin' => $date_fin,
                ':prix'     => $prix_vente,
                ':statut'   => $statut,
                ':id'       => $id_tache
            ]);

            // --- SYSTÈME DE NOTIFICATIONS SOLOPROFIT ---
            
            if ($ancien_statut != $statut) {
                // Si le statut a changé vers "Annulé"
                if ($statut == 'Annulé') {
                    ajouterNotification($conn, "La mission '$nom_tache' a été annulée.", "danger");
                } 
                // Si la mission est restaurée/reprise
                elseif ($statut == 'En cours' && $ancien_statut == 'Annulé') {
                    ajouterNotification($conn, "La mission '$nom_tache' a été restaurée et remise en cours.", "info");
                }
                // Autre changement de statut (Terminé, etc.)
                else {
                    ajouterNotification($conn, "Statut modifié : '$nom_tache' est maintenant '$statut'.", "info");
                }
            } else {
                // Notification simple pour une modification de détails (prix, durée, etc.)
                ajouterNotification($conn, "Les détails de la mission '$nom_tache' ont été mis à jour.", "info");
            }

            header("Location: ../views/tache.php?success=La mission a été mise à jour avec succès.");
            exit();
        } else {
            header("Location: ../views/tache.php?error=Tâche introuvable.");
            exit();
        }

    } catch (Exception $e) {
        header("Location: ../views/tache.php?error=Erreur lors de la modification : " . $e->getMessage());
        exit();
    }
} else {
    header("Location: ../views/tache.php?error=Veuillez remplir tous les champs obligatoires.");
    exit();
}
?>