<?php
include_once '../config/conn.php';
include_once '../model/function.php';

// --- 1. LOGIQUE EXPORT EXCEL (Doit être avant tout HTML) ---
if (isset($_GET['export_excel'])) {
    $search = $_GET['search'] ?? '';
    $filter_pays = $_GET['filter_pays'] ?? '';
    
    $query = "SELECT * FROM client WHERE 1";
    $params = [];
    if (!empty($search)) {
        $query .= " AND (nom LIKE ? OR prenom LIKE ? OR telephone LIKE ? OR email LIKE ?)";
        $term = "%$search%";
        $params = array_merge($params, [$term, $term, $term, $term]);
    }
    if (!empty($filter_pays)) {
        $query .= " AND pays = ?";
        $params[] = $filter_pays;
    }

    $stmtEx = $conn->prepare($query . " ORDER BY nom ASC");
    $stmtEx->execute($params);
    $all_clients = $stmtEx->fetchAll();

    $filename = "Clients_Soloprofit_" . date('dmY') . ".csv";
    ob_clean();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8 pour Excel
    fputcsv($output, ['Nom', 'Prénom', 'Pays', 'Téléphone', 'Adresse', 'Email'], ';');
    
    foreach ($all_clients as $c) {
        fputcsv($output, [$c['nom'], $c['prenom'], $c['pays'], $c['telephone'], $c['adresse'], $c['email']], ';');
    }
    fclose($output);
    exit();
}

include 'entete.php';

// --- 2. CONFIGURATION PAGINATION ET FILTRES ---
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_pays = isset($_GET['filter_pays']) ? $_GET['filter_pays'] : '';

$query_base = " FROM client WHERE 1";
$params = [];

if (!empty($search)) {
    $query_base .= " AND (nom LIKE ? OR prenom LIKE ? OR telephone LIKE ? OR email LIKE ?)";
    $searchTerm = "%$search%";
    $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
}
if (!empty($filter_pays)) {
    $query_base .= " AND pays = ?";
    $params[] = $filter_pays;
}

// Compter total
$stmtCount = $conn->prepare("SELECT COUNT(*) " . $query_base);
$stmtCount->execute($params);
$totalClients = $stmtCount->fetchColumn();
$totalPages = ceil($totalClients / $limit);

// Récupérer données
$stmt = $conn->prepare("SELECT * " . $query_base . " ORDER BY id_client DESC LIMIT $limit OFFSET $offset");
$stmt->execute($params);
$Clients = $stmt->fetchAll();
?>

