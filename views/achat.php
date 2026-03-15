<?php 
    // 1. TRAITEMENTS (Avant tout HTML pour éviter l'erreur "Headers already sent")
    include_once '../model/function.php';
    include_once '../config/conn.php';
    $config = getParametres($conn);

    // Action : Marquer tout comme lu
    if (isset($_GET['read_all'])) {
        $conn->query("UPDATE notification SET lu = 1");
        header("Location: achat.php?success=Notifications lues");
        exit();
    }

    // Paramètres de recherche et pagination
    $search = $_GET['search'] ?? '';
    $date_debut = $_GET['date_debut'] ?? '';
    $date_fin = $_GET['date_fin'] ?? '';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = 10;
    $offset = ($page - 1) * $limit;

    // Logique Export Excel
    if (isset($_GET['export_excel'])) {
        $all_achats = getAchatsPagines($conn, $search, $date_debut, $date_fin, 99999, 0);
        $filename = "Achats_Soloprofit_" . date('d-m-Y') . ".csv";
        
        ob_clean();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8
        
        fputcsv($output, ['Date Achat', 'Ressource', 'Quantité', 'Prix Unitaire', 'Prix Total'], ';');
        foreach ($all_achats as $a) {
            fputcsv($output, [
                $a['date_achat'], 
                $a['nom_ressource'], 
                $a['quantite'], 
                $a['prix_unitaire'],  
                $a['prix'],  
            ], ';');
        }
        fclose($output);
        exit();
    }

    // 2. RÉCUPÉRATION DES DONNÉES
    $achats = getAchatsPagines($conn, $search, $date_debut, $date_fin, $limit, $offset);
    $totalAchats = countTotalAchats($conn, $search, $date_debut, $date_fin);
    $totalPages = ceil($totalAchats / $limit);
    $ressources = getRessources($conn);

    // 3. AFFICHAGE
    include 'entete.php'; 
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Gestion d'achat des Ressources</h2>
            <p class="text-muted small mb-0">Historique et gestion des stocks de <strong>Soloprofit</strong>.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="print_achat.php?search=<?= urlencode($search) ?>&date_debut=<?= $date_debut ?>&date_fin=<?= $date_fin ?>" target="_blank" class="btn btn-outline-secondary btn-sm shadow-sm px-3">
                <i class="fa fa-file-pdf me-2"></i>PDF
            </a>
            <a href="?export_excel=1&search=<?= urlencode($search) ?>&date_debut=<?= $date_debut ?>&date_fin=<?= $date_fin ?>" class="btn btn-outline-success btn-sm shadow-sm px-3">
                <i class="fa fa-file-excel me-2"></i>Excel
            </a>
            <button class="btn btn-warning btn-sm shadow-sm px-3 text-white fw-bold" data-bs-toggle="modal" data-bs-target="#modalAjoutAchat">
                <i class="fa fa-plus-circle me-2"></i>Nouvel Achat
            </button>
        </div>
    </div>

    <?php if (isset($_GET['success'])) : ?>
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show">
            <i class="fa fa-check-circle me-2"></i><?= htmlspecialchars($_GET['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Recherche</label>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Nom de la ressource..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Du (Date début)</label>
                    <input type="date" name="date_debut" class="form-control form-control-sm" value="<?= htmlspecialchars($date_debut) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Au (Date fin)</label>
                    <input type="date" name="date_fin" class="form-control form-control-sm" value="<?= htmlspecialchars($date_fin) ?>">
                </div>
                <div class="col-md-2 d-grid gap-2">
                    <button type="submit" class="btn btn-primary px-3"><i class="fa fa-filter me-2"></i>Filtrer</button>
                    <a href="achat.php" class="btn btn-light border px-3"><i class="fa fa-refresh me-2"></i>Réinitialiser</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="card-title mb-0 fw-bold text-success"><i class="fa fa-list me-2"></i>Liste des Achats</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Date d'achat</th>
                            <th>Ressource / Article</th>                           
                            <th>Quantité</th>
                            <th>P.U</th>
                            <th>Prix Total</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($achats)): ?>
                            <tr><td colspan="6" class="text-center py-4 text-muted">Aucun achat enregistré.</td></tr>
                        <?php else: ?>
                            <?php foreach($achats as $achat) : ?>
                                <tr>
                                    <td class="ps-4 text-muted small"><?= date('d/m/Y H:i', strtotime($achat['date_achat'])) ?></td>
                                    <td><i class="fa fa-cube me-2 text-secondary"></i><?= htmlspecialchars($achat['nom_ressource']) ?></td>
                                    <td class="fw-bold"><?= $achat['quantite'] ?> <small class="text-muted"><?= $achat['unite'] ?? '' ?></small></td>
                                    <td class="text-muted fw-bold"><?= number_format($achat['prix_unitaire'], 0, ',', ' '). 'Ar' ?></td>
                                    <td class="text-danger fw-bold"><?= number_format($achat['prix'], 0, ',', ' '). 'Ar' ?></td>
                                    <td class="text-center">
                                        <a href="../model/delete_achat.php?id=<?= $achat['id_achat'] ?>" class="btn btn-link text-danger p-0" onclick="return confirm('Supprimer cet achat ?')"><i class="fa fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if ($totalPages > 1) : ?>
    <nav class="mt-4">
        <ul class="pagination pagination-sm justify-content-center">
            <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<div class="modal fade" id="modalAjoutAchat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title fw-bold"><i class="fa fa-shopping-cart me-2"></i>Panier d'achat</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="../model/ajout_achat.php" method="POST">
                <div class="modal-body p-4">
                    <div id="panier-achat">
                        <div class="row g-3 border-bottom pb-3 mb-3 item-achat">
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">RESSOURCE</label>
                                <select name="id_ressource[]" class="form-select select-ressource" required onchange="updateInfo(this)">
                                    <option value="">Choisir...</option>
                                    <?php foreach($ressources as $res): ?>
                                        <option value="<?= $res['id_ressource'] ?>" 
                                                data-prix="<?= $res['prix_unitaire'] ?>" 
                                                data-unite="<?= $res['unite'] ?>">
                                            <?= $res['nom_ressource'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold small text-muted">UNITÉ</label>
                                <input type="text" name="unite[]" class="form-control bg-light input-unite" readonly>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">P.U</label>
                                <div class="input-group">
                                    <input type="number" name="prix_unitaire[]" class="form-control input-pu" oninput="calculerTotal(this)" readonly>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold small text-muted">QTÉ</label>
                                <input type="number" name="quantite[]" class="form-control input-qte" value="1" min="1" oninput="calculerTotal(this)" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold small text-muted">TOTAL</label>
                                <input type="number" name="prix_total[]" class="form-control bg-light input-total" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" class="btn btn-outline-success btn-sm mt-2" onclick="ajouterLigne()">
                        <i class="fa fa-plus me-1"></i> Ajouter une autre ressource
                    </button>
                </div>

                <div class="modal-footer bg-light">
                    <div class="me-auto fw-bold fs-5">TOTAL : <span id="grand-total" class="text-danger">0</span></div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning text-white px-4 fw-bold shadow-sm">Valider l'achat</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Fonction pour gérer les options grisées (déjà sélectionnées)
    function gererOptionsGrisees() {
        const tousLesSelects = document.querySelectorAll('.select-ressource');
        const valeursSelectionnees = Array.from(tousLesSelects)
            .map(s => s.value)
            .filter(v => v !== "");

        tousLesSelects.forEach(select => {
            const options = select.querySelectorAll('option');
            options.forEach(option => {
                if (option.value !== "") {
                    // Si l'option est sélectionnée dans UN AUTRE select, on la grise
                    const estDejaChoisiAilleurs = valeursSelectionnees.includes(option.value) && select.value !== option.value;
                    option.disabled = estDejaChoisiAilleurs;
                    option.style.color = estDejaChoisiAilleurs ? "#ccc" : "";
                }
            });
        });
    }

    function updateInfo(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const row = selectElement.closest('.row');
        if(selectedOption.value !== "") {
            const prix = selectedOption.getAttribute('data-prix');
            const unite = selectedOption.getAttribute('data-unite');
            row.querySelector('.input-pu').value = prix;
            row.querySelector('.input-unite').value = unite;
            calculerTotal(selectElement);
        } else {
            row.querySelector('.input-pu').value = "";
            row.querySelector('.input-unite').value = "";
            row.querySelector('.input-total').value = 0;
            calculerGrandTotal();
        }
        // Appel de la fonction de grisement après changement
        gererOptionsGrisees();
    }

    function calculerTotal(element) {
        const row = element.closest('.row');
        const pu = parseFloat(row.querySelector('.input-pu').value) || 0;
        const qte = parseFloat(row.querySelector('.input-qte').value) || 0;
        row.querySelector('.input-total').value = (pu * qte).toFixed(0);
        calculerGrandTotal();
    }

    function calculerGrandTotal() {
        let grandTotal = 0;
        document.querySelectorAll('.input-total').forEach(input => {
            grandTotal += parseFloat(input.value) || 0;
        });
        document.getElementById('grand-total').innerText = new Intl.NumberFormat('fr-FR').format(grandTotal);
    }

    function ajouterLigne() {
        const panier = document.getElementById('panier-achat');
        const firstRow = document.querySelector('.item-achat');
        const newRow = firstRow.cloneNode(true);
        
        // Réinitialisation
        newRow.querySelectorAll('input').forEach(input => input.value = "");
        newRow.querySelector('.input-qte').value = 1;
        newRow.querySelector('select').selectedIndex = 0;
        
        // Bouton supprimer
        const deleteBtn = document.createElement('div');
        deleteBtn.className = 'col-12 text-end mt-1';
        deleteBtn.innerHTML = '<button type="button" class="btn btn-sm btn-link text-danger p-0 fw-bold" style="text-decoration:none;" onclick="this.closest(\'.item-achat\').remove(); calculerGrandTotal(); gererOptionsGrisees();"><i class="fa fa-times me-1"></i>Supprimer cette ligne</button>';
        newRow.appendChild(deleteBtn);
        
        panier.appendChild(newRow);
        
        // On grise les options sur la nouvelle ligne immédiatement
        gererOptionsGrisees();
    }

    document.querySelector('#modalAjoutAchat form').onsubmit = function() {
        // Validation basique
        return true;
    };
</script>

<?php include 'pied.php'; ?>