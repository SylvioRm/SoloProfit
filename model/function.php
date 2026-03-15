<?php
    include '../config/conn.php';

   function AllClient($conn){
        $stmt = $conn->prepare("SELECT * FROM Client ORDER BY prenom ASC");
        $stmt->execute();
        if ($stmt-> rowCount() >= 1) {
            $data = $stmt->fetchAll();
            return $data;
        } else {
            return 0;
        }
    }

    function DeleteClientById($conn, $id){
            $stmt = $conn->prepare("DELETE FROM client WHERE id_client = ?");
            $res = $stmt->execute([$id]);
        
            if ($res) {
                return 1;
            } else {
                return 0;
            }
    }

   function AllCategories($conn){
        $stmt = $conn->prepare("SELECT * FROM categorie");
        $stmt->execute();
        if ($stmt-> rowCount() >= 1) {
            $data = $stmt->fetchAll();
            return $data;
        } else {
            return 0;
        }
    }


    function DeleteCategoryById($conn, $id){
            $stmt = $conn->prepare("DELETE FROM categorie WHERE id_categorie = ?");
            $res = $stmt->execute([$id]);
        
            if ($res) {
                return 1;
            } else {
                return 0;
            }
    }

    function AllRessource($conn){
        $stmt = $conn->prepare("SELECT * FROM ressource");
        $stmt->execute();
        if ($stmt-> rowCount() >= 1) {
            $data = $stmt->fetchAll();
            return $data;
        } else {
            return 0;
        }
    }

    function DeleteRessourceById($conn, $id){
            $stmt = $conn->prepare("DELETE FROM ressource WHERE id_ressource = ?");
            $res = $stmt->execute([$id]);
        
            if ($res) {
                return 1;
            } else {
                return 0;
            }
    }

    function getClients($conn) {
        return $conn->query("SELECT id_client, nom, prenom FROM client ORDER BY nom ASC")->fetchAll();
    }

    function getCategories($conn) {
        return $conn->query("SELECT id_categorie, nom_categorie FROM categorie ORDER BY nom_categorie ASC")->fetchAll();
    }

    function getRessources($conn) {
        return $conn->query("SELECT * FROM ressource")->fetchAll();
    }

    function getAchatsPagines($conn, $search = '', $date_debut = '', $date_fin = '', $limit = 10, $offset = 0) {
        $sql = "SELECT a.*, r.nom_ressource, r.unite, r.prix_unitaire
                FROM achat a 
                LEFT JOIN ressource r ON a.id_ressource = r.id_ressource 
                WHERE r.nom_ressource LIKE ?";
        $params = ["%$search%"];

        if (!empty($date_debut) && !empty($date_fin)) {
            $sql .= " AND DATE(a.date_achat) BETWEEN ? AND ?";
            $params[] = $date_debut;
            $params[] = $date_fin;
        }

        $sql .= " ORDER BY a.date_achat DESC LIMIT $limit OFFSET $offset";
        $req = $conn->prepare($sql);
        $req->execute($params);
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    function countTotalAchats($conn, $search = '', $date_debut = '', $date_fin = '') {
        $sql = "SELECT COUNT(*) as total FROM achat a 
                LEFT JOIN ressource r ON a.id_ressource = r.id_ressource 
                WHERE r.nom_ressource LIKE ?";
        $params = ["%$search%"];

        if (!empty($date_debut) && !empty($date_fin)) {
            $sql .= " AND DATE(a.date_achat) BETWEEN ? AND ?";
            $params[] = $date_debut;
            $params[] = $date_fin;
        }

        $req = $conn->prepare($sql);
        $req->execute($params);
        return $req->fetch()['total'] ?? 0;
    }

    function getTaches($conn) {
        $sql = "SELECT t.*, 
                   c.nom as nom_client, 
                   c.prenom as prenom_client, 
                   cat.nom_categorie,
                   GROUP_CONCAT(CONCAT(r.nom_ressource, ' (', ur_sum.total_qty, ' ', r.unite, ')') SEPARATOR ', ') as ressources_liste
            FROM tache t
            LEFT JOIN client c ON t.id_client = c.id_client
            LEFT JOIN categorie cat ON t.id_categorie = cat.id_categorie
            LEFT JOIN (
                SELECT id_tache, id_ressource, SUM(quantite_utilisee) as total_qty 
                FROM utilisation_ressource 
                GROUP BY id_tache, id_ressource
            ) ur_sum ON t.id_tache = ur_sum.id_tache
            LEFT JOIN ressource r ON ur_sum.id_ressource = r.id_ressource
            GROUP BY t.id_tache
            ORDER BY t.date_debut DESC";
            
    return $conn->query($sql)->fetchAll();
}

    // 1. Chiffre d'Affaires total (Ventes)
    function getTotalCA($conn) {
        $sql = "SELECT SUM(prix_prestation) as total FROM tache WHERE statut != 'Annulé'";
        $res = $conn->query($sql)->fetch();
        return $res['total'] ?? 0;
    }

    // 2. Total des Achats de ressources
    function getTotalAchats($conn) {
        $sql = "SELECT SUM(prix) as total FROM achat";
        $res = $conn->query($sql)->fetch();
        return $res['total'] ?? 0;
    }

    // 3. Nombre de Missions en cours
    function getMissionsEnCours($conn) {
        $sql = "SELECT COUNT(*) as nb FROM tache WHERE statut = 'En cours'";
        $res = $conn->query($sql)->fetch();
        return $res['nb'] ?? 0;
    }

    // Compter le nombre de missions terminées
    function getMissionsTerminees($conn) {
        $sql = "SELECT COUNT(*) as nb FROM tache WHERE statut = 'Terminé'";
        $res = $conn->query($sql)->fetch();
        return $res['nb'] ?? 0;
    }

    // 4. Bénéfice Net (CA - Achats - Autres dépenses)
    function getBenefice($conn) {
        $ca = getTotalCA($conn);
        $achats = getTotalAchats($conn);
        // Vous pourrez soustraire ici les autres dépenses plus tard
        return $ca - $achats;
    }
    
    function getEvolutionMensuelle($conn) {
        // On récupère le numéro du mois (%m) pour faciliter la traduction
        $sql = "SELECT 
                    DATE_FORMAT(date_debut, '%m') as mois_num, 
                    SUM(prix_prestation) as total_vente
                FROM tache 
                WHERE statut != 'Annulé' 
                AND YEAR(date_debut) = YEAR(CURDATE())
                GROUP BY MONTH(date_debut)
                ORDER BY MONTH(date_debut) ASC";
        return $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    function getRepartitionParCategorie($conn) {
        $sql = "SELECT 
                    cat.nom_categorie, 
                    SUM(t.prix_prestation) as total 
                FROM tache t
                INNER JOIN categorie cat ON t.id_categorie = cat.id_categorie
                WHERE t.statut != 'Annulé'
                GROUP BY cat.nom_categorie";
        return $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer les 5 dernières missions
    function getDernieresMissions($conn) {
        $sql = "SELECT t.*, c.nom as nom_client FROM tache t 
                JOIN client c ON t.id_client = c.id_client 
                ORDER BY t.date_debut DESC LIMIT 5";
        return $conn->query($sql)->fetchAll();
    }

    // Récupérer les 5 derniers achats
    function getDerniersAchats($conn) {
        $sql = "SELECT a.*, r.nom_ressource FROM achat a 
                JOIN ressource r ON a.id_ressource = r.id_ressource 
                ORDER BY a.date_achat DESC LIMIT 5";
        return $conn->query($sql)->fetchAll();
    }

    function getJournalConsommations($conn) {
        $sql = "SELECT ur.*, r.nom_ressource, t.titre as nom_tache 
                FROM utilisation_ressource ur
                JOIN ressource r ON ur.id_ressource = r.id_ressource
                JOIN tache t ON ur.id_tache = t.id_tache
                ORDER BY ur.date_utilisation DESC";
        return $conn->query($sql)->fetchAll();
    }

    function getTotalDepensesConsommees($conn) {
        // Calcule le coût total basé sur le prix unitaire des ressources au moment de l'utilisation
        $sql = "SELECT SUM(ur.quantite_utilisee * r.prix_unitaire) as total 
                FROM utilisation_ressource ur
                JOIN ressource r ON ur.id_ressource = r.id_ressource";
        $res = $conn->query($sql)->fetch();
        return $res['total'] ?? 0;
    }

    function DeleteAchatById($conn, $id) {
        try {
            $conn->beginTransaction();

            // 1. Récupérer les détails avant suppression pour le stock
            $stmt = $conn->prepare("SELECT id_ressource, quantite FROM achat WHERE id_achat = ?");
            $stmt->execute([$id]);
            $achat = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($achat) {
                // 2. Soustraire la quantité du stock de la ressource
                // $updateStock = $conn->prepare("UPDATE ressource SET quantite = quantite - ? WHERE id_ressource = ?");
                // $updateStock->execute([$achat['quantite'], $achat['id_ressource']]);

                // 3. Supprimer l'achat
                $delete = $conn->prepare("DELETE FROM achat WHERE id_achat = ?");
                $delete->execute([$id]);

                $conn->commit();
                return true;
            }
            return false;
        } catch (Exception $e) {
            $conn->rollBack();
            return false;
        }
    }

    /**
 * Récupère les tâches avec pagination, recherche et filtrage par statut
 */
    function getTachesPaginees($conn, $search = '', $statut = '', $limit = 10, $offset = 0, $id_cat = '') {
        $sql = "SELECT t.*, 
                    c.nom as nom_client, 
                    c.prenom as prenom_client, 
                    cat.nom_categorie,
                    GROUP_CONCAT(CONCAT(r.nom_ressource, ' (', ur_sum.total_qty, ')') SEPARATOR ', ') as ressources_liste
                FROM tache t
                LEFT JOIN client c ON t.id_client = c.id_client
                LEFT JOIN categorie cat ON t.id_categorie = cat.id_categorie
                LEFT JOIN (
                    SELECT id_tache, id_ressource, SUM(quantite_utilisee) as total_qty 
                    FROM utilisation_ressource 
                    GROUP BY id_tache, id_ressource
                ) ur_sum ON t.id_tache = ur_sum.id_tache
                LEFT JOIN ressource r ON ur_sum.id_ressource = r.id_ressource
                WHERE 1"; // Base pour ajouter des conditions AND dynamiquement

        $params = [];

        // Filtre Recherche (Titre ou Nom/Prénom Client)
        if (!empty($search)) {
            $sql .= " AND (t.titre LIKE ? OR c.nom LIKE ? OR c.prenom LIKE ?)";
            $term = "%$search%";
            $params[] = $term; $params[] = $term; $params[] = $term;
        }

        // Filtre Statut
        if (!empty($statut)) {
            $sql .= " AND t.statut = ?";
            $params[] = $statut;
        }

        // Filtre Catégorie
        if (!empty($id_cat)) {
            $sql .= " AND t.id_categorie = ?";
            $params[] = $id_cat;
        }

        $sql .= " GROUP BY t.id_tache ORDER BY t.id_tache DESC LIMIT $limit OFFSET $offset";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Compte le nombre total de tâches filtrées
     */
   function countTotalTaches($conn, $search = '', $statut = '', $id_cat = '') {
        $sql = "SELECT COUNT(*) FROM tache t 
                LEFT JOIN client c ON t.id_client = c.id_client 
                WHERE 1";
        
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (t.titre LIKE ? OR c.nom LIKE ? OR c.prenom LIKE ?)";
            $term = "%$search%";
            $params[] = $term; $params[] = $term; $params[] = $term;
        }

        if (!empty($statut)) {
            $sql .= " AND t.statut = ?";
            $params[] = $statut;
        }

        if (!empty($id_cat)) {
            $sql .= " AND t.id_categorie = ?";
            $params[] = $id_cat;
        }

        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    /**
     * Récupère le journal des consommations avec plage de dates, recherche et pagination
     */
    function getConsommationsPaginees($conn, $search = '', $date_debut = '', $date_fin = '', $limit = 10, $offset = 0) {
        $sql = "SELECT ur.*, r.nom_ressource, r.unite, t.titre as nom_tache 
                FROM utilisation_ressource ur
                JOIN ressource r ON ur.id_ressource = r.id_ressource
                JOIN tache t ON ur.id_tache = t.id_tache
                WHERE (r.nom_ressource LIKE ? OR t.titre LIKE ?)";
        
        $params = ["%$search%", "%$search%"];

        if (!empty($date_debut) && !empty($date_fin)) {
            $sql .= " AND DATE(ur.date_utilisation) BETWEEN ? AND ?";
            $params[] = $date_debut;
            $params[] = $date_fin;
        }

        $sql .= " ORDER BY ur.date_utilisation DESC LIMIT $limit OFFSET $offset";
        
        $req = $conn->prepare($sql);
        $req->execute($params);
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Compte le nombre total filtré par plage de dates
     */
    function countTotalConsommations($conn, $search = '', $date_debut = '', $date_fin = '') {
        $sql = "SELECT COUNT(*) as total 
                FROM utilisation_ressource ur
                JOIN ressource r ON ur.id_ressource = r.id_ressource
                JOIN tache t ON ur.id_tache = t.id_tache
                WHERE (r.nom_ressource LIKE ? OR t.titre LIKE ?)";
        
        $params = ["%$search%", "%$search%"];

        if (!empty($date_debut) && !empty($date_fin)) {
            $sql .= " AND DATE(ur.date_utilisation) BETWEEN ? AND ?";
            $params[] = $date_debut;
            $params[] = $date_fin;
        }

        $req = $conn->prepare($sql);
        $req->execute($params);
        $res = $req->fetch();
        return $res['total'] ?? 0;
    }

    function ajouterNotification($conn, $message, $type = 'info') {
        $stmt = $conn->prepare("INSERT INTO notification (message, type) VALUES (?, ?)");
        return $stmt->execute([$message, $type]);
    }

    function getParametres($conn) {
        $stmt = $conn->query("SELECT cle, valeur FROM parametres");
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR); 
    }

    function updateParametre($conn, $cle, $valeur) {
        $stmt = $conn->prepare("UPDATE parametres SET valeur = ? WHERE cle = ?");
        return $stmt->execute([$valeur, $cle]);
    }


    function getMoisFrancais($date) {
        $mois = [
            'January' => 'Janvier', 'February' => 'Février', 'March' => 'Mars',
            'April' => 'Avril', 'May' => 'Mai', 'June' => 'Juin',
            'July' => 'Juillet', 'August' => 'Août', 'September' => 'Septembre',
            'October' => 'Octobre', 'November' => 'Novembre', 'December' => 'Décembre'
        ];
        return $mois[date('F', strtotime($date))];
    }
?>