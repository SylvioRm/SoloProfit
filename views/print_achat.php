<?php
    include_once '../model/function.php';
    include_once '../config/conn.php';
    session_start();

    $search = $_GET['search'] ?? '';
    $date_debut = $_GET['date_debut'] ?? '';
    $date_fin = $_GET['date_fin'] ?? '';

    $achats = getAchatsPagines($conn, $search, $date_debut, $date_fin, 9999, 0);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport_Achats_<?= date('dmY') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print { .no-print { display: none !important; } }
        body { padding: 30px; }
        .header-print { border-bottom: 3px solid #ffc107; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="no-print mb-4">
        <button onclick="window.print()" class="btn btn-warning text-white">Imprimer le rapport d'achats</button>
    </div>

    <div class="header-print pb-2 d-flex justify-content-between align-items-center">
        <h2 class="fw-bold">ACHATS - SOLOPROFIT</h2>
        <div class="text-end small">
            Imprimé le : <?= date('d/m/Y H:i') ?><br>
            Période : <?= $date_debut ?: 'Début' ?> au <?= $date_fin ?: 'Fin' ?>
        </div>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Date</th>
                <th>Ressource</th>
                <th>Quantité</th>
                <th>Prix Unitaire</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $grandTotal = 0; foreach($achats as $a): $grandTotal += $a['prix']; ?>
            <tr>
                <td><?= date('d/m/Y', strtotime($a['date_achat'])) ?></td>
                <td><?= $a['nom_ressource'] ?></td>
                <td><?= $a['quantite'] ?> <?= $a['unite'] ?></td>
                <td><?= $a['prix_unitaire']?></td>
                <td class="fw-bold"><?= $a['prix'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="table-dark">
                <td colspan="4" class="text-end fw-bold">GRAND TOTAL</td>
                <td class="fw-bold"><?= $grandTotal ?></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>