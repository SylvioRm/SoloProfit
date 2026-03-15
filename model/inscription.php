<?php
    include '../config/conn.php';

    if (isset($_POST['valider'])) {    
        $u_name = $_POST['nom'];
        $pass1 = $_POST['pass'];
        $pass2 = $_POST['pass-confirm'];

        if (!empty($u_name) AND !empty($pass1) AND !empty($pass2)) {
            if ($pass1 === $pass2) {
                // Vérifier si l'utilisateur existe déjà
                $stmt = $conn->prepare("SELECT * FROM utilisateur WHERE nom_utilisateur = ?");
                $stmt->execute(array($u_name));
                
                if ($stmt->rowCount() == 0) {
                    // HACHAGE SÉCURISÉ ICI
                    $hash = password_hash($pass1, PASSWORD_DEFAULT);
                    
                    $req = $conn->prepare("INSERT INTO utilisateur(nom_utilisateur, mdp) VALUES (?, ?)");
                    $req->execute(array($u_name, $hash));
                    
                    $success = "Votre compte a été créé avec succès !";
                    header("Location: ../views/connexion.php?success=$success");
                    exit;
                } else {
                    $err = "Le nom d'utilisateur existe déjà !";
                    header("Location: ../views/inscription.php?error=$err");
                    exit;
                }
            } else {
                $err = "Les mots de passe doivent être identiques !";
                header("Location: ../views/inscription.php?error=$err");
                exit;
            }  
        } else {
            $err = "Vous devez remplir tous les champs !";
            header("Location: ../views/inscription.php?error=$err");
            exit;
        }
    }
?>