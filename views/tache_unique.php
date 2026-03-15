<?php 
// Le titre est géré automatiquement par entete.php via basename($_SERVER['PHP_SELF'])
include 'entete.php'; 
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Saisie des Tâches</h2>
            <p class="text-muted">Enregistrez vos travaux pour calculer vos profits nets.</p>
        </div>
        <button class="btn btn-success shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#modalAjoutTache">
            <i class="fa fa-plus-circle me-2"></i>Nouvelle Tâche
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4">Détails de la Tâche</th>
                            <th>Client</th>
                            <th>Prix de vente</th>
                            <th>Coût Ressources</th>
                            <th class="fw-bold text-success">Profit Net</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold d-block">Création Logo "BioShop"</span>
                                <small class="badge bg-info bg-opacity-10 text-white">Design Graphique</small>
                            </td>
                            <td>Randrianarisoa Karen</td>
                            <td>150 000 Ar</td>
                            <td class="text-danger">- 30 000 Ar</td>
                            <td class="fw-bold text-success">120 000 Ar</td>
                            <td class="text-center">
                                <div class="btn-group shadow-sm">
                                    <button class="btn btn-sm btn-white border"><i class="fa fa-edit text-primary"></i></button>
                                    <button class="btn btn-sm btn-white border"><i class="fa fa-trash text-danger"></i></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAjoutTache" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="fa fa-briefcase me-2"></i>Nouvelle Tâche Soloprofit</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="../model/save_tache.php" method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold small">INTITULÉ DE LA MISSION</label>
                            <input type="text" name="nom_tache" class="form-control" placeholder="ex: Développement site E-commerce" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">CLIENT</label>
                            <select name="id_client" class="form-select" required>
                                <option value="">Choisir un client...</option>
                                </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">CATÉGORIE</label>
                            <select name="id_categorie" class="form-select" required>
                                <option value="">Choisir une catégorie...</option>
                                </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-success">PRIX DE VENTE</label>
                            <input type="number" name="prix_vente" class="form-control border-success" placeholder="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-danger">RESSOURCES UTILISÉES</label>
                            <select name="id_ressource" class="form-select border-danger">
                                <option value="">Aucune ressource</option>
                                </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success px-4 fw-bold">Calculer le Profit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'pied.php'; ?>
