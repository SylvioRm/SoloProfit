<?php
include_once '../config/conn.php';
include_once 'function.php';

if (
    !empty($_POST['id']) && 
    !empty($_POST['nom']) && 
    !empty($_POST['prenom']) && 
    !empty($_POST['telephone']) && 
    !empty($_POST['pays'])
) {
    $id = $_POST['id'];
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $pays = $_POST['pays'];
    $adresse = trim($_POST['adresse']);
    $email = trim($_POST['email']);
    
    // Nettoyage du téléphone
    $telephone = str_replace(' ', '', $_POST['telephone']);

    // --- LOGIQUE DE VALIDATION INTERNATIONALE ---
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
    $longueur_reelle = strlen($telephone) - $p_len;

    // Vérification de la validité du numéro avant mise à jour
    if ($longueur_reelle !== $attendu) {
        $err = "Pour le pays $pays, le numéro doit contenir exactement $attendu chiffres (après le préfixe).";
        header("Location: ../views/client.php?error=" . urlencode($err));
        exit();
    }

    try {
        // Préparation de la requête de mise à jour
        $sql = "UPDATE client SET 
                    nom = ?, 
                    prenom = ?, 
                    pays = ?, 
                    telephone = ?, 
                    adresse = ?, 
                    email = ? 
                WHERE id_client = ?";
        
        $stmt = $conn->prepare($sql);
        $result = $stmt->execute([
            $nom, 
            $prenom, 
            $pays, 
            $telephone, 
            $adresse, 
            $email, 
            $id
        ]);

        if ($result) {
            header("Location: ../views/client.php?success=Le client " . urlencode($prenom . ' ' . $nom) . " a été mis à jour avec succès.");
        } else {
            header("Location: ../views/client.php?error=Aucune modification n'a été effectuée.");
        }
        exit();

    } catch (Exception $e) {
        header("Location: ../views/client.php?error=Erreur lors de la mise à jour : " . urlencode($e->getMessage()));
        exit();
    }
} else {
    header("Location: ../views/client.php?error=Veuillez remplir tous les champs obligatoires.");
    exit();
}
?>