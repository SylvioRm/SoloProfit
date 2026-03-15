<?php
include '../config/conn.php';
include 'function.php';
session_start();

if (!empty($_GET['id'])) {
    $id_tache = (int)$_GET['id'];

    try {
        // On remet le statut à 'En cours'
        $stmt = $conn->prepare("UPDATE tache SET statut = 'En cours' WHERE id_tache = ?");
        $stmt->execute([$id_tache]);
        ajouterNotification($conn, "La mission #$id_tache a été a été rouverte pour réajustement. ! ", "info");
        header("Location: ../views/tache.php?success=La mission a été rouverte pour réajustement.");
        exit();
    } catch (Exception $e) {
        header("Location: ../views/tache.php?error=Erreur lors de la mise à jour : " . $e->getMessage());
        exit();
    }
} else {
    header("Location: ../views/tache.php?error=ID manquant.");
    exit();
}