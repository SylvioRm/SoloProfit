<?php 

    include 'entete.php'; 
    $ressources = AllRessource($conn);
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
            <h2 class="fw-bold mb-0 text-dark">Gestion des Ressources</h2>
            <p class="text-muted">Enregistrez et gérez vos ressources utilisées par tâche.</p>
        </div>
        <button class="btn btn-warning shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#modalAjoutRessource">
            <i class="fa fa-plus-circle me-2"></i>Nouvelle Ressource
        </button>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold text-success"><i class="fa fa-list me-2"></i>Liste des ressources</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead  class="bg-light text-secondary">
                                <tr>
                                    <th>Ressource / Article</th>
                                    <th>Prix Unitaire</th>
                                    <th>Duration</th>
                                    <th>Période</th>
                                    <th>Quantité</th>
                                    <th>Unité</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if(empty($ressources)): ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted">Aucune donnée trouvée.</td></tr>
                            <?php else: ?>
                            <?php foreach($ressources as $ressource) : ?>
                                <tr>
                                    <td><i class="fa fa-cube me-2 text-secondary"></i><?= $ressource['nom_ressource'] ?></td>
                                    <td class="fw-bold"><?= number_format($ressource['prix_unitaire'], 0, '.', ' '). 'Ar' ?></td>                                    
                                    <td><?= $ressource['duration'] ?></td>
                                    <td><?= $ressource['periode'] ?></td>
                                    <td><?= $ressource['quantite'] ?></td>  
                                    <td class="fw-bold"><?= $ressource['unite'] ?></td>
                                    <td>
                                        <div class="btn-group shadow-sm">
                                        <button type="button" 
                                                    class="btn btn-sm btn-white border btn-edit-ressource" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalEditRessource"
                                                    data-id="<?= $ressource['id_ressource'] ?>"
                                                    data-nom="<?= $ressource['nom_ressource'] ?>"
                                                    data-prix="<?= $ressource['prix_unitaire'] ?>"
                                                    data-duration="<?= $ressource['duration'] ?>"
                                                    data-periode="<?= $ressource['periode'] ?>"
                                                    data-qty="<?= $ressource['quantite'] ?>"
                                                    data-unite="<?= $ressource['unite'] ?>"
                                                    title="Modifier">
                                                <i class="fa fa-edit text-primary"></i>
                                            </button>
                                            <a href="../model/delete_ressource.php?ressource_id=<?= $ressource['id_ressource'] ?>" class="btn btn-sm btn-white border" title="Supprimer" onclick="return confirm('Voulez vous vraiment supprimer ?')">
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
    </div>
</div>
<div class="modal fade" id="modalAjoutRessource" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title fw-bold"><i class="fa fa-box me-2"></i>Ajouter une ressource</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="../model/ajout_ressource.php" method="POST">
                <div class="modal-body p-4">
                
                    <div class="mb-3">
                        <label class="form-label fw-bold small">NOM DU RESSOURCE</label>
                        <input type="text" name="nom" class="form-control" placeholder="EX: Connexion" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">UNITÉ</label>
                        <select name="unite" class="form-select" required>
                            <option value="">Choisir...</option>
                            <option value="Piece">Piece</option>
                            <option value="Go">Go</option>
                            <option value="Annee">Année</option>
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small">DURATION</label>
                            <input type="number" name="duration" placeholder="0" class="form-control">
                        </div>
                    
                        <div class="mb-3 col-6">
                            <label class="form-label fw-bold small">PÉRIODE</label>
                            <select name="periode" class="form-select">
                                <option value="">Choisir...</option>
                                <option value="Jours">Jours</option>
                                <option value="Semaines">Semaines</option>
                                <option value="Mois">Mois</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small">COÛT UNITAIRE</label>
                            <input type="number" name="prix_unitaire" class="form-control" value="1" min="1"  required>
                        </div>
                    
                        <div class="col-6">
                            <label class="form-label fw-bold small">QUANTITÉ</label>
                            <input type="number" name="quantite" class="form-control" value="1" min="1" required>
                        </div> 
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning text-white px-4 fw-bold">Ajouter la ressource</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="modalEditRessource" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fa fa-edit me-2"></i>Modifier la ressource</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="../model/update_ressource.php" method="POST">
                <div class="modal-body p-4">

                    <input type="hidden" name="id_ressource" id="edit_ressource_id">

                    <div class="mb-3">
                        <label class="form-label fw-bold small">NOM DU RESSOURCE</label>
                        <input type="text" name="nom"  id="edit_ressource_nom" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">UNITÉ</label>
                        <select name="unite" class="form-select" id="edit_ressource_unite" required>
                            <option value="">Choisir...</option>
                            <option value="piece">Piece</option>
                            <option value="Go">Go</option>
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small">DURATION</label>
                            <input type="number" name="duration" class="form-control" id="edit_ressource_duration">
                        </div>
                    
                        <div class="mb-3 col-6">
                            <label class="form-label fw-bold small">PÉRIODE</label>
                            <select name="periode" class="form-select" id="edit_ressource_periode">
                                <option value="">Choisir...</option>
                                <option value="Jours">Jours</option>
                                <option value="Semaines">Semaines</option>
                                <option value="Mois">Mois</option>
                            </select>
                        </div> 
                        <div class="col-6">
                            <label class="form-label fw-bold small">COÛT UNITAIRE</label>
                            <input type="number" name="prix_unitaire" class="form-control" id="edit_ressource_prix" required>
                        </div>
                    
                        <div class="col-6">
                            <label class="form-label fw-bold small">QUANTITÉ</label>
                            <input type="number" name="quantite" class="form-control" id="edit_ressource_qty" min="1" required>
                        </div> 
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary text-white px-4 fw-bold">Modifier la ressource</button>
                </div>
            </form>
        </div>
    </div>
</div>


<?php include 'pied.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // On cible tous les boutons de modification
        const editButtons = document.querySelectorAll('.btn-edit-ressource');

        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                // On récupère les infos depuis les attributs data-*
                const id = this.getAttribute('data-id');
                const nom = this.getAttribute('data-nom');
                const prix = this.getAttribute('data-prix');
                const qty = this.getAttribute('data-qty');
                const unite = this.getAttribute('data-unite');
                const duration = this.getAttribute('data-duration');
                const periode = this.getAttribute('data-periode');


                // On injecte les infos dans les champs de la modale de modification
                document.getElementById('edit_ressource_id').value = id;
                document.getElementById('edit_ressource_nom').value = nom;
                document.getElementById('edit_ressource_prix').value = prix;
                document.getElementById('edit_ressource_qty').value = qty;
                document.getElementById('edit_ressource_unite').value = unite;
                document.getElementById('edit_ressource_duration').value = duration;
                document.getElementById('edit_ressource_periode').value = periode;
            });
        });
    });
</script>
