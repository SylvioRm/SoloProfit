<?php
    include_once '../model/function.php';
    include_once '../config/conn.php';
    session_start();

    // Récupération des filtres
    $search = $_GET['search'] ?? '';
    $date_debut = $_GET['date_debut'] ?? '';
    $date_fin = $_GET['date_fin'] ?? '';

    // Données filtrées (limite haute pour tout avoir)
    $consos = getConsommationsPaginees($conn, $search, $date_debut, $date_fin, 5000, 0);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Journal_Consommations_<?= date('dmY') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Cette section gère ce qui se passe à l'écran VS à l'impression */
        @media print {
            .no-print { 
                display: none !important; 
            }
            body { 
                padding: 0 !important; 
                background-color: white !important; 
            }
            .container { 
                max-width: 100% !important; 
                width: 100% !important; 
                box-shadow: none !important;
                margin: 0 !important;
                padding: 0 !important;
            }
        }
        
        body { background-color: #f8f9fa; padding: 30px; }
        .report-header { border-bottom: 2px solid #198754; margin-bottom: 30px; padding-bottom: 10px; }
        .table thead { background-color: #f2f2f2 !important; }
    </style>
</head>
<body>

    <div class="container bg-white p-5 shadow-sm">
        
        <div class="d-flex justify-content-between align-items-center no-print mb-4 pb-3 border-bottom">
            <a href="consommation.php" class="btn btn-outline-secondary">
                <i class="fa fa-arrow-left"></i> Retour à l'application
            </a>
            <button onclick="window.print()" class="btn btn-success">
                <i class="fa fa-print"></i> Lancer l'impression / PDF
            </button>
        </div>

        <div class="report-header d-flex justify-content-between align-items-end">
            <div>
                <h1 class="text-success fw-bold mb-0">SOLOPROFIT</h1>
                <p class="text-muted mb-0">Rapport de consommation des ressources</p>
            </div>
            <div class="text-end">
                <p class="mb-1 fw-bold">Date : <?= date('d/m/Y') ?></p>
                <?php if($date_debut && $date_fin): ?>
                    <span class="badge bg-light text-dark border">
                        Période : <?= date('d/m/Y', strtotime($date_debut)) ?> au <?= date('d/m/Y', strtotime($date_fin)) ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <table class="table table-bordered align-middle mt-4">
            <thead>
                <tr>
                    <th style="width: 15%;">Date</th>
                    <th style="width: 30%;">Ressource / Article</th>
                    <th style="width: 40%;">Mission / Tâche</th>
                    <th style="width: 15%;" class="text-center">Quantité</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($consos)): ?>
                    <tr><td colspan="4" class="text-center py-4">Aucune donnée trouvée.</td></tr>
                <?php else: ?>
                    <?php foreach($consos as $c): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($c['date_utilisation'])) ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($c['nom_ressource']) ?></td>
                        <td><?= htmlspecialchars($c['nom_tache']) ?></td>
                        <td class="text-center"><?= $c['quantite_utilisee'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="mt-5 pt-3 border-top d-flex justify-content-between text-muted small">
            <span>Généré par Soloprofit v1.0</span>
            <span>Page 1 / 1</span>
        </div>
    </div>

</body>
</html>