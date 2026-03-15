<?php
include '../config/conn.php';
include 'function.php'; // Inclusion nécessaire pour ajouterNotification()

if (!empty($_POST['id_tache']) && !empty($_POST['id_ressource'])) {
    $id_tache = $_POST['id_tache'];

    try {
        $conn->beginTransaction();

        foreach ($_POST['id_ressource'] as $i => $id_res) {
            $qty_a_ajouter = (float)$_POST['quantite'][$i];

            if (!empty($id_res) && $qty_a_ajouter > 0) {
                
                // 1. Récupérer les infos complètes et vérifier le stock disponible
                $stmtRes = $conn->prepare("SELECT nom_ressource, duration, quantite, periode FROM ressource WHERE id_ressource = ?");
                $stmtRes->execute([$id_res]);
                $ressourceInfo = $stmtRes->fetch();
                
                if (!$ressourceInfo) continue;

                // --- VÉRIFICATION DE SÉCURITÉ : STOCK DISPONIBLE ---
                if ($qty_a_ajouter > $ressourceInfo['quantite']) {
                    throw new Exception("Erreur : Stock insuffisant pour '" . $ressourceInfo['nom_ressource'] . "'. Disponible : " . $ressourceInfo['quantite']);
                }

                // 2. Enregistrer ou mettre à jour l'utilisation dans la table pivot
                $check = $conn->prepare("SELECT id FROM utilisation_ressource WHERE id_tache = ? AND id_ressource = ?");
                $check->execute([$id_tache, $id_res]);
                $existe = $check->fetch();

                if ($existe) {
                    $upd = $conn->prepare("UPDATE utilisation_ressource SET quantite_utilisee = quantite_utilisee + ? WHERE id_tache = ? AND id_ressource = ?");
                    $upd->execute([$qty_a_ajouter, $id_tache, $id_res]);
                } else {
                    $ins = $conn->prepare("INSERT INTO utilisation_ressource (id_tache, id_ressource, quantite_utilisee, date_utilisation) VALUES (?, ?, ?, NOW())");
                    $ins->execute([$id_tache, $id_res, $qty_a_ajouter]);
                }

                // 3. Mise à jour de la QUANTITÉ (Stock numérique)
                $nouveau_stock = $ressourceInfo['quantite'] - $qty_a_ajouter;
                $updateStock = $conn->prepare("UPDATE ressource SET quantite = ? WHERE id_ressource = ?");
                $updateStock->execute([$nouveau_stock, $id_res]);

                // 4. Mise à jour de la DURÉE (si applicable)
                if (!empty($ressourceInfo['periode']) && $ressourceInfo['periode'] !== '...') {
                    $nouvelle_duration = (int)$ressourceInfo['duration'] - (int)$qty_a_ajouter;
                    $nouvelle_duration = max(0, $nouvelle_duration); 
                    
                    $updateDuration = $conn->prepare("UPDATE ressource SET duration = ? WHERE id_ressource = ?");
                    $updateDuration->execute([$nouvelle_duration, $id_res]);

                    if ($nouvelle_duration <= 2) {
                        $msg_duree = "ALERTE : La validité de '" . $ressourceInfo['nom_ressource'] . "' n'est plus que de " . $nouvelle_duration . " " . $ressourceInfo['periode'] . ".";
                        ajouterNotification($conn, $msg_duree, "warning");
                    }
                }

                // --- NOTIFICATION STOCK CRITIQUE ---
                if ($nouveau_stock < 5) {
                    $msg_critique = "STOCK CRITIQUE : La ressource '" . $ressourceInfo['nom_ressource'] . "' est descendue à " . $nouveau_stock . " unités.";
                    ajouterNotification($conn, $msg_critique, "danger");
                }
            }
        }

        $conn->commit();
        header("Location: ../views/tache.php?success=Affectation réussie !");
        exit();
    } catch (Exception $e) {
        // En cas d'erreur (stock insuffisant par exemple), on annule tout
        if ($conn->inTransaction()) $conn->rollBack();
        header("Location: ../views/tache.php?error=" . urlencode($e->getMessage()));
        exit();
    }
} else {
    header("Location: ../views/tache.php?error=Veuillez remplir tous les champs.");
    exit();
}