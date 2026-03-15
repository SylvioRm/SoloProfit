<?php
    include '../config/conn.php';
    session_start();
    
    if (isset($_POST['valider'])) {
        $unom = $_POST['nom'];
        $psw_saisi = $_POST['pass'];

        if (!empty($unom) && !empty($psw_saisi)) {
            // On cherche l'utilisateur par son nom uniquement
            $stmt = $conn->prepare("SELECT * FROM utilisateur WHERE nom_utilisateur = ?");
            $stmt->execute([$unom]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // VERIFICATION DU HASH
            if ($user && password_verify($psw_saisi, $user['mdp'])) {
                $_SESSION['nom_utilisateur'] = $user['nom_utilisateur'];
                header("Location: ../views/dashboard.php"); 
                exit;
            } else {
                $err = "Identifiants incorrects !";
                header("Location: ../views/connexion.php?error=$err"); 
                exit;
            }
        } else {
            $err = "Vous devez remplir tous les champs";
            header("Location: ../views/connexion.php?error=$err"); 
            exit;
        }
    }
?>