<?php
include_once '../config/conn.php';
include_once 'function.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['nom_utilisateur'])) {
    header("Location: ../views/connexion.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_actuel_session = $_SESSION['nom_utilisateur'];
    $nouveau_nom = trim($_POST['nom']);
    $mdp_actuel_saisi = $_POST['mdp_actuel']; 
    $nouveau_mdp = $_POST['nouveau_mdp'];
    $confirm_mdp = $_POST['confirm_mdp'];
    
    try {
        $stmt = $conn->prepare("SELECT mdp FROM utilisateur WHERE nom_utilisateur = ?");
        $stmt->execute([$nom_actuel_session]);
        $user = $stmt->fetch();

        // Vérification avec password_verify
        if ($user && password_verify($mdp_actuel_saisi, $user['mdp'])) {
            
            $sql = "UPDATE utilisateur SET nom_utilisateur = ?";
            $params = [$nouveau_nom];

            if (!empty($nouveau_mdp)) {
                if ($nouveau_mdp === $confirm_mdp) {
                    $sql .= ", mdp = ?";
                    $params[] = password_hash($nouveau_mdp, PASSWORD_DEFAULT); // Nouveau hachage
                } else {
                    header("Location: ../views/profil.php?error=Les nouveaux mots de passe ne correspondent pas.");
                    exit();
                }
            }

            $sql .= " WHERE nom_utilisateur = ?";
            $params[] = $nom_actuel_session;

            $update = $conn->prepare($sql);
            $update->execute($params);

            $_SESSION['nom_utilisateur'] = $nouveau_nom;
            header("Location: ../views/profil.php?success=Profil mis à jour.");
        } else {
            header("Location: ../views/profil.php?error=Mot de passe actuel incorrect.");
        }
    } catch (Exception $e) {
        header("Location: ../views/profil.php?error=Erreur système.");
    }
}
exit();