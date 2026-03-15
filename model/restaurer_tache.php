<?php
include '../config/conn.php';
include 'function.php';
if (!empty($_GET['id'])) {
    $id_tache = (int)$_GET['id'];

    try {
        // On remet la tâche "En cours". 
        // Les ressources ont déjà été rendues au stock par le script 'annuler_tache.php'
        $sql = "UPDATE tache SET statut = 'En cours' WHERE id_tache = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id_tache]);
        ajouterNotification($conn, "La mission #$id_tache a été réactivée ! Vous pouvez maintenant redéterminer les ressources nécessaires.", "success");
        header("Location: ../views/tache.php?success=Mission réactivée ! Vous pouvez maintenant redéterminer les ressources nécessaires.");
    } catch (Exception $e) {
        header("Location: ../views/tache.php?error=Erreur : " . $e->getMessage());
    }
}
?>