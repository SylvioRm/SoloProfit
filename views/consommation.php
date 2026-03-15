<?php 
    include_once '../model/function.php'; // On l'inclut ici car on en a besoin avant l'entete
    include_once '../config/conn.php'; 

    // 2. LOGIQUE D'EXPORTATION (DOIT ÊTRE AVANT L'ENTETE)
    if (isset($_GET['export_excel'])) {
        $search = $_GET['search'] ?? '';
        $date_debut = $_GET['date_debut'] ?? '';
        $date_fin = $_GET['date_fin'] ?? '';
        
        // On récupère les données sans limite de pagination
        $all_consos = getConsommationsPaginees($conn, $search, $date_debut, $date_fin, 999999, 0);
        
        $filename = "Consommations_Soloprofit_" . date('d-m-Y') . ".csv";
        
        // Nettoyage du tampon de sortie pour éviter d'envoyer des espaces vides accidentels
        ob_clean(); 

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);
        
        $output = fopen('php://output', 'w');
        // Ajout du BOM pour qu'Excel reconnaisse l'UTF-8 immédiatement
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); 
        
        fputcsv($output, ['Date', 'Ressource', 'Mission', 'Quantité'], ';');
        
        foreach ($all_consos as $row) {
            fputcsv($output, [
                date('d/m/Y', strtotime($row['date_utilisation'])),
                $row['nom_ressource'],
                $row['nom_tache'],
                $row['quantite_utilisee']
            ], ';');
        }
        fclose($output);
        exit(); // On arrête tout ici pour ne pas charger le reste de la page
    }

    // 3. AFFICHAGE NORMAL DE LA PAGE (SEULEMENT SI PAS D'EXPORT)
    include 'entete.php'; 

    // Paramètres pour le reste de la page
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $date_debut = isset($_GET['date_debut']) ? $_GET['date_debut'] : '';
    $date_fin = isset($_GET['date_fin']) ? $_GET['date_fin'] : '';
    
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = 10;
    $offset = ($page - 1) * $limit;

    // Logique d'exportation Excel (doit être placée avant tout rendu HTML)
    if (isset($_GET['export_excel'])) {
        // On récupère TOUTES les données filtrées (sans limite de pagination)
        $all_consos = getConsommationsPaginees($conn, $search, $date_debut, $date_fin, 999999, 0);
        
        $filename = "Consommations_Soloprofit_" . date('d-m-Y') . ".csv";
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);
        
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM pour UTF-8
        fputcsv($output, ['Date', 'Ressource', 'Mission', 'Quantité'], ';');
        
        foreach ($all_consos as $row) {
            fputcsv($output, [
                date('d/m/Y', strtotime($row['date_utilisation'])),
                $row['nom_ressource'],
                $row['nom_tache'],
                $row['quantite_utilisee']
            ], ';');
        }
        fclose($output);
        exit();
    }

    // Données pour le tableau
    $consommations = getConsommationsPaginees($conn, $search, $date_debut, $date_fin, $limit, $offset);
    $totalConsos = countTotalConsommations($conn, $search, $date_debut, $date_fin);
    $totalPages = ceil($totalConsos / $limit);
    $totalDepenses = getTotalDepensesConsommees($conn);
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Journal des Ressources</h2>
            <p class="text-muted">Historique des consommations et fournitures utilisées.</p>
        </div>
        <div>
            <!-- <div class="d-flex gap-2">
                <div class="card border-0 shadow-sm px-3 py-2 bg-white">
                    <span class="small text-muted text-uppercase fw-bold">Dépense Totale : </span>
                    <span class="fw-bold text-danger"><?= number_format($totalDepenses, 0, '.', ' ') ?> Ar</span>
                </div>
            </div> -->
            <div class="d-flex gap-2">
                <a href="print_consommation.php?search=<?= urlencode($search) ?>&date_debut=<?= $date_debut ?>&date_fin=<?= $date_fin ?>" 
                    target="_blank" 
                    class="btn btn-secondary shadow-sm">
                    <i class="fa fa-file-pdf me-2"></i> PDF
                </a>
                    
                <a href="?export_excel=1&search=<?= $search ?>&date_debut=<?= $date_debut ?>&date_fin=<?= $date_fin ?>" 
                    class="btn btn-success shadow-sm">
                    <i class="fa fa-file-excel me-2"></i> Excel
                </a>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-uppercase">Recherche</label>
                    <input type="text" name="search" class="form-control" placeholder="Ressource ou tâche..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Du (Date début)</label>
                    <input type="date" name="date_debut" class="form-control" value="<?= htmlspecialchars($date_debut) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Au (Date fin)</label>
                    <input type="date" name="date_fin" class="form-control" value="<?= htmlspecialchars($date_fin) ?>">
                </div>
                <div class="col-md-2 d-grid gap-2">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filtrer</button>
                    <a href="consommation.php" class="btn btn-light border"><i class="fa fa-refresh"></i> Réinitialiser</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between">
            <h5 class="card-title mb-0 fw-bold text-success"><i class="fa fa-history me-2"></i>Détails des utilisations</h5>
            <span class="badge bg-light text-dark border"><?= $totalConsos ?> résultat(s)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Ressource / Article</th>
                            <th>Mission concernée</th>
                            <th class="text-center">Quantité/Unité</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($consommations)): ?>
                            <tr><td colspan="5" class="text-center py-5 text-muted">Aucune donnée trouvée pour cette période.</td></tr>
                        <?php else: ?>
                            <?php foreach($consommations as $c): ?>
                            <tr>
                                <td class="ps-4 small text-muted">
                                    <?= date('d/m/Y', strtotime($c['date_utilisation'])) ?>
                                </td>
                                <td>
                                    <div class="fw-bold text-primary"><i class="fa fa-box-open text-muted me-2"></i><?= htmlspecialchars($c['nom_ressource']) ?></div>
                                </td>
                                <td>
                                    <div class="text-dark small"><i class="fa fa-briefcase text-muted me-2"></i><?= htmlspecialchars($c['nom_tache']) ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-dark px-3"><?= $c['quantite_utilisee'] ?> <?= $c['unite'] ?></span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-light border" title="Détails"><i class="fa fa-info-circle"></i></button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if($totalPages > 1): ?>
        <div class="card-footer bg-white py-3">
            <nav>
                <ul class="pagination pagination-sm mb-0 justify-content-center">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&date_debut=<?= $date_debut ?>&date_fin=<?= $date_fin ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.querySelector('form').onsubmit = function() {
        let debut = document.querySelector('input[name="date_debut"]').value;
        let fin = document.querySelector('input[name="date_fin"]').value;
        if(debut && fin && debut > fin) {
            alert("La date de début ne peut pas être supérieure à la date de fin.");
            return false;
        }
    };
</script>

<?php include 'pied.php'; ?>