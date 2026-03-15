<?php
    include 'entete.php';

    // 1. Données pour le graphique d'évolution mensuelle
    $dataMensuelle = getEvolutionMensuelle($conn);
    $labels = [];
    $valeurs = [];
    $nom_mois = ["01"=>"Janvier", "02"=>"Février", "03"=>"Mars", "04"=>"Avril", "05"=>"Mai", "06"=>"Juin", 
                 "07"=>"Juil", "08"=>"Août", "09"=>"Septembre", "10"=>"Octobre", "11"=>"Novembre", "12"=>"Décembre"];

    foreach($dataMensuelle as $row) {
        $labels[] = $nom_mois[$row['mois_num']] ?? 'Inconnu';
        $valeurs[] = (float)$row['total_vente'];
    }

    // 2. Données pour le graphique par catégorie
    $repartition = getRepartitionParCategorie($conn);
    $catLabels = [];
    $catValues = [];
    foreach($repartition as $row) {
        $catLabels[] = $row['nom_categorie'];
        $catValues[] = (float)$row['total'];
    }

    // 3. Données pour le graphique par Pays
    $stmtPays = $conn->prepare("
        SELECT c.pays, SUM(t.prix_prestation) as total 
        FROM client c 
        JOIN tache t ON c.id_client = t.id_client 
        GROUP BY c.pays 
        ORDER BY total DESC
    ");
    $stmtPays->execute();
    $dataPays = $stmtPays->fetchAll();

    $paysLabels = [];
    $paysValues = [];
    foreach($dataPays as $row) {
        $paysLabels[] = !empty($row['pays']) ? $row['pays'] : 'Inconnu';
        $paysValues[] = (float)$row['total'];
    }
?>

<style>
    /* Verrouillage du Header et du contenu */
    .top-header {
        margin-left: 280px !important;
        width: calc(100% - 280px) !important;
        left: 0 !important;
        transition: none !important;
    }

    .main-content {
        margin-left: 280px !important;
        width: calc(100% - 280px) !important;
        opacity: 0;
        animation: fadeIn 0.3s forwards;
    }

    @keyframes fadeIn { to { opacity: 1; } }

    /* Stabilisation des conteneurs de graphiques */
    #revenueChart, #categoryChart, #countryChart {
        min-height: 250px !important;
        max-height: 300px !important;
        width: 100% !important;
    }

    .card { border-radius: 12px; }
    .card-body { position: relative; overflow: hidden; }

    @media (max-width: 991.98px) {
        .top-header, .main-content {
            margin-left: 0 !important;
            width: 100% !important;
        }
    }
</style>

