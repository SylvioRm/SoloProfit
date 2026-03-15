<?php include 'entete.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success border-0 shadow-sm mb-4">
                    <i class="fa fa-check-circle me-2"></i><?= htmlspecialchars($_GET['success']) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger border-0 shadow-sm mb-4">
                    <i class="fa fa-exclamation-triangle me-2"></i><?= htmlspecialchars($_GET['error']) ?>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold py-3">
                    <i class="fa fa-user-shield me-2 text-primary"></i>Mon Profil & Sécurité
                </div>
                <div class="card-body p-4">
                    <form action="../model/update_profile.php" method="POST">
                        
                        <h6 class="text-muted text-uppercase small fw-bold mb-3">Informations générales</h6>
                        <div class="mb-4">
                            <label class="form-label">Nom d'utilisateur</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa fa-user text-muted"></i></span>
                                <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($_SESSION['nom_utilisateur']) ?>" required>
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="text-muted text-uppercase small fw-bold mb-3">Changer le mot de passe (Optionnel)</h6>
                        
                        <div class="mb-3">
                            <label class="form-label">Nouveau mot de passe</label>
                            <input type="password" name="nouveau_mdp" class="form-control" placeholder="Laisser vide pour ne pas modifier">
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Confirmer le nouveau mot de passe</label>
                            <input type="password" name="confirm_mdp" class="form-control" placeholder="Répéter le nouveau mot de passe">
                        </div>

                        <div class="p-3 bg-light rounded-3 border mb-4">
                            <label class="form-label fw-bold text-danger">
                                <i class="fa fa-lock me-1"></i> Validation requise
                            </label>
                            <p class="small text-muted mb-2">Veuillez saisir votre <b>mot de passe actuel</b> pour confirmer les changements.</p>
                            <input type="password" name="mdp_actuel" class="form-control border-danger" required placeholder="Votre mot de passe actuel">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="fa fa-save me-2"></i>Enregistrer les modifications
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'pied.php'; ?>