<div class="container-fluid">
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
            <i class="fa fa-check-circle me-2"></i><?= htmlspecialchars($_GET['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
            <i class="fa fa-exclamation-triangle me-2"></i><?= htmlspecialchars($_GET['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Gestion des Clients</h2>
            <p class="text-muted small mb-0">Gérez vos contacts et coordonnées <strong>Soloprofit</strong>.</p>
        </div>        
        <div class="d-flex gap-2">
            <a href="print_client.php?search=<?= urlencode($search) ?>&filter_pays=<?= urlencode($filter_pays) ?>" target="_blank" class="btn btn-secondary shadow-sm px-4">
                <i class="fa fa-print me-2"></i>PDF
            </a>
            <a href="?export_excel=1&search=<?= urlencode($search) ?>&filter_pays=<?= urlencode($filter_pays) ?>" class="btn btn-outline-success shadow-sm px-4">
                <i class="fa fa-file-excel me-2"></i>Excel
            </a>
            <button class="btn btn-primary shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#modalAjoutClient">
                <i class="fa fa-user-plus me-2"></i>Nouveau
            </button>
        </div>    
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-uppercase text-muted">Recherche</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fa fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Nom, téléphone, email..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase text-muted">Pays</label>
                    <select name="filter_pays" class="form-select">
                        <option value="">Tous les pays</option>
                        <option value="Madagascar" <?= $filter_pays == 'Madagascar' ? 'selected' : '' ?>>Madagascar</option>
                        <option value="France" <?= $filter_pays == 'France' ? 'selected' : '' ?>>France</option>
                        <option value="USA" <?= $filter_pays == 'USA' ? 'selected' : '' ?>>USA</option>
                        <option value="Royaume-Uni" <?= $filter_pays == 'Royaume-Uni' ? 'selected' : '' ?>>Royaume-Uni</option>
                        <option value="Australie" <?= $filter_pays == 'Australie' ? 'selected' : '' ?>>Australie</option>
                        <option value="Canada" <?= $filter_pays == 'Canada' ? 'selected' : '' ?>>Canada</option>
                        <option value="Allemagne" <?= $filter_pays == 'Allemagne' ? 'selected' : '' ?>>Allemagne</option>
                        <option value="Emirats Arabes Unis" <?= $filter_pays == 'Emirats Arabes Unis' ? 'selected' : '' ?>>Émirats Arabes Unis</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary px-3"><i class="fa fa-filter me-2"></i>Filtrer</button>
                    <a href="client.php" class="btn btn-light border px-3"><i class="fa fa-refresh me-2"></i>Réinitialiser</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="card-title mb-0 fw-bold"><i class="fa fa-list me-2 text-success"></i>Liste des clients</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4">Identité</th>
                            <th>Pays</th>
                            <th>Téléphone</th>
                            <th>Adresse</th>
                            <th>Email</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($Clients)): ?>
                            <tr><td colspan="6" class="text-center p-5 text-muted">Aucun client trouvé.</td></tr>
                        <?php else: ?>
                            <?php foreach ($Clients as $Client): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-success bg-opacity-10 p-2 me-3 text-success text-center" style="width: 35px; height: 35px;"><i class="fa fa-user"></i></div>
                                            <div><span class="fw-bold d-block text-dark"><?= htmlspecialchars($Client['prenom'] . ' ' . strtoupper($Client['nom'])) ?></span></div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-dark border fw-normal"><?= htmlspecialchars($Client['pays']) ?></span></td>
                                    <td><i class="fa fa-phone me-2 text-muted small"></i><?= htmlspecialchars($Client['telephone']) ?></td>
                                    <td><?= htmlspecialchars($Client['adresse']) ?></td>
                                    <td><small class="text-muted"><?= htmlspecialchars($Client['email']) ?></small></td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm">
                                            <button type="button" class="btn btn-sm btn-white border btn-edit-client" 
                                                data-bs-toggle="modal" data-bs-target="#modalEditClient"
                                                data-id="<?= $Client['id_client']?>" data-nom="<?= $Client['nom']?>"
                                                data-prenom="<?= $Client['prenom']?>" data-pays="<?= $Client['pays']?>"
                                                data-tel="<?= $Client['telephone']?>" data-adresse="<?= $Client['adresse']?>"
                                                data-email="<?= $Client['email']?>">
                                                <i class="fa fa-edit text-primary"></i>
                                            </button>
                                            <a href="../model/delete_client.php?client_id=<?= $Client['id_client'] ?>" class="btn btn-sm btn-white border" onclick="return confirm('Supprimer ce client ?')">
                                                <i class="fa fa-trash text-danger"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted small">Total : <strong><?= $totalClients ?></strong> clients</span>
                <nav>
                    <?php if($totalPages > 1): ?>
                    <ul class="pagination pagination-sm mb-0">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&filter_pays=<?= urlencode($filter_pays) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAjoutClient" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="fa fa-user-plus me-2"></i>Nouveau Client</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="../model/ajout_client.php" method="POST" id="formAjoutClient">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">NOM</label>
                            <input type="text" name="nom" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">PRÉNOM</label>
                            <input type="text" name="prenom" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small">PAYS</label>
                            <select name="pays" id="select_pays_ajout" class="form-select" required> <option value="">Choisir...</option>
                                <option value="Madagascar" data-code="+261" data-digits="9">Madagascar</option>
                                <option value="France" data-code="+33" data-digits="9">France</option>
                                <option value="USA" data-code="+1" data-digits="10">USA</option>
                                <option value="Royaume-Uni" data-code="+44" data-digits="10">Royaume-Uni</option>
                                <option value="Australie" data-code="+61" data-digits="9">Australie</option>
                                <option value="Canada" data-code="+1" data-digits="10">Canada</option>
                                <option value="Allemagne" data-code="+49" data-digits="10">Allemagne</option>
                                <option value="Emirats Arabes Unis" data-code="+971" data-digits="9">Émirats Arabes Unis</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small">TÉLÉPHONE</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold" id="prefixe_ajout">+...</span>
                                <input type="number" id="tel_ajout" class="form-control" required placeholder="Numéro">
                            </div>
                            <div id="msg_tel_ajout" class="small mt-1 text-muted">Choisissez un pays</div>
                            <input type="hidden" name="telephone" id="tel_complet_ajout">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">ADRESSE</label>
                            <input type="text" name="adresse" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">EMAIL</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success px-4">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditClient" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fa fa-edit me-2"></i>Modifier le Client</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="../model/update_client.php" method="POST" id="formEditClient">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="edit_client_id">
                    <input type="hidden" name="telephone" id="edit_client_tel_complet">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">NOM</label>
                            <input type="text" name="nom" id="edit_client_nom" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">PRÉNOM</label>
                            <input type="text" name="prenom" id="edit_client_prenom" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small">PAYS</label>
                            <select name="pays" class="form-select" id="edit_client_pays" required>
                                <option value="">Choisir...</option>
                                <option value="Madagascar" data-code="+261" data-digits="9">Madagascar</option>
                                <option value="France" data-code="+33" data-digits="9">France</option>
                                <option value="USA" data-code="+1" data-digits="10">USA</option>
                                <option value="Royaume-Uni" data-code="+44" data-digits="10">Royaume-Uni</option>
                                <option value="Australie" data-code="+61" data-digits="9">Australie</option>
                                <option value="Canada" data-code="+1" data-digits="10">Canada</option>
                                <option value="Allemagne" data-code="+49" data-digits="10">Allemagne</option>
                                <option value="Emirats Arabes Unis" data-code="+971" data-digits="9">Émirats Arabes Unis</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small">TÉLÉPHONE</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold" id="prefixe_display_edit">+...</span>
                                <input type="number" id="edit_client_tel_num" class="form-control" required>
                            </div>
                            <div id="msg_tel_edit" class="small mt-1 text-muted">Info pays</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">ADRESSE</label>
                            <input type="text" id="edit_client_adresse" name="adresse" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">EMAIL</label>
                            <input type="email" id="edit_client_email" name="email" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-4">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'pied.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const handlePhoneLogic = (selectId, prefixId, numInputId, hiddenId, msgId) => {
        const select = document.getElementById(selectId);
        const prefixSpan = document.getElementById(prefixId);
        const numInput = document.getElementById(numInputId);
        const hiddenInput = document.getElementById(hiddenId);
        const msgDiv = document.getElementById(msgId);

        const update = () => {
            const opt = select.options[select.selectedIndex];
            if(opt && opt.value !== "") {
                const prefix = opt.getAttribute('data-code');
                const digits = opt.getAttribute('data-digits');
                
                prefixSpan.textContent = prefix;
                hiddenInput.value = prefix + numInput.value;
                
                // Message d'aide
                const currentLength = numInput.value.length;
                msgDiv.innerHTML = `Saisir <strong>${digits}</strong> chiffres (Actuel: ${currentLength})`;
                
                // Style dynamique
                if(currentLength == digits) {
                    msgDiv.className = "small mt-1 text-success fw-bold";
                } else {
                    msgDiv.className = "small mt-1 text-info";
                }
            } else {
                prefixSpan.textContent = "+...";
                hiddenInput.value = "";
                msgDiv.textContent = "Choisissez un pays";
                msgDiv.className = "small mt-1 text-muted";
            }
        };

        select.addEventListener('change', () => { 
            numInput.value = ""; 
            update(); 
        });
        numInput.addEventListener('input', update);
        return update;
    };

    const updateAjout = handlePhoneLogic('select_pays_ajout', 'prefixe_ajout', 'tel_ajout', 'tel_complet_ajout', 'msg_tel_ajout');
    const updateEdit = handlePhoneLogic('edit_client_pays', 'prefixe_display_edit', 'edit_client_tel_num', 'edit_client_tel_complet', 'msg_tel_edit');

    document.getElementById('formAjoutClient').addEventListener('submit', updateAjout);
    document.getElementById('formEditClient').addEventListener('submit', updateEdit);

    // Remplissage Edit Modal
    document.querySelectorAll('.btn-edit-client').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_client_id').value = this.dataset.id;
            document.getElementById('edit_client_nom').value = this.dataset.nom;
            document.getElementById('edit_client_prenom').value = this.dataset.prenom;
            document.getElementById('edit_client_adresse').value = this.dataset.adresse;
            document.getElementById('edit_client_email').value = this.dataset.email;
            
            const p = this.dataset.pays;
            const t = this.dataset.tel;
            const sel = document.getElementById('edit_client_pays');
            sel.value = p;
            
            const prefix = sel.options[sel.selectedIndex].getAttribute('data-code');
            document.getElementById('edit_client_tel_num').value = t.replace(prefix, "");
            updateEdit();
        });
    });
});
</script>