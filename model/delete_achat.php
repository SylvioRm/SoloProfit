<?php
include '../config/conn.php';
include 'function.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_achat = intval($_GET['id']);

    // Appel de la fonction de suppression (que nous allons ajouter ci-dessous)
    $resultat = DeleteAchatById($conn, $id_achat);

    if ($resultat) {
        header("Location: ../views/achat.php?success=Achat supprimé avec succès et stock mis à jour.");
    } else {
        header("Location: ../views/achat.php?error=Erreur lors de la suppression de l'achat.");
    }
} else {
    header("Location: ../views/achat.php?error=ID d'achat invalide.");
}
exit();