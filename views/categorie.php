<?php 
    include 'entete.php'; 
    $Categories = AllCategories($conn);
?>

<div class="container-fluid">
    <?php if (isset($_GET['error'])) { ?>
        <div class="alert alert-warning">
            <?=htmlspecialchars($_GET['error']); ?>
        </div>
    <?php } ?>
    <?php if (isset($_GET['success'])) { ?>
        <div class="alert alert-success">
            <?=htmlspecialchars($_GET['success']); ?>
        </div>
    <?php } ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Gestion des Catégories</h2>
            <p class="text-muted">Organisez vos tâches par type (ex: Développement, Design, Conseil).</p>
        </div>
        <button class="btn btn-success shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#modalAjoutCategorie">
            <i class="fa fa-plus-circle me-2"></i>Nouvelle Catégorie
        </button>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold text-success"><i class="fa fa-list me-2"></i>Liste des categories</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-secondary">
                                <tr>
                                    <th class="ps-4" style="width: 100px;">ID</th>
                                    <th>Nom de la catégorie</th>
                                    <th>Description</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if(empty($Categories)): ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted">Aucune donnée trouvée.</td></tr>
                            <?php else: ?>
                            <?php foreach($Categories as $Categorie) : ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-muted">#<?= $Categorie['id_categorie'] ?></td>
                                    <td>
                                        <span class="badge bg-success bg-opacity-75 text-white px-3 py-2 rounded-pill">
                                            <?= $Categorie['nom_categorie'] ?>
                                        </span>
                                    </td>
                                    <td class="text-muted small"><?= $Categorie['description'] ?></td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm">
                                            <button type="button" 
                                                    class="btn btn-sm btn-white border btn-edit-cat" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalEditCategorie"
                                                    data-id="<?= $Categorie['id_categorie'] ?>"
                                                    data-nom="<?= $Categorie['nom_categorie'] ?>"
                                                    data-desc="<?= $Categorie['description'] ?>">
                                                <i class="fa fa-edit text-primary"></i>
                                            </button>
                                            <a href="../model/delete_categorie.php?categorie_id=<?= $Categorie['id_categorie'] ?>" class="btn btn-sm btn-white border" title="Supprimer" onclick="return confirm('Voulez vous vraiment supprimer ?')">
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
            </div>
        </div>
        
        <!-- <div class="col-lg-4">
            <div class="card border-0 bg-success text-white shadow-sm p-3">
                <h5 class="fw-bold"><i class="fa fa-lightbulb me-2"></i>Astuce</h5>
                <p class="small mb-0">
                    Les catégories vous permettent de filtrer vos rapports financiers dans **Soloprofit** pour voir quel secteur vous rapporte le plus.
                </p>
            </div>
        </div> -->
    </div>
</div>

<div class="modal fade" id="modalAjoutCategorie" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="fa fa-layer-group"></i> Ajouter une catégorie</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="../model/ajout_categorie.php" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">NOM DE LA CATÉGORIE</label>
                        <input type="text" name="nom" class="form-control shadow-sm" placeholder="ex: Design Graphique" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold small">DESCRIPTION (OPTIONNEL)</label>
                        <textarea name="description" class="form-control shadow-sm" rows="3" placeholder="Brève description..."></textarea>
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

<div class="modal fade" id="modalEditCategorie" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fa fa-edit me-2"></i>Modifier la catégorie</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="../model/update_categorie.php" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="edit_cat_id">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">NOM DE LA CATÉGORIE</label>
                        <input type="text" name="nom" id="edit_cat_nom" class="form-control shadow-sm" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold small">DESCRIPTION</label>
                        <textarea name="description" id="edit_cat_desc" class="form-control shadow-sm" rows="3"></textarea>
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

<script>
    // Script pour remplir la modale de modification
    document.querySelectorAll('.btn-edit-cat').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('edit_cat_id').value = this.getAttribute('data-id');
            document.getElementById('edit_cat_nom').value = this.getAttribute('data-nom');
            document.getElementById('edit_cat_desc').value = this.getAttribute('data-desc');
        });
    });
</script>

<?php include 'pied.php'; ?>