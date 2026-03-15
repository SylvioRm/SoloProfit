<?php
include_once '../config/conn.php';
include_once '../model/function.php';

if (isset($_GET['export_excel'])) {
    $search = $_GET['search'] ?? '';
    $filter_statut = $_GET['statut'] ?? '';
    $filter_cat = $_GET['id_categorie'] ?? '';

    $query = "SELECT t.*, c.nom as nom_client, c.prenom as prenom_client, cat.nom_categorie 
              FROM tache t 
              LEFT JOIN client c ON t.id_client = c.id_client
              LEFT JOIN categorie cat ON t.id_categorie = cat.id_categorie
              WHERE 1";
    
    $params = [];
    if (!empty($search)) {
        $query .= " AND (t.titre LIKE ? OR c.nom LIKE ? OR c.prenom LIKE ?)";
        $term = "%$search%";
        $params = array_merge($params, [$term, $term, $term]);
    }
    if (!empty($filter_statut)) {
        $query .= " AND t.statut = ?";
        $params[] = $filter_statut;
    }
    if (!empty($filter_cat)) {
        $query .= " AND t.id_categorie = ?";
        $params[] = $filter_cat;
    }

    $stmtEx = $conn->prepare($query . " ORDER BY t.id_tache DESC");
    $stmtEx->execute($params);
    $all_taches = $stmtEx->fetchAll();

    $filename = "Missions_Soloprofit_" . date('dmY') . ".csv";
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8
    fputcsv($output, ['Mission', 'Catégorie', 'Client', 'Statut', 'Prix (Ar)', 'Début', 'Fin'], ';');
    
    foreach ($all_taches as $row) {
        fputcsv($output, [
            $row['titre'], 
            $row['nom_categorie'], 
            $row['prenom_client'].' '.$row['nom_client'], 
            $row['statut'], 
            $row['prix_prestation'],
            $row['date_debut'],
            $row['date_fin']
        ], ';');
    }
    fclose($output);
    exit();
}

include 'entete.php'; 