<div class="container-fluid">
    <h2 class="fw-bold mb-4">Tableau de bord <span class="text-muted small" style="font-size: 0.5em;">SOLOPROFIT</span></h2>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success text-white h-100">
                <div class="card-body">
                    <h6 class="text-uppercase small fw-bold opacity-75">Revenus Totaux</h6>
                    <?php $ca = getTotalCA($conn); ?>
                    <h3 class="mb-0"><?= number_format($ca, 0, '.', ' ') . ' Ar'; ?></h3>
                    <i class="fa fa-arrow-up float-end opacity-25" style="font-size: 2rem; margin-top: -30px;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-danger text-white h-100">
                <div class="card-body">                     
                    <h6 class="text-uppercase small fw-bold opacity-75">Dépenses Ressources</h6>
                    <?php $ta = getTotalAchats($conn); ?>
                    <h3 class="mb-0"><?= number_format($ta, 0, '.', ' ') . ' Ar'; ?></h3>
                    <i class="fa fa-shopping-cart float-end opacity-25" style="font-size: 2rem; margin-top: -30px;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-primary text-white h-100">
                <div class="card-body">
                    <h6 class="text-uppercase small fw-bold opacity-75">Bénéfice Net</h6>
                    <?php $b = getBenefice($conn); ?>
                    <h3 class="mb-0"><?= number_format($b, 0, '.', ' ') . ' Ar'; ?></h3>
                    <i class="fa fa-wallet float-end opacity-25" style="font-size: 2rem; margin-top: -30px;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="row g-2">
                <div class="col-12">
                    <div class="card border-0 shadow-sm border-start border-warning border-4">
                        <div class="card-body py-2 px-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase mb-0 small fw-bold text-muted">Missions en cours</h6>
                                    <h4 class="mb-0 fw-bold text-dark"><?= getMissionsEnCours($conn) ?></h4>
                                </div>
                                <i class="fa fa-spinner fa-spin text-warning opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card border-0 shadow-sm border-start border-success border-4">
                        <div class="card-body py-2 px-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase mb-0 small fw-bold text-muted">Terminées</h6>
                                    <h4 class="mb-0 fw-bold text-dark"><?= getMissionsTerminees($conn) ?></h4>
                                </div>
                                <i class="fa fa-check-circle text-success opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold text-dark"><i class="fa fa-chart-line me-2 text-success"></i>Évolution des revenus (Ar)</h6>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold text-dark"><i class="fa fa-chart-pie me-2 text-warning"></i>Par Catégorie</h6>
                </div>
                <div class="card-body d-flex align-items-center">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4 g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold text-dark"><i class="fa fa-globe me-2 text-info"></i>Revenus par Pays</h6>
                </div>
                <div class="card-body">
                    <canvas id="countryChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark">Missions récentes</h6>
                    <a href="tache.php" class="btn btn-sm btn-light text-primary">Voir</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <tbody>
                            <?php foreach(getDernieresMissions($conn) as $m): ?>
                            <tr>
                                <td class="ps-3 py-3">
                                    <span class="fw-bold d-block"><?= htmlspecialchars($m['titre']) ?></span>
                                    <small class="text-muted"><?= htmlspecialchars($m['nom_client']) ?></small>
                                </td>
                                <td class="text-end fw-bold text-success pe-3">
                                    <?= number_format($m['prix_prestation'], 0, '.', ' ') . ' Ar'; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark">Achats récents</h6>
                    <a href="achat.php" class="btn btn-sm btn-light text-danger">Voir</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <tbody>
                            <?php foreach(getDerniersAchats($conn) as $a): ?>
                            <tr>
                                <td class="ps-3 py-3">
                                    <span class="fw-bold d-block"><?= htmlspecialchars($a['nom_ressource']) ?></span>
                                    <small class="text-muted"><?= date('d/m/Y', strtotime($a['date_achat'])) ?></small>
                                </td>
                                <td class="text-end fw-bold text-danger pe-3">
                                    - <?= number_format($a['prix'], 0, '.', ' ') . ' Ar'; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            
            // 1. Évolution Mensuelle
            new Chart(document.getElementById('revenueChart'), {
                type: 'line',
                data: {
                    labels: <?= json_encode($labels) ?>,
                    datasets: [{
                        label: 'Revenus (Ar)',
                        data: <?= json_encode($valeurs) ?>,
                        borderColor: '#198754',
                        backgroundColor: 'rgba(25, 135, 84, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });

            // 2. Par Catégorie
            new Chart(document.getElementById('categoryChart'), {
                type: 'doughnut',
                data: {
                    labels: <?= json_encode($catLabels) ?>,
                    datasets: [{
                        data: <?= json_encode($catValues) ?>,
                        backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
                }
            });

            // 3. Par Pays (Horizontal Bar)
            new Chart(document.getElementById('countryChart'), {
                type: 'bar',
                data: {
                    labels: <?= json_encode($paysLabels) ?>,
                    datasets: [{
                        label: 'Total Ar',
                        data: <?= json_encode($paysValues) ?>,
                        backgroundColor: '#36b9cc',
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    plugins: { legend: { display: false } },
                    scales: { x: { beginAtZero: true } }
                }
            });

        }, 200); 
    });
</script>

<?php include 'pied.php'; ?>