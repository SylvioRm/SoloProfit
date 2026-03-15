<?php
include '../config/conn.php';
include '../model/function.php';

if (!isset($_GET['id'])) {
    die("ID de mission manquant.");
}

$id_tache = (int)$_GET['id'];

// Récupération du format d'impression depuis les paramètres de Soloprofit
$config = getParametres($conn);
$format_impression = $config['format_impression'] ?? 'A4';

// Récupération des détails de la tâche avec client et catégorie
$query = "SELECT t.*, c.nom, c.prenom, c.adresse, c.telephone, c.email, cat.nom_categorie 
          FROM tache t 
          JOIN client c ON t.id_client = c.id_client 
          JOIN categorie cat ON t.id_categorie = cat.id_categorie 
          WHERE t.id_tache = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$id_tache]);
$t = $stmt->fetch();

if (!$t) die("Mission introuvable.");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche_Mission_<?= $id_tache ?></title>
    <link rel="stylesheet" href="../public/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    /* STYLE A4 OPTIMISÉ */
        body { background: #f4f7f6; font-family: 'Inter', 'Segoe UI', sans-serif; color: #444; }
        .print-container { 
            max-width: 850px; margin: 30px auto; background: white; 
            padding: 50px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-radius: 12px; 
        }
        
        .header-gradient { 
            background: linear-gradient(135deg, #198754 0%, #0a4d31 100%); 
            color: white; padding: 40px; border-radius: 10px; margin: -50px -50px 40px -50px;
        }

        /* Style des infos de contact dans le header */
        .header-contact-info p { font-size: 0.85rem; margin-bottom: 2px; opacity: 0.9; }
        .header-contact-info i { width: 18px; opacity: 0.8; }

        /* Cartes d'information Client/Catégorie */
        .info-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #198754;
            height: 100%;
        }
        .info-label { 
            font-size: 0.75rem; font-weight: 800; color: #888; 
            text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; 
        }
        .info-value { font-size: 1.1rem; color: #2d3436; font-weight: 600; }

        /* Table des prestations */
        .table-custom { border-radius: 8px; overflow: hidden; border: none !important; }
        .table-custom thead { background: #e9ecef; color: #495057; text-transform: uppercase; font-size: 0.8rem; }
        .table-custom td { padding: 15px !important; vertical-align: middle; }
        
        /* Boite de total */
        .total-box { 
            background: #198754; color: white; padding: 25px; 
            border-radius: 12px; display: inline-block; min-width: 250px;
        }
        .total-box .info-label { color: rgba(255,255,255,0.7); }
        .total-box .h3 { font-size: 2rem; letter-spacing: -1px; }

        .stamp-area { 
            height: 100px; border: 1px dashed #ccc; width: 180px; 
            margin: 10px auto; border-radius: 8px; background: #fafafa;
        }

        @media print {
            body { background: white !important; }
            .no-print { display: none !important; }
            .header-gradient { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .total-box { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }

        /* CONFIGURATION RÉELLE TICKET 80mm */
        <?php if($format_impression === 'Ticket'): ?>
        <style>
            @media print {
                @page { 
                    size: 80mm auto; /* FORCE la largeur du papier à 80mm */
                    margin: 0; 
                }
                body { 
                    background: white !important; 
                    margin: 0; 
                    padding: 0; 
                    width: 80mm; /* Force le corps à la largeur du ticket */
                }
                .no-print { display: none !important; }
            }

            /* Style pour l'écran ET l'impression */
            .print-container { 
                width: 80mm !important; 
                max-width: 80mm !important; 
                padding: 5mm !important; 
                margin: 0 auto !important; 
                box-shadow: none !important; 
                font-size: 12px !important;
                border: none !important;
            }
            
            .header-gradient { 
                background: none !important; 
                color: black !important; 
                margin: 0 !important; 
                padding: 5px 0 !important; 
                border-bottom: 2px solid #000 !important; 
            }
            .header-gradient h2, .header-gradient h4, .header-gradient p { color: black !important; text-align: center !important; }
            .d-flex { flex-direction: column !important; align-items: center !important; }
            .col-6 { width: 100% !important; text-align: left !important; margin-bottom: 10px !important; }
            .text-end { text-align: left !important; }
            .table-custom thead { display: none !important; }
            .table-custom td { display: block !important; width: 100% !important; border: none !important; padding: 2px 0 !important; }
            .total-box { text-align: center !important; border: 1px dashed #000 !important; background: none !important; padding: 10px !important; }
            .alert, hr, .stamp-area { display: none !important; }
            .info-value { font-size: 13px !important; margin-bottom: 5px !important; }
        </style>
        <?php endif; ?>
    </style>
</head>
<body onload="window.print()">

<div class="container my-3 no-print text-center">
    <button onclick="window.print()" class="btn btn-success px-4 shadow">
        <i class="fa fa-print me-2"></i>Imprimer (Format: <?= $format_impression ?>)
    </button>
    <a href="tache.php" class="btn btn-light border px-4 ms-2">Retour</a>
</div>

<div class="print-container">
    <div class="header-gradient d-flex justify-content-between align-items-center">
        <div>
            <h1 class="fw-bold mb-0" style="letter-spacing: 2px;">SOLOPROFIT</h1>
            <p class="mb-0 fw-light" style="font-size: 1.2rem; opacity: 0.8;">Rapport de Mission</p>
        </div>
        
        <div class="header-contact-info border-start border-white border-opacity-25 ps-4">
            <p><i class="fa fa-phone me-2"></i> <?= $config['telephone'] ?></p>
            <p><i class="fa fa-envelope me-2"></i> <?= $config['email'] ?></p>
            <p><i class="fa fa-map-marker-alt me-2"></i> <?= $config['adresse'] ?>, <?= $config['pays'] ?></p>
        </div>

        <div class="text-end bg-opacity-10 p-3 rounded">
            <div class="info-label text-white-50 mb-0">MISSION N°</div>
            <h4 class="fw-bold mb-0"><?= str_pad($t['id_tache'], 5, '0', STR_PAD_LEFT) ?></h4>
            <p class="mb-0 small opacity-75">Émis le : <?= date('d/m/Y') ?></p>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-6">
            <div class="info-card">
                <div class="info-label">Destinataire / Client</div>
                <div class="info-value text-uppercase"><?= $t['nom'] ?> <?= $t['prenom'] ?></div>
                <div class="text-muted small"><i class="fa fa-phone fa-xs"></i> <?= $t['telephone'] ?></div>
            </div>
        </div>
        <div class="col-6">
            <div class="info-card" style="border-left-color: #0dcaf0;">
                <div class="info-label">Catégorie de Service</div>
                <div class="info-value"><?= $t['nom_categorie'] ?></div>
                <div class="text-muted small">Prestation professionnelle</div>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <div class="info-label ml-2">Détails des prestations</div>
        <table class="table table-custom shadow-sm">
            <thead>
                <tr>
                    <th style="width: 70%">Description</th>
                    <th class="text-end">Montant</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="fw-bold text-dark fs-5"><?= htmlspecialchars($t['titre']) ?></div>
                        <div class="text-muted small">
                            <i class="fa fa-calendar-alt me-1"></i> 
                            Période : <?= date('d/m/Y', strtotime($t['date_debut'])) ?> au <?= date('d/m/Y', strtotime($t['date_fin'])) ?>
                        </div>
                    </td>
                    <td class="text-end align-middle fw-bold fs-4 text-dark">
                        <?= number_format($t['prix_prestation'], 2, '.', ' ') ?> <small class="fs-6 fw-normal text-muted">MGA</small>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="text-end mt-4">
        <div class="total-box shadow">
            <div class="info-label">NET À PAYER</div>
            <div class="h3 fw-bold mb-0"><?= number_format($t['prix_prestation'], 2, '.', ' ') ?> MGA</div>
        </div>
    </div>

    <?php if($format_impression === 'A4'): ?>
    <div class="row mt-5 pt-5">
        <div class="col-6 text-center">
            <p class="fw-bold mb-4">Signature Client</p>
            <div class="stamp-area"></div>
        </div>
        <div class="col-6 text-center">
            <p class="fw-bold mb-4">Cachet Soloprofit</p>
            <div class="stamp-area"></div>
        </div>
    </div>
    <?php else: ?>
    <div class="text-center mt-4">
        <p>*** Merci de votre confiance ***</p>
    </div>
    <?php endif; ?>

    <div class="mt-5 text-center text-muted small border-top pt-2">
        Soloprofit &bull; <?= date('Y') ?>
    </div>
</div>

</body>
</html>