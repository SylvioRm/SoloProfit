<?php 
include '../config/conn.php';
include 'function.php'; // Indispensable pour ajouterNotification()

if (!empty($_POST['id_ressource']) && is_array($_POST['id_ressource'])) {
    
    try {
        $conn->beginTransaction();

        $req = $conn->prepare("INSERT INTO achat(date_achat, quantite, prix, id_ressource) VALUES(NOW(), ?, ?, ?)");

        foreach ($_POST['id_ressource'] as $i => $id_res) {
            
            $id_ressource = $id_res;
            $quantite = $_POST['quantite'][$i];
            $prix_total = $_POST['prix_total'][$i];

            if (!empty($id_ressource) && $quantite > 0) {
                // 1. Enregistrement de l'achat
                $req->execute([
                    $quantite,
                    $prix_total,
                    $id_ressource
                ]);

                // 2. Récupération des infos actuelles de la ressource
                $stmtCheck = $conn->prepare("SELECT nom_ressource, quantite, duration, periode FROM ressource WHERE id_ressource = ?");
                $stmtCheck->execute([$id_ressource]);
                $resData = $stmtCheck->fetch();

                if ($resData) {
                    $nom = $resData['nom_ressource'];
                    $periode = $resData['periode'];

                    // 3. Mise à jour conditionnelle
                    // Si la ressource a une période définie (ex: 'Mois'), on augmente aussi la durée
                    if (!empty($periode) && $periode !== '...') {
                        $updateSql = "UPDATE ressource SET quantite = quantite + ?, duration = duration + ? WHERE id_ressource = ?";
                        $params = [$quantite, $quantite, $id_ressource];
                        $msgAction = "stock et durée mis à jour";
                    } else {
                        // Sinon, on ne met à jour que la quantité (ex: Connexion Go)
                        $updateSql = "UPDATE ressource SET quantite = quantite + ? WHERE id_ressource = ?";
                        $params = [$quantite, $id_ressource];
                        $msgAction = "stock mis à jour";
                    }

                    $updateStmt = $conn->prepare($updateSql);
                    $updateStmt->execute($params);

                    // 4. Notification et vérification du stock critique
                    $nouveau_stock = $resData['quantite'] + $quantite;
                    ajouterNotification($conn, "Achat validé : '$nom' ($msgAction).", "success");

                    if ($nouveau_stock < 5) {
                        ajouterNotification($conn, "ATTENTION : Le stock de '$nom' est critique ($nouveau_stock unités).", "danger");
                    }
                }
            }
        }

        $conn->commit();

        $success = "Les achats ont bien été enregistrés dans Soloprofit !";
        header("Location: ../views/achat.php?success=" . urlencode($success));
        exit();

    } catch (Exception $e) {
        if ($conn->inTransaction()) $conn->rollBack();
        $err = "Erreur : " . $e->getMessage();
        header("Location: ../views/achat.php?error=" . urlencode($err));
        exit();
    }

} else {
    header("Location: ../views/achat.php?error=Panier vide");
    exit();
}
?>