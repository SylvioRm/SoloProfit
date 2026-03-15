<?php
include '../config/conn.php';
include 'function.php';

if (!empty($_GET['id'])) {
    $id_tache = $_GET['id'];

    try {
        $conn->beginTransaction();

        // 1. Récupérer les ressources utilisées pour cette tâche avant de les supprimer
        $reqRes = $conn->prepare("SELECT id_ressource, quantite_utilisee FROM utilisation_ressource WHERE id_tache = ?");
        $reqRes->execute([$id_tache]);
        $ressources = $reqRes->fetchAll();

        // 2. Restituer le stock pour chaque ressource
        $updateStock = $conn->prepare("UPDATE ressource SET quantite = quantite + ? WHERE id_ressource = ?");
        foreach ($ressources as $res) {
            $updateStock->execute([$res['quantite_utilisee'], $res['id_ressource']]);
        }

        // 3. Supprimer les lignes d'utilisation (car la tâche est annulée)
        $deleteUsage = $conn->prepare("DELETE FROM utilisation_ressource WHERE id_tache = ?");
        $deleteUsage->execute([$id_tache]);

        // 4. Changer le statut de la tâche en 'Annulé' au lieu de la supprimer
        $updateTache = $conn->prepare("UPDATE tache SET statut = 'Annulé' WHERE id_tache = ?");
        $updateTache->execute([$id_tache]);

        $conn->commit();
        ajouterNotification($conn, "La mission #$id_tache a été a été annulée ! ", "alert");
        header("Location: ../views/tache.php?success=Mission annulée et stock restitué.");

    } catch (Exception $e) {
        $conn->rollBack();
        header("Location: ../views/tache.php?error=Erreur lors de l'annulation : " . $e->getMessage());
    }
} else {
    header("Location: ../views/tache.php?error=ID de tâche manquant.");
}