// --- 2. PARAMÈTRES ET DONNÉES ---
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_statut = isset($_GET['statut']) ? $_GET['statut'] : '';
$filter_cat = isset($_GET['id_categorie']) ? $_GET['id_categorie'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10; // Nombre d'éléments par page
$offset = ($page - 1) * $limit;

$clients = getClients($conn);
$ressources = getRessources($conn);
$categories = getCategories($conn); 

// Appel des fonctions réajustées
$taches = getTachesPaginees($conn, $search, $filter_statut, $limit, $offset, $filter_cat);
$totalTaches = countTotalTaches($conn, $search, $filter_statut, $filter_cat);
$totalPages = ceil($totalTaches / $limit);
?>

<div class="container-fluid">
    <?php if (isset($_GET['error'])) : ?>
        <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm">
            <i class="fa fa-exclamation-triangle me-2"></i><?= htmlspecialchars($_GET['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['success'])) : ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
            <i class="fa fa-check-circle me-2"></i><?= htmlspecialchars($_GET['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Suivi des Missions</h2>
            <p class="text-muted small mb-0">Gestion des travaux et ressources <strong>Soloprofit</strong>.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="?export_excel=1&search=<?=urlencode($search)?>&statut=<?=urlencode($filter_statut)?>&id_categorie=<?=urlencode($filter_cat)?>" class="btn btn-outline-success shadow-sm">
                <i class="fa fa-file-excel me-2"></i> Excel
            </a>
            <button class="btn btn-primary shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#modalAjoutTache">
                <i class="fa fa-plus-circle me-2"></i>Nouvelle Tâche
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">RECHERCHE</label>
                    <input type="text" name="search" class="form-control" placeholder="Mission ou client..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">STATUT</label>
                    <select name="statut" class="form-select">
                        <option value="">Tous</option>
                        <option value="En cours" <?= $filter_statut == 'En cours' ? 'selected' : '' ?>>En cours</option>
                        <option value="Terminé" <?= $filter_statut == 'Terminé' ? 'selected' : '' ?>>Terminé</option>
                        <option value="Annulé" <?= $filter_statut == 'Annulé' ? 'selected' : '' ?>>Annulé</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">CATÉGORIE</label>
                    <select name="id_categorie" class="form-select">
                        <option value="">Toutes les catégories</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id_categorie'] ?>" <?= $filter_cat == $cat['id_categorie'] ? 'selected' : '' ?>><?= $cat['nom_categorie'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary px-3"><i class="fa fa-filter me-1"></i> Filtrer</button>
                    <a href="tache.php" class="btn btn-light border px-3"><i class="fa fa-refresh me-2"></i>Réinitialiser</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-success"><i class="fa fa-list me-2"></i>Liste des tâches</h5>
            <span class="badge bg-light text-dark border"><?= $totalTaches ?> Résultat(s)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4">Mission & Catégorie</th>
                            <th>Client</th>
                            <th>Dates</th>
                            <th class="fw-bold text-success">Vente</th>
                            <th class="fw-bold text-primary">Ressources</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($taches)): ?>
                            <tr><td colspan="6" class="text-center py-5 text-muted">Aucune mission trouvée.</td></tr>
                        <?php else: ?>
                            <?php foreach($taches as $t) : ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-bold d-block text-dark"><?= htmlspecialchars($t['titre']) ?></span>
                                    <span class="badge bg-info bg-opacity-25 text-primary small" style="font-size: 0.7rem;"><?= $t['nom_categorie'] ?></span>
                                    <span class="badge <?php 
                                        if($t['statut'] == 'Terminé') echo 'bg-success';
                                        elseif($t['statut'] == 'Annulé') echo 'bg-danger';
                                        else echo 'bg-warning text-dark'; 
                                    ?> bg-opacity-75 small"><?= $t['statut'] ?></span>
                                </td>
                                <td><?= htmlspecialchars($t['prenom_client']. ' '. strtoupper($t['nom_client'])) ?></td>
                                <td class="small text-muted">
                                    Du <?= date('d/m/Y', strtotime($t['date_debut'])) ?><br>Au <?= date('d/m/Y', strtotime($t['date_fin'])) ?>
                                </td>
                                <td class="text-success fw-bold"><?= number_format($t['prix_prestation'], 0, '.', ' '). 'Ar' ?></td>
                                <td class="text-primary" style="max-width: 200px;">
                                    <small class="text-wrap d-block" title="<?= htmlspecialchars($t['ressources_liste'] ?? '') ?>">
                                        <?= !empty($t['ressources_liste']) ? htmlspecialchars($t['ressources_liste']) : '<span class="text-muted italic">---</span>' ?>
                                    </small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm">
                                        <?php if ($t['statut'] == 'En cours'): ?>
                                            <button class="btn btn-sm btn-warning text-white btn-affecter-res" data-bs-toggle="modal" data-bs-target="#modalAffecterRessource" data-id="<?= $t['id_tache'] ?>" data-nom="<?= $t['titre'] ?>"><i class="fa fa-box"></i></button>
                                            <button class="btn btn-sm btn-white border btn-edit-tache" data-bs-toggle="modal" data-bs-target="#modalEditTache" data-tache='<?= json_encode($t); ?>'><i class="fa fa-edit text-primary"></i></button>
                                            <a href="../model/annuler_tache.php?id=<?= $t['id_tache'] ?>" 
                                            class="btn btn-sm btn-white border" 
                                            onclick="return confirm('Annuler cette mission et restituer le stock ?')" 
                                            title="Annuler">
                                                <i class="fa fa-ban text-danger"></i>
                                            </a>                                             
                                        <?php endif; ?> 
                                        
                                        <?php if ($t['statut'] == 'Terminé'): ?>
                                            <a href="../model/reajuster_tache.php?id=<?= $t['id_tache'] ?>" class="btn btn-sm btn-white border text-warning" title="Réajuster" onclick="return confirm('Repasser cette tâche en cours ?')">
                                                <i class="fa fa-tools"></i>
                                            </a>
                                            <a href="print_tache.php?id=<?= $t['id_tache'] ?>" target="_blank" class="btn btn-sm btn-secondary">
                                                <i class="fa fa-print"></i>
                                            </a>
                                        <?php endif; ?>
                                                                                
                                        <?php if ($t['statut'] == 'Annulé'): ?>
                                            <a href="../model/restaurer_tache.php?id=<?= $t['id_tache'] ?>" 
                                               class="btn btn-sm btn-outline-success" 
                                               onclick="return confirm('Relancer cette mission ?')">
                                                <i class="fa fa-sync"></i>
                                            </a>
                                        <?php endif; ?>   
                                    </div>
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
                <ul class="pagination pagination-sm justify-content-center mb-0">
                    <?php for($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&statut=<?= urlencode($filter_statut) ?>&id_categorie=<?= urlencode($filter_cat) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
                <?php endif; ?>
            </nav>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAjoutTache" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="fa fa-briefcase me-2"></i>Nouvelle Mission</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="../model/ajout_tache.php" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">INTITULÉ DE LA TÂCHE</label>
                        <input type="text" name="nom_tache" class="form-control" placeholder="ex: Maintenance Serveur" required>
                    </div>
                    <div class="mb-3">                      
                        <label class="form-label fw-bold small">CLIENT</label>
                        <select name="id_client" class="form-select" required>
                            <option value="">Choisir un client...</option>
                            <?php foreach($clients as $client): ?>
                                <option value="<?= $client['id_client'] ?>"><?= strtoupper($client['nom']) . " " . $client['prenom'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">DURÉE (jours)</label>
                            <input type="number" name="duree" class="form-control" value="1" min="1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">CATÉGORIE</label>
                            <select name="id_categorie" class="form-select" required>
                                <option value="">Choisir...</option>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?= $cat['id_categorie'] ?>"><?= $cat['nom_categorie'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold small text-success">PRIX DE VENTE CONVENU (Ar)</label>
                        <input type="number" name="prix_vente" class="form-control border-success" value="0" min="0" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success px-4 fw-bold">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditTache" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fa fa-edit me-2"></i>Modifier la Mission</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="../model/update_tache.php" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id_tache" id="edit_id_tache">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">INTITULÉ DE LA TÂCHE</label>
                        <input type="text" name="nom_tache" id="edit_nom_tache" class="form-control" required>
                    </div>
                    <div class="mb-3">                      
                        <label class="form-label fw-bold small">CLIENT</label>
                        <select name="id_client" id="edit_id_client" class="form-select" required>
                            <?php foreach($clients as $client): ?>
                                <option value="<?= $client['id_client'] ?>"><?= strtoupper($client['nom']) . " " . $client['prenom'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">DURÉE (jours)</label>
                            <input type="number" name="duree" id="edit_duree" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">STATUT</label>
                            <select name="statut" id="edit_statut" class="form-select">
                                <option value="En cours">En cours</option>
                                <option value="Terminé">Terminé</option>
                                <option value="Annulé">Annulé</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold small text-primary">PRIX DE VENTE (Ar)</label>
                        <input type="number" name="prix_vente" id="edit_prix_vente" class="form-control border-primary" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAffecterRessource" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title fw-bold"><i class="fa fa-box me-2"></i>Affecter une ressource</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
           <form action="../model/utilisation_ressource.php" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id_tache" id="input_id_tache">
                    <p class="text-muted mb-3">Tâche : <span id="display_nom_tache" class="fw-bold text-dark"></span></p>
                    
                    <div id="conteneur-ressources">
                        <div class="row g-2 mb-3 align-items-end ressource-ligne">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">RESSOURCE</label>
                                <select name="id_ressource[]" class="form-select select-ressource" required>
                                    <option value="" data-stock="0">Choisir...</option>
                                    <?php foreach($ressources as $res): ?>
                                        <option value="<?= $res['id_ressource'] ?>" data-stock="<?= $res['quantite'] ?>">
                                            <?= $res['nom_ressource'] ?> (Stock: <?= $res['quantite'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">QTÉ</label>
                                <input type="number" name="quantite[]" class="form-control input-qty" value="1" min="1" required>
                                <div class="invalid-feedback small">Stock insuffisant !</div>
                            </div>
                            <div class="col-md-2 text-end">
                                <button type="button" class="btn btn-outline-danger btn-supprimer-ligne"><i class="fa fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-success" id="btn-ajouter-ressource"><i class="fa fa-plus"></i></button>
                    <button type="submit" id="btn-valider-utilisation" class="btn btn-warning text-white px-4 fw-bold">Valider</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Initialisation des données au clic sur le bouton "Affecter"
    document.querySelectorAll('.btn-affecter-res').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('input_id_tache').value = this.getAttribute('data-id');
            document.getElementById('display_nom_tache').textContent = this.getAttribute('data-nom');
        });
    });

    // Gestion de l'ajout de lignes de ressources
    document.getElementById('btn-ajouter-ressource').addEventListener('click', function() {
        const conteneur = document.getElementById('conteneur-ressources');
        const premièreLigne = conteneur.querySelector('.ressource-ligne');
        const nouvelleLigne = premièreLigne.cloneNode(true);
        
        nouvelleLigne.querySelector('select').value = "";
        nouvelleLigne.querySelector('input').value = "1";
        nouvelleLigne.querySelector('input').classList.remove('is-invalid');
        conteneur.appendChild(nouvelleLigne);
    });

    // Suppression de ligne
    document.getElementById('conteneur-ressources').addEventListener('click', function(e) {
        if (e.target.closest('.btn-supprimer-ligne')) {
            const lignes = document.querySelectorAll('.ressource-ligne');
            if (lignes.length > 1) {
                e.target.closest('.ressource-ligne').remove();
            }
        }
    });

    // Validation du stock en temps réel
    document.getElementById('conteneur-ressources').addEventListener('input', function(e) {
        if (e.target.classList.contains('input-qty') || e.target.classList.contains('select-ressource')) {
            const ligne = e.target.closest('.ressource-ligne');
            const select = ligne.querySelector('.select-ressource');
            const input = ligne.querySelector('.input-qty');
            const stockMax = parseInt(select.options[select.selectedIndex].getAttribute('data-stock') || 0);
            
            if (parseInt(input.value) > stockMax) {
                input.classList.add('is-invalid');
                document.getElementById('btn-valider-utilisation').disabled = true;
            } else {
                input.classList.remove('is-invalid');
                // On vérifie s'il reste d'autres erreurs sur d'autres lignes
                const hasErrors = document.querySelectorAll('.is-invalid').length > 0;
                document.getElementById('btn-valider-utilisation').disabled = hasErrors;
            }
        }
    });

    // Remplissage Modal Edition
    document.querySelectorAll('.btn-edit-tache').forEach(btn => {
        btn.addEventListener('click', function() {
            const t = JSON.parse(this.getAttribute('data-tache'));
            document.getElementById('edit_id_tache').value = t.id_tache;
            document.getElementById('edit_nom_tache').value = t.titre;
            document.getElementById('edit_id_client').value = t.id_client;
            document.getElementById('edit_duree').value = t.duree;
            document.getElementById('edit_statut').value = t.statut;
            document.getElementById('edit_prix_vente').value = t.prix_prestation;
        });
    });
</script>

<?php include 'pied.php'; ?>