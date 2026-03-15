<?php
include_once '../config/conn.php';
session_start();

$search = $_GET['search'] ?? '';
$filter_pays = $_GET['filter_pays'] ?? '';

$query = "SELECT * FROM client WHERE 1";
$params = [];

if (!empty($search)) {
    $query .= " AND (nom LIKE ? OR prenom LIKE ? OR telephone LIKE ? OR email LIKE ?)";
    $searchTerm = "%$search%";
    $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
}
if (!empty($filter_pays)) {
    $query .= " AND pays = ?";
    $params[] = $filter_pays;
}

$stmt = $conn->prepare($query . " ORDER BY nom ASC");
$stmt->execute($params);
$clients = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste_Clients_Soloprofit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print { .no-print { display: none !important; } }
        body { padding: 40px; background: white; }
        .report-header { border-bottom: 2px solid #198754; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="no-print text-end mb-4">
        <button onclick="window.print()" class="btn btn-primary">Imprimer en PDF</button>
    </div>

    <div class="report-header d-flex justify-content-between align-items-end pb-2">
        <div>
            <h1 class="text-success fw-bold mb-0">SOLOPROFIT</h1>
            <p class="text-muted mb-0">Annuaire des Clients</p>
        </div>
        <div class="text-end">
            <p class="mb-0">Filtre : <?= $filter_pays ?: 'Tous les pays' ?></p>
            <p class="small text-muted">Date : <?= date('d/m/Y') ?></p>
        </div>
    </div>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Nom & Prénom</th>
                <th>Pays</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Adresse</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($clients as $c): ?>
            <tr>
                <td class="fw-bold"><?= strtoupper($c['nom']) ?> <?= $c['prenom'] ?></td>
                <td><?= $c['pays'] ?></td>
                <td><?= $c['telephone'] ?></td>
                <td><?= $c['email'] ?></td>
                <td><?= $c['adresse'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="mt-4 small text-muted">
        Nombre total de clients : <?= count($clients) ?>
    </div>
</body>
</html>