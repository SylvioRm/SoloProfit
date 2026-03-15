<?php
include_once '../config/conn.php';
include 'function.php';

if (
    !empty($_POST['nom']) && 
    !empty($_POST['prenom']) && 
    !empty($_POST['telephone']) && 
    !empty($_POST['pays'])
) {
    
    $pays = $_POST['pays'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $adresse = $_POST['adresse'];
    $email = $_POST['email'];
    $telephone = str_replace(' ', '', $_POST['telephone']);
    
    // --- CONFIGURATION DES PAYS ---
    $longueurs = [
        "Madagascar" => 9,
        "France" => 9,
        "USA" => 10,
        "Royaume-Uni" => 10,
        "Australie" => 9,
        "Canada" => 10,
        "Allemagne" => 10,
        "Emirats Arabes Unis" => 9
    ];

    $prefixe_len = [
        "Madagascar" => 4,          // +261
        "France" => 3,              // +33
        "USA" => 2,                 // +1
        "Royaume-Uni" => 3,         // +44
        "Australie" => 3,           // +61
        "Canada" => 2,              // +1
        "Allemagne" => 3,           // +49
        "Emirats Arabes Unis" => 4  // +971
    ];

    $attendu = $longueurs[$pays] ?? 0;
    $p_len = $prefixe_len[$pays] ?? 0;

    // Calcul de la longueur réelle sans le préfixe
    $longueur_reelle = strlen($telephone) - $p_len;

    if ($longueur_reelle === $attendu) {
        try {
            $stmt = $conn->prepare("INSERT INTO client(nom, prenom, pays, telephone, adresse, email) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nom, $prenom, $pays, $telephone, $adresse, $email]);
            
            header("Location: ../views/client.php?success=Client ajouté avec succès.");
            exit();
        } catch (PDOException $e) {
            header("Location: ../views/client.php?error=Erreur BDD : " . urlencode($e->getMessage()));
            exit();
        }
    } else {
        $err = "Pour le pays $pays, le numéro doit contenir exactement $attendu chiffres (après le préfixe).";
        header("Location: ../views/client.php?error=" . urlencode($err));
        exit();
    }
} else {
    header("Location: ../views/client.php?error=Veuillez remplir tous les champs obligatoires.");
    exit();
}