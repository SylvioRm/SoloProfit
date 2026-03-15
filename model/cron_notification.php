<?php
// On inclut la connexion et les fonctions
include_once __DIR__ . '/../config/conn.php';
include_once __DIR__ . '/function.php';

/**
 * Ce script vérifie les tâches en cours et crée un rappel quotidien.
 */

try {
    // 1. Sélectionner les tâches actives
    $query = "SELECT id_tache, titre, date_fin FROM tache WHERE statut = 'En cours'";
    $stmt = $conn->query($query);
    $taches = $stmt->fetchAll();

    foreach ($taches as $t) {
        $aujourdhui = new DateTime();
        $date_fin = new DateTime($t['date_fin']);
        
        // Calcul de la différence
        $interval = $aujourdhui->diff($date_fin);
        $jours = (int)$interval->format('%r%a'); // %r affiche le signe - si la date est passée

        if ($jours > 0) {
            $message = "Rappel : La tâche '{$t['titre']}' arrive à échéance dans $jours jour(s).";
            $type = ($jours <= 2) ? 'danger' : 'warning'; // Rouge si urgent, jaune sinon
        } elseif ($jours == 0) {
            $message = "URGENT : La tâche '{$t['titre']}' se termine aujourd'hui !";
            $type = 'danger';
        } else {
            $message = "Retard : La tâche '{$t['titre']}' a dépassé l'échéance de " . abs($jours) . " jour(s).";
            $type = 'danger';
        }

        // Éviter de créer des doublons pour la même journée
        // On vérifie si une notification identique a déjà été créée aujourd'hui
        $check = $conn->prepare("SELECT id_notif FROM notification WHERE message = ? AND DATE(date_notif) = CURDATE()");
        $check->execute([$message]);
        
        if (!$check->fetch()) {
            ajouterNotification($conn, $message, $type);
        }
    }
    
    echo "Notifications générées avec succès.";

} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}